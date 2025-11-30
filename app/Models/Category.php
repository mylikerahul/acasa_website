<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Category extends Model
{
   protected $table = 'ctaegory';

    protected $fillable = ['category_name', 'slug'];
	 public $timestamps = false;
	 public function scopeSearchByKeyword($query, $keyword){
			 
            if($keyword!=''){
                $query->where(function ($query) use ($keyword) {
                $query->orWhere("category_name", 'like', '%' .$keyword. '%')  
					  ->orWhere("slug", 'like', '%' .$keyword. '%');
                });
            }
        return $query;
    }
}
