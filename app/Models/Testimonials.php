<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonials extends Model
{
    protected $table = 'testimonials';

    protected $fillable = ['name','testimonial','t_user_image'];
 
	
	 public $timestamps = false;
	 
	 public function scopeSearchByKeyword($query, $keyword){
			 
            if($keyword!=''){
                $query->where(function ($query) use ($keyword) {
                $query->orWhere("name", 'like', '%' .$keyword. '%')   				
					  ->orWhere("testimonial", 'like', '%' .$keyword. '%');
                });
            }
        return $query;
    }
    
}
