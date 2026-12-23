<?php

declare(strict_types=1);

use Ideative\T3BeLogin\Controller\LoginAppearanceController;

return [
    'id_be_login' => [
        'parent' => 'system',
        'position' => ['after' => 'extensionmanager'],
        'access' => 'systemMaintainer',
        'path' => '/module/system/login-appearance',
        'iconIdentifier' => 'module-id-be-login',
        'labels' => 'id_be_login.modules.login_appearance',
        'routes' => [
            '_default' => [
                'target' => LoginAppearanceController::class . '::handleRequest',
            ],
        ],
    ],
];
