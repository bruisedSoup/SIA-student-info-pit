<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enroll extends Model
{
    protected $table = 'enrollment'; // Specify the table name
    protected $primaryKey = 'enroll_id'; // Set the primary key
    
    protected $fillable = [
        'student_id',
        'load_id',
        'user_id',
        'enrollment_date',
    ];

    protected $casts = [
        'enrollment_date' => 'date',
    ];
    
    /**
     * Get the student associated with the enrollment.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }
    
    /**
     * Get the teaching load associated with the enrollment.
     */
    public function teachingLoad(): BelongsTo
    {
        return $this->belongsTo(Load::class, 'load_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
    
    /**
     * Get the user associated with the enrollment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}