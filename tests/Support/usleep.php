<?php

declare(strict_types=1);

namespace GoSuccess\Osv\Internal;

use GoSuccess\Osv\Tests\Support\SleepRecorder;

function usleep(int $microseconds): void
{
    SleepRecorder::$microseconds[] = $microseconds;
}
