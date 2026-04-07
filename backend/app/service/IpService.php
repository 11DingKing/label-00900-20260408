<?php
declare(strict_types=1);

namespace app\service;

use app\model\IpBlacklist;
use think\facade\Log;

class IpService
{
    /**
     * 获取黑名单列表
     */
    public function getBlacklist(array $params): array
    {
        $query = IpBlacklist::order('id', 'desc');
        
        if (!empty($params['ip'])) {
            $query->whereLike('ip', '%' . $params['ip'] . '%');
        }
        
        $page = (int)($params['page'] ?? 1);
        $pageSize = (int)($params['page_size'] ?? 10);
        
        $total = $query->count();
        $list = $query->page($page, $pageSize)->select();
        
        return [
            'list'      => $list,
            'total'     => $total,
            'page'      => $page,
            'page_size' => $pageSize,
        ];
    }
    
    /**
     * 添加黑名单
     */
    public function addBlacklist(array $data, int $adminId): IpBlacklist
    {
        // 检查IP是否已在黑名单
        $exists = IpBlacklist::where('ip', $data['ip'])->find();
        if ($exists) {
            throw new \Exception('该IP已在黑名单中');
        }
        
        $blacklist = IpBlacklist::create($data);
        Log::info("[IpBlacklist] Added IP:{$data['ip']} by Admin:{$adminId}");
        return $blacklist;
    }
    
    /**
     * 移除黑名单
     */
    public function removeBlacklist(int $id, int $adminId): bool
    {
        $blacklist = IpBlacklist::findOrFail($id);
        $ip = $blacklist->ip;
        $result = $blacklist->delete();
        Log::info("[IpBlacklist] Removed IP:{$ip} by Admin:{$adminId}");
        return $result;
    }
}
