<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emailer extends Model
{
   protected $table = 'emailers';

    protected $fillable = ['name','email','phone','message'];
 
	
	 public $timestamps = false;
}
