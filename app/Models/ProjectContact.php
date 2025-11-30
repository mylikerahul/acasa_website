<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectContact extends Model
{
   protected $table = 'project_contacts';

    protected $fillable = ['project_id','name','email','phone','message'];
 
	
	 public $timestamps = false;
}
