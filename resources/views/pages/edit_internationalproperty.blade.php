@extends("app")
@section('head_title', 'Update Property | '.getcong('site_name') )
@section('head_url', Request::url())
@section("content")
<!--Breadcrumb Section-->
<div class="profile">
	<div class="inner-container container">
	  <h1>Update Property</h1>
	</div>  
</div>
<!-- begin:content -->
<section class="main-container container update_property">
         {!! Form::open(array('url' => 'international-property','class'=>'','id'=>'submit-property-main-form','role'=>'form','enctype' => 'multipart/form-data')) !!}
			@if(Session::has('flash_message'))
			  <div class="alert alert-success">
			  <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
				  {{ Session::get('flash_message') }}
			  </div>
			@endif
			<fieldset>
				<legend> Basic information</legend>
				<input type="hidden" name="id" value="{{ Crypt::encryptString($property->id) }}">
				<div class="row">
					<div class="col-md-6 l-sec">
						<div class="field-row">
						  <label for="Property Name">Property Name</label>
						  <input type="text" placeholder="Property Name" name="property_name" id="p-title" value="{{stripslashes($property->property_name)}}">
						  @if ($errors->has('property_name'))
							<span style="color:#fb0303">
								{{ $errors->first('property_name') }}
							</span>
						 @endif
						</div>
					</div>
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Agent List">Agent List</label>
							<select id="garage" name="garage">
							  <option value="">Agent List</option>
							  <option value="1" @if(old('garage')=='1') selected @endif>1</option>
							  <option value="2" @if(old('garage')=='2') selected @endif>2</option>
							  <option value="3" @if(old('garage')=='3') selected @endif>3</option>
							  <option value="4" @if(old('garage')=='4') selected @endif>4</option>
							  <option value="5" @if(old('garage')=='5') selected @endif>5</option>
							  <option value="+5" @if(old('garage')=='+5') selected @endif>+5</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Property Type">Property Type</label>
							<select id="p-type" name="property_type">
							  <option value="">Property Type</option>
								@foreach($types as $type)  
									<option value="{{$type->id}}" @if($property->property_type==$type->id) selected @endif>{{$type->types}}</option>
								@endforeach
							</select>
							@if ($errors->has('property_type'))
								<span style="color:#fb0303">
									{{ $errors->first('property_type') }}
								</span>
							@endif
						</div>
					</div>                
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Property Type">Land Area</label>
							<div class="input-group r-icon">
							  <input type="text" name="land_area" class="form-control number-field" id="p-land"
								   placeholder="Area" value="{{$property->area}}">
							  <span class="input-group-addon">m2</span>
							</div>
						</div>
					</div>
				</div>
				<div class="row">
							<div class="col-md-12 l-sec">
								<div class="field-row">
								<label for="Property Type">Description</label>
								  <textarea rows="4" cols="50" name="description" id="p-desc" placeholder="Description" >{{$property->description}}</textarea>
								  @if ($errors->has('description'))
									<span style="color:#fb0303">
										{{ $errors->first('description') }}
									</span>
								 @endif
								</div>
							</div>
						</div>
			</fieldset>
			<fieldset>
				<legend>Amenties</legend>
				<div class="row"> 
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Bedroom">Bedroom</label>
							<select id="p-bedroom" name="bedrooms">
								<option value="">Bedroom</option>
								<option value="0.5"  @if($property->bedrooms=='0.5') selected @endif>0.5</option>
								<option value="1" @if($property->bedrooms=='1') selected @endif>1</option>
								<option value="1.5" @if($property->bedrooms=='1.5') selected @endif>1.5</option>
								<option value="2" @if($property->bedrooms=='2') selected @endif>2</option>
								<option value="2.5" @if($property->bedrooms=='2.5') selected @endif>2.5</option>
								<option value="3" @if($property->bedrooms=='3') selected @endif>3</option>
								<option value="3.5" @if($property->bedrooms=='3.5') selected @endif>3.5</option>
								<option value="4" @if($property->bedrooms=='4') selected @endif>4</option>
								<option value="4.5" @if($property->bedrooms=='4.5') selected @endif>4.5</option>
								<option value="5" @if($property->bedrooms=='5') selected @endif>5</option>
								<option value="5.5" @if($property->bedrooms=='5.5') selected @endif>5.5</option>
								<option value="6" @if($property->bedrooms=='6') selected @endif>6</option>
								<option value="6.5" @if($property->bedrooms=='6.5') selected @endif>6.5</option>
								<option value="7" @if($property->bedrooms=='7') selected @endif>7</option>
								<option value="7.5" @if($property->bedrooms=='7.5') selected @endif>7.5</option>
								<option value="8" @if($property->bedrooms=='8') selected @endif>8</option>
								<option value="8.5" @if($property->bedrooms=='8.5') selected @endif>8.5</option>
								<option value="9" @if($property->bedrooms=='9') selected @endif>9</option>
								<option value="9.5" @if($property->bedrooms=='9.5') selected @endif>9.5</option>
								<option value="10" @if($property->bedrooms=='10') selected @endif>10</option>
							</select>
						</div>
					</div>
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Bathroom">Bathroom</label>
							<select id="bathroom" name="bathrooms">
								<option value="">Bathrooms</option>
								<option value="0.5" @if($property->bathrooms=='0.5') selected @endif>0.5</option>
								<option value="1" @if($property->bathrooms=='1') selected @endif>1</option>
								<option value="1.5" @if($property->bathrooms=='1.5') selected @endif>1.5</option>
								<option value="2" @if($property->bathrooms=='2') selected @endif>2</option>
								<option value="2.5" @if($property->bathrooms=='2.5') selected @endif>2.5</option>
								<option value="3" @if($property->bathrooms=='3') selected @endif>3</option>
								<option value="3.5" @if($property->bathrooms=='3.5') selected @endif>3.5</option>
								<option value="4" @if($property->bathrooms=='4') selected @endif>4</option>
								<option value="4.5" @if($property->bathrooms=='4.5') selected @endif>4.5</option>
								<option value="5" @if($property->bathrooms=='5') selected @endif>5</option>
								<option value="5.5" @if($property->bathrooms=='5.5') selected @endif>5.5</option>
								<option value="6" @if($property->bathrooms=='6') selected @endif>6</option>
								<option value="6.5" @if($property->bathrooms=='6.5') selected @endif>6.5</option>
								<option value="7" @if($property->bathrooms=='7') selected @endif>7</option>
								<option value="7.5" @if($property->bathrooms=='7.5') selected @endif>7.5</option>
								<option value="8" @if($property->bathrooms=='8') selected @endif>8</option>
								<option value="8.5" @if($property->bathrooms=='8.5') selected @endif>8.5</option>
								<option value="9" @if($property->bathrooms=='9') selected @endif>9</option>
								<option value="9.5" @if($property->bathrooms=='9.5') selected @endif>9.5</option>
								<option value="10" @if($property->bathrooms=='10') selected @endif>10</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row"> 
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Commercial Amenities">Commercial Amenities</label>
							<select id="commercial_amenities" name="commercial_amenities[]" multiple="multiple">
								<option value="">Commercial Amenities</option>
								@foreach($commercialamenities as $commercial)  
									<option value="{{$commercial->name}}" @if($property->commercial_amenities == $commercial->name) selected @endif >{{$commercial->name}}</option>
								@endforeach                     
							</select>
						</div>
					</div>
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Private Amenities">Private Amenities</label>
							<select id="private_amenities" name="private_amenities[]" multiple="multiple">
								<option value="">Private Amenities</option>
								@foreach($privateamentities as $private)  
								<option value="{{$private->name}}" @if($property->private_amenities == $private->name) selected @endif >{{$private->name}}</option>
								@endforeach
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Pets Allowed">Pets Allowed</label>
							<select id="pets_allowed" name="pets_allowed[]" multiple="multiple">
								<option value="">Pets Allowed</option>
								<option value="Breed Restrictions" @if($property->pets_allowed=='Breed Restrictions') selected @endif>Breed Restrictions</option>
								<option value="Call" @if($property->pets_allowed =='Call') selected @endif>Call</option>
								<option value="Cats OK" @if($property->pets_allowed =='Cats OK') selected @endif>Cats OK</option>
								<option value="Dogs OK" @if($property->pets_allowed=='Dogs OK') selected @endif>Dogs OK</option>
								<option value="No (PetsAllowed)" @if($property->pets_allowed=='No (PetsAllowed)') selected @endif>No (PetsAllowed)</option>
								<option value="Number Limit" @if($property->pets_allowed=='Number Limit') selected @endif>Number Limit</option>
								<option value="Size Limit" @if($property->pets_allowed=='Size Limit') selected @endif>Size Limit</option>
								<option value="Yes PetsAllowed" @if($property->pets_allowed=='Yes PetsAllowed') selected @endif>Yes (PetsAllowed)</option>
							</select>
						</div>
					</div>
					<div class="col-md-6 l-sec">
						<div class="field-row">
						<label for="Pets Allowed">Pool</label>
						<input type="checkbox" name="pool" style="width: auto;" class="number-field" id="pool"
						placeholder="Price" value="{{$property->pool}}" @if($property->pool=='1') checked @endif> 
						</div>
					</div>
				</div>
			</fieldset>
			<fieldset>
				<legend>Account information</legend>
				<div class="row">
				   <div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Payment Plan">Payment Plan</label>
							<input type="text" placeholder="Payment Plan" name="payment_plan" id="payment_plan" value="{{ $propertyfee->payment_plan }}">
						 </div>
					</div>
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Annual Community Fee">Annual Community Fee</label>
							<input type="text" placeholder="Annual Community Fee" name="annual_community_fee" id="annual_community_fee" value="{{ $propertyfee->annual_community_fee }}">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Commission">Commission</label>
							<input type="text" placeholder="Commission" name="commission" id="commission" value="{{ $propertyfee->commission }}">
						 </div>
					 </div>
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Deposit">Deposit</label>
							<input type="text" placeholder="Deposit" name="deposit" id="deposit" value="{{ $propertyfee->deposit }}">
						 </div>
					 </div>
				</div>
				<div class="row">
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Maintenance Fees">Maintenance Fees</label>
							<input type="text" placeholder="Maintenance Fees" name="maintenance_fee" id="maintenance_fee" value="{{ old('maintenance_fee') }}">
						</div>
					</div>
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Total Closing Fee">Total Closing Fee</label>
							<input type="text" placeholder="Total Closing Fee" name="total_closing_fee" id="total_closing_fee" value="{{ old('total_closing_fee') }}">
						</div>
					</div>
				</div>
			</fieldset>
			<fieldset>
				<legend>Images Information</legend>
				<div class="row">
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<div class="information-box">
							  <h3>Image upload</h3>
								<div class="box-content">                   
									<input type="file" name="featured_image" id="featured_image" style="color: green;padding: 5px;border: 1px dashed #123456;background-color: #f9ffe5;"/><br/>
								   @if ($errors->has('featured_image'))
									<span style="color:#fb0303">
										{{ $errors->first('featured_image') }}
									</span>
								 @endif
									<div class="media-left">
										 @if(isset($property->featured_image))
										  <img src="{{ URL::asset('upload/properties/'.$property->featured_image.'-s.jpg') }}" width="150" alt="Featured Image">
										 @endif                                                
									</div>
								</div>    
							</div>
						</div>
					</div>
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<div class="information-box">
							  <h3>Floor Plan</h3>
								<div class="box-content">
								   
									<input type="file" name="floor_plan" id="floor_plan" style="color: green;padding: 5px;border: 1px dashed #123456;background-color: #f9ffe5;" />
									<div class="media-left">
										 @if(isset($property->floor_plan))
												 
										  <img src="{{ URL::asset('upload/floorplan/'.$property->floor_plan.'-s.jpg') }}" width="150" alt="Floor Plan Image">
								
										 @endif                                                
									</div>
								   
								</div>    
							</div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6 l-sec">
						<div class="field-row">
						
							<div class="information-box">
								<h3>360 Vitual link</h3>            
								<div id="formdiv"> 
									<div id="filediv"></div>
									<input type="text" placeholder="360 Vitual link" name="video_link" id="video_link" value="{{ $propertymeta->video_link }}">
								</div>
							</div>
						</div>
					</div>
				</div>
			</fieldset>
			<fieldset>
				<legend>Information</legend>
				<div class="row">
					<div class="col-xs-6">
						<div class="field-row">
							<label for="Completion Date">Completion Date</label>
							<input type="date" placeholder="Completion Date" name="completion_date" id="completion_date" value="{{ $propertymeta->completion_date }}">                 
						</div>                    
					</div>
					<div class="col-xs-6">
						<div class="field-row">
							<label for="Completion Status">Completion Status</label>
							<select id="compeltion_status" name="compeltion_status">
								<option value="">Completion Status</option>
								<option value="Completed" @if($propertymeta->completion_status =='Completed') selected @endif>Completed</option>
								<option value="Off Plan" @if($propertymeta->completion_status =='Off Plan') selected @endif>Off Plan</option>
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-xs-6">
						<div class="field-row">
							<label for="Construction Completion Date">Construction Completion Date</label>
							<input type="date" placeholder="Construction Completion Date" name="cons_completion_date" id="cons_completion_date" value="{{ $propertymeta->construction_completion_date }}">                 
						</div>                    
					</div>
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Description">Description</label>
							<textarea rows="4" cols="50" name="devloper_description" id="devloper_description" placeholder="Description">{{ $propertymeta->devloper_description }}</textarea>
						</div>
					</div>

					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Developer">Developer</label>
							<input type="text" placeholder="Developer" name="meta_developer" id="meta_developer" value="{{ $propertymeta->meta_developer }}">
						</div>
					</div>

					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Developer Name">Developer Name</label>
							<input type="text" placeholder="Developer Name" name="developer_name" id="developer_name" value="{{ $propertymeta->developer_name }}">

						</div>
					</div>

					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Developer Detail">Developer Detail</label>
							<input type="text" placeholder="Developer Detail" name="developers_details" id="developers_details" value="{{ $propertymeta->developers_details }}">

						</div>
					</div>
					<div class="col-md-6 l-sec">
					<div class="field-row">
						<label for="Display Address">Display Address</label>
						<input type="checkbox" style="width:auto;" name="display_address" id="display_address" value="{{ $propertymeta->display_address }}" @if($propertymeta->display_address =='1') checked @endif>

					</div>
				</div>
				</div>

				<div class="row">
					<div class="col-xs-6">
						<div class="field-row">
							<label for="Exclusive">Exclusive</label>
							<select id="exclusive" name="exclusive">
								<option value="">Exclusive</option>
								<option value="Exclusive" @if($propertymeta->exclusive =='Exclusive') selected @endif>Exclusive</option>
								<option value="Non Exclusive" @if($propertymeta->exclusive =='Non Exclusive') selected @endif>Non Exclusive</option>
							</select>
						</div>
					</div>
					<div class="col-xs-6">
						<div class="field-row">
							<label for="Floor Type">Floor Type</label>
							<select id="floor_type" name="floor_type" multiple="multiple">
								<option value="">Floor Type</option>
								@foreach($floortype as $floortypes)  
									<option value="{{$floortypes->name}}" @if($propertymeta->floor_type ==$floortypes->name) selected @endif>{{$floortypes->name}}</option>
								@endforeach
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-xs-6">
						   <div class="field-row">
								<label for="Furnished Info">Furnished Info</label>
								<select id="furnished" name="furnished">
									<option value="">Furnished</option>
									<option value="yes" @if($propertymeta->furnished =='yes') selected @endif>Yes</option>
									<option value="no" @if($propertymeta->furnished =='no') selected @endif>No</option>
									<option value="Partly" @if($propertymeta->furnished =='Partly') selected @endif>Partly</option>       
								</select>
							</div>
						</div>

					<div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Listing Type">Listing Type</label>
									<select id="p-status" name="property_purpose">
									  <option value="">Listing Type</option>
									  <option value="Sale" @if($property->property_purpose =='Sale') selected @endif>For Sale</option>
									  <option value="Rent" @if($property->property_purpose =='Rent') selected @endif>For Rent</option>
									</select>
									@if ($errors->has('property_purpose'))
									<span style="color:#fb0303">
										{{ $errors->first('property_purpose') }}
									</span>
									@endif
								</div>
							</div>

				</div>

				<div class="row">
				  
					<div class="col-xs-6">
						<div class="field-row">
							<label for="Mandate">Mandate</label>
							<select id="mandate" name="mandate">
								<option value="">Mandate</option>
								<option value="Exclusive" @if($propertymeta->mandate =='Exclusive') selected @endif>Exclusive</option>
								<option value="Non Exclusive" @if($propertymeta->mandate =='Non Exclusive') selected @endif>Non Exclusive</option>
							  
							</select>
						</div>
					</div>

					<div class="col-xs-6">
					   <div class="field-row">
					   <label for="Mandate">Mandate</label>
					  <select id="construction_type" name="construction_type">
						  <option value="">Construction Type</option>
				<option value="Direct From Builder" @if($propertymeta->construction_type =='Direct From Builder') selected @endif>Direct From Builder
	</option>
				 <option value="Resale" @if($propertymeta->construction_type =='Resale') selected @endif>Resale</option>
						  
						</select>
					  </div>
					</div>

				</div>

				<div class="row">
					<div class="col-xs-6">
					   <div class="field-row">
					   <label for="Mandate">Ownership type</label>
					  <select id="ownership_type" name="ownership_type">
						<option value="">Ownership type</option>
						<option value="Freehold" @if($propertymeta->ownership_type =='Freehold') selected @endif>Freehold</option>
						<option value="Non Freehold" @if($propertymeta->ownership_type =='Non Freehold') selected @endif>Non Freehold</option>
						<option value="Leasehold" @if($propertymeta->ownership_type =='Leasehold') selected @endif>Leasehold</option>
						</select>
					  </div>
					</div>

					<div class="col-xs-6">
						<div class="field-row">
							<label for="Owner Type">Owner Type</label>
							<select id="owner_type" name="owner_type">
								<option value="">Owner Type</option>
								<option value="POA" @if($propertymeta->owner_type =='POA') selected @endif>POA</option>
								<option value="Owner" @if($propertymeta->owner_type =='Owner') selected @endif>Owner</option>
								<option value="Developer" @if($propertymeta->owner_type =='Developer') selected @endif>Developer</option>
									  
							</select>
						</div>
					</div>
				</div>
				<div class="row">
				   <div class="col-xs-6">
						<div class="field-row">
							<label for="Property Sub Type">Property Sub Type</label>
							<select id="property_sub_type" name="property_sub_type">
								<option value="">Property Sub Type</option>
								@foreach($propertysubtype as $floortypes)  
									<option value="{{$floortypes->name}}" @if($propertymeta->property_sub_type ==$floortypes->name) selected @endif>{{$floortypes->name}}</option>
								@endforeach
							</select>
						</div>
					</div>

					<div class="col-xs-6">
                   <div class="field-row">
						<label for="Property Type">Property Type</label>
						<select id="properties_type" name="properties_type">
							<option value="">Property Type</option>
							@foreach($propertietypelist as $propertietype)  
								<option value="{{$propertietype->name}}" @if($propertymeta->properties_type ==$propertietype->name) selected @endif>{{$propertietype->name}}</option>
							@endforeach
						</select>
					</div>
                </div>
				</div>

				<div class="row">
				  <div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="RERA Permit Number">RERA Permit Number</label>
							<input type="text" placeholder="RERA Permit Number" name="rera_permit_number" id="rera_permit_number" value="{{ $propertymeta->rera_permit_number }}">
								  
						</div>
					</div> 
						  <div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Unit Level">Unit Level</label>
									<input type="text" placeholder="Unit Level" name="unit_level" id="unit_level" value="{{ $propertymeta->unit_level }}">
								  
								 </div>
								 </div>

								 <div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Unit Number">Unit Number</label>
									<input type="text" placeholder="Unit Number" name="unit_no" id="unit_no" value="{{ $propertymeta->unit_no }}">
								  
								 </div>
								 </div>

								 <div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Video Link">Video Link</label>
									<input type="text" placeholder="Video Link" name="video_link" id="video_link" value="{{ $propertymeta->video_link }}">
								  
								 </div>
								 </div>

								 <div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Year Built">Year Built</label>
									<input type="text" placeholder="Year Built" name="year_built" id="year_built" value="{{ $propertymeta->year_built }}">
								  
								 </div>
								 </div>

								 <div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Zip/Postal Code">Zip/Postal Code</label>
									<input type="text" placeholder="Zip/Postal Code" name="zipcode" id="zipcode" value="{{ $propertymeta->zipcode }}">
								  
								 </div>
								 </div>

								   <div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Internal Notes">Internal Notes</label>
									<input type="text" placeholder="Internal Notes" name="internal_notes" id="internal_notes" value="{{ $propertymeta->internal_notes }}">
								  
								 </div>
								 </div>
								   <div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Starting Price">Starting Price</label>
									<input type="text" placeholder="Starting Price" name="starting_price" id="starting_price" value="{{ $propertymeta->starting_price }}">
								  
								 </div>
								 </div>

								   <div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Number of BHK">Number of BHK</label>
									<input type="text" placeholder="Number of BHK" name="no_of_bhk" id="no_of_bhk" value="{{ $propertymeta->no_of_bhk }}">
								  
								 </div>
								 </div>

				</div>
				<div class="row">
				  
				  <div class="col-xs-6">
								   <div class="field-row">
										<label for="Avalability Status">Avalability Status</label>
								  <select id="avalability_status" name="avalability_status">
									  <option value="">Avalability Status</option>
							<option value="Off-Market" @if($propertymeta->avalability_status =='Completed') selected @endif>Off-Market</option>
							 <option value="Request Activation" @if($propertymeta->avalability_status=='Off Plan') selected @endif>Request Activation</option>
							 <option value="Active" @if($propertymeta->avalability_status=='Off Plan') selected @endif>Active</option>
							 <option value="Pending" @if($propertymeta->avalability_status=='Off Plan') selected @endif>Pending</option>
							 <option value="Under Contract" @if($propertymeta->avalability_status=='Off Plan') selected @endif>Under Contract</option>
							 <option value="Withdrawn" @if($propertymeta->avalability_status=='Off Plan') selected @endif>Withdrawn</option>
							  <option value="Sold" @if($propertymeta->avalability_status=='Off Plan') selected @endif>Sold</option>
							   <option value="Rented" @if($propertymeta->avalability_status=='Off Plan') selected @endif>Rented</option>
								<option value="Archived" @if($propertymeta->avalability_status=='Off Plan') selected @endif>Archived</option>
									  
									</select>
								  </div>
								</div>
				</div>
			</fieldset>
			<fieldset>
				<legend>Location</legend>
				<div class="row">
					<div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Building">Building</label>
							<input type="text" placeholder="Building" name="building" id="building" value="{{ old('building') }}">
								  
								 </div>
								 </div>
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Neighbourhood">Neighbourhood</label>
							<input type="text" placeholder="Neighbourhood" name="neighborhood" id="neighborhood" value="{{ $propertylocation->neighborhood }}">
								  
						</div>
					</div>


							<div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Longitude">Longitude</label>
								  <input type="text" name="longitude" placeholder="Longitude" id="p-long" value="{{ $propertylocation->longitude }}">
								</div>
							  </div>
								 <div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Latitude">Latitude</label>
								  <input type="text" name="latitude" placeholder="Latitude" id="latitude" value="{{ $propertylocation->latitude }}" >
								</div>
							  </div>
				</div>

				<div class="row">
				  
						   <div class="col-xs-6">
								   <div class="field-row">
										<label for="Country">Country</label>
								  <select id="country" name="country">
									  <option value="">Country</option>

										@foreach($country as $countries)  
										<option value="{{$countries->name}}" @if($propertylocation->country ==$countries->name) selected @endif>{{$countries->name}}</option>
									
									@endforeach

							
									</select>
								  </div>
								</div>

								<div class="col-xs-6">
								   <div class="field-row">
										<label for="City">City</label>
								  <select id="city" name="city">
									  <option value="">City</option>

									  @foreach($city as $cities)  
										<option value="{{$cities->name}}" @if($propertylocation->city ==$cities->name) selected @endif>{{$cities->name}}</option>
									
									@endforeach
												  
									</select>
								  </div>
								</div>
				</div>
				<div class="row">
				  
				  <div class="col-xs-6">
								   <div class="field-row">
										<label for="State">State</label>
								  <select id="state" name="state">
									  <option value="">State</option>
							<option value="Migrated" @if($propertylocation->state =='Migrated') selected @endif>Migrated</option>
							 <option value="Updated" @if($propertylocation->state =='Updated') selected @endif>Updated</option>
									  
									</select>
								  </div>
								</div>

								<div class="col-xs-6">
								   <div class="field-row">
								   <label for="Sub Community">Sub Community</label>
								  <select id="sub_community" name="sub_community">
									  <option value="">Sub Community</option>
							<option value="Completed" @if($propertylocation->sub_community =='Completed') selected @endif>Completed</option>
							 <option value="Off Plan" @if($propertylocation->sub_community =='Off Plan') selected @endif>Off Plan</option>
									  
									</select>
								  </div>
								</div>
				</div>
				<div class="row">
				  
				  <div class="col-xs-6">
								   <div class="field-row">
									<label for="Geocode Accuracy">Geocode Accuracy</label>
								  <select id="geocode_accuracy" name="geocode_accuracy">
									  <option value="">Geocode Accuracy</option>
							<option value="Address" @if($propertylocation->geocode_accuracy =='Completed') selected @endif>Address</option>
							 <option value="NearAddress" @if($propertylocation->geocode_accuracy=='Off Plan') selected @endif>NearAddress</option>
							 <option value="Block" @if($propertylocation->geocode_accuracy=='Block') selected @endif>Block</option>
							 <option value="Street" @if($propertylocation->geocode_accuracy=='Off Plan') selected @endif>Street</option>
							 <option value="ExtendedZip" @if($propertylocation->geocode_accuracy=='Off Plan') selected @endif>ExtendedZip</option>
							 <option value="Zip" @if($propertylocation->geocode_accuracy=='Off Plan') selected @endif>Zip</option>
							 <option value="Neighborhood" @if($propertylocation->geocode_accuracy=='Off Plan') selected @endif>Neighborhood</option>
							 <option value="City" @if($propertylocation->geocode_accuracy=='Off Plan') selected @endif>City</option>
							 <option value="County" @if($propertylocation->geocode_accuracy=='Off Plan') selected @endif>County</option>
							 <option value="State" @if($propertylocation->geocode_accuracy=='Off Plan') selected @endif>State</option>
							 <option value="Unknown" @if($propertylocation->geocode_accuracy=='Off Plan') selected @endif>Unknown</option>
									  
									</select>
								  </div>
								</div>
				<div class="col-xs-6">
								<div class="field-row">
								<label for="Address">Address</label>
								<input type="text" placeholder="Address" name="address" id="1p-address" value="{{ $propertylocation->address }}" > 
						
						<!--<input type="text" placeholder="Address" name="address" id="p-address" value="{{ old('address') }}" onkeydown="if (event.keyCode == 13) return false;">-->
								@if ($errors->has('address'))
									<span style="color:#fb0303">
										{{ $errors->first('address') }}
									</span>
								 @endif
							  </div>
							</div>
				</div>
			</fieldset>
			<fieldset>
				<legend>Price Infomation</legend>
				<div class="row">
				  
						<div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Listing Price">Listing Price</label>
									<div class="input-group l-icon">
									  <span class="input-group-addon"><i class="fa fa-dollar"></i></span>
									  <input type="text" name="listing_price" class="form-control number-field" id="listing_price"
										   placeholder="Listing Price" value="{{ $propertyprice->listing_price }}">  
									</div>
									
								  </div>
								</div> 

								<div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Price Changed at">Price Changed at</label>
									<div class="input-group l-icon">
									  <span class="input-group-addon"><i class="fa fa-dollar"></i></span>
									  <input type="date" name="price_changed_at" class="form-control number-field" id="price_changed_at"
										   placeholder="Price Changed at" value="{{ $propertyprice->price_changed_at }}">  
									</div>
									
								  </div>
								</div>
				</div>
				<div class="row">
				  
				  <div class="col-md-6 l-sec">
								<div class="field-row">
								<label for="Service Charge">Service Charge</label>
							<input type="text" placeholder="Service Charge" name="service_charge" id="service_charge" value="{{ $propertyprice->service_charge }}">
								  
								 </div>
								 </div>
								 <div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Taxes">Taxes</label>
							<input type="text" placeholder="Taxes" name="taxes" id="taxes" value="{{ $propertyprice->taxes }}">
								  
								 </div>
								 </div>

								 <div class="col-md-6 l-sec">
								<div class="field-row"><label for="Price On Request">Price On Request</label> 
							<input type="checkbox" style="width:auto;"  name="price_on_request" id="price_on_request" value="{{$propertyprice->price_on_request}}">
								  
								 </div>
								 </div>
				</div>
			</fieldset>
			<fieldset>
				<legend>Size Infomation</legend>
				<div class="row">
							<div class="col-xs-6">
								<div class="field-row">
								<label for="Measurment">Measurment</label> 
								  <select id="measurment" name="measurment">
										<option value="">Measurment</option>
										<option value="Metric" @if($propertymeta->measurment =='Metric') selected @endif>Metric</option>
										<option value="Non-Metric" @if($propertymeta->measurment =='Non-Metric') selected @endif>Non-Metric</option>
									</select>
								</div>
							</div>

							<div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Size">Size</label>
									<input type="text" placeholder="Size" name="size" id="size" value="{{ $propertymeta->size }}">
								 </div>
							</div>

				</div>
			</fieldset>
			<fieldset>
				<legend>Specs Infomation</legend>
				<div class="row">
					<div class="col-xs-6">
					   <div class="field-row">
							<label for="Building Style">Building Style</label>
							<select id="building_style" name="building_style" multiple="multiple">
							<option value="">Building Style</option>
							@foreach($buildingstyles as $buildingstyle)  
								<option value="{{$buildingstyle->name}}" @if($propertyspec->building_style ==$buildingstyle->name) selected @endif>{{$buildingstyle->name}}</option>
							@endforeach
						</select>
					  </div>
					</div>
					<div class="col-xs-6">
					   <div class="field-row">
						<label for="Construction Type">Construction Type</label>
					  <select id="construction_type" name="construction_type">
						  <option value="">Construction Type</option>
				
							@foreach($constructiontypes as $constructiontype)  
							  <option value="{{$constructiontype->name}}" @if($propertyspec->construction_type ==$constructiontype->name) selected @endif>{{$constructiontype->name}}</option>

							@endforeach
				
						</select>
					  </div>
					</div>

				</div>
				<div class="row">
				  
					<div class="col-xs-6">
							<div class="field-row">
								<label for="Heating Type">Heating Type</label>
								  <select id="heating_type" name="heating_type" multiple="multiple">
									  <option value="">Heating Type</option>

										@foreach($heatingtypes as $heatingtype)  
										  <option value="{{$heatingtype->name}}" @if($propertyspec->heating_type ==$heatingtype->name) selected @endif>{{$heatingtype->name}}</option>

										@endforeach
									</select>
								  </div>
								</div>

								<div class="col-xs-6">
								   <div class="field-row">
								   <label for="Listing Sub Type">Listing Sub Type</label>
								  <select id="listing_sub_type" name="listing_sub_type">
									  <option value="">Listing Sub Type</option>
							<option value="Residential" @if($propertyspec->listing_sub_type =='Residential') selected @endif>Residential</option>
							 <option value="Commercial" @if($propertyspec->listing_sub_type =='Commercial') selected @endif>Commercial</option>
									  
									</select>
								  </div>
								</div>
				</div>
				<div class="row">
				  <div class="col-md-6 l-sec">
								<div class="field-row">
								<label for="Build Year">Build Year</label>
							<input type="text" placeholder="Build Year" name="build_year" id="build_year" value="{{ $propertyspec->build_year }}">
								  
								 </div>
								 </div>
								 <div class="col-md-6 l-sec">
								<div class="field-row">
								<label for="Floor">Floor</label>
							<input type="text" placeholder="Floor" name="floor" id="floor" value="{{ $propertyspec->floor }}">
								  
								 </div>
								 </div>

								 <div class="col-md-6 l-sec">
								<div class="field-row">
								<label for="No of Floor">No of Floor</label>
							<input type="text" placeholder="No of Floor" name="number_of_floors" id="no_of_floor" value="{{ $propertyspec->no_of_floor }}">
								  
								 </div>
								 </div>
								 <div class="col-md-6 l-sec">
								<div class="field-row">
									<label for="Number Of Garage Spaces">Number Of Garage Spaces</label>
									<input type="text" placeholder="Number Of Garage Spaces" name="number_of_garage_spaces" id="no_of_garge_spaces" value="{{ $propertyspec->number_of_garage_spaces }}">
								  
								 </div>
								 </div>
								 <div class="col-md-6 l-sec">
								<div class="field-row">
								<label for="Number of Parking Spaces">Number of Parking Spaces</label>
							<input type="text" placeholder="Number of Parking Spaces" name="number_of_parking_spaces" id="number_of_parking_spaces" value="{{ $propertyspec->no_of_parking_spaces }}">
								  
								 </div>
								 </div>
								 <div class="col-md-6 l-sec">
								<div class="field-row">
								<label for="Parking Spaces">Parking Spaces</label>
							<input type="text" placeholder="Parking Spaces" name="parking_spaces" id="parking_spaces" value="{{ $propertyspec->parking_spaces }}">
								  
								 </div>
								 </div>

				</div>

				<div class="row">
				   <div class="col-xs-6">
								   <div class="field-row">
								   <label for="Other Rooms">Other Rooms</label>
								  <select id="other_rooms" name="other_rooms" multiple="multiple">
									  <option value="">Other Rooms</option>
							<option value="Powder room" @if($propertyspec->other_rooms =='Powder room') selected @endif>Powder room</option>
							 <option value="Basement" @if($propertyspec->other_rooms =='Basement') selected @endif>Basement</option>
							 <option value="Maids room" @if($propertyspec->other_rooms =='Maids room') selected @endif>Maids room</option>
							 <option value="Drivers room" @if($propertyspec->other_rooms =='Drivers room') selected @endif>Drivers room</option>
							 <option value="laundry room" @if($propertyspec->other_rooms =='laundry room') selected @endif>laundry room</option>
							 <option value="Storage room" @if($propertyspec->other_rooms =='Storage room') selected @endif>Storage room</option>
							 <option value="Pantry" @if($propertyspec->other_rooms =='Pantry') selected @endif>Pantry</option>
							 <option value="Study" @if($propertyspec->other_rooms =='Study') selected @endif>Study</option>
									  
									</select>
								  </div>
								</div>
								</div>
			</fieldset>
			<fieldset>
				<legend>SEO Infomation</legend>
			
				<div class="row">
					<div class="col-md-6 l-sec">
					<div class="field-row">
						<label for="Seo Title">Seo Title</label>
						<input type="text" placeholder="Seo Title" name="meta_title" id="meta_title" value="{{ $propertymeta->meta_title }}">
					 </div>
					</div>
					<div class="col-md-6 l-sec">
						<div class="field-row">
							<label for="Seo Keywords">Seo Keywords</label>
							<input type="text" placeholder="Seo Keywords" name="meta_keyword" id="meta_keyword" value="{{ $propertymeta->meta_keyword }}">
						 </div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-12 l-sec">
						<div class="field-row">
						<label for="Meta Description">Meta Description</label>
							<textarea rows="4" cols="50" name="meta_description" id="meta_description" placeholder="Meta Description" >{{ $propertymeta->meta_description }}</textarea>
						</div>
				    </div>
				</div>
			</fieldset>
			<hr />
			<button type="submit" id="SaveAccount" class="btn btn-lg submit button-icon">Save Changes</button>
		 {!! Form::close() !!}
</section>
    <!-- end:content -->
@endsection
