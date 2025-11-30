@extends("app")
@section('head_title', 'Create Property | '.getcong('site_name') )
@section('head_url', Request::url())
@section("content")
	<!--Breadcrumb Section-->
<style>
.breadcrumb-box{display:none;}
select{background: rgba(0, 0, 0, 0.49);}
.profile{padding-top:120px !important;}
</style>	
<div class="profile">
	<div class="inner-container container">
	  <h1>Create Property</h1>
	</div>  
</div>
<!-- begin:content -->
<section class="main-container container update_property">
   
	   {!! Form::open(array('url' => 'property_step_2/'.Crypt::encryptString(@$property->id),'class'=>'','id'=>'submit-property-main-form','role'=>'form','enctype' => 'multipart/form-data')) !!}
		   @if(Session::has('flash_message'))
			   <div class="alert alert-success">
				  <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
				  {{ Session::get('flash_message') }}
			   </div>
			@endif
				<legend>Location </legend>
				<input type="hidden" name="id" value="{{ Crypt::encryptString(@$property->id) }}">
			

			 
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Country</label>    
					  <select  name="country_id" onchange="get_state(this.value)">
					      <option value="">Select</option>
					      @foreach($countries as $country)
					        <option value="{{ $country->id}}" <?php if($country->id ==$property->country){ echo 'selected'; } ?> > {{$country->name}}</option>
					      @endforeach
					      
					  </select>               
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>state</label>    
					  <select  name="state_id" id="state_list" onchange="get_cities(this.value)" required>
					      <option value=""> Select</option>
					      @foreach($states as $state)
					        <option value="{{ $state->id}}" <?php if($state->id ==$property->state){ echo 'selected'; } ?> > {{$state->name}}</option>
					      @endforeach
					  </select>               
				   </div>
				</div>
			 </div>
			 
			 
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>City</label>    
					  <select  name="city_id" id="city_list" onchange="get_community(this.value)">
					      <option value="">Select</option>
					       @foreach($cities as $city)
					        <option value="{{ $city->id}}" <?php if($city->id ==$property->city){ echo 'selected'; } ?> > {{$city->name}}</option>
					      @endforeach
					  </select>               
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Community</label>    
					  <select name="community_id" id="community_list" onchange="get_sub_community(this.value)">
					      <option value="">Select</option>
					      @foreach($communities as $community)
					        <option value="{{ $community->id}}" <?php if($community->id ==$property->community_id){ echo 'selected';} ?> > {{$community->name}}</option>
					      @endforeach
					  </select>               
				   </div>
				</div>
			 </div>
			 
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Sub Community</label>    
					  <select name="sub_community_id" id="sub_community_list">
					      <option value="">Select</option>
					       @foreach($sub_communities as $sub_community)
					        <option value="{{ $sub_community->id}}" <?php if($sub_community->id ==$property->sub_community_id){ echo 'selected';} ?> > {{$sub_community->name}}</option>
					      @endforeach
					  </select>               
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					    <div class="field-row">
    					  <label>Building</label>
    					  <input type="text" placeholder="Building name" name="building" id="p-title" value="{{ $property->building}}"> 
    				   </div>
					               
				   </div>
				</div>
			 </div>

			 


			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row">
					  <label>Address</label>
					  <input type="text" placeholder="Address name" name="address" id="p-title" value="{{ $property->address}}"> 
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row">
					  <label>Zip Code</label>
					  <input type="text" placeholder="Zip code" name="pincode" id="p-title" value="{{ $property->pincode}}"> 
				   </div>
				</div>
			 </div>

			 

			 

			 <div class="row">
			    <div class="form-group">
			         <input type="submit"  class=" btn-lg btn-primary pull-right submit"  value="Next">
			    </div>
			</div>
		  {!! Form::close() !!}
	</section>
	<!-- end:content -->
@endsection


@push('scripts')
<script src="//cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<script type="text/javascript" src="//maps.googleapis.com/maps/api/js?sensor=false&libraries=places&key=<?php echo getcong('google_map_key'); ?>"></script>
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
            document.getElementById('ownPlaces').value = place.name;
            document.getElementById('latitude').value = place.geometry.location.lat();
            document.getElementById('longitude').value = place.geometry.location.lng();
        });
    });
    
     function get_state(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getStateList',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  $('#state_list').html(res);
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    
    
    function get_cities(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getCityList',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  $('#city_list').html(res);
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    
    function get_community(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getCommunityList',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  $('#community_list').html(res);
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    
    function get_sub_community(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getSubCommunityList',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  $('#sub_community_list').html(res);
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
</script>
@endpush