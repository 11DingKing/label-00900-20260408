<?php
declare(strict_types=1);

namespace app\middleware;

use app\model\RequestLog as RequestLogModel;
use think\facade\Log;
use think\Request;
use think\Response;

/**
 * 请求日志中间件
 * 记录所有API请求的详细信息
 */
class RequestLog
{
    public function handle(Request $request, \Closure $next): Response
    {
        $startTime = microtime(true);
        $ip = get_client_ip();
        
        // 执行请求
        $response = $next($request);
        
        // 计算执行时间
        $duration = round((microtime(true) - $startTime) * 1000, 2);
        
        // 记录日志
        $logData = [
            'ip'            => $ip,
            'uri'           => $request->pathinfo(),
            'method'        => $request->method(),
            'params'        => $this->filterSensitiveData($request->param()),
            'response_code' => $response->getCode(),
            'duration'      => $duration . 'ms',
            'user_agent'    => $request->header('user-agent', ''),
        ];
        
        // 写入文件日志
        Log::channel('file')->info('[Request] ' . json_encode($logData, JSON_UNESCAPED_UNICODE));
        
        // 写入数据库日志（仅记录关键信息）
        try {
            RequestLogModel::create([
                'ip'            => $ip,
                'uri'           => substr($request->pathinfo(), 0, 500),
                'method'        => $request->method(),
                'response_code' => $response->getCode(),
            ]);
        } catch (\Exception $e) {
            Log::error('[RequestLog] Database write failed: ' . $e->getMessage());
        }
        
        return $response;
    }
    
    /**
     * 过滤敏感数据
     */
    private function filterSensitiveData(array $data): array
    {
        $sensitiveKeys = ['password', 'token', 'secret', 'key'];
        
        foreach ($data as $key => $value) {
            $keyStr = (string)$key;
            if (in_array(strtolower($keyStr), $sensitiveKeys)) {
                $data[$key] = '******';
            } elseif (is_array($value)) {
                $data[$key] = $this->filterSensitiveData($value);
            }
        }
        
        return $data;
    }
}
