@extends("admin.admin_app")
@section("content")
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.more_phone .intl-tel-input{width: 90%;}
.more_phone .text{width:93% !important;}
.btn-blue-1{border-radius: 4px; background: #2E90FA; padding: 8px 14px;font-weight: 600; border: 1px solid #2e90fa; color: #FFFFFF; font-size: 14px; line-height: 18px;}
.btn-green{padding: 7px 14px !important;}
.white-btn{color: #1D2939; font-weight: 600; padding: 7px 14px; background: #FFFFFF; border: 1px solid #D0D5DD; border-radius: 8px; font-size: 14px; line-height: 20px;}
.btn-light{border-radius: 8px !important; padding: 5px 14px !important;}
.pl-5{padding-left: 5px;}
.f-right{float: right;}
.pr-15{padding-right: 15px !important;}
.pr-20{padding-right: 20px !important;}
.pr-0{padding-right: 0px !important;}
.pl-{padding-left: 5px !important;}
.btn-red{background: #FFFAEB; padding: 2px 8px; font-weight: 400; color: #B54708; font-size: 12px; line-height: 18px;border-radius: 16px;}
.btn-orange{background: #FFFAEB; padding: 2px 8px; font-weight: 400; color: #B54708; font-size: 12px; line-height: 18px;border-radius: 16px;}
.box-green{background: #ECFDF3; padding: 2px 8px; font-weight: 400; color: #027A48; font-size: 12px; line-height: 18px; border-radius: 16px;}
.form-check-input{width: 16px; height: 16px;}
.bg-none{background: none;}
.form-select{background-image: none;}
.mt-16{margin-top: 16px !important;}
.search-img{position: absolute; top: 6px; left: 9px; z-index: 1; width: 18px;}
input[type="file"] { display: none !important;}
.custom-file-upload { border: 1px solid #ccc; display: inline-block; cursor: pointer;}
.select2-container .select2-search--inline .select2-search__field{font-size: 11px;}
.select2-search{position: relative;line-height: 22px;}
.select2-container .select2-selection--multiple .select2-selection__rendered{margin-left: 30px;}
.select2-container--default .select2-selection--multiple{height: 32px; border-radius: 8px; border: 1px solid #D0D5DD; box-shadow: 0px 4px 8px -2px rgba(16, 24, 40, 0.1), 0px 2px 4px -2px rgba(16, 24, 40, 0.06);}
.table>:not(:first-child){border-top: 1px solid #E4E7EC !important;}
.table > thead > tr > th{color: #667085 !important; font-style: normal; font-weight: 500; font-size: 12px !important; line-height: 18px;}
</style>
</div>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<div class="pl-24 pr-24 pt-18 pb-18" style="background: #F9FAFB;">
	<form method="get" id="filter_form" class="m-0" enctype="multipart/form-data">
		<div class="row m-0">
			<div class="col-sm-5 p-0">
				<div class="pr-10 pull-left block">
					<!--<a href="{{url('/')}}/admin/contact/add" class="btn btn-medium bg-green block"><i class="fa fa-plus" aria-hidden="true"></i>&nbsp;New contact</a>-->
					<a href="{{URL::to('admin/email/addemailer')}}" type="button" class="btn btn-medium bg-green block"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.99996 1.16699V12.8337M1.16663 7.00033H12.8333" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
					&nbsp;New Campaign</a>

					<!--<button type="button" class="btn btn-secondary btn-middle btn_select link"><a href="{{URL::to('admin/email/addemailer')}}"> <i class="fa fa-plus" aria-hidden="true"></i> &nbsp;New Campaign </a> </button>
					-->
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
						<button type="button" class="btn-light shortby_dropdown" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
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
                           <?php $cols = \App\Models\Column_action::where('module_name', 'emailer')->get(); ?>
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
					
					</form>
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
					{{-- <th><span class="">Name</span> <span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.00004 1.33325V10.6666M6.00004 10.6666L10.6667 5.99992M6.00004 10.6666L1.33337 5.99992" stroke="#667085" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/></svg></span></th> --}}
					<th>id</th>
					<th>Project_id</th>
					<th>contact_date</th>
					<th>contact </th>
					<th> Template </th>
					<th>Description </th>
					<th>Status</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>		
				@foreach($emailer as $i => $emailers)
				<tr>
					<td><input type="checkbox" name="checkall" class="form-check-input" /></td>
					{{-- <td>{{$emailers->Name}}</td> --}}
					<td>{{$emailers->id}}</td>
					<td>{{$emailers->project_id}}</td>
					<td>{{$emailers->contact_date}}</td>
					<td>{{$emailers->contact}}</td>
					<td>{{$emailers->template}} </td>
					<td>{{$emailers->message}}</td>
					<td>Active</td>
					<td valign="center" class="pr-15">
					@if(has_permission('testimonial_delete'))
						<a href="{{ url('admin/emailer/delete/'.Crypt::encryptString($emailers->id)) }}" class="bg-none p-0 delete_item"><span class="text-start pr-20">
							<svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.49988 4.99984H3.16654M3.16654 4.99984H16.4999M3.16654 4.99984V16.6665C3.16654 17.1085 3.34214 17.5325 3.6547 17.845C3.96726 18.1576 4.39118 18.3332 4.83321 18.3332H13.1665C13.6086 18.3332 14.0325 18.1576 14.3451 17.845C14.6576 17.5325 14.8332 17.1085 14.8332 16.6665V4.99984H3.16654ZM5.66654 4.99984V3.33317C5.66654 2.89114 5.84214 2.46722 6.1547 2.15466C6.46726 1.8421 6.89118 1.6665 7.33321 1.6665H10.6665C11.1086 1.6665 11.5325 1.8421 11.8451 2.15466C12.1576 2.46722 12.3332 2.89114 12.3332 3.33317V4.99984M7.33321 9.1665V14.1665M10.6665 9.1665V14.1665" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>	</svg>
						</span></a>
					@endif
					@if(has_permission('content_update'))
						<span class="text-end f-right"><a href="{{ url('admin/email/edit/'.Crypt::encryptString($emailers->id)) }}" class="link"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 13.9999H14.75M11.375 1.62493C11.6734 1.32656 12.078 1.15894 12.5 1.15894C12.7089 1.15894 12.9158 1.20009 13.1088 1.28004C13.3019 1.36 13.4773 1.47719 13.625 1.62493C13.7727 1.77266 13.8899 1.94805 13.9699 2.14108C14.0498 2.33411 14.091 2.54099 14.091 2.74993C14.091 2.95886 14.0498 3.16574 13.9699 3.35877C13.8899 3.5518 13.7727 3.72719 13.625 3.87493L4.25 13.2499L1.25 13.9999L2 10.9999L11.375 1.62493Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></span>
                    @endif
					</td>
				</tr>
				@endforeach
			</tbody>
			<tfoot>
				<tr style="border: 0px solid transparent;">
					
					<td colspan="3"> No. of  Emailer : {{$allemailer}}</td>
					<td colspan="8" class="text-right">
						@include('admin.pagination', ['paginator' => $emailer])
					</td>
				</tr>
			</tfoot>
		</table>  
	</div>
</div>

@endsection
