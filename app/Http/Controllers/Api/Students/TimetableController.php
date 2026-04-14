<?php

namespace App\Http\Controllers\Api\Students;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Http\Resources\school\TimetableResource;
use App\Repositories\School\TimetableRepository;

class TimetableController extends ApiBaseController
{
    protected $timetableRepo;

    public function __construct(TimetableRepository $timetableRepo)
    {
        $this->timetableRepo = $timetableRepo;
    }   

    public function index(Request $request)
    {
        $data = $this->timetableRepo->studentList($request);
        return $this->success(TimetableResource::collection($data));
    }
}