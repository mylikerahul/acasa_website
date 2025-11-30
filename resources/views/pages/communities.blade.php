@extends("app")
@section('head_title', 'All Locations | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'communities')
@section("content")
<style>
.list-inline>li{padding-bottom: 20px;}
#properties_ist .box_6, #properties_ist .box_6 .image {	min-height: 340px !important;}
#properties_ist .box_4, #properties_ist .box_4 .image {	min-height: 230px !important;}   
.item_tag{position: absolute;top: 1.5%;left: 0.7%;z-index: 9;}
</style>
	<div class="container-fluid">
        <div id="single_project">
           <?php
			$india = DB::table('slider_master')->where('slider_for_page', 'india')->first();
		
			?>
			@if($india->slider_category == 'property')
				
			@elseif($india->slider_category == 'video')
				<li data-transition="fade">
				<iframe src="{{$india->url}}?rel=0&modestbranding=1&autohide=1&mute=1&showinfo=0&controls=0&autoplay=1" style="height:654px;min-width:100%; max-width:100%; width:100%;" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
				</li>
			@elseif($india->slider_category == 'image')
				@foreach(\App\Models\Slider::orderBy('slider_title')->get() as $slide)
				  
				  <div class="item ">
            		  <img class="image" alt=" Image" src="{{ URL::asset('public/upload/slides/'.$slide->image_name.'.jpg') }}" style="height:450px; width:100%; object-fit: cover;"/>
                </div>
				@endforeach
			@endif
        	
        </div>	
	</div>
	
	 
	 <!--Breadcrumb Section-->
  <section class="breadcrumb-box" data-parallax="scroll" data-image-src="@if(getcong('title_bg')) {{ URL::asset('public/upload/'.getcong('title_bg')) }} @else {{ URL::asset('public/site_assets/img/breadcrumb-bg.jpg') }} @endif">
    <div class="inner-container container text-center">
        <br/>
        <div class="dropdown pull-right">
	 <span class="dropdown-toggle  " data-toggle="dropdown" aria-expanded="true">Short By
	 <i class="fa fa-bars" aria-hidden="true"></i></span>
	 <ul class="dropdown-menu dropdown-menu2 width_small">
		
		<li><a href="?short=latest">Latest</a></li>
		<li><a href="?short=older">Older</a></li>
	 </ul>
	</div>
	   <h1>SELECTED AREAS & NEIGHBOURHOODS</h1>
	   <p>Browse our selection of the best areas and neighborhoods to live and work</p>
    </div> 
  </section>
  <!--Breadcrumb Section-->    
	
	 
	
	
  <!-- Recent Properties -->
  <section class="property-listing boxed-view clearfix">
    <div class="inner-container container" id="properties_ist">
	<?php 
	$i= 1; 
	if(!empty($communities)){
	?>
      @foreach($communities as  $location)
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
			$loca_name = (!empty($location->name))? url('/').'/communities/'.str_replace(' ', '-', strtolower($location->name)) : '#';
		?>
      <div class="property-box col-xs-12 col-sm-{{$j}} col-md-{{$j}}{{$i2}} box_{{$j}}">
        <div class="inner-box container1">
		<div class="cat_item item_tag"><a href="#" class="tag"> 20 Sub Community</a></div>
          <a href="{{$loca_name}}">
            @if(!empty($location->img))
           <img class=" img-responsive" src="{{ URL::asset('/') }}/public/upload/locations/{{$location->img}}"  alt="{{ $location->name }}">
           @else
           <img class=" img-responsive" style="max-height:217px;min-width:100%;" src="{{ URL::asset('/') }}/public/upload/default.jpg"  alt="{{ $location->name }}">
           @endif
			<div class="middle">
			<!--<div class="text-ovarlay">
              {!! str_limit($location->description,100) !!}
            </div>-->
			</div>
          </a>
          <div class="bottom-sec">
			<a href="{{$loca_name}}" class="title">
			    {{ $location->name }}
			</a>
            <div class="location">{{ $location->country_name }}</div>
			<i class="fa fa-building" aria-hidden="true"></i> 200 Properties
          </div>
        </div>
      </div>
     <?php $i++; ?>
    @endforeach
    <?php 
	}else{
		echo '<p class="text-center">No Record Found...</p>';
	}
	?>
    </div>
	<div class="container text-center pagi">
        <!--@begin:pagination -->
                @include('_particles.pagination', ['paginator' => $communities])             
        <!-- @end:pagination -->
    </div>
  </section>
  <!-- End of Recent Properties -->
<br/>
@endsection



