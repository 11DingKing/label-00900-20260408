<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

class PageConfig extends Model
{
    protected $table = 'ws_page_config';
    protected $pk = 'id';
    
    protected $type = [
        'id'         => 'integer',
        'status'     => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    protected $json = ['config'];
    protected $jsonAssoc = true;
    
    public static function onBeforeInsert(Model $model): void
    {
        $model->created_at = date('Y-m-d H:i:s');
        $model->updated_at = date('Y-m-d H:i:s');
    }
    
    public static function onBeforeUpdate(Model $model): void
    {
        $model->updated_at = date('Y-m-d H:i:s');
    }
}
