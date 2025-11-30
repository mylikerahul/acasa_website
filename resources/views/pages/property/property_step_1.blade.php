@extends("app")
@section('head_title', 'Create Property | '.getcong('site_name') )
@section('head_url', Request::url())
@section("content")
	<!--Breadcrumb Section-->
<style>
.breadcrumb-box{display:none;}
select{background: rgba(0, 0, 0, 0.49);}
.profile{padding-top:120px !important;}
</style>	
<div class="profile">
	<div class="inner-container container">
	  <h1>Create Property</h1>
	</div>  
</div>
<!-- begin:content -->
<section class="main-container container update_property">
   <!--http://digitalfy.in/dlh/property_step_1/eyJpdiI6Imw4VGpoMW1NRnFWKzYwUXhLOXhPdVE9PSIsInZhbHVlIjoiZTJpY2lDS0l4RHVOZXVvUXBBXC9nQ3c9PSIsIm1hYyI6Ijk5ZmFmYzBiZjg3Yzc4ZTZlNWVmNTZmNmFjMDc4YmZkY2M1ZjZhN2QwOGFhZDgzNWJmZGExMGI5OTE3ODkxYmMifQ==-->
	   {!! Form::open(array('url' => 'property_step_1/'.Crypt::encryptString(@$property->id),'class'=>'','id'=>'submit-property-main-form','role'=>'form','enctype' => 'multipart/form-data')) !!}
		   @if(Session::has('flash_message'))
			   <div class="alert alert-success">
				  <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
				  {{ Session::get('flash_message') }}
			   </div>
			@endif
				<legend> Flat/Room Info</legend>
				<input type="hidden" name="id" value="{{ Crypt::encryptString(@$property->id) }}">
			

			 
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Bedroom Room</label>    
					  <select  name="bedroom">
					      <?php
					            for($i=0; $i<=10; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$property->bedroom ? 'selected':''  ?> > <?=$i ?></option>
					                <?php
					            }
					      ?>
					      
					  </select>               
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Bathroom Room</label>    
					  <select  name="bathroom">
					      <?php
					            for($i=0; $i<=10; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$property->bathroom ? 'selected':''  ?> > <?=$i ?></option>
					                <?php
					            }
					      ?>
					      
					  </select>               
				   </div>
				</div>
			 </div>
			 
			 
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Kitchen Room</label>    
					  <select  name="kitchen_room">
					      <?php
					            for($i=0; $i<=10; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$property->kitchen_room ? 'selected':''  ?> > <?=$i ?></option>
					                <?php
					            }
					      ?>
					      
					  </select>               
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Total Room</label>    
					  <select  name="total_room">
					      <?php
					            for($i=0; $i<=10; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$property->total_room ? 'selected':''  ?> > <?=$i ?></option>
					                <?php
					            }
					      ?>
					      
					  </select>               
				   </div>
				</div>
			 </div>
			 
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Guest Room</label>    
					  <select  name="guest_room">
					      <?php
					            for($i=0; $i<=10; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$property->guest_room ? 'selected':''  ?> > <?=$i ?></option>
					                <?php
					            }
					      ?>
					      
					  </select>               
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Other Room</label>    
					  <select  name="other_room">
					      <?php
					            for($i=0; $i<=10; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$property->other_room ? 'selected':''  ?> > <?=$i ?></option>
					                <?php
					            }
					      ?>
					      
					  </select>               
				   </div>
				</div>
			 </div>

			 


			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row">
					  <label>Flooring</label>
					  <select id="flooring" name="flooring">
						 <option value="">Flooring</option>
						 <option value="Marble" <?php echo $property->flooring=='Marble' ? 'selected':''  ?> >Marble</option>
						 <option value="Tiles" <?php echo $property->flooring=='Tiles' ? 'selected':''  ?>  >Tiles</option>
						 <option value="Others" <?php echo $property->flooring=='Others' ? 'selected':''  ?>  >Others</option>
						 <option value="Vitrified" <?php echo $property->flooring=='Vitrified' ? 'selected':''  ?> >Vitrified</option>
						 <option value="Wooden" <?php echo $property->flooring=='Wooden' ? 'selected':''  ?> >Wooden</option>
						 <option value="Not available" <?php echo $property->flooring=='Not available' ? 'selected':''  ?> >Not available</option>
					  </select>
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row">
					  <label>Furnishing</label>
					  <select id="furnishing" name="furnishing">
						 <option value="">select</option>
						 <option value="Furnished" <?php echo $property->furnishing=='Furnished' ? 'selected':''  ?> >Furnished</option>
						 <option value="UnFurnished" <?php echo $property->furnishing=='UnFurnished' ? 'selected':''  ?> >UnFurnished</option>
						 <option value="Semi Furnished" <?php echo $property->furnishing=='Semi Furnished' ? 'selected':''  ?> >Semi Furnished</option>
					  </select>
				   </div>
				</div>
			 </div>

			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Total Lift</label>    
					  <select  name="lift">
					      <?php
					            for($i=0; $i<=10; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$property->lift ? 'selected':''  ?> > <?=$i ?></option>
					                <?php
					            }
					      ?>
					      
					  </select>               
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Floor Number</label>    
					  <select  name="floor_no">
					      <?php
					            for($i=0; $i<=10; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$property->floor_no ? 'selected':''  ?> > <?=$i ?></option>
					                <?php
					            }
					      ?>
					      
					  </select>               
				   </div>
				</div>
			 </div> 
			 <div class="row">
			     <label>Ammenities</label>
			     @foreach($amenities as $amenity)
			        <div class="col-md-3 l-sec">
    				   <label for="amenity_{{$amenity->id}}"> <input type="checkbox" name="amenity[]" <?php $amenities = explode(',',$property->amenities);  if(in_array($amenity->id,$amenities)){ echo 'checked';}  ?> value="{{$amenity->id}}" id="amenity_{{$amenity->id}}">  {{$amenity->name}} </label>
    				</div>
			     @endforeach
				
				
			</div>

			 

			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row">  
					  <label>Min Area <small>in sq. ft</small></label>                   
					  <input type="text" placeholder="Max Area" name="min_area" id="p-title" value="{{ $property->min_area}}">                    
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Max Area  <small>in sq. ft</small></label>                   
					  <input type="text" placeholder="Max area" name="max_area" id="saleable_areaUnit" value="{{ $property->max_area }}">                    
				   </div>
				</div>
			 </div>

			 <div class="row">
			    <div class="form-group">
			         <input type="submit"  class=" btn-lg btn-primary pull-right submit"  value="Next">
			    </div>
			</div>
		  {!! Form::close() !!}
	</section>
	<!-- end:content -->
@endsection

