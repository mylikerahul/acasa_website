@extends("admin.admin_app")
@section("content")
</div>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
<div id="main" class="relative">
    <h5>Add New Project in Database <i class="fa fa-chevron-down" aria-hidden="true"></i></h5>
		@if(Session::has('flash_message'))
		<div class="alert alert-success">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">
			<span aria-hidden="true">&times;</span></button>
			{{ Session::get('flash_message') }}
		</div>
		@endif
				<div class="p-20" style="width:60%; margin:0 auto; background:#fff;display: flex;">
					<div class="border p-20">
					{!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!}
						<div class="form-group w-100">
							<label class="col-sm-4 col-form-label p-0">Location</label>
							<div class="col-sm-8">
								<select  name="country_id" onchange="get_state(this.value)" class="w-100 mb-10">
								  <option value="">Select Country</option>
								  @foreach(get_country() as $country)
									<option value="{{ $country->id}}"> {{$country->name}}</option>
								  @endforeach
								</select>
							</div>
						</div>
						<div class="form-group w-100">
							<label class="col-sm-4 col-form-label p-0">City</label>
							<div class="col-sm-8">
								<?php $country_id =  (!empty($_COOKIE['country']))? $_COOKIE['country'] : 250; ?>
								<select name="state_id" id="state_list" onchange="get_cities(this.value)" class="w-100 mb-10">
								  <option value=""> Select</option>
								  <?php 
								  $cid = (!empty($property->country))? $property->country : old('country_id');
								  $get_city_data = get_city_d($cid);?>
								  @foreach($get_city_data as $city)
									<option value="{{ $city->id}}"> {{$city->name}}</option>
								  @endforeach
								</select>
							</div>
						</div>
						<div class="form-group w-100">
							<label class="col-sm-4 col-form-label p-0">Community</label>
							<div class="col-sm-8">
								<select  name="city_id" id="city_list" onchange="get_community(this.value)" class="w-100 mb-10">
									  <option value="">Select</option>
									  <?php 
									  $sid = (!empty($property->state_id))? $property->state_id : old('state_id');
									  $get_community_data = get_community_d($sid);?>
								  @foreach($get_community_data as $community)
									<option value="{{ $community->id}}"> {{$community->name}}</option>
								  @endforeach
								</select>
							</div>
						</div>
						<div class="form-group w-100">
							<label class="col-sm-4 col-form-label p-0">Sub Community</label>
							<div class="col-sm-8">
								<select name="community_id" id="community_list" onchange="get_sub_community(this.value)" class="w-100 mb-10">
									  <option value="">Select Sub Community</option>
									  <?php 
									  $cumid = (!empty($property->city_id))? $property->city_id : old('city_id');
									  $get_sub_community_data = get_sub_community_d($cumid);?>
								  @foreach($get_sub_community_data as $scommunity)
									<option value="{{ $scommunity->id}}"> {{$scommunity->name}}</option>
								  @endforeach
								</select>
							</div>
						</div>
						<div class="form-group w-100">
							<label class="col-sm-4 col-form-label p-0">Project Name</label>
							<div class="col-sm-8">
								
								<input type="text" placeholder="Enter Project Name" name="project_name" class="w-100 mb-10">
							</div>
						</div>
					
					<div class="clearfix"></div>
        <div class="">
		@if(iupcheck('publish', 'project') == 1)
		<button type="submit" class="btn color-blue go_btn">Save and continue</button> 
		@endif
		&nbsp;<button type="reset" class="btn color-gray go_btn">Cancel</button></div>
        <div class="clearfix"></div>
        </form>
					</div>
				</div>
			
	</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="//cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<script type="text/javascript" src="//maps.googleapis.com/maps/api/js?sensor=false&libraries=places&key=<?php echo getcong('google_map_key'); ?>"></script>
<script type="text/javascript">
     CKEDITOR.replace( 'content_description', {
filebrowserUploadUrl: "{{route('ckeditor.upload', ['_token' => csrf_token() ])}}",
filebrowserUploadMethod: 'form'
});
     google.maps.event.addDomListener(window, 'load', function (){
        var places = new google.maps.places.Autocomplete(document.getElementById('ownPlaces'));
        google.maps.event.addListener(places, 'place_changed', function (){
            var place = places.getPlace();
            document.getElementById('ownPlaces').value = place.name;
            document.getElementById('latitude').value = place.geometry.location.lat();
            document.getElementById('longitude').value = place.geometry.location.lng();
        });
    });
</script>
<script  type="text/javascript">
    $('#agent_edit').on('click', function(){
        $('#agent_edit').hide();
        $('#view_agent').hide();
        
        $('#agent_view').show();
        $('#edit_agent').show();
    });
    $('#agent_view').on('click', function(){
        $('#agent_edit').show();
        $('#view_agent').show();
        
        $('#agent_view').hide();
        $('#edit_agent').hide();
    });
    
    $('#developer_edit').on('click', function(){
        $('#developer_edit').hide();
        $('#view_developer').hide();
        
        $('#developer_view').show();
        $('#edit_developer').show();
    });
    $('#developer_view').on('click', function(){
        $('#developer_edit').show();
        $('#view_developer').show();
        
        $('#developer_view').hide();
        $('#edit_developer').hide();
    });
    
    $('#listing_agent_edit').on('click', function(){
        $('#listing_agent_edit').hide();
        $('#view_listing_agent').hide();
        
        $('#listing_agent_view').show();
        $('#edit_listing_agent').show();
    });
    $('#listing_agent_view').on('click', function(){
        $('#listing_agent_edit').show();
        $('#view_listing_agent').show();
        
        $('#listing_agent_view').hide();
        $('#edit_listing_agent').hide();
    });  
    
    $('#listing_owner_edit').on('click', function(){
        $('#listing_owner_edit').hide();
        $('#view_listing_owner').hide();
        
        $('#listing_owner_view').show();
        $('#edit_listing_owner').show();
    });
    $('#listing_owner_view').on('click', function(){
        $('#listing_owner_edit').show();
        $('#view_listing_owner').show();
        
        $('#listing_owner_view').hide();
        $('#edit_listing_owner').hide();
    });
    
    $('#details_edit').on('click', function(){
        $('#details_edit').hide();
        $('#details_view').show();
        $('#view_details').hide();
        $('#edit_details').show();
    });
    $('#details_view').on('click', function(){
        $('#details_view').hide();
        $('#details_edit').show();
       $('#view_details').show();
       $('#edit_details').hide();
    });
    
    $('#document_edit').on('click', function(){
        $('#document_edit').hide();
        $('#view_document').hide();
        
        $('#document_view').show();
        $('#edit_document').show();
    });
    $('#document_view').on('click', function(){
        $('#document_edit').show();
        $('#view_document').show();
        
        $('#document_view').hide();
        $('#edit_document').hide();
    });
</script>
<script>
    function get_state(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getStateList',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  $('#state_list').html(res);
                  $('#state_list1').html(res);
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    function get_cities(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getCommunityData',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  $('#city_list').html(res);
                  $('#city_list1').html(res);
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    function get_community(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getSubcommunityData',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  $('#community_list').html(res);
                  $('#community_list1').html(res);
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    function get_sub_community(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getproject_data',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  if(res == 0){
                      $('#sub_community_list').hide();
                      $('#new_project_name').show();
                  }else{
                    $('#sub_community_list').html(res);
                    $('#new_project_name').hide();
                    $('#sub_community_list').show();
                  }
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    function copyToClipboard(element) {
         var $temp = $("<input>");
         $("body").append($temp);
         $temp.val($(element).html()).select();
         document.execCommand("copy");
         $temp.remove();
    }
    var price = $('#rental_price').val(), asANumber = +price;
    var p_c = parseInt($('#commision_from_landlord').val(), 10);
    var commision = (price * p_c) / 100;
    $('#street_leaf').val(commision);
    $("#commision_from_landlord").on("keyup change", function(e) {
        var price = $('#rental_price').val().replace(/,/g, ''), asANumber = +price;
        var p_c = parseInt($(this).val(), 10);
        var commision = (price * p_c) / 100;
        $('#street_leaf').val(commision);
    });
    $("#post_comments").on('click', function(e){
        var comment_content = $('#comment_content').val();
        var pro_id = $('#pro_id').val();
        var pro_type = $('#pro_type').val();
        $.ajax({
           type:'POST',
           url:'{{ url('/')}}/admin/create_comment',
           data:{
               "comment" : comment_content,
               "pro_id" : pro_id,
               "pro_type" : pro_type,
               "_token": "{!! csrf_token() !!}"
               },
            beforeSend: function(){
             $("#loading_overlay").css("display", "block");
            },
           success:function(res) {
               console.log(res.msg);
               $('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
              $('#accordion_comments').prepend(res.html);
              $('#comment_content').val('');
             $("#loading_overlay").css("display", "none");
           }
        });
    });
    $('#document_entry').on('change', function(){
       var item = this.value;
       if(item == 'identify_proof'){
           $('#document_type_1').show();
           $('#document_type_2').hide();
           $('#document_type_3').hide();
           $('#document_type_4').hide();
       }
       if(item == 'property_proof_POA'){
           $('#document_type_2').show();
           $('#document_type_1').hide();
           $('#document_type_3').hide();
           $('#document_type_4').hide();
       }
       if(item == 'doc_company_based_in_uae'){
           $('#document_type_3').show();
           $('#document_type_1').hide();
           $('#document_type_2').hide();
           $('#document_type_4').hide();
       }
       if(item == 'doc_company_based_outside_uae'){
           $('#document_type_4').show();
           $('#document_type_1').hide();
           $('#document_type_2').hide();
           $('#document_type_3').hide();
       }
    });
    $('.document_type').on('change', function(){
        var item = this.value;
        $('#document_type').val(item);
    });
    function delete_media_item(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/delete_media_item',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  var data= $.parseJSON(res);
                  if(data.item_status = 1){
                      $('#media_item_'+pid).hide();
                  }
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    $('#add_unit').on('click', function(e){
        var index, index_add;
        index = $('#index_count').val();
        if(index !== null && index !== '') {
            index_add = ((parseInt(index)) + 1);
            index = parseInt(index);
        }else{
            index = 1;
        }
        var html ='<div class="col-sm-11 pt-10 border-bottom mb-20"><div class="form-group w-100 pb-10"><label class="col-sm-3 col-form-label">Title</label><div class="col-sm-9"><input type="text" class="w-100" name="unit['+index+'][title]"></div></div><div class="form-group w-100 pb-10"><label class="col-sm-3 col-form-label">Price</label><div class="col-sm-9"><input type="text" class="w-100" name="unit['+index+'][price]"></div></div><div class="form-group w-100 pb-10"><label class="col-sm-3 col-form-label">Bedrooms</label><div class="col-sm-9"><input type="text" class="w-100" name="unit['+index+'][bedrooms]"></div></div><div class="form-group w-100 pb-10"><label class="col-sm-3 col-form-label">Property Size</label><div class="col-sm-9"><input type="text" class="w-100" name="unit['+index+'][size]"></div></div><div class="form-group w-100 pb-10"><label class="col-sm-3 col-form-label">Property Type</label><div class="col-sm-9"><input type="text" class="w-100" name="unit['+index+'][type]"></div></div></div>';
        $('#unit_container').append(html);
        $('#index_count').val(index_add);
    });
    function delete_unit_item(pid){
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/properties/delete_unit_item',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },success:function(res) {
                  var data= $.parseJSON(res);
                  if(data.item_status = 1){
                      $('#unit_item_'+pid).hide();
                  }
               }
            });
    }
    function payment_plan_view(pid){
        $('#plan_view_name_'+pid).show();
        $('#plan_view_percent_'+pid).show();
        
        $('#plan_edit_name_'+pid).hide();
        $('#plan_edit_percent_'+pid).hide();
    }
    function payment_plan_edit(pid){
        $('#plan_view_name_'+pid).hide();
        $('#plan_view_percent_'+pid).hide();
        
        $('#plan_edit_name_'+pid).show();
        $('#plan_edit_percent_'+pid).show();
    }
    $('#add_new_plan_save').on('click', function(){
        var id= $('#pro_id').val();
        var name  = $('#add_plan_title').val();
        var percent = $('#add_plan_desc').val();
         $.ajax({
           type:'POST',
           url:'{{ url('/')}}/admin/properties/payment_plan_add',
           data:{
			   "item_type":'project',
               "name":name,
               "percent":percent,
               "id":id,
               "_token": "{!! csrf_token() !!}"
               },success:function(res) {
                   //alert('done');
                   $('#pricing_save_btn').trigger('click');
                }
        });
    });
    function payment_plan_save(pid){
        var name = $('#plan_name_'+pid).val();
        var percent = $('#plan_percent_'+pid).val();
        
        $.ajax({
           type:'POST',
           url:'{{ url('/')}}/admin/properties/payment_plan_edit',
           data:{
               "pid" : pid,
               "name":name,
               "percent":percent,
               "_token": "{!! csrf_token() !!}"
               },success:function(res) {
                   $('#plan_edit_name_'+pid).hide();
                   $('#plan_edit_percent_'+pid).hide();
                   
                   $('#plan_view_name_'+pid).html(name);
                   $('#plan_view_percent_'+pid).html(percent);
                   
                   $('#plan_view_name_'+pid).show();
                   $('#plan_view_percent_'+pid).show();
                }
        });
    }
    function payment_plan_delete(pid){
        $.ajax({
           type:'POST',
           url:'{{ url('/')}}/admin/properties/payment_plan_delete',
           data:{
               "pid" : pid,
               "_token": "{!! csrf_token() !!}"
               },success:function(res) {
                   $('#plan_del_'+pid).hide();
                }
        });
    }
    ////////////////////////////////////////////////////////////////////////////
    jQuery( document ).ready(function() {
		jQuery(".step").on("click", function() {
		    
		    var se = jQuery(this).attr('data-id');
		    jQuery('#project_status').val(se);
		    jQuery('#project_status1').val(se);
		    jQuery('#project_status2').val(se);
		    jQuery('#project_status3').val(se);
		    jQuery('#project_status4').val(se);
		    
    		if(!jQuery(this).hasClass('current')) {
              jQuery('.step').removeClass('current').removeClass('done');
              if(jQuery(this).hasClass('step2')){
                jQuery('.step1').addClass('done');
              }
              if(jQuery(this).hasClass('step3')){
                jQuery('.step1').addClass('done');
                jQuery('.step2').addClass('done');
              }
              if(jQuery(this).hasClass('step4')){
                jQuery('.step1').addClass('done');
                jQuery('.step2').addClass('done');
                jQuery('.step3').addClass('done');
              }
              if(jQuery(this).hasClass('step5')){
                jQuery('.step1').addClass('done');
                jQuery('.step2').addClass('done');
                jQuery('.step3').addClass('done');
                jQuery('.step4').addClass('done');
              }
              if(jQuery(this).hasClass('step6')){
                jQuery('.step1').addClass('done');
                jQuery('.step2').addClass('done');
                jQuery('.step3').addClass('done');
                jQuery('.step4').addClass('done');
                jQuery('.step5').addClass('done');
            }
			jQuery(this).addClass('current').addClass('done');
			return false;
		}
            if (jQuery(this).hasClass('current')) {
			jQuery(this).removeClass('current').removeClass('done');
			return false;
		}		
	    });
		var tot_data = jQuery('.record-count').length;
		var filled = 0;
		var nonfilled = 0;
		var counter;
		jQuery('.record-count').each(function(index){
		    counter = jQuery(this).attr('record-count');
		    if(counter == '1'){
		      //jQuery(this).css('border','1px solid red');
		      filled++;  
		    }
		    if(counter == '0'){
		        jQuery(this).css('border','1px solid red');
		       nonfilled++; 
		    }
		});
		//var add = (100 - tot_data);
		//var total_d = (tot_data + add);
		var completed = ((filled / tot_data)* 100).toFixed();
		var remaining = ((nonfilled / tot_data)* 100).toFixed();
		//alert(tot_data);
		//var noti_text = completed+'% Completed and '+remaining+' % Data is Remaining';
		var noti_text = '<div class="progress"><div class="progress-bar progress-bar-striped bg-success" role="progressbar" style="width: '+completed+'%;" aria-valuenow="'+completed+'" aria-valuemin="0" aria-valuemax="100">'+completed+'%</div></div>';
		jQuery('#noti_text').html(noti_text);
	});
    ////////////////////////////////////////////////////////////////////////////
    $(document).ready(function() {
        if($("input[name='listing_type']:checked").val()){
            var chkval = $("input[name='listing_type']:checked").val();
            
            if(chkval == 'Rental'){
                $('#occ_vacant').show();
                $('#occ_tenanted_with_date').show();
                $('#occ_owner_occupied').show();
            }
            if(chkval == 'Resale'){
                $('#occ_vacant').show();
                $('#occ_tenanted').show();
                $('#occ_owner_occupied').show();
            }
            if(chkval == 'Off plan'){
                $('#occ_under_construct').show();
                $('#occ_ready_to_move').show();
                $('#occ_owner_soldout').show();
            }
        }else{
            $('#ltype_subcat').hide();
        }
        $('input:radio[name="listing_type"]').change(function(){
            $('#ltype_subcat').show();
            var chkval = $(this).val();
            if(chkval == 'Rental'){
                $('#occ_tenanted').hide();
                $('#occ_under_construct').hide();
                $('#occ_ready_to_move').hide();
                $('#occ_owner_soldout').hide();
                $('#occ_vacant').show();
                $('#occ_tenanted_with_date').show();
                $('#occ_owner_occupied').show();
            }
            if(chkval == 'Resale'){
                $('#occ_tenanted_with_date').hide();
                $('#occ_under_construct').hide();
                $('#occ_ready_to_move').hide();
                $('#occ_owner_soldout').hide();
                $('#occ_vacant').show();
                $('#occ_tenanted').show();
                $('#occ_owner_occupied').show();
            }
            if(chkval == 'Off plan'){
                $('#occ_vacant').hide();
                $('#occ_tenanted').hide();
                $('#occ_owner_occupied').hide();
                $('#occ_tenanted_with_date').hide();
                
                $('#occ_under_construct').show();
                $('#occ_ready_to_move').show();
                $('#occ_owner_soldout').show();
            }
    });
        $('.step').on('click', function(){
            if ($(this).hasClass("step4")) {
                $('#rent').hide();
                $('#lost').show();
            }else if ($(this).hasClass("step3")) {
              $('#lost').hide();
              $('#rent').show();
            }else{
                $('#rent').hide();
                $('#lost').hide();
            }
        });
    });
    //////////////////////////////////////////////////////////////////////////
    $('.number_only').keyup(function(event) {
      // skip for arrow keys
      if(event.which >= 37 && event.which <= 40) return;
    
      // format number
      $(this).val(function(index, value) {
        return value
        .replace(/\D/g, "")
        .replace(/\B(?=(\d{3})+(?!\d))/g, ",")
        ;
      });
    });
    /////////////////////////////////////////////////////////////////////
    
</script>
	<script>
	    $(document).ready(function() {
	        $('.image_link').css("cursor","move");
	        $(".reorder-photos-list").sortable({tolerance: 'pointer'});
	        setTimeout(function(){
    	        $( ".reorder-photos-list li" ).droppable({
                    drop: function() {
                        setTimeout(function(){
                            var h = [];
                            $(".reorder-photos-list li").each(function(){
                                var rec_li = $(this).attr('id');
                                if(rec_li !=null){
                                    h.push($(this).attr('id').substr(9));
                                }
                            });
                            //alert(h+'hello');
                            $.ajax({
                               type:'POST',
                               url:'{{ url('/')}}/media_reorder',
                               data:{
                                   "ids" : h,
                                   "_token": "{!! csrf_token() !!}"
                                   },success:function(res) {
                                       // alert(res);
                                   }
                            });
                            
                          }, 1000);
                    }
                });
	        }, 5000);
	        $('.md_id').on('click', function(){
	            var id = $(this).attr('data-id');
	            $.ajax({
                   type:'POST',
                   url:'{{ url('/')}}/delete_media_item',
                   data:{
                       "pid" : id,
                       "_token": "{!! csrf_token() !!}"
                       },success:function(res) {
                           $('#image_li_'+id).remove();
                       }
                });
	        });
	        
	    });
	    $(document).ready(function() {
			$('.f_id').on('click', function(){
	            var id = $(this).attr('data-id');
	            var mid = $(this).attr('module-id');
	            $('.f_id').removeClass('active');
	            $(this).addClass('active');
	            $.ajax({
                   type:'POST',
                   url:'{{ url('/')}}/featured_media_item',
                   data:{
                       "pid" : id,
                       "mid" : mid,"ptype" : 'project',
                       "_token": "{!! csrf_token() !!}"
                       },success:function(res) {
                          $('.f_id').css('color', '#bdbdbd');  
                       }
                });
	        });
			
            $('.select2').select2();
            $(".js-select2").select2({
    			closeOnSelect : false,
    			placeholder : "Choose Sub Properties with Id's or Name",
    			allowHtml: true,
    			allowClear: true,
    			tags: true
    		});
            //$('#search_project').
            $('#search_project').on('change', function (e) {
                var city_id = $('option:selected', this).attr('attr-city-id');
                var comm_id = $('option:selected', this).attr('attr-comm-id');
                var sub_comm_id = $('option:selected', this).attr('attr-sub-comm-id');
                var proj_id = $('option:selected', this).attr('attr-proj-id');
                $("#state_list").removeAttr('onchange');
                $("#city_list").removeAttr('onchange');
                $("#community_list").removeAttr('onchange');
                $("#sub_community_list").removeAttr('onchange');
                
                $("#state_list").val(city_id).change();
                $("#city_list").val(comm_id).change();
                $("#community_list").val(sub_comm_id).change();
                $("#sub_community_list").val(proj_id).change();
            });
            $('input.number_only').each(function(){
            	var num = $(this).val();
            	if(num !=''){
            		var u_num = addCommas(num);
            		$(this).val(u_num);
            	}
            });
			
			// add_contact
			$( "#add_contact" ).select2({
				placeholder: "Add Contact",
				ajax: {
				  url:'{{ url('/')}}/getcontacts',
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
			 //owner_developer_id
			 $( "#add_developer" ).select2({
				placeholder: "Add Developer",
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
		
			$('#save_all').on('click', function(){
				$('.tab-pane.active form').submit();
			});
			setInterval(function(){ 
				$('#save_all_alert').trigger('click');
			},720000);
			$('#save_all_changes').on('click', function(){
				$('#save_all').trigger('click');
			});
        });
        
        function addCommas(nStr){
        	nStr += '';
        	x = nStr.split('.');
        	x1 = x[0];
        	x2 = x.length > 1 ? '.' + x[1] : '';
        	var rgx = /(\d+)(\d{3})/;
        	while (rgx.test(x1)) {
        		x1 = x1.replace(rgx, '$1' + ',' + '$2');
        	}
        	return x1 + x2;
        }
		if (window.matchMedia('(max-width: 768px)').matches){
			var oldUrl = $('a.whatsapp_link').attr("href");
			var newUrl = oldUrl.replace("https://web", "https://api"); // Create
			$('a.whatsapp_link').attr("href", newUrl);
		}
	</script>
@endpush