<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
class Projects extends Model
{
    protected $table = 'project_listing';
    public function scopeSearchByKeyword($query=null, $keyword=null, $type=null, $location=null, $developer=null,$size_min=null, $size_max=null, $bedroom=null, $price_min=null, $price_max=null){
		$query->where(function ($query) use ($keyword,$type, $location, $developer,$size_min, $size_max, $bedroom, $price_min, $price_max) {
            if(!empty($keyword)){
				$i = 1;
				foreach($keyword as $key){
					if((!empty($key['project_id'])) && (!empty($key['city_id']))){
						$query->where('project_listing.id',$key['project_id'])
						->orWhere('project_listing.city_id',$key['city_id']);
					}
					if(!empty($key['project_id'])){
						$query->where('project_listing.id',$key['project_id']);
					}
					if(!empty($key['city_id'])){
						$query->where('project_listing.city_id',$key['city_id']);
					}
					$i++;
				}
            }
            if(!empty($location)){
                $query->whereIn('project_listing.city_id', $location);                     
            }
            if(!empty($developer)){
                $query->whereIn('project_listing.developer_id', $developer);                     
            }
			if((!empty($size_min)) && (!empty($size_max))){
                $query->whereBetween('project_listing.area', [$size_min, $size_max]);
            }
            if(!empty($bedroom)){
                $query->whereIn('project_listing.bedroom', $bedroom)->orderByRaw("RAND()");
            }
			if(empty($price_min)){
				$price_min = 0;
			}
            if(!empty($price_max)){
                $query->whereBetween('project_listing.price', [$price_min, $price_max]);
            }
        });
		if(!empty($type)){
			if(!in_array('Any', $type)){
				if((in_array('apartment', $type)) || (in_array('villa', $type)) || (in_array('townhouse', $type))){
					$query->leftJoin('property_locations', 'project_listing.id', '=', 'property_locations.property_id');
				}
				$query->where(function ($query) use ($type){
					if((in_array('apartment', $type)) && (in_array('villa', $type)) && (in_array('townhouse', $type))){
						$query->where('property_locations.apartment','Apartments')
							->orWhere('property_locations.villa', 'villas')
							->orWhere('property_locations.villa', 'Townhouses')
							->where('property_locations.type', 'project');
					}elseif((in_array('apartment', $type)) && (in_array('villa', $type))){
						$query->where('property_locations.apartment','Apartments')
							->orWhere('property_locations.villa', 'villas')
							->where('property_locations.type', 'project');
					}elseif(in_array('apartment', $type)){
						$query->where('property_locations.apartment','Apartments')->where('property_locations.type', 'project');
					}elseif(in_array('villa', $type)){
						$query->where('property_locations.villa', 'Villas')->where('property_locations.type', 'project');
					}elseif(in_array('townhouse', $type)){
						$query->where('property_locations.villa', 'Townhouses')->where('property_locations.type', 'project');
					}else{
						$query->orWhereIn('project_listing.listing_type', $type)->orWhereIn('project_listing.occupancy', $type);	
					}
				});
			}
		}
        return $query;
    }
    public function scopeSearchByKeywordAdmin($query, $keyword,$developer_by,$country_for,$added_by, $id){ 
			 
            if($keyword!='' and $developer_by!='' and $country_for!='' and $added_by!=''){
                $query->where(function ($query) use ($keyword,$developer_by,$country_for,$added_by) {
                $query->orWhere("project_listing.ProjectName", $keyword)
                    ->orWhere("project_listing.developer_id", "$developer_by")
                    ->orWhere("project_listing.country", "$country_for")
                    ->orWhere("project_listing.user_id", "$added_by")
                    ->orWhere("project_listing.Description", 'like', '%' .$keyword. '%')
                    ->orWhere("project_listing.ProjectName", 'like', '%' .$keyword. '%');                      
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
					$query->where("project_listing.user_id", "$added_by");                      
				});
            }elseif ($id!=''){
				$query->where(function ($query) use ($id) {
					$query->where("project_listing.id", $id)
						->orWhere("project_listing.id", 'like', '%' .$keyword. '%')
						->orWhere("project_listing.id", 'like', $keyword. '%');
				});
            }else{
                $query->where(function ($query) use ($keyword) {
					$query->where("project_listing.id", $keyword)
					->orWhere("project_listing.ProjectName", $keyword)
					->orWhere("project_listing.Description", 'like', '%' .$keyword. '%')
                    ->orWhere("project_listing.ProjectName", 'like', $keyword. '%')
                    ->orWhere("project_listing.id", 'like', $keyword. '%');
                });
            }
 
        return $query;
    }	
	// more Filter
	public function scopeMoreFilter($query=null, $keyword=null, $type=null, $size_min=null, $size_max=null, $bedroom=null, $price_min=null, $price_max=null, $developer=null, $agent=null){ 
		
        $query->where(function ($query) use ($keyword,$type, $size_min, $size_max, $bedroom, $price_min, $price_max){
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
					$query->whereIn('project_listing.id',$projid)->orWhereIn('project_listing.city_id',$cityid)->orderBy('project_listing.city_id', 'asc');
				}
				if(!empty($projid)){
					$query->whereIn('project_listing.id',$projid)->orderBy('project_listing.city_id', 'asc');
				}
				if(!empty($cityid)){
					$query->whereIn('project_listing.city_id',$cityid)->orderBy('project_listing.city_id', 'asc');
				}
            }
			if((!empty($size_min)) && (!empty($size_max))){
                $query->whereBetween('project_listing.area', [$size_min, $size_max]);
            }
            if(!empty($bedroom)){
				$query->where(function ($q) use ($bedroom) {
					foreach($bedroom as $bed){
						$q->where("project_listing.bedroom", 'like', '%' .$bed. '%');
					}
				});
            }
			if(empty($price_min)){
				$price_min = 0;
			}
            if(!empty($price_max)){
                $query->whereBetween('project_listing.price', [$price_min, $price_max]);
            }
		});
		if(!empty($type)){
            $query->leftJoin('property_locations', 'project_listing.id', '=', 'property_locations.property_id');
			$query->where(function ($query) use ($type){
				if((in_array('Apartments', $type)) && (in_array('villas', $type)) && (in_array('Townhouses', $type))){
					$query->where('property_locations.apartment','Apartments')
						->orWhere('property_locations.villa', 'villas')
						->orWhere('property_locations.villa', 'Townhouses')
						->where('property_locations.type', 'project');
				}elseif((in_array('Apartments', $type)) && (in_array('villas', $type))){
					$query->where('property_locations.apartment','Apartments')
						->orWhere('property_locations.villa', 'villas')
						->where('property_locations.type', 'project');
				}elseif(in_array('Apartments', $type)){
					$query->where('property_locations.apartment','Apartments')
					->where('property_locations.apartment','!=','')
					->where('property_locations.apartment','!=',null)
					->where('property_locations.type', 'project');
				}elseif(in_array('villas', $type)){
					$query->where('property_locations.villa', 'Villas')->where('property_locations.type', 'project');
				}elseif(in_array('Townhouses', $type)){
					$query->where('property_locations.villa', 'Townhouses')->where('property_locations.type', 'project');
				}elseif(in_array('any', $type)){
					$query->where('property_locations.type', 'project');
				}else{
					$query->whereIn('project_listing.listing_type', $type)
						->orWhereIn('project_listing.occupancy', $type);
						//->orWhereIn('property_locations.occupancy', $type)
						//->orWhere('property_locations.type', 'project');
				}
			});
		}
		/////////////////////////////////////////
		if(!empty($developer)){
			$query->whereIn('project_listing.developer_id',$developer);
        }
		if(!empty($agent)){
			$query->whereIn('project_listing.agent_id',$agent);
        }
        return $query;
    }

}