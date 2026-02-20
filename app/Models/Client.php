<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = "clients";
    protected $fillable = ['id', 'client_name', 'alias', 'address'];

    public function projects(){
        return $this->hasMany('App\Models\Company_project');
    }
}
