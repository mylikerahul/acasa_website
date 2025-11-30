@extends("admin.admin_app")
@section("content")
</div>
<script src="https://cdn.datatables.net/1.10.13/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<style>
.dropbtn {
  background-color: #04AA6D;
  color: white;
  border: none;
}
.dropdown {
  position: relative;
  display: inline-block;
}
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f1f1f1;
  min-width: 160px;top: 30px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}
.content_assign_to{min-width:550px;}
.dropdown-content a {
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
}
.dropdown-content a:hover {background-color: #ddd;}
.dropdown:hover .dropbtn {background-color: #3e8e41;}
.btn{font-size: 12px !important; padding: 6px !important;}
.p-7-12{padding: 7.2px 12px !important;}
table.dataTable thead > tr > th {
    padding-left: 40px;
    padding-right: 60px;
    white-space: nowrap;
}
table.dataTable thead .no-sort:after{display:none;}
.pr-20 {
    padding-right: 7px !important;
}

#search_box .select2-container .select2-selection--multiple{border: 1px solid #E2E2E2 !important;}
#search_box .search-img{top: 11px;}
.box1{padding: 6px 12px;border: 1px solid #CBCBCB;border-radius: 100px;margin-right:8px;margin-bottom:12px; float:left;width: auto;display: inline;}
.box1 label{font-style: normal;font-weight: 400;font-size: 13px;line-height: 17px;padding-left:7px;margin:0;}
.box1 label.bed_label{text-align:center; padding:0;min-width: 12px;}
.box1 input.for_prop1{border-radius: 100px;}
.pt-16{padding-top:16px;}
#s_min1, #s_max1{min-width: 343px;padding: 16px;top: 58px;}
#s_max1{right:0;}
.bedroom_data1{left: 0;width: 100%;height: 37px;top: 0;}
bedroom_data, .bedroom_data1, .for_prop1 {position: absolute;clip: rect(0,0,0,0);pointer-events: none;}
.s_heading {font-style: normal;font-weight: 600;font-size: 16px;margin-bottom: 16px;line-height: 24px;}
.search-img {position: absolute;top: 15px;left: 14px;z-index: 1;}
.select2-container .select2-selection--multiple {border: 1px solid #D0D5DD !important;box-shadow: 0px 4px 8px -2px rgba(16, 24, 40, 0.1), 0px 2px 4px -2px rgba(16, 24, 40, 0.06)  !important;
border-radius: 8px !important; min-height: 40px; padding-left: 36px;}
.select2-container--default .select2-search--inline .select2-search__field {padding-left: 4px;line-height:24px;min-height:24px;width:100% !important;}
.pb-24{padding-bottom: 24px !important;}
.arrow_up {display: none;}
.serach_drop{width: 100%; border: 1px solid #D0D5DD;border-radius: 8px;}
.selected_item.checked {background: #F5F5F5;border: 1px solid #333333 !important;}
</style>
<div id="main">
    <div class="container-fluid">
	<!--
    <ul class="list list-inline quick_links">
        <li><span><em>Quick Links - </em></span></li>
        @if(has_permission('property_read'))
        <li class="{{classActivePath('featuredproperties')}}"><a href="{{ URL::to('admin/featuredproperties') }}">Featured property</a></li>
        <li class="{{classActivePath('types')}}"><a href="{{ URL::to('admin/types') }}">Property Types</a></li>
        <li class="{{classActivePath('contact_us_list')}}"><a href="{{ URL::to('admin/contact_us_list') }}">Inquired User List </a></li>
        @endif
        @if(has_permission('property_create'))
        <li class="{{classActivePath('create-property')}}"><a href="{{ URL::to('create-property') }}">Add property</a></li>
        <li class="{{classActivePath('importproperties')}}"><a href="{{ URL::to('admin/importproperties') }}">Add Bulk Properties</a></li>
        @endif
	</ul-->
	<div class="clearfix"></div>
	<div class="page-header">
		<h2>All Listings <i class="fa fa-chevron-down" aria-hidden="true"></i></h2>
	</div>
	
<ul class="nav nav-tabs">
    <li class="active" data-column="" data-value=""><a data-toggle="tab" href="#all_properties">All Listing <span class="black_bg">{{$count_project}}</span></a></a></li>
    <li data-column="listing_type" data-value="Resale"><a data-toggle="tab" href="#sales">Sale <span class="black_bg">{{$count_project_sale}}</span></a></li>
    <li data-column="listing_type" data-value="Rental"><a data-toggle="tab" href="#rentals">Rent <span class="black_bg">{{$count_project_rent}}</span></a></li>
    <!--<li data-column="listing_type" data-value="Off plan"><a data-toggle="tab" href="#developments">New Project <span class="black_bg">{{$count_project_dev}}</span></a></li>-->
    <li data-column="user_id" data-value="{{Auth::User()->id}}"><a data-toggle="tab" href="#my_property">My Projects <span class="black_bg">{{$count_project_my}}</span></a></li>
    <!--<li><a data-toggle="tab" href="#add_tags_to_frontend">Tags For Frontend</a></li>-->
</ul>
<input type="hidden" id="data-column" value="" />
<input type="hidden" id="data-value" value="" />
<input type="hidden" id="data-count" value="10" />
<input type="hidden" id="inprocess" value="0" />
<?php
$column = 'id';
$order = 'desc';
if(!empty($_REQUEST)){
	foreach($_REQUEST as $k=>$v){
		if($k !='keyword'){
			$column = $k;
			$order = $v;
		}
	}
}
?>
</div>
<div class="row">
    <div class="tab-content w-100 p-0 border">
        <div id="all_properties" class="tab-pane fade in active">
            <div class="light_gray_bg gray_bg w-100 border-bottom">
                <div class="col-sm-6">
                    <form method="get" enctype="multipart/form-data">
                    <!--
					<div class="pull-left">
                        <button class="btn color-gray go_btn border btn-middle">Active <i class="fa fa-angle-down" aria-hidden="true"></i></button>
                    </div>-->
                    <div class="pr-10 pull-left">
                        <input type="text" value="{{(!empty($_GET['keyword']))? $_GET['keyword'] : ''}}" name="keyword" placeholder="Search by Project Name" class="input_small border pull-left input_bigger" style="height: 31px;" /><button type="submit" class="btn color-gray go_btn pull-left btn-middle"><i class="fa fa-search" aria-hidden="true"></i></button>
                    </div>
                    </form>
                    <div class="pr-10 pull-left">
                        <button type="button" data-toggle="modal" data-target="#more_filter" class="btn color-gray go_btn btn-middle">More Filters</button>
						<!-- Modal -->
						<div class="modal fade" id="more_filter" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
						  <div class="modal-dialog" role="document">
							<div class="modal-content">
								{!! Form::open(array('class'=>'m-w-100','id'=>'search_g','role'=>'form')) !!}
								<div class="modal-header">
								<h5 class="modal-title" id="exampleModalLabel">Filter</h5>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								  <span aria-hidden="true">&times;</span>
								</button>
							  </div>
							  <div class="modal-body">
								<div class="bg-white" id="search_box">
									<div class="row pl-16 pr-16">
										<div class="col-12 pb-12 pl-0 pr-0 pb-26 relative">
											<img class="search-img" src="{{ URL::asset('public/assets/charm_search.png') }}" />
											<select name="keyword1[]" id="keyword1" multiple class="form-control" placeholder="Enter your locations">
											<?php
											if(!empty($_REQUEST['keyword1'])){
												foreach($_REQUEST['keyword1'] as $key){
													echo '<option value="'.$key.'" selected="selected">'.$key.'</option>';
												}
											}
											?>
											</select>
										</div>
										<div class="col-6 pb-12 pl-0 pb-26 relative">
											<img class="search-img" src="{{ URL::asset('public/assets/charm_search.png') }}" />
											<select name="developer_id[]" id="developer_id" multiple class="form-control" placeholder="Enter your developer">
											<?php
											if(!empty($_REQUEST['developer_id'])){
												$s_dev = $_REQUEST['developer_id'];
												foreach($s_dev as $dev){
													$devlop = getINTDeveloperInfo($dev);
													echo '<option value="'.$devlop->id.'" selected="selected">'.$devlop->name.'</option>';
												}
											}
											?>
											</select>
										</div> 
										<div class="col-6 pb-12 pl-0 pr-0 pb-26 relative">
											<img class="search-img" src="{{ URL::asset('public/assets/charm_search.png') }}" />
											<select name="agent_id[]" id="agent_id" multiple class="form-control" placeholder="Enter your agent">
											<?php
											if(!empty($_REQUEST['agent_id'])){
												foreach($_REQUEST['agent_id'] as $agen){
													$agent = getUserInfo($agen);
													$agent_name='Agent Name';
													$full_name = (!empty($agent->full_name))? $agent->full_name : '';
													$name = (!empty($agent->name))? $agent->name : '';
													if($full_name !=''){
														$agent_name = $full_name;
													}
													if($name !=''){
														$agent_name = $name;
													}
													echo '<option value="'.$agent->id.'" selected="selected">'.$agent_name.'</option>';
												}
											}
											?>
											</select>
										</div>
										<div class="col-12 pb-12 pr-0 pb-0 pl-0 relative">
											<?php 
												$form_pro = '';
												$form_prop = 'Type';
												if(!empty($_REQUEST['for_prop'])){
													$form_pro = $_REQUEST['for_prop'];
													$form_prop = implode(',',$form_pro);
													$form_prop = substr($form_prop, 0, 10).'..';
												}
											?>
											<div class="s_heading">Types of Properties</div>
											<?php 
											$rtm_ch = '';$uc_ch = '';$a_ch='';$v_ch='';$th_ch='';$rs_ch='';$op_ch='';$r_ch = '';
											if(!empty($form_pro)){ $rtm_ch = (in_array('Ready to move', $form_pro))? 'checked' : ''; } 
											if(!empty($form_pro)){ $uc_ch = (in_array('under construction', $form_pro))? 'checked' : ''; }
											if(!empty($form_pro)){ $a_ch = (in_array('Apartments', $form_pro))? 'checked' : ''; }
											if(!empty($form_pro)){ $v_ch = (in_array('villas', $form_pro))? 'checked' : ''; }
											if(!empty($form_pro)){ $th_ch = (in_array('Townhouses', $form_pro))? 'checked' : ''; }
											if(!empty($form_pro)){ $rs_ch = (in_array('Resale', $form_pro))? 'checked' : ''; }
											if(!empty($form_pro)){ $op_ch = (in_array('Off plan', $form_pro))? 'checked' : ''; }
											if(!empty($form_pro)){ $r_ch = (in_array('Rental', $form_pro))? 'checked' : ''; }
											?>
											<label class="selected_item relative box1 {{$rtm_ch}}" for="ready_to_move"><input type="checkbox" class="for_prop1" id="ready_to_move1" {{$rtm_ch}} name="for_prop[]" value="Ready to move" data-item="Ready to Move"  /><label for="ready_to_move1">Ready to move in</label></label>
											<label class="selected_item relative box1 {{$uc_ch}}" for="under_construction"><input type="checkbox" class="for_prop1" id="under_construction1" name="for_prop[]" {{$uc_ch}} value="under construction" data-item="Under Construction" /><label for="under_construction1">Under construction</label></label>
											<label class="selected_item relative box1 {{$a_ch}}" for="apartment">
											<input type="checkbox" class="for_prop1" id="apartment1" name="for_prop[]" {{$a_ch}} value="Apartments" data-item="Apartments" /><label for="apartment1">Apartments</label></label>
											<label class="selected_item relative box1 {{$v_ch}}" for="Villa1"><input type="checkbox" class="for_prop1" id="Villa1" name="for_prop[]" {{$v_ch}} value="villas" data-item="Villas" /><label for="Villa1">Villas</label></label>
											<label class="selected_item relative box1 {{$th_ch}}" for="townhouse1"><input type="checkbox" class="for_prop1" id="townhouse1" name="for_prop[]" {{$th_ch}} value="Townhouses" data-item="Town houses" /><label for="townhouse1">Town houses</label></label>
											<label class="selected_item relative box1 {{$rs_ch}}" for="sale"><input type="checkbox" class="for_prop1" id="sale1" name="for_prop[]" {{$rs_ch}} value="Resale" data-item="Sale" /><label for="sale1">Sale</label></label>
											<label class="selected_item relative box1 {{$op_ch}}" for="new_development"><input type="checkbox" class="for_prop1" id="new_development1" name="for_prop[]" {{$op_ch}} value="Off plan" data-item="New Development" /><label for="new_development1">New Development</label></label>
											<label class="selected_item relative box1 {{$r_ch}}" for="rent"><input type="checkbox" class="for_prop1" id="rent1" name="for_prop[]" {{$r_ch}} value="Rental" data-item="Rent" /><label for="rent1">Rent</label></label>
										</div>
										<div class="col-12 pb-12 pl-0 pr-0 pt-0 pb-0 relative bed1">
											<?php 
												$rooms = 'Bedroom';
												$roo = array();
												if(!empty($_REQUEST['rooms'])){
													$roo = $_REQUEST['rooms'];
													$iroom = implode(',',$roo);
													$rooms = str_replace(' Bed', '',$iroom);
													$rooms = substr($rooms, 0, 10).' Bed..';
												}
											?>
											<div class="s_heading">Bedrooms</div>
											<label class="selected_item relative box1 <?php echo (in_array('studio', $roo))? 'checked' : '' ?>">
												<input type="checkbox" <?php echo (in_array('studio', $roo))? 'checked' : '' ?> class="bedroom_data1" id="studio1" name="rooms[]" value="studio"  data-item="Studio" />
												<label class="bed_label" for="studio1">Studio</label>
											</label>
											<?php
											for($i=1 ;$i<10 ; $i++){
												if($i==1){ $room = 'Bedroom'; }else{$room = 'Bedroom';} 
											?>
												<label class="selected_item relative box1 <?php echo (in_array($i.' '.$room, $roo))? 'checked' : '' ?>">
													<input type="checkbox" <?php echo (in_array($i.' '.$room, $roo))? 'checked' : '' ?> class="bedroom_data1" id="bedroom1_{{ @$i }}" name="rooms[]" value="{{ @$i }} {{$room}}" data-item="{{@$i}}" />
													<label class="bed_label" for="bedroom1_{{ @$i }}"> {{ @$i }}</label>
												</label>
											<?php } ?> 
										</div>
										<div class="col-12 pb-12 pl-0 pr-0 pt-0 pb-0 relative">
											<?php
											$sfp ='';
											$stp ='';
											if(!empty($_REQUEST['price_from'])){
												$fp = 'AED '.number_format($_REQUEST['price_from']);
												$sfp = $_REQUEST['price_from'];
											}
											if(!empty($_REQUEST['price_to'])){
												if($_REQUEST['price_to'] == 'any'){
														$tp = 'Any';
												}else{
													$tp = 'AED '.number_format($_REQUEST['price_to']);
												}
												$stp = $_REQUEST['price_to'];
											}
											$sp = (!empty($fp))? $fp .' - ' : '';
											$sp .=(!empty($tp))? $tp : '';
											?>
											
											<div class="s_heading pb">Selecy Price</div>
											<div class="row pl-16 pr-16">
												<div class="col-6 pl-0 pr-0">
													<div class="s_heading_small">Minimum:</div>
													<ul class="list-inline row pb-12 m-w-100 m-0 p-0">
														<li class="list-inline-item dropdown col-12 pl-0 m-0">
															<div class="togg1 box1 m-w-100 mb-0 serach_drop">
																<span class="text-start pull-left" id="min_choose1"><?php echo (!empty($fp))? $fp : '0 AED'; ?></span> 
																<svg class="svg-icon arrow_down pull-right" style="margin-top: 3px;" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
																<svg class="svg-icon arrow_up pull-right" style="margin-top: 3px;" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
															</div>
															<div class="dropdown-menu drop-container1 newdrop1 pr-0" id="s_min1">
																 <label class="selected_item box1 link"><input type="radio" id="fg0" name="price_from" {{($sfp == '0') ? 'checked' : ''}} value="0" data-item="0 AED" /><label for="fg0">0 AED</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="fg500000" name="price_from" {{($sfp == '500000') ? 'checked' : ''}} value="500000" data-item="AED 500,000" /><label for="fg500000">AED 500,000</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="fg1000000" name="price_from" {{($sfp == '1000000') ? 'checked' : ''}} value="1000000" data-item="AED 1000,000" /><label for="fg1000000">AED 1,000,000</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="fg5000000" name="price_from" {{($sfp == '5000000') ? 'checked' : ''}} value="5000000" data-item="AED 5000,000" /><label for="fg5000000">AED 5,000,000</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="fg10000000" name="price_from" {{($sfp == '10000000') ? 'checked' : ''}} value="10000000" data-item="AED 10,000,000" /><label for="fg10000000">AED 10,000,000</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="fg20000000" name="price_from" {{($sfp == '20000000') ? 'checked' : ''}} value="20000000" data-item="AED 20,000,000" /><label for="fg20000000">AED 20,000,000</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="fg50000000" name="price_from" {{($sfp == '50000000') ? 'checked' : ''}} value="50000000" data-item="AED 50,000,000" /><label for="fg50000000">AED 50,000,000</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="fg100000000" name="price_from" {{($sfp == '100000000') ? 'checked' : ''}} value="100000000" data-item="AED 100,000,000" /><label for="fg100000000">AED 100,000,000</label></label>
															</div>
														</li>
													</ul>
												</div>
												<div class="col-6 pl-0 pr-0">
													<div class="s_heading_small">Maximum:</div>
													<ul class="list-inline row pb-12 m-w-100 m-0 p-0">
														<li class="list-inline-item dropdown col-12 pl-0 m-0">
															<div class="togg1 box1 m-w-100 mb-0 serach_drop">
																<span class="text-start pull-left" id="max_choose1">{{(!empty($tp))? $tp : 'Any'}}</span> 
																<svg class="svg-icon arrow_down pull-right" style="margin-top: 3px;" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
																<svg class="svg-icon arrow_up pull-right" style="margin-top: 3px;" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
															</div>
															<div class="dropdown-menu drop-container1 left-unset newdrop1 pr-0" id="s_max1">
																<label class="selected_item box1 link"><input type="radio" id="any1" name="price_to" {{($stp == 'any') ? 'checked' : ''}} value="any" data-item="any" /><label for="any1">Any</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="tg1000000" name="price_to" {{($stp == '1000000') ? 'checked' : ''}} value="1000000" data-item="AED 1000,000" /><label for="tg1000000">AED 1,000,000</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="tg5000000" name="price_to" {{($stp == '5000000') ? 'checked' : ''}} value="5000000" data-item="AED 5000,000" /><label for="tg5000000">AED 5,000,000</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="tg10000000" name="price_to" {{($stp == '10000000') ? 'checked' : ''}} value="10000000" data-item="AED 10,000,000" /><label for="tg10000000">AED 10,000,000</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="tg20000000" name="price_to" {{($stp == '20000000') ? 'checked' : ''}} value="20000000" data-item="AED 20,000,000" /><label for="tg20000000">AED 20,000,000</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="tg50000000" name="price_to" {{($stp == '50000000') ? 'checked' : ''}} value="50000000" data-item="AED 50,000,000" /><label for="tg50000000">AED 50,000,000</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="tg100000000" name="price_to" {{($stp == '100000000') ? 'checked' : ''}} value="100000000" data-item="AED 100,000,000" /><label for="tg100000000">AED 100,000,000</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="tg500000000" name="price_to" {{($stp == '500000000') ? 'checked' : ''}} value="500000000" data-item="AED 500,000,000" /><label for="tg500000000">AED 500,000,000</label></label>
															</div>
														</li>
													</ul>
												</div>
											</div>
										</div>
										<div class="col-12 pb-12 pl-0 pr-0 pt-16 pb-16 relative">
											<?php
											$asfp ='';
											$astp ='';
											$sqft = 'Sq.ft';
											if(!empty($_REQUEST['area'])){
												$afp = number_format($_REQUEST['area']).' '.$sqft;
												$asfp = $_REQUEST['area'];
											}
											if(!empty($_REQUEST['area_end'])){
												if($_REQUEST['area_end'] == 'any'){
														$atp = 'Any';
												}else{
													$atp = number_format($_REQUEST['area_end']).' '.$sqft;
												}
												$astp = $_REQUEST['area_end'];
											}
											$asp = (!empty($afp))? $afp .' - ' : '';
											$asp .=(!empty($atp))? $atp : '';
											?>
											
											<div class="s_heading pb">Area</div>
											<div class="row pl-16 pr-16">
												<div class="col-6 pl-0 pr-0">
													<div class="s_heading_small">Minimum:</div>
													<ul class="list-inline row pb-12 m-w-100 m-0 p-0">
														<li class="list-inline-item dropdown col-12 pl-0 m-0">
															<div class="togg1 box1 m-w-100 mb-0 serach_drop">
																<span class="text-start pull-left" id="min_choose_area"><?php echo (!empty($afp))? $afp : '0 '.$sqft; ?></span> 
																<svg class="svg-icon arrow_down pull-right" style="margin-top: 3px;" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
																<svg class="svg-icon arrow_up pull-right" style="margin-top: 3px;" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
															</div>
															<div class="dropdown-menu drop-container1 newdrop1 pr-0" id="s_min1">
																 <label class="selected_item box1 link"><input type="radio" id="a0" name="area" {{($asfp == '0') ? 'checked' : ''}} value="0" data-item="0 {{$sqft}}" /><label for="fg0">0 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="a50" name="area" {{($asfp == '50') ? 'checked' : ''}} value="50" data-item="50 {{$sqft}}" /><label for="a50">50 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="a100" name="area" {{($asfp == '100') ? 'checked' : ''}} value="100" data-item="100 {{$sqft}}" /><label for="a100">100 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="a500" name="area" {{($asfp == '500') ? 'checked' : ''}} value="500" data-item="500 {{$sqft}}" /><label for="a500">500 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="a1000" name="area" {{($asfp == '1000') ? 'checked' : ''}} value="1000" data-item="1,000 {{$sqft}}" /><label for="a1000">1,000 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="a1500" name="area" {{($asfp == '1500') ? 'checked' : ''}} value="1500" data-item="1,500 {{$sqft}}" /><label for="a1500">1,500 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="a2000" name="area" {{($asfp == '2000') ? 'checked' : ''}} value="2000" data-item="2,000 {{$sqft}}" /><label for="a2000">2,000 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="a2500" name="area" {{($asfp == '2500') ? 'checked' : ''}} value="2500" data-item="2,500 {{$sqft}}" /><label for="a2500">2,500 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="a3000" name="area" {{($asfp == '3000') ? 'checked' : ''}} value="3000" data-item="3,000 {{$sqft}}" /><label for="a3000">3,000 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="a3500" name="area" {{($asfp == '3500') ? 'checked' : ''}} value="3500" data-item="3,500 {{$sqft}}" /><label for="a3500">3,500 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="a4000" name="area" {{($asfp == '4000') ? 'checked' : ''}} value="4000" data-item="4,000 {{$sqft}}" /><label for="a4000">4,000 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="a4500" name="area" {{($asfp == '4500') ? 'checked' : ''}} value="4500" data-item="4,500 {{$sqft}}" /><label for="a4500">4,500 {{$sqft}}</label></label>
															</div>
														</li>
													</ul>
												</div>
												<div class="col-6 pl-0 pr-0">
													<div class="s_heading_small">Maximum:</div>
													<ul class="list-inline row pb-12 m-w-100 m-0 p-0">
														<li class="list-inline-item dropdown col-12 pl-0 m-0">
															<div class="togg1 box1 m-w-100 mb-0 serach_drop">
																<span class="text-start pull-left" id="max_choose_area">{{(!empty($atp))? $atp : 'Any'}}</span> 
																<svg class="svg-icon arrow_down pull-right" style="margin-top: 3px;" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
																<svg class="svg-icon arrow_up pull-right" style="margin-top: 3px;" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
															</div>
															<div class="dropdown-menu drop-container1 left-unset newdrop1 pr-0" id="s_max1">
																<label class="selected_item box1 link"><input type="radio" id="any1" name="area_end" {{($astp == 'any') ? 'checked' : ''}} value="any" data-item="any" /><label for="any1">Any</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="ae100" name="area_end" {{($astp == '100') ? 'checked' : ''}} value="100" data-item="100 {{$sqft}}" /><label for="ae100">100 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="ae500" name="area_end" {{($astp == '500') ? 'checked' : ''}} value="500" data-item="500 {{$sqft}}" /><label for="ae500">500 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="ae1000" name="area_end" {{($astp == '1000') ? 'checked' : ''}} value="1000" data-item="1,000 {{$sqft}}" /><label for="ae1000">1,000 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="ae1500" name="area_end" {{($astp == '1500') ? 'checked' : ''}} value="1500" data-item="1,500 {{$sqft}}" /><label for="ae1500">1,500 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="ae2000" name="area_end" {{($astp == '2000') ? 'checked' : ''}} value="2000" data-item="2,000 {{$sqft}}" /><label for="ae2000">2,000 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="ae2500" name="area_end" {{($astp == '2500') ? 'checked' : ''}} value="2500" data-item="2,500 {{$sqft}}" /><label for="ae2500">2,500 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="ae3000" name="area_end" {{($astp == '3000') ? 'checked' : ''}} value="3000" data-item="3,000 {{$sqft}}" /><label for="ae3000">3,000 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="ae3500" name="area_end" {{($astp == '3500') ? 'checked' : ''}} value="3500" data-item="3,500 {{$sqft}}" /><label for="ae3500">3,500 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="ae4000" name="area_end" {{($astp == '4000') ? 'checked' : ''}} value="4000" data-item="4,000 {{$sqft}}" /><label for="ae4000">4,000 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="ae4500" name="area_end" {{($astp == '4500') ? 'checked' : ''}} value="4500" data-item="4,500 {{$sqft}}" /><label for="ae4500">4,500 {{$sqft}}</label></label>
																 <label class="selected_item box1 link"><input type="radio" id="ae5000" name="area_end" {{($astp == '5000') ? 'checked' : ''}} value="5000" data-item="5,000 {{$sqft}}" /><label for="ae4500">5,000 {{$sqft}}</label></label>
															</div>
														</li>
													</ul>
												</div>
											</div>
										</div>
									</div>
								</div>
							  </div>
							  <div class="modal-footer">
								<button type="reset" class="btn btn-secondary reset" data-dismiss="modal">Cancel</button>
								<button type="submit" name="more_filter" class="btn btn-success">Search</button>
							  </div>
							  	{!! Form::close() !!}
							</div>
						  </div>
						</div>
                    </div>
                </div>
                <div class="pull-right text-right">
                    <!--<div class="pr-10 pull-left">
                        <button class="no-btn bold" style="padding: 8px !important;">View</button>
                    </div>-->
                    <div class="pr-10 pull-left">
                        <div class="btn-group" role="group" aria-label="Basic example">
                            <button href="javascript:void(0)" data-toggle="modal" data-target="#overview" class="btn btn-secondary btn_select btn-middle">Overview&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                            <!--<button href="javascript:void(0)" data-toggle="modal" data-target="#overview" class="btn btn-secondary btn-middle" style="font-size: 19px;padding: 4px 10px;"><i class="fa fa-cogs" aria-hidden="true"></i>&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-100 pl-14 border-bottom">
                <div class="gray_bg w-100">
                    <div class="btn-group pr-10" role="group" aria-label="Basic example">
					@if(iupcheck('add_new', 'property') == 1)
                        <a href="{{ URL::to('admin/properties/add') }}" class="btn btn-secondary btn_select"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;New Property</a>
                    @endif
					@if(iupcheck('update', 'property') == 1)
						<a href="#" target="_blank" class="btn btn-secondary btn-light edit_item p-7-12" style="margin-top: -1px;border-radius: 4px;">Edit Property</a>
                    @endif
					</div>
    
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <button type="button" data-type="property" class="btn btn-secondary btn-light download_brochure" style="border-radius: 4px;">Download Brochure</button>
                        <a href="#" target="_blank" class="btn btn-secondary btn-light share_item" style="border-radius: 4px;">Share</a>
                    </div>
                    <div class="btn-group pr-10 dropdown" role="group" aria-label="Basic example">
                        <button type="button" class="btn btn-secondary btn_select dropbtn" style="border: 1px solid #2771b7; margin-top: 1px;">Change Status&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                        <div class="dropdown-content status_item">
                            <a href="javascript:void(0)" class="change_status" data-attr="2">Draft</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="1">Publish</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="3">Content creation</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="4">SOLD / Rented</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="5">Archived</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="0">Unpublish</a>
                        </div>
                        <button type="button" class="btn btn-secondary btn-light drop_assign_to">Assign To&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                        <div class="dropdown-content content_assign_to">
                            <div class="col-sm-12 pt-10 pb-10 pl-10 pr-10">
                                @foreach(\App\Models\User::where(['status'=>'1', 'usertype'=>'Agents'])->get() as $agent)
                                <div class="col-sm-4 pl-0 pr-10">
                                    <div class="form-check">
                                      <input class="form-check-input assign_to_agent" type="radio" name="assign_to_agent" value="{{$agent->id}}">
                                      <label class="form-check-label">
                                        {{$agent->full_name}}
                                      </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
						@if(iupcheck('remove', 'property') == 1)
                        <a href="javascript:void(0)" class="btn btn-secondary btn-light delete_item"><i class="md md-delete"></i> Delete</a>
						@endif
                        <a href="javascript:void(0)" data-toggle="modal" data-target="#clonenumber" class="btn btn-secondary btn-light"><i class="fa fa-files-o" aria-hidden="true"></i> Clone</a>
                        <a href="javascript:void(0)" data-toggle="modal" data-target="#upload_item" class="btn btn-secondary btn-light"><i class="fa fa-upload" aria-hidden="true"></i> Bulk Upload</a>
                        <a href="javascript:void(0)" data-toggle="modal" data-target="#upload_item_project_ref" class="btn btn-secondary btn-light"><i class="fa fa-upload" aria-hidden="true"></i> Upload Property by Project Ref</a>
                        <a data-href="/admin/download_active_property" id="export" onclick="exportTasks(event.target);" class="btn btn-secondary btn-light"><i class="fa fa-download" aria-hidden="true"></i> Download Property (CSV)</a>
                        <div class="modal fade" id="upload_item_project_ref" tabindex="-1" role="dialog" aria-labelledby="UploadItem" aria-hidden="true">
                          <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <form id="import_project_ref_csv" method="post" enctype="multipart/form-data">
                                    {{ csrf_field() }}
                                    <div class="modal-header">
                                        <h5 class="modal-title pull-left">Upload Property By Project Refrence ID</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="modal-body">
                                        <div class="col-sm-12 p-0">
                                            <div id="import_project_ref_success"></div>
                                            <div class="col-sm-7 p-0">
                                                <div class="form-group row">
                                                    <label for="inputPassword" class="col-sm-3 col-form-label">Attach File In CSV</label>
                                                    <div class="col-sm-9">
                                                        <input type="file" class="form-control" name="csvfile" accept=".csv">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-5 p-0">
                                                <div class="w-100 mb-20 text-right">
                                                    <a href="{{url('/public/uploads/csv/sample_project_ref.csv')}}" class="btn color-gray go_btn btn-middle"><i class="fa fa-download" aria-hidden="true"></i>&nbsp;Download Sample CSV</a>
                                                </div>
                                            </div>    
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" id="import_csv_project_ref_submit" class="btn btn-primary"><span class="hidden" id="media_uploading_project_ref_icon"><i class="fa fa-refresh fa-spin" style="font-size: 13px;margin-right: 10px;"></i></span> Import CSV</button>
                                    </div>
                                </form>
                            </div>
                          </div>
                        </div>
                        <div class="modal fade" id="upload_item" tabindex="-1" role="dialog" aria-labelledby="UploadItem" aria-hidden="true">
                          <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <form id="import_csv" method="post" enctype="multipart/form-data">
                                    {{ csrf_field() }}
                                    <div class="modal-header">
                                        <h5 class="modal-title pull-left">Upload Project OR Property</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="modal-body">
                                        <div class="col-sm-12 p-0">
                                            <div id="import_success"></div>
                                            <div class="col-sm-7 p-0">
                                                <div class="form-group row">
                                                    <label for="inputPassword" class="col-sm-3 col-form-label">Attach File In CSV</label>
                                                    <div class="col-sm-9">
                                                        <input type="file" class="form-control" name="csvfile" accept=".csv">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-5 p-0">
                                                <div class="w-100 mb-20 text-right">
                                                    <a href="{{url('/public/uploads/csv/sample.csv')}}" class="btn color-gray go_btn btn-middle"><i class="fa fa-download" aria-hidden="true"></i>&nbsp;Download Sample CSV</a>
                                                </div>
                                            </div>    
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" id="import_csv_submit" class="btn btn-primary"><span class="hidden" id="media_uploading_icon"><i class="fa fa-refresh fa-spin" style="font-size: 13px;margin-right: 10px;"></i></span> Import CSV</button>
                                    </div>
                                </form>
                            </div>
                          </div>
                        </div>
                        <div class="modal fade bd-example-modal-sm" id="clonenumber" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                          <div class="modal-dialog modal-sm" role="document">
                            <div class="modal-content col-sm">
                              <div class="modal-header">
                                <h5 class="modal-title pull-left" id="exampleModalLabel">Property Cloneing</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                  <span aria-hidden="true">&times;</span>
                                </button>
                                <div class="clearfix"></div>
                              </div>
                              <div class="modal-body">
                                <div class="form-group row">
                                    <label for="inputPassword" class="col-sm-5 col-form-label">Number of Clone</label>
                                    <div class="col-sm-7">
                                        <select class="form-control" id="clone_number">
                                            @for($i=1; $i<=100; $i++)
                                            <option value="{{$i}}">{{$i}}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" id="clone_click" class="btn btn-primary">Clone</button>
                              </div>
                            </div>
                          </div>
                        </div>
                    </div>
                </div>
	        </div>
    	    <div class="w-100" style="padding:10px 30px; overflow-x: auto; width: 100% !important;">
                <table class="table table-striped table-hover dt-responsive table-bordered table_custome" cellspacing="0" width="100%">
                   <?php echo property_table_thead(); ?>
                    <tbody>
						@if(has_permission('property_read'))
						<?php echo property_table_tr($propertieslist); ?>
						@else
						<tr>
						   <td colspan="14" align="center">
							   <em>Permission denide</em>
						   </td>
						</tr>
						@endif 
                    </tbody>
                </table>
    	    </div>
	    </div>
	    <div id="sales" class="tab-pane p-10 fade">
            <div class="light_gray_bg gray_bg w-100 border-bottom">
                <div class="col-sm-6">
                    <div class="pull-left">
                        <button class="btn color-gray go_btn border btn-middle">Active <i class="fa fa-angle-down" aria-hidden="true"></i></button>
                    </div>
                    <div class="pr-10 pull-left">
                        <input type="text" placeholder="Search by ID" class="input_small border pull-left input_bigger" style="height: 31px;" /><button class="btn color-gray go_btn pull-left btn-middle"><i class="fa fa-search" aria-hidden="true"></i></button>
                    </div>
                    <div class="pr-10 pull-left">
                        <button class="btn color-gray go_btn btn-middle">More Filters</button>
                    </div>
                </div>
                <div class="pull-right text-right">
                    <!--<div class="pr-10 pull-left">
                        <button class="no-btn bold" style="padding: 8px !important;">View</button>
                    </div>-->
                    <div class="pr-10 pull-left">
                        <div class="btn-group" role="group" aria-label="Basic example">
                            <button href="javascript:void(0)" data-toggle="modal" data-target="#overview" class="btn btn-secondary btn_select btn-middle">Overview&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                            <!--<button type="button" class="btn btn-secondary btn-middle" style="font-size: 19px; padding: 4px 10px;"><i class="fa fa-cogs" aria-hidden="true"></i>&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-100 pl-14 border-bottom">
                <div class="gray_bg w-100">
                    <div class="btn-group pr-10" role="group" aria-label="Basic example">
                    @if(iupcheck('add_new', 'property') == 1)
                        <a href="{{ URL::to('admin/properties/add') }}" class="btn btn-secondary btn_select"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;New Property</a>
                    @endif
					@if(iupcheck('update', 'property') == 1)
						<a href="#" target="_blank" class="btn btn-secondary btn-light edit_item p-7-12" style="margin-top: -1px;border-radius: 4px;">Edit Property</a>
                    @endif
                    </div>
    
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <button type="button" data-type="property" class="btn btn-secondary btn-light download_brochure">Download Brochure</button>
                        <a href="#" target="_blank" class="btn btn-secondary btn-light share_item">Share</a>
                    </div>
                    <div class="btn-group pr-10 dropdown" role="group" aria-label="Basic example">
                        <button type="button" class="btn btn-secondary btn_select dropbtn">Change Status&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                        <div class="dropdown-content status_item">
                            <a href="javascript:void(0)" class="change_status" data-attr="2">Draft</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="1">Publish</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="3">Content creation</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="4">SOLD / Rented</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="5">Archived</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="0">Unpublish</a>
                        </div>
                        <button type="button" class="btn btn-secondary btn-light drop_assign_to">Assign To&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                        <div class="dropdown-content content_assign_to">
                            <div class="col-sm-12 pt-10 pb-10 pl-10 pr-10">
                                @foreach(\App\Models\User::where(['status'=>'1', 'usertype'=>'Agents'])->get() as $agent)
                                <div class="col-sm-4 pl-0 pr-10">
                                    <div class="form-check">
                                      <input class="form-check-input assign_to_agent" type="radio" name="assign_to_agent" value="{{$agent->id}}">
                                      <label class="form-check-label">
                                        {{$agent->full_name}}
                                      </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
						@if(iupcheck('remove', 'property') == 1)
                        <a href="javascript:void(0)" class="btn btn-secondary btn-light delete_item"><i class="md md-delete"></i> Delete</a>
						@endif
                    </div>
                </div>
	        </div>
    	    <div class="w-100" style="overflow-x: auto; padding:10px 30px;">
    	       <table class="table table-striped table-hover dt-responsive table-bordered table_custome" cellspacing="0" width="100%">
                    <?php echo property_table_thead(); ?>
                    <tbody>
                    @if(has_permission('property_read'))
                    <?php echo property_table_tr($project_sale); ?>
                   @else
                   <tr>
                   <td colspan="14" align="center">
                       <em>Permission denide</em>
                   </td>
                        
                    </tr>
                    @endif 
                    </tbody>
                </table>
    	    </div>
	    </div>
	    <div id="rentals" class="tab-pane p-10 fade">
            <div class="light_gray_bg gray_bg w-100 border-bottom">
                <div class="col-sm-6">
                    <div class="pull-left">
                        <button class="btn color-gray go_btn border btn-middle">Active <i class="fa fa-angle-down" aria-hidden="true"></i></button>
                    </div>
                    <div class="pr-10 pull-left">
                        <input type="text" placeholder="Search by ID" class="input_small border pull-left input_bigger" style="height: 31px;" /><button class="btn color-gray go_btn pull-left btn-middle"><i class="fa fa-search" aria-hidden="true"></i></button>
                    </div>
                    <div class="pr-10 pull-left">
                        <button class="btn color-gray go_btn btn-middle">More Filters</button>
                    </div>
                </div>
                <div class="pull-right text-right">
                    <!--<div class="pr-10 pull-left">
                        <button class="no-btn bold" style="padding: 8px !important;">View</button>
                    </div>-->
                    <div class="pr-10 pull-left">
                        <div class="btn-group" role="group" aria-label="Basic example">
                            <button href="javascript:void(0)" data-toggle="modal" data-target="#overview" class="btn btn-secondary btn_select btn-middle">Overview&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                            <!--<button type="button" class="btn btn-secondary btn-middle" style="font-size: 19px; padding: 4px 10px;"><i class="fa fa-cogs" aria-hidden="true"></i>&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-100 pl-14 border-bottom">
                <div class="gray_bg w-100">
                    <div class="btn-group pr-10" role="group" aria-label="Basic example">
                    @if(iupcheck('add_new', 'property') == 1)
                        <a href="{{ URL::to('admin/properties/add') }}" class="btn btn-secondary btn_select"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;New Property</a>
                    @endif
					@if(iupcheck('update', 'property') == 1)
						<a href="#" target="_blank" class="btn btn-secondary btn-light edit_item p-7-12" style="margin-top: -1px;border-radius: 4px;">Edit Property</a>
                    @endif
                    </div>
    
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <button type="button" data-type="property" class="btn btn-secondary btn-light download_brochure">Download Brochure</button>
                        <a href="#" target="_blank" class="btn btn-secondary btn-light share_item">Share</a>
                    </div>
                    <div class="btn-group pr-10 dropdown" role="group" aria-label="Basic example">
                        <button type="button" class="btn btn-secondary btn_select dropbtn">Change Status&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                        <div class="dropdown-content status_item">
                            <a href="javascript:void(0)" class="change_status" data-attr="2">Draft</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="1">Publish</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="3">Content creation</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="4">SOLD / Rented</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="5">Archived</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="0">Unpublish</a>
                        </div>
                        <button type="button" class="btn btn-secondary btn-light drop_assign_to">Assign To&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                        <div class="dropdown-content content_assign_to">
                            <div class="col-sm-12 pt-10 pb-10 pl-10 pr-10">
                                @foreach(\App\Models\User::where(['status'=>'1', 'usertype'=>'Agents'])->get() as $agent)
                                <div class="col-sm-4 pl-0 pr-10">
                                    <div class="form-check">
                                      <input class="form-check-input assign_to_agent" type="radio" name="assign_to_agent" value="{{$agent->id}}">
                                      <label class="form-check-label">
                                        {{$agent->full_name}}
                                      </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
						@if(iupcheck('remove', 'property') == 1)
                        <a href="javascript:void(0)" class="btn btn-secondary btn-light delete_item"><i class="md md-delete"></i> Delete</a>
						@endif
                    </div>
                </div>
	        </div>
    	    <div class="w-100" style="overflow-x: auto; padding:10px 30px;">
    	       <table class="table table-striped table-hover dt-responsive table-bordered table_custome" cellspacing="0" width="100%">
                    <?php echo property_table_thead(); ?>
                    <tbody>
                    @if(has_permission('property_read'))
                    <?php echo property_table_tr($project_rent); ?>
                   @else
                   <tr>
                   <td colspan="14" align="center">
                       <em>Permission denide</em>
                   </td>
                        
                    </tr>
                    @endif 
                    </tbody>
                </table>
    	    </div>
	    </div>
	    <div id="my_property" class="tab-pane p-10 fade">
            <div class="light_gray_bg gray_bg w-100 border-bottom">
                <div class="col-sm-6">
                    <div class="pull-left">
                        <button class="btn color-gray go_btn border btn-middle">Active <i class="fa fa-angle-down" aria-hidden="true"></i></button>
                    </div>
                    <div class="pr-10 pull-left">
                        <input type="text" placeholder="Search by ID" class="input_small border pull-left input_bigger" style="height: 31px;" /><button class="btn color-gray go_btn pull-left btn-middle"><i class="fa fa-search" aria-hidden="true"></i></button>
                    </div>
                    <div class="pr-10 pull-left">
                        <button class="btn color-gray go_btn btn-middle">More Filters</button>
                    </div>
                </div>
                <div class="pull-right text-right">
                    <!--<div class="pr-10 pull-left">
                        <button class="no-btn bold" style="padding: 8px !important;">View</button>
                    </div>-->
                    <div class="pr-10 pull-left">
                        <div class="btn-group" role="group" aria-label="Basic example">
                            <button href="javascript:void(0)" data-toggle="modal" data-target="#overview" class="btn btn-secondary btn_select btn-middle">Overview&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                            <!--<button type="button" class="btn btn-secondary btn-middle" style="font-size: 19px; padding: 4px 10px;"><i class="fa fa-cogs" aria-hidden="true"></i>&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>-->
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-100 pl-14 border-bottom">
                <div class="gray_bg w-100">
                    <div class="btn-group pr-10" role="group" aria-label="Basic example">
                    @if(iupcheck('add_new', 'property') == 1)
                        <a href="{{ URL::to('admin/properties/add') }}" class="btn btn-secondary btn_select"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;New Property</a>
                    @endif
					@if(iupcheck('update', 'property') == 1)
						<a href="#" target="_blank" class="btn btn-secondary btn-light edit_item p-7-12" style="margin-top: -1px;border-radius: 4px;">Edit Property</a>
                    @endif
                    </div>
    
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <button type="button" data-type="property" class="btn btn-secondary btn-light download_brochure">Download Brochure</button>
                        <a href="#" target="_blank" class="btn btn-secondary btn-light share_item">Share</a>
                    </div>
                    <div class="btn-group pr-10 dropdown" role="group" aria-label="Basic example">
                        <button type="button" class="btn btn-secondary btn_select dropbtn">Change Status&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                        <div class="dropdown-content status_item">
                            <a href="javascript:void(0)" class="change_status" data-attr="2">Draft</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="1">Publish</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="3">Content creation</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="4">SOLD / Rented</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="5">Archived</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="0">Unpublish</a>
                        </div>
                        <button type="button" class="btn btn-secondary btn-light drop_assign_to">Assign To&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                        <div class="dropdown-content content_assign_to">
                            <div class="col-sm-12 pt-10 pb-10 pl-10 pr-10">
                                @foreach(\App\Models\User::where(['status'=>'1', 'usertype'=>'Agents'])->get() as $agent)
                                <div class="col-sm-4 pl-0 pr-10">
                                    <div class="form-check">
                                      <input class="form-check-input assign_to_agent" type="radio" name="assign_to_agent" value="{{$agent->id}}">
                                      <label class="form-check-label">
                                        {{$agent->full_name}}
                                      </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
						@if(iupcheck('remove', 'property') == 1)
                        <a href="javascript:void(0)" class="btn btn-secondary btn-light delete_item"><i class="md md-delete"></i> Delete</a>
						@endif
                    </div>
                </div>
	        </div>
    	    <div class="w-100 p-10">
    	       <table class="table table-striped table-hover dt-responsive table-bordered table_custome" cellspacing="0" width="100%">
                   <?php echo property_table_thead(); ?>
                    <tbody>
                    @if(has_permission('property_read'))
                    <?php echo property_table_tr($project_my); ?>
                   @else
                    <tr>
					   <td colspan="14" align="center">
						   <em>Permission denide</em>
					   </td>
                    </tr>
                   @endif 
                    </tbody>
                </table>
    	    </div>
	    </div>
	<div id="add_tags_to_frontend" class="tab-pane p-10 fade">
    	    <div class="w-100 p-10">
                <div class="row">
                    <div class="col-sm-4">
                        <div class="border mt-20 p-5">
                            <div class="col-sm-12">
                                <strong>Add Conditions</strong>
                                <div class="form-group w-100">
                                    <label class="col-sm-4 col-form-label p-0">Community</label>
                                    <div class="col-sm-8">
                					    <select  name="city_id" id="city_list">
                    					    <option value="">Select</option>
                    					    <?php $get_community_data = get_community();?>
                    					    @foreach($get_community_data as $community)
                    					        <option value="{{ $community->id}}"> {{$community->name}}</option>
                    					    @endforeach
                    					</select>
                    				</div>
                    			</div>
                    			
                    			<div class="form-group w-100 pb-10">
                                <label class="col-sm-4 col-form-label p-0">Bedrooms from</label>
                                <div class="col-sm-12 p-0">
                                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                       <label class="btn">
                                            <input type="checkbox" name="bedrooms[]" value="Studios" class="toggle_click_blue"> Studios
                                        </label>
                                        <label class="btn">
                                            <input type="checkbox" name="bedrooms[]" value="1 Bedroom" class="toggle_click_blue"> 1 Bedroom
                                        </label>
                                        <label class="btn">
                                            <input type="checkbox" name="bedrooms[]" value="2 Bedroom" class="toggle_click_blue"> 2 Bedrooms
                                        </label>
                                        <label class="btn">
                                            <input type="checkbox" name="bedrooms[]" value="3 Bedroom" class="toggle_click_blue"> 3 Bedrooms
                                        </label>
                                        <label class="btn">
                                            <input type="checkbox" name="bedrooms[]" value="4 Bedroom" class="toggle_click_blue"> 4 Bedrooms
                                        </label>
                                        <label class="btn">
                                            <input type="checkbox" name="bedrooms[]" value="5 Bedroom" class="toggle_click_blue"> 5 Bedrooms
                                        </label>
                                        <label class="btn">
                                            <input type="checkbox" name="bedrooms[]" value="6 Bedroom" class="toggle_click_blue"> 6 Bedrooms
                                        </label>
                                        <label class="btn">
                                            <input type="checkbox" name="bedrooms[]" value="7 Bedroom" class="toggle_click_blue"> 7 Bedrooms
                                        </label>
                                        <label class="btn">
                                            <input type="checkbox" name="bedrooms[]" value="8 Bedroom" class="toggle_click_blue"> 8 Bedrooms
                                        </label>
                                        <label class="btn">
                                            <input type="checkbox" name="bedrooms[]" value="9 Bedroom" class="toggle_click_blue"> 9 Bedrooms
                                        </label>
                                        <label class="btn">
                                            <input type="checkbox" name="bedrooms[]" value="10 Bedroom" class="toggle_click_blue"> 10 Bedrooms
                                        </label>
                                    </div>
                                </div>
                               </div>
                            </div>
                        </div>
                        <div class="border mb-20 pb-20" style="overflow: hidden;">
                            <div class="col-sm-6 pt-10"><strong>Seo</strong></div>
                            <div class="clearfix"></div>
                            <div class="col-sm-12 pt-10 details">
                                <dl class="w-100">
                                    <dt>Premalink & Slug</dt>
                                    <dd>
                                       <input type="text" class="w-100" name="project_slug" placeholder="permalink & Slug" value="{{old('project_slug')}}">
                                    </dd>
                                </dl>
                                <dl class="w-100">
                                    <dt>Keyword</dt>
                                    <dd>
                                        <?php
                                        if(!empty(old('keyword'))){
                                        $keyword = old('keyword');
                                        }else{
                                        $keyword = '[[bedrooms]],[[property_type]], [[project_name]],[[area]]';
                                        }
                                        ?>
                                       <textarea class="w-100" name="keyword" placeholder="Keyword">{{$keyword}}</textarea>
                                    </dd>
                                </dl>
                                <dl class="w-100">
                                    <dt>Seo Title</dt>
                                    <dd>
                                        <?php
                                        if(!empty(old('seo_title'))){
                                        $stitle = old('seo_title');
                                        }else{
                                        $stitle = 'Buy [[bedrooms]] [[property_type]] in [[project_name]] [[area]] find Residencial properties text etc.';
                                        }
                                        ?>
                                    <textarea class="w-100" name="seo_title" placeholder="Seo Title">{{$stitle}}</textarea>
                                    </dd>
                                </dl>
                                <dl class="w-100">
                                    <dt>Meta Description</dt>
                                    <dd>
                                        <?php
                                        if(!empty(old('meta_description'))){
                                        $sdesc = old('meta_description');
                                        }else{
                                        $sdesc = 'Buy [[bedrooms]] [[property_type]] in [[project_name]] [[area]] find Residencial properties text etc.';
                                        }
                                        ?>
                                       <textarea class="w-100" name="meta_description" placeholder="Meta Description">{{$sdesc}}</textarea>
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 pl-0">
                        <div class="border mt-20 pb-20 p-5">
                            <div class="col-sm-12">
                                <strong>List of Tags</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4 pl-0">
                        <div class="border mt-20 pb-20 p-5">
                            <div class="col-sm-12">
                                <strong class="pt-10 mb-20 w-100">Tags for Project and property</strong>
                                <form method="post" id="form_tags">
                                    <div class="form-group fieldGroup">
                                        <div class="input-group">
                                            <div class="input-group" style="padding: 10px 25px 10px 10px;border: 1px solid #ccc;">
                                            <input type="text" name="title[]" class="form-control" style="margin-bottom: 5px;" placeholder="Enter Title"/>
                                            <input type="text" name="slug[]" class="form-control" placeholder="Enter Slug"/>
                                            </div>
                                            <div class="input-group-addon"> 
                                                <a href="javascript:void(0)" class="btn btn-secondary btn_select addMore"><i class="fa fa-plus" aria-hidden="true"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" id="save_tags_proj_pro" class="btn btn-primary"><span class="hidden" id="save_t"><i class="fa fa-refresh fa-spin" style="font-size: 13px;margin-right: 10px;"></i></span> Save</button>
                                </form>
                                <!-- copy of input fields group -->
                                <div class="form-group fieldGroupCopy" style="display: none;">
                                    <div class="input-group">
                                        <div class="input-group" style="padding: 10px 25px 10px 10px;border: 1px solid #ccc;">
                                            <input type="text" name="name[]" class="form-control" style="margin-bottom: 5px;" placeholder="Enter Title"/>
                                            <input type="text" name="email[]" class="form-control" placeholder="Enter Slug"/>
                                        </div>
                                        <div class="input-group-addon"> 
                                            <a href="javascript:void(0)" class="btn btn-danger remove"><svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.49988 4.99984H3.16654M3.16654 4.99984H16.4999M3.16654 4.99984V16.6665C3.16654 17.1085 3.34214 17.5325 3.6547 17.845C3.96726 18.1576 4.39118 18.3332 4.83321 18.3332H13.1665C13.6086 18.3332 14.0325 18.1576 14.3451 17.845C14.6576 17.5325 14.8332 17.1085 14.8332 16.6665V4.99984H3.16654ZM5.66654 4.99984V3.33317C5.66654 2.89114 5.84214 2.46722 6.1547 2.15466C6.46726 1.8421 6.89118 1.6665 7.33321 1.6665H10.6665C11.1086 1.6665 11.5325 1.8421 11.8451 2.15466C12.1576 2.46722 12.3332 2.89114 12.3332 3.33317V4.99984M7.33321 9.1665V14.1665M10.6665 9.1665V14.1665" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    	    </div>
	    </div>
	<div class="modal fade" id="overview" tabindex="-1" role="dialog" aria-labelledby="overview" aria-hidden="true">
            <div class="modal-dialog" role="document">
            <div class="modal-content">
                {!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!}
                    {{ csrf_field() }}
                    <div class="modal-header">
                        <h5 class="modal-title pull-left">Show / Hide Column in Listing</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <div class="clearfix"></div>
                    </div>
                    <div class="modal-body">
                        <div class="col-sm-12 p-0 text-left">
                           <?php $cols = \App\Models\Column_action::where('module_name', 'property')->get(); ?>
                            @foreach($cols as $col)
                            <div class="col-sm-4 pl-0 pr-10">
                                <div class="form-check">
                                  <input class="form-check-input assign_to_col" type="checkbox" name="cols[{{$col->id}}]" value="{{($col->status == 1)? 'yes' :'no'}}" {{($col->status == 1)? 'checked' :''}} />
                                  <label class="form-check-label">
                                    <?php echo ucwords(str_replace('_', ' ', $col->lable)); ?>
                                  </label>
                                </div>
                            </div> 
                            @endforeach
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="show_hide_column" class="btn btn-primary"> Save </button>
                    </div>
                </form>
            </div>
            </div>
    </div>
	
	</div>
	
</div>


@endsection
@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document.body).on('click', '.tab-content .active .checkall' ,function(event){
    if($(this).prop("checked") == true){
            $('.tab-content .active .check_item').trigger('click');
            
        }else if($(this).prop("checked") == false){
            $('.tab-content .active .check_item').trigger('click');
        }
});
$(document.body).on('click', '.tab-content .active .check_item' ,function(event){
    if($(this).prop("checked") == true){
        var item_url = $(this).attr('edit-url');
        var url = $(this).attr('url');
        $('.tab-content .active .edit_item').attr('href', item_url);
        $('.tab-content .active .share_item').attr('href', 'https://www.facebook.com/sharer/sharer.php?u='+ url);
        
    }
});
$(document.body).on('click', '.tab-content .active .delete_item' ,function(event){
 if (confirm('Are you sure? You will not be able to recover this properties and it\'s data.')){
    var d_item = [];
    $('.tab-content .active input[type=checkbox]:checked').each(function () {  
        if($(this).attr('class') != 'checkall'){
            var status_1 = (this.checked ? $(this).val() : "");
            d_item.push(status_1);
        }
    });
    $.ajax({
       type:'POST',
       url:'{{ url('/')}}/admin/delete_item',
       data:{
            "pids" : d_item,
            "ptype": 'properties',
            "_token": "{!! csrf_token() !!}"
            },success:function(res) {
                location.reload();
            }
    });
 }else{
	 event.preventDefault();
 }
});
$(document.body).on('click', '.tab-content .active .change_status' ,function(event){
    var status = $(this).attr('data-attr');
    var d_item = [];
    $('.tab-content .active input[type=checkbox]:checked').each(function () {  
        if($(this).attr('class') != 'checkall'){
            var status_s = (this.checked ? $(this).val() : "");
            d_item.push(status_s);
        }
    });
    $.ajax({
       type:'POST',
       url:'{{ url('/')}}/admin/change_status',
       data:{
            "pids" : d_item,
            "ptype": 'properties',
            "status" : status,
            "_token": "{!! csrf_token() !!}"
            },success:function(res) {
                if(res == 1){
                location.reload();
                }
            }
    });
});
$(document.body).on('click', '.tab-content .active .dropbtn' ,function(event){
      $('.status_item').toggle();
});
$(document.body).on('click', '.tab-content .active .drop_assign_to' ,function(event){
      $('.content_assign_to').toggle();
}); 
$(document.body).on('click', '.tab-content .active .assign_to_agent' ,function(event){
    var agent_id =$(this).val();
    var d_item = [];
    $('.tab-content .active input[type=checkbox]:checked').each(function () {  
        if($(this).attr('class') != 'checkall'){
            var status = (this.checked ? $(this).val() : "");
            d_item.push(status);
        }
    });
    $.ajax({
       type:'POST',
       url:'{{ url('/')}}/admin/change_status',
       data:{
            "pids" : d_item,
            "ptype": 'properties',
            "agent_id" : agent_id,
            "_token": "{!! csrf_token() !!}"
            },success:function(res) {
                if(res == 1){
                location.reload();
                }
            }
    });
    
});
$(document.body).on('click', '.tab-content .active #clone_click' ,function(event){
    var d_item = [];
    var clone_number = $('#clone_number').val();
    $('.tab-content .active input[type=checkbox]:checked').each(function () {  
        if($(this).attr('class') != 'checkall'){
            var status = (this.checked ? $(this).val() : "");
            d_item.push(status);
        }
    });
    $.ajax({
       type:'POST',
       url:'{{ url('/')}}/admin/properties_cloning',
       data:{
            "pids" : d_item,
            "clone_number" : clone_number,
            "_token": "{!! csrf_token() !!}"
            },success:function(res) {
                location.reload();
                //alert(res);
                //if(res == 1){
                
                //}
            }
    });
    
});

$(document).ready(function(){
  $("#filter_table_data").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#property_table tbody tr ").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
      // Import Csv
    
    $("#import_csv_submit").on('click',(function(e){
        $.ajax({
            url:'{{ url('/')}}/admin/importprojects',
            type: "POST",
            data:  new FormData($('#import_csv').get(0)),
            contentType: false,
            cache: false,
            processData:false,
            beforeSend : function(){
                $('#media_uploading_icon').show();
            },success: function(data){
                $('#import_success').html(data);
                $('#media_uploading_icon').hide();
                $("#import_csv")[0].reset();
                setTimeout(function() {
                   location.reload();
                }, 2000);
            },error: function(e){
                $("#err").html(e).fadeIn();
            }
        });
        e.preventDefault();
    }));
    
      // Import Csv
    
    $("#import_csv_project_ref_submit").on('click',(function(e){
        $.ajax({
            url:'{{ url('/')}}/admin/import_property_by_project_ref',
            type: "POST",
            data:  new FormData($('#import_project_ref_csv').get(0)),
            contentType: false,
            cache: false,
            processData:false,
            beforeSend : function(){
                $('#media_uploading_project_ref_icon').show();
            },success: function(data){
                console.log(data);
                $('#import_project_ref_success').html(data);
                $('#media_uploading_project_ref_icon').hide();
                $("#import_project_ref_csv")[0].reset();
                //setTimeout(function() {
                   //location.reload();
                //}, 2000);
            },error: function(e){
                $("#import_project_ref_success").html(e).fadeIn();
            }
        });
        e.preventDefault();
    }));
});
   function exportTasks(_this) {
      var _url = $(_this).data('href');
	  //alert(_url);
      window.location.href = _url;
   }

$(document).ready(function(){
    //group add limit
    var maxGroup = 100;
    
    //add more fields group
    $(".addMore").click(function(){
        if($('body').find('.fieldGroup').length < maxGroup){
            var fieldHTML = '<div class="form-group fieldGroup">'+$(".fieldGroupCopy").html()+'</div>';
            $('body').find('.fieldGroup:last').after(fieldHTML);
        }else{
            alert('Maximum '+maxGroup+' groups are allowed.');
        }
    });
    
    //remove fields group
    $("body").on("click",".remove",function(){ 
        $(this).parents(".fieldGroup").remove();
    });
    
    $("#save_tags_proj_pro").on('click',(function(e){
        $.ajax({
            url:'{{ url('/')}}/admin/save_tags_proj_pro',
            type: "POST",
            data:  new FormData($('#form_tags').get(0)),
            contentType: false,
            cache: false,
            processData:false,
            beforeSend : function(){
                $('#save_t').show();
            },success: function(data){
                console.log(data);
                $('#save_t').hide();
            }
        });
        e.preventDefault();
    }));
	//
	$('.nav-tabs li').on('click', function(){
		var column = $(this).attr('data-column');
		var value = $(this).attr('data-value');
		$('#data-column').val(column);
		$('#data-value').val(value);
	});
});
</script>
<script>
$(document.body).on('click', '.download_brochure', function(event){
	var d_item = [];
    $('.tab-content .active input[type=checkbox]:checked').each(function () {  
        if($(this).attr('class') != 'checkall'){
            var status = (this.checked ? $(this).val() : "");
            d_item.push(status);
        }
    });
   var type = $(this).attr('data-type');
    if(d_item.length > 0){
		$.ajax({
		   type:'POST',
		   url:'{{ url('/')}}/admin/download_broucher',
		   data:{
				"id" : d_item,
				"type": type,
				"_token": "{!! csrf_token() !!}"
				},success:function(res) {
					var res_data =$.parseJSON(res);
					var i;
					for(i = 0; i < res_data.length; ++i){
						window.open(res_data[i]);
					}
				}
		});
    }
});
<?php if(empty($_GET['keyword'])){ ?>
$(window).on('scroll', function() {   
  if($(window).scrollTop() + $(window).height() >= ($(document).height() - 1000)){
		var column = $('#data-column').val();
		var value = $('#data-value').val();
		var count = $('#data-count').val();
		var inprocess = $('#inprocess').val();
        if(inprocess == 0){
			$.ajax({
				type:'POST',
				url:'{{ url('/')}}/admin/load_more_properties',
				data:{
				   "column" : column,
				   "value" : value,
				   "count" : count,
				   "order_column" : '{{$column}}',
				   "order_order" : '{{$order}}',
				   "_token": "{!! csrf_token() !!}"
				   },
				beforeSend: function(){
					$('#inprocess').val(1);
				},
				success:function(res) {
					//console.log(res);
					$('.tab-content .active .table tbody').append(res);
					var uc = parseInt($('#data-count').val()) + 10;
					$('#data-count').val(uc);
					$('#inprocess').val(0);
				},
				error: function (error) {
					colsole.log(error);
				}
			});
		}
  }
});
<?php } ?>
</script>

<script>
 $(document).ready(function(){
     $("#keyword1").select2({
		placeholder: "Enter project name or location",
        ajax: {
		  url:'{{ url('/')}}/admin/getalllocations',
          type: "post",
          dataType: 'json',
          delay: 250,
          data: function (params) {
            return {
               _token: "{!! csrf_token() !!}",
               search: params.term // search term
            };
          },
          processResults: function (response) {
            return {
              results: response
            };
          },
          cache: true
        }

     });
	 $("#developer_id").select2({
		placeholder: "Enter Developer Name",
        ajax: {
		  url:'{{ url('/')}}/getdeveloper',
          type: "post",
          dataType: 'json',
          delay: 250,
          data: function (params) {
            return {
               _token: "{!! csrf_token() !!}",
               search: params.term // search term
            };
          },
          processResults: function (response) {
            return {
              results: response
            };
          },
          cache: true
        }

     });
	 $("#agent_id").select2({
		placeholder: "Enter Agent Name",
        ajax: {
		  url:'{{ url('/')}}/admin/getuseragents',
          type: "post",
          dataType: 'json',
          delay: 250,
          data: function (params) {
            return {
               _token: "{!! csrf_token() !!}",
               search: params.term // search term
            };
          },
          processResults: function (response) {
            return {
              results: response
            };
          },
          cache: true
        }

     });
	 $('#search_g .dropdown .togg1').on('click', function(){
			if($(this).parent().find('.newdrop1').hasClass('show')){
				$(this).parent().find('.newdrop1').removeClass("show");
			}else{
				$(this).parent().find('.newdrop1').addClass("show");
			}
		});
	 $('#search_g input').on('change', function(){
			var checked = $(this).attr('data-item');
			var name = $(this).attr('name');
			var clas = $(this).attr('class');
			if(clas == 'for_prop1'){
					$('input.for_prop1').each(function (){
						if(this.checked){
							$(this).parent().addClass('checked');
						}else{
							$(this).parent().removeClass('checked');
						}
					});
			}
			if(clas == 'bedroom_data1'){
				$('input.bedroom_data1').each(function (){
					if(this.checked){
						$(this).parent().addClass('checked');
					}else{
						$(this).parent().removeClass('checked');
					}
				});
			}
			if(name == 'price_from'){
				$('#min_choose1').html(checked);
				var mxt = $('#min_choose1').html();
				if(mxt.length > 30){
					mxt = mxt.substring(0,30)+'..';
				}else{
					mxt = mxt;
				}
				$('#min_choose1').html(mxt);
				$(this).parent().parent().toggleClass("show");
			}
			if(name == 'price_to'){
				$('#max_choose1').html(checked);
				var mxt = $('#max_choose1').html();
				if(mxt.length > 30){
					mxt = mxt.substring(0,30)+'..';
				}else{
					mxt = mxt;
				}
				$('#max_choose1').html(mxt);
				$(this).parent().parent().toggleClass("show");
			}
			if(name == 'area'){
				$('#min_choose_area').html(checked);
				var mxt = $('#min_choose_area').html();
				if(mxt.length > 30){
					mxt = mxt.substring(0,30)+'..';
				}else{
					mxt = mxt;
				}
				$('#min_choose_area').html(mxt);
				$(this).parent().parent().toggleClass("show");
			}
			if(name == 'area_end'){
				$('#max_choose_area').html(checked);
				var mxt = $('#max_choose_area').html();
				if(mxt.length > 30){
					mxt = mxt.substring(0,30)+'..';
				}else{
					mxt = mxt;
				}
				$('#max_choose_area').html(mxt);
				$(this).parent().parent().toggleClass("show");
			}
		});
	 $('.reset').on('click', function(){
			$('input:checkbox').parent().removeClass('checked');
			$('input:checkbox').removeAttr('checked');
			$('input:radio').parent().removeClass('checked');
			$('input:radio').removeAttr('checked');
			$('#min_choose1').html('0 AED');
			$('#max_choose1').html('Any');
			$('#min_choose_area').html('0 Sq.ft');
			$('#max_choose_area').html('Any');
		});
	
   });
	$(document).click(function(e){
		if($(e.target).closest('#search_g').length < 1){
			$('li.dropdown .box1').removeClass('show');
			$('.drop-container1').removeClass('show');
		}else{
			var cl = $(e.target).attr('class');
			if(cl == 'select2-search_g__field'){
				$('li.dropdown .box1').removeClass('show');
				$('.drop-container1').removeClass('show');
			}
		}
	});
</script>
@endpush