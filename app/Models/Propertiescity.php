<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Propertiescity extends Model
{
    protected $table = 'indiacities';

     protected $fillable = ['id','code','name','status'];

     public $timestamps = false;
}
