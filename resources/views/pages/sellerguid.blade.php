@extends("app")
@section('head_title', getcong('about_us_title').' | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'seller-guide')
@section('head_image', config('app.url').'public/assets/static/hero2' . '.webp')
@section("content")
{!! NoCaptcha::renderJs() !!}
<style>
	.pt-87{padding-top: 94px;}
	.abso_box{box-sizing: border-box;display: flex;flex-direction: column;padding: 36px 54px;gap: 8px;position: absolute;bottom: -100px;border-left: 16px solid #141414;box-shadow: 0px 12px 16px -4px rgb(16 24 40 / 10%), 0px 4px 6px -2px rgb(16 24 40 / 5%);border-radius: 12px;}
	.pt-148{padding-top:120px;}
	.h1_p{color: #141414 !important;font-size: 35px !important;line-height: 44px !important;padding-bottom:8px;}
	strong{font-style: normal;font-weight: 700 !important;font-size: 32px;line-height: 44px;letter-spacing: -0.02em;color: #141414;}
	.fs-30{font-size:30px !important;}
	.lh-38{line-height:38px;}
	.page_wrapper p{margin-bottom:28px;margin-top:28px;}
	.mt-28{margin-top:28px;}
	.box-radius{padding:24px 20px; margin-bottom: 36px; margin-top:36px;border: 1px solid #CBCBCB;box-shadow: 0px 12px 16px -4px rgba(16, 24, 40, 0.1), 0px 4px 6px -2px rgba(16, 24, 40, 0.05);border-radius: 12px;}
	.box-radius ul li{padding-bottom:4px; font-size:16px !important;}
	.mt-0{margin-top:0px !important;}
	.mb-0{margin-bottom:0px !important;}
	.pl-36{padding-left:36px;}
	.pr-36{padding-right:36px;}
	.pl-18{padding-left:18px !important;}
	.pr-18{padding-right:18px !important;}
	.c-black {color: #333333 !important;}
	.property .pitem:first-child{padding-left:0 !important;}
	.property .pitem:last-child{padding-right:0 !important;}
	.sticky {position: sticky;top: 120px;}
	.help-block strong{color: red; font-size: 14px;}
	strong{font-family: 'Playfair Display' !important;font-style: normal;}
	@media only screen and (max-width: 768px) {
		.pt-87{padding-top:47px;}
		.h1_p {color: #141414 !important;font-size: 35px !important;line-height: 44px !important;padding-bottom: 6px;}
		.abso_box{padding: 16px 16px;gap: 0px;border-left: 8px solid #141414;}
		strong{font-size: 18px;line-height: 28px;}
		.m-height-152{min-height:auto;}
		.feature_property{min-height: auto;}
		.mpb-20{padding-bottom: 20px;}
		#h1-header, .heading{min-height: auto;}
	}
	#valid-msg {color: #00c900;font-size: 12px;}
	#error-msg {font-size: 12px;color: #950505;}
</style>
<div class="page_wrapper white-bg">
<div class="container-xx p-0 m-0">
   <div class="crop" style="border-radius:0 !important;min-height:607px; max-height:607px;background-image:url('{{url('/public/assets/static/hero2.webp')}}')"></div>
	<div class="container pl-0 pr-0 pt-36">
		<div class="row">
			<div class="col-12 col-sm-8 col-md-8 col-lg-8 col-xl-8 col-xxl-8 relative pl-0 pr-36">
				<div class="abso_box white-bg">
					<h1 class="pl-0 m-0 h1_p">A Casa Complete Sellers Guide</h1>
					<p class="p-0 lh-28 fs-18 fw-400 c-light  mt-0 mb-0">A property sale could turn out to be a nightmare. Planning to sell your current apartment home or villa? We bet you must be tired & stressed while questions pop into your mind one after the other. At what price should I list my home? How long will it take to sell the property? Will buyers actually appreciate the asset? Who will help me through this process? If you are on the verge of selling your dream asset to someone else, we’ve got your back! </p>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="container pl-0 pr-0">
    	<div class="row">
    		<div class="col-12 col-sm-8 col-md-8 col-lg-8 col-xl-8 col-xxl-8 pl-0 pr-36 mp-0">
    		    <p class="pb-0 pl-0 pr-0 lh-28 fs-18 fw-400 c-black pt-148">At Acasa, our team of expert sales agents are at your beck & call whenever you need them and will guide you through this frantically scary experience and turn it into a pleasurable win-win agreement.</p>
    			<img class="img-responsive" alt="banner"  src="{{url('/public/assets/static/banner2.webp')}}" />
				<div id="take-pretty-pictures">
				<p class="p-0 lh-28 fs-18 fw-400 c-light">Anything that looks good, sells faster! Often sellers don’t pay attention to making their offer ‘look’ attractive, and thereby struggle halfway down the road. So, here’s what we suggest; </p>
				<strong>Take Pretty Pictures</strong>
				</div>
				<p class="p-0 lh-28 fs-18 fw-400 c-light">A picture speaks a thousand words! When probable buyers visit a property portal or approach our agents at Acasa, they should be ‘wowed’ looking at pictures of your home. If there is anything like ‘love at first sight of the picture’, we should aim to get that done! </p>
				<p class="p-0 lh-28 fs-18 fw-400 c-light">Since we at Acasa eat, sleep, and breathe ‘real estate properties, we know what it takes to make a home look good. As an add-on service, we connect you with expert photographers who are highly professional & experienced to capture your homes in their best avatar. Here are some handy tips to follow while scheduling a photoshoot;</p>
				<ul>
					<li>
						<p class="p-0 lh-28 fs-18 fw-400 c-light">Choose a time of the day that will enhance the appearance of the home in terms of natural sunlight. Schedule the shoot as per the lighting preference and make sure the subject in the frame is clearly visible. Allow natural light to seep in through the windows and doors, but don’t overexpose the interiors with too much light.  </p>
					</li>
					<li>
						<p class="p-0 lh-28 fs-18 fw-400 c-light">Keeping your homes tidy & clean is a prerogative even if you aren’t planning to sell your house. However, take extra efforts to do the needful, especially when you have a professional shoot lined up. Don’t keep your belongings stacked up in a corner, instead put them away in the attic. There should be no visual distractions and the space should look speckless. </p>
					</li>
					<li>
						<p class="p-0 lh-28 fs-18 fw-400 c-light">Dust your windows, doors, chairs, etc., and make sure there is no speck of dirt showing in the photograph. Even a bit of dirt can seem untidy and reckless on the path of the homeowners. </p>
					</li>
					<div id="floorplan-and-epcs">
					</div>
				</ul>
				<p class="p-0 lh-28 fs-18 fw-400 c-light">Our photographers will do a thorough recce of the place and prepare a plan of action before the shoot.</p>
					
				
				<strong>Floorplan and EPCs</strong>
				<div id="sign-a-contract-with-real-estate-agent">
				<p class="p-0 lh-28 fs-18 fw-400 c-light">A floorplan is a basic piece of information that is furnished by the real estate agents, for the buyers to get a fair bit of information about what the property looks like. It gives you a glimpse of what your living space will look like and how it will flow into the bedroom area. A 2D or 3D diagram is prepared to indicate the floorplan and our photographers from Acasa are trained for the job. They will first measure the home and then produce the required drawings that will be featured on our website. </p>
				<strong>Sign a Contract with Real Estate Agent </strong>
				<p class="p-0 lh-28 fs-18 fw-400 c-light">All our agents are trustworthy and RERA-approved and therefore you can count on us for authenticity. We would require you to sign ‘Form A’ – which is a mandatory document by RERA to formally mandate the marketing & brokering of your property by the agent. The form aims to make the process transparent and includes the following; property details, agent commission, service charges, payment schedules, mortgage status, and listing details. Once this form is submitted to DLD (Dubai Land Development) via their online system, you will be given a ‘permit number’ which states that your property can be officially advertised. </p>
				</div>
			</div>
    		<div class="col-12 col-sm-4 col-md-4 col-lg-4 col-xl-4 col-xxl-4 pr-0 pl-36 mp-0 relative">
    			<div class="box-radius sticky">
					<ul>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#take-pretty-pictures">Take Pretty Pictures</a></li>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#floorplan-and-epcs">Floorplan and EPCs</a></li>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#sign-a-contract-with-real-estate-agent">Sign a Contract with Real Estate Agent </a></li>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#prepare-for-the-viewing">Prepare for ‘The Viewing’</a></li>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#use-our-marketing-portals">Use Our Marketing Portals</a></li>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#keep-your-documents-handy">Keep Your Documents Handy </a></li>
					</ul>
				</div>
			</div>
    	</div>
</div>
<div class="container-xx pl-0 pr-0">
	<img class="img-responsive" alt="slider" src="{{url('/public/assets/static/slider1_1.webp')}}" />
</div>
<div class="container-xx pl-0 pr-0">
	<div class="container p-0">
		<div class="row">
    		<div class="col-12 col-sm-8 col-md-8 col-lg-8 col-xl-8 col-xxl-8 pl-0 mp-0">
			<div id="prepare-for-the-viewing">
				<p class="p-0 lh-28 fs-18 fw-400 c-light">Form F also known as a Memorandum of Understanding (MOU) is a paper required that indicates the ‘sales contract’ between the buyer and seller of the property. It contains Terms & Conditions agreed upon by both parties, with the pricing details, selling cost, and also the transfer date. This Form F is a very important piece of document & is legally binding on both parties. So, prepare Form F with great care and take the help of our agents to carefully get all details mentioned on the form.</p>
				<strong class="mt-28 block">Prepare for ‘The Viewing’</strong>
				</div>
				<p class="p-0 lh-28 fs-18 fw-400 c-light">Welcoming probable home buyers into your existing abode is an art that needs to be mastered correctly. Research suggests that most buyers decide to purchase the property on their first or second visit. This means you have only ‘one chance’ to make a big impression and fascinate the buyer about the property. Here are some tips suggested by our viewing experts to keep in mind; <p>
				<ul>
					<li>
						<p class="p-0 lh-28 fs-18 fw-400 c-light">Practice the walk and prepare well in advance, as to where you will navigate the potential party. Which room will you first showcase to the client? You must choose this part wisely, as the most well-decored and furnished part of the house should be flaunted first before you decide to show off some more. </p>
					</li>
					<li>
						<p class="p-0 lh-28 fs-18 fw-400 c-light">Alongside showing them just the aesthetic features of the house, try to explain the benefits to the client. For example; through this balcony, you will get a view of the sunrise and you can have your morning cuppa chai here. Another example; this space is an additional room that can be converted into a study or play-place for your kids. Adding such statements resonates with the audience & gets them intrigued even more. </p>
					</li>
					<li>
						<p class="p-0 lh-28 fs-18 fw-400 c-light">Be patient and answer all the questions shot at you by the buyer. Everyone deserves good listening & would like to get straightforward answers to their apprehensive questions. However, don’t get too stressed about this, as our ‘agent’ from Acasa will be by your side through this process and pitch in for answers every now & then. </p>
					</li>
					<li>
						<p class="p-0 lh-28 fs-18 fw-400 c-light">Touring the house is great when there are no pets loitering around and kids throwing things at each other. Basically, make sure your family is placed somewhere else and only you & your spouse should be part of the home tour. </p>
					</li>
					<li>
						<p class="p-0 lh-28 fs-18 fw-400 c-light">Do things that are unexpected. Who doesn’t like to be treated with a ‘welcome drink’ at arrival and some music in the background? Going that extra mile will earn you some brownie points and chances are that the dotted lines could be signed sooner than you had imagined. </p>
					</li>
					<li>
<div id="use-our-marketing-portals">
</div>					
						<p class="p-0 lh-28 fs-18 fw-400 c-light">Highlight not only what they are getting from the home, but also the neighborhood and the society at large. For example; two blocks down the road you will have access to schools, hospitals & coffee shops. The clubhouse celebrates community festivals like Eid and Diwali, and the swimming pool committee arranges for a coach every Thursday. These tiny details make a huge difference, so make sure you pronounce them clearly. </p>
					</li>
				</ul>
				<strong>Use Our Marketing Portals</strong>
				<div id="keep-your-documents-handy">
				<p class="p-0 lh-28 fs-18 fw-400 c-light">To attract the right buyers, you need to place your property advertisements in the right media. Our expert marketing team at Acasa knows just how to execute this job to perfection. Alongside our online listing on https://www.acasa.ae/ we will publish your Advert on our social media channels & also suggest local newspapers/magazines to push your offering. </p>
				<strong>Keep Your Documents Handy </strong>
				</div>
				<p class="p-0 lh-28 fs-18 fw-400 c-light">Ideally, before you even plan to list your property, the following documents must be kept handy. Your offer for sale can be accepted at any time, so be prepared with the following; if you are a UAE resident then you need a valid passport, resident visa, and Emirates I, which is updated with your latest information. For non-residents, only a valid passport which is currently valid is required. </p>
			</div>
			<div class="col-12 col-xl-4 col-md-4 col-xxl-4 col-sm-12 col-xs-12 first left pl-0 pt-48 mpr-0">
			<div class="box-radius sticky">
		    @if(Session::has('flash_message_contact'))
				<button style="display:none" id="on_success_btn" data-bs-toggle="modal" data-bs-target="#on_success">On Success</button>
				<div class="modal fade" id="on_success" tabindex="-1" aria-labelledby="on_success" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
								<div class="modal-title">Contact Form</div>
							</div>
							<div class="modal-body">
								<div class="row p-0">
									<div class="col-12 pl-0 pr-0 text-left pt-15 pb-15">
										<img  alt="email" src="{{url('/public/assets/email-btn.webp')}}" />
										<h4>Thanks for contacting us</h4>
										<p>Our team will contact you in less than 24 hours</p>
										<div class="text-left">
											<button type="button" class="btn bg-black text-white btn-continue" data-bs-dismiss="modal" aria-label="Close">Continue Browsing</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
            @endif
            {!! Form::open(array('url' => 'contact-us','class'=>'','id'=>'contactform','role'=>'form')) !!}
				<div class="row">
        			<div class="col-12 col-xl-12 col-md-12 col-xxl-12 col-sm-12 col-xs-12 p-0">
					<strong class="pb-16 block">Connect with Us</strong>
					</div>
				</div>
    		    <div class="row">
        			<div class="col-12 col-xl-12 col-md-12 col-xxl-12 col-sm-12 col-xs-12 p-0">
                      <label class="form-label">Full Name *</label>
                      <input name="f_name" type="text" class="form-control" value="{{ old('f_name') }}" required />
                    </div>
                </div>
				<div class="row">
					<div class="col-12 col-xl-12 col-md-12 col-xxl-12 col-sm-12 col-xs-12 pt-15 pr-0 pl-0 mpt-15">
						<label class="form-label">Email address *</label>
						<input type="email" class="form-control" name="email" value="{{ old('email') }}" required />
					</div>
					<div class="col-12 col-xl-12 col-md-12 col-xxl-12 col-sm-12 col-xs-12 pt-15 pr-0 mp-0 mpt-15 pl-0">
						<label class="form-label">Phone *</label>
						<input type="text" class="form-control" name="phone" id="phone_contact" placeholder="Phone" value="{{ old('phone') }}" required>
						<span id="valid-msg" class="hide"></span>
						<span id="error-msg" class="hide"></span>
					</div>
				</div>
                <div class="col-12 pt-15">
                    <label class="form-label">Your Message *</label>
                  <textarea class="form-control" name="your_message" required>{{ old('your_message') }}</textarea>
                </div>
                <div class="col-12 pt-15">
                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12 pl-0 pr-0 pb-16 {{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }} mp-0">
                            {!! app('captcha')->display() !!}
                            @if ($errors->has('g-recaptcha-response'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                </span>
                            @endif
                        </div>
                        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12 p-0 mp-15">
                            <button type="submit" class="btn black-btn pull-right mw-full mmt-15 w-100">Send Message</button>
                        </div>
                    </div>
                </div>
            {!! Form::close() !!}
			</div>
		</div>
		</div>
	</div>
</div>
<div class="container-xx pl-0 pr-0">
	<img class="img-responsive"  alt="Slider" src="{{url('/public/assets/static/slider2_2.webp')}}" />
</div>
<div class="container-xx pl-0 pr-0">
	<div class="container p-0">
		<div class="row">
    		<div class="col-12 col-sm-8 col-md-8 col-lg-8 col-xl-8 col-xxl-8 pl-0 mp-0">
				<p class="p-0 lh-28 fs-18 fw-400 c-light">You need to also have a Title Deed which is updated and valid, in a format that is currently being authenticated by the Govt. You can get more details about the same on the Dubai Rest App. The App makes it convenient to upload all your documents and get the Deed updated. </p>
				<p class="p-0 lh-28 fs-18 fw-400 c-light">The Dubai Municipality also suggests getting a NOC made for all the work you’ve done for your house. This includes; extensions made to the interiors or exteriors, any structural changes done at the time of renovation; and any such amendments solicited. Plan well in advance to get these documents ready and not at the nth hour. </p>
			</div>
		</div>
	</div>
</div>
</div>
<div class="container-xx pl-0 pr-0 home white-bg">
		<div class="container p-0 m-w-100 mp-0 mm-0">
			<div class="section2 property mpb-0 mpt-40 mpl-0 mpr-0">
				<?php 
				$i=1;
				//$f_sales = \App\Models\Properties::where(['featured_property'=>1])->orderBy('id', 'desc')->groupBy('project_id')->orderBy('updated_at', 'desc')->inRandomOrder()->get()->take(3); 
				// $f_sales = \App\Models\Properties::where('featured_property', '!=','')->groupBy('project_id')->orderBy('id', 'desc')->get()->take(3); 
				$f_sales = \App\Models\Properties::where('featured_property', '!=', '')
    ->groupBy('project_id')
    ->latest('id')
    ->take(3)
    ->get();
				$comp_item = session_property();
				?>
				<p class="fs-48 pf ls-02 text-center fw-400 c-black lh-72">Featured Properties</p>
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
			<center class="pb-56 mpt-0"><a href="{{url('/properties-for-sale-in-dubai') }}" class="btn btn-outline">View all Properties</a></center>
		</div>	
	</div>
@endsection
@push('scripts')
<script type="text/javascript">
	$( document ).ready(function() {
		var owl;
		owl= $('.loop').owlCarousel({
			center: false,
			nav: true,
			items: 3,
			loop: true,
			autoplay: true,
			margin:16,
			responsive:{
			  0: {
				items: 1.2,
				nav: true,
				mouseDrag:true,
				touchDrag:true
				},
			  600:{
				items: 3,
				nav: true,
				mouseDrag:true,
				touchDrag:true
			  }
			},
			URLhashListener: true,
			autoplayHoverPause: true,
		});
	});
	@if(Session::has('flash_message_contact'))
		$(document).ready(function () {
			$('#on_success_btn').trigger('click');
		});
	@endif
</script>
<script defer>
$(function() {
	const input = document.querySelector("#phone_contact");
	const errorMsg = document.querySelector("#error-msg");
	const validMsg = document.querySelector("#valid-msg");

	// here, the index maps to the error code returned from getValidationError - see readme
	const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

	// initialise plugin
	const iti = window.intlTelInput(input, {
	utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js",
	initialCountry: "ae",
	});

	const reset = () => {
		input.classList.remove("error");
		errorMsg.innerHTML = "";
		errorMsg.classList.add("hide");
		validMsg.classList.add("hide");
	};
	// on blur: validate
	input.addEventListener('blur', () => {
		reset();
		if (input.value.trim()) {
			if (iti.isValidNumber()) {
				validMsg.classList.remove("hide");
				$('#contactform').attr('onsubmit','return true;');
				$("#phone_contact").val(iti.getNumber());
			} else {
				input.classList.add("error");
				const errorCode = iti.getValidationError();
				if(errorCode == '-99'){
					errorMsg.innerHTML = 'Invalid number';
				}else{
					errorMsg.innerHTML = errorMap[errorCode];
				}
				errorMsg.classList.remove("hide");
				$('#contactform').attr('onsubmit','return false;');
			}
		}
	});
	// on keyup / change flag: reset
	input.addEventListener('change', reset);
	input.addEventListener('keyup', reset);
	
});
</script>
@endpush