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

namespace Ergebnis\PHPUnit\SlowTestDetector\Renderer;

/**
 * @internal
 *
 * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.2/src/TextUI/Output/Compact/Renderer.php
 * @see https://github.com/sebastianbergmann/phpunit/blob/13.5.2/src/TextUI/Output/Compact/ResultPrinter.php
 */
final class CompactRenderer
{
    /**
     * Each line of the body of a record that is not empty begins with this indentation, so that text in a record cannot be mistaken for the header of a record or the summary line.
     */
    private const INDENTATION = '  ';
    private Sanitizer $sanitizer;

    public function __construct(Sanitizer $sanitizer)
    {
        $this->sanitizer = $sanitizer;
    }

    /**
     * Renders the banner that starts a section ("=== name ===").
     */
    public function banner(string $name): string
    {
        return \sprintf(
            '%s=== %s ===%s',
            \PHP_EOL,
            $this->singleLine($name),
            \PHP_EOL,
        );
    }

    /**
     * Renders the header line that starts a record ("--- TYPE: title").
     *
     * The header is always exactly one line, so that a title cannot start a record of its own.
     */
    public function header(
        string $type,
        string $title
    ): string {
        return \sprintf(
            '%s--- %s: %s%s',
            \PHP_EOL,
            $type,
            $this->singleLine($title),
            \PHP_EOL,
        );
    }

    /**
     * Renders one or more lines of text that belong to the current record, indenting each line that is not empty.
     */
    public function body(string $body): string
    {
        $lines = \explode(
            "\n",
            $this->sanitizer->sanitize($body),
        );

        foreach ($lines as $index => $line) {
            if ('' === $line) {
                continue;
            }

            if ("\r" === $line) {
                continue;
            }

            $lines[$index] = self::INDENTATION . $line;
        }

        return \sprintf(
            '%s%s',
            \implode(
                "\n",
                $lines,
            ),
            \PHP_EOL,
        );
    }

    /**
     * Renders the summary line that ends a section ("STATUS (count, count)").
     *
     * @param list<string> $counts
     */
    public function summary(
        string $status,
        array $counts
    ): string {
        return \sprintf(
            '%s%s (%s)%s',
            \PHP_EOL,
            $status,
            \implode(
                ', ',
                $counts,
            ),
            \PHP_EOL,
        );
    }

    private function singleLine(string $text): string
    {
        return \str_replace(
            [
                "\r",
                "\n",
            ],
            [
                '\u{000D}',
                '\u{000A}',
            ],
            $this->sanitizer->sanitize($text),
        );
    }
}
