<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

class RequestLog extends Model
{
    protected $table = 'ws_request_log';
    protected $pk = 'id';
    
    protected $type = [
        'id'            => 'integer',
        'response_code' => 'integer',
        'created_at'    => 'datetime',
    ];
    
    public static function onBeforeInsert(Model $model): void
    {
        $model->created_at = date('Y-m-d H:i:s');
    }
    
    /**
     * 记录请求日志
     */
    public static function log(string $ip, string $uri, string $method, int $code): void
    {
        self::create([
            'ip'            => $ip,
            'uri'           => $uri,
            'method'        => $method,
            'response_code' => $code,
        ]);
    }
}
