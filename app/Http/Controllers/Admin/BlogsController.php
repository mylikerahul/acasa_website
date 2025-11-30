<?php
namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;
use App\Models\Properties;
use App\Models\PropertyGallery;
use App\Models\Enquire;
use App\Models\Types;
use App\Models\Category;
use App\Models\Blog;

use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class BlogsController extends MainAdminController
{
    public function blogslist()
    {  
	//dd('sdsd');
       $u_type = (!empty(Auth::User()->usertype))? Auth::User()->usertype : '';
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

                \Session::flash('flash_message', 'Access denied!');

                return redirect('dashboard');
                
        }
        
    	$b_count = Blog::orderBy('id','desc')->get()->count();
    	$allblogs = Blog::orderBy('id','desc')->paginate(10);
		if(isset($_GET['keyword'])){
			$allblogs = Blog::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(500);
		}
 
        return view('admin.pages.blogs',compact('allblogs','b_count'));
    } 
	
    function changeStatus(Request $request){
        $cid =  $request->input('pid');
        $status =  $request->input('status');
        $type =  $request->input('type');
        $data = array('status' => $status);
        $fdata = array('featured' => $status);
        if($type=='blog'){
            $update = Blog::where('id', $cid)->update($data);
        }
        if($update){
            echo 1;
        }else{
            echo 2;
        }
       }
	
	 public function addeditblogs(){ 
        
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
		$allcate = Category::orderBy('id','desc')->get();
          
        return view('admin.pages.addeditblogs', compact('allcate'));
    }
    
    public function addnew(Request $request){ 
    	
    	$data =  \Input::except(array('_token')) ;
	    
	    $inputs = $request->all();
	    
	    $rule=array(
		        'title' => 'required',
		        'slug' => 'required',
		        'writer'=>'required',
				'category' => 'required',
		        'image_name' => 'mimes:jpg,jpeg,gif,png,webp' 
		   		 );
	    
	   	 $validator = \Validator::make($data,$rule);
 
        if ($validator->fails()){
            //return redirect()->back()->withErrors($validator->messages());
            return redirect()->back()->withErrors($validator)->withInput();
        } 
	      
		if(!empty($inputs['id'])){
           
            $blog = Blog::findOrFail($inputs['id']);

        }else{

            $blog = new Blog;

        }
		
		 
		//Slide image
		$t_user_image = $request->file('t_user_image');
		 
        if(!empty($t_user_image)){
            ini_set('memory_limit', '-1');
            if(!empty($blog->imageurl)){
            //\File::delete(public_path() .'/upload/blogs/'.$blog->imageurl.'.jpg');
            //\File::delete(public_path() .'/upload/blogs/'.$blog->imageurl.'full.jpg');
		   
            }
            $tmpFilePath = public_path().'/upload/blogs/';

            $hardPath =  str_slug($inputs['title'], '-').'-'.md5(time());
			
            $img = Image::make($t_user_image);
            $img->save($tmpFilePath.$hardPath.'.webp');
             
            $blog->imageurl = $hardPath;
             
        }
		 
		 
		$blog->title = $inputs['title'];
		$blog->slug = $inputs['slug'];
		$blog->sub_title = $inputs['heading'];
		$blog->writer = $inputs['writer'];
		$blog->publish_date = $inputs['publish_date'];
        $blog->category = $inputs['category'];
		$blog->descriptions = addslashes($inputs['descriptions']);		 
		$blog->status = $inputs['status'];		 
		  
		$blog->seo_title = (!empty($inputs['seo_title']))? $inputs['seo_title'] : '';		 
		$blog->seo_keywork = (!empty($inputs['seo_keywork']))? $inputs['seo_keywork'] : '';		 
		$blog->seo_description = (!empty($inputs['seo_description']))? $inputs['seo_description'] : '';
		
	    $blog->save();
		
		if(!empty($inputs['id'])){

            \Session::flash('flash_message', 'Changes Saved');

            return \Redirect::back();
        }else{

            \Session::flash('flash_message', 'Added');

            return \Redirect::back();

        }		     
        
         
    }
	
	public function editblogs($id){     
    	  $u_type = (!empty(Auth::User()->usertype))? Auth::User()->usertype : '';
			if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
				\Session::flash('flash_message', 'Access denied!');
				return redirect('admin/dashboard');
			
			}		
    	  $decrypted_id = Crypt::decryptString($id);
		  $allcate = Category::orderBy('id','desc')->get();		  

          $blogs = Blog::findOrFail($decrypted_id);
           
          return view('admin.pages.addeditblogs',compact('blogs', 'allcate'));
        
    }	 
    
    public function delete($id)
    {
    	
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
    	
        $decrypted_id = Crypt::decryptString($id);

        $blog = Blog::findOrFail($decrypted_id);
        
		\File::delete(public_path() .'/upload/blogs/'.$blog->imageurl.'.webp');
		 
		$blog->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }
	
	
	
}
