@extends("admin.admin_app")
@section("content")
</div>
<script src="https://cdn.datatables.net/1.10.13/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<style>
.dataTables_info, .paging_simple_numbers{display:none;}
table.dataTable thead .sorting_asc:after{display: none;}
table.dataTable thead .sorting:after{display: none;}
table.dataTable thead .sorting_desc:after{display: none;}
.green-btn{background: #ECFDF3; padding: 2px 8px; font-weight: 400; font-size: 12px; color: #027A48; line-height: 18px;border-radius: 16px; border: 0px; margin-right: 4px;}
.blue-btn{background: #EFF8FF; padding: 2px 8px; font-weight: 400; color: #175CD3; font-size: 12px; line-height: 18px;border-radius: 16px; border: 0px; margin-left: 4px;}
.bg-none{background: none;}
.dataTables_length{display: none !important;}
.pb4{padding-bottom: 4px;}
.p-8-18{padding: 8px 18px !important;}
table.dataTable thead > tr > th{padding-left: 12px;}
table.table-bordered tbody th, table.table-bordered tbody td{border-right: 0px;}
.form-check-input{width: 16px; height: 16px;}
</style>
<div id="main">
    <div class="container-fluid">
        @if(has_permission('user_read'))
        <!--<ul class="list list-inline quick_links">
            <li><span><em>Quick Links - </em></span></li>
            <li class="{{classActivePath('agents')}}"><a href="{{ URL::to('admin/agents') }}">Agent</a></li>
            <li class="{{classActivePath('partners')}}"><a href="{{ URL::to('admin/partners') }}"><i class="fa fa-bookmark-o"></i>Partners</a></li>
            <li class="{{classActivePath('subscriber')}}"><a href="{{ URL::to('admin/subscriber') }}"><i class="md md-email"></i>Subscribers</a></li>
            <li class="{{classActivePath('inddeveloper')}}"><a href="{{ URL::to('admin/inddeveloper') }}">India Developer</a></li> 
            <li class="{{classActivePath('admin/intdeveloper')}}"><a href="{{ URL::to('admin/intdeveloper') }}">International Developer</a></li>
    	</ul> -->
    	@endif
    	@if(Session::has('flash_message'))
    				    <div class="alert alert-success">
    				    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span></button>
    				        {{ Session::get('flash_message') }}
    				    </div>
    	@endif
      <!--<ul class="nav nav-tabs">
        <li class="active"><a data-toggle="tab" href="#active_users">Active users</a></li>
        <li><a data-toggle="tab" href="#inactive_users">Inactive users</a></li>
        <li><a data-toggle="tab" href="#surveys">Surveys</a></li>
        <li><a data-toggle="tab" href="#job_openings">Job Openings</a></li>
        <li><a data-toggle="tab" href="#my_profile">My profile</a></li>
        <li><a data-toggle="tab" href="#attendance_holidays">Attendance & Holidays</a></li>
      </ul>-->
    </div>
<div class="pl-24 pr-24">
<div class="row">
    <div class="tab-content w-100 p-0">
        <div id="active_users" class="tab-pane fade in active">
            <div class="light_gray_bg gray_bg w-100 pt-16 pb4" style="background: #f4f4f4;">
                <!--<div class="col-sm-6 pl-0">
                    <div class="pr-10 pull-left">
                    <div class=" pr-10" role="group" aria-label="Basic example">
                        <a href="{{URL::to('admin/users/adduser')}}" class="btn btn-medium bg-green block"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;New User</a>
                        <!--<a href="#" target="_blank" class="btn btn-secondary btn-light edit_item">Edit</a>
                        <a href="javascript:void(0)" class="btn btn-secondary btn-light delete_item"><i class="md md-delete"></i> Delete</a>-->
                    <!--</div>
					<div class="btn-group block pull-left">
					<button type="button" class="btn btn-white dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
							<span class="svg-icon">
								<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M1.5 6.5H16.5M6.5 16.5V6.5M3.16667 1.5H14.8333C15.7538 1.5 16.5 2.24619 16.5 3.16667V14.8333C16.5 15.7538 15.7538 16.5 14.8333 16.5H3.16667C2.24619 16.5 1.5 15.7538 1.5 14.8333V3.16667C1.5 2.24619 2.24619 1.5 3.16667 1.5Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</span>
					</button>
					<ul class="dropdown-menu dropdown-menu-end dropdown-menu-lg-start">
						<li><button class="dropdown-item" type="button">Action</button></li>
						<li><button class="dropdown-item" type="button">Another action</button></li>
						<li><button class="dropdown-item" type="button">Something else here</button></li>
					</ul>
				</div>
                    </div>
                    <!--<div class="pr-10 pull-left">
                        <input type="text" placeholder="Search by name or job title" class="input_small border pull-left input_bigger" />
                    </div>-->
                <!--</div>-->
				<div class="col-sm-5 p-0">
				<div class="pr-10 pull-left block">
					<!--<a href="{{url('/')}}/admin/contact/add" class="btn btn-medium bg-green block"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;New contact</a>-->
					@if(iupcheck('add_new', 'users') == 1)
					<a href="{{url('/')}}/admin/users/adduser" class="btn btn-medium bg-green block p-8-18"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp; New User</a>
					@endif
				</div>
				<div class="btn-group block pull-left">
					<button href="javascript:void(0)" type="button" class="btn btn-white dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
							<span class="svg-icon">
								<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M1.5 6.5H16.5M6.5 16.5V6.5M3.16667 1.5H14.8333C15.7538 1.5 16.5 2.24619 16.5 3.16667V14.8333C16.5 15.7538 15.7538 16.5 14.8333 16.5H3.16667C2.24619 16.5 1.5 15.7538 1.5 14.8333V3.16667C1.5 2.24619 2.24619 1.5 3.16667 1.5Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</span>
					</button>
					<ul class="dropdown-menu dropdown-menu-end dropdown-menu-lg-start bor-8" style="min-width: 500px; border: 1px solid #D0D5DD; padding: 16px; margin-top: 4px;">
					{!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!}
                    {{ csrf_field() }}
					<div class="col-sm-12 p-0 text-left">
                           <?php $cols = \App\Models\Column_action::where('module_name', 'users')->get(); ?>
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
							<button type="submit" name="show_hide_column" style="float: right;" class="btn btn-primary"> Save </button>
					
					</form>
					</ul>
                        <div class="clearfix"></div>
				</div>

			</div>
			<div class="col-sm-7 pr-0">
				<form method="get" enctype="multipart/form-data">
				<div class="pull-right relative">
					<span class="search-icon"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.5 16.5L12.875 12.875M14.8333 8.16667C14.8333 11.8486 11.8486 14.8333 8.16667 14.8333C4.48477 14.8333 1.5 11.8486 1.5 8.16667C1.5 4.48477 4.48477 1.5 8.16667 1.5C11.8486 1.5 14.8333 4.48477 14.8333 8.16667Z" stroke="#98A2B3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
					<input type="text" value="{{(!empty($_GET['keyword']))? $_GET['keyword'] : ''}}" name="keyword" 
					placeholder="Search Contact" class="search_input" />
				</div>
				</form>
			</div>
                <!--<div class="pull-right text-right">
                    <div class="pr-10 pull-left">
                        <button class="no-btn bold" style="padding: 8px !important;">View</button>
                    </div>
                    <div class="pr-10 pull-left">
                        <div class="btn-group" role="group" aria-label="Basic example">
                            <button type="button" class="btn btn-secondary btn_select btn-middle">Overview&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                            <button type="button" class="btn btn-secondary btn-middle" style="font-size: 19px; padding: 4px 10px;"><i class="fa fa-cogs" aria-hidden="true"></i>&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>
                        </div>
                    </div>
                </div>-->
				
            </div>
			<form method="post" id="pagelimit" enctype="multipart/form-data">
			 {!! csrf_field() !!}
			<div class="fs-13 c-1d pl-15" style="background: #f4f4f4;">
			<span class="list-inline-item">Show</span>
			<div class="btn-group list-inline-item">
				<button type="button" class="btn btn-trans dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
						<span class="svg-icon fs-13 c-1d">{{(!empty($_POST['p_limit']))? $_POST['p_limit'] : '10'}}
							<svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path fill-rule="evenodd" clip-rule="evenodd" d="M12.8288 5.57506L7.3096 11.1481C7.14806 11.3097 6.87883 11.3097 6.71729 11.1481L1.19806 5.57506C1.03652 5.41352 1.03652 5.14429 1.19806 4.98275L1.79037 4.39044C1.9519 4.2289 2.22114 4.2289 2.38267 4.39044L6.71729 8.7789C6.87883 8.94044 7.14806 8.94044 7.3096 8.7789L11.6442 4.41736C11.8057 4.25583 12.075 4.25583 12.2365 4.41736L12.8288 5.00967C12.9634 5.17121 12.9634 5.41352 12.8288 5.57506Z" fill="#667085"/>
							</svg>
						</span>
				</button>
				<ul class="dropdown-menu show_entry">
					<li class="dropdown-item fs-13 c-1d" for="100"><input type="radio" value="100" id="100" class="pagelimit"><label class="pl-8" for="100">100</label></li>
					<li class="dropdown-item fs-13 c-1d" for="200"><input type="radio" value="200" id="200" class="pagelimit"><label class="pl-8" for="200">200</label></li>
					<li class="dropdown-item fs-13 c-1d" for="500"><input type="radio" value="500" id="500" class="pagelimit"><label class="pl-8" for="500">500</label></li>
					<li class="dropdown-item fs-13 c-1d" for="1000"><input type="radio" value="1000" id="1000" class="pagelimit"><label class="pl-8" for="1000">1000</label></li>
				</ul>
			</div>
			<span class="list-inline-item">entries</span>
		</div>
		<input type="hidden" id="p_limit" name="p_limit" />
		</form>
            <div class="w-100 light_gray_bg" style="padding: 0px 15px 15px 15px; overflow-x: auto;">
                @if(has_permission('user_read'))
                    <table class="table table-striped table-hover dt-responsive table-bordered table_custome" cellspacing="0" width="100%">
                    <thead>
        	            <tr>
							@if(col('117') == 1)
        	                <th style="padding-left: 12px;"><input type="checkbox" style="margin-right: 8px !important;" class="checkall form-check-input" name="checkall" /> Name <span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.00004 1.33325V10.6666M6.00004 10.6666L10.6667 5.99992M6.00004 10.6666L1.33337 5.99992" stroke="#667085" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/></svg></span></th>
        	                @endif
							@if(col('116') == 1)
							<th>ID</th>
							@endif
							@if(col('120') == 1)
							@endif
							@if(col('118') == 1)
        	                <th>Initials</th>
							@endif
							@if(col('119') == 1)
        	                <th>Nationality</th>
							@endif
							@if(col('121') == 1)
        	                <th>Birthday</th>
							@endif
							@if(col('122') == 1)
        	                <th>Job Title</th>
							@endif
							@if(col('123') == 1)
        	                <!--<th>Manager</th>-->
							@endif
							@if(col('124') == 1)
        	                <th>Phone</th>
							@endif
							@if(col('125') == 1)
        	                <th>E-mail</th>
							@endif
							@if(col('126') == 1)
        	                <th>Fixed salary</th>
							@endif
							@if(col('127') == 1)
        	                <th>Status</th>
							@endif
							@if(col('173') == 1)
        	                <th>Change-Status</th>
							@endif
							@if(col('128') == 1)
        	                <th class="text-end">Actions</th>
							@endif
        	            </tr>
                    </thead>
        
                    <tbody>
                    @foreach($allusers as $i => $users)
                 	   <tr>
						@if(col('117') == 1)
                 	    <td><input style="margin-right: 8px !important;" type="checkbox" url="{{ url('admin/users/adduser/'.Crypt::encryptString($users->id)) }}" edit-url="{{ url('admin/users/adduser/'.Crypt::encryptString($users->id)) }}" class="check_item form-check-input" name="check_item" value="{{$users->id}}" />
						 @if(!empty($users->image_icon))
							  @if(file_exists(public_path('upload/members/'.$users->image_icon.'-s.jpg')))
        						 <img class=" img-circle" src="{{ URL::asset('public/upload/members/'.$users->image_icon.'-s.jpg') }}" width="28px" style="margin-right: 8px;" alt="person">
        					@endif
        				@endif
						@if(iupcheck('view', 'users') == 1)
							<a target="_blank" class="link" style="color: #448aff;" href="@if(!empty($users->email)){{url('/user/'.$users->email)}}@else#@endif">{{ $users->name }}</a></td>
						@else
							{{ $users->name }}
						@endif
						</td>
						@endif
						@if(col('116') == 1)
                 	    <td>
						@if(iupcheck('update', 'users') == 1)
							<a href="{{ url('admin/users/adduser/'.Crypt::encryptString($users->id)) }}">{{$users->id}}</a>
						@else
							{{$users->id}}
						@endif
						</td>
						@endif

						@if(col('120') == 1)
                    	{{-- <td></td> --}}
						@endif
						@if(col('118') == 1)
                        <td>{{ $users->full_name }}</td>
						@endif
						@if(col('119') == 1)
                        <td>{{$users->nationality}}</td>
						@endif
						@if(col('121') == 1)
                        <td>{{$users->dob}}</td>
						@endif
						@if(col('122') == 1)
                        <td>{{$users->department}}</td>
						@endif
						@if(col('123') == 1)
                        <!--<td align="center">--</td>-->
						@endif
						@if(col('124') == 1)
                        <td>{{ $users->phone}}</td>
						@endif
						@if(col('125') == 1)
                        <td>{{ $users->email}}</td>
						@endif
						@if(col('126') == 1)
                        <td>{{ $users->fixed_salary}}</td>
                        @endif
						@if(col('127') == 1)
                        <td class="text-center">
                            <div class="btn-group" role="group" aria-label="Basic example">
							@if(has_permission('user_update'))
								<a class="green-btn link " href="{{ url('admin/users/adduser/'.Crypt::encryptString($users->id)) }}">CRM</a>
							@endif
								<a target="_blank" class="blue-btn link" href="@if(!empty($users->email)){{url('/user/'.$users->email)}}@else#@endif">WEB</a>
                            </div>                        
						</td>

						@endif
						@if(col('173') == 1)
							<td class="text-center">
							@if(has_permission('location_update'))
								@if($users->status=='1')
									<button onclick="change_status('<?= $users->id ?>','0','user')" class="label label-success green-btn">Publish</button>
								@else
									<button style="background-color:#ff000052;color:#fff;" onclick="change_status('<?= $users->id ?>','1','user')" class="label label-danger green-btn">Not Publish</button>
								@endif
							@endif
							</td>
						@endif
						@if(col('128') == 1)
                        <td class="text-center">
							<div class="btn-group">
							@if(iupcheck('update', 'users') == 1)
								@if(has_permission('user_update'))
									<a href="{{ url('admin/users/adduser/'.Crypt::encryptString($users->id)) }}">
										<svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 15.6662H16.5M12.75 1.9162C13.0815 1.58468 13.5312 1.39844 14 1.39844C14.2321 1.39844 14.462 1.44416 14.6765 1.533C14.891 1.62184 15.0858 1.75205 15.25 1.9162C15.4142 2.08036 15.5444 2.27523 15.6332 2.48971C15.722 2.70418 15.7678 2.93406 15.7678 3.1662C15.7678 3.39835 15.722 3.62822 15.6332 3.8427C15.5444 4.05718 15.4142 4.25205 15.25 4.4162L4.83333 14.8329L1.5 15.6662L2.33333 12.3329L12.75 1.9162Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									</a>
								@endif
							@endif
							@if(iupcheck('remove', 'users') == 1)
								@if(has_permission('user_delete'))
								<a class="del_confirm" style="margin-left:10px;" href="{{ url('admin/users/delete/'.Crypt::encryptString($users->id)) }}">
									<svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.49988 4.99984H3.16654M3.16654 4.99984H16.4999M3.16654 4.99984V16.6665C3.16654 17.1085 3.34214 17.5325 3.6547 17.845C3.96726 18.1576 4.39118 18.3332 4.83321 18.3332H13.1665C13.6086 18.3332 14.0325 18.1576 14.3451 17.845C14.6576 17.5325 14.8332 17.1085 14.8332 16.6665V4.99984H3.16654ZM5.66654 4.99984V3.33317C5.66654 2.89114 5.84214 2.46722 6.1547 2.15466C6.46726 1.8421 6.89118 1.6665 7.33321 1.6665H10.6665C11.1086 1.6665 11.5325 1.8421 11.8451 2.15466C12.1576 2.46722 12.3332 2.89114 12.3332 3.33317V4.99984M7.33321 9.1665V14.1665M10.6665 9.1665V14.1665" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>	</svg>
								</a>
								@endif
        					@endif
        					</div> 
						</td>
						@endif
                        
                    </tr>
                   @endforeach
                    </tbody>
                     <tfoot>
				<tr>
					<td colspan="3" style="border-right: 0px; border-left: 0px; border-bottom: 0px;">Total No. of Users: <span class="fw-600">{{ count($allusers)  }}</span></td>
					<td valign="right" align="right" colspan="9">
						<div class="pull-right">
							@if(!empty($allusers)) 
								@include('admin.pagination', ['paginator' => $allusers]) 
							@endif
						</div>
					</td>
				</tr>
			</tfoot>
                </table>
                @else
                @endif
               
				
			</div>
        </div>
        <div id="inactive_users" class="tab-pane p-10 fade">
        </div>
        <div id="surveys" class="tab-pane p-10 fade">
        </div>
        <div id="job_openings" class="tab-pane p-10 fade">
        </div>
        <div id="my_profile" class="tab-pane p-10 fade">
        </div>
        <div id="attendance_holidays" class="tab-pane p-10 fade">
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
        $('.tab-content .active .share_item').attr('href', 'https://www.facebook.com/sharer/sharer.php?u='+ url);
        
    }
});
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
       url:'{{ url('/')}}/admin/delete_item',
       data:{
            "pids" : d_item,
            "user_type" :'user',
            "_token": "{!! csrf_token() !!}"
            },success:function(res) {
                //alert(res);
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
	$('.pagelimit').on('click', function(){
		$('#p_limit').val($(this).attr('id'));
		$('#pagelimit').submit();
	});
});
$('.table').DataTable();


function change_status(pid, status,type){
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/changes-Status',
               data:{
                   "pid" : pid,
                   "status" : status,
                   "type"   : type,
                   "_token": "{!! csrf_token() !!}"
                   },
               beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                },
               success:function(res) {
                  console.log(res);
                  if(res==1){
                      //alert('Successfully Updated');
                  }else{
                      //alert('Failed !!! Please try again');
                  }
                  location.reload();
					$("#loading_overlay").css("display", "none");
               }
            });
    }
</script>
@endsection