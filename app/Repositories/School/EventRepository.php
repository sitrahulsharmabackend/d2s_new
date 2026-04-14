<?php
namespace App\Repositories\School;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;

class EventRepository
{

    public function list($filters)
    {
        $query = Event::query();

        $query->where('school_id',$filters['request_school_id']);
        $query->where('session_id',$filters['request_session_id']);

        $query->when(isset($filters['from_date']), function ($q) use ($filters) {
            $q->where('from_date', '>=', Carbon::parse($filters['from_date'])->startOfDay());
        });
        $query->when(isset($filters['to_date']), function ($q) use ($filters) {
            $q->where('to_date', '<=', Carbon::parse($filters['to_date'])->endOfDay());
        });

        return $query->orderBy('from_date','ASC')->get();
    }

    public function store($data)
    {
        $data['school_id'] = $data['request_school_id'];
        $data['session_id'] = $data['request_session_id'];
        return Event::create($data);
    }

    public function update($id,$data)
    {
        $Event = Event::findOrFail($id);

        $Event->update($data);

        return $Event;
    }

    public function find($id)
    {
        return Event::findOrFail($id);
    }

    public function delete($id)
    {
        $event = Event::findOrFail($id);
        return $event->delete();
    }

}
