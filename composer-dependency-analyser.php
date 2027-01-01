<?php

declare(strict_types=1);

/**
 * Copyright (c) 2021-2027 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/phpunit-slow-test-detector
 */

use ShipMonk\ComposerDependencyAnalyser;

$configuration = new ComposerDependencyAnalyser\Config\Configuration();

return $configuration
    // The extension is optional, its function is used only when it exists.
    ->ignoreErrorsOnExtension(
        'ext-posix',
        [
            ComposerDependencyAnalyser\Config\ErrorType::SHADOW_DEPENDENCY,
        ],
    )
    // The classes are not available in all supported versions of phpunit/phpunit.
    ->ignoreUnknownClasses([
        'PHPUnit\Event\Code\Test',
        'PHPUnit\Event\Test\Finished',
        'PHPUnit\Event\Test\FinishedSubscriber',
        'PHPUnit\Event\Test\PreparationStarted',
        'PHPUnit\Event\Test\PreparationStartedSubscriber',
        'PHPUnit\Event\TestRunner\ExecutionFinished',
        'PHPUnit\Event\TestRunner\ExecutionFinishedSubscriber',
        'PHPUnit\Metadata\Annotation\Parser\Registry',
        'PHPUnit\Runner\Extension\Extension',
        'PHPUnit\Runner\Extension\Facade',
        'PHPUnit\Runner\Extension\ParameterCollection',
        'PHPUnit\TextUI\Configuration\Configuration',
    ]);
