<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reimbursement_slip extends Model
{
    use HasFactory;
    protected $table = "reimbursement_slip";
    protected $fillable = ["id", "filename", 'filepath', "reimbursement_id", "created_at", "updated_at"];

    public function request(){
    	return $this->belongsTo('App\Models\Reimbursement', 'reimbursement_id', 'id')
        ->withDefault();
    }
}
