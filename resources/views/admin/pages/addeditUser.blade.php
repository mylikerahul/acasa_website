@extends("admin.admin_app")
@section("content")
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">

<style>
.bg-light{background: #F9FAFB;}
.nav-white{box-shadow: 0px 1px 2px rgba(16, 24, 40, 0.05); border: 1px solid #E4E7EC; background: #FFFFFF; padding: 10px 4px; border-radius: 12px; margin-bottom: 12px;}
.nav-white li{border: 0px; color: #667085; font-weight: 500; font-size: 14px; line-height: 20px; padding-left: 13px; padding-right: 13px;}
.nav-white li a{border: 0px; color: #667085; font-weight: 500; font-size: 14px; line-height: 20px;}
.nav-white > li.active a{border: 0px; color: #101828; font-weight: 600; font-size: 14px; line-height: 20px; padding: 6px 12px; border: 1px solid #D0D5DD; background: #F2F4F7; border-radius: 8px;}
.pl-0{padding-left: 0px !important;}
.btn-white{padding: 4px 12px; font-size: 14px;}
.container-fluid{background: #F9FAFB;}
.fs-18{font-size: 18px;}
.mb-8{margin-bottom: 8px;}
.pt-13{padding-top: 13px;}
.pr-36{padding-right: 36px;}
.pt4{padding-top: 4px;}
.personal_save_btn_set{margin-top: -30px; margin-bottom: 41px;}
.information_save_btn_set{margin-top: -30px; margin-bottom: 41px;}
.work_save_btn_set{margin-top: -30px; margin-bottom: 41px;}
.conf_save_btn_set{margin-top: -30px; margin-bottom: 41px;}
.input-arrow-right{height: 32px;}
.mb2{margin-bottom: 2px !important;}
.pl-50{padding-left: 50px;}
.mt2{margin-top: 2px !important;}
.fs-12{font-size: 12px !important;}
.pl-36{padding-left: 36px;}
.pt-13{padding-top: 13px;}
.pt2{padding-top: 2px;}
.control-label{color: #344054; font-weight: 400; font-size: 11px; line-height: 17px;}
.form-control{padding: 6px 10px; border-radius: 8px; border: 1px solid #D0D5DD; background: #FFFFFF; height: 32px; margin-top: 2px; margin-bottom: 8px;}
.btn-default{background: #12B76A; border-radius: 8px; padding: 7px 14px; font-size: 14px; font-weight: 600;}
.box-white{box-shadow: 0px 1px 2px rgba(16, 24, 40, 0.05); border: 1px solid #E4E7EC !important; background: #FFFFFF; padding-top: 12px; padding-bottom: 12px; border-radius: 12px; margin-bottom: 8px;}
.material-switch > input[type="checkbox"]:checked + label::after{top: 2px; left: 18px; background: #fff; height: 16px; width: 16px;}
.material-switch > input[type="checkbox"]:checked + label::before{width: 36px; height: 20px; border-radius: 24px; background: #1570EF; box-shadow: none !important;}
.material-switch > label::before{width: 36px; height: 20px; border-radius: 24px; background: #1570EF; box-shadow: none !important;}
.material-switch > label::after{top: 2px; left: 2px; background: #fff; height: 16px; width: 16px;}
.bio-text{border: 0;display: block;float: initial;min-height: 110px;}
.bio-text:focus-visible{border:0;border-style: none;border-color: Transparent;overflow: auto;outline: none;}

/* .multiselect {
  width: 491px;
} */

.selectBox {
  position: relative;
}

.selectBox select {
  width: 100%;
  font-weight: bold;
}

.overSelect {
  position: absolute;
  left: 0;
  right: 0;
  top: 0;
  bottom: 0;
}

#checkboxes {
  display: none;
  border: 1px solid #E4E7EC;;
  border-radius:  8px;; 
  width: 630px !important;
background-color: #FFFFFF;
}

#checkboxes label {
  display: block;
}

/* #checkboxes label:hover {
  background-color: #1e90ff;
} */
.rowing{
	display: flex;
	margin-left: 19px;
}

.rowing .col-4{
	width: 33.333333%;
}

span.inline {
    padding-left: 22px;
	
}
.rowing label{
	padding-top: 3px;
	font-style: normal;
font-weight: 500;
font-size: 12px;
line-height: 18px;
color: #344054;
}
.up{
	position: absolute;
    margin-top: 2px;
    margin-left: 8px;
	width: auto;
	
}
.checkall{
	position: relative;
}
.control{
	
    border-radius: 8px;
	height: 38px;
	line-height: 18px;
    color: #344054;
    font-weight: 500 !important;
    font-size: 12px;
	border: 1px solid #D0D5DD;
	padding-left: 8px;
}
.no_input{background: transparent;border: 0;}
</style>
<div id="main" style="background: #F9FAFB;">
	@if (count($errors) > 0)
	<div class="alert alert-danger">
	    <ul>
	        @foreach ($errors->all() as $error)
	        <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
	@endif
	 @if(Session::has('flash_message'))
		<div class="alert alert-success">
    		<button type="button" class="close" data-dismiss="alert" aria-label="Close">
    		    <span aria-hidden="true">&times;</span>
    		</button>
			{{ Session::get('flash_message') }}
		</div>
	@endif
	<div class="clearfix mt-20"></div>

  <ul class="nav nav-white">
    <li class="active pl-0"><a data-toggle="tab" href="#personal_information">Personal Information</a></li>
    <li><a data-toggle="tab" href="#assignment">Target & Assignments</a></li>
    <!--<li><a data-toggle="tab" href="#testimonials">Testimonials</a></li>
    <li><a data-toggle="tab" href="#media_mentions">Media Mentions</a></li>-->
    <li><a data-toggle="tab" href="#permissions">Permissions</a></li>
  </ul>
  
    <div class="tab-content w-100 p-0" style="background: #F9FAFB;">
        <div id="personal_information" class="tab-pane p-0 fade in active">
            <div class="col-sm-12 p-0">
                    <div class="col-sm-7 pl-0 pr-4">
                        <div class="border box-white pl-16 pr-16 @if(empty($user->id)) hidden @endif">
							<div class="row">
								<div class="col-8 pl-16">
									<input type="hidden" name="id" value="{{ isset($user->id) ? $user->id : null }}">
									<div class="d-flex">
										<div class="d-inline">
											@if(isset($user->image_icon))
												<img class="img-responsive" style="width: 72px; height: 72px; border-radius: 100px;" src="{{ URL::asset('public/upload/members/'.$user->image_icon.'-b.jpg') }}" alt="person">
											@endif
										</div>
										<div class="d-inline pl-20">
											<p class="fs-18 fw-600 lh-28 mb-8">{{ isset($user->full_name) ? $user->full_name : Request::old('full_name')  }}</p>
											<p class="fs-14 fw-500 c-66 mb-4">Designer, <span style="color: #0086C9;">A Casa</span></p>
											<a href="mailto:{{ isset($user->email) ? $user->email : old('email') }}" style="color: #0086C9;">
												<svg width="14" style="margin-right: 5px;" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.91666 10.9587H4.08332C2.33332 10.9587 1.16666 10.0837 1.16666 8.04199V3.95866C1.16666 1.91699 2.33332 1.04199 4.08332 1.04199H9.91666C11.6667 1.04199 12.8333 1.91699 12.8333 3.95866V8.04199C12.8333 10.0837 11.6667 10.9587 9.91666 10.9587Z" stroke="#98A2B3" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.91668 4.25L8.09084 5.70833C7.49001 6.18667 6.50417 6.18667 5.90334 5.70833L4.08334 4.25" stroke="#98A2B3" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
												{{ isset($user->email) ? $user->email : old('email') }}
											</a>
											<a href="tel:{{ isset($user->mobile_phone) ? $user->mobile_phone : old('mobile_phone') }}" style="color: #0086C9; margin-left: 22px;">
												<svg width="14" height="14" style="margin-right: 5px;" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.8159 10.6928C12.8159 10.9028 12.7692 11.1187 12.67 11.3287C12.5709 11.5387 12.4425 11.737 12.2734 11.9237C11.9875 12.2387 11.6725 12.4662 11.3167 12.612C10.9667 12.7578 10.5875 12.8337 10.1792 12.8337C9.58419 12.8337 8.94835 12.6937 8.27752 12.4078C7.60669 12.122 6.93585 11.737 6.27085 11.2528C5.60002 10.7628 4.96419 10.2203 4.35752 9.61949C3.75669 9.01283 3.21419 8.37699 2.73002 7.71199C2.25169 7.04699 1.86669 6.38199 1.58669 5.72283C1.30669 5.05783 1.16669 4.42199 1.16669 3.81533C1.16669 3.41866 1.23669 3.03949 1.37669 2.68949C1.51669 2.33366 1.73835 2.00699 2.04752 1.71533C2.42085 1.34783 2.82919 1.16699 3.26085 1.16699C3.42419 1.16699 3.58752 1.20199 3.73335 1.27199C3.88502 1.34199 4.01919 1.44699 4.12419 1.59866L5.47752 3.50616C5.58252 3.65199 5.65835 3.78616 5.71085 3.91449C5.76335 4.03699 5.79252 4.15949 5.79252 4.27033C5.79252 4.41033 5.75169 4.55033 5.67002 4.68449C5.59419 4.81866 5.48335 4.95866 5.34335 5.09866L4.90002 5.55949C4.83585 5.62366 4.80669 5.69949 4.80669 5.79283C4.80669 5.83949 4.81252 5.88033 4.82419 5.92699C4.84169 5.97366 4.85919 6.00866 4.87085 6.04366C4.97585 6.23616 5.15669 6.48699 5.41335 6.79033C5.67585 7.09366 5.95585 7.40283 6.25919 7.71199C6.57419 8.02116 6.87752 8.30699 7.18669 8.56949C7.49002 8.82616 7.74085 9.00116 7.93919 9.10616C7.96835 9.11783 8.00335 9.13533 8.04419 9.15283C8.09085 9.17033 8.13752 9.17616 8.19002 9.17616C8.28919 9.17616 8.36502 9.14116 8.42919 9.07699L8.87252 8.63949C9.01835 8.49366 9.15835 8.38283 9.29252 8.31283C9.42669 8.23116 9.56085 8.19033 9.70669 8.19033C9.81752 8.19033 9.93419 8.21366 10.0625 8.26616C10.1909 8.31866 10.325 8.39449 10.4709 8.49366L12.4017 9.86449C12.5534 9.96949 12.6584 10.092 12.7225 10.2378C12.7809 10.3837 12.8159 10.5295 12.8159 10.6928Z" stroke="#98A2B3" stroke-width="1.5" stroke-miterlimit="10"/></svg>
												{{ isset($user->mobile_phone) ? $user->mobile_phone : old('mobile_phone') }}
											</a>
										</div>
									</div>
								</div>
								<div class="col-4 pr-16 text-end">
									{!! Form::open(array('url' => 'admin/users/adduser','role'=>'form','enctype' => 'multipart/form-data')) !!}
									<div class="media-body media-middle">
										<input type="file" name="image_icon" id="image_icon" class="filestyle"> 
										<button id="user_img_save" type="submit" class="btn bg-green bor-4 pt-6 fs-14 lh-18 fw-600 c-ff mt-4 hidden">Save</button>
									</div>
									<input type="hidden" name="id" value="{{(!empty($user->id))? $user->id : ''}}"/>
									{!! Form::close() !!}
								</div>
                            </div>
                            <div class="clearfix mt-20"></div> 
						</div>
                        <div class="border box-white">
							{!! Form::open(array('class'=>'form-horizontal','name'=>'user_edit_personal','id'=>'user_edit_personal','role'=>'form','enctype' => 'multipart/form-data')) !!}
							<div style="border-bottom: 1px solid #E4E7EC;" class="pl-16 pr-16 pb-10">
								<input type="hidden" name="id" value="{{(!empty($user->id))? $user->id : ''}}"/>
								<p style="font-size: 16px; font-weight: bold; margin-bottom: 6px;">Personal Information
									<button type="button" class="btn-white edit_personal_btn @if(empty($user->id)) hidden @endif" style="float: right;"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									 Edit</button>
										<div class="personal_save_btn_set @if(!empty($user->id)) hidden @endif">
											@if(iupcheck('publish', 'users') == 1)
											<button id="user_personal_save" type="@if(!empty($user->id)) button @else submit @endif" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right">
											Save</button>
											@endif
											<button id="user_personal_cancel" type="button" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right @if(empty($user->id)) hidden @endif">
											Cancel</button>
										</div>
								</p>
							</div>
                            <div class="clearfix"></div>
                            <div class="col-sm-12 pt-16 pl-16 pr-16 details pb-8">
								<div class="row ml-0 mr-0">
									<p class="fw-500 fs-14 lh-20 c-10 pl-0"><svg width="24" style="margin-right: 12px;" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#EBE9FE"/><path d="M12 11.9997C13.8409 11.9997 15.3333 10.5073 15.3333 8.66634C15.3333 6.82539 13.8409 5.33301 12 5.33301C10.159 5.33301 8.66666 6.82539 8.66666 8.66634C8.66666 10.5073 10.159 11.9997 12 11.9997Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.8067 14.4933L14.4466 16.8534C14.3533 16.9467 14.2666 17.12 14.2466 17.2467L14.12 18.1467C14.0733 18.4733 14.3 18.7 14.6267 18.6533L15.5266 18.5267C15.6533 18.5067 15.8333 18.42 15.92 18.3267L18.28 15.9667C18.6866 15.56 18.88 15.0867 18.28 14.4867C17.6866 13.8933 17.2133 14.0867 16.8067 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.4669 14.833C16.6669 15.553 17.2269 16.113 17.9469 16.313" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M6.27332 18.6667C6.27332 16.0867 8.84 14 12 14C12.6933 14 13.36 14.1 13.98 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
										User Info
									</p>
                                    <div class="col-6 pl-0 pr-36">
                                        <label for="" class="control-label pt-0">First Name</label>
                                        <div class="">
                                            <input type="text" @if(!empty($user->id)) readonly disabled @endif name="first_name" value="{{ isset($user->first_name) ? $user->first_name : Request::old('first_name')  }}" class="form-control personal-text">
                                        </div>
                                    </div>
									<div class="col-6 pl-36 pr-0">
                                        <label for="" class=" control-label pt-0">Last Name</label>
                                        <div class="">
                                            <input type="text" @if(!empty($user->id)) readonly disabled @endif name="last_name" value="{{ isset($user->last_name) ? $user->last_name : Request::old('last_name')  }}" class="form-control personal-text">
                                        </div>
                                    </div>
									<div class="col-6 pl-0 pr-36">
                                        <label for="" class=" control-label pt-0">Marketing Name</label>
                                        <div class="">
                                            <input type="text" @if(!empty($user->id)) readonly disabled @endif name="marketing_name" value="{{ isset($user->marketing_name) ? $user->marketing_name: Request::old('marketing_name')  }}" class="form-control personal-text">
                                        </div>
                                    </div>
									<div class="col-6 pl-36 pr-0">
                                        <label for="" class=" control-label pt-0">Full Legal Name</label>
                                        <div class="">
                                            <input type="text" @if(!empty($user->id)) readonly disabled @endif name="name" value="{{ isset($user->name) ? $user->name : Request::old('name')  }}" class="form-control personal-text">
                                        </div>
                                    </div>
									<div class="col-12 pl-0 pr-0">
                                        <label for="" class="control-label pt-0 fs-12">Gender</label>
                                        <div class="pt-10">
                                            <input name="gender" type="radio" @if(!empty($user->id)) readonly disabled @endif value="male" <?php if(!empty($user->gender)){ echo ($user->gender == 'male')? 'checked':''; } ?> class="form-check-input mt-0 personal-text" style="width: 20px; height: 20px; border-radius: 100px;">
											<span class="fs-14 c-47 pl-4 pr-12">Male</span>
											<input name="gender" type="radio" @if(!empty($user->id)) readonly disabled @endif value="female" <?php if(!empty($user->gender)){ echo ($user->gender == 'female')? 'checked':''; } ?> class="form-check-input mt-0 personal-text" style="width: 20px; height: 20px; border-radius: 100px;">
											<span class="fs-14 c-47 pl-4 pr-12">Female</span>
											<input name="gender" type="radio" @if(!empty($user->id)) readonly disabled @endif value="other" <?php if(!empty($user->gender)){ echo ($user->gender == 'other')? 'checked':''; } ?> class="form-check-input mt-0 personal-text" style="width: 20px; height: 20px; border-radius: 100px;">
											<span class="fs-14 c-47 pl-4 pr-12">Other</span>
                                        </div>
                                    </div>
                    				<div class="col-6 pl-0 pr-36 pt-15">
									<?php echo input_text('Mobile','mobile_phone','Mobile','','arrow_right',''); ?>
										
									</div>
                                    <div class="col-6 pl-36 pr-0 pt-13">
                                        <label for="" class=" control-label pt-0">Password</label>
                                        <div class="">
                                            <input type="password" name="password" @if(!empty($user->id)) readonly disabled @endif value="{{ isset($user->password) ? $user->password : old('password') }}" class="form-control personal-text">
                                        </div>
                                    </div>
                                    <div class="col-6 pr-36 pl-0">
                                        <label for="" class="control-label pt-0">Email</label>
                                        <div class="input_box relative w-100 mt2">
											<span class="input-arrow-right mt2"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.1665 6.99996H12.8332M12.8332 6.99996L6.99984 1.16663M12.8332 6.99996L6.99984 12.8333" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>
                                            <input type="text" name="email" @if(!empty($user->id)) readonly disabled @endif value="{{ isset($user->email) ? $user->email : old('email') }}" class="form-control personal-text">
                                        </div>
                                    </div>
									<div class="col-6 pl-36 pr-0">
                                        <label for="" class="control-label pt-0">Date of Birth</label>
                                        <div class="">
                                            <input type="date" name="dob" @if(!empty($user->id)) readonly disabled @endif value="{{ isset($user->dob) ? $user->dob : old('dob') }}" class="form-control personal-text">
                                        </div>
                                    </div>
									<div class="col-6 pl-0 pr-36">
                                        <label for="" class="control-label pt-0">Website</label>
                                        <div class="">
                                            <input type="text" name="website" @if(!empty($user->id)) readonly disabled @endif value="{{ isset($user->website) ? $user->website : old('website') }}" class="form-control personal-text"  >
                                        </div>
                                    </div>
                                    
								</div>
                            </div>
                            <div class="clearfix"></div>
							<div class="col-12" style="border-top: 1px solid #E4E7EC;">
								<div class="row ml-0 mr-0 pl-16 pr-16 pt-18">
									<p class="fw-500 fs-14 lh-20 c-10 pl-0"><svg width="24" style="margin-right: 8px;" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#E0F2FE"/><path d="M12 18.6663C15.6819 18.6663 18.6667 15.6816 18.6667 11.9997C18.6667 8.31778 15.6819 5.33301 12 5.33301C8.31811 5.33301 5.33334 8.31778 5.33334 11.9997C5.33334 15.6816 8.31811 18.6663 12 18.6663Z" stroke="#0BA5EC" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.33333 6H9.99999C8.69999 9.89333 8.69999 14.1067 9.99999 18H9.33333" stroke="#0BA5EC" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M14 6C15.3 9.89333 15.3 14.1067 14 18" stroke="#0BA5EC" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M6 14.6667V14C9.89333 15.3 14.1067 15.3 18 14V14.6667" stroke="#0BA5EC" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M6 10.0004C9.89333 8.70039 14.1067 8.70039 18 10.0004" stroke="#0BA5EC" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
										Social Media
									</p>
									<div class="col-6 pl-0 pr-36">
										<label for="" class="control-label pt-0">Instagram</label>
										<div class="">
											<input type="text" name="instagram" @if(!empty($user->id)) readonly disabled @endif value="{{ isset($user->instagram) ? $user->instagram : old('instagram') }}" class="form-control personal-text"  >
										</div>
									</div>
									<div class="col-6 pl-36 pr-0">
										<label for="" class="control-label pt-0">Linkedin</label>
										<div class="">
											<input type="text" name="linkedin" @if(!empty($user->id)) readonly disabled @endif value="{{ isset($user->linkedin) ? $user->linkedin : old('linkedin') }}" class="form-control personal-text"  >
										</div>
									</div>
									<div class="col-6 pl-0 pr-36">
										<label for="" class="control-label pt-0">Facebook</label>
										<div class="">
											<input type="text" name="facebook" @if(!empty($user->id)) readonly disabled @endif value="{{ isset($user->facebook) ? $user->facebook : old('facebook') }}" class="form-control personal-text"  >
										</div>
									</div>
									<div class="col-6 pl-36 pr-0">
										<label for="" class="control-label pt-0">Twitter</label>
										<div class="">
											<input type="text" name="twitter" @if(!empty($user->id)) readonly disabled @endif value="{{ isset($user->twitter) ? $user->twitter : old('twitter') }}" class="form-control personal-text"  >
										</div>
									</div>
									<div class="col-6 pl-0 pr-36">
										<label for="" class="control-label pt-0">Google Plus</label>
										<div class="">
											<input type="text" name="gplus" @if(!empty($user->id)) readonly disabled @endif value="{{ isset($user->gplus) ? $user->gplus : old('gplus') }}" class="form-control personal-text"  >
										</div>
									</div>
								</div>
							</div>
							{!! Form::close() !!}
                        </div>
						<div class="border box-white @if(empty($user->id)) hidden @endif">
							{!! Form::open(array('class'=>'form-horizontal','name'=>'user_edit_information','id'=>'user_edit_information','role'=>'form','enctype' => 'multipart/form-data')) !!} 
							<input type="hidden" name="id" value="{{(!empty($user->id))? $user->id : ''}}" />
							<div class="pl-16 pr-16 pb-10" style="border-bottom: 1px solid #E4E7EC;">
								<p style="font-size: 16px; font-weight: bold; margin-bottom: 6px;">Information 
									<button type="button" class="btn-white edit_information_btn" style="float: right;"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									 Edit</button>
										<div class="information_save_btn_set hidden">
											<button id="user_information_save" type="button" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right">
											Save</button>
											<button id="user_information_cancel" type="button" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right">
											Cancel</button>
										</div></p>
							</div>
                            <div class="clearfix"></div>
                            <div class="col-sm-12 pt-16 pl-16 pr-16 details">
								<div class="row ml-0 mr-0">
                                    <div class="col-6 pl-0 pr-36">
                                        <label for="" class="control-label pt-0">First Name</label>
                                        <div class="">
                                            <input type="text" readonly disabled name="first_name" value="{{ isset($user->first_name) ? $user->first_name : Request::old('first_name')  }}" class="form-control personal-text">
                                        </div>
                                    </div>
									<div class="col-6 pl-36 pr-0">
                                        <label for="" class=" control-label pt-0">Last Name</label>
                                        <div class="">
                                            <input type="text" readonly disabled name="last_name" value="{{ isset($user->last_name) ? $user->last_name : Request::old('last_name')  }}" class="form-control personal-text">
                                        </div>
                                    </div>
									<div class="col-6 pl-0 pr-36 pt-15">
                                        <input type="checkbox" value="male" class="form-check-input mt-0" style="width: 16px; height: 16px; border-radius: 100px;">
										<span class="fs-12 c-34 pl-8 fw-500">Do Not Call</span>
									</div>
									<div class="col-6 pl-36 pr-0 pt-15">
                                        <input type="checkbox" value="male" class="form-check-input mt-0" style="width: 16px; height: 16px; border-radius: 100px;">
										<span class="fs-12 c-34 pl-8 fw-500">Don’t want to provide <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.599976" y="0.599609" width="12.8" height="12.8" rx="6.4" fill="#475467"/><path d="M6.99988 9.71961V7.15961M6.99988 4.59961H7.00628" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
									</div>
									<div class="col-6 pl-0 pr-36 pt-15">
									<div class="input_box relative w-100">
									<label class="control-label pt-0 mb2">Mobile</label>
									<div class="intl-tel-input allow-dropdown"><div class="flag-container">
									<div class="selected-flag" tabindex="0" title="United States: +1"><div class="iti-flag us"></div>
									<div class="iti-arrow"></div></div><ul class="country-list hide"><li class="country preferred active" data-dial-code="1" data-country-code="us"><div class="flag-box"><div class="iti-flag us"></div></div><span class="country-name">United States</span><span class="dial-code">+1</span></li><li class="country preferred" data-dial-code="44" data-country-code="gb"><div class="flag-box"><div class="iti-flag gb"></div></div><span class="country-name">United Kingdom</span><span class="dial-code">+44</span></li><li class="divider"></li><li class="country" data-dial-code="93" data-country-code="af"><div class="flag-box"><div class="iti-flag af"></div></div><span class="country-name">Afghanistan (‫افغانستان‬‎)</span><span class="dial-code">+93</span></li><li class="country" data-dial-code="355" data-country-code="al"><div class="flag-box"><div class="iti-flag al"></div></div><span class="country-name">Albania (Shqipëri)</span><span class="dial-code">+355</span></li><li class="country" data-dial-code="213" data-country-code="dz"><div class="flag-box"><div class="iti-flag dz"></div></div><span class="country-name">Algeria (‫الجزائر‬‎)</span><span class="dial-code">+213</span></li><li class="country" data-dial-code="1684" data-country-code="as"><div class="flag-box"><div class="iti-flag as"></div></div><span class="country-name">American Samoa</span><span class="dial-code">+1684</span></li><li class="country" data-dial-code="376" data-country-code="ad"><div class="flag-box"><div class="iti-flag ad"></div></div><span class="country-name">Andorra</span><span class="dial-code">+376</span></li><li class="country" data-dial-code="244" data-country-code="ao"><div class="flag-box"><div class="iti-flag ao"></div></div><span class="country-name">Angola</span><span class="dial-code">+244</span></li><li class="country" data-dial-code="1264" data-country-code="ai"><div class="flag-box"><div class="iti-flag ai"></div></div><span class="country-name">Anguilla</span><span class="dial-code">+1264</span></li><li class="country" data-dial-code="1268" data-country-code="ag"><div class="flag-box"><div class="iti-flag ag"></div></div><span class="country-name">Antigua and Barbuda</span><span class="dial-code">+1268</span></li><li class="country" data-dial-code="54" data-country-code="ar"><div class="flag-box"><div class="iti-flag ar"></div></div><span class="country-name">Argentina</span><span class="dial-code">+54</span></li><li class="country" data-dial-code="374" data-country-code="am"><div class="flag-box"><div class="iti-flag am"></div></div><span class="country-name">Armenia (Հայաստան)</span><span class="dial-code">+374</span></li><li class="country" data-dial-code="297" data-country-code="aw"><div class="flag-box"><div class="iti-flag aw"></div></div><span class="country-name">Aruba</span><span class="dial-code">+297</span></li><li class="country" data-dial-code="61" data-country-code="au"><div class="flag-box"><div class="iti-flag au"></div></div><span class="country-name">Australia</span><span class="dial-code">+61</span></li><li class="country" data-dial-code="43" data-country-code="at"><div class="flag-box"><div class="iti-flag at"></div></div><span class="country-name">Austria (Österreich)</span><span class="dial-code">+43</span></li><li class="country" data-dial-code="994" data-country-code="az"><div class="flag-box"><div class="iti-flag az"></div></div><span class="country-name">Azerbaijan (Azərbaycan)</span><span class="dial-code">+994</span></li><li class="country" data-dial-code="1242" data-country-code="bs"><div class="flag-box"><div class="iti-flag bs"></div></div><span class="country-name">Bahamas</span><span class="dial-code">+1242</span></li><li class="country" data-dial-code="973" data-country-code="bh"><div class="flag-box"><div class="iti-flag bh"></div></div><span class="country-name">Bahrain (‫البحرين‬‎)</span><span class="dial-code">+973</span></li><li class="country" data-dial-code="880" data-country-code="bd"><div class="flag-box"><div class="iti-flag bd"></div></div><span class="country-name">Bangladesh (বাংলাদেশ)</span><span class="dial-code">+880</span></li><li class="country" data-dial-code="1246" data-country-code="bb"><div class="flag-box"><div class="iti-flag bb"></div></div><span class="country-name">Barbados</span><span class="dial-code">+1246</span></li><li class="country" data-dial-code="375" data-country-code="by"><div class="flag-box"><div class="iti-flag by"></div></div><span class="country-name">Belarus (Беларусь)</span><span class="dial-code">+375</span></li><li class="country" data-dial-code="32" data-country-code="be"><div class="flag-box"><div class="iti-flag be"></div></div><span class="country-name">Belgium (België)</span><span class="dial-code">+32</span></li><li class="country" data-dial-code="501" data-country-code="bz"><div class="flag-box"><div class="iti-flag bz"></div></div><span class="country-name">Belize</span><span class="dial-code">+501</span></li><li class="country" data-dial-code="229" data-country-code="bj"><div class="flag-box"><div class="iti-flag bj"></div></div><span class="country-name">Benin (Bénin)</span><span class="dial-code">+229</span></li><li class="country" data-dial-code="1441" data-country-code="bm"><div class="flag-box"><div class="iti-flag bm"></div></div><span class="country-name">Bermuda</span><span class="dial-code">+1441</span></li><li class="country" data-dial-code="975" data-country-code="bt"><div class="flag-box"><div class="iti-flag bt"></div></div><span class="country-name">Bhutan (འབྲུག)</span><span class="dial-code">+975</span></li><li class="country" data-dial-code="591" data-country-code="bo"><div class="flag-box"><div class="iti-flag bo"></div></div><span class="country-name">Bolivia</span><span class="dial-code">+591</span></li><li class="country" data-dial-code="387" data-country-code="ba"><div class="flag-box"><div class="iti-flag ba"></div></div><span class="country-name">Bosnia and Herzegovina (Босна и Херцеговина)</span><span class="dial-code">+387</span></li><li class="country" data-dial-code="267" data-country-code="bw"><div class="flag-box"><div class="iti-flag bw"></div></div><span class="country-name">Botswana</span><span class="dial-code">+267</span></li><li class="country" data-dial-code="55" data-country-code="br"><div class="flag-box"><div class="iti-flag br"></div></div><span class="country-name">Brazil (Brasil)</span><span class="dial-code">+55</span></li><li class="country" data-dial-code="246" data-country-code="io"><div class="flag-box"><div class="iti-flag io"></div></div><span class="country-name">British Indian Ocean Territory</span><span class="dial-code">+246</span></li><li class="country" data-dial-code="1284" data-country-code="vg"><div class="flag-box"><div class="iti-flag vg"></div></div><span class="country-name">British Virgin Islands</span><span class="dial-code">+1284</span></li><li class="country" data-dial-code="673" data-country-code="bn"><div class="flag-box"><div class="iti-flag bn"></div></div><span class="country-name">Brunei</span><span class="dial-code">+673</span></li><li class="country" data-dial-code="359" data-country-code="bg"><div class="flag-box"><div class="iti-flag bg"></div></div><span class="country-name">Bulgaria (България)</span><span class="dial-code">+359</span></li><li class="country" data-dial-code="226" data-country-code="bf"><div class="flag-box"><div class="iti-flag bf"></div></div><span class="country-name">Burkina Faso</span><span class="dial-code">+226</span></li><li class="country" data-dial-code="257" data-country-code="bi"><div class="flag-box"><div class="iti-flag bi"></div></div><span class="country-name">Burundi (Uburundi)</span><span class="dial-code">+257</span></li><li class="country" data-dial-code="855" data-country-code="kh"><div class="flag-box"><div class="iti-flag kh"></div></div><span class="country-name">Cambodia (កម្ពុជា)</span><span class="dial-code">+855</span></li><li class="country" data-dial-code="237" data-country-code="cm"><div class="flag-box"><div class="iti-flag cm"></div></div><span class="country-name">Cameroon (Cameroun)</span><span class="dial-code">+237</span></li><li class="country" data-dial-code="1" data-country-code="ca"><div class="flag-box"><div class="iti-flag ca"></div></div><span class="country-name">Canada</span><span class="dial-code">+1</span></li><li class="country" data-dial-code="238" data-country-code="cv"><div class="flag-box"><div class="iti-flag cv"></div></div><span class="country-name">Cape Verde (Kabu Verdi)</span><span class="dial-code">+238</span></li><li class="country" data-dial-code="599" data-country-code="bq"><div class="flag-box"><div class="iti-flag bq"></div></div><span class="country-name">Caribbean Netherlands</span><span class="dial-code">+599</span></li><li class="country" data-dial-code="1345" data-country-code="ky"><div class="flag-box"><div class="iti-flag ky"></div></div><span class="country-name">Cayman Islands</span><span class="dial-code">+1345</span></li><li class="country" data-dial-code="236" data-country-code="cf"><div class="flag-box"><div class="iti-flag cf"></div></div><span class="country-name">Central African Republic (République centrafricaine)</span><span class="dial-code">+236</span></li><li class="country" data-dial-code="235" data-country-code="td"><div class="flag-box"><div class="iti-flag td"></div></div><span class="country-name">Chad (Tchad)</span><span class="dial-code">+235</span></li><li class="country" data-dial-code="56" data-country-code="cl"><div class="flag-box"><div class="iti-flag cl"></div></div><span class="country-name">Chile</span><span class="dial-code">+56</span></li><li class="country" data-dial-code="86" data-country-code="cn"><div class="flag-box"><div class="iti-flag cn"></div></div><span class="country-name">China (中国)</span><span class="dial-code">+86</span></li><li class="country" data-dial-code="61" data-country-code="cx"><div class="flag-box"><div class="iti-flag cx"></div></div><span class="country-name">Christmas Island</span><span class="dial-code">+61</span></li><li class="country" data-dial-code="61" data-country-code="cc"><div class="flag-box"><div class="iti-flag cc"></div></div><span class="country-name">Cocos (Keeling) Islands</span><span class="dial-code">+61</span></li><li class="country" data-dial-code="57" data-country-code="co"><div class="flag-box"><div class="iti-flag co"></div></div><span class="country-name">Colombia</span><span class="dial-code">+57</span></li><li class="country" data-dial-code="269" data-country-code="km"><div class="flag-box"><div class="iti-flag km"></div></div><span class="country-name">Comoros (‫جزر القمر‬‎)</span><span class="dial-code">+269</span></li><li class="country" data-dial-code="243" data-country-code="cd"><div class="flag-box"><div class="iti-flag cd"></div></div><span class="country-name">Congo (DRC) (Jamhuri ya Kidemokrasia ya Kongo)</span><span class="dial-code">+243</span></li><li class="country" data-dial-code="242" data-country-code="cg"><div class="flag-box"><div class="iti-flag cg"></div></div><span class="country-name">Congo (Republic) (Congo-Brazzaville)</span><span class="dial-code">+242</span></li><li class="country" data-dial-code="682" data-country-code="ck"><div class="flag-box"><div class="iti-flag ck"></div></div><span class="country-name">Cook Islands</span><span class="dial-code">+682</span></li><li class="country" data-dial-code="506" data-country-code="cr"><div class="flag-box"><div class="iti-flag cr"></div></div><span class="country-name">Costa Rica</span><span class="dial-code">+506</span></li><li class="country" data-dial-code="225" data-country-code="ci"><div class="flag-box"><div class="iti-flag ci"></div></div><span class="country-name">Côte d’Ivoire</span><span class="dial-code">+225</span></li><li class="country" data-dial-code="385" data-country-code="hr"><div class="flag-box"><div class="iti-flag hr"></div></div><span class="country-name">Croatia (Hrvatska)</span><span class="dial-code">+385</span></li><li class="country" data-dial-code="53" data-country-code="cu"><div class="flag-box"><div class="iti-flag cu"></div></div><span class="country-name">Cuba</span><span class="dial-code">+53</span></li><li class="country" data-dial-code="599" data-country-code="cw"><div class="flag-box"><div class="iti-flag cw"></div></div><span class="country-name">Curaçao</span><span class="dial-code">+599</span></li><li class="country" data-dial-code="357" data-country-code="cy"><div class="flag-box"><div class="iti-flag cy"></div></div><span class="country-name">Cyprus (Κύπρος)</span><span class="dial-code">+357</span></li><li class="country" data-dial-code="420" data-country-code="cz"><div class="flag-box"><div class="iti-flag cz"></div></div><span class="country-name">Czech Republic (Česká republika)</span><span class="dial-code">+420</span></li><li class="country" data-dial-code="45" data-country-code="dk"><div class="flag-box"><div class="iti-flag dk"></div></div><span class="country-name">Denmark (Danmark)</span><span class="dial-code">+45</span></li><li class="country" data-dial-code="253" data-country-code="dj"><div class="flag-box"><div class="iti-flag dj"></div></div><span class="country-name">Djibouti</span><span class="dial-code">+253</span></li><li class="country" data-dial-code="1767" data-country-code="dm"><div class="flag-box"><div class="iti-flag dm"></div></div><span class="country-name">Dominica</span><span class="dial-code">+1767</span></li><li class="country" data-dial-code="1" data-country-code="do"><div class="flag-box"><div class="iti-flag do"></div></div><span class="country-name">Dominican Republic (República Dominicana)</span><span class="dial-code">+1</span></li><li class="country" data-dial-code="593" data-country-code="ec"><div class="flag-box"><div class="iti-flag ec"></div></div><span class="country-name">Ecuador</span><span class="dial-code">+593</span></li><li class="country" data-dial-code="20" data-country-code="eg"><div class="flag-box"><div class="iti-flag eg"></div></div><span class="country-name">Egypt (‫مصر‬‎)</span><span class="dial-code">+20</span></li><li class="country" data-dial-code="503" data-country-code="sv"><div class="flag-box"><div class="iti-flag sv"></div></div><span class="country-name">El Salvador</span><span class="dial-code">+503</span></li><li class="country" data-dial-code="240" data-country-code="gq"><div class="flag-box"><div class="iti-flag gq"></div></div><span class="country-name">Equatorial Guinea (Guinea Ecuatorial)</span><span class="dial-code">+240</span></li><li class="country" data-dial-code="291" data-country-code="er"><div class="flag-box"><div class="iti-flag er"></div></div><span class="country-name">Eritrea</span><span class="dial-code">+291</span></li><li class="country" data-dial-code="372" data-country-code="ee"><div class="flag-box"><div class="iti-flag ee"></div></div><span class="country-name">Estonia (Eesti)</span><span class="dial-code">+372</span></li><li class="country" data-dial-code="251" data-country-code="et"><div class="flag-box"><div class="iti-flag et"></div></div><span class="country-name">Ethiopia</span><span class="dial-code">+251</span></li><li class="country" data-dial-code="500" data-country-code="fk"><div class="flag-box"><div class="iti-flag fk"></div></div><span class="country-name">Falkland Islands (Islas Malvinas)</span><span class="dial-code">+500</span></li><li class="country" data-dial-code="298" data-country-code="fo"><div class="flag-box"><div class="iti-flag fo"></div></div><span class="country-name">Faroe Islands (Føroyar)</span><span class="dial-code">+298</span></li><li class="country" data-dial-code="679" data-country-code="fj"><div class="flag-box"><div class="iti-flag fj"></div></div><span class="country-name">Fiji</span><span class="dial-code">+679</span></li><li class="country" data-dial-code="358" data-country-code="fi"><div class="flag-box"><div class="iti-flag fi"></div></div><span class="country-name">Finland (Suomi)</span><span class="dial-code">+358</span></li><li class="country" data-dial-code="33" data-country-code="fr"><div class="flag-box"><div class="iti-flag fr"></div></div><span class="country-name">France</span><span class="dial-code">+33</span></li><li class="country" data-dial-code="594" data-country-code="gf"><div class="flag-box"><div class="iti-flag gf"></div></div><span class="country-name">French Guiana (Guyane française)</span><span class="dial-code">+594</span></li><li class="country" data-dial-code="689" data-country-code="pf"><div class="flag-box"><div class="iti-flag pf"></div></div><span class="country-name">French Polynesia (Polynésie française)</span><span class="dial-code">+689</span></li><li class="country" data-dial-code="241" data-country-code="ga"><div class="flag-box"><div class="iti-flag ga"></div></div><span class="country-name">Gabon</span><span class="dial-code">+241</span></li><li class="country" data-dial-code="220" data-country-code="gm"><div class="flag-box"><div class="iti-flag gm"></div></div><span class="country-name">Gambia</span><span class="dial-code">+220</span></li><li class="country" data-dial-code="995" data-country-code="ge"><div class="flag-box"><div class="iti-flag ge"></div></div><span class="country-name">Georgia (საქართველო)</span><span class="dial-code">+995</span></li><li class="country" data-dial-code="49" data-country-code="de"><div class="flag-box"><div class="iti-flag de"></div></div><span class="country-name">Germany (Deutschland)</span><span class="dial-code">+49</span></li><li class="country" data-dial-code="233" data-country-code="gh"><div class="flag-box"><div class="iti-flag gh"></div></div><span class="country-name">Ghana (Gaana)</span><span class="dial-code">+233</span></li><li class="country" data-dial-code="350" data-country-code="gi"><div class="flag-box"><div class="iti-flag gi"></div></div><span class="country-name">Gibraltar</span><span class="dial-code">+350</span></li><li class="country" data-dial-code="30" data-country-code="gr"><div class="flag-box"><div class="iti-flag gr"></div></div><span class="country-name">Greece (Ελλάδα)</span><span class="dial-code">+30</span></li><li class="country" data-dial-code="299" data-country-code="gl"><div class="flag-box"><div class="iti-flag gl"></div></div><span class="country-name">Greenland (Kalaallit Nunaat)</span><span class="dial-code">+299</span></li><li class="country" data-dial-code="1473" data-country-code="gd"><div class="flag-box"><div class="iti-flag gd"></div></div><span class="country-name">Grenada</span><span class="dial-code">+1473</span></li><li class="country" data-dial-code="590" data-country-code="gp"><div class="flag-box"><div class="iti-flag gp"></div></div><span class="country-name">Guadeloupe</span><span class="dial-code">+590</span></li><li class="country" data-dial-code="1671" data-country-code="gu"><div class="flag-box"><div class="iti-flag gu"></div></div><span class="country-name">Guam</span><span class="dial-code">+1671</span></li><li class="country" data-dial-code="502" data-country-code="gt"><div class="flag-box"><div class="iti-flag gt"></div></div><span class="country-name">Guatemala</span><span class="dial-code">+502</span></li><li class="country" data-dial-code="44" data-country-code="gg"><div class="flag-box"><div class="iti-flag gg"></div></div><span class="country-name">Guernsey</span><span class="dial-code">+44</span></li><li class="country" data-dial-code="224" data-country-code="gn"><div class="flag-box"><div class="iti-flag gn"></div></div><span class="country-name">Guinea (Guinée)</span><span class="dial-code">+224</span></li><li class="country" data-dial-code="245" data-country-code="gw"><div class="flag-box"><div class="iti-flag gw"></div></div><span class="country-name">Guinea-Bissau (Guiné Bissau)</span><span class="dial-code">+245</span></li><li class="country" data-dial-code="592" data-country-code="gy"><div class="flag-box"><div class="iti-flag gy"></div></div><span class="country-name">Guyana</span><span class="dial-code">+592</span></li><li class="country" data-dial-code="509" data-country-code="ht"><div class="flag-box"><div class="iti-flag ht"></div></div><span class="country-name">Haiti</span><span class="dial-code">+509</span></li><li class="country" data-dial-code="504" data-country-code="hn"><div class="flag-box"><div class="iti-flag hn"></div></div><span class="country-name">Honduras</span><span class="dial-code">+504</span></li><li class="country" data-dial-code="852" data-country-code="hk"><div class="flag-box"><div class="iti-flag hk"></div></div><span class="country-name">Hong Kong (香港)</span><span class="dial-code">+852</span></li><li class="country" data-dial-code="36" data-country-code="hu"><div class="flag-box"><div class="iti-flag hu"></div></div><span class="country-name">Hungary (Magyarország)</span><span class="dial-code">+36</span></li><li class="country" data-dial-code="354" data-country-code="is"><div class="flag-box"><div class="iti-flag is"></div></div><span class="country-name">Iceland (Ísland)</span><span class="dial-code">+354</span></li><li class="country" data-dial-code="91" data-country-code="in"><div class="flag-box"><div class="iti-flag in"></div></div><span class="country-name">India (भारत)</span><span class="dial-code">+91</span></li><li class="country" data-dial-code="62" data-country-code="id"><div class="flag-box"><div class="iti-flag id"></div></div><span class="country-name">Indonesia</span><span class="dial-code">+62</span></li><li class="country" data-dial-code="98" data-country-code="ir"><div class="flag-box"><div class="iti-flag ir"></div></div><span class="country-name">Iran (‫ایران‬‎)</span><span class="dial-code">+98</span></li><li class="country" data-dial-code="964" data-country-code="iq"><div class="flag-box"><div class="iti-flag iq"></div></div><span class="country-name">Iraq (‫العراق‬‎)</span><span class="dial-code">+964</span></li><li class="country" data-dial-code="353" data-country-code="ie"><div class="flag-box"><div class="iti-flag ie"></div></div><span class="country-name">Ireland</span><span class="dial-code">+353</span></li><li class="country" data-dial-code="44" data-country-code="im"><div class="flag-box"><div class="iti-flag im"></div></div><span class="country-name">Isle of Man</span><span class="dial-code">+44</span></li><li class="country" data-dial-code="972" data-country-code="il"><div class="flag-box"><div class="iti-flag il"></div></div><span class="country-name">Israel (‫ישראל‬‎)</span><span class="dial-code">+972</span></li><li class="country" data-dial-code="39" data-country-code="it"><div class="flag-box"><div class="iti-flag it"></div></div><span class="country-name">Italy (Italia)</span><span class="dial-code">+39</span></li><li class="country" data-dial-code="1876" data-country-code="jm"><div class="flag-box"><div class="iti-flag jm"></div></div><span class="country-name">Jamaica</span><span class="dial-code">+1876</span></li><li class="country" data-dial-code="81" data-country-code="jp"><div class="flag-box"><div class="iti-flag jp"></div></div><span class="country-name">Japan (日本)</span><span class="dial-code">+81</span></li><li class="country" data-dial-code="44" data-country-code="je"><div class="flag-box"><div class="iti-flag je"></div></div><span class="country-name">Jersey</span><span class="dial-code">+44</span></li><li class="country" data-dial-code="962" data-country-code="jo"><div class="flag-box"><div class="iti-flag jo"></div></div><span class="country-name">Jordan (‫الأردن‬‎)</span><span class="dial-code">+962</span></li><li class="country" data-dial-code="7" data-country-code="kz"><div class="flag-box"><div class="iti-flag kz"></div></div><span class="country-name">Kazakhstan (Казахстан)</span><span class="dial-code">+7</span></li><li class="country" data-dial-code="254" data-country-code="ke"><div class="flag-box"><div class="iti-flag ke"></div></div><span class="country-name">Kenya</span><span class="dial-code">+254</span></li><li class="country" data-dial-code="686" data-country-code="ki"><div class="flag-box"><div class="iti-flag ki"></div></div><span class="country-name">Kiribati</span><span class="dial-code">+686</span></li><li class="country" data-dial-code="383" data-country-code="xk"><div class="flag-box"><div class="iti-flag xk"></div></div><span class="country-name">Kosovo</span><span class="dial-code">+383</span></li><li class="country" data-dial-code="965" data-country-code="kw"><div class="flag-box"><div class="iti-flag kw"></div></div><span class="country-name">Kuwait (‫الكويت‬‎)</span><span class="dial-code">+965</span></li><li class="country" data-dial-code="996" data-country-code="kg"><div class="flag-box"><div class="iti-flag kg"></div></div><span class="country-name">Kyrgyzstan (Кыргызстан)</span><span class="dial-code">+996</span></li><li class="country" data-dial-code="856" data-country-code="la"><div class="flag-box"><div class="iti-flag la"></div></div><span class="country-name">Laos (ລາວ)</span><span class="dial-code">+856</span></li><li class="country" data-dial-code="371" data-country-code="lv"><div class="flag-box"><div class="iti-flag lv"></div></div><span class="country-name">Latvia (Latvija)</span><span class="dial-code">+371</span></li><li class="country" data-dial-code="961" data-country-code="lb"><div class="flag-box"><div class="iti-flag lb"></div></div><span class="country-name">Lebanon (‫لبنان‬‎)</span><span class="dial-code">+961</span></li><li class="country" data-dial-code="266" data-country-code="ls"><div class="flag-box"><div class="iti-flag ls"></div></div><span class="country-name">Lesotho</span><span class="dial-code">+266</span></li><li class="country" data-dial-code="231" data-country-code="lr"><div class="flag-box"><div class="iti-flag lr"></div></div><span class="country-name">Liberia</span><span class="dial-code">+231</span></li><li class="country" data-dial-code="218" data-country-code="ly"><div class="flag-box"><div class="iti-flag ly"></div></div><span class="country-name">Libya (‫ليبيا‬‎)</span><span class="dial-code">+218</span></li><li class="country" data-dial-code="423" data-country-code="li"><div class="flag-box"><div class="iti-flag li"></div></div><span class="country-name">Liechtenstein</span><span class="dial-code">+423</span></li><li class="country" data-dial-code="370" data-country-code="lt"><div class="flag-box"><div class="iti-flag lt"></div></div><span class="country-name">Lithuania (Lietuva)</span><span class="dial-code">+370</span></li><li class="country" data-dial-code="352" data-country-code="lu"><div class="flag-box"><div class="iti-flag lu"></div></div><span class="country-name">Luxembourg</span><span class="dial-code">+352</span></li><li class="country" data-dial-code="853" data-country-code="mo"><div class="flag-box"><div class="iti-flag mo"></div></div><span class="country-name">Macau (澳門)</span><span class="dial-code">+853</span></li><li class="country" data-dial-code="389" data-country-code="mk"><div class="flag-box"><div class="iti-flag mk"></div></div><span class="country-name">Macedonia (FYROM) (Македонија)</span><span class="dial-code">+389</span></li><li class="country" data-dial-code="261" data-country-code="mg"><div class="flag-box"><div class="iti-flag mg"></div></div><span class="country-name">Madagascar (Madagasikara)</span><span class="dial-code">+261</span></li><li class="country" data-dial-code="265" data-country-code="mw"><div class="flag-box"><div class="iti-flag mw"></div></div><span class="country-name">Malawi</span><span class="dial-code">+265</span></li><li class="country" data-dial-code="60" data-country-code="my"><div class="flag-box"><div class="iti-flag my"></div></div><span class="country-name">Malaysia</span><span class="dial-code">+60</span></li><li class="country" data-dial-code="960" data-country-code="mv"><div class="flag-box"><div class="iti-flag mv"></div></div><span class="country-name">Maldives</span><span class="dial-code">+960</span></li><li class="country" data-dial-code="223" data-country-code="ml"><div class="flag-box"><div class="iti-flag ml"></div></div><span class="country-name">Mali</span><span class="dial-code">+223</span></li><li class="country" data-dial-code="356" data-country-code="mt"><div class="flag-box"><div class="iti-flag mt"></div></div><span class="country-name">Malta</span><span class="dial-code">+356</span></li><li class="country" data-dial-code="692" data-country-code="mh"><div class="flag-box"><div class="iti-flag mh"></div></div><span class="country-name">Marshall Islands</span><span class="dial-code">+692</span></li><li class="country" data-dial-code="596" data-country-code="mq"><div class="flag-box"><div class="iti-flag mq"></div></div><span class="country-name">Martinique</span><span class="dial-code">+596</span></li><li class="country" data-dial-code="222" data-country-code="mr"><div class="flag-box"><div class="iti-flag mr"></div></div><span class="country-name">Mauritania (‫موريتانيا‬‎)</span><span class="dial-code">+222</span></li><li class="country" data-dial-code="230" data-country-code="mu"><div class="flag-box"><div class="iti-flag mu"></div></div><span class="country-name">Mauritius (Moris)</span><span class="dial-code">+230</span></li><li class="country" data-dial-code="262" data-country-code="yt"><div class="flag-box"><div class="iti-flag yt"></div></div><span class="country-name">Mayotte</span><span class="dial-code">+262</span></li><li class="country" data-dial-code="52" data-country-code="mx"><div class="flag-box"><div class="iti-flag mx"></div></div><span class="country-name">Mexico (México)</span><span class="dial-code">+52</span></li><li class="country" data-dial-code="691" data-country-code="fm"><div class="flag-box"><div class="iti-flag fm"></div></div><span class="country-name">Micronesia</span><span class="dial-code">+691</span></li><li class="country" data-dial-code="373" data-country-code="md"><div class="flag-box"><div class="iti-flag md"></div></div><span class="country-name">Moldova (Republica Moldova)</span><span class="dial-code">+373</span></li><li class="country" data-dial-code="377" data-country-code="mc"><div class="flag-box"><div class="iti-flag mc"></div></div><span class="country-name">Monaco</span><span class="dial-code">+377</span></li><li class="country" data-dial-code="976" data-country-code="mn"><div class="flag-box"><div class="iti-flag mn"></div></div><span class="country-name">Mongolia (Монгол)</span><span class="dial-code">+976</span></li><li class="country" data-dial-code="382" data-country-code="me"><div class="flag-box"><div class="iti-flag me"></div></div><span class="country-name">Montenegro (Crna Gora)</span><span class="dial-code">+382</span></li><li class="country" data-dial-code="1664" data-country-code="ms"><div class="flag-box"><div class="iti-flag ms"></div></div><span class="country-name">Montserrat</span><span class="dial-code">+1664</span></li><li class="country" data-dial-code="212" data-country-code="ma"><div class="flag-box"><div class="iti-flag ma"></div></div><span class="country-name">Morocco (‫المغرب‬‎)</span><span class="dial-code">+212</span></li><li class="country" data-dial-code="258" data-country-code="mz"><div class="flag-box"><div class="iti-flag mz"></div></div><span class="country-name">Mozambique (Moçambique)</span><span class="dial-code">+258</span></li><li class="country" data-dial-code="95" data-country-code="mm"><div class="flag-box"><div class="iti-flag mm"></div></div><span class="country-name">Myanmar (Burma) (မြန်မာ)</span><span class="dial-code">+95</span></li><li class="country" data-dial-code="264" data-country-code="na"><div class="flag-box"><div class="iti-flag na"></div></div><span class="country-name">Namibia (Namibië)</span><span class="dial-code">+264</span></li><li class="country" data-dial-code="674" data-country-code="nr"><div class="flag-box"><div class="iti-flag nr"></div></div><span class="country-name">Nauru</span><span class="dial-code">+674</span></li><li class="country" data-dial-code="977" data-country-code="np"><div class="flag-box"><div class="iti-flag np"></div></div><span class="country-name">Nepal (नेपाल)</span><span class="dial-code">+977</span></li><li class="country" data-dial-code="31" data-country-code="nl"><div class="flag-box"><div class="iti-flag nl"></div></div><span class="country-name">Netherlands (Nederland)</span><span class="dial-code">+31</span></li><li class="country" data-dial-code="687" data-country-code="nc"><div class="flag-box"><div class="iti-flag nc"></div></div><span class="country-name">New Caledonia (Nouvelle-Calédonie)</span><span class="dial-code">+687</span></li><li class="country" data-dial-code="64" data-country-code="nz"><div class="flag-box"><div class="iti-flag nz"></div></div><span class="country-name">New Zealand</span><span class="dial-code">+64</span></li><li class="country" data-dial-code="505" data-country-code="ni"><div class="flag-box"><div class="iti-flag ni"></div></div><span class="country-name">Nicaragua</span><span class="dial-code">+505</span></li><li class="country" data-dial-code="227" data-country-code="ne"><div class="flag-box"><div class="iti-flag ne"></div></div><span class="country-name">Niger (Nijar)</span><span class="dial-code">+227</span></li><li class="country" data-dial-code="234" data-country-code="ng"><div class="flag-box"><div class="iti-flag ng"></div></div><span class="country-name">Nigeria</span><span class="dial-code">+234</span></li><li class="country" data-dial-code="683" data-country-code="nu"><div class="flag-box"><div class="iti-flag nu"></div></div><span class="country-name">Niue</span><span class="dial-code">+683</span></li><li class="country" data-dial-code="672" data-country-code="nf"><div class="flag-box"><div class="iti-flag nf"></div></div><span class="country-name">Norfolk Island</span><span class="dial-code">+672</span></li><li class="country" data-dial-code="850" data-country-code="kp"><div class="flag-box"><div class="iti-flag kp"></div></div><span class="country-name">North Korea (조선 민주주의 인민 공화국)</span><span class="dial-code">+850</span></li><li class="country" data-dial-code="1670" data-country-code="mp"><div class="flag-box"><div class="iti-flag mp"></div></div><span class="country-name">Northern Mariana Islands</span><span class="dial-code">+1670</span></li><li class="country" data-dial-code="47" data-country-code="no"><div class="flag-box"><div class="iti-flag no"></div></div><span class="country-name">Norway (Norge)</span><span class="dial-code">+47</span></li><li class="country" data-dial-code="968" data-country-code="om"><div class="flag-box"><div class="iti-flag om"></div></div><span class="country-name">Oman (‫عُمان‬‎)</span><span class="dial-code">+968</span></li><li class="country" data-dial-code="92" data-country-code="pk"><div class="flag-box"><div class="iti-flag pk"></div></div><span class="country-name">Pakistan (‫پاکستان‬‎)</span><span class="dial-code">+92</span></li><li class="country" data-dial-code="680" data-country-code="pw"><div class="flag-box"><div class="iti-flag pw"></div></div><span class="country-name">Palau</span><span class="dial-code">+680</span></li><li class="country" data-dial-code="970" data-country-code="ps"><div class="flag-box"><div class="iti-flag ps"></div></div><span class="country-name">Palestine (‫فلسطين‬‎)</span><span class="dial-code">+970</span></li><li class="country" data-dial-code="507" data-country-code="pa"><div class="flag-box"><div class="iti-flag pa"></div></div><span class="country-name">Panama (Panamá)</span><span class="dial-code">+507</span></li><li class="country" data-dial-code="675" data-country-code="pg"><div class="flag-box"><div class="iti-flag pg"></div></div><span class="country-name">Papua New Guinea</span><span class="dial-code">+675</span></li><li class="country" data-dial-code="595" data-country-code="py"><div class="flag-box"><div class="iti-flag py"></div></div><span class="country-name">Paraguay</span><span class="dial-code">+595</span></li><li class="country" data-dial-code="51" data-country-code="pe"><div class="flag-box"><div class="iti-flag pe"></div></div><span class="country-name">Peru (Perú)</span><span class="dial-code">+51</span></li><li class="country" data-dial-code="63" data-country-code="ph"><div class="flag-box"><div class="iti-flag ph"></div></div><span class="country-name">Philippines</span><span class="dial-code">+63</span></li><li class="country" data-dial-code="48" data-country-code="pl"><div class="flag-box"><div class="iti-flag pl"></div></div><span class="country-name">Poland (Polska)</span><span class="dial-code">+48</span></li><li class="country" data-dial-code="351" data-country-code="pt"><div class="flag-box"><div class="iti-flag pt"></div></div><span class="country-name">Portugal</span><span class="dial-code">+351</span></li><li class="country" data-dial-code="1" data-country-code="pr"><div class="flag-box"><div class="iti-flag pr"></div></div><span class="country-name">Puerto Rico</span><span class="dial-code">+1</span></li><li class="country" data-dial-code="974" data-country-code="qa"><div class="flag-box"><div class="iti-flag qa"></div></div><span class="country-name">Qatar (‫قطر‬‎)</span><span class="dial-code">+974</span></li><li class="country" data-dial-code="262" data-country-code="re"><div class="flag-box"><div class="iti-flag re"></div></div><span class="country-name">Réunion (La Réunion)</span><span class="dial-code">+262</span></li><li class="country" data-dial-code="40" data-country-code="ro"><div class="flag-box"><div class="iti-flag ro"></div></div><span class="country-name">Romania (România)</span><span class="dial-code">+40</span></li><li class="country" data-dial-code="7" data-country-code="ru"><div class="flag-box"><div class="iti-flag ru"></div></div><span class="country-name">Russia (Россия)</span><span class="dial-code">+7</span></li><li class="country" data-dial-code="250" data-country-code="rw"><div class="flag-box"><div class="iti-flag rw"></div></div><span class="country-name">Rwanda</span><span class="dial-code">+250</span></li><li class="country" data-dial-code="590" data-country-code="bl"><div class="flag-box"><div class="iti-flag bl"></div></div><span class="country-name">Saint Barthélemy (Saint-Barthélemy)</span><span class="dial-code">+590</span></li><li class="country" data-dial-code="290" data-country-code="sh"><div class="flag-box"><div class="iti-flag sh"></div></div><span class="country-name">Saint Helena</span><span class="dial-code">+290</span></li><li class="country" data-dial-code="1869" data-country-code="kn"><div class="flag-box"><div class="iti-flag kn"></div></div><span class="country-name">Saint Kitts and Nevis</span><span class="dial-code">+1869</span></li><li class="country" data-dial-code="1758" data-country-code="lc"><div class="flag-box"><div class="iti-flag lc"></div></div><span class="country-name">Saint Lucia</span><span class="dial-code">+1758</span></li><li class="country" data-dial-code="590" data-country-code="mf"><div class="flag-box"><div class="iti-flag mf"></div></div><span class="country-name">Saint Martin (Saint-Martin (partie française))</span><span class="dial-code">+590</span></li><li class="country" data-dial-code="508" data-country-code="pm"><div class="flag-box"><div class="iti-flag pm"></div></div><span class="country-name">Saint Pierre and Miquelon (Saint-Pierre-et-Miquelon)</span><span class="dial-code">+508</span></li><li class="country" data-dial-code="1784" data-country-code="vc"><div class="flag-box"><div class="iti-flag vc"></div></div><span class="country-name">Saint Vincent and the Grenadines</span><span class="dial-code">+1784</span></li><li class="country" data-dial-code="685" data-country-code="ws"><div class="flag-box"><div class="iti-flag ws"></div></div><span class="country-name">Samoa</span><span class="dial-code">+685</span></li><li class="country" data-dial-code="378" data-country-code="sm"><div class="flag-box"><div class="iti-flag sm"></div></div><span class="country-name">San Marino</span><span class="dial-code">+378</span></li><li class="country" data-dial-code="239" data-country-code="st"><div class="flag-box"><div class="iti-flag st"></div></div><span class="country-name">São Tomé and Príncipe (São Tomé e Príncipe)</span><span class="dial-code">+239</span></li><li class="country" data-dial-code="966" data-country-code="sa"><div class="flag-box"><div class="iti-flag sa"></div></div><span class="country-name">Saudi Arabia (‫المملكة العربية السعودية‬‎)</span><span class="dial-code">+966</span></li><li class="country" data-dial-code="221" data-country-code="sn"><div class="flag-box"><div class="iti-flag sn"></div></div><span class="country-name">Senegal (Sénégal)</span><span class="dial-code">+221</span></li><li class="country" data-dial-code="381" data-country-code="rs"><div class="flag-box"><div class="iti-flag rs"></div></div><span class="country-name">Serbia (Србија)</span><span class="dial-code">+381</span></li><li class="country" data-dial-code="248" data-country-code="sc"><div class="flag-box"><div class="iti-flag sc"></div></div><span class="country-name">Seychelles</span><span class="dial-code">+248</span></li><li class="country" data-dial-code="232" data-country-code="sl"><div class="flag-box"><div class="iti-flag sl"></div></div><span class="country-name">Sierra Leone</span><span class="dial-code">+232</span></li><li class="country" data-dial-code="65" data-country-code="sg"><div class="flag-box"><div class="iti-flag sg"></div></div><span class="country-name">Singapore</span><span class="dial-code">+65</span></li><li class="country" data-dial-code="1721" data-country-code="sx"><div class="flag-box"><div class="iti-flag sx"></div></div><span class="country-name">Sint Maarten</span><span class="dial-code">+1721</span></li><li class="country" data-dial-code="421" data-country-code="sk"><div class="flag-box"><div class="iti-flag sk"></div></div><span class="country-name">Slovakia (Slovensko)</span><span class="dial-code">+421</span></li><li class="country" data-dial-code="386" data-country-code="si"><div class="flag-box"><div class="iti-flag si"></div></div><span class="country-name">Slovenia (Slovenija)</span><span class="dial-code">+386</span></li><li class="country" data-dial-code="677" data-country-code="sb"><div class="flag-box"><div class="iti-flag sb"></div></div><span class="country-name">Solomon Islands</span><span class="dial-code">+677</span></li><li class="country" data-dial-code="252" data-country-code="so"><div class="flag-box"><div class="iti-flag so"></div></div><span class="country-name">Somalia (Soomaaliya)</span><span class="dial-code">+252</span></li><li class="country" data-dial-code="27" data-country-code="za"><div class="flag-box"><div class="iti-flag za"></div></div><span class="country-name">South Africa</span><span class="dial-code">+27</span></li><li class="country" data-dial-code="82" data-country-code="kr"><div class="flag-box"><div class="iti-flag kr"></div></div><span class="country-name">South Korea (대한민국)</span><span class="dial-code">+82</span></li><li class="country" data-dial-code="211" data-country-code="ss"><div class="flag-box"><div class="iti-flag ss"></div></div><span class="country-name">South Sudan (‫جنوب السودان‬‎)</span><span class="dial-code">+211</span></li><li class="country" data-dial-code="34" data-country-code="es"><div class="flag-box"><div class="iti-flag es"></div></div><span class="country-name">Spain (España)</span><span class="dial-code">+34</span></li><li class="country" data-dial-code="94" data-country-code="lk"><div class="flag-box"><div class="iti-flag lk"></div></div><span class="country-name">Sri Lanka (ශ්‍රී ලංකාව)</span><span class="dial-code">+94</span></li><li class="country" data-dial-code="249" data-country-code="sd"><div class="flag-box"><div class="iti-flag sd"></div></div><span class="country-name">Sudan (‫السودان‬‎)</span><span class="dial-code">+249</span></li><li class="country" data-dial-code="597" data-country-code="sr"><div class="flag-box"><div class="iti-flag sr"></div></div><span class="country-name">Suriname</span><span class="dial-code">+597</span></li><li class="country" data-dial-code="47" data-country-code="sj"><div class="flag-box"><div class="iti-flag sj"></div></div><span class="country-name">Svalbard and Jan Mayen</span><span class="dial-code">+47</span></li><li class="country" data-dial-code="268" data-country-code="sz"><div class="flag-box"><div class="iti-flag sz"></div></div><span class="country-name">Swaziland</span><span class="dial-code">+268</span></li><li class="country" data-dial-code="46" data-country-code="se"><div class="flag-box"><div class="iti-flag se"></div></div><span class="country-name">Sweden (Sverige)</span><span class="dial-code">+46</span></li><li class="country" data-dial-code="41" data-country-code="ch"><div class="flag-box"><div class="iti-flag ch"></div></div><span class="country-name">Switzerland (Schweiz)</span><span class="dial-code">+41</span></li><li class="country" data-dial-code="963" data-country-code="sy"><div class="flag-box"><div class="iti-flag sy"></div></div><span class="country-name">Syria (‫سوريا‬‎)</span><span class="dial-code">+963</span></li><li class="country" data-dial-code="886" data-country-code="tw"><div class="flag-box"><div class="iti-flag tw"></div></div><span class="country-name">Taiwan (台灣)</span><span class="dial-code">+886</span></li><li class="country" data-dial-code="992" data-country-code="tj"><div class="flag-box"><div class="iti-flag tj"></div></div><span class="country-name">Tajikistan</span><span class="dial-code">+992</span></li><li class="country" data-dial-code="255" data-country-code="tz"><div class="flag-box"><div class="iti-flag tz"></div></div><span class="country-name">Tanzania</span><span class="dial-code">+255</span></li><li class="country" data-dial-code="66" data-country-code="th"><div class="flag-box"><div class="iti-flag th"></div></div><span class="country-name">Thailand (ไทย)</span><span class="dial-code">+66</span></li><li class="country" data-dial-code="670" data-country-code="tl"><div class="flag-box"><div class="iti-flag tl"></div></div><span class="country-name">Timor-Leste</span><span class="dial-code">+670</span></li><li class="country" data-dial-code="228" data-country-code="tg"><div class="flag-box"><div class="iti-flag tg"></div></div><span class="country-name">Togo</span><span class="dial-code">+228</span></li><li class="country" data-dial-code="690" data-country-code="tk"><div class="flag-box"><div class="iti-flag tk"></div></div><span class="country-name">Tokelau</span><span class="dial-code">+690</span></li><li class="country" data-dial-code="676" data-country-code="to"><div class="flag-box"><div class="iti-flag to"></div></div><span class="country-name">Tonga</span><span class="dial-code">+676</span></li><li class="country" data-dial-code="1868" data-country-code="tt"><div class="flag-box"><div class="iti-flag tt"></div></div><span class="country-name">Trinidad and Tobago</span><span class="dial-code">+1868</span></li><li class="country" data-dial-code="216" data-country-code="tn"><div class="flag-box"><div class="iti-flag tn"></div></div><span class="country-name">Tunisia (‫تونس‬‎)</span><span class="dial-code">+216</span></li><li class="country" data-dial-code="90" data-country-code="tr"><div class="flag-box"><div class="iti-flag tr"></div></div><span class="country-name">Turkey (Türkiye)</span><span class="dial-code">+90</span></li><li class="country" data-dial-code="993" data-country-code="tm"><div class="flag-box"><div class="iti-flag tm"></div></div><span class="country-name">Turkmenistan</span><span class="dial-code">+993</span></li><li class="country" data-dial-code="1649" data-country-code="tc"><div class="flag-box"><div class="iti-flag tc"></div></div><span class="country-name">Turks and Caicos Islands</span><span class="dial-code">+1649</span></li><li class="country" data-dial-code="688" data-country-code="tv"><div class="flag-box"><div class="iti-flag tv"></div></div><span class="country-name">Tuvalu</span><span class="dial-code">+688</span></li><li class="country" data-dial-code="1340" data-country-code="vi"><div class="flag-box"><div class="iti-flag vi"></div></div><span class="country-name">U.S. Virgin Islands</span><span class="dial-code">+1340</span></li><li class="country" data-dial-code="256" data-country-code="ug"><div class="flag-box"><div class="iti-flag ug"></div></div><span class="country-name">Uganda</span><span class="dial-code">+256</span></li><li class="country" data-dial-code="380" data-country-code="ua"><div class="flag-box"><div class="iti-flag ua"></div></div><span class="country-name">Ukraine (Україна)</span><span class="dial-code">+380</span></li><li class="country" data-dial-code="971" data-country-code="ae"><div class="flag-box"><div class="iti-flag ae"></div></div><span class="country-name">United Arab Emirates (‫الإمارات العربية المتحدة‬‎)</span><span class="dial-code">+971</span></li><li class="country" data-dial-code="44" data-country-code="gb"><div class="flag-box"><div class="iti-flag gb"></div></div><span class="country-name">United Kingdom</span><span class="dial-code">+44</span></li><li class="country" data-dial-code="1" data-country-code="us"><div class="flag-box"><div class="iti-flag us"></div></div><span class="country-name">United States</span><span class="dial-code">+1</span></li><li class="country" data-dial-code="598" data-country-code="uy"><div class="flag-box"><div class="iti-flag uy"></div></div><span class="country-name">Uruguay</span><span class="dial-code">+598</span></li><li class="country" data-dial-code="998" data-country-code="uz"><div class="flag-box"><div class="iti-flag uz"></div></div><span class="country-name">Uzbekistan (Oʻzbekiston)</span><span class="dial-code">+998</span></li><li class="country" data-dial-code="678" data-country-code="vu"><div class="flag-box"><div class="iti-flag vu"></div></div><span class="country-name">Vanuatu</span><span class="dial-code">+678</span></li><li class="country" data-dial-code="39" data-country-code="va"><div class="flag-box"><div class="iti-flag va"></div></div><span class="country-name">Vatican City (Città del Vaticano)</span><span class="dial-code">+39</span></li><li class="country" data-dial-code="58" data-country-code="ve"><div class="flag-box"><div class="iti-flag ve"></div></div><span class="country-name">Venezuela</span><span class="dial-code">+58</span></li><li class="country" data-dial-code="84" data-country-code="vn"><div class="flag-box"><div class="iti-flag vn"></div></div><span class="country-name">Vietnam (Việt Nam)</span><span class="dial-code">+84</span></li><li class="country" data-dial-code="681" data-country-code="wf"><div class="flag-box"><div class="iti-flag wf"></div></div><span class="country-name">Wallis and Futuna</span><span class="dial-code">+681</span></li><li class="country" data-dial-code="212" data-country-code="eh"><div class="flag-box"><div class="iti-flag eh"></div></div><span class="country-name">Western Sahara (‫الصحراء الغربية‬‎)</span><span class="dial-code">+212</span></li><li class="country" data-dial-code="967" data-country-code="ye"><div class="flag-box"><div class="iti-flag ye"></div></div><span class="country-name">Yemen (‫اليمن‬‎)</span><span class="dial-code">+967</span></li><li class="country" data-dial-code="260" data-country-code="zm"><div class="flag-box"><div class="iti-flag zm"></div></div><span class="country-name">Zambia</span><span class="dial-code">+260</span></li><li class="country" data-dial-code="263" data-country-code="zw"><div class="flag-box"><div class="iti-flag zw"></div></div><span class="country-name">Zimbabwe</span><span class="dial-code">+263</span></li><li class="country" data-dial-code="358" data-country-code="ax"><div class="flag-box"><div class="iti-flag ax"></div></div><span class="country-name">Åland Islands</span><span class="dial-code">+358</span></li></ul></div><input type="text" class="form-control required information-text" readonly disabled name="mobile_phone" value="{{ isset($user->mobile_phone) ? $user->mobile_phone : old('mobile_phone') }}" autocomplete="off"></div><span class="input-arrow-right"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.1665 6.99996H12.8332M12.8332 6.99996L6.99984 1.16663M12.8332 6.99996L6.99984 12.8333" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></div>
                                    </div>
									<div class="col-6 pr-0 pl-36 pt-15">
                                        <label for="" class="control-label pt-0">Email</label>
                                        <div class="input_box relative w-100 mt2">
											<span class="input-arrow-right mt2"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.1665 6.99996H12.8332M12.8332 6.99996L6.99984 1.16663M12.8332 6.99996L6.99984 12.8333" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>
                                            <input type="text" readonly disabled name="other_email" value="{{ isset($user->other_email) ? $user->other_email : old('other_email') }}" class="form-control information-text">
                                        </div>
                                    </div>
									<div class="col-6 pl-0 pr-36">
                    				    <label for="" class="control-label pt-0">Contact type</label>
                                        <div class="">
                                            <input type="text" readonly disabled name="contact_type" placeholder="Agency" class="form-control information-text" value="{{ isset($user->contact_type) ? $user->contact_type : old('contact_type')}}" >
                                        </div>
                                    </div>
									<div class="col-6 pl-36 pr-0">
                    				    <label for="" class="control-label pt-0">Instagram Link</label>
                                        <div class="">
                                            <input type="text" readonly disabled name="instagram" value="{{ isset($user->instagram) ? $user->instagram : old('instagram') }}" class="form-control information-text">
                                        </div>
                                    </div>
									<div class="col-6 pl-0 pr-36">
                                        <label for="" class="control-label pt-0">Facebook Link</label>
                                        <div class="">
                                            <input type="text" readonly disabled name="facebook" value="{{ isset($user->facebook) ? $user->facebook : old('facebook') }}" class="form-control information-text">
                                        </div>
                                    </div>
									<div class="col-6 pl-36 pr-0">
                    				    <label for="" class="control-label pt-0">LinkedIN link</label>
                                        <div class="">
                                            <input type="text" readonly disabled name="linkedin" value="{{ isset($user->linkedin) ? $user->linkedin : old('linkedin') }}" class="form-control information-text"  >
                                        </div>
                                    </div>
									<div class="col-6 pl-0 pr-36">
										<div class="input_box relative w-100">
											<label class="control-label pt-0 mb2">Work Phone</label>
										<div class="intl-tel-input allow-dropdown">
										<div class="flag-container">
										<div class="selected-flag" tabindex="0" title="United States: +1">
										<div class="iti-flag us"></div>
										<div class="iti-arrow"></div></div><ul class="country-list hide">
										<li class="country preferred active" data-dial-code="1" data-country-code="us"><div class="flag-box">
										<div class="iti-flag us"></div></div><span class="country-name">United States</span>
										<span class="dial-code">+1</span></li>
										<li class="country preferred" data-dial-code="44" data-country-code="gb">
										<div class="flag-box"><div class="iti-flag gb"></div></div>
										<span class="country-name">United Kingdom</span><span class="dial-code">+44</span></li>
										<li class="divider"></li><li class="country" data-dial-code="93" data-country-code="af">
										<div class="flag-box"><div class="iti-flag af"></div></div><span class="country-name">Afghanistan (‫افغانستان‬‎)</span><span class="dial-code">+93</span></li><li class="country" data-dial-code="355" data-country-code="al"><div class="flag-box"><div class="iti-flag al"></div></div><span class="country-name">Albania (Shqipëri)</span><span class="dial-code">+355</span></li><li class="country" data-dial-code="213" data-country-code="dz"><div class="flag-box"><div class="iti-flag dz"></div></div><span class="country-name">Algeria (‫الجزائر‬‎)</span><span class="dial-code">+213</span></li><li class="country" data-dial-code="1684" data-country-code="as"><div class="flag-box"><div class="iti-flag as"></div></div><span class="country-name">American Samoa</span><span class="dial-code">+1684</span></li><li class="country" data-dial-code="376" data-country-code="ad"><div class="flag-box"><div class="iti-flag ad"></div></div><span class="country-name">Andorra</span><span class="dial-code">+376</span></li><li class="country" data-dial-code="244" data-country-code="ao"><div class="flag-box"><div class="iti-flag ao"></div></div><span class="country-name">Angola</span><span class="dial-code">+244</span></li><li class="country" data-dial-code="1264" data-country-code="ai"><div class="flag-box"><div class="iti-flag ai"></div></div><span class="country-name">Anguilla</span><span class="dial-code">+1264</span></li><li class="country" data-dial-code="1268" data-country-code="ag"><div class="flag-box"><div class="iti-flag ag"></div></div><span class="country-name">Antigua and Barbuda</span><span class="dial-code">+1268</span></li><li class="country" data-dial-code="54" data-country-code="ar"><div class="flag-box"><div class="iti-flag ar"></div></div><span class="country-name">Argentina</span><span class="dial-code">+54</span></li><li class="country" data-dial-code="374" data-country-code="am"><div class="flag-box"><div class="iti-flag am"></div></div><span class="country-name">Armenia (Հայաստան)</span><span class="dial-code">+374</span></li><li class="country" data-dial-code="297" data-country-code="aw"><div class="flag-box"><div class="iti-flag aw"></div></div><span class="country-name">Aruba</span><span class="dial-code">+297</span></li><li class="country" data-dial-code="61" data-country-code="au"><div class="flag-box"><div class="iti-flag au"></div></div><span class="country-name">Australia</span><span class="dial-code">+61</span></li><li class="country" data-dial-code="43" data-country-code="at"><div class="flag-box"><div class="iti-flag at"></div></div><span class="country-name">Austria (Österreich)</span><span class="dial-code">+43</span></li><li class="country" data-dial-code="994" data-country-code="az"><div class="flag-box"><div class="iti-flag az"></div></div><span class="country-name">Azerbaijan (Azərbaycan)</span><span class="dial-code">+994</span></li><li class="country" data-dial-code="1242" data-country-code="bs"><div class="flag-box"><div class="iti-flag bs"></div></div><span class="country-name">Bahamas</span><span class="dial-code">+1242</span></li><li class="country" data-dial-code="973" data-country-code="bh"><div class="flag-box"><div class="iti-flag bh"></div></div><span class="country-name">Bahrain (‫البحرين‬‎)</span><span class="dial-code">+973</span></li><li class="country" data-dial-code="880" data-country-code="bd"><div class="flag-box"><div class="iti-flag bd"></div></div><span class="country-name">Bangladesh (বাংলাদেশ)</span><span class="dial-code">+880</span></li><li class="country" data-dial-code="1246" data-country-code="bb"><div class="flag-box"><div class="iti-flag bb"></div></div><span class="country-name">Barbados</span><span class="dial-code">+1246</span></li><li class="country" data-dial-code="375" data-country-code="by"><div class="flag-box"><div class="iti-flag by"></div></div><span class="country-name">Belarus (Беларусь)</span><span class="dial-code">+375</span></li><li class="country" data-dial-code="32" data-country-code="be"><div class="flag-box"><div class="iti-flag be"></div></div><span class="country-name">Belgium (België)</span><span class="dial-code">+32</span></li><li class="country" data-dial-code="501" data-country-code="bz"><div class="flag-box"><div class="iti-flag bz"></div></div><span class="country-name">Belize</span><span class="dial-code">+501</span></li><li class="country" data-dial-code="229" data-country-code="bj"><div class="flag-box"><div class="iti-flag bj"></div></div><span class="country-name">Benin (Bénin)</span><span class="dial-code">+229</span></li><li class="country" data-dial-code="1441" data-country-code="bm"><div class="flag-box"><div class="iti-flag bm"></div></div><span class="country-name">Bermuda</span><span class="dial-code">+1441</span></li><li class="country" data-dial-code="975" data-country-code="bt"><div class="flag-box"><div class="iti-flag bt"></div></div><span class="country-name">Bhutan (འབྲུག)</span><span class="dial-code">+975</span></li><li class="country" data-dial-code="591" data-country-code="bo"><div class="flag-box"><div class="iti-flag bo"></div></div><span class="country-name">Bolivia</span><span class="dial-code">+591</span></li><li class="country" data-dial-code="387" data-country-code="ba"><div class="flag-box"><div class="iti-flag ba"></div></div><span class="country-name">Bosnia and Herzegovina (Босна и Херцеговина)</span><span class="dial-code">+387</span></li><li class="country" data-dial-code="267" data-country-code="bw"><div class="flag-box"><div class="iti-flag bw"></div></div><span class="country-name">Botswana</span><span class="dial-code">+267</span></li><li class="country" data-dial-code="55" data-country-code="br"><div class="flag-box"><div class="iti-flag br"></div></div><span class="country-name">Brazil (Brasil)</span><span class="dial-code">+55</span></li><li class="country" data-dial-code="246" data-country-code="io"><div class="flag-box"><div class="iti-flag io"></div></div><span class="country-name">British Indian Ocean Territory</span><span class="dial-code">+246</span></li><li class="country" data-dial-code="1284" data-country-code="vg"><div class="flag-box"><div class="iti-flag vg"></div></div><span class="country-name">British Virgin Islands</span><span class="dial-code">+1284</span></li><li class="country" data-dial-code="673" data-country-code="bn"><div class="flag-box"><div class="iti-flag bn"></div></div><span class="country-name">Brunei</span><span class="dial-code">+673</span></li><li class="country" data-dial-code="359" data-country-code="bg"><div class="flag-box"><div class="iti-flag bg"></div></div><span class="country-name">Bulgaria (България)</span><span class="dial-code">+359</span></li><li class="country" data-dial-code="226" data-country-code="bf"><div class="flag-box"><div class="iti-flag bf"></div></div><span class="country-name">Burkina Faso</span><span class="dial-code">+226</span></li><li class="country" data-dial-code="257" data-country-code="bi"><div class="flag-box"><div class="iti-flag bi"></div></div><span class="country-name">Burundi (Uburundi)</span><span class="dial-code">+257</span></li><li class="country" data-dial-code="855" data-country-code="kh"><div class="flag-box"><div class="iti-flag kh"></div></div><span class="country-name">Cambodia (កម្ពុជា)</span><span class="dial-code">+855</span></li><li class="country" data-dial-code="237" data-country-code="cm"><div class="flag-box"><div class="iti-flag cm"></div></div><span class="country-name">Cameroon (Cameroun)</span><span class="dial-code">+237</span></li><li class="country" data-dial-code="1" data-country-code="ca"><div class="flag-box"><div class="iti-flag ca"></div></div><span class="country-name">Canada</span><span class="dial-code">+1</span></li><li class="country" data-dial-code="238" data-country-code="cv"><div class="flag-box"><div class="iti-flag cv"></div></div><span class="country-name">Cape Verde (Kabu Verdi)</span><span class="dial-code">+238</span></li><li class="country" data-dial-code="599" data-country-code="bq"><div class="flag-box"><div class="iti-flag bq"></div></div><span class="country-name">Caribbean Netherlands</span><span class="dial-code">+599</span></li><li class="country" data-dial-code="1345" data-country-code="ky"><div class="flag-box"><div class="iti-flag ky"></div></div><span class="country-name">Cayman Islands</span><span class="dial-code">+1345</span></li><li class="country" data-dial-code="236" data-country-code="cf"><div class="flag-box"><div class="iti-flag cf"></div></div><span class="country-name">Central African Republic (République centrafricaine)</span><span class="dial-code">+236</span></li><li class="country" data-dial-code="235" data-country-code="td"><div class="flag-box"><div class="iti-flag td"></div></div><span class="country-name">Chad (Tchad)</span><span class="dial-code">+235</span></li><li class="country" data-dial-code="56" data-country-code="cl"><div class="flag-box"><div class="iti-flag cl"></div></div><span class="country-name">Chile</span><span class="dial-code">+56</span></li><li class="country" data-dial-code="86" data-country-code="cn"><div class="flag-box"><div class="iti-flag cn"></div></div><span class="country-name">China (中国)</span><span class="dial-code">+86</span></li><li class="country" data-dial-code="61" data-country-code="cx"><div class="flag-box"><div class="iti-flag cx"></div></div><span class="country-name">Christmas Island</span><span class="dial-code">+61</span></li><li class="country" data-dial-code="61" data-country-code="cc"><div class="flag-box"><div class="iti-flag cc"></div></div><span class="country-name">Cocos (Keeling) Islands</span><span class="dial-code">+61</span></li><li class="country" data-dial-code="57" data-country-code="co"><div class="flag-box"><div class="iti-flag co"></div></div><span class="country-name">Colombia</span><span class="dial-code">+57</span></li><li class="country" data-dial-code="269" data-country-code="km"><div class="flag-box"><div class="iti-flag km"></div></div><span class="country-name">Comoros (‫جزر القمر‬‎)</span><span class="dial-code">+269</span></li><li class="country" data-dial-code="243" data-country-code="cd"><div class="flag-box"><div class="iti-flag cd"></div></div><span class="country-name">Congo (DRC) (Jamhuri ya Kidemokrasia ya Kongo)</span><span class="dial-code">+243</span></li><li class="country" data-dial-code="242" data-country-code="cg"><div class="flag-box"><div class="iti-flag cg"></div></div><span class="country-name">Congo (Republic) (Congo-Brazzaville)</span><span class="dial-code">+242</span></li><li class="country" data-dial-code="682" data-country-code="ck"><div class="flag-box"><div class="iti-flag ck"></div></div><span class="country-name">Cook Islands</span><span class="dial-code">+682</span></li><li class="country" data-dial-code="506" data-country-code="cr"><div class="flag-box"><div class="iti-flag cr"></div></div><span class="country-name">Costa Rica</span><span class="dial-code">+506</span></li><li class="country" data-dial-code="225" data-country-code="ci"><div class="flag-box"><div class="iti-flag ci"></div></div><span class="country-name">Côte d’Ivoire</span><span class="dial-code">+225</span></li><li class="country" data-dial-code="385" data-country-code="hr"><div class="flag-box"><div class="iti-flag hr"></div></div><span class="country-name">Croatia (Hrvatska)</span><span class="dial-code">+385</span></li><li class="country" data-dial-code="53" data-country-code="cu"><div class="flag-box"><div class="iti-flag cu"></div></div><span class="country-name">Cuba</span><span class="dial-code">+53</span></li><li class="country" data-dial-code="599" data-country-code="cw"><div class="flag-box"><div class="iti-flag cw"></div></div><span class="country-name">Curaçao</span><span class="dial-code">+599</span></li><li class="country" data-dial-code="357" data-country-code="cy"><div class="flag-box"><div class="iti-flag cy"></div></div><span class="country-name">Cyprus (Κύπρος)</span><span class="dial-code">+357</span></li><li class="country" data-dial-code="420" data-country-code="cz"><div class="flag-box"><div class="iti-flag cz"></div></div><span class="country-name">Czech Republic (Česká republika)</span><span class="dial-code">+420</span></li><li class="country" data-dial-code="45" data-country-code="dk"><div class="flag-box"><div class="iti-flag dk"></div></div><span class="country-name">Denmark (Danmark)</span><span class="dial-code">+45</span></li><li class="country" data-dial-code="253" data-country-code="dj"><div class="flag-box"><div class="iti-flag dj"></div></div><span class="country-name">Djibouti</span><span class="dial-code">+253</span></li><li class="country" data-dial-code="1767" data-country-code="dm"><div class="flag-box"><div class="iti-flag dm"></div></div><span class="country-name">Dominica</span><span class="dial-code">+1767</span></li><li class="country" data-dial-code="1" data-country-code="do"><div class="flag-box"><div class="iti-flag do"></div></div><span class="country-name">Dominican Republic (República Dominicana)</span><span class="dial-code">+1</span></li><li class="country" data-dial-code="593" data-country-code="ec"><div class="flag-box"><div class="iti-flag ec"></div></div><span class="country-name">Ecuador</span><span class="dial-code">+593</span></li><li class="country" data-dial-code="20" data-country-code="eg"><div class="flag-box"><div class="iti-flag eg"></div></div><span class="country-name">Egypt (‫مصر‬‎)</span><span class="dial-code">+20</span></li><li class="country" data-dial-code="503" data-country-code="sv"><div class="flag-box"><div class="iti-flag sv"></div></div><span class="country-name">El Salvador</span><span class="dial-code">+503</span></li><li class="country" data-dial-code="240" data-country-code="gq"><div class="flag-box"><div class="iti-flag gq"></div></div><span class="country-name">Equatorial Guinea (Guinea Ecuatorial)</span><span class="dial-code">+240</span></li><li class="country" data-dial-code="291" data-country-code="er"><div class="flag-box"><div class="iti-flag er"></div></div><span class="country-name">Eritrea</span><span class="dial-code">+291</span></li><li class="country" data-dial-code="372" data-country-code="ee"><div class="flag-box"><div class="iti-flag ee"></div></div><span class="country-name">Estonia (Eesti)</span><span class="dial-code">+372</span></li><li class="country" data-dial-code="251" data-country-code="et"><div class="flag-box"><div class="iti-flag et"></div></div><span class="country-name">Ethiopia</span><span class="dial-code">+251</span></li><li class="country" data-dial-code="500" data-country-code="fk"><div class="flag-box"><div class="iti-flag fk"></div></div><span class="country-name">Falkland Islands (Islas Malvinas)</span><span class="dial-code">+500</span></li><li class="country" data-dial-code="298" data-country-code="fo"><div class="flag-box"><div class="iti-flag fo"></div></div><span class="country-name">Faroe Islands (Føroyar)</span><span class="dial-code">+298</span></li><li class="country" data-dial-code="679" data-country-code="fj"><div class="flag-box"><div class="iti-flag fj"></div></div><span class="country-name">Fiji</span><span class="dial-code">+679</span></li><li class="country" data-dial-code="358" data-country-code="fi"><div class="flag-box"><div class="iti-flag fi"></div></div><span class="country-name">Finland (Suomi)</span><span class="dial-code">+358</span></li><li class="country" data-dial-code="33" data-country-code="fr"><div class="flag-box"><div class="iti-flag fr"></div></div><span class="country-name">France</span><span class="dial-code">+33</span></li><li class="country" data-dial-code="594" data-country-code="gf"><div class="flag-box"><div class="iti-flag gf"></div></div><span class="country-name">French Guiana (Guyane française)</span><span class="dial-code">+594</span></li><li class="country" data-dial-code="689" data-country-code="pf"><div class="flag-box"><div class="iti-flag pf"></div></div><span class="country-name">French Polynesia (Polynésie française)</span><span class="dial-code">+689</span></li><li class="country" data-dial-code="241" data-country-code="ga"><div class="flag-box"><div class="iti-flag ga"></div></div><span class="country-name">Gabon</span><span class="dial-code">+241</span></li><li class="country" data-dial-code="220" data-country-code="gm"><div class="flag-box"><div class="iti-flag gm"></div></div><span class="country-name">Gambia</span><span class="dial-code">+220</span></li><li class="country" data-dial-code="995" data-country-code="ge"><div class="flag-box"><div class="iti-flag ge"></div></div><span class="country-name">Georgia (საქართველო)</span><span class="dial-code">+995</span></li><li class="country" data-dial-code="49" data-country-code="de"><div class="flag-box"><div class="iti-flag de"></div></div><span class="country-name">Germany (Deutschland)</span><span class="dial-code">+49</span></li><li class="country" data-dial-code="233" data-country-code="gh"><div class="flag-box"><div class="iti-flag gh"></div></div><span class="country-name">Ghana (Gaana)</span><span class="dial-code">+233</span></li><li class="country" data-dial-code="350" data-country-code="gi"><div class="flag-box"><div class="iti-flag gi"></div></div><span class="country-name">Gibraltar</span><span class="dial-code">+350</span></li><li class="country" data-dial-code="30" data-country-code="gr"><div class="flag-box"><div class="iti-flag gr"></div></div><span class="country-name">Greece (Ελλάδα)</span><span class="dial-code">+30</span></li><li class="country" data-dial-code="299" data-country-code="gl"><div class="flag-box"><div class="iti-flag gl"></div></div><span class="country-name">Greenland (Kalaallit Nunaat)</span><span class="dial-code">+299</span></li><li class="country" data-dial-code="1473" data-country-code="gd"><div class="flag-box"><div class="iti-flag gd"></div></div><span class="country-name">Grenada</span><span class="dial-code">+1473</span></li><li class="country" data-dial-code="590" data-country-code="gp"><div class="flag-box"><div class="iti-flag gp"></div></div><span class="country-name">Guadeloupe</span><span class="dial-code">+590</span></li><li class="country" data-dial-code="1671" data-country-code="gu"><div class="flag-box"><div class="iti-flag gu"></div></div><span class="country-name">Guam</span><span class="dial-code">+1671</span></li><li class="country" data-dial-code="502" data-country-code="gt"><div class="flag-box"><div class="iti-flag gt"></div></div><span class="country-name">Guatemala</span><span class="dial-code">+502</span></li><li class="country" data-dial-code="44" data-country-code="gg"><div class="flag-box"><div class="iti-flag gg"></div></div><span class="country-name">Guernsey</span><span class="dial-code">+44</span></li><li class="country" data-dial-code="224" data-country-code="gn"><div class="flag-box"><div class="iti-flag gn"></div></div><span class="country-name">Guinea (Guinée)</span><span class="dial-code">+224</span></li><li class="country" data-dial-code="245" data-country-code="gw"><div class="flag-box"><div class="iti-flag gw"></div></div><span class="country-name">Guinea-Bissau (Guiné Bissau)</span><span class="dial-code">+245</span></li><li class="country" data-dial-code="592" data-country-code="gy"><div class="flag-box"><div class="iti-flag gy"></div></div><span class="country-name">Guyana</span><span class="dial-code">+592</span></li><li class="country" data-dial-code="509" data-country-code="ht"><div class="flag-box"><div class="iti-flag ht"></div></div><span class="country-name">Haiti</span><span class="dial-code">+509</span></li><li class="country" data-dial-code="504" data-country-code="hn"><div class="flag-box"><div class="iti-flag hn"></div></div><span class="country-name">Honduras</span><span class="dial-code">+504</span></li><li class="country" data-dial-code="852" data-country-code="hk"><div class="flag-box"><div class="iti-flag hk"></div></div><span class="country-name">Hong Kong (香港)</span><span class="dial-code">+852</span></li><li class="country" data-dial-code="36" data-country-code="hu"><div class="flag-box"><div class="iti-flag hu"></div></div><span class="country-name">Hungary (Magyarország)</span><span class="dial-code">+36</span></li><li class="country" data-dial-code="354" data-country-code="is"><div class="flag-box"><div class="iti-flag is"></div></div><span class="country-name">Iceland (Ísland)</span><span class="dial-code">+354</span></li><li class="country" data-dial-code="91" data-country-code="in"><div class="flag-box"><div class="iti-flag in"></div></div><span class="country-name">India (भारत)</span><span class="dial-code">+91</span></li><li class="country" data-dial-code="62" data-country-code="id"><div class="flag-box"><div class="iti-flag id"></div></div><span class="country-name">Indonesia</span><span class="dial-code">+62</span></li><li class="country" data-dial-code="98" data-country-code="ir"><div class="flag-box"><div class="iti-flag ir"></div></div><span class="country-name">Iran (‫ایران‬‎)</span><span class="dial-code">+98</span></li><li class="country" data-dial-code="964" data-country-code="iq"><div class="flag-box"><div class="iti-flag iq"></div></div><span class="country-name">Iraq (‫العراق‬‎)</span><span class="dial-code">+964</span></li><li class="country" data-dial-code="353" data-country-code="ie"><div class="flag-box"><div class="iti-flag ie"></div></div><span class="country-name">Ireland</span><span class="dial-code">+353</span></li><li class="country" data-dial-code="44" data-country-code="im"><div class="flag-box"><div class="iti-flag im"></div></div><span class="country-name">Isle of Man</span><span class="dial-code">+44</span></li><li class="country" data-dial-code="972" data-country-code="il"><div class="flag-box"><div class="iti-flag il"></div></div><span class="country-name">Israel (‫ישראל‬‎)</span><span class="dial-code">+972</span></li><li class="country" data-dial-code="39" data-country-code="it"><div class="flag-box"><div class="iti-flag it"></div></div><span class="country-name">Italy (Italia)</span><span class="dial-code">+39</span></li><li class="country" data-dial-code="1876" data-country-code="jm"><div class="flag-box"><div class="iti-flag jm"></div></div><span class="country-name">Jamaica</span><span class="dial-code">+1876</span></li><li class="country" data-dial-code="81" data-country-code="jp"><div class="flag-box"><div class="iti-flag jp"></div></div><span class="country-name">Japan (日本)</span><span class="dial-code">+81</span></li><li class="country" data-dial-code="44" data-country-code="je"><div class="flag-box"><div class="iti-flag je"></div></div><span class="country-name">Jersey</span><span class="dial-code">+44</span></li><li class="country" data-dial-code="962" data-country-code="jo"><div class="flag-box"><div class="iti-flag jo"></div></div><span class="country-name">Jordan (‫الأردن‬‎)</span><span class="dial-code">+962</span></li><li class="country" data-dial-code="7" data-country-code="kz"><div class="flag-box"><div class="iti-flag kz"></div></div><span class="country-name">Kazakhstan (Казахстан)</span><span class="dial-code">+7</span></li><li class="country" data-dial-code="254" data-country-code="ke"><div class="flag-box"><div class="iti-flag ke"></div></div><span class="country-name">Kenya</span><span class="dial-code">+254</span></li><li class="country" data-dial-code="686" data-country-code="ki"><div class="flag-box"><div class="iti-flag ki"></div></div><span class="country-name">Kiribati</span><span class="dial-code">+686</span></li><li class="country" data-dial-code="383" data-country-code="xk"><div class="flag-box"><div class="iti-flag xk"></div></div><span class="country-name">Kosovo</span><span class="dial-code">+383</span></li><li class="country" data-dial-code="965" data-country-code="kw"><div class="flag-box"><div class="iti-flag kw"></div></div><span class="country-name">Kuwait (‫الكويت‬‎)</span><span class="dial-code">+965</span></li><li class="country" data-dial-code="996" data-country-code="kg"><div class="flag-box"><div class="iti-flag kg"></div></div><span class="country-name">Kyrgyzstan (Кыргызстан)</span><span class="dial-code">+996</span></li><li class="country" data-dial-code="856" data-country-code="la"><div class="flag-box"><div class="iti-flag la"></div></div><span class="country-name">Laos (ລາວ)</span><span class="dial-code">+856</span></li><li class="country" data-dial-code="371" data-country-code="lv"><div class="flag-box"><div class="iti-flag lv"></div></div><span class="country-name">Latvia (Latvija)</span><span class="dial-code">+371</span></li><li class="country" data-dial-code="961" data-country-code="lb"><div class="flag-box"><div class="iti-flag lb"></div></div><span class="country-name">Lebanon (‫لبنان‬‎)</span><span class="dial-code">+961</span></li><li class="country" data-dial-code="266" data-country-code="ls"><div class="flag-box"><div class="iti-flag ls"></div></div><span class="country-name">Lesotho</span><span class="dial-code">+266</span></li><li class="country" data-dial-code="231" data-country-code="lr"><div class="flag-box"><div class="iti-flag lr"></div></div><span class="country-name">Liberia</span><span class="dial-code">+231</span></li><li class="country" data-dial-code="218" data-country-code="ly"><div class="flag-box"><div class="iti-flag ly"></div></div><span class="country-name">Libya (‫ليبيا‬‎)</span><span class="dial-code">+218</span></li><li class="country" data-dial-code="423" data-country-code="li"><div class="flag-box"><div class="iti-flag li"></div></div><span class="country-name">Liechtenstein</span><span class="dial-code">+423</span></li><li class="country" data-dial-code="370" data-country-code="lt"><div class="flag-box"><div class="iti-flag lt"></div></div><span class="country-name">Lithuania (Lietuva)</span><span class="dial-code">+370</span></li><li class="country" data-dial-code="352" data-country-code="lu"><div class="flag-box"><div class="iti-flag lu"></div></div><span class="country-name">Luxembourg</span><span class="dial-code">+352</span></li><li class="country" data-dial-code="853" data-country-code="mo"><div class="flag-box"><div class="iti-flag mo"></div></div><span class="country-name">Macau (澳門)</span><span class="dial-code">+853</span></li><li class="country" data-dial-code="389" data-country-code="mk"><div class="flag-box"><div class="iti-flag mk"></div></div><span class="country-name">Macedonia (FYROM) (Македонија)</span><span class="dial-code">+389</span></li><li class="country" data-dial-code="261" data-country-code="mg"><div class="flag-box"><div class="iti-flag mg"></div></div><span class="country-name">Madagascar (Madagasikara)</span><span class="dial-code">+261</span></li><li class="country" data-dial-code="265" data-country-code="mw"><div class="flag-box"><div class="iti-flag mw"></div></div><span class="country-name">Malawi</span><span class="dial-code">+265</span></li><li class="country" data-dial-code="60" data-country-code="my"><div class="flag-box"><div class="iti-flag my"></div></div><span class="country-name">Malaysia</span><span class="dial-code">+60</span></li><li class="country" data-dial-code="960" data-country-code="mv"><div class="flag-box"><div class="iti-flag mv"></div></div><span class="country-name">Maldives</span><span class="dial-code">+960</span></li><li class="country" data-dial-code="223" data-country-code="ml"><div class="flag-box"><div class="iti-flag ml"></div></div><span class="country-name">Mali</span><span class="dial-code">+223</span></li><li class="country" data-dial-code="356" data-country-code="mt"><div class="flag-box"><div class="iti-flag mt"></div></div><span class="country-name">Malta</span><span class="dial-code">+356</span></li><li class="country" data-dial-code="692" data-country-code="mh"><div class="flag-box"><div class="iti-flag mh"></div></div><span class="country-name">Marshall Islands</span><span class="dial-code">+692</span></li><li class="country" data-dial-code="596" data-country-code="mq"><div class="flag-box"><div class="iti-flag mq"></div></div><span class="country-name">Martinique</span><span class="dial-code">+596</span></li><li class="country" data-dial-code="222" data-country-code="mr"><div class="flag-box"><div class="iti-flag mr"></div></div><span class="country-name">Mauritania (‫موريتانيا‬‎)</span><span class="dial-code">+222</span></li><li class="country" data-dial-code="230" data-country-code="mu"><div class="flag-box"><div class="iti-flag mu"></div></div><span class="country-name">Mauritius (Moris)</span><span class="dial-code">+230</span></li><li class="country" data-dial-code="262" data-country-code="yt"><div class="flag-box"><div class="iti-flag yt"></div></div><span class="country-name">Mayotte</span><span class="dial-code">+262</span></li><li class="country" data-dial-code="52" data-country-code="mx"><div class="flag-box"><div class="iti-flag mx"></div></div><span class="country-name">Mexico (México)</span><span class="dial-code">+52</span></li><li class="country" data-dial-code="691" data-country-code="fm"><div class="flag-box"><div class="iti-flag fm"></div></div><span class="country-name">Micronesia</span><span class="dial-code">+691</span></li><li class="country" data-dial-code="373" data-country-code="md"><div class="flag-box"><div class="iti-flag md"></div></div><span class="country-name">Moldova (Republica Moldova)</span><span class="dial-code">+373</span></li><li class="country" data-dial-code="377" data-country-code="mc"><div class="flag-box"><div class="iti-flag mc"></div></div><span class="country-name">Monaco</span><span class="dial-code">+377</span></li><li class="country" data-dial-code="976" data-country-code="mn"><div class="flag-box"><div class="iti-flag mn"></div></div><span class="country-name">Mongolia (Монгол)</span><span class="dial-code">+976</span></li><li class="country" data-dial-code="382" data-country-code="me"><div class="flag-box"><div class="iti-flag me"></div></div><span class="country-name">Montenegro (Crna Gora)</span><span class="dial-code">+382</span></li><li class="country" data-dial-code="1664" data-country-code="ms"><div class="flag-box"><div class="iti-flag ms"></div></div><span class="country-name">Montserrat</span><span class="dial-code">+1664</span></li><li class="country" data-dial-code="212" data-country-code="ma"><div class="flag-box"><div class="iti-flag ma"></div></div><span class="country-name">Morocco (‫المغرب‬‎)</span><span class="dial-code">+212</span></li><li class="country" data-dial-code="258" data-country-code="mz"><div class="flag-box"><div class="iti-flag mz"></div></div><span class="country-name">Mozambique (Moçambique)</span><span class="dial-code">+258</span></li><li class="country" data-dial-code="95" data-country-code="mm"><div class="flag-box"><div class="iti-flag mm"></div></div><span class="country-name">Myanmar (Burma) (မြန်မာ)</span><span class="dial-code">+95</span></li><li class="country" data-dial-code="264" data-country-code="na"><div class="flag-box"><div class="iti-flag na"></div></div><span class="country-name">Namibia (Namibië)</span><span class="dial-code">+264</span></li><li class="country" data-dial-code="674" data-country-code="nr"><div class="flag-box"><div class="iti-flag nr"></div></div><span class="country-name">Nauru</span><span class="dial-code">+674</span></li><li class="country" data-dial-code="977" data-country-code="np"><div class="flag-box"><div class="iti-flag np"></div></div><span class="country-name">Nepal (नेपाल)</span><span class="dial-code">+977</span></li><li class="country" data-dial-code="31" data-country-code="nl"><div class="flag-box"><div class="iti-flag nl"></div></div><span class="country-name">Netherlands (Nederland)</span><span class="dial-code">+31</span></li><li class="country" data-dial-code="687" data-country-code="nc"><div class="flag-box"><div class="iti-flag nc"></div></div><span class="country-name">New Caledonia (Nouvelle-Calédonie)</span><span class="dial-code">+687</span></li><li class="country" data-dial-code="64" data-country-code="nz"><div class="flag-box"><div class="iti-flag nz"></div></div><span class="country-name">New Zealand</span><span class="dial-code">+64</span></li><li class="country" data-dial-code="505" data-country-code="ni"><div class="flag-box"><div class="iti-flag ni"></div></div><span class="country-name">Nicaragua</span><span class="dial-code">+505</span></li><li class="country" data-dial-code="227" data-country-code="ne"><div class="flag-box"><div class="iti-flag ne"></div></div><span class="country-name">Niger (Nijar)</span><span class="dial-code">+227</span></li><li class="country" data-dial-code="234" data-country-code="ng"><div class="flag-box"><div class="iti-flag ng"></div></div><span class="country-name">Nigeria</span><span class="dial-code">+234</span></li><li class="country" data-dial-code="683" data-country-code="nu"><div class="flag-box"><div class="iti-flag nu"></div></div><span class="country-name">Niue</span><span class="dial-code">+683</span></li><li class="country" data-dial-code="672" data-country-code="nf"><div class="flag-box"><div class="iti-flag nf"></div></div><span class="country-name">Norfolk Island</span><span class="dial-code">+672</span></li><li class="country" data-dial-code="850" data-country-code="kp"><div class="flag-box"><div class="iti-flag kp"></div></div><span class="country-name">North Korea (조선 민주주의 인민 공화국)</span><span class="dial-code">+850</span></li><li class="country" data-dial-code="1670" data-country-code="mp"><div class="flag-box"><div class="iti-flag mp"></div></div><span class="country-name">Northern Mariana Islands</span><span class="dial-code">+1670</span></li><li class="country" data-dial-code="47" data-country-code="no"><div class="flag-box"><div class="iti-flag no"></div></div><span class="country-name">Norway (Norge)</span><span class="dial-code">+47</span></li><li class="country" data-dial-code="968" data-country-code="om"><div class="flag-box"><div class="iti-flag om"></div></div><span class="country-name">Oman (‫عُمان‬‎)</span><span class="dial-code">+968</span></li><li class="country" data-dial-code="92" data-country-code="pk"><div class="flag-box"><div class="iti-flag pk"></div></div><span class="country-name">Pakistan (‫پاکستان‬‎)</span><span class="dial-code">+92</span></li><li class="country" data-dial-code="680" data-country-code="pw"><div class="flag-box"><div class="iti-flag pw"></div></div><span class="country-name">Palau</span><span class="dial-code">+680</span></li><li class="country" data-dial-code="970" data-country-code="ps"><div class="flag-box"><div class="iti-flag ps"></div></div><span class="country-name">Palestine (‫فلسطين‬‎)</span><span class="dial-code">+970</span></li><li class="country" data-dial-code="507" data-country-code="pa"><div class="flag-box"><div class="iti-flag pa"></div></div><span class="country-name">Panama (Panamá)</span><span class="dial-code">+507</span></li><li class="country" data-dial-code="675" data-country-code="pg"><div class="flag-box"><div class="iti-flag pg"></div></div><span class="country-name">Papua New Guinea</span><span class="dial-code">+675</span></li><li class="country" data-dial-code="595" data-country-code="py"><div class="flag-box"><div class="iti-flag py"></div></div><span class="country-name">Paraguay</span><span class="dial-code">+595</span></li><li class="country" data-dial-code="51" data-country-code="pe"><div class="flag-box"><div class="iti-flag pe"></div></div><span class="country-name">Peru (Perú)</span><span class="dial-code">+51</span></li><li class="country" data-dial-code="63" data-country-code="ph"><div class="flag-box"><div class="iti-flag ph"></div></div><span class="country-name">Philippines</span><span class="dial-code">+63</span></li><li class="country" data-dial-code="48" data-country-code="pl"><div class="flag-box"><div class="iti-flag pl"></div></div><span class="country-name">Poland (Polska)</span><span class="dial-code">+48</span></li><li class="country" data-dial-code="351" data-country-code="pt"><div class="flag-box"><div class="iti-flag pt"></div></div><span class="country-name">Portugal</span><span class="dial-code">+351</span></li><li class="country" data-dial-code="1" data-country-code="pr"><div class="flag-box"><div class="iti-flag pr"></div></div><span class="country-name">Puerto Rico</span><span class="dial-code">+1</span></li><li class="country" data-dial-code="974" data-country-code="qa"><div class="flag-box"><div class="iti-flag qa"></div></div><span class="country-name">Qatar (‫قطر‬‎)</span><span class="dial-code">+974</span></li><li class="country" data-dial-code="262" data-country-code="re"><div class="flag-box"><div class="iti-flag re"></div></div><span class="country-name">Réunion (La Réunion)</span><span class="dial-code">+262</span></li><li class="country" data-dial-code="40" data-country-code="ro"><div class="flag-box"><div class="iti-flag ro"></div></div><span class="country-name">Romania (România)</span><span class="dial-code">+40</span></li><li class="country" data-dial-code="7" data-country-code="ru"><div class="flag-box"><div class="iti-flag ru"></div></div><span class="country-name">Russia (Россия)</span><span class="dial-code">+7</span></li><li class="country" data-dial-code="250" data-country-code="rw"><div class="flag-box"><div class="iti-flag rw"></div></div><span class="country-name">Rwanda</span><span class="dial-code">+250</span></li><li class="country" data-dial-code="590" data-country-code="bl"><div class="flag-box"><div class="iti-flag bl"></div></div><span class="country-name">Saint Barthélemy (Saint-Barthélemy)</span><span class="dial-code">+590</span></li><li class="country" data-dial-code="290" data-country-code="sh"><div class="flag-box"><div class="iti-flag sh"></div></div><span class="country-name">Saint Helena</span><span class="dial-code">+290</span></li><li class="country" data-dial-code="1869" data-country-code="kn"><div class="flag-box"><div class="iti-flag kn"></div></div><span class="country-name">Saint Kitts and Nevis</span><span class="dial-code">+1869</span></li><li class="country" data-dial-code="1758" data-country-code="lc"><div class="flag-box"><div class="iti-flag lc"></div></div><span class="country-name">Saint Lucia</span><span class="dial-code">+1758</span></li><li class="country" data-dial-code="590" data-country-code="mf"><div class="flag-box"><div class="iti-flag mf"></div></div><span class="country-name">Saint Martin (Saint-Martin (partie française))</span><span class="dial-code">+590</span></li><li class="country" data-dial-code="508" data-country-code="pm"><div class="flag-box"><div class="iti-flag pm"></div></div><span class="country-name">Saint Pierre and Miquelon (Saint-Pierre-et-Miquelon)</span><span class="dial-code">+508</span></li><li class="country" data-dial-code="1784" data-country-code="vc"><div class="flag-box"><div class="iti-flag vc"></div></div><span class="country-name">Saint Vincent and the Grenadines</span><span class="dial-code">+1784</span></li><li class="country" data-dial-code="685" data-country-code="ws"><div class="flag-box"><div class="iti-flag ws"></div></div><span class="country-name">Samoa</span><span class="dial-code">+685</span></li><li class="country" data-dial-code="378" data-country-code="sm"><div class="flag-box"><div class="iti-flag sm"></div></div><span class="country-name">San Marino</span><span class="dial-code">+378</span></li><li class="country" data-dial-code="239" data-country-code="st"><div class="flag-box"><div class="iti-flag st"></div></div><span class="country-name">São Tomé and Príncipe (São Tomé e Príncipe)</span><span class="dial-code">+239</span></li><li class="country" data-dial-code="966" data-country-code="sa"><div class="flag-box"><div class="iti-flag sa"></div></div><span class="country-name">Saudi Arabia (‫المملكة العربية السعودية‬‎)</span><span class="dial-code">+966</span></li><li class="country" data-dial-code="221" data-country-code="sn"><div class="flag-box"><div class="iti-flag sn"></div></div><span class="country-name">Senegal (Sénégal)</span><span class="dial-code">+221</span></li><li class="country" data-dial-code="381" data-country-code="rs"><div class="flag-box"><div class="iti-flag rs"></div></div><span class="country-name">Serbia (Србија)</span><span class="dial-code">+381</span></li><li class="country" data-dial-code="248" data-country-code="sc"><div class="flag-box"><div class="iti-flag sc"></div></div><span class="country-name">Seychelles</span><span class="dial-code">+248</span></li><li class="country" data-dial-code="232" data-country-code="sl"><div class="flag-box"><div class="iti-flag sl"></div></div><span class="country-name">Sierra Leone</span><span class="dial-code">+232</span></li><li class="country" data-dial-code="65" data-country-code="sg"><div class="flag-box"><div class="iti-flag sg"></div></div><span class="country-name">Singapore</span><span class="dial-code">+65</span></li><li class="country" data-dial-code="1721" data-country-code="sx"><div class="flag-box"><div class="iti-flag sx"></div></div><span class="country-name">Sint Maarten</span><span class="dial-code">+1721</span></li><li class="country" data-dial-code="421" data-country-code="sk"><div class="flag-box"><div class="iti-flag sk"></div></div><span class="country-name">Slovakia (Slovensko)</span><span class="dial-code">+421</span></li><li class="country" data-dial-code="386" data-country-code="si"><div class="flag-box"><div class="iti-flag si"></div></div><span class="country-name">Slovenia (Slovenija)</span><span class="dial-code">+386</span></li><li class="country" data-dial-code="677" data-country-code="sb"><div class="flag-box"><div class="iti-flag sb"></div></div><span class="country-name">Solomon Islands</span><span class="dial-code">+677</span></li><li class="country" data-dial-code="252" data-country-code="so"><div class="flag-box"><div class="iti-flag so"></div></div><span class="country-name">Somalia (Soomaaliya)</span><span class="dial-code">+252</span></li><li class="country" data-dial-code="27" data-country-code="za"><div class="flag-box"><div class="iti-flag za"></div></div><span class="country-name">South Africa</span><span class="dial-code">+27</span></li><li class="country" data-dial-code="82" data-country-code="kr"><div class="flag-box"><div class="iti-flag kr"></div></div><span class="country-name">South Korea (대한민국)</span><span class="dial-code">+82</span></li><li class="country" data-dial-code="211" data-country-code="ss"><div class="flag-box"><div class="iti-flag ss"></div></div><span class="country-name">South Sudan (‫جنوب السودان‬‎)</span><span class="dial-code">+211</span></li><li class="country" data-dial-code="34" data-country-code="es"><div class="flag-box"><div class="iti-flag es"></div></div><span class="country-name">Spain (España)</span><span class="dial-code">+34</span></li><li class="country" data-dial-code="94" data-country-code="lk"><div class="flag-box"><div class="iti-flag lk"></div></div><span class="country-name">Sri Lanka (ශ්‍රී ලංකාව)</span><span class="dial-code">+94</span></li><li class="country" data-dial-code="249" data-country-code="sd"><div class="flag-box"><div class="iti-flag sd"></div></div><span class="country-name">Sudan (‫السودان‬‎)</span><span class="dial-code">+249</span></li><li class="country" data-dial-code="597" data-country-code="sr"><div class="flag-box"><div class="iti-flag sr"></div></div><span class="country-name">Suriname</span><span class="dial-code">+597</span></li><li class="country" data-dial-code="47" data-country-code="sj"><div class="flag-box"><div class="iti-flag sj"></div></div><span class="country-name">Svalbard and Jan Mayen</span><span class="dial-code">+47</span></li><li class="country" data-dial-code="268" data-country-code="sz"><div class="flag-box"><div class="iti-flag sz"></div></div><span class="country-name">Swaziland</span><span class="dial-code">+268</span></li><li class="country" data-dial-code="46" data-country-code="se"><div class="flag-box"><div class="iti-flag se"></div></div><span class="country-name">Sweden (Sverige)</span><span class="dial-code">+46</span></li><li class="country" data-dial-code="41" data-country-code="ch"><div class="flag-box"><div class="iti-flag ch"></div></div><span class="country-name">Switzerland (Schweiz)</span><span class="dial-code">+41</span></li><li class="country" data-dial-code="963" data-country-code="sy"><div class="flag-box"><div class="iti-flag sy"></div></div><span class="country-name">Syria (‫سوريا‬‎)</span><span class="dial-code">+963</span></li><li class="country" data-dial-code="886" data-country-code="tw"><div class="flag-box"><div class="iti-flag tw"></div></div><span class="country-name">Taiwan (台灣)</span><span class="dial-code">+886</span></li><li class="country" data-dial-code="992" data-country-code="tj"><div class="flag-box"><div class="iti-flag tj"></div></div><span class="country-name">Tajikistan</span><span class="dial-code">+992</span></li><li class="country" data-dial-code="255" data-country-code="tz"><div class="flag-box"><div class="iti-flag tz"></div></div><span class="country-name">Tanzania</span><span class="dial-code">+255</span></li><li class="country" data-dial-code="66" data-country-code="th"><div class="flag-box"><div class="iti-flag th"></div></div><span class="country-name">Thailand (ไทย)</span><span class="dial-code">+66</span></li><li class="country" data-dial-code="670" data-country-code="tl"><div class="flag-box"><div class="iti-flag tl"></div></div><span class="country-name">Timor-Leste</span><span class="dial-code">+670</span></li><li class="country" data-dial-code="228" data-country-code="tg"><div class="flag-box"><div class="iti-flag tg"></div></div><span class="country-name">Togo</span><span class="dial-code">+228</span></li><li class="country" data-dial-code="690" data-country-code="tk"><div class="flag-box"><div class="iti-flag tk"></div></div><span class="country-name">Tokelau</span><span class="dial-code">+690</span></li><li class="country" data-dial-code="676" data-country-code="to"><div class="flag-box"><div class="iti-flag to"></div></div><span class="country-name">Tonga</span><span class="dial-code">+676</span></li><li class="country" data-dial-code="1868" data-country-code="tt"><div class="flag-box"><div class="iti-flag tt"></div></div><span class="country-name">Trinidad and Tobago</span><span class="dial-code">+1868</span></li><li class="country" data-dial-code="216" data-country-code="tn"><div class="flag-box"><div class="iti-flag tn"></div></div><span class="country-name">Tunisia (‫تونس‬‎)</span><span class="dial-code">+216</span></li><li class="country" data-dial-code="90" data-country-code="tr"><div class="flag-box"><div class="iti-flag tr"></div></div><span class="country-name">Turkey (Türkiye)</span><span class="dial-code">+90</span></li><li class="country" data-dial-code="993" data-country-code="tm"><div class="flag-box"><div class="iti-flag tm"></div></div><span class="country-name">Turkmenistan</span><span class="dial-code">+993</span></li><li class="country" data-dial-code="1649" data-country-code="tc"><div class="flag-box"><div class="iti-flag tc"></div></div><span class="country-name">Turks and Caicos Islands</span><span class="dial-code">+1649</span></li><li class="country" data-dial-code="688" data-country-code="tv"><div class="flag-box"><div class="iti-flag tv"></div></div><span class="country-name">Tuvalu</span><span class="dial-code">+688</span></li><li class="country" data-dial-code="1340" data-country-code="vi"><div class="flag-box"><div class="iti-flag vi"></div></div><span class="country-name">U.S. Virgin Islands</span><span class="dial-code">+1340</span></li><li class="country" data-dial-code="256" data-country-code="ug"><div class="flag-box"><div class="iti-flag ug"></div></div><span class="country-name">Uganda</span><span class="dial-code">+256</span></li><li class="country" data-dial-code="380" data-country-code="ua"><div class="flag-box"><div class="iti-flag ua"></div></div><span class="country-name">Ukraine (Україна)</span><span class="dial-code">+380</span></li><li class="country" data-dial-code="971" data-country-code="ae"><div class="flag-box"><div class="iti-flag ae"></div></div><span class="country-name">United Arab Emirates (‫الإمارات العربية المتحدة‬‎)</span><span class="dial-code">+971</span></li><li class="country" data-dial-code="44" data-country-code="gb"><div class="flag-box"><div class="iti-flag gb"></div></div><span class="country-name">United Kingdom</span><span class="dial-code">+44</span></li><li class="country" data-dial-code="1" data-country-code="us"><div class="flag-box"><div class="iti-flag us"></div></div><span class="country-name">United States</span><span class="dial-code">+1</span></li><li class="country" data-dial-code="598" data-country-code="uy"><div class="flag-box"><div class="iti-flag uy"></div></div><span class="country-name">Uruguay</span><span class="dial-code">+598</span></li><li class="country" data-dial-code="998" data-country-code="uz"><div class="flag-box"><div class="iti-flag uz"></div></div><span class="country-name">Uzbekistan (Oʻzbekiston)</span><span class="dial-code">+998</span></li><li class="country" data-dial-code="678" data-country-code="vu"><div class="flag-box"><div class="iti-flag vu"></div></div><span class="country-name">Vanuatu</span><span class="dial-code">+678</span></li><li class="country" data-dial-code="39" data-country-code="va"><div class="flag-box"><div class="iti-flag va"></div></div><span class="country-name">Vatican City (Città del Vaticano)</span><span class="dial-code">+39</span></li><li class="country" data-dial-code="58" data-country-code="ve"><div class="flag-box"><div class="iti-flag ve"></div></div><span class="country-name">Venezuela</span><span class="dial-code">+58</span></li><li class="country" data-dial-code="84" data-country-code="vn"><div class="flag-box"><div class="iti-flag vn"></div></div><span class="country-name">Vietnam (Việt Nam)</span><span class="dial-code">+84</span></li><li class="country" data-dial-code="681" data-country-code="wf"><div class="flag-box"><div class="iti-flag wf"></div></div><span class="country-name">Wallis and Futuna</span><span class="dial-code">+681</span></li><li class="country" data-dial-code="212" data-country-code="eh"><div class="flag-box"><div class="iti-flag eh"></div></div><span class="country-name">Western Sahara (‫الصحراء الغربية‬‎)</span><span class="dial-code">+212</span></li><li class="country" data-dial-code="967" data-country-code="ye"><div class="flag-box"><div class="iti-flag ye"></div></div><span class="country-name">Yemen (‫اليمن‬‎)</span><span class="dial-code">+967</span></li><li class="country" data-dial-code="260" data-country-code="zm"><div class="flag-box"><div class="iti-flag zm"></div></div><span class="country-name">Zambia</span><span class="dial-code">+260</span></li><li class="country" data-dial-code="263" data-country-code="zw"><div class="flag-box"><div class="iti-flag zw"></div></div><span class="country-name">Zimbabwe</span><span class="dial-code">+263</span></li><li class="country" data-dial-code="358" data-country-code="ax"><div class="flag-box"><div class="iti-flag ax"></div></div><span class="country-name">Åland Islands</span><span class="dial-code">+358</span></li></ul></div><input type="text" class="form-control required information-text" readonly disabled name="phone" value="{{ isset($user->phone) ? $user->phone : old('phone') }}" autocomplete="off"></div><span class="input-arrow-right"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.1665 6.99996H12.8332M12.8332 6.99996L6.99984 1.16663M12.8332 6.99996L6.99984 12.8333" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></div>
                                    </div>
									<div class="col-6 pl-36 pr-0">
                                        <label for="" class=" control-label pt-0">ID Number</label>
                                        <div class="">
                                            <input type="text" readonly disabled name="licence" value="{{ isset($user->licence) ? $user->licence : old('licence') }}" class="form-control information-text"  >
                                        </div>
                                    </div>
                                </div>
                            </div>
							{!! Form::close() !!} 
                        </div>
						<div class="border box-white @if(empty($user->id)) hidden @endif">
							{!! Form::open(array('class'=>'form-horizontal','name'=>'user_edit_work','id'=>'user_edit_work','role'=>'form','enctype' => 'multipart/form-data')) !!}
							<input type="hidden" name="id" value="{{(!empty($user->id))? $user->id : ''}}" />
							<div style="border-bottom: 1px solid #E4E7EC;" class="pl-16 pr-16 pb-10">
								<p style="font-size: 16px; font-weight: bold; margin-bottom: 6px;">Work Information 
									<button type="button" class="btn-white edit_work_btn" style="float: right;"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
									 Edit</button>
										<div class="work_save_btn_set hidden">
											<button id="user_work_save" type="button" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right">
											Save</button>
											<button id="user_work_cancel" type="button" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right">
											Cancel</button>
										</div>
								</p>
							</div>
                            <div class="clearfix"></div>
                            <div class="col-sm-12 pt-16 pl-16 pr-16 details">
								<div class="row ml-0 mr-0">
									<p class="fw-500 fs-14 lh-20 c-10 pl-0"><svg width="24" style="margin-right: 12px;" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#FFE4E8"/><g clip-path="url(#clip0_1415_24772)"><path d="M12 14.6663V11.9997M12 9.33301H12.0067M18.6667 11.9997C18.6667 15.6816 15.6819 18.6663 12 18.6663C8.31811 18.6663 5.33334 15.6816 5.33334 11.9997C5.33334 8.31778 8.31811 5.33301 12 5.33301C15.6819 5.33301 18.6667 8.31778 18.6667 11.9997Z" stroke="#E31B54" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></g><defs><clipPath id="clip0_1415_24772"><rect width="16" height="16" fill="white" transform="translate(4 4)"/></clipPath></defs></svg>
										Job info
									</p>
                                    <div class="col-6 pl-0 pr-36">
                                        <label for="" class="control-label pt-0">Position</label>
                                        <div class="">
                                        <select name="usertype" id="usertype" class="form-control work-text" readonly disabled>
                							@if(isset($user->usertype))
                							<option value="admin_user" @if($user->usertype=='admin_user') selected @endif>Admin</option>
                							<option value="admin_seo" @if($user->usertype=='admin_seo') selected @endif>admin + SEO</option>
                							<option value="agents" @if($user->usertype=='agents') selected @endif>Agent</option>
                 							<option value="developer" @if($user->usertype=='developer') selected @endif>Developer</option>
                 							<option value="user" @if($user->usertype=='user') selected @endif>User</option>
											<option value="writer" @if($user->usertype=='writer') selected @endif>Writer</option>
                							@else
                							    Admin
                							    <option value="admin_user">admin</option>
                							    <option value="admin_seo">admin + SEO</option>
                 								<option value="agents">Agent</option> 
                								<option value="developer">Developer</option>
                								<option value="user">User</option>
												<option value="writer">Writer</option>
                							@endif
                    					</select>
                                        </div>
                                    </div>
									<div class="col-6 pl-36 pr-0">
                                        <label for="" class=" control-label pt-0">Department</label>
                                        <div class="">
                                            <input type="text" readonly disabled name="department" value="{{ isset($user->department) ? $user->department : old('department') }}" class="form-control work-text"  >
                                        </div>
                                    </div>
									<div class="col-6 pr-36 pl-0">
                                        <label for="" class="control-label pt-0">Email</label>
                                        <div class="input_box relative w-100 mt2">
											<span class="input-arrow-right mt2"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.1665 6.99996H12.8332M12.8332 6.99996L6.99984 1.16663M12.8332 6.99996L6.99984 12.8333" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span>
                                            <input type="text" readonly disabled name="other_email" value="{{ isset($user->other_email) ? $user->other_email : old('other_email') }}" class="form-control work-text">
                                        </div>
                                    </div>
									<div class="col-6 pl-36 pr-0">
                    				    <label for="" class="control-label pt-0">Basic Commision</label>
                                        <div class="">
                                            <input type="text" readonly disabled name="basic_commision" value="{{ isset($user->basic_commision) ? $user->basic_commision : old('basic_commision') }}" class="form-control work-text"  >
                                        </div>
                                    </div>
									<div class="col-6 pl-0 pr-36">
                                        <label for="" class="control-label pt-0">Over-the-target Commission</label>
                                        <div class="">
                                            <input type="text" readonly disabled name="over_target_commission" value="{{ isset($user->over_target_commission) ? $user->over_target_commission : old('over_target_commission') }}" class="form-control work-text"  >
                                        </div>
                                    </div>
									<div class="col-6 pl-36 pr-0">
                    				    <label for="" class="control-label pt-0">Recruiting</label>
                                        <div class="">
                                        <select name="recruiting" id="recruiting" readonly disabled class="form-control work-text">
                                            <option value="head_hunting" @if(!empty($user->recruiting)) @if($user->recruiting=='head_hunting') selected @endif @endif >Head Hunting</option>
                                        </select>
                                        </div>
                                    </div>
									<div class="col-6 pl-0 pr-36">
                                        <label for="" class="control-label pt-0">Joining Date</label>
                                        <div class="">
                                            <input type="date" readonly disabled name="joining_date" value="{{ isset($user->joining_date) ? $user->joining_date : old('joining_date') }}" class="form-control work-text">
                                        </div>
                                    </div>
									<div class="col-6 pl-36 pr-0">
                                        <label for="" class="control-label pt-0">Leaving Date</label>
                                        <div class="">
                                            <input type="date" readonly disabled name="leaving_date" value="{{ isset($user->leaving_date) ? $user->leaving_date : old('leaving_date') }}" class="form-control work-text">
                                        </div>
                                    </div>
									<div class="col-6 pl-0 pr-36">
                                        <label for="" class="control-label pt-0">Length of service</label>
                                        <div class="">
                                            <input type="text" readonly disabled name="length_of_service" value="{{ isset($user->length_of_service) ? $user->length_of_service : old('length_of_service') }}" class="form-control work-text"  >
                                        </div>
                                    </div>
                                </div>
                            </div>
							{!! Form::close() !!} 
                        </div>
						
						<div class="border box-white @if(empty($user->id)) hidden @endif">
							{!! Form::open(array('class'=>'form-horizontal','name'=>'user_edit_conf','id'=>'user_edit_conf','role'=>'form','enctype' => 'multipart/form-data')) !!} 
								<input type="hidden" name="id" value="{{(!empty($user->id))? $user->id :''}}" />
								<div style="border-bottom: 1px solid #E4E7EC;" class="pl-16 pr-16 pb-10">
									<p style="font-size: 16px; font-weight: bold; margin-bottom: 6px;">Confidential Information
										<button type="button"  class="btn-white edit_conf_btn" style="float: right;"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
										 Edit</button>
										<div class="conf_save_btn_set hidden">
											<button id="user_conf_save" type="button" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right">
											Save</button>
											<button id="user_conf_cancel" type="button" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right">
											Cancel</button>
										</div>
									</p>
								</div>
								<div class="clearfix"></div>
								<div class="col-sm-12 pt-16 pl-16 pr-16 details">
									<div class="row ml-0 mr-0">
										<p class="fw-500 fs-14 lh-20 c-10 pl-0"><svg width="24" style="margin-right: 12px;" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#EBE9FE"/><path d="M12 11.9997C13.8409 11.9997 15.3333 10.5073 15.3333 8.66634C15.3333 6.82539 13.8409 5.33301 12 5.33301C10.159 5.33301 8.66666 6.82539 8.66666 8.66634C8.66666 10.5073 10.159 11.9997 12 11.9997Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.8067 14.4933L14.4466 16.8534C14.3533 16.9467 14.2666 17.12 14.2466 17.2467L14.12 18.1467C14.0733 18.4733 14.3 18.7 14.6267 18.6533L15.5266 18.5267C15.6533 18.5067 15.8333 18.42 15.92 18.3267L18.28 15.9667C18.6866 15.56 18.88 15.0867 18.28 14.4867C17.6866 13.8933 17.2133 14.0867 16.8067 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.4669 14.833C16.6669 15.553 17.2269 16.113 17.9469 16.313" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M6.27332 18.6667C6.27332 16.0867 8.84 14 12 14C12.6933 14 13.36 14.1 13.98 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
											User Info
										</p>
										<div class="col-6 pl-0 pr-36">
											<label for="" class="control-label pt-0">Nationality</label>
											<div class="">

												<select name="nationality" id="nationality" readonly disabled class="form-control conf-text">
													<option value="indian" <?php if(!empty($user->nationality)){ echo ($user->nationality == 'indian')? 'selected' : ''; } ?>>Indian</option>
													<option value="uae" <?php if(!empty($user->nationality)){ echo ($user->nationality == 'uae')? 'selected' : ''; } ?>>UAE</option>
													<option value="other"  <?php if(!empty($user->nationality)){ echo ($user->nationality == 'other')? 'selected' : ''; } ?>>Other</option>
												</select>
											</div>
										</div>
										<div class="col-6 pl-36 pr-0">
											<label for="" class=" control-label pt-0">Marital Status</label>
											<div class="">
												<select name="marital_status" id="marital_status" readonly disabled class="form-control conf-text">
												 <option value="married" <?php if(!empty($user->marital_status)){ echo ($user->marital_status == 'married')? 'selected' : ''; } ?>>Married</option>
												 <option value="unmarried" <?php if(!empty($user->marital_status)){ echo ($user->marital_status == 'unmarried')? 'selected' : ''; } ?>>Unmarried</option>
												</select>
											</div>
										</div>
										 <div class="col-6 pl-0 pr-36">
											<label for="" class="control-label pt-0">Originality</label>
											<div class="">
												<select name="originality" id="originality" readonly disabled class="form-control conf-text">
													<option value="indian" <?php if(!empty($user->originality)){ echo ($user->originality == 'indian')? 'selected' : ''; } ?>>Indian</option>
													<option value="dubai" <?php if(!empty($user->originality)){ echo ($user->originality == 'dubai')? 'selected' : ''; } ?>>Dubai</option>
												</select>
											</div>
										</div>
										<div class="col-6 pl-36 pr-0">
											<label for="" class=" control-label pt-0">languages</label>
											<div class="">
												<select name="languages" id="languages" readonly disabled class="form-control conf-text">
													<option value="english" <?php if(!empty($user->languages)){ echo ($user->languages == 'english')? 'selected' : ''; } ?>>English</option>
													<option value="hindi" <?php if(!empty($user->languages)){ echo ($user->languages == 'hindi')? 'selected' : ''; } ?>>Hindi</option>
												</select>
											</div>
										</div>
									</div>
								</div>
							{!! Form::close() !!} 
						</div>
                    </div>    
                    <div class="col-sm-5 pr-0 pl-4 @if(empty($user->id)) hidden @endif">
						<div class="border box-white">
							{!! Form::open(array('class'=>'form-horizontal','name'=>'user_edit_bio','id'=>'user_edit_bio','role'=>'form','enctype' => 'multipart/form-data')) !!} 
							<input type="hidden" name="id" value="{{(!empty($user->id))? $user->id : ''}}" />
							<div class="pl-16 pr-16" style="border-bottom: 1px solid #E4E7EC;">
								<div class="row">
									<div class="col-4 pb-10">
										<span style="font-size: 16px; font-weight: bold; margin-bottom: 16px;">Bio</span>
									</div>
									<div class="col-8 pb-10">
									<button type="button" class="btn-white edit_bio_btn fw-600" style="float: right;"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
										 Edit</button>
										<div class="save_btn_set hidden">
											<button id="user_bio_save" type="button" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right">
											Save</button>
											<button id="user_bio_cancel" type="button" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right">
											Cancel</button>
										</div>
									</div>
								</div>
							</div>
							<div class="clearfix"></div>
							 <div class="pl-16 pr-16">
								<p style="border: 1px solid #E4E7EC; padding: 8px 14px; border-radius: 8px;margin-top:10px;" class="mb-0 fs-14 c-47 fw-400 ">
									<textarea name="about" readonly disabled class="w-100 bio-text">{{(!empty($user->about))? $user->about :''}}</textarea></p>
							</div>
							{!! Form::close() !!} 
						</div>
                            
                        <div class="border box-white">
                            <div style="border-bottom: 1px solid #F2F4F7;" class="pl-16 pr-16 pb-10">
								<p style="font-size: 16px; font-weight: bold; margin-bottom: 12px;">Documents
									<a href="javascript:void(0)" class="link btn-white"  data-toggle="modal" data-target="#add_documents" style="float: right; border-radius: 4px; padding: 6px 12px;">Edit</a>
								</p>
							</div>
							<div class="document_preview">
								<div class="accordion accordion-flush pl-16 pr-16" id="accordionFlushExample">
								@if(!empty($user->id))
									<?php $cdocs = \App\Models\Contact_documents::where('user_id', $user->id)->get(); $i=1; ?>
									@foreach($cdocs as $cd)
									<?php 
									$title = '';
									$f_title = '';
									$exp_date = '';
									$age_date = date('Y-m-d', strtotime('+1 day', strtotime($cd->update_date)));
									if($cd->doc_type == 'trade'){
										$title   = 'Trade License';
										$f_title = 'Trade Number';
									}
									if($cd->doc_type == 'passport'){
										$title   = 'Passport';
										$f_title = 'Passport Number';
									}
									if($cd->doc_type == 'visa'){
										$title   = 'Visa';
										$f_title = 'Visa Number';
									}
									if($cd->doc_type == 'other'){
										$title 	 = 'Id Proff';
										$f_title = 'Id Number';
									}
									$id_num = (!empty($cd->id_number))? $cd->id_number : '';
									$exp_date = (!empty($cd->expiry_date))? $cd->expiry_date : '';
									?>
								  <div class="accordion-item pt-8 pb-8">
									<h2 class="accordion-header m-0" id="flush-headingOne_{{$i}}">
									  <button class="accordion-button collapsed p-0" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne_{{$i}}" aria-expanded="false" aria-controls="flush-collapseOne">
										<div class="row w-100 pl-16">
										<div class="col-10 p-0">
											<p class="m-0 p-0 lh-19 fw-400 c-1d fs-13">{{$title}}</p>
											<span class="lh-17 fw-400 c-47 fs-11">Uploaded {{$age_date}} ago</span>
										</div>
										<div class="col-2 pr-0 text-end">
											<span>
												<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M0.75 9C0.75 9 3.75 3 9 3C14.25 3 17.25 9 17.25 9C17.25 9 14.25 15 9 15C3.75 15 0.75 9 0.75 9Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
													<path d="M9 11.25C10.2426 11.25 11.25 10.2426 11.25 9C11.25 7.75736 10.2426 6.75 9 6.75C7.75736 6.75 6.75 7.75736 6.75 9C6.75 10.2426 7.75736 11.25 9 11.25Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
												</svg>
											</span>
											<span>
												<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M4.5 6.75L9 11.25L13.5 6.75" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
												</svg>
											</span>
										</div>
										</div>
									  </button>
									</h2>
									<div id="flush-collapseOne_{{$i}}" class="accordion-collapse collapse pt-8" aria-labelledby="flush-headingOne_{{$i}}" data-bs-parent="#accordionFlushExample">
									  <div class="accordion-body bg-f9 bor-8 b-1-e4">
										<div class="row">
											<div class="col-6">
												<div class="fs-12 lh-18 fw-400 c-47 w-100">{{$f_title}}</div>
												<div class="fs-12 lh-18 fw-400 c-1d w-100">{{$id_num}}</div>
											</div>
											<div class="col-6">
												<div class="fs-12 lh-18 fw-400 c-47 w-100">Expiry Date</div>
												<div class="fs-12 lh-18 fw-400 c-1d w-100">{{$exp_date}}</div>
											</div>
										</div>
									  </div>
									</div>
								  </div>
								  <?php $i++; ?>
								  @endforeach
								@endif
								</div>
							</div>
				
							<!-- Modal -->
							<div class="modal fade" id="add_documents" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
							  <div class="modal-dialog mw-736">
								<div class="modal-content">
								  <div class="modal-header pt-14 pb-14 pl-16 pr-16">
									<h5 class="modal-title fs-14 lh-24 c-10" id="exampleModalLabel">Documents</h5>
									<svg data-dismiss="modal" aria-label="Close" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M14 8L8 14M8 8L14 14M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>
								  </div>
								  {!! Form::open(array('url' => 'admin/add_documents','class'=>'','name'=>'add_documents','id'=>'add_documents','role'=>'form', 'enctype'=>'multipart/form-data')) !!}
								  <div class="modal-body">
									  <div class="pl-20 pr-20 pt-16 pb-24">
										<div class="row mb-4">
											<div class="col-6 pl-0">
												<label class="fs-11 fw-400 c-34 lh-17">Search your project</label>
												<select name="project_id" class="w-100 bor-8 fs-14 lh-20 fw-400 b-1-d0 pt-6 pb-6 pl-10 pr-10" id="project-ajax">
													<option>Search your project</option>
													@foreach(get_project_d() as $project)
														<option value="{{$project->id}}">{{$project->name}}</option>
													@endforeach
												</select>
											</div>
											<div class="col-6 pr-0">
												<label class="fs-11 fw-400 c-34 lh-17">Document Type</label>
												<select id="doc_type" name="doc_type" class="form-select bor-8 fs-14 lh-20 fw-400 b-1-d0 pt-6 pb-6 pl-10 pr-10" aria-label="Default select example">
												  <option selected>Select</option>
												  <option value="trade">Trade License</option>
												  <option value="passport">Passport</option>
												  <option value="visa">Visa</option>
												  <option value="other">Other</option>
												</select>
											</div>
										</div>
										<div class="row mt-4">
											<div class="b-1-e4 bg-ff bor-12 mt-4 mb-4 w-100 pl-0 pr-0 hidden" id="trade">
												<div class="row m-0 g-0 bb-1">
													<div class="col-12 pl-16 pr-16">
														<h2 class=" bb-0 fs-16 lh-24 fw-500 pt-12 pb-12 m-0 c-10">Documents</h2>
													</div>
												</div>
												<div class="row g-0 m-0 pl-16 pr-16 pt-16 pb-16">
													<div class="fs-14 lh-20 fw-500 c-10 pb-12">
														<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#D1FADF"/><path d="M13.3337 5.33325H8.00033C7.6467 5.33325 7.30756 5.47373 7.05752 5.72378C6.80747 5.97382 6.66699 6.31296 6.66699 6.66659V17.3333C6.66699 17.6869 6.80747 18.026 7.05752 18.2761C7.30756 18.5261 7.6467 18.6666 8.00033 18.6666H16.0003C16.3539 18.6666 16.6931 18.5261 16.9431 18.2761C17.1932 18.026 17.3337 17.6869 17.3337 17.3333V9.33325M13.3337 5.33325L17.3337 9.33325M13.3337 5.33325V9.33325H17.3337M14.667 12.6666H9.33366M14.667 15.3333H9.33366M10.667 9.99992H9.33366" stroke="#039855" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>&nbsp; Trade License
													</div>
													<div class="row pb-9 m-0 g-0">
														<div class="col-6 pr-8">
															<?php echo input_text('Trade License Number','track_id_number','Trade License Number','', '', 'required'); ?>
														</div>
														<div class="col-6">
															<?php echo input_text('Expiry Date','track_expiry_date','Expiry Date','', '', 'required'); ?>
														</div>
														<div class="col-12">
															<div class="input_box pb-6 relative w-100 ">
																<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Upload</label>
																<label class="custom-file-upload d-inline-flex">
																	<input type="file" name="track_attachment" accept="image/*" class="text col-8 mr-4">
																	<span class="btn bg-green p7_14 fs-14 lh-18 fw-600 c-ff col-4 ml-4">
																		<svg width="14" height="18" viewBox="0 0 14 18" fill="none" xmlns="http://www.w3.org/2000/svg">
																		<path d="M8.5 1.5H2.5C2.10218 1.5 1.72064 1.65804 1.43934 1.93934C1.15804 2.22064 1 2.60218 1 3V15C1 15.3978 1.15804 15.7794 1.43934 16.0607C1.72064 16.342 2.10218 16.5 2.5 16.5H11.5C11.8978 16.5 12.2794 16.342 12.5607 16.0607C12.842 15.7794 13 15.3978 13 15V6M8.5 1.5L13 6M8.5 1.5V6H13M10 9.75H4M10 12.75H4M5.5 6.75H4" stroke="#F2F4F7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
																		</svg> Choose a file
																	</span>
																</label>

															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="b-1-e4 bg-ff bor-12 mt-4 mb-4 w-100 pl-0 pr-0 hidden" id="passport">
												<div class="row m-0 g-0 bb-1">
													<div class="col-12 pl-16 pr-16">
														<h2 class=" bb-0 fs-16 lh-24 fw-500 pt-12 pb-12 m-0 c-10">Passport</h2>
													</div>
												</div>
												<div class="row g-0 m-0 pl-16 pr-16 pt-16 pb-16">
													<div class="fs-14 lh-20 fw-500 c-10 pb-12">
														<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#D1FADF"/><path d="M13.3337 5.33325H8.00033C7.6467 5.33325 7.30756 5.47373 7.05752 5.72378C6.80747 5.97382 6.66699 6.31296 6.66699 6.66659V17.3333C6.66699 17.6869 6.80747 18.026 7.05752 18.2761C7.30756 18.5261 7.6467 18.6666 8.00033 18.6666H16.0003C16.3539 18.6666 16.6931 18.5261 16.9431 18.2761C17.1932 18.026 17.3337 17.6869 17.3337 17.3333V9.33325M13.3337 5.33325L17.3337 9.33325M13.3337 5.33325V9.33325H17.3337M14.667 12.6666H9.33366M14.667 15.3333H9.33366M10.667 9.99992H9.33366" stroke="#039855" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>&nbsp; 
														Passport (ID)
													</div>
													<div class="row pb-9 m-0 g-0">
														<div class="col-6 pr-8">
															<?php echo input_text('Passport Number','passport_id_number','Passport Number','', '', 'required'); ?>
														</div>
														<div class="col-6">
															<?php echo input_text('Expiry Date','passport_expiry_date','Expiry Date','', '', 'required'); ?>
														</div>
														<div class="col-12">
															<div class="input_box pb-6 relative w-100 ">
																<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Upload</label>
																<label class="custom-file-upload d-inline-flex">
																	<input type="file" name="passport_attachment" accept="image/*" class="text col-8 mr-4">
																	<span class="btn bg-green p7_14 fs-14 lh-18 fw-600 c-ff col-4 ml-4">
																		<svg width="14" height="18" viewBox="0 0 14 18" fill="none" xmlns="http://www.w3.org/2000/svg">
																		<path d="M8.5 1.5H2.5C2.10218 1.5 1.72064 1.65804 1.43934 1.93934C1.15804 2.22064 1 2.60218 1 3V15C1 15.3978 1.15804 15.7794 1.43934 16.0607C1.72064 16.342 2.10218 16.5 2.5 16.5H11.5C11.8978 16.5 12.2794 16.342 12.5607 16.0607C12.842 15.7794 13 15.3978 13 15V6M8.5 1.5L13 6M8.5 1.5V6H13M10 9.75H4M10 12.75H4M5.5 6.75H4" stroke="#F2F4F7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
																		</svg> Choose a file
																	</span>
																</label>

															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="b-1-e4 bg-ff bor-12 mt-4 mb-4 w-100 pl-0 pr-0 hidden" id="visa">
												<div class="row m-0 g-0 bb-1">
													<div class="col-12 pl-16 pr-16">
														<h2 class=" bb-0 fs-16 lh-24 fw-500 pt-12 pb-12 m-0 c-10">Visa</h2>
													</div>
												</div>
												<div class="row g-0 m-0 pl-16 pr-16 pt-16 pb-16">
													<div class="fs-14 lh-20 fw-500 c-10 pb-12">
														<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#D1FADF"/><path d="M13.3337 5.33325H8.00033C7.6467 5.33325 7.30756 5.47373 7.05752 5.72378C6.80747 5.97382 6.66699 6.31296 6.66699 6.66659V17.3333C6.66699 17.6869 6.80747 18.026 7.05752 18.2761C7.30756 18.5261 7.6467 18.6666 8.00033 18.6666H16.0003C16.3539 18.6666 16.6931 18.5261 16.9431 18.2761C17.1932 18.026 17.3337 17.6869 17.3337 17.3333V9.33325M13.3337 5.33325L17.3337 9.33325M13.3337 5.33325V9.33325H17.3337M14.667 12.6666H9.33366M14.667 15.3333H9.33366M10.667 9.99992H9.33366" stroke="#039855" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>&nbsp; 
														Visa Card
													</div>
													<div class="row pb-9 m-0 g-0">
														<div class="col-6 pr-8">
															<?php echo input_text('Visa Number','visa_id_number','Visa Number','', '', 'required'); ?>
														</div>
														<div class="col-6">
															<?php echo input_text('Expiry Date','visa_expiry_date','Expiry Date','', '', 'required'); ?>
														</div>
														<div class="col-12">
															<div class="input_box pb-6 relative w-100 ">
																<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Upload</label>
																<label class="custom-file-upload d-inline-flex">
																	<input type="file" name="visa_attachment" accept="image/*" class="text col-8 mr-4">
																	<span class="btn bg-green p7_14 fs-14 lh-18 fw-600 c-ff col-4 ml-4">
																		<svg width="14" height="18" viewBox="0 0 14 18" fill="none" xmlns="http://www.w3.org/2000/svg">
																		<path d="M8.5 1.5H2.5C2.10218 1.5 1.72064 1.65804 1.43934 1.93934C1.15804 2.22064 1 2.60218 1 3V15C1 15.3978 1.15804 15.7794 1.43934 16.0607C1.72064 16.342 2.10218 16.5 2.5 16.5H11.5C11.8978 16.5 12.2794 16.342 12.5607 16.0607C12.842 15.7794 13 15.3978 13 15V6M8.5 1.5L13 6M8.5 1.5V6H13M10 9.75H4M10 12.75H4M5.5 6.75H4" stroke="#F2F4F7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
																		</svg> Choose a file
																	</span>
																</label>

															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="b-1-e4 bg-ff bor-12 mt-4 mb-4 w-100 pl-0 pr-0 hidden" id="other">
												<div class="row m-0 g-0 bb-1">
													<div class="col-12 pl-16 pr-16">
														<h2 class=" bb-0 fs-16 lh-24 fw-500 pt-12 pb-12 m-0 c-10">Identity</h2>
													</div>
												</div>
												<div class="row g-0 m-0 pl-16 pr-16 pt-16 pb-16">
													<div class="fs-14 lh-20 fw-500 c-10 pb-12">
														<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#D1FADF"/><path d="M13.3337 5.33325H8.00033C7.6467 5.33325 7.30756 5.47373 7.05752 5.72378C6.80747 5.97382 6.66699 6.31296 6.66699 6.66659V17.3333C6.66699 17.6869 6.80747 18.026 7.05752 18.2761C7.30756 18.5261 7.6467 18.6666 8.00033 18.6666H16.0003C16.3539 18.6666 16.6931 18.5261 16.9431 18.2761C17.1932 18.026 17.3337 17.6869 17.3337 17.3333V9.33325M13.3337 5.33325L17.3337 9.33325M13.3337 5.33325V9.33325H17.3337M14.667 12.6666H9.33366M14.667 15.3333H9.33366M10.667 9.99992H9.33366" stroke="#039855" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>&nbsp; 
														Identity (ID)
													</div>
													<div class="row pb-9 m-0 g-0">
														<div class="col-6 pr-8">
															<?php echo input_text('ID Number','id_number','ID Number','', '', 'required'); ?>
														</div>
														<div class="col-6">
															<?php echo input_text('Expiry Date','expiry_date','Expiry Date','', '', 'required'); ?>
														</div>
														<div class="col-12">
															<div class="input_box pb-6 relative w-100 ">
																<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Upload</label>
																<label class="custom-file-upload d-inline-flex">
																	<input type="file" name="attachment" accept="image/*" class="text col-8 mr-4">
																	<span class="btn bg-green p7_14 fs-14 lh-18 fw-600 c-ff col-4 ml-4">
																		<svg width="14" height="18" viewBox="0 0 14 18" fill="none" xmlns="http://www.w3.org/2000/svg">
																		<path d="M8.5 1.5H2.5C2.10218 1.5 1.72064 1.65804 1.43934 1.93934C1.15804 2.22064 1 2.60218 1 3V15C1 15.3978 1.15804 15.7794 1.43934 16.0607C1.72064 16.342 2.10218 16.5 2.5 16.5H11.5C11.8978 16.5 12.2794 16.342 12.5607 16.0607C12.842 15.7794 13 15.3978 13 15V6M8.5 1.5L13 6M8.5 1.5V6H13M10 9.75H4M10 12.75H4M5.5 6.75H4" stroke="#F2F4F7" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
																		</svg> Choose a file
																	</span>
																</label>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									  </div>
								  </div>
								  <div class="modal-footer pt-12 pb-12 pl-16 pr-16">
										<button type="button" class="btn btn_outline p7_14 fs-14 lh-18 fw-600 c-1d" data-dismiss="modal">Cancel</button>
										<button type="submit" class="btn bg-green p7_14 fs-14 lh-18 fw-600 c-ff" id="next_btn">submit</button>
								  </div>
								  <input type="hidden" name="user_id"  value="{{(!empty($user->id))? $user->id : ''}}" />
								  {!! Form::close() !!}
								</div>
							  </div>
							</div>
									
                        </div> 
						<div class="border box-white">
							<div class="row ml-0 mr-0 pl-16 pr-16">
							<div class="col-sm-6 pl-0 pr-0">
								<div class="material-switch">
									<input type="checkbox" name="public_permision" checked value="1" id="public_permision" />
									<label class="label-default" for="public_permision"></label>
									<span class="c-10 fs-16 fw-500 lh-24 pl-50">Public page</span> 
								</div>
							</div>
							<div class="col-sm-6 details pl-0 pr-0 text-end">
								<a target="_blank" href="@if(!empty($user->email)){{url('/user/'.$user->email)}}@else#@endif" class="btn-white open_media fw-600 link"><svg width="18" style="margin-right: 5px;" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 7C0.75 7 3.75 1 9 1C14.25 1 17.25 7 17.25 7C17.25 7 14.25 13 9 13C3.75 13 0.75 7 0.75 7Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 9.25C10.2426 9.25 11.25 8.24264 11.25 7C11.25 5.75736 10.2426 4.75 9 4.75C7.75736 4.75 6.75 5.75736 6.75 7C6.75 8.24264 7.75736 9.25 9 9.25Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
								View profile page</a>
							</div>
							</div>
							<div class="clearfix"></div>
						</div>
                    </div>
			</div>
        </div>
        <div id="assignment" class="tab-pane fade">
            <div class="col pl-0 pr-0">
                <div class="border box-white pb-0">
					{!! Form::open(array('class'=>'form-horizontal','name'=>'add_edit_target','id'=>'add_update_target','role'=>'form','enctype' => 'multipart/form-data')) !!}
						<div style="border-bottom: 1px solid #E4E7EC;" class="pl-16 pr-16 pb-10">
							<div style="font-size: 16px; font-weight: bold; margin-bottom: 8px;">Target
								<!-- -->
								<div class="btn-group list-inline-item" style="float: right;">
								<!-- dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false"-->
									<button type="button" class="btn btn-white">
											<span class="svg-icon fs-13 c-1d"><span id="selected_year">{{date('Y')}}</span>
												<!--<svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path fill-rule="evenodd" clip-rule="evenodd" d="M12.8288 5.57506L7.3096 11.1481C7.14806 11.3097 6.87883 11.3097 6.71729 11.1481L1.19806 5.57506C1.03652 5.41352 1.03652 5.14429 1.19806 4.98275L1.79037 4.39044C1.9519 4.2289 2.22114 4.2289 2.38267 4.39044L6.71729 8.7789C6.87883 8.94044 7.14806 8.94044 7.3096 8.7789L11.6442 4.41736C11.8057 4.25583 12.075 4.25583 12.2365 4.41736L12.8288 5.00967C12.9634 5.17121 12.9634 5.41352 12.8288 5.57506Z" fill="#667085"></path>
												</svg>-->
											</span>
									</button>
									<?php 
										$d1 = date('Y', strtotime('-1 years', strtotime(date('Y'))));
										$d2 = date('Y');
										$d3 = date('Y', strtotime('+1 years', strtotime(date('Y'))));
										$user_id = (!empty($user->id))? $user->id : '';
										$year = $d2;
										/*
									?>
									
									<ul class="dropdown-menu show_entry">
									
										<li class="dropdown-item fs-13 c-1d" for="p1_date">
											<input type="radio" name="target_year" value="{{$d1}}" id="p1_date" class="pagelimit">
											<label class="pl-8" for="p1_date">{{$d1}}</label>
										</li>
										<li class="dropdown-item fs-13 c-1d" for="p2_date">
											<input checked type="radio" name="target_year" value="{{$d2}}" id="p2_date" class="pagelimit">
											<label class="pl-8" for="p2_date">{{$d2}}</label>
										</li>
										<li class="dropdown-item fs-13 c-1d" for="p3_date">
											<input type="radio" name="target_year" value="{{$d3}}" id="p3_date" class="pagelimit">
											<label class="pl-8" for="p3_date">{{$d3}}</label>
										</li>
									</ul> */ ?>
								</div>
								<input type="hidden" name="target_year" value="{{$d2}}">
								<!-- -->
								
								<button type="button" class="btn-white edit_target_btn" style="float: right;margin-right: 8px;">
									<svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
									</svg>Edit
								</button>
								<div class="target_save_btn_set hidden" style="margin-top: -30px;margin-bottom: 41px;">
									<button id="target_edit_save" type="button" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right">Save</button>
									<button id="target_edit_cancel" type="button" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right">Cancel</button>
								</div>
							</div>
						</div>
                        <div class="clearfix"></div>
                        <div class="w-100">
						<table class="table table-striped table-hover dt-responsive table-bordered table_custome dataTable" cellspacing="0" width="100%" style="box-shadow: none; margin-bottom: 0px !important; border: 0px; margin-top: 0px !important;">
                                <thead>
                    	            <tr>
                    	                <td style="border: 0px; color: #667085 !important;">Month</td>
                    	                <th style="border: 0px;">Listings</th>
                    	                <th style="border: 0px;">Leads</th>
                    	                <th style="border: 0px;">Viewings</th>
                    	                <th style="border: 0px;">Transactions</th>
                    	            </tr>
                                </thead>
                                <tbody>
                             	   <tr>
                                 	    <td style="border: 0px; color: #101828 !important;">January</td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="jan_listing" type="text" value="{{target_item_show($year, $user_id, 'jan_listing')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="jan_leads" type="text" value="{{target_item_show($year, $user_id, 'jan_leads')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="jan_viewings" type="text" value="{{target_item_show($year, $user_id, 'jan_viewings')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="jan_transaction" type="text" value="{{target_item_show($year, $user_id, 'jan_transaction')}}" /></td>
                                    </tr>
                                    <tr>
                                 	    <td style="border: 0px;">February</td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="feb_listing" type="text" value="{{target_item_show($year, $user_id, 'feb_listing')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="feb_leads" type="text" value="{{target_item_show($year, $user_id, 'feb_leads')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="feb_viewings" type="text" value="{{target_item_show($year, $user_id, 'feb_viewings')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="feb_transaction" type="text" value="{{target_item_show($year, $user_id, 'feb_transaction')}}" /></td>
                                    </tr>
                                    <tr>
                                 	    <td style="border: 0px;">March</td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="mar_listing" type="text" value="{{target_item_show($year, $user_id, 'mar_listing')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="mar_leads" type="text" value="{{target_item_show($year, $user_id, 'mar_leads')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="mar_viewings" type="text" value="{{target_item_show($year, $user_id, 'mar_viewings')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="mar_transaction" type="text" value="{{target_item_show($year, $user_id, 'mar_transaction')}}" /></td>
                                    </tr>
                                    <tr>
                                 	    <td style="border: 0px;">April</td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="apr_listing" type="text" value="{{target_item_show($year, $user_id, 'apr_listing')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="apr_leads" type="text" value="{{target_item_show($year, $user_id, 'apr_leads')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="apr_viewings" type="text" value="{{target_item_show($year, $user_id, 'apr_viewings')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="apr_transaction" type="text" value="{{target_item_show($year, $user_id, 'apr_transaction')}}" /></td>
                                    </tr>
                                    <tr>
                                 	    <td style="border: 0px;">May</td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="may_listing" type="text" value="{{target_item_show($year, $user_id, 'may_listing')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="may_leads" type="text" value="{{target_item_show($year, $user_id, 'may_leads')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="may_viewings" type="text" value="{{target_item_show($year, $user_id, 'may_viewings')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="may_transaction" type="text" value="{{target_item_show($year, $user_id, 'may_transaction')}}" /></td>
                                    </tr>
                                    <tr>
                                 	    <td style="border: 0px;">June</td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="jun_listing" type="text" value="{{target_item_show($year, $user_id, 'jun_listing')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="jun_leads" type="text" value="{{target_item_show($year, $user_id, 'jun_leads')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="jun_viewings" type="text" value="{{target_item_show($year, $user_id, 'jun_viewings')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="jun_transaction" type="text" value="{{target_item_show($year, $user_id, 'jun_transaction')}}" /></td>
                                    </tr>
                                    <tr>
                                 	    <td style="border: 0px;">July</td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="jul_listing" type="text" value="{{target_item_show($year, $user_id, 'jul_listing')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="jul_leads" type="text" value="{{target_item_show($year, $user_id, 'jul_leads')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="jul_viewings" type="text" value="{{target_item_show($year, $user_id, 'jul_viewings')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="jul_transaction" type="text" value="{{target_item_show($year, $user_id, 'jul_transaction')}}" /></td>
                                    </tr>
                                    <tr>
                                 	    <td style="border: 0px;">August</td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="aug_listing" type="text" value="{{target_item_show($year, $user_id, 'aug_listing')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="aug_leads" type="text" value="{{target_item_show($year, $user_id, 'aug_leads')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="aug_viewings" type="text" value="{{target_item_show($year, $user_id, 'aug_viewings')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="aug_transaction" type="text" value="{{target_item_show($year, $user_id, 'aug_transaction')}}" /></td>
                                    </tr>
                                    <tr>
                                 	    <td style="border: 0px;">September</td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="sep_listing" type="text" value="{{target_item_show($year, $user_id, 'sep_listing')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="sep_leads" type="text" value="{{target_item_show($year, $user_id, 'sep_leads')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="sep_viewings" type="text" value="{{target_item_show($year, $user_id, 'sep_viewings')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="sep_transaction" type="text" value="{{target_item_show($year, $user_id, 'sep_transaction')}}" /></td>
                                    </tr>
                                    <tr>
                                 	    <td style="border: 0px;">October</td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="oct_listing" type="text" value="{{target_item_show($year, $user_id, 'oct_listing')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="oct_leads" type="text" value="{{target_item_show($year, $user_id, 'oct_leads')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="oct_viewings" type="text" value="{{target_item_show($year, $user_id, 'oct_viewings')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="oct_transaction" type="text" value="{{target_item_show($year, $user_id, 'oct_transaction')}}" /></td>
                                    </tr>
                                    <tr>
                                 	    <td style="border: 0px;">November</td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="nov_listing" type="text" value="{{target_item_show($year, $user_id, 'nov_listing')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="nov_leads" type="text" value="{{target_item_show($year, $user_id, 'nov_leads')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="nov_viewings" type="text" value="{{target_item_show($year, $user_id, 'nov_viewings')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="nov_transaction" type="text" value="{{target_item_show($year, $user_id, 'nov_transaction')}}" /></td>
                                    </tr>
                                    <tr>
                                 	    <td style="border: 0px;">December</td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="dec_listing" type="text" value="{{target_item_show($year, $user_id, 'dec_listing')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="dec_leads" type="text" value="{{target_item_show($year, $user_id, 'dec_leads')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="dec_viewings" type="text" value="{{target_item_show($year, $user_id, 'dec_viewings')}}" /></td>
                                        <td style="border: 0px;"><input class="t_input no_input" readonly disabled name="dec_transaction" type="text" value="{{target_item_show($year, $user_id, 'dec_transaction')}}" /></td>
                                    </tr>
                                </tbody>
                            </table>
						</div>
						<input type="hidden" name="user_id" value="{{(!empty($user->id))? $user->id : ''}}" />
					{!! Form::close() !!}
                </div>
            </div>
        </div>
		@if(!empty($user->id))
        <div id="permissions" class="tab-pane pt4 fade">
            <div class="col-sm-12 pl-0 pr-4">
            <div class="border box-white">
               <div style="border-bottom: 1px solid #E4E7EC;" class="pl-16 pr-16 pb-10">
					<p style="font-size: 16px; font-weight: bold; margin-bottom: 6px;">Individual Permissions
						<!--<a href="#" class="btn-white" style="float: right; border: 1px solid #E4E7EC; border-radius: 6px; color: #344054;"><svg width="14" height="16" viewBox="0 0 14 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.84006 2.39982L2.36673 8.19315C2.16006 8.41315 1.96006 8.84649 1.92006 9.14649L1.6734 11.3065C1.58673 12.0865 2.14673 12.6198 2.92006 12.4865L5.06673 12.1198C5.36673 12.0665 5.78673 11.8465 5.9934 11.6198L11.4667 5.82649C12.4134 4.82649 12.8401 3.68649 11.3667 2.29315C9.90006 0.913152 8.78673 1.39982 7.84006 2.39982Z" stroke="#667085" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M6.92676 3.36621C7.21342 5.20621 8.70676 6.61288 10.5601 6.79954" stroke="#667085" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 14.667H13" stroke="#667085" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
						 Edit</a>--></p>
				</div>
				<?php
				$userid = $user->id;
				function permission_checkbox($userid, $name,$id, $label, $module){
					$val = iupchk($userid, $name, $module);
					$checked='';
					if($val == 1){
						$checked = 'checked';
					}
					echo '<div class="col" >
								<label for="'.$id.'" style="padding-top: 0px !important;">
								<input value="'.$val.'" '.$checked.' type="checkbox" name="'.$name.'" user-id="'.$userid.'" data-type="'.$module.'" id="'.$id.'" class="form-check-input permission_check" />  <span class="up">'.$label.'</span></label>
							</div>';
				}
				$modules = array('property'=>'Property', 'project'=>'Project', 'inquiries'=>'Inquiries', 'contacts'=>'Contacts', 
				'deals'=>'Deals', 'contents'=>'Contents', 'location'=>'Location', 'users'=>'Users');
				?>
				<div class="row ml-0 mr-0 pl-24 pr-24">
					@foreach($modules as $k=>$v)
						<div class="rowing" style="padding-top: 20px;">
						<?php 
							permission_checkbox($userid, 'add_new', $k.'_add','Add New '.$v, $k); 
							permission_checkbox($userid, 'update', $k.'_update','Update '.$v, $k); 
							permission_checkbox($userid, 'view', $k.'_view','View '.$v, $k); 
							permission_checkbox($userid, 'remove', $k.'_delete','Delete '.$v, $k); 
							permission_checkbox($userid, 'publish', $k.'_publish','Publish '.$v, $k); 
						?>
						</div>
					@endforeach
                </div>
              </div>
			</div>
        </div>
		@endif
      </div>
</div>
<script>
$(document).ready(function(){	
	$('#doc_type').on('change', function() {
		$('#trade').addClass('hidden');
		$('#passport').addClass('hidden');
		$('#visa').addClass('hidden');
		$('#other').addClass('hidden');
		
		$('#'+this.value).removeClass('hidden');
	});
	
	$('#update_contact input, #update_contact textarea, #update_contact select').attr('readonly', 'readonly');
	$('#update_contact input, #update_contact textarea, #update_contact select').prop("disabled", true);
	$('#update_contact #more_phone, #update_contact #more_email').css('pointer-events','none');	
	$('#contact_btn_save').on('click', function(){
		var form_data = $('#update_contact').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_contact',
			type: "POST",
			data:  form_data,
			success: function(data){
				console.log(data);
				setTimeout(function() {
					$('#contact_btn_save').addClass('hidden');
					$('#contact_btn_cancel').addClass('hidden');
					$('#contact_btn_edit').removeClass('hidden');

					$('#update_contact input, #update_contact textarea, #update_contact select').attr('readonly', 'readonly');
					$('#update_contact input, #update_contact textarea, #update_contact select').prop("disabled", true);
					$('#update_contact #more_phone, #update_contact #more_email').css('pointer-events','none');
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#contact_btn_cancel').on('click', function(){
		$('#contact_btn_save').addClass('hidden');
		$('#contact_btn_cancel').addClass('hidden');
		$('#contact_btn_edit').removeClass('hidden');
		
		$('#update_contact input, #update_contact textarea, #update_contact select').attr('readonly', 'readonly');
		$('#update_contact input, #update_contact textarea, #update_contact select').prop("disabled", true);
		$('#update_contact #more_phone, #update_contact #more_email').css('pointer-events','none');
	});
	// bio save and cancel
	$('.edit_bio_btn').on('click', function(){
		$('.save_btn_set').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('textarea.bio-text').attr('readonly', false);
		$('textarea.bio-text').prop("disabled", false);
	});
	$('#user_bio_save').on('click', function(){
		var form_data = $('#user_edit_bio').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_bio',
			type: "POST",
			data:  form_data,
			success: function(data){
				setTimeout(function() {
					$('.save_btn_set').addClass('hidden');
					$('.edit_bio_btn').removeClass('hidden');
					$('textarea.bio-text').attr('readonly', true);
					$('textarea.bio-text').prop("disabled", true);
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#user_bio_cancel').on('click', function(){
		$('.save_btn_set').addClass('hidden');
		$('.edit_bio_btn').removeClass('hidden');
		
		$('textarea.bio-text').attr('readonly', true);
		$('textarea.bio-text').prop("disabled", true);
	});	

// information save and cancel
	$('.edit_information_btn').on('click', function(){
		$('.information_save_btn_set').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('input.information-text').attr('readonly', false);
		$('input.information-text').prop("disabled", false);
	});

	$('#user_information_save').on('click', function(){
		var form_data = $('#user_edit_information').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_information',
			type: "POST",
			data:  form_data,
			success: function(data){
				setTimeout(function() {
					$('.information_save_btn_set').addClass('hidden');
					$('.edit_information_btn').removeClass('hidden');
					$('input.information-text').attr('readonly', true);
					$('input.information-text').prop("disabled", true);
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#user_information_cancel').on('click', function(){
		$('.information_save_btn_set').addClass('hidden');
		$('.edit_information_btn').removeClass('hidden');
		
		$('input.information-text').attr('readonly', true);
		$('input.information-text').prop("disabled", true);
	});	

// work save and cancel
	$('.edit_work_btn').on('click', function(){
		$('.work_save_btn_set').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('input.work-text').attr('readonly', false);
		$('input.work-text').prop("disabled", false);
		$('select.work-text').attr("readonly", false);
		$('select.work-text').prop("disabled", false);
	});
	$('#user_work_save').on('click', function(){
		var form_data = $('#user_edit_work').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_work',
			type: "POST",
			data:  form_data,
			success: function(data){
				setTimeout(function() {
					$('.work_save_btn_set').addClass('hidden');
					$('.edit_work_btn').removeClass('hidden');
					$('input.work-text').attr('readonly', true);
					$('input.work-text').prop("disabled", true);
					$('select.work-text').attr("readonly", true);
					$('select.work-text').prop("disabled", true);
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#user_work_cancel').on('click', function(){
		$('.work_save_btn_set').addClass('hidden');
		$('.edit_work_btn').removeClass('hidden');
		
		$('input.work-text').attr('readonly', true);
		$('input.work-text').prop("disabled", true);
		$('select.work-text').attr("readonly", true);
		$('select.work-text').prop("disabled", true);
	});	

// confidentail save and cancel
	$('.edit_conf_btn').on('click', function(){
		$('.conf_save_btn_set').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('select.conf-text').attr('readonly', false);
		$('select.conf-text').prop("disabled", false);
	});
	$('#user_conf_save').on('click', function(){
		var form_data = $('#user_edit_conf').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_conf',
			type: "POST",
			data:  form_data,
			success: function(data){


				setTimeout(function() {
					$('.conf_save_btn_set').addClass('hidden');
					$('.edit_conf_btn').removeClass('hidden');
					$('select.conf-text').attr('readonly', true);
					$('select.conf-text').prop("disabled", true);
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#user_conf_cancel').on('click', function(){
		$('.conf_save_btn_set').addClass('hidden');
		$('.edit_conf_btn').removeClass('hidden');
		
		$('select.conf-text').attr('readonly', true);
		$('select.conf-text').prop("disabled", true);
	});	

// personal save and cancel
	$('.edit_personal_btn').on('click', function(){
		$('.personal_save_btn_set').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('input.personal-text').attr('readonly', false);
		$('input.personal-text').prop("disabled", false);
	});
	$('#user_personal_save').on('click', function(e){
		e.preventDefault();
		var form_data = $('#user_edit_personal').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_personal',
			type: "POST",
			data:  form_data,
			success: function(data){
				setTimeout(function() {
					$('.personal_save_btn_set').addClass('hidden');
					$('.edit_personal_btn').removeClass('hidden');
					$('input.personal-text').attr('readonly', true);
					$('input.personal-text').prop("disabled", true);
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#user_personal_cancel').on('click', function(){
		$('.personal_save_btn_set').addClass('hidden');
		$('.edit_personal_btn').removeClass('hidden');
		
		$('input.personal-text').attr('readonly', true);
		$('input.personal-text').prop("disabled", true);
	});	
	$("input[name='mobile_phone']").intlTelInput({"initialCountry":"ae"});
	$('#image_icon').on('click', function(){
		$('#user_img_save').removeClass('hidden');
	});

	$('.edit_target_btn').on('click', function(){
		$('.target_save_btn_set').removeClass('hidden');
		$('input.t_input').attr('readonly', false);
		$('input.t_input').prop("disabled", false);
		$(this).addClass('hidden');
		$('input.t_input').removeClass('no_input');
	});

	$('#target_edit_cancel').on('click', function(){
		$('.target_save_btn_set').addClass('hidden');
		$('.edit_target_btn').removeClass('hidden');
		$('input.t_input').attr('readonly', true);
		$('input.t_input').prop("disabled", true);
		$('input.t_input').addClass('no_input');
	});

	$('#target_edit_save').on('click', function(){
		var form_data = $('#add_update_target').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/add_update_target',
			type: "POST",
			data:  form_data,
			success: function(data){
				setTimeout(function(){
					$('.target_save_btn_set').addClass('hidden');
					$('.edit_target_btn').removeClass('hidden');
					$('input.t_input').attr('readonly', true);
					$('input.t_input').prop("disabled", true);
					$('input.t_input').addClass('no_input');
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});

	});
	$('#doc_type').on('change', function() {
		$('#trade').addClass('hidden');
		$('#passport').addClass('hidden');
		$('#visa').addClass('hidden');
		$('#other').addClass('hidden');
		$('#'+this.value).removeClass('hidden');
	});
</script>
<script>
var expanded = false;
function showCheckboxes() {
  var checkboxes = document.getElementById("checkboxes");
  if(!expanded){
    checkboxes.style.display = "block";
    expanded = true;
  }else{
    checkboxes.style.display = "none";
    expanded = false;
  }
}
$(document).ready(function(){
	$('.permission_check').on('change', function() {
		var id= $(this).attr('id');
		var module = $(this).attr('data-type');
		var userid = $(this).attr('user-id');
		var name = $(this).attr('name');
		var value = 0;
		if(this.checked){
			value = 1;
		}
		$.ajax({
			url:'{{ url('/')}}/admin/module_permission',
			type: "POST",
			data:{
				   "cta_key" : name,
				   "value" : value,
				   "module" : module,
				   "userid" : userid,
				   "_token": "{!! csrf_token() !!}"
				   },
			success: function(data){
			},error: function(e){
				console.log(e);
			}
		});
	});
});
</script>
@endsection
@push('scripts')
@endpush