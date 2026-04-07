<?php
declare(strict_types=1);

namespace app\middleware;

use think\facade\Log;
use think\Request;
use think\Response;

/**
 * 操作日志中间件
 * 记录增删改操作
 */
class OperationLog
{
    /**
     * 需要记录的操作方法
     */
    protected $logMethods = ['POST', 'PUT', 'DELETE', 'PATCH'];
    
    public function handle(Request $request, \Closure $next): Response
    {
        $response = $next($request);
        
        // 只记录增删改操作
        if (!in_array($request->method(), $this->logMethods)) {
            return $response;
        }
        
        $adminId = $request->adminId ?? 0;
        $ip = get_client_ip();
        
        $logData = [
            'admin_id'   => $adminId,
            'ip'         => $ip,
            'method'     => $request->method(),
            'uri'        => $request->pathinfo(),
            'controller' => $request->controller(),
            'action'     => $request->action(),
            'params'     => $this->filterParams($request->param()),
            'status'     => $response->getCode() < 400 ? 'success' : 'failed',
        ];
        
        $message = sprintf(
            '[Operation] Admin:%d %s %s - %s',
            $adminId,
            $request->method(),
            $request->pathinfo(),
            $logData['status']
        );
        
        Log::channel('file')->info($message, $logData);
        
        return $response;
    }
    
    /**
     * 过滤参数
     */
    private function filterParams(array $params): array
    {
        // 移除敏感字段
        unset($params['password'], $params['token']);
        
        // 截断过长的内容字段
        if (isset($params['content']) && strlen($params['content']) > 200) {
            $params['content'] = substr($params['content'], 0, 200) . '...';
        }
        
        return $params;
    }
}
