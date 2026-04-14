<?php
namespace App\Repositories\Backend;

use App\Models\City;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class CityRepository
{
    protected $model;
    public function __construct(City $model)
    {
        $this->model = $model;
    }

    public function findState($id)
    {
        return $this->model->where(['state_id' => $id, 'status' => 1])->orderBy('name', 'asc')->get();
    }

    public function dataTable($request)
    {
        $db = $this->model
        ->query()
        ->with('state')
        ->select([
            'cities.id as id',
            'cities.name as name',
            'cities.state_id',
            'cities.created',
            'cities.status',
        ]);
        return DataTables::of($db)
         ->addIndexColumn()
          ->addColumn('status', function ($row) {
                    $cls = $row->status == 1 ? 'success' : 'danger';
                    $status = $row->status == 1 ? 'Active' : 'Inactive';

                    return '<a href="javascript:void(0);" id="status-update"
                            data-id="' . $row->id . '"
                            data-action="' . route('city.status') . '">
                            <span class="badge badge-' . $cls . '">' . $status . '</span>
                        </a>';
                })
         ->addColumn('state_name', function ($row) {
                return $row->state ? $row->state->name : '';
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


    public function all()
    {
        return $this->model->all();
    }

    public function allcount()
    {
        return $this->model->count();
    }

    public function findWhere()
    {
        return $this->model->where(['country_id' => 101, 'status' => 1])->orderBy('name', 'asc')->get();
    }

    public function find($id)
    {
        return $this->model->with('state')->find($id);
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
            if($record->save()){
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
            $db->state_id = $request->state_id;
            $db->created = Carbon::now();
            $db->modified = Carbon::now();
            if($db->save()){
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
            $record->state_id = $request->state_id;
            $record->modified = Carbon::now();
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
}
