<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;
use App\Models\Properties;
use App\Models\Projects;
use App\Models\Community;
use App\Models\Enquire;
use App\Models\Partners;
use App\Models\Subscriber;
use App\Models\Testimonials;
use App\Models\Category;
use App\Models\Blog;
use App\Models\ContactUs;
use App\Models\Notice;
use App\Models\Task;
use App\Models\Location;
use App\Models\Leads;
use App\Models\Deals;
use App\Models\Agent;
use App\Models\Lifestyle;
use App\Models\Jobs;
use App\Models\Webcontrol;
use App\Http\Requests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class DashboardController extends MainAdminController
{
	public function __construct()
    {
		 $this->middleware('auth');	
         
    }
    public function index(){
            $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
	            \Session::flash('flash_message', 'Access denied!');
                return redirect('dashboard');
	        }
			$properties_count = Properties::count();
			$projects_count = Projects::count();
			$pending_properties_count = Properties::where('status', '0')->count();
	    	$publish_properties = Properties::where('status', 1)->count();
	    	$featured_properties = Properties::where('featured_property', '1')->count(); 
	    	$inquiries = Enquire::count();
	    	
	    	$users = User::count();
			$User =User::all();
	    	
	    	$testimonials = Testimonials::count();
	    	
	    	$subscriber = Subscriber::count();
			
	    	$partners = Partners::count();
	    	$category = Category::count();
	    	$leads = Leads::count();
	    	$blog = Blog::count();
            $contacts = ContactUs::count();
	    	$location = Community::count();
	    	$webcontrol = Webcontrol::count();
	    	$deals = Deals::count();
	    	$lifestyles = Lifestyle::count();
	    	$jobs = Jobs::count();
	    	$agents = Agent::count();
	    	//$agents = User::where('usertype', 'agents')->count();
			$project_monthly= array();
			$notice = Notice::all();
			$task = Task::all();
			

			// $task = Task::where('Commission', 'like', '%Mat%')->first();

// $task->posts->each(function($post) {
//     echo $post->comment;
// });

		/*	
		 echo "<pre>";
		 $month = array();
		 foreach(Projects::select(DB::raw('Date(StartDate) as date'), DB::raw('count(*) as Views'))
        ->groupBy(DB::raw('Date(StartDate)'))
        ->orderBy(DB::raw('Date(StartDate)'))
        ->get() as $m){
		     $month[] = $m->date;
		     //print_r($m);
		 }
		 
		 print_r($month);
    	die();
    	*/
        return view('admin.pages.dashboard',compact('contacts','task','notice','project_monthly','jobs','lifestyles','User','agents','projects_count','properties_count','publish_properties','pending_properties_count','featured_properties','inquiries','users','testimonials','subscriber','partners','category', 'leads','blog','deals','location', 'webcontrol','agents'));
    }

public function editnotice($id){     
    	  $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }		
    	  $decrypted_id = Crypt::decryptString($id);
		  
          $Notices = Notice::findOrFail($decrypted_id);
		  
           
	return view('admin.pages.dashboard',compact('Notices'));
        
    }

public function noticedelete($id)
    {
    	
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
    	
        $decrypted_id = Crypt::decryptString($id);

        $notices = Notice::findOrFail($decrypted_id);
        
		\File::delete(public_path() .'/upload/testimonial/'.$notices->t_user_image.'.jpg');
		 
		$notices->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }

	public function addnotice(Request $request){ 
    	
    	$data =  \Input::except(array('_token')) ;
	    
	    $inputs = $request->all();
	    
	    $rule=array(
	
		        'image_name' => 'mimes:jpg,jpeg,gif,png' 
		   		 );
	    
	   	 $validator = \Validator::make($data,$rule);
 
        if ($validator->fails()){
          
            return redirect()->back()->withErrors($validator)->withInput();
        } 
	      
		if(!empty($inputs['id'])){
           
            $notice = Notice::findOrFail($inputs['id']);

        }else{

            $notice = new Notice;

        }
		
	//Slide image
		$t_user_image = $request->file('t_user_image');
		 
        if(!empty($t_user_image)){
            ini_set('memory_limit', '-1');
            if(!empty($lead->imageurl)){
         }
            $tmpFilePath = public_path().'/upload/notice/';

            $hardPath =  str_slug($inputs['title'], '-').'-'.md5(time());
			
            $img = Image::make($t_user_image);
            $img->save($tmpFilePath.$hardPath.'.jpg');
             
            $notice->imageurl = $hardPath;
             
        }
		
		$notice->Headings = $inputs['Headings'];
		$notice->assign = $inputs['assign'];
		$notice->date = $inputs['date'];
       $notice->Description = addslashes($inputs['Description']);	

		
	    $notice->save();
		
		if(!empty($inputs['id'])){

            \Session::flash('flash_message', 'Changes Saved');

            return \Redirect::back();
        }else{

            \Session::flash('flash_message', 'Added');

            return \Redirect::back();

        }		     
        
         
    } 

	public function addnew(Request $request){ 
    	
    	$data =  \Input::except(array('_token')) ;
	    
	    $inputs = $request->all();
	    
	    $rule=array(
		      'image_name' => 'mimes:jpg,jpeg,gif,png' 
		   		 );
	    
	   	 $validator = \Validator::make($data,$rule);
 
        if ($validator->fails()){
          
            return redirect()->back()->withErrors($validator)->withInput();
        } 
	      
		if(!empty($inputs['id'])){
           
            $task = Task::findOrFail($inputs['id']);

        }else{

            $task = new Task;

        }
		
		 
		//Slide image
		$t_user_image = $request->file('t_user_image');
		 
        if(!empty($t_user_image)){
            ini_set('memory_limit', '-1');
            if(!empty($lead->imageurl)){
           }
            $tmpFilePath = public_path().'/upload/task/';

            $hardPath =  str_slug($inputs['title'], '-').'-'.md5(time());
			
            $img = Image::make($t_user_image);
            $img->save($tmpFilePath.$hardPath.'.jpg');
             
            $task->imageurl = $hardPath;
             
        }
		
		$task->Commission = $inputs['Commission'];
		$task->date = $inputs['date'];
		$task->assign = $inputs['assign'];
		$task->save();
		
		if(!empty($inputs['id'])){

            \Session::flash('flash_message', 'Changes Saved');

            return \Redirect::back();
        }else{

            \Session::flash('flash_message', 'Added');

            return \Redirect::back();

        }		     
        
         
    } 
	

	public function edittask($id){    
    $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }		
    	  $decrypted_id = Crypt::decryptString($id);
		  
          $tasks = Task::findOrFail($decrypted_id);
		  
           
	return view('admin.pages.dashboard',compact('tasks'));
        
    }


	public function delete($id)
    {
    	
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
    	
        $decrypted_id = Crypt::decryptString($id);

        $task = Task::findOrFail($decrypted_id);
        
		\File::delete(public_path() .'/upload/testimonial/'.$task->t_user_image.'.jpg');
		 
		$task->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }
	 
    	
}
