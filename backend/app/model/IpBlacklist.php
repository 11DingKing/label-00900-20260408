<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

class IpBlacklist extends Model
{
    protected $table = 'ws_ip_blacklist';
    protected $pk = 'id';
    
    protected $type = [
        'id'         => 'integer',
        'expire_at'  => 'datetime',
        'created_at' => 'datetime',
    ];
    
    public static function onBeforeInsert(Model $model): void
    {
        $model->created_at = date('Y-m-d H:i:s');
    }
}
