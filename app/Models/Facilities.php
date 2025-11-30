<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facilities extends Model
{
    protected $table = 'facilities';

     protected $fillable = ['id', 'property_id', 'kitchen_open_plan', 'kitchen_closed', 'back_kitchen', 'dry_pantry', 'maid_quarters', 'maid_quarters_qty', 'driver_quarters', 
     'storage_room', 'storage_room_qty', 'laundry_room', 'study_room', 'study_room_qty', 'games_room', 'library', 'cinema_room', 'landing_area', 'wine_cellar', 'terraces', 
     'balconies', 'balconies_qty', 'basement', 'furnished', 'built_in_wardrobes', 'built_in_wardrobes_qty', 'walk_in_closets', 'smart_home_technology', 'equipped_kitchen', 
     'equipped_kitchen_stove', 'equipped_kitchen_fridge', 'equipped_kitchen_dish_washer', 'kitchen_Countertops_tile', 'kitchen_Countertops_wood', 'kitchen_Countertops_cement', 
     'kitchen_Countertops_marble', 'kitchen_Countertops_composite', 'flooring_tile', 'flooring_wood', 'flooring_carpet', 'flooring_stone', 'equipped_laundry', 'reception_service', 
     'concierge_service', 'valet_parking', 'swimming_pool', 'swimming_pool_private', 'swimming_pool_communal', 'swimming_pool_overflow', 'swimming_pool_heated', 'swimming_pool_infinity', 
     'swimming_pool_cooled', 'swimming_pool_standard', 'swimming_pool_both', 'Jacuzzi', 'steam_room', 'sauna', 'gymnasium', 'gymnasium_private', 'gymnasium_communal', 'gymnasium_both', 
     'tennis_court', 'squash_court', 'basketball_court', 'basketball_court_private', 'basketball_court_communal', 'basketball_court_both', 'golf_course', 'bbo', 'private_elevator', 
     'allocated_parking'];

     public $timestamps = false;
}
