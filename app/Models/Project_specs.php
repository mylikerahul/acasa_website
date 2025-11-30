<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_specs extends Model
{
    protected $table = 'project_specs';

/*
	public function scopeSearchByKeyword($query, $keyword,$purpose,$type,$added_by)
    { 
			 
            if($keyword!='' and $purpose!='' and $type!='' and $added_by!='')
            {
                $query->where(function ($query) use ($keyword,$purpose,$type,$added_by) {
                $query->where("status", "1")
                    ->where("property_purpose", "$purpose")
                    ->where("property_type", "$type")
                    ->where("user_id", "$added_by")
                    ->orWhere("address", 'like', '%' .$keyword. '%')
                    ->orWhere("property_name", 'like', '%' .$keyword. '%');                      
                });
            }
            elseif ($purpose!='' and $type!='' and $added_by!='') 
            {
                        $query->where(function ($query) use ($keyword,$purpose,$type,$added_by) {
                        $query->where("status", "1")
                            ->where("property_purpose", "$purpose")
                            ->where("property_type", "$type")                     
                            ->where("user_id", "$added_by");                      
                        });
            }
            elseif ($purpose!='' and $added_by!='') 
            {
                        $query->where(function ($query) use ($keyword,$purpose,$type,$added_by) {
                        $query->where("status", "1")->where("property_purpose", "$purpose");                     
                        $query->where("status", "1")->where("user_id", "$added_by");                      
                        });
            }
            elseif ($type!='' and $added_by!='') 
            {
                        $query->where(function ($query) use ($keyword,$purpose,$type,$added_by) {
                        $query->where("status", "1")->where("property_type", "$type");                      
                        $query->where("status", "1")->where("user_id", "$added_by");                      
                        });
            }
            elseif ($added_by!='') 
            {
                        $query->where(function ($query) use ($keyword,$purpose,$type,$added_by) {
                        $query->where("status", "1")->where("user_id", "$added_by");                      
                        });
            }
            else
            {
                $query->where(function ($query) use ($keyword,$purpose,$type,$added_by) {
                $query->where("status", "1")
                    ->where("address", 'like', '%' .$keyword. '%')
                    ->orWhere("property_name", 'like', '%' .$keyword. '%');                      
                });
            }
 
        return $query;
    }	
    
    */
    
}
