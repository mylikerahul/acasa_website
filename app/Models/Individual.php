<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Individual extends Model{
	protected $table = 'individual';
	protected $fillable = ['cid','your_role','your_name','email', 'referral', 'owner_name', 'mobile'];
	public $timestamps = false;
}