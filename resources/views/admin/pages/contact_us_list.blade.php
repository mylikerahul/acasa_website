@extends("admin.admin_app")

@section("content")
<div id="main">
            <ul class="list list-inline quick_links">
        <li><span><em>Quick Links - </em></span></li>
        <li class="{{classActivePath('featuredproperties')}}"><a href="{{ URL::to('admin/featuredproperties') }}">Featured property</a></li>
        <li class="{{classActivePath('types')}}"><a href="{{ URL::to('admin/types') }}">Property Types</a></li>
        <li class="{{classActivePath('contact_us_list')}}"><a href="{{ URL::to('admin/contact_us_list') }}">Inquired User List </a></li>
        <li class="{{classActivePath('create-property')}}"><a href="{{ URL::to('create-property') }}">Add property</a></li>
        <li class="{{classActivePath('importproperties')}}"><a href="{{ URL::to('admin/importproperties') }}">Add Bulk Properties</a></li>
		</ul>
		<div class="clearfix"></div>
	<div class="page-header">
		<h2>Contact us list</h2>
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
        
        
        <table class="table table-striped table-hover dt-responsive" id="property_table" cellspacing="0" width="100%">
            <thead>
	            <tr>
	                <th> ID</th>
	                <th>Name</th>
	                <th>Email</th>
					<th>Phone</th>
					<th>Message</th> 
	                <th class="text-center width-100">Action</th>
	            </tr>
            </thead>

            <tbody>
            @foreach($contactuslist as $contact_us)
         	   <tr>
            	
				<td>{{ $contact_us->id }}</td>
				<td>{{ $contact_us->name }}</td> 
                <td>{{ $contact_us->email }}</td>
				<td>{{ $contact_us->phone }}</td>
				<td>{{ $contact_us->message }}</td>
				 
                <td class="text-center">
                <div class="btn-group">
								<button type="button" class="btn btn-default-dark dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
									Actions <span class="caret"></span>
								</button>
								<ul class="dropdown-menu dropdown-menu-right" role="menu"> 
								
									<li><a href="{{ url('admin/contact_us/delete/'.Crypt::encryptString($contact_us->id)) }}" onclick="return confirm('Are you sure? You will not be able to recover this.')"><i class="md md-delete"></i> Delete</a></li>
								</ul>
							</div> 
                
            </td>
                
            </tr>
           @endforeach
             
            </tbody>
            <tfoot>
		        <tr>
		            <td colspan="3"> No. of  properties : {{ $contactuslist->total()  }}</td>
		            <td colspan="5" class="text-right">
		            	@include('admin.pagination', ['paginator' => $contactuslist])
		                 
		            </td>
		        </tr>
        	</tfoot>
        </table>
    </div>
    <div class="clearfix"></div>
</div>

</div>


<script>
$(document).ready(function(){
  $("#filter_table_data").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#property_table tbody tr ").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>

@endsection
