<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Target extends Model{
    protected $table = 'target';
    protected $fillable = ['id','user_id','year','key','value','status'];		
}