<?php

namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\User;
use App\Models\Enquire;
use App\Models\ContactUs;
use App\Models\Lead_comments;
use App\Models\Column_action;
use Carbon\Carbon;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\URL;
class InquiriesController extends MainAdminController{
	public function __construct(){
		$this->middleware('auth');
		parent::__construct();
		}
		public function dataAjax(Request $request){
			$data = [];
			if($request->has('q')){
				$search = $request->q;
				$data =ContactUs::select("id","name", "email", "phone")
				->where('name','LIKE',"%$search%")
				->orwhere('email','LIKE',"%$search%")
				->Orwhere('phone','LIKE',"%$search%")
				->get();
			}
			return response()->json($data);
		}
    public function inquirieslist(Request $request){
		$u_type = Auth::User()->usertype;
		if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
			\Session::flash('flash_message', 'Access denied!');
			return redirect('dashboard');
		}
		if($_POST){
			$inputs = $request->all();
			Column_action::where('module_name', 'inquires')->update(['status'=>0]);
			if(!empty($inputs['cols'])){
				foreach($inputs['cols'] as $k=>$v){
					$cols = Column_action::findOrFail($k);
					if($v =='yes'){ $v = 1;}
					if($v =='no'){ $v = 0;}
					Column_action::where('id', $k)->update(['status'=>$v]);
				}
			}
		}
		$column = 'enquire.id';
		$order = 'desc';
		if(!empty($_REQUEST['id'])){
			if($_REQUEST['id'] == 'asc'){
				$column = 'enquire.id';
				$order = 'asc';
			}
			if($_REQUEST['id'] == 'desc'){
				$column = 'enquire.id';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['name'])){
			if($_REQUEST['name'] == 'asc'){
				$column = 'contact_us.name';
				$order = 'asc';
			}
			if($_REQUEST['name'] == 'desc'){
				$column = 'contact_us.name';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['phone'])){
			if($_REQUEST['phone'] == 'asc'){
				$column = 'contact_us.phone';
				$order = 'asc';
			}
			if($_REQUEST['phone'] == 'desc'){
				$column = 'contact_us.phone';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['email'])){
			if($_REQUEST['email'] == 'asc'){
				$column = 'contact_us.email';
				$order = 'asc';
			}
			if($_REQUEST['email'] == 'desc'){
				$column = 'contact_us.email';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['created_at'])){
			if($_REQUEST['created_at'] == 'asc'){
				$column = 'enquire.created_at';
				$order = 'asc';
			}
			if($_REQUEST['created_at'] == 'desc'){
				$column = 'enquire.created_at';
				$order = 'desc';
			}
		}

		$u_inquiries = Enquire::where('enquire.lead_status', 0)->select('enquire.*')
		->leftJoin('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
		->orderBy($column, $order)->paginate(10);
		if(isset($_GET['keyword'])){
			if(!empty($_GET['keyword'])){
				$u_inquiries = Enquire::SearchByKeyword($_GET['keyword'])->select('enquire.*')->orderBy('enquire.id','desc')->paginate(500);
			}
		}
		$unassigned = Enquire::where('enquire.lead_status', 0)->select('enquire.*')
		->leftJoin('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
		->get()->count();
		return view('admin.pages.inquiries',compact('u_inquiries', 'unassigned'));
	}
	public function load_more_inquiries(Request $request){
		$order_column = $request->input('order_column');
		
		if($order_column == 'name'){
			$order_column = 'contact_us.name';
		}else if($order_column == 'phone'){
			$order_column = 'contact_us.phone';
		}else if($order_column == 'email'){
			$order_column = 'contact_us.email';
		}else{
			$order_column = 'enquire.'.$order_column;
		}
		
		$column = (!empty($request->input('column')))? 'enquire.'.$request->input('column') : '';
		$value = (!empty($request->input('value')))? $request->input('value') : '';
		
		$order_order = $request->input('order_order');
		$count = $request->input('count');
		if($column != '' && $value !=''){
			$u_inquiries = DB::table('enquire')->where($column, $value)
			->join('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
			->orderBy($order_column, $order_order)
			->offset($count)->limit(10)->select('enquire.*')->get();
		}else{
			$u_inquiries = DB::table('enquire')->join('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
			->orderBy($order_column, $order_order)
			->offset($count)->limit(10)->select('enquire.*')->get();
		}

		echo load_inquiry_tr($u_inquiries);
	}
	public function inquirieslist_all(Request $request){
		$u_type = Auth::User()->usertype;
		if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
			\Session::flash('flash_message', 'Access denied!');
			return redirect('dashboard');
		}
		if($_POST){
			$inputs = $request->all();
			Column_action::where('module_name', 'inquires')->update(['status'=>0]);
			if(!empty($inputs['cols'])){
				foreach($inputs['cols'] as $k=>$v){
					$cols = Column_action::findOrFail($k);
					if($v =='yes'){ $v = 1;}
					if($v =='no'){ $v = 0;}
					Column_action::where('id', $k)->update(['status'=>$v]);
				}
			}
		}
		$column = 'enquire.id';
		$order = 'desc';
		if(!empty($_REQUEST['id'])){
			if($_REQUEST['id'] == 'asc'){
				$column = 'enquire.id';
				$order = 'asc';
			}
			if($_REQUEST['id'] == 'desc'){
				$column = 'enquire.id';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['name'])){
			if($_REQUEST['name'] == 'asc'){
				$column = 'contact_us.name';
				$order = 'asc';
			}
			if($_REQUEST['name'] == 'desc'){
				$column = 'contact_us.name';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['phone'])){
			if($_REQUEST['phone'] == 'asc'){
				$column = 'contact_us.phone';
				$order = 'asc';
			}
			if($_REQUEST['phone'] == 'desc'){
				$column = 'contact_us.phone';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['email'])){
			if($_REQUEST['email'] == 'asc'){
				$column = 'contact_us.email';
				$order = 'asc';
			}
			if($_REQUEST['email'] == 'desc'){
				$column = 'contact_us.email';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['created_at'])){
			if($_REQUEST['created_at'] == 'asc'){
				$column = 'enquire.created_at';
				$order = 'asc';
			}
			if($_REQUEST['created_at'] == 'desc'){
				$column = 'enquire.created_at';
				$order = 'desc';
			}
		}
		$inquirieslist = Enquire::orderBy('id','desc')->orderBy('id', 'desc')->paginate(10);
		return view('admin.pages.inquiries_all',compact('inquirieslist'));
	}
	public function load_more_inquiries_inquirieslist_all(Request $request){
		$order_column = $request->input('order_column');
		
		if($order_column == 'name'){
			$order_column = 'contact_us.name';
		}else if($order_column == 'phone'){
			$order_column = 'contact_us.phone';
		}else if($order_column == 'email'){
			$order_column = 'contact_us.email';
		}else{
			$order_column = 'enquire.'.$order_column;
		}
		
		$column = (!empty($request->input('column')))? 'enquire.'.$request->input('column') : '';
		$value = (!empty($request->input('value')))? $request->input('value') : '';
		
		$order_order = $request->input('order_order');
		$count = $request->input('count');
		if($column != '' && $value !=''){
			$inquirieslist = DB::table('enquire')->where($column, $value)
			->join('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
			->orderBy($order_column, $order_order)
			->offset($count)->limit(10)->select('enquire.*')->get();
		}else{
			$inquirieslist = DB::table('enquire')->join('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
			->orderBy($order_column, $order_order)
			->offset($count)->limit(10)->select('enquire.*')->get();
		}

		echo load_inquiry_tr($inquirieslist);
	}
	public function inquirieslist_not_contactable(Request $request){
		$u_type = Auth::User()->usertype;
		if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
			\Session::flash('flash_message', 'Access denied!');
			return redirect('dashboard');
		}
		if($_POST){
			$inputs = $request->all();
			Column_action::where('module_name', 'inquires')->update(['status'=>0]);
			if(!empty($inputs['cols'])){
				foreach($inputs['cols'] as $k=>$v){
					$cols = Column_action::findOrFail($k);
					if($v =='yes'){ $v = 1;}
					if($v =='no'){ $v = 0;}
					Column_action::where('id', $k)->update(['status'=>$v]);
				}
			}
		}
		$column = 'enquire.id';
		$order = 'desc';
		if(!empty($_REQUEST['id'])){
			if($_REQUEST['id'] == 'asc'){
				$column = 'enquire.id';
				$order = 'asc';
			}
			if($_REQUEST['id'] == 'desc'){
				$column = 'enquire.id';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['name'])){
			if($_REQUEST['name'] == 'asc'){
				$column = 'contact_us.name';
				$order = 'asc';
			}
			if($_REQUEST['name'] == 'desc'){
				$column = 'contact_us.name';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['phone'])){
			if($_REQUEST['phone'] == 'asc'){
				$column = 'contact_us.phone';
				$order = 'asc';
			}
			if($_REQUEST['phone'] == 'desc'){
				$column = 'contact_us.phone';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['email'])){
			if($_REQUEST['email'] == 'asc'){
				$column = 'contact_us.email';
				$order = 'asc';
			}
			if($_REQUEST['email'] == 'desc'){
				$column = 'contact_us.email';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['created_at'])){
			if($_REQUEST['created_at'] == 'asc'){
				$column = 'enquire.created_at';
				$order = 'asc';
			}
			if($_REQUEST['created_at'] == 'desc'){
				$column = 'enquire.created_at';
				$order = 'desc';
			}
		}
		$notcontactables = Enquire::where('enquire.lead_status', 2)
		->leftJoin('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
		->orderBy($column, $order)->paginate(10);
		//$notcontactables = Enquire::where('lead_status', 2)->orderBy('id', 'desc')->paginate(10);
		return view('admin.pages.inquiries_not_contactable',compact('notcontactables'));
	}
	public function load_more_inquiries_notcontactable(Request $request){
		$order_column = $request->input('order_column');
		
		if($order_column == 'name'){
			$order_column = 'contact_us.name';
		}else if($order_column == 'phone'){
			$order_column = 'contact_us.phone';
		}else if($order_column == 'email'){
			$order_column = 'contact_us.email';
		}else{
			$order_column = 'enquire.'.$order_column;
		}
		
		$column = (!empty($request->input('column')))? 'enquire.'.$request->input('column') : '';
		$value = (!empty($request->input('value')))? $request->input('value') : '';
		
		$order_order = $request->input('order_order');
		$count = $request->input('count');
		if($column != '' && $value !=''){
			$notcontactables = DB::table('enquire')->where($column, $value)
			->join('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
			->orderBy($order_column, $order_order)
			->offset($count)->limit(10)->select('enquire.*')->get();
		}else{
			$notcontactables = DB::table('enquire')->join('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
			->orderBy($order_column, $order_order)
			->offset($count)->limit(10)->select('enquire.*')->get();
		}

		echo load_inquiry_tr($notcontactables);
	}
	public function inquirieslist_searching(Request $request){
		$u_type = Auth::User()->usertype;
		if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
			\Session::flash('flash_message', 'Access denied!');
			return redirect('dashboard');
		}
		if($_POST){
			$inputs = $request->all();
			Column_action::where('module_name', 'inquires')->update(['status'=>0]);
			if(!empty($inputs['cols'])){
				foreach($inputs['cols'] as $k=>$v){
					$cols = Column_action::findOrFail($k);
					if($v =='yes'){ $v = 1;}
					if($v =='no'){ $v = 0;}
					Column_action::where('id', $k)->update(['status'=>$v]);
				}
			}
		}
		$column = 'enquire.id';
		$order = 'desc';
		if(!empty($_REQUEST['id'])){
			if($_REQUEST['id'] == 'asc'){
				$column = 'enquire.id';
				$order = 'asc';
			}
			if($_REQUEST['id'] == 'desc'){
				$column = 'enquire.id';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['name'])){
			if($_REQUEST['name'] == 'asc'){
				$column = 'contact_us.name';
				$order = 'asc';
			}
			if($_REQUEST['name'] == 'desc'){
				$column = 'contact_us.name';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['phone'])){
			if($_REQUEST['phone'] == 'asc'){
				$column = 'contact_us.phone';
				$order = 'asc';
			}
			if($_REQUEST['phone'] == 'desc'){
				$column = 'contact_us.phone';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['email'])){
			if($_REQUEST['email'] == 'asc'){
				$column = 'contact_us.email';
				$order = 'asc';
			}
			if($_REQUEST['email'] == 'desc'){
				$column = 'contact_us.email';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['created_at'])){
			if($_REQUEST['created_at'] == 'asc'){
				$column = 'enquire.created_at';
				$order = 'asc';
			}
			if($_REQUEST['created_at'] == 'desc'){
				$column = 'enquire.created_at';
				$order = 'desc';
			}
		}
		$searchings = Enquire::where('enquire.lead_status', 3)
		->leftJoin('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
		->orderBy($column, $order)->paginate(10);
		//$searchings = Enquire::where('lead_status', 3)->orderBy('id', 'desc')->paginate(10);
		return view('admin.pages.inquiries_searching',compact('searchings'));
	}
	public function load_more_inquiries_searching(Request $request){
		$order_column = $request->input('order_column');
		
		if($order_column == 'name'){
			$order_column = 'contact_us.name';
		}else if($order_column == 'phone'){
			$order_column = 'contact_us.phone';
		}else if($order_column == 'email'){
			$order_column = 'contact_us.email';
		}else{
			$order_column = 'enquire.'.$order_column;
		}
		
		$column = (!empty($request->input('column')))? 'enquire.'.$request->input('column') : '';
		$value = (!empty($request->input('value')))? $request->input('value') : '';
		
		$order_order = $request->input('order_order');
		$count = $request->input('count');
		if($column != '' && $value !=''){
			$searchings = DB::table('enquire')->where($column, $value)
			->join('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
			->orderBy($order_column, $order_order)
			->offset($count)->limit(10)->select('enquire.*')->get();
		}else{
			$searchings = DB::table('enquire')->join('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
			->orderBy($order_column, $order_order)
			->offset($count)->limit(10)->select('enquire.*')->get();
		}

		echo load_inquiry_tr($searchings);
	}
	public function inquirieslist_viewings(Request $request){
		$u_type = Auth::User()->usertype;
		if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
			\Session::flash('flash_message', 'Access denied!');
			return redirect('dashboard');
		}
		if($_POST){
			$inputs = $request->all();
			Column_action::where('module_name', 'inquires')->update(['status'=>0]);
			if(!empty($inputs['cols'])){
				foreach($inputs['cols'] as $k=>$v){
					$cols = Column_action::findOrFail($k);
					if($v =='yes'){ $v = 1;}
					if($v =='no'){ $v = 0;}
					Column_action::where('id', $k)->update(['status'=>$v]);
				}
			}
		}
		$column = 'enquire.id';
		$order = 'desc';
		if(!empty($_REQUEST['id'])){
			if($_REQUEST['id'] == 'asc'){
				$column = 'enquire.id';
				$order = 'asc';
			}
			if($_REQUEST['id'] == 'desc'){
				$column = 'enquire.id';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['name'])){
			if($_REQUEST['name'] == 'asc'){
				$column = 'contact_us.name';
				$order = 'asc';
			}
			if($_REQUEST['name'] == 'desc'){
				$column = 'contact_us.name';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['phone'])){
			if($_REQUEST['phone'] == 'asc'){
				$column = 'contact_us.phone';
				$order = 'asc';
			}
			if($_REQUEST['phone'] == 'desc'){
				$column = 'contact_us.phone';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['email'])){
			if($_REQUEST['email'] == 'asc'){
				$column = 'contact_us.email';
				$order = 'asc';
			}
			if($_REQUEST['email'] == 'desc'){
				$column = 'contact_us.email';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['created_at'])){
			if($_REQUEST['created_at'] == 'asc'){
				$column = 'enquire.created_at';
				$order = 'asc';
			}
			if($_REQUEST['created_at'] == 'desc'){
				$column = 'enquire.created_at';
				$order = 'desc';
			}
		}
		$viewings = Enquire::where('enquire.lead_status', 4)
		->leftJoin('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
		->orderBy($column, $order)->paginate(10);
		//$viewings = Enquire::where('lead_status', 4)->orderBy('id', 'desc')->paginate(10);
		return view('admin.pages.inquiries_viewings',compact('viewings'));
	}
	public function load_more_inquiries_viewings(Request $request){
		$order_column = $request->input('order_column');
		
		if($order_column == 'name'){
			$order_column = 'contact_us.name';
		}else if($order_column == 'phone'){
			$order_column = 'contact_us.phone';
		}else if($order_column == 'email'){
			$order_column = 'contact_us.email';
		}else{
			$order_column = 'enquire.'.$order_column;
		}
		
		$column = (!empty($request->input('column')))? 'enquire.'.$request->input('column') : '';
		$value = (!empty($request->input('value')))? $request->input('value') : '';
		
		$order_order = $request->input('order_order');
		$count = $request->input('count');
		if($column != '' && $value !=''){
			$viewings = DB::table('enquire')->where($column, $value)
			->join('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
			->orderBy($order_column, $order_order)
			->offset($count)->limit(10)->select('enquire.*')->get();
		}else{
			$viewings = DB::table('enquire')->join('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
			->orderBy($order_column, $order_order)
			->offset($count)->limit(10)->select('enquire.*')->get();
		}

		echo load_inquiry_tr($viewings);
	}
	public function inquirieslist_useroffer(Request $request){
		$u_type = Auth::User()->usertype;
		if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
			\Session::flash('flash_message', 'Access denied!');
			return redirect('dashboard');
		}
		if($_POST){
			$inputs = $request->all();
			Column_action::where('module_name', 'inquires')->update(['status'=>0]);
			if(!empty($inputs['cols'])){
				foreach($inputs['cols'] as $k=>$v){
					$cols = Column_action::findOrFail($k);
					if($v =='yes'){ $v = 1;}
					if($v =='no'){ $v = 0;}
					Column_action::where('id', $k)->update(['status'=>$v]);
				}
			}
		}
		$column = 'enquire.id';
		$order = 'desc';
		if(!empty($_REQUEST['id'])){
			if($_REQUEST['id'] == 'asc'){
				$column = 'enquire.id';
				$order = 'asc';
			}
			if($_REQUEST['id'] == 'desc'){
				$column = 'enquire.id';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['name'])){
			if($_REQUEST['name'] == 'asc'){
				$column = 'contact_us.name';
				$order = 'asc';
			}
			if($_REQUEST['name'] == 'desc'){
				$column = 'contact_us.name';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['phone'])){
			if($_REQUEST['phone'] == 'asc'){
				$column = 'contact_us.phone';
				$order = 'asc';
			}
			if($_REQUEST['phone'] == 'desc'){
				$column = 'contact_us.phone';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['email'])){
			if($_REQUEST['email'] == 'asc'){
				$column = 'contact_us.email';
				$order = 'asc';
			}
			if($_REQUEST['email'] == 'desc'){
				$column = 'contact_us.email';
				$order = 'desc';
			}
		}else if(!empty($_REQUEST['created_at'])){
			if($_REQUEST['created_at'] == 'asc'){
				$column = 'enquire.created_at';
				$order = 'asc';
			}
			if($_REQUEST['created_at'] == 'desc'){
				$column = 'enquire.created_at';
				$order = 'desc';
			}
		}
		$underoffers = Enquire::where('enquire.lead_status', 5)
		->leftJoin('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
		->orderBy($column, $order)->paginate(10);
		//$underoffers = Enquire::where('lead_status', 5)->orderBy('id', 'desc')->paginate(10);
		return view('admin.pages.inquiries_useroffer',compact('underoffers'));
	}
	public function load_more_inquiries_underoffers(Request $request){
		$order_column = $request->input('order_column');
		
		if($order_column == 'name'){
			$order_column = 'contact_us.name';
		}else if($order_column == 'phone'){
			$order_column = 'contact_us.phone';
		}else if($order_column == 'email'){
			$order_column = 'contact_us.email';
		}else{
			$order_column = 'enquire.'.$order_column;
		}
		
		$column = (!empty($request->input('column')))? 'enquire.'.$request->input('column') : '';
		$value = (!empty($request->input('value')))? $request->input('value') : '';
		
		$order_order = $request->input('order_order');
		$count = $request->input('count');
		if($column != '' && $value !=''){
			$underoffers = DB::table('enquire')->where($column, $value)
			->join('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
			->orderBy($order_column, $order_order)
			->offset($count)->limit(10)->select('enquire.*')->get();
		}else{
			$underoffers = DB::table('enquire')->join('contact_us', 'enquire.contact_id', '=', 'contact_us.id')
			->orderBy($order_column, $order_order)
			->offset($count)->limit(10)->select('enquire.*')->get();
		}

		echo load_inquiry_tr($underoffers);
	}
	public function add_new(Request $request){
        $u_type = Auth::User()->usertype;
        $inputs = $request->all();
	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('dashboard');
        }
        if($_POST){
                $data= array();
                $enq = new Enquire;
                $data['contact_id']            = (!empty($inputs['contact_id']))? $inputs['contact_id'] : NULL;
                $data['listing_type']          = (!empty($inputs['listing_type']))? $inputs['listing_type'] : NULL;
                $data['exclusive_status']      = (!empty($inputs['exclusive_status']))? $inputs['exclusive_status'] : NULL;
                $data['construction_status']   = (!empty($inputs['construction_status']))? $inputs['construction_status'] : NULL;
                $data['country']               = (!empty($inputs['country_id']))? $inputs['country_id'] : NULL;
                $data['state_id']              = (!empty($inputs['state_id']))? $inputs['state_id'] : NULL;
                $data['community_id']          = (!empty($inputs['community_id']))? $inputs['community_id'] : NULL;
                $data['sub_community_id']      = (!empty($inputs['sub_community_id']))? $inputs['sub_community_id'] : NULL;
                $data['project_id']            = (!empty($inputs['project_id']))? $inputs['project_id'] : NULL;
                $data['building']              = (!empty($inputs['building']))? $inputs['building'] : NULL;
                $data['price_min']             = (!empty($inputs['price_min']))? $inputs['price_min'] : NULL;
                $data['price_max']             = (!empty($inputs['price_max']))? $inputs['price_max'] : NULL;
                $data['bedroom_min']           = (!empty($inputs['bedroom_min']))? $inputs['bedroom_min'] : NULL;
                $data['bedroom_max']           = (!empty($inputs['bedroom_max']))? $inputs['bedroom_max'] : NULL;
                $data['contact_source']        = (!empty($inputs['contact_source']))? $inputs['contact_source'] : NULL;
                $data['lead_source']           = (!empty($inputs['lead_source']))? $inputs['lead_source'] : NULL;
                $data['item_type']             = (!empty($inputs['item_type']))? $inputs['item_type'] : NULL;
                $data['property_id']           = (!empty($inputs['property_id']))? $inputs['property_id'] : NULL;
                $data['project_item_id']       = (!empty($inputs['project_item_id']))? $inputs['project_item_id'] : NULL;
                $data['message']               = (!empty($inputs['message']))? $inputs['message'] : NULL;
                $data['type']                  = 'manual_enquiry';
    		    $image_name='';
                if($request->file('property_image')){
                    ini_set('memory_limit', '-1');
                    $t_user_image = $request->file('property_image');
                    $tmpFilePath = public_path().'/upload/enquery/';
                    $hardPath =  $request->file('property_image')->getClientOriginalName();
                    $img = Image::make($t_user_image);
                    $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                    $image_name = $hardPath;                  
                }
                $data['property_image']        = $image_name;
        	    if($enq->insert($data)){
        	        \Session::flash('flash_message', 'New Enquiry has been added..');
                    return redirect()->back()->withInput();
        	    }
        }
    }
	public function add_new_inquiry(Request $request){
		$u_type = Auth::User()->usertype;
		$inputs = $request->all();
		if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
			\Session::flash('flash_message', 'Access denied!');
			return redirect('dashboard');
		}
		if($_POST){
			$data= array();
			$enq = new Enquire;
			$data['contact_id']         = (!empty($inputs['contact_id']))? $inputs['contact_id'] : NULL;
			$data['name']            	= (!empty($inputs['name']))? $inputs['name'] : NULL;
			$data['salutaion']          = (!empty($inputs['salutaion']))? $inputs['salutaion'] : NULL;
			$data['designation']        = (!empty($inputs['designation']))? $inputs['designation'] : NULL;
			$data['company']            = (!empty($inputs['company']))? $inputs['company'] : NULL;
			$data['nationality']        = (!empty($inputs['nationality']))? $inputs['nationality'] : NULL;
			$data['linkedin']           = (!empty($inputs['linkedin']))? $inputs['linkedin'] : NULL;
			$data['facebook']           = (!empty($inputs['facebook']))? $inputs['facebook'] : NULL;
			$data['instagram']          = (!empty($inputs['instagram']))? $inputs['instagram'] : NULL;
			$data['contact_type']       = (!empty($inputs['contact_type']))? $inputs['contact_type'] : NULL;
			$data['surname']            = (!empty($inputs['surname']))? $inputs['surname'] : NULL;
			$data['landline']           = (!empty($inputs['landline']))? $inputs['landline'] : NULL;
			$data['mobile']             = (!empty($inputs['mobile']))? $inputs['mobile'] : NULL;
			$data['email']              = (!empty($inputs['email']))? $inputs['email'] : NULL;
			$data['profile']            = (!empty($inputs['profile']))? $inputs['profile'] : NULL;
			$data['type']               = 'manual_enquiry';
			if($enq->insert($data)){
				\Session::flash('flash_message', 'New Enquiry has been added..');
				return redirect()->back()->withInput();
			}
		}
	}
	public function add_update_enq(Request $request, $id=null){
		$u_type = Auth::User()->usertype;
		$inputs = $request->all();
		if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
			\Session::flash('flash_message', 'Access denied!');
			return redirect('dashboard');
		}
		if(!empty($id)){
			$id = Crypt::decryptString($id);
			$contact = Enquire::findOrFail($id);
		}
		if($_POST){
			$contact->listing_type          = (!empty($inputs['listing_type']))? $inputs['listing_type'] : NULL;
			$contact->exclusive_status      = (!empty($inputs['exclusive_status']))? $inputs['exclusive_status'] : NULL;
			$contact->construction_status   = (!empty($inputs['construction_status']))? $inputs['construction_status'] : NULL;
			$contact->country               = (!empty($inputs['country_id']))? $inputs['country_id'] : NULL;
			$contact->state_id              = (!empty($inputs['state_id']))? $inputs['state_id'] : NULL;
			$contact->community_id          = (!empty($inputs['community_id']))? $inputs['community_id'] : NULL;
			$contact->sub_community_id      = (!empty($inputs['sub_community_id']))? $inputs['sub_community_id'] : NULL;
			$contact->project_id            = (!empty($inputs['project_id']))? $inputs['project_id'] : NULL;
			$contact->building              = (!empty($inputs['building']))? $inputs['building'] : NULL;
			$contact->price_min             = (!empty($inputs['price_min']))? $inputs['price_min'] : NULL;
			$contact->price_max             = (!empty($inputs['price_max']))? $inputs['price_max'] : NULL;
			$contact->bedroom_min           = (!empty($inputs['bedroom_min']))? $inputs['bedroom_min'] : NULL;
			$contact->bedroom_max           = (!empty($inputs['bedroom_max']))? $inputs['bedroom_max'] : NULL;
			$contact->contact_source        = (!empty($inputs['contact_source']))? $inputs['contact_source'] : NULL;
			$contact->lead_source           = (!empty($inputs['lead_source']))? $inputs['lead_source'] : NULL;
			$contact->item_type             = (!empty($inputs['item_type']))? $inputs['item_type'] : NULL;
			$contact->property_id           = (!empty($inputs['property_id']))? $inputs['property_id'] : NULL;
			$contact->project_item_id       = (!empty($inputs['project_item_id']))? $inputs['project_item_id'] : NULL;
			$contact->contact_date          = (!empty($inputs['contact_date']))? $inputs['contact_date'] : NULL;
			$contact->message               = (!empty($inputs['message']))? $inputs['message'] : NULL;
			$image_name='';
			if($request->file('property_image')){
				ini_set('memory_limit', '-1');
				$t_user_image = $request->file('property_image');
				$tmpFilePath = public_path().'/upload/enquery/';
				$hardPath =  $request->file('property_image')->getClientOriginalName();
				$img = Image::make($t_user_image);
				$img->fit(1170, 650)->save($tmpFilePath.$hardPath);
				$image_name = $hardPath;
			}
			$contact->property_image = $image_name;
			$contact->save();
        }
	    if(!empty($id)){
			$contact = Enquire::Where('id',$id)->first();
            return view('admin.pages.add_update_enquiry',compact('contact'));
	    }else{
	       return view('admin.pages.add_update_enquiry'); 
	    }
    }
	public function update_priority(Request $request){
        $u_type = Auth::User()->usertype;
        $inputs = $request->all();
	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
            \Session::flash('flash_message', 'Access denied!');
            return redirect('dashboard');
        }
        $decrypted_id = Crypt::decryptString($inputs['id']);
        $contact = Enquire::findOrFail($decrypted_id);
        if($_POST){
            $column = $inputs['column'];
            $value = $inputs['value'];
			$contact->$column = $value;
            $msg = array();
			if($contact->save()){
    	        $cu = User::where('id', Auth::User()->id)->first();
	            if($value == 1){ $value='Not Yet contacted'; }
                if($value == 2){ $value='Not contactable'; }
				if($value == 3){ $value='Searching'; }
				if($value == 4){ $value='Viewing'; }
				if($value == 5){ $value='Under offer'; }
                if($value == 6){ $value='Transacted'; }
				if($value == 7){ $value='Lost'; }
    	         $data = array(
					'p_id'=> $decrypted_id,
					'send_by' => Auth::User()->id,
					'send_date' => Carbon::now(),
					'comment' => $cu->full_name .' has updated '.ucwords(str_replace('_', ' ', $column)). ' as '.$value,'status' =>1);
                $insert_id = Lead_comments::insertGetId($data);
                $com = Lead_comments::where('id', $insert_id)->first();
                $cu = User::where('id', $com->send_by)->first();
                $u_img =(!empty($cu->image_icon))? 'public/upload/members/'.$cu->image_icon.'-s.jpg' : 'public/upload/no-image.png';
                $html ='<div class="col-sm-12 p-0 border-bottom"><div class="col-sm-12 pt-10 p-0"><div class="col-sm-1 p-0"><img class="img-responsive img-circle" src="'.URL::to('/').'/'.$u_img.'" style="height: 40px;"></div><div class="col-sm-11 pr-0"><div class="col-sm-10 p-0"><a href="#" style="" class="disc_user p-0">'.$cu->full_name.'</a><p>'. date("M d", strtotime($com->send_date)).' has commented</p></div></div></div><div class="clearfix"></div><div class="col-sm-11 pull-right pr-0 mb-20"><p>'.$com->comment.'</p></div></div>';
                $msg['html'] = $html;
                $msg['msg'] = 'Comment Inserted Successfully..';
    	    }
    	    return response()->json($msg);
        }
    }
	public function delete($id){
    	$decrypted_id = Crypt::decryptString($id);
        $contact = Enquire::findOrFail($decrypted_id);
		$contact->delete();
        \Session::flash('flash_message', 'Deleted');
        return redirect()->back();
    }
}
