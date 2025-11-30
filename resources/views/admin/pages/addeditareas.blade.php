@extends("admin.admin_app")

@section("content")

 <script src="https://cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
<div id="main">
	<div class="page-header">
		<h2> {{ isset($areas->name) ? 'Edit: '. $areas->name : 'Add Page' }}</h2>
		
		<a href="{{ URL::to('admin/contents/areas') }}" class="btn btn-default-light btn-xs"><i class="md md-backspace"></i> Back</a>
	  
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
                {!! Form::open(array('url' => array('admin/areas/addareas'),'class'=>'form-horizontal padding-15','name'=>'addareas_form','id'=>'addareas_form','role'=>'form','enctype' => 'multipart/form-data')) !!} 
                <input type="hidden" name="id" value="{{ isset($areas->id) ? $areas->id : null }}">



                    
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Title</label>
                    <div class="col-sm-9">
                        <input type="text" name="title" id="title" value="{{ isset($areas->title) ? $areas->title : old('title') }}" class="form-control">
                    </div>
                </div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Slug</label>
                    <div class="col-sm-9">
                        <input type="text" name="slug" id="slug" value="{{ isset($areas->slug) ? $areas->slug : old('slug') }}" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Sub Title</label>
                    <div class="col-sm-9" style="padding: 0;">
                        
                            <input type="text" name="heading" id="heading" value="{{ isset($areas->sub_title) ? $areas->sub_title : old('sub_title') }}" class="form-control">
                        </div>
                    </div>

              
				    <div class="form-group">
                        <label for="" class="col-sm-3 control-label">Name</label>
                        <div class="col-sm-9" style="padding: 0;">
                            
                                <input type="text" name="name" id="name" value="{{ isset($areas->name) ? $areas->name : old('name') }}" class="form-control">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="" class="col-sm-3 control-label">City</label>
                            <div class="col-sm-9">
                                <input type="text" name="city" id="city" value="{{ isset($areas->city) ? $areas->city : old('city') }}" class="form-control">
                            </div>
                        </div>
    
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Developer</label>
                    <div class="col-sm-9">
                        <input type="text" name="developer" id="developer" value="{{ isset($areas->developer) ? $areas->developer : null }}" class="form-control">
                    </div>
                </div>
				
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Created</label>
                    <div class="col-sm-9">
                        <input type="text" name="Created" id="Created" value="{{ isset($areas->Created) ? $areas->Created : null }}" class="form-control">
                    </div>
                </div>
   <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Upload</label>
                    <div class="col-sm-9">
                        <input type="text" name="Upload" id="Upload" value="{{ isset($areas->Upload) ? $areas->Upload : null }}" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Description</label>
                    <div class="col-sm-9">
                        
						<textarea name="descriptions" class="form-control">{{ isset($areas->descriptions) ? stripslashes($areas->descriptions) : old('descriptions') }}</textarea>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label" for="usr">Seo Title:</label>
                    <div class="col-sm-9">
                    <input name="seo_title" value="{{ isset($areas->seo_title) ? $areas->seo_title : old('seo_title') }}" type="text" class="form-control" />
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="usr">Seo keywork:</label>
                    <div class="col-sm-9">
                    <input name="seo_keywork" value="{{ isset($areas->seo_keywork) ? $areas->seo_keywork : old('seo_keywork') }}" type="text" class="form-control" />
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label" for="pwd">Seo Description:</label>
                    <div class="col-sm-9">
                    <textarea class="form-control" name="seo_description">{{ isset($areas->seo_description) ? $areas->seo_description : old('seo_description') }}</textarea>
                    </div>
                  </div> 
               
              <hr>
              <div class="form-group">
                  <div class="col-md-offset-3 col-sm-9 ">
                      <button type="submit" class="btn btn-primary">{{ isset($areas->title) ? 'Assign' : 'Add page' }}</button>
                       
                  </div>
				 
              </div>
				  
                 
            
                
                {!! Form::close() !!} 
            </div>
        </div>
   
    
</div>

<script>CKEDITOR.replace('descriptions');</script>
<script>

$("#title").keyup(function(){
    var Text = $(this).val();
    Text = Text.toLowerCase();
    Text = Text.replace(/[^a-zA-Z0-9]+/g,'-');
	
	//alert('sdasdaas');
    $("#slug").val(Text);        
});
</script>

@endsection