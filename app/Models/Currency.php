<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Currency extends Model{
    protected $table = 'currency';
    protected $fillable = ['id','code','label','simbol'];
    public $timestamps = false;
}

