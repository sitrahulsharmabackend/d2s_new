<?php

namespace App\Http\Controllers\Api\Students;

use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Repositories\School\NoticeBoardRepository;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class CircularController extends ApiBaseController
{
    protected $NoticeBoardRepository;

    public function __construct(NoticeBoardRepository $NoticeBoardRepository)
    {
        $this->NoticeBoardRepository = $NoticeBoardRepository;
       
    }

     public function index(Request $request)
    {
        $request->merge([ 'audience' => ['STUDENT','SCHOOL']]);
            $db = $this->NoticeBoardRepository->getSchoolWiseStudent($request)->whereIn('type',['STUDENT','SCHOOL'])->get()->map(function ($row) use ($request){

                    // ✅ CASE 1: send_to empty hai → direct show
                    if (empty($row->send_to)) {
                        return [
                            'id' => $row->id,
                            'title' => collect(config('master.notice_type'))
                                        ->firstWhere('id', $row->notice_type)['name'] ?? '',
                            'message' => $row->message,
                            'image' => $row->image ? url($row->image) : '',
                            'schedule_at' => $row->schedule_at
                                ? \Carbon\Carbon::parse($row->schedule_at)->format('d-m-Y')
                                : null,
                            'created_at' => optional($row->created_at)->format('d-m-Y'),
                        ];
                    }

                    // CLASS BASED
                    if ($row->student_type == 11) {
                        $ids = array_map('trim', explode(',', $row->send_to));

                        if (!in_array($request->request_class_id, $ids)) {
                            return null;
                        }
                    }

                    // BUS BASED
                    if ($row->student_type == 10) {
                        $bus_id = $request->envelope_details->student->bus_id ?? null;

                        $ids = array_map('trim', explode(',', $row->send_to));

                        if (!in_array($bus_id, $ids)) {
                            return null;
                        }
                    }

                    return [
                        'id' => $row->id,
                        'title' => collect(config('master.notice_type'))
                                    ->firstWhere('id', $row->notice_type)['name'] ?? '',
                        'message' => $row->message,
                        'image' => $row->image ? url($row->image) : '',
                        'schedule_at' => $row->schedule_at
                            ? \Carbon\Carbon::parse($row->schedule_at)->format('d-m-Y')
                            : null,
                        'created_at' => optional($row->created_at)->format('d-m-Y'),
                    ];
                })
                ->filter()
                ->values();

               

        return $this->success($db, 'Circular list');
    }
}
