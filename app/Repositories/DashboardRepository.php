<?php

namespace App\Repositories;

use App\Repositories\School\StudentRepository;
use App\Repositories\School\NoticeBoardRepository;
use App\Models\Student;

class DashboardRepository
{
    protected $repo;
    protected $notiRepo;

    public function __construct(StudentRepository $repo, NoticeBoardRepository $notiRepo)
    {
        $this->repo = $repo;
        $this->notiRepo = $notiRepo;
    }

    public function getStudentStats()
    {
        return [
            'total_students' => $this->repo->allcount(),
            'active_students' => $this->repo->allActiveCount(),
            'inactive_students' => $this->repo->allInActiveCount(),
            'deleted_students' => $this->repo->allDeletedCount(),
            'notice_board' => $this->notiRepo->getNoticBoard(),
        ];
    }

    public function studentStats($request)
    {
        $type = $request->type;
        $where = ['status'=> 1];
        $school_id = session('school_id') ?? 0;
        if ($school_id > 0) {
            $where['school_id'] = $school_id;
        }

        if ($type == 'gender') {

            $where['gender'] = 'MALE'; 
            $male = \App\Models\Student::where($where)->count();
            $where['gender'] = 'FEMALE'; 
            $female = \App\Models\Student::where($where)->count();

            return response()->json([
                'labels' => ['Male', 'Female'],
                'data' => [$male, $female],
                'total' => [
                    'Male Students' => $male,
                    'Female Students' => $female
                ]
            ]);
        }

        if ($type == 'rte') {

            $where['rte_non_rte'] = 'RTE'; 
            $rte = \App\Models\Student::where($where)->count();
            $where['rte_non_rte'] = 'NON-RTE'; 
            $non = \App\Models\Student::where($where)->count();

            return response()->json([
                'labels' => ['RTE', 'NON-RTE'],
                'data' => [$rte, $non],
                'total' => [
                    'RTE Students' => $rte,
                    'NON-RTE Students' => $non
                ]
            ]);
        }

        if ($type == 'category') {

            $data = \App\Models\Student::selectRaw('social_category, COUNT(*) as total')
                ->where($where)
                ->groupBy('social_category')
                ->pluck('total', 'social_category')
                ->toArray();

            return response()->json([
                'labels' => array_keys($data),
                'data' => array_values($data),
                'total' => $data
            ]);
        }
    }
}