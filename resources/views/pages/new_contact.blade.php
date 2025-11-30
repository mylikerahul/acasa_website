@extends("app")
@section('head_title', getcong('contact_us_title').' | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'contact-us')
@section('head_image', config('app.url').'public/assets/logo' . '.png' . '.webp')
@section("content")
{!! NoCaptcha::renderJs() !!}
<style>
span.help-block{color: red;}
@media only screen and (max-width: 768px){
.pt-87 {
    padding-top: 47px;
}
}
.fs-40{font-size: 40px;}
#valid-msg {
	  color: #00c900;font-size: 12px;
	}
	#error-msg {
	 font-size: 12px;
    color: #950505;
	}
</style>
<div class="section1-about mpt-0 mpb-0 mpr-5 mpl-0 " style="background-image: url({{ URL::asset('public/assets/yellowgradient.webp') }});">
    <div class="container pl-0 pr-0">
	<div class="row">
		<div class="col-12 col-xl-6 col-md-6 col-xxl-6 col-sm-12 col-xs-12 p-0">
			<h1 class="pf" id="headertextabout1">Connect with Us</h1>
			<p id="error_msg">Do you want to chat? We'd love to hear from you! Get in touch with our Customer Team for any help or just to say hello.</p>
		</div>
	</div>
	</div>
</div>
<div class="container pl-0 pr-0">
<div class="section-contact mpr-5 mpl-5" style="background:unset">
	<div class="row">
		<div class="col-12 col-xl-6 col-md-6 col-xxl-6 col-sm-12 col-xs-12 first left pl-0 mpr-0">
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
										<img alt="Email" src="{{url('/public/assets/email-btn.webp')}}" />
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
			@if ($errors->any())
				<div class="alert alert-danger">
					<ul>
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif
            {!! Form::open(array('url' => 'contact-us','class'=>'','id'=>'contactform','role'=>'form')) !!}
    		    <div class="row">
        			<div class="col-12 col-xl-6 col-md-12 col-xxl-6 col-sm-12 col-xs-12 p-0">
                      <label class="form-label">First Name <span style="color: red;">*</span></label>
                      <input name="f_name" id="f_name" type="text" class="form-control" value="{{ old('f_name') }}" required />
                    </div>
                    <div class="col-12 col-xl-6 col-md-12 col-xxl-6 col-sm-12 col-xs-12 pr-0 mp-0 mpt-15">
                      <label class="form-label">Last Name <span style="color: red;">*</span></label>
                      <input name="l_name" id="l_name" type="text" class="form-control" value="{{ old('l_name') }}" required />
                    </div>
                </div>
				<div class="row">
					<div class="col-12 col-xl-6 col-md-12 col-xxl-6 col-sm-12 col-xs-12 pt-15 pr-0 pl-0 mpt-15">
						<label class="form-label">Email address <span style="color: red;">*</span></label>
						<input type="email" class="form-control" name="email" value="{{ old('email') }}" required />
					</div>
					<div class="col-12 col-xl-6 col-md-12 col-xxl-6 col-sm-12 col-xs-12 pt-15 pr-0 mp-0 mpt-15">
						<label class="form-label">Phone <span style="color: red;">*</span></label>
						<input type="text" class="form-control" name="phone" id="phone_contact" placeholder="Phone" value="{{ old('phone') }}" required>
						<span id="valid-msg" class="hide"></span>
						<span id="error-msg" class="hide"></span>
					</div>
				</div>
                <div class="col-12 pt-15">
                    <label class="form-label">Your Message <span style="color: red;">*</span></label>
                  <textarea class="form-control" name="your_message" required>{{ old('your_message') }}</textarea>
                </div>
                <div class="col-12 pt-15">
                    <div class="row">
                        <div class="col-12 col-sm-6 col-md-12 col-lg-6 col-xl-6 col-xxl-6 p-0 {{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }} mp-15">
                            {!! app('captcha')->display() !!}
                            @if ($errors->has('g-recaptcha-response'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                </span>
                            @endif
                        </div>
                        <div class="col-12 col-sm-6 col-md-12 col-lg-6 col-xl-6 col-xxl-6 p-0 mp-15">
                            <button type="submit" class="btn black-btn pull-right mw-full mmt-15">Send Message</button>
                        </div>
                    </div>
                </div>
            {!! Form::close() !!}
		</div>
		<div class="col-12 col-xl-6 col-md-6 col-xxl-6 col-sm-12 col-xs-12 first right mpr-0 mpl-0">
			<p> <img  alt ="Line" src="{{url('/public/assets/line.webp')}}"></p>
			<h2 class="pf text-start fs-40">Get In Touch</h2>
			<p class="pt-15"><i class="fa fa-map-marker" aria-hidden="true"></i>&nbsp;<?php echo getcong('contact_us_address'); ?></p>
			<p><i class="fa fa-phone text-black"> </i>&nbsp;<a href="tel:{{getcong('contact_us_phone')}}" class="text-black link"> {{getcong('contact_us_phone')}}</a></p>
			<p><i class="fa fa-envelope text-black"> </i>&nbsp;<a style="text-transform: lowercase;" class="text-black link" href="mailto:{{getcong('contact_us_email')}}">{{getcong('contact_us_email')}}</a></p>
			
			<div class="col-12 p-0 pt-15">
			    <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d225.71230268904475!2d55.246475681331724!3d25.156074793046564!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjXCsDA5JzIxLjciTiA1NcKwMTQnNDcuOSJF!5e0!3m2!1sen!2sin!4v1708943623818!5m2!1sen!2sin" style="width:100%;" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
			</div>
		</div>
	</div>
</div>
</div>
@endsection
@push('scripts')
<script async defer>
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