<?php
namespace App\Http\Controllers;
use Auth;
use App\Models\User;
use App\Models\Chat;
use App\Models\Leads;
use App\Models\Block_email;
use App\Models\Applyedjobs;
use App\Models\Properties;
use App\Models\Projects;
use App\Models\PropertiesInternational;
use App\Models\Testimonials;
use App\Models\Subscriber;
use App\Models\Partners;
use App\Models\Menus;
use App\Models\MenuItems;
use App\Models\SavedProperty;
use App\Models\ContactUs;
use App\Models\Jobs;
use App\Models\Sell;
use App\Models\Enquire;
use App\Models\Chatquestion;
use App\Models\Chatanswer;
use Socialite;
use Mail;
use App\Models\Media;
use App\Models\Community;
use App\Models\Community_data;
use Carbon\Carbon;
use Intervention\Image\Facades\Image; 
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt; 
use Illuminate\Support\Facades\File;
use Laravel\Socialite\Contracts\Provider;
use URL;

require base_path().'/vendor/autoload.php';
use WebPConvert\WebPConvert;

class IndexController extends Controller{

    public function alreadyInstalled(){
        return file_exists(storage_path('installed'));
    }

	public function test_webp(){
		$readDir = public_path("upload/media/thumbnail");

		$files = File::allFiles($readDir);
		foreach ($files as $file) {

			if(in_array($file->getExtension(), ['jpg', 'jpeg', 'png'])){
				$source = $file->getPathName();
				$destination = $source . '.webp';
				
				if(!file_exists($destination)){
					// dump($destination);
					$options = [];
					WebPConvert::convert($source, $destination, $options);
				}
			}
		}
	}

	public function test_image(){
		/*
		All Media crop Thumbnail and Medium size image. */
		$medias = Media::where('module_type', 'project')->orWhere('module_type', 'property')->orderBy('id', 'asc')
		->skip(22000)->take(780)->get();
		foreach($medias as $media){
			$img_name= (!empty($media->path))? $media->path : '';
			if($img_name !=''){
				$file = public_path().'/upload/media/'.$img_name;
				if(file_exists($file)){
				    if($media->module_type == 'project'){
						$thumb = 310;
						$medium = 650;
					}
					if($media->module_type == 'property'){
						$thumb = 320;
						$medium = 623;
					}
					$th_path = public_path().'/upload/media/thumbnail/'.$img_name;
					$md_path = public_path().'/upload/media/medium/'.$img_name;
					
					$img = Image::make($file);
					$img->backup();
					if(!file_exists($th_path)){
    					$img->resize(null, $thumb, function ($constraint) {
    					  $constraint->aspectRatio();
    					});
    					$img->save('upload/media/thumbnail/'.$img_name);
					}
					$img->reset();
					if(!file_exists($md_path)){
    					$img->resize(null, $medium, function ($constraint) {
    					  $constraint->aspectRatio();
    					});
    					$img->save('upload/media/medium/'.$img_name);
					}
				}
			}
		}
		echo 'ID:'.$media->id.',';
		
		/* all Community image for thumbnail size 
		$comms = Community::all();
		foreach($comms as $comm){
			$comm_img = (!empty($comm->img))? $comm->img : '';
			if($comm_img !=''){
				$file = public_path().'/upload/locations/'.$comm_img;
				if(file_exists($file)){
					$img = Image::make($file);
					$img->backup();
					$img->resize(null, 186, function ($constraint) {
					  $constraint->aspectRatio();
					});
					$img->save('upload/locations/menu/'.$comm_img);
					$img->reset();
					
					$img->resize(null, 340, function ($constraint) {
					  $constraint->aspectRatio();
					});
					$img->save('upload/locations/medium/'.$comm_img);
					$img->reset();
					$img->resize(null, 290, function ($constraint) {
					  $constraint->aspectRatio();
					});
					$img->save('upload/locations/thumbnail/'.$comm_img);
				}
			}
		}
		*/
	}
	public function maintenance(){
		return view('pages.maintenance');
	}
    public function new_home(){
        $country = @$_COOKIE['country'];
		$country_id = '250';
		
		if($country=='India'){
		    $country_id = '103';
		}else if($country=='Dubai'){
		    $country_id = '250';
		}
        // // //$featured_projects = Projects::where(['status'=>'1','featured_project'=>'1', 'country'=>$country_id])->orderby('id', 'desc')->take(4)->get();
        $featured_projects = Projects::where(['status'=>'1', 'country'=>$country_id])->orderBy('id', 'desc')->take(4)->get();
        $popular_dev = Projects::whereIn('developer_id', Properties::select('developer_id')
        ->groupBy('developer_id')->having('developer_id', '>', 1))->distinct('developer_id')->select('developer_id')->where(['status'=>'1', 'featured_project'=> '1'])->orderby('developer_id', 'desc')->take(3)->get();
        $pd1 = array();
        foreach($popular_dev as $pd){
            $pd1[] = $pd->developer_id;
        }
        if($country_id == 250){
			//whereIn('id', $pd1)->
            $developers = \App\Models\Internationaldevelopers::where('status', 1)->limit(12)->get();
        }else{
            $developers = \App\Models\Developers::whereIn('id', $pd1)->where('status', 1)->get();
        }
        //if(Auth::check()) {
			// return view('pages.new_home',compact('featured_projects', 'developers'));
			// $featured_projects=[];
			$users = User::where('usertype', 'Agents')
              ->where('status', '1')
              ->orderByRaw("FIELD(id, 109, 91) DESC")
              ->get();
			return view('pages.new_home',compact('featured_projects', 'developers', 'users'));
		/*
		}else{
			return view('pages.maintenance');
		}
		*/
    }
	public function project_landing_template(){
		return view('pages.project_landing');
	}
    public function new_projects(){
        $country_id = '250';
        $can_slug = 'new-projects-in-dubai';
	    $query = Projects::where(['status'=>'1','country'=>$country_id])->limit(30);
		
		$sort = (!empty($_REQUEST['sort']))? $_REQUEST['sort'] : '';
		if($sort !=''){
			if($sort == 'price_end'){
				$query->orderByRaw('LPAD(price, 36, 0) desc')->where('price', '!=', '');				
			}elseif($sort == 'price'){
				$query->orderByRaw('LPAD(price, 36, 0) asc')->where('price', '!=', '');
			}else{
				$query->orderBy($sort, 'desc');  
			}
	    }else{
			//$query->orderBy('featured_project', 'desc'); 
			$query->orderBy('id', 'desc'); 
		}
		//if($slug =='projects-in-dubai'){
		//    $query->where('listing_type', 'Off plan');
		//}
		$count = $query->count();
		$projects = $query->paginate(12);
        return view('pages.new_projects',compact('projects', 'count', 'can_slug'));
    }
	public function archive_projects(){
        $can_slug = 'archive-projects';
	    $query = Projects::where(['status'=>'5']);
	    if(!empty($_GET['short_by'])){
	        $query->orderBy($_GET['short_by'], 'desc');  
	    }else{
	        $query->orderBy('featured_project', 'desc');   
	    }
		$count = $query->count();
		$projects = $query->paginate(12);
        return view('pages.archives_projects',compact('projects', 'count', 'can_slug'));
    }
	public function archive_properties(){
        $can_slug = 'archive-properties';
	    $query = Properties::where(['status'=>'5']);
	    if(!empty($_GET['short_by'])){
	        $query->orderBy($_GET['short_by'], 'desc');  
	    }else{
	        $query->orderBy('featured_property', 'desc');   
	    }
		$count = $query->count();
		$properties = $query->paginate(12);
        return view('pages.archives_properties',compact('properties', 'count', 'can_slug'));
    }
    public function index(){  
	
    	if(!$this->alreadyInstalled()) {
            return redirect('install');
        }
		$slug = str_replace("https://www.luxiador.com/","",url()->current());
		$c_slug = ($slug == '')? 'home-india' : $slug;
		
		$mod_res = DB::table('webcontrol')->select('enable_modules','heading','descriptions', 'descriptions_other')->where('slug', $c_slug)->first();
		
		$country = @$_COOKIE['country'];
		$country_id = '250';
		
		if($country=='India'){
		    $country_id = '103';
		}else if($country=='Dubai'){
		    $country_id = '250';
		}
		
        $featured_properties = Properties::where(['featured_property'=>'1', 'country'=>$country_id,'status'=>'1'])
		->select(
			array(
                'properties.*',
                'pm.property_sub_type',
                'pm.no_of_bhk',
                'pm.size',
			)
		)
        ->leftJoin('properties_prices as pp', 'properties.id', '=', 'pp.property_id')
        ->leftJoin('properties_metadata as pm', 'properties.id', '=', 'pm.property_id')
        ->orderBy('id', 'desc')->take(6)->get();
        
        $featured_properties_i = Properties::where(['featured_property'=>'1','status'=>'1','country'=>'Dubai'])
		->select(
			array(
                'properties.*',
                'pm.property_sub_type',
                'pm.no_of_bhk',
                'pm.size',
				'pp.listing_price as price'
			)
		)
        ->leftJoin('properties_prices as pp', 'properties.id', '=', 'pp.property_id')
        ->leftJoin('properties_metadata as pm', 'properties.id', '=', 'pm.property_id')
		->orderBy('id', 'desc')->take(6)->get();

        $menus = Menus::where('status' , '1')->orderBy('id', 'ASC')->get();		
 		$MenuItems = MenuItems::where('status' , '1')->orderBy('id', 'desc')->get(); 

        $featured_projects = Projects::where(['status'=>'1','listing_type'=>'Off plan', 'country'=>$country_id])->take(6)->get();

        return view('pages.index',compact('mod_res','featured_properties','featured_projects','featured_properties_i','menus','MenuItems'));
    }
    public function privacy_policy(){
        return view('pages.privacy-policy');
    }
    //Social Login
    public function callback($provider){
        $user = $this->createOrGetUser(Socialite::driver($provider));
     
        auth()->login($user);
     
        return redirect()->to('/');
    }
    public function one_tap_login(Request $request){
    	$data =  \Input::except(array('_token'));
	    $inputs = $request->all();
	    //print_r($inputs);
	    $user_login = User::where('email',$inputs['email'])->get();
		if(count($user_login)>0){       
			$user = User::where('email',$inputs['email'])->first();
		}else{
			 $user = User::create([
                'email' => $inputs['email'],
                'full_name' => $inputs['name'],
                'provider_id' => $inputs['provider_id'],
                'provider'  => 'google',
                'usertype'  => 'user',
                'password'  => bcrypt('123456'),
                'status'    => 1,
            ]);
		}
		Auth::login($user, true);
		/*
		if(Auth::check()) {
		     User::find(Auth::id())->update(['last_session'=>Session::getId()]);
		    echo '<span class="poptext"><a style="color:#000;" href="'. url('profile') .'">Welcome '. Auth::user()->full_name .'</a>	<a href="'. url('logout') .'" class="btn-sm btn-danger"><i class="fa fa-sign-out" ></i> Logout</a></span>';  
		}
		*/
		
    }
    public function redirect($provider){
        return Socialite::driver($provider)->redirect();
    }
    private function createOrGetUser(Provider $provider){
 
        $providerUser = $provider->user();
        //print_r($providerUser); die;
 
        $providerName = class_basename($provider);
 
        $user = User::whereProvider($providerName)
            ->whereProviderId($providerUser->getId())
            ->first();
 
        if (!$user) {
            $user_login = User::where('email',$providerUser->getEmail())->get();
    		if(count($user_login)>0){       
    			$user = User::where('email',$providerUser->getEmail())->first();
    		}else{
    			 $user = User::create([
                    'email' => $providerUser->getEmail(),
                    'full_name' => $providerUser->getName(),
                    'provider_id' => $providerUser->getId(),
                    'provider'  => $providerName,
                    'usertype'  => 'User',
                    'password'  => bcrypt('123456'),
                    'status'    => 1,
                ]);
    		}
            
        }
        
        return $user; 
    }
    
    public function testimonialslist(){  
        $alltestimonials = Testimonials::orderBy('id','desc')->paginate(10);
          
        return view('pages.testimonials',compact('alltestimonials'));
    }
    public function subscribe(Request $request){
    	$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
	    $rule=array('Email' => 'required|email|max:75');
	   	$validator = \Validator::make($data,$rule);
        if ($validator->fails()){
			\Session::flash('error_flash_message', 'The email field is required.');
			return redirect('/#top-footer');
        } 
    	$subscriber = new Subscriber;
    	$subscriber->email = $inputs['Email'];
	
    	$subscriber->ip = $_SERVER['REMOTE_ADDR'];
	    if($subscriber->save()){
			$data_email = array(
                'email' => $inputs['Email'],
				
                );
			\Mail::send('emails.newslatter', $data_email, function($message) use ($inputs){
                $message->to($inputs['Email'], getcong('site_name'))
                ->from(getcong('site_email'), getcong('site_name'))
                ->subject(getcong('site_name').' Newslatter');
			});
			\Session::flash('flash_message_subscribe', 'Successfully subscribe!');
			return \Redirect::back();
		}
    }
	public function aboutus_page(){ 
		/*
    	$q = Properties::leftJoin('project_listing', function($join) {
        $join->on('properties.agent_id', '=', 'project_listing.agent_id');
        })->orderBy('project_listing.agent_id','desc')->distinct()->select('project_listing.agent_id')->take(2)->get();
        $agents = array();
        foreach($q as $ag){
            $agents[]= $ag->agent_id;
        }
        $users= user::whereIn('id', $agents)->get();
		*/
		$users = User::where('usertype', 'Agents')
              ->where('status', '1')
              ->orderByRaw("FIELD(id, 109, 91) DESC")
              ->get();
        return view('pages.new_about', compact('users'));
    }
    public function career_page(){
		$jobs = Jobs::where('status', 1)->get();
        return view('pages.career', compact('jobs'));
    }
    public function pricing_plan(){                      
        return view('pages.pricing_plan');
    }
    public function contact_us_page(){   
    $menus = Menus::where('status' , '1')->orderBy('id', 'desc')->get();				   	
        return view('pages.new_contact', compact('menus'));
    }
    public function add_to_compair(Request $request){
        $id = $request->input('property_id');
        if($request->session()->has('compair_prod')){
            $data = session('compair_prod');
            $prod_ids = array();
            if (strpos($data, ',') !== false) {
                $prod_ids = explode(',',$data);
            }else{
               $prod_ids[] = $data; 
            }
            if (!in_array($id, $prod_ids)){
                $prod_ids[] = $id;
                $request->session()->put('compair_prod', implode(',',$prod_ids));
            }
        }else{
            $request->session()->put('compair_prod', $id);
        }
        $cp = session('compair_prod');
        $prod_ids1 = array();
        if(!empty($cp)){
			if($cp[0] == ','){$cp= substr($cp, 1,strlen($cp));}
            $prod_ids1 = explode(',',$cp);
        }
        //if(!empty($prod_ids)){
             $pc1 = count($prod_ids1);
        //}
        //echo $pc;
        $html = '';
        if(!empty($prod_ids1)){
            $html .= '<div class="loop3 owl-carousel owl-theme">';
            $i=1;
            $f_sales = Projects::whereIn('id', $prod_ids1)->get();
            foreach($f_sales as $item){
                $build = (!empty($item->BuildingName))? $item->BuildingName : '';
                $building = (!empty($item->community_id))? get_sub_community_data($item->community_id)->name.',' : '';
                $building .= (!empty($item->city_id))? get_community_data($item->city_id)->name : '';
                $price = getcong('currency_sign');
                if($item->price){ 
                    $price .= $item->price;
                }
                $commu = (!empty($item->BuildingName))? $item->BuildingName : '';
                if(!empty($item->city_id)){
                    $cid = get_community_data($item->city_id);
                    $commu = str_replace(' ', '-', strtolower($cid['name']));
                }
                $link = url('/dubai/'.$commu.'/'.$item->project_slug.'/');
				$g_ids = (!empty($item->gallery_media_ids))? $item->gallery_media_ids : '';
				$gallery = array();
				if (strpos($g_ids, ',') !== false){
					$gallery = explode(",",$g_ids);
				}else{
				   $gallery[] = $g_ids; 
				}
				$gallerys = \App\Models\Media::whereIn('id',$gallery)->orderBy('media_order')->get();
				$gallerys_f = \App\Models\Media::whereIn('id',$gallery)->where('featured', 1)->first();
				if(!empty($gallerys_f->path)){
					$md_path = public_path().'/upload/media/'.$gallerys_f->path;
					if(file_exists($md_path)){
						$src = url('/public/upload/media/'.$gallerys_f->path);
					}
				}
				$ProjectName = (!empty($item->ProjectName))? $item->ProjectName : '';
				$plen = strlen($ProjectName);
				if($plen > 13){ 
					$ProjectName = substr($ProjectName, 0, 13).'..';
				}
				$address ='';
				if(!empty($item->community_id)){
					$gscd = get_sub_community_data($item->community_id);
					if(!empty($gscd->name)){
						$address =$gscd->name.',';
					}
				}
				if(!empty($item->city_id)){
					$gcd = get_community_data($item->city_id);
					if(!empty($gcd->name)){
						$address .=' '.$gcd->name;
					}
				}
				$ladd = strlen($address);
				
				if($ladd > 13){
					$address = substr($address, 0, 13).'..';
				}else{
					$address = $address;
				}
                $html .= '<div class="col item" id="quick_compaire_'.$item->id.'" data-hash="0'.$i.'">
					<div class="border" style="margin-right:12px;">
						<div class="row">
							<div class="col-5 p-0">
								<a href="'.$link.'" class="img-container">
									<div class="crop mh-active" style="min-width: 120px;max-width: 120px;width: 120px;max-height:100px;min-height:100px;height: 100px;border-radius:8px !important;background-image:url(\''.$src .'\')"></div>						
								</a>
							</div>
							<div class="col-7">
								<a href="javascript:void(0)" class="link icon_del_compaire" data-id="'.$item->id.'" style="position: absolute; right: 25px;" data-type="compair_prod" data-toggle="tooltip" data-placement="left" title="Remove Compaired Project"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.5 4.5L4.5 13.5M4.5 4.5L13.5 13.5" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
								<a class="link fs-18 lh-28 fw-600" href="'.$link.'" style="color: #141414;">'.$ProjectName .'</a>
								<p class="m-0 fs-16 lh-24 fw-400 pb-24" style="color: #757575;">'.$address.'</p>'.bedroom($item->bedroom, 1).'
							</div>
						</div>
					</div>
                </div>';
                $i++;
            }
            $html .= '</div>';
        }
        $data = array();
        $data['html'] = $html;
        $data['comp_count'] = $pc1;
        echo json_encode($data);
        
    }
    public function add_to_compair_property(Request $request){
        $id = $request->input('property_id');
        if($request->session()->has('compair_prod_property')){
            $data = session('compair_prod_property');
            $prod_ids = array();
            if (strpos($data, ',') !== false) {
                $prod_ids = explode(',',$data);
            }else{
               $prod_ids[] = $data; 
            }
            if (!in_array($id, $prod_ids)){
                $prod_ids[] = $id;
                $request->session()->put('compair_prod_property', implode(',',$prod_ids));
            }
        }else{
            $request->session()->put('compair_prod_property', $id);
        }
        $pc1 = 0;
        $cp1 = session('compair_prod_property');
        $prod_ids1 = array();
        if(!empty($cp1)){
			if($cp1[0] == ','){$cp1= substr($cp1, 1,strlen($cp1));}
            if(strpos($cp1, ',') !== false) {
                $prod_ids1 = explode(',',$cp1);
            }else{
                $prod_ids1[] =$cp1;
            }
        }
        
        $pc1 = count($prod_ids1);
        //echo 'count:'.$pc1;
        $html = '';
        if(!empty($prod_ids1)){
            $html .= '<div class="loop3 owl-carousel owl-theme">';
            $i=1;
            $f_sales = Properties::whereIn('id', $prod_ids1)->get();
            foreach($f_sales as $item){
                $price = getcong('currency_sign');
                if($item->price){ 
                    $price .= number_format($item->price);
                }
                $link = url('/'.$item->property_slug.'/');
				/*-----------------*/
				$mq = Media::where(['module_id'=>$item->id,'module_type'=>'property']);
				$pmg = $mq->where('featured', 1)->first();
				$pmg1 = $mq->first();
				$m_path = (!empty($pmg->path))? $pmg->path : '';
				$m_path1 = (!empty($pmg1->path))? $pmg1->path : '';
				$mpath = ($m_path !='')? $m_path : $m_path1;
				$mfile = ($mpath !='')? public_path().'/upload/media/thumbnail/'.$mpath : '';
				$mfile1 = ($mpath !='')? public_path().'/upload/media/'.$mpath : '';
				$img_path = '';
	
				$g_ids = (!empty($item->gallery_media_ids))? $item->gallery_media_ids : '';
				$gallery = array();
				if (strpos($g_ids, ',') !== false) {
					$gallery = explode(",",$g_ids);
				}else{
				   $gallery[] = $g_ids; 
				}
				$gallerys_f = Media::whereIn('id',$gallery)->where('featured', 1)->orWhere('featured', NULL)->first();
				$gpath = (!empty($gallerys_f->path))? $gallerys_f->path : '';
				$gallerys_t = ($gpath !='')? public_path('/upload/media/thumbnail').'/'.$gpath : '';
				$gallerys_b = ($gpath !='')? public_path('/upload/media/media').'/'.$gpath : '';
	
				if(file_exists($mfile)){
					$img_path = '/public/upload/media/thumbnail/'.$mpath;
				}else if(file_exists($mfile1)){
					$img_path = '/public/upload/media/'.$mpath;
				}else if(file_exists($gallerys_t)){
					$img_path = '/public/upload/media/thumbnail/'.$gpath;
				}else if(file_exists($gallerys_b)){
					$img_path = '/public/upload/media/'.$gpath;
				}else{
					$img_path = 'public/upload/gallery/default_property.gif';
				}
				///////
				$name = '';
				if(!empty($item->project_id)){
					$gpd = get_project_byid($item->project_id);
					$name = (!empty($gpd->name))? $gpd->name : '';
				}else{
					$name = $item->building;
				}
				$lname = strlen($name);
				if($lname > 13){ 
					$name = substr($name, 0, 13).'..';
				}else{
					$name=$name;
				}
				$name = ($name != 'Null')? $name : '';
				
				$address = (!empty($item->city_id))? get_community_data($item->city_id)->name : '';
				$ladd = strlen($address);
				
				if($ladd > 13){
					$address = substr($address, 0, 13).'..';
				}else{
					$address = $address;
				}
				
				/*-----------------*/
                $html .= '<div class="col item" id="quick_compaire_'.$item->id.'" data-hash="0'.$i.'">
                    <div class="border" style="margin-right:12px;">
						<div class="row">
							<div class="col-5 p-0">
								<a href="'.$link.'" class="img-container">
									<div class="crop mh-active" style="min-width: 120px;max-width: 120px;width: 120px;max-height:100px;min-height:100px;height: 100px;border-radius:8px !important;background-image:url(\''.$img_path .'\')"></div>						
								</a>
							</div>
							<div class="col-7" style="position: relative;">
							<a href="javascript:void(0)" class="link icon_del_compaire" data-id="'.$item->id.'" style="position: absolute; right: 0px;" data-type="compair_prod_property" data-toggle="tooltip" data-placement="left" title="Remove Compaired Property"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.5 4.5L4.5 13.5M4.5 4.5L13.5 13.5" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></i></a>
							<a class="link fs-18 lh-28 fw-600" href="'.$link.'" style="color: #141414;">'.$name.'</a>
							<p class="m-0 fs-16 lh-24 fw-400 pb-24" style="color: #757575;">'.$address .'</p>
							<p class="m-0 fs-16 lh-24 fw-600" style="color: #757575;">'.$price.'</p>
							</div>
						</div>
                    </div>
                </div>';
                $i++;
            }
            $html .= '</div>';
        }
        $data = array();
        $data['html'] = $html;
        $data['comp_count'] = $pc1;
        echo json_encode($data);
    }
    public function remove_compair_item(Request $request){
        $id = $request->input('property_id');
        $session_name = $request->input('type');
        $cp = session($session_name);
        if(!empty($request->input('clear'))){
            $request->session()->forget($session_name);
        }else{
            $p_ids = array();
            if(!empty($cp)){
				if($cp[0] == ','){
					$cp= substr($cp, 1,strlen($cp));
				}
                if (strpos($cp, ',') !== false) {
                    $p_ids = explode(",",$cp);
                    if (($key = array_search($id, $p_ids)) !== false) {
                        unset($p_ids[$key]);
                    }
                }else{ 
                   $request->session()->forget($session_name);
                }
            }
			
            $request->session()->put($session_name, implode(',',$p_ids));
            $pc = 0;
			if($session_name == 'compair_prod'){
				$cp = session('compair_prod');
				$prod_ids = array();
				if(!empty($cp)){
					if($cp[0] == ','){$cp= substr($cp, 1,strlen($cp));}
					if(strpos($cp, ',') !== false) {
						$prod_ids = explode(',',$cp);
					}else{
						$prod_ids[] =$cp;
					}
				}
				if(!empty($prod_ids)){
					 $pc = count($prod_ids);
				}
			}
            $pc1 = 0;
			if($session_name == 'compair_prod_property'){
				$cp1 = session('compair_prod_property');
				$prod_ids1 = array();
				if(!empty($cp1)){
					if($cp1[0] == ','){$cp1= substr($cp1, 1,strlen($cp1));}
					if(strpos($cp1, ',') !== false) {
						$prod_ids1 = explode(',',$cp1);
					}else{
						 $prod_ids1[] =$cp1;
					}
				}
				$pc1 = count($prod_ids1);
            }
            echo ($pc + $pc1);
        }
    }
    public function compaired(){
        $properties = '';
        $data1 = session('compair_prod_property');
        if(!empty($data1)){
            $prod_ids1 = explode(',',$data1);
            $properties =  Properties::whereIn('id', $prod_ids1)->get();
        }
        $compaired_list = Properties::where('status', 1)->inRandomOrder()->get();
        return view('pages.compaired', compact('properties','compaired_list'));
    }
    public function compaired_projects(){
        $properties = array();
        $data = session('compair_prod');
        if(!empty($data)){
            $prod_ids = explode(',',$data);
            $properties =  Projects::whereIn('id', $prod_ids)->get(); 
        } 
        $compaired_list = Projects::where('status', 1)->inRandomOrder()->get();
        return view('pages.compaired_projects', compact('properties','compaired_list'));
    }
    public function add_to_compair_property_bluk(Request $request){
        $ids = $request->input('add_to_compair');
        foreach($ids as $id){
        if($request->session()->has('compair_prod_property')){
            $data = session('compair_prod_property');
            $prod_ids = array();
            if (strpos($data, ',') !== false) {
                $prod_ids = explode(',',$data);
            }else{
               $prod_ids[] = $data; 
            }
            if (!in_array($id, $prod_ids)){
                $prod_ids[] = $id;
                $request->session()->put('compair_prod_property', implode(',',$prod_ids));
            }
        }else{
            $request->session()->put('compair_prod_property', $id);
        }
        }
        return redirect()->back();
    }
    public function add_to_compair_project_bluk(Request $request){
        $ids = $request->input('add_to_compair');
        foreach($ids as $id){
			if($request->session()->has('compair_prod')){
				$data = session('compair_prod');
				$prod_ids = array();
				if (strpos($data, ',') !== false) {
					$prod_ids = explode(',',$data);
				}else{
				   $prod_ids[] = $data; 
				}
				if (!in_array($id, $prod_ids)){
					$prod_ids[] = $id;
					$request->session()->put('compair_prod', implode(',',$prod_ids));
				}
			}else{
				$request->session()->put('compair_prod', $id);
			}
        }
        return redirect()->back();
    }
    public function add_to_favorite(Request $request){
        $user_id = (!empty($request->input('user_id')))? $request->input('user_id') : '';
        $del_action = (!empty($request->input('action')))? $request->input('action') : '';
        $property_id = (!empty($request->input('property_id')))? $request->input('property_id') : '';
        $type = (!empty($request->input('type')))? $request->input('type') : '';
		$res['property_id'] = $property_id;
		$saved_prop = 0;
		$count_cart =0;
		$prod_ids = array();
		if($user_id ==''){
			if($type == 'property'){
				if($request->session()->has('saved_property')){
					$data = ltrim(session('saved_property'), ',');
					if (strpos($data, ',') !== false) {
						$prod_ids = explode(',',$data);
					}else{
						if(!empty($data)){
							$prod_ids[] = $data; 
						}
					}
					if (!in_array($property_id, $prod_ids)){
						$prod_ids[] = $property_id;
						$request->session()->put('saved_property', implode(',',$prod_ids));
					}else{
						if($del_action =='remove'){
							if (($key = array_search($property_id, $prod_ids)) !== false) {
								unset($prod_ids[$key]);
							}
							$request->session()->forget('saved_property');
							$request->session()->put('saved_property', implode(',',$prod_ids));
						}
					}
				}else{
					$prod_ids[] = $property_id;
					$request->session()->put('saved_property', $property_id);
				}
			}
			if($type == 'project'){
				
				if($request->session()->has('saved_project')){
					$data = session('saved_project');
					if (strpos($data, ',') !== false) {
						$prod_ids = explode(',',$data);
					}else{
						if(!empty($data)){
							$prod_ids[] = $data; 
						}
					}
					if (!in_array($property_id, $prod_ids)){
						$prod_ids[] = $property_id;
						$request->session()->put('saved_project', implode(',',$prod_ids));
					}else{
						if($del_action =='remove'){
							if (($key = array_search($property_id, $prod_ids)) !== false) {
								unset($prod_ids[$key]);
							}
							$request->session()->forget('saved_project');
							$request->session()->put('saved_project', implode(',',$prod_ids));
						}
					}
				}else{
					$request->session()->put('saved_project', $property_id);
					$prod_ids[] = $property_id;
				}
			}
			$saved_prop = count($prod_ids);
		}else{
			$type = $request->input('type');
			$check =  SavedProperty::where(array('user_id'=>$user_id,'property_id'=>$property_id))->get();
			$res = array();
			if(count($check)>0){
			   SavedProperty::where(['user_id' =>$user_id,'type'=>$type,'property_id'=>$property_id])->delete();
			}else{
			   $data = array(
						'user_id'       =>$user_id,
						'type'          =>$type,
						'property_id'   =>$property_id,
						'created_at'    =>date("Y-m-d H:i:s"),
				   );
			   $insert = SavedProperty::insert($data);
			}
			$count_cart =  SavedProperty::where(array('user_id'=>$user_id))->get()->count();
		}
        $res['count'] = $count_cart;
		$res['scount'] = $saved_prop;
        $request->session()->put('cart_count', $count_cart);
        echo json_encode($res);
    }
    public function about_us_sendemail(Request $request){
    	$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
	    $rule=array(
		        'name' => 'required',
				'email' => 'required|email',
		        'your_message' => 'required' 
		   		 );
	   	 $validator = \Validator::make($data,$rule);
 
        if ($validator->fails())
        {
                return redirect()->back()->withErrors($validator->messages())->withInput();
        } 
        $data_email = array(
                'name' => $inputs['name'],
                'email' => $inputs['email'],
                'phone' => $inputs['phone'],
                'your_message' => $inputs['your_message']
                );
		$block_email_find = Block_email::where('email', $inputs['email'])->first();
		$found_block_email = (!empty($block_email_find->email))? $block_email_find->email :'';
		if($found_block_email == ''){
			$send = \Mail::send('emails.contact', $data_email, function($message) use ($inputs){
                $message->to($inputs['email'], getcong('site_name'))
                ->from(getcong('site_email'), getcong('site_name'))
                ->subject(getcong('site_name').' About Us');
			});
		}
        \Session::flash('flash_message_success', 'Thanks for contacting us!');
		
 		 return \Redirect::back();
    }
    public function contact_us_sendemail(Request $request){
    	$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
        $contact = ContactUs::where('email', $inputs['email'])->first();
        if(!empty($contact->id)){
           $contact_id = $contact->id;
           //$contact = new Enquire; 
           //$contact->contact_id = $contact_id;
           $contact->id = $contact_id;
        }else{
            $contact = new ContactUs;
        }
	    $rule=array(
				'email' => 'required|email',
				'your_message' => 'required',
				'resume' => 'mimes:doc,pdf,docx|max:2048',
				'phone' => 'required|numeric|min:0|not_in:0',
		        'g-recaptcha-response' => 'required|captcha'
		   		 );
	   	 $validator = \Validator::make($data,$rule);
 
        if ($validator->fails()){
                //return redirect()->back()->withErrors($validator->messages())->withInput();
				return redirect()->to(url()->previous() . '#error_msg')->withErrors($validator->messages())->withInput();
        } 
        $name = (!empty($inputs['name']))? $inputs['name'] :'';
		$fname ='';
        if(!empty($inputs['f_name'])){
          $name = $inputs['f_name']; 
          $fname = $inputs['f_name']; 
        }
		$lname ='';
        if(!empty($inputs['l_name'])){
          $name = $name.' '.$inputs['l_name']; 
		  $lname = $inputs['l_name'];
        }
        $phone = (!empty($inputs['phone']))? $inputs['phone'] :'';
		$interest = (!empty($inputs['interest']))? $inputs['interest'] :"";
        $website = (!empty($inputs['website']))? $inputs['website'] : $interest;
		$resume = '';
		if(!empty($request->file('resume'))){
			ini_set('memory_limit', '-1');
		   $t_user_image = $request->file('resume');
		   //print_r($t_user_image);
			$tmpFilePath = public_path().'/upload/enquery/';
			$hardPath =  $request->file('resume')->getClientOriginalName();
			//$img = Image::make($t_user_image);
			$t_user_image->move($tmpFilePath,$hardPath);
			$resume = \URL::to('/public/upload/enquery').'/'.$hardPath;
		}
		$image_url = 'https://www.acasa.ae/public/upload/media/property-m9rtgtf0k-www.luxiador.com_17_Icon_Bay_Tower125.webp';
	

        $data_email = array(
                'name' => $name,
                'email' => $inputs['email'],
                'phone' => $phone,
                'website' =>$website,
                'your_message' => $inputs['your_message'],
				'image_url' => $image_url,
                );
		$source = '';
		if(!empty($resume)){
			$source ='Job Seeker';
		}else{
			$source ='Website Contact';
		}
		$contact->source = $source;
		//if(empty($contact)){
			$contact->name = $name;
			$contact->email = (!empty($inputs['email']))? $inputs['email'] :'';
			$contact->phone = $phone;
			$contact->website = $website;
			$contact->contact_type = 'Buyer';
			$contact->surname = $fname;
			$contact->first_name = $fname;
			$contact->last_name = $lname;
		//}
		$contact->resume = (!empty($resume))? $resume : null;
		$contact->message = (!empty($inputs['your_message']))? $inputs['your_message'] :'';
        if($contact->save()){
			$block_email_find = Block_email::where('email', $inputs['email'])->first();
			$found_block_email = (!empty($block_email_find->email))? $block_email_find->email :'';
			if($found_block_email == ''){
				if(!empty($resume)){
					\Mail::send('emails.contact', $data_email, function($message) use ($inputs,$resume){
						$message->to(getcong('contact_us_email'), getcong('site_name'))
						->cc(['b@dluxuryhomes.com','rajat@acasa.ae','uis.mahendra@gmail.com'])
						->from(getcong('site_email'), getcong('site_name'))
						->subject('Enquiry For Job Seeker in '.getcong('site_name'))->attach($resume);
					});
				}else{
					\Mail::send('emails.contact', $data_email, function($message) use ($inputs){
						$message->to(getcong('contact_us_email'), getcong('site_name'))
						->cc(['b@dluxuryhomes.com','rajat@acasa.ae','uis.mahendra@gmail.com'])
						->from(getcong('site_email'), getcong('site_name'))
						->subject('New Website Contact In '.getcong('site_name'));
					});	
				}
			}
			\Session::flash('flash_message_contact', 'Thanks for contacting us!');
        }
		
		if(!empty($inputs['request_from_project_landing'])){
			return \Redirect('thank-you');
		}else{
			return \Redirect::back();
		}
    }
    public function sell_submit(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
        $sell = new Sell;
        
	    $rule=array(
                'first_name' =>	'required',
				'email'      => 'required|email',
		        'mobile'    => 'required|numeric|min:0|not_in:0',
		        'accept'     => 'required',
				'add_document' => 'mimes:ppt,pptx,jpg,jpeg,png,doc,docx,pdf,xls,xlsx|max:2048',
		        'g-recaptcha-response' => 'required|captcha'
		   		 );
	   	 $validator = \Validator::make($data,$rule);
        if ($validator->fails()){
				return redirect()->to(url()->previous() . '#sec2-form')->withErrors($validator->messages())->withInput();
		}
        if(!empty($inputs['first_name'])){
          $first_name = $inputs['first_name']; 
        }else{
            $first_name = '';
        }
        
        if(!empty($inputs['last_name'])){
          $last_name = $inputs['last_name']; 
        }else{
            $last_name = '';
        }
        $name = $first_name . ' '. $last_name;
        
        if(!empty($inputs['mobile'])){
          $mobile = $inputs['mobile']; 
        }else{
            $mobile = '';
        }
        $email = (!empty($inputs['email']))? $inputs['email'] :'';
        $address = (!empty($inputs['address']))? $inputs['address'] :'';
        $city = (!empty($inputs['city']))? $inputs['city'] :'';
        $community = (!empty($inputs['community']))? $inputs['community'] :'';
        $idea_price = (!empty($inputs['idea_price']))? $inputs['idea_price'] :'';
        $additional_info = (!empty($inputs['additional_info']))? $inputs['additional_info'] :'';
        $bedrooms = (!empty($inputs['bedrooms']))? $inputs['bedrooms'] :'';
        
        $sqr_ft = (!empty($inputs['sqr_ft']))? $inputs['sqr_ft'] :'';
        $building_name = (!empty($inputs['building_name']))? $inputs['building_name'] :'';
		$attachment = '';
		if(!empty($request->file('add_document'))){
			ini_set('memory_limit', '-1');
		   $t_user_image = $request->file('add_document');
		   //print_r($t_user_image);
			$tmpFilePath = public_path().'/upload/enquery/';
			$hardPath =  $request->file('add_document')->getClientOriginalName();
			//$img = Image::make($t_user_image);
			$t_user_image->move($tmpFilePath,$hardPath);
			$attachment = \URL::to('/public/upload/enquery').'/'.$hardPath;
		}
        
        $stubscribe = (!empty($inputs['stubscribe']))? $inputs['stubscribe'] :0;
        $data_email = array('name' => $name,'email' => $email,'address' => $address,'mobile' => $mobile,'idea_price' => $idea_price,
				'bedrooms' => $bedrooms,'sqr_ft' => $sqr_ft,'building_name' => $building_name,'city' =>$city,
                'community' =>$community,'additional_info' =>$additional_info);
        $sell->first_name = $first_name;
        $sell->last_name = $last_name;
        $sell->mobile = $mobile;
        $sell->email = $email;
        $sell->address = $address;
        $sell->city = $city;
        $sell->community = $community;
        $sell->idea_price = $idea_price;
        $sell->additional_info = $additional_info;
        $sell->bedrooms = $bedrooms;
        $sell->sqr_ft = $sqr_ft;
        $sell->building_name = $building_name;
        $sell->add_document = $attachment;
        $sell->stubscribe = $stubscribe;
        $sell->create_date = Carbon::now();
        $sell->update_date = Carbon::now();
        $sell->status = 1;
        
        if($sell->save()){
		if($attachment !=''){
			\Mail::send('emails.sell', $data_email, function($message) use ($inputs, $attachment){
                $message->to(getcong('contact_us_email'), getcong('site_name'))
				->cc(['b@dluxuryhomes.com','rajat@acasa.ae'])
                ->from(getcong('site_email'), getcong('site_name'))
                ->subject(getcong('site_name').' Sell Property')->attach($attachment);
			});
		}else{
			\Mail::send('emails.sell', $data_email, function($message) use ($inputs){
			$message->to(getcong('contact_us_email'), getcong('site_name'))
			->cc(['b@dluxuryhomes.com','rajat@acasa.ae'])
			->from(getcong('site_email'), getcong('site_name'))
			->subject(getcong('site_name').' Sell Property');
			});	
		}
        \Session::flash('flash_message_sell', 'Thanks for contacting us!');
        }
 		 return \Redirect::back();
    }
    public function home_contact_sendemail(Request $request){   
    	$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
	    $rule=array(
		        'name' => 'required',
				'email' => 'required|email',
		        'your_message' => 'required' 
		   		 );
	   	 $validator = \Validator::make($data,$rule);
        if ($validator->fails()){
                return redirect()->back()->withErrors($validator->messages())->withInput();
        } 
        $data_email = array(
                'name' => $inputs['name'],
                'email' => $inputs['email'],
                'phone' => $inputs['phone'],
                'website' => $inputs['website'],
                'your_message' => $inputs['your_message']
                );    
		$block_email_find = Block_email::where('email', $inputs['email'])->first();
		$found_block_email = (!empty($block_email_find->email))? $block_email_find->email :'';
		if($found_block_email == ''){
			$mail =  \Mail::send('emails.contact', $data_email, function($message) use ($inputs){
					$message->to(getcong('contact_us_email'), getcong('site_name'))
					->from(getcong('site_email'), getcong('site_name'))
					->subject($inputs['subject']);
			});
		}
        
         \Session::flash('flash_message_contact', 'Thanks for contacting us!');
 		 return \Redirect::back();
    }
    public function login(){   
    	if (Auth::check()) {
                        
            return redirect('dashboard'); 
        }
 
        return view('pages.login');
    }
    public function postLogin(Request $request){
    //echo bcrypt('123456');
    //exit;	
    if(getcong('recaptcha')==1){  	
      $this->validate($request, [
            'email' => 'required|email', 'password' => 'required','g-recaptcha-response' => 'required|captcha' 
        ]);
    }else{
        $this->validate($request, [
            'email' => 'required|email', 'password' => 'required'
        ]);
    }
	$credentials = $request->only('email', 'password'); 
	 if (Auth::attempt($credentials, $request->has('remember'))) {

		if(Auth::user()->status=='0'){
			\Auth::logout();    
			\Session::flash('flash_message', 'Your account is not activated yet, please check your email.');
			return \Redirect::back();				
			//return redirect('/login')->withErrors('Your account is not activated yet, please check your email.');
		}

		return $this->handleUserWasAuthenticated($request);
	}
	\Session::flash('flash_message', 'The email or the password is invalid. Please try again.');
	return \Redirect::back();
	//return redirect('/login')->withErrors('The email or the password is invalid. Please try again.');
        
    }
    protected function handleUserWasAuthenticated(Request $request){
        if (method_exists($this, 'authenticated')) {
            return $this->authenticated($request, Auth::user());
        }
        return redirect('/dashboard'); 
    }
    public function register(){   
    	if (Auth::check()) {
                        
            return redirect('admin/dashboard'); 
        }
        
        return view('pages.register');
    }
    public function postRegister(Request $request){
    	$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
	    $job_seeker = (!empty($inputs['job_seeker']))? $inputs['job_seeker'] : '';
	    if($job_seeker == 1){
	        $rule=array(
		        'name' => 'required',
		        'email' => 'required|email|max:75|unique:users',
		        'resume' => 'mimes:doc,docx,pdf,zip|max:2048',
                'g-recaptcha-response' => 'required|captcha'
                );
		}else{
           if(getcong('recaptcha')==1){
			   //|regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\d\x])(?=.*[!$#%]).*$/
    	        $rule=array(
    		        'email' => 'required|email|max:75|unique:users',
    		        'password' => 'required|confirmed|min:8',
                    'g-recaptcha-response' => 'required|captcha'
                    );
            }else{
                $rule=array(
                    'email' => 'required|email|max:75|unique:users',
                    'password' => 'required|confirmed|min:8'  
                    );
            }
		}
		//, at least one lowercase, at least one uppercase, at least one digit and must contain a special character.
		$customMessages = [
		'email.unique' => 'You already have an account with this email do you want to <a style="color:#000;" href="'. url('password/email') .'">Reset Password</a>',
		'password.regex'=>'Password must be at least 8 characters in length.'
		];
	   	$validator = \Validator::make($data,$rule, $customMessages);
      
        if($validator->fails()){
            //$msg = $validator->messages();
            return redirect()->back()->withErrors($validator->messages())->withInput();
        }
        $user = new User;
		$string = str_random(15);
		$name = '';
		$fname = (!empty($inputs['first_name']))? $inputs['first_name'] : '';
		$lname = (!empty($inputs['last_name']))? $inputs['last_name'] : '';
		$name = (!empty($inputs['name']))? $inputs['name'] : '';
		if($fname !='' || $lname !=''){
				$name = $fname.' '.$lname;
		}else{
			$name = $name;
		}
		$inputs['name'] = $name;
		$user_email= $inputs['email'];
		$phone= (!empty($inputs['phone']))? $inputs['phone'] : '';
		if(!empty($inputs['salutation'])){
			$user->salutation = $inputs['salutation'];
		}
		$user->usertype = ($job_seeker == 1)? 'job_seeker' : 'User';
		$user->full_name = $name;		 
		$user->email = $user_email;	
		$user->phone = $phone;
		$user->first_login = 0;
		$inputs['password'] = (!empty($inputs['password']))? $inputs['password'] : 123456;
		$user->password= bcrypt($inputs['password']); 
		$user->confirmation_code= $string;
		if($job_seeker == 1){
		   $user->about =  $inputs['message'];
            if($request->file('resume')){
                ini_set('memory_limit', '-1');
               $t_user_image = $request->file('resume');
               //print_r($t_user_image);
                $tmpFilePath = public_path().'/upload/enquery/';
                $hardPath =  $request->file('resume')->getClientOriginalName();
                //$img = Image::make($t_user_image);
                $t_user_image->move($tmpFilePath,$hardPath);
                $user->resume = $hardPath;
            }
		}
	    $user->save();
        //Verify user
        $data_email = array('name' => $name, 'confirmation_code' => $string);    
        \Mail::send('emails.verify', $data_email, function($message) use ($inputs){
            $message->to($inputs['email'], $inputs['name'])
            ->from(getcong('site_email'), getcong('site_name'))
            ->subject('Welcome to'.getcong('site_name'));
        });
        \Session::flash('flash_message', 'Please verify your account. We\'ll send a verification link to the email address.');
        return \Redirect::back();
    }
    public function logout(){
        Auth::logout();

        //return redirect('admin/');
        return redirect('/');
    }
    public function confirm($code){
        $user = User::where('confirmation_code',$code)->first();
 		$user->status = '1'; 
 		$user->save();
 		\Session::flash('flash_message', 'Confirmation successfully...');
        return redirect('login/');
        //return view('pages.login');
    }
    public function sitemap(){
        $site_url=\URL::to('/');
        $properties = Properties::where(['status'=>'1'])->orderBy('id', 'desc')->get();
        return response()->view('pages.sitemap',compact('site_url','properties'))->header('Content-Type', 'text/xml');
    }
    public function googled743f824a1985c4f(){
        return response()->view('pages.google')->header('Content-Type', 'text/html');
    }
    public function robots(){
		echo 'hello';die();
		
        //return response()->view('pages.robot')->header('Content-Type', 'text/plain');
    }

	public function get_chat_question(Request $request){
        $id = $request->input('id');
		$ques = Chatquestion::where(['id'=>$id, 'status'=>1])->first();
		echo $ques->question;
	}
	public function get_chat_answer(Request $request){
        $id = $request->input('id');
		if($id == 'resume'){
			$html = '<div class="form-control border-0 chat_attachment_container">
					<!--<label>Upload Your CV </label>-->
					<div class="row">
						<div class="col-8 p-0">
							<input type="file" class="form-control" name="resume" accept="application/msword, application/vnd.ms-excel, application/vnd.ms-powerpoint, text/plain, application/pdf" />
						</div>
						<div class="col-4 p-0 text-end">
							<button name="save" type="submit" class="btn bg-black text-white">Upload</button>
						</div>
					</div>
					<div class="clearfix"></div>
					<em style="font-size: 12px;color: #D09125;">maximum upload file size: 1mb, only doc,docx and pdf are allowed.</em>
					</div>';
		}else{
			$ques = Chatanswer::where(['q_id'=>$id, 'status'=>1])->first();
			$ans= json_decode($ques->answer, TRUE);
			$html = '<div class="user text-start chat_radio_container">';
				$i=1;
				foreach($ans as $an){
					$html .='<div class="form-check">
					  <input class="form-check-input choose_ans" type="radio" name="choose_ans_'.$an['qid'].'" id="'.$an['qid'].'_'.$i.'" value="'.$an['qid'].'">
					  <label class="form-check-label" for="'.$an['qid'].'_'.$i.'">'.$an['key'].'</label>
					</div>';
					$i++;
				}
			}
			$html .='</div><div class="clearfix"></div>';
		echo $html;
		exit();
	}
	public function chat_form_save(Request $request){
        $data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		$resume = (!empty($request->file('resume')))? $request->file('resume') : '';
		$ip = $request->ip();
		$name = (!empty($inputs['name']))? $inputs['name'] :'';
		$email = (!empty($inputs['email']))? $inputs['email'] :'';
		$phone = (!empty($inputs['phone']))? $inputs['phone'] :'';
		$chat = Chat::where('ip', $ip)->orWhere(['name'=>$name, 'email'=>$email, 'phone'=>$phone])->first();
		$lead = Leads::where('ip', $ip)->orWhere(['name'=>$name, 'email'=>$email, 'phone'=>$phone])->first();
		if(!empty($chat->id)){
			$chat = Chat::findOrFail($chat->id);
		}else{
			$chat = new Chat;
		}
		if(!empty($lead->id)){
			$lead = Leads::findOrFail($lead->id);
		}else{
			$lead = new Leads;
		}
		$exits_resume = (!empty($chat->resume))? $chat->resume : '';
		$hardPath = '';
		if($resume != '' && $exits_resume == ''){
			ini_set('memory_limit', '-1');
			$tmpFilePath = public_path().'/upload/enquery/';
			$hardPath =  $request->file('resume')->getClientOriginalName();
			$resume->move($tmpFilePath,$hardPath);
			echo 'We have received your application, Thank you.';
		}
		if(!empty($hardPath)){
			$chat->resume = url('/public/upload/enquery/'.$hardPath);
			$lead->attachment = url('/public/upload/enquery/'.$hardPath);
		}
		$chat->name = $name;
		$chat->email = $email;
		$chat->ip = ($ip !='')? $ip : '';
		$chat->phone = $phone;
		if(!empty($inputs['chat_history'])){
			$chat->history = $inputs['chat_history'];
			//$lead->message = $inputs['chat_history'];
		}
		if(!empty($inputs['chat_html'])){
			$lead->message = $inputs['chat_html'];
		}
		$chat->save();
		$lead->title = 'Chat history with - '.$name;
		$lead->name = $name;
		$lead->email = $email;
		$lead->phone = $phone;		
		$lead->save();
		$ml = Leads::where(['name'=>$name, 'email'=>$email])->first();
		if(!empty($ml->id)){
			
			$data_email = array(
					'name' => $ml->name,
					'email' => $ml->email,
					'phone' => $ml->phone,
					'message' => $ml->message,
				);  
			try{
				Mail::send('emails.contact', $data_email, function($message)use($ml) {
				$message->to($ml->email, $ml->name)
				->from(getcong('site_email'), getcong('site_name'))
				->subject('Chat History with '.$ml->name.' - Acasa');
				});
				/*
				Mail::send('emails.contact_owner', $data_email, function($message)use(ml) {
				$message->to(['b@dluxuryhomes.com','rajat@acasa.ae','findus@acasa.ae'], $ml->name)
				->bcc(getcong('contact_us_email'), getcong('site_name'))
				->from(getcong('site_email'), getcong('site_name'))
				->subject('Chat History with '.$ml->name.' - Acasa');
			   });
			   */
			}catch(JWTException $exception){
				$this->serverstatuscode = "0";
				$this->serverstatusdes = $exception->getMessage();
			}
		}
		
	}
	public function favourite_property(){
		$saved_prop = []; 
		$saved_proj = []; 
        $user_id = (!empty(Auth::user()->id))? Auth::user()->id : '';
		$prod_ids=array();
		$proj_ids=array();
		if(!empty(session('saved_property'))){
			$data=session('saved_property');
			if(strpos($data, ',') !== false){
				$prod_ids=explode(',',$data);
			}else{
			   $prod_ids[]=$data; 
			}
			$saved_prop=count($prod_ids);
		}
		if(!empty(session('saved_project'))){
			$data=session('saved_project');
			if(strpos($data, ',') !== false){
				$proj_ids=explode(',',$data);
			}else{
			   $proj_ids[]=$data; 
			}
			$saved_proj=count($proj_ids);
		}
		$saved_property = array();
		$saved_project = array();
		if(!empty($user_id)){
			if(!empty(session('saved_property'))){
				foreach($prod_ids as $propery){
					$save_property = new SavedProperty;
					$save_property->user_id = $user_id;
					$save_property->type = 'property';
					$save_property->property_id = $propery;
					$save_property->created_at = date("Y-m-d H:i:s");
					$save_property->save();
					session()->forget('saved_property');
				}
			}
			if(!empty(session('saved_project'))){
				foreach($proj_ids as $propery){
					$save_property = new SavedProperty;
					$save_property->user_id = $user_id;
					$save_property->type = 'project';
					$save_property->property_id = $propery;
					$save_property->created_at = date("Y-m-d H:i:s");
					$save_property->save();
					session()->forget('saved_project');
				}
			}
			$saved_property =  SavedProperty::where(['user_id'=> $user_id, 'type'=>'property'])->get();
			$saved_property =  SavedProperty::where(['user_id'=> $user_id])->get();
			//$saved_project =  SavedProperty::where(['user_id'=> $user_id, 'type'=>'project'])->get();
		}
		
		$temp_property=array();
		$temp_project=array();
		if(!empty($prod_ids)){
			$temp_property =  Properties::whereIn('id', $prod_ids)->get();
		}
		if(!empty($proj_ids)){
			$temp_project =  Projects::whereIn('id', $proj_ids)->get();
		}
        return view('pages.my_favorites',compact('saved_property', 'temp_property', 'temp_project', 'saved_prop','saved_proj'));
    }
	public function thank_you(){
		return view('pages.thankyou');
	}
	// Fetch records
   public function getlocations(Request $request){
      $search = $request->search;
	  $property = array();
      if($search == ''){
         $property = Projects::orderby('ProjectName','asc')
			->select('id','ProjectName as name')
			->limit(5)->where('status', 1)->orderby('name','asc')->get();
      }else{
		$employees = Community_data::select('id','name')->where('name', 'like', '%' .$search . '%')->where('status', 1);
		$property = Projects::orderby('ProjectName','asc')
			->select('id','ProjectName as name')
			->where('ProjectName', 'like', '%' .$search . '%')
			->union($employees)
			->limit(10)->where('status', 1)->orderby('name','asc')->get();
      }

      $response = array();
      foreach($property as $employee){
         $response[] = array(
              "id"=>$employee->name,
              "text"=>$employee->name
         );
      }
      return response()->json($response); 
   } 
   public function getcontacts(Request $request){
      $search = $request->search;
      if($search == ''){
         $employees = ContactUs::orderby('name','asc')
		 ->select('id','name', 'email')
		 ->where('name', '!=','')
		 ->limit(10)->get();
      }else{
		$employees = ContactUs::select('id','name', 'email', 'phone', 'landline')
		->where('name', 'like', '%' .$search . '%')
		->orWhere('email', 'like', '%' .$search . '%')
		->where('name', '!=','')
		->limit(10)->orderby('name','asc')->get();
      }

      $response = array();
      foreach($employees as $employee){
		$emails = (!empty($employee->email))? $employee->email : '';
		$email = array();
		if (strpos($emails, ',') !== false) {
			$email = explode(',',$emails);
		}else{
		   $email[] = $emails; 
		}
		$email = $email[0];
		//
		$phones = (!empty($employee->phone))? $employee->phone : '';
		$phone = array();
		if (strpos($phones, ',') !== false) {
			$phone = explode(',',$phones);
		}else{
		   $phone[] = $phones; 
		}
		$phone = $phone[0];
         $response[] = array(
              "id"=>$employee->id,
              "text"=>'Name: '.$employee->name.' Email: '.$email.' Phone: '.$phone
         );
      }
      return response()->json($response); 
   }
   public function getdeveloper(Request $request){
      $search = $request->search;
      if($search == ''){
         $employees = \App\Models\Internationaldevelopers::orderby('name','asc')
		 ->select('id','name', 'email')
		 ->where('name', '!=','')
		 ->limit(10)->get();
      }else{
		$employees = \App\Models\Internationaldevelopers::select('id','name', 'email')
		->where('name', 'like', '%' .$search . '%')
		->orWhere('email', 'like', '%' .$search . '%')
		->where('name', '!=','')
		->limit(10)->orderby('name','asc')->get();
      }

      $response = array();
      foreach($employees as $employee){
		  $em = (!empty($employee->email))? '('. $employee->email .')' : '';
         $response[] = array(
              "id"=>$employee->id,
              "text"=>$employee->name.' '.$em
         );
      }
      return response()->json($response); 
   }
   
   public function job_detail($slug){
	   $jobs = Jobs::where('link', $slug)->first();
	   return view('pages.job-inside',compact('jobs'));
   }
   public function job_apply(Request $request){
	    $data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		$job = new Applyedjobs;
		
		$rule=array(
                'first_name' =>	'required',
                'last_name' =>	'required',
				'email'      => 'required|email',
   'phone'    => 'required|numeric|not_in:000|not_in:0000|not_in:00000|not_in:000000|not_in:0000000|not_in:00000000|not_in:000000000|not_in:00000000000',
		        'current_last_employer'    => 'required',
		        'employment_status'    => 'required',
				'resume.*' => 'mimes:doc,pdf,docx,zip',
		        'g-recaptcha-response' => 'required|captcha'
		   		 );
	   	 $validator = \Validator::make($data,$rule);
		 if($validator->fails()){
            //$msg = $validator->messages();
            //return redirect()->back()->withErrors($validator->messages())->withInput();
			return redirect()->to(url()->previous() . '#error_msg')->withErrors($validator->messages())->withInput();
        }
		 $first_name = (!empty($inputs['first_name']))? $inputs['first_name'] : '';
		 $last_name = (!empty($inputs['last_name']))? $inputs['last_name'] : '';
		 $name = $first_name.' '.$last_name;
		 $email = (!empty($inputs['email']))? $inputs['email'] : '';
		 $phone = (!empty($inputs['phone']))? $inputs['phone'] : '';
		 $info = (!empty($inputs['message']))? $inputs['message'] : '';
		 $current_last_employer = (!empty($inputs['current_last_employer']))? $inputs['current_last_employer'] : '';
		 $current_job_title = (!empty($inputs['current_job_title']))? $inputs['current_job_title'] : '';
		 $employment_status = (!empty($inputs['employment_status']))? $inputs['employment_status'] : '';
		 $term = (!empty($inputs['term']))? $inputs['term'] : '';
		 
		$job->first_name = $first_name;
		$job->last_name = $last_name;
		$job->email = $email;
		$job->phone = $phone;
		$job->message = $info;
		$job->current_last_employer = $current_last_employer;
		$job->current_job_title = $current_job_title;
		$job->employment_status = $employment_status;
		$job->term = $term;
		
		$attachment ='';
		$resume = (!empty($request->file('resume')))? $request->file('resume') : '';
		$exits_resume = (!empty($chat->resume))? $chat->resume : '';
		$hardPath = '';
		if($resume != '' && $exits_resume == ''){
			ini_set('memory_limit', '-1');
			$tmpFilePath = public_path().'/upload/resumes/';
			$hardPath =  $request->file('resume')->getClientOriginalName();
			$resume->move($tmpFilePath,$hardPath);
		}
		if(!empty($hardPath)){
			$attachment = url('/public/upload/resumes/'.$hardPath);
		}
		$job->resume = $attachment;
		
		if($job->save()){
			$data_email = array('name'=>$name, 'email'=>$email, 'phone'=>$phone, 'info'=>$info, 'current_last_employer'=>$current_last_employer, 'current_job_title'=>$current_job_title, 'employment_status'=>$employment_status);
			if($attachment !=''){
				\Mail::send('emails.job', $data_email, function($message) use ($inputs, $attachment){
					$message->to(getcong('contact_us_email'), getcong('site_name'))
					->cc(['b@dluxuryhomes.com','rajat@acasa.ae','uis.mahendra@gmail.com'])
					->from(getcong('site_email'), getcong('site_name'))
					->subject(getcong('site_name').' Job Apply')->attach($attachment);
				});
			}else{
				\Mail::send('emails.job', $data_email, function($message) use ($inputs){
				$message->to(getcong('contact_us_email'), getcong('site_name'))
				->cc(['b@dluxuryhomes.com','rajat@acasa.ae','uis.mahendra@gmail.com'])
				->from(getcong('site_email'), getcong('site_name'))
				->subject(getcong('site_name').' Job Apply');
				});	
			}
			\Session::flash('flash_message_job', 'Thanks for contacting us!');
        }
 		return \Redirect::back();
   }
   public function buyer_guid(){
		return view('pages.buyerguid');
   }
   public function seller_guid(){
	   return view('pages.sellerguid');
   }
   public function landing_page(){
	   return view('pages.landing-page');
   }
}