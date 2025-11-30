<?php
namespace App\Http\Controllers\Admin;
use Auth;
use App\Models\Column_action;
use App\Models\User;
use App\Models\Properties;
use App\Models\Projects;
use App\Models\PropertyGallery;
use App\Models\Enquire;
use App\Models\Types;
use App\Models\City;
use App\Models\Country;
use App\Models\State;
use App\Models\SubCommunity;
use App\Models\Community;
use App\Models\Lifestyle;
use App\Models\ContactUs;
use App\Models\Facilities;
use App\Models\Payment_plan;
use App\Models\Units;
use App\Models\Property_locations;
use App\Models\Propertiesprices;
use App\Models\Commercialamenities;
use App\Http\Requests;
use Illuminate\Http\Request;
use Session;
use App\Models\Media;
use Intervention\Image\Facades\Image; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Carbon;

class PropertiesController extends MainAdminController
{
	public function __construct(){
		 $this->middleware('auth');	
		 parent::__construct();
    }
    public function propertieslist(Request $request){
    	$u_type = Auth::User()->usertype;
    	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){
                \Session::flash('flash_message', 'Access denied!');
                return redirect('dashboard');
            }
    	if(!empty($_COOKIE['country'])){
            $country_for =  $_COOKIE['country']; 
        }else{
            $country_for = 250;  
        }
		$column = 'id';
		$value = 'desc';
		if(isset($_POST['more_filter'])){
			$input 	= $request->input();
			$keyword = array();
			if(!empty($input['keyword1'])){
				$keyw= $input['keyword1'];
				foreach($keyw as $word){
					$proj = get_project_byname($word);
					$comd = get_community_data_byname($word);
					if(!empty($proj->id)){ 
						$keyword[]['project_id'] = $proj->id;
					}
					if(!empty($comd->id)){
						$keyword[]['city_id'] = $comd->id;
					}
				}
			}
			$developer = array();
			if(!empty($input['developer_id'])){
				$developers= $input['developer_id'];
				foreach($developers as $word){
					$user = getINTDeveloperInfo($word);
					if(!empty($user->id)){
						$developer[] = $user->id;
					}
				}
			}
			$agent = array();
			if(!empty($input['agent_id'])){
				$agents= $input['agent_id'];
				foreach($agents as $word){
					$user = getUserInfo($word);
					if(!empty($user->id)){
						$agent[] = $user->id;
					}
				}
			}
			$type = array();
			if(!empty($input['for_prop'])){
				if(!empty(implode(',', $input['for_prop']))){
					$type = $input['for_prop'];
				}
			}
			$bedroom ='';
			if(!empty($input['rooms'])){
				if(!empty(implode(',', $input['rooms']))){
					$bedroom = $input['rooms'];
				}
			}
			$price_min = '';
			$price_max ='';
			
			if(!empty($input['price_from'])){
				$price_min = $input['price_from'];	
			}
			if(!empty($input['price_to'])){
				$price_max = $input['price_to'];
			}
			$size_min = '';
			$size_max ='';
			if(!empty($input['area'])){
				$size_min = $input['area'];
			}
			if(!empty($input['area_end'])){
				$size_max = $input['area_end'];
			}
			
			$property = new Properties;
			
			$propertieslist = $property->MoreFilter($keyword, $type, $size_min, $size_max, $bedroom, $price_min, $price_max, $developer, $agent)
			->select('properties.*')
			->orderBy('properties.id','desc')
			->distinct()
			->paginate(100);
			//->get();
		}else{
			if(!empty($_REQUEST)){
				//if(!empty($_REQUEST['show_hide_column'])){
					foreach($_REQUEST as $k=>$v){
						if($k !='keyword' && $k !='more_filter'){
							$column = $k;
							$value = $v;
						}
					}
				//}
			}
        	$propertieslist = Properties::where('country', $country_for)->orderBy($column,$value)->paginate(10);
		}
        $count_project = Properties::where('country',$country_for)->get()->count();
    	
		$project_sale = Properties::where('country',$country_for)->where('listing_type', 'Resale')->orderBy($column,$value)->paginate(10);	
		$count_project_sale = Properties::where('country',$country_for)->where('listing_type', 'Resale')->get()->count();
		
		$project_rent = Properties::where('country',$country_for)->where('listing_type', 'Rental')->orderBy($column,$value)->paginate(10);
		$count_project_rent = Properties::where('country',$country_for)->where('listing_type', 'Rental')->get()->count();

		$project_dev = Properties::where('country',$country_for)->where('listing_type', 'Off plan')->orderBy($column,$value)->paginate(10);
		$count_project_dev = Properties::where('country',$country_for)->where('listing_type', 'Off plan')->get()->count();
        
        $project_my = Properties::where('country',$country_for)->where('user_id', Auth::User()->id)->orderBy($column,$value)->paginate(10);
		$count_project_my = Properties::where('country',$country_for)->where('user_id', Auth::User()->id)->get()->count();
		
		if(isset($_POST['show_hide_column'])){
			$ncols = $request->input('cols');
			$all_cols = Column_action::where('module_name', 'property')->get();
			$n_cols = array();
			foreach((array) $ncols as $k=>$v){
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
			if(!empty($_GET['keyword'])){
        	$developer_by    =   (!empty($_GET['developer_by']))? $_GET['developer_by'] : '';
	        $country_for       =   (!empty($_GET['country_for']))? $_GET['country_for'] : '';	 	
		 	$keyword    =   (!empty($_GET['keyword']))? $_GET['keyword'] : '';
		 	$added_by   =   (!empty($_GET['added_by']))? $_GET['added_by'] : '';
		 	$id   =   (!empty($_GET['id']))? $_GET['id'] : '';
			//DB::enableQueryLog();
    	 	$propertieslist =  Properties::SearchByKeywordAdmin($keyword,$developer_by,$country_for,$added_by, $id)->paginate(100);
			//$queries = DB::getQueryLog();
			//DB::disableQueryLog();
			//echo 'Logged queries: <br>';
			//dump($queries);
            //$propertieslist->appends($_GET)->links(); 
			}			
        }
		if(!has_permission('project_read')){
    	    $propertieslist = [];
    	} 
    	
        return view('admin.pages.properties',compact('propertieslist', 'count_project', 'count_project_sale', 
		'project_sale', 'count_project_rent', 'project_rent', 'count_project_dev', 'project_dev', 
		'count_project_my', 'project_my'));
    }
	public function load_more_properties(Request $request){
		$order_column = $request->input('order_column');
		$order_order = $request->input('order_order');
		$column = $request->input('column');
		$value = $request->input('value');
		$count = $request->input('count');
		//$q = ContactUs::where('status', 1);
		if($column !='' && $value !=''){
			$inqs = Properties::where($column, $value)->orderBy($order_column, $order_order)->offset($count)->limit(10)->get();
		}else{
			$inqs = Properties::orderBy($order_column, $order_order)->offset($count)->limit(10)->get();
		}
		echo property_table_tr($inqs);
	}
    public function add(Request $request){
        $country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'India'; 
	    $country_id = '103';
		if($country=='India' || $country==103){
		    $country_id = '103';
		}else if($country=='Dubai' || $country==250){
		    $country_id = '250';
		}
        if($_POST){
			$data =  \Input::except(array('_token'));
			$rule=array(
			'property_slug' 	=> 'required:|unique:properties',
			'property_name' 	=> 'required',
			'description' 		=> 'required',
			);
			$validator = \Validator::make($data,$rule);
			if($validator->fails()){
				 return redirect()->back()->withInput($request->input())->withErrors($validator->messages());
			}
			
            if($request->file('featured_image')){
                ini_set('memory_limit', '-1');
                $t_user_image = $request->file('featured_image');
                $tmpFilePath = public_path() .'/upload/properties/';
                $hardPath =  $request->input('property_name').'-'.rand(1,990).'.jpg';
                $img = Image::make($t_user_image);
                $img->fit(1170, 650)->save($tmpFilePath.$hardPath);
                $image_name = $hardPath;
            }
            $price = (!empty($request->input('price')))? str_replace(',','', $request->input('price')) : NULL;
            $area = (!empty($request->input('area')))? str_replace(',','', $request->input('area')) : NULL;
            
            $data = array( 
                'property_name'     => $request->input('property_name'),
                'description'       => $request->input('description'),
                'featured_property' => (!empty($request->input('featured_property')))? $request->input('featured_property') : 0,
                'dld_permit'        => $request->input('dld_permit'),
                'views'             => $request->input('views'),
                'bathrooms'         => $request->input('bathrooms'),
                'price'             => $price,
                'currency_id'       => $request->input('currency_id'),
                'community_id'      => $request->input('community_id'),
                'sub_community_id'  => $request->input('sub_community_id'),
                'building'          => $request->input('building'),
                'unit'              => $request->input('unit'),
                'area'              => $area,
                'area_size'         => $request->input('area_size'),
                'agent_id'          => $request->input('agent_id'),
                'user_id'           =>Auth::User()->id,
                'created_at'        => Carbon::now(),
                'updated_at'        => Carbon::now()
            );
			$bedroom='';
            //$bedroom =(!empty($request->input('bedrooms')))? implode(',', $request->input('bedrooms')) : '';
			$data['bedroom'] = $bedroom;
            if(!empty($request->input('property_slug'))){
		        $Project_slug =str_slug($request->input('property_slug'), '-');
		    }else{
		        $Project_slug = str_slug($request->input('property_name'), '-');
				//$bedroom.'-'.
				$Project_slug = $Project_slug;
		    }
            if(!empty($request->input('developer_id'))){
                $data['developer_id'] = $request->input('developer_id');
            }
            if(!empty($request->input('askprice'))){
                $data['askprice'] = $request->input('askprice');
            }
            if(!empty($request->input('qc'))){
                $data['qc'] = $request->input('qc');
            }
            if(!empty($request->input('state_id'))){
                $data['state_id'] =  $request->input('state_id');
            }
            if(!empty($request->input('city_id'))){
                $data['city_id'] =  $request->input('city_id');
            }
            $cid = (!empty($request->input('country_id')))? $request->input('country_id') : $country_id;
            $data['country'] =  $cid;
            
            $exclusive_status = (!empty($request->input('exclusive_status')))? $request->input('exclusive_status') : '';
            if($exclusive_status != ''){
                $data['exclusive_status'] = $request->input('exclusive_status');
            }
            if($exclusive_status == '' || $exclusive_status == 'Exclusive' || $exclusive_status == 'Non-Exclusive'){
                if(!empty($request->input('status'))){
                    //$data['status'] = $request->input('status');
                    $data['status'] = 2;
                }else{
                    $data['status'] = 0;
                }
            }else{
                $data['status'] = 0;
            }
            if(!empty($request->input('price_end'))){
                $data['price_end'] = str_replace(',','',$request->input('price_end'));
            }
            if(!empty($request->input('area_end'))){
                $data['area_end'] = str_replace(',','',$request->input('area_end'));
            }
            
            if(!empty($Project_slug)){
                $data['property_slug'] =  $Project_slug;
            }
            if(!empty($image_name)){
                $data['featured_image'] = $image_name;
            }
            if(!empty($request->input('video_url'))){
                $data['video_url'] = $request->input('video_url');
            }
			$data['whatsapp_url'] = $request->input('whatsapp_url');
            if(!empty($request->input('listing_type'))){
                $data['listing_type'] = $request->input('listing_type');
            }
            if(!empty($request->input('occupancy'))){
                $data['occupancy'] = $request->input('occupancy');
            }
            /////////////////////////////////////
            if(!empty($request->input('title_deep'))){
            $data['title_deep'] = $request->input('title_deep');
            }
            if(!empty($request->input('Spa_number'))){
                $data['Spa_number'] = $request->input('Spa_number');
            }
            if(!empty($request->input('from_duration'))){
                $data['from_duration'] = $request->input('from_duration');
            }
            if(!empty($request->input('to_duration'))){
                $data['to_duration'] = $request->input('to_duration');
            }
            if(!empty($request->input('availability_type'))){
                $data['availability_type'] = $request->input('availability_type');
            }
            ///////////////////////////////////////
            
            if(!empty($request->input('identifying_channel'))){
                $data['identifying_channel'] =  $request->input('identifying_channel');
            }
            if(!empty($request->input('marketing_channel'))){
                $data['marketing_channel'] =  $request->input('marketing_channel');
            }
            if(!empty($request->input('contact_channel'))){
                $data['contact_channel'] =  $request->input('contact_channel');
            }
            if(!empty($request->input('owner_id'))){
                $data['owner_id'] =  $request->input('owner_id');
            }
            if(!empty($request->input('owner_agreement'))){
                $data['owner_agreement'] =  $request->input('owner_agreement');
            }
            if(!empty($request->input('owner_commision'))){
                $data['owner_commision'] =  $request->input('owner_commision');
            }
            if(!empty($request->input('owner_creation_date'))){
                $data['owner_creation_date'] =  $request->input('owner_creation_date');
            }
            if(!empty($request->input('owner_listing_date'))){
                $data['owner_listing_date'] =  $request->input('owner_listing_date');
            }
            ///////////////////// SEO Option add //////////////////
            if(!empty($request->input('keyword'))){
                $data['keyword'] = $request->input('keyword');
            }
            if(!empty($request->input('seo_title'))){
                $data['seo_title'] = $request->input('seo_title');
            }
            if(!empty($request->input('meta_description'))){
                $data['meta_description'] = $request->input('meta_description');
            }
			
            $insert_id = Properties::insertGetId($data);
            if($insert_id){
                $insert_id = Crypt::encryptString($insert_id);
                return redirect('admin/properties/edit/'.$insert_id);
            }
        }
        $types = Types::orderBy('types')->get();
        $cities = City::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $communities = Community::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $sub_communities = SubCommunity::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $lifestyles = Lifestyle::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $agents = User::where(['status'=>'1', 'usertype'=>'Agents'])->get();
        return view('admin.pages.add_properties',compact('types','cities','sub_communities','communities','lifestyles','agents'));
    }
    public function edit(Request $request,$id){
        $country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'India'; 
	    $country_id = '103';
		if($country=='India' || $country==103){
		    $country_id = '103';
		}else if($country=='Dubai' || $country==250){
		    $country_id = '250';
		}
		$decrypted_id = Crypt::decryptString($id);
        $location = Property_locations::where(['property_id'=>$decrypted_id,'type'=>'property'])->first();
		if(isset($_POST['assignment_submit'])){
			$data = array();
			$listing_agent_id = (!empty($request->input('listing_agent_id')))? implode(',', $request->input('listing_agent_id')) :NULL;
			$data['listing_agent_id'] = $listing_agent_id;
			$data['identifying_channel'] = (!empty($request->input('identifying_channel')))? $request->input('identifying_channel'):'';
			$data['marketing_channel'] = (!empty($request->input('marketing_channel')))? $request->input('marketing_channel'):'';
			$data['contact_channel'] = (!empty($request->input('contact_channel')))? $request->input('contact_channel'):'';
			Properties::where('id',$decrypted_id)->update($data);
		}else if(isset($_POST['add_contact'])){
			$data = array();
			$data['owner_id'] = (!empty($request->input('owner_id')))? implode(',', $request->input('owner_id')) :NULL;
			$data['owner_developer_id'] = (!empty($request->input('owner_developer_id')))? $request->input('owner_developer_id') :NULL;
			$data['owner_agreement'] = (!empty($request->input('owner_agreement')))? $request->input('owner_agreement'):'';
			$data['owner_commision'] = (!empty($request->input('owner_commision')))? $request->input('owner_commision'):'';
			$data['owner_creation_date'] = (!empty($request->input('owner_creation_date')))? $request->input('owner_creation_date'):NULL;
			$data['owner_listing_date'] = (!empty($request->input('owner_listing_date')))? $request->input('owner_listing_date'):NULL;
			Properties::where('id',$decrypted_id)->update($data);
		}else if($_POST){
            $data = array();
            if(!empty($request->input('developer_id'))){
                $data['developer_id'] = $request->input('developer_id');
            } 
			if(!empty($request->input('project_id'))){
                $data['project_id'] = $request->input('project_id');
            } 			
            $data['askprice'] = (!empty($request->input('askprice')))? $request->input('askprice') : NULL;
            $data['qc'] = (!empty($request->input('qc')))? $request->input('qc') : '';
            $data['property_name'] = (!empty($request->input('property_name')))? $request->input('property_name') : NULL;
            $data['description'] = (!empty($request->input('description')))? $request->input('description') : NULL;
            $data['featured_property'] = (!empty($request->input('featured_property')))? $request->input('featured_property') : NULL;
            $data['dld_permit'] = (!empty($request->input('dld_permit')))? $request->input('dld_permit') : NULL;
            $data['views'] = (!empty($request->input('views')))? $request->input('views') : NULL;
            $data['bathrooms'] = (!empty($request->input('bathrooms')))? $request->input('bathrooms') : NULL;
            $data['price'] = (!empty($request->input('price')))? str_replace(',','', $request->input('price')) : NULL;
            $data['price_end'] = (!empty($request->input('price_end')))? str_replace(',','',$request->input('price_end')) : NULL;
            $data['currency_id'] = (!empty($request->input('currency_id')))? $request->input('currency_id') : NULL;
            $community_id = (!empty($request->input('community_id')))? $request->input('community_id') : NULL;
            $data['community_id'] = $community_id;
			$sub_community_id = (!empty($request->input('sub_community_id')))? $request->input('sub_community_id') : NULL;
            $data['sub_community_id'] = $sub_community_id;
			$city_id = (!empty($request->input('city_id')))? $request->input('city_id') : NULL;
            $data['city_id'] = $city_id;
			$state_id =  (!empty($request->input('state_id')))? $request->input('state_id'): NULL;
            $data['state_id'] = $state_id;
			$cid = (!empty($request->input('country_id')))? $request->input('country_id') : $country_id;
            $data['country'] =  $cid;
            $exclusive_status = (!empty($request->input('exclusive_status')))? $request->input('exclusive_status') : NULL;
            if($exclusive_status != ''){
                $data['exclusive_status'] = $request->input('exclusive_status');
            }
			$fmedia = \App\Models\Media::where(['module_id'=>$decrypted_id, 'module_type'=>'property', 'featured'=> 1])->first();
			if(!empty($fmedia->featured)){
				if($fmedia->featured == 1){
					if($exclusive_status == '' || $exclusive_status == 'Exclusive' || $exclusive_status == 'Non-Exclusive'){
						if(!empty($request->input('status'))){
							$data['status'] = $request->input('status');
						}else{
							$data['status'] = 0;
						}
					}else{
						$data['status'] = 0;
					}
				}else{
					$data['status'] = 2;
				}
			}else{
				$data['status'] = 2;
			}
            
            $data['building'] = (!empty($request->input('building')))? $request->input('building') : NULL;
            $data['unit'] = (!empty($request->input('unit')))? $request->input('unit') : '';
            $bedroom =(!empty($request->input('bedrooms')))? implode(',', $request->input('bedrooms')) : NULL;
			$data['bedroom'] = $bedroom;
			$listing_type = (!empty($request->input('listing_type')))? $request->input('listing_type') : NULL;
			
			if(!empty($request->input('property_slug'))){
				$Project_slug =str_slug($request->input('property_slug'), '-');
			}else{
				$Project_slug = str_slug($request->input('property_name'), '-');
				$type ='';
				if((!empty($location->apartment)) || (!empty($location->villa)) || (!empty($location->user_commercial)) || (!empty($location->land))){
					$type .= (!empty($location->apartment))? str_slug(str_replace(',', '-', $location->apartment), '-') : '';
					$type .=(!empty($location->villa))? str_slug(str_replace(',', '-',$location->villa), '-') : '';
					$type .=(!empty($location->user_commercial))? str_slug(str_replace(',', '-',$location->user_commercial), '-') : '';
					$type .=(!empty($location->land))? str_slug(str_replace(',', '-',$location->land), '-') : '';
				}
				$project_type1 = '';
				if(!empty($listing_type)){
					if($listing_type =='Rental'){
						$ltype = 'Rent';
						$project_type1 = 'LR';
					}
					if($listing_type =='Resale'){
						$ltype = 'Sale';
						$project_type1 = 'LS';
					}
					if($listing_type =='Off plan'){
						$ltype = 'New Development';
						$project_type1 = 'LN';
					}
				}
				if(!empty($ltype)){
					$ltype = str_slug($ltype, '-');	
				}else{
					$ltype = '';
				}
				$place = (!empty($city_id))? get_community_data($city_id)->name : '';
				$pro = Properties::select('id', 'created_at')->where('id',$decrypted_id)->first();
				$ref = '';
				if(!empty($pro->created_at)){
					$c_date =  date("y", strtotime($pro->created_at));
					$ref = $project_type1.''.$c_date.''.$pro->id;
				}
				$bedroom = str_replace(' ', '', str_replace(',','-',$bedroom));
				$Project_slug = $bedroom.''.$type.'-for-'.$ltype.'-in-'.$Project_slug.'-'.$place.'-'.$ref;
			}
			
            $data['area'] = (!empty($request->input('area')))? str_replace(',','', $request->input('area')) : NULL;
            $data['area_end'] = (!empty($request->input('area_end')))? str_replace(',','',$request->input('area_end')):NULL;
            $data['area_size'] = (!empty($request->input('area_size')))? $request->input('area_size') : NULL;
            $data['agent_id'] = (!empty($request->input('agent_id')))? $request->input('agent_id') : NULL;
            $data['user_id']           = Auth::User()->id;
            $data['updated_at']        = Carbon::now();
            $data['video_url'] = (!empty($request->input('video_url')))? $request->input('video_url') : NULL;
			$data['whatsapp_url'] = (!empty($request->input('whatsapp_url')))? $request->input('whatsapp_url') : NULL;
			$data['listing_type'] = $listing_type;
            $data['occupancy'] = (!empty($request->input('occupancy')))? $request->input('occupancy') : NULL;
            $data['identifying_channel'] = (!empty($request->input('identifying_channel')))? $request->input('identifying_channel') : NULL;
            $data['marketing_channel'] = (!empty($request->input('marketing_channel')))? $request->input('marketing_channel') : NULL;
            $data['contact_channel'] = (!empty($request->input('contact_channel')))? $request->input('contact_channel') : NULL;
            $data['owner_id'] = (!empty($request->input('owner_id')))? $request->input('owner_id') : NULL;
            $data['owner_agreement'] = (!empty($request->input('owner_agreement')))? $request->input('owner_agreement') : NULL;
            $data['owner_commision'] = (!empty($request->input('owner_commision')))? $request->input('owner_commision') : NULL;
			$data['completion_date'] = (!empty($request->input('completion_date')))? $request->input('completion_date') : NULL;
            $data['owner_creation_date'] = (!empty($request->input('owner_creation_date')))? $request->input('owner_creation_date') : NULL;
            $data['owner_listing_date'] = (!empty($request->input('owner_listing_date')))? $request->input('owner_listing_date') : NULL;
            $data['title_deep'] = (!empty($request->input('title_deep')))? $request->input('title_deep') : NULL;
            $data['Spa_number'] = (!empty($request->input('Spa_number')))? $request->input('Spa_number') : NULL;
            $data['from_duration'] = (!empty($request->input('from_duration')))? $request->input('from_duration') : NULL;
            $data['to_duration'] = (!empty($request->input('to_duration')))? $request->input('to_duration') : NULL;
            $data['availability_type'] = (!empty($request->input('availability_type')))? $request->input('availability_type') : NULL;
            
			/*validation Point */
			$data1 =  \Input::except(array('_token'));
			$property1 = Properties::findOrFail($decrypted_id);
			$rule=array(
			'property_name' 	=> 'required',
			'description' 		=> 'required',
			);
			$pslug = (!empty($property1->property_slug))? $property1->property_slug : '';
			if($pslug != $Project_slug){
				$rule['property_slug'] = 'required:|unique:properties';
			}else{
				$rule['property_slug'] = 'required';
			}
			$validator = \Validator::make($data1,$rule);
			if($validator->fails()){
				 return redirect()->back()->withInput($request->input())->withErrors($validator->messages());
			}
			/*End Validation Point */
			
			if(!empty($Project_slug)){
                $data['property_slug'] =  $Project_slug;
            }
            ///////////////////// SEO Option add //////////////////
            if(!empty($request->input('keyword'))){
                $data['keyword'] = $request->input('keyword');
            }
            if(!empty($request->input('seo_title'))){
                $data['seo_title'] = $request->input('seo_title');
            }
            if(!empty($request->input('meta_description'))){
                $data['meta_description'] = $request->input('meta_description');
            }
			$data['canonical_tags'] = (!empty($request->input('canonical_tags')))? $request->input('canonical_tags') : '';
			
            /////////////////// End Seo Option Add ///////////////
            Properties::where('id',$decrypted_id)->update($data);
        }
        $property = Properties::findOrFail($decrypted_id);
        
        ////////////////////
        if(!empty($property->gallery_media_ids)){
            $i_mids= array();
            $g_ids = (!empty($property->gallery_media_ids))? $property->gallery_media_ids : '';
            
            if (strpos($g_ids, ',') !== false) {
                $i_mids = explode(",",$g_ids);
            }else{
               $i_mids[] = $g_ids; 
            }
            
            if(!empty($i_mids)){
                $medias = Media::whereIn('id', $i_mids)->get();
        		foreach($medias as $media){
        			$img_name= (!empty($media->path))? $media->path : '';
        			if($img_name !=''){
        				$file = public_path().'/upload/media/'.$img_name;
        				if(file_exists($file)){
    						$thumb = 310;
    						$medium = 650;
        					
        					$th_path = public_path().'/upload/media/thumbnail/'.$img_name;
        					$md_path = public_path().'/upload/media/medium/'.$img_name;
        					
        					$img = Image::make($file);
        					$img->backup();
        					if(!file_exists($th_path)){
            					$img->resize(null, $thumb, function ($constraint) {
            					  $constraint->aspectRatio();
            					});
            					$img->save('upload/media/thumbnail/'.$img_name);
        					}
        					$img->reset();
        					if(!file_exists($md_path)){
            					$img->resize(null, $medium, function ($constraint) {
            					  $constraint->aspectRatio();
            					});
            					$img->save('upload/media/medium/'.$img_name);
        					}
        				}
        			}
        		}
            }
            
        }
        ///////////////
        
        $types = Types::orderBy('types')->get();
        $cities = City::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $communities = Community::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $sub_communities = SubCommunity::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $lifestyles = Lifestyle::where(['status'=>'1', 'country_id'=>$country_id])->get();
        $agents = User::where(['status'=>'1', 'usertype'=>'Agents'])->get();
        $amenities = Commercialamenities::get();
        $fac = Facilities::where(['property_id'=>$decrypted_id,'type'=>'property'])->first();
        $pricing = Propertiesprices::where(['property_id'=>$decrypted_id,'type'=>'property'])->first();
        $previous = Properties::select('id')->where('id', '<', $decrypted_id)->orderBy('id','desc')->first();
        $next = Properties::select('id')->where('id', '>', $decrypted_id)->orderBy('id','desc')->first();
        $units_ids = Units::where('module_id',$decrypted_id)->whereNotNull('listing_ids')->first();
        $units = Units::where('module_id',$decrypted_id)->whereNull('listing_ids')->get();
        
		return view('admin.pages.addupdate_properties',compact('property', 'amenities','types','cities','sub_communities','communities','lifestyles','agents', 'fac','pricing','location','previous','next','units_ids','units'));
    }
    public function save_tags_proj_pro(Request $request){
        $data =  \Input::except(array('_token'));
	    $inputs = $request->all();
    }
    public function facilities_save(Request $request){
        $data =  \Input::except(array('_token'));
	    $inputs = $request->all();
        $product_id = Crypt::decryptString($inputs['id']);
        $facilities = Facilities::where('property_id', $product_id)->first();
		if(!empty($inputs['status'])){
			$item_type = (!empty($inputs['type']))? $inputs['type'] : 'property';
			if($item_type == 'Project' || $item_type == 'project'){
				Projects::where('id', $product_id)->update(['status' =>$inputs['status']]);
			}
			if($item_type == 'Property' || $item_type == 'property'){
				Properties::where('id', $product_id)->update(['status' =>$inputs['status']]);
			}
		}
        if(empty($facilities)){
            $facilities = new Facilities;    
        }
        if($_POST){
            $facilities->property_id = $product_id;
            $facilities->type = (!empty($inputs['type']))? $inputs['type'] : '';
            $facilities->kitchen_open_plan= (!empty($inputs['kitchen_open_plan']))? $inputs['kitchen_open_plan'] : '';
            $facilities->kitchen_closed= (!empty($inputs['kitchen_closed']))? $inputs['kitchen_closed'] : '';
            $facilities->back_kitchen= (!empty($inputs['back_kitchen']))? $inputs['back_kitchen'] : '';
            
            $facilities->dry_pantry= (!empty($inputs['dry_pantry']))? $inputs['dry_pantry'] : '';
            $facilities->maid_quarters= (!empty($inputs['maid_quarters']))? $inputs['maid_quarters'] : '';
            $facilities->maid_quarters_qty= (!empty($inputs['maid_quarters_qty']))? $inputs['maid_quarters_qty'] : '';
            $facilities->driver_quarters= (!empty($inputs['driver_quarters']))? $inputs['driver_quarters'] : '';
            $facilities->storage_room= (!empty($inputs['storage_room']))? $inputs['storage_room'] : '';
            $facilities->storage_room_qty= (!empty($inputs['storage_room_qty']))? $inputs['storage_room_qty'] : '';
            $facilities->laundry_room= (!empty($inputs['laundry_room']))? $inputs['laundry_room'] : '';
            $facilities->study_room= (!empty($inputs['study_room']))? $inputs['study_room'] : '';
            $facilities->study_room_qty= (!empty($inputs['study_room_qty']))? $inputs['study_room_qty'] : '';
            $facilities->games_room= (!empty($inputs['games_room']))? $inputs['games_room'] : '';
            $facilities->library= (!empty($inputs['library']))? $inputs['library'] : '';
            $facilities->cinema_room= (!empty($inputs['cinema_room']))? $inputs['cinema_room'] : '';
            $facilities->landing_area= (!empty($inputs['landing_area']))? $inputs['landing_area'] : '';
            $facilities->wine_cellar= (!empty($inputs['wine_cellar']))? $inputs['wine_cellar'] : '';
            $facilities->terraces= (!empty($inputs['terraces']))? $inputs['terraces'] : '';
            $facilities->balconies= (!empty($inputs['balconies']))? $inputs['balconies'] : '';
            $facilities->balconies_qty= (!empty($inputs['balconies_qty']))? $inputs['balconies_qty'] : '';
            $facilities->basement= (!empty($inputs['basement']))? $inputs['basement'] : '';
            $facilities->furnished = (!empty($inputs['furnished']))? implode(',', $inputs['furnished']) : '';
            if(!empty($request->input('furnish_type'))){
                $facilities->furnish_type = $request->input('furnish_type');
            }
            $facilities->built_in_wardrobes= (!empty($inputs['built_in_wardrobes']))? $inputs['built_in_wardrobes'] : '';
            $facilities->built_in_wardrobes_qty= (!empty($inputs['built_in_wardrobes_qty']))? $inputs['built_in_wardrobes_qty'] : '';
            $facilities->walk_in_closets= (!empty($inputs['walk_in_closets']))? $inputs['walk_in_closets']:'';
            $facilities->smart_home_technology= (!empty($inputs['smart_home_technology']))? $inputs['smart_home_technology'] : '';
            
            $facilities->equipped_kitchen = (!empty($inputs['equipped_kitchen']))? implode(',', $inputs['equipped_kitchen']) : '';
            $facilities->kitchen_Countertops_tile = (!empty($inputs['kitchen_Countertops_tile']))? implode(',', $inputs['kitchen_Countertops_tile']) : '';
            $facilities->flooring_tile = (!empty($inputs['flooring_tile']))? implode(',', $inputs['flooring_tile']) : '';
            
            $facilities->equipped_laundry= (!empty($inputs['equipped_laundry']))? $inputs['equipped_laundry'] : '';
            $facilities->reception_service= (!empty($inputs['reception_service']))? $inputs['reception_service'] : '';
            $facilities->concierge_service= (!empty($inputs['concierge_service']))? $inputs['concierge_service'] : '';
            $facilities->valet_parking= (!empty($inputs['valet_parking']))? $inputs['valet_parking'] : '';
            $facilities->swimming_pool= (!empty($inputs['swimming_pool']))? $inputs['swimming_pool'] : '';
            $facilities->swimming_pool_private= (!empty($inputs['swimming_pool_private']))? $inputs['swimming_pool_private'] : '';
            $facilities->swimming_pool_communal= (!empty($inputs['swimming_pool_communal']))? $inputs['swimming_pool_communal'] : '';
            $facilities->swimming_pool_overflow= (!empty($inputs['swimming_pool_overflow']))? $inputs['swimming_pool_overflow'] : '';
            $facilities->swimming_pool_heated= (!empty($inputs['swimming_pool_heated']))? $inputs['swimming_pool_heated'] : '';
            $facilities->swimming_pool_infinity= (!empty($inputs['swimming_pool_infinity']))? $inputs['swimming_pool_infinity'] : '';
            $facilities->swimming_pool_cooled= (!empty($inputs['swimming_pool_cooled']))? $inputs['swimming_pool_cooled'] : '';
            $facilities->swimming_pool_standard= (!empty($inputs['swimming_pool_standard']))? $inputs['swimming_pool_standard'] : '';
            $facilities->swimming_pool_both= (!empty($inputs['swimming_pool_both']))? $inputs['swimming_pool_both']: '';
            $facilities->Jacuzzi= (!empty($inputs['Jacuzzi']))? $inputs['Jacuzzi'] : '';
            $facilities->steam_room= (!empty($inputs['steam_room']))? $inputs['steam_room'] : '';
            $facilities->sauna= (!empty($inputs['sauna']))? $inputs['sauna'] : '';
            $facilities->gymnasium= (!empty($inputs['gymnasium']))? $inputs['gymnasium'] : '';
            $facilities->gymnasium_private= (!empty($inputs['gymnasium_private']))? $inputs['gymnasium_private'] : '';
            $facilities->gymnasium_communal= (!empty($inputs['gymnasium_communal']))? $inputs['gymnasium_communal'] : '';
            $facilities->gymnasium_both= (!empty($inputs['gymnasium_both']))?$inputs['gymnasium_both'] : '';
            $facilities->tennis_court= (!empty($inputs['tennis_court']))? $inputs['tennis_court'] : '';
            $facilities->squash_court= (!empty($inputs['squash_court']))? $inputs['squash_court'] : '';
            $facilities->basketball_court= (!empty($inputs['basketball_court']))? $inputs['basketball_court'] : '';
            $facilities->golf_course= (!empty($inputs['golf_course']))? $inputs['golf_course'] : '';
            $facilities->bbo= (!empty($inputs['bbo']))? $inputs['bbo'] : '';
            $facilities->private_elevator= (!empty($inputs['private_elevator']))? $inputs['private_elevator'] : '';
            $facilities->child_play_area= (!empty($inputs['child_play_area']))? $inputs['child_play_area'] : '';
            $facilities->allocated_parking= (!empty($inputs['allocated_parking']))? $inputs['allocated_parking'] : '';
            $facilities->allocated_parking_qty= (!empty($inputs['allocated_parking_qty']))? $inputs['allocated_parking_qty'] : '';
            
            if(!empty($inputs['add_any_additional_amenties'])){
                $facilities->add_any_additional_amenties= $inputs['add_any_additional_amenties'];
            }else{
                $facilities->add_any_additional_amenties= '';
            }
            $facilities->create_date= Carbon::now();
            $facilities->update_date= Carbon::now();
            
            if($facilities->save()){
                \Session::flash('flash_message', 'Changes Saved');
                return \Redirect::back()->with('tab', 'facilities');
            }
        }
    }
    public function pricing_save(Request $request){
        $data =  \Input::except(array('_token'));
	    $inputs = $request->all();
        $product_id = Crypt::decryptString($inputs['id']);
		if(!empty($inputs['status'])){
			$item_type = (!empty($inputs['type']))? $inputs['type'] : 'property';
			if($item_type == 'Project' || $item_type == 'project'){
				Projects::where('id', $product_id)->update(['status' =>$inputs['status']]);
			}
			if($item_type == 'property' || $item_type == 'property'){
				Properties::where('id', $product_id)->update(['status' =>$inputs['status']]);
			}
		}
        $pricing = Propertiesprices::where('property_id', $product_id)->first();
        if(empty($pricing)){
            $pricing = new Propertiesprices;    
        }
        if($_POST){
            $pricing->property_id = $product_id;
            $pricing->type = (!empty($inputs['type']))? $inputs['type'] : 'property';
            
            if(!empty($inputs['rental_price'])){
                $pricing->rental_price = $inputs['rental_price'];
            }
            if(!empty($inputs['sale_price'])){
                $pricing->sale_price = $inputs['sale_price'];
            }
            if(!empty($inputs['currency_id'])){
                $pricing->currency_id = $inputs['currency_id'];
            }
            if(!empty($inputs['rental_period'])){
                $pricing->rental_period = $inputs['rental_period'];
            }
            if(!empty($inputs['price_on_application'])){
                $pricing->price_on_application = $inputs['price_on_application'];
            }
            if(!empty($inputs['commision_from_landlord'])){
                $pricing->commision_from_landlord= $inputs['commision_from_landlord'];
            }
            if(!empty($inputs['number_of_cheques'])){
                $pricing->number_of_cheques= $inputs['number_of_cheques'];
            }
            if(!empty($inputs['diposit_amount'])){
                $pricing->diposit_amount= $inputs['diposit_amount'];
            }
            if(!empty($inputs['agency_fee'])){
                $pricing->agency_fee= $inputs['agency_fee'];
            }
            if(!empty($inputs['rental_per_year'])){
                $pricing->rental_per_year= $inputs['rental_per_year'];
            }
            if(!empty($inputs['viewing_time'])){
                $pricing->viewing_time= $inputs['viewing_time'];
            }
            if(!empty($inputs['viewing_possible_rental'])){
                $pricing->viewing_possible_rental  =$inputs['viewing_possible_rental'];    
            }
            if(!empty($inputs['viewing_possible_sale'])){
                $pricing->viewing_possible_sale  =$inputs['viewing_possible_sale'];    
            }  
            
            if(!empty($inputs['payment_plan_ids'])){
                $pricing->payment_plan_ids= implode(",",$inputs['payment_plan_ids']);
            }
            
            if($pricing->save()){
                \Session::flash('flash_message', 'Changes Saved');
                return \Redirect::back()->with('tab', 'pricing');
            }
        }
    }
    public function location_save(Request $request){
        $data =  \Input::except(array('_token'));
	    $inputs = $request->all();
        $product_id = Crypt::decryptString($inputs['id']);
        $pricing = Property_locations::where('property_id', $product_id)->first();
        if(!empty($inputs['status'])){
			$item_type = (!empty($inputs['type']))? $inputs['type'] : 'property';
			if($item_type == 'Project' || $item_type == 'project'){
				Projects::where('id', $product_id)->update(['status' =>$inputs['status']]);
			}
			if($item_type == 'Property' || $item_type == 'property'){
				Properties::where('id', $product_id)->update(['status' =>$inputs['status']]);
			}
		}
        if(empty($pricing)){
            $pricing = new Property_locations;    
        }
        
        if($_POST){
            $pricing->property_id = $product_id;
            $pricing->type = (!empty($inputs['type']))? $inputs['type'] : 'property';
            $pricing->construction = (!empty($inputs['construction']))? $inputs['construction'] : '';
            $pricing->country_id = (!empty($inputs['country_id']))? $inputs['country_id'] : 0;
            $pricing->state_id = (!empty($inputs['state_id']))? $inputs['state_id'] : 0;
            $pricing->city_id = (!empty($inputs['city_id']))? $inputs['city_id'] : 0;
            $pricing->community_id = (!empty($inputs['community_id']))? $inputs['community_id'] : 0;
            $pricing->sub_community_id = (!empty($inputs['sub_community_id']))? $inputs['sub_community_id'] : 0;
            
            $pricing->available_from = (!empty($inputs['available_from']))? $inputs['available_from'] : 0;
            if(!empty($inputs['available_apartment'])){
                $pricing->available_apartment = $inputs['available_apartment'];
            } 

            $pricing->address = (!empty($inputs['address']))? $inputs['address'] : 0;
            $pricing->unit_number = (!empty($inputs['unit_number']))? $inputs['unit_number'] : 0;
            $pricing->floor_number = (!empty($inputs['floor_number']))? $inputs['floor_number'] : 0;
            
            if(!empty($request->input('lifestyle_id'))){
                $pricing->lifestyle_id = implode(",",$request->input('lifestyle_id'));
            }
            //////////////////
            if(!empty($inputs['ownPlaces'])){
                $pricing->ownPlaces = convert_uuencode($inputs['ownPlaces']);
            }
            if(!empty($inputs['latitude'])){
                $pricing->latitude = $inputs['latitude'];
            }
            if(!empty($inputs['longitude'])){
                $pricing->longitude = $inputs['longitude'];
            }
            //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
            if($inputs['type'] == 'property'){
                $pricing->apartment = (!empty($inputs['apartment']))? $inputs['apartment'] : 0;
                $pricing->villa = (!empty($inputs['villa']))? $inputs['villa'] : 0;
                $pricing->user_commercial = (!empty($inputs['user_commercial']))? $inputs['user_commercial'] : 0;
                $pricing->land = (!empty($inputs['land']))? $inputs['land'] : 0;
                $pricing->residential = (!empty($inputs['residential']))? $inputs['residential'] : 0;
                $pricing->commercial = (!empty($inputs['commercial']))? $inputs['commercial'] : 0;
                $pricing->healthcare = (!empty($inputs['healthcare']))? $inputs['healthcare'] : 0;
                $pricing->educational = (!empty($inputs['educational']))? $inputs['educational'] : 0;
                $pricing->hotel_leisure = (!empty($inputs['hotel_leisure']))? $inputs['hotel_leisure'] : 0;
                $pricing->industrial = (!empty($inputs['industrial']))? $inputs['industrial'] : 0;
                $pricing->alternative_investment = (!empty($inputs['alternative_investment']))? $inputs['alternative_investment'] : 0;
            }else{
                $pricing->apartment = (!empty($inputs['apartment']))? implode(',', $inputs['apartment']) : 0;
                $pricing->villa = (!empty($inputs['villa']))? implode(',', $inputs['villa']) : 0;
                $pricing->user_commercial = (!empty($inputs['user_commercial']))? implode(',', $inputs['user_commercial']) : 0;
                $pricing->land = (!empty($inputs['land']))? implode(',', $inputs['land']) : 0;
                $pricing->residential = (!empty($inputs['residential']))? implode(',', $inputs['residential']) : 0;
                $pricing->commercial = (!empty($inputs['commercial']))? implode(',', $inputs['commercial']) : 0;
                $pricing->healthcare = (!empty($inputs['healthcare']))? implode(',', $inputs['healthcare']) : 0;
                $pricing->educational = (!empty($inputs['educational']))? implode(',', $inputs['educational']) : 0;
                $pricing->hotel_leisure = (!empty($inputs['hotel_leisure']))? implode(',', $inputs['hotel_leisure']) : 0;
                $pricing->industrial = (!empty($inputs['industrial']))? implode(',', $inputs['industrial']) : 0;
                $pricing->alternative_investment = (!empty($inputs['alternative_investment']))? implode(',', $inputs['alternative_investment']) : 0;
            }
            ////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
            $pricing->status = 1;
            
            if($pricing->save()){
                \Session::flash('flash_message', 'Changes Saved');
                return \Redirect::back()->with('tab', 'locations');
            }
        }
    }
    public function contact_us_list(){  
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

                \Session::flash('flash_message', 'Access denied!');

                return redirect('dashboard');
                
            }
    	
        $contactuslist = ContactUs::orderBy('id','desc')->paginate(10);
    	
        return view('admin.pages.contact_us_list',compact('contactuslist'));
    }
	public function delete($id){
    	 
    		
        $u_type = Auth::User()->usertype;
        if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

       \Session::flash('flash_message', 'Access denied!');

       return redirect('admin/dashboard');
       
   }

        $decrypted_id = Crypt::decryptString($id);  
            
        $property = Properties::findOrFail($decrypted_id);
        
        \File::delete(public_path() .'/upload/properties/'.$property->featured_image.'-b.jpg');
        \File::delete(public_path() .'/upload/properties/'.$property->featured_image.'-s.jpg');

        \File::delete(public_path() .'/upload/floorplan/'.$property->floor_plan.'-b.jpg');
        \File::delete(public_path() .'/upload/floorplan/'.$property->floor_plan.'-s.jpg');
         
        $property->delete();

      
        
        \Session::flash('flash_message', 'Property Deleted');

        return redirect()->back();

    }
    public function delete_contact_us($id){
       if(!Auth::user())
         {
            \Session::flash('flash_message', 'Login required');

            return redirect('login');
         }

        $decrypted_id = Crypt::decryptString($id);  
            
        $contact_us = ContactUs::findOrFail($decrypted_id);
        
        $contact_us->delete();

        \Session::flash('flash_message', 'Property Deleted');

        return redirect()->back();

    }
	public function status($id){ 	
    	$decrypted_id = Crypt::decryptString($id);

        $property = Properties::findOrFail($decrypted_id);
       
       	if(Auth::User()->id!=$property->user_id and Auth::User()->usertype!="Admin")
       	{

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
       
		if($property->status==1)
		{
			$property->status='0';		 
	   		$property->save();
	   		
	   		\Session::flash('flash_message', 'Unpublished');
		}
		else
		{
			$property->status='1';		 
	   		$property->save();
	   		
	   		\Session::flash('flash_message', 'Published');
		}
		 
        return redirect()->back();

    }
	public function featuredproperty($id){
    	$u_type = Auth::User()->usertype;
    	 	if($u_type !="Admin" && $u_type !="admin_user" && $u_type !="admin_seo" && $u_type !="agents" && $u_type !="developer"){

            \Session::flash('flash_message', 'Access denied!');

            return redirect('admin/dashboard');
            
        }
        
        $decrypted_id = Crypt::decryptString($id);

        $property = Properties::findOrFail($decrypted_id);
       
		if($property->featured_property==1)
		{
			$property->featured_property='0';		 
	   		$property->save();
	   		
	   		\Session::flash('flash_message', 'Property unset from featured');
		}
		else
		{
			$property->featured_property='1';		 
	   		$property->save();
	   		
	   		\Session::flash('flash_message', 'Property set as featured');
		}
		 
        return redirect()->back();

    }
    public function unit_save(Request $request){
        $data =  \Input::except(array('_token'));
	    $inputs = $request->all();
	    $module_id = Crypt::decryptString($inputs['id']);
	    $module_type = $inputs['type'];
	    $unit_status = $inputs['unit_status'];
	    if($_POST){
    	    if(!empty($inputs['listing_ids'])){
    	        $get_listing = Units::where(['module_id'=>$module_id, 'module_type'=>$module_type])->whereNotNull('listing_ids')->first();
    	        $listing_ids = implode(',',$inputs['listing_ids']);
    	        if(!empty($get_listing->listing_ids)){
    	            $datas =array('listing_ids'=>$listing_ids);
    	            Units::where('id', $get_listing->id)->update($datas);
    	        }else{
    	            $datas =array('module_id'=>$module_id,'module_type'=>$module_type, 'listing_ids'=>$listing_ids);
    	            Units::insert($datas);
    	        }
    	    }
    	    if(!empty($inputs['unit'])){
    	          $datas=array();
    	          $units = $inputs['unit'];
    	          foreach($units as $unit){
    	              $datas[] = array('module_id'=>$module_id,'module_type'=>$module_type,'title'=>$unit['title'], 'price'=>$unit['price'], 'bedroom'=>$unit['bedrooms'], 'size'=>$unit['size'], 'type'=>$unit['type'], 'status'=>$unit_status);
    	          }
    	          Units::insert($datas);
    	      }
    	      
    	      if(!empty($inputs['update_unit'])){
    	          $updt_unit=array();
    	          $units = $inputs['update_unit'];
    	          foreach($units as $unit){
    	              $updt_unit = ['module_id'=>$module_id,'module_type'=>$module_type,'title'=>$unit['title'], 'price'=>$unit['price'], 'bedroom'=>$unit['bedrooms'], 'size'=>$unit['size'], 'type'=>$unit['type'], 'status'=>$unit_status];
    	               Units::where('id', $unit['unit_id'])->update($updt_unit);
    	          }
    	          
    	      }
    	    
	    }
	    return redirect()->back()->with('tab', 'facilities');
    }
    public function delete_unit_item(Request $request){
	    $res = array();
	    $html = '';
	    $data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		if(!empty($inputs['pid'])){
            $media = Units::findOrFail($inputs['pid']);
        }
        if($media->delete()){
            $res['item_status'] = 1;
            $res['msg'] = 'Deleted Successfully.';
        }else{
            $res['item_status'] = 0;
            $res['msg'] = 'Something went wrong.';
        }
		echo json_encode($res);
	}
	public function payment_plan_add(Request $request){
	    $res = array();
	    $html = '';
	    $data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
        $media = new Payment_plan;
        if(!empty($inputs['id'])){
            $media->item_id = Crypt::decryptString($inputs['id']);
        }
		if(!empty($inputs['item_type'])){
            $media->item_type = $inputs['item_type'];
        }
        if(!empty($inputs['name'])){
            $media->name = $inputs['name'];
        }
        if(!empty($inputs['percent'])){
            $media->percentage = $inputs['percent'];
        }
        $media->status = 1;
        if($media->save()){
            $res['item_status'] = 1;
            $res['msg'] = 'added Successfully.';
        }else{
            $res['item_status'] = 0;
            $res['msg'] = 'Something went wrong.';
        }
		echo json_encode($res);
	}
	public function payment_plan_edit(Request $request){
	    $res = array();
	    $html = '';
	    $data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		if(!empty($inputs['pid'])){
            $media = Payment_plan::findOrFail($inputs['pid']);
            if(!empty($inputs['pid'])){
                
            }
            if(!empty($inputs['name'])){
                $media->name = $inputs['name'];
            }
            if(!empty($inputs['percent'])){
                $media->percentage = $inputs['percent'];
            }
            if($media->save()){
                $res['item_status'] = 1;
                $res['msg'] = 'Deleted Successfully.';
            }else{
                $res['item_status'] = 0;
                $res['msg'] = 'Something went wrong.';
            }
		}else{
            $res['item_status'] = 0;
            $res['msg'] = 'Something went wrong.';
        }
		echo json_encode($res);
	}
	public function payment_plan_delete(Request $request){
	    $res = array();
	    $html = '';
	    $data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		if(!empty($inputs['pid'])){
            $media = Payment_plan::findOrFail($inputs['pid']);
        }
        if($media->delete()){
            $res['item_status'] = 1;
            $res['msg'] = 'Deleted Successfully.';
        }else{
            $res['item_status'] = 0;
            $res['msg'] = 'Something went wrong.';
        }
		echo json_encode($res);
	}
	public function properties_cloning(Request $request){
	    $inputs = $request->all();
	    $ids = (!empty($inputs['pids']))? $inputs['pids'] : '';
	    $clone_number = (!empty($inputs['clone_number']))? $inputs['clone_number'] : '';
	    if($ids !='' && $clone_number !=''){
    	    for($i=1; $i<=$clone_number; $i++){
    	        $uniqe_number = substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, 9);
    	        foreach($ids as $p_id){
        	    // Detail Tab copy
        	    $prf = Properties::find($p_id);
        	    $pr = $prf->replicate();
        	    $pr->property_slug = $pr->property_slug.'_'.$uniqe_number;
                $pr->created_at = Carbon::now();
                $pr->status = 0;
                if(!empty($prf->featured_image)){
                    $path = public_path() .'/upload/properties';
                    $newimg_name = $uniqe_number.'-'.$prf->featured_image;
                    $new_img = $path.'/'.$newimg_name;
                    $file = copy($path.'/'.$prf->featured_image,$new_img);
                    $pr->featured_image = $newimg_name;
                }
                if($pr->save()){
                    $property_id = $pr->id;
                    
                    //Pricing Tab copy
            	    $pri = Propertiesprices::where('property_id', $p_id)->first();
            	    $pricing = $pri->replicate();
                    $pricing->created_at = Carbon::now();
                    $pricing->property_id = $property_id;
                    $pricing->save();
                    
                    //Location Tab copy
            	    $loca = Property_locations::where('property_id', $p_id)->first();
            	    $location = $loca->replicate();
            	    $location->property_id = $property_id;
                    $location->save();
                    
                    //Facilities Tab Copy
                    $faci = Facilities::where('property_id', $p_id)->first();
                    $facilities = $faci->replicate();
                    $facilities->property_id = $property_id;
                    $facilities->save();
                    
                    // Media Copy all types
                    $medias = Media::where('module_id', $p_id)->get();
                    $med = '';$medi='';$uniqe_number='';$newimg_name='';$path='';$new_img='';
                    
                    foreach($medias as $media){
                        $uniqe_number = substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, 9);
                        
                        $med = Media::find($media->id);
                        $medi = $med->replicate();
                        
                        if($med->module_type == 'document'){
                            $path = public_path().'/upload';
                            $mpath = str_replace('documents/', '', $med->path);
                            $newimg_name = 'documents/'.$uniqe_number.'-'.$mpath;
                        }else{
                            $path = public_path() .'/upload/media';
                            $newimg_name = $uniqe_number.'-'.$med->path;
                        }
                        
                        
                        $new_img = $path.'/'.$newimg_name;
                        copy($path.'/'.$med->path,$new_img);
                        $medi->path = $newimg_name;
                        $medi->module_id = $property_id;
                        $medi->save();
                    }
                    $u_medias = Media::where('module_id', $property_id)->get();
                    $m_c = array();
                    $f_c = array();
                    $mids = '';
                    $fids = '';
                    if(!empty($u_medias)){
                        foreach($u_medias as $um){
                            if($um->module_type == 'property'){
                                $m_c[] = $um->id;
                            }
                            if($um->module_type == 'floor_plan'){
                                $f_c[] = $um->id;
                            }
                        }
                        $mids = implode(",",$m_c);
                        $fids = implode(",",$f_c);
                        Properties::where('id', $property_id)->update(['gallery_media_ids' => $mids, 'floor_media_ids' => $fids]);
                    }
                    echo '1';
                }else{
                    echo '0';
                }
    	    }
    	    }
	    }
	}
}