<?php

namespace App\Support;

use App\Models\CallAvailability;
use App\Models\CallBooking;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class CallSlotGenerator
{
    public function upcoming(int $days = 21): Collection
    {
        $startDate = CarbonImmutable::today();
        $endDate = $startDate->addDays($days);

        $booked = CallBooking::query()
            ->whereIn('status', ['scheduled'])
            ->whereBetween('scheduled_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->pluck('scheduled_at')
            ->map(fn ($date) => CarbonImmutable::parse($date)->format('Y-m-d H:i:s'))
            ->all();

        return CallAvailability::query()
            ->where('is_active', true)
            ->orderBy('weekday')
            ->orderBy('starts_at')
            ->get()
            ->flatMap(fn (CallAvailability $availability) => $this->slotsForAvailability($availability, $startDate, $days, $booked))
            ->filter(fn (array $slot) => $slot['datetime']->isFuture())
            ->sortBy('value')
            ->values();
    }

    private function slotsForAvailability(CallAvailability $availability, CarbonImmutable $startDate, int $days, array $booked): Collection
    {
        return collect(range(0, $days))
            ->map(fn (int $offset) => $startDate->addDays($offset))
            ->filter(fn (CarbonImmutable $date) => $date->dayOfWeek === $availability->weekday)
            ->flatMap(function (CarbonImmutable $date) use ($availability, $booked): array {
                [$startHour, $startMinute] = array_map('intval', explode(':', substr($availability->starts_at, 0, 5)));
                [$endHour, $endMinute] = array_map('intval', explode(':', substr($availability->ends_at, 0, 5)));

                $cursor = $date->setTime($startHour, $startMinute);
                $end = $date->setTime($endHour, $endMinute);
                $stepMinutes = $availability->slot_minutes + $availability->buffer_minutes;
                $slots = [];

                while ($cursor->addMinutes($availability->slot_minutes)->lessThanOrEqualTo($end)) {
                    if (! in_array($cursor->format('Y-m-d H:i:s'), $booked, true)) {
                        $slots[] = [
                            'value' => $cursor->format('Y-m-d H:i:s'),
                            'date_label' => $cursor->format('D, M j'),
                            'time_label' => $cursor->format('g:i A'),
                            'datetime' => $cursor,
                            'duration_minutes' => $availability->slot_minutes,
                        ];
                    }

                    $cursor = $cursor->addMinutes($stepMinutes);
                }

                return $slots;
            });
    }
}
