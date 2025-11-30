@extends("app")
@section('head_title', 'Agents | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'agents')
@section("content")

<!-- <div class="container-xxl pl-0 pr-0">
    <nav aria-label="breadcrumb" id="breadcrumb-part">
	  <ol class="breadcrumb">
	    <li class="breadcrumb-item"><a href="{{url('/')}}">Home</a></li>
	    <li class="breadcrumb-item active">Agent</li>
	  </ol>
	</nav>
</div> -->
<div class="container pl-0 pr-0 pt-70 mpt-40">
    <div class="main mpl-0 mpr-0">
      <h1 class="heading text-center mtext-start fs-48">{{(!empty($page->heading))? $page->heading : ''}}</h1>
      <?php echo (!empty($page->descriptions))? $page->descriptions : ''; ?>
    </div>
    <center class="mp-0 pb-70">
	    <div class="btn-group btn-group-m mw-full">
	        <!--<button class="btn black-btn mw-full" id="" data-toggle="modal" data-target="#request_info_inquire_now">Open positions</button>-->
	        <a href="{{url('/about-us')}}" class="btn blank-btn ml-15 mml-0 mw-full mmt-15">About us</a>
        </div>
    </center>
    <div class="row pb-70 mpt-40">
    @foreach($agents as $i => $agent) 
        <?php $agent_slug = url('/').'/user/'.$agent->email; ?>
        <div class="col-12 col-sm-6 col-md-4 col-xl-4 col-xxl-3 pb-15 pt-15 mp-10">
            <div class="row light-bg pb-15 pt-15 mpt-0">
				<div class="col-12 mpl-0 pt-15 mpt-0">
				    <center>
					<a href="{{$agent_slug}}" class="center-block">
					    @if($agent->image_icon)
						<img class="img-responsive img-circle icon-circle" style="width:80px" src="{{ URL::asset('public/upload/members/'.$agent->image_icon.'-b.jpg') }}" alt="{{$agent->full_name}}" />
						@else
						<img class="img-responsive img-circle icon-circle" style="width:80px" src="{{ URL::asset('public/site_assets/img/agent_default.webp') }}" alt="{{$agent->full_name}}">
						@endif
					</a>
				    <div class="mm-0 pt-2"><a href="{{$agent_slug}}" class="text-black fs-18 link">{{$agent->full_name}}</a></div>
				    <!--<span class="text-orange m-hide">Listing Agent</span>-->
					<p><span class="text-orange mp-0">@if(!empty($agent->salutation)){{$agent->salutation}}@endif</span></p>
					<p class="fs-14"><?php if(!empty($agent->about)){ echo substr($agent->about, 0, 80); } ?>Sales Director</p>
					<p>
					@if(!empty($agent->email))    
					    <a style="text-transform: lowercase;" class="text-black link pl-2" href="mailto:{{$agent->email}}"><i class="fa fa-envelope text-gray"> </i></a>
					@endif    
					@if(!empty($agent->mobile_phone))
					<a href="tel:{{$agent->mobile_phone}}" class="text-black link pl-2"><i class="fa fa-phone text-gray"></i></a>
					@endif
					<!--<a href="#" class="text-black link pl-2"><i class="fa fa-twitter text-gray"></i></a>
					<a href="#" class="text-black link pl-2"><i class="fa fa-linkedin text-gray"></i></a>-->
					</p>
					
					</center>
				</div>
            </div>    
        </div>
    @endforeach 
    </div>
</div>
@endsection