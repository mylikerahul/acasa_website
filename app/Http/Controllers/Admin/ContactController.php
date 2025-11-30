<?php
namespace App\Http\Controllers\Admin;
use Auth;
use App\Models\Projects;
use App\Models\Internationaldevelopers;
use App\Models\User;
use App\Employee;
use App\Models\Agent;
use App\Models\Agency;
use App\Company;
use App\Models\Contactdevelopers;
use App\Models\Contactvendors;
use App\Individual;
use App\Models\Lead_comments;
use App\Models\Properties;
use App\Models\PropertyGallery;
use App\Models\Enquire;
use App\Models\ContactUs;
use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Mail;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\URL;
class ContactController extends MainAdminController{
   public function __construct(){
		 $this->middleware('auth');	
		
		 parent::__construct();
         
   }
   public function company_add(Request $request){
        $inputs = $request->all();
		if(!empty($inputs['search'])){
			$company = Company::findOrFail($inputs['search']);
			$company->id = (!empty($inputs['search']))? $inputs['search'] : '';
		}else{
			$company = new Company();
			$company->cuid = (!empty($inputs['cuid']))? $inputs['cuid'] : '';
		}
		$company->company_field = (!empty($inputs['company_field']))? $inputs['company_field'] : '';
		$company->company_name = (!empty($inputs['company_name']))? $inputs['company_name'] :'';
		$company->email = (!empty($inputs['email']))? $inputs['email'] :'';
		$company->trade_licence = (!empty($inputs['trade_licence']))? $inputs['trade_licence'] :'';
		$company->owner_name = (!empty($inputs['owner_name']))? $inputs['owner_name'] :'';
		$company->mobile = (!empty($inputs['mobile']))? $inputs['mobile'] :'';
		if($company->save()){
			echo $company->id;
		}else{
			echo "0";
		}
   }
   public function getcontacts(Request $request){
      $search = $request->search;
      if($search == ''){
         $employees = ContactUs::orderby('name','desc')
		 ->select('id','name', 'email')
		 ->where('name', '!=','')
		 ->limit(10)->get();
      }else{
		$employees = ContactUs::select('id','name', 'email', 'phone', 'landline')
		->where('name', 'like', '%' .$search . '%')
		->orWhere('email', 'like', '%' .$search . '%')
		->where('name', '!=','')
		->limit(10)->orderby('name','asc')->get();
      }

      $response = array();
      foreach($employees as $employee){
		$emails = (!empty($employee->email))? $employee->email : '';
		$email = array();
		if (strpos($emails, ',') !== false) {
			$email = explode(',',$emails);
		}else{
		   $email[] = $emails; 
		}
		$email = $email[0];
		//
		$phones = (!empty($employee->phone))? $employee->phone : '';
		$phone = array();
		if (strpos($phones, ',') !== false) {
			$phone = explode(',',$phones);
		}else{
		   $phone[] = $phones; 
		}
		$phone = $phone[0];
         $response[] = array(
              "id"=>$employee->id,
              "text"=>$employee->name
         );
      }
      return response()->json($response); 
   }
   public function getcompany(Request $request){
      $search = $request->search;
      if($search == ''){
         $employees = Company::orderby('company_name','desc')->where('company_name', '!=','')->limit(5)->get();
      }else{
		$employees = Company::where('company_name', 'like', '%' .$search . '%')
					->orWhere('owner_name', 'like', '%' .$search . '%')
					->orWhere('email', 'like', '%' .$search . '%')
					->orWhere('mobile', 'like', '%' .$search . '%')
					->orWhere('owner_name', 'like', '%' .$search . '%')
					->where('company_name', '!=','')->limit(5)
					->orderby('company_name','asc')->get();
      }
	  
      $response = array();
      foreach($employees as $employee){
         $response[] = array(
              "id"=>$employee->id,
              "text"=>$employee->company_name.' - '.$employee->owner_name.' - '.$employee->email.' - '.$employee->mobile
         );
      }
      return response()->json($response); 
   }
   public function getdeveloper(Request $request){
      $search = $request->search;
      if($search == ''){
         $employees = Contactdevelopers::orderby('developer','desc')->select('id','developer', 'email')->where('developer', '!=','')->limit(5)->get();
      }else{
		$employees = Contactdevelopers::select('id','developer', 'email')->where('developer', 'like', '%' .$search . '%')->orWhere('email', 'like', '%' .$search . '%')->where('developer', '!=','')->limit(5)->orderby('developer','asc')->get();
      }
      $response = array();
      foreach($employees as $employee){
         $response[] = array(
              "id"=>$employee->id,
              "text"=>$employee->developer
         );
      }
      return response()->json($response); 
   }
   public function getvendor(Request $request){
      $search = $request->search;
      if($search == ''){
         $employees = Contactvendors::orderby('vendor','desc')->select('id','vendor', 'email')->where('vendor', '!=','')->limit(5)->get();
      }else{
		$employees = Contactvendors::select('id','vendor', 'email')->where('vendor', 'like', '%' .$search . '%')->orWhere('email', 'like', '%' .$search . '%')->where('vendor', '!=','')->limit(5)->orderby('vendor','asc')->get();
      }
      $response = array();
      foreach($employees as $employee){
         $response[] = array(
              "id"=>$employee->id,
              "text"=>$employee->vendor
         );
      }
      return response()->json($response); 
   }
   public function getagents(Request $request){
      $search = $request->search;
	  
      if($search == ''){
         $employees = Agent::where('name', '!=','')->limit(5)->get();
      }else{
		$employees = Agent::where('name', 'like', '%' .$search . '%')
			->orWhere('orn', 'like', '%' .$search . '%')
			->orWhere('brn', 'like', '%' .$search . '%')
			->orWhere('aos', 'like', '%' .$search . '%')
			->orWhere('mobile', 'like', '%' .$search . '%')
			->orWhere('email', 'like', '%' .$search . '%')
			->where('name', '!=','')
			->limit(5)
			->orderby('nam','asc')
			->get();
      }
      $response = array();
      foreach($employees as $employee){
         $response[] = array(
              "id"=>$employee->id,
              "text"=>$employee->name .'('. $employee->email.')'
         );
      }
      return response()->json($response); 
   }
   public function getagency(Request $request){
      $search = $request->search;
      if($search == ''){
         $employees = Agency::where('office_name', '!=','')->limit(5)->get();
      }else{
		$employees = Agency::where('email', 'like', '%' .$search . '%')
			->orWhere('owner_name', 'like', '%' .$search . '%')
			->orWhere('office_name', 'like', '%' .$search . '%')
			->orWhere('orn', 'like', '%' .$search . '%')
			->orWhere('phone', 'like', '%' .$search . '%')
			->where('office_name', '!=','')
			->limit(5)
			->orderby('office_name','asc')
			->get();
      }
      $response = array();
      foreach($employees as $employee){
         $response[] = array(
              "id"=>$employee->id,
              "text"=>$employee->office_name .'('. $employee->owner_name.') Email -'. $employee->email
         );
      }
      return response()->json($response); 
   }
   public function getuseragents(Request $request){
      $search = $request->search;
      if($search == ''){
         $employees = User::where('usertype', 'agents')->select('id','full_name')->where('full_name', '!=','')->limit(5)->get();
      }else{
		$employees = User::select('id','full_name')
			->where('full_name', 'like', '%' .$search . '%')
			->orWhere('email', 'like', '%' .$search . '%')
			->where('full_name', '!=','')
			->where('usertype', 'agents')
			->limit(5)
			->orderby('full_name','asc')
			->get();
      }
      $response = array();
      foreach($employees as $employee){
         $response[] = array(
              "id"=>$employee->id,
              "text"=>$employee->full_name 
         );
      }
      return response()->json($response); 
   }
   public function getemployee(Request $request){
      $search = $request->search;
      if($search == ''){
         $employees = Employee::select('id','first_name', 'last_name')->where('first_name', '!=','')->limit(5)->get();
      }else{
		$employees = Employee::select('id','first_name', 'last_name')
					->where('first_name', 'like', '%' .$search . '%')
					->orWhere('email', 'like', '%' .$search . '%')
					->where('first_name', '!=','')
					->limit(5)
					->orderby('first_name','asc')
					->get();
      }
      $response = array();
      foreach($employees as $employee){
         $response[] = array("id"=>$employee->id, "text"=>$employee->first_name .' '. $employee->last_name);
      }
      return response()->json($response);
   }
   public function getprojectbyid(Request $request){
      $id = $request->id;
	  $project = Projects::where('id', $request->id)->first();
	  return response()->json($project); 
   }
   public function getcompanybyid(Request $request){
      $id = $request->id;
	  $Company = Company::where('id', $request->id)->first();
	  return response()->json($Company); 
   }
   public function getemployeebyid(Request $request){
      $id = str_replace('ae_','',$request->id);
	  $Company = Employee::where('id', $id)->first();
	  return response()->json($Company); 
   }
   public function getdeveloperbyid(Request $request){
      $id = $request->id;
	  $Company = Contactdevelopers::where('id', $request->id)->first();
	  return response()->json($Company); 
   }
   public function getvendorbyid(Request $request){
      $id = $request->id;
	  $Contactvendors = Contactvendors::where('id', $request->id)->first();
	  return response()->json($Contactvendors); 
   }
   public function getagencybyid(Request $request){
      $id = $request->id;
	  $agency = Agency::where('id', $request->id)->first();
	  return response()->json($agency); 
   }
   public function individual_add(Request $request){
        $inputs = $request->all();
		if(!empty($inputs['search'])){
			$company = Individual::findOrFail($inputs['search']);
			$company->id = (!empty($inputs['search']))? $inputs['search'] : '';
		}else{
			$company = new Individual();
			$company->cuid = (!empty($inputs['cuid']))? $inputs['cuid'] : '';
		}
		$company->your_role = (!empty($inputs['your_role']))? $inputs['your_role'] : '';
		$company->your_name = (!empty($inputs['your_name']))? $inputs['your_name'] :'';
		$company->email = (!empty($inputs['email']))? $inputs['email'] :'';
		$company->referral = (!empty($inputs['referral']))? $inputs['referral'] :'';
		$company->owner_name = (!empty($inputs['owner_name']))? $inputs['owner_name'] :'';
		$company->mobile = (!empty($inputs['mobile']))? $inputs['mobile'] :'';
		if($company->save()){
			echo $company->id;
		}else{
			echo "0";
		}
	}
   public function getindividual(Request $request){
      $search = $request->search;
      if($search == ''){
         $employees = Individual::orderby('your_name','desc')->select('id','your_name', 'owner_name')->where('your_name', '!=','')->limit(5)->get();
      }else{
		$employees = Individual::select('id','your_name', 'owner_name')->where('your_name', 'like', '%' .$search . '%')->orWhere('mobile', 'like', '%' .$search . '%')->orWhere('email', 'like', '%' .$search . '%')->where('your_name', '!=','')->limit(5)->orderby('your_name','asc')->get();
      }
      $response = array();
      foreach($employees as $employee){
         $response[] = array(
              "id"=>$employee->id,
              "text"=>$employee->your_name
         );
      }
      return response()->json($response); 
   }
   public function getindividualbyid(Request $request){
      $id = $request->id;
	  $Company = Individual::where('id', $request->id)->first();
	  return response()->json($Company); 
   }
   public function employee_add(Request $request){
    	$data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		$search = (!empty($inputs['search']))? $inputs['search'] : array();
		$first_name = (!empty($inputs['first_name']))? $inputs['first_name'] : '';
		$last_name 	= (!empty($inputs['last_name']))? $inputs['last_name'] : '';
		$email 		= (!empty($inputs['email']))? $inputs['email'] : '';
		$mobile 	= (!empty($inputs['mobile']))? $inputs['mobile'] : '';
		$orn_number = (!empty($inputs['orn_number']))? $inputs['orn_number'] : '';
		$languages 	= (!empty($inputs['languages']))? $inputs['languages'] : '';
		$cuid = (!empty($inputs['cuid']))? $inputs['cuid'] : '';
		$res = array();
		if((empty($search)) && ($first_name !='')){
			foreach($first_name as $key => $val){
				$fn = (!empty($val))? $val : '';
				$ln = (!empty($last_name[$key]))? $last_name[$key] : '';
				$name = $fn.' '.$ln;
				$el = (!empty($email[$key]))? $email[$key] : '';
				$mo = (!empty($mobile[$key]))? $mobile[$key] : '';
				$on = (!empty($orn_number[$key]))? $orn_number[$key] : '';
				$lang = (!empty($languages[$key]))? $languages[$key] : 'Arabic';
				//, 'mobile'=>$mo
				$where_arr = array('email'=>$el);
				$inse_updt = array('cuid'=>$cuid,'first_name'=>$fn,'last_name'=>$ln,'email'=>$el,'mobile'=>$mo,'orn_number'=>$on,'languages'=>$lang);
				if($user=Employee::updateOrCreate($where_arr,$inse_updt)){
					$res[] = 1;
					$search[] = $user->id;
				}else{
					$res[] = 2;
				}
			}
		}
		$connected_agents = '';
		if(!empty($search)){
			$connected_agents= implode(',',$search);
		}
		$html = '<div class="row m-0 g-0"><div class="col-12 pb-12 pt-16 pl-16 pr-16 btn_hover">';
		$agets = Employee::whereIn('id', $search)->orderBy('id', 'desc')->get();
		foreach($agets as $agent){
			$first_name = (!empty($agent->first_name))? $agent->first_name : '';
			$last_name = (!empty($agent->last_name))? $agent->last_name : '';
			$email = (!empty($agent->email))? $agent->email : '';
			$mobile = (!empty($agent->mobile))? $agent->mobile : '';
			$html .='<div class="bor-8 b-1-e4 p-16 list-inline w-100 mb-4 btn_outline" id="ae_'.$agent->id.'">
				<div class="list-inline-item pr-8">
					<span class="br-200 bg-d1 fw-500 fs-16 lh-24 c-15 text-center pt-7 pb-7 pl-1 pr-1 w-100 mw-38 mh-38">'.strtoupper(substr($first_name, 0,1)).''.strtoupper(substr($last_name, 0,1)).'</span>
				</div>
				<div class="list-inline-item">
					<div class="lh-19 fw-500 fs-13 c-10 w-100">'.ucfirst($first_name) .' '. ucfirst($last_name) .'</div>
					<span class="pr-20">
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M14.6668 3.99996C14.6668 3.26663 14.0668 2.66663 13.3335 2.66663H2.66683C1.9335 2.66663 1.3335 3.26663 1.3335 3.99996M14.6668 3.99996V12C14.6668 12.7333 14.0668 13.3333 13.3335 13.3333H2.66683C1.9335 13.3333 1.3335 12.7333 1.3335 12V3.99996M14.6668 3.99996L8.00016 8.66663L1.3335 3.99996" stroke="#667085" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg><a class="link fs-12 c-00 lh-18 fw-400 pl-6 pr-20" href="mailto:'.$email.'">'.$email.'</a>
					</span>
					<span>
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M14.6463 12.22C14.6463 12.46 14.593 12.7067 14.4797 12.9467C14.3663 13.1867 14.2197 13.4134 14.0263 13.6267C13.6997 13.9867 13.3397 14.2467 12.933 14.4134C12.533 14.58 12.0997 14.6667 11.633 14.6667C10.953 14.6667 10.2263 14.5067 9.45967 14.18C8.69301 13.8534 7.92634 13.4134 7.16634 12.86C6.39967 12.3 5.67301 11.68 4.97967 10.9934C4.29301 10.3 3.67301 9.57337 3.11967 8.81337C2.57301 8.05337 2.13301 7.29337 1.81301 6.54004C1.49301 5.78004 1.33301 5.05337 1.33301 4.36004C1.33301 3.90671 1.41301 3.47337 1.57301 3.07337C1.73301 2.66671 1.98634 2.29337 2.33967 1.96004C2.76634 1.54004 3.23301 1.33337 3.72634 1.33337C3.91301 1.33337 4.09967 1.37337 4.26634 1.45337C4.43967 1.53337 4.59301 1.65337 4.71301 1.82671L6.25967 4.00671C6.37967 4.17337 6.46634 4.32671 6.52634 4.47337C6.58634 4.61337 6.61967 4.75337 6.61967 4.88004C6.61967 5.04004 6.57301 5.20004 6.47967 5.35337C6.39301 5.50671 6.26634 5.66671 6.10634 5.82671L5.59967 6.35337C5.52634 6.42671 5.49301 6.51337 5.49301 6.62004C5.49301 6.67337 5.49967 6.72004 5.51301 6.77337C5.53301 6.82671 5.55301 6.86671 5.56634 6.90671C5.68634 7.12671 5.89301 7.41337 6.18634 7.76004C6.48634 8.10671 6.80634 8.46004 7.15301 8.81337C7.51301 9.16671 7.85967 9.49337 8.21301 9.79337C8.55967 10.0867 8.84634 10.2867 9.07301 10.4067C9.10634 10.42 9.14634 10.44 9.19301 10.46C9.24634 10.48 9.29967 10.4867 9.35967 10.4867C9.47301 10.4867 9.55967 10.4467 9.63301 10.3734L10.1397 9.87337C10.3063 9.70671 10.4663 9.58004 10.6197 9.50004C10.773 9.40671 10.9263 9.36004 11.093 9.36004C11.2197 9.36004 11.353 9.38671 11.4997 9.44671C11.6463 9.50671 11.7997 9.59337 11.9663 9.70671L14.173 11.2734C14.3463 11.3934 14.4663 11.5334 14.5397 11.7C14.6063 11.8667 14.6463 12.0334 14.6463 12.22Z" stroke="#667085" stroke-width="1.2" stroke-miterlimit="10"/>
						</svg><a class="link fs-12 c-00 lh-18 fw-400 pl-6 pr-20" href="tel:'.$mobile.'">'.$mobile.'</a>
					</span>
				</div>
				<div class="list-inline-item pull-right">
					<a href="javascript:void(0)" class="link cl_id" data-id="'.$agent->id.'">
						<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect x="0.5" y="0.5" width="27" height="27" rx="3.5" fill="white"/><path d="M18 10L10 18M10 10L18 18" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
						<rect x="0.5" y="0.5" width="27" height="27" rx="3.5" stroke="#D0D5DD"/>
						</svg>
					</a>
				</div>
			</div>';
		}
		$html .='</div></div><input name="connected_employee" id="connected_employees" type="hidden" value="'.$connected_agents.'" />';
		echo $html;
    }
   public function getusers(Request $request){
      $search = $request->search;
      if($search == ''){
         $employees = User::where('usertype','!=','agents')->select('id','full_name')->where('full_name', '!=','')->limit(5)->get();
      }else{
		$employees = User::select('id','full_name')
			->where('full_name', 'like', '%' .$search . '%')
			->orWhere('email', 'like', '%' .$search . '%')
			->where('full_name', '!=','')
			->where('usertype','!=','agents')
			->limit(5)
			->orderby('full_name','asc')
			->get();
      }
      $response = array();
      foreach($employees as $employee){
         $response[] = array(
              "id"=>$employee->id,
              "text"=>$employee->full_name 
         );
      }
      return response()->json($response); 
   }  
   public function developer_add(Request $request){
        $inputs = $request->all();
		if(!empty($inputs['search'])){
			$cd = Contactdevelopers::findOrFail($inputs['search']);
			$cd->id =(!empty($inputs['search']))? $inputs['search'] : '';
		}else{
			$cd = new Contactdevelopers();
			$cd->cuid = (!empty($inputs['cuid']))? $inputs['cuid'] : '';
		}
		$cd->developer = (!empty($inputs['developer']))? $inputs['developer'] : '';
		$cd->project_name = (!empty($inputs['project_name']))? $inputs['project_name'] : '';
		$cd->contact_person = (!empty($inputs['contact_person']))? $inputs['contact_person'] : '';
		$cd->contract_signed_date = (!empty($inputs['contract_signed_date']))? $inputs['contract_signed_date'] : '';
		$cd->expiration_dates = (!empty($inputs['expiration_dates']))? $inputs['expiration_dates'] : '';
		$cd->mobile = (!empty($inputs['mobile']))? $inputs['mobile'] : '';
		$cd->email = (!empty($inputs['email']))? $inputs['email'] : '';
		$cd->address = (!empty($inputs['address']))? $inputs['address'] : '';
		$cd->status = (!empty($inputs['status']))? $inputs['status'] : '';
		
		if($cd->save()){
			echo $cd->id;
		}else{
			echo "0";
		}
   }
   public function vendor_add(Request $request){
        $inputs = $request->all();
		if(!empty($inputs['search'])){
			$cd = Contactvendors::findOrFail($inputs['search']);
			$cd->id =(!empty($inputs['search']))? $inputs['search'] : '';
		}else{
			$cd = new Contactvendors();
			$cd->cuid = (!empty($inputs['cuid']))? $inputs['cuid'] : '';
		}
		$cd->vendor = (!empty($inputs['vendor']))? $inputs['vendor'] : '';
		$cd->contact_person = (!empty($inputs['contact_person']))? $inputs['contact_person'] : '';
		$cd->contract_signed_date = (!empty($inputs['contract_signed_date']))? $inputs['contract_signed_date'] : '';
		$cd->expiration_dates = (!empty($inputs['expiration_dates']))? $inputs['expiration_dates'] : '';
		$cd->mobile = (!empty($inputs['mobile']))? $inputs['mobile'] : '';
		$cd->email = (!empty($inputs['email']))? $inputs['email'] : '';
		$cd->address = (!empty($inputs['address']))? $inputs['address'] : '';
		$cd->status = (!empty($inputs['status']))? $inputs['status'] : '';
		
		if($cd->save()){
			echo $cd->id;
		}else{
			echo "0";
		}
   }
}