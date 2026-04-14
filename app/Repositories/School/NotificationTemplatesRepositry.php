<?php
namespace App\Repositories\School;

use App\Models\NotificationTemplate;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class NotificationTemplatesRepositry
{
    protected $model;

    public function __construct(NotificationTemplate $model)
    {
        $this->model = $model;
    }

    public function dataTable($request)
    {
        $school_id = session('school_id') ?? 0;

        $query = $this->model->query();
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }

        return $query;
    }

    public function all()
    {
        return $this->model->get();
    }

    public function allcount()
    {
        $query = $this->model->query();
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }
        return $query->count();
    }

    public function allActive()
    {
        $query = $this->model->query();

        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }
        return $query->where(['status' => 1])->get();
    }

    public function findWhere($where)
    {
        return $this->model->where($where)->get();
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
        try {
            $school_id = session('school_id') ?? NULL;

            $db = new $this->model;
            $db->name = $request->name;
            $db->message = $request->message;
            $db->school_id = $school_id;
            $db->created_by = authUserId();
            if ($db->save()) {
                return [
                    'status' => true,
                    'message' => 'Created successfully.',
                ];
            }
            return [
                'status' => false,
                'message' => 'Something went wrong.',
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'message' => 'Something went wrong.',
            ];
        }
    }

    public function update($id, $request)
    {
        try {
            $db = $this->model->find($id);
            if ($db) {
                $db->name = $request->name;
                $db->message = $request->message;
                $db->updated_by = authUserId();

                if ($db->save()) {
                    return [
                        'status' => true,
                        'message' => 'Updated successfully.',
                    ];
                }
            }
            return [
                'status' => false,
                'message' => 'record not found.',
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'message' => 'Something went wrong.',
            ];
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
