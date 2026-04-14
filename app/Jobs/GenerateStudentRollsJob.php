<?php

namespace App\Jobs;

use App\Models\{StudentEnvelope,Student};

use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Bus\Dispatchable;

class GenerateStudentRollsJob
{
    use Dispatchable;

    protected $schoolId;
    protected $sessionId;

    public function __construct($schoolId, $sessionId)
    {
        $this->schoolId  = $schoolId;
        $this->sessionId = $sessionId;
    }

    public function handle()
    {
        // find all classes + sections with empty roll
        $groups = StudentEnvelope::where('school_id', $this->schoolId)
            ->where('session_id', $this->sessionId)
            ->whereNull('roll_no')
            ->select('class_id', 'section_id')
            ->distinct()
            ->get();

        foreach ($groups as $group) {

            DB::transaction(function () use ($group) {

                // get current max roll
                $maxRoll = StudentEnvelope::where('school_id', $this->schoolId)
                    ->where('session_id', $this->sessionId)
                    ->where('class_id', $group->class_id)
                    ->where('section_id', $group->section_id)
                    ->max('roll_no');

                $roll = $maxRoll ?? 0;

                // get students with empty roll
                $students = StudentEnvelope::where('school_id', $this->schoolId)
                    ->where('session_id', $this->sessionId)
                    ->where('class_id', $group->class_id)
                    ->where('section_id', $group->section_id)
                    ->whereNull('roll_no')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                foreach ($students as $student) {
                    $roll++;
                    $student->roll_no = $roll;
                    $student->save();
                }
            });
        }
    }
}
