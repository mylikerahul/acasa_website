<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partners extends Model
{
    protected $table = 'partners';

    protected $fillable = ['name','url','partner_image'];
 
	
	 public $timestamps = false;
    
}
