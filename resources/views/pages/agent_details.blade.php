@extends("app")
@section('head_title', $agent->name.' | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'user/'.@$agent->email)
@section("content")
<style>
    .card_mobile{background-color: unset !important; padding: 10px !important;border: 0 !important;}
    .card_mobile .card_label{width: auto;padding: 4px 7px;font-size: 14px;}
    .agent_property h5{font-size: 20px !important;}
	#valid-msg {color: #00c900;font-size: 12px;}
	#error-msg {font-size: 12px;color: #950505;}
</style>
    <div class="container pl-0 pr-0 pt-70 agent_property mpt-40">
        <div class="row">
		    <div id="enq_error" class="col-sm-2 col-xs-6 text-left mp-0 pl-0">
				@if($agent->image_icon)
				<img class="img-responsive pb-1" src="{{ URL::asset('public/upload/members/'.$agent->image_icon.'-b.jpg') }}" alt="{{$agent->full_name}}">
				@else
				<img class="img-responsive pb-1" src="{{ URL::asset('public/site_assets/img/agent_default.webp') }}" alt="{{$agent->full_name}}">
				@endif
				<strong>{{$agent->full_name}}</strong>
			    <label class="label pb-36 fs-14">Sales Director</label>
			    
			    @if(Session::has('sales'))
                    <p class="alert alert-info" style="padding:10px;">{{ Session::get('sales') }}</p>
                @endif
				@if ($errors->any())
					<div class="alert alert-danger">
						<ul>
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif
    			<!-- Modal -->
                <div class="modal fade" id="contact_now" role="dialog">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <!--<button type="button" class="close" data-dismiss="modal">&times;</button>-->
                          <h4 class="modal-title">Contact {{$agent->full_name}}</h4>
						  <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                        </div>
                        {!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'id'=>'agent_contact_form')) !!}
                        <div class="modal-body">
                    		<input type="hidden" name="property_id" value="" />
                    		<input type="hidden" name="agent_id" value="" />
                    		<input type="hidden" name="item_type" value="project" />
                            <input type="hidden" name="type" value="sales" />
                            <div class="form-control border-0">
                    		<input type="text" class="form-control" id="name_focus" placeholder="Name *" value="{{old('name')}}" name="name" required> 
                    		@if ($errors->has('name'))
                    			<span style="color:#fb0303">
                    				{{ $errors->first('name') }}
                    			</span> 
                    		@endif
                    		</div>
                    		<div class="form-control border-0">
                    		<input type="email" class="form-control" placeholder="Email *"  value="{{old('email')}}" name="email" required> 
                    		@if ($errors->has('email'))
                    			<span style="color:#fb0303">
                    				{{ $errors->first('email') }}
                    			</span> 
                    		@endif
                    		</div>
                    		<div class="form-control border-0">
                    		<input type="text" id="phone_contact" class="form-control" name="phone" placeholder="Phone *"  value="{{old('phone')}}" style="margin-bottom: 10px !important;" required>
                    		<span id="valid-msg" class="hide"></span>
							<span id="error-msg" class="hide"></span>
							</div>
                    		<div class="form-control border-0">
                    		<textarea id="message" class="form-control" name="message" placeholder="Your Message *" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height: 100px;" required><?php echo old('message'); ?></textarea>
                    		@if ($errors->has('message'))
                    			<span style="color:#fb0303">
                    				{{ $errors->first('message') }}
                    			</span>
                    			<br> 
                    		@endif
                    		</div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-outline btn-blue pull-right">Submit <i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
							<button type="button" class="btn btn-default" data-bs-dismiss="modal" aria-label="Close">Close</button>
                        </div>
                        {!! Form::close() !!}
                      </div>
                    </div>
                </div>
                <button class="btn border w-100" style="border-color:#313131 !important" data-bs-toggle="modal" data-bs-target="#contact_now">Contact now</button>
			    <!--<a class="btn border w-100" style="border-color:#313131 !important" id="conact_me" data-toggle="modal" data-target="#request_info" >Contact now</a>    
			    --><hr />
			    <label class="label fs-14">Education</label>
			    <p>{{strip_tags($agent->educatin)}}</p>
			    
			    <label class="label fs-14">Languages </label>
			    <p>Arabic, English</p>
			    
			     <label class="label fs-14">Real estate experience  </label>
			    <p>5 Years</p>
			    
    			<!--<p><a class="txt-white mob_email link" href="mailto:{{$agent->email}}"><i class="fa fa-envelope"> </i> {{$agent->email}}</a></p>
    			<p class="pt-5"><a class="txt-white link" href="tel:{{$agent->phone}}"><i class="fa fa-phone"> </i> {{$agent->mobile_phone}}</a></p> -->
    			<div class="about-info pt-36 w-100 p-0 fs-14"><div id="show_info"><?php if(!empty($agent->about)){ echo substr($agent->about, 0, 250); } ?></div>
    			<div id="hide_info" style="display:none;"><?php if(!empty($agent->about)){ echo $agent->about; } ?></div>
    			<a href="#hide_info" class="pt-36 text-black hidden" id="read_more">Read More</a>
    			</div>
		</div>
		    <div class="col-sm-10 col-xs-12 mp-0 pr-0 mpt-40">
		        <h5>Property lisited by {{$agent->full_name}} <img src="{{url('/public/assets/line.webp')}}" alt="Line"></h5>
    		    @if(!empty($properties))
    		    <div class="row pt-20 img-hw-fix" id="load_more_data">
    		        <?php $comp_item = session_property(); ?>
    		        @foreach($properties as $property)
    		            <div class="col-xl-4 col-md-4 col-xxl-4 col-sm-12 col-xs-12 pl-0 pb-36 mpr-0">
                			<?php echo property_item($property); ?>	
                        </div>
    		        @endforeach
    		    </div>
    		    @endif
            	<center class="pt-36">
        	        <input type="hidden" id="count_property" value="0" />
        	        <input type="hidden" id="counter" value="0" />
                    <button onclick="load_more_property()" class="btn btn-primary" id="sale_button1" style="width:250px; border: 2px solid black;">Show More Properties</a>
                </center>
            	<p class="pt-70 fs-20 fw-600 mb-1 pb-20">Project lisited by {{$agent->full_name}} <img src="{{url('/public/assets/line.webp')}}" alt="Line Web"></p>
    		    @if(count($projects) > 0)
    		    <div class="row pt-36" id="load_more_project">
    		        <?php $comp_item = session_property(); ?>
    		        @foreach($projects as $item)
    		            <div class="col-xl-6 col-md-6 col-xxl-6 col-sm-12 col-xs-12 pb-36 pl-0 mpl-0 mpr-0">
                		    <div class="w-100">
                    			<div class="card border-0" style="width: 100%;background-color: #000;">
                    			  <div class="card-header card_mobile">
                    			  	<label class="card_label"><input type="checkbox" {{(in_array($item->id, $comp_item))? 'checked="checked"':''}} class="form-check-input" id="pro_{{ (!empty($item->id))? $item->id : 0}}" onclick="add_to_compair({{ (!empty($item->id))? $item->id : 0}}, 'project')"> <label class="text-black">Compare</label></label>
                    			  </div>
                    			  <?php
                                    $media_img_f = '';
                                    $fmedias = \App\Models\Media::where('module_id', $item->id)->where('module_type', 'project')->limit(1)->get();
                                    
                                    $commu = (!empty($item->BuildingName))? $item->BuildingName : '';
                                    if(!empty($item->city_id)){
                                        $cid = get_community_data($item->city_id);
                                        $commu = str_replace(' ', '-', strtolower($cid['name']));
                                    }
                    			    $project_name = (!empty($item->sub_community_id))? get_project_data($item->sub_community_id)->name : $item->building;
                    			    if($project_name ==''){
                    			        $project_name = (!empty($item->ProjectName))? $item->ProjectName : '';
                    			    }
                    			    //$g= 1;
                                    ?>
                                    <?php /*<div id="fs_<?php echo $i; ?>" class="carousel slide" data-bs-ride="carousel">
                                        <div class="carousel-inner"> */ ?>
                                            @foreach($fmedias as $fmedia)
                                            <?php $media_img_f =   url('/').'/public/upload/media/thumbnail/'.$fmedia->path; ?>
                                            <?php /*<div class="carousel-item @if($g == 1) active @endif"> */ ?>
                                                <img class="card-img-top mh-active lazyload" alt="{{ (!empty($item->sub_community_id))? get_project_data($item->sub_community_id)->name : $item->building}}" data-src="{{ $media_img_f }}" />
                                            <?php /* </div>
                                            <?php $g++; */ ?>
                                            @endforeach
                                        <?php /*</div>
                                        <button class="carousel-control-prev" type="button" data-bs-target="#fs_<?php echo $i; ?>" data-bs-slide="prev">
                                    	    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    	    <span class="visually-hidden">Previous</span>
                                    	</button>
                                    	<button class="carousel-control-next" type="button" data-bs-target="#fs_<?php echo $i; ?>" data-bs-slide="next">
                                    	    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    	    <span class="visually-hidden">Next</span>
                                    	</button>
                                    </div> */ ?>
                    			</div>
                    			<div class="row p-15 top-less-border">
                    			    	<div class="col-12 p-0">
                    			    	    
                    			            <div class="sec-1 row">
        			    	        <?php
                			        $cl = '';
                			        $uid = (!empty(Auth::user()->id))? Auth::user()->id : 0;
                			        $pp_id = (!empty($item->id))? $item->id : 0;
                			        if($uid !=0){
                			            /* */
                    			        $like = \App\Models\SavedProperty::where(['type'=>'project', 'user_id'=>$uid ])->where('property_id', $pp_id)->first();
                    			        $lpid = (!empty($like->property_id))? $like->property_id : 0;
                    			        if($lpid == $pp_id){
                    			            $cl = 'clicked';
                    			        }
                			        }
                			        
                			        $ltype ='';
                				    if(!empty($item->listing_type)){
                				        if($item->listing_type =='Rental'){
                				            $ltype = 'For Rent';
                				        }
                				        if($item->listing_type =='Resale'){
                				            $ltype = 'For Sale';
                				        }
                				        if($item->listing_type =='Off plan'){
                				            $ltype = 'New Development';
                				        }
                				    }
                				    
                			        ?>
                			        <div class="col-6 text-left p-0">
                			            <span class="btn-yellow fs-14">{{$ltype}}</span>
                			        </div>
                			        <div class="col-6 text-right p-0">
            			  			    <i style="cursor: pointer;" class="pull-right fa text-gray hart-icon {{$cl}} {{($cl == 'clicked')? 'fa-heart' : 'fa-heart-o'}}" id="fav_icon2_{{$pp_id}}" onclick="add_to_favorite('{{$pp_id}}','{{$uid}}', 'project')"  aria-hidden="true"></i>
            			  			</div>
        			    	    </div>
                    			    	    
                    			    		<p class="card-title m-0 pt4"><a class="link" href="{{ url('/dubai/'.$commu.'/'. $item->project_slug)}}" target="_blank">{{$project_name}}</a></p>
                    			    		<p class="card-text m-0">{{ (!empty($item->community_id))? get_sub_community_data($item->community_id)->name.',' : ''}} {{ (!empty($item->city_id))? get_community_data($item->city_id)->name : ''}}</p>
                     			    	    <?php 
                            				    $area_size = (!empty($item->area_size))? $item->area_size : 2;
                            				    $asize_id = get_area_size_id($area_size);
                            				?>
                            				
                    			    		<p class="card-text mb-0">
                    			    		    <lable class="label"><div class="icon-c"><img src="{{ URL::asset('public/assets/currency.png')  }}" class="card-icon" alt="price" /></div> Price start from: </lable>
                    			    		    <?php $curr_id = (!empty($item->currency_id))? get_currency_id($item->currency_id) : ''; ?>
            				    {{(!empty($curr_id->code))? $curr_id->code : ''}} {{ (!empty($item->price))? number_format($item->price, 2) : ''}}<br />
                            				    <lable class="label"><div class="icon-c"><img src="{{ URL::asset('public/assets/bed.png')  }}" class="card-icon" alt="bed" /></div> Beds: </lable>{{(!empty($item->bedroom))? str_replace('1 bedrooms', '1 bedroom', $item->bedroom) : ''}}<br>
                    							<?php $location = \App\Models\Property_locations::where(['property_id'=> $item->id, 'type'=>'property'])->first(); ?>
                    							@if((!empty($location->apartment)) || (!empty($location->villa)) || (!empty($location->user_commercial)) || (!empty($location->land)))
                            					    <lable class="label"><div class="icon-c"><img src="{{ URL::asset('public/assets/building.png')  }}" class="card-icon" alt="unit" /></div> Property Type:</lable>{{(!empty($location->apartment))? str_replace(',', ', ', $location->apartment) : ''}} {{(!empty($location->villa))? str_replace(',', ', ',$location->villa) : ''}} {{(!empty($location->user_commercial))? str_replace(',', ', ',$location->user_commercial) : ''}} {{(!empty($location->land))? str_replace(',', ', ',$location->land) : '' }}
                                                @endif
                    						</p>
                    			    	</div>
                    			</div>
                			</div>
                		</div>
    		        @endforeach
    		    </div>
    		    @endif 
    		    <center class="pb-70 pt-36">
        		    <input type="hidden" id="count_project" value="0" />
                    <input type="hidden" id="counter_project" value="0" />
        		    <button onclick="load_more_project()" class="btn btn-primary" id="read-more-sp1">Show More Project</button>
        		</center>        
           </div>
        </div>
    </div>
  @endsection
  @push('scripts')
  <script>
    $('#read_more').on('click', function(){
        $('#show_info').hide();
        $('#hide_info').show();
        $(this).hide();
    });
    <?php 
    if(!empty($_REQUEST['popup'])){ 
        if($_REQUEST['popup'] == 1){    
    ?>
            $(document).ready(function(){
                $("#conact_me").trigger('click');
            });
    <?php 
        }
    } 
    ?>
    function load_more_property(){
        var get_from = $('#count_property').val();
        get_from = parseInt(get_from);
        var get_to = (get_from + 6);
        var counter = $('#counter').val();
        var agent_id = '{{$agent->id}}';
        if(counter == 0){
            $.ajax({
                type:'POST',
                url:'{{ url('/')}}/load_more_property',
                data:{
                   "get_from" : get_to,
                   "agent_id" : agent_id,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                    $('#counter').val(1);
                    $("#loading_overlay").css("display", "block");
                },
                success:function(res) {
                    $('#counter').val(0);
                  $('#load_more_data').append(res);
                  $('#count_property').val(get_to);
                  $("#loading_overlay").css("display", "none");
                }
            });
        }
    }
    function load_more_project(){
        var get_from = $('#count_project').val();
        get_from = parseInt(get_from);
        var get_to = (get_from + 2);
        var counter = $('#counter_project').val();
        var agent_id = '{{$agent->id}}';
        if(counter == 0){
            $.ajax({
                type:'POST',
                url:'{{ url('/')}}/load_more_projects',
                data:{
                   "get_from" : get_to,
                   "agent_id" : agent_id,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                    $('#counter_project').val(1);
                    $("#loading_overlay").css("display", "block");
                },
                success:function(res) {
                  $('#counter_project').val(0);
                  $('#load_more_project').append(res);
                  //alert(get_to);
                  $('#count_project').val(get_to);
                  $("#loading_overlay").css("display", "none");
                }
            });
        }
    }
  </script>
  <script defer>
    $(function() {
		const input = document.querySelector("#phone_contact");
		const errorMsg = document.querySelector("#error-msg");
		const validMsg = document.querySelector("#valid-msg");

		// here, the index maps to the error code returned from getValidationError - see readme
		const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

		// initialise plugin
		const iti = window.intlTelInput(input, {
		utilsScript: "{{ URL::asset('public/site_assets/intlTelInput/build/js/utils.js')}}"
		});

		const reset = () => {
			input.classList.remove("error");
			errorMsg.innerHTML = "";
			errorMsg.classList.add("hide");
			validMsg.classList.add("hide");
		};
		// on blur: validate
		input.addEventListener('blur', () => {
			reset();
			if (input.value.trim()) {
				if (iti.isValidNumber()) {
					validMsg.classList.remove("hide");
					$('#agent_contact_form').attr('onsubmit','return true;');
				} else {
					input.classList.add("error");
					const errorCode = iti.getValidationError();
					if(errorCode == '-99'){
						errorMsg.innerHTML = 'Invalid number';
					}else{
						errorMsg.innerHTML = errorMap[errorCode];
					}
					errorMsg.classList.remove("hide");
					$('#agent_contact_form').attr('onsubmit','return false;');
				}
			}
		});
		// on keyup / change flag: reset
		input.addEventListener('change', reset);
		input.addEventListener('keyup', reset);
		
	});
   </script>

  @endpush