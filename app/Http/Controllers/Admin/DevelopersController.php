<?php
namespace App\Http\Controllers\Admin;
use Auth;
use App\Models\User;
use App\Models\Column_action;
use App\Models\Developers;
use App\Models\Properties;
use App\Models\Projects;
use App\Models\Enquire;
use App\Models\ContactUs;
use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\URL;
class DevelopersController extends MainAdminController{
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
    	$alldeveloper = Developers::orderBy('id','desc')->paginate(50);
    	$inactivedeveloper = Developers::where('status', 0)->orderBy('id','desc')->get();
    	$allusers = Developers::orderBy('id','desc')->get()->count();
        
		  if(isset($_POST['show_hide_column'])){
			$ncols = $request->input('cols');
			$all_cols = Column_action::where('module_name', 'indian_developer')->get();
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
			$alldeveloper = Developers::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(500);
		}
		return view('admin.pages.developers',compact('alldeveloper', 'allusers', 'inactivedeveloper'));
    }
	
     public function addeditdeveloper(){ 
        //echo "sdsda"; die;
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');           
        }
        return view('admin.pages.addeditdevelopers');
    }
    public function addnew(Request $request){
    	$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
	    $rule=array('name' => 'required');
	   	 $validator = \Validator::make($data,$rule);
        if ($validator->fails()){
                //return redirect()->back()->withErrors($validator->messages());
                return redirect()->back()->withErrors($validator)->withInput();
        }
		if(!empty($inputs['id'])){
            $testimonial = Developers::findOrFail($inputs['id']);
        }else{
            $testimonial = new Developers;
        }
		//Slide image
		$t_user_image = $request->file('t_user_image');
        if($t_user_image){
            $path = public_path() .'/upload/developers/'.$testimonial->t_user_image.'.jpg';
            if(file_exists($path)){
            \File::delete($path);	   
            }
            $tmpFilePath = public_path() .'/upload/developers/';
            $hardPath =  str_slug($inputs['name'], '-').'-'.md5(time());			
            $img = Image::make($t_user_image);
            $img->fit(200, 200)->save($tmpFilePath.$hardPath.'.jpg');             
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
            
		    $testimonial->informations = addslashes($inputs['informations']);        
            $testimonial->address = (!empty($inputs['address']))? addslashes($inputs['address']) :'';	
            $testimonial->seo_title = $inputs['seo_title'];
            $testimonial->seo_keywork = $inputs['seo_keywork'];
            $testimonial->seo_description = $inputs['seo_description'];
            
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
    	  $decrypted_id = Crypt::decryptString($id);
          $testimonial = Developers::findOrFail($decrypted_id);  
          $propertieslist = Projects::where('developer_id', $decrypted_id)->orderBy('id', 'desc')->get();
        $propertieslist2 = Properties::where('developer_id', $decrypted_id)->orderBy('id','desc')->get();
          return view('admin.pages.addeditdevelopers',compact('testimonial', 'propertieslist','propertieslist2'));
    }
    public function delete($id){
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');            
        }
    	
        $decrypted_id = Crypt::decryptString($id);
        $devloper = Developers::findOrFail($decrypted_id);        
		\File::delete(public_path() .'/upload/developes/'.$devloper->image.'.jpg');	 
		$devloper->delete();		
        \Session::flash('flash_message', 'Deleted');
        return redirect()->back();
    }
    public function update_status(Request $request){
         if(!empty($request->input('pid'))){
            $type = (!empty($request->input('type')))? $request->input('type') : '';
            if($type == 'developer'){
                    Developers::where('id',$request->input('pid'))->update(['status'=>$request->input('status')]);
                    echo 'success';
                
            }elseif($type == 'contact'){
                ContactUs::where('id',$request->input('pid'))->update(['status'=>$request->input('status')]);
                echo 'success';
            }else{
                echo 'fail';
            }
         }else{
             echo 'fail';
         }
    }
}