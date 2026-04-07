<?php
declare(strict_types=1);

namespace app\validate;

use think\Validate;

class PageConfigValidate extends Validate
{
    protected $rule = [
        'page_key'  => 'require|max:50|alphaNum',
        'page_name' => 'require|max:100',
        'config'    => 'require|array',
        'status'    => 'in:0,1',
    ];
    
    protected $message = [
        'page_key.require'  => '页面标识不能为空',
        'page_key.max'      => '页面标识最多50个字符',
        'page_key.alphaNum' => '页面标识只能是字母和数字',
        'page_name.require' => '页面名称不能为空',
        'page_name.max'     => '页面名称最多100个字符',
        'config.require'    => '配置不能为空',
        'config.array'      => '配置格式错误',
    ];
    
    protected $scene = [
        'create' => ['page_key', 'page_name', 'config'],
        'update' => ['page_name', 'config'],
    ];
}
