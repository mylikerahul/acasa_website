<!-- Sidebar Left -->
  <div class="sidebar left-side" id="sidebar-left">
	 <div class="sidebar-user">
		<div class="media sidebar-padding">
			<div class="media-left media-middle">
				@if(Auth::user()->image_icon)
					<img src="{{ URL::asset('public/upload/members/'.Auth::user()->image_icon.'-s.jpg') }}" width="60" alt="person" class="img-circle">
				@else
					<img src="{{ URL::asset('public/admin_assets/images/guy.jpg') }}" alt="person" class="img-circle" width="60"/>
				@endif
			</div>
			<div class="media-body media-middle">
				<a href="{{ URL::to('admin/profile') }}" class="h4 margin-none">{{ Auth::user()->name }}</a>
				<ul class="list-unstyled list-inline margin-none">
					<li><a href="{{ URL::to('admin/profile') }}"><i class="md-person-outline"></i></a></li>
					@if(Auth::User()->usertype=="Admin")
					<li><a href="{{ URL::to('admin/settings') }}"><i class="md-settings"></i></a></li>
					@endif
					<li><a href="{{ URL::to('admin/logout') }}"><i class="md-exit-to-app"></i></a></li>
				</ul>
			</div>
		</div>
	</div>
	<!-- Wrapper Reqired by Nicescroll (start scroll from here) -->
	<div class="nicescroll">
		<div class="wrapper" style="margin-bottom:90px">
			<ul class="nav nav-sidebar sidebar-nav" id="sidebar-menu">
               
               @if(Auth::user()->usertype=='Admin')
               
               		<li class="{{classActivePath('dashboard')}}"><a href="{{ URL::to('admin/dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>

               		<li class="{{classActivePath('types')}}"><a href="{{ URL::to('admin/types') }}"><i class="fa fa-tags"></i>Property Types</a></li>
                
<li class="{{classActivePath('properties')}}">
<a class="accordion-toggle collapsed toggle-switch" data-toggle="collapse" href="#project_list">
<span class="sidebar-icon"><i class="fa fa-map-marker"></i></span>
<span class="sidebar-title">Projects</span>
<span class="dropdown-arrow"><b class="caret"></b></span>
</a>
<ul id="project_list" class="panel-collapse collapse panel-switch" role="menu">
<li class="{{classActivePath('properties')}}">
	<a href="{{ URL::to('admin/properties') }}">Indian</a></li>
<li class="{{classActivePath('international_properties')}}"><a href="{{ URL::to('admin/international_properties') }}">International</a></li>

<li class="{{classActivePath('international_properties')}}"><a href="{{ URL::to('admin/international_properties') }}">Other Projects</a></li>
</ul>
</li>


<li class="{{classActivePath('properties')}}">
<a class="accordion-toggle collapsed toggle-switch" data-toggle="collapse" href="#property_list">
<span class="sidebar-icon"><i class="fa fa-map-marker"></i></span>
<span class="sidebar-title">Properties</span>
<span class="dropdown-arrow"><b class="caret"></b></span>
</a>
<ul id="property_list" class="panel-collapse collapse panel-switch" role="menu">
<li class="{{classActivePath('create-property')}}"><a href="{{ URL::to('create-property') }}">Add property</a></li>
<li class="{{classActivePath('properties')}}"><a href="{{ URL::to('admin/properties') }}">Properties</a></li>

<li class="{{classActivePath('international_properties')}}"><a href="{{ URL::to('admin/international_properties') }}">Other Projects</a></li>
<li class="{{classActivePath('contact_us_list')}}"><a href="{{ URL::to('admin/contact_us_list') }}">Contact us</a></li>
</ul>
</li>


<li class="{{classActivePath('properties')}}">
<a class="accordion-toggle collapsed toggle-switch" data-toggle="collapse" href="#location">
<span class="sidebar-icon"><i class="fa fa-map-marker"></i></span>
<span class="sidebar-title">Location</span>
<span class="dropdown-arrow"><b class="caret"></b></span>
</a>
<ul id="location" class="panel-collapse collapse panel-switch" role="menu">
 <li class="{{classActivePath('add_city')}}"><a href="{{ URL::to('admin/add_city') }}">City</a></li> 
 <li class="{{classActivePath('community')}}"><a href="{{ URL::to('admin/community') }}">Community</a></li> 
 <li class="{{classActivePath('sub_community')}}"><a href="{{ URL::to('admin/sub_community') }}">Sub Community</a></li> 
 <li class="{{classActivePath('location')}}"><a href="{{ URL::to('admin/location') }}">Location</a></li>
</ul>
</li>





<li class="{{classActivePath('properties')}}">
<a class="accordion-toggle collapsed toggle-switch" data-toggle="collapse" href="#blogs">
<span class="sidebar-icon"><i class="fa fa-tags"></i></span>
<span class="sidebar-title">Blogs</span>
<span class="dropdown-arrow"><b class="caret"></b></span>
</a>
<ul id="blogs" class="panel-collapse collapse panel-switch" role="menu">
<li class="{{classActivePath('category')}}"><a href="{{ URL::to('admin/category') }}">Blog Category</a></li> 
<li class="{{classActivePath('blog')}}"><a href="{{ URL::to('admin/blog') }}">Blog</a></li>
 <li class="{{classActivePath('blog')}}"><a href="{{ URL::to('admin/blog') }}">Investments</a></li> 
 <li class="{{classActivePath('blog')}}"><a href="{{ URL::to('admin/blog') }}">Lifestyle</a></li> 
</ul>
</li>



<li class="{{classActivePath('properties')}}">
<a class="accordion-toggle collapsed toggle-switch" data-toggle="collapse" href="#Inquiries">
<span class="sidebar-icon"><i class="fa fa-send"></i></span>
<span class="sidebar-title">Inquiries</span>
<span class="dropdown-arrow"><b class="caret"></b></span>
</a>
<ul id="Inquiries" class="panel-collapse collapse panel-switch" role="menu">
<li class="{{classActivePath('inquiries')}}"><a href="{{ URL::to('admin/inquiries') }}">India</a></li> 
<li class="{{classActivePath('inquiries')}}"><a href="{{ URL::to('admin/inquiries') }}">International</a></li> 
				
</ul>
</li>

<li class="{{classActivePath('inddeveloper')}}">
<a class="accordion-toggle collapsed toggle-switch" data-toggle="collapse" href="#Developer">
<span class="sidebar-icon"><i class="fa fa-list"></i></span>
<span class="sidebar-title">Developer</span>
<span class="dropdown-arrow"><b class="caret"></b></span>
</a>
<ul id="Developer" class="panel-collapse collapse panel-switch" role="menu">
<li class="{{classActivePath('inddeveloper')}}"><a href="{{ URL::to('admin/inddeveloper') }}">India</a></li> 
<li class="{{classActivePath('admin/intdeveloper')}}"><a href="{{ URL::to('admin/intdeveloper') }}">International</a></li> 
				
</ul>
</li>

				
<li class="{{classActivePath('leads')}}"><a href="{{ URL::to('admin/leads') }}"><i class="md md-settings"></i> Lead Management</a></li>		

	                

	                <li class="{{classActivePath('importproperties')}}"><a href="{{ URL::to('admin/importproperties') }}"><i class="md md-pin-drop"></i>Bulk Properties</a></li>


					
					
					<li class="{{classActivePath('featuredproperties')}}"><a href="{{ URL::to('admin/featuredproperties') }}"><i class="md md-star"></i>Featured</a></li>
					 
					
					 
	                <li class="{{classActivePath('slider')}}"><a href="{{ URL::to('admin/slider') }}"><i class="fa fa-sliders"></i>Home Slider</a></li>
	                
					<li class="{{classActivePath('testimonials')}}"><a href="{{ URL::to('admin/testimonials') }}"><i class="fa fa-list"></i>Testimonials</a></li>
	                
					
					<li class="{{classActivePath('partners')}}"><a href="{{ URL::to('admin/partners') }}"><i class="fa fa-bookmark-o"></i>Partners</a></li>
					
					
					<li class="{{classActivePath('subscriber')}}"><a href="{{ URL::to('admin/subscriber') }}"><i class="md md-email"></i>Subscribers</a></li>
					 

<li class="{{classActivePath('inddeveloper')}}">
<a class="accordion-toggle collapsed toggle-switch" data-toggle="collapse" href="#users">
<span class="sidebar-icon"><i class="fa fa-users"></i></span>
<span class="sidebar-title">All Users</span>
<span class="dropdown-arrow"><b class="caret"></b></span>
</a>
<ul id="users" class="panel-collapse collapse panel-switch" role="menu">
<li class="{{classActivePath('agents')}}"><a href="{{ URL::to('admin/agents') }}">Agent</a></li>

<li class="{{classActivePath('users')}}"><a href="{{ URL::to('admin/users') }}">Users</a></li> 
				
</ul>
</li>

<li class="{{classActivePath('menulist')}}">
<a class="accordion-toggle collapsed toggle-switch" data-toggle="collapse" href="#menulist">
<span class="sidebar-icon"><i class="fa fa-map-marker"></i></span>
<span class="sidebar-title">Menu</span>
<span class="dropdown-arrow"><b class="caret"></b></span>
</a>
<ul id="menulist" class="panel-collapse collapse panel-switch" role="menu">
<li class="{{classActivePath('menulist')}}">
	<a href="{{ URL::to('admin/menulist') }}">Menu</a></li>
<li class="{{classActivePath('submenulist')}}"><a href="{{ URL::to('admin/submenulist') }}">Sub Menu</a></li>
</ul>
</li>

					
	                
	              <!--   <li class="{{classActivePath('transaction')}}"><a href="{{ URL::to('admin/transaction') }}"><i class="fa fa-dollar"></i>Transaction</a></li> -->
					
					<li class="{{classActivePath('transaction')}}"><a href="{{ URL::to('admin/website') }}"><i class="fa fa-users"></i>Website Control</a></li>
	                <li class="{{classActivePath('blocks')}}"><a href="{{ URL::to('admin/blocks') }}"><i class="fa fa-sliders"></i>Website Blocks</a></li>
	                 
	                <li class="{{classActivePath('settings')}}"><a href="{{ URL::to('admin/settings') }}"><i class="md md-settings"></i>Settings</a></li>
					
					 
               
               		   
               @else
               		 <li class="{{classActivePath('dashboard')}}"><a href="{{ URL::to('admin/dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a></li>
               		 
               		 <li class="{{classActivePath('properties')}}"><a href="{{ URL::to('admin/properties') }}"><i class="md md-pin-drop"></i>Properties</a></li>
               		 
               		 <li class="{{classActivePath('inquiries')}}"><a href="{{ URL::to('admin/inquiries') }}"><i class="md md-send"></i>Inquiries</a></li>
               		 
               		 <li class="{{classActivePath('admin')}}"><a href="{{ URL::to('admin/profile') }}"><i class="md md-person-outline"></i> Account</a></li>				  
               @endif
                  
 
			</ul>

			 
		</div>
	</div>
</div>
  <!-- // Sidebar -->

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
                                 
									<img src="{{ URL::asset('public/upload/members/'.Auth::user()->image_icon.'-s.jpg') }}" width="60" alt="person" class="img-circle border-white">
							
							@else
								
							<img src="{{ URL::asset('public/admin_assets/images/guy.jpg') }}" alt="person" class="img-circle border-white" width="60"/>
							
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
				
				@endif
				
				<li><a href="{{ URL::to('admin/logout') }}"><i class="md md-exit-to-app"></i> Logout</a></li>
			</ul>
		</div>
	</div>
</div>
  <!-- // Sidebar -->
