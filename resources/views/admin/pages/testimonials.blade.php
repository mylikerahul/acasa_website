@extends("admin.admin_app")
@section("content")
<style>
.btn-middle{padding: 10px 15px 10px 15px; border-radius: 0px; background: #cccccc38; font-size: 12px; color: #000; border: 1px solid #ccc;}
	.dataTables_length{margin-top: -30px;}
</style>
<div id="main">
    @if(has_permission('testimonial_read'))
        <ul class="list list-inline quick_links">
        <li><span><em>Quick Links - </em></span></li>
        <li class="{{classActivePath('addtestimonial')}}"><a href="{{ URL::to('admin/testimonials/addtestimonial') }}">Add Testimonials</a></li>
		</ul>
	@endif
	<div class="page-header">
		@if(has_permission('testimonial_create'))
		<div class="pull-right">
			<a href="{{URL::to('admin/testimonials/addtestimonial')}}" class="btn btn-primary">Add Testimonial <i class="fa fa-plus"></i></a>
		</div>
		@endif
		<h2>Testimonials</h2>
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
         @if(has_permission('testimonial_read'))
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
        <table id="data-table" class="table table-striped table-hover dt-responsive" cellspacing="0" width="100%">
            <thead>
	            <tr>
	                <th>Image</th>
	                <th>Name</th>
	                 <th>Designation</th>
	                 <th>Testimonial</th>
	                <th class="text-center width-100">Action</th>
	            </tr>
            </thead>

            <tbody>
            @foreach($alltestimonials as $i => $testimonial)
         	   <tr>
            	<td> @if($testimonial->t_user_image)
                                 
									<img src="{{ URL::asset('public/upload/testimonial/'.$testimonial->t_user_image.'.jpg') }}" width="80" alt="">
					@endif</td>
                <td>{{ $testimonial->name }}</td>
                <td>{{ $testimonial->designation }}</td>
                <td>{{ $testimonial->testimonial }}</td>
                <td class="text-center">
                    
                <div class="btn-group">
								<button type="button" class="btn btn-default-dark dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
									Actions <span class="caret"></span>
								</button>
								<ul class="dropdown-menu dropdown-menu-right" role="menu"> 
								@if(has_permission('testimonial_update'))
									<li><a href="{{ url('admin/testimonials/addtestimonial/'.Crypt::encryptString($testimonial->id)) }}"><i class="md md-edit"></i> Edit </a></li>
								@endif
								@if(has_permission('testimonial_delete'))
									<li><a href="{{ url('admin/testimonials/delete/'.Crypt::encryptString($testimonial->id)) }}"><i class="md md-delete"></i> Delete</a></li>
								@endif
								</ul>
							</div> 
                
            </td>
                
            </tr>
           @endforeach
		   <tfoot>
        		        <tr>
        		            <td colspan="3"> No. of  properties : {{$testimonials}}</td>
        		            <td colspan="8" class="text-right">
        		            	@include('admin.pagination', ['paginator' => $alltestimonials])
        		                 
        		            </td>
        		        </tr>
                	</tfoot>
            </tbody>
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