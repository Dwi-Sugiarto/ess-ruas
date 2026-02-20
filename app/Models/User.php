<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Crypt;
use PragmaRX\Google2FA\Google2FA;

class User extends Authenticatable
{
    use TwoFactorAuthenticatable;

    public $incrementing = false;

    protected $fillable = [
        'name',
        'email',
        'password',
        'id',
        'user_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relationships
    public function users_detail(){
        return $this->hasOne('App\Models\Users_detail')->withDefault();
    }

    public function resume(){
        return $this->hasOne('App\Models\Employees_resume')->withDefault();
    }

    public function role_id(){
        return $this->hasMany('App\Models\Usr_role');
    }

    public function project_assignment_user(){
        return $this->hasMany('App\Models\Project_assignment_user');
    }

    public function medical(){
        return $this->hasOne('App\Models\Medical')->withDefault();
    }

    public function medicalBalance() {
        return $this->hasOne('App\Models\Emp_medical_balance')
                    ->where('periode', date('Y'))
                    ->orderBy('created_at', 'desc')
                    ->withDefault();
    }

    public function medical_approval(){
        return $this->hasMany('App\Models\Medical_approval');
    }

    public function medical_payment(){
        return $this->hasOne('App\Models\Medical_payment')->withDefault();
    }

    public function timesheet_detail(){
        return $this->hasMany('App\Models\Timesheet_detail');
    }

    public function requested_assignment(){
        return $this->hasMany('App\Models\Requested_assignment', 'req_by', 'id');
    }

    public function emp_leave_quota(){
        return $this->hasMany('App\Models\Emp_leave_quota');
    }

    public function leave_request_approval(){
        return $this->hasMany('App\Models\Leave_request_approval', 'RequestTo', 'id');
    }

    public function leave_request(){
        return $this->hasMany('App\Models\Leave_request', 'req_by', 'id');
    }

    public function approver(){
        return $this->hasOne('App\Models\Timesheet_approver', 'approver', 'id')->withDefault();
    }

    public function export(){
        return $this->hasOne('App\Models\Setting')->withDefault();
    }

    public function user_pref(){
        return $this->hasOne(UserPref::class)->withDefault();
    }

    // Boot method to cascade delete related models
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($user) {
            // Delete all related models
            $user->users_detail()->delete();
            $user->resume()->delete();
            $user->role_id()->delete();
            $user->project_assignment_user()->delete();
            $user->timesheet_detail()->delete();
            $user->requested_assignment()->delete();
            $user->emp_leave_quota()->delete();
            $user->leave_request_approval()->delete();
            $user->leave_request()->delete();
            $user->approver()->delete();
            $user->export()->delete();
            $user->user_pref()->delete();
        });
    }

    public function verifyTwoFactorCode($code)
    {
        $google2fa = new Google2FA();
        $secret = Crypt::decrypt($this->two_factor_secret);
        return $google2fa->verifyKey($secret, $code);
    }
}
