<?php

declare(strict_types=1);

/**
 * Copyright (c) 2021-2026 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/phpunit-slow-test-detector
 */

namespace Ergebnis\PHPUnit\SlowTestDetector\Test\Unit\Renderer;

use Ergebnis\PHPUnit\SlowTestDetector\Renderer;
use Ergebnis\PHPUnit\SlowTestDetector\Test;
use PHPUnit\Framework;

/**
 * @covers \Ergebnis\PHPUnit\SlowTestDetector\Renderer\Sanitizer
 */
final class SanitizerTest extends Framework\TestCase
{
    use Test\Util\Helper;

    public function testSanitizeReturnsValueWhenValueDoesNotContainControlCharacters(): void
    {
        $value = self::faker()->sentence();

        $sanitizer = new Renderer\Sanitizer();

        self::assertSame($value, $sanitizer->sanitize($value));
    }

    /**
     * @dataProvider provideValueWithCharactersThatAreKept
     */
    public function testSanitizeKeepsCharacters(string $value): void
    {
        $sanitizer = new Renderer\Sanitizer();

        self::assertSame($value, $sanitizer->sanitize($value));
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideValueWithCharactersThatAreKept(): iterable
    {
        $values = [
            'carriage-return-followed-by-line-feed' => [
                "foo\r\nbar",
            ],
            'horizontal-tab' => [
                "foo\tbar",
            ],
            'line-feed' => [
                "foo\nbar",
            ],
            'multi-byte-character' => [
                'foo ä bar',
            ],
        ];

        foreach ($values as $key => [$value]) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @dataProvider provideValueWithControlCharactersAndSanitizedValue
     */
    public function testSanitizeReplacesControlCharactersWithEscapeSequences(
        string $value,
        string $expectedSanitizedValue
    ): void {
        $sanitizer = new Renderer\Sanitizer();

        self::assertSame($expectedSanitizedValue, $sanitizer->sanitize($value));
    }

    /**
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function provideValueWithControlCharactersAndSanitizedValue(): iterable
    {
        $values = [
            'backspace' => [
                "foo\x08bar",
                'foo\u{0008}bar',
            ],
            'c1-control-character-0080' => [
                "foo\u{0080}bar",
                'foo\u{0080}bar',
            ],
            'c1-control-character-009b' => [
                "foo\u{009B}bar",
                'foo\u{009B}bar',
            ],
            'c1-control-character-009f' => [
                "foo\u{009F}bar",
                'foo\u{009F}bar',
            ],
            'carriage-return-not-followed-by-line-feed' => [
                "foo\rbar",
                'foo\u{000D}bar',
            ],
            'delete' => [
                "foo\x7Fbar",
                'foo\u{007F}bar',
            ],
            'escape' => [
                "\e[31mfoo\e[0m",
                '\u{001B}[31mfoo\u{001B}[0m',
            ],
            'form-feed' => [
                "foo\x0Cbar",
                'foo\u{000C}bar',
            ],
            'left-to-right-embedding-202a' => [
                "foo\u{202A}bar",
                'foo\u{202A}bar',
            ],
            'left-to-right-isolate-2066' => [
                "foo\u{2066}bar",
                'foo\u{2066}bar',
            ],
            'null' => [
                "foo\x00bar",
                'foo\u{0000}bar',
            ],
            'pop-directional-isolate-2069' => [
                "foo\u{2069}bar",
                'foo\u{2069}bar',
            ],
            'right-to-left-override-202e' => [
                "foo\u{202E}bar",
                'foo\u{202E}bar',
            ],
            'unit-separator' => [
                "foo\x1Fbar",
                'foo\u{001F}bar',
            ],
            'vertical-tab' => [
                "foo\x0Bbar",
                'foo\u{000B}bar',
            ],
        ];

        foreach ($values as $key => [$value, $expectedSanitizedValue]) {
            yield $key => [
                $value,
                $expectedSanitizedValue,
            ];
        }
    }

    public function testSanitizeHandlesValueThatIsNotValidUtf8(): void
    {
        $sanitizer = new Renderer\Sanitizer();

        self::assertSame("\xFF\xFE" . 'foo\u{001B}', $sanitizer->sanitize("\xFF\xFEfoo\e"));
    }
}
