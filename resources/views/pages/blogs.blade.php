@extends("app")
@section('head_title', 'All Properties | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'blogs')
@section('head_image', config('app.url').'public/assets/logo' . '.png' . '.webp')
@section("content")
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet"> 
<style>
.blog-heading{font-style: normal; min-height: 85px; color: #161616;font-size: 24px;line-height: 32px; min-height: 85px;}
.blog-heading1{font-style: normal;color: #161616;font-size: 20px;line-height: 30px;}
.fw-500{font-weight: 500;letter-spacing: -0.02em;}
.fw-600{font-weight:600;}
.p{min-height: 118px;}
.pt-87{padding-top: 75px;}
.pt-80{padding-top: 80px;}
.mt-32{margin-top:32px;}
.crop{background-size: cover !important;height:280px;}
.exclusive-container {background: none !important;padding: 0;}
.exclusive-container a {text-transform: capitalize !important;background:#fff !important;}
.radius-0{border-radius:0px !important;}
.p-24{padding:24px;}
.pt-8{padding-top:8px;}.pt-6{padding-top:6px;}
.pt-36{padding-top:36px;}
.mh-96{min-height: 96px;}
.pagi{padding-top:20px; border-top:1px solid #CACACA;}
.mh-118{min-height: 118px; max-height: 118px;}

.pagi ul{margin:0;}
.blog-border {padding: 16px 26px 16px 26px;}
@media only screen and (max-width: 768px) {
	.pt-87 {padding-top: 40px;}
	.pt-8{padding-top:12px;}
	.mh-96{min-height:auto;}
	.blog-heading{font-weight: 400;font-size: 20px;line-height: 32px;}
	.blog-heading1{font-weight: 400;font-size: 20px;line-height: 32px;}
	.publish_date{font-weight:500;}
	.blog-border {padding: 16px;}
	.mpt-32{padding-top:32px;}
	.mpb-32{padding-bottom:32px;}
	.mbt-0{border-top:0px !important;}
	.mbb-0{border-bottom:0px !important;}
}
@media only screen 
  and (min-device-width: 768px) 
  and (max-device-width: 1024px) 
  and (orientation: portrait) 
  and (-webkit-min-device-pixel-ratio: 1) {
	.container, .container-md, .container-sm {max-width:94%;}
	.tp-0{padding: 0 0 7px 0 !important;}
	.tpr-15{padding-right:15px !important;}
	.tpw-60{width:63.333% !important;}
	.timgwc .crop{height:135px;}
	.t-hide{display:none}
	.tp-15{padding:0 15px !important;}
	.tp-2{padding-right:8px !important;}
	.tp-1{padding-left:8px !important;}
	.t-show{display:block !important;}
	.full-width{width:100% !important; margin:0;}
	.blog-title{font-size: 15px;line-height: 20px;}
	.navbar.navbar-expand-lg.navbar-light.bg-light{margin-top: 36px !important;}
	.blog-border {padding: 16px 16px 16px 16px;}
	.mh-96 {min-height: 135px;}
}
@media only screen and (min-width: 768px) and (max-width: 991px){
	.t-show{display: block !important;}
}
	</style>
<div class="container-xxl pl-0 pr-0">
    <div class="container p-0">
        <div class="row pt-80 tp-0">
            <h1 class="blog-heading fw-500 pt-0 pl-0 pr-0 pb-32 m-0" style="font-family:inter!important;">{{(!empty($blog->heading))? $blog->heading : ''}}</h1>
			@if(!empty($blog->descriptions))
				<p class="p-0"><?php echo (!empty($blog->descriptions))? strip_tags(html_entity_decode($blog->descriptions)) : ''; ?></p>
			@endif
        </div>
        @if(count($blogs)>0)
        <?php $i = 1; $i1 = 1; ?>
        <div class="row pb-24 mp-0 mpb-10 tp-0">
	        @foreach($blogs as $blog)
	            <?php 
				$dot = '';
	            $title = $blog->title;
				$tlen = strlen($title);
				if($i == 2 || $i == 3){
					if($tlen > 60){
						$title = substr($title, 0, 60).'...';
					}else{
						$title = $title;
					}
				}
				$desc =strip_tags($blog->descriptions);
				$dlen = strlen($desc);
				if($dlen > 30){
					$desc = substr($desc, 0, 30).'...';
				}else{
					$desc = $desc;
				}
				
	            $link = URL::to('/').'/blogs/'.$blog->slug;
	            $img = (!empty($blog->imageurl))? URL::asset('public/upload/blogs/').'/'.$blog->imageurl.'.webp' : URL::asset('public/upload/gallery/default_property.gif'); 
	            $d=strtotime($blog->publish_date);
				$publish_date = date("d M y", $d);
				$year = date("y", $d);
				$publish_date = (!empty($publish_date))? $publish_date : '';
				$desktop_btn_txt = '';
				$mobile_btn_txt = '';
				
				if(!empty($blog->category)){
				$scat = \App\Models\Category::where('slug', $blog->category)->first();
				$desktop_btn_txt = (!empty($scat->category_name))? $scat->category_name : 'Design';
				$mobile_btn_txt = $desktop_btn_txt;
				}
				$acl = ($i == 1)? 'pt-20 pb-0' : 'pt-16 pb-0';
				$acl1 = ($i == 1)? 'col p-0' : 'col p-0';
				$writer = (!empty($blog->writer))? $blog->writer :1;
				$user = getUserInfo($writer);
				$writer = (!empty($user->full_name))? $user->full_name : '';
				$img_path ='';
				if(!empty($user->image_icon)){
					$img_path = url('/public/upload/members/'. $user->image_icon .'-s.webp'); 
				}else{
					$img_path = url('/public/upload/no-image.webp');
				}
				$h5_class = 'mh-48';
				$th_span = '<!--
					<div class="row '.$acl.'">
						<div class="'.$acl1.'" style="flex: 0 0 0%">
							<img style="border-radius: 100%;width:40px; height:40px;" src="'.$img_path.'" />
						</div>
						<div class="col-10 pr-0 tpw-60 pl-12">	
							<span class="p-0">
								<div class="auther">'.$writer.'</div>
								<div class="publish_date">'.$publish_date.'</div>
							</span>
						</div>
					</div>-->';
				$smc = '';
				$img_class = 'mmh-141 h-active';
				$cat_link = url('/blogs/dubai/'.$blog->category);
				if($i == 1){
					$desc = strip_tags($blog->descriptions);
					if($dlen > 296){
						$desc = substr($desc, 0, 296).'...';
					}else{
						$desc = $desc;
					}
					$item = '
							<div class="row mpb-15">
								<div class="col-12 p-0">
									<a class="link" href="'.$link.'">
										<div class="crop radius-0" style="background-image:url('.$img.')"></div>
									</a>
								</div>
								<div class="col-12 pl-0 pr-0">
									<div class="exclusive-container pl-0 ml-0">
										<a href="'.$cat_link.'" class="btn white-btn font-captal">'.$desktop_btn_txt.'</a>
									</div>
									<a class="link fs-16 lh-18 m-0" style="padding-bottom: 12px;" href="'.$link.'">
										<div class="row">
											<div class="col-11 pl-0 pr-0 pb-12 blog-heading pt-8 m-0 fw-600">'.$title.'</div>
											<div class="col-1 p-0">
												<img src="'. URL::asset('public/assets/svg/arrow-up-right.svg') .'" class="pull-right p-10" alt="Arrow Top" />
											</div>
										</div>
									</a>
									<p class="p pr-0 m-0 t-show m-hide mh-118">'.$desc.'</p>'.
									$th_span.'
								</div>
							</div>';
				}elseif($i == 2 || $i == 3){
					$item = '
						<div class="row mpb-15 mpt-15 tp-0 timgwc">
							<div class="col-12 col-sm-12 col-lg-6 col-xl-6 col-xxl-6 p-0 mbb-0">
								<a class="link" href="'.$link.'">
								<div class="crop radius-0" style="background-image:url('.$img.')"></div>
								</a>
							</div>
							<div class="col-12 col-sm-12 col-lg-6 col-xl-6 col-xxl-6 blog-border mbt-0 mpb-15 p-24">
							<div class="exclusive-container pl-0 ml-0">
								<a href="'.$cat_link.'" class="btn white-btn font-captal">'.$desktop_btn_txt.'</a>
							</div>
								<a class="link fs-16 lh-18 m-0" href="'.$link.'">
									<div class="row">
										<div class="col-12 pl-0 pr-0 pt-6 pt-12 m-hide">'.$title.'</div>
										<div class="col-11 pl-0 pr-0 pt-6 pt-12 m-show-only">'.$blog->title.'</div>
										<div class="col-1 p-0 m-show-only">
											<img src="'. URL::asset('public/assets/svg/arrow-up-right.svg') .'" class="pull-right p-10" alt="Arrow Top Web" />
										</div>
									</div>
								</a>
								<div class="clearfix"></div>
								'.$th_span.'
							</div>
						</div>';
				}else{
					if($tlen > 90){
						$title = substr($title, 0, 90).'...';
					}else{
						$title = $title;
					}
						$item = '
							<div class="row mpb-0 mpt-32">
								<div class="col-12 p-0">
									<a class="link" href="'.$link.'">
										<div class="crop crop radius-0" style="background-image:url('.$img.')"></div>
									</a>
								</div>
								<div class="col-12 pl-0 pr-0">
									<div class="exclusive-container pl-0 ml-0">
										<a href="'.$cat_link.'" class="btn white-btn font-captal">'.$desktop_btn_txt.'</a>
									</div>
									<a class="link fs-16 lh-18 m-0" href="'.$link.'">
										<div class="row">
											<div class="col-11 pl-0 pr-0 pt-6">'.$title.'</div>
											<div class="col-1 p-0">
												<img src="'. URL::asset('public/assets/svg/arrow-up-right.svg') .'" class="pull-right p-10" alt="Arrow Top Webp" />
											</div>
										</div>
									</a>
									'.$th_span.'
								</div>
							</div>';
				}
				if($i == 1){
				   echo '<div class="col-xl-6 col-md-6 col-xxl-6 col-sm-12 col-xs-12 pl-0 mp-0 tpr-15">'.$item.'</div>';
				}else if($i == 2){ 
				    echo '<div class="col-12 col-xl-6 col-md-6 col-xxl-6 col-sm-12 col-xs-12 pr-0 mp-0 row">
					<div class="col-12 col-xl-12 col-md-12 col-xxl-12 col-sm-6 pb-24 mp-0 mpt-15 tp-0">'.$item.'</div>';
				}else if($i == 3){ 
					echo '<div class="col-12 col-xl-12 col-md-12 col-xxl-12 col-sm-6 mp-0 mpt-15">'.$item.'</div></div></div>';
				}else{
					$tcl ='';
					if($i1 % 2 == 0){$tcl = 'tp-1';}else{$tcl = 'tp-2';}
				    if($i1 % 3 == 0){ 
						$cl1 = 'col-12 col-xl-4 col-md-6 col-xxl-4 col-sm-6 col-xs-4 pl-0 pr-0 mp-0'; 
					}else{ 
						$cl1='col-12 col-xl-4 col-md-6 col-xxl-4 col-sm-6 col-xs-4 pl-0 bpr-30 mp-0'; 
					}
				    if($i == 4){ 
					?>
					</div>
					</div>
					<!--<div class="container-xxl pl-0 pr-0 fixme" id="blog_header" style="z-index: 5;">
						<div class="pl-0 pr-0 white-bg blog-cat  mt-32">
							<div class="container p-0">
								<div class="row top-list-row">
									<div class="col-10 pl-0 m-hide">
										<ul class="list-inline top-list m-0">
											<?php 
											$slug = str_replace(URL::to('/'),"",collect(request()->segments())->last());
											?>
											<li class="list-inline-item {{($slug == 'blogs')? 'active-nav' : ''}}"><a href="{{url('/blogs')}}" class="link">All</a></li>
											@foreach($allcate as $cat)
												<li class="list-inline-item {{($slug == $cat->slug)? 'active-nav' : ''}}"><a href="{{url('/blogs/dubai/'.$cat->slug)}}" class="link">{{$cat->category_name}}</a></li>
											@endforeach
										</ul>
									</div>
									<div class="col-10 p-0 m-show-only t-show">
										<button class="btn btn-outline dropdown mt-2 mb-2" id="filter"> <i class="fa fa-filter" aria-hidden="true"></i> Filter</button>
										<ul class="dropdown-menu" id="filter_dropdown">
											<?php 
											$i = 1; 
											$cc = count($allcate);
											?>
											@foreach($allcate as $cat)
												<li><a class="dropdown-item" href="{{url('/blogs/dubai/'.$cat->slug)}}" class="link">{{$cat->category_name}}</a></li>
												@if($i != $cc)
												<li><hr class="dropdown-divider m-0 mm-0"></li>
												@endif
											<?php $i++; ?>    
											@endforeach
										</ul>
									</div>
									<div class="col-2 p-0"><a class="btn text-white bg-black fs-14 pull-right mt-2 mb-2 mmt-0" href="#subsrcibe">Subscribe</a></div>
								</div>
							</div>
						</div>
					</div>-->
					<div class="container-xxl pl-0 pr-0">
					<div class="container p-0">
					<?php
						echo '<div class="row pt-56 pb-0 mp-0 mpt-0 blog_items tp-0">
						<h2 class="blog-heading fw-500 pb-32 text-start pl-0 pr-0 mpb-0 mpt-32 mm-0">All blog posts</h2>'; 
					}

				    echo '<div class="'.$cl1.' '.$tcl.'">'.$item.'</div>';
				    $i1++;
				}    
	            ?>
			<?php $i++; ?>
	        @endforeach
	    </div>
	    @endif
		<div id="subsrcibe"></div>
		<div class="clearfix"></div>
		<div class="text-center pagi mpt-32 pb-56 mpb-32">
            @include('_particles.pagination', ['paginator' => $blogs])
         </div>
    </div>

	<div class="container p-0 m-40 ml-0 mr-0">
		<div class="blog-subscribe">
		<div class="row">
			<div class="col-12 col-sm-7 col-md-7 col-lg-7 col-xl-7 col-xxl-7 pr-10p mp-0">
				<h4 class="mpr-0">Subscribe to our Newsletter</h4>
				<p>Stay up to date with the latest news and updates</p>
			</div>
			<div class="col-12 col-sm-5 col-md-5 col-lg-5 col-xl-5 col-xxl-5 mp-0">
					@if(getcong('signup_newslatter') == 1)
                {!! Form::open(array('url' => array('subscribe'),'name'=>'search_form','id'=>'newsletter-form','role'=>'form')) !!}
        			<div class="input-group mb-3" style="margin: 20px 0px;">
					@if(Session::has('flash_message_subscribe'))  		
						<button style="display:none" id="on_success" data-bs-toggle="modal" data-bs-target="#on_success_newslatter">On Success</button>
						<div class="modal fade" id="on_success_newslatter" tabindex="-1" aria-labelledby="on_success_newslatter" aria-hidden="true">
							<div class="modal-dialog">
								<div class="modal-content">
									<div class="modal-header border-0">
										<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
										<!--<div class="modal-title">Subcribe to our Newsletter</div>-->
									</div>
									<div class="modal-body">
										<div class="row p-0">
											<div class="col-12 pl-0 pr-0 text-center pt-15 pb-15">
												<h4>You’ve successfully subscribed</h4>
												<p>Nice! You’ll start to receive newsletter from our <br />team, every week.</p>
												<div class="text-center">
													<button type="button" class="btn bg-black text-white btn-continue" data-bs-dismiss="modal" aria-label="Close">Continue Browsing</button>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					@endif
					@if(Session::has('error_flash_message'))
						<button style="display:none" id="on_success" data-bs-toggle="modal" data-bs-target="#on_success_newslatter">On Fail</button>
						<div class="modal fade" id="on_success_newslatter" tabindex="-1" aria-labelledby="on_success_newslatter" aria-hidden="true">
							<div class="modal-dialog">
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
										<div class="modal-title">Something Went Wrong..</div>
									</div>
									<div class="modal-body">
										<div class="row p-0">
											<div class="col-10">
												<h4>{{ Session::get('error_flash_message') }}</h4>
												<div class="text-left">
													<button type="button" class="btn bg-black text-white pull-left" data-bs-dismiss="modal" aria-label="Close">Close</button>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					@endif
                        <meta name="_token" content="{!! csrf_token() !!}"/>
                        <div class="row">
							<div class="col-12 col-sm-8 col-md-12 col-lg-8 col-xl-8 p-0 p-0">
								<div class="newsletter news_button">
									<input class="float_input w-100" type="text" name="email" id="email_id" placeholder="Enter your email" required="">
								</div>
							</div>
							<div class="col-12 col-sm-3 col-md-3 col-lg-3 col-xl-3 pr-0">
								<button type="submit" class="btn btn-default btn_float bg-black text-white m-hide t-hide" style="padding: 12px 24px;">Subscribe</button>
							</div>
							<div class="form-control border-0 col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 p-0" style="padding-top:8px !important;">
							<div class="form-check pb-20">
								<input type="checkbox" class="form-check-input" name="term" checked="" value="1" id="agreed" style="border-radius: 100%;" required="">
								<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="https://www.acasa.ae/terms-conditions" class="text-black">Terms &amp; Conditions</a> and <a href="url('/privacy-policy')}}" class="text-black">Privacy Policy</a></label>
							</div>
							</div>
							<button type="submit" class="btn btn-default btn_float bg-black text-white m-show-only t-show" style="padding: 12px 24px;">Subscribe</button>
						</div>
        			</div>
        		{!! Form::close() !!}
    		  @endif
				</div>
		</div>
		</div>
	</div>

@endsection
@push('scripts')
<script type="text/javascript">
	$( document ).ready(function(){
	    $("#filter").on('click', function(){
			$("#filter_dropdown").toggle();
		});
		//
		$('#mypopup_subs').on('click', function(){
			$('#email_id_2').focus();
		});
	});
	
var fixmeTop = $('.fixme').offset().top;
$(window).scroll(function() {
    var currentScroll = $(window).scrollTop();
    if (currentScroll >= fixmeTop) {
        $('.fixme').css({
            position: 'fixed',
			top: '62px'
        });
    } else {
        $('.fixme').css({
			position: 'static',
			top:'unset'
        });
    }
});
</script>
@endpush