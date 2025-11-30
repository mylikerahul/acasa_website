<?php
namespace App\Http\Controllers\Admin;
use Auth;
use App\Models\Column_action;
use App\Models\User;
use App\Models\Internationaldevelopers;
use App\Models\Properties;
use App\Models\Projects;

use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;


class IntdeveloperController extends MainAdminController{
    public function __construct(){
		 $this->middleware('auth');
		 parent::__construct();
         
    }
    public function developerlist(Request $request){ 
        $u_type = Auth::User()->usertype;
	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('dashboard');                
        }
    	$alldeveloper = Internationaldevelopers::orderBy('id','desc')->paginate(50);
    	$inactivs = Internationaldevelopers::where('status', 0)->orderBy('id','desc')->get();
		$allusers = Internationaldevelopers::get()->count();
        
		if(isset($_POST['show_hide_column'])){
			$ncols = $request->input('cols');
			$all_cols = Column_action::where('module_name', 'int_developer')->get();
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
			$alldeveloper = Internationaldevelopers::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(50);
		}
		return view('admin.pages.intdevelopers',compact('alldeveloper','allusers','inactivs'));
    } 


    public function addeditdeveloper(){
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');           
        }
          
        //return view('admin.pages.intaddeditdevelopers');
        return view('admin.pages.add_edit_int_developers');
        
    }
    
    public function addnew(Request $request){ 
    	
    	$data =  \Input::except(array('_token')) ;
	    
	    $inputs = $request->all();

	    $rule=array('name' => 'required');
	    
	   	 $validator = \Validator::make($data,$rule);
 
        if ($validator->fails()){
                return redirect()->back()->withErrors($validator)->withInput();
        } 
	      
		if(!empty($inputs['id'])){
            $testimonial = Internationaldevelopers::findOrFail($inputs['id']);

        }else{
            $testimonial = new Internationaldevelopers;

        }
		//Slide image
		$t_user_image = $request->file('t_user_image');
		 
        if($t_user_image){
            $path = public_path() .'/upload/developers/'.$testimonial->t_user_image.'.webp';
            if(file_exists($path)){
                \File::delete($path);	   
            }
            $tmpFilePath = public_path() .'/upload/developers/';
            $hardPath =  str_slug($inputs['name'], '-').'-'.md5(time());			
            $img = Image::make($t_user_image);
            $img->fit(200, 200)->save($tmpFilePath.$hardPath.'.webp');             
            $testimonial->image = $hardPath;
             
        }
		    $testimonial->name = $inputs['name'];
		    $testimonial->year_established = $inputs['year_established'];
		    $testimonial->country = $inputs['country'];
		    $testimonial->website = $inputs['website'];
		    $testimonial->responsible_agent = $inputs['responsible_agent'];
            $testimonial->ceo_name = $inputs['ceo_name'];
            $testimonial->email = $inputs['email'];
            $testimonial->mobile = $inputs['mobile'];
            //$testimonial->total_project = $inputs['total_project'];
            //$testimonial->total_project_withus = $inputs['total_project_withus'];
            //$testimonial->total_url = $inputs['total_url'];  
		    $testimonial->address = (!empty($inputs['address']))? addslashes($inputs['address']) : '';	
		    $testimonial->informations = addslashes($inputs['informations']);  
		    $testimonial->address = (!empty($inputs['address']))? addslashes($inputs['address']) :'';
		    ///seo
            $testimonial->seo_title = (!empty($inputs['seo_title']))? $inputs['seo_title'] : '';
            $testimonial->seo_slug = (!empty($inputs['seo_slug']))? $inputs['seo_slug'] : '';
            $testimonial->seo_keywork = (!empty($inputs['seo_keywork']))? $inputs['seo_keywork'] : '';
            $testimonial->seo_description = (!empty($inputs['seo_description']))? $inputs['seo_description'] : '';
            
	    $testimonial->save();
		if(!empty($inputs['id'])){
            \Session::flash('flash_message', 'Changes Saved');
            return \Redirect::back();
        }else{
            \Session::flash('flash_message', 'Added');
            return \Redirect::back();
        }
    }     
    
    public function editdeveloper($id){     
    	$u_type = Auth::User()->usertype;
    	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');            
        }
        
        if(!empty($_COOKIE['country'])){
            $country_for =  $_COOKIE['country']; 
        }else{
            $country_for = 250;  
        }
        
        $decrypted_id = Crypt::decryptString($id);
        $testimonial = Internationaldevelopers::findOrFail($decrypted_id);  
        $propertieslist = Projects::where('developer_id', $decrypted_id)->orderBy('id', 'desc')->paginate(10);
        $project_count = Projects::where('developer_id', $decrypted_id)->get()->count();
        $propertieslist2 = Properties::where('developer_id', $decrypted_id)->orderBy('id','desc')->paginate(10);
        $propertycount = Properties::where('developer_id', $decrypted_id)->get()->count();
        return view('admin.pages.add_edit_int_developers',compact('testimonial', 'propertieslist','propertieslist2','project_count','propertycount'));
        
    }	 
    
    public function delete($id){
    	
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');            
        }
    	
        $decrypted_id = Crypt::decryptString($id);
        $devloper = Internationaldevelopers::findOrFail($decrypted_id);        
		\File::delete(public_path() .'/upload/developes/'.$devloper->image.'.jpg');	 
		$devloper->delete();		
        \Session::flash('flash_message', 'Deleted');
        return redirect()->back();

    }


}
