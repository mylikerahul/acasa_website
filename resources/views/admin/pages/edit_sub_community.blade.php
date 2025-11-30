@extends("admin.admin_app")
@section("content")
</div>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}" />
<style>
.do_action{position: absolute;top: 0;right: -32px;}
.bootstrap-select .btn-default, .dropdown-menu > li > a{color: black;}
.add_community_frm .form-control{width: 100% !important; float: none !important;}
.rank-math-editor .field-group{background: transparent;    margin-top: 0;}
</style>
<div id="main">
	<div class="container-fluid">
	<div class="page-header">
		<h2>Update SubCommunity</h2>
	</div>
	@if(Session::has('flash_message'))
				    <div class="alert alert-success">
				    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
				        {{ Session::get('flash_message') }}
				    </div>
	@endif
	<ul class="nav nav-tabs">
        <li><a href="{{ URL::to('admin/community') }}">Community <span class="black_bg">2845</span></a></li>
        <li><a href="{{ URL::to('admin/sub_community') }}">Sub Community <span class="black_bg">2845</span></a></li>
        <!--<li><a href="{{ URL::to('admin/add_city') }}">District <span class="black_bg">3336</span></a></li>-->
    </ul>




     <div class="row">
         <div class="w-100 p-0 border">
            <div class="w-100 yellow_bg border-bottom">
                <strong class="w-100 p-10">Update {{ $sub_community->name}}</strong>
            </div>


            <div class="w-100 light_yellow_bg e_box">


<div class="clearfix mt-20"></div>
			<!-- Trigger the modal with a button -->
			<div class="col-sm-12">
				<button type="button" class="btn btn-default btn-lg pull-right" data-toggle="modal" data-target="#myModal">Add New Block</button>
			</div>


<div class="clearfix"></div>
				<br />
				<!--------------------------------->
				<div class="container pr-0">
				@if(!empty($blocks))
					@foreach($blocks as $block)
					<div class="row pb-20 relative {{($block->layout_position == 2)? 'flex-row-reverse' : ''}}">
						<div class="col-6">
							<h2>{{$block->title}} </h2>
							<?php echo $block->description; ?>
							
							<div id="myModal_{{$block->id}}" class="modal fade" role="dialog">
								<div class="modal-dialog modal-lg">

{!! Form::open(array('url' => array('admin/pages/addpage_block'),'class'=>'form-horizontal','name'=>'addpage_block','id'=>'addpage_block','role'=>'form','enctype' => 'multipart/form-data')) !!}

<input type="hidden" name="block_id" value="{{ isset($block->id) ? $block->id : null }}">
									<input type="hidden" name="id" value="{{ isset($sub_community->id) ? $sub_community->id : null }}">


         
                    
<!-- Modal content-->
									<div class="modal-content">
										<div class="modal-header">
											<h4 class="modal-title">Edit Block item</h4>
											<button type="button" class="close" data-dismiss="modal">&times;</button>
										</div>




<div class="modal-body">
										<div class="col-sm-12">
											<div class="form-group">
												<label class="col-sm-2">Layout Position </label>
												<div class="col-sm-10">
												<div class="form-control" style="border: 0;box-shadow: unset;padding:0;">
												<div class="form-check form-check-inline">
												<input class="form-check-input" type="radio" name="b_position" <?php if($block->layout_position == 1){ echo 'checked="checked"';}else{ echo ''; } ?> id="b_position" value="1">
												<label class="form-check-label" for="b_position">Left</label>
												</div>
												<div class="form-check form-check-inline">
												<input class="form-check-input" type="radio" name="b_position" id="b_position2" <?php if($block->layout_position == 2){ echo 'checked="checked"';}else{ echo ''; } ?> value="2">
												<label class="form-check-label" for="b_position2">Right</label>
												</div>
												</div>
												</div>
											</div>






<div class="form-group">
												<label class="col-sm-1">heading</label>
												<div class="col-sm-11">
												<input type="text" required name="b_heading" class="form-control" id="b_heading" value="{{$block->title}}">
												</div>
											</div>
											<div class="form-group">
												<div class="col-sm-12">
													<textarea  name="editor3" id="editor_{{$block->id}}" class="form-control">{{$block->description}}</textarea>
												</div>
											</div>
											<div class="form-group">
												<label class="col-sm-2">Know More Link</label>
												<div class="col-sm-10">
												<input type="text" name="b_know_more_link" class="form-control" id="b_know_more_link" value="{{$block->more_link}}" />
												</div>
											</div>										
											<div class="form-group">
												<label class="col-sm-2">Upload Image </label>
												
												<div class="col-sm-6 media">
														<div class="media-left">
															@if(isset($block->imageurl))
															 
																<img src="{{ URL::asset('public/upload/website/'.$block->imageurl.'.jpg') }}" width="100" alt="person">
															@endif
																							
														</div>
														<div class="media-body media-middle">
															<input type="file" name="t_user_image" class="filestyle"> 
														</div>
												</div>
<div class="col-sm-4 media">
													<div class="form-group">
														<label class="col-sm-8 text-right" style="line-height: 30px;">Block Order </label>
														<div class="col-sm-4">
														 <input class="form-control" type="number" name="order_num" min="1" max="99" value="{{$block->order_num}}" />
														 </div>
													</div>
												</div>
													
											   <em style="color:red; font-size:11px;">Note :- Please Upload Web version image (maximum size should below of 600px * 600) Max Size : 1.5 MB.</em>
											</div>
										</div>
										</div>
<div class="clearfix"></div>
										<div class="modal-footer">
											<button type="submit" class="btn btn-primary">Save</button>
											<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
										</div>
									</div>
									{!! Form::close() !!}
								</div>
							</div>
							<!-- end Modal -->
						</div>

<div class="col-6">
							@if(isset($block->imageurl))
								<img src="{{ URL::asset('public/upload/website/'.$block->imageurl.'.jpg') }}" class="img-responsive img-fluid" alt="{{$block->title}}">
							@endif
							<div class="do_action">
							<a style="margin: 0 2px;" class="btn btn-default pull-right" data-toggle="modal" data-target="#myModal_{{$block->id}}"><i class="md md-edit"></i></a>
							<a style="margin: 0 2px;background-color: #d9534f;" href="{{ url('admin/page_block/delete/'.Crypt::encryptString($block->id)) }}" class="btn btn-default pull-right"><i class="md md-delete"></i></a>
							</div>
						</div>
					</div>
					@endforeach
				@endif
				</div>
<hr style="border-top: 1px solid #ccc;" />
                <div class="clearfix mt-20"></div>
				<!--#########################################--->
                 <form method="post" action="" class="add_community_frm" enctype="multipart/form-data">
                     <div class="w-100 p-10">
                     {{ csrf_field() }}
                     <input type="hidden" name="id" value="{{$sub_community->id}}">
                   <div class="form-group col-sm-3">
                         <label>Country</label> 
                         <select class="form-control" name="country_id" onchange="get_state(this.value)" required>
                             <option value="">Select</option>
                             @foreach($countries as $country)
                                <option value="{{$country->id}}"  <?= $sub_community->country_id==$country->id?'selected':'' ?> > {{ $country->name}}</option>
                             @endforeach
                         </select>
                     </div>
                     <!--
                     <div class="form-group col-sm-3" >
                         <label>Select State</label>
                         <select class="form-control" name="state_id" id="state_list" onchange="get_cities(this.value)" required>
                             <option value="">Select</option>
                            @foreach($states  as $state)
                                <option value="{{$state->id}}" <?= $sub_community->state_id==$state->id?'selected':'' ?> > {{ $state->name}}</option>
                            @endforeach
                         </select>
                     </div>-->
                     <div class="form-group col-sm-3">
                         <label>City</label>
                         <select class="form-control" name="city_id" id="state_list" onchange="get_cities(this.value)" required>
                             <option value="">Select</option>
                            @foreach(get_city_data()  as $city)
                                <option value="{{$city->id}}" <?= $sub_community->city_id==$city->id?'selected':'' ?> > {{ $city->name}}</option>
                            @endforeach
                         </select>
                     </div>
                     <div class="form-group col-sm-3">
                         <label>Community </label>
                         <select class="form-control" name="community_id" id="city_list" onchange="get_community(this.value)" required>
                             <option value="">Select</option>
                            @foreach(get_community_data()  as $com)
                                <option value="{{$com->id}}" <?= $sub_community->community_id==$com->id?'selected':'' ?> > {{ $com->name}}</option>
                            @endforeach
                         </select>
                     </div>
                     <div class="form-group col-sm-3">
                         <label>Sub Community </label>
                         <select class="form-control" name="name" id="community_list" required>
                             <option value="">Select</option>
                            @foreach(get_sub_community_data()  as $com)
                                <option value="{{$com->id}}" <?= $sub_community->name==$com->id?'selected':'' ?> > {{ $com->name}}</option>
                            @endforeach
                         </select>
                     </div>
                     <div class="form-group col-sm-3">
                         <label>location Image</label>
                         <input type="file" name="location_img" class="form-control"  >
                    </div>
                     
                     
                     <div class="form-group col-sm-3">
                         <label class="col-sm-4 p-0">Sub Community for Lat Long</label>
                         <input type="text" id="ownPlaces" class="form-control" placeholder="Sub Community" value="{{get_sub_community_data($sub_community->name)->name}}" required>
                     </div>
                     <div class="form-group col-sm-3">
                         <label>Longitude</label>
                         <input type="text" name="latitude" id="latitude" class="form-control" value="{{$sub_community->latitude}}"  readonly>
                     </div>
                     <div class="form-group col-sm-3">
                         <label>Latitude</label>
                         <input type="text" name="longitude" id="longitude" class="form-control"  value="{{$sub_community->longitude}}" readonly>
                     </div>
                    <div class="clearfix mt-20"></div>
                    <hr style="border-top: 1px solid #ccc;" />
                    <div class="clearfix mt-20"></div>
                    <!-- stat MK code -->
                    <div class="col-sm-6 p-0">
                         <div class="col-sm-6">
                             <div class="form-group bg-white">
                                <label>Top Community</label>
                                <select name="top_community[]" class="selectpicker" multiple data-live-search="true">
                                    @foreach($community_all as $item)
                                   
                                    <option value="{{$item->id}}"  <?php
                                    $top_community = $sub_community->top_community;
                                    
                                    if (strpos($top_community, ',') !== false) {
                                        $comm = explode(',', $top_community);
                                        if (in_array($item->id, $comm)){
                                            echo 'selected="selected"';
                                        }else{
                                            echo '';
                                        }
                                    }else{
                                        if($item->id == $top_community){
                                            echo 'selected="selected"';
                                        }else{
                                            echo '';
                                        }
                                    }
                                    
                                    ?>
                                    > {{ $item->name}}</option>
                                    @endforeach
                                </select>
                             </div>
                         </div>
                         <div class="col-sm-6">
                             <div class="form-group bg-white">
                                <label>Top Projects</label>
                                <select name="top_projects[]" class="selectpicker" multiple data-live-search="true">
                                    @foreach($Projects_all as $item_p)
                                    <option value="{{$item_p->id}}" <?php
                                    $top_projects = $sub_community->top_projects;
                                    
                                    if (strpos($top_projects, ',') !== false) {
                                        $comm = explode(',', $top_projects);
                                        if (in_array($item_p->id, $comm)){
                                            echo 'selected';
                                        }else{
                                            echo '';
                                        }
                                    }else{
                                        if($item_p->id == $top_projects){
                                            echo 'selected';
                                        }else{
                                            echo '';
                                        }
                                    }
                                    
                                    ?>
                                    > {{ $item_p->ProjectName}}</option>
                                    @endforeach
                                </select>
                             </div>
                         </div>
                         <div class="col-sm-6">
                             <div class="form-group bg-white">
                                <label>Featured Project</label>
                                <select name="featured_project[]" class="selectpicker" multiple data-live-search="true">
                                    @foreach($Projects_all as $item_pf)
                                    <option value="{{$item_pf->id}}" <?php
                                    $featured_project = $sub_community->featured_project;
                                    
                                    if (strpos($featured_project, ',') !== false) {
                                        $comm = explode(',', $featured_project);
                                        if (in_array($item_pf->id, $comm)){
                                            echo 'selected';
                                        }else{
                                            echo '';
                                        }
                                    }else{
                                        if($item_pf->id == $featured_project){
                                            echo 'selected';
                                        }else{
                                            echo '';
                                        }
                                    }
                                    
                                    ?>
                                    > {{ $item_pf->ProjectName}}</option>
                                    @endforeach
                                </select>
                             </div>
                         </div>
                         <div class="col-sm-6">
                             <div class="form-group bg-white">
                                <label>Related Blogs</label>
                                <select name="related_blog[]" class="selectpicker" multiple data-live-search="true">
                                    @foreach($Blogs as $item_b)
                                    <option value="{{$item_b->id}}" <?php
                                    $top_community = '';
                                    $top_community = $sub_community->related_blog;
                                    
                                    if (strpos($top_community, ',') !== false) {
                                        $comm = explode(',', $top_community);
                                        if (in_array($item_b->id, $comm)){
                                            echo 'selected';
                                        }else{
                                            echo '';
                                        }
                                    }else{
                                        if($item_b->id == $top_community){
                                            echo 'selected';
                                        }else{
                                            echo '';
                                        }
                                    }
                                    
                                    ?>
                                    >{{ $item_b->title}}</option>
                                    @endforeach
                                </select>
                             </div>
                         </div>
                         <div class="col-sm-6">
                             <div class="form-group bg-white">
                                <label>Properties</label>
                                <select name="properties[]" class="selectpicker" multiple data-live-search="true">
                                    @foreach($Property_all as $item_pf)
                                    <option value="{{$item_pf->id}}" <?php
                                    $top_community = '';
                                    $top_community = $sub_community->properties;
                                    
                                    if (strpos($top_community, ',') !== false) {
                                        $comm = explode(',', $top_community);
                                        if (in_array($item_pf->id, $comm)){
                                            echo 'selected';
                                        }else{
                                            echo '';
                                        }
                                    }else{
                                        if($item_pf->id == $top_community){
                                            echo 'selected';
                                        }else{
                                            echo '';
                                        }
                                    }
                                    
                                    ?>
                                    > {{ $item_pf->property_name}}</option>
                                    @endforeach
                                </select>
                             </div>
                         </div>
                         <div class="col-sm-6">
                             <div class="form-group bg-white">
                                <label>Similar Location</label>
                                <select name="similar_location[]" class="selectpicker" multiple data-live-search="true">
                                    @foreach($locations as $item_l)
                                    <option value="{{$item_l->id}}" <?php
                                    $top_community ='';
                                    $top_community = $sub_community->similar_location;
                                    
                                    if (strpos($top_community, ',') !== false) {
                                        $comm = explode(',', $top_community);
                                        if (in_array($item_l->id, $comm)){
                                            echo 'selected';
                                        }else{
                                            echo '';
                                        }
                                    }else{
                                        if($item_l->id == $top_community){
                                            echo 'selected';
                                        }else{
                                            echo '';
                                        }
                                    }
                                    
                                    ?>
                                    >{{ $item_l->name}}</option>
                                    @endforeach
                                </select>
                             </div>
                         </div>
                         <div class="col-sm-6">
                             <div class="form-group bg-white">
                                <label>Sales Director</label>
                                <select name="sales_diretor" class="selectpicker" data-live-search="true">
                                    @foreach($users as $item_u)
                                    <option value="{{$item_u->id}}" <?php
                                    $sales_diretor = $sub_community->sales_diretor;
                                        if($item_u->id == $sales_diretor){
                                            echo 'selected';
                                        }else{
                                            echo '';
                                        }
                                    
                                    ?>
                                    >
                                        {{ $item_u->full_name}}
                                    </option>
                                    @endforeach
                                </select>
                             </div>
                         </div>
                         <div class="clearfix"></div>
                        <hr style="margin:0;border-top: 1px solid #ccc;" />
                        <!--<strong class="w-100 mt-20 mb-20">Seo Preview</strong>
    					<div class="form-group w-100">
    						<label for="usr">Seo Slug <em style="font-size: 10px;">(https://www.luxiador.com/dubai/)</em>:</label>
    						<input name="seo_slug" value="{{ isset($community->seo_slug) ? $community->seo_slug : null }}" type="text" class="form-control" />
    					</div>
    					<div class="form-group w-100">
    						<label for="usr">Seo Title:</label>
    						<input name="seo_title" value="{{ isset($sub_community->seo_title) ? $sub_community->seo_title : null }}" type="text" class="form-control" />
    					</div>
    					<div class="form-group w-100">
    						<label for="usr">Seo keywork:</label>
    						<input name="seo_keywork" value="{{ isset($sub_community->seo_keywork) ? $sub_community->seo_keywork : null }}" type="text" class="form-control" />
    					</div>
    					<div class="form-group w-100">
    					  <label for="pwd">Seo Description:</label>
    					  <textarea class="form-control" name="seo_description">{{ isset($sub_community->seo_description) ? $sub_community->seo_description : null }}</textarea>
    					</div>-->
						<div class="rank-math-editor col-sm-offset-0 col-sm-12">
					<div class="form-group field-group">
						<label class="control-label" for="rank-math-editor-title">SEO Title</label>
						<span class="length-indicator-wrapper" id="title_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">60</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
						<input name="seo_title" id="seo_title" type="text" class="form-control" value="{{ isset($sub_community->seo_title) ? $sub_community->seo_title : null }}" />
						<p class="small">This is what will appear in the first line when this shows up in the search results.</p>
					</div>
					<div class="form-group field-group">
						<label class="control-label" for="rank-math-editor-permalink">Permalink <em style="font-size: 10px;">(https://www.luxiador.com/dubai/)</em></label>
						<span class="length-indicator-wrapper" id="slug_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">75</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
						<input type="text" name="slug" id="slug" class="form-control" value="{{ isset($community->seo_slug) ? $community->seo_slug : null }}">
						<p class="small">This is the unique URL of this page, displayed below the title in the search results.</p>
					</div>
					<div class="form-group field-group">
					  <label class="control-label" for="pwd">SEO Description</label>
					  <span class="length-indicator-wrapper" id="desc_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">160</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
					  <textarea class="form-control" id="seo_description" name="seo_description">{{ isset($sub_community->seo_description) ? $sub_community->seo_description : null }}</textarea>
						<p class="small">This is what will appear as the description when this shows up in the search results.</p>
					</div> 
					<div class="form-group field-group">
						<label class="control-label" for="rank-math-editor-keyword">SEO Focus Keyword</label>
						<span class="length-indicator-wrapper" id="keword_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">100</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
						<div class="tags_contains">
							<input name="seo_keywork" id="seo_keywork" data-role="tagsinput" type="text" class="form-control" value="{{ isset($sub_community->seo_keywork) ? $sub_community->seo_keywork : null }}" />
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
                    <div class="col-sm-6 p-0">
                        <label>Sub community Description</label>
                     <div class="form-group col-sm-12">
                         <textarea class="form-control" id="editor1" name="description" rows="7" required>{{$sub_community->description}} </textarea>
                     </div>
                    </div> 
                     </div>
                     
                    
                     </div>
                     <!-- End Mk Code -->
                     <div class="w-100 yellow_bg p-10 border-bottom">
                            <div class="btn-group" role="group" aria-label="Basic example">
                                <button type="submit" class="btn btn-secondary btn_select btn-middle">Save</button>
                                <button type="reset" class="btn btn-secondary btn-light btn-middle">Cancel</button>
                            </div>
                        </div>
                 </form>


<!-- Modal -->
				<div id="myModal" class="modal fade" role="dialog">
					<div class="modal-dialog modal-lg">
					{!! Form::open(array('url' => array('admin/pages/addpage_block'),'class'=>'form-horizontal','name'=>'addpage_block','id'=>'addpage_block','role'=>'form','enctype' => 'multipart/form-data')) !!}
					<input type="hidden" name="id" value="{{ (!empty($sub_community->id)) ? $sub_community->id : null }}">
					<!-- Modal content-->
						<div class="modal-content">
							<div class="modal-header">
								<h4 class="modal-title">Add Block item</h4>
								<button type="button" class="close" data-dismiss="modal">&times;</button>
							</div>
							<div class="modal-body">
							<div class="col-sm-12">
								<div class="form-group">
									<label class="col-sm-2">Layout Position </label>
									<div class="col-sm-10">
									<div class="form-control" style="border: 0;box-shadow: unset;padding:0;">
									<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="b_position" checked="checked" id="b_position" value="1">
									<label class="form-check-label" for="b_position">Left</label>
									</div>
									<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="b_position" id="b_position2" value="2">
									<label class="form-check-label" for="b_position2">Right</label>
									</div>
									</div>
									</div>
								</div>
								<div class="form-group">
									<label class="col-sm-1">heading</label>
									<div class="col-sm-11">
									<input type="text" required name="b_heading" class="form-control" id="b_heading">
									</div>
								</div>
								<div class="form-group">
									<div class="col-sm-12">
										<textarea  name="editor3" id="editor3" class="form-control"></textarea>
										</div>
								</div>
								<div class="form-group">
									<label class="col-sm-2">Know More Link</label>
									<div class="col-sm-10">
									<input type="text" name="b_know_more_link" class="form-control" id="b_know_more_link" />
									</div>
								</div>
								<div class="form-group">
									<label class="col-sm-2">Upload Image </label>
									<div class="col-sm-6 media mt-0">
										<div class="media-body media-middle">
										<input type="file" name="t_user_image" class="filestyle" /> 
									   
											</div>
										</div>
										<div class="col-sm-4 media mt-0">
										<div class="form-group">
											<label class="col-sm-8 text-right" style="line-height: 30px;">Block Order </label>
											<div class="col-sm-4">
											 <input class="form-control" type="number" name="order_num" min="1" max="99" value="1" />
											 </div>
										</div>
										</div>
										<div class="clearfix"></div>
									<em style="color:red; font-size:11px;">Note :- Please Upload Web version image (maximum size should below of 600px * 600) Max Size : 1.5 MB.</em>
								</div>
							</div>
							</div>
							<div class="clearfix"></div>
							<div class="modal-footer">
								<button type="submit" class="btn btn-primary">Save</button>
								<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
							</div>
						</div>
						{!! Form::close() !!}
					</div>
				</div>
				<!-- End Modal -->


             </div>
            </div>
             
         </div>
         
     </div>
        

</div>



@endsection


@push('scripts')
<script src="//cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<script type="text/javascript" src="//maps.googleapis.com/maps/api/js?sensor=false&libraries=places&key=<?php echo getcong('google_map_key'); ?>"></script>
<script type="text/javascript">
     CKEDITOR.replace( 'editor1' );
 CKEDITOR.replace('editor3');
	 <?php if(!empty($blocks)){ foreach($blocks as $block){ ?>
					CKEDITOR.replace('editor_{{$block->id}}');
	 <?php } } ?>
            
    /*AIzaSyBQuyW9WSi0ATrrt3-BD4QE9LZL07nk290*/

   /* google.maps.event.addDomListener(window, 'load', function (){
        var places = new google.maps.places.Autocomplete(document.getElementById('ownPlaces'));
        google.maps.event.addListener(places, 'place_changed', function (){});
    });*/
    
     google.maps.event.addDomListener(window, 'load', function (){
        var places = new google.maps.places.Autocomplete(document.getElementById('ownPlaces'));
        google.maps.event.addListener(places, 'place_changed', function (){
            var place = places.getPlace();
            document.getElementById('ownPlaces').value = place.name;
            document.getElementById('latitude').value = place.geometry.location.lat();
            document.getElementById('longitude').value = place.geometry.location.lng();
        });
    });
    
     function get_state(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getStateList',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  $('#state_list').html(res);
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    function get_cities(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getCommunityData',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  $('#city_list').html(res);
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
    
    function get_community(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/getSubcommunityData',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             /*beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },*/
               success:function(res) {
                  console.log(res);
                  $('#community_list').html(res);
                  //$("#loading_overlay").css("display", "none");
               }
            });
    }
</script>
@endpush
