<?php
namespace App\Http\Controllers\Admin;
use Auth;
use App\Models\User;
use App\Models\Column_action;
use App\Models\Properties;
use App\Models\Agent;
use App\Models\PropertyGallery;
use App\Models\Enquire;

use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class AgentController extends MainAdminController
{
    public function __construct()
    {
		 $this->middleware('auth');	
		
		 parent::__construct();
         
    }
	
	public function agentslist(Request $request){
        $u_type = Auth::User()->usertype;
    	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
		$ic = 10;
		if(!empty($_POST['p_limit'])){
			$ic = (!empty($_POST['p_limit']))? $_POST['p_limit'] : 10;
		}
        $allagent = Agent::orderBy('id','desc')->paginate($ic);
    	$agents = Agent::orderBy('id','desc')->get()->count();
        if(isset($_POST['show_hide_column'])){
			$ncols = $request->input('cols');
			$all_cols = Column_action::where('module_name', 'agents')->get();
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
			$allagent = Agent::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate($ic);
		}
		return view('admin.pages.agents',compact('allagent', 'agents'));
	}

	public function editagent($id)    
    {     
    	  $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }		
    	  $decrypted_id = Crypt::decryptString($id);
		  

          $agents = Agent::findOrFail($decrypted_id);
           
          return view('admin.pages.addeditagents',compact('agents'));
        
    }

	public function agentdelete($id)
    {
    	
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
    	
        $decrypted_id = Crypt::decryptString($id);

        $agents = Agent::findOrFail($decrypted_id);
        
		\File::delete(public_path() .'/upload/testimonial/'.$agents->t_user_image.'.jpg');
		 
		$agents->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }

	public function addeditagents()    { 
        
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
		$agent = Agent::orderBy('id','desc')->get();
          
        return view('admin.pages.addeditagents' ,compact('agent'));
    }
    
    public function status($id){ 	
    	$decrypted_id = Crypt::decryptString($id);

        $agent = Agent::findOrFail($decrypted_id);
       
       	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
       
		if($agent->status==1)
		{
			$agent->status='0';		 
	   		$agent->save();
	   		
	   		\Session::flash('flash_message', 'Unpublished');
		}
		else
		{
			$agent->status='1';		 
	   		$agent->save();
	   		
	   		\Session::flash('flash_message', 'Published');
		}
		 
        return redirect()->back();

    }

	public function addnew(Request $request){ 
    	
    	$data =  \Input::except(array('_token')) ;
	    
	    $inputs = $request->all();
	    
	    $rule=array(
		        'title' => 'required',
		        'slug' => 'required',
		        // 'writer'=>'required',
				'first_name' => 'required',
				'last_name' => 'required',
				'orn_number' => 'required',
				'email' => 'required',
				'mobile' => 'required',
				'languages' => 'required',
			
				'heading' => 'required',
		        'image_name' => 'mimes:jpg,jpeg,gif,png' 
		   		 );
	    
	   	 $validator = \Validator::make($data,$rule);
 
        if ($validator->fails()){
            //return redirect()->back()->withErrors($validator->messages());
            return redirect()->back()->withErrors($validator)->withInput();
        } 
	      
		if(!empty($inputs['id'])){
           
            $agent = Agent::findOrFail($inputs['id']);

        }else{

            $agent = new Agent;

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
             
            $agent->imageurl = $hardPath;
             
        }
		 
		 
		$agent->title = $inputs['title'];
		$agent->slug = $inputs['slug'];
		$agent->sub_title = $inputs['heading'];
		$agent->first_name = $inputs['first_name'];
		$agent->email = $inputs['email'];
       $agent->mobile = $inputs['mobile'];
	   $agent->last_name = $inputs['last_name'];
	   $agent->orn_number = $inputs['orn_number'];
	   $agent->languages = $inputs['languages'];
		$agent->descriptions = addslashes($inputs['descriptions']);		 
		  
		$agent->seo_title = (!empty($inputs['seo_title']))? $inputs['seo_title'] : '';		 
		$agent->seo_keywork = (!empty($inputs['seo_keywork']))? $inputs['seo_keywork'] : '';		 
		$agent->seo_description = (!empty($inputs['seo_description']))? $inputs['seo_description'] : '';
		
	    $agent->save();
		
		if(!empty($inputs['id'])){

            \Session::flash('flash_message', 'Changes Saved');

            return \Redirect::back();
        }else{

            \Session::flash('flash_message', 'Added');

            return \Redirect::back();

        }		     
        
         
    } 
}