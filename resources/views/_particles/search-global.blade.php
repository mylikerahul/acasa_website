<style>
#search_box .select2-container .select2-search--inline .select2-search__field{margin-top:0;}
#search_box .select2-container .select2-selection--multiple{border: 1px solid #E2E2E2 !important;}
#search_box .search-img{top: 15px;}
.box1{padding: 6px 12px;border: 1px solid #CBCBCB;border-radius: 100px;margin-right:8px;margin-bottom:12px; float:left;width: auto;display: inline;}
.box1 label{font-style: normal;font-weight: 400;font-size: 13px;line-height: 17px;padding-left:7px;}
.box1 label.bed_label{text-align:center; padding:0;min-width: 12px;}
.box1 input.for_prop1{border-radius: 100px;}
.pt-16{padding-top:16px;}
#s_min1, #s_max1{min-width: 343px;padding: 16px;top: 58px;}
#s_max1{right:0;}
.bedroom_data1{left: 0;width: 100%;height: 37px;top: 0;}
</style>
<div class="container-xx bg-white m-hide m-show-only animate-left" id="search_box">
	{!! Form::open(array('url' => 'property-search','class'=>'m-w-100','id'=>'search_g','role'=>'form')) !!}
	<input type="hidden" name="_token" value="{{ csrf_token() }}">
		<div class="row mpl-16 mpr-16">
			<h3 class="form-heading mpb-16 mpl-0 mpr-0 pt-24">Search your Favourite Home</h3>
			<div class="col-12 pb-12 pl-0 pr-0 pb-0 relative">
				<img class="search-img" src="{{ URL::asset('public/assets/charm_search.png') }}" />
				<select name="keyword[]" id="keyword1" multiple class="form-control" placeholder="Enter your locations">
				<?php
				if(!empty($_REQUEST['keyword'])){
					foreach($_REQUEST['keyword'] as $key){
						echo '<option value="'.$key.'" selected="selected">'.$key.'</option>';
					}
				}
				?>
				</select>
			</div>
			<div class="col-12 pb-12 pr-0 pb-0 pl-0 pt-28 relative">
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
				if(!empty($form_pro)){ $a_ch = (in_array('apartment', $form_pro))? 'checked' : ''; }
				if(!empty($form_pro)){ $v_ch = (in_array('villa', $form_pro))? 'checked' : ''; }
				if(!empty($form_pro)){ $th_ch = (in_array('townhouse', $form_pro))? 'checked' : ''; }
				if(!empty($form_pro)){ $rs_ch = (in_array('Resale', $form_pro))? 'checked' : ''; }
				if(!empty($form_pro)){ $op_ch = (in_array('Off plan', $form_pro))? 'checked' : ''; }
				if(!empty($form_pro)){ $r_ch = (in_array('Rental', $form_pro))? 'checked' : ''; }
				?>
				<label class="selected_item relative box1 {{$rtm_ch}}" for="ready_to_move"><input type="checkbox" class="for_prop1" id="ready_to_move1" {{$rtm_ch}} name="for_prop[]" value="Ready to move" data-item="Ready to Move"  /><label for="ready_to_move1">Ready to move in</label></label>
				<label class="selected_item relative box1 {{$uc_ch}}" for="under_construction"><input type="checkbox" class="for_prop1" id="under_construction1" name="for_prop[]" {{$uc_ch}} value="under construction" data-item="Under Construction" /><label for="under_construction1">Under construction</label></label>
				<label class="selected_item relative box1 {{$a_ch}}" for="apartment">
				<input type="checkbox" class="for_prop1" id="apartment1" name="for_prop[]" {{$a_ch}} value="apartment" data-item="Apartment" /><label for="apartment1">Apartment</label></label>
				<label class="selected_item relative box1 {{$v_ch}}" for="Villa1"><input type="checkbox" class="for_prop1" id="Villa1" name="for_prop[]" {{$v_ch}} value="villa" data-item="Villa" /><label for="Villa1">Villa</label></label>
				<label class="selected_item relative box1 {{$th_ch}}" for="townhouse1"><input type="checkbox" class="for_prop1" id="townhouse1" name="for_prop[]" {{$th_ch}} value="townhouse" data-item="Town house" /><label for="townhouse1">Town house</label></label>
				<label class="selected_item relative box1 {{$rs_ch}}" for="sale"><input type="checkbox" class="for_prop1" id="sale1" name="for_prop[]" {{$rs_ch}} value="Resale" data-item="Sale" /><label for="sale1">Sale</label></label>
				<label class="selected_item relative box1 {{$op_ch}}" for="new_development"><input type="checkbox" class="for_prop1" id="new_development1" name="for_prop[]" {{$op_ch}} value="Off plan" data-item="New Development" /><label for="new_development1">New Development</label></label>
				<label class="selected_item relative box1 {{$r_ch}}" for="rent"><input type="checkbox" class="for_prop1" id="rent1" name="for_prop[]" {{$r_ch}} value="Rental" data-item="Rent" /><label for="rent1">Rent</label></label>
			</div>
			<div class="col-12 pb-12 pl-0 pr-0 pt-16 pb-0 relative bed1">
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
					if($i==1){ $room = 'Bedroom'; }else{$room = 'Bedrooms';} 
				?>
				<label class="selected_item relative box1 <?php echo (in_array($i.' '.$room, $roo))? 'checked' : '' ?>">
						<input type="checkbox" <?php echo (in_array($i.' '.$room, $roo))? 'checked' : '' ?> class="bedroom_data1" id="bedroom1_{{ @$i }}" name="rooms[]" value="{{ @$i }} {{$room}}" data-item="{{@$i}}" />
						<label class="bed_label" for="bedroom1_{{ @$i }}"> {{ @$i }}</label>
					</label>
				<?php } ?> 
			</div>
			<div class="col-12 pb-12 pl-0 pr-0 pt-16 pb-0 relative">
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
				
				<div class="s_heading pb">Select Price</div>
					<div class="row pb-24">
						<div class="col-6 pl-0 pr-0">
							<div class="s_heading_small">Minimum:</div>
							<ul class="list-inline row pb-12 m-w-100 m-0 p-0">
								<li class="list-inline-item dropdown col-12 pl-0 m-0">
									<div class="togg1 box1 m-w-100 mb-0">
										<span class="text-start pull-left" id="min_choose1"><?php echo (!empty($fp))? $fp : '0 AED'; ?></span> 
										<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
										<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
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
									<div class="togg1 box1 m-w-100 mb-0">
										<span class="text-start pull-left" id="max_choose1">{{(!empty($tp))? $tp : 'Any'}}</span> 
										<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
										<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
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
		</div>
		<div class="row mpl-16 mpr-16" style="box-shadow: 0px -4px 17px rgba(0, 0, 0, 0.07);">
			<div class="col-12 pb-16 pt-16 pl-0 pr-0 relative">
				<div class="row">
					<div class="col-3 pl-0">
						<button type="reset" name="reset" class="btn btn-outline fs-14 reset">Reset</button>
					</div>
					<div class="col-9 pr-0">
						<button type="submit" name="submit" style="padding:10px 26px !important;" class="btn text-white bg-black fs-14 w-100">Search</button>
					</div>
				</div>
			</div>
		</div>
	{!! Form::close() !!}
</div>
@push('scripts')
<script defer>
   $(document).ready(function(){
     $( "#keyword1" ).select2({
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
				if(mxt.length > 10){
					mxt = mxt.substring(0,10)+'..';
				}else{
					mxt = mxt;
				}
				$('#min_choose1').html(mxt);
				$(this).parent().parent().toggleClass("show");
			}
			if(name == 'price_to'){
				$('#max_choose1').html(checked);
				var mxt = $('#max_choose1').html();
				if(mxt.length > 10){
					mxt = mxt.substring(0,10)+'..';
				}else{
					mxt = mxt;
				}
				$('#max_choose1').html(mxt);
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