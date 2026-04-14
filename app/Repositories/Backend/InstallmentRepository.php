<?php
namespace App\Repositories\Backend;

use App\Http\Resources\InstallmentResource;
use App\Models\{Installment, InstallmentAssignSchool};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use DB;

class InstallmentRepository
{
    protected $model;
    protected $InstallmentAssignSchool;

    public function __construct(Installment $model, InstallmentAssignSchool $InstallmentAssignSchool)
    {
        $this->model = $model;
        $this->InstallmentAssignSchool = $InstallmentAssignSchool;
    }

    public function dataTable($request)
    {
        $db = $this->model->query()->select([
            'id',
            'name',
            DB::raw('DATE_FORMAT(created_at, "%d-%b-%Y %h:%i %p") as created_at'),
            'status',
        ]);
        return DataTables::of($db)
            ->addIndexColumn()
            ->addColumn('status', function ($row) {
                $cls = $row->status == 1 ? 'success' : 'danger';
                $status = $row->status == 1 ? 'Active' : 'Inactive';

                return '<a href="javascript:void(0);" id="status-update"
                            data-id="' . $row->id . '"
                            data-action="' . route('installment.status') . '">
                            <span class="badge badge-' . $cls . '">' . $status . '</span>
                        </a>';
            })
            ->addColumn('actions', function ($row) {
                return '
                    <button class="btn btn-sm btn-primary edit" data-id="' . $row->id . '">Edit</button>
                    <button class="btn btn-sm btn-danger delete" data-id="' . $row->id . '">Delete</button>

                ';
            })
            ->rawColumns(['actions', 'status'])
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

    public function findWhere()
    {
        return $this->model->where(['status' => 1])->orderBy('name', 'asc')->get();
    }

    public function findSchoolBy($id = null)
    {
        return $this->InstallmentAssignSchool->with(['installment'])->where(['school_id' => ($id ? $id : session('school_id'))])->orderBy('installment_id','asc')->get();
    }



    public function findSchoolByResource($id = null, $is_reverse = false)
    {
        $data = $this->findSchoolBy($id)->load('installment')->sortBy(function ($item) {
            return $item->installment->created_at;
        })->values()->map(function ($item) {
            return [
                'id' => $item->id,
                'pay_date' => $item->id,
                'installment_id' => $item->installment_id,
                'name' => $item->installment->name,
            ];
        });

        if ($is_reverse) {
            $data = $data->reverse()->values();
        }

        return $data->toArray();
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
            if (is_array($request->name)) {
                foreach ($request->name as $name) {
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
            } else {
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
            if ($record->save()) {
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

    public function classBySchool($request)
    {
        $res = '';
        if (request()->has('id')) {
            $data = $this->findSchoolBy(request('id'));
            $installment = $this->allActive();
            $installmentIds = $data->pluck('installment_id')->toArray();
            $options = $installment->map(function ($item) use ($installmentIds) {
                $selected = in_array($item->id, $installmentIds) ? 'selected' : '';
                return "<option value='{$item->id}' {$selected}>{$item->name}</option>";
            })->toArray();
            $res = implode('', $options);
        }

        return $res;
    }

    public function assign($request)
    {
        try {
            $id = $request->school;
            $assignInstallment = $request->input('assign', []);

            $query = $this
                ->InstallmentAssignSchool
                ->where('school_id', $id);

            if (!empty($assignClass)) {
                $query->whereNotIn('installment_id', $assignInstallment);
            }

            if ($query->exists()) {
                $query->delete();
            }
            foreach ($assignInstallment as $Installment) {
                InstallmentAssignSchool::updateOrCreate(
                    ['school_id' => $id, 'installment_id' => $Installment],
                    ['created_by' => Auth::user()->id, 'updated_by' => Auth::user()->id, 'status' => 1]
                );
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
