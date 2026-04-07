<?php
return [
    'default'      => env('log.channel', 'file'),
    'channels'     => [
        'file' => [
            'type'           => 'File',
            'path'           => '',
            'single'         => false,
            'file_size'      => 2097152,
            'time_format'    => 'c',
            'format'         => '[%s][%s] %s',
            'realtime_write' => false,
        ],
    ],
];
