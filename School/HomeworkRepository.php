<?php
namespace App\Repositories\School;

use App\Http\Resources\HomeworkResource;
use App\Models\{Homework};
use App\Repositories\Backend\SubjectRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;

class HomeworkRepository
{
    protected $model;
    protected $SubjectRepository;

    public function __construct(Homework $model, SubjectRepository $SubjectRepository)
    {
        $this->model = $model;
        $this->SubjectRepository = $SubjectRepository;
    }

    public function setHomeworkToClass($request, $is_api = false)
    {
        DB::beginTransaction();
        $data = $request->all();
        if ($is_api) {
            $school_id = $request->request_school_id;
            $class_id = $request->class_id;
            $section_id = $request->section_id;
            $Date = $request->date;
        } else {
            $school_id = session('school_id');
            $classSection = $data['Class'];
            $Date = $data['Date'];
            list($class_id, $section_id) = explode('_', $classSection);
        }
        try {
            $query = $this->model->where('school_id', $school_id)->whereDate('homework_date', $Date)->where('class_id', $class_id)->where('section_id', $section_id);
            if ($query->exists()) {
                $query->delete();
            }
            if ($is_api) {
                $rowData = $data['description'];
            } else {
                $rowData = $data['description'][$class_id][$section_id] ?? [];
            }

                $rowData = $data['description'];

            foreach ($rowData as $subject_id => $value) {
                (new $this->model)::create([
                    'school_id' => $school_id,
                    'class_id' => $class_id,
                    'section_id' => $section_id,
                    'subject_id' => $subject_id,
                    'description' => $value,
                    'homework_date' => $Date,
                    'created_by' => authUserId(),
                ]);
            }

            DB::commit();
            if($is_api){
                return true;
            }
            return ['status' => true, 'message' => 'Homework assigned successfully'];
        } catch (Exception $e) {
            DB::rollBack();
if($is_api){
                return false;
            }
            return ['status' => false, 'message' => 'Something Went wrong.'];
        }
    }

    public function getHomeworkByClass($data = [], $date = '')
    {
        $school_id = $data['school_id'];
        $class_id = $data['class_id'];
        $section_id = $data['section_id'];
        $getSubjects = $this
            ->SubjectRepository
            ->getSubjectToClass($school_id, $class_id, $section_id)
            ->pluck('subject_id')
            ->toArray();

        $query = $this
            ->model
            ->select('id', 'homework_date', 'description', 'subject_id')
            ->whereIn('subject_id', $getSubjects)
            ->where('school_id', $school_id)
            ->whereDate('homework_date', $date)
            ->where('class_id', $class_id)
            ->where('section_id', $section_id)
            ->with('subject')
            ->get();

        return HomeworkResource::collection($query);
    }
}
