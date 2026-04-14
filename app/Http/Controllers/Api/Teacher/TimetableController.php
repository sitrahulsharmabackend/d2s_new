<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Http\Requests\School\StoreTimetableRequest;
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
        $data = $this->timetableRepo->list($request->all());
        // print_r($data->toArray());die;
        return $this->success(TimetableResource::collection($data));
    }

    public function save(StoreTimetableRequest $request)
    {
        $data = $request->validated();

        foreach ($data['timetable'] as $row) {

            $payload = [
                'school_id'  => $request->request_school_id,
                'class_id'   => $data['class_id'],
                'section_id' => $data['section_id'],
                'day'        => $data['day'],
                'subject_id' => $row['subject_id'],
                'from_time'  => $row['from_time'],
                'to_time'    => $row['to_time'],
            ];

            // ownership check
            if (!$this->timetableRepo->validateOwnership($payload)) {
                return $this->error('Invalid class, section or subject');
            }

            // conflict check
            if ($this->timetableRepo->hasTimeConflict($payload)) {
                return $this->error('Time conflict for subject ID: '.$row['subject_id']);
            }

            // save
            $this->timetableRepo->store($payload);
        }

        return $this->success([], 'Timetable created successfully');
    }


    public function update(StoreTimetableRequest $request, $id)
    {
        $data = $request->validated();

        if (!$this->timetableRepo->validateOwnership($data)) {
            return $this->error('Invalid class, section or subject for this school');
        }

        if ($this->timetableRepo->hasTimeConflict($data, $id)) {
            return $this->error('Time slot already assigned');
        }

        $this->timetableRepo->update($id, $data);

        return $this->success([], 'Timetable updated successfully');
    }

    public function delete(Request $request,$id)
    {
        $this->timetableRepo->delete($id);
         return $this->success([], 'Timetable deleted successfully');
    }
}