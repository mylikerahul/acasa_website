@extends("admin.admin_app")
@section("content")
 <script src="https://cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
<div id="main">
	<div class="page-header">
		<h2> {{ isset($job->title) ? 'Edit: '. $job->title : 'Add Job' }}</h2>
		
		<a href="{{ URL::to('admin/jobs') }}" class="btn btn-default-light btn-xs"><i class="md md-backspace"></i> Back</a>
	  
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
		<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			{{ Session::get('flash_message') }}
		</div>
	@endif
   
   	<div class="panel panel-default">
            <div class="panel-body">
                {!! Form::open(array('url' => array('admin/job/addjob'),'class'=>'form-horizontal padding-15','name'=>'addtestimonial_form','id'=>'addtestimonial_form','role'=>'form','enctype' => 'multipart/form-data')) !!} 
                <input type="hidden" name="id" value="{{ isset($job->id) ? $job->id : null }}">
                  
                
                <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Title</label>
                    <div class="col-sm-9">
                        <input type="text" name="title" id="title" value="{{ isset($job->title) ? $job->title : old('title') }}" class="form-control">
                    </div>
                </div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Description</label>
                    <div class="col-sm-9">
						<textarea  name="description" class="form-control">{{ isset($job->description) ? stripslashes($job->description) : old('description') }}</textarea>
                    </div>
                </div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Sub Title</label>
                    <div class="col-sm-9">
                        <input type="text" name="sub_title" id="sub-title" value="{{ isset($job->sub_title) ? $job->sub_title : old('sub_title') }}" class="form-control">
                    </div>
                </div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Sub Description</label>
                    <div class="col-sm-9">
						<textarea  name="sub_description" class="form-control">{{ isset($job->sub_description) ? $job->sub_description : old('sub_description') }}</textarea>
                    </div>
                </div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Job Title</label>
                    <div class="col-sm-9">
						<input  name="job_title" class="form-control" value="{{ isset($job->job_title) ? $job->job_title : old('job_title') }}" />
                    </div>
                </div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">City Name</label>
                    <div class="col-sm-9">
						<input  name="city_name" class="form-control" value="{{ isset($job->city_name) ? $job->city_name : old('city_name') }}" />
                    </div>
                </div>
				 <div class="form-group">
                    <label for="" class="col-sm-3 control-label">Job Type</label>
                    <div class="col-sm-9">
					<?php
					$types = array();
					if(!empty($job->type)){
						if (strpos($job->type, ',') !== false){
							$types = explode(",",$job->type);
						}else{
						   $types[] = $job->type; 
						}
					}
					?>
                        <div class="form-check form-check-inline">
						  <input class="form-check-input" type="checkbox" name="type[]" {{(in_array("Remote", $types))? 'checked' : ''}} id="remote" value="Remote">
						  <label class="form-check-label" for="remote"> Remote </label>
						</div>
						<div class="form-check form-check-inline">
						  <input class="form-check-input" type="checkbox" name="type[]" {{(in_array("Full-time", $types))? 'checked' : ''}} id="full_time" value="Full-time">
						  <label class="form-check-label" for="full_time"> Full-time </label>
						</div>
                    </div>
                </div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">About the team</label>
                    <div class="col-sm-9">
						<textarea name="about_team" class="form-control">{{ isset($job->about_team) ? $job->about_team : old('about_team') }}</textarea>
                    </div>
                </div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">About A casa</label>
                    <div class="col-sm-9">
						<textarea  name="about_company" class="form-control">{{ isset($job->about_company) ? $job->about_company : old('about_company') }}</textarea>
                    </div>
                </div>
				
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Responsibilities</label>
                    <div class="col-sm-9">
						<textarea  name="responsibilities" class="form-control">{{ isset($job->responsibilities) ? $job->responsibilities : old('responsibilities') }}</textarea>
                    </div>
                </div>
				<div class="form-group">
                    <label for="" class="col-sm-3 control-label">Other Facility</label>
                    <div class="col-sm-9">
						<textarea  name="facilities" class="form-control">{{ isset($job->facilities) ? $job->facilities : old('facilities') }}</textarea>
                    </div>
                </div>
				<div class="form-group">
					<?php
					$social = array();
					if(!empty($job->social)){
						if (strpos($job->social, ',') !== false){
							$social = explode(",",$job->social);
						}else{
						   $social[] = $job->social; 
						}
					}
					?>
                    <label for="" class="col-sm-3 control-label">Social Media</label>
                    <div class="col-sm-9">
                        <div class="form-check form-check-inline">
						  <input class="form-check-input" type="checkbox" name="social[]" id="facebook" value="facebook" {{(in_array("facebook", $social))? 'checked' : ''}}>
						  <label class="form-check-label" for="facebook"> Facebook </label>
						</div>
						<!--<div class="form-check form-check-inline">
						  <input class="form-check-input" type="checkbox" name="social[]" id="instagram" value="instagram" {{(in_array("instagram", $social))? 'checked' : ''}}>
						  <label class="form-check-label" for="instagram"> Instagram </label>
						</div>-->
						<div class="form-check form-check-inline">
						  <input class="form-check-input" type="checkbox" name="social[]" id="linkedin" value="linkedin" {{(in_array("linkedin", $social))? 'checked' : ''}}>
						  <label class="form-check-label" for="linkedin"> Linkedin </label>
						</div>
						<div class="form-check form-check-inline">
						  <input class="form-check-input" type="checkbox" name="social[]" id="twitter" value="twitter" {{(in_array("twitter", $social))? 'checked' : ''}}>
						  <label class="form-check-label" for="twitter"> Twitter </label>
						</div>
                    </div>
                </div>
				<div class="clearfix"></div>
				<div class="rank-math-editor col-sm-offset-3 col-sm-9">
					<div class="form-group field-group">
						<label class="control-label" for="rank-math-editor-title">Title</label>
						<span class="length-indicator-wrapper" id="title_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">60</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
						<input name="seo_title" id="seo_title" value="{{ isset($job->seo_title) ? $job->seo_title : old('seo_title') }}" type="text" class="form-control" />
						<p class="small">This is what will appear in the first line when this shows up in the search results.</p>
					</div>
					<div class="form-group field-group">
						<label class="control-label" for="rank-math-editor-permalink">Permalink</label>
						<span class="length-indicator-wrapper" id="slug_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">75</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
						<input type="text" name="link" id="slug" value="{{ isset($job->link) ? $job->link : old('link') }}" class="form-control">
						<p class="small">This is the unique URL of this page, displayed below the title in the search results.</p>
					</div>
					<div class="form-group field-group">
					  <label class="control-label" for="pwd">Description</label>
					  <span class="length-indicator-wrapper" id="desc_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">160</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
					  <textarea class="form-control" id="seo_description" name="seo_description">{{ isset($job->seo_description) ? $job->seo_description : old('seo_description') }}</textarea>
						<p class="small">This is what will appear as the description when this shows up in the search results.</p>
					</div> 
					<div class="form-group field-group">
						<label class="control-label" for="rank-math-editor-keyword">Focus Keyword</label>
						<span class="length-indicator-wrapper" id="keword_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">100</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
						<div class="tags_contains">
							<input name="seo_keyword" id="seo_keywork" data-role="tagsinput" value="{{ isset($job->seo_keyword) ? $job->seo_keyword : old('seo_keyword') }}" type="text" class="form-control" />
						</div>
						<div class="rank-math-checklist">
						<ul>
							<li class="check_title">
								<div class="check-fail">
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" stroke="#f29c96" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<span>Add Focus Keyword to the SEO title.</span>
								</div>
								<div class="check-pass hidden">
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22 11.08V12C21.9988 14.1564 21.3005 16.2547 20.0093 17.9818C18.7182 19.709 16.9033 20.9725 14.8354 21.5839C12.7674 22.1953 10.5573 22.1219 8.53447 21.3746C6.51168 20.6273 4.78465 19.2461 3.61096 17.4371C2.43727 15.628 1.87979 13.4881 2.02168 11.3363C2.16356 9.18455 2.99721 7.13631 4.39828 5.49706C5.79935 3.85781 7.69279 2.71537 9.79619 2.24013C11.8996 1.7649 14.1003 1.98232 16.07 2.85999M22 3.99999L12 14.01L9.00001 11.01" stroke="#79c979" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<span>Hurray! You're using Focus Keyword in the SEO Title.</span>
								</div>
							</li>
							<li class="check-desc">
								<div class="check-fail">
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" stroke="#f29c96" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<span>Add Focus Keyword to your SEO Meta Description.</span>
								</div>
								<div class="check-pass hidden">
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22 11.08V12C21.9988 14.1564 21.3005 16.2547 20.0093 17.9818C18.7182 19.709 16.9033 20.9725 14.8354 21.5839C12.7674 22.1953 10.5573 22.1219 8.53447 21.3746C6.51168 20.6273 4.78465 19.2461 3.61096 17.4371C2.43727 15.628 1.87979 13.4881 2.02168 11.3363C2.16356 9.18455 2.99721 7.13631 4.39828 5.49706C5.79935 3.85781 7.69279 2.71537 9.79619 2.24013C11.8996 1.7649 14.1003 1.98232 16.07 2.85999M22 3.99999L12 14.01L9.00001 11.01" stroke="#79c979" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<span>Focus Keyword in the SEO Meta Description.</span>
								</div>
							</li>
							<li class="check-url">
								<div class="check-fail">
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" stroke="#f29c96" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<span>Use Focus Keyword in the URL.</span>
								</div>
								<div class="check-pass hidden">
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22 11.08V12C21.9988 14.1564 21.3005 16.2547 20.0093 17.9818C18.7182 19.709 16.9033 20.9725 14.8354 21.5839C12.7674 22.1953 10.5573 22.1219 8.53447 21.3746C6.51168 20.6273 4.78465 19.2461 3.61096 17.4371C2.43727 15.628 1.87979 13.4881 2.02168 11.3363C2.16356 9.18455 2.99721 7.13631 4.39828 5.49706C5.79935 3.85781 7.69279 2.71537 9.79619 2.24013C11.8996 1.7649 14.1003 1.98232 16.07 2.85999M22 3.99999L12 14.01L9.00001 11.01" stroke="#79c979" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<span>Focus Keyword used in the URL.</span>
								</div>
							</li>
							<li class="check-content">
								<div class="check-fail">
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" stroke="#f29c96" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<span>Use Focus Keyword in the content.</span>
								</div>
								<div class="check-pass hidden">
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22 11.08V12C21.9988 14.1564 21.3005 16.2547 20.0093 17.9818C18.7182 19.709 16.9033 20.9725 14.8354 21.5839C12.7674 22.1953 10.5573 22.1219 8.53447 21.3746C6.51168 20.6273 4.78465 19.2461 3.61096 17.4371C2.43727 15.628 1.87979 13.4881 2.02168 11.3363C2.16356 9.18455 2.99721 7.13631 4.39828 5.49706C5.79935 3.85781 7.69279 2.71537 9.79619 2.24013C11.8996 1.7649 14.1003 1.98232 16.07 2.85999M22 3.99999L12 14.01L9.00001 11.01" stroke="#79c979" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<span>Focus Keyword used in the content.</span>
								</div>
							</li>
							<li class="check-content-count">
								<div class="check-fail">
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" stroke="#f29c96" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<span>Content is <span class="desc_cou"></span> words long. Consider using at least 600 words.</span>
								</div>
								<div class="check-pass hidden">
									<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22 11.08V12C21.9988 14.1564 21.3005 16.2547 20.0093 17.9818C18.7182 19.709 16.9033 20.9725 14.8354 21.5839C12.7674 22.1953 10.5573 22.1219 8.53447 21.3746C6.51168 20.6273 4.78465 19.2461 3.61096 17.4371C2.43727 15.628 1.87979 13.4881 2.02168 11.3363C2.16356 9.18455 2.99721 7.13631 4.39828 5.49706C5.79935 3.85781 7.69279 2.71537 9.79619 2.24013C11.8996 1.7649 14.1003 1.98232 16.07 2.85999M22 3.99999L12 14.01L9.00001 11.01" stroke="#79c979" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									<span>Content is <span class="desc_cou"></span> words long. Good job!</span>
								</div>
							</li>
						</ul>
						</div>
					</div>
                 </div>
				 </div>
				<hr>
                <div class="form-group">
                    <div class="col-sm-9 ">
                    	<button type="submit" class="btn btn-primary">{{ isset($job->title) ? 'Save Job' : 'Add Job' }}</button>
                    </div>
                </div>
                {!! Form::close() !!} 
            </div>
        </div>
</div>
<script>
CKEDITOR.replace('description');
CKEDITOR.replace('sub_description');
CKEDITOR.replace('about_team');
CKEDITOR.replace('about_company');
CKEDITOR.replace('responsibilities');
CKEDITOR.replace('facilities');
</script>
@endsection