<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;

use App\Models\Menus;
use App\Models\Submenu;
use App\Models\MenuItems;
use App\Models\Types;
use App\Models\Blockcontrol;
use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use App\Models\Location;

use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;



class MenuController extends MainAdminController
{

	public function __construct()
    {
		 $this->middleware('auth');	
		
		 parent::__construct();
         
    }



	public function menulist(){  
		$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
				\Session::flash('flash_message', 'Access denied!');
				return redirect('dashboard');
			}
			$allusers = Menus::orderBy('id')->paginate(10);
			$alltypes = Types::orderBy('id')->get();
			//dd('sdsdsd');
			return view('admin.pages.menulist', compact('allusers','alltypes'));
		
	}


	public function addeditUser()    { 
       // dd('sadsadasd');
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
        return view('admin.pages.menu');
    }
    
    public function addnew(Request $request){ 
    	$data =  \Input::except(array('_token')) ;	    
	    $inputs = $request->all();	    
        if(!empty($inputs['id'])){
            $rule=array('name' => 'required');
        }else{
            $rule=array('name' => 'required');
        }
	   	$validator = \Validator::make($data,$rule);
        if ($validator->fails()){
            return redirect()->back()->withErrors($validator->messages());
        } 
	      
		if(!empty($inputs['id'])){
            $menu = Menus::findOrFail($inputs['id']);
        }else{
            $menu = new Menus;
        } 		
		$menu->name = $inputs['name'];
		$menu->menu_type = $inputs['menu_type'];
		$menu->column_num = $inputs['column_num'];
		$menu->order_num = $inputs['order_num'];
		$menu->status = $inputs['status'];
		
		
		
	    $menu->save();
		
		if(!empty($inputs['id'])){
            \Session::flash('flash_message', 'Changes Saved');
            return \Redirect::back();
        }else{
            \Session::flash('flash_message', 'Added');
            return \Redirect::back();
        }		     
    }     
    
    public function editUser($id){     
    	  $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }		
    	  $decrypted_id = Crypt::decryptString($id);
          $user = Menus::findOrFail($decrypted_id);
          $items = Submenu::where('parent', $decrypted_id)->orderBy('item_order')->get();
		  $alltypes = Types::orderBy('id')->get();
          return view('admin.pages.menu',compact('user', 'alltypes','items'));
    }	
	public function delete($id){
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
        $decrypted_id = Crypt::decryptString($id); 
            $user = Menus::findOrFail($decrypted_id); 
            $user->delete();
        \Session::flash('flash_message', 'Deleted');
        return redirect()->back();
    }
    public function status($id){ 	
    	$decrypted_id = Crypt::decryptString($id);
        $menu = Menus::findOrFail($decrypted_id);
		if($menu->status==1){
			$menu->status='0';		 
	   		$menu->save();
	   		\Session::flash('flash_message', 'Unpublished');
		}else{
			$menu->status='1';		 
	   		$menu->save();
	   		
	   		\Session::flash('flash_message', 'Published');
		}
        return redirect()->back();

    }
	public function listsubmenu(){  			
				$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
						\Session::flash('flash_message', 'Access denied!');
						return redirect('dashboard');
					}
					$allusers = Menus::orderBy('id')->paginate(10);	
                    $alltypes = Types::orderBy('id')->get();				
                 return view('admin.pages.menulist', compact('allusers', 'alltypes'));				
			}

	public function submenulist(){						
		$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
			\Session::flash('flash_message', 'Access denied!');
			return redirect('dashboard');
		}
		
		$allusers = MenuItems::orderBy('id')->paginate(10);
		$alltypes = Types::orderBy('id')->get();
		$menus = Menus::orderBy('id')->get();
		
		return view('admin.pages.submenulist', compact('allusers' ,'menus','alltypes'));				
	}
	public function addeditMenu(){ 
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');            
        }
        $allusers = MenuItems::orderBy('id')->paginate(10);	
		$menus = Menus::orderBy('id')->get();
        $alltypes = Types::orderBy('id')->get();
        $blocks = Blockcontrol::orderBy('id')->get();
        $locations = Location::orderBy('id')->get();
        //print_r($alltypes);				
	     return view('admin.pages.submenu', compact('allusers' ,'menus','alltypes','blocks','locations'));
    }
    
	public function addsubmenu(Request $request){ 
    	$data =  \Input::except(array('_token')) ;	    
	    $inputs = $request->all();	    
        if(!empty($inputs['id'])){
		$rule=array('parent' => 'required',);
		}else{
		    $rule=array('parent' => 'required',);
		}	    
	   	$validator = \Validator::make($data,$rule); 
        if($validator->fails()){
			return redirect()->back()->withErrors($validator->messages());
        } 
		if(!empty($inputs['id'])){
            $submenu = Submenu::findOrFail($inputs['id']);
        }else{
            $submenu = new Submenu;
        } 
        $menu_image = $request->file('image_icon');		 
        if($menu_image){            
            \File::delete(public_path() .'/upload/menu/'.$submenu->image_icon.'-b.jpg');
		    \File::delete(public_path() .'/upload/menu/'.$submenu->image_icon.'-s.jpg');           
            $tmpFilePath = 'upload/menu/';
            $hardPath =  str_slug($inputs['label'], '-').'-'.md5(time());			
            $img = Image::make($menu_image);
            $img->fit(450, 450)->save($tmpFilePath.$hardPath.'-b.jpg');
            $img->fit(80, 80)->save($tmpFilePath.$hardPath. '-s.jpg');
            $submenu->image_icon = $hardPath;             
        }
        $submenu->parent = $inputs['parent'];
        
        $submenu->item_type = $inputs['item_type'];
        $submenu->label = $inputs['label'];
        $submenu->item_link = $inputs['item_link'];
        $submenu->col_num = $inputs['column'];
        $submenu->item_order = (!empty($inputs['item_order']))? $inputs['item_order'] : 1;
        $submenu->thumbnail = (!empty($inputs['thumbnail']))? $inputs['thumbnail'] : 0;
        
        
        $submenu->save();
        
		if(!empty($inputs['id'])){
            \Session::flash('flash_message', 'Changes Saved');
            return \Redirect::back();
        }else{
            \Session::flash('flash_message', 'Added');
            return \Redirect::back();
        }		     
        
         
    }     
    
    public function editSubmenu($id){
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
		$decrypted_id = Crypt::decryptString($id);
		$user = MenuItems::findOrFail($decrypted_id); 
		$menus = Menus::orderBy('id')->get();  
		$alltypes = Types::orderBy('id')->get();
		$blocks = Blockcontrol::orderBy('id')->get();
		$locations = Location::orderBy('id')->get();        
        return view('admin.pages.submenu',compact('user','menus','alltypes','blocks','locations'));
    }	


	public function subdelete($id){
			
			$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
				\Session::flash('flash_message', 'Access denied!');
				return redirect('admin/dashboard');
			}
			
			$decrypted_id = Crypt::decryptString($id);
				$user = Submenu::findOrFail($decrypted_id); 
				$user->delete();        
			\Session::flash('flash_message', 'Deleted');
			return redirect()->back();

		}


	public function submenustatus($id){ 	
			$decrypted_id = Crypt::decryptString($id);
			$menu = MenuItems::findOrFail($decrypted_id);       
			if($menu->status==1){
				$menu->status='0';		 
				$menu->save();
				
				\Session::flash('flash_message', 'Unpublished');
			}else{
				
				$menu->status='1';		 
				$menu->save();
				
				\Session::flash('flash_message', 'Published');
			}
			return redirect()->back();

		}


















public function createnewmenu()
    {
    	//dd('sddsfds');
        $menu = new Menus();
        $menu->name = request()->input("menuname");
        $menu->save();
        return json_encode(array("resp" => $menu->id));
    }


public function deleteitemmenu()
    {
        $menuitem = MenuItems::find(request()->input("id"));
        $menuitem->delete();
    }
    public function deletemenug()
    {
        $menus = new MenuItems();
        $getall = $menus->getall(request()->input("id"));
        if (count($getall) == 0) {
            $menudelete = Menus::find(request()->input("id"));
            $menudelete->delete();
            return json_encode(array("resp" => "you delete this item"));
        } else {
            return json_encode(array("resp" => "You have to delete all items first", "error" => 1));
        }
    }
    public function updateitem()
    {
        $arraydata = request()->input("arraydata");
        if (is_array($arraydata)) {
            foreach ($arraydata as $value) {
                $menuitem = MenuItems::find($value['id']);
                $menuitem->label = $value['label'];
                $menuitem->link = $value['link'];
                $menuitem->class = $value['class'];
                if (config('menu.use_roles')) {
                    $menuitem->role_id = $value['role_id'] ? $value['role_id'] : 0 ;
                }
                $menuitem->save();
            }
        } else {
            $menuitem = MenuItems::find(request()->input("id"));
            $menuitem->label = request()->input("label");
            $menuitem->link = request()->input("url");
            $menuitem->class = request()->input("clases");
            if (config('menu.use_roles')) {
                $menuitem->role_id = request()->input("role_id") ? request()->input("role_id") : 0 ;
            }
            $menuitem->save();
        }
    }
    public function addcustommenu()
    {
        $menuitem = new MenuItems();
        $menuitem->label = request()->input("labelmenu");
        $menuitem->link = request()->input("linkmenu");
        if (config('menu.use_roles')) {
            $menuitem->role_id = request()->input("rolemenu") ? request()->input("rolemenu")  : 0 ;
        }
        $menuitem->menu = request()->input("idmenu");
        $menuitem->sort = MenuItems::getNextSortRoot(request()->input("idmenu"));
        $menuitem->save();
    }
    public function generatemenucontrol()
    {
        $menu = Menus::find(request()->input("idmenu"));
        $menu->name = request()->input("menuname");
        $menu->save();
        if (is_array(request()->input("arraydata"))) {
            foreach (request()->input("arraydata") as $value) {
                $menuitem = MenuItems::find($value["id"]);
                $menuitem->parent = $value["parent"];
                $menuitem->sort = $value["sort"];
                $menuitem->depth = $value["depth"];
                if (config('menu.use_roles')) {
                    $menuitem->role_id = request()->input("role_id");
                }
                $menuitem->save();
            }
        }
        echo json_encode(array("resp" => 1));
    }




}
