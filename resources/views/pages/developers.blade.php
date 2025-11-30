@extends("app")
@section('head_title', 'Developers | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'developers')
@section("content")
<div class="container-xxl pl-0 pr-0 pt-40 white-bg mpt-0">
<div class="container p-0">
    <div class="title-box clearfix pt-20 text-center">
      <h1 class="t-heading mpb-20">Project Developers</h1>
	  <div class="col-12 col-md-12 col-lg-7 text-start mx-auto mpb-40">
		<p>Our Developers are amongst the topmost and most genuine players within the industry. Each one of them presents unique spaces, that combine the elements of modern design and exceptional engineering to match the discerning needs of modern-age city dwellers. Presenting, a whole portfolio of luxury properties across prestigious communities to elevate your living experience.</p>
	  </div>
    </div>
    <div class="row pb-70">
    @foreach($developers as $i => $agent) 
        <?php $agent_slug = url('/').'/developers/'.$agent->seo_slug; ?>
        <div class="col-12 col-sm-12 col-md-6 col-xl-6 col-xxl-6 pb-15 pt-15 mpb-20 mp-0 {{($i%2 == 0)? 'pr-15 pl-0' :'pr-0 pl-15' }}">
            <div class="row pb-15 pt-15 dev_item">
					<div class="col-12 col-sm-4 col-md-4 col-xl-4 col-xxl-4 p-0">
					    <a href="{{$agent_slug}}" class="center-block">
    					    @if($agent->image)
    						<div class="crop dev_img" style="background-image:url('{{ URL::asset('public/upload/developers/'.$agent->image.'.webp') }}')"></div>
    						@else
    						<div class="crop dev_img" style="background-image:url('{{ URL::asset('public/site_assets/img/agent_default.webp') }}')"></div>
    						@endif
					    </a>
					</div>
					<div class="col-12 col-sm-8 col-md-8 col-xl-8 col-xxl-8 p-0">
					<?php
					$agent_name = $agent->name;
					$an_len = strlen($agent_name);
					if($an_len > 28){
						$agent_name = $agent_name.'..';
					}
					?>
					<a href="{{$agent_slug}}" class="link dev_name fs-20">{{$agent_name}}</a>
					<div class="dev_props">{{num_property_bydeveloperid($agent->id)}} Properties | {{num_project_bydeveloperid($agent->id)}} Project</div>
					<div class="dev_desc">
						<?php if(!empty($agent->informations)){ echo substr(strip_tags($agent->informations), 0,80); } ?>..
					</div>
					<div class="pb-24">
						<a class="text-orange fs-14" href="{{$agent_slug}}">Know More</a>
					</div>
					<div class="clearfix"></div>
					<a class="btn btn-outline" href="{{$agent_slug}}">View Properties</a>
					</div>
            </div>    
        </div>
    @endforeach 
    </div>
</div>
</div>
@endsection