@extends("admin.admin_app")
@section("content")
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<style>
.container-fluid{background: #F6F7F8;}
.box-white{box-shadow: 0px 1px 2px rgba(16, 24, 40, 0.05); border: 1px solid #E4E7EC; background: #FFFFFF; padding: 8px; border-radius: 8px;}
.box-gray{background: #F9FAFB; border-radius: 6px; border: 1px solid #D0D5DD; padding: 12px 16px; height: 74px;}
.box-gray:hover{background: #EFF8FF; border-radius: 6px; border: 1px solid #84CAFF; padding: 12px 16px; height: 74px;}
.box-gray:hover h5 {color: #1570EF;}
.box-gray:hover p {color: #194185;}
.pt-16{padding-top: 16px;}
.pl-4{padding-left: 4px;}
.pr-4{padding-right: 4px;}
.c-34{color: #344054;}
.c-66{color: #667085;}
.c-008{color: #0086C9;}
.form-control[disabled], .form-control[readonly] {background-color: #eee !important; opacity: 1 !important;}
.mt-8{margin-top: 8px;}
.mt-12{margin-top: 12px;}
.pt-4{padding-top: 4px !important;}
.pb-4{padding-bottom: 4px !important;}
.pl-12{padding-left: 12px !important;}
.mb-2{margin-bottom: 2px !important}
.pr-12{padding-right: 12px !important;}
.pt-6{padding-top: 6px;}
.btn-white{padding: 7px; border: 1px solid #D0D5DD; background: #FFFFFF; border-radius: 4px; font-size: 14px; color: #1D2939; font-weight: 600;}
.pl-16{padding-left: 16px !important;}
.pr-16{padding-right: 16px !important;}
.ml-0{margin-left: 0px !Important;}
.pt-14{padding-top: 14px !important;}
.pt-13{padding-top: 13px !important;}
.pb-13{padding-bottom: 13px !important;}
.pl-14{padding-left: 14px !important;}
.pr-14{padding-right: 14px !important;}
.pb-14{padding-bottom: 14px !important;}
.mb-5{margin-bottom: 5px !important;}
.btn-gray{padding: 6px 12px; border-radius: 4px; border: 1px solid #D0D5DD; background: #F2F4F7; font-weight: 500; font-size: 14px; color: #101828;}
.form-label{font-size: 12px; margin-bottom: 2px; font-weight: 400;color: #667085; line-height: 18px;}
.form-control{border: 1px solid #D0D5DD !important; background: #FFFFFF !important; padding: 6px 10px !important; border-radius: 8px !important; margin-bottom: 6px;}
</style>

<div id="main bg-gray">
    <div class="container-fluid pt-16 pb-20">
		<div class="box-white">
			<div class="row ml-0 mr-0">
				<div class="col-2 pl-4 pr-4">
					<div class="box-gray text-center">
						<svg width="19" style="margin-bottom: 11px;" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.333 1L6.33301 12L1.33301 7" stroke="#667085" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						<h5 class="fs-16 fw-400 lh-20 c-34 m-0">Open <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.833008" width="16" height="16" rx="8" fill="#475467"/><path d="M8.83301 11.4V8.2M8.83301 5H8.84101" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></h5>
					</div>
				</div>
				<div class="col-2 pl-4 pr-4">
					<div class="box-gray text-center">
						<svg width="19" style="margin-bottom: 11px;" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.333 1L6.33301 12L1.33301 7" stroke="#667085" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						<h5 class="fs-16 fw-400 lh-20 c-34 m-0">Contract Aproval <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.833008" width="16" height="16" rx="8" fill="#475467"/><path d="M8.83301 11.4V8.2M8.83301 5H8.84101" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></h5>
					</div>
				</div>
				<div class="col-2 pl-4 pr-4">
					<div class="box-gray text-center">
						<svg width="19" style="margin-bottom: 11px;" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.333 1L6.33301 12L1.33301 7" stroke="#667085" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						<h5 class="fs-16 fw-400 lh-20 c-34 m-0">In transfer <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.833008" width="16" height="16" rx="8" fill="#475467"/><path d="M8.83301 11.4V8.2M8.83301 5H8.84101" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></h5>
					</div>
				</div>
				<div class="col-2 pl-4 pr-4">
					<div class="box-gray text-center">
						<h5 class="fs-16 fw-400 lh-20 c-34 m-0">Compliance</h5>
						<p class="mb-0 fs-12 fw-400 lh-18 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</p>
					</div>
				</div>
				<div class="col-2 pl-4 pr-4">
					<div class="box-gray text-center">
						<h5 class="fs-16 fw-400 lh-20 c-34 m-0">Canceled</h5>
						<p class="mb-0 fs-12 fw-400 lh-18 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</p>
					</div>
				</div>
				<div class="col-2 pl-4 pr-4">
					<div class="box-gray text-center">
						<h5 class="fs-16 fw-400 lh-20 c-34 m-0">Closed</h5>
						<p class="mb-0 fs-12 fw-400 lh-18 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</p>
					</div>
				</div>
			</div>
		</div>
		
		<div class="row ml-0 mr-0">
			<div class="col-8 pl-0 pr-0">
				<div class="box-white p-0 mt-8" style="height: 140px;">
					<div class="row ml-0 mr-0 pl-16 pr-16 pt-16 pb-14" style="border-bottom: 1px solid #E4E7EC;">
						<div class="col-8 pl-0 pr-0">
						<ul class="list-inline mb-0">
							<li class="list-inline-item m-0"><svg style="margin-top: -18px;" width="38" height="38" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="37" height="37" rx="7.5" fill="#D1E9FF"/><path d="M14.4995 11.5C14.4995 10.3065 14.9737 9.16193 15.8176 8.31802C16.6615 7.47411 17.8061 7 18.9995 7C20.193 7 21.3376 7.47411 22.1815 8.31802C23.0254 9.16193 23.4995 10.3065 23.4995 11.5C23.4995 12.6935 23.0254 13.8381 22.1815 14.682C21.3376 15.5259 20.193 16 18.9995 16C17.8061 16 16.6615 15.5259 15.8176 14.682C14.9737 13.8381 14.4995 12.6935 14.4995 11.5ZM25.001 17.5H24.1715L19.505 26.974L21.2495 18.25L18.9995 16L16.7495 18.25L18.494 26.974L13.8275 17.5H12.9965C9.99805 17.5 9.99805 19.516 9.99805 22V29.5H27.998V22C27.998 19.516 27.998 17.5 24.9995 17.5H25.001Z" fill="#1570EF"/><rect x="0.5" y="0.5" width="37" height="37" rx="7.5" stroke="#1570EF"/></svg></li>
							<li class="list-inline-item m-0"><p class="fs-12 c-10 fw-400 mb-0">Closing</p>
								<p class="fs-16 fw-500 c-10 mb-0"></p>{{$deal->Closing_IDs}}</li> 
						</ul>
						</div>
						<div class="col-4 pl-0 pr-0 pt-6 text-end">
							<a href="#" class="btn-white">Follow</a>
						</div>
					</div>
					
					<div class="row ml-0 mr-0 pl-16 pr-16 pt-14 pb-16">
						<div class="col-3 pl-0" style="width: 13%;">
							
							<p class="fs-12 c-66 fw-400 mb-0">Listing</p>
							<p class="fs-12 c-008 fw-400 mb-0">{{$deal->Listing}}</p>
						</div>
						
						<div class="col-3" style="width: 20%;">
							<p class="fs-12 c-66 fw-400 mb-0">Buyer</p>
							<p class="fs-12 c-008 fw-400 mb-0">{{$deal->Buyers}}</p>
						</div>

						<div class="col-3" style="width: 20%;">
							<p class="fs-12 c-66 fw-400 mb-0">Seller</p>
							<p class="fs-12 c-008 fw-400 mb-0">{{$deal->Sellers}}</p>
						</div> 
						<div class="col-3" style="width: 27%;">
							<p class="fs-12 c-66 fw-400 mb-0">Internal Commission Amount</p>
							<p class="fs-12 c-008 fw-400 mb-0">{{$deal->Sales_Price}}</p>
						</div>
						<div class="col-3 pr-0" style="width: 20%;">
							<p class="fs-12 c-66 fw-400 mb-0">AML Rating</p>
							<p class="fs-12 c-008 fw-400 mb-0">{{$deal->AML}}</p>
						</div>
					</div>
				</div>
				<div class="mt-12">
					<a href="#" class="btn-gray">Details</a>
					<a href="#" class="c-66 pl-14 pr-14 fs-14 fw-500">Related</a>
					<a href="#" class="btn-white pl-14 pr-14">More<svg style="margin-left: 10px;" width="12" height="6" viewBox="0 0 12 6" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 0.75L6 5.25L10.5 0.75" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
				</div>
				<div class="box-white mt-12 p-0">
				{!! Form::open(array('class'=>'form-horizontal','name'=>'deals_edit_buyer','id'=>'deals_edit_buyer','role'=>'form','enctype' => 'multipart/form-data')) !!}
				<input type="hidden" name="id" value="{{(!empty($deal->id))? $deal->id : ''}}"/>
					<div class="row m-0 pb-13" style="border-bottom: 1px solid #F2F4F7">
						
					<div class="col-8 pl-16 pt-13">
						<p class="mb-0 fs-16 c-10 lh-24 fw-500">Buyer</p>
					</div>
					<div class="col-4 pt-12 pr-12 text-end">
						<button type="button" class="btn-white pt-4 pb-4 pl-12 pr-12 edit_buyer_btn"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
							Edit</button>
							<div class="buyer_save_btn_set hidden">
								<button id="user_buyer_save" type="button" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right">
									Save</button>
								<button id="user_buyer_cancel" type="button" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right">
									Cancel</button>
							</div>
					</div>
					</div>
					
					<div class="row ml-0 mr-0 pl-12 pr-12 pt-16 pb-12">
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Buyer</label>
							<input class="form-control buyer-text" readonly disabled type="text" id="Buyers" name="Buyers" value="{{ isset($deal->Buyers) ? $deal->Buyers : old('Buyers') }}" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">	Closing_IDs</label>
							<input class="form-control buyer-text" readonly disabled type="text" id="Closing_IDs" name="Closing_IDs" value="{{ isset($deal->Closing_IDs) ? $deal->Closing_IDs : Request::old('Closing_IDs')  }}" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Wining Inquiry <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.599609" y="0.599609" width="12.8" height="12.8" rx="6.4" fill="#475467"/><path d="M6.99902 9.71961V7.15961M6.99902 4.59961H7.00542" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></label>
							<input class="form-control buyer-text" readonly disabled type="text" id="wining_inquiry" value="{{ isset($deal->wining_inquiry) ? $deal->wining_inquiry : old('wining_inquiry') }}" name="wining_inquiry" placeholder="R-235242">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Lead Source [Winning Inquiry]</label>
							<input class="form-control buyer-text" readonly disabled type="text" id="lead_source" name="lead_source" value="{{ isset($deal->lead_source) ? $deal->lead_source : Request::old('lead_source')  }}" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Wining Inquiry Status</label>
							<input class="form-control buyer-text" readonly disabled type="text" id="wining_inquiry_status" name="wining_inquiry_status" value="{{ isset($deal->wining_inquiry_status) ? $deal->wining_inquiry_status : Request::old('wining_inquiry_status')  }}"  placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Buyer Nationality</label>
							<input class="form-control buyer-text" readonly disabled type="text" id="buyer_nationality" name="buyer_nationality" value="{{ isset($deal->buyer_nationality) ? $deal->buyer_nationality : Request::old('buyer_nationality')  }}" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Commission Payable by Seller/Landlord</label>
							<input class="form-control buyer-text" readonly disabled  type="text" id="commission" value="{{ isset($deal->commission) ? $deal->commission : Request::old('commission')  }}" name="commission" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Buyer’s Second Nationality</label>
							<input class="form-control buyer-text" readonly disabled type="text" id="buyer_second_nationality"  value="{{ isset($deal->buyer_second_nationality) ? $deal->buyer_second_nationality : Request::old('buyer_second_nationality')  }}" name="buyer_second_nationality" placeholder="R-235242">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Transfer Fee</label>
							<input class="form-control buyer-text" readonly disabled type="text"  value="{{ isset($deal->transfer_fee) ? $deal->transfer_fee : Request::old('transfer_fee')  }}" id="transfer_fee" name="transfer_fee" placeholder="Hannes Waner">
						</div>
					</div>
				{!! Form::close() !!}
				</div>
				
				<div class="box-white mt-8 p-0">
				{!! Form::open(array('class'=>'form-horizontal','name'=>'deals_edit_seller','id'=>'deals_edit_seller','role'=>'form','enctype' => 'multipart/form-data')) !!}
				<input type="hidden" name="id" value="{{(!empty($deal->id))? $deal->id : ''}}"/>
					<div class="row m-0 pb-13" style="border-bottom: 1px solid #F2F4F7">
					<div class="col-8 pl-16 pt-13">
						<p class="mb-0 fs-16 c-10 lh-24 fw-500">Seller</p>
					</div>
					<div class="col-4 pt-12 pr-12 text-end">
						<button type="button" class="btn-white pt-4 pb-4 pl-12 pr-12 edit_seller_btn"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
							Edit</button>
							<div class="seller_save_btn_set hidden">
								<button id="user_seller_save" type="button" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right">
									Save</button>
								<button id="user_seller_cancel" type="button" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right">
									Cancel</button>
							</div>
					</div>
					</div>
					
					<div class="row ml-0 mr-0 pl-12 pr-12 pt-16 pb-12">
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Seller</label>
							<input class="form-control seller-text" readonly disabled type="text" id="seller" name="seller" value="{{ isset($deal->seller) ? $deal->seller : old('seller') }}" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Closing</label>
							<input class="form-control seller-text" readonly disabled type="text" id="Closing" name="Closing" value="{{ isset($deal->Closing) ? $deal->Closing : old('Closing') }}"  placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Seller Nationality</label>
							<input class="form-control seller-text" readonly disabled type="text" id="seller_nationality" name="seller_nationality" value="{{ isset($deal->seller_nationality) ? $deal->seller_nationality : old('seller_nationality') }}"  placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Seller’s Second Nationality</label>
							<input class="form-control seller-text" readonly disabled type="text" id="seller_second_nationality" name="seller_second_nationality" value="{{ isset($deal->seller_second_nationality) ? $deal->seller_second_nationality : old('seller_second_nationality') }}"  placeholder="R-235242">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Listing</label>
						<input class="form-control seller-text" readonly disabled type="text" id="Listing" name="Listing" value="{{ isset($deal->Listing) ? $deal->Listing : old('Listing') }}" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Listing Type</label>
							<input class="form-control seller-text" readonly disabled type="text" id="listing_type"  value="{{ isset($deal->listing_type) ? $deal->listing_type : old('listing_type') }}"  name="listing_type" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Listing City</label>
							<input class="form-control seller-text" readonly disabled type="text" id="listing_city" value="{{ isset($deal->listing_city) ? $deal->listing_city : old('listing_city') }}"  name="listing_city" placeholder="R-235242">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Listing Sub Community</label>
							<input class="form-control seller-text" readonly disabled type="text" id="listing_sub_community" value="{{ isset($deal->listing_community) ? $deal->listing_community : old('listing_community') }}"   name="listing_sub_community" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Listing Community</label>
							<input class="form-control seller-text" readonly disabled type="text" id="listing_community" value="{{ isset($deal->listing_community) ? $deal->listing_community : old('listing_community') }}"   name="listing_community" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Listing Property Address</label>
							<input class="form-control seller-text" readonly disabled type="text" id="listing_property_address" value="{{ isset($deal->listing_property_address) ? $deal->listing_property_address : old('listing_property_address') }}"   name="listing_property_address" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Transfer Fee</label>
							<input class="form-control seller-text" readonly disabled type="text" id="transfer_fee"  value="{{ isset($deal->transfer_fee) ? $deal->transfer_fee : old('transfer_fee') }}"  name="transfer_fee" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Commission Payable by Buyer/Tenanat</label>
							<input class="form-control seller-text" readonly disabled type="text" id="commission" value="{{ isset($deal->commission) ? $deal->commission : old('commission') }}"   name="commission" placeholder="R-235242">
						</div>
					</div>
				{!! Form::close() !!}
				</div>
				
				<div class="box-white mt-8 p-0">
				{!! Form::open(array('class'=>'form-horizontal','name'=>'deals_edit_admin_zone','id'=>'deals_edit_admin_zone','role'=>'form','enctype' => 'multipart/form-data')) !!}
				<input type="hidden" name="id" value="{{(!empty($deal->id))? $deal->id : ''}}"/>
					<div class="row m-0 pb-13" style="border-bottom: 1px solid #F2F4F7">
					<div class="col-8 pl-16 pt-13">
						<p class="mb-0 fs-16 c-10 lh-24 fw-500">Admin Zone</p>
					</div>
					<div class="col-4 pt-12 pr-12 text-end">
						<button type="button" class="btn-white pt-4 pb-4 pl-12 pr-12 edit_admin_btn"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
							Edit</button>
							<div class="admin_save_btn_set hidden">
								<button id="user_admin_save" type="button" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right">
									Save</button>
								<button id="user_admin_cancel" type="button" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right">
									Cancel</button>
							</div>
					</div>
					</div>
					
					<div class="row ml-0 mr-0 pl-12 pr-12 pt-16 pb-12">
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Furnished <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.599609" y="0.599609" width="12.8" height="12.8" rx="6.4" fill="#475467"/><path d="M6.99902 9.71961V7.15961M6.99902 4.59961H7.00542" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></label>
							<input class="form-control admin-text" readonly disabled type="text" id="furnished"  value="{{ isset($deal->furnished) ? $deal->furnished : old('furnished') }}" name="furnished" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Closing Date</label>
							<input class="form-control admin-text" readonly disabled type="text" value="{{ isset($deal->closing_date) ? $deal->closing_date : old('closing_date') }}" id="closing_date" name="closing_date" placeholder="Hannes Waner">
						</div>
						
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Listing Unit Number</label>
							<input class="form-control admin-text" readonly disabled type="text" id="listng_unit_number" value="{{ isset($deal->listng_unit_number) ? $deal->listng_unit_number : old('listng_unit_number') }}"  name="listng_unit_number" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Documentation Check In Process</label>
							<input class="form-control admin-text" readonly disabled type="text" id="documentation" value="{{ isset($deal->documentation) ? $deal->documentation : old('documentation') }}" name="documentation" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Transaction Type</label>
							<input class="form-control admin-text" readonly disabled type="text" id="transaction_type" value="{{ isset($deal->transaction_type) ? $deal->transaction_type : old('transaction_type') }}" name="transaction_type" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Freehold/Leasehold</label>
							<input class="form-control admin-text" readonly disabled type="text" id="freehold"  value="{{ isset($deal->freehold) ? $deal->freehold : old('freehold') }}" name="freehold" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Developer</label>
							<input class="form-control admin-text" readonly disabled type="text" id="Developer" value="{{ isset($deal->Developer) ? $deal->Developer : old('Developer') }}" name="Developer" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Title Dead No.</label>
							<input class="form-control admin-text" readonly disabled type="text" id="title_dead"  value="{{ isset($deal->title_dead) ? $deal->title_dead : old('title_dead') }}" name="title_dead" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Status on Transfer</label>
							<input class="form-control admin-text" readonly disabled type="text" id="status_on_transfer" value="{{ isset($deal->status_on_transfer) ? $deal->status_on_transfer : old('status_on_transfer') }}"  name="status_on_transfer" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Conveyancing Fee Paid By:</label>
							<input class="form-control admin-text" readonly disabled type="text" id="conveyancing_fee" value="{{ isset($deal->conveyancing_fee) ? $deal->conveyancing_fee : old('conveyancing_fee') }}" name="conveyancing_fee" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">POA Representation</label>
							<input class="form-control admin-text" readonly disabled type="text" id="representation"  value="{{ isset($deal->representation) ? $deal->representation : old('representation') }}" name="representation" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Security Requested</label>
							<input class="form-control admin-text" readonly disabled type="text" id="security_requested" value="{{ isset($deal->security_requested) ? $deal->security_requested : old('security_requested') }}"  name="security_requested" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Success Probability</label>
							<input class="form-control admin-text" readonly disabled type="text" id="success_probability" value="{{ isset($deal->success_probability) ? $deal->success_probability : old('success_probability') }}" name="success_probability" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Success Probability Amount</label>
							<input class="form-control admin-text" readonly disabled type="text" id="success_probability_amount"  value="{{ isset($deal->success_probability_amount) ? $deal->success_probability_amount : old('success_probability_amount') }}" name="success_probability_amount" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Partial Payment</label>
							<input class="form-control admin-text" readonly disabled type="text" id="partial_payment" name="partial_payment" value="{{ isset($deal->partial_payment) ? $deal->partial_payment : old('partial_payment') }}"  placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Full Payment</label>
							<input class="form-control admin-text" readonly disabled type="text" id="full_payment" name="full_payment"  value="{{ isset($deal->full_payment) ? $deal->full_payment : old('full_payment') }}" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Accounted Date</label>
							<input class="form-control admin-text" readonly disabled type="text" id="accounted_date" name="accounted_date" value="{{ isset($deal->accounted_date) ? $deal->accounted_date : old('accounted_date') }}" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Passport Issued City</label>
							<input class="form-control admin-text" readonly disabled type="text" id="passport_issued_city" name="passport_issued_city" value="{{ isset($deal->passport_issued_city) ? $deal->passport_issued_city : old('passport_issued_city') }}"  placeholder="Hannes Waner">
						</div>
					</div>
				{!! Form::close() !!}
				</div>
				
				<div class="box-white mt-8 p-0">
				{!! Form::open(array('class'=>'form-horizontal','name'=>'deals_edit_aml','id'=>'deals_edit_aml','role'=>'form','enctype' => 'multipart/form-data')) !!}
				<input type="hidden" name="id" value="{{(!empty($deal->id))? $deal->id : ''}}"/>
					<div class="row m-0 pb-13" style="border-bottom: 1px solid #F2F4F7">
					<div class="col-8 pl-16 pt-13">
						<p class="mb-0 fs-16 c-10 lh-24 fw-500">AML</p>
					</div>
					<div class="col-4 pt-12 pr-12 text-end">
						<button type="button" class="btn-white pt-4 pb-4 pl-12 pr-12 edit_aml_btn"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
							Edit</button>
							<div class="aml_save_btn_set hidden">
								<button id="user_aml_save" type="button" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right">
									Save</button>
								<button id="user_aml_cancel" type="button" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right">
									Cancel</button>
							</div>
					</div>
					</div>
					
					<div class="row ml-0 mr-0 pl-12 pr-12 pt-16 pb-12">
						<p class="pl-4 pr-4 fs-14 fw-500 c-10"><svg width="24" style="margin-right: 6px;" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#EBE9FE"/><path d="M12.0003 11.9997C13.8413 11.9997 15.3337 10.5073 15.3337 8.66634C15.3337 6.82539 13.8413 5.33301 12.0003 5.33301C10.1594 5.33301 8.66699 6.82539 8.66699 8.66634C8.66699 10.5073 10.1594 11.9997 12.0003 11.9997Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.807 14.4933L14.447 16.8534C14.3537 16.9467 14.267 17.12 14.247 17.2467L14.1203 18.1467C14.0737 18.4733 14.3004 18.7 14.627 18.6533L15.527 18.5267C15.6537 18.5067 15.8337 18.42 15.9204 18.3267L18.2803 15.9667C18.687 15.56 18.8803 15.0867 18.2803 14.4867C17.687 13.8933 17.2137 14.0867 16.807 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.4668 14.833C16.6668 15.553 17.2268 16.113 17.9468 16.313" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
							AML</p>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Contract Generating User <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.599609" y="0.599609" width="12.8" height="12.8" rx="6.4" fill="#475467"/><path d="M6.99902 9.71961V7.15961M6.99902 4.59961H7.00542" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></label>
							<input class="form-control aml-text" readonly disabled type="text" id="Contract_Generating_User" value="{{ isset($deal->Contract_Generating_User) ? $deal->Contract_Generating_User : old('Contract_Generating_User') }}"  name="Contract_Generating_User" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Closing Date</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Closing" value="{{ isset($deal->Closing) ? $deal->Closing : old('Closing') }}"  name="Closing" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Listng Unit Number</label>
							<input class="form-control aml-text" readonly disabled type="text" id="listng_unit_number" value="{{ isset($deal->listng_unit_number) ? $deal->listng_unit_number : old('listng_unit_number') }}" name="listng_unit_number" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Documentation Check In Process</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Documentation_Check_In_Process" value="{{ isset($deal->Documentation_Check_In_Process) ? $deal->Documentation_Check_In_Process : old('Documentation_Check_In_Process') }}" name="Documentation_Check_In_Process" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Documentation Check Approved</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Documentation_Check_Approved"  value="{{ isset($deal->Documentation_Check_Approved) ? $deal->Documentation_Check_Approved : old('Documentation_Check_Approved') }}" name="Documentation_Check_Approved" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Documentation Check Not Approved</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Documentation_Check_Not_Approved"  value="{{ isset($deal->Documentation_Check_Not_Approved) ? $deal->Documentation_Check_Not_Approved : old('Documentation_Check_Not_Approved') }}" name="Documentation_Check_Not_Approved" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Contact Details Verification In Process</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Contact_Details_Verification_In_Process" value="{{ isset($deal->Contact_Details_Verification_In_Process) ? $deal->Contact_Details_Verification_In_Process : old('Contact_Details_Verification_In_Process') }}"  name="Contact_Details_Verification_In_Process" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Contact Details Verified</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Contact_Details_Verified" value="{{ isset($deal->Contact_Details_Verified) ? $deal->Contact_Details_Verified : old('Contact_Details_Verified') }}"  name="Contact_Details_Verified" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Contact Details Not Verified</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Contact_Details_Not_Verified"  value="{{ isset($deal->Contact_Details_Not_Verified) ? $deal->Contact_Details_Not_Verified : old('Contact_Details_Not_Verified') }}" name="Contact_Details_Not_Verified" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">AML / KYC Completed</label>
							<input class="form-control aml-text" readonly disabled type="text" id="KYC_Completed" value="{{ isset($deal->KYC_Completed) ? $deal->KYC_Completed : old('KYC_Completed') }}" name="KYC_Completed" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">AM KYC Not Completed</label>
							<input class="form-control aml-text" readonly disabled type="text" id="AM_KYC_Not_Completed"  value="{{ isset($deal->AM_KYC_Not_Completed) ? $deal->AM_KYC_Not_Completed : old('AM_KYC_Not_Completed') }}" name="AM_KYC_Not_Completed" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Case with AMI Consultants</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Case_with_AMI_Consultants" value="{{ isset($deal->Case_with_AMI_Consultants) ? $deal->Case_with_AMI_Consultants : old('Case_with_AMI_Consultants') }}" name="Case_with_AMI_Consultants" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Client Type</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Client_Type" value="{{ isset($deal->Client_Type) ? $deal->Client_Type : old('Client_Type') }}" name="Client_Type" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Purchase as</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Purchase_as" value="{{ isset($deal->Purchase_as) ? $deal->Purchase_as : old('Purchase_as') }}"  name="Purchase_as" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Sold As</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Sold_As" value="{{ isset($deal->Sold_As) ? $deal->Sold_As : old('Sold_As') }}"  name="Sold_As" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Date of Brith</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Brith"  value="{{ isset($deal->Brith) ? $deal->Brith : old('Brith') }}"name="Brith" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Current Age</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Age" value="{{ isset($deal->Age) ? $deal->Age : old('Age') }}" name="Age" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">UAE Residence</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Residence" value="{{ isset($deal->Residence) ? $deal->Residence : old('Residence') }}" name="Residence" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Passport Issued City</label>
							<input class="form-control aml-text" readonly disabled type="text" id="Passport"  value="{{ isset($deal->Passport) ? $deal->Passport : old('Passport') }}" name="Passport" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">AML Severity</label>
							<input class="form-control aml-text" readonly disabled type="text" value="{{ isset($deal->Severity) ? $deal->Severity : old('Severity') }}"  id="Severity" name="Severity" placeholder="Anjana Mahna">
						</div>
					</div>
				{!! Form::close() !!}
				</div>
				
				<div class="box-white mt-8 p-0">
				{!! Form::open(array('class'=>'form-horizontal','name'=>'deals_edit_transfer','id'=>'deals_edit_transfer','role'=>'form','enctype' => 'multipart/form-data')) !!}
				<input type="hidden" name="id" value="{{(!empty($deal->id))? $deal->id : ''}}"/>
					<div class="row m-0 pb-13" style="border-bottom: 1px solid #F2F4F7">
					<div class="col-8 pl-16 pt-13">
						<p class="mb-0 fs-16 c-10 lh-24 fw-500">Transfer & Transaction Details</p>
					</div>
					<div class="col-4 pt-12 pr-12 text-end">
						<button type="button" class="btn-white pt-4 pb-4 pl-12 pr-12 edit_transfer_btn"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
							Edit</button>
							<div class="transfer_save_btn_set hidden">
								<button id="user_transfer_save" type="button" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right">
									Save</button>
								<button id="user_transfer_cancel" type="button" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right">
									Cancel</button>
							</div>
					</div>
					</div>
					
					<div class="row ml-0 mr-0 pl-12 pr-12 pt-16 pb-12">
						<div class="col-4 pl-4 pr-4">
							<label class="form-label">Sale Pricing <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.599609" y="0.599609" width="12.8" height="12.8" rx="6.4" fill="#475467"/><path d="M6.99902 9.71961V7.15961M6.99902 4.59961H7.00542" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></label>
							<input class="form-control transfer-text" readonly disabled type="text" id="Sales_Price" value="{{ isset($deal->Sales_Price) ? $deal->Sales_Price : old('Sales_Price') }}" name="Sales_Price" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label class="form-label">Representing <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.599609" y="0.599609" width="12.8" height="12.8" rx="6.4" fill="#475467"/><path d="M6.99902 9.71961V7.15961M6.99902 4.59961H7.00542" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></label>
							<input class="form-control transfer-text" readonly disabled type="text" id="Representing" value="{{ isset($deal->Representing) ? $deal->Representing : old('Representing') }}" name="Representing" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label class="form-label">Target Closing Date</label>
							<input class="form-control transfer-text" readonly disabled type="text" id="Target_Closing" value="{{ isset($deal->Target_Closing) ? $deal->Target_Closing : old('Target_Closing') }}"  name="Target_Closing" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Closing Probabiltiy</label>
							<input class="form-control transfer-text" readonly disabled type="text" id="Probabiltiy"  value="{{ isset($deal->Probabiltiy) ? $deal->Probabiltiy : old('Probabiltiy') }}" name="Probabiltiy" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Original Price</label>
							<input class="form-control transfer-text" readonly disabled type="text" id="Original_Price" value="{{ isset($deal->Original_Price) ? $deal->Original_Price : old('Original_Price') }}" name="Original_Price" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Paid to Developer</label>
							<input class="form-control transfer-text" readonly disabled type="text" id="Developer" value="{{ isset($deal->Developer) ? $deal->Developer : old('Developer') }}"  name="Developer" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Due to Developer</label>
							<input class="form-control transfer-text" readonly disabled type="text" id="Due_to_Developer" value="{{ isset($deal->Due_to_Developer) ? $deal->Due_to_Developer : old('Due_to_Developer') }}" name="Due_to_Developer" placeholder="Hannes Waner">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Payable to Seller</label>
							<input class="form-control transfer-text" readonly disabled type="text" id="Sellers" value="{{ isset($deal->Sellers) ? $deal->Sellers : old('Sellers') }}" name="Sellers" placeholder="Hannes Waner">
						</div>
					</div>
				{!! Form::close() !!}
				</div>
				
				<div class="box-white mt-8 p-0">
				{!! Form::open(array('class'=>'form-horizontal','name'=>'deals_edit_commission','id'=>'deals_edit_commission','role'=>'form','enctype' => 'multipart/form-data')) !!}
				<input type="hidden" name="id" value="{{(!empty($deal->id))? $deal->id : ''}}"/>
					<div class="row m-0 pb-13" style="border-bottom: 1px solid #F2F4F7">
					<div class="col-8 pl-16 pt-13">
						<p class="mb-0 fs-16 c-10 lh-24 fw-500">Commission Overview [Gross]</p>
					</div>
					<div class="col-4 pt-12 pr-12 text-end">
						<button type="button" class="btn-white pt-4 pb-4 pl-12 pr-12 edit_commission_btn"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
							Edit</button>
							<div class="commission_save_btn_set hidden">
								<button id="user_commission_save" type="button" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right">
									Save</button>
								<button id="user_commission_cancel" type="button" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right">
									Cancel</button>
							</div>
					</div>
					</div>
					
					<div class="row ml-0 mr-0 pl-12 pr-12 pt-16 pb-12">
						<div class="col-4 pl-4 pr-4">
							<label class="form-label">Commission Payable by Buyer/Tenanat</label>
							<input class="form-control commission-text" readonly disabled type="text" id="Tenanat" value="{{ isset($deal->Tenanat) ? $deal->Tenanat : old('Tenanat') }}" name="Tenanat" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Commission Payable by Seller/Landlord</label>
							<input class="form-control commission-text" readonly disabled type="text" id="Landlord" value="{{ isset($deal->Landlord) ? $deal->Landlord : old('Landlord') }}" name="Landlord" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label class="form-label">Total Commission Amount <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.599609" y="0.599609" width="12.8" height="12.8" rx="6.4" fill="#475467"/><path d="M6.99902 9.71961V7.15961M6.99902 4.59961H7.00542" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></label>
							<input class="form-control commission-text" readonly disabled type="text" id="Amount" value="{{ isset($deal->Amount) ? $deal->Amount : old('Amount') }}" name="Amount" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label class="form-label">External Party Commision <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.599609" y="0.599609" width="12.8" height="12.8" rx="6.4" fill="#475467"/><path d="M6.99902 9.71961V7.15961M6.99902 4.59961H7.00542" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></label>
							<input class="form-control commission-text" readonly disabled type="text" id="Party_Commision" value="{{ isset($deal->Party_Commision) ? $deal->Party_Commision : old('Party_Commision') }}" name="Party_Commision" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label class="form-label">External Agency Contact <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.599609" y="0.599609" width="12.8" height="12.8" rx="6.4" fill="#475467"/><path d="M6.99902 9.71961V7.15961M6.99902 4.59961H7.00542" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></label>
							<input class="form-control commission-text" readonly disabled type="text" id="Agency_Contact" value="{{ isset($deal->Agency_Contact) ? $deal->Agency_Contact : old('Agency_Contact') }}" name="Agency_Contact" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label class="form-label">External Party Name <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.599609" y="0.599609" width="12.8" height="12.8" rx="6.4" fill="#475467"/><path d="M6.99902 9.71961V7.15961M6.99902 4.59961H7.00542" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></label>
							<input class="form-control commission-text" readonly disabled type="text" id="Party_Name"  value="{{ isset($deal->Party_Name) ? $deal->Party_Name : old('Party_Name') }}" name="Party_Name" placeholder="Anjana Mahna">
						</div>
					</div>
				{!! Form::close() !!}
				</div>
				
				<div class="box-white mt-8 p-0">
				{!! Form::open(array('class'=>'form-horizontal','name'=>'deals_edit_multi','id'=>'deals_edit_multi','role'=>'form','enctype' => 'multipart/form-data')) !!}
				<input type="hidden" name="id" value="{{(!empty($deal->id))? $deal->id : ''}}"/>
					<div class="row m-0 pb-13" style="border-bottom: 1px solid #F2F4F7">
					<div class="col-8 pl-16 pt-13">
						<p class="mb-0 fs-16 c-10 lh-24 fw-500">Multi Broker Commission Split</p>
					</div>
					<div class="col-4 pt-12 pr-12 text-end">
						<button type="button" class="btn-white pt-4 pb-4 pl-12 pr-12 edit_multi_btn"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
							Edit</button>
							<div class="multi_save_btn_set hidden">
								<button id="user_multi_save" type="button" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right">
									Save</button>
								<button id="user_multi_cancel" type="button" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right">
									Cancel</button>
							</div>
					</div>
					</div>
					
					<div class="row ml-0 mr-0 pl-12 pr-12 pt-16 pb-12">
						<div class="col-4 pl-4 pr-4">
							<label class="form-label">Closing Broker</label>
							<input class="form-control multi-text" readonly disabled type="text" id="Closing_Broker"  value="{{ isset($deal->Closing_Broker) ? $deal->Closing_Broker : old('Closing_Broker') }}" name="Closing_Broker" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Closing broker split amount</label>
							<input class="form-control multi-text" readonly disabled type="text" id="split_amount" value="{{ isset($deal->split_amount) ? $deal->split_amount : old('split_amount') }}" name="split_amount" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label class="form-label">Third Broker</label>
							<input class="form-control multi-text" readonly disabled type="text" id="Third_Broker" value="{{ isset($deal->Third_Broker) ? $deal->Third_Broker : old('Third_Broker') }}" name="Third_Broker" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Third broker split amount</label>
							<input class="form-control multi-text" readonly disabled type="text" id="Third_broker_split_amount" value="{{ isset($deal->Third_broker_split_amount) ? $deal->Third_broker_split_amount : old('Third_broker_split_amount') }}"  name="Third_broker_split_amount" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label class="form-label">Second Broker</label>
							<input class="form-control multi-text" readonly disabled type="text" id="Second_Broker"  value="{{ isset($deal->Second_Broker) ? $deal->Second_Broker : old('Second_Broker') }}" name="Second_Broker" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Second broker split amount</label>
							<input class="form-control multi-text" readonly disabled type="text" id="Second_broker_split_amount" value="{{ isset($deal->Second_broker_split_amount) ? $deal->Second_broker_split_amount : old('Second_broker_split_amount') }}" name="Second_broker_split_amount" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Fourth Broker</label>
							<input class="form-control multi-text" readonly disabled type="text" id="Fourth_broker" value="{{ isset($deal->Fourth_broker) ? $deal->Fourth_broker : old('Fourth_broker') }}" name="Fourth_broker" placeholder="Anjana Mahna">
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Fourth broker split amount</label>
							<input class="form-control multi-text" readonly disabled type="text" id="Fourth_broker_split_amount" value="{{ isset($deal->Fourth_broker_split_amount) ? $deal->Fourth_broker_split_amount : old('Fourth_broker_split_amount') }}"  name="Fourth_broker_split_amount" placeholder="Anjana Mahna">
						</div>
					</div>
				{!! Form::close() !!}
				</div>
				
				<div class="box-white mt-8 p-0">
				{!! Form::open(array('class'=>'form-horizontal','name'=>'deals_edit_closing','id'=>'deals_edit_closing','role'=>'form','enctype' => 'multipart/form-data')) !!}
				<input type="hidden" name="id" value="{{(!empty($deal->id))? $deal->id : ''}}"/>
					<div class="row m-0 pb-13" style="border-bottom: 1px solid #F2F4F7">
					<div class="col-8 pl-16 pt-13">
						<p class="mb-0 fs-16 c-10 lh-24 fw-500">Closing Checklist</p>
					</div>
					<div class="col-4 pt-12 pr-12 text-end">
						<button type="button" class="btn-white pt-4 pb-4 pl-12 pr-12 edit_closing_btn"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 14.0002H14.75M11.375 1.62517C11.6734 1.3268 12.078 1.15918 12.5 1.15918C12.7089 1.15918 12.9158 1.20033 13.1088 1.28029C13.3019 1.36024 13.4773 1.47743 13.625 1.62517C13.7727 1.77291 13.8899 1.9483 13.9699 2.14132C14.0498 2.33435 14.091 2.54124 14.091 2.75017C14.091 2.9591 14.0498 3.16599 13.9699 3.35902C13.8899 3.55204 13.7727 3.72743 13.625 3.87517L4.25 13.2502L1.25 14.0002L2 11.0002L11.375 1.62517Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
							Edit</button>
							<div class="closing_save_btn_set hidden">
								<button id="user_closing_save" type="button" class="btn bg-green bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 ml-4 mr-4 c-ff pull-right">
									Save</button>
								<button id="user_closing_cancel" type="button" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 mr-4 c-1d bg-ff pull-right">
									Cancel</button>
							</div>
					</div>
					</div>
					
					<div class="row ml-0 mr-0 pl-12 pr-12 pt-16 pb-12">
						<div class="col-4 pl-4 pr-4">
							<label class="form-label">Deposit Date</label>
							<input class="form-control closing-text" readonly disabled type="text" id="deposit_date" value="{{ isset($deal->Deposit_Date) ? $deal->Deposit_Date : old('Deposit_Date') }}" name="Deposit_Date" placeholder="Anjana Mahna">

							<div class="form-check form-check-inline">
								<input class="form-check-input ml-0 closing-text" readonly disabled type="checkbox" id="purchase_agreement" name="closing_checklist[]" value="Purchase Agreement w/ Addendums">
								  <label class="form-check-label" for="Bank Liability Letter">
									<span class="fs-12 fw-500 c-34">Purchase Agreement w/ Addendums</span>
								  </label>
							</div>

							<div class="form-check form-check-inline">
								<input class="form-check-input ml-0 closing-text" readonly disabled type="checkbox" id="bank_liability" name="closing_checklist[]" value="Bank Liability Letter">
								  <label class="form-check-label" for="Bank Liability Letter">
									<span class="fs-12 fw-500 c-34">Bank Liability Letter</span>
								  </label>
							</div>
							<div class="form-check form-check-inline">
								<input class="form-check-input ml-0 closing-text" readonly disabled type="checkbox" id="mandate_verification" name="closing_checklist[]" value="Mandate Verification">
								  <label class="form-check-label" for="Mandate Verification">
									<span class="fs-12 fw-500 c-34">Mandate Verification</span>
								  </label>
							</div>
						</div>
						<div class="col-4 pl-4 pr-4">
							<label  class="form-label">Deposit Money Amount</label>
							<input class="form-control closing-text" readonly disabled type="text" id="deposit_money" value="{{ isset($deal->Money_Amount) ? $deal->Money_Amount : old('Money_Amount') }}" name="Money_Amount" placeholder="Anjana Mahna">
							
							<div class="form-check form-check-inline">
								<input class="form-check-input ml-0 closing-text" readonly disabled type="checkbox" id="mortgage_loan_approval" name="closing_checklist[]" value="Mortgage Loan Approval w/ Conditions">
								  <label class="form-check-label" for="Mortgage Loan Approval w/ Conditions">
									<span class="fs-12 fw-500 c-34">Mortgage Loan Approval w/ Conditions</span>
								  </label>
							</div>
							<div class="form-check form-check-inline">
								<input class="form-check-input ml-0 closing-text" readonly disabled type="checkbox" id="deposit_money" name="closing_checklist[]" value="Deposit Money">
								  <label class="form-check-label" for="Deposit Money">
									<span class="fs-12 fw-500 c-34">Deposit Money</span>
								  </label>
							</div>
						</div>
						<div class="col-4 pl-4 pr-4">
							<label class="form-label">Purchase Agreement Date</label>
							<input class="form-control closing-text" readonly disabled type="text" id="purchase_agreement" value="{{ isset($deal->Agreement_Date) ? $deal->Agreement_Date : old('Agreement_Date') }}" name="Agreement_Date" placeholder="Anjana Mahna">
							
							<div class="form-check form-check-inline">
								<input class="form-check-input ml-0 closing-text" readonly disabled type="checkbox" id="no_objection_certificate" name="closing_checklist[]" value="No Objection Certificate">
								  <label class="form-check-label" for="No Objection Certificate">
									<span class="fs-12 fw-500 c-34">No Objection Certificate</span>
								  </label>
							</div>
							<div class="form-check form-check-inline">
								<input class="form-check-input ml-0 closing-text" readonly disabled type="checkbox" name="closing_checklist[]" value="Signed OTP or Reservation Form">
								  <label class="form-check-label" for="Signed OTP or Reservation Form">
									<span class="fs-12 fw-500 c-34">Signed OTP or Reservation Form</span>
								  </label>
							</div>
						</div>
						<div class="col-4 pl-4 pr-4">
							<label class="form-label">Created By</label>
							<input class="form-control mb-2 closing-text" readonly disabled type="text" id="created_by" value="{{ isset($deal->Created_By) ? $deal->Created_By : old('Created_By') }}" name="Created_By" placeholder="Anjana Mahna">
							<p class="fs-11 c-66 lh-17 fw-400 mb-0">08/02/2022 • 13:32</p>
						</div>
					</div>
				{!! Form::close() !!}
				</div>
			</div>
			
			<div class="col-4 pr-0">
				<div class="box-white mt-8 pt-14 pb-14 pl-16 pr-16" style="height: 140px;">
					<p class="fs-16 fw-600 lh-24 c-1f mb-0">Related List Quick Links <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="16" height="16" rx="8" fill="#475467"/><path d="M8 11.4V8.2M8 5H8.008" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></p>
					<div class="row ml-0 mr-0 pt-10">
						<div class="col-6 pl-0 pr-0">
							<p class="mb-5"><a href="#" class="fs-13 c-008 fw-400"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="18" height="18" rx="2" fill="#EBE9FE"/><path d="M8.99967 9.00033C10.6105 9.00033 11.9163 7.69449 11.9163 6.08366C11.9163 4.47283 10.6105 3.16699 8.99967 3.16699C7.38884 3.16699 6.08301 4.47283 6.08301 6.08366C6.08301 7.69449 7.38884 9.00033 8.99967 9.00033Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M13.2058 11.1819L11.1408 13.2469C11.0591 13.3286 10.9833 13.4803 10.9658 13.5911L10.8549 14.3786C10.8141 14.6644 11.0124 14.8628 11.2983 14.8219L12.0858 14.7111C12.1966 14.6936 12.3541 14.6178 12.4299 14.5361L14.4949 12.4711C14.8508 12.1153 15.0199 11.7011 14.4949 11.1761C13.9758 10.6569 13.5616 10.8261 13.2058 11.1819Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.9082 11.4795C13.0832 12.1095 13.5732 12.5995 14.2032 12.7745" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.98926 14.8333C3.98926 12.5758 6.23511 10.75 9.00011 10.75C9.60677 10.75 10.1901 10.8375 10.7326 11.0008" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
								Actions Plans</a></p>
							<p class="mb-5"><a href="#" class="fs-13 c-008 fw-400"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="18" height="18" rx="2" fill="#FFEAD5"/><path d="M8.99967 9.00033C10.6105 9.00033 11.9163 7.69449 11.9163 6.08366C11.9163 4.47283 10.6105 3.16699 8.99967 3.16699C7.38884 3.16699 6.08301 4.47283 6.08301 6.08366C6.08301 7.69449 7.38884 9.00033 8.99967 9.00033Z" stroke="#EC4A0A" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M13.2058 11.1819L11.1408 13.2469C11.0591 13.3286 10.9833 13.4803 10.9658 13.5911L10.8549 14.3786C10.8141 14.6644 11.0124 14.8628 11.2983 14.8219L12.0858 14.7111C12.1966 14.6936 12.3541 14.6178 12.4299 14.5361L14.4949 12.4711C14.8508 12.1153 15.0199 11.7011 14.4949 11.1761C13.9758 10.6569 13.5616 10.8261 13.2058 11.1819Z" stroke="#EC4A0A" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.9082 11.4795C13.0832 12.1095 13.5732 12.5995 14.2032 12.7745" stroke="#EC4A0A" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.98926 14.8333C3.98926 12.5758 6.23511 10.75 9.00011 10.75C9.60677 10.75 10.1901 10.8375 10.7326 11.0008" stroke="#EC4A0A" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
								Files (0)</a></p>
							<p class="mb-0"><a href="#" class="fs-13 c-008 fw-400"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="18" height="18" rx="2" fill="#E0EAFF"/><path d="M8.99967 9.00033C10.6105 9.00033 11.9163 7.69449 11.9163 6.08366C11.9163 4.47283 10.6105 3.16699 8.99967 3.16699C7.38884 3.16699 6.08301 4.47283 6.08301 6.08366C6.08301 7.69449 7.38884 9.00033 8.99967 9.00033Z" stroke="#444CE7" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M13.2058 11.1819L11.1408 13.2469C11.0591 13.3286 10.9833 13.4803 10.9658 13.5911L10.8549 14.3786C10.8141 14.6644 11.0124 14.8628 11.2983 14.8219L12.0858 14.7111C12.1966 14.6936 12.3541 14.6178 12.4299 14.5361L14.4949 12.4711C14.8508 12.1153 15.0199 11.7011 14.4949 11.1761C13.9758 10.6569 13.5616 10.8261 13.2058 11.1819Z" stroke="#444CE7" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.9082 11.4795C13.0832 12.1095 13.5732 12.5995 14.2032 12.7745" stroke="#444CE7" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.98926 14.8333C3.98926 12.5758 6.23511 10.75 9.00011 10.75C9.60677 10.75 10.1901 10.8375 10.7326 11.0008" stroke="#444CE7" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
								Closing History (8)</a></p>
						</div>
						<div class="col-6 pl-0 pr-0">
							<p class="mb-5"><a href="#" class="fs-13 c-008 fw-400"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="18" height="18" rx="2" fill="#FFE4E8"/><path d="M8.99967 9.00033C10.6105 9.00033 11.9163 7.69449 11.9163 6.08366C11.9163 4.47283 10.6105 3.16699 8.99967 3.16699C7.38884 3.16699 6.08301 4.47283 6.08301 6.08366C6.08301 7.69449 7.38884 9.00033 8.99967 9.00033Z" stroke="#E31B54" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M13.2058 11.1819L11.1408 13.2469C11.0591 13.3286 10.9833 13.4803 10.9658 13.5911L10.8549 14.3786C10.8141 14.6644 11.0124 14.8628 11.2983 14.8219L12.0858 14.7111C12.1966 14.6936 12.3541 14.6178 12.4299 14.5361L14.4949 12.4711C14.8508 12.1153 15.0199 11.7011 14.4949 11.1761C13.9758 10.6569 13.5616 10.8261 13.2058 11.1819Z" stroke="#E31B54" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.9082 11.4795C13.0832 12.1095 13.5732 12.5995 14.2032 12.7745" stroke="#E31B54" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.98926 14.8333C3.98926 12.5758 6.23511 10.75 9.00011 10.75C9.60677 10.75 10.1901 10.8375 10.7326 11.0008" stroke="#E31B54" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
								Notes (1)</a></p>
							<p class="mb-5"><a href="#" class="fs-13 c-008 fw-400"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="18" height="18" rx="2" fill="#FCE7F6"/><path d="M8.99967 9.00033C10.6105 9.00033 11.9163 7.69449 11.9163 6.08366C11.9163 4.47283 10.6105 3.16699 8.99967 3.16699C7.38884 3.16699 6.08301 4.47283 6.08301 6.08366C6.08301 7.69449 7.38884 9.00033 8.99967 9.00033Z" stroke="#DD2590" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M13.2058 11.1819L11.1408 13.2469C11.0591 13.3286 10.9833 13.4803 10.9658 13.5911L10.8549 14.3786C10.8141 14.6644 11.0124 14.8628 11.2983 14.8219L12.0858 14.7111C12.1966 14.6936 12.3541 14.6178 12.4299 14.5361L14.4949 12.4711C14.8508 12.1153 15.0199 11.7011 14.4949 11.1761C13.9758 10.6569 13.5616 10.8261 13.2058 11.1819Z" stroke="#DD2590" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.9082 11.4795C13.0832 12.1095 13.5732 12.5995 14.2032 12.7745" stroke="#DD2590" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.98926 14.8333C3.98926 12.5758 6.23511 10.75 9.00011 10.75C9.60677 10.75 10.1901 10.8375 10.7326 11.0008" stroke="#DD2590" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
								Contact Roles (0)</a></p>
							<p class="mb-0"><a href="#" class="fs-13 c-008 fw-400"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="18" height="18" rx="2" fill="#E0F2FE"/><path d="M8.99967 9.00033C10.6105 9.00033 11.9163 7.69449 11.9163 6.08366C11.9163 4.47283 10.6105 3.16699 8.99967 3.16699C7.38884 3.16699 6.08301 4.47283 6.08301 6.08366C6.08301 7.69449 7.38884 9.00033 8.99967 9.00033Z" stroke="#0086C9" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M13.2058 11.1819L11.1408 13.2469C11.0591 13.3286 10.9833 13.4803 10.9658 13.5911L10.8549 14.3786C10.8141 14.6644 11.0124 14.8628 11.2983 14.8219L12.0858 14.7111C12.1966 14.6936 12.3541 14.6178 12.4299 14.5361L14.4949 12.4711C14.8508 12.1153 15.0199 11.7011 14.4949 11.1761C13.9758 10.6569 13.5616 10.8261 13.2058 11.1819Z" stroke="#0086C9" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.9082 11.4795C13.0832 12.1095 13.5732 12.5995 14.2032 12.7745" stroke="#0086C9" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.98926 14.8333C3.98926 12.5758 6.23511 10.75 9.00011 10.75C9.60677 10.75 10.1901 10.8375 10.7326 11.0008" stroke="#0086C9" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
								Approval History (4)</a></p>
						</div>
					</div>
				</div>
			</div>
		</div>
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


	
	
	// Buyer save and cancel
	$('.edit_buyer_btn').on('click', function(){
		$('.buyer_save_btn_set').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('input.buyer-text').attr('readonly', false);
		$('input.buyer-text').prop("disabled", false);
	});
	$('#user_buyer_save').on('click', function(){
		var form_data = $('#deals_edit_buyer').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_buyer',
			type: "POST",
			data:  form_data,
			success: function(data){
				setTimeout(function() {
					$('.buyer_save_btn_set').addClass('hidden');
					$('.edit_buyer_btn').removeClass('hidden');
					$('input.buyer-text').attr('readonly', true);
					$('input.buyer-text').prop("disabled", true);
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#user_buyer_cancel').on('click', function(){
		$('.buyer_save_btn_set').addClass('hidden');
		$('.edit_buyer_btn').removeClass('hidden');
		$('input.buyer-text').attr('readonly', true);
		$('input.buyer-text').prop("disabled", true);
	});
	
	// Seller save and cancel
	$('.edit_seller_btn').on('click', function(){
		$('.seller_save_btn_set').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('input.seller-text').attr('readonly', false);
		$('input.seller-text').prop("disabled", false);
	});
	$('#user_seller_save').on('click', function(){
		var form_data = $('#deals_edit_seller').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_seller',
			type: "POST",
			data:  form_data,
			success: function(data){
				setTimeout(function() {
					$('.seller_save_btn_set').addClass('hidden');
					$('.edit_seller_btn').removeClass('hidden');
					$('input.seller-text').attr('readonly', true);
					$('input.seller-text').prop("disabled", true);
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#user_seller_cancel').on('click', function(){
		$('.seller_save_btn_set').addClass('hidden');
		$('.edit_seller_btn').removeClass('hidden');
		$('input.seller-text').attr('readonly', true);
		$('input.seller-text').prop("disabled", true);
	});
	
	// Admin Zone save and cancel
	$('.edit_admin_btn').on('click', function(){
		$('.admin_save_btn_set').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('input.admin-text').attr('readonly', false);
		$('input.admin-text').prop("disabled", false);
	});
	$('#user_admin_save').on('click', function(){
		var form_data = $('#deals_edit_admin_zone').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_admin_zone',
			type: "POST",
			data:  form_data,
			success: function(data){
				setTimeout(function() {
					$('.admin_save_btn_set').addClass('hidden');
					$('.edit_admin_btn').removeClass('hidden');
					$('input.admin-text').attr('readonly', true);
					$('input.admin-text').prop("disabled", true);
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#user_admin_cancel').on('click', function(){
		$('.admin_save_btn_set').addClass('hidden');
		$('.edit_admin_btn').removeClass('hidden');
		$('input.admin-text').attr('readonly', true);
		$('input.admin-text').prop("disabled", true);
	});
	
	// AML save and cancel
	$('.edit_aml_btn').on('click', function(){
		$('.aml_save_btn_set').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('input.aml-text').attr('readonly', false);
		$('input.aml-text').prop("disabled", false);
	});
	$('#user_aml_save').on('click', function(){
		var form_data = $('#deals_edit_aml').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_aml',
			type: "POST",
			data:  form_data,
			success: function(data){
				setTimeout(function() {
					$('.aml_save_btn_set').addClass('hidden');
					$('.edit_aml_btn').removeClass('hidden');
					$('input.aml-text').attr('readonly', true);
					$('input.aml-text').prop("disabled", true);
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#user_aml_cancel').on('click', function(){
		$('.aml_save_btn_set').addClass('hidden');
		$('.edit_aml_btn').removeClass('hidden');
		$('input.aml-text').attr('readonly', true);
		$('input.aml-text').prop("disabled", true);
	});
	
	// Transfer save and cancel
	$('.edit_transfer_btn').on('click', function(){
		$('.transfer_save_btn_set').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('input.transfer-text').attr('readonly', false);
		$('input.transfer-text').prop("disabled", false);
	});
	$('#user_transfer_save').on('click', function(){
		var form_data = $('#deals_edit_transfer').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_transfer',
			type: "POST",
			data:  form_data,
			success: function(data){
				setTimeout(function() {
					$('.transfer_save_btn_set').addClass('hidden');
					$('.edit_transfer_btn').removeClass('hidden');
					$('input.transfer-text').attr('readonly', true);
					$('input.transfer-text').prop("disabled", true);
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#user_transfer_cancel').on('click', function(){
		$('.transfer_save_btn_set').addClass('hidden');
		$('.edit_transfer_btn').removeClass('hidden');
		$('input.transfer-text').attr('readonly', true);
		$('input.transfer-text').prop("disabled", true);
	});
		// Commission save and cancel
	$('.edit_commission_btn').on('click', function(){
		$('.commission_save_btn_set').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('input.commission-text').attr('readonly', false);
		$('input.commission-text').prop("disabled", false);
	});
	$('#user_commission_save').on('click', function(){
		var form_data = $('#deals_edit_commission').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_commission',
			type: "POST",
			data:  form_data,
			success: function(data){
				setTimeout(function() {
					$('.commission_save_btn_set').addClass('hidden');
					$('.edit_commission_btn').removeClass('hidden');
					$('input.commission-text').attr('readonly', true);
					$('input.commission-text').prop("disabled", true);
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#user_commission_cancel').on('click', function(){
		$('.commission_save_btn_set').addClass('hidden');
		$('.edit_commission_btn').removeClass('hidden');
		$('input.commission-text').attr('readonly', true);
		$('input.commission-text').prop("disabled", true);
	});
	
	// Multi save and cancel
	$('.edit_multi_btn').on('click', function(){
		$('.multi_save_btn_set').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('input.multi-text').attr('readonly', false);
		$('input.multi-text').prop("disabled", false);
	});
	$('#user_multi_save').on('click', function(){
		var form_data = $('#deals_edit_multi').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_multi',
			type: "POST",
			data:  form_data,
			success: function(data){
				setTimeout(function() {
					$('.multi_save_btn_set').addClass('hidden');
					$('.edit_multi_btn').removeClass('hidden');
					$('input.multi-text').attr('readonly', true);
					$('input.multi-text').prop("disabled", true);
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#user_multi_cancel').on('click', function(){
		$('.multi_save_btn_set').addClass('hidden');
		$('.edit_multi_btn').removeClass('hidden');
		$('input.multi-text').attr('readonly', true);
		$('input.multi-text').prop("disabled", true);
	});
	
	// Closing save and cancel
	$('.edit_closing_btn').on('click', function(){
		$('.closing_save_btn_set').removeClass('hidden');
		$(this).addClass('hidden');
		
		$('input.closing-text').attr('readonly', false);
		$('input.closing-text').prop("disabled", false);
	});
	$('#user_closing_save').on('click', function(){
		var form_data = $('#deals_edit_closing').serialize();
		$.ajax({
			url:'{{ url('/')}}/admin/update_closing',
			type: "POST",
			data:  form_data,
			success: function(data){
				setTimeout(function() {
					$('.closing_save_btn_set').addClass('hidden');
					$('.edit_closing_btn').removeClass('hidden');
					$('input.closing-text').attr('readonly', true);
					$('input.closing-text').prop("disabled", true);
				  }, 5000);
			},error: function(e){
				console.log(e);
			}
		});
	});
	$('#user_closing_cancel').on('click', function(){
		$('.closing_save_btn_set').addClass('hidden');
		$('.edit_closing_btn').removeClass('hidden');
		$('input.closing-text').attr('readonly', true);
		$('input.closing-text').prop("disabled", true);
	});
	});
</script>
@endsection