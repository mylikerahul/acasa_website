@extends("admin.admin_app")
   @section("content")

<div id="main">
        <ul class="list list-inline quick_links">
        <li><span><em>Quick Links - </em></span></li>
        <li class="{{classActivePath('transaction')}}"><a href="{{ URL::to('admin/website') }}"><i class="fa fa-users"></i>Website Control</a></li>
        <li class="{{classActivePath('blocks')}}"><a href="{{ URL::to('admin/blocks') }}"><i class="fa fa-sliders"></i>Website Blocks</a></li>
        <li class="{{classActivePath('slider')}}"><a href="{{ URL::to('admin/slider') }}"><i class="fa fa-sliders"></i>Home Slider</a></li>
        <li class="{{classActivePath('menulist')}}"><a href="{{ URL::to('admin/menulist') }}">Menu</a></li>
        <li class="{{classActivePath('submenulist')}}"><a href="{{ URL::to('admin/submenulist') }}">Sub Menu</a></li>
    </ul>
	<div class="page-header">
		<h2> {{ isset($user->label) ? 'Edit: '. $user->label : 'Add Menu' }}</h2>
		
		<a href="{{ URL::to('admin/menulist') }}" class="btn btn-default-light btn-xs"><i class="md md-backspace"></i> Back</a>
	  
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
                {!! Form::open(array('url' => array('admin/submenu/addsubmenu'),'class'=>'form-horizontal padding-15','name'=>'user_form','id'=>'user_form','role'=>'form','enctype' => 'multipart/form-data')) !!} 
                <input type="hidden" name="id" value="{{ isset($user->id) ? $user->id : null }}">   

<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Category For</label>
                    <div class="col-sm-9">
                <select id="property_zone" name="property_zone" class="selectpicker show-tick form-control" data-live-search="false">
                  <option value="">Select Caegory</option>
                 
             <option value="India" @if(old('property_zone')=='India') selected @endif>India</option>
                      <option value="International" @if(old('property_zone')=='International') selected @endif>International</option>
                </select>
            </div>
            </div>


                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Menu Name</label>
                    <div class="col-sm-9">
                <select id="proeprty-type" name="parent" class="selectpicker show-tick form-control" data-live-search="false">
                  <option value="">Main Menu</option>
                  @foreach($menus as $type)
            <option value="{{$type->id}}"{{ ((isset($user->parent) && $user->parent== $type->id)? "selected":"") }}>{{$type->name}}</option>
                  @endforeach
                </select>
            </div>
            </div>

          <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Property Type</label>
                    <div class="col-sm-9">
                <select id="proeprty-type" name="property_type[]" class="selectpicker show-tick form-control" data-live-search="false" multiple="multiple">
                  <option value="">Select Property Type</option>
                  @foreach($alltypes as $type)
            <option value="{{$type->slug}}"{{ ((isset($user->property_type) && $user->property_type== $type->slug)? "selected":"") }}>{{$type->types}}</option>
                  @endforeach
                </select>
            </div>
            </div>

                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Custom Menu</label>
                    <div class="col-sm-9">
                        <input type="text" name="label" value="{{ isset($user->label) ? $user->label : null }}" class="form-control">
                    </div>
                </div> 

                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Link</label>
                    <div class="col-sm-9">
                        <input type="text" name="link" value="{{ isset($user->link) ? $user->link : null }}" class="form-control">
                    </div>
                </div>

                

                <div class="form-group">
                    <label for="avatar" class="col-sm-3 control-label">Upload Image</label>
                    <div class="col-sm-9">
                        <div class="media">
                            <div class="media-left">
                                @if(isset($user->image_icon))
                                 
                                    <img src="{{ URL::asset('upload/menu/'.$user->image_icon.'-s.jpg') }}" width="80" alt="person">
                                @endif
                                                                
                            </div>
                            <div class="media-body media-middle">
                                <input type="file" name="image_icon" class="filestyle"> 
                            </div>
                        </div>
    
                    </div>
                </div>
				         
 <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Price</label>
                    <div class="col-sm-9">
                        <input type="text" name="price" value="{{ isset($user->price) ? $user->link : null }}" class="form-control">
                    </div>
                </div>
                 <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Title</label>
                    <div class="col-sm-9">
                        <input type="text" name="title" value="{{ isset($user->title) ? $user->title : null }}" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Bed Rooms</label>
                    <div class="col-sm-9">
                        <input type="text" name="bedrooms" value="{{ isset($user->bedrooms) ? $user->bedrooms : null }}" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Block</label>
                    <div class="col-sm-9">
                <select id="proeprty-type" name="block[]" class="selectpicker show-tick form-control" data-live-search="false" multiple="multiple">
                  <option value="">Select Block</option>
                  @foreach($blocks as $block)
            <option value="{{$block->slug}}"{{ ((isset($user->block) && $user->block== $block->slug)? "selected":"") }}>{{$block->title}}</option>
                  @endforeach
                </select>
            </div>
            </div>
                 <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Location</label>
                    <div class="col-sm-9">
                <select id="proeprty-type" name="location[]" class="selectpicker show-tick form-control" data-live-search="false" multiple="multiple">
                  <option value="">Select Location</option>
                  @foreach($locations as $location)
            <option value="{{$location->location}}"{{ ((isset($user->location) && $user->location== $block->slug)? "selected":"") }}>{{$location->location}}</option>
                  @endforeach
                </select>
            </div>
            </div>
                 

                <hr>
                <div class="form-group">
                    <div class="col-md-offset-3 col-sm-9 ">
                    	<button type="submit" class="btn btn-primary">{{ isset($user->label) ? 'Edit Menu' : 'Add Menu' }}</button>
                         
                    </div>
                </div>
                
                {!! Form::close() !!} 
            </div>
        </div>
   
    
</div>

@endsection