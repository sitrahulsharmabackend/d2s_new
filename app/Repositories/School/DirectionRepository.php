<?php 

namespace App\Repositories\School;

use App\Models\SchoolDirection;

class DirectionRepository
{

    public function dataTable($request)
    {
        return SchoolDirection::select('*')->where('school_id', getSchoolId())->latest();
    }

    public function getDirection()
    {
        return SchoolDirection::where('school_id', getSchoolId())->first();

    }
    //for api
    public function getDirectionForApi($request)
    {
        return SchoolDirection::select('school_name','address','latitude','longitude','phone','type')->where('school_id', $request->request_school_id)->get();

    }

    public function find($id)
    {

        return SchoolDirection::where(['school_id'=> getSchoolId(),'id'=>$id])->first();

    }

    public function store($data)
    {

        return SchoolDirection::Create(
            $data
        );

    }

    public function update($id,$data)
    {

        return SchoolDirection::updateOrCreate(

            ['school_id' => getSchoolId(),'id'=>$id],

            $data

        );

    }

    public function updateStatus($id)
    {
        $db = $this->find($id);
        $db->status = $db->status == 1 ? 0 : 1;
        return $db->save();
    }

}