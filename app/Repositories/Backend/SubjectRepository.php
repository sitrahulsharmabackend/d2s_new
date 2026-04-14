<?php

namespace App\Repositories\Backend;

use App\Models\Subject;
use App\Models\SubjectAssignClass;
use App\Models\SubjectAssignSchool;
use App\Models\SubjectTeacher;
use DB;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class SubjectRepository
{
    protected $model;

    protected $SubjectAssignSchool;

    public function __construct(Subject $model, SubjectAssignSchool $subjectAssignSchool)
    {
        $this->model = $model;
        $this->subjectAssignSchool = $subjectAssignSchool;
    }

    public function teacherAssign($request)
    {
        $schoolId = getSchoolId();
        $classId = $request->class_id;
        $section = $request->section;
        $assignments = $request->assignments;

        $savedData = [];
         DB::beginTransaction();
        try {
            foreach ($assignments as $item) {
                if($item['teacher_id'])
                {
                    $record = SubjectTeacher::updateOrCreate(
                        [
                            'school_id' => $schoolId,
                            'class_id' => $classId,
                            'section' => $section,
                            'subject_id' => $item['subject_id'],
                        ],
                        [
                            'teacher_id' => $item['teacher_id'],
                        ]
                    );
                }
            }
            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();

            return false;
        }

        return false;
    }

    public function dataTable($request)
    {
        $db = $this->model->query()->select(['id', 'name', 'created_at', 'status']);

        return DataTables::of($db)
            ->addIndexColumn()
            ->addColumn('status', function ($row) {
                $cls = $row->status == 1 ? 'success' : 'danger';
                $status = $row->status == 1 ? 'Active' : 'Inactive';

                return '<a href="javascript:void(0);" id="status-update"
                            data-id="'.$row->id.'"
                            data-action="'.route('subject.status').'">
                            <span class="badge badge-'.$cls.'">'.$status.'</span>
                        </a>';
            })
            ->addColumn('actions', function ($row) {
                return '
                    <button class="btn btn-sm btn-primary edit" data-id="'.$row->id.'">Edit</button>
                    <button class="btn btn-sm btn-danger delete" data-id="'.$row->id.'">Delete</button>

                ';
            })
            ->rawColumns(['actions', 'status'])
            ->make(true);
    }

    public function all()
    {
        return $this->model->orderBy('name', 'asc')->get();
    }

    public function allcount()
    {
        return $this->model->count();
    }

    public function allActive()
    {
        return $this->model->where(['status' => 1])->orderBy('name', 'asc')->get();
    }

    public function findWhere()
    {
        return $this->model->where(['status' => 1])->orderBy('name', 'asc')->get();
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
                $record->status = 1; // inactive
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
        DB::beginTransaction();
        try {

            if (is_array($request->name)) {
                foreach ($request->name as $name) {
                    $db = new $this->model;
                    $db->name = $name;
                    $db->created_by = Auth::user()->id;
                    if (! $db->save()) {
                        DB::rollBack();

                        return false;
                    }
                }
                DB::commit();

                return true;
            } else {
                $db = new $this->model;
                $db->name = $request->name;
                $db->created_by = Auth::user()->id;
                if ($db->save()) {
                    DB::commit();

                    return true;
                }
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
        $record = $this->model->find($id);
        if ($record) {
            $record->name = $request->name;
            $record->updated_by = authUserId();
            if ($record->save()) {
                return true;
            }

            return $record;
        }

        return null;
    }

    public function delete($id)
    {
        $record = $this->model->find($id);
        if ($record) {
            return $record->delete();
        }

        return false;
    }

    public function findSchoolBy($id = null)
    {
        return $this->subjectAssignSchool->where(['school_id' => ($id ? $id : session('school_id'))])->get();
    }

    public function findBy()
    {
        return $this->model->where(['status'=>1])->orderBy('name','asc')->get();
    }

    public function subjectBySchool($request)
    {
        $res = '';
        if (request()->has('id')) {
            $data = $this->findSchoolBy(request('id'));
            $subject = $this->allActive();
            $subjectIds = $data->pluck('subject_id')->toArray();
            $options = $subject->map(function ($item) use ($subjectIds) {
                $selected = in_array($item->id, $subjectIds) ? 'selected' : '';

                return "<option value='{$item->id}' {$selected}>{$item->name}</option>";
            })->toArray();
            $res = implode('', $options);
        }

        return $res;
    }

    public function assign($request)
    {
        try {
            $id = $request->school;
            $assignSubjects = $request->input('assign', []);

            $query = $this->subjectAssignSchool
                ->where('school_id', $id);

            if (! empty($assignSubjects)) {
                $query->whereNotIn('subject_id', $assignSubjects);
            }

            if ($query->exists()) {
                $query->delete();
            }

            $this->subjectAssignSchool->delete();
            foreach ($assignSubjects as $subject_id) {
                SubjectAssignSchool::updateOrCreate(
                    ['school_id' => $id, 'subject_id' => $subject_id],
                    ['created_by' => Auth::user()->id, 'updated_by' => Auth::user()->id, 'status' => 1]
                );
            }

            return ['status' => true, 'message' => 'Subject assigned successfully'];

        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Something Went wrong.'];
        }
    }

    public function getSubjectToClass($school_id, $class_id = null, $section_id = null)
    {
        $query = SubjectAssignClass::join('subjects', 'subjects.id', '=', 'subject_assign_classes.subject_id')->where('subject_assign_classes.school_id', $school_id);
        $query->select('subject_assign_classes.class_id', 'subject_assign_classes.subject_id', 'subject_assign_classes.section_id', 'subject_assign_classes.type','subject_assign_classes.exam_type', 'subjects.name as subject_name');
        if ($class_id) {
            $query->where(['subject_assign_classes.class_id' => $class_id]);
            // $query->where(['class_id' => $class_id, 'section_id' => $section_id]);
        }

        // if(request('teacher_subject_id')){
            // $query->whereIn('subject_assign_classes.subject_id' , request('teacher_subject_id'));
            // $query->where(['subject_assign_classes.subject_id' => request('teacher_subject_id')]);

        // }

        $data = $query->get();

        if($section_id)
        {
            $data->transform(function ($item) use ($section_id) {
                $item->section_id = $item->section_id ?? $section_id;
                return $item;
            });
        }

        return $data;
    }

    public function setSubjectToClass($request,$schoolId)
    {
        DB::beginTransaction();
        try {
            $subjectId = $request->subject_id;
            $type = $request->type;
            $examType = $request->exam_type;

            foreach ($request->class_id as $classId) {
                SubjectAssignClass::updateOrCreate(
                    [
                        'school_id' => $schoolId,
                        'subject_id' => $subjectId,
                        'class_id' => $classId,
                    ],
                    [
                        'type' => $type,
                        'exam_type' => $examType,
                    ]
                );
            }

            $db = SubjectAssignSchool::where(['school_id' => $schoolId,'subject_id'=>$subjectId])->first();
            if(!$db)
            {
                $db = new SubjectAssignSchool;
            }
            $db->school_id = $schoolId;
            $db->subject_id = $subjectId;
            $db->created_by = auth()->user()->id;
            $db->updated_by = auth()->user()->id;
            $db->save();
            

            DB::commit();

            return ['status' => true, 'message' => 'Successfully Assigned.'];

        } catch (Exception $e) {
            DB::rollBack();

            return ['status' => false, 'message' => 'Something Went wrong.'];
        }
    }

    public function setSubjectToClassOld($request, $school_id)
    {
        DB::beginTransaction();
        $subjectType = $request->input('subject_type');
        $assignClass = $request->input('assign_class');
        try {
            foreach ($subjectType as $subject_id => $subjects) {
                $query = SubjectAssignClass::where('school_id', $school_id)->where('subject_id', $subject_id);
                if ($query->exists()) {
                    $query->delete();
                }

                foreach ($assignClass[$subject_id] as $key => $classSections) {
                    foreach (explode(',', $classSections) as $classSection) {

                        [$classId, $sectionId] = explode('_', $classSection);
                        $sectionId = (int) $sectionId;
                        $assignClassRecord = SubjectAssignClass::Create(
                            [
                                'subject_id' => $subject_id,
                                'class_id' => $classId,
                                'section_id' => $sectionId,
                                'school_id' => $school_id,
                                'type' => $subjectType[$subject_id][$key],
                                'created_by' => authUserId(),
                            ]
                        );
                    }
                }
            }

            DB::commit();

            return ['status' => true, 'message' => 'Successfully Assigned.'];

        } catch (Exception $e) {
            DB::rollBack();

            return ['status' => false, 'message' => 'Something Went wrong.'];
        }

    }
}
