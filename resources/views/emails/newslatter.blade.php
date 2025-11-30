<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Newsletter | {{getcong('site_name')}}</title>
</head>
<style>
body {
	font-size: 14px;
	font-family: 'Inter', sans-serif !important;
}
/* Define a class for the dot-list */
.dot-list {
    list-style: none; /* Remove default list style */
    padding-left: 20px; /* Add some left padding to make space for the dots */
    font-family: 'Inter', sans-serif;Font-weight:400;font-size:16px;line-height:24px;color: #545454;
}

/* Define a pseudo-element (::before) to create the dots */
.dot-list li::before {
    content: "\2022"; /* Unicode bullet character (•) */
    color: #000; /* Color of the dots */
    font-size: 12px; /* Adjust the size of the dots if needed */
    margin-right: 10px; /* Add some spacing between the dot and text */
    display: inline-block; /* Ensure the dot is inline with the text */
}

.gs li {
    margin-left: -27px !important;
    font-family: 'Inter', sans-serif;
    Font-weight: 400;
    font-size: 16px;
    line-height: 24px;
    color: #545454;
}
.ii a{color: #545454 !important;}
</style>
<body>
<table border="0" cellpadding="0" cellspacing="0" width="610px" style="margin:0 auto;padding:24px 0px;">
 <tr style="border:0">
  <td style="text-align:left">   
   <a href="{{ url('/')}}" target="_blank">
		<img src="{{URL::asset('public/assets/logo.webp')}}" alt="{{getcong('site_name')}}" style="width:120px;height:30px;">
	</a>
  </td>
 </tr>

 <tr> 
 <td style="padding-top: 48px;">
  <img src="{{ URL::asset('public/assets/Newsletter-amico.png') }}" alt="">
 </td>
 </tr>
 
 <tr>
   <td style="padding-top: 32px; border-bottom: 1px solid #EEE; padding-bottom: 32px;">
 <h6 style="color: #545454;font-size:16px;line-height:24px;font-weight:700;font-family: 'Inter', sans-serif; margin-top: 0px;margin-bottom: 30px;">Dear @if(!empty($name)){{ucfirst($name)}} @else {{'Valued customer'}} @endif,</h6>
  <p style="color: #545454;font-size:16px;line-height:24px;font-weight:400;font-family: 'Inter', sans-serif; margin-top: 0px;margin-bottom: 0px;"> 
    Thank you for Subscribe {{getcong('site_name')}} we will update you every time. Your Subscribe Email id : <a href="mailto:{{$email}}" target="_blank" style="color: #545454;">{{$email}}</a>.</p>
    <p style="color: #545454;font-size:16px;line-height:24px;font-weight:400;font-family: 'Inter', sans-serif; margin-top: 0px;margin-bottom: 0px;"> We'll be sending you the latest news, blogs, property details, and guides on a <br> regular basis. You can unsubscribe at any time by clicking the link at the bottom of any email.<br>
    In the meantime, here are a few things you can expect from our newsletter:</p>
    <ul class="dot-list" style="margin: 0px;">
      <li style="font-family: 'Inter', sans-serif;Font-weight:400;font-size:16px;line-height:24px;color: #545454;">Exclusive content that you won't find anywhere else</li>
      <li style="font-family: 'Inter', sans-serif;Font-weight:400;font-size:16px;line-height:24px;color: #545454;">Insights and advice from experts in the real estate industry</li>
      <li style="font-family: 'Inter', sans-serif;Font-weight:400;font-size:16px;line-height:24px;color: #545454;">Updates on the latest trends in the market</li>
      <li style="font-family: 'Inter', sans-serif;Font-weight:400;font-size:16px;line-height:24px;color: #545454;">Opportunities to connect with other real estate enthusiasts</li>
  </ul>

  <p style="color: #545454;font-size:16px;line-height:24px;font-weight:400;font-family: 'Inter', sans-serif; margin-top: 0px;margin-bottom: 0px;">  We hope you enjoy our newsletter! </p>
</td>
</tr>
 
 <tr>
	<td style="padding-top: 32px;padding-bottom: 32px; border-bottom: 1px solid #EEE;">
  <h5 style="font-family: 'Inter', sans-serif;Font-weight:600;font-size:24px;color: #141414; line-height: 32px; margin-top: 0px; margin-bottom: 4px;"> Need Help? </h5>
  <p style="font-family: 'Inter', sans-serif;Font-weight:400;font-size:16px;line-height:24px;color: #545454; margin: 0px;"> To get in touch with our customer team, you can either call us at {{getcong('contact_us_phone')}} or send an email to <a href="mailto:{{getcong('contact_us_email')}}" style="color: #545454 !important;">{{getcong('contact_us_email')}}</a> </p>
 </td>
 </tr>
 <tr>
	<td style="padding-top: 32px;">
	<center>
		<a href="{{getcong('social_insta')}}" style="margin-right: 30px; text-decoration: none;"><img src="{{ URL::asset('public/assets/Instagram(3).png') }}" alt=""></a>
		<a href="{{getcong('social_linkedin')}}" style="margin-right: 30px; text-decoration: none;"><img src="{{ URL::asset('public/assets/Instagram(2).png') }}" alt=""></a>
		<a href="{{getcong('social_facebook')}}" style="margin-right: 30px; text-decoration: none;"><img src="{{ URL::asset('public/assets/Instagram.png') }}" alt=""></a>
		<a href="{{getcong('social_twitter')}}" style="margin-right: 30px; text-decoration: none;"><img src="{{ URL::asset('public/assets/Twitter.png') }}" alt=""></a>
		<a href="{{getcong('social_youtube')}}" style="margin-right: 0px; text-decoration: none;"><img src="{{ URL::asset('public/assets/Youtube.png') }}" alt=""></a>
	</center>
	</td>
 </tr>
 
 {{-- <tr>
  <td style="line-height:20px">
   Thanks!
   <br />- {{getcong('site_name')}}
  </td>
 </tr> --}}

</table>

<!--<p style="font-size: 13px;text-align: right;margin-top: 10px;position: relative;right: 27.5%;">&copy; {{getcong('site_name')}}</p> -->
</body>
</html>

