@extends("admin.admin_app")
@section("content")

<style>
.btn-middle{padding: 10px 15px 10px 15px; border-radius: 0px; background: #cccccc38; font-size: 12px; color: #000; border: 1px solid #ccc;}
	.dataTables_length{margin-top: -30px;}
</style>
<div id="main">
    
    @if(has_permission('content_read'))
        <ul class="list list-inline quick_links">
        <li><span><em>Quick Links - </em></span></li>
			 <li class="{{classActivePath('category')}}"><a href="{{ URL::to('admin/category') }}">Blog Category</a></li> 
             <li class="{{classActivePath('blog')}}"><a href="{{ URL::to('admin/blog') }}">Blog</a></li>
		</ul>
	@endif
	<div class="page-header">
		@if(has_permission('content_create'))
		<div class="pull-right">
		@if(iupcheck('add_new', 'Contents') == 1)
			<a href="{{URL::to('admin/blogs/addblog')}}" class="btn btn-primary">Add Blog <i class="fa fa-plus"></i></a>
		@endif
		</div>
		@endif
		<h2>Blogs</h2>
	</div>
	@if(Session::has('flash_message'))
				    <div class="alert alert-success">
				    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
				        {{ Session::get('flash_message') }}
				    </div>
	@endif
     
<div class="panel panel-default panel-shadow">
    <div class="panel-body">
	<div class="light_gray_bg gray_bg w-100">
						<div class="pr-10 pull-right d-flex">
							<form method="get" enctype="multipart/form-data">
								<div class="pr-10 pull-left">
									<input type="text" value="{{(!empty($_GET['keyword']))? $_GET['keyword'] : ''}}" name="keyword" placeholder="Search by Name" class="input_small border pull-left input_bigger" style="height: 38px; padding: 10px; font-size: 14px;" />
									<button type="submit" class="btn color-gray go_btn pull-left btn-middle"><i class="fa fa-search" aria-hidden="true"></i></button>
								</div>
							</form>
						</div>			
					</div>
					<div class="clearfix pt-20 pb-20"></div>
        <table id="data-table" class="table table-striped table-hover dt-responsive table-bordered table_custome" cellspacing="0" width="100%">
            <thead>
	            <tr>
	                <th>Image</th>
	                <th>Title</th>  
					<th> Status </th>              
	                <th class="text-center width-100">Action</th>
	            </tr>
            </thead>

            <tbody>
            @if(has_permission('content_read'))
            @foreach($allblogs as $i => $blogs)
         	   <tr>
            	<td> @if($blogs->imageurl)
                        <img src="{{ URL::asset('/public/upload/blogs/'.$blogs->imageurl.'.webp') }}" width="80" alt="">
					@endif</td>
                <td>
				@if(iupcheck('view', 'contents') == 1)
					<a href="{{url('blogs/'.($blogs->slug)) }}" target="_blank">{{ $blogs->title}}</a>
				@else
					{{ $blogs->title}}
				@endif
				</td>
				<td>
                                        @if(has_permission('location_update'))
                                            @if($blogs->status=='1')
                                                    <button onclick="change_status('<?= $blogs->id ?>','0','blog')" class="label label-success">Publish</button>
                                            @else
                                                    <button onclick="change_status('<?= $blogs->id ?>','1','blog')" class="label label-danger">Not Publish</button>
                                            @endif
                                        @endif
                                        </td>
                <td class="text-center">
                    <ul class="list list-inline">
					@if(iupcheck('update', 'contents') == 1)
                        @if(has_permission('content_update'))
                        <li><a class="btn btn-info" href="{{ url('admin/blogs/addblog/'.Crypt::encryptString($blogs->id)) }}"><i class="md md-edit"></i></a></li>
                        @endif
                    @endif
					@if(iupcheck('remove', 'contents') == 1)
                        @if(has_permission('content_delete'))
					    <li><a class="btn btn-danger del_confirm" href="{{ url('admin/blogs/delete/'.Crypt::encryptString($blogs->id)) }}"><i class="md md-delete"></i></a></li>
					    @endif
					@endif
                    </ul>
                
            </td>
                
            </tr>
           @endforeach
            @else
           <td colspan="4" align="center">
               <em>Permission denide</em>
           </td>
                
            </tr>
            @endif 
            </tbody>
			<tfoot>
				<tr>
					<td colspan="1"> No. of  properties : {{$b_count}}</td>
					<td colspan="3" class="text-right">
						@include('admin.pagination', ['paginator' => $allblogs])
						 
					</td>
				</tr>
			</tfoot>
        </table>
    </div>
    <div class="clearfix"></div>
</div>

</div>



@endsection
@push('scripts')
<script>
    function change_status(pid, status,type){
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/change-Status',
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
@endpush