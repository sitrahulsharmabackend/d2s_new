<?php
namespace App\Repositories\Backend;
use Illuminate\Support\Facades\Auth;
use App\Models\{School,User,PermissionAssignSchool,Permission,SchoolInfo};
use Yajra\DataTables\DataTables;

class SchoolRepository
{
    protected $model;
    protected $user;
    protected $MasterPermission;
    public function __construct(School $model,User $user,Permission $MasterPermission)
    {
        $this->model = $model;
        $this->user = $user;
        $this->MasterPermission = $MasterPermission;
    }

    public function getSchoolsForDataTable($request)
    {
        $db = $this->model->query()->with(['state','city','user'])
        ->select([
            'schools.id as id',
            'schools.user_id as user_id',
            'schools.name as name',
            'schools.email as email',
            'schools.contact_no as contact_no',
            'schools.state_id',
            'schools.city_id',
            'schools.created_at',
            'schools.status',
        ]);
        return DataTables::of($db)
         ->addIndexColumn()
         ->addColumn('status', function ($row) {
                    $cls = $row->status == 1 ? 'success' : 'danger';
                    $status = $row->status == 1 ? 'Active' : 'Inactive';

                    return '<a href="javascript:void(0);" id="status-update"
                            data-id="' . $row->id . '"
                            data-action="' . route('school.status') . '">
                            <span class="badge badge-' . $cls . '">' . $status . '</span>
                        </a>';
                })
            ->addColumn('state_name', function ($row) {
                return $row->state ? $row->state->name : '';
            })
            ->addColumn('user_name', function ($row) {
                return $row->user ? $row->user->username : '';
            })
            ->addColumn('city_name', function ($row) {
                return $row->city ? $row->city->name : '';
            })
            ->addColumn('actions', function ($row) {
                 $editForm = '<button type="button" class="btn btn-info btn-sm open-modal" data-id="'.$row->id .'">
    <i class="fas fa-edit"></i>
</button>';
$permissionForm = '<button type="button" class="btn btn-info btn-sm open-permission-modal" data-id="'.$row->id .'" >
<i class="fas fa-user-shield"></i>
</button> ';
$permissionForm = '';
                return $editForm.'  '.$permissionForm.' <button class="btn btn-sm btn-danger delete"  data-action="' . route('school.delete', $row->id) . '" data-id="' . $row->id . '"> <i class="fas fa-trash-alt"></i></button>
                     <a  style="" href="' . route('login.as', $row->user_id) . '" class="btn btn-primary btn-circle icon" title="Login as">
                            <i class="fas fa-sign-in-alt"></i>
                            </a>

                ';
            })
            ->rawColumns(['actions','status'])
            ->make(true);
    }

    public function find($id)
    {
        return $this->model->with('user')->find($id);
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
            $db->reciept_no = $request->reciept_no;
            $db->formal_reciept_no = $request->formal_reciept_no;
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
               $user->username = $user->username ?? $request->username;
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
            $db->reciept_no = $request->reciept_no;
            $db->formal_reciept_no = $request->formal_reciept_no;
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
               $user->username = $user->username ?? $request->username;
               if(request()->filled('password') && request()->filled('cpassword')){
               $user->password = bcrypt($request->password);
               }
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


    public function allActive()
    {
        return $this->model->where(['status' => 1])->orderBy('name', 'asc')->get();
    }


    public function allActiveMasterPermission()
    {
        return $this->MasterPermission->orderBy('name', 'asc')->get();
    }
    public function assign($id, $request)
    {
    try {
        $assignSchools = $request->input('permission', []);
        PermissionAssignSchool::whereNotIn('permission_id',$assignSchools)->where('school_id', $id)->delete();
        foreach ($assignSchools as $pid) {
            PermissionAssignSchool::updateOrCreate(
                ['school_id' => $id, 'permission_id' => $pid],
                ['created_by' => Auth::user()->id,'updated_by'=>Auth::user()->id ,'status'=>1]
            );
        }
        return true;

    } catch (Exception $e) {
        return false;
    }
    }


    function getSchoolId()
    {
        $school_id = 0;
        $user = auth()->user();
        if ((int)$user->role_id == 2) {
            $school_id = $user->school ? $user->school->id : 0;
        } else if ($user->role_id > 2) {
            $school_id = auth()->user()->teacher ? auth()->user()->teacher->school_id : 0;
        }
        return $school_id;
    }

    public function infoList($request)
    {
        return SchoolInfo::where('school_id' , $request->request_school_id)->pluck('content','type');
    }

    public function saveSchoolsInfo($request)
    {
        return SchoolInfo::updateOrCreate(
            [
                'school_id' => getSchoolId(),
                'type'      => $request->type
            ],

            [
                'content' => $request->content
            ]

        );

    }
}
