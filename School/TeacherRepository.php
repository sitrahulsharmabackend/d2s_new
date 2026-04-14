<?php
namespace App\Repositories\School;

use App\Http\Resources\TeacherClassResource;
use App\Models\{Teacher, School, User, Role, ClassAssignTeacher};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;
use App\Http\Resources\TeacherSubjectResource;

class TeacherRepository
{
    protected $model;
    protected $user;

    public function __construct(Teacher $model, User $user)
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
        return $this->model->orderBy('first_name', 'asc')->get();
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

    public function allActive($is_api = false)
    {
        $query = $this->model->where(['status' => 1]);
        if($is_api){
            $school_id = request('request_school_id');

        }else{

            $school_id = session('school_id') ?? 0;
        }
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }
        return $query->orderBy('first_name', 'asc')->get();
    }

    public function allStaff($where = [], $select = [])
    {
        $query = $this->model->where(['teachers.status' => 1]);
        $query->join('users', 'users.id', 'teachers.user_id');

        if (!empty($where)) {
            $query->where($where);
        }

        if (!empty($select)) {
            $query->select($select);
        }
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query->where('teachers.school_id', $school_id);
        }
        return $query->orderBy('teachers.first_name', 'asc')->get();
    }

    public function findWhere($where)
    {
        return $this->model->where($where)->orderBy('first_name', 'asc')->get();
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
                $user = $this->user->find($record->user_id);
                $user->status = $record->status == 2 ? 2 : 1;
                $user->updated_by = Auth::user()->id;
                $user->save();
                return $record;
            }
        }
        return false;
    }

    public function create($request)
    {
        DB::beginTransaction();
        try {
            $db = new $this->model;
            $db->email = $request->email;
            $db->first_name = $request->first_name;
            $db->last_name = $request->last_name;
            $db->dob = $request->dob;
            $db->contact = $request->contact;
            $db->address = $request->address;

            $db->school_id = session('school_id') ?? 0;
            // $class = $request->class != '' ? explode('_',$request->class) :[];
            // if(!empty($class)){
            //     $db->class_id = $class[0] ?? null;
            //     $db->section_id = $class[1] ?? null;
            // }
            $db->subject_id = $request->role_id == '4' ? $request->subject_id : NULL;
            $db->state_id = $request->state_id;
            $db->city_id = $request->city_id;
            $db->status = 1;
            $db->sessionid = session('session_id') ?? 0;
            $db->created_by = Auth::user()->id;

            if ($db->save()) {
                $class = !empty($request->class) ? $request->class : [];
                $this->classAssign($db->id, $class);
                $user = new $this->user;
                $user->name = $db->first_name . ($db->last_name ? ' ' . $db->last_name : '');
                $user->email = $db->email;
                $user->role_id = $request->role_id;
                $user->password = bcrypt($request->password);
                $user->created_by = Auth::user()->id;
                $user->deleted_at = NULL;
                $user->save();

                // update user id
                $db->user_id = $user->id;
                $db->save();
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
                $db->email = $request->email;
                $db->first_name = $request->first_name;
                $db->last_name = $request->last_name;
                $db->dob = $request->dob;
                $db->contact = $request->contact;
                $db->address = $request->address;
                // $class = $request->class != '' ?  explode('_',$request->class) :[];

                // if(!empty($class)){
                //     $db->class_id = $class[0] ?? null;
                //     $db->section_id = $class[1] ?? null;
                // }
                $db->subject_id = (int) $request->role_id == 4 ? $request->subject_id : NULL;

                $db->school_id = session('school_id') ?? 0;
                $db->state_id = $request->state_id;
                $db->city_id = $request->city_id;
                // $db->session_id = 1;
                // $db->status = 1;
                $db->updated_by = authUserId();

                if ($db->save()) {
                    $class = !empty($request->class) ? $request->class : [];

                    $this->classAssign($db->id, $class);
                    $user = $this->user->find($db->user_id);
                    if ($user) {
                        $user->name = $db->first_name . ($db->last_name ? ' ' . $db->last_name : '');
                        $user->email = $db->email;
                        $user->role_id = $request->role_id;
                        $user->updated_by = Auth::user()->id;
                        $user->save();
                    }
                    DB::commit();
                    return true;
                }
            }
        } catch (Exception $e) {
            DB::rollBack();
            return false;
        }

        return false;
    }

    function classAssign($teacher_id, $class, $flag = true)
    {
        foreach ($class ?? [] as $i => $class_section) {
            $row = explode('_', $class_section);
            $class_id = $row[0];
            $section_id = $row[1];
            $exe = ClassAssignTeacher::where(['teacher_id' => $teacher_id, 'class_id' => $class_id, 'section_id' => $section_id])->first();
            if (!$exe) {
                $exe = new ClassAssignTeacher();
                $exe->teacher_id = $teacher_id;
                $exe->class_id = $class_id;
                $exe->section_id = $section_id;
                $exe->created_by = authUserId();
                $exe->status = 1;
                $exe->save();
            } else {
                $exe->updated_by = authUserId();
                $exe->status = 1;
                $exe->save();
            }
        }

        $existingRecords = ClassAssignTeacher::where('teacher_id', $teacher_id)->get();

        $class_sections = array_map(function ($section) {
            return explode('_', $section);
        }, $class ?? []);

        foreach ($existingRecords as $record) {
            $existsInClass = false;

            foreach ($class_sections as $section) {
                if ($section[0] == $record->class_id && $section[1] == $record->section_id) {
                    $existsInClass = true;
                    break;
                }
            }

            if (!$existsInClass) {
                $record->delete();
            }
        }
    }

    public function delete($id)
    {
        $record = $this->model->find($id);
        if ($record) {
            $user = $this->user->find($record->user_id);
            if ($user) {
                $user->delete();
            }
            return $record->delete();
        }
        return false;
    }

    function getTeacherByRole($filters = [])
    {
        return $this
            ->model
            ->query()
            ->select(
                'teachers.id',
                // 'teachers.first_name',
                // 'teachers.last_name',
                'subjects.name as subject_name',
                DB::raw("CONCAT(teachers.first_name,' ',teachers.last_name) as full_name")
            )
            ->join('class_assign_teachers as cat', 'cat.teacher_id', '=', 'teachers.id')
            ->leftJoin('subjects', 'subjects.id', '=', 'teachers.subject_id')
            // 🔹 school filter
            ->when($filters['school_id'] ?? null, function ($q, $schoolId) {
                $q->where('teachers.school_id', $schoolId);
            })
            // 🔹 session filter
            ->when($filters['session_id'] ?? null, function ($q, $sessionId) {
                $q->where('teachers.sessionid', $sessionId);
            })
            // 🔹 subject filter (optional)
            ->when($filters['subject_id'] ?? null, function ($q, $subjectId) {
                if (!is_array($subjectId)) {
                    $subjectId = [$subjectId];
                }
                $q->whereIn('teachers.subject_id', $subjectId);
            })
            // 🔹 class filter
            ->when($filters['class_id'] ?? null, function ($q, $classId) {
                $q->where('cat.class_id', $classId);
            })
            // 🔹 section filter
            ->when($filters['section_id'] ?? null, function ($q, $sectionId) {
                $q->where('cat.section_id', $sectionId);
            })
            // 🔹 status
            ->when(true, function ($q) {
                $q->where('cat.status', 1);
            })
            // ->groupBy('teachers.id')
            ->get();
    }

    function getTeacherByClass($teacher_id)
    {
        $query = ClassAssignTeacher::query();
        $query->select('class_assign_teachers.*');
        $query->addSelect('section_assign_schools.name as section_name');
        $query->addSelect(DB::raw('COALESCE(NULLIF(classes.name, ""), NULLIF(classes.ordinal_name, ""), NULLIF(classes.roman_name, ""), NULLIF(classes.cardinal_name, "")) as class_name'));

        $query->leftJoin('classes', 'classes.id', '=', 'class_assign_teachers.class_id');
        $query->leftJoin('section_assign_schools', 'section_assign_schools.id', '=', 'class_assign_teachers.section_id');
        $query->where('class_assign_teachers.teacher_id', $teacher_id);

        $classes = $query->get();
        return TeacherClassResource::collection($classes);
    }

    function getTeacherBySubject($teacher_id)
    {
        $q = $this
            ->model
            ->query()
            ->select(
                'subjects.id',
                'subjects.name as subject_name',
            )
            ->join('subjects', 'subjects.id', '=', 'teachers.subject_id');
        $q->where('teachers.id', $teacher_id);
        $subjects = $q->get();
        return TeacherSubjectResource::collection($subjects);;
    }

    function schoolRoleData()
    {
        return Role::where('parent_id', 2)->get();
    }
}
