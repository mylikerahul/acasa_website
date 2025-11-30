@extends("admin.admin_app")@section("content")<div id="main">
            <ul class="list list-inline quick_links">
        <li><span><em>Quick Links - </em></span></li>
        <li class="{{classActivePath('featuredproperties')}}"><a href="{{ URL::to('admin/featuredproperties') }}">Featured property</a></li>
        <li class="{{classActivePath('types')}}"><a href="{{ URL::to('admin/types') }}">Property Types</a></li>
        <li class="{{classActivePath('contact_us_list')}}"><a href="{{ URL::to('admin/contact_us_list') }}">Inquired User List </a></li>
        <li class="{{classActivePath('create-property')}}"><a href="{{ URL::to('create-property') }}">Add property</a></li>
        <li class="{{classActivePath('importproperties')}}"><a href="{{ URL::to('admin/importproperties') }}">Add Bulk Properties</a></li>
		</ul>
		<div class="clearfix"></div>
    <div class="page-header">		<div class="pull-right">			<a href="{{URL::to('admin/types/addtypes')}}" class="btn btn-primary">Add Type <i class="fa fa-plus"></i></a>
		</div>
		<h2>Property Types</h2>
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
         
        <table id="data-table" class="table table-striped table-hover dt-responsive" cellspacing="0" width="100%">
            <thead>
	            <tr>
	            <th>#</th>
	            <th>Name</th>
	            <th>Property Types For</th>               
	                <th class="text-center width-100">Action</th>
	                </tr>
            </thead>

            <tbody>
            @foreach($alltypes as $i => $type)
         	   <tr>  
         	   <td>{{$i+1}}</td>
                <td>{{ $type->types }}</td>
                <td>{{ $type->property_for }}</td>                <td class="text-center">                <div class="btn-group">
								<button type="button" class="btn btn-default-dark dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
									Actions <span class="caret"></span>
								</button>
								<ul class="dropdown-menu dropdown-menu-right" role="menu"> 
									<li><a href="{{ url('admin/types/addtypes/'.$type->id) }}"><i class="md md-edit"></i> Edit Editor</a></li>
									<li><a href="{{ url('admin/types/delete/'.$type->id) }}" onclick="return confirm('Are you sure? You will not be able to recover this item and related properties data.')"><i class="md md-delete"></i> Delete</a></li>
								</ul>
							</div> 
                
            </td>
                
            </tr>
           @endforeach
             
            </tbody>
        </table>
    </div>
    <div class="clearfix"></div>
</div>

</div>



@endsection