<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model{
    protected $table = 'employee';
    protected $fillable = ['first_name','last_name','email','mobile','orn_number','languages'];
	 public $timestamps = false;
    
}
