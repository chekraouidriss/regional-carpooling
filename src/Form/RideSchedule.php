<?php

declare(strict_types=1);

namespace App\Form;

final class RideSchedule
{
    /** @param list<string> $times
     *  @return list<\DateTimeImmutable>
     */
    public static function parse(array $times, \DateTimeImmutable $now): array
    {
        if (count($times) < 2 || count($times) > 5) {
            throw new \InvalidArgumentException('Indiquez entre deux et cinq étapes.');
        }

        $timezone = new \DateTimeZone('Africa/Casablanca');
        $schedule = [];
        $previous = $now;
        foreach ($times as $time) {
            $date = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $time, $timezone);
            if (!$date || $date->format('Y-m-d\TH:i') !== $time || $date <= $previous) {
                throw new \InvalidArgumentException('Les horaires doivent être futurs et strictement croissants.');
            }
            $schedule[] = $date;
            $previous = $date;
        }

        return $schedule;
    }
}
