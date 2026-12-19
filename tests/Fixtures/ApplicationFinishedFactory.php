<?php

declare(strict_types=1);

namespace Boundwize\Pyrameter\Tests\Fixtures;

use DateTimeImmutable;
use PHPUnit\Event\Application\Finished;
use ReflectionClass;

use function class_exists;
use function constant;
use function str_replace;

/**
 * PHPUnit 13.5 changed the 2nd constructor argument of the Application\Finished
 * event from the int shell exit code to a Runner\Receipt\Outcome object.
 */
final class ApplicationFinishedFactory
{
    public static function create(int $shellExitCode): Finished
    {
        $outcomeClass = str_replace('Event\Application\Finished', 'Runner\Receipt\Outcome', Finished::class);

        return (new ReflectionClass(Finished::class))->newInstanceArgs([
            TelemetryInfoFactory::create(),
            class_exists($outcomeClass) ? self::outcome($outcomeClass, $shellExitCode) : $shellExitCode,
        ]);
    }

    /**
     * @param class-string $outcomeClass
     */
    private static function outcome(string $outcomeClass, int $shellExitCode): object
    {
        $issueCountsClass = str_replace('Outcome', 'IssueCounts', $outcomeClass);
        $issueCounts      = class_exists($issueCountsClass)
            ? (new ReflectionClass($issueCountsClass))->newInstanceArgs([0, 0, 0, 0, 0, 0, 0, 0])
            : null;

        return (new ReflectionClass($outcomeClass))->newInstanceArgs([
            new DateTimeImmutable(),
            constant(str_replace('Outcome', 'Status', $outcomeClass) . '::Completed'),
            $shellExitCode,
            0,
            0,
            0,
            0,
            0,
            0,
            0,
            $issueCounts,
            $issueCounts,
            null,
            0.0,
        ]);
    }
}
