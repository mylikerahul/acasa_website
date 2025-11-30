@extends("admin.admin_app")
@section("content")
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.more_phone .intl-tel-input{width: 90%;}
.more_phone .text{width:93% !important;}
.btn-blue-1{border-radius: 4px; background: #2E90FA; padding: 8px 14px;font-weight: 600; border: 1px solid #2e90fa; color: #FFFFFF; font-size: 14px; line-height: 18px;}
.btn-green{padding: 7px 14px;}
.white-btn{color: #1D2939; font-weight: 600; padding: 7px 14px; background: #FFFFFF; border: 1px solid #D0D5DD; border-radius: 8px; font-size: 14px; line-height: 20px;}
.btn-light{border-radius: 8px !important; padding: 5px 14px !important;}
.pl-5{padding-left: 5px;}
.f-right{float: right;}
.pr-15{padding-right: 15px !important;}
.pr-20{padding-right: 20px !important;}
.btn-red{background: #FFFAEB; padding: 2px 8px; font-weight: 400; color: #B54708; font-size: 12px; line-height: 18px;border-radius: 16px;}
.btn-orange{background: #FFFAEB; padding: 2px 8px; font-weight: 400; color: #B54708; font-size: 12px; line-height: 18px;border-radius: 16px;}
.box-green{background: #ECFDF3; padding: 2px 8px; font-weight: 400; color: #027A48; font-size: 12px; line-height: 18px; border-radius: 16px;}
.form-check-input{width: 16px; height: 16px;}
.bg-none{background: none;}
.form-select{background-image: none;}
.mt-16{margin-top: 16px !important;}
.search-img{position: absolute; top: 6px; left: 9px; z-index: 1; width: 18px;}
input[type="file"] {
    display: none;
}

.custom-file-upload { border: 1px solid #ccc; display: inline-block; cursor: pointer;}
.select2-container .select2-search--inline .select2-search__field{font-size: 11px;}
.select2-search{position: relative;line-height: 22px;}
.select2-container .select2-selection--multiple .select2-selection__rendered{margin-left: 30px;}
.select2-container--default .select2-selection--multiple{height: 32px; border-radius: 8px; border: 1px solid #D0D5DD; box-shadow: 0px 4px 8px -2px rgba(16, 24, 40, 0.1), 0px 2px 4px -2px rgba(16, 24, 40, 0.06);}
</style>
</div>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<div class="pl-24 pr-24 pt-18 pb-18" style="background: #F9FAFB;">
	<form method="get" id="filter_form" enctype="multipart/form-data">
		<div class="row m-0">
			<div class="col-sm-5 p-0">
				<div class="pr-10 pull-left block">
					<!--<a href="{{url('/')}}/admin/contact/add" class="btn btn-medium bg-green block"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;New contact</a>-->
					@if(iupcheck('add_new', 'deals') == 1)
					<button type="button" class="btn-green fs-14 block" data-toggle="modal" data-target="#add_new_contact"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.99996 1.16699V12.8337M1.16663 7.00033H12.8333" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
					&nbsp;New Closing</button>
					@endif
					
				</div>
				<div class="btn-group block pull-left">
					<label for="file-upload" class="custom-file-upload white-btn">Import</label>
					<input id="file-upload" type="file">
				</div>
			</div>
			<div class="col-sm-7 pr-0">
				<div class="pull-right relative">
				<form method="get" enctype="multipart/form-data">
					<span class="search-icon"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.5 16.5L12.875 12.875M14.8333 8.16667C14.8333 11.8486 11.8486 14.8333 8.16667 14.8333C4.48477 14.8333 1.5 11.8486 1.5 8.16667C1.5 4.48477 4.48477 1.5 8.16667 1.5C11.8486 1.5 14.8333 4.48477 14.8333 8.16667Z" stroke="#98A2B3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
					<input type="text" value="{{(!empty($_GET['keyword']))? $_GET['keyword'] : ''}}" name="keyword" 
					placeholder="Search Contact" class="search_input" />
				</form>
					<div class="btn-group">
						<button type="button" class="btn-light dropdown-toggle shortby_dropdown" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
							<span class="svg-icon">
								<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M5 10H15M2.5 5H17.5M7.5 15H12.5" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
								Sort by
							</span>
						</button>
						<ul class="dropdown-menu dropdown-menu-end dropdown-menu-lg-start bor-8" style="min-width: 296px; border: 1px solid #D0D5DD; padding: 16px; margin-top: 4px;margin-left: -280px;">
					{!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!}
                    {{ csrf_field() }}
					<div class="col-sm-12 p-0 text-left">
                           <?php $cols = \App\Models\Column_action::where('module_name', 'deals')->get(); ?>
                            @foreach($cols as $col)
                            <div class="col-sm-6 pl-0 pr-10">
                                <div class="form-check">
                                  <input class="form-check-input assign_to_col" type="checkbox" {{($col->status == 1)? 'checked' :''}} name="cols[{{$col->id}}]" value="{{($col->status == 1)? 'yes' :'no'}}" />
                                  <label class="form-check-label">
                                    <?php echo ucwords(str_replace('_', ' ', $col->lable)); ?>
                                  </label>
                                </div>
                            </div> 
                            @endforeach
                    </div>
							<button type="submit" name="show_hide_column" style="float: right;" class="btn btn-primary"> Save </button>
					
					{!! Form::close() !!}
					</ul>
					</div>
				</div>
			</div>
		</div>
		<div class="pt-10 list-inline fs-13 c-1d pl-5">
			<span class="list-inline-item">Show</span>
			<div class="btn-group list-inline-item">
				<button type="button" class="btn-light" style="padding: 3px 6px !important" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
						<span class="svg-icon fs-13 c-1d">{{(!empty($_GET['p']))? $_GET['p'] : '10'}}
							<svg width="14" height="15" style="margin-left: 5px;" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path fill-rule="evenodd" clip-rule="evenodd" d="M12.8288 5.57506L7.3096 11.1481C7.14806 11.3097 6.87883 11.3097 6.71729 11.1481L1.19806 5.57506C1.03652 5.41352 1.03652 5.14429 1.19806 4.98275L1.79037 4.39044C1.9519 4.2289 2.22114 4.2289 2.38267 4.39044L6.71729 8.7789C6.87883 8.94044 7.14806 8.94044 7.3096 8.7789L11.6442 4.41736C11.8057 4.25583 12.075 4.25583 12.2365 4.41736L12.8288 5.00967C12.9634 5.17121 12.9634 5.41352 12.8288 5.57506Z" fill="#667085"/>
							</svg>
						</span>
				</button>
				<ul class="dropdown-menu show_entry">
					<li class="dropdown-item fs-13 c-1d" for="100"><input type="radio"  name="p" value="100" id="100"><label class="pl-8" for="100">100</label></li>
					<li class="dropdown-item fs-13 c-1d" for="200"><input type="radio"  name="p" value="200" id="200"><label class="pl-8" for="200">200</label></li>
					<li class="dropdown-item fs-13 c-1d" for="500"><input type="radio"  name="p" value="500" id="500"><label class="pl-8" for="500">500</label></li>
					<li class="dropdown-item fs-13 c-1d" for="1000"><input type="radio"  name="p" value="1000" id="1000"><label class="pl-8" for="1000">1000</label></li>
				</ul>
			</div>
			<span class="list-inline-item">entries</span>
		</div>
	</form>
	
	<div class="row pt-8 m-0">
	   <table class="table table-striped table-hover dt-responsive table_custome" cellspacing="0" width="100%">
			<thead>
				<tr>
					<th><input type="checkbox" name="checkall" class="form-check-input" /></th>
        	        @if(col('141') == 1)
					<th><span class="">Closing_IDs</span> <span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.00004 1.33325V10.6666M6.00004 10.6666L10.6667 5.99992M6.00004 10.6666L1.33337 5.99992" stroke="#667085" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/></svg></span></th>
					@endif
        	        @if(col('142') == 1)
					<th>Listing <span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.00004 1.33325V10.6666M6.00004 10.6666L10.6667 5.99992M6.00004 10.6666L1.33337 5.99992" stroke="#667085" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/></svg></span></th> 
					@endif
        	        @if(col('143') == 1)
					<th>Buyers <span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.00004 1.33325V10.6666M6.00004 10.6666L10.6667 5.99992M6.00004 10.6666L1.33337 5.99992" stroke="#667085" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/></svg></span></th> 
					@endif
        	        @if(col('144') == 1)
					<th>Sellers <span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.00004 1.33325V10.6666M6.00004 10.6666L10.6667 5.99992M6.00004 10.6666L1.33337 5.99992" stroke="#667085" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/></svg></span></th> 
					@endif
        	        @if(col('145') == 1)
					<th>Sales_Price <span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.00004 1.33325V10.6666M6.00004 10.6666L10.6667 5.99992M6.00004 10.6666L1.33337 5.99992" stroke="#667085" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/></svg></span></th>
					@endif
        	        @if(col('146') == 1)
					<th>Target_Closing</th>
					@endif
        	        @if(col('147') == 1)
					<th>Closing</th>
					@endif
        	        @if(col('148') == 1)
					<th>Closing_Status</th>						
					@endif
        	        @if(col('149') == 1)
					<th>unknown</th>						
					@endif
        	        @if(col('150') == 1)
					<th>Actions</th>	
					@endif
				</tr>
			</thead>
			<tbody>				
			 @foreach($deals as $i => $deal) 
				<tr>
					<td class=""><input type="checkbox" name="checkall" class="form-check-input" /></td>
					 @if(col('141') == 1)
					<td class="">
					
							{{ $deal->Closing_IDs}} </td>
					@endif 
        	        @if(col('142') == 1)
					<td class="">
						{{ $deal->Listing}}
						
					</td>					
					@endif
        	        @if(col('143') == 1)
					<td  class=""> {{ $deal->Buyers}}</td>                    
					@endif
        	        @if(col('144') == 1)
					<td  class=""> {{ $deal->Sellers}}</td>                    
					@endif 
					
        	        @if(col('145') == 1)
					<td  class=""> {{ $deal->Sales_Price}}</td>                    
					@endif	
				
        	        @if(col('146') == 1)
					<td  class=""> {{ $deal->Target_Closing}}</td>                    
					@endif
					
        	        @if(col('147') == 1)
					<td  class=""> {{ $deal->Closing}}</td>                    
					@endif
					
        	        @if(col('148') == 1)
					<td><span class="btn-orange">{{$deal->Closing_Status}}</span></td>	
					@endif
        	        @if(col('149') == 1)
					<td  class=""> {{ $deal->unknown}}</td>    
					@endif
        	        @if(col('150') == 1)
					<td valign="center" class="pr-15">
					@if(iupcheck('remove', 'deals') == 1)
						@if(has_permission('testimonial_delete'))
							<a href="{{ url('admin/deals/delete/'.Crypt::encryptString($deal->id)) }}" class="bg-none p-0 delete_item"><span class="text-start pr-20">
								<svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.49988 4.99984H3.16654M3.16654 4.99984H16.4999M3.16654 4.99984V16.6665C3.16654 17.1085 3.34214 17.5325 3.6547 17.845C3.96726 18.1576 4.39118 18.3332 4.83321 18.3332H13.1665C13.6086 18.3332 14.0325 18.1576 14.3451 17.845C14.6576 17.5325 14.8332 17.1085 14.8332 16.6665V4.99984H3.16654ZM5.66654 4.99984V3.33317C5.66654 2.89114 5.84214 2.46722 6.1547 2.15466C6.46726 1.8421 6.89118 1.6665 7.33321 1.6665H10.6665C11.1086 1.6665 11.5325 1.8421 11.8451 2.15466C12.1576 2.46722 12.3332 2.89114 12.3332 3.33317V4.99984M7.33321 9.1665V14.1665M10.6665 9.1665V14.1665" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>	</svg>
							</span></a>
						@endif
					@endif
					@if(iupcheck('update', 'deals') == 1)
						@if(has_permission('content_update'))
							<span class="text-end f-right"><a href="{{ url('admin/deals/edit/'.Crypt::encryptString($deal->id)) }}" class="link"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 13.9999H14.75M11.375 1.62493C11.6734 1.32656 12.078 1.15894 12.5 1.15894C12.7089 1.15894 12.9158 1.20009 13.1088 1.28004C13.3019 1.36 13.4773 1.47719 13.625 1.62493C13.7727 1.77266 13.8899 1.94805 13.9699 2.14108C14.0498 2.33411 14.091 2.54099 14.091 2.74993C14.091 2.95886 14.0498 3.16574 13.9699 3.35877C13.8899 3.5518 13.7727 3.72719 13.625 3.87493L4.25 13.2499L1.25 13.9999L2 10.9999L11.375 1.62493Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></span>
                        @endif
                    @endif
					</td>	
					@endif
				</tr>	
				 @endforeach 
			</tbody>
			<tfoot>
				<tr style="border: 0px solid transparent;">
					
					<td colspan="3"> No. of  properties : {{$alldeals}}</td>
					<td colspan="8" class="text-right">
						@include('admin.pagination', ['paginator' => $deals])
						 
					</td>
				</tr>
			</tfoot>
		</table>  
	</div>
</div>

<!-- Modal -->
<div class="modal fade" id="add_new_contact" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog mw-736">
    <div class="modal-content">
      <div class="modal-header pt-14 pb-14 pl-16 pr-16">
        <h5 class="modal-title fs-14 lh-24 c-10" id="exampleModalLabel">New Closing</h5>
		<svg data-dismiss="modal" aria-label="Close" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M14 8L8 14M8 8L14 14M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
		</svg>
      </div>
	  <div class="modal-body p-20 pt-0">
		<!-- step 1-->
        <div class="btn_hover m-0 g-0" id="step1">
			<div class="row pt-16 m-0 g-0">
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
			</div>
			
			<div class="row pt-8 pb-16 m-0 g-0">
				<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold">Step1:</span> Select Type of Transaction</div>
			</div>
			<div class="row text-center pt-0 pb-0 p-20">
				<div class="col-4 pr-8 pl-0">
					<div class="w-100 btn_outline p12_20" id="sales">
						<div class="lh-20 fs-16 fw-400 c-34">Sales</div>
						<div class="lh-18 fs-12 fw-400 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</div>
					</div>
				</div>
				<div class="col-4 pl-8 pr-0">
					<div class="w-100 btn_outline p12_20" id="rental">
						<div class="lh-20 fs-16 fw-400 c-34">Rental</div>
						<div class="lh-18 fs-12 fw-400 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</div>
					</div>
				</div>
				<div class="col-4 pl-8 pr-0">
					<div class="w-100 btn_outline p12_20" id="others">
						<div class="lh-20 fs-16 fw-400 c-34">Others</div>
						<div class="lh-18 fs-12 fw-400 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</div>
					</div>
				</div>
			</div>
		</div>
		<!-- step 2-->
        <div class="hidden pt-20" id="step2">
			<a  href="javascript:void(0)"  id="back" class="link p-0 previous_step"><svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11L1.5 6L6.5 1" stroke="#344054" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="fw-500 fs-14 lh-20 c-34 pl-11">Back</span></a>
			<div class="row pt-16 m-0 g-0">
				<div class="col-1" style="width: 10%;"><div class="bg-15 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
			</div>
			<div class="row pt-8 m-0 g-0">
				<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold">Step2:</span> Select Type of Transaction</div>
			</div>
			<div class="row text-center btn_hover m-0 g-0 pt-16">
				<div class="col-6 pr-8 pl-0">
					<div class="w-100 btn_outline p12_20" id="resale">
						<div class="lh-20 fs-16 fw-400 c-34">Resale</div>
						<div class="lh-18 fs-12 fw-400 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</div>
						<input type="hidden" id="represent" value="">
					</div>
				</div>
				<div class="col-6 pl-8 pr-0">
					<div class="w-100 btn_outline p12_20" id="off_plan">
						<div class="lh-20 fs-16 fw-400 c-34">Off Plan</div>
						<div class="lh-18 fs-12 fw-400 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</div>
						<input type="hidden" id="agency" value="">
					</div>
				</div>
			</div>
		</div>
		<!-- step 3-->
        <div class="btn_hover hidden pt-20" id="step3">
			<a  href="javascript:void(0)" id="back" class="link p-0 previous_step"><svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11L1.5 6L6.5 1" stroke="#344054" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="fw-500 fs-14 lh-20 c-34 pl-11">Back</span></a>
			<div class="row pt-16 m-0 g-0">
				<div class="col-1" style="width: 10%;"><div class="bg-15 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-15 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-3 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
			</div>
			<div class="row pt-8 m-0 g-0">
				<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold">Step3:</span> Select your Role</div>
			</div>
			<div class="row text-center btn_hover m-0 g-0 pt-16">
				<div class="col-4 pr-8 pl-0">
					<div class="w-100 btn_outline p12_20" id="buyer">
						<div class="lh-20 fs-16 fw-400 c-34">Buyer</div>
						<div class="lh-18 fs-12 fw-400 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</div>
					</div>
				</div>
				<div class="col-4 pl-8 pr-0">
					<div class="w-100 btn_outline p12_20" id="seller">
						<div class="lh-20 fs-16 fw-400 c-34">Seller</div>
						<div class="lh-18 fs-12 fw-400 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</div>
					</div>
				</div>
				<div class="col-4 pl-8 pr-0">
					<div class="w-100 btn_outline p12_20" id="both">
						<div class="lh-20 fs-16 fw-400 c-34">Both</div>
						<div class="lh-18 fs-12 fw-400 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</div>
					</div>
				</div>
			</div>
		</div>
		<!-- step 4-->
		 <div class="hidden pt-20" id="step4">
			<a  href="javascript:void(0)"  id="back" class="link p-0 previous_step"><svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11L1.5 6L6.5 1" stroke="#344054" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="fw-500 fs-14 lh-20 c-34 pl-11">Back</span></a>
			<div class="row pt-16 m-0 g-0">
				<div class="col-1" style="width: 10%;"><div class="bg-15 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-15 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-15 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
			</div>
			<div class="row pt-8 pb-16 m-0 g-0">
				<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold">Step4:</span> Fill Buyer’s Information</div>
			</div>
			<div class="row border-box m-0 g-0 pb-10">
				<div class="row m-0 g-0 bb-1">
					<div class="col-8 p-0">
						<h2 class="pl-16 pt-15 bb-0" id="agent_detail">Buyer’s Information</h2>
					</div>
					<div class="col-4 pt-12 pb-12 pr-12 text-end">
						<span class="fs-14 fw-400 c-1d pr-10">Number Of Buyers</span>
						<select id="number_of_buyers" name="number_of_buyers" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 c-1d bg-ff pull-right">
							<option value="1" id="first">1</option>
							<option value="2" id="second">2</option>
							<option value="3" id="third">3</option>
							<option value="4" id="four">4</option>
						</select>
					</div>
				</div>
				
				<form id="add_more_agent" method="post">
				{{ csrf_field() }}
				<div class="agent_item pt-16 pl-16 pr-16 m-0" id="agent_item_first">
					<div class="fs-14 lh-20 fw-500 c-10 pb-12">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect width="24" height="24" rx="5" fill="#EBE9FE"/>
							<path d="M11.9998 12C13.8408 12 15.3332 10.5077 15.3332 8.66671C15.3332 6.82576 13.8408 5.33337 11.9998 5.33337C10.1589 5.33337 8.6665 6.82576 8.6665 8.66671C8.6665 10.5077 10.1589 12 11.9998 12Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M16.8065 14.4933L14.4465 16.8534C14.3532 16.9467 14.2665 17.12 14.2465 17.2467L14.1199 18.1467C14.0732 18.4733 14.2999 18.7 14.6265 18.6533L15.5265 18.5267C15.6532 18.5067 15.8332 18.42 15.9199 18.3267L18.2799 15.9667C18.6865 15.56 18.8799 15.0867 18.2799 14.4867C17.6865 13.8933 17.2132 14.0867 16.8065 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M16.4668 14.8334C16.6668 15.5534 17.2268 16.1134 17.9468 16.3134" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>&nbsp; Buyer 1
					</div>
					<div class="row bb-1 pb-12 m-0 g-0 relative" style="position: relative;">
						<select name="search_buyer[]" multiple class="bor-8 form-control" id="search_buyer" placeholder="Search Name, Mobile or Email" style="padding-left: 30px; box-shadow: 0px 4px 8px -2px rgba(16, 24, 40, 0.1), 0px 2px 4px -2px rgba(16, 24, 40, 0.06);">
						</select>
						<img class="search-img" src="https://www.acasa.ae/public/assets/charm_search.png">
					</div>
				</div>
				<div id="more_agent"></div>
				
				<input type="hidden" id="add_agent_btn_click_count" value="1" />
				<input type="hidden" name="contact_id" id="contact_id" value="" />
				</form>
				<form id="add_more_agent" method="post">
				{{ csrf_field() }}
				<div class="agent_item pt-16 pl-16 pr-16 m-0" id="agent_item_second">
					<div class="fs-14 lh-20 fw-500 c-10 pb-12">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect width="24" height="24" rx="5" fill="#EBE9FE"/>
							<path d="M11.9998 12C13.8408 12 15.3332 10.5077 15.3332 8.66671C15.3332 6.82576 13.8408 5.33337 11.9998 5.33337C10.1589 5.33337 8.6665 6.82576 8.6665 8.66671C8.6665 10.5077 10.1589 12 11.9998 12Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M16.8065 14.4933L14.4465 16.8534C14.3532 16.9467 14.2665 17.12 14.2465 17.2467L14.1199 18.1467C14.0732 18.4733 14.2999 18.7 14.6265 18.6533L15.5265 18.5267C15.6532 18.5067 15.8332 18.42 15.9199 18.3267L18.2799 15.9667C18.6865 15.56 18.8799 15.0867 18.2799 14.4867C17.6865 13.8933 17.2132 14.0867 16.8065 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M16.4668 14.8334C16.6668 15.5534 17.2268 16.1134 17.9468 16.3134" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>&nbsp; Buyer 2
					</div>
					
					<div class="row bb-1 pb-12 m-0 g-0 relative" style="position: relative;">
						<select name="search_buyer2[]" multiple class="bor-8 form-control" id="search_buyer2" placeholder="Search Name, Mobile or Email" style="padding-left: 30px; box-shadow: 0px 4px 8px -2px rgba(16, 24, 40, 0.1), 0px 2px 4px -2px rgba(16, 24, 40, 0.06);">
						</select>
						<img class="search-img" src="https://www.acasa.ae/public/assets/charm_search.png">
					</div>
				</div>
				<div id="more_agent"></div>
				
				<input type="hidden" id="add_agent_btn_click_count" value="1" />
				<input type="hidden" name="contact_id" id="contact_id" value="" />
				</form>
			
			</div>
		</div>
		
		<!-- step 5-->
		 <div class="hidden pt-20" id="step5">
			<a  href="javascript:void(0)" id="back" class="link p-0 previous_step"><svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11L1.5 6L6.5 1" stroke="#344054" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="fw-500 fs-14 lh-20 c-34 pl-11">Back</span></a>
			<div class="row pt-16 m-0 g-0">
				<div class="col-1" style="width: 10%;"><div class="bg-15 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-15 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-15 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-15 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col-1 pl-4" style="width: 10%;"><div class="bg-e4 br-100 h-8 w-100"></div></div>
			</div>
			<div class="row pt-8 pb-16 m-0 g-0">
				<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold">Step5:</span> Fill AML form</div>
			</div>
			<div class="row border-box m-0 g-0 pb-10">
				<div class="row m-0 g-0 bb-1">
					<div class="col-8 p-0">
						<h2 class="pl-16 pt-15 bb-0 pb-12" id="agent_detail">AML</h2>
					</div>
					<!--<div class="col-4 pt-12 pb-12 pr-12 ">
						<button id="add_agent_box" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 c-1d bg-ff pull-right">
							<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 0.75V11.25M0.75 6H11.25" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>&nbsp;
							Add Agent
						</button>
					</div>-->
				</div>
				
				
				<form id="add_deals_detail" method="post">
				{{ csrf_field() }}
				<div class="deals_item pt-16 pl-16 pr-16 m-0">
			
					<!--<div class="fs-14 lh-20 fw-500 c-10 pb-12">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<rect width="24" height="24" rx="5" fill="#EBE9FE"/>
							<path d="M11.9998 12C13.8408 12 15.3332 10.5077 15.3332 8.66671C15.3332 6.82576 13.8408 5.33337 11.9998 5.33337C10.1589 5.33337 8.6665 6.82576 8.6665 8.66671C8.6665 10.5077 10.1589 12 11.9998 12Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M16.8065 14.4933L14.4465 16.8534C14.3532 16.9467 14.2665 17.12 14.2465 17.2467L14.1199 18.1467C14.0732 18.4733 14.2999 18.7 14.6265 18.6533L15.5265 18.5267C15.6532 18.5067 15.8332 18.42 15.9199 18.3267L18.2799 15.9667C18.6865 15.56 18.8799 15.0867 18.2799 14.4867C17.6865 13.8933 17.2132 14.0867 16.8065 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M16.4668 14.8334C16.6668 15.5534 17.2268 16.1134 17.9468 16.3134" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
							<path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>&nbsp; Agent 1
					</div>-->
					<div class="row bb-1 pb-9 m-0 g-0">
						<div class="col-6 pr-8">
							<?php 
								echo input_text('Closing_IDs','Closing_IDs','Anjana Mahna','', '', 'required'); 
								echo input_text('Listing','Listing','Hannes Waner','','', 'required');
								echo input_text('Buyers','Buyers','Hannes Waner','','', 'required');
								echo input_text('Sellers','Sellers','Hannes Waner','','', 'required');
								echo input_text('Sales_Price','Sales_Price','Hannes Waner','','', 'required');
							?>
						</div>
						<div class="col-6">
							<?php 
								echo input_text('Target_Closing','Target_Closing','','', '', 'required'); 
								echo input_text('Closing','Closing','Anjana Mahna','','','required');
								echo input_text('Closing_Status','Closing_Status','Hannes Waner','','','required');
								echo input_text('Contact Details Verified','Contact_Details_Verified','Hannes Waner','','','required');
								echo input_text('unknown','unknown','Hannes Waner','','','required');
							?>
						</div>
					</div>
				</div>
				<div id="more_agent"></div>
				
				<input type="hidden" id="add_client_btn_click_count" value="1" />
					<input type="hidden" name="cuid" value="" />
					<input type="hidden" name="contact_id" id="contact_id" value="" />
				
				</form>
			</div>
		</div>
		
		<!-- step 6-->
        <div class="hidden p-20" id="step6">
			<div class="row pt-8 m-0 g-0">
			<div class="col-12 p-20">
				<h2 class="p-20">Thank you for adding new Agent.</h2>
				<p class="p-20">After submitting we will auto redirect to this Deals preview page..</p>
			</div>
			</div>
		</div>
		
		<!-- End Step -->
      </div>
      <div class="modal-footer pt-12 pb-12 pl-16 pr-16">
			<input type="hidden" id="f_step" value="" />
			<input type="hidden" id="f1_step" value="" />
			<input type="hidden" id="current_click" value="" />
			<input type="hidden" id="current_step" value="1" />
			<input type="hidden" id="previous_step" value="0" />
			<input type="hidden" id="resubmit" value="" />
			<button type="button" class="btn btn_outline p7_14 fs-14 lh-18 fw-600 c-1d" data-dismiss="modal">Cancel</button>
			@if(iupcheck('publish', 'deals') == 1)
			<button type="button" class="btn bg-green p7_14 fs-14 lh-18 fw-600 c-ff disabled" id="next_btn">Next</button>
			@endif
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function(){
	$('#sales').on('click', function(){
		$('#sales').addClass('active_btn');
		$('#rental').removeClass('active_btn');
		$('#others').removeClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('sales');
		$('#current_step').val('step1');
		$('#third_party').addClass('hidden');
	});
	$('#rental').on('click', function(){
		$('#rental').addClass('active_btn');
		$('#others').removeClass('active_btn');
		$('#sales').removeClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('rental');
		$('#current_step').val('step1');
		$('#third_party').addClass('hidden');
	});
	$('#others').on('click', function(){
		$('#others').addClass('active_btn');
		$('#sales').removeClass('active_btn');
		$('#rental').removeClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('others');
		$('#current_step').val('step1');
		$('#third_party').addClass('hidden');
	});
	$('#resale').on('click', function(){
		$('#resale').addClass('active_btn');
		$('#off_plan').removeClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('resale');
		$('#current_step').val('step2');
		$('#previous_step').val('step1');
		$('#third_party').removeClass('hidden');
	});
	$('#off_plan').on('click', function(){
		$('#off_plan').addClass('active_btn');
		$('#resale').removeClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('off_plan');
		$('#current_step').val('step2');
		$('#previous_step').val('step1');
		$('#third_party').removeClass('hidden');
	});
	$('#buyer').on('click', function(){
		$('#buyer').addClass('active_btn');
		$('#seller').removeClass('active_btn');
		$('#both').removeClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('buyer');
		$('#current_step').val('step3');
		$('#previous_step').val('step2');
		$('#third_party').removeClass('hidden');
	});
	$('#seller').on('click', function(){
		$('#seller').addClass('active_btn');
		$('#both').removeClass('active_btn');
		$('#buyer').removeClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('seller');
		$('#current_step').val('step3');
		$('#previous_step').val('step2');
		$('#third_party').removeClass('hidden');
	});
	$('#both').on('click', function(){
		$('#both').addClass('active_btn');
		$('#buyer').removeClass('active_btn');
		$('#seller').removeClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('both');
		$('#current_step').val('step3');
		$('#previous_step').val('step2');
		$('#third_party').removeClass('hidden');
	});
	$('#agent_item_first').on('click', function(){
		$('#agent_item_first').addClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('agent_item_first');
		$('#current_step').val('step4');
		$('#previous_step').val('step3');
		$('#third_party').removeClass('hidden');
	});
	$('#agent_form').on('click', function(){
		$('#agent_form').addClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('agent_form');
		$('#current_step').val('step5');
		$('#previous_step').val('step4');
		$('#resubmit').val('agent_form');
		$('#third_party').removeClass('hidden');
	});
	
	$('#next_btn').on('click', function(){
		var $c_click = $('#current_click').val();
		if($c_click == 'sales'){
			$('#next_btn').text('Next');
			$('#add_new_contact .modal-dialog').addClass('mw-1024');
			$('#step1').addClass('hidden');
			$('#step2').removeClass('hidden');
			$('#current_step').val('step2');
			$('#f_step').val('sales');
			$('#previous_step').val('step1');
		}
		if($c_click == 'rental'){
			$('#next_btn').text('Next');
			$('#add_new_contact .modal-dialog').addClass('mw-1024');
			$('#step1').addClass('hidden');
			$('#step2').removeClass('hidden');
			$('#current_step').val('step2');
			$('#f_step').val('rental');
			$('#previous_step').val('step1');
		}
		if($c_click == 'others'){
			$('#next_btn').text('Next');
			$('#add_new_contact .modal-dialog').addClass('mw-1024');
			$('#step1').addClass('hidden');
			$('#step2').removeClass('hidden');
			$('#current_step').val('step2');
			$('#f_step').val('others');
			$('#previous_step').val('step1');
		}
		if($c_click == 'resale'){
			$('#next_btn').text('Next');
			$('#add_new_contact .modal-dialog').addClass('mw-1024');
			$('#step2').addClass('hidden');
			$('#step3').removeClass('hidden');
			$('#current_step').val('step3');
			$('#f_step').val('resale');
			$('#previous_step').val('step2');
		}
		if($c_click == 'off_plan'){
			$('#next_btn').text('Next');
			$('#add_new_contact .modal-dialog').addClass('mw-1024');
			$('#step2').addClass('hidden');
			$('#step3').removeClass('hidden');
			$('#current_step').val('step3');
			$('#f_step').val('off_plan');
			$('#previous_step').val('step2');
		}
		if($c_click == 'buyer'){
			$('#next_btn').text('Next');
			$('#add_new_contact .modal-dialog').addClass('mw-1024');
			$('#step3').addClass('hidden');
			$('#step4').removeClass('hidden');
			$('#current_step').val('step4');
			$('#f_step').val('buyer');
			$('#previous_step').val('step3');
		}
		if($c_click == 'seller'){
			$('#next_btn').text('Next');
			$('#add_new_contact .modal-dialog').addClass('mw-1024');
			$('#step3').addClass('hidden');
			$('#step4').removeClass('hidden');
			$('#current_step').val('step4');
			$('#f_step').val('seller');
			$('#previous_step').val('step3');
		}
		if($c_click == 'both'){
			$('#next_btn').text('Next');
			$('#add_new_contact .modal-dialog').addClass('mw-1024');
			$('#step3').addClass('hidden');
			$('#step4').removeClass('hidden');
			$('#current_step').val('step4');
			$('#f_step').val('both');
			$('#previous_step').val('step3');
		}
		if($c_click == 'agent_item_first'){
			$('#next_btn').text('Save');
			$('#add_new_contact .modal-dialog').addClass('mw-1024');
			$('#step4').addClass('hidden');
			$('#step5').removeClass('hidden');
			$('#current_step').val('step5');
			$('#resubmit').val('agent_item_first');
			$('#previous_step').val('step4');
		}
		
		if($c_click =='step5'){
			$('#current_step').val('step5');
			$('#previous_step').val('step4');
			var Closing_IDs	= $("#add_deals_detail input[name='Closing_IDs']").val();
			var Listing 	= $("#add_deals_detail input[name='Listing']").val();
			var Buyers 		= $("#add_deals_detail input[name='Buyers']").val();
			var Sellers		= $("#add_deals_detail input[name='Sellers']").val();
			var Sales_Price		= $("#add_deals_detail input[name='Sales_Price']").val();
			var Target_Closing		= $("#add_deals_detail input[name='Target_Closing']").val();
			var Closing		= $("#add_deals_detail input[name='Closing']").val();
			var Closing_Status		= $("#add_deals_detail input[name='Closing_Status']").val();
			var Contact_Details_Verified		= $("#add_deals_detail input[name='Contact_Details_Verified']").val();
			var unknown		= $("#add_deals_detail input[name='unknown']").val();
			if(Closing_IDs.length < 1){
				$("#add_deals_detail input[name='Closing_IDs']").focus();
			}else if(Listing.length < 1){
				$("#add_deals_detail input[name='Listing']").focus();
			}else if(Buyers.length < 1){
				$("#add_deals_detail input[name='Buyers']").focus();
			}else if(Sellers.length < 1){
				$("#add_deals_detail input[name='Sellers']").focus();
			}else if(Sales_Price.length < 1){
				$("#add_deals_detail input[name='Sales_Price']").focus();
			}else if(Target_Closing.length < 1){
				$("#add_deals_detail input[name='Target_Closing']").focus();
			}else if(Closing.length < 1){
				$("#add_deals_detail input[name='Closing']").focus();
			}else if(Closing_Status.length < 1){
				$("#add_deals_detail input[name='Closing_Status']").focus();
			}else if(Contact_Details_Verified.length < 1){
				$("#add_deals_detail input[name='Contact_Details_Verified']").focus();
			}else if(unknown.length < 1){
				$("#add_deals_detail input[name='unknown']").focus();
			}else{
				var form_data = $('#add_deals_detail').serialize();
				$.ajax({
					url:'{{ url('/')}}/admin/add_deal',
					type: "POST",
					data:  form_data,
					success: function(data){
						$('#next_btn').addClass('hidden');
						$('#step5').addClass('hidden');
						$('#add_new_contact .modal-dialog').removeClass('mw-1188');
						$('#step6').removeClass('hidden');
						$('#current_click').val('step6');
						document.getElementById("add_deals_detail").reset();
						setTimeout(function() {
						   window.location.href = '{{ url('/admin/deals/edit/')}}/'+ data
						  }, 5000);
					},error: function(e){
						console.log(e);
					}
				});
			}
		}
	});
	
	$('#search_buyer').select2({
		placeholder: "Search Name, Mobile or Email",
        ajax: {
		  url:'{{ url('/')}}/getcontacts',
          type: "post",
          dataType: 'json',
          delay: 250,
          data: function (params) {
            return {
               _token: "{!! csrf_token() !!}",
               search: params.term // search term
            };
          },
          processResults: function (response) {
            return {
              results: response
            };
          },
          cache: true
        }

     });

	 $('#search_buyer2').select2({
		placeholder: "Search Name, Mobile or Email",
        ajax: {
		  url:'{{ url('/')}}/getcontacts',
          type: "post",
          dataType: 'json',
          delay: 250,
          data: function (params) {
            return {
               _token: "{!! csrf_token() !!}",
               search: params.term // search term
            };
          },
          processResults: function (response) {
            return {
              results: response
            };
          },
          cache: true
        }

     });
});
</script>
@endpush
@endsection