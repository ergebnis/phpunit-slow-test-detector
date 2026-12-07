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

use Ergebnis\PHPUnit\SlowTestDetector\Exception;
use Ergebnis\PHPUnit\SlowTestDetector\Test;
use Ergebnis\PHPUnit\SlowTestDetector\TestDescription;
use Ergebnis\PHPUnit\SlowTestDetector\Width;
use PHPUnit\Framework;

/**
 * @covers \Ergebnis\PHPUnit\SlowTestDetector\TestDescription
 *
 * @uses \Ergebnis\PHPUnit\SlowTestDetector\Exception\InvalidTestDescription
 * @uses \Ergebnis\PHPUnit\SlowTestDetector\Width
 */
final class TestDescriptionTest extends Framework\TestCase
{
    use Test\Util\Helper;

    /**
     * @dataProvider \Ergebnis\PHPUnit\SlowTestDetector\Test\DataProvider\StringProvider::blank
     * @dataProvider \Ergebnis\PHPUnit\SlowTestDetector\Test\DataProvider\StringProvider::empty
     */
    public function testFromStringRejectsInvalidValue(string $value): void
    {
        $this->expectException(Exception\InvalidTestDescription::class);

        TestDescription::fromString($value);
    }

    public function testFromStringReturnsTestDescription(): void
    {
        $value = self::faker()->word();

        $testDescription = TestDescription::fromString($value);

        self::assertSame($value, $testDescription->toString());
    }

    public function testTruncatedToReturnsTestDescriptionWhenWidthIsNotGreaterThanMaximumWidth(): void
    {
        $value = self::faker()->sentence();

        $testDescription = TestDescription::fromString($value);

        $maximumWidth = Width::fromInt($testDescription->width()->toInt() + self::faker()->randomDigit());

        $truncated = $testDescription->truncatedTo($maximumWidth);

        self::assertSame($value, $truncated->toString());
    }

    /**
     * @dataProvider provideTestDescriptionMaximumWidthAndExpectedTruncatedTestDescription
     */
    public function testTruncatedToReturnsTruncatedTestDescriptionWhenWidthIsGreaterThanMaximumWidth(
        TestDescription $testDescription,
        Width $maximumWidth,
        TestDescription $expectedTruncatedTestDescription
    ): void {
        $truncated = $testDescription->truncatedTo($maximumWidth);

        self::assertEquals($expectedTruncatedTestDescription, $truncated);
    }

    /**
     * @return \Generator<string, array{0: TestDescription, 1: Width, 2: TestDescription}>
     */
    public static function provideTestDescriptionMaximumWidthAndExpectedTruncatedTestDescription(): iterable
    {
        $values = [
            'combining-mark-at-end-of-head' => [
                TestDescription::fromString("FooTest::testCafe\xCC\x81Sleeper with data set #0 (1000)"),
                Width::fromInt(34),
                TestDescription::fromString("FooTest::testCafe\xCC\x81…ta set #0 (1000)"),
            ],
            'combining-mark-at-start-of-tail' => [
                TestDescription::fromString("FooTest::testSleeperSleeps with data set \"cafe\xCC\x81 with milk\""),
                Width::fromInt(24),
                TestDescription::fromString('FooTest::tes… with milk"'),
            ],
            'even-width-for-head-and-tail' => [
                TestDescription::fromString('FooTest::testSleeperSleepsLongerThanMaximumDuration with data set #0 (1000)'),
                Width::fromInt(29),
                TestDescription::fromString('FooTest::testS… set #0 (1000)'),
            ],
            'maximum-width-of-one' => [
                TestDescription::fromString('FooTest::testSleeperSleepsLongerThanMaximumDuration with data set #0 (1000)'),
                Width::fromInt(1),
                TestDescription::fromString('…'),
            ],
            'multibyte' => [
                TestDescription::fromString('FooTest::testWithÄÖÜÄÖÜÄÖÜÄÖÜÄÖÜÄÖÜÄÖÜÄÖÜ'),
                Width::fromInt(29),
                TestDescription::fromString('FooTest::testW…ÖÜÄÖÜÄÖÜÄÖÜÄÖÜ'),
            ],
            'odd-width-for-head-and-tail' => [
                TestDescription::fromString('FooTest::testSleeperSleepsLongerThanMaximumDuration with data set #0 (1000)'),
                Width::fromInt(30),
                TestDescription::fromString('FooTest::testSl… set #0 (1000)'),
            ],
            'wide-character-not-fitting-into-head' => [
                TestDescription::fromString('FooTest::test日本語日本語日本語日本語日本語'),
                Width::fromInt(29),
                TestDescription::fromString('FooTest::test…語日本語日本語'),
            ],
            'wide-character-not-fitting-into-head-and-tail' => [
                TestDescription::fromString('FooTest::test日本語日本語日本語日本語日本語'),
                Width::fromInt(28),
                TestDescription::fromString('FooTest::test…日本語日本語'),
            ],
            'wide-characters' => [
                TestDescription::fromString('FooTest::testWith日本語日本語日本語日本語'),
                Width::fromInt(29),
                TestDescription::fromString('FooTest::testW…語日本語日本語'),
            ],
        ];

        foreach ($values as $key => [$testDescription, $maximumWidth, $expectedTruncatedTestDescription]) {
            yield $key => [
                $testDescription,
                $maximumWidth,
                $expectedTruncatedTestDescription,
            ];
        }
    }
}
