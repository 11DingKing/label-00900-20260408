<?php
declare(strict_types=1);

namespace app\middleware;

use think\Request;
use think\Response;

class JwtAuth
{
    public function handle(Request $request, \Closure $next): Response
    {
        $token = $request->header('Authorization', '');
        
        if (empty($token)) {
            return json([
                'code' => 401,
                'msg'  => '请先登录',
                'data' => []
            ])->code(401);
        }
        
        // 移除Bearer前缀
        if (strpos($token, 'Bearer ') === 0) {
            $token = substr($token, 7);
        }
        
        $data = parse_token($token);
        
        if (empty($data)) {
            return json([
                'code' => 401,
                'msg'  => '登录已过期，请重新登录',
                'data' => []
            ])->code(401);
        }
        
        // 将用户信息存入请求对象
        $request->adminId = $data['admin_id'] ?? 0;
        $request->adminInfo = $data;
        
        return $next($request);
    }
}
