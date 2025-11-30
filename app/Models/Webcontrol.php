<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Webcontrol extends Model
{
    protected $table = 'webcontrol';
    protected $fillable = ['title','slug','heading','imageurl','descriptions','descriptions_other','enable_modules', 'seo_title','seo_keywork','seo_description','status'];
	public $timestamps = false;
}
