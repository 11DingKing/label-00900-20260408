<?php
// 应用公共函数文件

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * 生成JWT Token
 */
function create_token(array $data): string
{
    $config = config('jwt');
    $payload = [
        'iss' => 'website',
        'iat' => time(),
        'exp' => time() + $config['expire'],
        'data' => $data
    ];
    return JWT::encode($payload, $config['key'], $config['algorithm']);
}

/**
 * 解析JWT Token
 */
function parse_token(string $token): array
{
    try {
        $config = config('jwt');
        $decoded = JWT::decode($token, new Key($config['key'], $config['algorithm']));
        return (array)$decoded->data;
    } catch (\Exception $e) {
        return [];
    }
}

/**
 * 获取客户端真实IP
 */
function get_client_ip(): string
{
    $ip = '';
    
    if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $arr = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $ip = trim($arr[0]);
    } elseif (isset($_SERVER['HTTP_X_REAL_IP'])) {
        $ip = $_SERVER['HTTP_X_REAL_IP'];
    } elseif (isset($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (isset($_SERVER['REMOTE_ADDR'])) {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    
    // 验证IP格式
    if (filter_var($ip, FILTER_VALIDATE_IP)) {
        return $ip;
    }
    
    return '';
}

/**
 * 成功响应
 */
function success($data = [], string $msg = 'success'): \think\response\Json
{
    return json([
        'code' => 0,
        'msg'  => $msg,
        'data' => $data
    ]);
}

/**
 * 失败响应
 */
function error(string $msg = 'error', int $code = 1, $data = []): \think\response\Json
{
    return json([
        'code' => $code,
        'msg'  => $msg,
        'data' => $data
    ]);
}

/**
 * 记录操作日志
 */
function log_operation(string $action, string $content = '', int $admin_id = 0): void
{
    \think\facade\Log::info("[Operation] Admin:{$admin_id} Action:{$action} Content:{$content}");
}
