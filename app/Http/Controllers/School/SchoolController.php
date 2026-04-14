<?php

namespace App\Http\Controllers\School;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\{SchoolRequest, SchoolPermissionRequest};
use App\Models\{School, Role};
use App\Repositories\Backend\{SchoolRepository, StateRepository};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class SchoolController extends Controller
{
    protected $schoolRepository;
    protected $StateRepository;
    public $data = [];

    public function __construct(SchoolRepository $schoolRepository, StateRepository $StateRepository, Request $request)
    {
        $this->schoolRepository = $schoolRepository;
        $this->StateRepository = $StateRepository;

        $this->data['headerelements'] = array(
            'css' => array(),
            'js' => array('js/ckeditor/ckeditor.js','js/info.js', 'js/ckeditor/samples/js/sample.js'),
        );

        $this->data['page_setting']['name'] = 'School';
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School Info', 'url' => '#'];
        $this->data['page_setting']['breadcrumb'][] = ['title' => 'School', 'url' => route('school.info')];

        $this->data['title'] = 'School Info';
    }

    // Display a list of schools
    public function info(Request $request)
    {
        if ($request->ajax()) {
            return $this->schoolRepository->saveSchoolsInfo($request);
        }

        $request->merge(['request_school_id'=>getSchoolId()]);
        $cms = $this->schoolRepository->infoList($request);

        $this->data['info'] = [
            'administratorHtml' => $cms['administrator'] ?? '',
            'schoolTiming' => $cms['school_timing'] ?? '',
            'prayer' => $cms['prayer'] ?? '',
            'uniform' => $cms['uniform'] ?? '',
            'feesStructure' => $cms['fees'] ?? '',
            'vehicle' => $cms['transport'] ?? '',
            'rules' => $cms['rules'] ?? '',
            'schoolDeskInformation' => $cms['school_desk'] ?? '',
        ];

        return view('school.info', $this->data);
    }

    public function create(Request $request)
    {
        return view('backend.schools.form', $this->data);
    }
}
