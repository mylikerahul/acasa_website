<?php
namespace App\Http\Controllers;
use Auth;
use App\Models\User;
use App\Models\Properties;
use App\Models\SavedProperty;
use App\Models\Projects;
use App\Models\PropertyGallery;
use App\Models\Property_locations;
use App\Models\Enquire;
use App\Models\Webcontrol;
use App\Models\Tour;
use App\Models\Types;
use App\Models\Developers;
use App\Models\Location;
use App\Models\City;
use App\Models\Cron;
use App\Models\ContactUs;
use App\Models\Country;
use App\Models\State;
use App\Models\SubCommunity;
use App\Models\Community;
use App\Models\Leads;
use App\Models\Specification;
use App\Models\Propertiescity;
use App\Models\Commercialamenities;
use App\Models\Minareaunit;
use App\Models\Maxareaunit;
use App\Models\Propertiesage;
use App\Models\PropertieType;
use App\Models\Propertiespricerooms;
use App\Models\Indiapropertymeta;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\URL;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Session;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Crypt; 
use Mail;
use PDF;
class PropertiesController extends Controller{
    public function index(){  
    	$count =0;
		$query = Properties::where(['properties.status'=>'1']);
			$query->leftJoin('properties_prices as pp', 'properties.id', '=', 'pp.property_id')
			->leftJoin('properties_metadata as pm', 'properties.id', '=', 'pm.property_id' )
			->select('properties.id as pro_id','properties.*', 'pp.*','pm.*')
			->orderBy('properties.id', 'desc');
		$count = $query->count();
		$properties = $query->paginate(getcong('pagination_limit'));
		$property_list_type = DB::table('property_list_type')->get();
        if(getcong('all_properties_layout')=='rows'){
            return view('pages.properties_rows',compact('properties'));
        }else if(getcong('all_properties_layout')=='grid_side'){
            return view('pages.properties_grid_sidebar',compact('properties'));
        }else{
            return view('pages.properties_grid',compact('properties', 'count', 'type_data', 'location_data','property_list_type'));
        }
    }
    public function saved(){ 
	   $country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'India'; 
	    $country_id = '103';
		if($country=='India'){
		    $country_id = '103';
		}else if($country=='Dubai'){
		    $country_id = '250';
		}
		$properties = array();
		$count = 0;
        if(!empty(Auth::user()->id)){
            $log_id = Auth::user()->id;
            $saved_property =  SavedProperty::where('user_id', $log_id)->get();
            $count =  SavedProperty::where('user_id', $log_id)->get()->count();
            
        }
		$property_list_type = PropertieType::all();
        return view('pages.properties_saved',compact('saved_property', 'count','property_list_type'));
    }
	public function single_properties($slug,$id=null){ 
		$country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'India';
        $country_id = '250';
		if($country=='India'){
		    $country_id = '103';
		}else if($country=='Dubai'){
		    $country_id = '250';
		}
        $decrypted_id = ($id)? Crypt::decryptString($id) : $slug;
        if(!empty($id)){
            $projects = Properties::findOrFail($decrypted_id);
        }elseif(!empty($slug)){
            $projects = Properties::where('property_slug', $slug)->firstOrFail();
        }else{
            abort('404');
        }
        
    	//if($country_id == 250){
            $developer = \App\Models\Internationaldevelopers::where('id', $projects->developer_id)->first();
        //}else{
        //    $developer = \App\Models\Developers::where('id', $projects->developer_id)->first();
        //}
        $property_plans = DB::table('payment_plan')->where('status','1')->get();
        $similar_projects = Properties::where('id', '!=', $projects->id)->where('status','1')->orderBy('id','desc')->take(3)->get();
        $similar_location_projects = Properties::where(array('properties.city_id'=>$projects->city_id))->where('properties.id','!=',$projects->id)->where('properties.status','1')->orderBy('id','desc')->take(3)->get();
        
        return view('pages.single_properties',compact('projects','developer','similar_projects','similar_location_projects','property_plans'));
    }	
    public function top_menu($slug){ 
	    $country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'India'; 
		if($country=='India'){
		    $country_id = '103';
		}else if($country=='Dubai'){
		    $country_id = '250';
		}
		
		$country_id = '250';
        $blogs          = DB::table('blogs')->where('status', 1)->orderBy('id', 'desc')->limit(3)->get();
        $type_data      = Types::where(['slug'=> $slug])->first();
        $location_data  = Location::where('slug', $slug)->first(); 
        $filter = [];
        $filter_like = [];
        $join_filter =[];

		if(!empty($type_data)){
			$query = Properties::where(['properties.status'=>'1','properties.property_type'=>$type_data->id, 'properties.country'=>$country_id])
			->leftJoin('properties_prices as pp', 'properties.id', '=', 'pp.property_id')
			->leftJoin('properties_metadata as pm', 'properties.id', '=', 'pm.property_id' )
			->leftJoin('property_types as pt', 'properties.property_type', '=', 'pt.id')
			->select('properties.id as pro_id','properties.*', 'pp.*','pm.*','pt.types')
			->orderBy('properties.id', 'desc')->groupBy('project_id');;
			$count = $query->count();
			$properties = $query->paginate(getcong('pagination_limit'));
		}else if(!empty($location_data)){
			$query = Properties::where(['properties.status'=>'1','properties.location'=>$location_data->id, 'properties.country'=>$country_id])
			->leftJoin('properties_prices as pp', 'properties.id', '=', 'pp.property_id')
			->leftJoin('properties_metadata as pm', 'properties.id', '=', 'pm.property_id')
			->leftJoin('property_types as pt', 'properties.property_type', '=', 'pt.id')
			->select('properties.id as pro_id','properties.*', 'pp.*','pm.*','pt.types')
			->orderBy('properties.id', 'desc')->groupBy('project_id');
			$count = $query->count();
			$properties = $query->paginate(getcong('pagination_limit'));
		}else if(strtolower($slug)=='rent' || strtolower($slug)=='properties-for-sale-in-dubai' || strtolower($slug)=='sell-your-property-in-dubai'){
			$pid = '';
			if(!empty($_REQUEST['sort'])){
				$pid =$_REQUEST['sort'];
			}
			$query = Properties::where('country', 250)->where('status', 1)->where('price', '!=', '');
			if($pid=='featured'){
                $query->where('properties.featured_property', 1);
            }
			if($pid=='high_price'){
                $query->orderBy('properties.price', 'desc');
            }
            if($pid=='low_price'){
                $query->orderBy('properties.price', 'asc');
            }
            if($pid=='latest'){
                $query->orderBy('properties.id', 'desc');
            }
            if($pid=='older'){
                $query->orderBy('properties.id', 'asc');
            }else{
				$query->orderBy('properties.id', 'desc');	
			}
			//$query->inRandomOrder();
			$query->groupBy('project_id');
			$count = $query->count();
			$properties = $query->paginate(12);
		}else if(strtolower($slug)=='rent' || strtolower($slug)=='soldout-properties-in-dubai'){
		    $filter['properties.status'] = '7';
		    $query = Properties::where(['country'=> 250, 'status'=>7]);
			$count = $query->count();
			$properties = $query->paginate(12);
		}else if($slug == 'ready-to-move-in' || $slug == 'ready-to-move-in-apartments-for-sale-in-dubai'){
			$pid = '';
			if(!empty($_REQUEST['sort'])){
				$pid =$_REQUEST['sort'];
			}
		    $filter['properties.occupancy'] = 'Ready to move';
		    $query = Properties::where(['properties.country'=> 250, 'properties.occupancy'=>'Ready to move', 'status'=>'1']);
			if($pid=='featured'){
                $query->orderBy('properties.featured_property', 'desc');
            }
			if($pid=='high_price'){
                $query->orderByRaw('LPAD(properties.price, 36, 0) desc');
            }
            if($pid=='low_price'){
                $query->orderByRaw('LPAD(properties.price, 36, 0) asc');
            }
            if($pid=='latest'){
                $query->orderBy('properties.id', 'desc');
            }
            if($pid=='older'){
                $query->orderBy('properties.id', 'asc');
            }else{
				$query->orderBy('properties.id', 'ASC');	
			}
			$query->groupBy('project_id');
			$count = $query->count();
			$properties = $query->paginate(12);
		}else if($slug == 'new-developments'){
		    $filter['properties.listing_type'] = 'Off plan';
		    $query = Properties::where(['country'=> 250, 'listing_type'=>'Off plan', 'status'=>'1']);
			$count = $query->count();
			$properties = $query->paginate(12);
		}else if($slug == 'exclusive-sale'){
		    $filter['properties.exclusive_status'] = 'Exclusive';
		    $filter['properties.listing_type']     = 'Resale';
		    $query = Properties::where(['exclusive_status'=>'Exclusive', 'listing_type'=>'Resale', 'status'=>'1'])
			//->inRandomOrder()->orderBy('properties.id', 'ASC');
			->groupBy('project_id');
			$count = $query->count();
			$properties = $query->paginate(12);
		}else if($slug == 'exclusive-properties'){
		    $filter['properties.exclusive_status'] = 'Exclusive';
		    $query = Properties::where(['exclusive_status'=>'Exclusive', 'status'=>'1'])
			//->inRandomOrder()->orderBy('properties.id', 'ASC');
			->groupBy('project_id');
			$count = $query->count();
			$properties = $query->paginate(12);
		}else if($slug == 'under-construction' || $slug == 'under-construction-apartments-for-sale-in-dubai'){
		    $filter['properties.occupancy'] = 'under construction';
		    $query = Properties::where(['country'=> 250, 'occupancy'=>'under construction', 'status'=>'1'])
			//->inRandomOrder()->orderBy('properties.id', 'ASC');
			->groupBy('project_id');
			$count = $query->count();
			$properties = $query->paginate(12);
		}else if($slug == 'apartments-for-sale-in-dubai' || $slug == 'apartments-in-dubai'){
            $filter_like['property_locations.apartment'] = 'Apartments';
    		$query = Properties::select('properties.*')->leftJoin('property_locations', 'properties.id', '=', 'property_locations.property_id')
    		->where('properties.country', 250)
    		->where("property_locations.apartment", 'like', '%Apartments%')
            ->orWhere("property_locations.apartment", 'like', '%Apartments')
    		->orWhere("property_locations.apartment", 'like', 'Apartments%')
    		->where('properties.status', 1)
			//->inRandomOrder()->orderBy('properties.id', 'ASC');
			->groupBy('project_id');
    		$count = $query->count();
    		$properties = $query->paginate(12);
    	}else if($slug == 'villas-in-dubai' || $slug == 'villas-for-sale-in-dubai'){
            $filter['property_locations.villa'] = 'Villa';
    		$query = Properties::select('properties.*')
    		->leftJoin('property_locations', 'properties.id', '=', 'property_locations.property_id')
    		->where("property_locations.villa", 'Villa')
    		->where(['properties.country'=> 250, 'property_locations.type'=> 'property'])->where('properties.status', 1)
			//->inRandomOrder()->orderBy('properties.id', 'ASC');
			->groupBy('project_id');
    		$count = $query->count();
    		$properties = $query->paginate(12);
    	}else if($slug == 'townhouse-in-dubai' || $slug == 'townhouse-for-sale-in-dubai'){
            $filter['property_locations.villa'] = 'Townhouse';
			
    		$query = Properties::select('properties.*')
			->leftJoin('property_locations', 'properties.id', '=', 'property_locations.property_id')
    		->where(['properties.country'=> 250, 'property_locations.type'=> 'property'])
    		->where("property_locations.villa", 'Townhouse')
			->where('properties.status', 1)
			//->inRandomOrder()
			->groupBy('project_id');
			//->orderBy('properties.id', 'ASC');
			
    		$count = $query->count();
    		$properties = $query->paginate(12);
    	}else if($slug == 'penthouse-in-dubai' || $slug == 'penthouse-for-sale-in-dubai'){
            $filter['property_locations.apartment'] = 'Penthouse';
    		$query = Properties::select('properties.*')->leftJoin('property_locations', 'properties.id', '=', 'property_locations.property_id')
    		->where(['properties.country'=> 250, 'property_locations.type'=> 'property'])
    		->where("property_locations.apartment", 'Penthouse')->where('properties.status', 1)
			//->inRandomOrder()->orderBy('properties.id', 'ASC');
			->groupBy('project_id');
    		$count = $query->count();
    		$properties = $query->paginate(12);
    	}else if($slug == 'commercial-properties-for-sale-in-dubai'){
            $join_filter['property_locations.user_commercial'] = '!=0';
            $join_filter['property_locations.commercial'] = '!=0';
    		$query = Properties::select('properties.*')->leftJoin('property_locations', 'properties.id', '=', 'property_locations.property_id')
    		->where(['properties.country'=> 250, 'property_locations.type'=> 'property'])
    		->where("property_locations.user_commercial", '!=', '0')
            ->orWhere("property_locations.commercial", '!=', '0')->where('properties.status', 1)
			//->inRandomOrder()->orderBy('properties.id', 'ASC');
			->groupBy('project_id');
    		$count = $query->count();
    		$properties = $query->paginate(12);
    	}else if($slug == 'residential-properties-for-sale-in-dubai'){
            $join_filter['property_locations.residential'] = '!=0';
    		$query = Properties::select('properties.*')->leftJoin('property_locations', 'properties.id', '=', 'property_locations.property_id')
    		->where(['properties.country'=> 250, 'property_locations.type'=> 'property'])
    		->where("property_locations.residential", '!=', '0')->where('properties.status', 1)
			//->inRandomOrder()->orderBy('properties.id', 'ASC');
			->groupBy('project_id');
    		$count = $query->count();
    		$properties = $query->paginate(12);
    	}else if($slug == 'residential-apartments-for-sale-in-dubai'){
            $join_filter['property_locations.residential'] = '!=0';
            $filter['property_locations.apartment'] = 'apartment';
    		$query = Properties::select('properties.*')->leftJoin('property_locations', 'properties.id', '=', 'property_locations.property_id')
    		->where(['properties.country'=> 250, 'property_locations.type'=> 'property'])
    		->where("property_locations.residential", '!=', '0')
    		->where("property_locations.apartment",'apartment')->where('properties.status', 1);
    		$count = $query->count();
    		$properties = $query->paginate(12);
    	}else if(strtolower($slug)=='locations'){
		     $query = Community::where(['community.status'=>'1', 'community.country_id'=>$country_id]);
		     $query->leftjoin('country', 'country.id','=','community.country_id');
		     $query->leftjoin('cities', 'cities.id','=','community.city_id');
		     $query->select('community.*','cities.name as city_name','country.name as country_name');
             $query->orderBy('community.id', 'desc');
			$locations = $query->get();
			$count = count($locations);
            return view('pages.locations',compact('locations','count', 'country_id'));
            exit();
		}else{
			
			$projects = Properties::where('property_slug', $slug)->first();
			$property_slug = (!empty($projects->property_slug))? $projects->property_slug : '';
			
			if($property_slug !=''){
				$developer = \App\Models\Internationaldevelopers::where('id', $projects->developer_id)->first();
				$property_plans = DB::table('payment_plan')->where('status','1')->get();
				$similar_projects = Properties::where('id', '!=', $projects->id)->where('status','1')->orderBy('id','desc')->take(3)->get();
				$similar_location_projects = Properties::where(array('properties.city_id'=>$projects->city_id))->where('properties.id','!=',$projects->id)->where('properties.status','1')->orderBy('id','desc')->take(3)->get();
				return view('pages.single_properties',compact('projects','developer','similar_projects','similar_location_projects','property_plans'));
				exit();
			}else{
				
				$page = Webcontrol::where('slug', $slug)->first();
				if(!empty($page->id)){
					if($page->slug == 'sitemap'){
						
						$apartments = Projects::select('project_listing.*')
							->leftJoin('property_locations', 'project_listing.id', '=', 'property_locations.property_id')
							->where(['project_listing.country'=> 250, 'property_locations.type'=> 'project'])
							->where("property_locations.apartment",'apartments')
							->where('project_listing.status', 1)->get();
							
						$apartments_c = Projects::distinct()->select('project_listing.*')
							->leftJoin('property_locations', 'project_listing.id', '=', 'property_locations.property_id')
							->where(['project_listing.country'=> 250, 'property_locations.type'=> 'project'])
							->where("property_locations.apartment",'apartments')
							->where('project_listing.status', 1)->get();
							
						$villas = Projects::select('project_listing.*')
							->leftJoin('property_locations', 'project_listing.id', '=', 'property_locations.property_id')
							->where("property_locations.villa", 'Villas')
							->where(['project_listing.country'=> 250, 'property_locations.type'=> 'project'])
							->where('project_listing.status', 1)->get();
						
						$villas_c = Projects::distinct()->select('project_listing.*')
							->leftJoin('property_locations', 'project_listing.id', '=', 'property_locations.property_id')
							->where("property_locations.villa", 'Villas')
							->where(['project_listing.country'=> 250, 'property_locations.type'=> 'project'])
							->where('project_listing.status', 1)->get();
						$project_s = Projects::where(['status'=>'1','country'=>250])->get();
						
						$properties = Properties::distinct()
							->where('country', 250)
							->where('status', 1)
							->where('price', '!=', '')
							->inRandomOrder()
							->orderBy('properties.id', 'ASC')
							->get();
							
						return view('pages.site_map',compact('page', 'apartments', 'apartments_c', 'villas', 'villas_c', 
						'project_s', 'properties'));
					}else{
						return view('pages.page',compact('page'));
					}
				}else{
					abort('404');
				}
				exit();
			}
		}
		$property_list_type = PropertieType::all();
		$agent = User::findOrFail(1);
		
        if(getcong('all_properties_layout')=='rows'){
            return view('pages.properties_rows',compact('properties'));
        }else if(getcong('all_properties_layout')=='grid_side'){
            return view('pages.properties_grid_sidebar',compact('properties'));
        }else{
            return view('pages.properties_grid',compact('properties', 'count','agent', 'type_data', 'location_data','property_list_type', 'blogs', 
            'filter','filter_like','join_filter'));
        }
    }
    public function load_more_property(Request $request){
        $get_from = $request->input('get_from');
		$loaded_items = explode(',',$request->input('loaded_items'));
        $col = (!empty($request->input('col')))? $request->input('col') : '';
        $load_item = (!empty($request->input('load_item')))? $request->input('load_item') : 12;
		$status = (!empty($request->input('status')))? $request->input('status') : 1;
        $img_class='card-img-top mh-active';
        if(!empty($request->input('city_id'))){
            $city_id = $request->input('city_id');
            $properties =  Properties::where(['city_id'=>$city_id, 'status'=>$status])->inRandomOrder()->orderBy('id', 'ASC')->offset($get_from)->limit($load_item)->get();
        }else if(!empty($request->input('developer_id'))){
            $developer_id = $request->input('developer_id');
            $properties =  Properties::where(['developer_id'=>$developer_id, 'status'=>$status])->inRandomOrder()->orderBy('id', 'ASC')->offset($get_from)->limit($load_item)->get();
            $img_class='img-responsive';
        }else if(!empty($request->input('agent_id'))){
            $agent_id = $request->input('agent_id');
            $properties =  Properties::where(['agent_id'=>$agent_id, 'status'=>$status])->inRandomOrder()->orderBy('id', 'ASC')->offset($get_from)->limit($load_item)->get();
            $img_class='img-responsive';
        }else{
            $filter         = (!empty($request->input('filter')))? $request->input('filter') : '';
            $filter_like    = (!empty($request->input('filter_like')))? $request->input('filter_like') : '';
            $join_filter    = (!empty($request->input('join_filter')))? $request->input('join_filter') : '';
            //$query = Properties::select('properties.*')->leftJoin('property_locations', 'properties.id', '=', 'property_locations.property_id');
		    $query = Properties::where('properties.country', 250);
			
			$where = array();
		    if($filter !=''){
		        foreach(json_decode($filter) as $key=>$val){ $where[$key] = $val;}
                $query->where($where);
            }
            if($join_filter !=''){
		        foreach(json_decode($join_filter) as $key=>$val){ $where[$key] = $val;}
                $query->where($where);
            }
            if($filter_like !=''){
		        foreach(json_decode($filter_like) as $key=>$val){ 
		            $query->where($key, 'like', '%'.$val.'%');
		            $query->orWhere($key, 'like', $val.'%');
		            $query->orWhere($key, 'like', $val.'%');
		        }
            }
			if(!empty($request->input('short_by'))){
				$pid = $request->input('short_by');
				//
				if($pid=='featured'){
					$query->orderBy('properties.featured_property', 'desc');
				}
				if($pid=='high_price'){
					$query->orderByRaw('LPAD(properties.price, 36, 0) desc');
				}
				if($pid=='low_price'){
					$query->orderByRaw('LPAD(properties.price, 36, 0) asc');
				}
				if($pid=='latest'){
					$query->orderBy('properties.id', 'desc');
				}
				if($pid=='older'){
					$query->orderBy('properties.id', 'asc');
				}else{
					$query->orderBy('properties.id', 'ASC');	
				}
				//				
			}else{
				$query->orderBy('featured_image', 'desc');   
			}
			$query->groupBy('project_id');
			/*
			$properties = $query->where('properties.status', $status)->where(['properties.country'=> 250, 'property_locations.type'=> 'property'])->where('properties.price', '!=', '')
            ->inRandomOrder()->offset($get_from)->limit($load_item)->get();
			*/
			//->offset($get_from)
			$properties = $query->where('properties.status', $status)->where('properties.price', '!=', '')
            ->limit($load_item)->whereNotIn('id', $loaded_items)->get();
            }
        $html = '';
        $i = 1;
$html = '';

foreach ($properties as $property) {
    if ($col == 2) {
        $ccl = ($i % 2) ? 'pl-0 pr-12' : 'pl-12 pr-0';
        $html .= '<div class="col-12 col-xl-6 col-md-6 col-xxl-6 col-sm-12 col-xs-12 pb-24 ' . $ccl . ' m-pl-0 m-pr-0">';
    } else {
        // 3-column logic
        $position = ($i - 1) % 3;
        if ($position === 0) {
            $ccl = 'pl-0 pr-12';
        } elseif ($position === 1) {
            $ccl = 'pl-12 pr-12';
        } else {
            $ccl = 'pl-12 pr-0';
        }
        $html .= '<div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 col-xxl-4 pb-15 ' . $ccl . ' mpr-0 item_property" item-id="' . $property->id . '">';
    }

    $html .= property_item($property);
    $html .= '</div>';
    $i++;
}
        echo $html;
    }
    public function load_more_projects(Request $request){
        $get_from = $request->input('get_from');
        $loaded_items = explode(',',$request->input('loaded_items'));
        $get_to = 1;
        $limit = 12;
		$status = (!empty($request->input('status'))) ? $request->input('status') : 1;
		//
        $query = Projects::where(['status'=> $status, 'country'=>250]);
        if(!empty($request->input('city_id'))){
            $query->where('city_id', $request->input('city_id')); 
            $limit = 2;
        }
        if(!empty($request->input('developer_id'))){
            $query->where('developer_id', $request->input('developer_id')); 
            $limit = 2;
        }
        if(!empty($request->input('agent_id'))){
            $query->where('agent_id', $request->input('agent_id')); 
            $limit = 2;
        }
		//(!empty($_GET['short_by'])) || (
        if(!empty($request->input('short_by'))){
			$sort = $request->input('short_by');
			if($sort=='high_price' || $sort == 'price_end'){
                $query->where('price', '!=', '')->orderByRaw('LPAD(price, 136, 0) desc');
            }else if($sort=='low_price' || $sort=='price'){
                $query->where('price', '!=', '')->orderByRaw('LPAD(price, 136, 0) asc');
            }else{
				$query->orderBy($sort, 'desc'); 
			}			
	    }else{
	        $query->orderBy('featured_image', 'desc');   
	    }
		$projects = $query->offset($get_from)->limit($limit)->whereNotIn('id', $loaded_items)->get();
        $html = '';
        $pi = 1;
		$html = '';

		foreach($projects as $item) {
			$position = ($pi - 1) % 3;

			if ($position === 0) {
				$pclass = 'pl-0 pr-12'; // 1st in row
			} elseif ($position === 1) {
				$pclass = 'pl-12 pr-12'; // 2nd in row
			} else {
				$pclass = 'pl-12 pr-0'; // 3rd in row
			}

			$html .= product_item($item, 4, $pclass);
			$pi++;
		}

        echo $html;
		
    }
    public function load_more_blogs(Request $request){
        $get_from = $request->input('get_from');
        $blogs = DB::table('blogs')->where('status', 1)->offset($get_from)->limit(3)->get();
        $html = '';
        foreach($blogs as $blog){
	            $title = $blog->title;
				$tlen = strlen($title);
				if($tlen > 35){
					$title = substr($title, 0, 35).'...';
				}else{
					$title = $title;
				}  
	            $link = url('/blogs/'.$blog->slug);
	            $img = (!empty($blog->imageurl))? url('/public/upload/blogs/').'/'.$blog->imageurl.'.jpg' : URL::asset('public/upload/gallery/default_property.gif'); 
	            $d=strtotime($blog->publish_date);
				$publish_date = date("d M y", $d);
				$year = date("y", $d);
				$publish_date = (!empty($publish_date))? $publish_date : '';
				$desktop_btn_txt = $blog->category;
				$writer = (!empty($blog->writer))? $blog->writer :1;
				$user = getUserInfo($writer);
				$writer = $user->full_name;
				$img_path ='';
				if(!empty($user->image_icon)){
					$img_path = url('public/upload/members/'.$user->image_icon).'-s.jpg'; 
				}else{
					$img_path = url('public/assets/no-image.png');
				}
				$arrow = url('/public/assets/arrow-top.png');
				
	            $html .='<div class="col-12 col-xl-6 col-md-6 col-xxl-6 col-sm-6 col-xs-6 pl-0 bpr-30 mp-0 tp-1">
							<div class="row mpb-15 mpt-15">
								<div class="col-12 p-0">
									<a class="link" href="'.$link.'">
										<div class="crop" style="background-image:url('.$img.')"></div>
									</a>
								</div>
								<div class="col-12 blog-border" style="border-top:0;border-left:1px solid #CACACA">
									<div class="exclusive-container">
										<a href="{{$link}}" class="btn white-btn font-captal">'.$desktop_btn_txt.'</a>
									</div>
									<a class="link blog-title1 m-0" href="'.$link.'">
										<div class="row">
											<div class="col-10 p-0">'.$title.'</div>
											<div class="col-2 p-0">
												<img src="'.$arrow.'" class="pull-right p-10">
											</div>
										</div>
									</a>
									<div class="row " style="padding-top:24px;">
										<div class="col p-0" style="flex: 0 0 0%">
											<img style="border-radius: 100%;width:40px; height:40px;" src="'.$img_path.'">
										</div>
										<div class="col-10 pr-0 tpw-60">	
											<span class="p-0">
												<div class="auther">'.$writer.'</div>
												<div class="publish_date">'.$publish_date.'</div>
											</span>
										</div>
									</div>
								</div>
							</div>
						</div>
        	        ';
	    }
        echo $html;
    }
    public function search_property(Request $request){
        $country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'India'; 
	    $country_id = '250';
	    $country=='Dubai';
		if($country=='India'){
		    $country_id = '103';
		}else if($country=='Dubai'){
		    $country_id = '250';
		}
    
        $query = Projects::leftJoin('property_locations', function($join) {
		$join->on('project_listing.id', '=', 'property_locations.property_id');
    })->where(['project_listing.status'=>'1','project_listing.country'=>$country_id, 'property_locations.type'=>'project']);
        if(!empty($request->input('prod_title'))){
            $prod_title= $request->input('prod_title');
            $query->Where(function ($q) use($prod_title) {
                 for($i = 0; $i < count($prod_title); $i++){
                    $q->orwhere('project_listing.ProjectName', 'like',  '%' . $prod_title[$i]);
                    $q->orwhere('project_listing.ProjectName', 'like',  $prod_title[$i] .'%');
                    $q->orwhere('project_listing.ProjectName', 'like',  '%' . $prod_title[$i] .'%');
                 }      
            });
        }
        if(!empty($request->input('for_prop'))){
            $pt = $request->input('for_prop');
            $query->Where(function ($q) use($pt) {
                for($i = 0; $i < count($pt); $i++){
                    $q->orwhere('project_listing.listing_type', $pt[$i]);
                }
            });
        }
        if(!empty($request->input('property_type'))){
            $pt = implode(',', $request->input('property_type'));
            $query->Where(function ($q) use($pt) {
                    $q->orwhere('property_locations.apartment', 'like',  '%' . $pt);
                    $q->orwhere('property_locations.apartment', 'like',  $pt .'%');
                    $q->orwhere('property_locations.apartment', 'like',  '%' . $pt .'%');
                    
                    $q->orwhere('property_locations.villa', 'like',  '%' . $pt);
                    $q->orwhere('property_locations.villa', 'like',  $pt .'%');
                    $q->orwhere('property_locations.villa', 'like',  '%' . $pt .'%');
            });
        }
        if(!empty($request->input('rooms'))){
            $pt = implode(',', $request->input('rooms'));
            $query->Where(function ($q) use($pt) {
            $q->orwhere('project_listing.bedroom', 'like',  '%' . $pt);
            $q->orwhere('project_listing.bedroom', 'like',  $pt .'%');
            $q->orwhere('project_listing.bedroom', 'like',  '%' . $pt .'%');
            });
        }
        if(!empty($request->input('min_price')) && !empty($request->input('max_price'))){
            $query->whereBetween('project_listing.price',array($request->input('min_price'),$request->input('max_price')));
        }
        if(!empty($request->input('area')) && !empty($request->input('max_area'))){
            $query->where('project_listing.area', '<=', $request->input('min_area'));
            $query->where('project_listing.area_end', '>=', $request->input('max_area'));
        }
			$query->orderBy('project_listing.id', 'desc');
			$count = $query->count();
			$projects = $query->paginate(getcong('pagination_limit'));
			
			$property_list_type = PropertieType::all();
			$slug = '';
			$location_data = Location::where('slug', $slug)->first(); 
			$type_data =    Types::where(['slug'=> $slug,'property_for'=> $country])->first();
            $agent = User::findOrFail(1);
        return view('pages.search_projects',compact('projects', 'count', 'agent', 'type_data', 'location_data','property_list_type'));
    }
    //save single property
    public function saveProperty(Request $request){
        $pid = $request->input('pid');
        $uid = $request->input('uid');
        $data = array(
                'user_id'  =>  $uid,
                'property_id'  =>  $pid,
            );
            $insert = DB::table('saved_property')->insert($data);
            if($insert)
            {
                echo " Property Successfully Saved..";
            }else{
                echo " Failed !!! Please try again..";
            }
    }
    //filter property from properties grid page
    public function getPropertyTypeListType(Request $request){
        $pid = $request->input('pid');
        $pid = Crypt::decryptString($pid);
        if(is_numeric($pid))
        {
            $query = Properties::where(['properties.status'=>'1','properties.property_type'=>$pid])
			->leftJoin('properties_prices as pp', 'properties.id', '=', 'pp.property_id')
			->leftJoin('properties_metadata as pm', 'properties.id', '=', 'pm.property_id' )
			->leftJoin('property_types as pt', 'properties.property_type', '=', 'pt.id')
			->select('properties.id as pro_id','properties.*', 'pp.*','pm.*','pt.types')
			->orderBy('properties.id', 'desc');
			$count = $query->count();
			$properties = $query->paginate(getcong('pagination_limit'));  
        }else{
            if($pid=='featured')
            {
                $query = Properties::where(['properties.status'=>'1','properties.featured_property'=>1]);
            }else{
                $query = Properties::where(['properties.status'=>'1']);
            }
            
            $query->leftJoin('properties_prices as pp', 'properties.id', '=', 'pp.property_id');
			$query->leftJoin('properties_metadata as pm', 'properties.id', '=', 'pm.property_id' );
			$query->select('properties.id as pro_id','properties.*', 'pp.*','pm.*');
            
            if($pid=='high_price')
            {
                $query->orderBy('pp.listing_price', 'desc');
            }
            if($pid=='low_price')
            {
                $query->orderBy('pp.listing_price', 'asc');
            }
            if($pid=='latest')
            {
                $query->orderBy('properties.id', 'desc');
            }
            if($pid=='older')
            {
                $query->orderBy('properties.id', 'asc');
            }
            
			
			
			$count = $query->count();
			$properties = $query->paginate(getcong('pagination_limit'));
            
        }
			
		  $i= 1; 
        	if(!empty($properties)){
        
            foreach($properties as  $property){
        	$j = 4;
        	$i2 = '';		
        	if($i > 3){
        		$j = $j + 2;
        		if($j == 6 && $i == 5){$i2 = ' i2';}
        		if($i > 5){
        			$i = 1;
        			$j = 4;
        			$i2 = '';
        		}
        	}
        	$url = url($property->property_slug.'/'.Crypt::encryptString($property->pro_id));
        	$default_image = url('upload/gallery/default_property.gif');
        	
        	
        echo'
        <div class="property-box col-xs-12 col-sm-'.$j.' col-md-'.$j.''.$i2.' box_'.$j.' ">
                <div class="inner-box container1">';
        			 $property_gallery_images = property_gallery($property->pro_id); 
        			if(count($property_gallery_images)>0){
        			echo'<div class="item-carousel">
                        <div>';
        			}
        			
        			echo'<a href="'.$url .'" class="img-container">';
        			
                     if(!empty($property->featured_image)){
                        echo '<img class="image" src="'.$property->featured_image.'" alt="Image of Property"> ';
                     }else{
                        echo '<img class="image" src="'.$default_image .'" alt="Image of Property"> ';
                     }
        			echo'</a>';
        			if(count($property_gallery_images)>0){
        			echo'</div>';
        			}
        		
        			if(count($property_gallery_images)>0){
        				foreach($property_gallery_images as $gallery_img){
        				    $image_name = url('upload/gallery/'.$gallery_img->image_name);
        					if($gallery_img->added_by=='api'){
        					echo'<div>
        							<a href="'.$url.'" class="img-container">
        							<img class="image" src="'.$gallery_img->image_name.'" />
        							</a>
        						</div>';
        				}else{
        					echo'	<div>
        							<a href="'.$url.'" class="img-container">
        								<img class="image" src="'.$image_name .'" />
        							</a>
        						</div>';
        				}
        			}
        			}
        			if(count($property_gallery_images)>0){
        			echo '</div>';
        			}
        			
                  echo'<div class="bottom-sec">
        			<a href="'.$url.'" class="img-container">';
        				if($property->listing_price){
        					echo'<span class="price">Asking Price '.getcong("currency_sign").' '.$property->listing_price.'</span>';
                        }
        				echo'<div class="location">'. str_limit($property->property_name,15) .' '. str_limit($property->address,20) .'</div>
        				<div class="like_item">
        					<i class="fa fa-heart-o i1" aria-hidden="true"></i>
        					<i class="fa fa-heart i2" aria-hidden="true"></i>
        				</div>
        			</a>
                  </div>
                </div>
              </div>
             ';
        	 $i++;
            }
             }else{
        		echo '<p class="text-center">No Record Found...</p>';
        	}
    }
    public function featuredproperties(){  
    	$properties = Properties::where(['status'=>'1','featured_property'=>'1'])->orderBy('id', 'desc')->paginate(getcong('pagination_limit'));
    	
        if(getcong('featured_properties_layout')=='rows')
        {
            return view('pages.featured_properties_rows_sidebar',compact('properties'));
        }
        else if(getcong('featured_properties_layout')=='grid_side')
        {
            return view('pages.featured_properties_grid_sidebar',compact('properties'));
        }   
        else
        {
           return view('pages.featured_properties_grid',compact('properties'));
        }

        
    }
    public function saleproperties(){  
    	$properties = Properties::where(['status'=>'1','property_purpose'=>'Sale'])->orderBy('id', 'desc')->paginate(getcong('pagination_limit'));
    	
        if(getcong('sale_properties_layout')=='rows')
        {
            return view('pages.sale_properties_rows_sidebar',compact('properties'));
        }
        else if(getcong('sale_properties_layout')=='grid_side')
        {
            return view('pages.sale_properties_grid_sidebar',compact('properties'));
        }   
        else
        {
           return view('pages.sale_properties_grid',compact('properties'));
        }        
    }
    public function rentproperties(){  
    	$properties = Properties::where(['status'=>'1','property_purpose'=>'Rent'])->orderBy('id', 'desc')->paginate(getcong('pagination_limit'));
    	
        if(getcong('rent_properties_layout')=='rows')
        {
            return view('pages.rent_properties_rows_sidebar',compact('properties'));
        }
        else if(getcong('rent_properties_layout')=='grid_side')
        {
            return view('pages.rent_properties_grid_sidebar',compact('properties'));
        }   
        else
        {
           return view('pages.rent_properties_grid',compact('properties'));
        }
         			    
        return view('pages.rentproperties',compact('properties'));
    }
    public function propertiesbytype($slug){  
    	$type_data=Types::where('slug',$slug)->first();
    	$properties = Properties::where(['status'=>'1','property_type'=>$type_data->id])->orderBy('id', 'desc')->paginate(getcong('pagination_limit'));
    	if(!$properties){
            abort('404');
        }
    	$type=$type_data->types;
    	 			    
        return view('pages.propertiesbytype',compact('properties','type'));
    }
    public function map_property_urlset($id){   
        $property = Properties::findOrFail($id);
        
         return redirect($property->property_slug.'/'.Crypt::encryptString($property->id));
    }
    public function agentscontact(Request $request){
    	$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		$rule=array(
		'name' => 'required|regex:/^[\pL\s\-]+$/u',
		'email' => 'required|email',
		'phone' => 'required|numeric|min:0|not_in:0',
		);
		if($inputs['type'] != 'download_broucher'){
			$rule['message'] = 'required';
		}
		$validator = \Validator::make($data,$rule);
		
		if ($validator->fails()){
				return redirect()->to(url()->previous() . '#enq_error')->withErrors($validator->messages())->withInput();
		} 
		/* Zoho Code */
		$lead_source = 'Request for info';
		if(!empty($inputs['type'])){
			if($inputs['type'] == 'download_broucher'){
				$lead_source = 'Download Brochure';
			}
		}
		$msg = (!empty($inputs['message']))? $inputs['message'] : '';
		$curl = curl_init();
		curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://flow.zoho.in/60038965257/flow/webhook/incoming?zapikey=1001.0180d30dad4a335f69e9b1da2f2f4bdf.fd3ae0a0da21f05ae052d2f99575c94a&isdebug=false',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>'{
			"name":"'.$inputs['name'].'",
			"email":"'.$inputs['email'].'",
			"phone":"'.$inputs['phone'].'",
			"lead_source":"'.$lead_source.'",
			"property_id":"'.$inputs['property_id'].'",
			"property_name":"",
			"message":"'.$msg.'"}',
		CURLOPT_HTTPHEADER => array(
		'Content-Type: application/json',
		'Cookie: _zcsr_tmp=a8bf29ac-f9cd-4c97-a0fa-237c6d1aab27; zalb_2dadff71a3=ea4a4e0e055cede2e1b340f725883b69; zipccn=a8bf29ac-f9cd-4c97-a0fa-237c6d1aab27'
		),
		));

		$response = curl_exec($curl);

		curl_close($curl);
		/* End Zoho Code */
		
		
        $cron = new Cron;
		$cron->inputs = json_encode($inputs);
    	$cron->method_for = 'agentscontact';
	    if($cron->save()){
			if($inputs['type'] == 'download_broucher'){
				if(!empty($inputs['request_from_project_landing'])){
					\Session::flash('success_sent', 1);
					\Session::flash('scuccess_enq_header', 'Request For More Information');
					\Session::flash('scuccess_enq_content', '<h4>Our team is sharing Complete Information</h4>');
					\Session::flash('scuccess_enq_footer', 'Close');
					return \Redirect('thank-you');
				}else{
					echo 1;
				}
			}
			if($inputs['type'] == 'enquire'){
			   \Session::flash('enquire_smg', 'Thanks for contacting us!');
			   \Session::flash('success_sent', 1);
				\Session::flash('scuccess_enq_header', 'Request For More Information');
				\Session::flash('scuccess_enq_content', '<h4>Our team is sharing Complete Information</h4>');
				\Session::flash('scuccess_enq_footer', 'Close');
				return \Redirect::back(); 
			}
			if($inputs['type'] == 'contact_agent'){
				\Session::flash('contact_agent', 'Thanks for contacting us!');
				return \Redirect::back();
			} 
			if($inputs['type'] == 'sales'){
				\Session::flash('sales', 'Thanks for contacting us!');
				return \Redirect::back();
			} 
			if($inputs['type'] == 'request_info'){
				\Session::flash('success_sent', 1);
				\Session::flash('scuccess_enq_header', 'Request For More Information');
				\Session::flash('scuccess_enq_content', '<h4>Our team is sharing Complete Information</h4>');
				\Session::flash('scuccess_enq_footer', 'Close');
				return \Redirect::back();
			}
		}
	}
    public function save_tour(Request $request){
    	$data =  \Input::except(array('_token'));
	    $inputs = $request->all();
        $enquire = new tour;
        
        $project_name = (!empty($inputs['project_name']))? $inputs['project_name'] : NULL;
    	$refrence = (!empty($inputs['refrence']))? $inputs['refrence'] : NULL;
    	$location = (!empty($inputs['location']))? $inputs['location'] : NULL;
    	$property_id = (!empty($inputs['property_id']))? $inputs['property_id'] : NULL;
    	$agent_id = (!empty($inputs['agent_id']))? $inputs['agent_id'] : NULL;
    	$first_name = (!empty($inputs['first_name']))? $inputs['first_name'] : NULL;
    	$last_name = (!empty($inputs['last_name']))? $inputs['last_name'] : NULL;
    	$email = (!empty($inputs['email']))? $inputs['email'] : NULL;
    	$phone = (!empty($inputs['phone']))? $inputs['phone'] : NULL;
    	$contact_type = (!empty($inputs['contact_type']))? $inputs['contact_type'] : NULL;
    	$time = (!empty($inputs['time']))? $inputs['time'] : NULL;
    	$status = 1;
    	
    	$enquire->project_name = $project_name;
    	$enquire->refrence = $refrence;
    	$enquire->location = $location;
    	$enquire->property_id = $property_id;
    	$enquire->agent_id = $agent_id;
    	$enquire->first_name = $first_name;
    	$enquire->last_name = $last_name;
    	$enquire->email = $email;
    	$enquire->phone = $phone;
    	$enquire->contact_type = $contact_type;
    	$enquire->time = $time;
    	$enquire->status = $status;
	    $enquire->save();
	     
	    $data_email = array(
            'project_name' => $project_name,
            'refrence' => $refrence,
            'location' => $location,
            'property_id' => $property_id,
            'agent_id' => $agent_id,
            'first_name'=>$first_name,
            'last_name'=>$last_name,
            'email'=>$email,
            'phone'=>$phone,
            'contact_type'=>$contact_type,
            'time'=>$time
        );    
        try{
            Mail::send('emails.tour', $data_email, function($message)use($inputs, $data) {
            $message->to(getcong('contact_us_email'), getcong('site_name'))
            ->bcc('uis.mahendra@gmail.com', getcong('site_name'))
            ->from(getcong('site_email'), getcong('site_name'))
            ->subject('Tour Sheduled - Luxiador');
            });
        }catch(JWTException $exception){
            $this->serverstatuscode = "0";
            $this->serverstatusdes = $exception->getMessage();
        }
        if (Mail::failures()) {
             $this->statusdesc  =   "Error sending mail";
             $this->statuscode  =   "0";
        }else{
           $this->statusdesc  =   "Message sent Successfully";
           $this->statuscode  =   "1";
        }
        \Session::flash('success_sent', 'Thank you for Scheduling Tour with us!');
		\Session::flash('scuccess_enq_header', 'Schedule a tour');
		\Session::flash('scuccess_enq_content', '<h4>Thank you for Scheduling Tour with us!</h4>');
		\Session::flash('scuccess_enq_footer', 'Close');
        return \Redirect::back();
    }
	public function search(Request $request){
	    $input 	= $request->input();
		$keyword = (!empty($input['keyword']))? $input['keyword'] : '';
		$type = (!empty($input['type']))? $input['type'] : '';
		$size_min = (!empty($input['size_min']))? $input['size_min'] : '';
		$size_max = (!empty($input['size_max']))? $input['size_max'] : '';
		$bedroom = (!empty($input['bedroom']))? $input['bedroom'] : '';
		$price_min = (!empty($input['price_min']))? $input['price_min'] : '';
		$price_max = (!empty($input['price_max']))? $input['price_max'] : '';
			$properties = Properties::SearchByKeyword($keyword, $type, $size_min, $size_max, $bedroom, $price_min, $price_max)->where('properties.status','1')->limit(12)->get();
			$html = '<div class="row pt-70 pb-24 mp-20 mpb-10" id="load_more_data">';
                    $i= 1;
                    $pc = 0;
                	if(!$properties->isEmpty()){
                	    $pc = count($properties);
                        foreach($properties as $it => $property){
                        $id= (!empty($property->id))? $property->id : 0;
                        $pp_id = (!empty($property->id))? $property->id : 0;
                        $link = url($property->property_slug .'/');
                       $html .='<div class="col-xl-4 col-md-4 col-xxl-4 col-sm-12 col-xs-12 pl-0 pb-36 mpr-0">
                			<div class="card border-0" style="width: 100%;background-color: #000;">
                			    <div class="card-header card_mobile">
                    			  	<label class="card_label"><input type="checkbox" class="form-check-input" id="pro_'.$id.'" onclick="add_to_compair_property('.$id.', \'property\')"> <label class="text-black">Compare</label></label>
                    			</div>
                			    <a href="'.$link.'" class="img-container">';
                        		$pmg = \App\Models\Media::where(['module_id'=>$id,'module_type'=>'property','featured'=> 1])->first();
                        		$name = str_limit($property->property_name, 35);
								$default = url('/public/upload/gallery/default_property.gif');
                                if(!empty($pmg->path)){
                                    $path = url('/public/upload/media/thumbnail/'.$pmg->path);
									$path1 = url('/public/upload/media/'.$pmg->path);
									
									$mfile = public_path().'/upload/media/thumbnail/'.$pmg->path;
									$mfile1 = public_path().'/upload/media/'.$pmg->path;
                        			if(file_exists($mfile)){
										$html .='<img class="card-img-top mh-active" src="'.$path.'" alt="'.$name.'" />';
									}elseif(file_exists($mfile1)){
										$html .='<img class="card-img-top mh-active" src="'.$path1.'" alt="'.$name.'" />';
									}else{
										$html .='<img class="card-img-top mh-active" src="'.$default.'" alt="'.$name.'" />';
									}
                                }else{
                                     $html .='<img class="card-img-top mh-active" src="'.$default.'" alt="'.$name.'" />';
                                }
                                $uid = (!empty(Auth::user()->id))? Auth::user()->id : 0;
                			    $html .='</a>
                			    <div class="card-body card-body-abs w-100">
            			  			<label class="fs-price pull-right">';
                						if($property->price != 'NULL' && $property->price != ''){
                						    $html .=getcong('currency_sign').''.number_format($property->price);
                						}
                					$html .='</label>
                                </div>
                            </div>
                            <div class="row p-15 top-less-border">
                            <div class="sec-1 row p-0">';
                            $cl = '';
        			        $uid = (!empty(Auth::user()->id))? Auth::user()->id : 0;
        			        if($uid !=0){
        			            /* */
            			        $like = \App\Models\SavedProperty::where(['type'=>'property', 'user_id'=>$uid ])->where('property_id', $pp_id)->first();
            			        $lpid = (!empty($like->property_id))? $like->property_id : 0;
            			        if($lpid == $pp_id){
            			            $cl = 'clicked';
            			        }
        			        }
        			        
        			        $ltype ='';
        				    if(!empty($property->listing_type)){
        				        if($property->listing_type =='Rental'){
        				            $ltype = 'For Rent';
        				        }
        				        if($property->listing_type =='Resale'){
        				            $ltype = 'For Sale';
        				        }
        				        if($property->listing_type =='Off plan'){
        				            $ltype = 'New Development';
        				        }
        				    }
                			$hart_class = $cl.' '.($cl == 'clicked')? 'fa-heart' : 'fa-heart-o';
                			$html .='<div class="col-8 text-start p-0">
                			            <span class="btn-yellow fs-14">'.$ltype.'</span>
                			        </div>
                			        <div class="col-4 text-end p-0">
            			  			    <i style="cursor: pointer;" class="pull-end fa text-gray hart-icon '.$hart_class.'" id="fav_icon2_'.$pp_id.'" onclick="add_to_favorite('.$id.','.$uid.', \'property\')"  aria-hidden="true"></i>
            			  			</div>
        			    	    </div>
                		    	<div class="col-12 p-0">';
                		    	        if(!empty($property->project_id)){
                        				    $gpd = get_project_byid($property->project_id);
                        				    $name= (!empty($gpd->name))? $gpd->name : '';
                        				}else{
                        				    $name = $property->building;
                        				}
                        				$lname = strlen($name);
                		    		if($lname > 22){ $name.'..';}else{ $name = $name;}
                		    		$html .='<h5><b><a href="'.$link.'" class="link">'.$name.'</a></b></h5>';
                		    		$location  = '';
                		    		if(!empty($property->community_id)){ 
                		    		    $gsc = get_sub_community_data($property->community_id);
                		    		    $location  = (!empty($gsc->name))? $gsc->name.', ' : '';
                		    		}
                		    		if(!empty($property->city_id)){ 
                		    		    $gcd = get_community_data($property->city_id);
                		    		    $location .= (!empty($gcd->name))? $gcd->name : '';
                		    		}
                		    		$llen = strlen($location);
                		    		if($llen > 33){ $location.'..';}else{ $location = $location;}
                		    		$html .='<p class="card-text">'.$location.'</p>';
                		    		
                		    	    $ltype =(!empty($property->occupancy))? $property->occupancy : '';
                				    $area_size = (!empty($property->area_size))? $property->area_size : 2;
                				    $asize_id = get_area_size_id($area_size);
                				    
                				    $bed_icon = url('public/assets/bed.png');
                				    $bed_icon = '<div class="icon-c"><img src="'.$bed_icon.'" class="card-icon" alt="bed" /></div> ';
                				    
                				    $pro_icon = url('public/assets/building.png');
                				    $pro_icon = '<div class="icon-c"><img src="'.$pro_icon.'" class="card-icon" alt="property" /></div> ';
                				    
                				    $siz_icon = url('public/assets/area_size.png');
                				    $siz_icon = '<div class="icon-c"><img src="'.$siz_icon.'" class="card-icon" alt="area" /></div> ';
                				    $bedroom = (!empty($property->bedroom))? $bed_icon .''. str_replace('1 bedrooms', '1 bedroom', $property->bedroom) : '';
                				    $html .='<p class="card-text" style="text-align: right; font-size: 12px;"> 
                		    	    <div class="p-icon-c fs-12">
                		    	        '.$bedroom.'
                		    	    </div>
                		    	    <div class="p-icon-c fs-12">';
                		    	    $location = Property_locations::where(['property_id'=> $property->id, 'type'=>'property'])->first();
            						if((!empty($location->apartment)) || (!empty($location->villa)) || (!empty($location->user_commercial)) || (!empty($location->land))){
            						    $apartment = (!empty($location->apartment))? str_replace(',', ', ', $location->apartment) : '';
            						    $apartment .= (!empty($location->villa))? str_replace(',', ', ',$location->villa) : '';
            						    $apartment .= (!empty($location->user_commercial))? str_replace(',', ', ',$location->user_commercial) : '';
            						    $apartment .= (!empty($location->land))? str_replace(',', ', ',$location->land) : '';
                    					$html .= $pro_icon .' '.$apartment;
                                    }
									$area =number_format($property->area).' ';  
									$area .= (!empty($asize_id->name))? $asize_id->name : ''; 
									if($property->area_end !=''){ 
										$area .=' To '. $property->area_end .''. (!empty($asize_id->name))? $asize_id->name : ''; 
									}
                                    
                		    	    $html .='</div>
                		    	    <div class="p-icon-c fs-12">'. $siz_icon.''. $area .'
                		    	    </div>
                		    	    </p>
                		    	</div>
                            </div>
                        </div>';
                	    $i++;
		            }
                    }else{
                		$html .= '<p class="text-center">No Record Found...</p>';
                	} 
                
                $html .='</div>';
				if($pc > 12){
					$html .='<center class="pb-70">
							<input type="hidden" id="count_property" value="0" />
							<input type="hidden" id="counter" value="0" />
							<button onclick="load_more_property()" class="btn btn-primary" id="sale_button1" style="width: 186px; border: 2px solid black;">Show More Results</a>
						</center>';
				}
				echo $html;
    }
    public function filterProperties($id){
        if(is_numeric($id)){
            $query = Properties::where(['properties.status'=>'1','properties.property_type'=>$id]);
        }else{
            $query = Properties::where(['properties.status'=>'1','properties.property_purpose'=>$id]);
        }
			$query->leftJoin('properties_prices as pp', 'properties.id', '=', 'pp.property_id')
			->select('properties.id', 'properties.featured_image','properties.property_purpose','properties.property_slug', 'properties.description','properties.address','properties.property_name', 'pp.listing_price')
			->where('properties.status','1')->orderBy('properties.id', 'desc');
			$count = $query->count();
			$properties = $query->paginate(getcong('pagination_limit'));
			
		$property_list_type = PropertieType::all();
        if(getcong('all_properties_layout')=='rows'){
            return view('pages.properties_rows',compact('properties'));
        }else if(getcong('all_properties_layout')=='grid_side'){
            return view('pages.properties_grid_sidebar',compact('properties'));
        }else{
            return view('pages.properties_grid',compact('properties', 'count', 'property_list_type'));
        }
        
    }
    public function my_properties(){  
        if(!Auth::user())
         {
            \Session::flash('flash_message', 'Login required!');

            return redirect('login');
         }
         
        if(Auth::user()->usertype=='Admin')
        {
            return redirect('admin/properties');
        }
        else
        {
            $user_id=Auth::user()->id;
            
            $propertieslist = Properties::where('user_id',$user_id)->where('status','1')->orderBy('id','desc')->paginate(getcong('pagination_limit'));
        }
         
          
        return view('pages.my_properties',compact('propertieslist'));
    }
    public function property_by_location($id, $slug){
        $city = Location::where(array('locations.slug'=>$slug,'locations.id'=>$id))
                ->leftjoin('country','country.id','=','locations.country_id')
                ->select('locations.*','country.name as country_name')
                ->first();
        $city_id = $city->id;
        
        $properties = Properties::where(['properties.status'=>'1','properties.location'=>$city_id])
             ->leftJoin('properties_prices as pp', 'properties.id', '=', 'pp.property_id')
			->select('properties.id', 'properties.featured_image','properties.property_purpose','properties.property_slug', 'properties.description','properties.address','properties.property_name', 'pp.listing_price')
			->orderBy('properties.id', 'desc')
			->get();
        return view('pages.property_by_location',compact('city','properties'));
    }
	public function home_search(Request $request){
	    $input 	= $request->input();
		if(!empty($input['request_from'])){
			$s_keyword = array();
			if(!empty($input['keyword'])){
				if (strpos($input['keyword'], ',') !== false) {
					$s_keyword = explode(",",$input['keyword']);
				}else{
				   $s_keyword[] = $input['keyword']; 
				}
			}
			$input['keyword'] = $s_keyword;
		}
		//
		$keyword = array();
		if(!empty($input['keyword'])){
			$keyw= $input['keyword'];
			foreach($keyw as $word){
				$proj = get_project_byname($word);
				$comd = get_community_data_byname($word);
				if(!empty($proj->id)){ 
					$keyword[]['project_id'] = $proj->id;
				}
				if(!empty($comd->id)){
					$keyword[]['city_id'] = $comd->id;
				}
			}
		}
		$price_min = '';
		$price_max ='';
		
		if(!empty($input['price_from'])){
			$price_min = $input['price_from'];	
		}
		if(!empty($input['price_to'])){
			$price_max = $input['price_to'];
		}
		$type = array();
		if(!empty($input['request_from'])){
			if(!empty($input['for_prop'])){
				if (strpos($input['for_prop'], ',') !== false) {
					$type = explode(",",$input['for_prop']);
				}else{
				   $type[] = $input['for_prop']; 
				}
			}
		}else{
			if(!empty($input['for_prop'])){
				if(!empty(implode(',', $input['for_prop']))){
					$type = $input['for_prop'];
				}
			}
		}
		$size_min = '';
		$size_max ='';
		if(!empty($input['area'])){
			if(!empty(implode(',', $input['bedroom']))){
			$area = explode('-',$input['area']);
			$size_min = (!empty($area[0]))? $area[0] :'';
			$size_max = (!empty($area[1]))? $area[1] :'';
			}
		}
		$bedroom = array();
		if(!empty($input['request_from'])){
			if(!empty($input['rooms'])){
				if (strpos($input['rooms'], ',') !== false) {
					$bedroom = explode(",",$input['rooms']);
				}else{
				   $bedroom[] = $input['rooms']; 
				}
			}
		}else{
			if(!empty($input['rooms'])){
				if(!empty(implode(',', $input['rooms']))){
					$bedroom = $input['rooms'];
				}
			}
		}
		$query = Properties::HomeSearch($keyword, $type, $size_min, $size_max, $bedroom, $price_min, $price_max)
		->select('properties.*')->where('properties.status', 1);
		if(!empty($_REQUEST['sort'])){
			$pid =$_REQUEST['sort'];
			if($pid=='featured'){
                $query->where('properties.featured_property', 1);
            }
			if($pid=='high_price'){
                $query->orderBy('properties.price', 'desc');
            }
            if($pid=='low_price'){
                $query->orderBy('properties.price', 'asc');
            }
            if($pid=='latest'){
                $query->orderBy('properties.id', 'desc');
            }
            if($pid=='older'){
                $query->orderBy('properties.id', 'asc');
            }
		}
		if(!empty($input['request_from'])){
			$get_from =$input['get_from'];
			$properties = $query->where('properties.price', '!=', '')->inRandomOrder()->offset($get_from)->limit(12)->get();
			$html = '';
			foreach($properties as $property){
				$html .='<div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 col-xxl-4  pl-0 pb-15 pr-12 mpr-0">';
				$html .= property_item($property);
				$html .='</div>';
			}
			echo $html;
		}else{
			$projects = array();
			$found_propety =1;
			if(isset($_POST['submit'])){
				$properties = $query->where('properties.price', '!=', '')->limit(12)->get();
				if($properties->isEmpty()){
					$projects = Projects::SearchByKeyword($keyword, $type, '','', $size_min, $size_max, $bedroom, $price_min, $price_max)
					->select('project_listing.*')->where('project_listing.status', 1)->limit(12)->get();
					if(!$properties->isEmpty()){
						$found_propety ='0property';
					}
				}
			}else{
				$properties = $query->where('properties.price', '!=', '')->inRandomOrder()->orderBy('properties.property_name', 'asc')->limit(12)->get();
			}
			return view('pages.search_home',compact('properties', 'projects', 'found_propety'));
		}
	}
}