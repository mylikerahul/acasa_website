<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Agency extends Model{
    protected $table = 'agency';
    protected $fillable = ['owner_name','office_name','email','phone','orn','status'];	
	public $timestamps = false;
}