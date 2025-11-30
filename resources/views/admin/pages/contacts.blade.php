@extends("admin.admin_app")
@section("content")
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<style>
.more_phone .intl-tel-input{width: 90%;}
.more_phone .text{width:93% !important;}
.search_input2{background: #FFFFFF;border: 1px solid #D0D5DD;box-shadow: 0px 4px 8px -2px rgba(16, 24, 40, 0.1), 0px 2px 4px -2px rgba(16, 24, 40, 0.06);border-radius: 8px;}
.btn-gray{background: #F2F4F7; border-radius: 6px; padding: 6px 8px; font-size: 14px; border: 0px; color: #1D2939 !important;}
.pt-10{padding-top: 10px;}
.radio-text{color: #344054; font-size: 12px; margin-top: 3px;}
#more_phone{margin-left:2px !important;}
.lh-38{line-height:38px;}
.search_agent .select2-container .select2-selection--multiple .select2-selection__rendered {display: flex !important;padding-left: 39px !important;margin: 0 !important;}
.alert_star{color:#e00808; padding-left:4px;}
.mw-1024{min-width: 1024px;}
.contact_creator .select2-container--default .select2-selection--single{border: 0px solid #aaa !important;}
.start_hide .alert_star{display:none;}
ul.nav-tabs li a {padding: 3px 15px !important;}
</style>
</div>
<div class="pl-24 pr-24 pt-18 pb-18">
		{!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!}
		{{ csrf_field() }}
		<div class="row m-0">
			<div class="col-sm-5 p-0">
				<div class="pr-10 pull-left block">
				@if(iupcheck('add_new', 'contacts') == 1)
					<button type="button" class="btn btn-medium bg-green block" data-toggle="modal" data-target="#add_new_contact"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;New contact</button>
				@endif
				</div>
				<div class="btn-group block pull-left">
					<button href="javascript:void(0)" type="button" class="btn btn-white dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
							<span class="svg-icon">
								<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M1.5 6.5H16.5M6.5 16.5V6.5M3.16667 1.5H14.8333C15.7538 1.5 16.5 2.24619 16.5 3.16667V14.8333C16.5 15.7538 15.7538 16.5 14.8333 16.5H3.16667C2.24619 16.5 1.5 15.7538 1.5 14.8333V3.16667C1.5 2.24619 2.24619 1.5 3.16667 1.5Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</span>
					</button>
						<ul class="dropdown-menu dropdown-menu-end dropdown-menu-lg-start bor-8" style="min-width: 296px; border: 1px solid #D0D5DD; padding: 16px; margin-top: 4px;">
					{!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!}
                    {{ csrf_field() }}
					<div class="col-sm-12 p-0 text-left">
                           <?php $cols = \App\Models\Column_action::where('module_name', 'enquire')->get(); ?>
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
			<div class="col-sm-7 pr-0">
				<div class="pull-right relative">
					<span class="search-icon"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.5 16.5L12.875 12.875M14.8333 8.16667C14.8333 11.8486 11.8486 14.8333 8.16667 14.8333C4.48477 14.8333 1.5 11.8486 1.5 8.16667C1.5 4.48477 4.48477 1.5 8.16667 1.5C11.8486 1.5 14.8333 4.48477 14.8333 8.16667Z" stroke="#98A2B3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
					<input type="text" value="{{(!empty($_POST['keyword']))? $_POST['keyword'] : ''}}" name="keyword" placeholder="Search Contact" class="search_input" />
				</div>
			</div>
		</div>
	{!! Form::close() !!}
	<ul class="nav nav-tabs pt-10">
		<li class="active" data-column="" data-value=""><a data-toggle="tab" href="#all_properties">All Contact ({{$count_enquires}})</a></li>
		<li data-column="type" data-value="b2c"><a data-toggle="tab" href="#B2C">B2C ({{$c_b2c}})</a></li>
		<li data-column="type" data-value="b2b"><a data-toggle="tab" href="#B2B">B2B ({{$c_b2b}})</a></li>
		<li data-column="sub_item_type" data-value="Real Estate Agency"><a data-toggle="tab" href="#AGENCY">AGENCY ({{$c_agency}})</a></li>
		<li data-column="sub_item_type" data-value="Developer"><a data-toggle="tab" href="#DEVELOPER">DEVELOPER ({{$c_developer}})</a></li>
		<li data-column="sub_item_type" data-value="Vendor"><a data-toggle="tab" href="#VENDOR">VENDOR ({{$c_vendor}})</a></li>
		<li data-column="sub_item_type" data-value="Inbound Referral"><a data-toggle="tab" href="#INBOUND">INBOUND ({{$c_inbound}})</a></li>
		<li data-column="sub_item_type" data-value="Outbound Referral"><a data-toggle="tab" href="#OUTBOUND">OUTBOUND ({{$c_outbound}})</a></li>		
	</ul>
	<input type="hidden" id="data-column" value="" />
	<input type="hidden" id="data-value" value="" />
	<input type="hidden" id="data-count" value="10" />
	<input type="hidden" id="inprocess" value="0" />
	<?php
	$column = 'id';
			$order = 'desc';
			if(!empty($_REQUEST['id'])){
				if($_REQUEST['id'] == 'asc'){
					$column = 'id';
					$order = 'asc';
				}
				if($_REQUEST['id'] == 'desc'){
					$column = 'id';
					$order = 'desc';
				}
			}else if(!empty($_REQUEST['name'])){
				if($_REQUEST['name'] == 'asc'){
					$column = 'name';
					$order = 'asc';
				}
				if($_REQUEST['name'] == 'desc'){
					$column = 'name';
					$order = 'desc';
				}
			}else if(!empty($_REQUEST['phone'])){
				if($_REQUEST['phone'] == 'asc'){
					$column = 'phone';
					$order = 'asc';
				}
				if($_REQUEST['phone'] == 'desc'){
					$column = 'phone';
					$order = 'desc';
				}
			}else if(!empty($_REQUEST['email'])){
				if($_REQUEST['email'] == 'asc'){
					$column = 'email';
					$order = 'asc';
				}
				if($_REQUEST['email'] == 'desc'){
					$column = 'email';
					$order = 'desc';
				}
			}else if(!empty($_REQUEST['created_at'])){
				if($_REQUEST['created_at'] == 'asc'){
					$column = 'created_at';
					$order = 'asc';
				}
				if($_REQUEST['created_at'] == 'desc'){
					$column = 'created_at';
					$order = 'desc';
				}
			}
	function arrow($column, $order=null){
		$asc = '<svg width="16" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 5V19M12 19L19 12M12 19L5 12" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		$desc='<svg width="16" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 19V5M12 5L5 12M12 5L19 12" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		$id_arrow = '<a class="link" href="?'.$column.'=desc">'.$asc.'</a>';
		if(!empty($order)){
			if($order == 'desc'){
				$id_arrow = '<a class="link" href="?'.$column.'=asc">'.$desc.'</a>';
			}
		}
		if(!empty($_REQUEST[$column])){
			if($_REQUEST[$column] == 'asc'){
				$id_arrow = '<a class="link" href="?'.$column.'=desc">'.$asc.'</a>';
			}
			if($_REQUEST[$column] == 'desc'){
				$id_arrow = '<a class="link" href="?'.$column.'=asc">'.$desc.'</a>';
			}
		}
		return $id_arrow;
	}
	function enquiry_table($enquires){
		$html ='<table class="table table-striped table-hover dt-responsive table_custome" cellspacing="0" width="100%">';
		$html .='<thead>
		<tr>';
			if(col('88') == 1){
				$html .='<th><input type="checkbox" name="checkall" /> Name <span>'.arrow('name').'</span></th>';
			}
			if(col('87') == 1){
				$html .='<th>ID <span>'.arrow('id', 'desc').'</span></th> ';
			}
			if(col('89') == 1){
				$html .='<th>E-mail <span>'.arrow('email').'</span></th> ';
			}
			if(col('90') == 1){
				$html .='<th>Phone <span>'.arrow('phone').'</span></th> ';
			}
			if(col('91') == 1){
				$html .='<th>Created <span>'.arrow('created_at').'</span></th>';
			}
			if(col('92') == 1){
				$html .='<th>Enquiries </th>';
			}
			if(col('93') == 1){
				$html .='<th>Verification </th>';
			}
			if(col('94') == 1){
				$html .='<th>Status</th>';
			}
			if(col('95') == 1){
			$html .='<th>Actions</th>';
			}
		$html .='</tr>
	</thead>';
	$html .='<tbody>';
	$html .= load_contact_tr($enquires);
	$html .='</tbody>';
	$html .='</table>';
	return $html;
	}
	?>
	<div class="row pt-8 m-0" style="background: #fff;padding:10px;">
	    <div class="tab-content w-100 p-0">
			@if(!empty($_REQUEST['keyword']))
				<div class="fs-14 pl-0 pb-10">
					Found <span class="black_bg">{{$c_enquires}}</span>
				</div>
			@endif
			<div id="all_properties" class="tab-pane fade in active">
				<?php echo enquiry_table($enquires); ?>
			</div>
			<div id="B2C" class="tab-pane p-10 fade">
				<?php echo enquiry_table($b2c); ?>
			</div>
			<div id="B2B" class="tab-pane p-10 fade">
				<?php echo enquiry_table($b2b); ?>
			</div>
			<div id="AGENCY" class="tab-pane p-10 fade">
				<?php echo enquiry_table($agency); ?>
			</div>
			<div id="DEVELOPER" class="tab-pane p-10 fade">
				<?php echo enquiry_table($developer); ?>
			</div>
			<div id="VENDOR" class="tab-pane p-10 fade">
				<?php echo enquiry_table($vendor); ?>
			</div>
			<div id="INBOUND" class="tab-pane p-10 fade">
				<?php echo enquiry_table($inbound); ?>
			</div>
			<div id="OUTBOUND" class="tab-pane p-10 fade">
				<?php echo enquiry_table($outbound); ?>
			</div>
		</div>
	</div>
</div>

<!-- Modal -->
<div class="modal fade" id="add_new_contact" aria-labelledby="exampleModalLabel">
  <div class="modal-dialog mw-736">
    <div class="modal-content">
      <div class="modal-header pt-14 pb-14 pl-16 pr-16">
        <h5 class="modal-title fs-14 lh-24 c-10" id="exampleModalLabel">New Contact</h5>
		<svg data-dismiss="modal" aria-label="Close" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M14 8L8 14M8 8L14 14M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
		</svg>
      </div>
      <div class="modal-body p-20">
		<!-- step 1-->
        <div class="btn_hover m-0 g-0" id="step1">
			<div class="row pt-8 pb-16 m-0 g-0">
				<div class="col-12 c-34 lh-19 fs-13 fw-400"> Select contact Type</div>
			</div>
			<div class="row text-center pt-0 pb-0 p-20">
				<div class="col-6 pr-8 pl-0">
					<div class="w-100 btn_outline p12_20" id="b2c">
						<div class="lh-20 fs-16 fw-400 c-34">B2C</div>
						<div class="lh-18 fs-12 fw-400 c-34">Direct Client</div>
					</div>
				</div>
				<div class="col-6 pl-8 pr-0">
					<div class="w-100 btn_outline p12_20" id="b2b">
						<div class="lh-20 fs-16 fw-400 c-34">B2B</div>
						<div class="lh-18 fs-12 fw-400 c-34">Third party agency</div>
					</div>
				</div>
			</div>
		</div>
		<!-- step 2-->
        <div class="hidden" id="step2_1">
			<a  href="javascript:void(0)" class="link p-0 previous_step"><svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11L1.5 6L6.5 1" stroke="#344054" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="fw-500 fs-14 lh-20 c-34 pl-11">Back</span></a>
			<div class="row pt-16 m-0 g-0 step_indicator">
				<div class="col"><div class="bg-15 br-100 h-8 w-100"></div></div>
				<div class="col pl-4"><div class="bg-e4 br-100 h-8 w-100"></div></div>
			</div>
			<div class="row pt-8 m-0 g-0">
				<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold step_num">Step1 :</span> What you represent</div>
			</div>
			<div class="row text-center btn_hover m-0 g-0 pt-16">
				<div class="col-6 pr-8 pl-0">
					<div class="w-100 btn_outline p12_20" id="individual_1">
						<div class="lh-20 fs-16 fw-400 c-34">Individual</div>
						<!--<div class="lh-18 fs-12 fw-400 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</div>-->
						<input type="hidden" id="represent" value="">
					</div>
				</div>
				<div class="col-6 pl-8 pr-0">
					<div class="w-100 btn_outline p12_20" id="agency_1">
						<div class="lh-20 fs-16 fw-400 c-34">Company</div>
						<!--<div class="lh-18 fs-12 fw-400 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</div>-->
					</div>
				</div>
			</div>
		</div>
		<!-- step 2.1-->
        <div class="hidden" id="step2_2">
			<a  href="javascript:void(0)" class="link p-0 previous_step"><svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11L1.5 6L6.5 1" stroke="#344054" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="fw-500 fs-14 lh-20 c-34 pl-11">Back</span></a>
			<div class="row pt-16 m-0 g-0 step_indicator">
				<div class="col"><div class="bg-15 br-100 h-8 w-100"></div></div>
				<div class="col pl-4"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col pl-4"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col pl-4"><div class="bg-e4 br-100 h-8 w-100"></div></div>
				<div class="col pl-4"><div class="bg-e4 br-100 h-8 w-100"></div></div>
			</div>
			<div class="row pt-8 m-0 g-0">
				<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold">Step1 :</span> What you represent</div>
			</div>
			<div class="row text-center btn_hover m-0 g-0 pt-16">
				<div class="col pr-8 pl-0">
					<div class="w-100 btn_outline p12_20" id="B2B_2_1" data-attr="Real Estate Agency">
						<div class="lh-20 fs-16 fw-400 c-34">Real Estate Agency</div>
						<input type="hidden" id="represent" value="">
					</div>
				</div>
				<div class="col pr-8 pl-0">
					<div class="w-100 btn_outline p12_20" id="B2B_2_2" data-attr="Developer">
						<div class="lh-20 fs-16 fw-400 c-34">Developer</div>
						<input type="hidden" id="represent" value="">
					</div>
				</div>
				<div class="col pr-8 pl-0">
					<div class="w-100 btn_outline p12_20" id="B2B_2_3" data-attr="Vendor">
						<div class="lh-20 fs-16 fw-400 c-34">Vendor</div>
						<input type="hidden" id="represent" value="">
					</div>
				</div>
				<div class="col pr-8 pl-0">
					<div class="w-100 btn_outline p12_20" id="B2B_2_4" data-attr="Inbound Referral">
						<div class="lh-20 fs-16 fw-400 c-34">Inbound Referral</div>
						<input type="hidden" id="represent" value="">
					</div>
				</div>
				<div class="col pr-8 pl-0">
					<div class="w-100 btn_outline p12_20" id="B2B_2_5" data-attr="Outbound Referral">
						<div class="lh-20 fs-16 fw-400 c-34">Outbound Referral</div>
						<input type="hidden" id="represent" value="">
					</div>
				</div>
			</div>
		</div>
		
		<!-- step 3.1-->
        <div class="hidden" id="step2_3">
			<a  href="javascript:void(0)" class="link p-0 previous_step"><svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11L1.5 6L6.5 1" stroke="#344054" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="fw-500 fs-14 lh-20 c-34 pl-11">Back</span></a>
			<div class="row pt-16 m-0 g-0 step_indicator"></div>
			<div class="row pt-8 pb-16 m-0 g-0">
					<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold step_num"></span> <span class="action_title">Add</span> Developer Details</div>
				</div>
				<div class="row border-box m-0 g-0 pb-10">
					<div class="row m-0 g-0 bb-1">
						<div class="col-12 p-0">
							<h2 class="pl-16 pt-15 bb-0" id="employee_detail">Developer Details</h2>
						</div>
					</div>
					
					<form id="add_more_developer" method="post">
					{{ csrf_field() }}
					<div class="col-12 pt-16 pl-16 pr-16 pb-16 m-0 search_developer">
						<div class="input_box pb-6 relative w-100 ">
							<select name="search" id="search_input6" class="text search_input6"></select>
						</div>
					</div>
					<div class="developer_item pt-16 pl-16 pr-16 m-0" id="developer_item_first">
						<div class="fs-14 lh-20 fw-500 c-10 pb-12">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<rect width="24" height="24" rx="5" fill="#EBE9FE"/>
								<path d="M11.9998 12C13.8408 12 15.3332 10.5077 15.3332 8.66671C15.3332 6.82576 13.8408 5.33337 11.9998 5.33337C10.1589 5.33337 8.6665 6.82576 8.6665 8.66671C8.6665 10.5077 10.1589 12 11.9998 12Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M16.8065 14.4933L14.4465 16.8534C14.3532 16.9467 14.2665 17.12 14.2465 17.2467L14.1199 18.1467C14.0732 18.4733 14.2999 18.7 14.6265 18.6533L15.5265 18.5267C15.6532 18.5067 15.8332 18.42 15.9199 18.3267L18.2799 15.9667C18.6865 15.56 18.8799 15.0867 18.2799 14.4867C17.6865 13.8933 17.2132 14.0867 16.8065 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M16.4668 14.8334C16.6668 15.5534 17.2268 16.1134 17.9468 16.3134" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>&nbsp; Developer 1
						</div>
						<div class="row pb-9 m-0 g-0">
							<div class="col-6 pr-8">
								<?php 
									echo input_text('Developer','developer','Developer','', '', 'required'); 
									echo input_text('Contact person','contact_person','Contact Person','','', 'required');
									echo input_date('Contract Signed Date','contract_signed_date','Contract Signed Data','', 'required');
									echo input_date('Expiration Date','expiration_dates','Contract Signed Data','', 'required');
								?>
							</div>
							<div class="col-6">
								<?php 
									//echo input_text('Mobile','mobile','Mobile','','arrow_right','required');
									echo input_text('Project Name','project_name','Project Name','','',''); 
									echo input_text('Email Address','email','jon@xyz.com','','arrow_right', 'required');
									$status = array('active'=>'Active', 'expired'=>'Expired', 'renewal_user_process'=>'Renewal Under process', 'not_registered'=>'Not Registered', 'exp_in_3_month'=>'Expiring in 3 months');
									echo input_select('Status','status','',$status,'id');
									echo input_textarea('Address','address','Address','','');
								?>
							</div>
						</div>
					</div>
					<input type="hidden" value="" id="developer_id" />
					<input type="hidden" name="cuid" value="{{$cuid}}" />
					</form>
				</div>
		</div>
		<!-- step 3.1-->
        <div class="hidden" id="step2_4">
			<a  href="javascript:void(0)" class="link p-0 previous_step"><svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11L1.5 6L6.5 1" stroke="#344054" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="fw-500 fs-14 lh-20 c-34 pl-11">Back</span></a>
			<div class="row pt-16 m-0 g-0 step_indicator"></div>
			<div class="row pt-8 pb-16 m-0 g-0">
					<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold step_num"></span> <span class="action_title">Add</span> Vendor Details</div>
				</div>
				<div class="row border-box m-0 g-0 pb-10">
					<div class="row m-0 g-0 bb-1">
						<div class="col-12 p-0">
							<h2 class="pl-16 pt-15 bb-0" id="vendor_detail">Vendor Details</h2>
						</div>
					</div>
					
					<form id="add_more_vendor" method="post">
					{{ csrf_field() }}
					<div class="col-12 pt-16 pl-16 pr-16 pb-16 m-0 search_developer">
						<div class="input_box pb-6 relative w-100 ">
							<select name="search" id="search_input8" class="text search_input8"></select>
						</div>
					</div>
					<div class="vendor_item pt-16 pl-16 pr-16 m-0" id="vendor_item_first">
						<div class="fs-14 lh-20 fw-500 c-10 pb-12">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<rect width="24" height="24" rx="5" fill="#EBE9FE"/>
								<path d="M11.9998 12C13.8408 12 15.3332 10.5077 15.3332 8.66671C15.3332 6.82576 13.8408 5.33337 11.9998 5.33337C10.1589 5.33337 8.6665 6.82576 8.6665 8.66671C8.6665 10.5077 10.1589 12 11.9998 12Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M16.8065 14.4933L14.4465 16.8534C14.3532 16.9467 14.2665 17.12 14.2465 17.2467L14.1199 18.1467C14.0732 18.4733 14.2999 18.7 14.6265 18.6533L15.5265 18.5267C15.6532 18.5067 15.8332 18.42 15.9199 18.3267L18.2799 15.9667C18.6865 15.56 18.8799 15.0867 18.2799 14.4867C17.6865 13.8933 17.2132 14.0867 16.8065 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M16.4668 14.8334C16.6668 15.5534 17.2268 16.1134 17.9468 16.3134" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>&nbsp; Vendor
						</div>
						<div class="row pb-9 m-0 g-0">
							<div class="col-6 pr-8">
								<?php 
									echo input_text('Vendor','vendor','Vendor','', '', 'required'); 
									echo input_text('Contact person','contact_person','Contact Person','','', 'required');
									echo input_date('Contract Signed Date','contract_signed_date','Contract Signed Data','', 'required');
									echo input_date('Expiration Date','expiration_dates','Contract Signed Data','', 'required');
								?>
							</div>
							<div class="col-6">
								<?php 
									echo input_text('Mobile','mobile','Mobile','','arrow_right','required');
									echo input_text('Email','email','jon@xyz.com','','arrow_right', 'required');
									$status = array('active'=>'Active', 'expired'=>'Expired', 'renewal_user_process'=>'Renewal Under process', 'not_registered'=>'Not Registered', 'exp_in_3_month'=>'Expiring in 3 months','on_process'=>'On Process');
									echo input_select('Status','status','',$status,'id');
									echo input_textarea('Address','address','Address','','');
								?>
							</div>
						</div>
					</div>
					<input type="hidden" value="" id="vendor_id" />
					<input type="hidden" name="cuid" value="{{$cuid}}" />
					</form>
				</div>
		</div>
		
		<!-- step 3-->
        <div class="hidden" id="step2">
			<a  href="javascript:void(0)" class="link p-0 previous_step"><svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11L1.5 6L6.5 1" stroke="#344054" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="fw-500 fs-14 lh-20 c-34 pl-11">Back</span></a>
			<div class="row pt-16 m-0 g-0 step_indicator"></div>
			<div class="row pt-8 m-0 g-0">
				<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold step_num"></span> What you represent</div>
			</div>
			<div class="row text-center btn_hover m-0 g-0 pt-16">
				<div class="col-6 pr-8 pl-0">
					<div class="w-100 btn_outline p12_20" id="agent">
						<div class="lh-20 fs-16 fw-400 c-34">Agent</div>
						<!--<div class="lh-18 fs-12 fw-400 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</div>-->
						<input type="hidden" id="represent" value="">
					</div>
				</div>
				<div class="col-6 pl-8 pr-0">
					<div class="w-100 btn_outline p12_20" id="agency">
						<div class="lh-20 fs-16 fw-400 c-34">Agency</div>
						<!--<div class="lh-18 fs-12 fw-400 c-34">Quis ac nec laoreet in.Quis ac nec laoreet in.</div>-->
					</div>
				</div>
			</div>
		</div>
		<!-- step 3.1-->
        <div class="hidden" id="step3">
			<a  href="javascript:void(0)" class="link p-0 previous_step"><svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11L1.5 6L6.5 1" stroke="#344054" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="fw-500 fs-14 lh-20 c-34 pl-11">Back</span></a>
			<div class="row pt-16 m-0 g-0 step_indicator"></div>
			<div class="row pt-8 pb-16 m-0 g-0">
				<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold step_num"></span> Enter your Company Details</div>
			</div>
			<div class="row border-box m-0 g-0 pt-12 pb-10">
				<h2 class="pl-16 pb-12">Company Details</h2>
				<form id="add_company" method="post">
					{{ csrf_field() }}
					<div class="row pt-16 pb-9 pl-16 pr-16 m-0">
						<div class="col-12 pr-8">
							<div class="input_box pb-6 relative w-100 ">
								<select name="search" id="search_input2" class="text search_input2"></select>
							</div>
						</div>
						<div class="col-6 pr-8">
							<?php 
							echo input_text('Company Field','company_field','Company Field','','','id'); 
							echo input_text('Company Name','company_name','Company Name','','','id'); 
							echo input_text('Email','email','jon@xyz.com','','arrow_right', 'required');
							?>
						</div>
						<div class="col-6">
							<?php //echo input_radio('Referral','referral','None',array('Inbound'=>'Inbound', 'Outbound'=>'Outbound', 'None'=>'None')); ?>
							<?php echo input_text('Trade Licence','trade_licence','Trade Licence','','',''); ?>
							<?php echo input_text('Owner’s Name','owner_name','Owner’s Name',''); ?>
							<?php echo input_text('Mobile','mobile','Mobile','','arrow_right','required'); ?>
							
						</div>
					</div>
					<input type="hidden" value="" id="company_id" />
					<input type="hidden" name="cuid" value="{{$cuid}}" />
				</form>
			</div>
		</div>
		<!-- step 3 for Individual-->
        <div class="hidden" id="step3_1">
			<a  href="javascript:void(0)" class="link p-0 previous_step"><svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11L1.5 6L6.5 1" stroke="#344054" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="fw-500 fs-14 lh-20 c-34 pl-11">Back</span></a>
			<div class="row pt-16 m-0 g-0 step_indicator"></div>
			<div class="row pt-8 pb-16 m-0 g-0">
				<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold step_num"></span> Enter your Details</div>
			</div>
			<div class="row border-box m-0 g-0 pt-12 pb-10">
				<h2 class="pl-16 pb-12">Individual Details</h2>
				<form id="add_individual" method="post">
					{{ csrf_field() }}
					<div class="row pt-16 pb-9 pl-16 pr-16 m-0">
						<div class="col-12 pr-8">
							<div class="input_box pb-6 relative w-100 ">
								<select name="search" id="search_input3" class="text search_input3"></select>
							</div>
						</div>
						<div class="col-6 pr-8">
							<?php 
							echo input_text('Your Role','your_role','Your Role','','','id'); 
							echo input_text('Your Name','your_name','Your Name','','','id'); 
							echo input_text('Mobile','mobile','Mobile','','arrow_right','required'); 
							?>
						</div>
						<div class="col-6">
							<?php 
							echo input_radio('Referral','referral','None',array('Inbound'=>'Inbound', 'Outbound'=>'Outbound', 'None'=>'None')); 
							echo input_text('Owner’s Name','owner_name','Owner’s Name',''); 
							echo input_text('Email','email','jon@xyz.com','','arrow_right', 'required');
							?>
						</div>
					</div>
					<input type="hidden" value="" id="individual_id" />
					<input type="hidden" name="cuid" value="{{$cuid}}" />
				</form>
			</div>
		</div>
		<!-- step 4-->
        <div class="hidden" id="step4">
			<a  href="javascript:void(0)" class="link p-0 previous_step"><svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11L1.5 6L6.5 1" stroke="#344054" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="fw-500 fs-14 lh-20 c-34 pl-11">Back</span></a>
			<div class="row pt-16 m-0 g-0 step_indicator"></div>
			<div id="add_agent_form" class="">
				<div class="row pt-8 pb-16 m-0 g-0">
					<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold step_num"></span> <span class="action_title">Add</span> Agent Details</div>
				</div>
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
					<?php
					$lang = array('Afrikaans'=>'Afrikaans', 'Arabic'=>'Arabic',
									'English'=>'English','Afrikaans'=>'Afrikaans','Shona'=>'Shona','Swahili'=>'Swahili','Albanian'=>'Albanian',
									'Amharic'=>'Amharic','Azerbaijani'=>'Azerbaijani','Turkish'=>'Turkish','Dutch'=>'Dutch','French'=>'French',
									'Berber'=>'Berber','German'=>'German','Italian'=>'Italian','Russian'=>'Russian','Gujarati'=>'Gujarati',
									'Hindi'=>'Hindi','Spanish'=>'Spanish','Armenian'=>'Armenian','Persian/Farsi'=>'Persian/Farsi','Greek'=>'Greek',
									'Bengali'=>'Bengali','Malayalam'=>'Malayalam','Other'=>'Other','Punjabi'=>'Punjabi','Tamil'=>'Tamil',
									'Urdu'=>'Urdu','Kannada'=>'Kannada','Pashto'=>'Pashto','Sindhi'=>'Sindhi','Telugu'=>'Telugu',
									'Japanese'=>'Japanese','Swedish'=>'Swedish','Polish'=>'Polish','Portuguese'=>'Portuguese','Romanian'=>'Romanian',
									'Uzbek'=>'Uzbek','Ukranian'=>'Ukranian','Sudanese'=>'Sudanese','Norwegian'=>'Norwegian','Tagalog'=>'Tagalog',
									'Bahasa Melayu'=>'Bahasa Melayu','Baluchi'=>'Baluchi','Bulgarian'=>'Bulgarian','Cantonese'=>'Cantonese',
									'Croatian'=>'Croatian','Serbian'=>'Serbian','Macedonian'=>'Macedonian','Czech'=>'Czech','Slovak'=>'Slovak',
									'Finnish'=>'Finnish','Danish'=>'Danish','Sinhalese'=>'Sinhalese','Lithuanian'=>'Lithuanian','Kazakh'=>'Kazakh',
									'Korean'=>'Korean','Latvian'=>'Latvian','Mandarin'=>'Mandarin','Malay'=>'Malay','Belarusian'=>'Belarusian',
									'Kyrgyz'=>'Kyrgyz','Memon'=>'Memon');
					?>
					{{ csrf_field() }}
					<div class="col-12 pt-16 pl-16 pr-16 pb-16 m-0 search_agent">
						<div class="input_box pb-6 relative w-100 ">
							<select name="search[]" multiple id="search_input4" class="text search_input4"></select>
						</div>
					</div>
					<div class="agent_item pt-16 pl-16 pr-16 m-0" id="agent_item_first">
						<div class="fs-14 lh-20 fw-500 c-10 pb-12">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<rect width="24" height="24" rx="5" fill="#EBE9FE"/>
								<path d="M11.9998 12C13.8408 12 15.3332 10.5077 15.3332 8.66671C15.3332 6.82576 13.8408 5.33337 11.9998 5.33337C10.1589 5.33337 8.6665 6.82576 8.6665 8.66671C8.6665 10.5077 10.1589 12 11.9998 12Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M16.8065 14.4933L14.4465 16.8534C14.3532 16.9467 14.2665 17.12 14.2465 17.2467L14.1199 18.1467C14.0732 18.4733 14.2999 18.7 14.6265 18.6533L15.5265 18.5267C15.6532 18.5067 15.8332 18.42 15.9199 18.3267L18.2799 15.9667C18.6865 15.56 18.8799 15.0867 18.2799 14.4867C17.6865 13.8933 17.2132 14.0867 16.8065 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M16.4668 14.8334C16.6668 15.5534 17.2268 16.1134 17.9468 16.3134" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>&nbsp; Agent 1
						</div>
						<div class="row bb-1 pb-9 m-0 g-0">
							<div class="col-6 pr-8">
								<?php 
									echo input_text('Agent Name','name[]','Name','', '', 'required'); 
									echo input_text('Agent Nationality','nationality[]','Nationality','', '', ''); 
									//echo input_text('Orn','orn[]','Orn','', '', ''); 
									echo input_text('Agent BRN','brn[]','Brn','', '', ''); 
									echo input_text('Agents Mobile','mobile[]','Mobile','','arrow_right','required');
									echo input_text('Agent Designation','designation[]','Designation','', '', ''); 
								?>
							</div>
							<div class="col-6">
								<?php 
									echo input_select('Agent Languages','languages[]','',$lang);
									echo input_text('Agent AOS','aos[]','Aos','', '', '');
									echo input_text('Company','company[]','Company','', '', '');
									echo input_text('Agents Email','email[]','jon@xyz.com','','arrow_right', 'required');
								?>
							</div>
						</div>
					</div>
					<div id="more_agent"></div>
					<input type="hidden" value="" name="connect_agency_id" id="connect_agency_id" />
					<input type="hidden" name="cuid" value="{{$cuid}}" />
					<input type="hidden" id="add_agent_btn_click_count" value="1" />
					</form>
				</div>
			</div>
			<div id="add_agency_form" class="hidden">
				<div class="row pt-8 pb-16 m-0 g-0">
					<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold step_num"></span> <span class="action_title">Add</span> Agency Details</div>
				</div>
				<div class="row border-box m-0 g-0 pb-10">
					<div class="row m-0 g-0 bb-1">
						<div class="col-8 p-0">
							<h2 class="pl-16 pt-15 bb-0" id="agency_detail">Agency Details</h2>
						</div>
						<!--
						<div class="col-4 pt-12 pb-12 pr-12 ">
							<button id="add_agency_box" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 c-1d bg-ff pull-right">
								<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 0.75V11.25M0.75 6H11.25" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>&nbsp;
								Add Agency
							</button>
						</div>-->
					</div>
					<form id="add_more_agency" method="post">
						{{ csrf_field() }}
						<div class="col-12 pt-16 pl-16 pr-16 pb-16 m-0 search_agency">
							<div class="input_box pb-6 relative w-100 ">
								<select name="search" id="search_input7" class="text search_input7"></select>
							</div>
						</div>
						<div class="agency_item pt-16 pl-16 pr-16 m-0" id="agency_item_first">
							<div class="fs-14 lh-20 fw-500 c-10 pb-12">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
									<rect width="24" height="24" rx="5" fill="#EBE9FE"/>
									<path d="M11.9998 12C13.8408 12 15.3332 10.5077 15.3332 8.66671C15.3332 6.82576 13.8408 5.33337 11.9998 5.33337C10.1589 5.33337 8.6665 6.82576 8.6665 8.66671C8.6665 10.5077 10.1589 12 11.9998 12Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
									<path d="M16.8065 14.4933L14.4465 16.8534C14.3532 16.9467 14.2665 17.12 14.2465 17.2467L14.1199 18.1467C14.0732 18.4733 14.2999 18.7 14.6265 18.6533L15.5265 18.5267C15.6532 18.5067 15.8332 18.42 15.9199 18.3267L18.2799 15.9667C18.6865 15.56 18.8799 15.0867 18.2799 14.4867C17.6865 13.8933 17.2132 14.0867 16.8065 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
									<path d="M16.4668 14.8334C16.6668 15.5534 17.2268 16.1134 17.9468 16.3134" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
									<path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>&nbsp; Agency 1
							</div>
							<div class="row bb-1 pb-9 m-0 g-0">
								<div class="col-6 pr-8">
									<?php 
										echo input_text('Owner Name','owner_name','Owner Name','', '', 'required'); 
										echo input_text('Email','email','jon@xyz.com','','arrow_right', 'required');
										echo input_text('Orn','orn','Orn','', '', ''); 
										
									?>
								</div>
								<div class="col-6">
									<?php 
										echo input_text('Office Name','office_name','Office Name','', '', ''); 
										echo input_text('Phone Number','phone','Phone Number','','arrow_right','required');
										
									?>
								</div>
							</div>
						</div>
						<div id="more_agency"></div>
						<input type="hidden" value="" id="agency_id" />
						<input type="hidden" name="cuid" value="{{$cuid}}" />
						<input type="hidden" id="add_agency_btn_click_count" value="1" />
					</form>
				</div>
			</div>
			
			<div id="add_employee_form" class="hidden">
				<div class="row pt-8 pb-16 m-0 g-0">
					<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold step_num"></span> <span class="action_title">Add</span> Employee Details</div>
				</div>
				<div class="row border-box m-0 g-0 pb-10">
					<div class="row m-0 g-0 bb-1">
						<div class="col-8 p-0">
							<h2 class="pl-16 pt-15 bb-0" id="employee_detail">Employee Details</h2>
						</div>
						<div class="col-4 pt-12 pb-12 pr-12 ">
							<button id="add_employee_box" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 c-1d bg-ff pull-right">
								<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 0.75V11.25M0.75 6H11.25" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>&nbsp;
								Add Employee
							</button>
						</div>
					</div>
					
					<form id="add_more_employee" method="post">
					{{ csrf_field() }}
					<div class="col-12 pt-16 pl-16 pr-16 pb-16 m-0 search_employee">
						<div class="input_box pb-6 relative w-100 ">
							<select name="search[]" multiple id="search_input5" class="text search_input5"></select>
						</div>
					</div>
					<div class="employee_item pt-16 pl-16 pr-16 m-0" id="employee_item_first">
						<div class="fs-14 lh-20 fw-500 c-10 pb-12">
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<rect width="24" height="24" rx="5" fill="#EBE9FE"/>
								<path d="M11.9998 12C13.8408 12 15.3332 10.5077 15.3332 8.66671C15.3332 6.82576 13.8408 5.33337 11.9998 5.33337C10.1589 5.33337 8.6665 6.82576 8.6665 8.66671C8.6665 10.5077 10.1589 12 11.9998 12Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M16.8065 14.4933L14.4465 16.8534C14.3532 16.9467 14.2665 17.12 14.2465 17.2467L14.1199 18.1467C14.0732 18.4733 14.2999 18.7 14.6265 18.6533L15.5265 18.5267C15.6532 18.5067 15.8332 18.42 15.9199 18.3267L18.2799 15.9667C18.6865 15.56 18.8799 15.0867 18.2799 14.4867C17.6865 13.8933 17.2132 14.0867 16.8065 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M16.4668 14.8334C16.6668 15.5534 17.2268 16.1134 17.9468 16.3134" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
								<path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>&nbsp; Employee 1
						</div>
						<div class="row bb-1 pb-9 m-0 g-0">
							<div class="col-6 pr-8">
								<?php 
									echo input_text('Employee First Name','first_name[]','Employee First Name','', '', 'required'); 
									echo input_text('Employee Email','email[]','jon@xyz.com','','arrow_right', 'required');
									echo input_select('ORN Number','orn_number[]','',array('322232322'=>'322232322', '322232323'=>'322232323')); 
								?>
							</div>
							<div class="col-6">
								<?php 
									echo input_text('Employee Last name','last_name[]','Employee Last name','', '', 'required'); 
									echo input_text('Employee Mobile','mobile[]','Mobile','','arrow_right','required');
									echo input_select('Languages','languages[]','',array('english'=>'English', 'hindi'=>'Hindi'));
								?>
							</div>
						</div>
					</div>
					<div id="more_employee"></div>
					<input type="hidden" name="cuid" value="{{$cuid}}" />
					<input type="hidden" id="add_employee_btn_click_count" value="1" />
					</form>
				</div>
			</div>
		</div>
		
		<!-- step 4.1-->
        <div class="hidden" id="step4_1">
			<a  href="javascript:void(0)" class="link p-0 previous_step"><svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11L1.5 6L6.5 1" stroke="#344054" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="fw-500 fs-14 lh-20 c-34 pl-11">Back</span></a>
			<div class="row pt-16 m-0 g-0 step_indicator"></div>
			<div id="preview_agent_form" class="">
				<div class="row pt-8 pb-16 m-0 g-0">
					<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold step_num"></span> Add Agent Details</div>
				</div>
				<div class="row border-box m-0 g-0 pb-10">
					<div class="row m-0 g-0 bb-1">
						<div class="col-8 p-0">
							<h2 class="pl-16 pt-15 bb-0">Preview Agents</h2>
						</div>
						<div class="col-4 pt-12 pb-12 pr-12 ">
							<button id="edit_agent_box" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 c-1d bg-ff pull-right">Edit Agents</button>
						</div>
					</div>
					<form id="edit_agent" method="post">
						<div id="edit_more_agent"></div>
						<div id="preview_agents"></div>
						<input type="hidden" name="cuid" value="{{$cuid}}" />
					</form>
				</div>
			</div>
			<div id="preview_agency_form" class="">
				<div class="row pt-8 pb-16 m-0 g-0">
					<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold step_num"></span> Add Agency Details</div>
				</div>
				<div class="row border-box m-0 g-0 pb-10">
					<div class="row m-0 g-0 bb-1">
						<div class="col-8 p-0">
							<h2 class="pl-16 pt-15 bb-0">Preview Agency</h2>
						</div>
						<div class="col-4 pt-12 pb-12 pr-12 ">
							<button id="edit_agency_box" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 c-1d bg-ff pull-right">Edit Agency</button>
						</div>
					</div>
					<form id="edit_agency" method="post">
						<div id="edit_more_agency"></div>
						<div id="preview_agency"></div>
						<input type="hidden" name="cuid" value="{{$cuid}}" />
					</form>
				</div>
			</div>
			
			<div id="preview_employee_form" class="hidden">
				<div class="row pt-8 pb-16 m-0 g-0">
					<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold step_num"></span> Add Employee Details</div>
				</div>
				<div class="row border-box m-0 g-0 pb-10">
					<div class="row m-0 g-0 bb-1">
						<div class="col-8 p-0">
							<h2 class="pl-16 pt-15 bb-0">Preview Employee</h2>
						</div>
						<div class="col-4 pt-12 pb-12 pr-12 ">
							<button id="edit_employee_box" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 c-1d bg-ff pull-right">Edit Employee</button>
						</div>
					</div>
					<form id="edit_employee" method="post">
						<div id="edit_more_employee"></div>
						<div id="preview_employee"></div>
						<input type="hidden" name="cuid" value="{{$cuid}}" />
					</form>
				</div>
			</div>
		</div>
		<!-- step 5-->
        <div class="hidden" id="step5">
			<a  href="javascript:void(0)" class="link p-0 previous_step"><svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.5 11L1.5 6L6.5 1" stroke="#344054" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="fw-500 fs-14 lh-20 c-34 pl-11">Back</span></a>
			<div class="row pt-16 m-0 g-0 step_indicator"></div>
			<div class="row pt-8 m-0 g-0 step_text">
				<div class="col-12 c-34 lh-19 fs-13 fw-400"><span class="bold step_num"></span> Fill <span class="step5_label">Contact</span> Details</div>
			</div>
			<form id="add_contact_detail" method="post">
				<div class="row m-0 g-0 pt-16">
					{{ csrf_field() }}
					<div class="col-7 pr-8">
							<div class="row m-0 g-0 border-box pt-12 pb-10">
								<h2 class="pl-16 pb-12"><span class="step5_label">Contact</span> Details</h2>
								<div class="row pt-16 pb-9 pl-16 pr-16 m-0">
									<div class="col-6 pr-8">
										<?php echo input_text('Company','company','Company','', '', 'required'); ?>
										<?php echo input_select('Salutaion','salutaion','',array('Mr.'=>'Mr.', 'Mrs.'=>'Mrs.', 'Miss'=>'Miss', 'Dr.'=>'Dr.', 'Ms.'=>'Ms.')); ?>
										<?php echo input_text('Mobile','phone[]','Mobile','','arrow_right', 'required', 'more_phone'); ?>
										<?php //echo input_text('Nationality','nationality','',''); ?>
										<?php echo input_text('Whats app Link','linkedin','',''); ?>
									</div>
									<div class="col-6">
										<?php echo input_text('First Name','first_name','First Name','', '', 'required'); ?>
										<?php echo input_text('Last Name','last_name','Last Name','', '', 'required'); ?>
										<?php //echo input_select('Contact type','contact_type','',array('Tenant'=>'Tenant','Landlord'=>'Landlord','Buyer'=>'Buyer','Seller'=>'Seller','Developer'=>'Developer','Job seeker'=>'Job seeker','Tele marketing'=>'Tele marketing')); ?>
										<?php echo input_text('Email','email[]','Email','','arrow_right', 'required', 'more_email'); ?>
										<?php echo input_text('Jole Role','job_role','Jole Role','',''); ?>
									</div>
								</div>
							</div>
					</div>
					<div class="col-5 pl-8">
						<div class="row m-0 g-0 border-box pt-12 pb-10">
							<h2 class="pl-16 pb-12">Assign Contact</h2>
							<div class="row bb-1 m-0 g-0 pl-16 pt-16 pb-8 pr-16">
								<div class="col-4 c-66 fs-12 lh-18 fw-400 pt-10">Sharing with</div>
								<div class="col-8 p-0">
								<ul class="list-inline pull-left">
									<li class="list-inline-item pl-0 pr-0 m-0" style="width: 220px;">
										<select name="sharing_with[]" multiple class="form-control getcontacts" style="border-radius: 6px; padding: 4px 6px;"></select>
									</li>
									<li class="list-inline-item pl-0 pr-0 m-0">
										<button type="button" id="trigger_share" class="btn-gray"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 0.75V11.25M0.75 6H11.25" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
											Add</button>
									</li>
								</ul>
							</div>
							</div>
							<div class="row bb-0 m-0 g-0 pl-16 pt-16 pb-8 pr-16 contact_creator">
								<div class="col-4 c-66 fs-12 lh-18 fw-400 pt-10">Contact Creator</div>	
								<div class="col-8 p-0">
									<ul class="list-inline m-0 pull-left">
										<li class="list-inline-item p-0 m-0 border" style="border-radius: 6px; padding: 4px 6px !important; width: 280px;">	
											<?php 
											/*
											@if(Auth::user()->image_icon)
												<img src="{{ URL::asset('public/upload/members/'.Auth::user()->image_icon.'-s.jpg') }}" width="24" height="24" alt="PICK" class="img-circle">
											@else
												<img src="{{ URL::asset('public/admin_assets/images/guy.jpg') }}" width="24" height="24" alt="PICK" class="img-circle" />
											@endif
											<a href="javascript:void(0)" class="fs-12 lh-18 fw-400">{{Auth::user()->full_name}}</a>
											*/ 
											?>
											<select name="contact_creator" class="form-control getusers" style="border-radius: 6px; padding: 4px 6px;"></select>
										</li>
									</ul>
								</div>
							</div>
						</div>
						<div class="row m-0 g-0 pt-12 pb-10" id="third_party">
						<div class="w-100 border-box">
							<div class="row m-0 g-0 bb-1">
								<div class="col-8 p-0">
									<h2 class="pl-16 pt-15 bb-0">Third Party Client</h2>
								</div>
								<div class="col-4 pt-12 pb-12 pr-12 hidden">
									<button id="add_client_box" class="btn_outline bor-4 pt-6 pb-6 pl-12 pr-12 fs-14 lh-18 fw-600 c-1d bg-ff pull-right">
										<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 0.75V11.25M0.75 6H11.25" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>&nbsp;
										Add Client
									</button>
								</div>
							</div>
						
							<div class="client_item pt-16 pl-16 pr-16 m-0" id="client_item_first">
								
								<div class="row bb-1 pb-9 m-0 g-0">
									<div class="col-12">
										<?php 
											echo input_text('Your Name','third_party_client_name','Your Name','', '', 'required'); 
											echo input_number('Commission %','third_party_client_commission','%','', 'arrow_right', 'required'); 
											echo input_text('Email','third_party_client_email','jon@xyz.com','','arrow_right', 'required');
											echo input_text('Mobile','third_party_client_mobile','Mobile','','arrow_right','required');
										?>
									</div>
								</div>
							</div>
							<div id="more_client"></div>
							
							<input type="hidden" id="add_client_btn_click_count" value="1" />
							<input type="hidden" name="contact_id" id="contact_id" value="" />
						</div>
						</div>
					</div>
					<input type="hidden" name="cuid" value="{{$cuid}}" />
					<input type="hidden" id="f_step" name="type" value="" />
					<input type="hidden" id="f2_step" name="sub_item_type" value="" />
					<input type="hidden" id="third_step" value="" />
					<input type="hidden" id="f1_step" name="item_type" value="" />
					<input type="hidden" id="individualid" name="individualid" value="" />
					<input type="hidden" id="developerid" name="developerid" value="" />
					<input type="hidden" id="compnayid" name="compnayid" value="" />
					<input type="hidden" id="connected_agent" name="connected_agent" value="" />
					<input type="hidden" id="connected_agency" name="connected_agency" value="" />
					<input type="hidden" id="connected_employee" name="connected_employee" value="" />
					<input type="hidden" id="represent_type" name="represent_type" value="" />
					<input type="hidden" id="current_click" value="" />
					<input type="hidden" id="current_step" value="1" />
					<input type="hidden" id="previous_step" value="0" />
				</div>
			</form>
		</div>
		<!-- step 6-->
        <div class="hidden p-20" id="step6">
			<div class="row pt-8 m-0 g-0">
			<div class="col-12 p-20">
				<h2 class="p-20">Thank you for adding new contact.</h2>
				<!--<p class="p-20">after submitting we will auto redirect to this contact preview page..</p>-->
				<button type="button" class="btn btn_outline p7_14 fs-14 lh-18 fw-600 c-1d" data-dismiss="modal">Skip</button>
				<a href="{{ url('/admin/inquiries/?action=addenquery_modal')}}" class="btn bg-green p7_14 fs-14 lh-18 fw-600 c-ff" id="add_enqery">Add Enquiry</a>
			</div>
			</div>
		</div>
		<!-- End Step -->
      </div>
      <div class="modal-footer pt-12 pb-12 pl-16 pr-16">
			<input type="hidden" id="resubmit" value="" />
			<button type="button" class="btn btn_outline p7_14 fs-14 lh-18 fw-600 c-1d" data-dismiss="modal">Cancel</button>
			@if(iupcheck('publish', 'contacts') == 1)
				<button type="button" class="btn bg-green p7_14 fs-14 lh-18 fw-600 c-ff disabled" id="next_btn">next</button>
			@endif
	  </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function(){
	$('#b2c').on('click', function(){
		$('#b2c').addClass('active_btn');
		$('#b2b').removeClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('b2c');
		$('#current_step').val('step1');
		$('#third_party').addClass('hidden');
	});
	$('#individual_1').on('click', function(){
		$('#individual_1').addClass('active_btn');
		$('#agency_1').removeClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('individual_1');
		$('#current_step').val('step2');
		$('#previous_step').val('step1');
		$('#third_party').addClass('hidden');
		$('#f1_step').val('Individual');
		$('#add_contact_detail input[name="company"]').parent().addClass('hidden');
		var third_step = $('#third_step').val();
		var represent_type = $('#represent_type').val();
		if(third_step !='B2B_2_1'){
			num_of_step(1,1, '#step2_1');
		}
		if(third_step =='B2B_2_1' && represent_type=='agent'){
			num_of_step(4,1, '#step2_1');
		}
		if(third_step =='B2B_2_1' && represent_type=='agency'){
			num_of_step(5,1, '#step2_1');
		}
	});
	$('#agency_1').on('click', function(){
		$('#agency_1').addClass('active_btn');
		$('#individual_1').removeClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('agency_1');
		var third_step = $('#third_step').val();
		var represent_type = $('#represent_type').val();
		if(third_step !='B2B_2_1'){
			$('#current_step').val('step2');
			$('#previous_step').val('step1');
			num_of_step(1,2, '#step2_1');
		}
		if(third_step =='B2B_2_1' && represent_type=='agent'){
			num_of_step(4,2, '#step2_1');
		}
		if(third_step =='B2B_2_1' && represent_type=='agency'){
			num_of_step(5,2, '#step2_1');
		}
		$('#third_party').removeClass('hidden');
		$('#f1_step').val('Company');
		
		$('.step5_label').html('Company');
		$('#add_contact_detail input[name="first_name"]').removeAttr('required');
		$('#add_contact_detail input[name="first_name"]').removeClass('required');
		$('#add_contact_detail input[name="first_name"]').parent().addClass('start_hide');
		
		$('#add_contact_detail input[name="last_name"]').removeAttr('required');
		$('#add_contact_detail input[name="last_name"]').removeClass('required');
		$('#add_contact_detail input[name="last_name"]').parent().addClass('start_hide');
		
	});
	$('#b2b').on('click', function(){
		$('#b2c').removeClass('active_btn');
		$('#b2b').addClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('b2b');
		$('#current_step').val('step1');
	});
	$('#B2B_2_1').on('click', function(){
		$('#B2B_2_1,#B2B_2_2, #B2B_2_3, #B2B_2_4, #B2B_2_5').removeClass('active_btn');
		$(this).addClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_step,#current_click').val('step2_2');
		$('#previous_step').val('step1');
		$('#f2_step').val($(this).attr('data-attr'));
		$('#third_step').val($(this).attr('id'));
		num_of_step(1,4, '#step2_2');
	});
	$('#B2B_2_2').on('click', function(){
		$('#B2B_2_1,#B2B_2_2,#B2B_2_3, #B2B_2_4, #B2B_2_5').removeClass('active_btn');
		$(this).addClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_step,#current_click').val('B2B_2_2');
		$('#previous_step').val('step1');
		$('#f2_step').val($(this).attr('data-attr'));
		$('#third_step').val($(this).attr('id'));
		num_of_step(1,3, '#step2_2');
	});
	$('#B2B_2_3').on('click', function(){
		$('#B2B_2_1,#B2B_2_2,#B2B_2_3, #B2B_2_4, #B2B_2_5').removeClass('active_btn');
		$(this).addClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_step,#current_click').val('B2B_2_3');
		$('#previous_step').val('step1');
		$('#f2_step').val($(this).attr('data-attr'));
		$('#third_step').val($(this).attr('id'));
		num_of_step(1,2, '#step2_2');
	});
	$('#B2B_2_4').on('click', function(){
		$('#B2B_2_1,#B2B_2_2,#B2B_2_3, #B2B_2_4, #B2B_2_5').removeClass('active_btn');
		$(this).addClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_step,#current_click').val('B2B_2_4');
		$('#previous_step').val('step1');
		$('#f2_step').val($(this).attr('data-attr'));
		$('#third_step').val($(this).attr('id'));
		num_of_step(1,3, '#step2_2');
	});
	$('#B2B_2_5').on('click', function(){
		$('#B2B_2_1,#B2B_2_2,#B2B_2_3, #B2B_2_4, #B2B_2_5').removeClass('active_btn');
		$(this).addClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_step,#current_click').val('B2B_2_5');
		$('#previous_step').val('step1');
		$('#f2_step').val($(this).attr('data-attr'));
		$('#third_step').val($(this).attr('id'));
		num_of_step(1,3, '#step2_2');
	});
	$('#agent').on('click', function(){
		$('#agent').addClass('active_btn');
		$('#agency').removeClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('step2_1_1');
		$('#current_step').val('step2');
		$('#previous_step').val('step1');
		$('#represent_type').val('agent');
		$('#third_party').addClass('hidden');
		$('#f1_step').val('agent');
		num_of_step(2,3, '#step2');
	});
	$('#agency').on('click', function(){
		$('#agency').addClass('active_btn');
		$('#agent').removeClass('active_btn');
		$('#next_btn').removeClass('disabled');
		$('#current_click').val('agency');
		$('#represent_type').val('agency');
		$('#current_step').val('step2');
		$('#previous_step').val('step1');
		$('#third_party').removeClass('hidden');
		$('#f1_step').val('agency');
		num_of_step(2,4, '#step2');
	});
	$('#next_btn').on('click', function(){
		var $c_click = $('#current_click').val();
		if($c_click == 'b2c'){
			$('#step1').addClass('hidden');
			$('#step2_1').removeClass('hidden');
			$('#current_click').val('step2_1');
			$('#f_step').val('b2c');
			$('#current_step').val('step2_1');
			$('#previous_step').val('b2c');
		}
		if($c_click == 'individual_1'){
			$('#step2_1,#step4_1,step3_1').addClass('hidden');
			$('#represent').val('individual');
			$('#step5').removeClass('hidden');
			$('#f1_step').val('individual');
			$('#previous_step').val('step2');
			$('#next_btn').text('Save');
			$('#add_new_contact .modal-dialog').addClass('mw-1188');
			$('#current_click').val('step5');
			$('#current_step').val('step5');
			var third_step = $('#third_step').val();
			if(third_step =='B2B_2_1'){
				num_of_step(5,0, '#step5');
			}else{
				num_of_step(2,0, '#step5');
			}
		}
		if($c_click == 'b2b'){
			$('#next_btn').text('Next');
			$('#add_new_contact .modal-dialog').addClass('mw-1024');
			$('#step1,#step2,#step2_1').addClass('hidden');
			$('#step2_2').removeClass('hidden');
			$('#current_step').val('step2_2');
			$('#f_step').val('b2b');
			$('#previous_step').val('step1');
		}
		if($c_click == 'step2_2'){
			$('#add_new_contact .modal-dialog').removeClass('mw-1024');
			$('#step1,#step2_2').addClass('hidden');
			$('#step2').removeClass('hidden');
			$('#current_click,#current_step').val('step2');
			num_of_step(2,3, '#step2');
		}
		if($c_click == 'individual'){
			$('#step2').addClass('hidden');
			$('#previous_step').val('step2');
			$('#represent').val('individual');
			//
			$('#step4_1').addClass('hidden');
			$('#step3_1').removeClass('hidden');
			$('#current_click').val('individual_detail');
			$('#current_step').val('step3');
		}
		if($c_click == 'B2B_2_2'){
			$('#add_new_contact .modal-dialog').removeClass('mw-1188');
			$('#add_new_contact .modal-dialog').removeClass('mw-1024');
			$('#step2_2').addClass('hidden');
			$('#step2_3').removeClass('hidden');
			$('#current_step').val('B2B_2_2');
			$('#previous_step').val('step2');
			num_of_step(2,2, '#step2_3');
			var developer = $("#add_more_developer input[name='developer']").val();
			//var mobile = $("#add_more_developer input[name='mobile']").val();
			var email = $("#add_more_developer input[name='email']").val();
			var status = $("#add_more_developer #status").val();
			
			if (developer.length < 1) {
				$('#add_more_developer input[name="developer"]').focus();
			}else if(email.length < 1){
				$('#add_more_developer input[name="email"]').focus();
			}else if(status.length < 1){
				$('#add_more_developer #status').focus();
			}else{
				// Add details to contact
				$("#add_contact_detail input[name='first_name']").val($("#add_more_developer input[name='developer']").val());
				$("#add_contact_detail input[name='email[]']").val($("#add_more_developer input[name='email']").val());
				//$("#add_contact_detail input[name='phone[]']").val($("#add_more_developer input[name='mobile']").val());
				// end details to contact
				var form_data = $('#add_more_developer').serialize();
				$.ajax({
					url:'{{ url('/')}}/admin/developer_add',
					type: "POST",
					data:  form_data,
					success: function(data){
						$('#developerid').val(data);
						$('#step2_3,#add_agent_form').addClass('hidden');
						$('#step4,#add_employee_form').removeClass('hidden');
						$('#current_click').val('step4');
						$('#current_step').val('step4');
						num_of_step(3,1, '#step4');
					},error: function(e){
						console.log(e);
					}
				});
			}
		}
		if($c_click == 'B2B_2_3'){
			$('#add_new_contact .modal-dialog').removeClass('mw-1188');
			$('#add_new_contact .modal-dialog').removeClass('mw-1024');
			$('#step2_2').addClass('hidden');
			$('#step2_4').removeClass('hidden');
			$('#current_step').val('B2B_2_3');
			$('#previous_step').val('step2');
			num_of_step(2,1, '#step2_4');
			var developer = $("#add_more_vendor input[name='vendor']").val();
			var mobile = $("#add_more_vendor input[name='mobile']").val();
			var email = $("#add_more_vendor input[name='email']").val();
			var status = $("#add_more_vendor #status").val();
			if (developer.length < 1) {
				$('#add_more_vendor input[name="vendor"]').focus();
			}else if(mobile.length < 1){
				$('#add_more_vendor input[name="mobile"]').focus();
			}else if(email.length < 1){
				$('#add_more_vendor input[name="email"]').focus();
			}else if(status.length < 1){
				$('#add_more_vendor #status').focus();
			}else{
				// Add details to contact
				$("#add_contact_detail input[name='first_name']").val($("#add_more_vendor input[name='vendor']").val());
				$("#add_contact_detail input[name='email[]']").val($("#add_more_vendor input[name='email']").val());
				$("#add_contact_detail input[name='phone[]']").val($("#add_more_vendor input[name='mobile']").val());
				// end details to contact
				var form_data = $('#add_more_vendor').serialize();
				$.ajax({
					url:'{{ url('/')}}/admin/vendor_add',
					type: "POST",
					data:  form_data,
					success: function(data){
						$('#developerid').val(data);
						$('#step2_4,#add_agent_form').addClass('hidden');
						$('#step4,#add_employee_form').removeClass('hidden');
						$('#current_click').val('step4');
						$('#current_step').val('step4');
						num_of_step(3,0, '#step4');
					},error: function(e){
						console.log(e);
					}
				});
			}
		}
		if($c_click == 'step3' || $c_click == 'agency_1' || $c_click == 'B2B_2_4' || $c_click == 'B2B_2_5'){
			$('#current_step').val('step3');
			$('#previous_step').val('step2');
			$('#step2, #step2_1').addClass('hidden');
			var f_step = $('#f_step').val();
			var f1_step = $('#f1_step').val();
			var third_step = $('#third_step').val();
			var represent_type = $('#represent_type').val();
			if($c_click == 'B2B_2_4' || $c_click == 'B2B_2_5'){
				$('#step2_2').addClass('hidden');
				$('#add_new_contact .modal-dialog').removeClass('mw-1024');
				$('#add_agent_form, #step2_2').addClass('hidden');
				num_of_step(2,2, '#step3');
			}
			$('#step3').removeClass('hidden');
			if(f_step == 'b2c'){
				num_of_step(2,1, '#step3');
			}
			if(third_step == 'B2B_2_1' && represent_type == 'agent'){
				num_of_step(5,1, '#step3');
			}
			if(third_step == 'B2B_2_1' && represent_type == 'agency'){
				num_of_step(6,1, '#step3');
			}
			var company_name = $('#company_name').val();
			var company_field = $('#company_field').val();
			if (company_name.length < 1) {
				$('#company_name').focus();
			}else if(company_field.length < 1){
				$('#company_field').focus();
			}else{
				var form_data = $('#add_company').serialize();
				$.ajax({
					url:'{{ url('/')}}/admin/company_add',
					type: "POST",
					data:  form_data,
					success: function(data){
						$('#compnay_id').val(data);
						$('#compnayid').val(data);
						if(f_step == 'b2c'){
							$('#add_new_contact .modal-dialog').addClass('mw-1188');
							$('#step3,#step4,#third_party').addClass('hidden');
							$('#step5').removeClass('hidden');
							$('#current_click,#current_step').val('step5');
							$('#previous_step').val('step3');	
							num_of_step(3,0, '#step5');
						}else{
							$('#step3').addClass('hidden');
							var third_step = $('#third_step').val();
							if(third_step == 'B2B_2_1'){
								$('#add_new_contact .modal-dialog').addClass('mw-1188');
								$('#step3,#step4,#third_party').addClass('hidden');
								$('#step5').removeClass('hidden');
								$('#current_click,#current_step').val('step5');
								$('#previous_step').val('step6');
								if(third_step == 'B2B_2_1' && represent_type == 'agent'){
									num_of_step(6,0, '#step5');
								}
								if(third_step == 'B2B_2_1' && represent_type == 'agency'){
									num_of_step(7,0, '#step5');
								}
							}else if(third_step == 'B2B_2_3' || third_step == 'B2B_2_4' || third_step == 'B2B_2_5'){
								$('#add_employee_form,#step4').removeClass('hidden');
								$('#add_agent_form').addClass('hidden');
								$('#current_click').val('step4');
								$('#current_step').val('step4');
								$('#previous_step').val('step3');
								if(third_step == 'B2B_2_4' || third_step == 'B2B_2_5'){
									num_of_step(3,1, '#step4');
								}
							}else{
								$('#add_employee_form').addClass('hidden');
								$('#add_agent_form,#step4').removeClass('hidden');
								$('#current_click').val('step4');
								$('#current_step').val('step4');
								$('#previous_step').val('step3');
							}								
						}
					},error: function(e){
						console.log(e);
					}
				});
			}
		}
		if($c_click == 'individual_detail'){
			$('#current_step').val('individual_detail');
			$('#previous_step').val('step3_1');
			var your_name = $('#add_individual #your_name').val();
			var your_role = $('#add_individual #your_role').val();
			if (your_name.length < 1) {
				$('#add_individual #your_name').css('border', '1px solid red');
			}else if(your_role.length < 1){
				$('#add_individual #your_role').css('border', '1px solid red');
			}else{
				var form_data = $('#add_individual').serialize();
				$.ajax({
					url:'{{ url('/')}}/admin/individual_add',
					type: "POST",
					data:  form_data,
					success: function(data){
						$('#individualid').val(data);
						$('#step3_1').addClass('hidden');
						$('#step5').removeClass('hidden');
						$('#next_btn').text('Save');
						$('#add_new_contact .modal-dialog').addClass('mw-1188');
						$('#current_click').val('step5');
						$('#current_step').val('step5');
					},error: function(e){
						console.log(e);
					}
				});
			}
		}
		if($c_click == 'step4' || $c_click == 'step2_1_1'){
			$('#current_step').val('step4');
			$('#previous_step').val('step3');
			var third_step = $('#third_step').val();
			var f1_step = $('#f1_step').val();
			if(third_step == 'B2B_2_2' || third_step == 'B2B_2_3' || third_step == 'B2B_2_4' || third_step == 'B2B_2_5'){
				var form_data = $('#add_more_employee').serialize();
				var first_name = $("#add_more_employee input[name='first_name[]']").val();
				var last_name = $("#add_more_employee input[name='last_name[]']").val();
				var email = $("#add_more_employee input[name='email[]']").val();
				var mobile = $("#add_more_employee input[name='mobile[]']").val();
				var search1 = $("#search_input5").val();
				if(search1.length > 0){
					$.ajax({
							url:'{{ url('/')}}/admin/employee_add',
							type: "POST",
							data:  form_data,
							success: function(data){
								$('#preview_employee_form').removeClass('hidden');
								$('#preview_agent_form, #preview_agency_form').addClass('hidden');
								$('#preview_employee').html(data);
								$('#step4').addClass('hidden');
								$('#step4_1').removeClass('hidden');
								$('#current_click').val('preview_employee');
								if(third_step == 'B2B_2_2'){
									$('#connected_employee').val($('#connected_employees').val());
									$('#next_btn').text('Save');
									$('#current_click').val('preview_employee');
									num_of_step(4,0, '#step4_1');
								}else if(third_step == 'B2B_2_3'){
									$('#connected_employee').val($('#connected_employees').val());
									$('#next_btn').text('Save');
									num_of_step(3,0, '#step4_1');
								}else{
									$('#current_step').val('step4_1');
									$('#previous_step').val('step4');
									if(third_step == 'B2B_2_4' || third_step == 'B2B_2_5'){
										num_of_step(3,1, '#step4_1');
									}
								}
							},error: function(e){
								console.log(e);
							}
						});
				}else{
					if(first_name.length < 1){
						$("#add_more_employee input[name='first_name[]']").focus();
					}else if(last_name.length < 1){
						$("#add_more_employee input[name='last_name[]']").focus();
					}else if(email.length < 1){
						$("#add_more_employee input[name='email[]']").focus();
					}else if(mobile.length < 1){
						$("#add_more_employee input[name='mobile[]']").focus();
					}else{
						
						$.ajax({
							url:'{{ url('/')}}/admin/employee_add',
							type: "POST",
							data:  form_data,
							success: function(data){
								$('#preview_employee_form').removeClass('hidden');
								$('#preview_agent_form, #preview_agency_form').addClass('hidden');
								$('#preview_employee').html(data);
								$('#step4').addClass('hidden');
								$('#step4_1').removeClass('hidden');
								$('#current_click').val('preview_employee');
								if(third_step == 'B2B_2_2'){
									$('#next_btn').text('Save');
									$('#current_click').val('preview_employee');
									num_of_step(4,0, '#step4_1');
								}else if(third_step == 'B2B_2_3'){
									$('#next_btn').text('Save');
									num_of_step(3,0, '#step4_1');
								}else{
									$('#current_step').val('step4_1');
									$('#previous_step').val('step4');
									if(third_step == 'B2B_2_4' || third_step == 'B2B_2_5'){
										num_of_step(3,1, '#step4_1');
									}
								}
								//document.getElementById("add_more_agent").reset();
							},error: function(e){
								console.log(e);
							}
						});
					}
				}
			}else{
				
				if($c_click == 'step2_1_1' && third_step == 'B2B_2_1' && f1_step == 'agent'){ 
					$('#step4').removeClass('hidden'); 
					$('#step2').addClass('hidden');
					num_of_step(3,2, '#step4');
				}
				if($c_click == 'step2_1_1' && third_step == 'B2B_2_1' && f1_step == 'agency'){
					$('#step4').removeClass('hidden'); 
					$('#step2').addClass('hidden');
					num_of_step(4,2, '#step4');
				}
				var form_data = $('#add_more_agent').serialize();
				var name = $("#add_more_agent input[name='name[]']").val();
				var aos = $("#add_more_agent input[name='aos[]']").val();
				var email = $("#add_more_agent input[name='email[]']").val();
				var mobile = $("#add_more_agent input[name='mobile[]']").val();
				var search = $("#search_input4").val();
				if(search.length > 0){
					$.ajax({
							url:'{{ url('/')}}/admin/agent_add',
							type: "POST",
							data:  form_data,
							success: function(data){
								$('#preview_employee_form, #preview_agency_form').addClass('hidden');
								$('#preview_agent_form').removeClass('hidden');
								$('#preview_agents').html(data);
								$('#step4').addClass('hidden');
								$('#step4_1').removeClass('hidden');
								$('#current_click').val('preview_agents');
								$('#current_step').val('step4_1');
								$('#previous_step').val('step4');
								if(third_step == 'B2B_2_1' && f1_step == 'agency'){
									num_of_step(4,2, '#step4_1');
								}
								if(third_step == 'B2B_2_1' && f1_step == 'agent'){
									num_of_step(3,2, '#step4_1');
								}
							},error: function(e){
								console.log(e);
							}
						});
				}else{
					if(name.length < 1){
						$("#add_more_agent input[name='name[]']").focus();
					}else if(aos.length < 1){
						$("#add_more_agent input[name='aos[]']").focus();
					}else if(email.length < 1){
						$("#add_more_agent input[name='email[]']").focus();
					}else if(mobile.length < 1){
						$("#add_more_agent input[name='mobile[]']").focus();
					}else{
						
						$.ajax({
							url:'{{ url('/')}}/admin/agent_add',
							type: "POST",
							data:  form_data,
							success: function(data){
								$('#preview_employee_form, #preview_agency_form').addClass('hidden');
								$('#preview_agent_form').removeClass('hidden');
								$('#preview_agents').html(data);
								$('#step4').addClass('hidden');
								$('#step4_1').removeClass('hidden');
								$('#current_click').val('preview_agents');
								$('#current_step').val('step4_1');
								$('#previous_step').val('step4');
								if(third_step == 'B2B_2_1' && f1_step == 'agency'){
									num_of_step(5,1, '#step4_1');
								}
								if(third_step == 'B2B_2_1' && f1_step == 'agent'){
									num_of_step(3,2, '#step4_1');
								}
								//document.getElementById("add_more_agent").reset();
							},error: function(e){
								console.log(e);
							}
						});
					}
				}
			}
		}
		if($c_click == 'agency'){
			$('#current_step').val('step4');
			$('#previous_step').val('step3');
			$('#step2, #add_agent_form, #add_employee_form').addClass('hidden');
			$('#step4, #add_agency_form').removeClass('hidden'); 
			var form_data = $('#add_more_agency').serialize();
			var owner_name = $("#add_more_agency input[name='owner_name']").val();
			var office_name = $("#add_more_agency input[name='office_name']").val();
			var email = $("#add_more_agency input[name='email']").val();
			var phone_number = $("#add_more_agency input[name='phone']").val();
			var orn = $("#add_more_agency input[name='orn']").val();
			var third_step = $('#third_step').val();
			if(third_step =='B2B_2_1'){
				num_of_step(3,3, '#step4');
			}
			var search = $("#search_input7").val();
			if(search != null && search.length > 0){
				$.ajax({
						url:'{{ url('/')}}/admin/agency_add',
						type: "POST",
						data:  form_data,
						success: function(data){
							var agency_id = $('#agency_id').val();
							$('#connected_agency').val(agency_id);
							$('#add_agency_form, #add_employee_form').addClass('hidden');
							$('#step4,#add_agent_form').removeClass('hidden');
							$('#current_click').val('step2_1_1');
							$('#current_step').val('step4_1');
							$('#previous_step').val('step4');
							if(third_step =='B2B_2_1'){
								num_of_step(4,2, '#step4');
							}
						},error: function(e){
							console.log(e);
						}
					});
			}else{
				if(owner_name.length < 1){
					$("#add_more_agency input[name='owner_name']").focus();
				}else if(email.length < 1){
					$("#add_more_agency input[name='email']").focus();
				}else if(phone_number.length < 1){
					$("#add_more_agency input[name='phone']").focus();
				}else{
					
					$.ajax({
						url:'{{ url('/')}}/admin/agency_add',
						type: "POST",
						data:  form_data,
						success: function(data){
							var agency_id = $('#agency_id').val();
							$('#connected_agency').val(agency_id);
							$('#preview_employee_form, #preview_agent_form, #preview_agency_form').addClass('hidden');
							$('#add_agency_form, #add_employee_form').addClass('hidden');
							$('#step4,#add_agent_form').removeClass('hidden');
							$('#current_click').val('step2_1_1');
							$('#current_step').val('step4_1');
							$('#previous_step').val('step4');
							if(third_step =='B2B_2_1'){
								num_of_step(4,2, '#step4');
							}
						},error: function(e){
							console.log(e);
						}
					});
				}
			}
		}
		if($c_click =='preview_agents'){
			$('#step4_1').addClass('hidden');
			$('#step2_1').removeClass('hidden');
			$('#current_click').val('step2_1');
			$('#current_step').val('step5');
			$('#previous_step').val('step4_1');
			var connected_agent = $('#connected_agents').val();
			$('#connected_agent').val(connected_agent);	
			var third_step = $('#third_step').val();
			var f1_step = $('#f1_step').val();
			if(third_step == 'B2B_2_1' && f1_step == 'agent'){
				num_of_step(4,1, '#step2_1');
			}
			if(third_step == 'B2B_2_1' && f1_step == 'agency'){
				num_of_step(5,1, '#step2_1');
			}
		}
		if($c_click =='preview_employee'){
			var third_step = $('#third_step').val();
			$('#step4_1').addClass('hidden');
			if(third_step == 'B2B_2_4' || third_step == 'B2B_2_5'){
				var connected_employees = $('#connected_employees').val();
				$('#connected_employee').val(connected_employees);
				$('#step5').removeClass('hidden');
				$('#next_btn').text('Save');
				$('#add_new_contact .modal-dialog').addClass('mw-1188');
				$('#current_click,#current_step').val('step5');
				$('#previous_step').val('step4_1');
				num_of_step(4,0, '#step5');
			}else if(third_step == 'B2B_2_2' || third_step == 'B2B_2_3'){
				$('#step6').removeClass('hidden');
				$('#next_btn').addClass('hidden');
				var form_data = $('#add_contact_detail').serialize();
				$.ajax({
					url:'{{ url('/')}}/admin/add_contact',
					type: "POST",
					data:  form_data,
					success: function(data){
						console.log('inserted');
					},error: function(e){
						console.log(e);
					}
				});
			}else{
				$('#step6').removeClass('hidden');
				$('#next_btn').addClass('hidden');
			}
		}
		if($c_click =='preview_agency'){
			$('#step4_1').addClass('hidden');
			$('#step5').removeClass('hidden');
			$('#next_btn').text('Save');
			$('#add_new_contact .modal-dialog').addClass('mw-1188');
			$('#current_click,#current_step').val('step5');
			$('#previous_step').val('step4_1');
			var connected_agent = $('#connected_agency').val();
			$('#connected_agency').val(connected_agent);				
		}
		if($c_click =='step5'){
			$('#current_step').val('step5');
			$('#previous_step').val('step4');
			var first_name 	= $("#add_contact_detail input[name='first_name']").val();
			var last_name 	= $("#add_contact_detail input[name='last_name']").val();
			var email 		= $("#add_contact_detail input[name='email[]']").val();
			var mobile 		= $("#add_contact_detail input[name='phone[]']").val();
			if(first_name.length < 1){
				$("#add_contact_detail input[name='first_name']").focus();
			}else if(email.length < 1){
				$("#add_contact_detail input[name='email[]']").focus();
			}else if(mobile.length < 1){
				$("#add_contact_detail input[name='phone[]']").focus();
			}else{
				var form_data = $('#add_contact_detail').serialize();
				$.ajax({
					url:'{{ url('/')}}/admin/add_contact',
					type: "POST",
					data:  form_data,
					success: function(data){
						$('#next_btn').addClass('hidden');
						$('#step5').addClass('hidden');
						$('#add_new_contact .modal-dialog').removeClass('mw-1188');
						$('#step6').removeClass('hidden');
						$('#current_click').val('step6');
						document.getElementById("add_contact_detail").reset();
						/*
						setTimeout(function() {
						   window.location.href = '{{ url('/admin/contact/edit/')}}/'+ data
						  }, 5000);
						  */
					},error: function(e){
						console.log(e);
					}
				});
			}
		}
		
		
	});
	// Add More Agent
	$('#add_agent_box').on('click', function(){
		var agent_btn_click_count = $('#add_agent_btn_click_count').val();
		agent_btn_click_count = parseInt(agent_btn_click_count) + 1;
		$('#add_agent_btn_click_count').val(agent_btn_click_count);
		var add_more_agent = '<div class="agent_item pt-16 pl-16 pr-16 m-0" id="agent_item_'+agent_btn_click_count+'"><div class="fs-14 lh-20 fw-500 c-10 pb-12">';
		add_more_agent += '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#EBE9FE"/><path d="M11.9998 12C13.8408 12 15.3332 10.5077 15.3332 8.66671C15.3332 6.82576 13.8408 5.33337 11.9998 5.33337C10.1589 5.33337 8.6665 6.82576 8.6665 8.66671C8.6665 10.5077 10.1589 12 11.9998 12Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.8065 14.4933L14.4465 16.8534C14.3532 16.9467 14.2665 17.12 14.2465 17.2467L14.1199 18.1467C14.0732 18.4733 14.2999 18.7 14.6265 18.6533L15.5265 18.5267C15.6532 18.5067 15.8332 18.42 15.9199 18.3267L18.2799 15.9667C18.6865 15.56 18.8799 15.0867 18.2799 14.4867C17.6865 13.8933 17.2132 14.0867 16.8065 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.4668 14.8334C16.6668 15.5534 17.2268 16.1134 17.9468 16.3134" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		add_more_agent += '&nbsp; Agent '+agent_btn_click_count+'<a href="javascript:void(0)" class="pull-right agent_delete"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 5L5 15M5 5L15 15" stroke="#98A2B3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div><div class="row bb-1 pb-9 m-0 g-0"><div class="col-6 pr-8">';
		add_more_agent += '<?php echo input_text("Agents Name","name[]","Name", "", "", "required"); ?>';
		add_more_agent += '<?php echo input_text("Agents Nationality","nationality[]","Nationality", "", "", ""); ?>';
		add_more_agent += '<?php echo input_text("Agents BRN","Brn[]","Brn", "", "", ""); ?>';
		add_more_agent += '<?php echo input_text('Agents Mobile','mobile[]','Mobile','','arrow_right','required'); ?>';
		add_more_agent += '<?php echo input_text('Agents Designation','designation[]','Designation','', '', ''); ?>';
		add_more_agent += '</div><div class="col-6">';
		add_more_agent += '<?php echo input_select('Agents Languages','languages[]','',$lang); ?>';
		add_more_agent += '<?php echo input_text('Agents AOS','aos[]','Aos','', '', ''); ?>';
		add_more_agent += '<?php echo input_text('Company','company[]','Company','', '', ''); ?>';
		add_more_agent += '<?php echo input_text('Agents Email','email[]','jon@xyz.com','','arrow_right', 'required'); ?>';
		add_more_agent += '</div></div></div>';
		$('#more_agent').append(add_more_agent);
		$("input[name='mobile[]']").intlTelInput({"initialCountry":"ae"});
	});
	// Add More Agency
	$('#add_agency_box').on('click', function(){
		var agency_btn_click_count = $('#add_agency_btn_click_count').val();
		agency_btn_click_count = parseInt(agency_btn_click_count) + 1;
		$('#add_agency_btn_click_count').val(agency_btn_click_count);
		var add_more_agency = '<div class="agency_item pt-16 pl-16 pr-16 m-0" id="agency_item_'+agency_btn_click_count+'"><div class="fs-14 lh-20 fw-500 c-10 pb-12">';
		add_more_agency += '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#EBE9FE"/><path d="M11.9998 12C13.8408 12 15.3332 10.5077 15.3332 8.66671C15.3332 6.82576 13.8408 5.33337 11.9998 5.33337C10.1589 5.33337 8.6665 6.82576 8.6665 8.66671C8.6665 10.5077 10.1589 12 11.9998 12Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.8065 14.4933L14.4465 16.8534C14.3532 16.9467 14.2665 17.12 14.2465 17.2467L14.1199 18.1467C14.0732 18.4733 14.2999 18.7 14.6265 18.6533L15.5265 18.5267C15.6532 18.5067 15.8332 18.42 15.9199 18.3267L18.2799 15.9667C18.6865 15.56 18.8799 15.0867 18.2799 14.4867C17.6865 13.8933 17.2132 14.0867 16.8065 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.4668 14.8334C16.6668 15.5534 17.2268 16.1134 17.9468 16.3134" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		add_more_agency += '&nbsp; Agency '+agency_btn_click_count+'<a href="javascript:void(0)" class="pull-right agency_delete"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 5L5 15M5 5L15 15" stroke="#98A2B3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div><div class="row bb-1 pb-9 m-0 g-0"><div class="col-6 pr-8">';
		add_more_agency += '<?php echo input_text("Owner Name","owner_name[]","Owner Name", "", "", "required"); ?>';
		add_more_agency += '<?php echo input_text('Email','email[]','jon@xyz.com','','arrow_right', 'required'); ?>';
		add_more_agency += '<?php echo input_text("Orn","orn[]","Orn", "", "", ""); ?>';		
		add_more_agency += '</div><div class="col-6">';
		add_more_agency += '<?php echo input_text('Office Name','office_name[]','Office Name','', '', ''); ?>';
		add_more_agency += '<?php echo input_text('Phone Number','phone[]','Phone Number','','arrow_right','required'); ?>';		
		add_more_agency += '</div></div></div>';
		$('#more_agency').append(add_more_agency);
		$("input[name='phone[]']").intlTelInput({"initialCountry":"ae"});
	});
	// Add More Client
	$('#add_client_box').on('click', function(){
		var client_btn_click_count = $('#add_client_btn_click_count').val();
		client_btn_click_count = parseInt(client_btn_click_count) + 1;
		$('#add_client_btn_click_count').val(client_btn_click_count);
		var add_more_client = '<div class="client_item pt-16 pl-16 pr-16 m-0" id="agent_item_'+client_btn_click_count+'"><div class="fs-14 lh-20 fw-500 c-10 pb-12">';
		add_more_client += '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#EBE9FE"/><path d="M11.9998 12C13.8408 12 15.3332 10.5077 15.3332 8.66671C15.3332 6.82576 13.8408 5.33337 11.9998 5.33337C10.1589 5.33337 8.6665 6.82576 8.6665 8.66671C8.6665 10.5077 10.1589 12 11.9998 12Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.8065 14.4933L14.4465 16.8534C14.3532 16.9467 14.2665 17.12 14.2465 17.2467L14.1199 18.1467C14.0732 18.4733 14.2999 18.7 14.6265 18.6533L15.5265 18.5267C15.6532 18.5067 15.8332 18.42 15.9199 18.3267L18.2799 15.9667C18.6865 15.56 18.8799 15.0867 18.2799 14.4867C17.6865 13.8933 17.2132 14.0867 16.8065 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.4668 14.8334C16.6668 15.5534 17.2268 16.1134 17.9468 16.3134" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		add_more_client += '&nbsp; Client '+client_btn_click_count+'<a href="javascript:void(0)" class="pull-right client_delete"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 5L5 15M5 5L15 15" stroke="#98A2B3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div><div class="row bb-1 pb-9 m-0 g-0"><div class="col-12">';
		add_more_client += '<?php echo input_text("Your Name","your_name[]","Your Name", "", "", "required"); ?>';
		add_more_client += '<?php echo input_text("Email","email[]","jon@xyz.com","","arrow_right", "required"); ?>';
		add_more_client += '<?php echo input_text("Mobile","mobile[]","Mobile","","arrow_right", "required"); ?>';
		add_more_client += '</div></div></div>';
		$('#more_client').append(add_more_client);
		$("input[name='mobile[]']").intlTelInput({"initialCountry":"ae"});
	});
	// Add More Employee
	$('#add_employee_box').on('click', function(){
		var employee_btn_click_count = $('#add_employee_btn_click_count').val();
		employee_btn_click_count = parseInt(employee_btn_click_count) + 1;
		$('#add_employee_btn_click_count').val(employee_btn_click_count);
		var add_more_employee = '<div class="agent_item pt-16 pl-16 pr-16 m-0" id="agent_item_'+employee_btn_click_count+'"><div class="fs-14 lh-20 fw-500 c-10 pb-12">';
		add_more_employee += '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="24" height="24" rx="5" fill="#EBE9FE"/><path d="M11.9998 12C13.8408 12 15.3332 10.5077 15.3332 8.66671C15.3332 6.82576 13.8408 5.33337 11.9998 5.33337C10.1589 5.33337 8.6665 6.82576 8.6665 8.66671C8.6665 10.5077 10.1589 12 11.9998 12Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.8065 14.4933L14.4465 16.8534C14.3532 16.9467 14.2665 17.12 14.2465 17.2467L14.1199 18.1467C14.0732 18.4733 14.2999 18.7 14.6265 18.6533L15.5265 18.5267C15.6532 18.5067 15.8332 18.42 15.9199 18.3267L18.2799 15.9667C18.6865 15.56 18.8799 15.0867 18.2799 14.4867C17.6865 13.8933 17.2132 14.0867 16.8065 14.4933Z" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M16.4668 14.8334C16.6668 15.5534 17.2268 16.1134 17.9468 16.3134" stroke="#6938EF" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M6.27344 18.6667C6.27344 16.0867 8.84012 14 12.0001 14C12.6935 14 13.3601 14.1 13.9801 14.2867" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		add_more_employee += '&nbsp; Employee '+employee_btn_click_count+'<a href="javascript:void(0)" class="pull-right employee_delete"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 5L5 15M5 5L15 15" stroke="#98A2B3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></div><div class="row bb-1 pb-9 m-0 g-0"><div class="col-6 pr-8">';
		add_more_employee += '<?php echo input_text("Employee First Name","first_name[]","Employee First Name", "", "", "required"); ?>';
		add_more_employee += '<?php echo input_text("Employee Email","email[]","jon@xyz.com","","arrow_right", "required"); ?>';
		add_more_employee += '<?php echo input_select("ORN Number","orn_number[]","",array("322232322"=>"322232322","322232323"=>"322232323")); ?>';
		add_more_employee += '</div><div class="col-6">';
		add_more_employee += '<?php echo input_text("Employee Last name","last_name[]","Employee Last name", "", "", ""); ?>';
		add_more_employee += '<?php echo input_text("Employee Mobile","mobile[]","Mobile","","arrow_right", "required"); ?>';
		add_more_employee += '<?php echo input_select("Languages","mobile[]","",array('english'=>'English', 'hindi'=>'Hindi')); ?>';
		add_more_employee += '</div></div></div>';
		$('#more_employee').append(add_more_employee);
	});
	$('.previous_step').on('click', function(){
		var f_step = $('#f_step').val();
		var f1_step = $('#f1_step').val();
		var f2_step = $('#f2_step').val();
		var third_step = $('#third_step').val();
		var represent_type = $('#represent_type').val();
		var current_step = $('#current_step').val();
		var previous_step = $('#previous_step').val();
		var current_click = $('#current_click').val();
		//alert('f_step:'+f_step+' f1_step:'+f1_step+' f2_step:'+f2_step+' current_step:'+current_step+' previous_step:'+previous_step+' third_step:'+third_step+' represent_type:'+represent_type+' current_click: '+current_click);
		$('#add_new_contact .modal-dialog').removeClass('mw-1024');
		$('#step1,#step2_1,#step2_2,#step2_3,#step2_4,#step2,#step3,#step3_1,#step4,#step4_1,#step5,#step6').addClass('hidden');
		if(f_step == 'b2b'){
			if((current_step == 'step3' && previous_step == 'step2') || 
			(current_step == 'B2B_2_5' && previous_step == 'step1') || 
			(current_step == 'B2B_2_4' && previous_step == 'step1') || 
			(current_step == 'B2B_2_3' && previous_step == 'step1') || 
			(current_step == 'B2B_2_2' && previous_step == 'step1') || 
			(current_step == 'step2_2' && previous_step == 'step1') && 
			(third_step== '' || third_step== 'B2B_2_1' || third_step== 'B2B_2_2' || third_step== 'B2B_2_3' || third_step== 'B2B_2_4' || third_step== 'B2B_2_5')){
				$('#previous_step').val('');
				$('#step1').removeClass('hidden');
				$('#current_step,#current_click').val('step1');
				$('#b2b').trigger('click');
			}
			
			if(third_step== 'B2B_2_1'){
				if((current_step == 'step2' && previous_step == 'step1' && represent_type == '' && f1_step == '') || 
				(current_step == 'step2' && previous_step == 'step1' && represent_type == 'agent' && current_click == 'step2_1_1')){
					$('#step2_2').removeClass('hidden');
					$('#third_step').val('');
					$('#current_click, #current_step').val('step2_2');
					$('#previous_step').val('step1');
					$('#add_new_contact .modal-dialog').addClass('mw-1024');
				}
				if(current_step == 'step2' && previous_step == 'step1' && represent_type == 'agent' && (current_click == 'agent_1' || current_click == 'individual_1')){
					$('#step4_1').removeClass('hidden');
					$('#represent_type, #f1_step').val('agent');
					$('#current_click').val('preview_agents');
					$('#current_step').val('step4_1');
					$('#previous_step').val('step4');
				}
				if(current_step == 'step4' && previous_step == 'step3' && represent_type == 'agent' && f1_step == 'agent'){
					$('#step2').removeClass('hidden');
					$('#current_click').val('step2_1_1');
					$('#represent_type, #f1_step').val('agent');
					$('#current_step').val('step2');
					$('#previous_step').val('step1');
				}
				if(current_step == 'step4_1' && previous_step == 'step4' && represent_type == 'agent' && f1_step == 'agent'){
					$('#step4').removeClass('hidden');
					$('#current_click').val('step2_1_1');
					$('#represent_type, #f1_step').val('agent');
					$('#current_step').val('step4');
					$('#previous_step').val('step3');
				}
				if((current_step == 'individual_1' && previous_step == 'step1') || (current_step == 'step5' && previous_step == 'step4_1') && represent_type == 'agent' && (f1_step == 'agent' || f1_step == 'Company')){
					$('#step4_1').removeClass('hidden');
					$('#represent_type, #f1_step').val('agent');
					$('#current_click').val('preview_agents');
					$('#current_step').val('step4_1');
					$('#previous_step').val('step4');
				}
				if(current_step == 'step5' && previous_step == 'step2' && represent_type == 'agent' && f1_step == 'individual'){
					$('#step2_1').removeClass('hidden');
					$('#add_new_contact .modal-dialog').removeClass('mw-1188');
					$('#next_btn').text('Next');
					$('#represent_type, #f1_step').val('agent');
					$('#current_step').val('individual_1');
					$('#current_click').val('individual_1');
					$('#previous_step').val('step1');
				}
				
				if(current_step == 'step2' && previous_step == 'step1' && represent_type == 'agency' && f1_step != 'individual'){
					if(f1_step == 'agency'){
						$('#step2_2').removeClass('hidden');
						$('#third_step').val('');
						$('#current_click, #current_step').val('step2_2');
						$('#previous_step').val('step1');
						$('#add_new_contact .modal-dialog').addClass('mw-1024');
					}else{
						$('#step4_1').removeClass('hidden');
						$('#represent_type, #f1_step').val('agency');
						$('#current_step').val('step4_1');
						$('#current_click').val('preview_agents');
						$('#previous_step').val('step4');
					}
				}
				if(current_step == 'step5' && previous_step == 'step2' && represent_type == 'agency' && f1_step == 'individual'){
					$('#step2_1').removeClass('hidden');
					$('#add_new_contact .modal-dialog').removeClass('mw-1188');
					$('#next_btn').text('Next');
					$('#represent_type').val('agency');
					$('#f1_step').val('');
					$('#current_step').val('step2');
					$('#current_click').val('individual_1');
					$('#previous_step').val('step1');
				}
				if(current_step == 'step4' && previous_step == 'step3' && represent_type == 'agency' && f1_step == 'agency'){
					$('#step2').removeClass('hidden');
					$('#current_click').val('agency');
					$('#represent_type, #f1_step').val('');
					$('#current_step').val('step2');
					$('#previous_step').val('step1');
				}
				if(current_step == 'step4_1' && previous_step == 'step4' && represent_type == 'agency' && current_click=='step2_1_1'){
					$('#step4').removeClass('hidden');
					$('#add_agent_form').addClass('hidden');
					$('#add_agency_form').removeClass('hidden');
					num_of_step(3,3, '#step4');
					$('#current_click').val('agency');
					$('#represent_type, #f1_step').val('agency');
					$('#current_step').val('step4');
					$('#previous_step').val('step3');
				}
				if(current_step == 'step4_1' && previous_step == 'step4' && represent_type == 'agency' && current_click=='preview_agents'){
					$('#step4').removeClass('hidden');
					$('#represent_type, #f1_step').val('agency');
					$('#current_click').val('step2_1_1');
					$('#current_step').val('step4_1');
					$('#previous_step').val('step4');
				}
				if(current_step == 'step5' && previous_step == 'step4_1' && (represent_type == 'agency' || represent_type == '') && (f1_step == '' || f1_step == 'Company' || f1_step == 'agency')){
					$('#step4_1').removeClass('hidden');
					$('#represent_type, #f1_step').val('agency');
					$('#current_step').val('step4_1');
					$('#current_click').val('preview_agents');
					$('#previous_step').val('step4');
				}
				if(current_step == 'step3' && previous_step == 'step2' && (represent_type == 'agency' || represent_type == 'agent') && f1_step == 'Company'){
					if(represent_type == 'agency'){
						$('#step1').addClass('hidden');
						$('#step2_1').removeClass('hidden');
						$('#f1_step').val('');
						$('#current_step').val('step5');
						$('#represent_type').val('agency');
						$('#current_click').val('agency_1');
						$('#previous_step').val('step4_1');
					}
					if(represent_type == 'agent'){
						$('#step1').addClass('hidden');
						$('#step2_1').removeClass('hidden');
						$('#f1_step').val('');
						$('#current_step').val('step2');
						$('#represent_type').val('agent');
						$('#current_click').val('agent_1');
						$('#previous_step').val('step1');
					}
					
				}
				if(current_step == 'step5' && previous_step == 'step6' && (represent_type == 'agency' || represent_type == 'agent') && f1_step == 'Company'){
					$('#add_new_contact .modal-dialog').removeClass('mw-1188');
					$('#next_btn').text('Next');
					if(represent_type == 'agency'){
						$('#step3').removeClass('hidden');
						$('#represent_type').val('agency');
						$('#f1_step').val('Company');
						$('#current_step').val('step3');
						$('#current_click').val('agency_1');
						$('#previous_step').val('step2');
					}
					if(represent_type == 'agent'){
						$('#step3').removeClass('hidden');
						$('#represent_type').val('agent');
						$('#f1_step').val('Company');
						$('#current_step').val('step3');
						$('#current_click').val('agent_1');
						$('#previous_step').val('step2');
					}
					
				}
			}
			if(third_step== 'B2B_2_2'){
				if(current_step == 'step4' && previous_step == 'step3'){
					$('#step4').removeClass('hidden');
					$('#next_btn').text('Next');
					$('#current_step, #current_click').val('step4');
					$('#previous_step').val('step2');
				}
				if(current_step == 'step4' && previous_step == 'step2'){
					$('#step2_3').removeClass('hidden');
					$('#current_click, #current_step').val('B2B_2_2');
					$('#previous_step').val('step2');
				}
				if(current_step == 'B2B_2_2' && previous_step == 'step2'){
					$('#add_new_contact .modal-dialog').addClass('mw-1024');
					$('#step2_2').removeClass('hidden');
					$('#current_click, #current_step').val('B2B_2_2');
					$('#previous_step').val('step1');
					$('#third_step').val('');
				}
			}
			if(third_step== 'B2B_2_3'){
				if(current_step == 'step4' && previous_step == 'step3'){
					$('#step4').removeClass('hidden');
					$('#next_btn').text('Next');
					$('#current_step, #current_click').val('step4');
					$('#previous_step').val('step2');
				}
				if(current_step == 'step4' && previous_step == 'step2'){
					$('#step2_4').removeClass('hidden');
					$('#current_click, #current_step').val('B2B_2_3');
					$('#previous_step').val('step2');
				}
				if(current_step == 'B2B_2_3' && previous_step == 'step2'){
					$('#add_new_contact .modal-dialog').addClass('mw-1024');
					$('#step2_2').removeClass('hidden');
					$('#current_click, #current_step').val('B2B_2_3');
					$('#previous_step').val('step1');
					$('#third_step').val('');
				}
			}
			if(third_step== 'B2B_2_4' || third_step== 'B2B_2_5'){
				$('#step1').addClass('hidden');
				if(current_step == 'step5' && previous_step == 'step4_1'){
					$('#step4_1').removeClass('hidden');
					$('#next_btn').text('Next');
					$('#add_new_contact .modal-dialog').removeClass('mw-1188');
					$('#current_step').val('step4_1');
					$('#current_click').val('preview_employee');
					$('#previous_step').val('step4');
				}
				if(current_step == 'step4_1' && previous_step == 'step4'){
					$('#step4').removeClass('hidden');
					$('#current_step, #previous_step').val('step3');
					$('#current_click').val('step4');
				}
				if((current_step == 'step3' || current_step == 'step4') && previous_step == 'step3'){
					$('#step3').removeClass('hidden');
					$('#current_step').val('step3');
					$('#previous_step').val('step2');
					$('#current_click').val('B2B_2_5');
				}
				if(current_step == 'step3' && previous_step == 'step2'){
					$('#add_new_contact .modal-dialog').addClass('mw-1024');
					$('#step2_2').removeClass('hidden');
					$('#current_click').val('B2B_2_5');
					$('#third_step').val('');
					$('#current_step').val('step3');
					$('#previous_step').val('step2');				
				}
			}
		}
		if(f_step == 'b2c'){
			if(current_step == 'step5'){
				if(f1_step == 'Company'){
					$('#step3').removeClass('hidden');
					$('#current_step,#current_click').val('step3');
				}
				if(f1_step == 'individual'){
					$('#step2_1').removeClass('hidden');
					$('#current_step,#current_click').val('step2_1');
				}
				$('#next_btn').text('Next');
				$('#add_new_contact .modal-dialog').removeClass('mw-1188');
				
			}
			if(current_step == 'step3' || current_step == 'step3_1'){
				$('#step2_1').removeClass('hidden');
				$('#current_step,#current_click').val('step1');
				if(f1_step == 'individual'){
					$('#individual_1').trigger('click');
				}
				if(f1_step == 'agency'){
					$('#agency_1').trigger('click');
				}	
			}
			if(current_step == 'step1' || current_step == 'step2' || current_step == 'step2_1'){
				$('#step1').removeClass('hidden');
				$('#current_step,#current_click').val('step1');
				$('#b2c').trigger('click');
			}
		}
	});
	$('#more_phone').on('click', function(){
		var input = '<div class="input_box pt-6 pb-6 w-100"><input type="text" class="text w-100" name="phone[]" placeholder="Mobile" /><span class="input-arrow-right"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.1665 6.99996H12.8332M12.8332 6.99996L6.99984 1.16663M12.8332 6.99996L6.99984 12.8333" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div>';
		$('.more_phone').append(input);
		$("input[name='phone[]']").intlTelInput({"initialCountry":"ae"});
	});
	$('#more_email').on('click', function(){
		var input = '<div class="input_box pt-6 pb-6 w-100"><input type="text" class="text w-100" name="email[]" placeholder="Email" /><span class="input-arrow-right"  style="right: 0;"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.1665 6.99996H12.8332M12.8332 6.99996L6.99984 1.16663M12.8332 6.99996L6.99984 12.8333" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div>';
		$('.more_email').append(input);
	});
	$("input[name='phone'], input[name='phone[]'], input[name='mobile[]'], input[name='mobile'], input[name='third_party_client_mobile'], input[name='landline_number'], #mobile").intlTelInput({"initialCountry":"ae"});
	$('#preview_agents').on('click', '.cl_id', function() {
		var ca = $('#connected_agents').val();
		var ca_arr = ca.split(',');
		var di = $(this).attr('data-id');
		ca_arr = jQuery.grep(ca_arr, function(value) {
			return value != di;
		});
		$('#connected_agents').val(ca_arr.join());
		$('#ac_' + di).addClass('hidden');
	});
	$('#preview_agency').on('click', '.cl_id', function() {
		var ca = $('#connected_agency').val();
		var ca_arr = ca.split(',');
		var di = $(this).attr('data-id');
		ca_arr = jQuery.grep(ca_arr, function(value) {
			return value != di;
		});
		$('#connected_agency').val(ca_arr.join());
		$('#ac_' + di).addClass('hidden');
	});
	$('#preview_employee').on('click', '.cl_id', function() {
		var ca = $('#connected_employees').val();
		var ca_arr = ca.split(',');
		var di = $(this).attr('data-id');
		ca_arr = jQuery.grep(ca_arr, function(value) {
			return value != di;
		});
		$('#connected_employees').val(ca_arr.join());
		$('#ae_' + di).addClass('hidden');
	});
	$('#edit_agent_box,#edit_agency_box,#edit_employee_box').on('click', function(){
		$('#step4_1').addClass('hidden');
		$('#step4').removeClass('hidden');
		$('.action_title').text('Update');
		$('#current_click').val('step4');
		$('#current_step').val('step4');
		$('#previous_step').val('step3');
	});
	$('#more_agent').on('click', '.agent_delete', function(){
		$(this).parent().parent().remove();
	});
	$('#more_agency').on('click', '.agency_delete', function(){
		$(this).parent().parent().remove();
	});
	$('#more_client').on('click', '.client_delete', function(){
		$(this).parent().parent().remove();
	});
	$('#more_employee').on('click', '.employee_delete', function(){
		$(this).parent().parent().remove();
	});
	$('.getcontacts').select2({
		placeholder: "",
		ajax: {
		  url:'{{ url('/')}}/admin/getuseragents',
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
	 $('.getusers').select2({
		placeholder: "Select Contact Creator.",
		ajax: {
		  url:'{{ url('/')}}/admin/getusers',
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
	$('.search_input2').select2({
		placeholder: "Search Your Company Details",
		ajax: {
		  url:'{{ url('/')}}/admin/getcompany',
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
	 // single value
	var test = $('#search_input2');
	test.on("select2:select", function(event) {
	  var value = $(event.currentTarget).find("option:selected").val();
	  var company_id = $(this).val();
		$.ajax({
			url:'{{ url('/')}}/admin/getcompanybyid',
			type: "POST",
			data:{
				"id": company_id,
				"_token": "{!! csrf_token() !!}"
				},
			success: function(res){
				$('#add_company #company_id').val(res.id);
				$('#add_company #company_field').val(res.company_field);
				$('#add_company #company_name').val(res.company_name);
				$('#add_company input[name="email"]').val(res.email);
				$('#add_company input[name="owner_name"]').val(res.owner_name);
				$('#add_company input[name="trade_licence"]').val(res.trade_licence);
				$('#add_company input[name="mobile"]').val(res.mobile);
			},error: function(e){
				console.log(e);
			}
		});
	});
	// Individual detail
	$('.search_input3').select2({
		placeholder: "Search Your Details",
		ajax: {
		  url:'{{ url('/')}}/admin/getindividual',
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
	 // single value
	var test = $('#search_input3');
	test.on("select2:select", function(event) {
	  var value = $(event.currentTarget).find("option:selected").val();
	  var company_id = $(this).val();
		$.ajax({
			url:'{{ url('/')}}/admin/getindividualbyid',
			type: "POST",
			data:{
				"id": company_id,
				"_token": "{!! csrf_token() !!}"
				},
			success: function(res){
				$('#add_individual #individual_id').val(res.id);
				$('#add_individual #your_role').val(res.your_role);
				$('#add_individual #your_name').val(res.your_name);
				$('#add_individual input[name="email"]').val(res.email);
				$("#add_individual input[name=referral][value=" + res.referral + "]").prop('checked', true);
				$('#add_individual input[name="owner_name"]').val(res.owner_name);
				$('#add_individual input[name="mobile"]').val(res.mobile);
			},error: function(e){
				console.log(e);
			}
		});
	});
	// End Individual
	// Agent Serach
	$('#search_input4').select2({
		placeholder: "Search Your Agents",
		ajax: {
		  url:'{{ url('/')}}/admin/getagents',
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
	 // Agency Serach
	$('.search_input7').select2({
		placeholder: "Search Your Agency",
		ajax: {
		  url:'{{ url('/')}}/admin/getagency',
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
	// single value
	var test2 = $('#search_input7');
	test2.on("select2:select", function(event) {
	  var value = $(event.currentTarget).find("option:selected").val();
	  var agency_id = $(this).val();
		$.ajax({
			url:'{{ url('/')}}/admin/getagencybyid',
			type: "POST",
			data:{
				"id": agency_id,
				"_token": "{!! csrf_token() !!}"
				},
			success: function(res){
				console.log(res);
				$('#add_more_agency #agency_id').val(res.id);
				$('#add_more_agency input[name="owner_name"]').val(res.owner_name);
				$('#add_more_agency input[name="office_name"]').val(res.office_name);
				$('#add_more_agency input[name="email"]').val(res.email);
				$('#add_more_agency input[name="phone"]').val(res.phone);
				$('#add_more_agency input[name="orn"]').val(res.orn);

			},error: function(e){
				console.log(e);
			}
		});
	});
	// Employee Serach
	$('.search_input5').select2({
		placeholder: "Search Your Employee",
		ajax: {
		  url:'{{ url('/')}}/admin/getemployee',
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
	// Developer Search
	$('.search_input6').select2({
		placeholder: "Search Your Developer Details",
		ajax: {
		  url:'{{ url('/')}}/admin/getdeveloper',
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
	 // single value
	var test = $('#search_input6');
	test.on("select2:select", function(event) {
	  var value = $(event.currentTarget).find("option:selected").val();
	  var company_id = $(this).val();
		$.ajax({
			url:'{{ url('/')}}/admin/getdeveloperbyid',
			type: "POST",
			data:{
				"id": company_id,
				"_token": "{!! csrf_token() !!}"
				},
			success: function(res){
				console.log(res);
				$('#add_more_developer #developer_id').val(res.id);
				$('#add_more_developer input[name="developer"]').val(res.developer);
				$('#add_more_developer input[name="project_name"]').val(res.project_name);
				$('#add_more_developer input[name="contact_person"]').val(res.contact_person);
				$('#add_more_developer input[name="contract_signed_date"]').val(res.contract_signed_date);
				$('#add_more_developer input[name="expiration_dates"]').val(res.expiration_dates);
				//$('#add_more_developer input[name="mobile"]').val(res.mobile);
				$('#add_more_developer input[name="email"]').val(res.email);
				$('#add_more_developer input[name="address"]').text(res.address);
				$("#add_more_developer input[name=status][value=" + res.status + "]").prop('selected', true);

			},error: function(e){
				console.log(e);
			}
		});
	});
	// Vendor Search
	$('.search_input8').select2({
		placeholder: "Search Your Vendor Details",
		ajax: {
		  url:'{{ url('/')}}/admin/getvendor',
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
	 // single value
	var test = $('#search_input8');
	test.on("select2:select", function(event) {
	  var value = $(event.currentTarget).find("option:selected").val();
	  var company_id = $(this).val();
		$.ajax({
			url:'{{ url('/')}}/admin/getvendorbyid',
			type: "POST",
			data:{
				"id": company_id,
				"_token": "{!! csrf_token() !!}"
				},
			success: function(res){
				$('#add_more_vendor #vendor_id').val(res.id);
				$('#add_more_vendor input[name="vendor"]').val(res.vendor);
				$('#add_more_vendor input[name="contact_person"]').val(res.contact_person);
				$('#add_more_vendor input[name="contract_signed_date"]').val(res.contract_signed_date);
				$('#add_more_vendor input[name="expiration_dates"]').val(res.expiration_dates);
				$('#add_more_vendor input[name="mobile"]').val(res.mobile);
				$('#add_more_vendor input[name="email"]').val(res.email);
				$('#add_more_vendor input[name="address"]').text(res.address);
				$("#add_more_vendor input[name=status][value=" + res.status + "]").prop('selected', true);

			},error: function(e){
				console.log(e);
			}
		});
	});
	$(document).on('click', '#preview_employee .btn_outline', function () {
		var eid = $(this).attr('id');
		$('#preview_employee .btn_outline').removeClass('active_btn');
		$('#'+eid).addClass('active_btn');
		$.ajax({
			url:'{{ url('/')}}/admin/getemployeebyid',
			type: "POST",
			data:{
				"id": eid,
				"_token": "{!! csrf_token() !!}"
				},success: function(res){
					console.log(res);
					$("#add_contact_detail input[name='first_name']").val(res.first_name);
					$("#add_contact_detail input[name='last_name']").val(res.last_name);
					$("#add_contact_detail input[name='email[]']").val(res.email);
					$("#add_contact_detail input[name='phone[]']").val(res.mobile);
				
			},error: function(e){
				console.log(e);
			}
		});
	});
	
	$('#trigger_share').on('click', function(){
		$('.getcontacts input').trigger('click'); 
	 });
	function num_of_step(active,non_active, id){
		var html = '';
		var pl4 = '';
		for(var i = 1; i <= active; i++) {
			if(i == 1){ pl4 = '';}else{ pl4='pl-4';}
			html += '<div class="col '+pl4+'"><div class="bg-15 br-100 h-8 w-100"></div></div>';
		}
		for(var i = 1; i <= non_active; i++) {
			html += '<div class="col pl-4"><div class="bg-e4 br-100 h-8 w-100"></div></div>';
		}
		$(id+' .step_indicator').html(html);
		$(id+' .step_num').text('Step'+active+' :');
	}
	$('.nav-tabs li').on('click', function(){
		var column = $(this).attr('data-column');
		var value = $(this).attr('data-value');
		$('#data-column').val(column);
		$('#data-value').val(value);
	});
});
$(window).on('scroll', function() {   
  if($(window).scrollTop() + $(window).height() >= ($(document).height() - 1000)){
		var column = $('#data-column').val();
		var value = $('#data-value').val();
		var count = $('#data-count').val();
		var inprocess = $('#inprocess').val();
        if(inprocess == 0){
			$.ajax({
				type:'POST',
				url:'{{ url('/')}}/admin/load_more_contacts',
				data:{
				   "column" : column,
				   "value" : value,
				   "count" : count,
				   "order_column" : '{{$column}}',
				   "order_order" : '{{$order}}',
				   "_token": "{!! csrf_token() !!}"
				   },
				beforeSend: function(){
					$('#inprocess').val(1);
				},
				success:function(res) {
					//console.log(res);
					$('.tab-content .active .table tbody').append(res);
					var uc = parseInt($('#data-count').val()) + 10;
					$('#data-count').val(uc);
					$('#inprocess').val(0);
				},
				error: function (error) {
					colsole.log(error);
				}
			});
		}
  }
});
</script>
@endsection