<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Minareaunit extends Model
{
    protected $table = 'minareaunit';

     protected $fillable = ['id','name','status'];

     public $timestamps = false;
}
