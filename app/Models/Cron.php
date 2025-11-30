<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Cron extends Model{
    protected $table = 'cron';
    protected $fillable = ['id','inputs','method_for', 'status'];	
	public $timestamps = false;}