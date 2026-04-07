<?php
declare(strict_types=1);

namespace app\middleware;

use think\facade\Cache;
use think\Request;
use think\Response;

class Throttle
{
    /**
     * 请求限流配置
     */
    protected $config = [
        'limit'  => 60,      // 限制次数
        'window' => 60,      // 时间窗口(秒)
    ];

    public function handle(Request $request, \Closure $next): Response
    {
        $ip = get_client_ip();
        if (empty($ip)) {
            return $next($request);
        }
        
        $key = 'throttle:' . md5($ip . $request->pathinfo());
        $count = Cache::get($key, 0);
        
        if ($count >= $this->config['limit']) {
            return json([
                'code' => 429,
                'msg'  => '请求过于频繁，请稍后再试',
                'data' => [
                    'retry_after' => $this->config['window']
                ]
            ])->code(429);
        }
        
        // 增加计数
        if ($count == 0) {
            Cache::set($key, 1, $this->config['window']);
        } else {
            Cache::inc($key);
        }
        
        $response = $next($request);
        
        // 添加限流头信息
        $response->header([
            'X-RateLimit-Limit'     => $this->config['limit'],
            'X-RateLimit-Remaining' => max(0, $this->config['limit'] - $count - 1),
        ]);
        
        return $response;
    }
}
