<?php
namespace App\Repositories\School;

use App\Models\{Hostel, School, User, Role, ClassAssignTeacher};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;

class HostelRepository
{
    protected $model;
    protected $user;

    public function __construct(Hostel $model, User $user)
    {
        $this->model = $model;
        $this->user = $user;
    }

    public function dataTable($request)
    {
        $query = $this->model->query();
        $query->leftJoin('students', function ($join) {
            $join
                ->on('students.hostel_id', '=', 'hostels.id')
                ->on('students.school_id', '=', 'hostels.school_id');
        });
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query->where('hostels.school_id', $school_id);
        }

        $query->select(
            'hostels.id',
            'hostels.hostel_no',
            'hostels.name',
            'hostels.school_id',
            'hostels.warden_name',
            'hostels.status',
            DB::raw('COUNT(students.id) as students_total'),
        );

        $query->groupBy([
            'hostels.id',
            'hostels.hostel_no',
            'hostels.name',
            'hostels.school_id',
            'hostels.warden_name',
            'hostels.status',
        ]);

        return $query;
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
        // print_r($request->all());die;
        DB::beginTransaction();
        $school_id = session('school_id') ?? 0;

        try {
            $db = new $this->model;
            $db->name = $request->name;
            $db->hostel_no = $request->hostel_no;
            $db->warden_name = $request->warden_name;

            // $db->capacity = $request->capacity ?? null;
            // $db->contact_no = $request->contact_no ?? null;
            // $db->capacity = $request->capacity ?? null;
            // $db->address = $request->address ?? null;
            $db->amount = $request->amount ?? null;
            $db->school_id = $school_id;
            $db->created_by = authUserId();

            if ($db->save()) {
                DB::commit();
                return ['status' => true, 'message' => 'Hostel saved successfully'];
            }
            return ['status' => false, 'message' => 'Something went wrong.'];
        } catch (Exception $e) {
            DB::rollBack();
            return ['status' => false, 'message' => 'An error occurred: ' . $e->getMessage()];
        }
    }

    public function create_old($request)
    {
        DB::beginTransaction();
        $school_id = session('school_id') ?? 0;

        try {
            $name = $request->input('name', []);
            $hostel_no = $request->input('hostel_no', []);
            $warden_name = $request->input('warden_name', []);

            $maxLength = max(count($name), count($hostel_no), count($warden_name));

            $name = array_pad($name, $maxLength, '');
            $hostel_no = array_pad($hostel_no, $maxLength, '');
            $warden_name = array_pad($warden_name, $maxLength, '');

            $dataToInsert = [];

            for ($i = 0; $i < $maxLength; $i++) {
                $rowname = $name[$i];
                $rowhostel_no = $hostel_no[$i];
                $rowwarden_name = $warden_name[$i];

                if (empty(trim($rowname)) && empty(trim($rowhostel_no)) && empty(trim($rowwarden_name))) {
                    continue;
                }

                $dataToInsert[] = [
                    'name' => $rowname,
                    'hostel_no' => $rowhostel_no,
                    'warden_name' => $rowwarden_name,
                    'created_by' => Auth::user()->id,
                    'school_id' => $school_id,
                ];
            }

            if (empty($dataToInsert)) {
                DB::rollBack();
                return ['status' => false, 'message' => 'No valid data to insert'];
            }

            (new $this->model)::insert($dataToInsert);

            DB::commit();
            return ['status' => true, 'message' => 'Hostel saved successfully'];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => false, 'message' => 'An error occurred: ' . $e->getMessage()];
        }
    }

    public function update($id, $request)
    {
        // print_r($request->all());die;
        DB::beginTransaction();
        try {
            $db = $this->model->find($id);
            if ($db) {
                $db->name = $request->name;
                $db->hostel_no = $request->hostel_no;
                $db->warden_name = $request->warden_name;
                $db->school_id = session('school_id') ?? 0;

                // $db->capacity = $request->capacity ?? null;
                // $db->contact_no = $request->contact_no ?? null;
                // $db->capacity = $request->capacity ?? null;
                // $db->address = $request->address ?? null;
                $db->amount = $request->amount ?? null;
                $db->updated_by = authUserId();

                if ($db->save()) {
                    DB::commit();
                    return true;
                }
            }
            return false;
        } catch (Exception $e) {
            DB::rollBack();
            return false;
        }
    }

    public function delete($id)
    {
        $record = $this->model->find($id);
        if ($record) {
            return $record->delete();
        }
        return false;
    }
}
