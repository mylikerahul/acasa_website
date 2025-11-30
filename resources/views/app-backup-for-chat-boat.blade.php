<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<?php
	$slug = str_replace(url('/'),"",collect(request()->segments())->last());
	$c_slug = ($slug == '')? 'home' : str_replace('/', '',$slug);
	$mod_res = DB::table('webcontrol')->select('*')->where('slug', $c_slug)->first();

if(!empty($mod_res)){	
?>
<title>{{$mod_res->seo_title}}</title>
<meta property="keywords" content="{{$mod_res->seo_keywork}}" />
<link rel="canonical" href="{{config('app.url').''.$mod_res->slug}}" />
<meta property="og:type" content="article"/>
<meta property="og:title" content="{{$mod_res->seo_title}}"/>
<meta property="og:description" content="{{$mod_res->seo_description}}"/>
<meta property="og:image" content="@yield('head_image', URL::asset('public/assets/img/dubai.jpg'))" />
<meta property="og:url" content="{{Request::url()}}" />
<?php }else{ ?>
<title>@yield('head_title', getcong('site_name'))</title>
<meta property="keywords" content="@yield('head_keywords', getcong('site_keywords'))" />
<link rel="canonical" href="@yield('canonical_url', config('app.url'))" />
<meta property="og:type" content="article"/>
<meta property="og:title" content="@yield('head_title',  getcong('site_name'))"/>
<meta property="og:description" content="@yield('head_description', getcong('site_description'))"/>
<meta property="og:image" content="@yield('head_image', URL::asset('public/assets/img/dubai.jpg'))" />
<meta property="og:url" content="@yield('head_url', url('/'))" />
<?php } ?>
<meta name="google-site-verification" content="dAF8k6FW4mNwp1ul4z4NC2arja2LcfuMnTN5enOZ5o4" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=2.0, user-scalable=no"> 
<!-- Fav and touch icons -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Caveat&display=swap" rel="stylesheet">

<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.2/themes/smoothness/jquery-ui.css" rel="stylesheet" /> 
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> 

<link rel="stylesheet" href="//code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
<link rel="stylesheet" href="//code.jquery.com/ui/1.11.4/themes/smoothness/jquery-ui.css">
<!-- End Range Slider -->
<link rel="stylesheet" type="text/css" href="{{ URL::asset('public/assets/font-awesome-4.7.0/css/font-awesome.min.css') }}">
<link rel="stylesheet" href="{{ URL::asset('public/assets/css/owl.carousel.min.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ URL::asset('public/assets/css/style.css') }}">
<link rel="stylesheet" href="{{ URL::asset('public/assets/css/bootstrap.min.css') }}" >
<!--<link rel="shortcut icon" type="image/x-icon" href="{{ config('app.url').'public/upload/'.getcong('site_favicon') }}" />-->

<link rel="apple-touch-icon" sizes="180x180" href="{{ config('app.url') }}/public/upload//apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="{{ config('app.url') }}/public/upload/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="{{ config('app.url') }}/public/upload/favicon-16x16.png">
<link rel="manifest" href="{{ config('app.url') }}/public/upload/site.webmanifest">
<link rel="mask-icon" href="{{ config('app.url') }}/public/upload/safari-pinned-tab.svg" color="#5bbad5">

<link rel="stylesheet" href="{{ config('app.url').'public/site_assets/intlTelInput/build/css/intlTelInput.css' }}">
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-VK73B9ZDZR"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-VK73B9ZDZR');
</script>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-59HPCR57');</script>
<!-- End Google Tag Manager -->
<meta name="facebook-domain-verification" content="u1ummx1ae411xxlif73boe4usnyuty" />
<style>
.sell .box-1{width:100% !important;}
.sell .box-1 .menu-item-box{padding:15px !important;}
.sell .dropdown-menu{min-width: 40% !important;right: 50% !important;}
a.menu-item.item_277, a.menu-item.item_276, a.menu-item.item_290, a.menu-item.item_302{pointer-events: none;}
#show_compair{bottom: 96px;}
#err_msg, #err_msg1, #err_msg2, #err_msg3{position: absolute;bottom: 93px;font-size: 13px;left: 8%;color: #8f0505;}
#download_broucher_frm #err_msg1, #download_broucher_frm #err_msg2, #download_broucher_frm #err_msg3{bottom:3px;font-size: 12px;}
.black-btn:visited{background: #000 !important;}
.chat-container{bottom: 96px;}
.mobile-navi{position: fixed;bottom: 0px;z-index: 9;background: #F9F9F9;}
@media only screen and (min-width:1200px) and (max-width: 992px){
	.align-items-center{-webkit-box-align: unset !important;-ms-flex-align: center !important;align-items: unset !important;}
	.mmt-0{margin-top:0 !important;}
	.img-responsive{width:100%;}
}

@media only screen and (max-width: 767px){
	#hide_compare, #hide_compare_proj{bottom: 0px; left: 5px;}
	.mpb-70{padding-bottom:70px;}
}
</style>
<script type="text/javascript">
(function() {
    window.sib = {
        equeue: [],
        client_key: "vmsuzq5wgqugecmazjovau4k"
    };
    /* OPTIONAL: email for identify request*/
    // window.sib.email_id = 'example@domain.com';
    window.sendinblue = {};
    for (var j = ['track', 'identify', 'trackLink', 'page'], i = 0; i < j.length; i++) {
    (function(k) {
        window.sendinblue[k] = function() {
            var arg = Array.prototype.slice.call(arguments);
            (window.sib[k] || function() {
                    var t = {};
                    t[k] = arg;
                    window.sib.equeue.push(t);
                })(arg[0], arg[1], arg[2], arg[3]);
            };
        })(j[i]);
    }
    var n = document.createElement("script"),
        i = document.getElementsByTagName("script")[0];
    n.type = "text/javascript", n.id = "sendinblue-js", n.async = !0, n.src = "https://sibautomation.com/sa.js?key=" + window.sib.client_key, i.parentNode.insertBefore(n, i), window.sendinblue.page();
})();
</script>
<!-- Zoho Start script -->
<script src="https://cdn-in.pagesense.io/js/acasa/0720cbc3deb4437f8c58aa429233df83.js"></script>
<!-- Zoho End script -->
</head>
<body class="bg @if(request()->segment('1')=='user') agent-details-page @endif @if(request()->segment('1')=='agents') agents-page @endif">
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-59HPCR57"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<!-- Zoho Start script -->
<script>window.$zoho=window.$zoho || {};$zoho.salesiq=$zoho.salesiq||{ready:function(){}}</script>
<script id="zsiqscript" src="https://salesiq.zohopublic.in/widget?wc=siqffbff2e53a66b73e9507c6c18bd8435a1f0f923d0cbf03e39843cd23cc7a5558" defer></script>
<!-- Zoho End script -->

@include("_particles.new_header")
<div class="mobile_after_nav_open">
@yield("content")
<?php $comp_item = session_property(); ?>
<div class="compaired-item" style="display:none;">
    <div class="row">
	<h2 class="text-left fs-18 lh-28 fw-600 c-black">Compare Properties
	<div class="pull-right close-icon" id="hide_compare" style="margin-left: 6px;">
		<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M13.5 4.5L4.5 13.5M4.5 4.5L13.5 13.5" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
		</svg>
	</div>
	<div class="pull-right close-icon" id="minz_property_compare">
		<svg width="16" height="2" viewBox="0 0 16 2" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M1 1H15" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
		</svg>
	</div>
	</h2>
        <div class="col-sm-10 pl-16 pr-0 m-hide" id="compare_quick">
        </div>
        <div class="col-sm-2 col-xs-12">
            <div class="mobile_btn_group">
                <a href="{{url('/compare')}}" class="btn bg-black text-white w-100">Compare (<span id="comp_count1">{{(!empty($comp_item))? count($comp_item) : 0}}</span>)</a>
                <button style="margin-top:12px;" data-type="compair_prod_property" id="clearall" class="btn btn-outline w-100">Clear selection</button>
            </div>
        </div>
    </div>
</div>
<?php $comp_item1 = session_project(); ?>
<div id="show_compair" style="{{(count($comp_item) > 0 || count($comp_item1) > 0)? '' : 'display:none'}}">
	<p class="m-0 pt-10 pb-10 pl-8 pr-8">
		<span class="bold fs-14 fw-600">Compare</span>
		<span class="pull-right" id="cancle_compare" style="margin-left:6px;cursor: pointer;">
			<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</span>
		<span class="pull-right" id="quick_compare_toggle" style="margin-left:6px;cursor: pointer;">
			<svg class="c_up" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" style="rotate:180deg; display:none;">
			<rect x="0.5" y="0.5" width="23" height="23" rx="11.5" fill="#F7F7F7"/>
			<path d="M8.66406 12.6667L11.9974 16L15.3307 12.6667M8.66406 8L11.9974 11.3333L15.3307 8" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			<rect x="0.5" y="0.5" width="23" height="23" rx="11.5" stroke="#E2E2E2"/>
			</svg>
			<svg class="c_down" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
			<rect x="0.5" y="0.5" width="23" height="23" rx="11.5" fill="#F7F7F7"/>
			<path d="M8.66406 12.6667L11.9974 16L15.3307 12.6667M8.66406 8L11.9974 11.3333L15.3307 8" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			<rect x="0.5" y="0.5" width="23" height="23" rx="11.5" stroke="#E2E2E2"/>
			</svg>
		</span>
		<span class="pull-right" id="view_quick_compared_property" style="display:none;cursor: pointer;">
			<svg width="24" height="18" viewBox="0 0 24 18" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M1 9C1 9 5 1 12 1C19 1 23 9 23 9C23 9 19 17 12 17C5 17 1 9 1 9Z" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			<path d="M12 12C13.6569 12 15 10.6569 15 9C15 7.34315 13.6569 6 12 6C10.3431 6 9 7.34315 9 9C9 10.6569 10.3431 12 12 12Z" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</span>
		<span class="pull-right" id="view_quick_compared_project" style="display:none;cursor: pointer;">
			<svg width="24" height="18" viewBox="0 0 24 18" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M1 9C1 9 5 1 12 1C19 1 23 9 23 9C23 9 19 17 12 17C5 17 1 9 1 9Z" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			<path d="M12 12C13.6569 12 15 10.6569 15 9C15 7.34315 13.6569 6 12 6C10.3431 6 9 7.34315 9 9C9 10.6569 10.3431 12 12 12Z" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</span>
		</p>
		<p class="m-0 click_hide qucik_com_broder">
			<a class="link fs-14 fw-400" href="{{url('/compare')}}">
				<span id="comp_count">{{(!empty($comp_item))? count($comp_item) : 0}}</span>
				<span> Properties in compare </span>
				<span class="pull-right" style="padding-left: 4px;">
					<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M0.75 6H11.25M11.25 6L6 0.75M11.25 6L6 11.25" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</span>
			</a>
		</p>
		<p class="m-0 click_hide qucik_com_broder">
			<a class="link fs-14 fw-400" href="{{url('/compare-projects')}}">
				<span id="compp_count1">{{(!empty($comp_item1))? count($comp_item1) : 0 }}</span>
				<span>Projects in compare </span>
				<span class="pull-right" style="padding-left: 4px;cursor: pointer;">
					<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M0.75 6H11.25M11.25 6L6 0.75M11.25 6L6 11.25" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</span>
			</a>
		</p>
</div>
<div class="compaired-proj" style="display:none;">
    <div class="row">
		<h2 class="text-left fs-18 lh-28 fw-600 c-black">Compare Project
		<div class="pull-right close-icon" id="hide_compare_proj" style="margin-left: 6px;cursor: pointer;">
			<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M13.5 4.5L4.5 13.5M4.5 4.5L13.5 13.5" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</div>
		<div class="pull-right close-icon" id="minz_project_compare" style="cursor: pointer;">
			<svg width="16" height="2" viewBox="0 0 16 2" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M1 1H15" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</div>
		</h2>
        <div class="col-sm-10 pl-16 pr-0 m-hide" id="compare_quick_proj">
        </div>
        <div class="col-sm-2 col-xs-12">
            <div class="mobile_btn_group">
                <a href="{{url('/compare-projects')}}" class="btn bg-black text-white w-100">Compare (<span id="compp_count">{{(!empty($comp_item1))? count($comp_item1) : 0}}</span>)</a>
                <button style="margin-top:12px;" data-type="compair_prod" id="clearall_proj" class="btn btn-outline w-100">Clear selection</button>
            </div>
        </div>
    </div>
</div>

<?php //if(!empty(Auth::user()->id)){ if(Auth::user()->id == 20){ ?>
<div class="chat_box m-hide" id="open_chat" style="cursor: pointer;"><svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
<rect width="44" height="44" rx="22" fill="#1F1F1F"/>
<path d="M11.5 32.5V13.8333C11.5 12.5447 12.5447 11.5 13.8333 11.5H30.1667C31.4553 11.5 32.5 12.5447 32.5 13.8333V25.5C32.5 26.7887 31.4553 27.8333 30.1667 27.8333H18.5C17.995 27.8324 17.5035 27.9962 17.1 28.3L11.5 32.5Z" fill="#F7F7F7"/>
</svg>
</div>

<div class="chat-box hidden" id="close_chat" style="cursor: pointer;">
	<svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
<rect width="44" height="44" rx="22" fill="#1F1F1F"/>
<path d="M29 15L15 29M15 15L29 29" stroke="#F7F7F7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

</div>
{!! Form::open(array('url'=>'chat_form', 'id'=>'chat_form','role'=>'form','enctype' => 'multipart/form-data')) !!}
	<div id="chat_container" class="chat-container hidden">
		<div class="bg-black w-100 title fs-18 text-white">
			<!--<div style="position: absolute;top: 11px;"><img width="45" height="45" style="border-radius: 100%;" src="{{ URL::asset('public/assets/online_member.webp') }}" /></div> -->
			Welcome to ACASA ! <img class="pull-right chat_menu" src="{{ URL::asset('public/assets/coolicon.png') }}" />
		</div>
		<ul class="dropdown-menu chat_menu_item">
			<li class="border-bottom"><a class="link c-black" onclick="restart_chat()">Restart</a></li>
			<li><a href="{{url('/contact-us')}}" class="link c-black" target="_blank">Contact Us</a></li>
		</ul>
		<div class="chat-content white-bg w-100" id="chat_content" style="display:block"></div>
		<div id="err_msg"></div>
		<div id="chat_before" style="display:none;float:left;position: absolute;bottom: 85px;"><p class="before" style="width:min-content">...</p></div>
		<div class="chat-text-box">
			<input type="text" name="chat-text" id="chat-input" placeholder="Type a message..." />
			<button type="submit" class="btn chat-submit"><img class="pull-right" src="{{ URL::asset('public/assets/chat-submit.png') }}" /></button>
		</div>
	</div>
	<input type="hidden" id="c_name" name="name" value="" />
	<input type="hidden" id="c_email" name="email" value="" />
	<input type="hidden" id="c_phone" name="phone" value="" />
	<input type="hidden" id="c_note" name="note" value="" />
	<input type="hidden" id="first_choose" value="" />
	<input type="hidden" id="chat_history" name="chat_history" value="" />
	<input type="hidden" id="chat_html" name="chat_html" value="" />
	<div id="c_history" style="display:none;"></div>
{!! Form::close() !!}
<?php //} }  ?>
@include("_particles.new_footer")
</div>
@if(Auth::check())
	<div class="modal fade" id="welcome_user" role="dialog">
		<div class="modal-dialog" id="download_dialog">
			<div class="modal-content">
				<div class="modal-header border-0">
				  <button type="button" class="close close_browsing" data-bs-dismiss="modal" aria-label="Close">&times;</button>
				  <div class="modal-title">Login</div>
				</div>
				<div class="modal-body">
					<div class="row p-0">
						<div class="col-12">
							<h4>
								<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M32 18C32 25.732 25.732 32 18 32C10.268 32 4 25.732 4 18C4 10.268 10.268 4 18 4C25.732 4 32 10.268 32 18Z" fill="#EEEEEE" stroke="#CBCBCB" stroke-width="2"/>
									<path d="M15.8702 23.3699C15.5702 23.3699 15.2852 23.2499 15.0752 23.0399L10.8302 18.7949C10.3952 18.3599 10.3952 17.6399 10.8302 17.2049C11.2652 16.7699 11.9852 16.7699 12.4202 17.2049L15.8702 20.6549L23.5802 12.9449C24.0152 12.5099 24.7352 12.5099 25.1702 12.9449C25.6052 13.3799 25.6052 14.0999 25.1702 14.5349L16.6652 23.0399C16.4552 23.2499 16.1702 23.3699 15.8702 23.3699Z" fill="#141414"/>
								</svg> Welcome back Mr. {{ (Auth::user()->full_name) ? Auth::user()->full_name : Auth::user()->name }}
							</h4>
							<p>We have saved your previous liked properties.</p>
						</div>
					</div>
				</div>
				<div class="modal-footer border-0">
					<button type="button" class="btn bg-black text-white pull-right pt-8 pb-8 close_browsing" 
					data-bs-dismiss="modal" aria-label="Close">Continue browsing</button>
				</div>
			</div>
		</div>
	</div>	
@endif
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<!-- Start Range Slider -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js" integrity="sha512-uto9mlQzrs59VwILcLiRYeLKPPbS/bT71da/OEBYEwcdNUk8jYIy+D176RYoop1Da+f9mvkYrmj5MCLZWEtQuA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script><!-- End Range Slider -->
<script src="{{ URL::asset('public/site_assets/intlTelInput/build/js/intlTelInput.js') }}" async defer></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" defer></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js" type="text/javascript" async defer></script>
<!-- Bootstrap core JavaScript-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.2.1/owl.carousel.min.js" defer></script>
<script type="text/javascript" src="{{ URL::asset('public/assets/js/jquery.touchSwipe.min.js') }}" async defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js" integrity="sha512-jNDtFf7qgU0eH/+Z42FG4fw3w7DM/9zbgNPe3wfJlCylVDTT3IgKW5r92Vy9IHa6U50vyMz5gRByIu4YIXFtaQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.js" integrity="sha512-FwqNPb8ENFXApJKNgRgYq5ok7VoOf5ImaOdzyF/xe/T5jdd/S0xq0CXBLDhpzaemxpQ61X3nLVln6KaczwhKgA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://accounts.google.com/gsi/client" async defer></script>
<script src="{{ URL::asset('public/assets/js/lazysizes.min.js') }}" async defer></script>
<script defer>
    $(function() {
        window.prettyPrint && prettyPrint()
        $(document).on('hover', '.yamm .dropdown-menu', function(e) {
          e.stopPropagation()
        })
		$(document).on('click', '#mob_item_buy', function(e) {
			$(this).parent().parent().removeClass('dropdown');
			$('.dropdown-menu').removeClass('show');
			$('.dropdown-menu').addClass('hide');
        })
        var selection = document.querySelector('#phone') !== null;
        if (selection) {
        var input = document.querySelector("#phone");
        window.intlTelInput(input, {
          initialCountry: "ae",
		  customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
				return "+971 501815580";
			  },
          utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}",
        });
        }
        var selection = document.querySelector('#phone1') !== null;
        if (selection) {
			var input = document.querySelector("#phone1");
			window.intlTelInput(input, {
			  initialCountry: "ae",
			  customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
				return "+971 501815580";
			  },
			  utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}",
			});
        }
		var selection = document.querySelector('#phone2') !== null;
        if (selection) {
			var input = document.querySelector("#phone2");
			window.intlTelInput(input, {
			  initialCountry: "ae",
			  customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
				return "+971 501815580";
			  },
			  utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}",
			});
        }
		var selection = document.querySelector('#phone3') !== null;
        if (selection) {
			var input = document.querySelector("#phone3");
			window.intlTelInput(input, {
			  initialCountry: "ae",
			  customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
				return "+971 501815580";
			  },
			  utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}",
			});
        }
    });
	function add_to_favorite(obj, property_id,user_id, type){
	    var action = '';
	    if ($(obj).hasClass("clicked")) {
	        action = 'remove';
	    }
		
        $.ajax({
            type:'POST',
            url:'{{ url('/')}}/add_to_favorite',
            data:{
               "property_id" : property_id,
               "user_id" : user_id,
               "type" : type,
               "action": action,
               "_token": "{!! csrf_token() !!}"
            },
            success:function(res) {
                var res = $.parseJSON(res);
				var property_id = res.property_id;
                if ($(obj).hasClass("clicked")) {
                    $(obj).removeClass('clicked');
                    $(obj).removeClass('fa-heart');
                    $(obj).addClass('fa-heart-o');
                }else{
                    $(obj).addClass('clicked');
                    $(obj).removeClass('fa-heart-o');
                    $(obj).addClass('fa-heart');
                }
				var count = (res.count + res.scount);
				
               $('#round_cart_count').html(count);
               $('#round_cart_count1').html(count);
            },
			error: function (error) {
				console.log(error);
			}
        });
    }
    function add_to_compair(pid, type){
        if($('#pro_'+pid).prop('checked')==true){ 
            $.ajax({
               type:'POST',
               url:'{{ url('/')}}/add_to_compair',
               data:{
                   "property_id" : pid,
                   "type" : type,
                   "_token": "{!! csrf_token() !!}"
                   },
               success:function(res) {
                    var res = $.parseJSON(res);
                    $('#compare_quick_proj').html(res.html);
                    var comp_count = res.comp_count;
                    if(comp_count > 0){
                        $('.compaired-proj').show();
						$('#show_compair').hide();
                    }
                    $('#compp_count').html(res.comp_count);
                    $('#compp_count1').html(res.comp_count);
                    $('.loop3').owlCarousel('refresh');
               },
                error: function (error) {
                    console.log(error);
                }
        });
        }else{
            $.ajax({
               type:'POST',
               url:'{{ url('/')}}/remove_compair_item',
               data:{
                   "property_id" : pid,
                   "type" : 'compair_prod',
                   "_token": "{!! csrf_token() !!}"
                   },
               success:function(res) {
                    $('#quick_compaire_'+pid).parent().remove();
					$('#compp_count').html(res);
					$('#compp_count1').html(res);
               },
                error: function (error) {
                    console.log(error);
                }
            });
        }
    }
    function add_to_compair_property(pid, type){
        if($('#pro_'+pid).prop('checked')==true){
            $.ajax({
               type:'POST',
               url:'{{ url('/')}}/add_to_compair_property',
               data:{
                   "property_id" : pid,
                   "type" : type,
                   "_token": "{!! csrf_token() !!}"
                   },
               success:function(res) {
                    var res = $.parseJSON(res);
                    $('#compare_quick').html(res.html);
                    var comp_count = res.comp_count;
                    if(comp_count > 0){
                        $('.compaired-item').show();
						$('#show_compair').hide();
                    }
                    $('#comp_count').html(comp_count);
                    $('#comp_count1').html(comp_count);
                    $('.loop3').owlCarousel('refresh');
               },
                error: function (error) {
                    console.log(error);
                }
        });
        }else{
            $.ajax({
               type:'POST',
               url:'{{ url('/')}}/remove_compair_item',
               data:{
                   "property_id" : pid,
                   "type" : 'compair_prod_property',
                   "_token": "{!! csrf_token() !!}"
                   },
               success:function(res) {
					$('#comp_count').html(res);
					$('#comp_count1').html(res);
                    $('#quick_compaire_'+pid).parent().remove();
               },
                error: function (error) {
                    console.log(error);
                }
            });
        }
    }
    $(document.body).on('click', '#download_broucher_frm_submit_btn' ,function(event){
        var property_id = $('#bro_property_id').val();
        var type        = $('#bro_type').val();
        var name        = $('#bro_name').val();
        var email       = $('#bro_email').val();
        var phone       = $('#bro_phone').val();
        var message     = $('#bro_message').val();
        var agent_id    = $('#bro_agent_id').val();
        var item_type    = $('#bro_item_type').val();
		var specialChars = "<>@!#$%^&*()_+[]{}?:;|'\"\\,./~`-=";
		var check = function(string){
			for(i = 0; i < specialChars.length;i++){
				if(string.indexOf(specialChars[i]) > -1){
					return true
				}
			}
			return false;
		}
		
		if (check(name) == false) {
			$('#err_msg3').html("");
		}else{
			$('#err_msg3').html("Invalid Name.");
			return false; 
		}
		var emailRegex = /^([a-zA-Z0-9_\.\+\-])+\@(([a-zA-z0-9\-])+\.)+([a-zA-Z0-9]{2,4})$/;
		if (emailRegex.test(email)){
			$("#err_msg1").html(''); 
		}else{
			$("#err_msg1").html('invalid email.');
			return false;
		}
		var phoneRegex = /^[\(\)\.\- ]{0,}[0-9]{3}[\(\)\.\- ]{0,}[0-9]{3}[\(\)\.\- ]{0,}[0-9]{4}[\(\)\.\- ]{0,}$/;
		var phoneRegex1 = /^(((\+44\s?\d{4}|\(?0\d{4}\)?)\s?\d{3}\s?\d{3})|((\+44\s?\d{3}|\(?0\d{3}\)?)\s?\d{3}\s?\d{4})|((\+44\s?\d{2}|\(?0\d{2}\)?)\s?\d{4}\s?\d{4}))(\s?\#(\d{4}|\d{3}))?$/;
		var phoneRegex2 = /^(?:\+?61|0)[2-478](?:[ -]?[0-9]){8}$/;
		var phoneRegex3 = /^(0|91)?[6-9][0-9]{9}$/;
		var phoneRegex4 = /^\-?\d+(\.\d{1,2})?$/;
		if(phone == '0000000' || phone == '00000000' || phone == '000000000' || phone == '0000000000'){
			setTimeout(function(){ $("#err_msg").html('invalid Phone.');  }, 5000);
			return false;
		}else if(phoneRegex.test(phone) || phoneRegex1.test(phone) || phoneRegex2.test(phone) || phoneRegex3.test(phone) || phoneRegex4.test(phone)){
			$("#err_msg2").html(''); 
		}else{
			setTimeout(function(){ $("#err_msg2").html('Please Enter valid Phone.'); return false; }, 5000);
		}
        $.ajax({
            type:'POST',
            url:'{{ url('/')}}/agentscontact',
            data:{
               "property_id" : property_id,
               "agent_id" : agent_id,
               "item_type" : item_type,
               "type" : type,
               "name" : name,
               "email" : email,
               "phone" : phone,
               "message" : message,
               "_token": "{!! csrf_token() !!}"
            },
            beforeSend: function(){
               $("#d_spinn").show();
            },
            success:function(res){
				$("#d_spinn").hide();
                if(res == 1){
                    var html ='<div class="row p-0"><div class="col-10"><h4>Our team has shared <br />the Borchure on mail </h4><p>Check your e-mail to download the borchure</p></div></div>';
                    $('#download_info').html(html);
					$('#download_broucher_frm')[0].reset();
                }else{
                     $('#download_info').html('<div class="alert alert-info"><strong>Sorry !</strong>Something Went wrong please try again latter.</div>');
                }
				$("#download_broucher").modal('show');
           },
			error: function (error) {
				console.log(error);
			}
        });
        event.preventDefault();
    });
    $(document.body).on('click', '.icon_del_compaire' ,function(event){
        var pid = $(this).attr('data-id');
        var type = $(this).attr('data-type');
        var pp = $(this).parent('.property-box');
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/remove_compair_item',
               data:{
                   "property_id" : pid,
                   "type" : type,
                   "_token": "{!! csrf_token() !!}"
                   },
               success:function(res) {
                    $('#quick_compaire_'+pid).parent().remove();
               },
                error: function (error) {
                    console.log(error);
                }
        });
    });
    $(document.body).on('click', '#clearall' ,function(event){
		$(".property-item input:checkbox, .card_mobile input:checkbox").prop("checked", false);
        var type = $(this).attr('data-type');
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/remove_compair_item',
               data:{
                   "type" : type,
                   "clear":1,
                   "_token": "{!! csrf_token() !!}"
                   },
               success:function(res) {
                    $('.loop3').remove();
					$('#comp_count').html(0);
					$('#comp_count1').html(0);
               },
                error: function (error) {
                    console.log(error);
                }
        });
    });
    $(document.body).on('click', '#clearall_proj' ,function(event){
        var type = $(this).attr('data-type');
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/remove_compair_item',
               data:{
                   "type" : type,
                   "clear":1,
                   "_token": "{!! csrf_token() !!}"
                   },
               success:function(res) {
					$("input.form-check-input").prop( "checked", false );
                    $('.loop3').remove();
					$('#compp_count').html(0);
					$('#compp_count1').html(0);
               },
                error: function (error) {
                    console.log(error);
                }
        });
    });
    $(document).ready(function (){
        $('#short_by').on('change', function() {
            this.form.submit();
        });
        $('.read_more_info').on('click', function(){
            if ($(this).hasClass("show")) {
                $('.more_info_toggle').hide(500);
                $(this).removeClass('show');
                $(this).html('Read More');
            }else{
                $('.more_info_toggle').show(500);
                $('.more_info_toggle').css('display', 'contents');
                $(this).addClass('show');
                $(this).html('Read Less');
            }
        });
		<?php 
		$first_login = (!empty(Auth::user()->first_login))? Auth::user()->first_login : '';
		$userid = (!empty(Auth::user()->id))? Auth::user()->id : '';
		if(!empty($userid)){
		if($first_login =='' || $first_login == 1){ ?>
		$("#welcome_user").modal('show');
		<?php } ?>
		$('.close_browsing').on('click', function(){
			$.ajax({
               type:'POST',
               url:'{{ url('/')}}/close_welcome',
               data:{
                   "id" : {{$userid}},
                   "first_login" : 2,
                   "_token": "{!! csrf_token() !!}"
                   },
               success:function(res) {
				   console.log(res);
               },
                error: function (error) {
                    console.log(error);
                }
			});
		});
		<?php } ?>
	});
    
	function handleCredentialResponse(response) {
     // decodeJwtResponse() is a custom function defined by you
     // to decode the credential response.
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
    
	$(document).ready(function () {
      var owl = $('.loop3');
      owl.owlCarousel({
        center: false,
        nav: true,
        items: 3.5,
        loop: false,
        margin: 10,
        responsive: {
          0: {
            items: 1.2,
            nav: true,
			mouseDrag:true,
			touchDrag:true
          },
          600: {
            items: 3.5,
            nav: true,
			mouseDrag:true,
			touchDrag:true
          }
        },
        URLhashListener: false,
        autoplayHoverPause: true
      });
      $('#hide_compare, #minz_property_compare').on('click', function(){
          $('.compaired-item').hide();
          //var comp_count = $('#comp_count').html();
          //if(comp_count > 0){
          $('#show_compair').show();
          $('#view_quick_compared_property').show();
          //}
      });
	  $('#view_quick_compared_property').on('click', function(){
          $('.compaired-item').show();
          $('#show_compair').hide();
      });

      var comp_count = $('#comp_count').html();
	  var comp_count1 = $('#compp_count').html();
      if(comp_count == 0 && comp_count1 == 0){
          $('#show_compair').hide();
      }
      //for project
      $('#hide_compare_proj, #minz_project_compare').on('click', function(){
          $('.compaired-proj').hide();
          var comp_count = $('#compp_count').html();
		  $('#show_compair').show();
		  $('#view_quick_compared_project').show();
          if(comp_count > 0){
            $('#show_compair_proj').show();
          }
      });
	  //
	  $('#view_quick_compared_project').on('click', function(){
          $('.compaired-proj').show();
          $('#show_compair').hide();
      });
      //
       var comp_count = $('#compp_count').html();
      if(comp_count == 0){
          $('#show_compair_proj').hide();
      }
	  
	  $('#quick_compare_toggle').on('click', function(){
		$('.click_hide').toggleClass('hidden');
		if($('.click_hide').hasClass("hidden")){
			$('.c_down').hide();
			$('.c_up').show();
		}else{
			$('.c_down').show();
			$('.c_up').hide();
		}
	  });
      
    });
    jQuery(function($){
    $('#close_nav').on('click', function(){
        $('#navbar-collapse-1').removeClass('show');
        //$('#open_nav').show();
        $('#close_nav').hide();
		//$('.mobile_after_nav_open').show();
		//$('body, html').removeClass('bg-white');
    });
    $('#open_nav').on('click', function(){
        $('#navbar-collapse-1').addClass('show');
        //$('#open_nav').hide();
        $('#close_nav').show(); 
		$('#close_search_nav').hide();
		$('#search_nav').show();
		$('#search_box').addClass('m-hide');
		//$('.mobile_after_nav_open').hide();
		//$('body, html').addClass('bg-white');
    });
    $('#search_nav').on('click', function(){
		$('#close_nav').trigger('click');
        $('#close_search_nav').show();
        $('#search_nav').hide();
        $('#search_box').removeClass('m-hide');
		//
		$('.mobile_after_nav_open').hide();
		$('body, html').addClass('bg-white');
    });
    $('#close_search_nav').on('click', function(){
        $('#search_nav').show();
        $('#close_search_nav').hide();
        $('#search_box').addClass('m-hide');
		//
		$('.mobile_after_nav_open').show();
		$('body, html').removeClass('bg-white');
    });
	
	$("img, .section, .section1, .section2, .section3, .section5, .section6-2, .blog-subscribe, .crop").lazyload({
		effect : "fadeIn"
	});
	
    });
    $(document.body).on('#navbar-collapse-1 .navbar-nav .dropdown' ,function(event){
	    var th = $(this).attr('id');
		
		if ($('#'+ th + ' .dropdown-menu').hasClass("show")) {
			$('#'+ th + ' .dropdown-menu').removeClass('show');
			$('#'+ th + ' .dropdown-menu').addClass('hidden');
			$('#'+ th +' .nav-link i').removeClass('fa-angle-up');
			$('#'+ th +' .nav-link i').addClass('fa-angle-down');
		}else{
			$('#'+ th + ' .dropdown-menu').removeClass('hidden');
			$('#'+ th + ' .dropdown-menu').addClass('show');
			$('#'+ th +' .nav-link i').removeClass('fa-angle-down');
			$('#'+ th +' .nav-link i').addClass('fa-angle-up');
		}
	});
	$(document).ready(function(){
		$('#open_chat,#open_chat_m').trigger('click');
	    $('#open_chat,#open_chat_m').on('click', function(){
	        $(this).addClass('hidden');
			$('#open_chat_m').removeClass('hidden');
	        $('#close_chat').removeClass('hidden');
	        $('#chat_container').removeClass('hidden');
			var chat_content = $('#chat_content').html();
			if(chat_content.length <= 1){
				var timer,timer1,timer2;
				/*
				timer = setTimeout(function(){
					chat_question(1);
					clearTimeout(timer);
				}, 1000);
				*/
				timer1 = setTimeout(function(){
					chat_question(2);
					clearTimeout(timer1);
				}, 2000);
				
				timer2 = setTimeout(function(){
					chat_answer(2);
					clearTimeout(timer2);
				}, 3000);
				$('#c_history').append('q:2,a:2');
			}
	    });
	    $('#close_chat').on('click', function(){
	        $(this).addClass('hidden');
	        $('#chat_container').addClass('hidden');
			$('#open_chat').removeClass('hidden');
	    });
		// Press Enter On text area
		$('#chat-input').keypress(function (e){
			var attr = $('#chat-input').attr('data-attr');
			var c_input = $(this).val();
			if(attr == 'name'){
				var specialChars = "<>0123456789@!#$%^&*()_+[]{}?:;|'\"\\,./~`-="
				var check = function(string){
					for(i = 0; i < specialChars.length;i++){
						if(string.indexOf(specialChars[i]) > -1){
							return true
						}
					}
					return false;
				}
				if (check(c_input) == false) {
					$('#err_msg').html("");
				}else{
					$('#err_msg').html("Invalid Name.");
					return false; 
				}
			}else{
				var key = e.which;
				if(key == 13){
					$('.chat-submit').click();
					return false; 
				}
			}
		});
		$('.chat_menu').on('click', function(){
			$('.chat_menu_item').toggleClass('show');
		});
	});
	$(document.body).on('click', '.chat-submit' ,function(e){
		var timer,timer1,timer2;
		var attr = $('#chat-input').attr('data-attr');
		var input = $('#chat-input').val();
		//
		if(attr == 'email'){
				var emailRegex = /^([a-zA-Z0-9_\.\+\-])+\@(([a-zA-z0-9\-])+\.)+([a-zA-Z0-9]{2,4})$/;
				if (emailRegex.test(input)){
					$("#err_msg").html(''); 
				}else{
					$("#err_msg").html('invalid email.');
					return false;
				}
		}else if(attr == 'phone'){
			var c_phone = $('#c_phone').val();
			if(c_phone ==''){
				var phoneRegex = /^[\(\)\.\- ]{0,}[0-9]{3}[\(\)\.\- ]{0,}[0-9]{3}[\(\)\.\- ]{0,}[0-9]{4}[\(\)\.\- ]{0,}$/;
				var phoneRegex1 = /^(((\+44\s?\d{4}|\(?0\d{4}\)?)\s?\d{3}\s?\d{3})|((\+44\s?\d{3}|\(?0\d{3}\)?)\s?\d{3}\s?\d{4})|((\+44\s?\d{2}|\(?0\d{2}\)?)\s?\d{4}\s?\d{4}))(\s?\#(\d{4}|\d{3}))?$/;
				var phoneRegex2 = /^(?:\+?61|0)[2-478](?:[ -]?[0-9]){8}$/;
				var phoneRegex3 = /^(0|91)?[6-9][0-9]{9}$/;
				var phoneRegex4 = /^\+(?:[0-9] ?){6,14}[0-9]$/;
				if(input == '0000000' || input == '00000000' || input == '000000000' || input == '0000000000'){
					setTimeout(function(){ $("#err_msg").html('invalid Phone.');  }, 5000);
					return false;
				}else if(phoneRegex.test(input) || phoneRegex1.test(input) || phoneRegex2.test(input) || phoneRegex3.test(input) || phoneRegex4.test(input)){
					$("#err_msg").html(''); 
				}else{
					setTimeout(function(){ $("#err_msg").html('Please Enter valid Phone.'); }, 5000);
					return false;
				}
			}
		}
		//
		// stop chat 
		var attr1 = $('#chat-input').attr('data-status');
		var choose_num = $('#first_choose').val();
		if(input !=''){
			$('#chat_content').append('<p class="user">'+input+'</p><div class="clearfix"></div>');
			$('#chat-input').val('');
			if(attr1 == 'stop'){
				$('#c_email').val(input);
				timer = setTimeout(function(){
					chat_question(14);
					clearTimeout(timer);
				}, 1000);
			}
			var attr = $('#chat-input').attr('data-attr');
			if (typeof attr !== 'undefined' && attr !== false) {
				if(attr == 'name' && attr1 !='stop'){
					$('#c_name').val(input);
					timer = setTimeout(function(){
						chat_question(14);
						clearTimeout(timer);
					}, 1000);
					timer1 = setTimeout(function(){
					chat_question(15);
					clearTimeout(timer1);
					}, 2000);
					$('#chat-input').attr('data-attr', 'email');
					$('#chat-input').focus();
				}
				
				if(attr == 'email' && attr1 !='stop'){
					$('#c_email').val(input);
					timer = setTimeout(function(){
						chat_question(16);
						clearTimeout(timer);
					}, 1000);
					$('#chat-input').attr('data-attr', 'phone');
					$('#chat-input').focus();
				}
				if(attr == 'note'){
					timer = setTimeout(function(){
							$('#c_note').val(input);
							clearTimeout(timer);
					}, 1000);
					timer1 = setTimeout(function(){
							chat_question(59);
							$('#first_choose').val(0);
							return false;
							clearTimeout(timer1);
					}, 2000);
					
				}
				if(attr == 'phone'){
					$('#c_phone').val(input);
					$('#chat-input').attr('data-attr', 'attachment');
					if(choose_num == 6 || choose_num == 2){
						timer = setTimeout(function(){
							chat_question(49);
							clearTimeout(timer);
						}, 1000);
						$('#chat-input').attr('data-attr', 'note');
						$('#chat-input').focus();
					}else if(choose_num == 5){
						timer = setTimeout(function(){
							chat_question(57);
							clearTimeout(timer);
						}, 1000);
						timer1 = setTimeout(function(){
							$('#chat-input').attr('data-attr', 'note');
							$('#chat-input').focus();
							clearTimeout(timer1);
						}, 2000);
					}else if(choose_num == 3){
						timer = setTimeout(function(){
							chat_question(51);
							clearTimeout(timer);
						}, 1000);
						timer1 = setTimeout(function(){
							chat_answer(51);
							clearTimeout(timer1);
						}, 2000);
					}else if(choose_num == 4){
						timer = setTimeout(function(){
							chat_question(20);
							clearTimeout(timer);
						}, 1000);
						timer1 = setTimeout(function(){
							chat_answer('resume');
							clearTimeout(timer1);
						}, 2000);
					}else{
						if(attr1 !='stop'){
							timer = setTimeout(function(){
								chat_question(58);
								clearTimeout(timer);
							}, 1000);
							timer1 = setTimeout(function(){
								$('#chat-input').attr('data-attr', 'note');
								$('#chat-input').focus();
								clearTimeout(timer1);
							}, 2000);
						}
					}
				}
			}else{
				timer1 = setTimeout(function(){
					chat_question(28);
					clearTimeout(timer1);
				}, 1000);
				
				timer2 = setTimeout(function(){
					chat_question(15);
					clearTimeout(timer2);
				}, 2000);
				$('#chat-input').attr('data-attr', 'email');
				$('#chat-input').focus();
			}
		}
		var formData = new FormData('#chat_form');
		$('#chat_html').val($('#chat_content').html());
		$.ajax({
			type:'POST',
			url:'{{ url('/chat_form')}}',
			data:formData,
			processData: false,
			contentType: false,
			success:function(res){
				console.log(res);
			},
			error: function (error) {
				console.log(error);
			}
		});
	});
	$(document.body).on('submit', '#chat_form' ,function(e){
		var history = $('#c_history').html();
		$('#chat_history').val(history);
		$('#chat_html').val($('#chat_content').html());
		e.preventDefault();
		var formData = new FormData(this);
		$.ajax({
			type:'POST',
			url:'{{ url('/chat_form')}}',
			data:formData,
			processData: false,
			contentType: false,
			beforeSend: function(){
			   $("#chat_before").css("display", "block");
			},
		   success:function(res){
			   $("#chat_before").css("display", "none");
			   if(res != ''){
				$('#chat_content').append('<p class="system">'+res+'</p><div class="clearfix"></div>');
			   }
			   $('#chat_content').scrollTop($('#chat_content').get(0).scrollHeight);
		   },
			error: function (error) {
				//alert(error);
			}
		});
	});
	
	$(document.body).on('change', 'input:radio[type="radio"]' ,function(event){
		var id=$(this).val();
		var timer,timer1,timer2,timer3;
		if(id == 2){
			timer = setTimeout(function(){
				chat_question(1);
				clearTimeout(timer);
			}, 1000);
			timer1 = setTimeout(function(){
				chat_question(50);
				clearTimeout(timer1);
			}, 2000);
			timer2 = setTimeout(function(){
				chat_question(30);
				clearTimeout(timer2);
			}, 3000);
			timer3 = setTimeout(function(){
				chat_answer(6);
				clearTimeout(timer3);
			}, 4000);
			$('#first_choose').val(2);
		}
		if(id == 4){
			timer = setTimeout(function(){
				chat_question(4);
				clearTimeout(timer);
			}, 1000);
			timer1 = setTimeout(function(){
				chat_question(5);
				clearTimeout(timer1);
			}, 2000);
			timer2 = setTimeout(function(){
				chat_answer(5);
				clearTimeout(timer2);
			}, 3000);
		}
		if(id == 6){
			timer = setTimeout(function(){
				chat_question(6);
				clearTimeout(timer);
			}, 1000);
			timer2 = setTimeout(function(){
				chat_answer(6);
				clearTimeout(timer2);
			}, 2000);
			$('#first_choose').val(6);
		}
		if(id == 7){
			timer = setTimeout(function(){
				if($('#first_choose').val() == 2){
					chat_question(23);
				}else{
					chat_question(7);	
				}
				clearTimeout(timer);
			}, 1000);
			timer1 = setTimeout(function(){
				chat_answer(7);
				clearTimeout(timer1);
			}, 2000);
		}
		if(id == 8){
			timer = setTimeout(function(){
				chat_question(8);
				clearTimeout(timer);
			}, 1000);
			timer1 = setTimeout(function(){
				chat_answer(8);
				clearTimeout(timer1);
			}, 2000);
		}
		if(id == 9){
			timer = setTimeout(function(){
				chat_question(9);
				clearTimeout(timer);
			}, 1000);
			timer1 = setTimeout(function(){
				chat_answer(9);
				clearTimeout(timer1);
			}, 2000);
		}
		if(id == 10){
			timer = setTimeout(function(){
				if($('#first_choose').val() == 2){
					chat_question(26);
				}else{
					chat_question(10);
				}
				clearTimeout(timer);
			}, 1000);
			timer1 = setTimeout(function(){
				chat_answer(10);
				clearTimeout(timer1);
			}, 2000);
		}
		if(id == 11){
			if($('#first_choose').val() == 2){
				timer = setTimeout(function(){
					chat_question(12);
					clearTimeout(timer);
				}, 1000);
				timer1 = setTimeout(function(){
					chat_question(27);
					clearTimeout(timer1);
				}, 2000);
				$('#chat-input').focus();
				$('#chat-input').attr('data-attr', 'name');
			}else if($('#first_choose').val() == 5){
				timer = setTimeout(function(){
					chat_question(56);
					clearTimeout(timer);
				}, 1000);
				timer1 = setTimeout(function(){
					chat_question(13);
					clearTimeout(timer1);
				}, 2000);
				timer2 = setTimeout(function(){
					$('#chat-input').focus();
					$('#chat-input').attr('data-attr', 'name');
					clearTimeout(timer2);
				}, 3000);
			}else{
				timer = setTimeout(function(){
					chat_question(11);
					clearTimeout(timer);
				}, 1000);
				timer1 = setTimeout(function(){
					chat_answer(11);
					clearTimeout(timer1);
				}, 2000);
			}
		}
		if(id == 12){
			timer = setTimeout(function(){
				chat_question(12);
				clearTimeout(timer);
			}, 1000);
			timer1 = setTimeout(function(){
				chat_question(27);
				clearTimeout(timer1);
			}, 2000);
			$('#chat-input').focus();
			$('#chat-input').attr('data-attr', 'name');
		}
		if(id == 13){
			timer = setTimeout(function(){
				chat_question(13);
				clearTimeout(timer);
			}, 1000);
			$('#chat-input').focus();
			$('#chat-input').attr('data-attr', 'name');
			$('#first_choose').val(4);
		}
		if(id == 17){
			timer = setTimeout(function(){
				chat_question(17);
				clearTimeout(timer);
			}, 1000);
			timer1 = setTimeout(function(){
				chat_question(18);
				clearTimeout(timer1);
			}, 2000);
			timer2 = setTimeout(function(){
				chat_answer(18);
				clearTimeout(timer2);
			}, 3000);
			$('#first_choose').val(3);
		}
		if(id == 19){
			timer = setTimeout(function(){
				chat_question(19);
				clearTimeout(timer);
			}, 1000);
			timer1 = setTimeout(function(){
				chat_answer(19);
				clearTimeout(timer1);
			}, 2000);
		}
		if(id == 20){
			if($('#first_choose').val() == 3){
				timer = setTimeout(function(){
					chat_question(12);
					clearTimeout(timer);
				}, 1000);
				timer1 = setTimeout(function(){
					chat_question(13);
					clearTimeout(timer1);
				}, 2000);
				timer2 = setTimeout(function(){
					$('#chat-input').focus();
					$('#chat-input').attr('data-attr', 'name');
					clearTimeout(timer2);
				}, 3000);
			}else{
				timer = setTimeout(function(){
					chat_question(55);
					clearTimeout(timer);
				}, 1000);
				timer1 = setTimeout(function(){
					chat_answer(53);
					clearTimeout(timer1);
				}, 2000);
				$('#first_choose').val(4);
			}
		}
		if(id == 21){
			timer = setTimeout(function(){
				chat_question(24);
				clearTimeout(timer);
			}, 1000);
			timer1 = setTimeout(function(){
				chat_answer(56);
				clearTimeout(timer1);
			}, 2000);
			$('#first_choose').val(5);
		}
		if(id == 22){
			timer1 = setTimeout(function(){
				chat_question(22);
				clearTimeout(timer1);
			}, 1000);
			timer2 = setTimeout(function(){
				chat_answer(22);
				clearTimeout(timer2);
			}, 3000);
		}
		if(id == 23){
			timer1 = setTimeout(function(){
				chat_question(23);
				clearTimeout(timer1);
			}, 1000);
			timer2 = setTimeout(function(){
				chat_answer(23);
				clearTimeout(timer2);
			}, 3000);
		}
		if(id == 24){
			timer1 = setTimeout(function(){
				chat_question(24);
				clearTimeout(timer1);
			}, 1000);
			timer2 = setTimeout(function(){
				chat_answer(24);
				clearTimeout(timer2);
			}, 3000);
		}
		if(id == 25){
			timer1 = setTimeout(function(){
				chat_question(25);
				clearTimeout(timer1);
			}, 1000);
			timer2 = setTimeout(function(){
				chat_answer(25);
				clearTimeout(timer2);
			}, 3000);
		}
		if(id == 26){
			timer1 = setTimeout(function(){
				chat_question(26);
				clearTimeout(timer1);
			}, 1000);
			timer2 = setTimeout(function(){
				chat_answer(26);
				clearTimeout(timer2);
			}, 3000);
		}
		if(id == 27){
			timer1 = setTimeout(function(){
				chat_question(27);
				clearTimeout(timer1);
			}, 1000);
			$('#chat-input').focus();
			$('#chat-input').attr('data-attr', 'name');
		}
		if(id == 48){
			timer = setTimeout(function(){
				if($('#first_choose').val() == 2){
					chat_question(24);
				}else{
					chat_question(48);
				}
				clearTimeout(timer);
			}, 1000);
			timer1 = setTimeout(function(){
				if($('#first_choose').val() == 2){
					chat_answer(50);
				}else{
					chat_answer(48);
				}
				clearTimeout(timer1);
			}, 2000);
		}
		if(id == 52){
			timer = setTimeout(function(){
				chat_answer('resume');
				clearTimeout(timer);
			}, 1000);
		}
		if(id == 53){
			timer = setTimeout(function(){
				chat_answer(52);
				clearTimeout(timer);
			}, 1000);
		}
		if(id == 54){
			timer = setTimeout(function(){
				chat_question(54);
				clearTimeout(timer);
			}, 1000);
			
			$('#chat-input').focus();
			$('#chat-input').attr('data-attr', 'note');
		}
	});

	function restart_chat(){
		$('#chat_content').html('');
		$('#c_history').html('');
		$('#open_chat,#open_chat_m').trigger('click');
		$('.chat_menu').trigger('click');
	}
	function chat_question(id){
		$('#c_history').append('q:'+id+',');
		$.ajax({
		   type:'POST',
		   url:'{{ url('/')}}/chat_question',
		   data:{
			   "id" : id,
			   "_token": "{!! csrf_token() !!}"
			   },
			beforeSend: function(){
               $("#chat_before").css("display", "block");
            },
			timeout: 10000,
		   success:function(res){
			   $("#chat_before").css("display", "none");
			   var cimg = '';
			   if(id == 2){
				//cimg = '<div class="w-100 text-center"><img width="80" height="80" style="border-radius: 100%;" src="{{ URL::asset('public/assets/online_member.webp') }}" /></div>';
			   }
			   $('#chat_content').append(cimg + '<p class="system">'+res+'</p><div class="clearfix"></div>');
			   $('#chat_content').scrollTop($('#chat_content').get(0).scrollHeight);
		   },
			error: function (error) {
				//alert(error);
			}
		});
	}
	function chat_answer(id){
		$('#c_history').append('a:'+id+',');
		$.ajax({
		   type:'POST',
		   url:'{{ url('/')}}/chat_answer',
			data:{
			   "id" : id,
			   "_token": "{!! csrf_token() !!}"
			},
			beforeSend: function(){
               $("#chat_before").css("display", "block");
            },
			timeout: 10000,
			success:function(res){
			   $("#chat_before").css("display", "none");
			   $('#chat_content').append(res);
			   $('#chat_content').scrollTop($('#chat_content').get(0).scrollHeight);
			},
			error: function (error){
				console.log(error);
			}
		});
	}
	@if(Session::has('flash_message_subscribe') || Session::has('error_flash_message'))
		$(document).ready(function () {
			$('#on_success').trigger('click');
		});
	@endif
</script>
<script defer>
function handleCredentialResponse(response) {
     // decodeJwtResponse() is a custom function defined by you
     // to decode the credential response.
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
	/*
	$(document).on('mouseenter', '.property-item', function () {
	  $(this).siblings().children('.hover-show').toggleClass('show');
	}).on('mouseleave', '.property-item', function () {
	   $(this).siblings().children('.hover-show').toggleClass('show');
	});
	*/
	$(document).on('mouseenter', '.project-item', function () {
	  $(this).siblings().children('.hover-show').toggleClass('show');
	}).on('mouseleave', '.project-item', function () {
	   $(this).siblings().children('.hover-show').toggleClass('show');
	});
	/*
    jQuery("body").prepend('<div class="pre_loader"></div>');
    jQuery(document).ready(function() {
        jQuery(".pre_loader").delay(2000).fadeOut(1000);
		jQuery('.body-wrapper').delay(2000).show();
    });
	*/
    jQuery(document).ready(function() {	
	$(document).on('click', '#cancle_compare', function () {
			$('#show_compair').hide();
		});
	});
</script>
<script>
$(function() {		
	$("#first_name, #last_name, #name_focus,#name_focus2, #name_focus3, #bro_name, #f_name, #l_name").keypress(function(e) {
		var inputValue = e.charCode;
        if(!(inputValue >= 65 && inputValue <= 120) && (inputValue != 32 && inputValue != 0)){
            e.preventDefault();
        }
	});
	if (window.matchMedia('(max-width: 768px)').matches){
			var oldUrl = $('a.whatsapplink').attr("href");
			var newUrl = oldUrl.replace("https://web", "https://api"); // Create
			$('a.whatsapp_link').attr("href", newUrl);
	}
});
</script>
<script>
// Update the browser history when products are selected
function updateHistory(selectedProducts) {
  const state = { selectedProducts: selectedProducts };
  const title = "Product Comparison";
  const url = "/compare";

  history.pushState(state, title, url);
}

// Detect back button press and update state accordingly
window.addEventListener("popstate", function (event) {
  // Retrieve the state from the server or update as needed
  const currentState = event.state;
  // Update the UI based on the current state
  updateComparisonUI(currentState.selectedProducts);
});
</script>
<!-- Zoho Code -->
<script>
        function getNameFromEmail(email) {
            return email.split('@')[0].replace(/[\.\_\-]/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
        }

        $('#Email').on('input', function() {
            let email = $(this).val();
            $('#Last_Name').val(getNameFromEmail(email));
        });
        //
        function validateEmail(){
            var form = document.forms['newslaterfrmname'];
            var emailFld = form.querySelectorAll('[ftype=email]');
            var i;
            for (i = 0; i < emailFld.length; i++){
                var emailVal = emailFld[i].value;
                if((emailVal.replace(/^\s+|\s+$/g, '')).length!=0 ){
                    var atpos=emailVal.indexOf('@');
                    var dotpos=emailVal.lastIndexOf('.');
                    if (atpos<1 || dotpos<atpos+2 || dotpos+2>=emailVal.length){
                        alert('Please enter a valid email address. ');
                        emailFld[i].focus();
                        return false;
                    }
                }
            }
            return true;
        }

        function checkMandatory() {
          trackVisitorNewslater();
          if(!validateEmail()){return false;}
          document.querySelector('.newslaterfrm .formsubmit').setAttribute('disabled', true);
        return true;
      }
  
   $(document).ready(function () {
      $('#newslaterfrmid').submit(function (e) {
          var ismandatory = checkMandatory();
          if(ismandatory){
               if(typeof _wfa_track != 'undefined' && _wfa_track.wfa_submit){ _wfa_track.wfa_submit(e); }
              var formData = new FormData(this);
              $.ajax({
                  url :'https://crm.zoho.in/crm/WebToLeadForm',
                  type : 'POST',
                  data : formData,
                  cache: false,
                  contentType: false,
                  processData: false,
                  success: function(data) {
                    return true;
                  },
                  error: function(data){
                      //alert('an error occurred');
                  } 
              });
          }
      });
  });
  </script>
<script type='text/javascript' id='VisitorTracking'>var $zoho= $zoho || {};$zoho.salesiq = $zoho.salesiq || {widgetcode:'siqffbff2e53a66b73e9507c6c18bd8435a1f0f923d0cbf03e39843cd23cc7a5558', values:{},ready:function(){}};var d=document;s=d.createElement('script');s.type='text/javascript';s.id='zsiqscript';s.defer=true;s.src='https://salesiq.zoho.in/widget';t=d.getElementsByTagName('script')[0];t.parentNode.insertBefore(s,t);function trackVisitorNewslater(){try{if($zoho){var LDTuvidObj = document.forms['newslaterfrmname']['LDTuvid'];if(LDTuvidObj){LDTuvidObj.value = $zoho.salesiq.visitor.uniqueid();}var firstnameObj = document.forms['newslaterfrmname']['First Name'];if(firstnameObj){name = firstnameObj.value +' '+name;}$zoho.salesiq.visitor.name(name);var emailObj = document.forms['newslaterfrmname']['Email'];if(emailObj){email = emailObj.value;$zoho.salesiq.visitor.email(email);}}} catch(e){}}</script>
      <!-- Do not remove this --- Analytics Tracking code starts -->
<script id='wf_anal' src='https://crm.zohopublic.in/crm/WebFormAnalyticsServeServlet?rid=149e986edcb1079e07b599f4de70cccf8cf86fb947574710788e18405228e6b32e19433223a4fff493055b66f0612259gidb735332e7440a18f728573f3e5887d72b01919729fb1fb9288f46fd20d62696cgid3f4bfa01b6ab3676e96b8548f8296eef8f06b7c3e0e08d00bacf9170f53b911dgid4b632678553552cf292984321416a8a4f6bf301fb3da515f1f74e66ff4341893&tw=1e902c71c3ee785e247a3d91d2260ea3b72e6e8848371a08e52aa6f1d819ca19'></script>
<!-- Do not remove this --- Analytics Tracking code ends. -->
<!-- End Zoho Code -->
 @stack('scripts')
</body>
</html>