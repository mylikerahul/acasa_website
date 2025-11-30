<style>
.pt-87 {padding-top: 72px;}
.project_search #keyword{padding: 14px 10px;font-style: normal;font-weight: 400;font-size: 16px;line-height: 24px;color: #AFAFAF;margin: 10px 0;}
.project_search .top-list .togg{border: 1px solid #CBCBCB;border-radius: 100px;padding: 12px 16px;margin: 14px 0;font-size: 14px;line-height: 20px;color: #545454;}
.border-bottom-1{border-bottom: 1px solid #e2e2e2;}
.project_search .box{width: 100% !important;border-radius: 100px !important;}
.project_search .box span{font-weight: 400;font-size: 14px;line-height: 20px;}
.project_type, .project_location, .project_developer{padding: 12px 16px;margin: 0 !important;}
.project_search .select2-container .select2-selection--multiple{border: 0 !important;border-radius: 0px !important;min-height: auto;padding-left:28px;}
.project_search .search-img{left: 0px;}
.project_search .dropdown-menu{top: 48px !important;}
.project_search .mb-12{margin-bottom:12px;}
.pt-14{padding-top:14px;}
.arrow_up{display:none;}
.selected_item:hover, .selected_item.checked{background: #F5F5F5;border: 1px solid #333333 !important;}
.drop_active{border: 1px solid #545454 !important;}
.drop_active .arrow_up{display:block !important;}
.drop_active .arrow_down{display:none !important;}
.select2-dropdown{z-index: 5;}
#delayed-visible-section {display: none;}
</style>
<div class="container-xx bg-white m-hide p-0">
{!! Form::open(array('url' => 'searchprojects','class'=>'project_search m-0 pt-14 pb-14','id'=>'projectsearch','role'=>'form')) !!}
<input type="hidden" name="_token" value="{{ csrf_token() }}">
<div class="row" id="search">
	<div class="col-12 col-sm-6 col-md-12 col-xl-6 col-xxl-6 pb-12 pl-0 pr-0 pb-0 relative">
		<img class="search-img" src="{{ URL::asset('public/assets/charm_search.png') }}" />
		<div id="delayed-visible-section">
			<select name="keyword[]" class="form-control" id="keyword" placeholder="Enter the location or properties" multiple >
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
						<div class="togg box project_type">
							<span class="text-start pull-left" id="type-choose">{{$form_prop}}</span> 
							<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
							<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
						</div>
						<div class="dropdown-menu drop-container newdrop" id="s_type" style="z-index: 5;">
							<div class="s_heading">Types of Properties</div>
							<div class="row border-bottom-1 mb-12">
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0">
								<label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('Ready to move', $form_pro))? 'checked' : ''; } ?>" for="ready_to_move">
								<input type="checkbox" class="for_prop" id="ready_to_move" <?php if(!empty($form_pro)){ echo (in_array('Ready to move', $form_pro))? 'checked' : ''; } ?> name="for_prop[]" value="Ready to move" data-item="Ready to Move"  /><label for="ready_to_move">Ready to move in</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('under construction', $form_pro))? 'checked' : ''; } ?>" for="under_construction"><input type="checkbox" class="for_prop" id="under_construction" name="for_prop[]" <?php if(!empty($form_pro)){ echo (in_array('under construction', $form_pro))? 'checked' : ''; } ?> value="under construction" data-item="Under Construction" /><label for="under_construction">Under construction</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('apartment', $form_pro))? 'checked' : ''; } ?>" for="apartment"><input type="checkbox" class="for_prop" id="apartment" name="for_prop[]" <?php if(!empty($form_pro)){ echo (in_array('apartment', $form_pro))? 'checked' : ''; } ?> value="apartment" data-item="Apartment" /><label for="apartment">Apartment</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('villa', $form_pro))? 'checked' : ''; } ?>" for="Villa"><input type="checkbox" class="for_prop" id="Villa" name="for_prop[]" <?php if(!empty($form_pro)){ echo (in_array('villa', $form_pro))? 'checked' : ''; } ?> value="villa" data-item="Villa" /><label for="Villa">Villa</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('townhouse', $form_pro))? 'checked' : ''; } ?>" for="townhouse"><input type="checkbox" class="for_prop" id="townhouse" name="for_prop[]" <?php if(!empty($form_pro)){ echo (in_array('townhouse', $form_pro))? 'checked' : ''; } ?> value="townhouse" data-item="Town house" /><label for="townhouse">Town house</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('Resale', $form_pro))? 'checked' : ''; } ?>" for="sale"><input type="checkbox" class="for_prop" id="sale" name="for_prop[]" <?php if(!empty($form_pro)){ echo (in_array('Resale', $form_pro))? 'checked' : ''; } ?> value="Resale" data-item="Sale" /><label for="sale">Sale</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('Off plan', $form_pro))? 'checked' : ''; } ?>" for="new_development"><input type="checkbox" class="for_prop" id="new_development" name="for_prop[]" <?php if(!empty($form_pro)){ echo (in_array('Off plan', $form_pro))? 'checked' : ''; } ?> value="Off plan" data-item="New Development" /><label for="new_development">New Development</label></label></div>
								<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link <?php if(!empty($form_pro)){ echo (in_array('Rental', $form_pro))? 'checked' : ''; } ?>" for="rent"><input type="checkbox" class="for_prop" id="rent" name="for_prop[]" <?php if(!empty($form_pro)){ echo (in_array('Rental', $form_pro))? 'checked' : ''; } ?> value="Rental" data-item="Rent" /><label for="rent">Rent</label></label></div>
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
						<div class="togg box project_location">
							<span class="text-start pull-left" id="location-choose">Location</span> 
							<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
							<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
						</div>
						<div class="dropdown-menu drop-container" id="location" style="max-width:668px; z-index: 5;">
							<div class="s_heading">Choose Location</div>
							<div class="row border-bottom-1 mb-12">
								<?php 
								 $form_pro = (!empty($_REQUEST['location_data']))? $_REQUEST['location_data'] :array(); 
								 $locations = get_community_unique();
								 $i = 1;
								 foreach($locations as $k=>$v){ ?>
									<div class="text-left pl-0 list-inline" style="width:auto;">
									
										<label class="list-inline-item text-left selected_item box <?php echo (in_array($k, $form_pro))? 'checked' : '' ?>" 
											for="location_{{$k}}" style="display: block ruby;">
											<input type="checkbox" class="location_data" 
											id="location_{{$k}}" <?php echo (in_array($k, $form_pro))? 'checked' : '' ?> value="{{$k}}" 
											name="location_data[]" data-item="{{$v}}"  />
											<label class="m-0" for="location_{{$k}}">{{$v}}</label>
										</label>
									</div>
								 <?php } ?>
							</div>
							<div class="clearfix"></div>
							<div class="col-8 pull-right p-0 row">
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
						<div class="togg box project_developer">
							<span class="text-start pull-left" id="developer-choose">Developers</span> 
							<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
							<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
						</div>
						<div class="dropdown-menu drop-container" id="developer" style="max-width:650px; z-index: 5;">
							<div class="s_heading">Choose Developer</div>
							<div class="row border-bottom-1 mb-12">
								<?php 
								 $form_pro = (!empty($_REQUEST['developer_data']))? $_REQUEST['developer_data'] :array(); 
								 $developer = get_developer_unique();
								 $i = 1;
								 foreach($developer as $k=>$v){ ?>
									<div class="text-left pl-0 list-inline" style="width: auto;">
									
										<label class="list-inline-item text-left selected_item box <?php echo (in_array($k, $form_pro))? 'checked' : '' ?>" 
											for="developer_{{$k}}">
											<input type="checkbox" class="developer_data" 
											id="developer_{{$k}}" <?php echo (in_array($k, $form_pro))? 'checked' : '' ?> value="{{$k}}" 
											name="developer_data[]" data-item="{{$v}}"  />
											<label class="m-0" for="developer_{{$k}}">{{$v}}</label>
										</label>
									</div>
								 <?php } ?>
							</div>
							<div class="clearfix"></div>
							<div class="col-8 pull-right p-0 row">
								<button type="reset" class="btn btn-outline col-4 pull-left" id="type_reset">Reset</button>
								<button type="button" class="btn bg-black col-7 ml-15 close_dropdown">Apply</button>
							</div>
						</div>
					</li>
				</ul>
			</div>
			<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 pb-12 pr-0 pb-0 relative">
				<div class="m-0">
					<button id="serach_project_btn" type="button" name="submit" style="padding:10px 26px !important;" class="btn text-white bg-black fs-14 w-100"> Search </button>
				</div>
			</div>
		</div>
	</div>
</div>
{!! Form::close() !!}
</div>
  @push('scripts')
  <script>
  $(function() {
    // Search and get results
    // By Keyword.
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
    //by type
   
    $('#serach_project_btn').on('click', function(){
		var formData = new FormData(document.getElementById("projectsearch"));
		return get_res_by_ajax(formData);
    });
    
    function get_res_by_ajax(formData){
        $.ajax({
                type:'POST',
                url:'{{ url('/')}}/searchprojects',
                data:formData,
				processData: false,
				contentType: false,
                beforeSend: function(){
                    $("#proj_loader").css("display", "block");
                },
                success:function(res) {
                  $('#load_more_projects').html(res);
                  $("#proj_loader").css("display", "none");
				  $('#counter').val(1);
                },
			error: function (error) {
				$("#proj_loader").css("display", "none");
				colsole.log(error);
			}
        });
    }
	$('.select2-container').css("width","100%");
	$('.dropdown .togg').on('click', function(){
		$(this).toggleClass("drop_active");
		$(this).parent().find('.dropdown-menu').toggleClass("show");
		$(this).parent().find('.dropdown-menu').css('opacity', 'unset');
	});
	$('.dropdown .project_type').on('click', function(){
		$('.project_location').removeClass("drop_active");
		$('.project_developer').removeClass("drop_active");
		$('.project_location').parent().find('.dropdown-menu').removeClass("show");
		$('.project_developer').parent().find('.dropdown-menu').removeClass("show");
	});
	
	$('.dropdown .project_location').on('click', function(){
		$('.project_type').removeClass("drop_active");
		$('.project_developer').removeClass("drop_active");
		$('.project_type').parent().find('.dropdown-menu').removeClass("show");
		$('.project_developer').parent().find('.dropdown-menu').removeClass("show");
		
	});
	
	$('.dropdown .project_developer').on('click', function(){
		$('.project_location').removeClass("drop_active");
		$('.project_type').removeClass("drop_active");
		$('.project_location').parent().find('.dropdown-menu').removeClass("show");
		$('.project_type').parent().find('.dropdown-menu').removeClass("show")
	});

	$('.close_dropdown').on('click', function(){
		var cl = $(this).parent().parent().attr('id');
		$('#'+ cl).removeClass("show");
		$('#'+ cl).css('opacity', '0');
	});
	
	$('#projectsearch input').on('change', function(){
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
			if(name == 'location_data[]'){
					var fList = '';
					var type = '';
					$('input.location_data').each(function (){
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
					$('#location-choose').html(fList);
					if(this.checked){
						$(this).parent().addClass('checked');
					}
			}
			if(name == 'developer_data[]'){
					var fList = '';
					var type = '';
					$('input.developer_data').each(function (){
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
					$('#developer-choose').html(fList);
					if(this.checked){
						$(this).parent().addClass('checked');
					}
			}
		});
	
	
  });
  
  $(document).click(function(e){
		if($(e.target).closest('#projectsearch').length < 1){
			$('li.dropdown .box').removeClass('show');
			$('.drop-container').removeClass('show');
		}else{
			var cl = $(e.target).attr('class');
			if(cl == 'select2-search__field'){
				$('li.dropdown .box').removeClass('show');
				$('.drop-container').removeClass('show');
			}
		}
  });
  
  window.addEventListener('load', function() {
        document.getElementById('delayed-visible-section').style.display = 'block';
  });
  </script>
  @endpush