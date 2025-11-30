<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $table = 'blogs';

    protected $fillable = ['title','category','imageurl'];
 
	
	 public $timestamps = false;
	 public function scopeSearchByKeyword($query, $keyword){
			 
            if($keyword!=''){
                $query->where(function ($query) use ($keyword) {
                $query->orWhere("title", 'like', '%' .$keyword. '%')   				
					  ->orWhere("category", 'like', '%' .$keyword. '%');
                });
            }
        return $query;
    }	
}
