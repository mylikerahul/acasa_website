<?php
namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;
use App\Models\Properties;
use App\Models\PropertyGallery;
use App\Models\Enquire;
use App\Models\Types;
use App\Models\Category;

use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;

class CategoryController extends MainAdminController
{
    public function __construct()
    {
		 $this->middleware('auth');	
		
		 parent::__construct();
         
    }
	
	 public function categorylist()
    { 

        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

                \Session::flash('flash_message', 'Access denied!');

                return redirect('dashboard');
                
            }
        
		
    	$allcategory = Category::orderBy('id')->get();	
			if(isset($_GET['keyword'])){
			$allcategory = Category::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(100);
		}
        return view('admin.pages.category',compact('allcategory'));
    } 
	
	 public function addeditcategory()    { 
        
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
          
        return view('admin.pages.addeditcategory');
    }
    
    public function addnew(Request $request)
    { 
    	
    	$data =  \Input::except(array('_token')) ;
	    
	    $inputs = $request->all();
	    
	    $rule=array(
		        'category_name' => 'required'
		   		 );
	    
	   	 $validator = \Validator::make($data,$rule);
 
        if ($validator->fails())
        {
                return redirect()->back()->withErrors($validator->messages());
        } 
	      
		if(!empty($inputs['id'])){
           
            $ctegory = Category::findOrFail($inputs['id']);

        }else{

            $ctegory = new Category;

        }
		
		if($inputs['slug']=="")
		{
			$slug  = str_slug($inputs['category_name'], "-");
		}
		else
		{
			$slug =str_slug($inputs['slug'], "-"); 
		}  
		 
		$ctegory->category_name = $inputs['category_name'];
		$ctegory->slug = $slug;		 
		  
		 
	    $ctegory->save();
		
		if(!empty($inputs['id'])){

            \Session::flash('flash_message', 'Changes Saved');

            return \Redirect::back();
        }else{

            \Session::flash('flash_message', 'Added');

            return \Redirect::back();

        }		     
        
         
    } 
	
	
	 public function editcategory($id)    
    {     
    	  $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }		
    		     
          $cat = Category::findOrFail($id);
           
          return view('admin.pages.addeditcategory',compact('cat'));
        
    }	 
    
    public function delete($id)
    {
    	
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }

       /* $property_list = Properties::where('property_type',$id)->get();

        foreach ($property_list as $property_data)
        {

            $property_gallery_images = PropertyGallery::where('property_id',$property_data->id)->get();

            foreach ($property_gallery_images as $gallery_images) {

                \File::delete(public_path() .'/upload/gallery/'.$gallery_images->image_name);

                $property_gallery_obj = PropertyGallery::findOrFail($gallery_images->id);
                $property_gallery_obj->delete();
            }

            $property = Properties::findOrFail($property_data->id);
    
            \File::delete(public_path() .'/upload/properties/'.$property->featured_image.'-b.jpg');
            \File::delete(public_path() .'/upload/properties/'.$property->featured_image.'-s.jpg');

             \File::delete(public_path() .'/upload/floorplan/'.$property->floor_plan.'-b.jpg');
             \File::delete(public_path() .'/upload/floorplan/'.$property->floor_plan.'-s.jpg');
             
            $property->delete();
        }
        */
    		
        $type = Category::findOrFail($id);         
		$type->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }
	
	
	
}
