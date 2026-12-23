<?php

/** @noinspection PhpInternalEntityUsedInspection */

declare(strict_types=1);

namespace Ideative\T3BeLogin\Service;

use Throwable;
use TYPO3\CMS\Core\Configuration\ConfigurationManager;
use TYPO3\CMS\Core\Configuration\Exception\SettingsWriteException;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;

/**
 * Persists the login appearance in system/settings.php: the EXT:id_be_login settings and the EXT:backend options
 * they share, so that the extension settings of the core and this module stay aligned.
 *
 * Both are written at once. ExtensionConfiguration::set() writes one extension at a time: a failure of the second
 * write would leave different values. ConfigurationManager is the API it uses itself (internal in the core, like
 * ExtensionConfiguration::set()): this class keeps that call in one place.
 */
final readonly class LoginAppearanceSettingsPersistence
{
    public function __construct(
        private ExtensionConfiguration $extensionConfiguration,
        private ConfigurationManager $configurationManager,
    ) {
    }

    /**
     * @param array<string, string> $settings
     * @return bool Whether the file was written
     * @throws SettingsWriteException When the file is not writable
     */
    public function write(array $settings): bool
    {
        $configurations = [
            'id_be_login' => $settings,
            'backend' => $this->mergeIntoBackendSettings($settings),
        ];
        $pairs = [];
        foreach ($configurations as $extensionKey => $configuration) {
            $pairs['EXTENSIONS/' . $extensionKey] = $configuration;
        }
        if (!$this->configurationManager->setLocalConfigurationValuesByPathValuePairs($pairs)) {
            return false;
        }
        foreach ($configurations as $extensionKey => $configuration) {
            $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS'][$extensionKey] = $configuration;
        }

        return true;
    }

    /**
     * Our `loginButtonColor` is `loginHighlightColor` in EXT:backend.
     *
     * @param array<string, string> $settings
     * @return array<string, mixed>
     */
    private function mergeIntoBackendSettings(array $settings): array
    {
        try {
            $backend = $this->extensionConfiguration->get('backend');
        } catch (Throwable) {
            $backend = [];
        }

        return array_replace(is_array($backend) ? $backend : [], [
            'loginBackgroundImage' => $settings['loginBackgroundImage'] ?? '',
            'loginLogo' => $settings['loginLogo'] ?? '',
            'loginLogoAlt' => $settings['loginLogoAlt'] ?? '',
            'loginFootnote' => $settings['loginFootnote'] ?? '',
            'loginHighlightColor' => $settings['loginButtonColor'] ?? '',
        ]);
    }
}
