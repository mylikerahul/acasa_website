<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_data extends Model
{
    protected $table = 'project_data';

    protected $fillable = ['id','sub_community_id','name', 'status'];

 
	
	 public $timestamps = false;
    
}
