<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Jobs extends Model{
    protected $table = 'jobs';
    protected $fillable = ['title','description','type','link','seo_title','seo_desc', 'seo_keyword','status'];	

    public function scopeSearchByKeyword($query, $keyword){
			 
        if($keyword!=''){
            $query->where(function ($query) use ($keyword) {
            $query->orWhere("description", 'like', '%' .$keyword. '%')
                  ->orWhere("type", 'like', '%' .$keyword. '%')                      
                  ->orWhere("status", 'like', '%' .$keyword. '%') ;
            });
        }
    return $query;
}	
}