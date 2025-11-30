<?php
namespace App\Http\Controllers\Admin;
use Auth;
use App\Models\User;
use App\Models\Properties;
use App\Models\PropertyGallery;
use App\Models\Page_blocks as Blocks;
use App\Models\Enquire;
use App\Models\Types;
use App\Models\Category;
use App\Models\Blog;
use App\Models\Webcontrol;
use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class WebsiteController extends MainAdminController{
    public function weblist(){
			$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
				\Session::flash('flash_message', 'Access denied!');
				return redirect('dashboard');
			}
            $website = Webcontrol::orderBy('id','desc')->paginate(10);
         
			$allpages = Webcontrol::orderBy('id','desc')->get()->count();

            if(isset($_GET['keyword'])){
                $website = Webcontrol::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(10);
            }
			return view('admin.pages.weblist',compact('website','allpages'));
	}
	public function addeditpages(){
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
		$allcate = Category::orderBy('id','desc')->get();
        return view('admin.pages.addeditpages', compact('allcate'));
    }
    
    public function addnew(Request $request){
    	$data =  \Input::except(array('_token'));
	    $inputs = $request->all();
	    $rule=array('title' => 'required','image_name' => 'mimes:jpg,jpeg,gif,png');
	   	$validator = \Validator::make($data,$rule);
        if ($validator->fails()){
                //return redirect()->back()->withErrors($validator->messages());
                return redirect()->back()->withErrors($validator)->withInput();
        }
		if(!empty($inputs['id'])){
            $page = Webcontrol::findOrFail($inputs['id']);
        }else{
            $page = new Webcontrol;
        }
		//Slide image
        if(!empty($request->file('t_user_image'))){
			$t_user_image = $request->file('t_user_image');
            ini_set('memory_limit', '-1');
            \File::delete(public_path() .'/upload/website/'.$page->imageurl.'.jpg');
            $tmpFilePath = public_path() .'/upload/website/';
            $hardPath =  str_slug($inputs['title'], '-').'-'.md5(time());
            $img = Image::make($t_user_image);
	        //fit(400, 400)->
            $img->save($tmpFilePath.$hardPath.'.jpg');
            $page->imageurl = $hardPath;
        }
		$page->title = (!empty($inputs['title']))? $inputs['title'] : '';
		$page->heading = (!empty($inputs['heading']))? $inputs['heading'] : '';
		if(!empty($inputs['enable_modules'])){
			$page->enable_modules = implode(',', $inputs['enable_modules']);
		}else{
			$page->enable_modules = '';
		}
        $page->slug = (!empty($inputs['slug']))? $inputs['slug'] : '';
		$page->descriptions = (!empty($inputs['editor1']))? addslashes($inputs['editor1']): '';		 
		$page->descriptions_other = (!empty($inputs['editor2']))? addslashes($inputs['editor2']) : '';
		$page->seo_title = (!empty($inputs['seo_title']))? $inputs['seo_title'] : '';		 
		$page->seo_keywork = (!empty($inputs['seo_keywork']))? $inputs['seo_keywork'] : '';		 
		$page->seo_description = (!empty($inputs['seo_description']))? $inputs['seo_description'] : '';
	    $page->save();
		if(!empty($inputs['id'])){
            \Session::flash('flash_message', 'Changes Saved');
            return \Redirect::back();
        }else{
            \Session::flash('flash_message', 'Page has been added successfully');
            return \Redirect::back();
        }
    }
	public function addpage_block(Request $request){ 
    	$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
	    $rule=array(
		        'b_heading' => 'required',	
		        'editor3'=>'required',
		        'image_name' => 'mimes:jpg,jpeg,gif,png' 
		   		 );
	   	 $validator = \Validator::make($data,$rule);
        if($validator->fails()){
          return redirect()->back()->withErrors($validator->messages());
        } 
	    $page = ''; 
		if(!empty($inputs['block_id'])){
            $page = Blocks::findOrFail($inputs['block_id']);
        }else{
            $page = new Blocks;
        }	 
		//Slide image
		$t_user_image = $request->file('t_user_image');
        if($t_user_image){
            \File::delete(public_path() .'/upload/website/'.$page->imageurl.'.jpg');
            $tmpFilePath = public_path() .'/upload/website/';
            $hardPath =  $inputs['id'] .'_'. md5(time());
            $img = Image::make($t_user_image);
			//fit(1024, 1024)
            $img->save($tmpFilePath.$hardPath.'.jpg');
            $page->imageurl = $hardPath;
        }
		$page->page_id = (!empty($inputs['id']))?$inputs['id']:'';
		$page->layout_position = (!empty($inputs['b_position']))? $inputs['b_position'] : '';
		$page->title = (!empty($inputs['b_heading']))? $inputs['b_heading']:'';
		$page->description = (!empty($inputs['editor3']))? $inputs['editor3'] : '';	
		$page->order_num = (!empty($inputs['order_num']))? $inputs['order_num'] : 0;	
		$page->more_link = (!empty($inputs['b_know_more_link']))? $inputs['b_know_more_link'] :'';		
		$page->whats_app = (!empty($inputs['what_icon']))? $inputs['what_icon']:0;		 
		$page->btn_appointment = (!empty($inputs['appointment_icon']))? $inputs['appointment_icon'] :0;		 
		if(!empty($inputs['b_tags'])){
		   $page->tags = implode(",",$inputs['b_tags']);
		}
		if(!empty($inputs['blog_id'])){
		    $page->blog_id = (!empty($inputs['blog_id']))? $inputs['blog_id'] : null;
		}
	    $page->save();
        \Session::flash('flash_message', 'Page has been added successfully');
        return \Redirect::back();
         
    }
	public function editpages($id){
    	  $u_type = (!empty(Auth::User()->usertype))? Auth::User()->usertype : '';
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
            }		
    	$decrypted_id = Crypt::decryptString($id);
		$allcate = Category::orderBy('id','desc')->get();		  
        $blogs = Webcontrol::findOrFail($decrypted_id);
        return view('admin.pages.addeditpages',compact('blogs', 'allcate'));
    }
    public function delete($id){
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
    	
        $decrypted_id = Crypt::decryptString($id);

        $page = Webcontrol::findOrFail($decrypted_id);
        
		\File::delete(public_path() .'public/upload/website/'.$page->imageurl.'.jpg');
		 
		$page->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }
    public function delete_images(Request $request){
    	$u_type = Auth::User()->usertype;
    	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
        $page = Webcontrol::findOrFail($request->input('id'));
        if(!empty($page->imageurl)){
            if(file_exists(public_path() .'public/upload/website/'.$page->imageurl.'.jpg')){ 
    		    \File::delete(public_path() .'public/upload/website/'.$page->imageurl.'.jpg');
            }
    		$page->imageurl = '';
    		if($page->save()){
                \Session::flash('flash_message', 'Deleted');
                return redirect()->back();
    		}
        }
    }
		
}
