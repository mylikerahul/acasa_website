@extends("app")
<?php 
$slug = str_replace(config('app.url'),"",collect(request()->segments())->last()); 
$canon = $slug;
?>
@section('canonical_url', config('app.url').''.$canon)



@section('head_title', 'Properties for Sale - List Your Dubai Home Online | ACASA')
@section('head_keywords', 'Properties for Sale')
@section('head_description', 'Choose ACASA. Personalized marketing & guidance on Dubai properties for sale. Get the best deal by listing your villa, apartment, townhouse, with us today.')
@section('head_url', Request::url())
@section('head_image', config('app.url').'public/assets/aboutus-mobile' . '.webp')

@section("content")
<style>
@import url('https://fonts.googleapis.com/css2?family=Fraunces:wght@300;400;500;600;700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500&display=swap');
.f-fra{font-family: 'Fraunces', serif !important;}
.f-dm{font-family: 'DM Sans', sans-serif !important;}
.pb-64{padding-bottom: 64px !important;}
.pt-64{padding-top: 64px !important;}
.mt-56{margin-top: 56px !important;}
.mb-20{margin-bottom: 20px !important;}
.pr-10p{padding-right: 10%;}
.gray-btn-bg {background: #dee2e6;border-radius: 33px !important;margin-right: 10px;}
.crop{background-size: cover !important;height:240px;}
.blog-border{padding:16px 26px 24px 26px;}
.mh-96{min-height: 96px;}
.blog-title1{min-height:95px;}
.loader{float: left;line-height: 22px;}
#short_by .dropdown:hover .dropdown-menu{display: block !important;box-shadow: 0px 2px 4px rgba(16, 24, 40, 0.3);}
#short_by .dropdown-menu{width: max-content;right: 0;top: 30px; z-index: 5;}
.pt-8{padding-top:8px;}
@media only screen and (max-width: 768px) {
  #short_by .dropdown-menu{top: 37px;right: -46px;width: unset;}
}
@media only screen and (max-width: 767px){
	.m-pl-0{padding-left: 0px !important;}
	.m-pr-0{padding-right: 0px !important;}
	.m-pr-10{padding-right: 10px !important;}
	.m-pt-40{padding-top: 40px;}
}
</style>
@include("_particles.search")        
<div id="loading_overlay" style="background-color: rgba(255, 255, 255, 0.75); position: fixed; left: 0px; top: 0px; right: 0px; bottom: 0px; margin: 0px; padding: 0px; z-index: 15000; display: none;">
    <img id="loading_icon" src="{{ URL::asset('public/site_assets/img/ajax-loader.gif')  }}" alt="Loading..." style="z-index: 15000; margin: 0 0 0 -50px; padding: 0; position: fixed; top: 200px; left: 50%;">
</div>
<?php 
$fs_val = (!empty($_REQUEST['sort']))? $_REQUEST['sort'] : '';
if($fs_val == 'featured'){ $fs_val = 'Featured'; }
if($fs_val == 'latest'){ $fs_val = 'Latest'; }
if($fs_val == 'older'){ $fs_val = 'Older'; }
if($fs_val == 'high_price'){ $fs_val = 'Price High To Low'; }
if($fs_val == 'low_price'){ $fs_val = 'Price Low To High'; }

if(!empty($type_data->descriptions)){ ?>
         @section('canonical_url', config('app.url').''.$type_data->slug)
        <div class="container">
        <?php
        $desc = $type_data->descriptions;
        if($desc != ''){
        ?>
        	<div class="col-xs-12 ps-0 light-bg">
            	<div class="col-sm-6" style="border-right: 1px solid #333;">
                	<p>{{@$type_data->heading}}</p>
                	<?php 
                	echo html_entity_decode($desc); ?>
                	<a data-toggle="modal" data-target="#request_info" class="open-enquiry white_bg">Send Enquiry</a>
                	<div class="clearfix"></div>
            	</div>
            	<div class="col-sm-6 ps-0">
                	<?php if(!empty($type_data->imageurl)){ ?>
                		<div style="height: 214px; background-image: url('<?php echo URL::asset('public/upload/website/'.$type_data->imageurl); ?>'); background-size: cover;"></div>
                	<?php } ?>
            	</div>
        	</div>
        <?php
        }
        ?>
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
        </div>
<?php 
}else{ 
	  $slug = str_replace(config('app.url'),"",collect(request()->segments())->last());
	  $c_slug = ($slug == '')? 'home' : str_replace('/', '',$slug);
	  $mod_res = DB::table('webcontrol')->select('*')->where('slug', $c_slug)->first();
	    if(!empty($mod_res)){
    ?>
    @section('canonical_url', config('app.url').''.$mod_res->slug)
	   <?php if(!empty($mod_res->imageurl)){ ?>
	    <div class="row ms-0">
		    <img style="min-width:100%;" src="<?php echo URL::asset('public/upload/website/'.$mod_res->imageurl.'.jpg'); ?>" class="img-responsive" />
	    </div>
	<?php } ?>
<?php 
    }
        if(!$properties->isEmpty() && $c_slug != 'privacy-policy' && $c_slug != 'terms-conditions' && $c_slug != 'sitemap' && $c_slug != 'disclaimer' && $c_slug != 'career'){ ?>
        <div class="m-show-only border-bottom-1 mmt-16 bg-white fs-18 lh-28 fw-400 c-black">
			<div class="row">
				<div id="filter" class="col-6 border-right-1 text-center pt-8 pb-8 pl-0 pr-0">
					<span><svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M20.1654 2.75H1.83203L9.16536 11.4217V17.4167L12.832 19.25V11.4217L20.1654 2.75Z" stroke="#757575" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg> Filter</span>
				</div>
				<div class="col-6 text-center pt-8 pb-8 pl-0 pr-0">
					<ul class="list-inline m-0" id="short_by">
						<li class="list-inline-item dropdown pr-0">
						<svg width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M6.5 20L10.5 16H7.5V4H5.5V16H2.5L6.5 20ZM11.5 8H20.5V10H11.5V8ZM11.5 12H18.5V14H11.5V12ZM11.5 4H22.5V6H11.5V4ZM11.5 16H16.5V18H11.5V16Z" fill="#757575"/>
</svg> <span>Sort by {{($fs_val !='')? ':'.$fs_val : ''}}</span>
							<ul class="dropdown-menu p-10 fw-400 border-0 pt-0 pb-0 lh-32">
								<?php $form_pro = (!empty($_REQUEST['for_prop']))? $_REQUEST['for_prop'] :''; ?>
								<li class="border-bottom"><a class="link c-black" href="?sort=featured">Featured</a></li>
								<li class="border-bottom"><a class="link c-black" href="?sort=latest">Latest</a></li>
								<li class="border-bottom"><a class="link c-black" href="?sort=older">Older</a></li>
								<li class="border-bottom"><a class="link c-black" href="?sort=high_price">Price High To Low</a></li>
								<li class="border-bottom"><a class="link c-black" href="?sort=low_price">Price Low To High</a></li>
							</ul>
						</li>
					</ul>
				</div>
			</div>
		</div>
		
		<div class="container-xxl pl-0 pr-0 property bg-white">
            <div class="container p-0" id="search_data">
                <div class="row pt-28 mpt-40">
				<div class="col-12 col-sm-9 col-lg-9 col-md-9 col-xl-9 col-xxl-9 p-0">
                    <h1 class="pl-0 m-0 h1_p mb-20">{{(!empty($mod_res->heading))? ucfirst(@$mod_res->heading) : 'Luxury Apartments for Sale in Dubai' }}</h1>
				</div>
				<div class="col-12 col-sm-3 col-lg-3 col-md-3 col-xl-3 col-xxl-3 p-0">
					<ul class="list-inline m-0 pull-right m-hide pt-12" id="short_by">
						 <li class="list-inline-item dropdown pr-0">
							<div class="togg p-0">
								<div class="sort_by">
									<span>Sort by {{($fs_val !='')? ':'.$fs_val : ''}}</span> <svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.5 12L6.5 9H4.25V0H2.75V9H0.5L3.5 12ZM7.25 3H14V4.5H7.25V3ZM7.25 6H12.5V7.5H7.25V6ZM7.25 0H15.5V1.5H7.25V0ZM7.25 9H11V10.5H7.25V9Z" fill="#757575"/></svg>
								</div>
							</div>
							<ul class="dropdown-menu top-list p-10 fw-400 border-0 pt-0 pb-0">
								<?php $form_pro = (!empty($_REQUEST['for_prop']))? $_REQUEST['for_prop'] :''; ?>
								<li class="border-bottom"><a class="link c-black" href="?sort=featured">Featured</a></li>
								<li class="border-bottom"><a class="link c-black" href="?sort=latest">Latest</a></li>
								<li class="border-bottom"><a class="link c-black" href="?sort=older">Older</a></li>
								<li class="border-bottom"><a class="link c-black" href="?sort=high_price">Price High To Low</a></li>
								<li class="border-bottom"><a class="link c-black" href="?sort=low_price">Price Low To High</a></li>
							</ul>
						</li>
					 </ul>
				</div>
                <!--<p class="p-0 lh-28 fs-18 fw-400 c-light"><?php echo (!empty($mod_res->descriptions_other))? html_entity_decode(@$mod_res->descriptions_other) : 'Browse our selection of the best areas to live in Dubai'; ?></p>-->
                </div>
                <div class="row pb-24 mpb-10" id="load_more_data">
                <?php 
					$i = 1;
					$pc = 0;
					if (!$properties->isEmpty()) {
						$disp = array();
						$pc = count($properties);
				?>
					@foreach($properties as $it => $property)
						@php
							$position = ($i - 1) % 3;

							if ($position === 0) {
								$pclass = 'pl-0 pr-12';
							} elseif ($position === 1) {
								$pclass = 'pl-12 pr-12';
							} else {
								$pclass = 'pl-12 pr-0';
							}
						@endphp

						<div class="pitem col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 col-xxl-4 pb-36 m-pr-0 m-pl-0 item_property {{ $pclass }}" item-id="{{ $property->id }}">
							{!! property_item($property) !!}
							@php $disp[] = $property->id; $i++; @endphp
						</div>
					@endforeach
				<?php 
					} else {
						echo '<p class="text-center">No Record Found...</p>';
					} 
				?>

                </div>
        	    <!--<center class="">
        	        <input type="hidden" id="count_property" value="0" />
        	        <input type="hidden" id="counter" value="0" />
					<input type="hidden" id="loaded_items" value="{{implode(',',$disp)}}" />
                    <button onclick="load_more_property()" class="btn btn-outline" id="load_more_property" style="width:250px; border: 2px solid black;">Show More Properties <i class="fa fa-spinner fa-spin loader" style="display:none;"></i></button>
                </center>-->
				@include('_particles.pagination', ['paginator' => $properties])
		</div>
				<div class="row p-56 pt-0 pb-0 pr-0 m-pl-0 mt-56" style="background: #F7F7F7;">
					<div class="col-12 col-lg-6 col-md-6 col-sm-12 pt-64 pb-64">
						<h3 class="pf fs-48 mfs-36 lh-1_2 c-14 ls-02 text-start mb-2" style="font-weight: 300 !important;">Acasa is now the official marketing channel partner of Manzil Life.</h3>
						<p class="fs-18 lh-28 fw-400 c-light pr-10p m-pr-0">Together, we are building more than just business—we're cultivating a vibrant, connected community of homeowners, travelers, and investors.</p>
					</div>
					<div class="col-12 col-lg-6 col-md-6 col-sm-12 pr-0 m-pl-0">
						<img class="w-100" src="{{ URL::asset('public/assets/img/Frame 1211.png') }}">
					</div>
				</div>
			<div class="container p-0" id="search_data">
                <div class="row pt-70 m-pt-40" id="load_more_blogs">
                    <center><h2 class="pb-36 fs-36">Blogs</h2></center>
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
							$img_path = URL::asset('public/upload/no-image.png');
						}
        				?>
						<div class="col-12 col-xl-4 col-md-6 col-xxl-4 col-sm-4 col-xs-4 pl-0 bpr-30 mp-0 tp-1">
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
        	    @endif
                </div>
                <input type="hidden" id="count_blogs" value="" />
                <center class="pt-36 pb-70">
				<!-- onclick="load_more_blogs({{$mc}}) id="load_more_blogs"" -->
                    <a href="{{url('/blogs')}}" class="btn btn-outline"  style="width: 186px; border: 2px solid black;">View more blogs <i class="fa fa-spinner fa-spin loader" style="display:none;"></i></a>
                </center>
            </div>
        </div>
         <?php } ?> 
 <?php 
 } ?>
@endsection
@push('scripts')
<script>
    function load_more_blogs(fc){
        var get_from = $('#count_blogs').val();
        if(get_from == ''){get_from = fc;}
        var get_to = (parseInt(get_from) + 3);
        $.ajax({
            type:'POST',
            url:'{{ url('/')}}/load_more_blogs',
            data:{
               "get_from" : get_from,
               "_token": "{!! csrf_token() !!}"
               },
            beforeSend: function(){
                $("#load_more_blogs .loader").css("display", "block");
            },
            success:function(res) {
              $('#load_more_blogs').append(res);
              //alert(get_to);
              $('#count_blogs').val(get_to);
              $("#load_more_blogs .loader").css("display", "none");
            },
			error: function (error) {
				$("#load_more_blogs .loader").css("display", "none");
				colsole.log(error);
			}
        });
    }    
    function load_more_property(){
        var get_from = $('#count_property').val();
		var loaded_items = $('#loaded_items').val();
        get_from = parseInt(get_from);
        var get_to = (get_from + 12);
        var counter = $('#counter').val();
        if(counter == 0){
            $.ajax({
                type:'POST',
                url:'{{ url('/')}}/load_more_property',
                data:{
                   "get_from" : get_to,
				   "loaded_items" : loaded_items,
                   "filter" : '<?php echo (!empty($filter))? json_encode($filter) : ''; ?>',
                    "filter_like" : '<?php echo (!empty($filter_like))? json_encode($filter_like) : ''; ?>',
                    "join_filter" : '<?php echo (!empty($join_filter))? json_encode($join_filter) : ''; ?>',
					'short_by' : '<?php echo (!empty($_REQUEST['sort']))? $_REQUEST['sort'] : ''; ?>',
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                    $('#counter').val(1);
                    $("#load_more_property .loader").css("display", "block");
                },
                success:function(res) {
					//alert(res);
                    $('#counter').val(0);
                  $('#load_more_data').append(res);
                  $('#count_property').val(get_to);
                  $("#load_more_property .loader").css("display", "none");
				  
					  var loadeditems = new Array();
					  $('#load_more_data .item_property').each( function () {
							loadeditems.push($(this).attr("item-id"));
					  });
					  $('#loaded_items').val(loadeditems.join(","));
					  console.log(res);
                },
			error: function (error) {
				$("#load_more_property .loader").css("display", "none");
				colsole.log(error);
			}
            });
        }
    }
</script>
<script type="text/javascript">
    jQuery(document).ready(function() {
		jQuery('#filter').on('click', function(){
			jQuery('#search_nav').trigger('click');
		});
	/*
		var i = 0;
		$('#load_more_data .pitem').each(function() {
			i++;
			if (i%3==0) {
			   $(this).addClass("pr-0"); 
			}
		});
	*/
    });
</script>
@endpush


