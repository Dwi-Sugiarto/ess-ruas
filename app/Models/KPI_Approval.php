<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KPI_Approval extends Model
{
    use HasFactory;
    protected $table = 'kpi_pencapaian_approval';
    protected $fillable = ['status', 'RequestTo', 'notes', 'kpi_pencapaian_id'];

    public function pencapaian(){
    	return $this->belongsTo('App\Models\PencapaianKPI', 'kpi_pencapaian_id', 'id')
        ->withDefault();
    }

    public function user(){
    	return $this->belongsTo('App\Models\User', 'RequestTo', 'id')
        ->withDefault();
    }
}
