<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\ExamSyllabusRequest;
use App\Model\NoticeBoardTemplate;
use App\Repositories\School\{ExamSyllabusRepositry};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ExamSyllabusController extends Controller
{
    protected $ExamSyllabusRepositry;
    public $data = [];

    public function __construct(ExamSyllabusRepositry $ExamSyllabusRepositry)
    {
        $this->ExamSyllabusRepositry = $ExamSyllabusRepositry;
        $this->data['title'] = 'Exam Syllabus';
        $this->data['headerelements'] = array(
            'css' => array('css/select2.min.css'),
            'js' => array('js/select2.min.js', 'js/ckeditor/ckeditor.js', 'js/ckeditor/samples/js/sample.js',
                'js/exam-syllabus.js'),
        );
        $school = session('school_id');
        $this->data['assign_class'] = getSchoolByClassSection($school);
        $this->data['page_setting']['name'] = 'Exam Syllabus';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Exam Management', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Exam Syllabus', 'url' => route('exam-syllabus.index')];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->ExamSyllabusRepositry->dataTable($request);
            return DataTables::of($query)
                ->addIndexColumn()  // Automatically adds DT_RowIndex
                ->addColumn('class_name', function ($row) {
                    return getSchoolByClassSectionName($row->class_id,$row->section_id);
                })
                ->addColumn('status', function ($row) {
                    $cls = $row->status == 1 ? 'success' : 'danger';
                    $status = $row->status == 1 ? 'Active' : 'Inactive';

                    return '<a href="javascript:void(0);" id="status-update"
                            data-id="' . $row->id . '"
                            data-action="' . route('exam-syllabus.status') . '">
                            <span class="badge badge-' . $cls . '">' . $status . '</span>
                        </a>';
                })
                ->addColumn('action', function ($row) {
                    $edit = '<button type="button" data-ajax-url="'.route('exam-syllabus.edit', $row->id) .'" class="btn btn-info btn-sm open-modal" data-module="exam-syllabus" data-id="' . $row->id . '">
    <i class="fas fa-edit"></i>
</button>';
                    $delete = '<form action="' . route('exam-syllabus.destroy', $row->id) . '" method="POST" style="display:inline;">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                        </form>';
                    return $edit . ' ' . $delete;
                })
                ->rawColumns(['status', 'action', 'class_name'])  // Let HTML render properly
                ->make(true);
        }

        return view('school.exam-syllabus.index', $this->data);
    }

    public function create()
    {

        return view('school.exam-syllabus.form', $this->data);
    }

    public function store(ExamSyllabusRequest $request)
    {
        $db = $this->ExamSyllabusRepositry->create($request);
        return response()->json($db);
    }

    public function show(NoticeBoardTemplate $NoticeBoardTemplate)
    {
        return view('school.exam-syllabus.index');
    }

    public function updateStatus(Request $request)
    {
        $db = $this->ExamSyllabusRepositry->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit Notice Board Templates';
        $this->data['row'] = $this->ExamSyllabusRepositry->find($id);
        return view('school.exam-syllabus.form', $this->data);
    }

    // Update an existing school
    public function update(ExamSyllabusRequest $request, $id)
    {
        $db = $this->ExamSyllabusRepositry->update($id, $request);
        return response()->json($db);
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->ExamSyllabusRepositry->delete($id)) {
            return redirect()->route('exam-syllabus.index')->with('success', 'State deleted successfully!');
        }
    }
}
