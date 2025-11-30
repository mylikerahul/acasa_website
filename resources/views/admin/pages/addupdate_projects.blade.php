@extends("admin.admin_app")
@section("content")
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<style>
.select2-container{width: 100% !important;}
.select2-results__option[aria-selected=true]:before{font-family:fontAwesome;content: "\f00c";color: #fff;background-color: #000;border: 0;display: inline-block;padding-left: 3px;padding-right: 3px;font-size: 10px;padding-top: 2px;padding-bottom: 2px;margin-right: 5px;}
.select2-container--default.select2-container--open.select2-container--below .select2-selection--multiple {border-radius: 0px;}
.select2-container .select2-search--inline{width:100% !important; }
.select2-container--default.select2-container--focus .select2-selection--multiple, 
.select2-container--default .select2-selection--multiple.select2-selection--clearable{display: flow-root !important;}
.select2-container--open .select2-dropdown--below {border-radius: 0px;width: auto !important;font-size: 10px;box-shadow: 0 0 10px rgba(0,0,0,0.5);}
.save_all{position: absolute;bottom: 33px;right: 10px;padding: 8px 55px;font-size: 15px;border-radius: 24px;background: #03034c !important;}
.go_btn{border: 1px solid #ccc !important;}
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&display=swap');
@font-face {font-family: "inter"; src: url('https://www.acasa.ae/public/emailer/Inter-Regular.ttf'); }
.f-play{font-family: 'Playfair Display', serif;}
.fs-inter{font-family: 'Inter', sans-serif !important;}
a{text-decoration:none !important; }
.footer a{color:#fff !important;text-decoration:none !important;}
.fs-12{font-size: 12px; line-height: 18px;} .fs-14{font-size: 14px; line-height: 20px;} .fs-64{font-size: 64px; line-height: 70px;}
.c-54{color: #545454;} .c-75{color: #757575;} .c-14{color: #141414;}
.text-center{text-align: center;}
.p-0{padding: 0px;}
.m-0{margin: 0px;}
.fs-20{font-size: 20px;}
</style>
<div id="main" class="relative">
    <?php 
        $_country = get_country_id($property->country); 
        $_city = get_city_data($property->state_id); 
        $_community = get_community_data($property->city_id); 
        $_sub_community = get_sub_community_data($property->community_id);
        $_project = get_project_data($property->sub_community_id); 
        $pn = (!empty($_project->name))? $_project->name: '';
        $pname = (!empty($_project->name))? ' > '.$_project->name: '';
        $proj_name = '';
        if(!empty($pn)){
            $proj_name = $pn;
        }else if(!empty($property->BuildingName)){
            $proj_name = $property->BuildingName;
        }else if(!empty($_sub_community->name)){
            $proj_name = $_sub_community->name;
        }else if(!empty($_community->name)){
            $proj_name = $_community->name;
        }
        if(!empty($proj_name)){
            $proj_name = $proj_name;
        }else{
            $proj_name = (!empty($property->ProjectName))? $property->ProjectName : 'untitled';
        }
    ?>
    <h5>Listing ID #{{$property->id}}. {{(!empty($property->unit))? $property->unit: ''}}{{(!empty($property->RefNumber))? $property->RefNumber: ''}} {{$proj_name}}</h5>
    <div class="btn-group pull-left">
        <a class="btn btn-secondary" style="color:#000;" href="@if(!empty($previous->id)) {{ url('admin/projects/edit/'.Crypt::encryptString($previous->id)) }} @else # @endif"> <svg style="transform: rotate(180deg);" version="1.0" xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 512.000000 512.000000"  preserveAspectRatio="xMidYMid meet"><g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)" fill="#fff" stroke="none"><path d="M2909 4677 c-64 -24 -102 -53 -211 -165 -126 -127 -151 -172 -151 -272 0 -124 -14 -106 601 -722 l557 -558 -1737 0 c-1722 0 -1738 0 -1792 -20 -74 -28 -139 -98 -161 -174 -13 -45 -16 -91 -13 -224 3 -145 6 -173 25 -213 25 -56 84 -118 138 -144 39 -20 75 -20 1793 -25 l1752 -5 -560 -560 c-617 -617 -604 -601 -603 -722 1 -96 31 -148 165 -279 140 -138 176 -159 278 -159 62 1 84 5 125 27 67 36 1953 1923 1981 1983 28 60 26 176 -5 236 -32 64 -1928 1958 -1985 1984 -52 23 -151 29 -197 12z"/></g></svg></a>
        <a class="btn btn-secondary" style="color:#000;" href="<?php if(!empty($next->id)){ ?> {{ url('admin/projects/edit/'.Crypt::encryptString($next->id)) }}<?php }else{ echo '#'; } ?>"> <svg version="1.0" xmlns="http://www.w3.org/2000/svg" width="18" height="20" viewBox="0 0 512.000000 512.000000"  preserveAspectRatio="xMidYMid meet"><g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)" fill="#fff" stroke="none"><path d="M2909 4677 c-64 -24 -102 -53 -211 -165 -126 -127 -151 -172 -151 -272 0 -124 -14 -106 601 -722 l557 -558 -1737 0 c-1722 0 -1738 0 -1792 -20 -74 -28 -139 -98 -161 -174 -13 -45 -16 -91 -13 -224 3 -145 6 -173 25 -213 25 -56 84 -118 138 -144 39 -20 75 -20 1793 -25 l1752 -5 -560 -560 c-617 -617 -604 -601 -603 -722 1 -96 31 -148 165 -279 140 -138 176 -159 278 -159 62 1 84 5 125 27 67 36 1953 1923 1981 1983 28 60 26 176 -5 236 -32 64 -1928 1958 -1985 1984 -52 23 -151 29 -197 12z"/></g></svg> </a>
    </div>
    <div id="noti_text" style="width: 90%;padding-top: 8px;"></div>
    <div class="clearfix"></div>
    <?php
     $publish_class = '';$done = '';$unpublish_class = '';$content_class='';$archive_class='';$seo_class='';$draft_class='';$sold_class='';$lost_class='';
     $status = (!empty($property->status))? $property->status : 0;
     
     if($status == 1){$publish_class = 'current done'; $done = 'done';}
     if($status == 2){$draft_class = 'current done';}
     if($status == 3){$content_class = 'current done';}
     if($status == 4){$seo_class = 'current done';}
     if($status == 5){$archive_class = 'current done';}
     if($status == 6){$unpublish_class = 'current done';}
     if($status == 7){$sold_class = 'current done';}
     if($status == 8){$lost_class = 'current done';}
    ?>
    <div class="wrapper">	
        <div class="arrow-steps clearfix mb-20">
			<div class="step step1 {{$draft_class}} {{$done}}" data-id="2"> <span> Draft</span> </div>
			<div class="step step2 {{$content_class}} {{$done}}" data-id="3"> <span>Content</span> </div>
			<div class="step step2 {{$seo_class}} {{$done}}" data-id="4"> <span>Seo</span> </div>
			<div class="step step2 {{$sold_class}} {{$done}}" data-id="7"> <span>Sold</span> </div>
			<div class="step step5 {{$archive_class}} {{$done}}" data-id="5"> <span>Archive</span> </div>
			<div class="step step4 {{$lost_class}} {{$done}}" data-id="8"> <span>Lost</span> </div>
			<div class="step step6 {{$unpublish_class}} {{$done}}" data-id="6"> <span>Unpublish</span> </div>
			<div class="step step6 {{$publish_class}}" data-id="1"> <span>Publish</span> </div>
		</div>
		@if(iupcheck('publish', 'project') == 1 && (session()->get('tab') == '' || session()->get('tab') == 'details_info'))
		<button id="save_all" type="button" class="btn blue_btn go_btn save_all"> Save All </button>
		@endif
			<!-- Button trigger modal -->
			<button type="button" id="save_all_alert" class="hidden" data-toggle="modal" data-target="#save_alert">Save all</button>
			<!-- Modal -->
			<div class="modal fade" id="save_alert" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			  <div class="modal-dialog" role="document">
				<div class="modal-content">
				  <div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Save and continue</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					  <span aria-hidden="true">&times;</span>
					</button>
				  </div>
				  <div class="modal-body">
					Do you want to save your changes ?
				  </div>
				  <div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					<button type="button" id="save_all_changes" class="btn btn-primary">Save changes</button>
				  </div>
				</div>
			  </div>
			</div>
    </div>
    <div class="clearfix"></div>
    <div id="lost" class="hidden" style="font-size: 12px;">
        <dl>
            <dd>
                <label class="radio-inline">
                  <input type="radio" name="lost_reson" value="Client Cancelled">Client Cancelled
                </label>
                <label class="radio-inline">
                  <input type="radio" name="lost_reson" value="reduce-price">Client wont reduce the price
                </label>
                <label class="radio-inline">
                  <input type="radio" name="lost_reson" value="form_a_expired">FORM A expired
                </label>
                <label class="radio-inline">
                  <input type="radio" name="lost_reson" value="sold_by_competing">Sold by competing agency
                </label>
            </dd>
        </dl>
    </div>
    <div id="rent" class="hidden" style="font-size: 12px;">
        <dl>
            <dd>
                <label class="radio-inline">
                  <input type="radio" name="rent_reson" value="Client Cancelled">Client Cancelled
                </label>
                <label class="radio-inline">
                  <input type="radio" name="rent_reson" value="reduce-price">Client wont reduce the price
                </label>
                <label class="radio-inline">
                  <input type="radio" name="rent_reson" value="form_a_expired">FORM A expired
                </label>
                <label class="radio-inline">
                  <input type="radio" name="rent_reson" value="rent_by_competing">Rented by competing agency
                </label>
                <label class="radio-inline">
                  <input type="radio" name="rent_reson" value="rent_by_direct_landlord">Rented by Direct landlord
                </label>
            </dd>
        </dl>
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
    <li class="@if(session()->has('tab')){{ (session()->get('tab') == 'details_info')? 'active'  : '' }}@else {{'active'}}@endif"><a data-toggle="tab" href="#details_info">Details | info</a></li>
    <li class="@if(session()->has('tab')){{ (session()->get('tab') == 'pricing')? 'active'  : '' }}@endif"><a data-toggle="tab" href="#pricing">Pricing</a></li>
    <li class="@if(session()->has('tab')){{ (session()->get('tab') == 'assignment')? 'active'  : '' }}@endif"><a data-toggle="tab" href="#assignment">Assignment</a></li>
    <li class="@if(session()->has('tab')){{ (session()->get('tab') == 'locations')? 'active'  : '' }}@endif"><a data-toggle="tab" href="#locations">Location</a></li>
    <li class="@if(session()->has('tab')){{ (session()->get('tab') == 'facilities')? 'active'  : '' }}@endif"><a data-toggle="tab" href="#facilities">Facilities</a></li>
    <li class="@if(session()->has('tab')){{ (session()->get('tab') == 'emailer')? 'active'  : '' }}@endif"><a data-toggle="tab" href="#emailer">Emailer</a></li>
  </ul>
  <div class="tab-content w-100 p-0 border">
    <div id="details_info" class="tab-pane p-10 fade @if(session()->has('tab')){{ (session()->get('tab') == 'details_info')? 'active'  : '' }}@else {{'in active'}}@endif">
        {!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!}
		<div class="col-sm-12 p-0 pt-10">
            <div class="col-sm-3 pl-0 mb-20">
                <div class="border">
                    <div class="col-sm-12 pt-10 pb-20" style="background:#ff6c0029;">
                      <div class="w-100 pt-10">
                          
                        <div class="btn-group btn-group-toggle col-sm-12 p-0" data-toggle="buttons">
                          <label class="btn btn-outline-secondary w-100 fs-12 <?php if(!empty($property->featured_project)){ echo ($property->featured_project == 1)? 'active': 'no-color'; }else{ echo 'no-color';} ?>">
                            <input type="checkbox" name="featured_property" value="1" class="toggle_click_blue" <?php if(!empty($property->featured_project)){ echo ($property->featured_project == 1)? 'checked="checkend"': ''; } ?>> Featured
                          </label>
                        </div>
                        <input type="hidden" name="status" id="project_status" value="{{$status}}" />
                        <div class="btn-group btn-group-toggle w-100 pt-10 text-center" data-toggle="buttons">
                          <label class="btn btn-outline-secondary col-sm-6 fs-12 <?php if(!empty($property->verified)){ echo ($property->verified == 1)? 'active': 'no-color'; }else{ echo 'no-color';} ?>">
                            <input type="radio" name="verified" value="1" class="toggle_click_blue" <?php if(!empty($property->verified)){ echo ($property->verified == 1)? 'checked="checked"': ''; } ?>>Verified
                          </label>
                          <label class="btn btn-outline-secondary col-sm-5 fs-12 <?php if(!empty($property->verified)){ echo ($property->verified == 2)? 'active': 'no-color'; } ?>">
                            <input type="radio" name="verified" value="2" class="toggle_click_blue" <?php if(!empty($property->verified)){ echo ($property->verified == 2)? 'checked="checked"': ''; } ?>>Not Verified
                          </label>
                        </div>
                        <div class="w-100 pt-10">
                            <?php 
                            $link = '';
                            $commu = (!empty($property->BuildingName))? $property->BuildingName : '';
                            if(!empty($property->city_id)){
                            $cid = get_community_data($property->city_id);
                            $commu = (!empty($cid['name']))? $cid['name'] : '';
                            }
                            $commu = str_replace(' ', '-', strtolower($commu));
                            $link = url('dubai/'.$commu.'/'.$property->project_slug.'/');
                            ?>
                        <a href="{{ $link }}" target="_blank" style="color:#000;" class="btn btn-outline-secondary w-100 color-white">View on web</a>
                        <p id="texttocopy" style="display:none;">{{ $link }}</p>
                        </div>
                        <div class="input-group w-100 pt-10">
                            <input type="text" class="form-control web_link" placeholder="web URL" id="web_link" aria-label="{{ $link }}" value="{{ $link }}" aria-describedby="basic-addon2">
                            <div class="input-group-append copy_icon" style="cursor: pointer;" onclick="copyToClipboard('#texttocopy')">
                                    <span class="input-group-text" id="basic-addon2"><i class="fa fa-files-o" aria-hidden="true"></i></span>
                            </div>
                        </div>
						
						<div class="btn-group btn-group-toggle w-100 pt-10 text-center" data-toggle="buttons">
                          <label class="btn btn-outline-secondary col-sm-6 fs-12 <?php if(!empty($property->template)){ echo ($property->template == 1)? 'active': 'no-color'; }else{ echo 'no-color';} ?>">
                            <input type="radio" name="template" value="1" class="toggle_click_blue" <?php if(!empty($property->template)){ echo ($property->template == 1)? 'checked="checked"': ''; } ?>>Default Template
                          </label>
                          <label class="btn btn-outline-secondary col-sm-5 fs-12 <?php if(!empty($property->template)){ echo ($property->template == 2)? 'active': 'no-color'; } ?>">
                            <input type="radio" name="template" value="2" class="toggle_click_blue" <?php if(!empty($property->template)){ echo ($property->template == 2)? 'checked="checked"': ''; } ?>>Template 1
                          </label>
                        </div>
						
                        </div>
                    </div>
                </div>
                <div class="border mt-20 pb-20">
                    <div class="col-sm-12 pt-10"><strong>Video link</strong></div>
                    <div class="col-sm-12 pt-10">
                        <div class="col-sm-12 p-0"><input type="text" class="w-100 record-count" name="video_url" record-count="{{(!empty($property->video_url))? 1 : 0}}" value="{{(!empty($property->video_url))? $property->video_url : old('video_url')}}"></div>
                    </div>
                </div>  
				<div class="border mt-20 pb-20">
                    <div class="col-sm-12 pt-10"><strong>Whatsapp Text</strong></div>
                    <div class="col-sm-12 pt-10">
                        <div class="col-sm-12 p-0"><input type="text" class="w-100 record-count" name="whatsapp_url" record-count="{{(!empty($property->whatsapp_url))? 1 : 0}}" value="{{(!empty($property->whatsapp_url))? $property->whatsapp_url : old('whatsapp_url')}}"></div>
                    </div>
                </div> 				
                <div class="border mt-20 pb-20">
                    <div class="col-sm-6 pt-10"><strong>Details</strong></div>
                    <div class="col-sm-6 pull-right pt-10">
                        <a style="color:#000;" id="details_edit" href="javascript:void(0)"><i class="fa fa-pencil pull-right" aria-hidden="true"></i></a>
                        <a id="details_view" style="color:#000;display:none;" href="javascript:void(0)"><i class="fa fa-eye pull-right" aria-hidden="true"></i></a>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-sm-12 pt-10 details">
                        <div id="view_details">
                          <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Published on</label>
                            <div class="col-sm-8">{{$property->created_at}}</div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Updated on</label>
                            <div class="col-sm-8">{{$property->updated_at}}</div>
                         </div>
                          <div class="form-group row">
                            <label class="col-sm-4 col-form-label">DLD Permit</label>
                            <div class="col-sm-8">{{$property->dld_permit}}</div>
                          </div>
                          <?php 
                          $askprice = (!empty($property->askprice))? $property->askprice : ''; 
                          if($askprice != 'yes'){
                          ?>
                          <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Starting From</label>
                            <div class="col-sm-8">
                            <?php $cur= get_currency_id($property->currency_id); ?>{{(!empty($cur->code))? $cur->code : '' }} {{$property->price}}</div>
                          </div>
                          <?php } ?>
                          @if(!empty($property->askprice))
                          <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Ask For Price</label>
                            <div class="col-sm-8">{{(!empty($property->askprice))? $property->askprice : ''}}</div>
                          </div>
                          @endif
                          <!------------------- New Fields - May 16 2021 --------------------->
                          <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Listing Duration</label>
                            <div class="col-sm-8">{{(!empty($property->from_duration))? $property->from_duration : '-'}} To {{(!empty($property->to_duration))? $property->to_duration : '-'}}</div>
                          </div>
                          <!--<div class="form-group row">
                            <label class="col-sm-4 col-form-label">Availability Type</label>
                            <div class="col-sm-8">
                                {{(!empty($property->availability_type))? $property->availability_type : ''}}
                            </div>
                          </div>-->
                          <!------------------------ End New Fields  ------------>
                          
                          <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Location</label>
                            <div class="col-sm-8">{{(!empty($_country->name))? $_country->name : '' }}{{(!empty($_city->name))? ' > '.$_city->name : '' }}{{(!empty($_community->name))? ' > '.$_community->name : '' }}{{(!empty($_sub_community->name))? ' > '.$_sub_community->name : '' }} {{$pname}}<?php if($pn ==''){ echo (!empty($property->BuildingName))? ' > '.$property->BuildingName : ''; } ?></div>
                          </div>
                          <!--
                          <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Unit number</label>
                            <div class="col-sm-8">{{$property->unit}}</div>
                          </div>
                          -->
                          <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Bedrooms from</label>
                            <div class="col-sm-8">{{$property->bedroom}}</div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Built up Area from</label>
                            <?php 
                            $_barea =  (!empty($property->area))? $property->area : '';
                            if(!empty($property->area_size)){ $property->area_size = $property->area_size; }else{ $property->area_size = 2; } 
                            $asize_id = get_area_size_id($property->area_size); 
                            $asize = (!empty($asize_id->name))? $asize_id->name : ''; 
                            $barea = $_barea.''.$asize;
                            ?>
                            <div class="col-sm-8">{{$barea}}</div>
                          </div>
                          <div class="form-group row">
                            <label class="col-sm-4 col-form-label">Built up Area Ends At</label>
                            <div class="col-sm-8">{{$property->area_end}} <?php $asize_id = get_area_size_id($property->area_size); ?>{{(!empty($asize_id->name))? $asize_id->name : '' }}</div>
                          </div>
                        </div>
                        <div id="edit_details" style="display:none;">
                          <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label">DLD Permit</label>
                            <div class="col-sm-8"><input type="text" class="w-100 record-count" record-count="{{(!empty($property->dld_permit))? 1 : 0}}" value="{{(!empty($property->dld_permit))? $property->dld_permit : old('dld_permit')}}" name="dld_permit" /></div>
                          </div>
                          <div class="form-group w-100 pb-10" style="display:none;">
                            <label class="col-sm-4 col-form-label">Views</label>
                            <div class="col-sm-8"><input type="text" class="w-100" value="{{(!empty($property->views))? $property->views : old('views')}}" name="views" /></div>
                          </div>
                          @if($askprice != 'yes')
                          <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label">Starting From</label>
                            <div class="col-sm-8">
                                <input type="text" class="col-sm-6 p-0 record-count number_only" record-count="{{(!empty($property->price))? 1 : 0}}" value="{{(!empty($property->price))? $property->price : old('price')}}" name="price">
                                <select name="currency_id" class="ml-15">
                                    <?php $currency = \App\Models\Currency::all(); ?>
                                    @foreach($currency as $c)
                                    <?php $cu_id = (!empty($cur->id))? $cur->id : ''; ?>
                                    <option value="{{$c->id}}" <?php if($c->id == $cu_id){ echo 'selected="selected"'; }else{ echo ''; } ?>>{{$c->code}}</option>
                                    @endforeach
                                </select>
                            </div>
                          </div>
                          <div class="form-group w-100 pb-10" style="display:none;">
                            <label class="col-sm-4 col-form-label">Price Ends At</label>
                            <div class="col-sm-8">
                                <input type="text" class="col-sm-6 p-0 record-count number_only" value="{{(!empty($property->price_end))? $property->price_end : old('price_end')}}" record-count="{{(!empty($property->price_end))? 1 : 0}}" name="price_end">
                                <select name="currency_id" class="ml-15">
                                    <?php $currency = \App\Models\Currency::all(); ?>
                                    @foreach($currency as $c)
                                    <?php $cu_id = (!empty($cur->id))? $cur->id : ''; ?>
                                    <option value="{{$c->id}}" <?php if($c->id == $cu_id || $c->id == old('currency_id')){ echo 'selected="selected"'; }else{ echo ''; } ?>>{{$c->code}}</option>
                                    @endforeach
                                </select>
                            </div>
                          </div>
                          @endif
                          <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label">Ask to Price</label>
                            <div class="col-sm-8">
                                <label class="radio-inline">
                                    <?php $askprice =(!empty($property->askprice))? $property->askprice :NULL; ?>
                                  <input type="radio" name="askprice" value="yes" {{($askprice == 'yes')? 'checked' : ''}}>Yes
                                </label>
                                <label class="radio-inline">
                                  <input type="radio" name="askprice" value="no" {{($askprice == 'no')? 'checked' : ''}}>No
                                </label>
                            </div>
                            </div>
                          <!------------- Feedback May 16-2021 ------------>
                          <div class="form-group w-100 pb-10" style="display:none;">
                            <label class="col-sm-4 col-form-label">Title deed </label>
                            <div class="col-sm-8"><input type="text" class="w-100 record-count" record-count="{{(!empty($property->title_deep))? 1 : 0}}" value="{{(!empty($property->title_deep))? $property->title_deep : old('title_deep')}}" name="title_deep" /></div>
                          </div>
                          <div class="form-group w-100" style="display:none;">
                            <label class="col-sm-4 col-form-label">SPA number </label>
                            <div class="col-sm-8"><input type="text" class="w-100 record-count" record-count="{{(!empty($property->Spa_number))? 1 : 0}}" value="{{(!empty($property->Spa_number))? $property->Spa_number : old('Spa_number')}}" name="Spa_number" /></div>
                          </div>
                          <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label">Listing Duration </label>
                            <div class="col-sm-8">
                                <div class="col-sm-12 p-0">
                                    <?php 
                                    $from_date = (!empty(old('from_duration')))? old('from_duration') : date('yy-m-d');
                                    $to_date = (!empty(old('to_duration')))? old('to_duration') : date('Y-m-d', strtotime('+5 years'));
                                    ?>
                                    From : <input type="date" class="date_input pull-right record-count" record-count="{{(!empty($property->from_duration))? 1 : 0}}" value="{{(!empty($property->from_duration))? $property->from_duration : $from_date}}" name="from_duration" />
                                </div>
                                <div class="col-sm-12 p-0">
                                    To : <input type="date" class="date_input pull-right record-count" record-count="{{(!empty($property->to_duration))? 1 : 0}}" value="{{(!empty($property->to_duration))? $property->to_duration : $to_date}}" name="to_duration" />
                                </div>
                            </div>
                          </div>
                          <!--
                          <div class="form-group w-100">
                            <label class="col-sm-4 col-form-label p-0">Search Project (Autofill)</label>
                            <div class="col-sm-8">
                                <select class="w-100 mb-10 select2" id="search_project">
        					      <option value="">Search Project</option>
        					      @foreach(search_project() as $pd)
        					        <option attr-city-id="{{ $pd->city_id}}" attr-sub-comm-id="{{ $pd->sub_community_id}}" attr-comm-id="{{ $pd->community_id}}" attr-proj-id="{{ $pd->project_id}}" value="{{ $pd->project_id}}">{{$pd->city_name}} > {{$pd->community_name}} > {{$pd->sub_community_name}} > {{$pd->project_name}}</option>
        					      @endforeach
        					    </select>
        				    </div>
        				</div> -->
        				<div class="form-group w-100">
                            <label class="col-sm-4 col-form-label p-0"></label>
                            <div class="col-sm-8">
                                <a href="{{url('/admin/project_lists')}}" target="_blank">Get ID's</a>
        				    </div>
        				</div>
                          <!--------- End May Feedback ------------->
                        <div class="form-group w-100">
                            <label class="col-sm-4 col-form-label p-0">Location</label>
                            <div class="col-sm-8">
                                <select  name="country_id" onchange="get_state(this.value)" class="w-100 mb-10 record-count" record-count="{{(!empty($property->country))? 1 : 0}}">
        					      <option value="">Select Country</option>
        					      @foreach(get_country() as $country)
        					        <option value="{{ $country->id}}" <?php if($country->id ==$property->country || $country->id ==old('country_id')){ echo 'selected'; } ?> > {{$country->name}}</option>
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
        					        <option value="{{ $city->id}}" <?php if($city->id == $property->state_id || $city->id == old('state_id')){ echo 'selected'; } ?> > {{$city->name}}</option>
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
        					        <option value="{{ $community->id}}" <?php if($community->id == $property->city_id || $community->id == old('city_id')){ echo 'selected'; } ?> > {{$community->name}}</option>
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
        					        <option value="{{ $scommunity->id}}" <?php if($scommunity->id == $property->community_id || $scommunity->id == old('community_id')){ echo 'selected'; } ?> > {{$scommunity->name}}</option>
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
        					        <option value="{{ $pd->id}}" <?php if($pd->id == $property->sub_community_id || $pd->id == old('sub_community_id')){ echo 'selected'; } ?> > {{$pd->name}}</option>
        					      @endforeach
            					</select>
                                <input type="text" style="<?php 
                                if(!empty($property->BuildingName)){ echo 'display:block';}else if(!empty($property->sub_community_id)){ echo 'display:none';}else{ echo ''; } ?>" id="new_project_name" placeholder="Enter Project Name" value="{{(!empty($property->BuildingName))? $property->BuildingName : old('building')}}" name="building" class="w-100 mb-10">
                            </div>
                          </div>
                          <!--
                          <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label p-0">Unit number</label>
                            <div class="col-sm-8">
                                <input type="text" placeholder="Unit number" value="{{(!empty($property->unit))? $property->unit : old('unit')}}" name="unit" class="w-100 record-count" record-count="{{(!empty($property->unit))? 1 : 0}}" />
                                </div>
                            </div>-->
                            <div class="form-group w-100 pb-10">
                            <label class="col-sm-4 col-form-label p-0">Bedrooms from</label>
                            <div class="col-sm-12 p-0">
                                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                   <label class="btn <?php if(!empty($property->bedroom)){ m_active($property->bedroom, 'Studios'); } ?>">
                                        <input type="checkbox" name="bedrooms[]" value="Studios" class="toggle_click_blue" <?php if(!empty($property->bedroom)){ compair_check($property->bedroom, 'Studios'); } ?>> Studios
                                    </label>
                                    <label class="btn <?php if(!empty($property->bedroom)){ m_active($property->bedroom, '1 Bedroom'); } ?>">
                                        <input type="checkbox" name="bedrooms[]" value="1 Bedroom" class="toggle_click_blue" <?php if(!empty($property->bedroom)){ compair_check($property->bedroom, '1 Bedroom'); } ?>> 1 Bedroom
                                    </label>
                                    <label class="btn <?php if(!empty($property->bedroom)){ m_active($property->bedroom, '2 Bedroom'); } ?>">
                                        <input type="checkbox" name="bedrooms[]" value="2 Bedroom" class="toggle_click_blue" <?php if(!empty($property->bedroom)){ compair_check($property->bedroom, '2 Bedroom'); } ?>> 2 Bedrooms
                                    </label>
                                    <label class="btn <?php if(!empty($property->bedroom)){ m_active($property->bedroom, '3 Bedroom'); } ?>">
                                        <input type="checkbox" name="bedrooms[]" value="3 Bedroom" class="toggle_click_blue" <?php if(!empty($property->bedroom)){ compair_check($property->bedroom, '3 Bedroom'); } ?>> 3 Bedrooms
                                    </label>
                                    <label class="btn <?php if(!empty($property->bedroom)){ m_active($property->bedroom, '4 Bedroom'); } ?>">
                                        <input type="checkbox" name="bedrooms[]" value="4 Bedroom" class="toggle_click_blue" <?php if(!empty($property->bedroom)){ compair_check($property->bedroom, '4 Bedroom'); } ?>> 4 Bedrooms
                                    </label>
                                    <label class="btn <?php if(!empty($property->bedroom)){ m_active($property->bedroom, '5 Bedroom'); } ?>">
                                        <input type="checkbox" name="bedrooms[]" value="5 Bedroom" class="toggle_click_blue" <?php if(!empty($property->bedroom)){ compair_check($property->bedroom, '5 Bedroom'); } ?>> 5 Bedrooms
                                    </label>
                                    <label class="btn <?php if(!empty($property->bedroom)){ m_active($property->bedroom, '6 Bedroom'); } ?>">
                                        <input type="checkbox" name="bedrooms[]" value="6 Bedroom" class="toggle_click_blue" <?php if(!empty($property->bedroom)){ compair_check($property->bedroom, '6 Bedroom'); } ?>> 6 Bedrooms
                                    </label>
                                    <label class="btn <?php if(!empty($property->bedroom)){ m_active($property->bedroom, '7 Bedroom'); } ?>">
                                        <input type="checkbox" name="bedrooms[]" value="7 Bedroom" class="toggle_click_blue" <?php if(!empty($property->bedroom)){ compair_check($property->bedroom, '7 Bedroom'); } ?>> 7 Bedrooms
                                    </label>
                                    <label class="btn <?php if(!empty($property->bedroom)){ m_active($property->bedroom, '8 Bedroom'); } ?>">
                                        <input type="checkbox" name="bedrooms[]" value="8 Bedroom" class="toggle_click_blue" <?php if(!empty($property->bedroom)){ compair_check($property->bedroom, '8 Bedroom'); } ?>> 8 Bedrooms
                                    </label>
                                    <label class="btn <?php if(!empty($property->bedroom)){ m_active($property->bedroom, '9 Bedroom'); } ?>">
                                        <input type="checkbox" name="bedrooms[]" value="9 Bedroom" class="toggle_click_blue" <?php if(!empty($property->bedroom)){ compair_check($property->bedroom, '9 Bedroom'); } ?>> 9 Bedrooms
                                    </label>
                                    <label class="btn <?php if(!empty($property->bedroom)){ m_active($property->bedroom, '10 Bedroom'); } ?>">
                                        <input type="checkbox" name="bedrooms[]" value="10 Bedroom" class="toggle_click_blue" <?php if(!empty($property->bedroom)){ compair_check($property->bedroom, '10 Bedroom'); } ?>> 10 Bedrooms
                                    </label>
                                </div>
                            </div>
                           </div>
                            <div class="form-group w-100 pb-10">
                                <label class="col-sm-4 col-form-label p-0">Built up Area from</label>
                                <div class="col-sm-8">
                                    <input type="text" placeholder="Build up Area" value="{{$property->area}}" name="area" class="col-sm-6 record-count number_only" record-count="{{(!empty($property->area))? 1 : 0}}" />
                                    <select name="area_size" style="margin-left:6px;" class="col-sm-5 ml-4 record-count" record-count="{{(!empty($property->area_size))? 1 : 0}}">
                                        <?php $unit = \App\Models\Minareaunit::all(); ?>
                                        @foreach($unit as $u)
                                        <option value="{{$u->id}}" <?php if($u->id == $property->unit || $u->id == old('area_size')){ echo 'selected';}else{ echo ''; } ?>>{{$u->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group w-100 pb-10">
                                <label class="col-sm-4 col-form-label p-0">Built up Area Ends At</label>
                                <div class="col-sm-8">
                                    <input type="text" placeholder="Build up Area Ends At" value="{{(!empty($property->area_end))? $property->area_end : old('area_end')}}" name="area_end" class="col-sm-6 record-count number_only" record-count="{{(!empty($property->area_end))? 1 : 0}}">
                                    <select name="area_size" style="margin-left:6px;" class="col-sm-5 ml-4">
                                        <?php $unit = \App\Models\Minareaunit::all(); ?>
                                        @foreach($unit as $u)
                                        <option value="{{$u->id}}" <?php if($u->id == $property->unit || $u->id == old('area_size')){ echo 'selected';}else{ echo ''; } ?>>{{$u->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border mt-20 mb-20 pb-20">
                    <div class="col-sm-6 pt-10"><strong>Agent</strong></div>
                    <div class="col-sm-6 pull-right pt-10">
                        <a style="color:#000;" id="agent_edit" href="javascript:void(0)"><i class="fa fa-pencil pull-right" aria-hidden="true"></i></a>
                        <a id="agent_view" style="color:#000;display:none;" href="javascript:void(0)"><i class="fa fa-eye pull-right" aria-hidden="true"></i></a>
                    </div>
                    <div class="clearfix"></div>
                    <?php 
					$id_agents= array();
                    $agent_ids = (!empty($property->agent_id))? $property->agent_id : '';
                    
                    if(strpos($agent_ids, ',') !== false){
                        $id_agents = explode(",",$agent_ids);
                    }else{
                       $id_agents[] = $agent_ids; 
                    }
					
					
?>
                    <div class="col-sm-12 pt-10 details" id="view_agent">
                        <?php 
						foreach($id_agents as $agent_id){
						$agent= getUserInfo($agent_id);
						if(!empty($agent->image_icon)){ 
							$agent_img = 'members/'.$agent->image_icon.'-s.jpg'; 
						}else{ 
							$agent_img = 'no-image.png'; 
						}
						?>
                        <div class="col-sm-5"><img class="img-responsive img-circle" src="{{ url('/')}}/public/upload/{{$agent_img}}" /></div>
                        <div class="col-sm-7 pl-0 pr-0 pb-10">
                            <span class="w-100">{{(!empty($agent->full_name))? $agent->full_name: ''}}</span>
                            <span class="w-100">{{(!empty($agent->mobile_phone))? $agent->mobile_phone: ''}}</span>
                            <a class="pt-10 w-100" href="mailto:{{(!empty($agent->email))? $agent->email : ''}}">{{(!empty($agent->email))? $agent->email :''}}</a>
                            <span class="pt-10 w-100">RERA Brn. {{(!empty($agent->rera_brn))? $agent->rera_brn : ''}}</span>
                        </div>
						<?php } ?>
                    </div>
                    <div class="clearfix"></div>

                    <div class="col-sm-12 pt-10 details" id="edit_agent" style="display:none;">
                        <select name="agent_id[]" multiple class="w-100 record-count" record-count="{{(!empty($property->agent_id))? 1 : 0}}">
                            @foreach($agents as $agent)
                                <option value="{{$agent->id}}" <?php if (in_array($agent->id, $id_agents)){ echo 'selected';}else{ echo '';} ?>>{{$agent->full_name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
				<div class="border mb-20 pb-20" style="overflow: hidden;">
                    <div class="col-sm-6 pt-10"><strong>Developer</strong></div>
                    <div class="col-sm-6 pull-right pt-10">
                        <a style="color:#000;" id="developer_edit" href="javascript:void(0)"><i class="fa fa-pencil pull-right" aria-hidden="true"></i></a>
                        <a id="developer_view" style="color:#000;display:none;" href="javascript:void(0)"><i class="fa fa-eye pull-right" aria-hidden="true"></i></a>
                    </div>
                    <div class="clearfix"></div>
                    <?php 
                        $s_country = (!empty($_COOKIE['country']))? $_COOKIE['country'] : 250;
                        if($s_country == 250){
                            $developer = \App\Models\Internationaldevelopers::where('id', $property->developer_id)->first();   
                        }else{
                            $developer = \App\Models\Developers::where('status','1')->where('id', $property->developer_id)->first();  
                        }
                    ?>
                    <div class="col-sm-12 pt-10 details" id="view_developer">
                        <?php if(!empty($developer->image)){ $developer_img = 'developers/'.$developer->image.'.jpg'; }else{ $developer_img = 'no-image.png'; } ?>
                        <div class="col-sm-5"><img class="img-responsive img-circle" src="{{ url('/')}}/public/upload/{{$developer_img}}" /></div>
                        <div class="col-sm-7 p-0">
                            <span class="w-100">{{(!empty($developer->name))? $developer->name: ''}}</span>
                            <span class="w-100">{{(!empty($developer->mobile))? $developer->mobile: ''}}</span>
                            @if(!empty($developer->email))
                                <a class="pt-10 w-100" href="mailto:{{$developer->email}}">{{$developer->email}}</a>
                            @endif
                            @if(!empty($developer->ceo_name))
                            <span class="pt-10 w-100">CEO Name : {{$developer->ceo_name}}</span>
                            @endif
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-sm-12 pt-10 details" id="edit_developer" style="display:none;">
                        <select name="developer_id" class="w-100 record-count" record-count="{{(!empty($property->developer_id))? 1 : 0}}">
                            <?php 
                            $s_country = (!empty($_COOKIE['country']))? $_COOKIE['country'] : 250;
                            if($s_country == 250){
                             $devs = \App\Models\Internationaldevelopers::all();   
                            }else{
                              $devs = \App\Models\Developers::where('status','1')->get();  
                            }
                            ?>
                            @foreach($devs as $dev)
                                <option value="{{$dev->id}}" <?php if($dev->id == $property->developer_id || $dev->id == old('developer_id')){ echo 'selected'; }else{ echo ''; } ?>>{{$dev->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
            </div>
            <div class="col-sm-9 p-0">
                <div class="border">
                    @php $media_data = \App\Models\Media::whereIn('id',explode(',',$property->gallery_media_ids))->orderBy('media_order', 'ASC')->get(); 
                    $mc = count($media_data);
                    @endphp
                    <div class="col-sm-6 pt-10"><strong>Media Files (W:790 H:444)</strong></div>
                    <div class="col-sm-6 pull-right pt-10">
                        <button type="button" data-toggle="modal" data-for="property_gallery" data-selected="{{$property->gallery_media_ids}}" data-target="#myModal" 
                        class="btn btn-outline-secondary color-white pull-right open_media record-count" record-count="{{($mc > 0)? 1 : 0}}"><i class="fa fa-plus" aria-hidden="true"></i> Add / Update</button>
                    </div>
                    <div class="col-sm-12 form-group gallery">
        			@if(!empty($property->gallery_media_ids))
        			  <ul class="reorder_ul reorder-photos-list">
        			      @foreach($media_data as $item)
        			            @if(!empty($item->path))
        			            <li id="image_li_{{$item->id}}" class="ui-sortable-handle">
        			                <a href="javascript:void(0)" class="md_id" data-id="{{$item->id}}"><i class="fa fa-trash" aria-hidden="true"></i></a>
        			                <a href="javascript:void(0)" class="f_id" module-id="{{$property->id}}" <?php if(!empty($item->featured)){ echo ($item->featured == 1)? 'style="color:green"':''; } ?> data-id="{{$item->id}}"><i class="fa fa-star" aria-hidden="true"></i></a>
        			                <a download="{{ url('/')}}/public/upload/media/{{ $item->path}}" href="{{ url('/')}}/public/upload/media/{{ $item->path}}" style="float:none;" class="image_link">
        					            <img src="{{ url('/')}}/public/upload/media/{{ $item->path}}" class="img-responsive border property_media_img"> 
        					       </a>
        					   </li>
        					    @endif
        				  @endforeach
    				  </ul>
    			      
    			      <div class="clearfix"></div>
    			      <hr style="margin-bottom:10px" />
    			      <em>{{$mc}} Media items</em>
    			    @endif
        			</div>
                </div>
                <div class="border mt-20">
                    @php 
                    $fmedia = \App\Models\Media::whereIn('id',explode(',',$property->floor_media_ids))->orderBy('id', 'DESC')->get(); 
                    $fmc = count($fmedia);
                    @endphp
                    <div class="col-sm-6 pt-10"><strong>Floor Plan</strong></div>
                    <div class="col-sm-6 pull-right pt-10">
                        <button type="button" data-toggle="modal" data-for="property_floor_plan" data-selected="{{$property->floor_media_ids}}" data-target="#myModal_floor_plan" 
                        class="btn btn-outline-secondary color-white pull-right open_floor_plan record-count" record-count="{{($fmc > 0)? 1 : 0}}"><i class="fa fa-plus" aria-hidden="true"></i> Add / Update</button>
                    </div>
                    <div class="col-sm-12 form-group gallery">
        			@if(!empty($property->floor_media_ids))
					  <ul class="reorder_ul reorder-photos-list">
        			      @foreach($fmedia as $item)
        			            @if(!empty($item->path))
        			            <li id="fl_image_li_{{$item->id}}" class="ui-sortable-handle">
        			                <a href="javascript:void(0)" class="md_id" data-id="{{$item->id}}"><i class="fa fa-trash" aria-hidden="true"></i></a>
        			                <a download="{{ url('/')}}/public/upload/media/{{ $item->path}}" href="{{ url('/')}}/public/upload/media/{{ $item->path}}" style="float:none;" class="image_link">
        					            <img src="{{ url('/')}}/public/upload/media/{{ $item->path}}" class="img-responsive border property_media_img"> 
        					       </a>
        					   </li>
        					    @endif
        				  @endforeach
    				  </ul>
    			      <div class="clearfix"></div>
    			      <hr style="margin-bottom:10px" />
    			      <em>{{$fmc}} Floor Media items</em>
    			    @endif
        			</div>
                </div>
                <div class="border mt-20">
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
                                  <input type="radio" name="occupancy" value="Tenanted" {{($occupancy == 'Tenanted')? 'checked' : '' }}>Tenanted &nbsp; <select name="qc">
                                      <?php $qc = (!empty($property->qc))? $property->qc : '';  ?>
                                      <option value="">Select</option>
                                      <option value="Q1" {{ ($qc == 'Q1') ? 'selected' : '' }}>Q1</option>
                                      <option value="Q2" {{ ($qc == 'Q2') ? 'selected' : '' }}>Q2</option>
                                      <option value="Q3" {{ ($qc == 'Q3') ? 'selected' : '' }}>Q3</option>
                                      <option value="Q4" {{ ($qc == 'Q4') ? 'selected' : '' }}>Q4</option>
                                      </select> &nbsp; <input type="year" name="vacating_date" value="{{(!empty($property->vacating_date))? $property->vacating_date : '' }}">
                                </label>
                                <label class="radio-inline hidden" id="occ_owner_occupied">
                                  <input type="radio" name="occupancy" value="Owner Occupied" {{($occupancy == 'Owner Occupied')? 'checked' : '' }}>Owner Occupied
                                </label>
                                <label class="radio-inline hidden" id="occ_under_construct">
                                  <input type="radio" name="occupancy" value="under construction" {{($occupancy == 'under construction')? 'checked' : '' }}>under construction &nbsp; <select name="qc">
                                      <?php $qc = (!empty($property->qc))? $property->qc : '';  ?>
                                      <option value="">Select</option>
                                      <option value="Q1" {{ ($qc == 'Q1') ? 'selected' : '' }}>Q1</option>
                                      <option value="Q2" {{ ($qc == 'Q2') ? 'selected' : '' }}>Q2</option>
                                      <option value="Q3" {{ ($qc == 'Q3') ? 'selected' : '' }}>Q3</option>
                                      <option value="Q4" {{ ($qc == 'Q4') ? 'selected' : '' }}>Q4</option>
                                      </select> &nbsp; <input type="year" name="completion_date" value="{{(!empty($property->completion_date))? $property->completion_date: ''}}">
                                </label>
                                <label class="radio-inline hidden" id="occ_ready_to_move">
                                  <input type="radio" name="occupancy" value="Ready to move" {{($occupancy == 'Ready to move')? 'checked' : '' }}>Ready to move-in
                                </label>
                                <label class="radio-inline hidden" id="occ_owner_soldout">
                                  <input type="radio" name="occupancy" value="Sold out" {{($occupancy == 'Sold out')? 'checked' : '' }}>Sold out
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
                <div class="border mt-20 mb-20 pb-20">
                    <div class="col-sm-12 pt-10"><strong>Title & Description</strong></div>
                    <div class="col-sm-12 pt-10">
                        <div class="col-sm-2 pl-0">Title (H1)</div>
                        <div class="col-sm-10 p-0"><input type="text" class="w-100 record-count" record-count="{{(!empty($property->ProjectName))? 1 : 0}}" name="property_name" value="{{(!empty($property->ProjectName))? $property->ProjectName : old('property_name')}}" /></div>
                    </div>
                    <div class="col-sm-12 pt-10">
                        <div class="col-sm-2 pl-0">Description</div>
                        <div class="col-sm-10 p-0"><textarea id="content_description" name="description" class="form-control record-count" record-count="{{(!empty($property->Description))? 1 : 0}}">{{(!empty($property->Description))? $property->Description : old('description')}}</textarea></div>
                    </div>
                </div>
                <?php /*
                <div class="border mt-20 pb-20 w-100">
                    <div class="col-sm-6 pt-10"><strong>Active Property In Project</strong></div>
                    <div class="clearfix"></div>
                    <div class="mt-20">
                        @foreach($properties as $pitem)
                            <div class="col-sm-4 mt-20">
                    	        <div class="material-switch">
                    			    <input type="checkbox" name="property_ids[]" <?php $property_ids = explode(',',$property->property_ids);  if(in_array($pitem->id,$property_ids)){ echo 'checked';}  ?> value="{{$pitem->id}}" id="property_{{$pitem->id}}" />
                    			    <label class="label-default" for="property_{{$pitem->id}}"></label><span class="label_span"> {{(!empty($pitem->property_name))? $pitem->property_name : 'Untitled Project Name'}}</span>
                    			</div>
                    		</div>
                    	@endforeach
                	</div>
                </div>
                */ ?>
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
							<input type="text" name="project_slug" id="slug" placeholder="permalink & Slug" value="{{(!empty($property->project_slug))? $property->project_slug : old('project_slug')}}" class="form-control">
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
											<span>Content is <span class="desc_cou"></span> words long. Consider using at least 300 words.</span>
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
		@if(iupcheck('publish', 'project') == 1)
		<button type="submit" class="btn color-gray go_btn">Save and continue</button> 
		@endif
		&nbsp;<button type="reset" class="btn color-gray go_btn">Cancel</button></div>
        <div class="clearfix"></div>
        </form>
    </div>
    <div id="pricing" class="tab-pane fade @if(session()->has('tab')){{ (session()->get('tab') == 'pricing')? 'in active'  : '' }}@endif">
        {!! Form::open(array('url' => array('admin/properties/pricing'),'role'=>'form','enctype' => 'multipart/form-data')) !!}
        <input type="hidden" name="id" value="{{ Crypt::encryptString($property->id) }}" />
        <input type="hidden" name="type" value="Project" />
		<input type="hidden" name="status" id="project_status1" value="{{$status}}" />
        <div class="t_box">
            <strong class="w-100 p-10">Select Pricing Details</strong>
            @if($listing_type == 'Rental')
            <?php 
            $rental_period = (!empty($pricing->rental_period))? $pricing->rental_period : old('rental_period'); 
            $rentalperiod = (!empty($rental_period))? $rental_period : '';
            ?>
               <dl>
                <dt>Rental period</dt>
                <dd><select name="rental_period" class="record-count" record-count="{{(!empty($pricing->rental_period))? 1 : 0}}">
                    <option value="3_months" <?php if($rentalperiod == '3_months'){ echo 'selected="selected"'; }else{ echo ''; } ?>>3 Months</option>
                    <option value="6_months" <?php if($rentalperiod == '6_months'){ echo 'selected="selected"'; }else{ echo ''; } ?>>6 Months</option>
                    <option value="9_months" <?php if($rentalperiod == '9_months'){ echo 'selected="selected"'; }else{ echo ''; } ?>>9 Months</option>
                    <option value="12_months" <?php if($rentalperiod == '12_months'){ echo 'selected="selected"'; }else{ echo ''; } ?>>12 Months</option>
                </select>
                </dd>
               </dl>
               <dl>
                <dt>Rental per Year</dt>
                <dd>
                <input class="input_small m-0 record-count" record-count="{{(!empty($pricing->rental_per_year))? 1 : 0}}" name="rental_per_year" id="rental_per_year" value="{{(!empty($pricing->rental_per_year))? $pricing->rental_per_year : old('rental_per_year')}}" />
                </dd>
                </dl>
               <dl>
                <dt>Number of Cheques</dt>
                <?php $num_chk = (!empty($pricing->number_of_cheques))? $pricing->number_of_cheques : old('number_of_cheques'); ?>
                <dd><select name="number_of_cheques" class="record-count" record-count="{{(!empty($pricing->number_of_cheques))? 1 : 0}}">
                    @for($c=1;$c<=4;$c++)
                        <option value="{{$c}}" <?php echo ($num_chk == $c) ? 'selected="selected"' : ''; ?>>{{$c}}</option>
                      @endfor
                </select>
                </dd>
               </dl>
               <dl>
                <dt>Deposit Amount</dt>
                <dd>
                <?php 
                $ccid = (!empty($pricing->currency_id))? $pricing->currency_id : 0;
                $cur= get_currency_id($ccid); ?>
                <input class="input_small number_only record-count" record-count="{{(!empty($pricing->diposit_amount))? 1 : 0}}" name="diposit_amount" id="diposit_amount" value="{{(!empty($pricing->diposit_amount))? $pricing->diposit_amount : old('diposit_amount')}}" style="border-right:0;" />
                <select style="padding: 4px 4px 4px 4px;height: 26px;" name="currency_id">
                    <?php $currency = \App\Models\Currency::all(); ?>
                    @foreach($currency as $c)
                    <?php $cu_id = (!empty($cur->id))? $cur->id : ''; ?>
                    <option value="{{$c->id}}" <?php if($c->id == $cu_id || $c->id == old('currency_id')){ echo 'selected="selected"'; }else{ echo ''; } ?>>{{$c->code}}</option>
                    @endforeach
                </select>
                </dd>
            </dl>
               <dl>
                <dt>Agency Fees</dt>
                <dd>
                <input class="input_small number_only record-count" record-count="{{(!empty($pricing->agency_fee))? 1 : 0}}" name="agency_fee" id="agency_fee" value="{{(!empty($pricing->agency_fee))? $pricing->agency_fee : old('agency_fee')}}" style="border-right:0;" />
                </dd>
                </dl>
               <dl>
                <dt>Viewing time</dt>
                <?php $view_time = (!empty($pricing->viewing_time))? $pricing->viewing_time : old('viewing_time'); ?>
                <dd><select name="viewing_time" class="record-count" record-count="{{(!empty($pricing->viewing_time))? 1 : 0}}">
                        <option value="Weekdays" <?php echo ($view_time == 'Weekdays') ? 'selected="selected"' : ''; ?>>Weekdays</option>
                        <option value="Weekends" <?php echo ($view_time == 'Weekends') ? 'selected="selected"' : ''; ?>>Weekdays</option>
                        <option value="All days" <?php echo ($view_time == 'All days') ? 'selected="selected"' : ''; ?>>Weekdays</option>
                </select>
                </dd>
                </dl>
               <dl class="record-count" record-count="{{(!empty($pricing->viewing_possible_rental))? 1 : 0}}">
                    <dt>Viewing Possible</dt>
                    <dd>
                        <?php $viewing_possible_rental = (!empty($pricing->viewing_possible_rental))? $pricing->viewing_possible_rental : old('viewing_possible_rental'); ?>
                        <label class="radio-inline">
                          <input type="radio" name="viewing_possible_rental" value="Yes" {{($viewing_possible_rental == 'Yes')? 'checked' : '' }}>Yes
                        </label>
                        <label class="radio-inline">
                          <input type="radio" name="viewing_possible_rental" value="No" {{($viewing_possible_rental == 'No')? 'checked' : '' }}>No
                        </label>
                    </dd>
                </dl>
            @endif
            @if($listing_type == 'Resale')
            <dl>
                <dt>Sale Price</dt>
                <dd>
                <?php 
                $ccid = (!empty($pricing->currency_id))? $pricing->currency_id : 0;
                $cur= get_currency_id($ccid); ?>
                <input class="input_small number_only" name="sale_price" id="sale_price" value="{{(!empty($pricing->sale_price))? $pricing->sale_price : $property->price}}" style="border-right:0;" />
                <select style="padding: 4px 4px 4px 4px;height: 26px;" name="currency_id">
                    <?php $currency = \App\Models\Currency::all(); ?>
                    @foreach($currency as $c)
                    <?php $cu_id = (!empty($cur->id))? $cur->id : ''; ?>
                    <option value="{{$c->id}}" <?php if($c->id == $cu_id || $c->id == old('currency_id')){ echo 'selected="selected"'; }else{ echo ''; } ?>>{{$c->code}}</option>
                    @endforeach
                </select>
                </dd>
            </dl>
            <dl class="record-count" record-count="{{(!empty($pricing->viewing_possible_sale))? 1 : 0}}">
                    <dt>Viewing Possible</dt>
                    <dd>
                        <?php $viewing_possible_sale = (!empty($pricing->viewing_possible_sale))? $pricing->viewing_possible_sale : old('viewing_possible_sale'); ?>
                        <label class="radio-inline">
                          <input type="radio" name="viewing_possible_sale" value="Yes" {{($viewing_possible_sale == 'Yes')? 'checked' : '' }}>Yes
                        </label>
                        <label class="radio-inline">
                          <input type="radio" name="viewing_possible_sale" value="No" {{($viewing_possible_sale == 'No')? 'checked' : '' }}>No
                        </label>
                    </dd>
                </dl>
            @endif
            @if($listing_type == 'Off plan')
                <dl class="record-count" record-count="{{(!empty($pricing->viewing_possible_sale))? 1 : 0}}">
                    <dt>Show unit available</dt>
                    <dd>
                        <?php $viewing_possible_sale = (!empty($pricing->viewing_possible_sale))? $pricing->viewing_possible_sale : old('viewing_possible_sale'); ?>
                        <label class="radio-inline">
                          <input type="radio" name="viewing_possible_sale" value="Yes" {{($viewing_possible_sale == 'Yes')? 'checked' : '' }}>Yes
                        </label>
                        <label class="radio-inline">
                          <input type="radio" name="viewing_possible_sale" value="No" {{($viewing_possible_sale == 'No')? 'checked' : '' }}>No
                        </label>
                    </dd>
                </dl>
                <!--
                <dl>
                    <dt>Project Price</dt>
                    <dd>
                    <?php 
                    $ccid = (!empty($pricing->currency_id))? $pricing->currency_id : 0;
                    $cur= get_currency_id($ccid); ?>
                    <input class="input_small number_only" name="rental_price" id="rental_price" value="{{(!empty($pricing->rental_price))? $pricing->rental_price : $property->price}}" style="border-right:0;" />
                    <select style="padding: 4px 4px 4px 4px;height: 26px;" name="currency_id">
                        <?php $currency = \App\Models\Currency::all(); ?>
                        @foreach($currency as $c)
                        <?php $cu_id = (!empty($cur->id))? $cur->id : ''; ?>
                        <option value="{{$c->id}}" <?php if($c->id == $cu_id || $c->id == old('currency_id')){ echo 'selected="selected"'; }else{ echo ''; } ?>>{{$c->code}}</option>
                        @endforeach
                    </select>
                    </dd>
                </dl> -->
                <div class="p-10" style="max-width:600px;">
                    <strong>Select Payment Plan</strong>
                    <button type="button" data-toggle="modal" data-target="#modal_add_plan" class="btn btn-outline-secondary color-white pull-right">Add New Payment Plan</button>
                    <div class="modal fade" id="modal_add_plan" tabindex="-1" role="dialog" aria-labelledby="modal_add_plan" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title pull-left" id="exampleModalLongTitle">Add New Payment Plan</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group w-100">
                                        <label class="col-sm-4 col-form-label p-0">	Plan Title</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="w-100 mb-10" id="add_plan_title" placeholder="Plan Title" />
                                        </div>
                                    </div>
                                    <div class="form-group w-100">
                                        <label class="col-sm-4 col-form-label p-0">Plan % with Description</label>
                                        <div class="col-sm-8">
                                            <textarea class="w-100 mb-10" id="add_plan_desc" placeholder="Plan % with Description"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer" style="border-top: 0px;">
                                    <button type="button" id="add_new_plan_save" class="btn btn-info">Save</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-100 p-10">
                <table class="table table-bordered table-striped record-count" record-count="{{(!empty($pricing->payment_plan_ids))? 1 : 0}}" style="width:600px;">
                  <thead>
                    <tr>
                      <th valign="center" scope="col">&nbsp;</th>
                      <th valign="center" scope="col">Plan Title</th>
                      <th valign="center" scope="col">%</th>
                      <th valign="center" scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $id_plans= array();
                    $pp_ids = (!empty($pricing->payment_plan_ids))? $pricing->payment_plan_ids : '';
                    
                    if (strpos($pp_ids, ',') !== false) {
                        $id_plans = explode(",",$pp_ids);
                    }else{
                       $id_plans[] = $pp_ids; 
                    }
                    
                    $p_plans = \App\Models\Payment_plan::whereIn('id', $id_plans)->orWhere('item_id',$property->id)->orderby('id', 'DESC')->get(); 
                    $pp_ids = (!empty($pricing->payment_plan_ids))? $pricing->payment_plan_ids : '';
                    $p_ids = array();
                    if (strpos($pp_ids, ',') !== false) {
                        $p_ids = explode(",",$pp_ids);
                    }else{
                       $p_ids[] = $pp_ids; 
                    }
                    ?>
                    @foreach($p_plans as $plan)
                    <tr id="plan_del_{{$plan->id}}">
                      <td align="center"><input type="checkbox" <?php if (in_array($plan->id, $p_ids)){ echo 'checked="checked"';}else{ echo '';} ?> name="payment_plan_ids[]" value="{{$plan->id}}" /></td>  
                      <td align="center">
                          <div id="plan_view_name_{{$plan->id}}">{{$plan->name}}</div>
                          <div style="display:none;" id="plan_edit_name_{{$plan->id}}"><input id="plan_name_{{$plan->id}}" value="{{$plan->name}}" /></div>
                      </td>
                      <td align="center">
                            <div id="plan_view_percent_{{$plan->id}}">{{$plan->percentage}}</div>
                            <div style="display:none;" id="plan_edit_percent_{{$plan->id}}">
                                <input id="plan_percent_{{$plan->id}}" value="{{$plan->percentage}}" />
                                <button type="button" onclick="payment_plan_save({{$plan->id}})" class="btn color-gray go_btn">Save</button>
                            </div>
                      </td>
                      <td align="center">
                          <a href="javascript:void(0)" onclick="payment_plan_edit({{$plan->id}})">Edit</a> | 
                          <a href="javascript:void(0)" onclick="payment_plan_delete({{$plan->id}})">Delete</a>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
                </div>
                <div class="clearfix"></div>
            @endif
            <?php /* ?>
            <dl>
                <dt>Rental Price</dt>
                <dd>
                <?php 
                $ccid = (!empty($pricing->currency_id))? $pricing->currency_id : 0;
                $cur= get_currency_id($ccid); ?>
                <input class="input_small" name="rental_price" id="rental_price" value="{{(!empty($pricing->rental_price))? $pricing->rental_price : ''}}" style="border-right:0;" />
                <select style="padding: 4px 4px 4px 4px;height: 26px;" name="currency_id">
                    <?php $currency = \App\Models\Currency::all(); ?>
                    @foreach($currency as $c)
                    <?php $cu_id = (!empty($cur->id))? $cur->id : ''; ?>
                    <option value="{{$c->id}}" <?php if($c->id == $cu_id){ echo 'selected="selected"'; }else{ echo ''; } ?>>{{$c->code}}</option>
                    @endforeach
                </select>
                </dd>
            </dl>
            <dl>
                <dt>Price on application</dt>
                <dd><input name="price_on_application" value="{{(!empty($pricing->price_on_application))? $pricing->price_on_application : ''}}" type="checkbox">
                </dd>
            </dl>
            <strong class="w-100 pl-10 border-bottom mb-20">Price History</strong>
            <table class="table table-bordered table-striped" style="width:300px;">
              <thead>
                <tr>
                  <th scope="col">Date</th>
                  <th scope="col">Price</th>
                  <th scope="col">Agent</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>15-06-2020</td>
                  <td>AED 1,050,00</td>
                  <td>Conny Mathei</td>
                </tr>
                <tr>
                  <td>10-06-2020</td>
                  <td>AED 1,100,000</td>
                  <td>Annie Bagni</td>
                </tr>
              </tbody>
            </table>
            <strong class="w-100 pl-10 border-bottom mb-20">Commission</strong>
            <dl>
                <dt>Rentals commision</dt>
                <dd></dd>
            </dl>
            <dl>
                <dt>From Landlord</dt>
                <dd><input class="input_small text-center" style="width:30px;" id="commision_from_landlord" name="commision_from_landlord" 
                value="{{(!empty($pricing->commision_from_landlord))? $pricing->commision_from_landlord :''}}" /> % <input class="input_small readonly" style="width:100px; background:#e3e3e3;" id="street_leaf" readonly name="street_leaf" value="" />
                </dd>
            </dl>
            <?php */ ?>
        </div>
        <div class="gray_bg"><button id="pricing_save_btn" type="submit" class="btn color-gray go_btn">Save and continue</button> &nbsp;<button type="reset" class="btn color-gray go_btn">Cancel</button></div>
        </form>
    </div>
    <div id="assignment" class="tab-pane p-10 fade @if(session()->has('tab')){{ (session()->get('tab') == 'assignment')? 'in active'  : '' }}@endif">
        <input type="hidden" name="pro_id" id="pro_id" value="{{ Crypt::encryptString($property->id) }}" />
        <input type="hidden" name="pro_type" id="pro_type" value="project" />
		<input type="hidden" name="status" id="project_status2" value="{{$status}}" />
      <div class="col-sm-12 p-0">
          <div class="col-sm-3 pl-0 marketing_box b_box">
              <?php /*
              <div class="border mb-20 pb-20">
                    <div class="col-sm-6 pt-10"><strong>Marketing</strong></div>
                    <div class="col-sm-6 pull-right pt-10"><i class="fa fa-pencil pull-right" aria-hidden="true"></i></div>
                    <div class="clearfix mt-20"></div>
                    <div class="col-sm-12 pt-10 details">
                        
                        <button class="btn w-100 color-green pull-right open_media">DLD Permit Number 123432123</button>
                        
                        <strong>featured</strong>
                        <dl><dt>By Agent</dt><dd><i style="font-size:22px" class="fa fa-star-o" aria-hidden="true"></i></dd></dl>
                        <dl><dt>By Luxiador</dt><dd><button class="btn color-red">No</button></dd></dl>
                        <strong>Luxiador Website</strong>
                        <dl><dt>full Listing</dt><dd><button class="btn color-green">Yes</button></dd></dl>
                        <dl><dt>Show Tag (price reduction..)</dt><dd><button class="btn color-green">Yes</button></dd></dl>
                        
                        <strong>Online Marketing</strong>
                        <dl><dt>Social Media</dt><dd><button class="btn color-green">Yes</button></dd></dl>
                        <dl><dt>The Journal</dt><dd><button class="btn color-green">Yes</button></dd></dl>
                        <dl><dt>PropertyFinder</dt><dd><button class="no-btn">Yes</button><button class="btn btn-blue">Edit</button></dd></dl>
                        <dl><dt>Dublzzle</dt><dd><button class="btn color-green">No</button></dd></dl>
                        
                        <strong>Offline Marketing</strong>
                        <dl><dt>The Private Collection</dt><dd><button class="btn color-green">No</button></dd></dl>
                        <dl><dt>The Journal</dt><dd><button class="btn color-green">Yes</button></dd></dl>
                        <dl><dt>Private Events</dt><dd><button class="btn color-green">Yes</button></dd></dl>
                        <dl><dt>Print Advertsing</dt><dd><button class="btn color-green">Yes</button></dd></dl>
                        
                    </div>
                </div>
              */ ?>  
                <div class="border mb-20 pb-20 document_box">
                    <div class="col-sm-6 pt-10"><strong>Documents</strong></div>
                    <div class="col-sm-6 pull-right pt-10">
                        <a style="color:#000;" id="document_edit" href="javascript:void(0)"><i class="fa fa-pencil pull-right" aria-hidden="true"></i></a>
                        <a id="document_view" style="color:#000;display:none;" href="javascript:void(0)"><i class="fa fa-eye pull-right" aria-hidden="true"></i></a>
                    </div>
                    <div class="clearfix mt-20"></div>
                    <div class="col-sm-12 pt-10 details" id="view_document">
                        <?php 
                            $media = \App\Models\Media::where(['module_id'=>$property->id, 'module_type'=>'document'])->get(); 
                        ?>
                        @foreach($media as $me)
                        <?php
                            if(!empty($me->title)){
                                if($me->title == 'identify_proof'){
                                    $title = 'Identify Proof';
                                }elseif($me->title == 'property_proof_POA'){
                                    $title = 'Property Proof & POA';
                                }elseif($me->title == 'doc_company_based_in_uae'){
                                    $title = 'Documents for company based in U.A.E';
                                }elseif($me->title == 'doc_company_based_outside_uae'){
                                    $title = 'Documents for company based outside U.A.E';
                                }else{$title = 'Untitled';}
                            }else{
                                $title = 'Untitled';
                            }
                            if(!empty($me->module_sub_type)){
                                if($me->module_sub_type == 'owners_passport'){
                                    $sub_title = 'Owners passport';
                                }elseif($me->module_sub_type == 'visa_page'){
                                    $sub_title = 'visa page';
                                }elseif($me->module_sub_type == 'emirates_id'){
                                    $sub_title = 'Emirates ID';
                                }elseif($me->module_sub_type == 'title_deed'){
                                    $sub_title = 'Title Deed (completed)';
                                }elseif($me->module_sub_type == 'pre_registration_title_deed'){
                                    $sub_title = 'Pre-Registration Title Deed';
                                }elseif($me->module_sub_type == 'developers_contract'){
                                    $sub_title = 'Developers contract';
                                }elseif($me->module_sub_type == 'noc_from-developer'){
                                    $sub_title = 'NOC from Developer';
                                }elseif($me->module_sub_type == 'affection_plan'){
                                    $sub_title = 'Affection Plan';
                                }elseif($me->module_sub_type == 'power_of_attorney'){
                                    $sub_title = 'Power of Attorney';
                                }elseif($me->module_sub_type == 'passport_copy_poa'){
                                    $sub_title = 'Passport copy of POA holder POA must be in Arabic and English';
                                }elseif($me->module_sub_type == 'floor_plan_available'){
                                    $sub_title = 'Floor plan/floor plate/plot plan, if available';
                                }elseif($me->module_sub_type == 'tenancy_contract'){
                                    $sub_title = 'Tenancy Contract';
                                }elseif($me->module_sub_type == 'additional_document_leasing'){
                                    $sub_title = 'Additional Documents for Leasing';
                                }elseif($me->module_sub_type == 'warranty_documents'){
                                    $sub_title = 'Warranty documents';
                                }elseif($me->module_sub_type == 'maintenance_agreements'){
                                    $sub_title = 'Maintenance agreements';
                                }elseif($me->module_sub_type == 'copy_of_trade_license'){
                                    $sub_title = 'Copy of Trade License';
                                }elseif($me->module_sub_type == 'passport_copy'){
                                    $sub_title = 'Passport copy';
                                }elseif($me->module_sub_type == 'proof_signatory_authorized_company'){
                                    $sub_title = 'Proof that signatory is authorized to represent Company';
                                }elseif($me->module_sub_type == 'copy_of_certificate_incorporation'){
                                    $sub_title = 'Copy of Certificate of Incorporation';
                                }elseif($me->module_sub_type == 'copy_of_memorandum_and_articles_association'){
                                    $sub_title = 'Copy of Memorandum and Articles of Association';
                                }elseif($me->module_sub_type == 'copy_of_board_resolution'){
                                    $sub_title = 'Copy of Board Resolution';
                                }elseif($me->module_sub_type == 'power_of_attorney_and_signatory_passport_copy'){
                                    $sub_title = 'Power of Attorney and signatory\'s passport copy';
                                }else{$sub_title = 'Untitled';}
                            }else{
                                $sub_title = 'Untitled';
                            }
                        
                        ?>
                        <dl id="media_item_{{$me->id}}">
                            <dt class="col-sm-1 p-0">
                                <a target="_blank" href="{{ url('/').'/public/upload/'.$me->path}}">
                                <i class="fa fa-file-text-o" aria-hidden="true"></i>
                                </a>
                            </dt>
                            <dd class="col-sm-11 p-0">
                                <?php 
                                $m_title ='';
                                $sub_title = (!empty($sub_title))? '('.$sub_title.')' : '';
                                $m_title = $title.' '.$sub_title;
                                $mn_title = substr($m_title, 0, 30).'..';
                                ?>
                                <a data-toggle="tooltip" data-placement="top" title="{{$m_title}}" class="pull-left" target="_blank" href="{{ url('/').'/public/upload/'.$me->path}}">{{$mn_title}}</a>
                                <a class="pull-right" href="javascript:void(0)" onclick="delete_media_item({{$me->id}})"><i class="md md-delete del_icon"></i></a>
                            </dd>
                        </dl>
                        @endforeach
                    </div>
                    <div class="col-sm-12 pt-10 details" id="edit_document" style="display:none;">
                        {!! Form::open(array('url' => array('admin/upload_document'),'role'=>'form','enctype' => 'multipart/form-data')) !!}
                        <input type="hidden" name="module_id" value="{{ $property->id }}" />
                        <input type="hidden" name="module_type" value="document" />
                    	<p class="mb-20 w-100">
                    	    @php $doc_title = (!empty($doc->title))? $doc->title : old('title'); @endphp
                    	    <select name="title" id="document_entry" placeholder="document Title" class="w-100 record-count" record-count="{{(!empty($doc->title))? 1 : 0}}">
                    	        <option>Choose Document</option>
                    	        <option value="identify_proof" {{($doc_title == 'identify_proof')? 'selected="selected"' : ''}}>Identify Proof</option>
                    	        <option value="property_proof_POA" {{($doc_title == 'property_proof_POA')? 'selected="selected"' : ''}}>Property Proof & POA</option>
                    	        <option value="doc_company_based_in_uae" {{($doc_title == 'doc_company_based_in_uae')? 'selected="selected"' : ''}}>Documents for company based in U.A.E</option>
                    	        <option value="doc_company_based_outside_uae" {{($doc_title == 'doc_company_based_outside_uae')? 'selected="selected"' : ''}}>Documents for company based outside U.A.E</option>
                    	   </select>
                    	</p>
                    	<p class="mb-20 w-100">
                    		<select id="document_type_1" class="w-100 document_type" style="display:none">
                    		    <option>Choose Document Type</option>
                    		    <option value="owners_passport">Owners passport</option>
                    		    <option value="visa_page">visa page </option>
                    		    <option value="emirates_id">Emirates ID </option>
                    		</select>
                    		<select id="document_type_2" class="w-100 document_type" style="display:none">
                    		    <option>Choose Document Type</option>
                    		    <option value="title_deed">Title Deed (completed)</option>
                    		    <option value="pre_registration_title_deed"> Pre-Registration Title Deed</option>
                    		    <option value="developers_contract">Developers contract</option>
                    		    <option value="noc_from-developer">NOC from Developer </option>
                    		    <option value="affection_plan">Affection Plan</option>
                    		    <option value="power_of_attorney">Power of Attorney </option>
                    		    <option value="passport_copy_poa">Passport copy of POA holder POA must be in Arabic and English</option>
                    		    <option value="floor_plan_available">Floor plan/floor plate/plot plan, if available</option>
                    		    <option value="tenancy_contract">Tenancy Contract</option>
                    		    <option value="additional_document_leasing">Additional Documents for Leasing</option>
                    		    <option value="warranty_documents">Warranty documents</option>
                    		    <option value="maintenance_agreements">Maintenance agreements</option>
                    		</select>
                    		<select id="document_type_3" class="w-100 document_type" style="display:none">
                    		    <option>Choose Document Type</option>
                    		    <option value="copy_of_trade_license">Copy of Trade License</option>
                    		    <option value="passport_copy">Passport copy</option>
                    		    <option value="power_of_attorney">Power of Attorney</option>
                    		</select>
                    		<select id="document_type_4" class="w-100 document_type" style="display:none">
                    		    <option>Choose Document Type</option>
                    		    <option value="proof_signatory_authorized_company">Proof that signatory is authorized to represent Company</option>
                    		    <option value="copy_of_certificate_incorporation">Copy of Certificate of Incorporation</option>
                    		    <option value="copy_of_memorandum_and_articles_association">Copy of Memorandum and Articles of Association</option>
                    		    <option value="copy_of_board_resolution">Copy of Board Resolution</option>
                    		    <option value="power_of_attorney_and_signatory_passport_copy">Power of Attorney and signatory's passport copy</option>
                    		</select>
                    		<input type="hidden" name="document_type" id="document_type" value="" />
                    	</p>
                    	<p class="w-100">
                    	    <input type="file" placeholder="Upload Document" value="{{(!empty($doc->path))? $doc->path : ''}}" name="file" class="w-100 record-count" record-count="{{(!empty($doc->path))? 1 : 0}}" />
                    	</p>
                    	<div class="clearfix"></div>
                        <div class="gray_bg"><button type="submit" class="btn color-gray go_btn">Save and continue</button> &nbsp;<button type="reset" class="btn color-gray go_btn">Cancel</button></div>
                        <div class="clearfix"></div>
                        </form>
                    </div>
            </div>
        </div>
          <div class="col-sm-6 pl-0">
                <div class="border col-sm-12 pt-10 pb-10">
                    <div class="col-sm-1 p-0"><img class="img-responsive img-circle" src="https://www.luxiador.com/public/upload/no-image.png" style="height: 40px;"></div>
                    <div class="col-sm-11 pr-0">
                        <textarea name="comment" class="w-100 no-design" id="comment_content" placeholder="What's happening?"></textarea>
                        <button id="post_comments" class="btn btn-outline-secondary pull-right blue_btn">Post Comments</button>
                    </div>
                </div>
                
                <div id="comment_msg_contaion"></div>
                
                <div class="border col-sm-12 p-0 mt-20">
                    <div class="panel-group" id="accordion_comments" role="tablist" aria-multiselectable="false">
                        <?php
                        $comments = \App\Models\Comments::where('p_id', $property->id)->get();
                        foreach($comments as $c){ 
                            $cu = \App\Models\User::where('id', $c->send_by)->first();
                            $u_img =(!empty($cu->image_icon))? 'public/upload/members/'.$cu->image_icon.'-s.jpg' : 'public/upload/no-image.png';
                        ?>
                        <div class="panel panel-default">
                          <div class="panel-heading" role="tab" id="heading_{{$c->id}}">
                             <h5 class="panel-title">
                                 <img class="img-responsive img-circle pull-left u_pic" src="{{url('/').'/'.$u_img}}" />
                                 <a href="javascript:void(0)" class="disc_user">{{(!empty($cu->full_name))? $cu->full_name : ''}}</a><span> . {{(!empty($cu->send_date))? date("M d", strtotime($cu->send_date)) : ''}}</span>
                                <a role="button" data-toggle="collapse" class="accordion-plus-toggle pull-right mb-20 collapsed pannel_arrow" data-parent="#accordion7401210" href="#collapse_{{$c->id}}" aria-expanded="false" aria-controls="collapse_{{$c->id}}"><i class="fa fa-angle-down" aria-hidden="true"></i></a>
                             <p class="u_ac">{{(!empty($cu->full_name))? $cu->full_name : ''}} has commented.</p>
                             </h5>
                          </div>
                          <div id="collapse_{{$c->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="heading_{{$c->id}}">
                             <div class="panel-body">{{$c->comment}}</div>
                          </div>
                        </div>
                       <?php } ?>
                    </div>
                </div>
          </div>
          <div class="col-sm-3 listing-agent">
              <div class="border mb-20 pb-20">
                    <div class="col-sm-6 pt-10"><strong>Listing Agent</strong></div>
                    <div class="col-sm-6 pull-right pt-10">
                        <a style="color:#000;" id="listing_agent_edit" href="javascript:void(0)"><i class="fa fa-pencil pull-right" aria-hidden="true"></i></a>
	                    <a id="listing_agent_view" style="color:#000;display:none;" href="javascript:void(0)"><i class="fa fa-eye pull-right" aria-hidden="true"></i></a>
                    </div>
                    <div class="clearfix"></div>
					<?php
						$l_id_agents= array();
						$l_agent_ids = (!empty($property->listing_agent_id))? $property->listing_agent_id : '';

						if(strpos($l_agent_ids, ',') !== false){
							$l_id_agents = explode(",",$l_agent_ids);
						}else{
						   $l_id_agents[] = $l_agent_ids; 
						}
					?>
                    <div class="col-sm-12 pt-10 details" id="view_listing_agent">
                        <?php 
						foreach($l_id_agents as $lia){
                            $agent= getUserInfo($lia); 
                            if(!empty($agent->image_icon)){ $agent_img = 'members/'.$agent->image_icon.'-s.webp'; }else{ $agent_img = 'no-image.png'; } 
                        $email = (!empty($agent->email))? $agent->email : '';
						?>
                        <a target="_blank" href="{{url('/user/'.$email)}}" class="btn bt-with-img"><img class="img-responsive img-circle small-pick pull-left" src="{{ url('/')}}/public/upload/{{$agent_img}}" /> <span class="p-10">{{(!empty($agent->full_name))? $agent->full_name : ''}}</span> <i class="fa fa-link" aria-hidden="true"></i></a>
                        <?php } ?>
						<div class="clearfix mt-20"></div>
						<!--
                        <strong>Identifying channel</strong>
                        <p class="mb-5">{{$property->identifying_channel}}</p>
                        <strong>Marketing channel</strong>
                        <p class="mb-5">{{$property->marketing_channel}}</p>
                        <strong>Contact channel</strong>
                        <p class="mb-5">{{$property->contact_channel}}</p>
						-->
                    </div>
                    <div class="col-sm-12 pt-10 details" id="edit_listing_agent" style="display:none;">
                        {!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!}
							<p class="mb-5">
								<select name="listing_agent_id[]" class="mb-20 w-100 record-count" record-count="{{(!empty($property->listing_agent_id))? 1 : 0}}" multiple>
									<option>Select Agent</option>
									@foreach($agents as $agent)
										<option value="{{$agent->id}}" <?php if (in_array($agent->id, $l_id_agents)){ echo 'selected';}else{ echo '';} ?>>{{$agent->full_name}}</option>
									@endforeach
								</select>
							</p>
							<!--
							<p class="mb-20 w-100">
								<input type="text" placeholder="Identifying Channel" value="{{$property->identifying_channel}}" name="identifying_channel" class="w-100 record-count" record-count="{{(!empty($property->identifying_channel))? 1 : 0}}" />
							</p>
							<p class="mb_20 w-100">
								<input type="text" placeholder="Marketing Channel" value="{{$property->marketing_channel}}" name="marketing_channel" class="w-100 record-count" record-count="{{(!empty($property->identifying_channel))? 1 : 0}}" />
							</p>
							<p class="mb-20 w-100">
								<input type="text" placeholder="Contact Channel" value="{{$property->contact_channel}}" name="contact_channel" class="w-100 record-count" record-count="{{(!empty($property->contact_channel))? 1 : 0}}" />
							</p>
							-->
							<div class="clearfix"></div>
							<div class="gray_bg"><button type="submit" name="assignment_submit" class="btn color-gray go_btn">Save and continue</button> &nbsp;<button type="reset" class="btn color-gray go_btn">Cancel</button></div>
							<div class="clearfix"></div>
                        </form>
                    </div>
                </div>
                
                <div class="border mb-20 pb-20">
                    <div class="col-sm-6 pt-10"><strong>Contact</strong></div>
                    <div class="col-sm-6 pull-right pt-10">
                        <a style="color:#000;" id="listing_owner_edit" href="javascript:void(0)"><i class="fa fa-pencil pull-right" aria-hidden="true"></i></a>
                        <a id="listing_owner_view" style="color:#000;display:none;" href="javascript:void(0)"><i class="fa fa-eye pull-right" aria-hidden="true"></i></a>
                    </div>
                    <div class="clearfix"></div>
                    <div class="col-sm-12 pt-10 details" id="view_listing_owner">
						<?php
							$owner_ids = (!empty($property->owner_id))? $property->owner_id : '';
							$ownerids = array();
							if (strpos($owner_ids, ',') !== false) {
								$ownerids = explode(",",$owner_ids);
							}else{
							   $ownerids[] = $owner_ids; 
							}
							$wcontacts = \App\Models\ContactUs::whereIn('id', $ownerids)->get(); 
							foreach($wcontacts as $wcontact){
								$owner_img = 'no-image.png';
						?>
								<a target="_blank" href="{{url('/admin/contact/edit/'.$wcontact->id)}}" class="btn bt-with-img">
									<img class="img-responsive img-circle small-pick pull-left" src="{{ url('/')}}/public/upload/{{$owner_img}}" /> 
									<span class="p-10">{{(!empty($wcontact->name))? $wcontact->name : ''}}</span> 
									<i class="fa fa-link" aria-hidden="true"></i>
								</a>
								<div class="clearfix mt-20"></div>
							<?php } ?>
						<?php
							$dev_ids = (!empty($property->owner_developer_id))? $property->owner_developer_id : '';
							$devids = array();
							if (strpos($dev_ids, ',') !== false) {
								$devids = explode(",",$dev_ids);
							}else{
							   $devids[] = $dev_ids; 
							}
							$devcontacts = \App\Models\Internationaldevelopers::whereIn('id', $devids)->get(); 
							foreach($devcontacts as $devcontact){
								if(!empty($devcontact->image)){
									$owner_img = $devcontact->image.'.jpg';
								}else{
									$owner_img = 'no-image.png';
								}
						?>
								<a target="_blank" href="{{url('/developers/'.$devcontact->seo_slug)}}" class="btn bt-with-img">
									<img class="img-responsive img-circle small-pick pull-left" src="{{ url('/')}}/public/upload/developers/{{$owner_img}}" /> 
									<span class="p-10">{{(!empty($devcontact->name))? $devcontact->name : ''}}</span> 
									<i class="fa fa-link" aria-hidden="true"></i>
								</a>
								<div class="clearfix mt-20"></div>
							<?php } ?>	
						@if(!empty($property->owner_agreement))
                        <strong>Agreement</strong>
                        <p class="mb-5">{{$property->owner_agreement}}</p>
						@endif
						@if(!empty($property->owner_commision))
                        <strong>Commision</strong>
                        <p class="mb-5">{{$property->owner_commision}}</p>
						@endif
						@if(!empty($property->owner_creation_date))
                        <strong>Creation Date</strong>
                        <p class="mb-5">{{$property->owner_creation_date}}</p>
						@endif
						@if(!empty($property->owner_listing_date))
                        <strong>Listing Date</strong>
                        <p class="mb-5">{{$property->owner_listing_date}}</p>
						@endif
                    </div>
                    <div class="col-sm-12 pt-10 details" id="edit_listing_owner" style="display:none;">
                        {!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!}
                        <p class="mb-5 w-100">
                        	<select name="owner_id[]" id="add_contact" multiple class="mb-20 w-100 record-count" record-count="{{(!empty($property->owner_id))? 1 : 0}}">
                        	    <option {{(!empty($wcontact->name))? 'selected' : ''}}>{{(!empty($wcontact->name))? $wcontact->name : 'Select Contact'}}</option>
                        	</select>
                    	</p>
						<p class="mb-5 w-100">
						<strong>Developer</strong>
                        	<select name="owner_developer_id" id="add_developer" class="mb-20 w-100 record-count" record-count="{{(!empty($property->owner_developer_id))? 1 : 0}}">
                        	    <option>{{(!empty($devcontact->name))? $devcontact->name : 'Select Developer'}}</option>
                        	</select>
                    	</p>
                    	<p class="mb-20 w-100">
                    	    <input type="text" placeholder="Contact Agreement" value="{{$property->owner_agreement}}" name="owner_agreement" class="w-100 record-count" record-count="{{(!empty($property->owner_agreement))? 1 : 0}}" />
                    	</p>
                    	<p class="mb_20 w-100">
                    	    <input type="text" placeholder="Contact Commision" value="{{$property->owner_commision}}" name="owner_commision" class="w-100 record-count" record-count="{{(!empty($property->owner_commision))? 1 : 0}}" />
                    	</p>
                    	<p class="mb-20 w-100">
                    	    <input type="date" placeholder="Contact Creation Date" value="{{$property->owner_creation_date}}" name="owner_creation_date" class="w-100 record-count" record-count="{{(!empty($property->owner_creation_date))? 1 : 0}}" />
                    	</p>
                    	<p class="mb-20 w-100">
                    	    <input type="date" placeholder="Contact Listing Date" value="{{$property->owner_listing_date}}" name="owner_listing_date" class="w-100 record-count" record-count="{{(!empty($property->owner_listing_date))? 1 : 0}}" />
                    	</p>
                    	<div class="clearfix"></div>
                        <div class="gray_bg"><button type="submit" name="add_contact" class="btn color-gray go_btn">Save and continue</button> &nbsp;<button type="reset" class="btn color-gray go_btn">Cancel</button></div>
                        <div class="clearfix"></div>
                        </form>
                    </div>
                </div>
          </div>
      </div>
    </div>
    <div id="locations" class="tab-pane fade @if(session()->has('tab')){{ (session()->get('tab') == 'locations')? 'in active'  : '' }}@endif">
        {!! Form::open(array('url' => array('admin/properties/locations'),'role'=>'form','enctype' => 'multipart/form-data')) !!}
            <input type="hidden" name="id" value="{{ Crypt::encryptString($property->id) }}" />
            <input type="hidden" name="type" value="project" />
			<input type="hidden" name="status" id="project_status3" value="{{$status}}" />
            <!--<div class="gray_bg"><span>Copy information from another Listing</span><input type="text" placeholder="Introduce the Listing ID" class="input_small" /><button class="btn color-gray go_btn">Go</button></div>-->
            <div class="t_box">
                <strong class="w-100 p-10">Select Operation, Property type and Location</strong>
                <?php /*
                <dl class="record-count" record-count="{{(!empty($location->available_from))? 1 : 0}}">
                    <dt>Completion</dt>
                    <dd><input type="date" class="input_small" name="available_from" value="{{(!empty($location->available_from))? $location->available_from : ''}}" />
                    </dd>
                </dl>
                
                <dl class="record-count" record-count="{{(!empty($location->available_apartment))? 1 : 0}}">
                    <dt>Apartment ready</dt>
                    <dd>
                        <?php $avpart = (!empty($location->available_apartment))? $location->available_apartment : old('available_apartment'); ?>
                        <label class="radio-inline">
                          <input type="radio" name="available_apartment" value="yes" {{($avpart == 'yes')? 'checked' : '' }}>Yes
                        </label>
                        <label class="radio-inline">
                          <input type="radio" name="available_apartment" value="no" {{($avpart == 'no')? 'checked' : '' }}>No
                        </label>
                    </dd>
                </dl>
                
                @if($listing_type != 'Rental')
                <dl class="record-count" record-count="{{(!empty($location->construction))? 1 : 0}}">
                    <dt>Construction</dt>
                    <dd>
                        <?php $construction = (!empty($location->construction))? $location->construction : 0; ?>
                        <label class="radio-inline">
                          <input type="radio" name="construction" value="ready" {{($construction == 'ready')? 'checked' : '' }}>Ready
                        </label>
                        <label class="radio-inline">
                          <input type="radio" name="construction" value="off-plan" {{($construction == 'off-plan')? 'checked' : '' }}>Off-plan
                        </label>
                        <label class="radio-inline">
                          <input type="radio" name="construction" value="Secondary off-plan" {{($construction == 'Secondary off-plan')? 'checked' : '' }}>secondary-off-plan
                        </label>
                    </dd>
                </dl>
                @endif
                */ ?>
                <strong class="w-100 pl-10 border-bottom mb-20">Address</strong>
                <dl class="record-count" record-count="{{(!empty($location->ownPlaces))? 1 : 0}}">
                    <dt>Select Address for Latitude/Longitude</dt>
                    <dd>
                        <?php //convert_uudecode() ?>
                        <input type="text" class="input_small" id="ownPlaces" placeholder="Enter address.." name="ownPlaces" value="{{(!empty($location->ownPlaces))? $location->ownPlaces : old('ownPlaces')}}" />
                        <strong>&nbsp;&nbsp;&nbsp;</strong>&nbsp;<span>Latitude</span>
                        <input type="text" class="input_small readonly" name="latitude" id="latitude" readonly value="{{(!empty($location->latitude))? $location->latitude : old('latitude')}}" />
                        <span>Longitude</span>
                        <input type="text" class="input_small readonly" name="longitude" id="longitude" readonly value="{{(!empty($location->longitude))? $location->longitude : old('longitude')}}" />
                    </dd>
                </dl>
                <!-- class="record-count" record-count="{{(!empty($location->address))? 1 : 0}}" -->
                <dl style="display:none;">
                    <dt>Street/Leaf</dt>
                    <dd><input type="text" class="input_small" name="address" value="{{(!empty($location->address))? $location->address : old('address')}}" />
                    </dd>
                </dl>
                <!--<dl class="record-count" record-count="{{(!empty($location->unit_number))? 1 : 0}}">
                    <dt>Unit number</dt>
                    <dd><input type="text" class="input_small" name="unit_number" value="{{(!empty($location->unit_number))? $location->unit_number : ''}}" />
                    </dd>
                </dl>-->
                <!-- class="record-count" record-count="{{(!empty($location->floor_number))? 1 : 0}}" -->
                <dl style="display:none;">
                    <dt>Floor number</dt>
                    <dd><input type="text" class="input_small" name="floor_number" value="{{(!empty($location->floor_number))? $location->floor_number: old('floor_number')}}" />
                    </dd>
                </dl>
                <strong class="w-100 pl-10 border-bottom">Lifestyle</strong>
                <strong class="w-100 p-10">Select lifestyle(s)</strong>
                <?php
                    $ls_ids = (!empty($location->lifestyle_id))? $location->lifestyle_id : '';
                    $life_styles = array();
                    if (strpos($ls_ids, ',') !== false) {
                        $life_styles = explode(",",$ls_ids);
                    }else{
                       $life_styles[] = $ls_ids; 
                    }
                ?>
                @foreach($lifestyles as $lifestyle)
                <dl class="record-count" record-count="{{(!empty($location->lifestyle_id))? 1 : 0}}">
                    <dt>{{$lifestyle->name}}</dt>
                    <dd>
                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                          <label class="btn <?php if (in_array($lifestyle->id, $life_styles)){ echo 'active';}else{ echo ''; } ?>">
                            <input type="radio" name="lifestyle_id[{{$lifestyle->id}}]" value="{{$lifestyle->id}}" class="toggle_click_blue" <?php if (in_array($lifestyle->id, $life_styles)){ echo 'checked';}else{ echo ''; } ?>> Yes
                          </label>
                          <label class="btn no-color <?php if (!in_array($lifestyle->id, $life_styles)){ echo 'active';}else{ echo ''; } ?>">
                            <input type="radio" name="lifestyle_id[{{$lifestyle->id}}]" value="" class="toggle_click_red" id="option3" <?php if (!in_array($lifestyle->id, $life_styles)){ echo 'checked';}else{ echo ''; } ?>> No
                          </label>
                        </div>
                    </dd>
                </dl>
                @endforeach
                <strong class="w-100 pl-10 border-bottom">Unit Type</strong>
                <strong class="w-100 p-10">Residential</strong>
                <dl class="record-count" record-count="{{(!empty($location->apartment))? 1 : 0}}">
                    <dt>Apartment</dt>
                    <dd>
        
                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                            <?php
                            
                            function compair_check($column, $string){
                                $apartment = (!empty($column))? $column : '';
                                if (strpos($apartment, ',') !== false) {
                                    $arr = explode(",",$apartment);
                                    if (in_array($string, $arr)){
                                        echo 'checked="checked"';
                                    }else{
                                        echo '';
                                    }
                                }else{
                                   if($apartment == $string){
                                       echo 'checked="checked"';
                                   }else{
                                       echo '';
                                   } 
                                }
                            }
                            function m_active($column, $string){
                                $apartment = (!empty($column))? $column : '';
                                if (strpos($apartment, ',') !== false) {
                                    $arr = explode(",",$apartment);
                                    if (in_array($string, $arr)){
                                        echo 'active';
                                    }else{
                                        echo '';
                                    }
                                }else{
                                   if($apartment == $string){
                                       echo 'active';
                                   }else{
                                       echo '';
                                   } 
                                }
                            }
                            ?>
                            <!--
                          <label class="btn <?php if(!empty($location->apartment)){ m_active($location->apartment, 'Studio'); } ?>">
                            <input type="checkbox" name="apartment[]" value="Studio" class="toggle_click_blue" <?php if(!empty($location->apartment)){ compair_check($location->apartment, 'Studio'); } ?>> Studio
                          </label>-->
                          <label class="btn <?php if(!empty($location->apartment)){ m_active($location->apartment, 'Apartments'); } ?>">
                            <input type="checkbox" name="apartment[]" value="Apartments" class="toggle_click_red" <?php if(!empty($location->apartment)){ compair_check($location->apartment, 'Apartments'); } ?>> Apartments
                          </label>
                          <label class="btn <?php if(!empty($location->apartment)){  m_active($location->apartment, 'Penthouses'); } ?>">
                            <input type="checkbox" name="apartment[]" value="Penthouses" class="toggle_click_red" <?php if(!empty($location->apartment)){ compair_check($location->apartment, 'Penthouses'); } ?>> Penthouses
                          </label>
                          <label class="btn <?php if(!empty($location->apartment)){ m_active($location->apartment, 'Duplexes'); } ?>">
                            <input type="checkbox" name="apartment[]" value="Duplexes" class="toggle_click_red" <?php if(!empty($location->apartment)){ compair_check($location->apartment, 'Duplexes'); } ?>> Duplexes
                          </label>
                          <label class="btn <?php if(!empty($location->apartment)){ m_active($location->apartment, 'Serviced Apartments'); } ?>">
                            <input type="checkbox" name="apartment[]" value="Serviced Apartments" class="toggle_click_red" <?php if(!empty($location->apartment)){ compair_check($location->apartment, 'Serviced Apartments'); } ?>> Serviced Apartments
                          </label>
                          <label class="btn <?php if(!empty($location->apartment)){ m_active($location->apartment, 'Multi-unit'); } ?>">
                            <input type="checkbox" name="apartment[]" value="Multi-unit" class="toggle_click_red" <?php if(!empty($location->apartment)){ compair_check($location->apartment, 'Multi-unit'); } ?>> Multi-unit
                          </label>
                          <label class="btn <?php if(!empty($location->apartment)){ m_active($location->apartment, 'Lofts'); } ?>">
                            <input type="checkbox" name="apartment[]" value="Lofts" class="toggle_click_red" <?php if(!empty($location->apartment)){ compair_check($location->apartment, 'Lofts'); } ?>> Lofts
                          </label>
                          
                          <label class="btn <?php if(!empty($location->apartment)){ m_active($location->apartment, 'Triplexes'); } ?>">
                            <input type="checkbox" name="apartment[]" value="Triplexes" class="toggle_click_red" <?php if(!empty($location->apartment)){ compair_check($location->apartment, 'Triplexes'); } ?>> Triplexes
                          </label>
                          <label class="btn <?php if(!empty($location->apartment)){ m_active($location->apartment, 'Bulk units'); } ?>">
                            <input type="checkbox" name="apartment[]" value="Bulk units" class="toggle_click_red" <?php if(!empty($location->apartment)){ compair_check($location->apartment, 'Bulk units'); } ?>> Bulk units
                          </label>
                          <label class="btn <?php if(!empty($location->apartment)){ m_active($location->apartment, 'Full Floor'); } ?>">
                            <input type="checkbox" name="apartment[]" value="Full Floor" class="toggle_click_red" <?php if(!empty($location->apartment)){ compair_check($location->apartment, 'Full Floor'); } ?>> Full Floor
                          </label>
                          <label class="btn <?php if(!empty($location->apartment)){ m_active($location->apartment, 'Half Floor'); } ?>">
                            <input type="checkbox" name="apartment[]" value="Half Floor" class="toggle_click_red" <?php if(!empty($location->apartment)){ compair_check($location->apartment, 'Half Floor'); } ?>> Half Floor
                          </label>
                        </div>
                        
                    </dd>
                </dl>
                <dl>
                    <dt>Villa</dt>
                    <dd>
                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                          <label class="btn <?php if(!empty($location->villa)){ m_active($location->villa, 'Villas'); } ?>">
                            <input type="checkbox" name="villa[]" value="Villas" class="toggle_click_blue" <?php if(!empty($location->villa)){ compair_check($location->villa, 'Villas'); } ?>> Villas
                          </label>
                          <label class="btn <?php if(!empty($location->villa)){ m_active($location->villa, 'Semi-detached Townhouse'); } ?>">
                            <input type="checkbox" name="villa[]" value="Semi-detached Townhouse" class="toggle_click_red" <?php if(!empty($location->villa)){ compair_check($location->villa, 'Semi-detached Townhouse'); } ?>> Semi-detached Townhouse
                          </label>
                          <label class="btn <?php if(!empty($location->villa)){ m_active($location->villa, 'Attached Townhouse'); } ?>">
                            <input type="checkbox" name="villa[]" value="Attached Townhouse" class="toggle_click_red" <?php if(!empty($location->villa)){ compair_check($location->villa, 'Attached Townhouse'); } ?>> Attached Townhouse
                          </label>
                          <label class="btn <?php if(!empty($location->villa)){ m_active($location->villa, 'Serviced Villa'); } ?>">
                            <input type="checkbox" name="villa[]" value="Serviced Villa" class="toggle_click_red" <?php if(!empty($location->villa)){ compair_check($location->villa, 'Serviced Villa'); } ?>> Serviced Villa
                          </label>
                          <label class="btn <?php if(!empty($location->villa)){ m_active($location->villa, 'Bungalow'); } ?>">
                            <input type="checkbox" name="villa[]" value="Bungalow" class="toggle_click_red" <?php if(!empty($location->villa)){ compair_check($location->villa, 'Bungalow'); } ?>>Bungalow
                          </label>
                          <label class="btn <?php if(!empty($location->villa)){ m_active($location->villa, 'Townhouses'); } ?>">
                            <input type="checkbox" name="villa[]" value="Townhouses" class="toggle_click_red" <?php if(!empty($location->villa)){ compair_check($location->villa, 'Townhouses'); } ?>>Townhouses
                          </label>
                        </div>
                    </dd>
                </dl>
                <dl>
                    <dt>Commercial</dt>
                    <dd>
                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                          <label class="btn <?php if(!empty($location->user_commercial)){ m_active($location->user_commercial, 'Retail'); } ?>">
                            <input type="checkbox" name="user_commercial[]" value="Retail" class="toggle_click_blue" <?php if(!empty($location->user_commercial)){ compair_check($location->user_commercial, 'Retail'); } ?>> Retail
                          </label>
                          <label class="btn <?php if(!empty($location->user_commercial)){ m_active($location->user_commercial, 'Office'); } ?>">
                            <input type="checkbox" name="user_commercial[]" value="Office" class="toggle_click_red" <?php if(!empty($location->user_commercial)){ compair_check($location->user_commercial, 'Office'); } ?>>Office
                          </label>
                          <label class="btn <?php if(!empty($location->user_commercial)){ m_active($location->user_commercial, 'Factory'); } ?>">
                            <input type="checkbox" name="user_commercial[]" value="Factory" class="toggle_click_red" <?php if(!empty($location->user_commercial)){ compair_check($location->user_commercial, 'Factory'); } ?>>Factory
                          </label>
                          
                          <label class="btn <?php if(!empty($location->user_commercial)){ m_active($location->user_commercial, 'Restaurants'); } ?>">
                            <input type="checkbox" name="user_commercial[]" value="Restaurants" class="toggle_click_red" <?php if(!empty($location->user_commercial)){ compair_check($location->user_commercial, 'Restaurants'); } ?>>Restaurants
                          </label>
                          <label class="btn <?php if(!empty($location->user_commercial)){ m_active($location->user_commercial, 'Shop'); } ?>">
                            <input type="checkbox" name="user_commercial[]" value="Shop" class="toggle_click_red" <?php if(!empty($location->user_commercial)){ compair_check($location->user_commercial, 'Shop'); } ?>>Shop
                          </label>
                          <label class="btn <?php if(!empty($location->user_commercial)){ m_active($location->user_commercial, 'Showrooms'); } ?>">
                            <input type="checkbox" name="user_commercial[]" value="Showrooms" class="toggle_click_red" <?php if(!empty($location->user_commercial)){ compair_check($location->user_commercial, 'Showrooms'); } ?>>Showrooms
                          </label>
                        </div>
                    </dd>
                </dl>
                <dl>
                    <dt>Land</dt>
                    <dd>
                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                          <label class="btn <?php if(!empty($location->land)){ m_active($location->land, 'Plots'); } ?>">
                            <input type="checkbox" name="land[]" value="Plots" class="toggle_click_blue" <?php if(!empty($location->land)){ compair_check($location->land, 'Plots'); } ?>> Plots
                          </label>
                        </div>
                    </dd>
                </dl>
                <strong class="w-100 p-10">Commercial</strong>
                <dl>
                    <dt>Residential</dt>
                    <dd>
                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                          <label class="btn <?php if(!empty($location->residential)){ m_active($location->residential, 'Residential'); } ?>">
                            <input type="checkbox" name="residential[]" value="Residential" class="toggle_click_blue" <?php if(!empty($location->residential)){ compair_check($location->residential, 'Residential'); } ?>> Residential
                          </label>
                          <label class="btn <?php if(!empty($location->residential)){ m_active($location->residential, 'Residential Building'); } ?>">
                            <input type="checkbox" name="residential[]" value="Residential Building" class="toggle_click_blue" <?php if(!empty($location->residential)){ compair_check($location->residential, 'Residential Building'); } ?>> Residential Building
                          </label>
                          <label class="btn <?php if(!empty($location->residential)){ m_active($location->residential, 'Commercial Building'); } ?>">
                            <input type="checkbox" name="residential[]" value="Commercial Building" class="toggle_click_blue" <?php if(!empty($location->residential)){ compair_check($location->residential, 'Commercial Building'); } ?>> Commercial Building
                          </label>
                        </div>
                    </dd>
                </dl>
                <dl>
                    <dt>Commercial</dt>
                    <dd>
                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                          <label class="btn <?php if(!empty($location->commercial)){ m_active($location->commercial, 'Offices'); } ?>">
                            <input type="checkbox" name="commercial[]" value="Offices" class="toggle_click_blue" <?php if(!empty($location->commercial)){ compair_check($location->commercial, 'Offices'); } ?>> Offices
                          </label>
                          <label class="btn <?php if(!empty($location->commercial)){ m_active($location->commercial, 'Car Park'); } ?>">
                            <input type="checkbox" name="commercial[]" value="Car Park" class="toggle_click_blue" <?php if(!empty($location->commercial)){ compair_check($location->commercial, 'Car Park'); } ?>> Car Park
                          </label>
                          <label class="btn <?php if(!empty($location->commercial)){ m_active($location->commercial, 'Retail'); } ?>">
                            <input type="checkbox" name="commercial[]" value="Retail" class="toggle_click_blue" <?php if(!empty($location->commercial)){ compair_check($location->commercial, 'Retail'); } ?>> Retail
                          </label>
                          <label class="btn <?php if(!empty($location->commercial)){ m_active($location->commercial, 'Hotel Apartment'); } ?>">
                            <input type="checkbox" name="commercial[]" value="Hotel Apartment" class="toggle_click_blue" <?php if(!empty($location->commercial)){ compair_check($location->commercial, 'Hotel Apartment'); } ?>> Hotel Apartment
                          </label>
                        </div>
                    </dd>
                </dl>
                <dl>
                    <dt>Healthcare</dt>
                    <dd>
                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                          <label class="btn <?php if(!empty($location->healthcare)){ m_active($location->healthcare, 'Hospitals'); } ?>">
                            <input type="checkbox" name="healthcare[]" value="Hospitals" class="toggle_click_blue" <?php if(!empty($location->healthcare)){ compair_check($location->healthcare, 'Hospitals'); } ?>> Hospitals
                          </label>
                          <label class="btn <?php if(!empty($location->healthcare)){ m_active($location->healthcare, 'Clinics'); } ?>">
                            <input type="checkbox" name="healthcare[]" value="Clinics" class="toggle_click_blue" <?php if(!empty($location->healthcare)){ compair_check($location->healthcare, 'Clinics'); } ?>> Clinics
                          </label>
                        </div>
                    </dd>
                </dl>
                <dl>
                    <dt>Educational</dt>
                    <dd>
                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                          <label class="btn <?php if(!empty($location->educational)){ m_active($location->educational, 'School'); } ?>">
                            <input type="checkbox" name="educational[]" value="School" class="toggle_click_blue" <?php if(!empty($location->educational)){ compair_check($location->educational, 'School'); } ?>> School
                          </label>
                          <label class="btn <?php if(!empty($location->educational)){ m_active($location->educational, 'Nursery'); } ?>">
                            <input type="checkbox" name="educational[]" value="Nursery" class="toggle_click_blue" <?php if(!empty($location->educational)){ compair_check($location->educational, 'Nursery'); } ?>> Nursery
                          </label>
                          <label class="btn <?php if(!empty($location->educational)){ m_active($location->educational, 'University'); } ?>">
                            <input type="checkbox" name="educational[]" value="University" class="toggle_click_blue" <?php if(!empty($location->educational)){ compair_check($location->educational, 'University'); } ?>> University
                          </label>
                        </div>
                    </dd>
                </dl>
                <dl >
                    <dt>Hotel & Leisure</dt>
                    <dd>
                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                          <label class="btn <?php if(!empty($location->hotel_leisure)){ m_active($location->hotel_leisure, 'Hotel'); } ?>">
                            <input type="checkbox" name="hotel_leisure[]" value="Hotel" class="toggle_click_blue" <?php if(!empty($location->hotel_leisure)){ compair_check($location->hotel_leisure, 'Hotel'); } ?>> Hotel
                          </label>
                          <label class="btn <?php if(!empty($location->hotel_leisure)){ m_active($location->hotel_leisure, 'Cinema'); } ?>">
                            <input type="checkbox" name="hotel_leisure[]" value="Cinema" class="toggle_click_blue" <?php if(!empty($location->hotel_leisure)){ compair_check($location->hotel_leisure, 'Cinema'); } ?>> Cinema
                          </label>
                          <label class="btn <?php if(!empty($location->hotel_leisure)){ m_active($location->hotel_leisure, 'Restaurants'); } ?>">
                            <input type="checkbox" name="hotel_leisure[]" value="Restaurants" class="toggle_click_blue" <?php if(!empty($location->hotel_leisure)){ compair_check($location->hotel_leisure, 'Restaurants'); } ?>> Restaurants
                          </label>
                          <label class="btn <?php if(!empty($location->hotel_leisure)){ m_active($location->hotel_leisure, 'Amusement Parks'); } ?>">
                            <input type="checkbox" name="hotel_leisure[]" value="Amusement Parks" class="toggle_click_blue" <?php if(!empty($location->hotel_leisure)){ compair_check($location->hotel_leisure, 'Amusement Parks'); } ?>> Amusement Parks
                          </label>
                        </div>
                        
                    </dd>
                </dl>
                <dl>
                    <dt>Industrial</dt>
                    <dd>
                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                      <label class="btn <?php if(!empty($location->industrial)){ m_active($location->industrial, 'Factory'); } ?>">
                        <input type="checkbox" name="industrial[]" value="Factory" class="toggle_click_blue" <?php if(!empty($location->industrial)){ compair_check($location->industrial, 'Factory'); } ?>> Factory
                      </label>
                      <label class="btn <?php if(!empty($location->industrial)){ m_active($location->industrial, 'Warehouse'); } ?>">
                        <input type="checkbox" name="industrial[]" value="Warehouse" class="toggle_click_blue" <?php if(!empty($location->industrial)){ compair_check($location->industrial, 'Warehouse'); } ?>> Warehouse
                      </label>
                    </div>
                    </dd>
                </dl>
                <dl>
                    <dt>Alternative Investment</dt>
                    <dd>
                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                          <label class="btn <?php if(!empty($location->alternative_investment)){ m_active($location->alternative_investment, 'Alternative Investment'); } ?>">
                            <input type="checkbox" name="alternative_investment[]" value="Alternative Investment" class="toggle_click_blue" <?php if(!empty($location->alternative_investment)){ compair_check($location->alternative_investment, 'Alternative Investment'); } ?>> Alternative Investment
                          </label>
                        </div>
                    </dd>
                </dl>
                <div class="gray_bg"><button class="btn color-gray go_btn">Save and continue</button> &nbsp;<button class="btn color-gray go_btn">Cancel</button></div>
    </div>
        </form>
        </div>
    <div id="facilities" class="tab-pane w-100 fade @if(session()->has('tab')){{ (session()->get('tab') == 'facilities')? 'in active'  : '' }}@endif">
		<div class="row m-0">       
	   <div class="col-sm-7 pr-0">
            <div class="border mt-20 mb-20 relative">
                {!! Form::open(array('url' => array('admin/properties/facilities'),'role'=>'form','enctype' => 'multipart/form-data')) !!}
                <input type="hidden" name="id" value="{{ Crypt::encryptString($property->id) }}" />
                <input type="hidden" name="type" value="project" />
				<input type="hidden" name="status" id="project_status4" value="{{$status}}" />
				<div class="">
					<div class="pull-left"><strong class="w-100 p-10">Select Additional Rooms & Facilities </strong></div>
					<div class="pull-right p-10">
						<button type="submit" class="btn btn-blue go_btn m-0">Save and continue</button><button type="reset" class="btn color-gray go_btn m-0">Reset</button>
					</div>
				</div>
                <?php
                function button_check($name,$value,$compaire, $btn_label, $open_close=null){
                    $style ='';
                    if($value == $compaire){ $active= 'active';}else{$active='';}
                    if($value == $compaire){ $selected= 'checked="checked"';}else{$selected = '';}
                    if($open_close =='o' || $open_close ==  'oc'){ $open = '<div class="btn-group btn-group-toggle" data-toggle="buttons">';}else{$open = '';}
                    if($open_close =='c' || $open_close ==  'oc'){$close = '</div>'; $style ='style="border-right:1px solid #bdbdbd;"'; }else{$close = '';}
                    
		            echo $open.'<label class="btn '.$active.'" '.$style.'><input type="checkbox" name="'.$name.'" value="'.$value.'" class="toggle_click_blue" '.$selected.'>'.$btn_label.'</label>'.$close;  
                }
                function button_radio($label,$name,$compaire){
                    if($compaire == 'yes'){ $active_yes= 'active';$selected_yes= 'checked="checked"';}else{$active_yes='';$selected_yes = '';}
                    if($compaire == 'no'){ $active_no= 'active';$selected_no= 'checked="checked"';}else{$active_no='';$selected_no = '';}
		            echo '<dl><dt>'.$label.'</dt><dd><div class="btn-group btn-group-toggle" data-toggle="buttons">
		            <label class="btn '.$active_yes.'"><input type="radio" name="'.$name.'" value="yes" class="toggle_click_blue" '.$selected_yes.'>Yes</label>
		            <label class="btn '.$active_no.'"><input type="radio" name="'.$name.'" value="no" class="toggle_click_blue" '.$selected_no.'>No</label>
		            </div></dd></dl>';  
                }
                ?>
                <div class="mt-20 w-100 t_box faci_box">
                    <strong class="w-100 pl-10 border-bottom mb-20">Other Rooms</strong>    
                    <dl>
                        <dt>Kitchen</dt>
                        <dd>
                           @php button_check('kitchen_open_plan','yes',(!empty($fac->kitchen_open_plan))? $fac->kitchen_open_plan : '','Open Plan','o'); @endphp
                           @php button_check('kitchen_closed','yes',(!empty($fac->kitchen_closed))? $fac->kitchen_closed : '','Closed','c'); @endphp
                        </dd>
                    </dl>
                    @php button_radio('Back Kitchen','back_kitchen',(!empty($fac->back_kitchen))? $fac->back_kitchen : ''); @endphp
                    @php button_radio('Dry pantry','dry_pantry',(!empty($fac->dry_pantry))? $fac->dry_pantry : ''); @endphp
                    @php button_radio('Maid\'s Quarters','maid_quarters',(!empty($fac->maid_quarters))? $fac->maid_quarters: ''); @endphp
                    <!--
                            <label class="radio-inline">
                              <select name="maid_quarters_qty">
                                  @for($q=1;$q<=20;$q++)
                                    <option value="{{$q}}" <?php if(!empty($fac->maid_quarters_qty)){ echo ($fac->maid_quarters_qty == $q) ? 'selected="selected"' : ''; } ?>>{{$q}}</option>
                                  @endfor
                              </select>
                            </label>
                    -->
                    @php button_radio('Driver\'s quarters','driver_quarters',(!empty($fac->driver_quarters))? $fac->driver_quarters : ''); @endphp
                    @php button_radio('Storage Room','storage_room',(!empty($fac->storage_room))? $fac->storage_room : ''); @endphp
                    @php button_radio('Laundry Room','laundry_room',(!empty($fac->laundry_room))? $fac->laundry_room : ''); @endphp
                    <!--
                            <label class="radio-inline">
                              <select name="storage_room_qty">
                                  @for($q=1;$q<=20;$q++)
                                    <option value="{{$q}}" <?php if(!empty($fac->storage_room_qty)){ echo ($fac->storage_room_qty == $q) ? 'selected="selected"' : ''; } ?>>{{$q}}</option>
                                  @endfor
                              </select>
                            </label>
                            <label class="radio-inline">
                              <select name="study_room_qty">
                                  @for($q=1;$q<=20;$q++)
                                    <option value="{{$q}}" <?php if(!empty($fac->study_room_qty)){ echo ($fac->study_room_qty == $q) ? 'selected="selected"' : ''; } ?>>{{$q}}</option>
                                  @endfor
                              </select>
                            </label>
                    -->
                    @php button_radio('Study Room','study_room',(!empty($fac->study_room))? $fac->study_room : ''); @endphp
                    @php button_radio('Games Room','games_room',(!empty($fac->games_room))? $fac->games_room : ''); @endphp
                    @php button_radio('Library','library',(!empty($fac->library))? $fac->library : ''); @endphp
                    @php button_radio('Cinema Room','cinema_room',(!empty($fac->cinema_room))? $fac->cinema_room : ''); @endphp
                     @php button_radio('Landing Area','landing_area',(!empty($fac->landing_area))? $fac->landing_area : ''); @endphp
                     @php button_radio('Wine Cellar','wine_cellar',(!empty($fac->wine_cellar))? $fac->wine_cellar : ''); @endphp
                     @php button_radio('Terraces','terraces',(!empty($fac->terraces))? $fac->terraces : ''); @endphp
                     @php button_radio('Balconies','balconies',(!empty($fac->balconies))? $fac->balconies : ''); @endphp
                    <!--
                        <label class="radio-inline">
                          <select name="balconies_qty">
                              @for($q=1;$q<=20;$q++)
                                <option value="{{$q}}" <?php if(!empty($fac->balconies_qty)){ echo ($fac->balconies_qty == $q) ? 'selected="selected"' : ''; } ?>>{{$q}}</option>
                              @endfor
                          </select>
                        </label>
                    -->
                    @php button_radio('Basement','basement',(!empty($fac->basement))? $fac->basement :''); @endphp
                    <strong class="w-100 pl-10 border-bottom mb-20">Fitting And Finishings</strong> 
                    <dl>
                        <dt>Furnishing type</dt>
                        <dd>
                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                            
                            <label class="btn <?php if(!empty($fac->furnished)){ m_active($fac->furnished, 'Furnished'); } ?>">
                                <input type="checkbox" name="furnished[]" value="Furnished" class="toggle_click_blue" <?php if(!empty($fac->furnished)){ compair_check($fac->furnished, 'Furnished'); } ?>> Furnished
                            </label>
                            <label class="btn <?php if(!empty($fac->furnished)){ m_active($fac->furnished, 'Unfurnished'); } ?>">
                                <input type="checkbox" name="furnished[]" value="Unfurnished" class="toggle_click_blue" <?php if(!empty($fac->furnished)){ compair_check($fac->furnished, 'Unfurnished'); } ?>> Unfurnished
                            </label>
                            <label class="btn <?php if(!empty($fac->furnished)){ m_active($fac->furnished, 'Depends on the unit'); } ?>">
                                <input type="checkbox" name="furnished[]" value="Depends on the unit" class="toggle_click_blue" <?php if(!empty($fac->furnished)){ compair_check($fac->furnished, 'Depends on the unit'); } ?>> Depends on the unit
                            </label>
                            <label class="btn <?php if(!empty($fac->furnished)){ m_active($fac->furnished, 'Furnished & unfurnished options available'); } ?>">
                                <input type="checkbox" name="furnished[]" value="Furnished & unfurnished options available" class="toggle_click_blue" <?php if(!empty($fac->furnished)){ compair_check($fac->furnished, 'Furnished & unfurnished options available'); } ?>> Furnished & unfurnished options available
                            </label>
                            <label class="btn <?php if(!empty($fac->furnished)){ m_active($fac->furnished, 'Shell & Core'); } ?>">
                                <input type="checkbox" name="furnished[]" value="Shell & Core" class="toggle_click_blue" <?php if(!empty($fac->furnished)){ compair_check($fac->furnished, 'Shell & Core'); } ?>> Shell & Core
                            </label>
                        </div>
                        </dd>
                    </dl>
                    @php button_radio('Built-in wardrobes','built_in_wardrobes',(!empty($fac->built_in_wardrobes))? $fac->built_in_wardrobes : ''); @endphp
                    <!--
                    <label class="radio-inline">
                      <select name="built_in_wardrobes_qty">
                          @for($q=1;$q<=20;$q++)
                            <option value="{{$q}}" <?php if(!empty($fac->built_in_wardrobes_qty)){ echo ($fac->built_in_wardrobes_qty == $q) ? 'selected="selected"' : ''; } ?>>{{$q}}</option>
                          @endfor
                      </select>
                    </label>-->
                    @php button_radio('Walk in closets','walk_in_closets',(!empty($fac->walk_in_closets))? $fac->walk_in_closets : ''); @endphp
                    @php button_radio('Smart home technology','smart_home_technology',(!empty($fac->smart_home_technology))? $fac->smart_home_technology : ''); @endphp
                   
                    <dl>
                        <dt>Equipped kitchen</dt>
                        <dd>
                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                            <!--<label class="btn <?php if(!empty($fac->equipped_kitchen)){ m_active($fac->equipped_kitchen, 'Yes'); } ?>">
                                <input type="checkbox" name="equipped_kitchen[]" value="Yes" class="toggle_click_blue" <?php if(!empty($fac->equipped_kitchen)){ compair_check($fac->equipped_kitchen, 'Yes'); } ?>> Yes
                            </label>-->
                            <label class="btn <?php if(!empty($fac->equipped_kitchen)){ m_active($fac->equipped_kitchen, 'Stove'); } ?>">
                                <input type="checkbox" name="equipped_kitchen[]" value="Stove" class="toggle_click_blue" <?php if(!empty($fac->equipped_kitchen)){ compair_check($fac->equipped_kitchen, 'Yes'); } ?>> Stove
                            </label>
                            <label class="btn <?php if(!empty($fac->equipped_kitchen)){ m_active($fac->equipped_kitchen, 'Fridge'); } ?>">
                                <input type="checkbox" name="equipped_kitchen[]" value="Fridge" class="toggle_click_blue" <?php if(!empty($fac->equipped_kitchen)){ compair_check($fac->equipped_kitchen, 'Yes'); } ?>> Fridge
                            </label>
                            <label class="btn <?php if(!empty($fac->equipped_kitchen)){ m_active($fac->equipped_kitchen, 'Dishwasher'); } ?>">
                                <input type="checkbox" name="equipped_kitchen[]" value="Dishwasher" class="toggle_click_blue" <?php if(!empty($fac->equipped_kitchen)){ compair_check($fac->equipped_kitchen, 'Dishwasher'); } ?>> Dishwasher
                            </label>
                        </div>
                        </dd>
                    </dl>
                    <dl>
                        <dt>Kitchen Countertops</dt>
                        <dd>
                            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                            <label class="btn <?php if(!empty($fac->kitchen_Countertops_tile)){ m_active($fac->kitchen_Countertops_tile, 'Tile'); } ?>">
                                <input type="checkbox" name="kitchen_Countertops_tile[]" value="Tile" class="toggle_click_blue" <?php if(!empty($fac->kitchen_Countertops_tile)){ compair_check($fac->kitchen_Countertops_tile, 'Tile'); } ?>> Tile
                            </label>
                            <label class="btn <?php if(!empty($fac->kitchen_Countertops_tile)){ m_active($fac->kitchen_Countertops_tile, 'Wood'); } ?>">
                                <input type="checkbox" name="kitchen_Countertops_tile[]" value="Wood" class="toggle_click_blue" <?php if(!empty($fac->kitchen_Countertops_tile)){ compair_check($fac->kitchen_Countertops_tile, 'Wood'); } ?>> Wood
                            </label>
                            <label class="btn <?php if(!empty($fac->kitchen_Countertops_tile)){ m_active($fac->kitchen_Countertops_tile, 'Cement'); } ?>">
                                <input type="checkbox" name="kitchen_Countertops_tile[]" value="Cement" class="toggle_click_blue" <?php if(!empty($fac->kitchen_Countertops_tile)){ compair_check($fac->kitchen_Countertops_tile, 'Cement'); } ?>> Cement
                            </label>
                            <label class="btn <?php if(!empty($fac->kitchen_Countertops_tile)){ m_active($fac->kitchen_Countertops_tile, 'Marble'); } ?>">
                                <input type="checkbox" name="kitchen_Countertops_tile[]" value="Marble" class="toggle_click_blue" <?php if(!empty($fac->kitchen_Countertops_tile)){ compair_check($fac->kitchen_Countertops_tile, 'Marble'); } ?>> Marble
                            </label>
                            <label class="btn <?php if(!empty($fac->kitchen_Countertops_tile)){ m_active($fac->kitchen_Countertops_tile, 'Granite'); } ?>">
                                <input type="checkbox" name="kitchen_Countertops_tile[]" value="Granite" class="toggle_click_blue" <?php if(!empty($fac->kitchen_Countertops_tile)){ compair_check($fac->kitchen_Countertops_tile, 'Granite'); } ?>> Granite
                            </label>
                            <label class="btn <?php if(!empty($fac->kitchen_Countertops_tile)){ m_active($fac->kitchen_Countertops_tile, 'Composite'); } ?>">
                                <input type="checkbox" name="kitchen_Countertops_tile[]" value="Composite" class="toggle_click_blue" <?php if(!empty($fac->kitchen_Countertops_tile)){ compair_check($fac->kitchen_Countertops_tile, 'Composite'); } ?>> Composite
                            </label>
                        </div>
                        </dd>
                    </dl>
                    <dl>
                        <dt>Flooring</dt>
                        <dd>
                            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                            <label class="btn <?php if(!empty($fac->flooring_tile)){ m_active($fac->flooring_tile, 'Tile'); } ?>">
                                <input type="checkbox" name="flooring_tile[]" value="Tile" class="toggle_click_blue" <?php if(!empty($fac->flooring_tile)){ compair_check($fac->flooring_tile, 'Tile'); } ?>> Tile
                            </label>
                            <label class="btn <?php if(!empty($fac->flooring_tile)){ m_active($fac->flooring_tile, 'Wood'); } ?>">
                                <input type="checkbox" name="flooring_tile[]" value="Wood" class="toggle_click_blue" <?php if(!empty($fac->flooring_tile)){ compair_check($fac->flooring_tile, 'Wood'); } ?>> Wood
                            </label>
                            <label class="btn <?php if(!empty($fac->flooring_tile)){ m_active($fac->flooring_tile, 'Carpet'); } ?>">
                                <input type="checkbox" name="flooring_tile[]" value="Carpet" class="toggle_click_blue" <?php if(!empty($fac->flooring_tile)){ compair_check($fac->flooring_tile, 'Carpet'); } ?>> Carpet
                            </label>
                            <label class="btn <?php if(!empty($fac->flooring_tile)){ m_active($fac->flooring_tile, 'Stone'); } ?>">
                                <input type="checkbox" name="flooring_tile[]" value="Stone" class="toggle_click_blue" <?php if(!empty($fac->flooring_tile)){ compair_check($fac->flooring_tile, 'Stone'); } ?>> Stone
                            </label>
                            <label class="btn <?php if(!empty($fac->flooring_tile)){ m_active($fac->flooring_tile, 'Marble'); } ?>">
                                <input type="checkbox" name="flooring_tile[]" value="Marble" class="toggle_click_blue" <?php if(!empty($fac->flooring_tile)){ compair_check($fac->flooring_tile, 'Marble'); } ?>> Marble
                            </label>
                            <label class="btn <?php if(!empty($fac->flooring_tile)){ m_active($fac->flooring_tile, 'Granite'); } ?>">
                                <input type="checkbox" name="flooring_tile[]" value="Granite" class="toggle_click_blue" <?php if(!empty($fac->flooring_tile)){ compair_check($fac->flooring_tile, 'Granite'); } ?>> Granite
                            </label>
                            </div>
                        </dd>
                    </dl>
                    @php button_radio('Equipped Laundry','equipped_laundry',(!empty($fac->equipped_laundry))? $fac->equipped_laundry : ''); @endphp
                    
                    <strong class="w-100 pl-10 border-bottom mb-20">Private and communal Facilities</strong> 
                    @php button_radio('Reception Service','reception_service',(!empty($fac->reception_service))? $fac->reception_service : ''); @endphp
                    @php button_radio('Concierge Service','concierge_service',(!empty($fac->concierge_service))? $fac->concierge_service : ''); @endphp
                    @php button_radio('Valet parking','valet_parking',(!empty($fac->valet_parking))? $fac->valet_parking : ''); @endphp
                    <dl>
                        <dt>Swimming Pool</dt>
                        <dd>
                           <?php /* @php button_check('swimming_pool','yes',(!empty($fac->swimming_pool))? $fac->swimming_pool : '','Yes','o'); @endphp */ ?>
                            @php button_check('swimming_pool_private','yes',(!empty($fac->swimming_pool_private))? $fac->swimming_pool_private :'','Private','o'); @endphp
                            @php button_check('swimming_pool_communal','yes',(!empty($fac->swimming_pool_communal))? $fac->swimming_pool_communal : '','Communal','c'); @endphp
                        </dd>
                    </dl>
                    <dl>
                        <dt>&nbsp;</dt>
                        <dd>
                            @php button_check('swimming_pool_overflow','yes',(!empty($fac->swimming_pool_overflow))? $fac->swimming_pool_overflow :'','Overflow','o'); @endphp
                            @php button_check('swimming_pool_heated','yes',(!empty($fac->swimming_pool_heated))? $fac->swimming_pool_heated : '','Tempretature Controll'); @endphp
                            @php button_check('swimming_pool_infinity','yes',(!empty($fac->swimming_pool_infinity))? $fac->swimming_pool_infinity : '','Infinity'); @endphp
                            @php button_check('swimming_pool_standard','yes',(!empty($fac->swimming_pool_standard))? $fac->swimming_pool_standard : '','Standard','c'); @endphp
                        </dd>
                    </dl>
                    @php button_radio('Jacuzzi','Jacuzzi',(!empty($fac->Jacuzzi))? $fac->Jacuzzi : ''); @endphp
                    @php button_radio('Steam Room','steam_room',(!empty($fac->steam_room))? $fac->steam_room :''); @endphp
                    @php button_radio('Sauna','sauna',(!empty($fac->sauna))? $fac->sauna :''); @endphp
                    
                    <dl>
                        <dt>Gymnasium</dt>
                        <dd>
                            <?php /* @php button_check('gymnasium','no',(!empty($fac->gymnasium))? $fac->gymnasium :'','No','o'); @endphp */ ?>
                            @php button_check('gymnasium_private','yes',(!empty($fac->gymnasium_private))? $fac->gymnasium_private :'','Private', 'o'); @endphp
                            @php button_check('gymnasium_communal','yes',(!empty($fac->gymnasium_communal))? $fac->gymnasium_communal :'','Communal'); @endphp
                            @php button_check('gymnasium_both','yes',(!empty($fac->gymnasium_both))? $fac->gymnasium_both : '','Private & Communal','c'); @endphp
                        </dd>
                    </dl>
                    @php button_radio('Tennis Court','tennis_court',(!empty($fac->tennis_court))? $fac->tennis_court :''); @endphp
                    @php button_radio('Squash Court','squash_court',(!empty($fac->squash_court))? $fac->squash_court :''); @endphp
                    @php button_radio('Basketball Court','basketball_court',(!empty($fac->basketball_court))? $fac->basketball_court : ''); @endphp
                    @php button_radio('Golf Course','golf_course',(!empty($fac->golf_course))? $fac->golf_course : ''); @endphp
                    @php button_radio('BBQ Area','bbo',(!empty($fac->bbo))? $fac->bbo :''); @endphp
                    @php button_radio('Private Elevator','private_elevator',(!empty($fac->private_elevator))? $fac->private_elevator : ''); @endphp
                    @php button_radio('Children Play Area','child_play_area',(!empty($fac->child_play_area))? $fac->child_play_area : ''); @endphp
                    
                    <strong class="w-100 pl-10 border-bottom">Add any additional Amenties</strong> 
                    <textarea name="add_any_additional_amenties" style="width: 100%;margin: 20px 0px;height: 90px;border: 1px solid #ccc;"><?php echo (!empty($fac->add_any_additional_amenties))? $fac->add_any_additional_amenties : ''; ?></textarea>
                </div>
                <div class="clearfix"></div>
                <div class="gray_bg w-100"><div class="pull-right"><button type="submit" class="btn color-gray go_btn">Save and continue</button> &nbsp;<button type="reset" class="btn color-gray go_btn">Reset</button></div></div>
                </form>
            </div>
        </div>
        <div class="col-sm-5">
            <div class="border mt-20 mb-20">
                {!! Form::open(array('url' => array('admin/properties/unit_save'),'role'=>'form','enctype' => 'multipart/form-data')) !!}
                    <input type="hidden" name="id" value="{{ Crypt::encryptString($property->id) }}" />
                    <input type="hidden" name="type" value="project" />
                    <strong class="w-100 p-10">Multi Units / Sub Properties</strong> 
                    <div class="form-group w-100 pb-10">
                        <label class="col-sm-3 col-form-label">Status</label>
                        <div class="col-sm-9">
                            <select class="w-100" name="unit_status">
                                <option value="1">Enable</option>
                                <option value="0">Disable</option>
                            </select>   
                        </div>
                    </div>
                    <div class="form-group w-100 m-0">
                        <label class="col-sm-3 col-form-label">Listing IDs</label>
                        <div class="col-sm-9">
                            <?php 
							$country_id = (!empty($_COOKIE['country']))? $_COOKIE['country'] : 250;
							//where('country',$country_id)->
							$properties = \App\Models\Properties::where('status', 1)->get(); 
							?>
							<div class="w-100 m-0">
							<?php 
							$pp_ids = '';
								if(!empty($units_ids)){ 
									$pp_ids = (!empty($units_ids->listing_ids))? $units_ids->listing_ids : ''; 
								} 
								$p_ids = array();
								if (strpos($pp_ids, ',') !== false) {
									$p_ids = explode(",",$pp_ids);
								}else{
								   $p_ids[] = $pp_ids; 
								}
								
								$prop_exis = \App\Models\Properties::where('project_id', $property->id)->where('status', 1)->get(); 
								$p2_ids = array();
								foreach($prop_exis as $prop_exi){
								    $p2_ids[] = $prop_exi->id;
								}
								if(!empty($p2_ids)){
								    $p_ids = array_unique(array_merge($p_ids, $p2_ids));
								}
							?>
                            <div class="w-100 m-0">
                                
                                <div class="col-sm-12 p-0" id="select_cus">
                                    <select class="js-select2" multiple="multiple" name="listing_ids[]">
                                        @foreach($properties as $item)
										<?php
										$listing_type = (!empty($item->listing_type))? $item->listing_type : ''; 
										$project_type = '';
										if($listing_type =='Rental'){
											$project_type = 'LR';
										}
										if($listing_type =='Resale'){
											$project_type = 'LS';
										}
										if($listing_type =='Off plan'){
											$project_type = 'LN';
										}
										if(!empty($item->created_at)){
											$c_date =  date("y", strtotime($item->created_at));
											$project_type1 = $project_type.''.$c_date;
										}
										$projname1 = '';
										if(!empty($item->project_id)){
											$proj = \App\Models\Projects::where('id', $item->project_id)->select('ProjectName')->first();
											$projname1 =$proj->ProjectName;
										}
										$dev_name1 = '';
										if(!empty($item->developer_id)){
											$dev = getINTDeveloperInfo($item->developer_id);
											$dev_name1 = $dev->name;
										}
										$_city1 = get_city_data($item->state_id); 
										$_community1 = get_community_data($item->city_id); 
										$_sub_community1 = get_sub_community_data($item->community_id);
										$_project1 = get_project_data($item->sub_community_id); 
										?>
                                        <option value="{{$item->id}}" @if(!empty($p_ids)) @if(in_array($item->id,$p_ids)){{'selected="selected"'}}@endif @endif >
											- {{$project_type1}}{{$item->id}} -
											{{$projname1}} - {{$dev_name1}} - {{(!empty($_city1->name))? $_city1->name : '' }}
											{{(!empty($_community1->name))? ' > '.$_community1->name : '' }} </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <div class="clearfix"></div>
                    <div class="w-100 p-10">
                        <strong class="w-100 pl-10 border-bottom mb-20 pb-10">OR</strong>
                        <div id="unit_container">
                            @if(!empty($units))
                            @php $index=1;@endphp
                                @foreach($units as $unit)
                                <input type="hidden" name="update_unit[{{$index}}][unit_id]" value="{{$unit->id}}" />
                                <div class="col-sm-12 p-0" id="unit_item_{{$unit->id}}">
                                    <div class="col-sm-11 pt-10 border-bottom mb-20">
                                    	<div class="form-group w-100 pb-10">
                                    		<label class="col-sm-3 col-form-label">Title</label>
                                    		<div class="col-sm-9"><input type="text" class="w-100" value="{{(!empty($unit->title))?$unit->title:''}}" name="update_unit[{{$index}}][title]"></div>
                                    	</div>
                                    	<div class="form-group w-100 pb-10">
                                    		<label class="col-sm-3 col-form-label">Price</label>
                                    		<div class="col-sm-9"><input type="text" class="w-100" value="{{(!empty($unit->price))?$unit->price:''}}" name="update_unit[{{$index}}][price]"></div>
                                    	</div>
                                    	<div class="form-group w-100 pb-10">
                                    		<label class="col-sm-3 col-form-label">Bedrooms</label>
                                    		<div class="col-sm-9"><input type="text" class="w-100" value="{{(!empty($unit->bedroom))?$unit->bedroom:''}}" name="update_unit[{{$index}}][bedrooms]"></div>
                                    	</div>
                                    	<div class="form-group w-100 pb-10">
                                    		<label class="col-sm-3 col-form-label">Property Size</label>
                                    		<div class="col-sm-9"><input type="text" class="w-100" value="{{(!empty($unit->size))?$unit->size:''}}" name="update_unit[{{$index}}][size]"></div>
                                    	</div>
                                    	<div class="form-group w-100 pb-10">
                                    		<label class="col-sm-3 col-form-label">Property Type</label>
                                    		<div class="col-sm-9"><input type="text" class="w-100" value="{{(!empty($unit->type))?$unit->type:''}}" name="update_unit[{{$index}}][type]"></div>
                                    	</div>
                                    </div>
                                    <div class="col-sm-1"><a href="javascript:void(0)" onclick="delete_unit_item({{$unit->id}})"><i class="md md-delete del_icon"></i></a></div>
                                </div>
                                    @php $index++;@endphp
                                @endforeach
                            @endif
                        </div>
                        <button type="button" id="add_unit" class="pull-right btn color-gray go_btn"> <i class="fa fa-plus" aria-hidden="true"></i> Add Unit</button>
                        <input type="hidden" id="index_count" value="1" />
                    </div>
                    <div class="clearfix"></div>
                    <div class="gray_bg w-100"><div class="pull-right">
					@if(iupcheck('publish', 'project') == 1)
					<button type="submit" class="btn color-gray go_btn">Save and continue</button> 
					@endif
					&nbsp;<button type="reset" class="btn color-gray go_btn">Reset</button></div></div>
                </form>
            </div>
        </div>
		</div>
		</div>
    </div>
	<div id="emailer" class="tab-pane w-100 fade @if(session()->has('tab')){{ (session()->get('tab') == 'emailer')? 'in active'  : '' }}@endif">
		<?php 
		$emailer_payment_plan = '';
		if(!empty($property->Description)){ 
			$desc = $property->Description;
			$emailer_desc = strip_tags(substr($desc, strpos($desc, "<p"), strpos($desc, "</p>")+4));
		}
		$faci = \App\Models\Facilities::where(['property_id'=> $property->id, 'type'=>'project'])->first();
			$fac_arr = array();
			if(@$faci->kitchen_open_plan == 'yes'){ $fac_arr[] = 'Open Plan Kitchen'; }
			if(@$faci->maid_quarters == 'yes'){
				$maid = ($faci->maid_quarters_qty > 1)? $faci->maid_quarters_qty.' Maid Rooms': 'Maid Room';
				$fac_arr[] = $maid;
			}
			if(@$faci->storage_room == 'yes'){
				$storage_room =($faci->storage_room_qty > 1)? $faci->storage_room_qty.' Storage Rooms' : 'Storage Room';
				$fac_arr[] = $storage_room;
			}
			if(@$faci->study_room == 'yes'){
				$study_room = ($faci->study_room_qty >1)? $faci->study_room_qty.' Study Rooms' : 'Study Room';
				$fac_arr[] = $study_room;
			}
			if(@$faci->games_room == 'yes'){ $fac_arr[] ='Games Room'; }
			if(@$faci->furnished == 'yes'){ $fac_arr[]='Furnished & Unfurnished Options available'; }
			if(@$faci->smart_home_technology == 'yes'){ $fac_arr[] ='Smart home technology'; }
			//
			if(@$faci->kitchen_closed == 'yes'){$fac_arr[] ='Closed Kitchen'; }
			if(@$faci->back_kitchen == 'yes'){$fac_arr[] ='Back Kitchen'; }
			if(@$faci->dry_pantry == 'yes'){$fac_arr[] ='Dry pantry'; }
			if(@$faci->driver_quarters == 'yes'){ $fac_arr[] ='Drivers Room'; }
			if(@$faci->laundry_room == 'yes'){$fac_arr[] ='Laundry Room'; }
			if(@$faci->library == 'yes'){ $fac_arr[] = 'Library'; }
			if(@$faci->cinema_room == 'yes'){ $fac_arr[] ='Cinema Room'; }
			if(@$faci->landing_area == 'yes'){ $fac_arr[] ='Landing Area'; }
			if(@$faci->wine_cellar == 'yes'){ $fac_arr[] ='Wine Cellar'; }
			if(@$faci->terraces == 'yes'){ $fac_arr[] ='Terraces'; }
			if(@$faci->balconies == 'yes'){ $fac_arr[] = ($faci->balconies_qty > 1)? $faci->balconies_qty.' balcony': 'balcony'; }
			if(@$faci->basement == 'yes'){ $fac_arr[] = 'Basement'; }
			if(@$faci->furnished == 'yes'){ $fac_arr[] = 'Furnished & Unfurnished Options available'; }
			if(@$faci->built_in_wardrobes == 'yes'){ $fac_arr[] = ($faci->built_in_wardrobes_qty > 1)? $faci->built_in_wardrobes_qty.' Built-in wardrobes': 'Built-in wardrobe'; }
			if(@$faci->walk_in_closets == 'yes'){ $fac_arr[] = 'Walk in closets'; }
			if((!empty($faci->equipped_kitchen)) || (!empty($faci->equipped_kitchen_stove)) || (!empty($faci->equipped_kitchen_fridge)) || (!empty($faci->equipped_kitchen_dish_washer))){
				$equipped_kitchen = (!empty($faci->equipped_kitchen))? str_replace(',',', ',$faci->equipped_kitchen) : '';
				$fac_arr[] = 'Kitchen Equipment '. $equipped_kitchen;
			}
			if((!empty($faci->kitchen_Countertops_tile)) || (!empty($faci->kitchen_Countertops_wood)) || (!empty($faci->kitchen_Countertops_cement)) || (!empty($faci->kitchen_Countertops_marble)) || (!empty($faci->kitchen_Countertops_composite))){
				$kitchen_Countertops_tile = (!empty($faci->kitchen_Countertops_tile))? $faci->kitchen_Countertops_tile : '';
				$fac_arr[] = 'Kitchen Countertops '.$kitchen_Countertops_tile; 
			}
			if((!empty($faci->flooring_tile)) || (!empty($faci->flooring_wood)) || (!empty($faci->flooring_carpet)) || (!empty($faci->flooring_stone))){
				$flooring_tile = (!empty($faci->flooring_tile))? $faci->flooring_tile : '';
				$fac_arr[] = 'Flooring '. $flooring_tile;
			}
			if(@$faci->equipped_laundry == 'yes'){ $fac_arr[] = 'Equipped Laundry'; }
			if(@$faci->reception_service == 'yes'){ $fac_arr[] = 'Reception Service'; }
			if(@$faci->concierge_service == 'yes'){ $fac_arr[] = 'Concierge Service'; }
			if(@$faci->valet_parking == 'yes'){ $fac_arr[] = 'Valet parking'; }
			if((!empty($faci->swimming_pool)) || (!empty($faci->swimming_pool_private)) || (!empty($faci->swimming_pool_communal)) || (!empty($faci->swimming_pool_overflow)) || (!empty($faci->swimming_pool_heated)) || (!empty($faci->swimming_pool_infinity)) || (!empty($faci->swimming_pool_cooled)) || (!empty($faci->swimming_pool_standard)) || (!empty($faci->swimming_pool_both))){
				$fac_arr[] = 'Swimming Pool '.
				(!empty($faci->swimming_pool_private))? ' Private ' : ''.
				(!empty($faci->swimming_pool_communal))? 'Communal ' : ''.
				(!empty($faci->swimming_pool_overflow))? 'Overflow ' : ''.
				(!empty($faci->swimming_pool_heated))? 'Temperature Control ' : ''.
				(!empty($faci->swimming_pool_infinity))? 'Infinity ' : ''.
				(!empty($faci->swimming_pool_cooled))? 'Cooled ' : ''.
				(!empty($faci->swimming_pool_standard))? 'Standard ' : ''.
				(!empty($faci->swimming_pool_both))? 'Both' : '';
			}
			if(@$faci->Jacuzzi == 'yes'){ $fac_arr[] = 'Jacuzzi';}
			if(@$faci->steam_room == 'yes'){ $fac_arr[] = 'Steam Room';}
			if(@$faci->sauna == 'yes'){ $fac_arr[] = 'Sauna';}
			if(@$faci->Gymnasium == 'yes'){
				if((!empty($faci->Gymnasium)) || (!empty($faci->gymnasium_private)) || (!empty($faci->gymnasium_communal)) || (!empty($faci->gymnasium_both))){
					$fac_arr[] = 'Gymnasium '.
					(!empty($faci->gymnasium_private))? ' Private' : ''.
					(!empty($faci->gymnasium_communal))? ' Communal' : ''.
					(!empty($faci->gymnasium_both))? ' Both' : '';
				}
			}
			if(@$faci->tennis_court == 'yes'){ $fac_arr[] = 'Tennis Court';}
			if(@$faci->squash_court == 'yes'){ $fac_arr[] = 'Squash Court';}
			if(@$faci->basketball_court == 'yes'){ $fac_arr[] = 'Basketball Court';}
			if(@$faci->golf_course== 'yes'){ $fac_arr[] = 'Golf Course';}
			if(@$faci->bbo == 'yes'){ $fac_arr[] = 'BBQ';}
			if(@$faci->private_elevator == 'yes'){ $fac_arr[] = 'Private Elevator';}
			if(@$faci->child_play_area == 'yes'){ $fac_arr[] = 'Children Play Area';}
			if(@$faci->allocated_parking == 'yes'){ $fac_arr[] = ($faci->allocated_parking > 1)? $faci->allocated_parking.' Allocated Parkings': 'Allocated Parking';}
			if(!empty($faci->add_any_additional_amenties)){
				$any_amenties = $faci->add_any_additional_amenties;
				$anyamenties = array();
				if (strpos($any_amenties, ',') !== false){
					$anyamenties = explode(",",$any_amenties);
				}else if(strpos($any_amenties, "\n") !== FALSE){
					$anyamenties = explode("\n",$any_amenties);
				}else{
					$anyamenties[] = $any_amenties;
				}
				foreach($anyamenties as $aaf){
					$fac_arr[] =$aaf; 
				}
			}
			$fac1 = (!empty($fac_arr[0]))? '<li>'.$fac_arr[0].'</li>' : '';
			$fac2 = (!empty($fac_arr[1]))? '<li>'.$fac_arr[1].'</li>' : '';
			$fac3 = (!empty($fac_arr[2]))? '<li>'.$fac_arr[2].'</li>' : '';
			$fac4 = (!empty($fac_arr[3]))? '<li>'.$fac_arr[3].'</li>' : '';
			$fac5 = (!empty($fac_arr[4]))? '<li>'.$fac_arr[4].'</li>' : '';
			$fac6 = (!empty($fac_arr[5]))? '<li>'.$fac_arr[5].'</li>' : '';
			$fac7 = (!empty($fac_arr[6]))? '<li>'.$fac_arr[6].'</li>' : '';
			$fac8 = (!empty($fac_arr[7]))? '<li>'.$fac_arr[7].'</li>' : '';
			$fac9 = (!empty($fac_arr[8]))? '<li>'.$fac_arr[8].'</li>' : '';
			$fac10 = (!empty($fac_arr[9]))? '<li>'.$fac_arr[9].'</li>' : '';
			$emailer_fac_left = '<ul style="">
									'.$fac1.'
									'.$fac2.'
									'.$fac3.'
									'.$fac4.'
									'.$fac5.'
								</ul>';
			$emailer_fac_right = '<ul style="">
									'.$fac6.'
									'.$fac7.'
									'.$fac8.'
									'.$fac9.'
									'.$fac10.'
								</ul>';
		$get_temp = DB::table('Emailertemplate')->where(['property_id'=>$property->id, 'type'=>'project'])->first(); 
		if(!empty($get_temp->id)){						
			$emailer_payment_plan = $get_temp->emailer_payment_plan;
			$emailer_desc = $get_temp->emailer_desc;
			$emailer_fac_left = $get_temp->emailer_amenities_left;
			$emailer_fac_right = $get_temp->emailer_amenities_right;
		}				
		?>
		<div class="">
			<div class="pull-left"><strong class="w-100 p-10">Preview</strong></div>
			<div class="pull-right p-10">
				<button class="btn btn-blue go_btn" type="button" data-toggle="modal" data-for="update_email_data" data-target="#update_email_data"><i class="fa fa-plus" aria-hidden="true"></i> Update Emailer Data</button>
				<button class="btn btn-blue go_btn" onclick="download();">Download In Banner</button>
				<!--<button class="btn btn-blue go_btn" onclick="download_pdf();">Download In PDF</button>-->
				<button class="btn color-gray go_btn" onclick="emailer_body()">Copy Email</button>
				<button class="btn color-gray go_btn" type="button" data-toggle="modal" data-for="send_email" data-target="#send_email">Send Email</button>
			</div>
			<div class="modal fade" id="send_email" tabindex="-1" role="dialog" aria-labelledby="modal_add_plan" aria-hidden="true">
				<div class="modal-dialog" style="width: auto;" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="exampleModalLongTitle">Send Email</h5>
							<button style="right: 18px !important;position: absolute;" type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
							<div class="clearfix"></div>
						</div>
						<div class="modal-body">
							<div class="form-group w-100">
								<label class="col-sm-2 col-form-label p-0">	Email To</label>
								<div class="col-sm-10">
									<input type="text" class="w-100 mb-10" name="email_to" id="email_to" placeholder="Email ID" />
								</div>
							</div>
							<div class="form-group w-100">
								<label class="col-sm-2 col-form-label p-0">Subject</label>
								<div class="col-sm-10">
									<input type="text" class="w-100 mb-10" name="email_subject" id="email_subject" placeholder="Email Subject" />
								</div>
							</div>
						</div>
						<div class="modal-footer" style="border-top: 0px;">
							<button type="button" id="sent_template" class="btn btn-info">Sent</button>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
						</div>
					</div>
				</div>
            </div>
			<div class="modal fade bd-example-modal-lg" id="update_email_data" tabindex="-1" role="dialog" aria-labelledby="modal_add_plan" aria-hidden="true">
                        <div class="modal-dialog modal-lg" style="width: auto;" role="document">
                            <div class="modal-content modal-lg">
								{!! Form::open(array('name'=>'save_template','id'=>'save_template','role'=>'form','enctype' => 'multipart/form-data')) !!}
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLongTitle">Update Emailer</h5>
                                    <button style="right: 18px !important;position: absolute;" type="button" class="close" data-dismiss="modal" aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                    <div class="clearfix"></div>
                                </div>
								<div class="modal-body">
									<div class="form-group w-100">
                                        <label class="col-sm-2 col-form-label p-0">	Payment Plan</label>
                                        <div class="col-sm-10">
                                            <input type="text" class="w-100 mb-10" name="emailer_payment_plan" value="{{$emailer_payment_plan}}" id="emailer_payment_plan" placeholder="Payment Plan" />
                                        </div>
                                    </div>
                                    <div class="form-group w-100">
                                        <label class="col-sm-2 col-form-label p-0">Description</label>
                                        <div class="col-sm-10">
										
                                            <textarea class="w-100 mb-10" name="emailer_desc" id="emailer_desc" placeholder="Description">{{$emailer_desc}}</textarea>
                                        </div>
                                    </div>
									<div class="form-group">
                                        <label class="col-sm-12 col-form-label p-0">Amenities</label>
										<div class="row">
                                        <div class="col-sm-6">
                                            <textarea class="w-100 mb-10" name="ea_left" id="ea_left" placeholder="Amenities left Part">
												<?php echo $emailer_fac_left; ?>
											</textarea>
                                        </div>
										<div class="col-sm-6">
                                            <textarea class="w-100 mb-10" name="ea_right" id="ea_right" placeholder="Amenities right Part">
											<?php echo $emailer_fac_right; ?>
											</textarea>
                                        </div>
										</div>
                                    </div>
                                </div>
                                <div class="modal-footer" style="border-top: 0px;">
									<input type="hidden" name="pro_id" id="pro_id" value="{{ Crypt::encryptString($property->id) }}" />
									<input type="hidden" name="pro_type" id="pro_type" value="project" />
									<input type="hidden" name="emailer_amenities_left" id="emailer_amenities_left" />
									<input type="hidden" name="emailer_amenities_right" id="emailer_amenities_right" />
                                    <button type="button" id="template_save" class="btn btn-info">Save</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
								</form>
                            </div>
                        </div>
            </div>       
		</div>
		<div id="emailer_body">
		<center id="emailer_body1" style="width: 100%;table-layout: fixed; padding-top: 40px; padding-bottom: 40px;">
			<div  style="max-width: 700px;background-color: #fff;">
				<h1 class="f-play c-14 fs-64 m-0" style="font-weight: 400;letter-spacing: -0.05em;padding: 0px 105px;">{{(!empty($property->ProjectName))? $property->ProjectName : old('property_name')}}</h1>
				<p class="c-54 fs-inter m-0" style="padding-top: 10px; padding-bottom: 16px;font-size: 14px;">
				{{(!empty($_community->name))? ''.$_community->name : '' }}{{(!empty($_city->name))? ', '.$_city->name : '' }}
				</p>
				<div>
					@if(!empty($property->gallery_media_ids))
						<?php
							$media_data1 = \App\Models\Media::whereIn('id',explode(',',$property->gallery_media_ids))->orderBy('featured', 'desc')->first();
						?>			
									@if(!empty($media_data1->path))
									<span id="image_li_{{$media_data1->id}}" >
										<img src="{{ url('/')}}/public/upload/media/{{ $media_data1->path}}" class="w-100" style="padding: 0px 8px;"> 
									</span>
									@endif
						  <div class="clearfix"></div>
					@endif
				</div>
				<div style="padding: 24px 8px 0px 8px;">
					<table style="width: 100%;padding-left: 24px; padding-right: 24px;" class="fs-inter">
						<tr>
							<td style="vertical-align: top; padding-right: 50px; width: 33.333333333%;">
								<p style="color: #757575;line-height: 19.36px;font-size: 12px; font-weight: 400; margin-bottom: 0; margin-top: 0px;"><span style="color:#CBCBCB;font-size:15px; margin-right:12px;">|</span>Start Price</p>
								<p style="font-size: 14px; font-weight: 500; padding-left: 17px;margin: 4px 0px 16px 0px;">
									<?php
									echo 'AED ';
									if(!empty($property->price)){
										$_price = (!empty($property->price))? $property->price : '';
										if(strpos($_price, ',') !== false) {
											echo $_price;
										}else{
											//echo number_format($_price);
											echo $_price;
										}
									}else{
										echo (!empty($property->askprice))? $property->askprice : '' == 1;
									}
									?>
								</p>
							</td>
							<!--
							<td style="vertical-align: top; padding-right: 50px; width: 33.333333333%;">
								<p style="color: #757575;line-height: 19.36px;font-size: 12px; font-weight: 400; margin-bottom: 0; margin-top: 0px;"><span style="color:#CBCBCB;font-size:15px; margin-right:12px;">|</span>Completion Date</p>
								<p style="font-size: 14px; font-weight: 500; padding-left: 17px;margin: 4px 0px 16px 0px;">
									<?php 
										if(!empty($property->completion_date)){
											$ltype ='';
											if(!empty($property->listing_type)){
												if($property->listing_type =='Rental'){
													$ltype = 'For Rent';
												}
												if($property->listing_type =='Resale'){
													$ltype = 'For Sale';
												}
												if($property->listing_type =='Off plan'){
													$ltype = 'New Development';
												}
											} 
											$c_date = (!empty($property->completion_date))? $property->completion_date : '';
											$v_date = (!empty($property->vacating_date))? $property->vacating_date : '';
											$val = '';
											if($ltype == 'For Rent'){
												$val .=$v_date.' ';
											}
											if($ltype == 'New Development'){
												$val .=$c_date.' ';
											}
										if($val != '' && $val != ' '){
											echo $val;
										}else{
											echo 'Project Completed';
										}
									}
								?>
								</p>
							</td>
							-->
							<td style="vertical-align: top; padding-right: 25px; width: 33.333333333%;">
								<p style="color: #757575;line-height: 19.36px;font-size: 12px; font-weight: 400; margin-bottom: 0; margin-top: 0px;"><span style="color:#CBCBCB;font-size:15px;margin-right:12px;">|</span>Size</p>
								<p style="font-size: 14px; font-weight: 500; padding-left: 17px;margin: 4px 0px 16px 0px;">
									{{(!empty($property->area))? '' .$property->area. ' Sq.Ft.' : ''}}
									{{(!empty($property->area_end))? 'To ' .$property->area_end : ''}} <?php $asize_id = get_area_size_id($property->area_size); ?>{{(!empty($asize_id->name))? $asize_id->name : '' }}
								</p>
							</td>
							@if(!empty($property->bedroom))
							<td style="vertical-align: top; padding-right: 50px; width: 33.333333333%;">
								<p style="color: #757575;line-height: 19.36px;font-size: 12px; font-weight: 400; margin-bottom: 0; margin-top: 0px;"><span style="color:#CBCBCB;font-size:15px;margin-right:12px;">|</span>Bedrooms</p>
								<p style="font-size: 14px; font-weight: 500; padding-left: 17px;margin: 4px 0px 16px 0px;"><?php echo bedroom($property->bedroom, 0); ?></p>
							</td>
							@endif
						</tr>
						<tr>	
							
							<td style="vertical-align: top; padding-right: 50px; width: 33.333333333%;">
								<p style="color: #757575;line-height: 19.36px;font-size: 12px; font-weight: 400; margin-bottom: 0; margin-top: 0px;"><span style="color:#CBCBCB;font-size:15px;margin-right:12px;">|</span>Payment Plan</p>
								<p style="font-size: 14px; font-weight: 500; padding-left: 17px;margin: 4px 0px 16px 0px;" id="emp_plan">{{$emailer_payment_plan}}</p>
							</td>
							<td style="vertical-align: top; padding-right: 50px; width: 33.333333333%;">
								<p style="color: #757575;line-height: 19.36px;font-size: 12px; font-weight: 400; margin-bottom: 0; margin-top: 0px;"><span style="color:#CBCBCB;font-size:15px;margin-right:12px;">|</span>Developer Name</p>
								<p style="font-size: 14px; line-height: 20px; font-weight: 500; padding-left: 17px;margin: 4px 0px 16px 0px;">{{(!empty($developer->name))? $developer->name: ''}}</p>
							</td>
							
						</tr>
					</table>
					<center style="padding-top: 24px;padding-bottom: 48px;">
							<a target="_blank" href="https://shorturl.at/mHUW7" class="whatsapp_link">
								<img src="https://www.acasa.ae/public/assets/button-2.png" />
							</a>
					</center>
				</div>

				<div>
					<div class="row">
						<div class="col-12" style="text-align: center;">
							<p class="fs-inter" id="emp_desc" style="text-align:center;font-weight:400;font-size:14px;line-height:20px;color: #545454;margin-top: 0px;margin-bottom: 22px;">
							<?php echo $emailer_desc; ?>
							</p>
						</div>
					</div>
				</div>
				<div style="padding-top: 56px;">
					<div class="row" style="margin-left: 24px; margin-right: 24px; padding-left:24px;padding-right:24px;">
						<h1 class="f-play" style="font-size: 22px; font-weight: 400; text-align: center;">Amenities</h1>
						<table style="width: 100%;" class="fs-inter">
							<tr>
								<td style="vertical-align: top;width: 50%;font-size: 14px;line-height: 20px;color: #545454;font-weight: 400;padding-left: 10%;margin: 14px 0px;">
								<div id="emp_fac_1"><?php echo $emailer_fac_left; ?></div></td>
								<td style="vertical-align: top;width: 50%;font-size: 14px;line-height: 20px;color: #545454;font-weight: 400;padding-left: 10%;margin: 14px 0px;">
								<div id="emp_fac_2"><?php echo $emailer_fac_right; ?></div></td>
							</tr>
						</table>
					</div>
				</div>
				
				<div style="padding: 0px 32px 24px 32px;">
				<div style="background: #F7F7F7; border-radius: 12px; padding: 22px 0px 26px 0px;">
					<center><a href="https://www.acasa.ae/"><img src="https://www.acasa.ae/public/assets/logo-emailer.png" style="height:26px;width:104px;" /> </a></center>
					<table style="width: 100%;">
						<tr>
							<td style="width: 30%"></td>
							<td style="width: 25%">
								<ul style="list-style: none; display: flex; padding-left: 0px; margin: 16px 0px;">
									<li style="padding-right: 30px;"><a href="https://www.instagram.com/ae.acasa/"><img src="https://www.acasa.ae/public/assets/insta-icon.png" style="width:40px;height:40px;" /></a></li>
									<li style="padding-right: 30px;"><a href="https://www.linkedin.com/company/ae-acasa/"><img src="https://www.acasa.ae/public/assets/linkedin-icon.png" style="width:40px;height:40px;" /></a></li>
									<li style="padding-right: 30px;"><a href="https://www.facebook.com/ae.acasa/"><img src="https://www.acasa.ae/public/assets/fb-icon.png" style="width:40px;height:40px;" /></a></li>
									<li style="padding-right: 30px;"><a href="https://twitter.com/ae_acasa"><img src="https://www.acasa.ae/public/assets/twitter.png" style="width:40px;height:40px;" /></a></li>
									<li style="padding-right: 30px;"><a href="https://www.youtube.com/@ae_acasa"><img src="https://www.acasa.ae/public/assets/youtube-icon.png" style="width:40px;height:40px;" /></a></li>
								</ul>
							</td>
							<td style="width: 25%"></td>
						</tr>
						<tr>
					</table> 
					<table style="width: 100%; padding-bottom: 26px;">
						<tr>
							<td style="width: 20%;"></td>
							<td style="width: 30%; vertical-align: top;"><a class="c-54 fs-12" style="float: left !important;text-decoration: none !important;cursor: pointer;" href="mailto:{{getcong('contact_us_email')}}"><span style="float: left;padding-right: 6px;"><img src="https://www.acasa.ae/public/assets/email-icon.png" style="width:20px;height:18px;" /></span> 
								<span style="color: #545454 !important;">{{getcong('contact_us_email')}}</span></a>
								<a class="c-54 fs-12" target="_blank" style="float: left !important;text-decoration: none !important;cursor: pointer;line-height: 1;margin-top: 6px;" href="{{url('/')}}"><span style="float: left;padding-right: 6px;"><img src="https://www.acasa.ae/public/assets/web-icon.png" style="width:20px;height:16px;" /></span> 
								<span style="color: #545454 !important;">www.acasa.ae</span></a>
							</td>
							
							<td style="width:50%; vertical-align: top;">
							<div style="width:100%;float:left;">
							<span style="float: left;padding-right: 6px;"><img src="https://www.acasa.ae/public/assets/location-icon.png" style="width:20px;height:18px;" /></span> 
							<label style="font-weight: normal;color: #545454 !important; font-size: 12px; text-decoration: none !important;float: left !important;line-height: 17px;width: 62%;"><?php echo getcong('contact_us_address'); ?></label>
							<!-- -->
							</div>
							<div style="width:100%;">
							<span style="float: left;padding-right: 6px;"><img src="https://www.acasa.ae/public/assets/phone-icon.png" style="width:20px;height:18px;" /></span>
							<label style="font-weight: normal;color: #545454 !important; font-size: 12px; text-decoration: none !important;float: left !important;line-height: 17px;width: 62%;"><a style="color: #545454 !important; font-size: 12px; text-decoration: none !important;line-height: 17px;" href="tel:+971 501815580" class="text-black link"> +971 501815580</a></label>
							</div>
							</td>
						</tr>
						<tr>
							<td></td>
							<td></td>
							<td></td>
						</tr>
					</table>
				</div>
			</div>
			</div>
		</center>
		</div>
	</div>
    <!-- media Upload -->
    <form id="upload_media" method="post" enctype="multipart/form-data">
     {{ csrf_field() }}
     <input type="hidden" name="module_id" id="module_id" value="{{ Crypt::encryptString($property->id) }}" />
     <input type="hidden" name="module_type" id="module_type" value="project" />
     <input type="hidden" name="media_title" id="media_title" value="{{$proj_name}}" />
     <input type="hidden" name="data_id" id="data_id" value="" />
     <input type="hidden" name="data_for" id="data_for" value="" />
     <input type="hidden" name="selected_media_ids" id="selected_media_ids" value="" />
      <input type="hidden" name="project_name_for_media" id="project_name_for_media" value="{{(!empty($proj_name))? $proj_name : $property->ProjectName}}" />
    <div class="media">
        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
              <div class="modal-header">
			   <h4 class="modal-title text-left" id="myModalLabel">Upload Images</h4>
			   
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
              </div>
              <div class="modal-body" style="height: 450px;">
                  <div class="col-sm-9" style="padding:0;height: 420px;overflow:auto;" id="media_data">
                    @foreach(\App\Models\Media::where(['status'=>1, 'module_id'=>$property->id, 'module_type'=>'project'])->orderBy('id', 'DESC')->get() as $item)
                        <a data-d="{{ $item->id }}" data-module_id="{{ Crypt::encryptString($item->module_id) }}" data-module_type="{{$item->module_type}}" data-id="{{ Crypt::encryptString($item->id) }}" data-title="{{(!empty($item->title))? $item->title : ''}}" data-sub_title="{{(!empty($item->sub_title))? $item->sub_title : ''}}" data-description="{{(!empty($item->description))? $item->description : ''}}" data-path="{{(!empty($item->path))? url('/').'/public/upload/media/'.$item->path : ''}}" class="media_item">
                              <img src="{{ url('/')}}/public/upload/media/{{$item->path}}" class="img-thumbnail media_img" />
                        </a>
                    @endforeach
                  </div>
                  <div class="col-sm-3 pr-0" style="height: 430px;color: #333;overflow: auto;">
                      <div class="border w-100 p-10 text-center">
                      <div id="err"></div>
                      <div class="form-group">
                                <div class="media">
                                    <div class="media-body media-middle">
                                        <input type="file" name="media_image[]" id="imgInp" class="filestyle" multiple accept="image/webp,image/png, image/gif, image/jpeg" />
                                        <em>Maximum Upload Size : 1 MB <br />Upload Type : JPG, PNG,webp, gif</em><br />
                                        Width:790px Height:444px
                                        <br />
                                        <img class="img-responsive" id="blah" src="{{ url('/')}}/public/upload/no-image.png" alt="your image" />
                                    </div>
                                </div>
                                <div class="clearfix"></div>
                                <a class="media_delete pull-right" id="media_item_delete" href="javascript:void(0)" style="display:none;"><span style="color:red; font-size:12px;"><i class="fa fa-trash" aria-hidden="true"></i> Delete</span></a>
                        </div>
                        <div class="field-row"> 
        					    <div class="field-row">
            					  <input type="text" class="color_black w-100 mb-10" placeholder="Title" name="title" id="media_title" value="{{$proj_name}}" /> 
            				   </div>
        				</div>
        				<div class="field-row"> 
        					    <div class="field-row">
            					  <input type="text" class="color_black w-100 mb-10" placeholder="Sub Title" name="sub_title" id="media_sub_title" value="" /> 
            				   </div>
        				</div>
        				<div class="field-row"> 
        					    <div class="field-row">
            					  <textarea class="color_black w-100 mb-10" placeholder="Description" name="description" id="media_description"></textarea> 
            				   </div>
        				</div>
        				<button type="submit" id="save_media_image" class="btn btn-primary btn-blue pull-right"><span class="hidden" id="media_uploading_icon"><i class="fa fa-refresh fa-spin" style="font-size: 13px;margin-right: 10px;"></i></span>Save Image</button>
        				</div>
                  </div>
              </div>
              <div class="modal-footer">
                <button type="button" id="set_media_image" style="display:none" class="btn btn-primary btn-blue">Set Image</button>
              </div>
            </div>
          </div>
        </div>
    </div>
    </form>
    <form id="upload_floor_plan" method="post" enctype="multipart/form-data">
         {{ csrf_field() }}
         <input type="hidden" name="module_id" id="floor_module_id" value="{{ Crypt::encryptString($property->id) }}" />
         <input type="hidden" name="product_type" id="product_type" value="project" />
         <input type="hidden" name="module_type" id="floor_module_type" value="floor_plan" />
         <input type="hidden" name="media_title" id="media_title" value="{{$proj_name}}" />
         <input type="hidden" name="data_id" id="floor_data_id" value="" />
         <input type="hidden" name="data_for" id="floor_data_for" value="property_floor_plan" />
         <input type="hidden" name="selected_media_ids" id="selected_floor_plan_ids" value="" />
        <div class="media">
            <div class="modal fade" id="myModal_floor_plan" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-fullscreen">
                <div class="modal-content">
                  <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title text-left" id="myModalLabel">Upload Images</h4>
                  </div>
                  <div class="modal-body" style=";height: 450px;">
                      <div class="col-sm-9" style="padding:0;height: 420px;overflow:auto;" id="floor_data">
                        @foreach(\App\Models\Media::where(['status'=>1, 'module_id'=>$property->id, 'module_type'=> 'floor_plan'])->orderBy('id', 'DESC')->get() as $item)
                            <a data-d="{{ $item->id }}" data-module_id="{{ Crypt::encryptString($item->module_id) }}" data-module_type="{{$item->module_type}}" data-id="{{ Crypt::encryptString($item->id) }}" data-title="{{(!empty($item->title))? $item->title : ''}}" data-sub_title="{{(!empty($item->sub_title))? $item->sub_title : ''}}" data-description="{{(!empty($item->description))? $item->description : ''}}" data-path="{{(!empty($item->path))? url('/').'/public/upload/media/'.$item->path : ''}}" class="floor_item">
                                  <img src="{{ url('/')}}/public/upload/media/{{$item->path}}" class="img-thumbnail media_img" />
                            </a>
                        @endforeach
                      </div>
                      <div class="col-sm-3 pr-0" style="height: 430px;color: #333;overflow: auto;">
                          <div class="border w-100 p-10 text-center">
                          <div id="err_plan"></div>
                          <div class="form-group">
                                    <div class="media">
                                        <div class="media-body media-middle">
                                            <input type="file" name="media_image[]" id="imgInp_plan" class="filestyle" multiple accept="image/png, image/gif, image/jpeg"  />
                                            <br />
                                            <img class="img-responsive" id="blah_plan" src="{{ url('/')}}/public/upload/no-image.png" alt="your image" />
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                    <a class="media_delete pull-right" id="floor_item_delete" href="javascript:void(0)" style="display:none;"><span style="color:red; font-size:12px;"><i class="fa fa-trash" aria-hidden="true"></i> Delete</span></a>
                            </div>
                            <div class="field-row"> 
            					    <div class="field-row">
                					  <input type="text" class="color_black w-100 mb-10" placeholder="Title" name="title" id="floor_title" value="{{$proj_name}} Floor" /> 
                				   </div>
            				</div>
            				<div class="field-row"> 
            					    <div class="field-row">
                					  <input type="text" class="color_black w-100 mb-10" placeholder="Sub Title" name="sub_title" id="floor_sub_title" value="{{(!empty($_city->name))? ' > '.$_city->name : '' }}{{(!empty($_community->name))? ' > '.$_community->name : '' }}{{(!empty($_sub_community->name))? ' > '.$_sub_community->name : '' }}" /> 
                				   </div>
            				</div>
            				<div class="field-row"> 
            					    <div class="field-row">
                					  <textarea class="color_black w-100 mb-10" placeholder="Description" name="description" id="floor_description">{{$proj_name}}'s floor Plan in {{(!empty($_country->name))? $_country->name : '' }}{{(!empty($_city->name))? ' > '.$_city->name : '' }}{{(!empty($_community->name))? ' > '.$_community->name : '' }}{{(!empty($_sub_community->name))? ' > '.$_sub_community->name : '' }}</textarea> 
                				   </div>
            				</div>
            				<button type="submit" id="save_floor_image" class="btn btn-primary btn-blue pull-right">Save Image</button>
            				</div>
                      </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" id="set_floor_image" style="display:none" class="btn btn-primary btn-blue">Set Image</button>
                  </div>
                </div>
              </div>
            </div>
        </div>
    </form>
    <!-- End Media Upload -->
</div>
@endsection
@push('scripts')
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="//cdn.ckeditor.com/4.25.0-lts/standard/ckeditor.js"></script>
<script type="text/javascript" src="//maps.googleapis.com/maps/api/js?sensor=false&libraries=places&key=<?php echo getcong('google_map_key'); ?>"></script>
<script type="text/javascript">
     CKEDITOR.replace( 'content_description', {
filebrowserUploadUrl: "{{route('ckeditor.upload', ['_token' => csrf_token() ])}}",
filebrowserUploadMethod: 'form',
licenseKey: 'eyJhbGciOiJFUzI1NiJ9.eyJleHAiOjE3MzQzOTM1OTksImp0aSI6IjRjMjdjNzNjLWRkZTYtNGJkYy1hZWQ0LWM2NmQ1Y2ZkNTc0MyIsInVzYWdlRW5kcG9pbnQiOiJodHRwczovL3Byb3h5LWV2ZW50LmNrZWRpdG9yLmNvbSIsImRpc3RyaWJ1dGlvbkNoYW5uZWwiOlsiY2xvdWQiLCJkcnVwYWwiLCJzaCJdLCJ3aGl0ZUxhYmVsIjp0cnVlLCJsaWNlbnNlVHlwZSI6InRyaWFsIiwiZmVhdHVyZXMiOlsiKiJdLCJ2YyI6ImZkZGQwNjA1In0.2zPpcV5-1YmBpvoxByxpgSbyWJSPZ1xR2M6Z7GfanhxaCHTp0KfAExZ6c3aRghhOIWoTMPipo_XV9k8G7YTdlg'
});
CKEDITOR.replace( 'ea_left');
CKEDITOR.replace( 'ea_right');

     google.maps.event.addDomListener(window, 'load', function (){
        var places = new google.maps.places.Autocomplete(document.getElementById('ownPlaces'));
        google.maps.event.addListener(places, 'place_changed', function (){
            var place = places.getPlace();
            document.getElementById('ownPlaces').value = place.name;
            document.getElementById('latitude').value = place.geometry.location.lat();
            document.getElementById('longitude').value = place.geometry.location.lng();
        });
    });
</script>
<script  type="text/javascript">
    $('#agent_edit').on('click', function(){
        $('#agent_edit').hide();
        $('#view_agent').hide();
        
        $('#agent_view').show();
        $('#edit_agent').show();
    });
    $('#agent_view').on('click', function(){
        $('#agent_edit').show();
        $('#view_agent').show();
        
        $('#agent_view').hide();
        $('#edit_agent').hide();
    });
    
    $('#developer_edit').on('click', function(){
        $('#developer_edit').hide();
        $('#view_developer').hide();
        
        $('#developer_view').show();
        $('#edit_developer').show();
    });
    $('#developer_view').on('click', function(){
        $('#developer_edit').show();
        $('#view_developer').show();
        
        $('#developer_view').hide();
        $('#edit_developer').hide();
    });
    
    $('#listing_agent_edit').on('click', function(){
        $('#listing_agent_edit').hide();
        $('#view_listing_agent').hide();
        
        $('#listing_agent_view').show();
        $('#edit_listing_agent').show();
    });
    $('#listing_agent_view').on('click', function(){
        $('#listing_agent_edit').show();
        $('#view_listing_agent').show();
        
        $('#listing_agent_view').hide();
        $('#edit_listing_agent').hide();
    });  
    
    $('#listing_owner_edit').on('click', function(){
        $('#listing_owner_edit').hide();
        $('#view_listing_owner').hide();
        
        $('#listing_owner_view').show();
        $('#edit_listing_owner').show();
    });
    $('#listing_owner_view').on('click', function(){
        $('#listing_owner_edit').show();
        $('#view_listing_owner').show();
        
        $('#listing_owner_view').hide();
        $('#edit_listing_owner').hide();
    });
    
    $('#details_edit').on('click', function(){
        $('#details_edit').hide();
        $('#details_view').show();
        $('#view_details').hide();
        $('#edit_details').show();
    });
    $('#details_view').on('click', function(){
        $('#details_view').hide();
        $('#details_edit').show();
       $('#view_details').show();
       $('#edit_details').hide();
    });
    
    $('#document_edit').on('click', function(){
        $('#document_edit').hide();
        $('#view_document').hide();
        
        $('#document_view').show();
        $('#edit_document').show();
    });
    $('#document_view').on('click', function(){
        $('#document_edit').show();
        $('#view_document').show();
        
        $('#document_view').hide();
        $('#edit_document').hide();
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
    function copyToClipboard(element) {
         var $temp = $("<input>");
         $("body").append($temp);
         $temp.val($(element).html()).select();
         document.execCommand("copy");
         $temp.remove();
    }
	function emailer_body() {
		 var textToCopy = $('#emailer_body').html();
		 var tempTextarea = $("<textarea>");
		 var html_body = '<!doctype html><html><head><title>{{$property->seo_title}}</title><link rel="stylesheet" type="text/css" href="https://www.acasa.ae/public/assets/css/bootstrap.min.css"><link rel="stylesheet" type="text/css" href="https://www.acasa.ae/public/emailer/font-awesome-4.7.0/css/font-awesome.css"><link rel="stylesheet" type="text/css" href="https://www.acasa.ae/public/emailer/font-awesome-4.7.0/css/font-awesome.min.css"><style type="text/css">@import url("https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&display=swap");@font-face {font-family: "inter";src: url("https://www.acasa.ae/public/emailer/Inter-Regular.ttf");}.f-play{font-family: "Playfair Display", serif;}    .fs-inter{font-family: "Inter", sans-serif !important;}a{text-decoration:none !important; }    .footer a{color:#fff !important;text-decoration:none !important;}.fs-12{font-size: 12px; line-height: 18px;} .fs-14{font-size: 14px; line-height: 20px;} .fs-64{font-size: 64px; line-height: 70px;}.c-54{color: #545454;} .c-75{color: #757575;} .c-14{color: #141414;}.text-center{text-align: center;}.p-0{padding: 0px;}.m-0{margin: 0px;}.w-50 {width: 50%;float: left;}</style></head><body>';
         $("body").append(tempTextarea);
		 var textToCopy = html_body +''+ textToCopy + '</body></html>';
		 tempTextarea.val(textToCopy).select();
         document.execCommand("copy");
         tempTextarea.remove();
    }
	function download() {
      html2canvas(document.getElementById("emailer_body1")).then(function(canvas) {
            //document.body.appendChild(canvas);

            const image = canvas.toDataURL("image/png", 1.0);
            const link = document.createElement("a");

            link.download = '{{$property->seo_title}}'+'.png';
            link.href = image;
            link.click();
      });
     }
	 /*
	 function download_pdf() {
		 html2canvas(document.getElementById("emailer_body1")).then(function(canvas) {
			 onrendered: function(canvas) { 
				const imgData = canvas.toDataURL("image/png", 1.0);
				var doc = new jsPDF('p', 'mm');
					doc.addImage(imgData, 'PNG', 10, 10);
					doc.save('sample-file.pdf');
			 }
      });
	  
     }
	 */
    var price = $('#rental_price').val(), asANumber = +price;
    var p_c = parseInt($('#commision_from_landlord').val(), 10);
    var commision = (price * p_c) / 100;
    $('#street_leaf').val(commision);
    $("#commision_from_landlord").on("keyup change", function(e) {
        var price = $('#rental_price').val().replace(/,/g, ''), asANumber = +price;
        var p_c = parseInt($(this).val(), 10);
        var commision = (price * p_c) / 100;
        $('#street_leaf').val(commision);
    });
    $("#post_comments").on('click', function(e){
        var comment_content = $('#comment_content').val();
        var pro_id = $('#pro_id').val();
        var pro_type = $('#pro_type').val();
        $.ajax({
           type:'POST',
           url:'{{ url('/')}}/admin/create_comment',
           data:{
               "comment" : comment_content,
               "pro_id" : pro_id,
               "pro_type" : pro_type,
               "_token": "{!! csrf_token() !!}"
               },
            beforeSend: function(){
             $("#loading_overlay").css("display", "block");
            },
           success:function(res) {
               console.log(res.msg);
               $('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
              $('#accordion_comments').prepend(res.html);
              $('#comment_content').val('');
             $("#loading_overlay").css("display", "none");
           }
        });
    });
    $('#document_entry').on('change', function(){
       var item = this.value;
       if(item == 'identify_proof'){
           $('#document_type_1').show();
           $('#document_type_2').hide();
           $('#document_type_3').hide();
           $('#document_type_4').hide();
       }
       if(item == 'property_proof_POA'){
           $('#document_type_2').show();
           $('#document_type_1').hide();
           $('#document_type_3').hide();
           $('#document_type_4').hide();
       }
       if(item == 'doc_company_based_in_uae'){
           $('#document_type_3').show();
           $('#document_type_1').hide();
           $('#document_type_2').hide();
           $('#document_type_4').hide();
       }
       if(item == 'doc_company_based_outside_uae'){
           $('#document_type_4').show();
           $('#document_type_1').hide();
           $('#document_type_2').hide();
           $('#document_type_3').hide();
       }
    });
    $('.document_type').on('change', function(){
        var item = this.value;
        $('#document_type').val(item);
    });
    function delete_media_item(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/delete_media_item',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  var data= $.parseJSON(res);
                  if(data.item_status = 1){
                      $('#media_item_'+pid).hide();
                  }
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    $('#add_unit').on('click', function(e){
        var index, index_add;
        index = $('#index_count').val();
        if(index !== null && index !== '') {
            index_add = ((parseInt(index)) + 1);
            index = parseInt(index);
        }else{
            index = 1;
        }
        var html ='<div class="col-sm-11 pt-10 border-bottom mb-20"><div class="form-group w-100 pb-10"><label class="col-sm-3 col-form-label">Title</label><div class="col-sm-9"><input type="text" class="w-100" name="unit['+index+'][title]"></div></div><div class="form-group w-100 pb-10"><label class="col-sm-3 col-form-label">Price</label><div class="col-sm-9"><input type="text" class="w-100" name="unit['+index+'][price]"></div></div><div class="form-group w-100 pb-10"><label class="col-sm-3 col-form-label">Bedrooms</label><div class="col-sm-9"><input type="text" class="w-100" name="unit['+index+'][bedrooms]"></div></div><div class="form-group w-100 pb-10"><label class="col-sm-3 col-form-label">Property Size</label><div class="col-sm-9"><input type="text" class="w-100" name="unit['+index+'][size]"></div></div><div class="form-group w-100 pb-10"><label class="col-sm-3 col-form-label">Property Type</label><div class="col-sm-9"><input type="text" class="w-100" name="unit['+index+'][type]"></div></div></div>';
        $('#unit_container').append(html);
        $('#index_count').val(index_add);
    });
    function delete_unit_item(pid){
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/properties/delete_unit_item',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },success:function(res) {
                  var data= $.parseJSON(res);
                  if(data.item_status = 1){
                      $('#unit_item_'+pid).hide();
                  }
               }
            });
    }
    function payment_plan_view(pid){
        $('#plan_view_name_'+pid).show();
        $('#plan_view_percent_'+pid).show();
        
        $('#plan_edit_name_'+pid).hide();
        $('#plan_edit_percent_'+pid).hide();
    }
    function payment_plan_edit(pid){
        $('#plan_view_name_'+pid).hide();
        $('#plan_view_percent_'+pid).hide();
        
        $('#plan_edit_name_'+pid).show();
        $('#plan_edit_percent_'+pid).show();
    }
	$('#sent_template').on('click', function(){
		var to = $('#email_to').val();
        var subject  = $('#email_subject').val();
        var template = $('#emailer_body').html();
		//
		 var html_body = '<!doctype html><html><head><title>{{$property->seo_title}}</title><link rel="stylesheet" type="text/css" href="https://www.acasa.ae/public/assets/css/bootstrap.min.css"><link rel="stylesheet" type="text/css" href="https://www.acasa.ae/public/emailer/font-awesome-4.7.0/css/font-awesome.css"><link rel="stylesheet" type="text/css" href="https://www.acasa.ae/public/emailer/font-awesome-4.7.0/css/font-awesome.min.css"><style type="text/css">@import url("https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&display=swap");@font-face {font-family: "inter";src: url("https://www.acasa.ae/public/emailer/Inter-Regular.ttf");}.f-play{font-family: "Playfair Display", serif;}    .fs-inter{font-family: "Inter", sans-serif !important;}a{text-decoration:none !important; }    .footer a{color:#fff !important;text-decoration:none !important;}.fs-12{font-size: 12px; line-height: 18px;} .fs-14{font-size: 14px; line-height: 20px;} .fs-64{font-size: 64px; line-height: 70px;}.c-54{color: #545454;} .c-75{color: #757575;} .c-14{color: #141414;}.text-center{text-align: center;}.p-0{padding: 0px;}.m-0{margin: 0px;}.w-50 {width: 50%;float: left;}</style></head><body>';
		 template = html_body +''+ template + '</body></html>';
		$.ajax({
			url:'{{ url('/')}}/admin/send_email',
			type: "POST",
			data:{
               "to" : to,
               "subject":subject,
               "template":template,
               "_token": "{!! csrf_token() !!}"
               },
			success: function(data){
				$('#sent_email').text('Sent Success');
			},error: function(e){
				console.log(e);
			}
		});
	});
	
	$('#template_save').on('click', function(e){
		e.preventDefault();
		//
		$('#emailer_amenities_left').val(CKEDITOR.instances["ea_left"].getData());
		$('#emailer_amenities_right').val(CKEDITOR.instances["ea_right"].getData());
		var form_data = $('#save_template').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/save_template',
			type: "POST",
			data:  form_data,
			success: function(data){
				var res_data = $.parseJSON(data);
				$('#emp_plan').html(res_data.emailer_payment_plan);
				$('#emp_desc').html(res_data.emailer_desc);
				$('#emp_fac_1').html(res_data.emailer_amenities_left);
				$('#emp_fac_2').html(res_data.emailer_amenities_right);
				$('#template_save').text('Saved');
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#add_new_plan_save').on('click', function(){
        var id= $('#pro_id').val();
        var name  = $('#add_plan_title').val();
        var percent = $('#add_plan_desc').val();
         $.ajax({
           type:'POST',
           url:'{{ url('/')}}/admin/properties/payment_plan_add',
           data:{
			   "item_type":'project',
               "name":name,
               "percent":percent,
               "id":id,
               "_token": "{!! csrf_token() !!}"
               },success:function(res) {
                   //alert('done');
                   $('#pricing_save_btn').trigger('click');
                }
        });
    });
    function payment_plan_save(pid){
        var name = $('#plan_name_'+pid).val();
        var percent = $('#plan_percent_'+pid).val();
        
        $.ajax({
           type:'POST',
           url:'{{ url('/')}}/admin/properties/payment_plan_edit',
           data:{
               "pid" : pid,
               "name":name,
               "percent":percent,
               "_token": "{!! csrf_token() !!}"
               },success:function(res) {
                   $('#plan_edit_name_'+pid).hide();
                   $('#plan_edit_percent_'+pid).hide();
                   
                   $('#plan_view_name_'+pid).html(name);
                   $('#plan_view_percent_'+pid).html(percent);
                   
                   $('#plan_view_name_'+pid).show();
                   $('#plan_view_percent_'+pid).show();
                }
        });
    }
    function payment_plan_delete(pid){
        $.ajax({
           type:'POST',
           url:'{{ url('/')}}/admin/properties/payment_plan_delete',
           data:{
               "pid" : pid,
               "_token": "{!! csrf_token() !!}"
               },success:function(res) {
                   $('#plan_del_'+pid).hide();
                }
        });
    }
    ////////////////////////////////////////////////////////////////////////////
    jQuery( document ).ready(function() {
		jQuery(".step").on("click", function() {
		    
		    var se = jQuery(this).attr('data-id');
		    jQuery('#project_status').val(se);
		    jQuery('#project_status1').val(se);
		    jQuery('#project_status2').val(se);
		    jQuery('#project_status3').val(se);
		    jQuery('#project_status4').val(se);
		    
    		if(!jQuery(this).hasClass('current')) {
              jQuery('.step').removeClass('current').removeClass('done');
              if(jQuery(this).hasClass('step2')){
                jQuery('.step1').addClass('done');
              }
              if(jQuery(this).hasClass('step3')){
                jQuery('.step1').addClass('done');
                jQuery('.step2').addClass('done');
              }
              if(jQuery(this).hasClass('step4')){
                jQuery('.step1').addClass('done');
                jQuery('.step2').addClass('done');
                jQuery('.step3').addClass('done');
              }
              if(jQuery(this).hasClass('step5')){
                jQuery('.step1').addClass('done');
                jQuery('.step2').addClass('done');
                jQuery('.step3').addClass('done');
                jQuery('.step4').addClass('done');
              }
              if(jQuery(this).hasClass('step6')){
                jQuery('.step1').addClass('done');
                jQuery('.step2').addClass('done');
                jQuery('.step3').addClass('done');
                jQuery('.step4').addClass('done');
                jQuery('.step5').addClass('done');
            }
			jQuery(this).addClass('current').addClass('done');
			return false;
		}
            if (jQuery(this).hasClass('current')) {
			jQuery(this).removeClass('current').removeClass('done');
			return false;
		}		
	    });
		var tot_data = jQuery('.record-count').length;
		var filled = 0;
		var nonfilled = 0;
		var counter;
		jQuery('.record-count').each(function(index){
		    counter = jQuery(this).attr('record-count');
		    if(counter == '1'){
		      //jQuery(this).css('border','1px solid red');
		      filled++;  
		    }
		    if(counter == '0'){
		        jQuery(this).css('border','1px solid red');
		       nonfilled++; 
		    }
		});
		//var add = (100 - tot_data);
		//var total_d = (tot_data + add);
		var completed = ((filled / tot_data)* 100).toFixed();
		var remaining = ((nonfilled / tot_data)* 100).toFixed();
		//alert(tot_data);
		//var noti_text = completed+'% Completed and '+remaining+' % Data is Remaining';
		var noti_text = '<div class="progress"><div class="progress-bar progress-bar-striped bg-success" role="progressbar" style="width: '+completed+'%;" aria-valuenow="'+completed+'" aria-valuemin="0" aria-valuemax="100">'+completed+'%</div></div>';
		jQuery('#noti_text').html(noti_text);
	});
    ////////////////////////////////////////////////////////////////////////////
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
                $('#occ_owner_soldout').show();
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
                $('#occ_owner_soldout').hide();
                $('#occ_vacant').show();
                $('#occ_tenanted_with_date').show();
                $('#occ_owner_occupied').show();
            }
            if(chkval == 'Resale'){
                $('#occ_tenanted_with_date').hide();
                $('#occ_under_construct').hide();
                $('#occ_ready_to_move').hide();
                $('#occ_owner_soldout').hide();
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
                $('#occ_owner_soldout').show();
            }
    });
        $('.step').on('click', function(){
            if ($(this).hasClass("step4")) {
                $('#rent').hide();
                $('#lost').show();
            }else if ($(this).hasClass("step3")) {
              $('#lost').hide();
              $('#rent').show();
            }else{
                $('#rent').hide();
                $('#lost').hide();
            }
        });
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
    
</script>
	<script>
	    $(document).ready(function() {
	        $('.image_link').css("cursor","move");
	        $(".reorder-photos-list").sortable({tolerance: 'pointer'});
	        setTimeout(function(){
    	        $( ".reorder-photos-list li" ).droppable({
                    drop: function() {
                        setTimeout(function(){
                            var h = [];
                            $(".reorder-photos-list li").each(function(){
                                var rec_li = $(this).attr('id');
                                if(rec_li !=null){
                                    h.push($(this).attr('id').substr(9));
                                }
                            });
                            //alert(h+'hello');
                            $.ajax({
                               type:'POST',
                               url:'{{ url('/')}}/media_reorder',
                               data:{
                                   "ids" : h,
                                   "_token": "{!! csrf_token() !!}"
                                   },success:function(res) {
                                       // alert(res);
                                   }
                            });
                            
                          }, 1000);
                    }
                });
	        }, 5000);
	        $('.md_id').on('click', function(){
	            var id = $(this).attr('data-id');
	            $.ajax({
                   type:'POST',
                   url:'{{ url('/')}}/delete_media_item',
                   data:{
                       "pid" : id,
                       "_token": "{!! csrf_token() !!}"
                       },success:function(res) {
                           $('#image_li_'+id).remove();
                           $('#fl_image_li_'+id).remove();
                       }
                });
	        });
	        
	    });
	    $(document).ready(function() {
			$('.f_id').on('click', function(){
	            var id = $(this).attr('data-id');
	            var mid = $(this).attr('module-id');
	            $('.f_id').removeClass('active');
	            $(this).addClass('active');
	            $.ajax({
                   type:'POST',
                   url:'{{ url('/')}}/featured_media_item',
                   data:{
                       "pid" : id,
                       "mid" : mid,"ptype" : 'project',
                       "_token": "{!! csrf_token() !!}"
                       },success:function(res) {
                          $('.f_id').css('color', '#bdbdbd');  
                       }
                });
	        });
			
            $('.select2').select2();
            $(".js-select2").select2({
    			closeOnSelect : false,
    			placeholder : "Choose Sub Properties with Id's or Name",
    			allowHtml: true,
    			allowClear: true,
    			tags: true
    		});
            //$('#search_project').
            $('#search_project').on('change', function (e) {
                var city_id = $('option:selected', this).attr('attr-city-id');
                var comm_id = $('option:selected', this).attr('attr-comm-id');
                var sub_comm_id = $('option:selected', this).attr('attr-sub-comm-id');
                var proj_id = $('option:selected', this).attr('attr-proj-id');
                $("#state_list").removeAttr('onchange');
                $("#city_list").removeAttr('onchange');
                $("#community_list").removeAttr('onchange');
                $("#sub_community_list").removeAttr('onchange');
                
                $("#state_list").val(city_id).change();
                $("#city_list").val(comm_id).change();
                $("#community_list").val(sub_comm_id).change();
                $("#sub_community_list").val(proj_id).change();
            });
            $('input.number_only').each(function(){
            	var num = $(this).val();
            	if(num !=''){
            		var u_num = addCommas(num);
            		$(this).val(u_num);
            	}
            });
			
			// add_contact
			$( "#add_contact" ).select2({
				placeholder: "Add Contact",
				ajax: {
				  url:'{{ url('/')}}/getcontacts',
				  type: "post",
				  dataType: 'json',
				  delay: 250,
				  data: function (params) {
					return {
					   _token: "{!! csrf_token() !!}",
					   search: params.term // search term
					};
				  },
				  processResults: function (response) {
					return {
					  results: response
					};
				  },
				  cache: true
				}
			 });
			 //owner_developer_id
			 $( "#add_developer" ).select2({
				placeholder: "Add Developer",
				ajax: {
				  url:'{{ url('/')}}/getdeveloper',
				  type: "post",
				  dataType: 'json',
				  delay: 250,
				  data: function (params) {
					return {
					   _token: "{!! csrf_token() !!}",
					   search: params.term // search term
					};
				  },
				  processResults: function (response) {
					return {
					  results: response
					};
				  },
				  cache: true
				}
			 });
		
			$('#save_all').on('click', function(){
				$('.tab-pane.active form').submit();
			});
			setInterval(function(){ 
				$('#save_all_alert').trigger('click');
			},720000);
			$('#save_all_changes').on('click', function(){
				$('#save_all').trigger('click');
			});
			$(".nav-tabs li a").click(function() {
				var tabclicked = $(this).attr("href");
				if(tabclicked == '#details_info'){
					$('#save_all').show();
				}else{
					$('#save_all').hide();
				}
			  });
        });
        
        function addCommas(nStr){
        	nStr += '';
        	x = nStr.split('.');
        	x1 = x[0];
        	x2 = x.length > 1 ? '.' + x[1] : '';
        	var rgx = /(\d+)(\d{3})/;
        	while (rgx.test(x1)) {
        		x1 = x1.replace(rgx, '$1' + ',' + '$2');
        	}
        	return x1 + x2;
        }
		if (window.matchMedia('(max-width: 768px)').matches){
			var oldUrl = $('a.whatsapp_link').attr("href");
			var newUrl = oldUrl.replace("https://web", "https://api"); // Create
			$('a.whatsapp_link').attr("href", newUrl);
		}
	</script>
@endpush