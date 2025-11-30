<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tags extends Model{
    protected $table = 'tag_list';
    protected $fillable = ['title','slug','status'];
    public $timestamps = false;
}
