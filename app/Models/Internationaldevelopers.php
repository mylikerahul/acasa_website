<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Internationaldevelopers extends Model
{
     protected $table = 'internationaldevelopers';
    protected $fillable = ['name','ceo_name','email','mobile','address','year_established','country','website','responsible_agent',
	'image','total_project', 'total_project_withus', 'total_url', 'informations', 'seo_slug', 'seo_title', 'seo_keywork', 
	'seo_description', 'status'];
	public function scopeSearchByKeyword($query, $keyword){
			 
            if($keyword!=''){
                $query->where(function ($query) use ($keyword) {
                $query->orWhere("name", 'like', '%' .$keyword. '%')
					  ->orWhere("ceo_name", 'like', '%' .$keyword. '%')                      
					  ->orWhere("email", 'like', '%' .$keyword. '%')                      
					  ->orWhere("mobile", 'like', '%' .$keyword. '%')                      
					  ->orWhere("address", 'like', '%' .$keyword. '%')                      
					  ->orWhere("year_established", 'like', '%' .$keyword. '%')                      
					  ->orWhere("country", 'like', '%' .$keyword. '%')                      
					  ->orWhere("website", 'like', '%' .$keyword. '%')                      
					  ->orWhere("responsible_agent", 'like', '%' .$keyword. '%')                      
					  ->orWhere("informations", 'like', '%' .$keyword. '%');
                });
            }
        return $query;
    }	
}
