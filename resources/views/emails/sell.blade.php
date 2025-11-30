<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>{{getcong('site_name')}} | Sell</title>
</head>
<style>
body {
	font-size: 14px;
	font-family: Arial, Helvetica, sans-serif;
}
}
</style>
<body>
<table border="0" cellpadding="0" cellspacing="0" width="60%" style="margin:0 auto;border:1px solid rgba(0, 0, 0, 0.2);padding:20px;">
 <tr style="border:0">
  <td style="text-align:center">   
   	<a href="{{ url('/') }}" target="_blank">
		<img src="{{ URL::asset('public/assets/logo.webp') }}" alt="{{getcong('site_name')}}" style="width:120px;height:30px;">
	</a>

  </td>
 </tr>
 <tr style="border:0">
  <td>
   Hi,
  </td>
 </tr>
 <tr>
  <td style="padding: 20px 0 30px 0;line-height:22px;">   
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
  @if(!empty($project_name))
  I want to sell my property with my following details.
  @endif
  <br><br>
        @if(!empty($name))
			<b>Name:</b> {{$name}}<br> 
        @endif
        @if(!empty($email))
			<b>Email:</b> {{$email}}<br> 
        @endif
        @if(!empty($mobile))
			<b>Mobile:</b> {{$mobile}}<br> 
        @endif
		@if(!empty($address))
			<b>Address:</b> {{$address}}<br> 
        @endif
        @if(!empty($city))
			<b>city:</b> {{$city}}<br>
        @endif
		@if(!empty($community))
			<b>Community:</b> {{$community}}<br> 
        @endif
        @if(!empty($idea_price))
        <b>Idea price:</b> {{$idea_price}}<br>
        @endif
		@if(!empty($bedrooms))
        <b>Bedrooms:</b> {{$bedrooms}}<br>
        @endif
		@if(!empty($sqr_ft))
        <b>Area:</b> {{$sqr_ft}}<br>
        @endif
		@if(!empty($building_name))
        <b>Building name:</b> {{$building_name}}<br>
        @endif
        @if(!empty($additional_info))
        <b>Message:</b> {{$additional_info}}<br>
        @endif
  </td>
 </tr>
  
 <tr>
  <td style="line-height:20px">
   Thank you
   <br />- {{getcong('site_name')}}
  </td>
 </tr>
</table>
 <p style="font-size: 13px;text-align: right;margin-top: 10px;position: relative;right: 27.5%;">&copy; {{getcong('site_name')}}</p>
</body>
</html>

