<?php

namespace App\Http\Controllers;

use Auth;
use App\Models\User;
use App\Models\PropertiesInternational;
use App\Models\PropertyGallery;
use App\Models\Enquire;
use App\Models\Types;
use App\Models\Location;
use App\Models\Leads;
use App\Models\Properties_floor;
use App\Privateamenities;
use App\Models\Commercialamenities;
use App\Models\Floortype;
use App\Models\Property_sub_type;
use App\Models\PropertieTypelist;
use App\Models\Cities;
use App\Models\Buildingstyle;
use App\Models\Constructiontype;
use App\Models\HeatingType;
use App\Models\Propertiesfee;
use App\Models\Propertiesmetadata;
use App\Models\Propertiesaddress;
use App\Models\Propertiesspec;
use App\Models\Propertiesprices;
use App\Models\Country;



use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Session;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Crypt; 

class InternationlProperties extends Controller
{
    public function index()
    {

    	$properties = PropertiesInternational::where('status','1')->orderBy('id', 'desc')->paginate(getcong('pagination_limit')); 
    	
        if(getcong('all_properties_layout')=='rows')
        {
            return view('pages.properties_rows',compact('properties'));
        }
        else if(getcong('all_properties_layout')=='grid_side')
        {
            return view('pages.properties_grid_sidebar',compact('properties'));
        } 	
        else
        {
            return view('pages.properties_grid',compact('properties'));
        }

    }


public function add_property_form()
    { 
    //dd('sadasdasd'); 
        if(!Auth::user())
         {
            \Session::flash('flash_message', 'Login required');

            return redirect('login');
         }   
            
	$types = Types::orderBy('types')->where('property_for' ,'=', 'International')->get();
	$locations = Location::orderBy('location')->get();
	$privateamentities = Privateamenities::orderBy('name')->get();
	$commercialamenities = Commercialamenities::orderBy('name')->get();
	$floortype = Floortype::orderBy('name')->get();
	$propertysubtype = Property_sub_type::orderBy('name')->get();
	$propertietypelist = PropertieTypelist::orderBy('name')->get();
	$city = Cities::orderBy('name')->get();
	$buildingstyles = Buildingstyle::orderBy('name')->get();
	$constructiontypes = Constructiontype::orderBy('name')->get();
	$heatingtypes = HeatingType::orderBy('name')->get();
    $country = Country::orderBy('name')->get();

        return view('pages.add_international_property',compact('types','locations', 'privateamentities','commercialamenities','floortype','propertysubtype' ,'propertietypelist', 'city','buildingstyles','constructiontypes','heatingtypes','country'));
    }




public function addnew(Request $request)
    {  
        $data =  \Input::except(array('_token')) ;        
        $inputs = $request->all();        
        if(!empty($inputs['id'])){
            $rule=array(
                'property_name' => 'required',
                'property_purpose' => 'required',
                'property_type' => 'required', 
                //'location' => 'required', 
                //'price' => 'required',
                //'address' => 'required',                       
                'description' => 'required',
                'featured_image' => 'mimes:jpg,jpeg,gif,png'
                 );
        }
        else
        {
            $rule=array(
                'property_name' => 'required',
                'property_purpose' => 'required',
                'property_type' => 'required', 
                //'location' => 'required', 
                //'price' => 'required',
                //'address' => 'required',                       
                'description' => 'required',
                'featured_image' => 'required|mimes:jpg,jpeg,gif,png' 
                 );
        }
        
        
         $validator = \Validator::make($data,$rule); 
        if ($validator->fails())
        {
          return redirect()->back()->withErrors($validator->messages())->withInput();
        } 
          
        if(!empty($inputs['id'])){           
            $decrypted_id = Crypt::decryptString($inputs['id']); 
            $property = PropertiesInternational::findOrFail($decrypted_id);

        }else{

         $property = new PropertiesInternational;

        }        
         
        //property featured image
        $featured_image = $request->file('featured_image');         
        if($featured_image){
            
            \File::delete(public_path() .'/upload/properties/'.$property->featured_image.'-b.jpg');
            \File::delete(public_path() .'/upload/properties/'.$property->featured_image.'-s.jpg');
           
            
            $tmpFilePath = 'upload/properties/';

            $hardPath =  str_slug($inputs['property_name'], '-').'-'.md5(rand(0,99999));
            
            $img = Image::make($featured_image);

            $img->fit(640, 425)->save($tmpFilePath.$hardPath.'-b.jpg');
            $img->fit(358, 238)->save($tmpFilePath.$hardPath.'-s.jpg');
             
            $property->featured_image = $hardPath;
             
        }

        $floor_plan = $request->file('floor_plan');

        if($floor_plan){            
            \File::delete(public_path() .'/upload/floorplan/'.$property->floor_plan.'-b.jpg');
            \File::delete(public_path() .'/upload/floorplan/'.$property->floor_plan.'-s.jpg');
            $tmpFilePath = 'upload/floorplan/';
            $hardPath =  str_slug($inputs['property_name'], '-').'-'.md5(rand(0,99999));            
            $img = Image::make($floor_plan);
            $img->save($tmpFilePath.$hardPath.'-b.jpg');
            $img->fit(358, 238)->save($tmpFilePath.$hardPath.'-s.jpg');             
            $property->floor_plan = $hardPath;             
        } 
         
         
        $property_slug =str_slug($inputs['property_name'], "-");        
        $user_id=Auth::user()->id;        
        if(empty($inputs['id']))
        { 
          $property->user_id = $user_id;
        }

		$property->property_name = addslashes($inputs['property_name']);
		$property->property_slug = $property_slug;
		$property->property_purpose = $inputs['property_purpose'];
		$property->property_type = $inputs['property_type'];
		$property->description = addslashes($inputs['description']);        
		$property->bathrooms = $inputs['bathrooms'];
		$property->bedrooms = $inputs['bedrooms'];
		$com = $inputs['commercial_amenities'];
		$com_ame = implode(",",$com);
		$priv = $inputs['private_amenities'];
		$priv_ame = implode(",",$priv);
		$pets = $inputs['pets_allowed'];
		$pets_ame = implode(",",$pets);
		$property->commercial_amenities = $com_ame;
		$property->private_amenities = $priv_ame;
		$property->pets_allowed = $pets_ame;
		$property->area = $inputs['land_area'];
		$property->pool = $inputs['pool'];
        


        if(Auth::User()->usertype=="Admin" or Auth::User()->usertype=="Agents"){

         $property->status =1;   
            
        }            
        $property->save();
		$last_id =  $property->id;
		$propertiesfee = new Propertiesfee;
		$propertiesfee->property_id = $last_id;
		$propertiesfee->completion_date = $inputs['completion_date'];
		$propertiesfee->payment_plan = $inputs['payment_plan'];
		$propertiesfee->annual_community_fee = $inputs['annual_community_fee'];
		$propertiesfee->commission = $inputs['commission'];
		$propertiesfee->deposit = $inputs['deposit'];
		$propertiesfee->maintenance_fee = $inputs['maintenance_fee'];
		$propertiesfee->total_closing_fee = $inputs['total_closing_fee'];
		$propertiesfee->save(); 
		
		$propertiesmetadata = new Propertiesmetadata;
		$propertiesmetadata->property_id = $last_id;
		$propertiesmetadata->completion_date = $inputs['completion_date'];
		$propertiesmetadata->completion_status = $inputs['compeltion_status'];
		$propertiesmetadata->construction_completion_date = $inputs['cons_completion_date'];
		$propertiesmetadata->devloper_description = $inputs['devloper_description'];
		$propertiesmetadata->meta_developer = $inputs['meta_developer'];
		$propertiesmetadata->developer_name = $inputs['developer_name'];
		$propertiesmetadata->developers_details = $inputs['developers_details'];
		$propertiesmetadata->display_address = $inputs['display_address'];
		$propertiesmetadata->exclusive = $inputs['exclusive'];
		$propertiesmetadata->floor_type = $inputs['floor_type'];
		$propertiesmetadata->furnished = $inputs['furnished'];
		$propertiesmetadata->mandate = $inputs['mandate'];
		$propertiesmetadata->construction_type = $inputs['construction_type'];
		$propertiesmetadata->ownership_type = $inputs['ownership_type'];
		$propertiesmetadata->owner_type = $inputs['owner_type'];
		$propertiesmetadata->property_sub_type = $inputs['property_sub_type'];
		$propertiesmetadata->property_type = $inputs['property_type'];
		$propertiesmetadata->rera_permit_number = $inputs['rera_permit_number'];
		$propertiesmetadata->unit_level = $inputs['unit_level'];
		$propertiesmetadata->unit_no = $inputs['unit_no'];
		$propertiesmetadata->video_link = $inputs['video_link'];
		$propertiesmetadata->year_built = $inputs['year_built'];
		$propertiesmetadata->zipcode = $inputs['zipcode'];
		$propertiesmetadata->avalabilty_status = $inputs['avalability_status'];
		$propertiesmetadata->measurment = $inputs['measurment'];
		$propertiesmetadata->size = $inputs['size'];
		$propertiesmetadata->internal_notes = $inputs['internal_notes'];
		$propertiesmetadata->starting_price = $inputs['starting_price'];
		$propertiesmetadata->no_of_bhk = $inputs['no_of_bhk'];
		$propertiesmetadata->meta_title = $inputs['meta_title'];
		$propertiesmetadata->meta_keywords = $inputs['meta_keyword'];
		$propertiesmetadata->meta_description = $inputs['meta_description'];
		$propertiesmetadata->save();
	
	    $propertiesloc = new Propertiesaddress;		
		$propertiesloc->property_id = $last_id;
		$propertiesloc->address = $inputs['address'];
		$propertiesloc->country = $inputs['country'];
		$propertiesloc->state = $inputs['state'];
		$propertiesloc->city = $inputs['city'];
		$propertiesloc->latitude = $inputs['latitude'];
		$propertiesloc->longitude = $inputs['longitude'];
		$propertiesloc->building = $inputs['building'];
		$propertiesloc->sub_community = $inputs['sub_community'];
		$propertiesloc->geocode_accuracy = $inputs['geocode_accuracy'];
		$propertiesloc->neighborhood = $inputs['neighborhood'];
		$propertiesloc->save();

		//dd('tees');
		
			$propertiesprice = new Propertiesprices;
			$propertiesprice->property_id = $last_id;
			$propertiesprice->listing_price = $inputs['listing_price'];
			$propertiesprice->price_changed_at = $inputs['price_changed_at'];
			$propertiesprice->price_on_request = $inputs['price_on_request'];
			$propertiesprice->service_charge = $inputs['service_charge'];
			$propertiesprice->taxes = $inputs['taxes'];
			$propertiesprice->save();

			

			$Propertiesspe = new Propertiesspec;
			$Propertiesspe->property_id = $last_id;
			$Propertiesspe->building_style = $inputs['building_style'];
			$Propertiesspe->build_year = $inputs['build_year'];
			$Propertiesspe->construction_type = $inputs['construction_type'];
			$Propertiesspe->floor = $inputs['floor'];
			$Propertiesspe->heating_type = $inputs['heating_type'];
			$Propertiesspe->listing_sub_type = $inputs['listing_sub_type'];
			$Propertiesspe->number_of_floors = $inputs['number_of_floors'];
			$Propertiesspe->number_of_garage_spaces = $inputs['number_of_garage_spaces'];
			$Propertiesspe->number_of_parking_spaces = $inputs['number_of_parking_spaces'];
			$Propertiesspe->other_rooms = $inputs['other_rooms'];
			$Propertiesspe->parking_spaces = $inputs['parking_spaces'];

			$Propertiesspe->save();
		
        //dd('sdsdsa');
        //News Gallery image
    //     $property_gallery_files = $request->file('gallery_file');        
    //     $file_count = count($property_gallery_files);
         
    //     if($request->hasFile('gallery_file'))
    //     {

    //     if(!empty($inputs['id']))
				// {
				// 	foreach($property_gallery_files as $file) {                
				// 		$property_gallery_obj = new PropertyGallery;
				// 		$tmpFilePath = 'upload/gallery/';
				// 		$hardPath = substr($property_slug,0,100).'_'.rand(0,9999).'-b.jpg';                
				// 		$g_img = Image::make($file);                
				// 		$g_img->save($tmpFilePath.$hardPath);
				// 		$property_gallery_obj->property_id = $decrypted_id;
				// 		$property_gallery_obj->image_name = $hardPath;
				// 		$property_gallery_obj->save();
						 
				// 	}

				// }
    //     else
				// {   
				// 	foreach($property_gallery_files as $file) {                
				// 		$property_gallery_obj = new PropertyGallery;
				// 		$tmpFilePath = 'upload/gallery/';
				// 		$hardPath = substr($property_slug,0,100).'_'.rand(0,9999).'-b.jpg';                
				// 		$g_img = Image::make($file);
				// 		$g_img->save($tmpFilePath.$hardPath);               
				// 		$property_gallery_obj->property_id = $property->id;
				// 		$property_gallery_obj->image_name = $hardPath;
				// 		$property_gallery_obj->save();
						 
				// 	}
				// }
    //     } 
        
        
        if(!empty($inputs['id'])){

            \Session::flash('flash_message', 'Changes Saved');

            return \Redirect::back();
        }else{

            //Email Notification

            $user = User::findOrFail($user_id);
            $user_full_name=$user->first_name.' '.$user->last_name;
            $data_email = array(
                'name' => $user_full_name
                 ); 
             
           /* \Mail::send('emails.property_add', $data_email, function($message) use ($inputs){
                $message->to(getcong('site_email'), getcong('site_name'))
                ->from(getcong('site_email'), getcong('site_name'))
                ->subject(getcong('site_name').' Property Added');
            });*/
            
            \Session::flash('flash_message', 'Property Added');
             
             return redirect('my_properties');
 
        }
    }







   public function editproperty($id)    
    {     

          if(!Auth::user())
         {
            \Session::flash('flash_message', 'Login required');

            return redirect('login');
         }

          $user_id=Auth::user()->id;   

          $decrypted_id = Crypt::decryptString($id);   

          if(Auth::user()->usertype=='Admin')
          {
            $property = PropertiesInternational::where('id',$decrypted_id)->first();
            $propertyfee = Propertiesfee::where('property_id',$decrypted_id)->first();
            $propertymeta = Propertiesmetadata::where('property_id',$decrypted_id)->first();
            $propertylocation = Propertiesaddress::where('property_id',$decrypted_id)->first();

            $propertyprice = Propertiesprices::where('property_id',$decrypted_id)->first();
            $propertyspec = Propertiesspec::where('property_id',$decrypted_id)->first();
          }  

          else
          {
            $property = PropertiesInternational::where('id',$decrypted_id)->where('user_id',$user_id)->first();
          }
        

          if(!$property){
            abort('404');
         }

          $locations = Location::orderBy('location')->get();
          $types = Types::orderBy('types')->get(); 

          //$property_gallery_images = PropertyGallery::where('property_id',$property->id)->orderBy('image_name')->get();
//print_r($propertyfee);

	$privateamentities = Privateamenities::orderBy('name')->get();
	$commercialamenities = Commercialamenities::orderBy('name')->get();
	$floortype = Floortype::orderBy('name')->get();
	$propertysubtype = Property_sub_type::orderBy('name')->get();
	$propertietypelist = PropertieTypelist::orderBy('name')->get();
	$city = Cities::orderBy('name')->get();
	$buildingstyles = Buildingstyle::orderBy('name')->get();
	$constructiontypes = Constructiontype::orderBy('name')->get();
	$heatingtypes = HeatingType::orderBy('name')->get();
    $country = Country::orderBy('name')->get();
           
          return view('pages.edit_internationalproperty',compact('property','locations','types', 'privateamentities','commercialamenities','floortype','propertysubtype' ,'propertietypelist', 'city','buildingstyles','constructiontypes','heatingtypes','propertyfee','propertymeta','propertylocation','propertyprice','propertyspec', 'country'));
        
    }





 public function featuredproperties()
    {  
    	$properties = PropertiesInternational::where(['status'=>'1','featured_property'=>'1'])->orderBy('id', 'desc')->paginate(getcong('pagination_limit'));
    	
        if(getcong('featured_properties_layout')=='rows')
        {
            return view('pages.featured_properties_rows_sidebar',compact('properties'));
        }
        else if(getcong('featured_properties_layout')=='grid_side')
        {
            return view('pages.featured_properties_grid_sidebar',compact('properties'));
        }   
        else
        {
           return view('pages.featured_properties_grid',compact('properties'));
        }

        
    }



    public function delete($id)
    {   
        if(!Auth::user())
         {
            \Session::flash('flash_message', 'Login required');

            return redirect('login');
         }

        $user_id=Auth::user()->id;   

        $decrypted_id = Crypt::decryptString($id);   

        $property = PropertiesInternational::where('id',$decrypted_id)->where('user_id',$user_id)->first(); 


$propertyfee = Propertiesfee::where('property_id',$decrypted_id)->first();
$propertymeta = Propertiesmetadata::where('property_id',$decrypted_id)->first();
$propertylocation = Propertiesaddress::where('property_id',$decrypted_id)->first();
$propertyprice = Propertiesprices::where('property_id',$decrypted_id)->first();
$propertyspec = Propertiesspec::where('property_id',$decrypted_id)->first();        

          if(!$property){
            abort('404');
         }
        
        \File::delete(public_path() .'/upload/properties/'.$property->featured_image.'-b.jpg');
        \File::delete(public_path() .'/upload/properties/'.$property->featured_image.'-s.jpg');

        \File::delete(public_path() .'/upload/floorplan/'.$property->floor_plan.'-b.jpg');
        \File::delete(public_path() .'/upload/floorplan/'.$property->floor_plan.'-s.jpg');
         
        $property->delete();
$propertyfee->delete();
$propertymeta->delete();
$propertylocation->delete();
$propertyprice->delete();
$propertyspec->delete();


        // $property_gallery_images = PropertyGallery::where('property_id',$decrypted_id)->get();

        // foreach ($property_gallery_images as $gallery_images) {

        //     \File::delete(public_path() .'/upload/gallery/'.$gallery_images->image_name);

        //     $property_gallery_obj = PropertyGallery::findOrFail($gallery_images->id);
        //     $property_gallery_obj->delete();
        // }
        
        \Session::flash('flash_message', 'Property Deleted');

        return redirect()->back();

    }



}
