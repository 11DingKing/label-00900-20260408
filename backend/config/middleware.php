<?php
return [
    'alias'    => [
        'jwt'           => app\middleware\JwtAuth::class,
        'ip_check'      => app\middleware\IpCheck::class,
        'throttle'      => app\middleware\Throttle::class,
        'operation_log' => app\middleware\OperationLog::class,
        'request_log'   => app\middleware\RequestLog::class,
    ],
    'priority' => [],
];
