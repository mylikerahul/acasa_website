<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;
use App\Models\Slider;

use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class SliderController extends MainAdminController{
	public function __construct(){
		 $this->middleware('auth');	
		
		 parent::__construct();
         
    }
    public function sliderlist(){
		$allslider = Slider::where('slider_category', 'india')->orderBy('id')->get();
		$allslider1 = Slider::where('slider_category', 'international')->orderBy('id')->get();
		$india = DB::table('slider_master')->where('slider_for_page', 'india')->first();
		$international = DB::table('slider_master')->where('slider_for_page', 'international')->first();
		
		$inter_prop = DB::table('properties')->where('country', '!=',103)->select('id')->get();
		$ind_prop = DB::table('properties')->select('id')->get();
		
		return view('admin.pages.slider',compact('allslider','allslider1', 'india','international','inter_prop','ind_prop'));
	} 
	public function add_slider(Request $request){
		$data =  \Input::except(array('_token')) ;
		$inputs = $request->all();
		/////////////
		$india_property_ids ='';
		if(!empty($inputs['india_property_ids'])){
			$india_property_ids = implode(",",$inputs['india_property_ids']);
		}
		/////////////
		$international_property_ids ='';
		if(!empty($inputs['international_property_ids'])){
			$international_property_ids = implode(",",$inputs['international_property_ids']);
		}
		
		$india = array(
		'slider_for_page' => 'india',
		'slider_category' => $inputs['india_active'],
		'property_ids' => $india_property_ids,
		'url' => $inputs['india_iframe']
		);
		$international = array(
		'slider_for_page' => 'international',
		'slider_category' => $inputs['international_active'],
		'property_ids' => $international_property_ids,
		'url' => $inputs['international_iframe']
		);
		if(!empty($inputs['international_id'])){
			DB::table('slider_master')->where('id', $inputs['international_id'])->update($international);
		}
		if(!empty($inputs['india_id'])){
			DB::table('slider_master')->where('id', $inputs['india_id'])->update($india);
		}
		if((empty($inputs['india_id'])) and (empty($inputs['international_id']))){
			DB::table('slider_master')->insert(array($india,$international));
		}
		if(empty($inputs['india_id'])){
			DB::table('slider_master')->insert(array($india));
		}
		if(empty($inputs['international_id'])){
			DB::table('slider_master')->insert(array($international));
		}
		\Session::flash('flash_message', 'Changes Saved');
		return \Redirect::back();
	}
	public function addeditSlide()    { 
        
        if(Auth::User()->usertype!="Admin"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
          
        return view('admin.pages.addeditslider');
    }
    
    public function addnew(Request $request)
    { 
    	
    	$data =  \Input::except(array('_token')) ;
	    
	    $inputs = $request->all();
	    
	    $rule=array(
		        'slider_title' => 'required',
		        'slider_category' => 'required',
		        'image_name' => 'mimes:jpg,jpeg,gif,png' 
		   		 );
	    
	   	 $validator = \Validator::make($data,$rule);
 
        if ($validator->fails())
        {
                return redirect()->back()->withErrors($validator->messages());
        } 
	      
		if(!empty($inputs['id'])){
           
            $slide = Slider::findOrFail($inputs['id']);

        }else{

            $slide = new Slider;

        }
		
		 
		//Slide image
		$slide_image = $request->file('image_name');
		 
        if($slide_image){
            ini_set('memory_limit', '-1');
            \File::delete(public_path() .'/upload/slides/'.$slide->image_name.'.jpg');
            $tmpFilePath = public_path() .'/upload/slides/';
            $hardPath =  str_slug($inputs['slider_title'], '-').'-'.md5(time());
            $img = Image::make($slide_image);
            $img->fit(1349, 450)->save($tmpFilePath.$hardPath.'.jpg');
            $slide->image_name = $hardPath;
             
        }
		 
		 
		$slide->slider_category = $inputs['slider_category'];
		$slide->slider_title = $inputs['slider_title'];
        $slide->slider_text1 = $inputs['slider_text1'];
        $slide->slider_text2 = $inputs['slider_text2'];		 
		$slide->link_url = $inputs['link_url'];	 
	    $slide->save();
		
		if(!empty($inputs['id'])){

            \Session::flash('flash_message', 'Changes Saved');

            return \Redirect::back();
        }else{

            \Session::flash('flash_message', 'Added');

            return \Redirect::back();

        }		     
        
         
    }     
    
    public function editSlide($id)    
    {     
    	  if(Auth::User()->usertype!="Admin"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }		
    	  $decrypted_id = Crypt::decryptString($id);  

          $slide = Slider::findOrFail($decrypted_id);
           
          return view('admin.pages.addeditslider',compact('slide'));
        
    }	 
    
    public function delete($id)
    {
    	
    	if(Auth::User()->usertype!="Admin"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
    	
        $decrypted_id = Crypt::decryptString($id);

        $slide = Slider::findOrFail($decrypted_id);
        
		\File::delete(public_path() .'/upload/slides/'.$slide->image_name.'.jpg');
		 
		$slide->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }
      
    	
}
