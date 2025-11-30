<?php
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/compare', [CompareController::class, 'index'])->middleware('nocache');
Route::get('/compare-projects', [CompareController::class, 'compareProjects'])->middleware('nocache');
/*Route::get('/customer/print-pdf', [ 'as' => 'customer.printpdf', 'uses' => 'CustomerController@printPDF']);*/
Route::get('/test-pdf', function () {
    ini_set('max_execution_time', 300);
    set_time_limit(300);

    // WebP image URL (stored in public folder)
    $imagePath = public_path('images/test.webp');

    // Check if the image exists
    if (!file_exists($imagePath)) {
        return "Image not found. Please place a WebP image at public/images/test.webp";
    }

    $html = '
    <h1 style="text-align: center;">Laravel Dompdf Test</h1>
    <p>This is a test PDF with a WebP image.</p>
    <img src="data:image/webp;base64,' . base64_encode(file_get_contents($imagePath)) . '" style="width: 300px; display: block; margin: auto;" />
    ';

    $pdf = PDF::loadHTML($html);
    
    return $pdf->download('test.pdf');
});

Route::get('/test_pdf/{id}', 'CustomerController@printPDF');
Route::get('/b2b_authenticate', 'ApiController@Authenticate');
Route::get('/b2b_login', 'ApiController@Login');
Route::get('/b2b_GetProperties', 'ApiController@GetProperties');
Route::get('/b2b_GetProjects', 'ApiController@GetProjects');
Route::get('/b2b_GetFeaturedProejcts', 'ApiController@GetFeaturedProejcts');
Route::get('/b2b_GetRecentProperties', 'ApiController@GetRecentProperties');

Route::get('/b2b_GetProject', 'ApiController@GetProject');
Route::get('/b2b_getpopularlocalities', 'ApiController@getpopularlocalities');
Route::get('/b2b_getproperty_images', 'ApiController@getproperty_images');
Route::get ('/social_login/{service}', 'IndexController@redirect' );

Route::get ('/callback/{service}', 'IndexController@callback' );
Route::match(['GET','POST'],'one_tap_login', 'IndexController@one_tap_login');	
Route::post('add_to_favorite', 'IndexController@add_to_favorite');
Route::post('add_to_compair', 'IndexController@add_to_compair');
Route::post('add_to_compair_property', 'IndexController@add_to_compair_property');
Route::post('remove_compair_item', 'IndexController@remove_compair_item');
Route::get('compare', 'IndexController@compaired');
Route::get('compare-projects', 'IndexController@compaired_projects');
Route::post('add_to_compair_property_bluk', 'IndexController@add_to_compair_property_bluk');
Route::post('add_to_compair_project_bluk', 'IndexController@add_to_compair_project_bluk');
Route::group(['namespace' => 'Admin', 'prefix' => 'admin'], function () {
	Route::get('/', 'IndexController@index');
	Route::post('login', 'IndexController@postLogin');	
	Route::get('logout', 'IndexController@logout');	
	Route::get('dashboard', 'DashboardController@index');	
	Route::get('profile', 'AdminController@profile');	
	Route::post('profile', 'AdminController@updateProfile');	
	Route::post('profile_pass', 'AdminController@updatePassword');
	Route::get('settings', 'SettingsController@settings');
	Route::post('settings', 'SettingsController@settingsUpdates');
	Route::post('add_footer_menu', 'SettingsController@add_footer_menu');
	
	Route::get('role_permission', 'SettingsController@role_permission');
	Route::post('role_permission', 'SettingsController@update_role_permission');
	Route::post('layout_settings', 'SettingsController@layout_settings_update');
	Route::post('payment_info', 'SettingsController@payment_info_update');
	Route::post('social_links', 'SettingsController@social_links_update');
	Route::post('addthisdisqus', 'SettingsController@addthisdisqus');	
	Route::post('about_us', 'SettingsController@about_us_page');
	Route::post('contact_us', 'SettingsController@contact_us_page');	 
	Route::post('headfootupdate', 'SettingsController@headfootupdate');
	Route::get('slider', 'SliderController@sliderlist');	
	Route::post('slider', 'SliderController@add_slider'); 	
	Route::get('slider/addslide', 'SliderController@addeditSlide');	
	Route::post('slider/addslide', 'SliderController@addnew');	
	Route::get('slider/addslide/{id}', 'SliderController@editSlide');	
	Route::get('slider/delete/{id}', 'SliderController@delete');
	Route::get('testimonials', 'TestimonialsController@testimonialslist');	
	Route::get('testimonials/addtestimonial', 'TestimonialsController@addeditestimonials');	
	Route::post('testimonials/addtestimonial', 'TestimonialsController@addnew');	
	Route::get('testimonials/addtestimonial/{id}', 'TestimonialsController@edittestimonial');	
	Route::get('testimonials/delete/{id}', 'TestimonialsController@delete');
	
	Route::get('contact_us_list', 'PropertiesController@contact_us_list');
	
	Route::match(['GET','POST'],'properties/add', 'PropertiesController@add');	
	Route::match(['GET','POST'],'properties/edit/{id}', 'PropertiesController@edit');
	
	// Properties Tabs Form dataupdate
	Route::post('properties/save_tags_proj_pro', 'PropertiesController@save_tags_proj_pro');
	Route::post('properties/facilities', 'PropertiesController@facilities_save');
	Route::post('properties/unit_save', 'PropertiesController@unit_save');
	Route::post('properties/delete_unit_item', 'PropertiesController@delete_unit_item');
	Route::post('properties/pricing', 'PropertiesController@pricing_save');
	Route::post('properties/locations', 'PropertiesController@location_save');
	Route::post('upload_document', 'ProjectsController@upload_document');
	Route::post('properties/payment_plan_add', 'PropertiesController@payment_plan_add');
	Route::post('properties/payment_plan_edit', 'PropertiesController@payment_plan_edit');
	Route::post('properties/payment_plan_delete', 'PropertiesController@payment_plan_delete');
	
	Route::get('contact_us/delete/{id}', 'PropertiesController@delete_contact_us');
	
	// Area
	Route::get('contents/areas', 'LocationController@areaslist');
	Route::get('areas/addareas/{id}', 'LocationController@editareas');	
    Route::post('areas/addareas', 'LocationController@addareas');	
    Route::get('areas/addareas', 'LocationController@addeditareas');
	//Route::get('contacts', 'LocationController@contactlist');
	Route::get('area/delete/{id}', 'LocationController@areasdelete');
	Route::get('area/delete', 'LocationController@areasdelete');
	
	//Route::get('contacts', 'LocationController@contactlist');
	Route::match(['GET','POST'],'contacts', 'LocationController@contactlist');
	Route::post('load_more_contacts', 'LocationController@load_more_contacts');
	Route::post('load_more_properties', 'PropertiesController@load_more_properties');
	Route::post('load_more_projects', 'ProjectsController@load_more_projects');
	// add agency
	Route::match(['GET','POST'],'agency_add', 'LocationController@agency_add');
	// add agent
	Route::match(['GET','POST'],'agent_add', 'LocationController@agent_add');
	Route::match(['GET','POST'],'employee_add', 'ContactController@employee_add');
	Route::match(['GET','POST'],'developer_add', 'ContactController@developer_add');
	Route::match(['GET','POST'],'vendor_add', 'ContactController@vendor_add');
	
	Route::post('agent_delete', 'LocationController@agent_delete');
	Route::get('agent_list/{id}', 'LocationController@get_agent_by_contactid');
	
	//contact
	Route::match(['GET','POST'],'add_contact', 'LocationController@add_contact');
	Route::match(['GET','POST'],'update_contact', 'LocationController@update_contact');
	Route::match(['GET','POST'],'update_contact_address', 'LocationController@update_contact');
	// Company
	Route::match(['GET','POST'],'company_add', 'ContactController@company_add');
	Route::post('/getcompany', 'ContactController@getcompany');
	Route::post('/getdeveloper', 'ContactController@getdeveloper');
	Route::post('/getvendor', 'ContactController@getvendor');
	Route::post('/getagents', 'ContactController@getagents');
	Route::post('/getagency', 'ContactController@getagency');
	Route::post('/getuseragents', 'ContactController@getuseragents');
	Route::post('/getusers', 'ContactController@getusers');
	
	Route::post('/getemployee', 'ContactController@getemployee');
	Route::post('/getcompanybyid', 'ContactController@getcompanybyid');
	Route::post('/getemployeebyid', 'ContactController@getemployeebyid');
	Route::post('/getcontacts', 'ContactController@getcontacts');
	Route::post('/getprojectbyid', 'ContactController@getprojectbyid');
	Route::post('/getdeveloperbyid', 'ContactController@getdeveloperbyid');
	Route::post('/getvendorbyid', 'ContactController@getvendorbyid');
	Route::post('/getagencybyid', 'ContactController@getagencybyid');
	
	Route::match(['GET','POST'],'individual_add', 'ContactController@individual_add');
	Route::post('/getindividual', 'ContactController@getindividual');
	Route::post('/getindividualbyid', 'ContactController@getindividualbyid');
	Route::post('changes-Status', 'UsersController@changeStatus');
	
	//user
	Route::post('update_bio', 'UsersController@update_bio');
      Route::post('update_information', 'UsersController@update_information');
      Route::post('update_work', 'UsersController@update_work');
      Route::match(['GET','POST'],'update_conf', 'UsersController@update_conf');

     // Route::post('update_conf', 'UsersController@update_conf');
      Route::post('update_personal', 'UsersController@update_personal');
      Route::post('add_update_target', 'UsersController@add_update_target');

	
	Route::match(['GET','POST'],'contents/category', 'LocationController@categorylist');
	Route::match(['GET','POST'],'contact/add', 'LocationController@add');	
	Route::match(['GET','POST'],'contact/edit/{id}', 'LocationController@edit');
	Route::get('contact/delete/{id}', 'LocationController@delete');
	Route::match(['GET','POST'],'contents/category/add', 'LocationController@cat_add');
	Route::get('contents/category/edit/{id}', 'LocationController@cat_edit');
	Route::get('contents/category/delete/{id}', 'LocationController@categorydelete');
	Route::post('contents/change_status', 'LocationController@change_status');
	Route::match(['GET','POST'],'add_documents', 'LocationController@add_documents');
	
	// end Area
	/* Indian Property */
	Route::match(['GET','POST'],'properties', 'PropertiesController@propertieslist');
	Route::get('properties/add-property', 'PropertiesController@add_property');
	Route::get('properties/status/{id}', 'PropertiesController@status');	
	Route::get('properties/featuredproperty/{id}', 'PropertiesController@featuredproperty');	
	Route::get('properties/delete/{id}', 'PropertiesController@delete');
	Route::post('properties_cloning/', 'PropertiesController@properties_cloning');
	Route::post('project_properties_cloning/', 'ProjectsController@project_properties_cloning');
	
	/* End Indian Property */
	/* International Property */
	Route::get('international_properties', 'International_PropertiesController@propertieslist');	
	Route::get('international_properties/addproperty', 'International_PropertiesController@addeditproperty');	
	Route::post('international_properties/addproperty', 'International_PropertiesController@addnew');	
	Route::get('international_properties/addproperty/{id}', 'International_PropertiesController@editproperty');	
	Route::get('international_properties/status/{id}', 'International_PropertiesController@status');	
	Route::get('international_properties/featuredproperty/{id}', 'International_PropertiesController@featuredproperty');	
	Route::get('international_properties/delete/{id}', 'International_PropertiesController@delete');
	/* End International Property */
	
	/* Indian Projects */
	Route::match(['GET','POST'],'projects', 'ProjectsController@projectlist');
	Route::post('getalllocations', 'ProjectsController@getalllocations');
	
	///////////////////////
	Route::match(['GET','POST'],'projects/add', 'ProjectsController@add');	
	Route::match(['GET','POST'],'projects/edit/{id}', 'ProjectsController@edit');
    ////////////////////////////////////////////////////////
	Route::match(['GET','POST'],'projects/add-projects', 'ProjectsController@add_project');
	Route::match(['GET','POST'],'projects/add-projects/{id}', 'ProjectsController@edit_project');
	Route::match(['GET','POST'],'project_step_1/{id}', 'ProjectsController@project_step_1')->name('project_step_1');
	Route::match(['GET','POST'],'project_step_2/{id}', 'ProjectsController@project_step_2')->name('project_step_2');
    //Route::match(['GET','POST'],'project_step_3/{id}', 'ProjectsController@project_step_3')->name('project_step_3');
    Route::post('upload_project_gallery', 'ProjectsController@upload_project_gallery');
    Route::get('delete_project_gallery/{id}', 'ProjectsController@delete_project_gallery');
    
	Route::get('projects/status/{id}', 'ProjectsController@status');	
	Route::get('projects/featuredprojects/{id}', 'ProjectsController@featuredproject');	
	Route::get('projects/delete/{id}', 'ProjectsController@delete');
	Route::post('delete_item/', 'ProjectsController@delete_item');
	Route::post('change_status/', 'ProjectsController@change_status');
	Route::post('download_broucher/', 'ProjectsController@download_broucher');
	Route::post('save_template/', 'ProjectsController@save_template');
	Route::post('send_email/', 'ProjectsController@send_email');
	
	/* End Indian Projects */
	/* International Projects */
	Route::get('international_projects', 'International_ProjectsController@projectlist');	
	Route::get('international_projects/addproject', 'International_ProjectsController@addeditproject');	
	Route::post('international_projects/addproject', 'International_ProjectsController@addnew');	
	Route::get('international_projects/addproject/{id}', 'International_ProjectsController@editproject');	
	Route::get('international_projects/status/{id}', 'International_ProjectsController@status');	
	Route::get('international_projects/featuredprojects/{id}', 'International_ProjectsController@featuredproject');	
	Route::get('international_projects/delete/{id}', 'International_ProjectsController@delete');
	/* End International Projects */

	/***************Developers ***********/
      Route::match(['GET','POST'],'inddeveloper', 'DevelopersController@developerlist');	
	Route::get('inddeveloper', 'DevelopersController@developerlist');	
	Route::get('inddeveloper/adddeveloper', 'DevelopersController@addeditdeveloper');	
	Route::post('inddeveloper/adddeveloper', 'DevelopersController@addnew');	
	Route::get('inddeveloper/adddeveloper/{id}', 'DevelopersController@editdeveloper');	
	Route::get('inddeveloper/delete/{id}', 'DevelopersController@delete');
	Route::post('update_status', 'DevelopersController@update_status');

	Route::match(['GET','POST'], 'intdeveloper', 'IntdeveloperController@developerlist');	
	Route::match(['GET','POST'], 'agents', 'AgentController@agentslist');
	Route::get('agents/addagent/{id}', 'AgentController@editagent');	
	Route::get('agents/addagent/{id}', 'AgentController@editagent');	
	Route::post('agents/addagent', 'AgentController@addagents');	
	Route::post('agents/addagent', 'AgentController@addnew');	
	 Route::get('agents/addagent', 'AgentController@addeditagents');	
	Route::get('agents/status/{id}', 'AgentController@status');
	Route::get('agents/delete/{id}', 'AgentController@delete');
	Route::get('agents/delete/{id}', 'AgentController@agentdelete');
	
	Route::get('intdeveloper/adddeveloper', 'IntdeveloperController@addeditdeveloper');	
	Route::post('intdeveloper/adddeveloper', 'IntdeveloperController@addnew');	
	Route::get('intdeveloper/adddeveloper/{id}', 'IntdeveloperController@editdeveloper');	
	Route::get('intdeveloper/delete/{id}', 'IntdeveloperController@delete');

	
	Route::post('dashboard', 'DashboardController@addnotice');	
	Route::post('dashboard/addtask', 'DashboardController@addnew');	
	Route::post('dashboard/edittask/{id}', 'DashboardController@edittask');
	
	Route::get('dashboard/{id}', 'DashboardController@noticedelete');
	Route::get('dashboard/delete/{id}', 'DashboardController@delete');
	Route::post('dashboard/noticeedit/{id}', 'DashboardController@editnotice');
	/********************End Develoeprs**********************/	
	Route::get('featuredproperties', 'FeaturedPropertiesController@propertieslist');
	Route::match(['GET','POST'],'users', 'UsersController@userslist');	
	Route::get('users', 'UsersController@userslist');	
	Route::get('users/adduser', 'UsersController@addeditUser');	
	Route::post('users/adduser', 'UsersController@addnew');	
	Route::get('users/adduser/{id}', 'UsersController@editUser');	
	Route::get('users/delete/{id}', 'UsersController@delete');	
	Route::get('subscriber', 'SubscriberController@subscriberlist'); 
	Route::get('subscriber/delete/{id}', 'SubscriberController@delete');
	Route::get('partners', 'PartnersController@partnerslist'); 
	Route::get('partners/addpartners', 'PartnersController@addpartners');	
	Route::post('partners/addpartners', 'PartnersController@addnew');	
	Route::get('partners/addpartners/{id}', 'PartnersController@editpartners');	
	Route::get('partners/delete/{id}', 'PartnersController@delete');
	Route::match(['get', 'post'],'inquiries', 'InquiriesController@inquirieslist');
	Route::post('load_more_inquiries', 'InquiriesController@load_more_inquiries');	
	Route::get('/select2-autocomplete-ajax', 'InquiriesController@dataAjax');
	//////////
    Route::match(['get', 'post'],'inquiries/all', 'InquiriesController@inquirieslist_all');
	Route::post('load_more_inquiries_inquirieslist_all', 'InquiriesController@load_more_inquiries_inquirieslist_all');
    Route::match(['get', 'post'],'inquiries/not-contactable', 'InquiriesController@inquirieslist_not_contactable');
	Route::post('load_more_inquiries_notcontactable', 'InquiriesController@load_more_inquiries_notcontactable');
    Route::match(['get', 'post'],'inquiries/searching', 'InquiriesController@inquirieslist_searching');
	Route::post('load_more_inquiries_searching', 'InquiriesController@load_more_inquiries_searching');
    Route::match(['get', 'post'],'inquiries/viewings', 'InquiriesController@inquirieslist_viewings');
	Route::post('load_more_inquiries_viewings', 'InquiriesController@load_more_inquiries_viweings');	
    Route::match(['get', 'post'],'inquiries/under-offer', 'InquiriesController@inquirieslist_useroffer');
	Route::post('load_more_inquiries_underoffers', 'InquiriesController@load_more_inquiries_underoffers');	
	//////////
	Route::post('inquiries/add/', 'InquiriesController@add_new');
	Route::match(['get', 'post'],'inquiries/add/{id}', 'InquiriesController@add_update_enq');
	Route::post('inquiries/update_priority', 'InquiriesController@update_priority');
	Route::get('inquiries/delete/{id}', 'InquiriesController@delete');	
	Route::get('types', 'TypesController@typeslist');	
	Route::get('types/addtypes', 'TypesController@addedittypes');	
	Route::post('types/addtypes', 'TypesController@addnew');	
	Route::get('types/addtypes/{id}', 'TypesController@edittypes');		
	Route::get('types/delete/{id}', 'TypesController@delete');
	/* Noor category for blog */
     Route::get('category', 'CategoryController@categorylist');
	 Route::get('category/addcategory', 'CategoryController@addeditcategory');	
	Route::post('category/addcategory', 'CategoryController@addnew');
    Route::get('category/addcategory/{id}', 'CategoryController@editcategory');		
	Route::get('category/delete/{id}', 'CategoryController@delete');
	
    Route::get('blog', 'BlogsController@blogslist');	
	Route::get('blogs/addblog', 'BlogsController@addeditblogs');	
	Route::post('blogs/addblog', 'BlogsController@addnew');	
	Route::get('blogs/addblog/{id}', 'BlogsController@editblogs');	
	Route::get('blogs/delete/{id}', 'BlogsController@delete');
	Route::post('change-Status', 'BlogsController@changeStatus');	
	
	Route::get('agents', 'AgentController@agentslist');
	// Route::get('dashboard', 'DashboardController@noticelist');
	
	Route::post('changeStatus', 'LocationController@changeStatus');
	Route::get('location', 'LocationController@locationlist');
	Route::match(['get', 'post'],'add_city/', 'LocationController@add_city');
	Route::match(['get', 'post'],'add_city/{id}', 'LocationController@edit_city');
	Route::match(['get', 'post'],'community', 'LocationController@community');
	Route::match(['get', 'post'],'community_global', 'LocationController@community_global');
	Route::match(['get', 'post'],'community/{id}', 'LocationController@edit_community');
	Route::match(['get', 'post'],'sub_community', 'LocationController@sub_community');
	Route::match(['get', 'post'],'sub_community/{id}', 'LocationController@edit_sub_community');
	Route::match(['get', 'post'],'location', 'LocationController@location');
	Route::match(['get', 'post'],'location/{id}', 'LocationController@edit_location');
	Route::post('add_city_data', 'LocationController@add_city_data');
	Route::post('add_comm_data', 'LocationController@add_comm_data');
	Route::post('add_subcomm_data', 'LocationController@add_subcomm_data');
	Route::match(['get', 'post'],'add-project-data', 'LocationController@add_project_data');
	
	Route::post('getStateList', 'LocationController@getStateList');
    Route::match(['get', 'post'],'tag_url', 'LocationController@tag_url');
    Route::get('project_lists/', 'LocationController@project_lists');
	Route::post('getCommunityData', 'LocationController@getCommunityData');
	Route::post('getSubcommunityData', 'LocationController@getSubcommunityData');
	Route::post('getproject_data', 'LocationController@getproject_data');
	
	Route::post('getCityList', 'LocationController@getCityList');
	Route::post('getCommunityList', 'LocationController@getCommunityList');
	Route::post('getSubCommunityList', 'LocationController@getSubCommunityList');
	
	Route::post('create_comment', 'ProjectsController@create_comment');
	Route::post('lead_comment', 'LocationController@lead_comment');
	Route::post('email_to_client', 'LocationController@email_to_client');
	Route::post('update_priority', 'LocationController@update_priority');
	
	Route::match(['get', 'post'],'country', 'LocationController@country');
	Route::get('delete/community/{id}', 'LocationController@delete_community');
	Route::get('delete/sub_community/{id}', 'LocationController@delete_sub_community');
	Route::get('delete/location/{id}', 'LocationController@delete_location');
	Route::get('delete/city/{id}', 'LocationController@delete_city');
	Route::get('internationlalocation', 'LocationController@Internationlocationlist');
	Route::post('Delete_Item/', 'LocationController@delete_item');
	
	Route::get('location/addlocation', 'LocationController@addeditlocation');	
	Route::post('location/addlocation', 'LocationController@addnew');
    Route::get('location/addlocation/{id}', 'LocationController@editlocation');		
	Route::get('location/delete/{id}', 'LocationController@delete');
	
	Route::get('leads', 'LeadsContorller@leadslist');
	Route::match(['GET','POST'], 'leads', 'LeadsContorller@leadslist');
	Route::get('leads/addlead/{id}', 'LeadsContorller@editleads');	
	Route::post('leads/addlead', 'LeadsContorller@addleads');	
	Route::post('leads/addlead', 'LeadsContorller@addnew');	
	 Route::get('leads/addlead', 'LeadsContorller@addeditleads');	
	Route::get('leads/status/{id}', 'LeadsContorller@status');
	Route::get('leads/delete/{id}', 'LeadsContorller@delete');
	Route::get('leads/delete/{id}', 'LeadsContorller@leaddelete');
	// Route::post('deals/adddeal', 'LeadsContorller@addnewdeal');	
	Route::post('deals/adddeal', 'LeadsContorller@adddeal');	
	
	Route::match(['GET','POST'], 'jobs', 'LeadsContorller@joblist');	
	Route::get('jobs', 'LeadsContorller@joblist');	
	Route::get('job/status/{id}', 'LeadsContorller@jobstatus');
	Route::get('job/addjob', 'LeadsContorller@addeditjob');	
	Route::post('job/addjob', 'LeadsContorller@addjob');	
	Route::get('job/addjob/{id}', 'LeadsContorller@editjob');	
	Route::get('job/delete/{id}', 'LeadsContorller@delete');
	
	//  Route::match(['GET','POST'],'deals', 'LeadsContorller@dealslist');
	 Route::match(['GET','POST'],'deals', 'LeadsContorller@deals');
	Route::get('deals', 'LeadsContorller@deals');
	Route::get('deals/edit/{id}', 'LeadsContorller@edit_deals');
	Route::get('deals/adddeals', 'LeadsContorller@adddeals');	
	Route::post('deals/adddeals', 'LeadsContorller@adddeal');
	Route::match(['GET','POST'],'deals_add', 'ContactController@deals_add');
	Route::get('deals/delete/{id}', 'LeadsContorller@dealdelete');	
	Route::post('update_buyer', 'LeadsContorller@update_buyer');
	Route::post('update_seller', 'LeadsContorller@update_seller');
	Route::post('update_admin_zone', 'LeadsContorller@update_admin_zone');
	Route::post('update_aml', 'LeadsContorller@update_aml');
	Route::post('update_transfer', 'LeadsContorller@update_transfer');
	Route::post('update_commission', 'LeadsContorller@update_commission');
	Route::post('update_multi', 'LeadsContorller@update_multi');
	Route::post('update_closing', 'LeadsContorller@update_closing');
	Route::match(['GET','POST'],'add_deals', 'LeadsContorller@add_deals');
	
	//Template
	Route::match(['GET','POST'],'template', 'LocationController@template');

	//Emailer
	Route::match(['GET','POST'],'emailer', 'EmailerController@emailerlist');
	Route::get('emailer/delete/{id}', 'EmailerController@emailerdelete');
	Route::post('email/addemailer', 'EmailerController@addeditemailer');
	Route::get('email/addemailer', 'EmailerController@addeditemailer');
	Route::post('email/emailer', 'EmailerController@addnew');
	
	////////////////////////////////////////////////////////////////
	Route::get('website', 'WebsiteController@weblist');
	Route::get('pages/addpage', 'WebsiteController@addeditpages');	
	Route::post('pages/addpage', 'WebsiteController@addnew');
	Route::post('pages/addpage_block', 'WebsiteController@addpage_block');	
	Route::get('pages/addpage/{id}', 'WebsiteController@editpages');	
	Route::get('pages/delete/{id}', 'WebsiteController@delete');
	Route::post('pages/delete_images', 'WebsiteController@delete_images');
	////////////////////////////////////////////////////////////////
	Route::get('blocks', 'BlockController@blocks');
	Route::get('blocks/addblock', 'BlockController@addeditblocks');	
	Route::post('blocks/addblock', 'BlockController@addblock');	
	Route::get('blocks/addblock/{id}', 'BlockController@editblocks');	
	Route::get('blocks/delete/{id}', 'BlockController@delete');
	///////////////////////////////////////////////////////////////
	Route::get('importproperties', 'ImportController@index');
	//Route::post('importproperties/import', 'ImportController@import');
	Route::post('importproperties/import', 'ImportController@importSubmit');
    Route::post('importprojects', 'ImportController@importprojects');
    Route::post('import_property_by_project_ref', 'ImportController@import_property_by_project_ref');
    Route::post('importleads', 'ImportController@importleads');
	Route::get('transaction', 'TransactionController@transaction_list');
	
	/**************************Navigation*********************/
	Route::get('menulist', 'MenuController@menulist');		
	Route::get('menu/addmenu', 'MenuController@addeditUser');		
	Route::post('menu/addmenu', 'MenuController@addnew');	
	Route::get('menu/addmenu/{id}', 'MenuController@editUser');	
	Route::get('menu/delete/{id}', 'MenuController@delete');
	Route::get('menu/status/{id}', 'MenuController@status');
	//Route::get('submenulist', 'MenuController@listsubmenu');
	Route::get('submenulist', 'MenuController@submenulist');		
	Route::get('submenu/addsubmenu', 'MenuController@addeditMenu');		
	Route::post('submenu/addsubmenu', 'MenuController@addsubmenu');	
	Route::get('submenu/addsubmenu/{id}', 'MenuController@editSubmenu');	
	Route::get('submenu/delete/{id}', 'MenuController@subdelete');
	Route::get('submenu/submenustatus/{id}', 'MenuController@submenustatus');
	///////
	Route::get('download_active_project', 'DownloadController@download_active_project');
	Route::get('download_active_property', 'DownloadController@download_active_property');
	//
	Route::post('module_permission', 'SettingsController@module_permission');
	
	//
	Route::get('ckeditor/create', 'CkeditorController@create');
	Route::post('ckeditor', 'CkeditorController@store')->name('ckeditor.upload');;
	
});
	
	Route::get('/onezaabeel', 'IndexController@project_landing_template');
	Route::get('/thank-you', 'IndexController@thank_you');
	Route::get('/test_webp', 'IndexController@test_webp');
	Route::get('/test_image', 'IndexController@test_image');
	
	Route::get('/archive-projects', 'IndexController@archive_projects');
	Route::get('/archive-properties', 'IndexController@archive_properties');
    Route::get('/new-projects-in-dubai', 'IndexController@new_projects');
	Route::get('/', 'IndexController@new_home');
	Route::get('/under-maintenance', 'IndexController@maintenance');
	Route::get('api', 'ApiController@index');
	Route::get('api/featured_project', 'ApiController@featured_project');
	
	//Route::get('privacy-policy', 'IndexController@privacy_policy');
    Route::get('career', 'IndexController@career_page'); 
	Route::get('about-us', 'IndexController@aboutus_page'); 
	Route::post('about-us', 'IndexController@about_us_sendemail');
	Route::get('landing-page', 'IndexController@landing_page'); 

	Route::get('contact-us', 'IndexController@contact_us_page');
	Route::post('contact-us', 'IndexController@contact_us_sendemail');
	Route::post('sell-submit', 'IndexController@sell_submit');
	
	Route::post('home_contact_sendemail', 'IndexController@home_contact_sendemail');
	Route::post('subscribe', 'IndexController@subscribe');
	Route::get('agents', 'AgentsController@index');
	Route::get('user/{id}', 'AgentsController@agent_details');
	Route::get('properties', 'PropertiesController@index');
	Route::get('international', 'PropertiesController@index');
    Route::get('/saved', 'PropertiesController@saved');
    Route::get('/area/{id}/{slug}', 'PropertiesController@property_by_location'); 
    Route::post('getPropertyTypeListType', 'PropertiesController@getPropertyTypeListType');
    Route::post('saveProperty', 'PropertiesController@saveProperty');
	Route::post('searchprojects', 'ProjectController@search');
	Route::get('developers', 'ProjectController@developers_list');
	Route::get('developers/{id}', 'ProjectController@project_by_developers');
	Route::get('projects/{city}', 'ProjectController@projectsByCity');
	Route::get('dubai/{community}/{id}', 'ProjectController@single_project');
	//Route::get('/projects/dubai/{community}/{id}', 'ProjectController@single_project_marketing');
	Route::post('sendMailToAdmin', 'ProjectController@sendMailToAdmin');
	Route::get('map/{id}', 'PropertiesController@map_property_urlset');
	//Route::get('testimonials', 'IndexController@testimonialslist');
	Route::get('inquiries', 'UserController@inquirieslist');  
	Route::get('inquiries/delete/{id}', 'UserController@delete');
	Route::get('type/{slug}', 'PropertiesController@propertiesbytype');
	Route::post('agentscontact', 'PropertiesController@agentscontact');
    Route::post('save_tour', 'PropertiesController@save_tour');
	Route::post('searchproperties', 'PropertiesController@search');
	Route::get('search', 'PropertiesController@search_property');
	Route::match(['GET','POST'],'property-search', 'PropertiesController@home_search');
	Route::get('search-properties/{id}', 'PropertiesController@filterProperties');
    Route::get('properties/{id}', 'PropertiesController@filterProperties');
	Route::post('load_more_property', 'PropertiesController@load_more_property');
	Route::post('load_more_projects', 'PropertiesController@load_more_projects');
    Route::post('load_more_blogs', 'PropertiesController@load_more_blogs');
	Route::get('login', [ 'as' => 'login', 'uses' => 'IndexController@login']);
	Route::post('login', 'IndexController@postLogin');
	Route::get('register', 'IndexController@register');
	Route::post('register', 'IndexController@postRegister');
	Route::get('logout', 'IndexController@logout');
	Route::get('dashboard', 'UserController@dashboard');
	Route::get('profile', 'UserController@profile');
	Route::post('profile', 'UserController@profile_update');
	Route::get('change_pass', 'UserController@change_pass');
	Route::post('update_password', 'UserController@updatePassword');
	Route::get('my_properties', 'PropertiesController@my_properties');
	Route::get('favourite-property', 'IndexController@favourite_property');
	Route::get('delete_fav_property/{id}', 'UserController@delete_fav_property');
	//Route::get('submit-property', 'PropertiesController@add_property_form');
	//Route::match(['GET','POST'],'create-property', 'PropertiesController@create_property_form');
	//Route::match(['GET','POST'],'create-property/{id}', 'PropertiesController@edit_property_form');
	//Route::match(['GET','POST'],'property_step_1/{id}', 'PropertiesController@property_step_1')->name('property_step_1');
	//Route::match(['GET','POST'],'property_step_2/{id}', 'PropertiesController@property_step_2')->name('property_step_2');
	//Route::match(['GET','POST'],'property_step_3/{id}', 'PropertiesController@property_step_3')->name('property_step_3');
	Route::post('upload_property_gallery', 'PropertiesController@upload_property_gallery');
	Route::post('upload_media', 'MediaController@upload_media');
	Route::post('delete_media', 'MediaController@delete_media');
	Route::post('update_media', 'MediaController@update_media');
	Route::post('delete_media_item', 'MediaController@delete_media_item');
	Route::post('featured_media_item', 'MediaController@featured_media_item');
	Route::post('upload_floor_plan', 'MediaController@upload_floor_plan');
	Route::post('delete_floor_plan', 'MediaController@delete_floor_plan');
	Route::post('update_floor_plan', 'MediaController@update_floor_plan');
	Route::post('media_reorder', 'MediaController@media_reorder');
	Route::post('submit-property', 'PropertiesController@addnew');
	Route::get('update-property/{id}', 'PropertiesController@editproperty');
	Route::get('delete/{id}', 'PropertiesController@delete');
	Route::get('gallery_image_delete/{id}', 'PropertiesController@gallery_image_delete');
	/**************International submit property *************/
	//Route::get('international-property', 'InternationlProperties@add_property_form');
	//Route::post('international-property', 'InternationlProperties@addnew');
	//Route::get('update-internationalproperty/{id}', 'InternationlProperties@editproperty');
	//Route::get('delete/{id}', 'InternationlProperties@delete');
	//Route::get('gallery_image_delete/{id}', 'ertiesController@gallery_image_delete');
	//Route::post('stripe/charge', 'StripeController@paymentWithStripe');
	// Password reset link request routes...
	Route::get('password/email', 'Auth\PasswordController@getEmail');
	Route::post('password/email', 'Auth\PasswordController@postEmail');
	Route::get('password/reset/{token}', 'Auth\PasswordController@getReset');
	Route::post('password/reset', 'Auth\PasswordController@postReset')->name('password.reset');;
	Route::get('auth/confirm/{code}', 'IndexController@confirm');
    Route::get('/sitemap.xml', 'IndexController@sitemap');
    Route::get('/robots.txt', 'IndexController@robots');
	//import file
	Route::get('/import', 'ImportController@getImport')->name('import');
	Route::post('/import_parse', 'ImportController@parseImport')->name('import_parse');
	Route::post('/import_process', 'ImportController@processImport')->name('import_process');
	Route::get('blogs', 'BlogController@index');
	Route::get('blogs/dubai/{slug}', 'BlogController@caregory_posts');
	Route::get('blogs/{slug}', 'BlogController@single_blog');
	//top menu 
	// Sell property 
	Route::get('sell-your-property', 'SellController@index');
	Route::post('contact_sale_property', 'SellController@contact_sale_property');
	Route::post('/getlocations', 'IndexController@getlocations');
	Route::post('/getcontacts', 'IndexController@getcontacts');
	Route::post('/getdeveloper', 'IndexController@getdeveloper');
	Route::post('/close_welcome', 'UserController@close_welcome');
	
	//Route::get('locations1', 'LocationController@index');
	//Route::get('cities', 'LocationController@city_list');
	//Route::get('cities/{slug}', 'LocationController@city_detail');
	//Route::get('communities', 'LocationController@community_list');
	Route::get('dubai/{id}/', 'LocationController@community_detail');
	//Route::get('sub-communities', 'LocationController@sub_community_list');
	//Route::get('sub-communities/{id}/{slug}', 'LocationController@sub_community_detail');
	//Route::get('sub-community/{id}/{slug}/{direction}', 'LocationController@sub_community_direction');
	
	Route::get('buyer-guide', 'IndexController@buyer_guid');
	Route::get('seller-guide', 'IndexController@seller_guid');
	
	//Route::get('sub-community/{slug}', 'LocationController@sub_community_direction');
    Route::get('/{slug}', 'PropertiesController@top_menu');
	//Route::get('properties/{slug}', 'PropertiesController@single_properties');
	Route::get('job/{slug}', 'IndexController@job_detail');
	Route::post('/job_apply', 'IndexController@job_apply');
	//
	Route::post('/chat_question', 'IndexController@get_chat_question');
	Route::post('/chat_answer', 'IndexController@get_chat_answer');
	Route::post('/chat_form', 'IndexController@chat_form_save');
	use Illuminate\Support\Facades\Route;
	use Barryvdh\DomPDF\Facade as PDF;

