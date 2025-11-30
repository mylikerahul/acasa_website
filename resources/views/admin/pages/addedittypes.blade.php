@extends("admin.admin_app")
@section("content")
<script src="https://cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
<div id="main">
<div class="page-header">
<?php
if(!empty($type)){
	$type = $type;
}else{
	$type ='';
}
?>
<h2> {{ isset($type->types) ? 'Edit: '. $type->types : 'Add Type' }}</h2>
<a href="{{ URL::to('admin/types') }}" class="btn btn-default-light btn-xs"><i class="md md-backspace"></i> Back</a>
</div>
	@if (count($errors) > 0)
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
	@endif
	 @if(Session::has('flash_message'))
				    <div class="alert alert-success">
				    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
				        {{ Session::get('flash_message') }}
				    </div>
	@endif
   	<div class="panel panel-default">
            <div class="panel-body">
                {!! Form::open(array('url' => array('admin/types/addtypes'),'class'=>'form-horizontal padding-15','name'=>'type_form','id'=>'type_form','role'=>'form','enctype' => 'multipart/form-data')) !!} 
                <input type="hidden" name="id" value="{{ isset($type->id) ? $type->id : null }}">
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Property Type</label>
                      <div class="col-sm-9">
                        <input type="text" name="property_type" value="{{ isset($type->types) ? $type->types : null }}" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Slug</label>
                    <div class="col-sm-9">
                        <input type="text" name="slug" value="{{ isset($type->slug) ? $type->slug : null }}" class="form-control">
                    </div>
                </div>
				<div class="form-group">
				<label for="" class="col-sm-3 control-label">Property For</label>
				<div class="col-sm-9">
				<?php
				$ind_check = '';
				$in_check = '';
				if(!empty($type->property_for)){
				if($type->property_for !='International' or $type->property_for == 'India'){
					$ind_check = 'checked';
				}
				if($type->property_for =='International'){
					$in_check = 'checked';
				}
				}
						?>
				<label class="radio-inline"><input type="radio" value="India" name="property_for" {{$ind_check}}>Indian</label>
				<label class="radio-inline"><input type="radio" value="International" name="property_for" {{$in_check}}>International</label>
				</div>
				</div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Heading</label>
                    <div class="col-sm-9">
                        <input type="text" name="heading" value="{{ isset($type->heading) ? $type->heading : null }}" class="form-control">
                    </div>
                </div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Description</label>
                    <div class="col-sm-9">
                        
						<textarea  name="editor1" class="form-control">{{ isset($type->descriptions) ? stripslashes($type->descriptions) : null }}</textarea>
                    </div>
                </div>
				 
				<div class="form-group">
                    <label for="avatar" class="col-sm-3 control-label"> Image</label>
                    <div class="col-sm-9">
                        <div class="media">
                            <div class="media-left">
                                @if(isset($type->imageurl))
                                 
									<img src="{{ URL::asset('upload/website/'.$type->imageurl.'.jpg') }}" width="100" alt="person">
								@endif
								                                
                            </div>
                            <div class="media-body media-middle">
                                <input type="file" name="image_name" class="filestyle"> 
                            </div>
                        </div>
	
                    </div>
                </div>
				
				
                <hr>
                <div class="form-group">
                    <div class="col-md-offset-3 col-sm-9 ">
                    	<button type="submit" class="btn btn-primary">{{ isset($type->id) ? 'Edit Type ' : 'Add Type' }}</button>
                   </div>
                </div>              
                {!! Form::close() !!} 
            </div>
        </div></div>
		<script>CKEDITOR.replace( 'editor1' );</script>
@endsection