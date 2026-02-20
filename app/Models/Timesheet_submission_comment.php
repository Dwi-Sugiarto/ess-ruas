<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timesheet_submission_comment extends Model
{
    use HasFactory;
    protected $table = "timesheet_submission_comments";

    protected $fillable = ["id", "user_id", "month_periode", "comments", "created_at", "updated_at"];
}
