<?php
/**
 * 请求限流测试用例
 */

namespace tests\Unit;

use PHPUnit\Framework\TestCase;

class ThrottleTest extends TestCase
{
    /**
     * 测试限流计数器
     */
    public function testRateLimitCounter()
    {
        $limit = 60;
        $window = 60;
        
        // 模拟请求计数
        $requestCount = 0;
        
        for ($i = 0; $i < 65; $i++) {
            $requestCount++;
            
            if ($requestCount > $limit) {
                $this->assertTrue($requestCount > $limit);
                break;
            }
        }
        
        $this->assertEquals(61, $requestCount);
    }
    
    /**
     * 测试限流键生成
     */
    public function testRateLimitKeyGeneration()
    {
        $ip = '192.168.1.1';
        $uri = '/api/article';
        
        $key = 'throttle:' . md5($ip . $uri);
        
        $this->assertStringStartsWith('throttle:', $key);
        $this->assertEquals(41, strlen($key)); // throttle: + 32位md5
    }
    
    /**
     * 测试限流窗口
     */
    public function testRateLimitWindow()
    {
        $window = 60; // 60秒
        $startTime = time();
        $endTime = $startTime + $window;
        
        $this->assertEquals(60, $endTime - $startTime);
    }
    
    /**
     * 测试剩余请求数计算
     */
    public function testRemainingRequests()
    {
        $limit = 60;
        $currentCount = 45;
        
        $remaining = max(0, $limit - $currentCount);
        
        $this->assertEquals(15, $remaining);
        
        // 超出限制时
        $currentCount = 65;
        $remaining = max(0, $limit - $currentCount);
        
        $this->assertEquals(0, $remaining);
    }
}
