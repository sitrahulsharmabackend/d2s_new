<?php

namespace App\Http\Controllers\Api\Teacher;

use App\Enums\ExamAllType;
use App\Enums\SubjectType;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Repositories\School\{SuvicharRepository};
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class SuvicharController extends ApiBaseController
{
    protected $suvicharRepo;

    public function __construct(SuvicharRepository $suvicharRepo)
    {
        $this->suvicharRepo = $suvicharRepo;
    }

    public function index(Request $request)
    {
        $suvichars = $this->suvicharRepo->all($request->request_school_id);
        return $this->success($suvichars, 'Suvichars retrieved successfully');
    }

    // Store new suvichar

    public function store(Request $request)
    {
        $request->validate([
            'text' => 'required|string',
            'type' =>'required|string|in:SUVICHAR,ALERT'
        ]);

        $suvichar = $this->suvicharRepo->create(array_merge(
            $request->only(['school_id', 'text','type']),
            ['created_by' => auth()->user()->id]  // automatically set logged-in user
        ));
        return $this->success($suvichar, 'Suvichar created successfully');
    }

    // Show single suvichar
    public function show($id)
    {
        try {
            $suvichar = $this->suvicharRepo->find($id);
            return $this->success($suvichar, 'Suvichar retrieved successfully');
        } catch (\Exception $e) {
            return $this->error('Suvichar not found', 404);
        }
    }

    // Update suvichar

    public function update(Request $request, $id)
    {
        $request->validate([
            'text' => 'required|string',
            'type' =>'required|string|in:SUVICHAR,ALERT'
        ]);

        try {
            $suvichar = $this->suvicharRepo->update($id, array_merge(
            $request->only(['school_id', 'text','type']),
            ['updated_by' => auth()->user()->id]  // automatically set logged-in user
        ));
            return $this->success($suvichar, 'Suvichar updated successfully');
        } catch (\Exception $e) {
            return $this->error('Suvichar not found', 404);
        }
    }

    // Delete suvichar
    //destroy

    public function delete($id)
    {
        try {
            $this->suvicharRepo->delete($id);
            return $this->success(null, 'Suvichar deleted successfully');
        } catch (\Exception $e) {
            return $this->error('Suvichar not found', 404);
        }
    }
}
