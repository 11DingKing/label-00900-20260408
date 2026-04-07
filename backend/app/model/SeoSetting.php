<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

class SeoSetting extends Model
{
    protected $table = 'ws_seo_setting';
    protected $pk = 'id';
    
    protected $type = [
        'id'         => 'integer',
        'updated_at' => 'datetime',
    ];
    
    public static function onBeforeInsert(Model $model): void
    {
        $model->updated_at = date('Y-m-d H:i:s');
    }
    
    public static function onBeforeUpdate(Model $model): void
    {
        $model->updated_at = date('Y-m-d H:i:s');
    }
}
