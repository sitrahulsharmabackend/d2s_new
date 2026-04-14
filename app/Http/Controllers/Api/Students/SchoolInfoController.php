<?php

namespace App\Http\Controllers\Api\Students;

use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Repositories\Backend\{SchoolRepository};
use App\Repositories\School\{SuvicharRepository,DirectionRepository};
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class SchoolInfoController extends ApiBaseController
{
    protected $suvicharRepo;
    protected $SchoolRepository;
    protected $DirectionRepository;

    public function __construct(SuvicharRepository $suvicharRepo, SchoolRepository $SchoolRepository, DirectionRepository $DirectionRepository)
    {
        $this->suvicharRepo = $suvicharRepo;
        $this->SchoolRepository = $SchoolRepository;
        $this->DirectionRepository = $DirectionRepository;
    }

    public function getSchoolInfo(Request $request)
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }


        // Administrator HTML
        $administratorHtml = <<<HTML
            <!DOCTYPE html>
            <html>
            <head>
            <meta charset="UTF-8">
            <style>
            body { font-family: Arial, Helvetica, sans-serif; color: #222; line-height: 1.6; }
            .tag { display: inline-block; padding: 4px 10px; font-size: 12px; color: #1a73e8; background-color: #e8f0fe; border-radius: 6px; margin-right: 8px; }
            .date { font-size: 12px; color: #777; }
            h1 { font-size: 20px; margin: 12px 0; }
            h3 { margin-top: 20px; font-size: 16px; }
            ul { padding-left: 18px; }
            ul li { margin-bottom: 8px; }
            .note { background-color: #f5faff; border-left: 4px solid #1a73e8; padding: 12px; border-radius: 8px; margin: 20px 0; }
            .link { color: #1a73e8; font-weight: 500; text-decoration: none; }
            .btn { display: block; text-align: center; background-color: #1a73e8; color: #fff; padding: 14px; border-radius: 12px; text-decoration: none; font-weight: 600; margin-top: 24px; }
            </style>
            </head>
            <body>
            <span class="tag">Academic</span>
            <span class="date">• Oct 24, 2023</span>
            <h1>Annual Science Fair 2024<br/>Registration Now Open</h1>
            <p>We are thrilled to announce that registration for the <strong>2024 Annual Science Fair</strong> is officially open! This year, we are inviting students from grades 6 through 12 to showcase their creativity, critical thinking, and passion for scientific discovery.</p>
            <p>The theme for this year’s exhibition is <em>“Innovating for a Sustainable Future.”</em> Students are encouraged to develop projects that address real-world environmental challenges.</p>
            <h3>Key Guidelines:</h3>
            <ul>
            <li>Projects can be individual or in teams of up to 3 students.</li>
            <li>All project proposals must be submitted by <strong>November 15th</strong>.</li>
            <li>Safety protocols must be followed strictly during experiments.</li>
            <li>Visual aids and prototypes are highly encouraged.</li>
            </ul>
            <p>A preliminary workshop will be held in the main auditorium next Tuesday to guide students on how to structure their hypothesis and methodology.</p>
            <div class="note"><strong>Note for Parents:</strong> Please ensure the permission slip attached to the circular is signed and returned to the class teacher before the deadline.</div>
            <p>For more detailed information and to download the submission forms, please visit the <a href="#" class="link">Student Resources Portal</a> or contact the Science Department directly.</p>
            <a href="#" class="btn">Register Now</a>
            </body>
            </html>
            HTML;

        // Other HTML strings
        $schoolTiming = <<<HTML
            <p>The school follows a structured daily schedule to ensure a balanced academic routine.</p>
            <ul>
            <li><strong>Monday – Friday:</strong> 8:30 AM – 3:00 PM</li>
            <li><strong>Saturday:</strong> 8:30 AM – 12:30 PM</li>
            <li><strong>Sunday:</strong> Holiday</li>
            </ul>
            <p>Students are advised to arrive at least <strong>10 minutes early</strong>. Late entry after assembly may not be permitted without prior approval.</p>
            HTML;

        $prayer = <<<HTML
            <h2>School Prayer</h2>
            <p>Our school day begins with a prayer to promote discipline, unity, and positive thinking among students.</p>
            <blockquote>"Grant us the strength to learn with dedication, act with honesty, and grow with compassion."</blockquote>
            <p>All students are expected to maintain silence and respect during the prayer assembly.</p>
            HTML;

        $uniform = <<<HTML
            <h2>School Uniform</h2>
            <p>Wearing the prescribed school uniform is mandatory on all working days. It promotes equality and discipline among students.</p>
            <ul>
            <li><strong>Regular Days:</strong> White shirt, navy blue trousers/skirt</li>
            <li><strong>Sports Days:</strong> House T-shirt, track pants</li>
            <li><strong>Shoes:</strong> Black shoes with white socks</li>
            </ul>
            <p>Students not in proper uniform may be subject to disciplinary action.</p>
            HTML;

        $feesStructure = <<<HTML
            <h2>Fees Structure</h2>
            <p>The fee structure is designed to provide quality education with modern facilities and resources.</p>
            <ul>
            <li><strong>Admission Fee:</strong> As applicable (one-time)</li>
            <li><strong>Tuition Fee:</strong> Quarterly payment</li>
            <li><strong>Transport Fee:</strong> Based on distance</li>
            </ul>
            <p>All fees must be paid before the due date to avoid late penalties.</p>
            HTML;

        $vehicle = <<<HTML
            <h2>School Transport</h2>
            <p>The school provides safe and reliable transportation facilities covering major routes of the city.</p>
            <ul>
            <li>GPS-enabled school buses</li>
            <li>Trained drivers and attendants</li>
            <li>Strict adherence to safety norms</li>
            </ul>
            <p>Students must carry their transport ID card daily while using the bus service.</p>
            HTML;

        $rules = <<<HTML
            <h2>School Rules & Regulations</h2>
            <p>To maintain a disciplined and safe environment, students must follow the school rules at all times.</p>
            <ul>
            <li>Respect teachers, staff, and fellow students</li>
            <li>Mobile phones are not allowed on campus</li>
            <li>Maintain cleanliness and discipline</li>
            <li>Attendance is mandatory for all classes</li>
            </ul>
            <p>Failure to follow the rules may result in disciplinary action.</p>
            HTML;

        $schoolDeskInformation = <<<HTML
            <h2>School Desk Information</h2>
            <p>The School Desk is a dedicated support system for students and parents to address academic or administrative concerns.</p>
            <ul>
            <li>Academic guidance and counseling</li>
            <li>Issue resolution related to classes and exams</li>
            <li>Parent-teacher coordination</li>
            </ul>
            <p>Requests can be raised during school hours or through the official school portal.</p>
            HTML;


        $suvichar = $this->suvicharRepo->schoolByfirst($request->request_school_id);
        // JSON Response
        $response = [
            'suvichar' => $suvichar->text ?? '',
            'suvichar_type' => $suvichar->type ?? '',
            'school_info' => [
                'school_info' => $user->school ?? null
            ],
            'info' => $this->SchoolRepository->infoList($request),
            'book_store' => $this->DirectionRepository->getDirectionForApi($request),
            // 'administrator' => [
            //     'image' => defaultImageFull(),
            //     'html' => $administratorHtml
            // ],
            // 'school_timing' => [
            //     'html' => $schoolTiming
            // ],
            // 'prayer' => [
            //     'html' => $prayer
            // ],
            // 'uniform' => [
            //     'html' => $uniform
            // ],
            // 'fees_structure' => [
            //     'html' => $feesStructure
            // ],
            // 'book_store' => [
            //     'latitude' => '26.942389959151146',
            //     'longitude' => '75.73635971263211'
            // ],
            // 'vehicle' => [
            //     'html' => $vehicle
            // ],
            // 'rules' => [
            //     'html' => $rules
            // ],
            // 'school_desk' => [
            //     'html' => $schoolDeskInformation
            // ]
        ];

        return $this->success($response);
    }
}
