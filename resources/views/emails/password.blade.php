<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>{{getcong('site_name')}} | Change Password</title>
</head>
<style>
body {
	font-size: 14px;
	font-family: 'Inter', sans-serif !important;
}
.ii a[href]{color: #545454;}
</style>
<body>
<table border="0" cellpadding="0" cellspacing="0" width="610px" style="margin:0 auto; padding:24px 0px;">
 <tr style="border:0">
  <td style="text-align:left">   
   <a href="{{ url('/') }}" target="_blank">
		<img src="{{ URL::asset('public/assets/logo.webp') }}" alt="{{getcong('site_name')}}" style="width:120px;height:30px;">
	</a>
  </td>
 </tr>
 <tr> 
 <td style="padding-top: 48px;">
	<center>
		<img src="{{ URL::asset('public/assets/reset-password.png') }}" alt="Reset Password">
	</center>
 </td>
 </tr>
 <tr>
  <td style="text-align:center;font-family: 'Inter', sans-serif; Font-weight:400;font-size:16px;line-height:24px;color: #545454; padding-top: 32px;">  Hi @if(!empty($name)){{$name}}@endif, </td> 
 </tr>
  <tr>
    <td style="text-align: center;font-family: 'Inter', sans-serif; font-weight:400;font-size:16px;line-height:24px;color: #545454;">
		Someone recently requested a password change for your account. If this was you, you can set a new password by clicking the link below:
    </td>
 </tr>
 <tr>
  <td style="border-bottom: 1px solid #EEE; padding-bottom: 40px; padding-top: 24px;">
	<center>
		<a href="{{ $url }}" style="background: #141414;font-size: 16px;text-align: center;color: #fff;border-radius: 100px;text-decoration:none;padding:8px 16px;">Reset Password</a>
	</center>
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
{{--  
 <tr>
  <td style="line-height:20px">
   Thanks!
   <br />- {{getcong('site_name')}}
  </td>
 </tr> --}}
</table>
 <!--<p style="font-size: 13px;text-align: right;margin-top: 10px;position: relative;right: 40.5%;">&copy; {{getcong('site_name')}}</p>-->
</body>
</html>

