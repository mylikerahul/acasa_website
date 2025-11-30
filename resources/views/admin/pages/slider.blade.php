@extends("admin.admin_app")
@section("content")
<div id="main">
    @if(has_permission('control_read'))
    <ul class="list list-inline quick_links">
        <li><span><em>Quick Links - </em></span></li>
        <li class="{{classActivePath('transaction')}}"><a href="{{ URL::to('admin/website') }}"><i class="fa fa-users"></i>Website Control</a></li>
        <li class="{{classActivePath('blocks')}}"><a href="{{ URL::to('admin/blocks') }}"><i class="fa fa-sliders"></i>Website Blocks</a></li>
        <li class="{{classActivePath('slider')}}"><a href="{{ URL::to('admin/slider') }}"><i class="fa fa-sliders"></i>Home Slider</a></li>
        <li class="{{classActivePath('menulist')}}"><a href="{{ URL::to('admin/menulist') }}">Menu</a></li>
    </ul>
    @endif
	<div class="page-header">
		<h2>Slides Management</h2>
	</div>
	@if(Session::has('flash_message'))
	<div class="alert alert-success">
		<button type="button" class="close" data-dismiss="alert" aria-label="Close">
		<span aria-hidden="true">&times;</span></button>
			{{ Session::get('flash_message') }}	</div>
	@endif	    {!! Form::open(array('url' => array('admin/slider/'),'role'=>'form','enctype' => 'multipart/form-data')) !!}
	<input type="hidden" name="india_id" value="{{ isset($india->id) ? $india->id : null }}">
	<input type="hidden" name="international_id" value="{{ isset($international->id) ? $international->id : null }}">
	<div class="panel panel-default panel-shadow">
	<h4 class="headline pl-18">For India Home Page</h4>
	<div class="col-sm-5">
	@if(has_permission('control_update'))
	<div class="panel panel-default panel-shadow panel-padding">
	<h4 class="headline">Property Slider</h4>
	<div class="form-group">
	    
	<label class="radio-inline">
	<input type="radio" name="india_active" value="property" <?php if(!empty($india->slider_category)){ echo ($india->slider_category =='property')? 'checked':'';} ?>>Default</label>
	</div>
	
	<div class="form-group">
	<label class="control-label">Property Id's</label>
	<select name="india_property_ids[]" class="form-control multi" multiple="multiple">
	@if(!empty($ind_prop))
		@foreach($ind_prop as $i => $pro)
			@if(!empty($india->property_ids))
				@if(strpos($india->property_ids, ',') !== false )
					<?php $selected = explode(",",$india->property_ids); ?>
					@if(in_array($pro->id, $selected))
						<option value="{{$pro->id}}" selected>{{$pro->id}}</option>
					@else
						<option value="{{$pro->id}}">{{$pro->id}}</option>
					@endif
				@else
					<option value="{{$pro->id}}" {{(!empty($pro->id == $india->property_ids))? 'selected' : ''}}>{{$pro->id}}</option>
				@endif
			@else
				<option value="{{$pro->id}}">{{$pro->id}}</option>
			@endif
		@endforeach
	@endif	
	</select>
	</div>
	<div class="clearfix"></div>
	
	</div>
	<div class="clearfix"></div>
	<div class="panel panel-default panel-shadow panel-padding">
	<h4 class="heading">Video Slider</h4>
	<div class="form-group">
	<label class="radio-inline">
	<input type="radio" name="india_active" value="video" <?php if(!empty($india->slider_category)){ echo ($india->slider_category =='video')? 'checked':'';} ?>>Default</label>
	</div>
	<div class="form-group">
	<label for="" class="col-sm-12 control-label">URL</label>
	<div class="col-sm-12">
	<input type="text" name="india_iframe" class="form-control" value="{{ isset($india->url) ? $india->url : null }}">
	</div>
	</div>
	<div class="clearfix"></div>
	</div>
	
	@else
				<div class="text-center">
				<em>Permission Denide.</em>
				</div>
				@endif
	</div>
	<div class="col-sm-7">
	<div class="panel panel-default panel-shadow">
	<div class="col-sm-12">
	<div class="page-header">
	<h3 class="text-center">Image Slider</h3>
	</div>
	@if(has_permission('control_update'))
	<div class="pull-left">
	    <label class="radio-inline">
	    <input type="radio" name="india_active" value="image" <?php if(!empty($india->slider_category)){ echo ($india->slider_category =='image')? 'checked':'';}else{ echo 'checked'; } ?>>Default</label>
	</div>
	@endif
	@if(has_permission('control_create'))
    	<div class="pull-right">
    	    <a href="{{URL::to('admin/slider/addslide')}}" class="btn btn-primary">Add Slide <i class="fa fa-plus"></i></a>
    	</div>
	@endif
	</div>
	<div class="clearfix"></div>
			<div class="panel-body">
			    @if(has_permission('control_read'))
					<table id="data-table-1" class="table table-striped table-hover dt-responsive" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th>Image</th>
								<th>Name</th>
								<th>Page For</th>
								<th class="text-center width-100">Action</th>
							</tr>
						</thead>
						<tbody>
							@foreach($allslider as $i => $slide)
							   <tr>
								<td> @if($slide->image_name)
										<img src="{{ URL::asset('public/upload/slides/'.$slide->image_name.'.jpg') }}" width="100" alt="">
									@endif</td>
								<td>{{ $slide->slider_title }}</td>
								<td>{{ $slide->slider_category }}</td>              
								<td class="text-center">
									<div class="btn-group">
									<button type="button" class="btn btn-default-dark dropdown-toggle" data-toggle="dropdown" aria-expanded="false">Actions <span class="caret"></span>
									</button>
									<ul class="dropdown-menu dropdown-menu-right" role="menu">
									    @if(has_permission('control_update'))
										<li><a href="{{ url('admin/slider/addslide/'.Crypt::encryptString($slide->id)) }}"><i class="md md-edit"></i> Edit Editor</a></li>
										@endif
										@if(has_permission('control_delete'))
										<li><a href="{{ url('admin/slider/delete/'.Crypt::encryptString($slide->id)) }}"><i class="md md-delete"></i> Delete</a></li>
										@endif
									</ul>
									</div>
									</td>
							</tr>
						   @endforeach
						   </tbody>
					</table>
					@else
                        <table class="table table-striped table-hover dt-responsive" cellspacing="0" width="100%">
                            <tr>
                                <td align="center">
                                   <em>Permission denide</em>
                               </td>
                            </tr>
                        </table>
                    @endif
				</div>
				</div>
				</div>
				<div class="clearfix"></div>
				<hr />
				<div class="clearfix"></div>
				<h4 class="headline  pl-18">For International Home page</h4>
				<div class="col-sm-5">
				@if(has_permission('control_update'))
				<div class="panel panel-default panel-shadow panel-padding">
				<h4 class="headline">Property Slider</h4>
				<div class="form-group">
			    
				<label class="radio-inline">
				<input type="radio" name="international_active" value="property" <?php if(!empty($international->slider_category)){ echo ($international->slider_category =='property')? 'checked':'';} ?>>Default</label>
				</div>
				<div class="form-group">
				<label class="control-label">Property Id's</label>
				<select name="international_property_ids[]" class="form-control multi" multiple="multiple">
					@if(!empty($inter_prop))	
						@foreach($inter_prop as $i => $pro1)
							@if(!empty($international->property_ids))
								@if(strpos($international->property_ids, ',') !== false)
									<?php $selected = explode(",",$international->property_ids); ?>
									@if(in_array($pro1->id, $selected))
										<option value="{{$pro1->id}}" selected>{{$pro1->id}}</option>
									@else
										<option value="{{$pro1->id}}">{{$pro1->id}}</option>
									@endif
								@else
									<option value="{{$pro1->id}}" {{(!empty($pro1->id == $international->property_ids))? 'selected' : ''}}>{{$pro1->id}}</option>
								@endif
							@else
								<option value="{{$pro1->id}}">{{$pro1->id}}</option>
							@endif
						@endforeach
					@endif
				</select>
				</div>
				<div class="clearfix"></div>
				</div>
				<div class="clearfix"></div>
				<div class="panel panel-default panel-shadow panel-padding">
				<h4 class="heading">Video Slider</h4>
				<div class="form-group">
				<label class="radio-inline">
				<input type="radio" name="international_active" value="video" <?php if(!empty($international->slider_category)){ echo ($international->slider_category =='video')? 'checked':'';} ?>>Default</label>
				</div>
				<div class="form-group">
				<label for="" class="col-sm-12 control-label">URL</label>
				<div class="col-sm-12">
				<input type="text" name="international_iframe" class="form-control" value="{{ isset($international->url) ? $international->url : null }}">
				</div>
				</div>
				<div class="clearfix"></div>
				</div>
				@else
				<div class="text-center">
				<em>Permission Denide.</em>
				</div>
				@endif
				</div>
				<div class="col-sm-7">
				<div class="panel panel-default panel-shadow">
				<div class="col-sm-12">
				<div class="page-header">
				<h4 class="heading">Image Slider</h4>
				</div>
				@if(has_permission('control_update'))
				<div class="pull-left">
				<label class="radio-inline">
				<input type="radio" name="international_active" value="image" <?php if(!empty($international->slider_category)){ echo ($international->slider_category =='image')? 'checked':'';}else{echo 'checked';} ?>>Default</label>
				</div>
				@endif
				@if(has_permission('control_create'))
				<div class="pull-right">
				<a href="{{URL::to('admin/slider/addslide')}}" class="btn btn-primary">Add Slide <i class="fa fa-plus"></i></a>
				</div>
				@endif
				</div>
				<div class="clearfix"></div>
				<div class="panel-body">
				<table id="data-table" class="table table-striped table-hover dt-responsive" cellspacing="0" width="100%">
				<thead>
				<tr>
				<th>Image</th>
				<th>Name</th>
				<th>Page For</th>
				<th class="text-center width-100">Action</th>
				</tr>
				</thead>
				<tbody>
				@foreach($allslider1 as $i => $slide)
				<tr>
				<td>
				@if($slide->image_name)
					<img src="{{ URL::asset('public/upload/slides/'.$slide->image_name.'.jpg') }}" width="100" alt="">
				@endif</td>
				<td>{{ $slide->slider_title }}</td>
				<td>{{ $slide->slider_category }}</td>
				<td class="text-center">
				<div class="btn-group">
				<button type="button" class="btn btn-default-dark dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
				Actions <span class="caret"></span>
				</button>
				<ul class="dropdown-menu dropdown-menu-right" role="menu">
				    @if(has_permission('control_update'))
				<li><a href="{{ url('admin/slider/addslide/'.Crypt::encryptString($slide->id)) }}"><i class="md md-edit"></i> Edit Editor</a></li>
				@endif
				@if(has_permission('control_delete'))
				<li><a href="{{ url('admin/slider/delete/'.Crypt::encryptString($slide->id)) }}"><i class="md md-delete"></i> Delete</a></li>
				@endif
				</ul>
				</div>
				</td>
				</tr>
				@endforeach
				</tbody>
				</table>
				</div>
				</div>
				</div>
				<div class="clearfix"></div>
				<hr>
				<div class="pull-right panel-padding">
				<div class="form-group">
				@if(has_permission('control_update'))
				<button type="submit" class="btn btn-primary">Save All Changes</button>
				@endif
				</div>
				</div>
				<div class="clearfix"></div>
	</div>		{!! Form::close() !!} </div>
@endsection
</script>