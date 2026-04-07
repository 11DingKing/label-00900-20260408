<?php
return [
    'app_host'         => env('app.host', ''),
    'app_debug'        => env('app.debug', false),
    'app_trace'        => env('app.trace', false),
    'default_timezone' => 'Asia/Shanghai',
    'default_app'      => 'api',
    'app_map'          => [],
    'deny_app_list'    => [],
    'exception_tmpl'   => app()->getThinkPath() . 'tpl/think_exception.tpl',
    'error_message'    => '页面错误！请稍后再试～',
    'show_error_msg'   => false,
];
