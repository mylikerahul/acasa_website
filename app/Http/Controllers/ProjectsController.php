<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;
use App\Models\Properties;
use App\Models\Projects;
use App\Models\Project_specs;
use App\Models\PropertyGallery;
use App\Models\Project_gallery;
use App\Models\Enquire;
use App\Models\Types;
use App\Models\ContactUs;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Community;
use App\Models\SubCommunity;
use App\Models\Developers;
use App\Models\Commercialamenities;

use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class ProjectsController extends MainAdminController
{
	public function __construct()
    {
		 $this->middleware('auth');	
		
		 parent::__construct();
         
    }
    public function projectlist()
    {  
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
    	
    	if(isset($_GET['keyword']))
        {
        	$developer_by    =   $_GET['developer_by'];
	        $country_for       =   $_GET['country_for'];	 	
		 	$keyword    =   $_GET['keyword'];
		 	$added_by   =   $_GET['added_by'];
        
    	 	
    	 	$propertieslist =  Projects::SearchByKeyword($keyword,$developer_by,$country_for,$added_by)->paginate(50);
 
            $propertieslist->appends($_GET)->links();  
        }
        else
        {

        	$propertieslist = Projects::leftJoin('country as c', 'c.id', '=', 'project_listing.country')
			->select('project_listing.id as pro_id','project_listing.*', 'c.code', 'c.name')
			->where('project_listing.country', $country_for)->orderBy('project_listing.id', 'desc')->paginate(50);
		}
    	
		 if(!has_permission('project_read')){
    	    $propertieslist = [];
    	} 
        return view('admin.pages.projects',compact('propertieslist'));
    } 
    
    public function contact_us_list()
    {  
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

                \Session::flash('flash_message', 'Access denied!');

                return redirect('dashboard');
                
            }
    	
        $contactuslist = ContactUs::orderBy('id','desc')->paginate(10);
    	
        return view('admin.pages.contact_us_list',compact('contactuslist'));
    }
 
	public function delete($id)
    {
    	 
    		
       if(!Auth::user())
         {
            \Session::flash('flash_message', 'Login required');

            return redirect('login');
         }

        $decrypted_id = Crypt::decryptString($id);  
            
        $project = Projects::findOrFail($decrypted_id);
        
        \File::delete(public_path() .'/upload/projects/'.$project->Url);
         
        $project->delete();

        $property_gallery_images = Project_gallery::where('project_id',$decrypted_id)->get();

        foreach ($property_gallery_images as $gallery_images) {

            \File::delete(public_path() .'/upload/pojects/gallery/'.$gallery_images->Url);

            $property_gallery_obj = Project_gallery::findOrFail($gallery_images->id);
            $property_gallery_obj->delete();
        }
        
        \Session::flash('flash_message', 'Property Deleted');

        return redirect()->back();

    }
    
    public function delete_contact_us($id)
    {
    	 
    		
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
	
	
	public function status($id)
    { 	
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
	
	public function featuredproject($id)
    {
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
                return redirect('project_step_1/'.$insert_id);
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
    
    public function delete_project_gallery($id)
    {       
        

        $decrypted_id = Crypt::decryptString($id); 

        $property_gallery_obj = Project_gallery::findOrFail($decrypted_id);
        
         \File::delete('upload/projects/gallery/'.$property_gallery_obj->Url);
         
        $property_gallery_obj->delete(); 

        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }
      
    
    
	
	
      
    	
}
