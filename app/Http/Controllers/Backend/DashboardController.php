<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use App\Repositories\DashboardRepository;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public $data = [];

    /**
     * Display the user's profile form.
     */
    public function index(Request $request,DashboardRepository $dashboardRepo): View
    {
        $language = 'en';
        $jsArray = array();
        $this->data['headerelements'] = array(
            'css' => array(
                'css/fullcalendar.min.css',
            )
        );
        $this->data['title'] = 'Dashboard';
        $this->data['stats'] = $dashboardRepo->getStudentStats();
        $this->data['page_setting'] = ['name' => 'Dashboard', 'breadcrumb' => [['title' => 'Home', 'url' => url('/')], ['title' => 'Dashboard', 'url' => '#']]];
        return view('dashboard', $this->data);
    }

    public function studentStats(Request $request,DashboardRepository $dashboardRepo)
    {
        return $dashboardRepo->studentStats($request);
    }
}
