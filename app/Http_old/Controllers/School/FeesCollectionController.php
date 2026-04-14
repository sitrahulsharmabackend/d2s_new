<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Repositories\School\{FeesCollectionRepositry};
use Illuminate\Http\Request;
use App\Http\Requests\School\FeesRequest;

use Illuminate\Support\Facades\Auth;

class FeesCollectionController extends Controller
{
    private $FeesCollectionRepositry;
    public $data = [];

    public function __construct(FeesCollectionRepositry $FeesCollectionRepositry)
    {
        $this->FeesCollectionRepositry = $FeesCollectionRepositry;
        $this->data['title'] = 'Fees Collection';
        $this->data['headerelements'] = ['js' => array(
            'js/fees-collection.js',
        )];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $Result = $this->FeesCollectionRepositry->dataTable($request);
            $totalRecords = $this->FeesCollectionRepositry->allcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $Result->get()->map(function ($Result, $index) {
                    $collect_amount = $Result->collect_amount ?? 0;
                    $collect_discount = $Result->collect_discount ?? 0;
                    $collect_amount = $collect_amount + $collect_discount;
                    return [
                        'student_id' => $index + 1,
                        'name' => $Result->name . " ($Result->father_name)",
                        'class' => $Result->class_name .(!empty($Result->section_name) ? " ($Result->section_name)" : ''),
                        'student_amount' => $Result->student_amount ?? 0,
                        'collect_amount' => $collect_amount,
                        'pending_amount' => ($Result->student_amount ?? 0) - ($collect_amount ?? 0),
                    ];
                }),
            ]);
        }
        
        $this->data['assign_class'] = getSchoolByClassSection(session('school_id'));
        return view('school.feesCollection.index', $this->data);
    }

    // Store a newly created
    public function store(FeesRequest $request)
    {
        // return response()->json($request->all());

        $db = $this->FeesCollectionRepositry->create($request);
        return response()->json($db);
    }

    public function classByStudent(Request $request)
    {
        $db = $this->FeesCollectionRepositry->getClassByStudent($request);
        return response()->json($db);
    }

     public function searchByStudent(Request $request)
    {
        $db = $this->FeesCollectionRepositry->getSearchByStudent($request);
        return response()->json($db);
    }

    public function studentByAmount(Request $request)
    {
        // $db = $this->FeesCollectionRepositry->getStudentByAmount($request);
        $db = $this->FeesCollectionRepositry->getStudentByAmountNew($request);
        return response()->json($db);
    }
}
