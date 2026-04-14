<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public $data = [];
    /**
     * Display the user's profile form.
     */
    public function index(Request $request): View
    {
        $language = 'en';
        $jsArray = array(
            'vendor/chartjs/chart.min.js',
            'vendor/echarts/echarts.common.min.js',
            'vendor/moment/moment.js',
            'vendor/fullcalendar/fullcalendar.js',
        ); 
        // if ($this->session->userdata('set_lang') != 'english') {
        //     // $language = $this->dashboard_model->languageShortCodes($this->session->userdata('set_lang'));
        //     // $jsArray[] = "vendor/fullcalendar/locale/$language.js";
        // }
        $this->data['headerelements'] = array(
            'css' => array(
                'vendor/fullcalendar/fullcalendar.css',
            ),
            'js' => $jsArray
        );
        $this->data['title'] = 'Dashboard';
        return view('dashboard', $this->data);
    }

}
