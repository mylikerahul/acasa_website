@extends("app")
@section('canonical_url', config('app.url').'locations')
@section('head_title', 'All Locations | '.getcong('site_name') )
@section('head_url', Request::url())
@section("content")
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<style>
.pt-87 {padding-top: 69px;}
h1.heading{font-family: 'Playfair Display';letter-spacing: -0.02em;font-style: normal;font-weight: 700;font-size: 35px;line-height: 48px;color: #161616;margin-bottom:9px;display:block;}
.b_title_1{font-weight: 500;font-size: 16px;line-height: 24px;color: #585858;padding-top: 4px;}
.br_title_1 strong{font-family: 'Inter';font-style: normal;font-weight: 500;font-size: 24px;line-height: 32px;color: #141414;margin-bottom:9px;display:block;}
.br_title_1 p{font-family: 'Inter';font-style: normal;font-weight: 400;font-size: 18px;line-height: 28px;letter-spacing: -0.02em;color: #545454;margin-bottom:9px;display:block;}
.card-border{background: #FFFFFF;border: 1px solid #CCCCCC;border-radius: 0px 0px 4px 4px;border-top: 0px solid !important;}
.pr-28{padding-right:28px;}
.card-border strong{font-family: 'Inter';font-style: normal;color: #151515;font-weight: 600;font-size: 22px;line-height: 32px;}
.card-border p{font-family: 'Inter';font-style: normal;font-weight: 500;font-size: 16px;line-height: 24px;color: #585858;}
.p-16{padding:16px;}
.pt-64{padding-top:64px;}
.dh{min-height:290px;}
@media (min-width: 768px) and (max-width: 991.98px) {
.br_tt{margin: 0px 0px 0px 0px;}
.tab-col-1{padding-right: 14px !important;}
.tab-col-2{padding-left: 14px !important;padding-right: 0;}
}
@media (max-width:576px){
	.mh{min-height:141px; border-radius:4px;}
	.mpt-20{padding-top:20px !important;}
	.col-12 img.mh{min-height:280px !important;}
	.card-border{border:0;}
	.mpb-6{padding-bottom:6px !important;}
	.mpt-6{padding-top:6px !important;}
}
@media only screen and (max-width: 768px){
	#h1-header, .heading{min-height: auto;}
}
</style>
<div class="container-xx pl-0 pr-0 mt-24 head br_tt bg-white border-top">
    <?php  
	  $slug = str_replace(url('/'),"",collect(request()->segments())->last());
	  $c_slug = ($slug == '')? 'home-india' : str_replace('/', '',$slug);
	  $mod_res = DB::table('webcontrol')->select('*')->where('slug', $c_slug)->first();
    ?>
    <?php /* if(!empty($mod_res->imageurl)){ ?>
	<img src="<?php echo URL::asset('public/upload/website/'.$mod_res->imageurl.'.jpg'); ?>" class="img-responsive">
    <?php } */ ?>
    <div class="container p-0 m-w-100">
        <div class="row mpt-20 mpb-20 mpl-0 mpr-0 pt-40 mpt-43 all_p_left">
			<div class="col-lg-7 col-md-12 br_title_1 p-0">
            <h1 class="p-0 heading">Locations In Dubai</h1>
            @if(!empty($mod_res->descriptions))
			    <?php echo $mod_res->descriptions; ?>
			@endif
			</div>
		</div>
        <div class="section5-sp pl-0 pr-0 head bg-white pt-64 mpt-20">
            <div class="row pb-70">
        	<?php 
        	$i= 1; 
        	if(!empty($locations)){
        	?> 
              @foreach($locations as  $location)
			  <?php
			  
			  if($i == 1){
				  $mc = 'col-12';
			  }else{
				  $mc = 'col-12';
			  }
				if($i % 3 == 0){
					$cl = 'pb-32 pl-0 pt-16 pr-0';
				}else{
					$cl = 'pb-32 pl-0 pt-16 pr-28';
				}
				if($i % 2 == 0){
					$tab_col = 'tab-col-2';
				}else{
					$tab_col = 'tab-col-1';
				}
			  ?>
              <div class="col-xl-4 col-md-6 col-xxl-4 col-sm-12 col-xs-12 {{$mc}} mpb-6 mpt-6 mpl-0 mpr-0 {{$cl}} {{$tab_col}}">
			  <div class="b_title br_title s-title">
                <?php 
                    $loca = explode(',',$location->name);
                    $locat = $loca[0];
                    $loca_name = (!empty($location->name))? str_replace(' ', '-', strtolower($location->name)) : '';
                    if(!empty($location->seo_slug)){
                        $loca_name = $location->seo_slug;    
                    }
					$comm = get_community_id($location->id);
					$community_id = $comm->community_id;
					$property_count = \App\Models\Properties::where(['status'=> 1, 'city_id'=> $community_id])->count();
					$project_count = \App\Models\Projects::where(['status'=> 1, 'city_id'=> $community_id])->count();
					$subcomm_count = count_community_by_community_id($community_id);
					
                ?>
                <a class="link" href="{{ url('/')}}/dubai/{{$loca_name}}/">
						<?php 
						$loca_img = URL::asset('/public/upload/default.webp');
						if(!empty($location->img)){
							$lt_path = public_path().'/upload/locations/thumbnail/'.$location->img;
							$lm_path = public_path().'/upload/locations/'.$location->img;
							
							if(file_exists($lt_path)){
								$loca_img = URL::asset('/public/upload/locations/thumbnail/').'/'.$location->img;
							}elseif(file_exists($lm_path)){
								$loca_img = URL::asset('/public/upload/locations/').'/'.$location->img;
							}
						}
						?>
                    <img class="img-responsive dh mh" src="{{$loca_img}}"  alt="{{ $locat }}">
                   
                    <div class="col-12 p-16 card-border">
        		        <strong>{{ $locat }}</strong>
						<!--<p class="b_title_1">{{$property_count}} Properties • {{$project_count}} Project • {{$subcomm_count}} Sub commodities</p>-->
                    </div>
                </a>
				</div>
              </div>
              <?php $i++; ?>
            @endforeach
            <?php 
        	}else{
        		echo '<p class="text-center">No Record Found...</p>';
        	}
        	?>
            </div>
        </div>
    </div>
</div>
@endsection



