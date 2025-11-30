@extends("app")
@section('head_title', getcong('about_us_title').' | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'buyer-guide')
@section('head_image', config('app.url').'public/assets/static/hero' . '.webp')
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
	.page_wrapper p{margin-bottom:28px !important;margin-top:28px !important;}
	.mt-28{margin-top:28px;}
	.box-radius{padding:24px 20px; margin-bottom: 36px; margin-top:36px;border: 1px solid #CBCBCB;box-shadow: 0px 12px 16px -4px rgba(16, 24, 40, 0.1), 0px 4px 6px -2px rgba(16, 24, 40, 0.05);border-radius: 12px;}
	.box-radius ul li{padding-bottom:4px; font-size:16px !important;}
	.mt-0{margin-top:0 !important;}
	.mb-0{margin-bottom:0 !important;}
	.pl-36{padding-left:36px;}
	.pr-36{padding-right:36px;}
	.pl-18{padding-left:18px !important;}
	.pr-18{padding-right:18px !important;}
	.c-black {color: #333333 !important;}
	.property .pitem:first-child{padding-left:0 !important;}
	.property .pitem:last-child{padding-right:0 !important;}
	.sticky{position: sticky;top: 120px;}
	strong{font-family: 'Playfair Display' !important;font-style: normal;}
	.help-block strong{color: red; font-size: 14px;}
	@media only screen and (max-width: 768px){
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
   <div class="crop" style="border-radius:0 !important;min-height:607px; max-height:607px;background-image:url('{{url('/public/assets/static/hero.webp')}}')"></div>
	<div class="container pl-0 pr-0 pt-36">
		<div class="row">
			<div class="col-12 col-sm-8 col-md-8 col-lg-8 col-xl-8 col-xxl-8 relative pl-0 pr-36">
				<div class="abso_box white-bg">
					<h1 class="pl-0 m-0 h1_p">A Casa Guide To Buying A Home</h1>
					<p class="p-0 lh-28 fs-18 fw-400 c-light mt-0 mb-0">After much deliberation and discussion, when you have finally decided to purchase a ‘new home’ for whatever the reason might be, there is a need to seek out help from professionals. Usually home buyers decide to make a purchase decision, if they are looking to expand their family, or want to upgrade to a new address in a better locality.</p>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="container pl-0 pr-0">
    	<div class="row">
    		<div class="col-12 col-sm-8 col-md-8 col-lg-8 col-xl-8 col-xxl-8 pl-0 pr-36 mp-0">
    		    <p class="pb-0 pl-0 pr-0 lh-28 fs-18 fw-400 c-black pt-148">Well we agree that ‘home buying’ can be a tedious process, however, the gratifying satisfaction that comes along with it can’t be described in simple words or even sentences through a Blog.</p>
    			<img class="img-responsive"  alt="Banner" src="{{url('/public/assets/static/banner1.webp')}}" />
				<div id="if-you-are-not-a-cash-buyer">
				<p class="p-0 lh-28 fs-18 fw-400 c-light">Let us help you simplify the nerve wrecking process of home-buying and share some experience that will take load off your shoulders and instead make it an enjoyable phase of your life. Continue reading further, as we aim to compile a comprehensive ‘buyer’s guide’ that includes everything from A to Z and in-between to ease out your asset purchase process.</p>
				<strong>1) If you are not a cash Buyer - Fix Your Mortgage Cap Limit</strong>
				</div>
				<div id="get-a-decent-credit-score">
				<p class="p-0 lh-28 fs-18 fw-400 c-light">Before you start your mortgage hunt, be sure how much borrowings you can afford and set a max cap limit, so that you don’t go overboard. It’s not uncommon to get tempted asking for a higher mortgage amount than what you actually need for purchasing your dream home. This could however in the long run lead to additional burden to repay the principal amount with interest, thereby sometimes even leading to defaulting. </p>
				<strong>2) Get a Decent Credit Score</strong>
				</div>
				<div id="decision-in-principle">
				<p class="p-0 lh-28 fs-18 fw-400 c-light">What loan you qualify for and which lender you choose, all depends on your credit score. If you have a good credit score, the chances are that numerous banks & financial institutions will approach you without much resistance.  Better ranking means you can even secure a loan at lower interest rates than you would if your score was poor. A good score is given on the basis of the following; your previous track record of payment history, any existing loan if you currently have one; and the length of your credit standings. </p>
				<strong>3) Decision in Principle (DIP)</strong>
				</div>
				<p class="p-0 lh-28 fs-18 fw-400 c-light">A Decision In Principle, also referred to as an Agreement of Principle is like a ‘green card’Your Intention to Buy A HOME”  that allows you to confidently start your ‘home search’ process. This piece of document is handed over by the lender or the mortgage firm to the borrower stating that ‘in principle’ so much amount of money is agreed to be paid based on the information & documents that the borrower will furnish. Based on this important piece of paper, the seller will be in a better position to make a serious offer and present great home-buying options to you. If you need any intervention organizing a mortgage or securing the DIP from the mortgage broker, our expert team from Acasa, will be happy to intervene and assist you with the same.  </p>
			</div>
    		<div class="col-12 col-sm-4 col-md-4 col-lg-4 col-xl-4 col-xxl-4 pr-0 pl-36 mp-0 relative">
    			<div class="box-radius sticky">
					<ul>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#if-you-are-not-a-cash-buyer">If you are not a cash Buyer - Fix Your Mortgage Cap Limit</a></li>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#get-a-decent-credit-score">Get a Decent Credit Score</a></li>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#decision-in-principle">Decision in Principle (DIP)</a></li>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#arrange-for-a-site-visit">Arrange for a Site Visit </a></li>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#give-us-your-feedback">Give us Your Feedback</a></li>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#make-an-offer">Make An Offer</a></li>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#acceptance-of-offer">Acceptance of Offer</a></li>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#inform-your-mortgage-broker-about-purchase-decision">Inform Your Mortgage Broker About Purchase Decision </a></li>
						<li><a class="lh-28 fs-16 fw-400 c-light text-decoration-none" href="#exchanging-contract">Exchanging Contract </a></li>
					</ul>
				</div>
			</div>
    	</div>
</div>
<div class="container-xx pl-0 pr-0">
<div id="arrange-for-a-site-visit">
	</div>
	<img class="img-responsive" alt="Static" src="{{url('/public/assets/static/slider1.webp')}}" />
</div>
<div class="container-xx pl-0 pr-0">
	<div class="container p-0">
		<div class="row">
    		<div class="col-12 col-sm-8 col-md-8 col-lg-8 col-xl-8 col-xxl-8 pl-0 mp-0">
				<strong class="mt-28 block">4) Arrange for a Site Visit </strong>
				<div id="give-us-your-feedback">
				<p class="p-0 lh-28 fs-18 fw-400 c-light">Our reliable ‘home purchase agents’ are suited for the job of helping buyers find the right dream property for their money’s worth. At Acasa, we believe in making the experience a very personalized affair and thus each home buyer will be appointed a dedicated ‘agent’ who will assist them through the shortlisting phase to the final stage where the buyer moves-in with his family. Our extensive portfolio of home properties consists of villas, apartments, condos, and even townhouses for suiting the needs of different budgets & preferences. Shortlist a few as per your requirements, and we will arrange a site-visit for you at your preferred time & schedule. Our agents will share everything you need to know about the property and you can in-turn ask as many questions as you wish to, without any hesitation. We will also send you a reminder about your viewing 24 hours before it takes place. </p>
				<strong>5) Give us Your Feedback</strong>
				</div>
				<div id="make-an-offer">
				<p class="p-0 lh-28 fs-18 fw-400 c-light">After you have physically visited the property and spent time touring around the site to check-out the various amenities, features, and location proximity, its time to discuss and deliberate on the same with our expert agents who showed you around. We encourage home buyers to share their honest feedback on what they liked and what they didn’t like about the property. The feedback can be anything such as; the premise was lacking a kid’s play area or there should have been more covered parking in the basement area. As we learn from your feedback, we pass it on to the sellers and property developers, so that required amendments can be made, basis customer preferences. </p>
				<strong>6) Make An Offer</strong>
				</div>
				<p class="p-0 lh-28 fs-18 fw-400 c-light">We would love to have you make an offer with us and choose from amongst the multifold properties you visited alongside our agents. At Acasa, we try our best to simplify the ‘offer making’ process, though as a formal practice, there are certain steps to follow. The first one is to formally write an email to us indicating your interest in purchasing a particular property. We will revert back to the same email and ask you to fill a ‘offer form’ and answer a few questions related to funding your purchase and completing some formalities. The buyer party has to then furnish details of mortgage agreement in principle / proof of cash funds to our reliable & trusted executives. </p>
				<p class="p-0 lh-28 fs-18 fw-400 c-light">This can be done via an App and the process is completely secured & safe. If the purchase is made via a mortgage, we will need a letter from your broker stating that you can afford to purchase the property at the given budget. In case part amount is to be made in cash, then we will require proof of bank statements that will justify that you have enough reserves in your bank account. This is a step that’s unavoidable and a part of the due diligence process, which has to be mandatorily undertaken. We would like to draw your attention that though you may have submitted all required documents, our ‘estate agent’ has the option to decline the offer, under any unavoidable circumstances.</p>
			</div>
		</div>
	</div>
</div>
<div class="container-xx pl-0 pr-0">
<div id="acceptance-of-offer">
	</div>
	<img class="img-responsive" alt="Slider" src="{{url('/public/assets/static/slider2.webp')}}" />
</div>
<div class="container-xx pl-0 pr-0">
	<div class="container p-0">
		<div class="row">
    		<div class="col-12 col-sm-8 col-md-8 col-lg-8 col-xl-8 col-xxl-8 pl-0 mp-0">
				<strong class="mt-28 block">7) Acceptance of Offer</strong>
				<div id="inform-your-mortgage-broker-about-purchase-decision">
				<p class="p-0 lh-28 fs-18 fw-400 c-light">If your offer is accepted and your ID proofs are verified, we will issue a Memorandum of Sale and change the status of the property as ‘Under Offer’. This means that the property is almost off the charts and the process of buying is being initiated. All the terms & conditions of the transaction is clearly stated in the Memorandum of Sale which is sent via email to the buyer, seller, and legal representatives.</p>
				<strong>8) Inform Your Mortgage Broker About Purchase Decision </strong>
				</div>
				<div id="exchanging-contract">
				<p class="p-0 lh-28 fs-18 fw-400 c-light">Now that all potholes are smoothened, you need to timely communicate your decision of purchase of property with the mortgage broker with whom you had the arrangement in the first place. The lender may ask for a Mortgage Valuation Report and pay an additional cost to conduct the Home Buyers Report or Building Survey. </p>
				<strong>9) Exchanging Contract </strong>
				</div>
				<p class="p-0 lh-28 fs-18 fw-400 c-light">When all the parties involved are satisfied, the finances are lined-up and a date for making the payment is agreed upon. You will be asked to fill the TR1 form which indicates transfer of property from one owner to the other and binding sale. You may also be asked to pay a non-refundable deposit (approximately 10% of purchase price) which you hand over to your solicitor and they will hold this amount as escrow until the contracts are fully exchanged. Now the contract is legally bonded, and the buyer can prepare to move-in. The contract is said to be complete when the ownership is transferred and the solicitor gives the remaining balance of money to the seller. Acasa will then hand over the ‘keys’ to the buyer and the home is legally yours. </p>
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
										<img  alt="Email" src="{{url('/public/assets/email-btn.webp')}}" />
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
</div>
<div class="container-xx pl-0 pr-0 home white-bg">
		<div class="container p-0 m-w-100 mp-0 mm-0">
			<div class="section2 property mpb-0 mpt-40 mpl-0 mpr-0">
				<div class="section2 property mpb-0 mpt-15">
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