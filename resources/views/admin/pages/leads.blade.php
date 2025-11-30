@extends("admin.admin_app")

@section("content")
<style>
    .btn-group, .btn-group-vertical{width: max-content;}
    .btn-middle {padding: 8px 15px 8px 15px !important;}
    .input_bigger {margin-top: 0px !important; height: 35px !important;}
	.ml-20{margin-left: 20px;}
	.mr-20{margin-right: 20px;}
	.dataTables_length{margin-top: 10px;}
    .status{
        background-color: gray !important;
    }
    </style>
</div>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">

<div id="main">
    <div class="container-fluid">
		<div class="page-header">
			@if(has_permission('user_create'))
			<div class="pull-right">
		{{-- <a href="{{URL::to('admin/leads/addlead')}}" class="btn btn-primary">Add Leads <i class="fa fa-plus"></i></a> --}}
				
			</div>
			@endif
			<h2>Leads</h2>
		</div>
		@if(Session::has('flash_message'))
				    <div class="alert alert-success">
				    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
				        {{ Session::get('flash_message') }}
				    </div>
	@endif
	</div>

	<div class="row">
        <div class="tab-content w-100 p-0 border">
        <div id="active_users" class="tab-pane fade in active">
            <div class="light_gray_bg gray_bg w-100 border-bottom">
                <div class="col-sm-6">
                    <div class="pr-0 pull-left">
                    <div class="btn-group pr-10" role="group" aria-label="Basic example">
					<a href="{{URL::to('admin/leads/addlead')}}"> <button type="button" class="btn btn-secondary btn-middle btn_select"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;New leads</button> </a>
                        {{-- <button type="button" class="btn btn-secondary btn-middle btn-light">Edit</button>
                        <button type="button" class="btn btn-secondary btn-middle btn-light">Delete</button> --}}
                    </div>
                    </div>
					<form method="get" enctype="multipart/form-data">
                    <div class="pr-10 pull-left">
                        <input type="text" placeholder="Search by name" class="input_small border pull-left input_bigger" />
						<button type="submit" class="btn color-gray go_btn pull-left btn-middle"><i class="fa fa-search" aria-hidden="true"></i></button>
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
                                           <?php $cols = \App\Models\Column_action::where('module_name', 'leads')->get(); ?>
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

						@if(col('157') == 1)
                                <th>Id</th>
                                @endif

								<!--@if(col('151') == 1)
                                <th>Property_Type</th>
                                @endif-->

								@if(col('152') == 1)
                                <th>Name</th>
                                @endif

								@if(col('153') == 1)
                                <th>Email</th>
                                @endif

								@if(col('154') == 1)
                                <th>Phone</th>
                                @endif
	
								@if(col('155') == 1)
                                <th>Message</th>
                                @endif
								@if(col('156') == 1)
                                <th class="remove_shoring" style="width:155px;">Status</th>
                                @endif

							</tr>
						</thead>
						@if(has_permission('transaction_read'))
						<tbody>
						@foreach($leads as $i => $leadlist)
						<tr>
							<td class="text-center"><input type="checkbox" name="checkall" /></td>
							@if(col('157') == 1)
							<td><a href="{{ url('admin/leads/addlead/'.Crypt::encryptString($leadlist->id)) }}">{{ $leadlist->id }}</a></td>
							@endif
							<!--@if(col('151') == 1)
							<td class="text-center" >
								{{ $leadlist->property_id}}
							</td>
							@endif-->

							@if(col('152') == 1)
							<td>
								{{ $leadlist->name}}
								
							</td>
							@endif

							@if(col('153') == 1)
							<td>
								{{ $leadlist->email}}
								
							</td>
							@endif

							@if(col('154') == 1)
							<td>
								{{ $leadlist->phone}}
								
							</td>
							@endif

							@if(col('155') == 1)
							<td>
								<a class="link btn btn-secondary btn_select btn-middle" href="{{ url('admin/leads/addlead/'.Crypt::encryptString($leadlist->id)) }}">View Chat</a>
							</td>
							@endif

							@if(col('156') == 1)
							<td>
							<a class="del_confirm" href="{{ url('admin/leads/delete/'.Crypt::encryptString($leadlist->id)) }}"><i class="md md-delete" style="color:red"></i></a>
							<!--
								<div class="btn-group" role="group" aria-label="Basic example">
									
                                    <button type="button" class="btn btn-default-dark dropdown-toggle status" data-toggle="dropdown" aria-expanded="false">
                                        Status <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-right" role="menu"> 
                                    @if(has_permission('content_update'))
                                        <li><a href="{{ url('admin/leads/addlead/'.Crypt::encryptString($leadlist->id)) }}"><i class="md md-edit"></i> Edit </a></li>
                                    @endif

                                    @if(has_permission('testimonial_delete'))
                                        <li><a href="{{ url('admin/leads/delete/'.Crypt::encryptString($leadlist->id)) }}"><i class="md md-delete"></i> Delete</a></li>
                                    @endif
                                    </ul>
								</div>-->
							   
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
                        <td colspan="3"> No. of  properties : {{$types}}</td>
                        <td colspan="8" class="text-right">
                            @include('admin.pagination', ['paginator' => $leads])
                             
                        </td>
                    </tr>

                    
                </tfoot>
                </table>
            </div>
        </div>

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