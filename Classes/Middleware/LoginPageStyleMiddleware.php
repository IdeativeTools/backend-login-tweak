<?php

declare(strict_types=1);

namespace Ideative\T3BeLogin\Middleware;

use Ideative\T3BeLogin\LoginPageRoutes;
use Ideative\T3BeLogin\Service\LoginStyleApplicator;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Random\RandomException;
use TYPO3\CMS\Core\Configuration\Exception\ExtensionConfigurationPathDoesNotExistException;

/**
 * Applies the login appearance to the password reset and multifactor authentication pages, for which the core
 * dispatches no event. The login form itself is handled by
 * {@see \Ideative\T3BeLogin\EventListener\LoginPageStyleInjectionListener}.
 */
final readonly class LoginPageStyleMiddleware implements MiddlewareInterface
{
    public function __construct(
        private LoginStyleApplicator $loginStyleApplicator,
    ) {
    }

    /**
     * @throws ExtensionConfigurationPathDoesNotExistException
     * @throws RandomException
     */
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        if (LoginPageRoutes::isLoginPageWithoutEvent($request)) {
            $this->loginStyleApplicator->applyWithoutEvent($request);
        }

        return $handler->handle($request);
    }
}
