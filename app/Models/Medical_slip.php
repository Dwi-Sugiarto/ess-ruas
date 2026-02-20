<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medical_slip extends Model
{
    use HasFactory;
    protected $table = "medical_slip";
    protected $fillable = ["id", "filename", 'filepath', "medical_id", "created_at", "updated_at"];

    public function request(){
    	return $this->belongsTo('App\Models\Medical', 'medical_id', 'id')
        ->withDefault();
    }
}
