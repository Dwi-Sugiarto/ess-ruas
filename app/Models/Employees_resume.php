<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employees_resume extends Model
{
    use HasFactory;
    protected $table = "employees_resume";
    protected $fillable = ['id', 'user_id', 'preferred_role', 'years_of_experiences', 'filename', 'filepath'];
}
