<?php
declare(strict_types=1);

namespace app\api\controller;

use app\service\AuthService;
use app\validate\LoginValidate;
use think\exception\ValidateException;

class AuthController extends BaseController
{
    protected $authService;
    
    protected function initialize()
    {
        $this->authService = new AuthService();
    }
    
    /**
     * 管理员登录
     */
    public function login()
    {
        $data = $this->request->post();
        
        try {
            validate(LoginValidate::class)->check($data);
        } catch (ValidateException $e) {
            return error($e->getError(), 422);
        }
        
        try {
            $result = $this->authService->login($data['username'], $data['password']);
            return success($result, '登录成功');
        } catch (\Exception $e) {
            return error($e->getMessage());
        }
    }
    
    /**
     * 退出登录
     */
    public function logout()
    {
        return success([], '退出成功');
    }
    
    /**
     * 获取当前用户信息
     */
    public function info()
    {
        $adminId = $this->getAdminId();
        $admin = $this->authService->getAdminInfo($adminId);
        
        if (!$admin) {
            return error('用户不存在', 404);
        }
        
        return success([
            'id'       => $admin->id,
            'username' => $admin->username,
            'nickname' => $admin->nickname,
        ]);
    }
}
