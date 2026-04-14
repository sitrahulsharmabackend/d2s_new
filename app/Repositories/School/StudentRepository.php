<?php
namespace App\Repositories\School;

use App\Models\{Student, School, Bus, BusRoute, Hostel, StudentDocument, StudentEnvelope};
use App\Services\CommonService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use DB;

class StudentRepository
{
    protected $model;
    protected $CommonService;

    public function __construct(Student $model, CommonService $CommonService)
    {
        $this->model = $model;
        $this->CommonService = $CommonService;
    }

    public function addChild($request)
    {
        if(($request->envelope_details->student->token_no ?? null) == $request->user_name)
        {
            return false;
        }

        $db = $this->model->where(['token_no'=>$request->user_name,'status'=>1,'school_id'=>$request->request_school_id])->first();
        if($db)
        {
            // if (!Hash::check($request->password, $db->password)) {
            //     return false;
            // }
            $db->child_id = $request->request_student_id;
            $db->firebase_token = $request->envelope_details?->student?->firebase_token;
            $db->save();
            return true;
        }
        return false;
    }

    public function getChild($request)
    {
        return $this->model->where(['child_id'=>$request->request_student_id])->get();
    }

    public function removeChild($request)
    {
        $db = $this->model->where(['id'=>$request->id,'status'=>1,'child_id'=> $request->request_student_id])->first();
        if($db)
        {
            $db->child_id = null;
            $db->firebase_token = null;
            $db->save();
            return true;
        }
        return false;
    }

    public function dataTable($request)
    {
        $query = $this->model->query()->with([
            'assignClasses:id,class_id',
            'assignClasses.classes:id,name',
            'section:id,name',
            'section.section:id,name',
            'enroll.section'
        ]);

        $school_id = session('school_id') ?? 0;
        Log::debug('school_id' . $school_id);

        $classId = $request->input('class_filter');
        $sectionId = $request->input('section_filter');

        // $classId = $sectionId = null;
        // // Break the class_filter into class_id and section_id
        // if ($classFilter) {
        //     list($classId, $sectionId) = explode('_', $classFilter);
        // }

        //role wise show data
        $allowed = getAllowedClasses('school', 'student');

        $query->when(!$allowed['is_all'] && !empty($allowed['class_ids']), function ($q) use ($allowed) {
            $q->whereIn('class_id', $allowed['class_ids'])
              ->whereIn('section_id', $allowed['section_ids']);
        });

        $query->when(isset($classId), function ($query) use ($classId) {
            return $query->where('class_id', $classId);
        });

        $query->when(isset($sectionId), function ($query) use ($sectionId) {
            return $query->where('section_id', $sectionId);
        });

        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }

        return $query;
    }

    public function all()
    {
        return $this->model->orderBy('name', 'asc')->get();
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

    public function allActive()
    {
        $query = $this->model->query()->where(['status' => 1]);
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }
        return $query->orderBy('name', 'asc')->get();
    }

    public function allActiveCount()
    {
        $query = $this->model->query()->where(['status' => 1]);
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }
        return $query->orderBy('name', 'asc')->count();
    }

    public function allInActiveCount()
    {
        $query = $this->model->query()->where('status', '<>', 1);
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }
        return $query->orderBy('name', 'asc')->count();
    }

    public function allDeletedCount()
    {
        $query = $this->model->onlyTrashed();
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $query->where('school_id', $school_id);
        }
        return $query->orderBy('name', 'asc')->count();
    }

    public function allActiveStudent($school_id = null)
    {
        // $query = $this->model->query()->where(['status' => 1]);
        if(!$school_id){
            $school_id = session('school_id') ?? 0;
        }
        $query = StudentEnvelope::leftJoin('students','students.id','student_envelopes.student_id')->select(['student_envelopes.id','student_envelopes.section_id','student_envelopes.session_id','student_envelopes.class_id','student_envelopes.roll_no','students.name','students.father_name'])->where('students.registration_type', 'Admission');
        $query->where(['student_envelopes.status' => 1]);
        if ($school_id > 0) {
            $query->where('student_envelopes.school_id', $school_id);
        }
        return $query->orderBy('students.name', 'asc')->get();
    }

    public function findWhere()
    {
        return $this->model->where(['status' => 1])->orderBy('name', 'asc')->get();
    }

    public function find($id)
    {
        return $this->model->with('studentDocument')->find($id);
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

                StudentEnvelope::updateOrCreate(
                    [
                        'student_id' => $record->id,
                        'session_id' => currentYear()->id
                    ],[
                        'status' => $record->status
                    ]
                );

                return $record;
            }
        }
        return false;
    }

    private function requestMerge($request) {}

    public function create($request)
    {
        DB::beginTransaction();
        try {
            $db = new $this->model;
            $db->name = $request->name;
            $db->registration_type = $request->registration_type;
            $db->father_name = $request->father_name;
            $db->mother_name = $request->mother_name;
            $db->dob = $request->dob;
            $db->gender = $request->gender;
            $db->contact_no = $request->contact_no;
            $db->alternate_contact_no = $request->alternate_contact_no;
            $db->address = $request->address;
            $db->social_category = $request->social_category;
            $db->religion = $request->religion;
            $db->description = $request->description;
            $db->rural_urban = $request->rural_urban;
            $class = explode('_', $request->class);
            $db->class_id = $class[0];
            $db->section_id = $class[1];
            $db->school_id = session('school_id') ?? 0;
            // $db->enquiry_no = $this->generateEnquiryNo();

            if ($request->registration_type == 'Admission') {
                $db->rte_non_rte = $request->rte_non_rte;
                $db->sr_no_auto_start = $request->sr_no;
                $db->doa = $request->doa;
                $db->aadhar_no = $request->aadhar_no;

                $db->admission_year = $request->admission_year;
                $db->admission_year_new = $request->admission_year;
                $db->blood_group = $request->blood_group;
                $db->pan_no = $request->pan_no;
                $db->roll_no = $request->roll_no;
                $db->email = $request->email;

                $db->appar_id = $request->appar_id;

                $db->allot_type = $request->allot_type;
                if ($request->allot_type == 'BUS') {
                    $db->bus_id = $request->bus_id ?? NULL;
                    $db->bus_route_id = $request->bus_route_id ?? NULL;
                } else if ($request->allot_type == 'HOSTALAR') {
                    $db->hostel_id = $request->hostel_id ?? NULL;
                } else {
                    $db->bus_id = NULL;
                    $db->bus_route_id = NULL;
                    $db->hostel_id = NULL;
                }

                $files = [
                    'photo' => 'uploads/student/photo',
                ];

                foreach ($files as $field => $path) {
                    if ($request->hasFile($field)) {
                        $db->{$field} = uploadFile($request->file($field), $path);
                    }
                }
            } else {
                $db->enquiry_reg_fees = $request->enquiry_reg_fees ?? null;
                $db->enquiry_no = $request->enquiry_no;
            }

            $db->created_by = Auth::user()->id;
            // $db->sr_no_auto_start = $this->generateSrNo();
            if ($db->save()) {
                $db->generateUsername()->save();
                $db->generatePassword()->save();
                if ($request->registration_type == 'Admission') {
                    $this->documentUpload($request, $db);
                }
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
        $record = $this->model->find($id);
        if ($record) {
            $record->name = $request->name;
            $record->registration_type = $request->registration_type;
            $record->father_name = $request->father_name;
            $record->mother_name = $request->mother_name;
            $record->dob = $request->dob;
            $record->email = $request->email;
            $record->gender = $request->gender;
            $record->contact_no = $request->contact_no;
            $record->alternate_contact_no = $request->alternate_contact_no;
            $record->address = $request->address;
            $record->description = $request->description;
            $record->rural_urban = $request->rural_urban;
            $record->social_category = $request->social_category;
            $record->religion = $request->religion;
            $class = explode('_', $request->class);
            $record->class_id = $class[0];
            $record->section_id = $class[1];
            $record->updated_by = authUserId();
            if ($request->registration_type == 'Admission') {
                $record->rte_non_rte = $request->rte_non_rte;
                $record->doa = $request->doa;
                $record->aadhar_no = $request->aadhar_no;
                $record->admission_year = $request->admission_year;
                $record->admission_year_new = $request->admission_year;
                $record->blood_group = $request->blood_group;
                $record->pan_no = $request->pan_no;
                $record->roll_no = $request->roll_no;
                $record->appar_id = $request->appar_id;

                $record->allot_type = $request->allot_type;
                if ($request->allot_type == 'BUS') {
                    $record->bus_id = $request->bus_id ?? NULL;
                    $record->bus_route_id = $request->bus_route_id ?? NULL;
                } else if ($request->allot_type == 'HOSTALAR') {
                    $record->hostel_id = $request->hostel_id ?? NULL;
                } else {
                    $record->bus_id = NULL;
                    $record->bus_route_id = NULL;
                    $record->hostel_id = NULL;
                }

                $files = [
                    'photo' => 'uploads/student/photo'
                ];

                foreach ($files as $field => $path) {
                    if ($request->hasFile($field)) {
                        $record->{$field} = uploadCompressedImage($request->file($field), $path, 100, $record->{$field});
                    }
                }
                $record->sr_no_auto_start = $request->sr_no ?? $record->sr_no_auto_start;
            } else {
                $record->enquiry_reg_fees = $request->enquiry_reg_fees ?? null;

                $record->enquiry_no = $request->enquiry_no ?? $record->enquiry_no;
            }
            if ($record->save()) {
                $record->generateUsername()->save();
                $record->generatePassword()->save();
                if ($request->registration_type == 'Admission') {
                    $this->documentUpload($request, $record);
                }


                StudentEnvelope::updateOrCreate(
                    [
                        'student_id' => $record->id,
                        'session_id' => currentYear()->id
                    ],[
                        'roll_no' => $record->roll_no
                    ]
                );

                return true;
            }
            return $record;
        }
        return null;
    }

    public function updateProfile($id, $request)
    {
        $record = $this->model->find($id);
        if ($record) {
            $record->contact_no = $request->contact_no;

            $files = [
                'photo' => 'uploads/student/photo'
            ];

            foreach ($files as $field => $path) {
                if ($request->hasFile($field)) {
                    $record->{$field} = uploadFile($request->file($field), $path, $record->{$field});
                }
            }
            return $record->save();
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

    public function documentUpload__old($request, $student)
    {
        try {
            $school_id = session('school_id') ?? NULL;
            if ($request->hasFile('document')) {
                $documentTypes = $request->input('document_type');
                $documents = $request->file('document');
                foreach ($documents as $index => $document) {
                    if ($document && $documentTypes[$index]) {
                        $db = StudentDocument::where('type', $documentTypes[$index])->where('school_id', $school_id)->where('student_id', $student->id);
                        if ($db->exists()) {
                            $db->delete();
                        }
                        $filePath = uploadFile($document, 'uploads/student/documents');
                        if ($filePath) {
                            $db = new StudentDocument;
                            $db->student_id = $student->id;
                            $db->school_id = $school_id;
                            $db->created_by = auth()->user()->id;
                            $db->type = $documentTypes[$index];
                            $db->file = $filePath;
                            $db->save();
                        }
                        // }else{
                        //     $filePath = uploadFile($document, 'uploads/student/documents',$db->id);
                        //     if ($filePath) {
                        //         $db->updated_by = auth()->user()->id;
                        //         $db->type = $documentTypes[$index];
                        //         $db->file = $filePath;
                        //         $db->save();
                        //     }

                        // }
                    }
                }
            }
        } catch (Exception $e) {
        }
    }

    public function documentUpload($request, $student)
    {
        try {
            $school_id = session('school_id') ?? NULL;
            if ($request->hasFile('document')) {
                // $documentTypes = $request->input('document_type');
                $documents = $request->file('document');
                foreach ($documents as $index => $document) {
                    if ($document) {
                        $db = StudentDocument::where('school_id', $school_id)->where('student_id', $student->id);
                        if ($db->exists()) {
                            $db->delete();
                        }
                        $filePath = uploadFile($document, 'uploads/student/documents');
                        if ($filePath) {
                            $db = new StudentDocument;
                            $db->student_id = $student->id;
                            $db->school_id = $school_id;
                            $db->created_by = auth()->user()->id;
                            $db->type = 'aadhar';//$documentTypes[$index];
                            $db->file = $filePath;
                            $db->save();
                        }
                        // }else{
                        //     $filePath = uploadFile($document, 'uploads/student/documents',$db->id);
                        //     if ($filePath) {
                        //         $db->updated_by = auth()->user()->id;
                        //         $db->type = $documentTypes[$index];
                        //         $db->file = $filePath;
                        //         $db->save();
                        //     }

                        // }
                    }
                }
            }
        } catch (Exception $e) {
        }
    }

    public function generateSrNo_old()
    {
        $school_id = session('school_id') ?? 0;
        $school = School::where('id', $school_id)->first();

        if (!$school) {
            return '001';
        }

        $lastStudent = $this
            ->model
            ->where('school_id', $school_id)
            ->orderBy('id', 'desc')
            ->first();
        if (!$lastStudent || !$lastStudent->sr_no_auto_start) {
            $prefix = $school->sr_no_auto_start ?? '001';
            $number = 1;
        } else {
            $srNo = $lastStudent->sr_no_auto_start;
            preg_match('/^(.*?)-?(\d+)$/', $srNo, $matches);

            if (count($matches) >= 3) {
                $prefix = $matches[1];
                $number = intval($matches[2]) + 1;
            } else {
                $prefix = $srNo;
                $number = 1;
            }
        }

        // Ensure proper formatting
        if ($prefix === '001' && empty($school->sr_no_auto_start)) {
            return sprintf('%03d', $number);
        }

        // If prefix doesn't end with '-', add it
        if (!empty($prefix) && substr($prefix, -1) !== '-') {
            $prefix .= '-';
        }

        return sprintf('%s%03d', $prefix, $number);
    }

    public function generateSrNo__()
    {
        $school_id = session('school_id') ?? 0;
        $school = School::where('id', $school_id)->first();

        if (!$school) {
            return '001';
        }

        $lastStudent = $this
            ->model
            ->where('school_id', $school_id)
            ->orderBy('id', 'desc')
            ->first();

        if (!$lastStudent) {
            return sprintf('%03d', $school->sr_no_auto_start ?? 1);
        }

        $srNo = $lastStudent->sr_no_auto_start;
        preg_match('/^(.*?)(\d+)$/', $srNo, $matches);

        if (count($matches) >= 3) {
            $prefix = $matches[1];
            $number = intval($matches[2]) + 1;
        } else {
            $prefix = $srNo;
            $number = 1;
        }

        return sprintf('%s%03d', $prefix, $number);
    }

    public function filters($request)
    {
        $type = request('id');
        $flag = request('flag');
        $result = [];
        if (empty($type)) {
            return ['status' => true, 'data' => $result, 'flag' => $type];
        }
        $school_id = session('school_id') ?? 0;
        $where = ['status' => 1, 'school_id' => $school_id];
        if ($type === 'HOSTALAR') {
            $result = Hostel::select('id', 'name')->where($where)->get();
        } else if ($type === 'BUS') {
            $result = Bus::select('id', 'name', 'bus_number')->where($where)->get();
        } else if ($flag == 2) {
            $result = BusRoute::select('id', 'routename', 'routedetail', 'routefare')->where($where)->get();
        }
        return ['status' => true, 'data' => $result, 'flag' => $type];
    }

    function generateEnquiryNo__()
    {
        $school_id = session('school_id') ?? 0;
        $school = School::where('id', $school_id)->first();

        if (!$school) {
            return '001';
        }

        $lastStudent = $this
            ->model
            ->where('school_id', $school_id)
            ->orderBy('id', 'desc')
            ->first();

        if (!$lastStudent) {
            return sprintf('%03d', 01);
        }

        $srNo = $lastStudent->enquiry_no;
        preg_match('/^(.*?)(\d+)$/', $srNo, $matches);

        if (count($matches) >= 3) {
            $prefix = $matches[1];
            $number = intval($matches[2]) + 1;
        } else {
            $prefix = $srNo;
            $number = 1;
        }

        return sprintf('%s%03d', $prefix, $number);
    }

    function generateEnquiryNo()
    {
        $school_id = session('school_id') ?? 0;
        $school = School::where('id', $school_id)->first();

        if (!$school) {
            return '001';
        }

        $lastStudent = $this
            ->model
            ->where('school_id', $school_id)
            ->orderBy('id', 'desc')
            ->first();

        // --- First enquiry number ---
        if (!$lastStudent) {
            $newNo = sprintf('%03d', 1);
        } else {
            $srNo = $lastStudent->enquiry_no;

            preg_match('/^(.*?)(\d+)$/', $srNo, $matches);

            if (count($matches) >= 3) {
                $prefix = $matches[1];
                $number = intval($matches[2]) + 1;
                $digits = strlen($matches[2]);
            } else {
                $prefix = $srNo;
                $number = 1;
                $digits = 3;
            }

            $newNo = sprintf('%s%0' . $digits . 'd', $prefix, $number);
        }

        // UNIQUE CHECK LOOP (important)
        while (
            $this
                ->model
                ->where('school_id', $school_id)
                ->where('enquiry_no', $newNo)
                ->exists()
        ) {
            // Agar duplicate mil gaya → number increment
            preg_match('/^(.*?)(\d+)$/', $newNo, $m);

            $prefix = $m[1];
            $num = intval($m[2]) + 1;
            $digits = strlen($m[2]);

            $newNo = sprintf('%s%0' . $digits . 'd', $prefix, $num);
        }

        return $newNo;
    }

    function getStudentQuery($school_id = '', $session_id = '', $where = [])
    {
        if (empty($school_id)) {
            $school_id = session('school_id');
        }
        if (empty($session_id)) {
            $session_id = session('session_id');
        }
        $q = StudentEnvelope::join('students', 'student_envelopes.student_id', 'students.id')
            ->select(
                'student_envelopes.id',
                'student_envelopes.student_id',
                'students.name',
                'students.father_name',
                'students.mother_name',
                'students.sr_no_auto_start',
                'student_envelopes.class_id',
                'student_envelopes.school_id',
                'student_envelopes.section_id',
                'student_envelopes.session_id as admission_year',
                'students.firebase_token',
                DB::raw("'STUDENT' as recipent_type")
            )
            ->where('students.status', 1)
            ->where('student_envelopes.school_id', $school_id)
            ->where('student_envelopes.session_id', $session_id)
            ->where('students.registration_type', 'Admission');

        if (!empty($where)) {
            $q->where($where);
        }

        return $q;
    }

    public function generateSrNo()
    {
        $school_id = session('school_id') ?? 0;
        $school = School::find($school_id);

        if (!$school) {
            return '001';
        }

        $lastStudent = $this
            ->model
            ->where('school_id', $school_id)
            ->orderBy('sr_no_auto_start', 'desc')
            ->first();

        if (!$lastStudent) {
            $newSr = sprintf('%03d', $school->sr_no_auto_start ?? 1);
        } else {
            $srNo = $lastStudent->sr_no_auto_start;

            if (preg_match('/^(.*?)(\d+)$/', $srNo, $matches)) {
                $prefix = $matches[1];
                $number = intval($matches[2]) + 1;
                $digits = strlen($matches[2]);
            } else {
                $prefix = $srNo;
                $number = 1;
                $digits = 3;
            }

            $newSr = $prefix . str_pad($number, $digits, '0', STR_PAD_LEFT);
        }

        // 🔁 UNIQUE CHECK LOOP
        while (
            $this
                ->model
                ->where('school_id', $school_id)
                ->where('sr_no_auto_start', $newSr)
                ->exists()
        ) {
            // duplicate mil gaya → number +1
            preg_match('/^(.*?)(\d+)$/', $newSr, $m);

            $prefix = $m[1];
            $num = intval($m[2]) + 1;
            $digits = strlen($m[2]);

            $newSr = $prefix . str_pad($num, $digits, '0', STR_PAD_LEFT);
        }

        return $newSr;
    }

    public function generateTokenNo($schoolId)
    {
        $school_id = $schoolId ?? session('school_id');
        $school = School::find($school_id);

        if (!$school) {
            return null;
        }

        $schoolCode = $school->code ?? '001';

        do {

            // 4 random number
            $random = rand(1000, 9999);

            // Final token
            $tokenNo = $schoolCode . 'S' . $random;

        } while (
            $this->model
                ->where('school_id', $school_id)
                ->where('token_no', $tokenNo)
                ->exists()
        );

        return $tokenNo;
    }

    //teacher api
    public function findStudent($filters = [])
    {
        $query = Student::with([
        'enroll.classes.classes'
        ])->where('school_id', $filters['school_id']);

        // Search by name / roll_no / mobile
        if (!empty($filters['query'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['query'] . '%')
                  ->orWhere('roll_no', 'like', '%' . $filters['query'] . '%')
                  ->orWhere('contact_no', 'like', '%' . $filters['query'] . '%');
            });
        }

        // Filter by class
        if (!empty($filters['class_id'])) {
            $query->whereHas('enroll', function ($q) use ($filters) {
                $q->where('class_id', $filters['class_id']);
            });
        }

        // Filter by section
        if (!empty($filters['section_id'])) {
            $query->whereHas('enroll', function ($q) use ($filters) {
                $q->where('section_id', $filters['section_id']);
            });
        }

        return $query->latest()->get()->map(function ($student) {
                $data = $student->toArray(); // pura student data

                $data['id'] = $student->enroll->id ?? null;

                return $data;
            });
    }

    public function studentDetail($filters = [])
    {
        $query = StudentEnvelope::with([
            'student',
            'classes.classes',
            'section',
        ])
        ->where(['school_id'=> $filters['school_id'] , 'id' => $filters['student_id']]);

        return $query->latest()->first();
    }
}
