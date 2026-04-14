<?php
namespace App\Repositories\Backend;
use Illuminate\Support\Facades\Auth;
use App\Models\{School,User};

class StudentRepository
{
    protected $model;
    protected $user;
    public function __construct(School $model,User $user)
    {
        $this->model = $model;
        $this->user = $user;
    }

    public function getSchoolsForDataTable($request)
    {
        $start = $request->start;  // The offset from DataTable
        $length = $request->length; // The number of records to return

        $query = $this->model->query()->with(['state','city']);

        if ($request->has('search') && $request->search['value'] != '') {
            $query->where('name', 'like', '%' . $request->search['value'] . '%')->orwhere('email', 'like', '%' . $request->search['value'] . '%')->orwhere('contact_no', 'like', '%' . $request->search['value'] . '%');
        }

        if ($request->has('order') && count($request->order)) {
            $columnIndex = $request->order[0]['column'];
            $columnName = 'name';//$request->columns[$columnIndex]['data'];
            $columnSortOrder = $request->order[0]['dir'];
            $query->orderBy($columnName, $columnSortOrder);
        }

        $schools = $query->skip($start)->take($length);

        return $schools;
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function allcount()
    {
        return $this->model->count();
    }

    public function create($request)
    {
        try {

            $db = new $this->model;
            $db->name = $request->name;
            $db->code = $request->code;
            $db->email = $request->email;
            $db->contact_no = $request->contact_no;
            $db->alternate_contact_no = $request->alternate_contact_no;
            $db->latitude = $request->latitude;
            $db->longitude = $request->longitude;
            $db->website = $request->website;
            $db->board = $request->board;
            $db->brand_name = $request->brand_name;
            $db->mobile_app = $request->mobile_app;
            $db->playstore_name = $request->playstore_name;
            $db->reciept_no_code = $request->reciept_no_code;
            $db->sr_no_auto_start = $request->sr_no_auto_start;
            $db->registration_fee = $request->registration_fee;
            $db->admit_card_lines = $request->admit_card_lines;
            $db->state_id = $request->state;
            $db->city_id = $request->city;
            $db->address = $request->address;
            $db->sms_user = $request->sms_user;
            $db->sms_password = $request->sms_password;
            $db->sms_sender_id = $request->sms_sender_id;
            $files = [
                'school_logo' => 'uploads/school/logos',
                'principal_sign_img' => 'uploads/school/principal_sign',
                'exam_incharge_sign_img' => 'uploads/school/exam_incharge_sign',
                'class_teacher_sign_img' => 'uploads/school/class_teacher_sign',
                'other_sign_img' => 'uploads/school/other_doc'
            ];

            foreach ($files as $field => $path) {
                if ($request->hasFile($field)) {
                    $db->{$field} = uploadFile($request->file($field), $path);
                }
            }

            if($db->save()){
               $user = new $this->user;
               $user->name = $db->name;
               $user->email = $db->email;
               $user->role_id = 2;
               $user->password = bcrypt($request->password);
               $user->created_by = Auth::user()->id;
               $user->save();

               //update user id
               $db->user_id = $user->id;
               $db->save();
               return true;
            }
            return false;
        } catch (Exception $e) {
            return false;
        }

        return false;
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
                $user = $this->user->find($record->user_id);
                $user->status = $record->status == 2 ? 2 : 1;
                $user->updated_by = Auth::user()->id;
                $user->save();
                return $record;
            }
        }
        return false;
    }

    public function update($id, $request)
    {
         try {

            $db = $this->model->find($id);
            $db->name = $request->name;
            $db->code = $request->code;
            $db->email = $request->email;
            $db->contact_no = $request->contact_no;
            $db->alternate_contact_no = $request->alternate_contact_no;
            $db->latitude = $request->latitude;
            $db->longitude = $request->longitude;
            $db->website = $request->website;
            $db->board = $request->board;
            $db->brand_name = $request->brand_name;
            $db->mobile_app = $request->mobile_app;
            $db->playstore_name = $request->playstore_name;
            $db->reciept_no_code = $request->reciept_no_code;
            $db->sr_no_auto_start = $request->sr_no_auto_start;
            $db->registration_fee = $request->registration_fee;
            $db->admit_card_lines = $request->admit_card_lines;
            $db->state_id = $request->state;
            $db->city_id = $request->city;
            $db->address = $request->address;
            $db->sms_user = $request->sms_user;
            $db->sms_password = $request->sms_password;
            $db->sms_sender_id = $request->sms_sender_id;
            $files = [
                'school_logo' => 'uploads/school/logos',
                'principal_sign_img' => 'uploads/school/principal_sign',
                'exam_incharge_sign_img' => 'uploads/school/exam_incharge_sign',
                'class_teacher_sign_img' => 'uploads/school/class_teacher_sign',
                'other_sign_img' => 'uploads/school/other_doc'
            ];

            foreach ($files as $field => $path) {
                if ($request->hasFile($field)) {
                    $db->{$field} = uploadFile($request->file($field), $path,$db->{$field});
                }
            }

            if($db->save()){
               $user = $this->user->find($db->user_id);
               $user->name = $db->name;
               $user->email = $db->email;
               $user->updated_by = Auth::user()->id;
               $user->save();
               return true;
            }
        } catch (Exception $e) {
            return false;
        }

        return false;
    }

    public function delete($id)
    {
        $record = $this->model->find($id);
        if ($record) {
            $user = $this->user->find($record->user_id);
            if($user)
            {
                $user->delete();
            }
            return $record->delete();
        }
        return false;
    }
}
