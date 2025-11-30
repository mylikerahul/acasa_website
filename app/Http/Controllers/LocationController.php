<?php
namespace App\Http\Controllers;
use Auth;
use Illuminate\Http\Request;
use DB;
use App\Models\Column_action;
use App\Models\Webcontrol;
use App\Models\City;
use App\Models\City_data;
use App\Models\Community;
use App\Models\SubCommunity;
use App\Models\Page_blocks as Blocks;
use App\Models\Properties;
use App\Models\Projects;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Crypt; 

class LocationController extends Controller{
	public function index(){
		//echo "hello";
		return view('pages.property_by_city'); 
	}

	
	public function city_list(){
	    $query = City::where(['cities.status'=>'1']);
		     $query->leftjoin('country', 'country.id','=','cities.country_id');
		     $query->select('cities.*', 'country.name as country_name');
             $query->orderBy('cities.id', 'desc');
			$cities = $query->paginate(getcong('pagination_limit'));
               
            return view('pages.cities',compact('cities'));
	}



	public function city_detail($slug){
        $city = City::where('cities.slug', $slug)
                ->leftjoin('country','country.id','=','cities.country_id')
                ->select('cities.*','country.name as country_name')
                ->first();
        $city_id = $city->id;
        
        $query = Properties::where(['status'=>'1','state_id'=>$city_id])
             ->orderBy('id', 'desc');
		$count = $query->count();
		$properties = $query->paginate(getcong('pagination_limit'));
		
		$query1 = Projects::where(['status'=>'1','state_id'=>$city_id])
             ->orderBy('id', 'desc');
		$count1 = $query1->count();
		$projects = $query1->paginate(getcong('pagination_limit'));
		
        return view('pages.property_by_location',compact('city','properties', 'projects', 'count','count1'));
    }
	public function community_list(){
	    if(!empty($_COOKIE['country'])){
            $country_for =  $_COOKIE['country']; 
        }else{
            $country_for = 250;  
        }
        if($country_for == 'Dubai'){  $country_for = 250; }
        if($country_for == 'India'){  $country_for = 103; }
        
	    $query = Community::where(['community.status'=>'1', 'community.country_id'=> $country_for]);
        $query->leftjoin('country', 'country.id','=','community.country_id');
        $query->select('community.*', 'country.name as country_name');
        if(!empty($_REQUEST['short'])){
            if(!empty($_REQUEST['short'] == 'latest')){
                $query->orderBy('community.id', 'desc');
            }
            if(!empty($_REQUEST['short'] == 'older')){
                $query->orderBy('community.id', 'asc');
            }
        }
        $communities = $query->paginate(getcong('pagination_limit'));
        return view('pages.communities',compact('communities'));
	}
	
	public function community_detail($id, $slug=null){
	    $name = ucwords(str_replace('-', ' ', $id));
	    $land_to_property = 0;
	    if(strpos($id, 'all-') !== false) {
	        $name = str_replace('all-', '', $name);
	        $id = str_replace('all-', '', $id);
	        $land_to_property = 1;
	    }
		//where('name', $name)
	    $get_comm = Community::where('seo_slug', $id)->first();

		if((empty($get_comm->slug)) or (empty($get_comm->id))){
			abort('404');
		}
		$u_type = (!empty(Auth::User()->usertype))? Auth::User()->usertype :'';
		$status = (!empty($get_comm->status))? $get_comm->status : '';
		if($status != 1 && $u_type !='Admin'){
			abort('404');
		}
        $city = Community::where(array('community.slug'=>$get_comm->slug,'community.id'=>$get_comm->id))
                ->leftjoin('country','country.id','=','community.country_id')
                ->select('community.*','country.name as country_name')
                ->first();
        $city_id = $city->community_id;
		//->orderBy('id', 'desc')
        $properties = Properties::where(['status'=> 1, 'city_id'=>$city_id])
		//->inRandomOrder('property_name')
		//->groupBy('project_id')
		->get();
		$_projects = Projects::where(['status'=> 1, 'city_id'=>$city_id])
		//->inRandomOrder('property_name')
		//->groupBy('project_id')
		->get();
		//->inRandomOrder()
		$projects 	= Projects::where(['status'=> 1, 'city_id'=> $city_id])->take(2)->inRandomOrder()->get();
		$_properties 	= Properties::where(['status'=> 1, 'city_id'=> $city_id])->take(3)->get();
		$sub_community = SubCommunity::where('community_id', $get_comm->community_id)->get();
		//
		$property_count = Properties::where(['status'=> 1, 'city_id'=> $city_id])->count();

		$project_count = Projects::where(['status'=> 1, 'city_id'=> $city_id])
		->where('gallery_media_ids', '!=', '')
		->count();
		$subcomm_count = SubCommunity::where('community_id', $city_id)->count();
		$blogs          = DB::table('blogs')->where('status', 1)->orderBy('id', 'desc')->limit(3)->get();
		$blocks = Blocks::where('page_id', $get_comm->id)->orderBy('order_num','asc')->get();
		//
		if($land_to_property == 1) {
		    return view('pages.all_property_by_location',compact('city','properties', '_projects', 'sub_community', 'blogs'));
		}else{
            return view('pages.property_by_location',compact('city','_properties','projects', 'sub_community', 
			'property_count','project_count','subcomm_count', 'blogs', 'blocks'));
		}
    }
	
	public function sub_community_list(){
	    $query = SubCommunity::where(['sub_community.status'=>'1']);
		     $query->leftjoin('country', 'country.id','=','sub_community.country_id');
		     $query->select('sub_community.*', 'country.name as country_name');
             $query->orderBy('sub_community.id', 'desc');
			$sub_communities = $query->paginate(getcong('pagination_limit'));
            return view('pages.sub_communities',compact('sub_communities'));
	}
	public function sub_community_detail($id, $slug=null){
		$name = ucwords(str_replace('-', ' ', $id));
	    $land_to_property = 0;
	    if(strpos($id, 'all-') !== false) {
	        $name = str_replace('all-', '', $name);
	        $id = str_replace('all-', '', $id);
	        $land_to_property = 1;
	    }
		$get_comm = Community::where('name', $name)->orWhere('seo_slug', $id)->first();
		//if((!empty($get_comm->slug)) or (!empty($get_comm->id))){
		$city = SubCommunity::where(array('sub_community.slug'=>$slug,'sub_community.id'=>$get_comm->id))
				->leftjoin('country','country.id','=','sub_community.country_id')
				->select('sub_community.*','country.name as country_name')
				->first();
		$city_id = $city->sub_community_id;
		$properties = Properties::where(['properties.status'=>'1','properties.sub_community_id'=>$city_id])
			 ->leftJoin('properties_prices as pp', 'properties.id', '=', 'pp.property_id')
			->select('properties.id', 'properties.featured_image','properties.property_purpose','properties.property_slug', 'properties.description','properties.address','properties.property_name', 'pp.listing_price')
			->orderBy('properties.id', 'desc')
			->take(5)
			->get();
		//
		$property_count = Properties::where(['status'=> 1, 'city_id'=> $city_id])->count();
		$project_count = Projects::where(['status'=> 1, 'city_id'=> $city_id])->count();
		$blogs          = DB::table('blogs')->where('status', 1)->orderBy('id', 'desc')->limit(3)->get();
		$blocks = Blocks::where('page_id', $get_comm->id)->orderBy('order_num','asc')->get();
		//
		if($land_to_property == 1) {
			return view('pages.all_property_by_location',compact('city','properties','blogs'));
		}else{
		   return view('pages.property_by_location',compact('city','properties','property_count','project_count', 'blogs', 'blocks'));
		}
	}
     //,$direction
    public function sub_community_direction($slug){
        //'sub_community.community_id'=>$id,'direction'=>$direction
        $city = SubCommunity::where('sub_community.slug', $slug)
                ->leftjoin('country','country.id','=','sub_community.country_id')
                ->select('sub_community.*','country.name as country_name')
                ->first();
                
        $city_id = @$city->id;
       
        $properties = Properties::where(['properties.status'=>'1','properties.sub_community_id'=>"$city_id"])
             ->leftJoin('properties_prices as pp', 'properties.id', '=', 'pp.property_id')
			->select('properties.id', 'properties.featured_image','properties.property_purpose','properties.property_slug', 'properties.description','properties.address','properties.property_name', 'pp.listing_price')
			->orderBy('properties.id', 'desc')
			->take(5)
			->get();
        return view('pages.property_by_location',compact('city','properties'));
    }
}