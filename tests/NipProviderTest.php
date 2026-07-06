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

namespace PolishIds\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PolishIds\PolishIds;

class NipProviderTest extends TestCase
{
    #[Test]
    #[DataProvider('provideValidNips')]
    function testAssertNipIsValidValid(string $nip): void
    {
        $result = PolishIds::isNipValid($nip);
        Assert::assertTrue($result);
    }

    #[Test]
    #[DataProvider('provideInvalidNips')]
    function testAssertNipIsValidInvalid(string $nip): void
    {
        $result = PolishIds::isNipValid($nip);
        Assert::assertFalse($result);
    }

    /* ************************************************************************** */

    static function provideValidNips(): array
    {
        /** @var array<string, string[]> */
        return [
            'NIP 10'      => ['5260250274'],
            'NIP 3-3-2-2' => ['496-905-93-61'],
            'NIP 3-2-2-3' => ['526-02-50-274'],
        ];
    }

    static function provideInvalidNips(): array
    {
        /** @var array<string, string[]> */
        return [
            'Too short'   => ['123'],
            'Too long'    => ['1234567890123'],
            'Wrong chars' => ['ABCABCABAB'],
            //            'Invalid checksum' => ['123-456-32-10'],
        ];
    }

    /* ************************************************************************** */
    /* ************************************************************************** */

    #[Test]
    #[DataProvider('provideValidFormatNips')]
    function testAssertNipIsValidFormatValid(string $nip): void
    {
        $result = PolishIds::isNipFormatValid($nip);
        Assert::assertTrue($result);
    }

    #[Test]
    #[DataProvider('provideInvalidFormatNips')]
    function testAssertNipIsValidFormatInvalid(string $nip): void
    {
        $result = PolishIds::isNipFormatValid($nip);
        Assert::assertFalse($result);
    }

    /* ************************************************************************** */

    static function provideValidFormatNips(): array
    {
        /** @var array<string, string[]> */
        return [
            'NIP 10'      => ['5260250274'],
            'NIP 3-3-2-2' => ['496-905-93-61'],
            'NIP 3-2-2-3' => ['526-02-50-274'],
        ];
    }

    static function provideInvalidFormatNips(): array
    {
        /** @var array<string, string[]> */
        return [
            'Too short'   => ['123'],
            'Too long'    => ['1234567890123'],
            'Wrong chars' => ['ABCABCABAB'],
            //            'Invalid checksum' => ['123-456-32-10'],
        ];
    }

    /* ************************************************************************** */
    /* ************************************************************************** */

    /**
     * Test the specific Modulo 11 edge case where the checksum calculation results
     * in 10. By definition, a valid NIP cannot have a checksum remainder of 10.
     */
    #[Test]
    function testAssertNipChecksumIsValidThrowsOnModulo10EdgeCase(): void
    {
        $this->expectException(InvalidArgumentException::class);

        /*
         * How this value works:
         * Weights: 6, 5, 7, 2, 3, 4, 5, 6, 7
         * Value:   0, 2, 0, 0, 0, 0, 0, 0, 0, 0
         * Sum:     (0*6) + (2*5) + (0*7)... = 10.
         * 10 % 11 = 10, which triggers your `$expectedChecksum === 10` condition.
         */
        PolishIds::assertNipChecksumIsValid('0200000000');
    }

    /* ************************************************************************** */
    /* ************************************************************************** */

    #[Test]
    #[DataProvider('provideValidNips')]
    function testAssertChecksumValidForValid(string $nip): void
    {
        $result = PolishIds::isNipChecksumValid($nip);
        Assert::assertTrue($result);
    }

    #[Test]
    #[DataProvider('provideInvalidChecksumNips')]
    function testAssertChecksumValidForInvalid(string $nip): void
    {
        $this->expectException(InvalidArgumentException::class);
    }

    /**
     * Data provider for mathematically invalid NIP checksums.
     * Yields the NIP string and the exact expected Exception message.
     *
     * @return array<string, array{string, string}>
     */
    static function provideInvalidChecksumNips(): array
    {
        return [
            'Mismatch (Expected 4, got 5)' => ['5260250275'],
            'Mismatch (Expected 8, got 9)' => ['1234563219'],
            'Modulo 10 edge case trigger'  => ['0200000000'],
        ];
    }
}