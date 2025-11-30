<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leads extends Model
{
   protected $table = 'leads';

    protected $fillable = ['property_id','agent_id','slug','title','name','email','phone','message','status','heading','descriptions','seo_title','seo_keywork','seo_description','sub_title'];
 
	 public function scopeSearchByKeyword($query, $keyword){
			 
      if($keyword!=''){
          $query->where(function ($query) use ($keyword) {
          $query->orWhere("property_id", 'like', '%' .$keyword. '%')
           ->orWhere("agent_id", 'like', '%' .$keyword. '%')                      
           ->orWhere("email", 'like', '%' .$keyword. '%')                      
           ->orWhere("phone", 'like', '%' .$keyword. '%')                      
           ->orWhere("name", 'like', '%' .$keyword. '%')                      
           ->orWhere("message", 'like', '%' .$keyword. '%');
          });
      }
  return $query;
}	
}
