@extends("app")
@section('head_title', 'Create Project | '.getcong('site_name') )
@section('head_url', Request::url())
@section("content")
	<!--Breadcrumb Section-->
<style>
.breadcrumb-box{display:none;}
select{background: rgba(0, 0, 0, 0.49);}
.profile{padding-top:120px !important;}
</style>	
<div class="profile " style="padding-top:175px">
	<div class="inner-container container">
	  <h1>Create Project</h1>
	</div>  
</div>
<!-- begin:content -->
<section class="main-container container update_property">
   
	   {!! Form::open(array('url' => 'admin/projects/add-projects','class'=>'','id'=>'submit-property-main-form','role'=>'form','enctype' => 'multipart/form-data')) !!}
		  
		   @if(Session::has('flash_message'))
			   <div class="alert alert-success">
				  <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
				  {{ Session::get('flash_message') }}
			   </div>
			@endif
				<legend> Basic information</legend>
				
				 <div class="row">
    				<div class="col-md-6 l-sec">
    				   <div class="field-row"> 
    					  <label>ReraNumber</label>  
    					  <input type="text" placeholder="Rera Number" name="ReraNumber" id="p-title" value="" required>
    					 
    				   </div>
    				</div>
    				<div class="col-md-6 l-sec">
    				   <div class="field-row"> 
    					  <label>Project Image</label>  
    					  <input type="file"  name="Url" id="p-title"  required>
    					 
    				   </div>
    				</div>
    				
    			 </div>
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Project Name</label>  
					  <input type="text" placeholder="Project Name" name="ProjectName" id="p-title" value="" required>
					  @if ($errors->has('ProjectName'))
					  <span style="color:#fb0303">
					  {{ $errors->first('ProjectName') }}
					  </span>
					  @endif
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Project Number</label>  
					  <input type="text" placeholder="Project Number" name="ProjectNumber" id="p-title" value="" required>
					  @if ($errors->has('ProjectNumber'))
					  <span style="color:#fb0303">
					  {{ $errors->first('ProjectNumber') }}
					  </span>
					  @endif
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Start Date</label>  
					  <input type="date" placeholder="" name="StartDate" id="p-title" value="">
					  @if ($errors->has('StartDate'))
					  <span style="color:#fb0303">
					  {{ $errors->first('StartDate') }}
					  </span>
					  @endif
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row">
					 <label>End Date</label>  
					  <input type="date" placeholder="" name="EndDate" id="p-title" value="">
					  @if ($errors->has('EndDate'))
					  <span style="color:#fb0303">
					  {{ $errors->first('EndDate') }}
					  </span>
					  @endif
				   </div>
				</div>
				
			 </div>
			 
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Min Area <small>(in sq ft)</small></label>  
					  <input type="number" placeholder="Property MinArea" name="MinArea" id="p-title" value="" required>
					 
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Max Area  <small>(in sq ft)</small></label>  
					  <input type="number" placeholder="Property MaxArea" name="MaxArea" id="p-title" value="" required>
					 
				   </div>
				</div>
				
			 </div>
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Min Price </label>  
					  <input type="number" placeholder="Project MinPrice" name="MinPrice" id="p-title" value="" required>
					 
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Max Price</label>  
					  <input type="number" placeholder="Project MaxPrice" name="MaxPrice" id="p-title" value="" required>
					 
				   </div>
				</div>
				
			 </div>
			 <div class="row">
				<div class="col-md-12 l-sec">
				   <div class="field-row">
					  <label>Description</label>
					  <textarea name="Description" id="p-desc" placeholder="Description">{{ stripslashes(@$property->Description) }}</textarea>
					  @if ($errors->has('Description'))
					  <span style="color:#fb0303">
					  {{ $errors->first('Description') }}
					  </span>
					  @endif
				   </div>
				</div>
			 </div>
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Building Name</label>  
					  <input type="text" placeholder="Building Name" name="BuildingName" id="p-title" value="{{stripslashes(@$property->BuildingName)}}" required>
					 
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				    <div class="field-row"> 
                         <label>Select Country</label> 
                         <select class="form-control" name="country_id" onchange="get_state(this.value)" style="background:#4e4e4e" required>
                             <option value="">Select</option>
                             @foreach($countries as $country)
                                <option value="{{$country->id}}"> {{ $country->name}}</option>
                             @endforeach
                         </select>
                     </div>
                </div>
			 </div>
			 <div class="row">
			     <div class="col-md-6 l-sec">
				    <div class="field-row"> 
                         <label>Select State</label>
                         <select class="form-control" name="state_id" id="state_list" onchange="get_cities(this.value)" style="background:#4e4e4e" required>
                             <option value="">Select</option>
                            @foreach($states  as $state)
                                <option value="{{$state->id}}"> {{ $state->name}}</option>
                            @endforeach
                         </select>
                     </div>
				</div>
				<div class="col-md-6 l-sec">
				    <div class="field-row">
                         <label>Select City</label>
                         <select class="form-control" name="city_id" id="city_list" onchange="get_community(this.value)" style="background:#4e4e4e" required>
                             <option value="">Select</option>
                            @foreach($cities  as $city)
                                <option value="{{$city->id}}"> {{ $city->name}}</option>
                            @endforeach
                         </select>
                     </div>
                </div>
            </div>
            <div class="row">
                     <div class="form-group col-sm-6">
                         <label>select community </label>
                         <select class="form-control" name="community_id" id="community_list" onchange="get_sub_community(this.value)" style="background:#4e4e4e" required>
                             <option value="">Select</option>
                            @foreach($communities  as $community)
                                <option value="{{$community->id}}"> {{ $community->name}}</option>
                            @endforeach
                         </select>
                     </div>
                     <div class="form-group col-sm-6">
                         <label>select Sub community </label>
                         <select class="form-control" name="sub_community_id" id="sub_community_list" style="background:#4e4e4e" required>
                             <option value="">Select</option>
                            @foreach($sub_communities as $s_community)
                                <option value="{{$s_community->id}}"> {{ $s_community->name}}</option>
                            @endforeach
                         </select>
                     </div>
			 </div>
			 <!--<div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Location Name</label>  
					  <input type="text" placeholder="Location Name" name="LocationName" id="p-title" value="{{stripslashes(@$property->LocationName)}}" required>
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>City Name</label>  
					  <input type="text" placeholder="	City Name" name="CityName" id="p-title" value="{{stripslashes(@$property->CityName)}}" required>
				   </div>
				</div>
			 </div> -->
			 <div class="row">
			     <div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Street Name</label>  
					  <input type="text" placeholder="Street Name" name="StreetName" id="p-title" value="{{stripslashes(@$property->StreetName)}}" required>
					 
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Pin Code</label>  
					  <input type="text" placeholder="Pin Code" name="PinCode" id="p-title" value="{{stripslashes(@$property->PinCode)}}" required>
					 
				   </div>
				</div>
				<!--<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Country</label>  
					  <select name="country" class="form-control" required>
					      <option value="">Select</option>
					      @foreach(@$countries as $country)
					        <option value="{{$country->id}}">{{$country->name}}</option>
					      @endforeach
					  </select>
				   </div>
				</div>-->
				
			 </div>
			<div class="row">
			    <div class="form-group">
			         <input type="submit"  class=" btn-lg btn-primary pull-right submit"  value="Next">
			    </div>
			</div>
			
			
			<hr />
			
		  {!! Form::close() !!}
	</section>
	
	<script>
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
	<!-- end:content -->
@endsection

