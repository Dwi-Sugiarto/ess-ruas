<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KPI extends Model
{
    use HasFactory;
    protected $table = "kpi";
    protected $fillable = ["id", "indicator", 'target', 'goal', 'periode', 'department_id', 'isPercentage', "created_at", "updated_at"];

    public function pencapaian(){
    	return $this->hasMany('App\Models\PencapaianKPI', 'kpi_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo('App\Models\Department')->withDefault();
    }
}
