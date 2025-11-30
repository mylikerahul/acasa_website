@extends("admin.admin_app")
@section("content")
</div>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<style>
    table.dataTable thead > tr > th {
    padding-left: 0px;
    padding-right: 20px;
    font-size: 11px;
}
</style>
<div id="main">
    <div class="container-fluid">
    	<div class="page-header">
    	    <div class="pull-left">
    		    <h2>{{(!empty($contact->name))? $contact->name : ''}}</h2>
    		</div>
    		<div class="pull-right mt-20">
    		    <div class="btn-group" role="group" aria-label="Basic example">
    		        <a href="{{ URL::to('admin/contacts') }}" class="btn btn-default-light go_btn no_border color_whil"><i class="md md-backspace"></i> Back</a>
    		        @if(!empty($contact->id))
                    <button type="button" onclick="change_status('{{ $contact->id }}','0','contact')" class="btn {{($contact->status == 0) ? 'color-red': ''}} go_btn no_border color_while">Inactive</button>
                    <button type="button" onclick="change_status('{{ $contact->id }}','1','contact')" class="btn {{($contact->status == 1) ? 'color-green': ''}} go_btn no_border color_while">Active</button>
    				@if(has_permission('user_delete'))
    					<!--<a class="btn color-red go_btn no_border color_while" href="{{ url('admin/users/delete/'.Crypt::encryptString($contact->id)) }}" onclick="return confirm('Are you sure? You will not be able to recover this user and related properties data.')"><i class="md md-delete"></i> Delete</a>-->
    				@endif
    				@endif
                </div>
            </div>
    	</div>
    	<div class="clearfix"></div>
        <ul class="nav nav-tabs">
            <li class="active" style="border-bottom: 0;"><a style="background:#cccccc38;border-bottom: 0;" data-toggle="tab" href="#all_contacts">@if(!empty($contact->id))Edit @else Add @endif Contact</a></li>
        </ul>
    </div>
<div class="row">
    <div class="tab-content w-100 p-0 border">
        <div id="all_contacts" class="tab-pane fade in active">
            <div class="light_gray_bg gray_bg w-100 border-bottom">
                <div class="col-md-10 col-md-offset-1 p-0">
                    @if(Session::has('flash_message'))
                	<div class="alert alert-success">
                	    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span></button>
                	    <?php echo Session::get('flash_message'); ?>
                	</div>
                	@endif
                    <div class="col-md-6 pl-0">
                        <div class="border p-10 white_bg black_border">
                            <div class="col-md-6 p-0">
                                <p><strong>{{(!empty($contact->name))? $contact->name : ''}} @if(!empty($contact->surname)) ({{$contact->surname}}) @endif</strong></p>
                            	<div class="pb-20">
                            	    @if(!empty($contact->created_at))
                                	<p>Client, since {{date("F Y", strtotime($contact->created_at))}}</p>
                                	@endif
                                	@if(!empty($contact->source))
                                	<p>Source > {{$contact->source}}</p>
                                	@endif
                                	@if(!empty($contact->salutaion))
                                	<p>Salutaion - {{$contact->salutaion}}</p>
                                	@endif
                                	@if(!empty($contact->designation))
                                	<p>Designation - {{$contact->designation}}</p>
                                	@endif
                                	@if(!empty($contact->company))
                                	<p>Company - {{$contact->company}}</p>
                                	@endif
                                	@if(!empty($contact->whats_app))
                                	<p>Whatsapp - {{$contact->whats_app}}</p>
                                	@endif
                                	@if(!empty($contact->facebook))
                                	<p>Facebook - {{$contact->facebook}}</p>
                                	@endif
                                	@if(!empty($contact->insta))
                                	<p>Instagram - {{$contact->insta}}</p>
                                	@endif
                                	@if(!empty($contact->linkedin))
                                	<p>LinkedIN - {{$contact->linkedin}}</p>
                                	@endif
                                	@if(!empty($contact->profile))
                                	<p>Profile - {{$contact->profile}}</p>
                                	@endif
                                	<button  data-toggle="modal" data-target="#modal_edit_contact" class="btn btn-outline-secondary color-white pull-left">@if(!empty($contact->id))Edit @else Add @endif Contact Information</button>
                            	    <div class="modal fade" id="modal_edit_contact" tabindex="-1" role="dialog" aria-labelledby="modal_edit_contact" aria-hidden="true">
                                      <div class="modal-dialog modal-lg" role="document">
                                        {!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!}  
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title pull-left" id="exampleModalLongTitle">@if(!empty($contact->id))Edit @else Add @endif Contact Information</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                            </button>
                                            <div class="clearfix"></div>
                                          </div>
                                          <div class="modal-body w-100">
                                            <div class="col-sm-12 p-0">
                                                <div class="col-sm-6" style="border-right: 1px solid #e5e5e5;">
                                                    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Name</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="w-100 mb-10" name="name" value="{{(!empty($contact->name))? $contact->name : old('name')}}" placeholder="Name" />
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Salutaion</label>
                                                        <div class="col-sm-8">
                                                            <select name="salutaion">
                                                                    <?php $salutaion = (!empty($contact->salutaion))? $contact->salutaion : old('salutaion'); ?>
                                                                    <option value="Mr." {{ ($salutaion == 'Mr.')? 'selected' : '' }}>Mr.</option>
                                                                    <option value="Mrs." {{ ($salutaion == 'Mrs.')? 'selected' : '' }}>Mrs.</option>
                                                                    <option value="Miss" {{ ($salutaion == 'Miss')? 'selected' : '' }}>Miss</option>
                                                                    <option value="Dr." {{ ($salutaion == 'Dr.')? 'selected' : '' }}>Dr.</option>
                                                                    <option value="Ms." {{ ($salutaion == 'Ms.')? 'selected' : '' }}>Ms.</option>
                                                                </select>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Designation</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="w-100 mb-10" name="designation" value="{{(!empty($contact->designation))? $contact->designation : old('designation')}}" placeholder="Designation" />
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Company</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="w-100 mb-10" name="company" value="{{(!empty($contact->company))? $contact->company : old('company')}}" placeholder="Company" />
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Nationality</label>
                                                        <div class="col-sm-8">
                                                            <select class="w-100 mb-10" name="nationality" placeholder="Nationality">
                                                                <option value="">Select Country</option>
                                    					     <?php $country_id =  (!empty($contact->nationality))? $contact->nationality : old('nationality'); ?>
                                    					      @foreach(get_country_id() as $country)
                                    					        <option value="{{ $country->name}}" <?php if($country->name ==$country_id){ echo 'selected'; } ?> > {{$country->name}}</option>
                                    					      @endforeach
                                    					    </select>
                                                            </select>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Whats app Link</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="w-100 mb-10" name="whats_app" value="{{(!empty($contact->whats_app))? $contact->whats_app : old('whats_app')}}" placeholder="Whats app Link" />
                                    				    </div>
                                				    </div>
                                				    
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Face book link</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="w-100 mb-10" name="facebook" value="{{(!empty($contact->facebook))? $contact->facebook : old('facebook')}}" placeholder="Face book link" />
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Insta link</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="w-100 mb-10" name="insta" value="{{(!empty($contact->insta))? $contact->insta : old('insta')}}" placeholder="Insta link" />
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">LinkedIN link</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="w-100 mb-10" name="linkedin" value="{{(!empty($contact->linkedin))? $contact->linkedin : old('linkedin')}}" placeholder="LinkedIN link" />
                                    				    </div>
                                				    </div>
                                				    
                                                </div>
													<div class="col-sm-6">
													<div class="form-group w-100">
													<label class="col-sm-4 col-form-label p-0">Contact type</label>
													<div class="col-sm-8">
													<select class="w-100 mb-10 p-10" name="contact_type">
													<option value="">Select Contact Type</option>
													<option value="Tenant" <?php if(!empty($contact->contact_type)){ echo ($contact->contact_type == 'Tenant')? 'selected' : ''; } ?>>Tenant</option>
													<option value="Landlord" <?php if(!empty($contact->contact_type)){ echo ($contact->contact_type == 'Landlord')? 'selected' : ''; } ?>>Landlord</option>
													<option value="Buyer" <?php if(!empty($contact->contact_type)){ echo ($contact->contact_type == 'Buyer')? 'selected' : ''; } ?>>Buyer</option>
													<option value="Seller" <?php if(!empty($contact->contact_type)){ echo ($contact->contact_type == 'Seller')? 'selected' : ''; } ?>>Seller</option>
													<option value="Developer" <?php if(!empty($contact->contact_type)){ echo ($contact->contact_type == 'Developer')? 'selected' : ''; } ?>>Developer</option>
													<option value="Job seeker" <?php if(!empty($contact->contact_type)){ echo ($contact->contact_type == 'Job seeker')? 'selected' : ''; } ?>>Job seeker</option>

													<option value="Tele marketing" <?php if(!empty($contact->contact_type)){ echo ($contact->contact_type == 'Tele marketing')? 'selected' : ''; } ?>>Tele marketing</option>



													</select>
													</div>
													</div>
                                                    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Surname</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="w-100 mb-10" name="surname" value="{{(!empty($contact->surname))? $contact->surname : old('surname')}}" placeholder="Surname" />
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Landline</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="w-100 mb-10" name="landline" value="{{(!empty($contact->landline))? $contact->landline : old('surname')}}" placeholder="Landline" />
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Mobile</label>
                                                        <div class="col-sm-8">
                                                            <div class="col-sm-10 p-0">
                                                                <div id="mobile_container">
                                                                
                                                                <?php
                                                                    $pp_ids = (!empty($contact->phone))? $contact->phone : '';
                                                                    $p_ids = array();
                                                                    if (strpos($pp_ids, ',') !== false) {
                                                                        $p_ids = explode(",",$pp_ids);
                                                                    }else{
                                                                       $p_ids[] = $pp_ids; 
                                                                    }
                                                                    foreach($p_ids as $p_id){ ?>
                                                                    <input type="text" name="phone[]" value="{{$p_id}}" class="w-100 mb-10" placeholder="Mobile" />
                                                                    <?php    
                                                                    }
                                                                    ?>
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-2 p-0">
                                                                <button type="button" id="add_mobile" class="pull-right btn color-gray go_btn" style="padding:5px 9px 3px 10px;border:1px solid #ccc !important;"> <i class="fa fa-plus" aria-hidden="true"></i></button>
                                                                <input type="hidden" id="index_mob_count" value="1" />
                                                            </div>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Email</label>
                                                        <div class="col-sm-8">
                                                            <div class="col-sm-10 p-0">
                                                                <div id="email_container">
                                                                    <?php
                                                                    $pp_ids = (!empty($contact->email))? $contact->email : '';
                                                                    $p_ids = array();
                                                                    if (strpos($pp_ids, ',') !== false) {
                                                                        $p_ids = explode(",",$pp_ids);
                                                                    }else{
                                                                       $p_ids[] = $pp_ids; 
                                                                    }
                                                                    foreach($p_ids as $p_id){ ?>
                                                                    <input type="text" name="email[]" value="{{$p_id}}" class="w-100 mb-10" placeholder="Email" />
                                                                    <?php    
                                                                    }
                                                                    ?>
                                
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-2 p-0">
                                                                <button type="button" id="add_email" class="pull-right btn color-gray go_btn" style="padding:5px 9px 3px 10px;border:1px solid #ccc !important;"> <i class="fa fa-plus" aria-hidden="true"></i></button>
                                                                <input type="hidden" id="index_email_count" value="1" />
                                                            </div>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-1 col-form-label p-0">Profile</label>
                                                        <div class="col-sm-11 p-0 pull-right">
                                                            <div data-toggle="buttons" class="btn-group btn-group-toggle pull-right">
                                                                <?php $profile = (!empty($contact->profile))? $contact->profile : old('profile');  ?>
                                                              <label class="btn @if(!empty($profile)) {{ ($profile == 'high')? 'active' : ''}} @endif">
                                                                <input type="radio" name="profile" value="high" class="toggle_click_blue">High
                                                              </label>
                                                              <label class="btn @if(!empty($profile)) {{ ($profile == 'low')? 'active' : ''}} @endif">
                                                                <input type="radio" name="profile" value="low" class="toggle_click_blue">Low
                                                              </label>
                                                              <label class="btn @if(!empty($profile)) {{ ($profile == 'Cannot trace')? 'active' : ''}} @endif">
                                                                <input type="radio" name="profile" value="Cannot trace" class="toggle_click_blue">Cannot trace
                                                              </label>
                                                              <label class="btn @if(!empty($profile)) {{ ($profile == 'Billionaire')? 'active' : ''}} @endif">
                                                                <input type="radio" name="profile" value="Billionaire" class="toggle_click_blue">Billionaire
                                                              </label>
                                                              <label class="btn @if(!empty($profile)) {{ ($profile == 'Millionaire')? 'active' : ''}} @endif">
                                                                <input type="radio" name="profile" value="Millionaire" class="toggle_click_blue">Millionaire
                                                              </label>
                                                            </div>
                                    				    </div>
                                				    </div>
                                                </div>
                                            </div>
                                          </div>
                                          <div class="clearfix"></div>
                                          <div class="modal-footer">
                                              <button type="submit" class="btn btn-info">Save</button>
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                          </div>
                                        </div>
                                        </form>
                                      </div>
                                    </div>
                            	</div>
                        	</div>
                        	<div class="col-md-6 p-0">
                        	    <div class="col-sm-12 p-0">
                        	        <!--
                                    <button data-toggle="modal" data-target="#modal_add_existing" class="btn btn-outline-secondary color-white m-10 p-10 pull-left" style="background:#6e6ed7 !important; color:#fff;">Add Existing Inquiry</button>
                                    <div class="modal fade" id="modal_add_existing" tabindex="-1" role="dialog" aria-labelledby="modal_add_existing" aria-hidden="true">
                                      <div class="modal-dialog modal-lg" role="document">
                                        {!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!} 
                                        <input type="hidden" name="contact_id" value="{{(!empty($contact->id))? $contact->id : ''}}" />
                                        <input type="hidden" name="enquery_type" value="existing" />
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title pull-left" id="exampleModalLongTitle">Add Existing Inquiry</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                            </button>
                                            <div class="clearfix"></div>
                                          </div>
                                          <div class="modal-body w-100">
                                            <div class="col-sm-12 p-0">
                                                <div class="col-sm-6" style="border-right: 1px solid #e5e5e5;">
                                                    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Name</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="w-100 mb-10" name="name" value="" placeholder="Name" />
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Email</label>
                                                        <div class="col-sm-8">
                                                            <input type="email" class="w-100 mb-10" name="email" value="" placeholder="Email" />
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Phone</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="w-100 mb-10" name="phone" value="" placeholder="Phone" />
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Website</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="w-100 mb-10" name="website" value="" placeholder="Website" />
                                    				    </div>
                                				    </div>
                                				</div>
                                				<div class="col-sm-6">
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Select Enquiry Type</label>
                                                        <div class="col-sm-8">
                                                            <select class="w-100 mb-10" name="item_type" id="item_type2">
                                                                <option>Select</option>
                                                                <option value="project">Project</option>
                                                                <option value="property">Property</option>
                                                            </select>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100" id="property_item2" style="display:none;">
                                                        <label class="col-sm-4 col-form-label p-0">Select Property</label>
                                                        <div class="col-sm-8">
                                                            <select class="w-100 mb-10" name="property_id" id="property_id2">
                                                                <option>Select Property</option>
                                                                <?php
                                                                $projects = \App\Models\Projects::where('status', 1)->get();
                                                                if(!empty($projects)){
                                                                    foreach($projects as $project){
                                                                        $building ='';
                                                                        if(!empty($project->BuildingName)){ $building = ' (Building : '.$project->BuildingName.')';}
                                                                        echo '<option value="'.$project->id.'">'.$project->ProjectName.' '.$building.' (ID:'.$project->id.')</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100" id="project_item2" style="display:none;">
                                                        <label class="col-sm-4 col-form-label p-0">Select Project</label>
                                                        <div class="col-sm-8">
                                                            <select class="w-100 mb-10" name="project_id2" id="project_id">
                                                                <option>Select Project</option>
                                                                <?php
                                                                $properties = \App\Models\Properties::where('status', 1)->get();
                                                                if(!empty($properties)){
                                                                    foreach($properties as $project){
                                                                        $building ='';
                                                                        if(!empty($project->building)){ $building = ' (Building : '.$project->building.')';}
                                                                        echo '<option value="'.$project->id.'">'.$project->property_name.' '.$building.' (ID:'.$project->id.')</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Comment</label>
                                                        <div class="col-sm-8">
                                                            <textarea rows="4" class="w-100 mb-10" name="message" placeholder="Comment"></textarea>
                                    				    </div>
                                				    </div>
                                				</div>
                                			</div>
                                          </div>
                                          <div class="clearfix"></div>
                                          <div class="modal-footer">
                                            <button type="submit" class="btn btn-info">Save</button>
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                          </div>
                                        </div>
                                        </form>
                                      </div>
                                    </div>
                        	        -->
                        	        @if(!empty($contact->id))
                        	        <button data-toggle="modal" data-target="#modal_add_new" class="btn btn-outline-secondary color-white m-10 p-10 pull-right" style="background:green !important; color:#fff;padding:10px 22px;">Add new inquiry</button>
                        	        <div class="modal fade" id="modal_add_new" tabindex="-1" role="dialog" aria-labelledby="modal_add_new" aria-hidden="true">
                                      <div class="modal-dialog modal-lg" role="document">
                                        {!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!} 
                                        <input type="hidden" name="contact_id" value="{{$contact->id}}" />
                                        <input type="hidden" name="enquery_type" value="new" />
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title pull-left" id="exampleModalLongTitle">Add New Inquiry</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                            </button>
                                            <div class="clearfix"></div>
                                          </div>
                                          <div class="modal-body w-100">
                                            <div class="col-sm-12 p-0">
                                                <div class="col-sm-6" style="border-right: 1px solid #e5e5e5;">
                                                    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Listing Type</label>
                                                        <div class="col-sm-8">
                                                            <select name="listing_type" class="w-100 mb-10">
                                                                <option value="For rent">For rent</option>
                                                                <option value="For Sale">For Sale</option>
                                                                <option value="For New Project" selected="selected">For New Project</option>
                                                            </select>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Drip marketing</label>
                                                        <div class="col-sm-8">
                                                            <select name="drip_marketing">
                                                                    <option value="yes">Yes</option>
                                                                    <option value="no">No</option>
                                                                </select>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Exclusive Status</label>
                                                        <div class="col-sm-8">
                                                            <select name="exclusive_status" class="w-100 mb-10">
                                                                <option value="Exclusive">Exclusive</option>
                                                                <option value="Non- Exclusive" selected="selected">Non- Exclusive</option>
                                                                <option value="Pocket listing">Pocket listing</option>
                                                                <option value="Off Market">Off Market</option>
                                                            </select>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Construction Status</label>
                                                        <div class="col-sm-8">
                                                            <select name="construction_status" class="w-100 mb-10">
                                                                <option value="under construction">under construction</option>
                                                                <option value="ready to move in">ready to move in</option>
                                                                <option value="Sold">Sold</option>
                                                            </select>
                                    				    </div>
                                				    </div>
                                				    
                                				    
                                                    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Country</label>
                                                        <div class="col-sm-8">
                                                            <select name="country_id" onchange="get_state(this.value)" class="w-100 mb-10">
                                    					      <option value="">Select Country</option>
                                    					     <?php $country_id =  (!empty($_COOKIE['country']))? $_COOKIE['country'] : 250; ?>
                                    					      @foreach(get_country() as $country)
                                    					        <option value="{{ $country->id}}" <?php if($country->id ==$country_id || $country->id ==old('country_id')){ echo 'selected'; } ?> > {{$country->name}}</option>
                                    					      @endforeach
                                    					    </select>
                                    				    </div>
                                    				</div>
                                    				<div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">City</label>
                                                        <div class="col-sm-8">
                                                            <?php $state_id = old('state_id'); ?>
                                    					    <select name="state_id" id="state_list" onchange="get_cities(this.value)" class="w-100 mb-10">
                                    					      <option value=""> Select</option>
                                    					      <?php
                                    					      $get_city_data = get_city_d($country_id);?>
                                    					      @foreach($get_city_data as $city)
                                    					        <option value="{{ $city->id}}" <?php if($city->id == $state_id || $city->id == old('state_id')){ echo 'selected'; } ?> > {{$city->name}}</option>
                                    					      @endforeach
                                    					    </select>
                                    					</div>
                                    				</div>
                                    				<div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Community</label>
                                                        <div class="col-sm-8">
                                    					    <select  name="community_id" id="city_list" onchange="get_community(this.value)" class="w-100 mb-10">
                                        					      <option value="">Select</option>
                                        					      <?php
                                        					      $community_id = old('community_id');
                                        					      $get_community_data = get_community_d($state_id);?>
                                    					      @foreach($get_community_data as $community)
                                    					        <option value="{{ $community->id}}" <?php if($community->id == $community_id || $community->id == old('city_id')){ echo 'selected'; } ?> > {{$community->name}}</option>
                                    					      @endforeach
                                        					</select>
                                        				</div>
                                        			</div>
                                        			<div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Sub Community</label>
                                                        <div class="col-sm-8">
                                                            <select name="sub_community_id" id="community_list" onchange="get_sub_community(this.value)" class="w-100 mb-10">
                                        					      <option value="">Select Sub Community</option>
                                        					      <?php 
                                        					      $sub_community_id= old('sub_community_id');
                                        					      $get_sub_community_data = get_sub_community_d($community_id);?>
                                    					      @foreach($get_sub_community_data as $scommunity)
                                    					        <option value="{{ $scommunity->id}}" <?php if($scommunity->id == $sub_community_id || $scommunity->id == old('sub_community_id')){ echo 'selected'; } ?> > {{$scommunity->name}}</option>
                                    					      @endforeach
                                        					</select>
                                        			    </div>
                                        			</div>
                                        			<div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Project</label>
                                                        <div class="col-sm-8">
                            					            <select name="project_id" id="sub_community_list" class="w-100 mb-10">
                                        					      <option value="">Select Project</option>
                                        					      <?php 
                                        					      $project_id = old('project_id');
                                        					      $get_project_data = get_project_d($sub_community_id); ?>
                                    					      @foreach($get_project_data as $pd)
                                    					        <option value="{{ $pd->id}}" <?php if($pd->id == $project_id || $pd->id == old('project_id')){ echo 'selected'; } ?> > {{$pd->name}}</option>
                                    					      @endforeach
                                        					</select>
                                        					<?php $building = old('building'); ?>
                                                            <input type="text" style="<?php 
                                                            if(!empty($building)){ echo 'display:block';}else if(!empty($project_id)){ echo 'display:none';}else{ echo ''; } ?>" id="new_project_name" placeholder="Enter Project Name" value="{{(!empty($building))? $building : old('building')}}" name="building" class="w-100 mb-10">
                                                        </div>
                                                      </div>
                                				</div>
                                				<div class="col-sm-6">
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Price</label>
                                                        <div class="col-sm-8">
                                                            <div class="col-sm-6 pl-0">
                                                            <input type="text" class="w-100 mb-10" name="price_min" value="" placeholder="Min" />
                                                            </div>
                                                            <div class="col-sm-6 p-0">
                                                            <input type="text" class="w-100 mb-10" name="price_max" value="" placeholder="Max" />
                                                            </div>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Bedroom</label>
                                                        <div class="col-sm-8">
                                                            <div class="col-sm-6 pl-0">
                                                            <input type="text" class="w-100 mb-10" name="bedroom_min" value="" placeholder="Min" />
                                                            </div>
                                                            <div class="col-sm-6 p-0">
                                                            <input type="text" class="w-100 mb-10" name="bedroom_max" value="" placeholder="Max" />
                                                            </div>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Contact Source</label>
                                                        <div class="col-sm-8">
                                                            <select class="w-100 mb-10" name="contact_source">
                                                                <option value="">Select</option>
                                                                <option value="Call">Call</option>
                                                                <option value="Email">Email</option>
                                                                <option value="whatsAPP">whatsAPP</option>
                                                            </select>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Lead source</label>
                                                        <div class="col-sm-8">
                                                            <select class="w-100 mb-10" name="lead_source">
                                                                <?php $lead_source = ''; ?>
                                                                <option value="">Select Lead Source</option>
                                                                <option value="Organic search - Luxiador" {{ ($lead_source == 'Organic search - Luxiador')? 'selected' : ''}}>Organic search - Luxiador</option>
                                                                <option value="Luxiador-Chat" {{ ($lead_source == 'Luxiador-Chat')? 'selected' : ''}}>Luxiador-Chat</option>
                                                                <option value="Luxiador-Adwords" {{ ($lead_source == 'Luxiador-Adwords')? 'selected' : ''}}>Luxiador-Adwords </option>
                                                                <option value="Luxiador- Google Local" {{($lead_source == 'Luxiador- Google Local')? 'selected' : ''}}>Luxiador- Google Local</option>
                                                                <option value="Luxiador- EDM" ($lead_source == 'Luxiador- EDM')? 'selected' : ''}}>Luxiador- EDM</option>
                                                                <option value="Newsletter" {{ ($lead_source == 'Newsletter')? 'selected' : ''}}>Newsletter</option>
                                                                <option value="Luxiador- Broucher Download" {{ ($lead_source == 'Luxiador- Broucher Download')? 'selected' : ''}}>Luxiador- Broucher Download</option>
                                                                <option value="Signboard" {{ ($lead_source == 'Signboard')? 'selected' : ''}}>Signboard</option>
                                                                <option value="Word of Mouth" {{ ($lead_source == 'Word of Mouth')? 'selected' : ''}}>Word of Mouth</option>
                                                                <option value="Events & Road Shows" {{ ($lead_source == 'Events & Road Shows')? 'selected' : ''}}>>Events & Road Shows</option>
                                                                <option value="Existing Client" {{ ($lead_source == 'Existing Client')? 'selected' : ''}}>Existing Client</option>
                                                                <option value="Dubizzle" {{ ($lead_source == 'Dubizzle')? 'selected' : ''}}>Dubizzle</option>
                                                                <option value="Propertyfinder.ae" {{ ($lead_source == 'Propertyfinder.ae')? 'selected' : ''}}>Propertyfinder.ae</option>
                                                                <option value="Facebook" {{ ($lead_source == 'Facebook')? 'selected' : ''}}>Facebook</option>
                                                                <option value="Instagram" {{($lead_source == 'Instagram')? 'selected' : ''}}>Instagram</option>
                                                                <option value="YouTube" {{($lead_source == 'YouTube')? 'selected' : ''}}>YouTube</option>
                                                                <option value="Linkendin" {{($lead_source == 'Linkendin')? 'selected' : ''}}>Linkendin</option>
                                                                <option value="Lead Farming" {{ ($lead_source == 'Lead Farming')? 'selected' : ''}}>Lead Farming</option>
                                                                <option value="Personal" {{ ($lead_source == 'Personal')? 'selected' : ''}}>Personal</option>
                                                                <option value="Printed Media" {{ ($lead_source == 'Printed Media')? 'selected' : ''}}>Printed Media</option>
                                                                <option value="JNM Referral" {{ ($lead_source == 'JNM Referral')? 'selected' : ''}}>JNM Referral</option>
                                                            </select>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Select Enquiry Type</label>
                                                        <div class="col-sm-8">
                                                            <select class="w-100 mb-10" name="item_type" id="item_type">
                                                                <option>Select</option>
                                                                <option value="project">Project</option>
                                                                <option value="property">Property</option>
                                                            </select>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100" id="property_item" style="display:none;">
                                                        <label class="col-sm-4 col-form-label p-0">Select Property</label>
                                                        <div class="col-sm-8">
                                                            <select class="w-100 mb-10" name="property_id" id="property_id">
                                                                <option value="0">Select Property</option>
                                                                <?php
                                                                $properties = \App\Models\Properties::where('status', 1)->get();
                                                                if(!empty($properties)){
                                                                    foreach($properties as $project){
                                                                        $building ='';
                                                                        if(!empty($project->building)){ $building = ' (Building : '.$project->building.')';}
                                                                        echo '<option value="'.$project->id.'">'.$project->property_name.' '.$building.' (ID:'.$project->id.')</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100" id="project_item" style="display:none;">
                                                        <label class="col-sm-4 col-form-label p-0">Select Project</label>
                                                        <div class="col-sm-8">
                                                            <select class="w-100 mb-10" name="project_item_id" id="project_id">
                                                                <option value="0">Select Project</option>
                                                                <?php
                                                                $projects = \App\Models\Projects::where('status', 1)->get();
                                                                if(!empty($projects)){
                                                                    foreach($projects as $project){
                                                                        $building ='';
                                                                        if(!empty($project->BuildingName)){ $building = ' (Building : '.$project->BuildingName.')';}
                                                                        echo '<option value="'.$project->id.'">'.$project->ProjectName.' '.$building.' (ID:'.$project->id.')</option>';
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">property Image</label>
                                                        <div class="col-sm-8">
                                                            <input type="file" name="property_image" />
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Comment</label>
                                                        <div class="col-sm-8">
                                                            <textarea rows="4" class="w-100 mb-10" name="message" placeholder="Comment"></textarea>
                                    				    </div>
                                				    </div>
                                				    <div class="form-group w-100">
                                                        <label class="col-sm-4 col-form-label p-0">Contact date</label>
                                                        <div class="col-sm-8">
                                                            <input type="date" class="w-100 mb-10" name="contact_date" placeholder="Contact date" />
                                    				    </div>
                                				    </div>
                                				</div>
                                			</div>
                                          </div>
                                          <div class="clearfix"></div>
                                          <div class="modal-footer">
                                            <button type="submit" class="btn btn-info">Save</button>
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                          </div>
                                        </div>
                                        </form>
                                      </div>
                                    </div>
                        	       @endif
                        	    </div>
                        	    <div class="clearfix"></div>
                        	    @if(!empty($contact->id))
                        	    <div class="col-sm-12 p-0 text-center mt-20">
                        	        <button data-toggle="modal" data-target="#modal_email_to_client" class="btn btn-outline-secondary color-white m-10 p-10 w-100">Email to Client</button>
                        	        <div class="modal fade" id="modal_email_to_client" tabindex="-1" role="dialog" aria-labelledby="modal_email_to_client" aria-hidden="true">
                                      <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title pull-left">Email To Client</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                            </button>
                                            <div class="clearfix"></div>
                                          </div>
                                          <div class="modal-body w-100 p-0">
                                            <div class="col-sm-12 p-0">
                                                <textarea id="editor1" name="description" class="form-control"></textarea>
                                            </div>
                                          </div>
                                          <div class="clearfix"></div>
                                          <div class="modal-footer">
                                              <button type="button" id="emailtoclient" class="btn btn-info">Send</button>
                                            <button type="button" id="close_email_to_client" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                          </div>
                                        </div>
                                      </div>
                                    </div>     
                        	    </div>
                        	    @endif
                        	</div>
                    	</div>
                    	@if(!empty($contact->id))
<div class="border p-10 white_bg pt-20 mt-20">
<p><strong>Contact details</strong></p>
<div class="col-sm-12 p-0">
<div class="col-sm-6 p-0">
<div class="form-group w-100">
<label class="col-sm-4 col-form-label p-0">Mobile Verified</label>
<div class="col-sm-8">
<select class="w-100 mb-10" id="mobile_verified">
<option value="">Select</option>
<option value="Yes" <?php if(!empty($contact->mobile_verified)){ echo ($contact->mobile_verified == 'Yes')? 'selected' : ''; } ?>>Yes</option>
<option value="No" <?php if(!empty($contact->mobile_verified)){ echo ($contact->mobile_verified == 'No')? 'selected' : ''; } ?>>No</option>
</select>
</div>
</div>
</div>
<div class="col-sm-6 p-0">
<div class="form-group w-100">
<label class="col-sm-4 col-form-label p-0">email Verified</label>
<div class="col-sm-8">
<select class="w-100 mb-10" id="email_verified">
<option value="">Select</option>
<option value="Yes" <?php if(!empty($contact->email_verified)){ echo ($contact->email_verified == 'Yes')? 'selected' : ''; } ?>>Yes</option>
<option value="No" <?php if(!empty($contact->email_verified)){ echo ($contact->email_verified == 'No')? 'selected' : ''; } ?>>No</option>
<option value="Bounced Back" <?php if(!empty($contact->email_verified)){ echo ($contact->email_verified == 'Bounced Back')? 'selected' : ''; } ?>>Bounced Back</option>
<option value="Invalids Email" <?php if(!empty($contact->email_verified)){ echo ($contact->email_verified == 'Invalids Email')? 'selected' : ''; } ?>>Invalids Email</option>
<option value="Unsubcribed" <?php if(!empty($contact->email_verified)){ echo ($contact->email_verified == 'Unsubcribed')? 'selected' : ''; } ?>>Unsubcribed</option>
</select>
</div>
</div>
</div>
</div>
                            
                            <div class="pb-20">
                                <?php 
                                $phone = array(); 
                                $email = array();
                                $property = array();
                                if(!empty($contact->property_id)){
                                    if(!empty($contact->item_type)){
                                        $property[$contact->property_id] = array('type'=>$contact->item_type, 'contact_date'=>$contact->contact_date, 'create_date'=>$contact->created_at, 'updated_at'=>$contact->updated_at,
                                        'source_type'=>$contact->type, 'source'=>$contact->	source, 'property_id'=>(!empty($contact->property_id))? $contact->property_id : 0);
                                    }
                                }
                                if(!empty($contact->phone)){
                                    
                                    $pp_ids = $contact->phone;
                                    $p_ids = array();
                                    if (strpos($pp_ids, ',') !== false) {
                                        $p_ids = explode(",",$pp_ids);
                                    }else{
                                       $p_ids[] = $pp_ids; 
                                    }
                                    
                                    foreach($p_ids as $p_id){
                                        $phone[] = $p_id;
                                    }
                                    
                                }
                                if(!empty($contact->email)){
                                    $pp_ids = $contact->email;
                                    $p_ids = array();
                                    if (strpos($pp_ids, ',') !== false) {
                                        $p_ids = explode(",",$pp_ids);
                                    }else{
                                       $p_ids[] = $pp_ids; 
                                    }
                                    
                                    foreach($p_ids as $p_id){
                                        $email[] = $p_id;
                                    }
                                }
                                
                                $i = 1;
                                if(!empty($enquiry)){
                                    foreach($enquiry as $enq){
                                    if(!empty($enq->phone)){
                                        $phone[] =   $enq->phone;
                                    }
                                    if(!empty($enq->email)){
                                        $email[] =   $enq->email;
                                    }
                                    if(!empty($enq->property_id)){
                                            $property[$enq->property_id] = array('type'=>$enq->item_type, 'contact_date'=>$enq->contact_date, 'create_date'=>$enq->created_at, 'updated_at'=>$contact->updated_at, 
                                            'id'=>$enq->id, 'source_type'=>$enq->type, 'source'=>$enq->	source, 'property_id'=>(!empty($contact->property_id))? $contact->property_id : 0);
                                    }
                                    $i++;
                                }
                                }
                                $phone = array_unique($phone);
                                $email = array_unique($email);
                                ?>
                            @if(!empty($phone))
                                @php $p = 1; @endphp
                                @foreach($phone as $ph)
                                    @if(!empty($ph))
<ul class="list-inline">
<li class="li_col1">
@if($p == 1)
<button class="btn btn-color bg-green-dark"><i class="fa fa-mobile" aria-hidden="true"></i></button>
<a href="https://wa.me/{{$ph}}" target="_blank"><button class="btn btn-color bg-green-think"><i class="fa fa-whatsapp" aria-hidden="true"></i></button></a>
@else
<button class="btn btn-color bg-blue-think"><i class="fa fa-phone" aria-hidden="true"></i></button>
@endif
</li>
<li class="li_col2"><a href="tel:{{$ph}}">{{$ph}}</a><br />
&nbsp;</li>
<li class="ok_icon"><i class="fa fa-check" aria-hidden="true"></i></li>
</ul> 
                                    @endif
                                    @php $p++; @endphp
                                @endforeach
                            @endif
                            
                            @if(!empty($email))
                                @foreach($email as $em)
                                    @if(!empty($em))
                                    <ul class="list-inline">
                                        <li class="li_col1"><button class="btn btn-color bg-red-think"><i class="fa fa-envelope-o" aria-hidden="true"></i></button></li>
                                        <li class="li_col2"><a href="mailto:{{$contact->email}}">{{$em}}</a><br />&nbsp;</li>
                                        <li class="ok_icon"><i class="fa fa-check" aria-hidden="true"></i></li>
                                    </ul>
                                    @endif
                                @endforeach
                            @endif
                        	</div>
                    	</div>
                    	<div class="border p-10 white_bg pt-20 mt-20">
                    	    <p>
                        	    <strong>Activity</strong>
                        	</p>
                        	<div class="form-group w-100">
                                <label class="col-sm-4 col-form-label p-0">Contact type</label>
                                <div class="col-sm-8">
                                    <select class="w-100 mb-10 p-10" id="contact_type">
                                        <option value="">Select Contact Type</option>
                                        <option value="Tenant" <?php if(!empty($contact->contact_type)){ echo ($contact->contact_type == 'Tenant')? 'selected' : ''; } ?>>Tenant</option>
                                        <option value="Landlord" <?php if(!empty($contact->contact_type)){ echo ($contact->contact_type == 'Landlord')? 'selected' : ''; } ?>>Landlord</option>
                                        <option value="Buyer" <?php if(!empty($contact->contact_type)){ echo ($contact->contact_type == 'Buyer')? 'selected' : ''; } ?>>Buyer</option>
                                        <option value="Seller" <?php if(!empty($contact->contact_type)){ echo ($contact->contact_type == 'Seller')? 'selected' : ''; } ?>>Seller</option>
                                        
                                        <option value="Developer" <?php if(!empty($contact->contact_type)){ echo ($contact->contact_type == 'Developer')? 'selected' : ''; } ?>>Developer</option>
                                        <option value="Job seeker" <?php if(!empty($contact->contact_type)){ echo ($contact->contact_type == 'Job seeker')? 'selected' : ''; } ?>>Job seeker</option>
                                        <option value="Tele marketing" <?php if(!empty($contact->contact_type)){ echo ($contact->contact_type == 'Tele marketing')? 'selected' : ''; } ?>>Tele marketing</option>
              					    </select>
            				    </div>
        				    </div>
        				    <div class="form-group w-100">
                                <label class="col-sm-4 col-form-label p-0">Agent Activity</label>
                                <div class="col-sm-8">
                                    <select class="w-100 mb-10 p-10" id="agent_activity">
                                        <option value="">Select Activity</option>
                                        <option value="Organic search - Luxiador" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Organic search - Luxiador')? 'selected' : ''; } ?>>Organic search - Luxiador</option>
                                        <option value="Luxiador-Chat" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Luxiador-Chat')? 'selected' : ''; } ?>>Luxiador-Chat</option>
                                        <option value="Luxiador-Adwords" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Luxiador-Adwords')? 'selected' : ''; } ?>>Luxiador-Adwords </option>
                                        <option value="Luxiador- Google Local" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Luxiador- Google Local')? 'selected' : ''; } ?>>Luxiador- Google Local</option>
                                        <option value="Luxiador- EDM" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Luxiador- EDM')? 'selected' : ''; } ?>>Luxiador- EDM</option>
                                        <option value="Newsletter" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Newsletter')? 'selected' : ''; } ?>>Newsletter</option>
                                        <option value="Luxiador- Broucher Download" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Luxiador- Broucher Download')? 'selected' : ''; } ?>>Luxiador- Broucher Download</option>
                                        <option value="Signboard" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Signboard')? 'selected' : ''; } ?>>Signboard</option>
                                        <option value="Word of Mouth" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Word of Mouth')? 'selected' : ''; } ?>>Word of Mouth</option>
                                        <option value="Events & Road Shows" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Events & Road Shows')? 'selected' : ''; } ?>>Events & Road Shows</option>
                                        <option value="Existing Client" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Existing Client')? 'selected' : ''; } ?>>Existing Client</option>
                                        <option value="Dubizzle" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Dubizzle')? 'selected' : ''; } ?>>Dubizzle</option>
                                        <option value="Propertyfinder.ae" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Propertyfinder.ae')? 'selected' : ''; } ?>>Propertyfinder.ae</option>
                                        <option value="Facebook" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Facebook')? 'selected' : ''; } ?>>Facebook</option>
                                        <option value="Instagram" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Instagram')? 'selected' : ''; } ?>>Instagram</option>
                                        <option value="YouTube" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'YouTube')? 'selected' : ''; } ?>>YouTube</option>
                                        <option value="Linkendin" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Linkendin')? 'selected' : ''; } ?>>Linkendin</option>
                                        <option value="Lead Farming" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Lead Farming')? 'selected' : ''; } ?>>Lead Farming</option>
                                        <option value="Personal" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Personal')? 'selected' : ''; } ?>>Personal</option>
                                        <option value="Printed Media" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'Printed Media')? 'selected' : ''; } ?>>Printed Media</option>
                                        <option value="JNM Referral" <?php if(!empty($contact->agent_activity)){ echo ($contact->agent_activity == 'JNM Referral')? 'selected' : ''; } ?>>JNM Referral</option>
              					    </select>
            				    </div>
        				    </div>
                        	<div class="form-group w-100">
                                <label class="col-sm-4 col-form-label p-0">Admin Activity</label>
                                <div class="col-sm-8">
                                    <select class="w-100 mb-10 p-10" id="admin_activity">
                                        <option value="">Select Activity</option>
                                        <option value="Agent did not respond" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Agent did not respond')? 'selected' : ''; } ?>>Agent did not respond </option>
                                        <option value="Agent said he will call back" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Agent said he will call back')? 'selected' : ''; } ?>>Agent said he will call back</option>
                                        <option value="Budget low" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Budget low')? 'selected' : ''; } ?>>Budget low</option>
                                        <option value="Call Connected to Agent" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Call Connected to Agent')? 'selected' : ''; } ?>>Call Connected to Agent</option>
                                        <option value="Client asked for call back from Agent" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Client asked for call back from Agent')? 'selected' : ''; } ?>>Client asked for call back from Agent</option>
                                        <option value="Client did not respond due to Time Difference" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Client did not respond due to Time Difference')? 'selected' : ''; } ?>>Client didn't respond due to Time Difference</option>
                                        <option value="Client did not respond" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Client did not respond')? 'selected' : ''; } ?>>Client did not respond</option>
                                        <option value="Client in Contact with Agent" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Client in Contact with Agent')? 'selected' : ''; } ?>>Client in Contact with Agent</option>
                                        <option value="Client Not contactable" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Client Not contactable')? 'selected' : ''; } ?>>Client Not contactable</option>
                                        <option value="Client wants to be contacted via Email" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Client wants to be contacted via Email')? 'selected' : ''; } ?>>Client wants to be contacted via Email </option>
                                        <option value="Client wants to be contacted via Whatsapp" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Client wants to be contacted via Whatsapp')? 'selected' : ''; } ?>>Client wants to be contacted via Whatsapp</option>
                                        <option value="Duplicate Enquiry" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Duplicate Enquiry')? 'selected' : ''; } ?>>Duplicate Enquiry</option>
                                        <option value="Incorrect Email" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Incorrect Email')? 'selected' : ''; } ?>>Incorrect Email</option>
                                        <option value="Incorrect mobile" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Incorrect mobile')? 'selected' : ''; } ?>>Incorrect mobile</option>
                                        <option value="Incorrect mobile & Email" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Incorrect mobile & Email')? 'selected' : ''; } ?>>Incorrect mobile & Email</option>
                                        <option value="Invalid lead" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Invalid lead')? 'selected' : ''; } ?>>Invalid lead</option>
                                        <option value="Job Seeker" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Job Seeker')? 'selected' : ''; } ?>>Job Seeker</option>
                                        <option value="Real Estate Brokers" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Real Estate Brokers')? 'selected' : ''; } ?>>Real Estate Brokers</option>
                                        <option value="Telemarketing" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Telemarketing')? 'selected' : ''; } ?>>Telemarketing</option>
                                        <option value="Bad customer service / Customer Complaint" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Bad customer service / Customer Complaint')? 'selected' : ''; } ?>>Bad customer service / Customer Complaint</option>
                                        <option value="Not contacted - Found a suitable property" <?php if(!empty($contact->admin_activity)){ echo ($contact->admin_activity == 'Not contacted - Found a suitable property')? 'selected' : ''; } ?>>Not contacted - Found a suitable property</option>

              					    </select>
            				    </div>
        				    </div>
                    	</div>
                    	<div class="border p-10 white_bg pt-20 mt-20">
                            <p>
                        	    <strong>Profile Activity</strong>
                        	</p>
                        	<div class="pb-20">
                            <div class="col-sm-4 text-center"><h2>{{(!empty($enquiry))? count($enquiry) : '0'}}</h2><span>ENQUIRIES</span></div>
                            <div class="col-sm-4 text-center"><h2>0</h2><span>UPDATES</span></div>
                            <div class="col-sm-4 text-center"><h2>0</h2><span>TRANSACTIONS</span></div>
                            </div>
                    	</div>
                    	<div class="border p-10 white_bg pt-20 mt-20">
                            <p>
                        	    <strong>Priority</strong>
                        	</p>
                        	<div class="col-sm-12 pb-20">
                        	    <div data-toggle="buttons" class="col-sm-12 btn-group btn-group-toggle">
                                  <label class="btn col-sm-4 @if(!empty($contact->priority)) {{($contact->priority == 'high')? 'active' : ''}} @endif">
                                    <input type="radio" name="priority" value="high" class="toggle_click_blue priority"> High
                                  </label>
                                  <label class="btn col-sm-4 @if(!empty($contact->priority)) {{($contact->priority == 'medium')? 'active' : ''}} @endif">
                                    <input type="radio" name="priority" value="medium" class="toggle_click_blue priority"> Medium
                                  </label>
                                  <label class="btn col-sm-4 @if(!empty($contact->priority)) {{($contact->priority == 'low')? 'active' : ''}} @endif">
                                    <input type="radio" name="priority" value="low" class="toggle_click_blue priority"> Low
                                  </label>
                                </div>
                        	</div>
                    	</div>
                    	@endif
                    </div>
                    <div class="col-md-6 pl-0">
                        @if(!empty($contact->id))
                        <div class="border p-10 white_bg black_blue">
                            <div class="w-100 border-bottom">
                            	<div class="col-sm-1 p-0"><img class="img-responsive img-circle" src="https://www.luxiador.com/public/upload/no-image.png" style="height: 40px;"></div>
                                <div class="col-sm-11 pr-0">
                                    <input type="hidden" name="pro_id" id="pro_id" value="{{ (!empty($contact->id))? Crypt::encryptString($contact->id) : '' }}" />
                                    <textarea name="comment" class="w-100 no-design" id="comment_content" placeholder="What's happening?"></textarea>
                                    <button id="post_comments" class="btn btn-outline-secondary pull-right blue_btn">Post Comments</button>
                                </div>
                            </div>
                            <div id="comment_msg_contaion"></div>
                            <div id="comments_content" class="w-100">
                                <?php
                                if(!empty($contact->id)){
                                    $comments = \App\Models\Lead_comments::where('p_id', $contact->id)->orderBy('id', 'DESC')->get();
                                    foreach($comments as $c){ 
                                        $cu = \App\Models\User::where('id', $c->send_by)->first();
                                        $u_img =(!empty($cu->image_icon))? 'public/upload/members/'.$cu->image_icon.'-s.jpg' : 'public/upload/no-image.png';
                                    ?>
                                    <div class="col-sm-12 p-0 border-bottom">
                                        <div class="col-sm-12 pt-10 p-0">
                                            <div class="col-sm-1 p-0">
                                                <img class="img-responsive img-circle" src="{{ URL::to('/').'/'.$u_img }}" style="height: 40px;" />
                                            </div>
                                            <div class="col-sm-11 pr-0">
                                                <div class="col-sm-10 p-0">
                                                    <a href="#" style="" class="disc_user p-0">{{$c->full_name}}</a>
                                                    <p>{{ date("M d", strtotime($c->send_date)) }} has commented</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="clearfix"></div>
                                        <div class="col-sm-11 pull-right pr-0 mb-20">
                                            <p>{{ $c->comment }}</p>
                                        </div>
                                    </div>
                                   <?php 
                                    } 
                                }
                               ?>
                            </div>
                    	</div>
                    	@endif
                    </div>
                </div>
            @if(!empty($contact->id))
            <div class="col-md-12 mt-20 mb-20">
                <div class="border p-10 white_bg black_border">
                    <div class="w-100 border-bottom mb-20">
                        <strong>Inquiry details</strong>
                    </div>
                    <table id="data-table" class="table table-striped table-hover dt-responsive" cellspacing="0" width="100%">
                        <thead>
            	            <tr>
            	                <th>Image</th>
            	                <th>Property name</th>
            	                <th>Community</th>
            	                <th>Price</th>
            	                <th>Sq ft || Bedroom</th>
            	                <th>Date</th>
            	                <th>Contact Date</th>
            	                <th>Listing type</th>
            	                <th>Last updated</th>
            	                <th>Status</th>
            	                <th>Source</th>
            	                <th>User</th>
            	                <th>Comments</th>
            	            </tr>
                        </thead>
                        <tbody>
						@if(!empty($property))
                            @foreach($property as $k=>$v)
                            <?php
                            $enq_msgs = \App\Models\Enquire::where('property_id', $k)->get();
                            $property_name = '';
                            $title = '';
                            $uid ='';
                            $img = '<img class="img-responsive" src="'. URL::asset('public/upload/gallery/default_property.gif') .'" />';
                            if($v['type'] =='project'){
                                $item = \App\Models\Projects::where('id', $k)->first();
                                if(!empty($item->agent_id)){ $uid = $item->agent_id; }
                                if(!empty($item->user_id)){ $uid = $item->user_id; }
                                
                                $title = (!empty($item->ProjectName))? $item->ProjectName : '';
                                if(!empty($item->featured_image)){
                                    $img = '<img class="img-responsive" src="'. url('/').'/public/upload/projects/'. $item->featured_image .'" />';
                                }
                            }
                            if($v['type'] =='property'){
                                $item = \App\Models\Properties::where('id', $k)->first();
                                if(!empty($item->agent_id)){ $uid = $item->agent_id; }
                                if(!empty($item->user_id)){ $uid = $item->user_id; }
                                $title = (!empty($item->property_name))? $item->property_name : '';
                                if(!empty($item->featured_image)){
                                    $img = '<img class="img-responsive" src="'. url('/').'/public/upload/properties/'. $item->featured_image .'" />';
                                }
                            }
                            $agent= getUserInfo($uid);
                            ?>
                            <tr>
                                <td><?php echo $img; ?></td>
                                <td>
                                    <?php
                                    if(!empty($item->sub_community_id)){
                    				    $gpd = get_project_data($item->sub_community_id);
                    				    $property_name = (!empty($gpd->name))? $gpd->name : '';
                    				}
                    				?>
                    				{{($property_name != '')? $property_name : $title }}
                                </td>
                                <td>
                                    <?php
                                    if(!empty($item->community_id)){
                    				    $gpd = get_community_data($item->city_id);
                    				    echo (!empty($gpd->name))? $gpd->name : '';
                    				}
                    				?>
                                </td>
                                <td>
                                    <?php 
                                        $curr_id = (!empty($item->currency_id))? get_currency_id($item->currency_id) : ''; 
                                    ?>
				                    {{(!empty($curr_id->code))? $curr_id->code : ''}} {{ (!empty($item->price))? $item->price : ''}}
				                </td>
                                <td>
                                    @if(!empty($item->area))
                                    {{$item->area}} <?php $asize_id = get_area_size_id($item->area_size); ?>{{(!empty($asize_id->name))? $asize_id->name : '' }}
                                    @endif
                                </td>
                                <td>{{date("d F Y", strtotime($v['create_date']))}}</td>
                                <td>{{(!empty($v['contact_date']))? $v['contact_date'] : ''}}</td>
                                <td>
                                    <?php
                                    $ltype = '';
                                    if(!empty($item->listing_type)){
                				        if($item->listing_type =='Rental'){
                				            $ltype = 'For Rent';
                				        }
                				        if($item->listing_type =='Resale'){
                				            $ltype = 'For Sale';
                				        }
                				        if($item->listing_type =='Off plan'){
                				            $ltype = 'New Developments';
                				        }
                				    }
                                    ?>
                                    {{$ltype}}
                                </td>
                                <td>{{date("d F Y", strtotime($v['updated_at']))}}</td>
                                <td>
                                    <select name="status">
                                        <option value="Not Yet Contacted">Not Yet Contacted</option>
                                        <option value="Not Contactable">Not Contactable</option>
                                        <option value="Searching">Searching</option>
                                        <option value="Viewing">Viewing</option>
                                        <option value="Under Offer">Under Offer</option>
                                        <option value="Transacted">Transacted</option>
                                    </select>
                                </td>
                                <td>
                                    <?php
                                    if(!empty($v['source_type'])){
                                        $st = $v['source_type'];
                                        if($st == 'enquire'){
                                            $txt = 'Enquiring this Property';
                                        }
                                        if($st == 'download_broucher'){
                                            $txt = 'downloading this Property Brouchers';
                                        }
                                    }else{
                                        $txt = $v['source_type'];
                                    }
                                    ?>
                                    {{$txt}}
                                </td>
                                <td>
                                    <?php if(!empty($agent->image_icon)){ $agent_img = 'members/'.$agent->image_icon.'-s.jpg'; }else{ $agent_img = 'no-image.png'; } ?>
                <div class="col-sm-2 p-0"><img class="img-responsive img-circle" src="{{ url('/')}}/public/upload/{{$agent_img}}" /></div>
                <div class="col-sm-10 p-0">
                    <span class="w-100">{{(!empty($agent->full_name))? $agent->full_name: ''}}</span>
                    <span class="w-100">{{(!empty($agent->mobile_phone))? $agent->mobile_phone: ''}}</span>
                    <a data-toggle="tooltip" data-placement="top" title="{{(!empty($agent->email))? $agent->email : ''}}" href="mailto:{{(!empty($agent->email))? $agent->email : ''}}">{{(!empty($agent->email))? $agent->email :''}}</a>
                    <span class="pt-10 w-100">RERA Brn. {{(!empty($agent->rera_brn))? $agent->rera_brn : ''}}</span>
                </div>
                                </td>
                                <td>
                                    <button data-toggle="modal" data-target="#modal_{{$k}}" class="btn btn-outline-secondary color-white pull-left">View Comments</button>
                                    <div class="modal fade" id="modal_{{$k}}" tabindex="-1" role="dialog" aria-labelledby="modal_{{$k}}_Title" aria-hidden="true">
                                      <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title pull-left" id="exampleModalLongTitle">{{$contact->name}}</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                            </button>
                                            <div class="clearfix"></div>
                                          </div>
                                          <div class="modal-body">
                                            <div class="col-sm-12 p-0 border-bottom">
                                                <div class="col-sm-12 pt-10 p-0">
                                                    <div class="col-sm-1 p-0">
                                                        <img class="img-responsive img-circle" src="https://www.luxiador.com/public/upload/no-image.png" style="height: 40px;">
                                                    </div>
                                                    <div class="col-sm-11 pr-0">
                                                        <div class="col-sm-10 p-0">
                                                            <a href="#" style="" class="disc_user p-0"></a>
                                                            <p>{{ date("M d", strtotime($contact->created_at)) }} {{$contact->name}} has commented</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="clearfix"></div>
                                                <div class="col-sm-11 pull-right pr-0 mb-20">
                                                    <p><?php echo $contact->message; ?></p>
                                                </div>
                                            </div>
                                            @foreach($enq_msgs as $enq_msg)
                                            <div class="col-sm-12 p-0 border-bottom">
                                                <div class="col-sm-12 pt-10 p-0">
                                                    <div class="col-sm-1 p-0">
                                                        <img class="img-responsive img-circle" src="https://www.luxiador.com/public/upload/no-image.png" style="height: 40px;">
                                                    </div>
                                                    <div class="col-sm-11 pr-0">
                                                        <div class="col-sm-10 p-0">
                                                            <a href="#" style="" class="disc_user p-0"></a>
                                                            <p>{{ date("M d", strtotime($enq_msg->created_at)) }} {{$enq_msg->name}} has commented</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="clearfix"></div>
                                                <div class="col-sm-11 pull-right pr-0 mb-20">
                                                    <p><?php echo $enq_msg->message; ?></p>
                                                </div>
                                            </div>
                                            @endforeach
                                          </div>
                                          <div class="modal-footer" style="border-top: 0px;">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
							@endif
                            <?php 
							//->orWhere('type', 'manual_enquiry')
							$enqs = \App\Models\Enquire::where('contact_id', $contact->id)->get(); ?>
                            @foreach($enqs as $en)
                            <tr>
                                <td>
                                <?php 
                                $img_url = url('/').'/public/upload/no-image.png';
                                if(!empty($en->property_image)){
                                    $img_url = url('/').'/public/upload/enquery/'. $en->property_image;
                                }
                                ?>
                                <img class="img-responsive" src="{{$img_url}}" />
                                </td>
                                <td>
                                    <?php
                                    $building = '';
                                    $property_name ='';
                                    if(!empty($en->building)){ $building = $en->building; }
                                    if(!empty($en->project_id)){
                    				    $gpd = get_project_data($en->project_id);
                    				    $property_name = (!empty($gpd->name))? $gpd->name : $building;
                    				}
                    				?>
                    				{{$property_name }}
                                </td>
                                <td>
                                    <?php
                                    if(!empty($en->community_id)){
                    				    $gpd = get_community_data($en->state_id);
                    				    $gcd = get_sub_community_d($en->community_id);
                    				    $gcdn = (!empty($gcd->name))? ' > '.$gcd->name : '';
                    				    echo (!empty($gpd->name))? $gpd->name.''.$gcdn : '';
                    				}
                    				?>
                                </td>
                                <td>MIN - {{ (!empty($en->price_min))? $en->price_min : 'XX'}} To Max - {{ (!empty($en->price_max))? $en->price_max : 'XX'}}</td>
                                <td>Bedroom - {{ (!empty($en->bedroom_min))? $en->bedroom_min : 'XX'}} To Bedroom - {{ (!empty($en->bedroom_max))? $en->bedroom_max : 'XX'}}</td>
                                <td>{{date("d F Y", strtotime($en->created_at))}}</td>
                                <td>{{(!empty($en->contact_date))? $en->contact_date : ''}}</td>
                                <td>
                                    <?php
                                    $ltype = '';
                                    if(!empty($en->listing_type)){
                				        if($en->listing_type =='Rental'){
                				            $ltype = 'For Rent';
                				        }
                				        if($en->listing_type =='Resale'){
                				            $ltype = 'For Sale';
                				        }
                				        if($en->listing_type =='Off plan'){
                				            $ltype = 'New Developments';
                				        }
                				    }
                                    ?>
                                    {{$ltype}}
                                </td>
                                <td>{{date("d F Y", strtotime($en->updated_at))}}</td>
                                <td>{{ (!empty($en->construction_status))? $en->construction_status : ''}}</td>
                                <td>{{ (!empty($en->lead_source))? $en->lead_source : ''}}</td>
                                <td>
                                    @if(!empty($en->agent_id))
                                    <?php if(!empty($agent->image_icon)){ $agent_img = 'members/'.$agent->image_icon.'-s.jpg'; }else{ $agent_img = 'no-image.png'; } ?>
                                    <div class="col-sm-2 p-0"><img class="img-responsive img-circle" src="{{ url('/')}}/public/upload/{{$agent_img}}" /></div>
                                    <div class="col-sm-10 p-0">
                                        <span class="w-100">{{(!empty($agent->full_name))? $agent->full_name: ''}}</span>
                                        <span class="w-100">{{(!empty($agent->mobile_phone))? $agent->mobile_phone: ''}}</span>
                                        <a data-toggle="tooltip" data-placement="top" title="{{(!empty($agent->email))? $agent->email : ''}}" href="mailto:{{(!empty($agent->email))? $agent->email : ''}}">{{(!empty($agent->email))? $agent->email :''}}</a>
                                        <span class="pt-10 w-100">RERA Brn. {{(!empty($agent->rera_brn))? $agent->rera_brn : ''}}</span>
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    <button data-toggle="modal" data-target="#modal_{{$en->id}}" class="btn btn-outline-secondary color-white pull-left">View Comments</button>
                                    <div class="modal fade" id="modal_{{$en->id}}" tabindex="-1" role="dialog" aria-labelledby="modal_{{$en->id}}_Title" aria-hidden="true">
                                      <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title pull-left" id="exampleModalLongTitle">{{$property_name}} Comment</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                            </button>
                                            <div class="clearfix"></div>
                                          </div>
                                          <div class="modal-body">
                                            <div class="col-sm-12 p-0 border-bottom">
                                                <div class="col-sm-12 pt-10 p-0">
                                                    <div class="col-sm-1 p-0">
                                                        <img class="img-responsive img-circle" src="https://www.luxiador.com/public/upload/no-image.png" style="height: 40px;">
                                                    </div>
                                                    <div class="col-sm-11 pr-0">
                                                        <div class="col-sm-10 p-0">
                                                            <a href="#" style="" class="disc_user p-0"></a>
                                                            <p>at {{ date("M d", strtotime($en->created_at)) }} has been commented</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="clearfix"></div>
                                                <div class="col-sm-11 pull-right pr-0 mb-20">
                                                    <p><?php echo $en->message; ?></p>
                                                </div>
                                            </div>
                                          </div>
                                          <div class="modal-footer" style="border-top: 0px;">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif       
            </div>
	    </div>
	</div>
</div>
<script src="//cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<script>
	CKEDITOR.replace( 'editor1' );
	$(document).ready(function(){
	  $("#filter_table_data").on("keyup", function() {
		var value = $(this).val().toLowerCase();
		$("#property_table tbody tr ").filter(function() {
		  $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
		});
	  });
	  $("#post_comments").on('click', function(e){
			var comment_content = $('#comment_content').val();
			var pro_id = $('#pro_id').val();
			$.ajax({
			   type:'POST',
			   url:'{{ url('/')}}/admin/lead_comment',
			   data:{
				   "comment" : comment_content,
				   "pro_id" : pro_id,
				   "_token": "{!! csrf_token() !!}"
				   },
				beforeSend: function(){
				 $("#loading_overlay").css("display", "block");
				},
			   success:function(res) {
				   console.log(res.msg);
				   $('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
				  $('#comments_content').prepend(res.html);
				  $('#comment_content').val('');
				 $("#loading_overlay").css("display", "none");
			   }
			});
		});
	});
</script>
<script>
    //change status
    function change_status(pid, status,type){
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/update_status',
               data:{
                   "pid" : pid,
                   "status" : status,
                   "type"   : type,
                   "_token": "{!! csrf_token() !!}"
                   },
               success:function(res){
                  location.reload();
               }
            });
    }
    $('#add_mobile').on('click', function(e){
        var index, index_add;
        index = $('#index_mob_count').val();
        if(index !== null && index !== '') {
            index_add = ((parseInt(index)) + 1);
            index = parseInt(index);
        }else{
            index = 1;
        }
        var html ='<input type="text" class="w-100 mb-10" placeholder="Mobile" name="phone[]">';
        $('#mobile_container').append(html);
        $('#index_mob_count').val(index_add);
    });
    $('#add_email').on('click', function(e){
        var index, index_add;
        index = $('#index_email_count').val();
        if(index !== null && index !== '') {
            index_add = ((parseInt(index)) + 1);
            index = parseInt(index);
        }else{
            index = 1;
        }
        var html ='<input type="text" class="w-100 mb-10" placeholder="Email" name="email[]">';
        $('#email_container').append(html);
        $('#index_email_count').val(index_add);
    });
</script>
<script>
	$(document).ready(function(){
		$('#emailtoclient').on('click', function(e){
			var comment_content = CKEDITOR.instances.editor1.getData();
			$.ajax({
			   type:'POST',
			   url:'{{ url('/')}}/admin/email_to_client',
			   data:{
				   "comment" : comment_content,
				   "email" : '{{(!empty($contact->email))? $contact->email : ''}}',
				   "name" : '{{(!empty($contact->name))? $contact->name : ''}}',
				   "_token": "{!! csrf_token() !!}"
				   },
				beforeSend: function(){
				 $("#loading_overlay").css("display", "block");
				},
			   success:function(res) {
				   //alert(res);
				   $('#close_email_to_client').trigger('click');
			   }
			});
		});
		$(".btn-group-toggle label").on('click', function(){
			setTimeout(function(){
				var card_type = $("input[name=priority]:checked").val();
				var pro_id = $('#pro_id').val();
				$.ajax({
				   type:'POST',
				   url:'{{ url('/')}}/admin/update_priority',
				   data:{
					   "id" : pro_id,
					   "column" : 'priority',
					   "value" : card_type,
					   "_token": "{!! csrf_token() !!}"
					   },
					beforeSend: function(){
					 $("#loading_overlay").css("display", "block");
					},
				   success:function(res) {
					   //alert(res);
				   }
				});
			}, 500);
			
		});
		$('#contact_type').on('change', function() {
			var value = this.value;
			var pro_id = $('#pro_id').val();
				$.ajax({
				   type:'POST',
				   url:'{{ url('/')}}/admin/update_priority',
				   data:{
					   "id" : pro_id,
					   "column" : 'contact_type',
					   "value" : value,
					   "_token": "{!! csrf_token() !!}"
					   },
					beforeSend: function(){
					 $("#loading_overlay").css("display", "block");
					},
				   success:function(res) {
						$('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
						$('#comments_content').prepend(res.html);
				   }
				});
			
		});
		$('#agent_activity').on('change', function() {
			var value = this.value;
			var pro_id = $('#pro_id').val();
			$.ajax({
				   type:'POST',
				   url:'{{ url('/')}}/admin/update_priority',
				   data:{
					   "id" : pro_id,
					   "column" : 'agent_activity',
					   "value" : value,
					   "_token": "{!! csrf_token() !!}"
					   },
					beforeSend: function(){
					 $("#loading_overlay").css("display", "block");
					},
				   success:function(res) {
						$('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
						$('#comments_content').prepend(res.html);
				   }
				});
		});
		$('#admin_activity').on('change', function() {
			var value = this.value;
			var pro_id = $('#pro_id').val();
			$.ajax({
			   type:'POST',
			   url:'{{ url('/')}}/admin/update_priority',
			   data:{
				   "id" : pro_id,
				   "column" : 'admin_activity',
				   "value" : value,
				   "_token": "{!! csrf_token() !!}"
				   },
				beforeSend: function(){
				 $("#loading_overlay").css("display", "block");
				},
			   success:function(res) {
					$('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
					$('#comments_content').prepend(res.html);
			   }
			});
		});
		$('#item_type').on('change', function() {
			var value = this.value;
			if(value == 'project'){
				$('#project_item').show();
				$('#property_item').hide();
			}
			if(value == 'property'){
				$('#project_item').hide();
				$('#property_item').show();
			}
		});
		$('#item_type2').on('change', function() {
			var value = this.value;
			if(value == 'project'){
				$('#project_item2').show();
				$('#property_item2').hide();
			}
			if(value == 'property'){
				$('#project_item2').hide();
				$('#property_item2').show();
			}
		});
		
		$('#mobile_verified').on('change', function(){
			var value = this.value;
			var pro_id = $('#pro_id').val();
			$.ajax({
				   type:'POST',
				   url:'{{ url('/')}}/admin/update_priority',
				   data:{
					   "id" : pro_id,
					   "column" : 'mobile_verified',
					   "value" : value,
					   "_token": "{!! csrf_token() !!}"
					   },
					beforeSend: function(){
					 $("#loading_overlay").css("display", "block");
					},
				   success:function(res) {
						$('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
						$('#comments_content').prepend(res.html);
				   }
				});
		});
		$('#email_verified').on('change', function() {
			var value = this.value;
			var pro_id = $('#pro_id').val();
			$.ajax({
				   type:'POST',
				   url:'{{ url('/')}}/admin/update_priority',
				   data:{
					   "id" : pro_id,
					   "column" : 'email_verified',
					   "value" : value,
					   "_token": "{!! csrf_token() !!}"
					   },
					beforeSend: function(){
					 $("#loading_overlay").css("display", "block");
					},
				   success:function(res) {
						$('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
						$('#comments_content').prepend(res.html);
				   }
				});
		});
	});
</script>
<script>
    function get_state(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getStateList',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  $('#state_list').html(res);
                  $('#state_list1').html(res);
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    function get_cities(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getCommunityData',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  $('#city_list').html(res);
                  $('#city_list1').html(res);
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    function get_community(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getSubcommunityData',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  $('#community_list').html(res);
                  $('#community_list1').html(res);
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    function get_sub_community(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getproject_data',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  if(res == 0){
                      $('#sub_community_list').hide();
                      $('#new_project_name').show();
                  }else{
                    $('#sub_community_list').html(res);
                    $('#new_project_name').hide();
                    $('#sub_community_list').show();
                  }
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
</script>
@endsection