<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medical_approval extends Authenticatable
{
    use HasFactory;
    // use SoftDeletes;
    protected $table = "medical_approvals";

    protected $fillable = ["id", "status", "RequestTo", "medical_item_id", "notes", "approved_amount", "medical_id", "created_at", "updated_at"];

    public function request(){
    	return $this->belongsTo('App\Models\Medical', 'medical_id', 'id')
        ->withDefault();
    }

    public function item(){
    	return $this->belongsTo('App\Models\Medical_item', 'medical_item_id', 'id')
        ->withDefault();
    }

    public function user(){
    	return $this->belongsTo('App\Models\User', 'RequestTo', 'id')
        ->withDefault();
    }

    public function approval_status(){
    	return $this->belongsTo('App\Models\Approval_status', 'status', 'approval_status_id')
        ->withDefault();
    }
}
