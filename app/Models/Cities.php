<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cities extends Model
{
    protected $table = 'cities';

    protected $fillable = ['id','country_id','name','status'];
	 public $timestamps = false;
	 public function scopeSearchByKeyword($query, $keyword){
			 
            if($keyword!=''){
                $query->where(function ($query) use ($keyword) {
                $query->orWhere("id", 'like', '%' .$keyword. '%')   				
					  ->orWhere("name", 'like', '%' .$keyword. '%')
					  ->orWhere("country_id", 'like', '%' .$keyword. '%')
					  ->orWhere("status", 'like', '%' .$keyword. '%');
                });
            }
        return $query;
    }
    
}
