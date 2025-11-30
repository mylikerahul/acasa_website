@extends("app")
@section('head_title', (!empty($city->seo_title))? $city->seo_title : 'All Properties | '.getcong('site_name') )
@section('head_keywords', (!empty($city->seo_keywork))? $city->seo_keywork :'' )
@section('head_description', (!empty($city->seo_description))? $city->seo_description : '' )
@section('head_url', Request::url())
<?php $loca_name = (!empty(@$city->name))? config('app.url').'dubai/all-apartments-for-sale-in-'.str_replace(' ', '-', strtolower(@$city->name)) : '#'; ?>
@section('canonical_url', @$loca_name)
<style>
.crop {
    background-size: cover !important;
    height: 240px;
}
.blog-border {
    padding: 16px 26px 24px 26px;
}
.exclusive-container {
    background: none !important;
    padding: 0;
    margin: 0;
}
.exclusive-container a {
    text-transform: capitalize !important;
    background: #fff !important;
}
.blog-title1 {
    min-height: 95px;
}
.b_title_2 {
    font-weight: 700;
    font-size: 36px;
    line-height: 44px;
    color: #161616;
    font-family: 'Playfair Display';
}
@media (min-width: 768px) and (max-width: 991.98px) {
	
}
</style>
@section("content")
<div class="container pt-56">
	<nav aria-label="breadcrumb" id="breadcrumb-part">
	  <ol class="breadcrumb hidden">
		<li class="breadcrumb-item"><a href="{{ URL::to('/') }}">Home</a></li>
		<li class="breadcrumb-item"><a href="{{ URL::to('/locations') }}">Locations</a></li>
		<li class="breadcrumb-item"><a href="{{ URL::to('/locations') }}">Community</a></li>
		<li class="breadcrumb-item active" aria-current="page">{{$city->name}}</li>
	  </ol>
	</nav>
</div>
<div class="container p-0 pt-56">
	<h1 class="text-center">{{$city->name}}</h1>
	<p class="fs-14 text-center">{{ $city->country_name}}</p>
	<?php if(!$_projects->isEmpty()){ ?>
	<p class="b_title_2">Project in {{$city->name}}</p>
	<div class="row pb-24 mp-20 mpb-10" id="load_more_data">
		<?php 
		$i= 1;
		$pc = 0;
			$pc = count($_projects);
			$comp_item = session_project();
		?>
		@foreach($_projects as $it => $property)
				<?php echo product_item($property); ?>	
		<?php $i++; ?>
		@endforeach
		
		<div id="loading_overlay" style="background-color: rgba(255, 255, 255, 0.75); position: fixed; left: 0px; top: 0px; right: 0px; bottom: 0px; margin: 0px; padding: 0px; z-index: 15000; display: none;">
			<img id="loading_icon" src="{{ URL::asset('public/site_assets/img/ajax-loader.gif')  }}" alt="Loading..." style="z-index: 15000; margin: 0 0 0 -50px; padding: 0; position: fixed; top: 200px; left: 50%;">
		</div>
	</div>
	<?php } if(!$properties->isEmpty()){ ?>
	<p class="b_title_2" id="property">Property in {{$city->name}}</p>
	<div class="row pb-24 mp-20 mpb-10" id="load_more_data">
		<?php 
		$i= 1;
		$pc = 0;
		
			$pc = count($properties);
			$comp_item = session_property();
		?>
		@foreach($properties as $it => $property)
		   <div class="col-xl-4 col-md-4 col-xxl-4 col-sm-12 col-xs-12 pl-0 pb-36 mpr-0">
				<?php echo property_item($property); ?>	
			</div>
		<?php $i++; ?>
		@endforeach
		
		<div id="loading_overlay" style="background-color: rgba(255, 255, 255, 0.75); position: fixed; left: 0px; top: 0px; right: 0px; bottom: 0px; margin: 0px; padding: 0px; z-index: 15000; display: none;">
			<img id="loading_icon" src="{{ URL::asset('public/site_assets/img/ajax-loader.gif')  }}" alt="Loading..." style="z-index: 15000; margin: 0 0 0 -50px; padding: 0; position: fixed; top: 200px; left: 50%;">
		</div>
	</div>
	<?php } ?>
		<!-- Start Featured Property -->
		<div class="container-xx pl-0 pr-0 home">
		<div class="container p-0 m-w-100 mp-0 mm-0">
			<div class="section2 property mpb-0 mpt-40 mpl-16 mpr-16">
				<?php 
				$i=1;
				$f_sales = \App\Models\Properties::where(['featured_property'=>1])->orderBy('id', 'ASC')->inRandomOrder()->get()->take(3); 
				$comp_item = session_property();
				?>
				<h3 class="heading">Featured Properties</h3>
				<div class="col-12 col-sm-12 col-lg-6 col-md-6 col-xl-6 col-xxl-6"><p>Luxiador is all set to help you find a dream home in Dubai. Get your favourite Luxury Apartments, Villas, Penthouses, Plot.</p></div>
				<div class="row pt-64 mpt-40 m-hide">
					@foreach($f_sales as $item)
					<?php
					$cl = 'pl-24 pr-24';
					if($i == 1){ 
						$cl = 'pl-0 pr-24';
					}else if($i == count($f_sales)){
						$cl = 'pl-24 pr-0';
					} ?>
					<div class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mpl-0 mpr-0 mpb-32 {{$cl}}">
						<?php echo property_item($item); ?>
					</div>
					<?php $i++; ?>
					@endforeach
				</div>
				<div class="row mpt-40 mpb-40 m-show-only feature_property">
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
			<center class="pb-56 mpt-0"><a href="{{url('/properties-for-sale-in-dubai') }}" class="btn btn-outline">View all Properties</a></center>
		</div>	
	</div>
	
		<!-- End Featured Property -->
		<!-- start Blog -->
		<div class="row pt-70 mpt-0" id="load_more_blogs">
                    <center><h2 class="pb-36 fs-36">Latest Blogs</h2></center>
                    @if(count($blogs)>0)
                    <?php $i = 1; $i1 = 1;
                    $mc = count($blogs);
                    ?>
        	        @foreach($blogs as $blog)
        	            <?php 
        	            $title = $blog->title;
						$tlen = strlen($title);
						
						if($tlen > 90){
							$title = substr($title, 0, 90).'...';
						}else{
							$title = $title;
						}
        	            $link = URL::to('/').'/blogs/'.$blog->slug;
        	            $img = (!empty($blog->imageurl))? URL::asset('public/upload/blogs/').'/'.$blog->imageurl.'.webp' : URL::asset('public/upload/gallery/default_property.gif'); 
        	            $d=strtotime($blog->publish_date);
        				$publish_date = date("d M y", $d);
        				$year = date("y", $d);
						$publish_date = (!empty($publish_date))? $publish_date : '';
        				$desktop_btn_txt = $blog->category;
        				$writer = (!empty($blog->writer))? $blog->writer :1;
						$user = getUserInfo($writer);
						$writer = (!empty($user->full_name))? $user->full_name : '';
						$img_path ='';
						if(!empty($user->image_icon)){
							$img_path = URL::asset('public/upload/members/'.$user->image_icon).'-s.webp'; 
						}else{
							$img_path = URL::asset('public/upload/no-image.webp');
						}
        				?>
						<div class="col-12 col-xl-4 col-md-6 col-xxl-4 col-sm-4 col-xs-4 pl-0 bpr-30 mp-0 tp-1">
							<div class="row mpb-15 mpt-15">
								<div class="col-12 p-0" style="border: 1px solid #cacaca;border-bottom: 0;">
									<a class="link" href="{{$link}}">
										<div class="crop" style="border-radius:0 !important;background-image:url({{$img}})"></div>
									</a>
								</div>
								<div class="col-12 blog-border" style="border-top:0;border-left:1px solid #CACACA">
									<div class="exclusive-container">
										<a href="{{$link}}" class="btn white-btn font-captal">{{$desktop_btn_txt}}</a>
									</div>
									<a class="link blog-title1 m-0" href="{{$link}}">
										<div class="row">
											<div class="col-11 pl-0 pr-0 blog-heading1 pt-6 fw-600 mh-96">{{$title}}</div>
											<div class="col-1 p-0">
												<img src="{{url('/public/assets/arrow-top.webp')}}" alt="Arrow Top" class="pull-right p-10">
											</div>
										</div>
									</a>
									<!--
									<div class="row " style="padding-top:24px;">
										<div class="col p-0" style="flex: 0 0 0%">
											<img style="border-radius: 100%;width:40px; height:40px;" src="{{$img_path}}">
										</div>
										<div class="col-10 pr-0 tpw-60">	
											<span class="p-0">
												<div class="auther">{{$writer}}</div>
												<div class="publish_date">{{$publish_date}}</div>
											</span>
										</div>
									</div>
									-->
								</div>
							</div>
						</div>
        	        @endforeach
        	    @endif
                </div>
                <input type="hidden" id="count_blogs" value="" />
                <center class="pt-36 pb-70">
				<!-- onclick="load_more_blogs({{$mc}}) id="load_more_blogs"" -->
                    <a href="{{url('/blogs')}}" class="btn btn-outline"  style="width: 186px; border: 2px solid black;">View more blogs <i class="fa fa-spinner fa-spin loader" style="display:none;"></i></a>
                </center>
		<!-- End blog -->
</div>
@endsection