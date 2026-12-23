<?php

declare(strict_types=1);

namespace Ideative\T3BeLogin;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Backend\Routing\Route;

/**
 * Backend routes that show the login card: login form, password reset and multi-factor authentication.
 */
final class LoginPageRoutes
{
    /** Styled through the login provider event of the core. */
    private const LOGIN = ['login', 'login_frameset'];

    /** The core dispatches no event for these pages. */
    private const WITHOUT_EVENT = [
        'password_forget',
        'password_forget_initiate_reset',
        'password_reset_validate',
        'password_reset_finish',
        'auth_mfa',
        'setup_mfa',
    ];

    public static function isLoginPage(?ServerRequestInterface $request): bool
    {
        return in_array(self::identifier($request), [...self::LOGIN, ...self::WITHOUT_EVENT], true);
    }

    public static function isLoginPageWithoutEvent(ServerRequestInterface $request): bool
    {
        return in_array(self::identifier($request), self::WITHOUT_EVENT, true);
    }

    private static function identifier(?ServerRequestInterface $request): string
    {
        $route = $request?->getAttribute('route');

        return $route instanceof Route ? (string)$route->getOption('_identifier') : '';
    }
}
