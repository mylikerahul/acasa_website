@extends("admin.admin_app")
@section("content")
<script src="{{ URL::asset('public/admin_assets/js/tagify.min.js') }}"></script>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<style>
.mt-20{margin-top: 20px !important;}
</style>
<div id="main">
    <h5>Add Property</h5>
    <div class="btn-group btn-group-toggle" data-toggle="buttons">
      <label class="btn btn-secondary">
        <input type="radio" name="options" id="option2" autocomplete="off"> <svg style="transform: rotate(180deg);" version="1.0" xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 512.000000 512.000000"  preserveAspectRatio="xMidYMid meet"><g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)" fill="#fff" stroke="none"><path d="M2909 4677 c-64 -24 -102 -53 -211 -165 -126 -127 -151 -172 -151 -272 0 -124 -14 -106 601 -722 l557 -558 -1737 0 c-1722 0 -1738 0 -1792 -20 -74 -28 -139 -98 -161 -174 -13 -45 -16 -91 -13 -224 3 -145 6 -173 25 -213 25 -56 84 -118 138 -144 39 -20 75 -20 1793 -25 l1752 -5 -560 -560 c-617 -617 -604 -601 -603 -722 1 -96 31 -148 165 -279 140 -138 176 -159 278 -159 62 1 84 5 125 27 67 36 1953 1923 1981 1983 28 60 26 176 -5 236 -32 64 -1928 1958 -1985 1984 -52 23 -151 29 -197 12z"/></g></svg>
      </label>
      <label class="btn btn-secondary">
        <input type="radio" name="options" id="option3" autocomplete="off"> <svg version="1.0" xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 512.000000 512.000000"  preserveAspectRatio="xMidYMid meet"><g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)" fill="#fff" stroke="none"><path d="M2909 4677 c-64 -24 -102 -53 -211 -165 -126 -127 -151 -172 -151 -272 0 -124 -14 -106 601 -722 l557 -558 -1737 0 c-1722 0 -1738 0 -1792 -20 -74 -28 -139 -98 -161 -174 -13 -45 -16 -91 -13 -224 3 -145 6 -173 25 -213 25 -56 84 -118 138 -144 39 -20 75 -20 1793 -25 l1752 -5 -560 -560 c-617 -617 -604 -601 -603 -722 1 -96 31 -148 165 -279 140 -138 176 -159 278 -159 62 1 84 5 125 27 67 36 1953 1923 1981 1983 28 60 26 176 -5 236 -32 64 -1928 1958 -1985 1984 -52 23 -151 29 -197 12z"/></g></svg>
      </label>
    </div>
         <div class="clearfix mt-20"></div>
	<div class="row">
		<div class="col-sm-6">
		@if ($errors->any())
			@foreach ($errors->all() as $error)
				<div class="alert alert-danger fade in alert-dismissible" style="margin-bottom: 4px;"><a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a>{{$error}}</div>
			@endforeach
		@endif
		</div>
	</div>
	<div class="clearfix mt-20"></div>

  <ul class="nav nav-tabs">
    <li class="active"><a data-toggle="tab" href="#details_info">Details | info</a></li>
  </ul>

  <div class="tab-content w-100 p-0 border">
    <div id="details_info" class="tab-pane p-10 fade in active">
        {!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!}
        <div class="col-sm-12 p-0 pt-10">
            <div class="col-sm-3 pl-0 mb-20">
                <div class="border">
					<!--
                    @if($errors->has('featured_image'))
                    <div class="alert alert-danger alert-dismissible m-0" style="border-radius:0;"><a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>{{ $errors->first('featured_image') }}</div>
                    @endif
                    <img src="{{ url('/')}}/public/upload/no-image.png" class="img-responsive" />
                    <div class="clearfix"></div>
                    <div class="light_yellow_bg text-center p-10">
                        W:790 H:444
                        <input type="file" name="featured_image" class="filestyle">
                        <em>Maximum Upload Size : 1 MB <br />Upload Type : JPG, PNG, gif</em>
                    </div>
                    <div class="clearfix"></div>
					-->
                    <div class="col-sm-12 pt-10 pb-20" style="background:#ff6c0029;">
                        <div class="w-100 pt-10">
                        <div class="btn-group btn-group-toggle col-sm-6 p-0" data-toggle="buttons">
                          <label class="btn btn-outline-secondary w-100 <?php if(!empty($property->featured_project)){ echo ($property->featured_project == 1)? 'active': 'no-color'; } ?>">
                            <input type="radio" name="featured_property" value="1" class="toggle_click_blue" <?php if(!empty($property->featured_project)){ echo ($property->featured_project == 1)? 'checked="checkend"': ''; } ?>> Featured
                          </label>
                        </div>
                        <div class="col-sm-6 pr-0 pl-5">
                            @php $status = (!empty($property->status))? $property->status : 0 @endphp
                            <select name="status" class="w-100" style="padding: 5px;border-radius: 0;">
                            <option value="2" {{($status == 2)? 'selected' : ''}}>Draft</option>
                            <option value="1" {{($status == 1)? 'selected' : ''}}>Publish</option>
                            <option value="3" {{($status == 3)? 'selected' : ''}}>Content creation</option>
                            <option value="4" {{($status == 4)? 'selected' : ''}}>SOLD / Rented </option>
                            <option value="5" {{($status == 5)? 'selected' : ''}}>Archived</option>
                            <option value="0" {{($status == 0)? 'selected' : ''}}>Unpublish</option>
                        </select>
                        </div>
                        <div class="clearfix"></div>
                        <hr />
                        </div>
                    </div>
                </div>
                <div class="border mt-20 pb-20">
                    <div class="col-sm-12 pt-10"><strong>Video link</strong></div>
                    <div class="col-sm-12 pt-10">
                        <div class="col-sm-12 p-0"><input type="text" class="w-100" name="video_url" value="{{(!empty($property->video_url))? $property->video_url : old('video_url')}}"></div>
                    </div>
                </div>
                <div class="border mt-20 pb-20">
                    <div class="col-sm-6 pt-10"><strong>Details</strong></div>
                    <div class="clearfix"></div>
                    <div class="col-sm-12 pt-10 details">
                        <div id="edit_details">
                          <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label">DLD Permit</label>
                            <div class="col-sm-8"><input type="text" class="w-100" value="{{(!empty($property->dld_permit))? $property->dld_permit : old('dld_permit')}}" name="dld_permit" /></div>
                          </div>
                          <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label">Price</label>
                            <div class="col-sm-8">
                                <input type="text" class="col-sm-6 p-0" value="{{(!empty($property->price))? $property->price: old('price')}}" name="price">
                                <select name="currency_id" class="ml-15">
                                    <?php $currency = \App\Models\Currency::all(); ?>
                                    @foreach($currency as $c)
                                    <?php $cu_id = (!empty($cur->id))? $cur->id : ''; ?>
                                    <option value="{{$c->id}}" <?php if($c->id == $cu_id || $c->id == old('currency_id')){ echo 'selected="selected"'; }else{ echo ''; } ?>>{{$c->code}}</option>
                                    @endforeach
                                </select>
                            </div>
                          </div>
                          <div class="form-group w-100 pb-10">
                                <label class="col-sm-4 col-form-label">Ask to Price</label>
                                <div class="col-sm-8">
                                    <label class="radio-inline">
                                      <input type="radio" name="askprice" value="yes">Yes
                                    </label>
                                    <label class="radio-inline">
                                      <input type="radio" name="askprice" value="yes">No
                                    </label>
                                </div>
                            </div>
                          <!------------- Feedback May 16-2021 ------------>
						  <!--
                          <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label">Title deed </label>
                            <div class="col-sm-8"><input type="text" class="w-100" value="{{(!empty($property->title_deep))? $property->title_deep :old('title_deep')}}" name="title_deep" /></div>
                          </div>
                          <div class="form-group w-100">
                            <label class="col-sm-4 col-form-label">SPA number </label>
                            <div class="col-sm-8"><input type="text" class="w-100" value="{{(!empty($property->Spa_number))? $property->Spa_number: old('Spa_number')}}" name="Spa_number" /></div>
                          </div>-->
                          <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label">Listing Duration </label>
                            <div class="col-sm-8">
                                <div class="col-sm-12 p-0">
                                    From : <input type="date" class="date_input pull-right" value="{{(!empty($property->from_duration))? $property->from_duration : date('yy-m-d')}}" name="from_duration" />
                                </div>
                                <div class="col-sm-12 p-0">
                                    To : <input type="date" class="date_input pull-right" value="{{(!empty($property->to_duration))? $property->from_duration : date('Y-m-d', strtotime('+5 years'))}}" name="to_duration" />
                                </div>
                            </div>
                          </div>
                          <!--------- End May Feedback ------------->
                          <!--
                          <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label">Property Type</label>
                            <div class="col-sm-8">
                                <select name="property_type[]" class="w-100" multiple>
                                    @foreach($types as $type)
                                    <option value="{{$type->id}}">{{(!empty($type->types))? $type->types : ''}}</option>
                                    @endforeach
                            </select></div>
                          </div>
                          -->
                          <div class="form-group w-100">
                            <label class="col-sm-4 col-form-label p-0">Location</label>
                            <div class="col-sm-8">
                                <select  name="country_id" onchange="get_state(this.value)" class="w-100 mb-10">
        					      <option value="">Select Country</option>
        					      @foreach(get_country() as $country)
        					        <option value="{{ $country->id}}" <?php if($country->id ==old('country_id')){ echo 'selected'; } ?> > {{$country->name}}</option>
        					      @endforeach
        					    </select>
        				    </div>
        				</div>
        				<div class="form-group w-100">
                            <label class="col-sm-4 col-form-label p-0">City</label>
                            <div class="col-sm-8">
        					    <?php $country_id =  (!empty($_COOKIE['country']))? $_COOKIE['country'] : 250; ?>
        					    <select name="state_id" id="state_list" onchange="get_cities(this.value)" class="w-100 mb-10 record-count" record-count="{{(!empty($property->state_id))? 1 : 0}}">
        					      <option value=""> Select</option>
        					      <?php 
        					      $cid = (!empty($property->country))? $property->country : old('country_id');
        					      $get_city_data = get_city_d($cid);?>
        					      @foreach($get_city_data as $city)
        					        <option value="{{ $city->id}}" <?php if($city->id == old('state_id')){ echo 'selected'; } ?> > {{$city->name}}</option>
        					      @endforeach
        					    </select>
        					</div>
        				</div>
        				<div class="form-group w-100">
                            <label class="col-sm-4 col-form-label p-0">Community</label>
                            <div class="col-sm-8">
        					    <select  name="city_id" id="city_list" onchange="get_community(this.value)" class="w-100 mb-10 record-count" record-count="{{(!empty($property->city_id))? 1 : 0}}">
            					      <option value="">Select</option>
            					      <?php 
            					      $sid = (!empty($property->state_id))? $property->state_id : old('state_id');
            					      $get_community_data = get_community_d($sid);?>
        					      @foreach($get_community_data as $community)
        					        <option value="{{ $community->id}}" <?php if($community->id == old('city_id')){ echo 'selected'; } ?> > {{$community->name}}</option>
        					      @endforeach
            					</select>
            				</div>
            			</div>
            			<div class="form-group w-100">
                            <label class="col-sm-4 col-form-label p-0">Sub Community</label>
                            <div class="col-sm-8">
                                <select name="community_id" id="community_list" onchange="get_sub_community(this.value)" class="w-100 mb-10 record-count" record-count="{{(!empty($property->community_id))? 1 : 0}}">
            					      <option value="">Select Sub Community</option>
            					      <?php 
            					      $cumid = (!empty($property->city_id))? $property->city_id : old('city_id');
            					      $get_sub_community_data = get_sub_community_d($cumid);?>
        					      @foreach($get_sub_community_data as $scommunity)
        					        <option value="{{ $scommunity->id}}" <?php if($scommunity->id == old('community_id')){ echo 'selected'; } ?> > {{$scommunity->name}}</option>
        					      @endforeach
            					</select>
            			    </div>
            			</div>
            			<div class="form-group w-100">
                            <label class="col-sm-4 col-form-label p-0">Project</label>
                            <div class="col-sm-8">
					            <select name="sub_community_id" id="sub_community_list" class="w-100 mb-10 record-count" record-count="<?php if(!empty($property->sub_community_id)){ echo 1;}else if(!empty($property->building)){ echo 1;}else{ echo 0; } ?>">
            					      <option value="">Select Project</option>
            					      <?php 
            					      $scuid = (!empty($property->community_id))? $property->community_id : old('community_id');
            					      $get_project_data = get_project_d($scuid); ?>
        					      @foreach($get_project_data as $pd)
        					        <option value="{{ $pd->id}}" <?php if($pd->id == old('sub_community_id')){ echo 'selected'; } ?> > {{$pd->name}}</option>
        					      @endforeach
            					</select>
                                <input type="text" style="{{(!empty($property->sub_community_id))? 'display:none' : '' }}" id="new_project_name" placeholder="Enter Project Name" value="{{(!empty($property->building))? $property->building : old('building')}}" name="building" class="w-100 mb-10">
                            </div>
                          </div>
                          <!--
                            <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label">Unit number</label>
                            <div class="col-sm-8">
                                <input type="text" placeholder="Unit number" value="{{(!empty($property->unit))? $property->unit :''}}" name="unit" class="w-100" required />
                                </div>
                            </div>
                            -->
                            <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label">Bedrooms</label>
                            <div class="col-sm-8">
                                <input name="bedrooms" class="w-100" value="{{(!empty($property->bedroom))? $property->bedroom : old('bedrooms')}}" />
                            </div>
                            </div>
                            <!--
                            <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label">Bathrooms</label>
                            <div class="col-sm-8">
                                <select name="bathrooms" class="w-100">
                                    @for($b=1;$b<=20; $b++)
                                    <option value="{{$b}}">{{$b}}</option>
                                    @endfor
                                </select>
                            </div>
                            </div>-->
                            <div class="form-group w-100 pb-10">
                                <label class="col-sm-4 col-form-label">Built up Area</label>
                                <div class="col-sm-8">
                                    <input type="text" placeholder="Build up Area" value="{{(!empty($property->area))? $property->area : old('area')}}" name="area" class="col-sm-6">
                                    <select name="area_size" style="margin-left:6px;" class="col-sm-5 ml-4">
                                        <?php $unit = \App\Models\Minareaunit::all(); ?>
                                        @foreach($unit as $u)
                                        <option value="{{$u->id}}" <?php if($u->id == old('area_size')){ echo 'selected'; } ?>>{{(!empty($u->name))? $u->name :''}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                          <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label">Lifestyle</label>
                            <div class="col-sm-8">
                                <select name="lifestyle_id[]" class="w-100" multiple>
                                    @foreach($lifestyles as $lifestyle)
                                        <option value="{{$lifestyle->id}}">{{(!empty($lifestyle->name))? $lifestyle->name :''}}</option>
                                    @endforeach
                                </select>
                            </div>
                          </div>
                        </div>
                    </div>
                </div>
                <div class="border mt-20 mb-20 pb-20">
                    <div class="col-sm-6 pt-10"><strong>Agent</strong></div>
                    
                    <div class="clearfix"></div>
                    
                    <div class="clearfix"></div>
                    <div class="col-sm-12 pt-10 details" id="edit_agent">
                        <select name="agent_id" class="w-100">
                            @foreach($agents as $agent)
                                <option value="{{$agent->id}}" <?php if($agent->id == old('agent_id')){ echo 'selected'; } ?>>{{$agent->full_name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-sm-9 p-0">
                <div class="border">
                    <div class="col-sm-12 pt-10">
                        <?php $listing_type = (!empty($property->listing_type))? $property->listing_type : old('listing_type'); ?>
                        @php $project_type = '';@endphp
                        @if($listing_type =='Rental')
                        @php $project_type = 'For Rent';@endphp
                        @endif
                        @if($listing_type =='Resale')
                        @php $project_type = 'For Sale';@endphp
                        @endif
                        @if($listing_type =='Off plan')
                        @php $project_type = 'New Project';@endphp
                        @endif
                        <dl class="record-count" record-count="{{(!empty($property->listing_type))? 1 : 0}}">
                            <dt>Listing type</dt>
                            <dd>
                                <label class="radio-inline">
                                  <input type="radio" name="listing_type" value="Rental" {{($listing_type == 'Rental')? 'checked' : '' }}>For Rent
                                </label>
                                <label class="radio-inline">
                                  <input type="radio" name="listing_type" value="Resale" {{($listing_type == 'Resale')? 'checked' : '' }}>For Sale
                                </label>
                                <label class="radio-inline">
                                      <input type="radio" name="listing_type" value="Off plan" {{($listing_type == 'Off plan')? 'checked' : '' }}>New Project
                                </label>
                            </dd>
                        </dl>
                        <?php $occupancy = (!empty($property->occupancy))? $property->occupancy : old('occupancy'); ?>
                        <dl class="record-count" id="ltype_subcat" record-count="{{(!empty($property->occupancy))? 1 : 0}}">
                            <!--<dt>Occupancy</dt>-->
                            <dd>
                                <label class="radio-inline hidden" id="occ_vacant">
                                  <input type="radio" name="occupancy" value="Vacant" {{($occupancy == 'Vacant')? 'checked' : '' }}>Vacant
                                </label>
                                <label class="radio-inline hidden" id="occ_tenanted">
                                  <input type="radio" name="occupancy" value="Tenanted" {{($occupancy == 'Tenanted')? 'checked' : '' }}>Tenanted
                                </label>
                                <label class="radio-inline hidden" id="occ_tenanted_with_date">
                                  <input type="radio" name="occupancy" value="Tenanted" {{($occupancy == 'Tenanted')? 'checked' : '' }}>Tenanted &nbsp; <input type="month" name="vacating_date" value="{{(!empty($property->vacating_date))? date('Y-m', strtotime($property->vacating_date)) : date('Y-m')}}">
                                </label>
                                <label class="radio-inline hidden" id="occ_owner_occupied">
                                  <input type="radio" name="occupancy" value="Owner Occupied" {{($occupancy == 'Owner Occupied')? 'checked' : '' }}>Owner Occupied
                                </label>
                                <label class="radio-inline hidden" id="occ_under_construct">
                                  <input type="radio" name="occupancy" value="under construction" {{($occupancy == 'under construction')? 'checked' : '' }}>under construction &nbsp; <input type="month" name="completion_date" value="{{(!empty($property->completion_date))? date('Y-m', strtotime($property->completion_date)) : date('Y-m')}}">
                                </label>
                                <label class="radio-inline hidden" id="occ_ready_to_move">
                                  <input type="radio" name="occupancy" value="Ready to move" {{($occupancy == 'Ready to move')? 'checked' : '' }}>Ready to move-in
                                </label>
                            </dd>
                        </dl>
                        <?php $exclusive_status = (!empty($property->exclusive_status))? $property->exclusive_status : old('exclusive_status'); ?>
                        <dl class="record-count" record-count="{{(!empty($property->exclusive_status))? 1 : 0}}">
                            <dt>Exclusive status</dt>
                            <dd>
                                <label class="radio-inline">
                                  <input type="radio" name="exclusive_status" value="Exclusive" {{($exclusive_status == 'Exclusive')? 'checked' : '' }}>Exclusive
                                </label>
                                <label class="radio-inline">
                                  <input type="radio" name="exclusive_status" value="Non-Exclusive" {{($exclusive_status == 'Non-Exclusive')? 'checked' : '' }}>Non- Exclusive
                                </label>
                                <label class="radio-inline">
                                  <input type="radio" name="exclusive_status" value="Pocket listing" {{($exclusive_status == 'Pocket listing')? 'checked' : '' }}>Pocket listing
                                </label>
                                <label class="radio-inline">
                                  <input type="radio" name="exclusive_status" value="Off Market" {{($exclusive_status == 'Off Market')? 'checked' : '' }}>Off Market
                                </label>
                            </dd>
                        </dl>
                    </div>
                    
                </div>
                <div class="border mt-20 pb-20">
                    <div class="col-sm-6 pt-10"><strong>Title & Description</strong></div>
                    <div class="col-sm-12 pt-10">
                        <div class="col-sm-2 pl-0">Title (H1)</div>
                        <div class="col-sm-10 p-0"><input type="text" class="w-100" name="property_name" value="{{old('property_name')}}" /></div>
                    </div>
                    <div class="col-sm-12 pt-10">
                        <div class="col-sm-2 pl-0">Description (P)</div>
                        <div class="col-sm-10 p-0"><textarea id="editor1" name="description" value="" class="form-control">{{old('description')}}</textarea></div>
                    </div>
                </div>
				<div class="border mb-20 pb-20" style="overflow: hidden;">
                    <div class="col-sm-6 pt-10"><strong>Seo</strong></div>
                    <div class="clearfix"></div>
                    <div class="col-sm-12 pt-10 details">
					<?php
					if(!empty(old('keyword'))){
					$keyword = old('keyword');
					}elseif(!empty($property->keyword)){
					 $keyword = $property->keyword;
					}else{
						$keyword = '';
					}
					
					if(!empty(old('seo_title'))){
					$stitle = old('seo_title');
					}elseif(!empty($property->seo_title)){
					$stitle = $property->seo_title;
					}else{
						$stitle = '';
					}
					
					if(!empty(old('meta_description'))){
					$sdesc = old('meta_description');
					}elseif(!empty($property->meta_description)){
					$sdesc = $property->meta_description;
					}else{
						$sdesc = '';
					}
					?>
                    <!--- Rank Math seo -->
					<div class="rank-math-editor">
						<div class="form-group field-group">
							<label class="control-label" for="rank-math-editor-title">Title</label>
							<span class="length-indicator-wrapper" id="title_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">60</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
							<input name="seo_title" id="seo_title" value="{{(!empty($stitle))? $stitle : ''}}" type="text" class="form-control" />
							<p class="small">This is what will appear in the first line when this shows up in the search results.</p>
						</div>
						<div class="form-group field-group">
							<label class="control-label" for="rank-math-editor-permalink">Permalink</label>
							<span class="length-indicator-wrapper" id="slug_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">75</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
							<input type="text" id="slug" name="property_slug" placeholder="permalink & Slug" value="{{(!empty($property->property_slug))? $property->property_slug : old('property_slug')}}" class="form-control">
							<p class="small">This is the unique URL of this page, displayed below the title in the search results.</p>
						</div>
						<div class="form-group field-group">
						  <label class="control-label" for="pwd">Description</label>
						  <span class="length-indicator-wrapper" id="desc_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">160</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
						  <textarea class="form-control" id="seo_description" name="meta_description">{{(!empty($sdesc))? $sdesc : ''}}</textarea>
							<p class="small">This is what will appear as the description when this shows up in the search results.</p>
						</div> 
						<div class="form-group field-group">
							<label class="control-label" for="rank-math-editor-keyword">Focus Keyword</label>
							<span class="length-indicator-wrapper" id="keword_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">100</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
							<div class="tags_contains">
								<input name="keyword" id="seo_keywork" data-role="tagsinput" value="{{(!empty($keyword))? $keyword : ''}}" type="text" class="form-control" />
							</div>
							<div class="rank-math-checklist">
								<ul>
									<li class="check_title">
										<div class="check-fail">
											<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" stroke="#f29c96" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
											<span>Add Focus Keyword to the SEO title.</span>
										</div>
										<div class="check-pass hidden">
											<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22 11.08V12C21.9988 14.1564 21.3005 16.2547 20.0093 17.9818C18.7182 19.709 16.9033 20.9725 14.8354 21.5839C12.7674 22.1953 10.5573 22.1219 8.53447 21.3746C6.51168 20.6273 4.78465 19.2461 3.61096 17.4371C2.43727 15.628 1.87979 13.4881 2.02168 11.3363C2.16356 9.18455 2.99721 7.13631 4.39828 5.49706C5.79935 3.85781 7.69279 2.71537 9.79619 2.24013C11.8996 1.7649 14.1003 1.98232 16.07 2.85999M22 3.99999L12 14.01L9.00001 11.01" stroke="#79c979" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
											<span>Hurray! You're using Focus Keyword in the SEO Title.</span>
										</div>
									</li>
									<li class="check-desc">
										<div class="check-fail">
											<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" stroke="#f29c96" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
											<span>Add Focus Keyword to your SEO Meta Description.</span>
										</div>
										<div class="check-pass hidden">
											<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22 11.08V12C21.9988 14.1564 21.3005 16.2547 20.0093 17.9818C18.7182 19.709 16.9033 20.9725 14.8354 21.5839C12.7674 22.1953 10.5573 22.1219 8.53447 21.3746C6.51168 20.6273 4.78465 19.2461 3.61096 17.4371C2.43727 15.628 1.87979 13.4881 2.02168 11.3363C2.16356 9.18455 2.99721 7.13631 4.39828 5.49706C5.79935 3.85781 7.69279 2.71537 9.79619 2.24013C11.8996 1.7649 14.1003 1.98232 16.07 2.85999M22 3.99999L12 14.01L9.00001 11.01" stroke="#79c979" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
											<span>Focus Keyword in the SEO Meta Description.</span>
										</div>
									</li>
									<li class="check-url">
										<div class="check-fail">
											<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" stroke="#f29c96" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
											<span>Use Focus Keyword in the URL.</span>
										</div>
										<div class="check-pass hidden">
											<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22 11.08V12C21.9988 14.1564 21.3005 16.2547 20.0093 17.9818C18.7182 19.709 16.9033 20.9725 14.8354 21.5839C12.7674 22.1953 10.5573 22.1219 8.53447 21.3746C6.51168 20.6273 4.78465 19.2461 3.61096 17.4371C2.43727 15.628 1.87979 13.4881 2.02168 11.3363C2.16356 9.18455 2.99721 7.13631 4.39828 5.49706C5.79935 3.85781 7.69279 2.71537 9.79619 2.24013C11.8996 1.7649 14.1003 1.98232 16.07 2.85999M22 3.99999L12 14.01L9.00001 11.01" stroke="#79c979" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
											<span>Focus Keyword used in the URL.</span>
										</div>
									</li>
									<li class="check-content">
										<div class="check-fail">
											<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" stroke="#f29c96" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
											<span>Use Focus Keyword in the content.</span>
										</div>
										<div class="check-pass hidden">
											<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22 11.08V12C21.9988 14.1564 21.3005 16.2547 20.0093 17.9818C18.7182 19.709 16.9033 20.9725 14.8354 21.5839C12.7674 22.1953 10.5573 22.1219 8.53447 21.3746C6.51168 20.6273 4.78465 19.2461 3.61096 17.4371C2.43727 15.628 1.87979 13.4881 2.02168 11.3363C2.16356 9.18455 2.99721 7.13631 4.39828 5.49706C5.79935 3.85781 7.69279 2.71537 9.79619 2.24013C11.8996 1.7649 14.1003 1.98232 16.07 2.85999M22 3.99999L12 14.01L9.00001 11.01" stroke="#79c979" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
											<span>Focus Keyword used in the content.</span>
										</div>
									</li>
									<li class="check-content-count">
										<div class="check-fail">
											<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" stroke="#f29c96" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
											<span>Content is <span class="desc_cou"></span> words long. Consider using at least 600 words.</span>
										</div>
										<div class="check-pass hidden">
											<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22 11.08V12C21.9988 14.1564 21.3005 16.2547 20.0093 17.9818C18.7182 19.709 16.9033 20.9725 14.8354 21.5839C12.7674 22.1953 10.5573 22.1219 8.53447 21.3746C6.51168 20.6273 4.78465 19.2461 3.61096 17.4371C2.43727 15.628 1.87979 13.4881 2.02168 11.3363C2.16356 9.18455 2.99721 7.13631 4.39828 5.49706C5.79935 3.85781 7.69279 2.71537 9.79619 2.24013C11.8996 1.7649 14.1003 1.98232 16.07 2.85999M22 3.99999L12 14.01L9.00001 11.01" stroke="#79c979" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
											<span>Content is <span class="desc_cou"></span> words long. Good job!</span>
										</div>
									</li>
								</ul>
							</div>
						</div>
						<!--
						<div class="form-group field-group">
							<label class="control-label" for="rank-math-editor-title">Conalical</label>
							<input name="canonical_tags" id="canonical_tags" value="{{(!empty($property->canonical_tags))? $property->canonical_tags : old('canonical_tags')}}" type="text" placeholder="Canonical tags" class="form-control" />
							<p class="small">This is a Conalical Tags.</p>
						</div>-->
					</div>
					<!--- End Rank Math seo  -->         
                    </div>
                </div>
            
            </div>
		</div>
        <div class="clearfix"></div>
        <div class="gray_bg">
		@if(iupcheck('publish', 'property') == 1)
		<button type="submit" class="btn color-gray go_btn">Save and continue</button> 
		@endif
		&nbsp;<button type="reset" class="btn color-gray go_btn">Cancel</button></div>
        </form>
    </div>
  </div>
</div>
<script src="//cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<script type="text/javascript">
     CKEDITOR.replace( 'editor1', {
filebrowserUploadUrl: "{{route('ckeditor.upload', ['_token' => csrf_token() ])}}",
filebrowserUploadMethod: 'form'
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
                  }
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    function copyToClipboard(element) {
         var $temp = $("<input>");
         $("body").append($temp);
         $temp.val($(element).html()).select();
         document.execCommand("copy");
         $temp.remove();
    }
    $(document).ready(function() {
        if($("input[name='listing_type']:checked").val()){
            var chkval = $("input[name='listing_type']:checked").val();
            
            if(chkval == 'Rental'){
                $('#occ_vacant').show();
                $('#occ_tenanted_with_date').show();
                $('#occ_owner_occupied').show();
            }
            if(chkval == 'Resale'){
                $('#occ_vacant').show();
                $('#occ_tenanted').show();
                $('#occ_owner_occupied').show();
            }
            if(chkval == 'Off plan'){
                $('#occ_under_construct').show();
                $('#occ_ready_to_move').show();
            }
        }else{
            $('#ltype_subcat').hide();
        }
        $('input:radio[name="listing_type"]').change(function(){
            $('#ltype_subcat').show();
            var chkval = $(this).val();
            if(chkval == 'Rental'){
                $('#occ_tenanted').hide();
                $('#occ_under_construct').hide();
                $('#occ_ready_to_move').hide();
                
                $('#occ_vacant').show();
                $('#occ_tenanted_with_date').show();
                $('#occ_owner_occupied').show();
            }
            if(chkval == 'Resale'){
                $('#occ_tenanted_with_date').hide();
                $('#occ_under_construct').hide();
                $('#occ_ready_to_move').hide();
                
                $('#occ_vacant').show();
                $('#occ_tenanted').show();
                $('#occ_owner_occupied').show();
            }
            if(chkval == 'Off plan'){
                $('#occ_vacant').hide();
                $('#occ_tenanted').hide();
                $('#occ_owner_occupied').hide();
                $('#occ_tenanted_with_date').hide();
                
                $('#occ_under_construct').show();
                $('#occ_ready_to_move').show();
            }
    });
    //////////////////////////////////////////////////////////////////////////
    $('.number_only').keyup(function(event) {
      // skip for arrow keys
      if(event.which >= 37 && event.which <= 40) return;
    
      // format number
      $(this).val(function(index, value) {
        return value
        .replace(/\D/g, "")
        .replace(/\B(?=(\d{3})+(?!\d))/g, ",")
        ;
      });
    });
    /////////////////////////////////////////////////////////////////////
    });
</script>
@endsection
