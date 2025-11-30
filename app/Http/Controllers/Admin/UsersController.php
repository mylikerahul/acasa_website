<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;
use App\Models\Column_action;
use App\Models\Country;
use App\Models\Properties;
use App\Models\PropertyGallery;
use App\Models\Enquire;
use App\Models\Target;
use Carbon\Carbon;
use App\Http\Requests;
use App\Models\User_documents;
use App\Models\Contact_documents;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class UsersController extends MainAdminController{
	public function __construct(){
		 $this->middleware('auth');	
		 parent::__construct();
    }
    public function userslist(Request $request){
		$ic = 10;
		if(!empty($_POST['p_limit'])){
			$ic = (!empty($_POST['p_limit']))? $_POST['p_limit'] : 10;
		}
		$allusers = User::orderBy('id', 'desc')->paginate($ic);
		
        // if(isset($_POST['serach'])){
		//  	$keyword    =   (!empty($_POST['keyword']))? $_POST['keyword'] : '';
		//  	$query = User::SearchByKeywordAdmin($keyword);
			
		// 	$allusers =$query->paginate($ic);
		// 	$u_type=  $query->get()->count();
        // }else{
		// 	$allusers = User::orderBy('id', 'desc')->paginate($ic);
		// 	$u_type   = User::get()->count();
        // }
		if(isset($_POST['show_hide_column'])){
			$ncols = $request->input('cols');
			$all_cols = Column_action::where('module_name', 'users')->get();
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
			$allusers = User::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(500);
		}

		return view('admin.pages.users',compact('allusers'));
    }
    
	public function addeditUser(){
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
		$user = User::orderBy('id','desc')->get();
        return view('admin.pages.addeditUser' ,compact('user'));
    }

    public function addnew(Request $request){ 
    	$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
	    $selects = $request->all();
	    $rule=array('image_name' => 'mimes:jpg,jpeg,gif,png|size:2048');
	    
	   	$validator = \Validator::make($data,$rule);
        if ($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        } 
		if(!empty($inputs['id'])){
            $user = User::findOrFail($inputs['id']);
        }else{
            $user = new User;
        }
		$name = (!empty($inputs['full_name']))? $inputs['full_name'] : '';
		if(empty($name)){
			$fname = (!empty($inputs['first_name']))? $inputs['first_name'] : '';
			$lname = (!empty($inputs['last_name']))? $inputs['last_name'] : '';
			$name = $fname .'_'.$lname;
		}
		//User image
		$user_image = $request->file('image_icon');
        if(!empty($user_image)){
            \File::delete(public_path() .'/upload/members/'.$user->image_icon.'-b.jpg');
		    \File::delete(public_path() .'/upload/members/'.$user->image_icon.'-s.jpg');            
		    $tmpFilePath = public_path() .'/upload/members/';            
		    $hardPath =  str_slug($name, '-').'-'.md5(time());            
		    $img = Image::make($user_image);            
		    $img->fit(450, 450)->save($tmpFilePath.$hardPath.'-b.jpg');            
		    $img->fit(350, 350)->save($tmpFilePath.$hardPath. '-s.jpg');            
		    $user->image_icon = $hardPath;           
        }else{
			$user->first_name = (!empty($inputs['first_name']))? $inputs['first_name'] : '';
			$user->last_name = (!empty($inputs['last_name']))? $inputs['last_name'] : '';
			$user->marketing_name = (!empty($inputs['marketing_name']))? $inputs['marketing_name'] : '';
			$user->full_name = (!empty($inputs['full_name']))? $inputs['full_name'] : '';
			$user->mobile_phone = (!empty($inputs['mobile_phone']))? $inputs['mobile_phone'] : '';
			$user->email = (!empty($inputs['email']))? $inputs['email'] : '';
			$user->dob = (!empty($inputs['dob']))? $inputs['dob'] : '';
			$user->website = (!empty($inputs['website']))? $inputs['website'] : '';
			$user->instagram = (!empty($inputs['instagram']))? $inputs['instagram'] : '';
			$user->linkedin = (!empty($inputs['linkedin']))? $inputs['linkedin'] : '';
			$user->facebook = (!empty($inputs['facebook']))? $inputs['facebook'] : '';
			$user->twitter = (!empty($inputs['twitter']))? $inputs['twitter'] : '';
			$user->gplus = (!empty($inputs['gplus']))? $inputs['gplus'] : '';
			$user->about = (!empty($inputs['about']))? $inputs['about'] : '';
			$user->other_email = (!empty($inputs['other_email']))? $inputs['other_email'] : '';
			$user->contact_type = (!empty($inputs['contact_type']))? $inputs['contact_type'] : '';
			$user->phone = (!empty($inputs['phone']))? $inputs['phone'] : '';
			$user->licence = (!empty($inputs['licence']))? $inputs['licence'] : '';
			$user->usertype = (!empty($inputs['usertype']))? $selects['usertype'] : '';
			$user->recruiting = (!empty($inputs['recruiting']))? $selects['recruiting'] : '';
			$user->department = (!empty($inputs['department']))? $inputs['department'] : '';
			$user->basic_commision = (!empty($inputs['basic_commision']))? $inputs['basic_commision'] : '';
			$user->over_target_commission = (!empty($inputs['over_target_commission']))? $inputs['over_target_commission'] : '';
			$user->joining_date = (!empty($inputs['joining_date']))? $inputs['joining_date'] : '';
			$user->leaving_date = (!empty($inputs['leaving_date']))? $inputs['leaving_date'] : '';
			$user->length_of_service = (!empty($inputs['length_of_service']))? $inputs['length_of_service'] : '';
			$user->nationality = (!empty($inputs['nationality']))? $selects['nationality'] : '';
			$user->marital_status = (!empty($inputs['marital_status']))? $selects['marital_status'] : '';
			$user->originality = (!empty($inputs['originality']))? $selects['originality'] : '';
			$user->languages = (!empty($inputs['languages']))? $selects['languages'] : '';
			$password= (!empty($inputs['password']))? $inputs['password'] : 123456;
			$user->password= bcrypt($password);
		}
	    $user->save();
		
		if(!empty($inputs['id'])){
            \Session::flash('flash_message', 'Changes Saved');
            return \Redirect::back();
        }else{
            \Session::flash('flash_message', 'Added');
			$uid = Crypt::encryptString($user->id);
            return redirect('admin/users/adduser/'.$uid);
        }
    }     
    public function editUser($id){     
    	  $u_type = Auth::User()->usertype;
			if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
				\Session::flash('flash_message', 'Access denied!');
				return redirect('admin/dashboard');
			}		
    	  $decrypted_id = Crypt::decryptString($id);

          $user = User::findOrFail($decrypted_id);
          $countrylist = Country::where('status',1)->orderBy('id','asc')->get();	
        
          return view('admin.pages.addeditUser',compact('user','countrylist'));
        
    }
	function changeStatus(Request $request){
        $cid =  $request->input('pid');
        $status =  $request->input('status');
        $type =  $request->input('type');
        $data = array('status' => $status);
        $fdata = array('featured' => $status);
        if($type=='user'){
            $update = User::where('id', $cid)->update($data);
        }
        if($update){
            echo 1;
        }else{
            echo 2;
        }
       }
    public function delete($id){
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
        $decrypted_id = Crypt::decryptString($id);	
        if($decrypted_id!=1){
            $property_list = Properties::where('user_id',$decrypted_id)->get();
            /*foreach ($property_list as $property_data)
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
            }*/
            $user = User::findOrFail($decrypted_id);
            \File::delete(public_path() .'/upload/members/'.$user->image_icon.'-b.jpg');
            \File::delete(public_path() .'/upload/members/'.$user->image_icon.'-s.jpg');
            $user->delete();
        }else{
            \Session::flash('flash_message', 'Access denied!');
             return redirect()->back();
        }
        \Session::flash('flash_message', 'Deleted');
        return redirect()->back();
    }
    public function delete_item(Request $request){
         if(!empty($request->input('pids'))){
             print_r($request->input('pids'));
             die();
            foreach(User::whereIn('id',$request->input('pids'))->get() as $item){
                $id = $item->id;
                if(!empty($item->image_icon)){
                    if(file_exists(public_path() .'/upload/members/'.$user->image_icon.'-b.jpg')){
                        \File::delete(public_path() .'/upload/members/'.$user->image_icon.'-b.jpg');
                    }
                    if(file_exists(public_path() .'/upload/members/'.$user->image_icon.'-s.jpg')){
                        \File::delete(public_path() .'/upload/members/'.$user->image_icon.'-s.jpg');
                    }
                }
                User::where('id', $id)->delete();
            }
            echo 1;
         }else{
            echo 0;
         }
    }
	public function update_bio(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		$about = (!empty($inputs['about']))? $inputs['about'] : '';
		if(User::where('id', $inputs['id'])->update(['about' => $about])){
			echo '1';
		}else{
			echo '0';
		}
		
	}
 
public function update_information(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
        $first_name2= (!empty($inputs['first_name2']))? $inputs['first_name2'] : '';
		$last_name2= (!empty($inputs['last_name2']))? $inputs['last_name2'] : '';
        $mobile_phone2 = (!empty($inputs['mobile_phone2']))? $inputs['mobile_phone2'] : '';
	    $other_email = (!empty($inputs['other_email']))? $inputs['other_email'] : '';
        $contact_type= (!empty($inputs['contact_type']))? $inputs['contact_type'] : '';
        $instagram= (!empty($inputs['instagram']))? $inputs['instagram'] : '';
	    $facebook= (!empty($inputs['facebook']))? $inputs['facebook'] : '';
        $linkedin= (!empty($inputs['linkedin']))? $inputs['linkedin'] : '';
        $phone = (!empty($inputs['phone']))? $inputs['phone'] : '';
        $licence= (!empty($inputs['licence']))? $inputs['licence'] : '';
       
		if(User::where('id', $inputs['id'])->update([
		'first_name' => $first_name2,
		'last_name' => $last_name2,
		'mobile_phone' => $mobile_phone2,
		'other_email' => $other_email,
		'contact_type' => $contact_type,
		'instagram' => $instagram,
		'facebook' => $facebook,
		'linkedin' => $linkedin,
		'phone' => $phone,
		'licence' => $licence
		])){
			echo '1';
		}else{
			echo '0';
		}
	}

public function update_work(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
	    $selects = $request->all();

		$usertype= (!empty($selects['usertype']))? $selects['usertype'] : '';
		$recruiting= (!empty($selects['recruiting']))? $selects['recruiting'] : '';
		$department= (!empty($inputs['department']))? $inputs['department'] : '';
		$other_email= (!empty($inputs['other_email']))? $inputs['other_email'] : '';
		$basic_commision= (!empty($inputs['basic_commision']))? $inputs['basic_commision'] : '';
		$over_target_commission= (!empty($inputs['over_target_commission']))? $inputs['over_target_commission'] : '';
		$joining_date= (!empty($inputs['joining_date']))? $inputs['joining_date'] : '';
		$leaving_date= (!empty($inputs['leaving_date']))? $inputs['leaving_date'] : '';
		$length_of_service= (!empty($inputs['length_of_service']))? $inputs['length_of_service'] : '';
		
		if(User::where('id', $inputs['id'])->update([
		'usertype' => $usertype,
		'department' => $department,
		'other_email' => $other_email,
		'basic_commision' => $basic_commision,
		'over_target_commission' => $over_target_commission,
		'joining_date' => $joining_date,
		'leaving_date' => $leaving_date,
		'length_of_service' => $length_of_service
		])){
			echo '1';
		}else{
			echo '0';
		}
		if(User::where('id', $selects['id'])->update([
		'usertype' => $usertype,
		'recruiting' => $recruiting
		])){
			echo '1';
		}else{
			echo '0';
		}
		
	}

	public function update_personal(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		$first_name= (!empty($inputs['first_name']))? $inputs['first_name'] : '';
		$last_name= (!empty($inputs['last_name']))? $inputs['last_name'] : '';
		$marketing_name= (!empty($inputs['marketing_name']))? $inputs['marketing_name'] : '';
		$full_legal_name= (!empty($inputs['full_legal_name']))? $inputs['full_legal_name'] : '';
		$mobile_phone = (!empty($inputs['mobile_phone']))? $inputs['mobile_phone'] : '';
		$password= (!empty($inputs['password']))? $inputs['password'] : '';
		$email = (!empty($inputs['email']))? $inputs['email'] : '';
		$dob = (!empty($inputs['dob']))? $inputs['dob'] : '';
		$website= (!empty($inputs['website']))? $inputs['website'] : '';
		$instagram= (!empty($inputs['instagram']))? $inputs['instagram'] : '';
		$linkedin= (!empty($inputs['linkedin']))? $inputs['linkedin'] : '';
		$facebook= (!empty($inputs['facebook']))? $inputs['facebook'] : '';
		$twitter= (!empty($inputs['twitter']))? $inputs['twitter'] : '';
		$gplus= (!empty($inputs['gplus']))? $inputs['gplus'] : '';
		
		if(User::where('id', $inputs['id'])->update([
		'first_name' => $first_name,
		'last_name' => $last_name,
		'marketing_name' => $marketing_name,
		'full_legal_name' => $full_legal_name,
		'mobile_phone' => $mobile_phone,
		'password' => $password,
		'email' => $email,
		'dob' => $dob,
		'website' => $website,
		'instagram' => $instagram,
		'linkedin' => $linkedin,
		'facebook' => $facebook,
		'twitter' => $twitter,
		'gplus' => $gplus
		])){
			echo '1';
		}else{
			echo '0';
		}
		
	}
	public function add_update($user_id, $year, $key, $val){
		$item = Target::where(['user_id'=>$user_id, 'year'=>$year, 'key' => $key])->first();
		if(!empty($item->id)){
			Target::where('id', $item->id)->update(['value'=>$val]);
		}else{
			Target::insert(['user_id'=>$user_id, 'year'=>$year, 'key' => $key, 'value'=>$val]);
		}
	}
	public function add_update_target(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();

		$year	= (!empty($inputs['target_year']))? $inputs['target_year'] : '';
		$user_id	= (!empty($inputs['user_id']))? $inputs['user_id'] : '';
		
		$jan_listing	= (!empty($inputs['jan_listing']))? $inputs['jan_listing'] : '';
		$jan_leads		= (!empty($inputs['jan_leads']))? $inputs['jan_leads'] : '';
		$jan_viewings	= (!empty($inputs['jan_viewings']))? $inputs['jan_viewings'] : '';
		$jan_transaction= (!empty($inputs['jan_transaction']))? $inputs['jan_transaction'] : '';
		
		$this->add_update($user_id, $year, 'jan_listing', $jan_listing);
		$this->add_update($user_id, $year, 'jan_leads', $jan_leads);
		$this->add_update($user_id, $year, 'jan_viewings', $jan_viewings);
		$this->add_update($user_id, $year, 'jan_transaction', $jan_transaction);
		
		$feb_listing	= (!empty($inputs['feb_listing']))? $inputs['feb_listing'] : '';
		$feb_leads		= (!empty($inputs['feb_leads']))? $inputs['feb_leads'] : '';
		$feb_viewings	= (!empty($inputs['feb_viewings']))? $inputs['feb_viewings'] : '';
		$feb_transaction= (!empty($inputs['feb_transaction']))? $inputs['feb_transaction'] : '';
		
		$this->add_update($user_id, $year, 'feb_listing', $feb_listing);
		$this->add_update($user_id, $year, 'feb_leads', $feb_leads);
		$this->add_update($user_id, $year, 'feb_viewings', $feb_viewings);
		$this->add_update($user_id, $year, 'feb_transaction', $feb_transaction);
		
		$mar_listing	= (!empty($inputs['mar_listing']))? $inputs['mar_listing'] : '';
		$mar_leads		= (!empty($inputs['mar_leads']))? $inputs['mar_leads'] : '';
		$mar_viewings	= (!empty($inputs['mar_viewings']))? $inputs['mar_viewings'] : '';
		$mar_transaction= (!empty($inputs['mar_transaction']))? $inputs['mar_transaction'] : '';
				
		$this->add_update($user_id, $year, 'mar_listing', $mar_listing);
		$this->add_update($user_id, $year, 'mar_leads', $mar_leads);
		$this->add_update($user_id, $year, 'mar_viewings', $mar_viewings);
		$this->add_update($user_id, $year, 'mar_transaction', $mar_transaction);
		
		$apr_listing	= (!empty($inputs['apr_listing']))? $inputs['apr_listing'] : '';
		$apr_leads		= (!empty($inputs['apr_leads']))? $inputs['apr_leads'] : '';
		$apr_viewings	= (!empty($inputs['apr_viewings']))? $inputs['apr_viewings'] : '';
		$apr_transaction= (!empty($inputs['apr_transaction']))? $inputs['apr_transaction'] : '';
						
		$this->add_update($user_id, $year, 'apr_listing', $apr_listing);
		$this->add_update($user_id, $year, 'apr_leads', $apr_leads);
		$this->add_update($user_id, $year, 'apr_viewings', $apr_viewings);
		$this->add_update($user_id, $year, 'apr_transaction', $apr_transaction);
		
		$may_listing	= (!empty($inputs['may_listing']))? $inputs['may_listing'] : '';
		$may_leads		= (!empty($inputs['may_leads']))? $inputs['may_leads'] : '';
		$may_viewings	= (!empty($inputs['may_viewings']))? $inputs['may_viewings'] : '';
		$may_transaction= (!empty($inputs['may_transaction']))? $inputs['may_transaction'] : '';
						
		$this->add_update($user_id, $year, 'may_listing', $may_listing);
		$this->add_update($user_id, $year, 'may_leads', $may_leads);
		$this->add_update($user_id, $year, 'may_viewings', $may_viewings);
		$this->add_update($user_id, $year, 'may_transaction', $may_transaction);
		
		$jun_listing	= (!empty($inputs['jun_listing']))? $inputs['jun_listing'] : '';
		$jun_leads		= (!empty($inputs['jun_leads']))? $inputs['jun_leads'] : '';
		$jun_viewings	= (!empty($inputs['jun_viewings']))? $inputs['jun_viewings'] : '';
		$jun_transaction= (!empty($inputs['jun_transaction']))? $inputs['jun_transaction'] : '';
						
		$this->add_update($user_id, $year, 'jun_listing', $jun_listing);
		$this->add_update($user_id, $year, 'jun_leads', $jun_leads);
		$this->add_update($user_id, $year, 'jun_viewings', $jun_viewings);
		$this->add_update($user_id, $year, 'jun_transaction', $jun_transaction);
		
		$jul_listing	= (!empty($inputs['jul_listing']))? $inputs['jul_listing'] : '';
		$jul_leads		= (!empty($inputs['jul_leads']))? $inputs['jul_leads'] : '';
		$jul_viewings	= (!empty($inputs['jul_viewings']))? $inputs['jul_viewings'] : '';
		$jul_transaction= (!empty($inputs['jul_transaction']))? $inputs['jul_transaction'] : '';
						
		$this->add_update($user_id, $year, 'jul_listing', $jul_listing);
		$this->add_update($user_id, $year, 'jul_leads', $jul_leads);
		$this->add_update($user_id, $year, 'jul_viewings', $jul_viewings);
		$this->add_update($user_id, $year, 'jul_transaction', $jul_transaction);
		
		$aug_listing	= (!empty($inputs['aug_listing']))? $inputs['aug_listing'] : '';
		$aug_leads		= (!empty($inputs['aug_leads']))? $inputs['aug_leads'] : '';
		$aug_viewings	= (!empty($inputs['aug_viewings']))? $inputs['aug_viewings'] : '';
		$aug_transaction= (!empty($inputs['aug_transaction']))? $inputs['aug_transaction'] : '';
						
		$this->add_update($user_id, $year, 'aug_listing', $aug_listing);
		$this->add_update($user_id, $year, 'aug_leads', $aug_leads);
		$this->add_update($user_id, $year, 'aug_viewings', $aug_viewings);
		$this->add_update($user_id, $year, 'aug_transaction', $aug_transaction);
		
		$sep_listing	= (!empty($inputs['sep_listing']))? $inputs['sep_listing'] : '';
		$sep_leads		= (!empty($inputs['sep_leads']))? $inputs['sep_leads'] : '';
		$sep_viewings	= (!empty($inputs['sep_viewings']))? $inputs['sep_viewings'] : '';
		$sep_transaction= (!empty($inputs['sep_transaction']))? $inputs['sep_transaction'] : '';
					
		$this->add_update($user_id, $year, 'sep_listing', $sep_listing);
		$this->add_update($user_id, $year, 'sep_leads', $sep_leads);
		$this->add_update($user_id, $year, 'sep_viewings', $sep_viewings);
		$this->add_update($user_id, $year, 'sep_transaction', $sep_transaction);
		
		$oct_listing	= (!empty($inputs['oct_listing']))? $inputs['oct_listing'] : '';
		$oct_leads		= (!empty($inputs['oct_leads']))? $inputs['oct_leads'] : '';
		$oct_viewings	= (!empty($inputs['oct_viewings']))? $inputs['oct_viewings'] : '';
		$oct_transaction= (!empty($inputs['oct_transaction']))? $inputs['oct_transaction'] : '';
					
		$this->add_update($user_id, $year, 'oct_listing', $sep_listing);
		$this->add_update($user_id, $year, 'oct_leads', $oct_leads);
		$this->add_update($user_id, $year, 'oct_viewings', $oct_viewings);
		$this->add_update($user_id, $year, 'oct_transaction', $oct_transaction);
		
		$nov_listing	= (!empty($inputs['nov_listing']))? $inputs['nov_listing'] : '';
		$nov_leads		= (!empty($inputs['nov_leads']))? $inputs['nov_leads'] : '';
		$nov_viewings	= (!empty($inputs['nov_viewings']))? $inputs['nov_viewings'] : '';
		$nov_transaction= (!empty($inputs['nov_transaction']))? $inputs['nov_transaction'] : '';
					
		$this->add_update($user_id, $year, 'nov_listing', $nov_listing);
		$this->add_update($user_id, $year, 'nov_leads', $nov_leads);
		$this->add_update($user_id, $year, 'nov_viewings', $nov_viewings);
		$this->add_update($user_id, $year, 'nov_transaction', $nov_transaction);
		
		$dec_listing	= (!empty($inputs['dec_listing']))? $inputs['dec_listing'] : '';
		$dec_leads		= (!empty($inputs['dec_leads']))? $inputs['dec_leads'] : '';
		$dec_viewings	= (!empty($inputs['dec_viewings']))? $inputs['dec_viewings'] : '';
		$dec_transaction= (!empty($inputs['dec_transaction']))? $inputs['dec_transaction'] : '';
					
		$this->add_update($user_id, $year, 'dec_listing', $dec_listing);
		$this->add_update($user_id, $year, 'dec_leads', $dec_leads);
		$this->add_update($user_id, $year, 'dec_viewings', $dec_viewings);
		$this->add_update($user_id, $year, 'dec_transaction', $dec_transaction);
		
	}
	public function update_conf(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $selects = $request->all();

		$nationality = (!empty($selects['nationality']))? $selects['nationality'] : '';
		$marital_status= (!empty($selects['marital_status']))? $selects['marital_status'] : '';
		$originality = (!empty($selects['originality']))? $selects['originality'] : '';
		$languages = (!empty($selects['languages']))? $selects['languages'] : '';
	
		if(User::where('id', $selects['id'])->update([ 'nationality' => $nationality,'marital_status' => $marital_status,'originality' => $originality,'languages' => $languages])){
			echo '1';
		}else{
			echo '0';
		}
		
	}

 // public function expired()
    // {
    //     $user =User::create();
    //     $password_changed_at = new User(($user->password_changed_at) ? $user->password_changed_at : $user->created_at);

    //     if (User::now()->diffInDays($password_changed_at) >= 90) {
    //         return redirect()->route('admin.pages.passwordexpired');
    //     }
    //  else{
    //     return view('logged in');
    //  }
    // }
}
