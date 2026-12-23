<?php

declare(strict_types=1);

namespace Ideative\T3BeLogin\EventListener;

use Ideative\T3BeLogin\LoginBackgroundSource;
use Ideative\T3BeLogin\LoginPageRoutes;
use Ideative\T3BeLogin\LoginRemoteBackgroundProvider;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Configuration\Exception\ExtensionConfigurationExtensionNotConfiguredException;
use TYPO3\CMS\Core\Configuration\Exception\ExtensionConfigurationPathDoesNotExistException;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Directive;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\Event\PolicyMutatedEvent;
use TYPO3\CMS\Core\Security\ContentSecurityPolicy\UriValue;

/**
 * Remote login backgrounds load cross-origin images (redirects included): the backend Content-Security-Policy
 * must allow the hosts of the chosen service, only on the login pages and only while the remote source is used.
 */
#[AsEventListener(identifier: 'id-be-login/remote-background-policy')]
final readonly class RemoteBackgroundPolicyListener
{
    public function __construct(
        private ExtensionConfiguration $extensionConfiguration,
    ) {
    }

    public function __invoke(PolicyMutatedEvent $event): void
    {
        if (!$event->scope->type->isBackend() || !LoginPageRoutes::isLoginPage($event->request)) {
            return;
        }
        try {
            $settings = $this->extensionConfiguration->get('id_be_login');
        } catch (ExtensionConfigurationExtensionNotConfiguredException|ExtensionConfigurationPathDoesNotExistException) {
            return;
        }
        if (!is_array($settings) || ($settings['loginBackgroundSource'] ?? '') !== LoginBackgroundSource::REMOTE) {
            return;
        }

        $hosts = LoginRemoteBackgroundProvider::hosts((string)($settings['loginBackgroundRemoteProvider'] ?? ''));
        $event->setCurrentPolicy($event->getCurrentPolicy()->extend(
            Directive::ImgSrc,
            ...array_map(static fn(string $host): UriValue => new UriValue($host), $hosts)
        ));
    }
}
