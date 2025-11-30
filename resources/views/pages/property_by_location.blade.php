@extends("app")
@section('head_title', (!empty($city->seo_title))? $city->seo_title : 'All Properties | '.getcong('site_name') )
@section('head_keywords', (!empty($city->seo_keywork))? $city->seo_keywork :'' )
@section('head_description', (!empty($city->seo_description))? $city->seo_description : '' )
@section('head_url', Request::url())
<?php $loca_name = (!empty(@$city->name))? config('app.url').'dubai/apartments-for-sale-in-'.str_replace(' ', '-', strtolower(@$city->name)) : '#'; ?>
@section('canonical_url', @$loca_name)
@section("content")
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
@if((!empty($city->longitude)) && (!empty($city->latitude)))
    <script async defer>
        function initMap() {
          const pyrmont = {lat:<?php echo $city->latitude; ?>,lng:<?php echo $city->longitude;?>};
          const map = new google.maps.Map(document.getElementById("map"), {
            center: pyrmont,
            zoom: 18,
          });
          ///////////////
          // Create the places service.
          const service = new google.maps.places.PlacesService(map);
          let getNextPage;
		  /*
          const moreButton = document.getElementById("more");
          moreButton.onclick = function () {
            moreButton.disabled = true;
            if (getNextPage) {
              getNextPage();
            }
          };
		  */
          // Perform a nearby search.
          service.nearbySearch(
            {location: pyrmont, radius: 500, type: ['school', 'hospital','hotal', 'train_station', 'bus_station']},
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
          console.log(place.types);
          
          new google.maps.Marker({
            map,
            icon: image,
            title: place.name,
            position: place.geometry.location,
          });
          const li = document.createElement("li");
          const label = document.createElement("label");
          label.textContent = place.types;
          
          li.textContent = place.name;
          //placesList.appendChild(label);
          placesList.appendChild(li);
          
          li.addEventListener("click", () => {map.setCenter(place.geometry.location);});
        }
      }
    }
  </script>
@endif
<style>
.gray-btn-bg{background: #dee2e6;border-radius: 33px !important;margin-right: 10px;}
html,body {height: 100%;margin: 0;padding: 0;}
#map{float: left;min-height:537px;max-height:537px;height: 100%;width:100% !important;}
/*********************************/
#sidebar {float:left;padding: 0;max-width: 20%;min-width: 20%;height: 550px;box-sizing: border-box;}
#sidebar ul {list-style-type: none;padding: 0;overflow: scroll;margin: 0;min-height: 488px;max-height: 488px;overflow-x: hidden;}
.map_load_place{width: 100%;font-size: 14px;background: #000;color: #fff;border: 0;padding: 8px;}
#sidebar li {background-color: #f1f1f1;padding: 8px;text-overflow: ellipsis;white-space: nowrap;overflow: hidden;font-size: 14px;cursor: pointer;}
#sidebar li:nth-child(odd) {background-color: #fcfcfc;}
.bold{font-weight: bold !important;}
.caps{text-transform:uppercase;}
.pt-5{padding-top:5px;}
.pt-112{padding-top:112px;}
.btn-black{background:#000;}
.pt-54{padding-top: 54px;}
/* End Map */
.head{background: #ffffff;}
.br_title{font-weight: 700 !important;letter-spacing: -0.02em;color: #161616;font-family: 'Playfair Display';font-style: normal;font-size: 48px;line-height: 60px;}
.mt-42{margin-top:42px !important;}
.b_title{font-weight: 500;line-height: 30px;color: #141414;font-family: 'Inter';}
.b_title_1,#PropertyDescription p{font-weight: 400;font-size: 18px;line-height: 28px;color: #545454;font-family: 'Inter';letter-spacing: -0.02em;}
.b_title_2{font-weight:700;font-size: 36px;line-height: 44px;color: #161616;font-family: 'Playfair Display';}
.br_1{background: #FFFFFF;border: 1px solid #CCCCCC;border-radius: 4px;}
.b_title_3{font-weight: 600;font-size: 18px;line-height: 32px;color: #151515;}
.pb-24{padding-bottom:24px;}
.pt-24{padding-top:24px;}
.pl-24{padding-left:24px;}
.pr-24{padding-right:24px;}
.h-340{height: 340px !important;}
.h-538{height: 538px !important;}
.bor-0{border-radius: 0px !important;}
.card-border{background: #FFFFFF;border: 1px solid #CCCCCC;border-radius: 0px 0px 4px 4px;border-top: 0px solid !important;}
.pr-28{padding-right:28px;}
.card-border strong{font-family: 'Inter';font-style: normal;color: #151515;font-weight: 600;font-size: 22px;line-height: 32px;}
.card-border p{font-family: 'Inter';font-style: normal;font-weight: 500;font-size: 16px;line-height: 24px;color: #585858;}
.p-16{padding:16px;}
.pt-64{padding-top:64px;}.pl-64{padding-left:64px;}.pr-64{padding-right:64px;}.pb-64{padding-bottom:64px;}
.pb-56{padding-bottom:56px;}
.pt-56{padding-top:56px;}
.pl-56{padding-left: 56px;}
#show_info p{margin-bottom:0;}
.loca ul li{font-weight: 400;font-size: 18px;line-height: 28px;color: #141414;}
.h-444{max-height:444px;min-height:444px;}
.crop {
    background-size: cover !important;
    height: 240px;
}
.blog-border {
    padding: 16px 26px 24px 26px;
}
.blog-title1 {
    min-height: 95px;
}
@media (min-width: 768px) and (max-width: 991.98px) {
	
}
@media (max-width:576px){
	.h-444{max-height:197px;min-height:197px;}
	.pt-56{padding-top:40px;}
	.pb-56{padding-bottom:40px;}
}
#h1-header, .heading{min-height: auto;}
.blog_loop .owl-nav {
    display: none !important;
}
</style>
<div class="head">
	<div class="container pl-0 pr-0 pt-56">
		<?php
		$img_path = url('/public/upload/default.webp');
		if(!empty($city->img)){
			if(file_exists(public_path().'/upload/locations/'.$city->img)){
				$img_path = url('/public/upload/locations/').'/'.$city->img;
			}
		}
		?>
		<!--<div class="crop h-444" style="background-image:url('{{$img_path}}')"></div>-->
		<img class="img-responsive" style="border-radius: 6px 6px 0px 0px !important;" src="{{$img_path}}" alt="{{$city->name}}" />
	</div>
	<div class="container pl-0 pr-0 pb-56">
		<h1 class="text-center pt-36 br_title mt-42 fs-48">{{$city->name}}</h1>
		<p class="fs-20 mt-2 text-center b_title">{{$property_count}} Properties • {{$project_count}} Project • {{$subcomm_count}} Sub commodities</p>
		<div class="row">
			<div class="main b_title_1 mpr-0 mpl-0" id="PropertyDescription">
				<div class="fulll-width">
					<?php 
					$desc = $city->description;
					$desc_len = strlen($desc);
					$active_read_more = 0;
					?>
					<div id="show_info">
						<?php 
						if(!empty($desc)){ 
							echo '<p>';
							echo substr(strip_tags($desc), 0, 350); 
							
							if($desc_len > 350){ 
								echo '..'; 
								$active_read_more = 1; 
							}
							if($active_read_more == 1){
								echo '<a href="#PropertyDescription" id="read_more" class="mt-20 link mw-full">Read More</a>';
							}
							echo '</p>';
						}
						?>
					</div>
					<div id="hide_info" style="display:none;">
						<?php echo $desc; ?>
						<a href="#PropertyDescription" class="mt-20 link" style="display:none;" id="read_less">Read Less</a>
					</div>
				</div>
			</div>
		</div>
		<div class="clearfix"></div>
	</div>	
	<?php 
	$slug = str_replace(' ', '-', strtolower(@$city->name)); 
	if(!empty($slug)){
		$slug = url('/dubai/all-apartments-for-sale-in-').$slug;
	}
	if(!empty($city->seo_slug)){
		$slug = url('/dubai/all-').$city->seo_slug;
	}
	?>
	@if(!$projects->isEmpty())
		<div class="container pl-0 pr-0 pt-56">
			<div class="row">
			<div class="col-lg-7 col-md-12 col-sm-12">
				<p class="b_title_2 fs-48">Projects in {{$city->name}}</p>
				<p class="b_title_1">Discover the best projects in the area you live and work in Dubai.</p>
			</div>
			</div>
			<div class="clearfix"></div>
			<div class="row pl-0 pr-0">
					<?php
					$pc = 0;
					if(!$projects->isEmpty()){
						$pc = count($projects);
						$comp_item = session_project();
					?>
					@foreach($projects as $item)
					<?php echo product_item($item); ?>	
					@endforeach
					<?php } ?>
			</div>
		</div>
		<center class="pb-56 mp-0">
			<a href="{{$slug}}/" role="button" class="btn btn-outline">View all Projects</a>
		</center>
	@endif
		@if(!$_properties->isEmpty())
		<div class="container pl-0 pr-0 pt-56">
			<div class="row">
			<div class="col-lg-7 col-md-12 col-sm-12">
				<p class="b_title_2 fs-48">Property in {{$city->name}}</p>
				<p class="b_title_1">Discover the best Property in the area you live and work in Dubai.</p>
			</div>
			</div>
			<div class="clearfix"></div>
			<div class="row pl-0 pr-0">
				<?php $pi=1; ?>
					<?php
					$pc = 0;
					if(!$_properties->isEmpty()){
						$pc = count($_properties);
						$comp_item = session_property();
					?>
					@foreach($_properties as $item)
					 <?php
						if ($pi == 1) {
							$pclass = 'pl-0 pr-12 m-pl-0 m-pr-0';
						} elseif ($pi % 3 == 0) { 
							$pclass = 'pl-12 pr-0 m-pl-0 m-pr-0';
						} elseif ($pi == count($featured_projects)) {
							$pclass = 'pl-12 pr-12 m-pl-0 m-pr-0';
						} else {
							$pclass = 'pl-12 pr-12 m-pl-0 m-pr-0';
						}
					?>
					<?php echo product_item($item, 4, $pclass); ?>
					<?php $pi++; ?>
					@endforeach
					<?php } ?>
			</div>
		</div>
		<center class="pb-56 mp-0">
			<a href="{{$slug}}/#property" role="button" class="btn btn-outline">View all Property</a>
		</center>
	@endif
	<div class="container p-0">	
		@if(!$sub_community->isEmpty())
		<div class="col-lg-7 col-md-12 col-sm-12 pt-5">
			<p class="b_title_2 fs-48">Sub Communities in {{$city->name}}</p>
			<p class="b_title_1 m-0">The standard of living in Dubai is very high and is a highly coveted lifestyle.</p>
		</div>
		<div class="section5-sp pl-0 pr-0 head bg-white pt-64">
			<div class="row pb-56">
				<?php $i= 1;?> 
				  @foreach($sub_community as  $location)
				  <?php
					if($i % 3 == 0){
						$cl = 'pb-0 pl-0 pt-0 pr-0';
					}else{
						$cl = 'pb-0 pl-0 pt-0 pr-28 mpr-0';
					}
					if($i % 2 == 0){
						$tab_col = 'tab-col-2';
					}else{
						$tab_col = 'tab-col-1';
					}
				  ?>
				<div class="col-xl-4 col-md-6 col-xxl-4 col-sm-12 col-xs-12 {{$cl}} {{$tab_col}}">
					<div class="b_title br_title s-title">
						<?php 
							$locat = get_sub_community_data($location->name);
							$sub_name = (!empty($locat->name))? $locat->name : '';
							$loca_name = str_replace(' ', '-', strtolower($sub_name));
							if(!empty($location->seo_slug)){
								$loca_name = $location->seo_slug;    
							}
							$comm = get_community_id($location->id);
							$sub_community_id = (!empty($locat->id))? $locat->id : 0;
							$property_count = \App\Models\Properties::where(['status'=> 1, 'community_id'=> $sub_community_id])->count();
							$project_count = \App\Models\Projects::where(['status'=> 1, 'community_id'=> $sub_community_id])->count();
						$th_img = '';
						$img_path = url('/public/upload/default.webp');
						$loca_img = (!empty($location->img))? $location->img : '';
						if(!empty($loca_img))
							$th_img = public_path('/upload/locations/thumbnail/'.$loca_img);
							$base_img = public_path('/upload/locations/'.$loca_img);
							if(file_exists($th_img)){
								$img_path = url('/public/upload/locations/thumbnail/'.$loca_img);
							}else if(file_exists($base_img)){
								$img_path = url('/public/upload/locations/'.$loca_img);
							}
						?>
						<a class="link" href="{{ url('/')}}/dubai/{{$sub_name}}/">
							<img class="img-responsive" style="min-height:290px;" src="{{$img_path}}"  alt="{{$sub_name}}">
							<div class="col-12 p-16 card-border">
								<strong>{{ $sub_name }}</strong>
								<p class="b_title_1">{{$property_count}} Properties • {{$project_count}} Project</p>
							</div>
						</a>
					</div>
				</div>
				  <?php $i++; ?>
				@endforeach
			</div>
		</div>
		@endif
		<?php
		function get_nearest_locations($latitude, $longitude, $type){
			//$keyword = "cruise";
			// create curl resource
			$ch = curl_init();
			$api_key = "AIzaSyAfX-YGeCLHN2m60jqf8y5ta7RVgbgPkE8";
			$url = "https://maps.googleapis.com/maps/api/place/nearbysearch/json?location=".$latitude.",".$longitude."&radius=2000&type=".$type."&key=".$api_key;
			curl_setopt($ch, CURLOPT_URL, $url);

			//return the transfer as a string
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

			// $output contains the output string
			$output = curl_exec($ch);

			// close curl resource to free up system resources
			curl_close($ch);   
			$result = json_decode($output);
			$nearest_loc = '';
			if(count($result->results)>0){
				$i = 0;
				foreach($result->results as $res){
					$nearest_loc .= '<li>'.$res->name.'</li>';
					$i++;
					if($i >= 5){ break;}
				}
			}else{
				$nearest_loc .= '';
			}
			return $nearest_loc;
		}    
		?>
		@if((!empty($city->longitude)) && (!empty($city->latitude)))	
			<?php 
				$schools = get_nearest_locations($city->latitude, $city->longitude, 'school');
				$hotal = get_nearest_locations($city->latitude, $city->longitude, 'hotal');	
				$hospital = get_nearest_locations($city->latitude, $city->longitude, 'hospital');
				$train_station = get_nearest_locations($city->latitude, $city->longitude, 'train_station');
				$bus_station = get_nearest_locations($city->latitude, $city->longitude, 'bus_station');
				
				$img_school = url('/public/upload/school.png');
				$img_hotal = url('/public/upload/hotal.png');
				$img_hospital = url('/public/upload/hotal.png');
				$img_train = url('/public/upload/school.png');
				$img_bus = url('/public/upload/hotal.png');
				if(!empty($city->school_img)){
					if(file_exists(public_path().'/upload/locations/'.$city->school_img)){
						$img_school = url('/public/upload/locations/').'/'.$city->school_img;
					}
				}
				if(!empty($city->hotal_img)){
					if(file_exists(public_path().'/upload/locations/'.$city->hotal_img)){
						$img_hotal = url('/public/upload/locations/').'/'.$city->hotal_img;
					}
				}
				if(!empty($city->hospital_img)){
					if(file_exists(public_path().'/upload/locations/'.$city->hospital_img)){
						$img_hospital = url('/public/upload/locations/').'/'.$city->hospital_img;
					}
				}
				if(!empty($city->train_img)){
					if(file_exists(public_path().'/upload/locations/'.$city->train_img)){
						$img_train = url('/public/upload/locations/').'/'.$city->train_img;
					}
				}
				if(!empty($city->bus_img)){
					if(file_exists(public_path().'/upload/locations/'.$city->bus_img)){
						$img_bus = url('/public/upload/locations/').'/'.$city->bus_img;
					}
				}
			?>
			@if(!empty($schools))
			<div class="row pt-56 pb-56">
				<div class="col-12 col-lg-7 col-md-7 col-sm-7 pl-0 pr-64">
					<div class="pl-0 text-left">
						<div class="b_title_2 fs-48">Nearest Schools in {{$city->name}}</div>
						<ul class="list pt-24">
							<?php echo $schools; ?>
						</ul>
					</div>
				</div>
				<div class="col-12 col-lg-5 col-md-5 col-sm-5 pr-0 mp-0">
					<img class="img-responsive lazyload" data-src="{{$img_school}}"  alt="School">
				</div>
			</div>
			@endif
			@if(!empty($hotal))
			<div class="row pt-56 pb-56">
				<div class="col-12 col-lg-5 col-md-5 col-sm-5 p-0 mp-0">
					<img class="img-responsive lazyload" data-src="{{$img_hotal}}"  alt="Hotal">
				</div>
				<div class="col-12 col-lg-7 col-md-7 col-sm-7 pl-64 pr-0">
					<div class="pl-0 text-left">
						<div class="b_title_2 fs-48">Nearest hotel in {{$city->name}}</div>
						<ul class="list pt-24">
							<?php echo $hotal; ?>
						</ul>
					</div>
				</div>
			</div>
			@endif
			@if(!empty($hospital))
			<div class="row pt-56 pb-56">
				<div class="col-12 col-lg-7 col-md-7 col-sm-7 pl-0 pr-64">
						<div class="pl-0 text-left">
							<div class="b_title_2">Nearest Hospital in {{$city->name}}</div>
							<ul class="list pt-24">
								<?php echo $hospital; ?>
							</ul>
						</div>
				</div>
				<div class="col-12 col-lg-5 col-md-5 col-sm-5 pr-0 mp-0">
					<img class="img-responsive lazyload" data-src="{{$img_hospital}}"  alt="Hospital">
				</div>
			</div>
			@endif
			@if(!empty($train_station))
			<div class="row pt-56 pb-56">
				<div class="col-12 col-lg-5 col-md-5 col-sm-5 pr-0 mp-0">
					<img class="img-responsive lazyload" data-src="{{$img_train}}"  alt="Train">
				</div>
				<div class="col-12 col-lg-7 col-md-7 col-sm-7 pl-64 pr-0">
						<div class="pl-0 text-left">
							<div class="b_title_2">Nearest Train Station in {{$city->name}}</div>
							<ul class="list pt-24">
								<?php echo $train_station; ?>
							</ul>
						</div>
				</div>
			</div>
			@endif
			@if(!empty($bus_station))
			<div class="row pt-56 pb-56">
				<div class="col-12 col-lg-7 col-md-7 col-sm-7 pl-0 pr-64">
						<div class="pl-0 text-left">
							<div class="b_title_2">Nearest bus station in {{$city->name}}</div>
							<ul class="list pt-24">
								<?php echo $bus_station; ?>
							</ul>
						</div>
				</div>
				<div class="col-12 col-lg-5 col-md-5 col-sm-5 pr-0 mp-0">
				<img class="img-responsive lazyload" data-src="{{$img_bus}}"  alt="bus">
				</div>
			</div>
			@endif
			<div class="row pt-56 pb-56">
				<div id="map" class="col-lg-12 col-md-12 col-sm-12 p-0"></div> 
			</div>
		@endif
		
		<!-- Start Featured Property -->
			<div class="container-xx pl-0 pr-0 home bg-white">
		<div class="container p-0 m-w-100 mp-0 mm-0">
			<div class="section2 property mpb-0 mpt-15">
				<?php 
				$i=1;
				$f_sales = \App\Models\Properties::where('featured_property', '!=', '')
							->groupBy('project_id')
							->latest('id')
							->take(3)
							->get();
				$comp_item = session_property();
				?>
				<p class="fs-48 pf ls-02 text-start fw-400 c-black lh-72 fs-48">Featured Properties</p>
				<div class="row pt-64 mpt-40 m-hide">
					@foreach($f_sales as $item)
					<?php
					$cl = 'pl-12 pr-12';
					if($i == 1){ 
						$cl = 'pl-0 pr-12';
					}elseif($i % 3 == 0){ 
						$cl = 'pl-12 pr-0';
					}else if($i == count($f_sales)){
						$cl = 'pl-12 pr-12';
					} ?>
					<div class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mpl-0 mpr-0 mpb-32 {{$cl}}">
						<?php echo property_item($item); ?>
					</div>
					<?php $i++; ?>
					@endforeach
				</div>
				<div class="row mpt-40 mpb-40 m-show-only feature_property home_slider">
					<div class="loop owl-carousel owl-theme pl-0 pr-0">
							@foreach($f_sales as $item)
							<div class="col item">
								<?php echo property_item($item); ?>
							</div>
							<?php $i++; ?>
							@endforeach
					</div>
				</div>
			</div>
			<div class="clearfix"></div>
			<center class="pb-40"><a href="{{url('/properties-for-sale-in-dubai') }}" class="btn btn-outline">View all Properties</a></center>
		</div>	
	</div>
		<!-- End Featured Property -->
		<!-- start Blog -->
		<div class="row pt-70 mpt-0 pb-40 mpb-40" id="load_more_blogs">
                    <center><h5 class="pb-36 fs-48">Latest Blogs</h5></center>
                    @if(count($blogs)>0)
				<?php $i = 1; $i1 = 1; $mc = count($blogs); ?>
				<div class="blog_loop owl-carousel owl-theme pl-0 pr-0">
					@foreach($blogs as $blog)
						<?php 
						$title = $blog->title;
						$tlen = strlen($title);
						if($tlen > 90){
							$title = substr($title, 0, 90).'...';
						}
						$link = URL::to('/').'/blogs/'.$blog->slug;
						$img = (!empty($blog->imageurl)) ? URL::asset('public/upload/blogs/').'/'.$blog->imageurl.'.webp' : URL::asset('public/upload/gallery/default_property.gif'); 
						$d = strtotime($blog->publish_date);
						$publish_date = date("d M y", $d);
						$year = date("y", $d);
						$publish_date = (!empty($publish_date)) ? $publish_date : '';
						$desktop_btn_txt = $blog->category;
						$writer = (!empty($blog->writer)) ? $blog->writer : 1;
						$user = getUserInfo($writer);
						$writer = (!empty($user->full_name)) ? $user->full_name : '';
						$img_path = (!empty($user->image_icon)) ? URL::asset('public/upload/members/'.$user->image_icon).'-s.webp' : URL::asset('public/upload/no-image.png');
						?>
						<div class="col item">
							<div class="row mpb-15 mpt-15">
								<div class="col-12 p-0" style="border: 1px solid #cacaca;border-bottom: 0;">
									<a class="link" href="{{$link}}">
										<div class="crop" style="border-radius:0 !important;background-image:url({{$img}})"></div>
									</a>
								</div>
								<div class="col-12">
									<div class="exclusive-container pl-0 ml-0">
										<a href="{{$link}}" class="btn white-btn font-captal">{{$desktop_btn_txt}}</a>
									</div>
									<a class="link fs-16 lh-18 m-0" href="{{$link}}">
										<div class="row">
											<div class="col-11 pl-0 pr-0 pt-6">{{$title}}</div>
											<div class="col-1 p-0 text-end"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 17L17 7M17 7H7M17 7V17" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></div>
										</div>
									</a>
								</div>
							</div>
						</div>
					@endforeach
				</div>
			@endif
                </div>
                <input type="hidden" id="count_blogs" value="" />
                <center class="pt-36 pb-70">
				<!-- onclick="load_more_blogs({{$mc}}) id="load_more_blogs"" -->
                    <a href="{{url('/blogs')}}" class="btn btn-outline"  style="width: 186px; border: 2px solid black;">View more blogs <i class="fa fa-spinner fa-spin loader" style="display:none;"></i></a>
                </center>
		<!-- End blog -->	
   </div>
   <div class="container p-0">
		@if(!empty($blocks))
			@foreach($blocks as $block)
				<?php 
				$title = (!empty($block->title))? $block->title : '';
				$desc = (!empty($block->description))? $block->description : '';
				$imgurl = (!empty($block->imageurl))? url('public/upload/website/'.$block->imageurl.'.webp') : '';
				?>
				<div class="row pt-56 pb-56">
					@if($block->layout_position == 1)
						<div class="col-12 col-lg-6 col-md-6 col-sm-6 pl-0 pr-64">
							<h3 class="fs-48 lh-44 text-black fw-700 f-play text-start">{{$title}}</h3>
							<div class="c-14 fs-18"><?php echo $desc; ?></div>
						</div>
						<div class="col-12 col-lg-6 col-md-6 col-sm-6 pr-0 mp-0">
							<img src="{{$imgurl}}" class="img-responsive" />
						</div>
					@else
						<div class="col-12 col-lg-6 col-md-6 col-sm-6 p-0 mp-0">
							<img src="{{$imgurl}}" class="img-responsive" />
						</div>
						<div class="col-12 col-lg-6 col-md-6 col-sm-6 pl-64 pr-0">
							<h4 class="fs-36 lh-44 text-black fw-700 f-play text-start">{{$title}}</h4>
							<div class="c-14 fs-18"><?php echo $desc; ?></div>
						</div>
					@endif
				</div>
			@endforeach
		@endif
   </div>
</div>
@if((!empty($city->longitude)) && (!empty($city->latitude)))
    <?php $api_key = "AIzaSyAfX-YGeCLHN2m60jqf8y5ta7RVgbgPkE8"; ?>
    <script src="https://maps.googleapis.com/maps/api/js?key={{$api_key}}&callback=initMap&libraries=places&v=weekly&channel=2" async></script>
@endif
@endsection
@push('scripts')
<script>
$(window).on('load', function(){
        // code here
        var map_active = $('#places li').length;
        if(map_active == 0){
            $('#map_container').hide();
        }
    });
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
	$('.carousel-control-prev, .carousel-control-next, .loop1 .owl-nav').hide();
	//BLOG
		let blog_owl = $('.blog_loop').owlCarousel({
			center: false,
			nav: false, // Set to false because we're using custom nav buttons
			items: 3,
			loop: true,
			autoplay: true,
			margin: 16,
			responsive: {
				0: {
					items: 1.2,
					nav: false,
					mouseDrag: true,
					touchDrag: true
				},
				600: {
					items: 3,
					nav: false,
					mouseDrag: true,
					touchDrag: true
				}
			},
			URLhashListener: true,
			autoplayHoverPause: true,
		});

		// Custom navigation buttons
		$('.owl-next-custom').click(function() {
			$('.blog_loop').trigger('next.owl.carousel');
		});
		$('.owl-prev-custom').click(function() {
			$('.blog_loop').trigger('prev.owl.carousel');
		});
});
</script>
@endpush