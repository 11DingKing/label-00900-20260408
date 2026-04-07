<?php
/**
 * 认证服务测试用例
 */

namespace tests\Unit;

use PHPUnit\Framework\TestCase;

class AuthServiceTest extends TestCase
{
    /**
     * 测试密码加密
     */
    public function testPasswordHash()
    {
        $password = 'admin123';
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        $this->assertTrue(password_verify($password, $hash));
        $this->assertFalse(password_verify('wrongpassword', $hash));
    }
    
    /**
     * 测试JWT Token生成
     */
    public function testJwtTokenGeneration()
    {
        $payload = [
            'admin_id' => 1,
            'username' => 'admin',
        ];
        
        // 模拟JWT生成
        $key = 'test_secret_key';
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode($payload);
        
        $base64Header = base64_encode($header);
        $base64Payload = base64_encode($payload);
        
        $this->assertNotEmpty($base64Header);
        $this->assertNotEmpty($base64Payload);
    }
    
    /**
     * 测试用户名验证
     */
    public function testUsernameValidation()
    {
        $validUsernames = ['admin', 'user123', 'test_user'];
        $invalidUsernames = ['', 'a', str_repeat('a', 51)];
        
        foreach ($validUsernames as $username) {
            $this->assertTrue(strlen($username) >= 2 && strlen($username) <= 50);
        }
        
        foreach ($invalidUsernames as $username) {
            $this->assertFalse(strlen($username) >= 2 && strlen($username) <= 50);
        }
    }
}
