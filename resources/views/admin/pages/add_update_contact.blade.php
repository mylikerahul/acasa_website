@extends("admin.admin_app")
@section("content")
<style>
	.line_verticle{width: 1px;height: 26px;transform: matrix(0, 1, 1, 0, 0, 0);position: absolute;top: 4px;right: 12px;}
	.line_horizontal{width: 1px;height:100%;position: absolute;top: 18px;right: 34px;z-index: 1;}
	.z-i-2{z-index:2;position: relative;}
	.pr-40{padding-right:40px;}
	.accordion-item{border: 1px solid #F2F4F7;}
	.accordion-button:not(.collapsed) {background-color:unset;box-shadow: unset;}
	input[type="file"]::file-selector-button {display:none;}
	.custom-file-upload {cursor: pointer;}
	#main .dropdown-toggle::after{content:unset;}
	.more_phone .intl-tel-input{width:89%;}
	.more_phone .text{width:100% !important;}
	.b-1-d9{border: 1px solid #D92D20;}
	.bb-1-fe{border-bottom:1px solid #FECDCA;}
	#comments_content{height: 658px;overflow: auto;display: block;}
</style>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<?php 
$enqs = \App\Models\Enquire::where('contact_id', $contact->id)->get(); 
$periority ='';
?>
<div id="main" class="row pt-16 pb-16 pl-24 pr-24 bg-f6">
	<div class="col-8 pl-0 pr-4">
		<div class="w-100 pt-18 pb-18 bor-12 {{($periority == 'high')? 'b-1-d9 bg-ffa' : 'b-1-e4 bg-ff'}} mb-4">
			<div class="row pb-12 m-0 g-0 {{($periority == 'high')? 'bb-1-fe' : 'bb-1'}}">
				<div class="col-8">
					<div class="d-flex pl-16">
						<div class="d-inline">
							<svg width="38" height="38" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg">
								<rect x="0.5" y="0.5" width="37" height="37" rx="7.5" fill="#FEF0C7"/>
								<path d="M8.5 14.125C8.5 12.676 9.676 11.5 11.125 11.5H26.875C28.324 11.5 29.5 12.676 29.5 14.125V23.875C29.5 24.5712 29.2234 25.2389 28.7312 25.7312C28.2389 26.2234 27.5712 26.5 26.875 26.5H11.125C10.4288 26.5 9.76113 26.2234 9.26884 25.7312C8.77656 25.2389 8.5 24.5712 8.5 23.875V14.125ZM14.8915 18.571C15.1588 18.571 15.4235 18.5184 15.6705 18.4161C15.9174 18.3138 16.1418 18.1638 16.3308 17.9748C16.5198 17.7858 16.6698 17.5614 16.7721 17.3145C16.8744 17.0675 16.927 16.8028 16.927 16.5355C16.927 16.2682 16.8744 16.0035 16.7721 15.7565C16.6698 15.5096 16.5198 15.2852 16.3308 15.0962C16.1418 14.9072 15.9174 14.7572 15.6705 14.6549C15.4235 14.5526 15.1588 14.5 14.8915 14.5C14.3517 14.5 13.8339 14.7145 13.4522 15.0962C13.0705 15.4779 12.856 15.9957 12.856 16.5355C12.856 17.0753 13.0705 17.5931 13.4522 17.9748C13.8339 18.3565 14.3517 18.571 14.8915 18.571ZM12.787 19.588C12.4457 19.588 12.1183 19.7236 11.877 19.965C11.6356 20.2063 11.5 20.5337 11.5 20.875C11.5 21.4336 11.6868 21.9762 12.0306 22.4165C12.3744 22.8568 12.8556 23.1695 13.3975 23.305L13.477 23.326C14.407 23.5585 15.3775 23.5585 16.306 23.326L16.387 23.3065C16.9289 23.171 17.4101 22.8583 17.7539 22.418C18.0977 21.9777 18.2845 21.4351 18.2845 20.8765C18.2847 20.7074 18.2516 20.5398 18.187 20.3835C18.1224 20.2272 18.0276 20.0852 17.9081 19.9655C17.7885 19.8458 17.6466 19.7509 17.4904 19.6861C17.3341 19.6213 17.1666 19.588 16.9975 19.588H12.787ZM21.25 16C21.0511 16 20.8603 16.079 20.7197 16.2197C20.579 16.3603 20.5 16.5511 20.5 16.75C20.5 16.9489 20.579 17.1397 20.7197 17.2803C20.8603 17.421 21.0511 17.5 21.25 17.5H25.75C25.9489 17.5 26.1397 17.421 26.2803 17.2803C26.421 17.1397 26.5 16.9489 26.5 16.75C26.5 16.5511 26.421 16.3603 26.2803 16.2197C26.1397 16.079 25.9489 16 25.75 16H21.25ZM21.25 20.5C21.0511 20.5 20.8603 20.579 20.7197 20.7197C20.579 20.8603 20.5 21.0511 20.5 21.25C20.5 21.4489 20.579 21.6397 20.7197 21.7803C20.8603 21.921 21.0511 22 21.25 22H25.75C25.9489 22 26.1397 21.921 26.2803 21.7803C26.421 21.6397 26.5 21.4489 26.5 21.25C26.5 21.0511 26.421 20.8603 26.2803 20.7197C26.1397 20.579 25.9489 20.5 25.75 20.5H21.25Z" fill="#DC6803"/>
								<rect x="0.5" y="0.5" width="37" height="37" rx="7.5" stroke="#DC6803"/>
							</svg>
						</div>
						<div class="d-inline pl-8">
							<div class="fs-12 fw-400 lh-18 c-10 w-100">Contact • <a href="javascript:void(0)">C{{$contact->id}}</a></div>
							<div class="w-100">
								<div class="d-inline fs-16 fw-500 lh-24 c-10">{{$contact->name}}</div>
								<div class="d-inline bg-ec pt-2 pb-2 pl-6 pr-6 ml-4 mr-4 fs-12 fw-400 lh-18 c-02 br-100">
								Active <svg width="12" height="6" viewBox="0 0 12 6" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M1.5 0.75L6 5.25L10.5 0.75" stroke="#12B76A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
								</svg></div>
								<div class="d-inline bg-f2 pt-2 pb-2 pl-6 pr-6 ml-4 mr-4 fs-12 fw-400 lh-18 c-10 br-100">{{strtoupper($contact->type)}}</div>
								<div class="d-inline bg-f2 pt-2 pb-2 pl-6 pr-6 ml-4 mr-4 fs-12 fw-400 lh-18 c-10 br-100">{{strtoupper($contact->item_type)}}</div>
								<div class="d-inline bg-f2 pt-2 pb-2 pl-6 pr-6 ml-4 mr-4 fs-12 fw-400 lh-18 c-10 br-100">{{count($enqs)}} Inquiries</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-4 pl-0 pr-16 text-right">
				
					<a href="{{  url('admin/contact/delete/'.Crypt::encryptString($contact->id)) }}" onclick="return confirm('Are you sure? You will not be able to recover this user and related Contact data.')" class="link d-inline ml-4">
						<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect x="0.5" y="0.5" width="31" height="31" rx="7.5" fill="#FFFBFA"/>
							<path d="M9.25 11.5H10.75M10.75 11.5H22.75M10.75 11.5V22C10.75 22.3978 10.908 22.7794 11.1893 23.0607C11.4706 23.342 11.8522 23.5 12.25 23.5H19.75C20.1478 23.5 20.5294 23.342 20.8107 23.0607C21.092 22.7794 21.25 22.3978 21.25 22V11.5H10.75ZM13 11.5V10C13 9.60218 13.158 9.22064 13.4393 8.93934C13.7206 8.65804 14.1022 8.5 14.5 8.5H17.5C17.8978 8.5 18.2794 8.65804 18.5607 8.93934C18.842 9.22064 19 9.60218 19 10V11.5" stroke="#D92D20" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<rect x="0.5" y="0.5" width="31" height="31" rx="7.5" stroke="#FDA29B"/>
						</svg>
					</a>
					<a data-toggle="modal" data-target="#modal_email_to_client" class="link d-inline ml-4 mr-4">
						<svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M23.5 11.5C23.5 10.675 22.825 10 22 10H10C9.175 10 8.5 10.675 8.5 11.5M23.5 11.5V20.5C23.5 21.325 22.825 22 22 22H10C9.175 22 8.5 21.325 8.5 20.5V11.5M23.5 11.5L16 16.75L8.5 11.5" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							<rect x="0.5" y="0.5" width="31" height="31" rx="7.5" stroke="#D0D5DD"/>
						</svg>
					</a>
					<div class="d-inline ml-4">
					@if(iupcheck('add_new', 'inquiries') == 1)
						<button data-toggle="modal" data-target="#add_inquiry" class="btn bg-green bor-8 fs-14 lh-18 fw-600 c-ff pt-7 pb-7 pl-14 pr-14">New Inquiry</button>
					@endif
					</div>
				</div>
			</div>	
			<div class="row pt-12 pl-16 pr-16 m-0 g-0">
				<div class="col-3">
					<?php 
						$con = (!empty($contact->phone))? explode(',',$contact->phone) : ''; 
						$c_count = (!empty($con))? count($con) : 0;
					?>
					<span class="d-block fs-12 fw-400 lh-18 c-66">Phone({{$c_count}})</span>
					<div class="d-block fs-12 fw-400 lh-18 c-00 dropdown">
					  <button class="btn dropdown-toggle fs-12 fw-400 lh-18 c-00 p-0" type="button" id="phone_drop" data-bs-toggle="dropdown" aria-expanded="false">
					  {{(!empty($con[0]))? $con[0] : ''}}&nbsp;<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M4.5 6.75L9 11.25L13.5 6.75" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					  </button>
					  <ul class="dropdown-menu" aria-labelledby="phone_drop">
						@if(!empty($con))
							@foreach($con as $c)
							<li class="fs-12 fw-400 lh-18 c-00"><a class="fs-12 fw-400 lh-18 c-00" href="tel:{{$c}}">{{$c}}</a></li>
							@endforeach
						@endif
					  </ul>
					</div>
				</div>
				<div class="col-3">
					<?php 
						$con_email = (!empty($contact->email))? explode(',',$contact->email) : ''; 
						$email_count = (!empty($con_email))? count($con_email) : 0;
					?>
					<span class="d-block fs-12 fw-400 lh-18 c-66">Email({{$email_count}})</span>
					<div class="d-block fs-12 fw-400 lh-18 c-00 dropdown">
					  <button class="btn dropdown-toggle fs-12 fw-400 lh-18 c-00 p-0" type="button" id="phone_drop" data-bs-toggle="dropdown" aria-expanded="false">
					  {{(!empty($con_email[0]))? $con_email[0] : ''}}&nbsp;<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M4.5 6.75L9 11.25L13.5 6.75" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					  </button>
					  <ul class="dropdown-menu" aria-labelledby="phone_drop">
						@if(!empty($con_email))
							@foreach($con_email as $c)
							<li class="fs-12 fw-400 lh-18 c-00"><a class="fs-12 fw-400 lh-18 c-00" href="tel:{{$c}}">{{$c}}</a></li>
							@endforeach
						@endif
					  </ul>
					</div>	
				</div>
				<div class="col-3">
					<?php  
						$sharing_with = (!empty($contact->sharing_with))? $contact->sharing_with : array();
					if(!empty($sharing_with)){
						if(strpos($sharing_with, ',') !== false){
							$sharing_with = explode(",",$sharing_with);
						}else{
							$sharing_with= array($sharing_with);
						}
						$sharing_count = (!empty($sharing_with))? count($sharing_with) : 0;
						$sharings = \App\Models\User::whereIn('id', $sharing_with)->orderby('id','asc')->get();
					?>
					<span class="d-block fs-12 fw-400 lh-18 c-66">Shares with ({{$sharing_count}})</span>
					<div class="d-block fs-12 fw-400 lh-18 c-00">
					@foreach($sharings as $agent)
						<div class="d-inline pr-4">
							@if($agent->image_icon)
								<img src="{{ URL::asset('public/upload/members/'.$agent->image_icon.'-s.jpg') }}" width="24" height="24" alt="PICK" class="img-circle">
							@else
								<img src="{{ URL::asset('public/admin_assets/images/guy.jpg') }}" width="24" height="24" alt="PICK" class="img-circle" />
							@endif
						</div>
					@endforeach
						<div class="d-inline pr-4">
							<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M4.5 6.75L9 11.25L13.5 6.75" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</div>
					</div>
				<?php } ?>
				</div>
				<div class="col-3">
					<span class="d-block fs-12 fw-400 lh-18 c-66">Contact Owners</span>
					<div class="d-block fs-12 fw-400 lh-18 c-00">
						<div class="d-inline pr-4">
							<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
								<rect width="18" height="18" rx="9" fill="white"/>
								<rect width="18" height="18" rx="9" fill="url(#pattern0)"/>
								<defs>
								<pattern id="pattern0" patternContentUnits="objectBoundingBox" width="1" height="1">
								<use xlink:href="#image0_1284_23159" transform="translate(0 -0.25) scale(0.003125)"/>
								</pattern>
								<image id="image0_1284_23159" width="320" height="480" xlink:href="data:image/jpeg;base64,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"/>
								</defs>
							</svg>
						</div>
						<div class="d-inline">
							{{$contact->name}}
						</div>
					</div>
				</div>				
			</div>
		</div>
		<div class="w-100 pt-16 pb-16 m-0 g-0 hidden">
			<div class="d-block fs-14 lh-20 fw-500">
				<div class="d-inline bg-f2 c-10 pt-6 pb-6 pl-12 pr-12 mr-2 b-1-d0 bor-8">Details</div>
				<div class="d-inline c-66 pt-6 pb-6 pl-12 pr-12 mr-2">Related</div>
				<div class="d-inline c-66 pt-6 pb-6 pl-12 pr-12 mr-2">Email</div>
				<div class="d-inline c-1d pt-6 pb-6 pl-12 pr-12 mr-2 bg-ff lh-18 fw-600 b-1-d0 bor-8">More <svg width="12" height="6" viewBox="0 0 12 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 0.75L6 5.25L10.5 0.75" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
			</div>
		</div>
		<div class="row border-box m-0 g-0 pt-12 pb-10 bg-ff mb-4 mt-4">
			<div class="row m-0 g-0 bb-1">
				<div class="col-8 p-0">
					<h2 class="pl-16 pt-15 bb-0" id="agent_detail">Information</h2>
				</div>
				<div class="col-4 pt-12 pb-12 pr-12 ">
					<button id="contact_btn_edit" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 ml-4 lh-18 fw-600 c-1d bg-ff pull-right">
						<svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 13.9999H14.75M11.375 1.62493C11.6734 1.32656 12.078 1.15894 12.5 1.15894C12.7089 1.15894 12.9158 1.20009 13.1088 1.28004C13.3019 1.36 13.4773 1.47719 13.625 1.62493C13.7727 1.77266 13.8899 1.94805 13.9699 2.14108C14.0498 2.33411 14.091 2.54099 14.091 2.74993C14.091 2.95886 14.0498 3.16574 13.9699 3.35877C13.8899 3.5518 13.7727 3.72719 13.625 3.87493L4.25 13.2499L1.25 13.9999L2 10.9999L11.375 1.62493Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>&nbsp;
						Edit
					</button>
					
					<button id="contact_btn_save" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right hidden">
						Save
					</button>
					
					<button id="contact_btn_cancel" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right hidden">
						Cancel
					</button>
				</div>
			</div>
			<form id="update_contact" method="post">
				{{ csrf_field() }}
				<div class="row pt-16 pb-9 pl-16 pr-16 m-0">
					<div class="col-6 pr-8">
						<?php 
						$name = (!empty($contact->name))? $contact->name : '';
						$fn='';
						$ln='';
						if($name !=''){
							if(strpos($name,' ') !== false){
								$cn = explode(" ",$name);
								$fn=$cn[0];
								$ln=$cn[1];
							}
						}
						$first_name = (!empty($contact->first_name))? $contact->first_name : $fn;
						$last_name = (!empty($contact->last_name))? $contact->last_name : $ln;
						echo input_text('First Name','first_name','First Name',$first_name,'','id');
						$email_status = (!empty($contact->email_status))? $contact->email_status : '';
						$cell_status = (!empty($contact->cell_status))? $contact->cell_status : '';
							echo input_radio('','cell_status',$cell_status,array('no'=>'Do Not Call','yes'=>'Allow Call'));
							echo input_text('Mobile','phone[]','Mobile',(!empty($con[0]))? $con[0] : '' ,'arrow_right', '', 'more_phone','number');
							if(!empty($con)){
								$i= 1;
								foreach($con as $c){
									if($i > 1){
										echo input_text('Mobile '. $i,'phone[]','Mobile',$c,'arrow_right','id', '', 'number'); 
									}
									$i++;
								}
							}
							$contact_type = array('select'=>'Select Contact Type','Tenant'=>'Tenant','Landlord'=>'Landlord',
										'Buyer'=>'Buyer','Seller'=>'Seller','Developer'=>'Developer',
										'Job seeker'=>'Job seeker','Tele marketing'=>'Tele marketing');
							echo input_select('Contact type','contact_type',$contact->contact_type,$contact_type,'id');
							echo input_text('Work Phone','landline_number','Work Phone',$contact->landline,'arrow_right', '','', 'number');
							$marketing = (!empty($contact->drip_marketing))? $contact->drip_marketing : '';
							echo input_checkbox('','marketing',$marketing,array('yes'=>'Email Marketing')); 
							$verified = (!empty($contact->verified))? $contact->verified : '';
							echo input_checkbox('Verification','verified[]',$verified,array(
								'call'=>'<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22.0004 16.92V19.92C22.0016 20.1985 21.9445 20.4741 21.8329 20.7293C21.7214 20.9845 21.5577 21.2136 21.3525 21.4018C21.1473 21.5901 20.905 21.7335 20.6412 21.8227C20.3773 21.9119 20.0978 21.945 19.8204 21.92C16.7433 21.5856 13.7874 20.5341 11.1904 18.85C8.77425 17.3146 6.72576 15.2661 5.19042 12.85C3.5004 10.2412 2.44866 7.27097 2.12042 4.17997C2.09543 3.90344 2.1283 3.62474 2.21692 3.3616C2.30555 3.09846 2.44799 2.85666 2.63519 2.6516C2.82238 2.44653 3.05023 2.28268 3.30421 2.1705C3.5582 2.05831 3.83276 2.00024 4.11042 1.99997H7.11042C7.59573 1.9952 8.06621 2.16705 8.43418 2.48351C8.80215 2.79996 9.0425 3.23942 9.11042 3.71997C9.23704 4.68004 9.47187 5.6227 9.81042 6.52998C9.94497 6.8879 9.97408 7.27689 9.89433 7.65085C9.81457 8.02482 9.62929 8.36809 9.36042 8.63998L8.09042 9.90997C9.51398 12.4135 11.5869 14.4864 14.0904 15.91L15.3604 14.64C15.6323 14.3711 15.9756 14.1858 16.3495 14.1061C16.7235 14.0263 17.1125 14.0554 17.4704 14.19C18.3777 14.5285 19.3204 14.7634 20.2804 14.89C20.7662 14.9585 21.2098 15.2032 21.527 15.5775C21.8441 15.9518 22.0126 16.4296 22.0004 16.92Z" stroke="#6938EF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
								'email'=>'<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22 6C22 4.9 21.1 4 20 4H4C2.9 4 2 4.9 2 6M22 6V18C22 19.1 21.1 20 20 20H4C2.9 20 2 19.1 2 18V6M22 6L12 13L2 6" stroke="#DC6803" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
								'whatsapp'=>'<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.17388 19.1237L7.9726 19.5507C9.21041 20.2124 10.5927 20.5577 11.9963 20.5555C18.5497 20.5452 3.04207 22.5762 2.83333 19.5507C2.29636 11.7675 2.29361 12.6111 3.44446 12V12.0037C3.44234 13.4073 3.78755 14.7896 4.44932 16.0274L4.87634 16.8261L4.21974 19.7803L7.17388 19.1237ZM1.00001 23L2.29361 17.1799C1.4417 15.5864 0.997292 13.8069 1.00001 12C1.00001 5.9247 5.92471 1 12 1C18.0753 1 23 5.9247 23 12C23 18.0753 18.0753 23 12 23C10.1931 23.0027 8.41359 22.5583 6.82011 21.7064L1.00001 23Z" fill="#039855"/><path d="M16.3734 17C11.0412 17.0076 6.9943 12.9122 7.00001 7.62657C7.00001 7.28139 7.27983 7 7.62501 7H9.27461C9.58434 7 9.84746 7.22758 9.89294 7.53396C10.0019 8.26825 10.2157 8.9831 10.5278 9.65669L10.592 9.79532C10.6813 9.98807 10.6208 10.2171 10.4479 10.3405C9.93706 10.7054 9.74183 11.4397 10.1398 12.0127C10.6392 12.7318 11.2688 13.3612 11.9877 13.8604C12.5606 14.2583 13.2949 14.063 13.6597 13.5523C13.7832 13.3793 14.0124 13.3187 14.2052 13.4081L14.3432 13.472C15.0169 13.7841 15.7318 13.9979 16.4661 14.1068C16.7725 14.1523 17 14.4154 17 14.7252V16.375C17 16.7202 16.7195 17 16.3743 17L16.3734 17Z" fill="#FCFCFD"/></svg>'
							)); 
						?>
					</div>
					<div class="col-6">
						<?php 
						echo input_text('Last Name','last_name','Last Name',$last_name); 
						echo input_radio('','email_status',$email_status,array('no'=>'Don’t want to provide','yes'=>'Allow')); 
						echo input_text('Email','email[]','john@example.com',(!empty($con_email[0]))? $con_email[0] : '' ,'arrow_right', '', 'more_email');
						if(!empty($con_email)){
								$i= 1;
								foreach($con_email as $c){
									if($i > 1){
										echo input_text('Email '. $i,'email[]','john@example.com',$c,'arrow_right', 'required'); 
									}
									$i++;
								}
								
							}
						echo input_text('LinkedIN link','linkedin','LinkedIN link',$contact->linkedin,'','id'); 
						echo input_text('BRN Number','brn_number','BRN Number',$contact->brn_number,'32422','id');
						echo input_checkbox('','mortgage',$contact->mortgage,array('yes'=>'Mortgage')); 
						?>
					</div>
				</div>
				<input type="hidden" name="id" value="{{$contact->id}}" />
				<input type="hidden" name="pro_id" id="pro_id" value="{{ (!empty($contact->id))? Crypt::encryptString($contact->id) :'' }}" />
			</form>
		</div>
		<?php
		$conn_agent =array();
		$conn_label='';
		if(!empty($contact->connected_agent)){
			$conn_label = 'Agents';
			$conn_agent = (!empty($contact->connected_agent))? $contact->connected_agent : array();
		}
		if(!empty($contact->connected_employee)){
			$conn_label = 'Employee';
			$conn_agent = (!empty($contact->connected_employee))? $contact->connected_employee : array();
		}
		if(!empty($conn_agent)){
		?>
		<div class="row border-box m-0 g-0 pt-12 pb-10 bg-ff mt-4 mb-4" id="preview_agents">
			<div class="row m-0 g-0 bb-1">
				<div class="col-8 p-0">
					<h2 class="pl-16 pt-15 bb-0" id="agent_detail">Preview {{$conn_label}}</h2>
				</div>
				<div class="col-4 pt-12 pb-12 pr-12 ">
					<button id="updtagent" data-toggle="modal" data-target="#modal_edit_agent" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 c-1d bg-ff pull-right">
						Edit {{$conn_label}}
					</button>
				</div>
			</div>
			<div id="preview_agents_data">
				<div class="row m-0 g-0">
					<div class="col-12 pb-12 pt-16 pl-16 pr-16">
					<?php 
					if(strpos($conn_agent, ',') !== false){
						$conn_agent = explode(",",$conn_agent);
					}else{
						$conn_agent = array($conn_agent);
					}
					if(!empty($contact->connected_agent)){
						$agents = \App\Models\Agent::whereIn('id', $conn_agent)->orderby('id','desc')->get();
					}
					if(!empty($contact->connected_employee)){
						$agents = \App\Employee::whereIn('id', $conn_agent)->orderby('id','desc')->get();
					}
					?>
					@foreach($agents as $agent)
						<div class="bor-8 b-1-e4 p-16 list-inline w-100 mb-4" id="ac_{{$agent->id}}">
							<div class="list-inline-item pr-8">
								<span class="br-200 bg-d1 fw-500 fs-16 lh-24 c-15 text-center pt-7 pb-7 pl-1 pr-1 w-100 mw-38 mh-38"><?php strtoupper(substr($agent->first_name, 0,1)).''.strtoupper(substr($agent->last_name, 0,1)); ?></span>
							</div>
							<div class="list-inline-item">
								<div class="lh-19 fw-500 fs-13 c-10 w-100">{{ucfirst($agent->first_name)}} {{ucfirst($agent->last_name)}}</div>
								<span class="pr-20">
									<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M14.6668 3.99996C14.6668 3.26663 14.0668 2.66663 13.3335 2.66663H2.66683C1.9335 2.66663 1.3335 3.26663 1.3335 3.99996M14.6668 3.99996V12C14.6668 12.7333 14.0668 13.3333 13.3335 13.3333H2.66683C1.9335 13.3333 1.3335 12.7333 1.3335 12V3.99996M14.6668 3.99996L8.00016 8.66663L1.3335 3.99996" stroke="#667085" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
									</svg><a class="link fs-12 c-00 lh-18 fw-400 pl-6 pr-20" href="mailto:{{$agent->email}}">{{$agent->email}}</a>
								</span>
								<span>
									<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M14.6463 12.22C14.6463 12.46 14.593 12.7067 14.4797 12.9467C14.3663 13.1867 14.2197 13.4134 14.0263 13.6267C13.6997 13.9867 13.3397 14.2467 12.933 14.4134C12.533 14.58 12.0997 14.6667 11.633 14.6667C10.953 14.6667 10.2263 14.5067 9.45967 14.18C8.69301 13.8534 7.92634 13.4134 7.16634 12.86C6.39967 12.3 5.67301 11.68 4.97967 10.9934C4.29301 10.3 3.67301 9.57337 3.11967 8.81337C2.57301 8.05337 2.13301 7.29337 1.81301 6.54004C1.49301 5.78004 1.33301 5.05337 1.33301 4.36004C1.33301 3.90671 1.41301 3.47337 1.57301 3.07337C1.73301 2.66671 1.98634 2.29337 2.33967 1.96004C2.76634 1.54004 3.23301 1.33337 3.72634 1.33337C3.91301 1.33337 4.09967 1.37337 4.26634 1.45337C4.43967 1.53337 4.59301 1.65337 4.71301 1.82671L6.25967 4.00671C6.37967 4.17337 6.46634 4.32671 6.52634 4.47337C6.58634 4.61337 6.61967 4.75337 6.61967 4.88004C6.61967 5.04004 6.57301 5.20004 6.47967 5.35337C6.39301 5.50671 6.26634 5.66671 6.10634 5.82671L5.59967 6.35337C5.52634 6.42671 5.49301 6.51337 5.49301 6.62004C5.49301 6.67337 5.49967 6.72004 5.51301 6.77337C5.53301 6.82671 5.55301 6.86671 5.56634 6.90671C5.68634 7.12671 5.89301 7.41337 6.18634 7.76004C6.48634 8.10671 6.80634 8.46004 7.15301 8.81337C7.51301 9.16671 7.85967 9.49337 8.21301 9.79337C8.55967 10.0867 8.84634 10.2867 9.07301 10.4067C9.10634 10.42 9.14634 10.44 9.19301 10.46C9.24634 10.48 9.29967 10.4867 9.35967 10.4867C9.47301 10.4867 9.55967 10.4467 9.63301 10.3734L10.1397 9.87337C10.3063 9.70671 10.4663 9.58004 10.6197 9.50004C10.773 9.40671 10.9263 9.36004 11.093 9.36004C11.2197 9.36004 11.353 9.38671 11.4997 9.44671C11.6463 9.50671 11.7997 9.59337 11.9663 9.70671L14.173 11.2734C14.3463 11.3934 14.4663 11.5334 14.5397 11.7C14.6063 11.8667 14.6463 12.0334 14.6463 12.22Z" stroke="#667085" stroke-width="1.2" stroke-miterlimit="10"></path>
									</svg><a class="link fs-12 c-00 lh-18 fw-400 pl-6 pr-20" href="tel:{{$agent->mobile}}">{{$agent->mobile}}</a>
								</span>
							</div>
							<div class="list-inline-item pull-right">
								<a href="javascript:void(0)" class="link cl_id" data-id="{{$agent->id}}">
									<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
									<rect x="0.5" y="0.5" width="27" height="27" rx="3.5" fill="white"></rect><path d="M18 10L10 18M10 10L18 18" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
									<rect x="0.5" y="0.5" width="27" height="27" rx="3.5" stroke="#D0D5DD"></rect>
									</svg>
								</a>
								<a href="javascript:void(0)" class="link" id="share_id_1">
									<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
										<rect x="0.5" y="0.5" width="27" height="27" rx="7.5" fill="white"/>
										<path d="M16.0003 15.3333L19.3337 12M19.3337 12L16.0003 8.66663M19.3337 12H11.3337C10.6264 12 9.94814 12.2809 9.44804 12.781C8.94794 13.2811 8.66699 13.9594 8.66699 14.6666V19.3333" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
										<rect x="0.5" y="0.5" width="27" height="27" rx="7.5" stroke="#D0D5DD"/>
									</svg>
								</a>
							</div>
						</div>
					 @endforeach
					</div>
				</div>
			</div>
		</div>
		<?php } ?>
		<div class="row border-box m-0 g-0 pt-12 pb-10 bg-ff mt-4 mb-4">
			<div class="row m-0 g-0 bb-1">
				<div class="col-8 p-0">
					<h2 class="pl-16 pt-15 bb-0" id="agent_detail">Address Information</h2>
				</div>
				<div class="col-4 pt-12 pb-12 pr-12 ">
					<button id="contact_address_btn_edit" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 ml-4 lh-18 fw-600 c-1d bg-ff pull-right">
						<svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 13.9999H14.75M11.375 1.62493C11.6734 1.32656 12.078 1.15894 12.5 1.15894C12.7089 1.15894 12.9158 1.20009 13.1088 1.28004C13.3019 1.36 13.4773 1.47719 13.625 1.62493C13.7727 1.77266 13.8899 1.94805 13.9699 2.14108C14.0498 2.33411 14.091 2.54099 14.091 2.74993C14.091 2.95886 14.0498 3.16574 13.9699 3.35877C13.8899 3.5518 13.7727 3.72719 13.625 3.87493L4.25 13.2499L1.25 13.9999L2 10.9999L11.375 1.62493Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>&nbsp;
						Edit
					</button>
					
					<button id="contact_address_btn_save" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right hidden">
						Save
					</button>
					
					<button id="contact_address_btn_cancel" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right hidden">
						Cancel
					</button>
				</div>
			</div>
			
			<div class="row m-0 g-0">
			<form id="update_contact" method="post">
				{{ csrf_field() }}
				<div class="row m-0 g-0">
				<div class="col-6 pb-12 pt-16 pl-16 pr-16">
				<?php
					echo input_checkbox('','private_contact','',array('private_contact'=>'Private Contact')); 
				?>
				<div class="input_box pb-6 relative w-100">
					<?php
					echo input_text('Last Activity Logged On','last_activity_logged','',);
					?>
					<!--<span class="fs-11 lh-17 fw-400">28/10/2022 • 15:19</span>-->
				</div>
				</div>
				<div class="col-6 pb-12 pt-16 pl-16 pr-16">
				<?php
					echo input_checkbox('','drip','',array('drip'=>'System allowed to Drip')); 
				?>
				<div class="input_box pb-6 relative w-100">
					<?php
					echo input_text('Last Activity Formula Date/time','last_activity_date_time','',);
					?>
					<!--<span class="fs-11 lh-17 fw-400">28/10/2022 • 15:19</span>-->
				</div>
				</div>
				</div>
			</form>
			</div>
		</div>
		
	</div>
	
	<div class="col-4 pl-4 pr-0">
		<div class="b-1-e4 bg-ff bor-12 pt-14 pb-14 pl-16 pr-16 mb-4 hidden">
			<div class="fs-16 lh-24 fw-500 c-1f d-block pb-10">Related List Quick Links <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="16" height="16" rx="8" fill="#475467"/><path d="M8 11.4V8.2M8 5H8.008" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
			<div class="row m-0 g-0 lh-19 fs-13 fw-400 c-00">
				<div class="col-6 pb-8">
					<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect width="18" height="18" rx="2" fill="#EBE9FE"/>
						<path d="M8.99967 9.00008C10.6105 9.00008 11.9163 7.69425 11.9163 6.08341C11.9163 4.47258 10.6105 3.16675 8.99967 3.16675C7.38884 3.16675 6.08301 4.47258 6.08301 6.08341C6.08301 7.69425 7.38884 9.00008 8.99967 9.00008Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M13.2058 11.1817L11.1408 13.2467C11.0591 13.3284 10.9833 13.48 10.9658 13.5908L10.8549 14.3783C10.8141 14.6642 11.0124 14.8625 11.2983 14.8217L12.0858 14.7108C12.1966 14.6933 12.3541 14.6175 12.4299 14.5358L14.4949 12.4709C14.8508 12.115 15.0199 11.7008 14.4949 11.1758C13.9758 10.6567 13.5616 10.8258 13.2058 11.1817Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M12.9082 11.4792C13.0832 12.1092 13.5732 12.5992 14.2032 12.7742" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M3.98926 14.8333C3.98926 12.5758 6.23511 10.75 9.00011 10.75C9.60677 10.75 10.1901 10.8375 10.7326 11.0008" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg> Drip Campaigns</div>
				<div class="col-6 pb-8">
					<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect width="18" height="18" rx="2" fill="#FFE4E8"/>
						<path d="M8.99967 9.00008C10.6105 9.00008 11.9163 7.69425 11.9163 6.08341C11.9163 4.47258 10.6105 3.16675 8.99967 3.16675C7.38884 3.16675 6.08301 4.47258 6.08301 6.08341C6.08301 7.69425 7.38884 9.00008 8.99967 9.00008Z" stroke="#E31B54" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M13.2058 11.1817L11.1408 13.2467C11.0591 13.3284 10.9833 13.48 10.9658 13.5908L10.8549 14.3783C10.8141 14.6642 11.0124 14.8625 11.2983 14.8217L12.0858 14.7108C12.1966 14.6933 12.3541 14.6175 12.4299 14.5358L14.4949 12.4709C14.8508 12.115 15.0199 11.7008 14.4949 11.1758C13.9758 10.6567 13.5616 10.8258 13.2058 11.1817Z" stroke="#E31B54" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M12.9082 11.4792C13.0832 12.1092 13.5732 12.5992 14.2032 12.7742" stroke="#E31B54" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M3.98926 14.8333C3.98926 12.5758 6.23511 10.75 9.00011 10.75C9.60677 10.75 10.1901 10.8375 10.7326 11.0008" stroke="#E31B54" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg> Action Plans</div>
				<div class="col-6 pb-8">
					<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect width="18" height="18" rx="2" fill="#FFEAD5"/>
						<path d="M8.99967 9.00008C10.6105 9.00008 11.9163 7.69425 11.9163 6.08341C11.9163 4.47258 10.6105 3.16675 8.99967 3.16675C7.38884 3.16675 6.08301 4.47258 6.08301 6.08341C6.08301 7.69425 7.38884 9.00008 8.99967 9.00008Z" stroke="#EC4A0A" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M13.2058 11.1817L11.1408 13.2467C11.0591 13.3284 10.9833 13.48 10.9658 13.5908L10.8549 14.3783C10.8141 14.6642 11.0124 14.8625 11.2983 14.8217L12.0858 14.7108C12.1966 14.6933 12.3541 14.6175 12.4299 14.5358L14.4949 12.4709C14.8508 12.115 15.0199 11.7008 14.4949 11.1758C13.9758 10.6567 13.5616 10.8258 13.2058 11.1817Z" stroke="#EC4A0A" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M12.9082 11.4792C13.0832 12.1092 13.5732 12.5992 14.2032 12.7742" stroke="#EC4A0A" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M3.98926 14.8333C3.98926 12.5758 6.23511 10.75 9.00011 10.75C9.60677 10.75 10.1901 10.8375 10.7326 11.0008" stroke="#EC4A0A" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg> Closings (0)</div>
				<div class="col-6 pb-8">
					<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect width="18" height="18" rx="2" fill="#FCE7F6"/>
						<path d="M8.99967 9.00008C10.6105 9.00008 11.9163 7.69425 11.9163 6.08341C11.9163 4.47258 10.6105 3.16675 8.99967 3.16675C7.38884 3.16675 6.08301 4.47258 6.08301 6.08341C6.08301 7.69425 7.38884 9.00008 8.99967 9.00008Z" stroke="#DD2590" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M13.2058 11.1817L11.1408 13.2467C11.0591 13.3284 10.9833 13.48 10.9658 13.5908L10.8549 14.3783C10.8141 14.6642 11.0124 14.8625 11.2983 14.8217L12.0858 14.7108C12.1966 14.6933 12.3541 14.6175 12.4299 14.5358L14.4949 12.4709C14.8508 12.115 15.0199 11.7008 14.4949 11.1758C13.9758 10.6567 13.5616 10.8258 13.2058 11.1817Z" stroke="#DD2590" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M12.9082 11.4792C13.0832 12.1092 13.5732 12.5992 14.2032 12.7742" stroke="#DD2590" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M3.98926 14.8333C3.98926 12.5758 6.23511 10.75 9.00011 10.75C9.60677 10.75 10.1901 10.8375 10.7326 11.0008" stroke="#DD2590" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>Linked Listings (0)</div>
				<div class="col-6 pb-8">
					<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect width="18" height="18" rx="2" fill="#E0EAFF"/>
						<path d="M8.99967 9.00008C10.6105 9.00008 11.9163 7.69425 11.9163 6.08341C11.9163 4.47258 10.6105 3.16675 8.99967 3.16675C7.38884 3.16675 6.08301 4.47258 6.08301 6.08341C6.08301 7.69425 7.38884 9.00008 8.99967 9.00008Z" stroke="#444CE7" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M13.2058 11.1817L11.1408 13.2467C11.0591 13.3284 10.9833 13.48 10.9658 13.5908L10.8549 14.3783C10.8141 14.6642 11.0124 14.8625 11.2983 14.8217L12.0858 14.7108C12.1966 14.6933 12.3541 14.6175 12.4299 14.5358L14.4949 12.4709C14.8508 12.115 15.0199 11.7008 14.4949 11.1758C13.9758 10.6567 13.5616 10.8258 13.2058 11.1817Z" stroke="#444CE7" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M12.9082 11.4792C13.0832 12.1092 13.5732 12.5992 14.2032 12.7742" stroke="#444CE7" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
						<path d="M3.98926 14.8333C3.98926 12.5758 6.23511 10.75 9.00011 10.75C9.60677 10.75 10.1901 10.8375 10.7326 11.0008" stroke="#444CE7" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
					</svg> Brochure Sent</div>
			</div>
		</div>
		<div class="b-1-e4 bg-ff bor-12 mb-4">
			<div class="row m-0 g-0 bb-1">
				<div class="col-12 pl-16 pr-16">
					<h2 class=" bb-0 fs-16 lh-24 fw-500 pt-12 pb-12 m-0 c-10">Documents</h2>
				</div>
			</div>
			<div class="row g-0 m-0 pl-16 pr-16 pt-16 pb-16">
				<div class="bor-8 text-center pt-16 pb-16" style="border: 1px dashed #175CD3;background: #F5FAFF;color: #1849A9;">
					<a href="javascript:void(0)" class="link" data-toggle="modal" data-target="#add_documents">
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 10V12.6667C14 13.0203 13.8595 13.3594 13.6095 13.6095C13.3594 13.8595 13.0203 14 12.6667 14H3.33333C2.97971 14 2.64057 13.8595 2.39052 13.6095C2.14048 13.3594 2 13.0203 2 12.6667V10M11.3333 5.33333L8 2M8 2L4.66667 5.33333M8 2V10" stroke="#1849A9" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
						<div class="fs-12 lh-18 fw-400 c-18">Select Upload your documents</div>
					</a>
				</div>
			</div>
			<div class="document_preview">
				<div class="accordion accordion-flush pl-16 pr-16" id="accordionFlushExample">
				<?php $cdocs = \App\Models\Contact_documents::where('contact_id', $contact->id)->get(); $i=1; ?>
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
				  </div>
			</div>
		</div>
		
		
		<div class="b-1-e4 bg-ff bor-12 mt-4 mb-4">
			<div class="row m-0 g-0 bb-1">
				<div class="col-12 pl-16 pr-16">
					<h2 class=" bb-0 fs-16 lh-24 fw-500 pt-12 pb-12 m-0 c-10">Contact Activity</h2>
				</div>
			</div>
			<div class="row g-0 m-0 pl-16 pr-16 pt-12" id="comments_content">
			<?php $commens = \App\Models\Lead_comments::where('p_id', $contact->id)->get(); ?>
			@foreach($commens as $com)
				<?php 
				$cu = getUserInfo($com->send_by); 
				$u_img =(!empty($cu->image_icon))? 'public/upload/members/'.$cu->image_icon.'-s.jpg' : 'public/upload/no-image.png';
				$html ='<div class="col-sm-12 p-0 mb-0"><p class="p-0 m-0"><img class="img-circle" src="'.URL::to('/').'/'.$u_img.'" style="width:22px;height:22px;" /> '.$com->comment.' on '. date("M d", strtotime($com->send_date)).'</p></div>';
                ?>
				<div class="d-flex mt-4 mb-4">
					<div class="d-inline pr-26 relative">
						<div class="bg-f9 b-1-d0 br-100 mt-10 z-i-2" style="width:16px; height:16px;"></div>
						<div class="bg-d0 line_verticle"></div>
						<div class="bg-d0 line_horizontal"></div>
					</div>
					<div class="d-inline w-100">
						<div class="fs-12 fw-400 lh-18 c-1d p-8 bor-4 w-100 b-1-e4 bg-f9"><?php echo $html; ?></div>
					</div>
				</div>	
			@endforeach
			</div>
		</div>
		
	</div>

	<div class="row pt-8 m-0">
	   <table class="table table-striped table-hover dt-responsive table_custome" cellspacing="0" width="100%">
			 <thead>
					<tr>
						<th>Property name</th>
						<th>Community</th>
						<th>Price</th>
						<th>Bedroom</th>
						<th>Date</th>
						<th>Contact Date</th>
						<th>Listing type</th>
						<th>Last updated</th>
						<th>Status</th>
						<th>Source</th>
						<th>User</th>
						<th>Comments</th>
					</tr>
				</thead>
                        <tbody>
						@if(!empty($property))
                            @foreach($property as $k=>$v)
                            <?php
                            $enq_msgs = \App\Models\Enquire::where('property_id', $k)->get();
                            $property_name = '';
                            $title = '';
                            $uid ='';
                            $img = '<img class="img-responsive" src="'. URL::asset('public/upload/gallery/default_property.gif') .'" />';
                            if($v['type'] =='project'){
                                $item = \App\Models\Projects::where('id', $k)->first();
                                if(!empty($item->agent_id)){ $uid = $item->agent_id; }
                                if(!empty($item->user_id)){ $uid = $item->user_id; }
                                
                               // $title = (!empty($item->ProjectName))? $item->ProjectName : '';
								$fmedias = Media::where('module_id', $item->id)->where(['module_type'=> 'project','featured'=> 1])->first();
                                if(!empty($fmedia->path)){
                                    $img = '<img class="img-responsive" src="'. url('/').'/public/upload/media/'. $fmedia->path .'" />';
                                }
                            }
                            if($v['type'] =='property'){
                                $item = \App\Models\Properties::where('id', $k)->first();
                                if(!empty($item->agent_id)){ $uid = $item->agent_id; }
                                if(!empty($item->user_id)){ $uid = $item->user_id; }
                                $title = (!empty($item->property_name))? $item->property_name : '';
                                $fmedias = Media::where('module_id', $item->id)->where(['module_type'=> 'property','featured'=> 1])->first();
                                if(!empty($fmedia->path)){
                                    $img = '<img class="img-responsive" src="'. url('/').'/public/upload/media/'. $fmedia->path .'" />';
                                }
                            }
                            $agent= getUserInfo($uid);
                            ?>
                            <tr>
                                <td>
                                    <?php
                                    if(!empty($item->sub_community_id)){
                    				    $gpd = get_project_data($item->sub_community_id);
                    				    $property_name = (!empty($gpd->name))? $gpd->name : '';
                    				}
                    				?>
                    				{{($property_name != '')? $property_name : $title }}
                                </td>
                                <td>
                                    <?php
                                    if(!empty($item->community_id)){
                    				    $gpd = get_community_data($item->city_id);
                    				    echo (!empty($gpd->name))? $gpd->name : '';
                    				}
                    				?>
                                </td>
                                <td>
                                    <?php 
                                        $curr_id = (!empty($item->currency_id))? get_currency_id($item->currency_id) : ''; 
                                    ?>
				                    {{(!empty($curr_id->code))? $curr_id->code : ''}} {{ (!empty($item->price))? $item->price : ''}}
				                </td>
                                <td>
                                    @if(!empty($item->area))
                                    {{$item->area}} <?php $asize_id = get_area_size_id($item->area_size); ?>{{(!empty($asize_id->name))? $asize_id->name : '' }}
                                    @endif
                                </td>
                                <td>{{date("d F Y", strtotime($v['create_date']))}}</td>
                                <td>{{(!empty($v['contact_date']))? $v['contact_date'] : ''}}</td>
                                <td>
                                    <?php
                                    $ltype = '';
                                    if(!empty($item->listing_type)){
                				        if($item->listing_type =='Rental'){
                				            $ltype = 'For Rent';
                				        }
                				        if($item->listing_type =='Resale'){
                				            $ltype = 'For Sale';
                				        }
                				        if($item->listing_type =='Off plan'){
                				            $ltype = 'New Developments';
                				        }
                				    }
                                    ?>
                                    {{$ltype}}
                                </td>
                                <td>{{date("d F Y", strtotime($v['updated_at']))}}</td>
                                <td>
                                    <select name="status">
                                        <option value="Not Yet Contacted">Not Yet Contacted</option>
                                        <option value="Not Contactable">Not Contactable</option>
                                        <option value="Searching">Searching</option>
                                        <option value="Viewing">Viewing</option>
                                        <option value="Under Offer">Under Offer</option>
                                        <option value="Transacted">Transacted</option>
                                    </select>
                                </td>
                                <td>
                                    <?php
                                    if(!empty($v['source_type'])){
                                        $st = $v['source_type'];
                                        if($st == 'enquire'){
                                            $txt = 'Enquiring this Property';
                                        }
                                        if($st == 'download_broucher'){
                                            $txt = 'downloading this Property Brouchers';
                                        }
                                    }else{
                                        $txt = $v['source_type'];
                                    }
                                    ?>
                                    {{$txt}}
                                </td>
                                <td>
                                    <?php if(!empty($agent->image_icon)){ $agent_img = 'members/'.$agent->image_icon.'-s.jpg'; }else{ $agent_img = 'no-image.png'; } ?>
										<div class="col-sm-2 p-0"><img class="img-responsive img-circle" src="{{ url('/')}}/public/upload/{{$agent_img}}" /></div>
										<div class="col-sm-10 p-0">
											<span class="w-100">{{(!empty($agent->full_name))? $agent->full_name: ''}}</span>
											<span class="w-100">{{(!empty($agent->mobile_phone))? $agent->mobile_phone: ''}}</span>
											<a data-toggle="tooltip" data-placement="top" title="{{(!empty($agent->email))? $agent->email : ''}}" href="mailto:{{(!empty($agent->email))? $agent->email : ''}}">{{(!empty($agent->email))? $agent->email :''}}</a>
											<span class="pt-10 w-100">RERA Brn. {{(!empty($agent->rera_brn))? $agent->rera_brn : ''}}</span>
										</div>
                                </td>
                                <td>
                                    <button data-toggle="modal" data-target="#modal_{{$k}}" class="btn btn-outline-secondary color-white pull-left">View Comments</button>
                                    <div class="modal fade" id="modal_{{$k}}" tabindex="-1" role="dialog" aria-labelledby="modal_{{$k}}_Title" aria-hidden="true">
                                      <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title pull-left" id="exampleModalLongTitle">{{$contact->name}}</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                            </button>
                                            <div class="clearfix"></div>
                                          </div>
                                          <div class="modal-body">
                                            <div class="col-sm-12 p-0 border-bottom">
                                                <div class="col-sm-12 pt-10 p-0">
                                                    <div class="col-sm-1 p-0">
                                                        <img class="img-responsive img-circle" src="https://www.luxiador.com/public/upload/no-image.png" style="height: 40px;">
                                                    </div>
                                                    <div class="col-sm-11 pr-0">
                                                        <div class="col-sm-10 p-0">
                                                            <a href="#" style="" class="disc_user p-0"></a>
                                                            <p>{{ date("M d", strtotime($contact->created_at)) }} {{$contact->name}} has commented</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="clearfix"></div>
                                                <div class="col-sm-11 pull-right pr-0 mb-20">
                                                    <p><?php echo $contact->message; ?></p>
                                                </div>
                                            </div>
                                            @foreach($enq_msgs as $enq_msg)
                                            <div class="col-sm-12 p-0 border-bottom">
                                                <div class="col-sm-12 pt-10 p-0">
                                                    <div class="col-sm-1 p-0">
                                                        <img class="img-responsive img-circle" src="https://www.luxiador.com/public/upload/no-image.png" style="height: 40px;">
                                                    </div>
                                                    <div class="col-sm-11 pr-0">
                                                        <div class="col-sm-10 p-0">
                                                            <a href="#" style="" class="disc_user p-0"></a>
                                                            <p>{{ date("M d", strtotime($enq_msg->created_at)) }} {{$enq_msg->name}} has commented</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="clearfix"></div>
                                                <div class="col-sm-11 pull-right pr-0 mb-20">
                                                    <p><?php echo $enq_msg->message; ?></p>
                                                </div>
                                            </div>
                                            @endforeach
                                          </div>
                                          <div class="modal-footer" style="border-top: 0px;">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
							@endif
                            @foreach($enqs as $en)
                            <tr>
                                <td>
                                <?php 
                                $img_url = url('/').'/public/upload/no-image.png';
								
                                if(!empty($en->project_id)){
									$fmedia = \App\Models\Media::where(['module_id'=>$en->project_id,'module_type'=> 'project','featured'=> 1])->first();
                                    if(!empty($fmedia)){
									$img_url = url('/').'/public/upload/media/'. $fmedia->path;
									}
                                }
								$proj = get_project($en->project_id);
                                ?>
                                <img class="img-responsive" src="{{$img_url}}" />
									{{(!empty($proj->ProjectName))? $proj->ProjectName : ''}}
                                </td>
                                <td>
								<?php
                                    $building = '';
                                    $property_name ='';
                                    if(!empty($en->building)){ $building = $en->building; }
                                    if(!empty($en->project_id)){
                    				    $gpd = get_project_data($en->project_id);
                    				    $property_name = (!empty($gpd->name))? $gpd->name : $building;
                    				}
                    				echo $property_name;
									
                                    if(!empty($en->community_id)){
                    				    $gpd = get_community_data($en->state_id);
                    				    $gcd = get_sub_community_d($en->community_id);
                    				    $gcdn = (!empty($gcd->name))? ' > '.$gcd->name : '';
                    				    echo (!empty($gpd->name))? $gpd->name.''.$gcdn : '';
                    				}
                    				?>
									
                                </td>
                                <td>MIN - {{ (!empty($en->price_min))? $en->price_min : 'XX'}} To - {{ (!empty($en->price_max))? $en->price_max : 'XX'}}</td>
                                <td>Bedroom - {{ (!empty($en->bedroom_min))? $en->bedroom_min : 'XX'}} To - {{ (!empty($en->bedroom_max))? $en->bedroom_max : 'XX'}}</td>
                                <td>{{date("d F Y", strtotime($en->created_at))}}</td>
                                <td>{{(!empty($en->contact_date))? $en->contact_date : ''}}</td>
                                <td>
                                    <?php
                                    $ltype = '';
                                    if(!empty($en->listing_type)){
                				        if($en->listing_type =='Rental'){
                				            $ltype = 'For Rent';
                				        }
                				        if($en->listing_type =='Resale'){
                				            $ltype = 'For Sale';
                				        }
                				        if($en->listing_type =='Off plan'){
                				            $ltype = 'New Developments';
                				        }
                				    }
                                    ?>
                                    {{$ltype}}
                                </td>
                                <td>{{date("d F Y", strtotime($en->updated_at))}}</td>
                                <td>{{ (!empty($en->construction_status))? $en->construction_status : ''}}</td>
                                <td>{{ (!empty($en->lead_source))? $en->lead_source : ''}}</td>
                                <td>
                                    @if(!empty($en->agent_id))
                                    <?php 
									$agent= getUserInfo($en->agent_id);
									if(!empty($agent->image_icon)){ $agent_img = 'members/'.$agent->image_icon.'-s.jpg'; }else{ $agent_img = 'no-image.png'; } ?>
                                    <div class="col-sm-2 p-0"><img class="img-responsive img-circle" src="{{ url('/')}}/public/upload/{{$agent_img}}" /></div>
                                    <div class="col-sm-10 p-0">
                                        <span class="w-100">{{(!empty($agent->full_name))? $agent->full_name: ''}}</span>
                                        <span class="w-100">{{(!empty($agent->mobile_phone))? $agent->mobile_phone: ''}}</span>
                                        <a data-toggle="tooltip" data-placement="top" title="{{(!empty($agent->email))? $agent->email : ''}}" href="mailto:{{(!empty($agent->email))? $agent->email : ''}}">{{(!empty($agent->email))? $agent->email :''}}</a>
                                        <span class="pt-10 w-100">RERA Brn. {{(!empty($agent->rera_brn))? $agent->rera_brn : ''}}</span>
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    <button data-toggle="modal" data-target="#modal_{{$en->id}}" class="btn btn-outline-secondary color-white pull-left">View Comments</button>
                                    <div class="modal fade" id="modal_{{$en->id}}" tabindex="-1" role="dialog" aria-labelledby="modal_{{$en->id}}_Title" aria-hidden="true">
                                      <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h5 class="modal-title pull-left" id="exampleModalLongTitle">{{$property_name}} Comment</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                              <span aria-hidden="true">&times;</span>
                                            </button>
                                            <div class="clearfix"></div>
                                          </div>
                                          <div class="modal-body">
                                            <div class="col-sm-12 p-0 border-bottom">
                                                <div class="col-sm-12 pt-10 p-0">
                                                    <div class="col-sm-1 p-0">
                                                        <img class="img-responsive img-circle" src="https://www.luxiador.com/public/upload/no-image.png" style="height: 40px;">
                                                    </div>
                                                    <div class="col-sm-11 pr-0">
                                                        <div class="col-sm-10 p-0">
                                                            <a href="#" style="" class="disc_user p-0"></a>
                                                            <p>at {{ date("M d", strtotime($en->created_at)) }} has been commented</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="clearfix"></div>
                                                <div class="col-sm-11 pull-right pr-0 mb-20">
                                                    <p><?php echo $en->message; ?></p>
                                                </div>
                                            </div>
                                          </div>
                                          <div class="modal-footer" style="border-top: 0px;">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
		</table>  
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
					<select name="project_id" class="w-100 bor-8 fs-14 lh-20 fw-400 b-1-d0 pt-6 pb-6 pl-10 pr-10 select2">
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
										<input type="file" name="track_attachment" class="text col-8 mr-4">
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
										<input type="file" name="passport_attachment" class="text col-8 mr-4">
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
										<input type="file" name="visa_attachment" class="text col-8 mr-4">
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
										<input type="file" name="attachment" class="text col-8 mr-4">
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
	  <input type="hidden" name="contact_id"  value="{{$contact->id}}" />
	  {!! Form::close() !!}
    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="add_inquiry" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog mw-736">
    <div class="modal-content">
      <div class="modal-header pt-14 pb-14 pl-16 pr-16">
        <h5 class="modal-title fs-14 lh-24 c-10" id="exampleModalLabel">Add Inquiry</h5>
		<svg data-dismiss="modal" aria-label="Close" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M14 8L8 14M8 8L14 14M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
		</svg>
      </div>
	  {!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!}  
      <input type="hidden" name="contact_id" value="{{$contact->id}}" />
	  <input type="hidden" name="enquery_type" value="new" />
      <div class="modal-body">
		  <div class="pl-20 pr-20 pt-16 pb-24">
			<div class="row mb-4">
				<div class="col-6 pl-0">
						<?php
							$state_id = old('state_id');
							$country_id =  (!empty($_COOKIE['country']))? $_COOKIE['country'] : 250;
							$get_city_data = get_city_d($country_id);
							$community_id = old('community_id');
							$get_community_data = get_community_d($state_id);
							$sub_community_id= old('sub_community_id');
							$get_sub_community_data = get_sub_community_d($community_id);
							$project_id = old('project_id');
							$get_project_data = get_project($sub_community_id);
							$building = old('building');
							
							
							
							$drip_marketing = array('select'=>'Select','yes'=>'Yes','no'=>'No');
							echo input_select('Drip marketing','drip_marketing','',$drip_marketing);
						?>
						<div class="input_box input_select pb-6">
							<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Project</label>
							<select name="project_id" id="sub_community_list" class="form-select text select2" required>
							  <option value="">Select Project</option>
							  @foreach($get_project_data as $pd)
								<option value="{{ $pd->id}}" <?php if($pd->id == $project_id || $pd->id == old('project_id')){ echo 'selected'; } ?> > {{$pd->ProjectName}}</option>
							  @endforeach
							</select>
							<input type="text" style="<?php 
							if(!empty($building)){ echo 'display:block';}else if(!empty($project_id)){ echo 'display:none';}else{ echo ''; } ?>" id="new_project_name" placeholder="Enter Project Name" value="{{(!empty($building))? $building : old('building')}}" name="building" class="w-100 mt-10 text">
						</div>
						<?php
							$listing_type = array('select'=>'Select Type','Rental'=>'For rent','Resale'=>'For Sale','Off plan'=>'For New Project');
							echo input_select('Listing Type','listing_type','',$listing_type);
							$exclusive_status = array('select'=>'Select','Exclusive'=>'Exclusive','Non-Exclusive'=>'Non-Exclusive','Pocket listing'=>'Pocket listing','Off Market'=>'Off Market');
							echo input_select('Exclusive Status','exclusive_status','',$exclusive_status);
							$construction_status = array('select'=>'Select','Vacant'=>'Vacant','Tenanted'=>'Tenanted','Owner Occupied'=>'Owner Occupied','under construction'=>'under construction','Ready to move'=>'Ready to move','Sold out'=>'Sold out');
							echo input_select('Construction Status','construction_status','',$construction_status);
						?>
							<div class="input_box input_select pb-6">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Country</label>
								<select name="country_id" onchange="get_state(this.value)" class="form-select text" required>
								  <option value="">Select Country</option>
								  @foreach(get_country() as $country)
									<option value="{{ $country->id}}" <?php if($country->id ==$country_id || $country->id ==old('country_id')){ echo 'selected'; } ?> > {{$country->name}}</option>
								  @endforeach
								</select>
							</div>
							<div class="input_box input_select pb-6">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">City</label>
								<select name="state_id" id="state_list" onchange="get_cities(this.value)" class="form-select text" required>
								  <option value=""> Select</option>
								  @foreach($get_city_data as $city)
									<option value="{{ $city->id}}" <?php if($city->id == $state_id || $city->id == old('state_id')){ echo 'selected'; } ?> > {{$city->name}}</option>
								  @endforeach
								</select>
							</div>
							<div class="input_box input_select pb-6">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Community</label>
								<select  name="community_id" id="city_list" onchange="get_community(this.value)" class="form-select text" required>
									  <option value="">Select</option>
								  @foreach($get_community_data as $community)
									<option value="{{ $community->id}}" <?php if($community->id == $community_id || $community->id == old('city_id')){ echo 'selected'; } ?> > {{$community->name}}</option>
								  @endforeach
								</select>
							</div>
							<div class="input_box input_select pb-6">
								<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Sub Community</label>
								<select name="sub_community_id" id="community_list" onchange="get_sub_community(this.value)" class="form-select text" required>
									  <option value="">Select Sub Community</option>
								  @foreach($get_sub_community_data as $scommunity)
									<option value="{{ $scommunity->id}}" <?php if($scommunity->id == $sub_community_id || $scommunity->id == old('sub_community_id')){ echo 'selected'; } ?> > {{$scommunity->name}}</option>
								  @endforeach
								</select>
							</div>
							
                </div>
				<div class="col-6 pr-0">
					<div class="input_box pb-6 relative w-100">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Price</label>
						<div class="col-sm-12 p-0">
							<div class="col-sm-6 pl-0">
							<input type="text" class="w-100 text" name="price_min" value="" placeholder="Min" />
							</div>
							<div class="col-sm-6 p-0">
							<input type="text" class="w-100 text" name="price_max" value="" placeholder="Max" />
							</div>
						</div>
					</div>
					<div class="input_box pb-6 relative w-100">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Bedroom</label>
						<div class="col-sm-12 p-0">
							<div class="col-sm-6 pl-0">
							<input type="text" class="w-100 text" name="bedroom_min" value="" placeholder="Min" />
							</div>
							<div class="col-sm-6 p-0">
							<input type="text" class="w-100 text" name="bedroom_max" value="" placeholder="Max" />
							</div>
						</div>
					</div>
					<?php
						$contact_type = array('select'=>'Contact Source','Call'=>'Call','Email'=>'Email',
										'whatsAPP'=>'whatsAPP');
						echo input_select('Contact Source','contact_source','',$contact_type);
						
						$lead_source = array('select'=>'Select Lead Source','Organic search - Luxiador'=>'Organic search - Luxiador','Luxiador-Chat'=>'Luxiador-Chat',
										'Luxiador-Adwords'=>'Luxiador-Adwords','Luxiador- Google Local'=>'Luxiador- Google Local','Luxiador- EDM'=>'Luxiador- EDM',
										'Newsletter'=>'Newsletter','Luxiador- Broucher Download'=>'Luxiador- Broucher Download','Signboard'=>'Signboard',
										'Word of Mouth'=>'Word of Mouth','Events & Road Shows'=>'Events & Road Shows','Existing Client'=>'Existing Client',
										'Dubizzle'=>'Dubizzle','Propertyfinder.ae'=>'Propertyfinder.ae','Facebook'=>'Facebook','Instagram'=>'Instagram',
										'YouTube'=>'YouTube','Linkendin'=>'Linkendin','Lead Farming'=>'Lead Farming','Personal'=>'Personal','Printed Media'=>'Printed Media',
										'JNM Referral'=>'JNM Referral');
						echo input_select('Lead source','lead_source','',$lead_source);						
					?>
					<div class="input_box input_select pb-6">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Assign To</label>
							<select class="w-100 text" name="agent_id" id="agent_id">
								<option>Select</option>
								<?php $agents = \App\Models\User::where('usertype', 'agents')->get(); ?>
								@foreach($agents as $agent)
								<option value="{{$agent->id}}">{{$agent->full_name}}</option>
								@endforeach
							</select>
					</div>
					
					<div class="input_box input_select pb-6">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Select Enquiry Type</label>
							<select class="w-100 text" name="item_type" id="item_type">
								<option>Select</option>
								<option value="project">Project</option>
								<option value="property">Property</option>
							</select>
					</div>
					<div class="input_box input_select pb-6" id="property_item" style="display:none;">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Select Property</label>
							<select class="w-100 mb-10" name="property_id" id="property_id">
								<option value="0">Select Property</option>
								<?php
								$properties = \App\Models\Properties::where('status', 1)->get();
								if(!empty($properties)){
									foreach($properties as $project){
										$building ='';
										if(!empty($project->building)){ $building = ' (Building : '.$project->building.')';}
										echo '<option value="'.$project->id.'">'.$project->property_name.' '.$building.' (ID:'.$project->id.')</option>';
									}
								}
								?>
							</select>
					</div>
					<div class="input_box input_select pb-6" id="project_item" style="display:none;">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Select Project</label>
							<select class="w-100 text" name="project_item_id" id="project_id">
								<option value="0">Select Project</option>
								<?php
								$projects = \App\Models\Projects::where('status', 1)->get();
								if(!empty($projects)){
									foreach($projects as $project){
										$building ='';
										if(!empty($project->BuildingName)){ $building = ' (Building : '.$project->BuildingName.')';}
										echo '<option value="'.$project->id.'">'.$project->ProjectName.' '.$building.' (ID:'.$project->id.')</option>';
									}
								}
								?>
							</select>
					</div>
					<div class="input_box input_select pb-6">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">property Image</label>
							<input type="file" name="property_image" />
					</div>
					<div class="input_box input_select pb-6">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Comment</label>
						<textarea rows="4" class="w-100 text" name="message" placeholder="Comment"></textarea>
					</div>
					<div class="input_box input_select pb-6">
						<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">Contact date</label>
						<input type="date" class="w-100 text" name="contact_date" placeholder="Contact date" />
					</div>
				</div>
			</div>
		 </div>
	  </div>
      <div class="modal-footer pt-12 pb-12 pl-16 pr-16">
			<button type="reset" class="btn btn_outline p7_14 fs-14 lh-18 fw-600 c-1d" data-dismiss="modal">Cancel</button>
			@if(iupcheck('publish', 'inquiries') == 1)
			<button type="submit" class="btn bg-green p7_14 fs-14 lh-18 fw-600 c-ff" id="next_btn">submit</button>
			@endif
      </div>
	  </form>
    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="modal_email_to_client" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog mw-736">
    <div class="modal-content">
      <div class="modal-header pt-14 pb-14 pl-16 pr-16">
        <h5 class="modal-title fs-14 lh-24 c-10" id="exampleModalLabel">Email To Client</h5>
		<svg data-dismiss="modal" aria-label="Close" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M14 8L8 14M8 8L14 14M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
		</svg>
      </div>
      <div class="modal-body">
		  <div class="pl-20 pr-20 pt-16 pb-24">
			<div class="row mb-4">
				<div class="col-12">
					<textarea id="editor1" name="description" class="form-control"></textarea>	
				</div>
			</div>
		 </div>
	  </div>
      <div class="modal-footer pt-12 pb-12 pl-16 pr-16">
			<button type="reset" class="btn btn_outline p7_14 fs-14 lh-18 fw-600 c-1d" data-dismiss="modal">Cancel</button>
			<button type="submit" class="btn bg-green p7_14 fs-14 lh-18 fw-600 c-ff disabled" id="next_btn">submit</button>
      </div>
    </div>
  </div>
</div>
<!-- Modal -->
<div class="modal fade" id="modal_edit_agent" tabindex="-1" aria-labelledby="modal_edit_agent" aria-hidden="true">
  <div class="modal-dialog mw-736">
    <div class="modal-content">
      <div class="modal-header pt-14 pb-14 pl-16 pr-16">
        <h5 class="modal-title fs-14 lh-24 c-10" id="modal_edit_agent">Update Agents Detail</h5>
		<svg data-dismiss="modal" aria-label="Close" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M14 8L8 14M8 8L14 14M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
		</svg>
      </div>
      <div class="modal-body" id="updt_agent">
		 <div class="row border-box m-0 g-0 pb-10">
				<div class="row m-0 g-0 bb-1">
					<div class="col-8 p-0">
						<h2 class="pl-16 pt-15 bb-0" id="agent_detail">Agent Details</h2>
					</div>
					<div class="col-4 pt-12 pb-12 pr-12 ">
						<button id="add_agent_box" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 c-1d bg-ff pull-right">
							<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 0.75V11.25M0.75 6H11.25" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>&nbsp;
							Add Agent
						</button>
					</div>
				</div>
				<form id="add_more_agent" method="post">
					{{ csrf_field() }}
					<div id="default_agent_data"></div>
					<div id="more_agent"></div>
					<input type="hidden" id="add_agent_btn_click_count" value="1" />
					<input type="hidden" name="contact_id" id="contact_id" value="{{$contact->cuid}}" />
				</form>
			</div>
	  </div>
      <div class="modal-footer pt-12 pb-12 pl-16 pr-16">
			<button type="button" class="btn btn_outline p7_14 fs-14 lh-18 fw-600 c-1d" data-dismiss="modal">Cancel</button>
			<button type="button" class="btn bg-green p7_14 fs-14 lh-18 fw-600 c-ff" id="next_btn">submit</button>
      </div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script src="//cdn.ckeditor.com/4.14.0/standard/ckeditor.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
CKEDITOR.replace('editor1');
$("#project-ajax").select2();
$(".select2").select2();
$('.select2').on('change', function() {
	var project_id = $(this).val();
	$.ajax({
		url:'{{ url('/')}}/admin/getprojectbyid',
		type: "POST",
		data:{
			"id": project_id,
			"_token": "{!! csrf_token() !!}"
			},
		success: function(res){
			$('#new_project_name').val(res.BuildingName);
			$('select[name="listing_type"]').val(res.listing_type);
			$('select[name="exclusive_status"]').val(res.exclusive_status);
			$('select[name="construction_status"]').val(res.occupancy);
			$('select[name="country_id"]').val(res.country);
			$('select[name="state_id"]').val(res.state_id);
			$('select[name="community_id"]').val(res.city_id);
			$('select[name="sub_community_id"]').val(res.community_id);
			$('input[name="price_min"]').val(res.price);
			$('input[name="price_max"]').val(res.price_end);
			$('input[name="bedroom_min"]').val(res.bedroom);
			//$('input[name="bedroom_max"]').val(res.bedroom);
			//console.log(res);
		},error: function(e){
			console.log(e);
		}
	});
});
	$('#doc_type').on('change', function() {
		$('#trade').addClass('hidden');
		$('#passport').addClass('hidden');
		$('#visa').addClass('hidden');
		$('#other').addClass('hidden');
		
		$('#'+this.value).removeClass('hidden');
	});
	//
	$('#preview_agents').on('click', '.cl_id', function() {
		var di = $(this).attr('data-id');
		$.ajax({
			type: "POST",
			url:'{{ url('/')}}/admin/agent_delete',
			data:{
				"id": di,
				"_token": "{!! csrf_token() !!}"
				},
			success: function(res){
				$('#ac_' + di).addClass('hidden');
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#preview_agents').on('click', '#updtagent', function() {
		$.ajax({
			type: "GET",
			url:'{{url('/admin/agent_list')}}/{{$contact->cuid}}',
			success: function(res){
				$('#default_agent_data').html(res);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#updt_agent').on('click', '#add_agent_box', function() {
		var agent_btn_click_count = $('#add_agent_btn_click_count').val();
		agent_btn_click_count = parseInt(agent_btn_click_count) + 1;
		$('#add_agent_btn_click_count').val(agent_btn_click_count);
		var add_more_agent = '<div class="agent_item pt-16 pl-16 pr-16 m-0" id="agent_item_'+agent_btn_click_count+'"><div class="fs-14 lh-20 fw-500 c-10 pb-12">';
		add_more_agent += '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#EBE9FE"/><path d="M11.9998 12C13.8408 12 15.3332 10.5077 15.3332 8.66671C15.3332 6.82576 13.8408 5.33337 11.9998 5.33337C10.1589 5.33337 8.6665 6.82576 8.6665 8.66671C8.6665 10.5077 10.1589 12 11.9998 12Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.8065 14.4933L14.4465 16.8534C14.3532 16.9467 14.2665 17.12 14.2465 17.2467L14.1199 18.1467C14.0732 18.4733 14.2999 18.7 14.6265 18.6533L15.5265 18.5267C15.6532 18.5067 15.8332 18.42 15.9199 18.3267L18.2799 15.9667C18.6865 15.56 18.8799 15.0867 18.2799 14.4867C17.6865 13.8933 17.2132 14.0867 16.8065 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.4668 14.8334C16.6668 15.5534 17.2268 16.1134 17.9468 16.3134" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		add_more_agent += '&nbsp; Agent '+agent_btn_click_count+'</div><div class="row bb-1 pb-9 m-0 g-0"><div class="col-6 pr-8">';
		add_more_agent += '<?php echo input_text("First Name","first_name[]","First Name", "", "", "required"); ?>';
		add_more_agent += '<?php echo input_text("Email","email[]","jon@xyz.com","","arrow_right", "required"); ?>';
		add_more_agent += '<?php echo input_select("ORN Number","orn_number[]","",array("322232322"=>"322232322","322232323"=>"322232323")); ?>';
		add_more_agent += '</div><div class="col-6">';
		add_more_agent += '<?php echo input_text("Last name","last_name[]","Last name", "", "", "required"); ?>';
		add_more_agent += '<?php echo input_text("Mobile","mobile[]","Mobile","","arrow_right", "required", "", "number"); ?>';
		add_more_agent += '<?php echo input_select("Languages","mobile[]","",array('english'=>'English', 'hindi'=>'Hindi')); ?>';
		add_more_agent += '</div></div></div>';
		$('#more_agent').append(add_more_agent);
	});
	$('#modal_edit_agent').on('click', '#next_btn', function(){
			var first_name = $("#add_more_agent input[name='first_name[]']").val();
			var last_name = $("#add_more_agent input[name='last_name[]']").val();
			var email = $("#add_more_agent input[name='email[]']").val();
			var mobile = $("#add_more_agent input[name='mobile[]']").val();
			if(first_name.length < 1){
				$("#add_more_agent input[name='first_name[]']").css('border', '1px solid red');
			}else if(last_name.length < 1){
				$("#add_more_agent input[name='last_name[]']").css('border', '1px solid red');
			}else if(email.length < 1){
				$("#add_more_agent input[name='email[]']").css('border', '1px solid red');
			}else if(mobile.length < 1){
				$("#add_more_agent input[name='mobile[]']").css('border', '1px solid red');
			}else{
				var form_data = $('#add_more_agent').serialize();
				$.ajax({
					url:'{{ url('/')}}/admin/agent_add',
					type: "POST",
					data:  form_data,
					success: function(data){
						$('#preview_agents_data').html(data);
						//document.getElementById("add_more_agent").reset();
					},error: function(e){
						console.log(e);
					}
				});
			}
	});
	
	$('#more_phone').on('click', function(){
		var input = '<div class="input_box pt-6 pb-6 w-100"><input type="text" class="text w-100 number" name="phone[]" placeholder="Mobile" /><span class="input-arrow-right" style="right: 40px;"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.1665 6.99996H12.8332M12.8332 6.99996L6.99984 1.16663M12.8332 6.99996L6.99984 12.8333" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div>';
		$('.more_phone').append(input);
		$(".more_phone .number").intlTelInput({initialCountry: "sa"});
	});
	$('#more_email').on('click', function(){
		var input = '<div class="input_box pt-6 pb-6 w-100"><input type="text" class="text w-100" name="email[]" placeholder="Email" /><span class="input-arrow-right"  style="right: 0;"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.1665 6.99996H12.8332M12.8332 6.99996L6.99984 1.16663M12.8332 6.99996L6.99984 12.8333" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div>';
		$('.more_email').append(input);
	});
$(document).ready(function(){
	$(".number").intlTelInput({initialCountry: "sa"});
	$('#update_contact input, #update_contact textarea, #update_contact select').attr('readonly', 'readonly');
	$('#update_contact input, #update_contact textarea, #update_contact select').prop("disabled", true);
	$('#update_contact #more_phone, #update_contact #more_email').css('pointer-events','none');
	
	$('#contact_btn_edit').on('click', function(){
		$('#contact_btn_save').removeClass('hidden');
		$('#contact_btn_cancel').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('#update_contact input, #update_contact textarea, #update_contact select').attr('readonly', false);
		$('#update_contact input, #update_contact textarea, #update_contact select').prop("disabled", false);
		$('#update_contact #more_phone, #update_contact #more_email').css('pointer-events','unset');
		
	});
	$('#contact_btn_save').on('click', function(){
		$("input[name='phone[]']").map(function(){
			return $(this).val($(this).intlTelInput("getNumber"));
		}).get();
		$("input[name=landline_number]").val($("input[name=landline_number]").intlTelInput("getNumber"));
		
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
	
	$('#contact_address_btn_edit').on('click', function(){
		$('#contact_address_btn_save').removeClass('hidden');
		$('#contact_address_btn_cancel').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('#update_contact input, #update_contact textarea, #update_contact select').attr('readonly', false);
		$('#update_contact input, #update_contact textarea, #update_contact select').prop("disabled", false);
		$('#update_contact #more_phone, #update_contact #more_email').css('pointer-events','unset');
		
	});
	$('#contact_address_btn_save').on('click', function(){
		var form_data = $('#update_contact').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_contact_address',
			type: "POST",
			data:  form_data,
			success: function(data){
				console.log(data);
				setTimeout(function() {
					$('#contact_address_btn_save').addClass('hidden');
					$('#contact_address_btn_cancel').addClass('hidden');
					$('#contact_address_btn_edit').removeClass('hidden');

					$('#update_contact input, #update_contact textarea, #update_contact select').attr('readonly', 'readonly');
					$('#update_contact input, #update_contact textarea, #update_contact select').prop("disabled", true);
					$('#update_contact #more_phone, #update_contact #more_email').css('pointer-events','none');
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#contact_address_btn_cancel').on('click', function(){
		$('#contact_address_btn_save').addClass('hidden');
		$('#contact_address_btn_cancel').addClass('hidden');
		$('#contact_address_btn_edit').removeClass('hidden');
		
		$('#update_contact input, #update_contact textarea, #update_contact select').attr('readonly', 'readonly');
		$('#update_contact input, #update_contact textarea, #update_contact select').prop("disabled", true);
		$('#update_contact #more_phone, #update_contact #more_email').css('pointer-events','none');
	});

	$("#post_comments").on('click', function(e){
		var comment_content = $('#comment_content').val();
		var pro_id = $('#pro_id').val();
		$.ajax({
		   type:'POST',
		   url:'{{ url('/')}}/admin/lead_comment',
		   data:{
			   "comment" : comment_content,
			   "pro_id" : pro_id,
			   "_token": "{!! csrf_token() !!}"
			   },
			beforeSend: function(){
			 $("#loading_overlay").css("display", "block");
			},
		   success:function(res) {
			   console.log(res.msg);
			   $('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
			  $('#comments_content').prepend(res.html);
			  $('#comment_content').val('');
			 $("#loading_overlay").css("display", "none");
		   }
		});
	});
	$('#contact_type').on('change', function() {
		var value = this.value;
		var pro_id = $('#pro_id').val();
			$.ajax({
			   type:'POST',
			   url:'{{ url('/')}}/admin/update_priority',
			   data:{
				   "id" : pro_id,
				   "column" : 'contact_type',
				   "value" : value,
				   "_token": "{!! csrf_token() !!}"
				   },
				beforeSend: function(){
				 $("#loading_overlay").css("display", "block");
				},
			   success:function(res) {
					$('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
					$('#comments_content').prepend('<div class="d-flex mt-4 mb-4"><div class="d-inline pr-26 relative"><div class="bg-f9 b-1-d0 br-100 mt-10 z-i-2" style="width:16px; height:16px;"></div><div class="bg-d0 line_verticle"></div><div class="bg-d0 line_horizontal"></div></div><div class="d-inline w-100"><div class="fs-12 fw-400 lh-18 c-1d p-8 bor-4 w-100 b-1-e4 bg-f9">'+res.html+'</div></div></div>');
			   }
			});
	});
	$('#mortgage_1').on('click', function() {
		var value = this.value;
		var pro_id = $('#pro_id').val();
			$.ajax({
			   type:'POST',
			   url:'{{ url('/')}}/admin/update_priority',
			   data:{
				   "id" : pro_id,
				   "column" : 'mortgage',
				   "value" : 'Mortgage',
				   "_token": "{!! csrf_token() !!}"
				   },
				beforeSend: function(){
				 $("#loading_overlay").css("display", "block");
				},
			   success:function(res) {
					$('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
					$('#comments_content').prepend('<div class="d-flex mt-4 mb-4"><div class="d-inline pr-26 relative"><div class="bg-f9 b-1-d0 br-100 mt-10 z-i-2" style="width:16px; height:16px;"></div><div class="bg-d0 line_verticle"></div><div class="bg-d0 line_horizontal"></div></div><div class="d-inline w-100"><div class="fs-12 fw-400 lh-18 c-1d p-8 bor-4 w-100 b-1-e4 bg-f9">'+res.html+'</div></div></div>');
			   }
			});
	});
	$("input[name='verified[]']").on('click', function() {
		var value = this.value;
		var pro_id = $('#pro_id').val();
			$.ajax({
			   type:'POST',
			   url:'{{ url('/')}}/admin/update_priority',
			   data:{
				   "id" : pro_id,
				   "column" : 'verified',
				   "value" : value,
				   "_token": "{!! csrf_token() !!}"
				   },
				beforeSend: function(){
				 $("#loading_overlay").css("display", "block");
				},
			   success:function(res) {
					$('#comment_msg_contaion').html('<div class="border w-100 p-10 blue-color">'+res.msg+'</div>');
					$('#comments_content').prepend('<div class="d-flex mt-4 mb-4"><div class="d-inline pr-26 relative"><div class="bg-f9 b-1-d0 br-100 mt-10 z-i-2" style="width:16px; height:16px;"></div><div class="bg-d0 line_verticle"></div><div class="bg-d0 line_horizontal"></div></div><div class="d-inline w-100"><div class="fs-12 fw-400 lh-18 c-1d p-8 bor-4 w-100 b-1-e4 bg-f9">'+res.html+'</div></div></div>');
			   }
			});
	});
});
</script>
@endpush