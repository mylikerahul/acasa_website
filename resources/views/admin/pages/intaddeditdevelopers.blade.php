@extends("admin.admin_app")
@section("content")
</div>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<div id="main">
    <div class="container-fluid">
	<div class="page-header">
		<h2>Edit Developer</h2>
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
   </div>
   	<div class="panel panel-default">
            <div class="panel-body">
                {!! Form::open(array('url' => array('admin/intdeveloper/adddeveloper'),'class'=>'form-horizontal padding-15','name'=>'addtestimonial_form','id'=>'addtestimonial_form','role'=>'form','enctype' => 'multipart/form-data')) !!} 
                <input type="hidden" name="id" value="{{ isset($testimonial->id) ? $testimonial->id : null }}">
                  
                
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Name</label>
                    <div class="col-sm-9">
                        <input type="text" name="name" value="{{ isset($testimonial->name) ? $testimonial->name : old('name') }}" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Ceo Name</label>
                    <div class="col-sm-9">
                        <input type="text" name="ceo_name" value="{{ isset($testimonial->ceo_name) ? $testimonial->ceo_name : old('ceo_name') }}" class="form-control">
                    </div>
                </div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Email</label>
                    <div class="col-sm-9">                        
				<input type="text" name="email" value="{{ isset($testimonial->email) ? $testimonial->email : old('email') }}" class="form-control">
                    </div>
                </div>
				 <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Mobile</label>
                    <div class="col-sm-9">                        
                <input type="text" name="mobile" value="{{ isset($testimonial->mobile) ? $testimonial->mobile : old('mobile') }}" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Address</label>
                    <div class="col-sm-9">                        
                        <textarea name="address" class="form-control">{{ isset($testimonial->address) ? stripslashes($testimonial->address) : old('address') }}</textarea>
                    </div>
                </div>
                 <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Total Project</label>
                    <div class="col-sm-9">                        
                <input type="text" name="total_project" value="{{ isset($testimonial->total_project) ? $testimonial->total_project : old('total_project') }}" class="form-control">
                    </div>
                </div>

                 <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Total Project With us</label>
                    <div class="col-sm-9">                        
                <input type="text" name="total_project_withus" value="{{ isset($testimonial->total_project_withus) ? $testimonial->total_project_withus : old('total_project_withus') }}" class="form-control">
                    </div>
                </div>

         <div class="form-group">
            <label for="" class="col-sm-3 control-label">Total Url</label>
            <div class="col-sm-9">                        
        <input type="text" name="total_url" value="{{ isset($testimonial->total_url) ? $testimonial->total_url : old('total_url') }}" class="form-control">
            </div>
        </div>

<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Informations</label>
                    <div class="col-sm-9">                        
                        <textarea name="informations" class="form-control">{{ isset($testimonial->informations) ? stripslashes($testimonial->informations) : old('informations') }}</textarea>
                    </div>
                </div>
                
                 
				<div class="form-group">
                    <label for="avatar" class="col-sm-3 control-label">Upload Image</label>
                    <div class="col-sm-9">
                        <div class="media">
                            <div class="media-left">
                                @if(isset($testimonial->image))
                                 
									<img src="{{ URL::asset('upload/developers/'.$testimonial->image.'.webp') }}" width="100" alt="person">
								@endif
								                                
                            </div>
                            <div class="media-body media-middle">
                                <input type="file" name="t_user_image" class="filestyle"> 
                            </div>
                        </div>
	
                    </div>
                </div>
				
				  
                 
                <hr>
                <div class="form-group">
                    <div class="col-md-offset-3 col-sm-9 ">
                    	<button type="submit" class="btn btn-primary">{{ isset($testimonial->name) ? 'Edit Developer' : 'Add Developer' }}</button>
                         
                    </div>
                </div>
                
                {!! Form::close() !!} 
            </div>
        </div>
   
    
</div>

@endsection