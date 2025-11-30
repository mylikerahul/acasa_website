<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Community extends Model{
	protected $table = 'community';
	protected $fillable = ['id','community_id','name','country_id','state_id','city_id','slug','latitude','longitude',
	'img','school_img','hotel_img','hospital_img','train_img','bus_img','description','top_community','top_projects',
	'featured_project','related_blog','properties','similar_location','sales_diretor','seo_slug','seo_title','seo_keywork',
	'seo_description','featured','status'];
	public $timestamps = false;
    public function scopeSearchByKeyword($query, $keyword){
			 
            if($keyword!=''){
                $query->where(function ($query) use ($keyword) {
                $query->orWhere("name", 'like', '%' .$keyword. '%')
					  ->orWhere("slug", 'like', '%' .$keyword. '%')                      
					  ->orWhere("description", 'like', '%' .$keyword. '%')                      
					  ->orWhere("seo_slug", 'like', '%' .$keyword. '%')                      
					  ->orWhere("seo_title", 'like', '%' .$keyword. '%')                      
					  ->orWhere("seo_keywork", 'like', '%' .$keyword. '%')                      
					  ->orWhere("seo_description", 'like', '%' .$keyword. '%');
                });
            }
        return $query;
    }
}
