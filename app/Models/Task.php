<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'tasks';

    protected $fillable = ['title','category','imageurl'];
 
	
	 public $timestamps = false;

     public function posts()
{
    return $this->hasMany('App\Post');
}
}
