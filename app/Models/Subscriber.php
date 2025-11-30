<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    protected $table = 'subscriber';

    protected $fillable = ['email','ip'];
 
	
	 public $timestamps = false;
	 public function scopeSearchByKeyword($query, $keyword){
			 
            if($keyword!=''){
                $query->where(function ($query) use ($keyword) {
                $query->orWhere("email", 'like', '%' .$keyword. '%')   				
					  ->orWhere("ip", 'like', '%' .$keyword. '%');
                });
            }
        return $query;
    }
    
}
