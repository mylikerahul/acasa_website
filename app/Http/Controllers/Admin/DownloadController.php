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


class DownloadController extends MainAdminController{
    public function __construct(){
		 $this->middleware('auth');
		 parent::__construct();
    }
    public function download_active_project(){
		$fileName = 'Active-project-list.csv';
		//where('status', 1)
		$tasks = Projects::orderBy('id', 'desc')->get();
        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );
        $columns = array('ProjectRefId','user','state','city','community', 'sub_community', 'listing_type', 
		'occupancy', 'qc', 'completion_date', 'vacating_date', 'exclusive_status', 'property_ids', 'floor_media_ids', 
		'gallery_media_ids', 'developer_id', 'ProjectId', 'ProjectNumber', 'MemberId', 'ProjectName', 'Description', 
		'featured_project', 'dld_permit', 'views', 'title_deep', 'Spa_number', 'from_duration', 'to_duration', 'availability_type', 
		'price', 'price_end', 'askprice', 'currency', 'property_type', 'unit', 'bedroom', 'area', 'area_end', 'area_size', 
		'agent', 'Specifications', 'StartDate', 'EndDate', 'BuildingName', 'StreetName', 'LocationName', 'CityName', 'StateName', 
		'PinCode', 'LandMark', 'country', 'floors', 'rooms', 'total_building', 'kitchen_type', 'amenities', 'Vaastu', 'Lift', 'Club', 
		'RainWaterHaresting', 'PowerBackup', 'GasConnection', 'SwimmingPool', 'Parking', 'Security', 'InternetConnection', 'Gym', 
		'ServantQuarters', 'Balcony', 'PlayArea', 'CCTV', 'ReservedPark', 'Intercom', 'Lawn', 'Terrace', 'Garden', 
		'EarthquakeConstruction', 'LogoUrl', 'Url', 'video_url','whatsapp_url', 'featured_image', 'IsFeatured', 'LastUpdated', 'keyword', 
		'seo_title', 'meta_description', 'canonical_tags', 'project_slug', 'listing_agent_id', 'identifying_channel', 'marketing_channel', 
		'contact_channel', 'owner_id','owner_developer_id', 'owner_agreement', 'owner_commision', 'owner_creation_date', 'owner_listing_date', 
		'documents_id', 'status', 'verified', 'template', 'created_at', 'updated_at');
        $callback = function() use($tasks, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($tasks as $task){
				$user_name ='';
				if(!empty($task->user_id)){
					$gui = getUserInfo($task->user_id);
					$user_name = (!empty($gui->full_name))? $gui->full_name : '';
				}
				$state_id ='';
				if(!empty($task->state_id)){
					$gcd = get_city_data($task->state_id);
					$state_id = (!empty($gcd->name))? $gcd->name : '';
				}
				$city_id ='';
				if(!empty($task->city_id)){
					$gcd = get_community_data($task->city_id);
					$city_id = (!empty($gcd->name))? $gcd->name : '';
				}
				$community_id ='';
				if(!empty($task->community_id)){
					$gscd = get_sub_community_data($task->community_id);
					$community_id = (!empty($gscd->name))? $gscd->name :'';
				}
				$sub_community_id ='';
				if(!empty($task->sub_community_id)){
					$gpd = get_project_data($task->sub_community_id);
					$sub_community_id =(!empty($gpd->name))? $gpd->name : '';
				}
				$currency_id ='';
				if(!empty($task->currency_id)){
					$gci = get_currency_id($task->currency_id);
					$currency_id = (!empty($gci->label))? $gci->label : '';
				}
				$agent_id ='';
				if(!empty($task->agent_id)){
					$gui = getUserInfo($task->agent_id);
					$agent_id = (!empty($gui->full_name))? $gui->full_name : '';
				}
				$listing_agent_id ='';
				if(!empty($task->listing_agent_id)){
					$gui_l = getUserInfo($task->listing_agent_id);
					$listing_agent_id = (!empty($gui_l->full_name))? $gui_l->full_name : '';
				}
				$ProjectId ='';
				if(!empty($task->ProjectId)){
					$gpdi=get_project_data($task->ProjectId);
					$ProjectId = (!empty($gpdi->name))? $gpdi->name : '';
				}
				$developer_id ='';
				if(!empty($task->developer_id)){
					$gidi=getINTDeveloperInfo($task->developer_id);
					$developer_id = (!empty($gidi->name))? $gidi->name : '';
				}
                $row['id']  = $task->id;
                $row['user_id']  = $user_name;
                $row['state_id']  = $state_id;
                $row['city_id']  = $city_id;
                $row['community_id']  = $community_id;
                $row['sub_community_id']  = $sub_community_id;
                $row['listing_type']  = $task->listing_type;
                $row['occupancy']  = $task->occupancy;
                $row['qc']  = $task->qc;
                $row['completion_date']  = $task->completion_date;
                $row['vacating_date']  = $task->vacating_date;
                $row['exclusive_status']  = $task->exclusive_status;
                $row['property_ids']  = $task->property_ids;
                $row['floor_media_ids']  = $task->floor_media_ids;
                $row['gallery_media_ids']  = $task->gallery_media_ids;
                $row['developer_id']  = $developer_id;
                $row['ProjectId']  = $ProjectId;
                $row['ProjectNumber']  = $task->ProjectNumber;
                $row['MemberId']  = $task->MemberId;
                $row['ProjectName']  = $task->ProjectName;
                $row['Description']  = strstr(strip_tags($task->Description), '. ', true).'.';
                $row['featured_project']  = $task->featured_project;
                $row['dld_permit']  = $task->dld_permit;
                $row['views']  = $task->views;
                $row['title_deep']  = $task->title_deep;
                $row['Spa_number']  = $task->Spa_number;
                $row['from_duration']  = $task->from_duration;
                $row['to_duration']  = $task->to_duration;
                $row['availability_type']  = $task->availability_type;
                $row['price']  = $task->price;
                $row['price_end']  = $task->price_end;
                $row['askprice']  = $task->askprice;
                $row['currency_id']  = $currency_id;
                $row['property_type']  = $task->property_type;
                $row['unit']  = $task->unit;
                $row['bedroom']  = $task->bedroom;
                $row['area']  = $task->area;
                $row['area_end']  = $task->area_end;
                $row['area_size']  = $task->area_size;
                $row['agent_id']  = $agent_id;
                $row['Specifications']  = $task->Specifications;
                $row['StartDate']  = $task->StartDate;
                $row['EndDate']  = $task->EndDate;
                $row['BuildingName']  = $task->BuildingName;
                $row['StreetName']  = $task->StreetName;
                $row['LocationName']  = $task->LocationName;
                $row['CityName']  = $task->CityName;
                $row['StateName']  = $task->StateName;
                $row['PinCode']  = $task->PinCode;
                $row['LandMark']  = $task->LandMark;
                $row['country']  = $task->country;
                $row['floors']  = $task->floors;
                $row['rooms']  = $task->rooms;
                $row['total_building']  = $task->total_building;
                $row['kitchen_type']  = $task->kitchen_type;
                $row['amenities']  = $task->amenities;
                $row['Vaastu']  = $task->Vaastu;
                $row['Lift']  = $task->Lift;
                $row['Club']  = $task->Club;
                $row['RainWaterHaresting']  = $task->RainWaterHaresting;
                $row['PowerBackup']  = $task->PowerBackup;
                $row['GasConnection']  = $task->GasConnection;
                $row['SwimmingPool']  = $task->SwimmingPool;
                $row['Parking']  = $task->Parking;
                $row['Security']  = $task->Security;
                $row['InternetConnection']  = $task->InternetConnection;
                $row['Gym']  = $task->Gym;
                $row['ServantQuarters']  = $task->ServantQuarters;
                $row['Balcony']  = $task->Balcony;
                $row['PlayArea']  = $task->PlayArea;
                $row['CCTV']  = $task->CCTV;
                $row['ReservedPark']  = $task->ReservedPark;
                $row['Intercom']  = $task->Intercom;
                $row['Lawn']  = $task->Lawn;
                $row['Terrace']  = $task->Terrace;
                $row['Garden']  = $task->Garden;
                $row['EarthquakeConstruction']  = $task->EarthquakeConstruction;
                $row['LogoUrl']  = $task->LogoUrl;
                $row['Url']  = $task->Url;
                $row['video_url']  = $task->video_url;
                $row['whatsapp_url']  = $task->whatsapp_url;
                $row['featured_image']  = $task->featured_image;
                $row['IsFeatured']  = $task->IsFeatured;
                $row['LastUpdated']  = $task->LastUpdated;
                $row['keyword']  = $task->keyword;
                $row['seo_title']  = $task->seo_title;
                $row['meta_description']  = $task->meta_description;
                $row['canonical_tags']  = $task->canonical_tags;
				
				$link = '';
				$commu = (!empty($task->BuildingName))? $task->BuildingName : '';
				if(!empty($task->city_id)){
				$cid = get_community_data($task->city_id);
				$commu = (!empty($cid['name']))? $cid['name'] : '';
				}
				$commu = str_replace(' ', '-', strtolower($commu));
				$link = url('dubai/'.$commu.'/'.$task->project_slug.'/');
				
                $row['project_slug']  = $link;
                $row['listing_agent_id']  = $listing_agent_id;
                $row['identifying_channel']  = $task->identifying_channel;
                $row['marketing_channel']  = $task->marketing_channel;
                $row['contact_channel']  = $task->contact_channel;
                $row['owner_id']  = $task->owner_id;
                $row['owner_developer_id']  = $task->owner_developer_id;
                $row['owner_agreement']  = $task->owner_agreement;
                $row['owner_commision']  = $task->owner_commision;
                $row['owner_creation_date']  = $task->owner_creation_date;
                $row['owner_listing_date']  = $task->owner_listing_date;
                $row['documents_id']  = $task->documents_id;
                $row['status']  = $task->status;
                $row['verified']  = $task->verified;
                $row['template']  = $task->template;
                $row['created_at']  = $task->created_at;
                $row['updated_at']  = $task->updated_at;
                fputcsv($file, array(
				$row['id'],$row['user_id'],$row['state_id'],$row['city_id'],$row['community_id'],$row['sub_community_id'],
				$row['listing_type'],$row['occupancy'],$row['qc'],$row['completion_date'],$row['vacating_date'],$row['exclusive_status'],
				$row['property_ids'],$row['floor_media_ids'],$row['gallery_media_ids'],$row['developer_id'],$row['ProjectId'],
				$row['ProjectNumber'],$row['MemberId'],$row['ProjectName'],$row['Description'],$row['featured_project'],
				$row['dld_permit'],$row['views'],$row['title_deep'],$row['Spa_number'],$row['from_duration'],$row['to_duration'],
				$row['availability_type'],$row['price'],$row['price_end'],$row['askprice'],$row['currency_id'],$row['property_type'],
				$row['unit'],$row['bedroom'],$row['area'],$row['area_end'],$row['area_size'],$row['agent_id'],$row['Specifications'],
				$row['StartDate'],$row['EndDate'],$row['BuildingName'],$row['StreetName'],$row['LocationName'],$row['CityName'],
				$row['StateName'],$row['PinCode'],$row['LandMark'],$row['country'],$row['floors'],$row['rooms'],$row['total_building'],
				$row['kitchen_type'],$row['amenities'],$row['Vaastu'],$row['Lift'],$row['Club'],$row['RainWaterHaresting'],
				$row['PowerBackup'],$row['GasConnection'],$row['SwimmingPool'],$row['Parking'],$row['Security'],
				$row['InternetConnection'],$row['Gym'],$row['ServantQuarters'],$row['Balcony'],$row['PlayArea'],$row['CCTV'],
				$row['ReservedPark'],$row['Intercom'],$row['Lawn'],$row['Terrace'],$row['Garden'],$row['EarthquakeConstruction'],
				$row['LogoUrl'],$row['Url'],$row['video_url'],$row['whatsapp_url'],$row['featured_image'],$row['IsFeatured'],$row['LastUpdated'],
				$row['keyword'],$row['seo_title'],$row['meta_description'],$row['canonical_tags'],$row['project_slug'],
				$row['listing_agent_id'],$row['identifying_channel'],$row['marketing_channel'],$row['contact_channel'],$row['owner_id'],$row['owner_developer_id'],
				$row['owner_agreement'],$row['owner_commision'],$row['owner_creation_date'],$row['owner_listing_date'],
				$row['documents_id'],$row['status'],$row['verified'],$row['template'],$row['created_at'],$row['updated_at']));
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }
    public function download_active_property(){
		$fileName = 'property-list.csv';
		$tasks = Properties::orderBy('status', 'asc')->get();
        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );
        $columns = array(
		'Property_ref_id','p_id','project_id','listing_type','occupancy','qc','dld_permit','views','bathrooms','title_deep','Spa_number',
		'from_duration','to_duration','availability_type','RefNumber','user_id','developer','featured_property','property_name','keyword',
		'seo_title','meta_description','property_slug','property_type','location','property_purpose','address','map_latitude','map_longitude',
		'pincode','landmark','country','state_id','city_id','community_id','sub_community_id','agent_id','building','description',
		'property_features','featured_image','floor_media_ids','gallery_media_ids','developer_id','video_url','whatsapp_url','flooring','furnishing','video_code',
		'price','price_end','askprice','currency_id','bedroom','kitchen_room','guest_room','other_room','total_room','floor_no','lift','max_area',
		'min_area','area','area_end','area_size','amenities','parking','property_status','ReraNumber','unit','complete_date','listing_agent_id',
		'modify_by_admin','identifying_channel','marketing_channel','contact_channel','owner_id','owner_agreement','owner_commision',
		'owner_creation_date','owner_listing_date','exclusive_status','completion_date','vacating_date','documents_id','status','created_at',
		'updated_at');
        $callback = function() use($tasks, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($tasks as $task){
				$user_name ='';
				if(!empty($task->user_id)){
					$gui = getUserInfo($task->user_id);
					$user_name = (!empty($gui->full_name))? $gui->full_name : '';
				}
				$state_id ='';
				if(!empty($task->state_id)){
					$gcd = get_city_data($task->state_id);
					$state_id = (!empty($gcd->name))? $gcd->name : '';
				}
				$city_id ='';
				if(!empty($task->city_id)){
					$gcd = get_community_data($task->city_id);
					$city_id = (!empty($gcd->name))? $gcd->name : '';
				}
				$community_id ='';
				if(!empty($task->community_id)){
					$gscd = get_sub_community_data($task->community_id);
					$community_id = (!empty($gscd->name))? $gscd->name :'';
				}
				$sub_community_id ='';
				if(!empty($task->sub_community_id)){
					$gpd = get_project_data($task->sub_community_id);
					$sub_community_id =(!empty($gpd->name))? $gpd->name : '';
				}
				$currency_id ='';
				if(!empty($task->currency_id)){
					$gci = get_currency_id($task->currency_id);
					$currency_id = (!empty($gci->label))? $gci->label : '';
				}
				$agent_id ='';
				if(!empty($task->agent_id)){
					$gui = getUserInfo($task->agent_id);
					$agent_id = (!empty($gui->full_name))? $gui->full_name : '';
				}
				$listing_agent_id ='';
				if(!empty($task->listing_agent_id)){
					$gui_l = getUserInfo($task->listing_agent_id);
					$listing_agent_id = (!empty($gui_l->full_name))? $gui_l->full_name : '';
				}
				$ProjectId ='';
				if(!empty($task->project_id)){
					$gpdi=get_project($task->project_id);
					$ProjectId = (!empty($gpdi->ProjectName))? $gpdi->ProjectName : '';
				}
				$developer_id ='';
				if(!empty($task->developer_id)){
					$gidi=getINTDeveloperInfo($task->developer_id);
					$developer_id = (!empty($gidi->name))? $gidi->name : '';
				}
                $row['Property_ref_id'] = $task->id;
                $row['p_id']  = $task->p_id;
                $row['project_id']  = $ProjectId;
                $row['listing_type']  = $task->listing_type;
                $row['occupancy']  = $task->occupancy;
                $row['qc']  = $task->qc;
                $row['dld_permit']  = $task->dld_permit;
                $row['views']  = $task->views;
                $row['bathrooms']  = $task->bathrooms;
                $row['title_deep']  = $task->title_deep;
                $row['Spa_number']  = $task->Spa_number;
                $row['from_duration']  = $task->from_duration;
                $row['to_duration']  = $task->to_duration;
                $row['availability_type']  = $task->availability_type;
                $row['RefNumber']  = $task->RefNumber;
                $row['user_id']  = $user_name;
                $row['developer']  = $task->developer;
                $row['featured_property']  = $task->featured_property;
                $row['property_name']  = $task->property_name;
                $row['keyword']  = $task->keyword;
                $row['seo_title']  = $task->seo_title;
                $row['meta_description']  = $task->meta_description;
                $row['property_slug']  = $task->property_slug;
                $row['property_type']  = $task->property_type;
                $row['location']  = $task->location;
                $row['property_purpose']  = $task->property_purpose;
                $row['address']  = $task->address;
                $row['map_latitude']  = $task->map_latitude;
                $row['map_longitude']  = $task->map_longitude;
                $row['pincode']  = $task->pincode;
                $row['landmark']  = $task->landmark;
                $row['country']  = $task->country;
                $row['state_id']  = $state_id;
                $row['city_id']  = $city_id;
                $row['community_id']  = $community_id;
                $row['sub_community_id']  = $sub_community_id;
                $row['agent_id']  = $agent_id;
                $row['building']  = $task->building;
                $row['description']  = $task->description;
                $row['property_features']  = $task->property_features;
                $row['featured_image']  = $task->featured_image;
                $row['floor_media_ids']  = $task->floor_media_ids;
                $row['gallery_media_ids']  = $task->gallery_media_ids;
                $row['developer_id']  = $developer_id;
                $row['video_url']  = $task->video_url;
                $row['whatsapp_url']  = $task->whatsapp_url;
                $row['flooring']  = $task->flooring;
                $row['furnishing']  = $task->furnishing;
                $row['video_code']  = $task->video_code;
                $row['price']  = $task->price;
                $row['price_end']  = $task->price_end;
                $row['askprice']  = $task->askprice;
                $row['currency_id']  = $currency_id;
                $row['bedroom']  = $task->bedroom;
                $row['kitchen_room']  = $task->kitchen_room;
                $row['guest_room']  = $task->guest_room;
                $row['other_room']  = $task->other_room;
                $row['total_room']  = $task->total_room;
                $row['floor_no']  = $task->floor_no;
                $row['lift']  = $task->lift;
                $row['max_area']  = $task->max_area;
                $row['min_area']  = $task->min_area;
                $row['area']  = $task->area;
                $row['area_end']  = $task->area_end;
                $row['area_size']  = $task->area_size;
                $row['amenities']  = $task->amenities;
                $row['parking']  = $task->parking;
                $row['property_status']  = $task->property_status;
                $row['ReraNumber']  = $task->ReraNumber;
                $row['unit']  = $task->unit;
                $row['complete_date']  = $task->complete_date;
                $row['listing_agent_id']  = $listing_agent_id;
                $row['modify_by_admin']  = $task->modify_by_admin;
                $row['identifying_channel']  = $task->identifying_channel;
                $row['marketing_channel']  = $task->marketing_channel;
                $row['contact_channel']  = $task->contact_channel;
                $row['owner_id']  = $task->owner_id;
                $row['owner_agreement']  = $task->owner_agreement;
                $row['owner_commision']  = $task->owner_commision;
                $row['owner_creation_date']  = $task->owner_creation_date;
                $row['owner_listing_date']  = $task->owner_listing_date;
                $row['exclusive_status']  = $task->exclusive_status;
                $row['completion_date']  = $task->completion_date;
                $row['vacating_date']  = $task->vacating_date;
                $row['documents_id']  = $task->documents_id;
                $row['status']  = $task->status;
                $row['created_at']  = $task->created_at;
                $row['updated_at']  = $task->updated_at;
                fputcsv($file, array(
				$row['Property_ref_id'],$row['p_id'],$row['project_id'],$row['listing_type'],$row['occupancy'],$row['qc'],$row['dld_permit'],
				$row['views'],$row['bathrooms'],$row['title_deep'],$row['Spa_number'],$row['from_duration'],$row['to_duration'],
				$row['availability_type'],$row['RefNumber'],$row['user_id'],$row['developer'],$row['featured_property'],$row['property_name'],
				$row['keyword'],$row['seo_title'],$row['meta_description'],$row['property_slug'],$row['property_type'],$row['location'],
				$row['property_purpose'],$row['address'],$row['map_latitude'],$row['map_longitude'],$row['pincode'],$row['landmark'],
				$row['country'],$row['state_id'],$row['city_id'],$row['community_id'],$row['sub_community_id'],$row['agent_id'],$row['building'],
				$row['description'] ,$row['property_features'],$row['featured_image'],$row['floor_media_ids'],$row['gallery_media_ids'],
				$row['developer_id'] ,$row['video_url'],$row['whatsapp_url'],$row['flooring'],$row['furnishing'],$row['video_code'],$row['price'],$row['price_end'],
				$row['askprice'],$row['currency_id'],$row['bedroom'],$row['kitchen_room'],$row['guest_room'],$row['other_room'],$row['total_room'],
				$row['floor_no'],$row['lift'],$row['max_area'],$row['min_area'],$row['area'],$row['area_end'],$row['area_size'],$row['amenities'],
				$row['parking'],$row['property_status'],$row['ReraNumber'],$row['unit'],$row['complete_date'],$row['listing_agent_id'],
				$row['modify_by_admin'],$row['identifying_channel'],$row['marketing_channel'],$row['contact_channel'],$row['owner_id'],
				$row['owner_agreement'],$row['owner_commision'],$row['owner_creation_date'],$row['owner_listing_date'],$row['exclusive_status'],
				$row['completion_date'],$row['vacating_date'],$row['documents_id'],$row['status'],$row['created_at'],$row['updated_at']));
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }
}