<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maxareaunit extends Model
{
    protected $table = 'maxareaunit';

     protected $fillable = ['id','code','name','status'];

     public $timestamps = false;
}
