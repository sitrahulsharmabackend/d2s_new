<?php
namespace App\Repositories\School;

use App\Models\{Section, SectionAssignSchool, ClassAssignSchool};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;

class SectionRepository
{
    protected $model;
    protected $sectionAssignSchool;
    protected $classAssignSchool;

    public function __construct(SectionAssignSchool $model, SectionAssignSchool $sectionAssignSchool, ClassAssignSchool $classAssignSchool)
    {
        $this->model = $model;
        $this->sectionAssignSchool = $sectionAssignSchool;
        $this->classAssignSchool = $classAssignSchool;
    }

    public function dataTable($request)
    {
        $start = $request->start;  // The offset from DataTable
        $length = $request->length;  // The number of records to return

        $query = $this->model->query();

        if ($request->has('search') && $request->search['value'] != '') {
            $query->where('name', 'like', '%' . $request->search['value'] . '%');
        }

        if ($request->has('order') && count($request->order)) {
            $columnIndex = $request->order[0]['column'];
            $columnName = $request->columns[$columnIndex]['data'];
            $columnSortOrder = $request->order[0]['dir'];
            $query->orderBy($columnName, $columnSortOrder);
        }

        $schools = $query->skip($start)->take($length);

        return $schools;
    }

    public function getTopSchools()
    {
        return $this->model->orderBy('name', 'desc')->take(5)->get();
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
                $record->status = 1;  // inactive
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
                    if (!$db->save()) {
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

    public function assign($request)
    {
        try {
            $assignClass = $request->input('assign_class', []);
            $school_id = request('school_id');
            $default = ['A', 'B', 'C', 'D', 'E'];
            $sectionsData = $request->sections;
            $query = SectionAssignSchool::where('school_id', $school_id);
            $query->whereNotIn('class_id', $assignClass);
            if ($query->exists()) {
                $query->delete();
            }
            foreach ($sectionsData as $class_id => $sectionNames) {
                if (in_array($class_id, $assignClass)) {
                    $existingSections = SectionAssignSchool::withTrashed()
                        ->where('school_id', $school_id)
                        ->where('class_id', $class_id)
                        ->get();

                    $existingCount = $existingSections->count();
                    $requestCount = count($sectionNames);

                    if ($existingCount === 0) {
                        foreach ($sectionNames as $i => $section_id) {
                            $name = trim($section_id) ? $section_id : $default[$i];
                            SectionAssignSchool::create([
                                'school_id' => $school_id,
                                'name' => $name,
                                'class_id' => $class_id,
                                'created_by' => Auth::user()->id,
                                'updated_by' => Auth::user()->id,
                                'status' => 1
                            ]);
                        }
                    } else {
                        $updatedCount = 0;
                        foreach ($sectionNames as $i => $section_id) {
                            $name = trim($section_id) ? $section_id : $default[$i];

                            if ($updatedCount < $existingCount) {
                                $existingSection = $existingSections->skip($updatedCount)->first();

                                if ($existingSection) {
                                    if ($existingSection->trashed()) {
                                        $existingSection->restore();
                                    }

                                    $existingSection->update([
                                        'name' => $name,
                                        'updated_by' => Auth::user()->id,
                                        'status' => 1
                                    ]);
                                    $updatedCount++;
                                }
                            } else {
                                SectionAssignSchool::create([
                                    'school_id' => $school_id,
                                    'name' => $name,
                                    'class_id' => $class_id,
                                    'created_by' => Auth::user()->id,
                                    'updated_by' => Auth::user()->id,
                                    'status' => 1
                                ]);
                            }
                        }
                        if ($existingCount > $requestCount) {
                            $sectionsToDelete = $existingSections->skip($requestCount);
                            foreach ($sectionsToDelete as $section) {
                                $section->delete();
                            }
                        }
                    }
                }
            }

            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function assign1($request)
    {
        try {
            $assignClass = $request->input('assign_class', []);
            $school_id = request('school_id');

            $query = SectionAssignSchool::where('school_id', $school_id);
            $query->whereNotIn('class_id', $assignClass);
            if ($query->exists()) {
                $query->delete();
            }
            $default = ['A', 'B', 'C', 'D', 'E'];
            $sectionsData = $request->sections;

            foreach ($sectionsData as $class_id => $sectionNames) {
                if (in_array($class_id, $assignClass)) {
                    foreach ($sectionNames as $i => $section_id) {
                        $name = trim($section_id) ? $section_id : $default[$i];
                        SectionAssignSchool::updateOrCreate(
                            ['school_id' => $school_id, 'name' => $name, 'class_id' => $class_id],
                            ['created_by' => Auth::user()->id, 'updated_by' => Auth::user()->id, 'status' => 1]
                        );
                    }
                }
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function findClassBy($id = null)
    {
        return $this->classAssignSchool->with('classes')->where(['school_id' => ($id ? $id : session('school_id'))])->get();
    }

    public function findSectionBy($id, $class_id = null)
    {
        $data = ['school_id' => $id];
        if ($class_id) {
            $data['class_id'] = $class_id;
        }
        return $this->sectionAssignSchool->where($data)->get();
    }

    public function getClassBySection($id = null)
    {
        $res = [];
        $school_id = $id ?? session('school_id');
        return $this
            ->classAssignSchool
            ->with(['classes', 'sectionAssignSchools'])
            ->where(['school_id' => $school_id])
            ->whereHas('classes', function ($query) {
                $query
                    ->whereNotNull('name')
                    ->orWhereNotNull('ordinal_name')
                    ->orWhereNotNull('roman_name')
                    ->orWhereNotNull('cardinal_name');
            })
            ->get()
            ->sortBy(function ($item) {
                $class = $item->classes;
                return $class->name ?? $class->ordinal_name ?? $class->roman_name ?? $class->cardinal_name;
            });
    }

    public function assignDataTable($request)
    {
        $query = $this->sectionAssignSchool->query();

        $query->join('classes', 'section_assign_schools.class_id', '=', 'classes.id');
        $query->leftJoin('student_envelopes', function ($join) {
            $join
                ->on('student_envelopes.class_id', '=', 'section_assign_schools.class_id')
                ->on('student_envelopes.school_id', '=', 'section_assign_schools.school_id')
                ->on('student_envelopes.section_id', '=', 'section_assign_schools.id');
        });
        $query->leftJoin('students', function ($join) {
            $join
                ->on('student_envelopes.student_id', '=', 'students.id');
        });
        $query->when(session('school_id'), function ($q, $schoolId) {
            $q->where('section_assign_schools.school_id', $schoolId);
        });

        $classNameCase = "
    CASE
        WHEN classes.name IS NOT NULL AND classes.name != '' THEN classes.name
        WHEN classes.ordinal_name IS NOT NULL AND classes.ordinal_name != '' THEN classes.ordinal_name
        WHEN classes.roman_name IS NOT NULL AND classes.roman_name != '' THEN classes.roman_name
        WHEN classes.cardinal_name IS NOT NULL AND classes.cardinal_name != '' THEN classes.cardinal_name
        ELSE ''
    END
";

        $query->select(
            'section_assign_schools.id',
            'section_assign_schools.class_id',
            'section_assign_schools.name',
            'section_assign_schools.school_id',
            'section_assign_schools.created_at',
            'section_assign_schools.status',
            'classes.name as class',
            'classes.ordinal_name',
            'classes.roman_name',
            'classes.cardinal_name',
            DB::raw("$classNameCase AS class_name"),
            DB::raw('COUNT(student_envelopes.id) as total'),
            DB::raw("COUNT(CASE WHEN student_envelopes.status = '1' AND student_envelopes.deleted_at IS NULL THEN 1 END) as active_student"),
            DB::raw("COUNT(CASE WHEN student_envelopes.status = '2' AND student_envelopes.deleted_at IS NULL THEN 1 END) as deactive_student"),
            DB::raw("COUNT(CASE WHEN student_envelopes.deleted_at IS NOT NULL THEN 1 END) as deleted_student"),
            DB::raw("COUNT(CASE WHEN students.gender = 'MALE' THEN 1 END) as male_student"),
            DB::raw("COUNT(CASE WHEN students.gender = 'FEMALE' THEN 1 END) as female_student")
        );

        $query->groupBy([
            'section_assign_schools.id',
            'section_assign_schools.class_id',
            'section_assign_schools.name',
            'section_assign_schools.school_id',
            'section_assign_schools.created_at',
            'section_assign_schools.status',
            'classes.name',
            'classes.ordinal_name',
            'classes.roman_name',
            'classes.cardinal_name'
        ]);
        return $query;
    }

    public function assignAllcount()
    {
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query = $this->sectionAssignSchool->where('school_id', $school_id)->count();
        } else {
            $query = $this->sectionAssignSchool->count();
        }
        return $query;
    }
}
