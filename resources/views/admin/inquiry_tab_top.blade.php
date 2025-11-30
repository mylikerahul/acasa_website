<div class="bg-f9 pl-9 pr-9 w-100">
                <div class="col-sm-6">
                    <!--<div class="pull-left">
                        <button class="btn color-gray go_btn border btn-middle">Open <i class="fa fa-angle-down" aria-hidden="true"></i></button>
                    </div>
                    <div class="pr-10 pull-left">
                        <input type="text" placeholder="Type property ID" class="input_small border pull-left input_bigger" /><button class="btn color-gray go_btn pull-left btn-middle"><i class="fa fa-search" aria-hidden="true"></i></button>
                    </div>
                    <div class="pr-10 pull-left">
                        <button class="btn color-gray go_btn btn-middle">More Filters</button>
                    </div>-->
                    <div class="btn-group pr-10 pl-10" role="group" aria-label="Basic example">
                        @if(iupcheck('add_new', 'inquiries') == 1)
						<button data-toggle="modal" id="modal_add_new2" data-target="#modal_add_new" href="javascript:void(0)" class="btn-green"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.99996 1.16699V12.8337M1.16663 7.00033H12.8333" stroke="#FCFCFD" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>&nbsp;New Inquiry</button>
                        @endif
						<!--<button type="button" class="btn btn-secondary btn-light">Close Inquiry&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>-->
                        <button type="button" href="javascript:void(0)" data-toggle="modal" data-target="#overview" class="btn-white p-7-10 ml-8"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.5 6.5H16.5M6.5 16.5V6.5M3.16667 1.5H14.8333C15.7538 1.5 16.5 2.24619 16.5 3.16667V14.8333C16.5 15.7538 15.7538 16.5 14.8333 16.5H3.16667C2.24619 16.5 1.5 15.7538 1.5 14.8333V3.16667C1.5 2.24619 2.24619 1.5 3.16667 1.5Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>&nbsp;<svg width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 1.5L6 6.5L11 1.5" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                    </div>
                </div>
                <div class="pull-right text-right">
                    <!--<div class="pr-10 pull-left">
                        <button class="no-btn bold" style="padding: 8px !important;">View</button>
                    </div>-->
                    <div class="pr-10 pull-left">
                        <form method="get" enctype="multipart/form-data">
                        <div class="btn-group" role="group" aria-label="Basic example">
                            <!--<button href="javascript:void(0)" data-toggle="modal" data-target="#upload_item" style="color:#000 !important" class="btn btn-secondary btn_select btn-middle btn-light"><i class="fa fa-upload" aria-hidden="true"></i> Bulk Upload</button>-->
                            <!--<button href="javascript:void(0)" data-toggle="modal" data-target="#overview" class="btn btn-secondary btn_select btn-middle">Overview&nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i></button>-->
							<span class="search-icon"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.5 16.5L12.875 12.875M14.8333 8.16667C14.8333 11.8486 11.8486 14.8333 8.16667 14.8333C4.48477 14.8333 1.5 11.8486 1.5 8.16667C1.5 4.48477 4.48477 1.5 8.16667 1.5C11.8486 1.5 14.8333 4.48477 14.8333 8.16667Z" stroke="#98A2B3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
							<input type="text" value="{{(!empty($_REQUEST['keyword']))? $_REQUEST['keyword'] : ''}}" name="keyword" placeholder="Search Contact" class="search_input" />
						   <!--<button class="btn-light drop_assign_to"><svg width="18" height="12" viewBox="0 0 18 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 6H14M1.5 1H16.5M6.5 11H11.5" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>&nbsp; Sort by</button>
						   <div class="dropdown-content content_assign_to" style="min-width: 400px; margin-left: -50px;">
                            <div class="col-sm-12 pt-10 pb-10 pl-10 pr-10">
                                @foreach(\App\Models\User::where(['usertype'=>'Agents'])->get() as $agent)
                                <div class="col-sm-6 pl-0 pr-10">
                                    <div class="form-check">
                                      <input class="form-check-input assign_to_agent" type="radio" name="assign_to_agent" value="{{$agent->id}}">
                                      <label class="form-check-label" style="float: left;">
                                        {{$agent->full_name}}
                                      </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
						   </div>-->
						</div>
                        </form>
                    </div>
                    <!--<div class="pr-10 pull-left">
                        <button class="btn color-gray go_btn btn-middle">Activity</button>
                    </div>-->
                </div>
            </div>