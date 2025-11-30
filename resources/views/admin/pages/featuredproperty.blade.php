@extends("admin.admin_app")

@section("content")
<div id="main">
        <ul class="list list-inline quick_links">
        <li><span><em>Quick Links - </em></span></li>
        @if(has_permission('property_read'))
        <li class="{{classActivePath('featuredproperties')}}"><a href="{{ URL::to('admin/featuredproperties') }}">Featured property</a></li>
        <li class="{{classActivePath('types')}}"><a href="{{ URL::to('admin/types') }}">Property Types</a></li>
        <li class="{{classActivePath('contact_us_list')}}"><a href="{{ URL::to('admin/contact_us_list') }}">Inquired User List </a></li>
        @endif
        @if(has_permission('property_create'))
        <li class="{{classActivePath('create-property')}}"><a href="{{ URL::to('create-property') }}">Add property</a></li>
        <li class="{{classActivePath('importproperties')}}"><a href="{{ URL::to('admin/importproperties') }}">Add Bulk Properties</a></li>
        @endif
		</ul>
		<div class="clearfix"></div>
	<div class="page-header">
		<h2>Featured Properties</h2>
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
	                <th>Property ID</th>
	                <th>Agent</th>
	                <th>Property Name</th>
					<th>Type</th>
					<th>Purpose</th>
	                <th class="text-center">Status</th> 
	                <th class="text-center width-100">Action</th>
	            </tr>
            </thead>

            <tbody>
            @if(has_permission('property_read'))
            @foreach($propertieslist as $i => $property)
         	   <tr>
            	
				<td>{{ $property->id }}</td>
				<td>{{ getUserInfo($property->user_id)->name }}</td> 
                <td>{{ $property->property_name }}</td>
				<td>{{ getPropertyTypeName($property->property_type)->types }}</td>
				<td>{{ $property->property_purpose }}</td>
				<td class="text-center">
						@if($property->status==1)
							<span class="icon-circle bg-green">
								<i class="md md-check"></i>
							</span>
						@else
							<span class="icon-circle bg-orange">
								<i class="md md-close"></i>
							</span>
						@endif
            	</td>  
                <td class="text-center">
                <div class="btn-group">
								<button type="button" class="btn btn-default-dark dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
									Actions <span class="caret"></span>
								</button>
								<ul class="dropdown-menu dropdown-menu-right" role="menu">
								    @if(has_permission('property_update'))  
									<li><a href="{{ url('update-property/'.Crypt::encryptString($property->id)) }}" target="_blank"><i class="md md-edit"></i> Edit</a></li>
									<li>
										@if($property->featured_property==0)                	
					                	<a href="{{ url('admin/properties/featuredproperty/'.Crypt::encryptString($property->id)) }}"><i class="md md-star"></i> Set as Featured</a>
					                	@else
					                	<a href="{{ url('admin/properties/featuredproperty/'.Crypt::encryptString($property->id)) }}"><i class="md md-check"></i> Unset from Featured</a>
					                	@endif
									</li>
									 @endif
									@if(has_permission('property_create') || has_permission('property_update'))
									<li>
									    
										@if($property->status==1)   
										@if(has_permission('property_update'))
					                	<a href="{{ url('admin/properties/status/'.Crypt::encryptString($property->id)) }}"><i class="md md-close"></i> Unpublish</a>
					                	@endif
					                	@else
					                	@if(has_permission('property_create'))
					                	<a href="{{ url('admin/properties/status/'.Crypt::encryptString($property->id)) }}"><i class="md md-check"></i> Publish</a>
					                	@endif
					                	@endif
									</li>
									@endif
									@if(has_permission('property_delete'))
									<li><a href="{{ url('admin/properties/delete/'.Crypt::encryptString($property->id)) }}" onclick="return confirm('Are you sure? You will not be able to recover this.')"><i class="md md-delete"></i> Delete</a></li>
									@endif
								</ul>
							</div> 
                
            </td>
                
            </tr>
           @endforeach
             @endif
            </tbody>
        </table>
    </div>
    <div class="clearfix"></div>
</div>

</div>



@endsection