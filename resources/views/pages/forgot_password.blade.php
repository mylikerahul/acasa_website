<!DOCTYPE html><html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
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
        <h1 class="text-left fs-2" style="font-family: Inter !important;">Forgot Password</h1>
            @if (count($errors) > 0)
            <div class="alert alert-danger">
				<!--<button type="button" class="close" data-dismiss="alert" aria-label="Close">×</button>-->
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            @if(Session::has('flash_message'))
                    <div class="alert alert-success">
                    <!--<button type="button" class="close" data-dismiss="alert" aria-label="Close">×</button>-->
                        {{ Session::get('flash_message') }}
                    </div>
            @endif
			<p>Please enter your Email ID.</p>
           {!! Form::open(array('url' => 'password/email','class'=>'search-form','id'=>'loginform','role'=>'form')) !!} 
              <div class="search-fields">
                  <input type="email" placeholder="Enter Email" class="input" value="{{old('email')}}" name="email" id="email" /><!-- Email Field -->
              </div>
              <div class="mb-3 form-check pb-20">
					<input type="checkbox" class="form-check-input" name="term" checked value="1" id="agreed" style="border-radius: 100%;" required>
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
              <button class="btn bg-black text-white w-100">Send</button>
              </div>
				<!--google login-->
				<a href="{{ url('social_login/google') }}" class="link border w-100 block text-center" style="padding: 6px;margin-top: 10px;font-size: 0.9em;"><img class="img-responsive" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAFwAAABcCAMAAADUMSJqAAABEVBMVEX////qQzU0qFNChfT7vAU6gfSLrvf7uQD4+v9MivXpNybqQTPpLxv/vQAwp1DqPzAopUsyfvQco0Twh4DsWk/629npPTbZ5Pz/+ezt9u/2+/f98fD86Of+9vbqRzntYljxkYv3w8DrUkb0p6LzoJvucmroKBH+7MruYy38wgD92I77vyX+8NT8xkz94KT80Ha+0fqyyfrE4stTsmrb7d92v4eTzKBsu374zMrtaWD2ubb5s0TygyP3oBfsVzDwdij0kh35rBGkwPnN2/vKtBN3o/adsThlq0feuRyztDCGrz9ZkvXruhTZwEoddvOZuPlfpb+q1bM5nZI1pWY+kMg5maMzoXZAjNkxqj08lrE+iOVEgBpyAAAEBklEQVRoge2WaVfaQBiFwxgKZpnEAFZBgRKJte5savfWql21dLX9/z+kkwTIZJbwJsTT03N6v3FIHi533rkzivJfC6qxQdTIm7pZcyutpqUFspqtinua02/Uts4MQ7MsfSbL0gyv2j5dlLzRbhKwXuBFfkCv1BZAn555mgg8kW551QdZ0VXDkpMn/o1OFnyt6s1FB/aNTupw2vNdR+7b6WzrGhTtS2umML/lJSyj2LwLZXeNdOiCn3wFhN7spIpkKq0FYDc64JWMydgCsPWMbEDomxl9ewDfSvXufCvdhLUkZRiKH1OQb1c6g34HVruVdrvSrRZIT6b3XZOwdc07c2uz44EcHV26LUG+laYwcF2ztjbYRxtuYYqHbc62MHBLczeFj7thOB6IXTMEhaIbXelp2fBrArJ3iFqCUHTjcdIrrgHzrZx6okjmVOkDmG/libXKsZs5XSC21dJDhm4V8roA7avqztMYXTe4AcyotZJK6M9WKbyR9dbA6ZEPV3dKz2d0rZ0XW9lVQ+28mND1Qm7svZI6pb9czTmUSSoh/VWB4C3IiQjUvhppx5/JHI3XSyotMpOd3NjKdhxOZhK4rSE6YOBqaU/8YPnmHkivqXcOWfiuxEV5qQjSMvXOPmv8UAZfXoKpHL2zy8IPFoSv3I/eUVm4JPIs8DXoesLh53K4urYo/OifhR//JfjiCxrFcgejSMHz30TRKOa//ekdCi+uDHB45YpbkadTxcUeFuabkQQuru8Llk1XbvyYM81LjCS5iHW8EmcXL+hv6RU11SuEnF4a+AUTTJE+ieirhfkWI4RwPwW7zIZOTyJ9KTLfoUBprB8xqSxdl2Pf707jfh+yUZrU2fksfoh/H+ZifrxCU9mSgQEYL97EHwi6y3yDKEGD4TcWvYUCkXkxL1FMzjoIfo81HpvyQGQfXcXZJHYInZ1xPhWiTxixwqg+l80Fzs2Kr57DwRHGg3nsa44d354T9XnrCNvJq3rD++aX09dAYJ2s6lAe/OAz71tsXFFGtohu22Mxuj5ybr/wdSs0ToQEwfjm0Zh3PxjZxIvz9TfbWWLjsmB8987JeBBNznpv1HfsyaJ8i8de5EdlorGMjrDjoP5wRDQ8IR/s6D/efqfp1IWF01AY+/QHsO0LM+E5P5aLc0MJ1E+iy0JDP2fmpaH4qksWNVH49tdK4qTMFov91yCFM3l9nswmdJQhmWAm6TucNJksufszCWATnUgnMgEOPnRHTtrgbTSvPyMNcLponJP5zZ/RvI0l3SY33wficVIrS9WD4EmnwdNm8XYSH9vOMCPa1/oIyfikKPuCok+nASlvJ1aGpB4dB5OKX5Acqj4Y+zVuh/KLvZcPmNJ6oFQT/V8C/QHBw3ImltfKowAAAABJRU5ErkJggg==" style="width: 16px;margin-right: 10px;">Sign Up with Google</a>
				<!--google login end-->
              <div class="search-fields pt-40" style="font-size: 15px;">                          
                   <p> Remember Password? <a style="color:#000;" href="{{ url('login') }}">Login Here</a></p>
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