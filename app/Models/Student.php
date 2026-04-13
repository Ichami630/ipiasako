<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    protected $fillable = ["class_id", "status_id", "regno", "surname", "othernames", "gender"];

    protected $with = ["studentClass", "studentClass"];

    public function studentClass(): BelongsTo
    {
        return $this->belongsTo(StudentClass::class,"class_id");
    }

    public function studentStatus(): BelongsTo
    {
        return $this->belongsTo(StudentStatus::class, "status_id");
    }

    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;
}
