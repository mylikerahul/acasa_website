<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Units extends Model
{
    protected $table = 'units';

     protected $fillable = ['id', 'module_id', 'module_type', 'listing_ids', 'title', 'price', 'bedroom', 'size', 'type', 'status'];

     public $timestamps = false;
}
