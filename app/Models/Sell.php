<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Sell extends Model{
    protected $table = 'sell';
    protected $fillable = ['id','first_name','last_name','email', 'address', 'city', 'post_code', 'idea_price', 'first_about', 'stubscribe', 'status'];
	public $timestamps = false;
}