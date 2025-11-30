@extends("app")
@section('head_title', (!empty($page->seo_title))? $page->seo_title : ''.' | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'sitemap')
@section('description', $page->seo_description.''.getcong('site_description') )
@section('keywords', $page->seo_keywork.''.getcong('seo_keyword') )
@section("content")
<style>
.bg-dark-blue {background: #161616 !important;}
.bg-dark-blue h2, .bg-dark-blue h1, .bg-dark-blue strong, .bg-dark-blue b{color:#fff;}
.pt-8 {padding-top: 7.5rem;}
section{padding-top: 5rem;padding-bottom: 2rem;}
.text-center {text-align: center !important;}
.mx-auto {margin-right: auto !important;margin-left: auto !important;}
.text-light {font-style: normal;font-weight: 400;font-size: 16px;line-height: 24px;color: #CACACA !important;}
.heading {font-style: normal;font-weight: 600;font-size: 46px;line-height: 58px;letter-spacing: -0.03em;color: #101828;}
.mb-24 {margin-bottom: 24px;}
.pfs-20 {font-size: 20px;line-height: 30px;margin-bottom: 20px;}
.text-start{text-align: left !important;}
.mx-auto {margin-right: auto !important;margin-left: auto !important;}
p, ol li {font-style: normal;font-weight: 400;font-size: 18px;line-height: 28px;letter-spacing: -0.01em;color: #667085;margin-bottom: 16px;}
.item-h {font-style: normal;font-weight: 600;font-size: 36px;line-height: 46px;letter-spacing: -0.03em;color: #101828;text-align:left;}
strong, b {margin: 16px 0px;display: block;font-weight: 500;font-style: normal;font-size: 28px;line-height: 36px;letter-spacing: -0.03em;color: #101828;}
.bg-gray {background: #fff;}
p, b, h1, h2, strong, text-light, ul, ul li, ul li a{font-family:inter !important;}
.sitemap_page .border-bottom-gray{padding:42px 32px 36px;border-bottom: 1px solid #CACACA;}
.sitemap_page .border-bottom-gray:last-child{border-bottom:0px solid #CACACA;}
.sitemap_page ul li, .sitemap_page ul li a{list-style:none;font-style: normal;font-weight: 400;font-size: 16px;line-height: 24px;color: #161616;}
.sitemap_page h2{text-align:left;font-style: normal;font-weight: 600;font-size: 24px;line-height: 34px;letter-spacing: -0.02em;color: #161616;}
.sitemap_page ul li{margin-bottom:16px;}
.sitemap_page ul li a:hover{text-decoration:underline}
.first{
	font-size: 2rem !important;
	font-weight:700 !important;
}
.map{
	font-size: 24px !important;
    line-height: 34px !important;
    letter-spacing: -0.02em !important;
    color: #161616 !important;
	font-family: inter !important;
}
</style>
@if(!empty($page->title))
<section class="pt-8 block-container bg-dark-blue mpl-16 mpr-16 mpt-40">
        <div class="container p-0 m-w-100"><h1 class="text-start first">{{$page->title}}</h1></div>
</section>
@endif
<section class="contact bg-gray mpl-16 mpr-16 mpt-64 pt-0">
	<div class="container p-0 m-w-100">
		<div class="row">
			<div class="col-12 col-md-12 col-lg-12 text-start mx-auto mpb-40 mpl-0 mpr-0">
			<div class="container pt-70 pb-70 sitemap_page m-w-100 mp-0">
				<div class="row border-bottom-gray mpl-0 mpr-0 mpb-0">
					<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 mp-0">
						<p class="fs-40 mb-2 c-black pf fw-600 text-start map">Explore</p>
					</div>
					<div class="col-12 col-sm-9 col-md-9 col-xl-9 col-xxl-9 mp-0">
						<ul class="list no-style row mp-0">
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mpl-0 mpr-0"><a class="link" target="_blank" href="{{url('/new-developments')}}">New Developments</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mpl-0 mpr-0"><a class="link" target="_blank" href="{{url('/sell-your-property-in-dubai')}}">Sell Properties</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mpl-0 mpr-0"><a class="link" target="_blank" href="{{url('/developers')}}">Developers</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mpl-0 mpr-0"><a class="link" target="_blank" href="{{url('/')}}/new-projects-in-dubai">See Projects</a></li>					
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mpl-0 mpr-0"><a class="link" target="_blank" href="{{url('/')}}/blogs">Blogs</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mpl-0 mpr-0"><a class="link" target="_blank" href="{{url('/')}}/archive-properties">Archive Properties</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mpl-0 mpr-0"><a class="link" target="_blank" href="{{url('/')}}/archive-projects">Archive Projects</a></li>
						</ul>
					</div>
				</div>
				<div class="row border-bottom-gray mpl-0 mpr-0 mpb-0">
					<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 mp-0">
						<p class="fs-40 mb-2 c-black pf fw-600 text-start map">Buy</p>
					</div>
					<div class="col-12 col-sm-9 col-md-9 col-xl-9 col-xxl-9 mp-0">
						<ul class="list no-style row mp-0">
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mp-0"><a class="link" target="_blank" href="{{url('/')}}/ready-to-move-in-apartments-for-sale-in-dubai">Ready to move -in</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mp-0"><a class="link" target="_blank" href="{{url('/')}}/villas-for-sale-in-dubai">Villas</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mp-0"><a class="link" target="_blank" href="{{url('/')}}/under-construction-apartments-for-sale-in-dubai">Under construction</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mp-0"><a class="link" target="_blank" href="{{url('/')}}/apartments-for-sale-in-dubai">Apartment</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mp-0"><a class="link" target="_blank" href="{{url('/')}}/townhouse-for-sale-in-dubai">Townhouse</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mp-0"></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mp-0"><a class="link" target="_blank" href="{{url('/')}}/penthouse-for-sale-in-dubai">Penthouse</a></li>
						</ul>
					</div>
				</div>
				<!---------------------------->
				<div class="row border-bottom-gray mpl-0 mpr-0 mpb-0">
					<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 mp-0">
						<p class="fs-40 mb-2 c-black pf fw-600 text-start map">Properties For Sale</p>
					</div>
					<div class="col-12 col-sm-9 col-md-9 col-xl-9 col-xxl-9 mp-0">
						<ul class="list no-style row mp-0">
							@foreach($properties as $projects)
							<?php
								$project_name = '';
								if(!empty($projects->sub_community_id)){
									$gpd = get_project_data($projects->sub_community_id);
									$project_name= (!empty($gpd->name))? $gpd->name : '';
								}else if(!empty($projects->building)){
									$project_name = $projects->building;
								}
							?>
								<li class="col-12 col-sm-4 col-md-12 col-xl-4 col-xxl-4  mp-0">
									<a class="link" target="_blank" href="{{ url('/'.$projects->property_slug)}}"><?php echo bedroom($projects->bedroom, 0); ?> in {{$project_name}}</a>
								</li>
							@endforeach
						</ul>
					</div>
				</div>
				
				<div class="row border-bottom-gray mpl-0 mpr-0 mpb-0">
					<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 mp-0">
						<p class="fs-40 mb-2 c-black pf fw-600 text-start map">Project for Sale</p>
					</div>
					<div class="col-12 col-sm-9 col-md-9 col-xl-9 col-xxl-9 mp-0">
						<ul class="list no-style row mp-0">
							@foreach($project_s as $projects)
								<?php
									$project_name = '';
									if(!empty($projects->ProjectName)){
										$project_name = $projects->ProjectName;
									}else if(!empty($projects->building)){
										$project_name = $projects->building;
									}
									$commu = (!empty($projects->BuildingName))? $projects->BuildingName : '';
									if(!empty($projects->city_id)){
										$cid = get_community_data($projects->city_id);
										$commu = (!empty($cid['name']))? $cid['name'] : '';
									}
									$commu = ($commu != '')? str_replace(' ', '-', strtolower($commu)).'/' : '';
									if(!empty($project_name)){
								?>
										<li class="col-12 col-sm-4 col-md-12 col-xl-4 col-xxl-4 mp-0">
											<a class="link" target="_blank" href="{{ url('/dubai/'.$commu.''. $projects->project_slug)}}">{{$project_name}}</a>
										</li>
									<?php } ?>
							@endforeach
						</ul>
					</div>
				</div>
				
				
				<div class="row border-bottom-gray mpl-0 mpr-0 mpb-0">
					<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 mp-0">
						<p class="fs-40 mb-2 c-black pf fw-600 text-start map">Apartment for Sale</p>
					</div>
					<div class="col-12 col-sm-9 col-md-9 col-xl-9 col-xxl-9 mp-0">
						<ul class="list no-style row mp-0">
							@foreach($apartments as $projects)
								<?php
									$project_name = '';
									if(!empty($projects->ProjectName)){
										$project_name = $projects->ProjectName;
									}else if(!empty($projects->building)){
										$project_name = $projects->building;
									}
									$commu = (!empty($projects->BuildingName))? $projects->BuildingName : '';
									if(!empty($projects->city_id)){
										$cid = get_community_data($projects->city_id);
										$commu = (!empty($cid['name']))? $cid['name'] : '';
									}
									$commu = ($commu != '')? str_replace(' ', '-', strtolower($commu)).'/' : '';
									if(!empty($project_name)){
								?>
										<li class="col-12 col-sm-4 col-md-12 col-xl-4 col-xxl-4 mp-0">
											<a class="link" target="_blank" href="{{ url('/dubai/'.$commu.''. $projects->project_slug)}}">{{$project_name}}</a>
										</li>
									<?php } ?>
							@endforeach
						</ul>
					</div>
				</div>
				
				<div class="row border-bottom-gray mpl-0 mpr-0 mpb-0">
					<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 mp-0">
						<p class="fs-40 mb-2 c-black pf fw-600 text-start map">Apartment For Sale by Communities</p>
					</div>
					<div class="col-12 col-sm-9 col-md-9 col-xl-9 col-xxl-9 mp-0">
						<ul class="list no-style row mp-0">
							@foreach($apartments_c as $projects)
								<?php
									$project_name = '';
									if(!empty($projects->ProjectName)){
										$project_name = $projects->ProjectName;
									}else if(!empty($projects->building)){
										$project_name = $projects->building;
									}
									$commu = (!empty($projects->BuildingName))? $projects->BuildingName : '';
									if(!empty($projects->city_id)){
										$cid = get_community_data($projects->city_id);
										$commu = (!empty($cid['name']))? $cid['name'] : '';
									}
									//$commu = ($commu != '')? str_replace(' ', '-', strtolower($commu)).'/' : '';
									if(!empty($project_name)){
								?>
										<li class="col-12 col-sm-4 col-md-12 col-xl-4 col-xxl-4 mp-0">
											<a class="link" target="_blank" href="{{ url('/dubai/'.$commu.''. $projects->project_slug)}}">{{$project_name}} in {{$commu}}</a>
										</li>
									<?php } ?>
							@endforeach
						</ul>
					</div>
				</div>
				
				<div class="row border-bottom-gray mpl-0 mpr-0 mpb-0">
					<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 mp-0">
						<p class="fs-40 mb-2 c-black pf fw-600 text-start map">Villas for Sale</p>
					</div>
					<div class="col-12 col-sm-9 col-md-9 col-xl-9 col-xxl-9 mp-0">
						<ul class="list no-style row mp-0">
							@foreach($villas as $projects)
								<?php
									$project_name = '';
									if(!empty($projects->ProjectName)){
										$project_name = $projects->ProjectName;
									}else if(!empty($projects->building)){
										$project_name = $projects->building;
									}
									$commu = (!empty($projects->BuildingName))? $projects->BuildingName : '';
									if(!empty($projects->city_id)){
										$cid = get_community_data($projects->city_id);
										$commu = (!empty($cid['name']))? $cid['name'] : '';
									}
									$commu = ($commu != '')? str_replace(' ', '-', strtolower($commu)).'/' : '';
									if(!empty($project_name)){
								?>
										<li class="col-12 col-sm-4 col-md-12 col-xl-4 col-xxl-4 mp-0">
											<a class="link" target="_blank" href="{{ url('/dubai/'.$commu.''. $projects->project_slug)}}">{{$project_name}}</a>
										</li>
									<?php } ?>
							@endforeach
						</ul>
					</div>
				</div>
				
				<div class="row border-bottom-gray mpl-0 mpr-0 mpb-0">
					<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 mp-0">
						<p class="fs-40 mb-2 c-black pf fw-600 text-start map">Villas For Sale by Communities</p>
					</div>
					<div class="col-12 col-sm-9 col-md-9 col-xl-9 col-xxl-9 mp-0">
						<ul class="list no-style row mp-0">
							@foreach($villas_c as $projects)
								<?php
									$project_name = '';
									if(!empty($projects->ProjectName)){
										$project_name = $projects->ProjectName;
									}else if(!empty($projects->building)){
										$project_name = $projects->building;
									}
									$commu = (!empty($projects->BuildingName))? $projects->BuildingName : '';
									if(!empty($projects->city_id)){
										$cid = get_community_data($projects->city_id);
										$commu = (!empty($cid['name']))? $cid['name'] : '';
									}
									//$commu = ($commu != '')? str_replace(' ', '-', strtolower($commu)).'/' : '';
									if(!empty($project_name)){
								?>
										<li class="col-12 col-sm-4 col-md-12 col-xl-4 col-xxl-4 mp-0">
											<a class="link" target="_blank" href="{{ url('/dubai/'.$commu.''. $projects->project_slug)}}">{{$project_name}} in {{$commu}}</a>
										</li>
									<?php } ?>
							@endforeach
						</ul>
					</div>
				</div>
				<!---------------------------->
				<div class="row border-bottom-gray mpl-0 mpr-0 mpb-0">
					<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 mp-0">
						<p class="fs-40 mb-2 c-black pf fw-600 text-start map">Company</p>
					</div>
					<div class="col-12 col-sm-9 col-md-9 col-xl-9 col-xxl-9 mp-0">
						<ul class="list no-style row mp-0">
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mp-0"><a class="link" target="_blank" href="{{url('/')}}/about-us">About us</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mp-0"><a class="link" target="_blank" href="{{url('/')}}/agents">Agents</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mp-0"><a class="link" target="_blank" href="{{url('/')}}/contact-us">Contact us</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mp-0"><a class="link" target="_blank" href="{{url('/')}}/career">Career <label style="color: #D09125; font-family: \'Caveat\', cursive !important;"> We’re hiring</label></a></li>
						</ul>
					</div>
				</div>
				<div class="row border-bottom-gray mpl-0 mpr-0 mpb-0">
					<div class="col-12 col-sm-3 col-md-3 col-xl-3 col-xxl-3 mp-0">
						<p class="fs-40 mb-2 c-black pf fw-600 text-start map">Legal</p>
					</div>
					<div class="col-12 col-sm-9 col-md-9 col-xl-9 col-xxl-9 mp-0">
						<ul class="list no-style row mp-0">
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mp-0"><a class="link" target="_blank" href="{{url('/')}}/terms-conditions">Terms &amp; Conditions</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mp-0"><a class="link" target="_blank" href="{{url('/')}}/sitemap">Sitemap</a></li>
							<li class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 mp-0"><a class="link" target="_blank" href="{{url('/')}}/privacy-policy">Privacy Policy</a></li>
						</ul>
					</div>
				</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection