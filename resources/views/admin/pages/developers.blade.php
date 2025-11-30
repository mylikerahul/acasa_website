@extends("admin.admin_app")
@section("content")
<style>
.btn-group, .btn-group-vertical{width: max-content;}
.btn-middle {padding: 8px 15px 8px 15px !important;}
.mr-20{margin-right: 20px;}
.ml-20{margin-left: 20px;}
.dataTables_length{margin-top: 10px;}
#data-table_length label{display:none;}
</style>
</div>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<div id="main">
    <div class="container-fluid">
    @if(has_permission('user_read'))
	@endif
	<div class="page-header">
		<h2>Indian Developers</h2>
	</div>
	@if(Session::has('flash_message'))<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>{{ Session::get('flash_message') }}</div>@endif
    <ul class="nav nav-tabs">
        <li class="active"><a data-toggle="tab" href="#active_users">Active users</a></li>
    </ul>
    </div>
<div class="row">
    <div class="tab-content w-100 p-0 border">
        <div id="active_users" class="tab-pane fade in active">
            <div class="light_gray_bg gray_bg w-100 border-bottom">
                <div class="col-sm-6">
                    <div class="pr-0 pull-left">
						<div class="btn-group pr-10" role="group" aria-label="Basic example">
							<a href="{{URL::to('admin/inddeveloper/adddeveloper')}}" class="btn btn-secondary btn-middle btn_select"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;New User</a>
							<!--<button type="button" class="btn btn-secondary btn-middle btn-light">Edit</button>
							<button type="button" class="btn btn-secondary btn-middle btn-light">Delete</button>-->
						</div>
                    </div>
                    <div class="pr-10 pull-left d-flex">
						<form method="get" enctype="multipart/form-data">
							<div class="pr-10 pull-left">
								<input type="text" value="{{(!empty($_GET['keyword']))? $_GET['keyword'] : ''}}" name="keyword" placeholder="Search by Name" class="input_small border pull-left input_bigger" style="height: 35px;" />
								<button type="submit" class="btn color-gray go_btn pull-left btn-middle"><i class="fa fa-search" aria-hidden="true"></i></button>
							</div>
						</form>
						
                    </div>
                </div>
                <div class="pull-right text-right">
                   
                    <div class="pr-10 pull-left">
                        <div class="btn-group" role="group" aria-label="Basic example">
                            <!--<button type="button" class="btn btn-secondary btn_select btn-middle">Overview&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>-->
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
                           <?php $cols = \App\Models\Column_action::where('module_name', 'indian_developer')->get(); ?>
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
                    <table id="data-table" class="table table-striped table-hover dt-responsive table-bordered table_custome" cellspacing="0" width="100%">
                    <thead>
        	            <tr>
        	                <td><input type="checkbox" name="checkall" /></td>
							@if(col('96') == 1)
        	                <th>ID</th>
							@endif
        	                @if(col('97') == 1)
							<th class="remove_shoring">Picture</th>
        	                @endif
        	                @if(col('98') == 1)
							<th>Full Name</th>
							@endif
        	                @if(col('99') == 1)
        	                <th>Year established</th>
							@endif
        	                @if(col('100') == 1)
        	                <th>Country of Origin</th>
							@endif
        	                @if(col('101') == 1)
        	                <th>Chairman/CEO name</th>
							@endif
        	                @if(col('102') == 1)
        	                <th>Responsible Agent</th>
							@endif
        	                @if(col('103') == 1)
        	                <th>Phone</th>
							@endif
        	                @if(col('104') == 1)
        	                <th>E-mail</th>
							@endif
        	                @if(col('105') == 1)
        	                <th class="remove_shoring" style="width:155px;">Status</th>
							@endif
        	            </tr>
                    </thead>
                    @if(has_permission('user_read'))
                    <tbody>
                    @foreach($alldeveloper as $i => $developer)
                 	   <tr>
                 	    <td><input type="checkbox" name="checkall" /></td>
						
        	            @if(col('96') == 1)
                 	    <td class="text-center"><a href="{{ url('admin/inddeveloper/adddeveloper/'.Crypt::encryptString($developer->id)) }}">{{$developer->id}}</a></td>
						@endif
        	            @if(col('97') == 1)
                    	<td>
                    	    @if($developer->image)
                    	        <img src="{{ URL::asset('public/upload/developers/'.$developer->image.'.jpg') }}" width="80" alt="{{ $developer->name }}">
					        @else
					            <img src="{{ URL::asset('public/upload/no-image.png') }}" width="80" alt="{{ $developer->name }}">
					        @endif
        				</td>
						@endif
        	            @if(col('98') == 1)
                        <td>{{ $developer->name }}</td>
						@endif
        	            @if(col('99') == 1)
                        <td>{{ $developer->year_established }}</td>
						@endif
        	            @if(col('100') == 1)
                        <td>{{ $developer->country }}</td>
						@endif
        	            @if(col('101') == 1)
                        <td>{{ $developer->ceo_name }}</td>
						@endif
        	            @if(col('102') == 1)
                        <td>{{ $developer->responsible_agent }}</td>
						@endif
        	            @if(col('103') == 1)
                        <td>{{ $developer->mobile }}</td>
						@endif
        	            @if(col('104') == 1)
                        <td>{{ $developer->email}}</td>
						@endif
        	            @if(col('105') == 1)
                        <td class="text-center">
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <button type="button" onclick="change_status('<?= $developer->id ?>','0','developer')" class="btn {{($developer->status == 0) ? 'color-red': ''}} go_btn no_border color_while">CRM</button>
                                <button type="button" onclick="change_status('<?= $developer->id ?>','1','developer')" class="btn {{($developer->status == 1) ? 'color-green': ''}} go_btn no_border color_while">WEB</button>
        						@if(has_permission('user_delete'))
        							<a class="btn color-red go_btn no_border color_while del_confirm" href="{{ url('admin/inddeveloper/delete/'.Crypt::encryptString($developer->id)) }}"><i class="md md-delete"></i> Delete</a>
        						@endif
    						</div>
						</td>
						@endif
        	        
                    </tr>
                    @endforeach
                    </tbody>
                	@else
                    <tr>
                        <td align="center">
                           <em>Permission denide</em>
                       </td>
                    </tr>
                   @endif
				  <tfoot>
        		        <tr>
        		            <td colspan="3"> No. of  Developers : {{$allusers}}</td>
        		            <td colspan="8" class="text-right">
        		            	@include('admin.pagination', ['paginator' => $alldeveloper])
        		                 
        		            </td>
        		        </tr>
                	</tfoot>
                </table>
            </div>
        </div>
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
    $(document.body).on('click', '.tab-content .active .check_item' ,function(event){
        if($(this).prop("checked") == true){
            var item_url = $(this).attr('edit-url');
            var url = $(this).attr('url');
            $('.tab-content .active .edit_item').attr('href', item_url);
        }
    });
    $(document.body).on('click', '.tab-content .active .delete_item' ,function(event){
     if (confirm('Are you sure? You will not be able to recover this User.')){
        var d_item = [];
        $('.tab-content .active input[type=checkbox]:checked').each(function () {  
            if($(this).attr('class') != 'checkall'){
                var status = (this.checked ? $(this).val() : "");
                d_item.push(status);
            }
        });
        $.ajax({
           type:'POST',
           url:'{{ url('/')}}/admin/delete_item',
           data:{
                "pids" : d_item,
                "user_type" :'intdeveloper',
                "_token": "{!! csrf_token() !!}"
                },success:function(res) {
                   // alert(res);
                   location.reload();
                }
        });
     }
    });
    $(document).ready(function(){
        $("#filter_table_data").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#property_table tbody tr ").filter(function() {
              $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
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
                  //alert(res);
                  location.reload();
               }
            });
    }
</script>
@endsection