<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Crypt; 
use App\Models\ContactUs;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;

class SellController extends Controller{
	public function index(){
		return view('pages.sell'); 
	}
	public function contact_sale_property(Request $request){
	    $name = $request->input('name');
	    $email = $request->input('email');
	    $phone = $request->input('phone');
	    $message = $request->input('message');
	    
	    $data = array(
	            'name'  => $name,
	            'email' => $email,
	            'phone' =>  $phone,
	            'message' => $message,
	            'created_at' => date("Y-m-d H:i:s"),
	        );
	    $insert = ContactUs::insert($data);
	    if($insert){
	        /*$user_data=array(
                        'sender_email' => "admin@dluxuryhomes.com/",
                        'email' => $email,
                        'name'  => $name,
                        'phone' => $phone,
                        'message' => $message,
                    );
                  Mail::to($email)->send(new SendMail($user_data)); */
                  
	        return redirect('sale-property')->with('success','Successfully Sent');
	    }else{
	        return redirect('sale-property')->with('fail','Failed !! Please try again');;
	    }
	}
}
