<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reimbursement extends Model
{
    use HasFactory;
    protected $table = "reimbursements";

    protected $fillable = ["id", "f_id", "f_type", "f_req_by","f_payment_method", 'f_sign_employee', 'f_sign_prior_approver', 'f_granted_funds', 'f_paid_on', 'f_sign_employee_date', 'f_sign_prior_approver_date', "f_approver", "notes", "status_id", "created_at", "updated_at"];

    public function items(){
    	return $this->hasMany('App\Models\Reimbursement_item', 'reimbursement_id', 'id');
    }

    public function slip(){
    	return $this->hasOne('App\Models\Reimbursement_slip', 'reimbursement_id', 'id')->withDefault();
    }

    public function approval(){
    	return $this->hasMany('App\Models\Reimbursement_approval', 'reimbursement_id', 'id');
    }

    public function approval_status(){
    	return $this->belongsTo('App\Models\Approval_status', 'status_id', 'approval_status_id')
        ->withDefault();
    }

    public function dept(){
    	return $this->belongsTo('App\Models\Department', 'f_approver', 'id')
        ->withDefault();
    }

    public function user(){
    	return $this->belongsTo('App\Models\User', 'f_req_by', 'id')
        ->withDefault();
    }
}
