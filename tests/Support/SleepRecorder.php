<?php

declare(strict_types=1);

namespace GoSuccess\Osv\Tests\Support;

/**
 * Replaces usleep() for the classes in `GoSuccess\Osv\Internal` and records the
 * requested delays. Lasts for the whole process, so use it only in a test that
 * runs in a separate process.
 */
final class SleepRecorder
{
    /** @var list<int> */
    public static array $microseconds = [];

    public static function install(): void
    {
        require_once __DIR__ . '/usleep.php';
    }
}
