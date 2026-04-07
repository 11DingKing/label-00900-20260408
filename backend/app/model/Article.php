<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

class Article extends Model
{
    protected $table = 'ws_article';
    protected $pk = 'id';
    
    protected $type = [
        'id'          => 'integer',
        'category_id' => 'integer',
        'sort'        => 'integer',
        'status'      => 'integer',
        'view_count'  => 'integer',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];
    
    public static function onBeforeInsert(Model $model): void
    {
        $model->created_at = date('Y-m-d H:i:s');
        $model->updated_at = date('Y-m-d H:i:s');
        $model->view_count = $model->view_count ?? 0;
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
        return $this->belongsTo(ArticleCategory::class, 'category_id', 'id');
    }
    
    /**
     * 增加浏览量
     */
    public function incrementView(): void
    {
        $this->inc('view_count')->update();
    }
}
