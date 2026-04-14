<?php
namespace App\Repositories\Backend;
use Illuminate\Support\Facades\Auth;
use App\Models\{Session,SessionAssignSchool};
use Carbon\Carbon;
use DB;
use Yajra\DataTables\DataTables;

class SessionRepository
{
    protected $model;
    protected $sessionAssignSchool;
    public function __construct(Session $model,SessionAssignSchool $sessionAssignSchool)
    {
        $this->model = $model;
        $this->sessionAssignSchool = $sessionAssignSchool;
    }

    public function dataTable($request)
    {
        $db = $this->model->query()->select(['id', 'name','created_at', 'status', ]);
        return DataTables::of($db)
         ->addIndexColumn()
         ->addColumn('status', function ($row) {
                    $cls = $row->status == 1 ? 'success' : 'danger';
                    $status = $row->status == 1 ? 'Active' : 'Inactive';

                    return '<a href="javascript:void(0);" id="status-update"
                            data-id="' . $row->id . '"
                            data-action="' . route('session.status') . '">
                            <span class="badge badge-' . $cls . '">' . $status . '</span>
                        </a>';
                })
            ->addColumn('actions', function ($row) {
                return '
                    <button class="btn btn-sm btn-primary edit" data-id="' . $row->id . '">Edit</button>
                    <button class="btn btn-sm btn-danger delete" data-id="' . $row->id . '">Delete</button>

                ';
            })
            ->rawColumns(['actions','status'])
            ->make(true);
    }

    public function getTopSchools()
    {
        return $this->model->orderBy('name', 'desc')->take(5)->get();
    }

    public function all()
    {
        return $this->model->orderBy('name', 'asc')->get();
    }
    public function allcount()
    {
        return $this->model->count();
    }

    public function allActive()
    {
        return $this->model->where(['status' => 1])->orderBy('name', 'asc')->get();
    }

    public function getCurrentSession()
    {
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;

        if ($currentMonth >= 1) {
            $startYear = $currentYear;
            $endYear = substr($currentYear + 1, -2);
        } else {
            $startYear = $currentYear - 1;
            $endYear = substr($currentYear, -2);
        }

        $sessionName = $startYear . '-' . $endYear;
         return $this->model->where(['status' => 1,'name'=>$sessionName])->orderBy('name', 'asc')->first();
        // \App\Models\Session::find(session('session_id'))

    }

    public function findWhere()
    {
        return $this->model->where(['status' => 1])->orderBy('name', 'asc')->get();
    }

    public function findSchoolBy()
    {
        return $this->sessionAssignSchool->where(['school_id' => session('school_id')])->get();
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function updateStatus($request)
    {
        $record = $this->model->find($request->id);
        if ($record) {
            if($record->status == 2)
            {
                $record->status = 1; //inactive
            }else{
                $record->status = 2;
            }
            $record->updated_by = authUserId();
            if($record->save()){
                return $record;
            }
        }
        return false;
    }

    public function create($request)
    {
        DB::beginTransaction();
        try {

            if (is_array($request->name)) {
                foreach ($request->name as $key => $name) {
                    $db = new $this->model;
                    $db->name = $name;
                    $db->created_by = Auth::user()->id;
                    if (!$db->save()) {
                        DB::rollBack();
                        return false;
                    }
                }
                DB::commit();
                return true;
            }else{
                $db = new $this->model;
                $db->name = $request->name;
                $db->created_by = Auth::user()->id;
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

        return false;
    }

    public function update($id, $request)
    {
        $record = $this->model->find($id);
        if ($record) {
            $record->name = $request->name;
            $record->updated_by = authUserId();
            if($record->save()){
               return true;
            }
            return $record;
        }
        return null;
    }

    public function delete($id)
    {
        $record = $this->model->find($id);
        if ($record) {
            return $record->delete();
        }
        return false;
    }

    public function assign($id, $request)
    {
    try {
        $assignSchools = $request->input('assign', []);
        SessionAssignSchool::where('session_id',$id)->whereNotIn('session_id', $assignSchools)->delete();
        foreach ($assignSchools as $schoolId) {
            SessionAssignSchool::updateOrCreate(
                ['school_id' => $schoolId, 'session_id' => $id],
                ['created_by' => Auth::user()->id,'updated_by'=>Auth::user()->id ,'status'=>1]
            );
        }
        return true;

    } catch (Exception $e) {
        return false;
    }
    }
}
