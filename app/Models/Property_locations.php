<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property_locations extends Model
{
    protected $table = 'property_locations';

     protected $fillable = ['id', 'property_id','construction', 'occupancy', 'country', 'city', 'area', 'development', 'sub-development', 'street_leaf', 'unit_number', 'floor_number', 'beachfront_properties', 'coworking_communities', 'family_friendly_communities', 'golf_side_villas', 'health_wllness', 'island_living', 'lakeside_homes', 'pet_firendly_communities', 'urban_living', 'watherfront_properties', 'apartment', 'villa', 'user_commercial', 'land', 'residential', 'commercial', 'healthcare', 'educational', 'hotel_leisure', 'industrial', 'alternative_investment', 'status'];

     public $timestamps = false;
}
