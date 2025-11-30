@extends("admin.admin_app")
@section("content")
<div id="main">
        <ul class="list list-inline quick_links">
        <li><span><em>Quick Links - </em></span></li>
			 <li class="{{classActivePath('add_city')}}"><a href="{{ URL::to('admin/add_city') }}">City</a></li> 
             <li class="{{classActivePath('community')}}"><a href="{{ URL::to('admin/community') }}">Community</a></li> 
             <li class="{{classActivePath('sub_community')}}"><a href="{{ URL::to('admin/sub_community') }}">Sub Community</a></li> 
		</ul>
	<div class="page-header">
		
		<div class="pull-right">
			<a href="{{URL::to('admin/location/add_city')}}" class="btn btn-primary">Add City <i class="fa fa-plus"></i></a>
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

         <div class="col-sm-12">
             <div class="panel panel-default panel-shadow">
                <div class="panel-body">
                     
                    <table id="data-table" class="table table-striped table-hover dt-responsive" cellspacing="0" width="100%">
                        <thead>
            	            <tr>	                
            	                <th>#</th>
            	                <th>Img</th>
            	                <th>@php $country_for =  $_COOKIE['country']; @endphp
            	                    @if($country_for == 250)
            	                    Master Community
            	                    @else
            	                    city
            	                    @endif name</th>
            	                <th>@if($country_for == 250)
            	                    City
            	                    @else
            	                    State
            	                    @endif /Country </th>
            	                <th>Description</th>
            	                 
            	                <th class="text-center width-100">Action</th>
            	            </tr>
                        </thead>
            
                        <tbody>
                        <?php
                            if(count($locations)>0){
                                $i=0;
                                foreach($locations as $location){
                                    $i++;
                                    ?>
                                    <tr>
                                        <td><?= $i ?></td>
                                        <td><img src="{{url('/')}}/public/upload/locations/<?php echo $location->img?>" width="100px"></td>
                                        <td><?= $location->name?></td>
                                        <td><?= $location->state_name?><br/>
                                        <small><?= $location->country_name?></small></td>
                                        <td><?= substr($location->description, 0, 100);?></td>
                                        <td><a class="del_confirm" href="{{url('/')}}/admin/delete/city/{{$location->id}}"><i class="fa fa-trash"></i></a></td>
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
                </div>
                <div class="clearfix"></div>
            </div>
         </div>
     </div>
        

</div>



@endsection


@push('scripts')
<script src="//cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<script type="text/javascript" src="//maps.googleapis.com/maps/api/js?sensor=false&libraries=places&key=AIzaSyBQuyW9WSi0ATrrt3-BD4QE9LZL07nk290"></script>
<script type="text/javascript">
     CKEDITOR.replace( 'editor1' );
            
    /*AIzaSyBQuyW9WSi0ATrrt3-BD4QE9LZL07nk290*/

   /* google.maps.event.addDomListener(window, 'load', function (){
        var places = new google.maps.places.Autocomplete(document.getElementById('ownPlaces'));
        google.maps.event.addListener(places, 'place_changed', function (){});
    });*/
    
     google.maps.event.addDomListener(window, 'load', function (){
        var places = new google.maps.places.Autocomplete(document.getElementById('ownPlaces'));
        google.maps.event.addListener(places, 'place_changed', function (){
            var place = places.getPlace();
            //document.getElementById('ownPlaces').value = place.name;
            document.getElementById('latitude').value = place.geometry.location.lat();
            document.getElementById('longitude').value = place.geometry.location.lng();
        });
    });
</script>
@endpush
