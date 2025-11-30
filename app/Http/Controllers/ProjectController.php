<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Projects;
use App\Models\Properties;
use App\Models\Project_specs;
use App\Models\Project_gallery;
use App\ProjectContact;
use App\Models\Internationaldevelopers;
use Auth;
use App\Models\Specification;
use App\Models\Propertiescity;
use App\Models\Location;
use App\Models\Developers;
use Mail;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Crypt; 

class ProjectController extends Controller{
	public function developers_list(){
	    $country = @$_COOKIE['country'];
		$country_id = '250';		
		if($country=='India'){
		    $country_id = '103';
		}else if($country=='Dubai'){
		    $country_id = '250';
		}
	    if($country_id == 250){
            $developers = internationaldevelopers::select('internationaldevelopers.*', 
		DB::raw("count(project_listing.developer_id) as p_count"))
        ->join('properties', 'properties.developer_id', 'internationaldevelopers.id')
        ->join('project_listing', 'project_listing.developer_id', 'internationaldevelopers.id')
		//->groupBy('properties.developer_id')
		->groupBy('project_listing.developer_id')
		->orderBy('project_listing.featured_project', 'desc')
		->where('internationaldevelopers.status', 1)
		->get();
        }else{
            $developers = Developers::where('status', 1)->get();
        }
        return view('pages.developers',compact('developers'));
	}
	public function project_by_developers($id){
	    
	    $country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'India';
        
		if($country=='India'){
		    $country_id = '103';
		}else if($country=='Dubai'){
		    $country_id = '250';
		}
		$country_id = '250';
        if($country_id == 250){
            $developer = Internationaldevelopers::where('id',$id)->orWhere('seo_slug', $id)->first();
        }else{
            $developer = \App\Models\Developers::where('id', $id)->first();
        }
		// Properties ->groupBy('project_id')
		if(empty($developer->id)){
			abort('404'); 
			exit;
		}		
		$query1 = Properties::where('developer_id',$developer->id)->where('status', 1);
		if(!empty($_GET['short_by'])){
		    $query1->orderBy($_GET['short_by'], 'desc');  
	    }else{
	        //$query1->inRandomOrder('property_name');   
	    }
		//->groupBy('project_id')->inRandomOrder()
		$properties = $query1->take(6)->get();
		$properties_c = $query1->count();
		/////////////////////////////////////////
		$query2 = Projects::where('developer_id',$developer->id)->where('status','1');
		if(!empty($_GET['short_by'])){
		    $query2->orderBy($_GET['short_by'], 'desc');  
	    }else{
	        $query2->inRandomOrder();   
	    }
		$projects = $query2->take(2)->get();
		$projects_c = $query2->count();
		///////////////////////////////////////
		return view('pages.developer_details',compact('properties', 'projects','properties_c','projects_c','developer')); 
	}
	public function projectsByCity($city){
	    $query = Projects::where(['project_listing.status'=>'1'])->where("project_listing.CityName", "like", "%$city%")
			->leftJoin('project_specs as ps', 'project_listing.id', '=', 'ps.project_id')
			//->leftJoin('project_gallery as pg', 'project_listing.id', '=', 'pg.project_id' )
			//->leftJoin('users as u', 'project_listing.user_id', '=', 'u.id' )
			->select('project_listing.id as pro_id','project_listing.*', 'ps.*')
			->orderBy('project_listing.id', 'desc');
			$count = $query->count();
			$projects = $query->paginate(getcong('pagination_limit'));
			//echo $count; die;
		return view('pages.projects',compact('projects', 'count'));
	}
	public function sendMailToAdmin(Request $request){
	    $data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
	    $data_email = array(
	            'project_id' => $inputs['project_id'],
                'name' => $inputs['name'],
                'email' => $inputs['email'],
                'phone' => $inputs['phone'],
                'message' => $inputs['message']
                );    
              $insert = ProjectContact::insert($data_email);
              if($insert){
                  echo 1;
              }else{
                  echo 0;
              }
        //print_r($data_email);
        /*\Mail::send('emails.project_contact', $data_email, function($message) use ($inputs){
                $message->to(getcong('contact_us_email'), getcong('site_name'))
                ->from(getcong('site_email'), getcong('site_name'))
                ->subject(getcong('site_name').' Contact');
        });*/
	}
	public function single_project($community, $id){
		$u_type = (!empty(Auth::User()->usertype))? Auth::User()->usertype :'';
	    $country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'India';
        $country_id = '250';
		if($country=='India'){
		    $country_id = '103';
		}else if($country=='Dubai'){
		    $country_id = '250';
		}
	    $projects = Projects::where('project_slug', $id)->first();
	    $building = (!empty($projects->BuildingName))? str_replace(' ', '-', strtolower($projects->BuildingName)) : '';
	    
	    $commid = (!empty($projects->city_id))? $projects->city_id : '';
	    if($commid != ''){
	        $comm_name = get_community_data($commid);
	        $comm_url = (!empty($comm_name->name))? str_replace(' ', '-', strtolower($comm_name->name)) : '';
	        if($comm_url != $community){
	            abort('404');
	        }
	    }elseif($commid == '' && $building != $community){
	     abort('404');   
	    }
		$status = (!empty($projects->status))? $projects->status : '';
	    if($status != 1 && $status != 5 && $u_type !='Admin'){
            abort('404');
        }
        //if($country_id == 250){
            $developer = Internationaldevelopers::where('id', $projects->developer_id)->first();
        //}else{
        //    $developer = \App\Models\Developers::where('id', $projects->developer_id)->first();
        //}
        
        if(!empty($projects->price)){
            $price = str_replace(",", "", $projects->price);
            $less_price = ($price > 0)? (($price) + 1000) :  1000;
            $similar_projects = DB::table('project_listing')
            ->where('project_listing.price','<=',$price)
            ->where('project_listing.price','>=',$less_price)
            ->where('id', '!=', $projects->id)
            ->orderBy('id','desc')->take(3)->get();
        }else{
            $similar_projects = DB::table('project_listing')
            ->where('id', '!=', $projects->id)
            ->orderBy('id','desc')->take(3)->get();
        }                       
        $similar_location_projects = DB::table('project_listing')->where('project_listing.country',$projects->country)->orderBy('id','desc')->take(3)
            ->join('project_specs', 'project_specs.project_id', '=', 'project_listing.id')
            ->select('project_listing.id','project_listing.ProjectName','project_listing.CityName','project_listing.Url','project_listing.StartDate','project_listing.EndDate', 'project_specs.MinPrice','project_specs.MaxPrice','project_specs.MinArea','project_specs.MaxArea')
            ->get();
			if($projects->template == 2){
				return view('pages.single_project_marketing',compact('projects','developer','similar_projects','similar_location_projects'));
			}else{
				return view('pages.single_project',compact('projects','developer','similar_projects','similar_location_projects'));
			}
	}
	public function single_project_marketing($community, $id){
	    $country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'India';
        $country_id = '250';
		if($country=='India'){
		    $country_id = '103';
		}else if($country=='Dubai'){
		    $country_id = '250';
		}
	    $projects = Projects::where('project_slug', $id)->first();
	    $building = (!empty($projects->BuildingName))? str_replace(' ', '-', strtolower($projects->BuildingName)) : '';
	    
	    $commid = (!empty($projects->city_id))? $projects->city_id : '';
	    if($commid != ''){
	        $comm_name = get_community_data($commid);
	        $comm_url = (!empty($comm_name->name))? str_replace(' ', '-', strtolower($comm_name->name)) : '';
	        if($comm_url != $community){
	            abort('404');
	        }
	    }elseif($commid == '' && $building != $community){
	     abort('404');   
	    }
	    if(!$projects){
            abort('404');
        }
        //if($country_id == 250){
            $developer = Internationaldevelopers::where('id', $projects->developer_id)->first();
        //}else{
        //    $developer = \App\Models\Developers::where('id', $projects->developer_id)->first();
        //}
        
        if(!empty($projects->price)){
            $price = str_replace(",", "", $projects->price);
            $less_price = ($price > 0)? (($price) + 1000) :  1000;
            $similar_projects = DB::table('project_listing')
            ->where('project_listing.price','<=',$price)
            ->where('project_listing.price','>=',$less_price)
            ->where('id', '!=', $projects->id)
            ->orderBy('id','desc')->take(3)->get();
        }else{
            $similar_projects = DB::table('project_listing')
            ->where('id', '!=', $projects->id)
            ->orderBy('id','desc')->take(3)->get();
        }                       
        $similar_location_projects = DB::table('project_listing')->where('project_listing.country',$projects->country)->orderBy('id','desc')->take(3)
            ->join('project_specs', 'project_specs.project_id', '=', 'project_listing.id')
            ->select('project_listing.id','project_listing.ProjectName','project_listing.CityName','project_listing.Url','project_listing.StartDate','project_listing.EndDate', 'project_specs.MinPrice','project_specs.MaxPrice','project_specs.MinArea','project_specs.MaxArea')
            ->get();
			if($projects->template == 2){
				return view('pages.single_project_marketing',compact('projects','developer','similar_projects','similar_location_projects'));
			}else{
				return view('pages.single_project_marketing',compact('projects','developer','similar_projects','similar_location_projects'));
			}
	}
	public function search(Request $request){
	    $input = $request->input();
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
		
		$type = (!empty($input['for_prop']))? $input['for_prop'] : array();
		$location = (!empty($input['location_data']))? $input['location_data'] : '';
		$developer = (!empty($input['developer_data']))? $input['developer_data'] : '';
		$properties = Projects::SearchByKeyword($keyword, $type, $location, $developer)->select('project_listing.*')->
		where('project_listing.status','1')->limit(12)->get();
		$html11 = '';
    	if(!$properties->isEmpty()){
            foreach($properties as $it => $property){
				//$html11 .= 'pid :'. $property;
				$html11 .= product_item($property);
			}
		}else{
    		$html11 .= '<p class="text-center">No Record Found...</p>';
		}
		echo  $html11;
    }
}
