<?php
namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;
use App\Models\Category;
use App\Blockcontrol as Blocks;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class BlockController extends MainAdminController{
	
    public function blocks(){  
			
		$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
			\Session::flash('flash_message', 'Access denied!');
			return redirect('dashboard');
		}
		$allpages = Blocks::where('status', 1)->orderBy('id','desc')->get();
		  
		return view('admin.pages.blocklist',compact('allpages'));
	}
			
	public function addeditblocks(){ 
        
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
		$allcate = Category::orderBy('id','desc')->get();
          
        return view('admin.pages.addeditblocks', compact('allcate'));
    }
    
    public function addblock(Request $request){
    	
    	$data =  \Input::except(array('_token'));
	    $inputs = $request->all();

	    $rule=array(
		        'title' => 'required',				
		        'image_name' => 'mimes:jpg,jpeg,gif,png' 
		   		 );
	   	 $validator = \Validator::make($data,$rule);
 
        if ($validator->fails()){
            //return redirect()->back()->withErrors($validator->messages());
            return redirect()->back()->withErrors($validator)->withInput();
        } 
	      
		if(!empty($inputs['id'])){
            $page = Blocks::findOrFail($inputs['id']);
        }else{
            $page = new Blocks;
        }
		
		//Slide image
		$t_user_image = $request->file('t_user_image');
		ini_set('memory_limit', '-1');
        if($t_user_image){
            \File::delete(public_path() .'/upload/website/'.$page->imageurl.'.jpg');
            $tmpFilePath = public_path() .'/upload/website/';
            $hardPath =  str_slug($inputs['title'], '-').'-'.md5(time());
            //dd($tmpFilePath.$hardPath.'.jpg');
            $img = Image::make($t_user_image);
			//fit(400, 400)
            $img->save($tmpFilePath.$hardPath.'.jpg');    
            $page->imageurl = $hardPath;
            
            
             
        }
        $video_url='';
        if($request->file('own_video_upload')){
            \File::delete(public_path() .'/upload/website/'.$page->url);
            $file = $request->file('own_video_upload');
            $filename = $file->getClientOriginalName();
            $path = public_path() .'/upload/uploads/website/';
             $file->move($path, $filename);
            $video_url = url('/').'/'.$path.$filename;
        }
		$page->title = $inputs['title'];
		$page->heading = $inputs['heading'];
		if(!empty($inputs['url'])){ $url = $inputs['url']; }else{ $url = ''; }
		$page->url = $url;
        $page->slug = $inputs['slug'];
        $page->own_video_url = $video_url;
        $page->country = $inputs['country'];
		$page->descriptions = $inputs['editor1'];
		$page->order = $inputs['order'];
	    $page->save();
		
		if(!empty($inputs['id'])){
            \Session::flash('flash_message', 'Changes Saved');
            return \Redirect::back();
        }else{
            \Session::flash('flash_message', 'Page has been added successfully');
            return \Redirect::back();

        }		     
        
         
    }
	
	public function editblocks($id){     
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
		}		
    	  $decrypted_id = Crypt::decryptString($id);
		  $allcate = Category::orderBy('id','desc')->get();		  
          $blogs = Blocks::findOrFail($decrypted_id);
           
          return view('admin.pages.addeditblocks',compact('blogs', 'allcate'));
        
    }	 
    
    public function delete($id){
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
        $decrypted_id = Crypt::decryptString($id);
        $page = Blocks::findOrFail($decrypted_id);
		\File::delete(public_path() .'/upload/website/'.$page->imageurl.'.jpg');
		$page->delete();
        \Session::flash('flash_message', 'Deleted');
        return redirect()->back();
    }
			
}