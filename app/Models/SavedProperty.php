<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedProperty extends Model
{
    protected $table = 'saved_property';
    protected $fillable = ['id','user_id','property_id'];
	 public $timestamps = false;
    
}
