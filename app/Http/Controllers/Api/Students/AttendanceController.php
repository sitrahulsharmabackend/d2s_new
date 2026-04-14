<?php

namespace App\Http\Controllers\Api\Students;

use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Models\{User, Session};
use App\Repositories\School\{AttendanceRepository};
use App\Repositories\School\EventRepository;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class AttendanceController extends ApiBaseController
{
    protected $AttendanceRepository;
    protected $EventRepository;

    public function __construct(AttendanceRepository $AttendanceRepository, EventRepository $EventRepository)
    {
        $this->AttendanceRepository = $AttendanceRepository;
        $this->EventRepository = $EventRepository;
    }

    public function index()
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }
        $data = [];
        $data['class_id'] = request('request_class_id', 0);
        $data['section_id'] = request('request_section_id', 0);
        $data['school_id'] = request('request_school_id', 0);
        $data['session_id'] = request('request_session_id', 0);
        $data['id'] = request('request_envelope_id', 0);

        $month = request('month') ?? now()->format('m');
        $year = request('year') ?? now()->format('Y');

        $data['attendance_month'] = $month;
        $data['attendance_year'] = $year;

        $student = $this->AttendanceRepository->getStudents($data, $data['id']);

        // month start & end
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        // CarbonPeriod
        $period = CarbonPeriod::create($startDate, $endDate);

        $filters = [
            'request_school_id' => $data['school_id'],
            'request_session_id' => $data['session_id'],
            'from_date' => $startDate->toDateString(),
            'to_date' => $endDate->toDateString(),
        ];

        $today = Carbon::today();

        $upcomming_holidays = $this
            ->EventRepository
            ->list($filters);
            
        // $upcomming_holidays = [
        //             [
        //                 'id' => 1,
        //                 'title' => 'Republic Day',
        //                 'type' => 'Holiday',
        //                 'description' => 'National holiday',
        //                 'date' => '2026-01-26',
        //                 'day' => Carbon::parse('2026-01-26')->format('l'),
        //                 'd' => Carbon::parse('2026-01-26')->format('d'),
        //                 'M' => Carbon::parse('2026-01-26')->format('M'),
        //             ],
        //             [
        //                 'id' => 2,
        //                 'title' => 'Holi',
        //                 'type' => 'Holiday',
        //                 'description' => 'Festival of colors',
        //                 'date' => '2026-03-29',
        //                 'day' => Carbon::parse('2026-03-29')->format('l'),
        //                 'd' => Carbon::parse('2026-03-29')->format('d'),
        //                 'M' => Carbon::parse('2026-03-29')->format('M'),
        //             ],
        //             [
        //                 'id' => 3,
        //                 'type' => 'Holiday',
        //                 'title' => 'Independence Day',
        //                 'description' => 'National holiday',
        //                 'date' => '2026-08-15',
        //                 'day' => Carbon::parse('2026-08-15')->format('l'),
        //                 'd' => Carbon::parse('2026-08-15')->format('d'),
        //                 'M' => Carbon::parse('2026-08-15')->format('M'),
        //             ]
        //         ];

        // $upcomming_holidays = [];
        $list = new \App\Http\Resources\StudentAttendanceResource($student, $period, $upcomming_holidays);

        return $this->success($list);
    }

    public function masters()
    {
        $now = Carbon::now();

        if ($now->month >= 3) {
            $startYear = $now->year;
            $endYear = $now->year + 1;
        } else {
            $startYear = $now->year - 1;
            $endYear = $now->year;
        }

        $session = $startYear . '-' . substr($endYear, -2);

        $session_id = request('request_session_id', 0);
        $sessionData = null;
        if ($session_id) {
            $sessionData = Session::find($session_id);
            if ($sessionData) {
                $session = $sessionData->name;
            }
        }

        // Split session
        $years = explode('-', $session);

        $startYear = $years[0];
        $endYear = $years[1];

        $endYearFull = strlen($endYear) == 2 ? '20' . $endYear : $endYear;

        $startDate = Carbon::create($startYear, 3, 1);  // 2025-07-01
        $endDate = Carbon::create($endYearFull, 2, 1)->endOfMonth();  // 2026-06-30

        $period = CarbonPeriod::create($startDate, $endDate);
        $monthYear = [];

        foreach ($period as $date) {
            $key = $date->format('Y-m');  // 2025-07

            $monthYear[$key] = [
                'month_name' => $date->format('M'),
                'month' => $date->format('m'),
                'year' => $date->format('Y')
            ];
        }

        // Convert to normal array
        $list = array_values($monthYear);
        return $this->success([
            'list' => $list,
            'session' => $sessionData
        ]);
    }
}
