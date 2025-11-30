@extends("admin.admin_app")

@section("content")
 <script src="https://cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
 
 <style>
 .d-hide, .chat_attachment_container{display: none;}
 </style>
<div id="main">
	<div class="page-header">
		<h2> {{ isset($leads->name) ? 'Edit: '. $leads->name : 'Add Page' }}</h2>
		
		<a href="{{ URL::to('admin/leads') }}" class="btn btn-default-light btn-xs"><i class="md md-backspace"></i> Back</a>
	  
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
                {!! Form::open(array('url' => array('admin/leads/addlead'),'class'=>'form-horizontal padding-15','name'=>'addleads_form','id'=>'addleads_form','role'=>'form','enctype' => 'multipart/form-data')) !!} 
                <input type="hidden" name="id" value="{{ isset($leads->id) ? $leads->id : null }}">
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Title</label>
                    <div class="col-sm-9">
                        <input type="text" name="title" id="title" value="{{ isset($leads->title) ? $leads->title : old('title') }}" class="form-control">
                    </div>
                </div>
				<div class="form-group d-hide">
                    <label for="" class="col-sm-3 control-label">Slug</label>
                    <div class="col-sm-9">
                        <input type="text" name="slug" id="slug" value="{{ isset($leads->slug) ? $leads->slug : old('slug') }}" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Sub Title</label>
                    <div class="col-sm-9" style="padding: 0;">
                        
                            <input type="text" name="heading" id="heading" value="{{ isset($leads->sub_title) ? $leads->sub_title : old('sub_title') }}" class="form-control">
                        </div>
                    </div>

                <div class="form-group d-hide">
                    <label for="" class="col-sm-3 control-label">Property_Type</label>
                    <div class="col-sm-9">
                        <input type="text" name="property_id" id="property_id" value="{{ isset($leads->property_id) ? $leads->property_id : null }}" class="form-control">
                    </div>
                </div>
				 
                  
                
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Name</label>
                    <div class="col-sm-9">
                        <input type="text" name="name" id="name" value="{{ isset($leads->name) ? $leads->name : null }}" class="form-control">
                    </div>
                </div>

				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Email</label>
                    <div class="col-sm-9">
                        <input type="text" name="email" id="email" value="{{ isset($leads->email) ? $leads->email : null }}" class="form-control">
                    </div>
                </div>
				
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Phone</label>
                    <div class="col-sm-9">
                        <input type="text" name="phone" id="phone" value="{{ isset($leads->phone) ? $leads->phone : null }}" class="form-control">
                    </div>
                </div>
               
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Chat Detail</label>
                    <div class="col-sm-9">
						<?php echo str_replace('data-gtm-form-interact-field-id', 'checked data-gtm-form-interact-field-id', $leads->message) ?>
						<div class="clearfix"></div>
						<div class="w-100 p-20">
							@if(!empty($leads->attachment))
								<a class="link" target="_blank" href="{{$leads->attachment}}">Attach file </a>
							@endif
						</div>
					 </div>
                </div>

                {{-- <div class="col-sm-9" style="padding: 0;">
                    <div class="col-sm-6 ps-0">
                        <select name="category" class="form-control">				
                            <option>Select Category </option>
                            @foreach($alllead as $cat)
                                <option value="{{$cat->slug}}" {{ ((isset($leads->leads) && $leads->leads == $cat->slug)? "selected":"") }}>{{$cat->category_name}}</option>               				
                            @endforeach
                        </select>
                    </div> --}}

                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Description</label>
                    <div class="col-sm-9">
                        
						<textarea name="descriptions" class="form-control">{{ isset($leads->descriptions) ? stripslashes($leads->descriptions) : old('descriptions') }}</textarea>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label" for="usr">Seo Title:</label>
                    <div class="col-sm-9">
                    <input name="seo_title" value="{{ isset($leads->seo_title) ? $leads->seo_title : old('seo_title') }}" type="text" class="form-control" />
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="usr">Seo keywork:</label>
                    <div class="col-sm-9">
                    <input name="seo_keywork" value="{{ isset($leads->seo_keywork) ? $leads->seo_keywork : old('seo_keywork') }}" type="text" class="form-control" />
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-sm-3 control-label" for="pwd">Seo Description:</label>
                    <div class="col-sm-9">
                    <textarea class="form-control" name="seo_description">{{ isset($leads->seo_description) ? $leads->seo_description : old('seo_description') }}</textarea>
                    </div>
                  </div> 
               
              <hr>
              <div class="form-group">
                  <div class="col-md-offset-3 col-sm-9 ">
                      <button type="submit" class="btn btn-primary">{{ isset($leads->title) ? 'Assign' : 'Add page' }}</button>
                       
                  </div>
				 
              </div>
				  
                 
            
                
                {!! Form::close() !!} 
            </div>
        </div>
   
    
</div>

<script>CKEDITOR.replace('message');</script>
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