<!DOCTYPE html><html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
<meta name="description" content="Login Description">
<meta property="keywords" content="login" />
<meta name="google-site-verification" content="1ct2HR-2NSP1Jgkj2nPNLyQgzh414Si6JBev5-juA7Y" />
<link rel="canonical" href="@yield('canonical_url', config('app.url').'login')" />
<meta property="og:type" content="article"/>
<meta property="og:title" content="@yield('head_title',  getcong('site_name'))"/>
<meta property="og:description" content="@yield('head_description', getcong('site_description'))"/>
<meta property="og:image" content="@yield('head_image', url('/upload/logo.png'))" />
<meta property="og:url" content="@yield('head_url', url('/'))" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=2.0, user-scalable=no"> 
<!-- Fav and touch icons -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Caveat&display=swap" rel="stylesheet">

<link rel="stylesheet" type="text/css" href="{{ URL::asset('public/assets/font-awesome-4.7.0/css/font-awesome.css') }}">
<link rel="stylesheet" type="text/css" href="{{ URL::asset('public/assets/font-awesome-4.7.0/css/font-awesome.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ URL::asset('public/assets/css/style.css') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="{{ config('app.url').'public/upload/'.getcong('site_favicon') }}" rel="shortcut icon" type="image/x-icon" />
<link href="{{ config('app.url').'public/site_assets/intlTelInput/build/css/intlTelInput.css' }}" rel="stylesheet">

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-201805179-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-201805179-1');
</script>
<style>
.search-fields input:focus {   
border: 2px solid #000;
box-shadow: 0 1px 1px rgba(0, 0, 0, 0.075) inset, 0 0 8px rgba(68, 70, 68, 0.6);
outline: 0 none;
.fs-2{font-size: 2rem;}
}
</style>
</head>
{!! NoCaptcha::renderJs() !!}
<body>
    <div class="container" style="position: relative;">
        <div class="row">
            <div class="col pt-70">
                <div class="container">
       <div id="login-form" class="login-form">
        <h1 class="text-left fs-2" style="font-family: Inter !important;">Reset Password</h1>
            @if (count($errors) > 0)
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            @if(Session::has('flash_message'))
                    <div class="alert alert-success">{{ Session::get('flash_message') }}</div>
            @endif

           {!! Form::open(array('url' => 'password/reset','class'=>'search-form','id'=>'loginform','role'=>'form')) !!} 
              <input type="hidden" name="token" value="{{ $token }}">
              <div class="search-fields">
                  <input type="email" placeholder="Email" class="input" name="email" value="{{old('email')}}" id="email" required/> 
              </div>
              <div class="search-fields">
                  <input placeholder="Password" class="input" type="password" name="password" required/> 
              </div>
              <div class="search-fields">
                  <input placeholder="Confirm Password" class="input" type="password" name="password_confirmation" required/> 
              </div>
              <div class="mb-3 form-check pb-20">
					<input type="checkbox" class="form-check-input" name="term" checked="" value="1" id="agreed" style="border-radius: 100%;" required="">
					<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="text-black">Terms &amp; Conditions</a> and <a href="{{url('/privacy-policy')}}" class="text-black">Privacy Policy</a></label>
				</div>
				<div class="search-fields" align="center">
					{!! NoCaptcha::display() !!}
					@if ($errors->has('g-recaptcha-response'))
						<span style="color:#fb0303">
							{{ $errors->first('g-recaptcha-response') }}
						</span>
					@endif
				</div> 
              <div class="search-button-container button-box">
				<button class="btn bg-black text-white w-100">Submit</button>
				<!--google login-->
				<a href="{{ url('social_login/google') }}" class="link border w-100 block text-center" style="padding: 6px;margin-top: 10px;font-size: 0.9em;"><img class="img-responsive" src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/53/Google_%22G%22_Logo.svg/512px-Google_%22G%22_Logo.svg.png" style="width: 16px;margin-right: 10px;">Sign in with Google</a>
				<!--google login end-->

				<div class="search-fields text-center" style="font-size: 15px;padding-top:20px">     
				  <p> Remember Password?<a style="color:#000" href="{{ url('login') }}">Login Here</a></p>
				</div>
            </div>

          {!! Form::close() !!}  
      </div>
                    
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="container">
            <p class="text-thik fs-14">©ACASA 2022 | Privacy | <a class="link" href="tel:+97142706989">+97142706989</a> | <a class="link" target="_blank" href="https://wa.link/wif9wh"><img src="{{url('/public/assets/svg/whatsapp.svg')}}"></a></p>
        </div>
    </div>
        
    <script src="{{ URL::asset('public/site_assets/intlTelInput/build/js/intlTelInput.js') }}"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js" type="text/javascript"></script>
    
    <!-- Bootstrap core JavaScript-->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.1/owl.carousel.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script type="text/javascript" src="{{ URL::asset('public/assets/js/jquery.touchSwipe.min.js') }}"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <script>
        var input = document.querySelector("#phone");
        window.intlTelInput(input, {
          initialCountry: "ae",
          utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}",
        });
      </script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script>
        function handleCredentialResponse(response) {
            var token = response.credential;
            var base64Url = token.split('.')[1];
            var base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
            var res = decodeURIComponent(atob(base64).split('').map(function(c) {
                return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
            }).join(''));
            res = JSON.parse(res);
            var email = res.email;
            var email_verified = res.email_verified;
            var name = res.name;
            var img = res.picture;
            var aud = res.aud;
            $.ajax({
                type:'POST',
                url:'{{ url('/')}}/one_tap_login',
                data:{
                   "email" : email,
                   "email_verified" : email_verified,
                   "name" : name,
                   "image_icon" : img,
                   "provider_id" : aud,
                   "_token": "{!! csrf_token() !!}"
                   },
                success:function(res) {
                    console.log(res);
                    //$('#login_container').html(res);
                    window.location.reload();
                },
                error: function (error) {
                    console.log(error);
                }
            });
        }
    </script>
    <script>
        $('.pass-view').on('click', function(){
            $('.password').attr('type', 'text');
            
        });
    </script>
    @stack('scripts')
</body>
</html>