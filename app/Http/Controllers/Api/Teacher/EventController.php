<?php
namespace App\Http\Controllers\Api\Teacher;

use App\Http\Controllers\Controller;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Repositories\School\EventRepository;
use App\Http\Requests\School\storeEvent;
use Illuminate\Http\Request;

class EventController extends ApiBaseController
{
    private $repo;

    public function __construct(EventRepository $repo)
    {
        $this->repo = $repo;
    }

    public function index(Request $request)
    {
        $data = $this->repo->list($request->all());
        return $this->success($data, 'Event lists');
    }

    public function store(storeEvent $request)
    {
        // print_r($request->all());die;
        $event = $this->repo->store($request->all());

        return $this->success([], 'Event Created Successfully');

        return response()->json([
            'status' => true,
            'message' => 'Holiday Created',
            'data' => $holiday
        ]);
    }

    public function show($id)
    {
        $data = $this->repo->find($id);
        return $this->success($data, 'Event row');
    }

    public function update(storeEvent $request,$id)
    {
        $holiday = $this->repo->update($id,$request->all());
        return $this->success([], 'Event Updated Successfully');
    }

    public function destroy($id)
    {
        $this->repo->delete($id);
        return $this->success([], 'Event Deleted Successfully');
    }

    public function delete($id)
    {
        $this->repo->delete($id);
        return $this->success([], 'Event Deleted Successfully');
    }
}