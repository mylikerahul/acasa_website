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
    <legend>Media </legend>
        <div class="row">
        <button class="btn btn-primary btn-lg pull-right open_media" data-toggle="modal" data-for="property_gallery" data-selected="{{$property->gallery_media_ids}}" data-target="#myModal">Add / Update Property Gallery Images</button>
    			<div class="col-md-12 l-sec form-group">
    			    <br/>
    			@if(!empty($property->gallery_media_ids))
			      @foreach(\App\Models\Media::whereIn('id',explode(',',$property->gallery_media_ids))->orderBy('id', 'DESC')->get() as $item)
			         <div class="field-row col-sm-3" style="padding:10px;">
			            @if(!empty($item->path))
					        <img style="max-height:184px;min-width:100%;" src="{{ url('/')}}/public/upload/media/{{ $item->path}}" class="img-responsive"> 
					    @endif
				    </div>
			      @endforeach
			    @endif
    			</div>

	   {!! Form::open(array('url' => 'property_step_3/'.Crypt::encryptString(@$property->id),'class'=>'','id'=>'submit-property-main-form','role'=>'form','enctype' => 'multipart/form-data')) !!}
		   @if(Session::has('flash_message'))
			   <div class="alert alert-success">
				  <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
				  {{ Session::get('flash_message') }}
			   </div>
			@endif
			<input type="hidden" name="id" value="{{ Crypt::encryptString(@$property->id) }}">
			<div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row">
					  <label>Video link</label>
					  <input type="text" placeholder="video link" name="video_code" value="{{ @$property->video_code}}" id="p-title" > 
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   
				</div>
			 </div>
			 
		  {!! Form::close() !!}
		<legend>Foor Plan</legend>
		<div class="row">
		    <button class="btn btn-primary btn-lg pull-right open_media" data-for="property_floor_plan" data-selected="{{$property->floor_media_ids}}" data-toggle="modal" data-target="#myModal">Add / Update Floor Media</button>
		   <form id="upload_media" method="post" enctype="multipart/form-data">
    	         {{ csrf_field() }}
    	         <input type="hidden" name="module_id" id="module_id" value="{{ Crypt::encryptString($property->id) }}" />
    	         <input type="hidden" name="module_type" id="module_type" value="product" />
    	         <input type="hidden" name="data_id" id="data_id" value="" />
    	         <input type="hidden" name="data_for" id="data_for" value="" />
    	         <input type="hidden" name="selected_media_ids" id="selected_media_ids" value="" />
    	         @include("_particles.media")
    	   </form>
			<div class="col-md-12 l-sec form-group">
			    <br/>
			    @if(!empty($property->floor_media_ids))
			      @foreach(\App\Models\Media::whereIn('id',explode(',',$property->floor_media_ids))->orderBy('id', 'DESC')->get() as $item)
			         <div class="field-row col-sm-3" style="padding:10px;">
			            @if(!empty($item->path))
					        <img style="max-height:184px;min-width:100%;" src="{{ url('/')}}/public/upload/media/{{ $item->path}}" class="img-responsive"> 
					    @endif
				    </div>
			      @endforeach
			    @endif
			</div>
		</div>
		<div class="row">
		    <div class="form-group">
		         <input type="submit"  class=" btn-lg btn-primary pull-right submit"  value="Submit">
		    </div>
		</div>
	</section>
	<!-- end:content -->
@endsection