<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;
use App\Models\Subscriber;

use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class SubscriberController extends MainAdminController
{
	public function __construct()
    {
		 $this->middleware('auth');	
		
		 parent::__construct();

         
    }
    public function subscriberlist()
    {  
        
         $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

                \Session::flash('flash_message', 'Access denied!');

                return redirect('dashboard');
                
            }
        
    	$subscriberlist = Subscriber::orderBy('id','desc')->paginate(10);
		if(isset($_GET['keyword'])){
			$subscriberlist = Subscriber::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(500);
		}
		  
        return view('admin.pages.subscriber',compact('subscriberlist'));
    } 
	 
    
    public function delete($id)
    {
    	
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
    	
        $decrypted_id = Crypt::decryptString($id); 

        $subscriber = Subscriber::findOrFail($decrypted_id);
         
		 
		$subscriber->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }
      
    	
}
