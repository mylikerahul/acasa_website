<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Areas extends Model
{
   protected $table = 'Areas';

    protected $fillable = ['name','city','developer','Created','Upload'];
 
	
    public function scopeSearchByKeyword($query, $keyword){
			 
      if($keyword!=''){
          $query->where(function ($query) use ($keyword) {
          $query->orWhere("name", 'like', '%' .$keyword. '%')
           ->orWhere("city", 'like', '%' .$keyword. '%')                      
           ->orWhere("developer", 'like', '%' .$keyword. '%')                      
           ->orWhere("Created", 'like', '%' .$keyword. '%')                      
           ->orWhere("Upload", 'like', '%' .$keyword. '%') ;                    
          
          });
      }
  return $query;
}	
}
