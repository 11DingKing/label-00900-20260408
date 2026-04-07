<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

class DocumentCategory extends Model
{
    protected $table = 'ws_document_category';
    protected $pk = 'id';
    
    protected $type = [
        'id'         => 'integer',
        'sort'       => 'integer',
        'status'     => 'integer',
        'created_at' => 'datetime',
    ];
    
    public static function onBeforeInsert(Model $model): void
    {
        $model->created_at = date('Y-m-d H:i:s');
        $model->sort = $model->sort ?? 0;
    }
    
    /**
     * 关联文档
     */
    public function documents()
    {
        return $this->hasMany(Document::class, 'category_id', 'id');
    }
}
