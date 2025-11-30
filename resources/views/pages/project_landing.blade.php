<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Newly launched One Za'abeel - Ultra Modern Luxury Apartments In Dubai</title>
<meta name="description" content="Newly launched One Za'abeel - Ultra Modern Luxury Apartments In Dubai">
<meta property="keywords" content="Newly launched One Za'abeel - Ultra Modern Luxury Apartments In Dubai" />
<meta name="google-site-verification" content="1ct2HR-2NSP1Jgkj2nPNLyQgzh414Si6JBev5-juA7Y" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=2.0, user-scalable=no">

<link rel="preload" href="//code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
<link rel="preload" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
<!-- End Range Slider -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('public/assets/font-awesome-4.7.0/css/font-awesome.min.css') }}">
<link rel="stylesheet" href="{{ config('app.url').'public/site_assets/intlTelInput/build/css/intlTelInput.css' }}">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://www.luxiador.com/public/upload/favicon.png" rel="shortcut icon" type="image/x-icon" />
<link rel="stylesheet" href="{{ URL::asset('public/assets/css/magnific-popup.css') }}">
<link rel="stylesheet" type="text/css" href="{{ url('public/assets/')}}/template-style.css">
<style>
a, btn{cursor: pointer;}
a.web-whatsapp:hover{color:#fff;}
.web-whatsapp{height: auto;}
.modal-title{font-family: 'Inter';font-style: normal;font-weight: 400;font-size: 16px;line-height: 19px;text-transform: uppercase;letter-spacing: 0.01em;color: #000000;}
.private-residence p, .private-event p {
  font-size: 16px;
line-height: 24px;}
.project-templete h4{  font-size:28px;line-height:38px;}
.check_list{padding-top:0px;margin: 0 !important;padding-left: 0 !important;}
.check_list li{list-style:none;}
.check_list li p{padding-left:32px;}
</style>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-201805179-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-201805179-1');
  gtag('config', 'AW-10924592922');
</script>

</head>
{!! NoCaptcha::renderJs() !!}
<body>
<div class="project-templete">
	<div class="row">
		<div class="col-12 col-xl-6 col-sm-6 col-md-6 col-lg-6 p-0">
			<div class="pl-48 pb-28 pr-64 w-100 mob-section-1">
				<a class="link mpull-left" href="https://www.luxiador.com/">
					<img class="lazyloaded pt-32 pb-127 m-logo" data-src="{{ url('public/assets/')}}/img/logo.png" src="{{ url('public/assets/')}}/img/logo.png" />
				</a>
				<a target="_blank" href="https://wa.link/0n1b2p" class="mobile-only mpull-right tab_hide"><img src="{{ url('public/assets/')}}/img/mob-whatsapp.png" /></a>
				<div class="ms-1_1">
				<h1 class="heading pr-64">A Masterpiece in Iconic Design & Innovation</h1>
				<p>One Za’abeel represents the ultimate address for the modern urban citizen, located at the heart of one of the most dynamic cities in the world. </p>
				{!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'class'=>'iconic-design', 'id'=>'agent_contact_form')) !!}
					<input type="hidden" name="item_type" value="project">
					<input type="hidden" name="type" value="download_broucher">
					<input type="hidden" name="request_from_project_landing" value="zaabeel">
					<div class="row g-3 align-items-center">
						<div class="col-12 col-sm-3 col-md-6 col-xl-3 col-xxl-3 tpr-9">
							<input type="email" name="email" id="email" class="form-control" placeholder="Email ID" required>
						</div>
						<div class="col-12 col-sm-3 col-md-6 col-xl-3 col-xxl-3 pl-9">
							<input type="text" name="phone" id="phone" class="form-control" placeholder="123-1231-1233" required>
						</div>
						<div class="col-12 col-sm-3 col-md-6 col-xl-3 col-xxl-3 pl-9 mp-0">
							<select name="property_id" class="form-control" required>
								<option>Interest</option>
								<option value="537">One Zaabeel Residences</option>
								<option value="551">One & Only Private Homes</option>
							</select>
						</div>
						<div class="col-12 col-sm-3 col-md-12 col-xl-3 col-xxl-3 pl-9 mp-0">
							<button type="submit" class="btn radius-0 bg-black text-white pl-32 pr-32 pt-9 pb-9 mw-100">Get Info</button>
						</div>
					</div>
				{!! Form::close() !!}
				</div>
			</div>
		</div>
		
		<!-- Modal -->
	@if(Session::has('success_sent'))
	<button style="display:none" id="on_success" data-bs-toggle="modal" data-bs-target="#on_success_modal">On Success</button>
	<div class="modal fade" id="on_success_modal" tabindex="-1" aria-labelledby="schedule_tour" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title">Thank you For Submission.</div>
					<button type="button" style="background: none;border: 0;" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row p-0">
                        <div class="col-10">
                            <?php echo Session::get('scuccess_enq_content'); ?>
							<br />
							<br />
                            <div class="text-left">
                                <button class="btn bg-black text-white pull-left" data-bs-dismiss="modal" aria-label="Close">{{ Session::get('scuccess_enq_footer') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	@endif
	
	@if(Session::has('flash_message_contact'))
	<button style="display:none" id="on_success" data-bs-toggle="modal" data-bs-target="#on_success_modal">On Success</button>
	<div class="modal fade" id="on_success_modal" tabindex="-1" aria-labelledby="schedule_tour" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-title">Thank you !</div>
					<button type="button" style="background: none;border: 0;" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row p-0">
                        <div class="col-10">
                            {{ Session::get('flash_message_contact') }}
							
							
							<br />
							<br />
                            <div class="text-left">
                                <button class="btn bg-black text-white pull-left" data-bs-dismiss="modal" aria-label="Close">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	@endif
	
	<!-- End Modal -->
		
		<div class="col-12 col-xl-6 col-sm-6 col-md-6 col-lg-6 p-0">
		<a target="_blank" href="https://wa.link/0n1b2p" class="web-whatsapp m-hide tab_show"><img src="{{ url('public/assets/')}}/img/message_circle-white.png" /> Connect on Whatsapp</a>
			<img src="{{ url('public/assets/')}}/img/zabeel-iconic.jpg" class="img-responsive h-527"/>
		</div>
	</div>
	<div class="row p-48 m-hide tab-video">
		<video class="img-responsive" controls="false" poster="{{ url('public/assets/')}}/img/video.png">
		  <source src="{{ url('public/assets/')}}/img/one-zabeel.mp4" type="video/mp4">
		  Your browser does not support HTML video.
		</video>
	</div>
	<div class="row">
		<div class="intro-sec text-center">
			<div class="heading2">One Za'abeel is a flagship, mixed-used development designed by Japanese firm Nikken Sekkei. </div>
			<p>Experience unique dining, residential, hospitality, and commercial and revel in style. One Za'abeel Residences offers an experience that is quite unique & the finest in its class. Revel in world-class luxury and innovation.</p>
		</div>
	</div>
	<div class="row p-48 mobile-only mp-0 tab_hide">
		<video class="img-responsive mh-358" controls="false" poster="{{ url('public/assets/')}}/img/video.png">
		  <source src="{{ url('public/assets/')}}/img/one-zabeel.mp4" type="video/mp4">
		  Your browser does not support HTML video.
		</video>
	</div>
	<div class="row bt-1 bb-1 mp-56">
		<div class="col-12 col-xl-6 col-sm-6 col-md-12 col-lg-6 br-1 cp1 mp-0">
			<div class="row">
				<div class="col-12 col-xl-6 col-sm-6 col-md-6 col-lg-6 pl-0 pt-32 pr-32 pb-26 mp-0">
					<a href="https://www.luxiador.com/dubai/zabeel/one-only-private-homes" target="_blank"><h4>One & Only Private Homes</h4></a>
					<p>One & Only Private Homes is the latest trendsetting engineering marvel located between the Dubai World Trade Centre and Za’abeel Park, in one of the busiest hubs of the city. </p>
					<a href="https://www.luxiador.com/dubai/zabeel/one-only-private-homes" target="_blank" class="text-black read-more-link">Know More <img src="{{ url('public/assets/')}}/img/arrow-right.svg" /></a>
				</div>
				<div class="col-12 col-xl-6 col-sm-6 col-md-6 col-lg-6 mp-0">
					<a href="https://www.luxiador.com/dubai/zabeel/one-only-private-homes" target="_blank"><img src="{{ url('public/assets/')}}/img/home.png" class="img-responsive"></a>
				</div>
			</div>
		</div>
		<div class="col-12 col-xl-6 col-sm-6 col-md-12 col-lg-6 cp1 mp-0">
			<div class="row">
				<div class="col-12 col-xl-6 col-sm-6 col-md-6 col-lg-6 pl-0 pt-32 pr-32 pb-26 mp-0">
					<a href="https://www.luxiador.com/dubai/zabeel/apartments-for-sale-in-one-zaabeel" target="_blank"><h4 class="mpt-48">Zaabeel Residences</h4></a>
					<p>One & Only Private Homes, a true edifice of Dubai's pioneering spirit to promote luxury living, working, and entertainment.</p>
					<a href="https://www.luxiador.com/dubai/zabeel/apartments-for-sale-in-one-zaabeel" target="_blank" class="text-black read-more-link">Know More <img src="{{ url('public/assets/')}}/img/arrow-right.svg" /></a>
				</div>
				<div class="col-12 col-xl-6 col-sm-6 col-md-6 col-lg-6 mp-0">
					<a href="https://www.luxiador.com/dubai/zabeel/apartments-for-sale-in-one-zaabeel" target="_blank"><img src="{{ url('public/assets/')}}/img/building.png" class="img-responsive"></a>
				</div>
			</div>
		</div>
	</div>	

	<div class="row pt-54 pb-20 private-residence">
		<div class="col-12 col-xl-6 col-sm-6 col-md-12 col-lg-6 pt-48 pl-0 pr-64 mp-0">
			<div class="pt-0 pl-48 pr-0 mp-0">
				<h4 class="pr-48 mp-0">One&Only One Za’abeel Private Homes offer a choice of two different layouts – one is a single-storey simplex and the other a two- storey duplex.</h4>
				<p class="pr-64 mb-15 mp-0">One Za’abeel Private residences offers 1,2 & 3 bedrooms Simplexes and Duplexes Branded apartments starting from AED 4.3 Million.</p>
				
				<ul class="check_list">
				<li><img src="{{ url('public/emailer/check-icon.png')}}" /> <strong>THE SIMPLEX</strong>
				<p>High-end & Luxrious finishings and modern interiors create an unaparallel lifestyle.</p>
				</li>
				<li><img src="{{ url('public/emailer/check-icon.png')}}" />  <strong>THE DUPLEX</strong>
				<p>Spread over two floors, the Duplex design promises enhanced privacy and unrivalled space.</p>
				</li>
				<li><img src="{{ url('public/emailer/check-icon.png')}}" /> Price Start From <strong>AED 4,413,000 at AED 8,395,000</strong></li>
				</ul>
				
				<a href="#contactform" class="btn bg-black text-white">Enquire now</button>
				<a href="https://www.luxiador.com/dubai/zabeel/one-only-private-homes" target="_blank" class="read-more-link pl-29">Read More</a>
			</div>
		</div>
		<div class="col-12 col-xl-6 col-sm-6 col-md-12 col-lg-6 pr-20 pt-48 mpt-56 order-md-1 order-0">
			<img src="{{ url('public/assets/')}}/img/zabeel-private.png" class="img-responsive">
		</div>
	</div>
	<div class="row pt-54 private-event">
		<div class="col-12 col-xl-6 col-sm-6 col-md-12 col-lg-6 m-hide tab-show">
			<img src="{{ url('public/assets/')}}/img/host.png" class="img-responsive">
		</div>
		<div class="col-12 col-xl-6 col-sm-6 col-md-12 col-lg-6">
			<div class="pt-10 pl-29 pr-64 pb-20 mp-0">
				<h4 class="pr-32">APARTMENTS FOR SALE AT ONE ZA’ABEEL Residence boast lavishly spaced rooms, clear glass facades, and comfortable bedrooms with en-suite baths.</h4>
				<p class="pr-100">One Za'abeel Residences is an elegant addition to Dubai's skyline. This mixed-use development comprises of Tower A and Tower B adjoined by 'The Link' - World's Largest Cantilever hosting lifestyle amenities</p>
				<ul class="check_list">
				<li><img src="{{ url('public/emailer/check-icon.png')}}" /> 
				<strong>THE SIMPLEX</strong>
				<p>A Definitive Lifestyle Destination designed for the Discerning</p>
				</li>
				<li><img src="{{ url('public/emailer/check-icon.png')}}" />  
				<strong>THE DUPLEX</strong>
				<p>Spread over two storeys, these apartments are designed with entertaining in mind.</p>
				</li>
				<li><img src="{{ url('public/emailer/check-icon.png')}}" />  Price Start From AED <strong>7,987,000 to AED 11,210,000</strong></li>
				</ul>
				<a href="#contactform" class="btn bg-black text-white ml-15">Enquire now</button>
				<a href="https://www.luxiador.com/dubai/zabeel/apartments-for-sale-in-one-zaabeel" target="_blank" class="read-more-link pl-29">Read More</a>
			</div>
		</div>
		<div class="col-12 col-xl-6 col-sm-6 col-md-12 col-lg-6 mobile-only mpt-56">
			<img src="{{ url('public/assets/')}}/img/host.png" class="img-responsive">
		</div>
	</div>
	<div class="row pt-80 pb-80 pl-100 pr-100 m-hide tab_show mp-56" id="gallery">
		<div class="col-12 col-xl-5 col-sm-5 col-md-12 col-lg-5 p-0 tb-1">
			<a href="javascript:void(0)" class="open_media"><img src="{{ url('public/assets/')}}/img/1pic.png" class="img-responsive" style="max-height: 91.4%;" /></a>
		</div>
		<div class="col-12 col-xl-7 col-sm-7 col-md-12 col-lg-7 tb-2">
			<div class="row">
				<div class="col-12 col-xl-6 col-sm-6 col-md-6 col-lg-6 p-0 tb-3"><div class="pl-16 pb-16 mp-0"><a href="javascript:void(0)" class="open_media"><img src="{{ url('public/assets/')}}/img/2_pic.png" class="img-responsive" /></a></div></div>
				<div class="col-12 col-xl-6 col-sm-6 col-md-6 col-lg-6 p-0 tb-4"><div class="pl-16 pb-16  mp-0"><a href="javascript:void(0)" class="open_media"><img src="{{ url('public/assets/')}}/img/3pic.png" class="img-responsive" /></a></div></div>
				<div class="col-12 col-xl-6 col-sm-6 col-md-6 col-lg-6 p-0 tb-5"><div class="pl-16  mp-0"><a href="javascript:void(0)" class="open_media"><img src="{{ url('public/assets/')}}/img/4pic.png" class="img-responsive" /></a></div></div>
				<div class="col-12 col-xl-6 col-sm-6 col-md-6 col-lg-6 p-0 tb-6">
					<div class="pl-16 mp-0">
					<a href="javascript:void(0)" class="open_media">
						<img src="{{ url('public/assets/')}}/img/5pic.png" class="img-responsive" />
					</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row pt-64 pl-48 pr-48 align-items-top mpt-56">
		<div class="col-12 col-xl-7 col-sm-7 col-md-12 col-lg-7 pr-80 mp-0 mpl-16 mpr-16">
			<div class="amenties-container">
				<div class="small-text">Amenities</div>
				<h4 class="pr-80 mpr-16">Inspiring an uplifting lifestyle and living experience for the modern urban citizen in the heart of Dubai</h4>
				<p class="pr-48 mp-0">The Residences at One Za’abeel comprise of a mix of luxury simplexes and duplexes.</p>
				<div class="row">
					<div class="col-12 col-xl-6 col-sm-6 col-md-6 col-lg-6">
						<ul class="text-muted">
							<li>Resort Lifestyle living </li>
							<li>Wellness centre</li>
							<li>Concierge & Guest Service</li> 
							<li>Home Services & Maintenance</li>
							<li>Access to world class global amenities </li>
							<li>Host Private events  </li>
							<li>Reception Service</li>
							<li>Valet Parking </li>
							<li>Swimming pool</li>
							<li>Gym </li>
							<li>Furnished & Unfurnished option Available </li>
							<li>Video security</li>
							<li>Yoga Studio</li>
							<li>Jogging Track</li>
							<li>Apartment with Private Gardens for selected units</li>
							<li>Automated Parking</li>
							<li>Duplexes with Dual Access</li>
							<li>Private Garage for selected units</li>
							
						</ul>
					</div>
					<div class="col-12 col-xl-6 col-sm-6 col-md-6 col-lg-6">
						<ul class="text-muted">
							<li>Housekeeping </li>
							<li>Landscape maintenance</li> 
							<li>24-hour security </li>
							<li>Routine pest control & disinfestation </li>
							<li>Waste & sewage management </li>
							<li>Bar</li>
							<li>Cleaning service</li>
							<li>Doorman Garage</li>
							<li>High-speed internet</li>
							<li>Laundry service</li>
							<li>Package room</li>
							<li>Prayer room</li>
							<li>Residents lounge area</li>
							<li>Restaurant</li>
							<li>Retail area</li>
							<li>Room service</li>
							<li>Sauna</li>
							<li>Security gate</li>
							<li>Valet parking</li>
							<li>MICHELIN</li>
						</ul>
					</div>
				</div>
				<div class="w-100" style="border-top: 1px solid #E2E2E2;">
					<a data-bs-toggle="modal" data-bs-target="#download_broucher" class="read-more-link pt-32 pb-32 block">Download Brochure <img src="{{ url('public/assets/')}}/img/line-arrow-right.png" /></a>
				</div>
			</div>
		</div>
		<div class="col-12 col-xl-5 col-sm-5 col-md-12 col-lg-5 p-0 tpl-19 tpr-19">
			<img src="{{ url('public/assets/')}}/img/amenities-pic.png" class="img-responsive">
		</div>
	</div>
	<div class="row pt-80 pl-48 pr-48 mpt-56">
		<div class="col-12 col-xl-6 col-sm-6 col-md-12 col-lg-6 p-0 mp-0 tpl-28 tpr-28">
			<img src="{{ url('public/assets/')}}/img/bedroom.png" class="img-responsive">
			<div class="clearfix"></div>
			<div class="w-100 pt-64 download_brocher m-hide tab_show">
					<a data-bs-toggle="modal" data-bs-target="#download_broucher" class="read-more-link pt-32 pb-32 block">Download Brochure <img src="{{ url('public/assets/')}}/img/line-arrow-right.png" /></a>
				</div>
		</div>
		<div class="col-12 col-xl-6 col-sm-6 col-md-12 col-lg-6 mpl-16 mpr-16">
			<div class="pl-80 pr-32 pb-20 pt-0 mp-0">
				<ul class="list list-border-bottom mp-0">
					<li>
						<div class="label-text">Rooms & Suites Home</div>
						<div class="value">229 Home to the Luxurious “Urban One & Only Hotel”</div>
					</li>
					<li>
						<div class="label-text">Viewing</div>
						<div class="value">220+ Meter Long Viewing Platform</div>
					</li>
					<li>
						<div class="label-text">Elevation</div>
						<div class="value">100M The Link Elevation</div>
					</li>
					<li>
						<div class="label-text">Private Homes</div>
						<div class="value">94 Private Homes By One&Only </div>
					</li>
					<li>
						<div class="label-text">Residential Apartments</div>
						<div class="value">264 Luxurious Residential Apartments</div>
					</li>
					<li>
						<div class="label-text">Views</div>
						<div class="value">Burj Khalifa, Arabian Gulf and Dubai Frame</div>
					</li>
					<li>
						<div class="label-text">Guest-rooms</div>
						<div class="value">314 Exceptional Luxury Guest-rooms</div>
					</li>
				</ul>
			</div>
			<div class="w-100 pt-64 download_brocher mobile-only mm-0 tab_hide">
					<a data-bs-toggle="modal" data-bs-target="#download_broucher" class="read-more-link pt-32 pb-32 block">Download Brochure <img src="{{ url('public/assets/')}}/img/line-arrow-right.png" /></a>
				</div>
		</div>
	</div>
	
		<!-- Modal -->
	<div class="modal fade" id="download_broucher" tabindex="-1" aria-labelledby="download_broucher" aria-hidden="true">
        <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Download Brochure</h4>
		  <button style="background:none;border:0;" type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
        </div>
        {!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'id'=>'agent_contact_form')) !!}
        <div class="modal-body">
    		<input type="hidden" name="property_id" value="537">
			<input type="hidden" name="item_type" value="project">
			<input type="hidden" name="type" value="download_broucher">
			<input type="hidden" name="request_from_project_landing" value="zaabeel">
			<h2>Enter your Details</h2>
    		<div class="form-control border-0">
    		<input type="text" class="form-control" placeholder="Name *" name="name"> 
    		@if ($errors->has('name'))
    			<span style="color:#fb0303">
    				{{ $errors->first('name') }}
    			</span> 
    		@endif
    		</div>
    		<div class="form-control border-0">
    		<input type="email" class="form-control" placeholder="Email *" name="email"> 
    		@if ($errors->has('email'))
    			<span style="color:#fb0303">
    				{{ $errors->first('email') }}
    			</span> 
    		@endif
    		</div>
    		<div class="form-control border-0">
    		<input type="text" class="form-control" id="phone1" name="phone" placeholder="Phone" style="margin-bottom: 10px !important;">
    		</div>
    		<div class="form-control border-0">
    		<textarea class="form-control" id="message" name="message" placeholder="Your Message *" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height: 100px;"></textarea>
    		@if ($errors->has('message'))
    			<span style="color:#fb0303">
    				{{ $errors->first('message') }}
    			</span>
    			<br> 
    		@endif
    		</div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn bg-black text-white pull-right">Submit <i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
          <button type="button" class="btn btn-info text-white" data-bs-dismiss="modal" aria-label="Close">Close</button>
        </div>
        {!! Form::close() !!}
      </div>
    </div>
    </div>
<!-- end Modal -->
	<div class="row pt-70 pb-70 pl-48 pr-48 mpt-56">
		<img src="{{ url('public/assets/')}}/img/map.png" class="img-responsive m-hide" />
		<img src="{{ url('public/assets/')}}/img/mobile-map.png" class="img-responsive mpl-16 mpr-16 mpb-16 h-360 mobile-only" />
	</div>
	<div class="row p-48 secure-regidence mp-56">
	<div class="col-12 col-xl-6 col-sm-6 col-md-7 col-lg-6 pl-0 mp-0 tpr-19">
		<h4 class="pr-100 mp-0">Secure your new Residence </h4>
		<p>You can reach us anytime via customercare@luxiador.com</p>
		<div class="pr-100 mp-0">
		{!! Form::open(array('url' => 'contact-us','class'=>'','id'=>'contactform','role'=>'form')) !!}
		<input type="hidden" name="request_from_project_landing" value="zaabeel">
		<div class="row pb-20">
			<div class="col-12 col-xl-6 col-sm-6 col-md-12 col-lg-6 pr-18 mp-0">
				<label for="first-name" class="form-label">First Name *</label>
				<input type="text" name="f_name" value="{{ old('f_name') }}" class="form-control" id="first-name" placeholder="Input text here">
			</div>
			<div class="col-12 col-xl-6 col-sm-6 col-md-12 col-lg-6">
				<label for="last-name" class="form-label">Last Name *</label>
				<input name="l_name" type="text" class="form-control" value="{{ old('l_name') }}" id="last-name" placeholder="Input text here">
			</div>
		</div>
		<div class="col-12">
				<label for="email" class="form-label">Email Address *</label>
				<input type="email" name="email" value="{{ old('email') }}" class="form-control" id="email" placeholder="Input text here">
		</div>
		<div class="row pt-20 pb-20">
			<div class="col-12 col-xl-6 col-sm-6 col-md-12 col-lg-6 pr-18  mp-0">
				<label for="phone" class="form-label">Phone Number *</label>
				<input type="text" class="form-control" name="phone" id="bro_phone" value="{{ old('phone') }}" placeholder="123-1231-1233">
			</div>
			<div class="col-12 col-xl-6 col-sm-6 col-md-12 col-lg-6">
				<label for="last-name" class="form-label">Your Interest *</label>
				<select name="last-name" name="interest" class="form-control">
					<option>Select</option>
					<option value="One Zaabeel Residences">One Zaabeel Residences</option>
					<option value="One & Only Private Homes">One & Only Private Homes</option>
				</select>
			</div>
		</div>
		<div class="col-12 pb-20">
				<label for="email" class="form-label">Message</label>
				<textarea name="your_message" class="form-control" placeholder="Enter your message">{{ old('your_message') }}</textarea>
		</div>
		<div class="col-12 form-check pb-20">
			<input type="checkbox" class="form-check-input" name="term" checked value="1" id="agreed" required>
			<label class="form-check-label" for="agreed">I agree with <a href="https://www.luxiador.com/terms-conditions">Terms and Conditions</a></label>
		</div>
		<div class="row pb-20">
			<div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6 p-0 {{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }} mp-15">
				{!! app('captcha')->display() !!}
				@if ($errors->has('g-recaptcha-response'))
					<span class="help-block">
						<strong>{{ $errors->first('g-recaptcha-response') }}</strong>
					</span>
				@endif
			</div>
			<div class="col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6 p-0 mp-15 text-end pull-right">
				<button type="submit" class="btn bg-white text-black radius-0 mw-100 tw-45">Get Started</button>
			</div>
		</div>
		{!! Form::close() !!}
		</div>
	</div>
	<div class="col-12 col-xl-6 col-sm-6 col-md-5 col-lg-6 pr-0 m-hide tab_show">
		<img src="{{ url('public/assets/')}}/img/secure-regidence.png" class="img-responsive h-782" />
	</div>
	</div>
	<div class="row bg-white pt-32 pb-32">
		<div class="col-12 text-center mobile-only tab_hide">
			<a href="https://www.luxiador.com/"><img src="{{ url('public/assets/')}}/img/footer-logo.png"></a>
		</div>
		<div class="col-12 col-xl-4 col-sm-4 col-md-4 col-lg-4 pl-48 mpt-28 mpb-24 mpl-0 m-center">
			<a target="_blank" href="https://wa.link/0n1b2p" class="m-3"><img src="{{ url('public/assets/')}}/img/message_circle.png"></a>
			<a href="https://www.youtube.com/channel/UCRi804aH33R2XqrHHioaUVA/videos" class="m-3"><img src="{{ url('public/assets/')}}/img/youtube.png"></a>
			<a href="https://www.instagram.com/luxiador_dubai/" class="m-3"><img src="{{ url('public/assets/')}}/img/insta.png" /></a>
		</div>
		<div class="col-12 col-xl-4 col-sm-4 col-md-4 col-lg-4 text-center m-hide tab_show">
			<a href="https://www.luxiador.com/"><img src="{{ url('public/assets/')}}/img/footer-logo.png"></a>
		</div>
		<div class="col-12 col-xl-4 col-sm-4 col-md-4 col-lg-4 pr-48 text-end">
			<div class="footer-copy_right">© 2020 Luxiador. All rights reserved.</div>
		</div>
	</div>
</div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<!-- Start Range Slider -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js" integrity="sha512-uto9mlQzrs59VwILcLiRYeLKPPbS/bT71da/OEBYEwcdNUk8jYIy+D176RYoop1Da+f9mvkYrmj5MCLZWEtQuA==" crossorigin="anonymous" referrerpolicy="no-referrer" ></script><!-- End Range Slider -->
<script src="{{ URL::asset('public/site_assets/intlTelInput/build/js/intlTelInput.js') }}" async defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" defer></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js" type="text/javascript" async defer></script>
<!-- Bootstrap core JavaScript-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.1/owl.carousel.min.js" defer></script>
<script type="text/javascript" src="{{ URL::asset('public/assets/js/jquery.touchSwipe.min.js') }}" async defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.js" async defer></script>
<script src="https://accounts.google.com/gsi/client" async defer></script>
<script src="{{ URL::asset('public/assets/js/lazysizes.min.js') }}" async defer></script>
<script src="{{ URL::asset('public/assets/js/jquery.magnific-popup.js') }}"></script>
<?php
	$gallerys = array(
	'exterior-4.jpeg', '6-private-homes-two-bedroom.jpeg','SCENE_02-27th-floor.jpeg','OOZ_Reception-Lobby-Lounge_First-Floor_Final.jpeg',
	'ICD_Duplex_Living_161003.jpeg','10-residences-duplex.jpeg','8-residences-duplex.jpeg','7-residences-duplex.jpeg',
	'ICD_Simplex_161003.jpeg','Street_XO_Bar_Night.jpeg','SCENE_02.jpeg','SCENE_01.jpeg','2-one-zaabeel-office-gf-lobby-small.jpeg');
	$items = '';
	foreach($gallerys as $gallery_img){
		if(file_exists(public_path().'/emailer/onezabeel/media/'.$gallery_img)){
			$items .= "{src: '".url('/public/emailer/onezabeel/media/'.$gallery_img)."'},"; 
		}
	}
?>
<script defer>
    $(function() {
        window.prettyPrint && prettyPrint()
        $(document).on('hover', '.yamm .dropdown-menu', function(e) {
          e.stopPropagation()
        })
        var selection = document.querySelector('#phone') !== null;
        if (selection) {
        var input = document.querySelector("#phone");
        window.intlTelInput(input, {
          initialCountry: "ae",
          utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}",
        });
        }
        var selection = document.querySelector('#phone1') !== null;
        if (selection) {
        var input = document.querySelector("#phone1");
        window.intlTelInput(input, {
          initialCountry: "ae",
          utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}",
        });
        }
        var selection = document.querySelector('#bro_phone') !== null;
        if (selection) {
        var input = document.querySelector("#bro_phone");
        window.intlTelInput(input, {
          initialCountry: "ae",
          utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}",
        });
        }
    });
	$(document).ready(function () {
		@if(Session::has('success_sent'))
			$('#on_success').trigger('click');
		@endif
		@if(Session::has('flash_message_contact'))
			$('#on_success').trigger('click');
		@endif
	});
	$('.open_media').magnificPopup({
			items: [<?php echo $items; ?>],
			gallery: {
				enabled: true,
				navigateByImgClick: true,
				preload: [0,1]
			},
			type: 'image'
		});
	</script>
</body>
</html>