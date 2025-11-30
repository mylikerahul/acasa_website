@extends("admin.admin_app")

@section("content")

<div id="main">
	<div class="page-header">
		<h2> {{ isset($cat->location) ? 'Edit: '. $cat->location : 'Add Location' }}</h2>
		
		<a href="{{ URL::to('admin/location') }}" class="btn btn-default-light btn-xs"><i class="md md-backspace"></i> Back</a>
	  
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
                {!! Form::open(array('url' => array('admin/location/addlocation'),'class'=>'form-horizontal padding-15','name'=>'category_form','id'=>'category_form','role'=>'form','enctype' => 'multipart/form-data')) !!} 
                <input type="hidden" name="id" value="{{ isset($cat->id) ? $cat->id : null }}">

                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Location</label>
                      <div class="col-sm-9">
                       <select name="country_location" class="form-control">
<option value="">Seelct Country</option>
<option value="International" {{ ((isset($cat->country_location) && $cat->country_location== 'International')? "selected":"") }}>International</option>
<option value="India" {{ ((isset($cat->country_location) && $cat->country_location== 'India')? "selected":"") }}>India</option>
                       </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Location</label>
                      <div class="col-sm-9">
                        <input type="text" name="location" id="location" value="{{ isset($cat->location) ? $cat->location : null }}" class="form-control">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Category Slug</label>
                    <div class="col-sm-9">
                        <input type="text" name="slug" id="slug" value="{{ isset($cat->slug) ? $cat->slug : null }}" class="form-control">
                    </div>
                </div>
                
                <hr>
                <div class="form-group">
                    <div class="col-md-offset-3 col-sm-9 ">
                    	<button type="submit" class="btn btn-primary">{{ isset($cat->id) ? 'Edit Location ' : 'Add Location' }}</button>
                         
                    </div>
                </div>
                
                {!! Form::close() !!} 
            </div>
        </div>
   
    
</div>
<script>

$("#location").keyup(function(){
    var Text = $(this).val();
    Text = Text.toLowerCase();
    Text = Text.replace(/[^a-zA-Z0-9]+/g,'-');
	
	//alert('sdasdaas');
    $("#slug").val(Text);        
});
</script>
@endsection