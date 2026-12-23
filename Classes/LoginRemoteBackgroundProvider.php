<?php

declare(strict_types=1);

namespace Ideative\T3BeLogin;

/**
 * Stored as loginBackgroundRemoteProvider when loginBackgroundSource is remote.
 *
 * @see locallang_be.xlf settings.loginBackgroundRemoteProvider.{labelSuffix}
 */
final class LoginRemoteBackgroundProvider
{
    public const PICSUM = 'picsum';

    public const DANIELPETRICA = 'danielpetrica';

    /** @var array<string, string> */
    private const VALUE_TO_LABEL_SUFFIX = [
        self::PICSUM => 'picsum',
        self::DANIELPETRICA => 'danielpetrica',
    ];

    public static function isValid(string $value): bool
    {
        return isset(self::VALUE_TO_LABEL_SUFFIX[$value]);
    }

    /**
     * Hosts that deliver the images, redirects included. An unknown value counts as Lorem Picsum, as on the login page.
     *
     * @return list<string>
     */
    public static function hosts(string $provider): array
    {
        return match ($provider) {
            // The final image is often on Unsplash
            self::DANIELPETRICA => ['random.danielpetrica.com', 'images.unsplash.com', '*.unsplash.com'],
            // picsum.photos redirects to *.picsum.photos (e.g. fastly.picsum.photos)
            default => ['picsum.photos', '*.picsum.photos'],
        };
    }

    /**
     * @return list<array{value: string, labelSuffix: string}>
     */
    public static function optionsForForm(): array
    {
        $options = [];
        foreach (self::VALUE_TO_LABEL_SUFFIX as $value => $labelSuffix) {
            $options[] = ['value' => $value, 'labelSuffix' => $labelSuffix];
        }

        return $options;
    }
}
