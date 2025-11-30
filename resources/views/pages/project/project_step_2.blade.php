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
    
    <legend>Media </legend>
        <div class="row">
			     <form method="post" action="{{ url('/')}}/admin/upload_project_gallery" enctype="multipart/form-data">
			         {{ csrf_field() }}
			         <input type="hidden" name="project_id" value="{{ Crypt::encryptString(@$project->id) }}">
    				<div class="col-md-4 l-sec">
    				   <div class="field-row">
    					  <label>Project Gallery images</label> 
    					  <input type="file" placeholder=""  name="project_gallery" id="p-title" > 
    				   </div>
    				   
    				</div>
    				<div class="col-md-2">
    				        <div class="field-row">
    				            <br/><label></label>
    				            <input type="submit" class=" btn-danger submit" name="upload_gallery" value="Upload">
    				        </div>
    				   </div>
    				   
    				<div class="col-md-12 l-sec form-group">
    				    <br/>
    				    @foreach($project_galleries as $gallery)
    				        <div class="field-row col-sm-3">
        					  <img src="{{ url('/')}}/public/upload/projects/gallery/{{ $gallery->Url}}" class="img-responsive"> 
        					  <a href="{{ url('/')}}/admin/delete_project_gallery/{{ Crypt::encryptString($gallery->id)}}" class="btn btn-danger btn-sm">Delete</a>
        				   </div>
    				    @endforeach
    				   
    				</div>
				</form>
			 </div>
   
	   {!! Form::open(array('url' => 'admin/project_step_2/'.Crypt::encryptString(@$project->id),'class'=>'','id'=>'submit-property-main-form','role'=>'form','enctype' => 'multipart/form-data')) !!}
		   @if(Session::has('flash_message'))
			   <div class="alert alert-success">
				  <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
				  {{ Session::get('flash_message') }}
			   </div>
			@endif
				
				<input type="hidden" name="id" value="{{ Crypt::encryptString(@$project->id) }}">
			

			 
			 
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row">
					  <label>Video link/ Youtube link</label>
					  <input type="text" placeholder="video link" name="YouTubeUrl" value="{{ @$project_specs->YouTubeUrl}}" id="p-title" > 
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				    <div class="field-row"> 
					  <label>Project Developer</label>    
					  <select  name="developer_id">
					      @foreach(@$developers as $developer)
					      
					      <option value="{{$developer->id}}" <?php echo $developer->id==$project->developer_id ? 'selected':''  ?> >{{ $developer->name}}</option>
					      @endforeach
					      
					  </select>               
				   </div>
				   
				</div>
			 </div>
			 
			 

			 

			 

			 <div class="row">
			    <div class="form-group">
			         <input type="submit"  class=" btn-lg btn-primary pull-right submit"  value="Submit">
			    </div>
			</div>
		  {!! Form::close() !!}
	</section>
	<!-- end:content -->
@endsection

