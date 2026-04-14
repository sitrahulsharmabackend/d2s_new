<?php

namespace App\Repositories\School;

use App\Models\Timetable;
use App\Models\ClassAssignSchool;
use App\Models\SectionAssignSchool;
use App\Models\SubjectAssignSchool;
use App\Http\Resources\TimetableResource;

class TimetableRepository
{
    /*
    |--------------------------------------------------------------------------
    | Validate Ownership
    |--------------------------------------------------------------------------
    */
    public function validateOwnership($data)
    {
        $class = ClassAssignSchool::where('class_id', $data['class_id'])
            ->where('school_id', $data['school_id'])
            ->exists();

        $section = SectionAssignSchool::where('id', $data['section_id'])
            ->where('school_id', $data['school_id'])
            ->exists();

        $subject = SubjectAssignSchool::where('subject_id', $data['subject_id'])
            ->where('school_id', $data['school_id'])
            ->exists();

        return $class && $section && $subject;
    }

    /*
    |--------------------------------------------------------------------------
    | Check Time Conflict
    |--------------------------------------------------------------------------
    */
    // public function hasTimeConflict($data)
    // {
    //     return Timetable::where('school_id', $data['school_id'])
    //         ->where('class_id', $data['class_id'])
    //         ->where('section_id', $data['section_id'])
    //         ->where('day', $data['day'])
    //         ->where(function ($query) use ($data) {
    //             $query->whereBetween('from_time', [$data['from_time'], $data['to_time']])
    //                   ->orWhereBetween('to_time', [$data['from_time'], $data['to_time']])
    //                   ->orWhere(function ($q) use ($data) {
    //                       $q->where('from_time', '<=', $data['from_time'])
    //                         ->where('to_time', '>=', $data['to_time']);
    //                   });
    //         })
    //         ->exists();
    // }

    // public function hasTimeConflict($data, $ignoreId = null)
    // {
    //     return Timetable::where('school_id', $data['school_id'])
    //         ->where('class_id', $data['class_id'])
    //         ->where('section_id', $data['section_id'])
    //         ->where('day', $data['day'])
    //         ->when($ignoreId, function ($query) use ($ignoreId) {
    //             $query->where('id', '!=', $ignoreId); 
    //         })
    //         ->where(function ($query) use ($data) {
    //             $query->whereBetween('from_time', [$data['from_time'], $data['to_time']])
    //                   ->orWhereBetween('to_time', [$data['from_time'], $data['to_time']])
    //                   ->orWhere(function ($q) use ($data) {
    //                       $q->where('from_time', '<=', $data['from_time'])
    //                         ->where('to_time', '>=', $data['to_time']);
    //                   });
    //         })
    //         ->exists();
    // }

    public function hasTimeConflict($data, $ignoreId = null)
    {
        return Timetable::where('school_id', $data['school_id'])
            ->where('class_id', $data['class_id'])
            ->where('section_id', $data['section_id'])
            ->where('day', $data['day'])
            ->when($ignoreId, function ($query) use ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            })
            ->where(function ($query) use ($data) {
                $query->where('from_time', '<', \Carbon\Carbon::parse($data['to_time'])->format('H:i:s') )   // existing start < new end
                      ->where('to_time', '>', \Carbon\Carbon::parse($data['from_time'])->format('H:i:s') ); // existing end > new start
            })
            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | Store Timetable
    |--------------------------------------------------------------------------
    */
    public function store($data)
    {
        return Timetable::create($data);
    }

    public function update($id, $data)
    {
        $timetable = Timetable::findOrFail($id);
        $timetable->update($data);

        return $timetable;
    }

    public function delete($id)
    {
        $timetable = Timetable::findOrFail($id);
        $timetable->delete();
    }

    public function list($filters)
    {
        $query = Timetable::with([
            'class.classes',
            'section',
            'subject.subject'
        ])->where('school_id', $filters['school_id']);

        if (!empty($filters['class_id'])) {
            $query->where('class_id', $filters['class_id']);
        }

        if (!empty($filters['section_id'])) {
            $query->where('section_id', $filters['section_id']);
        }

        if (!empty($filters['subject_id'])) {
            $query->where('subject_id', $filters['subject_id']);
        }

        if (!empty($filters['day'])) {
            $query->where('day', $filters['day']);
        }

        if (!empty($filters['created_by'])) {
            $query->where('created_by', $filters['created_by']);
        }

        return $query->orderBy('day')
                     ->orderBy('from_time')
                     ->get();
    }

    public function studentList($filters)
    {
        $query = Timetable::with([
            'class.classes',
            'section',
            'subject.subject'
        ])->where('school_id', $filters['request_school_id']);

        if (!empty($filters['request_class_id'])) {
            $query->where('class_id', $filters['request_class_id']);
        }

        if (!empty($filters['request_section_id'])) {
            $query->where('section_id', $filters['request_section_id']);
        }

        return $query->orderBy('day')
                     ->orderBy('from_time')
                     ->get();
    }
}