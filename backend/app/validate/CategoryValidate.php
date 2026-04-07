<?php
declare(strict_types=1);

namespace app\validate;

use think\Validate;

class CategoryValidate extends Validate
{
    protected $rule = [
        'name'      => 'require|max:50',
        'parent_id' => 'integer',
        'sort'      => 'integer',
        'status'    => 'in:0,1',
    ];
    
    protected $message = [
        'name.require' => '分类名称不能为空',
        'name.max'     => '分类名称最多50个字符',
    ];
    
    protected $scene = [
        'create' => ['name'],
        'update' => ['name'],
    ];
}
