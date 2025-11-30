<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500;1,600;1,700&display=swap');
	p span {font-size: 11px; color: #545454; font-family: 'Inter', sans-serif !important;}
body p{font-family: 'Inter', sans-serif !important;}
	.f-play{font-family: 'Playfair Display', serif !important;}
@page {margin:0px 40px;}
    header {position: fixed;top:93%;left: 0px;right: 0px;padding:20px 0 10px 0;background-color: #fff;color: white;text-align: left; width:100%; border-top: 1px solid #CBCBCB;}
    footer {position: fixed;bottom: -60px;left: 0px;right: 0px;height: 50px;background-color: #000;color: white;text-align: center;line-height: 35px;}
    .text_center{text-align: center; color: #000; line-height:20px; width:100%;float:left;}
    .w_100{width:100%;clear:both;min-width:100%;max-width:90%;}
    .w-50{width:50%;}
    .text-center{text-align:center;}
    .property_sticky {border-bottom: 1px solid #535050;margin: 0 0 15px 0;}
    .img-responsive{width: 440px;max-height: 250px;}
    p{font-family: 'Inter', sans-serif !important;font-style: normal;font-weight: normal;font-size: 14px;line-height: 17px; color: #333333;}
    .small{font-size: 12px;line-height: 15px;letter-spacing: 0.04em; font-family: 'Inter', sans-serif !important;}
    .bordor_bottom{border-bottom: 1px solid #535050;}
    .col-1{width:50%; float:left;}
    .value{width:50%; float:right;}
    .bordered tr td{border-bottom:1px solid #000;}
    ul.list-inline{width:100%;float:left; font-family: 'Inter', sans-serif !important;}
    ul.list-inline li{list-style: none; font-family: 'Inter', sans-serif !important;} 
    ul.list-inline li::before{content: "\00BB"; padding-right:10px; font-family: 'Inter', sans-serif !important;}
    .box1{padding:20px;text-align: center;color: #000;background: #F7F7F7;}
    .label{font-family: 'Inter', sans-serif !important;font-style: normal;font-weight: 600;font-size: 12px;line-height:20px; text-transform: uppercase; color: #757575;}
    .ament, .ament{font-size: 14px;padding:0;margin:0;line-height:22px;font-weight:500;font-family: 'Inter', sans-serif !important;font-style: normal;color: #141414;}
    .pl-25{padding-left:25px;}
    .text-uppercase {text-transform: uppercase;}
    header a{text-decoration: none}
    header a:after { width:100%;text-align:right; float:right;text-decoration: none; color:#000;content:counter(page);}
    .desc_list{width:100%; float:left; font-family: 'Inter', sans-serif !important;}
    .desc_list li{width:50%;float:left; list-style:none;line-height:18px; font-size:18px; font-family: 'Inter', sans-serif !important;}
    .page-break {page-break-after: always;}
    a{color: #000;text-decoration:none;}
    .btn, .button{font-family:inter;font-style: normal;font-weight: normal;font-size: 12px;line-height: 14px;text-decoration: none;border: 1px solid #E2E2E2;border-radius:50%;text-align: center;padding: 6px 12px; width:146px;}
    .icon{line-height:18px;margin-top:4px;}
</style>
</head>
<?php
//$data->item_type
$location = \App\Models\Property_locations::where('property_id', $data->id)->first();
$faci = \App\Models\Facilities::where('property_id', $data->id)->first();
$prices = \App\Models\Propertiesprices::where('property_id', $data->id)->first();
$units = \App\Models\Units::where('module_id', $data->id)->where('module_type', 'project')->whereNull('listing_ids')->get();
$country = (!empty($_COOKIE['country'])) ? $_COOKIE['country'] : 'India';
$country_id = '250';
$developer = \App\Models\Internationaldevelopers::where('id',$data->developer_id)->first();
$sub_props = \App\Models\Units::where('module_id', $data->id)->where('module_type', 'project')->whereNotNull('listing_ids')->first();
?>
<body class="bg">
        <header>
           <a href="{{url('/')}}"><img width="108" height="26" src="{{url('/public/assets/logo.svg')}}"></a>
        </header>
        <main>
            <div style="padding-top:238px;">
			<?php 
			$pname = '';
			if(!empty($data->property_name)){ $pname = strtolower($data->property_name); }
			if(!empty($data->ProjectName)){ $pname = strtolower($data->ProjectName);}
			if(!empty($pname)){
			$pname = ucwords($pname);
			}
			?>
                <h1 class="f-play" style="font-weight:600;font-family: 'Playfair Display', serif !important;font-size:48px;line-height: 60px;margin:0;color: #000000;">{{$pname}}</h1>
				<span style="width:100%;font-size:14px;color:#545454;font-family:'Inter';padding-bottom:8px;">{{ (!empty($data->city_id))? get_community_data($data->city_id)->name.',' : ''}} {{ (!empty($data->state_id))? get_city_data($data->state_id)->name : ''}}</span>
            </div>
			<div style="width:100%; float:left; padding-top:8px;">
                <?php $pmg = \App\Models\Media::where('module_id',$data->id)->where('featured', 1)->first(); ?>
                @if(!empty($pmg->path))
					<img style="width:100%; float:left; min-height: 294px;" src="{{ url('/')}}/public/upload/media/{{ $pmg->path}}" />
                @else
					<img style="width:100%; float:left; min-height: 294px;" src="{{ URL::asset('public/upload/gallery/default_property.gif') }}" />
                @endif
            </div>
			<div class="w_100"><p>&nbsp;</p></div>
		<div class="w_100" style="float:left;padding-top:8px;padding-bottom:8px;">
		<table style="width:100%;" cellpadding="4" cellspacing="4">
			<tr>
			<td>
				<p class="label">UNIT</p>
				<p class="ament">From <?php if(!empty($data->bedroom)){ echo bedroom($data->bedroom); } ?></p>
			</td>
			<td>
				<p class="label">Price Starts</p>
				<p class="ament">
					<?php $curr_id = (!empty($data->currency_id))? get_currency_id($data->currency_id) : ''; ?>
					{{(!empty($curr_id->code))? $curr_id->code : ''}} {{ (!empty($data->price))? number_format($data->price) : ''}}
				</p>
				<p class="label" style="padding-top:8px;">Sizes Starts</p>
				<p class="ament">
					<?php 
						if(!empty($data->area_size)){ 
							$data->area_size = $data->area_size; 
						}else{ 
							$data->area_size = 2; 
						}
						$asize_id = get_area_size_id($data->area_size); 
					?>
					{{$data->area}} {{(!empty($asize_id->name))? $asize_id->name : '' }}
				</p>
			</td>
			<td>
				<p class="label">Developer</p>
				<p class="ament" style="padding-bottom:4px;">{{$developer->name}}</p>
				<p class="label" style="padding-top:4px;">Type</p>
				<p class="ament">
					<?php 
						$unit = array();
						if(!empty($location->apartment)){ $unit[] = str_replace(',', ', ', $location->apartment); }
						if(!empty($location->villa)){ $unit[] = str_replace(',', ', ',$location->villa);}
						if(!empty($location->user_commercial)){ $unit[] = str_replace(',', ', ',$location->user_commercial);}
						if(!empty($location->land)){ $unit[] = str_replace(',', ', ',$location->land); }
						if(!empty($unit)){
							$i=1;
							$il = count($unit);
							$ut = '';
							foreach($unit as $u){
								$ut .= (!empty($u))? $u : '';
								$ut .= ($il > $i)? ', ': '';
								$i++;
							}
							echo $ut;
						}
					?>
				</p>
			</td>
			</tr>
		</table>
		</div>
        <div class="page-break"></div>
            <div class="w_100">
			<div class="w_100"><p>&nbsp;</p></div>
                <div class="w_100">
                    <?php
                        $g_ids = (!empty($data->gallery_media_ids))? $data->gallery_media_ids : '';
                        $gallery = array();
                        if (strpos($g_ids, ',') !== false) {
                            $gallery = explode(",",$g_ids);
                        }else{
                           $gallery[] = $g_ids; 
                        }
                        $gallerys = \App\Models\Media::whereIn('id',$gallery)->orderBy('media_order')->take(4)->get();
						$g=1;
                    ?>
                     @if(!$gallerys->isEmpty())
                        @foreach($gallerys as $gallery_img)
						<div style="width:48%; display: inline-block; vertical-align: top; box-sizing: border-box;">
							<div style="width: 100%; padding: 8px; box-sizing: border-box;">
								<div style="display: inline-block; width: 100%;
									@if($g == 1 || $g == 3) padding-right:16px; @endif 
									@if($g == 2 || $g == 4) padding-left:16px; @endif">
									<img style="width: 100%; height: 250px; display: block;" src="{{ asset('/public/upload/media/'.$gallery_img->path) }}" alt="Media Image" />
								</div>
							</div>
						</div>

							<?php if($g % 2 == 0){ echo '</div><div class="w_100" style="padding-top:16px;">';} ?>
							<?php $g++; ?>
							
                        @endforeach
                     @endif
                </div>
				<div class="w_100"><p>&nbsp;</p></div>
                <div style="width:100%; display:block;vertical-align: top;padding-top:16px;">
                    <h2 class="label">Description</h2>
    			    <p style="color: #545454 !important;">
					<?php 
					$desc = '';
					if(!empty($data->Description)){
						$desc = strip_tags($data->Description, '<p>');
					}
					if(!empty($data->description)){
						$desc = strip_tags($data->description, '<p>');
					}
					$desc = str_replace('<p></p>', '', str_replace('<p>&nbsp;</p>', '', $desc)); 
					$desc = substr($desc,0,1050).'..';
					echo $desc; 
					?>
					</p>
                </div>
				<div class="w_100"><p>&nbsp;</p></div>
            </div>
            <div class="page-break"></div>
			<div class="w_100"><p>&nbsp;</p></div>
			<div style="width:100%; float:left; margin-top: -20px;">
                <?php $pmg = \App\Models\Media::whereIn('id',$gallery)->orderBy('id', 'desc')->first(); ?>
                @if(!empty($pmg->path))
                <img style="width:100%; float:left; min-height: 294px;" src="{{ url('/')}}/public/upload/media/{{ $pmg->path}}" />
                @else
                 <img style="width:100%; float:left; min-height: 294px;" src="{{ URL::asset('public/upload/gallery/default_property.gif') }}" />
                @endif
            </div>
			<?php $amen = array(); ?>
			@if(@$faci->kitchen_open_plan == 'yes')<?php $amen[] = 'Open Plan Kitchen'; ?>@endif
			@if(@$faci->kitchen_closed == 'yes') <?php $amen[] = 'Closed Kitchen'; ?>@endif
			@if(@$faci->back_kitchen == 'yes') <?php $amen[] = 'Back Kitchen'; ?>@endif
			@if(@$faci->dry_pantry == 'yes') <?php $amen[] = 'Dry pantry'; ?>@endif
			@if(@$faci->maid_quarters == 'yes') <?php $amen[] = ($faci->maid_quarters_qty > 1)? $faci->maid_quarters_qty.' Maid Rooms': 'Maid Room'; ?>@endif
			@if(@$faci->driver_quarters == 'yes') <?php $amen[] = 'Drivers Room'; ?>@endif
			@if(@$faci->storage_room == 'yes') <?php $amen[] = ($faci->storage_room_qty > 1)? $faci->storage_room_qty.' Storage Rooms' : 'Storage Room'; ?>@endif
			@if(@$faci->laundry_room == 'yes') <?php $amen[] = 'Laundry Room'; ?>@endif
			@if(@$faci->study_room == 'yes') <?php $amen[] = ($faci->study_room_qty >1)? $faci->study_room_qty.' Study Rooms' : 'Study Room'; ?>@endif
			@if(@$faci->games_room == 'yes') <?php $amen[] = 'Games Room'; ?>@endif
			@if(@$faci->library == 'yes') <?php $amen[] = 'Library'; ?>@endif
			@if(@$faci->cinema_room == 'yes') <?php $amen[] = 'Cinema Room'; ?>@endif
			@if(@$faci->landing_area == 'yes') <?php $amen[] = 'Landing Area'; ?>@endif
			@if(@$faci->wine_cellar == 'yes') <?php $amen[] = 'Wine Cellar'; ?>@endif
			@if(@$faci->terraces == 'yes') <?php $amen[] = 'Terraces'; ?>@endif
			@if(@$faci->balconies == 'yes') <?php $amen[] = ($faci->balconies_qty > 1)? $faci->balconies_qty.' Balconies': 'Balconie'; ?>@endif
			@if(@$faci->basement == 'yes') <?php $amen[] = 'Basement'; ?>@endif
			@if(@$faci->furnished == 'yes') <?php $amen[] = 'Furnished & Unfurnished Options available'; ?>@endif
			@if(@$faci->built_in_wardrobes == 'yes') <?php $amen[] = ($faci->built_in_wardrobes_qty > 1)? $faci->built_in_wardrobes_qty.' Built-in wardrobes': 'Built-in wardrobe'; ?>@endif
			@if(@$faci->walk_in_closets == 'yes') <?php $amen[] = 'Walk in closets'; ?>@endif
			@if(@$faci->smart_home_technology == 'yes') <?php $amen[] = 'Smart home technology'; ?>@endif
			@if((!empty($faci->equipped_kitchen)) || (!empty($faci->equipped_kitchen_stove)) || (!empty($faci->equipped_kitchen_fridge)) || (!empty($faci->equipped_kitchen_dish_washer)))
				<?php $amen[] = 'Kitchen Equipment '. (!empty($faci->equipped_kitchen))? str_replace(',',', ',$faci->equipped_kitchen) : ''; ?>
			@endif
			@if((!empty($faci->kitchen_Countertops_tile)) || (!empty($faci->kitchen_Countertops_wood)) || (!empty($faci->kitchen_Countertops_cement)) || (!empty($faci->kitchen_Countertops_marble)) || (!empty($faci->kitchen_Countertops_composite)))
				<?php $amen[] = 'Kitchen Countertops '. (!empty($faci->kitchen_Countertops_tile))? $faci->kitchen_Countertops_tile : ''; ?>
			@endif
			@if((!empty($faci->flooring_tile)) || (!empty($faci->flooring_wood)) || (!empty($faci->flooring_carpet)) || (!empty($faci->flooring_stone)))
				<?php $amen[] = 'Flooring '. (!empty($faci->flooring_tile))? $faci->flooring_tile : ''; ?>
			@endif
			@if(@$faci->equipped_laundry == 'yes') <?php $amen[] = 'Equipped Laundry'; ?>@endif
			@if(@$faci->reception_service == 'yes') <?php $amen[] = 'Reception Service'; ?>@endif
			@if(@$faci->concierge_service == 'yes') <?php $amen[] = 'Concierge Service'; ?>@endif
			@if(@$faci->valet_parking == 'yes') <?php $amen[] = 'Valet parking'; ?>@endif
			@if((!empty($faci->swimming_pool)) || (!empty($faci->swimming_pool_private)) || (!empty($faci->swimming_pool_communal)) || (!empty($faci->swimming_pool_overflow)) || (!empty($faci->swimming_pool_heated)) || (!empty($faci->swimming_pool_infinity)) || (!empty($faci->swimming_pool_cooled)) || (!empty($faci->swimming_pool_standard)) || (!empty($faci->swimming_pool_both)))
				<?php $amen[] = 'Swimming Pool'.
				(!empty($faci->swimming_pool_private))? ' Private ' : '' .
				(!empty($faci->swimming_pool_communal))? 'Communal ' : ''.
				(!empty($faci->swimming_pool_overflow))? 'Overflow ' : ''.
				(!empty($faci->swimming_pool_heated))? 'Temperature Control ' : ''.
				(!empty($faci->swimming_pool_infinity))? 'Infinity ' : '' .
				(!empty($faci->swimming_pool_cooled))? 'Cooled ' : '' .
				(!empty($faci->swimming_pool_standard))? 'Standard ' : '' .
				(!empty($faci->swimming_pool_both))? 'Both' : '';
				?>
			@endif
			@if(@$faci->Jacuzzi == 'yes') <?php $amen[] = 'Jacuzzi'; ?>@endif
			@if(@$faci->steam_room == 'yes') <?php $amen[] = 'Steam Room'; ?>@endif
			@if(@$faci->sauna == 'yes') <?php $amen[] = 'Sauna'; ?>@endif
			@if(@$faci->Gymnasium == 'yes')
				@if((!empty($faci->Gymnasium)) || (!empty($faci->gymnasium_private)) || (!empty($faci->gymnasium_communal)) || (!empty($faci->gymnasium_both)))
					<?php $amen[] = 'Gymnasium '.
					(!empty($faci->gymnasium_private))? ' Private' : ''.
					(!empty($faci->gymnasium_communal))? ' Communal' : ''.
					(!empty($faci->gymnasium_both))? ' Both' : ''; ?>
				@endif
			@endif
			@if(@$faci->tennis_court == 'yes')<?php $amen[] = 'Tennis Court'; ?>@endif
			@if(@$faci->squash_court == 'yes')<?php $amen[] = 'Squash Court'; ?>@endif
			@if(@$faci->basketball_court == 'yes')<?php $amen[] = 'Basketball Court'; ?>@endif
			@if(@$faci->golf_course== 'yes') <?php $amen[] = 'Golf Course'; ?>@endif
			@if(@$faci->bbo == 'yes') <?php $amen[] = 'BBQ'; ?>@endif
			@if(@$faci->private_elevator == 'yes') <?php $amen[] = 'Private Elevator'; ?>@endif
			@if(@$faci->child_play_area == 'yes') <?php $amen[] = 'Children Play Area'; ?>@endif
        	@if(@$faci->allocated_parking == 'yes') <?php $amen[] = ($faci->allocated_parking > 1)? $faci->allocated_parking.' Allocated Parkings': 'Allocated Parking'; ?>@endif
        	@if(!empty($faci->add_any_additional_amenties))
        	<?php
        	$any_amenties = $faci->add_any_additional_amenties;
        	$anyamenties = array();
        	if (strpos($any_amenties, ',') !== false) {
        		$anyamenties = explode(",",$any_amenties);
        	}else if(strpos($any_amenties, "\n") !== FALSE){
        		$anyamenties = explode("\n",$any_amenties);
        	}else{
        		$anyamenties[] = $any_amenties;
        	}
        	?>
        	@endif
        	@if(!empty($anyamenties))
    			@foreach($anyamenties as $aaf)
    				<?php $amen[] = $aaf; ?>
    			@endforeach
			@endif
			<div class="w_100" style="padding-top: 16px;">
			    <p class="label" style="padding-bottom:9px;">Amenities</p>
			    <?php $a=1; 
			    foreach($amen as $am){
					if($a <= 16){ ?>
						<div style="width:50%; float:left;">
							<ul style="margin-top:0;margin-bottom:0;padding-top:4px;padding-bottom:4px;line-height:unset;"> 
								<li class="ament" style="margin-top:0;margin-bottom:0;padding-top:0;padding-bottom:0;line-height:unset;">{{$am}}</li>
							</ul>
						</div>
						<?php echo ($a % 2 == 0)? '</div><div class="w_100">' : '';
					}
					$a++;
			    }
				?>
			</div>
			@if(!empty($developer))
			<div class="w_100" style="padding-top:16px;">
			    <p class="label" style="padding-bottom:9px;">Developer</p>
				<div style="width:20%; float:left;text-align:center;">
					<a class="w_100" href="{{url('/developers/'.$developer->seo_slug)}}">
						@if($developer->image)
							<?php 
							$_devimg = public_path().'/upload/developers/'.$developer->image;
							if(!file_exists($_devimg.'.png')){
								convertWebpToPng($_devimg.'.webp',$_devimg.'.png');
							}
							?>
							<img style="width:96px;float:left;border: 1px solid #E2E2E2;border-radius:300%;" src="{{url('/public/upload/developers/'.$developer->image.'.png')}}" alt="{{$developer->name}}">
						@else
						<img style="width:96px;float:left;border: 1px solid #E2E2E2;border-radius:300%;" src="{{ URL::asset('public/site_assets/img/agent_default.jpg') }}" alt="{{$developer->name}}">
						@endif
					</a>
				</div>
				<div style="float: left;width: 80%;">
				    <div class="w_100">
						<p style="font-size: 12px; padding:0; margin:0;">
							<h4 style="font-weight: bold;font-size: 18px;line-height: 26px;margin:0; padding:0; font-family: 'Inter', sans-serif !important;">{{(!empty($developer->name))? $developer->name : ''}}</h4>
							  @if(!empty($developer->informations))
								  <?php echo substr(strip_tags($developer->informations),0,150).'..'; ?>
							  @else
								<?php echo substr($data->Description,0,150).'...'; ?>
							  @endif
    					</p>
    				</div>
    			</div>
			</div>
			@endif
			<div class="page-break"></div>
			<div class="w_100"><p>&nbsp;</p></div>
			<div class="w_100">
    			@if(!empty($data->agent_id))
        			<?php $agent= getUserInfo($data->agent_id); ?>
        			@if(!empty($agent))
        			    <p class="label" style="padding-bottom:9px;">Listing Agent</p>
    					<div style="width:30%; float:left; text-align:center;">
    					    <div style="padding:0; margin-top:20px;">
        						<a class="" href="{{URL::to('user/details/'.Crypt::encryptString($agent->id))}}">
        							@if($agent->image_icon)
        							<img style="width:96px;float:left;border: 1px solid #E2E2E2;border-radius:300%;" src="{{ URL::asset('public/upload/members/'.$agent->image_icon.'-b.jpg') }}" alt="{{$agent->name}}">
        							@else
        							<img style="width:96px;float:left;border: 1px solid #E2E2E2;border-radius:300%;" src="{{ URL::asset('public/site_assets/img/agent_default.jpg') }}" alt="{{$agent->name}}">
        							@endif
        						</a>
    						</div>
    					</div>
    					<div style="width:70%; float:left; padding-top: 20px;">
							<p style="font-size: 12px;font-weight: 400;line-height: 0px;">Sales Agent</p>
    						<h4 style="font-weight: bold;font-size: 18px;line-height: 30px;margin:0; padding-top: 20px;padding-bottom: 5px; font-family: 'Inter', sans-serif !important;">{{$agent->full_name}}</h4>
    						<?php 
								if(!empty($agent->about)){ 
									echo "<p style='font-size: 12px;line-height: 17px;'>".substr(strip_tags($agent->about),0,150).'..'."</p>"; 
								} 
							?>
    						<a style="font-weight: 600;font-size: 12px;text-decoration-line: underline;color: #333333;font-family: 'Inter', sans-serif !important;width:50%; float:left;" href="mailto:{{$agent->email}}">
								<span style="padding-top:0px;padding-right:12px;display:block;float:left; width:12px;">
								<img width="12px" height="13px" src="{{ URL::asset('public/upload/pdf-icon-email.png') }}" />
								</span>
								<span style="padding-left:18px;">{{$agent->email}}</span>
							</a>
    						<a style="font-weight: 600;font-size: 12px;text-decoration-line: underline;color: #333333;font-family: 'Inter', sans-serif !important;width:50%; float:right; " href="tel:{{$agent->phone}}">
								<span style="padding-top:0px;padding-right:12px;display:block;float:left;width:12px;">
									<img width="13px" height="13px" src="{{ URL::asset('public/upload/pdf-icon-phone.png') }}" />
								</span>
								<span style="padding-left:18px;">{{$agent->mobile_phone}}</span>
							</a>
    					</div>
        			@endif
        		@endif
        	</div>
			<div class="w_100"><p>&nbsp;</p></div>
			@if(!empty($data->city_id))
    			@php
				    $projt_name = (!empty($data->community_id))? get_sub_community_data($data->community_id)->name.',' : '';
				    $commu = (!empty($data->city_id))? get_community_data($data->city_id) : ''; 
			        $city_ids = (!empty($data->state_id))? get_city_data($data->state_id) : '';
				
			        $comm = (!empty($data->city_id))? get_community_id($commu->name) : ''; 
			        //$city_ids = (!empty($data->state_id))? get_city_id($data->state_id) : '';
			        $city_s = '';
			        $proj_name = '';
			        $com_name = '';
			        if(!empty($projt_name)){
			            $proj_name = $projt_name;
			            $com_name = (!empty($comm->name))? $comm->name : '';
			        }else{
			            $proj_name = (!empty($commu->name))? $commu->name : '';
			            $com_name = (!empty($city_ids->name))? $city_ids->name : '';
			        }
    			@endphp
    			@if(!empty($comm))
				    <div class="w_100">
				        <p class="label" style="padding-bottom:9px;">Location Info</p>
						@if(!empty($comm->img))
            		        <div  style="width:100%;min-height:220px;max-height:220px;height:220px;background-image:url('{{ URL::asset('/') }}/public/upload/locations/{{$comm->img}}');background-position: center;background-repeat: no-repeat;background-size: cover;"></div>
            	        @endif
            	        <div class="w_100" style="border:1px solid #E2E2E2; margin:0; padding:10px; border-top:0px;">
                    	    <h4 style="font-style: normal;font-weight: bold;font-size: 22px;line-height: 22px;margin:0; padding:0">{{(!empty($comm->name))? ucfirst($comm->name) : ''}}</h4>
                        	    <p style="font-size: 12px;line-height: 139.34%;">
                            	<?php 
                            	if(!empty($comm->description)){
                            	    $comm_desc =  html_entity_decode($comm->description); 
                            	    echo substr(strip_tags($comm_desc),0,850).'..';
                            	}
                            	$loca_name = (!empty($comm->name))? url('/').'/communities/'.str_replace(' ', '-', strtolower($comm->name)) : '#';
                            	?>
                            	</p>
				        </div>
				    </div>
			    @endif
			@endif
			@if($data->listing_type =='Off plan')
				@if(!empty($prices->payment_plan_ids))
					<div class="page-break"></div>
						<div class="w_100">
							<?php
								$pids = $prices->payment_plan_ids;
								$plan_ids = array();
								if (strpos($pids, ',') !== false) {
									$plan_ids = explode(",",$pids);
								}else{
								   $plan_ids[] = $pids; 
								}
								$property_plans =\App\Models\Payment_plan::whereIn('id',$plan_ids)->get();
							?>
							<div class="w_100" style="margin-top:20px">
								<h2 class="label" style="padding-bottom:16px; font-family: 'Inter', sans-serif !important;">Payment Plan</h3>
								<table style="width:100%;" cellpadding="16" cellspacing="16">
								@if(!$property_plans->isEmpty())
								 <tr>
									 <?php $pp= 1; ?>
									@foreach($property_plans as $plan)
									<?php
									$item_payment = $pp;
									if($pp == 1){ $item_payment = '1st';}
									if($pp == 2){ $item_payment = '2nd';}
									if($pp == 3){ $item_payment = '3rd';}
									if($pp == 4){ $item_payment = '4th';}
									if($pp == 5){ $item_payment = '5th';}
									if($pp == 6){ $item_payment = '6th';}
									if($pp == 7){ $item_payment = '7th';}
									if($pp == 8){ $item_payment = '8th';}
									if($pp == 9){ $item_payment = '9th';}
									if($pp == 10){ $item_payment = '10th';}
									?>
										<td align="center">
											<div class="w_100 box1" style="border-radius:3px;">
												<p style="font-style: normal;font-weight: 600;font-size: 12px;line-height: 12px;text-align:center;font-family: 'Inter', sans-serif !important;color: #545454;">{{ $item_payment}} Installment </p>
												<h2 style="font-style: normal;font-weight: 600;font-size: 36px;line-height: 43px;text-align:center;font-family: 'Inter', sans-serif !important; color: #000000;">{{ str_replace('%', '', $plan->percentage)}} %</h2>
												<p style="font-style: normal;font-weight: 600;font-size: 12px;line-height: 12px;text-align:center;font-family: 'Inter', sans-serif !important;color: #545454;">{{ $plan->name}} </p>
											</div>
										</td>
										<?php echo ($pp % 4 == 0)? '</tr><tr>':'' ?>
										<?php $pp++;?>
									@endforeach
								</tr>
								@endif
							</table>
						</div>
					</div>
				@endif
			@endif
        	<div class="page-break"></div>
			<div class="w_100"><p>&nbsp;</p></div>
			<img style="width:100%; float:left; min-height: 294px;" src="{{ URL::asset('public/upload/pdf-about.png') }}" />
    		<div class="w_100" style="padding-top:16px;">
			<div style="width:30%; float:left;background: #F7F7F7;border-radius:3px;padding:8px;">
			    <!--<h2>About Us</h2>-->
			    <p class="small"><a style="font-family: SF Pro Display;font-style: normal;font-weight: normal;font-size: 12px;line-height: 15px;letter-spacing: 0.04em;color: #000000;" href="tel:{{getcong('contact_us_phone')}}">{{getcong('contact_us_phone')}}</a></p>
			    <p class="small"><a style="font-family: SF Pro Display;font-style: normal;font-weight: normal;font-size: 12px;line-height: 15px;letter-spacing: 0.04em;color:#000; text-decoration:underline;" href="{{url('/')}}"><?php echo str_replace('/', '', str_replace('https://','', url('/'))); ?></a></p>
    			<p class="small"><a style="font-family: SF Pro Display;font-style: normal;font-weight: normal;font-size: 12px;line-height: 15px;letter-spacing: 0.04em;color:#000;" href="mailto:{{getcong('contact_us_email')}}">{{getcong('contact_us_email')}}</a></p>
			</div>
			<div style="width:60%; float:right;">
				<p style="font-weight: 600;font-size: 12px;line-height: 18px;letter-spacing: 0.02em;text-transform: uppercase;color: #757575;">About us</p>
			    <p style="font-size: 14px;line-height: 17px;">Acasa is all set to help you find a dream home in Dubai, one of the world’s most dynamic hotspots known for its diverse cultural conglomeration. We are primer Luxury Estate Brokers based out of the maximum city of Dubai with a truly global mindset. Luxiador offers a comprehensive portfolio comprising of luxury properties, apartments, villas, and penthouses for our invaluable investors and home seekers.</p>
                <p style="font-size: 14px;line-height: 17px;">Our award-winning team of expert Property agents make moving into and investing in the best of Real Estate in Mumbai a pleasurable experience. With a professional outlook and a friendly demeanor our agents take care of your interests long after you have signed the dotted lines and unpacked the boxes.</p>
			</div>
			</div>
    	</main>
 </body>
</html>