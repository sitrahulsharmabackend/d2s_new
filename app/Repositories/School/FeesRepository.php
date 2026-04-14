<?php
namespace App\Repositories\School;

use App\Http\Resources\school\FeesDiscountView;
use App\Models\{FeesType, FeesTypeAssignSchool, Installment, StudentEnvelope, InstallmentAssignSchool, SetFeesTypeClass, SetFeesAmountClass, SetFeesInstallmentClass, Student, SetFeesAmountStudent, SetFeesInstallmentStudent, ClassAssignSchool};
use App\Repositories\Backend\{InstallmentRepository};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use DB;

class FeesRepository
{
    protected $model;
    protected $InstallmentRepository;

    public function __construct(SetFeesTypeClass $model, InstallmentRepository $InstallmentRepository)
    {
        $this->model = $model;
        $this->InstallmentRepository = $InstallmentRepository;
    }

    function getFeesType($is = null, $id = null)
    {
        $school_id = session('school_id') ?? 0;
        $query = FeesTypeAssignSchool::query();
        if ($is == 1) {
            // $query
            //     ->leftJoin('set_fees_type_classes', 'set_fees_type_classes.fees_type_assign_school_id', '=', 'fees_type_assign_schools.fees_type_id')
            //     ->whereNull('set_fees_type_classes.id');
        }

        if ($id) {
            $query->where('fees_type_assign_schools.fees_type_id', $id);
        }

        $query->where('fees_type_assign_schools.school_id', $school_id);

        return $query->get();
    }

    function getFeesTypeToClass($id = null,$type = null)
    {
        try {
            $school_id = session('school_id') ?? 0;
            // $section_id = 1;
            $query = $this->model->where('school_id', $school_id);
            if ($id) {
                $query->where(
                    'fees_type_assign_school_id',
                    $id,
                );
                if($type)
                {
                    $query->where('type_of_fees_type',$type);
                }
            }
            // $query = $this->model->where('school_id', $school_id)->where('section_id',$section_id);
            return $query->get();
        } catch (Exception $e) {
            return [];
        }
    }

    function setFeesTypeToClass__old($request, $id = null)
    {
        DB::beginTransaction();
        try {
            $school_id = session('school_id') ?? 0;
            $assignClass = $request->input('assign_class', []);
            $type_of_fees_type = $request->input('is_installment') == 1 ? 1 : $request->input('type_of_fees_type');
            $fees_type = $request->input('fees_type', []);

            if ($id) {
                $fees_type = [$id];
            }

            if (!empty($fees_type)) {
                foreach ($fees_type as $fees) {
                    $query = SetFeesTypeClass::query()
                        ->where('school_id', $school_id)
                        ->where('fees_type_assign_school_id', $fees);

                    if ($query->exists()) {
                        $query->delete();
                    }

                    if (in_array('all', array_map('strtolower', $assignClass))) {
                        $assignClass = getSchoolByClassSection($school_id);

                        foreach ($assignClass as $value) {
                            SetFeesTypeClass::create([
                                'school_id' => $school_id,
                                'class_id' => $value['class_id'],
                                'fees_type_assign_school_id' => $fees,
                                'section_id' => $value['section_id'] ?? 0,
                                'created_by' => Auth::user()->id,
                                'status' => 1,
                                'type_of_fees_type' => $type_of_fees_type
                            ]);
                        }
                    } else {
                        foreach ($assignClass as $val) {
                            [$class_id, $section_id] = explode('_', $val);
                            SetFeesTypeClass::create([
                                'school_id' => $school_id,
                                'class_id' => $class_id,
                                'fees_type_assign_school_id' => $fees,
                                'section_id' => $section_id,
                                'created_by' => Auth::user()->id,
                                'status' => 1,
                                'type_of_fees_type' => $type_of_fees_type
                            ]);
                        }
                    }
                }
            }

            DB::commit();
            return ['status' => true, 'message' => 'Set assigned successfully', 'fees_type' => $query->get()];
        } catch (Exception $e) {
            DB::rollBack();
            return ['status' => false, 'message' => 'Something Went wrong.'];
        }
    }

    public function setFeesTypeToClass($request, $id = null)
    {
        DB::beginTransaction();

        try {
            $school_id = session('school_id') ?? 0;

            $assignClass = $request->input('assign_class', []);
            $fees_types  = $request->input('fees_type', []);

            // Installment logic
            $type_of_fees_type = $request->input('is_installment') == 1
                ? 1
                : $request->input('type_of_fees_type');

            if ($id) {
                return $this->updateFeesTypeToClass($request,$id);
            }

            if (empty($fees_types) || empty($assignClass)) {
                return [
                    'status' => false,
                    'message' => 'Fees Type and Class required'
                ];
            }

            // ✅ Handle ALL case
            if (in_array('all', array_map('strtolower', $assignClass))) {
                $assignClass = getSchoolByClassSection($school_id);

                $formattedClasses = [];
                foreach ($assignClass as $value) {
                    $formattedClasses[] = [
                        'class_id' => $value['class_id'],
                        'section_id' => $value['section_id'] ?? 0
                    ];
                }
            } else {
                $formattedClasses = [];
                foreach ($assignClass as $val) {
                    [$class_id, $section_id] = explode('_', $val);
                    $formattedClasses[] = [
                        'class_id' => $class_id,
                        'section_id' => $section_id
                    ];
                }
            }

            $errors = [];

            foreach ($fees_types as $fees) {

                foreach ($formattedClasses as $cls) {

                    // Duplicate Check
                    $exists = SetFeesTypeClass::where('school_id', $school_id)
                        ->where('fees_type_assign_school_id', $fees)
                        ->where('class_id', $cls['class_id'])
                        ->where('section_id', $cls['section_id'])
                        ->exists();

                    if ($exists) {
                        $errors[] = "FeesType already assigned to Class";
                    }
                }
            }

            // If any duplicate found → stop
            if (!empty($errors)) {
                DB::rollBack();
                return [
                    'status' => false,
                    'message' => $errors[0]
                ];
            }

            // Insert Data
            foreach ($fees_types as $fees) {

                foreach ($formattedClasses as $cls) {

                    SetFeesTypeClass::create([
                        'school_id' => $school_id,
                        'class_id' => $cls['class_id'],
                        'fees_type_assign_school_id' => $fees,
                        'section_id' => $cls['section_id'],
                        'created_by' => Auth::user()->id,
                        'status' => 1,
                        'type_of_fees_type' => $type_of_fees_type
                    ]);
                }
            }

            DB::commit();

            return [
                'status' => true,
                'message' => 'Set assigned successfully'
            ];

        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'status' => false,
                'message' => $e->getMessage() // debug ke liye
            ];
        }
    }


    public function updateFeesTypeToClass($request, $id)
    {
        
        DB::beginTransaction();
        try {
            $school_id = session('school_id') ?? 0;
            $assignClass = $request->input('assign_class', []);
            $type_of_fees_type = $request->input('is_installment') == 1 ? 1 : $request->input('type_of_fees_type');
            $fees_type = $request->input('fees_type', []);

            if ($id) {
                $fees_type = [$id];
            }

            if (!empty($fees_type)) {
                foreach ($fees_type as $fees) {
                    $query = SetFeesTypeClass::query()
                        ->where('school_id', $school_id)
                        ->where('fees_type_assign_school_id', $fees);

                    if ($query->exists()) {
                        $query->delete();
                    }

                    if (in_array('all', array_map('strtolower', $assignClass))) {
                        $assignClass = getSchoolByClassSection($school_id);

                        foreach ($assignClass as $value) {
                            SetFeesTypeClass::create([
                                'school_id' => $school_id,
                                'class_id' => $value['class_id'],
                                'fees_type_assign_school_id' => $fees,
                                'section_id' => $value['section_id'] ?? 0,
                                'created_by' => Auth::user()->id,
                                'status' => 1,
                                'type_of_fees_type' => $type_of_fees_type
                            ]);
                        }
                    } else {
                        foreach ($assignClass as $val) {
                            [$class_id, $section_id] = explode('_', $val);
                            SetFeesTypeClass::create([
                                'school_id' => $school_id,
                                'class_id' => $class_id,
                                'fees_type_assign_school_id' => $fees,
                                'section_id' => $section_id,
                                'created_by' => Auth::user()->id,
                                'status' => 1,
                                'type_of_fees_type' => $type_of_fees_type
                            ]);
                        }
                    }
                }
            }

            DB::commit();
            return ['status' => true, 'message' => 'Set assigned successfully', 'fees_type' => $query->get()];
        } catch (Exception $e) {
            DB::rollBack();
            return ['status' => false, 'message' => 'Something Went wrong.'];
        }
    
    }
    
    function setFeesAmountToClass_old($request, $id)
    {
        DB::beginTransaction();

        try {
            $class_id = $id;
            $school_id = session('school_id') ?? 0;
            $session_id = session('session_id') ?? $request->input('session_id', 0);
            $section_id = $request->input('section_id', 0);
            $data = $request->input('fees');
            $fees = $request->input('fees');
            $fees_row = @$fees[$class_id][$section_id] ?? [];
            $installment = $request->input('installment');

            foreach ($fees_row as $fees_id => $val) {
                $db = SetFeesAmountClass::updateOrCreate(
                    [
                        'school_id' => $school_id,
                        'class_id' => $class_id,
                        'session_id' => $session_id,
                        'section_id' => $section_id,
                        'fees_id' => $fees_id,
                    ],
                    [
                        'amount' => floatval($val),
                        'created_by' => Auth::user()->id,
                        'updated_by' => Auth::user()->id,
                        'status' => 1,
                    ]
                );

                $installment_row = @$installment[$class_id][$section_id][$fees_id] ?? [];

                foreach ($installment_row as $installment_id => $installment_value) {
                    SetFeesInstallmentClass::updateOrCreate(
                        [
                            'set_fees_amount_classes_id' => $db->id,
                            'installment_id' => $installment_id,
                                    'school_id' => $school_id,
                        ],
                        [
                            'amount' => floatval($installment_value),
                            'created_by' => Auth::user()->id,
                            'updated_by' => Auth::user()->id,
                            'status' => 1,
                        ]
                    );
                }
            }
            DB::commit();
            return ['status' => true, 'message' => 'Set assigned successfully'];
        } catch (Exception $e) {
            DB::rollBack();
            return ['status' => false, 'message' => 'Something Went wrong.'];
        }
    }

    function setFeesAmountToClassss_ols($request)
    {
        DB::beginTransaction();

        try {
            $school_id = session('school_id') ?? 0;
            $session_id = session('session_id') ?? $request->input('session_id', 0);
            $data = $request->input('fees', []);
            $installment = $request->input('installment');
            foreach ($data as $class_id => $section_row) {
                if (empty($section_row)) {
                    $section_row = [];
                }
                foreach ($section_row as $section_id => $fees_row) {
                    if (empty($fees_row)) {
                        $fees_row = [];
                    }
                    foreach ($fees_row as $fees_id => $val) {
                        $db = SetFeesAmountClass::updateOrCreate(
                            [
                                'school_id' => $school_id,
                                'class_id' => $class_id,
                                'session_id' => $session_id,
                                'section_id' => $section_id,
                                'fees_id' => $fees_id,
                            ],
                            [
                                'amount' => floatval($val),
                                'created_by' => Auth::user()->id,
                                'updated_by' => Auth::user()->id,
                                'status' => 1,
                            ]
                        );

                        $installment_row = @$installment[$class_id][$section_id][$fees_id] ?? [];

                        foreach ($installment_row as $installment_id => $installment_value) {
                            SetFeesInstallmentClass::updateOrCreate(
                                [
                                    'set_fees_amount_classes_id' => $db->id,
                                    'installment_id' => $installment_id,
                                    'school_id' => $school_id,
                                ],
                                [
                                    'amount' => floatval($installment_value),
                                    'created_by' => Auth::user()->id,
                                    'updated_by' => Auth::user()->id,
                                    'status' => 1,
                                ]
                            );
                        }
                    }
                }
            }
            DB::commit();
            return ['status' => true, 'message' => 'Set assigned successfully'];
        } catch (Exception $e) {
            DB::rollBack();
            return ['status' => false, 'message' => 'Something Went wrong.'];
        }
    }

    function setFeesAmountToClass($request)
    {
        DB::beginTransaction();

        try {
            $school_id = session('school_id') ?? 0;
            $session_id = session('session_id') ?? $request->input('session_id', 0);
            $feesData = $request->input('fees', []);
            $installmentData = $request->input('installment', []);

            foreach ($feesData as $class_id => $section_row) {
                foreach ($section_row as $section_id => $fees_row) {
                    foreach ($fees_row as $fees_id => $fees_value) {
                        $totalInstallment = $installmentData[$class_id][$section_id][$fees_id] ?? [];

                        $totalInstallmentSum = !empty($totalInstallment) ? array_sum($totalInstallment) : 0;

                        if ($fees_value < $totalInstallmentSum) {
                            return [
                                'status' => false,
                                'message' => "Total installments for Fees ID $fees_id must be equal or less than $fees_value."
                            ];
                        }
                    }
                }
            }

            foreach ($feesData as $class_id => $section_row) {
                foreach ($section_row as $section_id => $fees_row) {
                    foreach ($fees_row as $fees_id => $fees_value) {
                        // Update or create fee record
                        $fee = SetFeesAmountClass::updateOrCreate(
                            [
                                'school_id' => $school_id,
                                'class_id' => $class_id,
                                'session_id' => $session_id,
                                'section_id' => $section_id,
                                'fees_id' => $fees_id,
                            ],
                            [
                                'amount' => floatval($fees_value),
                                'created_by' => Auth::user()->id,
                                'updated_by' => Auth::user()->id,
                                'status' => 1,
                            ]
                        );

                        // Save Installment Data
                        $installments = $installmentData[$class_id][$section_id][$fees_id] ?? [];
                        $this->saveInstallments($fee->id, $installments);
                    }
                }
            }

            // Commit Transaction
            DB::commit();
            return ['status' => true, 'message' => 'Set assigned successfully'];
        } catch (Exception $e) {
            // Rollback Transaction if an error occurs
            DB::rollBack();
            return ['status' => false, 'message' => 'Something Went wrong.'];
        }
    }

    private function saveInstallments($feeClassId, $installments)
    {
        foreach ($installments as $installment_id => $installment_value) {
            SetFeesInstallmentClass::updateOrCreate(
                [
                    'set_fees_amount_classes_id' => $feeClassId,
                    'installment_id' => $installment_id,
                    'school_id' => session('school_id') ?? 0,
                ],
                [
                    'amount' => floatval($installment_value),
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id,
                    'status' => 1,
                ]
            );
        }
    }

    function sessionByClass($request)
    {
        $school_id = session('school_id') ?? 0;
        $data = $this
            ->model
            ->select('class_id', 'section_id')
            ->distinct()
            ->with(['classAssignSection', 'classAssignSchool.classes'])
            ->where('school_id', $school_id)
            ->get();

        return ['status' => true, 'message' => '', 'data' => $data];
    }

    function getFeesTypeByClass($class_id = null, $section_id = null, $is = null)
    {
        try {
            $school_id = request('request_school_id') ?? session('school_id') ?? 0;
            $query = $this->model->with(['feestype'])->where('school_id', $school_id)->whereHas('feestype');
            // if($is){
            //     $query->where('type_of_fees_type','!=',$is);
            // }
            if ($class_id) {
                $query
                    ->where(function ($q) use ($class_id, $section_id) {
                        $q
                            ->where('class_id', $class_id)
                            ->where('section_id', $section_id);
                    });
                    // ->orWhere(function ($q) {
                    //     $q
                    //         ->where('class_id', 0)
                    //         ->where('section_id', 0);
                    // });
            }
            // $query->orderBy('type_of_fees_type', 'asc');
            return $query->get();
        } catch (Exception $e) {
            return [];
        }
    }

    function getFeesTypeBySchool()
    {
        try {
            $school_id =  request('request_school_id') ??  session('school_id') ?? 0;
            $query = FeesTypeAssignSchool::with('feestype')->where('school_id', $school_id);
            return $query->get()->map(function ($item) {
                return [
                    'fees_type_id' => $item->fees_type_id,
                    'fees_type_name' => $item->feestype->name ?? null,
                ];
            });
        } catch (Exception $e) {
            return [];
        }
    }

    function getFeesAmountClass($school_id, $session_id, $class_id = null, $section_id = null, $fees_id = null)
    {
        $query = SetFeesAmountClass::with(['setFeesInstallmentClass'])->where(['school_id' => $school_id]);
        if ($class_id) {
            $query->where(['section_id' => $section_id, 'class_id' => $class_id]);
        }
        if ($session_id) {
            $query->where(['session_id' => $session_id]);
        }

        if ($fees_id) {
            $query->where(['fees_id' => $fees_id]);
        }
        return $query->get();
    }

    function getFeesAmountStudent($school_id, $session_id, $section_id = null, $class_id = null, $student_id = null)
    {
        $query = SetFeesAmountStudent::with(['setFeesInstallmentStudent']);
        $query->select('set_fees_amount_students.*', 'student_envelopes.class_id', 'student_envelopes.section_id', 'student_envelopes.school_id', 'student_envelopes.session_id');
        $query->join('student_envelopes', 'student_envelopes.id', '=', 'set_fees_amount_students.student_id');
        $query->where(['student_envelopes.school_id' => $school_id]);
        if ($class_id) {
            $query->where(['student_envelopes.section_id' => $section_id, 'student_envelopes.class_id' => $class_id]);
        }
        if ($student_id) {
            $query->where(['student_envelopes.student_id' => $student_id]);
        }
        if ($session_id) {
            $query->where(['student_envelopes.session_id' => $session_id]);
        }
        return $query->get();
    }

    function getFeesAmountStudentBy($student_id, $fees_id = null)
    {
        $query = SetFeesAmountStudent::with(['setFeesInstallmentStudent']);
        $query->where(['student_id' => $student_id]);
        if ($fees_id) {
            $query->where(['fees_id' => $fees_id]);
            return $query->first();
        }

        return $query->get();
    }

    function classSectionBy($request, $flag = false)
    {
        $school_id = session('school_id') ?? 0;
        $session_id = session('session_id') ?? $request->input('session', 0);
        $section_id = $request->input('section_id', 0);
        $class_id = $request->input('class_id', 0);

        $fees_type = $this->getFeesTypeByClass($class_id, $section_id);
        $fees_type_transformed = $fees_type->map(function ($item) {
            return [
                'id' => $item->id,
                'fees_type_assign_school_id' => $item->fees_type_assign_school_id,
                'school_id' => $item->school_id,
                'class_id' => $item->class_id,
                'section_id' => $item->section_id,
                'type_of_fees_type' => $item->type_of_fees_type,
                'name' => @$item->feestype->name ?? '',
            ];
        });
        $fees_type_array = $fees_type_transformed->toArray();

        $data = [];
        $data['installment_data'] = $this->InstallmentRepository->findSchoolBy()->map(function ($item) {
            return [
                'id' => $item->id,
                'installment_id' => $item->installment_id,
                'name' => $item->installment->name,
            ];
        })->toArray();
        $data['section_id'] = $section_id;
        $data['class_id'] = $class_id;
        $data['setData'] = $this->getFeesAmountClass($school_id, $session_id, $class_id, $section_id);
        if ($flag) {
            $data['user'] = $request->id;
            $data['flag'] = '5';
            $data['setDataUser'] = $this->getFeesAmountStudent($school_id, $session_id, $section_id, $class_id, $request->id);

            return ['fees_type' => $fees_type_array, 'data' => $data];
        }
        return ['status' => true, 'message' => 'Set assigned successfully', 'fees_type' => $fees_type_array, 'data' => $data];
    }

    function sessionByClassFees($request)
    {
        $school_id = session('school_id') ?? 0;
        $session_id = session('session_id') ?? $request->input('session_id', 0);
        // $action = $request->input('action', false);
        $data = [];

        $fees_type = $this->getFeesTypeByClass();
        $fees_type_transformed = $fees_type->map(function ($item) {
            return [
                'id' => $item->id,
                'fees_type_assign_school_id' => $item->fees_type_assign_school_id,
                'school_id' => $item->school_id,
                'class_id' => $item->class_id,
                'section_id' => $item->section_id,
                'type_of_fees_type' => $item->type_of_fees_type,
                'name' => @$item->feestype->name ?? '',
            ];
        });
        $fees_type_array = $fees_type_transformed->toArray();

        $data['installment_data'] = $this->installmentData();
        $data['setData'] = $this->getFeesAmountClass($school_id, $session_id);
        $data['fees_type'] = $fees_type_array;

        $data['Classes'] = getSchoolByClassSection($school_id);

        return ['status' => true, 'message' => 'Set assigned successfully', 'data' => $data];
    }

    function installmentData()
    {
        return $this->InstallmentRepository->findSchoolBy()->sortBy(function ($item) {
            return $item->installment->created_at;
        })->map(function ($item) {
            return [
                'id' => $item->id,
                'installment_id' => $item->installment_id,
                'name' => $item->installment->name,
            ];
        })->values()
    ->toArray();
    }

    function sessionByClassFeesAjax_back($request)
    {
        $school_id = session('school_id') ?? 0;
        $session_id = session('session_id') ?? $request->input('session_id', 0);
        $setData = $this->getFeesAmountClass($school_id, $session_id);

        $installment_data = $this->installmentData();

        $db = getSchoolByClassSection($school_id);
        $dt = DataTables::of($db)
            ->addIndexColumn()
            ->addColumn('class_name', function ($row) {
                return $row['class_section_name'];
            })
            ->addColumn('installment_no', function ($row) use ($installment_data) {
                return count($installment_data);
            })
            ->addColumn('fees_type', function ($row) {
                $fees_type = $this->getFeesTypeByClass($row['class_id'], $row['section_id']);
                $html = '';
                foreach ($fees_type->pluck('feestype.name')->filter() as $name) {
                    $html .= '<div class="fees-type-item">' . $name . '</div>';
                }

                return $html;
            })
            ->addColumn('fees_type_amount', function ($row) use ($setData) {
                $fees_type = $this->getFeesTypeByClass($row['class_id'], $row['section_id']);
                $html = '';
                foreach ($fees_type as $column) {
                    $fees_amount = collect($setData)->where('fees_id', $column->fees_type_assign_school_id)->where('section_id', $row['section_id'])->where('class_id', $row['class_id'])->first()->amount ?? 0;
                    $html .= '<div class="fees-type-item">' . $fees_amount . '</div>';
                }
                return $html;
            })
            ->addColumn('actions', function ($row) {
                return '
                        <button class="btn btn-sm btn-primary open-common-modal" data-title="Assign Fees Type to Classes" data-ajax-url="' . route('fees.formTypeClassAjax') . '/' . $row['class_section_id'] . '" data-id="' . $row['class_section_id'] . '">Edit</button>
                        ';
                // <button class="btn btn-sm btn-danger delete" data-id="' . $row->fees_type_id . '">Delete</button>
            });

        $rawColumns = ['actions', 'fees_type', 'class_name', 'installment_no', 'fees_type_amount'];
        foreach ($installment_data as $installment) {
            $colName = 'installment_' . $installment['id'];  // unique column key
            $rawColumns[] = $colName;

            $dt->addColumn($colName, function ($row) use ($installment) {
                $fees_type = $this->getFeesTypeByClass($row['class_id'], $row['section_id']);
                $html = '';
                foreach ($fees_type->pluck('feestype.name')->filter() as $name) {
                    $fees_amount = 0;
                    $html .= '<div class="fees-type-item">' . $fees_amount . '</div>';
                }

                return $html;
            });
        }

        return $dt
            ->rawColumns($rawColumns)
            ->make(true);

        // // $action = $request->input('action', false);
        // $data = [];

        // $fees_type = $this->getFeesTypeByClass();
        // $fees_type_transformed = $fees_type->map(function ($item) {
        //     return [
        //         'id' => $item->id,
        //         'fees_type_assign_school_id' => $item->fees_type_assign_school_id,
        //         'school_id' => $item->school_id,
        //         'class_id' => $item->class_id,
        //         'section_id' => $item->section_id,
        //         'type_of_fees_type' => $item->type_of_fees_type,
        //         'name' => @$item->feestype->name ?? '',
        //     ];
        // });
        // $fees_type_array = $fees_type_transformed->toArray();

        // $data['installment_data'] = $this->InstallmentRepository->findSchoolBy()->map(function ($item) {
        //     return [
        //         'id' => $item->id,
        //         'installment_id' => $item->installment_id,
        //         'name' => $item->installment->name,
        //     ];
        // })->toArray();
        // $data['setData'] = $this->getFeesAmountClass($school_id, $session_id);
        // $data['fees_type'] = $fees_type_array;

        // $data['Classes'] = getSchoolByClassSection($school_id);

        // return ['status' => true, 'message' => 'Set assigned successfully', 'data' => $data];
    }

    function getAndSet($where = [], $is_get = true)
    {
        if ($is_get) {
            $query = SetFeesAmountClass::query();
        } else {
            $query = SetFeesAmountStudent::query();
        }

        if ($where) {
            $query->where($where);
        }

        return $query->get();
    }

    public function sessionByClassFeesAjax($request)
    {
        $school_id  = session('school_id') ?? 0;
        $session_id = session('session_id') ?? 0;

        $combined = $request->input('class_id', '0_0');
        [$class_id, $section_id] = explode('_', $combined);

        $installment_data = $this->installmentData();
        $setUserData = $this->getFeesAmountStudent($school_id, $session_id, $section_id, $class_id);

        $q = StudentEnvelope::join('students', 'student_envelopes.student_id', '=', 'students.id')
            ->select(
                'student_envelopes.id',
                'student_envelopes.student_id',
                'students.name',
                'students.father_name',
                'student_envelopes.class_id',
                'student_envelopes.section_id',
                'student_envelopes.school_id',
                'student_envelopes.session_id as admission_year'
            )
            ->where('student_envelopes.school_id', $school_id)
            ->where('student_envelopes.session_id', $session_id)
            ->where('students.registration_type', 'Admission');

        if ($class_id) {
            $q->where('student_envelopes.class_id', $class_id)
              ->where('student_envelopes.section_id', $section_id);
        }

        $db = $q->get();

        $dt = DataTables::of($db)
            ->addIndexColumn()

            ->addColumn('class_name', function ($row) {
                $class = getSchoolByClassSectionName(
                    $row->class_id,
                    $row->section_id,
                    $row->school_id
                );

                return $row->name . ' ' . $class;
            })

            ->addColumn('installment_no', function () use ($installment_data) {
                return count($installment_data);
            })

            // Fees Type Names
            // ->addColumn('fees_type', function ($row) {
            //     $fees_type = $this->getFeesTypeByClass($row->class_id, $row->section_id);

            //     $html = '';
            //     foreach ($fees_type->pluck('feestype.name')->filter() as $name) {
            //         $html .= $name ? '<div class="fees-type-item">' . $name . '</div>' : '<div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>';
            //     }

            //     return $html;
            // })

            // ->addColumn('fees_type_amount', function ($row) use ($setUserData) {

            //     $fees_type = $this->getFeesTypeByClass($row->class_id, $row->section_id);

            //     $html = '';

            //     foreach ($fees_type as $column) {

            //         $fees_amount = collect($setUserData)
            //             ->where('fees_id', $column->fees_type_assign_school_id)
            //             ->where('student_id', $row->id)
            //             ->first();

            //         $amount = $fees_amount->amount ?? '';

            //         $html .= $amount ? '<div class="fees-type-item">' . $amount . '</div>' : '<div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>';
            //     }

            //     return $html;
            // })

            ->addColumn('fees_structure', function ($row) use ($installment_data, $setUserData) {

                $fees_type = $this->getFeesTypeByClass($row->class_id, $row->section_id);

                if ($fees_type->isEmpty()) {
                    return '<div>No Fees</div>';
                }

                $html = '<div class="fees-table-wrapper">
                <table class="table table-bordered fees-table">
                    <thead>
                        <tr>
                            <th>Installment</th>';

                // ✅ Fees Type as Columns
                foreach ($fees_type as $fees) {
                    $html .= '<th>' . $fees->feestype->name . '</th>';
                }

                $html .= '</tr></thead><tbody>';

                // ✅ TOTAL ROW
                $html .= '<tr><td><b>Total</b></td>';

                foreach ($fees_type as $fees) {

                    $fees_amount = collect($setUserData)
                        ->where('fees_id', $fees->fees_type_assign_school_id)
                        ->where('student_id', $row->id)
                        ->first();

                    $amount = $fees_amount->amount ?? 0;

                    $html .= '<td > <strong>' . $amount . '</strong></td>';
                }

                $html .= '</tr>';

                // ✅ INSTALLMENT ROWS
                foreach ($installment_data as $installment) {

                    $html .= '<tr><td>' . $installment['name'] . '</td>';

                    foreach ($fees_type as $fees) {

                        $fees_amount = collect($setUserData)
                            ->where('fees_id', $fees->fees_type_assign_school_id)
                            ->where('student_id', $row->id)
                            ->first();

                        $fees_res = $fees_amount
                            ? $fees_amount->setFeesInstallmentStudent
                            : [];

                        $installment_amount = collect($fees_res)
                            ->where('installment_id', $installment['installment_id'])
                            ->first();

                        $amount = $installment_amount->amount ?? '';

                        $html .= '<td>' . ($amount !== '' ? $amount : '') . '</td>';
                    }

                    $html .= '</tr>';
                }

                $html .= '</tbody></table></div>';

                return $html;
            })

            ->addColumn('actions', function ($row) {

                $query = SetFeesAmountStudent::where('student_id', $row->id)->first();
                $lock = $query->locked ?? 'N';

                return '
                    <button class="btn btn-sm btn-primary open-fees-modal"
                        data-title="Assign Fees Type to Classes"
                        data-ajax-url="' . route('fees.formTypeAssignClassAjax') . '/' . $row->id . '">
                        Edit
                    </button>

                    <button class="btn btn-sm btn-danger lock_id"
                        data-ajax-url="' . route('fees.formTypeAssignClassLock', $row->id) . '">
                        ' . ($lock == 'N' ? 'Lock' : 'Locked') . '
                    </button>
                ';
            });

        $rawColumns = ['actions', 'class_name', 'fees_structure'];
        // $rawColumns = ['actions', 'fees_type', 'class_name', 'installment_no', 'fees_type_amount'];

        // Installment Dynamic Columns (ONLY Student Override)
        // foreach ($installment_data as $installment) {

        //     $colName = 'installment_' . $installment['id'];
        //     $rawColumns[] = $colName;

        //     $dt->addColumn($colName, function ($row) use ($installment, $setUserData) {

        //         $fees_type = $this->getFeesTypeByClass($row->class_id, $row->section_id);

        //         $html = '';

        //         foreach ($fees_type as $column) {

        //             $fees_amount = collect($setUserData)
        //                 ->where('fees_id', $column->fees_type_assign_school_id)
        //                 ->where('student_id', $row->id)
        //                 ->first();

        //             $fees_res = $fees_amount
        //                 ? $fees_amount->setFeesInstallmentStudent
        //                 : [];

        //             $installment_amount = collect($fees_res)
        //                 ->where('installment_id', $installment['installment_id'])
        //                 ->first();

        //             $amount = $installment_amount->amount ?? '';

        //             $html .= $amount ? '<div class="fees-type-item">' . $amount . '</div>' : '<div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</div>';
        //         }

        //         return $html;
        //     });
        // }

        return $dt->rawColumns($rawColumns)->make(true);
    }

    function sessionByClassFeesAjax__old_with_class($request)
    {
        $school_id = session('school_id') ?? 0;
        $session_id = session('session_id') ?? 0;
        $combined = $request->input('class_id', '0_0');
        [$class_id, $section_id] = explode('_', $combined);

        $setData = $this->getFeesAmountClass($school_id, $session_id, $class_id, $section_id);

        $installment_data = $this->installmentData();
        $setUserData = $this->getFeesAmountStudent($school_id, $session_id, $section_id, $class_id);

        $q = StudentEnvelope::join('students', 'student_envelopes.student_id', 'students.id')
            ->select('student_envelopes.id', 'student_envelopes.student_id', 'students.name', 'students.father_name', 'student_envelopes.class_id', 'student_envelopes.section_id', 'student_envelopes.school_id', 'student_envelopes.session_id as admission_year')
            ->where('student_envelopes.school_id', $school_id)
            ->where('student_envelopes.session_id', $session_id)
            ->where('students.registration_type', 'Admission');

        if ($class_id) {
            $q->where('student_envelopes.section_id', $section_id)->where('student_envelopes.class_id', $class_id);
        }
        $db = $q->get();
        $dt = DataTables::of($db)
            ->addIndexColumn()
            ->addColumn('class_name', function ($row) {
                $class = getSchoolByClassSectionName($row->class_id, $row->section_id, $row->school_id);
                // $class = $row->class->name ?? '';
                // if (isset($row->section->name)) {
                //     $class .= '(' . $row->section->name . ')';
                // }
                return $row->name . '  ' . $class;
            })
            ->addColumn('installment_no', function ($row) use ($installment_data) {
                return count($installment_data);
            })
            ->addColumn('fees_type', function ($row) {
                $fees_type = $this->getFeesTypeByClass($row->class_id, $row->section_id);
                $html = '';
                foreach ($fees_type->pluck('feestype.name')->filter() as $name) {
                    $html .= '<div class="fees-type-item">' . $name . '</div>';
                }

                return $html;
            })
            ->addColumn('fees_type_amount', function ($row) use ($setData, $setUserData) {
                $fees_type = $this->getFeesTypeByClass($row->class_id, $row->section_id);
                $html = '';
                foreach ($fees_type as $column) {
                    $class_data = collect($setData)->where('fees_id', $column->fees_type_assign_school_id)?->first();
                    $class_amount = $class_data ? $class_data->amount : 0;
                    $fees_amount = collect($setUserData)->where('fees_id', $column->fees_type_assign_school_id)->where('student_id', $row->id)?->first();
                    if ($fees_amount) {
                        $class_amount = $fees_amount->amount ?? 0;
                    }

                    $html .= '<div class="fees-type-item">' . $class_amount . '</div>';
                }
                return $html;
            })
            ->addColumn('actions', function ($row) {
                $query = SetFeesAmountStudent::where('student_id', $row->id)->first();
                $lock = 'N';
                if ($query) {
                    $lock = $query->locked ?? 'N';
                }
                return '
                        <button class="btn btn-sm btn-primary open-fees-modal" data-title="Assign Fees Type to Classes" data-ajax-url="' . route('fees.formTypeAssignClassAjax') . '/' . $row->id . '" data-id="">Edit</button>
                        <button class="btn btn-sm btn-danger lock_id" data-ajax-url="' . route('fees.formTypeAssignClassLock', $row->id) . '">' . ($lock == 'N' ? 'Lock' : 'Locked') . '</button>';
                // <button class="btn btn-sm btn-danger delete" data-id="' . $row->fees_type_id . '">Delete</button>
            });

        $rawColumns = ['actions', 'fees_type', 'class_name', 'installment_no', 'fees_type_amount'];
        foreach ($installment_data as $installment) {
            $colName = 'installment_' . $installment['id'];  // unique column key
            $rawColumns[] = $colName;

            $dt->addColumn($colName, function ($row) use ($installment, $setData, $setUserData) {
                $fees_type = $this->getFeesTypeByClass($row->class_id, $row->section_id);
                $html = '';
                foreach ($fees_type as $column) {
                    $class_data = collect($setData)->where('fees_id', $column->fees_type_assign_school_id)?->first();
                    $class_res = $class_data ? $class_data->setFeesInstallmentClass : [];
                    $class_amount = collect($class_res)->where('installment_id', $installment['installment_id'])?->first();
                    if ($class_amount) {
                        $class_amount = $class_amount->amount ?? 0;
                    } else {
                        $class_amount = 0;
                    }

                    $fees_amount = collect($setUserData)->where('fees_id', $column->fees_type_assign_school_id)->where('student_id', $row->id)?->first();
                    $fees_res = $fees_amount ? $fees_amount->setFeesInstallmentStudent : [];
                    $fees_amount = collect($fees_res)->where('installment_id', $installment['installment_id'])?->first();
                    if ($fees_amount) {
                        $class_amount = $fees_amount->amount ?? 0;
                    }

                    $html .= '<div class="fees-type-item">' . $class_amount . '</div>';
                }

                return $html;
            });
        }

        return $dt
            ->rawColumns($rawColumns)
            ->make(true);

        // // $action = $request->input('action', false);
        // $data = [];

        // $fees_type = $this->getFeesTypeByClass();
        // $fees_type_transformed = $fees_type->map(function ($item) {
        //     return [
        //         'id' => $item->id,
        //         'fees_type_assign_school_id' => $item->fees_type_assign_school_id,
        //         'school_id' => $item->school_id,
        //         'class_id' => $item->class_id,
        //         'section_id' => $item->section_id,
        //         'type_of_fees_type' => $item->type_of_fees_type,
        //         'name' => @$item->feestype->name ?? '',
        //     ];
        // });
        // $fees_type_array = $fees_type_transformed->toArray();

        // $data['installment_data'] = $this->InstallmentRepository->findSchoolBy()->map(function ($item) {
        //     return [
        //         'id' => $item->id,
        //         'installment_id' => $item->installment_id,
        //         'name' => $item->installment->name,
        //     ];
        // })->toArray();
        // $data['setData'] = $this->getFeesAmountClass($school_id, $session_id);
        // $data['fees_type'] = $fees_type_array;

        // $data['Classes'] = getSchoolByClassSection($school_id);

        // return ['status' => true, 'message' => 'Set assigned successfully', 'data' => $data];
    }

    function sessionByClassFeesDiscountAjax($request)
    {
        $school_id = session('school_id') ?? 0;
        $session_id = session('session_id') ?? 0;
        $combined = $request->input('class_id', '0_0');
        [$class_id, $section_id] = explode('_', $combined);

        $q = StudentEnvelope::join('students', 'student_envelopes.student_id', 'students.id')
            ->leftJoin('set_fees_amount_students', 'set_fees_amount_students.student_id', 'student_envelopes.id')
            ->leftJoin('fees_types', 'fees_types.id', '=', 'set_fees_amount_students.fees_id')
            ->select(
                'student_envelopes.id',
                'student_envelopes.student_id',
                'students.name',
                'students.father_name',
                'student_envelopes.class_id',
                'student_envelopes.section_id',
                'student_envelopes.school_id',
                'student_envelopes.session_id as admission_year',
                'fees_types.name as fees_name',
                'set_fees_amount_students.discount',
                'set_fees_amount_students.fees_id'
            )
            ->where('student_envelopes.school_id', $school_id)
            ->where('student_envelopes.session_id', $session_id)
            ->where('students.registration_type', 'Admission')
            ->where('set_fees_amount_students.discount', '>', 0);

        if ($class_id) {
            $q->where('student_envelopes.section_id', $section_id)->where('student_envelopes.class_id', $class_id);
        }

        $db = $q->get();

        $dt = DataTables::of($db)
            ->addIndexColumn()
            ->addColumn('actions', function ($row) use ($school_id) {
                return '<button class="btn btn-sm btn-primary open-fees-modal" data-title="Assign Fees Type to Classes" data-ajax-url="' . route('fees-discount.formTypeAssignClassAjax') . '/' . $row->id . '?fees_type=' . $row->fees_id . '" data-id="">Edit</button>';
            });

        $rawColumns = ['actions'];

        return $dt
            ->rawColumns($rawColumns)
            ->make(true);
    }

    function getClassByStudent($request)
    {
        try {
            $session_id = session('session_id') ?? $request->input('session', 0);
            $section_id = $request->input('section_id', 0);
            $class_id = $request->input('class_id', 0);
            $school_id = session('school_id') ?? 0;
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $data['school_id'] = $school_id;
            $data['session_id'] = $session_id;
            //
            // $data['Students'] = Student::select('id', 'name', 'father_name')->where('school_id', $school_id)->where('admission_year', $session_id)->where('section_id', $section_id)->where('class_id', $class_id)->where('registration_type', 'Admission')->get();
            $data['Students'] = StudentEnvelope::join('students', 'student_envelopes.student_id', 'students.id')->select('student_envelopes.id', 'student_envelopes.student_id', 'students.name', 'students.father_name')->where('student_envelopes.school_id', $school_id)->where('student_envelopes.section_id', $section_id)->where('student_envelopes.class_id', $class_id)->where('student_envelopes.session_id', $session_id)->where('students.registration_type', 'Admission')->orderBy('name', 'asc')->get();

            $fees_type = $this->getFeesTypeByClass($class_id, $section_id);
            $fees_type_transformed = $fees_type->map(function ($item) {
                return [
                    'id' => $item->id,
                    'fees_type_assign_school_id' => $item->fees_type_assign_school_id,
                    'school_id' => $item->school_id,
                    'class_id' => $item->class_id,
                    'section_id' => $item->section_id,
                    'type_of_fees_type' => $item->type_of_fees_type,
                    'name' => @$item->feestype->name ?? '',
                ];
            });
            $fees_type_array = $fees_type_transformed->toArray();
            $data['installment_data'] = $this->InstallmentRepository->findSchoolBy()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'installment_id' => $item->installment_id,
                    'name' => $item->installment->name,
                ];
            })->toArray();
            $data['fees_type'] = $fees_type_array;
            $data['setData'] = $this->getFeesAmountClass($school_id, $session_id, $class_id, $section_id);
            $data['setDataUser'] = $this->getFeesAmountStudent($school_id, $session_id, $section_id, $class_id);
            return ['status' => true, 'message' => 'Data found', 'data' => $data];
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Something went wrong', 'data' => []];
        }
    }

    function getClassByStudentV1($request)
    {
        try {
            $session_id = session('session_id') ?? $request->input('session', 1);
            $student_id = $request->input('student_id', 0);
            $section_id = $request->input('section_id', 0);
            $class_id = $request->input('class_id', 0);
            $school_id = session('school_id') ?? 0;
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $data['school_id'] = $school_id;
            $data['session_id'] = $session_id;
            $data['student_id'] = $student_id;

            $q = StudentEnvelope::join('students', 'student_envelopes.student_id', 'students.id')
                ->select('student_envelopes.id', 'student_envelopes.student_id', 'students.name', 'students.father_name', 'students.sr_no_auto_start', 'students.mother_name', 'student_envelopes.class_id', 'student_envelopes.section_id', 'student_envelopes.session_id as admission_year')
                ->where('student_envelopes.school_id', $school_id)
                ->where('student_envelopes.session_id', $session_id)
                ->where('students.registration_type', 'Admission');
            if ($student_id) {
                $q->where('student_envelopes.id', $student_id);
            } else {
                $q->where('student_envelopes.section_id', $section_id)->where('student_envelopes.class_id', $class_id);
            }
            $data['Students'] = $q->get();
            $fees_type = $this->getFeesTypeByClass($class_id, $section_id);
            $fees_type_transformed = $fees_type->map(function ($item) {
                return [
                    'id' => $item->id,
                    'fees_type_assign_school_id' => $item->fees_type_assign_school_id,
                    'school_id' => $item->school_id,
                    'class_id' => $item->class_id,
                    'section_id' => $item->section_id,
                    'type_of_fees_type' => $item->type_of_fees_type,
                    'name' => @$item->feestype->name ?? '',
                ];
            });
            $fees_type_array = $fees_type_transformed->toArray();
            $data['installment_data'] = $this->InstallmentRepository->findSchoolBy()->sortBy(function ($item) {
                return $item->installment->created_at;
            })->map(function ($item) {
                return [
                    'id' => $item->id,
                    'installment_id' => $item->installment_id,
                    'name' => $item->installment->name,
                ];
            })->values()->toArray();
            $data['fees_type'] = $fees_type_array;
            $data['setData'] = $this->getFeesAmountClass($school_id, $session_id, $class_id, $section_id);
            $data['setDataUser'] = $this->getFeesAmountStudent($school_id, $session_id, $section_id, $class_id);
            return ['status' => true, 'message' => 'Data found', 'data' => $data];
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Something went wrong', 'data' => []];
        }
    }

    function getClassByStudentV2($request)
    {
        $session_id = session('session_id') ?? $request->input('session', 1);
        $student_id = $request->input('student_id', 0);
        $section_id = $request->input('section_id', 0);
        $class_id = $request->input('class_id', 0);
        $school_id = session('school_id') ?? 0;

        $getFeesTypeByClass = $this->getFeesTypeByClass($class_id, $section_id,1);
        $getFeesAmountClass = $this->getFeesAmountClass($school_id, $session_id, $class_id, $section_id);
        $q = StudentEnvelope::with('feeAssignments', 'feeCollections')
            ->join('students', 'student_envelopes.student_id', 'students.id')
            ->select('student_envelopes.id', 'student_envelopes.student_id', 'students.name', 'students.father_name', 'students.sr_no_auto_start', 'students.mother_name', 'student_envelopes.class_id', 'student_envelopes.school_id', 'student_envelopes.section_id', 'student_envelopes.session_id as admission_year')
            ->where('student_envelopes.school_id', $school_id)
            ->where('student_envelopes.session_id', $session_id)
            ->where('students.registration_type', 'Admission');
        if ($student_id) {
            $q->where('student_envelopes.id', $student_id);
        } else {
            $q->where('student_envelopes.section_id', $section_id)->where('student_envelopes.class_id', $class_id);
        }
        // $q->whereIn('student_envelopes.id', [132, 133, 134]);

        return collect(FeesDiscountView::collection($q->cursor()))->map(function ($item) use ($getFeesTypeByClass, $getFeesAmountClass) {
            $item->additional(['fees_type' => $getFeesTypeByClass, 'getFeesAmountClass' => $getFeesAmountClass]);

            return $item;
        });
    }

    function getClassByStudentV1_back($request)
    {
        try {
            $session_id = session('session_id') ?? $request->input('session_id', 0);
            $student_id = $request->input('student_id', 0);
            $section_id = $request->input('section_id', 0);
            $class_id = $request->input('class_id', 0);
            $school_id = session('school_id') ?? 0;
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $data['school_id'] = $school_id;
            $data['session_id'] = $session_id;
            $data['student_id'] = $student_id;
            //
            $data['Students'] = Student::with(['class', 'section', 'session'])->select('id', 'sr_no_auto_start', 'name', 'father_name', 'mother_name', 'class_id', 'section_id', 'admission_year')->where('school_id', $school_id)->where('id', $student_id)->get();
            $fees_type = $this->getFeesTypeByClass($class_id, $section_id);
            $fees_type_transformed = $fees_type->map(function ($item) {
                return [
                    'id' => $item->id,
                    'fees_type_assign_school_id' => $item->fees_type_assign_school_id,
                    'school_id' => $item->school_id,
                    'class_id' => $item->class_id,
                    'section_id' => $item->section_id,
                    'type_of_fees_type' => $item->type_of_fees_type,
                    'name' => @$item->feestype->name ?? '',
                ];
            });
            $fees_type_array = $fees_type_transformed->toArray();
            $data['installment_data'] = $this->InstallmentRepository->findSchoolBy()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'installment_id' => $item->installment_id,
                    'name' => $item->installment->name,
                ];
            })->toArray();
            $data['fees_type'] = $fees_type_array;
            $data['setData'] = $this->getFeesAmountClass($school_id, $session_id, $class_id, $section_id);
            $data['setDataUser'] = $this->getFeesAmountStudent($school_id, $session_id, $section_id, $class_id);
            return ['status' => true, 'message' => 'Data found', 'data' => $data];
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Something went wrong', 'data' => []];
        }
    }

    function getStudentByAmount($request)
    {
        try {
            $school_id = session('school_id') ?? 0;
            $session_id = session('session_id') ?? 0;
            $id = $request->input('id', 0);

            $query = StudentEnvelope::find($id)->first();
            if ($query) {
                $session_id = $query->session_id ?? 0;
                $section_id = $query->section_id ?? 0;
                $class_id = $query->class_id ?? 0;
                $school_id = session('school_id') ?? 0;
                $request_data = [
                    'session' => $session_id,
                    'section_id' => $section_id,
                    'class_id' => $class_id,
                    'school_id' => $school_id,
                ];

                $request->merge($request_data);

                $req = $this->classSectionBy($request, true);
                $request_data['id'] = $id;
                $request_data['name'] = $query->name;
                $request_data['father_name'] = $query->father_name;
                $req['data']['req_data'] = $request_data;
                return ['status' => true, 'message' => 'Student  found', 'data' => $req];
            }
            return ['status' => FALSE, 'message' => 'Student not found'];
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Something went wrong'];
        }
    }

    function setFeesAmountToStudentold($request)
    {
        DB::beginTransaction();

        try {
            $school_id = session('school_id') ?? 0;
           $session_id = session('session_id') ?? $request->input('session_id', 0);
            $data = $request->input('fees', []);
            $installment = $request->input('installment');
            if ($data)
                foreach ($data ?? [] as $class_id => $section_data) {
                    foreach ($section_data ?? [] as $section_id => $fees_row) {
                        foreach ($fees_row ?? [] as $fees_id => $student_row) {
                            if (!empty($student_row)) {
                                foreach ($student_row ?? [] as $student_id => $val) {
                                    $db = SetFeesAmountStudent::updateOrCreate(
                                        [
                                            'student_id' => $student_id,
                                            'fees_id' => $fees_id,
                                        ],
                                        [
                                            'amount' => floatval($val),
                                            'created_by' => Auth::user()->id,
                                            'updated_by' => Auth::user()->id,
                                            'status' => 1,
                                        ]
                                    );
                                    $installment_row = @$installment[$class_id][$section_id][$fees_id][$student_id] ?? [];
                                    foreach ($installment_row as $installment_id => $installment_value) {
                                        SetFeesInstallmentStudent::updateOrCreate(
                                            [
                                                'set_fees_amount_student_id' => $db->id,
                                                'installment_id' => $installment_id,
                                                'school_id' => session('school_id') ?? 0,
                                            ],
                                            [
                                                'amount' => floatval($installment_value),
                                                'created_by' => Auth::user()->id,
                                                'updated_by' => Auth::user()->id,
                                                'status' => 1,
                                            ]
                                        );
                                    }
                                }
                            }
                        }
                    }
                }
            DB::commit();
            return ['status' => true, 'message' => 'Set assigned successfully'];
        } catch (Exception $e) {
            DB::rollBack();
            return ['status' => false, 'message' => 'Something Went wrong.'];
        }
    }

    function deleteFees($school_id, $session_id, $fees_type = null, $class_id, $section_id, $student_id)
    {
        $query = SetFeesAmountStudent::where(['fees_id' => $fees_type]);
        $query->where(['student_id' => $student_id]);
        if ($query->exists()) {
            $query2 = SetFeesInstallmentStudent::where('set_fees_amount_student_id', $query->first()->id);
            if ($query2->exists()) {
                $query2->delete();
            }
            $query->delete();

            return true;
        }
        return false();
    }

    function getFeesAmountAuto($school_id, $session_id, $fees_type = null, $class_id = null, $section_id = null)
    {
        $query = SetFeesAmountClass::with(['setFeesInstallmentClass'])->where(['school_id' => $school_id, 'session_id' => $session_id]);
        if ($class_id) {
            $query->where(['section_id' => $section_id, 'class_id' => $class_id]);
        }

        $query->where(['fees_id' => $fees_type]);
        return $query->first();
    }

    function setFeesAmountToStudent($request)
    {
        DB::beginTransaction();
        try {
            $school_id = session('school_id') ?? 0;
            $session_id = session('session_id') ?? $request->input('session_id', 0);
            $data = $request->input('fees', []);
            $installmentData = $request->input('installment', []);
            $late_feesData = $request->input('late_fees', []);
            $dayData = $request->input('day', []);
            $classData = [];

            foreach ($data as $classId => $sections) {
                foreach ($sections as $sectionId => $feesItems) {
                    foreach ($feesItems as $feesId => $students) {
                        $check = $this->getFeesAmountAuto($school_id, $session_id, $feesId, $classId, $sectionId);
                        if (!$check) {
                            $class_name = getSchoolByClassSectionName($classId, $sectionId, $school_id);
                            return [
                                'status' => false,
                                'message' => "Fees not set for Class {$class_name} , Fees ID {$feesId}."
                            ];
                        }
                        $classData[$classId][$sectionId][$feesId] = @$check->amount ?? 0;

                        foreach ($students as $studentId => $feesValue) {
                            // $delete = $this->deleteFees($school_id, $session_id, $feesId, $classId, $sectionId, $studentId);
                            $totalInstallment = 0;
                            if (isset($installmentData[$classId][$sectionId][$feesId][$studentId])) {
                                $totalInstallment = array_sum($installmentData[$classId][$sectionId][$feesId][$studentId]);
                            }
                            // if ($check) {
                            //     if ($check->amount < $feesValue) {
                            //         return [
                            //             'status' => false,
                            //             'message' => "Fees amount for Fees ID {$feesId} {$classId} (Student ID: {$studentId}) must be equal or less than {$check->amount}."
                            //         ];
                            //     }
                            // }

                            if ($feesValue != $totalInstallment && isset($installmentData[$classId][$sectionId][$feesId][$studentId])) {
                                return [
                                    'status' => false,
                                    'message' => "Total installments for Fees ID {$feesId} (Student ID: {$studentId}) must be equal or less than {$feesValue}."
                                ];
                            }
                        }
                    }
                }
            }

            foreach ($data as $class_id => $section_data) {
                foreach ($section_data as $section_id => $fees_row) {
                    foreach ($fees_row as $fees_id => $student_row) {
                        if (!empty($student_row)) {
                            foreach ($student_row as $student_id => $fees_value) {
                                $day = $dayData[$class_id][$section_id][$fees_id][$student_id][0] ?? 1;

                                $late_fees_amount = $late_feesData[$class_id][$section_id][$fees_id][$student_id][0] ?? 0;
                                $fee_date = $this->getDateFromDay($day);
                                $class_amount = $classData[$class_id][$section_id][$fees_id] ?? 0;
                                if ($class_amount > 0) {
                                    $discount_percentage = (($class_amount - $fees_value) / $class_amount) * 100;
                                } else {
                                    $discount_percentage = 0;
                                }
                                $db = SetFeesAmountStudent::updateOrCreate(
                                    [
                                        'student_id' => $student_id,
                                        'fees_id' => $fees_id,
                                        'school_id' => $school_id,
                                    ],
                                    [
                                        'class_amount' => $class_amount,
                                        'discount_percentage' => $discount_percentage,
                                        'discount_amount' => (float) $class_amount - (float) $fees_value,
                                        'late_fees_amount' => $late_fees_amount,
                                        'fee_date' => $fee_date,
                                        'amount' => floatval($fees_value),
                                        'created_by' => Auth::user()->id,
                                        'updated_by' => Auth::user()->id,
                                        'status' => 1,
                                    ]
                                );

                                // Save the Installment Data
                                $installments = $installmentData[$class_id][$section_id][$fees_id][$student_id] ?? [];
                                if (!empty($installments)) {
                                    $this->saveInstallmentsForStudent($db->id, $installments);
                                }
                            }
                        }
                    }
                }
            }

            DB::commit();
            return ['status' => true, 'message' => 'Fees successfully assigned to students.'];
        } catch (Exception $e) {
            DB::rollBack();
            return ['status' => false, 'message' => 'Something went wrong.'];
        }
    }

    function setFeesAmountDiscountToStudent($request)
    {
        DB::beginTransaction();
        try {
            $school_id = session('school_id') ?? 0;
            $session_id = session('session_id') ?? $request->input('session_id', 0);
            $data = $request->input('discounts', []);
            $classData = [];
            $fetchedFees = [];

            foreach ($data as $classId => $sections) {
                foreach ($sections as $sectionId => $feesItems) {
                    foreach ($feesItems as $feesId => $students) {
                        $check = $this->getFeesAmountAuto($school_id, $session_id, $feesId, $classId, $sectionId);
                        if (!$check) {
                            $class_name = getSchoolByClassSectionName($classId, $sectionId, $school_id);
                            return [
                                'status' => false,
                                'message' => "Fees not set for Class {$class_name} , Fees ID {$feesId}."
                            ];
                        }
                        if ($check) {
                            $fetchedFees[$classId][$sectionId][$feesId] = $check;
                        }
                        foreach ($students as $studentId => $feesValue) {
                            if ($check) {
                                if ($check->amount < $feesValue) {
                                    return [
                                        'status' => false,
                                        'message' => "Fees amount for Fees ID {$feesId} {$feesValue} (Student ID: {$studentId}) must be equal or less than {$check->amount}."
                                    ];
                                }
                            }
                        }
                    }
                }
            }

            foreach ($data as $class_id => $section_data) {
                foreach ($section_data as $section_id => $fees_row) {
                    foreach ($fees_row as $feesId => $student_row) {
                        if (!empty($student_row)) {
                            foreach ($student_row as $student_id => $fees_value) {
                                $check = $fetchedFees[$classId][$sectionId][$feesId];

                                $val = $data[$classId][$sectionId][$feesId][$student_id];
                                // Fetch existing record or create new instance
                                $feesRecord = SetFeesAmountStudent::firstOrNew([
                                    'student_id' => $student_id,
                                    'fees_id' => $feesId,
                                ]);

                                // Assign amount only if record is new
                                if (!$feesRecord->exists) {
                                    $feesRecord->amount = floatval(@$check->amount ?? 0);
                                }

                                // Always assign/update discount
                                \Log::info("feesRecord {$feesId}::{$fees_value}" . json_encode($val));
                                $feesRecord->discount = floatval($val);
                                // $feesRecord->discount = floatval($feesValue);
                                $feesRecord->created_by = $feesRecord->exists ? $feesRecord->created_by : Auth::user()->id;
                                $feesRecord->updated_by = Auth::user()->id;
                                $feesRecord->status = 1;

                                // Save record
                                $st = $feesRecord->save();
                                \Log::info("feesRecord {$feesId}::{$fees_value} {$st}" . json_encode($val));
                            }
                        }
                    }
                }
            }

            DB::commit();
            return ['status' => true, 'message' => 'Fees successfully discount to students.'];
        } catch (Exception $e) {
            DB::rollBack();
            return ['status' => false, 'message' => 'Something went wrong.'];
        }
    }

    private function getDateFromDay($day)
    {
        $today = Carbon::now();
        $lastDayOfMonth = $today->daysInMonth;
        $validDay = min(max($day, 1), $lastDayOfMonth);
        return Carbon::createFromDate($today->year, $today->month, $validDay)->toDateString();
    }

    /**
     * Helper function to save installments for a student
     */
    private function saveInstallmentsForStudent($feeStudentId, $installments)
    {
        foreach ($installments as $installment_id => $installment_value) {
            SetFeesInstallmentStudent::updateOrCreate(
                [
                    'set_fees_amount_student_id' => $feeStudentId,
                    'installment_id' => $installment_id,
                    'school_id' => session('school_id'),
                ],
                [
                    'amount' => floatval($installment_value),
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id,
                    'status' => 1,
                ]
            );
        }
    }

    public function feesAmountDataTable($request)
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

    // function typeClassAjax()
    // {
    //     $school_id = session('school_id') ?? 0;
    //     $request = request();
    //     $db = FeesTypeAssignSchool::query()->where('school_id', $school_id);
    //     return DataTables::of($db)
    //         ->filter(function ($query) use ($request) {
    //             if ($search = $request->get('search')['value']) {
    //                 $query->where(function ($q) use ($search) {
    //                     $q->whereHas('feestype', function ($ft) use ($search) {
    //                         $ft->where('name', 'like', '%' . $search . '%');
    //                     });
    //                     $q->orWhereHas('setFeesTypeClasses', function ($sc) use ($search) {
    //                         $sc
    //                             ->whereHas('class', function ($cls) use ($search) {
    //                                 $cls->where('name', 'like', '%' . $search . '%');
    //                             })
    //                             ->orWhereHas('classAssignSection', function ($sec) use ($search) {
    //                                 $sec->where('name', 'like', '%' . $search . '%');
    //                             });
    //                     });
    //                 });
    //             }
    //         })
    //         ->addIndexColumn()
    //         ->addColumn('feestype_name', function ($row) {
    //             return $row->feestype ? $row->feestype->name : '';
    //         })
    //         ->addColumn('assign_class', function ($row) use ($school_id) {
    //             $assign = SetFeesTypeClass::where('fees_type_assign_school_id', $row->fees_type_id)->where('school_id', $school_id)->get();
    //             $list = [];

    //             foreach ($assign as $a) {
    //                 if ($a->class_id == 0 && $a->section_id == 0) {
    //                     $list = [];

    //                     $list[] = 'All';
    //                     break;
    //                 } else {
    //                     $class = $a->class->name ?? '';
    //                     $section = $a->classAssignSection->name ?? '';
    //                     if ($section) {
    //                         $section = " ($section)";
    //                     }
    //                     $list[] = $class . $section;
    //                 }
    //             }

    //             return implode(', ', $list);
    //             return $row->feestype ? $row->feestype->name : '';
    //         })
    //         ->addColumn('nature_of_fees_type', function ($row) {
    //             $assign = $this->getFeesTypeToClass($row->fees_type_id) ?? [];
    //             if (empty($assign))
    //                 return '';
    //             $map = config('master.type_of_fees_type');

    //             // return json_encode($assign);
    //             return ($assign[0]?->type_of_fees_type ?? 0) == 1 ? 'Part of Installment' :( $map[$assign[0]?->type_of_fees_type ?? 0] ?? '');
    //         })
    //         ->addColumn('actions', function ($row) {
    //             $assign = $this->getFeesTypeToClass($row->fees_type_id) ?? [];
    //             $lock = 'N';
    //             if ($assign) {
    //                 $lock = $assign[0]?->locked ?? 'N';
    //             }

    //             return '
    //                     <button class="btn btn-sm btn-primary open-common-modal" data-title="Assign Fees Type to Classes" data-ajax-url="' . route('fees.formTypeClassAjax') . '/' . $row->fees_type_id . '" data-id="' . $row->fees_type_id . '">Edit</button>
    //                     <button class="btn btn-sm btn-danger lock_id" data-ajax-url="' . route('fees.formTypeClassLock', $row->fees_type_id) . '">' . ($lock == 'N' ? 'Lock' : 'Locked') . '</button>
    //                     ';
    //             // <button class="btn btn-sm btn-danger delete" data-id="' . $row->fees_type_id . '">Delete</button>
    //         })
    //         ->rawColumns(['actions'])
    //         ->make(true);
    // }

    function typeClassAjax()
    {
        $school_id = session('school_id') ?? 0;
        $request = request();

        $data = SetFeesTypeClass::with(['class', 'classAssignSection', 'feestype'])
            ->where('school_id', $school_id)
            ->get();

        $grouped = $data->groupBy(function ($item) {
            return $item->fees_type_assign_school_id . '_' . $item->type_of_fees_type;
        });


        $finalData = $grouped->map(function ($items) {

            $first = $items->first();

            $classes = [];

            foreach ($items as $row) {

                if ($row->class_id == 0 && $row->section_id == 0) {
                    $classes = ['All'];
                    break;
                }

                $class = $row->class->name ?? '';
                $section = $row->classAssignSection->name ?? '';

                $classes[] = $section ? "$class ($section)" : $class;
            }

            return [
                'fees_type_name' => $first->feestype->name ?? '',
                'fees_type_id'   => $first->fees_type_assign_school_id,
                'type_of_fees_type' => $first->type_of_fees_type,
                'assign_class'   => implode(', ', array_unique($classes)),
                'locked'         => $first->locked ?? 'N',
            ];
        })->values();

        return DataTables::of($finalData)

            ->addIndexColumn()

            ->addColumn('feestype_name', function ($row) {
                return $row['fees_type_name'];
            })

            ->addColumn('assign_class', function ($row) {
                return $row['assign_class'];
            })

            ->addColumn('nature_of_fees_type', function ($row) {
                $map = config('master.type_of_fees_type');

                return $row['type_of_fees_type'] == 1
                    ? 'Part of Installment'
                    : ($map[$row['type_of_fees_type']] ?? '');
            })

            ->addColumn('actions', function ($row) {

                return '';
                // return '
                //     <button class="btn btn-sm btn-primary open-common-modal"
                //         data-title="Assign Fees Type to Classes"
                //         data-ajax-url="' . route('fees.formTypeClassAjax') . '/' . $row['fees_type_id'] . '/'. $row['type_of_fees_type'].'">
                //         Edit
                //     </button>

                //     <button class="btn btn-sm btn-danger lock_id"
                //         data-ajax-url="' . route('fees.formTypeClassLock', $row['fees_type_id']) . '">
                //         ' . ($row['locked'] == 'N' ? 'Lock' : 'Locked') . '
                //     </button>
                // ';
            })

            ->rawColumns(['actions'])
            ->make(true);
    }

    function formTypeClassLock($id)
    {
        $school_id = session('school_id') ?? 0;

        $res = SetFeesTypeClass::where('fees_type_assign_school_id', $id)->where('school_id', $school_id);
        if ($res->exists()) {
            $res->update([
                'locked' => \DB::raw('IF(locked = "Y", "N", "Y")')
            ]);
        }
        return ['status' => true, 'res' => $res->get()];
    }

    function formTypeAssignClassLock($id)
    {
        $res = SetFeesAmountStudent::where('student_id', $id);
        if ($res->exists()) {
            $res->update([
                'locked' => \DB::raw('IF(locked = "Y", "N", "Y")')
            ]);
        }
        return ['status' => true, 'res' => $res->get()];
    }
}
