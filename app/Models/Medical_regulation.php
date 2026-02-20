<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;


class Medical_regulation extends Authenticatable
{
    use HasFactory;
    // use SoftDeletes;

    public $incrementing = false;
    protected $primaryKey = 'id';
    protected $table = 'medical_regulation';
    protected $fillable = [
        'id',
        'name',
        'label',
        'value'
    ];

    // public function medical()
    // {
    //     return $this->hasOne(Medical::class, 'id');
    // }

    // public function medical(){
    // 	return $this->hasMany('App\Models\Medical');
    // }
}
