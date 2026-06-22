<?php

use think\facade\Env;

return [
    'default' => Env::get('database.type', 'mysql'),
    'connections' => [
        'mysql' => [
            'type' => 'mysql',
            'hostname' => Env::get('database.host', '127.0.0.1'),
            'database' => Env::get('database.name', 'photo_portfolio'),
            'username' => Env::get('database.user', 'root'),
            'password' => Env::get('database.pass', ''),
            'hostport' => Env::get('database.port', '3306'),
            'charset' => Env::get('database.charset', 'utf8mb4'),
            'prefix' => '',
            'debug' => Env::get('app_debug', false),
            'params' => [
                PDO::ATTR_TIMEOUT => (int) Env::get('database.timeout', 5),
                PDO::ATTR_PERSISTENT => (bool) Env::get('database.persistent', false),
            ],
        ],
    ],
];
