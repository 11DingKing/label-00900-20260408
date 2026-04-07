<?php
return [
    'key'        => env('jwt.key', 'website_secret_key_2024'),
    'expire'     => env('jwt.expire', 7200),
    'algorithm'  => 'HS256',
];
