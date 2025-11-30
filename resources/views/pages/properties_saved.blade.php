@extends("app")
@section('head_title', 'Saved Properties | '.getcong('site_name') )
@section('head_url', Request::url())
@section("content")
<div class="pl-0 pr-0 gray-bg m-no-bg">
    <div class="container p-0">
        <div class="row top-list-row">
            @include("_particles.search")
        </div>
    </div>
</div>
<div class="container-xxl pl-0 pr-0">	
    <?php if(!empty($type_data->descriptions)){ 
    $desc = $type_data->descriptions;
    
    if($desc != ''){
    ?>
    	<div class="col-xs-12 ps-0 light-bg hhh">
        	<div class="col-sm-6" style="border-right: 1px solid #333;">
            	<h2>{{@$type_data->heading}}</h2>
            	<?php 
            	echo html_entity_decode($desc); ?>
            	<a data-toggle="modal" data-target="#request_info" class="open-enquiry white_bg">Send Enquiry</a>
            	<div class="clearfix"></div>
        	</div>
        	<div class="col-sm-6 ps-0">
            	<?php if(!empty($type_data->imageurl)){ ?>
            		<div style="height: 214px; background-image: url('<?php echo URL::asset('public/upload/website/'.$type_data->imageurl); ?>'); background-size: cover;"></div>
            	<?php } ?>
        	</div>
    	</div>
    <?php
    }
    
}else{ 
	  $slug = str_replace("https://luxiador.com","",collect(request()->segments())->last());
	  $c_slug = ($slug == '')? 'home-india' : str_replace('/', '',$slug);
	  
	  $mod_res = DB::table('webcontrol')->select('*')->where('slug', $c_slug)->first();
    ?>
    @if(Session::has('flash_message_agent'))
        <div class="modal fade in" id="myModal" role="dialog">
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
    @endif
	<div class="col-xs-12 ps-0 light-bg">
	    <?php if(!empty($mod_res->imageurl)){ ?>
	    <div class="col-sm-6 ps-0" style="border-right: 1px solid #333;">
		    <div style="height: 250px; background-image: url('<?php echo URL::asset('public/upload/website/'.$mod_res->imageurl.'.jpg'); ?>'); background-size: cover;"></div>
	    </div>
	    <?php } ?>
    	<?php if(!empty($mod_res->descriptions)){ ?>
        	<div class="col-sm-6">
        	<h2>{{ucfirst(@$mod_res->heading)}}</h2>
        	<?php 
        	echo html_entity_decode(@$mod_res->descriptions); ?>
        	<a data-toggle="modal" data-target="#request_info" class="open-enquiry white_bg">Send Enquiry </a>
        	</div>
	    <?php } ?>
	</div>
<?php }?>
    <?php /*
	<div class="col-xs-12 count_box">
    	<span class="text-right"><span class="num">{{(!empty($count))? $count : ''}}</span> results</span>
	</div> */ ?>
</div>
 <div class="container p-0" id="search_data">
    <div class="row mp-20 pt-40 mpt-43">
        <h1 class="p-0">Favorite Propeties</h1>
        <p class="p-0">our best Saved Properties</p>
    </div>
    <div class="row pb-24 mp-20 mpb-10" id="load_more_data">
        <?php $i= 1; ?>
    	@if(!empty($saved_property))
            @foreach($saved_property as $item)
            	<?php 
            	$type = $item->type;
            	$title = '';
            	if($type == 'property'){
            	    $property = \App\Models\Properties::where('id', $item->property_id)->first();
            	    $link =url($property->property_slug);
            	    $building = $property->building;
            	    $title = str_limit($property->property_name, 35);
            	    
            	    if(!empty($property->project_id)){
            		    $gpd = get_project_byid($property->project_id);
            		    $name= (!empty($gpd->name))? $gpd->name : '';
            		}else{
            		    $name = $building;
            		}
            	}
            	if($type == 'project'){
            	    $property = \App\Models\Projects::where('id', $item->property_id)->first();
            	    
                    $commu = (!empty($property->BuildingName))? $property->BuildingName : '';
                    if(!empty($property->city_id)){
                        $cid = get_community_data($property->city_id);
                        $commu = str_replace(' ', '-', strtolower($cid['name']));
                        $name = $property->ProjectName;
                    }
                    $link = url('/dubai/'.$commu.'/'. $item->project_slug);
            	    $building = $property->BuildingName;
            	    //$title = (!empty($property->sub_community_id))? get_project_data($property->sub_community_id)->name : $building;
            	}
            	?>
                <div class="col-xl-4 col-md-4 col-xxl-4 col-sm-12 col-xs-12 pl-0 pb-36 mpr-0">
                    <div class="card" style="width: 100%;">
            		    <div class="card-header card_mobile">
            			  	<label class="card_label"><input type="checkbox" class="form-check-input" id="pro_{{ (!empty($property->id))? $property->id : 0}}" onclick="add_to_compair_property({{ (!empty($property->id))? $property->id : 0}}, $type)"> <label class="text-black">Compare</label></label>
            			</div>
            		    <a href="{{$link}}" class="img-container">
                            <?php 
                			    $pp_id = (!empty($property->id))? $property->id : 0;
                			    $pmg = \App\Models\Media::where(['module_id'=>$pp_id,'module_type'=>'property','featured'=> 1])->first(); 
                			?>
                            @if(!empty($pmg->path))
                                <img class="card-img-top mh-active" src="{{ url('/')}}/public/upload/media/thumbnail/{{ $pmg->path}}" alt="{{$title}}" />
                            @else
                                <img class="card-img-top mh-active" src="{{ URL::asset('public/upload/gallery/default_property.gif') }}" alt="{{$title}}" />
                            @endif
            		    </a>
            		    <div class="card-body card-body-abs w-100">
            		        <?php
            		        $cl = '';
            		        $uid = (!empty(Auth::user()->id))? Auth::user()->id : 0;
            		        if($uid !=0){
            		            /* */
            			        $like = \App\Models\SavedProperty::where(['type'=>'property', 'user_id'=>$uid ])->where('property_id', $pp_id)->first();
            			        $lpid = (!empty($like->property_id))? $like->property_id : 0;
            			        if($lpid == $pp_id){
            			            $cl = 'clicked';
            			        }
            		        }
            		        ?>
            		        
            	  			<i style="cursor: pointer;" class="fa text-white hart-icon {{$cl}} {{($cl == 'clicked')? 'fa-heart' : 'fa-heart-o'}}" id="fav_icon2_{{$pp_id}}" onclick="add_to_favorite('{{$pp_id}}','{{$uid}}', '{{$type}}')"  aria-hidden="true"></i>
            	  			
            	  			<label class="fs-price pull-right">
            	  			    <?php 
            	  			    if(!empty($property->price)){
            	  			        if(strpos($property->price, ',') !== false) {
            	  			            $price = $property->price;
            	  			        }else{
            	  			            $price = number_format($property->price);
            	  			        }
            	  			    }else{
            	  			       $price = number_format($property->price); 
            	  			    }
            	  			    ?>
            					{{($price !=0)? getcong('currency_sign').''.$price : ''}}
            				</label>
                        </div>
                    </div>
                    <div class="row pt-15">
            		    	<div class="col-8 p-0">
            		    		<h5><b><a href="{{$link}}" class="link">{{$name}}</a></b></h5>
            		    		<p class="card-text">{{ (!empty($property->community_id))? get_sub_community_data($property->community_id)->name : ''}}, {{ (!empty($property->city_id))? get_community_data($property->city_id)->name : ''}}</p>
            		    	</div>
            		    	<div class="col-4 p-0"> 
            		    	    <?php 
                		    	    $ltype =(!empty($property->occupancy))? $property->occupancy : '';
                				    $area_size = (!empty($property->area_size))? $property->area_size : 2;
                				    $asize_id = get_area_size_id($area_size);
                				?>
            		    	    <p class="card-text" style="text-align: right; font-size: 12px;"> {{(!empty($property->bedroom))? ' | '.str_replace('1 bedrooms', '1 bedroom', $property->bedroom) : ''}}<br> {{number_format($property->area)}} {{(!empty($asize_id->name))? $asize_id->name : '' }}  <br> {{$ltype}} </p>
            		    	</div>
                        </div>
                </div>
        	    <?php $i++; ?>
            @endforeach
        @else
    		<p class="text-center">No Record Found...</p>
    	@endif
    </div>
 </div>
  <!-- End of Recent Properties -->
<hr />
<div class="container">
    <div class="clearfix"></div>
    <h6 id="popular_searches_title"></h6>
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


