<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>{{getcong('site_name')}} | Job Apply</title>
</head>
<style>
body {
	font-size: 14px;
	font-family: 'Inter', sans-serif !important;
}
</style>
<body>
<table border="0" cellpadding="0" cellspacing="0" width="595px" style="margin:0 auto;padding:24px 0px;">
 <tr style="border:0">
  <td style="text-align:left">   
   	<a href="{{ url('/') }}" target="_blank">
		<img src="{{ URL::asset('public/assets/logo.webp') }}" alt="{{getcong('site_name')}}" style="width:120px;height:30px;">
	</a>

  </td>
 </tr>
 <tr style="border:0">
  <td style="padding-top: 48px;padding-bottom: 32px; border-bottom: 1px solid #EEE;">
	<h6 style="color: #545454;font-size:16px;line-height:24px;font-weight:400;font-family: 'Inter', sans-serif; margin-top: 0px;margin-bottom: 30px;">Hi @if(!empty($name)){{ucfirst($name)}} @else {{'Valued Customer'}} @endif,</h6>
	<p style="color: #545454;font-size:16px;line-height:24px;font-weight:400;font-family: 'Inter', sans-serif; margin-top: 0px;margin-bottom: 30px;">We have received your application for the role of Product Designer (Remote).</p>
	<p style="color: #545454;font-size:16px;line-height:24px;font-weight:400;font-family: 'Inter', sans-serif; margin-top: 0px;margin-bottom: 30px;">Our hiring team is currently in the process of reviewing all applications. The team will get in touch with you soon if they find your profile relevant for the role.</p>
	<p style="color: #545454;font-size:16px;line-height:24px;font-weight:400;font-family: 'Inter', sans-serif; margin-top: 0px;margin-bottom: 30px;">Thank you again for your interest in Acasa.</p>
	<p style="color: #545454;font-size:16px;line-height:24px;font-weight:400;font-family: 'Inter', sans-serif; margin-top: 0px;margin-bottom: 0px;">Regards,<br>Acasa | Hiring Team</p>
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
</table>
 <!--<p style="font-size: 13px;text-align: right;margin-top: 10px;position: relative;right: 27.5%;">&copy; {{getcong('site_name')}}</p>-->
</body>
</html>



