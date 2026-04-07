<?php
declare(strict_types=1);

namespace app\validate;

use think\Validate;

class ArticleValidate extends Validate
{
    protected $rule = [
        'title'       => 'require|max:200',
        'content'     => 'require',
        'category_id' => 'require|integer',
        'cover'       => 'max:500',
        'keywords'    => 'max:200',
        'description' => 'max:500',
        'sort'        => 'integer',
        'status'      => 'in:0,1',
    ];
    
    protected $message = [
        'title.require'       => '标题不能为空',
        'title.max'           => '标题最多200个字符',
        'content.require'     => '内容不能为空',
        'category_id.require' => '请选择分类',
        'category_id.integer' => '分类ID格式错误',
    ];
    
    protected $scene = [
        'create' => ['title', 'content', 'category_id'],
        'update' => ['title', 'content', 'category_id'],
    ];
}
