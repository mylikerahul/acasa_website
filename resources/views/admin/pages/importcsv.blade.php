@extends("admin.admin_app")
@section("content")
 <script src="https://cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
<div id="main">
            <ul class="list list-inline quick_links">
        <li><span><em>Quick Links - </em></span></li>
        <li class="{{classActivePath('featuredproperties')}}"><a href="{{ URL::to('admin/featuredproperties') }}">Featured property</a></li>
        <li class="{{classActivePath('types')}}"><a href="{{ URL::to('admin/types') }}">Property Types</a></li>
        <li class="{{classActivePath('contact_us_list')}}"><a href="{{ URL::to('admin/contact_us_list') }}">Inquired User List </a></li>
        <li class="{{classActivePath('create-property')}}"><a href="{{ URL::to('create-property') }}">Add property</a></li>
        <li class="{{classActivePath('importproperties')}}"><a href="{{ URL::to('admin/importproperties') }}">Add Bulk Properties</a></li>
		</ul>
		<div class="clearfix"></div>
	<div class="page-header">
		<h2> Import Properties</h2>
		<a href="{{ URL::to('admin/testimonials') }}" class="btn btn-default-light btn-xs"><i class="md md-backspace"></i> Back</a>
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
	 @if(Session::has('message'))
		<div class="alert alert-success">
		<button type="button" class="close" data-dismiss="alert" aria-label="Close">
		<span aria-hidden="true">&times;</span></button>
		{{ Session::get('message') }}
		</div>
	@endif
   	<div class="panel panel-default">
            <div class="panel-body">
                <a href="{{ url('/')}}/public/uploads/csv/property-csv-format.csv" class="btn btn-primary pull-right" download>Download csv format</a><br/>
                <hr/>
                <form action="{{url('admin/importproperties/import')}}" method="post" enctype="multipart/form-data">
                <!-- {!! Form::open(array('url' => array('admin/uploadFile'),'class'=>'form-horizontal padding-15','name'=>'addtestimonial_form','id'=>'addtestimonial_form','role'=>'form','enctype' => 'multipart/form-data')) !!} 
 -->

               {{ csrf_field() }}
                  
                
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Attach File In CSV </label>
                    <div class="col-sm-9">
						<!--<div class="col-sm-3">
							<select name="property_type" class="form-control required">
								<option value="international">International</option>
								<option value="india">India</option>
							</select>
						</div>
						<div class="col-sm-6">
							<input type="file" name="imported-file" id="imported-file"  class="form-control" />
						</div>
						<div class="col-sm-3">
							<button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-upload" aria-hidden="true"></i> Import CSV</button>
						</div>-->
						<div class="col-sm-3">
							<select name="country" class="form-control required">
							    @foreach($countries as $country)
							        <option value="{{ $country->id }}">{{ $country->name}}</option>
							    @endforeach
								
							</select>
						</div>
						<div class="col-sm-6">
							<input type="file" name="csvfile" id="imported-file"  class="form-control" />
						</div>
						<div class="col-sm-3">
							<button type="submit" name="submit" class="btn btn-primary"><i class="fa fa-upload" aria-hidden="true"></i> Import CSV</button>
						</div>
                    </div>
                </div>               
                {!! Form::close() !!} 
				<br />
				<br />
				<br />
				<br />
				<br />
            </div>
        </div>
   
    
</div>

<script>
                        CKEDITOR.replace( 'editor1' );
                </script>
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