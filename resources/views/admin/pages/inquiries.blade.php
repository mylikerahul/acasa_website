@extends("admin.admin_app")
@section("content")
</div>
<script src="https://cdn.datatables.net/1.10.13/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<style>
.select2-container--open .select2-dropdown--below {width: fit-content !important;}
.bg-f9{background: #F9FAFB;}
.b-e4{border: 1px solid #E4E7EC;}
.br-12{border-radius: 12px;}
.b-0{border: 0px !important;}
.p-10-16{padding: 10px 16px;}
.nav-tabs > li.active > a, .nav-tabs > li.active > a:hover, .nav-tabs > li.active > a:focus{background-color: transparent; border: 0px; border-bottom-color: transparent;cursor: default;}
.nav-tabs > li a{background: transparent;}
.btn-green{background: #12B76A; padding: 8px 18px; font-size: 16px; font-weight: 600; color: #FFFFFF; border-radius: 8px; border: 0px;}
.p-7-10{padding: 7px 10px !important;}
.ml-8{margin-left: 8px;}
.btn-light{border: 1px solid #D0D5DD; background: #F9FAFB; font-size: 16px; font-weight: 500; color: #1D2939 !important; padding: 6px 8px; border-radius: 8px;}
.table{--bs-table-striped-bg: transparent !important;}
.box-light{background: #F2F4F7; border-radius: 16px; padding: 2px 8px;}
.col-form-label{font-weight: 400; font-size: 11px; line-height: 17px; color: #344054; padding-bottom: 2px !important;}
.input-select{padding: 6px 10px; border: 1px solid #D0D5DD; background: #FFFFFF; border-radius: 8px; margin-bottom: 16px; color: #344054; font-weight: 400; font-size: 14px; line-height: 20px;}
.form-group{margin-bottom: 0px;}
</style>
<div id="main" class="bg-f9 pl-9 pr-9">
    <div class="container-fluid bg-f9 pb-8">
	<div class="page-header">
		<!--<h2>Inquiries <i class="fa fa-chevron-down" aria-hidden="true"></i></h2>-->
	</div>

	@if(Session::has('flash_message'))
				    <div class="alert alert-success">
				    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
				        {{ Session::get('flash_message') }}
				    </div>
	@endif

  <ul class="nav nav-tabs bg-white b-e4 br-12 p-10-16">
    <li class="active b-0"><a href="{{ URL::to('admin/inquiries') }}" style="font-size: 14px !important;">Unassigned <span class="black_bg">{{$unassigned}}</span></a></li>
    <li class="b-0"><a href="{{ URL::to('admin/inquiries/all') }}" style="font-size: 14px !important;">Inquiries </a></li>
    <li class="b-0"><a href="{{ URL::to('admin/inquiries/not-contactable') }}" style="font-size: 14px !important;">Not Contactable </a></li>
    <li class="b-0"><a href="{{ URL::to('admin/inquiries/searching') }}" style="font-size: 14px !important;">Searching </a></li>
    <li class="b-0"><a href="{{ URL::to('admin/inquiries/viewings') }}" style="font-size: 14px !important;">Viewings</a></li>
    <li class="b-0"><a href="{{ URL::to('admin/inquiries/under-offer') }}" style="font-size: 14px !important;">Under Offer</a></li>
  </ul>
	<input type="hidden" id="data-count" value="10" />
	<input type="hidden" id="inprocess" value="0" />
</div>
<div class="row pt-8">
    <div class="tab-content w-100 p-0 b-0 bg-f9">
        <div id="unassigned" class="tab-pane fade in active">
            @include("admin.inquiry_tab_top")
			<?php
				$column = 'id';
				$order = 'desc';
				if(!empty($_REQUEST['id'])){
					if($_REQUEST['id'] == 'asc'){
						$column = 'id';
						$order = 'asc';
					}
					if($_REQUEST['id'] == 'desc'){
						$column = 'id';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['name'])){
					if($_REQUEST['name'] == 'asc'){
						$column = 'name';
						$order = 'asc';
					}
					if($_REQUEST['name'] == 'desc'){
						$column = 'name';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['phone'])){
					if($_REQUEST['phone'] == 'asc'){
						$column = 'phone';
						$order = 'asc';
					}
					if($_REQUEST['phone'] == 'desc'){
						$column = 'phone';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['email'])){
					if($_REQUEST['email'] == 'asc'){
						$column = 'email';
						$order = 'asc';
					}
					if($_REQUEST['email'] == 'desc'){
						$column = 'email';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['contact_date'])){
					if($_REQUEST['created_at'] == 'asc'){
						$column = 'created_at';
						$order = 'asc';
					}
					if($_REQUEST['created_at'] == 'desc'){
						$column = 'created_at';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['agent_id'])){
					if($_REQUEST['agent_id'] == 'asc'){
						$column = 'agent_id';
						$order = 'asc';
					}
					if($_REQUEST['agent_id'] == 'desc'){
						$column = 'agent_id';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['updated_at'])){
					if($_REQUEST['updated_at'] == 'asc'){
						$column = 'updated_at';
						$order = 'asc';
					}
					if($_REQUEST['updated_at'] == 'desc'){
						$column = 'updated_at';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['listing_type'])){
					if($_REQUEST['listing_type'] == 'asc'){
						$column = 'listing_type';
						$order = 'asc';
					}
					if($_REQUEST['listing_type'] == 'desc'){
						$column = 'listing_type';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['exclusive_status'])){
					if($_REQUEST['exclusive_status'] == 'asc'){
						$column = 'exclusive_status';
						$order = 'asc';
					}
					if($_REQUEST['exclusive_status'] == 'desc'){
						$column = 'exclusive_status';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['construction_status'])){
					if($_REQUEST['construction_status'] == 'asc'){
						$column = 'construction_status';
						$order = 'asc';
					}
					if($_REQUEST['construction_status'] == 'desc'){
						$column = 'construction_status';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['country_id'])){
					if($_REQUEST['country_id'] == 'asc'){
						$column = 'country_id';
						$order = 'asc';
					}
					if($_REQUEST['country_id'] == 'desc'){
						$column = 'country_id';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['state_id'])){
					if($_REQUEST['state_id'] == 'asc'){
						$column = 'state_id';
						$order = 'asc';
					}
					if($_REQUEST['state_id'] == 'desc'){
						$column = 'state_id';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['community_id'])){
					if($_REQUEST['community_id'] == 'asc'){
						$column = 'community_id';
						$order = 'asc';
					}
					if($_REQUEST['community_id'] == 'desc'){
						$column = 'community_id';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['sub_community_id'])){
					if($_REQUEST['sub_community_id'] == 'asc'){
						$column = 'sub_community_id';
						$order = 'asc';
					}
					if($_REQUEST['sub_community_id'] == 'desc'){
						$column = 'sub_community_id';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['price_min'])){
					if($_REQUEST['price_min'] == 'asc'){
						$column = 'price_min';
						$order = 'asc';
					}
					if($_REQUEST['price_min'] == 'desc'){
						$column = 'price_min';
						$order = 'desc';
					}
				}else if(!empty($_REQUEST['bedroom_min'])){
					if($_REQUEST['bedroom_min'] == 'asc'){
						$column = 'bedroom_min';
						$order = 'asc';
					}
					if($_REQUEST['bedroom_min'] == 'desc'){
						$column = 'bedroom_min';
						$order = 'desc';
					}
				}
				function arrow($column, $order=null){
					$asc = '<svg width="16" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 5V19M12 19L19 12M12 19L5 12" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
					$desc='<svg width="16" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 19V5M12 5L5 12M12 5L19 12" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
					$id_arrow = '<a class="link" href="?'.$column.'=desc">'.$asc.'</a>';
					if(!empty($order)){
						if($order == 'desc'){
							$id_arrow = '<a class="link" href="?'.$column.'=asc">'.$desc.'</a>';
						}
					}
					if(!empty($_REQUEST[$column])){
						if($_REQUEST[$column] == 'asc'){
							$id_arrow = '<a class="link" href="?'.$column.'=desc">'.$asc.'</a>';
						}
						if($_REQUEST[$column] == 'desc'){
							$id_arrow = '<a class="link" href="?'.$column.'=asc">'.$desc.'</a>';
						}
					}
					return $id_arrow;
				}
			?>
            <div class="w-100 pl-14">
				@if(!empty($_GET['keyword']))
					<div class="fs-14 pl-20 pt-10">
						Found <span class="black_bg">{{$u_inquiries->total()}}</span>
					</div>
				@endif
                <div class="p-10 pt-15" style="overflow-x: auto;width: 98%;margin: 0 auto;margin-left: 0.6%;">
                    <table class="table table-striped table-hover dt-responsive table_custome" cellspacing="0" width="100%">
                        <thead>
            	            <tr>
            	                <th><input type="checkbox" class="checkall" name="checkall" /></th>
            	                @if(col(1) == 1)<th>ID <span><?php echo arrow('id', 'desc'); ?></span></th> @endif
            	                @if(col(23) == 1)<th style="width:100px;">Status</th>@endif
            	                @if(col(2) == 1)<th>Name <span class="pull-right"><?php echo arrow('name', 'asc'); ?></span></th>@endif
            	                @if(col(3) == 1)<th>Phone <span><?php echo arrow('phone', 'asc'); ?></span></th>@endif
            	                @if(col(4) == 1)<th>E-mail <span><?php echo arrow('email', 'asc'); ?></span></th>@endif
            	                @if(col(21) == 1)<th style="width:80px;">property Image</th>@endif
            	                @if(col(20) == 1)<th>Contact Date <span><?php echo arrow('contact_date', 'asc'); ?></span></th>@endif
            	                @if(col(5) == 1)<th>Property</th>@endif
            	                @if(col(6) == 1)<th>Agent <span><?php echo arrow('agent_id', 'asc'); ?></span></th>@endif
            	                @if(col(7) == 1)<th>Updated  <span class="pull-right"><?php echo arrow('updated_at', 'asc'); ?></span></th>@endif
            	                @if(col(8) == 1)<th>Listing Type  <span><?php echo arrow('listing_type', 'asc'); ?></span></th>@endif
            	                @if(col(9) == 1)<th>Exclusive Status  <span class="pull-right"><?php echo arrow('exclusive_status', 'asc'); ?></span></th>@endif
            	                @if(col(10) == 1)<th>Construction Status  <span class="pull-right"><?php echo arrow('construction_status', 'asc'); ?></span></th>@endif
            	                @if(col(11) == 1)<th>Country  <span class="pull-right"><?php echo arrow('country_id', 'asc'); ?></span></th>@endif
            	                @if(col(12) == 1)<th>City  <span class="pull-right"><?php echo arrow('state_id', 'asc'); ?></span></th>@endif
            	                @if(col(13) == 1)<th>Community  <span class="pull-right"><?php echo arrow('community_id', 'asc'); ?></span></th>@endif
            	                @if(col(14) == 1)<th>Sub Community  <span class="pull-right"><?php echo arrow('sub_community_id', 'asc'); ?></span></th>@endif
            	                @if(col(15) == 1)<th>Project</th>@endif
            	                @if(col(16) == 1)<th>Price  <span class="pull-right"><?php echo arrow('price_min', 'asc'); ?></span></th>@endif
            	                @if(col(17) == 1)<th>Bedroom  <span class="pull-right"><?php echo arrow('bedroom_min', 'asc'); ?></span></th>@endif
            	                @if(col(18) == 1)<th>Contact Source</th>@endif
            	                @if(col(19) == 1)<th>Lead source</th>@endif
            	                @if(col(22) == 1)<th>Comment</th>@endif
            	                <th>Action</th>
            	            </tr>
                        </thead>
            
                        <tbody>
                        @if(has_permission('enquiry_read'))
							<?php echo load_inquiry_tr($u_inquiries); ?>
                        @else
                            <tr>
                            <td colspan="15" align="center">
                               <em>Permission denide</em>
                            </td>
                        </tr>
                        @endif   
                        </tbody>
                    </table>
                   </div>
            </div>
        </div>
        <div class="modal fade" id="upload_item" tabindex="-1" role="dialog" aria-labelledby="UploadItem" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                <form id="import_csv" method="post" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="modal-header">
                        <h5 class="modal-title pull-left">Upload Leads</h5>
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
                                    <a href="{{url('/public/uploads/csv/leadsample.csv')}}" class="btn color-gray go_btn btn-middle"><i class="fa fa-download" aria-hidden="true"></i>&nbsp;Download Sample CSV</a>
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
                           <?php $cols = \App\Models\Column_action::where('module_name', 'inquires')->get(); ?>
                            @foreach($cols as $col)
                            <div class="col-sm-4 pl-0 pr-10">
                                <div class="form-check">
                                  <input class="form-check-input assign_to_col" type="checkbox" {{($col->status == 1)? 'checked' :''}} name="cols[{{$col->id}}]" value="{{($col->status == 1)? 'yes' :'no'}}" />
                                  <label class="form-check-label">
                                    {{$col->lable}}
                                  </label>
                                </div>
                            </div> 
                            @endforeach
                        </div>
                        <div class="clearfix"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary"> Save </button>
                    </div>
                </form>
            </div>
            </div>
        </div>
		@include("admin.add_inquery_modal")
    </div>
</div>

<script>
$(document.body).on('click', '.tab-content .active .checkall' ,function(event){
    if($(this).prop("checked") == true){
            $('.tab-content .active .check_item').trigger('click');
            
        }else if($(this).prop("checked") == false){
            $('.tab-content .active .check_item').trigger('click');
        }
});
$(document.body).on('click', '.assign_to_col' ,function(event){
    var agent_id =$(this).val();
    if(agent_id == 'yes'){
        $(this).val('no');
    }
    if(agent_id == 'no'){
        $(this).val('yes');
    }
});
</script>
<script>
    //change status
    function change_status(pid, status,type){
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/update_status',
               data:{
                   "pid" : pid,
                   "status" : status,
                   "type"   : type,
                   "_token": "{!! csrf_token() !!}"
                   },
               success:function(res){
                  location.reload();
               }
            });
    }
    $('#add_mobile').on('click', function(e){
        var index, index_add;
        index = $('#index_mob_count').val();
        if(index !== null && index !== '') {
            index_add = ((parseInt(index)) + 1);
            index = parseInt(index);
        }else{
            index = 1;
        }
        var html ='<input type="text" class="w-100 mb-10" placeholder="Mobile" name="phone[]">';
        $('#mobile_container').append(html);
        $('#index_mob_count').val(index_add);
    });
    $('#add_email').on('click', function(e){
        var index, index_add;
        index = $('#index_email_count').val();
        if(index !== null && index !== '') {
            index_add = ((parseInt(index)) + 1);
            index = parseInt(index);
        }else{
            index = 1;
        }
        var html ='<input type="text" class="w-100 mb-10" placeholder="Email" name="email[]">';
        $('#email_container').append(html);
        $('#index_email_count').val(index_add);
    });
</script>
<script>
$(document).ready(function(){
    $('#emailtoclient').on('click', function(e){
        var comment_content = CKEDITOR.instances.editor1.getData();
        $.ajax({
           type:'POST',
           url:'{{ url('/')}}/admin/email_to_client',
           data:{
               "comment" : comment_content,
               "email" : '{{(!empty($contact->email))? $contact->email : ''}}',
               "name" : '{{(!empty($contact->name))? $contact->name : ''}}',
               "_token": "{!! csrf_token() !!}"
               },
            beforeSend: function(){
             $("#loading_overlay").css("display", "block");
            },
           success:function(res) {
               //alert(res);
               $('#close_email_to_client').trigger('click');
           }
        });
    });
    $(".btn-group-toggle label").on('click', function(){
        setTimeout(function(){
            var card_type = $("input[name=priority]:checked").val();
            var pro_id = $('#pro_id').val();
            $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/update_priority',
               data:{
                   "id" : pro_id,
                   "column" : 'priority',
                   "value" : card_type,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                },
               success:function(res) {
                   //alert(res);
               }
            });
        }, 500);
        
    });
    $('#contact_type').on('change', function() {
        var value = this.value;
        var pro_id = $('#pro_id').val();
            $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/update_priority',
               data:{
                   "id" : pro_id,
                   "column" : 'contact_type',
                   "value" : value,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                },
               success:function(res) {
                    $('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
                    $('#comments_content').prepend(res.html);
               }
            });
        
    });
    $('#agent_activity').on('change', function() {
        var value = this.value;
        var pro_id = $('#pro_id').val();
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/update_priority',
               data:{
                   "id" : pro_id,
                   "column" : 'agent_activity',
                   "value" : value,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                },
               success:function(res) {
                    $('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
                    $('#comments_content').prepend(res.html);
               }
            });
    });
    $('#admin_activity').on('change', function() {
        var value = this.value;
        var pro_id = $('#pro_id').val();
        $.ajax({
           type:'POST',
           url:'{{ url('/')}}/admin/update_priority',
           data:{
               "id" : pro_id,
               "column" : 'admin_activity',
               "value" : value,
               "_token": "{!! csrf_token() !!}"
               },
            beforeSend: function(){
             $("#loading_overlay").css("display", "block");
            },
           success:function(res) {
                $('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
                $('#comments_content').prepend(res.html);
           }
        });
    });
    $('#item_type').on('change', function() {
        var value = this.value;
        if(value == 'project'){
            $('#project_item').show();
            $('#property_item').hide();
        }
        if(value == 'property'){
            $('#project_item').hide();
            $('#property_item').show();
        }
    });
    $('#item_type2').on('change', function() {
        var value = this.value;
        if(value == 'project'){
            $('#project_item2').show();
            $('#property_item2').hide();
        }
        if(value == 'property'){
            $('#project_item2').hide();
            $('#property_item2').show();
        }
    });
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
</script>
<script>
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
            "ptype": 'inquery',
            "agent_id" : agent_id,
            "_token": "{!! csrf_token() !!}"
            },success:function(res) {
                if(res == 1){
                location.reload();
                }
            }
    });
    
});
</script>
<script>
    $(document).ready(function() {
        //$.fn.modal.Constructor.prototype.enforceFocus = function() {};
        $('#contact_id').select2({
            placeholder: 'Choose Contact',
            minimumInputLength: 3,
            ajax: {
                url: '/admin/select2-autocomplete-ajax',
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                  return {
                    results:  $.map(data, function (item) {
                          return {
                              text: item.name + ' ('+ item.email + ')',
                              id: item.id
                          }
                      })
                  };
                },
                cache: true
            }

});
        // Import Csv
    
        $("#import_csv_submit").on('click',(function(e){
            $.ajax({
                url:'{{ url('/')}}/admin/importleads',
                type: "POST",
                data:  new FormData($('#import_csv').get(0)),
                contentType: false,
                cache: false,
                processData:false,
                beforeSend : function(){
                    $('#media_uploading_icon').show();
                },success: function(data){
                    alert(data);
                    console.log(data);
                    $('#import_success').html(data);
                    $('#media_uploading_icon').hide();
                    $("#import_csv")[0].reset();
                    setTimeout(function() {
                       //location.reload();
                    }, 2000);
                },error: function(e){
                    $("#err").html(e).fadeIn();
                }
            });
            e.preventDefault();
        }));
    
    });
	$('.select2').on('change', function() {
		var project_id = $(this).val();
		$.ajax({
			url:'{{ url('/')}}/admin/getprojectbyid',
			type: "POST",
			data:{
				"id": project_id,
				"_token": "{!! csrf_token() !!}"
				},
			success: function(res){
				$('#new_project_name').val(res.BuildingName);
				$('select[name="listing_type"]').val(res.listing_type);
				$('select[name="exclusive_status"]').val(res.exclusive_status);
				$('select[name="construction_status"]').val(res.occupancy);
				$('select[name="country_id"]').val(res.country);
				$('select[name="state_id"]').val(res.state_id);
				$('select[name="community_id"]').val(res.city_id);
				$('select[name="sub_community_id"]').val(res.community_id);
				$('input[name="price_min"]').val(res.price);
				$('input[name="price_max"]').val(res.price_end);
				$('input[name="bedroom_min"]').val(res.bedroom);
				//$('input[name="bedroom_max"]').val(res.bedroom);
				//console.log(res);
			},error: function(e){
				console.log(e);
			}
		});
	});
</script>
<script>
$(document).ready(function() {
<?php if(!empty($_REQUEST['action'])){ ?>
		setTimeout(function() {
			$('#modal_add_new2').trigger('click'); 
		}, 5000);
<?php } ?>
});
$(window).on('scroll', function() {   
  if($(window).scrollTop() + $(window).height() >= ($(document).height() - 100)){
		var count = $('#data-count').val();
		var inprocess = $('#inprocess').val();
        if(inprocess == 0){
			$.ajax({
				type:'POST',
				url:'{{ url('/')}}/admin/load_more_inquiries',
				data:{
				   "count" : count,
				   "column" : 'lead_status',
				   "value" : '0',
				   "order_column" : '{{$column}}',
				   "order_order" : '{{$order}}',
				   "_token": "{!! csrf_token() !!}"
				   },
				beforeSend: function(){
					$('#inprocess').val(1);
				},
				success:function(res) {
					console.log(res);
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
</script>
@endsection