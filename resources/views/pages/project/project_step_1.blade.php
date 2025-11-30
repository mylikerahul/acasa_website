@extends("app")
@section('head_title', 'Create Project | '.getcong('site_name') )
@section('head_url', Request::url())
@section("content")
	<!--Breadcrumb Section-->
<style>
.breadcrumb-box{display:none;}
select{background: rgba(0, 0, 0, 0.49);}
.profile{padding-top:120px !important;}
</style>	
<div class="profile " style="padding-top:175px">
	<div class="inner-container container">
	  <h1>Create Project</h1>
	</div>  
</div>
<!-- begin:content -->
<section class="main-container container update_property">
   <!--http://digitalfy.in/dlh/property_step_1/eyJpdiI6Imw4VGpoMW1NRnFWKzYwUXhLOXhPdVE9PSIsInZhbHVlIjoiZTJpY2lDS0l4RHVOZXVvUXBBXC9nQ3c9PSIsIm1hYyI6Ijk5ZmFmYzBiZjg3Yzc4ZTZlNWVmNTZmNmFjMDc4YmZkY2M1ZjZhN2QwOGFhZDgzNWJmZGExMGI5OTE3ODkxYmMifQ==-->
	   {!! Form::open(array('url' => 'admin/project_step_1/'.Crypt::encryptString(@$project->id),'class'=>'','id'=>'submit-property-main-form','role'=>'form','enctype' => 'multipart/form-data')) !!}
		   @if(Session::has('flash_message'))
			   <div class="alert alert-success">
				  <button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>
				  {{ Session::get('flash_message') }}
			   </div>
			@endif
				<legend> Project Info</legend>
				<input type="hidden" name="id" value="{{ Crypt::encryptString(@$project->id) }}">
			

			 
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Floors</label>    
					  <select  name="floors">
					      <?php
					            for($i=0; $i<=20; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$project->floors ? 'selected':''  ?> > <?=$i ?></option>
					                <?php
					            }
					      ?>
					      
					  </select>               
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Rooms</label>    
					  <select  name="rooms">
					      <?php
					            for($i=0; $i<=50; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$project->rooms ? 'selected':''  ?> > <?=$i ?></option>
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
					  <label>Total Building</label>    
					  <select  name="total_building">
					      <?php
					            for($i=0; $i<=20; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$project->total_building ? 'selected':''  ?> > <?=$i ?></option>
					                <?php
					            }
					      ?>
					      
					  </select>               
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Vaastu</label>    
					  <select  name="Vaastu">
					      <?php
					            for($i=0; $i<=20; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$project->Vaastu ? 'selected':''  ?> > <?=$i ?></option>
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
					  <label>Lift</label>    
					  <select  name="Lift">
					      <?php
					            for($i=0; $i<=20; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$project->Lift ? 'selected':''  ?> > <?=$i ?></option>
					                <?php
					            }
					      ?>
					      
					  </select>               
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Club</label>    
					  <select  name="Club">
					      <?php
					            for($i=0; $i<=10; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$project->Club ? 'selected':''  ?> > <?=$i ?></option>
					                <?php
					            }
					      ?>
					      
					  </select>               
				   </div>
				</div>
			 </div>

			 

    <!--
			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row">
					  <label>Flooring</label>
					  <select id="flooring" name="flooring">
						 <option value="">Flooring</option>
						 <option value="Marble" <?php echo $project->flooring=='Marble' ? 'selected':''  ?> >Marble</option>
						 <option value="Tiles" <?php echo $project->flooring=='Tiles' ? 'selected':''  ?>  >Tiles</option>
						 <option value="Others" <?php echo $project->flooring=='Others' ? 'selected':''  ?>  >Others</option>
						 <option value="Vitrified" <?php echo $project->flooring=='Vitrified' ? 'selected':''  ?> >Vitrified</option>
						 <option value="Wooden" <?php echo $project->flooring=='Wooden' ? 'selected':''  ?> >Wooden</option>
						 <option value="Not available" <?php echo $project->flooring=='Not available' ? 'selected':''  ?> >Not available</option>
					  </select>
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row">
					  <label>Furnishing</label>
					  <select id="furnishing" name="furnishing">
						 <option value="">select</option>
						 <option value="Furnished" <?php echo $project->furnishing=='Furnished' ? 'selected':''  ?> >Furnished</option>
						 <option value="UnFurnished" <?php echo $project->furnishing=='UnFurnished' ? 'selected':''  ?> >UnFurnished</option>
						 <option value="Semi Furnished" <?php echo $project->furnishing=='Semi Furnished' ? 'selected':''  ?> >Semi Furnished</option>
					  </select>
				   </div>
				</div>
			 </div>-->

			 <div class="row">
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Swimming Pool</label>    
					  <select  name="SwimmingPool">
					      <?php
					            for($i=0; $i<=10; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$project->SwimmingPool ? 'selected':''  ?> > <?=$i ?></option>
					                <?php
					            }
					      ?>
					      
					  </select>               
				   </div>
				</div>
				<div class="col-md-6 l-sec">
				   <div class="field-row"> 
					  <label>Parking</label>    
					  <select  name="Parking">
					      <?php
					            for($i=0; $i<=10; $i++){
					                ?>
					                <option value="<?=$i ?>" <?php echo $i==$project->Parking ? 'selected':''  ?> > <?=$i ?></option>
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
    				   <label for="amenity_{{$amenity->id}}"> <input type="checkbox" name="amenity[]" <?php $amenities = explode(',',$project->amenities);  if(in_array($amenity->id,$amenities)){ echo 'checked';}  ?> value="{{$amenity->id}}" id="amenity_{{$amenity->id}}">  {{$amenity->name}} </label>
    				</div>
			     @endforeach
				
				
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

