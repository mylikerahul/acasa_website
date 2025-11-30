<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model{
    protected $table = 'contact_us';
    protected $fillable = ['name','email','phone','website','message'];
    public $timestamps = false;
    public function scopeSearchByKeywordAdmin($query, $keyword){ 
            if($keyword !=''){
                $query->where(function ($query) use ($keyword) {
                $query->where("status", "1")
					->where("name",$keyword)
					->OrWhere("email",$keyword)
					->OrWhere("phone",$keyword)
					->orWhere("name", 'like', $keyword. '%')
					->orWhere("email", 'like', $keyword. '%')
					->orWhere("phone", 'like', $keyword. '%');                      
                });
            }else{
                $query->where('status', 1);
            }
 
        return $query;
    }
} 