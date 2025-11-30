@extends("app") 
<?php
$ltype_s =(!empty($projects->occupancy))? $projects->occupancy : '';
$ltype= '';
if(!empty($projects->listing_type)){
    if($projects->listing_type =='Rental'){
        $ltype = 'For Rent';
    }
    if($projects->listing_type =='Resale'){
        $ltype = 'For Sale';
    }
    if($projects->listing_type =='Off plan'){
        $ltype = 'New Project';
    }
}

$bedrooms = bedroom($projects->bedroom , 0);
if(!empty($projects->area_size)){ $projects->area_size = $projects->area_size; }else{ $projects->area_size = 2; }
$asize_id = get_area_size_id($projects->area_size);

$area =$projects->area.' ';  
$area .= (!empty($asize_id->name))? $asize_id->name : ''; 
if($projects->area_end !=''){ 
    $area .=' To '. $projects->area_end .''. (!empty($asize_id->name))? $asize_id->name : ''; 
}

$project_name = '';
if(!empty($projects->sub_community_id)){
    $gpd = get_project_data($projects->sub_community_id);
    $project_name= (!empty($gpd->name))? $gpd->name : '';
}else if(!empty($projects->building)){
    $project_name = $projects->building;
}
function filter_tags($str, $bedrooms=null, $ltype=null, $project_name=null, $area=null){
    $str = stripslashes($str);
    $str = str_replace('[[{"id":100,"value":"bedrooms","title":""}]]', $bedrooms , $str);
    $str = str_replace('[[{"id":101,"value":"property_type","title":""}]]', $ltype , $str);
    $str = str_replace('[[{"id":102,"value":"project_name","title":""}]]', $project_name , $str);
    $str = str_replace('[[{"id":103,"value":"area","title":""}]]', $area , $str);
    return $str;
}
?>
@section('head_title', $projects->seo_title) 
@section('head_description', $projects->meta_description)
@section('head_keywords', $projects->keyword)
@section('head_url', Request::url())
@section('canonical_url', config('app.url').''.@$projects->property_slug)
@section("content")
<link rel="stylesheet" href="{{ URL::asset('public/assets/css/magnific-popup.css') }}">
<?php
$location = \App\Models\Property_locations::where(['property_id'=> $projects->id, 'type'=>'property'])->first();
$faci = \App\Models\Facilities::where(['property_id'=> $projects->id, 'type'=>'property'])->first();
$units = \App\Models\Units::where('module_id', $projects->id)->where('module_type', 'property')->whereNull('listing_ids')->get();
$sub_props = \App\Models\Units::where('module_id', $projects->id)->where('module_type', 'property')->whereNotNull('listing_ids')->first();
$pricing = \App\Models\Propertiesprices::where(['property_id'=> $projects->id, 'type'=>'property'])->first();
function formatDescription($desc) {
    if (preg_match('/^[A-Z].*\.$/', $desc)) {
        return "<p>$desc</p>";
    }
    return $desc;
}
?>
<style>
    /* Optional: Makes the sample page fill the window. */
    html,body {
        height: 100%;
        margin: 0;
        padding: 0;
    }
    #map{
      float: left;min-height:550px;
      height: 100%;
      width: 80%;
    }
    #sidebar {float:left;
      padding: 0;
      max-width: 20%;min-width: 20%;
      height: 550px;
      box-sizing: border-box;
      
    }
    #sidebar ul {
    list-style-type: none;
        padding: 0;
        overflow: scroll;
        margin: 0;min-height: 488px;
        max-height: 488px;
        overflow-x: hidden;
    }
    .map_load_place{width: 100%;
        font-size: 14px;
        background: #000;
        color: #fff;
        border: 0;
        padding: 8px;}
    #sidebar li {
      background-color: #f1f1f1;
      padding: 8px;
      text-overflow: ellipsis;
      white-space: nowrap;
      overflow: hidden;
      font-size: 14px;
      cursor: pointer;
    }
	.p_center{transform: translate(7%, -50%);}
	
	#read-more-sp1 {
    border: 1px solid #CBCBCB !important;
    width: auto;
    color: #141414;
    font-style: normal;
    font-weight: 600;
    font-size: 16px;
    line-height: 24px;
	}
    #sidebar li:nth-child(odd){background-color: #fcfcfc;}
    .bold{font-weight: bold !important;}
    .caps{text-transform:uppercase;}
    .pt-5{padding-top:5px;}
    .btn-black{background:#000;}
         /* End Map */
    .hidden{display:none !important;}
	.pt-8{padding-top:8px !important;}
	.pt-6{padding-top:6px !important;}
	.pr-64{padding-right:64px;}
	.pl-20{padding-left: 20px;}
	.pt-50{padding-top: 40px;}
	.p-36{padding: 11px 24px !important;}
	.light-btn{border: 1px solid #dee2e6 !important;}
	.btn-light{padding:3px 14px;border: 1px solid #CBCBCB !important;background: #F7F7F7 !important;border-radius: 100px;text-decoration: none;font-style: normal !important;font-weight: 400 !important;color: #141414 !important;font-size: 16px;line-height: 24px;}
	.pl-10{padding-left: 10px;}
	.h-hide-only{display: none;}
	.pt-11{padding-top: 11px;}
	.pt-18{padding-top: 18px;}
	.pt-30{padding-top: 30px;}
	.pb-18{padding-bottom: 18px;}
	.p-25{padding: 11px 14px;}
	.pt-35{padding-top:48px;}
	.fs-24{font-size: 24px !important;}
	.lh-32{line-height:32px;font-family: 'Inter';font-style: normal;font-weight: 600;color: #141414;}
	.bg-light-1{background: #ffffff; border: 1px solid #E2E2E2; border-radius: 4px; height: 100%; width: 100%;}
	.mb-20{margin-bottom: 20px;}
	.ml-4{margin-left: 4px;}
	.ml-8{margin-left: 8px !important;}
	.mt-n15{margin-top: -15px;}
	.ml-n12{margin-left: -12px;}
	.ml-n10{margin-left: -10px;}
	.btn-white-1{background: white !important;color: #141414 !important;font-size: 16px !important;padding: 3px 8px !important;box-shadow: 0px 12px 16px -4px rgba(16, 24, 40, 0.1), 0px 4px 6px -2px rgba(16, 24, 40, 0.05);border-radius: 6px !important;line-height: 24px;font-style: normal;font-weight: 400;}
	.border-r-8{border-radius: 8px !important; filter: drop-shadow(0px 82px 47px rgba(0, 0, 0, 0.13)) drop-shadow(0px 41.04px 23.5229px rgba(0, 0, 0, 0.0988432)) drop-shadow(0px 24.7206px 14.1691px rgba(0, 0, 0, 0.0847066)) drop-shadow(0px 15.8423px 9.08032px rgba(0, 0, 0, 0.0742163)) drop-shadow(0px 10.2677px 5.88513px rgba(0, 0, 0, 0.065)) drop-shadow(0px 6.46338px 3.70462px rgba(0, 0, 0, 0.0557837)) drop-shadow(0px 3.71362px 2.12854px rgba(0, 0, 0, 0.0452935)) drop-shadow(0px 1.63446px 0.936824px rgba(0, 0, 0, 0.0311568));}
	.m-78{margin: -28px 0px 0px 40px;}
	.w-100{width: 100% !important;}
	.ml-n5{margin-left: -5px;}
	.fs-c-light-1{color: #757575 !important;}
	.b-radius-4{border-radius: 4px !important;padding: 16px !important;background: #F7F7F7 !important;border: 1px solid #E2E2E2;}
	.input-white{background: #FFFFFF;border: 1px solid #E2E2E2;border-radius: 100px !important;padding: 12px 16px;height: 44px;width: 100%;font-style: normal;font-weight: 400;font-size: 14px;line-height: 20px;color: #545454;}
	.percentage{font-style: normal;color: #141414;font-weight: 600;font-size: 30px;line-height: 38px;}
	.dev_img{border: 1px solid #E2E2E2;border-radius: 100px;width: 90px;height: 90px;}
	.btn-light-1{padding:9px 20px; border: 1px solid #CBCBCB; background: #ffffff; border-radius: 100px; text-decoration: none; color: black;}
	.label-1{font-weight: 400; font-size: 14px; line-height: 17px; color: #1F1F1F; margin-bottom: 9px;}
	.form-box{border: 1px solid #CBCBCB; box-shadow: 0px 12px 16px -4px rgba(16, 24, 40, 0.1), 0px 4px 6px -2px rgba(16, 24, 40, 0.05); border-radius: 8px; padding: 28px 10px 28px 28px;}
	.border-btn{padding: 10px 40px !important;border: 1px solid #000 !important;color: #000 !important;}
	.whatsapp_label {color: black;background-color: white;padding:8px 10px;position: relative;top:2px;left: 2px;}
	.after_scroll{bottom: 0px;top:100px;overflow: auto;position: sticky;}
	.address{font-style: normal;font-weight: 400;font-size: 14px;line-height: 20px;letter-spacing: 0.04em;text-transform: uppercase;color: #141414;padding-bottom:2px;}
	.inline-grid{display: inline-grid;vertical-align: middle;padding-left: 8px;}
	.pl-14{padding-left:14px;}
	.pb-68{padding-bottom:68px;}
	.pt-22{padding-top:22px;}
	.mr-0{margin-right:0px;}
	.pt-3{padding-top:3px !important;} 
	.t-heading{font-size: 35px !important; line-height: 48px;}
	.pb-3{padding-bottom:3px !important;}
	.lh-44{line-height:44px;}
	.fs-36{font-size: 32px !important;}
	.dev_desc{text-align: left;display: grid;font-style: normal;font-weight: 600 !important;font-size: 32px;line-height: 44px;letter-spacing: -0.02em;color: #141414;padding-top:11px;padding-bottom: 0;}
	button.mfp-arrow{height: 44px !important;}
	.mfp-arrow-left {background: url({{url('/public/assets/g-arrow-left.png')}}) no-Repeat top left !important;width: 50px;transform: rotate(180deg);height: 25px;}
	.mfp-arrow-right {background: url({{url('/public/assets/g-arrow-left.png')}}) no-Repeat top right !important;width: 50px;height: 25px;}
	.mfp-arrow-left::before,.mfp-arrow-right::before {display: none;content:''}
	.mfp-arrow-left::after,.mfp-arrow-right::after {display: none;content:''}
	.mfp-bg{opacity:1 !important;}
	.mfp-close{width: auto !important;color: #141414 !important;background: #fff !important;padding: 4px 12px 2px 12px !important;border-radius: 66%;margin: 0 !important;    line-height: normal;
	right: 0px !important;top:-8px !important;height: auto !important;}
	body.noscroll{overflow-y:hidden !important;}
	.iti--allow-dropdown .iti__flag-container:hover .iti__selected-flag{background-color: unset;}
	.project_info{align-self: start;position: sticky;top: 0;}
	.lh-48{line-height:48px !important;}
@media only screen and (max-width: 768px) {
  .pt-87 {padding-top: 46px;}
 .top-less-border {min-height:auto;}
 .mpb-28{padding-bottom:28px;}
}
@media only screen and (max-width: 767px) {
	.mpt-28{padding-top:28px;}
	.mpb-28{padding-bottom:28px;}
	.mmb-12{margin-bottom:12px;}
	.mpt-10{padding-top:10px;}
	.mpt-48{padding-top:48px !important;}
	.m-pt-30{padding-top: 30px !important;}
	.mpl-6{padding-left:6px;}
	.mpr-6{padding-right:6px;}
	.mp-26{padding: 11px 14px !important;}
	.m-hide-only{display: none !important;}
	.m-show{display: block !important;}
	.m-pl-0{padding-left: 0px !important;}
	.m-pr-0{padding-right: 0px !important;}
	.m-bg-s{background-size: 200%;}
	.m-mt-n7{margin-top: -7px;padding:6px !important;}
	.m-ml-0{margin-left: 0px !important;}
	.m-flex{display: flex; flex-direction: column-reverse;}
	.m-pr-15{padding-right: 15px !important;}
	.m-btn-black{background: #000; color: white;}
	.p_center{transform: translate(0%, 0%); padding-top: 5px; padding-bottom: 5px;}
	.m-p-44{padding: 10px 34% !important;}
	.m-p-42{padding: 10px 32% !important;}
	.border-r-8{min-height: 268px !important;max-height: 268px !important;}
	.btn-white-1{padding: 1px 8px !important;}
	.mpt-8{padding-top: 8px !important;}
	.dev_desc{font-size:30px;line-height:38px;padding-top:16px;display:inline-grid;margin: 0;padding-bottom: 0;width: 100%;}
	.mfp-arrow-left{left:0px;}
	button.mfp-arrow{top: 55%;}
	.mfp-arrow {-webkit-transform: unset !important;transform: unset !important;}
	body.noscroll{overflow-y:hidden !important;}
	.mfp-bg{opacity:1 !important;overflow-y: hidden !important;}
	.feature_property{min-height: 566px;}
	#schedule_tour label{font-size: 12px;}
	}
	.t-heading{
		padding-top: 0px !important;
	}
	.dev_desc {
		font-family: "inter" !important;
	}
	.lifestyle{
		font-weight: 600 !important;
	}
	.pay{
		font-weight: 600 !important;
	}
	.step_1 {
		font-weight: 600 !important;
		font-size:24px !important;
	}
	.com{
		font-weight: 600 !important;
	}
.clicked_on{display:none;border: 1px solid #CBCBCB;background: #fff;border-radius: 100px;padding: 5px 5px;}
.card-header .btn-group a.clicked .clicked_on{display:block;}
.card-header .btn-group a.clicked .clicked_off{display:none;}
#valid-msg,#valid-msg1,#valid-msg2,#valid-msg3,#valid-msg4 {color: #00c900;font-size: 12px;}
#error-msg,#error-msg1,#error-msg2,#error-msg3,#error-msg4 {font-size: 12px;color: #950505;}
#PropertyDescription table td{text-align: center !important;vertical-align: middle !important;}
</style>
<div class="body-wrapper bg-white" style="">
<div class="container pl-0 pr-0 property_detail_page">
    <div class="section1-sp section pt-70 mpl-0 mpr-0 mpt-28 bg-white">
    	<div class="row relative">
    	    <div class="col-12 col-sm-12 col-md-12 col-lg-8 pr-64 m-pr-0 pl-0">
				<div class="row m-flex">
					<div class="col-10 p-0">
						<p class="address m-0 mpt-48">
							<?php 
							$gscd_name = '';
							if(!empty($projects->community_id)){ 
								$gscd = get_sub_community_data($projects->community_id);
								if(!empty($gscd->name)){
									echo $gscd_name = $gscd->name.',';
								}
							}
							?>
						{{ (!empty($projects->city_id))? get_community_data($projects->city_id)->name.',' : ''}} 
						{{ (!empty($projects->state_id))? get_city_data($projects->state_id)->name : ''}}</p>
						<h1 class="t-heading text-left pb-8 m-0" style="padding-top: 0px !important;">{{(!empty($projects->property_name))? $projects->property_name : ''}}</h1>
					</div>
					<div class="col pl-0 pr-0">
						<?php $comp_item = session_project(); ?>
						<div class="card border-0" style="width: 100%;">
							  <div class="card-header card_mobile p-0" style="text-align: right;">
								<?php
									$cl = '';
									$pp_id = (!empty($projects->id))? $projects->id : 0;
									$uid = (!empty(Auth::user()->id))? Auth::user()->id : 0;
									if(session()->has('saved_property')){
										$data = session('saved_property');
										if(strpos($data, ',') !== false) {
											$prod_ids = explode(',',$data);
										}else{
										   $prod_ids[] = $data; 
										}
										if(in_array($pp_id, $prod_ids)){
											$cl = 'clicked';
										}
									}
									
									if($uid !=0){
										$like = \App\Models\SavedProperty::where(['type'=>'property','user_id'=>$uid])->where('property_id', $pp_id)->first();
										$lpid = (!empty($like->property_id))? $like->property_id : 0;
										if($lpid == $pp_id){
											$cl = 'clicked';
										}
									}
								?>
								<div class="btn-group">
									<a class="link fa text-white {{$cl}} {{($cl == 'clicked')? 'fa-heart' : 'fa-heart-o'}}" id="fav_icon2_{{$pp_id}}" onclick="add_to_favorite(this,'{{$pp_id}}','{{$uid}}', 'property')"  aria-hidden="true">					
										<div class="clicked_off">
										<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
										<rect x="0.5" y="0.5" width="31" height="31" rx="15.5" fill="#F7F7F7"/>
										<rect width="18" height="18" transform="translate(7 7)" fill="#F7F7F7"/>
										<path d="M16 22.7499C15.5163 22.3209 14.9695 21.8746 14.3913 21.3999H14.3838C12.3475 19.7349 10.0398 17.8509 9.02052 15.5934C8.68566 14.8747 8.5082 14.0927 8.50001 13.2999C8.49777 12.212 8.9341 11.1691 9.71037 10.4069C10.4867 9.64478 11.5374 9.22766 12.625 9.24987C13.5105 9.25127 14.3769 9.50718 15.121 9.98712C15.448 10.1993 15.7438 10.4561 16 10.7499C16.2576 10.4572 16.5536 10.2006 16.8798 9.98712C17.6236 9.50708 18.4898 9.25116 19.375 9.24987C20.4627 9.22766 21.5134 9.64478 22.2897 10.4069C23.0659 11.1691 23.5023 12.212 23.5 13.2999C23.4924 14.094 23.3149 14.8773 22.9795 15.5971C21.9603 17.8546 19.6533 19.7379 17.617 21.3999L17.6095 21.4059C17.0305 21.8776 16.4845 22.3239 16.0008 22.7559L16 22.7499ZM12.625 10.7499C11.9264 10.7411 11.2526 11.0085 10.75 11.4939C10.2658 11.9695 9.99518 12.6212 9.99995 13.2999C10.0085 13.8777 10.1394 14.4473 10.384 14.9709C10.8651 15.9449 11.5143 16.8264 12.3018 17.5749C13.045 18.3249 13.9 19.0509 14.6395 19.6614C14.8443 19.8301 15.0528 20.0004 15.2613 20.1706L15.3925 20.2779C15.5928 20.4414 15.7998 20.6109 16 20.7774L16.0098 20.7684L16.0143 20.7646H16.0188L16.0255 20.7594H16.0293H16.033L16.0465 20.7481L16.0773 20.7234L16.0825 20.7189L16.0908 20.7129H16.0953L16.102 20.7069L16.6 20.2981L16.7305 20.1909C16.9413 20.0191 17.1498 19.8489 17.3545 19.6801C18.094 19.0696 18.9498 18.3444 19.693 17.5906C20.4805 16.8425 21.1298 15.9613 21.6108 14.9874C21.8598 14.4592 21.9926 13.8837 22 13.2999C22.0031 12.6232 21.7327 11.9741 21.25 11.4999C20.7484 11.0123 20.0745 10.7427 19.375 10.7499C18.5215 10.7426 17.7055 11.1004 17.1325 11.7331L16 13.0381L14.8675 11.7331C14.2946 11.1004 13.4786 10.7426 12.625 10.7499Z" fill="#1F1F1F"/>
										<rect id="svg_rect" x="0.5" y="0.5" width="31" height="31" rx="15.5" stroke="{{($cl !='')? '#000000' : '#CBCBCB'}}"/>
										</svg>
										</div>
										<div class="clicked_on">
										<svg width="21px" id="svg_rect" height="21px" viewBox="0 0 24 24" fill="#000000" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill-rule="evenodd" clip-rule="evenodd" d="M12 6.00019C10.2006 3.90317 7.19377 3.2551 4.93923 5.17534C2.68468 7.09558 2.36727 10.3061 4.13778 12.5772C5.60984 14.4654 10.0648 18.4479 11.5249 19.7369C11.6882 19.8811 11.7699 19.9532 11.8652 19.9815C11.9483 20.0062 12.0393 20.0062 12.1225 19.9815C12.2178 19.9532 12.2994 19.8811 12.4628 19.7369C13.9229 18.4479 18.3778 14.4654 19.8499 12.5772C21.6204 10.3061 21.3417 7.07538 19.0484 5.17534C16.7551 3.2753 13.7994 3.90317 12 6.00019Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path> </g></svg>
										</div>
									</a>
									<a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{url($projects->property_slug)}}" class="btn h-hide-only m-show m-mt-n7"><svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="31" height="31" rx="15.5" fill="#F7F7F7"/><path d="M13.4425 17.1325L18.565 20.1175M18.5575 11.8825L13.4425 14.8675M22.75 10.75C22.75 11.9926 21.7426 13 20.5 13C19.2574 13 18.25 11.9926 18.25 10.75C18.25 9.50736 19.2574 8.5 20.5 8.5C21.7426 8.5 22.75 9.50736 22.75 10.75ZM13.75 16C13.75 17.2426 12.7426 18.25 11.5 18.25C10.2574 18.25 9.25 17.2426 9.25 16C9.25 14.7574 10.2574 13.75 11.5 13.75C12.7426 13.75 13.75 14.7574 13.75 16ZM22.75 21.25C22.75 22.4926 21.7426 23.5 20.5 23.5C19.2574 23.5 18.25 22.4926 18.25 21.25C18.25 20.0074 19.2574 19 20.5 19C21.7426 19 22.75 20.0074 22.75 21.25Z" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><rect x="0.5" y="0.5" width="31" height="31" rx="15.5" stroke="#CBCBCB"/></svg></a>

									<label class="m-ml-0" style="color: black; width: 121px; height: 32px; border: 1px solid #CBCBCB; background: #F7F7F7; border-radius: 100px; padding: 3px 14px; margin-left: 10px;">
									<input {{(in_array($projects->id, $comp_item))? 'checked="checked"':''}} type="checkbox" class="form-check-input" id="pro_{{ (!empty($projects->id))? $projects->id : 0}}" onclick="add_to_compair_property({{ (!empty($projects->id))? $projects->id : 0}}, 'property')"> 
									<label for="pro_{{ (!empty($projects->id))? $projects->id : 0}}" style="color: black;">Compare</label></label>
								</div>
							  </div>
						</div>
					</div>
				</div>
				<div class="w-100" id="PropertyDescription">
                    <div class="text-left">
                    <?php 
                    //$desc = strip_tags($projects->description, '<p><a><em><b><strong>');
                    $desc = $projects->description;
                    //$desc =  str_replace('. ', '.</p><p>', $desc); 
                    $desc_len = strlen($desc);
                    $active_read_more = 0;
                    ?>
                    <div id="show_info">
						<p class="pb-16 m-0" style="text-align: justify;">
							<span class="m-show-only">
								<?php 
								if(!empty($desc)){ 
									echo substr(strip_tags($desc), 0, 500); 
									if($desc_len > 500){ 
										echo '..';
										$active_read_more = 1;
									} 
								}
								?>
							</span>
							<span class="m-hide">
								<?php 
								if(!empty($desc)){ 
									//echo substr(strip_tags($desc), 0, 500); 
									if($desc_len > 500){ 
										//echo '..';
										$active_read_more = 1;
									} 
								}
								?>
							</span>
							<!--
							@if($active_read_more == 1)
							<a href="#PropertyDescription" id="read_more" class="mt-20  mw-full" style="color: black;"><strong>Read More</strong></a>
							@endif
							-->
						</p>
					</div>
                    <div id="hide_info" style="text-align: justify;">
						<p class="pb-16 m-0" style="text-align: justify;">
							<?php 
							if(preg_match('/^[A-Z].*\.\s$/', $desc)){
								$desc = "<p>" . trim($desc) . "</p>";
							}
							echo $desc; ?>
							<!--<a href="#PropertyDescription" class=" mt-20" style="display:none; color: black;" id="read_less"><strong>Read Less</strong></a>
						-->
						</p>
					</div>
					</div>
                    <div class="w-100">
						@if ($errors->any())
							<div class="alert alert-danger">
								<ul>
									@foreach ($errors->all() as $error)
										<li>{{ $error }}</li>
									@endforeach
								</ul>
							</div>
						@endif
						<button class="btn m-show h-hide-only mp-26 m-btn-black m-w-100" data-bs-toggle="modal" data-bs-target="#request_info_inquire_now">Request for info</button>
						<button class="btn light-btn p-36 mmt-20 mp-26 bold m-w-100 mmt-15 fs-16 lh-24" data-bs-toggle="modal" data-bs-target="#schedule_tour">Schedule tour</button>
						<a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{url($projects->property_slug)}}" class="btn light-btn p-25 ml-8 m-hide-only"><svg width="20" height="22" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.59 12.51L13.42 16.49M13.41 5.51L6.59 9.49M19 4C19 5.65685 17.6569 7 16 7C14.3431 7 13 5.65685 13 4C13 2.34315 14.3431 1 16 1C17.6569 1 19 2.34315 19 4ZM7 11C7 12.6569 5.65685 14 4 14C2.34315 14 1 12.6569 1 11C1 9.34315 2.34315 8 4 8C5.65685 8 7 9.34315 7 11ZM19 18C19 19.6569 17.6569 21 16 21C14.3431 21 13 19.6569 13 18C13 16.3431 14.3431 15 16 15C17.6569 15 19 16.3431 19 18Z" stroke="#141414" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
					</div>
				</div>
				<div class="clearfix"></div>
				@if(Session::has('tour_smg'))
				<div class="alert alert-success mt-20 col-8">
				{{ Session::get('tour_smg') }}
				</div>
				@endif
				<div class="row pt-35 pb-16 mpb-20">
					<!-- bedroom -->
					@if(!empty($projects->bedroom) == 1)
					<div class="col-12 col-sm-12 col-md-6 col-xl-6 col-xxl-5 mpl-0 mpr-0 mpb-28 pb-32 pl-14 pr-0">
						<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" fill="#F7F7F7"/>
							<mask id="mask0_650_1180" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="7" y="9" width="22" height="18">
							<path d="M27 23.5V25.5M10 12C10 11.6022 10.158 11.2206 10.4393 10.9393C10.7206 10.658 11.1022 10.5 11.5 10.5H24.5C24.8978 10.5 25.2794 10.658 25.5607 10.9393C25.842 11.2206 26 11.6022 26 12V17.5H10V12ZM9 23.5V25.5V23.5Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M20.5 15H15.5C15.1022 15 14.7206 15.158 14.4393 15.4393C14.158 15.7206 14 16.1022 14 16.5V17.5H22V16.5C22 16.1022 21.842 15.7206 21.5607 15.4393C21.2794 15.158 20.8978 15 20.5 15Z" fill="#555555" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M8 19C8 18.6022 8.15804 18.2206 8.43934 17.9393C8.72064 17.658 9.10218 17.5 9.5 17.5H26.5C26.8978 17.5 27.2794 17.658 27.5607 17.9393C27.842 18.2206 28 18.6022 28 19V23.5H8V19Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							</mask>
							<g mask="url(#mask0_650_1180)">
							<path d="M6 6H30V30H6V6Z" fill="#545454"/>
							</g>
							<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" stroke="#CBCBCB"/>
						</svg>
						<span class="inline-grid">
							<span class="fs-14 fs-c-light-1">Bedrooms:</span>
							<span class="fs-16 lh-24"><?php echo bedroom($projects->bedroom, 0); ?></span>
						</span>
					</div>
					@endif
					
					<!-- Unit type -->
					@if((!empty($location->apartment)) || (!empty($location->villa)) || (!empty($location->user_commercial)) || (!empty($location->land)) == 1)
					<div class="col-12 col-sm-12 col-md-6 col-xl-6 col-xxl-5 mpl-0 mpr-0 mpb-28 pb-32 pl-14 pr-0">
						<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" fill="#F7F7F7"/>
							<path d="M19 28H11C9 28 8 27 8 25V17C8 15 9 14 11 14H16V25C16 27 17 28 19 28Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M16.11 10C16.03 10.3 16 10.63 16 11V14H11V12C11 10.9 11.9 10 13 10H16.11Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M20 14V19" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M24 14V19" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M23 23H21C20.45 23 20 23.45 20 24V28H24V24C24 23.45 23.55 23 23 23Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M12 19V23" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M16 25V11C16 9 17 8 19 8H25C27 8 28 9 28 11V25C28 27 27 28 25 28H19C17 28 16 27 16 25Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" stroke="#CBCBCB"/>
						</svg>
						<span class="inline-grid">
							<span class="fs-14 fs-c-light-1">Unit type:</span>
							<span class="fs-16 lh-24">
								<?php $unit = array();
								if(!empty($location->apartment)){ $unit[] = str_replace(',', ', ', $location->apartment); }
								if(!empty($location->villa)){ $unit[] = str_replace(',', ', ',$location->villa);}
								if(!empty($location->user_commercial)){ $unit[] = str_replace(',', ', ',$location->user_commercial);}
								if(!empty($location->land)){ $unit[] = str_replace(',', ', ',$location->land); }
								if(!empty($unit)){
									$i=1;
									$il = count($unit);
									$ut = '';
									foreach($unit as $u){
										$ut .= (!empty($u))? $u : '';
										$ut .= ($il > $i)? ', ': '';
										$i++;
									}
									echo $ut;
								}
								?>
							</span>
						</span>
					</div>
					@endif
					<!-- built up area -->
					<?php 
					if(!empty($projects->area_size)){ 
						$projects->area_size = $projects->area_size; 
					}else{ 
						$projects->area_size = 2;
					}
					$asize_id = get_area_size_id($projects->area_size);
					$sq_ft = (!empty($asize_id->name))? $asize_id->name : '';
					?>
					@if($projects->area !='')
					<?php 
						$build_area = number_format($projects->area) .' '.$sq_ft; 
						$area_end = (!empty($projects->area_end))? $projects->area_end : 'NULL';
						if($area_end != 'NULL' && $area_end != 'null' && $area_end != ''){
							if (strpos($area_end, ',') !== false) {
								$build_area .= ' To '. $area_end. ' '.$sq_ft; 
							}else{
								$build_area .= ' To '. number_format($area_end). ' '.$sq_ft; 
							}
						}
					?>
					<div class="col-12 col-sm-12 col-md-6 col-xl-6 col-xxl-5 mpl-0 mpr-0 mpb-28 pb-32 pl-14 pr-0">
						<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" fill="#F7F7F7"/>
							<path d="M15 28H21C26 28 28 26 28 21V15C28 10 26 8 21 8H15C10 8 8 10 8 15V21C8 26 10 28 15 28Z" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M24 12L12 24" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M24 16V12H20" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M12 20V24H16" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" stroke="#CBCBCB"/>
						</svg>
						<span class="inline-grid">
							<span class="fs-14 fs-c-light-1">Built up area:</span>
							<span class="fs-16 lh-24">{{$build_area}}</span>
						</span>
					</div>
					@endif
					<!-- completion date -->
					@if(!empty($projects->completion_date))
					<div class="col-12 col-sm-12 col-md-6 col-xl-6 col-xxl-5 mpl-0 mpr-0 mpb-28 pb-32 pl-14 pr-0">
						<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" fill="#F7F7F7"/>
							<path d="M14 8V11" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M22 8V11" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M9.5 15.0898H26.5" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M28 25C28 25.75 27.79 26.46 27.42 27.06C26.73 28.22 25.46 29 24 29C22.99 29 22.07 28.63 21.37 28C21.06 27.74 20.79 27.42 20.58 27.06C20.21 26.46 20 25.75 20 25C20 22.79 21.79 21 24 21C25.2 21 26.27 21.53 27 22.36C27.62 23.07 28 23.99 28 25Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M22.4414 25L23.4314 25.99L25.5614 24.02" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M27 14.5V22.36C26.27 21.53 25.2 21 24 21C21.79 21 20 22.79 20 25C20 25.75 20.21 26.46 20.58 27.06C20.79 27.42 21.06 27.74 21.37 28H14C10.5 28 9 26 9 23V14.5C9 11.5 10.5 9.5 14 9.5H22C25.5 9.5 27 11.5 27 14.5Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M17.9945 19.7002H18.0035" stroke="#545454" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M14.2953 19.7002H14.3043" stroke="#545454" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M14.2953 22.7002H14.3043" stroke="#545454" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" stroke="#CBCBCB"/>
						</svg>
						<span class="inline-grid">
							<span class="fs-14 fs-c-light-1">Completion Date:</span>
							<span class="fs-16 lh-24">{{$ltype_s}} • {{(!empty($projects->completion_date))? $projects->completion_date : ''}}</span>
						</span>
					</div>
					@endif
					<!-- Price -->
					@if(!empty($projects->price) == 1)
                    <div class="col-12 col-sm-12 col-md-6 col-xl-6 col-xxl-5 mpl-0 mpr-0 mpb-28 pb-32 pl-14 pr-0">
						<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" fill="#F7F7F7"/>
							<path d="M12.742 21.5292H13.7552C13.8777 21.5292 13.9334 21.4445 13.9 21.3114L11.5061 13.2159C11.4727 13.107 11.4058 13.0586 11.3056 13.0586H10.0029C9.90269 13.0586 9.83588 13.107 9.80248 13.2159L7.4197 21.3114C7.3863 21.4445 7.44197 21.5292 7.56445 21.5292H8.57769C8.6779 21.5292 8.74471 21.4808 8.77811 21.3719L9.12328 20.1255C9.13441 20.0771 9.16782 20.065 9.20122 20.065H12.1185C12.1519 20.065 12.1853 20.0771 12.1964 20.1255L12.5416 21.3719C12.575 21.4808 12.6418 21.5292 12.742 21.5292ZM9.46845 18.8791L10.6153 14.7648C10.6376 14.7043 10.6821 14.7043 10.7044 14.7648L11.8512 18.8791C11.8624 18.9396 11.8401 18.9638 11.7956 18.9638H9.52412C9.47958 18.9638 9.45731 18.9396 9.46845 18.8791Z" fill="#545454"/>
							<path d="M20.3628 14.0751V13.2522C20.3628 13.1312 20.296 13.0586 20.1847 13.0586H15.2632C15.1519 13.0586 15.0851 13.1312 15.0851 13.2522V21.3356C15.0851 21.4566 15.1519 21.5292 15.2632 21.5292H20.1847C20.296 21.5292 20.3628 21.4566 20.3628 21.3356V20.5127C20.3628 20.3917 20.296 20.3191 20.1847 20.3191H16.4435C16.399 20.3191 16.3767 20.2828 16.3767 20.2465V17.9352C16.3767 17.8868 16.4101 17.8626 16.4435 17.8626H18.9376C19.049 17.8626 19.1158 17.79 19.1158 17.669V16.8462C19.1158 16.7251 19.049 16.6525 18.9376 16.6525H16.4435C16.399 16.6525 16.3767 16.6162 16.3767 16.5799V14.3413C16.3767 14.2929 16.399 14.2687 16.4435 14.2687H20.1847C20.296 14.2687 20.3628 14.1961 20.3628 14.0751Z" fill="#545454"/>
							<path d="M21.8526 21.5292H24.5249C26.1282 21.5292 27.1749 20.5611 27.1749 19.0485V15.5393C27.1749 14.0267 26.1282 13.0586 24.5249 13.0586H21.8526C21.7412 13.0586 21.6744 13.1312 21.6744 13.2522V21.3356C21.6744 21.4566 21.7412 21.5292 21.8526 21.5292ZM22.966 20.2465V14.3413C22.966 14.2929 22.9883 14.2687 23.0328 14.2687H24.5694C25.3711 14.2687 25.8833 14.8495 25.8833 15.7692V18.8307C25.8721 19.7383 25.3599 20.3191 24.5805 20.3191H23.0328C22.9883 20.3191 22.966 20.2949 22.966 20.2465Z" fill="#545454"/>
							<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" stroke="#CBCBCB"/>
						</svg>
						<span class="inline-grid">
							<span class="fs-14 fs-c-light-1">Price From:</span>
							<span class="fs-16 lh-24">{{ (!empty($projects->price))? number_format($projects->price) : ''}}</span>
						</span>
					</div>
					@endif
                    <?php
                    $listing_type = (!empty($projects->listing_type))? $projects->listing_type : '';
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
                    if(!empty($projects->created_at)){
                        $c_date =  date("y", strtotime($projects->created_at));
                        $project_type = $project_type.''.$c_date;
                    }
                    ?>
					<!-- Refrence No. -->
                    <div class="col-12 col-sm-12 col-md-6 col-xl-6 col-xxl-5 mpl-0 mpr-0 mpb-28 pb-32 pl-14 pr-0">
						<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" fill="#F7F7F7"/>
							<path d="M12.73 25.7C13.55 24.82 14.8 24.89 15.52 25.85L16.53 27.2C17.34 28.27 18.65 28.27 19.46 27.2L20.47 25.85C21.19 24.89 22.44 24.82 23.26 25.7C25.04 27.6 26.49 26.97 26.49 24.31V13.04C26.5 9.01 25.56 8 21.78 8H14.22C10.44 8 9.5 9.01 9.5 13.04V24.3C9.5 26.97 10.96 27.59 12.73 25.7Z" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M14.0961 17H14.1051" stroke="#545454" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M16.8984 17H22.3984" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M14.0961 13H14.1051" stroke="#545454" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M16.8984 13H22.3984" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<rect x="0.5" y="0.5" width="35" height="35" rx="17.5" stroke="#CBCBCB"/>
						</svg>
						<span class="inline-grid">
							<span class="fs-14 fs-c-light-1">Refrence No:</span>
							<span class="fs-16 lh-24">{{$project_type}}{{$projects->id}}</span>
						</span>
					</div>
    	        </div>
				<?php $comp_item = session_project(); ?>
			
    	        <div class="card border-0" style="width: 100%;">
        			 <div class="card-header card_mobile" style="text-align: right;">
						  <?php 
							if(!empty($projects->whatsapp_url)){ 
								$whatsapp_text = $projects->whatsapp_url; 
							}else{ 
								$whatsapp_text = 'Welcome to ACASA Real Estate! Explore our curated listings and discover your dream home today. Our team is here to guide you through every step of the way.'; 
							} 
							?>
							<a target="_blank" href="https://shorturl.at/IoZ9p" class="link whatsapp_link">
								<svg width="37" height="37" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg"><g filter="url(#filter0_d_2269_25397)"><rect x="3" y="2" width="34" height="34" rx="17" fill="white" shape-rendering="crispEdges"/><g clip-path="url(#clip0_2269_25397)"><path d="M10.4242 18.8804C10.4237 20.5608 10.8663 22.2016 11.7077 23.6478L10.3438 28.589L15.44 27.2631C16.8496 28.0245 18.4289 28.4235 20.0338 28.4236H20.038C25.336 28.4236 29.6488 24.1458 29.651 18.8879C29.652 16.3401 28.653 13.9443 26.8378 12.1418C25.023 10.3395 22.6093 9.34638 20.0376 9.34521C14.7389 9.34521 10.4265 13.6227 10.4243 18.8804" fill="url(#paint0_linear_2269_25397)"/><path d="M10.0836 18.8772C10.083 20.6181 10.5414 22.3175 11.4128 23.8155L10 28.9339L15.279 27.5605C16.7335 28.3474 18.3712 28.7622 20.0376 28.7629H20.0419C25.53 28.7629 29.9977 24.3312 30 18.8851C30.0009 16.2457 28.9659 13.7638 27.0859 11.8967C25.2057 10.0299 22.7057 9.00109 20.0419 9C14.5528 9 10.0858 13.431 10.0836 18.8772ZM13.2273 23.5575L13.0302 23.2471C12.2016 21.9398 11.7643 20.4291 11.7649 18.8778C11.7667 14.3511 15.4795 10.6682 20.045 10.6682C22.2559 10.6691 24.3337 11.5243 25.8966 13.076C27.4593 14.6278 28.3192 16.6905 28.3187 18.8845C28.3166 23.4112 24.6037 27.0946 20.0419 27.0946H20.0386C18.5532 27.0938 17.0964 26.698 15.8259 25.95L15.5236 25.7721L12.3909 26.5871L13.2273 23.5574V23.5575Z" fill="url(#paint1_linear_2269_25397)"/><path d="M17.5555 14.7478C17.3691 14.3367 17.1729 14.3284 16.9956 14.3212C16.8505 14.315 16.6845 14.3154 16.5187 14.3154C16.3528 14.3154 16.0832 14.3774 15.8553 14.6243C15.6272 14.8714 14.9844 15.4686 14.9844 16.6833C14.9844 17.898 15.876 19.0719 16.0003 19.2368C16.1248 19.4013 17.7216 21.9737 20.2507 22.9633C22.3526 23.7857 22.7803 23.6222 23.2365 23.5809C23.6927 23.5399 24.7087 22.9839 24.9159 22.4074C25.1234 21.8309 25.1234 21.3368 25.0612 21.2336C24.999 21.1307 24.833 21.0689 24.5842 20.9455C24.3353 20.822 23.112 20.2247 22.884 20.1423C22.6559 20.06 22.49 20.0189 22.3241 20.2661C22.1581 20.513 21.6816 21.0689 21.5364 21.2336C21.3913 21.3986 21.2461 21.4192 20.9973 21.2957C20.7484 21.1718 19.947 20.9114 18.9963 20.0704C18.2566 19.416 17.7573 18.6078 17.6121 18.3606C17.467 18.1138 17.5966 17.98 17.7213 17.857C17.8331 17.7464 17.9702 17.5687 18.0948 17.4246C18.2188 17.2804 18.2602 17.1775 18.3432 17.0129C18.4263 16.8481 18.3847 16.7039 18.3226 16.5804C18.2602 16.4569 17.7767 15.2359 17.5555 14.7478Z" fill="white"/></g></g><defs><filter id="filter0_d_2269_25397" x="0" y="0" width="40" height="40" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"/><feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/><feOffset dy="1"/><feGaussianBlur stdDeviation="1.5"/><feComposite in2="hardAlpha" operator="out"/><feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.2 0"/><feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_2269_25397"/><feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_2269_25397" result="shape"/></filter><linearGradient id="paint0_linear_2269_25397" x1="975.707" y1="1933.72" x2="975.707" y2="9.34521" gradientUnits="userSpaceOnUse"><stop stop-color="#1FAF38"/><stop offset="1" stop-color="#60D669"/></linearGradient><linearGradient id="paint1_linear_2269_25397" x1="1010" y1="2002.39" x2="1010" y2="9" gradientUnits="userSpaceOnUse"><stop stop-color="#F9F9F9"/><stop offset="1" stop-color="white"/></linearGradient><clipPath id="clip0_2269_25397"><rect width="20" height="20" fill="white" transform="translate(10 9)"/></clipPath></defs></svg>
							</a>
						 <?php
							$cl = '';
							$uid = (!empty(Auth::user()->id))? Auth::user()->id : 0;
							$pp_id = (!empty($projects->id))? $projects->id : 0;
							if($uid !=0){
								$like = \App\Models\SavedProperty::where(['type'=>'project', 'user_id'=>$uid ])->where('property_id', $pp_id)->first();
								$lpid = (!empty($like->property_id))? $like->property_id : 0;
								if($lpid == $pp_id){
									$cl = 'clicked';
								}
							}
						?>
						@if(!empty($projects->video_url))
						@if($projects->video_url !='NULL' && $projects->video_url !='null' && $projects->video_url !='Null')
								<a data-bs-toggle="modal" data-bs-target="#show_video" class="link"><img src="{{url('/public/assets/icon-video.png')}}" alt="Project Video" /></a>
						@endif
						@endif
        			</div>
    	                <?php
							$img1 ='';
                            $g_ids = (!empty($projects->gallery_media_ids))? $projects->gallery_media_ids : '';
                            $gallery = array();
                            if (strpos($g_ids, ',') !== false) {
                                $gallery = explode(",",$g_ids);
                            }else{
                               $gallery[] = $g_ids; 
                            }
							
                            $gallerys = \App\Models\Media::where('module_type','property')
							->whereIn('id',$gallery)
							->orderBy('media_order')
							->get();
							
                            $gallerys_f = \App\Models\Media::where(['featured' => 1, 'module_type'=>'property'])
							->whereIn('id',$gallery)
							->first();

                            if(!empty($gallerys_f->path)){
								$md_path1 = public_path().'/upload/media/'.$gallerys_f->path;
								if(file_exists($md_path1)){
                                  $src = url('/public/upload/media/'.$gallerys_f->path);
                                }
                            }
                            $pg = 1;
                            $items ='';
                        ?>
						<a href="#" class="open_media">
                         @if(!$gallerys->isEmpty())
                            @foreach($gallerys as $gallery_img)
                            <?php
                            if(file_exists(public_path().'/upload/media/'.$gallery_img->path)){
								$img1 = url('/public/upload/media/'.$gallery_img->path);
                                //$items .= "{src: '".url('/public/upload/media/'.$gallery_img->path)."'},"; 
								$items .= url('/public/upload/media/'.$gallery_img->path).","; 
                            }
                            ?>
                            @endforeach
                            @if(!empty($src))
								<div class="crop border-r-8" style="min-height:495px; max-height:495px;background-image:url('{{$src}}')"></div>
								@section('head_image', $src)
                            @elseif(!empty($img1))
								<div class="crop border-r-8" style="min-height:495px; max-height:495px;background-image:url('{{$img1}}')"></div>
								@section('head_image', $img1)
							@else	
                            <div class="crop border-r-8" style="min-height:495px; max-height:495px;background-image:url('{{ URL::asset('public/upload/gallery/default_property.gif') }}')"></div>
								@section('head_image', config('app.url').'public/upload/gallery/default_property.gif')
                            @endif
                        @else
                            <div class="crop border-r-8" style="min-height:495px; max-height:495px;background-image:url('{{ URL::asset('public/upload/gallery/default_property.gif') }}')" ></div>
							@section('head_image', config('app.url').'public/upload/gallery/default_property.gif')
                        @endif
						</a>
                        <div class="card-body card-body-abs w-100" style="border-radius: 8px;">
							<?php 
                            $count_g = count($gallerys); 
                            if($count_g > 0){
                            ?>
							<button class="btn btn-white-1 open_media" id="open_media_modal" data-bs-toggle="modal" data-bs-target="#full_screen_modal">{{$count_g}} More Images</button>
							<!-- Modal -->
							<div class="modal fade" id="full_screen_modal" tabindex="-1" aria-labelledby="full_screen_modalLabel" aria-hidden="true">
							  <div class="modal-dialog modal-fullscreen">
								<div class="modal-content" style="border-radius: 0 !important;">
								  <div class="modal-header pull-left d-block" style="border-bottom: 1px solid #ccc !important;">
									<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
								  </div>
								  <div class="modal-body">
									<div class="row">
									<div class="col-12 col-lg-4 col-sm-12 col-md-12 p-0">
									<div class="project_info">
										<h3 class="t-heading text-start pb-20 lh-48">{{(!empty($projects->property_name))? $projects->property_name : ''}}</h3>
										<p class="fs-14 lh-20 mb-2 font-captal">
										{{$gscd_name}}
										{{ (!empty($projects->city_id))? get_community_data($projects->city_id)->name.',' : ''}} 
										{{ (!empty($projects->state_id))? get_city_data($projects->state_id)->name : ''}}</p>
									</div>
									</div>
									<div class="col-12 col-lg-8 col-sm-12 col-md-12 m-pl-0 m-pr-0 m-pt-30">
										<div id="media_items"></div>
									</div>
									</div>
								  </div>
								</div>
							  </div>
							</div>
							<!---->
                            <?php } ?>
                        <!--<div class="pull-right">
              		    <button style="border: none; background: transparent;">
                      	<?php
        			        $cl = '';
        			        $uid = (!empty(Auth::user()->id))? Auth::user()->id : 0;
        			        $pp_id = (!empty($projects->id))? $projects->id : 0;
        			        if($uid !=0){
            			        $like = \App\Models\SavedProperty::where(['type'=>'property', 'user_id'=>$uid ])->where('property_id', $pp_id)->first();
            			        $lpid = (!empty($like->property_id))? $like->property_id : 0;
            			        if($lpid == $pp_id){
            			            $cl = 'clicked';
            			        }
        			        }
    			        ?>
            		  			<a href="https://www.facebook.com/sharer/sharer.php?u={{url($projects->property_slug)}}" target="_blank" class="btn btn-black-trans-border btn-share"><i class="fa fa-paper-plane text-white"></i> Share</a>
                      		    </div>-->
                  		</div>
    	        </div>
				<div class="clearfix"></div>
				<?php 
					$agent= getUserInfo($projects->agent_id); 
					$agent_slug = (!empty($agent->email))? url('/').'/user/'.$agent->email : '#';
				?>
				@if(!empty($agent))
				<div class="section2-sp agent mpl-0 mpr-0 section hidden">
					<div class="col-12 col-sm-12 col-md-12 col-lg-7 col-xl-7 col-xxl-7 white-bg p-40 mp-10">
						<div class="row">
							<div class="col-4 mpl-0 pl-0">
								<a href="{{$agent_slug}}" class="center-block">
									@if($agent->image_icon)
									<img class="img-responsive img-circle icon-circle"
									src="{{ URL::asset('public/upload/members/'.$agent->image_icon.'-b.webp') }}" alt="{{$agent->name}}" />
									@else
									<img class="img-responsive img-circle icon-circle" src="{{ URL::asset('public/site_assets/img/agent_default.jpg') }}" alt="{{$agent->name}}">
									@endif
								</a>
							</div>
							
							<div class="col-8 mp-0">
								<span class="c-black m-hide">Contact our property expert</span>
								<p class="mm-0"><a href="javascript:void(0)" class="c-black fs-36 link">{{$agent->full_name}}</a>
								<span class="c-black m-show-only mp-0" style="color:#666666;">@if(!empty($agent->salutation)){{$agent->salutation}}@endif</span>
								</p>
								@if(!empty($agent->email))
								<p><i class="fa fa-envelope c-black"> </i><a style="text-transform: lowercase;" class="c-black link" href="mailto:{{$agent->email}}"> {{$agent->email}}</a></p>
								@endif
								@if(!empty($agent->mobile_phone))
								<p><i class="fa fa-phone c-black"> </i><a href="tel:{{$agent->mobile_phone}}" class="c-black link"> {{$agent->mobile_phone}}</a></p>
								@endif
								<a href="{{$agent_slug}}" class="btn black-broder-btn mt-20 c-black link" style="width: fit-content;">View All Properties Lisited By {{$agent->full_name}} </a>
								<a href="{{$agent_slug}}?popup=1" class="pt-15" style="color:#D09125;">Know more about {{$agent->full_name}}</a>
							</div>
						</div>    
					</div>
				</div>
				@endif
				
				<div class="section3 white-bg pt-62 mp-0">
					@if(!empty($faci))
					<div class="col-12 col-sm-12 col-lg-12 col-md-12 col-xl-12 col-xxl-12 mpl-0 mpr-0 mpb-20 mpt-62 mmt-0">
						<p class="fs-28 mfs-24 pb-12 lh-32 mb-0">Amenities</p>
						<div class="pb-8 mpb-10">
						<?php
						$fac_arr = array();
							if(@$faci->kitchen_open_plan == 'yes'){ $fac_arr[] = 'Open Plan Kitchen'; }
							if(@$faci->maid_quarters == 'yes'){
								$maid = ($faci->maid_quarters_qty > 1)? $faci->maid_quarters_qty.' Maid Rooms': 'Maid Room';
								$fac_arr[] = $maid;
							}
							if(@$faci->storage_room == 'yes'){
								$storage_room =($faci->storage_room_qty > 1)? $faci->storage_room_qty.' Storage Rooms' : 'Storage Room';
								$fac_arr[] = $storage_room;
							}
							if(@$faci->study_room == 'yes'){
								$study_room = ($faci->study_room_qty >1)? $faci->study_room_qty.' Study Rooms' : 'Study Room';
								$fac_arr[] = $study_room;
							}
							if(@$faci->games_room == 'yes'){ $fac_arr[] ='Games Room'; }
							if(@$faci->furnished == 'yes'){ $fac_arr[]='Furnished & Unfurnished Options available'; }
							if(@$faci->smart_home_technology == 'yes'){ $fac_arr[] ='Smart home technology'; }
							//
							if(@$faci->kitchen_closed == 'yes'){$fac_arr[] ='Closed Kitchen'; }
							if(@$faci->back_kitchen == 'yes'){$fac_arr[] ='Back Kitchen'; }
							if(@$faci->dry_pantry == 'yes'){$fac_arr[] ='Dry pantry'; }
							if(@$faci->driver_quarters == 'yes'){ $fac_arr[] ='Drivers Room'; }
							if(@$faci->laundry_room == 'yes'){$fac_arr[] ='Laundry Room'; }
							if(@$faci->library == 'yes'){ $fac_arr[] = 'Library'; }
							if(@$faci->cinema_room == 'yes'){ $fac_arr[] ='Cinema Room'; }
							if(@$faci->landing_area == 'yes'){ $fac_arr[] ='Landing Area'; }
							if(@$faci->wine_cellar == 'yes'){ $fac_arr[] ='Wine Cellar'; }
							if(@$faci->terraces == 'yes'){ $fac_arr[] ='Terraces'; }
							if(@$faci->balconies == 'yes'){ $fac_arr[] = ($faci->balconies_qty > 1)? $faci->balconies_qty.' Balconies': 'Balconie'; }
							if(@$faci->basement == 'yes'){ $fac_arr[] = 'Basement'; }
							if(@$faci->furnished == 'yes'){ $fac_arr[] = 'Furnished & Unfurnished Options available'; }
							if(@$faci->built_in_wardrobes == 'yes'){ $fac_arr[] = ($faci->built_in_wardrobes_qty > 1)? $faci->built_in_wardrobes_qty.' Built-in wardrobes': 'Built-in wardrobe'; }
							if(@$faci->walk_in_closets == 'yes'){ $fac_arr[] = 'Walk in closets'; }
							if((!empty($faci->equipped_kitchen)) || (!empty($faci->equipped_kitchen_stove)) || (!empty($faci->equipped_kitchen_fridge)) || (!empty($faci->equipped_kitchen_dish_washer))){
								$equipped_kitchen = (!empty($faci->equipped_kitchen))? str_replace(',',', ',$faci->equipped_kitchen) : '';
								$fac_arr[] = 'Kitchen Equipment '. $equipped_kitchen;
							}
							if((!empty($faci->kitchen_Countertops_tile)) || (!empty($faci->kitchen_Countertops_wood)) || (!empty($faci->kitchen_Countertops_cement)) || (!empty($faci->kitchen_Countertops_marble)) || (!empty($faci->kitchen_Countertops_composite))){
								$kitchen_Countertops_tile = (!empty($faci->kitchen_Countertops_tile))? $faci->kitchen_Countertops_tile : '';
								$fac_arr[] = 'Kitchen Countertops '.$kitchen_Countertops_tile; 
							}
							if((!empty($faci->flooring_tile)) || (!empty($faci->flooring_wood)) || (!empty($faci->flooring_carpet)) || (!empty($faci->flooring_stone))){
								$flooring_tile = (!empty($faci->flooring_tile))? $faci->flooring_tile : '';
								$fac_arr[] = 'Flooring '. $flooring_tile;
							}
							if(@$faci->equipped_laundry == 'yes'){ $fac_arr[] = 'Equipped Laundry'; }
							if(@$faci->reception_service == 'yes'){ $fac_arr[] = 'Reception Service'; }
							if(@$faci->concierge_service == 'yes'){ $fac_arr[] = 'Concierge Service'; }
							if(@$faci->valet_parking == 'yes'){ $fac_arr[] = 'Valet parking'; }
							if((!empty($faci->swimming_pool)) || (!empty($faci->swimming_pool_private)) || (!empty($faci->swimming_pool_communal)) || (!empty($faci->swimming_pool_overflow)) || (!empty($faci->swimming_pool_heated)) || (!empty($faci->swimming_pool_infinity)) || (!empty($faci->swimming_pool_cooled)) || (!empty($faci->swimming_pool_standard)) || (!empty($faci->swimming_pool_both))){
								$swpool = 'Swimming Pool ';
								if(!empty($faci->swimming_pool_private)){ $swpool .= ' Private '; }
								if(!empty($faci->swimming_pool_communal)){ $swpool .= 'Communal '; }
								if(!empty($faci->swimming_pool_overflow)){ $swpool .='Overflow '; }
								if(!empty($faci->swimming_pool_heated)){ $swpool .='Temperature Control '; }
								if(!empty($faci->swimming_pool_infinity)){ $swpool .='Infinity '; }
								if(!empty($faci->swimming_pool_cooled)){ $swpool .='Cooled '; }
								if(!empty($faci->swimming_pool_standard)){ $swpool .='Standard '; }
								if(!empty($faci->swimming_pool_both)){ $swpool .='Both'; }
								$fac_arr[] = $swpool;
							}
							if(@$faci->Jacuzzi == 'yes'){ $fac_arr[] = 'Jacuzzi';}
							if(@$faci->steam_room == 'yes'){ $fac_arr[] = 'Steam Room';}
							if(@$faci->sauna == 'yes'){ $fac_arr[] = 'Sauna';}
							if(@$faci->Gymnasium == 'yes'){
								if((!empty($faci->Gymnasium)) || (!empty($faci->gymnasium_private)) || (!empty($faci->gymnasium_communal)) || (!empty($faci->gymnasium_both))){
									$fac_arr[] = 'Gymnasium '.
									(!empty($faci->gymnasium_private))? ' Private' : ''.
									(!empty($faci->gymnasium_communal))? ' Communal' : ''.
									(!empty($faci->gymnasium_both))? ' Both' : '';
								}
							}
							if(@$faci->tennis_court == 'yes'){ $fac_arr[] = 'Tennis Court';}
							if(@$faci->squash_court == 'yes'){ $fac_arr[] = 'Squash Court';}
							if(@$faci->basketball_court == 'yes'){ $fac_arr[] = 'Basketball Court';}
							if(@$faci->golf_course== 'yes'){ $fac_arr[] = 'Golf Course';}
							if(@$faci->bbo == 'yes'){ $fac_arr[] = 'BBQ';}
							if(@$faci->private_elevator == 'yes'){ $fac_arr[] = 'Private Elevator';}
							if(@$faci->child_play_area == 'yes'){ $fac_arr[] = 'Children Play Area';}
							if(@$faci->allocated_parking == 'yes'){ $fac_arr[] = ($faci->allocated_parking > 1)? $faci->allocated_parking.' Allocated Parkings': 'Allocated Parking';}
							if(!empty($faci->add_any_additional_amenties)){
								$any_amenties = $faci->add_any_additional_amenties;
								$anyamenties = array();
								if (strpos($any_amenties, ',') !== false){
									$anyamenties = explode(",",$any_amenties);
								}else if(strpos($any_amenties, "\n") !== FALSE){
									$anyamenties = explode("\n",$any_amenties);
								}else{
									$anyamenties[] = $any_amenties;
								}
								foreach($anyamenties as $aaf){
									$fac_arr[] = $aaf; 
								}
							}
						$i =1;
						$facilities = '';
						?>
							<div class="row">
							<?php
							$rm_fac = [];
							foreach($fac_arr as $fac){
								if(!empty($fac)){
								if($i <=6){
									if($i%3 == 0){ $fcl = 'pr-0 pl-0 mpl-0 mpr-0';}else{$fcl = 'pr-14 pl-0 mpl-0 mpr-0';}
									?>
									<div class="col-lg-4 col-md-4 pb-14 mpb-12 {{$fcl}}">
										<div class="lightbg">
											<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
												<path d="M18 6L6 18" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
												<path d="M18 10V6H14" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
												<path d="M6 14V18H10" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
											</svg>
											<span class="fs-16 lh-24 fw-400 c-black">{{$fac}}</span>
										</div>
									</div>
									<?php 
								}else{
									if($i%3 == 0){ $fcl = 'pr-0 pl-0 mpl-0 mpr-0';}else{$fcl = 'pr-14 pl-0 mpl-0 mpr-0';}
									$rm_fac[] = $i;
									$facilities .= '<div class="col-lg-4 col-md-4 pb-14 mpb-12 '.$fcl.'">
													<div class="lightbg">
														<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
															<path d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
															<path d="M18 6L6 18" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
															<path d="M18 10V6H14" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
															<path d="M6 14V18H10" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
														</svg>
														<span class="fs-16 lh-24 fw-400 c-black">'. $fac .'</span>
													</div>
												</div>';
								}
								$i++;
							}
							}
							?>
							</div>
							<div id="show_more_am" style="display:none">
								<div class="row">
									<?php echo $facilities; ?>
								</div>
							</div>
						</div>
						@if(count($rm_fac) > 0)
						<a class="btn btn-light" id="show_more_am_btn" role="button">See {{count($rm_fac)}} amenities <svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.0254 0.941684L15.0837 6.00002L10.0254 11.0583" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.916016 6L14.941 6" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
						@endif
					</div>
					@endif	
					<?php $ls_ids = (!empty($location->lifestyle_id))? $location->lifestyle_id : ''; ?>
					@if($ls_ids !='')
					<div class="col-12 col-sm-12 col-lg-12 col-md-12 col-xl-12 col-xxl-12 pt-20 mpt-0 pb-20 mpl-0 mpr-0">
						<p class="fs-24 pt-20 pb-12 mb-0 lifestyle">Lifestyle</p>
						<div class="row pl-0 pr-0">
						<?php 
							$life_styles = array();
							if (strpos($ls_ids, ',') !== false) {
								$life_styles = explode(",",$ls_ids);
							}else{
							   $life_styles[] = $ls_ids; 
							}
							$l=1;
							foreach(array_filter($life_styles) as $life){
								$lifestyle = get_lifestyle_id($life);
								$ln =  (!empty($lifestyle->name))? $lifestyle->name : '';
								$thumb_img = (!empty($lifestyle->thumb_img))? $lifestyle->thumb_img : URL::asset('public/assets/img/Frame 1021.png');
								
								if($ln != ''){ 
								$pcl = ($l % 2 == 0)? 'pl-10 mpl-6 pr-0' : 'pl-0 pr-10 mpr-6';
								?>
								<div class="col-6 mb-20 mmb-12 {{$pcl}}">
									<div class="bg-light-1 mh-100">
										<div class="fs-20 lh-30 mfs-18 fs-c-black row">
											<div class="col-12 col-sm-6 col-md-4 col-lg-6 col-xl-5 col-xxl-4 p-0">
												<img class="img-responsive life-img" src="{{$thumb_img}}" />
											</div>
											<div class="col-12 col-sm-6 col-md-8 col-lg-6 col-xl-7 col-xxl-8 relative">
												<div class="m-block p_center fw-500 fs-18">{{$ln}}</div>
											</div>
										</div>
									</div>
								</div>
								<?php
								}
								$l++;
							}
						?>
						</div>
					</div>
					@endif
					<div id="downloadBro" class="col-12 col-sm-12 col-lg-12 col-md-12 col-xl-12 col-xxl-12 pt-20 pb-20 mpt-8 mpl-0 mpr-0 zcwf_lblLeft downloadBro">
						{!! Form::open(array('role'=>'form', 'id'=>'download_broucher_frm', 'name'=>'brochureform_name', 'enctype' => 'multipart/form-data')) !!}
							<input type="hidden" id="bro_agent_id" name="bro_agent_id" value="{{(!empty($projects->agent_id))? $projects->agent_id : ''}}">
							<input type="hidden" id="bro_item_type" name="bro_item_type" value="property">
							<input type="hidden" id="bro_property_id" name="bro_property_id" value="{{(!empty($projects->id))? $projects->id : ''}}">
							<input type="hidden" id="bro_type" name="bro_type" value="download_broucher">
							<div class="bg-light b-radius-4">
								<h5 class="fs-24 lh-32 m-0 pb-16">Enter your details to download the brochure</h5>
								<div class="row">
									<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 pl-0 pr-12 mpb-8 m-pr-0 relative">
											<input type="text" placeholder="Full Name" class="input-white" name="bro_name" id="bro_name" required />
											<div id="err_msg3"></div>
									</div>
									<div class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 pl-0 pr-12 mpb-8 m-pr-0 relative">
											<input type="email" placeholder="Enter your email address" class="input-white" name="bro_email" id="bro_email" required /> 
											<div id="err_msg1"></div>
									</div>
									<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 pl-0 pr-12 mpb-8 m-pr-0 relative">
											<input type="text" placeholder="123 452 5344" class="input-white" id="bro_phone" name="bro_phone" /> 
											<span id="valid-msg" class="hide"></span>
											<span id="error-msg" class="hide"></span>
									</div>
									<div class="col-12 col-sm-2 col-md-2 col-xl-2 col-xxl-2 p-0">
										<button type="button" id="download_broucher_frm_submit_btn" class="btn bg-black text-white pull-right w-100"><i id="d_spinn" class="fa fa-spinner fa-spin" style="display:none"></i> Download</button>
									</div>
								</div>
							</div>
							<input type="hidden" id="bro_message" name="bro_message" value="">
						{!! Form::close() !!}
					</div>
					
					@if($projects->listing_type =='Off plan')
						@if(!empty($pricing->payment_plan_ids))
							@php
								$p_ids = (!empty($pricing->payment_plan_ids))? $pricing->payment_plan_ids : '';
								$pplans = array();
								if (strpos($p_ids, ',') !== false) {
									$pplans = explode(",",$p_ids);
								}else{
								   $pplans[] = $p_ids; 
								}
								$property_plans = \App\Models\Payment_plan::whereIn('id',$pplans)->orderby('id', 'ASC')->get(); 
							@endphp
						@endif
					@endif
				</div>
				<div class="clearfix"></div>
				<div class="">
					  <?php
						$aa_ids = (!empty($projects->agent_id))? $projects->agent_id : '';
						$id_agents = array();
						if (strpos($aa_ids, ',') !== false) {
							$id_agents = explode(",",$aa_ids);
						}else{
						   $id_agents[] = $aa_ids; 
						}
						$agent_html = '';
						$a_emails = '';
						foreach($id_agents as $agent_id){
							$agent= getUserInfo($agent_id);
							if(!empty($agent->image_icon)){ 
								$agent_img = 'members/'.$agent->image_icon.'-s.webp'; 
							}else{ 
								$agent_img = 'no-image.png'; 
							}
							$a_img = url('/public/upload/').'/'.$agent_img;
							$a_name  =(!empty($agent->full_name))? $agent->full_name: '';
							$a_email =(!empty($agent->email))? $agent->email :'';
							$a_emails .= $a_email.',';
							$a_phone =(!empty($agent->mobile_phone))? $agent->mobile_phone: '';
							$agent_html .= '<div class="clearfix"></div>
							<div class="row pt-20 mpt-10">
								<div class="col-lg-8 pl-16 mpl-0 mpr-0" style="display: inherit;">
										<img class="pull-left" src="'. $a_img .'"  alt="'. $a_name .'" style="margin-right: 10px;width:64px; height:64px;border-radius: 100px;" />
										<p class="fs-18 mb-0 lh-28 fw-600">'. $a_name .' 
										<span class="fs-16 fw-400 lh-24 c-light mb-0 block">
										Contact our property expert
										<span class="fs-16 lh-24 fw-400 c-light m-show-only">
											<svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M12.75 14.375H5.25C3 14.375 1.5 13.25 1.5 10.625V5.375C1.5 2.75 3 1.625 5.25 1.625H12.75C15 1.625 16.5 2.75 16.5 5.375V10.625C16.5 13.25 15 14.375 12.75 14.375Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M12.75 5.75L10.4025 7.625C9.63 8.24 8.3625 8.24 7.59 7.625L5.25 5.75" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
											</svg> '. $a_email .'
										</span>
										<span class="fs-16 lh-24 fw-400 c-light m-show-only">
											<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M16.4775 13.7475C16.4775 14.0175 16.4175 14.295 16.29 14.565C16.1625 14.835 15.9975 15.09 15.78 15.33C15.4125 15.735 15.0075 16.0275 14.55 16.215C14.1 16.4025 13.6125 16.5 13.0875 16.5C12.3225 16.5 11.505 16.32 10.6425 15.9525C9.78 15.585 8.9175 15.09 8.0625 14.4675C7.2 13.8375 6.3825 13.14 5.6025 12.3675C4.83 11.5875 4.1325 10.77 3.51 9.915C2.895 9.06 2.4 8.205 2.04 7.3575C1.68 6.5025 1.5 5.685 1.5 4.905C1.5 4.395 1.59 3.9075 1.77 3.4575C1.95 3 2.235 2.58 2.6325 2.205C3.1125 1.7325 3.6375 1.5 4.1925 1.5C4.4025 1.5 4.6125 1.545 4.8 1.635C4.995 1.725 5.1675 1.86 5.3025 2.055L7.0425 4.5075C7.1775 4.695 7.275 4.8675 7.3425 5.0325C7.41 5.19 7.4475 5.3475 7.4475 5.49C7.4475 5.67 7.395 5.85 7.29 6.0225C7.1925 6.195 7.05 6.375 6.87 6.555L6.3 7.1475C6.2175 7.23 6.18 7.3275 6.18 7.4475C6.18 7.5075 6.1875 7.56 6.2025 7.62C6.225 7.68 6.2475 7.725 6.2625 7.77C6.3975 8.0175 6.63 8.34 6.96 8.73C7.2975 9.12 7.6575 9.5175 8.0475 9.915C8.4525 10.3125 8.8425 10.68 9.24 11.0175C9.63 11.3475 9.9525 11.5725 10.2075 11.7075C10.245 11.7225 10.29 11.745 10.3425 11.7675C10.4025 11.79 10.4625 11.7975 10.53 11.7975C10.6575 11.7975 10.755 11.7525 10.8375 11.67L11.4075 11.1075C11.595 10.92 11.775 10.7775 11.9475 10.6875C12.12 10.5825 12.2925 10.53 12.48 10.53C12.6225 10.53 12.7725 10.56 12.9375 10.6275C13.1025 10.695 13.275 10.7925 13.4625 10.92L15.945 12.6825C16.14 12.8175 16.275 12.975 16.3575 13.1625C16.4325 13.35 16.4775 13.5375 16.4775 13.7475Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10"/>
											</svg> '. $a_phone .'
										</span>
										</span></p>
								</div>
								<div class="col-lg-4 pull-right m-hide p-0">
										<div class="fs-16 lh-24 fw-400 c-light pull-right text-end">
											<svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M12.75 14.375H5.25C3 14.375 1.5 13.25 1.5 10.625V5.375C1.5 2.75 3 1.625 5.25 1.625H12.75C15 1.625 16.5 2.75 16.5 5.375V10.625C16.5 13.25 15 14.375 12.75 14.375Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M12.75 5.75L10.4025 7.625C9.63 8.24 8.3625 8.24 7.59 7.625L5.25 5.75" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
											</svg> '. $a_email .'
										</div>
										<div class="clearfix"></div>
										<div class="fs-16 fw-400 lh-24 c-light pull-right text-end">
											<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M16.4775 13.7475C16.4775 14.0175 16.4175 14.295 16.29 14.565C16.1625 14.835 15.9975 15.09 15.78 15.33C15.4125 15.735 15.0075 16.0275 14.55 16.215C14.1 16.4025 13.6125 16.5 13.0875 16.5C12.3225 16.5 11.505 16.32 10.6425 15.9525C9.78 15.585 8.9175 15.09 8.0625 14.4675C7.2 13.8375 6.3825 13.14 5.6025 12.3675C4.83 11.5875 4.1325 10.77 3.51 9.915C2.895 9.06 2.4 8.205 2.04 7.3575C1.68 6.5025 1.5 5.685 1.5 4.905C1.5 4.395 1.59 3.9075 1.77 3.4575C1.95 3 2.235 2.58 2.6325 2.205C3.1125 1.7325 3.6375 1.5 4.1925 1.5C4.4025 1.5 4.6125 1.545 4.8 1.635C4.995 1.725 5.1675 1.86 5.3025 2.055L7.0425 4.5075C7.1775 4.695 7.275 4.8675 7.3425 5.0325C7.41 5.19 7.4475 5.3475 7.4475 5.49C7.4475 5.67 7.395 5.85 7.29 6.0225C7.1925 6.195 7.05 6.375 6.87 6.555L6.3 7.1475C6.2175 7.23 6.18 7.3275 6.18 7.4475C6.18 7.5075 6.1875 7.56 6.2025 7.62C6.225 7.68 6.2475 7.725 6.2625 7.77C6.3975 8.0175 6.63 8.34 6.96 8.73C7.2975 9.12 7.6575 9.5175 8.0475 9.915C8.4525 10.3125 8.8425 10.68 9.24 11.0175C9.63 11.3475 9.9525 11.5725 10.2075 11.7075C10.245 11.7225 10.29 11.745 10.3425 11.7675C10.4025 11.79 10.4625 11.7975 10.53 11.7975C10.6575 11.7975 10.755 11.7525 10.8375 11.67L11.4075 11.1075C11.595 10.92 11.775 10.7775 11.9475 10.6875C12.12 10.5825 12.2925 10.53 12.48 10.53C12.6225 10.53 12.7725 10.56 12.9375 10.6275C13.1025 10.695 13.275 10.7925 13.4625 10.92L15.945 12.6825C16.14 12.8175 16.275 12.975 16.3575 13.1625C16.4325 13.35 16.4775 13.5375 16.4775 13.7475Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10"/>
											</svg> '. $a_phone .'
										</div>
								</div>
							</div>';
						}
						?>	
					<div class="col-12 col-sm-12 col-lg-12 col-md-12 col-xl-12 col-xxl-12 pr-0 pt-22 pb-20 mpt-28 mpl-0 mpr-0">
						<div class="row">
							<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6 p-0">
									<p class="fs-24 lh-32 fw-600 fs-c-black pb-14 mb-0">Contact our property expert</p>
							</div>
							<div class="col-6 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6 p-0">
							<a class="btn-light fs-16 pull-right" href="mailto:{{$a_emails}}">Email Agent</a>
							</div>
						</div>
						<?php echo $agent_html; ?>
					</div>
				</div>
				<div class="clearfix"></div>
				<div class="section3 white-bg mp-0">
				  @if($projects->listing_type =='Off plan')
					@if(!empty($pricing->payment_plan_ids))
						@php
							$p_ids = (!empty($pricing->payment_plan_ids))? $pricing->payment_plan_ids : '';
							$pplans = array();
							if (strpos($p_ids, ',') !== false) {
								$pplans = explode(",",$p_ids);
							}else{
							   $pplans[] = $p_ids; 
							}
							$property_plans = \App\Models\Payment_plan::whereIn('id',$pplans)->orderby('id', 'ASC')->get(); 
						@endphp
						@if(count($property_plans)>0)
							  <div class="col-12 col-sm-12 col-lg-12 col-md-12 col-xl-12 col-xxl-12 mpl-0 pt-20">
								<p class="fs-24 mb-0 pb-12 pay" id="payment_plan">Payment Plans</p>
								<div class="row">
								<?php $i=1; ?>
									@foreach($property_plans as $plan)
									@if(!empty($plan->name))
									<div class="col plan-item {{($i % 2 == 0)? 'mr-0' : ''}}">
										<div class="row">
											<div class="col-auto pl-0">
												@if(!empty($plan->percentage))
													<div class="percentage">
													{{str_replace('%', '',$plan->percentage)}}%
													</div>
												@endif
											</div>
											<div class="col-8 p-0">
												<b class="fs-18 lh-28">{{ $plan->name}} </b>
												<p class="m-0 fs-14 fw-400">On sigining Reservation Contract</p>
											</div>
										</div>
									</div>
									@endif
									<?php $i++; ?>
									@endforeach
								</div>
							  </div>
						@endif
					  @endif
					@endif
				</div>
				<div class="clearfix"></div>	
				<div class="section3 white-bg mp-0">
					@if(!empty($developer))
					<div class="col-12 col-sm-12 col-lg-12 col-md-12 col-xl-12 col-xxl-12 pr-0 pt-20 mpl-0 mpr-0 pb-20">
						<div>
							<p class="fs-24 lh-32 fw-600 mb-0">Developer
							<a class="btn-light fs-16 lh-24 pull-right pt-3 pb-3" href="{{url('/developers')}}">		
								View all developers
							</a>
							</p>
						</div>
						<div class="pt-12">
							<div class="w-100">
								@if(!empty($developer->image))
									<img class="pull-left lazyload dev_img iii mb-0" data-src="{{ URL::asset('public/upload/developers/'.$developer->image.'.webp') }}" alt="{{$developer->name}}" >
								@else
									<img class="pull-left lazyload dev_img mb-0" data-src="{{ URL::asset('public/site_assets/img/agent_default.webp') }}" alt="{{$developer->name}}" >
								@endif
								<h6 class="dev_desc m-0" id="DeveloperDescripton">{{(!empty($developer->name))? $developer->name : ''}}
								<span class="fs-16 fw-400 lh-24 c-light mb-0 pt-6">{{num_property_bydeveloperid($developer->id)}} Properties and {{num_project_bydeveloperid($developer->id)}} Project</span></h6>
							</div><div class="clearfix"></div>
							<div class="pt-10 m-0 fw-400 lh-28 pb-18 c-light">
								@if(!empty($developer->informations))
									<?php 
									$desc = (!empty($developer->informations))? $developer->informations : '';
									//$info_count = strlen($dev_info);
									//echo substr($dev_info, 0, -1).'.';
									$desc_len = strlen($desc);
									$active_read_more = 0;
									?>
								@endif
								<div id="show_info3" class="fw-400 lh-28 c-light">
								<?php 
								if(!empty($desc)){ 
									echo $desc; 
									//echo substr(strip_tags($desc), 0, 250); 
									if($desc_len > 250){ 
										//echo '..'; 
										$active_read_more = 1; 
									} 
								} 
								?></div>
								<?php /*
								<div id="hide_info3" class="fw-400 c-light fs-18 lh-28" style="display:none;"><?php echo $desc; ?></div>
								@if($active_read_more == 1)
								<a href="#DeveloperDescripton" class="fw-600 pt-10 c-black lh-28" id="read_more3">Read More</a>
								@endif
								<a href="#DeveloperDescripton" class="fw-600 pt-10 c-black lh-28" style="display:none;" id="read_less3">Read Less</a>
							*/ ?>
							</div>
							<a href="{{url('/developers/'.$developer->seo_slug)}}" style="width: fit-content;" class="btn bg-black">View developer properties</a>
						</div>
					</div>
					@endif
				</div>
				<div class="clearfix"></div>
				<div class="col-12 col-sm-12 col-lg-12 col-md-12 col-xl-12 col-xxl-12 pr-0 pb-20 mpl-0 pt-20">
					@if(!empty($projects->city_id))
						
						@php	
							$projt_name = $gscd_name;
							$commu = (!empty($projects->city_id))? get_community_data($projects->city_id) : ''; 
							$city_ids = (!empty($projects->state_id))? get_city_data($projects->state_id) : '';
						
							$comm = (!empty($projects->city_id))? get_community_id($commu->name) : ''; 
							//$city_ids = (!empty($projects->state_id))? get_city_id($projects->state_id) : '';
							$city_s = '';
							$com_name = '';
							if(!empty($projt_name)){
								$com_name = (!empty($comm->name))? $comm->name : '';
							}else{
								$com_name = (!empty($city_ids->name))? $city_ids->name : '';
							}
						@endphp
						@if(!empty($comm))
							<div class="pb-20">
								<p class="fs-24 lh-32 fw-600 mb-0">Location
								<a class="btn-light fs-16 pull-right lh-24 pt-3 pb-3" href="{{url('/locations')}}">View all locations</a>
								</p>
							</div>
							<div class="pb-69 mpb-40 row" id="location_description">
								@if(!empty($comm->img))
									<?php $l_img = URL::asset('/public/upload/locations/'.$comm->img); ?> 
								@else
									<?php $l_img = URL::asset('public/upload/gallery/default_property.gif'); ?>
								@endif
								<?php
								$property_count = 0;
								$project_count =0;
								$property_count = \App\Models\Properties::where(['status'=> 1, 'city_id'=>$projects->city_id])->count();
								$project_count = \App\Models\Projects::where(['status'=> 1, 'city_id'=>$projects->city_id])->count();
								?>
								<div class="crop img-loca m-bg-s" style="background-image:url('{{$l_img}}')"></div>
								<p class="text-left fs-36 pt-18 lh-44 pb-3 mb-0 com">{{$com_name}}</p>
								<p class="fs-16 fw-400 lh-24 c-light pt-3 pb-10 m-0">{{$property_count}} Properties and {{$project_count}} Project</p>
								<?php
								$desc = '';
								if(!empty($comm->description)){
									$desc = str_replace('<p></p>', '', str_replace('<p>&nbsp;</p>', '', $comm->description)); 
									$desc_len = strlen($desc);
									$active_read_more = 0;
								}
								/*
									<div id="show_info2" class="fs-18 lh-28 c-light" style="display:none;"><?php if(!empty($desc)){ echo substr(strip_tags($desc), 0, 250); if($desc_len > 250){echo '..'; $active_read_more = 1; } } ?></div>
									*/?>
									<div id="hide_info2" class="fs-18 lh-28 c-light" ><?php echo $desc; ?></div>
								<?php /*
								<div class=" m-0 pb-18">    
									@if($active_read_more == 1)
									<a href="#location_description" class="pt-10 lh-28 c-black fw-600" id="read_more2">Read More</a>
									@endif
									<a href="#location_description" class="pt-10 lh-28 c-black fw-600" style="display:none;" id="read_less2">Read Less</a>
								</div>
								*/
								$loca_name = (!empty($comm->seo_slug))? url('/').'/dubai/'.$comm->seo_slug : '#';
								$loca_url = (!empty($comm->seo_slug))? url('/').'/dubai/'.$comm->seo_slug : '#';
								?>
								<a href="{{$loca_url}}" class="btn btn-light-1 w-auto">Properties in {{(!empty($comm->name))? ucfirst($comm->name) : 'location'}}</a> 
							</div>
						@endif
					@endif
					<div class="clearfix"></div>
					<div class="enquiry-box form-box h-hide-only m-show">
						<!--<h1 class="project_heading">{{$project_name}}</h1>-->
						<h4 style="font-size: 20px;">Request for info of your favourite property</h4>
						<p class="proj-note">Please fill in all the fields marked with <span style="color:#D09125">*</span></p>
						@if ($errors->any())
							<div class="alert alert-danger">
								<ul>
									@foreach ($errors->all() as $error)
										<li>{{ $error }}</li>
									@endforeach
								</ul>
							</div>
						@endif
						{!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'id'=>'agent_contact_form')) !!}
						<input type="hidden" name="property_id" value="{{(!empty($projects->id))? $projects->id:''}}">
						<input type="hidden" name="agent_id" value="{{(!empty($projects->agent_id))? $projects->agent_id : ''}}">
						<input type="hidden" name="item_type" value="property">
						<input type="hidden" name="type" value="request_info">
						<div class="form-control border-0 pt-20 ml-n10">
							<label class="label-1">Name <span style="color:#D09125;">*</span></label>
							<input type="text" class="form-control" name="name" id="name_focus" value="{{old('name')}}" style="border-radius: 4px !important;" required> 
						</div>
						<div class="form-control border-0 ml-n10">
							<label class="label-1">Phone Number <span style="color:#D09125;">*</span></label>
							<input type="text" class="form-control" id="phone_1" name="phone" value="{{old('phone')}}" style="border-radius: 4px !important;" required>
							<span id="valid-msg1" class="hide"></span>
							<span id="error-msg1" class="hide"></span>
						</div>
						<div class="form-control border-0 ml-n10">
							<label class="label-1">Email address<span style="color:#D09125;">*</span></label>
							<input type="email" class="form-control" name="email" value="{{old('email')}}" style="border-radius: 4px !important;"required> 
						</div>
						
						<div class="form-control border-0 ml-n10">
							<label class="label-1">Your Message <span style="color:#D09125;">*</span></label>
							<textarea class="form-control" id="message" name="message" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height:60px; border-radius: 4px !important;" required><?php echo old('message'); ?></textarea>
						</div>
						<div class="form-control border-0 p-0 ml-4">
						<div class="form-check pb-20 mpr-16">
							<input type="checkbox" class="form-check-input" name="term" checked value="1" id="agreed" required>
							<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="c-black">Terms & Conditions</a> and <a href="{{url('/privacy-policy')}}" class="c-black">Privacy Policy</a></label>
						</div>
						</div>
						<div class="form-control border-0 ml-n10">
							<button type="submit" class="btn black-btn w-100 mw-full mp-37">Request for Info</button>
						</div>
						{!! Form::close() !!}
					</div>
				</div>
				  <?php $g_ids = (!empty($projects->floor_media_ids))? $projects->floor_media_ids : ''; ?>
				  @if($g_ids !='')
					<div class="accordion-item">
						<p class="accordion-header" id="floor_plan">
						  <button class="accordion-button pl-0 pr-0" type="button" data-bs-toggle="collapse" data-bs-target="#floor_accor" aria-expanded="true" aria-controls="floor_accor">
							Floor Plans
						  </button>
						 </p>
						<div id="floor_accor" class="accordion-collapse collapse show" aria-labelledby="floor_plan" data-bs-parent="#accordion_pro">
							<div class="accordion-body text-center">
							  <?php
									$gallery = array();
									if (strpos($g_ids, ',') !== false) {
										$gallery = explode(",",$g_ids);
									}else{
									   $gallery[] = $g_ids; 
									}
									$gallerys = \App\Models\Media::whereIn('id',$gallery)->orderBy('media_order')->get();
									$pg = 1;
								?>
								@if(!$gallerys->isEmpty())
								<div class="row">
									@foreach($gallerys as $gallery_img) 
										<div class="col-4">
											<a class="image-popup-vertical-fit" href="{{ url('/')}}/public/upload/media/{{ $gallery_img->path}}">
												<img style="max-height:250px" class="img-responsive" src="{{ url('/')}}/public/upload/media/{{ $gallery_img->path}}" />
											</a>
										</div>
									@endforeach
								</div>
								@endif
							</div>
						</div>
				  </div>
				  @endif
				<?php 
				$i=1;
				$price_min = $projects->price - 10000;
				$price_max = $projects->price + 10000;
				$f_sales = \App\Models\Properties::where(['status'=>1])
				->whereBetween('price', [$price_min, $price_max])
				->where('id', '!=', $projects->id)
				->orderBy('id', 'ASC')->get()->take(4); 
				?>
				@if($f_sales->isNotEmpty())
				<div class="col-12 col-sm-12 col-lg-12 col-md-12 col-xl-12 col-xxl-12 pb-68 mpl-0 mpr-0 pt-20">
					<div class="fs-24 lh-32 text-left pb-12 mb-0">Similar Properties</div>
					<div class="row property m-hide" id="load_more_data">
						@foreach($f_sales as $item)
						<div class="col-12 col-xl-6 col-md-6 col-xxl-6 col-sm-12 col-xs-12 pb-24 {{($i % 2)? 'pl-0 pr-12' :'pl-12 pr-0'}} m-pl-0 m-pr-0">
							<?php echo property_item($item); ?>	
						</div>
						<?php $i++; ?>
						@endforeach
					</div>
					<div class="row mpt-40 mpb-40 m-show-only feature_property">
						<div class="loop owl-carousel owl-theme pl-0 pr-0">
								@foreach($f_sales as $item)
								<div class="col item">
									<?php echo property_item($item); ?>
								</div>
								<?php $i++; ?>
								@endforeach
						</div>
					</div>
					<center>
						<!--
						<input type="hidden" id="count_property" value="0" />
						<input type="hidden" id="counter" value="0" />
						<button onclick="load_more_property()" class="btn-light-1 p-36 bold" id="read-more-sp1">View Properties</button>
						-->
						<a href="{{url('/properties-for-sale-in-dubai')}}" class="btn-light-1 p-36 bold" id="read-more-sp1">View Properties</a>
					</center>
				</div>
				@endif
		   </div>
    	    <div class="col-12 col-sm-12 col-md-4 col-lg-4 mp-0 pl-20 pb-40 pr-0">
				<div id="enquiry_box" class="after_scroll">
					<div class="enquiry-box form-box m-hide">
						<!--<h1 class="project_heading">{{$project_name}}</h1>-->
						<p style="font-size: 20px; fw-600" class="fw-600 c-black">Request for info of your favourite property</p>
						<p class="proj-note">Please fill in all the fields marked with <span style="color:#D09125">*</span></p>
						{!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'id'=>'agent_contact_form1')) !!}
						<input type="hidden" name="property_id" value="{{(!empty($projects->id))? $projects->id:''}}">
						<input type="hidden" name="agent_id" value="{{(!empty($projects->agent_id))? $projects->agent_id : ''}}">
						<input type="hidden" name="item_type" value="property">
						<input type="hidden" name="type" value="request_info">
						<div class="row p-0 m-0">
						<div class="col-12 col-md-6 form-control border-0 w-50 mw-100 pr-7 pt-20 ml-n10">
							<!--<label class="label-1">First Name <span style="color:#D09125;">*</span></label>-->
							<input type="text" class="form-control" name="name" placeholder="First Name *" id="name_focus2" value="{{old('name')}}" style="border-radius: 4px !important;" required> 
						</div>
						<div class="col-12 col-md-6 form-control border-0 w-50 mw-100 pl-7 pt-20 ml-n10">
							<!--<label class="label-1">Last Name <span style="color:#D09125;">*</span></label>-->
							<input type="text" class="form-control" name="name" placeholder="Last Name *" id="name_focus2" value="{{old('name')}}" style="border-radius: 4px !important;" required> 
						</div>
						</div>
						<div class="form-control border-0 ml-n10">
							<!--<label class="label-1">Phone Number <span style="color:#D09125;">*</span></label>-->
							<input type="text" class="form-control" id="phone_2" name="phone" value="{{old('phone')}}" style="border-radius: 4px !important;">
							<span id="valid-msg2" class="hide"></span>
							<span id="error-msg2" class="hide"></span>
						</div>
						<div class="form-control border-0 ml-n10">
							<!--<label class="label-1">Email address<span style="color:#D09125;">*</span></label>-->
							<input type="email" class="form-control" name="email" value="{{old('email')}}" placeholder="Enter your email address *" style="border-radius: 4px !important;" required> 
						</div>
						
						<div class="form-control border-0 ml-n10">
							<!--<label class="label-1">Your Message <span style="color:#D09125;">*</span></label>-->
							<textarea class="form-control" id="message" name="message" placeholder="Enter your message*" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height:60px; border-radius: 4px !important;" required><?php echo old('message'); ?></textarea>
						</div>
						<div class="form-control border-0 p-0 ml-4">
							<div class="form-check pb-20 mpr-16">
								<input type="checkbox" class="form-check-input" name="term" checked value="1" id="agreed" required>
								<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="c-black">Terms & Conditions</a> and <a href="{{url('/privacy-policy')}}" class="c-black">Privacy Policy</a></label>
							</div>
						</div>
						<div class="form-control border-0 ml-n10">
							<button type="submit" class="btn black-btn w-100 mw-full mp-37">Request for Info</button>
						</div>
					{!! Form::close() !!}
					</div>
				</div>    
				<div class="w-100 mp-20 m-hide-only h-hide-only" id="PropertyDescription2">
					<h2 class="text-left w-100 pt-36">{{(!empty($projects->property_name))? $projects->property_name : ''}}</h2>
					<div class="text-left">
					<?php 
					$desc = strip_tags($projects->description, '<p><a><em><b><strong>');
					$desc =  str_replace('<p>&nbsp;</p>', '', $desc); 
					$desc_len = strlen($desc);
					$active_read_more = 0;
					/*
					<div id="show_info_9" style="display:none;"><?php if(!empty($desc)){ echo substr($desc, 0, 650); if($desc_len > 650){ echo '..'; $active_read_more = 1; } } ?></div>
					*/
					?>
					<div id="hide_info_9"><?php echo $desc; ?></div>
					</div>
					<?php /*
					@if($active_read_more == 1)
					<a href="#PropertyDescription2" id="read_more_9" class="fw-600 pt-10 c-black mt-20  mw-full">Read More</a>
					@endif
					<a href="#PropertyDescription2" class="fw-600 pt-10 c-black mt-20" style="display:none;" id="read_less_9">Read Less</a>
					*/ ?>
				</div>
    	    </div>
    	</div>
    </div>
    <!-- Modal -->
    @if(Session::has('success_sent'))
	<button style="display:none" id="on_success" data-bs-toggle="modal" data-bs-target="#on_success_modal">On Success</button>
	<div class="modal fade" id="on_success_modal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                    <div class="modal-title">{{ Session::get('scuccess_enq_header') }}</div>
                </div>
                <div class="modal-body">
                    <div class="row p-0">
                        <div class="col-11">
                            <?php echo Session::get('scuccess_enq_content'); ?>
                            <div class="text-left">
                                <button class="btn bg-black text-white pull-left" type="button" class="close" data-bs-dismiss="modal">{{ Session::get('scuccess_enq_footer') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	@endif
	<div class="modal fade" id="schedule_tour" role="dialog">
	  <div class="modal-dialog">
		<div class="modal-content">
		  <div class="modal-header border-0">
			<p class="modal-title" id="exampleModalLabel"><div id="step_1_back" style="display:none"><i style="cursor:pointer;" class="fa fa-arrow-left" aria-hidden="true"></i></div><div class="step_1 pl-20">Schedule a tour</div></p>
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		  </div>
		  {!! Form::open(array('url'=>'save_tour','method'=>'POST', 'id'=>'send_tour')) !!}
			<?php
				$listing_type = (!empty($projects->listing_type))? $projects->listing_type : '';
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
				if(!empty($projects->created_at)){
					$c_date =  date("y", strtotime($projects->created_at));
					$project_type = $project_type.''.$c_date;
				}
			?>
			<input type="hidden" name="project_name" value="{{$project_name}}" />
			<input type="hidden" name="refrence" value="{{$project_type}}{{$projects->id}}" />
			<input type="hidden" name="location" value="{{$gscd_name}}
			{{ (!empty($projects->city_id))? get_community_data($projects->city_id)->name.',' : ''}} 
			{{ (!empty($projects->state_id))? get_city_data($projects->state_id)->name : ''}}" />
			<input type="hidden" name="property_id" value="{{(!empty($projects->id))? $projects->id:''}}" />
			<input type="hidden" name="agent_id" value="{{(!empty($projects->agent_id))? $projects->agent_id : ''}}" />
			<div class="modal-body pb-0">
				<div class="row" id="step_1">
					<div class="col" style="border-right: 1px solid #999;">
						<div class="mb-3 form-check">
							<input type="radio" checked="checked" name="schedule_tour" value="video" class="form-check-input" />
							<img src="{{ URL::asset('public/assets/Vector.png') }}" />
						</div>
						<strong class="w-100 block">Live Video Chat</strong>
						<p>Visit the home, private tour with one of our tour Assistants</p>
					</div>
					<div class="col">
						<div class="mb-3 form-check">
							<input type="radio" name="schedule_tour" class="form-check-input" value="personal" />
							<img src="{{ URL::asset('public/assets/clipart674593.png') }}" />
						</div>
						<strong class="w-100 block">In Person</strong>
						<p>Take a live video tour of this home from your phone or desktop</p>
					</div>
				</div>
				<div class="row" id="step_2" style="display:none;">
					<div class="col">
						<strong class="w-100 block">Enter your Details</strong>
						<p>Enter your correct details so that we can contact you.</p>
						<div class="row">
							<div class="col p-0">
								<div class="search-fields">
									<label>First Name *</label>
									<input type="text" name="first_name" id="first_name" required />
								</div>
							</div>
							<div class="col pr-0">
								<div class="search-fields">
									<label>Last Name *</label>
									<input type="text" name="last_name" id="last_name" required />
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-6 pl-0">
								<div class="search-fields">
									<label>Email address *</label>
									<input type="email" name="email" id="email" required />
								</div>
							</div>
							<div class="col-6 p-0">
								<div class="search-fields">
									<label>Phone Number *</label>
									<input type="text" name="phone" id="phone_4" required />
									<span id="valid-msg4" class="hide"></span>
									<span id="error-msg4" class="hide"></span>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-6 p-0">
								<div class="search-fields">
									<label>What Time (GST) *</label>
									<?php $date = new DateTime(); $dt= $date->format('Y-m-d\T').'08:00:00'; ?>
									<input type="datetime-local" name="time" value="{{$dt}}" />
								</div>
							</div>
							<div class="col-6 pr-0" id="contact_mode">
								<div class="search-fields">
									<label>Mode of Contact *</label>
									<select name="contact_type" class="form-select">
										<option value="Google Meet">Google Meet</option>
										<option value="Zoom Call">Zoom Call</option>
									</select>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		  <div class="modal-footer border-0">
			<button type="button" class="btn btn-primary w-100" id="step_tour" style="background:#000;">Continue</button>
			<button type="submit" class="btn btn-primary w-100" id="save_ture_request" style="background: rgb(0, 0, 0);cursor: pointer;z-index: 9999;display:none;">Send</button>
		  </div>
		  {!! Form::close() !!}
		</div>
	  </div>
	</div>
	<div class="modal fade" id="request_info_inquire_now" role="dialog">
        <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
          <p class="modal-title">Request For More Information </p>
        </div>
        {!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'id'=>'agent_contact_form2')) !!}
        <div class="modal-body">
            <div class="details-list border-0">
                <ul class="list p-0 style-0">
                <li><span>Project Name :</span> {{$project_name}}</li>
                <li><span>refrence # :</span> {{$project_type}}{{$projects->id}}</li>
                <li><span>Location :</span> {{$gscd_name}} 
				{{ (!empty($projects->city_id))? get_community_data($projects->city_id)->name.',' : ''}} 
				{{ (!empty($projects->state_id))? get_city_data($projects->state_id)->name : ''}}</li>
                <li><span>Price :</span> {{(!empty($price))? $price : ''}}</li>
                </ul>
           </div>
    		<input type="hidden" name="property_id" value="{{(!empty($projects->id))? $projects->id:''}}">
    		<input type="hidden" name="agent_id" value="{{(!empty($projects->agent_id))? $projects->agent_id : ''}}">
            <input type="hidden" name="item_type" value="property">
	        <input type="hidden" name="type" value="request_info">
    		<div class="form-control border-0">
    		<input value="{{old('name')}}" type="text" class="form-control" placeholder="Name *" id="name_focus3" name="name" required> 
    		@if ($errors->has('name'))
    			<span style="color:#fb0303">
    				{{ $errors->first('name') }}
    			</span> 
    		@endif
    		</div>
    		<div class="form-control border-0">
    		<input value="{{old('email')}}" type="email" class="form-control" placeholder="Email *" name="email" required> 
    		@if ($errors->has('email'))
    			<span style="color:#fb0303">
    				{{ $errors->first('email') }}
    			</span> 
    		@endif
    		</div>
    		<div class="form-control border-0">
    		<input value="{{old('phone')}}" type="text" class="form-control" id="phone_3" name="phone" placeholder="Phone" style="margin-bottom: 10px !important;" required>
    		<span id="valid-msg3" class="hide"></span>
			<span id="error-msg3" class="hide"></span>
			</div>
    		<div class="form-control border-0">
    		<textarea class="form-control" id="message" name="message" placeholder="Your Message *" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height: 100px;" required>{{old('message')}}</textarea>
    		@if ($errors->has('message'))
    			<span style="color:#fb0303">
    				{{ $errors->first('message') }}
    			</span>
    			<br> 
    		@endif
    		</div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn bg-black text-white pull-right pt-8 pb-8">Submit <i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
          <button type="button" class="btn btn-outline" data-bs-dismiss="modal">Close</button>
        </div>
        {!! Form::close() !!}
      </div>
    </div>
    </div>
	<!-- end Modal -->
	<div class="modal fade" id="download_broucher" role="dialog">
		<div class="modal-dialog" id="download_dialog">
			<div class="modal-content">
				<div class="modal-header">
				  <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
				  <div class="modal-title">Download Broucher</div>
				</div><div class="modal-body">
						<div id="download_info"></div>
					</div>
			</div>
		</div>
	</div>  
	<!-- end Modal -->
@if(!empty($projects->video_url))
    <div class="modal fade" id="show_video" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content border-0" style="background: none;">
                <div class="modal-header border-0 ">
                    <button type="button" style="line-height:18px;z-index: 10;" id="stop_video" class="close" data-bs-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row p-0">
					<?php 
					$video_url = $projects->video_url;
					$video_url = str_replace('youtu.be/', 'youtube.com/embed/', $video_url);
					?>
						<iframe id="videoId" frameborder="0" class="p-0" style="min-width: 100%;min-height: 378px;" scrolling="no" marginheight="0" marginwidth="0" type="text/html" 
						src="{{$video_url}}?enablejsapi=1">
						</iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
</div>
@endsection
@push('scripts')
<script src="{{ URL::asset('public/assets/js/jquery.magnific-popup.js') }}"></script>
<script type="text/javascript">
	$( document ).ready(function() {
		var owl;
		owl= $('.loop').owlCarousel({
			center: false,
			nav: true,
			items: 3,
			loop: true,
			autoplay: true,
			margin:16,
			responsive:{
			  0: {
				items: 1.2,
				nav: true,
				mouseDrag:true,
				touchDrag:true
				},
			  600:{
				items: 3,
				nav: true,
				mouseDrag:true,
				touchDrag:true
			  }
			},
			URLhashListener: true,
			autoplayHoverPause: true,
		});
		
	    // Carousel
	    $(".carousel").carousel({
	        interval: false,
	        pause: true
	    });
	    $( ".carousel .carousel-inner" ).swipe( {
	    swipeLeft: function ( event, direction, distance, duration, fingerCount ) {
	        this.parent( ).carousel( 'next' );
	    },
	    swipeRight: function ( ) {
	        this.parent( ).carousel( 'prev' );
	    },
	    threshold: 0,
	    tap: function(event, target) {
	        window.location = $(this).find('.carousel-item.active a').attr('href');
	    },
	    excludedElements:"label, button, input, select, textarea, .noSwipe"
	    } );
	    $('.carousel .carousel-inner').on('dragstart', 'a', function () {
	        return false;
	    });
	});
</script>
<script>
 function load_more_property(){
        var get_from = $('#count_property').val();
        get_from = parseInt(get_from);
        var get_to = (get_from + 4);
        var counter = $('#counter').val();
        var city_id = '{{$projects->city_id}}';
        if(counter == 0){
            $.ajax({
                type:'POST',
                url:'{{ url('/')}}/load_more_property',
                data:{
                   "get_from" : get_to,
                   "city_id" : city_id,
                   "col" : 2,
                   "load_item" : 4,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                    $('#counter').val(1);
                    $("#loading_overlay").css("display", "block");
                },
                success:function(res) {
                  $('#counter').val(0);
                  $('#load_more_data').append(res);
                  //alert(get_to);
                  $('#count_property').val(get_to);
                  $("#loading_overlay").css("display", "none");
                },
				error: function (error) {
					$("#loading_overlay").css("display", "none");
					colsole.log(error);
				}
            });
        }
    }
function load_more_project(){
        var get_from = $('#count_project').val();
        get_from = parseInt(get_from);
        var get_to = (get_from + 2);
        var counter = $('#counter_project').val();
        var city_id = '{{$projects->city_id}}';
        if(counter == 0){
            $.ajax({
                type:'POST',
                url:'{{ url('/')}}/load_more_projects',
                data:{
                   "get_from" : get_to,
                   "city_id" : city_id,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                    $('#counter_project').val(1);
                    $("#loading_overlay").css("display", "block");
                },
                success:function(res) {
                  $('#counter_project').val(0);
                  $('#load_more_project').append(res);
                  //alert(get_to);
                  $('#count_project').val(get_to);
                  $("#loading_overlay").css("display", "none");
                },
				error: function (error) {
					$("#loading_overlay").css("display", "none");
					colsole.log(error);
				}
            });
        }
    }
    $(document).ready(function () {
      var owl = $('.loop');
      owl.owlCarousel({
        center: false,
        nav: true,
        items: 3,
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
            items: 3,
            nav: true,
			mouseDrag:true,
			touchDrag:true
          }
        },
        URLhashListener: false,
        autoplayHoverPause: true,
        startPosition: 'URLHash'
      });
	  
	  $('#show_more_am_btn').on('click', function(){
			$('#show_more_am').toggleClass('show');
		});
      /////////////////////
    $('#read_more').on('click', function(){
            $('#show_info').hide();
            $('#hide_info').show();
            $('#read_less').show();
            $(this).hide();
        });
    $('#read_less').on('click', function(){
            $('#show_info').show();
            $('#hide_info').hide();
            $('#read_more').show();
            $(this).hide();
        });
    $('#read_more2').on('click', function(){
            $('#show_info2').hide();
            $('#hide_info2').show();
            $('#read_less2').show();
            $(this).hide();
        });
    $('#read_less2').on('click', function(){
            $('#show_info2').show();
            $('#hide_info2').hide();
            $('#read_more2').show();
            $(this).hide();
        });
    $('#read_more3').on('click', function(){
            $('#show_info3').hide();
            $('#hide_info3').show();
            $('#read_less3').show();
            $(this).hide();
        });
    $('#read_less3').on('click', function(){
            $('#show_info3').show();
            $('#hide_info3').hide();
            $('#read_more3').show();
            $(this).hide();
        });
    $('#read_more_9').on('click', function(){
            $('#show_info_9').hide();
            $('#hide_info_9').show();
            $('#read_less_9').show();
            $(this).hide();
        });
    $('#read_less_9').on('click', function(){
            $('#show_info_9').show();
            $('#hide_info_9').hide();
            $('#read_more_9').show();
            $(this).hide();
        });
    /////////////////////
    $('#step_tour').on('click', function(){
        $('#step_1').hide();
        $('#step_2').show();
        $('#step_1_back').show();
        $('#save_ture_request').show();
        $(this).hide();
    });
    $('#step_1_back').on('click', function(){
        $('#step_1_back').hide();
        $('#step_1').show();
        $('#step_2').hide();
        $('#save_ture_request').hide();
        $('#step_tour').show();
    });
    
    @if(Session::has('success_sent'))
        $('#on_success').trigger('click');
    @endif
    /*
    var ctype = $('input:radio[name=schedule_tour]').val();
    if(ctype == 'personal'){
        $('#contact_mode').hide();
    }else{
        $('#contact_mode').show();
    }
    $('input:radio[name=schedule_tour]').on('click', function(){
        var ctype = $(this).val();
        if(ctype == 'personal'){
            $('#contact_mode').hide();
        }else{
            $('#contact_mode').show();
        }
    });
    */  
	$('#stop_video').on('click', function(){
		var video = document.getElementById("videoId");
		video.contentWindow.postMessage( '{"event":"command", "func":"stopVideo", "args":""}', '*');
	});
    });

$(window).on('load', function() {
 // code here
 var map_active = $('#places li').length;
    if(map_active == 0){
        $('#map_container').hide();
    }
});

$('#floor_accor').magnificPopup({
  delegate: 'a', // child items selector, by clicking on it popup will open
  type: 'image',
	closeOnBgClick: true,
	fixedContentPos: false,
	callbacks: {
		open: function() {
		  $('body').addClass('noscroll');
		},
		close: function() {
		  $('body').removeClass('noscroll');
		}
	}
});
$(function(){
	$(".accordion-button").accordion({
		collapsible: true,
		active: true
	});
});
/*
$('.open_media').magnificPopup({
     items: [<?php echo $items; ?>],
    gallery: {
		enabled: true,
		navigateByImgClick: true,
		preload: [0,1]
    },
    type: 'image',
	closeOnBgClick: true,
	fixedContentPos: false,
	callbacks: {
		open: function() {
		  $('body').addClass('noscroll');
		},
		close: function() {
		  $('body').removeClass('noscroll');
		}
	}
});*/
var today = new Date().toISOString().slice(0, 16);
document.getElementsByName("time")[0].min = today;
$(document).ready(function () {
	$('#open_media_modal').on('click', function(){
			var media_items = '<?php echo $items; ?>';
			var substr = media_items.split(',');
			var res ='';
			for(var i=0; i< substr.length; i++) {
				var mc = i+1;
			  if(substr[i] !=''){
				res+='<div class="pb-16"><img alt="{{$projects->seo_title}} '+mc+'" src="'+ substr[i] +'" class="img-flude w-100" /></div>';
			  }
			}
			$('#media_items').html(res);
			
		});
		
});
$(function() {
		const input = document.querySelector("#bro_phone");
		const errorMsg = document.querySelector("#error-msg");
		const validMsg = document.querySelector("#valid-msg");

		// here, the index maps to the error code returned from getValidationError - see readme
		const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

		// initialise plugin
		const iti = window.intlTelInput(input, {
		initialCountry: "ae",
		utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}",
		});

		const reset = () => {
			input.classList.remove("error");
			errorMsg.innerHTML = "";
			errorMsg.classList.add("hide");
			validMsg.classList.add("hide");
		};
		// on blur: validate
		input.addEventListener('blur', () => {
			reset();
			if (input.value.trim()) {
				if (iti.isValidNumber()) {
					validMsg.classList.remove("hide");
					$('#download_broucher_frm').attr('onsubmit','return true;');
					$("#bro_phone").val(iti.getNumber());
				} else {
					input.classList.add("error");
					const errorCode = iti.getValidationError();
					if(errorCode == '-99'){
						errorMsg.innerHTML = 'Invalid number';
					}else{
						errorMsg.innerHTML = errorMap[errorCode];
					}
					errorMsg.classList.remove("hide");
					$('#download_broucher_frm').attr('onsubmit','return false;');
				}
			}
		});
		// on keyup / change flag: reset
		input.addEventListener('change', reset);
		input.addEventListener('keyup', reset);
		
	});
$(function() {
		const input = document.querySelector("#phone_1");
		const errorMsg = document.querySelector("#error-msg1");
		const validMsg = document.querySelector("#valid-msg1");

		// here, the index maps to the error code returned from getValidationError - see readme
		const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

		// initialise plugin
		const iti = window.intlTelInput(input, {
		initialCountry: "ae",
		utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}",
		});

		const reset = () => {
			input.classList.remove("error");
			errorMsg.innerHTML = "";
			errorMsg.classList.add("hide");
			validMsg.classList.add("hide");
		};
		// on blur: validate
		input.addEventListener('blur', () => {
			reset();
			if (input.value.trim()) {
				if (iti.isValidNumber()) {
					validMsg.classList.remove("hide");
					$('#agent_contact_form').attr('onsubmit','return true;');
					$("#phone_1").val(iti.getNumber());
				} else {
					input.classList.add("error");
					const errorCode = iti.getValidationError();
					if(errorCode == '-99'){
						errorMsg.innerHTML = 'Invalid number';
					}else{
						errorMsg.innerHTML = errorMap[errorCode];
					}
					errorMsg.classList.remove("hide");
					$('#agent_contact_form').attr('onsubmit','return false;');
				}
			}
		});
		// on keyup / change flag: reset
		input.addEventListener('change', reset);
		input.addEventListener('keyup', reset);
		
	});
$(function() {
		const input = document.querySelector("#phone_2");
		const errorMsg = document.querySelector("#error-msg2");
		const validMsg = document.querySelector("#valid-msg2");

		// here, the index maps to the error code returned from getValidationError - see readme
		const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

		// initialise plugin
		const iti = window.intlTelInput(input, {
		initialCountry: "ae",
		utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}",
		});

		const reset = () => {
			input.classList.remove("error");
			errorMsg.innerHTML = "";
			errorMsg.classList.add("hide");
			validMsg.classList.add("hide");
		};
		// on blur: validate
		input.addEventListener('blur', () => {
			reset();
			if (input.value.trim()) {
				if (iti.isValidNumber()) {
					validMsg.classList.remove("hide");
					$('#agent_contact_form1').attr('onsubmit','return true;');
					var ph = $("#phone_2").val(iti.getNumber());
				} else {
					input.classList.add("error");
					const errorCode = iti.getValidationError();
					if(errorCode == '-99'){
						errorMsg.innerHTML = 'Invalid number';
					}else{
						errorMsg.innerHTML = errorMap[errorCode];
					}
					errorMsg.classList.remove("hide");
					$('#agent_contact_form1').attr('onsubmit','return false;');
				}
			}
		});
		// on keyup / change flag: reset
		input.addEventListener('change', reset);
		input.addEventListener('keyup', reset);
		
	});
$(function() {
		const input = document.querySelector("#phone_3");
		const errorMsg = document.querySelector("#error-msg3");
		const validMsg = document.querySelector("#valid-msg3");

		// here, the index maps to the error code returned from getValidationError - see readme
		const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

		// initialise plugin
		const iti = window.intlTelInput(input, {
		initialCountry: "ae",
		utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}",
		});

		const reset = () => {
			input.classList.remove("error");
			errorMsg.innerHTML = "";
			errorMsg.classList.add("hide");
			validMsg.classList.add("hide");
		};
		// on blur: validate
		input.addEventListener('blur', () => {
			reset();
			if (input.value.trim()) {
				if (iti.isValidNumber()) {
					validMsg.classList.remove("hide");
					$('#agent_contact_form2').attr('onsubmit','return true;');
					$("#phone_3").val(iti.getNumber());
				} else {
					input.classList.add("error");
					const errorCode = iti.getValidationError();
					if(errorCode == '-99'){
						errorMsg.innerHTML = 'Invalid number';
					}else{
						errorMsg.innerHTML = errorMap[errorCode];
					}
					errorMsg.classList.remove("hide");
					$('#agent_contact_form2').attr('onsubmit','return false;');
				}
			}
		});
		// on keyup / change flag: reset
		input.addEventListener('change', reset);
		input.addEventListener('keyup', reset);
		
	});
$(function() {
		const input = document.querySelector("#phone_4");
		const errorMsg = document.querySelector("#error-msg4");
		const validMsg = document.querySelector("#valid-msg4");

		// here, the index maps to the error code returned from getValidationError - see readme
		const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

		// initialise plugin
		const iti = window.intlTelInput(input, {
		initialCountry: "ae",
		utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}",
		});

		const reset = () => {
			input.classList.remove("error");
			errorMsg.innerHTML = "";
			errorMsg.classList.add("hide");
			validMsg.classList.add("hide");
		};
		// on blur: validate
		input.addEventListener('blur', () => {
			reset();
			if (input.value.trim()) {
				if (iti.isValidNumber()) {
					validMsg.classList.remove("hide");
					$('#send_tour').attr('onsubmit','return true;');
					$("#phone_4").val(iti.getNumber());
				} else {
					input.classList.add("error");
					const errorCode = iti.getValidationError();
					if(errorCode == '-99'){
						errorMsg.innerHTML = 'Invalid number';
					}else{
						errorMsg.innerHTML = errorMap[errorCode];
					}
					errorMsg.classList.remove("hide");
					$('#send_tour').attr('onsubmit','return false;');
				}
			}
		});
		// on keyup / change flag: reset
		input.addEventListener('change', reset);
		input.addEventListener('keyup', reset);
		
	});
</script>
@endpush