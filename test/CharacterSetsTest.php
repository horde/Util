<?php

declare(strict_types=1);

/**
 * Copyright 2026 Horde LLC (http://www.horde.org/)
 *
 * See the enclosed file LICENSE for license information (LGPL). If you
 * did not receive this file, see http://www.horde.org/licenses/lgpl21.
 */

namespace Horde\Util\Test;

use Horde\Util\CharacterSets;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use UConverter;

/**
 * Tests for the CharacterSets class.
 *
 * @author   Ralf Lang <ralf.lang@ralf-lang.de>
 * @author   Torben Dannhauer <torben@dannhauer.de>
 * @category Horde
 * @license  http://www.horde.org/licenses/lgpl21 LGPL 2.1
 * @package  Util
 */
#[CoversClass(CharacterSets::class)]
class CharacterSetsTest extends TestCase
{
    public function testNormalizeUtf8mb4(): void
    {
        $this->assertEquals('utf-8', CharacterSets::normalize('utf8mb4'));
    }

    public function testNormalizeUtf8mb4CaseInsensitive(): void
    {
        $this->assertEquals('utf-8', CharacterSets::normalize('UTF8MB4'));
        $this->assertEquals('utf-8', CharacterSets::normalize('Utf8Mb4'));
    }

    public function testNormalizeUtf8mb3(): void
    {
        $this->assertEquals('utf-8', CharacterSets::normalize('utf8mb3'));
    }

    public function testNormalizeUtf8NoDash(): void
    {
        $this->assertEquals('utf-8', CharacterSets::normalize('utf8'));
    }

    public function testNormalizeUtf8WithDash(): void
    {
        // utf-8 is already canonical, should return unchanged
        $this->assertEquals('utf-8', CharacterSets::normalize('utf-8'));
    }

    public function testNormalizeUnknownCharset(): void
    {
        // Unknown charsets should pass through unchanged
        $this->assertEquals('iso-8859-1', CharacterSets::normalize('iso-8859-1'));
        $this->assertEquals('windows-1252', CharacterSets::normalize('windows-1252'));
    }

    public function testNormalizeUnknown8bit(): void
    {
        $this->assertEquals('iso-8859-1', CharacterSets::normalize('unknown-8bit'));
        $this->assertEquals('iso-8859-1', CharacterSets::normalize('UNKNOWN-8BIT'));
    }

    public function testToMbstring(): void
    {
        // toMbstring should normalize utf8mb4 → utf-8
        $this->assertEquals('utf-8', CharacterSets::toMbstring('utf8mb4'));
        $this->assertEquals('utf-8', CharacterSets::toMbstring('UTF8MB4'));
    }

    public function testToMbstringPreservesOtherCharsets(): void
    {
        // Non-normalized charsets should pass through
        $this->assertEquals('iso-8859-1', CharacterSets::toMbstring('iso-8859-1'));
    }

    public function testToUConverterWindows1258(): void
    {
        $this->assertEquals('cp1258', CharacterSets::toUConverter('windows-1258'));
        $this->assertEquals('cp1258', CharacterSets::toUConverter('Windows-1258'));
    }

    public function testToUConverterWindows1252(): void
    {
        $this->assertEquals('cp1252', CharacterSets::toUConverter('windows-1252'));
        $this->assertEquals('cp1252', CharacterSets::toUConverter('Windows-1252'));
    }

    /**
     * windows-125x names are ambiguous ICU aliases. cp125x is the name
     * UConverter selects, and it does not emit a warning.
     */
    public function testToUConverterWindowsCodePages(): void
    {
        foreach (self::windowsCodePages() as [$alias, $canonical]) {
            $this->assertEquals($canonical, CharacterSets::toUConverter($alias));
            $this->assertEquals($canonical, CharacterSets::toUConverter(strtoupper($alias)));
        }
    }

    public function testMappedWindowsCodePagesDoNotWarn(): void
    {
        if (!class_exists(UConverter::class)) {
            $this->markTestSkipped('The intl extension is required.');
        }

        $warnings = [];
        set_error_handler(static function (int $errno, string $errstr) use (&$warnings): bool {
            $warnings[] = $errstr;
            return true;
        });
        try {
            foreach (self::windowsCodePages() as [$alias]) {
                $converter = new UConverter('UTF-8', CharacterSets::toUConverter($alias));
                $this->assertSame('A', $converter->convert('A'));
            }
            // 0x8A is Š in windows-1250. The mapped name must keep that.
            $centralEuropean = new UConverter('UTF-8', CharacterSets::toUConverter('windows-1250'));
            $this->assertSame('Š', $centralEuropean->convert("\x8A"));
        } finally {
            restore_error_handler();
        }

        $this->assertSame([], $warnings);
    }

    /**
     * @return array<int, array{0: string, 1: string}>
     */
    public static function windowsCodePages(): array
    {
        return [
            ['windows-1250', 'cp1250'],
            ['windows-1251', 'cp1251'],
            ['windows-1252', 'cp1252'],
            ['windows-1253', 'cp1253'],
            ['windows-1254', 'cp1254'],
            ['windows-1255', 'cp1255'],
            ['windows-1256', 'cp1256'],
            ['windows-1257', 'cp1257'],
            ['windows-1258', 'cp1258'],
        ];
    }

    public function testToUConverterTis620(): void
    {
        $this->assertEquals('windows-874-2000', CharacterSets::toUConverter('tis620'));
        $this->assertEquals('windows-874-2000', CharacterSets::toUConverter('TIS-620'));
    }

    public function testToUConverterPreservesUnambiguousCharsets(): void
    {
        $this->assertEquals('iso-8859-1', CharacterSets::toUConverter('iso-8859-1'));
        $this->assertEquals('utf-8', CharacterSets::toUConverter('utf8mb4'));
    }
}
