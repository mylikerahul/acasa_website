@extends("admin.admin_app")
@section("content")
</div>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}" />
<div id="main">
	<div class="container-fluid">
	<div class="page-header">
		<h2>Community</h2>
	</div>
	@if(Session::has('flash_message'))
        <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span></button>
            {{ Session::get('flash_message') }}
        </div>
	@endif
	<ul class="nav nav-tabs">
        <li class="active"><a data-toggle="tab" href="#community">Projects data for IDs</a></li>
    </ul>
	
     <div class="row">
         <div class="tab-content w-100 p-0 border">
            <div id="community" class="tab-pane fade in active">
                <div class="w-100">
                <div class="w-100 p-10">
                @if(has_permission('location_read')) 
                    <table id="data-table" class="table table-striped table-hover dt-responsive table-bordered table_custome" cellspacing="0" width="100%">
                        <thead>
            	            <tr>
            	                <th>Project | ID</th>
            	                <th>Community | ID</th>
            	                <th>Sub Community | ID</th>
            	                <th>City | ID</th>
            	            </tr>
                        </thead>
                        <tbody>
                        
                        <?php
                            if(count($communities)>0){
                                $i=0;
                                foreach($communities as $community){
                                    $i++;
                                    ?>
                                    <tr>
                                        <td>{{ $community->project_name }} : {{ $community->project_id}}</td>
                                        <td>{{ $community->sub_community_name }} {{ $community->sub_community_id}}</td>
                                        <td>{{ $community->community_name }} : {{ $community->community_id}}</td>
                                        <td>{{ $community->city_name }} : {{ $community->city_id}}</td>
                                    </tr>
                                <?php
                                }
                            }else{
                                ?>
                                
                                <?php
                            }
                        ?>
                        </tbody>
                    </table>
                @endif 
                </div>
            </div>
            </div>
         </div>
     </div>
</div>
</div>
@endsection
@push('scripts')
@endpush
