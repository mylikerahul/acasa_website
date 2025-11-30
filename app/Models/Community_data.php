<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Community_data extends Model
{
    protected $table = 'community_data';

    protected $fillable = ['id','city_id','name', 'status'];

 
	
	 public $timestamps = false;
    
}
