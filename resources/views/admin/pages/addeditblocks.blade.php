@extends("admin.admin_app")

@section("content")
 <script src="https://cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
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
		<h2> {{ isset($blogs->name) ? 'Edit: '. $blogs->name : 'Add Block' }}</h2>
		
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
	 @if(Session::has('flash_message'))
				    <div class="alert alert-success">
				    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
				        {{ Session::get('flash_message') }}
				    </div>
	@endif
   
   	<div class="panel panel-default">
            <div class="panel-body">
                {!! Form::open(array('url' => array('admin/blocks/addblock'),'class'=>'form-horizontal padding-15','name'=>'addtestimonial_form','id'=>'addtestimonial_form','role'=>'form','enctype' => 'multipart/form-data')) !!} 
                <input type="hidden" name="id" value="{{ isset($blogs->id) ? $blogs->id : null }}">
                  
                
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Title</label>
                    <div class="col-sm-9">
                        <input type="text" name="title" id="title" value="{{ isset($blogs->title) ? $blogs->title : old('title') }}" class="form-control">
                    </div>
                </div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Heading</label>
                    <div class="col-sm-9">
                        <input type="text" name="heading" id="heading" value="{{ isset($blogs->heading) ? $blogs->heading : old('heading') }}" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Video type for home </label>
                    <div class="col-sm-9">
                     <input type="radio" name="video_type" class="video_type" value="youtube" checked> Youtube URL  <input type="radio" name="video_type" class="video_type" value="own_upload"> Upload own video
                    </div>
                </div> 
				<div class="form-group" id="link_div">
                    <label for="" class="col-sm-3 control-label">Link Url</label>
                    <div class="col-sm-9">
                        <input type="text" name="url" id="url" value="{{ isset($blogs->url) ? $blogs->url : old('url') }}" class="form-control">
                    </div>
                </div>
                <div class="form-group" id="own_upload_div" style="display:none">
                    <label for="" class="col-sm-3 control-label">Upload video</label>
                    <div class="col-sm-9">
                        <input type="file" name="own_video_upload" id="own_video_upload" value="" class="form-control" accept="video/*">
                       
                    </div>
                </div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Choose Block Type</label>
                    <div class="col-sm-7">
                        <select name="slug" class="form-control">
                            <option value="new-home" <?php if(!empty($blogs->slug)){ echo ($blogs->slug == 'new-home')? 'selected' : ''; } ?>>New Home</option>
                            <option value="home-intro-video" <?php if(!empty($blogs->slug)){ echo ($blogs->slug == 'home-intro-video')? 'selected' : ''; } ?>>Video</option>
                            <option value="work-with-us" <?php if(!empty($blogs->slug)){ echo ($blogs->slug == 'work-with-us')? 'selected' : ''; } ?>>Work With Us</option>
                            <option value="enquire-now" <?php if(!empty($blogs->slug)){ echo ($blogs->slug == 'enquire-now')? 'selected' : ''; } ?>>Enquire Now</option>
                        </select>
                    </div>
					<div class="col-sm-2">
                        <input type="number" placeholder="block order" name="order" id="order" value="{{ isset($blogs->order) ? $blogs->order : old('order') }}" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Country</label>
                    <div class="col-sm-9">
                        <select name="country" class="form-control">
                            <option value="India" <?php echo ((!empty($blogs->country))=='India') ? 'selected':'' ?>> India</option>
                            <option value="Dubai" <?php echo ((!empty($blogs->country))=='Dubai') ? 'selected':'' ?>> Dubai</option>
                        </select>
                    </div>
                </div>
               
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Description</label>
                    <div class="col-sm-9">
                        
						<textarea  name="editor1" class="form-control">{{ isset($blogs->descriptions) ? stripslashes($blogs->descriptions) : old('editor1') }}</textarea>
                    </div>
                </div>
				 <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Social Icons</label>
                    <div class="col-sm-9">
                        <div class="form-check form-check-inline">
						  <input class="form-check-input" type="checkbox" name="social_icons[]" value="youtube">
						  <label class="form-check-label" for="home_slider"> Youtube </label>
						</div>
						<div class="form-check form-check-inline">
						  <input class="form-check-input" type="checkbox" name="social_icons[]" value="youtube">
						  <label class="form-check-label" for="home_slider"> Instagram </label>
						</div>
						<div class="form-check form-check-inline">
						  <input class="form-check-input" type="checkbox" name="social_icons[]" value="youtube">
						  <label class="form-check-label" for="home_slider"> Facebook </label>
						</div>
						<div class="form-check form-check-inline">
						  <input class="form-check-input" type="checkbox" name="social_icons[]" value="youtube">
						  <label class="form-check-label" for="home_slider"> Google+ </label>
						</div>
                    </div>
                </div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Form Selection</label>
                    <div class="col-sm-9">
                        <div class="form-check form-check-inline">
						  <input class="form-check-input" type="radio" name="form_type" value="newslatter">
						  <label class="form-check-label"> Newslatter </label>
						</div>
						<div class="form-check form-check-inline">
						  <input class="form-check-input" type="radio" name="form_type" value="registration">
						  <label class="form-check-label"> Enquiry Form </label>
						</div>
						
                    </div>
                </div>
				
				<div class="form-group">
                    <label for="avatar" class="col-sm-3 control-label"> Image</label>
                    <div class="col-sm-9">
                        <div class="media">
                            <div class="media-left">
                                @if(isset($blogs->imageurl))
                                 
									<img src="{{ URL::asset('public/upload/website/'.$blogs->imageurl.'.jpg') }}" width="100" alt="person">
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
                    <div class="col-sm-9 ">
                    	<button type="submit" class="btn btn-primary">{{ isset($blogs->title) ? 'Save Block' : 'Add Block' }}</button>
                         
                    </div>
                </div>
                
                {!! Form::close() !!} 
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

$('.video_type').change(function (){
    var v_type = $(this).val();
    if(v_type=='youtube'){
        $('#own_upload_div').css('display','none');
         $('#link_div').css('display','block');
    }else{
         $('#own_upload_div').show();
          $('#link_div').hide();
          $('#url').val('');
    }
})
</script>

@endsection