<?php
namespace App\Http\Controllers\Admin;
use Auth;
use App\Models\Projects;
use App\Models\Internationaldevelopers;
use App\Models\Blog;
use App\Models\Agent;
use App\Models\Agency;
use App\Models\Areas;
use App\Models\Column_action;
use App\Models\User;
use App\Models\Contact_documents;
use App\Models\Lead_comments;
use App\Models\Properties;
use App\Models\PropertyGallery;
use App\Models\Enquire;
use App\Models\ContactUs;
use App\Models\Types;
use App\Models\Location;
use App\Models\Country;
use App\Models\Lifestyle;
use App\Models\State;
use App\Models\City;
use App\Models\City_data;
use App\Models\Community_data;
use App\Models\Sub_community_data;
use App\Models\Project_data;
use App\Models\Community;
use App\Models\SubCommunity;
use App\Models\Template;
use App\Models\Webcontrol;
use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Session;
use Mail;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\URL;
class LocationController extends MainAdminController{
    public function __construct(){
		 $this->middleware('auth');	
		
		 parent::__construct();
         
    }
	public function locationlist(){ 
        $u_type = Auth::User()->usertype;
     	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('dashboard');
        }       
		
    	$alllocation = Location::orderBy('id')->where('country_location','=', 'India')->get();	
        return view('admin.pages.location',compact('alllocation'));
    }
    public function Internationlocationlist(){
        $u_type = Auth::User()->usertype;
     	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('dashboard');
        }       
        
        $alllocation = Location::orderBy('id')->where('country_location','=', 'International')->get();  
        return view('admin.pages.internationlocation',compact('alllocation'));
    }
	public function addeditlocation(){
        $u_type = Auth::User()->usertype;
		if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
			\Session::flash('flash_message', 'Access denied!');
			return redirect('admin/dashboard');
        }
        return view('admin.pages.addeditlocation');
    }
    public function addnew(Request $request){
    	$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
	    $rule=array('country_location' => 'required','location' => 'required');
	   	 $validator = \Validator::make($data,$rule);
        if($validator->fails()){
			return redirect()->back()->withErrors($validator->messages());
        } 
		if(!empty($inputs['id'])){
            $ctegory = Location::findOrFail($inputs['id']);
        }else{
            $ctegory = new Location;
        }
		if($inputs['slug']==""){
			$slug  = str_slug($inputs['location'], "-");
		}else{
			$slug =str_slug($inputs['slug'], "-"); 
		}
		$ctegory->country_location = $inputs['country_location'];
		$ctegory->location = $inputs['location'];
        $ctegory->slug = $slug;
	    $ctegory->save();
		if(!empty($inputs['id'])){
            \Session::flash('flash_message', 'Changes Saved');
            return \Redirect::back();
        }else{
            \Session::flash('flash_message', 'Added');
            return \Redirect::back();
        }
    }
	public function editlocation($id){ 
    	$u_type = Auth::User()->usertype;
    	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }		
        $cat = Location::findOrFail($id);
        return view('admin.pages.addeditlocation',compact('cat'));
    }
    // Contact Module 
    public function add(Request $request){
        $u_type = Auth::User()->usertype;
        $inputs = $request->all();
	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('dashboard');
        }
        if($_POST){
            $emails = $inputs['email'];
            $phones = $inputs['phone'];
            $exist_ids = '';
            $editable = 1;
            $query = ContactUs::select('*');
            if(!empty($emails)){
                foreach($emails as $key => $element) {
                    if($key == 0) {
                        $query->where('email', 'like', '%'.$element);
                        $query->where('email', 'like', $element.'%');
                        $query->where('email', 'like', '%'.$element.'%');
                    }
                    //$query->orWhere('email', 'like', '%'.$element);
                    //$query->orWhere('email', 'like', $element.'%');
                    //$query->orWhere('email', 'like', '%'.$element.'%');
                }
            }
            if(!empty($phones)){
                foreach($phones as $key => $element) {
                    if($key == 0) {
                        $query->where('phone', 'like', '%'.$element);
                        $query->where('phone', 'like', $element.'%');
                        $query->where('phone', 'like', '%'.$element.'%');
                    }
                    //$query->orWhere('phone', 'like', '%'.$element);
                    //$query->orWhere('phone', 'like', $element.'%');
                    //$query->orWhere('phone', 'like', '%'.$element.'%');
                }
            }
            $cont = $query->get();
            if(!empty($cont)){
                $cc =count($cont);
                if($cc > 0){
                    
                    $cc = ($cc - 1);
                    $l =1;
                    foreach($cont as $c){
                            $editable = 0;
                            $exist_ids .= '<a href="'.url('/').'/admin/contact/edit/'.$c->id.'"> Click </a>';
                            if($l > 1 && $l > $cc){ 
                                if($l == $cc){ 
                                    $exist_ids .= ' and ';
                                }else{
                                    $exist_ids .= ' , ';
                                }
                            }
                        $l++;
                    }
                    if($editable == 0){
                    $msg =  'The Contact Detail is already available to check '.$exist_ids;
                    \Session::flash('flash_message', $msg);
                        return redirect()->back()->withInput();
                        
                    }
                }
            }
            
            if($editable == 1){
                $contact = new ContactUs;
                $contact->name          = (!empty($inputs['name']))? $inputs['name'] : '';
        		$contact->surname       = $inputs['surname'];
                $contact->salutaion     = $inputs['salutaion'];
                $contact->contact_type = (!empty($inputs['contact_type']))? $inputs['contact_type'] : NULL;
                $contact->drip_marketing= (!empty($inputs['drip_marketing']))? $inputs['drip_marketing'] : NULL;
                $contact->designation   = $inputs['designation'];
        		$contact->company       = $inputs['company'];
        		$contact->nationality   = (!empty($inputs['nationality']))? $inputs['nationality'] : '';
                $contact->whats_app     = $inputs['whats_app'];
                $contact->facebook      = $inputs['facebook'];
        		$contact->insta         = $inputs['insta'];
                $contact->linkedin      = $inputs['linkedin'];
                $contact->landline      = $inputs['landline'];
    
        		$contact->profile       = (!empty($inputs['profile']))? $inputs['profile'] : '';
                $contact->email         = (!empty($inputs['email']))? implode(',',$inputs['email']) : '';
                $contact->phone         = (!empty($inputs['phone']))? implode(',',$inputs['phone']) : '';
        	    if($contact->save()){
        	        return redirect('admin/contact/edit/'.$contact->id);
        	        \Session::flash('flash_message', 'added Successfully.');
        	    }
            }
        }
        return view('admin.pages.add_update_contact'); 
    }
    /////////////
    public function edit(Request $request, $id){
        $u_type = Auth::User()->usertype;
        $inputs = $request->all();
	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('dashboard');
        }
        
        $contact = ContactUs::findOrFail($id);
        if($_POST){
            $enquery_type = (!empty($inputs['enquery_type'])) ? $inputs['enquery_type'] : '';
            if($enquery_type == 'new'){
                $data= array();
                $enq = new Enquire;
                $data['contact_id']            = (!empty($inputs['contact_id']))? $inputs['contact_id'] : NULL;
                $data['listing_type']          = (!empty($inputs['listing_type']))? $inputs['listing_type'] : NULL;
                $data['drip_marketing']        = (!empty($inputs['drip_marketing']))? $inputs['drip_marketing'] : NULL;
                $data['exclusive_status']      = (!empty($inputs['exclusive_status']))? $inputs['exclusive_status'] : NULL;
                $data['construction_status']   = (!empty($inputs['construction_status']))? $inputs['construction_status'] : NULL;
                $data['country']               = (!empty($inputs['country_id']))? $inputs['country_id'] : NULL;
                $data['state_id']              = (!empty($inputs['state_id']))? $inputs['state_id'] : NULL;
                $data['community_id']          = (!empty($inputs['community_id']))? $inputs['community_id'] : NULL;
                $data['sub_community_id']      = (!empty($inputs['sub_community_id']))? $inputs['sub_community_id'] : NULL;
                $data['project_id']            = (!empty($inputs['project_id']))? $inputs['project_id'] : NULL;
                $data['building']              = (!empty($inputs['building']))? $inputs['building'] : NULL;
                $data['price_min']             = (!empty($inputs['price_min']))? $inputs['price_min'] : NULL;
                $data['price_max']             = (!empty($inputs['price_max']))? $inputs['price_max'] : NULL;
                $data['bedroom_min']           = (!empty($inputs['bedroom_min']))? $inputs['bedroom_min'] : NULL;
                $data['bedroom_max']           = (!empty($inputs['bedroom_max']))? $inputs['bedroom_max'] : NULL;
                $data['contact_source']        = (!empty($inputs['contact_source']))? $inputs['contact_source'] : NULL;
                $data['lead_source']           = (!empty($inputs['lead_source']))? $inputs['lead_source'] : NULL;
                $data['agent_id']              = (!empty($inputs['agent_id']))? $inputs['agent_id'] : NULL;
                $data['item_type']             = (!empty($inputs['item_type']))? $inputs['item_type'] : NULL;
                $data['property_id']           = (!empty($inputs['property_id']))? $inputs['property_id'] : NULL;
                $data['project_item_id']       = (!empty($inputs['project_item_id']))? $inputs['project_item_id'] : NULL;
                $data['contact_date']          = (!empty($inputs['contact_date']))? $inputs['contact_date'] : NULL;
                $data['message']               = (!empty($inputs['message']))? $inputs['message'] : NULL;
                $data['type']                  = 'manual_enquiry';
                
    		    $image_name='';
                if($request->file('property_image')){
                    ini_set('memory_limit', '-1');
                   $t_user_image = $request->file('property_image');
                    $tmpFilePath = public_path().'/upload/enquery/';
                    $hardPath =  $request->file('property_image')->getClientOriginalName();
                    $img = Image::make($t_user_image);
                    $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                    $image_name = $hardPath;
                     
                }
                $data['property_image']        = $image_name;
        	    if($enq->insert($data)){
        	        \Session::flash('flash_message', 'New Enquiry has been added..');
                    //return redirect()->back()->withInput();
					return redirect('admin/contact/edit/'.$id);
        	    }
            }else{
                $emails = $inputs['email'];
                $phones = $inputs['phone'];
                $exist_ids = '';
                $editable = 1;
                $query = ContactUs::select('*');
                foreach($emails as $key => $element) {
                    if($key == 0) {
                        $query->where('email', 'like', '%'.$element);
                        $query->where('email', 'like', $element.'%');
                        $query->where('email', 'like', '%'.$element.'%');
                    }
                    $query->orWhere('email', 'like', '%'.$element);
                    $query->orWhere('email', 'like', $element.'%');
                    $query->orWhere('email', 'like', '%'.$element.'%');
                }
                foreach($phones as $key => $element) {
                    if($key == 0) {
                        $query->where('phone', 'like', '%'.$element);
                        $query->where('phone', 'like', $element.'%');
                        $query->where('phone', 'like', '%'.$element.'%');
                    }
                    $query->orWhere('phone', 'like', '%'.$element);
                    $query->orWhere('phone', 'like', $element.'%');
                    $query->orWhere('phone', 'like', '%'.$element.'%');
                }
                $cont = $query->where('id', '!=', $id)->get();
                if(!empty($cont)){
                    $cc =count($cont);
                    $cc = ($cc - 1);
                    $l =0;
                    foreach($cont as $c){
                        if($id !=$c->id){
                            $editable = 0;
                            $exist_ids = '<a href="'.url('/').'/admin/contact/edit/'.$c->id.'"> Click </a>';
                            if($l > 1 && $l > $cc){ 
                                if($l == $cc){ 
                                    $exist_ids = ' and ';
                                }else{
                                    $exist_ids = ' , ';
                                }
                            }
                        }
                        $l++;
                    }
                    if($editable == 0){
                    $msg =  'The Contact Detail is already available to check '.$exist_ids;
                    \Session::flash('flash_message', $msg);
                    return redirect('admin/contact/edit/'.$id);
                    }
                }
                if($editable == 1){
                        $contact->name          = $inputs['name'];
                        $contact->contact_type  = (!empty($inputs['contact_type']))? $inputs['contact_type'] : NULL;
                		$contact->surname       = $inputs['surname'];
                        $contact->salutaion     = $inputs['salutaion'];
                        $contact->drip_marketing= (!empty($inputs['drip_marketing']))? $inputs['drip_marketing'] : NULL;
                        $contact->designation   = $inputs['designation'];
                		$contact->company       = $inputs['company'];
                		$contact->nationality   = (!empty($inputs['nationality']))? $inputs['nationality'] : '';
                        $contact->whats_app     = $inputs['whats_app'];
                        $contact->facebook      = $inputs['facebook'];
                		$contact->insta         = $inputs['insta'];
                        $contact->linkedin      = $inputs['linkedin'];
                        $contact->landline      = $inputs['landline'];
            
                		$contact->profile       = (!empty($inputs['profile']))? $inputs['profile'] : '';
                        $contact->email         = (!empty($inputs['email']))? implode(',',$inputs['email']) : '';
                        $contact->phone         = (!empty($inputs['phone']))? implode(',',$inputs['phone']) : '';
                	    if($contact->save()){
                	        \Session::flash('flash_message', 'Updated Successfully.');
                	    }
                    }
            }
        }
	    
        $enquiry = Enquire::Where('contact_id',$id)->get();
        return view('admin.pages.add_update_contact',compact('enquiry', 'contact'));   
    }
    // end contact module.
    public function delete($id){
    	
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
        $decrypted_id = Crypt::decryptString($id);

        $contact = ContactUs::findOrFail($decrypted_id);
    
       /* $property_list = Properties::where('property_type',$id)->get();

        foreach ($property_list as $property_data)
        {

            $property_gallery_images = PropertyGallery::where('property_id',$property_data->id)->get();

            foreach ($property_gallery_images as $gallery_images) {

                \File::delete(public_path() .'/upload/gallery/'.$gallery_images->image_name);

                $property_gallery_obj = PropertyGallery::findOrFail($gallery_images->id);
                $property_gallery_obj->delete();
            }

            $property = Properties::findOrFail($property_data->id);
    
            \File::delete(public_path() .'/upload/properties/'.$property->featured_image.'-b.jpg');
            \File::delete(public_path() .'/upload/properties/'.$property->featured_image.'-s.jpg');

             \File::delete(public_path() .'/upload/floorplan/'.$property->floor_plan.'-b.jpg');
             \File::delete(public_path() .'/upload/floorplan/'.$property->floor_plan.'-s.jpg');
             
            $property->delete();
        }
        */
    		 $enquiry = Enquire::Where('contact_id',$id)->get();
             
		$contact->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }
    public function add_city(Request $request){
        if(!empty($_COOKIE['country'])){
            $country_for =  $_COOKIE['country']; 
        }else{
            $country_for = 250;  
        }
        $inputs = $request->all();
        if(!empty($_POST)){
             $state_id = $inputs['state_id'];
             $name = $inputs['name'];
            $check_city = City::where(array('name'=>$name,'state_id'=>$state_id))->get();
            if(count($check_city)>0)
            {
              \Session::flash('flash_message', 'Already Available');  
              return redirect()->back();
            }
            $country_id = $inputs['country_id'];
           
            $slug = strtolower(str_slug($inputs['name'], '-')) ;
            
           
            $latitude = $inputs['latitude'];
            $longitude = $inputs['longitude'];
            $description = $inputs['description'];
            
            $seo_title = (!empty($inputs['seo_title']))? $inputs['seo_title'] : '';		 
            $seo_keywork = (!empty($inputs['seo_keywork']))?$inputs['seo_keywork'] : '';		 
            $seo_description = (!empty($inputs['seo_description']))? $inputs['seo_description'] : '';
            
            //Slide image
		    $image_name='';
            if($request->file('location_img')){
                ini_set('memory_limit', '-1');
               $t_user_image = $request->file('location_img');
                $tmpFilePath = public_path().'/upload/locations/';
    
                $hardPath =  str_slug($inputs['name'], '-').'-'.md5(time()).'.jpg';
    			
                $img = Image::make($t_user_image);
    
                $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                //$img->fit(1170)->save($tmpFilePath.$hardPath);
                 
                $image_name = $hardPath;
                 
            }
            
            $data = array(
                        'img'           =>  $image_name,
                        'country_id'    =>  $country_id,
                        'state_id'       =>  $state_id,
                        'name'          =>  $name,
                        
                        'latitude'          =>  $latitude,
                        'longitude'          =>  $longitude,
                        'slug'          =>  $slug,
                        'description'   =>  $description,
                        'seo_title'=>$seo_title,
                        'seo_keywork'=>$seo_keywork,
                        'seo_description'=>$seo_description,
                        'status'        =>  1,
                );
            
            
            $insert = City::insert($data);
            if($insert){
                \Session::flash('flash_message', 'Successfully  inserted');
            }else{
                \Session::flash('flash_message', 'Failed !! Please try');
            }
            
            
        }
       $countries = Country::all();
       $locations = City::leftjoin('country','country.id','=','cities.country_id')
                    ->leftjoin('state','state.id','=','cities.state_id')
                    ->select('cities.*','country.name as country_name','state.name as state_name')
                    ->where('cities.country_id', $country_for)->get();
		
        return view('admin.pages.add_city', compact('countries','locations'));
    }
    public function edit_city(Request $request,$id){
        $inputs = $request->all();
        if(!empty($inputs)){
            $id  = $inputs['id'];
            $city = City::findOrFail($id);  
             $state_id = $inputs['state_id'];
             $name = $inputs['name'];
           
            $country_id = $inputs['country_id'];
           
            $slug = strtolower(str_slug($inputs['name'], '-')) ;
            
           
            $latitude = $inputs['latitude'];
            $longitude = $inputs['longitude'];
            $description = $inputs['description'];
            $seo_title = (!empty($inputs['seo_title']))? $inputs['seo_title'] : '';		 
            $seo_keywork = (!empty($inputs['seo_keywork']))?$inputs['seo_keywork'] : '';		 
            $seo_description = (!empty($inputs['seo_description']))? $inputs['seo_description'] : '';
            //Slide image
		    $image_name='';
            if($request->file('location_img')){
                ini_set('memory_limit', '-1');
               $t_user_image = $request->file('location_img');
                $tmpFilePath = public_path().'/upload/locations/';
    
                $hardPath =  str_slug($inputs['name'], '-').'-'.md5(time()).'.jpg';
    			
                $img = Image::make($t_user_image);
    
                $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                //$img->fit(1170)->save($tmpFilePath.$hardPath);
                 
                $image_name = $hardPath;
                 
            }else{
                $image_name = $city->img;
            }
            
            $data = array(
                        'img'           =>  $image_name,
                        'country_id'    =>  $country_id,
                        'state_id'      =>  $state_id,
                        'name'          =>  $name,
                        
                        'latitude'      =>  $latitude,
                        'longitude'     =>  $longitude,
                        'slug'          =>  $slug,
                        'description'   =>  $description,
                        'seo_title'=>$seo_title,
                        'seo_keywork'=>$seo_keywork,
                        'seo_description'=>$seo_description,
                        'status'        =>  1,
                );
            
            
            $insert = City::where('id',$id)->update($data);
            if($insert){
                \Session::flash('flash_message', 'Successfully  Updated');
                return redirect('admin/add_city');
            }else{
                \Session::flash('flash_message', 'Failed !! Please try');
                return redirect('admin/add_city');
            }
            
            
        }
       $countries = Country::all();
       $states = State::all();
       $city = City::findOrFail($id);  
       
       //print_r($city); die;
       
        return view('admin.pages.edit_city', compact('countries','city','states'));
    }
    public function edit_community(Request $request,$id){
        $inputs = $request->all();
        if(!empty($inputs)){
            $id  = $inputs['id'];
            $city = Community::findOrFail($id);  
             $state_id = (!empty($inputs['state_id']))? $inputs['state_id'] : $inputs['city_id'];
             $city_id = $inputs['city_id'];
             $name = get_community_data($inputs['name'])->name;
            $country_id = $inputs['country_id'];
            $slug = strtolower(str_slug($inputs['name'], '-')) ;
            $latitude = $inputs['latitude'];
            $longitude = $inputs['longitude'];
            $description = $inputs['description'];
            $seo_slug = (!empty($inputs['seo_slug']))? $inputs['seo_slug'] : '';
            $seo_title = (!empty($inputs['seo_title']))? $inputs['seo_title'] : '';		 
	    	$seo_keywork = (!empty($inputs['seo_keywork']))?$inputs['seo_keywork'] : '';		 
		    $seo_description = (!empty($inputs['seo_description']))? $inputs['seo_description'] : '';
            $top_community = (!empty($inputs['top_community']))? implode(',',$inputs['top_community']) : '';
            $top_projects = (!empty($inputs['top_projects']))? implode(',',$inputs['top_projects']) : '';
            $featured_project = (!empty($inputs['featured_project']))? implode(',',$inputs['featured_project']) : '';
            $related_blog = (!empty($inputs['related_blog'])) ? implode(',',$inputs['related_blog']) : '';
            $properties = (!empty($inputs['properties']))? implode(',',$inputs['properties']) : '';
            $similar_location = (!empty($inputs['similar_location']))? implode(',',$inputs['similar_location']) : '';
            $sales_diretor = (!empty($inputs['sales_diretor']))? $inputs['sales_diretor'] : '';
            //Slide image
		    $image_name='';
            if($request->file('location_img')){
                ini_set('memory_limit', '-1');
               $t_user_image = $request->file('location_img');
                $tmpFilePath = public_path().'/upload/locations/';
    
                $hardPath =  str_slug($inputs['name'], '-').'-'.md5(time()).'.jpg';
    			
                $img = Image::make($t_user_image);
    
                $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                //$img->fit(1170)->save($tmpFilePath.$hardPath);
                 
                $image_name = $hardPath;
                 
            }else{
                $image_name = $city->img;
            }
			if($request->file('school_img')){
                ini_set('memory_limit', '-1');
               $t_user_image = $request->file('school_img');
                $tmpFilePath = public_path().'/upload/locations/';
                $hardPath =  str_slug($inputs['name'], '-').'-'.md5(time()).'.jpg';
                $img = Image::make($t_user_image);
                $img->save($tmpFilePath.$hardPath);
                $school_img = $hardPath;
            }else{
                $school_img = $city->school_img;
            }
			if($request->file('hotel_img')){
                ini_set('memory_limit', '-1');
               $t_user_image = $request->file('hotel_img');
                $tmpFilePath = public_path().'/upload/locations/';
                $hardPath =  str_slug($inputs['name'], '-').'-'.md5(time()).'.jpg';
                $img = Image::make($t_user_image);
                $img->save($tmpFilePath.$hardPath);
                $hotel_img = $hardPath;
            }else{
                $hotel_img = $city->hotel_img;
            }
            $data = array(
                        'img'               =>  $image_name,
                        'school_img'        =>  $school_img,
                        'hotel_img'         =>  $hotel_img,
                        'community_id'      =>  $inputs['name'],
                        'country_id'        =>  $country_id,
                        'state_id'          =>  $state_id,
                        'city_id'           =>  $city_id,
                        'name'              =>  $name,
                        'latitude'          =>  $latitude,
                        'longitude'         =>  $longitude,
                        'slug'              =>  $slug,
                        'description'       =>  $description,
                        'top_community'     =>  $top_community,
                        'top_projects'      =>  $top_projects,
                        'featured_project'  =>  $featured_project,
                        'related_blog'      =>  $related_blog,
                        'properties'        =>  $properties,
                        'similar_location'  =>  $similar_location,
                        'sales_diretor'     =>  $sales_diretor,
                        'seo_slug'          =>  $seo_slug,
                        'seo_title'         =>  $seo_title,
                        'seo_keywork'       =>  $seo_keywork,
                        'seo_description'   =>  $seo_description,
                        'status'            =>  1,
                );
            $insert = Community::where('id',$id)->update($data);
            if($insert){
                \Session::flash('flash_message', 'Successfully  Updated');
                return redirect('admin/community');
            }else{
                \Session::flash('flash_message', 'Failed !! Please try');
                return redirect('admin/community');
            }
        }
       $countries = Country::where('status', 1)->get();
       $states = State::all();
       $cities = City::all();
       $community = Community::findOrFail($id);
       $community_all = Community::where('status', 1)->orderBy('id','desc')->get(); 
       $subcommunity_all = SubCommunity::where('status', 1)->orderBy('id','desc')->get(); 
       $Projects_all = Projects::where('status', 1)->orderBy('id','desc')->get(); 
       $Property_all = Properties::where('status', 1)->orderBy('id','desc')->get(); 
       $Blogs = Blog::where('status', 1)->orderBy('id','desc')->get();
       $locations = Location::all();
       $users = User::where('usertype', 'Agents')->orderBy('id','desc')->get();
       
       return view('admin.pages.edit_community', compact('countries','community','community_all','subcommunity_all','Projects_all','Property_all','Blogs','states','cities', 
       'locations','users'));
    }
    public function tag_url(Request $request){
        $id=(!empty($_REQUEST['pid']))? $_REQUEST['pid'] : 0;
        $community = Community::findOrFail($id);
        return view('admin.pages.tag_url', compact('community'));
    }
    public function edit_sub_community(Request $request,$id){
        $inputs = $request->all();
        if(!empty($inputs)){
            $id  = $inputs['id'];
            $sub_community = SubCommunity::findOrFail($id);  
             $state_id = (!empty($inputs['state_id']))? $inputs['state_id'] : 0;
             $city_id = $inputs['city_id'];
             $community_id = $inputs['community_id'];
             $name = $inputs['name'];
            $country_id = $inputs['country_id'];
            $slug = strtolower(str_slug($inputs['name'], '-')) ;
            $latitude = $inputs['latitude'];
            $longitude = $inputs['longitude'];
            $description = $inputs['description'];
            
            $seo_title = (!empty($inputs['seo_title']))? $inputs['seo_title'] : '';		 
            $seo_keywork = (!empty($inputs['seo_keywork']))?$inputs['seo_keywork'] : '';		 
            $seo_description = (!empty($inputs['seo_description']))? $inputs['seo_description'] : '';
            
            $top_community = (!empty($inputs['top_community']))? implode(',',$inputs['top_community']) : '';
            $top_projects = (!empty($inputs['top_projects']))? implode(',',$inputs['top_projects']) : '';
            $featured_project = (!empty($inputs['featured_project']))? implode(',',$inputs['featured_project']) : '';
            $related_blog = (!empty($inputs['related_blog'])) ? implode(',',$inputs['related_blog']) : '';
            $properties = (!empty($inputs['properties']))? implode(',',$inputs['properties']) : '';
            $similar_location = (!empty($inputs['similar_location']))? implode(',',$inputs['similar_location']) : '';
            $sales_diretor = (!empty($inputs['sales_diretor']))? $inputs['sales_diretor'] : '';
                      
            
            //Slide image
		    $image_name='';
            if($request->file('location_img')){
                ini_set('memory_limit', '-1');
               $t_user_image = $request->file('location_img');
                $tmpFilePath = public_path().'/upload/locations/';
    
                $hardPath =  str_slug($inputs['name'], '-').'-'.md5(time()).'.jpg';
    			
                $img = Image::make($t_user_image);
    
                $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                //$img->fit(1170)->save($tmpFilePath.$hardPath);
                 
                $image_name = $hardPath;
                 
            }else{
                $image_name = $sub_community->img;
            }
            
            $data = array(
                        'img'           =>  $image_name,
                        'country_id'    =>  $country_id,
                        'state_id'       =>  $state_id,
                        'community_id'       =>  $community_id,
                        'city_id'       =>  $city_id,
                        'name'          =>  $name,
                        
                        'latitude'          =>  $latitude,
                        'longitude'          =>  $longitude,
                        'slug'          =>  $slug,
                        'description'   =>  $description,
                        'top_community' =>$top_community,
                        'top_projects' =>$top_projects,
                        'featured_project' =>$featured_project,
                        'related_blog' =>$related_blog,
                        'properties' =>$properties,
                        'similar_location' => $similar_location,
                        'sales_diretor' => $sales_diretor,
                        
                        'seo_title'=>$seo_title,
                        'seo_keywork'=>$seo_keywork,
                        'seo_description'=>$seo_description,
                        
                        'status'        =>  1,
                );
            
            
            $insert = SubCommunity::where('id',$id)->update($data);
            if($insert){
                \Session::flash('flash_message', 'Successfully  Updated');
                return redirect('admin/sub_community');
            }else{
                \Session::flash('flash_message', 'Failed !! Please try');
                return redirect('admin/sub_community');
            }
            
            
        }
        $countries = Country::where('status', 1)->get();
       $states = State::all();
       $cities = City::all();
       $communities = Community::all();
       $sub_community = SubCommunity::findOrFail($id);  
       
       $community_all = Community::all(); 
       $Projects_all = Projects::all(); 
       $Property_all = Properties::all(); 
       $Blogs = Blog::all();
       $locations = Location::all();
       $users = User::where('usertype', 'Agents')->get();
       
        return view('admin.pages.edit_sub_community', compact('countries','sub_community','states','cities','communities','community_all','Projects_all','Property_all','Blogs','states','cities', 'locations','users'));
    }
    function edit_location(Request $request, $id){
        $inputs = $request->all();
        if(!empty($inputs)){
            $id  = $inputs['id'];
            $location = Location::findOrFail($id);
            $country_id = $inputs['country_id'];
            $state_id = $inputs['state_id'];
            $city_id = $inputs['city_id'];
             $community_id = $inputs['community_id'];
             $sub_community_id = $inputs['sub_community_id'];
            $slug = strtolower(str_slug($inputs['building'], '-')) ;
            $name = $inputs['name'];
           
            $latitude = $inputs['latitude'];
            $longitude = $inputs['longitude'];
            $building = $inputs['building'];
            $zip_code = $inputs['zip_code'];
            $description = $inputs['description'];
            //Slide image
		    $image_name='';
            if($request->file('location_img')){
               $t_user_image = $request->file('location_img');
                $tmpFilePath = public_path().'/upload/locations/';
    
                $hardPath =  str_slug($inputs['name'], '-').'-'.md5(time()).'.jpg';
    			
                $img = Image::make($t_user_image);
    
                $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                //$img->fit(1170)->save($tmpFilePath.$hardPath);
                 
                $image_name = $hardPath;
                 
            }else{
                $image_name = $location->img;
            }
            
            $data = array(
                        'img'           =>  $image_name,
                        'country_id'    =>  $country_id,
                        'city_id'       =>  $city_id,
                        'state_id'       =>  $state_id,
                        'community_id'          =>  $community_id,
                        'sub_community_id'          =>  $sub_community_id,
                        'name'          =>  $building,
                        
                        'latitude'          =>  $latitude,
                        'longitude'          =>  $longitude,
                        'building'          =>  $name,
                        'zip_code'          =>  $zip_code,
                        'slug'          =>  $slug,
                        'description'   =>  $description,
                        'status'        =>  1,
                );
            
            
            $insert = Location::where('id',$id)->update($data);
            if($insert){
                \Session::flash('flash_message', 'Successfully  Updated');
            }else{
                \Session::flash('flash_message', 'Failed !! Please try');
            }
            
            
        }
        $countries = Country::all();
        $states = State::all();
       $cities = City::all();
       $communities = Community::all();
       $sub_communities = SubCommunity::all();  
       
        $locations = Location::findOrFail($id);
        return view('admin.pages.edit_location', compact('countries','states','cities','communities', 'sub_communities', 'locations')); 
        
    }
    function city_list(){
         $locations = City::leftjoin('country','country.id','=','cities.country_id')
                    ->leftjoin('state','state.id','=','cities.state_id')
                    ->select('cities.*','country.name as country_name','state.name as state_name')
                    ->get();
        return view('admin.pages.city_list', compact('locations'));
    }
    function location(Request $request){
        $inputs = $request->all();
        if(!empty($inputs)){
            
            $country_id = $inputs['country_id'];
            $state_id = $inputs['state_id'];
            $city_id = $inputs['city_id'];
            $community_id = $inputs['community_id'];
            $sub_community_id = $inputs['sub_community_id'];
            $slug = strtolower(str_slug($inputs['name'], '-')) ;
            $name = $inputs['name'];
           
            $latitude = $inputs['latitude'];
            $longitude = $inputs['longitude'];
            $building = $inputs['building'];
            $zip_code = $inputs['zip_code'];
            $description = $inputs['description'];
            //Slide image
		    $image_name='';
            if($request->file('location_img')){
               $t_user_image = $request->file('location_img');
                $tmpFilePath = public_path().'/upload/locations/';
    
                $hardPath =  str_slug($inputs['name'], '-').'-'.md5(time()).'.jpg';
    			
                $img = Image::make($t_user_image);
    
                $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                //$img->fit(1170)->save($tmpFilePath.$hardPath);
                 
                $image_name = $hardPath;
                 
            }
            
            $data = array(
                        'img'           =>  $image_name,
                        'country_id'    =>  $country_id,
                        'state_id'      =>  $state_id,
                        'city_id'       =>  $city_id,
                        'community_id'  =>  $community_id,
                        'sub_community_id'  =>$sub_community_id,
                        'name'          =>  $name,
                        'latitude'      =>  $latitude,
                        'longitude'     =>  $longitude,
                        'building'      =>  $building,
                        'zip_code'      =>  $zip_code,
                        'slug'          =>  $slug,
                        'description'   =>  $description,
                        'status'        =>  1,
                );
            $insert = Location::insert($data);
            if($insert){
                \Session::flash('flash_message', 'Successfully  inserted');
            }else{
                \Session::flash('flash_message', 'Failed !! Please try');
            }
        }
        $countries = Country::all();
        $locations = Location::leftjoin('country','country.id','=','locations.country_id')
                    ->leftjoin('cities','cities.id','=','locations.city_id')
                    ->leftjoin('community','community.id','=','locations.community_id')
                    ->leftjoin('sub_community','sub_community.id','=','locations.sub_community_id')
                    ->select('locations.*','country.name as country_name','cities.name as city_name', 'community.name as community_name','sub_community.name as sub_community_name')
                    ->orderBy('id','desc')
                    ->get();
        return view('admin.pages.location', compact('countries','locations'));
        
    }
    function community(Request $request){
        
        
        //$rules=['video'=>'mimes:mpeg,ogg,mp4,webm,3gp,mov,flv,avi,wmv,ts|max:100040|required'];
        //echo phpinfo(); die;
        
        // if(!empty($_COOKIE['country'])){
        //     $country_for =  $_COOKIE['country']; 
        // }else{
        //     $country_for = 250;  
        // }
        
        if($_POST){
			$inputs = $request->all();
			$data =  \Input::except(array('_token')) ;
			
			$rule=array(
		        'name' => 'required',
		        'description' => 'required',
		        'location_img' => 'required|mimes:jpg,jpeg,png,webp|max:1024',
		        'school_img' => 'mimes:jpg,jpeg,png,webp|max:1024',
		        'hotel_img' => 'mimes:jpg,jpeg,png,webp|max:1024' 
		   		 );
	    
			 $validator = \Validator::make($data,$rule);
	 
			if ($validator->fails()){
				return redirect()->back()->withErrors($validator)->withInput();
			} 
		

			$country_id     = (!empty($inputs['country_id']))? $inputs['country_id'] : NULL;
			$state_id       = (!empty($inputs['state_id']))? $inputs['state_id'] : NULL;
			$city_id = '';
			if(!empty($inputs['city_id'])){
				$city_id    = $inputs['city_id'];
			}else{
				$city_id = $state_id;
			}
			$name           = (!empty($inputs['name']))? get_community_data($inputs['name'])->name : '';
			$latitude       = (!empty($inputs['latitude']))? $inputs['latitude'] : '';
			$longitude      = (!empty($inputs['longitude']))? $inputs['longitude'] : '';
			
			$seo_title = (!empty($inputs['seo_title']))? $inputs['seo_title'] : '';		 
			$seo_keywork = (!empty($inputs['seo_keywork']))?$inputs['seo_keywork'] : '';		 
			$seo_description = (!empty($inputs['seo_description']))? $inputs['seo_description'] : '';
			
			$slug = (!empty($inputs['name']))? strtolower(str_slug(get_community_data($inputs['name'])->name, '-')) : '';
			//Slide image
			 $description = (!empty($inputs['description']))? $inputs['description'] :'';
			 
			 $top_community = (!empty($inputs['top_community']))? implode(',',$inputs['top_community']) : '';
			$top_projects = (!empty($inputs['top_projects']))? implode(',',$inputs['top_projects']) : '';
			$featured_project = (!empty($inputs['featured_project']))? implode(',',$inputs['featured_project']) : '';
			$related_blog = (!empty($inputs['related_blog'])) ? implode(',',$inputs['related_blog']) : '';
			$properties = (!empty($inputs['properties']))? implode(',',$inputs['properties']) : '';
			$similar_location = (!empty($inputs['similar_location']))? implode(',',$inputs['similar_location']) : '';
			$sales_diretor = (!empty($inputs['sales_diretor']))? $inputs['sales_diretor'] : '';
         
			//Slide image
			$image_name='';
			ini_set('memory_limit', '-1');
			if(!empty($inputs['type'])){
				if($inputs['type']=='img'){
					if($request->file('location_img')){
					   $t_user_image = $request->file('location_img');
						$tmpFilePath = public_path().'/upload/locations/';
						$hardPath =  str_slug($inputs['name'], '-').'-'.md5(time()).'.jpg';
						$img = Image::make($t_user_image);
						$img->fit(1170, 650)->save($tmpFilePath.$hardPath);
						//$img->fit(1170)->save($tmpFilePath.$hardPath);
						$image_name = $hardPath;
						 
					}
					
				}else if($inputs['type']=='video'){
					$video= $inputs['location_img'];
					$image_name = str_slug($inputs['name'], '-').time().'.'.$video->getClientOriginalExtension();
					$destinationPath = public_path().'/upload/locations/';
					$video->move($destinationPath, $image_name);
				}
			}   
			$school_img = '';
			if(!empty($request->file('school_img'))){
                ini_set('memory_limit', '-1');
               $t_user_image = $request->file('school_img');
                $tmpFilePath = public_path().'/upload/locations/';
                $hardPath =  str_slug($inputs['name'], '-').'-'.md5(time()).'.jpg';
                $img = Image::make($t_user_image);
                $img->save($tmpFilePath.$hardPath);
                $school_img = $hardPath;
            }
			$hotel_img = '';
			if(!empty($request->file('hotel_img'))){
                ini_set('memory_limit', '-1');
               $t_user_image = $request->file('hotel_img');
                $tmpFilePath = public_path().'/upload/locations/';
                $hardPath =  str_slug($inputs['name'], '-').'-'.md5(time()).'.jpg';
                $img = Image::make($t_user_image);
                $img->save($tmpFilePath.$hardPath);
                $hotel_img = $hardPath;
            }
			$data = array(
                    'community_id'  => (!empty($inputs['name']))? $inputs['name']:NULL,
                    'country_id'    =>  $country_id,
                    'state_id'      =>  $state_id,
                    'name'          =>  $name,
                    'slug'          =>  $slug,
                    'latitude'      =>  $latitude,
                    'longitude'     =>  $longitude,
                    'description'   =>  $description,
                    'top_community' =>$top_community,
                    'top_projects' =>$top_projects,
                    'featured_project' =>$featured_project,
                    'related_blog' =>$related_blog,
                    'properties' =>$properties,
                    'similar_location' => $similar_location,
                    'sales_diretor' => $sales_diretor,
                    'seo_title'=>$seo_title,
                    'seo_keywork'=>$seo_keywork,
                    'seo_description'=>$seo_description,
                    'img'           =>  $image_name,
					'school_img'        =>  $school_img,
                    'hotel_img'         =>  $hotel_img,
                    'status'        =>  1,
            );
			if(!empty($city_id)){ $data['city_id'] = $city_id; }
			
			$insert = Community::insert($data);
			if($insert){
				\Session::flash('flash_message', 'Successfully  inserted');
			}else{
				\Session::flash('flash_message', 'Failed !! Please try');
			}
    }
        
		$countries = Country::where('status', 1)->get();
		$communities = Community::leftjoin('country','country.id','=','community.country_id')
						->leftjoin('state','state.id','=','community.state_id')
						->leftjoin('cities','cities.id','=','community.city_id')
						->select('community.*','cities.name as city_name','country.name as country_name','state.name as state_name')
					  //  ->where('community.country_id', $country_for)->orderBy('id','desc')
						->get();
						
		$community_all = Community::all(); 
		//$subcommunities= SubCommunity::all();
		$Projects_all = Projects::all(); 
		$Property_all = Properties::all(); 
		$Blogs = Blog::all();
		$locations = Location::all();
		$users = User::where('usertype', 'Agents')->get();
		$allcommunity = Community::orderBy('id','desc')->get()->count();
		//$allsubcommunities = SubCommunity::orderBy('id','desc')->get()->count();
		$communities = Community::orderBy('id','desc')->paginate(10);
		if(isset($_GET['keyword'])){
			$communities = Community::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(100);
		}
		return view('admin.pages.community', compact('countries', 'allcommunity','communities','community_all', 'Projects_all','Property_all','Blogs','locations','users'));  
    }
	
	function add_city_data(Request $request){
		$inputs = $request->all();
        if($_POST){
			$City_data = new City_data;
			$city_name = (!empty($inputs['city_name']))? $inputs['city_name'] : '';
			
			if($city_name !=''){
				$City_data->country_id = 250;
				$City_data->name = $city_name;
				if($City_data->save()){
					\Session::flash('flash_message', 'New City successfully added');
					return \Redirect::back();
				}else{
					\Session::flash('flash_message', 'Something went wrong.');
					return \Redirect::back();
				}	
			}
		}
	}
	function add_comm_data(Request $request){
		$inputs = $request->all();
        if($_POST){
			$City_data = new Community_data;
			
			$city_id = (!empty($inputs['city_id']))? $inputs['city_id'] : '';
			$community_name = (!empty($inputs['community_name']))? $inputs['community_name'] : '';
			
			if($city_id !='' && $community_name !=''){
				$City_data->city_id = $city_id;
				$City_data->name = $community_name;
				if($City_data->save()){
					\Session::flash('flash_message', 'New Community successfully added');
					return \Redirect::back();
				}else{
					\Session::flash('flash_message', 'Something went wrong.');
					return \Redirect::back();
				}	
			}
		}
	}
	function add_subcomm_data(Request $request){
		$inputs = $request->all();
        if($_POST){
			$City_data = new Sub_community_data;
			
			$community_id = (!empty($inputs['community_id']))? $inputs['community_id'] : '';
			$name = (!empty($inputs['sub_community_name']))? $inputs['sub_community_name'] : '';
			
			if($community_id !='' && $name !=''){
				$City_data->community_id = $community_id;
				$City_data->name = $name;
				if($City_data->save()){
					\Session::flash('flash_message', 'New Sub Community successfully added');
					return \Redirect::back();
				}else{
					\Session::flash('flash_message', 'Something went wrong.');
					return \Redirect::back();
				}	
			}
		}
	}
    
	function add_project_data(Request $request){
		$inputs = $request->all();
        if($_POST){
			$City_data = new Project_data;
			$community_id = (!empty($inputs['community_id']))? $inputs['community_id'] : '';
			$name = (!empty($inputs['project_name']))? $inputs['project_name'] : '';
			if($community_id !='' && $name !=''){
				$City_data->sub_community_id = $community_id;
				$City_data->name = $name;
				if($City_data->save()){
					\Session::flash('flash_message', 'New Project Data successfully added');
				}else{
					\Session::flash('flash_message', 'Something went wrong.');
				}	
			}
		}
		return view('admin.pages.project_data');
	}
    
	function sub_community(Request $request){
        if(!empty($_COOKIE['country'])){
            $country_for =  $_COOKIE['country']; 
        }else{
            $country_for = 250;  
        }
        $inputs = $request->all();
        if($_POST){
            
            $country_id = (!empty($inputs['country_id']))? $inputs['country_id'] : '';
            $state_id = (!empty($inputs['state_id']))? $inputs['state_id'] : 0;
            $city_id = (!empty($inputs['city_id']))? $inputs['city_id'] : '';
            $community_id = (!empty($inputs['community_id']))? $inputs['community_id'] : '';
            $name = (!empty($inputs['name']))? $inputs['name'] : '';
            $slug = strtolower(str_slug($inputs['name'], '-')) ;
            $latitude = (!empty($inputs['latitude']))? $inputs['latitude'] : '';
            $longitude = (!empty($inputs['longitude']))? $inputs['longitude']: '';
            $description = (!empty($inputs['description']))? $inputs['description'] : '';
            
            $seo_title = (!empty($inputs['seo_title']))? $inputs['seo_title'] : '';		 
            $seo_keywork = (!empty($inputs['seo_keywork']))?$inputs['seo_keywork'] : '';		 
            $seo_description = (!empty($inputs['seo_description']))? $inputs['seo_description'] : '';

            $top_community = (!empty($inputs['top_community']))? implode(',',$inputs['top_community']) : '';
            $top_projects = (!empty($inputs['top_projects']))? implode(',',$inputs['top_projects']) : '';
            $featured_project = (!empty($inputs['featured_project']))? implode(',',$inputs['featured_project']) : '';
            $related_blog = (!empty($inputs['related_blog'])) ? implode(',',$inputs['related_blog']) : '';
            $properties = (!empty($inputs['properties']))? implode(',',$inputs['properties']) : '';
            $similar_location = (!empty($inputs['similar_location']))? implode(',',$inputs['similar_location']) : '';
            $sales_diretor = (!empty($inputs['sales_diretor']))? $inputs['sales_diretor'] : '';
            //Slide image
            
            	$image_name='';
                if($request->file('location_img')){
                    ini_set('memory_limit', '-1');
                   $t_user_image = $request->file('location_img');
                    $tmpFilePath = public_path().'/upload/locations/';
        
                    $hardPath =  str_slug($inputs['name'], '-').'-'.md5(time()).'.jpg';
        			
                    $img = Image::make($t_user_image);
        
                    $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                    //$img->fit(1170)->save($tmpFilePath.$hardPath);
                     
                    $image_name = $hardPath;
                     
                }
	
            
            $data = array(
                        'country_id'    =>  $country_id,
                        'state_id'      =>  $state_id,
                        'city_id'       =>  $city_id,
                        'community_id'  =>  $community_id,
                        'name'          =>  $name,
                        'slug'          =>  $slug,
                        'latitude'      =>  $latitude,
                        'longitude'     =>  $longitude,
                        'description'   =>  $description,
                        'top_community' =>$top_community,
                        'top_projects' =>$top_projects,
                        'featured_project' =>$featured_project,
                        'related_blog' =>$related_blog,
                        'properties' =>$properties,
                        'similar_location' => $similar_location,
                        'sales_diretor' => $sales_diretor,
                        
                        'seo_title'=>$seo_title,
                        'seo_keywork'=>$seo_keywork,
                        'seo_description'=>$seo_description,
        
                        'img'           =>  $image_name,
                        'status'        =>  1,
                );
            
            
            $insert = SubCommunity::insert($data);
            if($insert){
                \Session::flash('flash_message', 'Successfully  inserted');
            }else{
                \Session::flash('flash_message', 'Failed !! Please try');
            }
            
            
        }
        $countries = Country::where('status','1')->get();
		/*
		leftjoin('country','country.id','=','sub_community.country_id')
                        ->leftjoin('state','state.id','=','sub_community.state_id')
                        ->leftjoin('cities','cities.id','=','sub_community.city_id')
                        ->leftjoin('community','community.id','=','sub_community.community_id')
                        ->select('sub_community.*','state.name as state_name', 'cities.name as city_name','country.name as country_name','community.name as community_name')
                        ->where('sub_community.country_id', $country_for)->
		*/
        $sub_communities = SubCommunity::orderBy('id','desc')->get();
                        
        $community_all = Community::where('status', 1)->orderBy('id','desc')->get(); 
        $Projects_all = Projects::where('status', 1)->orderBy('id','desc')->get(); 
        $Property_all = Properties::where('status', 1)->orderBy('id','desc')->get(); 
        $Blogs = Blog::where('status', 1)->orderBy('id','desc')->get();
        $locations = Location::all();
        $users = User::where('usertype', 'Agents')->get();
		if(isset($_GET['keyword'])){
			$sub_communities = SubCommunity::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(100);
		}
        return view('admin.pages.sub_community', compact('countries','sub_communities','community_all', 'Projects_all','Property_all','Blogs','locations','users'));
        
    }
    function getCityList(Request $request){
       $cid =  $request->input('pid');
       $country = City::where(array('state_id'=>$cid))->get();
       echo '<option value="">Select</option>';
       foreach($country as $city){
           echo'<option value="'.$city->id.'"> '.$city->name.' </option>';
       }
        
    }
    function getStateList(Request $request){
       $cid =  $request->input('pid');
       if($cid == 250){
         $country = City_data::where(array('country_id'=>$cid))->get();  
       }else{
         $country = State::where(array('country_id'=>$cid))->get();  
       }
       
       echo '<option value="">Select City/State</option>';
       foreach($country as $city){
           echo'<option value="'.$city->id.'"> '.$city->name.' </option>';
       }
        
    }
    function getCommunityList(Request $request){
       $cid =  $request->input('pid');
       $country = Community::where('city_id',$cid)->get();
       echo '<option value="">Select</option>';
       foreach($country as $city){
           echo'<option value="'.$city->id.'"> '.$city->name.' </option>';
       }
        
    }
    function getCommunityData(Request $request){
       $cid =  $request->input('pid');
       $country = Community_data::where('city_id',$cid)->get();
       echo '<option value="">Select Community</option>';
       foreach($country as $city){
           echo'<option value="'.$city->id.'"> '.$city->name.' </option>';
       }
    }
    function getSubcommunityData(Request $request){
       $cid =  $request->input('pid');
       $country = Sub_community_data::where('community_id',$cid)->get();
       echo '<option value="">Select Sub Community</option>';
       foreach($country as $city){
           echo'<option value="'.$city->id.'"> '.$city->name.' </option>';
       }
    }
    function getproject_data(Request $request){
       $cid =  $request->input('pid');
       $country = Project_data::where('sub_community_id',$cid)->get();
       if(!$country->isEmpty()){
           echo '<option value="">Select Project</option>';
           foreach($country as $city){
               echo'<option value="'.$city->id.'"> '.$city->name.' </option>';
           }
       }else{
           echo 0;
       }
    }
    function getSubCommunityList(Request $request){
       $cid =  $request->input('pid');
       $country = SubCommunity::where('community_id',$cid)->get();
       echo '<option value="">Select</option>';
       foreach($country as $city){
           echo'<option value="'.$city->id.'"> '.$city->name.' </option>';
       }
        
    }
    function country(Request $request){
        $inputs = $request->all();
        if(isset($inputs['submit'])){
            $country_name = $inputs['country'];
            $country_code = $inputs['country_code'];
            $data = array(
                    'code'  =>  $country_code,
                    'name'  =>  $country_name,
                );
            $insert = Country::insert($data);
            if($insert){
                \Session::flash('flash_message', 'Successfully  inserted');
            }else{
                \Session::flash('flash_message', 'Failed !! Please try');
            }
        }
        $countries = Country::orderBy('id','desc')->get();
        return view('admin.pages.country',compact('countries'));
    }
    public function delete_community($id){
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
        $type = Community::findOrFail($id);         
		$type->delete();
        \Session::flash('flash_message', 'Deleted');
        return redirect()->back();

    }
    public function delete_sub_community($id){
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
    		
        $type = SubCommunity::findOrFail($id);         
		$type->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }
    public function delete_location($id){
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
    		
        $type = Location::findOrFail($id);   
        
        if(file_exists('public/upload/locations/'.$type->img) AND !empty($data->img)){ 
            unlink('public/upload/locations/'.$type->img);
         } 
		$type->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }
    public function delete_city($id){
    	
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
    		
        $type = City::findOrFail($id);   
        
        if(file_exists('public/upload/locations/'.$type->img) AND !empty($data->img)){ 
            unlink('public/upload/locations/'.$type->img);
         } 
		$type->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }
    function changeStatus(Request $request){
       $cid =  $request->input('pid');
       $status =  $request->input('status');
       $type =  $request->input('type');
       $data = array('status' => $status);
       $fdata = array('featured' => $status);
       if($type=='community'){
           $update = Community::where('id', $cid)->update($data);
       }else if($type=='sub_community'){
           $update = SubCommunity::where('id', $cid)->update($data);
       }else if($type=='location'){
           $update = Location::where('id', $cid)->update($data);
       }else if($type=='City'){
           $update = City::where('id', $cid)->update($data);
       }else if($type=='featured'){
           $update = Community::where('id', $cid)->update($fdata);
       }else if($type=='page'){
           $update = webcontrol::where('id', $cid)->update($data);
       }else if($type== 'intdeveloper'){
           $update = Internationaldevelopers::where('id', $cid)->update($data);
       }else if($type=='blog'){
        $update = Blog::where('id', $cid)->update($data);
    }

       
       if($update){
           echo 1;
       }else{
           echo 2;
       }
        
    }
    public function areaslist(){
        $u_type = Auth::User()->usertype;
        if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

           \Session::flash('flash_message', 'Access denied!');

           return redirect('dashboard');                
       }
       $allareas = Areas::orderBy('id','desc')->paginate(10);
       
       if(isset($_GET['keyword'])){
        $allareas = Areas::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(500);
    }

       return view('admin.pages.areas',compact('allareas'));
    }

    public function addeditareas(){ 
        
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
        $areas = Areas::orderBy('id','desc')->get();
          
        return view('admin.pages.addeditareas', compact('areas'));
    }
public function addareas(Request $request){
    $data =  \Input::except(array('_token')) ;
    
    $inputs = $request->all();
    
    $rule=array(
            'image_name' => 'mimes:jpg,jpeg,gif,png' 
                );
    
        $validator = \Validator::make($data,$rule);

    if ($validator->fails()){
        //return redirect()->back()->withErrors($validator->messages());
        return redirect()->back()->withErrors($validator)->withInput();
    } 
      
    if(!empty($inputs['id'])){
       
        $area = Areas::findOrFail($inputs['id']);

    }else{

        $area = new Areas; }

    //Slide image
    $t_user_image = $request->file('t_user_image');
     
    if(!empty($t_user_image)){
        ini_set('memory_limit', '-1');
        if(!empty($lead->imageurl)){
        //\File::delete(public_path() .'/upload/blogs/'.$blog->imageurl.'.jpg');
        //\File::delete(public_path() .'/upload/blogs/'.$blog->imageurl.'full.jpg');
       
        }
        $tmpFilePath = public_path().'/upload/leads/';

        $hardPath =  str_slug($inputs['title'], '-').'-'.md5(time());
        
        $img = Image::make($t_user_image);
        $img->save($tmpFilePath.$hardPath.'.jpg');
         
        $area->imageurl = $hardPath;
         
    }
    $area->title = $inputs['title'];
		$area->slug = $inputs['slug'];
		$area->sub_title = $inputs['heading'];
		$area->name = $inputs['name'];
		$area->city = $inputs['city'];
       $area->developer = $inputs['developer'];
	   $area->Created = $inputs['Created'];
	   $area->Upload = $inputs['Upload'];
		$area->descriptions = addslashes($inputs['descriptions']);		 
		  
		$area->seo_title = (!empty($inputs['seo_title']))? $inputs['seo_title'] : '';		 
		$area->seo_keywork = (!empty($inputs['seo_keywork']))? $inputs['seo_keywork'] : '';		 
		$area->seo_description = (!empty($inputs['seo_description']))? $inputs['seo_description'] : '';
		
	    $area->save();
		
		if(!empty($inputs['id'])){

            \Session::flash('flash_message', 'Changes Saved');

            return \Redirect::back();
        }else{

            \Session::flash('flash_message', 'Added');

            return \Redirect::back();

        }	
    }

    public function areasdelete($id){
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
        $decrypted_id = Crypt::decryptString($id);
        $areas = Areas::findOrFail($decrypted_id);
		$areas->delete();
        \Session::flash('flash_message', 'Deleted');
        return redirect()->back();
    }

    public function editareas(Request $request,$id){
		$decrypted_id = Crypt::decryptString($id);
        $areas = Areas::findOrFail($decrypted_id);
        return view('admin.pages.addeditareas',compact('areas'));
    }
    public function load_more_contacts(Request $request){
		$order_column = $request->input('order_column');
		$order_order = $request->input('order_order');
		$column = $request->input('column');
		$value = $request->input('value');
		$count = $request->input('count');
		$q = ContactUs::where('status', 1);
		if($column !='' && $value !=''){
			$q = $q->where($column, $value);
		}
		$inqs = $q->orderBy($order_column, $order_order)->offset($count)->limit(10)->get();
		echo load_contact_tr($inqs);
	}
	public function contactlist(Request $request){
		$cuid = Str::random(11);
        if(isset($_POST['keyword'])){ 	
		 	$keyword    =   (!empty($_POST['keyword']))? $_POST['keyword'] : '';
		 	$query = ContactUs::SearchByKeywordAdmin($keyword);
    	 	$enquires = $query->paginate(100); 
			$c_enquires = $query->get()->count();
            //
			$b2c = ContactUs::where('type','b2c')->SearchByKeywordAdmin($keyword)->paginate(100);
			$c_b2c = ContactUs::where('type','b2c')->SearchByKeywordAdmin($keyword)->get()->count();
			//
			$b2b = ContactUs::where('type','b2b')->SearchByKeywordAdmin($keyword)->paginate(100);
			$c_b2b = ContactUs::where('type','b2b')->SearchByKeywordAdmin($keyword)->get()->count();
			//
			$agency = ContactUs::where('sub_item_type','Real Estate Agency')->SearchByKeywordAdmin($keyword)->paginate(100);
			$c_agency = ContactUs::where('sub_item_type','Real Estate Agency')->SearchByKeywordAdmin($keyword)->get()->count();
			//
			$developer = ContactUs::where('sub_item_type','Developer')->SearchByKeywordAdmin($keyword)->paginate(100);
			$c_developer = ContactUs::where('sub_item_type','Developer')->SearchByKeywordAdmin($keyword)->get()->count();
			//
			$vendor = ContactUs::where('sub_item_type','Vendor')->SearchByKeywordAdmin($keyword)->paginate(100);
			$c_vendor = ContactUs::where('sub_item_type','Vendor')->SearchByKeywordAdmin($keyword)->get()->count();
			//
			$inbound = ContactUs::where('sub_item_type','Inbound Referral')->SearchByKeywordAdmin($keyword)->paginate(100);
			$c_inbound = ContactUs::where('sub_item_type','Inbound Referral')->SearchByKeywordAdmin($keyword)->get()->count();
			//
			$outbound = ContactUs::where('sub_item_type','Outbound Referral')->SearchByKeywordAdmin($keyword)->paginate(100);
			$c_outbound = ContactUs::where('sub_item_type','Outbound Referral')->SearchByKeywordAdmin($keyword)->get()->count();
        }else{
			$column = 'id';
			$order = 'desc';
			if(!empty($_REQUEST['id'])){
				if($_REQUEST['id'] == 'asc'){
					$column = 'id';
					$order = 'asc';
				}
				if($_REQUEST['id'] == 'desc'){
					$column = 'id';
					$order = 'desc';
				}
			}else if(!empty($_REQUEST['name'])){
				if($_REQUEST['name'] == 'asc'){
					$column = 'name';
					$order = 'asc';
				}
				if($_REQUEST['name'] == 'desc'){
					$column = 'name';
					$order = 'desc';
				}
			}else if(!empty($_REQUEST['phone'])){
				if($_REQUEST['phone'] == 'asc'){
					$column = 'phone';
					$order = 'asc';
				}
				if($_REQUEST['phone'] == 'desc'){
					$column = 'phone';
					$order = 'desc';
				}
			}else if(!empty($_REQUEST['email'])){
				if($_REQUEST['email'] == 'asc'){
					$column = 'email';
					$order = 'asc';
				}
				if($_REQUEST['email'] == 'desc'){
					$column = 'email';
					$order = 'desc';
				}
			}else if(!empty($_REQUEST['created_at'])){
				if($_REQUEST['created_at'] == 'asc'){
					$column = 'created_at';
					$order = 'asc';
				}
				if($_REQUEST['created_at'] == 'desc'){
					$column = 'created_at';
					$order = 'desc';
				}
			}
			
			$enquires = ContactUs::where('status', 1)->orderBy($column, $order)->paginate(10);
			$c_enquires = ContactUs::where('status', 1)->get()->count();
			//
			$b2c = ContactUs::where('status', 1)->where('type','b2c')->orderBy($column, $order)->paginate(10);
			$c_b2c = ContactUs::where('status', 1)->where('type','b2c')->get()->count();
			//
			$b2b = ContactUs::where('status', 1)->where('type','b2b')->orderBy($column, $order)->paginate(10);
			$c_b2b = ContactUs::where('status', 1)->where('type','b2b')->get()->count();
			//
			$agency = ContactUs::where('status', 1)->where('sub_item_type','Real Estate Agency')->orderBy($column, $order)->paginate(10);
			$c_agency = ContactUs::where('status', 1)->where('sub_item_type','Real Estate Agency')->get()->count();
			//
			$developer = ContactUs::where('status', 1)->where('sub_item_type','Developer')->orderBy($column, $order)->paginate(10);
			$c_developer = ContactUs::where('status', 1)->where('sub_item_type','Developer')->get()->count();
			//
			$vendor = ContactUs::where('status', 1)->where('sub_item_type','Vendor')->orderBy($column, $order)->paginate(10);
			$c_vendor = ContactUs::where('status', 1)->where('sub_item_type','Vendor')->get()->count();
			//
			$inbound = ContactUs::where('status', 1)->where('sub_item_type','Inbound Referral')->orderBy($column, $order)->paginate(10);
			$c_inbound = ContactUs::where('status', 1)->where('sub_item_type','Inbound Referral')->get()->count();
			//
			$outbound = ContactUs::where('status', 1)->where('sub_item_type','Outbound Referral')->orderBy($column, $order)->paginate(10);
			$c_outbound = ContactUs::where('status', 1)->where('sub_item_type','Outbound Referral')->get()->count();
        }
		
	if(isset($_POST['show_hide_column'])){
	   $ncols = $request->input('cols');
	   $all_cols = Column_action::where('module_name', 'enquire')->get();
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
		$count_enquires = ContactUs::where('status', 1)->get()->count();
        return view('admin.pages.contacts',compact('enquires', 'count_enquires','c_enquires','b2c','c_b2c','b2b','c_b2b','agency','c_agency','developer','c_developer','vendor','c_vendor','inbound', 'c_inbound', 'outbound', 'c_outbound', 'cuid'));
    }
    public function categorylist(Request $request){
        $u_type = Auth::User()->usertype;
	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('dashboard');
            
        }
        $country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'India'; 
	    $country_id = '250';

        $lifestyles = Lifestyle::where(['country_id'=>$country_id])->get()->count();
        $alllifestyle = Lifestyle::where(['country_id'=>$country_id])->orderBy('id','desc')->paginate(10);

        if(isset($_POST['show_hide_column'])){
			$ncols = $request->input('cols');
			$all_cols = Column_action::where('module_name', 'lifestyles')->get();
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
			$alllifestyle = Lifestyle::where(['country_id'=>$country_id])->SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(500);
		}
        return view('admin.pages.category_list',compact('lifestyles','alllifestyle'));
    }
    public function categorydelete($id){
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
        $decrypted_id = Crypt::decryptString($id);
        $lifestyles = Lifestyle::findOrFail($decrypted_id);
		$lifestyles->delete();
        \Session::flash('flash_message', 'Deleted');
        return redirect()->back();
    }
    public function cat_add(Request $request){
        $u_type = Auth::User()->usertype;
	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('dashboard');
        }
        $country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'India'; 
	    $country_id = '250';
		if($country=='Dubai' || $country==250){
		    $country_id = '250';
		}else if($country=='India' || $country==250){
		    $country_id = '250';
		}
        if($_POST){
            if(!empty($request->input('id'))){
                $decrypted_id = Crypt::decryptString($request->input('id'));
		        $life = Lifestyle::findOrFail($decrypted_id);
            }else{
                $life = new Lifestyle;
            }
            $base_img='';
            if($request->file('base_img')){
                ini_set('memory_limit', '-1');
                $t_user_image1 = $request->file('base_img');
                $tmpFilePath1  = public_path().'/upload/lifestyle/';
                $hardPath1     = 'base_'. md5(time()).'.jpg';
                $img1 = Image::make($t_user_image1);
                $img1->save($tmpFilePath1.$hardPath1);
                $base_img = url('/').'/public/upload/lifestyle/'.$hardPath1;
                $life->base_img = $base_img;
            }
            if($request->file('thumb_img')){
                ini_set('memory_limit', '-1');
                $t_user_image = $request->file('thumb_img');
                $tmpFilePath  = public_path().'/upload/lifestyle/';
                $hardPath     = 'thumb_'. md5(time()).'.jpg';
                $img = Image::make($t_user_image);
                $img->save($tmpFilePath.$hardPath);
                $image_name = url('/').'/public/upload/lifestyle/'.$hardPath;
                $life->thumb_img = $image_name;
            }
            
            $life->country_id = $country_id;
            if(!empty($request->input('name'))){
                $life->name = $request->input('name');
            }
            if(!empty($request->input('title_h1'))){
                $life->title_h1 = $request->input('title_h1');
            }
            if(!empty($request->input('subtitle'))){
                $life->subtitle = $request->input('subtitle');
            }
            if(!empty($request->input('description'))){
                $life->description = $request->input('description');
            }
            if(!empty($request->input('title_meta'))){
                $life->title_meta = $request->input('title_meta');
            }
            if(!empty($request->input('breadcrumb'))){
                $life->breadcrumb = $request->input('breadcrumb');
            }
            if(!empty($request->input('description_meta'))){
                $life->description_meta = $request->input('description_meta');
            }
            if(!empty($request->input('developer_id'))){
                $life->developer_id = $request->input('developer_id');
            }
            $life->save();
            
            \Session::flash('flash_message', 'Successfully Inserted');
            return redirect('admin/contents/category/edit/'.Crypt::encryptString($life->id));
		}
        return view('admin.pages.category_add');
    }
    public function cat_edit(Request $request,$id){
		$decrypted_id = Crypt::decryptString($id);
		$life = Lifestyle::findOrFail($decrypted_id);
        return view('admin.pages.category_add',compact('life'));
    }
    public function lead_comment(Request $request){
        $pro_id = $request->input('pro_id');
        $decrypted_id = Crypt::decryptString($pro_id);
        $comment = $request->input('comment');
        $dc = Lead_comments::where('comment', "'".$comment."'")->where('send_by', Auth::User()->id)->first();
        
        $msg = array();
        if(!empty($comment)){
            if(!empty($dc->comment)){
                if($dc->comment == $comment){
                    $msg['msg'] = 'You had already commented..';    
                }
            }else{
                $data = array(
                'p_id'=> $decrypted_id,
                'send_by' => Auth::User()->id,
                'send_date' => Carbon::now(),
                'comment' => $comment,
                'status' =>1);
                
                $insert_id = Lead_comments::insertGetId($data);
                $com = Lead_comments::where('id', $insert_id)->first();
                $cu = User::where('id', $com->send_by)->first();
                $u_img =(!empty($cu->image_icon))? 'public/upload/members/'.$cu->image_icon.'-s.jpg' : 'public/upload/no-image.png';
                $html ='<div class="col-sm-12 p-0 border-bottom"><div class="col-sm-12 pt-10 p-0"><div class="col-sm-1 p-0"><img class="img-responsive img-circle" src="'.URL::to('/').'/'.$u_img.'" style="height: 40px;"></div><div class="col-sm-11 pr-0"><div class="col-sm-10 p-0"><a href="#" style="" class="disc_user p-0">'.$cu->full_name.'</a><p>'. date("M d", strtotime($com->send_date)).' has commented</p></div></div></div><div class="clearfix"></div><div class="col-sm-11 pull-right pr-0 mb-20"><p>'.$com->comment.'</p></div></div>';
                $msg['html'] = $html;
                $msg['msg'] = 'Comment Inserted Successfully..';
            }
        }else{
            $msg['msg'] = 'please Enter your Comment..';
        }
        return response()->json($msg);
    }
    public function email_to_client(Request $request){
        $inputs = $request->all();
        $name = (!empty($inputs['name']))? $inputs['name'] : '';
        $email = (!empty($inputs['email']))? $inputs['email'] :'';
        $comment = (!empty($inputs['comment']))? $inputs['comment'] :'';
        if(!empty($comment)){
            $data_email = array(
                'name' => $name,
                'message'=>$comment
                );
            $pp_ids = (!empty($email))? $email : '';
            $p_ids = array();
            if (strpos($pp_ids, ',') !== false) {
                $p_ids = explode(",",$pp_ids);
            }else{
               $p_ids[] = $pp_ids; 
            }
            if(!empty($p_ids)){
                /*
                    \Mail::send('emails.emailtoclient', $data_email, function($message) use ($p_ids, $inputs){
                        $message->to($p_ids, getcong('site_name'))
                        ->from(getcong('site_email'), getcong('site_name'))
                        ->subject('Your Property');
        			});
        			*/
        			\Mail::send(array(),array(), function ($message) use ($p_ids, $inputs){
                      $message->to($p_ids, getcong('site_name'))
                        ->from(getcong('site_email'), getcong('site_name'))
                        ->subject('Your Property')
                        ->setBody('Dear '.$inputs['name'].',<br/>'.$inputs['comment'], 'text/html'); // for HTML rich messages
                    });
                    
            }
                
                echo '1';
        }else{
            echo '0';
        }
    }
    public function update_priority(Request $request){
        $u_type = Auth::User()->usertype;
        $inputs = $request->all();
	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('dashboard');
        }
        $decrypted_id = Crypt::decryptString($inputs['id']);
        $contact = ContactUs::findOrFail($decrypted_id);
        if($_POST){
            $column = $inputs['column'];
            $value = $inputs['value'];
            $contact->$column = $value;
            $msg = array();
    	    if($contact->save()){
    	        $cu = User::where('id', Auth::User()->id)->first();
    	         $data = array(
                'p_id'=> $decrypted_id,
                'send_by' => Auth::User()->id,
                'send_date' => Carbon::now(),
                'comment' => $cu->full_name .' updated '.ucwords(str_replace('_', ' ', $column)). ' as '.$value,
                'status' =>1);
                
                $insert_id = Lead_comments::insertGetId($data);
                $com = Lead_comments::where('id', $insert_id)->first();
                $cu = User::where('id', $com->send_by)->first();
                $u_img =(!empty($cu->image_icon))? 'public/upload/members/'.$cu->image_icon.'-s.jpg' : 'public/upload/no-image.png';
                $html ='<div class="col-sm-12 p-0 mb-0"><p class="p-0 m-0"><img class="img-circle" src="'.URL::to('/').'/'.$u_img.'" style="width:22px;height:22px;" /> '.$com->comment.' on '. date("M d", strtotime($com->send_date)).'</p></div>';
                $msg['html'] = $html;
                $msg['msg'] = 'Comment Inserted Successfully..';
    	    }
    	    return response()->json($msg);
        }   
    }
    public function project_lists(){
        $communities = DB::table('project_data as pr')
                ->leftJoin('sub_community_data as scd', 'scd.id', '=', 'pr.sub_community_id')
                ->leftJoin('community_data as cd', 'cd.id', '=', 'scd.community_id')
                ->leftJoin('city_data as city', 'city.id', '=', 'cd.city_id')
                ->select('pr.id as project_id','pr.name as project_name','scd.id as sub_community_id','scd.name as sub_community_name','cd.id as community_id',
                'cd.name as community_name','city.id as city_id', 'city.name as city_name')
                ->get();
        
        return view('admin.pages.project_data_list',compact('communities'));
    }
	public function agency_add(Request $request){
    	$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
        $agency = new Agency;
		$owner_name = (!empty($inputs['owner_name']))? $inputs['owner_name'] : '';
		$office_name = (!empty($inputs['office_name']))? $inputs['office_name'] : '';
		$email = (!empty($inputs['email']))? $inputs['email'] : '';
		$phone = (!empty($inputs['phone']))? $inputs['phone'] : '';
		$orn = (!empty($inputs['orn']))? $inputs['orn'] : '';
		$cuid = (!empty($inputs['cuid']))? $inputs['cuid'] : '';
		
        $agency = Agency::where(['email'=>$email,'owner_name'=>$owner_name])->first();
		if(!empty($agency->cuid)){
			$cuid = $agency->cuid;
		}
		if(empty($agency->id)){
           $agency = new Agency;
		   $agency->cuid = $cuid;
        }
		
		$agency->owner_name = $owner_name;
		$agency->office_name = $office_name;
		$agency->email = $email;
		$agency->phone = $phone;
		$agency->orn = $orn;
		
	    if($agency->save()){
			echo $cuid;
		}else{
			echo $cuid;
		}
    }
	public function get_agent_by_contactid($id){
    	$agets = Agent::where('cuid', $id)->get();
		$html='';
		foreach($agets as $agent){
			$first_name = (!empty($agent->first_name))? $agent->first_name : '';
			$last_name = (!empty($agent->last_name))? $agent->last_name : '';
			$email = (!empty($agent->email))? $agent->email : '';
			$mobile = (!empty($agent->mobile))? $agent->mobile : '';
			$orn_number = (!empty($agent->orn_number))? $agent->orn_number : '';
			$language = (!empty($agent->language))? $agent->language : '';
			$html .='<div class="agent_item pt-16 pl-16 pr-16 m-0"><div class="fs-14 lh-20 fw-500 c-10 pb-12">';
			$html .= '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#EBE9FE"/><path d="M11.9998 12C13.8408 12 15.3332 10.5077 15.3332 8.66671C15.3332 6.82576 13.8408 5.33337 11.9998 5.33337C10.1589 5.33337 8.6665 6.82576 8.6665 8.66671C8.6665 10.5077 10.1589 12 11.9998 12Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.8065 14.4933L14.4465 16.8534C14.3532 16.9467 14.2665 17.12 14.2465 17.2467L14.1199 18.1467C14.0732 18.4733 14.2999 18.7 14.6265 18.6533L15.5265 18.5267C15.6532 18.5067 15.8332 18.42 15.9199 18.3267L18.2799 15.9667C18.6865 15.56 18.8799 15.0867 18.2799 14.4867C17.6865 13.8933 17.2132 14.0867 16.8065 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.4668 14.8334C16.6668 15.5534 17.2268 16.1134 17.9468 16.3134" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
			$html .= '&nbsp; '.ucfirst($first_name).' '.ucfirst($last_name).'</div><div class="row bb-1 pb-9 m-0 g-0"><div class="col-6 pr-8">';
			$html .= input_text("First Name","first_name[]","First Name", $first_name, "", "required");
			$html .= input_text("Email","email[]","jon@xyz.com",$email,"arrow_right", "required");
			$html .= input_select("ORN Number","orn_number[]",$orn_number,array("322232322"=>"322232322","322232323"=>"322232323"));
			$html .= '</div><div class="col-6">';
			$html .= input_text("Last name","last_name[]","Last name", $last_name, "", "required");
			$html .= input_text("Mobile","mobile[]","Mobile",$mobile,"arrow_right", "required");
			$html .= input_select("Languages","language[]",$language,array('english'=>'English', 'hindi'=>'Hindi'));
			$html .= '</div></div></div>';
		}
		$html .='';
		echo $html;
    }
	public function agent_add(Request $request){
    	$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		$search = (!empty($inputs['search']))? $inputs['search'] : array();
		
		$name 			= (!empty($inputs['name']))? $inputs['name'] : '';
		$nationality 	= (!empty($inputs['nationality']))? $inputs['nationality'] : '';
		$orn 			= (!empty($inputs['orn']))? $inputs['orn'] : '';
		$brn 			= (!empty($inputs['brn']))? $inputs['brn'] : '';
		$mobile 		= (!empty($inputs['mobile']))? $inputs['mobile'] : '';
		
		$designation 	= (!empty($inputs['designation']))? $inputs['designation'] : '';
		$languages 		= (!empty($inputs['languages']))? $inputs['languages'] : '';
		$aos 			= (!empty($inputs['aos']))? $inputs['aos'] : '';
		$company 		= (!empty($inputs['company']))? $inputs['company'] : '';
		$email 			= (!empty($inputs['email']))? $inputs['email'] : '';
		
		$cuid = (!empty($inputs['cuid']))? $inputs['cuid'] : '';
		$res = array();
		
		if((empty($search)) && ($name !='')){
			foreach($name as $key => $val){
				$name 			= (!empty($val))? $val : '';
				$nationality 	= (!empty($nationality[$key]))? $nationality[$key] : '';
				$orn 			= (!empty($orn[$key]))? $orn[$key] : '';
				$brn 			= (!empty($brn[$key]))? $brn[$key] : '';
				$mo 			= (!empty($mobile[$key]))? $mobile[$key] : '';
				$designation	= (!empty($designation[$key]))? $designation[$key] : '';
				$lang = (!empty($languages[$key]))? $languages[$key] : 'Arabic';
				$aos = (!empty($aos[$key]))? $aos[$key] : '';
				$company = (!empty($company[$key]))? $company[$key] : '';
				$el = (!empty($email[$key]))? $email[$key] : '';
				
				//, 'mobile'=>$mo
				$where_arr = array('email'=>$el);
				$inse_updt = array('cuid'=>$cuid,'name'=>$name,'nationality'=>$nationality,'orn'=>$orn,'brn'=>$brn,
				'mobile'=>$mo,'designation'=>$designation,'languages'=>$lang,'aos'=>$aos,'company'=>$company,'email'=>$el);
				if($user=Agent::updateOrCreate($where_arr,$inse_updt)){
					$res[] = 1;
					$search[] = $user->id;
				}else{
					$res[] = 2;
				}
			}
		}
		$connected_agents = '';
		if(!empty($search)){
			$connected_agents= implode(',',$search);
		}
		$html = '<div class="row m-0 g-0"><div class="col-12 pb-12 pt-16 pl-16 pr-16">';
		$agets = Agent::whereIn('id', $search)->orderBy('id', 'desc')->get();
		foreach($agets as $agent){
			$name = (!empty($agent->name))? $agent->name : '';
			$last_name = (!empty($agent->last_name))? $agent->last_name : '';
			$email = (!empty($agent->email))? $agent->email : '';
			$mobile = (!empty($agent->mobile))? $agent->mobile : '';
			$html .='<div class="bor-8 b-1-e4 p-16 list-inline w-100 mb-4" id="ac_'.$agent->id.'">
				<div class="list-inline-item pr-8">
					<span class="br-200 bg-d1 fw-500 fs-16 lh-24 c-15 text-center pt-7 pb-7 pl-1 pr-1 w-100 mw-38 mh-38">'.strtoupper(substr($name, 0,1)).'</span>
				</div>
				<div class="list-inline-item">
					<div class="lh-19 fw-500 fs-13 c-10 w-100">'.ucfirst($name) .'</div>
					<span class="pr-20">
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M14.6668 3.99996C14.6668 3.26663 14.0668 2.66663 13.3335 2.66663H2.66683C1.9335 2.66663 1.3335 3.26663 1.3335 3.99996M14.6668 3.99996V12C14.6668 12.7333 14.0668 13.3333 13.3335 13.3333H2.66683C1.9335 13.3333 1.3335 12.7333 1.3335 12V3.99996M14.6668 3.99996L8.00016 8.66663L1.3335 3.99996" stroke="#667085" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg><a class="link fs-12 c-00 lh-18 fw-400 pl-6 pr-20" href="mailto:'.$email.'">'.$email.'</a>
					</span>
					<span>
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M14.6463 12.22C14.6463 12.46 14.593 12.7067 14.4797 12.9467C14.3663 13.1867 14.2197 13.4134 14.0263 13.6267C13.6997 13.9867 13.3397 14.2467 12.933 14.4134C12.533 14.58 12.0997 14.6667 11.633 14.6667C10.953 14.6667 10.2263 14.5067 9.45967 14.18C8.69301 13.8534 7.92634 13.4134 7.16634 12.86C6.39967 12.3 5.67301 11.68 4.97967 10.9934C4.29301 10.3 3.67301 9.57337 3.11967 8.81337C2.57301 8.05337 2.13301 7.29337 1.81301 6.54004C1.49301 5.78004 1.33301 5.05337 1.33301 4.36004C1.33301 3.90671 1.41301 3.47337 1.57301 3.07337C1.73301 2.66671 1.98634 2.29337 2.33967 1.96004C2.76634 1.54004 3.23301 1.33337 3.72634 1.33337C3.91301 1.33337 4.09967 1.37337 4.26634 1.45337C4.43967 1.53337 4.59301 1.65337 4.71301 1.82671L6.25967 4.00671C6.37967 4.17337 6.46634 4.32671 6.52634 4.47337C6.58634 4.61337 6.61967 4.75337 6.61967 4.88004C6.61967 5.04004 6.57301 5.20004 6.47967 5.35337C6.39301 5.50671 6.26634 5.66671 6.10634 5.82671L5.59967 6.35337C5.52634 6.42671 5.49301 6.51337 5.49301 6.62004C5.49301 6.67337 5.49967 6.72004 5.51301 6.77337C5.53301 6.82671 5.55301 6.86671 5.56634 6.90671C5.68634 7.12671 5.89301 7.41337 6.18634 7.76004C6.48634 8.10671 6.80634 8.46004 7.15301 8.81337C7.51301 9.16671 7.85967 9.49337 8.21301 9.79337C8.55967 10.0867 8.84634 10.2867 9.07301 10.4067C9.10634 10.42 9.14634 10.44 9.19301 10.46C9.24634 10.48 9.29967 10.4867 9.35967 10.4867C9.47301 10.4867 9.55967 10.4467 9.63301 10.3734L10.1397 9.87337C10.3063 9.70671 10.4663 9.58004 10.6197 9.50004C10.773 9.40671 10.9263 9.36004 11.093 9.36004C11.2197 9.36004 11.353 9.38671 11.4997 9.44671C11.6463 9.50671 11.7997 9.59337 11.9663 9.70671L14.173 11.2734C14.3463 11.3934 14.4663 11.5334 14.5397 11.7C14.6063 11.8667 14.6463 12.0334 14.6463 12.22Z" stroke="#667085" stroke-width="1.2" stroke-miterlimit="10"/>
						</svg><a class="link fs-12 c-00 lh-18 fw-400 pl-6 pr-20" href="tel:'.$mobile.'">'.$mobile.'</a>
					</span>
				</div>
				<div class="list-inline-item pull-right">
					<a href="javascript:void(0)" class="link cl_id" data-id="'.$agent->id.'">
						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect x="0.5" y="0.5" width="27" height="27" rx="3.5" fill="white"/><path d="M18 10L10 18M10 10L18 18" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
						<rect x="0.5" y="0.5" width="27" height="27" rx="3.5" stroke="#D0D5DD"/>
						</svg>
					</a>
				</div>
			</div>';
		}
		$html .='</div></div><input name="connected_agents" id="connected_agents" type="hidden" value="'.$connected_agents.'" />';
		echo $html;
    }
	public function add_contact(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		$cuid = (!empty($inputs['cuid']))? $inputs['cuid'] : Str::random(11);
		$item_type = (!empty($inputs['item_type']))? $inputs['item_type'] : '';
		$sub_item_type = (!empty($inputs['sub_item_type']))? $inputs['sub_item_type'] : '';
		$type = (!empty($inputs['type']))? $inputs['type'] : '';
		$represent_type = (!empty($inputs['represent_type']))? $inputs['represent_type'] : '';
		$individualid = (!empty($inputs['individualid']))? $inputs['individualid'] : '';
		$developerid = (!empty($inputs['developerid']))? $inputs['developerid'] : '';
		$compnayid = (!empty($inputs['compnayid']))? $inputs['compnayid'] : '';
		$connected_agent = (!empty($inputs['connected_agent']))? $inputs['connected_agent'] : '';
		$connected_agency = (!empty($inputs['connected_agency']))? $inputs['connected_agency'] : '';
		$connected_employee = (!empty($inputs['connected_employee']))? $inputs['connected_employee'] : '';
		
		$first_name = (!empty($inputs['first_name']))? $inputs['first_name'] : '';
		$last_name = (!empty($inputs['last_name']))? $inputs['last_name'] : '';
		$salutaion = (!empty($inputs['salutaion']))? $inputs['salutaion'] : '';
		$company = (!empty($inputs['company']))? $inputs['company'] : '';
		$phone = (!empty($inputs['phone']))? implode(',',$inputs['phone']) : '';
		$email = (!empty($inputs['email']))? implode(',',$inputs['email']) : '';
		$sharing_with =(!empty($inputs['sharing_with']))? implode(',',$inputs['sharing_with']) : '';
		$third_party_client_name = (!empty($inputs['third_party_client_name']))? $inputs['third_party_client_name'] : '';
		$third_party_client_commission = (!empty($inputs['third_party_client_commission']))? $inputs['third_party_client_commission'] : '';
		$third_party_client_email = (!empty($inputs['third_party_client_email']))? $inputs['third_party_client_email'] : '';
		$third_party_client_mobile = (!empty($inputs['third_party_client_mobile']))? $inputs['third_party_client_mobile'] : '';
		
		$job_role = (!empty($inputs['job_role']))? $inputs['job_role'] : '';
		$nationality = (!empty($inputs['nationality']))? $inputs['nationality'] : '';
		$linkedin = (!empty($inputs['linkedin']))? $inputs['linkedin'] : '';
		$contact_type = (!empty($inputs['contact_type']))? $inputs['contact_type'] : '';
		$contact = ContactUs::where('email',$email)->orWhere('phone',$phone)->orWhere('cuid',$cuid)->first();
		if(empty($contact->cuid)){
			$contact = new ContactUs;
		}
		if(!empty($contact->cuid)){
			$cuid = $contact->cuid;
		}else{
			$cuid = $cuid;
		}
		$contact->cuid			= $cuid;
		$contact->name          = $first_name.' '.$last_name;
		$contact->first_name    = $first_name;
		$contact->last_name     = $last_name;
		$contact->salutaion     = $salutaion;
		$contact->company       = $company;
		$contact->email         = $email;
		$contact->phone         = $phone;
		$contact->contact_type  = $contact_type;
		$contact->nationality   = $nationality;
		$contact->linkedin      = $linkedin;
		$contact->job_role      = $job_role;
		$contact->item_type     = $item_type;
		$contact->sub_item_type = $sub_item_type;
		$contact->type      	= $type;
		$contact->represent_type      	= $represent_type;
		$contact->individualid  = $individualid;
		$contact->developerid   = $developerid;
		$contact->compnayid     = $compnayid;
		$contact->connected_agent= $connected_agent;
		$contact->connected_agency= $connected_agency;
		$contact->connected_employee= $connected_employee;
		$contact->sharing_with  = $sharing_with;
		
		$contact->third_party_client_name       = $third_party_client_name;
		$contact->third_party_client_commission       = $third_party_client_commission;
		$contact->third_party_client_email      = $third_party_client_email;
		$contact->third_party_client_mobile     = $third_party_client_mobile;
		if($contact->save()){
			echo $contact->id;
		}else{
			echo $contact->id;
		}
	}
	public function update_contact(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		$first_name = (!empty($inputs['first_name']))? $inputs['first_name'] : '';
		$cell_status = (!empty($inputs['cell_status']))? $inputs['cell_status'] : '';
		$phone = (!empty($inputs['phone']))? implode(',',$inputs['phone']) : '';
		$contact_type = (!empty($inputs['contact_type']))? $inputs['contact_type'] : '';
		$landline_number = (!empty($inputs['landline_number']))? $inputs['landline_number'] : '';
		$marketing = (!empty($inputs['marketing']))? $inputs['marketing'] : '';
		$verified = (!empty($inputs['verified']))? implode(",", $inputs['verified']) : '';
		$last_name = (!empty($inputs['last_name']))? $inputs['last_name'] : '';
		$email_status = (!empty($inputs['email_status']))? $inputs['email_status'] : '';
		$email = (!empty($inputs['email']))? implode(',',$inputs['email']) : '';
		$linkedin = (!empty($inputs['linkedin']))? $inputs['linkedin'] : '';
		$brn_number = (!empty($inputs['brn_number']))? $inputs['brn_number'] : '';
		$mortgage = (!empty($inputs['mortgage']))? $inputs['mortgage'] : '';
		$last_activity_logged = (!empty($inputs['last_activity_logged']))? $inputs['last_activity_logged'] : '';
		if(!empty($inputs['id'])){
            $contact = ContactUs::findOrFail($inputs['id']);
			$contact->name          = $first_name.' '.$last_name;
			$contact->first_name    = $first_name;
			$contact->cell_status	= $cell_status;
			$contact->phone         = $phone;
			$contact->contact_type  = $contact_type;
			$contact->landline  	= $landline_number;
			$contact->drip_marketing= $marketing;
			$contact->verified  	= $verified;
			$contact->last_name     = $last_name;
			$contact->email_status  = $email_status;
			$contact->email        	= $email;
			$contact->linkedin       = $linkedin;
			$contact->brn_number   = $brn_number;
			$contact->mortgage      = $mortgage;
			$contact->last_activity_logged      = $last_activity_logged;
			$contact->save();
		}
	}
	public function add_documents(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		$contact_id = (!empty($inputs['contact_id']))? $inputs['contact_id'] : '';
		$user_id = (!empty($inputs['user_id']))? $inputs['user_id'] : '';
		$project_id = (!empty($inputs['project_id']))? $inputs['project_id'] : '';
		$doc_type = (!empty($inputs['doc_type']))? $inputs['doc_type'] : '';
		
		$track_id_number = (!empty($inputs['track_id_number']))? $inputs['track_id_number'] : '';
		$track_expiry_date = (!empty($inputs['track_expiry_date']))? $inputs['track_expiry_date'] : '';
		$passport_id_number = (!empty($inputs['passport_id_number']))? $inputs['passport_id_number'] : '';
		$passport_expiry_date = (!empty($inputs['passport_expiry_date']))? $inputs['passport_expiry_date'] : '';
		$visa_id_number = (!empty($inputs['visa_id_number']))? $inputs['visa_id_number'] : '';
		$visa_expiry_date = (!empty($inputs['visa_expiry_date']))? $inputs['visa_expiry_date'] : '';
		$id_number = (!empty($inputs['id_number']))? $inputs['id_number'] : '';
		$expiry_date = (!empty($inputs['expiry_date']))? $inputs['expiry_date'] : '';
		
		$track_attachment 	 = (!empty($request->file('track_attachment')))? 	$request->file('track_attachment') 	  : '';
		$passport_attachment = (!empty($request->file('passport_attachment')))? $request->file('passport_attachment') : '';
		$visa_attachment 	 = (!empty($request->file('visa_attachment')))? 	$request->file('visa_attachment') 	  : '';
		$attachment 		 = (!empty($request->file('attachment')))? 			$request->file('attachment') 		  : '';
		
		$idno = '';$expd = '';$attach='';
		
		if($track_id_number !=''){ 		$idno = $track_id_number; 		}
		if($passport_id_number !=''){ 	$idno = $passport_id_number; 	}
		if($visa_id_number !=''){ 		$idno = $visa_id_number; 		}
		if($id_number !=''){ 			$idno = $id_number; 			}
		
		if($track_expiry_date !=''){ 	$expd = $track_expiry_date; 	}
		if($passport_expiry_date !=''){ $expd = $passport_expiry_date;  }
		if($visa_expiry_date !=''){ 	$expd = $visa_expiry_date; 		}
		if($expiry_date !=''){ 			$expd = $expiry_date; 			}
		
		if($track_attachment !=''){ 	$attach = $track_attachment; 	}
		if($passport_attachment !=''){  $attach = $passport_attachment; }
		if($visa_attachment !=''){ 	    $attach = $visa_attachment; 	}
		if($attachment !=''){ 			$attach = $attachment; 			}
		if(!empty($contact_id)){
			$c_documents = Contact_documents::where(['contact_id'=>$contact_id, 'doc_type'=> $doc_type])->first();
		}
		if(!empty($user_id)){
			$c_documents = Contact_documents::where(['user_id'=>$user_id, 'doc_type'=> $doc_type])->first();
		}
		if(!empty($c_documents->id)){       
            $docs = Contact_documents::findOrFail($c_documents->id);	
		}else{
			$docs = new Contact_documents;
		}
		
		if($contact_id !=''){ $docs->contact_id = $contact_id; }
		if($user_id !=''){ $docs->user_id = $user_id; }
		if($project_id !=''){ $docs->project_id = $project_id; }
		if($doc_type !=''){   $docs->doc_type   = $doc_type;   }
		if($idno !=''){ 	  $docs->id_number  = $idno;       }
		if($expd !=''){ 	  $docs->expiry_date= $expd;       }

		if($attach !=''){
			ini_set('memory_limit', '-1');
			$tmpFilePath = public_path().'/upload/documents/';
			$hardPath =  $attach->getClientOriginalName();
			if(!file_exists($tmpFilePath.''.$hardPath)){
				$img = Image::make($attach);
				$img->save($tmpFilePath.$hardPath);
				$docs->attachment = $hardPath;
			}
		}
		$docs->save();
		
		\Session::flash('flash_message', 'Document has been uploaded successfully..');
        return redirect()->back();
	}

    public function change_status(Request $request){
		$pids =  $request->input('pids');
         if(!empty($request->input('pids'))){
           $lifestyles = new Lifestyle;
            if(!empty($request->input('status'))){
                if($lifestyles->whereIn('id',$request->input('pids'))->update(['status'=>$request->input('status')])){
                    echo 1;
                }else{
                    echo 0;
                }
            }else if(!empty($request->input('agent_id'))){
                if($lifestyles->whereIn('id',$request->input('pids'))->update(['agent_id'=>$request->input('agent_id')])){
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

 public function delete_item(Request $request){
    if(!empty($request->input('pids'))){
       $type = (!empty($request->input('ptype')))? $request->input('ptype') : '';
       if(!empty($request->input('ptype'))){
           $lifestyles = ($type== 'lifestyles')? new Lifestyle : new Properties;
           $dir = ($type == 'lifestyles')? 'lifestyles' : 'properties';
           $ptype = ($type == 'lifestyles')? 'lifestyle' : 'property';
           foreach($lifestyles->whereIn('id',$request->input('pids'))->get() as $item){
               $id = $item->id;
               if(!empty($item->thumb_img)){
                   if(file_exists(public_path() .'/upload/'.$dir.'/'.$item->thumb_img)){
                       \File::delete(public_path() .'/upload/'.$dir.'/'.$item->thumb_img);
                   }
                   $fimg = str_replace('.jpg', '_l.jpg',$item->thumb_img);
                   if(file_exists(public_path() .'/upload/'.$dir.'/'.$fimg)){
                       \File::delete(public_path() .'/upload/'.$dir.'/'.$fimg);
                   }
               }
               name::where('property_id', $id)->where('type', $ptype)->delete();
          developer_id::where('p_id', $id)->where('type', $ptype)->delete();
          publish_date::where('property_id', $id)->where('type', $ptype)->delete();
            //    Facilities::where('property_id', $id)->where('type', $ptype)->delete();
               if($type == 'lifestyles'){
                   Units::where('module_id', $id)->where('type', $ptype)->delete();
               }
               $lifestyles->where('id', $id)->delete();
           }
       }  }else{
        echo 0;
    }
    
}
public function template(Request $request){ 
        $u_type = Auth::User()->usertype;
     	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('dashboard');
        }
		$inputs = $request->all();
        if($_POST){
            if(!empty($request->input('id'))){
                $decrypted_id = Crypt::decryptString($request->input('id'));
		        $templates = Template::findOrFail($decrypted_id);
            }else{
                $templates = new Template;
            }
            if(!empty($request->input('sub_title'))){
                $templates->sub_title = $request->input('sub_title');
            }
            if(!empty($request->input('title'))){
                $templates->title = $request->input('title');
            }
            if(!empty($request->input('location_name'))){
                $templates->location_name = $request->input('location_name');
            }
			if(!empty($request->input('developer'))){
                $templates->developer = $request->input('developer');
            }
            if(!empty($request->input('price_start'))){
                $templates->price_start = $request->input('price_start');
            }
            if(!empty($request->input('price_end'))){
                $templates->price_end = $request->input('price_end');
            }
            if(!empty($request->input('unit'))){
                $templates->unit = $request->input('unit');
            }
			if(!empty($request->input('type'))){
                $templates->type = $request->input('type');
            }
			if(!empty($request->input('size_start'))){
                $templates->size_start = $request->input('size_start');
            }
			if(!empty($request->input('size_end'))){
                $templates->size_end = $request->input('size_end');
            }
			if(!empty($request->input('contact_link'))){
                $templates->contact_link = $request->input('contact_link');
            }
			if(!empty($request->input('description'))){
                $templates->description = $request->input('description');
            }
			if(!empty($request->input('beds'))){
                $templates->beds = $request->input('beds');
            }
			if(!empty($request->input('size'))){
                $templates->size = $request->input('size');
            }
			if(!empty($request->input('price'))){
                $templates->price = $request->input('price');
            }
			if(!empty($request->input('project_link'))){
                $templates->project_link = $request->input('project_link');
            }
			if(!empty($request->input('amenities'))){
                $templates->amenities = $request->input('amenities');
            }
            $templates->save();
            
            \Session::flash('flash_message', 'Successfully Inserted');
            return redirect('admin/template');
		}		
        return view('admin.pages.template');
    }
}
