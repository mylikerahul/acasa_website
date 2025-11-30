@extends("admin.admin_app")
@section("content")
<style>
    .btn-group, .btn-group-vertical{width: max-content;}
    button.btn.color-gray.go_btn.pull-left.btn-serach {
    padding: 11px 16px 9px !important;
    margin-top: 3px !important;
}
    .input_bigger {
    margin-top: 3px !important;
    height: 36px !important;
}
	.ml-20{margin-left: 20px;}
	.mr-20{margin-right: 20px;}
}
	.dataTables_length{margin-top: 10px;}
    .status{
        background-color: gray !important;
    }
   .link a {
    color: white !important;
    text-decoration: none;
}
.ml-20{margin-left: 20px;}
.mr-20{margin-right: 20px;}
.dataTables_length{margin-top: 15px;}
    </style>
</div>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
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
	</ul>-->
	@endif
	<div class="page-header">
		{{-- @if(has_permission('user_create'))
		<div class="pull-right">
			<a href="{{URL::to('admin/users/adduser')}}" class="btn btn-primary">Add Agent <i class="fa fa-plus"></i></a>
		</div>
		@endif --}}
		<h2>Agents</h2>
	</div>
	@if(Session::has('flash_message'))
				    <div class="alert alert-success">
				    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
				        {{ Session::get('flash_message') }}
				    </div>
	@endif

<ul class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#active_users">Active users</a></li>
            {{-- <li><a data-toggle="tab" href="#inactive_users">Inactive users</a></li>
            <li><a data-toggle="tab" href="#surveys">Surveys</a></li>
            <li><a data-toggle="tab" href="#job_openings">Job Openings</a></li>
            <li><a data-toggle="tab" href="#my_profile">My profile</a></li>
            <li><a data-toggle="tab" href="#attendance_holidays">Attendance & Holidays</a></li> --}}
          </ul>
        </div>
    <div class="row">
        <div class="tab-content w-100 p-0 border">
        <div id="active_users" class="tab-pane fade in active">
            <div class="light_gray_bg gray_bg w-100 border-bottom">
                <div class="col-sm-6">
                    <div class="pr-0 pull-left">
                    <div class="btn-group pr-10" role="group" aria-label="Basic example">
                        <button type="button" class="btn btn-secondary btn-middle btn_select link"><a href="{{URL::to('admin/agents/addagent')}}"> <i class="fa fa-plus" aria-hidden="true"></i>&nbsp;New Agent  </a> </button>
                        {{-- <button type="button" class="btn btn-secondary btn-middle btn-light">Edit</button>
                        <button type="button" class="btn btn-secondary btn-middle btn-light">Delete</button> --}}
                    </div>
                    </div>
					<form method="get" enctype="multipart/form-data">
                    <div class="pr-10 pull-left">
                        <input type="text" value="{{(!empty($_GET['keyword']))? $_GET['keyword'] : ''}}" name="keyword" placeholder="Search by Project Name" class="input_small border pull-left input_bigger" style="height: 31px;" />
						<button type="submit" class="btn color-gray go_btn pull-left btn-middle" style="margin-top: 3px; padding: 8.5px 15px;"><i class="fa fa-search" aria-hidden="true"></i></button>
                    </div>
					</form>
                </div>
                <div class="pull-right text-right">
                    {{-- <div class="pr-10 pull-left">
                        <button class="no-btn bold" style="padding: 8px !important;">View</button>
                    </div> --}}
                    <div class="pr-10 pull-left">
                        <div class="btn-group" role="group" aria-label="Basic example">
                            {{-- <button type="button" class="btn btn-secondary btn_select btn-middle">Overview&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button> --}}
                            {{-- <button type="button" class="btn btn-secondary btn-middle" style="font-size: 19px;padding: 4px 10px;"><i class="fa fa-cogs" aria-hidden="true"></i>&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button> --}}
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
                                           <?php $cols = \App\Models\Column_action::where('module_name', 'agents')->get(); ?>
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
        	                <td class="text-center"><input type="checkbox" name="checkall" /></td>
        	                
                                @if(col('129') == 1)
                                <th>ID</th>
                                @endif
                                @if(col('134') == 1)
                                <th class="remove_shoring">Picture</th>
                                @endif 
                                @if(col('158') == 1)
                                <th>First Name</th>
                                @endif
                                @if(col('159') == 1)
                                <th>Last Name</th>
                                @endif

                                @if(col('131') == 1)
                                <th>Phone</th>
                                @endif
                                @if(col('132') == 1)
                                <th>E-mail</th>
                                @endif

                                @if(col('160') == 1)
                                <th>Orn Number</th>
                                @endif

                                @if(col('161') == 1)
                                <th>Languages</th>
                                @endif
                               
                                @if(col('135') == 1)
                                <th>Initials</th>
                                @endif
                                @if(col('136') == 1)
                                <th>Nationality</th>
                                @endif
                                @if(col('137') == 1)
                                <th>Birthday</th>
                                @endif
                                @if(col('138') == 1)
                                <th>Job Title</th>
                                @endif
                                @if(col('139') == 1)
                                <th>Manager</th>
                                @endif
                                @if(col('140') == 1)
                                <th>Fixed Salary
                                </th>
                                @endif
                                @if(col('133') == 1)
                                <th class="remove_shoring" style="width:155px;">Status</th>
                                @endif
        	                
        	                
        	            </tr>
                    </thead>
                    @if(has_permission('user_read'))
                    <tbody>
                    @foreach($allagent as $i => $users)
					<?php
						$name = (!empty($users->name))? explode(" ", $users->name) : '';
					?>
                 	   <tr>
                 	    <td class="text-center"><input type="checkbox" name="checkall" /></td>
                         @if(col('129') == 1)
                 	    <td class="text-center"><a href="{{ url('admin/agents/addagent/'.Crypt::encryptString($users->id)) }}">{{ $users->id }}</a></td>
                         @endif
                         @if(col('134') == 1)
                    	<td class="text-center">
                    	    @if($users->image_icon)
                    	        <img src="{{ URL::asset('upload/members/'.$users->image_icon.'-s.jpg') }}" width="80" alt="{{ $users->name }}">
					        @else
					            <img src="{{ URL::asset('public/upload/no-image.png') }}" width="80" alt="{{(!empty($users->name))? $users->name: ''  }}">
					        @endif
        				</td>
                        @endif
                        @if(col('158') == 1)
                        <td class="text-center">
                            {{ (!empty($name[0]))? $name[0] : '' }} {{ $users->first_name}}
                        </td>
                        @endif

                        @if(col('159') == 1)
                        <td class="text-center">
                            {{ (!empty($name[1]))? $name[1] : '' }} {{ $users->last_name}}
                        </td>
                        @endif
                        @if(col('131') == 1)
                        <td class="text-center">
                            {{ $users->mobile }}
                        </td>
                        @endif
        	            @if(col('132') == 1)
                        <td class="text-center">
                            {{ $users->email}}
                        </td>
                        @endif

                        @if(col('160') == 1)
                        <td class="text-center">
                            {{ $users->orn_number}}
                        </td>
                        @endif

                        @if(col('161') == 1)
                        <td class="text-center">
                            {{ $users->languages}}
                        </td>
                        @endif


                       
						@if(col('135') == 1)
                        <td>{{ $users->name }}</td>
						@endif
                        @if(col('136') == 1)
                        <td>{{$users->nationality}}</td>
						@endif
                     
					
                        @if(col('137') == 1)
                        <td>
                            --
                        </td>
                        @endif
                        @if(col('138') == 1)
                        <td>{{$users->department}}</td>
						@endif
                        @if(col('139') == 1)
                        <td>
                           --
                        </td>
                        @endif
                        @if(col('140') == 1)
                        <td>{{ $users->fixed_salary}}</td>
                        @endif
                        @if(col('133') == 1)
                        <td class="text-center">
							<div class="btn-group">
							@if(has_permission('user_update'))
								<a href="{{ url('admin/agents/addagent/'.Crypt::encryptString($users->id)) }}">
        							<svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 15.6662H16.5M12.75 1.9162C13.0815 1.58468 13.5312 1.39844 14 1.39844C14.2321 1.39844 14.462 1.44416 14.6765 1.533C14.891 1.62184 15.0858 1.75205 15.25 1.9162C15.4142 2.08036 15.5444 2.27523 15.6332 2.48971C15.722 2.70418 15.7678 2.93406 15.7678 3.1662C15.7678 3.39835 15.722 3.62822 15.6332 3.8427C15.5444 4.05718 15.4142 4.25205 15.25 4.4162L4.83333 14.8329L1.5 15.6662L2.33333 12.3329L12.75 1.9162Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        						</a>
							 @endif
							 @if(has_permission('testimonial_delete'))
								<a class="pl-20 del_confirm" href="{{  url('admin/agents/delete/'.Crypt::encryptString($users->id)) }}">
									<svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.49988 4.99984H3.16654M3.16654 4.99984H16.4999M3.16654 4.99984V16.6665C3.16654 17.1085 3.34214 17.5325 3.6547 17.845C3.96726 18.1576 4.39118 18.3332 4.83321 18.3332H13.1665C13.6086 18.3332 14.0325 18.1576 14.3451 17.845C14.6576 17.5325 14.8332 17.1085 14.8332 16.6665V4.99984H3.16654ZM5.66654 4.99984V3.33317C5.66654 2.89114 5.84214 2.46722 6.1547 2.15466C6.46726 1.8421 6.89118 1.6665 7.33321 1.6665H10.6665C11.1086 1.6665 11.5325 1.8421 11.8451 2.15466C12.1576 2.46722 12.3332 2.89114 12.3332 3.33317V4.99984M7.33321 9.1665V14.1665M10.6665 9.1665V14.1665" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>	</svg>
								</a>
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
                        <td colspan="3"> No. of  properties : {{$agents}}</td>
                        <td colspan="8" class="text-right">
                            @include('admin.pagination', ['paginator' => $allagent])
                             
                        </td>
                    </tr>
                </tfoot>
                </table>
            </div>
        </div>
        {{-- <div id="inactive_users" class="tab-pane p-10 fade">
        </div>
        <div id="surveys" class="tab-pane p-10 fade">
        </div>
        <div id="job_openings" class="tab-pane p-10 fade">
        </div>
        <div id="my_profile" class="tab-pane p-10 fade">
        </div>
        <div id="attendance_holidays" class="tab-pane p-10 fade">
        </div> --}}
    </div>
</div>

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