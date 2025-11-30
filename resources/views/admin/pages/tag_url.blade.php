@extends("admin.admin_app")
@section("content")
</div>
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}" />
<div id="main">
	<div class="container-fluid">
	<div class="page-header">
		<h2>Add Tags to Community property</h2>
	</div>
	@if(Session::has('flash_message'))
	    <div class="alert alert-success">
    	    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span></button>
    	        {{ Session::get('flash_message') }}
	    </div>
	@endif
	<ul class="nav nav-tabs">
        <li><a href="{{ URL::to('admin/community') }}">Community </a></li>
        <li><a href="{{ URL::to('admin/sub_community') }}">Sub Community</a></li>
        <li><a href="{{ URL::to('admin/tag_url') }}?pid={{ $community->id}}">Add/Remove Tags </a></li>
        <!--<li><a href="{{ URL::to('admin/add_city') }}">District <span class="black_bg">3336</span></a></li>-->
    </ul>
    
     <div class="row">
         <div class="w-100 p-0 border">
            <div class="w-100 yellow_bg border-bottom">
                <strong class="w-100 p-10">Add Tags for {{ $community->name}}</strong>
            </div>
            <div class="w-100 light_yellow_bg e_box">
                <form method="post" action="" class="add_community_frm" enctype="multipart/form-data">
                    <div class="w-100 p-10">
                         {{ csrf_field() }}
                         <input type="hidden" name="id" value="{{$community->id}}">
                        <dl>
                            <dt>Listing type</dt>
                            <dd>
                                <label class="radio-inline"><input type="radio" name="listing_type" value="Rental">For Rent</label>
                                <label class="radio-inline"><input type="radio" name="listing_type" value="Resale">For Sale</label>
                                <label class="radio-inline"><input type="radio" name="listing_type" value="Off plan">New Project</label>
                            </dd>
                        </dl>
                        <dl>
                            <dt>occupancy</dt>
                            <dd>
                                <label class="radio-inline" id="occ_vacant"><input type="radio" name="occupancy" value="Vacant">Vacant</label>
                                <label class="radio-inline" id="occ_tenanted"><input type="radio" name="occupancy" value="Tenanted">Tenanted</label>
                                <label class="radio-inline" id="occ_owner_occupied"><input type="radio" name="occupancy" value="Owner Occupied">Owner Occupied</label>
                                <label class="radio-inline" id="occ_under_construct"><input type="radio" name="occupancy" value="under construction">under construction</label>
                                <label class="radio-inline" id="occ_ready_to_move"><input type="radio" name="occupancy" value="Ready to move">Ready to move-in</label>
                            </dd>
                        </dl>
                        <dl>
                            <dt>By status</dt>
                            <dd>
                                <label class="radio-inline"><input type="radio" name="exclusive_status" value="Exclusive">Exclusive</label>
                                <label class="radio-inline"><input type="radio" name="exclusive_status" value="Non-Exclusive">Non- Exclusive</label>
                                <label class="radio-inline"><input type="radio" name="exclusive_status" value="Pocket listing">Pocket listing</label>
                                <label class="radio-inline"><input type="radio" name="exclusive_status" value="Off Market">Off Market</label>
                            </dd>
                        </dl>
                        <dl>
                            <dt>By Developer</dt>
                            <dd>
                                <select name="developer_id" class="w-100">
                                    @php $devs = \App\Models\Internationaldevelopers::all(); @endphp
                                    @foreach($devs as $dev)
                                        <option value="{{$dev->id}}">{{$dev->name}}</option>
                                    @endforeach
                                </select>
                            </dd>
                        </dl>
                        <dl>
                            <dt>By Agent</dt>
                            <dd>
                                <select name="developer_id" class="w-100">
                                    @php $devs = \App\Models\Internationaldevelopers::all(); @endphp
                                    @foreach($devs as $dev)
                                        <option value="{{$dev->id}}">{{$dev->name}}</option>
                                    @endforeach
                                </select>
                            </dd>
                        </dl>
                        <dl>
                            <dt>bathroom</dt>
                            <dd><input type="text" class="w-100" name="bathrooms" value="" /></dd>
                        </dl>
                        <dl>
                            <dt>Price From</dt>
                            <dd><input type="text" class="w-100" name="price" value="" /></dd>
                        </dl>
                        <dl>
                            <dt>Price To</dt>
                            <dd><input type="text" class="w-100" name="price_end" value="" /></dd>
                        </dl>
                        <dl>
                            <dt>Availability Type</dt>
                            <dd>
                                <label class="radio-inline"><input type="radio" name="availability_type" value="Exclusive">Ready</label>
                                <label class="radio-inline"><input type="radio" name="availability_type" value="Non-Exclusive">Off Ready</label>
                            </dd>
                        </dl>
                        <dl>
                            <dt>Bedrooms</dt>
                            <dd>
                            <dd>
                                <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                   <label class="btn ">
                                        <input type="checkbox" name="bedrooms[]" value="Studios" class="toggle_click_blue"> Studios
                                    </label>
                                    <label class="btn ">
                                        <input type="checkbox" name="bedrooms[]" value="1 Bedroom" class="toggle_click_blue"> 1 Bedroom
                                    </label>
                                    <label class="btn ">
                                        <input type="checkbox" name="bedrooms[]" value="2 Bedrooms" class="toggle_click_blue"> 2 Bedrooms
                                    </label>
                                    <label class="btn active">
                                        <input type="checkbox" name="bedrooms[]" value="3 Bedrooms" class="toggle_click_blue" checked="checked"> 3 Bedrooms
                                    </label>
                                    <label class="btn ">
                                        <input type="checkbox" name="bedrooms[]" value="4 Bedrooms" class="toggle_click_blue"> 4 Bedrooms
                                    </label>
                                    <label class="btn ">
                                        <input type="checkbox" name="bedrooms[]" value="5 Bedrooms" class="toggle_click_blue"> 5 Bedrooms
                                    </label>
                                    <label class="btn ">
                                        <input type="checkbox" name="bedrooms[]" value="6 Bedrooms" class="toggle_click_blue"> 6 Bedrooms
                                    </label>
                                    <label class="btn ">
                                        <input type="checkbox" name="bedrooms[]" value="7 Bedrooms" class="toggle_click_blue"> 7 Bedrooms
                                    </label>
                                    <label class="btn ">
                                        <input type="checkbox" name="bedrooms[]" value="8 Bedrooms" class="toggle_click_blue"> 8 Bedrooms
                                    </label>
                                    <label class="btn ">
                                        <input type="checkbox" name="bedrooms[]" value="9 Bedrooms" class="toggle_click_blue"> 9 Bedrooms
                                    </label>
                                    <label class="btn ">
                                        <input type="checkbox" name="bedrooms[]" value="10 Bedrooms" class="toggle_click_blue"> 10 Bedrooms
                                    </label>
                                </div>
                            </dd>
                            </dd>
                        </dl>
                        <dl>
                            <dt>Built up Area From</dt>
                            <dd>
                                <input type="text" class="w-100" name="area" value="" />
                            </dd>
                        </dl>
                        <dl>
                            <dt>Built up Area Ends At</dt>
                            <dd>
                                <input type="text" class="w-100" name="area_end" value="" />
                            </dd>
                        </dl>
                        <dl>
                            <dt>Floor number</dt>
                            <dd>
                                <input type="text" class="w-100" name="floor_number" value="" />
                            </dd>
                        </dl>
                         </div>
                    <div class="w-100 yellow_bg p-10 border-bottom">
                        <div class="btn-group" role="group" aria-label="Basic example">
                            <button type="submit" class="btn btn-secondary btn_select btn-middle">Save</button>
                            <button type="reset" class="btn btn-secondary btn-light btn-middle">Cancel</button>
                        </div>
                    </div>
                </form>
            </div>
         </div>
     </div>
</div>
@endsection
@push('scripts')
@endpush
