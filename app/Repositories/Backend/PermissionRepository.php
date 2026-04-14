<?php
namespace App\Repositories\Backend;
use Illuminate\Support\Facades\Auth;
use App\Models\Permission;
use Carbon\Carbon;

class PermissionRepository
{
    protected $model;
    public function __construct(Permission $model)
    {
        $this->model = $model;
    }

    public function dataTable($request)
    {
        $start = $request->start;  // The offset from DataTable
        $length = $request->length; // The number of records to return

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
        return $this->model->orderBy('name', 'asc')->get();
        // return $this->model->where(['status' => 1])->orderBy('name', 'asc')->get();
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
            $db->guard_name = $request->name;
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
            $record->guard_name = $request->name;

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
