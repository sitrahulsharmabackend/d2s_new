<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Repositories\School\{ClassRepository};
use Illuminate\Http\Request;
use Carbon\Carbon;
class ClassController extends Controller
{
    protected $ClassRepository;
    public $data = [];

    public function __construct(ClassRepository $ClassRepository)
    {
        $this->ClassRepository = $ClassRepository;
        $this->data['headerelements'] = [];
        $this->data['title'] = 'Class';
    }
    /**
     * Display a listing of the resource.
     */
   


    public function index(Request $request)
    {
        if ($request->ajax()) {
            $class = $this->ClassRepository->assignDataTable($request);
            $totalRecords = $this->ClassRepository->assignAllcount();
            $index = $request->start +1;

            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $class->get()->map(function ($class)  use(&$index) {
                    $isEmpty = function ($value) {
                        return is_null($value) || trim($value) === '';
                    };

                     $cls = 'danger';
                    $status = 'Inactive';
                    if($class->status == 1)
                    {
                        $cls = 'success';
                        $status = 'Active';
                    }

                    $class_name = $class->class_name;
                   

                    return [
                        'id' => $index++,
                        'name' => $class_name,
                        'total' => $class->total,
                        'active_student' => $class->active_student,
                        'status' => '<a href="javascript:void(0);" id="status-update" data-id="'.$class->id.'" data-action="'.route('school.class.status').'"><span class="badge badge-'.$cls.'">'.$status.'</span></a>',
                        'action' => '<form action="'.route('school.class.destroy', $class->id).'" method="POST" style="display:inline;">
                                '.csrf_field().method_field("DELETE").'
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>',
                    ];
                }),
            ]);
        }

        return view('school.class.index', $this->data);
    }


    // update details of a single school
    public function updateStatus(Request $request)
    {
        $db = $this->ClassRepository->updateStatus($request);
        if($db)
        {
            return response()->json(['status'=>true,'msg'=> 'Class status updated successfully!','data'=>$db]);
        }else{
            return response()->json(['status'=>false,'msg'=> 'Something went wrong.']);
        }
    }
    // Delete a school
    public function destroy($id)
    {
        if($this->ClassRepository->delete($id))
        {
            return redirect()->route('school.class.index')->with('success', 'Class deleted successfully!');
        }
    }


}
