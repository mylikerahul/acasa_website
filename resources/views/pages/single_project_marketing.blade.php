@extends("app") 
@section('head_title', stripslashes($projects->seo_title)) 
@section('head_description', substr(strip_tags($projects->meta_description),0,200)) 
@section('head_url', Request::url()) 
<?php
$url = config('app.url');
$url .= (!empty($projects->state_id))? strtolower(get_city_data($projects->state_id)->name).'/' : '';
$url .= (!empty($projects->city_id))? str_replace(' ', '-', strtolower(get_community_data($projects->city_id)->name)).'/' : '';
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
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700&display=swap');
.f-play{font-family: 'Playfair Display', serif !important;}
.black-btn {padding-top:11px !important;padding-bottom:11px !important;}
.mh-700{border-radius: 0 !important;}
.mh-640{min-height: 640px; max-height: 640px;}
.form-control{font-size: 16px !important; line-height: 24px; padding-top:8px;padding-right:0px !important;padding-bottom:8px;}
html,body{height:100%;margin:0;padding:0}
#map{float:left;min-height:550px;height:100%;width:80%}
#sidebar{float:left;padding:0;max-width:20%;min-width:20%;height:550px;box-sizing:border-box}
#sidebar ul{list-style-type:none;padding:0;overflow:scroll;margin:0;min-height:488px;max-height:488px;overflow-x:hidden}
.map_load_place{width:100%;font-size:14px;background:#000;color:#fff;border:0;padding:8px}
#sidebar li{background-color:#f1f1f1;padding:8px;text-overflow:ellipsis;white-space:nowrap;overflow:hidden;font-size:14px;
cursor:pointer}#sidebar li:nth-child(odd){background-color:#fcfcfc}
.inside_project{border-bottom:0;z-index:1;padding:28px;position:absolute;right:0}
.pt-40{padding-top:40px;}.pt-48{padding-top:48px !important;}
.pb-20 {padding-bottom: 15px !important;margin-bottom: 0 !important;}
.mb-12{margin-bottom:12px;}
.pt-6{padding-top:6px;}
.pl-64{padding-left: 64px;}
.pl-50{padding-left: 50px;}
.mt-16{margin-top: 16px;}
.pr-64{padding-right: 64px;}
.mb-20{margin-bottom:20px;}
.pb-14{padding-bottom:14px;}
.p-24{padding: 24px;}
.br-16{border-radius: 16px;}
.pt-20{padding-top: 16px;padding-bottom: 0;}
.plr-230{padding:68px 176px 0px 124px;}
.lh-20{line-height:20px;}
.lh-32{line-height:32px;font-family: 'Inter';font-style: normal;font-weight: 600;color: #141414;}
.tc-14{color: #141414;}
.p-36{padding: 11px 24px;}
.p-130{padding:62px 176px 40px 124px;}
.pr-158{padding-right:158px;}
.pl-190{padding-left:70px;}
.ml-20{margin-left: -20px;}
.video_frame{width: 100%; box-shadow: none;}
.ml-65{margin-left: 63%;}
.ml-60{margin-left: 60%;}
.ml-59{margin-left: 58%;}
.ml-12{margin-left:12px !important;}
.pb-90{padding-bottom: 90px;}
.pb-16{padding-bottom:16px;}
.pb-97{padding-bottom:97px;}
.pt-40{padding-top: 40px !important;}
.m-78{margin: -28px 0px 0px 40px;}
.mt-6{margin-top: 6px !important;}
.m-n-200{margin: -140px 0px -50px -10px;}
.mt-n-10{margin-top: -10px;}
.p-51{padding: 6px 36% !important;}
.section1-sp{background-color: #fff;}
.border-bottom-1{border-bottom: 1px solid #EEEEEE;}
.section1-sp .enquiry-box{padding-left:40px; padding-bottom:0px; padding-right:74px;float:left;}
.bold{font-weight:500 !important;font-size:20px;line-height: 30px;color:#1F1F1F;margin-bottom: 4px;}
.proj-note{ont-weight: 400 !important;font-size: 16px;line-height: 24px; margin:0; padding:0;color: #545454;margin-bottom:9px !important;}
.compare-label{margin-top:-6px;color:black; width:122px; height:34px;background-color: white;padding: 5px 16px;float: right;border-radius: 22px;box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.2);}
.card-header{background-color: unset;}
.form-check-input[type="checkbox"] {border-radius: 100%;}
.border-0{padding-left: 0;}
.pt-8{padding-top:8px !important;}
.pb-8{padding-bottom:8px !important;}
.b-radius-4{border-radius: 4px !important;padding: 16px !important;background: #F7F7F7 !important;border: 1px solid #E2E2E2;}
.b-radius-0{border-radius: 0px !important; padding: 0px !important;}
.btn-black-1{background: #141414; border-radius: 100px; padding: 11px 24px; color:#FFFFFF;}
.btn-black-1:hover{color: #ffffff;}
.br-100{border-radius: 100px;}
.fs-c-black{color: #141414;font-weight: 600;font-family: 'Inter';font-style: normal;line-height: 30px;}
.pr-50{padding-right: 50px;}
.pr-12{padding-right:12px;}
.fw-400{font-weight: 400;}
.fw-600{font-weight: 600 !important;}
.fs-c-light{color: #545454 !important;}
.fs-c-light-1{color: #757575 !important;}
.btn-light{padding:3px 14px;border: 1px solid #CBCBCB;background: #F7F7F7;border-radius: 100px;text-decoration: none;font-style: normal;font-weight: 400;color: #141414;}
.btn-light-1{padding:10px 20px; border: 1px solid #CBCBCB; background: #ffffff; border-radius: 100px; text-decoration: none; color: black;}
.bg-light-1{background: #F7F7F7; border: 1px solid #CBCBCB; border-radius: 4px; height: 100%; width: 100%;}
.bg-light-2{background: #fff; border: 1px solid #E2E2E2; border-radius: 4px; height: 100%; width: 100%;}
.input-white{background: #FFFFFF;border: 1px solid #E2E2E2;border-radius: 100px !important;padding: 12px 16px;height: 44px;width: 100%;font-style: normal;font-weight: 400;font-size: 14px;line-height: 20px;color: #545454;}
#agent_contact_form label{font-weight: 400;font-size: 14px;line-height: 17px;color: #1F1F1F;margin-bottom:9px;}
.mb-2{margin-bottom:2px !important;}
.show{display:block !important;}
.open_all_floor{font-style: normal;color: #141414;font-weight: 400;line-height: 24px;}
.fs-24{font-size:24px !important;}
#read-more-sp1{border: 1px solid #CBCBCB !important;width: auto;color: #141414;font-style: normal;font-weight: 600;font-size: 16px;line-height: 24px;}
.percentage{font-style: normal;color: #141414;font-weight: 600;font-size: 30px;line-height: 38px;}
.plan-item b{font-style: normal;color: #141414;font-weight: 600;font-size: 18px;line-height: 28px;}
.plan-item p{font-style: normal;font-weight: 400;font-size: 14px;line-height: 20px;color: #545454;}
.lh-28{font-style: normal;line-height: 28px;color: #141414;}
.dev_img{border: 1px solid #E2E2E2;border-radius: 100px;width: 90px;height: 90px;}
.pt-12{padding-top:12px;}
.pt-18{padding-top:18px;}
.pt-72{padding-top:72px;}
.pt-46{padding-top: 46px;}
.pt-10{padding-top:10px;}
.pt-11{padding-top:11px;}
.f-bar{font-family: 'Barlow', sans-serif !important;}
.mh-0{min-height: 0px !important;}
.card-btn-orange {text-transform: uppercase; display: block; width: max-content; padding: 4px 12px; background: rgba(208, 145, 37, 0.15); border-radius: 100px; font-style: normal; font-weight: 700; font-size: 12px; line-height: 15px; letter-spacing: 0.04em; color: #D09125;}
.pl-230{padding-left: 230px;}
.pl-10{padding-left:10px;}
.pb-69{padding-bottom:69px;}
.lh-44{font-style: normal;color: #141414;font-weight: 600;line-height: 44px;letter-spacing: -0.02em;}
.fs-light-18{font-style: normal;font-weight: 400;font-size: 18px;line-height: 28px;color: #545454;}
.pb-18{padding-bottom:18px;}
.inline-grid {display: inline-grid;vertical-align: middle;padding-left: 8px;}
.dev_desc{text-align: left;display: grid;font-style: normal;font-weight: 600 !important;font-size: 36px;line-height: 44px;letter-spacing: -0.02em;color: #141414;padding-top:11px;padding-bottom: 0;}
.floor_image{min-height:420px; max-height:420px;}
.view-all-media{box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.2);border-radius: 6px !important;margin-right: 6px;padding: 3px 8px;}
.card-body-abs{background:none !important;}
button.mfp-arrow{height: 44px !important;}
.pb-48{padding-bottom: 48px;}
.p-16{padding: 16px;}
.pt-65{padding-top: 65px;}
    .mfp-arrow-left {background: url({{url('/public/assets/g-arrow-left.png')}}) no-Repeat top left !important;width: 50px;transform: rotate(180deg);height: 25px;}
    .mfp-arrow-right {background: url({{url('/public/assets/g-arrow-left.png')}}) no-Repeat top right !important;width: 50px;height: 25px;}
    .mfp-arrow-left::before,.mfp-arrow-right::before {display: none;content:''}
    .mfp-arrow-left::after,.mfp-arrow-right::after {display: none;content:''}
	.mfp-bg{opacity:1 !important;overflow-y: hidden !important;}
	.mfp-close{width: auto !important;color: #141414 !important;background: #fff !important;padding: 4px 12px 2px 12px !important;border-radius: 66%;margin: 0 !important;    line-height: normal;
    right: 0px !important;top:-8px !important;height: auto !important;}
	body.noscroll{overflow-y:hidden !important;}
	.iti--allow-dropdown .iti__flag-container:hover .iti__selected-flag{background-color: unset;}
.p-25 {
    padding: 11px 14px;
}
.light-btn {
    border: 1px solid #dee2e6 !important;
}
.whatsapp_link, .like_icon, .video_icon{padding: 9px 7px 7px 7px;  background: #FFFFFF;margin-right:6px;box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.2) !important;
    border-radius: 28px;}
	.whatsapp_link{padding: 8px !important;}
	.whatsapp_link svg, .like_icon svg, .video_icon svg{position: relative;top: -2px;}
	.video_icon svg{left: 3px;top: -2px;}
	.like_icon svg{left: 3px;top: -1px;}
.project_info{align-self: start;position: sticky;top: 0;}
@media only screen and (max-width: 768px) {
	.m-border-bottom-0{border-bottom: 0px solid #EEEEEE;}
	.mpb-10{padding-bottom: 10px !important;}
	.pt-87{padding-top:47px;}
	.inside_project{padding: 20px;}
	.bold {font-weight:600 !important;}
	.mpb-24{padding-bottom:24px !important;}
	.mpt-24{padding-top:24px !important;}
	.mpt-10{padding-top:10px;}
	.mpb-28{padding-bottom:28px !important;}
	.mpl-6{padding-left:6px;}
	.mpr-6{padding-right:6px;}
	.mmb-12{margin-bottom:12px;}
	.mpt-12{padding-top: 12px !important;}
	.dev_desc{font-size:30px;line-height:38px;padding-top:16px;display:inline-grid;margin: 0;padding-bottom: 0;width: 100%;}
	.mpb-12{padding-bottom: 12px !important;}
	.floor_image{min-height:350px; max-height:350px;}
	.mfp-arrow-left{left: 50px;}
	button.mfp-arrow{top: 55%;}
	.mfp-arrow {-webkit-transform: unset !important;transform: unset !important;}
	body.noscroll{overflow-y:hidden !important;}
	.mfp-bg{opacity:1 !important;overflow-y: hidden !important;}
	.mp-26 {padding: 11px 14px !important;}
}

@media only screen and (max-width: 767px) {
.m-pt-0{padding-top: 0px !important;}
.mmh-unset{min-height: 420px;}
.m-pt-48{padding-top: 48px !important;}
.m-mt-n25{margin-top: -25px;}
.m-pt-0{padding-top: 0px !important;}
.m-pt-40{padding-top: 40px !important;}
}
.t-heading{
		padding-top: 0px !important;
	}
	.dev_desc {
		font-family: "inter" !important;
	}
	.lifestyle{
		font-weight: 600 !important;
	}
	.pay{
		font-weight: 600 !important;
	}
	.step_1 {
		font-weight: 600 !important;
		font-size:24px !important;
	}
	.com{
		font-weight: 600 !important;
	}
#valid-msg {color: #00c900;font-size: 12px;}
#error-msg {font-size: 12px;color: #950505;}
</style>
	
<div class="pl-0 pr-0 white-bg m-no-bg mt-22 m-hide border-bottom-1">
    <div class="container p-0">
        <div class="row top-list-row">
            @include("_particles.search_project")
        </div>
    </div>
</div>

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

	$project_name = '';
	if(!empty($projects->sub_community_id)){
		$gpd = get_project_data($projects->sub_community_id);
		$project_name= (!empty($gpd->name))? $gpd->name : '';
	}else if(!empty($projects->BuildingName)){
		$project_name = $projects->BuildingName;
	}
	$project_name = ($project_name != '')? $project_name : $projects->ProjectName;
?>
<div class="pl-0 pr-0 section1-sp mp-0 m-pt-0 m-mt-n25">
	<div class="row section1-sp border-bottom-1 m-border-bottom-0" style="position: relative;">
		<div class="col-12 col-sm-12 col-md-12 col-xl-12 col-xxl-12 p-0">
			<?php
				$comp_item = session_project();
			?>
			<div class="card border-0" style="width: 100%;">
				<?php
					$g_ids = (!empty($projects->gallery_media_ids))? $projects->gallery_media_ids : '';
					$gallery = array();
					if (strpos($g_ids, ',') !== false){
						$gallery = explode(",",$g_ids);
					}else{
					   $gallery[] = $g_ids; 
					}
					$gallerys = \App\Models\Media::whereIn('id',$gallery)->orderBy('media_order')->get();
					$gallerys_f = \App\Models\Media::whereIn('id',$gallery)->where('featured', 1)->first();
					if(!empty($gallerys_f->path)){
						$md_path = public_path().'/upload/media/'.$gallerys_f->path;
						if(file_exists($md_path)){
							$src = url('/public/upload/media/'.$gallerys_f->path);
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
							//$items .= "{src: '".url('/public/upload/media/'.$gallery_img->path)."'},"; 
							$items .= url('/public/upload/media/'.$gallery_img->path).","; 
						}
						?>
						@endforeach
						@if(!empty($src))
						<div class="crop mh-640 mmh-unset" style="background-image:url('{{$src}}')"></div>
						@section('head_image',$src)
						@else
						<img class="img-responsive mh-640 mmh-unset" src="{{ URL::asset('public/upload/gallery/default_property.gif') }}" />
						@endif
					@else
						<img class="img-responsive mh-640 mmh-unset" src="{{ URL::asset('public/upload/gallery/default_property.gif') }}" />
					@endif
				</a>
				<div class="card-body card-body-abs w-100 pl-230 mpl-14">
					<?php 
					$count_g = count($gallerys); 
					if($count_g > 0){
					?>
					<div class="pull-left">
					<button class="btn fs-16 lh-24 fw-400 bg-white view-all-media" style="border-radius: 100px !important;" id="open_media_modal" data-bs-toggle="modal" data-bs-target="#full_screen_modal">{{$count_g}} More Images</button>
					<!-- Modal -->
					<div class="modal fade" id="full_screen_modal" tabindex="-1" aria-labelledby="full_screen_modalLabel" aria-hidden="true">
					  <div class="modal-dialog modal-fullscreen">
						<div class="modal-content" style="border-radius: 0 !important;">
						  <div class="modal-header" style="border-bottom: 1px solid #ccc !important;">
							<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						  </div>
						  <div class="modal-body">
							<div class="row">
							<div class="col-4 p-0">
							<div class="project_info">
								<h2 class="t-heading text-start pb-20">{{(!empty($projects->ProjectName))? $projects->ProjectName : ''}}</h2>
								<p class="fs-14 lh-20 mb-2 font-captal">
									{{ (!empty($projects->community_id))? get_sub_community_data($projects->community_id)->name.',' : ''}} 
									{{ (!empty($projects->city_id))? get_community_data($projects->city_id)->name.',' : ''}} 
									{{ (!empty($projects->state_id))? get_city_data($projects->state_id)->name : ''}}
								</p>
							</div>
							</div>
							<div class="col-8">
								<div id="media_items"></div>
							</div>
							</div>
						  </div>
						  <div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
						  </div>
						</div>
					  </div>
					</div>
					<!---->
					</div>
					<?php } ?>
					<div class="pull-left">
						<a href="https://www.facebook.com/sharer/sharer.php?u={{$url}}" target="_blank" class="link">
							<svg width="38" height="38" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg">
							<g filter="url(#filter0_d_1366_18152)">
							<rect x="3" y="2" width="32" height="32" rx="16" fill="white" shape-rendering="crispEdges"/>
							<path d="M16.1583 19.2582L21.85 22.5748M21.8417 13.4248L16.1583 16.7415M26.5 12.1665C26.5 13.5472 25.3807 14.6665 24 14.6665C22.6193 14.6665 21.5 13.5472 21.5 12.1665C21.5 10.7858 22.6193 9.6665 24 9.6665C25.3807 9.6665 26.5 10.7858 26.5 12.1665ZM16.5 17.9998C16.5 19.3805 15.3807 20.4998 14 20.4998C12.6193 20.4998 11.5 19.3805 11.5 17.9998C11.5 16.6191 12.6193 15.4998 14 15.4998C15.3807 15.4998 16.5 16.6191 16.5 17.9998ZM26.5 23.8332C26.5 25.2139 25.3807 26.3332 24 26.3332C22.6193 26.3332 21.5 25.2139 21.5 23.8332C21.5 22.4525 22.6193 21.3332 24 21.3332C25.3807 21.3332 26.5 22.4525 26.5 23.8332Z" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							</g>
							<defs>
							<filter id="filter0_d_1366_18152" x="0" y="0" width="38" height="38" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
							<feFlood flood-opacity="0" result="BackgroundImageFix"/>
							<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
							<feOffset dy="1"/>
							<feGaussianBlur stdDeviation="1.5"/>
							<feComposite in2="hardAlpha" operator="out"/>
							<feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.2 0"/>
							<feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_1366_18152"/>
							<feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_1366_18152" result="shape"/>
							</filter>
							</defs>
							</svg>

						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div class="section1-sp pt-60 plr-230 mp-16 m-pt-48 mpb-24" id="about_project">
		<div class="pb-25 text-end">
					
					<?php
						$cl = '';
						$uid = (!empty(Auth::user()->id))? Auth::user()->id : 0;
						$pp_id = (!empty($projects->id))? $projects->id : 0;
						if(session()->has('saved_property')){
							$data = session('saved_property');
							if(strpos($data, ',') !== false) {
								$prod_ids = explode(',',$data);
							}else{
							   $prod_ids[] = $data; 
							}
							if(in_array($pp_id, $prod_ids)){
								$cl = 'clicked';
							}
						}
						if($uid !=0){
							$like = \App\Models\SavedProperty::where(['type'=>'project', 'user_id'=>$uid ])->where('property_id', $pp_id)->first();
							$lpid = (!empty($like->property_id))? $like->property_id : 0;
							if($lpid == $pp_id){
								$cl = 'clicked';
							}
						}
					?>
					<a class="link like_icon text-white {{$cl}}" id="fav_icon2_{{$pp_id}}" onclick="add_to_favorite(this,'{{$pp_id}}','{{$uid}}', 'project')"  aria-hidden="true">						
						<svg width="21px" id="svg_rect" height="21px" viewBox="0 0 24 24" fill="{{($cl !='')? '#000000' : '#ffffff'}}" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M12 6.00019C10.2006 3.90317 7.19377 3.2551 4.93923 5.17534C2.68468 7.09558 2.36727 10.3061 4.13778 12.5772C5.60984 14.4654 10.0648 18.4479 11.5249 19.7369C11.6882 19.8811 11.7699 19.9532 11.8652 19.9815C11.9483 20.0062 12.0393 20.0062 12.1225 19.9815C12.2178 19.9532 12.2994 19.8811 12.4628 19.7369C13.9229 18.4479 18.3778 14.4654 19.8499 12.5772C21.6204 10.3061 21.3417 7.07538 19.0484 5.17534C16.7551 3.2753 13.7994 3.90317 12 6.00019Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
					</a>
					
					<a href="#video" class="link video_icon">
						<svg width="18" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M16.9427 2.19461L13.4427 4.16683V1.44461C13.4427 1.14992 13.3256 0.867307 13.1173 0.658933C12.9089 0.450559 12.6263 0.333496 12.3316 0.333496H2.3316C1.74223 0.333496 1.177 0.567622 0.760249 0.98437C0.343501 1.40112 0.109375 1.96635 0.109375 2.55572V11.4446C0.109375 12.034 0.343501 12.5992 0.760249 13.016C1.177 13.4327 1.74223 13.6668 2.3316 13.6668H12.3316C12.6263 13.6668 12.9089 13.5498 13.1173 13.3414C13.3256 13.133 13.4427 12.8504 13.4427 12.5557V9.82239L16.9427 11.7946C17.0325 11.8533 17.1362 11.8873 17.2432 11.8932C17.3503 11.8991 17.4571 11.8767 17.5528 11.8283C17.6485 11.7799 17.7298 11.7071 17.7885 11.6174C17.8472 11.5276 17.8812 11.4239 17.8871 11.3168V2.66683C17.8803 2.56021 17.8456 2.45724 17.7866 2.36821C17.7275 2.27917 17.6462 2.20717 17.5506 2.15939C17.455 2.11161 17.3486 2.08972 17.2419 2.0959C17.1353 2.10208 17.0321 2.13611 16.9427 2.19461Z" fill="#1F1F1F"/>
						</svg>
					</a>
					<?php 
					if(!empty($projects->whatsapp_url)){ 
						//echo $projects->whatsapp_url; 
					}else{ 
						//echo 'https://wa.link/0n1b2p'; 
					} 
					?>
					<a target="_blank" href="https://shorturl.at/IoZ9p" class="link whatsapp_link">
						<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_2269_28879)"><path d="M0.424219 9.88041C0.42375 11.5608 0.86625 13.2016 1.70766 14.6478L0.34375 19.589L5.44 18.2631C6.84956 19.0245 8.42886 19.4235 10.0338 19.4236H10.038C15.336 19.4236 19.6488 15.1458 19.651 9.88793C19.652 7.3401 18.653 4.94428 16.8378 3.1418C15.023 1.33948 12.6093 0.346378 10.0376 0.345215C4.73891 0.345215 0.426484 4.62273 0.424297 9.88041" fill="url(#paint0_linear_2269_28879)"/><path d="M0.0835938 9.87721C0.0830469 11.6181 0.541406 13.3175 1.41281 14.8155L0 19.9339L5.27898 18.5605C6.73352 19.3474 8.37117 19.7622 10.0376 19.7629H10.0419C15.53 19.7629 19.9977 15.3312 20 9.88512C20.0009 7.24574 18.9659 4.7638 17.0859 2.89674C15.2057 1.02992 12.7057 0.00108527 10.0419 0C4.55281 0 0.0857813 4.43101 0.0835938 9.87721ZM3.22734 14.5575L3.03023 14.2471C2.20164 12.9398 1.7643 11.4291 1.76492 9.87783C1.76672 5.35108 5.47953 1.66822 10.045 1.66822C12.2559 1.66915 14.3337 2.52434 15.8966 4.07597C17.4593 5.62775 18.3192 7.69054 18.3187 9.8845C18.3166 14.4112 14.6037 18.0946 10.0419 18.0946H10.0386C8.5532 18.0938 7.09641 17.698 5.82594 16.95L5.52359 16.7721L2.39094 17.5871L3.22734 14.5574V14.5575Z" fill="url(#paint1_linear_2269_28879)"/><path d="M7.55547 5.74776C7.36906 5.33668 7.17289 5.32838 6.99563 5.32117C6.85047 5.31497 6.68453 5.31544 6.51875 5.31544C6.35281 5.31544 6.0832 5.37738 5.85531 5.62427C5.62719 5.87141 4.98438 6.46862 4.98438 7.68327C4.98438 8.898 5.87602 10.0719 6.00031 10.2368C6.12477 10.4013 7.72164 12.9737 10.2507 13.9633C12.3526 14.7857 12.7803 14.6222 13.2365 14.5809C13.6927 14.5399 14.7087 13.9839 14.9159 13.4074C15.1234 12.8309 15.1234 12.3368 15.0612 12.2336C14.999 12.1307 14.833 12.0689 14.5842 11.9455C14.3353 11.822 13.112 11.2247 12.884 11.1423C12.6559 11.06 12.49 11.0189 12.3241 11.2661C12.1581 11.513 11.6816 12.0689 11.5364 12.2336C11.3913 12.3986 11.2461 12.4192 10.9973 12.2957C10.7484 12.1718 9.94703 11.9114 8.99633 11.0704C8.25664 10.416 7.75727 9.60784 7.61211 9.36063C7.46695 9.11381 7.59656 8.98001 7.72133 8.85699C7.83313 8.74637 7.97023 8.56869 8.09477 8.42458C8.21883 8.2804 8.26023 8.17753 8.3432 8.01288C8.42625 7.84807 8.38469 7.70389 8.32258 7.5804C8.26023 7.45691 7.77672 6.2359 7.55547 5.74776Z" fill="white"/></g><defs><linearGradient id="paint0_linear_2269_28879" x1="965.707" y1="1924.72" x2="965.707" y2="0.345215" gradientUnits="userSpaceOnUse"><stop stop-color="#1FAF38"/><stop offset="1" stop-color="#60D669"/></linearGradient><linearGradient id="paint1_linear_2269_28879" x1="1000" y1="1993.39" x2="1000" y2="0" gradientUnits="userSpaceOnUse"><stop stop-color="#F9F9F9"/><stop offset="1" stop-color="white"/></linearGradient><clipPath id="clip0_2269_28879"><rect width="20" height="20" fill="white"/></clipPath></defs></svg>
					</a>
					<label class="compare-label" for="pro_{{ (!empty($projects->id))? $projects->id : 0}}">
					  <input {{(in_array($projects->id, $comp_item))? 'checked="checked"':''}} type="checkbox" class="form-check-input" id="pro_{{ (!empty($projects->id))? $projects->id : 0}}" onclick="add_to_compair({{ (!empty($projects->id))? $projects->id : 0}}, 'project')"> 
					  <label style="color: black;" for="pro_{{ (!empty($projects->id))? $projects->id : 0}}">Compare</label>
					</label>
				</div>
    	<p class="fs-14 lh-20 mb-2 font-captal">{{ (!empty($projects->community_id))? get_sub_community_data($projects->community_id)->name.',' : ''}} 
					{{ (!empty($projects->city_id))? get_community_data($projects->city_id)->name.',' : ''}} 
					{{ (!empty($projects->state_id))? get_city_data($projects->state_id)->name : ''}}</p>
    	<h6 class="t-heading text-start mb-8">{{(!empty($projects->ProjectName))? $projects->ProjectName : ''}}</h6>
    	<div class="all_p_left pt-0">
    	    <?php 
                $desc = strip_tags($projects->Description, '<p>');
                $desc = str_replace('<p></p>', '', str_replace('<p>&nbsp;</p>', '', $desc)); 
                $active_read_more= 0;
            ?>
            <div id="show_info">
			<?php if(!empty($desc)){ $des_len = strlen($desc); echo substr($desc, 0, 500); } if($des_len > 500){ $active_read_more= 1; echo '..';} ?>
			@if($active_read_more == 1)
				<a href="#about_project" id="read_more" class="c-light fw-600">Read More</a>
			@endif
			</div>
            <div id="hide_info" style="display:none;">
				<?php echo $desc; ?>
				<a href="#about_project" class="c-light fw-600" style="display:none;" id="read_less">Read Less</a>
			</div>
    	</div>
	    <div class="btn-group m-hide">
	        <button class="btn btn-black-1 request_info">Request for info</button>
	        <button class="btn border p-36 ml-12 fw-600" data-bs-toggle="modal" data-bs-target="#schedule_tour">Schedule tour</button>
			<!--<a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{$url}}" class="btn light-btn p-25 ml-12 m-hide-only"><svg width="20" height="22" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.59 12.51L13.42 16.49M13.41 5.51L6.59 9.49M19 4C19 5.65685 17.6569 7 16 7C14.3431 7 13 5.65685 13 4C13 2.34315 14.3431 1 16 1C17.6569 1 19 2.34315 19 4ZM7 11C7 12.6569 5.65685 14 4 14C2.34315 14 1 12.6569 1 11C1 9.34315 2.34315 8 4 8C5.65685 8 7 9.34315 7 11ZM19 18C19 19.6569 17.6569 21 16 21C14.3431 21 13 19.6569 13 18C13 16.3431 14.3431 15 16 15C17.6569 15 19 16.3431 19 18Z" stroke="#141414" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>-->
        </div>
		<div class="w-100 m-show-only">
	        <button class="btn mp-26 bg-black m-w-100 request_info">Request for info</button>
	        <button class="btn btn-outline p-36 mmt-20 mp-26 bold m-w-100 mmt-15 fs-16 lh-24 fw-600" data-bs-toggle="modal" data-bs-target="#schedule_tour">Schedule tour</button>
        </div>
    </div>

	<div class="container p-0 m-w-100">
		<div class="section2-sp section1-sp mpl-16 mpr-16 project-desc mpt-24 mpb-20 pt-72">
			<div class="row pl-190 mp-0 mp-0">
				<div class="col-12 col-sm-12 col-md-6 col-xl-6 col-xxl-5 mpl-0 mpr-0 mpb-28 pb-32 pl-14 pr-0">
					<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
					<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" fill="#F7F7F7"/>
					<mask id="mask0_650_1180" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="7" y="9" width="22" height="18">
					<path d="M27 23.5V25.5M10 12C10 11.6022 10.158 11.2206 10.4393 10.9393C10.7206 10.658 11.1022 10.5 11.5 10.5H24.5C24.8978 10.5 25.2794 10.658 25.5607 10.9393C25.842 11.2206 26 11.6022 26 12V17.5H10V12ZM9 23.5V25.5V23.5Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M20.5 15H15.5C15.1022 15 14.7206 15.158 14.4393 15.4393C14.158 15.7206 14 16.1022 14 16.5V17.5H22V16.5C22 16.1022 21.842 15.7206 21.5607 15.4393C21.2794 15.158 20.8978 15 20.5 15Z" fill="#555555" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M8 19C8 18.6022 8.15804 18.2206 8.43934 17.9393C8.72064 17.658 9.10218 17.5 9.5 17.5H26.5C26.8978 17.5 27.2794 17.658 27.5607 17.9393C27.842 18.2206 28 18.6022 28 19V23.5H8V19Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
					</mask>
					<g mask="url(#mask0_650_1180)">
					<path d="M6 6H30V30H6V6Z" fill="#545454"/>
					</g>
					<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" stroke="#CBCBCB"/>
					</svg>
					<span class="inline-grid">
						<span class="fs-14 fs-c-light-1">Bedrooms:</span>
						<span class="fs-16 lh-24">From <?php echo bedroom($projects->bedroom, 0); ?></span>
					</span>
				</div>
				<div class="col-12 col-sm-12 col-md-6 col-xl-6 col-xxl-5 mpl-0 mpr-0 mpb-28 pb-32 pl-14 pr-0">
					<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" fill="#F7F7F7"/>
						<path d="M15 28H21C26 28 28 26 28 21V15C28 10 26 8 21 8H15C10 8 8 10 8 15V21C8 26 10 28 15 28Z" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M24 12L12 24" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M24 16V12H20" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M12 20V24H16" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
						<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" stroke="#CBCBCB"/>
					</svg>
					<span class="inline-grid">
						<span class="fs-14 fs-c-light-1">Built up area:</span>
						<span class="fs-16 lh-24">From <?php 
							if(!empty($projects->area_size)){ $projects->area_size = $projects->area_size; }else{ $projects->area_size = 2; }
							$asize_id = get_area_size_id($projects->area_size); ?>
							{{ $projects->area}} {{(!empty($asize_id->name))? $asize_id->name : '' }} @if(!empty($projects->area_end)) To {{ $projects->area_end}} {{(!empty($asize_id->name))? $asize_id->name : '' }} @endif</span>
					</span>
				</div>
				<div class="col-12 col-sm-12 col-md-6 col-xl-6 col-xxl-5 mpl-0 mpr-0 mpb-28 pb-32 pl-14 pr-0">
					<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
					<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" fill="#F7F7F7"/>
					<path d="M12.7439 21.5294H13.7572C13.8796 21.5294 13.9353 21.4447 13.9019 21.3116L11.508 13.2161C11.4746 13.1072 11.4078 13.0588 11.3076 13.0588H10.0049C9.90464 13.0588 9.83784 13.1072 9.80443 13.2161L7.42166 21.3116C7.38825 21.4447 7.44393 21.5294 7.5664 21.5294H8.57964C8.67985 21.5294 8.74666 21.481 8.78006 21.3721L9.12523 20.1257C9.13636 20.0773 9.16977 20.0652 9.20317 20.0652H12.1204C12.1538 20.0652 12.1872 20.0773 12.1983 20.1257L12.5435 21.3721C12.5769 21.481 12.6437 21.5294 12.7439 21.5294ZM9.4704 18.8793L10.6172 14.7651C10.6395 14.7046 10.6841 14.7046 10.7063 14.7651L11.8532 18.8793C11.8643 18.9398 11.842 18.964 11.7975 18.964H9.52607C9.48153 18.964 9.45926 18.9398 9.4704 18.8793Z" fill="#545454"/>
					<path d="M20.3648 14.0753V13.2525C20.3648 13.1314 20.298 13.0588 20.1866 13.0588H15.2652C15.1539 13.0588 15.087 13.1314 15.087 13.2525V21.3358C15.087 21.4568 15.1539 21.5294 15.2652 21.5294H20.1866C20.298 21.5294 20.3648 21.4568 20.3648 21.3358V20.513C20.3648 20.3919 20.298 20.3193 20.1866 20.3193H16.4454C16.4009 20.3193 16.3786 20.283 16.3786 20.2467V17.9355C16.3786 17.8871 16.412 17.8629 16.4454 17.8629H18.9396C19.0509 17.8629 19.1177 17.7903 19.1177 17.6693V16.8464C19.1177 16.7254 19.0509 16.6528 18.9396 16.6528H16.4454C16.4009 16.6528 16.3786 16.6165 16.3786 16.5802V14.3415C16.3786 14.2931 16.4009 14.2689 16.4454 14.2689H20.1866C20.298 14.2689 20.3648 14.1963 20.3648 14.0753Z" fill="#545454"/>
					<path d="M21.8545 21.5294H24.5268C26.1302 21.5294 27.1768 20.5614 27.1768 19.0488V15.5395C27.1768 14.0269 26.1302 13.0588 24.5268 13.0588H21.8545C21.7432 13.0588 21.6764 13.1314 21.6764 13.2525V21.3358C21.6764 21.4568 21.7432 21.5294 21.8545 21.5294ZM22.968 20.2467V14.3415C22.968 14.2931 22.9903 14.2689 23.0348 14.2689H24.5714C25.373 14.2689 25.8852 14.8498 25.8852 15.7694V18.8309C25.8741 19.7385 25.3619 20.3193 24.5825 20.3193H23.0348C22.9903 20.3193 22.968 20.2951 22.968 20.2467Z" fill="#545454"/>
					<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" stroke="#CBCBCB"/>
					</svg>
					<span class="inline-grid">
					<span class="fs-14 fs-c-light-1">Price From:</span>
					<span class="fs-16 lh-24"><?php $ask_price = (!empty($projects->askprice))? $projects->askprice : ''; ?>
						@if($ask_price == 'yes') 
									{{($projects->askprice == 'yes')? 'Ask For Price' : '' }} 
						@else
						<?php $curr_id = (!empty($projects->currency_id))? get_currency_id($projects->currency_id) : ''; ?>
						{{(!empty($curr_id->code))? $curr_id->code : ''}} {{ (!empty($projects->price))? number_format($projects->price) : ''}} @if(!empty($projects->price_end)) To <?php $curr_id = (!empty($projects->currency_id))? get_currency_id($projects->currency_id) : ''; ?>
						{{(!empty($curr_id->code))? $curr_id->code : ''}} {{ (!empty($projects->price_end))? $projects->price_end : ''}}  @endif
						@endif</span>
					</span>
				</div>
				@if(!empty($location->floor_number))
					<div class="col-12 col-sm-12 col-md-6 col-xl-6 col-xxl-5 mpl-0 mpr-0 mpb-28 pb-32 pl-14 pr-0">
						<span class="inline-grid">
							<span class="fs-14 fs-c-light-1">Number of Floors:</span> 
							<span class="fs-16 lh-24">{{$location->floor_number}}</span>
						</span>
					</div>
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
					<div class="col-12 col-sm-12 col-md-6 col-xl-6 col-xxl-5 mpl-0 mpr-0 mpb-28 pb-32 pl-14 pr-0">
						<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" fill="#F7F7F7"/>
						<path d="M14 8V11" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M22 8V11" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M9.5 15.09H26.5" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M28 25C28 25.75 27.79 26.46 27.42 27.06C26.73 28.22 25.46 29 24 29C22.99 29 22.07 28.63 21.37 28C21.06 27.74 20.79 27.42 20.58 27.06C20.21 26.46 20 25.75 20 25C20 22.79 21.79 21 24 21C25.2 21 26.27 21.53 27 22.36C27.62 23.07 28 23.99 28 25Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M22.4395 25L23.4295 25.99L25.5594 24.02" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M27 14.5V22.36C26.27 21.53 25.2 21 24 21C21.79 21 20 22.79 20 25C20 25.75 20.21 26.46 20.58 27.06C20.79 27.42 21.06 27.74 21.37 28H14C10.5 28 9 26 9 23V14.5C9 11.5 10.5 9.5 14 9.5H22C25.5 9.5 27 11.5 27 14.5Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M17.9945 19.7H18.0035" stroke="#545454" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M14.2953 19.7H14.3043" stroke="#545454" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M14.2953 22.7H14.3043" stroke="#545454" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
						<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" stroke="#CBCBCB"/>
						</svg>
						<span class="inline-grid">
							<span class="fs-14 fs-c-light-1">Completion Date:</span>
							<span class="fs-16 lh-24">{{@$val}} </p></span>
						</span>
					</div>
					@endif
					<div class="col-12 col-sm-12 col-md-6 col-xl-6 col-xxl-5 mpl-0 mpr-0 mpb-28 pb-0 pl-14 pr-0">
					<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
					<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" fill="#F7F7F7"/>
					<path d="M12.73 25.7C13.55 24.82 14.8 24.89 15.52 25.85L16.53 27.2C17.34 28.27 18.65 28.27 19.46 27.2L20.47 25.85C21.19 24.89 22.44 24.82 23.26 25.7C25.04 27.6 26.49 26.97 26.49 24.31V13.04C26.5 9.01 25.56 8 21.78 8H14.22C10.44 8 9.5 9.01 9.5 13.04V24.3C9.5 26.97 10.96 27.59 12.73 25.7Z" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M14.0961 17H14.1051" stroke="#545454" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M16.8984 17H22.3984" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M14.0961 13H14.1051" stroke="#545454" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
					<path d="M16.8984 13H22.3984" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
					<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" stroke="#CBCBCB"/>
					</svg>
					<span class="inline-grid">
						<span class="fs-14 fs-c-light-1">Refrence No:</span>
						<span class="fs-16 lh-24">{{$project_type}}{{$projects->id}}</span>
					</span>
					</div>
			</div>
		</div>
	</div>
    <div class="clearfix"></div>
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
								<input type="text" name="first_name" id="first_name" required />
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
								<input type="email" name="email" id="email" required />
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
								<select name="contact_type" class="form-select" required>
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
                        <div class="col-11">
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
	
	@if(!empty($faci))
		<div class="plr-230 mpl-16 mpr-16 mpb-40 pt-62 m-pt-0">
		<p class="fs-24 lh-32 pb-12 mb-0">Amenities</p>
		<div class="pb-8 mpb-10">
		<?php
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
				$swpool = 'Swimming Pool ';
				if(!empty($faci->swimming_pool_private)){ $swpool .= ' Private '; }
				if(!empty($faci->swimming_pool_communal)){ $swpool .= 'Communal '; }
				if(!empty($faci->swimming_pool_overflow)){ $swpool .='Overflow '; }
				if(!empty($faci->swimming_pool_heated)){ $swpool .='Temperature Control '; }
				if(!empty($faci->swimming_pool_infinity)){ $swpool .='Infinity '; }
				if(!empty($faci->swimming_pool_cooled)){ $swpool .='Cooled '; }
				if(!empty($faci->swimming_pool_standard)){ $swpool .='Standard '; }
				if(!empty($faci->swimming_pool_both)){ $swpool .='Both'; }
				$fac_arr[] = $swpool;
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
		$i =1;
		$facilities = '';
		?>
			<div class="row">
			<?php
			$rm_fac = [];
			foreach($fac_arr as $fac){
				if(!empty($fac)){
				if($i <=6){
					if($i%3 == 0){ $fcl = 'pr-0 pl-0 mpl-0 mpr-0';}else{$fcl = 'pr-15 pl-0 mpl-0 mpr-0';}
					?>
					<div class="col-12 col-sm-6 col-md-4 col-lg-4 col-xl-4 col-xxl-4 pb-14 mpb-12 {{$fcl}}">
						<div class="lightbg">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M18 6L6 18" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M18 10V6H14" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M6 14V18H10" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
							<span class="fs-16 lh-24 fw-400">{{$fac}}</span>
						</div>
					</div>
					<?php 
				}else{
					if($i%3 == 0){ $fcl = 'pr-0 pl-0 mpl-0 mpr-0';}else{$fcl = 'pr-15 pl-0 mpl-0 mpr-0';}
					$rm_fac[] = $i;
					$facilities .= '<div class="col-lg-4 col-md-4 pb-14 mpb-12 '.$fcl.'">
									<div class="lightbg">
										<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M18 6L6 18" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M18 10V6H14" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M6 14V18H10" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
										</svg>
										<span class="fs-16">'. $fac .'</span>
									</div>
								</div>';
				}
				$i++;
			}
			}
			?>
			</div>
			<div id="show_more_am" style="display:none">
				<div class="row">
					<?php echo $facilities; ?>
				</div>
			</div>
		</div>
		<a class="btn btn-light" id="show_more_am_btn" role="button">See {{count($rm_fac)}} amenities <svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.0254 0.941684L15.0837 6.00002L10.0254 11.0583" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.916016 6L14.941 6" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
		</div>
	@endif
		<?php 
		  $items1 ='';
          $g_ids = (!empty($projects->floor_media_ids))? $projects->floor_media_ids : '';  ?>
          @if($g_ids !='')
            <div class="plr-230 pt-48 mpl-16 mpr-16 m-pt-0">
			<div class="bg-light-1 p-16" style="border: 0px;">
				<p class="fs-18 m-0 fw-400 lh-28" id="floor_plan">Floor Plan
				  <button class="btn-light fs-16 mml-30 pull-right open_all_floor mb-12" type="button">See all floor plans</button>
		</p>
			</div>
				<?php
				$gallery = array();
				if (strpos($g_ids, ',') !== false) {
					$gallery = explode(",",$g_ids);
				}else{
				   $gallery[] = $g_ids; 
				}
				$gallerys = \App\Models\Media::whereIn('id',$gallery)->first();
				$pg = 1;
				?>
                @if(!empty($gallerys->path))
					<!--<a class="image-popup-vertical-fit open_all_floor" href="{{ url('/')}}/public/upload/media/{{ $gallerys->path}}">
						<!--<img class="img-responsive lazyload" data-src="{{ url('/')}}/public/upload/media/{{ $gallerys->path}}" />-->
						<!--<div class="crop floor_image" style="background-image:url('{{ url('/')}}/public/upload/media/{{ $gallerys->path}}')"></div>
					</a>-->
                @endif
				<?php 
				$gallerys1= \App\Models\Media::whereIn('id',$gallery)->orderBy('media_order')->get(); 
				?>
				@if(!$gallerys1->isEmpty())
					@foreach($gallerys1 as $gallery_img)
						<?php
						if(file_exists(public_path().'/upload/media/'.$gallery_img->path)){
							$items1 .= "{src: '".url('/public/upload/media/'.$gallery_img->path)."'},"; 
						}
						?>
					@endforeach
				@endif
          </div>
          @endif
		<?php $ls_ids = (!empty($location->lifestyle_id))? $location->lifestyle_id : ''; ?>
		@if($ls_ids !='')  
		<div class="plr-230 pt-48 mp-0 m-pt-40 pb-20 mpl-16 mpr-16">
			<p class="fs-24 mb-0 pb-12 lh-32 lifestyle">Lifestyle</p>
			<div class="row pt-0 pl-0 pr-0">
			<?php 
				$life_styles = array();
				if (strpos($ls_ids, ',') !== false) {
					$life_styles = explode(",",$ls_ids);
				}else{
				   $life_styles[] = $ls_ids; 
				}
				$l=1;
				foreach(array_filter($life_styles) as $life){
					$lifestyle = get_lifestyle_id($life);
					$ln =  (!empty($lifestyle->name))? $lifestyle->name : '';
					$thumb_img = (!empty($lifestyle->thumb_img))? $lifestyle->thumb_img : URL::asset('public/assets/img/Frame 1021.png');
					
					if($ln != ''){ 
					$pcl = ($l % 2 == 0)? 'pl-10 mpl-6 pr-0' : 'pl-0 pr-10 mpr-6';
					?>
					<div class="col-6 mb-20 mmb-12 {{$pcl}}">
						<div class="bg-light-2 mh-100">
							<div class="fs-20 mfs-18 fs-c-black row">
								<div class="col-12 col-sm-6 col-md-4 col-lg-6 col-xl-4 col-xxl-4 p-0">
									<img class="img-responsive life-img" src="{{$thumb_img}}" />
								</div>
								<div class="col-12 col-sm-6 col-md-8 col-lg-6 col-xl-8 col-xxl-8 relative mpt-8 mpb-8 mpl-12 mpr-12">
									<div class="m-block p_center fs-18 fw-400">{{$ln}}</div>
								</div>
							</div>
						</div>
					</div>
					<?php
					}
					$l++;
				}
			?>
			</div>
		</div>
		@endif
		<div id="downloadBro" class="plr-230 pt-40 mp-0 mpl-16 mpr-16 zcwf_lblLeft downloadBro">
			{!! Form::open(array('role'=>'form', 'id'=>'download_broucher_frm', 'name'=>'brochureform_name', 'enctype' => 'multipart/form-data')) !!}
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
				<div class="bg-light b-radius-4 mpt-40">
					<h5 class="fs-24 lh-32 m-0 pb-16">Enter your details to download the brochure</h5>
					<div class="row">
						<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 pl-0 pr-12 mpb-8 m-pr-0 relative">
								<input type='text' id='Last_Name' aria-required='true' aria-label='Last Name' name='Last Name' placeholder="Full Name" class="input-white" aria-valuemax='80' maxlength='80' required />
								<div id="err_msg3"></div>
						</div>
						<div class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 pl-0 pr-12 mpb-8 m-pr-0 relative">
								<input type='email' ftype='email' autocomplete='false' id='Email' aria-required='false' aria-label='Email' name='Email' placeholder="Enter your email address" class="input-white" aria-valuemax='100' crmlabel='' maxlength='100' required />
								<div id="err_msg1"></div>
						</div>
						<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 pl-0 pr-12 mpb-8 m-pr-0 relative">
								<input type='text' id='Phone' aria-required='false' aria-label='Phone' name='Phone' placeholder="123 452 5344" class="input-white" aria-valuemax='30' maxlength='30' />
								<span id="valid-msg" class="hide"></span>
								<span id="error-msg" class="hide"></span>
						</div>
						<div class="col-12 col-sm-2 col-md-2 col-xl-2 col-xxl-2 p-0">
							<button type='submit' id='formsubmit' role='button' class='formsubmit zcwf_button btn bg-black text-white pull-right w-100' aria-label='Submit' title='Submit'><i id="d_spinn" class="fa fa-spinner fa-spin" style="display:none"></i> Download</button>
						</div>
					</div>
				</div>
				<input type="hidden" id="bro_message" name="bro_message" value="">
			{!! Form::close() !!}
		</div>	
    <?php 
        $i=1;
        $f_sales = \App\Models\Properties::where(['status'=>1, 'project_id'=>$projects->id])->orderBy('id', 'ASC')->get()->take(4); 
    ?>
    @if($f_sales->isNotEmpty())
    <div class="plr-230 pt-64 mpl-16 mpr-16 m-pt-48">
    	<div class="fs-24 lh-32 text-left pb-12 mb-0">Properties in {{(!empty($projects->ProjectName))? $projects->ProjectName : ''}}</div>
    	<div class="row property" id="load_more_data">
	  	    @foreach($f_sales as $item)
    		<div class="col-12 col-xl-6 col-md-6 col-xxl-6 col-sm-12 col-xs-12 pb-24 mpb-16 {{($i % 2)? 'pl-0 pr-12' :'pl-12 pr-0'}} mpr-0 mpl-0">
				<?php echo property_item_marketing($item); ?>	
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
    		    <button onclick="load_more_property()" class="btn border p-36" id="read-more-sp1">View Properties</button>
    		</center>
    </div>
    @endif
	<?php $property_plans = array(); ?>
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
		@endif
	@endif
	@if(count($property_plans)>0)
	  <div class="plr-230 pt-65 mpt-0 mpl-16 mpr-16">
		<p class="fs-24 mb-12 m-pt-48 pay" id="payment_plan">Payment Plans</p>
		<div class="row">
			@foreach($property_plans as $plan)
			@if(!empty($plan->name))
			<div class="col plan-item">
				<div class="row">
					<div class="col-auto pl-0 pr-12">
						@if(!empty($plan->percentage))
							<div class="percentage">
							{{str_replace('%', '', $plan->percentage)}}%
							</div>
						@endif
					</div>
					<div class="col-8 p-0">
						<b>{{ $plan->name}} </b>
						<p class="m-0">On sigining Reservation Contract</p>
					</div>
				</div>
			</div>
			@endif
			@endforeach
		</div>
	  </div>
	@endif
	<?php
	$aa_ids = (!empty($projects->agent_id))? $projects->agent_id : '';
	$id_agents = array();
	if (strpos($aa_ids, ',') !== false) {
		$id_agents = explode(",",$aa_ids);
	}else{
	   $id_agents[] = $aa_ids; 
	}
	$agent_html = '';
	$a_emails = '';
	$aemail = array();
	foreach($id_agents as $agent_id){
		$agent= getUserInfo($agent_id);
		if(!empty($agent->image_icon)){ 
			$agent_img = 'members/'.$agent->image_icon.'-s.jpg'; 
		}else{ 
			$agent_img = 'no-image.png'; 
		}
		$a_img = url('/public/upload/').'/'.$agent_img;
		$a_name  =(!empty($agent->full_name))? $agent->full_name: '';
		$a_email =(!empty($agent->email))? $agent->email :'';
		if(!empty($a_email)){
			$aemail[] = $a_email;
		}
		$a_emails .= $a_email.',';
		$a_phone =(!empty($agent->mobile_phone))? $agent->mobile_phone: '';
		$agent_html .= '<div class="clearfix"></div>
		<div class="row pt-20 mpt-10">
			<div class="col-12 col-lg-8">
					<img class="pull-left m-hide" src="'. $a_img .'"  alt="'. $a_name .'" style="margin-right: 10px;width:64px; height:64px;border-radius: 100px;" />
					<p class="fs-18 mb-0 lh-28 fw-600 m-hide">'. $a_name .' 
					<p class="fs-16 fw-400 lh-24 fs-c-light mb-0 m-hide">Sales Agent</p></p>
					<div class="row m-show-only">
					<div class="col-3 p-0">
					<img class="pull-left" src="'. $a_img .'"  alt="'. $a_name .'" style="margin-right: 10px;width:64px; height:64px;border-radius: 100px;" />
					</div>
					<div class="col-9 p-0">
					<p class="fs-18 mb-0 lh-28 fw-600">'. $a_name .' 
					<p class="fs-16 fw-400 lh-24 fs-c-light mb-0">Sales Agent</p>
					<div class="fs-16 lh-24 fw-400 c-light" style="margin-bottom: 4px;">
						<svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M12.75 14.375H5.25C3 14.375 1.5 13.25 1.5 10.625V5.375C1.5 2.75 3 1.625 5.25 1.625H12.75C15 1.625 16.5 2.75 16.5 5.375V10.625C16.5 13.25 15 14.375 12.75 14.375Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M12.75 5.75L10.4025 7.625C9.63 8.24 8.3625 8.24 7.59 7.625L5.25 5.75" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						</svg> <a class="link" href="mailto:'.$a_email.'">'. $a_email .'</a>
					</div>
					<div class="clearfix"></div>
					<div class="fs-16 fw-400 lh-24 fs-c-light">
						<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M16.4775 13.7475C16.4775 14.0175 16.4175 14.295 16.29 14.565C16.1625 14.835 15.9975 15.09 15.78 15.33C15.4125 15.735 15.0075 16.0275 14.55 16.215C14.1 16.4025 13.6125 16.5 13.0875 16.5C12.3225 16.5 11.505 16.32 10.6425 15.9525C9.78 15.585 8.9175 15.09 8.0625 14.4675C7.2 13.8375 6.3825 13.14 5.6025 12.3675C4.83 11.5875 4.1325 10.77 3.51 9.915C2.895 9.06 2.4 8.205 2.04 7.3575C1.68 6.5025 1.5 5.685 1.5 4.905C1.5 4.395 1.59 3.9075 1.77 3.4575C1.95 3 2.235 2.58 2.6325 2.205C3.1125 1.7325 3.6375 1.5 4.1925 1.5C4.4025 1.5 4.6125 1.545 4.8 1.635C4.995 1.725 5.1675 1.86 5.3025 2.055L7.0425 4.5075C7.1775 4.695 7.275 4.8675 7.3425 5.0325C7.41 5.19 7.4475 5.3475 7.4475 5.49C7.4475 5.67 7.395 5.85 7.29 6.0225C7.1925 6.195 7.05 6.375 6.87 6.555L6.3 7.1475C6.2175 7.23 6.18 7.3275 6.18 7.4475C6.18 7.5075 6.1875 7.56 6.2025 7.62C6.225 7.68 6.2475 7.725 6.2625 7.77C6.3975 8.0175 6.63 8.34 6.96 8.73C7.2975 9.12 7.6575 9.5175 8.0475 9.915C8.4525 10.3125 8.8425 10.68 9.24 11.0175C9.63 11.3475 9.9525 11.5725 10.2075 11.7075C10.245 11.7225 10.29 11.745 10.3425 11.7675C10.4025 11.79 10.4625 11.7975 10.53 11.7975C10.6575 11.7975 10.755 11.7525 10.8375 11.67L11.4075 11.1075C11.595 10.92 11.775 10.7775 11.9475 10.6875C12.12 10.5825 12.2925 10.53 12.48 10.53C12.6225 10.53 12.7725 10.56 12.9375 10.6275C13.1025 10.695 13.275 10.7925 13.4625 10.92L15.945 12.6825C16.14 12.8175 16.275 12.975 16.3575 13.1625C16.4325 13.35 16.4775 13.5375 16.4775 13.7475Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10"/>
						</svg> <a class="link" href="tel:'.$a_phone.'">'. $a_phone .'</a>
					</div>
					</div>
					</div>
			</div>
			<div class="col-lg-4 pull-right m-hide">
					<div class="fs-16 lh-24 fw-400 pull-right text-end c-light" style="margin-bottom: 4px;">
						<svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M12.75 14.375H5.25C3 14.375 1.5 13.25 1.5 10.625V5.375C1.5 2.75 3 1.625 5.25 1.625H12.75C15 1.625 16.5 2.75 16.5 5.375V10.625C16.5 13.25 15 14.375 12.75 14.375Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M12.75 5.75L10.4025 7.625C9.63 8.24 8.3625 8.24 7.59 7.625L5.25 5.75" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						</svg> <a class="link" href="mailto:'.$a_email.'">'. $a_email .'</a>
					</div>
					<div class="clearfix"></div>
					<div class="fs-16 fw-400 lh-24 fs-c-light pull-right text-end c-light">
						<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M16.4775 13.7475C16.4775 14.0175 16.4175 14.295 16.29 14.565C16.1625 14.835 15.9975 15.09 15.78 15.33C15.4125 15.735 15.0075 16.0275 14.55 16.215C14.1 16.4025 13.6125 16.5 13.0875 16.5C12.3225 16.5 11.505 16.32 10.6425 15.9525C9.78 15.585 8.9175 15.09 8.0625 14.4675C7.2 13.8375 6.3825 13.14 5.6025 12.3675C4.83 11.5875 4.1325 10.77 3.51 9.915C2.895 9.06 2.4 8.205 2.04 7.3575C1.68 6.5025 1.5 5.685 1.5 4.905C1.5 4.395 1.59 3.9075 1.77 3.4575C1.95 3 2.235 2.58 2.6325 2.205C3.1125 1.7325 3.6375 1.5 4.1925 1.5C4.4025 1.5 4.6125 1.545 4.8 1.635C4.995 1.725 5.1675 1.86 5.3025 2.055L7.0425 4.5075C7.1775 4.695 7.275 4.8675 7.3425 5.0325C7.41 5.19 7.4475 5.3475 7.4475 5.49C7.4475 5.67 7.395 5.85 7.29 6.0225C7.1925 6.195 7.05 6.375 6.87 6.555L6.3 7.1475C6.2175 7.23 6.18 7.3275 6.18 7.4475C6.18 7.5075 6.1875 7.56 6.2025 7.62C6.225 7.68 6.2475 7.725 6.2625 7.77C6.3975 8.0175 6.63 8.34 6.96 8.73C7.2975 9.12 7.6575 9.5175 8.0475 9.915C8.4525 10.3125 8.8425 10.68 9.24 11.0175C9.63 11.3475 9.9525 11.5725 10.2075 11.7075C10.245 11.7225 10.29 11.745 10.3425 11.7675C10.4025 11.79 10.4625 11.7975 10.53 11.7975C10.6575 11.7975 10.755 11.7525 10.8375 11.67L11.4075 11.1075C11.595 10.92 11.775 10.7775 11.9475 10.6875C12.12 10.5825 12.2925 10.53 12.48 10.53C12.6225 10.53 12.7725 10.56 12.9375 10.6275C13.1025 10.695 13.275 10.7925 13.4625 10.92L15.945 12.6825C16.14 12.8175 16.275 12.975 16.3575 13.1625C16.4325 13.35 16.4775 13.5375 16.4775 13.7475Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10"/>
						</svg> <a class="link" href="tel:'.$a_phone.'">'. $a_phone .'</a>
					</div>
			</div>
		</div>';
	}
	$ag_email = '';
	if(!empty($aemail)){
		$ag_email = count($aemail);
	}
	?>
	@if($ag_email !='')	
	<div class="plr-230 pt-46 m-pt-48 mpl-16 mpr-16 pb-97 mpb-40">
		<div class="row">
			<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6 p-0">
					<p class="fs-24 lh-32 fw-600 fs-c-black pb-14 mb-0">Contact our property expert</p>
			</div>
			<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6 p-0">
			<a class="btn-light fs-16 pull-right" href="mailto:{{$a_emails}}">Email Agent</a>
			</div>
		</div>
		<?php echo $agent_html; ?>
	</div>
	@endif
	
	<div class="row border-bottom border-top pl-64 pr-64 mpl-16 mpr-16 pt-48 pb-48">
		<div class="col-12 col-lg-7 col-sm-12 col-md-7 pl-0 all_p_left pr-14 mpr-0">
			@if(!empty($projects->video_url))
			<div class="video-section mp-0" id="video">
			<?php
		   $video_url = $projects->video_url;
		   $video_url = str_replace('youtu.be/', 'youtube.com/embed/', $video_url);
		   ?>
			   <!-- <p class="text-center">We believe in the power of great creative ideas</p> -->
				<iframe id="videoId" frameborder="0" class="video_frame lazyload" style="min-height: 658px;" scrolling="no" marginheight="0" marginwidth="0" type="text/html" 
				data-src="{{$video_url}}?enablejsapi=1" loading="lazy">
				</iframe>
			</div>
			@endif
		</div>
		<div class="col-12 col-sm-12 col-md-5 col-xl-5 col-xxl-5 mp-0 pl-50 pr-0 m-pl-0 mpt-40">
			<div class="br-16 p-24 mp-16" style="border: 1px solid #E2E2E2;" id="enq_error">
			<h1 class="t-heading text-start f-play" style="margin-bottom: 4px;">{{(!empty($projects->ProjectName))? $projects->ProjectName : ''}}</h1>
			<strong class="bold block">Request for info of your favourite property</strong>
			<p class="proj-note">Please fill in all the fields marked with <span style="color:#D09125">*</span></p>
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
			<div class="form-control border-0 pt-20">
				<label>Name <span style="color:#D09125;">*</span></label>
				<input type="text" class="form-control" id="name_focus" name="name" value="{{old('name')}}" style="border-radius: 4px !important;" required> 
			</div>
			<div class="form-control border-0">
				<label>Phone Number <span style="color:#D09125;">*</span></label>
				<input type="text" class="form-control" id="phone1" name="phone"  value="{{old('phone')}}" style="border-radius: 4px !important;" required>
			</div>
			<div class="form-control border-0">
				<label>Email address<span style="color:#D09125;">*</span></label>
				<input type="email" class="form-control" name="email" value="{{old('email')}}" style="border-radius: 4px !important;" required> 
			</div>
			
			<div class="form-control border-0">
				<label>Your Message <span style="color:#D09125;">*</span></label>
				<textarea class="form-control" id="message" name="message" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height:60px; border-radius: 4px !important;" required>{{old('message')}}</textarea>
			</div>
			<div class="form-control border-0 p-0">
			<div class="form-check pb-20">
				<input type="checkbox" class="form-check-input" name="term" checked value="1" id="agreed" required>
				<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="text-black">Terms & Conditions</a> and <a href="{{url('/privacy-policy')}}" class="text-black">Privacy Policy</a></label>
			</div>
			</div>
			<div class="form-control border-0 pb-0">
				<button type="submit" class="btn black-btn w-100 mw-full mp-37">Request for Info</button>
			</div>
		{!! Form::close() !!}
		</div>
		</div>
	</div>
	
	@if(!empty($developer))
	<div class="plr-230 pt-80 mpl-16 mpr-16 pb-40 mpt-40">
		<div class="">
			<p class="fs-24 lh-32 fs-c-black mb-0">Developer
			<a class="btn-light fs-16 lh-24 pull-right" href="{{url('/developers')}}">		
				View all developers
			</a>
</p>
		</div>
		<div class="pt-12">
			<div class="w-100">
				@if(!empty($developer->image))
					<img class="pull-left lazyload dev_img mb-0" data-src="{{ URL::asset('public/upload/developers/'.$developer->image.'.webp') }}" alt="{{$developer->name}}" >
				@else
					<img class="pull-left lazyload dev_img mb-0" data-src="{{ URL::asset('public/site_assets/img/agent_default.jpg') }}" alt="{{$developer->name}}" >
				@endif
				<p class="dev_desc m-0" id="DeveloperDescripton">
					{{(!empty($developer->name))? $developer->name : ''}}
					<span class="fs-16 fw-400 lh-24 c-light mb-0 pt-6 mpb-10">{{num_property_bydeveloperid($developer->id)}} Properties and {{num_project_bydeveloperid($developer->id)}} Project</span>
</p>
			</div><div class="clearfix"></div>
			<div class="pt-15 m-0 pb-18 mpt-0">
				@if(!empty($developer->informations))
					<?php 
					$desc = (!empty($developer->informations))? $developer->informations : '';
					//$info_count = strlen($dev_info);
					//echo substr($dev_info, 0, -1).'.';
					$desc_len = strlen($desc);
					$active_read_more = 0;
					?>
				@endif
				<div id="show_info3" class="fs-light-18">
				<?php 
				if(!empty($desc)){ 
					echo substr(strip_tags($desc), 0, 250); 
					if($desc_len > 250){ 
						echo '..'; 
						$active_read_more = 1; 
					} 
				} 
				?></div>
				<div id="hide_info3" class="fs-light-18" style="display:none;"><?php echo $desc; ?></div>
				@if($active_read_more == 1)
				<a href="#DeveloperDescripton" class="fw-600 pt-10 text-black lh-28" id="read_more3">Read More</a>
				@endif
				<a href="#DeveloperDescripton" class="text-black fw-600 lh-28" style="display:none;" id="read_less3">Read Less</a>
			</div>
			<a href="{{url('/developers/'.$developer->seo_slug)}}" style="width: fit-content;" class="btn bg-black">View developer properties</a>
		</div>
	</div>
	@endif
	
	<div class="clearfix"></div>
    <div class="plr-230 pt-64 mp-0 mpb-40 m-pt-40=8">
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
        		<div class="pb-20 mpb-12 mpl-16 mpr-16">
        			<p class="fs-24 lh-32 mb-0">Location
					<a class="btn-light fs-16 pull-right lh-24" href="{{url('/locations')}}">View all locations</a>
			</p>
        		</div>
        		<div class="pb-69 mpl-16 mpr-16 mpb-0 mpt-0" id="location_description">
					@if(!empty($comm->img))
						<?php $l_img = URL::asset('/public/upload/locations/medium/'.$comm->img); $l_style='';?> 
					@else
						<?php 
					$l_img = URL::asset('public/upload/gallery/default_property.gif');
					$l_style = 'background-position: center;';
					?>
					@endif
					<?php 
        		    $loca_name = (!empty($comm->seo_slug))? url('/').'/dubai/'.$comm->seo_slug : '#';
        		    $loca_url = (!empty($comm->seo_slug))? url('/').'/dubai/all-'.$comm->seo_slug : '#';
        		    ?>
					<div class="crop img-loca" style="{{$l_style}} background-image:url('{{$l_img}}')"></div>
					<p class="text-left fs-36 pt-18 lh-44 mb-0 com">{{$com_name}}</p>
					<?php
					$property_count = 0;
					$project_count =0;
					$sub_community_id = get_sub_community_data($comm->id)->id;
					$property_count = \App\Models\Properties::where(['status'=> 1, 'community_id'=>$projects->community_id])->count();
					$project_count = \App\Models\Projects::where(['status'=> 1, 'community_id'=>$projects->community_id])->count();
					?>
					<p class="fs-16 fw-400 lh-24 pt-6 m-0 fs-c-light"><a class="link" href="{{$loca_url}}">{{$property_count}} Properties and {{$project_count}} Project</a></p>
        			<?php
        			$desc = '';
        			if(!empty($comm->description)){
                	    $desc = str_replace('<p></p>', '', str_replace('<p>&nbsp;</p>', '', $comm->description)); 
                	    $desc_len = strlen($desc);
                	    $active_read_more = 0;
                	}
        			?>
            			<div id="show_info2" class="fs-light-18 pt-10"><?php if(!empty($desc)){ echo substr(strip_tags($desc), 0, 250); if($desc_len > 250){echo '..'; $active_read_more = 1; } } ?></div>
        			    <div id="hide_info2" class="fs-light-18 pt-10" style="display:none;"><?php echo $desc; ?></div>
        			<div class=" m-0 pb-18">    
						@if($active_read_more == 1)
            			<a href="#location_description" class="pt-10 lh-28 text-black fw-600" id="read_more2">Read More</a>
            			@endif
            			<a href="#location_description" class="pt-10 lh-28 text-black fw-600" style="display:none;" id="read_less2">Read Less</a>
        			</div>
        		    
        		    <a href="{{$loca_url}}" class="btn-light-1 pull-left m-hide fw-600">Properties in {{(!empty($comm->name))? ucfirst($comm->name) : 'location'}}</a> 
        		    <a href="{{$loca_url}}" class="btn bg-black m-show-only fw-600">View all Properties in {{(!empty($comm->name))? ucfirst($comm->name) : 'location'}}</a> 
					<!--<a class="pull-left text-center more-like" href="{{$loca_name}}">Know more about location</a>-->
        		</div>
        	@endif
    	@endif
		<div class="clearfix"></div>
    </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="download_broucher" role="dialog">
    <div class="modal-dialog" id="download_dialog">
        <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
              <div class="modal-title">Download Broucher</div>
            </div><div class="modal-body">
					<div id="download_info"></div>
				</div>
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
                  if(res == ''){
					  $('#read-more-sp1').hide();
				  }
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
		$('#show_more_am_btn').on('click', function(){
			$('#show_more_am').toggleClass('show');
		});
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
	
		$('.request_info').on('click', function(){
			$('#name_focus').focus();
		});	
    });
	$( window ).scroll(function() {
		var video = document.getElementById("videoId");
		video.contentWindow.postMessage( '{"event":"command", "func":"pauseVideo", "args":""}', '*');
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
	/*
	$('.open_media').magnificPopup({
		items: [<?php echo $items; ?>],
		gallery: {
			enabled: true,
			navigateByImgClick: true,
			preload: [0,1]
		},
		type: 'image',
		closeOnBgClick: true,
		fixedContentPos: false,
		callbacks: {
			open: function() {
			  $('body').addClass('noscroll');
			},
			close: function() {
			  $('body').removeClass('noscroll');
			}
		}
	});*/
	
	$('.open_all_floor').magnificPopup({
		items: [<?php echo $items1; ?>],
		gallery: {
			enabled: true,
			navigateByImgClick: true,
			preload: [0,1]
		},
		type: 'image',
		closeOnBgClick: true,
		fixedContentPos: false,
		callbacks:{
			open: function() {
			  $('body').addClass('noscroll');
			},
			close: function() {
			  $('body').removeClass('noscroll');
			}
		}
	});
	$(document).ready(function (){
		
		$('#open_media_modal').on('click', function(){
			var media_items = '<?php echo $items; ?>';
			var substr = media_items.split(',');
			var res ='';
			for(var i=0; i< substr.length; i++) {
			  res+='<div class="pb-16"><img src="'+ substr[i] +'" class="img-flude w-100" /></div>';
			}
			$('#media_items').html(res);
			
		});	
		$('#fav_icon2_{{$pp_id}}').on('click', function(){
		if ($(this).hasClass("clicked")){
			$('#svg_rect').attr('fill', '#ffffff');
	    }else{
			$('#svg_rect').attr('fill', '#000000');
		}
	});
	});
	$(function() {
		const input = document.querySelector("#Phone");
		const errorMsg = document.querySelector("#error-msg");
		const validMsg = document.querySelector("#valid-msg");

		// here, the index maps to the error code returned from getValidationError - see readme
		const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

		// initialise plugin
		const iti = window.intlTelInput(input, {
		initialCountry: "ae",
		utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}",
		});

		const reset = () => {
			input.classList.remove("error");
			errorMsg.innerHTML = "";
			errorMsg.classList.add("hide");
			validMsg.classList.add("hide");
		};
		// on blur: validate
		input.addEventListener('blur', () => {
			reset();
			if (input.value.trim()) {
				if (iti.isValidNumber()) {
					validMsg.classList.remove("hide");
					$('#download_broucher_frm').attr('onsubmit','return true;');
				} else {
					input.classList.add("error");
					const errorCode = iti.getValidationError();
					if(errorCode == '-99'){
						errorMsg.innerHTML = 'Invalid number';
					}else{
						errorMsg.innerHTML = errorMap[errorCode];
					}
					errorMsg.classList.remove("hide");
					$('#download_broucher_frm').attr('onsubmit','return false;');
				}
			}
		});
		// on keyup / change flag: reset
		input.addEventListener('change', reset);
		input.addEventListener('keyup', reset);
		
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