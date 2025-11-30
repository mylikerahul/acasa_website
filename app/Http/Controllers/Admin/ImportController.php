<?php
namespace App\Http\Controllers\Admin;

use Auth;
use App\Models\ContactUs;
use App\Models\User;
use App\Models\Properties;
use App\Models\Projects;
use App\Models\City_data;
use App\Models\Community_data;
use App\Models\Sub_community_data;
use App\Models\Project_data;
use App\Models\Media;
use App\Models\Project_specs;
use App\Models\Property_locations;
use App\Models\Propertiesprices;
use App\Models\Facilities;
use App\Models\PropertiesInternational as International;
use App\Models\PropertyGallery;
use App\Models\PropertieType;
use App\Models\Enquire;
use App\Models\Types;
use App\Models\CsvData;
use App\Models\Country;
use Carbon\Carbon;
use App\Http\Requests\CsvImportRequest;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Session;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Input;

use Validator;


class ImportController extends MainAdminController{
    public function __construct(){
		 $this->middleware('auth');	
		 parent::__construct();
    }
    public function index(){
      $countries = Country::where('status','1')->get();
	 return view('admin.pages.importcsv', compact('countries'));
   }
    public function importSubmit(Request $request){
       $country = $request->input('country');
       $log = "";
        //--- Validation Section
        $rules = ['csvfile'      => 'required|mimes:csv,txt',];
        $validator = Validator::make(Input::all(), $rules);
        if ($validator->fails()) {
            return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
        }
        $filename = '';
        if ($file = $request->file('csvfile')){
            $filename = time().'-'.$file->getClientOriginalName();
            $file->move('public/assets/temp_files',$filename);
        }
        //$filename = $request->file('csvfile')->getClientOriginalName();
        //return response()->json($filename);
        $datas = "";
        $file = fopen(public_path('assets/temp_files/'.$filename),"r");
        $i = 1;
        while (($line = fgetcsv($file)) !== FALSE) {
           // print_r($line); die;
            if($i != 1){
                if (!Properties::where('p_id',$line[0])->exists()){
                    //--- Validation Section Ends
                    //--- Logic Section
                    $data = new Properties;
                    
                    $input['p_id']       = $line[0];
                    $input['user_id']       = '4';
                    $input['project_id'] = $line[1];
                    $input['RefNumber'] = $line[2];
                    $input['featured_property'] = $line[3];
                    $input['property_name'] = utf8_encode($line[4]);
                    $input['property_slug'] = str_slug($line[4], "-");
                    $input['meta'] = $line[5];
                    $input['meta_description'] = utf8_encode($line[6]);
                    
                    $input['property_type'] = "";
    
                    $ptype = PropertieType::where(DB::raw('lower(types)'), strtolower($line[7]));
                   
                    if($ptype->exists()){
                        $input['property_type'] = $ptype->first()->id;
                    }
                    
                    $input['property_purpose'] = $line[8];
                    $input['country'] = $country;
                    $input['address'] = $line[9];
                    $input['map_latitude'] = $line[10];
                    $input['map_longitude'] = $line[11];
                    $input['pincode'] = $line[12];
                    $input['building'] = $line[13];
                    $input['description'] = utf8_encode($line[14]);
                    $input['featured_image'] = $line[15];
                    $input['flooring'] = $line[16];
                    $input['furnishing'] = $line[17];
                    $input['video_code'] = $line[18];
                    $input['price'] = $line[19];
                    $input['bedroom'] = $line[20];
                    $input['bathroom'] = $line[21];
                    $input['kitchen_room'] = $line[22];
                    $input['guest_room'] = $line[23];
                    $input['other_room'] = $line[24];
                    $input['total_room'] = $line[25];
                    $input['floor_no'] = $line[26];
                    $input['lift'] = $line[27];
                    $input['max_area'] = $line[28];
                    $input['min_area'] = $line[29];
                    $input['parking'] = $line[30];
                    $input['property_status'] = $line[31];
                    $input['ReraNumber'] = $line[32];
                    $input['status'] = '1';
                    
                    //print_r($input); die;
                    //$data->fill($input)->save();
                    Properties::insert($input);
                    
                Session::flash('message','Import Successful.');
            }else{
                Session::flash('message','Duplicate property id');
            }
            }
            $i++;
        }
        fclose($file);
        return redirect('admin/importproperties');
   }
    public function replace_str($str){
       return preg_replace("/[^ \w,-._+&]+/", "", $str);
    }
    public function importprojects(Request $request){
       if($_POST){
            $rules = ['csvfile' => 'required|mimes:csv,txt'];
            $validator = Validator::make(Input::all(), $rules);
            if ($validator->fails()) {
                return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
            }
            $filename = '';
            if ($file = $request->file('csvfile')){
                $filename = time().'-'.$file->getClientOriginalName();
                $file->move(public_path('assets/temp_files/'),$filename);
            }
            $path = public_path('assets/temp_files/'.$filename);
            $file = fopen(public_path('assets/temp_files/'.$filename),"r");
            $i =1;
            $msg = '';
            while(($line = fgetcsv($file,10000, ",")) !== FALSE){
                //print_r($line);
                if($i != 1){
                    $proj_d = array();
                    $proj_id = NULL;
                    $proj_sid = NULL;
                    $item_type          = (!empty($line[0]))? $line[0] : '';
                    $project_name       = (!empty($line[1]))? trim($this->replace_str($line[1])) : '';
                    if($project_name != ''){
                        $proj_d = Project_data::where('name', trim($this->replace_str($project_name)))->first();
                        $proj_id = (!empty($proj_d->id))? $proj_d->id : NULL;
                        $proj_sid = (!empty($proj_d->sub_community_id))? $proj_d->sub_community_id : NULL;
                    }
                    $title              = (!empty($line[2]))? trim($this->replace_str($line[2])) : '';
                    $listing_type       = (!empty($line[3]))? strtolower($line[3]) : '';
                    $latitude           = (!empty($line[4]))? $line[4] : '';
                    $longitude          = (!empty($line[5]))? $line[5] : '';
                    $desc               = (!empty($line[12]))? $this->replace_str($line[12]) : '';
                    $exclusive_status   = (!empty($line[13]))? $line[13] : '';
                    $video              = (!empty($line[14]))? $line[14] : '';
                    $dld                = (!empty($line[15]))? $line[15] : '';
                    $askprice           = (!empty($line[16]))? $line[16] : '';
                    $price              = (!empty($line[17]))? $line[17] : '';
                    $price_end          = (!empty($line[18]))? $line[18] : '';
                    $currency_id        = (!empty($line[19]))? $line[19] : '';
                    $title_deep         = (!empty($line[20]))? $line[20] : '';
                    $Spa_number         = (!empty($line[21]))? $line[21] : '';
                    $from_duration      = (!empty($line[22]))? $line[22] : '';
                    $to_duration        = (!empty($line[23]))? $line[23] : '';
                    
                    $country            = (!empty($line[24]))? $line[24] : NULL;
                    $city_id            = (!empty($line[25]))? $line[25] : NULL;
                    $commu_id           = (!empty($line[26]))? $line[26] : NULL;
                    $scomm_id           = (!empty($line[27]))? $line[27] : $proj_sid;
                    $project_id         = (!empty($line[28]))? $line[28] : $proj_id;
                    
                    $building           = (!empty($line[29]))? $this->replace_str($line[29]) : '';
                    $bedroom            = (!empty($line[30]))? $line[30] : '';
                    $area               = (!empty($line[31]))? $line[31] : '';
                    $area_end           = (!empty($line[32]))? $line[32] : '';
                    $developer_id       = (!empty($line[33]))? $line[33] : NULL;
                    $listing_agent_id   = (!empty($line[34]))? $line[34] : NULL;
                    $agent_id           = (!empty($line[34]))? $line[34] : NULL;
                    $slug               = (!empty($line[35]))? $line[35] : '';
                    $keyword            = (!empty($line[36]))? $line[36] : '';
                    $seo_title          = (!empty($line[37]))? $line[37] : '';
                    $seo_desc           = (!empty($line[38]))? $line[38] : '';
                    $status = NULL;
                    if(!empty($line[40])){
                        if($line[40] == 1 || $line[40] == 'Publish' || $line[40] == 'publish'){
                            $status = 1;
                        }elseif($line[40] == 0 || $line[40] == 'Unpublish' || $line[40] == 'unpublish'){
                            $status = 0;
                        }
                    }
                    $occupancy = (!empty($line[41]))? $line[41] : NULL;
                    if($occupancy == 'Ready to move' || $occupancy == 'Ready to Move-in'){
                        $occupancy = 'Ready to move';
                    }elseif($occupancy == 'Under Construction' || $occupancy == 'under construction'){
                       $occupancy = 'under construction'; 
                    }
                    $completion_date = '';
                    $qc = '';
                    $cdat = (!empty($line[42]))? $line[42] : '';
                    if($cdat != ''){
                        $completion_date = substr($cdat, 3);
                        $qc = substr($cdat, 0,2);
                    }
                    // Location Tab
                    $floor              = (!empty($line[6]))? $line[6] : ''; //floor_number
                    $apartment          = (!empty($line[7]))? $line[7] : ''; // apartment
                    $villa              = (!empty($line[8]))? $line[8] : ''; // villa
                    $land               = (!empty($line[9]))? $line[9] : ''; // villa
                    //Facilities
                    $furnished                      = (!empty($line[10]))? $line[10] : ''; // furnished
                    $add_any_additional_amenties    = (!empty($line[11]))? $line[11] : ''; // add_any_additional_amenties
                    //Pricing Tab
                    $sale_price                     = (!empty($line[39]))? $line[39] : '';
                    
                    if($exclusive_status == 'Non-Exclusive' || $exclusive_status == 'non-exclusive' || $exclusive_status == 'non exclusive' || $exclusive_status =='Non- Exclusive'){
                        $exclusive_status       = 'Non-Exclusive';
                    }elseif($exclusive_status == 'Exclusive' || $exclusive_status == 'exclusive'){
                        $exclusive_status       = 'Non-Exclusive';
                    }else{
                        $exclusive_status       = $exclusive_status;
                    }
                    
                    if($listing_type == 'for rent' || $listing_type == 'rent' || $listing_type == 'Rental'){
                        $listing_type = 'Rental';
                    }
                    if($listing_type == 'for sale' || $listing_type == 'sale' || $listing_type == 'Resale'){
                        $listing_type = 'Resale';
                    }
                    if($listing_type == 'new project' || $listing_type == 'project' || $listing_type == 'new development' || $listing_type == 'development' || $listing_type == 'off plan' || $listing_type == 'Off plan'){
                        $listing_type = 'Off plan';
                    }
                    $itype = '';
                    
                    if($item_type == 'Project' || $item_type == 'project'){
                        $item = new Projects;
                        $item_updt = new Projects;
                        $item->ProjectName = $title; 
                        $item->Description = $desc; 
                        $item->BuildingName = $building;
                        $item->project_slug = $this->replace_str($slug);
                        $itype = 'project';
                    }
                    if($item_type == 'Property' || $item_type == 'property'){
                        $item = new Properties;
                        $item_updt = new Properties;
                        $item->property_name = $this->replace_str($title);
                        $item->description = $desc;
                        $item->building = $building;
                        $item->property_slug  = $this->replace_str($slug);
                        $itype = 'property';
                    }
                    
                    $item->listing_type = $listing_type;
                    $item->exclusive_status = $exclusive_status;
                    $item->video_url = $video;
                    $item->dld_permit = $dld;
                    $item->askprice = $askprice;
                    $item->price = $price;
                    $item->price_end = $price_end;
                    $item->currency_id = $currency_id;
                    $item->title_deep = $title_deep;
                    $item->Spa_number = $Spa_number;
                    $item->from_duration = $from_duration;
                    $item->to_duration = $to_duration;
                    $item->country = $country;
                    $item->state_id = $city_id;
                    $item->city_id = $commu_id;
                    $item->community_id = $scomm_id;
                    $item->sub_community_id = $project_id;
                    $item->bedroom = $bedroom;
                    $item->area = $area;
                    $item->area_end = $area_end;
                    $item->agent_id = $agent_id;
                    $item->developer_id = $developer_id;
                    $item->listing_agent_id = $listing_agent_id;
                    $item->keyword = $this->replace_str($keyword);
                    $item->seo_title = $this->replace_str($seo_title);
                    $item->meta_description = $this->replace_str($seo_desc);
                    $item->status = $status;
                    $item->occupancy = $occupancy;
                    $item->qc = $qc;
                    $item->completion_date = $completion_date;
                    $item->save();
                    
                    if(!empty($item->id)){
                        $item_id = $item->id;
                        // Media
                        $media_ids = array();
                        $featured_image = '';
                        if($project_name != ''){
                            $project_dir = public_path('uploads/projects/'.$project_name);
                            if(file_exists($project_dir)){
                                $file_imgs = scandir($project_dir);
                                $m = 1;
                                foreach($file_imgs as $file_img){
                                    
                                    if($file_img != '.' && $file_img != '..' && $file_img != '...' && $file_img != ''){
                                        if(!file_exists(public_path() .'/upload/media/'.$file_img)){
                                            \File::copy($project_dir.'/'.$file_img, public_path() .'/upload/media/'.$file_img);
                                        }
                                        if($m == 1){
                                            $item_dir = '';
                                            if($itype == 'project'){ $item_dir = 'projects'; }
                                            if($itype == 'property'){ $item_dir = 'properties'; }
                                            if(!file_exists(public_path() .'/upload/projects/'.$file_img)){
                                                \File::copy($project_dir.'/'.$file_img, public_path() .'/upload/'.$item_dir.'/'.$file_img);
                                                $featured_image = $file_img;
                                            }  
                                        }
                                        $media = new Media;
                                        $media->module_id = $item_id;
                                        $media->module_type = $itype;
                                        $media->status = 1;
                                        $media->path = $file_img;
                                        $media->save();
                                        $media_ids[] = $media->id; 
                                        
                                        $m++;
                                    }
                                    
                                }
                                
                            }
                        }
                        
                        // Location Entry
                        $loca = Property_locations::where('property_id', $item_id)->first();
                        if(empty($loca)){
                            $loca = new Property_locations;    
                        }
                        $loca->property_id = $item_id;
                        $loca->floor_number = $floor;
                        $loca->apartment = $apartment;
                        $loca->villa = $villa;
                        $loca->land = $land;
                        $loca->latitude = $latitude;
                        $loca->longitude = $longitude;
                        $loca->save();
                        // Facilities
                        $faci = Facilities::where('property_id', $item_id)->first();
                        if(empty($faci)){
                            $faci = new Facilities;    
                        }
                        $faci->property_id = $item_id;
                        $faci->furnished = $furnished;
                        $faci->add_any_additional_amenties = $this->replace_str($add_any_additional_amenties);
                        $faci->save();
                        // Pricing
                        $pricing = Propertiesprices::where('property_id', $item_id)->first();
                        if(empty($pricing)){
                            $pricing = new Propertiesprices;    
                        }
                        $pricing->property_id = $item_id;
                        $pricing->sale_price = $sale_price;
                        $pricing->save();
                        
                        // update again to Project or Property
                        $gallery_media_ids = '';
                        if(!empty($media_ids)){
                            $gallery_media_ids = implode(",",$media_ids);
                        }
                        $item_updt->where('id',$item_id)->update(['featured_image'=>$featured_image, 'gallery_media_ids'=>$gallery_media_ids]);
                    }
                    $msg = '<div class="alert alert-success" role="alert"><h4 class="alert-heading pull-left pr-10"><i class="fa fa-check-circle" aria-hidden="true" style="font-size: 34px;"></i></h4><strong>Done !</strong><p>successfully Uploaded.</p></div>';
                }else{
                    $msg = '<div class="alert alert-danger" role="alert"><h4 class="alert-heading pull-left pr-10"><i class="fa fa-times-circle" aria-hidden="true" style="font-size: 34px;"></i></h4><strong>Oops !</strong><p>Something Went Wrong.</p></div>';
                }
                $i++;
            }
            fclose($file);
            echo $msg;
       }
   }
    public function import_property_by_project_ref(Request $request){
       if($_POST){
            $rules = ['csvfile' => 'required|mimes:csv,txt'];
            $validator = Validator::make(Input::all(), $rules);
            if ($validator->fails()) {
                return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
            }
            $filename = '';
            if ($file = $request->file('csvfile')){
                $filename = time().'-'.$file->getClientOriginalName();
                $file->move(public_path('assets/temp_files/'),$filename);
            }
            $path = public_path('assets/temp_files/'.$filename);
            $file = fopen(public_path('assets/temp_files/'.$filename),"r");
            $i =1;
            $msg = '';
            $duplicate = array();
            while(($line = fgetcsv($file,10000, ",")) !== FALSE){
                //print_r($line);
                if($i != 1){
                    $ref          = (!empty($line[0]))? $line[0] : '';
                    $proj = Projects::where('id', $ref)->first();
                    if(!empty($proj->id)){
                        // Copy data From Project
                        $developer_id       = (!empty($proj->developer_id))? $proj->developer_id : NULL;
                        $listing_type       = (!empty($proj->listing_type))? $proj->listing_type : '';
                        $occupancy          = (!empty($proj->occupancy))? $proj->occupancy : '';
                        $video              = (!empty($proj->video_url))? $proj->video_url : '';
                        $dld                = (!empty($proj->dld_permit))? $proj->dld_permit : '';
                        $completion_date    = (!empty($proj->completion_date))? $proj->completion_date : '';
                        $qc                 = (!empty($proj->qc))? $proj->qc : '';
                        $status             = (!empty($proj->status))? $proj->status : 0;
                        //Location
                        $country            = (!empty($proj->country))? $proj->country:NULL;
                        $city_id            = (!empty($proj->state_id))? $proj->state_id :NULL;
                        $commu_id           = (!empty($proj->city_id))? $proj->city_id:NULL;
                        $scomm_id           = (!empty($proj->community_id))? $proj->community_id:NULL;
                        $project_id         = (!empty($proj->sub_community_id))? $proj->sub_community_id:NULL;
                        $agent_id           = (!empty($proj->agent_id))? $proj->agent_id:NULL;
                        $listing_agent_id   = (!empty($proj->listing_agent_id))? $proj->listing_agent_id:NULL;
                        //End Copy Data From Project
                        $title              = (!empty($line[1]))? trim($this->replace_str($line[1])) : '';
                        $desc               = (!empty($line[2]))? $this->replace_str($line[2]) : '';
                        $exclusive_status   = (!empty($line[3]))? $line[3] : '';
                        $askprice           = (!empty($line[4]))? $line[4] : '';
                        $price              = (!empty($line[5]))? str_replace(',', '',$line[5]) : '';
                        $price_end          = (!empty($line[6]))? $line[6] : '';
                        $currency_id        = (!empty($line[7]))? $line[7] : '';
                        $title_deep         = (!empty($line[8]))? $line[8] : '';
                        $Spa_number         = (!empty($line[9]))? $line[9] : '';
                        $from_duration      = (!empty($line[10]))? $line[10] : '';
                        $to_duration        = (!empty($line[11]))? $line[11] : '';
                        $building           = (!empty($line[12]))? $this->replace_str($line[12]) : '';
                        $bedroom            = (!empty($line[13]))? $line[13] : '';
                        $area               = (!empty($line[14]))? $line[14] : '';
                        $area_end           = (!empty($line[15]))? $line[15] : '';
                        $slug               = (!empty($line[16]))? $line[16] : '';
                        $keyword            = (!empty($line[17]))? $line[17] : '';
                        $seo_title          = (!empty($line[18]))? $line[18] : '';
                        $seo_desc           = (!empty($line[19]))? $line[19] : '';
                        if($exclusive_status == 'Non-Exclusive' || $exclusive_status == 'non-exclusive' || $exclusive_status == 'non exclusive' || $exclusive_status =='Non- Exclusive'){
                            $exclusive_status   = 'Non-Exclusive';
                        }elseif($exclusive_status == 'Exclusive' || $exclusive_status == 'exclusive'){
                            $exclusive_status   = 'Non-Exclusive';
                        }else{
                            $exclusive_status   = $exclusive_status;
                        }
                        // Location Tab
                        $floor                  = (!empty($line[20]))? $line[20] : ''; //floor_number
                        $street                 = (!empty($line[21]))? $line[21] : ''; //address
                        $apartment              = (!empty($line[22]))? $line[22] : ''; //Apartment
                        $villa                  = (!empty($line[23]))? $line[23] : ''; // villa
                        $user_commercial        = (!empty($line[24]))? $line[24] : ''; // user_commercial
                        $land                   = (!empty($line[25]))? $line[25] : ''; // land
                        $residential            = (!empty($line[26]))? $line[26] : '';
                        $commercial             = (!empty($line[27]))? $line[27] : '';
                        $healthcare             = (!empty($line[28]))? $line[28] : '';
                        $educational            = (!empty($line[29]))? $line[29] : '';
                        $hotel_leisure          = (!empty($line[30]))? $line[30] : '';
                        $industrial             = (!empty($line[31]))? $line[31] : '';
                        $alternative_investment = (!empty($line[32]))? $line[32] : '';
                        $units                  = (!empty($line[33]))? $line[33] : '';
                        $views                  = (!empty($line[34]))? $line[34] : '';
                        $slug = $this->replace_str($slug);
                        
                        $find_prop = Properties::where('property_slug', $slug)->first();
                        if(!empty($find_prop->property_slug)){
                            $duplicate[] = 'ID:'.$find_prop->id.' Slug:'.$find_prop->property_slug;
                        }else{
                            $item = new Properties;
                            $item->property_name = $this->replace_str($title);
							$item->project_id = $proj->id;
                            $item->description = $desc;
                            $item->building = $building;
                            $item->property_slug  = $slug;
                            $item->listing_type = $listing_type;
                            $item->exclusive_status = $exclusive_status;
                            $item->video_url = $video;
                            $item->dld_permit = $dld;
                            $item->unit       = $units;
                            $item->views      = $views;
                            $item->askprice = $askprice;
                            $item->price = str_replace('.', '', str_replace('.00', '',str_replace(',','',$price)));
                            $item->price_end = str_replace('.', '', str_replace('.00', '',str_replace(',','',$price_end)));
                            $item->currency_id = $currency_id;
                            $item->title_deep = $title_deep;
                            $item->Spa_number = $Spa_number;
                            $item->from_duration = $from_duration;
                            $item->to_duration = $to_duration;
                            $item->country = $country;
                            $item->state_id = $city_id;
                            $item->city_id = $commu_id;
                            $item->community_id = $scomm_id;
                            $item->sub_community_id = $project_id;
                            $item->bedroom = $bedroom;
                            $item->area = str_replace('.00', '',str_replace(',','',$area));
                            $item->area_end = str_replace('.00', '',str_replace(',','',$area_end));
                            $item->agent_id = $agent_id;
                            $item->developer_id = $developer_id;
                            $item->listing_agent_id = $listing_agent_id;
                            $item->keyword = $this->replace_str($keyword);
                            $item->seo_title = $this->replace_str($seo_title);
                            $item->meta_description = $this->replace_str($seo_desc);
                            $item->status = $status;
                            $item->occupancy = $occupancy;
                            $item->qc = $qc;
                            $item->completion_date = $completion_date;
                            $item->save();
                            if(!empty($item->id)){
                                $item_id = $item->id;
                                //media
                                if(!empty($proj->gallery_media_ids)){
                                    $medias = Media::where('module_id', $proj->id)->where('module_type', 'project')->get();
                                    $med = '';$medi='';$uniqe_number='';$newimg_name='';$path='';$new_img='';$prop_mids = array();
                                    foreach($medias as $media){
                                        $uniqe_number = 'property-'.substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, 9);
                                        $med = Media::find($media->id);
                                        $medi = $med->replicate();
                                        if($med->module_type != 'floor_plan'){                       
                                            if($med->module_type == 'document'){
                                                $path = public_path().'/upload';
                                                $mpath = str_replace('documents/', '', $med->path);
                                                $newimg_name = 'documents/'.$uniqe_number.'-'.$mpath;
                                            }else{
                                                $path = public_path() .'/upload/media';
                                                $newimg_name = $uniqe_number.'-'.$med->path;
                                                $medi->module_type = 'property';
                                            }
                                            $new_img = $path.'/'.$newimg_name;
											if(file_exists($path.'/'.$med->path)){
												copy($path.'/'.$med->path,$new_img);
											}
                                            $medi->path = $newimg_name;
                                            $medi->featured=NULL;
                                            $medi->module_id = $item_id;
                                            $medi->save();
                                            ///////////
                                            $pp_ids = $proj->gallery_media_ids;
                                            $p_ids = array();
                                            if (strpos($pp_ids, ',') !== false) {
                                                $p_ids = explode(",",$pp_ids);
                                            }else{
                                               $p_ids[] = $pp_ids; 
                                            }
                                            if(in_array($med->id, $p_ids)){
                                                $prop_mids[] = $medi->id;
                                            }
                                        }
                                    }
                                    if(!empty($prop_mids)){
                                        $mids = implode(",",$prop_mids);
                                        Properties::where('id', $item_id)->update(['gallery_media_ids' => $mids]);
                                        $k=array_rand($prop_mids);
                                        Media::where('id', $prop_mids[$k])->where('module_id', $item_id)->where('module_type', 'property')->update(['featured' => 1]);
                                    }
                                }
                                // Pricing
                                $ppricing = Propertiesprices::where('type', 'property')->where('property_id', $item_id)->first();
                                $pproperty_id = (!empty($ppricing->property_id))? $ppricing->property_id :'';
                                if($pproperty_id == $item_id){
                                    $pricing = $ppricing;
                                }else{
                                    $price = Propertiesprices::where('property_id', $proj->id)->first();
                                    if(!empty($price)){
                                        $pricing = $price->replicate();
                                    }else{
                                        $pricing = new Propertiesprices;
                                    }
                                }
                                $pricing->property_id = $item_id;
                                $pricing->type = 'property';
                                $pricing->created_at = Carbon::now();
                                $pricing->save();
                                // Facilities
                                $facility = Facilities::where('type', 'property')->where('property_id', $item_id)->first();
                                $fproperty_id = (!empty($facility->property_id))? $facility->property_id :'';
                                if($fproperty_id == $item_id){
                                    $faci = $facility;
                                }else{
                                    $fac = Facilities::where('property_id', $proj->id)->first();
                                    if(!empty($fac)){
                                        $faci = $fac->replicate();
                                    }else{
                                        $faci = new Facilities;    
                                    }
                                }
                                $faci->property_id = $item_id;
                                $faci->type = 'property';
                                $faci->save();
                                
                                // Location Entry
                                $location = Property_locations::where('type', 'property')->where('property_id', $item_id)->first();
                                $property_id = (!empty($location->property_id))? $location->property_id :'';
                                if($property_id == $item_id){
                                    $loca = $location;
                                }else{
                                    $loc = Property_locations::where('property_id', $proj->id)->first();
                                    if(!empty($loc)){
                                        $loca = $loc->replicate();
                                    }else{
                                        $loca = new Property_locations;    
                                    }
                                }
                                $loca->property_id = $item_id;
                                $loca->type = 'property';
                                $loca->floor_number = $floor;
                                $loca->apartment    = $apartment;
                                $loca->address = $street;
                                $loca->villa = $villa;
                                $loca->user_commercial = $user_commercial;
                                $loca->land = $land;
                                $loca->residential = $residential;
                                $loca->commercial = $commercial;
                                $loca->healthcare = $healthcare;
                                $loca->educational = $educational;
                                $loca->hotel_leisure = $hotel_leisure;
                                $loca->industrial = $industrial;
                                $loca->alternative_investment = $alternative_investment;
                                $loca->save();
                            }
                        }
                        $duplicat_list = '';
                        if(!empty($duplicate)){
                            $i_list = '';
                            foreach($duplicate as $dup){
                                $i_list .= '<li>'.$dup.'</li>';
                            }
                            $duplicat_list = '<ul class="list">'.$i_list.'</ul>';
                        }
                        $msg = '<div class="alert alert-success" role="alert"><h4 class="alert-heading pull-left pr-10"><i class="fa fa-check-circle" aria-hidden="true" style="font-size: 34px;"></i></h4><strong>Done !</strong><p>successfully Uploaded.</p>'.$duplicat_list.'</div>';
                    }else{
                        $msg = '<div class="alert alert-danger" role="alert"><h4 class="alert-heading pull-left pr-10"><i class="fa fa-times-circle" aria-hidden="true" style="font-size: 34px;"></i></h4><strong>Oops !</strong><p>Something Went Wrong.</p></div>';
                    }
                }else{
                    $msg = '<div class="alert alert-danger" role="alert"><h4 class="alert-heading pull-left pr-10"><i class="fa fa-times-circle" aria-hidden="true" style="font-size: 34px;"></i></h4><strong>Oops !</strong><p>Something Went Wrong.</p></div>';
                }
                $i++;
            }
            fclose($file);
            echo $msg;
       }
   }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
    */
    public function import(Request $request){
	  $file = $request->file('imported-file');
	  $property_type = $request->input('property_type');

      // File Details 
      $filename = $file->getClientOriginalName();
      $extension = $file->getClientOriginalExtension();
      //$tempPath = $file->getRealPath();
      $fileSize = $file->getSize();
      $mimeType = $file->getMimeType();
      // Valid File Extensions
      $valid_extension = array("csv");
      // 2MB in Bytes
      $maxFileSize = 2097152; 
      // Check file extension
      if(in_array(strtolower($extension),$valid_extension)){
		// Check file size
        if($fileSize <= $maxFileSize){
			// File upload location
			$location = 'uploads';

			// Upload file
			//$file->move($location,$filename);

			// Import CSV to Database
			//$filepath = public_path($location."/".$filename);
		  
			$path = $request->file('imported-file')->getRealPath();
			$data = array_map('str_getcsv', file($path));
			
			if(count($data) < 3){
				Session::flash('message','No Data Found.');
			}
			//echo "<pre>";
			if(!empty($data)){
			
				$prop_basic = array();
				$prop_fee = array();
				$prop_location = array();
				$prop_other = array();
				$prop_price = array();
				$prop_area = array();
				for($i=2;$i<count($data);$i++){
					$keys = $data[1];
					$field1 = array();
					$field2 = array();
					$field3 = array();
					$field4 = array();
					$field5 = array();
					$field6 = array();
					$j = 0;	
					foreach($keys as $key){
						$val = $data[$i][$j];
						// Basic Details
						if($j >=0 && $j <= 22){
							if($j == 0){ $val = intval($val); }else{$val = $val; }
							$field1[$key] = $val;
						}
						//Fee and Commission Detail					
						if($j >=23 && $j <= 29){
							$field2[$key] = $val;
						}
						//Property Location										
						if($j >=30 && $j <= 40){
							$field3[$key] = $val;
						}
						//Property Others Details																															
						if($j >=41 && $j <= 72){
							$field4[$key] = $val;
						}
						//Property Price																																			
						if($j >=73 && $j <= 77){
							$field5[$key] = $val;
						}
						//Property Area And Spaces																																													
						if($j >=78 && $j <= 88){
							$field6[$key] = $val;
						}
						$j++;
					}
					$current_date_time = Carbon::now()->toDateTimeString();
					$field1['created_at'] = $current_date_time;
					$field1['updated_at'] = $current_date_time;
					
					$field2['created_at'] = $current_date_time;
					$field2['updated_at'] = $current_date_time;
					
					$field3['created_at'] = $current_date_time;
					$field3['updated_at'] = $current_date_time;
					
					$field4['created_at'] = $current_date_time;
					$field4['updated_at'] = $current_date_time;
					
					$field5['created_at'] = $current_date_time;
					$field5['updated_at'] = $current_date_time;
					
					$field6['created_at'] = $current_date_time;
					$field6['updated_at'] = $current_date_time;
					
					$id = DB::table('properties_international')->insertGetId($field1);
					$prop_id = array('property_id'=>$id);
					DB::table('properties_fees')->insert(array_merge($prop_id, $field2));
					DB::table('properties_location')->insert(array_merge($prop_id, $field3));
					DB::table('properties_metadata')->insert(array_merge($prop_id, $field4));
					DB::table('properties_prices')->insert(array_merge($prop_id, $field5));
					DB::table('properties_specs')->insert(array_merge($prop_id, $field6));
				}
				Session::flash('message','Import Successful.');
			}else{
				Session::flash('message','No Data Found.');
			}
			
        }else{
          Session::flash('message','File too large. File must be less than 2MB.');
        }
	  }else{
         Session::flash('message','Invalid File Extension.');
      }
        return redirect('admin/importproperties');
  }
    public function uploadFile(Request $request){

    if ($request->input('submit') != null ){

    	echo "Test";

      $file = $request->file('file');

      // File Details 
      $filename = $file->getClientOriginalName();
      $extension = $file->getClientOriginalExtension();
      $tempPath = $file->getRealPath();
      $fileSize = $file->getSize();
      $mimeType = $file->getMimeType();

      // Valid File Extensions
      $valid_extension = array("csv");

      // 2MB in Bytes
      $maxFileSize = 2097152; 

      // Check file extension
      if(in_array(strtolower($extension),$valid_extension)){

        // Check file size
        if($fileSize <= $maxFileSize){

          // File upload location
          $location = 'uploads';

          // Upload file
          $file->move($location,$filename);

          // Import CSV to Database
          $filepath = public_path($location."/".$filename);

          // Reading file
          $file = fopen($filepath,"r");

          $importData_arr = array();
          $i = 0;

          while (($filedata = fgetcsv($file, 1000, ",")) !== FALSE) {
             $num = count($filedata );
             
             // Skip first row (Remove below comment if you want to skip the first row)
             /*if($i == 0){
                $i++;
                continue; 
             }*/
             for ($c=0; $c < $num; $c++) {
                $importData_arr[$i][] = $filedata [$c];
             }
             $i++;
          }
          fclose($file);

          // Insert to MySQL database
          foreach($importData_arr as $importData){


          	

          	

//           	$insertData = array(
//                "user_id"=>$importData[1],
//                "featured_property"=>$importData[2],
//                "property_name"=>$importData[3],
//                "property_slug"=>$importData[4]);
//             $dd = Properties::insertData($insertData);


				// print_r($dd);

				$Property = new Properties;
				//echo $importData[0];
				$Property->user_id = $importData[0];

				$Property->property_name= $importData[1];
				$Property->property_type = $importData[2];
				//$Property->property_slug= $importData[3];
				//$Property->property_type= $importData[3];
				//$Property->property_purpose= $importData[3];
				$Property->property_purpose= $importData[3];
				$Property->price= $importData[4];
				$Property->address= $importData[5];
				$Property->map_latitude= $importData[6];
				$Property->map_longitude= $importData[7];
				$Property->bathrooms= $importData[8];
				$Property->bedrooms= $importData[9];
				//$Property->garage= $importData[13];
				$Property->land_area= $importData[10];
				//$Property->build_area= $importData[15];
				$Property->description = $importData[11];
				//$Property->property_features= $importData[17];
				$Property->featured_image = $importData[12];
				//$Property->floor_plan= $importData[19];
				//$Property->video_code = $importData[20];
				//$Property->status = $importData[22];
				$Property->save();

				print_r($Property);

				//die;    

          }

          Session::flash('message','Import Successful.');
        }else{
          Session::flash('message','File too large. File must be less than 2MB.');
        }

      }else{
         Session::flash('message','Invalid File Extension.');
      }

    }

echo "out";
    return redirect('admin/importproperties');

    // Redirect to index
    //return redirect()->action('ImportController@index');
  }
    public function importleads(Request $request){
       if($_POST){
            $rules = ['csvfile' => 'required|mimes:csv,txt'];
            $validator = Validator::make(Input::all(), $rules);
            if ($validator->fails()) {
                return response()->json(array('errors' => $validator->getMessageBag()->toArray()));
            }
            $filename = '';
            if ($file = $request->file('csvfile')){
                $filename = time().'-'.$file->getClientOriginalName();
                $file->move(public_path('assets/temp_files/'),$filename);
            }
            $path = public_path('assets/temp_files/'.$filename);
            $file = fopen(public_path('assets/temp_files/'.$filename),"r");
            $i =1;
            $msg = '';
            while(($line = fgetcsv($file,10000, ",")) !== FALSE){
                //print_r($line);
                if($i != 1){
                    // Contact Data
                    $email_ids = (!empty($line[16]))? $line[16] : '';
                    $emai_ids = array();
                    if($email_ids !=''){
                        if(strpos($email_ids, ',') !== false) {
                            $emai_ids = explode(",",$email_ids);
                        }else{
                           $emai_ids[] = $email_ids; 
                        }
                    }
                    $phone_ids = (!empty($line[17]))? $line[17] : '';
                    $phon_ids = array();
                    if($phone_ids !=''){
                        if (strpos($phone_ids, ',') !== false) {
                            $phon_ids = explode(",",$phone_ids);
                        }else{
                           $phon_ids[] = $phone_ids; 
                        }
                    }
                    $land_ids = (!empty($line[10]))? $line[10] : '';
                    $lan_ids = array();
                    if($land_ids !=''){
                    if (strpos($land_ids, ',') !== false) {
                        $lan_ids = explode(",",$land_ids);
                    }else{
                       $lan_ids[] = $land_ids; 
                    }
                    }
                    
                    $exist_ids = '';
                    $editable = 1;
                    $query = ContactUs::select('*');
                    if(!empty($lan_ids)){
                        //echo 'Landline';
                        //print_r($lan_ids);
                        foreach($lan_ids as $key => $element) {
                            if($key == 0) {
                                $query->where('landline', 'like', '%'.$element);
                                $query->where('landline', 'like', $element.'%');
                                $query->where('landline', 'like', '%'.$element.'%');
                            }
                            $query->orWhere('landline', 'like', '%'.$element);
                            $query->orWhere('landline', 'like', $element.'%');
                            $query->orWhere('landline', 'like', '%'.$element.'%');
                        }
                    }
                    if(!empty($emai_ids)){
                        foreach($emai_ids as $key => $element) {
                        if($key == 0) {
                            $query->where('email', 'like', '%'.$element);
                            $query->where('email', 'like', $element.'%');
                            $query->where('email', 'like', '%'.$element.'%');
                        }
                        $query->orWhere('email', 'like', '%'.$element);
                        $query->orWhere('email', 'like', $element.'%');
                        $query->orWhere('email', 'like', '%'.$element.'%');
                    }
                    }
                    if(!empty($phon_ids)){
                        foreach($phon_ids as $key => $element) {
                            echo $key .'=>'. $element;
                            if($key == 0) {
                                $query->where('phone', 'like', '%'.$element);
                                $query->where('phone', 'like', $element.'%');
                                $query->where('phone', 'like', '%'.$element.'%');
                            }
                            $query->orWhere('phone', 'like', '%'.$element);
                            $query->orWhere('phone', 'like', $element.'%');
                            $query->orWhere('phone', 'like', '%'.$element.'%');
                        }
                    }
                    $find_contact = $query->first();
                    if(!empty($find_contact->id)){
                        $item = $find_contact;
                    }else{
                        $item = new ContactUs;
                    }
                    if(!empty($lan_ids)){
                        $lan_count = count($lan_ids);
                        if($lan_count > 1){
                            $landline = implode(',',$lan_ids);
                        }else{
                            $landline = $lan_ids[0];
                        }
                    }else{
                        $landline ='';
                    }
                    if(!empty($emai_ids)){
                        $email_count = count($emai_ids);
                        if($email_count > 1){
                            $email = implode(',',$emai_ids);
                        }else{
                            $email = $emai_ids[0];
                        }
                    }else{
                        $email ='';
                    }
                    if(!empty($phon_ids)){
                        $phone_count = count($phon_ids);
                        if($phone_count > 1){
                            $phone = implode(',',$phon_ids);
                        }else{
                            $phone = $phon_ids[0];
                        }
                    }else{
                        $phone ='';
                    }
                    $item->source             = (!empty($line[0]))? $line[0] : '';
                    $item->name               = (!empty($line[1]))? trim($this->replace_str($line[1])) : '';
                    $item->surname            = (!empty($line[2]))? trim($this->replace_str($line[2])) : '';
                    $item->salutaion          = (!empty($line[3]))? $line[3] : '';
                    $item->designation        = (!empty($line[4]))? $line[4] : '';
                    $item->company            = (!empty($line[5]))? $line[5] : '';
                    $item->whats_app          = (!empty($line[6]))? $line[6] : '';
                    $item->facebook           = (!empty($line[7]))? $line[7] : '';
                    $item->insta              = (!empty($line[8]))? $line[8] : '';
                    $item->linkedin           = (!empty($line[9]))? $line[9] : '';
                    $item->landline           = $landline;
                    $item->profile            = (!empty($line[11]))? $line[11] : '';
                    $item->priority           = (!empty($line[12]))? $line[12] : '';
                    $item->contact_type       = (!empty($line[13]))? $line[13] : '';
                    $item->agent_activity     = (!empty($line[14]))? $line[14] : '';
                    $item->admin_activity     = (!empty($line[15]))? $line[15] : '';
                    
                    //$item->nationality        = (!empty($line[50]))? $line[50] : '';
                    $item->mobile_verified    = (!empty($line[50]))? $line[50] : '';
                    $item->email_verified     = (!empty($line[51]))? $line[51] : '';
                    $item->property_type      = (!empty($line[52]))? $line[52] : '';
                    $item->email              = $email;
                    $item->phone              = $phone;
                    $item->website            = (!empty($line[18]))? $line[18] : '';
                    $item->message            = (!empty($line[19]))? trim($this->replace_str($line[19])) : '';
                    $item->save();
                    // Enquiry Data
                    
                    if(!empty($item->id)){
                        $enqery = new Enquire;
                        $enqery->contact_id         = $item->id;
                        $enqery->property_id        = (!empty($line[20]))? $line[20] : NULL;
                        $enqery->project_item_id    = (!empty($line[21]))? $line[21] : NULL;
                        $enqery->item_type          = (!empty($line[22]))? $line[22] : '';
                        $enqery->type               = (!empty($line[23]))? $line[23] : '';
                        $enqery->agent_id           = (!empty($line[24]))? $line[24] : NULL;
                        $enqery->country            = (!empty($line[25]))? $line[25] : NULL;
                        $enqery->priority           = (!empty($line[26]))? $line[26] : '';
                        $enqery->quality            = (!empty($line[27]))? $line[27] : '';
                        $enqery->contact_type       = (!empty($line[28]))? $line[28] : '';
                        $enqery->agent_activity     = (!empty($line[29]))? $line[29] : '';
                        $enqery->admin_activity     = (!empty($line[30]))? $line[30] : '';
                        $enqery->listing_type       = (!empty($line[31]))? $line[31] : '';
                        $enqery->exclusive_status   = (!empty($line[32]))? $line[32] : '';
                        $enqery->construction_status= (!empty($line[33]))? $line[33] : '';
                        $state_id = (!empty($line[34]))? $line[34] : NULL;
                        if($state_id == 'NULL'){$state_id = 0;}
                        $enqery->state_id           = $state_id;
                        $community_id = (!empty($line[35]))? $line[35] : NULL;
                        if($community_id == 'NULL'){$community_id = 0;}
                        if(is_int($community_id) ==''){$community_id = NULL;}
                        $enqery->community_id       = $community_id;
                        $sub_community_id = (!empty($line[36]))? $line[36] : NULL;
                        if($sub_community_id == 'NULL'){$sub_community_id = 0;}
                        $enqery->sub_community_id   = $sub_community_id;
                        $enqery->project_id         = (!empty($line[37]))? $line[37] : NULL;
                        $enqery->building           = (!empty($line[38]))? $line[38] : '';
                        $enqery->price_min          = (!empty($line[39]))? $line[39] : '';
                        $enqery->price_max          = (!empty($line[40]))? $line[40] : '';
                        $enqery->bedroom_min        = (!empty($line[41]))? $line[41] : '';
                        $enqery->bedroom_max        = (!empty($line[42]))? $line[42] : '';
                        $enqery->contact_source     = (!empty($line[43]))? $line[43] : '';
                        $enqery->lead_source        = (!empty($line[44]))? $line[44] : '';
                        $enqery->property_image     = (!empty($line[45]))? $line[45] : '';
                        $enqery->message            = (!empty($line[46]))? trim($this->replace_str($line[46])) : '';
                        $enqery->status             = (!empty($line[47]))? $line[47] : 1;
                        $enqery->contact_date       = (!empty($line[48]))? $line[48] : NULL;
                        $lead_status = (!empty($line[49]))? $line[49] : 0;
                        $ls=0;
                        if($lead_status !=0){
                            if($lead_status == 'Not Yet contacted'){ $ls =1; }
                            if($lead_status == 'Not contactable'){ $ls =2; }
                            if($lead_status == 'Searching'){ $ls =3; }
                            if($lead_status == 'Viewing'){ $ls =4; }
                            if($lead_status == 'Under offer'){ $ls =5; }
                        }
                        $enqery->lead_status        = $ls;
                        $enqery->save();
                    }	
                    
                    $msg = '<div class="alert alert-success" role="alert"><h4 class="alert-heading pull-left pr-10"><i class="fa fa-check-circle" aria-hidden="true" style="font-size: 34px;"></i></h4><strong>Done !</strong><p>successfully Uploaded.</p></div>';
                }else{
                    $msg = '<div class="alert alert-danger" role="alert"><h4 class="alert-heading pull-left pr-10"><i class="fa fa-times-circle" aria-hidden="true" style="font-size: 34px;"></i></h4><strong>Oops !</strong><p>Something Went Wrong.</p></div>';
                }
                $i++;
            }
            fclose($file);
            echo $msg;
       }
   }
}
