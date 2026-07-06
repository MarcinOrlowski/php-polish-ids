<?php

declare(strict_types=1);

/* ******************************************************************************
 *
 *  █▀▀▄      ▀█   ▀       █        ▀█▀ █▀▀▄
 *  █  █ ▄▀▀▄  █  ▀█  ▄▀▀▄ █▀▀▄      █  █  █ ▄▀▀▄
 *  █▀▀  █  █  █   █   ▀▄  █  █      █  █  █  ▀▄
 *  █    ▀▄▄▀ ▄█▄ ▄█▄ ▀▄▄▀ █  █     ▄█▄ █▄▄▀ ▀▄▄▀
 *
 * ******************************************************************************
 *
 * @author    Marcin Orlowski <mail (#) marcinOrlowski (.) com>
 * @copyright ©2026 Marcin Orlowski
 * @license   https://opensource.org/license/mit MIT
 * @link      https://github.com/MarcinOrlowski/php-polish-ids
 *
 * *************************************************************************** */

namespace PolishIds;

use InvalidArgumentException;
use Throwable;

class PolishIds
{
    /**
     * Asserts given NIP number is valid.
     */
    static function assertNipIsValid(string $value): void
    {
        static::assertNipChecksumIsValid($value);
    }

    /**
     * Ensures the give $value passes domain data validation logic
     */
    static function isNipValid(string $value): bool
    {
        try {
            static::assertNipIsValid($value);
            return true;
        } catch (Throwable) {
            // no-op
        }

        return false;
    }

    /* ************************************************************************** */

    /**
     * @param string $value Value to be checked agains NIP rules.
     *
     * @throws InvalidArgumentException if the NIP format is invalid
     */
    static function assertNipFormatIsValid(string $value): void
    {
        $formats = [
            '/^\d{10}$/',
            '/^\d{3}-\d{3}-\d{2}\-\d{2}$/',
            '/^\d{3}-\d{2}-\d{2}\-\d{3}$/',
        ];

        $value = trim($value);
        $formatOk = false;
        foreach ($formats as $regExp) {
            if (preg_match($regExp, $value)) {
                $formatOk = true;
                break;
            }
        }
        if (!$formatOk) {
            throw new InvalidArgumentException('Unsupported NIP format');
        }
    }

    static function normalizeNip(string $value): string
    {
        static::assertNipFormatIsValid($value);
        return preg_replace('/[^0-9]/', '', $value);
    }

    /**
     * Checks if given value fulfils NIP format rules and format.
     */
    static public function isNipFormatValid(string $value): bool
    {
        try {
            static::assertNipFormatIsValid($value);
            return true;
        } catch (Throwable) {
            // no-op
        }

        return false;
    }

    /* ************************************************************************** */

    /**
     * Validates if given NIP's checksum is correct. Throws exception if not.
     *
     * @param string $value The Vat ID string to validate
     *
     * @throws InvalidArgumentException if the NIP checksum is invalid
     */
    static function assertNipChecksumIsValid(string $value): void
    {
        self::assertNipFormatIsValid($value);
        $value = self::normalizeNip($value);

        // Validation weights for the first 9 digits
        $weights = [
            6,
            5,
            7,
            2,
            3,
            4,
            5,
            6,
            7,
        ];
        $sum = 0;

        for ($i = 0; $i < 9; $i++) {
            $element = $value[$i];
            if (!ctype_digit($element)) {
                throw new InvalidArgumentException(
                    "Non digit in NIP at position {$i}: {$element}");
            }

            $sum += intval($element) * $weights[$i];
        }

        // Calculate the modulo 11 check digit
        $expectedChecksum = $sum % 11;

        // If the remainder is 10, the NIP is invalid by definition
        if ($expectedChecksum === 10) {
            throw new InvalidArgumentException(
                "Invalid NIP checksum: {$value}");
        }

        // The remainder must match the 10th digit of the NIP
        $currentChecksum = (int)$value[9];
        if ($expectedChecksum !== $currentChecksum) {
            $msg = sprintf(
                'Invalid NIP checksum. Expected %d, got %d: %s',
                $expectedChecksum, $currentChecksum, $value);
            throw new InvalidArgumentException($msg);
        }
    }

    /**
     * @param string $value
     *
     * @return bool
     */
    static function isNipChecksumValid(string $value): bool
    {
        try {
            static::assertNipChecksumIsValid($value);
            return true;
        } catch (Throwable) {
            // no-op
        }

        return false;
    }

    /* ************************************************************************** */

}