<?php
namespace App\Repositories\School;

use App\Http\Resources\school\FeesCollectView;
use App\Models\{CollectionFeesAmountStudent, Teacher, LateFee, Installment, User, Student, StudentEnvelope, SetFeesAmountStudent, CollectionFeesInstallmentStudent, SetFeesInstallmentClass, SetFeesInstallmentStudent};
use App\Repositories\School\{FeesRepository};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use DB;

class FeesCollectionRepositry
{
    protected $model;
    protected $user;
    protected $instModel;
    protected $SetFeesAmountStudent;

    public function __construct(CollectionFeesAmountStudent $model, SetFeesAmountStudent $SetFeesAmountStudent, User $user, CollectionFeesInstallmentStudent $instModel)
    {
        $this->model = $model;
        $this->instModel = $instModel;
        $this->SetFeesAmountStudent = $SetFeesAmountStudent;
        $this->user = $user;
    }

    public function dataTable($request)
    {
        $start = $request->start;  // The offset from DataTable
        $length = $request->length;  // The number of records to return
        $school_id = session('school_id') ?? 0;
        $session_id = session('session_id') ?? $request->input('session_id', 0);

        $query = $this->getQuery();
        $query->where('student_envelopes.school_id', $school_id);
        $query->where('student_envelopes.session_id', $session_id);

        return $query;
    }

    public function feesReport($request)
    {
        $start = $request->start;  // The offset from DataTable
        $length = $request->length;  // The number of records to return
        $school_id = session('school_id') ?? 0;
        $session_id = session('session_id') ?? $request->input('session_id', 0);

        $query = $this->reportQuery();
        $query->where('student_envelopes.school_id', $school_id);
        $query->where('student_envelopes.session_id', $session_id);

        if($request->from_date){
            $query->whereDate('cfa.submit_date','>=',$request->from_date);
        }

        if($request->to_date){
            $query->whereDate('cfa.submit_date','<=',$request->to_date);
        }

        if($request->class_id){
            list($class_id, $section_id) = explode('_', $request->class_id);
            $query->where('student_envelopes.class_id',$class_id);
            $query->where('student_envelopes.section_id',$section_id);
        }

        if($request->fees_type){
            $query->where('cfa.fees_id',$request->fees_type);
        }

        if($request->payment_mode){
            $query->where('cfa.paymentMode',$request->payment_mode);
        }

        $query->orderBy('cfa.transId','desc');

        return $query;
    }

    public function reportQuery()
    {
        return $query = StudentEnvelope::select([
            'student_envelopes.id as student_id',
            'students.name',
            'students.father_name',
            'student_envelopes.class_id',
            'student_envelopes.section_id',
            'student_envelopes.school_id',
            'cfa.transId',
            'cfa.fees_id',
            'cfa.submit_date',
            'cfa.paymentMode',
            'section_assign_schools.name as section_name',
            DB::raw("COALESCE(NULLIF(classes.name, ''),
            NULLIF(classes.ordinal_name, ''),
            NULLIF(classes.roman_name, ''),
            NULLIF(classes.cardinal_name, '')) AS class_name"),
            DB::raw('COALESCE(cfa.total_collect_amount, 0) AS collect_amount'),
            DB::raw('(SELECT name from fees_types where cfa.fees_id = fees_types.id) as feestype_name'),
        ])
            ->join('students', 'student_envelopes.student_id', 'students.id')
            ->joinSub(
                DB::table('collection_fees_amount_students')
                    ->select('student_id','transId','fees_id','submit_date','paymentMode',
                        DB::raw('SUM(amount) as total_collect_amount'),
                        // DB::raw('SUM(discount) as total_collect_discount')
                    )
                    ->whereNull('deleted_at')
                    ->groupBy('student_id')->groupBy('transId')->groupBy('fees_id')->groupBy('submit_date')->groupBy('paymentMode'),
                'cfa',
                function ($join) {
                    $join->on('student_envelopes.id', '=', 'cfa.student_id');
                }
            )

            ->leftJoin('classes', 'classes.id', '=', 'student_envelopes.class_id')
            ->leftJoin('section_assign_schools', 'section_assign_schools.id', '=', 'student_envelopes.section_id')
            ->where('students.registration_type', 'Admission');
    
    }

    function getQuery($where = [])
    {
        return $query = StudentEnvelope::select([
            'student_envelopes.id as student_id',
            'students.name',
            'students.father_name',
            'student_envelopes.class_id',
            'student_envelopes.section_id',
            'student_envelopes.school_id',
            'section_assign_schools.name as section_name',
            DB::raw("COALESCE(NULLIF(classes.name, ''),
            NULLIF(classes.ordinal_name, ''),
            NULLIF(classes.roman_name, ''),
            NULLIF(classes.cardinal_name, '')) AS class_name"),
            DB::raw('COALESCE(sfa.total_set_amount, 0) AS student_amount'),
            DB::raw('COALESCE(cfa.total_collect_amount, 0) AS collect_amount'),
            DB::raw('COALESCE(cfa.total_collect_discount, 0) AS collect_discount'),
        ])
            ->join('students', 'student_envelopes.student_id', 'students.id')
            // ->joinSub(
            //     DB::table('collection_fees_amount_students')
            //         ->select('student_id', DB::raw('SUM(amount) as total_collect_amount'), DB::raw('SUM(discount) as total_collect_discount'))->whereNull('deleted_at')
            //         ->groupBy('student_id'),
            //     'cfa',
            //     function ($join) {
            //         $join->on('student_envelopes.id', '=', 'cfa.student_id');
            //     }
            // )
            ->joinSub(
                DB::table('collection_fees_amount_students')
                    ->select('student_id',
                        DB::raw('SUM(amount) as total_collect_amount'),
                        DB::raw('SUM(discount) as total_collect_discount')
                    )
                    ->whereNull('deleted_at')
                    ->groupBy('student_id'),
                'cfa',
                function ($join) {
                    $join->on('student_envelopes.id', '=', 'cfa.student_id');
                }
            )

            // ->joinSub(
            //     DB::table('collection_formal_fees_amount_students')
            //         ->select('student_id',
            //             DB::raw('SUM(amount) as total_collect_amount_formal')
            //         )
            //         ->whereNull('deleted_at')
            //         ->groupBy('student_id'),
            //     'cfaf',
            //     function ($join) {
            //         $join->on('student_envelopes.id', '=', 'cfaf.student_id');
            //     }
            // )

            ->leftJoinSub(
                DB::table('set_fees_amount_students')
                    ->select('student_id', DB::raw('SUM(amount) as total_set_amount'))->whereNull('deleted_at')
                    ->groupBy('student_id'),
                'sfa',
                function ($join) {
                    $join->on('sfa.student_id', '=', 'student_envelopes.id');
                }
            )
            ->leftJoin('classes', 'classes.id', '=', 'student_envelopes.class_id')
            ->leftJoin('section_assign_schools', 'section_assign_schools.id', '=', 'student_envelopes.section_id')
            ->where('students.registration_type', 'Admission');
    }

    public function details($id)
    {
        $school_id  = session('school_id') ?? 0;
        $session_id = session('session_id') ?? 0;

        $student = $this->getQuery()
            ->where('student_envelopes.id', $id)
            ->where('student_envelopes.school_id', $school_id)
            ->where('student_envelopes.session_id', $session_id)
            ->first();

        // Fees Deposit Details
        $deposits = DB::table('collection_fees_amount_students as cfas')
            ->leftJoin('fees_types as ft', 'ft.id', '=', 'cfas.fees_id') // adjust table name
            ->select(
                'cfas.id',
                'cfas.transId',
                'cfas.paymentMode',
                'cfas.amount',
                'cfas.created_at',
                'ft.name as fees_type'
            )
            ->where('cfas.student_id', $id)
            ->whereNull('cfas.deleted_at')
            ->orderBy('cfas.id', 'desc')
            ->get();

        $paymentModes = [
            1 => 'Cash',
            2 => 'Cheque',
            3 => 'UPI',
            4 => 'Online Transfer'
        ];

        $deposits = $deposits->map(function ($row) use ($paymentModes) {
            $row->payment_mode_name = $paymentModes[$row->paymentMode] ?? 'N/A';
            return $row;
        });
        return response()->json([
            'status' => true,
            'name' => $student->name,
            'father_name' => $student->father_name,
            'class' => $student->class_name,
            'deposits' => $deposits
        ]);
    }

    public function delete($id)
    {
        DB::beginTransaction();

        try {

            $db = $this->model->find($id);
            if ($db) {
                $db->delete();

                $this->instModel
                    ->where('collection_fees_id', $id)
                    ->delete();
                
                DB::commit();
                return true;
            }
            return false;

        } catch (\Exception $e) {
            DB::rollback();
            return false;
        }
    }

    public function all()
    {
        return $this->model->get();
    }

    public function allcount()
    {
        $query = $this->model->query();
        $school_id = session('school_id') ?? 0;

        return $query->count();
    }

    public function findWhere($where)
    {
        return $this->model->where($where)->get();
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

    private function getPaidAmount($school_id, $session_id, $class_id, $section_id, $student_id)
    {
        $data = [];
        $where = ['student_id' => $student_id];
        $query = $this->model->where($where);
        $data['collection_sum'] = $query->sum('amount');
        $data['collection_list'] = $query->select('fees_id', 'amount')->get()->toArray();
        $student = SetFeesAmountStudent::where(['student_id' => $student_id]);
        $data['student_sum'] = $student->sum('amount');
        $data['student_list'] = $student->select('fees_id', 'amount')->get()->toArray();

        $remaining_amount = $data['student_sum'] - $data['collection_sum'];
        $data['remaining_amount'] = 0;
        if ($remaining_amount > 0) {
            $data['remaining_amount'] = $remaining_amount;
        }

        return $data;
    }

    function allocatePayment($payAmount, $collectionList, $studentList)
    {
        $allocatedPayments = [];
        $remainingAmount = $payAmount;

        $collectionMap = [];
        foreach ($collectionList as $collection) {
            $collectionMap[$collection['fees_id']] = (float) $collection['amount'];
        }

        foreach ($studentList as $fees) {
            $feesId = $fees['fees_id'];
            $feeAmount = (float) $fees['amount'];
            $alreadyPaid = $collectionMap[$feesId] ?? 0;
            $remainingFee = $feeAmount - $alreadyPaid;

            if ($remainingAmount <= 0) {
                break;
            }

            if ($remainingFee > 0) {
                $payingNow = min($remainingAmount, $remainingFee);
                $allocatedPayments[] = [
                    'fees_id' => $feesId,
                    'paid_amount' => $payingNow
                ];
                $remainingAmount -= $payingNow;
            }
        }

        return [
            'allocated_payments' => $allocatedPayments,
            'remaining_amount' => $remainingAmount
        ];
    }

    function getStudentFees($where = [])
    {
        $q = new SetFeesAmountStudent;
        if ($where) {
            $q->where($where);
        }
        $res = $q->get();
    }

    public function create__od($request)
    {
        DB::beginTransaction();

        try {
            // throw new \Exception("Total of amount + discount for '{$name}' exceeds remaining fees (Due: {$remaining_fees}, Given: {$amount_discount}).");
            $is_insert_record = false;

            // Fetch input data
            $session_id = session('session_id') ?? $request->input('session_id', '') ?? 0;
            $student_id = $request->input('student_id');

            $classSection = $request->input('class_id', '0_0');
            $fees_amount_multiple = $request->input('fees_amount', []);
            $fees_discount_multiple = $request->input('fees_discount', []);
            $fees_installment = $request->input('installments', []);
            $deposit_via = $request->input('deposit_via', 1);

            $description = $request->input('description', '');  // description from request
            $date = $request->input('date', date('Y-m-d'));  // Default to current date if not provided

            // Extract class and section ID from class_section
            list($class_id, $section_id) = explode('_', $classSection);
            $school_id = session('school_id') ?? 0;

            $transId = $student_id . 'S' . time();

            // Handle other deposit methods if necessary
            $q = StudentEnvelope::with('installments', 'installmentCollection', 'feeAssignments', 'feeCollections')
                ->join('students', 'student_envelopes.student_id', 'students.id')
                ->leftJoin('sessions', 'student_envelopes.session_id', 'sessions.id')
                ->select('student_envelopes.id', 'student_envelopes.student_id', 'students.name', 'students.father_name', 'students.sr_no_auto_start', 'students.roll_no', 'students.dob', 'students.mother_name', 'student_envelopes.class_id', 'student_envelopes.school_id', 'student_envelopes.section_id', 'student_envelopes.session_id as admission_year', 'sessions.name as session_name')
                ->where('students.registration_type', 'Admission');
            $q->where('student_envelopes.id', $student_id);
            $studentData = $q->first();

            if (!$studentData) {
                throw new \Exception('Student not found.');
            }

            // Get fees type for class and section
            $feesRepository = app(\App\Repositories\School\FeesRepository::class);
            $fees_type = $feesRepository->getFeesTypeByClass($class_id, $section_id);
            $InstallmentRepository = app(\App\Repositories\Backend\InstallmentRepository::class);
            $Installment = $InstallmentRepository->findSchoolByResource($school_id,true);

            $installmentsAssign = collect();
            if ($studentData->relationLoaded('installments')) {
                $installmentsAssign = $studentData
                    ->installments;
            }

            $feeAssignments = collect();
            if ($studentData->relationLoaded('feeAssignments')) {
                $feeAssignments = $studentData->feeAssignments->map(function ($assignment) use ($installmentsAssign) {
                    return [
                        'id' => $assignment->id,
                        // 'assignment' => $assignment,
                        'fees_id' => $assignment->fees_id,
                        'amount' => $assignment->amount,
                        'late_fee' => $assignment->late_fee,
                        'discount' => $assignment->discount,
                        'assignmentFeesInstallmentStudent' => collect($installmentsAssign)->where('set_fees_amount_student_id', $assignment->id),
                        'type' => 'assignment',
                    ];
                });
            }

            $feeCollections = collect();
            if ($studentData->relationLoaded('feeCollections')) {
                $feeCollections = $studentData->feeCollections->map(function ($collection) {
                    return [
                        'id' => $collection->id,
                        'fees_id' => $collection->fees_id,
                        'amount' => $collection->amount,
                        'discount' => $collection->discount,
                        'late_fee' => $collection->late_fee,
                        'collectionFeesInstallmentStudent' => $collection->collectionFeesInstallmentStudent,
                        'type' => 'collection',
                    ];
                });
            }
            $installment_ids = $fees_installment ?? [];
            $is_installment = $deposit_via == 1;

            foreach ($fees_type as $item) {
                $fees_id = $item->feestype->id;
                $type_of_fees_type = $item->type_of_fees_type;
                $feesName = $item->feestype->name ?? '';

                $amount = floatval($fees_amount_multiple[$fees_id] ?? 0);
                if ($amount == 0 && $is_installment && empty($installment_ids)) {
                    continue;
                }

                $assignmentsForFees = $feeAssignments->where('fees_id', $fees_id);
                $totalAssigned = $assignmentsForFees->sum('amount');
                $totalDiscount = $assignmentsForFees->sum('discount');

                // Process fee collections (for the current fees_id)
                $collectionsForFees = $feeCollections->filter(function ($collection) use ($fees_id) {
                    return $collection['fees_id'] == $fees_id;
                });

                if ($totalAssigned == 0) {
                    continue;
                }
                if ($totalAssigned - $totalDiscount <= 0) {
                    continue;
                }

                if ($is_installment) {
                    $amount_discount = $amount + $totalDiscount;
                    // Validate against due amount
                    if (($amount_discount) > ($totalAssigned)) {
                        throw new \Exception("Total of amount + discount for '{$feesName}' exceeds remaining fees (Due: " . ($totalAssigned - $totalDiscount) . ', Given: ' . ($amount_discount) . ').');
                    }
                } else {
                    $amount = 0;
                    $amount_discount = $totalDiscount;
                }

                if ($type_of_fees_type == 1) {
                    $assignInst = $assignmentsForFees->flatMap(function ($assignment) {
                        return $assignment['assignmentFeesInstallmentStudent'];
                    })->toArray();

                    $collectInstallment = $collectionsForFees->flatMap(function ($collection) {
                        return $collection['collectionFeesInstallmentStudent'];
                    })->toArray();

                    $totalDue = 0;
                    $enteredAmount = floatval($amount);  // Amount entered for this fees type
                    $totalDiscountAssigned = $totalDiscount;
                    $totalDiscountUsed = collect($collectInstallment)->sum('discount');
                    $totalCollection = collect($collectInstallment)->sum('amount');
                    $parentDiscountRemaining = $totalDiscountAssigned - $totalDiscountUsed;  // Parent discount

                    $pendingTotal = ($totalAssigned - $totalDiscount) - ($totalCollection - $totalDiscountUsed);
                    $pendingTotalCollect = ($totalAssigned - $totalDiscount) - $totalCollection;


                    if ($enteredAmount > $pendingTotalCollect && $is_installment) {
                        throw new \Exception(
                            "Entered amount for '{$feeTypeName}' is too high. Maximum pending amount is ₹{$pendingTotalCollect}."
                        );
                    }

                    if ($pendingTotalCollect <= 0) {
                        continue;
                    }

                    if (!$is_installment) {
                        $enteredAmount = $pendingTotalCollect;
                    }

                    $db = new $this->model;
                    $db->student_id = $student_id;
                        $db->school_id = session('school_id') || 0;
                    $db->transId = $transId;
                    $db->amount = 0;  // Initially 0, update after allocation
                    $db->discount = 0;  // Initially 0, update after allocation
                    $db->created_by = Auth::user()->id;
                    $db->submit_date = $date;
                    $db->fees_id = $fees_id;
                    $db->paymentMode = request('paymentMode') ?? 1;
                    $db->description = $description;
                    if ($db->save()) {
                        // $is_insert_record = true;
                    }

                    $totalPaidFee = 0;
                    $totalPaidDiscount = 0;

                    $installmentOrder = collect($Installment)
                        ->pluck('installment_id')
                        ->toArray();

                    $discountMap = $this->mapInstallmentDiscountFromLast(
                        $installmentOrder,
                        $assignInst,
                        $collectInstallment,
                        $totalDiscountAssigned
                    );

                    usort($Installment, function ($a, $b) {
                        return $a['installment_id'] <=> $b['installment_id'];
                    });

                    
                    foreach ($Installment as $inst) {
                        $installmentId = $inst['installment_id'];
                        if (!in_array($installmentId, $installment_ids)) {
                            continue;
                        }
                        // Assigned installment amount
                        $instAssign = collect($assignInst)
                            ->where('installment_id', $installmentId)
                            ->first();
                        $assign_inst_amount = $instAssign['amount'] ?? 0;
                        // Skip installment if nothing is assigned
                        if ($assign_inst_amount <= 0) {
                            continue;  // move to next installment
                        }

                        // Collection for this installment
                        $instCollection = collect($collectInstallment)
                            ->where('installment_id', $installmentId);

                        $paid_amount = $instCollection->sum('amount') ?? 0;
                        $used_discount = $instCollection->sum('discount') ?? 0;

                        // Remaining due for this installment
                        $due = max(0, $assign_inst_amount - ($paid_amount + $used_discount));

                        if ($due <= 0) {
                            continue;
                        }

                        // 👇 YAHI PAR
                        $discountApplied = $discountMap[$installmentId] ?? 0;

                        // Discount due se zyada nahi ho sakta
                        $discountApplied = min($discountApplied, $due);

                        // Due after discount
                        // $due -= $discountApplied;

                        // // Allocate entered amount to this installment
                        // $allocatable = min($due, $enteredAmount);
                        // $enteredAmount -= $allocatable;

                        $dueAfterDiscount = max(0, $due - $discountApplied);

                        // Allocate payment (FIRST INSTALLMENT PRIORITY)
                        $allocatable = min($enteredAmount, $dueAfterDiscount);

                        // Reduce entered amount
                        $enteredAmount = $enteredAmount - $allocatable;


                        if ($allocatable > 0 || $discountApplied > 0) {
                            $inst_db = new $this->instModel;
                            $inst_db->collection_fees_id = $db->id;
                            $inst_db->school_id = session('school_id') || 0;
                            $inst_db->installment_id = $installmentId;
                            $inst_db->student_id = $student_id;
                            $inst_db->amount = $allocatable;
                            $inst_db->late_fees = 0;
                            $inst_db->discount = $discountApplied;
                            $inst_db->save();
                            $totalPaidFee += $allocatable;
                            $totalPaidDiscount += $discountApplied;
                        }

                        // Stop if entered amount fully allocated
                        if ($enteredAmount <= 0) {
                            break;
                        }
                    }

                    // Overpayment check
                    // if ($enteredAmount > 0 && $is_installment) {
                    //     throw new \Exception(
                    //         "Entered amount for '{$feesName}' is too high. After settling all installments, ₹{$enteredAmount} remains unallocated."
                    //     );
                    // }
                    $db->amount = floatval($totalPaidFee);
                    $db->discount = floatval($totalPaidDiscount);
                    $db->save();

                    if($totalPaidFee >0 || $totalPaidDiscount > 0){
                        $is_insert_record = true;
                        }


                } else if ($is_installment) {
                    $collectionsForFees = $feeCollections->where('fees_id', $fees_id);
                    $totalCollected = $collectionsForFees->sum('amount');
                    $totalCollectedDiscount = $collectionsForFees->sum('discount');

                    $remainingFee = max(0, ($totalAssigned - $totalDiscount) - $totalCollected);
                    if ($amount > $remainingFee) {
                        throw new \Exception(
                            "Entered amount is greater than the remaining fee for '{$feesName}'.
                                Assigned: {$totalAssigned},
                                Collected: {$totalCollected},
                                Discount: {$totalDiscount},
                                Remaining: {$remainingFee}."
                        );
                    } else {
                        $remainingDiscount = max(0, $totalDiscount - $totalCollectedDiscount);

                        $db = new $this->model;  // Assuming $this->model points to the correct model

                        // Add necessary fields to the model
                        $db->student_id = $student_id;
                        $db->school_id = session('school_id') || 0;
                        $db->transId = $transId;
                        $db->amount = floatval($amount);
                        $db->discount = floatval($remainingDiscount);
                        $db->created_by = Auth::user()->id;
                        $db->submit_date = $date;
                        $db->fees_id = $fees_id;
                        $db->paymentMode = request('paymentMode') ?? 1;  // default 1=>cash,2=>cheque,3=>upi,4=>online_transfer
                        // Add the description (if any)
                        $db->description = $description;
                        // Save the fee record to the database
                        if ($db->save() && $amount > 0) {
                            $is_insert_record = true;
                        }
                    }
                }
            }

            // Commit the transaction
            DB::commit();
            return ['status' => true, 'message' => 'Fees saved successfully.', 'redirect' => $is_insert_record ? route('fees-collection.generateReceipt', ['id' => $transId]) : ''];
        } catch (\Exception $e) {
            // Rollback in case of error
            DB::rollBack();
            return ['status' => false, 'msg_error' => $e, 'message' => 'Fees not saved. ' . $e->getMessage()];
        }
    }

     public function create($request)
    {
        DB::beginTransaction();
        try {

            $student_id = $request->input('student_id');
            $classSection = $request->input('class_id');
            list($class_id, $section_id) = explode('_', $classSection);

            $fees_amount_multiple = $request->input('fees_amount', []);
            $installment_ids = $request->input('installments', []);

            $description = $request->input('description', '');
            $date = $request->input('date', date('Y-m-d'));
            $deposit_via = $request->input('deposit_via', 1);
            $school_id = session('school_id');

            $isInstallmentPayment = !empty($installment_ids);

            if($deposit_via == 2)
            {
                $transId = $this->installmentPart($request);

                return [
                        'status' => true,
                        'message' => 'Fees saved successfully.',
                        'redirect' => route('fees-collection.generateReceipt', ['id' => $transId])
                ];

            }else{

                // Student data
                $studentData = StudentEnvelope::with(
                    'installments',
                    'installmentCollection',
                    'feeAssignments',
                    'feeCollections'
                )->where('id', $student_id)->first();

                if (!$studentData) {
                    throw new \Exception('Student not found.');
                }

                $feesRepository = app(\App\Repositories\School\FeesRepository::class);
                $fees_type = $feesRepository->getFeesTypeByClass($class_id, $section_id);
                
                $InstallmentRepository = app(\App\Repositories\Backend\InstallmentRepository::class);
                $Installment = $InstallmentRepository->findSchoolByResource($school_id, true);

                usort($Installment, function ($a, $b) {
                    return $a['installment_id'] <=> $b['installment_id'];
                });
                // $txnid = null;

                $receiptType2 = getReceiptNo(3);
                $txnid = getReceiptNo(1);
                $receiptType = $txnid;
                foreach ($fees_type as $item) {
                    
                    //check nature of fees type
                    if($item->type_of_fees_type == 1)
                    {

                        $fees_id = $item->feestype->id;
                        $amount = floatval($fees_amount_multiple[$fees_id] ?? 0);
                        if( $amount == 0 /*&& $isInstallmentPayment == false*/)
                        {
                            continue;
                        }

                        $discount = 0;
                        $enteredAmount = $amount;

                        $db = new $this->model;
                        $db->student_id = $student_id;
                            $db->school_id = $school_id;
                        $db->transId = $txnid;
                        $db->amount = $amount;
                        $db->discount = $discount;
                        $db->fees_id = $fees_id;
                        $db->submit_date = $date;
                        $db->created_by = Auth::user()->id;
                        $db->paymentMode = $request->input('paymentMode', 1);
                        $db->description = $description;
                        if( $db->save() )
                        {
                            $StudentAssignAmount = SetFeesAmountStudent::join('set_fees_installment_students','set_fees_amount_students.id','=','set_fees_installment_students.set_fees_amount_student_id')->join('installments','installments.id','=','set_fees_installment_students.installment_id')->where('set_fees_amount_students.fees_id',$fees_id)->where('set_fees_amount_students.student_id',$student_id)->orderBy('installments.created_at','asc')->get(['installments.name','set_fees_installment_students.installment_id','set_fees_amount_students.amount as student_assign_amount','set_fees_installment_students.amount as student_installment_amount','set_fees_amount_students.late_fee as late_fee','set_fees_amount_students.discount as discount']);

                            foreach ($StudentAssignAmount as $key => $AssignAmount) {

                                \Log::info('StudentAssignAmount'. json_encode($AssignAmount));

                                  if($enteredAmount <= 0){
                                        break;
                                  }  
                                $collectedAmount = $this->instModel->with('collectionFeesAmountStudent')->where('installment_id', $AssignAmount->installment_id)->where('student_id',$student_id)
                                    ->whereHas('collectionFeesAmountStudent', function($q) use ($fees_id) {
                                        $q->where('fees_id', $fees_id);
                                    })->sum('amount');


                                \Log::info('collectedAmount----'.$collectedAmount);
                                    // print_r($collectedAmount);die;

                                $installmentAmount = $collectedAmount ? $AssignAmount->student_installment_amount - $collectedAmount : $AssignAmount->student_installment_amount;

                                // $totalpay = ($installmentAmount - $AssignAmount->discount) + $AssignAmount->late_fee;


                                \Log::info('installmentAmount----'.$installmentAmount);

                                if($enteredAmount >= $installmentAmount )
                                {
                                    $paymentAmt = $installmentAmount;
                                    \Log::info('paymentAmt if enteredAmount is greater----'.$paymentAmt);

                                }elseif ($enteredAmount < $installmentAmount) {
                                    $paymentAmt = $enteredAmount;
                                    \Log::info('paymentAmt if enteredAmount is less----'.$paymentAmt);
                                }

                                $enteredAmount -= $paymentAmt;
                                \Log::info('paymentAmt if enteredAmount ----'.$enteredAmount);
                                if( $paymentAmt )
                                {
                                    $inst_db = new $this->instModel;
                                    $inst_db->collection_fees_id = $db->id;
                                    $inst_db->installment_id = $AssignAmount->installment_id;
                                    $inst_db->student_id = $student_id;
                                    $inst_db->school_id = $school_id;
                                    $inst_db->amount = $paymentAmt;
                                    $inst_db->late_fees = $AssignAmount->late_fee;
                                    $inst_db->discount = $AssignAmount->discount;
                                    $inst_db->save(); 

                                    $discount += $AssignAmount->discount;
                                }
                            }

                            $db->discount = $discount;
                            $db->save();
                        }

                    } else if(in_array($item->type_of_fees_type , [2,3]))
                    {
                        $fees_id = $item->feestype->id;
                        $feesName = $item->feestype->name ?? '';

                        $amount = floatval($fees_amount_multiple[$fees_id] ?? 0);
                        if( $amount == 0)
                        {
                            continue;
                        }

                        $txnid = $receiptType2;
                        if($item->type_of_fees_type == 2){
                            $txnid = $receiptType;
                        }

                        // Assigned installments
                        $assignFees = collect($studentData->feeAssignments)->where('fees_id',$fees_id)
                                ->sum('amount');
                            
                        // Collected installments
                        $collectFees = collect($studentData->feeCollections)->where('fees_id',$fees_id)
                                ->sum('amount');
                        
                        $due = $assignFees - $collectFees; 


                        if (empty($due) || $due <= 0) {
                            continue;
                        }

                        if($amount > $due)
                        {
                            DB::rollBack();
                            throw new Exception("Error!!",  "Entered amount for '{$feesName}' is greater than the due amount. Due amount is ₹{$due}.");
                        }

                        // Parent collection

                        if($item->type_of_fees_type == 3)
                        {
                            $db = new \App\Models\CollectionFormalFeesAmountStudent;
                            $db->student_id = $student_id;
                            $db->school_id = $school_id;
                            $db->transId = $txnid;
                            $db->amount = $amount;
                            $db->discount = 0;
                            $db->fees_id = $fees_id;
                            $db->submit_date = $date;
                            $db->created_by = Auth::user()->id;
                            $db->paymentMode = $request->input('paymentMode', 1);
                            $db->description = $description;
                            $db->save();

                        }else{
                            $db = new $this->model;
                            $db->student_id = $student_id;
                                $db->school_id = $school_id;
                            $db->transId = $txnid;
                            $db->amount = $amount;
                            $db->discount = 0;
                            $db->fees_id = $fees_id;
                            $db->submit_date = $date;
                            $db->created_by = Auth::user()->id;
                            $db->paymentMode = $request->input('paymentMode', 1);
                            $db->description = $description;
                            $db->save();
                        }

                    }

                }
                DB::commit();
                return [
                    'status' => true,
                    'message' => 'Fees saved successfully.',
                    // 'redirect' => ''
                    'redirect' => $txnid ? route('fees-collection.generateReceipt', ['id' => $txnid]) : ''
            ];
            }


        }catch (\Exception $e) {
            DB::rollBack();
            return [
                'status' => false,
                'message' => 'Fees not saved. ' . $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ];
        }
    }


    protected function installmentPart($request)
    {
            $is_insert_record = false;

            // Fetch input data
            $session_id = session('session_id') ?? $request->input('session_id', '') ?? 0;
            $student_id = $request->input('student_id');

            $classSection = $request->input('class_id', '0_0');
            $fees_amount_multiple = $request->input('fees_amount', []);
            $fees_discount_multiple = $request->input('fees_discount', []);
            $fees_installment = $request->input('installments', []);
            $deposit_via = $request->input('deposit_via', 2);

            $description = $request->input('description', '');  // description from request
            $date = $request->input('date', date('Y-m-d'));  // Default to current date if not provided

            // Extract class and section ID from class_section
            list($class_id, $section_id) = explode('_', $classSection);
            $school_id = session('school_id') ?? 0;

            $transId = getReceiptNo(1);



            // print_r($late_fees_record);die;

            // Handle other deposit methods if necessary
            $q = StudentEnvelope::with('installments', 'installmentCollection', 'feeAssignments', 'feeCollections');
                
            $q->where('student_envelopes.id', $student_id);
            $studentData = $q->first();

            if (!$studentData) {
                throw new \Exception('Student not found.');
            }

            // Get fees type for class and section
            $feesRepository = app(\App\Repositories\School\FeesRepository::class);
            $fees_type = $feesRepository->getFeesTypeByClass($class_id, $section_id);
            $InstallmentRepository = app(\App\Repositories\Backend\InstallmentRepository::class);
            $Installment = $InstallmentRepository->findSchoolByResource($school_id,true);

            // $this->getInstallmentWiseFeesType($studentData,$fees_installment);
            // die;
            $isInstallmentPayment = true;

            foreach ($fees_installment as $installmentId) 
            {

                $late_fees_record = LateFee::selectRaw('*,CASE WHEN due_date < CURDATE() THEN 1 ELSE 0 END as is_late,CASE WHEN due_date < CURDATE() THEN DATEDIFF(CURDATE(), due_date) ELSE 0 END as late_days')
                ->where('school_id', $school_id)
                ->when($class_id, function ($query, $class_id) {
                    $query->where('class_id', $class_id);
                })
                ->where('session_id', currentYear()->id)
                ->where('installment_id', $installmentId)
                ->first();

                $late_fee =0;
                
                if($late_fees_record)
                {
                    if($late_fees_record->is_late == 1)
                    {
                        $late_fee = $late_fees_record->late_days * $late_fees_record->late_fee;
                    }
                }

                $StudentAssignAmount = SetFeesInstallmentStudent::join('set_fees_amount_students','set_fees_amount_students.id','=','set_fees_installment_students.set_fees_amount_student_id')->where('set_fees_installment_students.installment_id',$installmentId)->where('set_fees_amount_students.student_id',$student_id)->get(['fees_id','set_fees_amount_students.amount as student_assign_amount','set_fees_installment_students.amount as student_installment_amount','set_fees_amount_students.late_fee as late_fee','set_fees_amount_students.discount as discount']);

                
                foreach ($StudentAssignAmount as $key => $AssignAmount) {
                        
                    $collectedAmount = $this->instModel->with('collectionFeesAmountStudent')->where('installment_id', $installmentId)->where('student_id',$student_id)
                        ->whereHas('collectionFeesAmountStudent', function($q) use ($AssignAmount) {
                            $q->where('fees_id', $AssignAmount->fees_id);
                        })->sum('amount');

                    $installmentAmount = $collectedAmount ? $AssignAmount->student_installment_amount - $collectedAmount : $AssignAmount->student_installment_amount;

                    $totalpay = ($installmentAmount - $AssignAmount->discount) + $late_fee;
                    // $totalpay = ($installmentAmount - $AssignAmount->discount) + $late_fee;

                    if($totalpay <= 0)
                    {
                        continue;
                    }

                    $db = new $this->model;
                    $db->student_id = $student_id;
                        $db->school_id = $school_id;
                    $db->transId = $transId;
                    $db->amount = $installmentAmount;
                    $db->discount = $AssignAmount->discount;
                    $db->fees_id = $AssignAmount->fees_id;
                    $db->late_fee = $late_fee;
                    $db->submit_date = $date;
                    $db->created_by = Auth::user()->id;
                    $db->paymentMode = $request->input('paymentMode', 1);
                    $db->description = $description;
                    if($db->save())
                    {
                        $inst_db = new $this->instModel;
                        $inst_db->collection_fees_id = $db->id;
                        $inst_db->installment_id = $installmentId;
                        $inst_db->student_id = $student_id;
                        $inst_db->school_id = $school_id;
                        $inst_db->amount = $installmentAmount;
                        $inst_db->late_fees = $late_fee;
                        $inst_db->discount = $AssignAmount->discount;
                        $inst_db->save(); 
                    }


                }
                    
            }

            // Commit the transaction
            DB::commit();
            return $transId;
    }


    //api
    public function savedFees($request)
    {
        $data = $request->input('payInstrument');

        $status = $data['responseDetails']['statusCode'] ?? null;

        $merchTxnId = $data['merchDetails']['merchTxnId'] ?? null;
        $gatewayTxnId = $data['payDetails']['atomTxnId'] ?? null;
        $amount = $data['payDetails']['amount'] ?? 0;

        $email = $data['custDetails']['custEmail'] ?? null;
        $mobile = $data['custDetails']['custMobile'] ?? null;

        if ($status !== 'OTS0000') {

            return ['status' => false,  'message' => 'Payment Failed'];

        }

        $exists = $this->model->where('transId', $gatewayTxnId)->exists();

        if ($exists) {
            return ['status' => false,  'message' => 'Payment already processed'];
        }

        $is_insert_record = false;

            // Fetch input data
        $session_id = $request->input('request_session_id', '') ?? 0;
        $student_id = $request->input('request_envelope_id');

        $class_id = $request->input('request_class_id', '0');
        $section_id = $request->input('request_section_id', '0');
        $school_id = $request->input('request_school_id', '0');
        $fees_amount_multiple = $amount;
        $fees_discount_multiple = $request->input('fees_discount', []);
        $fees_installment = $request->input('installments', []);
        $deposit_via = $request->input('deposit_via', 4);

        $description = $request->input('description', '');  // description from request
        $date = $request->input('date', date('Y-m-d'));  // Default to current date if not provided


        $transId = $gatewayTxnId;
         DB::beginTransaction();
        try {
            
            $q = StudentEnvelope::with('installments', 'installmentCollection', 'feeAssignments', 'feeCollections')
                ->join('students', 'student_envelopes.student_id', 'students.id')
                ->leftJoin('sessions', 'student_envelopes.session_id', 'sessions.id')
                ->select('student_envelopes.id', 'student_envelopes.student_id', 'students.name', 'students.father_name', 'students.sr_no_auto_start', 'students.roll_no', 'students.dob', 'students.mother_name', 'student_envelopes.class_id', 'student_envelopes.school_id', 'student_envelopes.section_id', 'student_envelopes.session_id as admission_year', 'sessions.name as session_name')
                ->where('students.registration_type', 'Admission');
            $q->where('student_envelopes.id', $student_id);
            $studentData = $q->first();

            if (!$studentData) {
                throw new \Exception('Student not found.');
            }

            // Get fees type for class and section
            $feesRepository = app(\App\Repositories\School\FeesRepository::class);
            $fees_type = $feesRepository->getFeesTypeByClass($class_id, $section_id);
            $InstallmentRepository = app(\App\Repositories\Backend\InstallmentRepository::class);
            $Installment = $InstallmentRepository->findSchoolByResource($school_id,true);

            $installmentsAssign = collect();
            if ($studentData->relationLoaded('installments')) {
                $installmentsAssign = $studentData
                    ->installments;
            }



            $feeAssignments = collect();
            if ($studentData->relationLoaded('feeAssignments')) {
                $feeAssignments = $studentData->feeAssignments->map(function ($assignment) use ($installmentsAssign) {
                    return [
                        'id' => $assignment->id,
                        // 'assignment' => $assignment,
                        'fees_id' => $assignment->fees_id,
                        'amount' => $assignment->amount,
                        'late_fee' => $assignment->late_fee,
                        'discount' => $assignment->discount,
                        'assignmentFeesInstallmentStudent' => collect($installmentsAssign)->where('set_fees_amount_student_id', $assignment->id),
                        'type' => 'assignment',
                    ];
                });
            }

            $feeCollections = collect();
            if ($studentData->relationLoaded('feeCollections')) {
                $feeCollections = $studentData->feeCollections->map(function ($collection) {
                    return [
                        'id' => $collection->id,
                        'fees_id' => $collection->fees_id,
                        'amount' => $collection->amount,
                        'discount' => $collection->discount,
                        'late_fee' => $collection->late_fee,
                        'collectionFeesInstallmentStudent' => $collection->collectionFeesInstallmentStudent,
                        'type' => 'collection',
                    ];
                });
            }
            $installment_ids = $fees_installment ?? [];
            $is_installment = $deposit_via == 1;

            foreach ($fees_type as $item) {
                $fees_id = $item->feestype->id;
                $type_of_fees_type = $item->type_of_fees_type;
                $feesName = $item->feestype->name ?? '';

                $amount = floatval($fees_amount_multiple);
                // $amount = floatval($fees_amount_multiple[$fees_id] ?? 0);
                // if ($amount == 0 && $is_installment) {
                //     continue;  // Nothing to save
                // }

                $assignmentsForFees = $feeAssignments->where('fees_id', $fees_id);
                $totalAssigned = $assignmentsForFees->sum('amount');
                $totalDiscount = $assignmentsForFees->sum('discount');

                // Process fee collections (for the current fees_id)
                $collectionsForFees = $feeCollections->filter(function ($collection) use ($fees_id) {
                    return $collection['fees_id'] == $fees_id;
                });

                if ($totalAssigned == 0) {
                    continue;
                }
                if ($totalAssigned - $totalDiscount <= 0) {
                    continue;
                }

                if ($is_installment) {
                    $amount_discount = $amount + $totalDiscount;
                    // Validate against due amount
                    if (($amount_discount) > ($totalAssigned)) {
                        throw new \Exception("Total of amount + discount for '{$feesName}' exceeds remaining fees (Due: " . ($totalAssigned - $totalDiscount) . ', Given: ' . ($amount_discount) . ').');
                    }
                } else {
                    $amount = 0;
                    $amount_discount = $totalDiscount;
                }

                if ($type_of_fees_type == 1) {
                    $assignInst = $assignmentsForFees->flatMap(function ($assignment) {
                        return $assignment['assignmentFeesInstallmentStudent'];
                    })->toArray();

                    $collectInstallment = $collectionsForFees->flatMap(function ($collection) {
                        return $collection['collectionFeesInstallmentStudent'];
                    })->toArray();

                    $totalDue = 0;
                    $enteredAmount = floatval($amount);  // Amount entered for this fees type
                    $totalDiscountAssigned = $totalDiscount;
                    $totalDiscountUsed = collect($collectInstallment)->sum('discount');
                    $totalCollection = collect($collectInstallment)->sum('amount');
                    $parentDiscountRemaining = $totalDiscountAssigned - $totalDiscountUsed;  // Parent discount

                    $pendingTotal = ($totalAssigned - $totalDiscount) - ($totalCollection - $totalDiscountUsed);
                    $pendingTotalCollect = ($totalAssigned - $totalDiscount) - $totalCollection;

                    if ($enteredAmount > $pendingTotalCollect && $is_installment) {
                        throw new \Exception(
                            "Entered amount for '{$feeTypeName}' is too high. Maximum pending amount is ₹{$pendingTotalCollect}."
                        );
                    }

                    if ($pendingTotalCollect <= 0) {
                        continue;
                    }

                    if (!$is_installment) {
                        $enteredAmount = $pendingTotalCollect;
                    }

                    $db = new $this->model;
                    $db->student_id = $student_id;
                    $db->transId = $transId;
                    $db->amount = 0;  // Initially 0, update after allocation
                    $db->discount = 0;  // Initially 0, update after allocation
                    $db->created_by = Auth::user()->id;
                    $db->submit_date = $date;
                    $db->fees_id = $fees_id;
                    $db->paymentMode = 4;
                    $db->description = $description;
                    if ($db->save()) {
                        // $is_insert_record = true;
                    }

                    $totalPaidFee = 0;
                    $totalPaidDiscount = 0;

                    $installmentOrder = collect($Installment)
                        ->pluck('installment_id')
                        ->toArray();

                    $discountMap = $this->mapInstallmentDiscountFromLast(
                        $installmentOrder,
                        $assignInst,
                        $collectInstallment,
                        $totalDiscountAssigned
                    );

                    foreach ($Installment as $inst) {
                        $installmentId = $inst['installment_id'];
                        if (!in_array($installmentId, $installment_ids)) {
                            continue;
                        }
                        // Assigned installment amount
                        $instAssign = collect($assignInst)
                            ->where('installment_id', $installmentId)
                            ->first();
                        $assign_inst_amount = $instAssign['amount'] ?? 0;
                        // Skip installment if nothing is assigned
                        if ($assign_inst_amount <= 0) {
                            continue;  // move to next installment
                        }

                        // Collection for this installment
                        $instCollection = collect($collectInstallment)
                            ->where('installment_id', $installmentId);

                        $paid_amount = $instCollection->sum('amount') ?? 0;
                        $used_discount = $instCollection->sum('discount') ?? 0;

                        // Remaining due for this installment
                        $due = max(0, $assign_inst_amount - ($paid_amount + $used_discount));

                        if ($due <= 0) {
                            continue;
                        }

                        // 👇 YAHI PAR
                        $discountApplied = $discountMap[$installmentId] ?? 0;

                        // Discount due se zyada nahi ho sakta
                        $discountApplied = min($discountApplied, $due);

                        // Due after discount
                        $due -= $discountApplied;

                        // Allocate entered amount to this installment
                        $allocatable = min($due, $enteredAmount);
                        $enteredAmount -= $allocatable;

                        if ($allocatable > 0 || $discountApplied > 0) {
                            $inst_db = new $this->instModel;
                            $inst_db->collection_fees_id = $db->id;
                            $inst_db->installment_id = $installmentId;
                            $inst_db->student_id = $student_id;
                            $inst_db->amount = $allocatable;
                            $inst_db->late_fees = 0;
                            $inst_db->discount = $discountApplied;
                            $inst_db->save();
                            $totalPaidFee += $allocatable;
                            $totalPaidDiscount += $discountApplied;
                        }

                        // Stop if entered amount fully allocated
                        if ($enteredAmount <= 0) {
                            break;
                        }
                    }

                    // Overpayment check
                    if ($enteredAmount > 0 && $is_installment) {
                        throw new \Exception(
                            "Entered amount for '{$feesName}' is too high. After settling all installments, ₹{$enteredAmount} remains unallocated."
                        );
                    }
                    $db->amount = floatval($totalPaidFee);
                    $db->discount = floatval($totalPaidDiscount);
                    $db->save();

                    if($totalPaidFee >0 || $totalPaidDiscount > 0){
                        $is_insert_record = true;
                        }


                } else if ($is_installment) {
                    $collectionsForFees = $feeCollections->where('fees_id', $fees_id);
                    $totalCollected = $collectionsForFees->sum('amount');
                    $totalCollectedDiscount = $collectionsForFees->sum('discount');

                    $remainingFee = max(0, ($totalAssigned - $totalDiscount) - $totalCollected);
                    if ($amount > $remainingFee) {
                        throw new \Exception(
                            "Entered amount is greater than the remaining fee for '{$feesName}'.
                                Assigned: {$totalAssigned},
                                Collected: {$totalCollected},
                                Discount: {$totalDiscount},
                                Remaining: {$remainingFee}."
                        );
                    } else {
                        $remainingDiscount = max(0, $totalDiscount - $totalCollectedDiscount);

                        $db = new $this->model;  // Assuming $this->model points to the correct model

                        // Add necessary fields to the model
                        $db->student_id = $student_id;
                        $db->transId = $transId;
                        $db->amount = floatval($amount);
                        $db->discount = floatval($remainingDiscount);
                        $db->created_by = Auth::user()->id;
                        $db->submit_date = $date;
                        $db->fees_id = $fees_id;
                        $db->payment_json = json_encode($data);
                        $db->paymentMode = 4;  // default 1=>cash,2=>cheque,3=>upi,4=>online_transfer
                        // Add the description (if any)
                        $db->description = $description;
                        // Save the fee record to the database
                        if ($db->save() && $amount > 0) {
                            $is_insert_record = true;
                        }
                    }
                }
            }

            // Commit the transaction
            DB::commit();
            return ['status' => true, 'message' => 'Fees saved successfully.', 'redirect' => $is_insert_record ? route('fees-collection.generateReceipt', ['id' => $transId]) : ''];

        } catch (Exception $e) {
            DB::rollBack();
            return ['status' => false, 'msg_error' => $e, 'message' => 'Fees not saved. ' . $e->getMessage()];
        }

         

    }

    /**
     * Map discount installment-wise (from LAST installment)
     *
     * @param array $installmentsOrder   // ordered installment IDs (master sequence)
     * @param array $assignedInstallments // assignment installment rows
     * @param array $collectedInstallments // collection installment rows
     * @param float $totalDiscount       // total discount assigned on fee
     *
     * @return array [installment_id => discount]
     */
    public function mapInstallmentDiscountFromLast(
        array $installmentsOrder,
        array $assignedInstallments,
        array $collectedInstallments,
        float $totalDiscount
    ): array {
        $discountMap = [];

        // Already used discount
        $usedDiscount = collect($collectedInstallments)->sum('discount');
        $remainingDiscount = max(0, $totalDiscount - $usedDiscount);

        if ($remainingDiscount <= 0) {
            return [];
        }

        // Reverse = last installment first
        foreach (array_reverse($installmentsOrder) as $instId) {
            if ($remainingDiscount <= 0) {
                break;
            }

            // Assigned amount for this installment
            $assigned = collect($assignedInstallments)
                ->where('installment_id', $instId)
                ->sum('amount');

            if ($assigned <= 0) {
                continue;
            }

            // Already paid + discount
            $paidAmount = collect($collectedInstallments)
                ->where('installment_id', $instId)
                ->sum('amount');

            $usedInstDiscount = collect($collectedInstallments)
                ->where('installment_id', $instId)
                ->sum('discount');

            // Actual due
            $due = max(0, $assigned - ($paidAmount + $usedInstDiscount));

            if ($due <= 0) {
                continue;
            }

            // Apply discount
            $apply = min($due, $remainingDiscount);

            $discountMap[$instId] = $apply;
            $remainingDiscount -= $apply;
        }

        return $discountMap;
    }

    private function getStudentAmountDetails($request)
    {
        try {
            $session_id = session('session_id') ?? $request->input('session_id', 0);
            // $session_id = $request->input('session_id', 2);
            $classSection = $request->input('id', 0);
            list($class_id, $section_id) = explode('_', $classSection);
            $school_id = session('school_id') ?? 0;
            $student_id = $request->student_id;
            $getStudentAmount = $this->getStudentAmount(['student_id' => $student_id]);
            $getCollectStudentAmount = $this->getCollectStudentAmount(['student_id' => $student_id]);

            $feesRepository = app(\App\Repositories\School\FeesRepository::class);
            $fees_type = $feesRepository->getFeesTypeByClass($class_id, $section_id);

            $installmentRepository = app(\App\Repositories\Backend\InstallmentRepository::class);
            $fees_type = $installmentRepository->findSchoolByResource($school_id);

            $fees_type_transformed = $fees_type->map(function ($item) use ($getCollectStudentAmount, $getStudentAmount) {
                $id = $item->feestype->id;
                $name = @$item->feestype->name ?? '';
                $fees_student = floatval($getStudentAmount->where('fees_id', $id)->sum('amount'));
                $fees_collect = floatval($getCollectStudentAmount->where('fees_id', $id)->sum('amount'));
                $fees_collect = $fees_collect + floatval($getCollectStudentAmount->where('fees_id', $id)->sum('discount'));

                $remaining_fees = $fees_student - ($fees_collect);

                return [
                    'id' => $id,
                    'fees_type_assign_school_id' => $item->fees_type_assign_school_id,
                    'school_id' => $item->school_id,
                    'class_id' => $item->class_id,
                    'section_id' => $item->section_id,
                    'type_of_fees_type' => $item->type_of_fees_type,
                    'Fees_Type' => $name,
                    'Total' => $fees_student,
                    'Deposit' => $fees_collect,
                    'Due' => $remaining_fees,
                    'Pay_Amount' => 0,
                    'Discount' => 0
                ];
            });
            return $fees_type_transformed->toArray();
        } catch (Exception $e) {
            return [];
        }
    }

    function getClassByStudent($request)
    {
        try {
            $session_id = session('session_id') ?? $request->input('session', 0);
            $classSection = $request->input('id', 0);
            list($class_id, $section_id) = explode('_', $classSection);
            $school_id = session('school_id') ?? 0;
            $data['class_id'] = (int) $class_id;
            $data['section_id'] = (int) $section_id;
            $data['school_id'] = $school_id;
            $data['session_id'] = $session_id;
            // ->where('admission_year', $session_id)

            $data['Students'] = StudentEnvelope::join('students', 'student_envelopes.student_id', 'students.id')->select('student_envelopes.id', 'student_envelopes.student_id', 'students.name', 'students.father_name')->where('student_envelopes.school_id', $school_id)->where('student_envelopes.section_id', $section_id)->where('student_envelopes.class_id', $class_id)->where('student_envelopes.session_id', $session_id)->where('students.registration_type', 'Admission')->orderBy('name', 'asc')->get();
            return ['status' => true, 'message' => 'Data found', 'data' => $data];
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Something went wrong', 'data' => []];
        }
    }

    function getStudentByAmount($request)
    {
        try {
            $session_id = session('session_id') ?? $request->input('session_id', 0);
            $classSection = $request->input('id', 0);
            list($class_id, $section_id) = explode('_', $classSection);
            $school_id = session('school_id') ?? 0;
            $student_id = $request->student_id;

            $getStudentAmount = $this->getStudentAmount(['student_id' => $student_id]);
            $getCollectStudentAmount = $this->getCollectStudentAmount(['student_id' => $student_id]);

            $feesRepository = app(\App\Repositories\School\FeesRepository::class);
            $fees_type = $feesRepository->getFeesTypeByClass($class_id, $section_id);

            $fees_type_transformed = $fees_type->map(function ($item) use ($getCollectStudentAmount, $getStudentAmount) {
                $id = $item->feestype->id;
                $name = @$item->feestype->name ?? '';
                $fees_student = $getStudentAmount->where('fees_id', $id)->sum('amount');
                $fees_collect = $getCollectStudentAmount->where('fees_id', $id)->sum('amount');
                $remaining_fees = $fees_student - $fees_collect;
                if ($name) {
                    $name .= " ($remaining_fees)";
                }
                return [
                    'id' => $id,
                    'fees_type_assign_school_id' => $item->fees_type_assign_school_id,
                    'school_id' => $item->school_id,
                    'class_id' => $item->class_id,
                    'section_id' => $item->section_id,
                    'type_of_fees_type' => $item->type_of_fees_type,
                    'name' => $name,
                ];
            });
            $fees_type_array = $fees_type_transformed->toArray();

            $remaining_amount = $getStudentAmount->sum('amount') - $getCollectStudentAmount->sum('amount');

            return ['status' => true, 'message' => '', 'data' => ($remaining_amount ?? 0), 'fees_type_array' => $fees_type_array];
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Something went wrong', 'data' => 0];
        }
    }

    function getStudentByAmountNew($request, $is_api = false)
    {
        try {
            if ($is_api) {
                $session_id = $request['session_id'];
                $class_id = $request['class_id'];
                $section_id = $request['section_id'];
                $student_id = $request['student_id'];
                $school_id = $request['school_id'];

            } else {
                $session_id = session('session_id') ?? $request->input('session_id', 0);
                $classSection = $request->input('id', '0_0');
                list($class_id, $section_id) = explode('_', $classSection);
                $school_id = session('school_id') ?? 0;
                $student_id = $request->student_id;
            }

            // $student_id = 132;
            // $class_id = 4;
            // $section_id = 6;

            $InstallmentRepository = app(\App\Repositories\Backend\InstallmentRepository::class);
            $Installment = $InstallmentRepository->findSchoolByResource($school_id);
            $late_fees_record = LateFee::selectRaw('*,CASE WHEN due_date < CURDATE() THEN 1 ELSE 0 END as is_late,CASE WHEN due_date < CURDATE() THEN DATEDIFF(CURDATE(), due_date) ELSE 0 END as late_days')
                ->where('school_id', $school_id)
                ->when($class_id, function ($query, $class_id) {
                    $query->where('class_id', $class_id);
                })
                ->where('session_id', $session_id)
                ->get();

            $q = StudentEnvelope::with('feeAssignments', 'feeCollections', 'formalFeeCollections', 'installments', 'installmentCollection')
                ->join('students', 'student_envelopes.student_id', 'students.id')
                ->leftJoin('sessions', 'student_envelopes.session_id', 'sessions.id')
                ->select('student_envelopes.id', 'student_envelopes.student_id', 'students.name', 'students.father_name', 'students.sr_no_auto_start', 'students.roll_no', 'students.dob', 'students.mother_name', 'student_envelopes.class_id', 'student_envelopes.school_id', 'student_envelopes.section_id', 'student_envelopes.session_id as admission_year', 'sessions.name as session_name')
                ->where('student_envelopes.school_id', $school_id)
                ->where('student_envelopes.session_id', $session_id)
                ->where('students.registration_type', 'Admission');
            if ($student_id) {
                $q->where('student_envelopes.id', $student_id);
            } else {
                $q->where('student_envelopes.section_id', $section_id)->where('student_envelopes.class_id', $class_id);
            }
            
            
            return collect(FeesCollectView::collection($q->cursor()))->map(function ($item) use ($Installment, $late_fees_record) {
                $item->additional(['Installment' => $Installment, 'late_fees_record' => $late_fees_record]);
                return $item;
            })->first();
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Something went wrong', 'data' => 0];
        }
    }

    function getStudentAmount($where = [], $sumFlag = false)
    {
        $query = SetFeesAmountStudent::with('setFeesInstallmentStudent')->where($where);

        if ($sumFlag) {
            return $query->sum('amount');
        }

        return $query->get();
    }

    function getCollectStudentAmount($where, $sumFlag = false)
    {
        $query = CollectionFeesAmountStudent::where($where);

        if ($sumFlag) {
            return $query->sum('amount');
        }

        return $query->get();
    }

    function getSearchByStudent()
    {
        $session_id = session('session_id') ?? $request->input('session_id', 0);
        $school_id = session('school_id') ?? 0;
        $search = request()->query('term') ?? null;
        $data = [];
        if ($search) {
            // ->where('section_id', $section_id)
            // $data = Student::with(['class', 'section', 'session'])->select('id', 'sr_no_auto_start', 'name', 'father_name', 'mother_name', 'class_id', 'section_id', 'admission_year', 'roll_no')->where('school_id', $school_id)->whereNotNull('admission_year')->where('registration_type', 'Admission')->when($search, function ($query, $search) {
            //     $query->where(function ($q) use ($search) {
            //         $q->where('name', 'like', "%{$search}%");
            //         $q->orWhere('sr_no_auto_start', 'like', "%{$search}%");
            //         $q->orWhere('roll_no', 'like', "%{$search}%");
            //     });
            // })->orderBy('name', 'asc')->take(30)->get();
            $data = StudentEnvelope::join('students', 'student_envelopes.student_id', 'students.id')
                ->leftJoin('sessions', 'student_envelopes.session_id', 'sessions.id')
                ->leftJoin('section_assign_schools', 'section_assign_schools.id', '=', 'student_envelopes.section_id')
                ->leftJoin('classes', 'classes.id', '=', 'student_envelopes.class_id')
                ->select(
                    'student_envelopes.id',
                    'student_envelopes.student_id',
                    'students.name',
                    'students.father_name',
                    'students.mother_name',
                    'student_envelopes.school_id',
                    'student_envelopes.section_id',
                    'student_envelopes.class_id',
                    DB::raw("CONCAT(student_envelopes.class_id, '_', student_envelopes.section_id) as class_section_id"),
                    'student_envelopes.session_id',
                    'students.dob',
                    'students.roll_no',
                    'students.sr_no_auto_start as sr_number',
                    'students.contact_no',
                    'sessions.name as session',
                    DB::raw("COALESCE(
        NULLIF(classes.name, ''),
        NULLIF(classes.ordinal_name, ''),
        NULLIF(classes.roman_name, ''),
        NULLIF(classes.cardinal_name, '')
    ) AS class_name"),
                    'section_assign_schools.name as section'
                )
                ->where('student_envelopes.school_id', $school_id)
                // ->where('student_envelopes.session_id', $session_id)
                // ->whereNotNull('students.admission_year')
                ->where('students.registration_type', 'Admission')
                ->when($search, function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('students.name', 'like', "%{$search}%");
                        $q->orWhere('students.sr_no_auto_start', 'like', "%{$search}%");
                        // $q->orWhere('students.roll_no', 'like', "%{$search}%");
                        $q->orWhere('students.father_name', 'like', "%{$search}%");
                    });
                })
                ->orderBy('students.name', 'asc')
                ->take(30)
                ->get();

            $data = collect($data)->map(function ($data) {
                return [
                    'id' => $data->id,
                    'sr_number' => $data->sr_number,
                    'father_name' => $data->father_name,
                    'name' => $data->name,
                    'class_id' => $data->class_id,
                    'section_id' => $data->section_id ?? 0,
                    'class_section_id' => $data->class_id . '_' . ($data->section_id ? $data->section_id : 0),
                    'class_name' => optional($data->class)->name ?? '',
                    'class_name' => $data->class_name ?? '',
                    'session' => $data->session ?? '',
                    'session_id' => $data->session_id ?? '',
                    'section' => optional($data->section)->name ?? '',
                    'section' => $data->section ?? '',
                    'mother_name' => $data->mother_name
                ];
            });
        }
        return ['status' => true, 'message' => 'list', 'list' => $data];
    }

    public function feeReport($request)
    {
        // Total Fees (same)
        $fees = DB::table('set_fees_amount_students')
            ->select('student_id', DB::raw('SUM(amount) as total_fees'))
            ->whereNull('deleted_at')
            ->groupBy('student_id');

        // Payments
        $payments = DB::table('collection_fees_amount_students')
            ->select(
                'student_id',
                DB::raw('SUM(amount) as total_paid'),
                DB::raw('SUM(discount) as total_discount')
            )
            ->whereNull('deleted_at');

        // If date mode, filter inside subquery
        if ($request->mode == 'date' && !empty($request->date)) {
            $payments->whereDate('submit_date', $request->date);
        }

        $payments->groupBy('student_id');

        $report = DB::table('student_envelopes as s')->whereNull('std.deleted_at')->where('std.registration_type','Admission')
            ->join('students as std','std.id','=','s.student_id')
            ->join('classes as cls','cls.id','=','s.class_id')
            ->join('section_assign_schools as sec','sec.id','=','s.section_id')
            ->leftJoinSub($fees, 'f', 'f.student_id', '=', 's.id')
            ->leftJoinSub($payments, 'p', 'p.student_id', '=', 's.id')
            ->selectRaw("
                s.id,
                s.class_id,
                s.section_id,
                std.name,
                cls.name as class_name,
                sec.name as sec_name,
                std.sr_no_auto_start,
                COALESCE(f.total_fees,0) as total_fees,
                COALESCE(p.total_paid,0) as total_paid,
                COALESCE(p.total_discount,0) as total_discount,
                (COALESCE(f.total_fees,0) - 
                (COALESCE(p.total_paid,0) + COALESCE(p.total_discount,0))) 
                as total_pending
            ");

        if ($request->mode == 'date') {
            $report->whereNotNull('p.student_id');
        }

        return $report;
    }
}
