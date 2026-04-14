<?php
namespace App\Http\Controllers\Api\Students;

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
}