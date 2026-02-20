<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medical extends Authenticatable
{
    use HasFactory;

    protected $dates = ['deleted_at'];
    protected $table = 'medicals';


    protected $fillable = ["id", "f_id", "f_type", "f_req_by","f_payment_method", 'f_granted_funds', 'f_paid_on', "notes", "status_id", "created_at", "updated_at"];


    public function items(){
    	return $this->hasMany('App\Models\Medical_item', 'medical_id', 'id');
    }

    public function slip(){
    	return $this->hasOne('App\Models\Medical_slip', 'medical_id', 'id')->withDefault();
    }

    public function approval(){
    	return $this->hasMany('App\Models\Medical_approval', 'medical_id', 'id');
    }

    public function approval_status(){
    	return $this->belongsTo('App\Models\Approval_status', 'status_id', 'approval_status_id')
        ->withDefault();
    }

    public function user(){
    	return $this->belongsTo('App\Models\User', 'f_req_by', 'id')
        ->withDefault();
    }
}
