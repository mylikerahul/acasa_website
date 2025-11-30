<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $table = 'template';

    protected $fillable = ['sub_title','title','image','developer','price_start','price_end','unit','type','size_start','size_end','contact_link','more_image','description','beds','size','price','project_link','amenities'];
 
	
	 public $timestamps = false;
	 
	 public function scopeSearchByKeyword($query, $keyword){
			 
            if($keyword!=''){
                $query->where(function ($query) use ($keyword) {
                $query->orWhere("title", 'like', '%' .$keyword. '%')   				
					  ->orWhere("location_name", 'like', '%' .$keyword. '%');
                });
            }
        return $query;
    }
    
}
