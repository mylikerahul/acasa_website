@extends("app")
@section('head_title', getcong('about_us_title').' | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'about-us')
@section("content")
<style>
 .video-section{display: contents;position: relative}.video-section .hero-video{width:100%;}.video-section .content{position: absolute;top: 70%;left: 0;right: 0;display:block !important;color:#fff;}.video-section .content h2{text-align:center;}.about-us .heading{font-size: 32px;line-height: 32px;padding: 20px 0;margin-bottom: 15px;color:#000;}.about-us em{font-size: 14px;line-height: 22px;letter-spacing: 2px;font-weight: normal;font-style: normal;text-transform: uppercase;color: #000;margin-bottom: 5px;}.about-us p{color: #000;font-size: 14px;line-height: 24px;}.about-us .desc{text-align: left;padding: 100px 30px;width: 85%;}.wrapper_about{background:#fff;color:#000;}textarea{min-height: 150px;}.become_pro_list li{list-style:none;font-size: 16px;}.small_heading{font-size: 20px;line-height: 26px;padding: 0 210px;}.team-block{position:relative;margin-bottom:20px;}.team-block img{width: 100%;max-height: 378px;min-height: 378px;}.team-caption-inner {overflow: auto;max-height: 250px;padding: 15px 20px;text-align: center;position: absolute;bottom: 0;width: 100%;}.team-name {font-size: 16px;line-height: 20px;font-weight: 700;margin: 0 0 8px;}.team-name, .team-designation, .team-description {color: #fff;}.team-caption-after .team-designation, .team-caption-after .team-name{color: #000;}.team-caption-after .team-social list-inline li a {color: #7f7f7f;}.team-designation {font-size: 14px;line-height: 18px;font-weight: 400;margin: 0 0 12px;}.team-social list-inline {font-size: 0;margin: 0 !important;padding: 0 !important;list-style: none;}.team-social list-inline li {margin-right: 6px;}.team-social list-inline a {font-size: 16px;line-height: 16px;color: #fff;}.team-caption-after {background-color: rgba(130, 129, 129, 0.9);display:none;}.team-block:hover .team-caption-after{display:block;}.team-block:hover .team-caption-before{display:none;}.team-caption {-webkit-transition: all .9s cubic-bezier(.19,1,.22,1) 0s;transition: all .9s cubic-bezier(.19,1,.22,1) 0s;top: 0;right: 0;left: 0;position: absolute;height: 100%;width: 100%;}.team-caption-after .team-caption-inner {top: 50%;-webkit-transform: translate(0,-50%);transform: translate(0,-50%);}.team-caption-inner {overflow: auto;max-height: 250px;padding: 15px 20px;text-align: center;}.team-caption {-webkit-transition: all .9s cubic-bezier(.19,1,.22,1) 0s;transition: all .9s cubic-bezier(.19,1,.22,1) 0s;}.team-caption-before {background: 0 0;background: -webkit-linear-gradient(top,transparent 0,transparent 0,rgba(0,0,0,.2) 55%,rgba(0,0,0,.8) 100%);background: linear-gradient(to bottom,transparent 0,transparent 0,rgba(0,0,0,.2) 55%,rgba(0,0,0,.8) 100%);-webkit-transform: translate3d(0,0,0);transform: translate3d(0,0,0);}
</style>
<div class="wrapper_about">
<!--
<section class="breadcrumb-box" data-parallax="scroll" data-image-src="@if(getcong('title_bg')) {{ URL::asset('upload/'.getcong('title_bg')) }} @else {{ URL::asset('site_assets/img/breadcrumb-bg.jpg') }} @endif">
	<div class="inner-container container">
	  <h1>{{getcong('about_us_title')}}</h1>
	  <div class="breadcrumb">
		<ul class="list-inline">
		  <li class="home"><a href="{{ URL::to('/') }}">Home</a></li>
		  <li>{{getcong('about_us_title')}}</li>
		</ul>
	  </div>
	</div>
</section>-->
<section class="container-fluid video-section">
  <div class="content" style="display: block !important;">
	  <h1>We’re building the future of real estate, one market at a time.</h1>
	  <h2 class="hero-subtitle">Our mission is to help everyone find their place in the world.</h2>
  </div>
  <video class="hero-video uc-preventLetterbox" src="//videos.ctfassets.net/3xf6g0o5qdho/1uc2E01DTu8ASyAKYoq4oK/40e19ac85c90529f143fec0f001b1cda/MV_About_Header_1080p_.mp4" preload="" autoplay="" loop="" muted=""></video>
</section>
<section class="main-container container-fluid about-us text-center">
  <div class="heading border-bottom">
	  
	  <p>Offering you a service that is personal, local and reliable, we are seasoned professionals with an intimate knowledge of real estate in Dubai. We offer an incredible network of experts and a wide range of Dubai homes for sale. We bring a dedicated work ethic and detail-oriented approach, combined with a deep understanding of where and how people want to live. Because where others see houses, we see homes.</p>
  </div>
  <div class="col-sm-12 ps-0">
	  <div class="col-sm-6 ps-0">
		<img class="img-responsive" src="{{url('/')}}/public/site_assets/img/brightest-minds-1024x744.jpg">
	  </div>
	  <div class="col-sm-6 ps-0">
		  <div class="desc">
			<em>Reinventing the property buying experience</em>
			<h2 class="heading">WE HAVE BUILT THE SMARTEST TOOLS BY THE BRIGHTEST MINDS</h2>
			<p>We are building a modern real estate platform, pairing Dubai’s  top properties with technology to make the search experience intelligent and seamless. Compare homes to make the right Choice, There is no other Property portal that allows you to compare homes in Dubai</p>
		  </div>
	  </div>
  </div>
  <div class="clearfix"></div>
	<div class="col-sm-12 ps-0">
	  <div class="col-sm-6 ps-0">
		  <div class="desc">
			<h2 class="heading">Our Team</h2>
			<p>As real estate experts, our negotiation skills, our ability to secure the best properties and the most attractive prices on a Dubai property – and our bespoke service – gives us the edge crucial in a highly competitive market. On the cutting edge of ideas, marketing, and technology, we make the search and sell experience of Dubai real estate, tailored, intelligent and seamless. Whether you’re a buyer or seller, we are committed to doing our very best by you.</p>
		  </div>
	  </div>
	  <div class="col-sm-6 ps-0">
		<img class="img-responsive" src="{{url('/')}}/public/site_assets/img/On-the-ground-teams-1024x744.jpg">
	  </div>
	</div>
  <div class="clearfix"></div>
  <div class="col-sm-12 ps-0">
	<div class="col-sm-6 ps-0">
		<img class="img-responsive" src="{{url('/')}}/public/site_assets/img/We-are-a-team-1024x744.jpg">
	</div>
	<div class="col-sm-6 ps-0">
		<div class="desc">
			<h2 class="heading">Our Clients as Partners</h2>
			<p>We are a close team of like-minded and highly experienced individuals who understand that a client is an individual, too. This perspective underpins our success in meeting the high expectations of clients, giving us a critical edge in the highly competitive Dubai property buying and selling process.</p>
		</div>
	</div>
	  
  </div>
  <div class="clearfix"></div>
  <div class="col-sm-12 ps-0">
	  <div class="col-sm-6 ps-0">
		  <div class="desc">
			<h2 class="heading">Proven Track Record</h2>
			<p>Our experience, our exceptional, ever-expanding network of registered buyers and sellers, is growing by the day. Our reputation with private individuals and industry stakeholders for providing an outstanding personal property service simply couldn’t be higher.</p>
		  </div>
	  </div>
	  <div class="col-sm-6 ps-0">
		<img class="img-responsive" src="{{url('/')}}/public/site_assets/img/proven-track.jpg">
	  </div>
	</div>
	<div class="clearfix"></div>
</section>
<section class="container">
	<div class="col-sm-12 text-center">
		<h2 class="heading small_heading">JOIN OUR TEAM</h2>
		<p>Operating from Dubai, one of the world’s most dynamic cities for real estate, we have the expertise and contacts to source those exclusive properties that may be hard to pin down and often do not appear on the open property market.</p>
		<p>We are passionate about the property industry and committed to raising standards, sharing best practices and developing future talent. Every person who works at <a style="color:#000; text-decoration: underline;" href="{{url('/')}}">www.acasa.ae</a> makes a difference. We are always looking for talent, who are both passionate about property and committed to providing outstanding service, to join us. Get in touch for an appointment!</p>
	</div>
	<div class="clearfix"></div>
	<div class="col-sm-12 text-center"><h2>Fill Your Details Below:</h2></div>
	<div class="clearfix"></div>
	<br />
	<div class="clearfix"></div>
	<div class="col-sm-12">
	@if(Session::has('flash_message_success'))
		<p class="alert {{ Session::get('alert-class', 'alert-success') }}">{{ Session::get('flash_message_success') }}</p>
	@endif
	
	{!! Form::open(array('url' => 'about-us','class'=>'','id'=>'contactform','role'=>'form')) !!}
    <div class="contact-form">
      <div class="row">
        <div class="col-sm-6 field-box">
			  <input type="text" name="name" placeholder="Name *" value="{{ old('name') }}">
			  @if ($errors->has('name'))
						<span style="color:#fb0303">
							{{ $errors->first('name') }}
						</span>
			  @endif

			  <input type="email" name="email" placeholder="Email *" value="{{ old('email') }}">
			  @if ($errors->has('email'))
						<span style="color:#fb0303">
							{{ $errors->first('email') }}
						</span>
			  @endif
			<input type="text" name="phone" placeholder="Phone" value="{{ old('phone') }}">
        </div>
		<div class="col-sm-6 field-box">
			<div class="row message">
				<textarea id="message" name="your_message" placeholder="Your Message *">{{ old('your_message') }}</textarea>
				@if ($errors->has('your_message'))
					<span style="color:#fb0303">
						{{ $errors->first('your_message') }}
					</span>
				  @endif
			</div>
	  </div>
      </div>
      <div class="row button-box">
        <button class="btn" type="Submit">Submit</button>
      </div>
    </div>
    {!! Form::close() !!}
	</div>
</section>
</div>
@endsection
