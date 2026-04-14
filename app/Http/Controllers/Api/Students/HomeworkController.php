<?php

namespace App\Http\Controllers\Api\Students;

use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentEnvelope;
use App\Models\Teacher;
use App\Models\User;
use App\Repositories\School\HomeworkRepository;
use App\Repositories\School\StudentRepository;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class HomeworkController extends ApiBaseController
{
    protected $HomeworkRepository;

    public function __construct(HomeworkRepository $HomeworkRepository)
    {
        $this->HomeworkRepository = $HomeworkRepository;
    }

    public function index()
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }

        $data = [
            'school_id' => request('request_school_id'),
            'class_id' => request('request_class_id'),
            'section_id' => request('request_section_id'),
        ];
        $date = request('date');
        if (empty($date)) {
            $date = Carbon::now()->toDateString();
        }
        $list = $this->HomeworkRepository->getHomeworkByClass($data, $date);

        return $this->success([
            'list' => $list,
            'date'=>$date
        ]);
    }

    public function masters()
    {
        $startDate = Carbon::now()->subMonths(2);
        $endDate = Carbon::now();
        $period = CarbonPeriod::create($startDate, $endDate);

        $list = [];

        foreach ($period as $date) {
            $list[] = [
                'date' => $date->format('d'),  // day of month
                'day' => $date->format('D'),  // short day name
                'id' => $date->toDateString()  // full date
            ];
        }

        return $this->success([
            'list' => $list,
        ]);
    }
}
