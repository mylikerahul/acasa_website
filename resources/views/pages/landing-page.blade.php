<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Landing Page</title>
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
<link rel="icon" type="image/png" sizes="32x32" href="{{ config('app.url') }}/public/upload/favicon.png.webp">
<link rel="icon" type="image/png" sizes="16x16" href="{{ config('app.url') }}/public/upload/favicon.png.webp">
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
@font-face {
  font-family: 'Saans';
  src: url('https://stage.acasa.ae/public/assets/font/SaansTRIAL-Bold.woff') format('woff');
  font-weight: 700;
  font-style: normal;
  font-display: swap;
}
@font-face {
  font-family: 'Saans';
  src: url('https://stage.acasa.ae/public/assets/font/SaansTRIAL-Heavy.woff') format('woff');
  font-weight: 900;
  font-style: normal;
  font-display: swap;
}
@font-face {
  font-family: 'Saans';
  src: url('https://stage.acasa.ae/public/assets/font/SaansTRIAL-RegularItalic.woff') format('woff');
  font-weight: 400;
  font-style: italic;
  font-display: swap;
}
@font-face {
  font-family: 'Saans';
  src: url('https://stage.acasa.ae/public/assets/font/SaansTRIAL-SemiBoldItalic.woff') format('woff');
  font-weight: 600;
  font-style: italic;
  font-display: swap;
}
@font-face {
  font-family: 'Saans';
  src: url('https://stage.acasa.ae/public/assets/font/SaansTRIAL-Regular.woff') format('woff');
  font-weight: 400;
  font-style: normal;
  font-display: swap;
}
@font-face {
  font-family: 'Saans';
  src: url('https://stage.acasa.ae/public/assets/font/SaansTRIAL-Light.woff') format('woff');
  font-weight: 300;
  font-style: normal;
  font-display: swap;
}
@font-face {
  font-family: 'Saans';
  src: url('https://stage.acasa.ae/public/assets/font/SaansTRIAL-LightItalic.woff') format('woff');
  font-weight: 300;
  font-style: italic;
  font-display: swap;
}
@font-face {
  font-family: 'Saans';
  src: url('https://stage.acasa.ae/public/assets/font/SaansTRIAL-MediumItalic.woff') format('woff');
  font-weight: 500;
  font-style: italic;
  font-display: swap;
}
@font-face {
  font-family: 'Saans';
  src: url('https://stage.acasa.ae/public/assets/font/SaansTRIAL-SemiBold.woff') format('woff');
  font-weight: 600;
  font-style: normal;
  font-display: swap;
}
@font-face {
  font-family: 'Saans';
  src: url('https://stage.acasa.ae/public/assets/font/SaansTRIAL-BoldItalic.woff') format('woff');
  font-weight: 700;
  font-style: italic;
  font-display: swap;
}
@font-face {
  font-family: 'Saans';
  src: url('https://stage.acasa.ae/public/assets/font/SaansTRIAL-HeavyItalic.woff') format('woff');
  font-weight: 900;
  font-style: italic;
  font-display: swap;
}
@font-face {
  font-family: 'Saans';
  src: url('https://stage.acasa.ae/public/assets/font/SaansTRIAL-Medium.woff') format('woff');
  font-weight: 500;
  font-style: normal;
  font-display: swap;
}
@font-face {
  font-family: 'ABC Arizona Flare';
  src: url('https://stage.acasa.ae/public/assets/font/ABCArizonaFlare-Light.otf') format('opentype');
  font-weight: 300;
  font-style: normal;
  font-display: swap;
}
.section-image{background:linear-gradient(0deg, rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://stage.acasa.ae/public/assets/img/Frame 1211.webp'); background-size:100%; padding: 100px 50px;}
.tour-container{padding: 70px;}
.font-abc{font-family: 'ABC Arizona Flare' !important;}
.font-saans{font-family: 'Saans', Arial, sans-serif; !important;}
.c-ff{color: #fff !important;}
.pb-70{padding-bottom: 70px;}
.p-70{padding: 70px !important;}
.pt-70{padding-top: 70px;}
.pl-50{padding-left: 50px;}
.pr-70{padding-right: 70px;}
.pr-50{padding-right: 50px;}
.pr-40{padding-right: 40px;}
.pl-40{padding-left: 40px;}
.pl-20{padding-left: 20px;}
.pr-20{padding-right: 20px;}
.fw-600{font-weight: 600 !important;}
.modal-content{padding: 30px !important;}
.close{right: 15px !important; top: 15px !important;}
.bg-gray{background: #ebebeb21;}
.mt-50{margin-top: 50px;}
.fs-54{font-size: 54px !important; line-height: 70px; font-weight: 300 !important; font-family: 'ABC Arizona Flare' !important;}
.mh-210{min-height: 210px; max-height: 210px;}
.fs-48{font-size: 48px !important; line-height: 62px; font-weight: 300 !important; font-family: 'ABC Arizona Flare' !important;}
.fs-36{font-size: 36px !important; line-height: 48px; font-weight: 300 !important; font-family: 'ABC Arizona Flare' !important;}
.fs-21{font-size: 21px; line-height: 32px;}
.fs-18{font-size: 18px !important; line-height: 28px;}
.fs-15{font-size: 15px !important; line-height: 20px;}
.fs-10{font-size: 10px !important; line-height: 18px;}
.plr-13{padding-left: 13%; padding-right: 13%;}
.btn-black{padding: 13px 36px; background: #000; border: 1px solid #fff; color: #fff; font-size: 16px; margin: 0px 5px; font-family: 'Saans', Arial, sans-serif; !important;}
.btn-black:hover{padding: 13px 36px; background: #000; border: 1px solid #fff; color: #fff; font-size: 16px; margin: 0px 5px; font-family: 'Saans', Arial, sans-serif; !important;}
.btn-white{padding: 13px 36px; background: #fff; border: 1px solid #000; color: #000; font-size: 16px; margin: 0px 5px; font-family: 'Saans', Arial, sans-serif; !important;}
.btn-white:hover{padding: 13px 36px; background: #fff; border: 1px solid #000; color: #000; font-size: 16px; margin: 0px 5px; font-family: 'Saans', Arial, sans-serif; !important;}
.btn-trans{padding: 7px 16px; background: transparent; border: 1px solid #fff; color: #fff; font-size: 12px; font-family: 'Saans', Arial, sans-serif; !important;}
.btn-trans:hover{padding: 7px 16px; background: transparent; border: 1px solid #fff; color: #fff; font-size: 12px; font-family: 'Saans', Arial, sans-serif; !important;}
.landing-box{border: 1px solid #E2E2E2; background: #fff; border-radius: 6px 6px 6px 6px; padding: 24px; margin: 0px 25px 30px;}
.landing-box-2{border: 1px solid #E2E2E2; background: #fff; border-radius: 6px 6px 6px 6px; padding: 24px; margin: 0px 15px 30px;}
.landing-card{border: 1px solid #E2E2E2; background: #fff; border-radius: 6px 6px 6px 6px; margin: 0px 10px 30px; padding-bottom: 15px;}
.card-img{width: 100%; border-radius: 6px 6px 0px 0px; height:170px;}
.footer-border{padding-top: 40px !important;}
.position-fixed{right: -110px; top: 47%; rotate: 90deg; z-index: 99;}
.form-control{font-size: 16px !important; line-height: 24px; padding-top: 10px; padding-right: 10px !important; padding-bottom: 10px; font-family: 'Saans', Arial, sans-serif; !important;}
.pr-0{padding-right: 0px !important;}
.pl-0{padding-left: 0px !important;}
.pl-70{padding-left: 70px;}
.pl-7{padding-left: 7px;}
.pr-7{padding-right: 7px;}
.p-0-120{padding: 0px 120px;}
.link-detail{color: #fff;}
.link-detail:hover{color: #fff !important;}

@media only screen and (min-width: 1550px) {
    .container-fluid {max-width: 1400px !important;}
    .container{max-width: 1400px !important;}
}

@media only screen and (max-width: 767px) {
	.section-image, .tour-container, .p-70{padding: 50px 0px !important;}
	.fs-54{font-size: 34px !important; line-height: 44px;}
	.fs-48{font-size: 28px !important; line-height: 38px;}
	.fs-21{font-size: 18px; line-height: 28px;}
	.modal-content{padding: 15px !important;}
	.btn-black{margin: 0px 0px; width: 100%;}
	.mw-100{width: 100% !important;}
	.btn-white{margin: 0px 0px; width: 100%;}
	.mmt-15{margin-top: 15px !important;}
	.landing-box{padding: 16px; margin: 0px 10px 20px;}
	.landing-box-2{padding: 16px; margin: 0px 10px 20px;}
	.mmb-30{margin-bottom: 30px;}
	.mpr-0{padding-right: 0px !important;}
	.mmt-0{margin-top: 0px !important;}
	.mpt-50{padding-top: 50px !important;}
	.mpb-50{padding-bottom: 50px !important;}
	.mmt-30{margin-top: 30px !important;}
	.mh-210{min-height: auto; max-height: auto;}
	.landing-card{margin: 0px 0px 30px;}
	.m-footer-border{border-bottom: 2px solid #333; padding-bottom: 25px !important; padding-top: 10px !important;}
	.footer-border{border-bottom: 0px; padding-bottom: 0px !important; padding-top: 0px !important;}
}
</style>
</head>
<body class="container-fluid p-0">
<section class="position-fixed m-hide">
	<button data-bs-toggle="modal" data-bs-target="#request_info_inquire" class="btn-black btn">DOWNLOAD BROUCHURE <svg style="margin-left: 10px; margin-top: -9px;" width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#fff" stroke-width="0.00024000000000000003"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M18.22 20.75H5.78C5.43322 20.7359 5.09262 20.6535 4.77771 20.5075C4.4628 20.3616 4.17975 20.155 3.94476 19.8996C3.70977 19.6442 3.52745 19.3449 3.40824 19.019C3.28903 18.693 3.23525 18.3468 3.25 18V15C3.25 14.8011 3.32902 14.6103 3.46967 14.4697C3.61033 14.329 3.80109 14.25 4 14.25C4.19892 14.25 4.38968 14.329 4.53033 14.4697C4.67099 14.6103 4.75 14.8011 4.75 15V18C4.72419 18.2969 4.81365 18.5924 4.99984 18.8251C5.18602 19.0579 5.45465 19.21 5.75 19.25H18.22C18.5154 19.21 18.784 19.0579 18.9702 18.8251C19.1564 18.5924 19.2458 18.2969 19.22 18V15C19.22 14.8011 19.299 14.6103 19.4397 14.4697C19.5803 14.329 19.7711 14.25 19.97 14.25C20.1689 14.25 20.3597 14.329 20.5003 14.4697C20.641 14.6103 20.72 14.8011 20.72 15V18C20.75 18.6954 20.5041 19.3744 20.0359 19.8894C19.5677 20.4045 18.9151 20.7137 18.22 20.75Z" fill="#fff"></path> <path d="M12 15.75C11.9015 15.7504 11.8038 15.7312 11.7128 15.6934C11.6218 15.6557 11.5392 15.6001 11.47 15.53L7.47 11.53C7.33752 11.3878 7.2654 11.1997 7.26882 11.0054C7.27225 10.8111 7.35096 10.6258 7.48838 10.4883C7.62579 10.3509 7.81118 10.2722 8.00548 10.2688C8.19978 10.2654 8.38782 10.3375 8.53 10.47L12 13.94L15.47 10.47C15.6122 10.3375 15.8002 10.2654 15.9945 10.2688C16.1888 10.2722 16.3742 10.3509 16.5116 10.4883C16.649 10.6258 16.7277 10.8111 16.7312 11.0054C16.7346 11.1997 16.6625 11.3878 16.53 11.53L12.53 15.53C12.4608 15.6001 12.3782 15.6557 12.2872 15.6934C12.1962 15.7312 12.0985 15.7504 12 15.75Z" fill="#fff"></path> <path d="M12 15.75C11.8019 15.7474 11.6126 15.6676 11.4725 15.5275C11.3324 15.3874 11.2526 15.1981 11.25 15V4C11.25 3.80109 11.329 3.61032 11.4697 3.46967C11.6103 3.32902 11.8011 3.25 12 3.25C12.1989 3.25 12.3897 3.32902 12.5303 3.46967C12.671 3.61032 12.75 3.80109 12.75 4V15C12.7474 15.1981 12.6676 15.3874 12.5275 15.5275C12.3874 15.6676 12.1981 15.7474 12 15.75Z" fill="#fff"></path> </g></svg></button>
</section>

<section class="section-image">
	<div class="container mp-0">
		<div class=" text-center">
			<div style="min-height:30px;">
				<svg id="footer-logo" width="120" height="26" viewBox="0 0 192 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M171.899 0.628174L187.48 40.7953C188.119 42.413 188.842 43.4986 189.651 44.0521C190.46 44.563 191.205 44.8397 191.886 44.8822V46.1594C191.035 46.0743 189.992 46.0317 188.757 46.0317C187.523 45.9891 186.288 45.9678 185.053 45.9678C183.393 45.9678 181.839 45.9891 180.392 46.0317C178.944 46.0317 177.774 46.0743 176.88 46.1594V44.8822C179.051 44.7971 180.434 44.4352 181.03 43.7966C181.626 43.1155 181.499 41.6893 180.647 39.5181L168.769 7.78035L169.791 6.95019L158.68 35.8143C157.786 38.1132 157.36 39.9226 157.403 41.2423C157.445 42.5195 157.935 43.4348 158.871 43.9882C159.808 44.5417 161.17 44.8397 162.958 44.8822V46.1594C161.766 46.0743 160.51 46.0317 159.191 46.0317C157.914 45.9891 156.721 45.9678 155.615 45.9678C154.55 45.9678 153.635 45.9891 152.869 46.0317C152.145 46.0317 151.464 46.0743 150.825 46.1594V44.8822C151.677 44.6694 152.549 44.1798 153.443 43.4135C154.337 42.6046 155.146 41.2423 155.87 39.3265L170.877 0.628174C171.047 0.628174 171.217 0.628174 171.388 0.628174C171.558 0.628174 171.728 0.628174 171.899 0.628174ZM179.689 27.7681V29.0453H160.659L161.298 27.7681H179.689Z" fill="white"></path><path d="M138.235 0.244995C140.364 0.244995 141.981 0.500431 143.088 1.0113C144.195 1.4796 145.174 2.01175 146.026 2.60777C146.537 2.90578 146.941 3.13992 147.239 3.31021C147.58 3.43793 147.899 3.50179 148.197 3.50179C148.878 3.50179 149.346 2.56519 149.602 0.692008H151.07C151.028 1.41574 150.964 2.28847 150.879 3.31021C150.836 4.28938 150.794 5.60913 150.751 7.26945C150.751 8.88721 150.751 11.0371 150.751 13.7192H149.282C149.155 11.6757 148.708 9.71737 147.941 7.84418C147.175 5.97099 146.047 4.43838 144.557 3.24635C143.109 2.05432 141.194 1.45831 138.81 1.45831C136.553 1.45831 134.68 2.13947 133.19 3.50179C131.743 4.86411 131.019 6.65215 131.019 8.86592C131.019 10.7817 131.508 12.3994 132.488 13.7192C133.467 14.9964 134.765 16.1671 136.383 17.2314C138.043 18.2531 139.831 19.36 141.747 20.5521C143.961 21.9144 145.919 23.2767 147.622 24.639C149.368 25.9588 150.73 27.4275 151.709 29.0453C152.731 30.663 153.242 32.6213 153.242 34.9203C153.242 37.6449 152.624 39.9012 151.39 41.6893C150.155 43.4773 148.516 44.8184 146.473 45.7124C144.429 46.6064 142.173 47.0534 139.704 47.0534C137.447 47.0534 135.659 46.798 134.34 46.2871C133.02 45.7762 131.892 45.2441 130.955 44.6906C130.018 44.0946 129.295 43.7966 128.784 43.7966C128.103 43.7966 127.634 44.7332 127.379 46.6064H125.91C125.995 45.7124 126.038 44.6694 126.038 43.4773C126.08 42.2427 126.102 40.6463 126.102 38.6879C126.144 36.7296 126.166 34.2604 126.166 31.2803H127.634C127.805 33.8347 128.273 36.2187 129.039 38.4325C129.848 40.6463 131.061 42.4343 132.679 43.7966C134.34 45.1164 136.532 45.7762 139.257 45.7762C141.343 45.7762 143.237 45.1164 144.94 43.7966C146.686 42.4343 147.558 40.2631 147.558 37.283C147.558 34.6861 146.643 32.5362 144.812 30.8333C142.982 29.1304 140.576 27.3849 137.596 25.5969C135.595 24.3623 133.722 23.1064 131.977 21.8292C130.231 20.5521 128.826 19.0833 127.762 17.423C126.74 15.7201 126.229 13.6766 126.229 11.2926C126.229 8.78078 126.783 6.71601 127.89 5.09826C129.039 3.43793 130.529 2.22461 132.36 1.45831C134.19 0.649433 136.149 0.244995 138.235 0.244995Z" fill="white"></path><path d="M107.079 0.628174L122.661 40.7953C123.299 42.413 124.023 43.4986 124.832 44.0521C125.641 44.563 126.386 44.8397 127.067 44.8822V46.1594C126.216 46.0743 125.173 46.0317 123.938 46.0317C122.703 45.9891 121.469 45.9678 120.234 45.9678C118.574 45.9678 117.02 45.9891 115.572 46.0317C114.125 46.0317 112.954 46.0743 112.06 46.1594V44.8822C114.231 44.7971 115.615 44.4352 116.211 43.7966C116.807 43.1155 116.679 41.6893 115.828 39.5181L103.95 7.78035L104.972 6.95019L93.8605 35.8143C92.9665 38.1132 92.5407 39.9226 92.5833 41.2423C92.6259 42.5195 93.1155 43.4348 94.0521 43.9882C94.9887 44.5417 96.351 44.8397 98.139 44.8822V46.1594C96.947 46.0743 95.6911 46.0317 94.3713 46.0317C93.0942 45.9891 91.9021 45.9678 90.7953 45.9678C89.731 45.9678 88.8156 45.9891 88.0493 46.0317C87.3256 46.0317 86.6444 46.0743 86.0059 46.1594V44.8822C86.8573 44.6694 87.73 44.1798 88.6241 43.4135C89.5181 42.6046 90.327 41.2423 91.0507 39.3265L106.057 0.628174C106.228 0.628174 106.398 0.628174 106.568 0.628174C106.739 0.628174 106.909 0.628174 107.079 0.628174ZM114.87 27.7681V29.0453H95.8401L96.4787 27.7681H114.87Z" fill="white"></path><path d="M70.9687 0.0534668C73.7785 0.0534668 76.0774 0.479192 77.8654 1.33064C79.696 2.13952 81.3138 3.0974 82.7187 4.20429C83.5701 4.84287 84.2087 4.92801 84.6344 4.45972C85.1027 3.94885 85.422 2.77811 85.5923 0.947492H87.0611C86.9759 2.52267 86.9121 4.43843 86.8695 6.69477C86.8269 8.95111 86.8056 11.9312 86.8056 15.635H85.3369C85.0389 13.8044 84.7622 12.3569 84.5067 11.2926C84.2513 10.1857 83.932 9.24912 83.5489 8.48281C83.2083 7.71651 82.74 6.95021 82.144 6.1839C80.8242 4.43843 79.1639 3.18254 77.163 2.41624C75.1621 1.60736 73.0547 1.20292 70.841 1.20292C68.7549 1.20292 66.8604 1.73508 65.1575 2.79939C63.4972 3.82113 62.0498 5.31117 60.8152 7.2695C59.6231 9.22783 58.6865 11.5906 58.0054 14.3578C57.3668 17.125 57.0475 20.2328 57.0475 23.6812C57.0475 27.2573 57.4094 30.4289 58.1331 33.1961C58.8568 35.9208 59.8573 38.2197 61.1344 40.0929C62.4542 41.9661 63.9868 43.3922 65.7323 44.3714C67.5203 45.308 69.4361 45.7763 71.4796 45.7763C73.3953 45.7763 75.3962 45.3931 77.4823 44.6268C79.5683 43.8605 81.2074 42.6259 82.3994 40.923C83.336 39.6884 83.9746 38.3474 84.3152 36.8999C84.6983 35.4525 85.0389 33.4303 85.3369 30.8334H86.8056C86.8056 34.7074 86.8269 37.8365 86.8695 40.2206C86.9121 42.5621 86.9759 44.5417 87.0611 46.1594H85.5923C85.422 44.3288 85.124 43.1794 84.6983 42.7111C84.3152 42.2428 83.6553 42.3066 82.7187 42.9026C81.1435 44.0095 79.4619 44.9887 77.6738 45.8401C75.9284 46.649 73.672 47.0535 70.9048 47.0535C66.8604 47.0535 63.3056 46.1382 60.2404 44.3075C57.2178 42.4769 54.855 39.8374 53.1521 36.3891C51.4918 32.9407 50.6616 28.7899 50.6616 23.9366C50.6616 19.1685 51.5344 14.9964 53.2798 11.4203C55.0253 7.84423 57.4094 5.05573 60.432 3.05483C63.4972 1.05392 67.0094 0.0534668 70.9687 0.0534668Z" fill="white"></path><path d="M21.3566 0.628174L36.9381 40.7953C37.5767 42.413 38.3004 43.4986 39.1093 44.0521C39.9182 44.563 40.6632 44.8397 41.3443 44.8822V46.1594C40.4929 46.0743 39.4499 46.0317 38.2153 46.0317C36.9807 45.9891 35.7461 45.9678 34.5115 45.9678C32.8511 45.9678 31.2972 45.9891 29.8498 46.0317C28.4023 46.0317 27.2316 46.0743 26.3375 46.1594V44.8822C28.5087 44.7971 29.8924 44.4352 30.4884 43.7966C31.0844 43.1155 30.9567 41.6893 30.1052 39.5181L18.2275 7.78035L19.2492 6.95019L8.13782 35.8143C7.2438 38.1132 6.81808 39.9226 6.86065 41.2423C6.90322 42.5195 7.3928 43.4348 8.3294 43.9882C9.26599 44.5417 10.6283 44.8397 12.4164 44.8822V46.1594C11.2243 46.0743 9.96844 46.0317 8.64869 46.0317C7.37152 45.9891 6.17949 45.9678 5.0726 45.9678C4.00829 45.9678 3.09299 45.9891 2.32668 46.0317C1.60295 46.0317 0.92179 46.0743 0.283203 46.1594V44.8822C1.13465 44.6694 2.00739 44.1798 2.90141 43.4135C3.79543 42.6046 4.60431 41.2423 5.32804 39.3265L20.3348 0.628174C20.5051 0.628174 20.6754 0.628174 20.8457 0.628174C21.016 0.628174 21.1863 0.628174 21.3566 0.628174ZM29.1473 27.7681V29.0453H10.1174L10.756 27.7681H29.1473Z" fill="white"></path></svg>
			</div>
			<h1 class="c-ff fs-54 plr-13 mt-50 mb-4 mp-0 font-abc text-uppercase fw-300">We're Happy To Help You Source the Best Townhouse</h1>
			<p class="fs-21 c-ff plr-13 mb-4 pb-4 mp-0 font-saans">A Casa is all set to help you find a dream home in Dubai. Get your favourite Luxury Apartments, Villas, Penthouses, Plot.</p>
			<button data-bs-toggle="modal" data-bs-target="#request_info_inquire" class="btn-black btn">DOWNLOAD BROUCHURE <svg style="margin-left: 10px; margin-top: -9px;" width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#fff" stroke-width="0.00024000000000000003"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M18.22 20.75H5.78C5.43322 20.7359 5.09262 20.6535 4.77771 20.5075C4.4628 20.3616 4.17975 20.155 3.94476 19.8996C3.70977 19.6442 3.52745 19.3449 3.40824 19.019C3.28903 18.693 3.23525 18.3468 3.25 18V15C3.25 14.8011 3.32902 14.6103 3.46967 14.4697C3.61033 14.329 3.80109 14.25 4 14.25C4.19892 14.25 4.38968 14.329 4.53033 14.4697C4.67099 14.6103 4.75 14.8011 4.75 15V18C4.72419 18.2969 4.81365 18.5924 4.99984 18.8251C5.18602 19.0579 5.45465 19.21 5.75 19.25H18.22C18.5154 19.21 18.784 19.0579 18.9702 18.8251C19.1564 18.5924 19.2458 18.2969 19.22 18V15C19.22 14.8011 19.299 14.6103 19.4397 14.4697C19.5803 14.329 19.7711 14.25 19.97 14.25C20.1689 14.25 20.3597 14.329 20.5003 14.4697C20.641 14.6103 20.72 14.8011 20.72 15V18C20.75 18.6954 20.5041 19.3744 20.0359 19.8894C19.5677 20.4045 18.9151 20.7137 18.22 20.75Z" fill="#fff"></path> <path d="M12 15.75C11.9015 15.7504 11.8038 15.7312 11.7128 15.6934C11.6218 15.6557 11.5392 15.6001 11.47 15.53L7.47 11.53C7.33752 11.3878 7.2654 11.1997 7.26882 11.0054C7.27225 10.8111 7.35096 10.6258 7.48838 10.4883C7.62579 10.3509 7.81118 10.2722 8.00548 10.2688C8.19978 10.2654 8.38782 10.3375 8.53 10.47L12 13.94L15.47 10.47C15.6122 10.3375 15.8002 10.2654 15.9945 10.2688C16.1888 10.2722 16.3742 10.3509 16.5116 10.4883C16.649 10.6258 16.7277 10.8111 16.7312 11.0054C16.7346 11.1997 16.6625 11.3878 16.53 11.53L12.53 15.53C12.4608 15.6001 12.3782 15.6557 12.2872 15.6934C12.1962 15.7312 12.0985 15.7504 12 15.75Z" fill="#fff"></path> <path d="M12 15.75C11.8019 15.7474 11.6126 15.6676 11.4725 15.5275C11.3324 15.3874 11.2526 15.1981 11.25 15V4C11.25 3.80109 11.329 3.61032 11.4697 3.46967C11.6103 3.32902 11.8011 3.25 12 3.25C12.1989 3.25 12.3897 3.32902 12.5303 3.46967C12.671 3.61032 12.75 3.80109 12.75 4V15C12.7474 15.1981 12.6676 15.3874 12.5275 15.5275C12.3874 15.6676 12.1981 15.7474 12 15.75Z" fill="#fff"></path> </g></svg></button>
			<button data-bs-toggle="modal" data-bs-target="#request_info_inquire" class="btn-white btn mmt-15">ENQUIRY NOW <svg style="margin-left: 10px; margin-top: -7px;" width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000" stroke-width="0.00024000000000000003"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M9 6.75C8.58579 6.75 8.25 6.41421 8.25 6C8.25 5.58579 8.58579 5.25 9 5.25H18C18.4142 5.25 18.75 5.58579 18.75 6V15C18.75 15.4142 18.4142 15.75 18 15.75C17.5858 15.75 17.25 15.4142 17.25 15V7.81066L6.53033 18.5303C6.23744 18.8232 5.76256 18.8232 5.46967 18.5303C5.17678 18.2374 5.17678 17.7626 5.46967 17.4697L16.1893 6.75H9Z" fill="#000"></path> </g></svg></button>
		</div>
	</div>
</section>

<section class="bg-white p-70">
	<div class="container mp-0">
		<div class="row p-0 m-0">
			<div class="col-12 col-md-6 pl-0 pr-0" style="background: url('https://stage.acasa.ae/public/assets/img/Frame%201211.webp')">
				<img src="https://stage.acasa.ae/public/assets/img/Frame%201211.webp" class="m-show-only w-100">
			</div>
			<div class="col-12 col-md-6 pl-70 pr-0 mmt-30 mpl-0">
				<h1 class="c-black fs-54 mb-4 mp-0 font-abc text-uppercase fw-300">Let's Connect</h1>
				<p class="fs-21 c-black mb-4 mp-0 font-saans">A Casa is all set to help you find a dream home in Dubai.</p>
				
				{!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'id'=>'agent_contact_form')) !!}
				<input type="hidden" name="property_id" value="{{(!empty($projects->id))? $projects->id:''}}">
				<input type="hidden" name="agent_id" value="{{(!empty($projects->agent_id))? $projects->agent_id : ''}}">
				<input type="hidden" name="item_type" value="project">
				<input type="hidden" name="type" value="request_info">
				<div class="row p-0 m-0 mt-2">
				<div class="col-12 col-md-6 form-control border-0 w-50 mw-100 pr-7 pl-0 mpr-0">
					<!--<label>First Name <span style="color:#D09125;">*</span></label>-->
					<input type="text" class="form-control" id="name_focus" name="name" value="{{old('name')}}" placeholder="First Name *" style="border-radius: 4px !important;" required> 
				</div>
				<div class="col-12 col-md-6 form-control border-0 w-50 mw-100 pl-7 pr-0 mpl-0">
					<!--<label>Last Name <span style="color:#D09125;">*</span></label>-->
					<input type="text" class="form-control" id="name_focus" name="name" value="{{old('name')}}" placeholder="Last Name *" style="border-radius: 4px !important;" required> 
				</div>
				</div>
				<div class="form-control border-0 pl-0 pr-0">
					<!--<label>Phone Number <span style="color:#D09125;">*</span></label>-->
					<input type="text" class="form-control" id="phone_1" name="phone" value="{{old('phone')}}" placeholder="Enter your phone number *" style="border-radius: 4px !important;" required>
					<span id="valid-msg1" class="hide"></span>
					<span id="error-msg1" class="hide"></span>
				</div>
				<div class="form-control border-0 pl-0 pr-0">
					<!--<label>Email address<span style="color:#D09125;">*</span></label>-->
					<input type="email" class="form-control" name="email" value="{{old('email')}}" placeholder="Enter your email address *" style="border-radius: 4px !important;" required> 
				</div>
				
				<div class="form-control border-0 pl-0 pr-0">
					<!--<label>Your Message <span style="color:#D09125;">*</span></label>-->
					<textarea class="form-control" id="message" name="message" placeholder="Enter your message*" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height:60px; border-radius: 4px !important;" required><?php echo old('message'); ?></textarea>
				</div>
				<div class="form-control border-0 p-0">
				<div class="form-check pb-20">
					<input type="checkbox" class="form-check-input" name="term" checked value="1" id="agreed" required>
					<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="text-black">Terms & Conditions</a> and <a href="{{url('/privacy-policy')}}" class="text-black">Privacy Policy</a></label>
				</div>
				</div>
				<div class="form-control border-0 pb-0 pl-0 pr-0">
					<button type="submit" class="btn-black btn w-100 mw-full mp-37">REQUEST FOR INFO</button>
				</div>
				{!! Form::close() !!}
			</div>
		</div>
		</div>
	</div>
</section>

<section class="bg-gray p-70">
	<div class="container mp-0">
		<div class=" text-center">
			<h1 class="c-black fs-48 plr-13 mb-5 mp-0 text-uppercase">Find Your Perfect Home</h1>
		</div>
		
		<div class="row p-0 m-0">
			<div class="col-12 col-md-3 p-0">
				<div class="pr-15 pl-16 text-center mpl-0 mpr-0 mmb-30">
					<img src="https://stage.acasa.ae/public/upload/media/ela-residences-12.webp" class="w-100 mh-210">
					<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">INR 3.03 Crores*</p>
					<p class="c-black fs-18 mb-0 mt-0 font-saans">Starting price</p>
				</div>
			</div>
			
			<div class="col-12 col-md-3 p-0">
				<div class="pr-15 pl-16 text-center mpl-0 mpr-0 mmb-30">
					<img src="https://stage.acasa.ae/public/upload/media/ela-residences-12.webp" class="w-100 mh-210">
					<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">INR 3.03 Crores*</p>
					<p class="c-black fs-18 mb-0 mt-0 font-saans">Starting price</p>
				</div>
			</div>
			
			<div class="col-12 col-md-3 p-0">
				<div class="pr-15 pl-16 text-center mpl-0 mpr-0 mmb-30">
					<img src="https://stage.acasa.ae/public/upload/media/ela-residences-12.webp" class="w-100 mh-210">
					<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">INR 3.03 Crores*</p>
					<p class="c-black fs-18 mb-0 mt-0 font-saans">Starting price</p>
				</div>
			</div>
			
			<div class="col-12 col-md-3 p-0">
				<div class="pr-15 pl-16 text-center mpl-0 mpr-0 mmb-30">
					<img src="https://stage.acasa.ae/public/upload/media/ela-residences-12.webp" class="w-100 mh-210">
					<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">INR 3.03 Crores*</p>
					<p class="c-black fs-18 mb-0 mt-0 font-saans">Starting price</p>
				</div>
			</div>
		</div>
		
		<div class="text-center pt-3 mt-5 mmt-0">
			<button class="btn-white btn">VIEW MORE <svg style="margin-left: 10px; margin-top: -7px;" width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000" stroke-width="0.00024000000000000003"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M9 6.75C8.58579 6.75 8.25 6.41421 8.25 6C8.25 5.58579 8.58579 5.25 9 5.25H18C18.4142 5.25 18.75 5.58579 18.75 6V15C18.75 15.4142 18.4142 15.75 18 15.75C17.5858 15.75 17.25 15.4142 17.25 15V7.81066L6.53033 18.5303C6.23744 18.8232 5.76256 18.8232 5.46967 18.5303C5.17678 18.2374 5.17678 17.7626 5.46967 17.4697L16.1893 6.75H9Z" fill="#000"></path> </g></svg></button>
		</div>
	</div>
</section>

<section class="bg-white p-70">
	<div class="container mp-0">
		<div class=" text-center">
			<h1 class="c-black fs-48 plr-13 mb-4 mp-0 text-uppercase">Why Damac Properties?</h1>
			<p class="fs-18 c-black plr-13 mb-4 pb-4 mp-0 font-saans">Renowned for iconic developments and exceptional craftsmanship, DAMAC Properties blends elegance, innovation, and world-class amenities. With a presence in the UAE, Saudi Arabia, Qatar, and beyond, its portfolio of luxury residential, commercial, and leisure properties sets a global standard for excellence.</p>
		</div>
		
		<div class="row p-0 m-0">
			<div class="col-12 col-md-5 p-0">
				<div class="row p-0 m-0">
					<div class="col-6 col-md-6 p-0">
						<div class="landing-box-2">
							<div class="pr-15 pl-16 text-center">
								<img src="https://v.fastcdn.co/u/a43967b2/65306709-0-planning-and-progres.svg" class="w-50">
								<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">48,000+</p>
								<p class="c-black fs-14 mb-0 mt-0 font-saans">Homes delivered*</p>
							</div>
						</div>
					</div>
					
					<div class="col-6 col-md-6 p-0">
						<div class="landing-box-2">
							<div class="pr-15 pl-16 text-center">
								<img src="https://v.fastcdn.co/u/a43967b2/65306709-0-planning-and-progres.svg" class="w-50">
								<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">48,000+</p>
								<p class="c-black fs-14 mb-0 mt-0 font-saans">Homes delivered*</p>
							</div>
						</div>
					</div>
					
					<div class="col-6 col-md-6 p-0">
						<div class="landing-box-2">
							<div class="pr-15 pl-16 text-center">
								<img src="https://v.fastcdn.co/u/a43967b2/65306709-0-planning-and-progres.svg" class="w-50">
								<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">48,000+</p>
								<p class="c-black fs-14 mb-0 mt-0 font-saans">Homes delivered*</p>
							</div>
						</div>
					</div>
					
					<div class="col-6 col-md-6 p-0">
						<div class="landing-box-2">
							<div class="pr-15 pl-16 text-center">
								<img src="https://v.fastcdn.co/u/a43967b2/65306709-0-planning-and-progres.svg" class="w-50">
								<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">48,000+</p>
								<p class="c-black fs-14 mb-0 mt-0 font-saans">Homes delivered*</p>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<div class="col-12 col-md-7 p-0">
				<div class="pl-50 text-center mpl-0">
					<img src="https://stage.acasa.ae/public/assets/img/Frame%201211.webp" class="w-100">
				</div>
			</div>
		</div>
	</div>
</section>

<section class="bg-gray p-70">
	<div class="container mp-0">
		<div class=" text-center">
			<h1 class="c-black fs-48 plr-13 mb-4 mp-0 text-uppercase">Explore Our Iconic Project</h1>
			<p class="fs-18 c-black plr-13 mb-4 pb-4 mp-0 font-saans">DAMAC Properties is renowned for crafting luxurious residential towers, world-class communities, and exclusive island resort residences. From elegant DAMAC apartments in Dubai to sophisticated urban sanctuaries, every property blends innovative design with exceptional amenities, delivering an unparalleled living experience.</p>
		</div>
		
		<div class="row p-0 m-0">
			<div class="col-12 col-md-3 p-0">
				<div class="landing-card">
					<img src="https://stage.acasa.ae/public/upload/media/thumbnail/1_www.luxiador.com_15_Northside18.webp" class="card-img">
					<div class="pl-15 pr-15">
						<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">Empire Lakeviews</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Liwan</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Start Price - 
						<svg style="margin-top: -5px;" width="25" height="10" viewBox="0 0 25 11" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M5.79004 8.42188L6.37109 10.5H8.39453L5.19531 0.546875H3.45215L0.191406 10.5H2.21484L2.80273 8.42188L5.79004 8.42188ZM3.27441 6.78809L4.32031 3.12402L5.33887 6.78809H3.27441ZM15.4287 6.13867V4.62109H11.3408V2.1123L16.0986 2.1123V0.546875L9.41309 0.546875L9.41309 10.5H16.1191V8.94824H11.3408V6.13867H15.4287ZM17.6709 10.5H20.3437C20.7858 10.5 21.2005 10.4453 21.5879 10.3359C21.9798 10.2266 22.3376 10.0693 22.6611 9.86426C22.9391 9.69108 23.1943 9.47689 23.4268 9.22168C23.6592 8.96191 23.862 8.67936 24.0352 8.37402C24.2174 8.03223 24.3587 7.65625 24.459 7.24609C24.5592 6.83594 24.6094 6.40072 24.6094 5.94043V5.12012C24.6094 4.6416 24.5547 4.19043 24.4453 3.7666C24.3405 3.34277 24.1901 2.9554 23.9941 2.60449C23.8255 2.31738 23.6273 2.05306 23.3994 1.81152C23.1761 1.56543 22.9209 1.35807 22.6338 1.18945C22.3057 0.984375 21.9411 0.827148 21.54 0.717773C21.139 0.603841 20.7083 0.546875 20.248 0.546875L17.6709 0.546875L17.6709 10.5ZM19.6055 2.10547H20.248C20.4805 2.10547 20.6947 2.13281 20.8906 2.1875C21.0911 2.23763 21.2734 2.31055 21.4375 2.40625C21.6517 2.53385 21.8385 2.69792 21.998 2.89844C22.1621 3.09896 22.2943 3.32682 22.3945 3.58203C22.4766 3.79622 22.5381 4.0332 22.5791 4.29297C22.6247 4.54818 22.6475 4.81934 22.6475 5.10645V5.94043C22.6475 6.24577 22.6247 6.5306 22.5791 6.79492C22.5381 7.05469 22.4766 7.29167 22.3945 7.50586C22.2943 7.75195 22.1735 7.96842 22.0322 8.15527C21.8955 8.33757 21.7406 8.48796 21.5674 8.60645C21.3988 8.72038 21.2119 8.80697 21.0068 8.86621C20.8018 8.92546 20.5807 8.95508 20.3437 8.95508H19.6055L19.6055 2.10547Z" fill="#757575"></path>
						</svg>
						779,000</p>
					</div>
				</div>
			</div>
			
			<div class="col-12 col-md-3 p-0">
				<div class="landing-card">
					<img src="https://stage.acasa.ae/public/upload/media/thumbnail/1_www.luxiador.com_15_Northside18.webp" class="card-img">
					<div class="pl-15 pr-15">
						<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">Empire Lakeviews</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Liwan</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Start Price - 
						<svg style="margin-top: -5px;" width="25" height="10" viewBox="0 0 25 11" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M5.79004 8.42188L6.37109 10.5H8.39453L5.19531 0.546875H3.45215L0.191406 10.5H2.21484L2.80273 8.42188L5.79004 8.42188ZM3.27441 6.78809L4.32031 3.12402L5.33887 6.78809H3.27441ZM15.4287 6.13867V4.62109H11.3408V2.1123L16.0986 2.1123V0.546875L9.41309 0.546875L9.41309 10.5H16.1191V8.94824H11.3408V6.13867H15.4287ZM17.6709 10.5H20.3437C20.7858 10.5 21.2005 10.4453 21.5879 10.3359C21.9798 10.2266 22.3376 10.0693 22.6611 9.86426C22.9391 9.69108 23.1943 9.47689 23.4268 9.22168C23.6592 8.96191 23.862 8.67936 24.0352 8.37402C24.2174 8.03223 24.3587 7.65625 24.459 7.24609C24.5592 6.83594 24.6094 6.40072 24.6094 5.94043V5.12012C24.6094 4.6416 24.5547 4.19043 24.4453 3.7666C24.3405 3.34277 24.1901 2.9554 23.9941 2.60449C23.8255 2.31738 23.6273 2.05306 23.3994 1.81152C23.1761 1.56543 22.9209 1.35807 22.6338 1.18945C22.3057 0.984375 21.9411 0.827148 21.54 0.717773C21.139 0.603841 20.7083 0.546875 20.248 0.546875L17.6709 0.546875L17.6709 10.5ZM19.6055 2.10547H20.248C20.4805 2.10547 20.6947 2.13281 20.8906 2.1875C21.0911 2.23763 21.2734 2.31055 21.4375 2.40625C21.6517 2.53385 21.8385 2.69792 21.998 2.89844C22.1621 3.09896 22.2943 3.32682 22.3945 3.58203C22.4766 3.79622 22.5381 4.0332 22.5791 4.29297C22.6247 4.54818 22.6475 4.81934 22.6475 5.10645V5.94043C22.6475 6.24577 22.6247 6.5306 22.5791 6.79492C22.5381 7.05469 22.4766 7.29167 22.3945 7.50586C22.2943 7.75195 22.1735 7.96842 22.0322 8.15527C21.8955 8.33757 21.7406 8.48796 21.5674 8.60645C21.3988 8.72038 21.2119 8.80697 21.0068 8.86621C20.8018 8.92546 20.5807 8.95508 20.3437 8.95508H19.6055L19.6055 2.10547Z" fill="#757575"></path>
						</svg>
						779,000</p>
					</div>
				</div>
			</div>
			
			<div class="col-12 col-md-3 p-0">
				<div class="landing-card">
					<img src="https://stage.acasa.ae/public/upload/media/thumbnail/1_www.luxiador.com_15_Northside18.webp" class="card-img">
					<div class="pl-15 pr-15">
						<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">Empire Lakeviews</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Liwan</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Start Price - 
						<svg style="margin-top: -5px;" width="25" height="10" viewBox="0 0 25 11" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M5.79004 8.42188L6.37109 10.5H8.39453L5.19531 0.546875H3.45215L0.191406 10.5H2.21484L2.80273 8.42188L5.79004 8.42188ZM3.27441 6.78809L4.32031 3.12402L5.33887 6.78809H3.27441ZM15.4287 6.13867V4.62109H11.3408V2.1123L16.0986 2.1123V0.546875L9.41309 0.546875L9.41309 10.5H16.1191V8.94824H11.3408V6.13867H15.4287ZM17.6709 10.5H20.3437C20.7858 10.5 21.2005 10.4453 21.5879 10.3359C21.9798 10.2266 22.3376 10.0693 22.6611 9.86426C22.9391 9.69108 23.1943 9.47689 23.4268 9.22168C23.6592 8.96191 23.862 8.67936 24.0352 8.37402C24.2174 8.03223 24.3587 7.65625 24.459 7.24609C24.5592 6.83594 24.6094 6.40072 24.6094 5.94043V5.12012C24.6094 4.6416 24.5547 4.19043 24.4453 3.7666C24.3405 3.34277 24.1901 2.9554 23.9941 2.60449C23.8255 2.31738 23.6273 2.05306 23.3994 1.81152C23.1761 1.56543 22.9209 1.35807 22.6338 1.18945C22.3057 0.984375 21.9411 0.827148 21.54 0.717773C21.139 0.603841 20.7083 0.546875 20.248 0.546875L17.6709 0.546875L17.6709 10.5ZM19.6055 2.10547H20.248C20.4805 2.10547 20.6947 2.13281 20.8906 2.1875C21.0911 2.23763 21.2734 2.31055 21.4375 2.40625C21.6517 2.53385 21.8385 2.69792 21.998 2.89844C22.1621 3.09896 22.2943 3.32682 22.3945 3.58203C22.4766 3.79622 22.5381 4.0332 22.5791 4.29297C22.6247 4.54818 22.6475 4.81934 22.6475 5.10645V5.94043C22.6475 6.24577 22.6247 6.5306 22.5791 6.79492C22.5381 7.05469 22.4766 7.29167 22.3945 7.50586C22.2943 7.75195 22.1735 7.96842 22.0322 8.15527C21.8955 8.33757 21.7406 8.48796 21.5674 8.60645C21.3988 8.72038 21.2119 8.80697 21.0068 8.86621C20.8018 8.92546 20.5807 8.95508 20.3437 8.95508H19.6055L19.6055 2.10547Z" fill="#757575"></path>
						</svg>
						779,000</p>
					</div>
				</div>
			</div>
			
			<div class="col-12 col-md-3 p-0">
				<div class="landing-card">
					<img src="https://stage.acasa.ae/public/upload/media/thumbnail/1_www.luxiador.com_15_Northside18.webp" class="card-img">
					<div class="pl-15 pr-15">
						<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">Empire Lakeviews</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Liwan</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Start Price - 
						<svg style="margin-top: -5px;" width="25" height="10" viewBox="0 0 25 11" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M5.79004 8.42188L6.37109 10.5H8.39453L5.19531 0.546875H3.45215L0.191406 10.5H2.21484L2.80273 8.42188L5.79004 8.42188ZM3.27441 6.78809L4.32031 3.12402L5.33887 6.78809H3.27441ZM15.4287 6.13867V4.62109H11.3408V2.1123L16.0986 2.1123V0.546875L9.41309 0.546875L9.41309 10.5H16.1191V8.94824H11.3408V6.13867H15.4287ZM17.6709 10.5H20.3437C20.7858 10.5 21.2005 10.4453 21.5879 10.3359C21.9798 10.2266 22.3376 10.0693 22.6611 9.86426C22.9391 9.69108 23.1943 9.47689 23.4268 9.22168C23.6592 8.96191 23.862 8.67936 24.0352 8.37402C24.2174 8.03223 24.3587 7.65625 24.459 7.24609C24.5592 6.83594 24.6094 6.40072 24.6094 5.94043V5.12012C24.6094 4.6416 24.5547 4.19043 24.4453 3.7666C24.3405 3.34277 24.1901 2.9554 23.9941 2.60449C23.8255 2.31738 23.6273 2.05306 23.3994 1.81152C23.1761 1.56543 22.9209 1.35807 22.6338 1.18945C22.3057 0.984375 21.9411 0.827148 21.54 0.717773C21.139 0.603841 20.7083 0.546875 20.248 0.546875L17.6709 0.546875L17.6709 10.5ZM19.6055 2.10547H20.248C20.4805 2.10547 20.6947 2.13281 20.8906 2.1875C21.0911 2.23763 21.2734 2.31055 21.4375 2.40625C21.6517 2.53385 21.8385 2.69792 21.998 2.89844C22.1621 3.09896 22.2943 3.32682 22.3945 3.58203C22.4766 3.79622 22.5381 4.0332 22.5791 4.29297C22.6247 4.54818 22.6475 4.81934 22.6475 5.10645V5.94043C22.6475 6.24577 22.6247 6.5306 22.5791 6.79492C22.5381 7.05469 22.4766 7.29167 22.3945 7.50586C22.2943 7.75195 22.1735 7.96842 22.0322 8.15527C21.8955 8.33757 21.7406 8.48796 21.5674 8.60645C21.3988 8.72038 21.2119 8.80697 21.0068 8.86621C20.8018 8.92546 20.5807 8.95508 20.3437 8.95508H19.6055L19.6055 2.10547Z" fill="#757575"></path>
						</svg>
						779,000</p>
					</div>
				</div>
			</div>
		</div>
		
		<div class="text-center mt-4">
			<p class="fs-18 c-black plr-13 mb-4 pb-4 mp-0 font-saans">Explore DAMAC townhouses in Dubai, exquisite DAMAC villas, and off-plan projects that redefine modern luxury. With flexible DAMAC payment plans and prime locations, investing in DAMAC real estate has never been more accessible.</p>
			<button class="btn-white btn">ENQUIRE NOW <svg style="margin-left: 10px; margin-top: -7px;" width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#000" stroke-width="0.00024000000000000003"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M9 6.75C8.58579 6.75 8.25 6.41421 8.25 6C8.25 5.58579 8.58579 5.25 9 5.25H18C18.4142 5.25 18.75 5.58579 18.75 6V15C18.75 15.4142 18.4142 15.75 18 15.75C17.5858 15.75 17.25 15.4142 17.25 15V7.81066L6.53033 18.5303C6.23744 18.8232 5.76256 18.8232 5.46967 18.5303C5.17678 18.2374 5.17678 17.7626 5.46967 17.4697L16.1893 6.75H9Z" fill="#000"></path> </g></svg></button>
		</div>
	</div>
</section>

<section class="bg-white tour-container">
	<div class="container mp-0">
		<div class=" text-center">
			<h1 class="c-black fs-48 plr-13 mb-4 mp-0 text-uppercase">A World Of Luxury</h1>
			<p class="fs-18 c-black plr-13 mb-4 pb-4 mp-0 font-saans">Discover the finest in DAMAC Properties Dubai from expansive master communities to exclusive designer branded residences through the DAMAC official website and experience extraordinary living, effortlessly within your reach.</p>
			<img src="https://stage.acasa.ae/public/assets/img/Frame%201211.webp" class="w-100">
		</div>
	</div>
</section>

<section class="bg-gray p-70">
	<div class="container mp-0">
		<div class=" text-center">
			<h1 class="c-black fs-48 plr-13 mb-4 mp-0 text-uppercase">Curated Collaborations</h1>
			<p class="fs-18 c-black plr-13 mb-4 pb-4 mp-0 font-saans">DAMAC brings new and exciting living concepts to life, with superior designs and details, by working with the finest designers and partnering with some of the most prestigious fashion and lifestyle brands.</p>
		</div>
		
		<div class="row p-0 m-0">
			<div class="col-12 col-md-3 p-0">
				<div class="landing-card">
					<a href="https://sobharealty.com/our-communities/sobha-siniya-island/" target="_blank">
						<img src="https://stage.acasa.ae/public/assets/img/banner-web_0.jpg.webp" class="card-img">
					</a>
					<div class="pl-15 pr-15">
						<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">
							<a class="c-black fs-21 font-abc fw-600 text-decoration-none" href="https://sobharealty.com/our-communities/sobha-siniya-island/" target="_blank">Siniya Island</a>
						</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Umm Al Quwain</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Start Price - 
						<svg style="margin-top: -5px;" width="25" height="10" viewBox="0 0 25 11" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M5.79004 8.42188L6.37109 10.5H8.39453L5.19531 0.546875H3.45215L0.191406 10.5H2.21484L2.80273 8.42188L5.79004 8.42188ZM3.27441 6.78809L4.32031 3.12402L5.33887 6.78809H3.27441ZM15.4287 6.13867V4.62109H11.3408V2.1123L16.0986 2.1123V0.546875L9.41309 0.546875L9.41309 10.5H16.1191V8.94824H11.3408V6.13867H15.4287ZM17.6709 10.5H20.3437C20.7858 10.5 21.2005 10.4453 21.5879 10.3359C21.9798 10.2266 22.3376 10.0693 22.6611 9.86426C22.9391 9.69108 23.1943 9.47689 23.4268 9.22168C23.6592 8.96191 23.862 8.67936 24.0352 8.37402C24.2174 8.03223 24.3587 7.65625 24.459 7.24609C24.5592 6.83594 24.6094 6.40072 24.6094 5.94043V5.12012C24.6094 4.6416 24.5547 4.19043 24.4453 3.7666C24.3405 3.34277 24.1901 2.9554 23.9941 2.60449C23.8255 2.31738 23.6273 2.05306 23.3994 1.81152C23.1761 1.56543 22.9209 1.35807 22.6338 1.18945C22.3057 0.984375 21.9411 0.827148 21.54 0.717773C21.139 0.603841 20.7083 0.546875 20.248 0.546875L17.6709 0.546875L17.6709 10.5ZM19.6055 2.10547H20.248C20.4805 2.10547 20.6947 2.13281 20.8906 2.1875C21.0911 2.23763 21.2734 2.31055 21.4375 2.40625C21.6517 2.53385 21.8385 2.69792 21.998 2.89844C22.1621 3.09896 22.2943 3.32682 22.3945 3.58203C22.4766 3.79622 22.5381 4.0332 22.5791 4.29297C22.6247 4.54818 22.6475 4.81934 22.6475 5.10645V5.94043C22.6475 6.24577 22.6247 6.5306 22.5791 6.79492C22.5381 7.05469 22.4766 7.29167 22.3945 7.50586C22.2943 7.75195 22.1735 7.96842 22.0322 8.15527C21.8955 8.33757 21.7406 8.48796 21.5674 8.60645C21.3988 8.72038 21.2119 8.80697 21.0068 8.86621C20.8018 8.92546 20.5807 8.95508 20.3437 8.95508H19.6055L19.6055 2.10547Z" fill="#757575"></path>
						</svg>
						10.5 M</p>
					</div>
				</div>
			</div>
			
			<div class="col-12 col-md-3 p-0">
				<div class="landing-card">
					<a href="https://sobharealty.com/sobha-aquamont/" target="_blank">
						<img src="https://stage.acasa.ae/public/assets/img/AquamontDesk.png.webp" class="card-img">
					</a>
					<div class="pl-15 pr-15">
						<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">
							<a class="c-black fs-21 font-abc fw-600 text-decoration-none" href="https://sobharealty.com/sobha-aquamont/" target="_blank">Sobha Aquamont</a>
						</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Umm Al Quwain</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Start Price - 
						<svg style="margin-top: -5px;" width="25" height="10" viewBox="0 0 25 11" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M5.79004 8.42188L6.37109 10.5H8.39453L5.19531 0.546875H3.45215L0.191406 10.5H2.21484L2.80273 8.42188L5.79004 8.42188ZM3.27441 6.78809L4.32031 3.12402L5.33887 6.78809H3.27441ZM15.4287 6.13867V4.62109H11.3408V2.1123L16.0986 2.1123V0.546875L9.41309 0.546875L9.41309 10.5H16.1191V8.94824H11.3408V6.13867H15.4287ZM17.6709 10.5H20.3437C20.7858 10.5 21.2005 10.4453 21.5879 10.3359C21.9798 10.2266 22.3376 10.0693 22.6611 9.86426C22.9391 9.69108 23.1943 9.47689 23.4268 9.22168C23.6592 8.96191 23.862 8.67936 24.0352 8.37402C24.2174 8.03223 24.3587 7.65625 24.459 7.24609C24.5592 6.83594 24.6094 6.40072 24.6094 5.94043V5.12012C24.6094 4.6416 24.5547 4.19043 24.4453 3.7666C24.3405 3.34277 24.1901 2.9554 23.9941 2.60449C23.8255 2.31738 23.6273 2.05306 23.3994 1.81152C23.1761 1.56543 22.9209 1.35807 22.6338 1.18945C22.3057 0.984375 21.9411 0.827148 21.54 0.717773C21.139 0.603841 20.7083 0.546875 20.248 0.546875L17.6709 0.546875L17.6709 10.5ZM19.6055 2.10547H20.248C20.4805 2.10547 20.6947 2.13281 20.8906 2.1875C21.0911 2.23763 21.2734 2.31055 21.4375 2.40625C21.6517 2.53385 21.8385 2.69792 21.998 2.89844C22.1621 3.09896 22.2943 3.32682 22.3945 3.58203C22.4766 3.79622 22.5381 4.0332 22.5791 4.29297C22.6247 4.54818 22.6475 4.81934 22.6475 5.10645V5.94043C22.6475 6.24577 22.6247 6.5306 22.5791 6.79492C22.5381 7.05469 22.4766 7.29167 22.3945 7.50586C22.2943 7.75195 22.1735 7.96842 22.0322 8.15527C21.8955 8.33757 21.7406 8.48796 21.5674 8.60645C21.3988 8.72038 21.2119 8.80697 21.0068 8.86621C20.8018 8.92546 20.5807 8.95508 20.3437 8.95508H19.6055L19.6055 2.10547Z" fill="#757575"></path>
						</svg>
						1.11 M</p>
					</div>
				</div>
			</div>
			
			<div class="col-12 col-md-3 p-0">
				<div class="landing-card">
					<a href="https://sobharealty.com/properties-in-dubai/sobha-orbis/" target="_blank">
						<img src="https://stage.acasa.ae/public/assets/img/Sobha-Orbis.webp" class="card-img">
					</a>
					<div class="pl-15 pr-15">
						<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">
							<a class="c-black fs-21 font-abc fw-600 text-decoration-none" href="https://sobharealty.com/properties-in-dubai/sobha-orbis/" target="_blank">Sobha Orbis</a>
						</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Motor City, Dubai</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Start Price - 
						<svg style="margin-top: -5px;" width="25" height="10" viewBox="0 0 25 11" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M5.79004 8.42188L6.37109 10.5H8.39453L5.19531 0.546875H3.45215L0.191406 10.5H2.21484L2.80273 8.42188L5.79004 8.42188ZM3.27441 6.78809L4.32031 3.12402L5.33887 6.78809H3.27441ZM15.4287 6.13867V4.62109H11.3408V2.1123L16.0986 2.1123V0.546875L9.41309 0.546875L9.41309 10.5H16.1191V8.94824H11.3408V6.13867H15.4287ZM17.6709 10.5H20.3437C20.7858 10.5 21.2005 10.4453 21.5879 10.3359C21.9798 10.2266 22.3376 10.0693 22.6611 9.86426C22.9391 9.69108 23.1943 9.47689 23.4268 9.22168C23.6592 8.96191 23.862 8.67936 24.0352 8.37402C24.2174 8.03223 24.3587 7.65625 24.459 7.24609C24.5592 6.83594 24.6094 6.40072 24.6094 5.94043V5.12012C24.6094 4.6416 24.5547 4.19043 24.4453 3.7666C24.3405 3.34277 24.1901 2.9554 23.9941 2.60449C23.8255 2.31738 23.6273 2.05306 23.3994 1.81152C23.1761 1.56543 22.9209 1.35807 22.6338 1.18945C22.3057 0.984375 21.9411 0.827148 21.54 0.717773C21.139 0.603841 20.7083 0.546875 20.248 0.546875L17.6709 0.546875L17.6709 10.5ZM19.6055 2.10547H20.248C20.4805 2.10547 20.6947 2.13281 20.8906 2.1875C21.0911 2.23763 21.2734 2.31055 21.4375 2.40625C21.6517 2.53385 21.8385 2.69792 21.998 2.89844C22.1621 3.09896 22.2943 3.32682 22.3945 3.58203C22.4766 3.79622 22.5381 4.0332 22.5791 4.29297C22.6247 4.54818 22.6475 4.81934 22.6475 5.10645V5.94043C22.6475 6.24577 22.6247 6.5306 22.5791 6.79492C22.5381 7.05469 22.4766 7.29167 22.3945 7.50586C22.2943 7.75195 22.1735 7.96842 22.0322 8.15527C21.8955 8.33757 21.7406 8.48796 21.5674 8.60645C21.3988 8.72038 21.2119 8.80697 21.0068 8.86621C20.8018 8.92546 20.5807 8.95508 20.3437 8.95508H19.6055L19.6055 2.10547Z" fill="#757575"></path>
						</svg>
						965,070</p>
					</div>
				</div>
			</div>
			
			<div class="col-12 col-md-3 p-0">
				<div class="landing-card">
					<a href="https://imtiaz.ae/property/sunset-bay-by-imtiaz" target="_blank">
						<img src="https://stage.acasa.ae/public/assets/img/45445.jpg" class="card-img">
					</a>
					<div class="pl-15 pr-15">
						<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">
							<a class="c-black fs-21 font-abc fw-600 text-decoration-none" href="https://imtiaz.ae/property/sunset-bay-by-imtiaz" target="_blank">Sunset Bay 4</a>
						</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Dubai Islands</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Start Price - 
						<svg style="margin-top: -5px;" width="25" height="10" viewBox="0 0 25 11" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M5.79004 8.42188L6.37109 10.5H8.39453L5.19531 0.546875H3.45215L0.191406 10.5H2.21484L2.80273 8.42188L5.79004 8.42188ZM3.27441 6.78809L4.32031 3.12402L5.33887 6.78809H3.27441ZM15.4287 6.13867V4.62109H11.3408V2.1123L16.0986 2.1123V0.546875L9.41309 0.546875L9.41309 10.5H16.1191V8.94824H11.3408V6.13867H15.4287ZM17.6709 10.5H20.3437C20.7858 10.5 21.2005 10.4453 21.5879 10.3359C21.9798 10.2266 22.3376 10.0693 22.6611 9.86426C22.9391 9.69108 23.1943 9.47689 23.4268 9.22168C23.6592 8.96191 23.862 8.67936 24.0352 8.37402C24.2174 8.03223 24.3587 7.65625 24.459 7.24609C24.5592 6.83594 24.6094 6.40072 24.6094 5.94043V5.12012C24.6094 4.6416 24.5547 4.19043 24.4453 3.7666C24.3405 3.34277 24.1901 2.9554 23.9941 2.60449C23.8255 2.31738 23.6273 2.05306 23.3994 1.81152C23.1761 1.56543 22.9209 1.35807 22.6338 1.18945C22.3057 0.984375 21.9411 0.827148 21.54 0.717773C21.139 0.603841 20.7083 0.546875 20.248 0.546875L17.6709 0.546875L17.6709 10.5ZM19.6055 2.10547H20.248C20.4805 2.10547 20.6947 2.13281 20.8906 2.1875C21.0911 2.23763 21.2734 2.31055 21.4375 2.40625C21.6517 2.53385 21.8385 2.69792 21.998 2.89844C22.1621 3.09896 22.2943 3.32682 22.3945 3.58203C22.4766 3.79622 22.5381 4.0332 22.5791 4.29297C22.6247 4.54818 22.6475 4.81934 22.6475 5.10645V5.94043C22.6475 6.24577 22.6247 6.5306 22.5791 6.79492C22.5381 7.05469 22.4766 7.29167 22.3945 7.50586C22.2943 7.75195 22.1735 7.96842 22.0322 8.15527C21.8955 8.33757 21.7406 8.48796 21.5674 8.60645C21.3988 8.72038 21.2119 8.80697 21.0068 8.86621C20.8018 8.92546 20.5807 8.95508 20.3437 8.95508H19.6055L19.6055 2.10547Z" fill="#757575"></path>
						</svg>
						1.69 M</p>
					</div>
				</div>
			</div>
			
			<div class="col-12 col-md-3 p-0">
				<div class="landing-card">
					<a href="https://properties.emaar.com/en/our-communities/grand-polo-club-and-resort/" target="_blank">
						<img src="https://stage.acasa.ae/public/assets/img/small_villas_type_2a_rear_gpcr_2-2.jpg" class="card-img">
					</a>
					<div class="pl-15 pr-15">
						<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">
							<a class="c-black fs-21 font-abc fw-600 text-decoration-none" href="https://properties.emaar.com/en/our-communities/grand-polo-club-and-resort/" target="_blank">Grand Polo</a>
						</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Dubai</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Start Price - 
						<svg style="margin-top: -5px;" width="25" height="10" viewBox="0 0 25 11" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M5.79004 8.42188L6.37109 10.5H8.39453L5.19531 0.546875H3.45215L0.191406 10.5H2.21484L2.80273 8.42188L5.79004 8.42188ZM3.27441 6.78809L4.32031 3.12402L5.33887 6.78809H3.27441ZM15.4287 6.13867V4.62109H11.3408V2.1123L16.0986 2.1123V0.546875L9.41309 0.546875L9.41309 10.5H16.1191V8.94824H11.3408V6.13867H15.4287ZM17.6709 10.5H20.3437C20.7858 10.5 21.2005 10.4453 21.5879 10.3359C21.9798 10.2266 22.3376 10.0693 22.6611 9.86426C22.9391 9.69108 23.1943 9.47689 23.4268 9.22168C23.6592 8.96191 23.862 8.67936 24.0352 8.37402C24.2174 8.03223 24.3587 7.65625 24.459 7.24609C24.5592 6.83594 24.6094 6.40072 24.6094 5.94043V5.12012C24.6094 4.6416 24.5547 4.19043 24.4453 3.7666C24.3405 3.34277 24.1901 2.9554 23.9941 2.60449C23.8255 2.31738 23.6273 2.05306 23.3994 1.81152C23.1761 1.56543 22.9209 1.35807 22.6338 1.18945C22.3057 0.984375 21.9411 0.827148 21.54 0.717773C21.139 0.603841 20.7083 0.546875 20.248 0.546875L17.6709 0.546875L17.6709 10.5ZM19.6055 2.10547H20.248C20.4805 2.10547 20.6947 2.13281 20.8906 2.1875C21.0911 2.23763 21.2734 2.31055 21.4375 2.40625C21.6517 2.53385 21.8385 2.69792 21.998 2.89844C22.1621 3.09896 22.2943 3.32682 22.3945 3.58203C22.4766 3.79622 22.5381 4.0332 22.5791 4.29297C22.6247 4.54818 22.6475 4.81934 22.6475 5.10645V5.94043C22.6475 6.24577 22.6247 6.5306 22.5791 6.79492C22.5381 7.05469 22.4766 7.29167 22.3945 7.50586C22.2943 7.75195 22.1735 7.96842 22.0322 8.15527C21.8955 8.33757 21.7406 8.48796 21.5674 8.60645C21.3988 8.72038 21.2119 8.80697 21.0068 8.86621C20.8018 8.92546 20.5807 8.95508 20.3437 8.95508H19.6055L19.6055 2.10547Z" fill="#757575"></path>
						</svg>
						5.67 M</p>
					</div>
				</div>
			</div>
			
			<div class="col-12 col-md-3 p-0">
				<div class="landing-card">
					<a href="https://www.muraba.ae/muraba-veil" target="_blank">
						<img src="https://stage.acasa.ae/public/assets/img/1._H05_Gulf_View.width-2880_k4TfdruWoW2qFjGs.jpg" class="card-img">
					</a>
					<div class="pl-15 pr-15">
						<p class="c-black fs-21 font-abc fw-600 mt-2 mb-2">
							<a class="c-black fs-21 font-abc fw-600 text-decoration-none" href="https://www.muraba.ae/muraba-veil" target="_blank">Muraba Veil </a>
						</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Al Wasl, Dubai</p>
						<p class="c-black fs-14 mb-0 mt-0 font-saans">Start Price - 
						<svg style="margin-top: -5px;" width="25" height="10" viewBox="0 0 25 11" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M5.79004 8.42188L6.37109 10.5H8.39453L5.19531 0.546875H3.45215L0.191406 10.5H2.21484L2.80273 8.42188L5.79004 8.42188ZM3.27441 6.78809L4.32031 3.12402L5.33887 6.78809H3.27441ZM15.4287 6.13867V4.62109H11.3408V2.1123L16.0986 2.1123V0.546875L9.41309 0.546875L9.41309 10.5H16.1191V8.94824H11.3408V6.13867H15.4287ZM17.6709 10.5H20.3437C20.7858 10.5 21.2005 10.4453 21.5879 10.3359C21.9798 10.2266 22.3376 10.0693 22.6611 9.86426C22.9391 9.69108 23.1943 9.47689 23.4268 9.22168C23.6592 8.96191 23.862 8.67936 24.0352 8.37402C24.2174 8.03223 24.3587 7.65625 24.459 7.24609C24.5592 6.83594 24.6094 6.40072 24.6094 5.94043V5.12012C24.6094 4.6416 24.5547 4.19043 24.4453 3.7666C24.3405 3.34277 24.1901 2.9554 23.9941 2.60449C23.8255 2.31738 23.6273 2.05306 23.3994 1.81152C23.1761 1.56543 22.9209 1.35807 22.6338 1.18945C22.3057 0.984375 21.9411 0.827148 21.54 0.717773C21.139 0.603841 20.7083 0.546875 20.248 0.546875L17.6709 0.546875L17.6709 10.5ZM19.6055 2.10547H20.248C20.4805 2.10547 20.6947 2.13281 20.8906 2.1875C21.0911 2.23763 21.2734 2.31055 21.4375 2.40625C21.6517 2.53385 21.8385 2.69792 21.998 2.89844C22.1621 3.09896 22.2943 3.32682 22.3945 3.58203C22.4766 3.79622 22.5381 4.0332 22.5791 4.29297C22.6247 4.54818 22.6475 4.81934 22.6475 5.10645V5.94043C22.6475 6.24577 22.6247 6.5306 22.5791 6.79492C22.5381 7.05469 22.4766 7.29167 22.3945 7.50586C22.2943 7.75195 22.1735 7.96842 22.0322 8.15527C21.8955 8.33757 21.7406 8.48796 21.5674 8.60645C21.3988 8.72038 21.2119 8.80697 21.0068 8.86621C20.8018 8.92546 20.5807 8.95508 20.3437 8.95508H19.6055L19.6055 2.10547Z" fill="#757575"></path>
						</svg>
						18 M</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="bg-white p-70">
	<div class="container mp-0">
		<div class=" text-center">
			<h1 class="c-black fs-48 plr-13 mb-4 mp-0 text-uppercase">Empowering Communities, Builing Futures</h1>
			<p class="fs-18 c-black plr-13 mb-4 pb-4 mp-0 font-saans">Renowned for iconic developments and exceptional craftsmanship, DAMAC Properties blends elegance, innovation, and world-class amenities. With a presence in the UAE, Saudi Arabia, Qatar, and beyond, its portfolio of luxury residential, commercial, and leisure properties sets a global standard for excellence.</p>
		</div>
		
		<div class="row p-0 m-0">
			<div class="col-12 col-md-5 p-0">
				<div class="row p-0 m-0">
					<div class="col-6 p-0">
						<div class="landing-box-2">
							<div class="pr-15 pl-16 text-center">
								<img src="https://v.fastcdn.co/u/a43967b2/65306709-0-planning-and-progres.svg" class="w-50">
								<p class="c-black fs-16 mt-2 mb-2 font-saans">48,000+</p>
							</div>
						</div>
					</div>
					
					<div class="col-6 p-0">
						<div class="landing-box-2">
							<div class="pr-15 pl-16 text-center">
								<img src="https://v.fastcdn.co/u/a43967b2/65306709-0-planning-and-progres.svg" class="w-50">
								<p class="c-black fs-16 mt-2 mb-2 font-saans">48,000+</p>
							</div>
						</div>
					</div>
					
					<div class="col-6 p-0">
						<div class="landing-box-2">
							<div class="pr-15 pl-16 text-center">
								<img src="https://v.fastcdn.co/u/a43967b2/65306709-0-planning-and-progres.svg" class="w-50">
								<p class="c-black fs-16 mt-2 mb-2 font-saans">48,000+</p>
							</div>
						</div>
					</div>
					
					<div class="col-6 p-0">
						<div class="landing-box-2">
							<div class="pr-15 pl-16 text-center">
								<img src="https://v.fastcdn.co/u/a43967b2/65306709-0-planning-and-progres.svg" class="w-50">
								<p class="c-black fs-16 mt-2 mb-2 font-saans">48,000+</p>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<div class="col-12 col-md-7 p-0">
				<div class="pl-50 text-center mpl-0">
					<img src="https://stage.acasa.ae/public/assets/img/Frame%201211.webp" class="w-100">
				</div>
			</div>
		</div>
	</div>
</section>

<!--<section class="bg-white p-0 mpt-50 mpb-50">
	<div class="container mp-0">
		<div class="row p-0 m-0">
			<div class="col-12 col-md-7 mp-0" style="padding: 70px 50px;">
				<div class="row p-0 m-0">
					<h1 class="c-black fs-48 mb-4 mp-0 text-uppercase">Empowering Communities, Builing Futures</h1>
					
					<div class="col-6 col-md-4 p-0">
						<div class="landing-box-2">
							<div class="pr-15 pl-16 text-center">
								<img src="https://v.fastcdn.co/u/a43967b2/65306709-0-planning-and-progres.svg" class="w-50">
								<p class="c-black fs-16 mt-2 mb-2 font-saans">48,000+</p>
							</div>
						</div>
					</div>
					
					<div class="col-6 col-md-4 p-0">
						<div class="landing-box-2">
							<div class="pr-15 pl-16 text-center">
								<img src="https://v.fastcdn.co/u/a43967b2/65306709-0-planning-and-progres.svg" class="w-50">
								<p class="c-black fs-16 mt-2 mb-2 font-saans">48,000+</p>
							</div>
						</div>
					</div>
					
					<div class="col-6 col-md-4 p-0">
						<div class="landing-box-2">
							<div class="pr-15 pl-16 text-center">
								<img src="https://v.fastcdn.co/u/a43967b2/65306709-0-planning-and-progres.svg" class="w-50">
								<p class="c-black fs-16 mt-2 mb-2 font-saans">48,000+</p>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<div class="col-12 col-md-5 pl-0 pr-70 mpr-0">
				<div class="text-center">
					<img src="https://stage.acasa.ae/public/assets/img/Frame%201211.webp" class="w-100">
				</div>
			</div>
		</div>
	</div>
</section>-->

<section class="bg-white tour-container p-70">
	<div class="container mp-0">
		<div class="row p-0 m-0">
			<div class="col-12 col-md-6 pl-0 pr-0" style="background: url('https://stage.acasa.ae/public/assets/img/Frame%201211.webp')">
				<img src="https://stage.acasa.ae/public/assets/img/Frame%201211.webp" class="m-show-only w-100">
			</div>
			<div class="col-12 col-md-6 pl-70 pr-0 mmt-30 mpl-0">
				<h1 class="c-black fs-54 mb-4 mp-0 text-uppercase">Let's Connect</h1>
				<p class="fs-21 c-black mb-4 mp-0 font-saans">A Casa is all set to help you find a dream home in Dubai.</p>
				
				{!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'id'=>'agent_contact_form')) !!}
				<input type="hidden" name="property_id" value="{{(!empty($projects->id))? $projects->id:''}}">
				<input type="hidden" name="agent_id" value="{{(!empty($projects->agent_id))? $projects->agent_id : ''}}">
				<input type="hidden" name="item_type" value="project">
				<input type="hidden" name="type" value="request_info">
				<div class="row p-0 m-0 mt-2">
				<div class="col-12 col-md-6 form-control border-0 w-50 mw-100 pr-7 pl-0 mpr-0">
					<!--<label>First Name <span style="color:#D09125;">*</span></label>-->
					<input type="text" class="form-control" id="name_focus" name="name" value="{{old('name')}}" placeholder="First Name *" style="border-radius: 4px !important;" required> 
				</div>
				<div class="col-12 col-md-6 form-control border-0 w-50 mw-100 pl-7 pr-0 mpl-0">
					<!--<label>Last Name <span style="color:#D09125;">*</span></label>-->
					<input type="text" class="form-control" id="name_focus" name="name" value="{{old('name')}}" placeholder="Last Name *" style="border-radius: 4px !important;" required> 
				</div>
				</div>
				<div class="form-control border-0 pl-0 pr-0">
					<!--<label>Phone Number <span style="color:#D09125;">*</span></label>-->
					<input type="text" class="form-control" id="phone_1" name="phone" value="{{old('phone')}}" placeholder="Enter your phone number *" style="border-radius: 4px !important;" required>
					<span id="valid-msg1" class="hide"></span>
					<span id="error-msg1" class="hide"></span>
				</div>
				<div class="form-control border-0 pl-0 pr-0">
					<!--<label>Email address<span style="color:#D09125;">*</span></label>-->
					<input type="email" class="form-control" name="email" value="{{old('email')}}" placeholder="Enter your email address *" style="border-radius: 4px !important;" required> 
				</div>
				
				<div class="form-control border-0 pl-0 pr-0">
					<!--<label>Your Message <span style="color:#D09125;">*</span></label>-->
					<textarea class="form-control" id="message" name="message" placeholder="Enter your message*" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height:60px; border-radius: 4px !important;" required><?php echo old('message'); ?></textarea>
				</div>
				<div class="form-control border-0 p-0">
				<div class="form-check pb-20">
					<input type="checkbox" class="form-check-input" name="term" checked value="1" id="agreed" required>
					<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="text-black">Terms & Conditions</a> and <a href="{{url('/privacy-policy')}}" class="text-black">Privacy Policy</a></label>
				</div>
				</div>
				<div class="form-control border-0 pb-0 pl-0 pr-0">
					<button type="submit" class="btn-black btn w-100 mw-full mp-37">REQUEST FOR INFO</button>
				</div>
				{!! Form::close() !!}
			</div>
		</div>
		</div>
	</div>
</section>

<!-- Footer -->
<section class="bg-black p-70">
	<div class="container mp-0">
		<div class="text-center mmb-30">
			<div style="min-height:30px;">
				<svg id="footer-logo" width="120" height="26" viewBox="0 0 192 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M171.899 0.628174L187.48 40.7953C188.119 42.413 188.842 43.4986 189.651 44.0521C190.46 44.563 191.205 44.8397 191.886 44.8822V46.1594C191.035 46.0743 189.992 46.0317 188.757 46.0317C187.523 45.9891 186.288 45.9678 185.053 45.9678C183.393 45.9678 181.839 45.9891 180.392 46.0317C178.944 46.0317 177.774 46.0743 176.88 46.1594V44.8822C179.051 44.7971 180.434 44.4352 181.03 43.7966C181.626 43.1155 181.499 41.6893 180.647 39.5181L168.769 7.78035L169.791 6.95019L158.68 35.8143C157.786 38.1132 157.36 39.9226 157.403 41.2423C157.445 42.5195 157.935 43.4348 158.871 43.9882C159.808 44.5417 161.17 44.8397 162.958 44.8822V46.1594C161.766 46.0743 160.51 46.0317 159.191 46.0317C157.914 45.9891 156.721 45.9678 155.615 45.9678C154.55 45.9678 153.635 45.9891 152.869 46.0317C152.145 46.0317 151.464 46.0743 150.825 46.1594V44.8822C151.677 44.6694 152.549 44.1798 153.443 43.4135C154.337 42.6046 155.146 41.2423 155.87 39.3265L170.877 0.628174C171.047 0.628174 171.217 0.628174 171.388 0.628174C171.558 0.628174 171.728 0.628174 171.899 0.628174ZM179.689 27.7681V29.0453H160.659L161.298 27.7681H179.689Z" fill="white"></path><path d="M138.235 0.244995C140.364 0.244995 141.981 0.500431 143.088 1.0113C144.195 1.4796 145.174 2.01175 146.026 2.60777C146.537 2.90578 146.941 3.13992 147.239 3.31021C147.58 3.43793 147.899 3.50179 148.197 3.50179C148.878 3.50179 149.346 2.56519 149.602 0.692008H151.07C151.028 1.41574 150.964 2.28847 150.879 3.31021C150.836 4.28938 150.794 5.60913 150.751 7.26945C150.751 8.88721 150.751 11.0371 150.751 13.7192H149.282C149.155 11.6757 148.708 9.71737 147.941 7.84418C147.175 5.97099 146.047 4.43838 144.557 3.24635C143.109 2.05432 141.194 1.45831 138.81 1.45831C136.553 1.45831 134.68 2.13947 133.19 3.50179C131.743 4.86411 131.019 6.65215 131.019 8.86592C131.019 10.7817 131.508 12.3994 132.488 13.7192C133.467 14.9964 134.765 16.1671 136.383 17.2314C138.043 18.2531 139.831 19.36 141.747 20.5521C143.961 21.9144 145.919 23.2767 147.622 24.639C149.368 25.9588 150.73 27.4275 151.709 29.0453C152.731 30.663 153.242 32.6213 153.242 34.9203C153.242 37.6449 152.624 39.9012 151.39 41.6893C150.155 43.4773 148.516 44.8184 146.473 45.7124C144.429 46.6064 142.173 47.0534 139.704 47.0534C137.447 47.0534 135.659 46.798 134.34 46.2871C133.02 45.7762 131.892 45.2441 130.955 44.6906C130.018 44.0946 129.295 43.7966 128.784 43.7966C128.103 43.7966 127.634 44.7332 127.379 46.6064H125.91C125.995 45.7124 126.038 44.6694 126.038 43.4773C126.08 42.2427 126.102 40.6463 126.102 38.6879C126.144 36.7296 126.166 34.2604 126.166 31.2803H127.634C127.805 33.8347 128.273 36.2187 129.039 38.4325C129.848 40.6463 131.061 42.4343 132.679 43.7966C134.34 45.1164 136.532 45.7762 139.257 45.7762C141.343 45.7762 143.237 45.1164 144.94 43.7966C146.686 42.4343 147.558 40.2631 147.558 37.283C147.558 34.6861 146.643 32.5362 144.812 30.8333C142.982 29.1304 140.576 27.3849 137.596 25.5969C135.595 24.3623 133.722 23.1064 131.977 21.8292C130.231 20.5521 128.826 19.0833 127.762 17.423C126.74 15.7201 126.229 13.6766 126.229 11.2926C126.229 8.78078 126.783 6.71601 127.89 5.09826C129.039 3.43793 130.529 2.22461 132.36 1.45831C134.19 0.649433 136.149 0.244995 138.235 0.244995Z" fill="white"></path><path d="M107.079 0.628174L122.661 40.7953C123.299 42.413 124.023 43.4986 124.832 44.0521C125.641 44.563 126.386 44.8397 127.067 44.8822V46.1594C126.216 46.0743 125.173 46.0317 123.938 46.0317C122.703 45.9891 121.469 45.9678 120.234 45.9678C118.574 45.9678 117.02 45.9891 115.572 46.0317C114.125 46.0317 112.954 46.0743 112.06 46.1594V44.8822C114.231 44.7971 115.615 44.4352 116.211 43.7966C116.807 43.1155 116.679 41.6893 115.828 39.5181L103.95 7.78035L104.972 6.95019L93.8605 35.8143C92.9665 38.1132 92.5407 39.9226 92.5833 41.2423C92.6259 42.5195 93.1155 43.4348 94.0521 43.9882C94.9887 44.5417 96.351 44.8397 98.139 44.8822V46.1594C96.947 46.0743 95.6911 46.0317 94.3713 46.0317C93.0942 45.9891 91.9021 45.9678 90.7953 45.9678C89.731 45.9678 88.8156 45.9891 88.0493 46.0317C87.3256 46.0317 86.6444 46.0743 86.0059 46.1594V44.8822C86.8573 44.6694 87.73 44.1798 88.6241 43.4135C89.5181 42.6046 90.327 41.2423 91.0507 39.3265L106.057 0.628174C106.228 0.628174 106.398 0.628174 106.568 0.628174C106.739 0.628174 106.909 0.628174 107.079 0.628174ZM114.87 27.7681V29.0453H95.8401L96.4787 27.7681H114.87Z" fill="white"></path><path d="M70.9687 0.0534668C73.7785 0.0534668 76.0774 0.479192 77.8654 1.33064C79.696 2.13952 81.3138 3.0974 82.7187 4.20429C83.5701 4.84287 84.2087 4.92801 84.6344 4.45972C85.1027 3.94885 85.422 2.77811 85.5923 0.947492H87.0611C86.9759 2.52267 86.9121 4.43843 86.8695 6.69477C86.8269 8.95111 86.8056 11.9312 86.8056 15.635H85.3369C85.0389 13.8044 84.7622 12.3569 84.5067 11.2926C84.2513 10.1857 83.932 9.24912 83.5489 8.48281C83.2083 7.71651 82.74 6.95021 82.144 6.1839C80.8242 4.43843 79.1639 3.18254 77.163 2.41624C75.1621 1.60736 73.0547 1.20292 70.841 1.20292C68.7549 1.20292 66.8604 1.73508 65.1575 2.79939C63.4972 3.82113 62.0498 5.31117 60.8152 7.2695C59.6231 9.22783 58.6865 11.5906 58.0054 14.3578C57.3668 17.125 57.0475 20.2328 57.0475 23.6812C57.0475 27.2573 57.4094 30.4289 58.1331 33.1961C58.8568 35.9208 59.8573 38.2197 61.1344 40.0929C62.4542 41.9661 63.9868 43.3922 65.7323 44.3714C67.5203 45.308 69.4361 45.7763 71.4796 45.7763C73.3953 45.7763 75.3962 45.3931 77.4823 44.6268C79.5683 43.8605 81.2074 42.6259 82.3994 40.923C83.336 39.6884 83.9746 38.3474 84.3152 36.8999C84.6983 35.4525 85.0389 33.4303 85.3369 30.8334H86.8056C86.8056 34.7074 86.8269 37.8365 86.8695 40.2206C86.9121 42.5621 86.9759 44.5417 87.0611 46.1594H85.5923C85.422 44.3288 85.124 43.1794 84.6983 42.7111C84.3152 42.2428 83.6553 42.3066 82.7187 42.9026C81.1435 44.0095 79.4619 44.9887 77.6738 45.8401C75.9284 46.649 73.672 47.0535 70.9048 47.0535C66.8604 47.0535 63.3056 46.1382 60.2404 44.3075C57.2178 42.4769 54.855 39.8374 53.1521 36.3891C51.4918 32.9407 50.6616 28.7899 50.6616 23.9366C50.6616 19.1685 51.5344 14.9964 53.2798 11.4203C55.0253 7.84423 57.4094 5.05573 60.432 3.05483C63.4972 1.05392 67.0094 0.0534668 70.9687 0.0534668Z" fill="white"></path><path d="M21.3566 0.628174L36.9381 40.7953C37.5767 42.413 38.3004 43.4986 39.1093 44.0521C39.9182 44.563 40.6632 44.8397 41.3443 44.8822V46.1594C40.4929 46.0743 39.4499 46.0317 38.2153 46.0317C36.9807 45.9891 35.7461 45.9678 34.5115 45.9678C32.8511 45.9678 31.2972 45.9891 29.8498 46.0317C28.4023 46.0317 27.2316 46.0743 26.3375 46.1594V44.8822C28.5087 44.7971 29.8924 44.4352 30.4884 43.7966C31.0844 43.1155 30.9567 41.6893 30.1052 39.5181L18.2275 7.78035L19.2492 6.95019L8.13782 35.8143C7.2438 38.1132 6.81808 39.9226 6.86065 41.2423C6.90322 42.5195 7.3928 43.4348 8.3294 43.9882C9.26599 44.5417 10.6283 44.8397 12.4164 44.8822V46.1594C11.2243 46.0743 9.96844 46.0317 8.64869 46.0317C7.37152 45.9891 6.17949 45.9678 5.0726 45.9678C4.00829 45.9678 3.09299 45.9891 2.32668 46.0317C1.60295 46.0317 0.92179 46.0743 0.283203 46.1594V44.8822C1.13465 44.6694 2.00739 44.1798 2.90141 43.4135C3.79543 42.6046 4.60431 41.2423 5.32804 39.3265L20.3348 0.628174C20.5051 0.628174 20.6754 0.628174 20.8457 0.628174C21.016 0.628174 21.1863 0.628174 21.3566 0.628174ZM29.1473 27.7681V29.0453H10.1174L10.756 27.7681H29.1473Z" fill="white"></path></svg>
			</div>
		</div>
		
		<div class="row p-0 m-0 footer-border">
			<div class="col-12 col-md-6 p-0">
				<div class="p-0-120 text-start mp-0">
					<p class="c-ff fs-36 mt-2 mb-4 text-uppercase pb-1" style="border-bottom: 2px solid #fff;">Details</p>
					
					<div class="d-flex p-0 m-0" style="align-items: center;">
						<svg xmlns="http://www.w3.org/2000/svg" style="margin-right: 12px;" width="22px" height="22px" viewBox="0 0 24 24" fill="none" class="contain-image"><path d="M21 10C21 17 12 23 12 23C12 23 3 17 3 10C3 7.61305 3.94821 5.32387 5.63604 3.63604C7.32387 1.94821 9.61305 1 12 1C14.3869 1 16.6761 1.94821 18.364 3.63604C20.0518 5.32387 21 7.61305 21 10Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M12 13C13.6569 13 15 11.6569 15 10C15 8.34315 13.6569 7 12 7C10.3431 7 9 8.34315 9 10C9 11.6569 10.3431 13 12 13Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
						<p class="c-ff fs-15 mb-0 mt-0 fw-400 pb-0 font-saans">
							RNA RESOURCES BUILDING <br> Al Qouz Third 104-0 – Dubai
						</p>
					</div>
					
					<div class="d-flex pt-3 m-0" style="align-items: center;">
						<svg xmlns="http://www.w3.org/2000/svg" style="margin-right: 12px;" width="22px" height="22px" viewBox="0 0 24 24" fill="none" class="contain-image"><path d="M21.9999 16.9201V19.9201C22.0011 20.1986 21.944 20.4743 21.8324 20.7294C21.7209 20.9846 21.5572 21.2137 21.352 21.402C21.1468 21.5902 20.9045 21.7336 20.6407 21.8228C20.3769 21.912 20.0973 21.9452 19.8199 21.9201C16.7428 21.5857 13.7869 20.5342 11.1899 18.8501C8.77376 17.3148 6.72527 15.2663 5.18993 12.8501C3.49991 10.2413 2.44818 7.27109 2.11993 4.1801C2.09494 3.90356 2.12781 3.62486 2.21643 3.36172C2.30506 3.09859 2.4475 2.85679 2.6347 2.65172C2.82189 2.44665 3.04974 2.28281 3.30372 2.17062C3.55771 2.05843 3.83227 2.00036 4.10993 2.0001H7.10993C7.59524 1.99532 8.06572 2.16718 8.43369 2.48363C8.80166 2.80008 9.04201 3.23954 9.10993 3.7201C9.23656 4.68016 9.47138 5.62282 9.80993 6.5301C9.94448 6.88802 9.9736 7.27701 9.89384 7.65098C9.81408 8.02494 9.6288 8.36821 9.35993 8.6401L8.08993 9.9101C9.51349 12.4136 11.5864 14.4865 14.0899 15.9101L15.3599 14.6401C15.6318 14.3712 15.9751 14.1859 16.3491 14.1062C16.723 14.0264 17.112 14.0556 17.4699 14.1901C18.3772 14.5286 19.3199 14.7635 20.2799 14.8901C20.7657 14.9586 21.2093 15.2033 21.5265 15.5776C21.8436 15.9519 22.0121 16.4297 21.9999 16.9201Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
						<p class="c-ff fs-15 mb-0 mt-0 fw-400 pb-0 font-saans"><a href="tel:+971 58 164 5714" class="c-ff fs-15 mb-0 mt-0 fw-400 pb-0 font-saans link-detail">
							+971 58 164 5714
						</a></p>
					</div>
					
					<div class="d-flex pt-3 m-0" style="align-items: center;">
						<svg xmlns="http://www.w3.org/2000/svg" style="margin-right: 12px;" width="22px" height="22px" viewBox="0 0 24 24" fill="none" class="contain-image"><path d="M22 6C22 4.9 21.1 4 20 4H4C2.9 4 2 4.9 2 6M22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6M22 6L12 13L2 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
						<p class="c-ff fs-15 mb-0 mt-0 fw-400 pb-0 font-saans"><a href="mailto:marketing@acasa.ae" class="c-ff fs-15 mb-0 mt-0 fw-400 pb-0 font-saans link-detail">
							marketing@acasa.ae
						</a></p>
					</div>
				</div>
			</div>
			
			<div class="col-12 col-md-6 p-0 mmt-30">
				<div class="p-0-120 text-start mp-0">
					<p class="c-ff fs-36 mt-2 mb-4 text-uppercase pb-1" style="border-bottom: 2px solid #fff;">Get In Touch</p>
					
				<a class="link text-white" style="" target="_blank" href="https://www.instagram.com/ae.acasa/"><img src="https://www.acasa.ae/public/assets/svg/Instagram.svg"> </a>
        		<a class="link text-white" style="margin-left:20px;" target="_blank" href="https://www.facebook.com/ae.acasa/"><img src="https://www.acasa.ae/public/assets/svg/Facebook.svg"> </a>
        		<a class="link text-white" style="margin-left:20px;" target="_blank" href="https://www.youtube.com/@ae_acasa"><img src="https://www.acasa.ae/public/assets/svg/Youtube.svg"> </a>
				<a class="link text-white" style="margin-left:20px;" target="_blank" href="https://www.linkedin.com/company/ae-acasa/"><img src="https://www.acasa.ae/public/assets/svg/Linkedin.svg" width="28px"> </a>
				<a class="link text-white" style="margin-left:20px;" target="_blank" href="https://www.threads.net/@ae.acasa"><img src="https://www.acasa.ae/public/assets/svg/threads.svg"> </a>
				<a class="link text-white" style="margin-left:20px;" target="_blank" href="https://twitter.com/ae_acasa">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="20" viewBox="0 0 24 20" fill="none"><path d="M23 1.00005C22.0424 1.67552 20.9821 2.19216 19.86 2.53005C19.2577 1.83756 18.4573 1.34674 17.567 1.12397C16.6767 0.901206 15.7395 0.957242 14.8821 1.2845C14.0247 1.61176 13.2884 2.19445 12.773 2.95376C12.2575 3.71308 11.9877 4.61238 12 5.53005V6.53005C10.2426 6.57561 8.50127 6.18586 6.93101 5.39549C5.36074 4.60513 4.01032 3.43868 3 2.00005C3 2.00005 -1 11 8 15C5.94053 16.398 3.48716 17.099 1 17C10 22 21 17 21 5.50005C20.9991 5.2215 20.9723 4.94364 20.92 4.67005C21.9406 3.66354 22.6608 2.39276 23 1.00005Z" stroke="#CBCBCB" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg> 
				</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Modal -->
                    <div class="modal fade mpr-0 mpl-0" id="request_info_inquire" role="dialog">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header pb-0">
                                  <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                                  <h1 class="c-black fs-48 mp-0">DOWNLOAD BROUCHURE</h1>
                                </div>
								  <p class="fs-14 c-black mb-2 mp-0">Please provide your details and submit the form to be able to download the project's brochure</p>
                                {!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'id'=>'agent_contact_form')) !!}
                                <div class="modal-body pl-0 pr-0 pt-2">
                                    <?php /*
                                    <div class="details-list border-0">
                                        <ul class="list p-0 style-0">
                                        <li><span>Project Name :</span> {{ (!empty($property->property_name))? $property->property_name : ''}}</li>
                                        <li><span>refrence # :</span> {{$project_type}}{{$property->id}}</li>
                                        <li><span>Location :</span> {{ (!empty($property->community_id))? get_sub_community_data($property->community_id)->name.',' : ''}}</li>
                                        <li><span>Price :</span> {{$price}}</li>
                                        </ul> 
                                   </div>
                            		<input type="hidden" name="property_id" value="{{(!empty($property->id))? $property->id:''}}">
                            		<input type="hidden" name="agent_id" value="{{(!empty($property->agent_id))? $property->agent_id : ''}}">
                            		*/ ?>
                                    <input type="hidden" name="item_type" value="property">
                        	        <input type="hidden" name="type" value="enquire">
									<div class="row m-0 p-0">
                            		<div class="form-control border-0 pr-7 pl-0 w-50 mw-100 mpr-0">
                            		<input type="text" class="form-control" placeholder="First Name *" name="name" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode == 32)" required> 
                            		@if ($errors->has('name'))
                            			<span style="color:#fb0303">
                            				{{ $errors->first('name') }}
                            			</span> 
                            		@endif
                            		</div>
									<div class="form-control border-0 pr-0 pl-7 w-50 mw-100 mpl-0">
                            		<input type="text" class="form-control" placeholder="Last Name *" name="name" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode == 32)" required> 
                            		@if ($errors->has('name'))
                            			<span style="color:#fb0303">
                            				{{ $errors->first('name') }}
                            			</span> 
                            		@endif
                            		</div>
                            		<div class="form-control border-0 pr-7 pl-0 w-50 mw-100 mpr-0">
                            		<input type="email" class="form-control" placeholder="Email *" name="email" required> 
                            		@if ($errors->has('email'))
                            			<span style="color:#fb0303">
                            				{{ $errors->first('email') }}
                            			</span> 
                            		@endif
                            		</div>
                            		<div class="form-control border-0 pr-0 pl-7 w-50 mw-100 mpl-0">
                            		<input type="text" class="form-control" id="phone_compare" name="phone" placeholder="Phone *" maxlength="10" style="margin-bottom: 0px !important;" required>
									<span id="valid-msg" class="hide"></span>
									<span id="error-msg" class="hide"></span>
                            		</div>
                            		<div class="form-control border-0 pr-0 pl-0">
                            		<textarea class="form-control" id="message" name="message" placeholder="Your Message *" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height: 100px;" required></textarea>
                            		@if ($errors->has('message'))
                            			<span style="color:#fb0303">
                            				{{ $errors->first('message') }}
                            			</span>
                            			<br> 
                            		@endif
                            		</div>
                                </div>
                                </div>
                                <div class="modal-footer pl-0 pr-0">
                                    <button type="submit" class="btn-black btn">DOWNLOAD BROUCHURE <svg style="margin-left: 10px;" width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#fff" stroke-width="0.00024000000000000003"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M18.22 20.75H5.78C5.43322 20.7359 5.09262 20.6535 4.77771 20.5075C4.4628 20.3616 4.17975 20.155 3.94476 19.8996C3.70977 19.6442 3.52745 19.3449 3.40824 19.019C3.28903 18.693 3.23525 18.3468 3.25 18V15C3.25 14.8011 3.32902 14.6103 3.46967 14.4697C3.61033 14.329 3.80109 14.25 4 14.25C4.19892 14.25 4.38968 14.329 4.53033 14.4697C4.67099 14.6103 4.75 14.8011 4.75 15V18C4.72419 18.2969 4.81365 18.5924 4.99984 18.8251C5.18602 19.0579 5.45465 19.21 5.75 19.25H18.22C18.5154 19.21 18.784 19.0579 18.9702 18.8251C19.1564 18.5924 19.2458 18.2969 19.22 18V15C19.22 14.8011 19.299 14.6103 19.4397 14.4697C19.5803 14.329 19.7711 14.25 19.97 14.25C20.1689 14.25 20.3597 14.329 20.5003 14.4697C20.641 14.6103 20.72 14.8011 20.72 15V18C20.75 18.6954 20.5041 19.3744 20.0359 19.8894C19.5677 20.4045 18.9151 20.7137 18.22 20.75Z" fill="#fff"></path> <path d="M12 15.75C11.9015 15.7504 11.8038 15.7312 11.7128 15.6934C11.6218 15.6557 11.5392 15.6001 11.47 15.53L7.47 11.53C7.33752 11.3878 7.2654 11.1997 7.26882 11.0054C7.27225 10.8111 7.35096 10.6258 7.48838 10.4883C7.62579 10.3509 7.81118 10.2722 8.00548 10.2688C8.19978 10.2654 8.38782 10.3375 8.53 10.47L12 13.94L15.47 10.47C15.6122 10.3375 15.8002 10.2654 15.9945 10.2688C16.1888 10.2722 16.3742 10.3509 16.5116 10.4883C16.649 10.6258 16.7277 10.8111 16.7312 11.0054C16.7346 11.1997 16.6625 11.3878 16.53 11.53L12.53 15.53C12.4608 15.6001 12.3782 15.6557 12.2872 15.6934C12.1962 15.7312 12.0985 15.7504 12 15.75Z" fill="#fff"></path> <path d="M12 15.75C11.8019 15.7474 11.6126 15.6676 11.4725 15.5275C11.3324 15.3874 11.2526 15.1981 11.25 15V4C11.25 3.80109 11.329 3.61032 11.4697 3.46967C11.6103 3.32902 11.8011 3.25 12 3.25C12.1989 3.25 12.3897 3.32902 12.5303 3.46967C12.671 3.61032 12.75 3.80109 12.75 4V15C12.7474 15.1981 12.6676 15.3874 12.5275 15.5275C12.3874 15.6676 12.1981 15.7474 12 15.75Z" fill="#fff"></path> </g></svg></button>
									<!--<button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>-->
                                </div>
                                {!! Form::close() !!}
                            </div>
                        </div>
                    </div>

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
</body>
</html>