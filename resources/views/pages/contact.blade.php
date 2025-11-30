@extends("app")
@section('head_title', getcong('contact_us_title').' | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'contact-us')
@section("content")
{!! NoCaptcha::renderJs() !!}
<style>
    .contact-info-box .inner-container{min-height: 165px;
margin-bottom: 40px;}
</style>
<!--Breadcrumb Section-->
  <section class="breadcrumb-box" style="padding:31px 0 20px;">
    <div id="contact-map"></div>
    <div class="inner-container container">
      <h1>{{getcong('contact_us_title')}}</h1>
      <div class="breadcrumb">
        <ul class="list-inline">
          <li class="home"><a href="{{ URL::to('/') }}">Home</a></li>
          <li>{{getcong('contact_us_title')}}</li>
        </ul>
      </div>
    </div>
  </section>
  <!--Breadcrumb Section-->
<!-- begin:content -->
    <section class="main-container container">
     <div class="descriptive-section">       
     </div>
    <div class="contact-info clearfix">
      <div class="contact-info-box col-md-6 col-lg-4">
        <div class="inner-container">
          <i class="fa fa-envelope-o"></i>
          <div class="value">{{getcong('contact_us_email')}}</div>
        </div>
      </div>
      <div class="contact-info-box col-md-6 col-lg-4">
        <div class="inner-container">
          <i class="fa fa-phone"></i>
          <div class="value">{{getcong('contact_us_phone')}}</div>
        </div>
      </div>
      <div class="contact-info-box col-md-push-2 col-md-6 col-lg-push-0 col-lg-4">
        <div class="inner-container">
          <i class="fa fa-map-marker"></i>
          <div class="value">{{getcong('contact_us_address')}}</div>
        </div>
      </div>
    </div>

    @if(Session::has('flash_message_contact'))
            <div class="alert alert-success">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
 </button>
                {{ Session::get('flash_message_contact') }}
            </div>
        @endif
                       

    {!! Form::open(array('url' => 'contact-us','class'=>'','id'=>'contactform','role'=>'form')) !!}
    <div class="contact-form">
      <div class="row">
        <div class="col-sm-6 field-box">
          <input type="text" name="name" placeholder="Name *" value="{{ old('name') }}">
          @if ($errors->has('name'))
                    <span style="color:#fb0303">
                        {{ $errors->first('name') }}
                    </span>
          @endif
        </div>
        <div class="col-sm-6 field-box">
          <input type="email" name="email" placeholder="Email *" value="{{ old('email') }}">
          @if ($errors->has('email'))
                    <span style="color:#fb0303">
                        {{ $errors->first('email') }}
                    </span>
          @endif
        </div>
      </div>
      <div class="row">
        <div class="col-sm-6 field-box">
          <input type="text" name="phone" id="phone" placeholder="Phone" value="{{ old('phone') }}">
        </div>
        <div class="col-sm-6 field-box">
          <input type="text" name="website" placeholder="Website" value="{{ old('website') }}">
        </div>
      </div>
      <div class="row message" style="width: 100%;margin: 0 auto;">
        <textarea id="message" name="your_message" placeholder="Your Message *">{{ old('your_message') }}</textarea>
        @if ($errors->has('your_message'))
                    <span style="color:#fb0303">
                        {{ $errors->first('your_message') }}
                    </span>
          @endif
      </div>
        <div class="col-sm-6 field-box">
			<div class="form-group{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
                {!! app('captcha')->display() !!}
                @if ($errors->has('g-recaptcha-response'))
                    <span class="help-block">
                        <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                    </span>
                @endif
            </div>
        </div>
      <div class="row button-box">
        <button class="btn" type="Submit">Submit</button>
      </div>
    </div>
    {!! Form::close() !!}
  </section>
    <!-- end:content -->
@endsection
