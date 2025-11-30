<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;


use App\Models\User;
use App\Models\Properties;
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
use App\Models\Indiapropertymeta;
use App\Models\PropertieType;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\URL;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Crypt; 


use App\Models\Projects;
use App\Models\PropertieTypelist;


use GuzzleHttp\Client;

class SwaggerApiCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'swagger:api';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Swagger  Api to get properties';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        //to get recent properties
		$client = new Client([
			'headers'	=> ['content-type'=>'application/json', 'Authorization'=>'Bearer  '.$this->Authenticate()],
		]);
		
		$response = $client->request('GET', 'https://connector.b2bbricks.com/api/Property/GetRecentProperties');
		
		$data = $response->getBody();
		$data = json_decode($data);
		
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
				                        'price'             =>      $pro->Price,
				                        'total_room'        =>      $pro->TotalRoom,
				                        'max_area'          =>      $pro->MaxArea,
			                            'max_areaunit'       =>     $pro->MaxAreaUnit,
			                            'min_area'           =>     $pro->MinArea,
			                            'min_areaunit'       =>     $pro->MinAreaUnit,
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
					
			}
		}
		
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
	
	
}
