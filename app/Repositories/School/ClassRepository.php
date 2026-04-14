<?php
namespace App\Repositories\School;

use App\Models\{Classes, ClassAssignSchool};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use DB;

class ClassRepository
{
    protected $model;
    protected $classAssignSchool;

    public function __construct(ClassAssignSchool $model, ClassAssignSchool $classAssignSchool)
    {
        $this->model = $model;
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

    public function findWhere($where)
    {
        return $this->model->where($where);
    }

    public function findSchoolBy($id = null)
    {
        return $this->classAssignSchool->where(['school_id' => ($id ? $id : session('school_id'))])->get();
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
            $names = $request->input('name', []);
            $cardinalNames = $request->input('cardinal_name', []);
            $romanNames = $request->input('roman_name', []);
            $ordinalNames = $request->input('ordinal_name', []);

            $maxLength = max(count($names), count($cardinalNames), count($romanNames), count($ordinalNames));

            $names = array_pad($names, $maxLength, '');
            $cardinalNames = array_pad($cardinalNames, $maxLength, '');
            $romanNames = array_pad($romanNames, $maxLength, '');
            $ordinalNames = array_pad($ordinalNames, $maxLength, '');

            $dataToInsert = [];

            for ($i = 0; $i < $maxLength; $i++) {
                $rowNames = $names[$i];
                $rowCardinalNames = $cardinalNames[$i];
                $rowRomanNames = $romanNames[$i];
                $rowOrdinalNames = $ordinalNames[$i];

                if (empty(trim($rowNames)) && empty(trim($rowCardinalNames)) && empty(trim($rowRomanNames)) && empty(trim($rowOrdinalNames))) {
                    continue;
                }

                $dataToInsert[] = [
                    'name' => $rowNames,
                    'cardinal_name' => $rowCardinalNames,
                    'roman_name' => $rowRomanNames,
                    'ordinal_name' => $rowOrdinalNames,
                    'created_by' => Auth::user()->id,
                ];
            }

            if (empty($dataToInsert)) {
                DB::rollBack();
                return ['status' => false, 'message' => 'No valid data to insert'];
            }

            (new $this->model)::insert($dataToInsert);

            DB::commit();
            return ['status' => true, 'message' => 'Class saved successfully'];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => false, 'message' => 'An error occurred: ' . $e->getMessage()];
        }
    }

    public function update($id, $request)
    {
        $record = $this->model->find($id);
        if ($record) {
            $record->name = $request->name;
            $record->cardinal_name = $request->cardinal_name;
            $record->roman_name = $request->roman_name;
            $record->ordinal_name = $request->ordinal_name;
            $record->updated_by = authUserId();
            if ($record->save()) {
                return ['status' => true, 'message' => 'Class saved successfully'];
            }
        }
        return ['status' => false, 'message' => 'Something Went wrong.'];
    }

    public function delete($id)
    {
        $record = $this->model->find($id);
        if ($record) {
            return $record->delete();
        }
        return false;
    }

    public function classBySchool($request)
    {
        $res = [];
        if (request()->has('id')) {
            $res['classAssignSchool'] = $this->findSchoolBy(request('id'));
            $res['class'] = $this->allActive();
        }

        return $res;
    }

    public function assign($request)
    {
        try {
            $id = $request->school;
            $assignClass = $request->input('assign', []);
            $patternClass = $request->input('pattern', []);

            $query = $this
                ->classAssignSchool
                ->where('school_id', $id);

            if (!empty($assignClass)) {
                $query->whereNotIn('class_id', $assignClass);
            }

            if ($query->exists()) {
                $query->delete();
            }
            foreach ($assignClass as $key => $class_id) {
                $pattern = @$patternClass[$key] ? @$patternClass[$key] : null;
                $existingSection = ClassAssignSchool::withTrashed()
                    ->where('school_id', $id)
                    ->where('class_id', $class_id)
                    ->first();
                if ($existingSection) {
                    if ($existingSection->trashed()) {
                        $existingSection->restore();
                    }
                }
                ClassAssignSchool::updateOrCreate(
                    ['school_id' => $id, 'class_id' => $class_id],
                    ['created_by' => Auth::user()->id, 'updated_by' => Auth::user()->id, 'status' => 1, 'pattern' => $pattern]
                );
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function assignDataTable($request)
    {
        $schoolId = session('school_id') ?? 0;
        $withTrashed = true;
        return $this
            ->classAssignSchool
            ->with([
                'classes', 'studentEnvelopes'
            ])
            ->withCount([
                'studentEnvelopes as total' => fn($q) =>
                    $q->when($withTrashed, fn($qq) => $qq->withTrashed()),
                'studentEnvelopes as male_student' => fn($q) =>
                    $q
                        ->when($withTrashed, fn($qq) => $qq->withTrashed())
                        ->whereHas('student', fn($s) =>
                            $s->where('gender', 'MALE')->when($withTrashed, fn ($ss) => $ss->withTrashed())),
                'studentEnvelopes as female_student' => fn($q) =>
                    $q
                        ->when($withTrashed, fn($qq) => $qq->withTrashed())
                        ->whereHas('student', fn($s) =>
                            $s->where('gender', 'FEMALE')->when($withTrashed, fn ($ss) => $ss->withTrashed())),
                'studentEnvelopes as active_student' => fn($q) =>
                    $q
                        ->where('status', 1)
                        ->whereNull('deleted_at')->when($withTrashed, fn($qq) => $qq->withTrashed()),
                'studentEnvelopes as deactive_student' => fn($q) =>
                    $q
                        ->where('status', 2)
                        ->whereNull('deleted_at')->when($withTrashed, fn($qq) => $qq->withTrashed()),
                'studentEnvelopes as deleted_student' => fn($q) =>
                    $q->whereNotNull('deleted_at')->when($withTrashed, fn($qq) => $qq->withTrashed()),
            ])
            ->when(session('school_id'), fn($q, $schoolId) =>
                $q->where('school_id', $schoolId));
    }

    public function assignAllcount()
    {
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query = $this->classAssignSchool->where('school_id', $school_id)->count();
        } else {
            $query = $this->classAssignSchool->count();
        }
        return $query;
    }
}
