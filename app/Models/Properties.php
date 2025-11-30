<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
class Properties extends Model{
    
    protected $table = 'properties';
    public $timestamps = true;
    protected $fillable = ['p_id','project_id','listing_type','occupancy','qc','dld_permit','views','bathrooms','title_deep',
	'Spa_number','from_duration','to_duration','availability_type','RefNumber', 'user_id', 'developer', 'featured_property',
	'property_name','keyword','seo_title','meta_description','property_slug','property_type','location','property_purpose',
	'address','map_latitude','map_longitude','pincode','landmark','country','state_id','city_id', 'community_id',
	'sub_community_id','agent_id','building','description','property_features','featured_image','floor_media_ids', 
	'gallery_media_ids','developer_id','video_url','whatsapp_url','flooring','furnishing','video_code','price','price_end',
	'askprice','currency_id','bedroom','kitchen_room','guest_room','other_room','total_room','floor_no','lift','max_area',
	'min_area','area','area_end','area_size','amenities','parking','property_status','ReraNumber','unit','complete_date',
	'listing_agent_id','modify_by_admin','identifying_channel','marketing_channel','contact_channel','owner_id','owner_agreement',
	'owner_commision','owner_creation_date','owner_listing_date','exclusive_status','completion_date','vacating_date','documents_id',
	'status'];
 
	public function scopeSearchByKeyword($query=null, $keyword=null, $type=null, $location=null, $developer=null,$size_min=null, $size_max=null, $bedroom=null, $price_min=null, $price_max=null){ 
        if(!empty($type)){
            $query->leftJoin('property_locations', 'properties.id', '=', 'property_locations.property_id');
        }
        $query->where(function ($query) use ($keyword,$type, $location, $developer,$size_min, $size_max, $bedroom, $price_min, $price_max) {
            if($keyword != ''){
				$kid = substr($keyword,4);
                $kid1 = substr($keyword,2);
				$kid2 = $keyword;
				$key1 = strstr($keyword,',');
				$key2 = str_replace($key1, '', $keyword);
				
				$key3 = strstr($key2,'-');
				$key4 = str_replace($key3, '', $key2);
				$key = trim($key4);
				//->where("properties.status", "1")
				
				$query->where('properties.property_slug', $keyword)
				->orwhere('properties.city_id', $keyword)
				->orwhere("properties.address", 'like', '%' .$keyword. '%')
				->orWhere("properties.property_name", 'like', '%' .$keyword. '%')
				->orWhere("properties.property_name", 'like', '%' .$keyword)
				->orWhere("properties.property_name", 'like', $keyword. '%')
				
				->orWhere("properties.property_name", 'like', '%' .$key. '%')
				->orWhere("properties.property_name", 'like', '%' .$key)
				->orWhere("properties.property_name", 'like', $key. '%')
				
				->orWhere('properties.id', $kid)
				->orWhere('properties.id', $kid1)
				->orWhere('properties.id', $kid2);
            }
            
            if(!empty($type)){
				if(in_array('Any', $type)){
					$query->where('property_locations.type', 'property');
				}
                if(in_array('apartment', $type)){
                    $query->where('property_locations.apartment', 'like', '%Apartment%')
                    ->orWhere('property_locations.apartment', 'like', '%Apartment')
            		->orWhere('property_locations.apartment', 'like', 'Apartment%')
            		->where('property_locations.type', 'property');
                }
                if(in_array('villa', $type)){
                    $query->where('property_locations.villa', 'Villa')
            		->where('property_locations.type', 'property');
                }
                if(in_array('townhouse', $type)){
                    $query->orWhere('property_locations.villa', 'Townhouse')
            		->where('property_locations.type', 'property');
                }
				$tc = count($type);
				if($tc > 1){
					$query->orWhereIn('properties.listing_type', $type)
					->orWhereIn('properties.occupancy', $type)
					->orWhereIn('property_locations.occupancy', $type);
				}else{
					$type = $type[0];
					if($type !='apartment' && $type !='villa' && $type !='townhouse'){
						$query->where('properties.listing_type', $type)
						->orWhere('properties.occupancy', $type)
						->orWhere('property_locations.occupancy', $type);
					}
				}
            }
            if((!empty($size_min)) && (!empty($size_max))){
                $query->whereBetween('properties.area', [$size_min, $size_max]);
            }
            if(!empty($bedroom)){
                $query->whereIn('properties.bedroom', $bedroom)->orderBy('properties.bedroom', 'asc');
            }
            if((!empty($price_min)) && (!empty($price_max))){
                $query->whereBetween('properties.price', [$price_min, $price_max]);
            }
        });
        return $query;
    }
	
	// Home search New functionality
	public function scopeHomeSearch($query=null, $keyword=null, $type=null, $size_min=null, $size_max=null, $bedroom=null, $price_min=null, $price_max=null){ 
		
        $query->where(function ($query) use ($keyword,$type, $size_min, $size_max, $bedroom, $price_min, $price_max) {
			if(!empty($keyword)){
				$projid = array();
				$cityid = array();
				foreach($keyword as $key){
					if(!empty($key['project_id'])){
						$projid[] = $key['project_id'];
					}
					if(!empty($key['city_id'])){
						$cityid[] = $key['city_id'];
					}
				}
				if((!empty($projid)) && (!empty($cityid))){
					$query->whereIn('properties.project_id',$projid)->orWhereIn('properties.city_id',$cityid)->orderBy('properties.city_id', 'asc');
				}
				if(!empty($projid)){
					$query->whereIn('properties.project_id',$projid)->orderBy('properties.city_id', 'asc');
				}
				if(!empty($cityid)){
					$query->whereIn('properties.city_id',$cityid)->orderBy('properties.city_id', 'asc');
				}
            }
			if((!empty($size_min)) && (!empty($size_max))){
                $query->whereBetween('properties.area', [$size_min, $size_max]);
            }
            if(!empty($bedroom)){
                $query->whereIn('properties.bedroom', $bedroom)->orderByRaw("RAND()");
            }
			if(empty($price_min)){
				$price_min = 0;
			}
            if(!empty($price_max)){
                $query->whereBetween('properties.price', [$price_min, $price_max]);
            }
		});
		
		if(!empty($type)){
			if(!in_array('Any', $type)){
				$query->leftJoin('property_locations', 'properties.id', '=', 'property_locations.property_id');
				$query->where(function ($query) use ($type){
					if((in_array('apartment', $type)) && (in_array('villa', $type)) && (in_array('townhouse', $type))){
						$query->where('property_locations.apartment','Apartment')
							->orWhere('property_locations.villa', 'villa')
							->orWhere('property_locations.villa', 'Townhouse')
							->where('property_locations.type', 'property');
					}elseif((in_array('apartment', $type)) && (in_array('villa', $type))){
						$query->where('property_locations.apartment','Apartment')
							->orWhere('property_locations.villa', 'villa')
							->where('property_locations.type', 'property');
					}elseif(in_array('apartment', $type)){
						$query->where('property_locations.apartment','Apartment')->where('property_locations.type', 'property');
					}elseif(in_array('villa', $type)){
						$query->where('property_locations.villa', 'Villa')->where('property_locations.type', 'property');
					}elseif(in_array('townhouse', $type)){
						$query->where('property_locations.villa', 'Townhouse')->where('property_locations.type', 'property');
					}elseif(in_array('any', $type)){
						$query->where('property_locations.type', 'property');
					}else{
						$query->whereIn('properties.listing_type', $type)
							->orWhereIn('properties.occupancy', $type)
							->orWhereIn('property_locations.occupancy', $type);	
					}
				});
			}
		}
        return $query;
    }
	
	public function scopeSearchByKeywordAdmin($query, $keyword,$developer_by,$country_for,$added_by, $id){ 
			 
		if($keyword!='' and $developer_by!='' and $country_for!='' and $added_by!=''){
			$query->where(function ($query) use ($keyword,$developer_by,$country_for,$added_by) {
			$query->orWhere("properties.property_name", $keyword)
				->orWhere("properties.developer_id", "$developer_by")
				->orWhere("properties.country", "$country_for")
				->orWhere("properties.user_id", "$added_by")
				->orWhere("properties.Description", 'like', '%' .$keyword. '%')
				->orWhere("properties.property_name", 'like', '%' .$keyword. '%');                      
			});
		}elseif ($developer_by!=''){
			$query->where(function ($query) use ($developer_by) {
				$query->where("developer_id", "$developer_by");                     
			});
		}elseif ($country_for!=''){
			$query->where(function ($query) use ($country_for) {
				$query->where("country", "$country_for");                      
			});
		}elseif ($added_by!=''){
			$query->where(function ($query) use ($added_by) {
				$query->where("properties_listing.user_id", "$added_by");                      
			});
		}elseif ($id!=''){
			$query->where(function ($query) use ($id) {
				$query->where("properties.id", $id)
					->orWhere("properties.id", 'like', '%' .$keyword. '%')
					->orWhere("properties.id", 'like', $keyword. '%');
			});
		}else{
			$query->where(function ($query) use ($keyword) {
				$keyword = trim(strtolower($keyword));
				if((strpos($keyword, 'bed') !== false) || (strpos($keyword, ' bed') !== false) || (strpos($keyword, 'bedroom') !== false) || (strpos($keyword, ' bedroom') !== false)){
					$bed = str_replace('bedroom', '', $keyword);
					$bed = str_replace('bed', '', $bed);
					$query->where("properties.bedroom", $keyword)
					->orWhere("properties.bedroom", 'like', '%' .$bed. '%');
					
				}else{
				   $query->where("properties.id", $keyword)
					->orWhere("properties.property_name", $keyword)
					->orWhere("properties.Description", 'like', '%' .$keyword. '%')
					->orWhere("properties.property_name", 'like', $keyword. '%')
					->orWhere("properties.id", 'like', $keyword. '%'); 
				}
				
			});
		}

	return $query;
}	

	// more Filter
	public function scopeMoreFilter($query=null, $keyword=null, $type=null, $size_min=null, $size_max=null, $bedroom=null, $price_min=null, $price_max=null, $developer=null, $agent=null){ 
		
        $query->where(function ($query) use ($keyword,$type, $size_min, $size_max, $bedroom, $price_min, $price_max) {
			if(!empty($keyword)){
				$projid = array();
				$cityid = array();
				foreach($keyword as $key){
					if(!empty($key['project_id'])){
						$projid[] = $key['project_id'];
					}
					if(!empty($key['city_id'])){
						$cityid[] = $key['city_id'];
					}
				}
				if((!empty($projid)) && (!empty($cityid))){
					$query->whereIn('id',$projid)->orWhereIn('city_id',$cityid)->orderBy('city_id', 'asc');
				}
				if(!empty($projid)){
					$query->whereIn('id',$projid)->orderBy('city_id', 'asc');
				}
				if(!empty($cityid)){
					$query->whereIn('city_id',$cityid)->orderBy('city_id', 'asc');
				}
            }
			if((!empty($size_min)) && (!empty($size_max))){
                $query->whereBetween('area', [$size_min, $size_max]);
            }
			if(!empty($bedroom)){
				$query->where(function ($q) use ($bedroom) {
					foreach($bedroom as $bed){
						$q->orWhere("properties.bedroom", 'like', '%' .$bed. '%');
					}
				});
            }
			if(empty($price_min)){
				$price_min = 0;
			}
            if(!empty($price_max)){
                $query->whereBetween('price', [$price_min, $price_max]);
            }
		});
		
		if(!empty($type)){
            $query->leftJoin('property_locations', 'properties.id', '=', 'property_locations.property_id');
			$query->where(function ($query) use ($type){
				if((in_array('Apartments', $type)) && (in_array('villas', $type)) && (in_array('Townhouses', $type))){
					$query->where('property_locations.apartment','Apartment')
						->orWhere('property_locations.villa', 'Villa')
						->orWhere('property_locations.villa', 'Townhouse')
						->where('property_locations.type', 'property');
				}elseif((in_array('Apartments', $type)) && (in_array('villas', $type))){
					$query->where('property_locations.apartment','Apartment')
						->orWhere('property_locations.villa', 'Villa')
						->where('property_locations.type', 'property');
				}elseif(in_array('Apartments', $type)){
					$query->where(['property_locations.apartment'=>'Apartment','property_locations.type'=> 'property']);
				}elseif(in_array('villas', $type)){
					$query->where(['property_locations.villa'=> 'Villa','property_locations.type'=> 'property']);
				}elseif(in_array('Townhouses', $type)){
					$query->where(['property_locations.villa'=> 'Townhouse','property_locations.type'=> 'property']);
				}elseif(in_array('any', $type)){
					$query->where('property_locations.type', 'property');
				}else{
					$query->whereIn('properties.listing_type', $type)
						->orWhereIn('properties.occupancy', $type)
						->orWhereIn('property_locations.occupancy', $type);	
				}
			});
		}
		/////////////////////////////////////////
		if(!empty($developer)){
			$query->whereIn('properties.developer_id',$developer);
        }
		if(!empty($agent)){
			$query->whereIn('properties.agent_id',$agent);
        }
        return $query;
    }

}