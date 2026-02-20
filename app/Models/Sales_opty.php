<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sales_opty extends Model
{
    use HasFactory;
    protected $table = "sales_opty";
    protected $fillable = ["id", "company", "description", "created_at", "updated_at"];
}
