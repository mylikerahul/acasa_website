<div class="topbar container-fluid">
    <div class="container p-0">
	<div class="row">
		<div class="col" style="text-align: right;padding-top: 7px;padding-bottom: 7px;padding-right: 0;">
			<a href="tel:+971 58 164 5714" class="btn btn-outline m-hide" style="padding: 0px 14px !important; font-size: 14px !important; margin-right: 6px;">
			<svg width="15" height="15" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6473 12.22C14.6473 12.46 14.594 12.7067 14.4806 12.9467C14.3673 13.1867 14.2207 13.4133 14.0273 13.6267C13.7007 13.9867 13.3407 14.2467 12.934 14.4133C12.534 14.58 12.1007 14.6667 11.634 14.6667C10.954 14.6667 10.2273 14.5067 9.46065 14.18C8.69398 13.8533 7.92732 13.4133 7.16732 12.86C6.40065 12.3 5.67398 11.68 4.98065 10.9933C4.29398 10.3 3.67398 9.57333 3.12065 8.81333C2.57398 8.05333 2.13398 7.29333 1.81398 6.53999C1.49398 5.77999 1.33398 5.05333 1.33398 4.35999C1.33398 3.90666 1.41398 3.47333 1.57398 3.07333C1.73398 2.66666 1.98732 2.29333 2.34065 1.95999C2.76732 1.53999 3.23398 1.33333 3.72732 1.33333C3.91398 1.33333 4.10065 1.37333 4.26732 1.45333C4.44065 1.53333 4.59398 1.65333 4.71398 1.82666L6.26065 4.00666C6.38065 4.17333 6.46732 4.32666 6.52732 4.47333C6.58732 4.61333 6.62065 4.75333 6.62065 4.87999C6.62065 5.03999 6.57398 5.19999 6.48065 5.35333C6.39398 5.50666 6.26732 5.66666 6.10732 5.82666L5.60065 6.35333C5.52732 6.42666 5.49398 6.51333 5.49398 6.61999C5.49398 6.67333 5.50065 6.71999 5.51398 6.77333C5.53398 6.82666 5.55398 6.86666 5.56732 6.90666C5.68732 7.12666 5.89398 7.41333 6.18732 7.75999C6.48732 8.10666 6.80732 8.45999 7.15398 8.81333C7.51398 9.16666 7.86065 9.49333 8.21398 9.79333C8.56065 10.0867 8.84732 10.2867 9.07398 10.4067C9.10732 10.42 9.14732 10.44 9.19398 10.46C9.24732 10.48 9.30065 10.4867 9.36065 10.4867C9.47398 10.4867 9.56065 10.4467 9.63398 10.3733L10.1407 9.87333C10.3073 9.70666 10.4673 9.57999 10.6207 9.49999C10.774 9.40666 10.9273 9.35999 11.094 9.35999C11.2207 9.35999 11.354 9.38666 11.5007 9.44666C11.6473 9.50666 11.8007 9.59333 11.9673 9.70666L14.174 11.2733C14.3473 11.3933 14.4673 11.5333 14.5406 11.7C14.6073 11.8667 14.6473 12.0333 14.6473 12.22Z" stroke="#97AAA7" stroke-width="1.2" stroke-miterlimit="10"/></svg>
				Call</a>
			<span class="lh-12">|</span> 
			<a class="link" target="_blank" href="https://shorturl.at/IoZ9p"><img src="{{url('/public/assets/svg/whatsapp.svg')}}" /></a> 
			<span class="lh-12">|</span> 
			@if(!empty(Auth::user()->id))
				<a class="sign-up-btn pull-right" href="{{url('/admin')}}"> Dashboard </a>
				<!--<a href="{{url('/logout')}}" class="text-white bg-black lh-12 sign-up-btn pull-right">Logout</a>-->
			@else	
				<a class="link" href="{{url('/login')}}"> Login <?php /* <div id="g_id_onload" style="display: inherit;" data-client_id="766191767467-6qit3124ismvo6mdmk5gf6tuq5ejttb9.apps.googleusercontent.com" data-callback="handleCredentialResponse"></div>*/ ?></a>
				<a href="{{url('/register')}}" class="sign-up-btn pull-right">Sign up</a>
				<div class="" style="position:absolute;right: 295px;top: 0.2px;">
					<div style="z-index:9999;" id="g_id_onload" data-client_id="766191767467-6qit3124ismvo6mdmk5gf6tuq5ejttb9.apps.googleusercontent.com" data-callback="handleCredentialResponse" data-auto_prompt="true"></div>
					<div style="z-index:9999;" class="g_id_signin" data-type="standard" data-size="large" data-theme="outline" data-text="sign_in_with" data-shape="rectangular" data-logo_alignment="left"></div>
				</div>
			@endif
		</div>
	</div>
	</div>
</div>
<nav class="yamm navbar navbar-expand-lg navbar-light bg-light fixed-top mmt-0 container-fluid">
    <div class="clearfix"></div>
    <div class="container p-0">
        <a class="navbar-brand mob_logo pt-0 pb-8 mp-0 mm-0" style="min-height:30px;" href="{{ config('app.url') }}"><img style="height: 26px;" class="lazyload mob_logo_img" src="{{ URL::asset('public/assets/logo.svg') }}"></a>
        <button class="navbar-toggler mm-0 mp-0 z-index-9" style="min-height:30px;" type="button" data-toggle="collapse" data-target="#navbar-collapse-1" aria-controls="navbar-collapse-1" aria-expanded="false" 
        aria-label="Toggle navigation">
            <!--<span class="navbar-toggler-icon" id="open_nav"></span> -->
            <span id="close_nav" style="display:none;" class="navbar-close-icon"></span>
            <span class="navbar-search-icon" id="search_nav"></span>
            <span id="close_search_nav" style="display:none;" class="close-search-icon"></span>
        </button>
        <div class="navbar-collapse collapse animate-left" id="navbar-collapse-1">
            <ul class="navbar-nav mr-auto">
                <?php 
				$for_country = 'Dubai'; 
				$i = 1;
				?>
				@foreach(\App\Models\Menus::where([['status' , '1'], ['for_country' , $for_country]])->orderBy('order_num', 'ASC')->get() as $menu)
					<?php $submenu = count(\App\Models\Submenu::where([['parent' , $menu->id],['status', '1']])->orderBy('id')->get()); ?>
					<!--dropdown-->
					<li class="nav-item @if($submenu > 0) @endif {{@$menu->name}}" id="menu_{{$i}}">
						<?php
							if($menu->menu_url =='#'){
								$menu_url = '#';
							}else{
								$menu_url = url('/')."/".strtolower(@$menu->menu_url);
							}						
						/*
						if($menu->menu_url=='sell-your-property' || $menu->menu_url=='blogs'){
							$menu_url =  url('/')."/".strtolower(@$menu->menu_url);
						}else{
							
						}*/
						?>
						<div class="nav-link m-show-only t-show" style="display: none;">
							<a href="<?php if($menu_url == url('/propertiespage/projects')){ echo $menu_url;}else{ if($submenu > 0){ echo $menu_url;}else{ echo $menu_url; } } ?>" class="link" id="mob_item_{{strtolower(@$menu->name)}}">{{@$menu->name}}</a>
							<?php
							/*
							if($menu_url != url('/propertiespage/projects')){ ?>
								@if($submenu > 0)<i class="fa fa-angle-down @if($submenu > 0) dropdown @endif w-auto mob_arrow_up"></i>@endif
							<?php } */?>
							
						</div>
						<a href="{{ $menu_url}}" class="nav-link @if($submenu > 0) dropdown @endif m-hide">{{@$menu->name}} @if($submenu > 0)<i class="fa fa-angle-down hidden"></i>@endif</a>
						<?php if($submenu > 0){ ?>
					   <div class="dropdown-menu p-0 m-hide hidden">
							  <div class="yamm-content">
							  <!-- style="display: block ruby;" -->
									<div class="row @if($menu->menu_url == 'sell-your-property-in-dubai') {{'sale'}} @else {{$menu->menu_url}} @endif">
										<?php 
										$col = (!empty($menu->column_num))? $menu->column_num : 0;
										$mtype = (!empty($menu->menu_type))? $menu->menu_type : 0;
										$img_link = url('/public/upload/no-image.png');
										if($col > 0 && $mtype > 1){
											if($col == 6){ 
												$cl= 'col-12 col-sm-2 col-md-2 col-lg-2 col-xl-2 col-xxl-2 col-sm-height p-0';
											}else if($col == 5){
												$cl= 'col-12 col-sm-2 col-md-2 col-lg-2 col-xl-2 col-xxl-2 col-sm-height p-0';
											}else if($col == 4){ 
												$cl= 'col-12 col-sm-3 col-md-3 col-lg-3 col-xl-3 col-xxl-3 col-sm-height p-0'; 
											}else if($col == 3){
												$cl= 'col-12 col-sm-4 col-md-4 col-lg-4 col-xl-4 col-xxl-4 col-sm-height p-0';
											}else if($col == 2){
												$cl= 'col-12 col-sm-6 col-md-6 col-lg-6 col-xl-6 col-xxl-6 col-sm-height p-0';
											}else if($col == 1 || $col == 0){
												$cl= 'col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12 col-sm-height p-0';
											}
										
											for($c = 1; $c <= $col; $c++){ ?>
												<div class="{{$cl}} box-{{$c}}">
													<div class="menu-item-box">
													<ul class="mega-links">
													@foreach(\App\Models\Submenu::where([['parent' , $menu->id],['status', '1']])->orderBy('item_order')->get() as $item)
														<?php 
															$label = (!empty($item->label))? $item->label : ''; 
															$item_link = (!empty($item->item_link))? $item->item_link : '';
															$location = '';
														?>
														@if($c == $item->col_num)
															@if($item->item_type == 'Properties')
															<?php 
															if(!empty($item->item_link)){
																 $prop = \App\Models\Properties::where('id' , $item->item_link)->where('status', 1)->first();
																 if(!empty($prop)){
																 $p_slug = (!empty($prop->property_slug))? $prop->property_slug : '';
																 $p_id = (!empty($prop->id))? $prop->id : '';
																 $item_link = url('properties/'.$p_slug .'/'.Crypt::encryptString($p_id));
																 $label = (!empty($prop->property_name))? $prop->property_name : '';
																 if(!empty($prop->featured_image)){
																	$img_link = url('/public/upload/properties').'/'. $prop->featured_image . '.webp';
																 }
																}
															}
															?>
															@elseif($item->item_type == 'SubCommunity')
															<?php 
															if(!empty($item->item_link)){
															 $scomm = \App\Models\SubCommunity::where('id' , $item->item_link)->where('status', 1)->first();
															 if(!empty($scomm)){
																 $item_link = url('sub-communities/'.$scomm->id .'/'.$scomm->slug);
																 $label = $scomm->name;
																 if(!empty($scomm->img)){
																	$img_link = url('/public/upload/locations/menu').'/'. $scomm->img . '.webp';
																 }
															 }
															}
															?>
															@elseif($item->item_type == 'Community')
															<?php 
															if(!empty($item->item_link)){
																 $comm = \App\Models\Community::where('id' , $item->item_link)->where('status', 1)->first();
																 if(!empty($comm)){
																	 $c_id = (!empty($comm->name))? str_replace(' ', '-', strtolower($comm->name)) : '';
																	 if(!empty($comm->seo_slug)){
																		$c_id = $comm->seo_slug;    
																	}
																	 $c_slug = $c_id;
																	 $c_name = (!empty($comm->name)) ? $comm->name : '';
																	 $item_link = url('dubai/'.$c_id);
																	 $label = $c_name;
																	 if(!empty($comm->img)){
																		$img_link = url('/public/upload/locations/menu').'/'. $comm->img . '.webp';
																	 }
																 }
															}
															?>
															@elseif($item->item_type == 'Projects')
															<?php 
															if(!empty($item->item_link)){
																 $proj = \App\Models\Projects::where('id' , $item->item_link)->where('status', 1)->first();
																 $p_id=(!empty($proj->id))? $proj->id : '';
																 $p_name= (!empty($proj->ProjectName))? $proj->ProjectName : '';
																 
																	$commu = (!empty($proj->BuildingName))? $proj->BuildingName : '';
																	if(!empty($proj->city_id)){
																		$cid = get_community_data($proj->city_id);
																		$commu = str_replace(' ', '-', strtolower($cid['name']));
																	}
																 if(!empty($proj->project_slug)){
																	$item_link = url('/dubai/'.$commu.'/'. $proj->project_slug);
																 }else{
																	 $item_link ='#';
																 }
																$label = $p_name;
																//$location =  (!empty($proj->community_id))? get_sub_community_data($proj->community_id)->name.', ' : '';
																$location = (!empty($proj->city_id))? get_community_data($proj->city_id)->name. ', ' : '';
																$location .= (!empty($proj->state_id))? get_city_data($proj->state_id)->name : '';
																$media_img_f = '';
																if(!empty($proj->id)){
																	 $fmedia = \App\Models\Media::where('module_id', $proj->id)->where('featured', 1)->where('status', 1)->first();
																	 if(!empty($fmedia->featured)){
																		 if($fmedia->featured == 1){
																			 if(!empty($fmedia->path)){
																				$img_link =   url('/').'/public/upload/media/thumbnail/'.$fmedia->path;
																			 }
																		 }
																	 }else{
																		$img_link = url('/public/upload/no-image.png');
																	 }
																 }
															}
															?>
															@elseif($item->item_type == 'City')
															<?php 
															if(!empty($item->item_link)){
															 $city = \App\Models\City::where('id' , $item->item_link)->where('status', 1)->first();
															 $item_link = url('cities/'.$city->id .'/'.$city->slug);
															 $label = $city->name;
															 if(!empty($city->img)){
																$img_link = url('/public/upload/locations/menu').'/'. $city->img. '.webp';
															 }
															}
															?>
															@elseif($item->item_type == 'PropertieType')
															<?php 
															if(!empty($item->item_link)){
															 $ptype = \App\Models\PropertieType::where('id' , $item->item_link)->where('status', 1)->first();
															 $item_link = url('propertiespage/'.$ptype->slug);
															 $label = $ptype->types;
															 if(!empty($ptype->imageurl)){
																$img_link = url('/public/upload/website').'/'. $ptype->imageurl . '.webp';
															 }
															}
															?>
															@endif
															<?php
																$th = (!empty($item->thumbnail))? 1 : 0;
																$l_c = ($th == 1) ? 'style="color:#000" class="text-center"' : '';
																$a_l = ($th == 1) ? '' : 'menu-item'.' item_'.$item->id;
															?>
															<li {{$l_c}}>
																<a class="{{$a_l}}" target="_blank" href="{{$item_link}}">
																	@if($th == 1)
																	<img class="img-responsive lazyload" src="{{$img_link}}" alt="{{$label}}">
																	@endif
																	@if($item->item_type == 'heading')
																		<span class="menu-label item_{{$item->id}}">{{$label}}</span> 
																	@else 
																		@if(!empty($label)) <div class="fs-16-link {{($th == 1)? 'p-title' : ''}}">{{$label}} </div> @endif
																		<?php $l_class = ($th == 1)? 'p-location' : ''; ?>
																		@if(!empty($location))
																			<p class="{{$l_class}}">{{$location}}</p>
																		@endif
																	@endif
																</a>
															</li>
														@endif
													@endforeach
													</ul>
													</div>
												</div>
											<?php 
											} 
										} 
										?>
									</div>
							  </div>
						   
						</div>
						<?php } ?>
					</li>
					<?php $i++; ?>
                @endforeach
                <li class="hidden"><span class="icon_counter_f" id="icon_counter_f">
					<?php
						$pc = 0;
						$pc1 = 0;
						$cp = session('compair_prod');
						$prod_ids = array();
						if(!empty($cp)){
							$prod_ids = explode(',',$cp);
						}
						if(!empty($prod_ids)){
							 $pc = count($prod_ids);
						}
						$cp1 = session('compair_prod_property');
						$prod_ids1 = array();
						if(!empty($cp1)){
							$prod_ids1 = explode(',',$cp1);
						}
						if(!empty($prod_ids1)){
							$pc1 = count($prod_ids1);
						}
						echo ($pc + $pc1);
					?>
                </span><a href="{{url('/')}}/compaired" style="font-size: 16px;"><i class="fa fa-retweet" aria-hidden="true"></i></a></li>
                <li class="pl-15 m-hide">
					<?php
						$saved_prop = 0;
						$saved_proj = 0;
						if(!empty(session('saved_project'))){
							$data = ltrim(session('saved_project'), ',');
							$proj_ids=array();
							if(strpos($data, ',') !== false){
								$proj_ids=explode(',',$data);
							}else{
							   $proj_ids[]=$data; 
							}
							$saved_proj=count($proj_ids);
						}
						if(!empty(session('saved_property'))){
							$data=ltrim(session('saved_property'), ',');
							$prod_ids=array();
							if(strpos($data, ',') !== false){
								$prod_ids=explode(',',$data);
							}else{
							   $prod_ids[]=$data; 
							}
							$saved_prop=count($prod_ids);
						} 
						$saved_prop =$saved_proj + $saved_prop;
						
						if((!empty(session('cart_count'))) && (empty(Auth::user()->id))){
							$stored_prop = session('cart_count');
							//$stored_prop + $saved_proj + 
							$saved_prop = $saved_prop;
						}
						if(!empty(Auth::user()->id)){
							$saved_property =  \App\Models\SavedProperty::where('user_id', Auth::user()->id)->count();
							//+ $saved_prop
							$saved_prop = $saved_property;
						}
					?>
                    <span class="icon_counter_f" id="round_cart_count">{{$saved_prop}}</span>
                    <a href="{{url('/')}}/favourite-property" data-toggle="tooltip" data-placement="bottom" title="I LOVE THIS PROJECT"><i class="fa fa-heart text-black fs-28 hart-icon mt-10" aria-hidden="true"></i></a>
                </li>
				<li class="search_icon hidden"><i class="fa fa-search" aria-hidden="true"></i></li>
            </ul>
			
            <div class="m-show-only t-show row mpl-0 mpr-16 pt-16">
				<p class="m-0" style="border-bottom: 1px solid #F5F5F5; padding: 0.7rem;"><a href="{{url('/sell-your-property-in-dubai')}}" class="link">Buy</a></p>
				<p class="m-0" style="border-bottom: 1px solid #F5F5F5; padding: 0.7rem;"><a href="{{url('/sell-your-property')}}" class="link">Sell</a></p>
				<p class="m-0" style="border-bottom: 1px solid #F5F5F5; padding: 0.7rem;"><a href="{{url('/new-projects-in-dubai')}}" class="link">Off Plan</a></p>
				<p style="border-bottom: 1px solid #F5F5F5; padding: 0.7rem;"><a href="{{url('/blogs')}}" class="link">Blogs</a></p>
                <div class="col">
                    <p><a class="link" href="{{url('/about-us')}}">About us</a></p>
                    <p><a class="link" href="{{url('/career')}}">Careers</a></p>
                </div>
                <div class="col">
                    <p><a class="link" href="{{url('/contact-us')}}">Contact</a></p>
                    <p><a class="link" href="{{url('/sitemap')}}">Sitemap</a></p>
                </div>
			</div>
			<div class="m-show-only t-show row mpl-0 mpr-16 pt-16">
				<div class="col-5 pl-0">
					<a class="btn black-btn m-w-100 c-00"  style="padding: 9px 26px !important;" href="{{url('/login')}}">@if(!empty(Auth::user()->id)) Dashboard @else Login @endif</a>
				</div>
				@if(empty(Auth::user()->id))
				<div class="col-5 pl-0">
					<a class="btn btn-outline m-w-100" href="{{url('/register')}}" style="padding: 9px 26px !important;">Sign Up</a>
				</div>
				@endif
				<div class="@if(!empty(Auth::user()->id)) col-7 @else col-2 @endif p-0">
				   <a class="link" href="{{url('/')}}/favourite-property" data-toggle="tooltip" data-placement="bottom" title="I LOVE THIS PROJECT"><svg width="34" height="30" viewBox="0 0 34 30" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M16.9998 29.7702C15.9409 28.8311 14.744 27.8542 13.4782 26.815H13.4618C9.00439 23.1702 3.95264 19.0461 1.72146 14.1043C0.988438 12.531 0.599971 10.8193 0.58205 9.08375C0.577155 6.70233 1.53228 4.41944 3.23158 2.75104C4.93088 1.08263 7.23092 0.169549 9.61185 0.218154C11.5502 0.221216 13.4468 0.781418 15.0757 1.83202C15.7914 2.29659 16.4391 2.85855 16.9998 3.50171C17.5638 2.86108 18.2116 2.29945 18.9257 1.83202C20.5539 0.78121 22.45 0.220976 24.3878 0.218154C26.7688 0.169549 29.0688 1.08263 30.7681 2.75104C32.4674 4.41944 33.4225 6.70233 33.4176 9.08375C33.4009 10.8221 33.0124 12.5367 32.2782 14.1125C30.0471 19.0543 24.997 23.1768 20.5395 26.815L20.5231 26.8281C19.2557 27.8608 18.0604 28.8376 17.0015 29.7833L16.9998 29.7702ZM9.61185 3.50171C8.08255 3.48257 6.60751 4.06787 5.5074 5.13035C4.44745 6.17151 3.85504 7.59802 3.86549 9.08375C3.88422 10.3487 4.17071 11.5954 4.70622 12.7416C5.75943 14.8738 7.18055 16.8035 8.90424 18.4419C10.5312 20.0837 12.4029 21.6729 14.0217 23.0093C14.4699 23.3787 14.9263 23.7514 15.3827 24.1241L15.67 24.3589C16.1084 24.7168 16.5615 25.0878 16.9998 25.4523L17.0212 25.4326L17.031 25.4244H17.0409L17.0557 25.4129H17.0639H17.0721L17.1016 25.3883L17.169 25.3341L17.1804 25.3242L17.1985 25.3111H17.2084L17.2231 25.298L18.3133 24.4032L18.5989 24.1684C19.0603 23.7924 19.5167 23.4198 19.9649 23.0504C21.5837 21.714 23.457 20.1264 25.084 18.4764C26.8079 16.8388 28.2291 14.9096 29.282 12.7778C29.8272 11.6216 30.1178 10.3619 30.1341 9.08375C30.1409 7.60261 29.5488 6.18157 28.4923 5.14349C27.3943 4.0762 25.919 3.48608 24.3878 3.50171C22.5194 3.48583 20.7331 4.26903 19.4789 5.65408L16.9998 8.51077L14.5208 5.65408C13.2666 4.26903 11.4803 3.48583 9.61185 3.50171Z" fill="#545454"/>
						</svg>
					<span class="icon_counter_f" id="round_cart_count1" style="bottom:8%;background:#D09125;font-style: normal;font-weight: 600;color: #fff;font-size: 10.7462px;line-height: 16px; @if(!empty(Auth::user()->id)) right:46.5%; @else right: 33px; @endif ">{{$saved_prop}}</span></a>
				</div>
			</div>
        </div>
    </div>
</nav>
	<div class="w-100 pt-87 mpt-40"></div>
@include("_particles.search-global")