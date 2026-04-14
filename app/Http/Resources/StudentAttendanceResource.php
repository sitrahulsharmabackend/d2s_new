<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentAttendanceResource extends JsonResource
{
    protected $period;
    protected $upcomming_holidays;

    public function __construct($resource, $period, $upcomming_holidays = [])
    {
        parent::__construct($resource);
        $this->period = $period;
        $this->upcomming_holidays = $upcomming_holidays;
    }

    public function toArray($request)
    {
        $attendanceData = [];
        $attendance_data = $this->attendance;
        $today = Carbon::today();
        $all_holidays_clone = $this
            ->upcomming_holidays
            ->flatMap(function ($row) {
                $start = Carbon::parse($row->from_date);
                $end = Carbon::parse($row->to_date);

                // Ab past skip nahi kar rahe (remove old condition)

                $period = CarbonPeriod::create($start, $end);

                return collect($period)->map(function ($date) use ($row) {
                    return [
                        'id' => $row->id,
                        'title' => $row->title,
                        'type' => $row->type,
                        'description' => $row->description,
                        'date' => $date->format('Y-m-d'),
                        'day' => $date->format('l'),
                        'd' => $date->format('d'),
                        'M' => $date->format('M'),
                    ];
                });
            });

        $upcomming_holidays_v1 = $all_holidays_clone
            ->filter(function ($item) use ($today) {
                return Carbon::parse($item['date'])->gte($today);
            })
            ->sortBy('date')
            ->values()
            ->toArray();

        $all_holidays = $all_holidays_clone
            ->unique('date')
            ->sortBy('date')
            ->values()
            ->toArray();

        $summary = [
            'present' => ['count' => 0, 'percentage' => 0],
            'absent' => ['count' => 0, 'percentage' => 0],
            'holiday' => ['count' => 0, 'percentage' => 0],
            'leave' => ['count' => 0, 'percentage' => 0],
            'event' => ['count' => 0, 'percentage' => 0],
        ];

        foreach ($this->period as $date) {
            $attendance = collect($attendance_data)->first(function ($item) use ($date) {
                return Carbon::parse($item->attendance_date)->toDateString() === $date->toDateString();
            });

            $is_holiday = collect($all_holidays)->first(function ($item) use ($date) {
                return Carbon::parse($item['date'])->toDateString() === $date->toDateString();
            });
            if ($date->isSunday()) {
                $status = 'Holiday';
                $summary['holiday']['count']++;
            } elseif ($attendance) {
                $status = $attendance->status;
                if (strtolower($status) === 'present') {
                    $status = 'Present';
                    $summary['present']['count']++;
                } else if(strtolower($status) === 'absent') {
                    $status = 'Absent';
                    $summary['absent']['count']++;
                }
            } else if ($is_holiday) {
                if (strtolower($is_holiday['type']) === 'event') {
                    $status = 'Event';
                    $summary['event']['count']++;
                } else if (strtolower($is_holiday['type']) === 'holiday') {
                    $status = 'Holiday';
                    $summary['holiday']['count']++;
                }
            } else {
                $status = '';
                $summary['leave']['count']++;
            }

            $attendanceData[] = [
                'date' => $date->toDateString(),
                'id' => $date->format('d'),
                'short_day' => $date->format('D'),
                'day' => $date->format('l'),
                'status' => $status,
                'remark' => $attendance->remark ?? ''
            ];
        }

        $workingDays =
            $summary['present']['count']
            + $summary['absent']['count']
            + $summary['leave']['count'];

        $totalDays = $workingDays + $summary['holiday']['count'] + $summary['event']['count'];

        foreach ($summary as $key => &$item) {
            $base = $totalDays;
            $item['percentage'] = $base > 0
                ? round(($item['count'] / $base) * 100, 0)
                : 0;
        }

        return [
            'list' => $attendanceData,
            'summary' => $summary,
            'all_holidays' => $all_holidays,
            'upcomming_holidays' => $upcomming_holidays_v1
        ];
    }
}
