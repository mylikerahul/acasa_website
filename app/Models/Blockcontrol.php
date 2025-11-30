<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blockcontrol extends Model
{
    protected $table = 'blocks';
    protected $fillable = ['title','slug','heading','imageurl','descriptions','url','order'];
	public $timestamps = false;
}
