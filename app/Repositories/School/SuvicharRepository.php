<?php
namespace App\Repositories\School;

use App\Models\{Suvichar};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;

class SuvicharRepository
{
    protected $model;

    public function __construct(Suvichar $suvichar)
    {
        $this->model = $suvichar;
    }

    public function all($schoolId = null)
    {
        $query = $this->model->query();
        $query->select('id', 'text', 'created_at', 'type');

        if ($schoolId) {
            $query->where('school_id', $schoolId);
        }
        $query->orderBy('created_at','desc');
        return $query->get();
    }

    // Find by ID
    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    // Create new suvichar
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    // Update existing suvichar
    public function update($id, array $data)
    {
        $suvichar = $this->find($id);
        $suvichar->update($data);
        return $suvichar;
    }

    // Delete suvichar
    public function delete($id)
    {
        $suvichar = $this->find($id);
        return $suvichar->delete();
    }

    public function schoolByfirst($school_id)
    {
        $suvichar = $this->model->where('school_id', $school_id);
        return $suvichar->latest()->first();
    }
}
