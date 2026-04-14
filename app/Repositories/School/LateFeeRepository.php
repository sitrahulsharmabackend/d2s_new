<?php
namespace App\Repositories\School;

use App\Http\Resources\InstallmentResource;
use App\Models\{FeesType, LateFee, FeesTypeAssignSchool, Installment, StudentEnvelope, InstallmentAssignSchool, SetFeesTypeClass, SetFeesAmountClass, SetFeesInstallmentClass, Student, SetFeesAmountStudent, SetFeesInstallmentStudent, ClassAssignSchool};
use App\Repositories\Backend\{InstallmentRepository};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use DB;

class LateFeeRepository
{
    protected $model;
    protected $InstallmentRepository;

    public function __construct(LateFee $model, InstallmentRepository $InstallmentRepository)
    {
        $this->model = $model;
        $this->InstallmentRepository = $InstallmentRepository;
    }

    public function dataTable($request)
    {
        $start = $request->start;  // The offset from DataTable
        $length = $request->length;  // The number of records to return

        $query = $this->BaseQuery(1);

        $query->groupBy(
            'late_fees.class_id',
            'classes.name',
            'classes.ordinal_name',
            'classes.roman_name',
            'classes.cardinal_name'
        );
        return $query;
    }

    function BaseQuery($type = 2)
    {
        $school_id = session('school_id') ?? 0;
        $session_id = session('session_id') ?? 0;
        $query = $this->model->query();

        if ($type == 1) {
           $query->select(
            'late_fees.class_id',
            DB::raw("COALESCE(
                NULLIF(classes.name, ''),
                NULLIF(classes.ordinal_name, ''),
                NULLIF(classes.roman_name, ''),
                NULLIF(classes.cardinal_name, '')
            ) AS class_name"),
            // Format: installmentId:due_date:late_fee
            DB::raw("GROUP_CONCAT(CONCAT(late_fees.installment_id, ':', DATE_FORMAT(late_fees.due_date,'%Y-%m-%d'), ':', late_fees.late_fee) ORDER BY late_fees.installment_id) as installment_data")
           );
        } else {
            $query->select(
                'late_fees.*',
                DB::raw("
        COALESCE(
            NULLIF(classes.name, ''),
            NULLIF(classes.ordinal_name, ''),
            NULLIF(classes.roman_name, ''),
            NULLIF(classes.cardinal_name, '')
        ) AS class_name
    ")
            );
        }

        $query->join('classes', 'classes.id', '=', 'late_fees.class_id');

        $query->where('late_fees.session_id', $session_id);
        $query->where('late_fees.school_id', $school_id);
        return $query;
    }

    function classByInstallments($request)
    {
        $class_id = $request->id;
        $query = $this->BaseQuery();
        $query->where('late_fees.class_id', $class_id);
        $res = $query->get();
        $installment_data = $this->InstallmentRepository->findSchoolByResource(session('school_id'));
        $data = ['class_id' => $class_id, 'response' => $res, 'installment_data' => $installment_data];

        $html = \View::make('school.late-fees.tr', $data)->render();
        return [
            'status' => true,
            'html' => $html
        ];
        // return
    }

    public function store($request)
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            foreach ($validated['due_date'] as $classId => $installments) {
                foreach ($installments as $installmentId => $dueDate) {
                    $lateFee = $validated['late_fee'][$classId][$installmentId] ?? 0;

                    LateFee::updateOrCreate(
                        [
                            'class_id' => $classId,
                            'installment_id' => $installmentId,
                            'school_id' => session('school_id'),
                            'session_id' => session('session_id'),
                        ],
                        [
                            'due_date' => $dueDate,
                            'late_fee' => $lateFee,
                        ]
                    );
                }
            }

            DB::commit();

            return [
                'status' => true,
                'message' => 'Set assigned successfully',
            ];
        } catch (Exception $e) {
            DB::rollBack();

            // Optional: log the error for debugging
            \Log::error('LateFee Store Error: ' . $e->getMessage());

            return [
                'status' => false,
                'message' => 'Something went wrong.',
            ];
        }
    }
}
