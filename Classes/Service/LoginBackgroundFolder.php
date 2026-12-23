<?php

declare(strict_types=1);

namespace Ideative\T3BeLogin\Service;

use Psr\Log\LoggerInterface;
use Throwable;
use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\Resource\File;
use TYPO3\CMS\Core\Resource\Folder;
use TYPO3\CMS\Core\Resource\StorageRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\Utility\PathUtility;

/**
 * Images of the FAL folder used as login background: direct files only, JPG, JPEG, PNG or WebP.
 */
final readonly class LoginBackgroundFolder
{
    /** @var list<string> */
    private const RASTER_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public function __construct(
        private StorageRepository $storageRepository,
        private LoggerInterface $logger,
    ) {
    }

    public function hasImages(string $combinedIdentifier): bool
    {
        return $this->pickRandomImageUrl($combinedIdentifier) !== '';
    }

    /**
     * @return string Public URL, empty when the folder cannot be read or has no usable image
     */
    public function pickRandomImageUrl(string $combinedIdentifier): string
    {
        if ($combinedIdentifier === '') {
            return '';
        }
        ['storageUid' => $storageUid, 'folderIdentifier' => $folderIdentifier] = $this->parseCombinedIdentifier(
            $combinedIdentifier
        );

        try {
            $storage = $this->storageRepository->getStorageObject($storageUid, [], $folderIdentifier);
            // The login page is rendered without an authenticated backend user: StoragePermissionsAspect then enables
            // the permission checks and denies every folder (no file mounts). They are disabled only for this lookup.
            $previousEvaluatePermissions = $storage->getEvaluatePermissions();
            $storage->setEvaluatePermissions(false);
            try {
                $images = $this->listImages($storage->getFolder($folderIdentifier));
                if ($images === []) {
                    return '';
                }

                return (string)$images[random_int(0, count($images) - 1)]->getPublicUrl();
            } finally {
                $storage->setEvaluatePermissions($previousEvaluatePermissions);
            }
        } catch (Throwable $e) {
            $this->logger->notice('id_be_login: FAL login background folder "{folder}" could not be read.', [
                'folder' => $combinedIdentifier,
                'exception' => $e,
            ]);

            return '';
        }
    }

    /**
     * Same rules as {@see \TYPO3\CMS\Core\Resource\ResourceFactory::getFolderObjectFromCombinedIdentifier()}.
     *
     * @return array{storageUid: int, folderIdentifier: string}
     */
    private function parseCombinedIdentifier(string $identifier): array
    {
        $parts = GeneralUtility::trimExplode(':', $identifier);
        if (count($parts) === 2) {
            return ['storageUid' => (int)$parts[0], 'folderIdentifier' => $parts[1]];
        }

        $folderIdentifier = $parts[0];
        if (str_starts_with($folderIdentifier, Environment::getPublicPath() . '/')) {
            $folderIdentifier = PathUtility::stripPathSitePrefix($folderIdentifier);
        }

        return ['storageUid' => 0, 'folderIdentifier' => $folderIdentifier];
    }

    /**
     * @return list<File>
     */
    private function listImages(Folder $folder): array
    {
        // Without a backend user, the filters of the user and of the storage would hide most files
        $files = $folder->getFiles(0, 0, Folder::FILTER_MODE_NO_FILTERS);

        return array_values(array_filter(
            $files,
            static fn(mixed $file): bool => $file instanceof File
                && !$file->isMissing()
                && in_array(strtolower($file->getExtension()), self::RASTER_EXTENSIONS, true)
        ));
    }
}
