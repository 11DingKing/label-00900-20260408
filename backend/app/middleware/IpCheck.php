<?php
declare(strict_types=1);

namespace app\middleware;

use app\model\IpBlacklist;
use think\Request;
use think\Response;

class IpCheck
{
    public function handle(Request $request, \Closure $next): Response
    {
        $ip = get_client_ip();
        
        // 无法获取IP直接断开连接，不做任何回复
        // 根据Prompt要求："凡事获取不到请求客户的ip的直接不做回复"
        if (empty($ip)) {
            // 直接关闭连接，不输出任何内容
            if (function_exists('fastcgi_finish_request')) {
                fastcgi_finish_request();
            }
            exit;
        }
        
        // 检查IP黑名单
        $blacklist = IpBlacklist::where('ip', $ip)
            ->where(function($query) {
                $query->whereNull('expire_at')
                    ->whereOr('expire_at', '>', date('Y-m-d H:i:s'));
            })
            ->find();
            
        if ($blacklist) {
            return json([
                'code' => 403,
                'msg'  => '您的IP已被封禁：' . ($blacklist->reason ?: '违规操作'),
                'data' => []
            ])->code(403);
        }
        
        // 将IP存入请求对象
        $request->clientIp = $ip;
        
        return $next($request);
    }
}
