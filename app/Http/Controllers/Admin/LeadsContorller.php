<?php
namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;
use App\Models\Leads;
use App\Models\Deals;
use App\Models\Types;
use App\Models\Column_action;
use App\Models\Jobs;
use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class LeadsContorller extends MainAdminController
{
    public function __construct()
    {
		 $this->middleware('auth');	
		
		 parent::__construct();
         
    }
    public function leadslist(Request $request){  
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

                \Session::flash('flash_message', 'Access denied!');

                return redirect('dashboard');                
            }
		$leads = Leads::orderBy('id','desc')->paginate(10);
		
		$types = Leads::orderBy('id','desc')->get()->count();

		if(isset($_POST['show_hide_column'])){
			$ncols = $request->input('cols');
			$all_cols = Column_action::where('module_name', 'leads')->get();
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
			$types = Leads::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(500);
		}
        return view('admin.pages.leads',compact('leads','types'));
    }
	
	public function editleads($id)    
    {     
    	  $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }		
    	  $decrypted_id = Crypt::decryptString($id);
		  

          $leads = Leads::findOrFail($decrypted_id);
           
          return view('admin.pages.addeditleads',compact('leads'));
        
    }

	

	public function leaddelete($id)
    {
    	
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
    	
        $decrypted_id = Crypt::decryptString($id);

        $leads = Leads::findOrFail($decrypted_id);
        
		\File::delete(public_path() .'/upload/testimonial/'.$leads->t_user_image.'.jpg');
		 
		$leads->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }

	public function addeditleads()    { 
        
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
		$lead = Leads::orderBy('id','desc')->get();
          
        return view('admin.pages.addeditleads' ,compact('lead'));
    }
    
    public function status($id){ 	
    	$decrypted_id = Crypt::decryptString($id);

        $lead = Leads::findOrFail($decrypted_id);
       
       	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
       
		if($lead->status==1)
		{
			$lead->status='0';		 
	   		$lead->save();
	   		
	   		\Session::flash('flash_message', 'Unpublished');
		}
		else
		{
			$lead->status='1';		 
	   		$lead->save();
	   		
	   		\Session::flash('flash_message', 'Published');
		}
		 
        return redirect()->back();

    }
    
	public function joblist(Request $request){ 
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
                \Session::flash('flash_message', 'Access denied!');
                return redirect('dashboard');                
            }
		  
		  $jobs = Jobs::orderBy('id','desc')->paginate(10);
   
   $alljobs = Jobs::orderBy('id','desc')->get()->count();

   if(isset($_POST['show_hide_column'])){
	   $ncols = $request->input('cols');
	   $all_cols = Column_action::where('module_name', 'jobs')->get();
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
	   $jobs = Jobs::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(10);
   }
        return view('admin.pages.jobs',compact('jobs','alljobs'));
    }
	public function addeditjob(){ 
        
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
		$job = Jobs::orderBy('id','desc')->get();
          
        return view('admin.pages.addeditjob', compact('job'));
    }
	public function addjob(Request $request){
    	$data =  \Input::except(array('_token'));
	    $inputs = $request->all();
	    $rule=array(
		        'title' => 'required'								
		);
	   	 $validator = \Validator::make($data,$rule);
        if ($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }
		if(!empty($inputs['id'])){
            $page = Jobs::findOrFail($inputs['id']);
        }else{
            $page = new Jobs;
        }
		$page->title = (!empty($inputs['title']))? $inputs['title'] : '';
		$page->link = $inputs['link'];
		$page->description = (!empty($inputs['description']))? $inputs['description'] : '';
		$page->type = (!empty($inputs['type']))? implode(',',$inputs['type']) : '';
		$page->sub_title = (!empty($inputs['sub_title']))? $inputs['sub_title'] : '';
		$page->sub_description = (!empty($inputs['sub_description']))? $inputs['sub_description'] : '';
		$page->about_team = (!empty($inputs['about_team']))? $inputs['about_team'] : '';
		$page->about_company = (!empty($inputs['about_company']))? $inputs['about_company'] : '';
		$page->job_title = (!empty($inputs['job_title']))? $inputs['job_title'] : '';
		$page->city_name = (!empty($inputs['city_name']))? $inputs['city_name'] : '';
		$page->responsibilities = (!empty($inputs['responsibilities']))? $inputs['responsibilities'] : '';
		$page->facilities = (!empty($inputs['facilities']))? $inputs['facilities'] : '';
		$page->social = (!empty($inputs['social']))? implode(',',$inputs['social']) : '';
		$page->seo_title = (!empty($inputs['seo_title']))? $inputs['seo_title'] : '';		 
		$page->seo_keyword = (!empty($inputs['seo_keyword']))? $inputs['seo_keyword'] : '';		 
		$page->seo_description = (!empty($inputs['seo_description']))? $inputs['seo_description'] : '';
	    $page->save();
		if(!empty($inputs['id'])){
            \Session::flash('flash_message', 'Changes Saved');
            return \Redirect::back();
        }else{
            \Session::flash('flash_message', 'Job has been added successfully');
            return \Redirect::back();
        }
    }
	public function editjob($id){     
    	$u_type = Auth::User()->usertype;
    	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
		}		
    	$decrypted_id = Crypt::decryptString($id);
		$job = Jobs::findOrFail($decrypted_id);
        return view('admin.pages.addeditjob',compact('job'));   
    }   
    public function jobstatus($id){	
    	$decrypted_id = Crypt::decryptString($id);
        $lead = Jobs::findOrFail($decrypted_id);
       	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
		if($lead->status==1){
			$lead->status='0';		 
	   		$lead->save();
	   		\Session::flash('flash_message', 'Unpublished');
		}else{
			$lead->status='1';		 
	   		$lead->save();
	   		\Session::flash('flash_message', 'Published');
		}
        return redirect()->back();
    }
    public function delete($id){
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('admin/dashboard');
        }
        $decrypted_id = Crypt::decryptString($id);
        $job = Jobs::findOrFail($decrypted_id);
		$job->delete();
        \Session::flash('flash_message', 'Deleted');
        return redirect()->back();
    }
	
	public function deals(Request $request){
		$u_type = Auth::User()->usertype;
		if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

		   \Session::flash('flash_message', 'Access denied!');

		   return redirect('dashboard');                
	   }

	   $deals = Deals::orderBy('id','desc')->paginate(10);
   
   $alldeals = Deals::orderBy('id','desc')->get()->count();
   $permissions =Deals::all();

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
	   $deals = Deals::SearchByKeyword($_GET['keyword'])->orderBy('id','desc')->paginate(10);
   }

	return view('admin.pages.deals',compact('deals','alldeals','permissions'));
    }

	
	public function edit_deals($id){
		$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }		
    	  $decrypted_id = Crypt::decryptString($id);
		  

          $deal = Deals::findOrFail($decrypted_id);
		  $permissions =Deals::all();
        return view('admin.pages.edit_deals',compact('deal','permissions'));
    }
	
	public function deals_add(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		$Closing_IDs = (!empty($inputs['Closing_IDs']))? $inputs['Closing_IDs'] : '';
		$Listing = (!empty($inputs['Listing']))? $inputs['Listing'] : '';
		$Buyers = (!empty($inputs['Buyers']))? $inputs['Buyers'] : '';
		$Sellers = (!empty($inputs['Sellers']))? $inputs['Sellers'] : '';
		$Sales_Price = (!empty($inputs['Sales_Price']))? implode(',',$inputs['Sales_Price']) : '';
		$Target_Closing = (!empty($inputs['Target_Closing']))? implode(',',$inputs['Target_Closing']) : '';
		$Closing = (!empty($inputs['Closing']))? implode(',',$inputs['Closing']) : '';
		$Closing_Status = (!empty($inputs['Closing_Status']))? implode(',',$inputs['Closing_Status']) : '';
		$Contact_details = (!empty($inputs['Contact_details']))? implode(',',$inputs['Contact_details']) : '';
		$unknown = (!empty($inputs['unknown']))? implode(',',$inputs['unknown']) : '';
		
		if(empty($deal->cuid)){
			$deal = new Deals;
		}
		if(!empty($deal->cuid)){
			$cuid = $deal->cuid;
		}else{
			
		}
		$deal->cuid			= $cuid;
		$deal->Closing_IDs    = $Closing_IDs;
		$deal->Listing     = $Listing;
		$deal->Buyers     = $Buyers;
		$deal->Sellers     = $Sellers;
		$deal->Sales_Price     = $Sales_Price;
		$deal->Target_Closing     = $Target_Closing;
		$deal->Closing     = $Closing;
		$deal->Closing_Status     = $Closing_Status;
		$deal->Contact_details     = $Contact_details;
		$deal->unknown     = $unknown;
		
		if($deal->save()){
			echo $deal->id;
		}else{
			echo $deal->id;
		}
	}

	
	
	public function update_buyer(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		$Buyers= (!empty($inputs['Buyers']))? $inputs['Buyers'] : '';
		$Closing_IDs= (!empty($inputs['Closing_IDs']))? $inputs['Closing_IDs'] : '';
		$wining_inquiry= (!empty($inputs['wining_inquiry']))? $inputs['wining_inquiry'] : '';
		$lead_source= (!empty($inputs['lead_source']))? $inputs['lead_source'] : '';
		$wining_inquiry_status = (!empty($inputs['wining_inquiry_status']))? $inputs['wining_inquiry_status'] : '';
		$buyer_nationality= (!empty($inputs['buyer_nationality']))? $inputs['buyer_nationality'] : '';
		$commission= (!empty($inputs['commission']))? $inputs['commission'] : '';
		$buyer_second_nationality= (!empty($inputs['buyer_second_nationality']))? $inputs['buyer_second_nationality'] : '';
		$transfer_fee= (!empty($inputs['transfer_fee']))? $inputs['transfer_fee'] : '';
		
		if(Deals::where('id', $inputs['id'])->update([
		'Buyers' => $Buyers,
		'Closing_IDs' => $Closing_IDs,
		'wining_inquiry' => $wining_inquiry,
		'lead_source' => $lead_source,
		'wining_inquiry_status' => $wining_inquiry_status,
		'buyer_nationality' => $buyer_nationality,
		'commission' => $commission,
		'buyer_second_nationality' => $buyer_second_nationality,
		'transfer_fee' => $transfer_fee,
		])){
			echo '1';
		}else{
			echo '0';
		}
	}
	
	public function update_seller(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		$seller= (!empty($inputs['seller']))? $inputs['seller'] : '';
		$Closing= (!empty($inputs['Closing']))? $inputs['Closing'] : '';
		$seller_nationality= (!empty($inputs['seller_nationality']))? $inputs['seller_nationality'] : '';
		$seller_second_nationality= (!empty($inputs['seller_second_nationality']))? $inputs['seller_second_nationality'] : '';
		$Listing = (!empty($inputs['Listing']))? $inputs['Listing'] : '';
		$listing_type= (!empty($inputs['listing_type']))? $inputs['listing_type'] : '';
		$listing_city= (!empty($inputs['listing_city']))? $inputs['listing_city'] : '';
		$listing_community= (!empty($inputs['listing_community']))? $inputs['listing_community'] : '';
		$listing_property_address= (!empty($inputs['listing_property_address']))? $inputs['listing_property_address'] : '';
		$transfer_fee= (!empty($inputs['transfer_fee']))? $inputs['transfer_fee'] : '';
		$commission= (!empty($inputs['commission']))? $inputs['commission'] : '';
		
		if(Deals::where('id', $inputs['id'])->update([
		'seller' => $seller,
		'Closing' => $Closing,
		'seller_nationality' => $seller_nationality,
		'seller_second_nationality' => $seller_second_nationality,
		'Listing' => $Listing,
		'listing_type' => $listing_type,
		'listing_city' => $listing_city,
		'listing_community' => $listing_community,
		'listing_property_address' => $listing_property_address,
		'transfer_fee' => $transfer_fee,
		'commission' => $commission,
		])){
			echo '1';
		}else{
			echo '0';
		}
	}
	
	public function update_admin_zone(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		$furnished= (!empty($inputs['furnished']))? $inputs['furnished'] : '';
		$closing_date= (!empty($inputs['closing_date']))? $inputs['closing_date'] : '';
		$listng_unit_number= (!empty($inputs['listng_unit_number']))? $inputs['listng_unit_number'] : '';
		$documentation= (!empty($inputs['documentation']))? $inputs['documentation'] : '';
		$transaction_type= (!empty($inputs['transaction_type']))? $inputs['transaction_type'] : '';
		$freehold= (!empty($inputs['freehold']))? $inputs['freehold'] : '';
		$Developer= (!empty($inputs['Developer']))? $inputs['Developer'] : '';
		$title_dead= (!empty($inputs['title_dead']))? $inputs['title_dead'] : '';
		$status_on_transfer= (!empty($inputs['status_on_transfer']))? $inputs['status_on_transfer'] : '';
		$conveyancing_fee= (!empty($inputs['conveyancing_fee']))? $inputs['conveyancing_fee'] : '';
		$representation= (!empty($inputs['representation']))? $inputs['representation'] : '';
		$security_requested= (!empty($inputs['security_requested']))? $inputs['security_requested'] : '';
		$success_probability= (!empty($inputs['success_probability']))? $inputs['success_probability'] : '';
		$success_probability_amount= (!empty($inputs['success_probability_amount']))? $inputs['success_probability_amount'] : '';
		$partial_payment= (!empty($inputs['partial_payment']))? $inputs['partial_payment'] : '';
		$full_payment= (!empty($inputs['full_payment']))? $inputs['full_payment'] : '';
		$accounted_date= (!empty($inputs['accounted_date']))? $inputs['accounted_date'] : '';
		$passport_issued_city= (!empty($inputs['passport_issued_city']))? $inputs['passport_issued_city'] : '';
		
		if(Deals::where('id', $inputs['id'])->update([
			'furnished' => $furnished,
			'closing_date' => $closing_date,
			'listng_unit_number' => $listng_unit_number,
			'documentation' => $documentation,
			'transaction_type' => $transaction_type,
			'freehold' => $freehold,
			'Developer' => $Developer,
			'title_dead' => $title_dead,
			'status_on_transfer' => $status_on_transfer,
			'conveyancing_fee' => $conveyancing_fee,
			'representation' => $representation,
			'security_requested' => $security_requested,
			'success_probability' => $success_probability,
			'success_probability_amount' => $success_probability_amount,
			'partial_payment' => $partial_payment,
			'full_payment' => $full_payment,
			'accounted_date' => $accounted_date,
			'passport_issued_city' => $passport_issued_city,
			])){
				echo '1';
			}else{
				echo '0';
			}
	}
	
	public function update_aml(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		$Contract_Generating_User= (!empty($inputs['Contract_Generating_User']))? $inputs['Contract_Generating_User'] : '';
		$closing_date= (!empty($inputs['closing_date']))? $inputs['closing_date'] : '';
		$listng_unit_number= (!empty($inputs['listng_unit_number']))? $inputs['listng_unit_number'] : '';
		$Documentation_Check_In_Process= (!empty($inputs['Documentation_Check_In_Process']))? $inputs['Documentation_Check_In_Process'] : '';
		$Documentation_Check_Approved= (!empty($inputs['Documentation_Check_Approved']))? $inputs['Documentation_Check_Approved'] : '';
		$Documentation_Check_Not_Approved= (!empty($inputs['Documentation_Check_Not_Approved']))? $inputs['Documentation_Check_Not_Approved'] : '';
		$Contact_Details_Verification_In_Process = (!empty($inputs['Contact_Details_Verification_In_Process']))? $inputs['Contact_Details_Verification_In_Process'] : '';
		$Contact_Details_Verified= (!empty($inputs['Contact_Details_Verified']))? $inputs['Contact_Details_Verified'] : '';
		$Contact_Details_Not_Verified= (!empty($inputs['Contact_Details_Not_Verified']))? $inputs['Contact_Details_Not_Verified'] : '';
		$KYC_Completed = (!empty($inputs['KYC_Completed']))? $inputs['KYC_Completed'] : '';
		$AM_KYC_Not_Completed= (!empty($inputs['AM_KYC_Not_Completed']))? $inputs['AM_KYC_Not_Completed'] : '';
		$Client_Type= (!empty($inputs['Client_Type']))? $inputs['Client_Type'] : '';
		$Purchase_as= (!empty($inputs['Purchase_as']))? $inputs['Purchase_as'] : '';
		$Sold_As= (!empty($inputs['Sold_As']))? $inputs['Sold_As'] : '';
		$Case_with_AMI_Consultants= (!empty($inputs['Case_with_AMI_Consultants']))? $inputs['Case_with_AMI_Consultants'] : '';
		$Brith= (!empty($inputs['Brith']))? $inputs['Brith'] : '';
		$Age= (!empty($inputs['Age']))? $inputs['Age'] : '';
		$Residence= (!empty($inputs['Residence']))? $inputs['Residence'] : '';
		$Passport= (!empty($inputs['Passport']))? $inputs['Passport'] : '';
		$Severity= (!empty($inputs['Severity']))? $inputs['Severity'] : '';
		

		if(Deals::where('id', $inputs['id'])->update([
			'Contract_Generating_User' => $Contract_Generating_User,
			'closing_date' => $closing_date,
			'listng_unit_number' => $listng_unit_number,
			'Documentation_Check_In_Process'=> $Documentation_Check_In_Process,
			'Documentation_Check_Approved' => $Documentation_Check_Approved,
			'Documentation_Check_Not_Approved' => $Documentation_Check_Not_Approved,
			'Contact_Details_Verification_In_Process' => $Contact_Details_Verification_In_Process,
			'Contact_Details_Verified' => $Contact_Details_Verified,
			'Contact_Details_Not_Verified' =>  $Contact_Details_Not_Verified,
			'KYC_Completed' => $KYC_Completed,
			'AM_KYC_Not_Completed' => $AM_KYC_Not_Completed ,
			'Client_Type' => $Client_Type,
			'Purchase_as' => $Purchase_as ,
			'Sold_As' =>  $Sold_As,
			'Case_with_AMI_Consultants' => $Case_with_AMI_Consultants ,
			'Brith' => $Brith ,
			'Age' =>  $Age,
			'Residence' => $Residence,
			'Passport' => $Passport,
			'Severity' =>  $Severity,
		])){
				echo '1';
			}else{
				echo '0';
			}
	}

	public function update_transfer(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		$Sales_Price= (!empty($inputs['Sales_Price']))? $inputs['Sales_Price'] : '';
		$Representing= (!empty($inputs['Representing']))? $inputs['Representing'] : '';
		$Probabiltiy= (!empty($inputs['Probabiltiy']))? $inputs['Probabiltiy'] : '';
		$Original_Price= (!empty($inputs['Original_Price']))? $inputs['Original_Price'] : '';
		$Closing= (!empty($inputs['Closing']))? $inputs['Closing'] : '';
		$Developer= (!empty($inputs['Developer']))? $inputs['Developer'] : '';
		$Due_to_Developer= (!empty($inputs['Due_to_Developer']))? $inputs['Due_to_Developer'] : '';
		$Sellers= (!empty($inputs['Sellers']))? $inputs['Sellers'] : '';


		if(Deals::where('id', $inputs['id'])->update([
			'Sales_Price' => $Sales_Price,
			'Representing' => $Representing,
			'Probabiltiy' => $Probabiltiy,
			'Closing' => $Closing,
			'Original_Price' => $Original_Price,
			'Developer' => $Developer,
			'Due_to_Developer' => $Due_to_Developer,
			'Sellers' => $Sellers,
	])){
				echo '1';
			}else{
				echo '0';
			}
	}

	public function update_commission(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		$Tenanat= (!empty($inputs['Tenanat']))? $inputs['Tenanat'] : '';
		$Landlord= (!empty($inputs['Landlord']))? $inputs['Landlord'] : '';
		$Amount= (!empty($inputs['Amount']))? $inputs['Amount'] : '';
		$Party_Commision= (!empty($inputs['Party_Commision']))? $inputs['Party_Commision'] : '';
		$Agency_Contact= (!empty($inputs['Agency_Contact']))? $inputs['Agency_Contact'] : '';
		$Party_Name = (!empty($inputs['Party_Name']))? $inputs['Party_Name'] : '';

		if(Deals::where('id', $inputs['id'])->update([
			'Tenanat' => $Tenanat,
			'Landlord' => $Landlord,
			'Amount' => $Amount,
			'Party_Commision' => $Party_Commision,
			'Agency_Contact' => $Agency_Contact,
			'Party_Name' => $Party_Name,
			
			])){
				echo '1';
			}else{
				echo '0';
			}
	}

	public function update_multi(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		$Closing_Broker= (!empty($inputs['Closing_Broker']))? $inputs['Closing_Broker'] : '';
		$split_amount= (!empty($inputs['split_amount']))? $inputs['split_amount'] : '';
		$Third_Broker= (!empty($inputs['Third_Broker']))? $inputs['Third_Broker'] : '';
		$Third_broker_split_amount= (!empty($inputs['Third_broker_split_amount']))? $inputs['Third_broker_split_amount'] : '';
		$Second_Broker= (!empty($inputs['Second_Broker']))? $inputs['Second_Broker'] : '';
		$Second_broker_split_amount= (!empty($inputs['Second_broker_split_amount']))? $inputs['Second_broker_split_amount'] : '';
		$Fourth_broker_split_amount= (!empty($inputs['Fourth_broker_split_amount']))? $inputs['Fourth_broker_split_amount'] : '';
		$Fourth_broker= (!empty($inputs['Fourth_broker']))? $inputs['Fourth_broker'] : '';
		

		if(Deals::where('id', $inputs['id'])->update([
			'Closing_Broker' => $Closing_Broker,
			'split_amount' => $split_amount,
			'Third_Broker' => $Third_Broker,
			'Third_broker_split_amount' => $Third_broker_split_amount,
			'Second_Broker' => $Second_Broker,
			'Second_broker_split_amount' => $Second_broker_split_amount,
			'Fourth_broker_split_amount' => $Fourth_broker_split_amount,
			'Fourth_broker' => $Fourth_broker,
		])){
				echo '1';
			}else{
				echo '0';
			}
	}

	public function update_closing(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		$Deposit_Date= (!empty($inputs['Deposit_Date']))? $inputs['Deposit_Date'] : '';
		$Money_Amount= (!empty($inputs['Money_Amount']))? $inputs['Money_Amount'] : '';
		$Agreement_Date= (!empty($inputs['Agreement_Date']))? $inputs['Agreement_Date'] : '';
		$Created_By =(!empty($inputs['Created_By']))? $inputs['Created_By'] : '';
		$closing_checklist =(!empty($inputs['closing_checklist']))? $inputs['closing_checklist'] : '';

		if(Deals::where('id', $inputs['id'])->update([
			'Deposit_Date' => $Deposit_Date,
			'Money_Amount' => $Money_Amount,
			'Agreement_Date' => $Agreement_Date,
			'Created_By' => $Created_By,
			'closing_checklist' => $closing_checklist,
			
			])){
				echo '1';
			}else{
				echo '0';
			}
	}
	public function dealdelete($id)
    {
    	
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
    	
        $decrypted_id = Crypt::decryptString($id);

        $deal = Deals::findOrFail($decrypted_id);
        
		\File::delete(public_path() .'/upload/testimonial/'.$deal->t_user_image.'.jpg');
		 
		$deal->delete();
		
        \Session::flash('flash_message', 'Deleted');

        return redirect()->back();

    }

	public function addnew(Request $request){ 
    	
    	$data =  \Input::except(array('_token')) ;
	    
	    $inputs = $request->all();
	    
	    $rule=array(
		        'title' => 'required',
		        'slug' => 'required',
		     	'name' => 'required',
				'email' => 'required',
				'phone' => 'required',
	           'message' => 'required',
				'heading' => 'required',
		        'image_name' => 'mimes:jpg,jpeg,gif,png' 
		   		 );
	    
	   	 $validator = \Validator::make($data,$rule);
 
        if ($validator->fails()){
          
            return redirect()->back()->withErrors($validator)->withInput();
        } 
	      
		if(!empty($inputs['id'])){
           
            $lead = Leads::findOrFail($inputs['id']);

        }else{

            $lead = new Leads;

        }
	//Slide image
		$t_user_image = $request->file('t_user_image');
		 
        if(!empty($t_user_image)){
            ini_set('memory_limit', '-1');
            if(!empty($lead->imageurl)){
          
            }
            $tmpFilePath = public_path().'/upload/leads/';

            $hardPath =  str_slug($inputs['title'], '-').'-'.md5(time());
			
            $img = Image::make($t_user_image);
            $img->save($tmpFilePath.$hardPath.'.jpg');
             
            $lead->imageurl = $hardPath;
             
        }
		$lead->title = $inputs['title'];
		$lead->slug = $inputs['slug'];
		$lead->sub_title = $inputs['heading'];
		$lead->name = $inputs['name'];
		$lead->email = $inputs['email'];
       $lead->phone = $inputs['phone'];
	   $lead->message = $inputs['message'];
	   $lead->property_id = $inputs['property_id'];
		$lead->descriptions = addslashes($inputs['descriptions']);		 
		  
		$lead->seo_title = (!empty($inputs['seo_title']))? $inputs['seo_title'] : '';		 
		$lead->seo_keywork = (!empty($inputs['seo_keywork']))? $inputs['seo_keywork'] : '';		 
		$lead->seo_description = (!empty($inputs['seo_description']))? $inputs['seo_description'] : '';
		
	    $lead->save();
		
		if(!empty($inputs['id'])){

            \Session::flash('flash_message', 'Changes Saved');

            return \Redirect::back();
        }else{

            \Session::flash('flash_message', 'Added');

            return \Redirect::back();

        }		        
    } 
	
	public function adddeal()    { 
        
        $u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
		}
		$deal = Deals::orderBy('id','desc')->get();
          
        return view('admin.pages.deals' ,compact('deal'));
    }
	
    public function add_deal(Request $request){
		$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		$Closing_IDs = (!empty($inputs['Closing_IDs']))? $inputs['Closing_IDs'] : '';
		$Listing = (!empty($inputs['Listing']))? $inputs['Listing'] : '';
		$Buyers = (!empty($inputs['Buyers']))? $inputs['Buyers'] : '';
		$Sellers = (!empty($inputs['Sellers']))? $inputs['Sellers'] : '';
		$Sales_Price = (!empty($inputs['Sales_Price']))? $inputs['Sales_Price'] : '';
		$Target_Closing = (!empty($inputs['Target_Closing']))? $inputs['Target_Closing'] : '';
		$Closing = (!empty($inputs['Closing']))? $inputs['Closing'] : '';
		$Closing_Status = (!empty($inputs['Closing_Status']))? $inputs['Closing_Status'] : '';
		$Contact_Details_Verified = (!empty($inputs['Contact_Details_Verified']))? $inputs['Contact_Details_Verified'] : '';
		$unknown = (!empty($inputs['unknown']))? $inputs['unknown'] : '';
		
		if(empty($deals->deal)){
			$deal = new Deals;
		}
		// if(!empty($deals->deal)){
		// 	$deal = $deals->deal;
		// }else{
		// 	$deal = $deal;
		// }
		$deal->Closing_IDs	= $Closing_IDs;
		$deal->Listing      = $Listing;
		$deal->Buyers    	= $Buyers;
		$deal->Sellers    	= $Sellers;
		$deal->Sales_Price 	= $Sales_Price;
		$deal->Target_Closing 	= $Target_Closing;
		$deal->Closing 	= $Closing;
		$deal->Closing_Status 	= $Closing_Status;
		$deal->Contact_Details_Verified 	= $Contact_Details_Verified;
		$deal->unknown 	= $unknown;
		
		if($deal->save()){
			echo $deal->id;
		}else{
			echo $deal->id;
		}
	}
}