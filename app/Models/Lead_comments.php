<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead_comments extends Model
{
    protected $table = 'lead_comments';
     protected $fillable = ['p_id', 'send_by', 'replyed_by', 'send_date', 'replyed_date', 'comment', 'status'];
     public $timestamps = false;
}
