@extends("app")
@section('head_title', 'All Properties | '.getcong('site_name') )
@section('head_url', Request::url())
<style>
    .list-inline>li{
        padding-bottom: 20px;
    }
    .image{
        height:250px !important;
    }    
</style>
@section("content")
 <!--Breadcrumb Section-->
  <section class="breadcrumb-box" data-parallax="scroll" data-image-src="@if(getcong('title_bg')) {{ URL::asset('upload/'.getcong('title_bg')) }} @else {{ URL::asset('site_assets/img/breadcrumb-bg.jpg') }} @endif">
    <div class="inner-container container text-center">
	   <h1>{{@$type_data->types}}{{@$location_data->location}}</h1>
    </div>
  </section>
  <!--Breadcrumb Section-->
<div class="container">
<?php if(!empty($type_data->descriptions)){ ?>
	<div class="col-xs-12 ps-0 light-bg">
	<div class="col-sm-6" style="border-right: 1px solid #333;">
	<h2>{{@$type_data->heading}}</h2>
	<?php 
	echo html_entity_decode($type_data->descriptions); ?>
	<a href="#" class="open-enquiry white_bg">Send Enquiry</a>
	</div>
	<div class="col-sm-6 ps-0">
	<?php if(!empty($type_data->imageurl)){ ?>
		<div style="height: 214px; background-image: url('<?php echo URL::asset('upload/website/'.$type_data->imageurl.'.jpg'); ?>'); background-size: cover;"></div>
	<?php } ?>
	</div>
	</div>
<?php } ?>
	<div class="col-xs-12 count_box">
	<span class="text-right"><span class="num">{{(!empty($count))? $count : ''}}</span> results</span>
	<div class="dropdown pull-right">
	 <span class="dropdown-toggle  " data-toggle="dropdown" aria-expanded="true">For Sale
	 <i class="fa fa-bars" aria-hidden="true"></i></span>
	 <ul class="dropdown-menu dropdown-menu2 width_small">
		<li><a href="javascript:void(0)" onclick="getPropertyType('{{ Crypt::encryptString('featured') }}' )">Featured</a></li>
		<li><a href="javascript:void(0)" onclick="getPropertyType('{{ Crypt::encryptString('latest') }}' )">Latest</a></li>
		<li><a href="javascript:void(0)" onclick="getPropertyType('{{ Crypt::encryptString('older') }}' )">Older</a></li>
		<li><a href="javascript:void(0)" onclick="getPropertyType('{{ Crypt::encryptString('high_price') }}' )">Price (High)</a></li>
		<li><a href="javascript:void(0)" onclick="getPropertyType('{{ Crypt::encryptString('low_price') }}' )">Price (Low)</a></li>
	 </ul>
	</div>
	</div>
	@if(count($property_list_type)>0)
	<ul class="list-inline cat_item">
	    @foreach($property_list_type as $property_ls_type)
	        <li><a href="javascript:void(0)" onclick="getPropertyType('{{ Crypt::encryptString($property_ls_type->id) }}')" class="tag"> {{ $property_ls_type->types}}</a></li>
	    @endforeach
	 </ul>
	@endif
	<!--<ul class="list-inline cat_item">
		<li><a href="#" class="tag">Villas</a></li>
		<li><a href="#" class="tag">Apartments</a></li>
	</ul>-->
</div>
  <!-- Recent Properties -->
  <section class="property-listing boxed-view clearfix">
    <div class="inner-container container" id="properties_ist">
    <?php $i= 1; 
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
                <img class="image" src="{{ URL::asset('upload/gallery/default_property.gif') }}" alt="Image of Property"> 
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
								<img class="image" src="{{ URL::asset('upload/gallery/'.$gallery_img->image_name) }}" />
							</a>
						</div>
					@endif
				@endforeach
			@endif
			@if(count($property_gallery_images)>0)
			</div>
			@endif
			<!-- End slider -->
			
			<!--
			<div class="middle">
            <div class="text-ovarlay">
              {!! str_limit($property->description,100) !!}
            </div>
			</div>-->
			<!--</a> -->
          <div class="bottom-sec">
			<!--  -->
            <!--<div class="extra-info clearfix">
              <span>Purpose: {{$property->property_purpose}}</span>
            </div>-->
			<a href="{{ url('properties/'.$property->property_slug.'/'.Crypt::encryptString($property->pro_id)) }}" class="img-container">
				@if($property->listing_price)
					<span class="price">Asking Price {{getcong('currency_sign').' '.$property->listing_price}}</span>
				@endif
				<div class="location">{{ str_limit($property->property_name,15) }} {{ str_limit($property->address,20) }}</div>
				<div class="like_item">
					<i class="fa fa-heart-o i1" aria-hidden="true"></i>
					<i class="fa fa-heart i2" aria-hidden="true"></i>
				</div>
			</a>
          </div>
        </div>
      </div>
	<?php $i++; ?>
    @endforeach
    <?php }else{
		echo '<p class="text-center">No Record Found...</p>';
	} ?>
    </div>
	<?php if(!empty($properties)){ ?>
	<div class="container text-center pagi">
        <!--begin:pagination -->
                @include('_particles.pagination', ['paginator' => $properties])             
         <!--end:pagination-->
    </div>
	<?php } ?>
  </section>
  <!-- End of Recent Properties -->
<hr />
<div class="container">
<div class="vendor_section">
<div class="col-sm-2">
	<img src="https://media.luxhabitat.ae/imagenes/1518527267.jpg" class="img-responsive img-circle">
</div>
<div class="col-sm-10">
	<h3>Andrew Cleator</h3>
	<p>Sales Director</p>
	<p>Dubai has become one of the favourite destinations for second-hand property buyers worldwide. Several people are attracted to its comfortable lifestyle, cosmopolitan environment and subtropical climate. It also offers outstanding and safe investment opportunities, with many high quality projects launching every month and a steady return on investment.
	</p>
	<a class="open-enquiry">Request information</a>
</div>
</div>
<div class="clearfix"></div>
<hr />
<div class="clearfix"></div>
<h4 id="popular_searches_title"></h4>
<ul class="list-inline cat_item" id="popular_searches">	
</ul>
</div>
@endsection
@push('scripts')
    <script>
    function getPropertyType(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/getPropertyTypeListType',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },
               success:function(res) {
                  //console.log(res);
                  $('#properties_ist').html(res);
                  $("#loading_overlay").css("display", "none");
               }
            });
    }
    //cookies searches
    let searchItemsArray = $.cookie("searchItems")? JSON.parse($.cookie("searchItems")): [];
    console.log("lenght" +searchItemsArray.length);
    var i =0;
    if(searchItemsArray.length>0)
    {
        $('#popular_searches_title').text('Popular searches');
        $.each(searchItemsArray, function(key, value) {
    	    i++;
    	    $("#popular_searches").append('<li><a href="{{ url('/')}}/search-properties/'+value.property_type_id+'">'+value.property_type_name+'</a></li>');
    	    if(i==10)
    	    {
    	        return false;
    	    }
        });
    }
	$('.property-box a.img-container').on('hover', function(e){
		$(this).siblings('.bottom-sec').show(); 
	});
</script>
@endpush


