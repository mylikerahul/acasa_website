@extends("admin.admin_app")

@section("content")
<div id="main">
	<div class="page-header">
		
		<div class="pull-right">
			<a href="{{URL::to('admin/location/addlocation')}}" class="btn btn-primary">Add Location <i class="fa fa-plus"></i></a>
		</div>
		<h2>Location</h2>
	</div>
	@if(Session::has('flash_message'))
				    <div class="alert alert-success">
				    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
				        {{ Session::get('flash_message') }}
				    </div>
	@endif
     <div class="row">
         <div class="col-sm-5">
             <div class="panel panel-default panel-shadow">
                <div class="panel-body">
                 <form method="post" action=''>
                     {{ csrf_field() }}
                     <div class="form-group">
                         <label>Country</label>
                         <input type="text" name="country" class="form-control" placeholder="Country name" required>
                     </div>
                     <div class="form-group">
                         <label>Country code</label>
                         <input type="text" name="country_code" class="form-control" placeholder="Country code (optional) Exa: IND">
                     </div>
                     <div class="form-group">
                         
                         <input type="submit" name="submit" class="btn btn-primary" value="Submit">
                     </div>
                 </form>
             </div>
            </div>
             
         </div>
         <div class="col-sm-6">
             <div class="panel panel-default panel-shadow">
                <div class="panel-body">
                     
                    <table id="data-table" class="table table-striped table-hover dt-responsive" cellspacing="0" width="100%">
                        <thead>
            	            <tr>
            	                <th>#</th>	                
            	                <th>Country  Name</th>
            	                <th>Status</th>
            	                <th class="text-center width-100">Action</th>
            	            </tr>
                        </thead>
            
                        <tbody>
                            @if(count($countries)>0)
                                @foreach($countries as $country)
                                    <tr>
                                        <th>{{ $country->id}}</th>
                                        <td> {{ $country->name}}</td>
                                        <td> @if($country->status=='1')
                                                <label class="label label-success">Approved</label>
                                              @else
                                                <label class="label label-danger">Pending</label>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                								<button type="button" class="btn btn-default-dark dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                									Actions <span class="caret"></span>
                								</button>
                								<ul class="dropdown-menu dropdown-menu-right" role="menu"> 
                									<li><a href="{{ url('admin/country/'.$country->id) }}"><i class="md md-edit"></i> Edit Editor</a></li>
                									<li><a href="{{ url('admin/country/delete/'.$country->id) }}" onclick="return confirm('Are you sure? You want to delete location.')"><i class="md md-delete"></i> Delete</a></li>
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
     </div>
        

</div>



@endsection