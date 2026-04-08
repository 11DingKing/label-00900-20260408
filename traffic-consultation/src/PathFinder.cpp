#include "PathFinder.h"
#include "TimeUtils.h"
#include "Logger.h"
#include <queue>
#include <unordered_set>
#include <sstream>
#include <iomanip>
#include <limits>
#include <tuple>

bool PathFinder::DijkstraState::operator>(const DijkstraState& other) const {
    return totalTime > other.totalTime;
}

PathFinder::PathFinder(const CityManager& cityManager, const TrainManager& trainManager)
    : cityManager(cityManager), graph(&trainManager.getGraph()) {}

PathFinder::PathFinder(const CityManager& cityManager, const FlightManager& flightManager)
    : cityManager(cityManager), graph(&flightManager.getGraph()) {}

PathResult PathFinder::findFastestPath(int fromCityId, int toCityId, int startTime) {
    return findPath(fromCityId, toCityId, startTime, OptimizeStrategy::FASTEST);
}

PathResult PathFinder::findCheapestPath(int fromCityId, int toCityId, int startTime) {
    return findPath(fromCityId, toCityId, startTime, OptimizeStrategy::CHEAPEST);
}

PathResult PathFinder::findLeastTransfersPath(int fromCityId, int toCityId, int startTime) {
    return findPath(fromCityId, toCityId, startTime, OptimizeStrategy::LEAST_TRANSFERS);
}

PathResult PathFinder::findPath(int fromCityId, int toCityId, int startTime, OptimizeStrategy strategy) {
    PathResult result;
    
    std::string strategyStr;
    if (strategy == OptimizeStrategy::FASTEST) {
        strategyStr = "最快";
    } else if (strategy == OptimizeStrategy::CHEAPEST) {
        strategyStr = "最省钱";
    } else {
        strategyStr = "最少换乘";
    }
    
    LOG_INFO("PathFinder", "开始查询路径: " + std::to_string(fromCityId) + " -> " + 
             std::to_string(toCityId) + " (" + strategyStr + ")");
    
    // 验证城市存在
    if (!cityManager.exists(fromCityId)) {
        result.errorMsg = "出发城市不存在";
        LOG_WARN("PathFinder", result.errorMsg);
        return result;
    }
    if (!cityManager.exists(toCityId)) {
        result.errorMsg = "目的城市不存在";
        LOG_WARN("PathFinder", result.errorMsg);
        return result;
    }
    if (fromCityId == toCityId) {
        result.errorMsg = "出发城市和目的城市相同";
        LOG_WARN("PathFinder", result.errorMsg);
        return result;
    }
    
    // 对于最少换乘策略，我们需要使用多标准排序：
    // 1. 换乘次数（最少优先）
    // 2. 总时间（换乘次数相同时，时间短优先）
    auto compare = [&strategy](const DijkstraState& a, const DijkstraState& b) {
        if (strategy == OptimizeStrategy::FASTEST) {
            return a.totalTime > b.totalTime;
        } else if (strategy == OptimizeStrategy::CHEAPEST) {
            return a.totalCost > b.totalCost;
        } else {
            // 最少换乘策略：先比较换乘次数，再比较时间
            if (a.transfers != b.transfers) {
                return a.transfers > b.transfers;
            }
            return a.totalTime > b.totalTime;
        }
    };
    
    std::priority_queue<DijkstraState, std::vector<DijkstraState>, decltype(compare)> pq(compare);
    
    // 记录到达每个城市的最优状态
    std::unordered_map<long long, double> bestCost;
    std::unordered_map<long long, int> bestTime;
    std::unordered_map<long long, int> bestTransfers;  // 用于最少换乘策略
    
    // 初始状态
    DijkstraState initial;
    initial.cityId = fromCityId;
    initial.currentTime = startTime;
    initial.totalCost = 0;
    initial.totalTime = 0;
    initial.transfers = 0;  // 初始状态换乘次数为0
    
    pq.push(initial);
    
    int iterations = 0;
    const int MAX_ITERATIONS = 100000;
    
    while (!pq.empty() && iterations < MAX_ITERATIONS) {
        iterations++;
        
        DijkstraState current = pq.top();
        pq.pop();
        
        // 到达目的地
        if (current.cityId == toCityId) {
            result.found = true;
            result.path = current.path;
            result.totalTime = current.totalTime;
            result.totalCost = current.totalCost;
            result.transfers = current.transfers;
            
            LOG_INFO("PathFinder", "找到路径: 总时间=" + std::to_string(result.totalTime) + 
                     "分钟, 总费用=" + std::to_string(result.totalCost) + "元, 中转=" + 
                     std::to_string(result.path.size()) + "次, 换乘次数=" + 
                     std::to_string(result.transfers) + "次");
            return result;
        }
        
        // 状态键（用于剪枝）
        long long stateKey = (long long)current.cityId * 10000 + (current.currentTime % TimeUtils::MINUTES_PER_DAY) / 10;
        
        // 剪枝
        if (strategy == OptimizeStrategy::FASTEST) {
            if (bestTime.count(stateKey) && bestTime[stateKey] < current.totalTime) {
                continue;
            }
            bestTime[stateKey] = current.totalTime;
        } else if (strategy == OptimizeStrategy::CHEAPEST) {
            if (bestCost.count(stateKey) && bestCost[stateKey] < current.totalCost) {
                continue;
            }
            bestCost[stateKey] = current.totalCost;
        } else {
            // 最少换乘策略的剪枝
            // 如果已有相同或更少的换乘次数到达该城市，且时间更短，则跳过
            if (bestTransfers.count(stateKey)) {
                if (bestTransfers[stateKey] < current.transfers) {
                    continue;
                }
                if (bestTransfers[stateKey] == current.transfers && 
                    bestTime.count(stateKey) && bestTime[stateKey] < current.totalTime) {
                    continue;
                }
            }
            bestTransfers[stateKey] = current.transfers;
            bestTime[stateKey] = current.totalTime;
        }
        
        // 遍历所有从当前城市出发的边
        std::vector<Edge> edges = graph->getEdgesFrom(current.cityId);
        
        for (const Edge& edge : edges) {
            const Train& transport = edge.train;  // Train结构复用于存储航班信息
            
            // 计算等待时间
            int waitTime = TimeUtils::calculateWaitTime(
                current.currentTime % TimeUtils::MINUTES_PER_DAY,
                transport.getDepartTimeMinutes()
            );
            
            // 计算行程时间
            int travelTime = transport.getTravelTime();
            
            // 计算换乘次数
            // 如果不是初始状态且路径不为空，说明需要换乘
            int newTransfers = current.transfers;
            if (!current.path.empty()) {
                // 每次乘坐新的交通工具都算一次换乘
                // 注意：直达不算换乘，只有中转才算
                // 这里的逻辑是：每多坐一趟车，换乘次数加1
                // 例如：北京->上海（直达）：换乘次数0
                // 北京->武汉->上海：换乘次数1（在武汉换乘一次）
                newTransfers = current.transfers + 1;
            }
            
            // 创建新状态
            DijkstraState next;
            next.cityId = edge.toCity;
            next.currentTime = current.currentTime + waitTime + travelTime;
            next.totalCost = current.totalCost + transport.getPrice();
            next.totalTime = current.totalTime + waitTime + travelTime;
            next.transfers = newTransfers;
            next.path = current.path;
            
            // 添加路径节点
            PathNode node;
            node.cityId = edge.toCity;
            node.train = transport;
            node.arriveTime = next.currentTime;
            node.waitTime = waitTime;
            node.totalCost = next.totalCost;
            node.totalTime = next.totalTime;
            next.path.push_back(node);
            
            // 检查是否值得探索
            long long nextStateKey = (long long)next.cityId * 10000 + (next.currentTime % TimeUtils::MINUTES_PER_DAY) / 10;
            
            bool shouldExplore = false;
            if (strategy == OptimizeStrategy::FASTEST) {
                if (!bestTime.count(nextStateKey) || bestTime[nextStateKey] > next.totalTime) {
                    shouldExplore = true;
                }
            } else if (strategy == OptimizeStrategy::CHEAPEST) {
                if (!bestCost.count(nextStateKey) || bestCost[nextStateKey] > next.totalCost) {
                    shouldExplore = true;
                }
            } else {
                // 最少换乘策略
                // 如果换乘次数更少，或者换乘次数相同但时间更短，则值得探索
                if (!bestTransfers.count(nextStateKey)) {
                    shouldExplore = true;
                } else if (bestTransfers[nextStateKey] > next.transfers) {
                    shouldExplore = true;
                } else if (bestTransfers[nextStateKey] == next.transfers) {
                    if (!bestTime.count(nextStateKey) || bestTime[nextStateKey] > next.totalTime) {
                        shouldExplore = true;
                    }
                }
            }
            
            if (shouldExplore) {
                pq.push(next);
            }
        }
    }
    
    result.errorMsg = "未找到从出发城市到目的城市的路径";
    LOG_WARN("PathFinder", result.errorMsg);
    return result;
}

std::string PathFinder::formatPathResult(const PathResult& result, TransportType type) const {
    std::ostringstream oss;
    
    if (!result.found) {
        oss << "查询失败: " << result.errorMsg << std::endl;
        return oss.str();
    }
    
    std::string transportName = TransportTypeUtils::toString(type);
    std::string vehicleName = (type == TransportType::TRAIN) ? "列车" : "航班";
    std::string numberName = (type == TransportType::TRAIN) ? "车次" : "航班号";
    
    oss << "\n";
    oss << "╔══════════════════════════════════════════════════════════════╗\n";
    oss << "║                      最优路径查询结果                        ║\n";
    oss << "║                    交通工具: " << std::left << std::setw(31) << transportName << "║\n";
    oss << "╠══════════════════════════════════════════════════════════════╣\n";
    
    oss << "║ 总耗时: " << std::left << std::setw(52) 
        << TimeUtils::formatDuration(result.totalTime) << "║\n";
    oss << "║ 总费用: ￥" << std::left << std::setw(50) 
        << std::fixed << std::setprecision(2) << result.totalCost << "║\n";
    oss << "║ 换乘次数: " << std::left << std::setw(49) 
        << std::to_string(result.transfers) + "次" << "║\n";
    
    oss << "╠══════════════════════════════════════════════════════════════╣\n";
    oss << "║                        详细行程                              ║\n";
    oss << "╠══════════════════════════════════════════════════════════════╣\n";
    
    int step = 1;
    for (const PathNode& node : result.path) {
        auto fromCity = cityManager.getCityById(node.train.getFromCityId());
        auto toCity = cityManager.getCityById(node.train.getToCityId());
        
        std::string fromName = fromCity ? fromCity->getName() : "未知";
        std::string toName = toCity ? toCity->getName() : "未知";
        
        oss << "║ 第" << step << "程:                                                       ║\n";
        
        if (node.waitTime > 0) {
            std::ostringstream waitStr;
            waitStr << "  等待 " << TimeUtils::formatDuration(node.waitTime);
            oss << "║ " << std::left << std::setw(60) << waitStr.str() << "║\n";
        }
        
        std::ostringstream transportStr;
        transportStr << "  乘坐 " << node.train.getTrainNo() << " " << vehicleName;
        oss << "║ " << std::left << std::setw(60) << transportStr.str() << "║\n";
        
        std::ostringstream routeStr;
        routeStr << "  " << fromName << " (" << node.train.getDepartTimeStr() << ") -> "
                 << toName << " (" << node.train.getArriveTimeStr() << ")";
        oss << "║ " << std::left << std::setw(60) << routeStr.str() << "║\n";
        
        std::ostringstream priceStr;
        priceStr << "  票价: ￥" << std::fixed << std::setprecision(2) << node.train.getPrice()
                 << "  行程: " << TimeUtils::formatDuration(node.train.getTravelTime());
        oss << "║ " << std::left << std::setw(60) << priceStr.str() << "║\n";
        
        if (step < (int)result.path.size()) {
            oss << "║                                                              ║\n";
        }
        
        step++;
    }
    
    oss << "╚══════════════════════════════════════════════════════════════╝\n";
    
    return oss.str();
}
