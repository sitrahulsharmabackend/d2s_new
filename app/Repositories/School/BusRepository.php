<?php
namespace App\Repositories\School;

use App\Models\{Bus, School, User, Role, Student, ClassAssignTeacher};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;

class BusRepository
{
    protected $model;
    protected $user;
    protected $Student;

    public function __construct(Bus $model, User $user, Student $Student)
    {
        $this->model = $model;
        $this->user = $user;
        $this->Student = $Student;
    }

    public function dataTable($request)
    {
        $query = $this->model->query();
        $school_id = session('school_id') ?? 0;
        $query->leftJoin('students', function ($join) {
            $join
                ->on('students.bus_id', '=', 'buses.id')
                ->on('students.school_id', '=', 'buses.school_id');
        });
        $query->select(
            'buses.id',
            'buses.bus_number',
            'buses.name',
            'buses.school_id',
            'buses.driver_name',
            'buses.driver_contact_number',
            'buses.description',
            'buses.capacity',
            'buses.status',
            // DB::raw('COUNT(students.id) as students_total'),
            DB::raw("COUNT(CASE WHEN students.registration_type = 'Admission' THEN students.id END) as students_total")
        );
        if ($school_id > 0) {
            $query->where('buses.school_id', $school_id);
        }

        $query->groupBy([
            'buses.id',
            'buses.bus_number',
            'buses.name',
            'buses.school_id',
            'buses.driver_name',
            'buses.driver_contact_number',
            'buses.description',
            'buses.capacity',
            'buses.status',
        ]);

        return $query;
    }

    public function dataTableForStudent($request,$id)
    {
        $query = $this->Student->query();
        $school_id = session('school_id') ?? 0;
        $query->leftJoin('buses', function ($join) {
            $join
                ->on('students.bus_id', '=', 'buses.id')
                ->on('students.school_id', '=', 'buses.school_id');
        });
        $query->leftJoin('classes', function ($join) {
            $join
                ->on('classes.id', '=', 'students.class_id');
        });
        $query->select(
            'students.id',
            'students.name',
            'students.father_name',
            'classes.name as class_name'
        );
        if ($school_id > 0) {
            $query->where('buses.school_id', $school_id);
        }

        $query->where('buses.id', $id);

        return $query;
    }   


    public function deleteAssignBus($id)
    {
        $db = Student::find($id);
        if($db)
        {
            $db->bus_id = null;
            $db->bus_route_id = null;
            $db->save();
            return true;
        }
        return false;
    }

    public function all()
    {
        return $this->model->orderBy('name', 'asc')->get();
    }

    public function allcount()
    {
        $query = $this->model->query();
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }
        // $query->where('status', 1);
        return $query->count();
    }

    public function allActive()
    {
        $query = $this->model->where(['status' => 1]);
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }
        return $query->orderBy('name', 'asc')->get();
    }

    public function allActiveBuses()
    {
        $query = $this->model->where(['status' => 1]);
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }
        return $query->orderBy('name', 'asc')->get(['name','id','session_id']);
    }

    public function findWhere($where)
    {
        return $this->model->where($where)->orderBy('name', 'asc')->get();
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function updateStatus($request)
    {
        $record = $this->model->find($request->id);
        if ($record) {
            if ($record->status == 2) {
                $record->status = 1;  // inactive
            } else {
                $record->status = 2;
            }
            $record->updated_by = authUserId();
            if ($record->save()) {
                return $record;
            }
        }
        return false;
    }

    public function create($request)
    {
        DB::beginTransaction();
        try {
            $db = new $this->model;
            $db->name = $request->name;
            $db->bus_number = $request->bus_number;
            $db->capacity = $request->capacity;
            $db->driver_name = $request->driver_name;
            $db->driver_contact_number = $request->driver_contact_number;
            $db->description = $request->description;

            $db->school_id = session('school_id') ?? 0;
            $db->status = 1;
            $db->created_by = Auth::user()->id;

            if ($db->save()) {
                DB::commit();
                return true;
            }
            return false;
        } catch (Exception $e) {
            DB::rollBack();
            return false;
        }

        return false;
    }

    public function update($id, $request)
    {
        // print_r($request->all());die;
        DB::beginTransaction();
        try {
            $db = $this->model->find($id);
            if ($db) {
                $db->name = $request->name;
                $db->bus_number = $request->bus_number;
                $db->capacity = $request->capacity;
                $db->driver_name = $request->driver_name;
                $db->driver_contact_number = $request->driver_contact_number;
                $db->description = $request->description;
                $db->school_id = session('school_id') ?? 0;

                $db->updated_by = authUserId();

                if ($db->save()) {
                    DB::commit();
                    return true;
                }
            }
        } catch (Exception $e) {
            DB::rollBack();
            return false;
        }

        return false;
    }

    public function delete($id)
    {
        $record = $this->model->find($id);
        if ($record) {
            return $record->delete();
        }
        return false;
    }

    public function assign($request)
    {
        $bus_id = $request->input('bus');
        $students = $request->input('students', []);
        $flag = true;

        DB::beginTransaction();

        try {
            if ($students && count($students) > 0) {
                Student::whereIn('id', $students)
                    ->update([
                        'bus_id' => $bus_id,
                        'hostel_id' => null,
                        'allot_type' => 'BUS',
                        'updated_by' => authUserId()
                    ]);

                // Unassign students not selected
                // Student::where('bus_id', $bus_id)
                //     ->whereNotIn('id', $students)
                //     ->update([
                //         'bus_id' => null,
                //         'bus_route_id' => null,
                //         'hostel_id' => null,
                //         'allot_type' => 'DAY_SCHOLAR',
                //         'updated_by' => authUserId()
                //     ]);

                DB::commit();
                return true;
            }

            DB::rollBack();
            return false;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log the error for debugging (optional)
            \Log::error('Bus assignment failed: ' . $e->getMessage());
            return false;
        }
    }

    function getClassByStudent($request)
    {
        $session_id = $request->input('session', 0);
        $bus_id = $request->input('bus_id', 0);
        $classSection = $request->input('class_id', 0);
        if (strpos($classSection, '_') !== false) {
            list($class_id, $section_id) = explode('_', $classSection);
        } else {
            return ['status' => false, 'message' => 'Invalid class section format', 'data' => []];
        }
        $school_id = session('school_id') ?? 0;
        $data['class_id'] = (int) $class_id;
        $data['section_id'] = (int) $section_id;
        $data['school_id'] = $school_id;
        $data['session_id'] = $session_id;
        $data['bus_id'] = $bus_id;
        try {
            $data['Students'] = Student::select('id', 'name', 'father_name', 'bus_id')->where('school_id', $school_id)->where('section_id', $section_id)->where('class_id', $class_id)->orderBy('name', 'asc')->get();
            return ['status' => true, 'message' => 'Data found', 'data' => $data];
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Something went wrong', 'data' => $data];
        }
    }

    function fetchStudent($request)
    {
        $session_id = session('session');

        $classSection = $request->input('class_id', 0);
        if (strpos($classSection, '_') !== false) {
            list($class_id, $section_id) = explode('_', $classSection);
        } else {
            return ['status' => false, 'message' => 'Invalid class section format', 'data' => []];
        }
        
        $school_id = session('school_id') ?? 0;

        try {
            $data['Students'] = Student::select('id', 'name', 'father_name')->where('school_id', $school_id)->where('section_id', $section_id)->where('class_id', $class_id)->orderBy('name', 'asc')->get();
            return ['status' => true, 'message' => 'Data found', 'data' => $data];
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Something went wrong', 'data' => $data];
        }
    }
}
