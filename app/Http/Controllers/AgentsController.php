<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Properties; 
use App\Models\Projects;
use App\Models\Webcontrol;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
class AgentsController extends Controller{
    public function index(){  
		$agents = User::where('usertype', 'Agents')
              ->where('status', '1')
              ->orderByRaw("FIELD(id, 109, 91) DESC")
              ->get();
		$page = Webcontrol::where('slug','agents')->first();
        return view('pages.agents',compact('agents', 'page'));
    }
    public function agent_details($id){
        //$id = Crypt::decryptString($id);   
        $agent = User::where('email', $id)->first();
        if(empty($agent->id)){
            abort('404');
        }
        $id=$agent->id;
        $query = Projects::where('status','1')->where('agent_id',$id);
		if(!empty($_GET['short_by'])){
		    $query->orderBy($_GET['short_by'], 'desc');  
	    }else{
	        $query->orderBy('id', 'desc');   
	    }
		$count = $query->count();
		$projects = $query->take(2)->inRandomOrder()->get();
		// Properties 
		$query1 = Properties::where('status','1')->where('agent_id',$id)->inRandomOrder();
		if(!empty($_GET['short_by'])){
		    $query1->orderBy($_GET['short_by'], 'desc');  
	    }else{
	       // $query1->orderBy('id', 'desc');   
	    }	
		$count1 = $query1->count();
		$properties = $query1->take(6)->get();
        return view('pages.agent_details',compact('agent','projects','count','properties', 'count1'));
    }
}