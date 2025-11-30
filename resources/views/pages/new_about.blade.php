@extends("app")
@section('head_title', getcong('about_us_title').' | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'about-us')
@section('head_image', config('app.url').'public/assets/aboutus-mobile' . '.webp')
@section("content")
{!! NoCaptcha::renderJs() !!}

<style>
.fs-56{font-size:35px !important;}
.section1-about h1{font-size: 35px; line-height: 48px;}
.lh-1_2{line-height: 1.2 !important;}
#valid-msg {color: #00c900;font-size: 12px;}
#error-msg {font-size: 12px;color: #950505;}
@media only screen and (max-width: 767px){
	.section1-about h1{top: 150px;}
	.section1-about p{top: 150px;}
}
.agent-card {
    border-radius: 12px;
    position: relative;
    overflow: hidden;
    transition: transform 0.3s ease;
}

.agent-card:hover {
    transform: scale(1.03);
}

.agent-overlay {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    width: 100%;
    background: rgba(0, 0, 0, 0.5); /* semi-transparent dark overlay */
    opacity: 0;
    transition: opacity 0.3s ease;
    font-size: 0.85rem;
}

.agent-card:hover .agent-overlay {
    opacity: 1;
}

</style>

<div class="section1-about mpr-16 mpl-16" style="background-image: url({{ URL::asset('public/assets/yellowgradient.webp') }});">
    <div class="container-xxl pl-0 pr-0">
	<div class="row">
		<div class="col12 mpr-0 mpl-0">
			<h1 id="headertextabout1">We’re building the<br>future of real estate.</h1>
			<!--<p id="headertextabout2">We’re building the future of real estate.</p>-->
			<p>To help everyone find the best place in the world for you.</p>
		</div>
	</div>
	</div>
</div>
<div class="container-xxl pl-0 pr-0">
<div class="section2-about mpr-16 mpl-16">
	<div class="row first-about">
		<div class="col-5 first left">
			<p>ABOUT US  <img src="{{ URL::asset('public/assets/line.webp') }}" alt="Line"></p>
		</div>
		<div class="col-7 first right">
			<p>
				Acasa is all set to help you find a dream home in Dubai, one of the world’s most dynamic hotspots known for its diverse cultural conglomeration. We are primer Luxury Estate Brokers based out of the maximum city of Dubai with a truly global mindset. 
			</p>
		</div>
	</div>
	<div class="row second-about">
		<div class="col-5 second left">
			<p>WHAT WE DO? <img alt="Line" src="{{ URL::asset('public/assets/line.webp') }}" alt="Line"></p>
		</div>
		<div class="col-7 second right">
			<div class="row">
				<div class="col-12 col-sm-6 col-md-12 col-lg-6 col-xl-6 col-xxl-6 mpr-0 mpl-0">
					<p class="mfs-36 pf fs-56 fw-600 mb-0 mpb-20">Buy</p>
					<p>We offer an incredible network of experts and a wide range of homes for sale in Dubai. We carry a dedicated work ethic and detail-oriented approach, combined with a deep understanding that helps you find the best home.</p>
				</div>
				<div class="col-12 col-sm-6 col-md-12 col-lg-6 col-xl-6 col-xxl-6 mpr-0 mpl-0">
					<p class="mfs-36 pf fs-56 fw-600 mb-0 mpb-20">Sell</p>
					<p class="p-0">We have the experience, network and personal approach to help you through every step of the sales process. We work with you from start to finish to help you successfully sell your property with the greatest efficiency at the maximum price.</p>
				</div>
			</div>
		</div>
	</div>
	<div class="row third-about">
		<div class="col-5 third left">
			<p>OUR TECHNOLOGY <img  alt="Line" src="{{ URL::asset('public/assets/line.webp') }}"></p>
		</div>
		<div class="col-7 third right">
			<h2 class="mfs-36 pf fs-56 text-start lh-1_2">We have built the smartest tools by the brightest minds</h2>
			<p>We are building a modern real estate platform, pairing Dubai’s top properties with technology to make the search experience intelligent and seamless. Compare homes to make the right Choice, There is no other Property portal that allows you to compare homes in Dubai</p>
		</div>
	</div>
	<div class="row forth-about">
		<div class="col-5 forth left">
			<p>OUR HOME <img alt="Line" src="{{ URL::asset('public/assets/line.webp') }}"></p>
			<img class="m-hide" alt="Our Homes" src="{{ URL::asset('public/assets/ourhomes.webp') }}" id="ourhomes">
		</div>
		<div class="col-7 forth right">
		<img class="img-responsive m-show-only t-show" alt="Our Homes"  src="{{ URL::asset('public/assets/ourhomes.webp') }}" id="ourhomes">
			<p class="mfs-36 pf fs-56 fw-600 mb-3 lh-1_2">We provide the best home you want.</p>
			<p>For some, buying real estate is a retreat or an investment option. For others, it is about finding a home to raise a family. No matter what your reason, we offer a way to enjoy a premium, lifestyle in one of the world’s greatest cities, Dubai. Top of Form.Acasa.com offers you access to exceptional, well-priced residential property in Dubai’s most vibrant communities. On the cutting edge of ideas, marketing, and technology, we make the search and sell experience of Dubai real estate, tailored, intelligent and seamless.</p>
		</div>
	</div>
	<div class="row fifth-about">
		<div class="col-5 fifth left">
			<p>OUR TEAM <img alt="Line" src="{{ URL::asset('public/assets/line.webp') }}"></p>
		</div>
		<div class="col-7 fifth right">
			<p class="mfs-36 pf fs-56 fw-600 mb-3 lh-1_2">Our award-winning team of experts</p>
			<p>As real estate experts, our negotiation skills, our ability to secure the best properties and the most attractive prices on a Dubai property – and our bespoke service – gives us the edge crucial in a highly competitive market. Whether you’re a buyer or seller, we are committed to doing our very best by you.</p>
			<img src="{{ URL::asset('public/assets/aboutus.webp') }}" id="rowfirstimg" alt="About Us">
			<img src="{{ URL::asset('public/assets/aboutus-mobile.png') }}" id="rowfirstimg-mobile" alt="Mobile">
			
			<div class="row gx-3 gy-4 justify-content-center pt-24">
				@foreach($users as $agent)
					<div class="col-6 col-sm-4 col-md-3 col-lg-3 m-0 p-1">
						<div class="agent-card position-relative overflow-hidden rounded shadow-sm">
							<a href="{{ url('/user/'.$agent->email) }}" class="link d-block">
								@if($agent->image_icon)
									<img class="img-fluid w-100" src="{{ URL::asset('public/upload/members/'.$agent->image_icon.'-b.jpg') }}" alt="{{ $agent->full_name }}" />
								@else
									<img class="img-fluid w-100" src="{{ URL::asset('public/site_assets/img/agent_default.webp') }}" alt="{{ $agent->full_name }}">
								@endif

								<div class="agent-overlay d-flex flex-column justify-content-center align-items-center text-white text-center">
									<h6 class="mb-1 fw-bold">{{ $agent->full_name }}</h6>
									<small class="fst-italic">{{ $agent->salutation }}</small>
								</div>
							</a>
						</div>
					</div>
				@endforeach
			</div>

			<?php /*
			<br>
			<a class="btn btn-primary" href="{{url('/agents')}}" id="sale_button1" style="width: 252px; border: 2px solid black;">View all the members</a>
			<?php */ ?>
		</div>
	</div>
	<div class="row fifth-about">
		<div class="col-5 fifth left">
			<p style="text-transform: uppercase;">Join Our Team <img alt="Line" src="{{ URL::asset('public/assets/line.webp') }}"></p>
		</div>
		<div class="col-7 fifth right">
			<p class="mfs-36 pf fs-56 fw-600 mb-3 lh-1_2">Want to join Acasa?</p>
			<p>Operating from Dubai, one of the world’s most dynamic cities for real estate, we have the expertise and contacts to source those properties that be hard to pin down and often not appears on the market.</p>
			<p id="error_msg">We are always looking for talent, who are both passionate about property and committed to providing outstanding service, to join us. Get in touch for an appointment!</p>
			@if ($errors->any())
				<div class="alert alert-danger">
					<ul>
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif
			<button data-bs-toggle="modal" data-bs-target="#join_into_team" class="btn btn-primary link text-white" id="join_button1">Join now</button>
			<br />
			@if(Session::has('flash_message_contact'))
                <button style="display:none" id="on_success1" data-bs-toggle="modal" data-bs-target="#on_success_modal">On Success</button>
            	<div class="modal fade" id="on_success_modal" tabindex="-1" aria-labelledby="on_success_modal" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                                <div class="modal-title">Join Our Team</div>
                            </div>
                            <div class="modal-body">
                                <div class="row p-0">
                                    <div class="col-10">
                                        <h4>Thanks for join Acasa</h4>
                                        <p>Our Team will Contact you Soon....</p>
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
     
		</div>
	</div>
    <div class="modal fade" id="join_into_team" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                  <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                  <h3 class="modal-title">Join Our Team</h3>
                </div>
                {!! Form::open(array('url'=>'contact-us','method'=>'POST', 'id'=>'join_as_jobseeker','enctype' => 'multipart/form-data')) !!}
                <input type="hidden" name="job_seeker" value="1" />
                <div class="modal-body">
            		<div class="form-control border-0">
						<input type="text" id="name_focus" class="form-control" placeholder="Name *" name="name" value="{{old('name')}}" required> 
            		</div>
            		<div class="form-control border-0">
						<input type="email" class="form-control" placeholder="Email *" name="email" value="{{old('email')}}" required> 
            		</div>
            		<div class="form-control border-0">
						<input type="text" class="form-control" id="phone_contact" name="phone" value="{{old('phone')}}" placeholder="Phone" style="margin-bottom: 10px !important;" required>
						<span id="valid-msg" class="hide"></span>
						<span id="error-msg" class="hide"></span>
					</div>
            		<div class="form-control border-0">
						<textarea class="form-control" id="message" name="your_message" placeholder="Your Message *" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height: 100px;"><?php echo old('name'); ?></textarea>
            		</div>
            		<div class="form-control border-0">
            		    <label>Upload Your CV </label>
            		    <input type="file" class="form-control" name="resume" accept=".doc,.docx,.pdf" required />
						<em style="font-size: 12px;color: #D09125; font-family: 'Caveat', cursive !important;">maximum upload file size: 1mb, only doc,docx and pdf are allowed.</em>
            		</div>
        			<div class="form-control border-0 {{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
                        {!! app('captcha')->display() !!}
                        @if($errors->has('g-recaptcha-response'))
                            <span class="help-block">
                                <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn bg-black text-white pull-right">Submit <i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
					<button type="button" class="btn text-white btn-info" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
    <!-- Modal -->
</div>
</div>
@endsection
@push('scripts')
<script async defer>
@if(Session::has('flash_message_contact'))
$(document).ready(function () {
	$('#on_success1').trigger('click');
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
			initialCountry: "ae",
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
					$('#join_as_jobseeker').attr('onsubmit','return true;');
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
					$('#join_as_jobseeker').attr('onsubmit','return false;');
				}
			}
		});
		// on keyup / change flag: reset
		input.addEventListener('change', reset);
		input.addEventListener('keyup', reset);
		
	});
   </script>

@endpush