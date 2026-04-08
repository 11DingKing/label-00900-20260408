cmake_minimum_required(VERSION 3.10)
project(TrafficConsultation VERSION 2.1.0 LANGUAGES CXX)

# 设置C++标准
set(CMAKE_CXX_STANDARD 17)
set(CMAKE_CXX_STANDARD_REQUIRED ON)
set(CMAKE_CXX_EXTENSIONS OFF)

# 编译选项
if(MSVC)
    add_compile_options(/W4 /WX-)
else()
    add_compile_options(-Wall -Wextra -Wpedantic -O2)
endif()

# 包含目录
include_directories(${PROJECT_SOURCE_DIR}/include)

# 源文件
set(SOURCES
    src/main.cpp
    src/City.cpp
    src/Train.cpp
    src/Flight.cpp
    src/Graph.cpp
    src/CityManager.cpp
    src/TrainManager.cpp
    src/FlightManager.cpp
    src/PathFinder.cpp
    src/ConsoleUI.cpp
    src/TimeUtils.cpp
    src/Logger.cpp
)

# 可执行文件
add_executable(traffic_consultation ${SOURCES})

# 链接库
if(UNIX AND NOT APPLE)
    # Linux 需要链接 pthread
    target_link_libraries(traffic_consultation PRIVATE pthread)
endif()

# 安装规则
install(TARGETS traffic_consultation DESTINATION bin)

# 复制数据文件到构建目录
file(COPY ${PROJECT_SOURCE_DIR}/data DESTINATION ${CMAKE_BINARY_DIR})

# 输出信息
message(STATUS "========================================")
message(STATUS "项目: ${PROJECT_NAME} v${PROJECT_VERSION}")
message(STATUS "C++标准: C++${CMAKE_CXX_STANDARD}")
message(STATUS "构建类型: ${CMAKE_BUILD_TYPE}")
message(STATUS "========================================")
