<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>{{getcong('site_name')}} | {{(!empty($project_name))? $project_name : 'Enquiry'}}</title>
</head>
<style>
body {
	font-size: 14px;
	font-family: 'Inter', sans-serif !important;
}
</style>
<body>
<table border="0" cellpadding="0" cellspacing="0" width="610px" style="margin:0 auto;padding:24px 0px;">
 <tr style="border:0">
  <td style="text-align:left">   
	<a href="{{ url('/') }}" target="_blank" title="Acasa">
		<img src="{{URL::asset('public/assets/logo.webp')}}" alt="{{getcong('site_name')}}" style="width:120px;height:30px;">
	</a>
  </td>
 </tr>
 <tr style="border:0">
  <td style="padding-top: 48px;">
		<h6 style="color: #545454;font-size:16px;line-height:24px;font-weight:700;font-family: 'Inter', sans-serif; margin-top: 0px;margin-bottom: 30px;">Dear @if(!empty($name)){{ucfirst($name)}} @else {{'Valued Customer'}} @endif</h6>
		<p style="color: #545454;font-size:16px;line-height:24px;font-weight:400;font-family: 'Inter', sans-serif; margin-top: 0px;margin-bottom: 30px;"> Thank you for sharing your details with Acasa. We take pride in introducing <br>ourselves as premier property and real estate consultants.</p>
		<p style="color: #545454;font-size:16px;line-height:24px;font-weight:400;font-family: 'Inter', sans-serif; margin-top: 0px;margin-bottom: 16px;">Our Property Consultant will get in touch with you shortly, alternatively <br>you can write to us on <a href="mailto:{{getcong('contact_us_email')}}" style="color: #545454;">{{getcong('contact_us_email')}}</a> or call us on {{getcong('contact_us_phone')}}</p>
   </td>
 </tr>
 <tr>
  <img src="{{ URL::asset('public/assets/Frame-137.png') }}" alt="">
 </tr>
 <tr>
  <td style="padding-top: 16px; border-bottom: 1px solid #EEE; padding-bottom: 32px;">   
  <?php
    $listing_type = (!empty($data->listing_type))? $data->listing_type : '';
    $project_type = '';
    if($listing_type =='Rental'){
        $project_type = 'LR';
    }
    if($listing_type =='Resale'){
        $project_type = 'LS';
    }
    if($listing_type =='Off plan'){
        $project_type = 'LN';
    }
    if(!empty($data->created_at)){
        $c_date =  date("y", strtotime($data->created_at));
        $project_type = $project_type.''.$c_date;
    }
                        
  ?>
 
  {{-- @if(!empty($project_name))
  Thank you for submit the "{{$project_name}}" with following details:-
  @endif --}}
        @if(!empty($name))
			<p style="font-family: 'Inter', sans-serif;Font-weight:400;font-size:16px;line-height:24px;color: #545454;margin: 0px;"> Name: <span style="Font-weight:600;color: #545454;"> {{ucfirst($name)}} </span></p> 
		@endif
        @if(!empty($phone))
			<p style="font-family: 'Inter', sans-serif;Font-weight:400;font-size:16px;line-height:24px;color: #545454;margin: 0px;"> Phone: <span style="Font-weight:600;color: #545454;"> {{$phone}} </span></p> 
		@endif
        @if(!empty($email))
			<p style="font-family: 'Inter', sans-serif;Font-weight:400;font-size:16px;line-height:24px;color: #545454;margin: 0px;"> Email: <a href="mailto:{{$email}}" style="font-weight:600;color: #545454;text-decoration: none;"> {{$email}} </a></p> 
		@endif
        @if(!empty($project_name)) 
			<p style="font-family: 'Inter', sans-serif;Font-weight:400;font-size:16px;line-height:24px;color: #545454;margin: 0px;"> Property Name: <span style="Font-weight:600;color: #545454;"> {{$project_name}} </span></p> 
	   @endif
		@if(!empty($property_id))
			<p style="font-family: 'Inter', sans-serif;Font-weight:400;font-size:16px;line-height:24px;color: #545454;margin: 0px;"> Your Property id: <span style="Font-weight:600;color: #545454;"> {{$project_type}}{{$property_id}} </span></p> 
        @endif
       
        @if(!empty($your_message))
        <b>Message:</b> {{$your_message}}<br>
        @endif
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
 <!--<tr>
   <td style="line-height:20px">
   Thank you
   <br />- {{getcong('site_name')}}
  </td> 
 </tr>-->
</table>
 <!--<p style="font-size: 13px;text-align: right;margin-top: 10px;position: relative;right: 27.5%;">&copy; {{getcong('site_name')}}</p>-->
 
</body>
</html>

