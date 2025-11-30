@extends("app")
@section('head_title', 'All Properties | '.getcong('site_name') )
@section('head_url', Request::url())
@section("content")
<style>
.abso_container{position:absolute; top:50%; left:50%; color:#fff;}
.l_desc p{padding: 20px 0 20px 40px;text-align: justify;font-size: 16px;color: #b0b0b0;font-family: Questrial,sans-serif;}
.loca_desc .tag_group{padding-top:2px;}
.loca_desc a.tag{background: #111;
padding: 10px;
color: #999 !important;
font-size: 16px;
display: inline-block;
text-decoration: none !important;
-webkit-border-radius: 3px;
-moz-border-radius: 3px;
-ms-border-radius: 3px;
border-radius: 3px;margin-top: 5px;}
    .list-inline>li{
        padding-bottom: 20px;
    }
    .image{
        height:250px !important;
    } 
           .txt-white{color:#000;}
    ul.list li.item{list-style: none;
width: 100%;
float: left;
padding: 20px 20px;
box-shadow: 1px 1px 5px #d2d2d2;
margin: 4px 0px;}
.properties_grid{margin-top:112px;}
.project h2{text-transform: uppercase;font-size: 20px;margin:0;}
.white{color:#000;}
.item-data a.link{color:#999 !important; text-decoration: underline !important;}
.bg-white{background:#fff;color:#000 !important;font-weight: normal;}
.item-data p{margin-bottom: 5px;}
.item-data .data{padding-top:20px;}
.table-hover > tbody > tr:hover {
    background-color: transparent;
}
.project_unit{border-top: 1px solid #ccc;padding-left: 0;margin-left: 20px;display: block;float: left;width: 92%;margin-top: 20px;}
.project_unit li{border-top: 1px solid #ccc;display: block;float: left;width: 100%;padding: 5px 0px 5px 0px;}
.project_unit li:last-child{border-bottom:0px solid #ccc;}
.short_container{}
.short_container .short_span{float: left;color: #6a6868;padding-right: 12px;margin-top: 4px}
.short_container .short_select{float: left;width: 150px !important;display: block;background: none;border: 1px solid #ccccc882;-webkit-appearance: auto;height: auto;padding: 6px;}
.pagi .list-inline li.active{background:#000 !important;}
.pagi .list-inline li.active a{color:#fff !important;}
.bold{font-weight:bold !important;}.mb-12{margin-bottom:12px;}
ul.nav-tabs{border-bottom: 1px solid #ddd !important;}
.nav-tabs.nav-justified > li{width:auto;position: relative;top: 1px; }.nav-tabs.nav-justified > li a{color:#000;}
.m-0{margin:0;}.p-0{padding:0;}
</style>
<div class="project">
	<section class="breadcrumb-box">
	<div class="inner-container container text-center">
		<div class="breadcrumb">
		<ul class="list-inline">
		  <li class="home"><a href="{{ URL::to('/') }}">Home</a></li>
		  <li>Locations</li>
		</ul>
	  </div>
		<div class="col-sm-12">
	  <div class="abso_container">
		 <h1>{{$city->name}}</h1>
		 <p>{{ $city->country_name}}</p>
	  </div>
	  <img class="img-responsive" src="{{ url('/')}}/public/upload/locations/{{$city->img}}">
	  </div>
		<div class="col-sm-12 loca_desc">
			<div class="col-sm-8 l_desc">
				<p>
				<?php echo $city->description; ?>
				</p>
			</div>
			
			<div class="col-sm-4 tag_group">
				<a class="tag" href="#">Urban</a>
				<a class="tag" href="#">Glitz &amp; Glamour</a>
				<a class="tag" href="#">Touristy</a>
				<a class="tag" href="#">Pedestrian Lifestyle</a>
				<a class="tag" href="#">Prestigious</a>
			</div>
		</div>
		<div class="clearfix"></div>
		<div class="col-sm-12 text-center">
			<h1>On The Map</h1>
			<hr/>
			<!--<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d227822.55035989216!2d80.80242535442541!3d26.848622992327904!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399bfd991f32b16b%3A0x93ccba8909978be7!2sLucknow%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1587296006264!5m2!1sen!2sin" width="100%" height="450" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
		-->
		<div id="map" style="width: 100%; height: 450px;"></div>  
		</div>
		<!--<div class="col-sm-12">
			<div class="col-sm-6">
				<p>Closest metro station: Burj Khalifa/Dubai Mall Metro Station</p>
				<p>Closest bus station: The Dubai Mall Bus Station</p>
				<p>Closest school: Raffles International School</p>
				<p>Closest hospital: Medcare Hospital</p>
			</div>
			<div class="col-sm-6">
				<p>Dubai International Airport: 19-minutes drive.</p>
				<p>Directly accessible via public transport: Dubai Metro and plenty of taxis available.</p>
			</div>
		</div>-->
		<!--<div class="col-sm-12">
			<h2 class="text-center">New luxury Location</h2>
			<p>
			It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).
			</p>
		</div>-->
	
		
		
		
    </div>
	</section>
	
	
		<section class="property-listing boxed-view clearfix">
    <div class="inner-container container" id="properties_ist">
    <?php $i= 1;
    //echo "<pre>";
    //print_r($properties); 
	if(!empty($properties)){
	?>
    @foreach($properties as $it => $property)
	<?php 
	$j = 4;
	$i2 = '';		
	if($i > 3){
		$j = $j + 2;
		if($j == 6 && $i == 5){$i2 = ' i2';}
		if($i > 5){
			$i = 1;
			$j = 4;
			$i2 = '';
		}
	}
	?>
      <div class="property-box col-xs-12 col-sm-{{$j}} col-md-{{$j}}{{$i2}} box_{{$j}}">
        <div class="inner-box container1">
			<?php $property_gallery_images = property_gallery($property->pro_id); ?>
			@if(count($property_gallery_images)>0)
			<div class="item-carousel">
            <div>
			@endif
			<a href="{{ url('properties/'.$property->property_slug.'/'.Crypt::encryptString($property->pro_id)) }}" class="img-container">
			@if($property->featured_property==1)<!-- <span class="tag-label hot-offer">Featured</span> -->@endif
             @if(!empty($property->featured_image))
                <img class="image" src="{{ $property->featured_image }}" alt="Image of Property"> 
            @else
                <img class="image" src="{{ URL::asset('/public/upload/gallery/default_property.gif') }}" alt="Image of Property"> 
            @endif
			</a>
			@if(count($property_gallery_images)>0)
			</div>
			@endif
			
			<!-- slider -->
			@if(count($property_gallery_images)>0)
				@foreach($property_gallery_images as $gallery_img)
					@if($gallery_img->added_by=='api')
						 <div>
							<a href="{{ url('properties/'.$property->property_slug.'/'.Crypt::encryptString($property->pro_id)) }}" class="img-container">
							<img class="image" src="{{ $gallery_img->image_name }}" />
							</a>
						</div>
						@else
						<div>
							<a href="{{ url('properties/'.$property->property_slug.'/'.Crypt::encryptString($property->pro_id)) }}" class="img-container">
								<img class="image" src="{{ URL::asset('/public/upload/gallery/'.$gallery_img->image_name) }}" />
							</a>
						</div>
					@endif
				@endforeach
			@endif
			@if(count($property_gallery_images)>0)
			</div>
			@endif
			<!-- End slider -->
			<div class="cat_item item_tag"><a href="#" class="tag"> {{$property->property_name}}</a></div>
			<div class="bottom-sec">
				<a href="{{ url('properties/'.$property->property_slug.'/'.Crypt::encryptString($property->pro_id)) }}" class="img-container">
					<div class="location">{{ str_limit($property->address,35) }}<br />
						{{ str_limit($property->property_name,40) }}<br /> <i class="fa fa-building" aria-hidden="true"></i> {{$property->types}}  | <i class="fa fa-bed" aria-hidden="true"></i> {{$property->total_room}}  bed | <i class="fa fa-object-ungroup" aria-hidden="true"></i> {{$property->min_area}}-{{$property->max_area}}  {{$property->max_areaunit}}
					</div>
					<div class="like_item">
						<i class="fa fa-heart-o i1" aria-hidden="true"></i>
						<i class="fa fa-heart i2" aria-hidden="true"></i>
					</div>
					
						<span class="pull-left">{{getcong('currency_sign')}}
						@if($property->price) {{$property->price}}
						@else
							N/A
						@endif 
						</span>
				</a>
				<span class="text-right pull-right"> <i class="fa fa-whatsapp fwhat" aria-hidden="true"></i><a href="{{ url('properties/'.$property->property_slug.'/'.Crypt::encryptString($property->pro_id)) }}" class="btn-read hide-btn">Read More.</a></span>
          </div>
        </div>
      </div>
	<?php $i++; ?>
    @endforeach
    <?php }else{
		echo '<p class="text-center">No Record Found...</p>';
	} ?>
    </div>
    
    
    
     <!--https://maps.googleapis.com/maps/api/geocode/json?latlng=<?= $city->latitude;?>,<?= $city->longitude;?>&key=AIzaSyBQuyW9WSi0ATrrt3-BD4QE9LZL07nk290-->
	
  </section>
	
	
	<div class="clearfix"></div>
	<br /><br />
	<hr />
	<div class="clearfix"></div>
	<br /><br />
</div>
@endsection

@push('scripts')
<script type="text/javascript" src="//maps.googleapis.com/maps/api/js?sensor=false&libraries=places"></script>

<script>
    // Initialize and add the map
    function initMap() {
      // The location of Uluru
      var uluru = {lat: <?= $city->latitude;?>, lng: <?= $city->longitude;?>};
      // The map, centered at Uluru
      var map = new google.maps.Map(
          document.getElementById('map'), {zoom: 14, center: uluru});
      // The marker, positioned at Uluru
      var marker = new google.maps.Marker({position: uluru, map: map});
    }
    

    </script>
    <!--Load the API from the specified URL
    * The async attribute allows the browser to render the page while the API loads
    * The key parameter will contain your own API key (which is not needed for this tutorial)
    * The callback parameter executes the initMap() function
    -->
    <script async defer
    src="https://maps.googleapis.com/maps/api/js?key=<?php echo getcong('google_map_key'); ?>&callback=initMap">
    </script>
@endpush