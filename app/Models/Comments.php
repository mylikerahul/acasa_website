<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comments extends Model
{
    protected $table = 'comments';
     protected $fillable = ['p_id', 'send_by', 'replyed_by', 'send_date', 'replyed_date', 'comment', 'status'];
     public $timestamps = false;
}
