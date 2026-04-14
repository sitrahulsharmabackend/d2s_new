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
            ->joinSub(
                DB::table('collection_fees_amount_students')
                    ->select('student_id', DB::raw('SUM(amount) as total_collect_amount'), DB::raw('SUM(discount) as total_collect_discount'))
                    ->groupBy('student_id'),
                'cfa',
                function ($join) {
                    $join->on('student_envelopes.id', '=', 'cfa.student_id');
                }
            )
            ->leftJoinSub(
                DB::table('set_fees_amount_students')
                    ->select('student_id', DB::raw('SUM(amount) as total_set_amount'))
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

    public function create($request)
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
                if ($amount == 0 && $is_installment) {
                    continue;  // Nothing to save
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
                ->where('class_id', $class_id)
                ->where('session_id', $session_id)
                ->get();

            $q = StudentEnvelope::with('feeAssignments', 'feeCollections', 'installments', 'installmentCollection')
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
                ->whereNotNull('students.admission_year')
                ->where('students.registration_type', 'Admission')
                ->when($search, function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('students.name', 'like', "%{$search}%");
                        $q->orWhere('students.sr_no_auto_start', 'like', "%{$search}%");
                        $q->orWhere('students.roll_no', 'like', "%{$search}%");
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
                    'session' => $data->session ?? '',
                    'session_id' => $data->session_id ?? '',
                    'section' => optional($data->section)->name ?? '',
                    'mother_name' => $data->mother_name
                ];
            });
        }
        return ['status' => true, 'message' => 'list', 'list' => $data];
    }
}
