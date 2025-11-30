<?php
use App\Models\Settings;
use App\Models\User;
use App\Models\Developers;
use App\Models\Internationaldevelopers;
use App\Models\Currency;
use App\Models\Minareaunit;
use App\Models\City_data;
use App\Models\Community_data;
use App\Models\Sub_community_data;
use App\Models\Project_data;
use App\Models\Property_locations;
use App\Models\Media;
use App\Models\SavedProperty;
use App\Models\City;
use App\Models\Target;
use App\Models\State;
use App\Models\SubCommunity;
use App\Models\Community;
use App\Models\Lifestyle;
use App\Models\Column_action;
use App\Models\Country;
use App\Models\Properties;
use App\Models\Projects;
use App\Models\Types;
use App\Models\Menus;
use App\Models\MenuItems;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

if (!function_exists('str_slug')) {
    function str_slug($string, $separator = '-')
    {
        return Str::slug($string, $separator);
    }
}
if (!function_exists('str_limit')) {
    function str_limit($string, $limit = 100, $end = '...') {
        return Str::limit($string, $limit, $end);
    }
}
if (! function_exists('getcong')) {

    function getcong($key)
    {
    	 
        $settings = Settings::findOrFail('1'); 

        return $settings->$key;
    }
}
if (!function_exists('classActivePath')) {
    function classActivePath($path)
    {
        $path = explode('.', $path);
        $segment = 2;
        foreach($path as $p) {
            if((request()->segment($segment) == $p) == false) {
                return '';
            }
            $segment++;
        }
        return ' active';
    }
}
if (!function_exists('classActivePathPublic')) {
    function classActivePathPublic($path)
    {
        $path = explode('.', $path);
        $segment = 1;
        foreach($path as $p) {
            if((request()->segment($segment) == $p) == false) {
                return '';
            }
            $segment++;
        }
        return ' current';
    }
}
if (!function_exists('classActiveUserMenu')) {
    function classActiveUserMenu($path)
    {
        $path = explode('.', $path);
        $segment = 1;
        foreach($path as $p) {
            if((request()->segment($segment) == $p) == false) {
                return '';
            }
            $segment++;
        }
        return 'active';
    }
}
if (! function_exists('getUserInfo')) {
	function getUserInfo($id) 
	{ 
		return User::find($id);
	}
}
if (! function_exists('getDeveloperInfo')) {
	function getDeveloperInfo($id) 
	{ 
		return Developers::find($id);
	}
}
if (! function_exists('getINTDeveloperInfo')) {
	function getINTDeveloperInfo($id) 
	{ 
		return Internationaldevelopers::find($id);
	}
}
if (! function_exists('countPropertyType')) {
	function countPropertyType($type_id) 
	{ 
		return Properties::where(['status'=>1,'property_type'=>$type_id])->count();
	}
}
if (! function_exists('PropertyTypeName')) {
	function getPropertyTypeName($id) 
	{ 
		return Types::find($id);
	}
}
if (! function_exists('lifestyle_byid')) {
	function lifestyle_byid($id) 
	{ 
		return Lifestyle::find($id);
	}
}
function format_price($price, $post = 1){
    if ($post === 1)
    {
        $formatted_price = number_format($price, 0, ',', ',');
    } else {
        $formatted_price = number_format($price, 0);
    }

    return $formatted_price;
}
if (! function_exists('getMenuInfo')) {
    function getMenuInfo($id) 
    { 
        return Menus::find($id);
    }
}
if (! function_exists('getSubmenuInfo')) {
    function getSubmenuInfo($id) 
    { 
        //return MenuItems::find($id);
        return DB::table('admin_menu_items')->select('label','link','image_icon','parent')->where('parent', $id)->get();
    }
}
if (! function_exists('get_amenity_name')) {
    function get_amenity_name($id) 
    { 
        //return MenuItems::find($id);
        $res =  DB::table('commercial_amenities')->select('name')->where('id', $id)->first();
        if($res){
            $name = $res->name;
        }else{
            $name = '';
        }
        return $name;
    }
}
if (! function_exists('blocks')) {
    function blocks($slug){ 
		return DB::table('blocks')->select('title','heading','url','descriptions','order', 'imageurl')->where('slug', $slug)->get();
    }
}
if (! function_exists('comm_blocks')) {
    function comm_blocks($slug,$country) 
    { 
		return DB::table('blocks')->select('heading','url','descriptions','order', 'imageurl')->where(['slug'=> $slug, 'country'=>$country])->get();
    }
}
if (! function_exists('block')) {
    function block($slug){ 
		return DB::table('blocks')->select('title','heading','url','own_video_url', 'descriptions','order', 'imageurl')->where('slug', $slug)->first();
    }
}
if(!function_exists('property_gallery')){
	function property_gallery($id){
		//return DB::table('property_gallery')->where('property_id',$id)->get();
		return DB::table('property_gallery')->where('property_id',$id)->skip(1)->take(3)->get();
	}
}
if(!function_exists('get_rule_status')){
	function get_rule_status($type, $col){
	    $col_val = 0; 
		$res = DB::table('user_permission')->where('user_type', $type)->select($col)->first();
		if(!empty($res->$col)){
		    $col_val = $res->$col;
		}
		return $col_val;
	}
}
if(!function_exists('has_permission')){
	function has_permission($module){
	    $modules = array('property', 'project', 'enquiry','activity','transaction','content','reporting', 'hr','location', 'user','testimonial', 'control');
	    $u_type = Auth::User()->usertype;
	    $check = in_array($module, $modules);
	    if($u_type == 'Admin'){
	        return true;
	    }else{
    	    if(in_array($module, $modules)){
    	        $col_c =$module .'_create';
    	        $col_u =$module .'_update';
    	        $col_r =$module .'_read';
    	        $col_d =$module .'_delete';
    	        $p = DB::table('user_permission')->select($col_c,$col_u,$col_r,$col_d)->where('user_type', $u_type)->first();
    	        if(!empty($p->$col_c) == 1 || !empty($p->$col_u) == 1 || !empty($p->$col_r) == 1 || !empty($p->$col_d) == 1){
    	            return true;
    	        }
    	    }else{
    	        $p = DB::table('user_permission')->select($module)->where($module, 1)->where('user_type', $u_type)->first();
    	        if(!empty($p->$module) == 1){
    	            return true;
    	        }
    	    }
	    }
	}
}
/////////////////////////////////////
if (! function_exists('get_currency_id')) {
	function get_currency_id($id) 
	{ 
		return Currency::find($id);
	}
}
if (! function_exists('get_currency')) {
	function get_currency() 
	{ 
		return Currency::all();
	}
}
if (! function_exists('get_area_size_id')) {
	function get_area_size_id($id){ 
		return Minareaunit::find($id);
	}
}
if (! function_exists('get_lifestyle_id')) {
	function get_lifestyle_id($id){ 
		return Lifestyle::find($id);
	}
}
if (! function_exists('get_country_id')) {
	function get_country_id($id=null){ 
	    if(!empty($id)){
		    return Country::find($id);
	    }else{
	        return Country::orderby('name')->get();
	    }
	}
}
if (! function_exists('get_country')) {
	function get_country(){ 
		return Country::where('status', 1)->orderBy('name')->get();
	}
}
if(! function_exists('get_state')){
	function get_state($id=null){ 
	    if(!empty($id)){
	        if($id == 250){
	            return City_data::where('country_id', $id)->orderBy('name')->get();
	        }else{
	            return State::where('country_id', $id)->orderBy('name')->get();     
	        }
	    }else{
	      return State::where('status', 1)->orderBy('name')->get();  
	    }
	}
}
if (! function_exists('get_community_id')){
	function get_community_id($id){ 
		return Community::orWhere(['community_id'=>$id,'name'=>$id,'id'=>$id])->where('status', 1)->first();
	}
}

if(! function_exists('get_community')){
	function get_community($id=null){ 
	    if(!empty($id)){
	      return Community::where('city_id', $id)->orderBy('name')->get();  
	    }else{
	     return Community::where('status', 1)->orderBy('name')->get();   
	    }
	}
}
if(! function_exists('get_community_unique')){
	function get_community_unique(){ 
	    $communs = DB::table("community")->select('community.id','community.community_id','community.name', 
	    DB::raw("(SELECT count(*) as count FROM project_listing WHERE project_listing.city_id = community.community_id) as city_count"))
	    ->distinct('community.name')->where('community.status', 1)->orderBy('city_count', 'DESC')->get();   
	    
	    $cats = array();
	    foreach($communs as $commun){
	        if($commun->city_count > 5){
	            $cats[$commun->community_id] = $commun->name;
	        }
	    }
	    return $cats;
	}
}
if(! function_exists('get_developer_unique')){
	function get_developer_unique(){ 
	    $communs = DB::table("internationaldevelopers as dev")->select('dev.id','dev.name', 
	    DB::raw("(SELECT count(*) as count FROM project_listing WHERE project_listing.developer_id = dev.id) as city_count"))
	    ->distinct('dev.name')->where('dev.status', 1)->orderBy('city_count', 'DESC')->get();   
	    
	    $cats = array();
	    foreach($communs as $commun){
	        if($commun->city_count > 5){
	            $cats[$commun->id] = $commun->name;
	        }
	    }
	    return $cats;
	}
}
if (! function_exists('get_sub_community_id')) {
	function get_sub_community_id($id){ 
		return SubCommunity::find($id);
	}
}
if (! function_exists('get_sub_community')) {
	function get_sub_community(){ 
		return SubCommunity::where('status', 1)->orderBy('name')->get();
	}
}
if (! function_exists('count_community_by_community_id')) {
	function count_community_by_community_id($id){ 
		return SubCommunity::where(['status'=> 1, 'community_id'=>$id])->count();
	}
}
if (! function_exists('get_city_id')) {
	function get_city_id($id){ 
		return City::find($id);
	}
}
if (! function_exists('get_city')){
	function get_city($id=null){ 
	    if(!empty($id)){
	       return City::where('state_id', $id)->orderBy('name')->get(); 
	    }else{
	      return City::where('status', 1)->orderBy('name')->get();  
	    }
	}
}
if (! function_exists('get_city_data')) {
    function get_city_data($id=null){ 
        if(!empty($id)){
            return City_data::where('id', $id)->first();
        }else{
            return City_data::orderBy('name')->get(); 
        }
    }
}
if (! function_exists('get_city_d')) {
    function get_city_d($id=null){ 
        if(!empty($id)){
            return City_data::where('country_id', $id)->orderBy('name')->get();
        }else{
            return City_data::orderBy('name')->get(); 
        }
    }
}
if (! function_exists('get_community_data')) {
    function get_community_data($id=null){ 
        if(!empty($id)){
                return Community_data::where('id', $id)->first();
        }else{
          return Community_data::orderBy('name')->get(); 
        }
    }
}
if (! function_exists('get_community_data_byname')) {
    function get_community_data_byname($name){ 
        return Community_data::where('name', $name)->first();
    }
}
if (! function_exists('get_community_d')) {
    function get_community_d($id=null){ 
        if(!empty($id)){
                return Community_data::where('city_id', $id)->orderBy('name')->get();
        }else{
          return Community_data::orderBy('name')->get(); 
        }
    }
}
if (! function_exists('get_sub_community_data')) {
    function get_sub_community_data($id=null){ 
        if(!empty($id)){
                return Sub_community_data::where('id', $id)->first();
        }else{
          return Sub_community_data::orderBy('name')->get(); 
        }
    }
}
if (! function_exists('get_sub_community_d')) {
    function get_sub_community_d($id=null){ 
        if(!empty($id)){
                return Sub_community_data::where('community_id', $id)->orderBy('name')->get();
        }else{
          return Sub_community_data::orderBy('name')->get(); 
        }
    }
}
if (! function_exists('get_project_data')) {
    function get_project_data($id=null){ 
        if(!empty($id)){
                return Project_data::where('id', $id)->first();
        }else{
          return Project_data::orderBy('name')->get(); 
        }
    }
}
if (! function_exists('get_project_d')) {
    function get_project_d($id=null){ 
        if(!empty($id)){
                return Project_data::where('sub_community_id', $id)->orderBy('name')->get();
        }else{
          return Project_data::orderBy('name')->get(); 
        }
    }
}
if (! function_exists('get_project')) {
    function get_project($id=null){ 
        if(!empty($id)){
           return Projects::where('id', $id)->select('id', 'ProjectName')->first();
        }else{
          return Projects::where('status', 1)->select('id', 'ProjectName')->get(); 
        }
    }
}
function search_project(){
    return DB::table('project_data as pr')
                ->leftJoin('sub_community_data as scd', 'scd.id', '=', 'pr.sub_community_id')
                ->leftJoin('community_data as cd', 'cd.id', '=', 'scd.community_id')
                ->leftJoin('city_data as city', 'city.id', '=', 'cd.city_id')
                ->select('pr.id as project_id','pr.name as project_name','scd.id as sub_community_id','scd.name as sub_community_name','cd.id as community_id',
                'cd.name as community_name','city.id as city_id', 'city.name as city_name')
                ->get();
}

function id_prefix($id, $type, $item_type){
    $listing_type = (!empty($type))? $type : ''; 
    $prefix = '';
    if($type == 'manual_enquiry'){
      $prefix = 'EM';  
    }else{
        $module_type = (!empty($item_type))? $item_type : '';
        $module_id = (!empty($id))? $id : '';
        if($module_type !='' && $module_id !=''){
            if($module_type == 'project' || $module_type == 'property'){
                if($module_type == 'project'){
                    $lts = Projects::select('listing_type')->where('id', $id)->first();
                    if(!empty($lts)){
                        $lt = (!empty($lts->listing_type))? $lts->listing_type : '';
                        if($lt =='Off plan'){
                           $prefix = 'IN'; 
                        }
                        if($lt =='Resale'){
                           $prefix = 'IS'; 
                        }
                        if($lt =='Rental'){
                           $prefix = 'IR'; 
                        }
                    }
                }
                if($module_type == 'property'){
                    $lts = Properties::select('listing_type')->where('id', $id)->first();
                    if(!empty($lts)){
                        $lt = (!empty($lts->listing_type))? $lts->listing_type : '';
                        if($lt =='Off plan'){
                           $prefix = 'IN'; 
                        }
                        if($lt =='Resale'){
                           $prefix = 'IS'; 
                        }
                        if($lt =='Rental'){
                           $prefix = 'IR'; 
                        }
                    }
                } 
            }
        }else{
            if($listing_type =='' || $listing_type =='enquire'){
                $prefix = 'EN';
            }
        }
    }
    
    return $prefix;
}
function col($id){
    $col = Column_action::select('status')->where('id', $id)->first(); 
    return $col->status;
}
function num_property_bydeveloperid($id){
      return Properties::where('developer_id', $id)->where('status', 1)->count();  
}
function num_project_bydeveloperid($id){
    return Projects::where('developer_id', $id)->where('status', 1)->count(); 
}
function num_property_byprojectid($id){
    return Properties::where('project_id', $id)->where('status', 1)->count(); 
}
function get_project_byid($id){ 
    return Projects::where('id',$id)->select('ProjectName as name')->first(); 
}
function get_project_byname($name){ 
    return Projects::where('ProjectName',$name)->select('ProjectName as name', 'id')->first(); 
}
function min_price(){
    return Properties::where('status', 1)->min('price');
}
function max_price(){
    return Properties::where('status', 1)->max('price');
}
function min_area(){
    return Properties::where('status', 1)->min('area');
}
function max_area(){
    return Properties::where('status', 1)->max('area');
}
function session_property(){
    $data = session('compair_prod_property');
    $item_ids = (!empty($data))? $data : '';
    $comp_items = array();
    if (strpos($item_ids, ',') !== false) {
        $comp_items = explode(",",$item_ids);
    }else{
        if($item_ids !=''){
            $comp_items[] = $item_ids; 
        }
    }
    $comp_item = array();
    foreach($comp_items as $k=>$v){
        if($v != ''){
            $comp_item[] = $v;
        }
    }
    return $comp_item;
}
function session_project(){
    $data = session('compair_prod');
    $item_ids = (!empty($data))? $data : '';
    $comp_items = array();
    if (strpos($item_ids, ',') !== false) {
        $comp_items = explode(",",$item_ids);
    }else{
        if($item_ids !=''){
            $comp_items[] = $item_ids; 
        }
    }
    $comp_item = array();
    foreach($comp_items as $k=>$v){
        if($v != ''){
            $comp_item[] = $v;
        }
    }
    return $comp_item;
}
function bedroom($bed, $icon=null){
	$bed_icon = '';
	if($icon != 0){
		$bed_icon = url('public/assets/bed1.png');
		$bed_icon = '<div class="icon-c"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
<mask id="mask0_1530_5614" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="2" width="18" height="14">
<path d="M15.75 13.125V14.625M3 4.5C3 4.20163 3.11853 3.91548 3.3295 3.7045C3.54048 3.49353 3.82663 3.375 4.125 3.375H13.875C14.1734 3.375 14.4595 3.49353 14.6705 3.7045C14.8815 3.91548 15 4.20163 15 4.5V8.625H3V4.5ZM2.25 13.125V14.625V13.125Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M10.875 6.75H7.125C6.82663 6.75 6.54048 6.86853 6.3295 7.0795C6.11853 7.29048 6 7.57663 6 7.875V8.625H12V7.875C12 7.57663 11.8815 7.29048 11.6705 7.0795C11.4595 6.86853 11.1734 6.75 10.875 6.75Z" fill="#555555" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M1.5 9.75C1.5 9.45163 1.61853 9.16548 1.8295 8.9545C2.04048 8.74353 2.32663 8.625 2.625 8.625H15.375C15.6734 8.625 15.9595 8.74353 16.1705 8.9545C16.3815 9.16548 16.5 9.45163 16.5 9.75V13.125H1.5V9.75Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</mask>
<g mask="url(#mask0_1530_5614)">
<path d="M0 0H18V18H0V0Z" fill="#757575"/>
</g>
</svg></div> ';
	}
	if(!empty($bed)){
		$bed = str_replace('bedrooms', '', $bed);
		$bed = str_replace('Bedrooms', '', $bed);
		$bed = str_replace('Bedroom', '', $bed);
		if($bed == 'NULL' || $bed == 'null'){
			$bed = '';
		}else{
		if (str_contains($bed, 'bedroom')){
			$bed = $bed_icon .''.$bed.' Bed';
		}else{
			$bed = $bed_icon .''.$bed .' Bed';
		}
		}
	}
	return $bed;
}

function product_item($item , $col=null,$pclass=null){
	$comp_item = session_project();
	$html = '';
	$col = (!empty($col))? $col : 4;
	if(empty($pclass)){
		$pclass='pl-12 pr-12';
	}
	$id = (!empty($item->id))? $item->id : 0;
	$checked = (in_array($id, $comp_item))? 'checked="checked"':'';
	$html .='<div class="col-12 col-xl-'.$col.' col-md-'.$col.' col-xxl-'.$col.' col-sm-12 pb-36 '.$pclass.' mpl-0 pb-36 mpr-0 item_project" item-id="'.$id.'">
				<div class="w-100 project-item">
				<div class="card border-0" style="width: 100%;background-color: #000;">
				  <div class="card-header card_mobile">
					<label class="card_label" for="pro_'.$id.'">
					<input '.$checked.' type="checkbox" class="form-check-input" id="pro_'.$id.'" onclick="add_to_compair('.$id.', \'project\')"> 
					<label class="text-black" for="pro_'.$id.'"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17 1L21 5M21 5L17 9M21 5H7C5.93913 5 4.92172 5.42143 4.17157 6.17157C3.42143 6.92172 3 7.93913 3 9V11M7 23L3 19M3 19L7 15M3 19H17C18.0609 19 19.0783 18.5786 19.8284 17.8284C20.5786 17.0783 21 16.0609 21 15V13" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></label>
					</label>
				  </div>';
	$media_img_f = '';
	$fmedias = Media::where('module_id', $id)->where('module_type', 'project')->orderBy('featured','desc')->get()->take(5);
	$commu = (!empty($item->BuildingName))? $item->BuildingName : '';
	if(!empty($item->city_id)){
		$cid = get_community_data($item->city_id);
		$commu = (!empty($cid['name']))? $cid['name'] : '';
	}
	$commu = ($commu != '')? str_replace(' ', '-', strtolower($commu)).'/' : '';
	$ltype ='';
	if(!empty($item->listing_type)){
		if($item->listing_type =='Rental'){
			$ltype = 'For Rent';
		}
		if($item->listing_type =='Resale'){
			$ltype = 'For Sale';
		}
		if($item->listing_type =='Off plan'){
			$ltype = 'Off Plan';
		}
	}
	$slug = url('/dubai/'.$commu.''. $item->project_slug);
	$img_count = 0;
	//
if (!empty($fmedias)) {
    $s = 1;

    // ✅ Count valid media records
    $valid_media_count = 0;
    foreach ($fmedias as $fmedia) {
        if (!empty($fmedia->path)) {
            $valid_media_count++;
        }
    }

    $html .= '<div id="fs_' . $id . '" class="carousel slide carousel-project" data-interval="false">';

    // ✅ Show dots only if more than one item
    if ($valid_media_count > 1) {
        $html .= '<div class="carousel-indicators">';
        $i = 0;
        foreach ($fmedias as $fmedia) {
            if (!empty($fmedia->path)) {
                $activeClass = ($i === 0) ? 'active' : '';
                $ariaCurrent = ($i === 0) ? 'aria-current="true"' : '';
                $html .= '<button type="button" data-bs-target="#fs_' . $id . '" data-bs-slide-to="' . $i . '" class="' . $activeClass . '" ' . $ariaCurrent . ' aria-label="Slide ' . ($i + 1) . '"></button>';
                $i++;
            }
        }
        $html .= '</div>';
    }

    $html .= '<div class="carousel-inner">';
    foreach ($fmedias as $fmedia) {
        if (!empty($fmedia->path)) {
            $media_img_f = url('/') . '/public/upload/media/' . $fmedia->path;
            if (file_exists(public_path() . '/upload/media/' . $fmedia->path)) {
                $img_count++;
            }
            $ac_class = ($s == 1) ? 'active' : '';
            $html .= '<div class="carousel-item ' . $ac_class . '">
                <a class="link" href="' . $slug . '" target="_blank">
                <div class="crop h-active" style="background-image:url(\'' . $media_img_f . '\')"></div>
                </a>
            </div>';
        }
        $s++;
    }
    $html .= '</div>';

    // ✅ Show arrows only if more than one item
    if ($valid_media_count > 1) {
        $html .= '
        <button class="carousel-control-prev" type="button" data-bs-target="#fs_' . $id . '" data-bs-slide="prev" style="transform: matrix(-1, 0, 0, 1, 0, 0);">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10.5069 18.7071L9.79981 19.4142L8.38559 18L9.0927 17.2929L10.5069 18.7071ZM15.7998 12L16.5069 11.2929C16.8974 11.6834 16.8974 12.3166 16.5069 12.7071L15.7998 12ZM9.0927 6.70711L8.38559 6L9.79981 4.58579L10.5069 5.29289L9.0927 6.70711ZM9.0927 17.2929L15.0927 11.2929L16.5069 12.7071L10.5069 18.7071L9.0927 17.2929ZM15.0927 12.7071L9.0927 6.70711L10.5069 5.29289L16.5069 11.2929L15.0927 12.7071Z" fill="#141414"/>
            </svg>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#fs_' . $id . '" data-bs-slide="next">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10.5069 18.7071L9.79981 19.4142L8.38559 18L9.0927 17.2929L10.5069 18.7071ZM15.7998 12L16.5069 11.2929C16.8974 11.6834 16.8974 12.3166 16.5069 12.7071L15.7998 12ZM9.0927 6.70711L8.38559 6L9.79981 4.58579L10.5069 5.29289L9.0927 6.70711ZM9.0927 17.2929L15.0927 11.2929L16.5069 12.7071L10.5069 18.7071L9.0927 17.2929ZM15.0927 12.7071L9.0927 6.70711L10.5069 5.29289L16.5069 11.2929L15.0927 12.7071Z" fill="#141414"/>
            </svg>
        </button>';
    }

    $html .= '</div>';
} else {
    $building = (!empty($item->sub_community_id)) ? get_project_data($item->sub_community_id)->name : $item->building;
    $default_property = url('/public/upload/gallery/default_property.gif');
    $html .= '<a class="link" href="' . $slug . '" target="_blank">
        <img class="card-img-top h-active" alt="' . $building . '" src="' . $default_property . '">     
    </a>';
}

	//
	$html .='<!--<div class="card-body-abs">
						<span class="card-btn-white">'.$ltype.'</span>
					</div>-->
		</div>
			<div class="pt-20 pb-20 pl-12 pr-12 mpt-12 mpb-12 mpl-14 mpr-14 top-less-border">
					<div class="col-12 p-0">
						<div class="sec-1 row">';
	$cl = '';
	$uid = (!empty(Auth::user()->id))? Auth::user()->id : 0;
	if($uid !=0){
		$like = SavedProperty::where(['type'=>'project', 'user_id'=>$uid ])->where('property_id', $id)->first();
		$lpid = (!empty($like->property_id))? $like->property_id : 0;
		if($lpid == $id){
			$cl = 'clicked';
		}
	}
	if(session()->has('saved_project')){
		$data = session('saved_project');
		if(strpos($data, ',') !== false) {
			$prod_ids = explode(',',$data);
		}else{
		   $prod_ids[] = $data; 
		}
		if(in_array($id, $prod_ids)){
			$cl = 'clicked';
		}
	}
	$clicked = ($cl == 'clicked')? 'fa-heart' : 'fa-heart-o';
	$add_to_favorite = 'add_to_favorite(this, '.$id.','.$uid.', \'project\')';
	$ProjectName = (!empty($item->ProjectName))? $item->ProjectName : '';
	$plen = strlen($ProjectName);
	if($plen > 26){ 
		$ProjectName = substr($ProjectName, 0, 26).'..';
	}
	$html .='<div class="col-10 text-left p-0">
				<h5 class="m-0 pt0"><a class="link" href="'.$slug.'" target="_blank"><b class="fs-18 lh-18 m-0">'.$ProjectName.'</b></a></h5>
			</div>
			<div class="col-2 text-right p-0">
				<i style="cursor: pointer;" class="pull-right fa text-gray hart-icon '.$cl.' '.$clicked.'" onclick="'.$add_to_favorite.'"  aria-hidden="true"></i>
			</div>
			</div>';
	$address ='';
	if(!empty($item->community_id)){
		$gscd = get_sub_community_data($item->community_id);
		if(!empty($gscd->name)){
			$address = $gscd->name;
		}
	}elseif(!empty($item->city_id)){
		$gcd = get_community_data($item->city_id);
		if(!empty($gcd->name)){
			$address =$gcd->name;
		}
	}
	$html .='<div class="card-text pb-2 mh-14 lh-14 fs-14">'.$address.'</div>';
	$area_size = (!empty($item->area_size))? $item->area_size : 2;
	$asize_id = get_area_size_id($area_size);
	$area_name = (!empty($asize_id->name))? $asize_id->name : '';
	$area = (!empty($item->area))? $item->area : '';
	
	$pro_icon = '<svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M9.75 17H3.75C2.25 17 1.5 16.25 1.5 14.75V8.75C1.5 7.25 2.25 6.5 3.75 6.5H7.5V14.75C7.5 16.25 8.25 17 9.75 17Z" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M7.58249 3.5C7.52249 3.725 7.5 3.9725 7.5 4.25V6.5H3.75V5C3.75 4.175 4.425 3.5 5.25 3.5H7.58249Z" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M10.5 6.5V10.25" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M13.5 6.5V10.25" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M12.75 13.25H11.25C10.8375 13.25 10.5 13.5875 10.5 14V17H13.5V14C13.5 13.5875 13.1625 13.25 12.75 13.25Z" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M4.5 10.25V13.25" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M7.5 14.75V4.25C7.5 2.75 8.25 2 9.75 2H14.25C15.75 2 16.5 2.75 16.5 4.25V14.75C16.5 16.25 15.75 17 14.25 17H9.75C8.25 17 7.5 16.25 7.5 14.75Z" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>&nbsp;';
	$siz_icon = '<svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M6.75 17H11.25C15 17 16.5 15.5 16.5 11.75V7.25C16.5 3.5 15 2 11.25 2H6.75C3 2 1.5 3.5 1.5 7.25V11.75C1.5 15.5 3 17 6.75 17Z" stroke="#757575" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M13.5 5L4.5 14" stroke="#757575" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M13.5 8V5H10.5" stroke="#757575" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M4.5 11V14H7.5" stroke="#757575" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>';
	$area = $siz_icon.' '.$area.' '.$area_name;
	$price = (!empty($item->price))? '<span>Start Price - </span><svg width="25" height="10" viewBox="0 0 25 11" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M5.79004 8.42188L6.37109 10.5H8.39453L5.19531 0.546875H3.45215L0.191406 10.5H2.21484L2.80273 8.42188L5.79004 8.42188ZM3.27441 6.78809L4.32031 3.12402L5.33887 6.78809H3.27441ZM15.4287 6.13867V4.62109H11.3408V2.1123L16.0986 2.1123V0.546875L9.41309 0.546875L9.41309 10.5H16.1191V8.94824H11.3408V6.13867H15.4287ZM17.6709 10.5H20.3437C20.7858 10.5 21.2005 10.4453 21.5879 10.3359C21.9798 10.2266 22.3376 10.0693 22.6611 9.86426C22.9391 9.69108 23.1943 9.47689 23.4268 9.22168C23.6592 8.96191 23.862 8.67936 24.0352 8.37402C24.2174 8.03223 24.3587 7.65625 24.459 7.24609C24.5592 6.83594 24.6094 6.40072 24.6094 5.94043V5.12012C24.6094 4.6416 24.5547 4.19043 24.4453 3.7666C24.3405 3.34277 24.1901 2.9554 23.9941 2.60449C23.8255 2.31738 23.6273 2.05306 23.3994 1.81152C23.1761 1.56543 22.9209 1.35807 22.6338 1.18945C22.3057 0.984375 21.9411 0.827148 21.54 0.717773C21.139 0.603841 20.7083 0.546875 20.248 0.546875L17.6709 0.546875L17.6709 10.5ZM19.6055 2.10547H20.248C20.4805 2.10547 20.6947 2.13281 20.8906 2.1875C21.0911 2.23763 21.2734 2.31055 21.4375 2.40625C21.6517 2.53385 21.8385 2.69792 21.998 2.89844C22.1621 3.09896 22.2943 3.32682 22.3945 3.58203C22.4766 3.79622 22.5381 4.0332 22.5791 4.29297C22.6247 4.54818 22.6475 4.81934 22.6475 5.10645V5.94043C22.6475 6.24577 22.6247 6.5306 22.5791 6.79492C22.5381 7.05469 22.4766 7.29167 22.3945 7.50586C22.2943 7.75195 22.1735 7.96842 22.0322 8.15527C21.8955 8.33757 21.7406 8.48796 21.5674 8.60645C21.3988 8.72038 21.2119 8.80697 21.0068 8.86621C20.8018 8.92546 20.5807 8.95508 20.3437 8.95508H19.6055L19.6055 2.10547Z" fill="#757575"/>
						</svg> '.number_format($item->price) : '';
	$bedroom = bedroom($item->bedroom, 1);
	$apartments = array();
	$apartment = '';
	$location = Property_locations::where(['property_id'=> $id, 'type'=>'project'])->first();
	if((!empty($location->apartment)) || (!empty($location->villa)) || (!empty($location->user_commercial)) || (!empty($location->land))){
		$building_icon = URL::asset('public/assets/building.png');
		if(!empty($location->apartment)){
			$apartments[] = str_replace(',', ', ', $location->apartment);
		}
		if(!empty($location->villa)){ 
			$apartments[] = str_replace(',', ', ',$location->villa);
		}
		if(!empty($location->user_commercial)){
			$apartments[] = str_replace(',', ', ',$location->user_commercial);
		}
		if(!empty($location->land)){ 
			$apartments[] = str_replace(',', ', ',$location->land);
		}
		if(!empty($apartments)){
			$ij = 1;
			$acc = count($apartments)-1;
			foreach($apartments as $apart){
				$apartm = str_replace('0', '',$apart);
				if($apartm != ''){
					if($ij > 1){
						$apartment .= ', ';
					}
					$apartment .= $apartm;
				}
				$ij++;
			}
		}
		if(strlen($apartment) > 10){
			$apartment = $pro_icon .''. substr($apartment, 0, 10).'..';
		}else{
			$apartment = $pro_icon .''.$apartment;
		}
	}
	$html .='</div>
			<div class="row">';
			$intity = '';
				if(!empty($bedroom)){
					//$intity .='<span class="card-text fs-14">'.$bedroom.'</span>';
				}
				if($bedroom !='' && $apartment !=''){
					//$intity .='<span class="card-text fs-14 card-seprator"> | </span>';
				}
				if(!empty($apartment)){
					//$intity .='<span class="card-text fs-14">'.$apartment.'</span>';
				}
				if(($bedroom !='' || $apartment !='') && $price !=''){
					//$intity .='<span class="card-text fs-14 card-seprator"> | </span>';
				}
				if(!empty($price)){
					$intity .='<span class="card-text fs-14">'.$price.'</span>';
				}
				if(($bedroom !='' || $apartment !='' || $price !='') && $area !=''){
					//$intity .='<span class="card-text fs-14 card-seprator"> | </span>';
				}
				if(!empty($area)){
					//$intity .='<span class="card-text fs-14">'.$area.'</span>';
				}
				if(!empty($intity)){
					$html .='<div class="col-12 pull-left card-bg bg-unset pl-0 mt-0 pt-0 pb-0">'.$intity.'</div>';
				}
	
	$html .='</div>
			</div>
				</div>	
			</div>';
	if($img_count == 0){
		echo '';
	}else{		
		echo $html;
	}
}

function property_item($property){
	$comp_item = session_property();
	$checked = (in_array($property->id, $comp_item))? 'checked="checked"':'';
	$id = (!empty($property->id))? $property->id : 0;
	$add_to_compare = 'add_to_compair_property('.$id.', \'property\')';
	$url = url($property->property_slug);
	$mq = Media::where(['module_id'=>$id,'module_type'=>'property']);
	$pmg = $mq->where('featured', 1)->first();
	$pmg1 = $mq->first();
	$m_path = (!empty($pmg->path))? $pmg->path : '';
	$m_path1 = (!empty($pmg1->path))? $pmg1->path : '';
	$mpath = ($m_path !='')? $m_path : $m_path1;
	$mfile = ($mpath !='')? public_path().'/upload/media/thumbnail/'.$mpath : '';
	$mfile1 = ($mpath !='')? public_path().'/upload/media/'.$mpath : '';
	$property_name = str_limit($property->property_name, 35);
	$img_path = '';
	
	$g_ids = (!empty($property->gallery_media_ids))? $property->gallery_media_ids : '';
	$gallery = array();
	if (strpos($g_ids, ',') !== false) {
		$gallery = explode(",",$g_ids);
	}else{
	   $gallery[] = $g_ids; 
	}
	$gallerys_f = Media::whereIn('id',$gallery)->where('featured', 1)->orWhere('featured', NULL)->first();
	$gpath = (!empty($gallerys_f->path))? $gallerys_f->path : '';
	$gallerys_t = ($gpath !='')? public_path('/upload/media/thumbnail').'/'.$gpath : '';
	$gallerys_b = ($gpath !='')? public_path('/upload/media/media').'/'.$gpath : '';
	
	if(file_exists($mfile)){
		$img_path = '/public/upload/media/thumbnail/'.$mpath;
	}else if(file_exists($mfile1)){
		$img_path = '/public/upload/media/'.$mpath;
	}else if(file_exists($gallerys_t)){
		$img_path = '/public/upload/media/thumbnail/'.$gpath;
	}else if(file_exists($gallerys_b)){
		$img_path = '/public/upload/media/'.$gpath;
	}else{
		$img_path = 'public/upload/gallery/default_property.gif';
	}
	$price = '';
	if($property->price != 'NULL' && $property->price != ''){
		$price = '<span>Start Price - </span><svg width="25" height="10" viewBox="0 0 25 11" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M5.79004 8.42188L6.37109 10.5H8.39453L5.19531 0.546875H3.45215L0.191406 10.5H2.21484L2.80273 8.42188L5.79004 8.42188ZM3.27441 6.78809L4.32031 3.12402L5.33887 6.78809H3.27441ZM15.4287 6.13867V4.62109H11.3408V2.1123L16.0986 2.1123V0.546875L9.41309 0.546875L9.41309 10.5H16.1191V8.94824H11.3408V6.13867H15.4287ZM17.6709 10.5H20.3437C20.7858 10.5 21.2005 10.4453 21.5879 10.3359C21.9798 10.2266 22.3376 10.0693 22.6611 9.86426C22.9391 9.69108 23.1943 9.47689 23.4268 9.22168C23.6592 8.96191 23.862 8.67936 24.0352 8.37402C24.2174 8.03223 24.3587 7.65625 24.459 7.24609C24.5592 6.83594 24.6094 6.40072 24.6094 5.94043V5.12012C24.6094 4.6416 24.5547 4.19043 24.4453 3.7666C24.3405 3.34277 24.1901 2.9554 23.9941 2.60449C23.8255 2.31738 23.6273 2.05306 23.3994 1.81152C23.1761 1.56543 22.9209 1.35807 22.6338 1.18945C22.3057 0.984375 21.9411 0.827148 21.54 0.717773C21.139 0.603841 20.7083 0.546875 20.248 0.546875L17.6709 0.546875L17.6709 10.5ZM19.6055 2.10547H20.248C20.4805 2.10547 20.6947 2.13281 20.8906 2.1875C21.0911 2.23763 21.2734 2.31055 21.4375 2.40625C21.6517 2.53385 21.8385 2.69792 21.998 2.89844C22.1621 3.09896 22.2943 3.32682 22.3945 3.58203C22.4766 3.79622 22.5381 4.0332 22.5791 4.29297C22.6247 4.54818 22.6475 4.81934 22.6475 5.10645V5.94043C22.6475 6.24577 22.6247 6.5306 22.5791 6.79492C22.5381 7.05469 22.4766 7.29167 22.3945 7.50586C22.2943 7.75195 22.1735 7.96842 22.0322 8.15527C21.8955 8.33757 21.7406 8.48796 21.5674 8.60645C21.3988 8.72038 21.2119 8.80697 21.0068 8.86621C20.8018 8.92546 20.5807 8.95508 20.3437 8.95508H19.6055L19.6055 2.10547Z" fill="#757575"/>
						</svg>  '. number_format($property->price);
	}
	$cl = '';
	$uid = (!empty(Auth::user()->id))? Auth::user()->id : 0;
	if(session()->has('saved_property')){
		$data = session('saved_property');
		if(strpos($data, ',') !== false) {
			$prod_ids = explode(',',$data);
		}else{
		   $prod_ids[] = $data; 
		}
		if(in_array($id, $prod_ids)){
			$cl = 'clicked';
		}
	}							
	if($uid !=0){
		$like = SavedProperty::where(['type'=>'property', 'user_id'=>$uid ])->where('property_id', $id)->first();
		$lpid = (!empty($like->property_id))? $like->property_id : 0;
		if($lpid == $id){
			$cl = 'clicked';
		}
	}
	$ltype ='';
	if(!empty($property->listing_type)){
		if($property->listing_type =='Rental'){
			$ltype = 'For Rent';
		}
		if($property->listing_type =='Resale'){
			$ltype = 'For Sale';
		}
		if($property->listing_type =='Off plan'){
			$ltype = 'Off Plan';
		}
	}
                				    
	$html=	'<div class="property-item">
				<div class="card border-0" style="width: 100%;">
					<div class="card-header card_mobile">
						<label class="card_label" for="pro_'.$id.'">
							<input '.$checked.' type="checkbox" class="form-check-input" id="pro_'.$id.'" onclick="'.$add_to_compare.'"> 
							<label class="text-black" for="pro_'.$id.'"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17 1L21 5M21 5L17 9M21 5H7C5.93913 5 4.92172 5.42143 4.17157 6.17157C3.42143 6.92172 3 7.93913 3 9V11M7 23L3 19M3 19L7 15M3 19H17C18.0609 19 19.0783 18.5786 19.8284 17.8284C20.5786 17.0783 21 16.0609 21 15V13" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></label>
						</label>
					</div>
					<a href="'.$url.'" class="img-container">
						<div class="crop mh-active" style="background-image:url(\''.$img_path .'\')"></div>						
					</a>
					
					<!--<div class="card-body-abs">
						<span class="card-btn-white">'.$ltype.'</span>
					</div>-->
				</div>';
	$hart_icon = ($cl == 'clicked')? 'fa-heart' : 'fa-heart-o';
	$name = '';
	if(!empty($property->building)){
		$name = $property->building;
	}else if(!empty($property->project_id)){
		$gpd = get_project_byid($property->project_id);
		$name = (!empty($gpd->name))? $gpd->name : '';
	}else{
		$name = $property->property_name;
	}
	$lname = strlen($name);
	if($lname > 26){ 
		$name = substr($name, 0, 26).'..';
	}else{
		$name=$name;
	}
	$name = ($name != 'Null')? $name : '';
		
	//$address = (!empty($property->community_id))? get_sub_community_data($property->community_id)->name .', ' : '';
	$address = (!empty($property->city_id))? get_community_data($property->city_id)->name : '';
	//$address .=(!empty($property->state_id))? get_city_data($property->state_id)->name : '';
	
	$ladd = strlen($address);
	if($ladd > 33){
		$address = substr($address, 0, 40).'..';
	}else{
		$address = $address;
	}
	$area_size = (!empty($property->area_size))? $property->area_size : 2;
	$asize_id = get_area_size_id($area_size);
	$pro_icon = '<svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M9.75 17H3.75C2.25 17 1.5 16.25 1.5 14.75V8.75C1.5 7.25 2.25 6.5 3.75 6.5H7.5V14.75C7.5 16.25 8.25 17 9.75 17Z" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M7.58249 3.5C7.52249 3.725 7.5 3.9725 7.5 4.25V6.5H3.75V5C3.75 4.175 4.425 3.5 5.25 3.5H7.58249Z" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M10.5 6.5V10.25" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M13.5 6.5V10.25" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M12.75 13.25H11.25C10.8375 13.25 10.5 13.5875 10.5 14V17H13.5V14C13.5 13.5875 13.1625 13.25 12.75 13.25Z" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M4.5 10.25V13.25" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M7.5 14.75V4.25C7.5 2.75 8.25 2 9.75 2H14.25C15.75 2 16.5 2.75 16.5 4.25V14.75C16.5 16.25 15.75 17 14.25 17H9.75C8.25 17 7.5 16.25 7.5 14.75Z" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							</svg> ';
	$siz_icon = '<svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M6.75 17H11.25C15 17 16.5 15.5 16.5 11.75V7.25C16.5 3.5 15 2 11.25 2H6.75C3 2 1.5 3.5 1.5 7.25V11.75C1.5 15.5 3 17 6.75 17Z" stroke="#757575" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M13.5 5L4.5 14" stroke="#757575" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M13.5 8V5H10.5" stroke="#757575" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M4.5 11V14H7.5" stroke="#757575" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg> ';
	$bedroom = bedroom($property->bedroom, 1);
	$location = Property_locations::where(['property_id'=> $property->id, 'type'=>'property'])->first();
	$apartment ='';
	if((!empty($location->apartment)) || (!empty($location->villa)) || (!empty($location->user_commercial)) || (!empty($location->land))){
		$apart =(!empty($location->apartment))? str_replace(',', ', ', $location->apartment) : '';
		$villa =(!empty($location->villa))? str_replace(',', ', ',$location->villa) : '';
		$user_commercial = (!empty($location->user_commercial))? str_replace(',', ', ',$location->user_commercial) : '';
		$land = (!empty($location->land))? str_replace(',', ', ',$location->land) : '';
		$apartment =$pro_icon .$apart.' '.$villa.' '.$user_commercial.' '.$land;
	}
	$area_name = (!empty($asize_id->name))? $asize_id->name : '';
	$area = (!empty($property->area))? number_format($property->area) : '';
	$area = $siz_icon.' '.$area.' '.$area_name;
    $html.='<div class="row p-15 top-less-border" style="min-height:unset;">
				<div class="sec-1 row p-0">
					<div class="col-10 text-left p-0">
						<h5 class="card-title m-0 pt4"><a href="'.url($property->property_slug).'" class="link"><b class="fs-18 lh-18 m-0">'.$name.'</b></a></h5>
					</div>
					<div class="col-2 text-right p-0">
						<i style="cursor: pointer;" class="pull-right fa text-gray hart-icon '.$cl.' '.$hart_icon.'" onclick="add_to_favorite(this, '.$id.','.$uid.', \'property\')" aria-hidden="true"></i>
					</div>
				</div>
				<div class="col-12 pl-0 pr-0 pt4">
					<p class="card-text pb-2 mh-14 lh-14 fs-14 m-0">'.$address.'</p>
					<p class="card-text fs-14">'.$price.'</p>
				</div>';
				$intity = '';
				if(!empty($bedroom)){
					//$intity .='<span class="card-text fs-14">'.$bedroom.'</span>';
				}
				if($bedroom !='' && $apartment !=''){
					//$intity .='<span class="card-text fs-14 card-seprator"> | </span>';
				}
				if(!empty($apartment)){
					//$intity .='<span class="card-text fs-14">'.$apartment.'</span>';
				}
				if(($bedroom !='' || $apartment !='') && $area !=''){
					//$intity .='<span class="card-text fs-14 card-seprator"> | </span>';
				}
				if(!empty($area)){
					//$intity .='<span class="card-text fs-14">'.$area.'</span>';
				}
				if(!empty($intity)){
					//$html .='<div class="col-12 pull-left card-bg">'.$intity.'</div>';
				}
				$html .='
			</div>
		</div>';
	return $html;
}
function property_item_marketing($property){
	$comp_item = session_property();
	$checked = (in_array($property->id, $comp_item))? 'checked="checked"':'';
	$id = (!empty($property->id))? $property->id : 0;
	$add_to_compare = 'add_to_compair_property('.$id.', \'property\')';
	$url = url($property->property_slug);
	$mq = Media::where(['module_id'=>$id,'module_type'=>'property']);
	$pmg = $mq->where('featured', 1)->first();
	$pmg1 = $mq->first();
	$m_path = (!empty($pmg->path))? $pmg->path : '';
	$m_path1 = (!empty($pmg1->path))? $pmg1->path : '';
	$mpath = ($m_path !='')? $m_path : $m_path1;
	$mfile = ($mpath !='')? public_path().'/upload/media/thumbnail/'.$mpath : '';
	$mfile1 = ($mpath !='')? public_path().'/upload/media/'.$mpath : '';
	$property_name = str_limit($property->property_name, 35);
	$img_path = '';
	
	$g_ids = (!empty($property->gallery_media_ids))? $property->gallery_media_ids : '';
	$gallery = array();
	if (strpos($g_ids, ',') !== false) {
		$gallery = explode(",",$g_ids);
	}else{
	   $gallery[] = $g_ids; 
	}
	$gallerys_f = Media::whereIn('id',$gallery)->where('featured', 1)->orWhere('featured', NULL)->first();
	$gpath = (!empty($gallerys_f->path))? $gallerys_f->path : '';
	$gallerys_t = ($gpath !='')? public_path('/upload/media/thumbnail').'/'.$gpath : '';
	$gallerys_b = ($gpath !='')? public_path('/upload/media/media').'/'.$gpath : '';
	
	if(file_exists($mfile)){
		$img_path = '/public/upload/media/thumbnail/'.$mpath;
	}else if(file_exists($mfile1)){
		$img_path = '/public/upload/media/'.$mpath;
	}else if(file_exists($gallerys_t)){
		$img_path = '/public/upload/media/thumbnail/'.$gpath;
	}else if(file_exists($gallerys_b)){
		$img_path = '/public/upload/media/'.$gpath;
	}else{
		$img_path = 'public/upload/gallery/default_property.gif';
	}
	$price = '';
	if($property->price != 'NULL' && $property->price != ''){
		$price = 'AED '. number_format($property->price);
	}
	$cl = '';
	$uid = (!empty(Auth::user()->id))? Auth::user()->id : 0;
	if(session()->has('saved_property')){
		$data = session('saved_property');
		if(strpos($data, ',') !== false) {
			$prod_ids = explode(',',$data);
		}else{
		   $prod_ids[] = $data; 
		}
		if(in_array($id, $prod_ids)){
			$cl = 'clicked';
		}
	}							
	if($uid !=0){
		$like = SavedProperty::where(['type'=>'property', 'user_id'=>$uid ])->where('property_id', $id)->first();
		$lpid = (!empty($like->property_id))? $like->property_id : 0;
		if($lpid == $id){
			$cl = 'clicked';
		}
	}
	$ltype ='';
	if(!empty($property->listing_type)){
		if($property->listing_type =='Rental'){
			$ltype = 'For Rent';
		}
		if($property->listing_type =='Resale'){
			$ltype = 'For Sale';
		}
		if($property->listing_type =='Off plan'){
			$ltype = 'Off Plan';
		}
	}
                				    
	$html=	'<div class="property-item">
				<div class="card border-0" style="width: 100%;">
					<div class="card-header card_mobile">
						<label class="card_label" for="pro_'.$id.'">
							<input '.$checked.' type="checkbox" class="form-check-input" id="pro_'.$id.'" onclick="'.$add_to_compare.'"> 
							<label class="text-black" for="pro_'.$id.'">Compare</label>
						</label>
					</div>
					<a href="'.$url.'" class="img-container">
						<div class="crop mh-active" style="background-image:url(\''.$img_path .'\')"></div>						
					</a>
				</div>';
	$hart_icon = ($cl == 'clicked')? 'fa-heart' : 'fa-heart-o';
	$name = '';
	if(!empty($property->project_id)){
		$gpd = get_project_byid($property->project_id);
		$name = (!empty($gpd->name))? $gpd->name : '';
	}else{
		$name = $property->building;
	}
	$lname = strlen($name);
	if($lname > 26){ 
		$name = substr($name, 0, 26).'..';
	}else{
		$name=$name;
	}
	$name = ($name != 'Null')? $name : '';
		
	//$address = (!empty($property->community_id))? get_sub_community_data($property->community_id)->name .', ' : '';
	$address = (!empty($property->city_id))? get_community_data($property->city_id)->name : '';
	//$address .=(!empty($property->state_id))? get_city_data($property->state_id)->name : '';
	
	$ladd = strlen($address);
	if($ladd > 33){
		$address = substr($address, 0, 40).'..';
	}else{
		$address = $address;
	}
	$area_size = (!empty($property->area_size))? $property->area_size : 2;
	$asize_id = get_area_size_id($area_size);
	$pro_icon = '<svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M9.75 17H3.75C2.25 17 1.5 16.25 1.5 14.75V8.75C1.5 7.25 2.25 6.5 3.75 6.5H7.5V14.75C7.5 16.25 8.25 17 9.75 17Z" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M7.58249 3.5C7.52249 3.725 7.5 3.9725 7.5 4.25V6.5H3.75V5C3.75 4.175 4.425 3.5 5.25 3.5H7.58249Z" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M10.5 6.5V10.25" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M13.5 6.5V10.25" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M12.75 13.25H11.25C10.8375 13.25 10.5 13.5875 10.5 14V17H13.5V14C13.5 13.5875 13.1625 13.25 12.75 13.25Z" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M4.5 10.25V13.25" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M7.5 14.75V4.25C7.5 2.75 8.25 2 9.75 2H14.25C15.75 2 16.5 2.75 16.5 4.25V14.75C16.5 16.25 15.75 17 14.25 17H9.75C8.25 17 7.5 16.25 7.5 14.75Z" stroke="#757575" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							</svg> ';
	$siz_icon = '<svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M6.75 17H11.25C15 17 16.5 15.5 16.5 11.75V7.25C16.5 3.5 15 2 11.25 2H6.75C3 2 1.5 3.5 1.5 7.25V11.75C1.5 15.5 3 17 6.75 17Z" stroke="#757575" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M13.5 5L4.5 14" stroke="#757575" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M13.5 8V5H10.5" stroke="#757575" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M4.5 11V14H7.5" stroke="#757575" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg> ';
	$bedroom = bedroom($property->bedroom, 1);
	$location = Property_locations::where(['property_id'=> $property->id, 'type'=>'property'])->first();
	$apartment ='';
	if((!empty($location->apartment)) || (!empty($location->villa)) || (!empty($location->user_commercial)) || (!empty($location->land))){
		$apart =(!empty($location->apartment))? str_replace(',', ', ', $location->apartment) : '';
		$villa =(!empty($location->villa))? str_replace(',', ', ',$location->villa) : '';
		$user_commercial = (!empty($location->user_commercial))? str_replace(',', ', ',$location->user_commercial) : '';
		$land = (!empty($location->land))? str_replace(',', ', ',$location->land) : '';
		$apartment =$pro_icon .$apart.' '.$villa.' '.$user_commercial.' '.$land;
	}
	$area_name = (!empty($asize_id->name))? $asize_id->name : '';
	$area = (!empty($property->area))? number_format($property->area) : '';
	$area = $siz_icon.' '.$area.' '.$area_name;
    $html.='<div class="row p-15 pl-0 pr-0 top-less-border mh-0">
				<div class="sec-1 row pt-0 pb-0 pl-15 pr-15">
					<div class="col-10 text-left p-0">
						<div class="pb-8">
						<span class="card-btn-orange">'.$ltype.'</span>
					</div>
						<h5 class="card-title m-0"><a href="'.url($property->property_slug).'" class="link">'.$name.'</a></h5>
					</div>
					<div class="col-2 text-right p-0">
						<i style="cursor: pointer;" class="pull-right fa text-gray hart-icon '.$cl.' '.$hart_icon.'" onclick="add_to_favorite(this, '.$id.','.$uid.', \'property\')" aria-hidden="true"></i>
					</div>
				</div>
				<div class="col-12 pl-15 pr-15 pt4 pb-14">
					<p class="card-text card-price m-0 f-bar ">'.$price.'</p>
					<p class="card-text card-address m-0 pt4">'.$address.'</p>
				</div>';
				$intity = '';
				if(!empty($bedroom)){
					$intity .='<span class="card-text fs-14">'.$bedroom.'</span>';
				}
				if($bedroom !='' && $apartment !=''){
					$intity .='<span class="card-text fs-14 card-seprator"> | </span>';
				}
				if(!empty($apartment)){
					$intity .='<span class="card-text fs-14">'.$apartment.'</span>';
				}
				if(($bedroom !='' || $apartment !='') && $area !=''){
					$intity .='<span class="card-text fs-14 card-seprator"> | </span>';
				}
				if(!empty($area)){
					$intity .='<span class="card-text fs-14">'.$area.'</span>';
				}
				if(!empty($intity)){
				$html .='<div class="col-12 pull-left card-bg bg-white m-show-only pt-14 pl-15 pr-15 mt-0" style="border-top: 1px solid #E2E2E2; border-radius: 0px;">'.$intity.'</div>';
				}
				$html .='
			</div>
		</div>';
	return $html;
}
function target_item_show($year,$user_id, $key){
	$item = Target::where(['user_id'=>$user_id, 'year'=>$year, 'key' => $key])->first();
	return (!empty($item->value))? $item->value : '';
}
function developers(){ 
	return Internationaldevelopers::where('status', 1)->get();
}
function agents(){ 
	return User::where(['usertype'=>'agents','status'=> 1])->get();
}
//
function convertWebpToPng($webpPath, $outputPath){
    // Check if the WebP file exists
    if (!file_exists($webpPath)) {
        //echo "WebP file not found.";
        return false;
    }
    // Load the WebP image
    $image = imagecreatefromwebp($webpPath);
    if (!$image) {
        //echo "Failed to load WebP image.";
        return false;
    }
    // Save the image as PNG
    imagepng($image, $outputPath);
    // Free memory
    imagedestroy($image);
}