@extends("app")
@section('head_title', 'Sell Your Property In Dubai | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'sell-your-property-in-dubai')
@section('head_image', config('app.url').'public/assets/sell_header_bg' . '.webp')
@section("content")
{!! NoCaptcha::renderJs() !!}
<style>
#valid-msg {color: #00c900;font-size: 12px;}
#error-msg {font-size: 12px;color: #950505;}
.form-control{appearance: auto;}
@media only screen and (max-width: 768px) {
	.pt-87{padding-top: 47px;}
	#h1-header, .heading{min-height: auto;}
}
.data{
	font-size:24px;
}
.Ready{
	font-size: 30px;
}
.step{
	font-size: 18px !important;
	color: white !important;
	padding-bottom:0px !important;
}
.data1 {
    font-size:24px;
}
</style>
<div class="container-xxl pl-0 pr-0">
<div class="section1-sell">
	<div class="row">
		<div class="col-6 sec1-left" id="bg-left">
			<h1 id="h1-header">Ready to sell with us?</h1>
			<p id="p-header">We have the experience, network and personal approach to help you through every step of the sales process. We work with you from start to finish to help you successfully sell your property with the greatest efficiency at the maximum price.</p>
			<a class="btn bg-black text-white" href="#ready_to_sell">Get Started</a>
		</div>
		<div class="col-6 sec1-right" id="bg-right">
			<img src="{{ URL::asset('public/assets/sell_header_bg.webp') }}" alt="Sell Header" id="img-header">
		</div>
	</div>
</div>
<div class="clearfix"></div>
<!-- Mobile View -->
<div class="section1-sell2">
	<div class="row">
		<div class="col-6 sec1-left" id="bg-left">
			<img src="{{ URL::asset('public/assets/sell_header_bg.webp') }}" alt="Sell Header Bg" id="img-header">
		</div>
		<div class="col-6 sec1-right mpr-16 mpl-16" id="bg-right">
			<p id="h1-header">Ready to sell with us?</p>
			<p id="p-header">We have the experience, network and personal approach to help you through every step of the sales process. We work with you from start to finish to help you successfully sell your property with the greatest efficiency at the maximum price.</p>
			<a class="btn bg-black text-white" href="#ready_to_sell">Get Started</a>
		</div>
	</div>
</div>
<div class="clearfix"></div>
<div class="section2-sell mpr-5 mpl-5" id="ready_to_sell">
	<div class="row">
		<div class="col-6">
			<p id="sec2-title">
				Please complete the following fields and our team will contact you within the next 24 hours.
			</p>
		</div>
		<div class="col-6">
			
		</div>
	</div>
	 @if ($errors->any())
		<div class="alert alert-danger">
			<ul>
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
	@endif
    {!! Form::open(array('url' => 'sell-submit','class'=>'row g-3','id'=>'sec2-form','role'=>'form','enctype' => 'multipart/form-data')) !!}
    @if(Session::has('flash_message_sell'))
    <button style="display:none" id="on_success" data-bs-toggle="modal" data-bs-target="#on_success_modal">On Success</button>
	<div class="modal fade" id="on_success_modal" tabindex="-1" aria-labelledby="schedule_tour" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                    <div class="modal-title">Property selling information</div>
                </div>
                <div class="modal-body">
                    <div class="row p-0">
                        <div class="col-10">
							<img src="{{url('/')}}/public/assets/email-btn.webp" alt="Email">
                            <h4>Thanks for submitting your information</h4>
                            <p class="pb-36 mb-36">Our team will contact you in less than 24 hours</p>
                            <div class="text-left">
                                <button type="button" class="btn bg-black text-white pull-left" data-bs-dismiss="modal" aria-label="Close">Continue Browsing</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
     @endif
	  <div class="col-md-6 mpl-12 mpr-12">
	    <label for="f_name" class="form-label">First name <span style="color: red;">*</span></label>
	    <input type="text" name="first_name" value="{{old('first_name')}}" class="form-control" id="f_name" required>
	  </div>
	  <div class="col-md-6 mpl-12 mpr-12">
	    <label for="l_name" class="form-label">Last name <span style="color: red;">*</span></label>
	    <input type="text" name="last_name" value="{{old('last_name')}}" class="form-control" id="l_name" required>
	  </div>
	  <div class="col-md-6 mpl-12 mpr-12">
	    <label for="email" class="form-label">Email <span style="color: red;">*</span></label>
	    <input type="email" name="email" value="{{old('email')}}" class="form-control" id="email" required>
	  </div>
	  <div class="col-md-6 mpl-12 mpr-12">
	      <label for="mobile" class="form-label">Mobile <span style="color: red;">*</span></label>
		  <input type="text" class="form-control" id="phone_contact" name="mobile" maxlength="14" minlength="8" placeholder="Mobile" style="margin-bottom: 10px !important;" required>
			<span id="valid-msg" class="hide"></span>
			<span id="error-msg" class="hide"></span>
	  </div>
	  <div class="col-md-12 mpl-12 mpr-12">
	    <label for="address" class="form-label">Address <span style="color: red;">*</span></label>
	    <textarea name="address" class="form-control" id="address" required>{{old('address')}}</textarea>
	  </div>
	  <div class="col-md-6 mpl-12 mpr-12">
	    <label for="city" class="form-label">Town/City <span style="color: red;">*</span></label>
	    <input type="text" class="form-control" name="city" id="city" value="{{old('city')}}" required />
	  </div>
	  <div class="col-md-6 mpl-12 mpr-12">
	    <label for="post_code" class="form-label">Community</label>
	    <select name="community" class="form-control">
	        <option>Select</option>
	        <?php $comms = get_community_data(); ?>
	        @foreach($comms as $comm)
	        <option value="{{$comm->name}}">{{$comm->name}}</option>
	        @endforeach
	    </select>
	  </div>
	  <div class="col-md-12 mpl-12 mpr-12">
	    <label for="idea_price" class="form-label">Do you have an idea of the price you’re aiming to achieve?</label>
	    <input type="text" class="form-control" name="idea_price" id="idea_price" value="{{old('idea_price')}}" />
	  </div>
	  <div class="col-md-12 mpl-12 mpr-12">
	    <label for="first_about" class="form-label">Additional information</label>
	    <textarea name="additional_info" class="form-control" id="first_about">{{old('additional_info')}}</textarea>
	  </div>
	  <div class="col-md-6 mpl-12 mpr-12">
	    <label for="city" class="form-label">Bedrooms</label>
	    <select class="form-control" name="bedrooms">
    	   <?php for($i=1 ;$i<8 ; $i++){
                    if($i==1){ $room = 'Bedroom'; }else{$room = 'Bedrooms';} 
            ?>
                <option value="{{ @$i }} {{$room}}">{{ @$i }} {{$room}}</option>
            <?php } ?> 
        </select>
	  </div>
	  <div class="col-md-6 mpl-12 mpr-12">
	    <label for="post_code" class="form-label">Sq ft</label>
	    <input type="text" name="sqr_ft" class="form-control" id="sqr_ft" value="{{old('sqr_ft')}}" />
	  </div>
	  <div class="col-md-12 mpl-12 mpr-12">
	      <label class="form-label">Building name</label>
	       <input type="text" class="form-control" name="building_name" id="building_name" value="{{old('building_name')}}" />
	  </div>
	  <div class="col-md-6 mpl-12 mpr-12">
	      <label class="form-label">Add Documents</label>
	       <input type="file" class="form-control" name="add_document" />
		   <span style="font-size: 12px;color: #D09125;">maximum upload file size:2mb.<br />only pptx,jpg,jpeg,png,doc,docx,pdf,xls and xlsx are allowed.</span>
	  </div>
	  <div class="col-md-6 mpl-12 mpr-12">
	      <label class="form-label">Unit type</label>
	       <select class="form-control" name="unit_type">
                <option value="Apartments">Apartments</option>
                <option value="Penthouses">Penthouses</option>
                <option value="Duplexes">Duplexes</option>
                <option value="Serviced Apartments">Serviced Apartments</option>
                <option value="Multi-unit">Multi-unit</option>
                <option value="Lofts">Lofts</option>
                <option value="Triplexes">Triplexes</option>
                <option value="Bulk Units">Bulk Units</option>
                <option value="Full Floor">Full Floor</option>
                <option value="Half Floor">Half Floor</option>
                <option value="Villas">Villas</option>
                <option value="Semi-detached Townhouses">Semi-detached Townhouses</option>
                <option value="Attached Townhouse">Attached Townhouse</option>
                <option value="Serviced Villa">Serviced Villa</option>
                <option value="Bungalow">Bungalow</option>
                <option value="Townhouses">Townhouses</option>
                <option value="Retail">Retail</option>
                <option value="Office">Office</option>
                <option value="Factory">Factory</option>
                <option value="Restaurants">Restaurants</option>
                <option value="Shop">Shop</option>
                <option value="Showrooms">Showrooms</option>
                <option value="Plots">Plots</option>
            </select>
	  </div>
	  <div class="col-md-12 mpl-12 mpr-12">
	    <input class="form-check-input" type="checkbox" name="accept" checked="checked"> I accept all the Terms & Conditions and Privacy Policy
	  </div>
	  <div class="col-md-12 mpl-12 mpr-12">
	    <input class="form-check-input" type="checkbox" name="stubscribe" value="1" checked="checked"> I'd like to subscribe to the newsletter to receive exclusive content.
	  </div>
	  
                        <div class="col-12 col-xl-7 col-md-7 col-xxl-7 col-sm-12 col-xs-12 mpl-12 mpr-12">
                            <div class="{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
                                {!! app('captcha')->display() !!}
                                @if ($errors->has('g-recaptcha-response'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="col-12 col-xl-5 col-md-5 col-xxl-5 col-sm-12 col-xs-12 pl-0 mpl-12 mpr-12">
                            <button type="submit" class="btn bg-black text-white pull-right w-100 mw-full mt-20 mmt-15" id="form-submit1">Submit Message</button>
                        </div>

	{!! Form::close() !!}
</div>
</div>
<div class="clearfix"></div>
<div class="section3-sell">
	<div class="row">
		<div class="col-3" style="background:url({{ URL::asset('public/assets/sellproperties.webp') }}); background-position: 100% 93%;background-repeat: no-repeat;background-size: cover;">
			<img src="{{ URL::asset('public/assets/sellproperties2.webp') }}" alt="Sell Properties"  class="img-responsive sec3-img2">
		</div>
		<div class="col-9 mpr-16 mpl-16">
			<h2 class="fs-56 mb-2 text-white pf fw-600 text-start quick mfs-36 mpb-20">6 Quick Steps to Sell your Property for the Maximum Price</h2>
			<div class="row">
				<div class="col-4 mpr-0 mpl-0">
					<p class="fs-40 mb-2 c-black pf fw-600 text-start step">Step 1</p>
					<p>Contact us by email, phone or through the online booking form.</p>
				</div>
				<div class="col-4 mpr-0 mpl-0">
				<p class="fs-40 mb-2 c-black pf fw-600 text-start step">Step 2</p>
					<p>An experienced agent will meet with you at your convenience property to undertake a marketing appraisal.</p>
				</div>
				<div class="col-4 mpr-0 mpl-0">
				<p class="fs-40 mb-2 c-black pf fw-600 text-start step">Step 3</p>
					<p>Get your property in front of the right buyers. Your property is promptly listed on our unique marketing platform.</p>
				</div>
			</div>
			<br>
			<div class="row">
				<div class="col-4 mpr-0 mpl-0">
				<p class="fs-40 mb-2 c-black pf fw-600 text-start step">Step 4</p>
					<p>Our agents do what they do best – show buyers the true value of your property and the charms of the local neighbourhood.</p>
				</div>
				<div class="col-4 mpr-0 mpl-0">
				<p class="fs-40 mb-2 c-black pf fw-600 text-start step">Step 5</p>
					<p>You move from an agreed price to a completed sale, we make sure everything runs smoothly and you get the best offer.</p>
				</div>
				<div class="col-4 mpr-0 mpl-0">
				<p class="fs-40 mb-2 c-black pf fw-600 text-start step">Step 6</p>
					<p>Congratulations, you have now sold your Dubai property!</p>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="clearfix"></div>
<div class="container-xxl pl-0 pr-0">
<div class="section4-sell mpr-16 mpl-16">
	<h5>WHY MAKES US UNIQUE? <img src="{{ URL::asset('public/assets/line.webp') }}" alt="Line"></h5>
	<div class="row">
		<div class="col-4">
			<p class="fs-40 mb-2 c-black pf fw-600 text-start data">Accurate data</p>
			<p>Get data and expertise specific to your area so that you can strategically price and position your property for sale in Dubai to find the right buyer.</p>
			<img src="{{ URL::asset('public/assets/accuratedata.webp') }}"  alt="Accuratedata" class="img-responsive m-hide">
		</div>
		<div class="col-4">
			<img src="{{ URL::asset('public/assets/thousandbuyers.webp') }}"  alt="Thousandbuyers"  class="img-responsive m-hide">
			<p class="fs-40 mb-2 c-black pf fw-600 text-start pt-15 data1">Thousands of buyers</p>
			<p>With thousands of registered buyers and qualified leads in our network, we enable you to secure the best property prices in Dubai, from investors across the world.</p>
		</div>
		<div class="col-4">
		<p class="fs-40 mb-2 c-black pf fw-600 text-start data">One stop shop</p>
			<p>We make your life easier, not just by enabling you to sell your property, but by helping you to buy your next property through us too. </p>
			<img src="{{ URL::asset('public/assets/onestopshop.webp') }}"  alt="Onestopshop" class="img-responsive  m-hide">
		</div>
	</div>
</div>
<div class="clearfix"></div>
<div class="section5-sell">
	<div class="row">
		<div class="col-6 sec5-left">
			<img src="{{ URL::asset('public/assets/readytosell-2.webp') }}"  alt="Readytosell" class="img-responsive">
		</div>
		<div class="col-6 sec5-right mpr-16 mpl-16">
			<h3 class="fs-56 mb-2 c-black pf fw-600 text-start">Ready to sell with us?</h3>
			<p>We have the experience, network and personal approach to help you through every step of the sales process. We work with you from start to finish to help you successfully sell your property with the greatest efficiency at the maximum price.</p>
			<a href="#ready_to_sell" class="btn bg-black text-white" id="readytosellbutton">Get Started</a>
		</div>
	</div>
</div>
</div>
<div class="clearfix"></div>
@endsection
@push('scripts')
<script async defer>
@if(Session::has('flash_message_sell'))
$(document).ready(function () {
	$('#on_success').trigger('click');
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
		utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js"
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
				} else {
					input.classList.add("error");
					const errorCode = iti.getValidationError();
					errorMsg.innerHTML = errorMap[errorCode];
					errorMsg.classList.remove("hide");
				}
			}
		});
		// on keyup / change flag: reset
		input.addEventListener('change', reset);
		input.addEventListener('keyup', reset);
		
	});
   </script>

@endpush