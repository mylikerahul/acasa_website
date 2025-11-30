@extends("admin.admin_app")

@section("content")
<div id="main">
    @if(has_permission('control_read'))
    <ul class="list list-inline quick_links">
        <li><span><em>Quick Links - </em></span></li>
        <li class="{{classActivePath('transaction')}}"><a href="{{ URL::to('admin/website') }}"><i class="fa fa-users"></i>Website Control</a></li>
        <li class="{{classActivePath('blocks')}}"><a href="{{ URL::to('admin/blocks') }}"><i class="fa fa-sliders"></i>Website Blocks</a></li>
        <li class="{{classActivePath('slider')}}"><a href="{{ URL::to('admin/slider') }}"><i class="fa fa-sliders"></i>Home Slider</a></li>
        <li class="{{classActivePath('menulist')}}"><a href="{{ URL::to('admin/menulist') }}">Menu</a></li>
    </ul>
    @endif
	<div class="page-header">
		@if(has_permission('control_create'))
		<div class="pull-right">
			<a href="{{URL::to('admin/menu/addmenu')}}" class="btn btn-primary">Add Menu <i class="fa fa-plus"></i></a>
		</div>
		@endif
		<h2>Menu</h2>
	</div>
	@if(Session::has('flash_message'))
				    <div class="alert alert-success">
				    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
				        {{ Session::get('flash_message') }}
				    </div>
	@endif

<div class="panel panel-default panel-shadow">
    <div class="panel-body table-responsive">
        @if(has_permission('control_read')) 
        <table class="table table-striped table-hover dt-responsive" cellspacing="0" width="100%">
            <thead>
	            <tr>
	               <th class="text-center" style="width:20px;">#<!--<input type="checkbox" name="checkall" id="checkall" value="checkall" />--></th>
	                <th class="text-left">Menu Name</th>
	                <th class="text-left">Country for</th>
	                <th class="text-center width-100">Status</th>
	                <th class="text-center width-100">Order</th>
	                <th class="text-center" style="width:200px;">Action</th>
	            </tr>
            </thead>

            <tbody>
            @foreach($allusers as $i => $users)
         	   <tr>
                <td class="text-center">{{$i+1}}<!--<input type="checkbox" name="check_item" value="{{ $users->id }}" />--></td>
                <td class="text-left">{{ $users->name }}</td>
                <td>{{$users->for_country}}</td>
                <td class="text-center">
                        @if($users->status==1)
                            <span class="icon-circle bg-green">
                                <i class="md md-check"></i>
                            </span>
                        @else
                            <span class="icon-circle bg-orange">
                                <i class="md md-close"></i>
                            </span>
                        @endif
                </td>
				<td class="text-center"><input style="width:50px;" type="number" name="order_no" value="" /></td>
                <td class="text-center">
                    @if(has_permission('control_update'))
					<a class="btn btn-info" href="{{ url('admin/menu/addmenu/'.Crypt::encryptString($users->id)) }}"><i class="md md-edit"></i></a>
					@if($users->status==1)            
					<a class="btn btn-danger" href="{{ url('admin/menu/status/'.Crypt::encryptString($users->id)) }}"><i class="md md-close"></i></a>
					@else
					<a class="btn btn-primary" href="{{ url('admin/menu/status/'.Crypt::encryptString($users->id)) }}"><i class="md md-check"></i></a>
					@endif
					@endif
					@if(has_permission('control_delete'))
					<a class="btn btn-danger" href="{{ url('admin/menu/delete/'.Crypt::encryptString($users->id)) }}" onclick="return confirm('Are you sure? You want to delete menu.')"><i class="md md-delete"></i></a>
					@endif
				</td>
                
            </tr>
           @endforeach
             
            </tbody>
            <tfoot>
		        <tr>
		            <td colspan="8" class="text-center">
		            	@include('admin.pagination', ['paginator' => $allusers])
		                 
		            </td>
		        </tr>
        	</tfoot>
        </table>
        @else
        <table class="table table-striped table-hover dt-responsive" cellspacing="0" width="100%">
            <tr>
                <td align="center">
                   <em>Permission denide</em>
               </td>
            </tr>
        </table>
        @endif
    </div>
    <div class="clearfix"></div>
</div>

</div>



@endsection