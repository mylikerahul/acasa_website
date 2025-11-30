<style>
.pt-87 {padding-top:94px;}
#keyword{padding: 14px 40px;}
#search .box{padding: 12px 16px;border: 1px solid #E2E2E2;float: left;width: 100%;margin-bottom:10px;margin-top:10px;margin-left: 0;border-radius:100px;}
#search .box span{font-weight: 400;font-size: 14px;line-height: 20px;}
#search .drop-container{max-width:470px;box-shadow: 0px 2px 4px rgba(16, 24, 40, 0.3);padding:16px;}
.svg-icon{float:right;margin-top: 6px;}
.search-img{position:absolute;top:24px;left:0px;z-index:1;}
.location-img{position:absolute;top: 8px;right: 7px;z-index:1;background: #fff;padding: 7px 8px;}
.s_heading{font-style: normal;font-weight: 600;font-size: 16px;margin-bottom:16px;line-height: 24px;}
.drop-container label{margin-left:7px;font-style: normal;color: #666666;font-weight: 400;font-size: 14px;line-height: 20px;}
.rp{margin:0 !important;border:0;}
.rp .box{padding: 6px 12px !important;margin-bottom: 0 !important;text-align: center !important;}
.rp .box label{margin:0 !important;padding-left:0px !important;}
.arrow_up{display:none;}
.selected_item:hover, .selected_item.checked{background: #F5F5F5;border: 1px solid #333333 !important;}
.drop_active{border: 1px solid #545454 !important;}
.drop_active .arrow_up{display:block !important;}
.drop_active .arrow_down{display:none !important;}
input[type="radio"]:checked:before{background: #333333;}
input[type="radio"]:checked {border-color:#333333;}
.select2-dropdown{z-index: 5;}
input[type='radio']{-webkit-appearance: none;width: 18px;height: 18px;border-radius: 50%;outline: none;border:4px solid #666666;position: relative;top: 3px;}
input[type='radio']:before{content: '';display: block;width: 60%;height: 60%;margin: 20% auto;border-radius: 50%;}
.bedroom_data{position: absolute;clip: rect(0,0,0,0);pointer-events: none;}
.select2-container--default .select2-selection--single{background-color: #fff;border: 1px solid #E2E2E2;border-radius: 0;padding: 8px 23px;padding-bottom: 38px;}
.select2-container--default .select2-results__option--highlighted[aria-selected]{background-color: #E2E2E2;color: #333333;}
.select2-container .select2-selection--multiple{border:0px solid #E2E2E2 !important;border-radius: 4px !important;
min-height: 48px;max-height:51px;padding-left:24px; margin-bottom:10px;}
.select2-container--default .select2-search--inline .select2-search__field {padding-left:4px;margin-top:10px;line-height: 45px;min-height: 40px;}
.select2-container .select2-selection--multiple .select2-selection__rendered {padding: revert-layer;margin: 0 !important;}
.select2-container .select2-selection--multiple .select2-selection__rendered {display: inline;list-style: none;line-height: 34px;padding-left: 0 !important;}
.select2-container--default .select2-selection--multiple .select2-selection__choice{background-color: #F7F7F7;border: 1px solid #CBCBCB;border-radius: 8px;}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {border-right: 0px solid #aaa;color: #757575;font-size: 20px;padding: 0 6px;}
.mt-22{margin-top:22px;}
.border-bottom-1{border-bottom: 1px solid #e2e2e2;}
.border-right-1{border-right: 1px solid #e2e2e2;}
@media only screen and (max-width: 768px) {
	#search .dropdown-menu{left: 0;right: 0;}
	#search .drop-container{max-width: 288px !important; min-width: 288px !important;}
	.m-show{display:block !important;}
	.pt-87 {padding-top: 32px !important;}
}
#delayed-visible-section {display: none;}
</style>
<div class="container-xx bg-white m-hide border-bottom-1">
	{!! Form::open(array('url' => 'property-search','class'=>'container p-0 mb-0','id'=>'search','role'=>'form')) !!}
	<input type="hidden" name="_token" value="{{ csrf_token() }}">
	<div class="row">
		<div class="col-12 col-sm-6 col-md-12 col-xl-6 col-xxl-6 pb-12 pl-0 pr-0 pb-0 relative">
			<img class="search-img" src="{{ URL::asset('public/assets/charm_search.png') }}" />
			<div id="delayed-visible-section">
			<select name="keyword[]" id="keyword" multiple class="form-control" placeholder="Enter your locations">
			<?php
			$key_id = '';
			if(!empty($_REQUEST['keyword'])){
				$i = 1;
				foreach($_REQUEST['keyword'] as $key){
					if($i > 1){ $key_id .=',';}
					$key_id .= $key;
					echo '<option value="'.$key.'" selected="selected">'.$key.'</option>';
					$i++;
				}
			}
			?>
			</select>
			<input type="hidden" id="key_id" value="<?php echo $key_id; ?>" />
			</div>
		</div>
		<div class="col-12 col-sm-6 col-md-12 col-xl-6 col-xxl-6 pb-12 pl-0 pr-0 pb-0 relative">
		<div class="row">
			<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 pb-12 pr-0 pb-0 relative">
				<ul class="list-inline row m-0">
					<li class="list-inline-item dropdown p-0">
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
						<input type="hidden" id="key_price_from" value="<?php echo $sfp; ?>" />
						<input type="hidden" id="key_price_to" value="<?php echo $stp; ?>" />
						<div class="box p_togg">
							<span class="text-start pull-left" id="choose_price"><?php echo (!empty($sp)) ? substr($sp, 0, 10).'..' : 'Select Price'; ?></span> 
							<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
							<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
						</div>
						<div class="dropdown-menu drop-container" id="s_price" style="min-width: 410px; z-index: 5;">
							<div class="s_heading">Price</div>
							<div class="row">
								<div class="col-6 pl-0 pr-0">
									<div class="s_heading_small">Minimum:</div>
									<ul class="list-inline row pb-12">
										<li class="list-inline-item dropdown col-12 pl-0 m-0">
											<div class="togg box">
												<span class="text-start pull-left" id="min_choose"><?php echo (!empty($fp))? $fp : '0 AED'; ?></span> 
												<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
												<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
											</div>
											<div class="dropdown-menu drop-container newdrop" id="s_min" style="max-width: 239px !important;">
												 <label class="selected_item box link {{($stp == '0') ? 'checked' : ''}}"><input type="radio" id="f0" name="price_from" {{($stp == '0') ? 'checked' : ''}} value="0" data-item="0 AED" /><label for="f0">0 AED</label></label>
												 <label class="selected_item box link {{($sfp == '500000') ? 'checked' : ''}}"><input type="radio" id="f500000" name="price_from" {{($sfp == '500000') ? 'checked' : ''}} value="500000" data-item="AED 500,000" /><label for="f500000">AED 500,000</label></label>
												 <label class="selected_item box link {{($sfp == '1000000') ? 'checked' : ''}}"><input type="radio" id="f1000000" name="price_from" {{($sfp == '1000000') ? 'checked' : ''}} value="1000000" data-item="AED 1,000,000" /><label for="f1000000">AED 1,000,000</label></label>
												 <label class="selected_item box link {{($sfp == '5000000') ? 'checked' : ''}}"><input type="radio" id="f5000000" name="price_from" {{($sfp == '5000000') ? 'checked' : ''}} value="5000000" data-item="AED 5,000,000" /><label for="f5000000">AED 5,000,000</label></label>
												 <label class="selected_item box link {{($sfp == '10000000') ? 'checked' : ''}}"><input type="radio" id="f10000000" name="price_from" {{($sfp == '10000000') ? 'checked' : ''}} value="10000000" data-item="AED 10,000,000" /><label for="f10000000">AED 10,000,000</label></label>
												 <label class="selected_item box link {{($sfp == '20000000') ? 'checked' : ''}}"><input type="radio" id="f20000000" name="price_from" {{($sfp == '20000000') ? 'checked' : ''}} value="20000000" data-item="AED 20,000,000" /><label for="f20000000">AED 20,000,000</label></label>
												 <label class="selected_item box link {{($sfp == '50000000') ? 'checked' : ''}}"><input type="radio" id="f50000000" name="price_from" {{($sfp == '50000000') ? 'checked' : ''}} value="50000000" data-item="AED 50,000,000" /><label for="f50000000">AED 50,000,000</label></label>
												 <label class="selected_item box link {{($sfp == '100000000') ? 'checked' : ''}}"><input type="radio" id="f100000000" name="price_from" {{($sfp == '100000000') ? 'checked' : ''}} value="100000000" data-item="AED 100,000,000" /><label for="f100000000">AED 100,000,000</label></label>
											</div>
										</li>
									</ul>
								</div>
								<div class="col-6 pl-0 pr-0">
									<div class="s_heading_small">Maximum:</div>
									<ul class="list-inline row pb-12">
										<li class="list-inline-item dropdown col-12 pl-0 m-0">
											<div class="togg box">
												<span class="text-start pull-left" id="max_choose">{{(!empty($tp))? $tp : 'Any'}}</span> 
												<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
												<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
											</div>
											<div class="dropdown-menu drop-container left-unset newdrop" id="s_max" style="max-width: 239px;">
												 <label class="selected_item box link {{($stp == 'any') ? 'checked' : ''}}"><input type="radio" id="tany" name="price_to" {{($stp == 'any') ? 'checked' : ''}} value="any" data-item="any" /><label for="any">Any</label></label>
												 <label class="selected_item box link {{($stp == '1000000') ? 'checked' : ''}}"><input type="radio" id="t1000000" name="price_to" {{($stp == '1000000') ? 'checked' : ''}} value="1000000" data-item="AED 1,000,000" /><label for="t1000000">AED 1,000,000</label></label>
												 <label class="selected_item box link {{($stp == '5000000') ? 'checked' : ''}}"><input type="radio" id="t5000000" name="price_to" {{($stp == '5000000') ? 'checked' : ''}} value="5000000" data-item="AED 5,000,000" /><label for="t5000000">AED 5,000,000</label></label>
												 <label class="selected_item box link {{($stp == '10000000') ? 'checked' : ''}}"><input type="radio" id="t10000000" name="price_to" {{($stp == '10000000') ? 'checked' : ''}} value="10000000" data-item="AED 10,000,000" /><label for="t10000000">AED 10,000,000</label></label>
												 <label class="selected_item box link {{($stp == '20000000') ? 'checked' : ''}}"><input type="radio" id="t20000000" name="price_to" {{($stp == '20000000') ? 'checked' : ''}} value="20000000" data-item="AED 20,000,000" /><label for="t20000000">AED 20,000,000</label></label>
												 <label class="selected_item box link {{($stp == '50000000') ? 'checked' : ''}}"><input type="radio" id="t50000000" name="price_to" {{($stp == '50000000') ? 'checked' : ''}} value="50000000" data-item="AED 50,000,000" /><label for="t50000000">AED 50,000,000</label></label>
												 <label class="selected_item box link {{($stp == '100000000') ? 'checked' : ''}}"><input type="radio" id="t100000000" name="price_to" {{($stp == '100000000') ? 'checked' : ''}} value="100000000" data-item="AED 100,000,000" /><label for="t100000000">AED 100,000,000</label></label>
												 <label class="selected_item box link {{($stp == '500000000') ? 'checked' : ''}}"><input type="radio" id="t500000000" name="price_to" {{($stp == '500000000') ? 'checked' : ''}} value="500000000" data-item="AED 500,000,000" /><label for="t500000000">AED 500,000,000</label></label>
											</div>
										</li>
									</ul>
								</div>
							</div>
							<div class="clearfix"></div>
							<div class="col-12 text-center p-0 row">
								<button type="reset" class="btn btn-outline col-4 pull-left" id="price_reset">Reset</button>
								<button type="button" class="btn bg-black col-7 ml-15 close_dropdown">Apply</button>
							</div>
						</div>	
					</li>
				</ul>
			</div>
			
			<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 pb-12 pr-0 pb-0 relative">
				<ul class="list-inline row m-0">
					<li class="list-inline-item dropdown p-0">
						<?php 
							$form_pro = '';
							$form_prop = 'Type';
							$form_prop_1 ='';
							if(!empty($_REQUEST['for_prop'])){
								$form_pro = $_REQUEST['for_prop'];
								$form_prop_1 = implode(',',$form_pro);
								$form_prop = substr($form_prop_1, 0, 10).'..';
							}
						?>
						<input type="hidden" id="key_for_prop" value="<?php echo $form_prop_1; ?>" />
						<div class="togg box type_togg">
							<span class="text-start pull-left" id="type-choose">{{$form_prop}}</span> 
							<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
							<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
						</div>
						<div class="dropdown-menu drop-container newdrop" id="s_type" style="z-index: 5;">
							<div class="s_heading">Types of Properties</div>
							<div class="row">
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('Any', $form_pro))? 'checked' : ''; } ?>" for="type_any"><input type="checkbox" class="for_prop form-check-input" id="type_any" <?php if(!empty($form_pro)){ echo (in_array('Any', $form_pro))? 'checked' : ''; } ?> name="for_prop[]" value="Any" data-item="Any"  /><label for="type_any">Any</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('Ready to move', $form_pro))? 'checked' : ''; } ?>" for="ready_to_move"><input type="checkbox" class="for_prop form-check-input" id="ready_to_move" <?php if(!empty($form_pro)){ echo (in_array('Ready to move', $form_pro))? 'checked' : ''; } ?> name="for_prop[]" value="Ready to move" data-item="Ready to Move"  /><label for="ready_to_move">Ready to move in</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('under construction', $form_pro))? 'checked' : ''; } ?>" for="under_construction"><input type="checkbox" class="for_prop form-check-input" id="under_construction" name="for_prop[]" <?php if(!empty($form_pro)){ echo (in_array('under construction', $form_pro))? 'checked' : ''; } ?> value="under construction" data-item="Under Construction" /><label for="under_construction">Under construction</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('apartment', $form_pro))? 'checked' : ''; } ?>" for="apartment"><input type="checkbox" class="for_prop form-check-input" id="apartment" name="for_prop[]" <?php if(!empty($form_pro)){ echo (in_array('apartment', $form_pro))? 'checked' : ''; } ?> value="apartment" data-item="Apartment" /><label for="apartment">Apartment</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('villa', $form_pro))? 'checked' : ''; } ?>" for="Villa"><input type="checkbox" class="for_prop form-check-input" id="Villa" name="for_prop[]" <?php if(!empty($form_pro)){ echo (in_array('villa', $form_pro))? 'checked' : ''; } ?> value="villa" data-item="Villa" /><label for="Villa">Villa</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('townhouse', $form_pro))? 'checked' : ''; } ?>" for="townhouse"><input type="checkbox" class="for_prop form-check-input" id="townhouse" name="for_prop[]" <?php if(!empty($form_pro)){ echo (in_array('townhouse', $form_pro))? 'checked' : ''; } ?> value="townhouse" data-item="Town house" /><label for="townhouse">Town house</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('Resale', $form_pro))? 'checked' : ''; } ?>" for="sale"><input type="checkbox" class="for_prop form-check-input" id="sale" name="for_prop[]" <?php if(!empty($form_pro)){ echo (in_array('Resale', $form_pro))? 'checked' : ''; } ?> value="Resale" data-item="Sale" /><label for="sale">Sale</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('Off plan', $form_pro))? 'checked' : ''; } ?>" for="new_development"><input type="checkbox" class="for_prop form-check-input" id="new_development" name="for_prop[]" <?php if(!empty($form_pro)){ echo (in_array('Off plan', $form_pro))? 'checked' : ''; } ?> value="Off plan" data-item="New Development" /><label for="new_development">New Development</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('Rental', $form_pro))? 'checked' : ''; } ?>" for="rent"><input type="checkbox" class="for_prop form-check-input" id="rent" name="for_prop[]" <?php if(!empty($form_pro)){ echo (in_array('Rental', $form_pro))? 'checked' : ''; } ?> value="Rental" data-item="Rent" /><label for="rent">Rent</label></label></div>
							</div>
							<div class="clearfix"></div>
							<div class="col-12 text-center p-0 row">
								<button type="reset" class="btn btn-outline col-4 pull-left" id="type_reset">Reset</button>
								<button type="button" class="btn bg-black col-7 ml-15 close_dropdown">Apply</button>
							</div>
						</div>
					</li>
				</ul>
			</div>
			<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 pb-12 pr-0 pb-0 relative">
				<ul class="list-inline row m-0">
					<li class="list-inline-item dropdown p-0">
						<div class="togg box bed_togg">
							<?php 
								$rooms = 'Bedroom';
								$roo = array();
								$iroom ='';
								if(!empty($_REQUEST['rooms'])){
									$roo = $_REQUEST['rooms'];
									$iroom = implode(',',$roo);
									$rooms = str_replace(' Bedroom', '',str_replace(' Bedrooms', '',$iroom));
									if(strlen($rooms) > 8){
											$rooms = substr($rooms, 0, 14).'..';
									}else{
										$rooms = $rooms .' Bed';
									}
									
								}
							?>
							<input type="hidden" id="key_room" value="<?php echo $iroom; ?>" />
							<span class="text-start pull-left" id="room_choose" style="text-transform: capitalize;"><?php echo $rooms; ?></span> 
							<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
							<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
						</div>
						<div class="list-inline dropdown-menu drop-container left-unset newdrop" id="s_room" style="max-width:354px; z-index: 5;">
							<div class="s_heading">Beds</div>
							<ul class="list-inline">
								<li class="list-inline-item border-0 m-0 rp">
									<label class="selected_item box link <?php echo (in_array('studio', $roo))? 'checked' : '' ?>">
									<input type="checkbox" <?php echo (in_array('studio', $roo))? 'checked' : '' ?> class="bedroom_data" id="studio" name="rooms[]" value="studio"  data-item="Studio" />
										<label class="p-0" for="studio">Studio</label>
									</label>
								</li>
								<?php 
								for($i=1 ;$i<10 ; $i++){
									if($i==1){ $room = 'Bedroom'; }else{$room = 'Bedrooms';} 
								?>
								<li class="list-inline-item border-0 m-0 rp">
									<label class="selected_item box link <?php echo (in_array($i.' '.$room, $roo))? 'checked' : '' ?>">
										<input type="checkbox" <?php echo (in_array($i.' '.$room, $roo))? 'checked' : '' ?> class="bedroom_data" id="bedroom_{{ @$i }}" name="rooms[]" value="{{ @$i }} {{$room}}" data-item="{{@$i}}" />
										<label class="p-0" for="bedroom_{{ @$i }}"> {{ @$i }}</label>
									</label>
								</li>
								<?php } ?> 
							</ul>
							<div class="clearfix"></div>
							<div class="col-12 text-center p-0 row">
								<button type="reset" class="btn btn-outline col-4 pull-left" id="bed_reset">Reset</button>
								<button type="button" class="btn bg-black col-7 ml-15 close_dropdown">Apply</button>
							</div>
						</div>
					</li>
				</ul>
			</div>
			<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 pb-12 pr-0 pb-0 relative">
				<div class="mt-10 mb-10">
					<button type="submit" name="submit" style="padding:10px 26px !important;" class="btn text-white bg-black fs-14 w-100">Search</button>
				</div>
			</div>
		</div>
		</div>
	</div>
	{!! Form::close() !!}
</div>
@push('scripts')
<script defer>
   $(document).ready(function(){
     $( "#keyword" ).select2({
		placeholder: "Enter project name or location",
        ajax: {
		  url:'{{ url('/')}}/getlocations',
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
	 $('.select2-container').css("width","100%");
		$('.type_togg, .bed_togg').on('click', function(){
			$('#s_price').removeClass("show");
			$('.p_togg').removeClass("drop_active");
		});
		$('#search .dropdown .togg').on('click', function(){
			if($(this).parent().find('.newdrop').hasClass('show')){
				$(this).parent().find('.newdrop').removeClass("show");
			}else{
				$('#s_type').removeClass("show");
				$('#s_room').removeClass("show");
				$(this).parent().find('.newdrop').addClass("show");
			}
			if($(this).hasClass('drop_active')){
				$(this).removeClass("drop_active");
			}else{
				$('.type_togg').removeClass("drop_active");
				$('.bed_togg').removeClass("drop_active");
				$(this).addClass("drop_active");
			}
		});
		$('#search .dropdown .p_togg').on('click', function(){
			$('.togg').removeClass("drop_active");
			$('.newdrop').removeClass("show");
			
			$(this).parent().find('#s_price').toggleClass("show");
			$(this).toggleClass("drop_active");
		});
		$('.close_dropdown').on('click', function(){
			var cl = $(this).parent().parent().attr('id');
			$('#'+ cl).toggleClass("show");
		});
		$('#search input').on('change', function(){
			var checked = $(this).attr('data-item');
			var name = $(this).attr('name');
			var clas = $(this).attr('class');
			if(name == 'for_prop[]'){
					var fList = '';
					var type = '';
					$('input.for_prop').each(function (){
						if(this.checked){
							fList += $(this).attr('data-item') + ",";
							$(this).parent().addClass('checked');
						}else{
							$(this).parent().removeClass('checked');
						}
					});
					fList = fList.substr(',', fList.length - 1);
					if(fList.length > 10){
						fList = fList.substring(0,10)+'..';
					}else{
						fList = fList;
					}
					$('#type-choose').html(fList);
					if(this.checked){
						$(this).parent().addClass('checked');
					}
			}
			if(clas == 'bedroom_data'){
				var sList = "";
				var bedroom = '';
				$('input.bedroom_data').each(function (){
					if(this.checked){
						sList += $(this).attr('data-item') + ",";
						$(this).parent().addClass('checked');
					}else{
						$(this).parent().removeClass('checked');
					}
				});
				bedroom = sList.substr(',', sList.length - 1);
				if(bedroom.length > 7){
					bedroom = bedroom.substring(0,7)+' Bed..';
				}else{
					bedroom = bedroom+ ' Bed';
				}
				$('#room_choose').html(bedroom);
			}
			if(name == 'price_from'){
				$('#min_choose').html(checked);
				var mxf = $('#min_choose').html();
				var mxt = $('#max_choose').html();
				var choose_price = mxf +' - '+ mxt;
				if(choose_price.length > 10){
					choose_price = choose_price.substring(0,10)+'..';
				}else{
					choose_price = choose_price;
				}
				$('#choose_price').html(choose_price);
				$(this).parent().parent().toggleClass("show");
			}
			if(name == 'price_to'){
				$('#max_choose').html(checked);
				var mxf = $('#min_choose').html();
				var mxt = $('#max_choose').html();
				var choose_price = mxf +' - '+ mxt;
				if(choose_price.length > 10){
					choose_price = choose_price.substring(0,10)+'..';
				}else{
					choose_price = choose_price;
				}
				$('#choose_price').html(choose_price);
				$(this).parent().parent().toggleClass("show");
			}
		});
	
   });
	$(document).click(function(e){
		if($(e.target).closest('#search').length < 1){
			$('li.dropdown .box').removeClass('show');
			$('.drop-container').removeClass('show');
		}else{
			var cl = $(e.target).attr('class');
			if(cl == 'select2-search__field'){
				$('li.dropdown .box').removeClass('show');
				$('.drop-container').removeClass('show');
			}
		}
		
		$('#bed_reset').on('click', function(){
			$('#s_room input:checkbox').parent().removeClass('checked');
			$('#s_room input:checkbox').removeAttr('checked');
			
			$('#room_choose').html('Bedroom');
		});
		//
		$('#type_reset').on('click', function(){
			$('#s_type input:checkbox').parent().removeClass('checked');
			$('#s_type input:checkbox').removeAttr('checked');
			$('#type-choose').html('Type');
		});
		//
		$('#price_reset').on('click', function(){
			$('#s_price input:radio').parent().removeClass('checked');
			$('#s_price input:radio').removeAttr('checked');
			$('#min_choose').html('Select Price');
			$('#max_choose').html('Select Price');
			$('#choose_price').html('Select Price');
		});
	});
	window.addEventListener('load', function() {
        document.getElementById('delayed-visible-section').style.display = 'block';
	});
</script>
@endpush