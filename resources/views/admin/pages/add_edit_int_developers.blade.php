@extends("admin.admin_app")
@section("content")
</div>
<script src="https://cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<div id="main">
    <div class="container-fluid">
	<div class="page-header">
	    <div class="pull-left">
		    <h2>Edit Developer</h2>
		</div>
		<div class="pull-right mt-20">
		    <div class="btn-group" role="group" aria-label="Basic example">
		        <a href="{{ URL::to('admin/intdeveloper') }}" class="btn btn-default-light go_btn no_border color_whil"><i class="md md-backspace"></i> Back</a>
		        @if(!empty($testimonial->id))
                <button type="button" onclick="change_status('<?= $testimonial->id ?>','0','intdeveloper')" class="btn {{($testimonial->status == 0) ? 'color-red': 'btn-black'}} go_btn no_border color_while">CRM</button>
                <button type="button" onclick="change_status('<?= $testimonial->id ?>','1','intdeveloper')" class="btn {{($testimonial->status == 1) ? 'color-green': 'btn-black'}} go_btn no_border color_while">WEB</button>
				@if(has_permission('user_delete'))
					<a class="btn color-red go_btn no_border color_while" href="{{ url('admin/intdeveloper/delete/'.Crypt::encryptString($testimonial->id)) }}" onclick="return confirm('Are you sure? You want to delete this page.')"><i class="md md-delete"></i> Delete</a>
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
	H{{session()->get('tab')}}l
	<div class="clearfix"></div>
	 @if(Session::has('flash_message'))
		<div class="alert alert-success">{{ Session::get('flash_message') }}</div>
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
                    {!! Form::open(array('url' => array('admin/intdeveloper/adddeveloper'),'class'=>'form-horizontal','name'=>'addtestimonial_form','id'=>'addtestimonial_form','role'=>'form','enctype' => 'multipart/form-data')) !!} 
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
                               
                            </div>
                            <div class="col-sm-6">
                                <div class="w-100 ml-15">
                                <div class="w-100 border-bottom mb-20"><strong>Developer Logo</strong></div>
                                <p>Dimensions:482W/334H</p>
                                <div class="form-group pl-15">
                                    <div class="media">
                                        <div class="media-left">
                                            @if(isset($testimonial->image))
            									<img class="img-responisve img-thumbnail" src="{{ URL::asset('public/upload/developers/'.$testimonial->image.'.webp') }}" width="210" alt="{{(!empty($testimonial->name))? $testimonial->name : ''}}">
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
                                        <textarea name="informations" id="content_description" class="form-control">{{ isset($testimonial->informations) ? stripslashes($testimonial->informations) : old('informations') }}</textarea>
                                    </div>
                                </div>
                                <div class="col-sm-6">			
									<div class="rank-math-editor col-sm-12">
										<div class="form-group field-group">
											<label class="control-label" for="rank-math-editor-title">Title</label>
											<span class="length-indicator-wrapper" id="title_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">60</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
											<input name="seo_title" id="seo_title" value="{{ isset($testimonial->seo_title) ? $testimonial->seo_title : old('seo_title') }}" type="text" class="form-control" />
											<p class="small">This is what will appear in the first line when this shows up in the search results.</p>
										</div>
										<div class="form-group field-group">
											<label class="control-label" for="rank-math-editor-permalink">Permalink</label>
											<span class="length-indicator-wrapper" id="slug_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">75</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
											<input type="text" name="seo_slug" id="slug" value="{{ isset($testimonial->seo_slug) ? $testimonial->seo_slug : old('seo_slug') }}" class="form-control">
											<p class="small">This is the unique URL of this page, displayed below the title in the search results.</p>
										</div>
										<div class="form-group field-group">
										  <label class="control-label" for="pwd">Description</label>
										  <span class="length-indicator-wrapper" id="desc_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">160</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
										  <textarea class="form-control" id="seo_description" name="seo_description">{{ isset($testimonial->seo_description) ? $testimonial->seo_description : old('seo_description') }}</textarea>
											<p class="small">This is what will appear as the description when this shows up in the search results.</p>
										</div> 
										<div class="form-group field-group">
											<label class="control-label" for="rank-math-editor-keyword">Focus Keyword</label>
											<span class="length-indicator-wrapper" id="keword_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">100</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
											<div class="tags_contains">
												<input name="seo_keywork" id="seo_keywork" data-role="tagsinput" value="{{ isset($testimonial->seo_keywork) ? $testimonial->seo_keywork : old('seo_keywork') }}" type="text" class="form-control" />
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
															<span>Content is <span class="desc_cou"></span> words long. Consider using at least 100 words.</span>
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
                            </div>
                        
                    </div>
                    <div class="clearfix"></div>
                    <div class="gray_bg w-100 ml-15 mt-20"><button type="submit" class="btn color-gray go_btn">Save developer</button> &nbsp; <button class="btn color-gray go_btn">Go back</button></div>
                    {!! Form::close() !!} 
                </div>
            </div>
            @if(!empty($propertieslist))
            <div id="projects" class="tab-pane fade @if(session()->has('tab')){{ (session()->get('tab') == 'projects')? 'in active'  : '' }}@endif">
        	    <div class="w-100 p-10">
					 <table class="table table-striped table-hover dt-responsive table-bordered table_custome" cellspacing="0" width="100%">
						<thead>
							<tr>
								<th class="p-0 no-sort text-center"><input type="checkbox" class="checkall" name="checkall" /></th>
								@if(col('55') == 1)
								<th>ID</th>
								@endif
								@if(col('56') == 1)
								<th width="80">Picture</th>
								@endif
								@if(col('58') == 1)
								<th>Status</th>
								@endif
								@if(col('59') == 1)
								<th width="100">Full Location</th>
								@endif
								@if(col('57') == 1)
								<th width="100">Project Name</th>
								@endif
								@if(col('65') == 1)
								<th width="100">Agent</th>
								@endif
								@if(col('84') == 1)
								<th>Description Word Count</th>
								@endif
								@if(col('85') == 1)
								<th>Media Count</th>
								@endif
								@if(col('67') == 1)
								<th>Featured (Agent)</th>
								@endif
								@if(col('68') == 1)
								<th>DLD Permit</th>
								@endif
								@if(col('60') == 1)
								<th>Sale/Rent</th>
								@endif
								@if(col('61') == 1)
								<th>Price</th>
								@endif
								@if(col('62') == 1)
								<th>Beds</th>
								@endif
								@if(col('63') == 1)
								<th>Plot</th>
								@endif
								@if(col('64') == 1)
								<th>BUA</th>
								@endif
								@if(col('66') == 1)
								<th>Agreement</th>
								@endif
								@if(col('69') == 1)
								<th>Project Id</th>
								@endif
								@if(col('70') == 1)
								<th>Listing Type</th>
								@endif
								@if(col('72') == 1)
								<th>Title Deep</th>
								@endif
								@if(col('73') == 1)
								<th>Spa Number</th>
								@endif
								@if(col('74') == 1)
								<th>Duration</th>
								@endif
								@if(col('75') == 1)
								<th>Availability Type</th>
								@endif
								@if(col('76') == 1)
								<th>User Id</th>
								@endif
								@if(col('77') == 1)
								<th style="min-width: 100px;display: block;">Developer</th>
								@endif
								@if(col('78') == 1)
								<th>Featured Property</th>
								@endif
								@if(col('81') == 1)
								<th>Askprice</th>
								@endif							
								@if(col('86') == 1)
								<th>Project Number</th>
								@endif
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
                        @if(has_permission('project_read'))    
                            @foreach($propertieslist as $i => $property)
                                <?php 
                                    $listing_type = (!empty($property->listing_type))? $property->listing_type : ''; 
                                    $project_type = '';
                                    if($listing_type =='Rental'){
                                        $project_type = 'LR';
                                    }
                                    if($listing_type =='Resale'){
                                        $project_type = 'LS';
                                    }
                                    if($listing_type =='Off plan'){
                                        $project_type = 'LN';
                                    }
                                    if(!empty($property->created_at)){
                                        $c_date =  date("y", strtotime($property->created_at));
                                        $project_type = $project_type.''.$c_date;
                                    }
                                    $country = \App\Models\Country::where(['status' => 1, 'id' => $property->country])->first(); 
                                    
                                ?>
                         	    <tr>
                             	    <td><input type="checkbox" url="{{ url('/new-project/in-dubai/'.$property->project_slug) }}" edit-url="{{ url('admin/projects/edit/'.Crypt::encryptString($property->id)) }}" class="check_item" name="check_item" value="{{$property->id}}" /></td>
									@if(col('55') == 1)
									<td><a href="{{ url('admin/projects/edit/'.Crypt::encryptString($property->id)) }}" target="_blank">{{$project_type .' '. $property->id}}</td>
                    				@endif
									@if(col('56') == 1)
                    				<td>
                    				    <?php
                    				    $media_img_f = '';
                    				     $fmedia = \App\Models\Media::where('module_id', $property->id)->where('featured', 1)->first();
                    				     if(!empty($fmedia->featured)){
                    				         if($fmedia->featured == 1){
                    				             if(!empty($fmedia->path)){
                    				                 if(file_exists(public_path('upload/media/thumbnail/'.$fmedia->path))){
                    				                    $media_img_f =   url('/').'/public/upload/media/thumbnail/'.$fmedia->path;
                    				                 }
                    				             }
                    				         }
                    				     }
                    				    if($media_img_f != ''){
            								echo '<img class="img-responsive" src="'. $media_img_f .'" />';
            								//}else{ echo (!empty($property->featured_image))? url('/').'/public/upload/projects/'.$property->featured_image : $property->Url; } 
            								}else{
            								    echo 'No Featured Image';
            								}
            							?>
									</td>
									@endif
									@if(col('58') == 1)
                                    
                                    <td>
										<div class="w-100 text-center">
											<?php echo get_status($property->status); ?>
										</div>
										<div class="w-100 text-center">
											<?php 
											if(!empty($property->verified)){ 
												echo ($property->verified == 1)? '<span style="color:green">Verified</span>' : '<span style="color:red">Not Verified</span>'; 
											}else{
												echo '<span style="color:red">Not Verified</span>';
											}
											?>
										</div>
                                    </td>
									@endif
									@if(col('59') == 1)
                                    <td>{{ (!empty($country->code))? $country->code : '' }} ({{ (!empty($country->name))? $country->name : '' }})</td>
									@endif
									@if(col('57') == 1)
                                    <td class="project_name">
                                        <?php 
                                        $commu = (!empty($property->BuildingName))? $property->BuildingName : '';
                                        if(!empty($property->city_id)){
                                            $cid = get_community_data($property->city_id);
                                            $commu = str_replace(' ', '-', strtolower($cid['name']));
                                        }
                                        ?>
                                        <a target="_blank" href="{{ url('/dubai/'.$commu.'/'. $property->project_slug)}}" target="_blank">{{ $property->ProjectName }}</a>
									</td>
									@endif
									@if(col('65') == 1)
                    				<td class="agent">
                        				<?php
                        				$full_name =@getUserInfo(@$property->agent_id)->full_name;
                        				$image_icon = @getUserInfo(@$property->agent_id)->image_icon;
                        				    if(!empty($image_icon)){
                        				        $agent_img = url('/').'/public/upload/members/'.$image_icon.'-s.jpg';
                        				    }else{
                        				        $agent_img = url('/').'/public/upload/members/no-image.png';
                        				    }
                        				?>
                        				@if(!empty($full_name))
                        				<div class="col-sm-6 pl-0">
                        				    <img class="img-responsive img-circle" style="height: 40px;width: 40px;" src="{{$agent_img}}" />
                        				</div>
                        				<div class="col-sm-6 p-0">
                        				    {{$full_name}}
                        				</div>
                        				@endif
                    				</td>
									@endif
									@if(col('84') == 1)
                    				<td class="text-center desc_count">
                    				    <?php 
                    				    if(!empty($property->Description)){
                    				        echo str_word_count(strip_tags($property->Description));
                    				    }
                    				    ?>
                    				</td>
									@endif
									@if(col('85') == 1)
                    				<td class="text-center media_count">
                    				    <?php
                    				    $p_ids = array();
                    				    if(!empty($property->gallery_media_ids)){
                    				        $mids = $property->gallery_media_ids;
                    				        if (strpos($mids, ',') !== false) {
                    				            $p_ids = explode(",",$mids);
                    				        }else{
                    				            $p_ids[] = $mids;
                    				        }
                    				        echo count($p_ids);
                    				    }
                    				    ?>
                    				</td>
									@endif
									@if(col('67') == 1)
                				    <td align="center" class="featured"><i style="font-size:20px;" class="fa fa-star-o" aria-hidden="true"></i></td>
									@endif
									@if(col('68') == 1)
                    				<td class="dld_permit">{{$property->dld_permit}}</td>
									@endif
									@if(col('60') == 1)
									<td class="listing_type">{{$property->listing_type}}</td>
									@endif
									@if(col('61') == 1)
									<td class="price"><?php 
										if(!empty($property->price)){
											if(strpos($property->price, ',') !== false) {
                    				            echo 'AED '.$property->price;
                    				        }else{
                    				           echo 'AED '.number_format($property->price);
                    				        } 
										}else{
											echo 'Ask Price';
										}
										?>
									</td>
									@endif
									@if(col('62') == 1)
									<td class="bedroom">{{bedroom($property->bedroom)}}</td>
									@endif
									@if(col('63') == 1)
									<td class="area">
									<?php 
										if(!empty($property->area)){
											if(strpos($property->area, ',') !== false) {
                    				            echo $property->area;
                    				        }else{
												//echo number_format($property->area);
												echo $property->area;
                    				        } 
										}
									?>
									</td>
									@endif
									@if(col('64') == 1)
									<td class="bua">{{$property->BuildingName}}</td>
									@endif
									@if(col('66') == 1)
									<td class="Agreement">{{$property->owner_agreement}}</td>
									@endif
									@if(col('69') == 1)
									<td class="listingID">{{$property->id}}</td>
									@endif
									@if(col('70') == 1)
									<td class="listing_type">{{$property->listing_type}}</td>
									@endif
									@if(col('72') == 1)
									<td class="title_deep">{{$property->title_deep}}</td>
									@endif
									@if(col('73') == 1)
									<td class="Spa_number">{{$property->Spa_number}}</td>
									@endif
									@if(col('74') == 1)
									<td class="duration">{{$property->from_duration}} To {{$property->to_duration}}</td>
									@endif
									@if(col('75') == 1)
									<td class="availability_type">{{$property->availability_type}}</td>
									@endif
									@if(col('76') == 1)
									<td class="user_id">{{$property->user_id}}</td>
									@endif
									@if(col('77') == 1)
									<td class="developer">
										<?php 
											$s_country = (!empty($_COOKIE['country']))? $_COOKIE['country'] : 250;
											if($s_country == 250){
												$developer = \App\Models\Internationaldevelopers::where('id', $property->developer_id)->first();   
											}else{
												$developer = \App\Models\Developers::where('status','1')->where('id', $property->developer_id)->first();  
											}
											if(!empty($developer->image)){ $developer_img = 'developers/'.$developer->image.'.jpg'; }else{ $developer_img = 'no-image.png'; } ?>
											<div class="col-sm-6 pl-0">
												<img class="img-responsive img-circle" style="height: 40px;width: 40px;" src="{{ url('/')}}/public/upload/{{$developer_img}}" />
											</div>
											<div class="col-sm-6 p-0">
												<span class="w-100">{{(!empty($developer->name))? $developer->name: ''}}</span>
											</div>
									</td>
									@endif
									@if(col('78') == 1)
									<td class="featured_project">
									<?php 
									if(!empty($property->featured_project)){
										if($property->featured_project == 1){
											echo 'Yes';
										}else{
											echo 'No';
										}
									}
									?>
									</td>
									@endif
									@if(col('81') == 1)
									<td class="askprice">
									<?php 
									if(!empty($property->askprice)){
										if($property->askprice == 'yes'){
											echo 'Yes';
										}else{
											echo 'No';
										}
									}
									?>
									</td>
									@endif							
									@if(col('86') == 1)
									<td>{{$property->ProjectNumber}}</td>
									@endif
									<td valign="center" class="pr-15">
										<a href="javascript:void(0)" class="bg-none p-0 delete_item text-decoration-none"><span class="text-start pr-20">
											<svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.49988 4.99984H3.16654M3.16654 4.99984H16.4999M3.16654 4.99984V16.6665C3.16654 17.1085 3.34214 17.5325 3.6547 17.845C3.96726 18.1576 4.39118 18.3332 4.83321 18.3332H13.1665C13.6086 18.3332 14.0325 18.1576 14.3451 17.845C14.6576 17.5325 14.8332 17.1085 14.8332 16.6665V4.99984H3.16654ZM5.66654 4.99984V3.33317C5.66654 2.89114 5.84214 2.46722 6.1547 2.15466C6.46726 1.8421 6.89118 1.6665 7.33321 1.6665H10.6665C11.1086 1.6665 11.5325 1.8421 11.8451 2.15466C12.1576 2.46722 12.3332 2.89114 12.3332 3.33317V4.99984M7.33321 9.1665V14.1665M10.6665 9.1665V14.1665" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>	</svg>
										</span></a>
									
										<span class="text-end f-right"><a href="{{ url('admin/projects/edit/'.Crypt::encryptString($property->id)) }}" class="link"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 13.9999H14.75M11.375 1.62493C11.6734 1.32656 12.078 1.15894 12.5 1.15894C12.7089 1.15894 12.9158 1.20009 13.1088 1.28004C13.3019 1.36 13.4773 1.47719 13.625 1.62493C13.7727 1.77266 13.8899 1.94805 13.9699 2.14108C14.0498 2.33411 14.091 2.54099 14.091 2.74993C14.091 2.95886 14.0498 3.16574 13.9699 3.35877C13.8899 3.5518 13.7727 3.72719 13.625 3.87493L4.25 13.2499L1.25 13.9999L2 10.9999L11.375 1.62493Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></span>
									</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                               <td colspan="10" align="center">
                                   <em>Permission denide</em>
                               </td>
                            </tr>
                        @endif 
                    </tbody>
							<tfoot>
								<tr>
									<td colspan="3" style="border-right: 0px; border-left: 0px; border-bottom: 0px;">Total No. of Projects: <span class="fw-600">{{ $project_count }}</span></td>
									<td valign="right" align="right" colspan="9">
										<div class="pull-right">
											@if(!empty($propertieslist)) 
												@include('admin.pagination', ['paginator' => $propertieslist]) 
											@endif
										</div>
									</td>
								</tr>
							</tfoot>
						</table> 
					</div>
				</div>
            @endif
            @if(!empty($propertieslist2))
            <div id="properties" class="tab-pane fade @if(session()->has('tab')){{ (session()->get('tab') == 'properties')? 'in active'  : '' }}@endif">
                <div class="w-100 p-10">
                <table class="table table-striped table-hover dt-responsive table-bordered table_custome" cellspacing="0" width="100%">
                     <?php echo property_table_thead(); ?>
                    <tbody>
                    @if(has_permission('property_read'))
						<?php echo property_table_tr($propertieslist2); ?>
						@else
						<tr>
						   <td colspan="14" align="center">
							   <em>Permission denide</em>
						   </td>
						</tr>
						@endif 
                    </tbody>
					<tfoot>
				<tr>
					<td colspan="3" style="border-right: 0px; border-left: 0px; border-bottom: 0px;">Total No. of Properties: <span class="fw-600">{{$propertycount}}</span></td>
					<td valign="right" align="right" colspan="9">
						<div class="pull-right">
							@if(!empty($propertieslist2)) 
								@include('admin.pagination', ['paginator' => $propertieslist2]) 
							@endif
						</div>
					</td>
				</tr>
			</tfoot>
                </table>
    	    </div>
            </div>
            @endif
        </div>
    </div>
</div>
<script>CKEDITOR.replace('informations');</script>
<script>
    //change status
function change_status(pid, status,type){
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/changeStatus',
               data:{
                   "pid" : pid,
                   "status" : status,
                   "type"   : type,
                   "_token": "{!! csrf_token() !!}"
                   },
               beforeSend: function(){
                 //$("#loading_overlay").css("display", "block");
                },
               success:function(res) {
                   location.reload();
               }
            });
    }
</script>
@endsection