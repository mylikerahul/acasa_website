@extends("app")
@section('head_title', 'Search Results | '.getcong('site_name') )
@section('head_url', Request::url())
@section("content")
<style>
ul.list li.item{list-style: none;
width: 100%;
float: left;
padding: 20px 20px;
box-shadow: 1px 1px 5px #d2d2d2;
margin: 4px 0px;}
.properties_grid{margin-top:112px;}
.project h2{text-transform: uppercase;font-size: 20px;margin:0;}
.white{color:#000;}
.item-data a.link{color:#999 !important; text-decoration: underline !important;}
.bg-white{background:#fff;color:#000 !important;font-weight: normal;}
.item-data p{margin-bottom: 5px;}
.item-data .data{padding-top:20px;}
.table-hover > tbody > tr:hover {
    background-color: transparent;
}
.project_unit{border-top: 1px solid #ccc;padding-left: 0;margin-left: 20px;display: block;float: left;width: 92%;margin-top: 20px;}
.project_unit li{border-top: 1px solid #ccc;display: block;float: left;width: 100%;padding: 5px 0px 5px 0px;}
.project_unit li:last-child{border-bottom:0px solid #ccc;}
.short_container{}
.short_container .short_span{float: left;color: #6a6868;padding-right: 12px;margin-top: 4px}
.short_container .short_select{float: left;width: 150px !important;display: block;background: none;border: 1px solid #ccccc882;-webkit-appearance: auto;height: auto;padding: 6px;}
.pagi .list-inline li.active{background:#000 !important;}
.pagi .list-inline li.active a{color:#fff !important;}
.bold{font-weight:bold !important;}.mb-12{margin-bottom:12px;}
ul.nav-tabs{border-bottom: 1px solid #ddd !important;}
.nav-tabs.nav-justified > li{width:auto;position: relative;top: 1px; }.nav-tabs.nav-justified > li a{color:#000;}
.m-0{margin:0;}.p-0{padding:0;}
</style>
<div class="project project-page" style="margin-top: 0px;">
    <div class="container">
    	<div class="inner-container container text-center m-0 p-0" style="position:relative;width:100%; margin-top:2px !important;">
    	  <div class="short_container pull-right">
    	      <form method="get" enctype="multipart/form-data">
    	      <span class="short_span">Short By :</span>
    	      <select name="short_by" id="short_by" class="short_select">
    	          <?php $short_by = (!empty($_GET['short_by']))? $_GET['short_by'] : ''; ?>
    	        <option value="featured_project" {{($short_by == 'featured_project')? 'selected="selected"' : '' }}>Featured</option>
    	        <option value="price_end" {{($short_by == 'price_end')? 'selected="selected"' : '' }}>Price High To Low</option>
    	        <option value="price" {{($short_by == 'price')? 'selected="selected"' : '' }}>Price Low To High</option>
    	        <option value="id" {{($short_by == 'id')? 'selected="selected"' : '' }}>Recently added</option>
    	        <option value="completion_date" {{($short_by == 'completion_date')? 'selected="selected"' : '' }}>Completion date</option>
              </select>
              </form>
    	  </div>
		<ul class="list">
		    <?php //print_r($projects) ?>
		    @if(count($projects) > 0)
		        @foreach($projects as $project)
		            <?php 
		            $units = \App\Models\Units::where('module_id', $project->id)->where('module_type', 'project')->whereNull('listing_ids')->get()->take(8);
                    $sub_props = \App\Models\Units::where('module_id', $project->id)->where('module_type', 'project')->whereNotNull('listing_ids')->first();
                    ?>
		            <li class="item">
        				<div class="col-sm-6 ps-0">
                            <a class="aex bold" style="color:#000;" href="{{ url('new-project/in-dubai/'.$project->project_slug) }}" >
                            <?php
                                 $media_img_f = '';
            				     $fmedia = \App\Models\Media::where('module_id', $project->id)->where('featured', 1)->first();
            				     if(!empty($fmedia->featured)){
            				         if($fmedia->featured == 1){
            				             if(!empty($fmedia->path)){
            				                $media_img_f =   url('/').'/public/upload/media/'.$fmedia->path;
            				             }
            				         }
            				     }
                            ?>
                            @if($media_img_f !='')
                                <img class="img-responsive proj-img" src="{{ $media_img_f }}" />
                            @else
                            
            				    @if(!empty($project->featured_image))
                				    <?php $fimg = str_replace('.jpg', '_l.jpg',$project->featured_image); ?>
                                    @if(file_exists(public_path() .'/upload/projects/'.$fimg))
                                        <img class="img-responsive proj-img" style="min-height: 100%;height: 100%;" src="{{ url('/public/upload/projects')}}/{{ $fimg }}" />
                                    @else
                                        <img class="img-responsive proj-img" src="{{ url('/public/upload/projects')}}/{{ $project->featured_image }}" />
                                    @endif
            				    @else
            				        <img class="img-responsive proj-img" src="{{ url('/public/upload/gallery/default_property.gif') }}" />
            				    @endif
        				    @endif
        				    </a>
        				</div>
        				<div class="col-sm-6 item-data">
							<div class="col-sm-12 ps-0">
								<h2 class="white text-left"><a class="aex bold" style="color:#000;" href="{{ url('new-project/in-dubai/'.$project->project_slug) }}" > {{ $project->ProjectName }} </a>
								<br />
								<em style="font-size: 12px;">{{ (!empty($project->community_id))? get_sub_community_data($project->community_id)->name.',' : ''}} 
				{{ (!empty($project->city_id))? get_community_data($project->city_id)->name.',' : ''}} 
				{{ (!empty($project->state_id))? get_city_data($project->state_id)->name : ''}}</em>
								</h2>
							</div>
        					<div class="col-sm-12 ps-0">
        						<div class="col-sm-6 ps-0 text-left">
    								<p>
    								    <span class='white'>
    								    @if(!empty($project->sub_community_id))
    								        @php $sci =get_sub_community_id($project->sub_community_id);  @endphp
            						        @if(!empty($sci)) {{(!empty($sci->name))? $sci->name : ''}} @endif
            						    @endif
            						    <br />
            						    @if(!empty($project->price))
    							            @php $curr_id = (!empty($project->currency_id))? get_currency_id($project->currency_id) : ''; @endphp
    							            <span class="bold">Price Start From : </span>{{(!empty($curr_id->code))? $curr_id->code : ''}} {{ (!empty($project->price))? $project->price : ''}}
    							        @endif
    							        <br />
            						    <?php
                    						$country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'India';
                                            $country_id = '250';
                                            
                                    		if($country=='India'){
                                    		    $country_id = '103';
                                    		}else if($country=='Dubai'){
                                    		    $country_id = '250';
                                    		}
                                            if($country_id == 250){
                                                $developer = \App\Models\Internationaldevelopers::where('id', $project->developer_id)->first();
                                            }else{
                                                $developer = \App\Models\Developers::where('id', $project->developer_id)->first();
                                            }
            						
            						        $base_url = url("/");
            						    ?>
    								    </span>
    								</p>
            						<p><span class="bold">Beds :</span><span class='white'>{{ $project->bedroom}}</span></p>
            						@if(!empty($project->apartment))
            						<p><span class="bold">Property Type :</span><span class='white'>{{(!empty($project->apartment))? $project->apartment : ''}}</span></p>
            						@endif
            						@if(!empty($developer->name))
            						<!-- <a href="{{url('/projects-by-developers/'.@$developer->id)}}" class='link'></a> -->
            						    <p><span class="bold">About The Developer :</span><span class='white'>{{ $developer->name}}</span></p>
            						@endif
        						</div>
        						<div class="col-sm-6 ps-0">
        						    {!! @$project->StartDate && @$project->EndDate ? "<p><span class='white'>Completion date</span><span> $project->StartDate - $project->EndDate</span></p>": "" !!}
        							<!--<p><span class="white">Payment plan : Available</span></p>-->
        							{!! @$project->TotalRoomCsv ? "<p><span class='white'>Rooms:</span><span> $project->TotalRoomCsv </span></p>": "" !!}
        						</div>
        						<div class="col-sm-12 ps-0">
								    <p class="text-justify">{!! strip_tags(str_limit(@$project->Description,200)) !!}</p>
								    <div class="units hidden_mob">
                    			        <div class="row">
                    			            @if(!$units->isEmpty())
                    			            <div class="col-sm-12">
                        						<table class="table table-striped header-fixed" style="width:100%;padding:20px;">
                                                    <thead>
                                                    <tr>
                                                      <th valign="center" scope="col">Title</th>
                                                      <th valign="center" scope="col">Price</th>
                                                      <th valign="center" scope="col">Bedrooms</th>
                                                      <th valign="center" scope="col">Property Size</th>
                                                      <th valign="center" scope="col">Property Type</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    	@foreach($units as $unit)
                                                    		<tr>
                                                    	    <td align="center">{{$unit->title}}</td>
                                                    	    <td align="center">{{$unit->price}}</td>
                                                    	    <td align="center">{{$unit->bedroom}}</td>
                                                    	    <td align="center">{{$unit->size}}</td>
                                                    	    <td align="center">{{$unit->type}}</td>
                                                    	</tr>
                                                    	@endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            @else
                                                @if(!empty($sub_props->listing_ids))
                                                    <?php
                                                    $s_pids = $sub_props->listing_ids;
                                                    $su_ids = array();
                                                    if (strpos($s_pids, ',') !== false) {
                                                        $su_ids = explode(",",$s_pids);
                                                    }else{
                                                       $su_ids[] = $s_pids; 
                                                    }
                                                    ?>
                                                    @if(!empty($su_ids))
                                                        @php $props = \App\Models\Properties::whereIn('id',$su_ids)->get()->take(10); @endphp
                                                        @if(!$props->isEmpty())
                                                            <div class="col-sm-12 p-0 ps-0">
                                                                <ul class="project_unit">
                                                	                @foreach($props as $prop)
                                                	                <li>
                                                	                    <div class="col-sm-2 ps-0">
                                                    	                   <a href="{{ url('properties/'.$prop->property_slug) }}" target="_blank">
                                                        	                   @if(!empty($prop->featured_image))
                                                                                <img src="{{ url('/')}}/public/upload/properties/{{$prop->featured_image}}" class="img-responsive" />
                                                                               @else
                                                                                <img src="{{ url('/')}}/public/upload/no-image.png" class="img-responsive" />
                                                                               @endif
                                                    	                   </a>
                                                    	               </div>
                                                    	               <div class="col-sm-8">
                                                                	    <a href="{{ url('properties/'.$prop->property_slug) }}" style="color:blue;" target="_blank">#{{$prop->unit}}</a>
                                                                	    <?php $cur= get_currency_id($prop->currency_id); ?>{{(!empty($cur->code))? $cur->code : '' }} {{$prop->price}} <br />
                                                                	    {{$prop->bedroom}} BD |{{$prop->area}} <?php $asize_id = get_area_size_id($prop->area_size); ?>{{(!empty($asize_id->name))? $asize_id->name : '' }}
                                                                	    <?php
                                                                	        if(!empty($prop->listing_type)){
                                                                	            if($prop->listing_type == 'Rental'){ echo '| For Rent'; }
                                                                	            if($prop->listing_type == 'Resale'){ echo '| For Sale'; }
                                                                	            if($prop->listing_type == 'Off plan'){ echo '| New Developments'; }
                                                                	        }
                                                                	   ?>
                                                                	   </div>
                                                                   </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        @endif
                                                    @endif
                                                @endif
                                            @endif
                                        </div>
                    			    </div>
								    <div class="text-center" style="margin-top:10px;"><a  class="aex btn btn-blue" href="{{ url('new-project/in-dubai/'.$project->project_slug) }}">Know More</a></div>
        						</div>
        					</div>
        				</div>
        			</li>
		        @endforeach
		    @endif
	    </ul>
		<div class="text-center pagi">
	    <br/>
        <!--begin:pagination -->
                @include('_particles.pagination', ['paginator' => $projects])             
         <!--end:pagination-->
         <br/>
         </div>
    	</div>
	</div>
</div>
        <div class="clearfix"></div>
        <div class="container" style="margin-top:40px;">
    <?php /* <div class="vendor_section">
        <div class="col-sm-2">
            <a class="" href="javascript:void(0)">
        		@if($agent->image_icon)
        		<img class="img-responsive img-circle" src="{{ URL::asset('public/upload/members/'.$agent->image_icon.'-b.jpg') }}" style="height:100px; width:100px;" alt="{{$agent->name}}">
        		@else
        		<img class="img-responsive img-circle" src="{{ URL::asset('public/site_assets/img/agent_default.jpg') }}" style="height:100px; width:100px;" alt="{{$agent->name}}">
        		@endif
        	</a>
        </div>
        <div class="col-sm-10">
        	<h3 class="">{{$agent->full_name}} </h3>
        	<p>Sales Director</p>
        	<p>{{$agent->about}}</p>
        	<p><a  style="color: rgb(0, 0, 0);" href="mailto:{{$agent->email}}">{{$agent->email}}</a></p>
        	<p class="pt-5"><a  style="color: rgb(0, 0, 0);" href="tel:{{$agent->phone}}">{{$agent->phone}}</a></p>
        	<a class="open-enquiry txt-white btn btn-default" data-toggle="modal" data-target="#request_info" >Request Information</a>
        
          <!-- Modal -->
          <div class="modal fade" id="request_info" role="dialog">
            <div class="modal-dialog">
              <!-- Modal content-->
              <div class="modal-content">
                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                  <h4 class="modal-title">Contact Owner</h4>
                </div>
                {!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'id'=>'agent_contact_form')) !!}
                <div class="modal-body">
                  	
        							<input type="hidden" name="property_id" value="{{(!empty($property->id))? $property->id : ''}}">
        							<input type="hidden" name="agent_id" value="{{$agent->id}}">
        							<input type="hidden" name="subject" value="Inquiry From - ">
        							<input type="text" placeholder="Name *" name="name"> 
        							@if ($errors->has('name'))
        								<span style="color:#fb0303">
        									{{ $errors->first('name') }}
        								</span> 
        							@endif
        							<input type="email" placeholder="Email *" name="email"> 
        							@if ($errors->has('email'))
        								<span style="color:#fb0303">
        									{{ $errors->first('email') }}
        								</span> 
        							@endif
        							<input type="text" id="phone" name="phone" placeholder="Phone" style="margin-bottom: 10px !important;">
        							<textarea id="message" name="message" placeholder="Your Message *" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height: 100px;"></textarea>
        							@if ($errors->has('message'))
        								<span style="color:#fb0303">
        									{{ $errors->first('message') }}
        								</span>
        								<br> 
        							@endif
        						
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-outline btn-blue pull-right">Submit <i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
                {!! Form::close() !!}
              </div>
              
            </div>
          </div>
          
        </div>
    </div> */ ?>
    <div class="clearfix"></div>
    <h3 id="popular_searches_title"></h3>
    <ul class="list-inline cat_item" id="popular_searches">	
    </ul>
  </div>

@endsection
@push('scripts')
    <script>
    function getPropertyType(pid){
        //alert(pid);
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/getPropertyTypeListType',
               data:{
                   "pid" : pid,
                   "_token": "{!! csrf_token() !!}"
                   },
             beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
                    },
               success:function(res) {
                  //console.log(res);
                  $('#properties_ist').html(res);
                  $("#loading_overlay").css("display", "none");
               }
            });
    }
    //cookies searches
    let searchItemsArray = $.cookie("searchItems")? JSON.parse($.cookie("searchItems")): [];
    console.log("lenght" +searchItemsArray.length);
    var i =0;
    if(searchItemsArray.length>0)
    {
        $('#popular_searches_title').text('Popular searches');
        $.each(searchItemsArray, function(key, value) {
    	    i++;
    	    $("#popular_searches").append('<li><a href="{{ url('/')}}/search-properties/'+value.property_type_id+'">'+value.property_type_name+'</a></li>');
    	    if(i==10)
    	    {
    	        return false;
    	    }
        });
    }
	$('.property-box a.img-container').on('hover', function(e){
		$(this).siblings('.bottom-sec').show(); 
	});
	
        $('#myModal').modal('show');
    
</script>
@endpush


