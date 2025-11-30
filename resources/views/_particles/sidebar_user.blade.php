<style>
.member-card{padding-left: 40px;padding-right: 40px;}
.member-card ul{margin:0;padding:0;}
.member-card ul li{list-style:none; border-bottom:1px solid #000;line-height: 40px;}
.member-card ul li a{text-decoration:none;color:#666666;}
.member-card ul li.active a, .member-card ul li:hover a, .member-card ul li a:hover{color:#000;}
.contact-info-box{background: #F5F5F5;border-radius: 14px;padding-left: 40px; padding-bottom:15px;}
.contact-info-box p{margin-bottom: .4rem;}
.txt-gray{color:#161616;}
.form-block{width:100%; margin-bottom:15px; font-size:14px;}
.txt-black{color: #000;}
.form-block label{color: #161616; width:24%;}
.form-block input{padding: 4px 10px;width: 73%;}
</style>
<div class="col-lg-3 col-md-3 sidebar-left pt-70 pb-20" style="background:#F5F5F5;">
      <div class="widget member-card">
       <?php /*
	   <div class="member-card-header">
          <a href="#" class="member-card-avatar">
            @if(Auth::user()->image_icon)          

            <img src="{{ URL::asset('upload/members/'.Auth::user()->image_icon.'-s.jpg') }}" alt="">

            @else
              <img src="{{ URL::asset('site_assets/img/agent-img3.jpg') }}" alt="">
            @endif
            

          </a>
          <h3>{{ Auth::user()->name }}</h3>
          <p><i class="fa fa-envelope icon"></i>{{ Auth::user()->email }}</p>
        </div> */ ?>
        <div class="member-card-content">
          <ul>
            <li style="@if(! Auth::check()) display: none; @endif" class="{{classActiveUserMenu('dashboard')}}"><a href="{{ URL::to('dashboard') }}"><!--<i class="fa fa-dashboard icon"></i>-->Dashboard</a></li>            
            @if(!empty($saved_property))
			<li class="{{classActiveUserMenu('favourite-property')}}"><a><!--<i class="fa fa-home icon"></i>-->Liked Property</a></li>
            @else
			<li class="{{classActiveUserMenu('favourite-property')}}"><a href="{{ URL::to('favourite-property') }}"><!--<i class="fa fa-home icon"></i>-->Liked Property</a></li>
			@endif
			<?php /*
            <li class="{{classActiveUserMenu('inquiries')}}"><a href="{{ URL::to('inquiries') }}"><!--<i class="fa fa-envelope icon"></i>-->Inquiries</a></li>
            <li class="{{classActiveUserMenu('my_properties')}}"><a href="{{ URL::to('my_properties') }}"><!--<i class="fa fa-home icon"></i>-->Properties Pending</a></li>
            */ ?>
            <!--<li class="{{classActiveUserMenu('profile')}}"><a href="{{ URL::to('profile') }}"><i class="fa fa-user icon"></i>Profile</a></li>
            <li class="{{classActiveUserMenu('change_pass')}}"><a href="{{ URL::to('change_pass') }}"><i class="fa fa-lock icon"></i>Change Password</a></li>-->
            <li style="@if(! Auth::check()) display: none; @endif"><a style="cursor:pointer;" data-bs-toggle="modal" data-bs-target="#confirm_logout"><!--<i class="fa fa-sign-out icon"></i>-->Log out</a></li>
          </ul>
        </div>
      </div>
    </div>
	
<!-- Modal -->
<div class="modal fade" id="confirm_logout" role="dialog">
    <div class="modal-dialog" id="download_dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
              <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
              <div class="modal-title" style="text-transform: unset;">Confirm Logout</div>
            </div>
			<div class="modal-body">
				<div class="row p-0">
					<div class="col-10">
						<h4>
							<svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M32 18C32 25.732 25.732 32 18 32C10.268 32 4 25.732 4 18C4 10.268 10.268 4 18 4C25.732 4 32 10.268 32 18Z" fill="#EEEEEE" stroke="#CBCBCB" stroke-width="2"/>
							<path d="M18 20.625C18.615 20.625 19.125 20.115 19.125 19.5V12C19.125 11.385 18.615 10.875 18 10.875C17.385 10.875 16.875 11.385 16.875 12V19.5C16.875 20.115 17.385 20.625 18 20.625Z" fill="#141414"/>
							<path d="M19.38 23.4298C19.305 23.2498 19.2 23.0848 19.065 22.9348C18.915 22.7998 18.75 22.6948 18.57 22.6198C18.21 22.4698 17.79 22.4698 17.43 22.6198C17.25 22.6948 17.085 22.7998 16.935 22.9348C16.8 23.0848 16.695 23.2498 16.62 23.4298C16.545 23.6098 16.5 23.8048 16.5 23.9998C16.5 24.1948 16.545 24.3898 16.62 24.5698C16.695 24.7648 16.8 24.9148 16.935 25.0648C17.085 25.1998 17.25 25.3048 17.43 25.3798C17.61 25.4548 17.805 25.4998 18 25.4998C18.195 25.4998 18.39 25.4548 18.57 25.3798C18.75 25.3048 18.915 25.1998 19.065 25.0648C19.2 24.9148 19.305 24.7648 19.38 24.5698C19.455 24.3898 19.5 24.1948 19.5 23.9998C19.5 23.8048 19.455 23.6098 19.38 23.4298Z" fill="#141414"/>
							</svg> Are you sure you want to log out?
						</h4>
					</div>
				</div>
			</div>
			<div class="modal-footer border-0">
				<button type="button" class="btn btn-outline" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
				<a href="{{ URL::to('logout') }}" class="btn bg-black text-white pull-right pt-8 pb-8">Yes, log out</a>
			</div>
        </div>
    </div>
</div>
<!-- end Modal -->