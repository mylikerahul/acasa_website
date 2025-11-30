<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submenu extends Model
{
    protected $table = 'admin_submenu';
    protected $fillable = ['label','link','parent','status'];

     public $timestamps = false;
}
