<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'class_id',
        'section_id',
        'school_id',
        'attendance_date',
        'status',
        'remark',
        'created_by',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'status' => 'string',
    ];

    // Relationships
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function classes(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scope: Today's attendance
    public function scopeToday($query)
    {
        return $query->where('attendance_date', today());
    }

    // Scope: For specific class & section
    public function scopeForClassSection($query, $classId, $sectionId, $date = null)
    {
        $date = $date ?? today();
        return $query
            ->where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->where('attendance_date', $date);
    }
}
