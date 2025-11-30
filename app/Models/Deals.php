<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deals extends Model
{
   protected $table = 'deals';

    protected $fillable = ['Closing_IDs','Listing','Buyers','Sellers','Sales_Price','Target_Closing'];
 
	
    public function scopeSearchByKeyword($query, $keyword){
			 
      if($keyword!=''){
          $query->where(function ($query) use ($keyword) {
          $query->orWhere("Closing_IDs", 'like', '%' .$keyword. '%')
           ->orWhere("Listing", 'like', '%' .$keyword. '%')                      
           ->orWhere("Buyers", 'like', '%' .$keyword. '%')                      
           ->orWhere("Sellers", 'like', '%' .$keyword. '%')                      
           ->orWhere("Sales_Price", 'like', '%' .$keyword. '%')                      
           ->orWhere("Target_Closing", 'like', '%' .$keyword. '%');
          });
      }
  return $query;
}	
}
