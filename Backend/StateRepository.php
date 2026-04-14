<?php
namespace App\Repositories\Backend;

use App\Models\State;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class StateRepository
{
    protected $model;

    public function __construct(State $model)
    {
        $this->model = $model;
    }

    public function dataTable_old($request)
    {
        $start = $request->start;  // The offset from DataTable
        $length = $request->length;  // The number of records to return

        $query = $this->model->query();

        if ($request->has('search') && $request->search['value'] != '') {
            $query->where('name', 'like', '%' . $request->search['value'] . '%');
        }

        if ($request->has('order') && count($request->order)) {
            $columnIndex = $request->order[0]['column'];
            $columnName = $request->columns[$columnIndex]['data'];
            $columnSortOrder = $request->order[0]['dir'];
            $query->orderBy($columnName, $columnSortOrder);
        }

        $schools = $query->skip($start)->take($length);

        return $schools;
    }

    public function dataTable($request)
    {
        $db = $this->model->query()->select(['id', 'name','created as created_at', 'status', ]);
        return DataTables::of($db)
         ->addIndexColumn()
         ->addColumn('status', function ($row) {
                    $cls = $row->status == 1 ? 'success' : 'danger';
                    $status = $row->status == 1 ? 'Active' : 'Inactive';

                    return '<a href="javascript:void(0);" id="status-update"
                            data-id="' . $row->id . '"
                            data-action="' . route('state.status') . '">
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
        return $this->model->where(['country_id' => 101, 'status' => 1])->orderBy('name', 'asc')->get();
    }

    public function findWhere()
    {
        return $this->model->where(['country_id' => 101, 'status' => 1])->orderBy('name', 'asc')->get();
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
            if ($record->save()) {
                return $record;
            }
        }
        return false;
    }

    public function create($request)
    {
        try {
            $db = new $this->model;
            $db->name = $request->name;
            $db->country_id = 101;
            $db->created = Carbon::now();
            $db->modified = Carbon::now();
            if ($db->save()) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            return false;
        }

        return false;
    }

    public function update($id, $request)
    {
        $record = $this->model->find($id);
        if ($record) {
            $record->name = $request->name;
            $record->modified = Carbon::now();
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
}
