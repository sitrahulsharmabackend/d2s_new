<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SectionRequest;
use App\Repositories\Backend\{SectionRepository, SchoolRepository};
use Carbon\Carbon;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    protected $schoolRepository;
    protected $SectionRepository;
    public $data = [];

    public function __construct(SectionRepository $SectionRepository, SchoolRepository $schoolRepository)
    {
        $this->schoolRepository = $schoolRepository;
        $this->SectionRepository = $SectionRepository;
        $this->data['title'] = 'Section';
        $this->data['headerelements'] = [
            'js' => array(
                'js/form-common.js','js/modal-handler.js','js/section.js'
            ),
        ];
        $this->data['page_setting']['name'] = 'Section';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Section', 'url' => route('section.index')];
        $this->data['School'] = $this->schoolRepository->allActive();
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
           return $this->SectionRepository->dataTable($request);

        }

        return view('backend.section.index', $this->data);
    }

    public function assignIndex(Request $request)
    {
        if ($request->ajax()) {
            $class = $this->SectionRepository->assignDataTable($request);
            $totalRecords = $this->SectionRepository->assignAllcount();

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $class->get()->map(function ($class, $i) {
                    $isEmpty = function ($value) {
                        return is_null($value) || trim($value) === '';
                    };

                    $class_name = $class->classes;
                    // Set name using the specified order, checking for null/empty/whitespace
                    $name = !$isEmpty($class_name->name)
                        ? $class_name->name
                        : (!$isEmpty($class_name->ordinal_name)
                            ? $class_name->ordinal_name
                            : (!$isEmpty($class_name->roman_name)
                                ? $class_name->roman_name
                                : (!$isEmpty($class_name->cardinal_name) ? $class_name->cardinal_name : '')));

                    return [
                        'id' => $i + 1,
                        'class_name' => $name,
                        'name' => $class->name,
                    ];
                }),
            ]);
        }

        return view('school.section.index', $this->data);
    }

    // Store a newly created section
    public function store(SectionRequest $request)
    {
        $db = $this->SectionRepository->create($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'section added successfully!']);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show details of a single school
    public function show(School $school)
    {
        return view('section.show', compact('school'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->SectionRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Section status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $data['id'] = $id;
        $data['title'] = 'Edit section';
        $data['row'] = $this->SectionRepository->find($id);
                return response()->json(['status' => true, 'data' => $data]);

    }

    // Update an existing school
    public function update(SectionRequest $request, $id)
    {
        $db = $this->SectionRepository->update($id, $request);
        if ($db) {
             return response()->json(['status' => true, 'msg' => 'Section updated successfully!']);
        }
        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->SectionRepository->delete($id)) {
               return response()->json(['status' => true, 'msg' => 'Section updated successfully!']);
        }
        return response()->json(['status' => false, 'msg' => 'Something went wrong!']);
    }

    // Assign a school
    public function assign(Request $request)
    {
        // return response()->json(['status'=>true,'message'=> 'Section Assigned successfully.','data'=>$request->all()]);
        $db = $this->SectionRepository->assign($request);

        if ($db) {
            return response()->json(['status' => true, 'message' => 'Section Assigned successfully.', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'message' => 'Something went wrong.', 'data' => $db]);
        }
    }

    public function sectionBySchool(Request $request)
    {
        $res = [];
        $res['Classes'] = $this->SectionRepository->findClassBy($request->id);
        $res['ClassesData'] = $this->SectionRepository->findSectionBy($request->id);
        return response()->json(['status' => true, 'msg' => 'data found', 'data' => $res]);
    }

    public function schoolByClass(Request $request)
    {
        $class = [];
        if ($request->id) {
            $class = $this->SectionRepository->findSectionBy($request->school_id, $request->id);
        }
        return response()->json(['status' => 'html-generate', 'msg' => '', 'data' => $class]);
    }
}
