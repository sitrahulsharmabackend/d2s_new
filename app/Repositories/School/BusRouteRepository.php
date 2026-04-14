<?php
namespace App\Repositories\School;

use App\Models\{BusRoute, School, User, Role, ClassAssignTeacher};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;

class BusRouteRepository
{
    protected $model;
    protected $user;

    public function __construct(BusRoute $model, User $user)
    {
        $this->model = $model;
        $this->user = $user;
    }

    public function dataTable($request)
    {
        $query = $this->model->query();
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }
        return $query;
    }

    public function all()
    {
        return $this->model->orderBy('routename', 'asc')->get();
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
        return $query->orderBy('routename', 'asc')->get();
    }

    public function allActiveBus()
    {
        $query = $this->model->where(['status' => 1]);
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }
        return $query->orderBy('routename', 'asc')->get(['id','routename as name','school_id']);
    }

    public function findWhere($where)
    {
        return $this->model->where($where)->orderBy('routename', 'asc')->get();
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
            $db->routename = $request->routename;
            $db->routedetail = $request->routedetail;
            $db->routefare = $request->routefare;
            $db->school_id = $school_id;
            $db->created_by = authUserId();

            if ($db->save()) {
                DB::commit();
            return ['status' => true, 'message' => 'Bus route saved successfully'];

            }
            return ['status' => false, 'message' => 'Something went wrong.'];
        } catch (Exception $e) {
            DB::rollBack();
            return ['status' => false, 'message' => 'An error occurred: ' . $e->getMessage()];
        }
    }

    public function create_mul($request)
    {
        DB::beginTransaction();
        $school_id = session('school_id') ?? 0;

        try {
            $routename = $request->input('routename', []);
            $routedetail = $request->input('routedetail', []);
            $routefare = $request->input('routefare', []);

            $maxLength = max(count($routename), count($routedetail), count($routefare));

            $routename = array_pad($routename, $maxLength, '');
            $routedetail = array_pad($routedetail, $maxLength, '');
            $routefare = array_pad($routefare, $maxLength, '');

            $dataToInsert = [];

            for ($i = 0; $i < $maxLength; $i++) {
                $rowRoutename = $routename[$i];
                $rowRoutedetail = $routedetail[$i];
                $rowroutefare = $routefare[$i];

                if (empty(trim($rowRoutename)) && empty(trim($rowRoutedetail)) && empty(trim($rowroutefare))) {
                    continue;
                }

                $dataToInsert[] = [
                    'routename' => $rowRoutename,
                    'routedetail' => $rowRoutedetail,
                    'routefare' => $rowroutefare,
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
            return ['status' => true, 'message' => 'Bus route saved successfully'];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => false, 'message' => 'An error occurred: ' . $e->getMessage()];
        }
    }

    public function createold($request)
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
                $db->routename = $request->routename;
                $db->routedetail = $request->routedetail;
                $db->routefare = $request->routefare;
                $db->school_id = session('school_id') ?? 0;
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
