<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Chat extends Model{
    protected $table = 'chat_history';
    protected $fillable = ['id','ip','name','email', 'phone','resume', 'history','action', 'status'];	
	public $timestamps = false;}