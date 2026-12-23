<?php

declare(strict_types=1);

namespace Ideative\T3BeLogin;

/**
 * Validates login-related hex colors stored in extension configuration (3- or 6-digit #RGB).
 */
final class LoginHexColor
{
    public static function isValid(string $color): bool
    {
        return (bool)preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/D', $color);
    }

    /**
     * Whether black text has a better contrast than white text on this color (WCAG relative luminance).
     * The color must be valid, see {@see isValid()}.
     */
    public static function isLight(string $color): bool
    {
        $hex = substr($color, 1);
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        $channels = array_map(
            static function (string $channel): float {
                $value = hexdec($channel) / 255;

                return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
            },
            str_split($hex, 2)
        );
        $luminance = 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];

        return ($luminance + 0.05) / 0.05 > 1.05 / ($luminance + 0.05);
    }
}
