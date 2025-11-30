<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquire extends Model
{
    protected $table = 'enquire';

    protected $fillable = ['contact_id','property_id','project_item_id','item_type','type',
    'source','agent_id','country','priority','quality','contact_type','agent_activity',
    'admin_activity','listing_type','exclusive_status','construction_status','state_id',
    'community_id','sub_community_id','project_id','building','price_min',
    'price_max','bedroom_min','bedroom_max','contact_source','lead_source',
    'property_image','message','resume','drip_marketing','status',
    'contact_date','lead_status','lost_status','created_at','updated_at'];
 
    public function scopeSearchByKeyword($query, $keyword){
        if($keyword!=''){
			$query->leftJoin('contact_us', 'contact_us.id', '=', 'enquire.contact_id');
            $query->where(function ($query) use ($keyword) {
            $query->orWhere("enquire.contact_id", 'like', '%' .$keyword. '%')
                  ->orWhere("enquire.id", str_replace('EN', '',$keyword))                      
                  ->orWhere("contact_us.email", $keyword)                      
                  ->orWhere("contact_us.phone", 'like', '%' .$keyword. '%')                      
                  ->orWhere("contact_us.name", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.property_id", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.project_item_id", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.item_type", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.type", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.source", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.agent_id", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.country", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.priority", 'like', '%' .$keyword. '%')       
                  ->orWhere("enquire.quality", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.contact_type", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.agent_activity", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.admin_activity", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.listing_type", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.exclusive_status", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.construction_status", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.state_id", 'like', '%' .$keyword. '%')        
                  ->orWhere("enquire.community_id", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.sub_community_id", 'like', '%' .$keyword. '%')       
                  ->orWhere("enquire.project_id", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.building", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.price_min", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.price_max", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.bedroom_min", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.bedroom_max", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.contact_source", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.lead_source", 'like', '%' .$keyword. '%')   
                   ->orWhere("enquire.message", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.resume", 'like', '%' .$keyword. '%')       
                  ->orWhere("enquire.drip_marketing", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.status", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.contact_date", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.price_max", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.lost_status", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.created_at", 'like', '%' .$keyword. '%')                      
                  ->orWhere("enquire.updated_at", 'like', '%' .$keyword. '%')                      
                 ->orWhere("enquire.property_image", 'like', '%' .$keyword. '%');
                  
            });
        }
    return $query;
}	
}
	
	
