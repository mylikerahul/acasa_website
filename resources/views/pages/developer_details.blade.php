@extends("app")
@section('head_title', $developer->seo_title )
@section('head_description', $developer->seo_description)
@section('head_keywords', $developer->seo_keyword)
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'developers/'.$developer->seo_slug)

@section("content")
<style>
    .card_mobile{background-color: unset !important; padding: 10px !important;border: 0 !important;}
    .card_mobile .card_label{width: auto;padding: 4px 7px;font-size: 14px;}
    .agent_property h5{font-size: 20px !important;}
</style>
    <div class="container pl-0 pr-0 pt-70 pb-40 agent_property">
        <div class="row">
		    <div class="col-sm-2 col-xs-6 text-left mp-0 pl-0">
				@if(!empty($developer->image))
				<img class="img-responsive" src="{{ URL::asset('public/upload/developers/'.$developer->image.'.webp') }}" alt="{{$developer->name}}">
				@section('head_image', config('app.url').'public/upload/developers/'.$developer->image .'.webp')
				@else
				<img class="img-responsive" src="{{ URL::asset('public/site_assets/img/agent_default.webp') }}" alt="{{$developer->name}}">
				@section('head_image', config('app.url').'public/site_assets/img/agent_default.webp')
				@endif
				<h1 class="fs-16 mb-0 pt-20" style="font-family: Inter !important;">{{$developer->name}}</h1>
			    <label class="label pb-36 fs-14">Developer</label>
			    
			    @if(Session::has('sales'))
                    <p class="alert alert-info" style="padding:10px;">{{ Session::get('sales') }}</p>
                @endif
    			<!-- Modal -->
                <div class="modal fade" id="request_info" role="dialog">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                          <h4 class="modal-title">Developer</h4>
                        </div>
                        {!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'id'=>'agent_contact_form')) !!}
                        <div class="modal-body">
                    		<input type="hidden" name="property_id" value="" />
                    		<input type="hidden" name="agent_id" value="" />
                    		<input type="hidden" name="item_type" value="project" />
                            <input type="hidden" name="type" value="sales" />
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
                <!--
			    <a class="btn border w-100" style="border-color:#313131 !important" data-toggle="modal" data-target="#request_info" >Contact Us</a>    
			    <hr />
			    
			    <label class="label fs-14">Languages </label>
			    <p>Arabic, English</p>
			    
			     <label class="label fs-14">Real estate experience  </label>
			    <p>5 Years</p>
			    -->
    			<?php 
								$desc = (!empty($developer->informations))? strip_tags($developer->informations) : ''; 
								$active_read_more= 0;
								$des_len = 0;
								//hover-hide
								?>
								<div class="show_info fs-14">
									<p>
										<?php if(!empty($desc)){ $des_len = strlen($desc); echo substr($desc, 0, 73); } if($des_len > 73){ $active_read_more= 1; echo '..';} ?>
										@if($active_read_more == 1)
											<a class="read_more pt-36 text-black" style="cursor: pointer;">Read more</a>
										@endif
									</p>
								</div>
								<div class="hide_info fs-14" style="display:none;">
									<p>
										<?php echo $desc; ?>
										<a class="read_less pt-36 text-black" style="cursor: pointer;">Read less</a>
									</p>
								</div>
		</div>
		    <div class="col-sm-10 col-xs-12 mp-0 pr-0">
		        
            	<h2 class="fs-20 text-start">Project lisited by {{$developer->name}} <img src="{{url('/public/assets/line.webp')}}" alt="Line"></h2>
    		    @if(count($projects) > 0)
    		    <div class="row pt-36" id="load_more_project">
    		        <?php $comp_item = session_property(); ?>
    		        @foreach($projects as $item)
						<?php echo product_item($item); ?>
					@endforeach
    		    </div>
    		    @endif 
    		    @if($projects_c > 2)
    		    <center class="pb-70 pt-36">
        		    <input type="hidden" id="count_project" value="0" />
                    <input type="hidden" id="counter_project" value="0" />
        		    <button onclick="load_more_project()" class="btn btn-primary" id="read-more-sp1">Show More Project</button>
        		</center>
				@endif
				<p class="pt-70 fs-20 fw-600 mb-1">Property lisited by {{$developer->name}} <img src="{{url('/public/assets/line.webp')}}" alt="Line"></p>
    		    @if(count($properties) > 0)
					<!-- img-hw-fix -->
    		    <div class="row pt-36 property" id="load_more_data">
    		        <?php $comp_item = session_property(); ?>
    		        @foreach($properties as $property)
    		            <div class="col-xl-4 col-md-4 col-xxl-4 col-sm-12 col-xs-12 pl-0 pb-36 mpr-0">
							<?php echo property_item($property); ?>		
						</div>
    		        @endforeach
    		    </div>
    		    @endif
				@if($properties_c > 6) 
    		    <center class="pt-36">
        	        <input type="hidden" id="count_property" value="0" />
        	        <input type="hidden" id="counter" value="0" />
                    <button onclick="load_more_property()" class="btn btn-primary" id="sale_button1" style="width:250px; border: 2px solid black;">Show More Properties</a>
                </center>
				@endif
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
	$('.read_more').on('click', function(){
            $(this).parent().parent().hide();
            $(this).parent().parent().siblings('.hide_info').show();
        });
        $('.read_less').on('click', function(){
            $(this).parent().parent().siblings('.show_info').show();
            $(this).parent().parent().hide();
        });
    function load_more_property(){
        var get_from = $('#count_property').val();
        get_from = parseInt(get_from);
        var get_to = (get_from + 6);
        var counter = $('#counter').val();
        var developer_id = '{{$developer->id}}';
        if(counter == 0){
            $.ajax({
                type:'POST',
                url:'{{ url('/')}}/load_more_property',
                data:{
                   "get_from" : get_to,
                   "developer_id" : developer_id,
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
				  var proj_count = parseInt('{{$properties_c}}');
				  var get_current_count = get_to + 6;
				  if(res == '' || proj_count == get_current_count){
					  $('#sale_button1').hide();
				  }
                },
				error: function (error) {
					$("#loading_overlay").css("display", "none");
					colsole.log(error);
				}
            });
        }
    }
    
    function load_more_project(){
        var get_from = $('#count_project').val();
        get_from = parseInt(get_from);
        var get_to = (get_from + 2);
        var counter = $('#counter_project').val();
        var developer_id = '{{$developer->id}}';
        if(counter == 0){
            $.ajax({
                type:'POST',
                url:'{{ url('/')}}/load_more_projects',
                data:{
                   "get_from" : get_to,
                   "developer_id" : developer_id,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                    $('#counter_project').val(1);
                    $("#loading_overlay").css("display", "block");
                },
                success:function(res) {
                  $('#counter_project').val(0);
                  $('#load_more_project').append(res);
                  $('#count_project').val(get_to);
                  $("#loading_overlay").css("display", "none");
				  
				  var proj_count = parseInt('{{$projects_c}}');
				  var get_current_count = get_to + 2;
				  if(res == '' || proj_count == get_current_count){
					  $('#read-more-sp1').hide();
				  }
                },
				error: function (error) {
					$("#loading_overlay").css("display", "none");
					colsole.log(error);
				}
            });
        }
    }
  </script>
  @endpush