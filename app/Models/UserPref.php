<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPref extends Model
{
    use HasFactory;

    protected $table = 'user_prefs';
    protected $fillable = ["id", "user_id", "auto_submit", "created_at", "updated_at"];
}
