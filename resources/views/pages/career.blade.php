@extends("app")
@section('head_title', getcong('about_us_title').' | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'career')
@section('head_image', config('app.url').'public/assets/logo' . '.png' . '.webp')
@section("content")
{!! NoCaptcha::renderJs() !!}
<style>
	.pt-87{padding-top: 94px;}
    .text-gray{color:#666666;}
	.c_e2{color:#E2E2E2 !important;}
	.c_54{color: #545454 !important;}
	.c-14{color: #141414 !important;}
	.pt-36{padding-top:36px;}
	.w-100{width: 100%;}
	.lh-28{line-height: 28px !important;}
	.lh-24{line-height: 24px !important;}
	.icon-absolute{position: absolute;right: 0;}
	.job_item p, .job_type{font-family: 'Inter';font-style: normal;font-weight: 400;font-size: 16px;line-height: 24px;color: #545454;padding-bottom: 24px;margin: 0;}
	.new-section b{margin: 0px 0px 8px 0px;}
	.pt-96{padding-top:96px;}
	.pb-96{padding-bottom:96px;}
	.mb-8{margin-bottom:8px;}
	.fw-500{font-weight:500;}
	.heading-2{font-size: 36px;line-height: 44px;letter-spacing: -0.02em;color: #141414; padding-bottom:20px;}
	.heading-3{font-size: 36px;line-height: 44px;letter-spacing: -0.02em;color: #141414; padding-bottom:8px;font-weight: 700;}
	.new-section b{color: #141414;}
	.pb-6{padding-bottom:6px;}
	.border-bottom{border-bottom: 1px solid #E2E2E2 !important;}
	ul.style-0{margin:0;}
	@media only screen and (max-width: 768px) {
		.heading-2{padding-bottom:20px;}
		.mmb-16{margin-bottom:16px !important;}
		.heading-3{padding-bottom:16px;color:#161616;}
		.pt-87{padding-top:47px;}
		.section1-career{background-position: top;}
		.mpt-48{padding-top:48px;}
		.mpb-48{padding-bottom:48px;}
		.section1-career p{font-size: 16px !important;line-height: 26px !important;}
		.new-section b{font-size:18px;line-height:28px;}
		.mpt-40{padding-top:40px !important;}
		ul.style-0 li.job_item:first-child{border-top: 1px solid #E2E2E2 !important;padding-top:24px !important;margin-top:32px !important;}
		ul.style-0 li.job_item:last-child{border-bottom:0px !important; padding-bottom:0 !important}
	}
</style>
<div class="section1-career text-white w-100 mw-full pull-left" style="background-image: url({{ URL::asset('public/assets/yellowgradient.webp') }});">
    <div class="container pl-0 pr-0">
		<div class="main pull-left mw-full mpl-0 mpr-0 mpt-48 mpb-48 pb-56">
			<h1 id="headercareer" class="mpt-0">Acasa Offers Exceptional <br />Job Opportunities.</h1>
			<p class="fs-18 lh-28 fw-400 c_e2 m-0">At Acasa we believe in offering ample opportunities to our employees with an aim to foster personal growth and learning, alongside business.  We invite people who are passionate about the Real Estate Market and understand its dynamic nature.We value individuals who understand the aspirations of home buyers and are ready to partner with them.</p>
			<div class="btn-group pl-0 pt-32">
				<a class="btn btn-outline bg-white" href="#open-positions">Open positions</a>
				<a href="{{url('/about-us')}}" class="btn bg-black text-white ml-0" style="border:1px solid #fff; margin-left:12px;">About us</a>
			</div>
		</div>
	</div>
</div>
<div class="clearfix"></div>
<div class="white-bg pt-20 mpt-12 pb-56 mpb-48">
<div class="container pl-0 pr-0 text-black">
    <div class="pt-36 menu-item-box">
    	<div class="row new-section">
    	    <div class="col-12 col-sm-12 col-md-12 col-lg-4 col-xl-4 col-xxl-4 mpl-0 mpr-0 mpb-32">
    	        <img src="{{ URL::asset('public/assets/processing-icon.svg') }}" />
    	        <h2 class="text-left pf fw-700 pt-24 heading-2 m-0">Why Work With Us?</h2>
    	        <p class="fs-18 lh-28 c_54 fw-400 m-0">We value individuals who understand the aspirations of home buyers and are ready to partner with them, to not only fulfill their dreams of upgrading to a super luxurious residential address, but also offer handholding long after the dotted lines are signed.</p>
    	    </div>
    	    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 col-xxl-4 mp-0">
    	        <b>Emerging Markets </b>
    	        <p class="fs-16 lh-24 fw-400 c_54 m-0">Be a part of the fast-growing Real Estate Sector </p>
    	        <b class="pt-32 mpt-40">Professional Excellence </b>
    	        <p class="fs-16 lh-24 fw-400 c_54 m-0">Get unlimited opportunities to demonstrate leadership  </p>
    	        <b class="pt-32 mpt-40">Collaborative Partnerships </b>
    	        <p class="fs-16 lh-24 fw-400 c_54 m-0">Work with cross-functional teams and climb the corporate ladder</p>
    	    </div>
    	    <div class="col-12 col-sm-6 col-md-6 col-lg-4 col-xl-4 col-xxl-4 mp-0">
    	        <b class="mpt-40">Continuous Learning </b>
    	        <p class="fs-16 lh-24 fw-400 c_54 m-0">Ongoing training and guidance with top Industry veterans</p>
    	        <b class="pt-32 mpt-40">Modern Work Culture </b>
    	        <p class="fs-16 lh-24 fw-400 c_54 m-0">A highly energetic and fun-filled work environment</p>
    	        <b class="pt-32 mpt-40">Get Recognized </b>
    	        <p class="fs-16 lh-24 fw-400 c_54 m-0">Get appreciated and rewarded for your contributions </p>
    	    </div>
    	</div>
    </div>
</div>
</div>
<div class="clearfix"></div>
<div class="container pl-0 pr-0" id="open-positions">
    <div class="pt-96 pb-96 mpt-48 mpb-48">
    	<div class="row">
    		<div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6 pl-0 mp-0">
    		    <p class="fs-14 text-orange pb-6 mb-0 mpb-12">We’re hiring!</p>
    			<p class="text-left pf heading-3 m-0">Join our team</p>
    			<p class="fs-18 lh-28 fw-400 c_54 m-0">As real estate experts, our negotiation skills, our ability to secure the best properties and the most attractive prices on a Dubai property – and our bespoke service – gives us the edge crucial in a highly competitive market. </p>
    		</div>
    		<div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6 pr-0 mp-0">
    			<ul class="style-0 p-0">
				<?php $j=1;?>
				@foreach($jobs as $job)
    			    <li class="{{($j== 1)? 'pt-16': 'pt-24'}} pb-32 border-bottom job_item">
    			        <div class="w-100 relative mb-8 mmb-16"><a class="link fw-500 fs-18 lh-28 c-14" href="{{url('/job/'.$job->link)}}">{{$job->title}}</a> <span class="icon-absolute">
								<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M13 11L13 1L3 1M13 1L1 13L13 1Z" stroke="#AFAFAF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</span>
						</div>
    			        <?php echo substr(strip_tags($job->description), 0, 150).'...'; ?>
    			        <ul class="list-group list-group-horizontal style-0 pt-3">
    			           <li class="border-0 job_type pb-0 fw-500">
							<svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M16.5 8.33325C16.5 14.1666 9 19.1666 9 19.1666C9 19.1666 1.5 14.1666 1.5 8.33325C1.5 6.34413 2.29018 4.43647 3.6967 3.02995C5.10322 1.62343 7.01088 0.833252 9 0.833252C10.9891 0.833252 12.8968 1.62343 14.3033 3.02995C15.7098 4.43647 16.5 6.34413 16.5 8.33325Z" stroke="#AFAFAF" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M9 10.8333C10.3807 10.8333 11.5 9.71396 11.5 8.33325C11.5 6.95254 10.3807 5.83325 9 5.83325C7.61929 5.83325 6.5 6.95254 6.5 8.33325C6.5 9.71396 7.61929 10.8333 9 10.8333Z" stroke="#AFAFAF" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
							</svg> Remote &nbsp;</li> 
    			           <li class="border-0 job_type pb-0 fw-500">&nbsp;<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M9.99935 5.00008V10.0001L13.3327 11.6667M18.3327 10.0001C18.3327 14.6025 14.6017 18.3334 9.99935 18.3334C5.39698 18.3334 1.66602 14.6025 1.66602 10.0001C1.66602 5.39771 5.39698 1.66675 9.99935 1.66675C14.6017 1.66675 18.3327 5.39771 18.3327 10.0001Z" stroke="#AFAFAF" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
								 Full-time &nbsp;</li> 
    			        </ul>
    			    </li>
					<?php $j++;?>
				@endforeach
    			</ul>
    		</div>
    	</div>
    </div>
</div>
@endsection