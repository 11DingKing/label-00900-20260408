<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

class Document extends Model
{
    protected $table = 'ws_document';
    protected $pk = 'id';
    
    protected $type = [
        'id'          => 'integer',
        'category_id' => 'integer',
        'parent_id'   => 'integer',
        'sort'        => 'integer',
        'status'      => 'integer',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];
    
    public static function onBeforeInsert(Model $model): void
    {
        $model->created_at = date('Y-m-d H:i:s');
        $model->updated_at = date('Y-m-d H:i:s');
        $model->sort = $model->sort ?? 0;
    }
    
    public static function onBeforeUpdate(Model $model): void
    {
        $model->updated_at = date('Y-m-d H:i:s');
    }
    
    /**
     * 关联分类
     */
    public function category()
    {
        return $this->belongsTo(DocumentCategory::class, 'category_id', 'id');
    }
    
    /**
     * 子文档
     */
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id', 'id')->order('sort', 'asc');
    }
}
