<style>
.pl-16{padding-left: 16px !important;}
.pr-0{padding-right: 0px !important;}
</style>
<nav class="navbar navbar-default navbar-fixed-top">
	<div class="w-100">
		<!-- Brand and toggle get grouped for better mobile display -->
		<div class="navbar-header">
			<button type="button" class="navbar-toggle visible-xs visible-sm collapsed pull-left" id="showLeftPush">
				<i class="md md-menu"></i>
			</button>
			
			<a class="navbar-brand" href="{{ URL::to('admin/dashboard') }}">
			<img src="{{ URL::asset('public/admin_assets/image/logo_black.png') }}" height="16" />
			</a>
			<button type="button" class="navbar-toggle pull-right" id="showRightPush">
				<i class="md md-more-vert"></i>
			</button>
		</div>
		<ul class="nav navbar-nav pl-16 pr-0">
		    @if(has_permission('property'))
			<li class="dropdown yamm-fullwidth {{classActivePath('properties')}}"><a href="{{ URL::to('admin/properties') }}">Properties</a></li>
			@endif
			@if(has_permission('project'))
			<li class="dropdown yamm-fullwidth {{classActivePath('projects')}}"><a href="{{ URL::to('admin/projects') }}">Projects</a></li>
			@endif
			@if(has_permission('enquiry'))
			<li class="dropdown yamm-fullwidth {{classActivePath('inquiries')}}"><a href="{{ URL::to('admin/inquiries') }}">Inquiries</a></li>
			<li class="dropdown yamm-fullwidth {{classActivePath('contacts')}}"><a href="{{ URL::to('admin/contacts') }}">Contacts</a></li>
            @endif
			@if(has_permission('activity'))
            <!--<li class="dropdown yamm-fullwidth"><a href="#">Activities</a></li> -->
            @endif
			@if(has_permission('transaction'))
            <li class="dropdown yamm-fullwidth {{classActivePath('deals')}}">
                <a href="{{ URL::to('admin/deals') }}">Deals </a>
            </li>
            @endif
			@if(has_permission('content'))
            <li class="dropdown yamm-fullwidth {{classActivePath('blog')}}">
                <a class="dropdown-toggle js-activated" href="{{ URL::to('admin/blog') }}">Contents </a>
                <ul class="dropdown-menu yamm-dropdown-menu">
                    <li><a href="{{ URL::to('admin/category') }}">Blog Category</a></li>
                    <!--<li><a href="{{ URL::to('admin/contents/areas') }}">Areas</a></li>-->
                    <li><a href="{{ URL::to('admin/contents/category') }}">Lifestyle</a></li>
					<!--<li><a href="{{ URL::to('admin/leads') }}">Leads</a></li>-->
					<li><a href="{{ URL::to('admin/jobs') }}">Jobs</a></li>
                </ul>
            </li>
            @endif
			@if(has_permission('reporting'))
            <!--<li class="dropdown yamm-fullwidth"><a href="#">Reporting</a></li>-->
            @endif
			@if(has_permission('location'))
            <li class="{{classActivePath('community')}} dropdown yamm-fullwidth">
					    <a style="cursor: pointer;" class="dropdown-toggle js-activated disabled">
							Location 
                        </a>
                        <ul class="dropdown-menu yamm-dropdown-menu">
                            <li><a href="{{ URL::to('admin/community') }}">Community</a></li>
                            <li><a href="{{ URL::to('admin/sub_community') }}">Sub Community</a></li>
                            <li><a href="{{ URL::to('admin/add_city') }}">City/District</a></li>
                            
                        </ul>
                    </li>
            @endif
			@if(has_permission('user'))
            <li class="dropdown yamm-fullwidth {{classActivePath('users')}}">
                <a href="{{ URL::to('admin/users') }}" class="dropdown-toggle js-activated">Users </a>
                <ul class="dropdown-menu yamm-dropdown-menu">
                            <li><a href="{{ URL::to('admin/agents') }}">Agents</a></li>
                            <!--<li><a href="{{ URL::to('admin/inddeveloper') }}">Indian Developers</a></li>-->
                            <li><a href="{{ URL::to('admin/intdeveloper') }}">Developers</a></li>
                            <li><a href="{{ URL::to('admin/subscriber') }}">Subscribers</a></li>
                </ul>
            </li> 
            @endif
            <!--<li class="dropdown yamm-fullwidth {{classActivePath('testimonials')}}"><a href="{{ URL::to('admin/testimonials') }}">Testimonials</a></li>-->
            <!--<li class="dropdown yamm-fullwidth {{classActivePath('emailer')}}"><a href="{{ URL::to('admin/emailer') }}">Email Manager</a></li>-->
			<!--
			@if(has_permission('control'))
            <li class="dropdown yamm-fullwidth {{classActivePath('transaction')}}"><a href="{{ URL::to('admin/website') }}">Control</a></li>
            @endif
			-->
			<!--
            <li class="">
                <select name="laguage" id="change_lang" class="form-control" style="width: 49px !important;padding: 0 !important;font-size: 11px;height: 22px;margin-top: 18px;">
                    <?php $s_country = (!empty($_COOKIE['country']))? $_COOKIE['country'] : 250; ?>
                    @foreach(\App\Models\Country::where('status' , '1')->orderBy('id', 'ASC')->get() as $lag)
                    <option value="{{$lag->id}}" {{($s_country == $lag->id)?'selected':'' }}>({{$lag->code}}) -{{$lag->name}}</option>
                    @endforeach
                </select>
            </li>
            -->
		</ul>
		<div class="hidden-xs pull-right" style="line-height: 22px;padding: 8px 0 0 0;">
		<!--<div class="notification" style="float: left;padding: 8px 28px 0px 8px; position: relative;">
		<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M11.4417 17.5001C11.2952 17.7526 11.0849 17.9623 10.8319 18.108C10.5788 18.2538 10.292 18.3305 10 18.3305C9.70802 18.3305 9.42116 18.2538 9.16814 18.108C8.91513 17.9623 8.70484 17.7526 8.55833 17.5001M15 6.66675C15 5.34067 14.4732 4.0689 13.5355 3.13121C12.5979 2.19353 11.3261 1.66675 10 1.66675C8.67392 1.66675 7.40215 2.19353 6.46447 3.13121C5.52678 4.0689 5 5.34067 5 6.66675C5 12.5001 2.5 14.1667 2.5 14.1667H17.5C17.5 14.1667 15 12.5001 15 6.66675Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
<span class="note_count" style="font-weight: 400;color: #FCFCFD;font-size: 11px;line-height: 14px;position: absolute;width: 14px;background: #D92D20;border-radius: 100px;height: 14px;left: 15px;top: 1px;padding: 1px 1px;text-align: center;">3</span>
		</div>-->
           <a href="#" class="user" id="showUserPush">
				@if(Auth::user()->image_icon)
					<img src="{{ URL::asset('public/upload/members/'.Auth::user()->image_icon.'-s.jpg') }}" width="28" height="28" alt="PICK" class="img-circle">
					@else
					<img src="{{ URL::asset('public/admin_assets/images/guy.jpg') }}" width="28" height="28" alt="PICK" class="img-circle" />
				@endif
				<span class="mask_icon" style="padding-left:10px;">
				<svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" clip-rule="evenodd" d="M0 0.999928C0 0.447683 0.447683 0 0.999928 0H15.0001C15.5523 0 16 0.447683 16 0.999928C16 1.55217 15.5523 1.99986 15.0001 1.99986H0.999928C0.447683 1.99986 0 1.55217 0 0.999928ZM0 10.9992C0 10.447 0.447683 9.99928 0.999928 9.99928H15.0001C15.5523 9.99928 16 10.447 16 10.9992C16 11.5515 15.5523 11.9991 15.0001 11.9991H0.999928C0.447683 11.9991 0 11.5515 0 10.9992ZM0.999928 4.99964C0.447683 4.99964 0 5.44733 0 5.99957C0 6.55182 0.447683 6.9995 0.999928 6.9995H15.0001C15.5523 6.9995 16 6.55182 16 5.99957C16 5.44733 15.5523 4.99964 15.0001 4.99964H0.999928Z" fill="#475467"/></svg>
				</span>
			</a>
		</div>
	</div>
</nav>
  <!-- Sidebar Right -->
  <div class="sidebar right-side" id="sidebar-right">
	<!-- Wrapper Reqired by Nicescroll -->
	<div class="nicescroll">
		<div class="wrapper">
			<div class="block-primary">
				<div class="media">
					<div class="media-left media-middle">
						<a href="#">
							 @if(Auth::user()->image_icon)
                                 
									<img src="{{ URL::asset('public/upload/members/'.Auth::user()->image_icon.'-s.jpg') }}" width="60" alt="PICK" class="img-circle border-white">
							
							@else
								
							<img src="{{ URL::asset('public/admin_assets/images/guy.jpg') }}" alt="PICK" class="img-circle border-white" width="60"/>
							
							@endif
						</a>
					</div>
					<div class="media-body media-middle">
						<a href="{{ URL::to('admin/profile') }}" class="h4">{{ Auth::user()->name }}</a>
						<a href="{{ URL::to('admin/logout') }}" class="logout pull-right"><i class="md md-exit-to-app"></i></a>
					</div>
				</div>
			</div>
			<ul class="nav nav-sidebar" id="sidebar-menu">
				<li><a href="{{ URL::to('admin/profile') }}"><i class="md md-person-outline"></i> Account</a></li>				 
				
				@if(Auth::user()->usertype=='Admin')
				
				<li><a href="{{ URL::to('admin/settings') }}"><i class="md md-settings"></i> Settings</a></li>
				<li><a href="{{ URL::to('admin/role_permission') }}"><i class="md md-settings-input-component"></i> Role Permission</a></li>
				
				@endif
				
				<li><a href="{{ URL::to('admin/logout') }}"><i class="md md-exit-to-app"></i> Logout</a></li>
			</ul>
		</div>
	</div>
</div>
  <!-- // Sidebar -->