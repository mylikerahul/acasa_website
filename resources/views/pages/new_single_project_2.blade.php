@extends("app") 
@section('head_title', stripslashes($projects->seo_title)) 
@section('head_description', substr(strip_tags($projects->meta_description),0,200)) 
@section('head_url', Request::url()) 
<?php
$url = config('app.url');
$url .= (!empty($projects->state_id))? strtolower(get_city_data($projects->state_id)->name).'/' : '';
$url .= (!empty($projects->city_id))? strtolower(get_community_data($projects->city_id)->name).'/' : '';
$url .= (!empty($projects->project_slug))? strtolower($projects->project_slug) : '';
?>
@section('canonical_url', $url)
@section("content")
<link rel="stylesheet" href="{{ URL::asset('public/assets/css/magnific-popup.css') }}">
<?php
    $desc_len = 0;
    $location = \App\Models\Property_locations::where(['property_id'=> $projects->id, 'type'=>'project'])->first();
    $faci = \App\Models\Facilities::where(['property_id'=> $projects->id, 'type'=>'project'])->first();
    $units = \App\Models\Units::where('module_id', $projects->id)->where('module_type', 'project')->whereNull('listing_ids')->get();
    $sub_props = \App\Models\Units::where('module_id', $projects->id)->where('module_type', 'project')->whereNotNull('listing_ids')->first();
    $pricing = \App\Models\Propertiesprices::where(['property_id'=> $projects->id, 'type'=>'project'])->first();
?>
@if((!empty($location->longitude)) && (!empty($location->latitude)))
    <script async defer>
    function initMap(){
      const pyrmont = {lat:<?php echo $location->latitude; ?>,lng:<?php echo $location->longitude;?>};
      const map = new google.maps.Map(document.getElementById("map"), {
        center: pyrmont,
        zoom: 18,
      });
      ///////////////
      // Create the places service.
      const service = new google.maps.places.PlacesService(map);
      let getNextPage;
      const moreButton = document.getElementById("more");
      moreButton.onclick = function () {
        moreButton.disabled = true;
    
        if (getNextPage) {
          getNextPage();
        }
      };
      // Perform a nearby search.
      service.nearbySearch(
        { location: pyrmont, radius: 500, type: "store" },
        (results, status, pagination) => {
          if (status !== "OK" || !results) return;
          addPlaces(results, map);
          moreButton.disabled = !pagination || !pagination.hasNextPage;
    
          if (pagination && pagination.hasNextPage) {
            getNextPage = () => {
              // Note: nextPage will call the same handler function as the initial call
              pagination.nextPage();
            };
          }
        }
      );
    }
    function addPlaces(places, map) {
      const placesList = document.getElementById("places");
      for (const place of places) {
        if (place.geometry && place.geometry.location) {
          const image = {
            url: place.icon,
            size: new google.maps.Size(71, 71),
            origin: new google.maps.Point(0, 0),
            anchor: new google.maps.Point(17, 34),
            scaledSize: new google.maps.Size(25, 25),
          };
          new google.maps.Marker({
            map,
            icon: image,
            title: place.name,
            position: place.geometry.location,
          });
          const li = document.createElement("li");
          li.textContent = place.name;
          placesList.appendChild(li);
          li.addEventListener("click", () => {
            map.setCenter(place.geometry.location);
          });
        }
      }
    }
    </script>
@endif
<style>
.form-control{font-size: 14px;line-height: 24px;}
html,body{height:100%;margin:0;padding:0}#map{float:left;min-height:550px;height:100%;width:80%}
#sidebar{float:left;padding:0;max-width:20%;min-width:20%;height:550px;box-sizing:border-box}
#sidebar ul{list-style-type:none;padding:0;overflow:scroll;margin:0;min-height:488px;max-height:488px;overflow-x:hidden}
.map_load_place{width:100%;font-size:14px;background:#000;color:#fff;border:0;padding:8px}
#sidebar li{background-color:#f1f1f1;padding:8px;text-overflow:ellipsis;white-space:nowrap;overflow:hidden;font-size:14px;
cursor:pointer}#sidebar li:nth-child(odd){background-color:#fcfcfc}.inside_project{border-bottom:0;z-index:1;padding:20px;position:absolute;right:0}
.pt-40{padding-top:40px;}
.project_heading{font-size: 35px;}
.section1-sp{background-color: #fff;}
.section1-sp .enquiry-box{padding-left:40px; padding-bottom:15px; padding-right:74px;float:left;}
.project_heading{font-size: 32px;line-height: 38px;color: #161616;padding-top: 20px !important;}
.bold{font-weight: 600;font-size:20px;line-height: 30px;color: #333333;}
.proj-note{ont-weight: 400;font-size: 16px;line-height: 24px; margin:0; padding:0;color: #666666;}
.compare-label{margin-left: 8px;color: black;width: 122px;height: 35px;background-color: white;padding: 5px 16px;float: right;border-radius: 22px;box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.2);}
.card-header{background-color: unset;}
.form-check-input[type="checkbox"] {border-radius: 100%;}
.border-0{padding-left: 0;}
.pt-8{padding-top:8px !important;}
.pb-8{padding-bottom:8px !important;}
</style>
<?php
$listing_type = (!empty($projects->listing_type))? $projects->listing_type : '';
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
if(!empty($projects->created_at)){
    $c_date =  date("y", strtotime($projects->created_at));
    $project_type = $project_type.''.$c_date;	
	$listing_type = (!empty($projects->listing_type))? $projects->listing_type : '';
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
	if(!empty($projects->created_at)){
		$c_date =  date("y", strtotime($projects->created_at));
		$project_type = $project_type.''.$c_date;
	}
                        
}
/*
?>
<div class="container pl-0 pr-0">
    <nav aria-label="breadcrumb" id="breadcrumb-part">
	  <ol class="breadcrumb">
	    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
	    <li class="breadcrumb-item"><a href="{{url('/new-projects-in-dubai')}}">List of Project</a></li>
	    <li class="breadcrumb-item active" aria-current="page">
		
		<?php 
		*/
		$project_name = '';
			if(!empty($projects->sub_community_id)){
				$gpd = get_project_data($projects->sub_community_id);
				$project_name= (!empty($gpd->name))? $gpd->name : '';
			}else if(!empty($projects->BuildingName)){
				$project_name = $projects->BuildingName;
			}
			$project_name = ($project_name != '')? $project_name : $projects->ProjectName;
		/*
		?>{{$project_name}}</li>
	  </ol>
	</nav>
</div> 
*/ ?>
<div class="pt-40 pl-0 pr-0">
	<div class="row section1-sp" style="position: relative;">
		<div class="col-12 col-sm-7 col-md-7 col-xl-7 col-xxl-7 p-0">
			<?php
				$comp_item = session_project();
			?>
			<div class="card border-0" style="width: 100%;">
				<div class="card-header inside_project">
					<a target="_blank" href="<?php 
					if(!empty($projects->whatsapp_url)){ echo $projects->whatsapp_url; }else{echo 'https://wa.link/0n1b2p';} 
					?>" class="link"><img src="{{url('/public/assets/icon-whatsapp.png')}}" alt="whatsapp" /></a>
					<?php
						$cl = '';
						$uid = (!empty(Auth::user()->id))? Auth::user()->id : 0;
						$pp_id = (!empty($projects->id))? $projects->id : 0;
						if($uid !=0){
							$like = \App\Models\SavedProperty::where(['type'=>'project', 'user_id'=>$uid ])->where('property_id', $pp_id)->first();
							$lpid = (!empty($like->property_id))? $like->property_id : 0;
							if($lpid == $pp_id){
								$cl = 'clicked';
							}
						}
					?>
					<a href="#video" class="link"><img src="{{url('/public/assets/icon-video.png')}}" alt="Project Video" /></a>
					<a class="link" class="fa text-white hart-icon {{$cl}} {{($cl == 'clicked')? 'fa-heart' : 'fa-heart-o'}}" id="fav_icon2_{{$pp_id}}" onclick="add_to_favorite('{{$pp_id}}','{{$uid}}', 'property')"  aria-hidden="true">
						<img src="{{url('/public/assets/icon-hart.png')}}" alt="Likeed" />
					</a>
					<label class="compare-label">
					  <input {{(in_array($projects->id, $comp_item))? 'checked="checked"':''}} type="checkbox" class="form-check-input" id="pro_{{ (!empty($projects->id))? $projects->id : 0}}" onclick="add_to_compair({{ (!empty($projects->id))? $projects->id : 0}}, 'project')"> <label style="color: black;">Compare</label>
					</label>
				</div>
				<?php
					$g_ids = (!empty($projects->gallery_media_ids))? $projects->gallery_media_ids : '';
					$gallery = array();
					if (strpos($g_ids, ',') !== false) {
						$gallery = explode(",",$g_ids);
					}else{
					   $gallery[] = $g_ids; 
					}
					$gallerys = \App\Models\Media::whereIn('id',$gallery)->orderBy('media_order')->get();
					$gallerys_f = \App\Models\Media::whereIn('id',$gallery)->where('featured', 1)->first();
					if(!empty($gallerys_f->path)){
						$md_path = public_path().'/upload/media/thumbnail/'.$gallerys_f->path;
						if(file_exists($md_path)){
							$src = url('/public/upload/media/thumbnail/'.$gallerys_f->path);
						}
					}
					$pg = 1;
					$items ='';
				?>
				<a href="#" class="open_media">
					 @if(!$gallerys->isEmpty())
						@foreach($gallerys as $gallery_img)
						<?php
						if(file_exists(public_path().'/upload/media/'.$gallery_img->path)){
							$items .= "{src: '".url('/public/upload/media/'.$gallery_img->path)."'},"; 
						}
						?>
						@endforeach
						@if(!empty($src))
						<img class="img-responsive" style="min-height:600px;" alt="{{$project_name}}" src="{{$src}}" />
						@section('head_image',$src)
						@else
						<img class="img-responsive" style="min-height:600px;" src="{{ URL::asset('public/upload/gallery/default_property.gif') }}" />
						@endif
					@else
						<img class="img-responsive" style="min-height:600px;" src="{{ URL::asset('public/upload/gallery/default_property.gif') }}" />
					@endif
				</a>
				<div class="card-body card-body-abs w-100">
						<?php 
						$count_g = count($gallerys); 
						if($count_g > 0){
						?>
						
						<button class="btn btn-black-trans open_media">{{$count_g}} More Images</button>
						<?php } ?>
						<div class="pull-right">
							<a href="https://www.facebook.com/sharer/sharer.php?u={{$url}}" target="_blank" class="btn btn-black-trans-border btn-share"><i class="fa fa-paper-plane text-white"></i> Share</a>
						</div>
					</div>
			</div>
		</div>
		<div class="col-12 col-sm-5 col-md-5 col-xl-5 col-xxl-5">
			<div class="enquiry-box" id="enq_error">
			<h1 class="project_heading">{{$project_name}}</h1>
			<!--<strong class="bold">Request for info of your favourite property</strong>
			<p class="proj-note">Please fill in all the fields marked with <span style="color:#D09125">*</span></p>-->
			@if ($errors->any())
				<div class="alert alert-danger">
					<ul>
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif
			{!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'id'=>'agent_contact_form')) !!}
			<input type="hidden" name="property_id" value="{{(!empty($projects->id))? $projects->id:''}}">
			<input type="hidden" name="agent_id" value="{{(!empty($projects->agent_id))? $projects->agent_id : ''}}">
			<input type="hidden" name="item_type" value="project">
			<input type="hidden" name="type" value="request_info">
			<div class="form-control border-0">
				<label>Name <span style="color:#D09125;">*</span></label>
				<input type="text" class="form-control" name="name"> 
			</div>
			<div class="form-control border-0">
				<label>Phone Number <span style="color:#D09125;">*</span></label>
				<input type="text" class="form-control" id="phone1" name="phone" style="margin-bottom: 10px !important;">
			</div>
			<div class="form-control border-0">
				<label>Email address<span style="color:#D09125;">*</span></label>
				<input type="email" class="form-control" name="email"> 
			</div>
			
			<div class="form-control border-0">
				<label>Your Message <span style="color:#D09125;">*</span></label>
				<textarea class="form-control" id="message" name="message" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height:60px;"></textarea>
			</div>
			<div class="form-control border-0">
			<div class="form-check pb-20">
				<input type="checkbox" class="form-check-input" name="term" checked value="1" id="agreed" required>
				<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="text-black">Terms & Conditions</a> and <a href="{{url('/privacy-policy')}}" class="text-black">Privacy Policy</a></label>
			</div>
			</div>
			<div class="form-control border-0">
				<button type="submit" class="btn black-btn mw-full pull-right">Request for Info</button>
			</div>
		{!! Form::close() !!}
		</div>
		</div>
	</div>

<div class="container p-0">
    <div class="section2-sp mp-20 project-desc">
	    <div class="row">
		<div class="col-5 p-0">
			<p>KEY DETAILS <img class="lazyload" data-src="https://www.luxiador.com/public/assets/line.png"></p>
		</div>
	</div>
	    <div class="row sec2-sp-first pt-40 mp-0">
		<div class="col-xl-6 col-md-6 col-xxl-6 col-sm-12 col-xs-12 pl-0">
			<label class="label fs-30">Location:</label> 
			<p><strong class="fs-30">{{ (!empty($projects->community_id))? get_sub_community_data($projects->community_id)->name.',' : ''}} 
				{{ (!empty($projects->city_id))? get_community_data($projects->city_id)->name.',' : ''}} 
				{{ (!empty($projects->state_id))? get_city_data($projects->state_id)->name : ''}}</strong></p>
			
			<label class="label fs-30">Price From:</label> 
			<p><strong class="fs-30"><?php $ask_price = (!empty($projects->askprice))? $projects->askprice : ''; ?>
    	            @if($ask_price == 'yes') 
						        {{($projects->askprice == 'yes')? 'Ask For Price' : '' }} 
				    @else
				    <?php $curr_id = (!empty($projects->currency_id))? get_currency_id($projects->currency_id) : ''; ?>
				    {{(!empty($curr_id->code))? $curr_id->code : ''}} {{ (!empty($projects->price))? number_format($projects->price) : ''}} @if(!empty($projects->price_end)) To <?php $curr_id = (!empty($projects->currency_id))? get_currency_id($projects->currency_id) : ''; ?>
				    {{(!empty($curr_id->code))? $curr_id->code : ''}} {{ (!empty($projects->price_end))? $projects->price_end : ''}}  @endif
				    @endif</strong></p>
			
			<label class="label fs-30">Bedrooms:</label> 
			<p><strong class="fs-30">From <?php echo bedroom($projects->bedroom, 0); ?></strong></p>
			
			<label class="label fs-30">Built up area:</label> 
			<p><strong class="fs-30">From <?php 
					    if(!empty($projects->area_size)){ $projects->area_size = $projects->area_size; }else{ $projects->area_size = 2; }
					    $asize_id = get_area_size_id($projects->area_size); ?>
						{{ $projects->area}} {{(!empty($asize_id->name))? $asize_id->name : '' }} @if(!empty($projects->area_end)) To {{ $projects->area_end}} {{(!empty($asize_id->name))? $asize_id->name : '' }} @endif</strong></p>
		</div>
		<div class="col-xl-6 col-md-6 col-xxl-6 col-sm-12 col-xs-12 p-0">
			<label class="label fs-30">Unit type:</label>
			<p><strong class="fs-30">
			<?php $unit = array();
			if(!empty($location->apartment)){ $unit[] = str_replace(',', ', ', $location->apartment); }
			if(!empty($location->villa)){ $unit[] = str_replace(',', ', ',$location->villa);}
			if(!empty($location->user_commercial)){ $unit[] = str_replace(',', ', ',$location->user_commercial);}
			if(!empty($location->land)){ $unit[] = str_replace(',', ', ',$location->land); }
			if(!empty($unit)){
				$i=1;
				$il = count($unit);
				$ut = '';
				foreach($unit as $u){
					$ut .= (!empty($u))? $u : '';
					$ut .= ($il > $i)? ', ': '';
					$i++;
				}
				echo $ut;
			}
			
			?>
			</strong></p>
			
			@if(!empty($location->floor_number))
			<label class="label fs-30">Number of Floors:</label> 
			<p><strong class="fs-30">{{$location->floor_number}}</strong></p>
            @endif
			    <?php
			    $ltype ='';
			    if(!empty($projects->listing_type)){
			        if($projects->listing_type =='Rental'){
			            $ltype = 'For Rent';
			        }
			        if($projects->listing_type =='Resale'){
			            $ltype = 'For Sale';
			        }
			        if($projects->listing_type =='Off plan'){
			            $ltype = 'New Development';
			        }
			    } 
                $occ = (!empty($projects->occupancy))? ucwords($projects->occupancy) : ''; 
                $val = '';
                ?>
			    @if($ltype != 'For Sale')
                    @if($occ != 'Ready To Move')
                       <?php $val .= $occ.' '; ?>
                    @endif
                    @if(!empty($projects->qc))
                        <?php ($projects->qc !='Select')? $val .=$projects->qc. ' ' : ''; ?>
                    @endif
                    <?php 
                        $c_date = (!empty($projects->completion_date))? $projects->completion_date : '';
                        $v_date = (!empty($projects->vacating_date))? $projects->vacating_date : '';
                    ?>
                    @if($ltype == 'For Rent')
                        <?php $val .=$v_date.' '; ?>
                    @endif
                    @if($ltype == 'New Development')
                        <?php $val .=$c_date.' '; ?>
                    @endif
                @endif
                @if(@$val != '' && @$val != ' ')
                    <label class="label fs-30">Completion Date:</label> 
			        <p><strong class="fs-30">{{@$val}} </strong></p>
			    @endif
				<label class="label fs-30">Refrence No:</label> 
				<p><strong class="fs-30">{{$project_type}}{{$projects->id}}</strong></p>
		</div>
	</div>
    </div>
    <div class="clearfix"></div>
	<center class="mp-20">
	    <div class="btn-group btn-group-m mw-full">
	        <button class="btn black-btn mw-full" data-bs-toggle="modal" data-bs-target="#request_info_inquire_now">Request more info</button>
	        <button class="btn blank-btn ml-15 mml-0 mw-full mmt-15" data-bs-toggle="modal" data-bs-target="#schedule_tour">Schedule a tour</button>
        </div>
    </center>
                    @if(Session::has('tour_smg'))
                    <div class="alert alert-success mt-20 col-8">
                    {{ Session::get('tour_smg') }}
                    </div>
                    @endif
    	        <!-- Modal -->
                <div class="modal fade" id="schedule_tour" tabindex="-1" aria-labelledby="schedule_tour" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header border-0">
                        <p class="modal-title" id="exampleModalLabel"><div class="step_1">Schedule a tour</div><div id="step_1_back" style="display:none"><i style="cursor:pointer;" class="fa fa-arrow-left" aria-hidden="true"></i></div></p>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      {!! Form::open(array('url'=>'save_tour','method'=>'POST', 'id'=>'send_tour')) !!}
                        
                        <input type="hidden" name="project_name" value="{{$project_name}}" />
                        <input type="hidden" name="refrence" value="{{$project_type}}{{$projects->id}}" />
                        <input type="hidden" name="location" value="{{(!empty($projects->community_id))? get_sub_community_data($projects->community_id)->name.',' : ''}} 
                        {{ (!empty($projects->city_id))? get_community_data($projects->city_id)->name.',' : ''}} 
                        {{ (!empty($projects->state_id))? get_city_data($projects->state_id)->name : ''}}" />
                        <input type="hidden" name="property_id" value="{{(!empty($projects->id))? $projects->id:''}}" />
                        <input type="hidden" name="agent_id" value="{{(!empty($projects->agent_id))? $projects->agent_id : ''}}" />

                        <div class="modal-body">
                            <div class="row" id="step_1">
                            <div class="col" style="border-right: 1px solid #999;">
                                <div class="mb-3 form-check">
                                    <input type="radio" checked="checked" name="schedule_tour" value="video" class="form-check-input" />
                                    <img class="lazyload" data-src="{{ URL::asset('public/assets/Vector.png') }}" />
                                </div>
                                <strong class="w-100 block">Live Video Chat</strong>
                                <p>Visit the home, private tour with one of our tour Assistants</p>
                            </div>
                            <div class="col">
                                <div class="mb-3 form-check">
                                    <input type="radio" name="schedule_tour" class="form-check-input" value="personal" />
                                    <img class="lazyload" data-src="{{ URL::asset('public/assets/clipart674593.png') }}" />
                                </div>
                                <strong class="w-100 block">In Person</strong>
                                <p>Take a live video tour of this home from your phone or desktop</p>
                            </div>
                        </div>
                            <div class="row" id="step_2" style="display:none;">
                            
                            <div class="col">
                                <strong class="w-100 block">Enter your Details</strong>
                                <p>Enter your correct details so that we can contact you.</p>
                                <div class="row">
                                    <div class="col p-0">
                                        <div class="search-fields">
                                            <label>First Name</label>
                                            <input type="text" name="first_name" id="first_name" />
                                        </div>
                                    </div>
                                    <div class="col pr-0">
                                        <div class="search-fields">
                                            <label>Last Name</label>
                                            <input type="text" name="last_name" id="last_name" />
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col pl-0">
                                        <div class="search-fields">
                                            <label>Email address</label>
                                            <input type="email" name="email" id="email" />
                                        </div>
                                    </div>
                                    <div class="col p-0">
                                        <div class="search-fields">
                                            <label>Phone Number</label>
                                            <input type="text" name="phone" id="phone2" />
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col p-0">
                                        <div class="search-fields">
                                            <label>What Time (GST)</label>
                                            <?php $date = new DateTime('+1 day'); $dt= $date->format('Y-m-d\T').'08:00:00'; ?>
                                            <input type="datetime-local" name="time" value="{{$dt}}" />
                                        </div>
                                    </div>
                                    <div class="col pr-0" id="contact_mode">
                                        <div class="search-fields">
                                            <label>Mode of Contact</label>
                                            <select name="contact_type" class="form-select">
                                                <option value="Google Meet">Google Meet</option>
                                                <option value="Zoom Call">Zoom Call</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                      <div class="modal-footer border-0">
                        <button type="button" class="btn btn-primary w-100" id="step_tour" style="background:#000;">Continue</button>
                        <button type="submit" class="btn btn-primary w-100" id="save_ture_request" style="background:#000;display:none;">Send</button>
                      </div>
                      {!! Form::close() !!}
                    </div>
                  </div>
                </div>
	
	<!-- Modal -->
	@if(Session::has('success_sent'))
	<button style="display:none" id="on_success" data-bs-toggle="modal" data-bs-target="#on_success_modal">On Success</button>
	<div class="modal fade" id="on_success_modal" tabindex="-1" aria-labelledby="schedule_tour" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                    <div class="modal-title">{{ Session::get('scuccess_enq_header') }}</div>
                </div>
                <div class="modal-body">
                    <div class="row p-0">
                        <div class="col-10">
                            <?php echo Session::get('scuccess_enq_content'); ?>
                            <div class="text-right pull-right">
                                <button class="btn btn-outline pull-left" data-bs-dismiss="modal" aria-label="Close">{{ Session::get('scuccess_enq_footer') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	@endif
    <div class="modal fade" id="request_info_inquire_now" tabindex="-1" aria-labelledby="request_info_inquire_now" aria-hidden="true">
        <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
          <h4 class="modal-title">Request For More Information </h4>
        </div>
        {!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'id'=>'agent_contact_form1')) !!}
			<div class="modal-body">
				<div class="details-list border-0">
					<ul class="list p-0 style-0">
					<li><span>Project Name :</span>{{$project_name}}</li>
					<li><span>refrence # :</span> {{$project_type}}{{$projects->id}}</li>
					<li><span>Location :</span> {{ (!empty($projects->community_id))? get_sub_community_data($projects->community_id)->name.',' : ''}} 
					{{ (!empty($projects->city_id))? get_community_data($projects->city_id)->name.',' : ''}} 
					{{ (!empty($projects->state_id))? get_city_data($projects->state_id)->name : ''}}</li>
					<li><span>Price :</span> <?php $ask_price = (!empty($projects->askprice))? $projects->askprice : ''; ?>
						@if($ask_price == 'yes') 
									{{($projects->askprice == 'yes')? 'Ask For Price' : '' }} 
						@else
						<?php $curr_id = (!empty($projects->currency_id))? get_currency_id($projects->currency_id) : ''; ?>
						{{(!empty($curr_id->code))? $curr_id->code : ''}} {{ (!empty($projects->price))? $projects->price : ''}} @if(!empty($projects->price_end)) To <?php $curr_id = (!empty($projects->currency_id))? get_currency_id($projects->currency_id) : ''; ?>
						{{(!empty($curr_id->code))? $curr_id->code : ''}} {{ (!empty($projects->price_end))? $projects->price_end : ''}}  @endif
						@endif</li>
					</ul>
			   </div>
				<input type="hidden" name="property_id" value="{{(!empty($projects->id))? $projects->id:''}}">
				<input type="hidden" name="agent_id" value="{{(!empty($projects->agent_id))? $projects->agent_id : ''}}">
				<input type="hidden" name="item_type" value="project">
				<input type="hidden" name="type" value="request_info">
				<div class="form-control border-0">
				<input type="text" class="form-control" placeholder="Name *" name="name"> 
				@if ($errors->has('name'))
					<span style="color:#fb0303">
						{{ $errors->first('name') }}
					</span> 
				@endif
				</div>
				<div class="form-control border-0">
				<input type="email" class="form-control" placeholder="Email *" name="email"> 
				@if ($errors->has('email'))
					<span style="color:#fb0303">
						{{ $errors->first('email') }}
					</span> 
				@endif
				</div>
				<div class="form-control border-0">
				<input type="text" class="form-control" id="phone" name="phone" placeholder="Phone" style="margin-bottom: 10px !important;">
				</div>
				<div class="form-control border-0">
				<textarea class="form-control" id="message1" name="message" placeholder="Your Message *" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height: 100px;"></textarea>
				@if ($errors->has('message'))
					<span style="color:#fb0303">
						{{ $errors->first('message') }}
					</span>
					<br> 
				@endif
				</div>
			</div>
			<div class="modal-footer">
            <button type="submit" class="btn bg-black text-white pull-right pt-8 pb-8">Submit <i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
          <button type="button" class="btn btn-outline" data-bs-dismiss="modal" aria-label="Close">Close</button>
        </div>
        {!! Form::close() !!}
      </div>
    </div>
    </div>
    <!-- Modal -->
	<div class="clearfix"></div>
    <div class="section3-sp pl-0 pr-0 mp-0">
        <div class="accordion mp-20" id="accordion_pro">
          
          <div class="accordion-item">
            <h3 class="accordion-header" id="features_heading">
              <button class="accordion-button collapsed pl-0 pr-0" type="button" data-bs-toggle="collapse" data-bs-target="#features_accor" aria-expanded="false" aria-controls="features_accor">
                Features
              </button>
            </h3>
            <div id="features_accor" class="accordion-collapse collapse" aria-labelledby="features_heading" data-bs-parent="#accordion_pro">
              <div class="accordion-body">
                <lable class="label w-100">Lifestyle:</lable> 
                <p>
                <?php 
                    $ls_ids = (!empty($location->lifestyle_id))? $location->lifestyle_id : '';
                    $life_styles = array();
                    if (strpos($ls_ids, ',') !== false) {
                        $life_styles = explode(",",$ls_ids);
                    }else{
                       $life_styles[] = $ls_ids; 
                    }
                    $l=1;
                    foreach(array_filter($life_styles) as $life){
                        $ln =  (!empty(get_lifestyle_id($life)->name))? get_lifestyle_id($life)->name : '';
                        if($ln != ''){
                            if($l > 1){ echo ', ';}
                            echo $ln;
                        }
                        $l++;
                    }
                ?>
                </p>
                <lable class="label w-100">Amenities:</lable> 
                <p>
    		        @if(@$faci->kitchen_open_plan == 'yes') {{'Open Plan Kitchen'}}, @endif
    		        @if(@$faci->kitchen_closed == 'yes'){{'Closed Kitchen'}}, @endif
    		        @if(@$faci->back_kitchen == 'yes'){{'Back Kitchen'}}, @endif
    		        @if(@$faci->dry_pantry == 'yes'){{'Dry pantry'}}, @endif
    		        @if(@$faci->maid_quarters == 'yes'){{($faci->maid_quarters_qty > 1)? $faci->maid_quarters_qty.' Maid Rooms': 'Maid Room'}}, @endif
    		        @if(@$faci->driver_quarters == 'yes'){{'Drivers Room'}}, @endif
    				@if(@$faci->storage_room == 'yes'){{($faci->storage_room_qty > 1)? $faci->storage_room_qty.' Storage Rooms' : 'Storage Room'}}, @endif
    		        @if(@$faci->laundry_room == 'yes'){{'Laundry Room'}}, @endif
    		        @if(@$faci->study_room == 'yes'){{($faci->study_room_qty >1)? $faci->study_room_qty.' Study Rooms' : 'Study Room'}}, @endif
    		        @if(@$faci->games_room == 'yes'){{'Games Room'}}, @endif
    		        @if(@$faci->library == 'yes'){{'Library'}}, @endif
    		        @if(@$faci->cinema_room == 'yes'){{'Cinema Room'}}, @endif
    		        @if(@$faci->landing_area == 'yes'){{'Landing Area'}}, @endif
    		        @if(@$faci->wine_cellar == 'yes'){{'Wine Cellar'}}, @endif
    		        @if(@$faci->terraces == 'yes'){{'Terraces'}}, @endif
    		        @if(@$faci->balconies == 'yes'){{($faci->balconies_qty > 1)? $faci->balconies_qty.' Balconies': 'Balconie'}}, @endif
    		        @if(@$faci->basement == 'yes'){{'Basement'}}, @endif
    		        @if(@$faci->furnished == 'yes'){{'Furnished & Unfurnished Options available'}}, @endif
    		        @if(@$faci->built_in_wardrobes == 'yes'){{($faci->built_in_wardrobes_qty > 1)? $faci->built_in_wardrobes_qty.' Built-in wardrobes': 'Built-in wardrobe'}}, @endif
    			    @if(@$faci->walk_in_closets == 'yes'){{'Walk in closets'}}, @endif
    			    @if(@$faci->smart_home_technology == 'yes'){{'Smart home technology'}}, @endif
    			    @if((!empty($faci->equipped_kitchen)) || (!empty($faci->equipped_kitchen_stove)) || (!empty($faci->equipped_kitchen_fridge)) || (!empty($faci->equipped_kitchen_dish_washer)))
    			    Kitchen Equipment {{(!empty($faci->equipped_kitchen))? str_replace(',',', ',$faci->equipped_kitchen) : '' }}, 
    			    @endif
    			    @if((!empty($faci->kitchen_Countertops_tile)) || (!empty($faci->kitchen_Countertops_wood)) || (!empty($faci->kitchen_Countertops_cement)) || (!empty($faci->kitchen_Countertops_marble)) || (!empty($faci->kitchen_Countertops_composite)))
    			    Kitchen Countertops {{(!empty($faci->kitchen_Countertops_tile))? $faci->kitchen_Countertops_tile : '' }}, 
    			    @endif
    			    @if((!empty($faci->flooring_tile)) || (!empty($faci->flooring_wood)) || (!empty($faci->flooring_carpet)) || (!empty($faci->flooring_stone)))
    			    Flooring {{(!empty($faci->flooring_tile))? $faci->flooring_tile : '' }}, 
    			    @endif
    		        @if(@$faci->equipped_laundry == 'yes'){{'Equipped Laundry'}}, @endif
    		        @if(@$faci->reception_service == 'yes'){{'Reception Service'}}, @endif
    		        @if(@$faci->concierge_service == 'yes'){{'Concierge Service'}}, @endif
    		        @if(@$faci->valet_parking == 'yes'){{'Valet parking'}}, @endif
    			    @if((!empty($faci->swimming_pool)) || (!empty($faci->swimming_pool_private)) || (!empty($faci->swimming_pool_communal)) || (!empty($faci->swimming_pool_overflow)) || (!empty($faci->swimming_pool_heated)) || (!empty($faci->swimming_pool_infinity)) || (!empty($faci->swimming_pool_cooled)) || (!empty($faci->swimming_pool_standard)) || (!empty($faci->swimming_pool_both)))
    			    Swimming Pool
    			        {{(!empty($faci->swimming_pool_private))? ' Private ' : '' }}
    			        {{(!empty($faci->swimming_pool_communal))? 'Communal ' : '' }}
    			        {{(!empty($faci->swimming_pool_overflow))? 'Overflow ' : '' }}
    			        {{(!empty($faci->swimming_pool_heated))? 'Temperature Control ' : '' }}
    			        {{(!empty($faci->swimming_pool_infinity))? 'Infinity ' : '' }}
    			        {{(!empty($faci->swimming_pool_cooled))? 'Cooled ' : '' }}
    			        {{(!empty($faci->swimming_pool_standard))? 'Standard ' : '' }}
    			        {{(!empty($faci->swimming_pool_both))? 'Both' : '' }}
    			        , 
    			    @endif
    		        @if(@$faci->Jacuzzi == 'yes'){{'Jacuzzi'}}, @endif
    		        @if(@$faci->steam_room == 'yes'){{'Steam Room'}}, @endif
    		        @if(@$faci->sauna == 'yes'){{'Sauna'}}, @endif
    			    @if(@$faci->Gymnasium == 'yes')
        			    @if((!empty($faci->Gymnasium)) || (!empty($faci->gymnasium_private)) || (!empty($faci->gymnasium_communal)) || (!empty($faci->gymnasium_both)))
        			        Gymnasium 
        			        {{(!empty($faci->gymnasium_private))? ' Private' : '' }}
        			        {{(!empty($faci->gymnasium_communal))? ' Communal' : '' }}
        			        {{(!empty($faci->gymnasium_both))? ' Both' : '' }}
        			        , 
        			    @endif
    			    @endif
    		        @if(@$faci->tennis_court == 'yes'){{'Tennis Court'}}, @endif
    		        @if(@$faci->squash_court == 'yes'){{'Squash Court'}}, @endif
                    @if(@$faci->basketball_court == 'yes')Basketball Court, @endif
                    @if(@$faci->golf_course== 'yes'){{'Golf Course'}}, @endif
                    @if(@$faci->bbo == 'yes'){{'BBQ'}}, @endif
                    @if(@$faci->private_elevator == 'yes'){{'Private Elevator'}}, @endif
                    @if(@$faci->child_play_area == 'yes'){{'Children Play Area'}}, @endif
                    @if(@$faci->allocated_parking == 'yes'){{($faci->allocated_parking > 1)? $faci->allocated_parking.' Allocated Parkings': 'Allocated Parking'}}, @endif
    				@if(!empty($faci->add_any_additional_amenties))
    		        <?php
                    $any_amenties = $faci->add_any_additional_amenties;
                    $anyamenties = array();
                    if (strpos($any_amenties, ',') !== false) {
                        $anyamenties = explode(",",$any_amenties);
                    }else if(strpos($any_amenties, "\n") !== FALSE){
                        $anyamenties = explode("\n",$any_amenties);
                    }else{
                        $anyamenties[] = $any_amenties;
                    }
                    ?>
                    @foreach($anyamenties as $aaf)
    			        {{$aaf}}, 
    			    @endforeach
    			    @endif
                </p>
              </div>
            </div>
          </div>
              @if($projects->listing_type =='Off plan')
    		    @if(!empty($pricing->payment_plan_ids))
    			    @php
                        $p_ids = (!empty($pricing->payment_plan_ids))? $pricing->payment_plan_ids : '';
                        $pplans = array();
                        if (strpos($p_ids, ',') !== false) {
                            $pplans = explode(",",$p_ids);
                        }else{
                           $pplans[] = $p_ids; 
                        }
        			    $property_plans = \App\Models\Payment_plan::whereIn('id',$pplans)->orderby('id', 'ASC')->get(); 
    			    @endphp
    			    @if(count($property_plans)>0)
                      <div class="accordion-item">
                        <p class="accordion-header" id="payment_plan">
                          <button class="accordion-button collapsed pl-0 pr-0" type="button" data-bs-toggle="collapse" data-bs-target="#payment_accor" aria-expanded="false" aria-controls="payment_accor">
                            Payment Plans
                          </button>
					</p>
                        <div id="payment_accor" class="accordion-collapse collapse" aria-labelledby="payment_plan" data-bs-parent="#accordion_pro">
                          <div class="accordion-body">
                            <div class="plan_container">
                        	    <ul>
                    				        @foreach($property_plans as $plan)
                    				        @if(!empty($plan->name))
                                            <li>
                                                <p>{{ $plan->name}} </p>
                                                @if(!empty($plan->percentage))
                                                <h2>{{ $plan->percentage}}%</h2>
                                                @endif
                                                <p>On sigining Reservation Contract</p>
                                            </li>
                    						@endif
                    				        @endforeach
                        				</ul>
                                <div class="clearfix"></div>
                            </div>
                          </div>
                        </div>
                      </div>
                    @endif
            	@endif
        	@endif
          <div class="accordion-item" id="map_container">
            <p class="accordion-header" id="map_accor">
              <button class="accordion-button collapsed pl-0 pr-0" type="button" data-bs-toggle="collapse" data-bs-target="#map_accord" aria-expanded="false" aria-controls="map_accord">
                Map
              </button>
					</p>
            <div id="map_accord" class="accordion-collapse collapse" aria-labelledby="map_accor" data-bs-parent="#accordion_pro">
              <div class="accordion-body">
                @if((!empty($location->longitude)) && (!empty($location->latitude)))
        				<div class="location-section w-100 block pb-40" style="overflow: hidden;">
        				    <div id="sidebar">
                                <h5 style="margin:0; padding-bottom:10px;">Near By Places</h5>
                                <ul id="places"></ul>
                                <button class="map_load_place" id="more">Load More</button>
                            </div>
                            <div id="map"></div>                 
        				</div>
    				@endif
    				<div class="clearfix"></div>
              </div>
            </div>
          </div>
          <?php 
          $g_ids = (!empty($projects->floor_media_ids))? $projects->floor_media_ids : '';  ?>
          @if($g_ids !='')
            <div class="accordion-item">
            <p class="accordion-header" id="floor_plan">
              <button class="accordion-button collapsed pl-0 pr-0" type="button" data-bs-toggle="collapse" data-bs-target="#floor_accor" aria-expanded="false" aria-controls="floor_accor">
                Floor Plans
              </button>
					</p>
            <div id="floor_accor" class="accordion-collapse collapse" aria-labelledby="floor_plan" data-bs-parent="#accordion_pro">
              <div class="accordion-body text-center">
                  <!--<img class="lazyload" data-src="{{ URL::asset('public/assets/Screenshot 2021-10-12 at 1.11 1.png') }}" />-->
                  <?php
                    $gallery = array();
                    if (strpos($g_ids, ',') !== false) {
                        $gallery = explode(",",$g_ids);
                    }else{
                       $gallery[] = $g_ids; 
                    }
                    $gallerys = \App\Models\Media::whereIn('id',$gallery)->orderBy('media_order')->get();
                    $pg = 1;
                ?>
                @if(!$gallerys->isEmpty())
                <div class="row">
                    @foreach($gallerys as $gallery_img) 
                        <div class="col-4">
                            <a class="image-popup-vertical-fit" href="{{ url('/')}}/public/upload/media/{{ $gallery_img->path}}">
                                <img style="max-height:250px" class="img-responsive lazyload" data-src="{{ url('/')}}/public/upload/media/{{ $gallery_img->path}}" />
                            </a>
                        </div>
                    @endforeach
                </div>
                @endif
              </div>
            </div>
          </div>
          @endif
          <div class="row border-bottm m-border-0">
        		<div class="col-12 pl-0 pr-0">
        			<h6 class="download_link pl-0 pr-0"><a class="link" data-bs-toggle="modal" data-bs-target="#download_broucher">Download Brochure</a></h6>
        		</div>
        	</div>
        </div>
        @if(!empty($projects->video_url))
		<div class="video-section pt-70 mp-0" id="video">
		   <!-- <p class="text-center">We believe in the power of great creative ideas</p> -->
			<iframe frameborder="0" class="video_frame lazyload" scrolling="no" marginheight="0" marginwidth="0" type="text/html" 
			data-src="{{$projects->video_url}}?autoplay=0&fs=0&iv_load_policy=3&showinfo=0&rel=0&cc_load_policy=0&start=0&end=0&origin=http://youtubeembedcode.com" loading="lazy">
			    <div>
			    <small><a href="https://youtubeembedcode.com/de/">youtubeembedcode de</a></small>
			    </div>
			    <div><small><a href="https://flickrembedslideshow.com">Flickr embed</a></small></div>
			    <div><small><a href="https://youtubeembedcode.com/de/">youtubeembedcode.com/de/</a></small></div>
			    <div><small><a href="https://enablecookies.info">How to enable cookies</a></small></div>
			    </iframe>
		</div>
		@endif
    </div>
    <div class="section4-sp pl-0 pr-0 mp-20" id="about_project">
    	<p><img class="lazyload" data-src="https://www.luxiador.com/public/assets/line.png" > ABOUT <img class="lazyload" data-src="https://www.luxiador.com/public/assets/line.png" ></p>
    	<p class="heading">{{(!empty($projects->ProjectName))? $projects->ProjectName : ''}}</p>
    	<div class="pb-40 all_p_left">
    	    <?php 
                $desc = strip_tags($projects->Description, '<p>');
                $desc = str_replace('<p></p>', '', str_replace('<p>&nbsp;</p>', '', $desc)); 
                $active_read_more= 0;
            ?>
            <div id="show_info"><?php if(!empty($desc)){ $des_len = strlen($desc); echo substr($desc, 0, 650); } if($des_len > 650){ $active_read_more= 1; echo '..';} ?></div>
            <div id="hide_info" style="display:none;"><?php echo $desc; ?></div>
    	</div>
    	<div class="inline">
    	@if($active_read_more == 1)
    	<a href="#about_project" class="btn blank-btn mw-full" id="read_more">Read more</a>
    	@endif
    	<a href="#about_project" class="btn blank-btn mw-full" style="display:none;" id="read_less">Read less</a>
    	</div>
    </div>
    <?php 
        $i=1;
        $f_sales = \App\Models\Properties::where(['status'=>1, 'city_id'=>$projects->city_id])->orderBy('id', 'ASC')->get()->take(3); 
    ?>
    @if($f_sales->isNotEmpty())
    <div class="section5-sp pt-70 pl-0 pr-0">
    	<p class="text-black pb-36">Properties in {{(!empty($projects->ProjectName))? $projects->ProjectName : ''}}</p>
    	<div class="row" id="load_more_data">
	  	    @foreach($f_sales as $item)
    		<div class="col-xl-4 col-md-4 col-xxl-4 col-sm-12 col-xs-12 pb-36">
				<?php echo property_item($item); ?>	
			</div>
    		<?php $i++; ?>
    		@endforeach
    		<div id="loading_overlay" style="background-color: rgba(255, 255, 255, 0.75); position: fixed; left: 0px; top: 0px; right: 0px; bottom: 0px; margin: 0px; padding: 0px; z-index: 15000; display: none;">
            <img class="lazyload" id="loading_icon" data-src="{{ URL::asset('public/site_assets/img/ajax-loader.gif')  }}" alt="Loading..." style="z-index: 15000; margin: 0 0 0 -50px; padding: 0; position: fixed; top: 200px; left: 50%;" >
    	    </div>
    	</div>
    	<center>
    		    <input type="hidden" id="count_property" value="0" />
	            <input type="hidden" id="counter" value="0" />
    		    <button onclick="load_more_property()" class="btn btn-primary" id="read-more-sp1">Show More Homes</button>
    		</center>
    </div>
    @endif
    <div class="section6-sp">
        @if(!empty($projects->city_id))
            @php
    		    $projt_name = (!empty($projects->community_id))? get_sub_community_data($projects->community_id)->name.',' : '';
    		    $commu = (!empty($projects->city_id))? get_community_data($projects->city_id) : ''; 
    	        $city_ids = (!empty($projects->state_id))? get_city_data($projects->state_id) : '';
    		
    	        $comm = (!empty($projects->city_id))? get_community_id($commu->name) : ''; 
    	        //$city_ids = (!empty($projects->state_id))? get_city_id($projects->state_id) : '';
    	        $city_s = '';
    	        $com_name = '';
    	        if(!empty($projt_name)){
    	            $com_name = (!empty($comm->name))? $comm->name : '';
    	        }else{
    	            $com_name = (!empty($city_ids->name))? $city_ids->name : '';
    	        }
    	    @endphp
    	    @if(!empty($comm))
            <div class="row first-about">
        		<div class="col-5 first left m-hide">
        			<p class="font-captal">{{$project_name}} is located in  <img class="lazyload" data-src="https://www.luxiador.com/public/assets/line.png"></p>
        		</div>
        		<div class="col-7 first right mp-20" id="location_description">
        		    <p class="text-left m-hide" style="font-size:42px;">{{$com_name}}</p>
					@if(!empty($comm->img))
						<img data-src="{{ URL::asset('/') }}/public/upload/locations/medium/{{$comm->img}}" class="img-responsive lazyload" >
					@else
						<img data-src="{{ URL::asset('public/upload/gallery/default_property.gif') }}" class="img-responsive lazyload" >
					@endif
        			<p class="text-left m-show-only" style="font-size:42px;">{{(!empty($comm->name))? ucfirst($comm->name) : ''}}</p>
        			<div class="pt-15 m-0 pb-36">
        			<?php
        			$desc = '';
        			if(!empty($comm->description)){
                	    $desc = str_replace('<p></p>', '', str_replace('<p>&nbsp;</p>', '', $comm->description)); 
                	    $desc_len = strlen($desc);
                	    $active_read_more = 0;
                	}
        			?>
            			<div id="show_info2"><?php if(!empty($desc)){ echo substr($desc, 0, 250); if($desc_len > 250){echo '..'; $active_read_more = 1; } } ?></div>
        			    <div id="hide_info2" style="display:none;"><?php echo $desc; ?></div>
        			    @if($active_read_more == 1)
            			<a href="#location_description" class="pt-36 text-black" id="read_more2">Read More</a>
            			@endif
            			<a href="#location_description" class="pt-36 text-black" style="display:none;" id="read_less2">Read Less</a>
        			</div>
        		    <?php 
        		    $loca_name = (!empty($comm->seo_slug))? url('/').'/dubai/'.$comm->seo_slug : '#';
        		    $loca_url = (!empty($comm->seo_slug))? url('/').'/dubai/all-'.$comm->seo_slug : '#';
        		    ?>
        		    <a href="{{$loca_url}}" class="btn black-btn pull-left">View All Properties in {{(!empty($comm->name))? ucfirst($comm->name) : 'location'}}</a> <a class="pull-left text-center more-like" href="{{$loca_name}}">Know more about location</a>
        		</div>
        	</div>
        	@endif
    	@endif
    	@if(!empty($developer))
    	<div class="row first-about m-hide">
    		<div class="col-5 first left">
    			<p class="font-captal">Developer <img class="lazyload" data-src="https://www.luxiador.com/public/assets/line.png"></p>
    		</div>
    		<div class="col-7 first right">
    		    <div class="w-100">
    		        @if(!empty($developer->image))
					    <img class="pull-left lazyload" data-src="{{ URL::asset('public/upload/developers/'.$developer->image.'.jpg') }}" alt="{{$developer->name}}" >
					@else
					    <img class="pull-left lazyload" data-src="{{ URL::asset('public/site_assets/img/agent_default.jpg') }}" alt="{{$developer->name}}" >
					@endif
    		        <p class="pull-left col-sm-4 text-left pl-25 pt-40" id="DeveloperDescripton" style="font-size: 2.6em;">{{(!empty($developer->name))? $developer->name : ''}}</p>
    			</div><div class="clearfix"></div>
    			<div class="pt-15 m-0 pb-36">
    			    @if(!empty($developer->informations))
                        <?php 
                        $desc = (!empty($developer->informations))? $developer->informations : '';
                        //$info_count = strlen($dev_info);
                        //echo substr($dev_info, 0, -1).'.';
                        $desc_len = strlen($desc);
                        $active_read_more = 0;
                        ?>
                    @endif
                    <div id="show_info3">
                    <?php 
                    if(!empty($desc)){ 
                        echo substr($desc, 0, 250); 
                        if($desc_len > 250){ 
                            echo '..'; 
                            $active_read_more = 1; 
                        } 
                    } 
                    ?></div>
    			    <div id="hide_info3" style="display:none;"><?php echo $desc; ?></div>
    			    @if($active_read_more == 1)
        			<a href="#DeveloperDescripton" class="pt-36 text-black" id="read_more3">Read More</a>
        			@endif
        			<a href="#DeveloperDescripton" class="pt-36 text-black" style="display:none;" id="read_less3">Read Less</a>
    			</div>
    		    <a href="{{url('/developers/'.$developer->seo_slug)}}" style="width: fit-content;" class="btn black-btn">View properties by developer</a>
    		</div>
    	</div>
    	@endif
    </div>
    <div class="section5-sp pt-70 pl-0 pr-0 mpt-15">
        <?php 
        $i=1;
        $price_ = (!empty($projects->price))? str_replace(',', '',trim($projects->price)) : 5000;
        $min_price = $price_;
		$max_price = $price_;
		//->whereBetween('price', [$min_price, $max_price]);
        $f_sales = \App\Models\Projects::where(['status'=>1])
		->where('id', '!=', $projects->id)
		->orWhereBetween('price', [$min_price, $max_price])
		->where('city_id',$projects->city_id)
		->orderBy('id', 'DESC')->get()->take(2); ?>
    	<p class="text-black p-0">Similar Projects</p>
    	<div class="row" id="load_more_project">
	  	    @foreach($f_sales as $item)
    		<div class="col-xl-6 col-md-6 col-xxl-6 col-sm-12 col-xs-12 pb-15 pl-0 mpl">
    		    <div class="w-100">
        			<div class="card border-0" style="width: 100%;background-color: #000;">
        			  <div class="card-header card_mobile">
        			  	<label class="card_label"><input type="checkbox" {{(in_array($item->id, $comp_item))? 'checked="checked"':''}} class="form-check-input" id="pro_{{ (!empty($item->id))? $item->id : 0}}" onclick="add_to_compair({{ (!empty($item->id))? $item->id : 0}}, 'project')"> <label class="text-black">Compare</label></label>
        			  </div>
        			  <?php
                        $media_img_f = '';
                        $fmedias = \App\Models\Media::where('module_id', $item->id)->where('module_type', 'project')->limit(1)->get();
                        
                        $commu = (!empty($item->BuildingName))? $item->BuildingName : '';
                        if(!empty($item->city_id)){
                            $cid = get_community_data($item->city_id);
                            $commu = str_replace(' ', '-', strtolower($cid['name']));
                        }
        			    $project_name = (!empty($item->sub_community_id))? get_project_data($item->sub_community_id)->name : $item->building;
        			    if($project_name ==''){
        			        $project_name = (!empty($item->ProjectName))? $item->ProjectName : '';
        			    }
        			    //$g= 1;
                        ?>
                        <?php /*<div id="fs_<?php echo $i; ?>" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner"> */ ?>
                                @foreach($fmedias as $fmedia)
                                <?php $media_img_f =   url('/').'/public/upload/media/thumbnail/'.$fmedia->path; ?>
                                <?php /*<div class="carousel-item @if($g == 1) active @endif"> */ ?>
                                    <img class="card-img-top mh-active lazyload" alt="{{ (!empty($item->sub_community_id))? get_project_data($item->sub_community_id)->name : $item->building}}" data-src="{{ $media_img_f }}" />
                                <?php /* </div>
                                <?php $g++; */ ?>
                                @endforeach
                            <?php /*</div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#fs_<?php echo $i; ?>" data-bs-slide="prev">
                        	    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        	    <span class="visually-hidden">Previous</span>
                        	</button>
                        	<button class="carousel-control-next" type="button" data-bs-target="#fs_<?php echo $i; ?>" data-bs-slide="next">
                        	    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        	    <span class="visually-hidden">Next</span>
                        	</button>
                        </div> */ ?>
        			</div>
        			<div class="row p-15 top-less-border">
        			    	<div class="col-12 p-0">
        			    	    <div class="sec-1 row">
        			    	        <?php
                			        $cl = '';
                			        $uid = (!empty(Auth::user()->id))? Auth::user()->id : 0;
                			        $pp_id = (!empty($item->id))? $item->id : 0;
                			        if($uid !=0){
                			            /* */
                    			        $like = \App\Models\SavedProperty::where(['type'=>'project', 'user_id'=>$uid ])->where('property_id', $pp_id)->first();
                    			        $lpid = (!empty($like->property_id))? $like->property_id : 0;
                    			        if($lpid == $pp_id){
                    			            $cl = 'clicked';
                    			        }
                			        }
                			        
                			        $ltype ='';
                				    if(!empty($item->listing_type)){
                				        if($item->listing_type =='Rental'){
                				            $ltype = 'For Rent';
                				        }
                				        if($item->listing_type =='Resale'){
                				            $ltype = 'For Sale';
                				        }
                				        if($item->listing_type =='Off plan'){
                				            $ltype = 'New Development';
                				        }
                				    }
                				    
                			        ?>
                			        <div class="col-6 text-left p-0">
                			            <span class="btn-yellow fs-14">{{$ltype}}</span>
                			        </div>
                			        <div class="col-6 text-right p-0">
            			  			    <i style="cursor: pointer;" class="pull-right fa text-gray hart-icon {{$cl}} {{($cl == 'clicked')? 'fa-heart' : 'fa-heart-o'}}" id="fav_icon2_{{$pp_id}}" onclick="add_to_favorite('{{$pp_id}}','{{$uid}}', 'project')"  aria-hidden="true"></i>
            			  			</div>
        			    	    </div>
        			    		<p><a class="link" href="{{ url('/dubai/'.$commu.'/'. $item->project_slug)}}" target="_blank">{{$project_name}}</a></p>
        			    		<p class="card-text m-0">{{ (!empty($item->community_id))? get_sub_community_data($item->community_id)->name.',' : ''}} {{ (!empty($item->city_id))? get_community_data($item->city_id)->name : ''}}</p>
         			    	    <?php 
                				    $area_size = (!empty($item->area_size))? $item->area_size : 2;
                				    $asize_id = get_area_size_id($area_size);
                				?>
                				
        			    		<p class="card-text">
        			    		    <lable class="label"><div class="icon-c"><img src="{{ URL::asset('public/assets/currency.png')  }}" class="card-icon" alt="price" /></div>Price start from: </lable>
        			    		    <?php $curr_id = (!empty($item->currency_id))? get_currency_id($item->currency_id) : ''; ?>
				    {{(!empty($curr_id->code))? $curr_id->code : ''}} {{ (!empty($item->price))? number_format($item->price, 2) : ''}}<br />
                				    <lable class="label"><div class="icon-c"><img src="{{ URL::asset('public/assets/bed.png')  }}" class="card-icon" alt="bed" /></div> Beds: </lable>{{(!empty($item->bedroom))? str_replace('1 bedrooms', '1 bedroom', $item->bedroom) : ''}}<br>
        							<?php $location = \App\Models\Property_locations::where(['property_id'=> $item->id, 'type'=>'property'])->first(); ?>
        							@if((!empty($location->apartment)) || (!empty($location->villa)) || (!empty($location->user_commercial)) || (!empty($location->land)))
                					    <lable class="label"><div class="icon-c"><img src="{{ URL::asset('public/assets/building.png')  }}" class="card-icon" alt="unit" /></div> Property Type: </lable>{{(!empty($location->apartment))? str_replace(',', ', ', $location->apartment) : ''}} {{(!empty($location->villa))? str_replace(',', ', ',$location->villa) : ''}} {{(!empty($location->user_commercial))? str_replace(',', ', ',$location->user_commercial) : ''}} {{(!empty($location->land))? str_replace(',', ', ',$location->land) : '' }}
                                    @endif
        						</p>
        			    	</div>
        			</div>
    			</div>
    		</div>
    		<?php $i++; ?>
    		@endforeach
    	</div>
    	<center class="pb-70">
    		    <input type="hidden" id="count_project" value="0" />
	            <input type="hidden" id="counter_project" value="0" />
    		    <button onclick="load_more_project()" class="btn btn-primary" id="read-more-sp1">Show More Project</button>
    		</center>
    </div>
</div>
</div>
<!-- Modal -->
<div class="modal fade" id="download_broucher" role="dialog">
    <div class="modal-dialog" id="download_dialog">
        <div id="downloadBro" class="modal-content zcwf_lblLeft downloadBro">
            <div class="modal-header">
              <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
              <div class="modal-title">Download Broucher</div>
            </div>
            {!! Form::open(array('role'=>'form', 'id'=>'download_broucher_frm', 'name'=>'brochureform_name', 'enctype' => 'multipart/form-data')) !!}
				<div class="modal-body">
					<div id="download_info"></div>
					<div class="clearfix"></div>
					<div class="row p-0 before_submit">
						<div class="col-12 pr-0">
								<input type="hidden" id="bro_agent_id" name="bro_agent_id" value="{{(!empty($projects->agent_id))? $projects->agent_id : ''}}">
								<input type="hidden" id="bro_item_type" name="bro_item_type" value="project">
								<input type="hidden" id="bro_property_id" name="bro_property_id" value="{{(!empty($projects->id))? $projects->id : ''}}">
								<input type="hidden" id="bro_type" name="bro_type" value="download_broucher">
								<!-- Zoho Start -->
								<input type='text' style='display:none;' name='xnQsjsdp' value='5e7676b4380b9a71e785054785f93e9b005cc6e234c0660a90983ea7cc8b4257'></input>
								<input type='hidden' name='zc_gad' id='zc_gad' value=''></input>
								<input type='text' style='display:none;' name='xmIwtLD' value='990562470bda95950ac185f57bcab7d39b7fc932a2ef4b2966601ec33266d27ec3737a32907f813347d821f88cc5f662'></input>
								<input type='text' style='display:none;' name='actionType' value='TGVhZHM='></input>
								<input type='text' style='display:none;' name='returnURL' value='null'> </input>
								<!-- Do not remove this code. --> 
								<input type='text' style='display:none;' id='ldeskuid' name='ldeskuid'></input>
								<input type='text' style='display:none;' id='LDTuvid' name='LDTuvid'></input>
									<!-- Do not remove this code. -->
								<div class='zcwf_row wfrm_fld_dpNn' style="display: none;">
									<div class='zcwf_col_lab' style='font-size:12px; font-family: Arial;'>
										<label for='Lead_Source'>Lead Source</label>
									</div>
									<div class='zcwf_col_fld' style="display: none;">
										<select class='zcwf_col_fld_slt' role='combobox' aria-expanded='false' aria-haspopup='listbox' id='Lead_Source' aria-required='false' aria-label='Lead Source' name='Lead Source'>
											<option selected value='Website&#x20;-&#x20;Download&#x20;Brochure'>Website - Download Brochure</option>
										</select>
										<div class='zcwf_col_help'></div>
									</div>
								</div>
								<!-- Zoho End -->
								<p class="text-start" style="font-size: 28px;line-height: 34px;">Enter your Details</p>
								<div class="form-control border-0">
								<label>Name *</label>
								<input type='text' id='Last_Name' class="form-control" aria-required='true' aria-label='Last Name' name='Last Name' placeholder="Full Name" aria-valuemax='80' maxlength='80' required />
								</div>
								<div class="form-control border-0">
								<label>Email Address *</label>
								 <input type='email' ftype='email' autocomplete='false' id='Email' aria-required='false' aria-label='Email' name='Email' placeholder="Enter your email address" class="form-control" aria-valuemax='100' crmlabel='' maxlength='100' required />
								 </div>
								<div class="form-control border-0">
								<label>Phone Number</label>
								<input type='text' id='Phone' aria-required='false' aria-label='Phone' name='Phone' placeholder="123 452 5344" class="form-control" aria-valuemax='30' maxlength='30' style="margin-bottom: 10px !important;" />
								</div>
								<div class="form-control border-0" style="display:none">
									<textarea id="bro_message" class="form-control" name="bro_message" placeholder="Your Message *" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height: 120px;">Download Broucher</textarea>
								</div>
								<div class="form-control border-0 p-0">
								<div class="form-check pb-20">
									<input type="checkbox" class="form-check-input" name="term" checked="" value="1" id="agreed1" 
									style="border-radius: 100%;" required="">
									<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="text-black">Terms &amp; Conditions</a> and <a href="{{url('/privacy-policy')}}" class="text-black">Privacy Policy</a></label>
								</div>
							</div>
								
						</div>
						<div class="clearfix"></div>
					</div>
					<div class="modal-footer before_submit" style="border: 0;padding-bottom: 0;">
						<button type='submit' id='formsubmit' role='button' class='formsubmit zcwf_button btn bg-black text-white pull-right pt-8 pb-8' aria-label='Submit' title='Submit'>Submit <i class="fa fa-long-arrow-right" id="arr_right" aria-hidden="true"></i> <i id="d_spinn" class="fa fa-spinner fa-spin" style="display:none"></i></button>
						<button type="button" class="btn btn-outline" data-bs-dismiss="modal" aria-label="Close">Close</button>
					</div>
				</div>
            {!! Form::close() !!}
        </div>
    </div>
</div>
<!-- end Modal -->
@if((!empty($location->longitude)) && (!empty($location->latitude)))
    <?php $api_key = "AIzaSyA_8JimU6RJwxEDer6Wp8ZNuTq7Fs-A-6U"; ?>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA_8JimU6RJwxEDer6Wp8ZNuTq7Fs-A-6U&callback=initMap&libraries=places&v=weekly&channel=2" async defer></script>
@endif
@endsection
@push('scripts')
<script src="{{ URL::asset('public/assets/js/jquery.magnific-popup.js') }}"></script>
<script async defer>
    function load_more_property(){
        var get_from = $('#count_property').val();
        get_from = parseInt(get_from);
        var get_to = (get_from + 9);
        var counter = $('#counter').val();
        var city_id = '{{$projects->city_id}}';
        if(counter == 0){
            $.ajax({
                type:'POST',
                url:'{{ url('/')}}/load_more_property',
                data:{
                   "get_from" : get_to,
                   "city_id" : city_id,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                    $('#counter').val(1);
                    $("#loading_overlay").css("display", "block");
                },
                success:function(res) {
                  $('#counter').val(0);
                  $('#load_more_data').append(res);
                  //alert(get_to);
                  $('#count_property').val(get_to);
                  $("#loading_overlay").css("display", "none");
                },
				error: function (error) {
					$("#loading_overlay").css("display", "none");
					colsole.log(error);
				}
            });
        }
    }
    function load_more_project(){
        var get_from = $('#count_project').val();
        get_from = parseInt(get_from);
        var get_to = (get_from + 2);
        var counter = $('#counter_project').val();
        var city_id = '{{$projects->city_id}}';
        if(counter == 0){
            $.ajax({
                type:'POST',
                url:'{{ url('/')}}/load_more_projects',
                data:{
                   "get_from" : get_to,
                   "city_id" : city_id,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                    $('#counter_project').val(1);
                    $("#loading_overlay").css("display", "block");
                },
                success:function(res) {
                  $('#counter_project').val(0);
                  $('#load_more_project').append(res);
                  //alert(get_to);
                  $('#count_project').val(get_to);
                  $("#loading_overlay").css("display", "none");
                },
				error: function (error) {
					$("#loading_overlay").css("display", "none");
					colsole.log(error);
				}
            });
        }
    }
    $(document).ready(function () {
        $('#read_more').on('click', function(){
            $('#show_info').hide();
            $('#hide_info').show();
            $('#read_less').show();
            $(this).hide();
        });
        $('#read_less').on('click', function(){
            $('#show_info').show();
            $('#hide_info').hide();
            $('#read_more').show();
            $(this).hide();
        });
     
        $('#read_more2').on('click', function(){
            $('#show_info2').hide();
            $('#hide_info2').show();
            $('#read_less2').show();
            $(this).hide();
        });
        $('#read_less2').on('click', function(){
            $('#show_info2').show();
            $('#hide_info2').hide();
            $('#read_more2').show();
            $(this).hide();
        });
        $('#read_more3').on('click', function(){
            $('#show_info3').hide();
            $('#hide_info3').show();
            $('#read_less3').show();
            $(this).hide();
        });
        $('#read_less3').on('click', function(){
            $('#show_info3').show();
            $('#hide_info3').hide();
            $('#read_more3').show();
            $(this).hide();
        });
        
        /////////////////////
		$('#step_tour').on('click', function(){
			$('#step_1').hide();
			$('#step_2').show();
			$('#step_1_back').show();
			$('#save_ture_request').show();
			$(this).hide();
		});
		$('#step_1_back').on('click', function(){
			$('#step_1_back').hide();
			$('#step_1').show();
			$('#step_2').hide();
			$('#save_ture_request').hide();
			$('#step_tour').show();
		});
		
		@if(Session::has('success_sent'))
			$('#on_success').trigger('click');
		@endif
		/*
		var ctype = $('input:radio[name=schedule_tour]').val();
		if(ctype == 'personal'){
			$('#contact_mode').hide();
		}else{
			$('#contact_mode').show();
		}
		$('input:radio[name=schedule_tour]').on('click', function(){
			var ctype = $(this).val();
			if(ctype == 'personal'){
				$('#contact_mode').hide();
			}else{
				$('#contact_mode').show();
			}
		});
        */
		$('#floor_accor').magnificPopup({
			delegate: 'a',
			type: 'image',
			tLoading: 'Loading image #%curr%...',
			mainClass: 'mfp-img-mobile',
			gallery: {
				enabled: true,
				navigateByImgClick: true,
				preload: [0,1] // Will preload 0 - before current, and 1 after the current image
			},
			image: {
				tError: '<a href="%url%">The image #%curr%</a> could not be loaded.',
				titleSrc: function(item) {
					return item.el.attr('title') + '<small>Luxiador.com</small>';
				}
			}
		});
		
    });
    $(window).on('load', function(){
        // code here
        var map_active = $('#places li').length;
        if(map_active == 0){
            $('#map_container').hide();
        }
    });
	var today = new Date().toISOString().slice(0, 16);
    document.getElementsByName("time")[0].min = today;
	
	$('.open_media').magnificPopup({
     items: [<?php echo $items; ?>],
    gallery: {
		enabled: true,
		navigateByImgClick: true,
		preload: [0,1]
    },
    type: 'image'
});
</script>
<!-- Zoho Start -->
<script>
 function checkMandatoryDownloadBrochure() {
     var mndFileds = new Array('Last Name');
     var fldLangVal = new Array('Name');
     for (i = 0; i < mndFileds.length; i++) {
         var fieldObj = document.forms['brochureform_name'][mndFileds[i]];
         if (fieldObj) {
             if (((fieldObj.value).replace(/^\s+|\s+$/g, '')).length == 0) {
                 if (fieldObj.type == 'file') {
                     alert('Please select a file to upload.');
                     fieldObj.focus();
                     return false;
                 }
                 alert(fldLangVal[i] + ' cannot be empty.');
                 fieldObj.focus();
                 return false;
             } else if (fieldObj.nodeName == 'SELECT') {
                 if (fieldObj.options[fieldObj.selectedIndex].value == '-None-') {
                     alert(fldLangVal[i] + ' cannot be none.');
                     fieldObj.focus();
                     return false;
                 }
             } try {
                 if (fieldObj.name == 'Last Name') {
                     name = fieldObj.value;
                 }
             } catch (e) {}
         }
     }
     trackVisitorDownloadBroucher();
     var urlparams = new URLSearchParams(window.location.search);
     if (urlparams.has('service') && (urlparams.get('service') === 'smarturl')) {
         var webform = document.getElementById('download_broucher_frm');
         var service = urlparams.get('service');
         var smarturlfield = document.createElement('input');
         smarturlfield.setAttribute('type', 'hidden');
         smarturlfield.setAttribute('value', service);
         smarturlfield.setAttribute('name', 'service');
         webform.appendChild(smarturlfield);
     }
     document.querySelector('.downloadBro .formsubmit').setAttribute('disabled', true);
     return true;
 }
 $(document).ready(function() {
     $('#download_broucher_frm').submit(function(e) {
         var ismandatory = checkMandatoryDownloadBrochure();
         e.preventDefault();
         if (ismandatory) {
             if (typeof _wfa_track != 'undefined' && _wfa_track.wfa_submit) {
                 _wfa_track.wfa_submit(e);
             }
             var formData = new FormData(this);
             $.ajax({
                 url: 'https://crm.zoho.in/crm/WebToLeadForm',
                 type: 'POST',
                 data: formData,
                 cache: false,
                 contentType: false,
                 processData: false,
                 success: function(data) {
					 // Mk Code
					 var property_id = $('#bro_property_id').val();
        var type        = $('#bro_type').val();
        var name        = $('#Last_Name').val();
        var email       = $('#Email').val();
        var phone       = $('#Phone').val();
        var message     = $('#bro_message').val();
        var agent_id    = $('#bro_agent_id').val();
        var item_type    = $('#bro_item_type').val();
		var specialChars = "<>@!#$%^&*()_+[]{}?:;|'\"\\,./~`-=";
		var check = function(string){
			for(i = 0; i < specialChars.length;i++){
				if(string.indexOf(specialChars[i]) > -1){
					return true
				}
			}
			return false;
		}
		
		if (check(name) == false) {
			$('#err_msg3').html("");
		}else{
			$('#err_msg3').html("Invalid Name.");
			return false; 
		}
		var emailRegex = /^([a-zA-Z0-9_\.\+\-])+\@(([a-zA-z0-9\-])+\.)+([a-zA-Z0-9]{2,4})$/;
		if (emailRegex.test(email)){
			$("#err_msg1").html(''); 
		}else{
			$("#err_msg1").html('invalid email.');
			return false;
		}
		var phoneRegex = /^[\(\)\.\- ]{0,}[0-9]{3}[\(\)\.\- ]{0,}[0-9]{3}[\(\)\.\- ]{0,}[0-9]{4}[\(\)\.\- ]{0,}$/;
		var phoneRegex1 = /^(((\+44\s?\d{4}|\(?0\d{4}\)?)\s?\d{3}\s?\d{3})|((\+44\s?\d{3}|\(?0\d{3}\)?)\s?\d{3}\s?\d{4})|((\+44\s?\d{2}|\(?0\d{2}\)?)\s?\d{4}\s?\d{4}))(\s?\#(\d{4}|\d{3}))?$/;
		var phoneRegex2 = /^(?:\+?61|0)[2-478](?:[ -]?[0-9]){8}$/;
		var phoneRegex3 = /^(0|91)?[6-9][0-9]{9}$/;
		var phoneRegex4 = /^\-?\d+(\.\d{1,2})?$/;
		if(phone == '0000000' || phone == '00000000' || phone == '000000000' || phone == '0000000000'){
			setTimeout(function(){ $("#err_msg").html('invalid Phone.');  }, 5000);
			return false;
		}else if(phoneRegex.test(phone) || phoneRegex1.test(phone) || phoneRegex2.test(phone) || phoneRegex3.test(phone) || phoneRegex4.test(phone)){
			$("#err_msg2").html(''); 
		}else{
			setTimeout(function(){ $("#err_msg2").html('Please Enter valid Phone.'); return false; }, 5000);
		}
        $.ajax({
            type:'POST',
            url:'{{ url('/')}}/agentscontact',
            data:{
               "property_id" : property_id,
               "agent_id" : agent_id,
               "item_type" : item_type,
               "type" : type,
               "name" : name,
               "email" : email,
               "phone" : phone,
               "message" : message,
               "_token": "{!! csrf_token() !!}"
            },
            beforeSend: function(){
               $("#d_spinn").show();
            },
            success:function(res){
				$("#d_spinn").hide();
                if(res == 1){
                    var html ='<div class="row p-0"><div class="col-10"><h4>Our team has shared <br />the Brochure on mail </h4><p>Check your e-mail to download the Brochure</p></div></div>';
                    $('#download_info').html(html);
					$('#download_broucher_frm')[0].reset();
                }else{
                     $('#download_info').html('<div class="alert alert-info"><strong>Sorry !</strong>Something Went wrong please try again latter.</div>');
                }
				$("#download_broucher").modal('show');
           },
			error: function (error) {
				console.log(error);
			}
        });
        event.preventDefault();
					 // End Mk Code
                     var splashinfodom = document.getElementById('wf_splash_info');
                     splashinfodom.innerText = data.actionvalue;
                     var splashdom = document.getElementById('wf_splash');
                     document.getElementById('download_broucher_frm').reset.click();
                     splashdom.style.display = '';
                     setTimeout(function() {
                         splashdom.style.display = 'none';
                     }, 5000);
                     document.querySelector('.downloadBro .formsubmit').removeAttribute('disabled');
                 },
                 error: function(data) {
                     alert('an error occurred');
                 }
             });
         }
     });
 });
</script>
<script type='text/javascript' id='VisitorTracking'>var $zoho = $zoho || {}; $zoho.salesiq = $zoho.salesiq || { widgetcode: 'siqffbff2e53a66b73e9507c6c18bd8435a1f0f923d0cbf03e39843cd23cc7a5558', values: {}, ready: function () { } }; var d = document; s = d.createElement('script'); s.type = 'text/javascript'; s.id = 'zsiqscript'; s.defer = true; s.src = 'https://salesiq.zoho.in/widget'; t = d.getElementsByTagName('script')[0]; t.parentNode.insertBefore(s, t); function trackVisitorDownloadBroucher() { try { if ($zoho) { var LDTuvidObj = document.forms['brochureform_name']['LDTuvid']; if (LDTuvidObj) { LDTuvidObj.value = $zoho.salesiq.visitor.uniqueid(); } var firstnameObj = document.forms['brochureform_name']['First Name']; if (firstnameObj) { name = firstnameObj.value + ' ' + name; } $zoho.salesiq.visitor.name(name); var emailObj = document.forms['brochureform_name']['Email']; if (emailObj) { email = emailObj.value; $zoho.salesiq.visitor.email(email); } } } catch (e) { } }</script>
<!-- Do not remove this --- Analytics Tracking code starts -->
<script id='wf_anal' src='https://crm.zohopublic.in/crm/WebFormAnalyticsServeServlet?rid=718a6fc07e91cc757646b690477b9f86e3e7ceed7288a8d86b57c96e7252ab9ba5ce6137043e8daddbb2e6faac05284bgidaa3b32b8865285ba338417c50631e3bdd8f78d148cceefec823ae8b67a1d4110gidc890a5ee1b25c7cdcb894a813b273d621f1e7c5bcfd2112ac97b40437660085cgid7033ffc477dab66527a06cdf323317f723a1368d0b7b4139d54c1d48646daa46&tw=8cfa5c4dd2b089ad99e7abcb0d17a788a25ff8ea09bf22b35f98eea1b871a6ba'></script>
<!-- Do not remove this --- Analytics Tracking code ends. -->
@endpush