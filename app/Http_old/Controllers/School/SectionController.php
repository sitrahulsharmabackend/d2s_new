<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Repositories\School\{SectionRepository};
use Carbon\Carbon;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    protected $SectionRepository;
    public $data = [];

    public function __construct(SectionRepository $SectionRepository)
    {
        $this->SectionRepository = $SectionRepository;
        $this->data['title'] = 'Section';
        $this->data['headerelements'] = [];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $class = $this->SectionRepository->assignDataTable($request);
            $totalRecords = $this->SectionRepository->assignAllcount();
            $index = $request->start +1;

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $class->get()->map(function ($section, $i) use (&$index) {
                    $cls = 'danger';
                    $status = 'Inactive';
                    if ($section->status == 1) {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    return [
                        'id' => $index++,
                        'class_name' => $section->class_name,
                        'name' => $section->name,
                        'total' => $section->total,
                        'active_student' => $section->active_student,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="' . $section->id . '" data-action="' . route('school.section.status') . '"><span class="badge badge-' . $cls . '">' . $status . '</span></a>',
                        'action' => '<form action="' . route('school.section.destroy', $section->id) . '" method="POST" style="display:inline;">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);
        }

        return view('school.section.index', $this->data);
    }

    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->SectionRepository->updateStatus($request);
        if ($db) {
            return response()->json(['status' => true, 'msg' => 'section status updated successfully!', 'data' => $db]);
        } else {
            return response()->json(['status' => false, 'msg' => 'Something went wrong.']);
        }
    }

    // Delete a school
    public function destroy($id)
    {
        if ($this->SectionRepository->delete($id)) {
            return redirect()->route('school.section.index')->with('success', 'Section deleted successfully!');
        }
    }
}
