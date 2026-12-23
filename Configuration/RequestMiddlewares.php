<?php

declare(strict_types=1);

return [
    'backend' => [
        'id-be-login/login-page-styles' => [
            'target' => \Ideative\T3BeLogin\Middleware\LoginPageStyleMiddleware::class,
            'after' => [
                'typo3/cms-backend/authentication',
            ],
            'before' => [
                'typo3/cms-core/response-propagation',
            ],
        ],
        'id-be-login/color-scheme-cookie' => [
            'target' => \Ideative\T3BeLogin\Middleware\BackendColorSchemeCookieMiddleware::class,
            'after' => [
                'typo3/cms-backend/response-headers',
            ],
            'before' => [
                'typo3/cms-core/response-propagation',
            ],
        ],
    ],
];
