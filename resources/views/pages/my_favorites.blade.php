@extends("app")
@section('head_title', 'My Properties | '.getcong('site_name') )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'favourite-property')
@section("content")
<style>
.pt-87{padding-top: 94px;}
.fs-35{font-size: 35px;}
</style>
<div class="bg-white w-100">
    <div class="container pl-0 pr-0">
        <div class="row">
            @include("_particles.sidebar_user")
            <div class="col-lg-9 col-md-9 min_form pt-36 pb-70 pr-0">
                <div class="row mp-20">
					<h1 class="p-0 fs-35">Favorite Properties @if(! Auth::check())<div class="text-orange pull-right fs-12" style="line-height: 47px;">To Save your Favorite Properties <a href="{{url('/login')}}">Login</a></div>@endif</h1>
					<p class="p-0">Properties you liked</p>
				</div>
				<div class="row pb-24 mp-20 mpb-10" id="load_more_data">
					<?php $i= 1; ?>
					@if(!empty($saved_property))
						@foreach($saved_property as $item)
							<?php 
							$type = $item->type;
							if($type == 'property'){
								$property = \App\Models\Properties::where('id', $item->property_id)->first();
							}
							if($type == 'project'){
								$property = \App\Models\Projects::where('id', $item->property_id)->first();
							}
							?>
							
								@if($type == 'property')
									<div class="col-xl-6 col-md-6 col-xxl-6 col-sm-12 col-xs-12 pl-0 pb-36 mpr-0">
									<?php echo property_item($property); ?>	
									</div>
								@endif
								@if($type == 'project')
									<?php echo product_item($property); ?>
								@endif
							<?php $i++; ?>
						@endforeach
					@else
						<?php $notfound = ''; $item_found = 0; ?>
						@if(!empty($temp_property))
							@foreach($temp_property as $property)	
								<div class="col-xl-6 col-md-6 col-xxl-6 col-sm-12 col-xs-12 pl-0 pb-36 mpr-0">
									<?php echo property_item($property); $item_found = 1; ?>
								</div>
							@endforeach
						@else
							<?php $notfound = '<p class="text-center">No Record Found...</p>'; ?>
						@endif
						@if(!empty($temp_project))
							@foreach($temp_project as $property)	
								<?php 
								echo product_item($property);
								$item_found = 1; 
								?>
							@endforeach
						@else
							<?php $notfound = '<p class="text-center">No Record Found...</p>'; ?>
						@endif
						<?php 
						if($item_found != 1){
							echo $notfound;
						}
						?>
					@endif
				</div>
            </div><!-- end col -->
        </div>
    </div>
</div>
@endsection