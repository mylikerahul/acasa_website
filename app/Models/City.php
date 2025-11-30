<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $table = 'cities';

    protected $fillable = ['id','name'];
	 public $timestamps = false;
	  public function scopeSearchByKeyword($query, $keyword){
			 
            if($keyword!=''){
                $query->where(function ($query) use ($keyword) {
                $query->orWhere("id", 'like', '%' .$keyword. '%')   				
					  ->orWhere("name", 'like', '%' .$keyword. '%');
                });
            }
        return $query;
    }
    
}
