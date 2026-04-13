<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentStatus extends Model
{
    protected $fillable = ["name"];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, "status_id");
    }
}
