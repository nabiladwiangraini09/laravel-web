<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name','lecturer_id'])]
class Department extends Model
{
      public function lecturers(): HasMany
    {
        return $this->hasMany(Lecturer::class);
    } 
}
