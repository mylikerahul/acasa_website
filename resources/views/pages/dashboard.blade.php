@extends("app")
@section('head_title', 'Dashboard | '.getcong('site_name') )
@section('head_url', Request::url())
@section("content")

<style>
.w-13{width: 13%;}
@media only screen and (max-width: 767px){
.w-13{width: 60%;}
.m-pr-0{padding-right: 0px !important;}
.m-pl-0{padding-left: 0px !important;}
.col-sm-8{width: 66.66%;}
.col-sm-4{width: 33.33%;}
.overlap-content{display: block; width: 100%; overflow: hidden; white-space: nowrap; text-overflow: ellipsis;}
}
</style>
<div class="bg-white w-100">
    <div class="container pl-0 pr-0">
        <div class="row">
            @include("_particles.sidebar_user")
            <div class="col-lg-9 col-md-9 min_form pt-70 m-pl-0 m-pr-0">
                <?php if(Session::has('error')){ ?>
                      <div class="alert alert-danger">
                      <?php 
						  echo Session::get('error');
						  echo Session::flash('error',Session::get('error')); 
						  ?>
                      </div>
                <?php } ?>
                <?php if(!empty(Session::has('success'))){ ?>
                          <?php 
						  $succ= Session::get('success');
						  if(!empty($succ)){
							echo '<div class="alert alert-success">'.Session::flash('success',Session::get('success')).'</div>';
						  }
						  ?>
                      
                <?php } ?>
            <div class="contact-info row">
                <div class="col-md-6 col-lg-4 m-pl-0 m-pr-0">
                    <div class="contact-info-box col-sm-10">
					<?php
					$saved_prop = 0;
					if(!empty(session('saved_property'))){
						$data=session('saved_property');
						$prod_ids=array();
						if(strpos($data, ',') !== false){
							$prod_ids=explode(',',$data);
						}else{
						   $prod_ids[]=$data; 
						}
						$saved_prop=count($prod_ids);
					}
					if(!empty(session('cart_count'))){
						$stored_prop = session('cart_count');
						//$saved_prop = $stored_prop + $saved_prop;
						$saved_prop = $saved_prop;
					}
					if(!empty(Auth::user()->id)){
						$saved_property =  \App\Models\SavedProperty::where('user_id', Auth::user()->id)->count();
						//$saved_prop = $saved_property + $saved_prop;
						$saved_prop = $saved_property;
					}
					?>
                        <a class="link" href="{{url('/')}}/favourite-property">
                            <p class="fs-36 bold text-black">{{$saved_prop}}</p>
                            <p class="fs-14 txt-gray">Saved Properties</p>
                            <p class="text-black fs-14" style="text-decoration: underline;">See more</p>
                        </a> 
                  </div>
                </div>
				
            </div>
            
            <div class="row pt-36 pb-70">
			<div class="col-12 pt-2 m-pl-0 m-pr-0">
				<div class="edit-avatar">
                          @if(Auth::user()->image_icon)          
                        <img src="{{ url('public/upload/members/'.Auth::user()->image_icon.'-b.jpg') }}" alt="" class="img-thumbnail w-13">
                        @else
                          <img src="{{ url('public/site_assets/img/agent-img3.jpg') }}" alt="" class="img-thumbnail w-13">
                        @endif
                        </div>
				<h2 class="text-start pt-2">Profile</h2>
                    <hr />
			</div>
                <div class="col-12 col-lg-9 col-md-9 col-sm-12 m-pl-0 m-pr-0">
					<div class="row">
						<div class="col-12 col-lg-4 col-md-4 col-sm-4 pl-0">
							<p class="txt-gray fs-14">Name</p>
						</div>
						<div class="col-12 col-lg-8 col-md-8 col-sm-8">
							<p class="fs-14 txt-black overlap-content">{{ (Auth::user()->name) ? Auth::user()->name : Auth::user()->full_name }}</p>
						</div>
						<div class="col-12 col-lg-4 col-md-4 col-sm-4 pl-0">
							<p class="txt-gray fs-14">Email address</p>
						</div>
						<div class="col-12 col-lg-8 col-md-8 col-sm-8">
							<p class="fs-14 txt-black overlap-content">{{ Auth::user()->email }}</p>
						</div>
						<div class="col-12 col-lg-4 col-md-4 col-sm-4 pl-0">
							<p class="txt-gray fs-14">Phone Number</p>
						</div>
						<div class="col-12 col-lg-8 col-md-8 col-sm-8">
							<p class="fs-14 txt-black overlap-content">{{ Auth::user()->phone }}</p>
						</div>
					</div>
                </div>
                
                <div class="col-12 col-lg-3 col-md-3 col-sm-12 bg-white m-pl-0 m-pr-0">
                    <p class="pt-36 {{classActiveUserMenu('profile')}}"><a href="{{ URL::to('profile') }}" style="color:#D09125;" class="link fs-14"><i class="fa fa-pencil icon"></i>&nbsp; Edit</a></p>
                    <p class="{{classActiveUserMenu('change_pass')}}"><a href="{{ URL::to('change_pass') }}" style="color:#D09125;" class="link fs-14"><i class="fa fa-external-link icon"></i>&nbsp; Change Password</a></p>
                </div>
            </div>
        </div><!-- end col -->
        </div>
    </div>
</div>
@endsection