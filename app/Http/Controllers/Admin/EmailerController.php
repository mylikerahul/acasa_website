<?php
namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;
use App\Emailer;
use App\Models\Projects;
use App\Models\ContactUs;
use App\Models\Column_action;
use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class EmailerController extends MainAdminController
{

	public function __construct()
    {
		 $this->middleware('auth');	
		
		 parent::__construct();
         
    }
    public function emailerlist(Request $request){  
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

                \Session::flash('flash_message', 'Access denied!');

                return redirect('dashboard');                
            }
		$emailer = Emailer::orderBy('id','desc')->paginate(10);
		
		$allemailer = Emailer::orderBy('id','desc')->get()->count();
		

		if(isset($_POST['show_hide_column'])){
			$ncols = $request->input('cols');
			$all_cols = Column_action::where('module_name', 'emailer')->get();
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
			$emailer = Emailer::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(10);
		}
		$get_project_data = Projects::all();
		$get_contact = ContactUs::all();
        return view('admin.pages.emailer',compact('emailer','allemailer','get_project_data','get_contact'));
    }

	public function emailerdelete($id)
    {
    	
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
    	
        $decrypted_id = Crypt::decryptString($id);

        $emailer = Emailer::findOrFail($decrypted_id);
        
		\File::delete(public_path() .'/upload/testimonial/'.$emailer->t_user_image.'.jpg');
		 
		$emailer->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }

	public function addeditemailer()    { 
        
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
		$email =   Emailer::orderBy('id','desc')->get();
		$get_project_data = Projects::all();
		$get_contact = ContactUs::all();
		
  return view('admin.pages.addeditemailer' ,compact('email','get_project_data','get_contact'));
    }

	public function addnew(Request $request){ 
    	
    	$data =  \Input::except(array('_token')) ;
	    
	    $inputs = $request->all();
	    
	    $rule=array(
	        //    'image_name' => 'mimes:jpg,jpeg,gif,png' 
		   		 );
	    
	   	 $validator = \Validator::make($data,$rule);
 
        if ($validator->fails()){
            //return redirect()->back()->withErrors($validator->messages());
            return redirect()->back()->withErrors($validator)->withInput();
        } 
	      
		if(!empty($inputs['id'])){
           
            $email = Emailer::findOrFail($inputs['id']);

        }else{

            $email = new Emailer;

        }
		
		 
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
             
            $email->imageurl = $hardPath;
             
        }
		 
		$email->project_id = $inputs['project_id'];
		$email->contact_date = $inputs['contact_date'];
       $email->contact = $inputs['contact'];
	   $email->message = $inputs['message'];
	   $email->template = $inputs['template'];

		
	    $email->save();
		
		if(!empty($inputs['id'])){

            \Session::flash('flash_message', 'Changes Saved');

            return \Redirect::back();
        }else{

            \Session::flash('flash_message', 'Added');

            return \Redirect::back();

        }		     
        
         
    } 

	public function editemailer($id)    
    {     
    	  $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }		
    	  $decrypted_id = Crypt::decryptString($id);
		  

          $email = Emailer::findOrFail($decrypted_id);
		//   $email =   Emailer::orderBy('id','desc')->get();
		  $get_project_data = Projects::all();
		  $get_contact = ContactUs::all();
		  
	return view('admin.pages.addeditemailer' ,compact('email','get_project_data','get_contact'));
        
    }

}