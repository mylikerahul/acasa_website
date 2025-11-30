@extends("admin.admin_app")
@section("content")
</div>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<style>
	table.dataTable thead > tr > th {padding-left: 0px;padding-right: 20px;font-size: 11px;}
	.pt-4px{padding-top: 4px;}
	.st_p strong{font-size: 11px;}
	.arrow-steps .step{min-width: 112px;}
	.bg-f9{background: #F9FAFB;}
	.p-16-20{padding: 16px 20px;}
	.white-box{box-shadow: 0px 1px 2px rgba(16, 24, 40, 0.05); border: 1px solid #E4E7EC !important; background: #FFFFFF; border-radius: 12px;}
	.btn-white{border: 1px solid #D0D5DD; border-radius: 8px; background: #FFFFFF; padding: 7px 14px; font-weight: 600; font-size: 14px; line-height: 18px; color: #1D2939;}
	.mt-10{margin-top: 10px;}
	.mb-16{margin-bottom: 16px;}
	.mr-7{margin-right: 7px;}
	.ml-21{margin-left: 21px;}
	.pb-14{padding-bottom: 14px !important;}
	.pt-14{padding-top: 14px !important;}
	.p-4-12{padding: 4px 12px !important;}
	.pb-16{padding-bottom: 16px !important;}
	.select-form{padding: 6px 10px; background: #FFFFFF; border-radius: 8px; border: 1px solid #D0D5DD; font-size: 14px; color: #344054; cursor: pointer;}
	.form-group-1{margin-bottom: 16px;}
	.form-group{margin-bottom: 0px;}
	.col-form-label{font-weight: 400; font-size: 11px; line-height: 17px; color: #344054; padding-bottom: 2px !important;}
	.input-select{padding: 6px 10px; border: 1px solid #D0D5DD; background: #FFFFFF; border-radius: 8px;color: #344054; font-weight: 400; font-size: 14px; line-height: 20px;}
</style>
<?php
$contac = (!empty($contact->contact_id))? $contact->contact_id : '';
if($contac != ''){
    $cont = \App\Models\ContactUs::where('id', $contac)->first();
}
?>
<div id="main" class="pt-16">
    <div class="container-fluid bg-f9 pt-16 pb-16">
    	<div class="page-header">
    		<div class="col-sm-9 pl-6">
    		    <?php
				 $not_connect_class = '';$connect_class = '';$search_class='';$viewing_class='';$offer_class='';$transacted='';$lost='';
				 $status = (!empty($contact->lead_status))? $contact->lead_status : 1;
				 
				 if($status == 1){$not_connect_class = 'current'; }
				 if($status == 2){$connect_class = 'current';}
				 if($status == 3){$search_class = 'current';}
				 if($status == 4){$viewing_class = 'current';}
				 if($status == 5){$offer_class = 'current done';}
				 if($status == 6){$transacted = 'current';}
				 if($status == 7){$lost = 'current';}
				?>
    		    <div class="wrapper pull-left m-0">	
					<svg width="27" style="margin-right: -143px; margin-left: 150px; border-radius: 0px 8px 8px 0px;" height="28" viewBox="0 0 27 28" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-outside-1_1059_22042" maskUnits="userSpaceOnUse" x="0" y="0" width="27" height="28" fill="black"><rect fill="white" width="27" height="28"/><path d="M1 0H27V28H1V0Z"/></mask><path d="M1 0H27V28H1V0Z" fill="#FCFCFD"/><path d="M9.5 11.75L14 16.25L18.5 11.75" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M2 28V0H0V28H2Z" fill="#D0D5DD" mask="url(#path-1-outside-1_1059_22042)"/></svg>
					<select id="listing_type" name="listing_type" class="w-100 input-select p-4-12" style="-webkit-appearance: none; background: #FCFCFD; margin-top: -29px;">
						<option {{($contact->listing_type == 'Not Yet contacted')? 'selected': ''}}><div class="{{$not_connect_class}}" data-id="1"> <span>Not Yet contacted</span> </div></option>
                        <option {{($contact->listing_type == 'Not contactable')? 'selected': ''}}><div class="{{$connect_class}}" data-id="2"> <span>Not contactable</span> </div></option>
                        <option {{($contact->listing_type == 'Searching')? 'selected': ''}}><div class="{{$search_class}}" data-id="3"> <span>Searching</span> </div></option>
                        <option {{($contact->listing_type == 'Viewing')? 'selected': ''}}><div class="{{$viewing_class}}" data-id="4"> <span>Viewing</span> </div></option>
                        <option {{($contact->listing_type == 'Under offer')? 'selected': ''}}><div class="{{$offer_class}}" data-id="5"> <span>Under offer</span> </div></option>
                        <option {{($contact->listing_type == 'Transacted')? 'selected': ''}}><div class="{{$transacted}}" data-id="6"> <span>Transacted</span> </div></option>
                        <option {{($contact->listing_type == 'Lost')? 'selected': ''}}><div class="{{$lost}}" data-id="7"> <span>Lost</span> </div></option>
                	</select>
                </div>
				<div class="clearfix"></div>
				<div id="lost" class="{{((!empty($contact->lost_status)) && $status == 7)? '' : 'hidden'}}" style="font-size: 12px;">
					<dl>
						<dd>
							<?php 
							$lost_reasons = array('Budget too Low','Deal Fell off','Incomplete contact details','Incorrect or Missing Contract','Information Irrelevant',
							'Mortgage not Approved','Non Focus Area','Not contactable- Several attempts made','Not Serious','Phishing','Property match not available',
							'Purchased through other Agency','Spam','Window Shopping','Wrong email','Wrong number','Not Interested','Duplicate');
							$l_lable = (!empty($contact->lost_status))? $contact->lost_status : '';
							foreach($lost_reasons as $lost_reason){
								lost_options($lost_reason, $l_lable);
							}
							?>
						</dd>
					</dl>
					<?php
					
					function lost_options($lost_lable, $l_lable){
						$checked='';
						if(!empty($l_lable)){ $checked = ($l_lable == $lost_lable)? 'checked' : ''; }
						echo '<label class="radio-inline"><input type="radio" name="lost_reson" value="'. $lost_lable .'" '. $checked .' />'.$lost_lable.'</label>';
					}
					?>
				</div>
				
            </div>
			<div class="col-md-3 pt-4px text-end pr-8">
				<div class="btn-group" role="group" aria-label="Basic example">
						<!--<a href="{{ URL::to('admin/contacts') }}" class="btn btn-default-light go_btn no_border color_whil"><i class="md md-backspace"></i> Back</a>-->
						@if(!empty($cont->id))
						<button type="button" onclick="change_status('{{ $cont->id }}','0','contact')" class="btn {{($cont->status == 0) ? 'color-red': ''}} go_btn no_border color_while">Inactive</button>
						<button type="button" onclick="change_status('{{ $cont->id }}','1','contact')" class="btn {{($cont->status == 1) ? 'color-green': ''}} go_btn no_border color_while">Active</button>
							@if(has_permission('user_delete'))
								<!--<a class="btn color-red go_btn no_border color_while" href="{{ url('admin/users/delete/'.Crypt::encryptString($contact->id)) }}" onclick="return confirm('Are you sure? You will not be able to recover this user and related properties data.')"><i class="md md-delete"></i> Delete</a>-->
							@endif
						@endif
			   </div>
            </div>
    	</div>
    	<div class="clearfix"></div>
    </div>
<div class="row">
    <div class="w-100">
        <div id="all_contacts" class="tab-pane fade in active">
            <div class="w-100 bg-f9">
                <div class="row pl-24 pr-24">
                    <div class="col-md-7">
                        <div class="border p-16-20 white_bg white-box">
							<div class="row">
								<?php
                                 if(!empty($contact->agent_id)){
									$agent= getUserInfo($contact->agent_id);
									if(!empty($agent->image_icon)){
										$agent_img = 'members/'.$agent->image_icon.'-s.jpg'; 
									}else{ 
										$agent_img = 'no-image.png'; 
									} 
                                } 
								?>
								<div class="col-sm-7 pb-16">
									<span class="w-100 fs-16 fw-500 c-10 lh-24 mb-2">{{(!empty($agent->full_name))? $agent->full_name: ''}}</span>
									<a data-toggle="tooltip" data-placement="top" class="fs-12 fw-400 lh-18" title="{{(!empty($agent->email))? $agent->email : ''}}" href="mailto:{{(!empty($agent->email))? $agent->email : ''}}">
										<svg width="14" class="mr-7" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.91666 10.9587H4.08332C2.33332 10.9587 1.16666 10.0837 1.16666 8.04199V3.95866C1.16666 1.91699 2.33332 1.04199 4.08332 1.04199H9.91666C11.6667 1.04199 12.8333 1.91699 12.8333 3.95866V8.04199C12.8333 10.0837 11.6667 10.9587 9.91666 10.9587Z" stroke="#98A2B3" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.91668 4.25L8.09084 5.70833C7.49001 6.18667 6.50417 6.18667 5.90334 5.70833L4.08334 4.25" stroke="#98A2B3" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
										{{(!empty($agent->email))? $agent->email :''}}
									</a>
									<a data-toggle="tooltip" data-placement="top" class="fs-12 fw-400 lh-18 ml-21" title="{{(!empty($agent->phone))? $agent->phone : ''}}" href="mailto:{{(!empty($agent->phone))? $agent->phone : ''}}">
										<svg width="14" class="mr-7" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.8159 10.6928C12.8159 10.9028 12.7692 11.1187 12.67 11.3287C12.5709 11.5387 12.4425 11.737 12.2734 11.9237C11.9875 12.2387 11.6725 12.4662 11.3167 12.612C10.9667 12.7578 10.5875 12.8337 10.1792 12.8337C9.58419 12.8337 8.94835 12.6937 8.27752 12.4078C7.60669 12.122 6.93585 11.737 6.27085 11.2528C5.60002 10.7628 4.96419 10.2203 4.35752 9.61949C3.75669 9.01283 3.21419 8.37699 2.73002 7.71199C2.25169 7.04699 1.86669 6.38199 1.58669 5.72283C1.30669 5.05783 1.16669 4.42199 1.16669 3.81533C1.16669 3.41866 1.23669 3.03949 1.37669 2.68949C1.51669 2.33366 1.73835 2.00699 2.04752 1.71533C2.42085 1.34783 2.82919 1.16699 3.26085 1.16699C3.42419 1.16699 3.58752 1.20199 3.73335 1.27199C3.88502 1.34199 4.01919 1.44699 4.12419 1.59866L5.47752 3.50616C5.58252 3.65199 5.65835 3.78616 5.71085 3.91449C5.76335 4.03699 5.79252 4.15949 5.79252 4.27033C5.79252 4.41033 5.75169 4.55033 5.67002 4.68449C5.59419 4.81866 5.48335 4.95866 5.34335 5.09866L4.90002 5.55949C4.83585 5.62366 4.80669 5.69949 4.80669 5.79283C4.80669 5.83949 4.81252 5.88033 4.82419 5.92699C4.84169 5.97366 4.85919 6.00866 4.87085 6.04366C4.97585 6.23616 5.15669 6.48699 5.41335 6.79033C5.67585 7.09366 5.95585 7.40283 6.25919 7.71199C6.57419 8.02116 6.87752 8.30699 7.18669 8.56949C7.49002 8.82616 7.74085 9.00116 7.93919 9.10616C7.96835 9.11783 8.00335 9.13533 8.04419 9.15283C8.09085 9.17033 8.13752 9.17616 8.19002 9.17616C8.28919 9.17616 8.36502 9.14116 8.42919 9.07699L8.87252 8.63949C9.01835 8.49366 9.15835 8.38283 9.29252 8.31283C9.42669 8.23116 9.56085 8.19033 9.70669 8.19033C9.81752 8.19033 9.93419 8.21366 10.0625 8.26616C10.1909 8.31866 10.325 8.39449 10.4709 8.49366L12.4017 9.86449C12.5534 9.96949 12.6584 10.092 12.7225 10.2378C12.7809 10.3837 12.8159 10.5295 12.8159 10.6928Z" stroke="#98A2B3" stroke-width="1.5" stroke-miterlimit="10"/></svg>
										{{(!empty($agent->mobile_phone))? $agent->mobile_phone: ''}}
									</a>
									<!--<span class="pt-10 w-100">RERA Brn. {{(!empty($agent->rera_brn))? $agent->rera_brn : ''}}</span>-->
								</div>
								<div class="col-sm-5 text-end">
									<button data-toggle="modal" data-target="#modal_email_to_client" class="btn-white mr-4"><svg width="14" height="17" viewBox="0 0 14 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 9V15C1 15.3978 1.15804 15.7794 1.43934 16.0607C1.72064 16.342 2.10218 16.5 2.5 16.5H11.5C11.8978 16.5 12.2794 16.342 12.5607 16.0607C12.842 15.7794 13 15.3978 13 15V9M10 4.5L7 1.5M7 1.5L4 4.5M7 1.5V11.25" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
									<button  data-toggle="modal" data-target="#modal_edit_inquiry" class="btn-white"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
										 Edit</button>
								</div>
							</div>
							<div class="row pl-16 pr-16">
                            <div class="col-md-6 p-0 st_p">
                                <div class="">
									<p class="fs-13 fw-400" style="color: #475467;">Price: <span class="fw-500" style="color: #1D2939;">{{(!empty($contact->price_min))? $contact->price_min : '0'}} {{(!empty($contact->price_max))? ' To '.$contact->price_max : ''}}</span></p>
                                	<p class="fs-13 fw-400" style="color: #475467;">Bedroom: <span class="fw-500" style="color: #1D2939;">{{(!empty($contact->bedroom_min))? $contact->bedroom_min : ''}} {{(!empty($contact->bedroom_max))? ' To '.$contact->bedroom_max : ''}}</span></p>
									
                                    <p class="fs-13 fw-400" style="color: #475467;">Contact Source: <span class="fw-500" style="color: #1D2939;">{{(!empty($contact->contact_source))? $contact->contact_source : ''}}</span></p>
                                    <p class="fs-13 fw-400" style="color: #475467;">Lead Source: <span class="fw-500" style="color: #1D2939;">{{(!empty($contact->lead_source))? $contact->lead_source : ''}}</span></p>
									@if(!empty($contact->construction_status))
                                	<p class="fs-13 fw-400" style="color: #475467;">Construction Status: <span class="fw-500" style="color: #1D2939;">{{$contact->construction_status}}</span></p>
                                	@endif
									@if(!empty($contact->updated_at))
                                	<p style="color: #475467; font-style: italic; font-weight: 400; font-size: 11px; line-height: 17px; padding-top: 16px;">Updated At {{date("D F Y", strtotime($contact->updated_at))}}</p>
                                	@endif
                <div class="modal fade" id="modal_edit_inquiry" role="dialog" aria-labelledby="modal_edit_inquiry">
                <div class="modal-dialog modal-lg" role="document">
                    {!! Form::open(array('role'=>'form', 'enctype' => 'multipart/form-data')) !!}  
                        <input type="hidden" name="enquery_type" value="new" />
                        <div class="modal-content br-12">
                          <div class="modal-header">
                            <h5 class="modal-title pull-left fs-16 c-10 fw-500" id="exampleModalLongTitle">Update Inquiry</h5>
                            <span style="padding-left: 80%;"><button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 8L8 14M8 8L14 14M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button></span>
                            <div class="clearfix"></div>
                          </div>
                          <div class="modal-body w-100 pt-16">
                            <div class="row mb-4 ml-0 mr-0">
                                <div class="col-6">
						<?php
							$state_id = old('state_id');
							$country_id =  (!empty($_COOKIE['country']))? $_COOKIE['country'] : 250;
							$get_city_data = get_city_d($country_id);
							$community_id = old('community_id');
							$get_community_data = get_community_d($state_id);
							$sub_community_id= old('sub_community_id');
							$get_sub_community_data = get_sub_community_d($community_id);
							$project_id = old('project_id');
							$get_project_data = get_project($sub_community_id);
							$building = old('building');
							
							
							
							$drip_marketing = array('select'=>'Select','yes'=>'Yes','no'=>'No');
							echo input_select('Drip marketing','drip_marketing',$contact->drip_marketing,$drip_marketing);
						?>
						<div class="input_box input_select pb-6">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Project</label>
								<select name="project_id" id="sub_community_list" class="form-select text select2">
								  <option value="">Select Project</option>
								  @foreach($get_project_data as $pd)
									<option value="{{ $pd->id}}" <?php if($pd->id == $project_id || $pd->id == old('project_id')){ echo 'selected'; } ?> > {{$pd->ProjectName}}</option>
								  @endforeach
								</select>
								<input type="text" style="<?php 
								if(!empty($building)){ echo 'display:block';}else if(!empty($project_id)){ echo 'display:none';}else{ echo ''; } ?>" id="new_project_name" placeholder="Enter Project Name" value="{{(!empty($building))? $building : old('building')}}" name="building" class="w-100 mt-10 text">
							</div>
						<?php
							$listing_type = array('select'=>'Select Type','Rental'=>'For rent','Resale'=>'For Sale','Off plan'=>'For New Project');
							echo input_select('Listing Type','listing_type',$contact->listing_type,$listing_type);
							$exclusive_status = array('select'=>'Select','Exclusive'=>'Exclusive','Non-Exclusive'=>'Non-Exclusive','Pocket listing'=>'Pocket listing','Off Market'=>'Off Market');
							echo input_select('Exclusive Status','exclusive_status',$contact->exclusive_status,$exclusive_status);
							$construction_status = array('select'=>'Select','Vacant'=>'Vacant','Tenanted'=>'Tenanted','Owner Occupied'=>'Owner Occupied','under construction'=>'under construction','Ready to move'=>'Ready to move','Sold out'=>'Sold out');
							echo input_select('Construction Status','construction_status',$contact->construction_status,$construction_status);
						?>
							<div class="input_box input_select pb-6">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Country</label>
								<select name="country_id" onchange="get_state(this.value)" class="form-select text">
								  <option value="">Select Country</option>
								  @foreach(get_country() as $country)
									<option value="{{ $country->id}}" <?php if($country->id ==$country_id || $country->id ==old('country_id')){ echo 'selected'; } ?> > {{$country->name}}</option>
								  @endforeach
								</select>
							</div>
							<div class="input_box input_select pb-6">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">city</label>
								<select name="state_id" id="state_list" onchange="get_cities(this.value)" class="form-select text">
								  <option value=""> Select</option>
								  @foreach($get_city_data as $city)
								  <option value="{{$city->id}}" {{ ((isset($city->state_id) && $city->state_id == $city->id)? "selected":"") }}>{{$city->name}}</option>  
                                  @endforeach
								</select>
                                 </div>
							<div class="input_box input_select pb-6">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Community</label>
								<select  name="community_id" id="city_list" onchange="get_community(this.value)" class="form-select text">
									  <option value="0" >Select</option>
								  @foreach($get_community_data as $community)
									<option value="{{ $community->id}}" <?php if($community->id == $community_id || $community->id == old('city_id')){ echo 'selected'; } ?> > {{$community->name}}</option>
								  @endforeach
								</select>
							</div>
							<div class="input_box input_select pb-6">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Sub Community</label>
								<select name="sub_community_id" id="community_list" onchange="get_sub_community_data(this.value)" class="form-select text">
									  <option value="">Select Sub Community</option>
								  @foreach($get_sub_community_data as $scommunity)
									<option value="{{ $scommunity->id}}" <?php if($scommunity->id == $sub_community_id || $scommunity->id == old('sub_community_id')){ echo 'selected'; } ?> > {{$scommunity->name}}</option>
								  @endforeach
								</select>
							</div>
							
                </div>
                        		<div class="col-6">
					<div class="input_box pb-6 relative w-100">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Price</label>
						<div class="col-sm-12 p-0">
							<div class="col-sm-6 pl-0">
							<input type="text" class="w-100 text" name="price_min" value="{{(!empty($contact->price_min))? $contact->price_min : ''}}" placeholder="Min" />
							</div>
							<div class="col-sm-6 p-0">
							<input type="text" class="w-100 text" name="price_max" value="{{(!empty($contact->price_min))? $contact->price_max : ''}}" placeholder="Max" />
							</div>
						</div>
					</div>
					<div class="input_box pb-6 relative w-100">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Bedroom</label>
						<div class="col-sm-12 p-0">
							<div class="col-sm-6 pl-0">
							<input type="text" class="w-100 text" name="bedroom_min" value="{{(!empty($contact->bedroom_min))? $contact->bedroom_min : ''}}" placeholder="Min" />
							</div>
							<div class="col-sm-6 p-0">
							<input type="text" class="w-100 text" name="bedroom_max" value="{{(!empty($contact->bedroom_max))? $contact->bedroom_max : ''}}" placeholder="Max" />
							</div>
						</div>
					</div>
					<?php
						$contact_type = array('select'=>'Contact Source','Call'=>'Call','Email'=>'Email',
										'whatsAPP'=>'whatsAPP');
						echo input_select('Contact Source','contact_source',$contact->contact_source,$contact_type);
						
						$lead_source = array('select'=>'Select Lead Source','Organic search - Luxiador'=>'Organic search - Luxiador','Luxiador-Chat'=>'Luxiador-Chat',
										'Luxiador-Adwords'=>'Luxiador-Adwords','Luxiador- Google Local'=>'Luxiador- Google Local','Luxiador- EDM'=>'Luxiador- EDM',
										'Newsletter'=>'Newsletter','Luxiador- Broucher Download'=>'Luxiador- Broucher Download','Signboard'=>'Signboard',
										'Word of Mouth'=>'Word of Mouth','Events & Road Shows'=>'Events & Road Shows','Existing Client'=>'Existing Client',
										'Dubizzle'=>'Dubizzle','Propertyfinder.ae'=>'Propertyfinder.ae','Facebook'=>'Facebook','Instagram'=>'Instagram',
										'YouTube'=>'YouTube','Linkendin'=>'Linkendin','Lead Farming'=>'Lead Farming','Personal'=>'Personal','Printed Media'=>'Printed Media',
										'JNM Referral'=>'JNM Referral');
						echo input_select('Lead source','lead_source',$contact->lead_source,$lead_source);						
					?>
					<div class="input_box input_select pb-6">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Assign To</label>
							<select class="w-100 text" name="agent_id" id="agent_id">
								<option>Select</option>
								<?php $agents = \App\Models\User::where('usertype', 'agents')->get(); ?>
								@foreach($agents as $agent)
								<option value="{{$agent->id}}">{{$agent->full_name}}</option>
								@endforeach
							</select>
					</div>
					
					<div class="input_box input_select pb-6">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Select Enquiry Type</label>
							<select class="w-100 text" name="item_type" id="item_type">
								<option>Select</option>
								<option value="project">Project</option>
								<option value="property">Property</option>
							</select>
					</div>
					<div class="input_box input_select pb-6" id="property_item" style="display:none;">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Select Property</label>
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
					<div class="input_box input_select pb-6" id="project_item" style="display:none;">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Select Project</label>
							<select class="w-100 text" name="project_item_id" id="project_id">
								<option value="0">Select Project</option>
								<?php
								$projects = \App\Models\Projects::where('status', 1)->get();
								if(!empty($projects)){
									foreach($projects as $project){
										$building ='';
										if(!empty($project->BuildingName)){ 
											$building = ' (Building : '.$project->BuildingName.')';
										}
										echo '<option value="'.$project->id.'">'.$project->ProjectName.' '.$building.' (ID:'.$project->id.')</option>';
									}
								}
								?>
							</select>
					</div>
					<div class="input_box input_select pb-6">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">property Image</label>
							<input type="file" name="property_image" />
					</div>
					<div class="input_box input_select pb-6">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Comment</label>
						<textarea rows="4" class="w-100 text" name="message" value="{{$contact->comment}}" placeholder="Comment"></textarea>
					</div>
					<div class="input_box input_select pb-6">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Contact date</label>
						<input type="date" class="w-100 text" name="contact_date" value="{{$contact->contact_date}}" placeholder="Contact date" />
					</div>
				</div>
                        	</div>
                          </div>
                          <div class="clearfix"></div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn_outline p7_14 fs-14 lh-18 fw-600 c-1d" data-dismiss="modal">Cancel</button>
							@if(iupcheck('publish', 'inquiries') == 1)
							<button type="submit" class="btn bg-green p7_14 fs-14 lh-18 fw-600 c-ff">Save</button>
							@endif
                          </div>
                        </div>
                    </form>
                </div>
            </div>
                            	</div>
                        	</div>
                        	<div class="col-md-6 p-0 st_p">
                        	    <div class="col-sm-12">
                        	        <p class="fs-13 fw-400" style="color: #475467;">
										Project/Building: 
										<span class="fw-500" style="color: #1D2939;">
										<?php 
										if(!empty($contact->project_id)){ 
											$proj = get_project_data($contact->project_id); 
											echo (!empty($proj->name))? $proj->name : ''; 
										}else{ 
											echo (!empty($contact->building))? $contact->building : ''; 
										} ?>
										</span>
									</p>
									@if(!empty($contact->listing_type))
                                	<p class="fs-13 fw-400" style="color: #475467;">Listing Type: <span class="fw-500" style="color: #1D2939;">{{$contact->listing_type}}</span></p>
                                	@endif
									@if(!empty($contact->exclusive_status))
                                	<p class="fs-13 fw-400" style="color: #475467;">Exclusive status: <span class="fw-500" style="color: #1D2939;">{{$contact->exclusive_status}}</span></p>
                                	@endif
                                	
									<?php if(!empty($contact->country)){ $country = get_country_id($contact->country); echo (!empty($country->name))? '<p class="fs-13 fw-400" style="color: #475467;">Country: <span class="fw-500" style="color: #1D2939;">'.$country->name.'</span></p>' : ''; } ?>
                                    <?php if(!empty($contact->state_id)){ $city = get_city_data($contact->state_id); echo (!empty($city->name))? '<p class="fs-13 fw-400" style="color: #475467;">City: <span class="fw-500" style="color: #1D2939;">'.$city->name.'</span></p>' : ''; } ?>
                                    <?php if(!empty($contact->community_id)){ $comm = get_community_data($contact->community_id); echo (!empty($comm->name))? '<p class="fs-13 fw-400" style="color: #475467;">Community: <span class="fw-500" style="color: #1D2939;">'.$comm->name.'</span></p>' : ''; } ?>
                                    <?php if(!empty($contact->sub_community_id)){ $scomm = get_sub_community_data($contact->sub_community_id); echo (!empty($scomm->name))? '<p class="fs-13 fw-400" style="color: #475467;">Sub Community: <span class="fw-500" style="color: #1D2939;">'.$scomm->name.'</span></p>' : ''; } ?>
                                    

                        	        @if(!empty($contact->contact_date))
										<p class="fs-13 fw-400" style="color: #475467;">Contact Date: 
											<span class="fw-500" style="color: #1D2939;">{{$contact->contact_date}}</span>
										</p>
									@endif
                                    <?php 
                                    $property_id = (!empty($contact->project_item_id))? $contact->project_item_id : '';
                                    $property_id = (!empty($contact->property_id))? $contact->property_id : $property_id;
                                    
                                    if(!empty($property_id)){
                                    	if(!empty($contact->item_type)){
                                    		if($contact->item_type == 'project'){
                                    			$project = \App\Models\Projects::where('id', $property_id)->first();
                                    			$building ='';
                                    			if(!empty($project->BuildingName)){ $building = ' (Building : '.$project->BuildingName.')';}
                                    			echo '<a href="'.url('/new-project/in-dubai/'.$project->project_slug).' ">'.$project->ProjectName.' '.$building.' ID:'.$project->id.'</a>';
                                    		}
                                    		if($contact->item_type == 'property'){
                                    			$property = \App\Models\Properties::where('id', $property_id)->first();
                                    			$building ='';
                                    			if(!empty($property->building)){ $building = ' (Building : '.$property->building.')';}
                                    			echo '<a href="'.url('/properties'.$property->property_slug).' ">'.$property->property_name.' '.$building.' ID:'.$property->id.'</a>';
                                    		}
                                    	}
                                    }
                                    ?>
                        
                        	    </div>
                        	    <div class="col-sm-12 p-0 text-center mt-20">
                        	        <div class="modal fade" id="modal_email_to_client" tabindex="-1" role="dialog" aria-labelledby="modal_email_to_client" aria-hidden="true">
                                      <div class="modal-dialog" role="document">
                                        <div class="modal-content br-12">
                                          <div class="modal-header">
                                            <h5 class="modal-title pull-left fs-16 c-10 fw-500">Email To Client</h5>
                                            <span style="padding-left: 76%;">
											<button type="button" class="close" data-dismiss="modal" aria-label="Close">
											  <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 8L8 14M8 8L14 14M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
											</button>
											</span>
                                            <div class="clearfix"></div>
                                          </div>
                                          <div class="modal-body w-100 p-0">
                                            <div class="col-sm-12 p-0">
                                                <textarea id="editor1" name="description" class="form-control"></textarea>
                                            </div>
                                          </div>
                                          <div class="clearfix"></div>
                                          <div class="modal-footer">
                                              <button type="button" id="emailtoclient" class="btn-green">Send</button>
											  <button type="button" id="close_email_to_client" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                          </div>
                                        </div>
                                      </div>
                                    </div>     
                        	    </div>
                        	</div>
							</div>
						</div>
						<!--
                    	<div class="border p-16-20 white_bg white-box mt-20">
                            <p class="fs-16 fw-500 c-10 lh-24">Quality</p>
                        	<div class="col-sm-12">
                        	    <div data-toggle="buttons" class="col-sm-12 btn-group-toggle">
                                  <label class="btn col-sm-4 @if(!empty($contact->quality)) {{($contact->quality == 'Hot')? 'active' : ''}} @endif">
                                    <input type="radio" name="quality" value="Hot" class="toggle_click_blue quality"> Hot
                                  </label>
                                  <label class="btn col-sm-4 @if(!empty($contact->quality)) {{($contact->quality == 'Cold')? 'active' : ''}} @endif">
                                    <input type="radio" name="quality" value="Cold" class="toggle_click_blue quality"> Cold
                                  </label>
                                  <label class="btn col-sm-4 @if(!empty($contact->quality)) {{($contact->quality == 'Warm')? 'active' : ''}} @endif">
                                    <input type="radio" name="quality" value="Warm" class="toggle_click_blue quality"> Warm
                                  </label>
                                </div>
                        	</div>
                    	</div>
						-->
                    	<div class="border white_bg white-box mt-20">
							<div class="row p-16-20 pt-14 pb-14">
								<div class="col-sm-8"><p class="fs-16 fw-500 c-10 lh-24 m-0">Details</p></div>
								<div class="col-sm-4 text-end">
									<!--
									<span class="text-end">
										<button data-toggle="modal" data-target="#modal_edit_inquiry" class="btn-white p-4-12">
										<svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
										Edit
										</button>
									</span>-->
									
									<div class="wrapper pull-right text-end m-0">	
										<svg width="27" style="margin-right: 2px;margin-left: 0px;border-radius: 0px 8px 8px 0px;" height="28" viewBox="0 0 27 28" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-outside-1_1059_22042" maskUnits="userSpaceOnUse" x="0" y="0" width="27" height="28" fill="black"><rect fill="white" width="27" height="28"/><path d="M1 0H27V28H1V0Z"/></mask><path d="M1 0H27V28H1V0Z" fill="#FCFCFD"/><path d="M9.5 11.75L14 16.25L18.5 11.75" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M2 28V0H0V28H2Z" fill="#D0D5DD" mask="url(#path-1-outside-1_1059_22042)"/></svg>
										<select name="priority" id="select_priority" class="w-100 input-select p-4-12" style="-webkit-appearance: none; background: #FCFCFD; margin-top: -29px;">
											<option value="high">High</option>
											<option value="medium">Medium</option>
											<option value="low">Low</option>
										</select>
									</div>
								</div>
							</div>
							<div class="border-bottom p-0"></div>
							<div class="p-16-20">
								<p class="fs-14 fw-500 lh-20 c-10 pb-12 mb-0"><svg width="24" class="mr-7" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#FFEAD5"/><g clip-path="url(#clip0_1059_22103)"><path d="M11.3333 6.66714H6.66668C6.31305 6.66714 5.97392 6.80762 5.72387 7.05767C5.47382 7.30772 5.33334 7.64685 5.33334 8.00048V17.3338C5.33334 17.6874 5.47382 18.0266 5.72387 18.2766C5.97392 18.5267 6.31305 18.6671 6.66668 18.6671H16C16.3536 18.6671 16.6928 18.5267 16.9428 18.2766C17.1929 18.0266 17.3333 17.6874 17.3333 17.3338V12.6671M16.3333 5.66714C16.5986 5.40193 16.9583 5.25293 17.3333 5.25293C17.7084 5.25293 18.0681 5.40193 18.3333 5.66714C18.5986 5.93236 18.7476 6.29207 18.7476 6.66714C18.7476 7.04222 18.5986 7.40193 18.3333 7.66714L12 14.0005L9.33334 14.6671L10 12.0005L16.3333 5.66714Z" stroke="#EC4A0A" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></g><defs><clipPath id="clip0_1059_22103"><rect width="16" height="16" fill="white" transform="translate(4 4)"/></clipPath></defs></svg>
									 Activity</p>
								<div class="row pl-16">
								<div class="col-sm-4 form-group-1 pl-0">
									<label class="col-form-label">Contact type</label>
										<select class="w-100 select-form" name="contact_type" id="contact_type">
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
								<div class="col-sm-4 form-group-1">
									<label class="col-form-label">Agent Activity</label>
										<select class="w-100 select-form" id="agent_activity" value="">
											<option value="">Select Activity</option>
											<?php agent_options($contact->agent_activity, 'Call - No response'); ?>
											<?php agent_options($contact->agent_activity, 'Client asked for call back from Agent'); ?>
											<?php agent_options($contact->agent_activity, 'Client Not contactable'); ?>
											<?php agent_options($contact->agent_activity, 'Client didn\'t respond due to Time Difference'); ?>
											<?php agent_options($contact->agent_activity, 'Client wants to be contacted via Email'); ?>
											<?php agent_options($contact->agent_activity, 'Incorrect mobile'); ?>
											<?php agent_options($contact->agent_activity, 'Incorrect mobile & Email'); ?>
											<?php agent_options($contact->agent_activity, 'Incorrect Email'); ?>
											<?php agent_options($contact->agent_activity, 'Whatsapp sent'); ?>
											<?php agent_options($contact->agent_activity, 'Job Seeker'); ?>
											<?php agent_options($contact->agent_activity, 'Real Estate Brokers'); ?>
											<?php agent_options($contact->agent_activity, 'Telemarketing'); ?>
											<?php agent_options($contact->agent_activity, 'Viewing confirmed'); ?>
											<?php agent_options($contact->agent_activity, 'Client Didn\'t turn up for viewing'); ?>
											<?php agent_options($contact->agent_activity, 'Viewing rescheduled'); ?>
											</select>
										<?php
										function agent_options($d_lable, $lable){
											$selected='';
											if(!empty($d_lable)){ $selected = ($d_lable == $lable)? 'selected' : ''; }
											echo '<option value="'. $lable .'" '. $selected .'>'.$lable.'</option>';
										}
										?>
									
								</div>
								<div class="col-sm-4 form-group-1">
									<label class="col-form-label">Admin Activity</label>
										<select class="w-100 select-form" id="admin_activity">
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
							<!--<div class="border-bottom p-0"></div>
							<div class="p-16-20">
								<p class="fs-14 fw-500 lh-20 c-10 pb-12 mb-0">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<rect width="24" height="24" rx="5" fill="#EBE9FE"/>
								<path d="M12 12.0007C13.8409 12.0007 15.3333 10.5083 15.3333 8.66732C15.3333 6.82637 13.8409 5.33398 12 5.33398C10.159 5.33398 8.66666 6.82637 8.66666 8.66732C8.66666 10.5083 10.159 12.0007 12 12.0007Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M16.8067 14.4933L14.4466 16.8534C14.3533 16.9467 14.2666 17.12 14.2466 17.2467L14.12 18.1467C14.0733 18.4733 14.3 18.7 14.6267 18.6533L15.5266 18.5267C15.6533 18.5067 15.8333 18.42 15.92 18.3267L18.28 15.9667C18.6866 15.56 18.88 15.0867 18.28 14.4867C17.6866 13.8933 17.2133 14.0867 16.8067 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M16.4669 14.834C16.6669 15.554 17.2269 16.114 17.9469 16.314" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M6.27332 18.6667C6.27332 16.0867 8.84 14 12 14C12.6933 14 13.36 14.1 13.98 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
								</svg> User Info</p>
								<div class="row pl-16">
								<div class="col-sm-3 form-group-1 pl-0">
									<label class="col-form-label">Mobile Verified</label>
									<select class="w-100 select-form" name="mob_verify" id="mob_verify">
										<option value="">Select</option>
										<option value="yes">Yes</option>
										<option value="no">No</option>
									</select>
								</div>
								<div class="col-sm-3 form-group-1">
									<label class="col-form-label">Email Verified</label>
									<select class="w-100 select-form" name="email_verify" id="email_verify">
										<option value="">Select</option>
										<option value="yes">Yes</option>
										<option value="no">No</option>
									</select>
									
								</div>
								</div>
							</div>-->
						</div>
						@if((!empty($contact->resume)))
							<div class="border p-10 white_bg pt-20 mt-20">
								<p>
									<strong>Resume</strong>
								</p>
								<div class="col-sm-12 pb-20 pt-20">
									<a href="{{(!empty($contact->resume))? $contact->resume : '#'}}">
									<i class="fa fa-file" style="font-size: 50px;color: #000;" aria-hidden="true"></i></a>
								</div>
							</div>
						@endif
						
						<div class="border white_bg white-box mt-20 mb-20">
							<p class="fs-16 fw-500 c-10 lh-24 p-16-20 pb-14 m-0">Agent Contact Details</p>
							<div class="border-bottom p-0"></div>
							<div class="p-16-20">
								<p class="fs-16 fw-500 lh-24 c-10 mb-0"><strong>@if(!empty($cont->salutaion)){{$cont->salutaion}}@endif {{(!empty($cont->name))? $cont->name : ''}} @if(!empty($cont->surname)) ({{$cont->surname}}) @endif</strong></p>
								@if(!empty($cont->source))
								<p>Source > {{$cont->source}}</p>
								@endif
								@if(!empty($cont->designation))
								<p>Designation - {{$cont->designation}}</p>
								@endif
								@if(!empty($cont->company))
								<p>Company - {{$cont->company}}</p>
								@endif
								@if(!empty($cont->whats_app))
								<p>Whatsapp - {{$cont->whats_app}}</p>
								@endif
								@if(!empty($cont->facebook))
								<p>Facebook - {{$cont->facebook}}</p>
								@endif
								@if(!empty($cont->insta))
								<p>Instagram - {{$cont->insta}}</p>
								@endif
								@if(!empty($cont->linkedin))
								<p>LinkedIN - {{$cont->linkedin}}</p>
								@endif
								@if(!empty($cont->profile))
								<p>Profile - {{$cont->profile}}</p>
								@endif

								<div class="">
									<?php 
									$phone = array(); 
									$email = array();
									if(!empty($cont->phone)){
									$pp_ids = $cont->phone;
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
									if(!empty($cont->email)){
									$pp_ids = $cont->email;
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
									$phone = array_unique($phone);
									$email = array_unique($email);
									?>
									@if(!empty($email))
									@foreach($email as $em)
									@if(!empty($em))
									<ul class="list-inline mb-2">
									<!--<li class="li_col1"><button class="btn btn-color bg-red-think"><i class="fa fa-envelope-o" aria-hidden="true"></i></button></li>-->
									<li class="li_col2 fs-13"><span style="color: #475467;">Email:</span> <a href="mailto:{{$em}}">{{$em}}</a>&nbsp;</li>
									<!--<li class="ok_icon"><i class="fa fa-check" aria-hidden="true"></i></li>-->
									</ul>
									@endif
									@endforeach
									@endif

									@if(!empty($phone))
									@php $p = 1; @endphp
									@foreach($phone as $ph)
									@if(!empty($ph))
									<ul class="list-inline">
										<!--<li class="li_col1">
											@if($p == 1)
											<button class="btn btn-color bg-green-dark"><i class="fa fa-mobile" aria-hidden="true"></i></button>
											<button class="btn btn-color bg-green-think"><i class="fa fa-whatsapp" aria-hidden="true"></i></button>
											@else
											<button class="btn btn-color bg-blue-think"><i class="fa fa-phone" aria-hidden="true"></i></button>
											@endif
										</li>-->
										<li class="li_col2 fs-13"><span style="color: #475467;">Phone no.:</span> 
										<?php 
											//$formattedNumber = sprintf("%.0f", $ph);
											$formattedNumber = number_format($ph, 0, '.', ''); 
										?>
										<a href="tel:{{$formattedNumber}}">{{$formattedNumber}}</a>
										&nbsp;</li>
									   <!-- <li class="ok_icon"><i class="fa fa-check" aria-hidden="true"></i></li>-->
									</ul> 
									@endif
									@php $p++; @endphp
									@endforeach
									@endif
									@if(!empty($cont->created_at))
									<p style="font-style: italic; font-weight: 400; line-height: 17px; font-size: 11px; color: #475467;">Client, since {{date("F Y", strtotime($cont->created_at))}}</p>
									@endif
								</div>
							</div>
						</div>
                    </div>
					 <div class="col-md-5 pb-20">
                        <div class="border p-16-20 white_bg white-box">
                            <div class="w-100 border-bottom">
                            	<!--<div class="col-sm-1 p-0"><img class="img-responsive img-circle" src="https://www.luxiador.com/public/upload/no-image.png" style="height: 40px;"></div>-->
                                <div class="col-sm-12 p-0">
                                    <input type="hidden" name="pro_id" id="pro_id" value="{{ (!empty($contact->id))? Crypt::encryptString($contact->id) :'' }}" />
                                    <textarea name="comment" class="w-100 no-design" style="padding: 8px 14px; height: 66px; font-size: 14px; border: 1px solid #E4E7EC; border-radius: 8px;" id="comment_content" placeholder="What's happening?"></textarea>
                                    <button id="post_comments" class="btn-white pull-right mt-10 mb-16">Post Comments</button>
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
                                   <?php } 
                                }
                               ?>
                            </div>
                            <div class="w-100">
                                <div class="col-sm-12 p-0 border-bottom">
                                    <div class="col-sm-12 pt-10 p-0">
                                        <div class="col-sm-1 p-0">
                                            <img class="img-responsive img-circle" src="{{ URL::to('/').'/public/upload/no-image.png' }}" style="height: 40px;" />
                                        </div>
                                        <div class="col-sm-11 pr-0">
                                            <div class="col-sm-10 p-0">
                                                <a href="#" style="" class="disc_user p-0">xyz</a>
                                                <p>{{ (!empty($contact->create_date))? date("M d", strtotime($contact->create_date)) : '' }} has commented</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <div class="col-sm-11 pull-right pr-0 mb-20">
                                        <?php  
                                            if(!empty($contact->property_image)){ 
                                                echo '<img class="img-responsive" src="'.url('/public/upload/enquery/').'/'.$contact->property_image.'" />';
                                            }else{ 
                                                echo '';
                                                }
                                        ?>
                                        <p>{{ (!empty($contact->message))? $contact->message : ''}}</p>
                                    </div>
                                </div>
                            </div>
                    	</div>
                    	
                    </div>
                  </div>
            </div>
            
	    </div>
	</div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
    $('#listing_type').on('change', function() {
        //setTimeout(function(){
            var card_type = $(this).val();
            var pro_id = $('#pro_id').val();
            $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/inquiries/update_priority',
               data:{
                   "id" : pro_id,
                   "column" : 'listing_type',
                   "value" : card_type,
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
			
        //}, 500);

    });
    
	$('#select_priority').on('change', function() {
        //setTimeout(function(){
            var card_type = $(this).val();
            var pro_id = $('#pro_id').val();
            $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/inquiries/update_priority',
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
                   $('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
                    $('#comments_content').prepend(res.html);
               }
            });
			
        //}, 500);

    });
    $(".btn-group-toggle label").on('click', function(){
        setTimeout(function(){
            var card_type = $("input[name=quality]:checked").val();
            var pro_id = $('#pro_id').val();
            $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/inquiries/update_priority',
               data:{
                   "id" : pro_id,
                   "column" : 'quality',
                   "value" : card_type,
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
        }, 500);
        
    });
    $('#contact_type').on('change', function(){
        var value = this.value;
        var pro_id = $('#pro_id').val();
            $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/inquiries/update_priority',
               data:{
                   "id" : pro_id,
                   "column" : 'contact_type',
                   "value" : value,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                },success:function(res) {
				   console.log(res);
                    $('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
                    $('#comments_content').prepend(res.html);
               },error: function(e){
				   console.log(e);
			   }
            });
    });
    $('#agent_activity').on('change', function() {
        var value = this.value;
        var pro_id = $('#pro_id').val();
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/inquiries/update_priority',
               data:{
                   "id" : pro_id,
                   "column" : 'agent_activity',
                   "value" : value,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                },
               success:function(res){
                    $('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
                    $('#comments_content').prepend(res.html);
               },
			   error: function(e){
				console.log(e);
			  }
        });
    });
    $('#admin_activity').on('change', function() {
        var value = this.value;
        var pro_id = $('#pro_id').val();
        $.ajax({
           type:'POST',
           url:'{{ url('/')}}/admin/inquiries/update_priority',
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
           },error: function(e){
				console.log(e);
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
    $('#item_type2').on('change', function(){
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

	$(".step").on("click", function(){
		    var se = $(this).attr('data-id');
    		if(!$(this).hasClass('current')){
                $('.step').removeClass('current').removeClass('done');
    			$(this).addClass('current').addClass('done');
    		}	
            var pro_id = $('#pro_id').val();
            if ($(this).hasClass("step7")) {
                $('#lost').show();
            }else{
                $('#lost').hide();
            }
            $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/inquiries/update_priority',
               data:{
                   "id" : pro_id,
                   "column" : 'lead_status',
                   "value" : se,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                },
               success:function(res) {
                   //alert(res);
                   $('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
                   $('#comments_content').prepend(res.html);
               },error: function(e){
				console.log(e);
			}
            });
	});
	$("input[name=lost_reson]").on('click', function(){
        var pro_id = $('#pro_id').val();
        var lval = $(this).val();
        $.ajax({
           type:'POST',
           url:'{{ url('/')}}/admin/inquiries/update_priority',
           data:{
               "id" : pro_id,
               "column" : 'lost_status',
               "value" : lval,
               "_token": "{!! csrf_token() !!}"
               },
            beforeSend: function(){
             $("#loading_overlay").css("display", "block");
            },
           success:function(res) {
               //alert(res);
               $('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
               $('#comments_content').prepend(res.html);
           },error: function(e){
				console.log(e);
			}
        });
        
    });
	$('#contact_id').select2();
});

$('.select2').on('change', function() {
	var project_id = $(this).val();
	$.ajax({
		url:'{{ url('/')}}/admin/getprojectbyid',
		type: "POST",
		data:{
			"id": project_id,
			"_token": "{!! csrf_token() !!}"
			},
		success: function(res){
			$('#new_project_name').val(res.BuildingName);
			$('select[name="listing_type"]').val(res.listing_type);
			$('select[name="exclusive_status"]').val(res.exclusive_status);
			$('select[name="construction_status"]').val(res.occupancy);
			$('select[name="country_id"]').val(res.country);
			$('select[name="state_id"]').val(res.state_id);
			$('select[name="community_id"]').val(res.city_id);
			$('select[name="sub_community_id"]').val(res.community_id);
			$('input[name="price_min"]').val(res.price);
			$('input[name="price_max"]').val(res.price_end);
			$('input[name="bedroom_min"]').val(res.bedroom);
			//$('input[name="bedroom_max"]').val(res.bedroom);
			//console.log(res);
		},error: function(e){
			console.log(e);
		}
	});
});
</script>
@endpush