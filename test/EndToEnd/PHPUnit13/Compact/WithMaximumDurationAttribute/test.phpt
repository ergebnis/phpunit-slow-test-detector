--TEST--
With compact output and tests exceeding a maximum duration from an attribute or the global maximum duration
--SKIPIF--
<?php

declare(strict_types=1);

use PHPUnit\Runner;

require_once __DIR__ . '/../../../../../vendor/autoload.php';

if (\version_compare(Runner\Version::id(), '13.2.0', '<')) {
    echo 'skip: compact output requires phpunit/phpunit:^13.2.0';
}
--FILE--
<?php

declare(strict_types=1);

use PHPUnit\TextUI;

$_SERVER['argv'][] = '--compact';
$_SERVER['argv'][] = '--configuration=test/EndToEnd/PHPUnit13/Compact/WithMaximumDurationAttribute/phpunit.xml';

require_once __DIR__ . '/../../../../../vendor/autoload.php';

$application = new TextUI\Application();

$application->run($_SERVER['argv']);
--EXPECTF--
%a
OK (3 tests, 3 assertions)
%r(\n--- RECEIPT\n.*\n)?%r
=== ergebnis/phpunit-slow-test-detector ===

--- SLOW: Ergebnis\PHPUnit\SlowTestDetector\Test\EndToEnd\PHPUnit13\Compact\WithMaximumDurationAttribute\SleeperTest::testSleeperSleepsLongerThanMaximumDurationFromAttribute
  0.3%s seconds (maximum 0.200 seconds)

--- SLOW: Ergebnis\PHPUnit\SlowTestDetector\Test\EndToEnd\PHPUnit13\Compact\WithMaximumDurationAttribute\SleeperTest::testSleeperSleepsLongerThanGlobalMaximumDuration
  0.1%s seconds (maximum 0.100 seconds)

SLOW (2 tests)
