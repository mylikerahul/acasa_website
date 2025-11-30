@extends("app")

@section('head_title', 'All Locations | '.getcong('site_name') )
@section('head_url', Request::url())

<style>
    .list-inline>li{
        padding-bottom: 20px;
    }
    
</style>
@section("content")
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
	   <h1>SELECTED AREAS & NEIGHBOURHOODS</h1>
	   <p>Browse our selection of the best areas and neighborhoods to live and work</p>
    </div> 
  </section>
  <!--Breadcrumb Section-->    
  <!-- Recent Properties -->
  <section class="property-listing boxed-view clearfix">
     <div class="inner-container container ps-0" id="properties_ist">
      @foreach($cities as  $location)
      <div class="property-box col-xs-12 col-sm-6 col-md-4">
        <div class="inner-box " style=" border-color:#fff">
          <a href="{{ url('/')}}/cities/{{$location->slug}}">
            @if(!empty($location->img))
                <img class=" img-responsive" src="{{ URL::asset('/') }}/public/upload/locations/{{$location->img}}"  alt="{{ $location->name }}">
            @else
                <img class=" img-responsive" src="{{ URL::asset('/') }}/public/upload/default.jpg"  alt="{{ $location->name }}">
            @endif
			<div class="middle">
			    <!--
            <div class="text-ovarlay">
              {!! str_limit($location->description,100) !!}
            </div> -->
			</div>
          </a>
          <div class="bottom-sec">
			<a href="{{ url('/')}}/cities/{{$location->slug}}" class="title">
			    {{ $location->name }}
			</a>
            <div class="location">{{ $location->country_name }}</div>
			 
          </div>
        
        </div>
        
      </div>
      @endforeach
    
    </div>
	
	<div class="container text-center pagi">
	   
        <!--@begin:pagination -->
                @include('_particles.pagination', ['paginator' => $cities])             
        <!-- @end:pagination -->
    </div>
  </section>
  <!-- End of Recent Properties -->

<br/>

@endsection



