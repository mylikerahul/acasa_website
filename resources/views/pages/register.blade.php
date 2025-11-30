@extends("app")
@section("content")
@section('head_title', 'Create a new account'.' | '.getcong('site_name') )
@section('head_url', Request::url())
{!! NoCaptcha::renderJs() !!}
<style>
.search-fields input:focus {   
border: 2px solid #000;
box-shadow: 0 1px 1px rgba(0, 0, 0, 0.075) inset, 0 0 8px rgba(68, 70, 68, 0.6);
outline: 0 none;
}
</style>
    <div class="container p-0">
     <div class="row">
        <div class="col pt-70 mpl-0 mpr-0 ">
            <div class="">
                <!--<a class="login_logo pt-20 block pb-70" href="{{ config('app.url') }}"><img src="{{ URL::asset('public/assets/logo.png') }}"></a>-->
                <div id="login-form" class="login-form pb-70">
                    <h2 class="text-left">Sign up</h2>
                    <p>Get week updates on your email! Please enter your details.</p>
                    @if(Session::has('flash_message'))
						<div class="alert alert-danger">
							{{ Session::get('flash_message') }}
							<div class="clearfix"></div>
							<a class="link" href="{{url('/')}}">Go To Home Click Here</a>
						</div>
                    @endif
                    {!! Form::open(array('url' => 'register','class'=>'search-form','id'=>'registerform','role'=>'form')) !!}
					<div class="row">
						<div class="col-4 pl-0">
						<div class="search-fields">
						<label class="col-12">Salutation</label>
						<select name="salutation" id="salutaion" class="input col-12" style="margin-bottom: 5px;" required>
							<?php $salutaion = (!empty(old('salutaion')))? old('salutaion') : ''; ?>
							<option value="Mr." {{ ($salutaion == 'Mr.')? 'selected' : '' }}>Mr.</option>
							<option value="Mrs." {{ ($salutaion == 'Mrs.')? 'selected' : '' }}>Mrs.</option>
							<option value="Miss" {{ ($salutaion == 'Miss')? 'selected' : '' }}>Miss</option>
							<option value="Dr." {{ ($salutaion == 'Dr.')? 'selected' : '' }}>Dr.</option>
							<option value="Ms." {{ ($salutaion == 'Ms.')? 'selected' : '' }}>Ms.</option>
						</select>
						</div>
						</div>
						<div class="col pl-0 pr-0">    
						<div class="search-fields">
							<label>First Name</label>
							<input type="text" name="first_name" id="first_name" value="{{old('first_name')}}" style="margin-bottom: 5px;" required /> 
						</div>
						</div>
					</div>
						<div class="search-fields">
							<label>Last Name</label>
							<input type="text" name="last_name" id="last_name" value="{{old('last_name')}}" style="margin-bottom: 5px;" />  
						</div>
                        <div class="search-fields">
                            <label>Email Address</label>
                            <input type="email" name="email" id="email" value="{{old('email')}}" class="input" style="margin-bottom: 5px;"/> 
                            @if ($errors->has('email'))
                            <span style="color:#fb0303">
                                <?php echo $errors->first('email'); ?>
                            </span>
                            @endif 
                        </div>
						<div class="search-fields">
                            <label>Phone</label>
                            <input type="text" name="phone" value="{{old('phone')}}" id="phone" style="margin-bottom: 5px;"/> 
                            @if ($errors->has('phone'))
                            <span style="color:#fb0303">
                                {{ $errors->first('phone') }}
                            </span>
                            @endif 
                        </div>
                        <div class="row">
                            <div class="col pl-0">
                                <div class="search-fields">
                                    <label>Enter Password</label>
                                    <input type="password" name="password" id="password" class="input" style="margin-bottom: 5px;"/>
                                </div>
                            </div>
                            <div class="col pr-0">
                                <div class="search-fields">
                                    <label>Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="input" id="password_confirmation" style="margin-bottom: 5px;"/>
                                </div>
                            </div>
							@if ($errors->has('password'))
							<span style="color:#fb0303">
								{{ $errors->first('password') }}
							</span>
							@endif 
							@if ($errors->has('password_confirmation'))
							<span style="color:#fb0303">
								{{ $errors->first('password_confirmation') }}
							</span>
							@endif 
                        </div>
						<div class="mb-3 form-check pb-20">
						<input type="checkbox" class="form-check-input" name="term" checked="" value="1" id="agreed" style="border-radius: 100%;" required="">
						<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="text-black">Terms &amp; Conditions</a> and <a href="{{url('/privacy-policy')}}" class="text-black">Privacy Policy</a></label>
						</div>
                        <div class="search-fields" align="center">
                            {!! app('captcha')->display() !!}
                            @if ($errors->has('g-recaptcha-response'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                </span>
                            @endif
                        </div> 
                        <div class="search-button-container button-box">
                            <button class="btn bg-black text-white w-100">Register</button>
                        </div>
                        <!--google login-->
                            <a href="{{ url('social_login/google') }}" class="link border w-100 block text-center" style="padding: 8px;margin-top: 10px;font-size: 0.9em;border-radius: 100px;"><svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="25" height="25" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path><path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path><path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path><path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path></svg><span style="padding-left:10px;">Sign Up with Google</span></a>
                            <!--google login end-->
                        <div class="search-fields pt-40" style="font-size: 15px;">                            
                            <p>Already have account ? <a style="color:#000;" href="{{ url('login') }}">Login here.</a></p>
                        </div>
                    {!! Form::close() !!}  
                </div>
            </div>
        </div>
    </div>
    </div>
    <div class="col-12" style="bottom:0;">
        <div class="container p-0">
			<p class="text-thik fs-14">©ACASA 2023 | Privacy | <a class="link" href="tel:+97142706989">+97142706989</a> | <a class="link" target="_blank" href="https://wa.link/wif9wh"><img src="https://www.luxiador.com/public/assets/svg/whatsapp.svg"></a></p>
        </div>
    </div>
@endsection
@push('scripts')  
	<script>
	function myFunction() {
	  var x = document.getElementById("password");
	  if (x.type === "password") {
		x.type = "text";
	  } else {
		x.type = "password";
	  }
	}
	$('.pass-view').on('click', function(){
		$('.password').attr('type', 'text');
		
	});
	</script>
@endpush