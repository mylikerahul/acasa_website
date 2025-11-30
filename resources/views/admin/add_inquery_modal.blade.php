<div class="modal fade" id="modal_add_new" role="dialog" aria-labelledby="modal_add_newLabel">
	<div class="modal-dialog modal-lg" role="document">
		{!! Form::open(array('role'=>'form', 'url'=>'admin/inquiries/add/', 'enctype' => 'multipart/form-data')) !!} 
			<input type="hidden" name="enquery_type" value="new" />
			<div class="modal-content br-12">
				<div class="modal-header">
					<h5 class="modal-title pull-left fs-16 c-10 fw-500" id="exampleModalLongTitle">Add New Inquiry</h5>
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
								echo input_select('Drip marketing','drip_marketing','',$drip_marketing);
							?>
							<div class="input_box input_select pb-6">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Project</label>
								<select name="project_id" id="sub_community_list" class="form-select text select2" required>
								  <option value="">Select Project</option>
								  @if(!empty($get_project_data))
								  @foreach($get_project_data as $pd)
									<?php $pd_id = (!empty($pd->id))? $pd->id : null; ?>
									<option value="{{ $pd_id}}" <?php if($pd_id == $project_id || $pd_id == old('project_id')){ echo 'selected'; } ?> > {{$pd->ProjectName}}</option>
								  @endforeach
								  @endif
								</select>
								<input type="text" style="<?php 
								if(!empty($building)){ echo 'display:block';}else if(!empty($project_id)){ echo 'display:none';}else{ echo ''; } ?>" id="new_project_name" placeholder="Enter Project Name" value="{{(!empty($building))? $building : old('building')}}" name="building" class="w-100 mt-10 text">
							</div>
							<?php
								$listing_type = array('select'=>'Select Type','Rental'=>'For rent','Resale'=>'For Sale','Off plan'=>'For New Project');
								echo input_select('Listing Type','listing_type','',$listing_type);
								$exclusive_status = array('select'=>'Select','Exclusive'=>'Exclusive','Non-Exclusive'=>'Non-Exclusive','Pocket listing'=>'Pocket listing','Off Market'=>'Off Market');
								echo input_select('Exclusive Status','exclusive_status','',$exclusive_status);
								$construction_status = array('select'=>'Select','Vacant'=>'Vacant','Tenanted'=>'Tenanted','Owner Occupied'=>'Owner Occupied','under construction'=>'under construction','Ready to move'=>'Ready to move','Sold out'=>'Sold out');
								echo input_select('Construction Status','construction_status','',$construction_status);
							?>
							<div class="input_box input_select pb-6">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Country</label>
								<select name="country_id" onchange="get_state(this.value)" class="form-select text" required>
								  <option value="">Select Country</option>
								  @foreach(get_country() as $country)
									<option value="{{ $country->id}}" <?php if($country->id ==$country_id || $country->id ==old('country_id')){ echo 'selected'; } ?> > {{$country->name}}</option>
								  @endforeach
								</select>
							</div>
							<div class="input_box input_select pb-6">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">City</label>
								<select name="state_id" id="state_list" onchange="get_cities(this.value)" class="form-select text" required>
								  <option value=""> Select</option>
								  @foreach($get_city_data as $city)
									<option value="{{ $city->id}}" <?php if($city->id == $state_id || $city->id == old('state_id')){ echo 'selected'; } ?> > {{$city->name}}</option>
								  @endforeach
								</select>
							</div>
							<div class="input_box input_select pb-6">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Community</label>
								<select  name="community_id" id="city_list" onchange="get_community(this.value)" class="form-select text" required>
									  <option value="">Select</option>
								  @foreach($get_community_data as $community)
									<option value="{{ $community->id}}" <?php if($community->id == $community_id || $community->id == old('city_id')){ echo 'selected'; } ?> > {{$community->name}}</option>
								  @endforeach
								</select>
							</div>
							<div class="input_box input_select pb-6">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Sub Community</label>
								<select name="sub_community_id" id="community_list" onchange="get_sub_community(this.value)" class="form-select text" required>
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
									<input type="text" class="w-100 text" name="price_min" value="" placeholder="Min" />
									</div>
									<div class="col-sm-6 p-0">
									<input type="text" class="w-100 text" name="price_max" value="" placeholder="Max" />
									</div>
								</div>
							</div>
							<div class="input_box pb-6 relative w-100">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Bedroom</label>
								<div class="col-sm-12 p-0">
									<div class="col-sm-6 pl-0">
									<input type="text" class="w-100 text" name="bedroom_min" value="" placeholder="Min" />
									</div>
									<div class="col-sm-6 p-0">
									<input type="text" class="w-100 text" name="bedroom_max" value="" placeholder="Max" />
									</div>
								</div>
							</div>
								<?php
									$contact_type = array('select'=>'Contact Source','Call'=>'Call','Email'=>'Email',
													'whatsAPP'=>'whatsAPP');
									echo input_select('Contact Source','contact_source','',$contact_type);
									
									$lead_source = array('select'=>'Select Lead Source','Organic search - Luxiador'=>'Organic search - Luxiador','Luxiador-Chat'=>'Luxiador-Chat',
													'Luxiador-Adwords'=>'Luxiador-Adwords','Luxiador- Google Local'=>'Luxiador- Google Local','Luxiador- EDM'=>'Luxiador- EDM',
													'Newsletter'=>'Newsletter','Luxiador- Broucher Download'=>'Luxiador- Broucher Download','Signboard'=>'Signboard',
													'Word of Mouth'=>'Word of Mouth','Events & Road Shows'=>'Events & Road Shows','Existing Client'=>'Existing Client',
													'Dubizzle'=>'Dubizzle','Propertyfinder.ae'=>'Propertyfinder.ae','Facebook'=>'Facebook','Instagram'=>'Instagram',
													'YouTube'=>'YouTube','Linkendin'=>'Linkendin','Lead Farming'=>'Lead Farming','Personal'=>'Personal','Printed Media'=>'Printed Media',
													'JNM Referral'=>'JNM Referral');
									echo input_select('Lead source','lead_source','',$lead_source);						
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
													if(!empty($project->BuildingName)){ $building = ' (Building : '.$project->BuildingName.')';}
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
									<textarea rows="4" class="w-100 text" name="message" placeholder="Comment"></textarea>
								</div>
								<div class="input_box input_select pb-6">
									<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Contact date</label>
									<input type="date" class="w-100 text" name="contact_date" placeholder="Contact date" />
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