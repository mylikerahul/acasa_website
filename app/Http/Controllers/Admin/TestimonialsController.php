<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;
use App\Models\Testimonials;

use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class TestimonialsController extends MainAdminController
{
	public function __construct()
    {
		 $this->middleware('auth');	
		
		 parent::__construct();
         
    }
    public function testimonialslist()
    {  
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

                \Session::flash('flash_message', 'Access denied!');

                return redirect('dashboard');
                
            }
        
    	$alltestimonials = Testimonials::orderBy('id','desc')->get();
		$alltestimonials = Testimonials::orderBy('id','desc')->paginate(10);
    	$testimonials = Testimonials::orderBy('id','desc')->get()->count();
		if(isset($_GET['keyword'])){
			$alltestimonials = Testimonials::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(500);
		}
		  
        return view('admin.pages.testimonials',compact('alltestimonials','testimonials'));
    } 
	
	 public function addeditestimonials()    { 
        
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
          
        return view('admin.pages.addedittestimonial');
    }
    
    public function addnew(Request $request)
    { 
    	
    	$data =  \Input::except(array('_token')) ;
	    
	    $inputs = $request->all();
	    
	    $rule=array(
		        'name' => 'required',
				'testimonial' => 'required',
		        'image_name' => 'mimes:jpg,jpeg,gif,png' 
		   		 );
	    
	   	 $validator = \Validator::make($data,$rule);
 
        if ($validator->fails())
        {
                //return redirect()->back()->withErrors($validator->messages());
                return redirect()->back()->withErrors($validator)->withInput();
        } 
	      
		if(!empty($inputs['id'])){
           
            $testimonial = Testimonials::findOrFail($inputs['id']);

        }else{

            $testimonial = new Testimonials;

        }
		
		 
		//Slide image
		$t_user_image = $request->file('t_user_image');
		 
        if($t_user_image){
            ini_set('memory_limit', '-1');
            \File::delete(public_path() .'/upload/testimonial/'.$testimonial->t_user_image.'.jpg');
		   
            
            $tmpFilePath = public_path() .'/upload/testimonial/';

            $hardPath =  str_slug($inputs['name'], '-').'-'.md5(time());
			
            $img = Image::make($t_user_image);

            $img->fit(200, 200)->save($tmpFilePath.$hardPath.'.jpg');
             
            $testimonial->t_user_image = $hardPath;
             
        }
		 
		 
		$testimonial->name = $inputs['name'];
        $testimonial->designation = $inputs['designation'];
		$testimonial->testimonial = addslashes($inputs['testimonial']);		 
		  
		 
	    $testimonial->save();
		
		if(!empty($inputs['id'])){

            \Session::flash('flash_message', 'Changes Saved');

            return \Redirect::back();
        }else{

            \Session::flash('flash_message', 'Added');

            return \Redirect::back();

        }		     
        
         
    }     
    
    public function edittestimonial($id)    
    {     
    	  $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }		
    	  $decrypted_id = Crypt::decryptString($id);	

          $testimonial = Testimonials::findOrFail($decrypted_id);
           
          return view('admin.pages.addedittestimonial',compact('testimonial'));
        
    }	 
    
    public function delete($id)
    {
    	
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
    	
        $decrypted_id = Crypt::decryptString($id);

        $testimonial = Testimonials::findOrFail($decrypted_id);
        
		\File::delete(public_path() .'/upload/testimonial/'.$testimonial->t_user_image.'.jpg');
		 
		$testimonial->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }
      
    	
}
