<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\School\storDirection;
use App\Repositories\School\DirectionRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\DataTables;

class DirectionController extends Controller
{
    protected $directionRepository;
    public $data = [];

    public function __construct(DirectionRepository $directionRepository)
    {
        $this->directionRepository = $directionRepository;

        $this->data['headerelements'] = array(
            'css' => array(),
            'js' => array('js/ckeditor/ckeditor.js','js/direction.js', 'js/ckeditor/samples/js/sample.js'),
        );

        $this->data['page_setting']['name'] = 'School';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'Book/Uniform Store', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School', 'url' => route('school.direction.index')];

        $this->data['title'] = 'Book/Uniform Store';
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {

            $query = $this->directionRepository->dataTable($request);

            return DataTables::of($query)
                ->addIndexColumn()

                ->addColumn('status', function ($row) {

                    $cls = $row->status == 1 ? 'success' : 'danger';
                    $status = $row->status == 1 ? 'Active' : 'Inactive';

                    return '<a href="javascript:void(0);" id="status-update"
                            data-id="'.$row->id.'"
                            data-action="'.route('school.direction.status').'">
                            <span class="badge badge-'.$cls.'">'.$status.'</span>
                        </a>';
                })

                ->editColumn('school_name', function ($row) {
                    return $row->school_name ?: '-';
                })

                ->addColumn('action', function ($row) {

                    $editBtn = '<button type="button"
                            class="btn btn-info btn-sm open-direction-modal"
                            data-id="'.$row->id.'">
                            <i class="fas fa-edit"></i>
                        </button>';

                    // $deleteBtn = '<form action="'.route('school.direction.destroy',$row->id).'"
                    //         method="POST"
                    //         style="display:inline;">'
                    //         .csrf_field().
                    //         method_field("DELETE").'
                    //         <button type="submit" class="btn btn-sm btn-danger">
                    //             <i class="fas fa-trash-alt"></i>
                    //         </button>
                    //     </form>';

                    return $editBtn;
                    // return $editBtn.' '.$deleteBtn;
                })

                ->rawColumns(['status','action'])
                ->make(true);
        }

        return view('school.direction.index', $this->data);
    }

    public function create()
    {
        return view('school.direction.form');
    }

    public function store(storDirection $request)
    {
        $this->directionRepository->store($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Book/Uniform Store saved successfully'
        ]);

    }

    // // Show details of a single school
    public function show(Bus $bus)
    {
        return view('school.direction.index', compact('bus'));
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->directionRepository->updateStatus($request->id);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'Book/Uniform Store status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Show the form to edit an existing school
    public function edit($id)
    {
        $this->data['id'] = $id;
        $this->data['title'] = 'Edit Book/Uniform Store';
        $this->data['row'] = $this->directionRepository->find($id);
        return view('school.direction.form', $this->data);
    }

    // Update an existing school
    public function update(storDirection $request, $id)
    {
        $db = $this->directionRepository->update($id, $request->validated());
       if ($db) {
            return response()->json(['status' => true, 'msg' => 'Book/Uniform Store updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Delete a school
    // public function destroy($id)
    // {
    //     if ($this->directionRepository->delete($id)) {
    //         return redirect()->route('bus.index')->with('success', 'Book/Uniform Store deleted successfully!');
    //     }
    // }
}
