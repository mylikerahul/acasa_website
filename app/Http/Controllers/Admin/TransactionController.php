<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;
use App\Models\Column_action;

use App\Models\PaymentTransaction;

use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;

class TransactionController extends MainAdminController
{
	public function __construct()
    {
		 $this->middleware('auth');
		  
		parent::__construct(); 	
		  
    }
    public function transaction_list(Request $request)    
    { 
        
        if(Auth::User()->usertype!="Admin"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }       
        $deals = Transaction::orderBy('id','desc')->paginate(10);
		
		$transaction = Transaction::orderBy('id','desc')->get()->count();
          
        
        // if(isset($_GET['keyword']))
        // {   
        //     $keyword = $_GET['keyword'];  

        //     $transaction = DB::table('transaction')                            
        //                    ->where("transaction.email", "LIKE","%$keyword%")
        //                    ->orwhere("transaction.payment_id", "LIKE","%$keyword%")
        //                    ->orderBy('id','DESC')
        //                    ->paginate(10); 

        //     $transaction->appends(\Request::only('keyword'))->links();              
        // }  
        // else
        // {
        //     $transaction = DB::table('deals')                           
        //                    ->orderBy('id','DESC')
        //                    ->paginate(10);
        // }
		
		if(isset($_POST['show_hide_column'])){
			$ncols = $request->input('cols');
			$all_cols = Column_action::where('module_name', 'deals')->get();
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
			$deals = Transaction::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(10);
		}
          
        return view('admin.pages.deals',compact('transaction','deals'));
    }

     
    	
}
