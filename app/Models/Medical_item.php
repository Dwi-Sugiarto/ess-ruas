<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medical_item extends Model
{
    use HasFactory;
    public $incrementing = false;
    protected $table = "medical_items";
    protected $fillable = ["id", "receipt_file", 'receipt_expiration',"file_path", "amount", "description", "status", "edited_by_finance", "receivable_receipt", "medical_id", "created_at", "updated_at"];

    public function request(){
    	return $this->belongsTo('App\Models\Medical', 'medical_id', 'id')
        ->withDefault();
    }

    public function approval(){
        return $this->hasMany('App\Models\Medical_approval', 'medical_item_id', 'id');
    }
}
