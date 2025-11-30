@extends("admin.admin_app")
@section("content")
<style>
.btn-middle{padding: 10px 15px 10px 15px; border-radius: 0px; background: #cccccc38; font-size: 12px; color: #000; border: 1px solid #ccc;}
	.dataTables_length{margin-top: -30px;}
</style>

<div id="main">
	<div class="page-header">
		<h2>Subscribers</h2>
	<div class="light_gray_bg gray_bg w-100 pb-20">
						<div class="pr-10 pull-right d-flex">
							<form method="get" enctype="multipart/form-data">
								<div class="pr-10 pull-left">
									<input type="text" value="{{(!empty($_GET['keyword']))? $_GET['keyword'] : ''}}" name="keyword" placeholder="Search by Email" class="input_small border pull-left input_bigger" style="height: 38px; padding: 10px; font-size: 14px;" />
									<button type="submit" class="btn color-gray go_btn pull-left btn-middle"><i class="fa fa-search" aria-hidden="true"></i></button>
								</div>
							</form>
						</div>			
					</div>
	</div>
					<div class="clearfix pt-20 pb-20" style="margin-bottom: 20px;"></div>
	@if(Session::has('flash_message'))
	    <div class="alert alert-success">
	    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span></button>
	        {{ Session::get('flash_message') }}
	    </div>
	@endif
     
<div class="panel panel-default panel-shadow">
    <div class="panel-body">
        @if(has_permission('user_read')) 
        <table class="table table-striped table-hover dt-responsive" cellspacing="0" width="100%">
            <thead>
	            <tr>
	                <th>#</th>
	                <th>Email</th>
	                <th>IP</th>
	                 
	                <th class="text-center width-100">Action</th>
	            </tr>
            </thead>

            <tbody>
            @foreach($subscriberlist as $i => $subscriber)
         	   <tr>
            	<td>{{$i+1}}</td>
                <td>{{ $subscriber->email }}</td>
                <td>{{ $subscriber->ip }}</td>
                <td class="text-center">
                    @if(has_permission('user_delete'))
                	<a href="{{ url('admin/subscriber/delete/'.Crypt::encryptString($subscriber->id)) }}" class="btn btn-default btn-rounded del_confirm"><i class="md md-delete"></i></a>
                    @endif
                </td>
                
            </tr>
           @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="8" class="text-center">
                        @include('admin.pagination', ['paginator' => $subscriberlist])
                         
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