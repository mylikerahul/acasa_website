<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Column_action extends Model
{
    protected $table = 'column_action';
     protected $fillable = ['module_name', 'lable', 'status'];
     public $timestamps = false;
}
