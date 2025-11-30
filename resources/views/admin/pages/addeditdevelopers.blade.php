@extends("admin.admin_app")
@section("content")
</div>
<script src="https://cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<div id="main">
    <div class="container-fluid">
	<div class="page-header">
	    <div class="pull-left">
		    <h2> Developer</h2>
		</div>
		<div class="pull-right mt-20">
		    <div class="btn-group" role="group" aria-label="Basic example">
		        <a href="{{ URL::to('admin/inddeveloper') }}" class="btn btn-default-light go_btn no_border color_whil"><i class="md md-backspace"></i> Back</a>
		        @if(!empty($testimonial->id))
                <button type="button" onclick="change_status('{{ $testimonial->id }}','0','developer')" class="btn {{($testimonial->status == 0) ? 'color-red': ''}} go_btn no_border color_while">CRM</button>
                <button type="button" onclick="change_status('{{ $testimonial->id }}','1','developer')" class="btn {{($testimonial->status == 1) ? 'color-green': ''}} go_btn no_border color_while">WEB</button>
				@if(has_permission('user_delete'))
					<a class="btn color-red go_btn no_border color_while" href="{{ url('admin/users/delete/'.Crypt::encryptString($testimonial->id)) }}" onclick="return confirm('Are you sure? You will not be able to recover this user and related properties data.')"><i class="md md-delete"></i> Delete</a>
				@endif
				@endif
            </div>
        </div>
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
  <div class="clearfix"></div>
  <div class="container-fluid">
        <ul class="nav nav-tabs">
            <li class="@if(session()->has('tab')){{ (session()->get('tab') == 'details_info')? 'active'  : '' }}@else {{'active'}}@endif"><a data-toggle="tab" href="#details_info">Details | info</a></li>
            <li class="@if(session()->has('tab')){{ (session()->get('tab') == 'projects')? 'active'  : '' }}@endif"><a data-toggle="tab" href="#projects">Projects</a></li>
            <li class="@if(session()->has('tab')){{ (session()->get('tab') == 'properties')? 'active'  : '' }}@endif"><a data-toggle="tab" href="#properties">Properties</a></li>
        </ul>
        <div class="tab-content w-100 p-0 border">
            <div id="details_info" class="tab-pane p-10 fade @if(session()->has('tab')){{ (session()->get('tab') == 'details_info')? 'active'  : '' }}@else {{'in active'}}@endif">
                <div class="w-100 p-0"> 
                    <div class="row"> 
        {!! Form::open(array('url' => array('admin/inddeveloper/adddeveloper'),'class'=>'form-horizontal','name'=>'addtestimonial_form','id'=>'addtestimonial_form','role'=>'form','enctype' => 'multipart/form-data')) !!} 
        <div class="white_container w-100">
            <input type="hidden" name="id" value="{{ isset($testimonial->id) ? $testimonial->id : null }}">
                <div class="col-sm-6">
                    <div class="w-100 border-bottom mb-20"><strong>Developer Details</strong></div>
                    <div class="form-group">
                        <label for="" class="col-sm-3 control-label">Name of the Developer</label>
                        <div class="col-sm-9">
                            <input type="text" name="name" value="{{ isset($testimonial->name) ? $testimonial->name : old('name') }}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="" class="col-sm-3 control-label">Year established</label>
                        <div class="col-sm-9">
                            <input type="text" name="year_established" value="{{ (!empty($testimonial->year_established)) ? $testimonial->year_established : old('year_established') }}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="" class="col-sm-3 control-label">Country of Origin</label>
                        <div class="col-sm-9">
                            <input type="text" name="country" value="{{ (!empty($testimonial->country)) ? $testimonial->country : old('country') }}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="" class="col-sm-3 control-label">Chairman/CEO name</label>
                        <div class="col-sm-9">
                            <input type="text" name="ceo_name" value="{{ isset($testimonial->ceo_name) ? $testimonial->ceo_name : old('ceo_name') }}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="" class="col-sm-3 control-label">Website</label>
                        <div class="col-sm-9">
                            <input type="text" name="website" value="{{ (!empty($testimonial->website)) ? $testimonial->website : old('website') }}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="" class="col-sm-3 control-label">Responsible Agent</label>
                        <div class="col-sm-9">
                            <input type="text" name="responsible_agent" value="{{ (!empty($testimonial->responsible_agent)) ? $testimonial->responsible_agent : old('responsible_agent') }}" class="form-control">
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
                    <!--
                    <div class="form-group">
                        <label for="" class="col-sm-3 control-label">Address</label>
                        <div class="col-sm-9">                        
                            <textarea name="address" class="form-control">{{ isset($testimonial->address) ? stripslashes($testimonial->address) : null }}</textarea>
                        </div>
                    </div>
                     <div class="form-group">
                        <label for="" class="col-sm-3 control-label">Total Project</label>
                        <div class="col-sm-9">                        
                    <input type="text" name="total_project" value="{{ isset($testimonial->total_project) ? $testimonial->total_project : null }}" class="form-control">
                        </div>
                    </div>
    
                     <div class="form-group">
                        <label for="" class="col-sm-3 control-label">Total Project With us</label>
                        <div class="col-sm-9">                        
                    <input type="text" name="total_project_withus" value="{{ isset($testimonial->total_project_withus) ? $testimonial->total_project_withus : null }}" class="form-control">
                        </div>
                    </div>
    
                    <div class="form-group">
                        <label for="" class="col-sm-3 control-label">Total Url</label>
                        <div class="col-sm-9">                        
                            <input type="text" name="total_url" value="{{ isset($testimonial->total_url) ? $testimonial->total_url : null }}" class="form-control">
                        </div>
                    </div> -->
                </div>
                <div class="col-sm-6">
                    <div class="w-100 ml-15">
                    <div class="w-100 border-bottom mb-20"><strong>Developer Logo</strong></div>
                    <p>Dimensions:482W/334H</p>
                    <div class="form-group pl-15">
                        <div class="media">
                            <div class="media-left">
                                @if(isset($testimonial->image))
									<img class="img-responisve img-thumbnail" src="{{ URL::asset('public/upload/developers/'.$testimonial->image.'.jpg') }}" width="210" alt="{{(!empty($testimonial->name))? $testimonial->name : ''}}">
								@else
								    <img class="img-responisve img-thumbnail" src="{{ URL::asset('public/upload/no-image.png') }}" width="210" alt="{{(!empty($testimonial->name))? $testimonial->name : ''}}">
								@endif
								                                
                            </div>
                            <p>Width:210px.</p>
                            <p>Max File Size: 5MB. Filetypes allowed: JPG y PNG.</p>
                            <div class="media-body media-middle">
                                <input type="file" name="t_user_image" class="filestyle"> 
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="col-sm-6">
                        <div class="col-sm-12">
                            <div class="w-100 border-bottom mb-20"><strong>Description</strong></div>
                            </div>
                        <div class="col-sm-12">
                            <textarea name="informations" class="form-control">{{ isset($testimonial->informations) ? stripslashes($testimonial->informations) : old('informations') }}</textarea>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="w-100 border-bottom mb-20"><strong>Seo Preview</strong></div>
    					<div class="form-group">
    						<label class="col-sm-3 control-label ml-0">Seo Title:</label>
    						<div class="col-sm-9">
    						    <input name="seo_title" value="{{ isset($testimonial->seo_title) ? $testimonial->seo_title : old('seo_title') }}" type="text" class="form-control" />
    					    </div>
    					</div>
    					<div class="form-group">
    						<label class="col-sm-3 control-label ml-0">Seo keyword:</label>
    						<div class="col-sm-9">
    						    <textarea name="seo_keywork" rows="6" class="form-control">{{ isset($testimonial->seo_keywork) ? $testimonial->seo_keywork : old('seo_keywork') }}</textarea>
    						</div>
    					</div>
    					<div class="form-group">
    					  <label class="col-sm-3 control-label ml-0">Seo Description:</label>
    					  <div class="col-sm-9">
    					    <textarea class="form-control" rows="8" name="seo_description">{{ isset($testimonial->seo_description) ? $testimonial->seo_description : old('seo_description') }}</textarea>
    					  </div>
    					</div>
                    </div>
                </div>
        </div>
        <div class="clearfix"></div>
        <div class="gray_bg w-100 ml-15 mt-20"><button type="submit" class="btn color-gray go_btn">Save developer</button> &nbsp; <button class="btn color-gray go_btn">Go back</button></div>
        {!! Form::close() !!} 
   </div>
                </div>
            </div>
           
           
           
      
<script>CKEDITOR.replace('informations');</script>
<script>
    //change status
    function change_status(pid, status,type){
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/update_status',
               data:{
                   "pid" : pid,
                   "status" : status,
                   "type"   : type,
                   "_token": "{!! csrf_token() !!}"
                   },
               success:function(res){
                  //alert(res);
                  location.reload();
               }
            });
    }
</script>
@endsection