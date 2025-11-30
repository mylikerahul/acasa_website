<?php 
$current_slug = str_replace('/','',str_replace(url('/'),'', url()->current()));
$page = DB::table('webcontrol')->select('*')->where('slug', $current_slug)->first(); 
$fs_val = (!empty($_REQUEST['sort']))? $_REQUEST['sort'] : '';
if($fs_val == 'featured_project'){ $fs_val = 'Featured'; }
if($fs_val == 'id'){ $fs_val = 'Latest'; }
if($fs_val == 'completion_date'){ $fs_val = 'Completion date'; }
if($fs_val == 'price_end'){ $fs_val = 'Price High To Low'; }
if($fs_val == 'price'){ $fs_val = 'Price Low To High'; }
?>
@extends("app")
@section('head_title', 'All Properties | '.getcong('site_name') )
@section('head_image', URL::asset('public/assets/img/dubai.jpg'))
@section('head_url', Request::url())
@if(!empty($can_slug))
@section('canonical_url', config('app.url').''.$can_slug)
@endif
@section("content")
<style>
#short_by .dropdown:hover .dropdown-menu{display: block !important;box-shadow: 0px 2px 4px rgba(16, 24, 40, 0.3);}
#short_by .dropdown-menu{width: max-content;right: 0;top: 30px; z-index: 5;}
@media only screen and (max-width: 768px){
  #short_by .dropdown-menu{top: 37px;right: -46px;width: unset;}
  .pt-87 {padding-top: 45px !important;}

}
.fs-18 {text-align: left !important;}
.project-item .carousel-control-next, .carousel-control-prev{display:none !important;}
.project-item:hover .carousel-control-next, .project-item:hover .carousel-control-prev{display:block !important;}
</style>
<div class="pl-0 pr-0 white-bg m-no-bg mt-22 m-hide border-bottom-1">
    <div class="container p-0">
        <div class="row top-list-row">
            @include("_particles.search_project")
        </div>
    </div>
</div>
<div class="container-xxl pl-0 pr-0 bg-white">
    <div class="container p-0" id="search_data">
        <div class="row pt-40 mpt-40">
		<div class="col-12 col-sm-9 col-lg-9 col-md-9 col-xl-9 col-xxl-9 p-0">
            <h1 class="pl-0 m-0 h1_p pb-20">{{$page->title}}</h1>
		</div>
		<div class="col-12 col-sm-3 col-lg-3 col-md-3 col-xl-3 col-xxl-3 p-0">
		<ul class="list-inline m-0 pull-right m-hide pt-12" id="short_by">
			<li class="list-inline-item dropdown pr-0">
			<div class="togg p-0">
				<div class="sort_by">
					<span>Sort by {{($fs_val !='')? ':'.$fs_val : ''}}</span> <svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.5 12L6.5 9H4.25V0H2.75V9H0.5L3.5 12ZM7.25 3H14V4.5H7.25V3ZM7.25 6H12.5V7.5H7.25V6ZM7.25 0H15.5V1.5H7.25V0ZM7.25 9H11V10.5H7.25V9Z" fill="#757575"/></svg>
				</div>
			</div>
            <ul class="dropdown-menu p-10 top-list fw-400 border-0 pt-0 pb-0">
                <?php $form_pro = (!empty($_REQUEST['for_prop']))? $_REQUEST['for_prop'] :''; ?>
				<li class="border-bottom"><a class="link c-black" href="?sort=featured_project">Featured</a></li>
        		<li class="border-bottom"><a class="link c-black" href="?sort=id">Latest</a></li>
        		<li class="border-bottom"><a class="link c-black" href="?sort=price_end">Price High To Low</a></li>
        		<li class="border-bottom"><a class="link c-black" href="?sort=price">Price Low To High</a></li>
				<li class="border-bottom"><a class="link c-black" href="?sort=completion_date">Completion date</a></li>
			</ul>
        </li>
			</ul>
		</div>

           <!-- <h2 class="pr-0 pl-0 pb-12 lh-28 fs-18 fw-400 c-light">{{$page->heading}}</h2>-->
				<?php echo $page->descriptions; ?>
				<?php echo $page->descriptions_other; ?>
        </div>
		<div id="proj_loader" class="text-center col-12 p-0" style="display:none"><i class="fa fa-spinner fa-spin"></i></div>
        <div class="section5-sp pl-0 pr-0">
    	<div class="row pb-70" id="load_more_projects">
		@if(!$projects->isEmpty())
			@php
			$disp = [];
			$pi = 1;
			@endphp

			@foreach($projects as $item)
				@php
					$position = ($pi - 1) % 3;

					if ($position === 0) {
						$pclass = 'pl-0 pr-12 m-pl-0 m-pr-0'; // 1st in row
					} elseif ($position === 1) {
						$pclass = 'pl-12 pr-12 m-pl-0 m-pr-0'; // 2nd in row
					} else {
						$pclass = 'pl-12 pr-0 m-pl-0 m-pr-0'; // 3rd in row
					}

					echo product_item($item, 4, $pclass);
					$disp[] = $item->id;
					$pi++;
				@endphp
			@endforeach
		@endif

    	</div>
		<!-- begin:pagination -->
            @include('_particles.pagination', ['paginator' => $projects])             
		<!-- end:pagination -->
        </div>
    </div>
	@include("_particles.faq")
</div>

@endsection
@push('scripts')
<script type="text/javascript">
    jQuery(document).ready(function() {
		jQuery('#filter').on('click', function(){
			jQuery('#search_nav').trigger('click');
		});
    });
</script>
@endpush