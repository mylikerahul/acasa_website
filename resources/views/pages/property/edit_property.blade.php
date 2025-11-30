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
   
	   <!--{!! Form::open(array('url' => 'create-property','class'=>'','id'=>'submit-property-main-form','role'=>'form','enctype' => 'multipart/form-data')) !!}-->
	   <form action="{{url('/')}}/create-property/{{ Crypt::encryptString(@$property->id) }}" method="post" id="submit-property-main-form" role="form" enctype="multipart/form-data" >
		   <input type="hidden" name="_token" value="{{ csrf_token() }}">
		   @if(Session::has('flash_message')) 
			   <div class="alert alert-success">
				  <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
				  {{ Session::get('flash_message') }}
			   </div>
			@endif
				<legend> Basic information</legend>
				<input type="hidden" name="id" value="{{ Crypt::encryptString(@$property->id) }}">
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Property Name</label>  
					  <input type="text" placeholder="Property Name" name="property_name" id="p-title" value="{{stripslashes(@$property->property_name)}}" required>
					  @if ($errors->has('property_name'))
					  <span style="color:#fb0303">
					  {{ $errors->first('property_name') }}
					  </span>
					  @endif
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Ref. Number</label>  
					  <input type="text" placeholder="" name="RefNumber" id="p-title" value="{{stripslashes(@$property->RefNumber)}}">
					  @if ($errors->has('RefNumber'))
					  <span style="color:#fb0303">
					  {{ $errors->first('RefNumber') }}
					  </span>
					  @endif
				   </div>
				</div>
				
			 </div>
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row">
					  <label>Property Type</label>  
					  <select id="p-type" name="property_type">
						 <option value="">Property Type</option>
						 @foreach($types as $type)  
						 <option value="{{$type->id}}" @if(@$property->property_type==$type->id) selected @endif>{{$type->types}}</option>
						 @endforeach
					  </select>
					  @if ($errors->has('property_type'))
					  <span style="color:#fb0303">
					  {{ $errors->first('property_type') }}
					  </span>
					  @endif
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row">
					  <label>Property Purpose</label>  
					  <select id="p-status" name="property_purpose">
						 <option value="">Property Purpose</option>
						 <option value="Sale" @if(@$property->property_purpose=='Sale') selected @endif>For Sale</option>
						 <option value="Rent" @if(@$property->property_purpose=='Rent') selected @endif>For Rent</option>
					  </select>
					  @if ($errors->has('property_purpose'))
					  <span style="color:#fb0303">
					  {{ $errors->first('property_purpose') }}
					  </span>
					  @endif
				   </div>
				</div>
				
			 </div>
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Property Price</label>  
					  <input type="text" placeholder="Property Price" name="price" id="p-title" value="{{stripslashes(@$property->price)}}" required>
					 
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Rera Number</label>  
					  <input type="text" placeholder="Property Rera number" name="ReraNumber" id="p-title" value="{{stripslashes(@$property->ReraNumber)}}" required>
					 
				   </div>
				</div>
				
			 </div>
			 <div class="row">
				<div class="col-md-12 l-sec">
				   <div class="field-row">
					  <label>Description</label>
					  <textarea name="description" id="p-desc" placeholder="Description">{{ stripslashes(@$property->description) }}</textarea>
					  @if ($errors->has('description'))
					  <span style="color:#fb0303">
					  {{ $errors->first('description') }}
					  </span>
					  @endif
				   </div>
				</div>
			 </div>
			<div class="row">
			    <div class="form-group">
			         <input type="submit"  class=" btn-lg btn-primary pull-right submit"  value="Next">
			    </div>
			</div>
			
			
			<hr />
			
		  {!! Form::close() !!}
	</section>
	<!-- end:content -->
@endsection

