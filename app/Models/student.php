<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'nim'])]
class Student extends Model
{
    use HasFactory;

    // Tambahkan baris ini jika tabel tidak punya kolom timestamp
    public $timestamps = false; 
}
