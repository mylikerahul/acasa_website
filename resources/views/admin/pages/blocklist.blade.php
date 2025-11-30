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
			<a href="{{URL::to('admin/blocks/addblock')}}" class="btn btn-primary">Add Page <i class="fa fa-plus"></i></a>
		</div>
		@endif
		<h2>Pages</h2>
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
         @if(has_permission('control_read'))
        <table id="data-table" class="table table-striped table-hover dt-responsive" cellspacing="0" width="100%">
            <thead>
	            <tr>
	                <th>Image</th>
	                <th>Heading</th>
	                <th>Block Type</th>
	                 
	                <th class="text-center width-100">Action</th>
	            </tr>
            </thead>

            <tbody>
            @foreach($allpages as $i => $pages)
         	   <tr>
            	<td> @if($pages->imageurl)
                                 
									<img src="{{ URL::asset('public/upload/website/'.$pages->imageurl.'.jpg') }}" width="80" alt="">
					@endif</td>
                <td>{{ $pages->heading }}</td>
                <td>{{ $pages->title }}</td>
                
                <td class="text-center">
                <div class="btn-group">
								<button type="button" class="btn btn-default-dark dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
									Actions <span class="caret"></span>
								</button>
								<ul class="dropdown-menu dropdown-menu-right" role="menu"> 
								@if(has_permission('control_update'))
									<li><a href="{{ url('admin/blocks/addblock/'.Crypt::encryptString($pages->id)) }}"><i class="md md-edit"></i> Edit Editor</a></li>
								@endif
								@if(has_permission('control_delete'))
									<li><a href="{{ url('admin/blocks/delete/'.Crypt::encryptString($pages->id)) }}"><i class="md md-delete"></i> Delete</a></li>
								@endif
								</ul>
							</div> 
                
            </td>
                
            </tr>
           @endforeach
             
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