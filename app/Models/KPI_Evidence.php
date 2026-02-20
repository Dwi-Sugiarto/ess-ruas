<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KPI_Evidence extends Model
{
    use HasFactory;

    protected $table = "kpi_evidences";
    protected $fillable = ["id", 'filename', 'filepath', 'kpi_pencapaian_id',"created_at", "updated_at"];
}
