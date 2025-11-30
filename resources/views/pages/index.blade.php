@extends("app")
@section("content")
<style>
#newsletter h1{font-size: 16px;
margin-bottom: 15px;
line-height: 19px;}
#newsletter ul li{line-height: normal;text-align: left;margin-bottom: 10px;font-size: 12px;}
.Black{color:#000 !important;}
.item_tag {
    position: absolute;
    top: 10px;
    left: 0.7%;
}
.whatsapp_icon{position: absolute;
    right: 10px;
    top: 70px;
    font-size: 32px;}
    .m-0{margin:0;}
    .bFfKNg{width:100%;}

</style>

<div class="clearfix"></div>
     <?php
    	$slug = str_replace(url('/'),"",collect(request()->segments())->last());
    	$c_slug = ($slug == '')? 'home' : str_replace('/', '',$slug);
    	//echo "hhhh".$c_slug. "<br/>";
    	$mod_res = DB::table('webcontrol')->select('*')->where('slug', $c_slug)->first();
     
      if(!empty($mod_res->enable_modules)){
    	$en_modules = array();
    	if(strpos($mod_res->enable_modules,",") !=false){
    		$en_modules = explode(',', $mod_res->enable_modules);
    	}else{
    		$en_modules[] = $mod_res->enable_modules;
    	}
    	//print_r($en_modules);
    ?>
    <section class="bg pt-50" style="padding:30px 0 0;background:#fff;">
        <div class="container">
            <div class="row">
                <div class="col-md-12  col-inner">
                    <div class="align_center_content align_center_content2">
                       <h1 class="main-title text-white">{{$mod_res->heading}} </h1>
                       <p class="lead">
                       <?php 
					   $cou = (!empty($_COOKIE['country']))? $_COOKIE['country'] : '';
					   if($cou == 'Dubai'){
							echo html_entity_decode($mod_res->descriptions_other);
					   }else{
							echo html_entity_decode($mod_res->descriptions);
					   }
					    ?> 
                       </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
	@if(in_array("featured_properties", $en_modules))
		@if(!empty($featured_properties))
		<section class="bg pt-50">
				<div class="container">
				   <div class="row">
					  <div class="col-lg-12">
						 <div class="align_center_left">
							<h3 class=" text-white text-uppercase">Luxury Properties <?= @$_COOKIE['country']; ?> </h3>
						 </div>
						 <div class="owl-demo">
						 @foreach($featured_properties as $featured)
							<div class="item container1">
								<a href="{{ url('properties/'.$featured->property_slug.'/'.Crypt::encryptString($featured->id)) }}">
								 @if(!empty($featured->featured_image))
									<img class="image img-responsive featured_image" src="{{ URL::asset('public/upload/properties/'. $featured->featured_image) }}" alt="Image of Property"> 
								@else
									<img class="image img-responsive featured_image" src="{{ URL::asset('public/upload/gallery/default_property.gif') }}" alt="Image of Property"> 
								@endif
							   <div class="middle">
								  <div class="text-ovarlay"> {!! str_limit($featured->description,100) !!}  </div>
							   </div>
							   </a>
							   <div class="pdg-top-10 pdg-bottom-10 text-left">
								  <a class="Black" href="{{ url('properties/'.$featured->property_slug.'/'.Crypt::encryptString($featured->id)) }}">
									  <p class="f18 lh18 uppercase Black ellipsis mrg-bottom-10">{{$featured->property_name}}</p>
									  <p class="f14 lh14 ellipsis mrg-bottom-5"><?php echo str_replace(',', ' ', $featured->address); ?></p>
									  <ul class="f14 lh14 ellipsis features ellipsis mrg-bottom-10 list-unstyled list-inline">
										 <li class="feature left"><span class="separator"></span>sq ft : {{(!empty($featured->min_area))? $featured->min_area :'' }} - {{(!empty($featured->max_area))? ' | '.$featured->max_area :'' }}</li>
									  </ul>
									  <p class="f18 lh18 mrg-bottom-auto pw100 cf-group">
										 <span class="Black"> <span class="number">&#8377; <?php echo (!empty($featured->price))? $featured->price :'N/A' ?></span></span>
									  </p>
								  </a>
							   </div>
							</div>
						@endforeach
						 </div>
					  </div>
				   </div>
				</div>
			 </section>
		@endif
	@endif
	<?php /* ?>
		<section class="bg" style="padding-bottom:30px;">
            <div class="container">
               <div class="row">
                  <div class="col-md-12  col-inner">
                     <div class="">
                        <div class="align_center_content align_center_content2">
                           <h3 class="main-title text-white">{{$mod_res->heading}} </h3>
                           <div class="brd-top brd-white mrg-top-10 mrg-left-30 mrg-right-30">
                              <div></div>
                           </div>
                           <p class="lead">
                           <?php 
						   $cou = (!empty($_COOKIE['country']))? $_COOKIE['country'] : '';
						   if($cou == 'Dubai'){
								echo html_entity_decode($mod_res->descriptions_other);
						   }else{
								echo html_entity_decode($mod_res->descriptions);
						   }
						    ?> 
                           </p>
                        </div>
						<?php $blocks = blocks('home-banners'); ?>
						@foreach($blocks as $block)
                        <div class="col-md-4 col-sm-6 col-xs-12">
                           <div class="col-1">
                               <div class="border-hover"></div>
                              <a href="{{URL::to('/')}}/{{$block->url}}">
							  @if(isset($block->imageurl))
                                 <img class="center-block " src="{{ URL::asset('public/upload/website/'.$block->imageurl.'.jpg') }}">
                              @endif   
								 <p class="text-center">{{$block->heading}}  </p>
                              </a>
                           </div>
                        </div>
						@endforeach
                     </div>
                  </div>
                 
               </div>
                
            </div>
           
         </section>
        <?php */ ?>
        @if(in_array("featured_communities", $en_modules))
         <section class="bg" id="portfolio" style="padding-bottom:20px;">
            <div class="container-fluid">
               <div class="row">
                  <div class="portfolio-grid">
                     <div class="items prop_category">
                         <div class="text-center col-sm-12"><h2 class="main-title text-white">KNOW YOUR NEIGHBOURHOOD</h2></div>
						<?php $country=@$_COOKIE['country'];
						$cid = ($country == 'Dubai')? 250 : 103;
						//$comms = comm_blocks('communities',$country); 
						$comms = \App\Models\Community::where(['status'=>1,'featured'=>1, 'country_id'=>$cid])->orderBy('id', 'ASC')->get();
						?>
						@foreach($comms as $comm)
							<div class="col-sm-4 np">
							   <figure>
									<h3 class="hidden_hills"><a href="{{url('/')}}/communities/{{$comm->id}}/{{$comm->slug}}">{{$comm->name}} </a></h3>
									<div class="text-overlay">
									 <div class="info">
										<h3 class="text-white"><a href="{{url('/')}}/communities/{{$comm->id}}/{{$comm->slug}}">{{$comm->name}} </a></h3>
										<span>
										<?php //echo $descriptions = str_limit(html_entity_decode($comm->description), 35); ?>
										<a href="{{url('/')}}//communities/{{$comm->id}}/{{$comm->slug}}?q=new_developments"> View New Developments </a>
										</span>
									 </div>
									</div>
								@if(isset($comm->img))
                                 <img height="299" src="{{ url('/')}}/public/upload/locations/{{$comm->img}}" />
                              @endif 
							   </figure>
							</div>
						@endforeach
						<div class="text-center col-sm-12" style="padding-top:10px;"><a class="btn btn-border btn-blue" href="{{url('/')}}/locations"> View All <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a></div>
					</div>
                  </div>
               </div>
            </div>
         </section>
        @endif
		@if(in_array("featured_projects", $en_modules))
		    @if(!$featured_projects->isEmpty())
			 <section class="bg pt-50 mahendra_sproject" style="background:#fff;">
				<div class="container">
				   <div class="row">
					  <div class="col-lg-12">
						 <div class="text-center">
							<h3 class=" text-white text-uppercase">Featured Developments <?php // @$_COOKIE['country']; ?> 
							<span class="pull-right view_all_dev"><a class="btn btn-border btn-blue" href="{{ url('/new-projects-in-dubai') }}">View All Developments</a></span>
							</h3>
						 </div>
						 <div class="owl-demo" id="properties_ist">
    						 @foreach($featured_projects as $featured)
    						 <?php $location = \App\Models\Property_locations::where('property_id', $featured->id)->first();?>
    							<div class="item property-box">
    							    <div class="inner-box container1">
    							        <div class="border-hover"></div>
        								<a href="{{ url('new-project/in-dubai/'.$featured->project_slug) }}" class="img-container">
        								<?php
                                             $media_img_f = '';
                        				     $fmedia = \App\Models\Media::where('module_id', $featured->id)->where('featured', 1)->first();
                        				     if(!empty($fmedia->featured)){
                        				         if($fmedia->featured == 1){
                        				             if(!empty($fmedia->path)){
                        				                $media_img_f =   url('/').'/public/upload/media/'.$fmedia->path;
                        				             }
                        				         }
                        				     }
                                        ?>
                                        @if($media_img_f !='')
                                            <img class="img-responsive proj-img" style="max-height:300px !important;" src="{{ $media_img_f }}" />
                                        @else
        									<img class="img-responsive" src="{{ URL::asset('public/upload/gallery/default_property.gif') }}" alt="Image of Property"> 
        							@endif
        								</a>
        							   <!------------------------------------>
        							   <?php 
                        				    if(!empty($featured->listing_type)){
                        				        if($featured->listing_type =='Rental'){
                        				            $ltype = 'For Rent';
                        				        }
                        				        if($featured->listing_type =='Resale'){
                        				            $ltype = 'For Sale';
                        				        }
                        				        if($featured->listing_type =='Off plan'){
                        				            $ltype = 'New Development';
                        				        }
                        				    }
                        				    $curr_id = (!empty($featured->currency_id))? get_currency_id($featured->currency_id) : ''; 
                    				    ?>
        							    <div class="cat_item item_tag cat_tag"><a href="#" class="tag"> {{$ltype}}</a></div>
                                        <!--<div class="cat_item item_tag top_bg_trans">
                                           <a class="tag pull-right" onclick="add_to_compair({{$featured->id}})"><i class="fa fa-retweet" aria-hidden="true"></i></a>
                                        </div>-->
                                        <div class="bottom-sec text-left">
                            				<a href="{{ url('new-project/in-dubai/'.$featured->project_slug) }}" class="img-container">
                            				    <h2 style="font-size: 22px;">{{ $featured->ProjectName}}</h2>
                            					<div class="location">
                            					    <span style="font-size:14px">
                            					   <em>{{ (!empty($featured->community_id))? get_sub_community_data($featured->community_id)->name.',' : ''}} 
				{{ (!empty($featured->city_id))? get_community_data($featured->city_id)->name.',' : ''}} 
				{{ (!empty($featured->state_id))? get_city_data($featured->state_id)->name : ''}}</em>
                            					   </span>
                            					    <br />
                            @if(!empty($featured->askprice)) {{($featured->askprice == 'yes')? 'Price - ' : ''}} @else
						    {{ (!empty($featured->price_end))? 'Price - ' : 'Price Start From - ' }}
						    @endif  @if(!empty($featured->askprice)) {{($featured->askprice == 'yes')? 'Ask For Price' : '' }} @else
						    <?php $curr_id = (!empty($featured->currency_id))? get_currency_id($featured->currency_id) : ''; ?>
						    {{(!empty($curr_id->code))? $curr_id->code : ''}} {{ (!empty($featured->price))? $featured->price : ''}} @if(!empty($featured->price_end)) To <?php $curr_id = (!empty($featured->currency_id))? get_currency_id($featured->currency_id) : ''; ?>
						    {{(!empty($curr_id->code))? $curr_id->code : ''}} {{ (!empty($featured->price_end))? $featured->price_end : ''}}  @endif
						    @endif <br />
                            					<i class="fa fa-bed" aria-hidden="true"></i> {{$featured->bedroom}}
                            					</div>
                            				</a>
                                            <!--<div class="like_item">
                                            	@if(!Auth::check())
                                            	    <i class="fa fa-heart-o i1"  aria-hidden="true"></i>
                                            	    <i class="fa fa-heart i2" onclick="alert('Please login first to add property in favorite list')"  aria-hidden="true"></i>
                                                @endif
                                                @if(Auth::check())
                                                    <i class="fa fa-heart-o i1"  aria-hidden="true"></i>
                                            	    <i class="fa fa-heart i2" onclick="add_to_favorite('{{$featured->id}}','{{Auth::user()->id}}')"  aria-hidden="true"></i>
                                                @endif
                                            </div>-->
                            				<span class="whatsapp_icon"> <i class="fa fa-whatsapp fwhat" aria-hidden="true"></i></span>
                                    </div>
        							   <!------------------------------------>
        							   
    							   </div>
    							</div>
    						@endforeach
						 </div>
					  </div>
				   </div>
				</div>
			 </section>
			@endif
		@endif
		@if(in_array("video_section", $en_modules))
		<?php $intro = block('home-intro-video'); ?>
         <section class="bg" style="background:#fff;padding:40px 0px">
            <div class="row m-0">
                <div class="col-md-6">
                    <div class="align_center_content" style="padding:0 35px;">
                      <h3 class="main-title text-white">{{$intro->heading}}</h3>
                      <p class="lead"><?php echo $descriptions = html_entity_decode($intro->descriptions); ?></p>
                    </div>
                 </div>
                <div class="col-md-6">
                    <div style="position:relative;width:fit-content;height:fit-content;">
                        <a style="position:absolute;top:20px;right:1rem;opacity:0.8;" href="https://clipchamp.com/watch/S2wCSSvbbs0?utm_source=embed&utm_medium=embed&utm_campaign=watch">
                            <img style="height:22px;" src="https://clipchamp.com/e.svg" alt="Made with Clipchamp" />
                        </a>
                        <iframe allowfullscreen style="border:none; width:100%; min-width:100%; min-height:360px;" src="https://clipchamp.com/watch/S2wCSSvbbs0/embed" height="360"></iframe>
                    </div>
                <?php
                /*
                 if($intro->url){
                     echo html_entity_decode($intro->url);
                 }else{
                     echo '<iframe style="border-radius: 14px;" width="550" height="360" src="https://www.youtube.com/embed/uwvK1taYYSQ?rel=0" controls="controls" autoplay="false" frameborder="0"  allowfullscreen></iframe>';
                	 //echo '<video width="550" height="360" controls>
                	//		<source src="'.$intro->own_video_url.'" type="video/mp4">
                	//		</video>';
                 }
                 */
                ?>
               </div>
            </div>
         </section>
         <div class="clearfix"></div>
        @endif
    <!--  International Freatured projects -->
	<?php 
	/*
	if(in_array("featured_property_grid_slider", $en_modules)){ 
		if(count($featured_properties_i) > 0){
	?>

         <section class="bg pt-50">
            <div class="container">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="align_center_left">
                        <h3 class=" text-white text-uppercase">Luxury Project Dubai </h3>
                     </div>
                     <div class="owl-demo">
					 @foreach($featured_properties_i as $featured)
                        <div class="item container1">
						<?php
						$img = $featured->featured_image;
						$abso   = 'http';
						$f_abs = strpos($img, $abso);
						if ($f_abs === false) {
							$path = URL::asset('public/upload/properties/'.$img.'-b.jpg');
						}else{
							$path = $img;
						}
						?>
						<a href="{{ url('properties/'.$featured->property_slug.'/'.Crypt::encryptString($featured->id)) }}">
								 @if(!empty($featured->featured_image))
									<img class="image featured_image" src="{{$path}}" alt="Image of Property"> 
								@else
									<img class="image featured_image" src="{{ URL::asset('public/upload/gallery/default_property.gif') }}" alt="Image of Property"> 
								@endif
						</a>		
                           <div class="middle">
                              <div class="text-ovarlay">{!! str_limit($featured->description,100) !!}</div>
                           </div>
                           <div class="pdg-top-10 pdg-bottom-10">
                              <a href="{{ url('properties/'.$featured->property_slug.'/'.Crypt::encryptString($featured->id)) }}">
                              <p class="f18 lh18 uppercase white ellipsis mrg-bottom-10">{{$featured->property_name}}</p>
                              <p class="f14 lh14 ellipsis mrg-bottom-5">{{$featured->address}}</p>
                              <ul class="f14 lh14 ellipsis features ellipsis mrg-bottom-10 list-unstyled list-inline">
                                 <li class="feature left">{{$featured->property_purpose}}</li>
                                 <li class="feature left"><span class="separator"></span>{{(!empty($featured->no_of_bhk))? ' | '.$featured->no_of_bhk : ''}}</li>
                                 <li class="feature left"><span class="separator"></span>{{(!empty($featured->size))? ' | '.$featured->size :'' }} {{(!empty($featured->property_sub_type))? '| '.$featured->property_sub_type : ''}}</li>
                              </ul>
                              <p class="f18 lh18 mrg-bottom-auto pw100 cf-group">
                                 <span class="white"> <span class="number">{{$featured->price}}</span></span>
                              </p>
                              </a>
                           </div>
                        </div>
					@endforeach
					 </div>
                  </div>
               </div>
            </div>
         </section>
		<?php 
		}
	} */ ?>
    <!-- end international Freatured projects -->
    @if(in_array("work_with_us_and_enquiry", $en_modules))
		<?php $work = block('work-with-us'); ?>
         <div class="parallax inverse-wrapper" <?php if(!empty($work->imageurl)){ echo 'style="background-image:url('.URL::asset('public/upload/website/'.$work->imageurl.'.jpg').')"'; } ?> id="newsletter">
            <div class="shadow_section"></div>
            <div class="container inner_news text-center">
               <div class="row">
                  <div class="col-md-6 np">
                     <div class="contact-tile back_dark bg widget_ftr">
						<strong class="main-title no-line text-white">{{$work->title}}</strong>
                        <h1 class="main-title no-line text-white">{{$work->heading}}</h1>

                        <?php echo html_entity_decode($work->descriptions); ?>
						<a href="{{URL::to('/')}}/{{$work->url}}" class="btn btn-outline btn-blue">GET STARTED NOW <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
                     </div>
                  </div>
				  <?php $enquire = block('enquire-now'); ?>
                  <div class="col-md-6 np">
                     <div class="news_letter_section">
                        <h3 style="text-transform:uppercase;margin-bottom:10px" class="main-title no-line text-center text-white ">{{$enquire->heading}}</h3>
                        <?php //echo html_entity_decode($enquire->descriptions); ?>
                        <div class="newsletter-wrapper">
                           <div id="mc_embed_signup" class="newsletter-form">
                              {!! Form::open(array('url' => 'home_contact_sendemail','class'=>'','id'=>'contactform','role'=>'form')) !!}
                                 <input type="text" class="news_form" name="name" placeholder="Your Name" required="">
                                 <input type="text" class="news_form" name="email" placeholder="Your Email" required="">
                                 <input type="text" class="news_form" name="phone"   id="phone" placeholder="Your Phone" required="" style="margin-bottom:12px !important;">
                                 <input type="hidden" class="news_form" name="website" placeholder="Your website" >
                                 <input type="hidden" name="subject" placeholder="Inquire Form - Home Page" >
                                 <textarea type="textarea" class="news_form" name="your_message" placeholder="Message" ></textarea>     
                                 <button type="submit" class="btn join_btn btn-default" name="subscribe">Submit <i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
    @endif     
    <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title text-center">Thank You!</h4>
        </div>
        <div class="modal-body text-center">
            <div class="alert alert-success alert-dismissible">
                <h3>Your information has been successfully submitted. </h3> 
                <p>Someone from our team will get in touch with you shortly.</p>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>

<?php 
  }
?>
@endsection
@push('scripts')
    <script>
    $("#contactform").submit(function(e) {

        e.preventDefault(); // avoid to execute the actual submit of the form.
    
        var form = $(this);
        var url = form.attr('action');
        $.ajax({
               type: "POST",
               url: url,
               data: form.serialize(), // serializes the form's elements.
               beforeSend: function(){
                 $("#loading_overlay").css("display", "block");
              },
               success: function(data)
               {
                   // $('#contactform').reset("reset");
                       $('#contactform')[0].reset();
                   
                       $('#myModal').addClass('in');
                       $('#myModal').modal('show');
                   
                    $("#loading_overlay").css("display", "none");
               }
             });
    
    
    });
    function Send(pid){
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
    
</script>
@endpush