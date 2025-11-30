@extends("admin.admin_app")
@section("content")
<?php $country_for =  (!empty($_COOKIE['country']))? $_COOKIE['country'] : 250; ?>
</div>

<style>
    .pagination{float: right; margin-top: 0px;}
	.add_community_frm .form-control{width: 100% !important; float: none !important;}
	.rank-math-editor .field-group{background: transparent;    margin-top: 0;}
	#data-table_length label{display:none;}
    </style>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}" />
<div id="main">
	<div class="container-fluid">
	<div class="page-header">
		<h2>Community</h2>
	</div>
	@if(Session::has('flash_message'))
        <div class="alert alert-success">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span></button>
            {{ Session::get('flash_message') }}
        </div>
	@endif
	
	<ul class="nav nav-tabs">
        <li class="active"><a data-toggle="tab" href="#community">Community <span class="black_bg">{{$allcommunity}}</span></a></li>
        <li><a href="{{ URL::to('admin/sub_community') }}">Sub Community </a></li>
        <li><a href="{{ URL::to('admin/project_lists') }}"> Communities Data OR ids info </a></li>
		<!--<li><a href="{{ URL::to('admin/add_city') }}">District <span class="black_bg">3336</span></a></li>-->
    </ul>
	
     <div class="row">
         <div class="tab-content w-100 p-0 border">
            <div id="community" class="tab-pane fade in active">
                <div class="w-100">
                <div class="w-100 yellow_bg border-bottom">
                    <strong class="p-10 pull-left">Add New Community</strong>
					<button type="button" class="btn btn-default btn-sm pull-right mt-4 mb-4 mr-4" data-toggle="modal" data-target="#add_comm_data">Add Community Data</button>
					<div id="add_comm_data" class="modal fade" role="dialog">
						<div class="modal-dialog modal-lg">
							{!! Form::open(array('url' => array('admin/add_comm_data'),'class'=>'form-horizontal','name'=>'add_comm_data','id'=>'add_comm_data','role'=>'form','enctype' => 'multipart/form-data')) !!}
											<!-- Modal content-->
							<div class="modal-content">
								<div class="modal-header">
									<h4 class="modal-title">Add New Community Database</h4>
									<button type="button" class="close" data-dismiss="modal">&times;</button>
								</div>
								<div class="modal-body">
								<div class="col-sm-12">
									
									<div class="form-group">
										<label class="col-sm-3">Select City</label>
										<div class="col-sm-9">
										<select class="form-control" name="city_id" required>
											 <option value="">Select</option>
											 @foreach(\App\Models\City_data::orderBy('id', 'desc')->get() as $city_data)
												<option value="{{$city_data->id}}"> {{ $city_data->name}}</option>
											 @endforeach
										 </select>
										</div>
									</div>
									<div class="form-group">
										<label class="col-sm-3">Community Name</label>
										<div class="col-sm-9">
										<input type="text" name="community_name" class="form-control" id="community_name" placeholder="Community Name" />
										</div>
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
                <div class="w-100 light_yellow_bg e_box">
                    @if(has_permission('location_create'))
                        @if (count($errors) > 0)
							<div class="alert alert-danger">
								<ul>
									@foreach ($errors->all() as $error)
										<li>{{ $error }}</li>
									@endforeach
								</ul>
							</div>
						@endif
                        <form class="add_community_frm" method="post" action="" enctype="multipart/form-data">
                            <div class="w-100 p-10">
                             {{ csrf_field() }}
                             <div class=" col-sm-3">
                                 <div class="form-group">
                                 <label>Select Country</label> 
                                 <select class="form-control" name="country_id" onchange="get_state(this.value)" required>
                                     <option value="">Select</option>
                                     @foreach($countries as $country)
                                        <option value="{{$country->id}}"> {{ $country->name}}</option>
                                     @endforeach
                                 </select>
                                 </div>
                             </div>
                             <div class=" col-sm-3">
                                 <div class="form-group" style="display:none" id="state_div">
                                 <label id="state_label">
                                     Select @if($country_for == 250)
                    	                    City
                    	                    @else
                    	                    State
                    	                    @endif</label>
                                 <select class="form-control" name="state_id" id="state_list" onchange="get_cities(this.value)" required>
                                     <option value="">Select</option>
                                    
                                 </select>
                                 </div>
                             </div>
                             @if($country_for != 250)
                             <div class="form-group col-sm-3">
                                 <label id="city_label">Select @if($country_for == 250)
                    	                    Master Community
                    	                    @else
                    	                    City
                    	                    @endif</label>
                                 <select class="form-control" name="city_id" id="city_list" required>
                                     <option value="">Select</option>
                                    
                                 </select>
                             </div>
                             @endif
                             <div class="form-group col-sm-3">
                                 <label>Community name</label>
                                 <select  name="name" id="city_list" onchange="get_community(this.value)" class="form-control">
            					      <option value="">Select</option>
            					</select>
                                <input type="text" id="ownPlaces" class="form-control" placeholder="Choose Community Lat Log" />
                             </div>
                             <div class="form-group col-sm-3">
                                 <label>Longitude</label>
                                 <input type="text" name="latitude" id="latitude" class="form-control"  readonly>
                             </div>
                             <div class="form-group col-sm-3">
                                 <label>Latitude</label>
                                 <input type="text" name="longitude" id="longitude" class="form-control"  readonly>
                             </div>
                             <div class="form-group col-sm-3">
                                 <label>Slider Type</label>
                                 <select class="form-control" onchange="change_lebel(this.value)" name="type">
                                     <option value="img">Image</option>
                                     <option value="video">Video</option>
                                 </select>
                             </div>
                             <div class="form-group col-sm-3">
                                 <label id="location_text">Location Image</label>
                                 <input type="file" name="location_img" accept="video" class="form-control" >
                             </div>
                             <div class="clearfix mt-20"></div>
                             <hr style="border-top: 1px solid #ccc;" />
                             <div class="clearfix mt-20"></div>
                             <!-- New Code By MK -->
                             <div class="col-sm-6 p-0 mt-20">
							 <?php /*
                                 <div class="col-sm-6">
                                     <div class="form-group bg-white">
                                        <label>Top Community</label>
                                        <select name="top_community[]" class="selectpicker" multiple data-live-search="true">
                                            @foreach($community_all as $item)
                                           
                                            <option value="{{$item->id}}"  <?php
                                            $top_community = (!empty($_POST['top_community']))? implode(',',$_POST['top_community']) : '';
                                            
                                            if (strpos($top_community, ',') !== false) {
                                                $comm = explode(',', $top_community);
                                                if (in_array($item->id, $comm)){
                                                    echo 'selected';
                                                }else{
                                                    echo '';
                                                }
                                            }else{
                                                if($item->id == $top_community){
                                                    echo 'selected';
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
                                            $top_projects = (!empty($_POST['top_projects']))? implode(',',$_POST['top_projects']) : '';
                                            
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
                                            $featured_project = (!empty($_POST['featured_project']))? implode(',',$_POST['featured_project']) : '';
                                            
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
                                            $top_community = (!empty($_POST['related_blog']))? implode(',',$_POST['related_blog']) : '';
                                            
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
                                            
                                            $top_community = (!empty($_POST['properties']))? implode(',',$_POST['properties']) : '';
                                            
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
                                            $top_community = (!empty($_POST['similar_location']))? implode(',',$_POST['similar_location']):'';
                                            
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
                                        <select name="sales_diretor">
                                            <!-- class="selectpicker" data-live-search="true" -->
                                            @foreach($users as $item_u)
                                            <option value="{{$item_u->id}}" <?php
                                                $sales_diretor = (!empty($_POST['sales_diretor']))? $_POST['sales_diretor'] : '';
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
                                 <div class="col-sm-6">
                                        <div class="form-group bg-white">
                                        <label>Area Lifestyle</label>
                                        <select name="sales_diretor" class="selectpicker" multiple data-live-search="true">
                                            <option>Beachfront Properties</option>
                                            <option>Pet-friendly Communities</option>
                                            <option>Urban Living</option>
                                            <option>Island Living</option>
                                            <option>Health & Wellness</option>
                                            <option>Coworking Communities</option>
                                            <option>Golf-size Villas</option>
                                            <option>Family-friendly Communities</option>
                                            <option>Waterfront Properties</option>
                                            <option>Lakeside Homes</option>
                                        </select>
                                     </div>
                                 </div>
                                <div class="clearfix"></div>
                             <hr style="border-top: 1px solid #ccc; margin:0;" />
							 <?php */ ?>
				<div class="rank-math-editor col-sm-offset-0 col-sm-12">
					<div class="form-group field-group">
						<label class="control-label" for="rank-math-editor-title">SEO Title</label>
						<span class="length-indicator-wrapper" id="title_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">60</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
						<input name="seo_title" id="seo_title" type="text" class="form-control" />
						<p class="small">This is what will appear in the first line when this shows up in the search results.</p>
					</div>
					<div class="form-group field-group" style="display: none;">
						<label class="control-label" for="rank-math-editor-permalink">Permalink</label>
						<span class="length-indicator-wrapper" id="slug_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">75</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
						<input type="text" name="slug" id="slug" class="form-control">
						<p class="small">This is the unique URL of this page, displayed below the title in the search results.</p>
					</div>
					<div class="form-group field-group">
					  <label class="control-label" for="pwd">SEO Description</label>
					  <span class="length-indicator-wrapper" id="desc_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">160</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
					  <textarea class="form-control" id="seo_description" name="seo_description"></textarea>
						<p class="small">This is what will appear as the description when this shows up in the search results.</p>
					</div> 
					<div class="form-group field-group">
						<label class="control-label" for="rank-math-editor-keyword">SEO Focus Keyword</label>
						<span class="length-indicator-wrapper" id="keword_indicator"><span class="length-count"><span class="current_count">0</span> / <span class="expected_cont">100</span></span><span class="length-indicator"><span style="left: 100%;"></span></span></span>
						<div class="tags_contains">
							<input name="seo_keywork" id="seo_keywork" data-role="tagsinput" type="text" class="form-control" />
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
                             <div class="col-sm-6">
                                 <label>Community Description</label>
                                 <div class="form-group col-sm-12 p-0">
                                     <textarea class="form-control" id="editor1" name="description" rows="7" required> </textarea>
                                 </div>
                             </div>
                             </div>
                            <!-- End New Code By MK -->
                             <div class="w-100 yellow_bg p-10 border-bottom">
                                <div class="btn-group" role="group" aria-label="Basic example">
								@if(iupcheck('publish', 'location') == 1)
                                    <button type="submit" class="btn btn-secondary btn_select btn-middle">Save</button>
								@endif
                                    <button type="reset" class="btn btn-secondary btn-light btn-middle">Cancel</button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
                <div class="w-100 p-10">
                @if(has_permission('location_read')) 
					<div class="light_gray_bg gray_bg w-100 border-bottom">
						<div class="pr-10 pull-right d-flex">
							<form method="get" enctype="multipart/form-data">
								<div class="pr-10 pull-left">
									<input type="text" value="{{(!empty($_GET['keyword']))? $_GET['keyword'] : ''}}" name="keyword" placeholder="Search by Name" class="input_small border pull-left input_bigger" style="height: 38px;" />
									<button type="submit" class="btn color-gray go_btn pull-left btn-middle"><i class="fa fa-search" aria-hidden="true"></i></button>
								</div>
							</form>
						</div>			
					</div>
					<div class="clearfix pt-20 pb-20"></div>
                    <table id="data-table" class="table table-striped table-hover dt-responsive table-bordered table_custome" data-page-length="150" cellspacing="0" width="100%" style="margin-bottom: 15px !important;">
                        <thead>
            	            <tr>
            	                <th><input type="checkbox" name="checkall" /></th>
            	                <th>ID</th>
            	                <th style="width:80px;">Image</th>
            	                <th>Community Name</th>
            	                <th>
                    	               @if($country_for != 250)
                    	                    @if($country_for == 250)
                    	                        Master Community
                    	                    @else
                    	                        City
                    	                    @endif
                    	               @endif
                    	                    
                    	               @if($country_for == 250)
                    	                    City
                    	               @else
                    	                    State
                    	               @endif
            	                </th>
            	                <th>Country</th>
            	                <th>Description</th>
            	                <th>Status </th>
            	                <th class="text-center width-100">Action</th>
            	            </tr>
                        </thead>
                        <tbody>
                        
                        <?php
                            if(count($communities)>0){
                                $i=0;
                                foreach($communities as $community){
                                    $i++;
                                    ?>
                                    <tr>
                                        <td><input type="checkbox" name="checkall" /></td>
                                        <td><a href="{{url('/')}}/admin/community/{{$community->id}}">{{ $community->id }}</a></td>
                                        <td>@if(!empty($community->img)) <img src="{{ URL::asset('public/upload/locations') }}/{{ $community->img }}" class="img-responsive"> @endif</td>
                                        <td>{{ (!empty($community->name))? $community->name : '' }}</td>
                                        <td><?php $cd = (!empty($community->city_id))? get_city_data($community->city_id) : ''; ?> {{ (!empty($cd->name))? $cd->name : ''}} </td>
                                        <td>{{ (!empty($community->country_id))? get_country_id($community->country_id)->name : ''}}</td>
                                        <td><?php if(!empty($community->description)){ echo substr(strip_tags($community->description), 0, 100); }else{ echo '';} ?>..</td>
                                        <td>
                                        @if(has_permission('location_update'))
                                            @if($community->status=='1')
                                                    <button onclick="change_status('<?= $community->id ?>','0','community')" class="label label-success">Publish</button>
                                            @else
                                                    <button onclick="change_status('<?= $community->id ?>','1','community')" class="label label-danger">Not Publish</button>
                                            @endif
                                        @endif
                                        </td>
                                        <td>
										@if(iupcheck('view', 'location') == 1)
                                            <a href="{{url('dubai/'.($community->seo_slug)) }}" target="_blank"><i class="fa fa-eye" title="View"></i></a> &nbsp;  
                                        @endif
										@if(iupcheck('update', 'location') == 1)
                                            @if(has_permission('location_update'))
                                            <a href="{{url('/')}}/admin/community/{{$community->id}}"><i class="fa fa-pencil" title="Edit"></i></a> &nbsp;  
                                            @endif
                                        @endif
										@if(iupcheck('remove', 'location') == 1)
                                            @if(has_permission('location_delete'))
                                            <a class="del_confirm" href="{{url('/')}}/admin/delete/community/{{$community->id}}"><i class="fa fa-trash" title="Delete"></i></a>
                                            @endif
                                        @endif
										
                                            @if(has_permission('location_update'))
                                            <?php 
                                            if($community->featured=='1'){ ?>
                                                <button onclick="change_status('<?= $community->id ?>','0','featured')" style="border:0; background:no-repeat; font-size: 18px; color: #000;"><i class="fa fa-star" aria-hidden="true"></i></button>
                                           <?php  }else{ ?>
                                                <button onclick="change_status('<?= $community->id ?>','1','featured')" style="border:0; background:no-repeat; font-size: 18px; color: #000;"><i class="fa fa-star-o" aria-hidden="true"></i></button>
                                           <?php } ?>
                                           @endif
                                        </td>
                                    </tr>
                                <?php
                                }
                            }else{
                                ?>
                                
                                <?php
                            }
                        ?>
                        </tbody>
                    </table>
                @else
                    <table>
                        <tbody
                            <tr>
                               <td colspan="9" align="center">
                                   <em>Permission denide</em>
                               </td>
                            </tr>
                        </tbody>
                    </table>
                @endif 
                <tfoot>
					<tr>
						<td colspan="3">No. of  Community :  <span class="fw-600">{{$allcommunity}}</span></td>
						<td colspan="5" class="text-right">
							@include('admin.pagination', ['paginator' => $communities])
						</td>
					</tr>
				</tfoot>
                </div>
            </div>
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
        $('#state_div').css('display','block');
        if(pid=='250'){
            $('#state_label').html('City');
            $('#city_label').html('District');
        }else{
            $('#state_label').html('State');
            $('#city_label').html('City');
        }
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
                 $("#loading_overlay").css("display", "block");
                },
               success:function(res) {
                  console.log(res);
                  if(res==1){
                      //alert('Successfully Updated');
                  }else{
                      //alert('Failed !!! Please try again');
                  }
                  location.reload();
					$("#loading_overlay").css("display", "none");
               }
            });
    }
    
    function change_lebel(val){
        if(val=='video'){
            $('#location_text').text('Location Video');
        }else{
            $('#location_text').text('Location Image');
        }
    }
    $('.table').DataTable();
</script>
@endpush
