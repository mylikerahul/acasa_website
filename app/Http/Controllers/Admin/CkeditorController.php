<?php
namespace App\Http\Controllers\Admin;

use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Input;
use Validator;


class CkeditorController extends MainAdminController{
    public function __construct(){
		 $this->middleware('auth');
		 parent::__construct();
    }
	public function create(){
		return view('editor');
	}
	public function store(Request $request){
		$data =  \Input::except(array('_token')) ;
		$rule=array('upload' => 'mimes:jpg,jpeg,gif,png,webp');
	    
	   	 $validator = \Validator::make($data,$rule);
 
        if ($validator->fails()){
            echo 'We support only jpg, jpeg, gif, png and webp.';
        }
		if($request->hasFile('upload')){
			$originName = $request->file('upload')->getClientOriginalName();
			$fileName = pathinfo($originName, PATHINFO_FILENAME);
			$extension = $request->file('upload')->getClientOriginalExtension();
			$fileName = $fileName.'_'.time().'.'.$extension;
			$request->file('upload')->move(public_path('/upload/editor/'), $fileName);
			$CKEditorFuncNum = $request->input('CKEditorFuncNum');
			$url = url('public/upload/editor/'.$fileName);
			$response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url')</script>";
			echo $response;
		}
	}
}