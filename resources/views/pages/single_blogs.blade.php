@extends("app")
@section('head_title', $blog->seo_title.' | ACASA')
@section('head_description', $blog->seo_description)
@section('head_keywords', $blog->seo_keywork)
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'blogs/'.$blog->slug)
@section('head_image', config('app.url').'public/upload/blogs/'.$blog->imageurl .'.webp')
@section("content")
<style>
	.crop{background-size: contain !important;height:640px;}
	.exclusive-container {background: none !important;padding: 0;margin: 0;}
	.exclusive-container a {text-transform: capitalize !important;background:#fff !important;}
	.blog-single h2{font-size:1.6em}
	.blog-single .blog-desc p{font-weight: 400;color: #666666;margin-bottom:6px;margin-top:6px;font-size: 18px;line-height: 28px;margin-left:0; margin-right:0;padding-left:0; padding-right:0;}
	.blog-single .blog-desc strong, .blog-single .blog-desc b{font-style: normal;font-weight: 600;color: #161616;margin:0;font-size:18px;line-height:28px;}
	.sticky{position: sticky;}
	.w-40{width: 40px;}
	.fs-20{font-size: 20px; line-height: 28px;}
	.blog-single .blog-desc img{width:100% !important; height:100% !important;}
	@media only screen and (max-width: 768px){
		.crop{height:240px;}
	}
	@media only screen 
  and (min-device-width: 768px) 
  and (max-device-width: 1024px) 
  and (orientation: portrait) 
  and (-webkit-min-device-pixel-ratio: 1) {
	.container, .container-md, .container-sm {max-width:94%;}
	.blog_items .blog-border{min-height: 220px !important;padding: 10px 0px 0px 24px !important;}
	.auther, .publish_date{font-size: 14px !important;}
	.tp-0{padding: 0 0 7px 0 !important;}
	.tpr-15{padding-right:15px !important;}
	.tpw-60{width:63.333% !important;}
	.crop{height: 400px;}
	.t-hide{display:none}
	.tp-15{padding:0 15px !important;}
	.tp-2{padding-right:8px !important;}
	.tp-1{padding-left:8px !important;}
	.t-show{display:block !important;}
	.full-width{width:100% !important; margin:0;}
	.blog-title{font-size: 15px;line-height: 20px;}
	.navbar.navbar-expand-lg.navbar-light.bg-light{margin-top: 36px !important;}
	.pt-87 {padding-top: 88px !important;}
}
.blog-single h2{padding:0 !important; text-align:left !important;}
.blog-single h1{font-size: 35px; line-height: 45px;}
</style>
<div class="container p-0 blog-single relative" style="background: #f7f7f7;z-index:7;">
	<div class="row pt-70">
			<div class="col-12 col-sm-6 col-md-6 col-xl-6 col-xxl-6 mp-0">
				<div class="exclusive-container">
					<a href="{{ url('/blogs/dubai/'.$blog->category)}}" class="btn white-btn font-captal">{{ (!empty($blog->category))? $blog->category : ''}}</a>
					<!--<span>6 min Read</span>-->
				</div>
				<h1 class="pt-15 mfs-36">{{$blog->title}}</h1>
				<p class="pt-15 fs-20 fw-600">{{$blog->sub_title}}</p>
				
				<p class="p pr-15"><?php 
				$writer = (!empty($blog->writer))? $blog->writer :1;
				$user = getUserInfo($writer);
				$writer = (!empty($user->full_name))? $user->full_name : '';
				
				$img_path ='';
				if(!empty($user->image_icon)){
					$img_path = URL::asset('public/upload/members/'.$user->image_icon).'-s.webp'; 
				}else{
					$img_path = URL::asset('public/upload/no-image.webp');
				}
				
				?></p>
				<!--
				<div class="row pt-20 pb-20">
					<div class="col p-0" style="flex: 0 0 0%">
						<img style="width:40px; height:40px; border-radius:100%" src="{{$img_path}}" />
					</div>
					<div class="col-10 pr-0">	
						<span class="p-0">
						
							<div class="auther">{{(!empty($writer))? $writer : ''}}</div>
							<div class="publish_date" style="font-weight: 500;">Published 
								<?php
									$d=strtotime($blog->publish_date);
									$publish_date = date("d M y", $d);
									echo(!empty($publish_date))? $publish_date : '';
								?>
							</div>
						</span>
					</div>
				</div>-->
			</div>
			<div class="col-12 col-sm-6 col-md-6 col-xl-6 col-xxl-6 mp-0">
				<div class="pt-36 w-100">
				<?php
					echo '<div class="crop" style="background-image:url('.URL::asset('public/upload/blogs/'. $blog->imageurl .''.'.webp').')"></div>';
				?>
				</div>
			</div>
	</div>
</div>
<div class="container mmt-0 blog-single mpl-0 mpr-0 ml-0 mr-0">
    <div class="row mt-40 pb-70 mpl-0 mpr-0 mmt-36 mpb-0">
		<div class="col-3 col-sm-3 col-lg-3 col-md-12 col-xl-3 col-xxl-3 m-hide t-hide relative">
			<div class="sticky" style="top:120px;">
			<hr style="margin-top: 8px;background: #E4E7EC;" />
    	    <ul class="pb-36 m-0 list-inline list-group list-group-horizontal" style="border-bottom: 1px solid #E4E7EC;">
            	<li class="blog-icon"><a href="https://www.instagram.com/ae.acasa/" target="_blank"><img class="w-40" alt="Instagram" src="{{ URL::asset('public/assets/instagram.webp') }}" /></a></li> 
            	<li class="blog-icon"><a href="https://shorturl.at/IoZ9p" target="_blank"><img alt="Whatsapp" class="w-40" src="{{ URL::asset('public/assets/whatsapp.webp') }}" /></a></li> 
				<li class="blog-icon"><a href="https://www.facebook.com/ae.acasa/" target="_blank"><img alt="Facebook" class="w-40" src="{{ URL::asset('public/assets/facebook.webp') }}" /></a></li> 
				<li class="blog-icon"><a href="https://www.linkedin.com/company/ae-acasa/" target="_blank"><img class="w-40" alt="Linkedin" src="{{ URL::asset('public/assets/linkedin.webp') }}" /></a></li>
				<li class="blog-icon"><a href="https://www.youtube.com/@ae_acasa" target="_blank"><img alt="Youtube" src="{{ URL::asset('public/assets/svg/youtube-1.svg') }}" style="border: 2px solid #e0e0e0; border-radius: 8px; padding: 10px; width: 38px;" /></a></li>
				<li class="blog-icon"><a href="https://www.threads.net/@ae.acasa" target="_blank"><img alt="Threads" src="{{ URL::asset('public/assets/svg/threads-1.svg') }}" style="border: 2px solid #e0e0e0; border-radius: 8px; padding: 10px; width: 38px;" /></a></li>
			</ul>
			<div class="clearfix"></div>
			<div class="pt-20">
            @if(getcong('signup_newslatter') == 1)
                {!! Form::open(array('url' => array('subscribe'),'name'=>'search_form','id'=>'newsletter-form','role'=>'form')) !!}
    			<h5 class="fs-18">Subcribe to our Newsletter</h5>
    			<p>Get the latest articles on all things data delivered straight to your inbox.</p>
    			<div class="input-group mb-3" style="margin: 20px 0px;">
                    @if(Session::has('flash_message_subscribe'))
                    <p class="w-100 alert {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('flash_message_subscribe') }}
						<button type="button" class="btn-close" style="float: right;margin-top: 5px; width: 8px; height: 8px;" data-bs-dismiss="alert" aria-label="Close"></button>
					</p>
                    @endif
                    @if(Session::has('error_flash_message'))
                    <p class="alert {{ Session::get('alert-class', 'alert-info') }}">{{ Session::get('error_flash_message') }}</p>
                    @endif
                      <meta name="_token" content="{!! csrf_token() !!}"/>
                       <input type="text" class="form-control pb-15 w-100" name="email" id="email_id" placeholder="Enter your email address" aria-label="Enter your email address" 
                       style="border-color: #999; !important;margin-bottom: 10px;" required>
					   
						<div class="form-control border-0 p-0">
							<div class="form-check pb-20">
								<input type="checkbox" class="form-check-input" name="term" checked="" value="1" id="agreed" 
								style="border-radius: 100%;" required="">
								<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="text-black">Terms &amp; Conditions</a> and <a href="{{url('/privacy-policy')}}" class="text-black">Privacy Policy</a></label>
							</div>
						</div>
    			       <button class="btn btn-outline-secondary w-100" type="submit" style="background-color: #000 !important; color: white; border-radius: 0px;">Subscribe</button>
    			 </div>
    		{!! Form::close() !!}
    	  @endif
    	    </div>
			</div>
		</div>
        <div class="col-12 col-sm-9 col-lg-9 col-md-12 col-xl-9 col-xxl-9 mp-0">
			<div class="row pl-80 pr-80 blog-desc mp-0">
				<?php 
					echo html_entity_decode(str_replace('\"', '', str_replace('<p>&nbsp;</p>', '',$blog->descriptions))); 
					//echo html_entity_decode($blog->descriptions, ENT_QUOTES, "UTF-8");
				?>
			</div>
        </div>
       </div>
	<div class="col-12 m-show-only t-show relative">
			<div class="row">
					<div class="col-12">
						<hr style="margin-top: 8px;background: #E4E7EC;" />
						<ul class="pb-36 m-0 list-inline list-group list-group-horizontal" style="border-bottom: 1px solid #E4E7EC;">
							<li class="blog-icon"><a href="https://www.instagram.com/ae.acasa/" target="_blank"><img class="w-40" alt="Instagram" src="{{ URL::asset('public/assets/instagram.webp') }}" /></a></li> 
							<li class="blog-icon"><a href="https://wa.link/n29l78" target="_blank"><img alt="Whatsapp" class="w-40" src="{{ URL::asset('public/assets/whatsapp.webp') }}" /></a></li> 
							<li class="blog-icon"><a href="https://www.facebook.com/ae.acasa/" target="_blank"><img alt="Facebook" class="w-40" src="{{ URL::asset('public/assets/facebook.webp') }}" /></a></li> 
							<li class="blog-icon"><a href="https://www.linkedin.com/company/ae-acasa/" target="_blank"><img class="w-40" alt="Linkedin" src="{{ URL::asset('public/assets/linkedin.webp') }}" /></a></li>
							<li class="blog-icon"><a href="https://www.youtube.com/@ae_acasa" target="_blank"><img alt="Youtube" src="{{ URL::asset('public/assets/svg/youtube-1.svg') }}" style="border: 2px solid #e0e0e0; border-radius: 8px; padding: 10px; width: 38px;" /></a></li>
							<li class="blog-icon"><a href="https://www.threads.net/@ae.acasa" target="_blank"><img alt="Threads" src="{{ URL::asset('public/assets/svg/threads-1.svg') }}" style="border: 2px solid #e0e0e0; border-radius: 8px; padding: 10px; width: 38px;" /></a></li> 
						</ul>
						<div class="clearfix"></div>
					</div>
				<div class="col-12 pt-36">
				@if(getcong('signup_newslatter') == 1)
					{!! Form::open(array('url' => array('subscribe'),'name'=>'search_form','id'=>'newsletter-form','role'=>'form')) !!}
					<div class="row">
						<div class="col-12 col-md-6 mt-3">
							<h4 class="fs-18">Subcribe to our Newsletter</h4>
							<p>Get the latest articles on all things data delivered straight to your inbox.</p>
						</div>
						<div class="col-12 col-md-6">
							<div class="input-group mb-3 mt-3" style="margin: 20px 0px;">
								@if(Session::has('flash_message_subscribe'))
								<p class="w-100 alert {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('flash_message_subscribe') }}
									<button type="button" class="btn-close" style="float: right; margin-top: 5px; width: 8px; height: 8px;" data-bs-dismiss="alert" aria-label="Close"></button>
								</p>
								@endif
								@if(Session::has('error_flash_message'))
								<p class="alert {{ Session::get('alert-class', 'alert-info') }}">{{ Session::get('error_flash_message') }}</p>
								@endif
								  <meta name="_token" content="{!! csrf_token() !!}"/>
								   <input type="text" class="form-control pb-15 w-100" name="email" id="email_id" placeholder="Enter your email address" aria-label="Enter your email address" 
								   style="border-color: #999; !important;margin-bottom: 10px;" required>
									<div class="form-control border-0 p-0">
										<div class="form-check pb-20">
											<input type="checkbox" class="form-check-input" name="term" checked="" value="1" id="agreed" 
											style="border-radius: 100%;" required="">
											<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="text-black">Terms &amp; Conditions</a> and <a href="{{url('/privacy-policy')}}" class="text-black">Privacy Policy</a></label>
										</div>
									</div>
								   <button class="btn btn-outline-secondary w-100" type="submit" style="background-color: #000 !important; color: white; border-radius: 0px;">Subscribe</button>
							 </div>
						</div>
					</div>
				{!! Form::close() !!}
			  @endif
    	    </div>
			</div>

    </div>    
</div>
@endsection