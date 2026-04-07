<?php
/**
 * IP验证测试用例
 */

namespace tests\Unit;

use PHPUnit\Framework\TestCase;

class IpValidationTest extends TestCase
{
    /**
     * 测试有效IP地址
     */
    public function testValidIpAddresses()
    {
        $validIps = [
            '192.168.1.1',
            '10.0.0.1',
            '172.16.0.1',
            '8.8.8.8',
            '127.0.0.1',
        ];
        
        foreach ($validIps as $ip) {
            $this->assertTrue(
                filter_var($ip, FILTER_VALIDATE_IP) !== false,
                "IP {$ip} should be valid"
            );
        }
    }
    
    /**
     * 测试无效IP地址
     */
    public function testInvalidIpAddresses()
    {
        $invalidIps = [
            '',
            'invalid',
            '256.256.256.256',
            '192.168.1',
            '192.168.1.1.1',
            'abc.def.ghi.jkl',
        ];
        
        foreach ($invalidIps as $ip) {
            $this->assertFalse(
                filter_var($ip, FILTER_VALIDATE_IP) !== false,
                "IP {$ip} should be invalid"
            );
        }
    }
    
    /**
     * 测试IPv6地址
     */
    public function testIpv6Addresses()
    {
        $validIpv6 = [
            '::1',
            '2001:0db8:85a3:0000:0000:8a2e:0370:7334',
            'fe80::1',
        ];
        
        foreach ($validIpv6 as $ip) {
            $this->assertTrue(
                filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false,
                "IPv6 {$ip} should be valid"
            );
        }
    }
    
    /**
     * 测试IP黑名单检查逻辑
     */
    public function testIpBlacklistCheck()
    {
        $blacklist = ['192.168.1.100', '10.0.0.50'];
        $testIp = '192.168.1.100';
        
        $this->assertTrue(in_array($testIp, $blacklist));
        $this->assertFalse(in_array('192.168.1.1', $blacklist));
    }
}
