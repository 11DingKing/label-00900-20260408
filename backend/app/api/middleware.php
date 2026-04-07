<?php
// API应用中间件定义
return [
    \app\middleware\Cors::class,
    \app\middleware\IpCheck::class,
    \app\middleware\Throttle::class,
    \app\middleware\RequestLog::class,
];
