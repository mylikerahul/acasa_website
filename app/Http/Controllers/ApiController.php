<?php
namespace App\Http\Controllers;
use Auth;
use App\Models\User;
use App\Models\Properties;
use App\Models\Projects;
use App\Models\Project_specs;
use App\Models\Project_gallery;
use App\Models\PropertyGallery;
use App\Models\Enquire;
use App\Models\Types;
use App\Models\Location;
use App\Models\Leads;
use App\Models\Specification;
use App\Models\Propertiescity;
use App\Models\Minareaunit;
use App\Models\Maxareaunit;
use App\Models\Propertiesage;
use App\Models\Propertiespricerooms;
use App\Models\Propertiesprices;
use App\Models\Indiapropertymeta;
use App\Models\PropertieType;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\URL;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Session;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Crypt; 

use GuzzleHttp\Client;

class ApiController extends Controller
{
    public function index()
    { 

        $username = 'customercare@dluxuryhomes.com';
        $password = '217e58b8ad9b451984499a23d0d7416d';
         
         $url = 'https://connector.b2bbricks.com/api/Login/Authenticate';
        $context = stream_context_create(array(
            'http' => array(
                'header'  => "Authorization: Basic " . base64_encode("$username:$password")
            )
        ));
        //$data = file_get_contents($url, true, $context);

		$data = file_get_contents($url, false,  $context);


        // $url = 'https://connector.b2bbricks.com/api/Property/GetProperties?filter.searchText&filter.pageIndex=0&filter.pageSize=50';
    	 

        // $json = file_get_contents($url);

        // $obj = json_decode($json);
        //  ini_set("allow_url_fopen", 1);

        print_r($data);
    			    
        
    }
	
	public function Authenticate()
	{
		$client = new Client([
			'headers'	=> ['content-type'=>'application/json'],
		]);
		$response = $client->request('POST', 'https://connector.b2bbricks.com/api/Login/Authenticate',[
			'json'	=>	[
							'username'	=>	'customercare@dluxuryhomes.com',
							'password'	=>	'217e58b8ad9b451984499a23d0d7416d',
						],
		]);
		
		$data = $response->getBody();
		$data = json_decode($data);
		
		return  $data->access_token;
	}
	
	public function Login()
	{
		
		$client = new Client([
			'headers'	=> ['content-type'=>'application/json', 'Authorization'=>'Bearer  '.$this->Authenticate()],
		]);
		
		$response = $client->request('GET', 'https://connector.b2bbricks.com/api/Login/Me?apiKey='.$this->Authenticate(),[
			'json'	=>	[
							'username'	=>	'customercare@dluxuryhomes.com',
							'password'	=>	'@Jude@69005',
						],
		]);
		
		$data = $response->getBody();
		$data = json_decode($data);
		
		print_r($data);
	}
	
	
	
	public function GetProperties()
	{
		
		$client = new Client([
			'headers'	=> ['content-type'=>'application/json', 'Authorization'=>'Bearer  '.$this->Authenticate()],
		]);
		
		$response = $client->request('GET', 'https://connector.b2bbricks.com/api/Property/GetProperties?filter.searchText&filter.pageIndex=2&filter.pageSize=30');
		
		$data = $response->getBody();
		$data = json_decode($data);
		//echo "<pre>";
		//print_r($data);
		if(count($data)>0)
		{
		   
			foreach($data as $pro)
			{
			        //property type
				    $property_types_data = array(
				                                'types'  =>  trim($pro->PropertyTypeText),
				                                'slug'   =>  str_slug($pro->PropertyTypeText, "-"),
				                                'property_for' => 'India',
				                                );
				   
				    $property_types = PropertieType::where('types',trim($pro->PropertyTypeText))->first();
					if($property_types){    
					    $property_type_id = $property_types->id;
						//$property_type = PropertieType::where('types',trim($pro->PropertyTypeText))->update($property_types_data);
					}else{
						$property_type_id = PropertieType::insertGetId($property_types_data);
					}
					
					//location
					$location_data = array(
					                        'country_location'  =>  '103', //or International,
					                        'location'          =>  $pro->Location,
					                        'slug'              =>  str_slug($pro->Location, "-"),
					                        'status'            =>  '1',
					                       );
				/*	$locations = Location::where('location',trim($pro->Location))->first();
					if($locations){
					    $location_id = $locations->id;
						//$location = Location::where('location',trim($pro->Location))->update($location_data);
					}else{
						$location_id = Location::insertGetId($location_data);
					}
					*/
					$location_id ='24';
					
					
					$featured_images = $this->getproperty_images($pro->Id);
					if($featured_images)
					{
						foreach($featured_images as $featured_imgs)
						{
						    $featured_image 	= $featured_imgs->Url;
						    break;
						}
					}else{
					    $featured_image = '';
					}
					
					$building = !empty($pro->BuildingName) ? $pro->BuildingName .', ' : '';
					$street_name = !empty($pro->StreetName) ? $pro->StreetName .', ' : '';
					 $state = !empty($pro->State) ? $pro->State .', ' : '';
					$city = !empty($pro->City) ? $pro->City .', ' : '';
				
				
				$property_data = array(
				                        'p_id'              =>      $pro->Id,
				                        'RefNumber'         =>      $pro->RefNumber,  
				                        'user_id'           =>      '4',                //api user 
				                        'property_name'     =>      addslashes($pro->Title),
				                        'property_slug'     =>      str_slug($pro->Title, "-"),
				                        'property_type'     =>      $property_type_id,
				                        'location'          =>      $location_id,
				                        'property_purpose'  =>      $pro->WantToText,
				                        'street_name'       =>      $pro->StreetName,
				                        'address'           =>      $building .' '.  $street_name . ' ' . $city .' '. $state,
				                        'map_latitude'      =>      $pro->Latitude,
				                        'map_longitude'     =>      $pro->Longitude,
				                        'city'              =>      $pro->City,
				                        'district'          =>      '',
				                        'pincode'           =>      $pro->PinCode,
				                        'landmark'          =>      $pro->Landmark,
				                        'state'             =>      $pro->State,
				                        'country'           =>      '103',
				                        'featured_image'    =>      $featured_image,
				                        'description'       =>      addslashes($pro->Description),
				                        'video_code'        =>      $pro->YouTubeUrl,
				                        'price'             =>      $pro->Price,
				                        'total_room'        =>      $pro->TotalRoom,
				                        'max_area'          =>      $pro->MaxArea,
			                            'max_areaunit'       =>     $pro->MaxAreaUnit,
			                            'min_area'           =>     $pro->MinArea,
			                            'min_areaunit'       =>     $pro->MinAreaUnit,
				                        'status'             =>      1,
				                        
				                    );
				
					$properties = Properties::where('p_id',$pro->Id)->first();
					if($properties){ 
					    $property_id = $properties->id;
						$property = Properties::where('p_id',$pro->Id)->update($property_data);
					}else{
						$property_id = Properties::insertGetId($property_data);;
					}
					
					
					//$property->property_features = $inputs['property_features'];
					
			//echo $property->id; die;
			//to add prperty images
					$property_images = $this->getproperty_images($pro->Id);
					if($property_images)
					{
					    
						foreach($property_images as $pro_imgs)
						{
						    $gallaery_data = array(
							                    'property_id'  =>  $property_id,
							                    'image_name'   => $pro_imgs->Url,
							                    'added_by'      => 'api',
							    );
							    
							$propertiy_images = PropertyGallery::where(['property_id'=>$property_id,'image_name'=>$pro_imgs->Url ])->get();
							if(count($propertiy_images)>0){       
								//PropertyGallery::where(['property_id'=>$property_id,'image_name'=>$pro_imgs->Url ])->update($gallaery_data);
							}else{
								PropertyGallery::insertGetId($gallaery_data);
							}
							
						}
					}
					
					
					//property price data
					
					$property_price_data = array(
					                            'property_id'           =>     $property_id ,
					                            'deposite_price'        =>     $pro->DepositePrice,
					                            'deposite_price_negotiable' =>  $pro->NegotiableAmount,
					                            'price_rate'                =>  $pro->Rate,
					                            'starting_price'            =>  $pro->Price,
					                            'no_of_conference_room'     =>  $pro->Conference,
					                            'total_room'                =>  $pro->TotalRoom,
					                            'master_bedroom'            =>  $pro->MasterBedRoom,
					                            'child_bedroom'             =>  $pro->ChildBedRoom,
					                            'guest_room'                =>  $pro->GuestRoom,
					                            'other_room'                =>  $pro->OtherRoom,
					                            'ensuite_bathRoom'          =>  $pro->EnsuiteBathRoom,
					                            'common_bathRoom'           =>  $pro->CommonBathRoom,
					                            'total_bathRoom'            =>  $pro->TotalBathRoom,
					                            'facing'                    =>  $pro->Facing,
					                            'furnishing'                =>  $pro->Furnishing,
					                            'flooring'                  =>  $pro->Flooring,
					                            'floor_number'              =>  $pro->FloorNumber,
					                            'total_lift'                =>  $pro->TotalLift,
					                            'total_floor'               =>  $pro->TotalFloor,
					                            'saleable_area'             =>  $pro->SaleArea,
					                            'saleable_areaUnit'         =>  $pro->SaleAreaUnit,
					                            'built_area'                =>  $pro->BuiltArea,
					                            'built_areaUnit'            =>  $pro->BuiltAreaUnit,
					                            'carpet_area'               =>  $pro->CarpetArea,
					                            'carpet_areaUnit'           =>  $pro->CarpetAreaUnit,
					                            'max_area'                  =>  $pro->MaxArea,
					                            'max_areaunit'              =>  $pro->MaxAreaUnit,
					                            'min_area'                  =>  $pro->MinArea,
					                            'min_areaunit'              =>  $pro->MinAreaUnit,
					                            'plot_size'                 =>  $pro->PlotSize,
					                            'plot_sizeunit'             =>  $pro->PlotSizeUnit,
					                            'Plotlength'                =>  $pro->Plotlength,
					                            'Plotwidth'                 =>  $pro->Plotwidth,
					                            'currency_type'             =>  $pro->PriceText,
					                            'Transaction'               =>  $pro->Transaction,
					                            'SocietyName'               =>  $pro->SocietyName,
					                            'Possession'                =>  $pro->Possession,
					                            'Obligation'                =>  $pro->Obligation,
					                            'Url'                       =>  $pro->Url,
					                            'WebsiteKeyword'            =>  $pro->WebsiteKeyword,
					                            'OtherAmenities'            =>  $pro->OtherAmenities,
					                            'JVRation2'                 =>  $pro->JVRation2,
					                            'IsDepositRefund'           =>  $pro->IsDepositRefund,
					                            'Usp'                       =>  $pro->Usp,
					                            'Purpose'                   =>  $pro->Purpose,
					                            'MSEB'                      =>  $pro->MSEB,
					                            'LegalCharges'              =>  $pro->LegalCharges,
					                            'EntranceCharges'           =>  $pro->EntranceCharges,
					                            'WaterMeterCharges'         =>  $pro->WaterMeterCharges,
					                            'FormationCharges'          =>  $pro->FormationCharges,
					                        );
							
					$properties_room = Propertiespricerooms::where('property_id',$property_id)->first();
					if($properties_room){   
					    
						$propertyroom = Propertiespricerooms::where('property_id',$property_id)->update($property_price_data);
					}else{
						$propertyroom =  Propertiespricerooms::insertGetId($property_price_data);
					}
					
					/*$propertyroom->total_no_of_towers = $inputs['total_no_of_towers'];
					$propertyroom->total_units 		= $inputs['total_units'];
					$propertyroom->bedroom_type 	= $inputs['bedroom_type'];
					$propertyroom->pet_friendly 	= $inputs['pet_friendly'];
					$propertyroom->hrs_water_supply = $inputs['hrs_water_supply'];*/
					
					$property_price_d = array(
					                            'property_id'   =>  $property_id,
					                            'listing_price' =>  $pro->Price,
					                    );
					$properties_price = Propertiesprices::where('property_id',$property_id)->first();
					if($properties_price){       
						$property_price = Propertiesprices::where('property_id',$property_id)->update($property_price_d);
					}else{
						$property_price =  Propertiesprices::insertGetId($property_price_d);
					}
					
					
					
				   $propertymetas_data = array(
				                                'property_id'               =>  $property_id,
				                                'office_telephone_number'   =>  $pro->EmployeeMobile,
				                                'contact_person_name'       =>  $pro->EmployeeName,
				                                'developers_contact_person_email' =>    $pro->EmployeeEmail,
				                                'contact_person_mobile'           =>    $pro->EmployeeMobile,
				                                'building_name'                   =>    $pro->PropertyName,
				                                'ref_number'                      =>    $pro->RefNumber,
				                                'property_age'                    =>    $pro->PropertyAge,
				                                'ownership'                       =>    $pro->Ownership,
				                                'no_of_cabins'                    =>    $pro->NoOfCabins,
				                                'no_of_parking'                   =>    $pro->NoOfParking,
				                                'booking_deposit'                 =>    $pro->BookingAmount,
				                                'number_of_floors'                =>     $pro->FloorNumber,
				                                'VirtualTour'                     =>    $pro->VirtualTour,
				                                'YouTubeUrl'                      =>    $pro->YouTubeUrl,
				                                'LeasePeriod'                     =>    $pro->LeasePeriod,
				                                'LockinPeriod'                  =>      $pro->LockinPeriod,
				                                'FSI'                           =>      $pro->FSI,
				                                'EMI'                           =>      $pro->EMI,
				                                'BuilderRating'                 =>      $pro->BuilderRating,
				                                'SanctionStatus'                =>      $pro->SanctionStatus,
				                                'LicenseStatus'                 =>      $pro->LicenseStatus,
				                                'SeatingCapacity'               =>      $pro->SeatingCapacity,
				                                'Zone'                          =>      $pro->Zone,
				                                'GlassFacade'                   =>      $pro->GlassFacade,
				                                'MezzanineArea'                 =>      $pro->MezzanineArea,
				                                'Cubicles'                      =>      $pro->Cubicles,
				                                'Chairs'                        =>      $pro->Chairs,
				                                'VisitorRoom'                   =>      $pro->VisitorRoom,
				                                'ACCentral'                     =>      $pro->ACCentral,
				                                'NoOfWorkstations'              =>      $pro->NoOfWorkstations,
				                                'NoOfReception'                 =>      $pro->NoOfReception,
				                    );
				                    
					
					$propertymetas = Indiapropertymeta::where('property_id',$property_id)->first();
					if($propertymetas){       
						$propertymeta = Indiapropertymeta::where('property_id',$property_id)->update($propertymetas_data);
					}else{
						$propertymeta = Indiapropertymeta::insertGetId($propertymetas_data);
					}

				
					
			}
		}
		
		
		
	}
	
	public function GetProjects()
	{
		
		$client = new Client([
			'headers'	=> ['content-type'=>'application/json', 'Authorization'=>'Bearer  '.$this->Authenticate()],
		]);
		
		$response = $client->request('GET', 'https://connector.b2bbricks.com/api/Project/GetProjects?filter.pageIndex=1&filter.pageSize=30'); 
		
		$data = $response->getBody();
		$data = json_decode($data);
		//echo "<pre>";
		//print_r($data);
		
		if(count($data)>0)
		{
			foreach($data as $pro)
			{
			    $project_data = array(
    			                    "ProjectId"         =>   $pro->ProjectId,
                                    "ProjectNumber"     =>   $pro->ProjectNumber,
                                    "MemberId"          =>    $pro->MemberId,
                                    "ProjectName"       =>   $pro->ProjectName,
                                    "Description"       =>   $pro->Description ,
                                    "Specifications"    =>   $pro->Specifications ,
                                    "StartDate"         =>   $pro->StartDate ,
                                    "EndDate"           =>   $pro->EndDate ,
                                    "BuildingName"      =>   $pro->BuildingName ,
                                    "StreetName"        =>   $pro->StreetName ,
                                    "LocationName"      =>   $pro->LocationName ,
                                    "CityName"          =>   $pro->CityName ,
                                    "StateName"         =>   $pro->StateName ,
                                    "PinCode"           =>   $pro->PinCode ,
                                    "LandMark"          =>   $pro->LandMark ,
                                    "country"           =>   'India' ,
                                    "Vaastu"            =>   $pro->Vaastu ,
                                    "Lift"              =>   $pro->Lift ,
                                    "Club"              =>   $pro->Club ,
                                    "RainWaterHaresting"=>   $pro->RainWaterHaresting ,
                                    "PowerBackup"       =>   $pro->PowerBackup ,
                                    "GasConnection"     =>   $pro->GasConnection ,
                                    "SwimmingPool"      =>   $pro->SwimmingPool ,
                                    "Parking"           =>   $pro->Parking ,
                                    "Security"          =>   $pro->Security ,
                                    "InternetConnection"=>   $pro->InternetConnection ,
                                    "Gym"               =>   $pro->Gym ,
                                    "ServantQuarters"   =>   $pro->ServantQuarters ,
                                    "Balcony"           =>   $pro->Balcony ,
                                    "PlayArea"          =>   $pro->PlayArea ,
                                    "CCTV"              =>   $pro->CCTV ,
                                    "ReservedPark"      =>   $pro->ReservedPark ,
                                    "Intercom"          =>   $pro->Intercom ,
                                    "Lawn"              =>   $pro->Lawn ,
                                    "Terrace"           =>   $pro->Terrace ,
                                    "Garden"            =>   $pro->Garden ,
                                    "EarthquakeConstruction"    => $pro->EarthquakeConstruction ,
                                    "LastUpdated"               =>  $pro->LastUpdated ,
                                    
                                    "LogoUrl"                   =>  $pro->LogoUrl ,
                                    "IsFeatured"                =>  $pro->IsFeatured ,
                                    "Url"                       =>  $pro->Url ,
                                    "status"                       =>  1 ,
			        
			        );
			    $projects = Projects::select('id')->where('ProjectId',$pro->ProjectId)->first();
				if($projects){   
				    $project_id = $projects->id;
					Projects::where('ProjectId',$pro->ProjectId)->update($project_data);
				}else{
					$project_id = Projects::insertGetId($project_data);
				}
				
				
				$project_specifications = array(
				                                "project_id"        =>  $project_id,
				                                "EmployeeName"      =>   $pro->EmployeeName ,
                                                "EmployeeMobile"    =>   $pro->EmployeeMobile ,
                                                "EmployeeEmail"     =>   $pro->EmployeeEmail ,
                                                "MemberName"        =>   $pro->MemberName ,
                                                "MemberMobile"      =>   $pro->MemberMobile ,
                                                "ReplyEmail"        =>   $pro->ReplyEmail,
                                                "ReplyMobile"       =>   $pro->ReplyMobile,
                                                "Title"             =>   $pro->Title ,
                                                "CompanyName"       =>   $pro->CompanyName ,
                                                "MaxArea"           =>   $pro->MaxArea ,
                                                "MinArea"           =>   $pro->MinArea ,
                                                "MaxPrice"          =>   $pro->MaxPrice ,
                                                "MinPrice"          =>   $pro->MinPrice ,
                                                "ProjectPlanText"   =>   $pro->ProjectPlanText ,
                                                "TotalRoomCsv"      =>   $pro->TotalRoomCsv ,
                                                "PropertyTypeCsv"   =>   $pro->PropertyTypeCsv ,
                                                "Latitude"          =>   $pro->Latitude ,
                                                "Longitude"         =>   $pro->Longitude ,
                                                "WebsiteKeyword"    =>   $pro->WebsiteKeyword ,
                                                "DeveloperName"     =>   $pro->DeveloperName ,
                                                "OtherAmenities"    =>    $pro->OtherAmenities ,
                                                "TransactionName"   =>   $pro->TransactionName ,
                                                "PossessionName"    =>  $pro->PossessionName ,
                                                "ReraNumber"        =>  $pro->ReraNumber ,
                                                "VirtualTour"       =>  $pro->VirtualTour ,
                                                "YouTubeUrl"        =>   $pro->YouTubeUrl ,
                                                "TotalRecords"      =>  $pro->TotalRecords ,
                                                "IsCommencement"    =>  $pro->IsCommencement ,
                                                "IsOccupancy"       =>  $pro->IsOccupancy ,
                                                "ApprovedBy"        =>  $pro->ApprovedBy ,
                                                "TotalArea"         =>  $pro->TotalArea,
                                                "OpenSpace"         =>  $pro->OpenSpace
				    
				    );
				    
				    $projects_specific = Project_specs::select('id')->where('project_id',$project_id)->first();
    				if($projects_specific){  
    					Project_specs::where('project_id',$project_id)->update($project_specifications);
    				}else{
    					Project_specs::insertGetId($project_specifications);
    				}
    				
    				
    				
    				$project_gallery = array(
    				                        "project_id"    => $project_id,
    				                        "Url"           => $pro->Url,
    				                    );
    				Project_gallery::insertGetId($project_gallery);
    				
    				$project_images = $this->getproject_images($pro->ProjectId);
					if($project_images)
					{
						foreach($project_images as $pro_imgs)
						{
							$project_gallery = array(
    				                        "project_id"    => $project_id,
    				                        "Url"           => $pro_imgs->Url,
    				                    );
    				        Project_gallery::insertGetId($project_gallery);
						}
						
						
					}
    				
    				
				
				
				
				
			}
		}
	
	}
	
	public function GetFeaturedProjects()
	{
		
		$client = new Client([
			'headers'	=> ['content-type'=>'application/json', 'Authorization'=>'Bearer  '.$this->Authenticate()],
		]);
		
		$response = $client->request('GET', 'https://connector.b2bbricks.com/api/Project/GetFeaturedProejcts');
		
		$data = $response->getBody();
		$data = json_decode($data);
		echo "<pre>";
		print_r($data);
	}
	
	public function GetRecentProperties()
	{
		
		$client = new Client([
			'headers'	=> ['content-type'=>'application/json', 'Authorization'=>'Bearer  '.$this->Authenticate()],
		]);
		
		$response = $client->request('GET', 'https://connector.b2bbricks.com/api/Property/GetRecentProperties');
		
		$data = $response->getBody();
		$data = json_decode($data);
		//echo "<pre>";
		//print_r($data);
		if(count($data)>0)
		{
		   
			foreach($data as $pro)
			{
			        //property type
				    $property_types_data = array(
				                                'types'  =>  trim($pro->PropertyTypeText),
				                                'slug'   =>  str_slug($pro->PropertyTypeText, "-"),
				                                'property_for' => 'India',
				                                );
				   
				    $property_types = PropertieType::where('types',trim($pro->PropertyTypeText))->first();
					if($property_types){    
					    $property_type_id = $property_types->id;
						//$property_type = PropertieType::where('types',trim($pro->PropertyTypeText))->update($property_types_data);
					}else{
						$property_type_id = PropertieType::insertGetId($property_types_data);
					}
					
					//location
					$location_data = array(
					                        'country_location'  =>  'India', //or International,
					                        'location'          =>  $pro->Location,
					                        'slug'              =>  str_slug($pro->Location, "-"),
					                        'status'            =>  '1',
					                       );
					$locations = Location::where('location',trim($pro->Location))->first();
					if($locations){
					    $location_id = $locations->id;
						//$location = Location::where('location',trim($pro->Location))->update($location_data);
					}else{
						$location_id = Location::insertGetId($location_data);
					}
					
					
					$featured_images = $this->getproperty_images($pro->Id);
					if($featured_images)
					{
						foreach($featured_images as $featured_imgs)
						{
						    $featured_image 	= $featured_imgs->Url;
						    break;
						}
					}else{
					    $featured_image = '';
					}
					
					$building = !empty($pro->BuildingName) ? $pro->BuildingName .', ' : '';
					$street_name = !empty($pro->StreetName) ? $pro->StreetName .', ' : '';
					 $state = !empty($pro->State) ? $pro->State .', ' : '';
					$city = !empty($pro->City) ? $pro->City .', ' : '';
				
				
				$property_data = array(
				                        'p_id'              =>      $pro->Id,
				                        'RefNumber'         =>      $pro->RefNumber,  
				                        'user_id'           =>      '4',                //api user 
				                        'property_name'     =>      addslashes($pro->Title),
				                        'property_slug'     =>      str_slug($pro->Title, "-"),
				                        'property_type'     =>      $property_type_id,
				                        'location'          =>      $location_id,
				                        'property_purpose'  =>      $pro->WantToText,
				                        'street_name'       =>      $pro->StreetName,
				                        'address'           =>      $building .' '.  $street_name . ' ' . $city .' '. $state,
				                        'map_latitude'      =>      $pro->Latitude,
				                        'map_longitude'     =>      $pro->Longitude,
				                        'city'              =>      $pro->City,
				                        'district'          =>      '',
				                        'pincode'           =>      $pro->PinCode,
				                        'landmark'          =>      $pro->Landmark,
				                        'state'             =>      $pro->State,
				                        'country'           =>      'India',
				                        'featured_image'    =>      $featured_image,
				                        'description'       =>      addslashes($pro->Description),
				                        'video_code'        =>      $pro->YouTubeUrl,
				                        'status'            =>      1,
				                        
				                    );
				
					$properties = Properties::where('p_id',$pro->Id)->first();
					if($properties){ 
					    $property_id = $properties->id;
						$property = Properties::where('p_id',$pro->Id)->update($property_data);
					}else{
						$property_id = Properties::insertGetId($property_data);;
					}
					
					
					//$property->property_features = $inputs['property_features'];
					
			//echo $property->id; die;
			//to add prperty images
					$property_images = $this->getproperty_images($pro->Id);
					if($property_images)
					{
					    
						foreach($property_images as $pro_imgs)
						{
						    $gallaery_data = array(
							                    'property_id'  =>  $property_id,
							                    'image_name'   => $pro_imgs->Url,
							                    'added_by'      => 'api',
							    );
							    
							$propertiy_images = PropertyGallery::where(['property_id'=>$property_id,'image_name'=>$pro_imgs->Url ])->get();
							if(count($propertiy_images)>0){       
								//PropertyGallery::where(['property_id'=>$property_id,'image_name'=>$pro_imgs->Url ])->update($gallaery_data);
							}else{
								PropertyGallery::insertGetId($gallaery_data);
							}
							
						}
					}
					
					
					//property price data
					
					$property_price_data = array(
					                            'property_id'           =>     $property_id ,
					                            'deposite_price'        =>     $pro->DepositePrice,
					                            'deposite_price_negotiable' =>  $pro->NegotiableAmount,
					                            'price_rate'                =>  $pro->Rate,
					                            'starting_price'            =>  $pro->Price,
					                            'no_of_conference_room'     =>  $pro->Conference,
					                            'total_room'                =>  $pro->TotalRoom,
					                            'master_bedroom'            =>  $pro->MasterBedRoom,
					                            'child_bedroom'             =>  $pro->ChildBedRoom,
					                            'guest_room'                =>  $pro->GuestRoom,
					                            'other_room'                =>  $pro->OtherRoom,
					                            'ensuite_bathRoom'          =>  $pro->EnsuiteBathRoom,
					                            'common_bathRoom'           =>  $pro->CommonBathRoom,
					                            'total_bathRoom'            =>  $pro->TotalBathRoom,
					                            'facing'                    =>  $pro->Facing,
					                            'furnishing'                =>  $pro->Furnishing,
					                            'flooring'                  =>  $pro->Flooring,
					                            'floor_number'              =>  $pro->FloorNumber,
					                            'total_lift'                =>  $pro->TotalLift,
					                            'total_floor'               =>  $pro->TotalFloor,
					                            'saleable_area'             =>  $pro->SaleArea,
					                            'saleable_areaUnit'         =>  $pro->SaleAreaUnit,
					                            'built_area'                =>  $pro->BuiltArea,
					                            'built_areaUnit'            =>  $pro->BuiltAreaUnit,
					                            'carpet_area'               =>  $pro->CarpetArea,
					                            'carpet_areaUnit'           =>  $pro->CarpetAreaUnit,
					                            'max_area'                  =>  $pro->MaxArea,
					                            'max_areaunit'              =>  $pro->MaxAreaUnit,
					                            'min_area'                  =>  $pro->MinArea,
					                            'min_areaunit'              =>  $pro->MinAreaUnit,
					                            'plot_size'                 =>  $pro->PlotSize,
					                            'plot_sizeunit'             =>  $pro->PlotSizeUnit,
					                            'Plotlength'                =>  $pro->Plotlength,
					                            'Plotwidth'                 =>  $pro->Plotwidth,
					                            'currency_type'             =>  $pro->PriceText,
					                            'Transaction'               =>  $pro->Transaction,
					                            'SocietyName'               =>  $pro->SocietyName,
					                            'Possession'                =>  $pro->Possession,
					                            'Obligation'                =>  $pro->Obligation,
					                            'Url'                       =>  $pro->Url,
					                            'WebsiteKeyword'            =>  $pro->WebsiteKeyword,
					                            'OtherAmenities'            =>  $pro->OtherAmenities,
					                            'JVRation2'                 =>  $pro->JVRation2,
					                            'IsDepositRefund'           =>  $pro->IsDepositRefund,
					                            'Usp'                       =>  $pro->Usp,
					                            'Purpose'                   =>  $pro->Purpose,
					                            'MSEB'                      =>  $pro->MSEB,
					                            'LegalCharges'              =>  $pro->LegalCharges,
					                            'EntranceCharges'           =>  $pro->EntranceCharges,
					                            'WaterMeterCharges'         =>  $pro->WaterMeterCharges,
					                            'FormationCharges'          =>  $pro->FormationCharges,
					                        );
							
					$properties_room = Propertiespricerooms::where('property_id',$property_id)->first();
					if($properties_room){   
					    
						$propertyroom = Propertiespricerooms::where('property_id',$property_id)->update($property_price_data);
					}else{
						$propertyroom =  Propertiespricerooms::insertGetId($property_price_data);
					}
					
					/*$propertyroom->total_no_of_towers = $inputs['total_no_of_towers'];
					$propertyroom->total_units 		= $inputs['total_units'];
					$propertyroom->bedroom_type 	= $inputs['bedroom_type'];
					$propertyroom->pet_friendly 	= $inputs['pet_friendly'];
					$propertyroom->hrs_water_supply = $inputs['hrs_water_supply'];*/
					
					$property_price_d = array(
					                            'property_id'   =>  $property_id,
					                            'listing_price' =>  $pro->Price,
					                    );
					$properties_price = Propertiesprices::where('property_id',$property_id)->first();
					if($properties_price){       
						$property_price = Propertiesprices::where('property_id',$property_id)->update($property_price_d);
					}else{
						$property_price =  Propertiesprices::insertGetId($property_price_d);
					}
					
					
					
				   $propertymetas_data = array(
				                                'property_id'               =>  $property_id,
				                                'office_telephone_number'   =>  $pro->EmployeeMobile,
				                                'contact_person_name'       =>  $pro->EmployeeName,
				                                'developers_contact_person_email' =>    $pro->EmployeeEmail,
				                                'contact_person_mobile'           =>    $pro->EmployeeMobile,
				                                'building_name'                   =>    $pro->PropertyName,
				                                'ref_number'                      =>    $pro->RefNumber,
				                                'property_age'                    =>    $pro->PropertyAge,
				                                'ownership'                       =>    $pro->Ownership,
				                                'no_of_cabins'                    =>    $pro->NoOfCabins,
				                                'no_of_parking'                   =>    $pro->NoOfParking,
				                                'booking_deposit'                 =>    $pro->BookingAmount,
				                                'number_of_floors'                =>     $pro->FloorNumber,
				                                'VirtualTour'                     =>    $pro->VirtualTour,
				                                'YouTubeUrl'                      =>    $pro->YouTubeUrl,
				                                'LeasePeriod'                     =>    $pro->LeasePeriod,
				                                'LockinPeriod'                  =>      $pro->LockinPeriod,
				                                'FSI'                           =>      $pro->FSI,
				                                'EMI'                           =>      $pro->EMI,
				                                'BuilderRating'                 =>      $pro->BuilderRating,
				                                'SanctionStatus'                =>      $pro->SanctionStatus,
				                                'LicenseStatus'                 =>      $pro->LicenseStatus,
				                                'SeatingCapacity'               =>      $pro->SeatingCapacity,
				                                'Zone'                          =>      $pro->Zone,
				                                'GlassFacade'                   =>      $pro->GlassFacade,
				                                'MezzanineArea'                 =>      $pro->MezzanineArea,
				                                'Cubicles'                      =>      $pro->Cubicles,
				                                'Chairs'                        =>      $pro->Chairs,
				                                'VisitorRoom'                   =>      $pro->VisitorRoom,
				                                'ACCentral'                     =>      $pro->ACCentral,
				                                'NoOfWorkstations'              =>      $pro->NoOfWorkstations,
				                                'NoOfReception'                 =>      $pro->NoOfReception,
				                    );
				                    
					
					$propertymetas = Indiapropertymeta::where('property_id',$property_id)->first();
					if($propertymetas){       
						$propertymeta = Indiapropertymeta::where('property_id',$property_id)->update($propertymetas_data);
					}else{
						$propertymeta = Indiapropertymeta::insertGetId($propertymetas_data);
					}

					//$propertymeta->developers_office_address = $inputs['developers_office_address'];
					//$propertymeta->ceo_name = $inputs['ceo_name'];
					
					/*$propertymeta->rera_number = $inputs['rera_number'];
					$propertymeta->rera_link = $inputs['rera_link'];
					$propertymeta->project_name = $inputs['project_name'];
					$propertymeta->specifications = $inputs['specifications'];
					$propertymeta->furniture_included = $inputs['furniture_included'];
					$propertymeta->start_date = $inputs['start_date'];
					$propertymeta->end_date = $inputs['end_date'];*/
					
					/*$propertymeta->building_age = $inputs['building_age'];
					$propertymeta->east_west = $inputs['east_west'];
					$propertymeta->remark = $inputs['remark'];
					$propertymeta->possession = $inputs['possession'];
					$propertymeta->possession_month  = $inputs['possession_month'];
					$propertymeta->possession_year = $inputs['possession_year']; */
					
					/*$propertymeta->flat_no = $inputs['flat_no'];
					$propertymeta->maintainance_charges = $inputs['maintainance_charges'];
					$propertymeta->transaction_type = $inputs['transaction_type'];*/
					
					//$propertymeta->is_document_verified = $inputs['is_document_verified'];
					/*$propertymeta->source_type = $inputs['source_type'];
					$propertymeta->property_source = $inputs['property_source'];
					$propertymeta->internal_note = $inputs['internal_note'];*/
					
					//$propertymeta->no_of_pantry = $inputs['no_of_pantry'];
					
					/*$propertymeta->commission = $inputs['commission'];
					$propertymeta->loan_approved_by_bank = $inputs['loan_approved_by_bank'];
					$propertymeta->fire_system = $inputs['fire_system']; */
					
					//$propertymeta->number_of_buildings = $inputs['number_of_buildings'];
					//$propertymeta->cctv = $inputs['cctv'];
					//$propertymeta->ada_facility_available = $inputs['ada_facility_available'];
					//$propertymeta->payment_plan_details = $inputs['payment_plan_details'];
					//$propertymeta->nearest_train_station = $inputs['nearest_train_station'];
				    //$propertymeta->nearest_hospital = $inputs['nearest_hospital'];
					//$propertymeta->show_apartment_ready = $inputs['show_apartment_ready'];
					 //$propertymeta->reg_fee = $inputs['reg_fee'];
					 //$propertymeta->approx_registration_charges = $inputs['approx_registration_charges'];
					 //$propertymeta->preferred_time_to_view = $inputs['preferred_time_to_view'];
					 //$propertymeta->water_source = $inputs['water_source'];
					 //$propertymeta->monthly_parking_charges = $inputs['monthly_parking_charges'];
					 //$propertymeta->gas_line_bill = $inputs['gas_line_bill'];
					
			}
		}
	}
	 
	 
	public function getpopularlocalities()
	{
		
		$client = new Client([
			'headers'	=> ['content-type'=>'application/json', 'Authorization'=>'Bearer  '.$this->Authenticate()],
		]);
		
		$response = $client->request('GET', 'https://connector.b2bbricks.com/api/Property/getpopularlocalities');
		
		$data = $response->getBody();
		$data = json_decode($data);
		echo "<pre>";
		print_r($data);
	}
	
	public function getproperty_images($property_id)
	{
		
		$client = new Client([
			'headers'	=> ['content-type'=>'application/json', 'Authorization'=>'Bearer  '.$this->Authenticate()],
		]);
		
		$response = $client->request('GET', 'https://connector.b2bbricks.com/api/Property/getpropertyimages?propertyid='.$property_id);
		
		$data = $response->getBody();
		$data = json_decode($data);
		return $data;
	}
	
	public function getproject_images($project_id)
	{
		
		$client = new Client([
			'headers'	=> ['content-type'=>'application/json', 'Authorization'=>'Bearer  '.$this->Authenticate()],
		]);
	
		$response = $client->request('GET', 'https://connector.b2bbricks.com/api/Project/getprojectimages?propertyid='.$project_id);
		
		$data = $response->getBody();
		$data = json_decode($data);
		return $data;
	}
	
	public function GetProject()
	{
		$client = new Client([
			'headers'	=> ['content-type'=>'application/json', 'Authorization'=>'Bearer  '.$this->Authenticate()],
		]);
		
		$response = $client->request('GET', 'https://connector.b2bbricks.com/api/Project/getprojects');
		
		$data = $response->getBody();
		$data = json_decode($data);
		print_r($data);
	}
	
	public function featured_project(){
		$datas = Projects::where(['status'=>'1','featured_project'=>1,'country'=>250])->limit(4)->get();
		$html ='';
		foreach($datas as $item){
			$html .= product_item($item);
		}
		echo $html;
	}
	
}
