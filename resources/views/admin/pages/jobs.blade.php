@extends("admin.admin_app")
@section("content")
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
</div>
<div class="pt-18 pb-18 pl-24 pr-24">

		<div class="row m-0">
			<div class="col-sm-5 p-0">
				<div class="pr-10 pull-left block">
					<a href="{{URL::to('admin/job/addjob')}}" class="btn btn-medium bg-green block"><i class="fa fa-plus"></i> New Jobs</a>
				</div>
				<div class="btn-group block pull-left">
					<button href="javascript:void(0)" type="button" class="btn btn-white dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
							<span class="svg-icon">
								<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M1.5 6.5H16.5M6.5 16.5V6.5M3.16667 1.5H14.8333C15.7538 1.5 16.5 2.24619 16.5 3.16667V14.8333C16.5 15.7538 15.7538 16.5 14.8333 16.5H3.16667C2.24619 16.5 1.5 15.7538 1.5 14.8333V3.16667C1.5 2.24619 2.24619 1.5 3.16667 1.5Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</span>
					</button>
					<ul class="dropdown-menu dropdown-menu-end dropdown-menu-lg-start bor-8" style="min-width: 350px; border: 1px solid #D0D5DD; padding: 16px; margin-top: 4px;">
					{!! Form::open(array('role'=>'form','enctype' => 'multipart/form-data')) !!}
                    {{ csrf_field() }}
					<div class="col-sm-12 p-0 text-left">
                           <?php $cols = \App\Models\Column_action::where('module_name', 'jobs')->get(); ?>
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
				<form method="get" enctype="multipart/form-data">
				<div class="pull-right relative">
					<span class="search-icon"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.5 16.5L12.875 12.875M14.8333 8.16667C14.8333 11.8486 11.8486 14.8333 8.16667 14.8333C4.48477 14.8333 1.5 11.8486 1.5 8.16667C1.5 4.48477 4.48477 1.5 8.16667 1.5C11.8486 1.5 14.8333 4.48477 14.8333 8.16667Z" stroke="#98A2B3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
					<input type="text" value="{{(!empty($_GET['keyword']))? $_GET['keyword'] : ''}}" name="keyword" placeholder="Search Contact" class="search_input" />
				</div>
				</form>
			</div>
		</div>
	
		<div class="pt-10 list-inline fs-13 c-1d ml-0">
			<span class="list-inline-item">Show</span>
			<div class="btn-group list-inline-item">
				<button type="button" class="btn btn-trans dropdown-toggle" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
						<span class="svg-icon fs-13 c-1d">{{(!empty($_GET['p']))? $_GET['p'] : '10'}}
							<svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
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
        	        @if(col('162') == 1)
					<th><input type="checkbox" name="checkall" class="form-check-input"/> Job Title <span><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.00004 1.33325V10.6666M6.00004 10.6666L10.6667 5.99992M6.00004 10.6666L1.33337 5.99992" stroke="#667085" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/></svg></span></th>
	                @endif
        	        @if(col('163') == 1)
					<th>Job Description</th>
					@endif
        	        @if(col('164') == 1)
	                <th>Job Type</th>
					@endif
        	        @if(col('165') == 1)
	                <th>Status</th>
					@endif
        	        @if(col('166') == 1)
	                <th class="text-center width-100">Action</th>
					@endif
				</tr>
			</thead>
			<tbody>
				@foreach($jobs as $i => $job)
				<tr>
        	        @if(col('162') == 1)
					<td><input type="checkbox" name="checkall" class="form-check-input"/> {{ $job->title }}</td>
					@endif
        	        @if(col('163') == 1)
					<td><?php echo substr(strip_tags($job->description), 0, 80).'...'; ?></td>
					@endif
        	        @if(col('164') == 1)
					<td>{{ $job->type }}</td>
					@endif
        	        @if(col('165') == 1)
					<td>
							@if($job->status==1)
								<span class="btn-light light-green" title="Approved">
									Active
								</span>
							@else
								<span class="btn-light light-green" title="pending">
									Inactive
								</span>
							@endif
					</td>
					@endif
        	        @if(col('166') == 1)
					<td valign="center" class="pr-15">
					@if(has_permission('testimonial_delete'))
						<a href="{{ url('admin/job/delete/'.Crypt::encryptString($job->id)) }}" class="bg-none p-0 del_confirm text-decoration-none"><span class="text-start pr-20">
							<svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.49988 4.99984H3.16654M3.16654 4.99984H16.4999M3.16654 4.99984V16.6665C3.16654 17.1085 3.34214 17.5325 3.6547 17.845C3.96726 18.1576 4.39118 18.3332 4.83321 18.3332H13.1665C13.6086 18.3332 14.0325 18.1576 14.3451 17.845C14.6576 17.5325 14.8332 17.1085 14.8332 16.6665V4.99984H3.16654ZM5.66654 4.99984V3.33317C5.66654 2.89114 5.84214 2.46722 6.1547 2.15466C6.46726 1.8421 6.89118 1.6665 7.33321 1.6665H10.6665C11.1086 1.6665 11.5325 1.8421 11.8451 2.15466C12.1576 2.46722 12.3332 2.89114 12.3332 3.33317V4.99984M7.33321 9.1665V14.1665M10.6665 9.1665V14.1665" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>	</svg>
						</span></a>
					@endif
						@if(has_permission('content_update'))
							<span class="text-end f-right"><a href="{{ url('admin/job/addjob/'.Crypt::encryptString($job->id)) }}" class="link"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 13.9999H14.75M11.375 1.62493C11.6734 1.32656 12.078 1.15894 12.5 1.15894C12.7089 1.15894 12.9158 1.20009 13.1088 1.28004C13.3019 1.36 13.4773 1.47719 13.625 1.62493C13.7727 1.77266 13.8899 1.94805 13.9699 2.14108C14.0498 2.33411 14.091 2.54099 14.091 2.74993C14.091 2.95886 14.0498 3.16574 13.9699 3.35877C13.8899 3.5518 13.7727 3.72719 13.625 3.87493L4.25 13.2499L1.25 13.9999L2 10.9999L11.375 1.62493Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></span>
                        @endif
					</td>
					@endif
				</tr>
				@endforeach 
            </tbody>
			<tfoot>
				<tr>
					<td colspan="1" class="b-0">Total No. of Jobs: <span class="fw-600">{{$alljobs}}</span></td>
					<td valign="right" align="right" colspan="8" class="b-0">
						@include('admin.pagination', ['paginator' => $jobs])
					</td>
				</tr>
			</tfoot>
		</table>
	</div>
</div>
<!--<div id="main">
<div class="panel panel-default panel-shadow">
    <div class="panel-body">
        <table class="table table-striped table-hover dt-responsive" cellspacing="0" width="100%">
            <thead>
	            <tr>
	                <th>Job Title</th>
	                <th>Job Description</th>
	                <th>Job Type</th>
	                <th>Status</th>
	                <th class="text-center width-100">Action</th>
	            </tr>
            </thead>
            <tbody>
            @foreach($jobs as $i => $job)
				<tr>
					<td>{{ $job->title }}</td>
					<td><?php echo substr(strip_tags($job->description), 0, 80).'...'; ?></td>
					<td>{{ $job->type }}</td>
					<td class="text-center">
							@if($job->status==1)
								<span class="icon-circle bg-green" title="Approved">
									<i class="md md-check"></i>
								</span>
							@else
								<span class="icon-circle bg-orange" title="pending">
									<i class="md md-close"></i>
								</span>
							@endif
					</td>
					<td class="text-center">
						<div class="btn-group">
							<button type="button" class="btn btn-default-dark dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
								Actions <span class="caret"></span>
							</button>
							<ul class="dropdown-menu dropdown-menu-right" role="menu"> 
							
								<li><a href="{{ url('admin/job/addjob/'.Crypt::encryptString($job->id)) }}"><i class="md md-edit"></i> Edit</a></li>
								<li>
									@if($job->status==1)                	
									<a href="{{ url('admin/job/status/'.Crypt::encryptString($job->id)) }}"><i class="md md-close"></i> In-Active</a>
									@else
									<a href="{{ url('admin/job/status/'.Crypt::encryptString($job->id)) }}"><i class="md md-check"></i> Active</a>
									@endif
								</li>
								<li><a href="{{ url('admin/job/delete/'.Crypt::encryptString($job->id)) }}" onclick="return confirm('Are you sure? You want to delete category.')"><i class="md md-delete"></i> Delete</a></li>
							</ul>
						</div>
					</td> 
				</tr>
           @endforeach 
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="8" class="text-center">
                        @include('admin.pagination', ['paginator' => $jobs])
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="clearfix"></div>
</div>
</div>-->
@endsection