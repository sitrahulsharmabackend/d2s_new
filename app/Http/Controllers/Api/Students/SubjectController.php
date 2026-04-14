<?php

namespace App\Http\Controllers\Api\Students;

use App\Enums\ExamAllType;
use App\Enums\SubjectType;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Api\ApiBaseController;
use App\Repositories\Backend\{SubjectRepository};
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Tymon\JWTAuth\Facades\JWTAuth;

class SubjectController extends ApiBaseController
{
    protected $SubjectRepository;

    public function __construct(SubjectRepository $SubjectRepository)
    {
        $this->SubjectRepository = $SubjectRepository;
    }

    public function index()
    {
        $user = auth('sanctum')->user();
        if (!$user) {
            AuthenticationError('Unauthenticated');
        }
        $data = [];
        $data['class_id'] = request('request_class_id', 0);
        $data['section_id'] = request('request_section_id', 0);
        $data['school_id'] = request('request_school_id', 0);

        $list = $this
            ->SubjectRepository
            ->getSubjectToClass($data['school_id'], $data['class_id'], $data['section_id'])
            ->flatMap(function ($item) {
                $records = [];

                // exam_type mapping
                if ($item->exam_type == 2) {
                    $examTypes = [2, 3];
                } elseif ($item->exam_type == 3) {
                    $examTypes = [4, 5];
                } else {
                    $examTypes = [$item->exam_type];
                }

                foreach ($examTypes as $examType) {
                    $encrypted_subject_id = encrypt_string($item->subject_id . '_' . $examType);

                    $records[] = [
                        'id' => $encrypted_subject_id,
                        'exam_type' => ExamAllType::nameById($examType),
                        // 'type' => SubjectType::nameById($item->type),
                        'subject_name' => $item->subject_name,
                    ];
                }

                return $records;
            })
            ->values();
        return $this->success($list);
    }
}
