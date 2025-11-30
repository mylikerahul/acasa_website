@extends("app")
@section('head_title', $jobs->seo_title)
@section('head_url', Request::url())
@section('head_description', $jobs->seo_description)
@section('head_keywords', $jobs->seo_keywork)
@section('canonical_url', config('app.url').'jobs/'.$jobs->link)

@section("content")
{!! NoCaptcha::renderJs() !!}
<style>
.text-left{text-align: left; padding: 20px 0px; font-family: 'Playfair Display'; font-weight: 700;}
.btn-black{background: black; padding: 10px 20px; border-radius: 100px; color: white; text-decoration: none; border: black;}
.ptl-93{padding: 40px 0px 0px 13%;}
.bg-gray{background: #F7F7F7; border: 1px solid #CBCBCB; border-radius: 4px; padding: 35px 10px 20px 30px;}
.mb-40{margin-bottom: 40px;}
.btn-black:hover {color: white !important;}
.ml-47{margin-left: 45%;}
.mt-n15{margin-top:0px;padding-top:0px !important;}
.mt-n10{margin-bottom: -10px;}
.mt-n20{margin-top: -20px !important;}
.p-30{padding: 14px 16px;}
.input-w-155{width:155% !important;}
.p-38{padding: 14px 24px !important;}
.p-22{padding: 10px 12px !important;}
.p-20{padding: 20px 20px 0px 20px;}
.pl-10{padding-left: 10px;}
.pb-6{padding-bottom: 5px;}
.mt-n10{margin-top: -10px;}
.mt-n5{margin-left: -5px;}
.pb-60{padding-bottom: 60px !important;}
.p-35{padding: 10px 25px !important;}
.text-right{text-align: right;}
.pt-41{padding-top: 40px;}
.ml-51{margin-left: 51%;}
.pt-100{padding-top: 100px;}
.m-25{margin: 25px;}
.h-hide-only{display: none;}
.sticky{position: sticky;top:120px;}
#valid-msg {color: #00c900;font-size: 12px;}
#error-msg {font-size: 12px;color: #950505;}
@media only screen and (max-width: 767.5px) {
.m-flex{display:flex; flex-flow: column-reverse;}
.m-show{display: block;}
.m-ml-0{margin-left: 0px !important;}
.m-mr-59{margin-right: 59%;}
.m-pt-30{padding-top: 30px !important;}
.m-mt-n40{margin-top: -40px}
.m-ml-n12{margin-left: -12px !important;}
.m-p-10{padding: 10px 0px !important;}
.m-input-w{width: 107% !important;}
.m-ml-12{margin-left: 12%;}
}

@media only screen and (min-width: 768px) and (max-width: 1024px) {
.t-flex{display:flex; flex-flow: column-reverse;}
.t-ml-42{margin-left: 42%;}
.t-ml-25{margin-left: 25px !important;}
.t-mtl-115{margin: -35px 0px 0px 80%;}
.t-p-33{padding: 20px 0px 20px 13%;}
.t-pt-30{padding-top: 30px !important;}
.t-mt-n35{margin-top: -35px;}
.t-show{display: block !important;}
}
</style>
<div class="white-bg pt-100 pb-40 m-mt-n40 t-mt-n35">
	<div class="container p-0 text-black">
		<h1 class="t-heading">{{(!empty($jobs->title))? $jobs->title : ''}}</h1>
				<?php 
				if(!empty($jobs->description)){
					$pattern = "/<p[^>]*><\\/p[^>]*>/";
					echo html_entity_decode(str_replace('<p>&nbsp;</p>', '',$jobs->description)); 
				}
				?>
		<div class="row m-flex t-flex">
			<div class="col-12 col-sm-12 col-md-12 col-xl-8 col-xxl-8 pl-0">
				<h2 class="text-left fs-36 mpt-0">
				<?php 
				if(!empty($jobs->sub_title)){
					echo html_entity_decode($jobs->sub_title); 
				}
				?>
				</h2>
				<?php
					if(!empty($jobs->sub_description)){
						echo html_entity_decode($jobs->sub_description);
					}
					if(!empty($jobs->about_company)){
						echo html_entity_decode($jobs->about_company);
					}
					if(!empty($jobs->about_team)){
						echo html_entity_decode($jobs->about_team);
					}
					if(!empty($jobs->responsibilities)){
						echo html_entity_decode($jobs->responsibilities);
					}
				?>
				@if(Session::has('flash_message_job'))
				<button style="display:none" id="on_success_btn" data-bs-toggle="modal" data-bs-target="#on_success">On Success</button>
				<div class="modal fade" id="on_success" tabindex="-1" aria-labelledby="on_success" aria-hidden="true">
					<div class="modal-dialog">
						<div class="modal-content">
							<div class="modal-header">
								<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
								<div class="modal-title">Job Applyed</div>
							</div>
							<div class="modal-body">
								<div class="row p-0">
									<div class="col-12 pl-0 pr-0 text-left pt-15 pb-15">
										<img alt="Email" src="{{url('/public/assets/email-btn.webp')}}" />
										<h4>Thanks for contacting us</h4>
										<p>Our team will contact you in less than 24 hours</p>
										<div class="text-left">
											<button type="button" class="btn bg-black text-white btn-continue" data-bs-dismiss="modal" aria-label="Close">Continue Browsing</button>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
            @endif
				@if ($errors->any())
					<div id="error_msg" class="alert alert-danger">
						<ul>
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif
				<div class="bg-gray mt-40 mb-40">
				<p><b>We look forward to hearing from you</b>
				<button type="button" class="btn-black ml-47 m-hide t-show t-mtl-115" data-bs-toggle="modal" data-bs-target="#myModal">Apply Now</button></p>
				<button type="button" role="button" href="#" class="btn-black h-hide-only m-show" data-bs-toggle="modal" data-bs-target="#myModal">Apply Now</button>
				<div class="modal" id="myModal">
					  <div class="modal-dialog mm-0 t-p-33">
						<div class="modal-content">

						  <!-- Modal Header -->
						  <div class="p-20 text-right">
							<a type="button" class="btn-btn-1 m-hide t-show" data-bs-dismiss="modal"><svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M17.7534 9.96875L14.5 13.2222L11.2466 9.96875L9.96875 11.2466L13.2222 14.5L9.96875 17.7534L11.2466 19.0312L14.5 15.7778L17.7534 19.0312L19.0312 17.7534L15.7778 14.5L19.0312 11.2466L17.7534 9.96875Z" fill="#1F1F1F"/>
								<rect x="0.5" y="0.5" width="28" height="28" rx="14" stroke="#E2E2E2"/>
								</svg>
							</a>
							<a type="button" class="mtext-start h-hide-only m-show" data-bs-dismiss="modal"><svg width="20" height="16" viewBox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M8.58579 15.0711L1.51471 8.00007L8.58579 0.929009M1.51471 8.00007H18.4853H1.51471Z" stroke="#8F8F8F" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</a>
						  </div>

						  <!-- Modal body -->
						  <div class="modal-body pb-60 mt-n15">
								<div class="p-35 m-p-10">
								<h5>Presonal Information</h5>
								<p class="proj-note" style="color: #545454;">Tell us something about yourself</p>
								</div>
								
								{!! Form::open(array('url'=>'job_apply','method'=>'POST', 'id'=>'job_apply')) !!}
								<div class="border-0 pt-20 p-22 m-p-10 m-ml-n12">
									<div class="row">
									<div class="col-6">
										<label class="pb-6">First name <span style="color: red;">*</span></label>
										<input type="text" class="form-control p-30 m-input-w" placeholder="Your First Name" name="first_name" value="{{old('first_name')}}" id="first_name" style="border-radius: 4px !important;" required>
									</div>
									<div class="col-6">
										<label class="pb-6">Last Name <span style="color: red;">*</span></label>
										<input type="text" class="form-control p-30 m-input-w" placeholder="Your Last Name" name="last_name" value="{{old('last_name')}}" id="last_name" style="border-radius: 4px !important;" required>
									</div>
									</div>
								</div>
								
								<div class="form-control border-0 p-35 m-p-10">
									<label class="pb-6">Email address <span style="color: red;">*</span></label>
									<input type="email" class="form-control p-30" placeholder="Your Email address" name="email" value="{{old('email')}}" style="border-radius: 4px !important;" required> 
								</div>
								<div class="form-control border-0 p-35 m-p-10">
									<label class="pb-6">Phone Number <span style="color: red;">*</span></label>
									<input type="text" class="form-control p-30" id="phone_contact" name="phone" value="{{old('phone')}}" style="border-radius: 4px !important;" required>
									<span id="valid-msg" class="hide"></span>
									<span id="error-msg" class="hide"></span>
								</div>
								<div class="form-control border-0 p-35 m-p-10">
									<label class="pb-6">About <span style="color: red;">*</span></label>
									<textarea class="form-control" id="message" name="message" placeholder="Write your about yourself" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height:60px; border-radius: 4px !important;" required><?php echo old('message'); ?></textarea>
								</div>
								
								<div class="pt-40">
									<div class="p-35 m-p-10">
										<h5>Questions</h5>
										<p class="proj-note" style="color: #545454;">Please fill in additional questions</p>
									</div>
									<div class="form-control border-0 pt-20 p-35 m-p-10">
										<label class="pb-6">Add your Resume <span style="color: red;">*</span></label>
										<input type="file" class="form-control p-30" name="resume" placeholder="No file uploaded" 
										style="border-radius: 4px !important;" accept=".doc,.docx,.ppt,.pdf,.zip" required />
									</div>
									<div class="form-control border-0 p-35 m-p-10">
										<label class="pb-6">Current or Last Employer <span style="color: red;">*</span></label>
										<input type="text" class="form-control p-30" placeholder="Eg: Google" name="current_last_employer" value="{{old('current_last_employer')}}" style="border-radius: 4px !important;" required> 
									</div>
									<div class="form-control border-0 p-35 m-p-10">
										<label class="pb-6">Current Job Title <span style="color: red;">*</span></label>
										<input type="text" class="form-control p-30" id="job_phone" placeholder="Eg: Front-End Developer" name="current_job_title" value="{{old('current_job_title')}}" style="border-radius: 4px !important;" required>
									</div>
									<div class="form-control border-0 p-35 m-p-10">
										<label class="pb-6">Employment Status <span style="color: red;">*</span></label>
										<input type="text" class="form-control p-30" id="employment_status" placeholder="Employment Status" name="employment_status" value="{{old('employment_status')}}" style="border-radius: 4px !important;" required>
									</div>
									<div class="form-control border-0 p-0 p-35 m-p-10">
										<div class="form-check pb-20">
											<input type="checkbox" class="form-check-input" name="term" checked value="1" id="agreed" required>
											<label class="form-check-label fs-14" for="agreed"> I accept all the <a href="{{url('/terms-conditions')}}" class="text-black">Terms & Conditions</a> and <a href="{{url('/privacy-policy')}}" class="text-black">Privacy Policy</a></label>
										</div>
									</div>
									<div class="col-12 col-xl-7 col-md-7 col-xxl-7 col-sm-12 col-xs-12 mpl-12 mpr-12 p-35 mt-n20 mt-n10 m-p-10">
										<div class="{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
											{!! app('captcha')->display() !!}
											@if ($errors->has('g-recaptcha-response'))
												<span class="help-block">
													<strong>{{ $errors->first('g-recaptcha-response') }}</strong>
												</span>
											@endif
										</div>
									</div>
								</div>
								<button type="submit" name="submit" class="btn-black m-25 m-ml-0 t-ml-25">Submit</button>
							{!! Form::close() !!}
						  </div>

						</div>
					  </div>
				</div>
				</div>
				<?php
				if(!empty($jobs->facilities)){
					echo html_entity_decode($jobs->facilities);
				}
				?>
			</div>
			<div class="col-12 col-sm-12 col-md-12 col-xl-4 col-xxl-4 ptl-93 mp-5 m-pt-30 t-pt-30 relative">
				<div class="row sticky">
				<div class="col-12 col-sm-12 col-md-6 col-xl-12 col-xxl-12">
				<p>
					<svg width="13" height="17" viewBox="0 0 13 17" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M7.52382 16.5H2.80359C2.24054 16.5 1.7841 16.0523 1.7841 15.5C1.7841 15.308 1.83925 15.1287 1.93485 14.9764C1.53684 14.8275 1.14563 14.6462 0.764786 14.4314C0.277173 14.1564 0.110104 13.5474 0.391628 13.0712C0.673151 12.5949 1.29666 12.4317 1.78427 12.7067C4.70995 14.3565 8.45101 13.3774 10.1402 10.5198C11.8293 7.66218 10.8269 4.00815 7.9012 2.3583C7.41359 2.08333 7.24652 1.47432 7.52804 0.998053C7.80957 0.521783 8.43307 0.358599 8.92069 0.633574C12.8216 2.83337 14.1581 7.70541 11.906 11.5156C11.0239 13.0077 9.72235 14.1157 8.23078 14.7795C8.42344 14.9614 8.54331 15.217 8.54331 15.5C8.54331 16.0523 8.08687 16.5 7.52382 16.5ZM4.84257 12.25C2.16809 12.25 0 10.1234 0 7.5C0 4.87665 2.16809 2.75 4.84257 2.75C7.51704 2.75 9.68513 4.87665 9.68513 7.5C9.68513 10.1234 7.51704 12.25 4.84257 12.25Z" fill="#AFAFAF"/>
					</svg> {{(!empty($jobs->city_name))? $jobs->city_name : ''}}
				</p>
				<p>
					<svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path d="M8 16.5C3.58172 16.5 0 12.9183 0 8.5C0 4.08172 3.58172 0.5 8 0.5C12.4183 0.5 16 4.08172 16 8.5C16 12.9183 12.4183 16.5 8 16.5ZM9 7.92265V4.5C9 3.94772 8.55229 3.5 8 3.5C7.44772 3.5 7 3.94772 7 4.5V8.5C7 8.87696 7.20858 9.20521 7.51662 9.37563L10.0981 10.866C10.5764 11.1422 11.188 10.9783 11.4641 10.5C11.7402 10.0217 11.5764 9.41011 11.0981 9.13397L9 7.92265Z" fill="#AFAFAF"/>
					</svg> {{(!empty($jobs->type))? $jobs->type : ''}}
				</p>
				<p>
					<svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
						<g clip-path="url(#clip0_810_10715)">
						<path d="M14.3674 13.2665C14.3894 13.1477 14.4009 13.0252 14.4009 12.9V4.1C14.4009 2.99543 13.5054 2.1 12.4009 2.1H3.60087C3.47569 2.1 3.35319 2.1115 3.23438 2.1335C3.40652 1.20397 4.22148 0.5 5.20087 0.5H14.0009C15.1054 0.5 16.0009 1.39543 16.0009 2.5V11.3C16.0009 12.2794 15.2969 13.0943 14.3674 13.2665Z" fill="#AFAFAF"/>
						<path d="M2 3.7002H10.8C11.9046 3.7002 12.8 4.59563 12.8 5.7002V14.5002C12.8 15.6048 11.9046 16.5002 10.8 16.5002H2C0.89543 16.5002 0 15.6048 0 14.5002V5.7002C0 4.59563 0.89543 3.7002 2 3.7002ZM6.51049 11.4632C5.73746 11.4632 5.03213 11.1302 4.50655 10.5844L3.60274 10.9614C2.87928 11.2632 2.4 12.0326 2.4 12.8922V13.7496C2.4 14.0653 2.63004 14.3212 2.91381 14.3212H10.1072C10.3909 14.3212 10.621 14.0653 10.621 13.7496V12.8922C10.621 12.0326 10.1417 11.2632 9.41824 10.9614L8.51443 10.5844C7.98885 11.1302 7.28351 11.4632 6.51049 11.4632ZM6.41136 6.1002C6.36232 6.1002 6.31331 6.10221 6.26444 6.10622C5.29072 6.1862 4.56715 7.02909 4.64829 7.98886L4.7313 8.97067C4.80841 9.88278 5.58197 10.5844 6.51054 10.5844C7.43911 10.5844 8.21266 9.88278 8.28977 8.97067L8.37278 7.98886C8.37685 7.94069 8.37889 7.89237 8.37889 7.84404C8.37889 6.88094 7.5868 6.1002 6.60971 6.1002H6.41136Z" fill="#AFAFAF"/>
						</g>
						<defs>
						<clipPath id="clip0_810_10715">
						<rect width="16" height="16" fill="white" transform="translate(0 0.5)"/>
						</clipPath>
						</defs>
					</svg> {{(!empty($jobs->job_title))? $jobs->job_title : ''}}
				</p>
				</div>
				<div class="col-12 col-sm-12 col-md-6 col-xl-12 col-xxl-12">
				<p class="pt-20 mpt-0">
					<span style="color: #757575;">Share</span>
					<ul class="list-inline pb-25 mt-n10">
					<?php
					$social = array();
					if(!empty($jobs->social)){
						if (strpos($jobs->social, ',') !== false){
							$social = explode(",",$jobs->social);
						}else{
						   $social[] = $jobs->social; 
						}
					}
					?>
					@if(in_array("twitter", $social))
						<li class="list-inline-item">
							<a href="https://twitter.com/ae_acasa" target="_blank">
							<svg width="26" height="20" viewBox="0 0 26 20" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M25.3333 2.36798C24.4009 2.76925 23.3996 3.04064 22.3482 3.163C23.4214 2.5382 24.2454 1.54835 24.6331 0.369142C23.6297 0.948149 22.5171 1.36856 21.3328 1.59483C20.3849 0.61387 19.0345 0 17.5391 0C14.6687 0 12.3423 2.26134 12.3423 5.04905C12.3423 5.44485 12.388 5.82972 12.476 6.19954C8.15663 5.98899 4.32708 3.97854 1.76348 0.924907C1.31663 1.67003 1.05978 2.53751 1.05978 3.4631C1.05978 5.21448 1.97741 6.76009 3.37215 7.66517C2.51996 7.6392 1.71844 7.41224 1.01826 7.03353C1.01756 7.05472 1.01756 7.07591 1.01756 7.09711C1.01756 9.5437 2.80919 11.5836 5.187 12.0477C4.7507 12.1632 4.29118 12.2248 3.81759 12.2248C3.48263 12.2248 3.15681 12.1933 2.83944 12.1345C3.50092 14.1402 5.42063 15.5997 7.695 15.6407C5.91604 16.9949 3.67474 17.8022 1.23992 17.8022C0.820517 17.8022 0.406741 17.7783 0 17.7318C2.30041 19.164 5.03218 20 7.96733 20C17.5271 20 22.755 12.3068 22.755 5.63421C22.755 5.41546 22.75 5.19807 22.7395 4.98137C23.7556 4.26975 24.6367 3.3797 25.3333 2.36798Z" fill="#AFAFAF"/>
							</svg>
							</a>
						</li>
					@endif
					@if(in_array("facebook", $social))
						<li class="list-inline-item pl-10">
							<a href="https://www.facebook.com/ae.acasa/" target="_blank">
							<svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M19.2301 0H1.43787C0.827873 0 0.333984 0.493889 0.333984 1.10333V18.8961C0.333984 19.5056 0.827873 20 1.43787 20H11.0168V12.255H8.4101V9.23611H11.0168V7.01056C11.0168 4.42722 12.5945 3.02056 14.899 3.02056C16.0023 3.02056 16.9512 3.10278 17.2279 3.13944V5.83944L15.6295 5.84C14.3762 5.84 14.1334 6.43556 14.1334 7.30889V9.23611H17.1229L16.7334 12.255H14.1334V20H19.2301C19.8395 20 20.334 19.5056 20.334 18.8961V1.10333C20.334 0.493889 19.8395 0 19.2301 0Z" fill="#AFAFAF"/>
							</svg>
							</a>
						</li>
					@endif
					@if(in_array("linkedin", $social))
						<li class="list-inline-item pl-10">
							<a href="https://www.linkedin.com/company/ae-acasa/" target="_blank">
							<svg width="21" height="20" viewBox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path fill-rule="evenodd" clip-rule="evenodd" d="M17.3752 17.0422H14.4114V12.4011C14.4114 11.2944 14.3903 9.87056 12.8703 9.87056C11.3259 9.87056 11.0904 11.0761 11.0904 12.3211V17.0422H8.12766V7.49778H10.9715V8.80222H11.012C11.4076 8.05111 12.3759 7.26056 13.8192 7.26056C16.8202 7.26056 17.3752 9.23667 17.3752 11.8072V17.0422ZM4.78331 6.19333C3.83 6.19333 3.06225 5.42222 3.06225 4.47278C3.06225 3.52444 3.83 2.75333 4.78331 2.75333C5.73217 2.75333 6.50271 3.52444 6.50271 4.47278C6.50271 5.42222 5.73217 6.19333 4.78331 6.19333ZM3.29779 17.0422H6.26715V7.49778H3.29779V17.0422ZM1.80894 0C0.995629 0 0.333984 0.645556 0.333984 1.44111V18.5572C0.333984 19.3533 0.995629 20 1.80894 20H18.8524C19.6679 20 20.334 19.3533 20.334 18.5572V1.44111C20.334 0.645556 19.6679 0 18.8524 0H1.80894Z" fill="#AFAFAF"/>
							</svg>
							</a>
						</li>
					@endif
					</ul>
				</p>
				<button type="button" class="btn-black" data-bs-toggle="modal" data-bs-target="#myModal">Apply Now</button></p>
				</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
@push('scripts')
<script>
function openForm() {
  document.getElementById("myForm").style.display = "block";
}

function closeForm() {
  document.getElementById("myForm").style.display = "none";
}
</script>
<script async defer>
@if(Session::has('flash_message_job'))
		$(document).ready(function () {
			$('#on_success_btn').trigger('click');
		});
@endif
</script>
<script defer>
    $(function() {
		const input = document.querySelector("#phone_contact");
		const errorMsg = document.querySelector("#error-msg");
		const validMsg = document.querySelector("#valid-msg");

		// here, the index maps to the error code returned from getValidationError - see readme
		const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

		// initialise plugin
		const iti = window.intlTelInput(input, {
		utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js",
		initialCountry: "ae",
		});

		const reset = () => {
			input.classList.remove("error");
			errorMsg.innerHTML = "";
			errorMsg.classList.add("hide");
			validMsg.classList.add("hide");
		};
		// on blur: validate
		input.addEventListener('blur', () => {
			reset();
			if (input.value.trim()) {
				if (iti.isValidNumber()) {
					validMsg.classList.remove("hide");
					$('#job_apply').attr('onsubmit','return true;');
					$("#phone_contact").val(iti.getNumber());
				} else {
					input.classList.add("error");
					const errorCode = iti.getValidationError();
					if(errorCode == '-99'){
						errorMsg.innerHTML = 'Invalid number';
					}else{
						errorMsg.innerHTML = errorMap[errorCode];
					}
					errorMsg.classList.remove("hide");
					$('#job_apply').attr('onsubmit','return false;');
				}
			}
		});
		// on keyup / change flag: reset
		input.addEventListener('change', reset);
		input.addEventListener('keyup', reset);
		
	});
   </script>
@endpush