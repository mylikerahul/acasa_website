<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCommunity extends Model{
    protected $table = 'sub_community';
    protected $fillable = ['id','country_id','state_id','city_id','community_id','direction','name','slug','img','latitude','longitude',
	'description','top_community','top_projects','featured_project','related_blog','properties','similar_location','sales_diretor',
	'seo_slug','seo_title','seo_keywork','seo_description','status'];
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
