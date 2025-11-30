<!DOCTYPE html>
<html lang="en">
	<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> {{getcong('site_name')}} Admin</title>
    
	<link href="{{ URL::asset('public/upload/'.getcong('site_favicon')) }}" rel="shortcut icon" type="image/x-icon" />
	<link href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/css/intlTelInput.css" rel="stylesheet" media="screen">
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<link rel="stylesheet" href="{{ URL::asset('public/assets/css/bootstrap.min.css') }}" >
	<link rel="stylesheet" href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css">
	<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/style.css') }}">
	<script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
</head>
<body class="sidebar-push  sticky-footer">
     
     	<!-- BEGIN TOPBAR -->
         
         @include("admin.topbar")
         
        <!-- END TOPBAR -->

	      <!-- BEGIN SIDEBAR -->
	       <?php /*
	       @include("admin.sidebar")
	      */
	      ?>
	      <!-- END SIDEBAR -->
  		<div class="container-fluid">
  		
 		   @yield("content")
 		   
	 		<div class="footer" style="display:none;">
				<a href="{{ URL::to('admin/dashboard') }}" class="brand">
					{{getcong('site_name')}}
				</a>
				<ul>
					 
				</ul>
			</div>
  		</div>


  <div class="overlay-disabled"></div>
	<!-- Plugins -->
	<script src="{{ URL::asset('public/admin_assets/js/plugins.min.js') }}"></script>
	<!-- App Scripts -->
	<script src="{{ URL::asset('public/admin_assets/js/scripts.js') }}"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-/bQdsTh/da6pkI1MST/rWKFNjaCP5gBSY4sEBT38Q/9RBh9AH40zEOg7Hlq2THRZ" crossorigin="anonymous"></script>
	<!--
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
	-->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js"></script>
	<script>$(document).ready(function() {    $('.multi').select2();});</script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/intlTelInput.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/intlTelInput.min.js"></script>
	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.9/js/utils.js"></script>
	<script src="//cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js" type="text/javascript"></script>
	<script src="https://bootstrap-tagsinput.github.io/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js" type="text/javascript"></script>
	
	<script>
	$(document).ready(function(){
			var country = $.cookie("country")? $.cookie("country") : '103';
			if(country =='Dubai'){
				country = $.cookie("country", '103');
			}
			$('#change_lang').change(function(){
				$.cookie("country", $(this).val());
				var url= window.location.href;
				window.location.href =url
			});
	});
	</script>
	<script>
	// Media Upload
	$(function() {
			var media_item = [];
			$(document.body).on('click', '.media_item' ,function(){
				$('#blah').attr('src', $(this).attr('data-path'));
				$('#media_title').val($(this).attr('data-title'));
				$('#media_sub_title').val($(this).attr('data-sub_title'));
				$('#media_description').val($(this).attr('data-description'));
				var data_id = $(this).attr('data-id');
				$('#data_id').val(data_id);
				//$('#module_id').val($(this).attr('data-module_id'));
				//$('#module_type').val($(this).attr('data-module_type'));
				$('#media_item_delete').show();
				
				if(media_item.length > 0){
					$('#set_media_image').show();
				}
				
				if($(this).hasClass("selected")){
					media_item = $.grep(media_item, function(value) {
					  return value != data_id;
					});
					$(this).removeClass("selected");
				}else{
					$(this).addClass("selected");
					media_item.push(data_id);
				}
				//alert(media_item.length);
			});
			////////////////////////////////////////////////////////////////////////
			$(document.body).on('click', '#set_media_image' ,function(e){
				var p_id = $('#module_id').val();
				var data_for = $('#data_for').val();
				var module_type = $('#module_type').val();
				e.preventDefault();
				   $.ajaxSetup({
					  headers: {
						  'X-CSRF-TOKEN': $('#upload_media input[name="_token"]').val()
					  }
				  });
				$.ajax({
					url:'{{ url('/')}}/update_media',
					method: "post",
					data:{
					product_id:p_id,
					data_for:data_for,
					media_ids:media_item,
					module_type:module_type
					},success: function(data){
						//alert(data);
						var res= $.parseJSON(data);
					   if(res.status == 1){
						   //alert(res.msg);
						  window.location.reload();
					   }else{
						   $("#err").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">'+ res.msg + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
					   }
				   
					},error: function(e){
						console.log(e);
					}
				});
			});
			////////////////////////////////////////////////////////////////////////
			$(document.body).on('click', '#media_item_delete' ,function(){
				$.ajax({
					url:'{{ url('/')}}/delete_media',
					type: "POST",
					data:  new FormData($('#upload_media').get(0)),
					contentType: false,
					cache: false,
					processData:false,
					beforeSend : function(){
						$("#err").fadeOut();
					},success: function(data){
					   var res= $.parseJSON(data);
					   if(res.status == 1){
						   $('#media_data').html(res.updated_media);
						   $("#err").html('<div class="alert alert-success alert-dismissible fade show" role="alert">'+ res.msg + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
					   }else{
						   $("#err").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">'+ res.msg + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
					   }
					   $("#err").show();
						$('#blah').attr('src', "{{ url('/')}}/public/upload/no-image.png");
						$("#upload_media")[0].reset();
						$('#media_item_delete').hide();
		
					},error: function(e){
						$("#err").html(e).fadeIn();
					}
				});
			});
			//////------------------------------------------------------///////
			$(document).on('mouseenter','.open_media', function (event){
				
				var action_for = $(this).attr('data-for');
				$('#data_for').val(action_for);
				
				var mids = $(this).attr('data-selected');
				$('.media_item').each(function (){
					var data_id = $(this).attr('data-d');
					var data_d = $(this).attr('data-id');
					var res = mids.split(",");
					if ( $.inArray(data_id, res) > -1 ) {
						$(this).addClass("selected");
						media_item.push(data_d);
					}else{
						media_item = $.grep(media_item, function(value) {
						  return value != data_id;
						});
						$(this).removeClass("selected");
					}
				});
				
			});
			//////////------------------------------------------------/////////
			var mod_id = $('#module_id').val();
			
			$('.media_item').each(function (){
				var data_id = $(this).attr('data-d');
				var data_d = $(this).attr('data-id');
				var mids = $('#selected_media_ids').val();
				var res = mids.split(",");
				if ( $.inArray(data_id, res) > -1 ) {
					$(this).addClass("selected");
					media_item.push(data_d);
				}
			});
			
		});
		function readURL(input) {
			if (input.files && input.files[0]) {
				var reader = new FileReader();
				reader.onload = function (e) {
					$('#blah').attr('src', e.target.result);
				}
				reader.readAsDataURL(input.files[0]);
			}
		}
		
		$("#imgInp").change(function(){
			readURL(this);
		});
		
		$("#save_media_image").on('click',(function(e){
			
			$.ajax({
				url:'{{ url('/')}}/upload_media',
				type: "POST",
				data:  new FormData($('#upload_media').get(0)),
				contentType: false,
				cache: false,
				processData:false,
				beforeSend : function(){
					$("#err").fadeOut();
					$('#media_uploading_icon').show();
				},success: function(data){
					$('#media_uploading_icon').hide();
				   var res= $.parseJSON(data);
				   if(res.status == 1){
					   $('#media_data').html(res.updated_media);
					   $("#err").html('<div class="alert alert-success alert-dismissible show" role="alert">'+ res.msg + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
				   }else{
					   $("#err").html('<div class="alert alert-danger alert-dismissible show" role="alert">'+ res.msg + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
				   }
				   $("#err").show();
					$('#blah').attr('src', "{{ url('/')}}/public/upload/no-image.png");
					$("#upload_media")[0].reset();
					$('#upload_media').reset();

				},error: function(e){
					$("#err").html(e).fadeIn();
				}
			});
			e.preventDefault();
		}));
		// Floor Plan Js
		var media_item = [];
		 $(document.body).on('click', '.floor_item' ,function(){
				$('#blah_plan').attr('src', $(this).attr('data-path'));
				$('#floor_title').val($(this).attr('data-title'));
				$('#floor_sub_title').val($(this).attr('data-sub_title'));
				$('#floor_description').val($(this).attr('data-description'));
				var data_id = $(this).attr('data-id');
				$('#floor_data_id').val(data_id);
				//$('#module_id').val($(this).attr('data-module_id'));
				//$('#module_type').val($(this).attr('data-module_type'));
				$('#floor_item_delete').show();
				
				if(media_item.length >= 0){
					$('#set_floor_image').show();
				}
				
				if($(this).hasClass("selected")){
					media_item = $.grep(media_item, function(value) {
					  return value != data_id;
					});
					$(this).removeClass("selected");
				}else{
					$(this).addClass("selected");
					media_item.push(data_id);
				}
				//alert(media_item.length);
			});
			/////////////////////////////////////
		$(document.body).on('click', '#set_floor_image' ,function(e){
				var p_id = $('#floor_module_id').val();
				var data_for = $('#floor_data_for').val();
				var module_type = $('#floor_module_type').val();
				var product_type = $('#product_type').val();
				e.preventDefault();
				   $.ajaxSetup({
					  headers: {
						  'X-CSRF-TOKEN': $('#upload_media input[name="_token"]').val()
					  }
				  });
				$.ajax({
					url:'{{ url('/')}}/update_floor_plan',
					method: "post",
					data:{
					product_id:p_id,
					data_for:data_for,
					media_ids:media_item,
					module_type:module_type,
					product_type:product_type
					},success: function(data){
						//alert(data);
						var res= $.parseJSON(data);
					   if(res.status == 1){
						   //alert(res.msg);
						  window.location.reload();
					   }else{
						   $("#err_plan").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">'+ res.msg + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
					   }
				   
					},error: function(e){
						console.log(e);
					}
				});
			});
			/////////////////////////////////////
		$(document.body).on('click', '#floor_item_delete' ,function(){
				$.ajax({
					url:'{{ url('/')}}/delete_floor_plan',
					type: "POST",
					data:  new FormData($('#upload_floor_plan').get(0)),
					contentType: false,
					cache: false,
					processData:false,
					beforeSend : function(){
						$("#err_plan").fadeOut();
					},success: function(data){
					   var res= $.parseJSON(data);
					   if(res.status == 1){
						   $('#floor_data').html(res.updated_media);
						   $("#err_plan").html('<div class="alert alert-success alert-dismissible fade show" role="alert">'+ res.msg + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
					   }else{
						   $("#err_plan").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">'+ res.msg + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
					   }
					   $("#err_plan").show();
						$('#blah_plan').attr('src', "{{ url('/')}}/public/upload/no-image.png");
						$("#upload_floor_plan")[0].reset();
						$('#floor_item_delete').hide();
		
					},error: function(e){
						$("#err_plan").html(e).fadeIn();
					}
				});
			});
		/////////////////////////////////////////
		$(document).on('mouseenter','.open_floor_plan', function (event){
				
				var action_for = $(this).attr('data-for');
				$('#data_for').val(action_for);
				
				var mids = $(this).attr('data-selected');
				$('.floor_item').each(function (){
					var data_id = $(this).attr('data-d');
					var data_d = $(this).attr('data-id');
					var res = mids.split(",");
					if ( $.inArray(data_id, res) > -1 ) {
						$(this).addClass("selected");
						media_item.push(data_d);
					}else{
						media_item = $.grep(media_item, function(value) {
						  return value != data_id;
						});
						$(this).removeClass("selected");
					}
				});
				
			});
			//////////------------------------------------------------/////////
		$('.floor_item').each(function (){
				var data_id = $(this).attr('data-d');
				var data_d = $(this).attr('data_id');
				var mids = $('#selected_floor_plan_ids').val();
				var res = mids.split(",");
				if ( $.inArray(data_id, res) > -1 ) {
					$(this).addClass("selected");
					media_item.push(data_d);
				}
		});    
		$("#save_floor_image").on('click',(function(e){
			var frm_data = new FormData($('#upload_floor_plan').get(0));
			var url_path = '{{URL::to('/upload_floor_plan')}}';
			$.ajax({
				url:url_path,
				type: "POST",
				data:frm_data,
				contentType: false,
				cache: false,
				processData:false,
				beforeSend : function(){
					$("#err_plan").fadeOut();
				},success: function(data){
				   // alert(data);
				   var res= $.parseJSON(data);
				   if(res.status == 1){
					   $('#floor_data').html(res.updated_media);
					   $("#err_plan").html('<div class="alert alert-success alert-dismissible fade show" role="alert">'+ res.msg + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
				   }else{
					   $("#err_plan").html('<div class="alert alert-danger alert-dismissible fade show" role="alert">'+ res.msg + '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
				   }
				   $("#err_plan").show();
					$('#blah').attr('src', "{{ url('/')}}/public/upload/no-image.png");
					$("#upload_floor_plan")[0].reset();

				},error: function(e){
					$("#err_plan").html(e).fadeIn();
				}
			});
			e.preventDefault();
		}));
	</script>
<script>
$(document).ready(function() {
	// Title count and indicator
	var s_title = $('#seo_title').val();
	//var count = s_title.replace(/\s+/g, '').length; 
	var count = s_title.length; 
	
	var persent = (count * 100) / 60;
	$('#title_indicator .length-indicator span').css('left', persent + '%'); 
	$('#title_indicator .current_count').text(count);
	if(s_title == ''){
		$('#title_indicator').addClass('invalid');
	}else{
		$('#title_indicator').removeClass('invalid');
	}
	CKEDITOR.on('instanceReady', function(ev) {
			ev.editor.on('change', function(evt) {
			cke_editor_onchange(this.getData());
		});  
	}); 
	$('#seo_title').keyup(function () {
		//var count = $(this).val().replace(/\s+/g, '').length; 
		var count = $(this).val().length; 
		var persent = (count * 100) / 60;
		$('#title_indicator .length-indicator span').css('left', persent + '%'); 
		$('#title_indicator .current_count').text(count);
		if(count > 0){
			$('#title_indicator').removeClass('invalid');
		}else{
			$('#title_indicator').addClass('invalid');
		}
		var seo_keywork = $('#seo_keywork').val();
		var keywords = seo_keywork.split(',');
		show_alert(keywords,$(this).val(), 'check_title');
	}); 
	// permalink count and indicator
	var s_slug = $('#slug').val();
	var count = s_slug.replace(/\s+/g, '').length; 
	var persent = (count * 100) / 75;
	$('#slug_indicator .length-indicator span').css('left', persent + '%'); 
	$('#slug_indicator .current_count').text(count);
	if(s_slug == ''){
		$('#slug_indicator').addClass('invalid');
	}else{
		$('#slug_indicator').removeClass('invalid');
	}
	$('#slug').keyup(function () { 
		var count = $(this).val().replace(/\s+/g, '').length; 
		var persent = (count * 100) / 75;
		$('#slug_indicator .length-indicator span').css('left', persent + '%'); 
		$('#slug_indicator .current_count').text(count);
		if(count > 0){
			$('#slug_indicator').removeClass('invalid');
		}else{
			$('#slug_indicator').addClass('invalid');
		}
		var seo_keywork = $('#seo_keywork').val();
		var keywords = seo_keywork.split(',');
		show_alert(keywords,$(this).val(), 'check-url');
	}); 
	// Meta Description count and indicator
	var s_desc = $('#seo_description').text();
	//var count = s_desc.replace(/\s+/g, '').length; 
	var count = s_desc.length; 
	var persent = (count * 100) / 160;
	$('#desc_indicator .length-indicator span').css('left', persent + '%'); 
	$('#desc_indicator .current_count').text(count);
	if(s_desc == ''){
		$('#desc_indicator').addClass('invalid');
	}else{
		$('#desc_indicator').removeClass('invalid');
	}
	$('#seo_description').keyup(function () { 
		//var count = $(this).val().replace(/\s+/g, '').length; 
		var count = $(this).val().length; 
		var persent = (count * 100) / 160;
		$('#desc_indicator .length-indicator span').css('left', persent + '%'); 
		$('#desc_indicator .current_count').text(count);
		if(count > 0){
			$('#desc_indicator').removeClass('invalid');
		}else{
			$('#desc_indicator').addClass('invalid');
		}
		var seo_keywork = $('#seo_keywork').val();
		var keywords = seo_keywork.split(',');
		show_alert(keywords,$(this).val(), 'check-desc');
	}); 
	// Meta Keyword count and indicator
	var seo_keywork = $('#seo_keywork').val();
	var ss= seo_keywork.replace(/,/g, "");
	var count = ss.replace(/\s+/g, '').length; 
	var persent = (count * 100) / 100;
	$('#keword_indicator .length-indicator span').css('left', persent + '%'); 
	$('#keword_indicator .current_count').text(count);

	$('#seo_keywork').on('change', function(event) {
		var $element = $(event.target);
		var $container = $element.closest('.tags_contains');
		if (!$element.data('tagsinput'))
		  return;
		var val = $element.val();
		if (val === null)
		val = "null";
		var string = $.isArray(val) ? JSON.stringify(val) : val;
		var ss= string.replace(/,/g, "");
		var count = ss.replace(/\s+/g, '').length; 
		var persent = (count * 100) / 100;
		$('#keword_indicator .length-indicator span').css('left', persent + '%'); 
		$('#keword_indicator .current_count').text(count);
		var keywords = val.split(',');
		var content_description = $('#content_description').text();
		var s_title = $('#seo_title').val();
		//s_title = s_title.toLowerCase();
		var s_slug = $('#slug').val();
		//.toLowerCase()
		s_slug = s_slug.replace(/-/g, ' ');
		var s_desc = $('#seo_description').text();
		//s_desc = s_desc.toLowerCase();
		show_alert(keywords,s_title, 'check_title');
		show_alert(keywords,s_slug, 'check-url');
		show_alert(keywords,s_desc, 'check-desc');
		show_alert(keywords,content_description, 'check-content');
		var desc_count = content_description.split(' '); 
		$('.desc_cou').html(desc_count.length);
		<?php if(str_contains(url()->current(), 'blogs/addblog/')){ ?>
		if(desc_count < 600){
			$('.check-content-count .check-fail').removeClass('hidden');
			$('.check-content-count .check-pass').addClass('hidden');
		}else{
			$('.check-content-count .check-fail').addClass('hidden');
			$('.check-content-count .check-pass').removeClass('hidden');
		}
		<?php }else if(str_contains(url()->current(), 'intdeveloper/adddeveloper')){ ?>
		if(desc_count.length > 100){
			$('.check-content-count .check-fail').addClass('hidden');
			$('.check-content-count .check-pass').removeClass('hidden');
		}else{
			$('.check-content-count .check-fail').removeClass('hidden');
			$('.check-content-count .check-pass').addClass('hidden');
		}
		<?php }else{ ?>
		if(desc_count > 250 || desc_count > 300){
			$('.check-content-count .check-fail').addClass('hidden');
			$('.check-content-count .check-pass').removeClass('hidden');
		}else{
			$('.check-content-count .check-fail').removeClass('hidden');
			$('.check-content-count .check-pass').addClass('hidden');
		}
		<?php } ?>
	}).trigger('change');	
	
	function show_alert(keywords,item, check_class){
		var i, j=0;
		for(i = 0; i < keywords.length; ++i){
			var key = keywords[i];
			var item = item.toLowerCase().replace(/\b[a-z]/g, function(letter) {
				return letter.toLowerCase();
			});
			var key1 = key.toLowerCase().replace(/\b[a-z]/g, function(letter) {
				return letter.toUpperCase();
			});
			var key2 = key.toLowerCase().replace(/\b[a-z]/g, function(letter) {
				return letter.toLowerCase();
			});
			
			if((item.indexOf(key) != -1) || (item.indexOf(key1) != -1) || (item.indexOf(key2) != -1)){
				if(keywords[i] !=''){
					var pattern = '/'+keywords[i]+'/i';
					//alert(pattern);
					if(item.match(pattern)){
						j= 1;
					}else{
						j= 1;
					}
				}
			}
			
		}
		if(j == 1){
			$('.'+check_class+' .check-fail').addClass('hidden');
			$('.'+check_class+' .check-pass').removeClass('hidden');
		}else{
			$('.'+check_class+' .check-fail').removeClass('hidden');
			$('.'+check_class+' .check-pass').addClass('hidden');
		}
	}	
	function cke_editor_onchange(content_description){
		var desc_count = content_description.split(' '); 
		$('.desc_cou').html(desc_count.length);
		<?php if(str_contains(url()->current(), 'blogs/addblog/')){ ?>
		if(desc_count.length > 600){
			$('.check-content-count .check-fail').addClass('hidden');
			$('.check-content-count .check-pass').removeClass('hidden');
		}else{
			$('.check-content-count .check-fail').removeClass('hidden');
			$('.check-content-count .check-pass').addClass('hidden');
		}
		<?php }else if(str_contains(url()->current(), 'intdeveloper/adddeveloper')){ ?>
		if(desc_count.length > 100){
			$('.check-content-count .check-fail').addClass('hidden');
			$('.check-content-count .check-pass').removeClass('hidden');
		}else{
			$('.check-content-count .check-fail').removeClass('hidden');
			$('.check-content-count .check-pass').addClass('hidden');
		}
		<?php }else{ ?>
		if(desc_count.length > 250 || desc_count.length > 300){
			$('.check-content-count .check-fail').addClass('hidden');
			$('.check-content-count .check-pass').removeClass('hidden');
		}else{
			$('.check-content-count .check-fail').removeClass('hidden');
			$('.check-content-count .check-pass').addClass('hidden');
		}
		<?php } ?>
		var seo_keywork = $('#seo_keywork').val();
		var keywords = seo_keywork.split(',');
		show_alert(keywords,content_description, 'check-content');
	}
});
$(document.body).on('click', '.del_confirm' ,function(event){
 if (confirm('Are you sure? You will not be able to recover it\'s data.')){
    
 }else{
	 event.preventDefault();
 }
});
</script>
@stack('scripts')
</body>
</html>