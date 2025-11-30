@extends("app")
@section('head_title', 'Compare Property - Luxury Real Estate in Dubai | ACASA' )
@section('head_description', 'Compare property options seamlessly for your dream home. Find the perfect match in our curated listings. Discover the finest in Dubai living today!' )
@section('head_keywords', 'Compare Property' )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'compare')
@section("content")
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
	.c_heading{font-family: 'Playfair Display';font-style: normal;font-weight: 700;font-size: 35px;line-height: 44px;letter-spacing: -0.02em;color: #000000;}
	.pt-28{padding-top:28px !important;}
	.pb-28{padding-bottom:28px !important;}
	.pt-36{padding-top:36px;}
	.mh-85{height: 85px; max-height: unset;}
	.pb-27{padding-bottom:27px;}
	.pt-87 {padding-top: 92px;}
	.select2-container{z-index: 99999;}
	.border-radius{border: 1px solid #E2E2E2;border-radius: 8px 8px 8px 8px;}
	.bold{font-style: normal;font-weight: 500;color: #000000;}
	.fs-24{font-size: 24px;line-height: 32px;}
	.item-p{padding: 24px 19px !important;}
	#search input[type='radio']{top: 4px;}
	
	.pb-16{padding-bottom:16px;}
	.close{top: 12px !important;}
	.fs-20{font-style: normal;font-weight: 400;font-size:19px !important;line-height: 30px;color: #333333;}
	.del_compaire_item{position: absolute;right: 1px;top: 4px;}
	.mh-138{min-height:138px;overflow: overlay;}
	.mh-341{min-height: 365px;}
	.select2-container{width:100% !important;}
	.select2-container--default .select2-selection--multiple {
    background-color: transparent !important;}
	.select2-container .select2-search--inline .select2-search__field{margin-top:0px !important;}
	.compair .even, .compair .odd {padding: 25px 20px;max-height: 80px;}
	.compair .odd {background: #F7F7F775;border-top: 1px solid #E2E2E2;border-bottom: 1px solid #E2E2E2;}
	.verticle-center{margin: 0;position: absolute;top: 50%;-ms-transform: translateY(-50%);transform: translateY(-50%);width: 100%;}
	.citem_img{background-position: top;background-size: auto;filter: drop-shadow(0px 1px 3px rgba(16, 24, 40, 0.1)) drop-shadow(0px 1px 2px rgba(16, 24, 40, 0.06));border-radius: 6px;min-height: 183px;max-height: 183px;}
	.hide,#show_compair {
	  display: none;
	}
	#valid-msg {
	  color: #00c900;font-size: 12px;
	}
	#error-msg {
	 font-size: 12px;
    color: #950505;
	}
@media only screen and (max-width: 767px){
	.col-sm-4{width: 50%;}
	.citem_img{min-height: 162px; max-height: 162px;}
	.close{right: 16px !important;}
}
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<div class="container-xx bg-white pb-27"> 
 <div class="container p-0 compair">
  <div class="row pt-36">
	<div class="col-12 pl-0 pr-0 mpb-20">
		<h1 class="mp-5 c_heading pb-27">Compare Properties</h1>
	</div>
	<!--
	<div class="col-4 text-end text-right">
		<a class="link" href="#">Download PDF</a>
		<button class="btn btn-outline"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M3 9V15C3 15.3978 3.15804 15.7794 3.43934 16.0607C3.72064 16.342 4.10218 16.5 4.5 16.5H13.5C13.8978 16.5 14.2794 16.342 14.5607 16.0607C14.842 15.7794 15 15.3978 15 15V9M12 4.5L9 1.5M9 1.5L6 4.5M9 1.5V11.25" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
			</svg> share
		</button>
	</div>-->
  </div>
      
      <div class="row border-radius">
          <?php $cp =0;?>
            @if(!empty($properties))
                    <?php $cp = count($properties);  ?>
            @endif
			<div class="col-6 col-sm-3 col-md-3 col-lg-3 col-xl-3 col-xxl-3 p-0 {{($cp > 1)? 'm-hide' : ''}}">
              <div class="border-end">
                  <div class="w-100 border-bottom pt-36 pb-45 text-center mh-341 relative">
					  <div class="verticle-center">
						  <strong class="pb-24 block">Select a Property<br /> to Compare</strong>
						  <div class="clearfix"></div>
						  <button data-bs-toggle="modal" data-bs-target="#add_to_compair" class="btn bg-black text-white pl-15 pr-15"><i class="fa fa-plus-square-o" aria-hidden="true"></i> Add Property</button>
					  </div>
				  </div>
                  <div class="even block pt-28 pb-28"><div class="fs-16">Price</div></div>
                  <div class="odd pt-28 pb-28 mmh-106"><div class="fs-16">Bedrooms</div></div>
				  <div class="even pt-28 pb-28 mh-138 mmh-190"><div class="fs-16">Unit Types</div></div>
                  <div class="odd pt-28 pb-28"><div class="fs-16">Total Areas</div></div>
                  <div class="even mh-138 mmh-200 pt-28 pb-28"><div class="fs-16">Amenities</div></div>
                  <div class="odd pt-28 pb-28 mh-138 mmh-190"><div class="fs-16">Developers</div></div>
				  <div class="even pt-28 pb-28"><div class="fs-16">&nbsp;</div></div>
              </div>
          </div>
          <div class="{{($cp > 1)? 'col-12' : 'col-6'}} col-sm-9 col-md-9 col-lg-9 col-xl-9 col-xxl-9 p-0">
                <div class="row">
                    @if(!empty($properties))
                    <?php $i = 1; ?>
                    <div class="{{($cp > 2)? 'compair_slide owl-carousel owl-theme' : 'row'}} m-0 p-0">
                        @foreach($properties as $it => $property)
                            <?php
                                if(!empty($property->project_id)){
                				    $gpd = get_project_byid($property->project_id);
                				    $name= (!empty($gpd->name))? $gpd->name : '';
                				}else{
                				    $name = $property->building;
                				}
                				//$name= $property->property_name;
								$name_len = strlen($name);
								if($name_len > 18){
									$name = substr($name, 0, 18).'..';
								}else{
									$name = $name;
								}
                				$link = url($property->property_slug);
                                $price = '';
                                if(!empty($property->price)){
                        		    //$curr_id = (!empty($property->currency_id))? get_currency_id($property->currency_id) : '';
                        		    //$price = (!empty($curr_id->code))? $curr_id->code.' ' : '';
                        		    $price = (!empty($property->price))? $property->price : 'N/A';
                        		}
                        		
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
                                if($i == 1 && $cp <= 1){ 
                                    $mclass= 'col-12';
                                }else{
                                    $mclass='col-6';
                                }
								/*###############################*/
								$mq = \App\Models\Media::where(['module_id'=>$property->id,'module_type'=>'property']);
								$pmg = $mq->where('featured', 1)->first();
								$pmg1 = $mq->first();
								$m_path = (!empty($pmg->path))? $pmg->path : '';
								$m_path1 = (!empty($pmg1->path))? $pmg1->path : '';
								$mpath = ($m_path !='')? $m_path : $m_path1;
								$mfile = ($mpath !='')? public_path().'/upload/media/thumbnail/'.$mpath : '';
								$mfile1 = ($mpath !='')? public_path().'/upload/media/'.$mpath : '';
								$property_name = str_limit($property->property_name, 35);
								$img_path = '';
								
								$g_ids = (!empty($property->gallery_media_ids))? $property->gallery_media_ids : '';
								$gallery = array();
								if (strpos($g_ids, ',') !== false) {
									$gallery = explode(",",$g_ids);
								}else{
								   $gallery[] = $g_ids; 
								}
								$gallerys_f = \App\Models\Media::whereIn('id',$gallery)->where('featured', 1)->orWhere('featured', NULL)->first();
								$gpath = (!empty($gallerys_f->path))? $gallerys_f->path : '';
								$gallerys_t = ($gpath !='')? public_path('/upload/media/thumbnail').'/'.$gpath : '';
								$gallerys_b = ($gpath !='')? public_path('/upload/media/media').'/'.$gpath : '';
								
								if(file_exists($mfile)){
									$img_path = '/public/upload/media/thumbnail/'.$mpath;
								}else if(file_exists($mfile1)){
									$img_path = '/public/upload/media/'.$mpath;
								}else if(file_exists($gallerys_t)){
									$img_path = '/public/upload/media/thumbnail/'.$gpath;
								}else if(file_exists($gallerys_b)){
									$img_path = '/public/upload/media/'.$gpath;
								}else{
									$img_path = 'public/upload/gallery/default_property.gif';
								}
								/*###############################*/
								
            				?>
                            <div <?php if($cp > 2){ echo 'class="item relative"'; }else{ echo 'class="'.$mclass.' col-sm-6 col-md-4 col-lg-4 col-xl-4 relative col-xxl-3 p-0"'; } ?>>
                                <a class="link del_compaire_item" data-id="{{$property->id}}" data-type="compair_prod_property">
									<svg width="38" height="38" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg">
										<g filter="url(#filter0_dd_601_5004)">
										<rect x="6" y="2" width="26" height="26" rx="13" fill="white"/>
										<path d="M23.5 10.5L14.5 19.5M14.5 10.5L23.5 19.5" stroke="#141414" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
										<rect x="6.5" y="2.5" width="25" height="25" rx="12.5" stroke="#E2E2E2"/>
										</g>
										<defs>
										<filter id="filter0_dd_601_5004" x="0" y="0" width="38" height="38" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
										<feFlood flood-opacity="0" result="BackgroundImageFix"/>
										<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
										<feMorphology radius="2" operator="erode" in="SourceAlpha" result="effect1_dropShadow_601_5004"/>
										<feOffset dy="2"/>
										<feGaussianBlur stdDeviation="2"/>
										<feColorMatrix type="matrix" values="0 0 0 0 0.0627451 0 0 0 0 0.0941176 0 0 0 0 0.156863 0 0 0 0.06 0"/>
										<feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_601_5004"/>
										<feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
										<feMorphology radius="2" operator="erode" in="SourceAlpha" result="effect2_dropShadow_601_5004"/>
										<feOffset dy="4"/>
										<feGaussianBlur stdDeviation="4"/>
										<feColorMatrix type="matrix" values="0 0 0 0 0.0627451 0 0 0 0 0.0941176 0 0 0 0 0.156863 0 0 0 0.1 0"/>
										<feBlend mode="normal" in2="effect1_dropShadow_601_5004" result="effect2_dropShadow_601_5004"/>
										<feBlend mode="normal" in="SourceGraphic" in2="effect2_dropShadow_601_5004" result="shape"/>
										</filter>
										</defs>
									</svg>
								</a>
								<div class="border-end p-0" id="quick_compaire_{{$property->id}}">
                                  <div class="w-100 border-bottom item-p">
                                      <?php 
									  $location = '';
										if(!empty($property->community_id)){ 
											$commun = get_sub_community_data($property->community_id);
											$location .= (!empty($commun->name))? $commun->name.',' : '';
										}											
										if(!empty($property->city_id)){
											$gcd = get_community_data($property->city_id);
											$location .= (!empty($gcd->name))? $gcd->name.',' :'';
										}
										$loca_len = strlen($location);
										if($loca_len > 24){
											$location = substr($location, 0, 24).'..';
										}else{
											$location = $location;
										}
									  ?>
									  <div class="fs-16 pr-15 mmh-48">
										<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M10.0004 11.1916C11.4363 11.1916 12.6004 10.0276 12.6004 8.59164C12.6004 7.1557 11.4363 5.99164 10.0004 5.99164C8.56445 5.99164 7.40039 7.1557 7.40039 8.59164C7.40039 10.0276 8.56445 11.1916 10.0004 11.1916Z" stroke="#757575" stroke-width="1.5"/>
										<path d="M3.01675 7.07502C4.65842 -0.141644 15.3501 -0.133311 16.9834 7.08336C17.9417 11.3167 15.3084 14.9 13.0001 17.1167C11.3251 18.7334 8.67508 18.7334 6.99175 17.1167C4.69175 14.9 2.05842 11.3084 3.01675 7.07502Z" stroke="#757575" stroke-width="1.5"/>
										</svg> {{$location}}</div>
                                      <div class="fs-24 bold pb-16 mh-85 mmh-106">{{$name}}</div>
                                      <a href="{{$link}}">
										<div class="crop citem_img" style="background-position: center;background-image:url('{{$img_path}}')"></div>
                                      </a>
                                  </div>
									<div class="even">
										<div class="fs-20">
											<svg style="margin-top: -4px;" width="38" height="16" viewBox="0 0 38 16" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M8.90775 12.8029L9.80168 16L12.9147 16L7.99279 0.6875H5.311L0.294471 16H3.40745L4.3119 12.8029H8.90775ZM5.03756 10.2894L6.64663 4.65234L8.21364 10.2894H5.03756ZM23.7365 9.29026V6.95553H17.4474L17.4474 3.09585H24.7671V0.6875L14.4817 0.6875L14.4817 16H24.7987V13.6127H17.4474V9.29026H23.7365ZM27.186 16H31.2981C31.9782 16 32.6162 15.9159 33.2121 15.7476C33.8151 15.5793 34.3655 15.3374 34.8633 15.0219C35.291 14.7555 35.6836 14.426 36.0412 14.0334C36.3987 13.6337 36.7107 13.199 36.9772 12.7293C37.2576 12.2034 37.475 11.625 37.6292 10.994C37.7835 10.363 37.8606 9.69341 37.8606 8.98528V7.72326C37.8606 6.98708 37.7764 6.29297 37.6082 5.64093C37.4469 4.98888 37.2155 4.39293 36.9141 3.85306C36.6546 3.41136 36.3497 3.00471 35.9991 2.63311C35.6555 2.25451 35.2629 1.9355 34.8212 1.67608C34.3164 1.36058 33.7555 1.11869 33.1385 0.950421C32.5215 0.77514 31.859 0.6875 31.1508 0.6875L27.186 0.6875L27.186 16ZM30.1623 3.08534H31.1508C31.5084 3.08534 31.8379 3.1274 32.1394 3.21154C32.4479 3.28866 32.7284 3.40084 32.9808 3.54808C33.3103 3.74439 33.5978 3.99679 33.8431 4.30529C34.0956 4.61378 34.2989 4.96434 34.4531 5.35697C34.5793 5.6865 34.674 6.05108 34.7371 6.45072C34.8072 6.84335 34.8422 7.26052 34.8422 7.70222V8.98528C34.8422 9.45503 34.8072 9.89323 34.7371 10.2999C34.674 10.6995 34.5793 11.0641 34.4531 11.3936C34.2989 11.7722 34.1131 12.1053 33.8957 12.3927C33.6854 12.6732 33.447 12.9045 33.1806 13.0868C32.9212 13.2621 32.6337 13.3953 32.3182 13.4865C32.0027 13.5776 31.6627 13.6232 31.2981 13.6232H30.1623L30.1623 3.08534Z" fill="#545454"/>
											</svg> {{$price}}
										</div>
									</div>
                                    <div class="odd mmh-106">
										<div class="fs-20">
											<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
												<mask id="mask0_601_4912" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="1" y="4" width="26" height="20">
												<path d="M24.5 20.4167V22.75M4.66667 7C4.66667 6.53587 4.85104 6.09075 5.17923 5.76256C5.50742 5.43437 5.95254 5.25 6.41667 5.25H21.5833C22.0475 5.25 22.4926 5.43437 22.8208 5.76256C23.149 6.09075 23.3333 6.53587 23.3333 7V13.4167H4.66667V7ZM3.5 20.4167V22.75V20.4167Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
												<path d="M16.9173 10.5H11.084C10.6199 10.5 10.1747 10.6844 9.84655 11.0126C9.51836 11.3408 9.33398 11.7859 9.33398 12.25V13.4167H18.6673V12.25C18.6673 11.7859 18.4829 11.3408 18.1548 11.0126C17.8266 10.6844 17.3814 10.5 16.9173 10.5Z" fill="#555555" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
												<path d="M2.33398 15.1666C2.33398 14.7025 2.51836 14.2574 2.84655 13.9292C3.17474 13.601 3.61986 13.4166 4.08398 13.4166H23.9173C24.3814 13.4166 24.8266 13.601 25.1548 13.9292C25.4829 14.2574 25.6673 14.7025 25.6673 15.1666V20.4166H2.33398V15.1666Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
												</mask>
												<g mask="url(#mask0_601_4912)">
												<path d="M0 0H28V28H0V0Z" fill="#545454"/>
												</g>
											</svg>
											<?php echo bedroom($property->bedroom, 0); ?>
										</div>
									</div>
									<div class="even mh-138 mmh-190">
                                      <div class="fs-20">
										<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M15.1673 25.6667H5.83398C3.50065 25.6667 2.33398 24.5 2.33398 22.1667V12.8334C2.33398 10.5 3.50065 9.33337 5.83398 9.33337H11.6673V22.1667C11.6673 24.5 12.834 25.6667 15.1673 25.6667Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M11.7956 4.66663C11.7023 5.01663 11.6673 5.40163 11.6673 5.83329V9.33329H5.83398V6.99996C5.83398 5.71663 6.88398 4.66663 8.16732 4.66663H11.7956Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M16.334 9.33337V15.1667" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M21 9.33337V15.1667" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M19.834 19.8334H17.5007C16.859 19.8334 16.334 20.3584 16.334 21V25.6667H21.0007V21C21.0007 20.3584 20.4757 19.8334 19.834 19.8334Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M7 15.1666V19.8333" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M11.666 22.1667V5.83337C11.666 3.50004 12.8327 2.33337 15.166 2.33337H22.166C24.4993 2.33337 25.666 3.50004 25.666 5.83337V22.1667C25.666 24.5 24.4993 25.6667 22.166 25.6667H15.166C12.8327 25.6667 11.666 24.5 11.666 22.1667Z" stroke="#545454" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
										</svg>
                                      <?php $location = \App\Models\Property_locations::where(['property_id'=> $property->id, 'type'=>'property'])->first(); ?>
            							@if((!empty($location->apartment)) || (!empty($location->villa)) || (!empty($location->user_commercial)) || (!empty($location->land)))
                    					    {{(!empty($location->apartment))? str_replace(',', ', ', $location->apartment) : ''}} {{(!empty($location->villa))? str_replace(',', ', ',$location->villa) : ''}} {{(!empty($location->user_commercial))? str_replace(',', ', ',$location->user_commercial) : ''}} {{(!empty($location->land))? str_replace(',', ', ',$location->land) : '' }}
                                        @endif
                                        &nbsp;
                                        </div>
                                    </div>
									<div class="odd">
										<div class="fs-20">
											<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M10.5007 25.6667H17.5007C23.334 25.6667 25.6673 23.3334 25.6673 17.5V10.5C25.6673 4.66671 23.334 2.33337 17.5007 2.33337H10.5007C4.66732 2.33337 2.33398 4.66671 2.33398 10.5V17.5C2.33398 23.3334 4.66732 25.6667 10.5007 25.6667Z" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
												<path d="M21 7L7 21" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
												<path d="M21.0007 11.6667V7H16.334" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
												<path d="M7 16.3334V21H11.6667" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
											</svg>
											<?php 
												$area_size = (!empty($property->area_size))? $property->area_size : 2;
												$asize_id = get_area_size_id($area_size);
											?>
											{{$property->area}} {{(!empty($asize_id->name))? $asize_id->name : '' }}
										</div>
									</div>
									
									<div class="even mh-138 mmh-200">
									<?php 
										$faci = \App\Models\Facilities::where(['property_id'=> $property->id, 'type'=>'property'])->first();
										$fac_arr = array();
										if(@$faci->kitchen_open_plan == 'yes'){ $fac_arr[] = 'Open Plan Kitchen'; }
										if(@$faci->maid_quarters == 'yes'){
											$maid = ($faci->maid_quarters_qty > 1)? $faci->maid_quarters_qty.' Maid Rooms': 'Maid Room';
											$fac_arr[] = $maid;
										}
										if(@$faci->storage_room == 'yes'){
											$storage_room =($faci->storage_room_qty > 1)? $faci->storage_room_qty.' Storage Rooms' : 'Storage Room';
											$fac_arr[] = $storage_room;
										}
										if(@$faci->study_room == 'yes'){
											$study_room = ($faci->study_room_qty >1)? $faci->study_room_qty.' Study Rooms' : 'Study Room';
											$fac_arr[] = $study_room;
										}
										if(@$faci->games_room == 'yes'){ $fac_arr[] ='Games Room'; }
										if(@$faci->furnished == 'yes'){ $fac_arr[]='Furnished & Unfurnished Options available'; }
										if(@$faci->smart_home_technology == 'yes'){ $fac_arr[] ='Smart home technology'; }
										//
										if(@$faci->kitchen_closed == 'yes'){$fac_arr[] ='Closed Kitchen'; }
										if(@$faci->back_kitchen == 'yes'){$fac_arr[] ='Back Kitchen'; }
										if(@$faci->dry_pantry == 'yes'){$fac_arr[] ='Dry pantry'; }
										if(@$faci->driver_quarters == 'yes'){ $fac_arr[] ='Drivers Room'; }
										if(@$faci->laundry_room == 'yes'){$fac_arr[] ='Laundry Room'; }
										if(@$faci->library == 'yes'){ $fac_arr[] = 'Library'; }
										if(@$faci->cinema_room == 'yes'){ $fac_arr[] ='Cinema Room'; }
										if(@$faci->landing_area == 'yes'){ $fac_arr[] ='Landing Area'; }
										if(@$faci->wine_cellar == 'yes'){ $fac_arr[] ='Wine Cellar'; }
										if(@$faci->terraces == 'yes'){ $fac_arr[] ='Terraces'; }
										if(@$faci->balconies == 'yes'){ $fac_arr[] = ($faci->balconies_qty > 1)? $faci->balconies_qty.' Balconies': 'Balconie'; }
										if(@$faci->basement == 'yes'){ $fac_arr[] = 'Basement'; }
										if(@$faci->furnished == 'yes'){ $fac_arr[] = 'Furnished & Unfurnished Options available'; }
										if(@$faci->built_in_wardrobes == 'yes'){ $fac_arr[] = ($faci->built_in_wardrobes_qty > 1)? $faci->built_in_wardrobes_qty.' Built-in wardrobes': 'Built-in wardrobe'; }
										if(@$faci->walk_in_closets == 'yes'){ $fac_arr[] = 'Walk in closets'; }
										if((!empty($faci->equipped_kitchen)) || (!empty($faci->equipped_kitchen_stove)) || (!empty($faci->equipped_kitchen_fridge)) || (!empty($faci->equipped_kitchen_dish_washer))){
											$equipped_kitchen = (!empty($faci->equipped_kitchen))? str_replace(',',', ',$faci->equipped_kitchen) : '';
											$fac_arr[] = 'Kitchen Equipment '. $equipped_kitchen;
										}
										if((!empty($faci->kitchen_Countertops_tile)) || (!empty($faci->kitchen_Countertops_wood)) || (!empty($faci->kitchen_Countertops_cement)) || (!empty($faci->kitchen_Countertops_marble)) || (!empty($faci->kitchen_Countertops_composite))){
											$kitchen_Countertops_tile = (!empty($faci->kitchen_Countertops_tile))? $faci->kitchen_Countertops_tile : '';
											$fac_arr[] = 'Kitchen Countertops '.$kitchen_Countertops_tile; 
										}
										if((!empty($faci->flooring_tile)) || (!empty($faci->flooring_wood)) || (!empty($faci->flooring_carpet)) || (!empty($faci->flooring_stone))){
											$flooring_tile = (!empty($faci->flooring_tile))? $faci->flooring_tile : '';
											$fac_arr[] = 'Flooring '. $flooring_tile;
										}
										if(@$faci->equipped_laundry == 'yes'){ $fac_arr[] = 'Equipped Laundry'; }
										if(@$faci->reception_service == 'yes'){ $fac_arr[] = 'Reception Service'; }
										if(@$faci->concierge_service == 'yes'){ $fac_arr[] = 'Concierge Service'; }
										if(@$faci->valet_parking == 'yes'){ $fac_arr[] = 'Valet parking'; }
										if((!empty($faci->swimming_pool)) || (!empty($faci->swimming_pool_private)) || (!empty($faci->swimming_pool_communal)) || (!empty($faci->swimming_pool_overflow)) || (!empty($faci->swimming_pool_heated)) || (!empty($faci->swimming_pool_infinity)) || (!empty($faci->swimming_pool_cooled)) || (!empty($faci->swimming_pool_standard)) || (!empty($faci->swimming_pool_both))){
											$fac_arr[] = 'Swimming Pool '.
											(!empty($faci->swimming_pool_private))? ' Private ' : ''.
											(!empty($faci->swimming_pool_communal))? 'Communal ' : ''.
											(!empty($faci->swimming_pool_overflow))? 'Overflow ' : ''.
											(!empty($faci->swimming_pool_heated))? 'Temperature Control ' : ''.
											(!empty($faci->swimming_pool_infinity))? 'Infinity ' : ''.
											(!empty($faci->swimming_pool_cooled))? 'Cooled ' : ''.
											(!empty($faci->swimming_pool_standard))? 'Standard ' : ''.
											(!empty($faci->swimming_pool_both))? 'Both' : '';
										}
										if(@$faci->Jacuzzi == 'yes'){ $fac_arr[] = 'Jacuzzi';}
										if(@$faci->steam_room == 'yes'){ $fac_arr[] = 'Steam Room';}
										if(@$faci->sauna == 'yes'){ $fac_arr[] = 'Sauna';}
										if(@$faci->Gymnasium == 'yes'){
											if((!empty($faci->Gymnasium)) || (!empty($faci->gymnasium_private)) || (!empty($faci->gymnasium_communal)) || (!empty($faci->gymnasium_both))){
												$fac_arr[] = 'Gymnasium '.
												(!empty($faci->gymnasium_private))? ' Private' : ''.
												(!empty($faci->gymnasium_communal))? ' Communal' : ''.
												(!empty($faci->gymnasium_both))? ' Both' : '';
											}
										}
										if(@$faci->tennis_court == 'yes'){ $fac_arr[] = 'Tennis Court';}
										if(@$faci->squash_court == 'yes'){ $fac_arr[] = 'Squash Court';}
										if(@$faci->basketball_court == 'yes'){ $fac_arr[] = 'Basketball Court';}
										if(@$faci->golf_course== 'yes'){ $fac_arr[] = 'Golf Course';}
										if(@$faci->bbo == 'yes'){ $fac_arr[] = 'BBQ';}
										if(@$faci->private_elevator == 'yes'){ $fac_arr[] = 'Private Elevator';}
										if(@$faci->child_play_area == 'yes'){ $fac_arr[] = 'Children Play Area';}
										if(@$faci->allocated_parking == 'yes'){ $fac_arr[] = ($faci->allocated_parking > 1)? $faci->allocated_parking.' Allocated Parkings': 'Allocated Parking';}
										if(!empty($faci->add_any_additional_amenties)){
											$any_amenties = $faci->add_any_additional_amenties;
											$anyamenties = array();
											if (strpos($any_amenties, ',') !== false){
												$anyamenties = explode(",",$any_amenties);
											}else if(strpos($any_amenties, "\n") !== FALSE){
												$anyamenties = explode("\n",$any_amenties);
											}else{
												$anyamenties[] = $any_amenties;
											}
											foreach($anyamenties as $aaf){
												$fac_arr[] =$aaf; 
											}
										}
		        
									$i =1;
									foreach($fac_arr as $fac){
										if($i <=4){
									?>
									<span style="width: 100%; display: block;">
										<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M17.9545 6.07837L19.5994 9.36836C19.8211 9.82336 20.4161 10.255 20.9178 10.3484L23.8928 10.8384C25.7945 11.1534 26.2378 12.53 24.8728 13.9067L22.5511 16.2284C22.1661 16.6134 21.9445 17.3717 22.0728 17.92L22.7378 20.79C23.2628 23.0534 22.0495 23.94 20.0545 22.75L17.2661 21.0934C16.7644 20.79 15.9245 20.79 15.4228 21.0934L12.6344 22.75C10.6394 23.9284 9.42612 23.0534 9.95112 20.79L10.6161 17.92C10.7445 17.3834 10.5228 16.625 10.1378 16.2284L7.81613 13.9067C6.45113 12.5417 6.89446 11.165 8.79613 10.8384L11.7711 10.3484C12.2728 10.2667 12.8678 9.82336 13.0895 9.36836L14.7345 6.07837C15.6095 4.29337 17.0561 4.29337 17.9545 6.07837Z" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M9.33398 5.83337H2.33398" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M5.83398 22.1666H2.33398" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
											<path d="M3.50065 14H2.33398" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
										</svg> {{$fac}}
									</span>
									<?php 
									$i++; 
										}
									}
									?>
									</div>
									<?php $developer = \App\Models\Internationaldevelopers::where('id', $property->developer_id)->first(); ?>
									<div class="odd mh-138 mmh-190">
										<div class="fs-20">
											<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M10.5007 25.6667H17.5007C23.334 25.6667 25.6673 23.3334 25.6673 17.5V10.5C25.6673 4.66671 23.334 2.33337 17.5007 2.33337H10.5007C4.66732 2.33337 2.33398 4.66671 2.33398 10.5V17.5C2.33398 23.3334 4.66732 25.6667 10.5007 25.6667Z" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
												<path d="M21 7L7 21" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
												<path d="M21.0007 11.6667V7H16.334" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
												<path d="M7 16.3334V21H11.6667" stroke="#545454" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
											</svg>
											<a class="link mh-48 fs-20" href="{{url('/')}}/developer/{{$developer->id}}">{{(!empty($developer->name))? $developer->name : ''}}</a>
										</div>
									</div>
									
                                    <div class="p-10"><button data-bs-toggle="modal" data-bs-target="#request_info_inquire" class="btn w-100 bg-black text-white text-center p-10">Request for info</button></div>
                                </div>
                            </div>
                            <?php $i++; ?>
                        @endforeach
                    </div> 
                    <!-- Modal -->
                    <div class="modal fade mpr-0 mpl-0" id="request_info_inquire" role="dialog">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                  <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                                  <h4 class="modal-title">Request For More Information </h4>
                                </div>
                                {!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'id'=>'agent_contact_form')) !!}
                                <div class="modal-body mpl-0 mpr-0 pt-2">
                                    <?php /*
                                    <div class="details-list border-0">
                                        <ul class="list p-0 style-0">
                                        <li><span>Project Name :</span> {{ (!empty($property->property_name))? $property->property_name : ''}}</li>
                                        <li><span>refrence # :</span> {{$project_type}}{{$property->id}}</li>
                                        <li><span>Location :</span> {{ (!empty($property->community_id))? get_sub_community_data($property->community_id)->name.',' : ''}}</li>
                                        <li><span>Price :</span> {{$price}}</li>
                                        </ul> 
                                   </div>
                            		<input type="hidden" name="property_id" value="{{(!empty($property->id))? $property->id:''}}">
                            		<input type="hidden" name="agent_id" value="{{(!empty($property->agent_id))? $property->agent_id : ''}}">
                            		*/ ?>
                                    <input type="hidden" name="item_type" value="property">
                        	        <input type="hidden" name="type" value="enquire">
                            		<div class="form-control border-0 mpr-0 mpl-0">
                            		<input type="text" class="form-control" placeholder="Name *" name="name" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode == 32)" required> 
                            		@if ($errors->has('name'))
                            			<span style="color:#fb0303">
                            				{{ $errors->first('name') }}
                            			</span> 
                            		@endif
                            		</div>
                            		<div class="form-control border-0 mpr-0 mpl-0">
                            		<input type="email" class="form-control" placeholder="Email *" name="email" required> 
                            		@if ($errors->has('email'))
                            			<span style="color:#fb0303">
                            				{{ $errors->first('email') }}
                            			</span> 
                            		@endif
                            		</div>
                            		<div class="form-control border-0 mpr-0 mpl-0">
                            		<input type="text" class="form-control" id="phone_compare" name="phone" placeholder="Phone *" maxlength="10" style="margin-bottom: 0px !important;" required>
									<span id="valid-msg" class="hide"></span>
									<span id="error-msg" class="hide"></span>
                            		</div>
                            		<div class="form-control border-0 mpr-0 mpl-0">
                            		<textarea class="form-control" id="message" name="message" placeholder="Your Message *" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height: 100px;" required></textarea>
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
                                  <button type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
                                </div>
                                {!! Form::close() !!}
                            </div>
                        </div>
                    </div>
                    <!-- Modal -->
                    @else
                      <p class="w-100 text-center bold pt-70">No item...</p>
                    @endif
                    <!-- Modal -->
                    <div class="modal fade" id="add_to_compair" role="dialog">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                  <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                                  <h4 class="modal-title">Search your Favourite Home </h4>
                                </div>
                                <div class="w-100 buy-container mpl-16 mpr-16 mpt-24 mpb-24 pl-0 pr-0 pb-0" style="border:0px;box-shadow: unset;">
					{!! Form::open(array('url' => 'property-search','class'=>'','id'=>'search','role'=>'form')) !!}
					<div class="row">
						<div class="col-12 pb-12 pl-0 pr-0 relative">
							<img class="search-img" src="{{ URL::asset('public/assets/charm_search.webp') }}" />
							<select name="keyword[]" id="keyword" multiple class="form-control" placeholder="Enter your locations">
							</select>
						</div>
					</div>
					<ul class="list-inline row m-0">
						<li class="list-inline-item dropdown col-6 pl-0 m-0">
							<div class="togg box type_togg">
								<span class="text-start pull-left" id="type-choose">Type</span> 
								<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
								<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
							</div>
							<div class="dropdown-menu drop-container newdrop" id="s_type">
								 <?php $form_pro = (!empty($_REQUEST['for_prop']))? $_REQUEST['for_prop'] :''; ?>
								<div class="s_heading">Types of Properties</div>
								<div class="row">
									<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link" for="ready_to_move"><input type="checkbox" class="for_prop form-check-input" id="ready_to_move" name="for_prop[]" value="Ready to move" data-item="Ready to Move"  /><label for="ready_to_move">Ready to move in</label></label></div>
									<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link" for="under_construction"><input type="checkbox" class="for_prop form-check-input" id="under_construction" name="for_prop[]" value="under construction" data-item="Under Construction" /><label for="under_construction">Under construction</label></label></div>
									<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link" for="apartment"><input type="checkbox" class="for_prop form-check-input" id="apartment" name="for_prop[]" value="apartment" data-item="Apartment" /><label for="apartment">Apartment</label></label></div>
									<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link" for="Villa"><input type="checkbox" class="for_prop form-check-input" id="Villa" name="for_prop[]" value="villa" data-item="Villa" /><label for="Villa">Villa</label></label></div>
									<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link" for="townhouse"><input type="checkbox" class="for_prop form-check-input" id="townhouse" name="for_prop[]" value="townhouse" data-item="Town house" /><label for="townhouse">Town house</label></label></div>
									<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link" for="sale"><input type="checkbox" class="for_prop form-check-input" id="sale" name="for_prop[]" value="Resale" data-item="Sale" /><label for="sale">Sale</label></label></div>
									<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center pl-0"><label class="selected_item box link" for="new_development"><input type="checkbox" class="for_prop form-check-input" id="new_development" name="for_prop[]" value="Off plan" data-item="New Development" /><label for="new_development">New Development</label></label></div>
									<div class="col-12 col-sm-6 col-lg-6 col-md-6 col-xl-6 col-xxl-6 text-center p-0"><label class="selected_item box link" for="rent"><input type="checkbox" class="for_prop form-check-input" id="rent" name="for_prop[]" value="Rental" data-item="Rent" /><label for="rent">Rent</label></label></div>
								</div>
								<div class="clearfix"></div>
								<div class="col-12 text-center p-0 row">
									<button type="reset" class="btn btn-outline col-4 pull-left">Reset</button>
									<button type="button" class="btn bg-black col-7 ml-15 close_dropdown">Apply</button>
								</div>
							</div>
						</li>
						<li class="list-inline-item dropdown col-6 pl-0 pr-0">
							<div class="togg box bed_togg">
								<?php 
									if(@$_COOKIE['country'] == 'Dubai'){
										$room = 'Bedrooms';
									}else{
										$room = 'BHK';
									} 
									 $room = 'Bedrooms'; 
								?>
								<span class="text-start pull-left" id="room_choose">{{$room}}</span> 
								<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
								<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
							</div>
							<div class="list-inline dropdown-menu drop-container left-unset newdrop" id="s_room" style="max-width:354px;">
								<div class="s_heading">Beds</div>
								<ul class="list-inline">
									<?php $form_pro = (!empty($_REQUEST['rooms']))? $_REQUEST['rooms'] :array(); ?>
									<li class="list-inline-item border-0 m-0 rp">
										<label class="selected_item box link">
										<input type="checkbox" <?php echo (in_array('studio', $form_pro))? 'checked' : '' ?> class="bedroom_data" id="studio" name="rooms[]" value="studio"  data-item="Studio" />
											<label for="studio" class="p-0">Studio</label>
										</label>
									</li>
									<?php 
									for($i=1 ;$i<10 ; $i++){
										if($i==1){ $room = 'Bedroom'; }else{$room = 'Bedrooms';} 
									?>
									<li class="list-inline-item border-0 m-0 rp">
										<label class="selected_item box link">
											<input type="checkbox" <?php echo (in_array($i.' '.$room, $form_pro))? 'checked' : '' ?> class="bedroom_data" id="bedroom_{{ @$i }}" name="rooms[]" value="{{ @$i }} {{$room}}" data-item="{{@$i}}" />
											<label class="p-0" for="bedroom_{{ @$i }}"> {{ @$i }}</label>
										</label>
									</li>
									<?php } ?> 
								</ul>
								<div class="clearfix"></div>
								<div class="col-12 text-center p-0 row">
									<button type="reset" class="btn btn-outline col-4 pull-left">Reset</button>
									<button type="button" class="btn bg-black col-7 ml-15 close_dropdown">Apply</button>
								</div>
							</div>
						</li>
					</ul>
					<div class="clearfix"></div>
					<ul class="list-inline row p-0 m-0">
						<li class="list-inline-item dropdown col-12 p-0 m-0">
							<div class="box p_togg">
								<span class="text-start pull-left" id="choose_price">Select Price</span> 
								<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
								<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
							</div>
							<div class="dropdown-menu drop-container" id="s_price" style="min-width: 410px;">
								<div class="s_heading">Price</div>
								<div class="row">
									<div class="col-6 pl-0 pr-0">
										<div class="s_heading_small">Minimum:</div>
										<ul class="list-inline row pb-12">
											<li class="list-inline-item dropdown col-12 pl-0 m-0">
												<div class="togg box">
													<span class="text-start pull-left" id="min_choose">0 AED</span> 
													<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
													<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
												</div>
												<div class="dropdown-menu drop-container newdrop" id="s_min" style="max-width: 239px !important;">
													 <label class="selected_item box link"><input type="radio" id="f0" name="price_from" value="0" data-item="0 AED" /><label for="f0">0 AED</label></label>
													 <label class="selected_item box link"><input type="radio" id="f500000" name="price_from" value="500000" data-item="AED 500,000" /><label for="f500000">AED 500,000</label></label>
													 <label class="selected_item box link"><input type="radio" id="f1000000" name="price_from" value="1000000" data-item="AED 1,000,000" /><label for="f1000000">AED 1,000,000</label></label>
													 <label class="selected_item box link"><input type="radio" id="f3000000" name="price_from" value="3000000" data-item="AED 3,000,000" /><label for="f1000000">AED 3,000,000</label></label>
													 <label class="selected_item box link"><input type="radio" id="f5000000" name="price_from" value="5000000" data-item="AED 5,000,000" /><label for="f5000000">AED 5,000,000</label></label>
													 <label class="selected_item box link"><input type="radio" id="f10000000" name="price_from" value="10000000" data-item="AED 10,000,000" /><label for="f10000000">AED 10,000,000</label></label>
													 <label class="selected_item box link"><input type="radio" id="f15000000" name="price_from" value="15000000" data-item="AED 15,000,000" /><label for="f20000000">AED 15,000,000</label></label>
													 <label class="selected_item box link"><input type="radio" id="f20000000" name="price_from" value="20000000" data-item="AED 20,000,000" /><label for="f50000000">AED 20,000,000</label></label>
													 <label class="selected_item box link"><input type="radio" id="f50000000" name="price_from" value="50000000" data-item="AED 50,000,000" /><label for="f100000000">AED 50,000,000</label></label>
												</div>
											</li>
										</ul>
									</div>
									<div class="col-6 pl-0 pr-0">
										<div class="s_heading_small">Maximum:</div>
										<ul class="list-inline row pb-12">
											<li class="list-inline-item dropdown col-12 pl-0 m-0">
												<div class="togg box">
													<span class="text-start pull-left" id="max_choose">Any</span> 
													<svg class="svg-icon arrow_down" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 1.5L7 7L12.5 1.5" stroke="#545454" stroke-width="1.5"/></svg>
													<svg class="svg-icon arrow_up" width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.5 7.5L7 2L1.5 7.5" stroke="#545454" stroke-width="1.5"/></svg>
												</div>
												<div class="dropdown-menu drop-container left-unset newdrop" id="s_max" style="max-width: 239px;">
													<label class="selected_item box link"><input type="radio" id="any" name="price_to" data-item="any" /><label for="any">Any</label></label>
													 <label class="selected_item box link"><input type="radio" id="t1000000" name="price_to" value="1000000" data-item="AED 1,000,000" /><label for="t1000000">AED 1,000,000</label></label>
													 <label class="selected_item box link"><input type="radio" id="t5000000" name="price_to" value="3000000" data-item="AED 3,000,000" /><label for="t5000000">AED 3,000,000</label></label>
													 <label class="selected_item box link"><input type="radio" id="t5000000" name="price_to" value="5000000" data-item="AED 5,000,000" /><label for="t5000000">AED 5,000,000</label></label>
													 <label class="selected_item box link"><input type="radio" id="t10000000" name="price_to" value="10000000" data-item="AED 10,000,000" /><label for="t10000000">AED 10,000,000</label></label>
													 <label class="selected_item box link"><input type="radio" id="t20000000" name="price_to" value="15000000" data-item="AED 15,000,000" /><label for="t20000000">AED 15,000,000</label></label>
													 <label class="selected_item box link"><input type="radio" id="t50000000" name="price_to" value="20000000" data-item="AED 20,000,000" /><label for="t50000000">AED 20,000,000</label></label>
													 <label class="selected_item box link"><input type="radio" id="t100000000" name="price_to" value="50000000" data-item="AED 50,000,000" /><label for="t100000000">AED 50,000,000</label></label>
													 
												</div>
											</li>
										</ul>
									</div>
								</div>
								<div class="clearfix"></div>
								<div class="col-12 text-center p-0 row">
									<button type="reset" class="btn btn-outline col-4 pull-left">Reset</button>
									<button type="button" class="btn bg-black col-7 ml-15 close_dropdown">Apply</button>
								</div>
							</div>	
						</li>
					</ul>
					<div class="row pt-12">
					<button type="submit" name="submit" style="padding:12px 0;" class="btn text-white bg-black fs-14">Search your Property</button>
					</div>
					{!! Form::close() !!}
				</div>
    		
                            </div>
                        </div>
                    </div>
                    <!-- Modal -->
					
					@if(Session::has('success_sent'))
	<button style="display:none" id="on_success" data-bs-toggle="modal" data-bs-target="#on_success_modal">On Success</button>
	<div class="modal fade" id="on_success_modal" tabindex="-1" aria-labelledby="schedule_tour" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                    <div class="modal-title">{{ Session::get('scuccess_enq_header') }}</div>
                </div>
                <div class="modal-body">
                    <div class="row p-0">
                        <div class="col-11">
                            <?php echo Session::get('scuccess_enq_content'); ?>
                            <div class="text-right pull-right">
                                <button class="btn btn-outline pull-left" data-bs-dismiss="modal" aria-label="Close">{{ Session::get('scuccess_enq_footer') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	@endif
					
                </div>
          </div>
      </div>
  </div>
</div>  
@endsection
@push('scripts')
<script>
    $(document).ready(function () {
      var owl = $('.compair_slide');
      owl.owlCarousel({
        center: false,
        nav: false,
        items: 3,
        loop: false,
        margin: 0,
        responsive: {
          0: {
            items: 2,
            nav: false,
			mouseDrag:true,
			touchDrag:true
          },
          600: {
            items: 3,
            nav: false,
			mouseDrag:true,
			touchDrag:true
          }
        }
      });
      /////////////////////
    $(".js-example-responsive").select2({
  theme: "classic"
});
    });
    $(document.body).on('click', '.del_compaire_item' ,function(event){
        var pid = $(this).attr('data-id');
        var type = $(this).attr('data-type');
        var pp = $(this).parent('.property-box');
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/remove_compair_item',
               data:{
                   "property_id" : pid,
                   "type" : type,
                   "_token": "{!! csrf_token() !!}"
                   },
               success:function(res) {
                   window.location.reload();
               },
                error: function (error) {
                    console.log(error);
                }
        });
    });
</script>
<script type="text/javascript">
   $(document).ready(function(){
	$('.type_togg, .bed_togg').on('click', function(){
			$('#s_price').removeClass("show");
			$('.p_togg').removeClass("drop_active");
		});
		$('#search .dropdown .togg').on('click', function(){
			if($(this).parent().find('.newdrop').hasClass('show')){
				$(this).parent().find('.newdrop').removeClass("show");
			}else{
				$('#s_type').removeClass("show");
				$('#s_room').removeClass("show");
				$(this).parent().find('.newdrop').addClass("show");
			}
			if($(this).hasClass('drop_active')){
				$(this).removeClass("drop_active");
			}else{
				$('.type_togg').removeClass("drop_active");
				$('.bed_togg').removeClass("drop_active");
				$(this).addClass("drop_active");
			}
		});
		$('#search .dropdown .p_togg').on('click', function(){
			$('.togg').removeClass("drop_active");
			$('.newdrop').removeClass("show");
			
			$(this).parent().find('#s_price').toggleClass("show");
			$(this).toggleClass("drop_active");
		});
		$('.close_dropdown').on('click', function(){
			var cl = $(this).parent().parent().attr('id');
			$('#'+ cl).toggleClass("show");
		});
		$('#search input').on('change', function(){
			var checked = $(this).attr('data-item');
			var name = $(this).attr('name');
			var clas = $(this).attr('class');
			if(name == 'for_prop[]'){
					var fList = '';
					var type = '';
					$('input.for_prop').each(function (){
						if(this.checked){
							fList += $(this).attr('data-item') + ",";
							$(this).parent().addClass('checked');
						}else{
							$(this).parent().removeClass('checked');
						}
					});
					fList = fList.substr(',', fList.length - 1);
					if(fList.length > 20){
						fList = fList.substring(0,20)+'..';
					}else{
						fList = fList;
					}
					$('#type-choose').html(fList);
					if(this.checked){
						$(this).parent().addClass('checked');
					}
			}
			if(clas == 'bedroom_data'){
				var sList = "";
				var bedroom = '';
				$('input.bedroom_data').each(function (){
					if(this.checked){
						sList += $(this).attr('data-item') + ",";
						$(this).parent().addClass('checked');
					}else{
						$(this).parent().removeClass('checked');
					}
				});
				bedroom = sList.substr(',', sList.length - 1);
				$('#room_choose').html(bedroom + ' Bedroom');
			}
			if(name == 'price_from'){
				$('#min_choose').html(checked);
				var mxf = $('#min_choose').html();
				var mxt = $('#max_choose').html();
				$('#choose_price').html(mxf +' - '+ mxt);
				$(this).parent().parent().toggleClass("show");
			}
			if(name == 'price_to'){
				$('#max_choose').html(checked);
				var mxf = $('#min_choose').html();
				var mxt = $('#max_choose').html();
				$('#choose_price').html(mxf +' - ' + mxt);
				$(this).parent().parent().toggleClass("show");
			}
		});
	
     $( "#keyword" ).select2({
		placeholder: "Enter project name or location",
        ajax: {
		  url:'{{ url('/')}}/getlocations',
          type: "post",
          dataType: 'json',
          delay: 250,
          data: function (params) {
            return {
               _token: "{!! csrf_token() !!}",
               search: params.term // search term
            };
          },
          processResults: function (response) {
            return {
              results: response
            };
          },
          cache: true
        }

     });
   @if(Session::has('success_sent'))
			$('#on_success').trigger('click');
		@endif
   });
 </script>  
   <script defer>
    $(function() {
		const input = document.querySelector("#phone_compare");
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush
