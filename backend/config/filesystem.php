<?php

return [
    'default' => 'public',
    'disks' => [
        'public' => [
            'type' => 'local',
            'root' => app()->getRootPath() . 'public/storage',
            'url' => '/storage',
            'visibility' => 'public',
        ],
    ],
];
