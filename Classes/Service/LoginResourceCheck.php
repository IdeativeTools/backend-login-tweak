<?php

declare(strict_types=1);

namespace Ideative\T3BeLogin\Service;

use TYPO3\CMS\Core\SystemResource\Exception\SystemResourceException;
use TYPO3\CMS\Core\SystemResource\SystemResourceFactory;
use TYPO3\CMS\Core\SystemResource\Type\SystemResourceInterface;

/**
 * Tells why an image or logo path would not be displayed on the login page, to warn the administrator on save.
 */
final readonly class LoginResourceCheck
{
    public const NOT_FOUND = 'notFound';

    public const EXTERNAL = 'external';

    public const NOT_IMAGE = 'notImage';

    public const FOLDER_WITHOUT_IMAGES = 'folderWithoutImages';

    public function __construct(
        private SystemResourceFactory $systemResourceFactory,
        private LoginBackgroundFolder $loginBackgroundFolder,
    ) {
    }

    /**
     * @return self::NOT_FOUND|self::EXTERNAL|self::NOT_IMAGE|null null when nothing is wrong
     */
    public function findProblem(string $path, string $currentHost): ?string
    {
        if ($path === '') {
            return null;
        }
        if (self::isExternal($path, $currentHost)) {
            return self::EXTERNAL;
        }
        try {
            $resource = $this->systemResourceFactory->createPublicResource($path);
            if ($resource instanceof SystemResourceInterface) {
                // Throws an exception when the file does not exist
                $resource->getMimeType();
                if (!$resource->isImage()) {
                    return self::NOT_IMAGE;
                }
            }
        } catch (SystemResourceException) {
            return self::NOT_FOUND;
        }

        return null;
    }

    /**
     * @return self::FOLDER_WITHOUT_IMAGES|null null when nothing is wrong
     */
    public function findFolderProblem(string $combinedIdentifier): ?string
    {
        return $this->loginBackgroundFolder->hasImages($combinedIdentifier) ? null : self::FOLDER_WITHOUT_IMAGES;
    }

    /**
     * The Content-Security-Policy of the backend blocks the images of other hosts.
     */
    public static function isExternal(string $path, string $currentHost): bool
    {
        if (preg_match('#^(?:URI:)?(?:https?:)?//([^/?\#]+)#i', $path, $matches) !== 1) {
            return false;
        }

        return strcasecmp($matches[1], $currentHost) !== 0;
    }
}
