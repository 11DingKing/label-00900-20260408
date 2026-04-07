<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

class ArticleCategory extends Model
{
    protected $table = 'ws_article_category';
    protected $pk = 'id';
    
    protected $type = [
        'id'         => 'integer',
        'parent_id'  => 'integer',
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
     * 关联文章
     */
    public function articles()
    {
        return $this->hasMany(Article::class, 'category_id', 'id');
    }
    
    /**
     * 子分类
     */
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id', 'id');
    }
}
