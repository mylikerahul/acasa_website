<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission_individual extends Model{
    protected $table = 'permission_individual';
    protected $fillable = ['user_id','module', 'cta_key', 'value'];
	 public $timestamps = false;
    
}
