<?php
namespace App\Http\Controllers\Admin;
use PDF;
use Auth;
use App\Models\User;
use App\Models\Emailertemplate;
use App\Models\Column_action;
use App\Models\Internationaldevelopers;
use App\Models\Properties;
use App\Models\Projects;
use App\Models\Community_data;
use App\Models\Project_specs;
use App\Models\PropertyGallery;
use App\Models\Project_gallery;
use App\Models\Enquire;
use App\Models\Types;
use App\Models\ContactUs;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Units;
use App\Models\Community;
use App\Models\SubCommunity;
use App\Models\Developers;
use App\Models\Lifestyle;
use App\Models\Facilities;
use App\Models\Comments;
use App\Models\Property_locations;
use App\Models\Propertiesprices;
use App\Models\Commercialamenities;
use App\Models\Media;
use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\URL;
class ProjectsController extends MainAdminController
{
	public function __construct(){
		 $this->middleware('auth');	
		
		 parent::__construct();
         
    }
    public function projectlist(Request $request){  
    	$u_type = Auth::User()->usertype;
		if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
			\Session::flash('flash_message', 'Access denied!');
			return redirect('dashboard');
			
		}
        if(!empty($_COOKIE['country'])){
            $country_for =  $_COOKIE['country']; 
        }else{
            $country_for = 250;
        }    
		
		$column = 'id';
		$value = 'desc';
		if(isset($_POST['more_filter'])){
			$input 	= $request->input();
			$keyword = array();
			if(!empty($input['keyword1'])){
				$keyw= $input['keyword1'];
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
			$developer = array();
			if(!empty($input['developer_id'])){
				$developers= $input['developer_id'];
				foreach($developers as $word){
					$user = getINTDeveloperInfo($word);
					if(!empty($user->id)){
						$developer[] = $user->id;
					}
				}
			}
			$agent = array();
			if(!empty($input['agent_id'])){
				$agents= $input['agent_id'];
				foreach($agents as $word){
					$user = getUserInfo($word);
					if(!empty($user->id)){
						$agent[] = $user->id;
					}
				}
			}
			$type = array();
			if(!empty($input['for_prop'])){
				if(!empty(implode(',', $input['for_prop']))){
					$type = $input['for_prop'];
				}
			}
			$bedroom ='';
			if(!empty($input['rooms'])){
				if(!empty(implode(',', $input['rooms']))){
					$bedroom = $input['rooms'];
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
			$size_min = '';
			$size_max ='';
			if(!empty($input['area'])){
				$size_min = $input['area'];
			}
			if(!empty($input['area_end'])){
				$size_max = $input['area_end'];
			}
			
			$projects = new Projects;
			
			$propertieslist = $projects->MoreFilter($keyword, $type, $size_min, $size_max, $bedroom, $price_min, $price_max, $developer, $agent)
			->select('project_listing.*')
			->orderBy('project_listing.id','desc')
			->distinct()
			->paginate(100);
		}else{
			if(!empty($_REQUEST)){
				//if(!empty($_REQUEST['show_hide_column'])){
					foreach($_REQUEST as $k=>$v){
						if($k !='keyword' && $k !='more_filter'){
							$column = $k;
							$value = $v;
						}
					}
				//}
			}
			$propertieslist = Projects::where('country', $country_for)->orderBy($column,$value)->paginate(10);
		}
    	$count_project = Projects::where('country',$country_for)->get()->count();
		$project_sale = Projects::where('country',$country_for)->where('listing_type', 'Resale')->orderBy($column,$value)->limit(10)->get();	
		$count_project_sale = Projects::where('country',$country_for)->where('listing_type', 'Resale')->get()->count();
		
		$project_rent = Projects::where('country',$country_for)->where('listing_type', 'Rental')->orderBy($column,$value)->limit(10)->get();
		$count_project_rent = Projects::where('country',$country_for)->where('listing_type', 'Rental')->get()->count();

		$project_dev = Projects::where('country',$country_for)->where('listing_type', 'Off plan')->orderBy($column,$value)->limit(10)->get();
		$count_project_dev = Projects::where('country',$country_for)->where('listing_type', 'Off plan')->get()->count();
        
        $project_my = Projects::where('country',$country_for)->where('user_id', Auth::User()->id)->orderBy($column,$value)->limit(10)->get();
		$count_project_my = Projects::where('country',$country_for)->where('user_id', Auth::User()->id)->get()->count();
		if(isset($_POST['show_hide_column'])){
			$ncols = $request->input('cols');
			$all_cols = Column_action::where('module_name', 'project')->get();
			$n_cols = array();
			foreach($ncols as $k=>$v){
				$n_cols[] = $k;
			}
			$tot_cols = array();
			foreach($all_cols as $cols){
				$status= 1;
				$cl = (!empty($ncols[$cols->id]))? $ncols[$cols->id] : '';
				if($cl == 'yes'){
					$status = 1;
				}elseif($cl == 'no'){
					$status = 1;
				}else{
					$status = 0;
				}
				Column_action::where('id', $cols->id)->update(['status' => $status]);
			}
		}
    	if(isset($_GET['keyword'])){
        	$developer_by    =   (!empty($_GET['developer_by']))? $_GET['developer_by'] : '';
	        $country_for       =   (!empty($_GET['country_for']))? $_GET['country_for'] : '';	 	
		 	$keyword    =   (!empty($_GET['keyword']))? $_GET['keyword'] : '';
		 	$added_by   =   (!empty($_GET['added_by']))? $_GET['added_by'] : '';
		 	$id   =   (!empty($_GET['id']))? $_GET['id'] : '';
			
    	 	$propertieslist =  Projects::SearchByKeywordAdmin($keyword,$developer_by,$country_for,$added_by, $id)->paginate(10);
        }
		
		if(!has_permission('project_read')){
    	    $propertieslist = [];
    	}
    	
        return view('admin.pages.projects',compact('propertieslist', 'count_project', 'count_project_sale', 'project_sale', 
        'count_project_rent', 'project_rent', 'count_project_dev', 'project_dev', 'count_project_my', 'project_my'));
    }
	public function load_more_projects(Request $request){
		$order_column = $request->input('order_column');
		if($order_column == 'more_filter'){
			$order_column = 'id';
		}
		$order_order = $request->input('order_order');
		$column = $request->input('column');
		$value = $request->input('value');
		$count = $request->input('count');
		//$q = ContactUs::where('status', 1);
		if($column !='' && $value !=''){
			$inqs = Projects::where($column, $value)->orderBy($order_column, $order_order)->offset($count)->limit(10)->get();
		}else{
			$inqs = Projects::orderBy($order_column, $order_order)->offset($count)->limit(10)->get();
		}
		echo project_table_tr($inqs);
	}
    public function contact_us_list(){  
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

                \Session::flash('flash_message', 'Access denied!');

                return redirect('dashboard');
                
            }
    	
        $contactuslist = ContactUs::orderBy('id','desc')->paginate(10);
    	
        return view('admin.pages.contact_us_list',compact('contactuslist'));
    }
    public function delete_item(Request $request){
         if(!empty($request->input('pids'))){
            $type = (!empty($request->input('ptype')))? $request->input('ptype') : '';
            if(!empty($request->input('ptype'))){
                $projects = ($type== 'projects')? new Projects : new Properties;
                $dir = ($type == 'projects')? 'projects' : 'properties';
                $ptype = ($type == 'projects')? 'project' : 'property';
                foreach($projects->whereIn('id',$request->input('pids'))->get() as $item){
                    $id = $item->id;
                    if(!empty($item->featured_image)){
                        if(file_exists(public_path() .'/upload/'.$dir.'/'.$item->featured_image)){
                            \File::delete(public_path() .'/upload/'.$dir.'/'.$item->featured_image);
                        }
                        $fimg = str_replace('.jpg', '_l.jpg',$item->featured_image);
                        if(file_exists(public_path() .'/upload/'.$dir.'/'.$fimg)){
                            \File::delete(public_path() .'/upload/'.$dir.'/'.$fimg);
                        }
                    }
                    $medias = Media::where('module_id',$id)->where('module_type', $ptype)->get();
                    if(!empty($medias)){
                        foreach($medias as $mid){
                            if(!empty($mid->path)){
                                if(file_exists(public_path() .'/upload/media/'.$mid->path)){
                                    \File::delete(public_path() .'/upload/media/'.$mid->path);
                                    if(file_exists(public_path() .'/upload/media/medium/'.$mid->path)){
                                        \File::delete(public_path() .'/upload/media/medium'.$mid->path);
                                    }
                                    
                                    if(file_exists(public_path() .'/upload/media/thumbnail/'.$mid->path)){
                                        \File::delete(public_path() .'/upload/media/thumbnail/'.$mid->path); 
                                    }
                                    Media::where('id', $mid->id)->where('module_id',$id)->where('module_type', $ptype)->delete();  
                                }
                            }
                        }
                    }
                    Propertiesprices::where('property_id', $id)->where('type', $ptype)->delete();
                    Comments::where('p_id', $id)->where('type', $ptype)->delete();
                    Property_locations::where('property_id', $id)->where('type', $ptype)->delete();
                    Facilities::where('property_id', $id)->where('type', $ptype)->delete();
                    if($type == 'projects'){
                        Units::where('module_id', $id)->where('type', $ptype)->delete();
                    }
                    $projects->where('id', $id)->delete();
                }
            }
            if(!empty($request->input('user_type'))){
                if($request->input('user_type') == 'intdeveloper'){
                    $int_dev = new Internationaldevelopers;
                }
                if($request->input('user_type') == 'user'){
                    $int_dev = new User;
                }
                
                foreach($int_dev->whereIn('id',$request->input('pids'))->get() as $item){
                    $id = $item->id;
                    if($request->input('user_type') == 'intdeveloper'){
                        if(!empty($item->image)){
                            if(file_exists(public_path() .'/upload/developers/'.$item->image.'.jpg')){
                                \File::delete(public_path() .'/upload/developers/'.$item->image.'.jpg');
                            }
                        }
                    }
                    if($request->input('user_type') == 'user'){
                        if(!empty($item->image)){
                            if(file_exists(public_path() .'/upload/developers/'.$item->image_icon.'-s.jpg')){
                                \File::delete(public_path() .'/upload/developers/'.$item->image_icon.'-s.jpg');
                            }
                        }
                    }
                    $int_dev->where('id', $id)->delete();
                }
                
            }
            echo 1;
         }else{
             echo 0;
         }
         
    }
    public function change_status(Request $request){
         if(!empty($request->input('pids'))){
            $type = (!empty($request->input('ptype')))? $request->input('ptype') : '';
            $projects = new Properties;
            if($type== 'projects'){
              $projects = new Projects;
            }
            if($type== 'inquery'){
               $projects = new Enquire;; 
            }
            $ptype = ($type == 'projects')? 'project' : 'property';
            if(!empty($request->input('status'))){
                if($projects->whereIn('id',$request->input('pids'))->update(['status'=>$request->input('status')])){
                    echo 1;
                }else{
                    echo 0;
                }
            }else if(!empty($request->input('agent_id'))){
                if($projects->whereIn('id',$request->input('pids'))->update(['agent_id'=>$request->input('agent_id')])){
                    echo 1;
                }else{
                    echo 0;
                }
            }else{
                echo 0;
            }
         }else{
             echo 0;
         }
         
    }

    
	public function delete($id){

        $u_type = Auth::User()->usertype;
        if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

       \Session::flash('flash_message', 'Access denied!');

       return redirect('admin/dashboard');
       
   }
        $decrypted_id = Crypt::decryptString($id);  

        $project = Projects::findOrFail($decrypted_id);

        \File::delete(public_path() .'/upload/projects/'.$project->Url);

        $project->delete();
        

        \Session::flash('flash_message', 'Property Deleted');
        return redirect()->back();
    }
    public function delete_contact_us($id){	
       if(!Auth::user())
         {
            \Session::flash('flash_message', 'Login required');

            return redirect('login');
         }

        $decrypted_id = Crypt::decryptString($id);  
            
        $contact_us = ContactUs::findOrFail($decrypted_id);
        
        $contact_us->delete();

        \Session::flash('flash_message', 'Property Deleted');

        return redirect()->back();

    }
	public function status($id){ 	
    	$decrypted_id = Crypt::decryptString($id);

        $property = Properties::findOrFail($decrypted_id);
       
       	if(Auth::User()->id!=$property->user_id and Auth::User()->usertype!="Admin")
       	{

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
       
		if($property->status==1)
		{
			$property->status='0';		 
	   		$property->save();
	   		
	   		\Session::flash('flash_message', 'Unpublished');
		}
		else
		{
			$property->status='1';		 
	   		$property->save();
	   		
	   		\Session::flash('flash_message', 'Published');
		}
		 
        return redirect()->back();

    }
	public function featuredproject($id){
    	if(Auth::User()->usertype!="Admin"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
        
        $decrypted_id = Crypt::decryptString($id);

        $property = Properties::findOrFail($decrypted_id);
       
		if($property->featured_property==1)
		{
			$property->featured_property='0';		 
	   		$property->save();
	   		
	   		\Session::flash('flash_message', 'Property unset from featured');
		}
		else
		{
			$property->featured_property='1';		 
	   		$property->save();
	   		
	   		\Session::flash('flash_message', 'Property set as featured');
		}
		 
        return redirect()->back();

    }
    public function add_project(Request $request){
       if($_POST){
           
           $image_name='';
            if($request->file('Url')){
                ini_set('memory_limit', '-1');
                $t_user_image = $request->file('Url');
                $tmpFilePath = public_path() .'/upload/projects/';
                $hardPath =  str_slug($request->input('ProjectName'), '-').'-'.md5(time()).'.jpg';
                $img = Image::make($t_user_image);
                $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                //$img->fit(1170)->save($tmpFilePath.$hardPath);
                $image_name = url('/').'/public/upload/projects/'.$hardPath;
            }
            
            $data = array(
                'user_id'  => '4',
                'ProjectNumber'     =>  $request->input('ProjectNumber'),
                'ProjectName'     =>  $request->input('ProjectName'),
                'Description' => $request->input('Description'),
                'StartDate' => $request->input('StartDate'),
                'EndDate' => $request->input('EndDate'),
                'BuildingName' => $request->input('BuildingName'),
                'StreetName' => $request->input('StreetName'),
                'LocationName' => $request->input('LocationName'),
                'CityName' => $request->input('CityName'),
                'PinCode' => $request->input('PinCode'),
                'country' => $request->input('country'),
                'Url' => $image_name,
            );
           //print_r($data); die;
            $insert_id = Projects::insertGetId($data);
            if($insert_id){
                $data1 = array( 
                    'project_id'  => $insert_id,
                    'ReraNumber' => $request->input('ReraNumber'),
                    'MinArea'  =>  $request->input('MinArea'),
                    'MaxArea'  =>  $request->input('MaxArea'),
                    'MinPrice'  =>  $request->input('MinPrice'),
                    'MaxPrice'  =>  $request->input('MaxPrice'),
                );
                Project_specs::insert($data1);
                $insert_id = Crypt::encryptString($insert_id);
                return redirect('admin/project_step_1/'.$insert_id);
            }else{
                echo "Failed! To insert data";
            }
            
        }
        $countries = Country::where('status',1)->get();
        $states = State::all();
        $cities = City::all();
        $communities = Community::all();
        $sub_communities = SubCommunity::all();
        return view('pages.project.create',compact('countries', 'states', 'cities','communities','sub_communities'));
        
    }
    public function project_step_1(Request $request,$id){
        //print_r($_POST); die;
        $decrypted_id = Crypt::decryptString($id);
        $project = Projects::findOrFail($decrypted_id);
         if($_POST){
             
             $amenities =  '';
               if(isset($_POST['amenity']))
                {
                    $amenity = array();
                    foreach($_POST['amenity'] as $val)
                    {
                    $amenity[] = (int) $val;
                    }
                    $amenities = implode(',', $amenity);
                }
                $data = array(
                            'floors' =>  $request->input('floors'),
                            'rooms'     =>  $request->input('rooms'),
                            'total_building'     =>  $request->input('total_building'),
                            'Vaastu' => $request->input('Vaastu'),
                            'Lift' => $request->input('Lift'),
                            'Club' => $request->input('Club'),
                            'SwimmingPool' => $request->input('SwimmingPool'),
                            'Parking' => $request->input('Parking'),
                            'amenities' => $amenities,
                            
                            );
                            
                $insert_id = Projects::where('id',$decrypted_id)->update($data);
                if($insert_id){
                    $insert_id = Crypt::encryptString($decrypted_id);
                    return redirect('admin/project_step_2/'.$insert_id);
                }else{
                    echo "failed" ; die;
                    \Session::flash('flash_message', 'Something went wrong');
                    return redirect('admin/project_step_1/'.$id);
                }
                
            }
        $amenities = Commercialamenities::get();
        return view('pages.project.project_step_1',compact('project','amenities'));
        //return view('pages.property.property_step_1',compact($property));
        //echo "<h1>".$decrypted_id."</h1>";
    }
    public function edit_project(Request $request,$id){
        $decrypted_id = Crypt::decryptString($id);
        $project = Projects::find($decrypted_id);
        if(!empty($_COOKIE['country'])){
            $country_for =  $_COOKIE['country']; 
        }else{
            $country_for = 250;  
        }
        if($_POST){
            $image_name='';
            if($request->file('Url')){
                ini_set('memory_limit', '-1');
                $t_user_image = $request->file('Url');
                $tmpFilePath = public_path().'/upload/projects/';
    
                $hardPath =  str_slug($request->input('ProjectName'), '-').'-'.md5(time()).'.jpg';
    			
                $img = Image::make($t_user_image);
    
                $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                //$img->fit(1170)->save($tmpFilePath.$hardPath);
                 
                $image_name = url('/').'/public/upload/projects/'.$hardPath;
                 
            }else{
                $image_name = $project->Url;
            }
            
            $property_ids =  (!empty($request->input('property_ids')))? implode(",",$request->input('property_ids')) : '';
            $data = array(
                        'ProjectNumber'     =>  $request->input('ProjectNumber'),
                        'ProjectName'     =>  $request->input('ProjectName'),
                        'Description' => $request->input('Description'),
                        'StartDate' => $request->input('StartDate'),
                        'EndDate' => $request->input('EndDate'),
                        'BuildingName' => $request->input('BuildingName'),
                        'StreetName' => $request->input('StreetName'),
                        'LocationName' => $request->input('LocationName'),
                        'CityName' => $request->input('CityName'),
                        'PinCode' => $request->input('PinCode'),
                        'country' => (!empty($request->input('country_id')))? $request->input('country_id') : '',
                        'state_id'       => (!empty($request->input('state_id')))? $request->input('state_id') : '',
                        'city_id'       =>  (!empty($request->input('city_id')))? $request->input('city_id') : '',
                        'community_id'       =>  (!empty($request->input('community_id')))? $request->input('community_id') : '',
                        'sub_community_id'       =>  (!empty($request->input('sub_community_id')))? $request->input('sub_community_id') : '',
                        'property_ids'=>$property_ids,
                        'Url' => $image_name,
                        
                        );
            
           
           //print_r($data); die;
            $insert_id = Projects::where('id',$decrypted_id)->update($data);
            if($insert_id){
                $data1 = array( 
                    'ReraNumber' => $request->input('ReraNumber'),
                    'MinArea'  =>  $request->input('MinArea'),
                    'MaxArea'  =>  $request->input('MaxArea'),
                    'MinPrice'  =>  $request->input('MinPrice'),
                    'MaxPrice'  =>  $request->input('MaxPrice'),
                );
                Project_specs::where('project_id',$decrypted_id)->update($data1);
                $insert_id = Crypt::encryptString($decrypted_id);
                return redirect('admin/project_step_1/'.$insert_id);
            }
            
        }
        $project_specs = Project_specs::where('project_id',$decrypted_id)->first();
        $countries = Country::where('status',1)->get();
        $states = State::all();
        $cities = City::all();
        $communities = Community::all();
        $sub_communities = SubCommunity::all();
        $property = Properties::where('country', $country_for)->select('id', 'property_name')->get();
        return view('pages.project.edit_project',compact('countries','project','project_specs','states','cities','communities', 'sub_communities', 'property'));
    }
    public function project_step_2(Request $request,$id){
        $decrypted_id = Crypt::decryptString($id);
        $project = Projects::findOrFail($decrypted_id);
        if($_POST){
             
            /* $image_name='';
            if($request->file('featured_image')){
               $t_user_image = $request->file('featured_image');
                $tmpFilePath = 'public/upload/properties/';
    
                $hardPath =  str_slug($property->property_name, '-').'-'.md5(time()).'.jpg';
    			
                $img = Image::make($t_user_image);
    
                $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                //$img->fit(1170)->save($tmpFilePath.$hardPath);
                 
                $image_name = url('/').$tmpFilePath.$hardPath;
                 
            }else{
                $image_name = $property->featured_image;
            }*/
                $data1 = array(
                            'YouTubeUrl'    => $request->input('YouTubeUrl'),
                            );
                Project_specs::where('project_id',$decrypted_id)->update($data1);
                $data = array(
                            'developer_id' => $request->input('developer_id'),
                            'status'    =>1,
                            );
                
                $insert_id = Projects::where('id',$decrypted_id)->update($data);
                if($insert_id){
                    \Session::flash('flash_message', 'Successfully Listed');
                    return redirect('admin/projects/add-projects');
                }else{
                    \Session::flash('flash_message', 'Failed !! Try again');
                    return redirect('admin/projects/add-projects');
                }
                
            }
        $project_galleries  = Project_gallery::where('project_id',$decrypted_id)->get();
        $project_specs = Project_specs::where('project_id',$decrypted_id)->first();
        $developers = Developers::get();
        return view('pages.project.project_step_2',compact('project','project_galleries','project_specs','developers'));
    }
    public function upload_project_gallery(Request $request){
        $project_id = $request->input('project_id');
        $decrypted_id = Crypt::decryptString($project_id);
           $image_name='';
            if($request->file('project_gallery')){
                ini_set('memory_limit', '-1');
               $t_user_image = $request->file('project_gallery');
                $tmpFilePath = public_path().'/upload/projects/gallery/';
    
                $hardPath =  'gallery'.'-'.md5(time()).'.jpg';
    			
                $img = Image::make($t_user_image);
    
                $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                //$img->fit(1170)->save($tmpFilePath.$hardPath);
                 
                //$image_name = url('/').'/'.$tmpFilePath.$hardPath;
                $image_name = $hardPath;
                 
            }else{
                
            }
            $data = array(
                'project_id'   =>  $decrypted_id,
                'Url'    =>  $image_name,
            );
            $property_gal = Project_gallery::insert($data);
            return redirect('admin/project_step_2/'.$project_id);
            
            
    }
    public function delete_project_gallery($id){
        $decrypted_id = Crypt::decryptString($id); 

        $property_gallery_obj = Project_gallery::findOrFail($decrypted_id);
        
         \File::delete('upload/projects/gallery/'.$property_gallery_obj->Url);
         
        $property_gallery_obj->delete(); 

        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }
    ///////////////////////////////////////////////////////////
    public function add(Request $request){
        $country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'India'; 
	    $country_id = '250';
		if($country=='India' || $country==103){
		    $country_id = '103';
		}else if($country=='Dubai' || $country==250){
		    $country_id = '250';
		}
		if(!empty($request->input('project_slug'))){
		    $Project_slug =str_slug($request->input('project_slug'), '-');
		}else{
		    $Project_slug = str_slug($request->input('property_name'), '-');
		}

        if($_POST){
            
            if($request->file('featured_image')){
                $val =  \Input::except(array('_token'));
                $rules = array('featured_image' => 'mimes:jpeg,jpg,png|required|max:1000');
                $validator = \Validator::make($val, $rules);
                if($validator->fails()){
                    return redirect()->back()->withInput($request->input())->withErrors($validator->messages());
                }else{
                    ini_set('memory_limit', '-1');
                    $t_user_image = $request->file('featured_image');
                    $tmpFilePath = public_path() .'/upload/projects/';
                    $path = $request->input('property_name').'-'.rand(1,990);
                    $hardPath =  $path.'.jpg';
                    $hardPath1 = $path.'_l.jpg';
                    $img = Image::make($t_user_image);
                    $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                    $img->fit(820, 500)->save($tmpFilePath.$hardPath1);
                    $image_name = $hardPath;
                }
            }
			$data =  \Input::except(array('_token'));
			
			$find_slug = Projects::where('project_slug',$Project_slug)->select('project_slug')->first();
			if(!empty($find_slug)){
				$Project_slug = $Project_slug .'-duplicate_'.mt_rand(1000, 9999);
			}
			
			$rule=array(
			'project_slug' 	=> 'required',
			'property_name' => 'required',
			'description' => 'required',
			);
			$validator = \Validator::make($data,$rule);
			if ($validator->fails()){
				 return redirect()->back()->withInput($request->input())->withErrors($validator->messages());
			}
			
			
            $price = (!empty($request->input('price')))? str_replace(',','', $request->input('price')) : NULL;
            $area = (!empty($request->input('area')))? str_replace(',','', $request->input('area')) : NULL;
			$data = array( 
                'ProjectName'       => $request->input('property_name'),
                'Description'       => $request->input('description'),
                'featured_project'  => (!empty($request->input('featured_property')))? $request->input('featured_property') : 0,
                'dld_permit'        => $request->input('dld_permit'),
                'views'             => $request->input('views'),
                'price'             => $price,
                'currency_id'       => $request->input('currency_id'),
                'community_id'      => $request->input('community_id'),
                'sub_community_id'  => $request->input('sub_community_id'),
                'CityName'          => $request->input('city'),
                'BuildingName'      => $request->input('building'),
                'unit'              => $request->input('unit'),
                'area'              => $area,
                'area_size'         => $request->input('area_size'),
                'agent_id'          => $request->input('agent_id'),
                'user_id'           => Auth::User()->id,
                'project_slug'      => $Project_slug,
                'created_at'        => Carbon::now(),
                'updated_at'        => Carbon::now()
            );
            $data['bedroom'] = (!empty($request->input('bedrooms')))? implode(',', $request->input('bedrooms')) : '';
            if(!empty($request->input('state_id'))){
                $data['state_id'] =  $request->input('state_id');
            }
            if(!empty($request->input('city_id'))){
                $data['city_id'] =  $request->input('city_id');
            }
            $cid = (!empty($request->input('country_id')))? $request->input('country_id') : $country_id;
            $data['country'] =  $cid;
            
            
            $exclusive_status = (!empty($request->input('exclusive_status')))? $request->input('exclusive_status') : '';
            if($exclusive_status != ''){
                $data['exclusive_status'] = $request->input('exclusive_status');
            }
            if($exclusive_status == '' || $exclusive_status == 'Exclusive' || $exclusive_status == 'Non-Exclusive'){
                if(!empty($request->input('status'))){
                    //$data['status'] = $request->input('status');
                    $data['status'] = 2;
                }else{
                    $data['status'] = 0;
                }
            }else{
                $data['status'] = 0;
            }
            
            if(!empty($request->input('price_end'))){
                $data['price_end'] = $request->input('price_end');
            }
            if(!empty($request->input('area_end'))){
                $data['area_end'] = $request->input('area_end');
            }
            
            if(!empty($image_name)){
                $data['featured_image']   = $image_name;
            }
            if(!empty($request->input('developer_id'))){
                $data['developer_id'] = $request->input('developer_id');
            }
            if(!empty($request->input('askprice'))){
                $data['askprice'] = $request->input('askprice');
            }
            if(!empty($request->input('qc'))){
                $data['qc'] = $request->input('qc');
            }
            if(!empty($request->input('video_url'))){
                $data['video_url'] = $request->input('video_url');
            }
            $data['whatsapp_url'] = $request->input('whatsapp_url');
            if(!empty($request->input('listing_type'))){
                $data['listing_type'] = $request->input('listing_type');
            }
            if(!empty($request->input('occupancy'))){
                $data['occupancy'] = $request->input('occupancy');
            }
            if(!empty($request->input('vacating_date'))){
                $data['vacating_date'] = $request->input('vacating_date');
            }
            if(!empty($request->input('completion_date'))){
                $data['completion_date'] = $request->input('completion_date');
            }
            /////////////////////////////////////
            if(!empty($request->input('title_deep'))){
            $data['title_deep'] = $request->input('title_deep');
            }
            if(!empty($request->input('Spa_number'))){
                $data['Spa_number'] = $request->input('Spa_number');
            }
            if(!empty($request->input('from_duration'))){
                $data['from_duration'] = $request->input('from_duration');
            }
            if(!empty($request->input('to_duration'))){
                $data['to_duration'] = $request->input('to_duration');
            }
            if(!empty($request->input('availability_type'))){
                $data['availability_type'] = $request->input('availability_type');
            }
            ///////////////////// SEO Option add //////////////////
            if(!empty($request->input('keyword'))){
                $data['keyword'] = $request->input('keyword');
            }
            if(!empty($request->input('seo_title'))){
                $data['seo_title'] = $request->input('seo_title');
            }
            if(!empty($request->input('meta_description'))){
                $data['meta_description'] = $request->input('meta_description');
            }
			if(!empty($request->input('template'))){
                $data['template'] = $request->input('template');
            }
            /////////////////// End Seo Option Add ///////////////
            $insert_id = Projects::insertGetId($data);
            
            if($insert_id){
                $insert_id = Crypt::encryptString($insert_id);
                return redirect('admin/projects/edit/'.$insert_id);
            }
        }
        $types = Types::orderBy('types')->get();
        $cities = City::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $communities = Community::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $sub_communities = SubCommunity::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $lifestyles = Lifestyle::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $agents = User::where(['status'=>'1', 'usertype'=>'Agents'])->get();
        $properties = Properties::where(['status'=>'1', 'country'=>$country_id])->get();
        return view('admin.pages.add_projects',compact('types','cities','sub_communities','communities','lifestyles','agents','properties'));
    }
    public function edit(Request $request,$id){
        $country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'Dubai'; 
	    $country_id = '103';
		if($country=='India' || $country==103){
		    $country_id = '103';
		}else if($country=='Dubai' || $country==250){
		    $country_id = '250';
		}
        $decrypted_id = Crypt::decryptString($id);
        $property = Projects::findOrFail($decrypted_id);
        ////////////////////
        if(!empty($property->gallery_media_ids)){
            $i_mids= array();
            $g_ids = (!empty($property->gallery_media_ids))? $property->gallery_media_ids : '';
            if (strpos($g_ids, ',') !== false) {
                $i_mids = explode(",",$g_ids);
            }else{
               $i_mids[] = $g_ids; 
            }
            if(!empty($i_mids)){
                $medias = Media::whereIn('id', $i_mids)->get();
        		foreach($medias as $media){
        			$img_name= (!empty($media->path))? $media->path : '';
        			if($img_name !=''){
        				$file = public_path('/upload/media/'.$img_name);
        				if(file_exists($file)){
    						$thumb = 310;
    						$medium = 650;
        					
        					$th_path = public_path('/upload/media/thumbnail/'.$img_name);
        					$md_path = public_path('/upload/media/medium/'.$img_name);
        					
        					$img = Image::make($file);
        					$img->backup();
        					if(!file_exists($th_path)){
            					$img->resize(null, $thumb, function ($constraint) {
            					  $constraint->aspectRatio();
            					});
            					$img->save($th_path);
        					}
        					$img->reset();
        					if(!file_exists($md_path)){
            					$img->resize(null, $medium, function ($constraint) {
            					  $constraint->aspectRatio();
            					});
            					$img->save($md_path);
        					}
        				}
        			}
        		}
            }
            
        }
        ///////////////
       if(!empty($request->input('project_slug'))){
		    $Project_slug =str_slug($request->input('project_slug'), '-');
		}else{
		    $Project_slug = str_slug($request->input('property_name'), '-');
		}
        if(isset($_POST['assignment_submit'])){
			$data = array();
			$listing_agent_id = (!empty($request->input('listing_agent_id')))? implode(',', $request->input('listing_agent_id')) :NULL;
			$data['listing_agent_id'] = $listing_agent_id;
			$data['identifying_channel'] = (!empty($request->input('identifying_channel')))? $request->input('identifying_channel'):'';
			$data['marketing_channel'] = (!empty($request->input('marketing_channel')))? $request->input('marketing_channel'):'';
			$data['contact_channel'] = (!empty($request->input('contact_channel')))? $request->input('contact_channel'):'';
			Projects::where('id',$decrypted_id)->update($data);
		}else if(isset($_POST['add_contact'])){
			$data = array();
			$data['owner_id'] = (!empty($request->input('owner_id')))? implode(',', $request->input('owner_id')) :NULL;
			$data['owner_developer_id'] = (!empty($request->input('owner_developer_id')))? $request->input('owner_developer_id') :NULL;
			$data['owner_agreement'] = (!empty($request->input('owner_agreement')))? $request->input('owner_agreement'):'';
			$data['owner_commision'] = (!empty($request->input('owner_commision')))? $request->input('owner_commision'):'';
			$data['owner_creation_date'] = (!empty($request->input('owner_creation_date')))? $request->input('owner_creation_date'):NULL;
			$data['owner_listing_date'] = (!empty($request->input('owner_listing_date')))? $request->input('owner_listing_date'):NULL;
			Projects::where('id',$decrypted_id)->update($data);
		}else if($_POST){
			$data = array();
			$data1 =  \Input::except(array('_token'));
			$rule=array(
			'property_name' => 'required',
			'description' => 'required',
			);
			$pslug = (!empty($property->project_slug))? $property->project_slug : '';
			if($pslug != $Project_slug){
				$rule['project_slug'] = 'required:|unique:project_listing';
			}else{
				$rule['project_slug'] = 'required';
			}
			$validator = \Validator::make($data1,$rule);
			if ($validator->fails()){
				 return redirect()->back()->withInput($request->input())->withErrors($validator->messages());
			}
            
            $data['developer_id'] = (!empty($request->input('developer_id'))) ? $request->input('developer_id') : '';
            $data['askprice'] = (!empty($request->input('askprice')))? $request->input('askprice') : '';
            $data['qc'] = (!empty($request->input('qc')))? $request->input('qc'): '' ;
            $data['ProjectName'] =  (!empty($request->input('property_name')))?$request->input('property_name') :'';
            $data['Description'] =  (!empty($request->input('description')))? $request->input('description') : '';
            $data['featured_project'] =  (!empty($request->input('featured_property')))? $request->input('featured_property') : 0;
            $data['verified'] =  (!empty($request->input('verified')))? $request->input('verified') : 0;
            $data['dld_permit'] = (!empty($request->input('dld_permit')))? $request->input('dld_permit') : '';
            $data['views'] =  (!empty($request->input('views')))? $request->input('views') : '';
            $data['price'] =  (!empty($request->input('price')))? str_replace(',','', $request->input('price')) : '';
            $data['price_end'] = (!empty($request->input('price_end')))? $request->input('price_end') : '';
            $data['currency_id'] = (!empty($request->input('currency_id')))? $request->input('currency_id') : NULL;
            $data['state_id'] = (!empty($request->input('state_id')))? $request->input('state_id') : NULL;
            $data['city_id'] =  (!empty($request->input('city_id')))? $request->input('city_id') : NULL;
            $data['community_id'] = (!empty($request->input('community_id')))? $request->input('community_id') :NULL;
            $data['sub_community_id'] =  (!empty($request->input('sub_community_id')))? $request->input('sub_community_id') : NULL;
            $data['CityName'] = (!empty($request->input('city')))? $request->input('city'):'';
            $cid = (!empty($request->input('country_id')))? $request->input('country_id') : $country_id;
            $data['country'] =  $cid;
            $data['BuildingName'] =  (!empty($request->input('building')))? $request->input('building') : '';
            $data['unit'] = (!empty($request->input('unit')))? $request->input('unit'):'';
            $data['bedroom'] = (!empty($request->input('bedrooms')))? implode(',', $request->input('bedrooms')) : '';
            $data['area'] = (!empty($request->input('area')))? str_replace(',','', $request->input('area')):'';
            $data['area_end'] = (!empty($request->input('area_end')))? $request->input('area_end'):'';
            $data['area_size'] = (!empty($request->input('area_size')))? $request->input('area_size'):'';
			$agent_id = (!empty($request->input('agent_id')))? implode(',', $request->input('agent_id')) :NULL;
            $data['agent_id'] = $agent_id;
            $data['user_id'] = Auth::User()->id;
			//
			$data['project_slug'] = (!empty($Project_slug))? $Project_slug:'';
			//
            $exclusive_status = (!empty($request->input('exclusive_status')))? $request->input('exclusive_status') : '';
            $data['exclusive_status'] =($exclusive_status != '')? $request->input('exclusive_status') :'';
            $fmedia = \App\Models\Media::where(['module_id'=>$decrypted_id, 'module_type'=>'project', 'featured'=> 1])->first();
			if(!empty($fmedia->featured)){
				if($fmedia->featured == 1){
					if($exclusive_status == '' || $exclusive_status == 'Exclusive' || $exclusive_status == 'Non-Exclusive'){
						if(!empty($request->input('status'))){
							$data['status'] = $request->input('status');
						}else{
							$data['status'] = 0;
						}
					}else{
						$data['status'] = 0;
					}
				}else{
					$data['status'] = 2;
				}
			}else{
				$data['status'] = 2;
			}
            /////////////////////////////////////////////////////
            
            if(!empty($request->input('property_ids'))){
                $property_ids =  (!empty($request->input('property_ids')))? implode(",",$request->input('property_ids')) : '';
                $data['property_ids']=$property_ids;
            }
            $data['updated_at'] =  Carbon::now();
            $data['video_url'] =(!empty($request->input('video_url')))? $request->input('video_url'):'';
			$data['whatsapp_url'] =(!empty($request->input('whatsapp_url')))? $request->input('whatsapp_url'):NULL;
            $data['listing_type'] =(!empty($request->input('listing_type')))? $request->input('listing_type'):'';
            $data['occupancy'] =(!empty($request->input('occupancy')))? $request->input('occupancy'):'';
            $data['vacating_date'] =(!empty($request->input('vacating_date')))? $request->input('vacating_date'):'';
            $data['completion_date'] = (!empty($request->input('completion_date')))? $request->input('completion_date'):'';
            
            ///////////////////// SEO Option add //////////////////
            $data['keyword'] =(!empty($request->input('keyword')))? $request->input('keyword'):'';
            $data['seo_title'] =(!empty($request->input('seo_title')))? $request->input('seo_title'):'';
            $data['meta_description'] =(!empty($request->input('meta_description')))? $request->input('meta_description'):'';
			$data['canonical_tags'] = (!empty($request->input('canonical_tags')))? $request->input('canonical_tags') : '';
            /////////////////// End Seo Option Add ///////////////
            $data['title_deep'] =(!empty($request->input('title_deep')))? $request->input('title_deep'):'';
            $data['Spa_number'] =(!empty($request->input('Spa_number')))? $request->input('Spa_number'):'';
            $data['from_duration'] =(!empty($request->input('from_duration')))? $request->input('from_duration'):'';
            $data['to_duration'] =(!empty($request->input('to_duration')))? $request->input('to_duration'):'';
            $data['availability_type'] =(!empty($request->input('availability_type')))? $request->input('availability_type'):'';
			if(!empty($request->input('template'))){
                $data['template'] = $request->input('template');
            }
            ///////////////////////////////////////
            //$property::save($data);
            Projects::where('id',$decrypted_id)->update($data);
        }
        $property = Projects::findOrFail($decrypted_id);
        
        $types = Types::orderBy('types')->get();
        $cities = City::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $communities = Community::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $sub_communities = SubCommunity::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $lifestyles = Lifestyle::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $agents = User::where(['status'=>'1', 'usertype'=>'Agents'])->get();
        $amenities = Commercialamenities::get();
        $fac = Facilities::where(['property_id'=>$decrypted_id,'type'=>'project'])->first();
        $pricing = Propertiesprices::where(['property_id'=>$decrypted_id,'type'=>'project'])->first();
        $location = Property_locations::where(['property_id'=>$decrypted_id,'type'=>'project'])->first();
        $previous = Projects::select('id')->where('id', '<', $decrypted_id)->orderBy('id','desc')->first();
        $next = Projects::select('id')->where('id', '>', $decrypted_id)->orderBy('id','desc')->first();
        $properties = Properties::where(['status'=>'1', 'country'=>$country_id])->get();
        
        $units_ids = Units::where('module_id',$decrypted_id)->whereNotNull('listing_ids')->first();
        $units = Units::where('module_id',$decrypted_id)->whereNull('listing_ids')->get();
        
        return view('admin.pages.addupdate_projects',compact('property','properties', 'amenities','types','cities','sub_communities','communities','lifestyles','agents', 'fac','pricing','location','previous','next','units_ids','units'));
    }
    public function create_comment(Request $request){
        $pro_id = $request->input('pro_id');
        $decrypted_id = Crypt::decryptString($pro_id);
        $comment = $request->input('comment');
        $dc = Comments::where('comment', "'".$comment."'")->where('send_by', Auth::User()->id)->first();
        
        $msg = array();
        if(!empty($comment)){
            if(!empty($dc->comment)){
                if($dc->comment == $comment){
                    $msg['msg'] = 'You had already commented..';    
                }
            }else{
                $data = array(
                'p_id'=> $decrypted_id,
                'type' =>$request->input('pro_type'),
                'send_by' => Auth::User()->id,
                'send_date' => Carbon::now(),
                'comment' => $comment,
                'status' =>1);
                
                $insert_id = Comments::insertGetId($data);
                $com = Comments::where('id', $insert_id)->first();
                $cu = User::where('id', $com->send_by)->first();
                
                $u_img =(!empty($cu->image_icon))? 'public/upload/members/'.$cu->image_icon.'-s.jpg' : 'public/upload/no-image.png';
                
                $html ='<div class="panel panel-default"><div class="panel-heading" role="tab" id="heading_'.$com->id.'">
                        <h5 class="panel-title"><img class="img-responsive img-circle pull-left u_pic" src="'.URL::to('/').'/'.$u_img.'" />
                        <a href="#" class="disc_user">'.$cu->full_name.'</a><span> .'.  date("M d", strtotime($com->send_date)).'</span>
                        <a role="button" data-toggle="collapse" class="accordion-plus-toggle pull-right mb-20 collapsed pannel_arrow" data-parent="#accordion'.$com->id.'" href="#collapse_'.$com->id.'" aria-expanded="false" aria-controls="collapse_'.$com->id.'"><i class="fa fa-angle-down" aria-hidden="true"></i></a>
                        <p class="u_ac">'.$cu->full_name.' has Commented.</p></h5></div>
                        <div id="collapse_'.$com->id.'" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading_'.$com->id.'">
                        <div class="panel-body">'.$com->comment.'</div></div></div>';
                        
                $msg['html'] = $html;
                $msg['msg'] = 'Comment Inserted Successfully..';
            }
        }else{
            $msg['msg'] = 'please Enter your Comment..';
        }
        return response()->json($msg);
    }
    public function upload_document(Request $request){
        $data =  \Input::except(array('_token')) ;
         $rule  =  array(
                    'title'       => 'required',
                    'file'        => 'required|mimes:png,jpg,jpeg,csv,txt,xlx,xls,doc,docx,pdf|max:5048'
                );
            $validator = \Validator::make($data,$rule);
            if ($validator->fails()){
                    return redirect()->back()->withErrors($validator->messages());
            }

        $file = new Media;
        ini_set('memory_limit', '-1');
        if($request->file()) {
            $name = time().'_'.$request->file->getClientOriginalName();
            $filePath = $request->file('file')->storeAs('documents', $name, 'public');

            $file->module_id = $request->input('module_id');
            $file->module_type = $request->input('module_type');
            
            if($request->input('document_type')){
                $file->module_sub_type = $request->input('document_type');
            }
            $file->title = $request->input('title');
            $file->status = 1;
            $file->path = $filePath;
            $file->save();

            return back()
            ->with('success','File has uploaded to the database.')
            ->with('file', $name)->with('tab', 'assignment');
        }
    }
    public function download_broucher(Request $request){
         ini_set('memory_limit', '-1');
         $type = $request->input('type');
         if(!empty($request->input('id'))){
            $item = ($type== 'project')? new Projects : new Properties;
			$ids = $request->input('id');
			$urls = array();
			foreach($ids as $id){
				$data = $item->where('id',$id)->first();
				if($type== 'project'){
					$item_name = str_replace(' ', '_',strtolower($data->ProjectName));
				}
				if($type== 'property'){
					$item_name = $data->property_name;
				}
				$pdf = PDF::loadView('htmltopdfview',compact('data')); 
				$path = public_path() .'/upload/'.'download_brouchers/'.$item_name.'.pdf';
				$pdf->save($path);
				$urls[] = url('/public/upload/'.'download_brouchers/'.$item_name.'.pdf');
			}
			echo json_encode($urls);
         }
         
    }

    public function project_search(Request $request){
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
				$html .='<div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 col-xxl-4  pl-0 pb-36 mpr-0">';
				$html .= property_item($property);
				$html .='</div>';
			}
			echo $html;
		}else{
			if(isset($_POST['submit'])){
				$properties = $query->where('properties.price', '!=', '')->limit(12)->get();
			}else{
				$properties = $query->where('properties.price', '!=', '')->inRandomOrder()->orderBy('properties.property_name', 'asc')->limit(12)->get();
			}
			return view('pages.search_home',compact('properties'));
		}
	}

    public function project_properties_cloning(Request $request){
	    $inputs = $request->all();
	    $ids = (!empty($inputs['pids']))? $inputs['pids'] : '';
	    $clone_number = (!empty($inputs['clone_number']))? $inputs['clone_number'] : '';
	    if($ids !='' && $clone_number !=''){
    	    for($i=1; $i<=$clone_number; $i++){
    	        $uniqe_number = 'property-'.substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, 9);
    	        $pl = 1;
    	        foreach($ids as $p_id){
        	    // Detail Tab copy
        	    $prf = Projects::find($p_id);
        	    $data = array();
        	    
                //$path = public_path() .'/upload/projects';
                //$path2 = public_path() .'/upload/properties';
                //$newimg_name = $uniqe_number.'-'.$prf->featured_image;
                //$new_img = $path2.'/'.$newimg_name;
                //copy($path.'/'.$prf->featured_image,$new_img);
                //$data['featured_image'] = $newimg_name;
                $data['developer_id']   = (!empty($prf->developer_id))? $prf->developer_id : '';
                if(!empty($prf->sub_community_id)){
                    $gpd = get_project_data($prf->sub_community_id); 
                    $name = $gpd->name;
                }elseif(!empty($prf->BuildingName)){
                    $name = $prf->BuildingName;
                }elseif(!empty($prf->ProjectName)){
                    $name = $prf->ProjectName;
                }else{
                    $name = 'Untitled Property Name';
                }
                $data['property_name']  = $name;
                if(!empty($prf->description)){
                    //$data['description'] = $prf->description;
                }
                if(!empty($prf->dld_permit)){
                    $data['dld_permit'] = $prf->dld_permit;
                }
                if(!empty($prf->views)){
                    $data['views'] = $prf->views;
                }
                if(!empty($prf->price)){
                    //$data['price']  = $prf->price;
                }
                if(!empty($prf->currency_id)){
                    //$data['currency_id'] = $prf->currency_id;
                }
                if(!empty($prf->state_id)){
                    $data['state_id']      = $prf->state_id;
                }
                if(!empty($prf->city_id)){
                    $data['city_id']      = $prf->city_id;
                }
                if(!empty($prf->community_id)){
                    $data['community_id']      = $prf->community_id;
                }
                if(!empty($prf->sub_community_id)){
                    $data['sub_community_id']  = $prf->sub_community_id;
                }
                if(!empty($prf->city)){
                    $data['city']   = $prf->city;
                }
                if(!empty($prf->country)){
                    $data['country']    = $prf->country;
                }
                $exclusive_status = (!empty($prf->exclusive_status))? $prf->exclusive_status : '';
                if($exclusive_status != ''){
                    $data['exclusive_status'] =$prf->exclusive_status;
                }
                $data['status'] = 2;
                if(!empty($prf->BuildingName)){
                    $data['building']          = $prf->BuildingName;
                }
                if(!empty($prf->unit)){
                   // $data['unit']   = $prf->unit;
                }
                if(!empty($prf->bedroom)){
                   // $data['bedroom']           = $prf->bedroom;
                }
                if(!empty($prf->area)){
                    //$data['area']              = $prf->area;
                }
                if(!empty($prf->area_size)){
                    $data['area_size']         = $prf->area_size;
                }
                if(!empty($prf->agent_id)){
                    $data['agent_id']          = $prf->agent_id;
                }
                $data['user_id']    = Auth::User()->id;
                $data['updated_at'] = Carbon::now();
                if(!empty($prf->video_url)){
                    $data['video_url'] = $prf->video_url;
                }
				if(!empty($prf->whatsapp_url)){
                    $data['whatsapp_url'] = $prf->whatsapp_url;
                }
                if(!empty($prf->listing_type)){
                    $data['listing_type'] = $prf->listing_type;
                }
                if(!empty($prf->occupancy)){
                    $data['occupancy'] = $prf->occupancy;
                }
                if(!empty($prf->project_slug)){
                    $data['property_slug'] =  $uniqe_number.'-'.$prf->project_slug;
                }else{
                    $data['property_slug'] = $uniqe_number.'-'.str_slug($name, '-');
                }
                if(!empty($prf->identifying_channel)){
                    $data['identifying_channel'] =  $prf->identifying_channel;
                }
                if(!empty($prf->marketing_channel)){
                    $data['marketing_channel'] =  $prf->marketing_channel;
                }
                if(!empty($prf->contact_channel)){
                    $data['contact_channel'] =  $prf->contact_channel;
                }
                if(!empty($prf->owner_id)){
                    $data['owner_id'] =  $prf->owner_id;
                }
                if(!empty($prf->owner_agreement)){
                    $data['owner_agreement'] =  $prf->owner_agreement;
                }
                if(!empty($prf->owner_commision)){
                    $data['owner_commision'] =  $prf->owner_commision;
                }
                if(!empty($prf->owner_creation_date)){
                    $data['owner_creation_date'] =  $prf->owner_creation_date;
                }
                if(!empty($prf->owner_listing_date)){
                    $data['owner_listing_date'] =  $prf->owner_listing_date;
                }
                if(!empty($prf->title_deep)){
                    //$data['title_deep'] = $prf->title_deep;
                }
                if(!empty($prf->Spa_number)){
                    //$data['Spa_number'] = $prf->Spa_number;
                }
                if(!empty($prf->from_duration)){
                    $data['from_duration'] = $prf->from_duration;
                }
                if(!empty($prf->to_duration)){
                    $data['to_duration'] = $prf->to_duration;
                }
                if(!empty($prf->availability_type)){
                    $data['availability_type'] = $prf->availability_type;
                }
                ///////////////////// SEO Option add //////////////////
                if(!empty($prf->keyword)){
                    $data['keyword'] = $prf->keyword;
                }
                if(!empty($prf->seo_title)){
                    $data['seo_title'] = $prf->seo_title;
                }
                if(!empty($prf->meta_description)){
                    $data['meta_description'] = $prf->meta_description;
                }
                $data['created_at'] = Carbon::now();
                $data['updated_at'] = $prf->updated_at;
                //////////////////
                $insert_id = Properties::insertGetId($data);
                if($insert_id){
                    $property_id = $insert_id;
                    
                    //Pricing Tab copy
                    //->where('type', 'Project')
            	    $pri = Propertiesprices::where('property_id', $p_id)->first();
            	    $pricing = $pri->replicate();
            	    $pricing->type='property';
                    $pricing->created_at = Carbon::now();
                    $pricing->property_id = $property_id;
                    $pricing->save();
                    
                    //Location Tab copy
                    //->where('type', 'project')
            	    $loca = Property_locations::where('property_id', $p_id)->first();
            	    $location = $loca->replicate();
            	    $location->property_id = $property_id;
            	    $location->type='property';
            	    $location->apartment = '';
                    $location->villa = '';
                    $location->user_commercial = '';
                    $location->land = '';
                    $location->residential = '';
                    $location->commercial = '';
                    $location->healthcare = '';
                    $location->educational = '';
                    $location->hotel_leisure = '';
                    $location->industrial = '';
                    $location->alternative_investment = '';
                    $location->save();
                    
                    //Facilities Tab Copy
                    //->where('type', 'project')
                    $faci = Facilities::where('property_id', $p_id)->first();
                    $facilities = $faci->replicate();
                    $facilities->property_id = $property_id;
                    $facilities->type='property';
                    $facilities->save();
                    
                    // Media Copy all types
                    $medias = Media::where('module_id', $p_id)->where('module_type', 'project')->get();
                    $med = '';$medi='';$uniqe_number='';$newimg_name='';$path='';$new_img='';$prop_mids = array();
                    foreach($medias as $media){
                        $uniqe_number = 'property-'.substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, 9);
                        $med = Media::find($media->id);
                        $medi = $med->replicate();
                        if($med->module_type != 'floor_plan'){                       
                            if($med->module_type == 'document'){
                                $path = public_path().'/upload';
                                $mpath = str_replace('documents/', '', $med->path);
                                $newimg_name = 'documents/'.$uniqe_number.'-'.$mpath;
                            }else{
                                $path = public_path() .'/upload/media';
                                $newimg_name = $uniqe_number.'-'.$med->path;
                                $medi->module_type = 'property';
                            }
                            $new_img = $path.'/'.$newimg_name;
							if(file_exists($path.'/'.$med->path)){
								copy($path.'/'.$med->path,$new_img);
								$medi->path = $newimg_name;
								$medi->module_id = $property_id;
								$medi->save();
							}
                            ///////////
                            $pp_ids = $prf->gallery_media_ids;
                            $p_ids = array();
                            if (strpos($pp_ids, ',') !== false) {
                                $p_ids = explode(",",$pp_ids);
                            }else{
                               $p_ids[] = $pp_ids; 
                            }
                            if(in_array($med->id, $p_ids)){
                                $prop_mids[] = $medi->id;
                            }
                        }
                    }
                    
                    //$u_medias = Media::where('module_id', $property_id)->get();
                    //$m_c = array();
                    //$mids = '';
                    if(!empty($prop_mids)){
                       /*
                        foreach($u_medias as $um){
                            if($um->module_type == 'project'){
                                $m_c[] = $um->id;
                            }
                        }
                        */
                        $mids = implode(",",$prop_mids);
                        Properties::where('id', $property_id)->update(['gallery_media_ids' => $mids]);
                    }
                    
                    echo '1';
                }else{
                    echo '0';
                }
                $pl++;
    	    }
    	    }
	    }
	}
	
	// Fetch records
   public function getalllocations(Request $request){
      $search = $request->search;
      if($search == ''){
         $employees = Community_data::orderby('name','asc')->select('id','name')->limit(10)->get();
      }else{
		$employees = Community_data::select('id','name')->where('name', 'like', '%' .$search . '%');
		 
		$property = Projects::orderby('ProjectName','asc')
			->select('id','ProjectName as name')
			->where('ProjectName', 'like', '%' .$search . '%')
			->union($employees)
			->limit(10)->orderby('name','asc')->get();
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
	public function save_template(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
	    $emailer_payment_plan= (!empty($inputs['emailer_payment_plan']))? $inputs['emailer_payment_plan'] : '';
		$emailer_desc= (!empty($inputs['emailer_desc']))? $inputs['emailer_desc'] : '';
		$emailer_amenities_left= (!empty($inputs['emailer_amenities_left']))? $inputs['emailer_amenities_left'] : '';
		$emailer_amenities_right= (!empty($inputs['emailer_amenities_right']))? $inputs['emailer_amenities_right'] : '';
		$property_id= (!empty($inputs['pro_id']))? $inputs['pro_id'] : '';
		$type= (!empty($inputs['pro_type']))? $inputs['pro_type'] : '';
		$decrypted_id = Crypt::decryptString($property_id);
        $res = Emailertemplate::where(['property_id'=> $decrypted_id, 'type'=>$type])->first();
		$e_id = '';
		if(!empty($res->id)){
			$et = Emailertemplate::where('id', $res->id)->update([
			'property_id' => $decrypted_id,'type' => $type,
			'emailer_payment_plan' => $emailer_payment_plan,
			'emailer_desc' => $emailer_desc,
			'emailer_amenities_left' => $emailer_amenities_left,
			'emailer_amenities_right' => $emailer_amenities_right
			]);
			$e_id = $res->id;
		}else{
			$et = Emailertemplate::insertGetId([
			'property_id' => $decrypted_id,'type' => $type,
			'emailer_payment_plan' => $emailer_payment_plan,
			'emailer_desc' => $emailer_desc,
			'emailer_amenities_left' => $emailer_amenities_left,
			'emailer_amenities_right' => $emailer_amenities_right
			]);
			$e_id = $et;
		}
		if(!empty($e_id)){
		$res = Emailertemplate::where(['id'=> $e_id])->first();
		echo json_encode($res);
		}
	}
	public function send_email(Request $request){
        $inputs = $request->all();
        $email = (!empty($inputs['to']))? $inputs['to'] :'';
        $subject = (!empty($inputs['subject']))? $inputs['subject'] :'';
        $template = (!empty($inputs['template']))? $inputs['template'] :'';
		$data_email = array('template'=>$template);
		$pp_ids = (!empty($email))? $email : '';
		$p_ids = array();
		if (strpos($pp_ids, ',') !== false) {
			$p_ids = explode(",",$pp_ids);
		}else{
		   $p_ids[] = $pp_ids; 
		}
		$res = 0;
		if(!empty($p_ids)){
			\Mail::send('emails.send_template', $data_email, function($message) use ($p_ids, $subject){
				$message->to($p_ids, getcong('site_name'))
				->from(getcong('site_email'), getcong('site_name'))
				->subject($subject);
			});
			$res = 1;
			/*
			\Mail::send(array(),array(), function ($message) use ($p_ids, $inputs){
			  $message->to($p_ids, getcong('site_name'))
				->from(getcong('site_email'), getcong('site_name'))
				->subject('Your Property')
				->setBody('Dear '.$inputs['name'].',<br/>'.$inputs['comment'], 'text/html'); // for HTML rich messages
			});
			*/
		}
    }
}
