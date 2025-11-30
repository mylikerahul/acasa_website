@extends("admin.admin_app")
@section("content")
</div>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<style>
	.ml-20{margin-left: 20px;}
	.mr-20{margin-right: 20px;}
	.mb-20{margin-bottom: 20px;}
</style>
<div id="main">
    <div class="container-fluid">
	<div class="page-header">
		<h2>Contents > Lifestyle</h2>
	</div>
	
<ul class="nav nav-tabs">
    <li class="active"><a data-toggle="tab" href="#regions">Lifestyle</a></a></li>
</ul>
</div>
<div class="row">
    <div class="tab-content w-100 p-0 border">
        <div id="regions" class="tab-pane fade in active">
            <div class="light_gray_bg gray_bg w-100 border-bottom mb-20">
                <div class="col-sm-6">
                    <div class="btn-group pr-10" role="group" aria-label="Basic example" style=" display: flex;">
                        <a href="{{ URL::to('admin/contents/category/add') }}" class="btn btn-secondary btn_select" style="padding: 10px 11px !important;"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;New Lifestyle</a>
   <div class="btn-group pr-10 dropdown" role="group" aria-label="Basic example" style="width: 101%;">
                        <button type="button" class="btn btn-secondary btn_select dropbtn" style="padding: 11px 10px !important;">Change Status&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                        <div class="dropdown-content status_item">
                            <a href="javascript:void(0)" class="change_status" data-attr="2">Draft</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="1">Publish</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="3">Content creation</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="4">SOLD / Rented</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="5">Archived</a>
                            <a href="javascript:void(0)" class="change_status" data-attr="0">Unpublish</a>
                        </div>
                        <form method="get" enctype="multipart/form-data">
                   
                            <div class="pr-10">
                                <input type="text" value="{{(!empty($_GET['keyword']))? $_GET['keyword'] : ''}}" name="keyword" placeholder="Search by Project Name" class="input_small border pull-left input_bigger" style="height: 39px;" />
                                <button type="submit" class="btn color-gray go_btn pull-left btn-middle"><i class="fa fa-search" aria-hidden="true"></i></button>
                            </div>
                        </form>
                    </div>
                    
                  
                </div>
            </div>
                {{-- <div class="pull-right text-right">
                    <div class="pr-10 pull-left">
                        <button class="no-btn bold" style="padding: 8px !important;">View</button>
                    </div> --}}
                    <div class="pr-10 pull-left" style="float: right !important;">
                       
                        <div class="btn-group" role="group" aria-label="Basic example">
                            <button href="javascript:void(0)" data-toggle="modal" data-target="#overview" class="btn btn-secondary btn_select btn-middle">Overview&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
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
                                           <?php $cols = \App\Models\Column_action::where('module_name', 'lifestyles')->get(); ?>
                                            @foreach($cols as $col)
                                            <div class="col-sm-4 pl-0 pr-10">
                                                <div class="form-check">
                                                  <input class="form-check-input assign_to_col" type="checkbox" {{($col->status == 1)? 'checked' :''}} name="cols[{{$col->id}}]" value="{{($col->status == 1)? 'yes' :'no'}}" />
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
            </div>
    	    <div class="mr-20 ml-20 p-10">
    	       <table class="table table-striped table-hover dt-responsive table-bordered table_custome dataTable" cellspacing="0" width="100%">
                <thead>
    	            <tr>
    	                <th class="text-center" align="center"><input class="checkall" type="checkbox" name="checkall" /></th>
                        @if(col('167') == 1)
                        <th style="text-align: center;">ID</th>
                        @endif
                        @if(col('168') == 1)
                        <th class="remove_shoring" style="text-align: center;">Image</th>
                        @endif 
                        @if(col('169') == 1)
                        <th style="text-align: center;">Name</th>
                        @endif
                        @if(col('170') == 1)
                        <th style="text-align: center;">Created</th>
                        @endif
                        @if(col('171') == 1)
                        <th class="remove_shoring" style="width:155px;text-align: center;">Status</th>
                        @endif
                        @if(col('172') == 1)
                        <th style="text-align: center;">Action</th>
                        @endif
    			
    	            </tr>
                </thead>
                <tbody>
				@foreach($alllifestyle as $life)
					<tr>
						<td align="center">
						<input value="{{$life->id}}" type="checkbox" url="{{ url('/contents/category/edit/'.Crypt::encryptString($life->id)) }}" edit-url="{{ url('admin/contents/category/edit/'.Crypt::encryptString($life->id)) }}" class="check_item" name="check_item" /></td>
                        @if(col('167') == 1)
						<td align="center"><a href="{{ URL::to('admin/contents/category/edit/'.Crypt::encryptString($life->id)) }}">{{$life->id}}</a></td>
                        @endif
                        @if(col('168') == 1)
						<td align="center">
						    @if(!empty($life->thumb_img))
						    <img width="80" class="img-responsive" src="{{$life->thumb_img}}">
						    {{-- @else
						    <img width="80" class="img-responsive" src="{{url('/public/upload/no-image.png')}}"> --}}
						    @endif
						    </td>
                            @endif
                            @if(col('169') == 1)
						<td align="center">{{$life->name}}</td>
                        @endif
						<!--
						<td align="center">
    						<?php $developer= getDeveloperInfo($life->developer_id); ?>
                            <div class="col-sm-12 pt-10 details" id="view_developer">
                                <?php if(!empty($developer->image)){ $developer_img = 'developers/'.$developer->image.'.jpg'; }else{ $developer_img = 'no-image.png'; } ?>
                                <div class="col-sm-2"><img style="width:40px; height:40px;" class="img-responsive img-circle" src="{{ url('/')}}/public/upload/{{$developer_img}}" /></div>
                                <div class="col-sm-6 p-0 text-left">
                                    <span class="w-100">{{(!empty($developer->name))? $developer->name: ''}}</span>
                                    <span class="w-100">{{(!empty($developer->mobile))? $developer->mobile: ''}}</span>
                                    @if(!empty($developer->email))
                                        <a class="pt-10 w-100" href="mailto:{{$developer->email}}">{{$developer->email}}</a>
                                    @endif
                                    @if(!empty($developer->ceo_name))
                                    <span class="pt-10 w-100">CEO Name : {{$developer->ceo_name}}</span>
                                    @endif
                                </div>
                            </div>
						</td> 
						-->
                        @if(col('170') == 1)
						<td align="center">{{(!empty($life->publish_date))? \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $life->publish_date)->format('Y-m-d H:i:s') : ''}}</td> 
                        @endif
                        @if(col('171') == 1)
						  <td align="center">
							<div class="w-100 text-center">
								<?php echo get_status($life->status); ?>
							</div>
							<div class="w-100 text-center">
								<?php 
								if(!empty($life->verified)){ 
									echo ($life->verified == 1)? '<span style="color:green">Verified</span>' : '<span style="color:red">Not Verified</span>'; 
								}else{
									echo '<span style="color:green">Verified</span>';
								}
								?>
							</div>
						  </td>
						@endif
              @if(col('172') == 1)
              <!--<td class="text-center">
                  <div class="btn-group" role="group" aria-label="Basic example">   
                      <button type="button" class="btn btn-default-dark dropdown-toggle status" data-toggle="dropdown" aria-expanded="false" style="background-color: #424242 !important;">
                          Actions
                      </button>
                      <ul class="dropdown-menu dropdown-menu-right" role="menu"> 
                          @if(has_permission('user_update'))
                          <li><a href="{{ url('admin/contents/category/edit/'.Crypt::encryptString($life->id)) }}"><i class="md md-edit"></i> Edit </a></li>
                      @endif

                      @if(has_permission('testimonial_delete'))
                          <li><a href="{{  url('admin/contents/category/delete/'.Crypt::encryptString($life->id)) }}" onclick="return confirm('Are you sure? You will not be able to recover this user and related properties data.')"><i class="md md-delete"></i> Delete</a></li>
                      @endif
                      </ul>
                  </div> 
              </td>-->
					<td valign="center" class="pr-15 text-center">
					@if(has_permission('testimonial_delete'))
						<a href="{{  url('admin/contents/category/delete/'.Crypt::encryptString($life->id)) }}" class="bg-none p-0 del_confirm text-decoration-none"><span class="text-start pr-20">
							<svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.49988 4.99984H3.16654M3.16654 4.99984H16.4999M3.16654 4.99984V16.6665C3.16654 17.1085 3.34214 17.5325 3.6547 17.845C3.96726 18.1576 4.39118 18.3332 4.83321 18.3332H13.1665C13.6086 18.3332 14.0325 18.1576 14.3451 17.845C14.6576 17.5325 14.8332 17.1085 14.8332 16.6665V4.99984H3.16654ZM5.66654 4.99984V3.33317C5.66654 2.89114 5.84214 2.46722 6.1547 2.15466C6.46726 1.8421 6.89118 1.6665 7.33321 1.6665H10.6665C11.1086 1.6665 11.5325 1.8421 11.8451 2.15466C12.1576 2.46722 12.3332 2.89114 12.3332 3.33317V4.99984M7.33321 9.1665V14.1665M10.6665 9.1665V14.1665" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>	</svg>
						</span></a>
					@endif
						@if(has_permission('user_update'))
							<span class="text-end f-right"><a href="{{ url('admin/contents/category/edit/'.Crypt::encryptString($life->id)) }}" class="link"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 13.9999H14.75M11.375 1.62493C11.6734 1.32656 12.078 1.15894 12.5 1.15894C12.7089 1.15894 12.9158 1.20009 13.1088 1.28004C13.3019 1.36 13.4773 1.47719 13.625 1.62493C13.7727 1.77266 13.8899 1.94805 13.9699 2.14108C14.0498 2.33411 14.091 2.54099 14.091 2.74993C14.091 2.95886 14.0498 3.16574 13.9699 3.35877C13.8899 3.5518 13.7727 3.72719 13.625 3.87493L4.25 13.2499L1.25 13.9999L2 10.9999L11.375 1.62493Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></span>
                        @endif
					</td>
              @endif
					</tr>
				@endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="border-bottom: 0px; border-left: 0px;"> No. of  properties : {{$lifestyles}}</td>
                        <td colspan="8" style="border-bottom: 0px; border-left: 0px;" class="text-right">
                            @include('admin.pagination', ['paginator' => $alllifestyle])
                       </td>
                    </tr>
                </tfoot>
            </table>
    	    </div>
	    </div>
	</div>

</div>
<script>
$(document).ready(function(){
  $("#filter_table_data").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#property_table tbody tr ").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>

$(document.body).on('click', '.tab-content .active .delete_item' ,function(event){
 if (confirm('Are you sure? You will not be able to recover this properties and it\'s data.')){
    var d_item = [];
    $('.tab-content .active input[type=checkbox]:checked').each(function () {  
        if($(this).attr('class') != 'checkall'){
            var status = (this.checked ? $(this).val() : "");
            d_item.push(status);
        }
    });
    $.ajax({
       type:'POST',
       url:'{{ url('/')}}/admin/Delete_Item',
       data:{
            "pids" : d_item,
            "ptype": 'lifestyles',
            "_token": "{!! csrf_token() !!}"
            },success:function(res) {
               location.reload();
            }
    });
 }
});

$(document.body).on('click', '.tab-content .active .change_status' ,function(event){
    var status = $(this).attr('data-attr');
    var d_item = [];
    $('input[type=checkbox]').each(function () {  
        if($(this).attr('class') != 'checkall'){
			var tval = $(this).val();
            var status_s = (this.checked ? tval : "");
            d_item.push(status_s);
        }
    });
	
    $.ajax({
       type:'POST',
       url:'{{ url('/')}}/admin/contents/change_status',
       data:{
            "pids" : d_item,
            "ptype": 'lifestyles',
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
            "ptype": 'lifestyles',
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
    @endpush
@endsection
