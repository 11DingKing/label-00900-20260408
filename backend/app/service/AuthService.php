<?php
declare(strict_types=1);

namespace app\service;

use app\model\AdminUser;
use think\facade\Log;

class AuthService
{
    /**
     * 管理员登录
     */
    public function login(string $username, string $password): array
    {
        $admin = AdminUser::where('username', $username)->find();
        
        if (!$admin) {
            throw new \Exception('用户名或密码错误');
        }
        
        if ($admin->status !== 1) {
            throw new \Exception('账号已被禁用');
        }
        
        if (!$admin->verifyPassword($password)) {
            throw new \Exception('用户名或密码错误');
        }
        
        $token = create_token([
            'admin_id' => $admin->id,
            'username' => $admin->username,
            'nickname' => $admin->nickname,
        ]);
        
        Log::info("[Auth] Admin login: {$admin->username}");
        
        return [
            'token'    => $token,
            'admin_id' => $admin->id,
            'username' => $admin->username,
            'nickname' => $admin->nickname,
        ];
    }
    
    /**
     * 获取管理员信息
     */
    public function getAdminInfo(int $adminId): ?AdminUser
    {
        return AdminUser::find($adminId);
    }
}
