<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Company extends Model{
	protected $table = 'company';
	protected $fillable = ['cid','company_field','company_name','email', 'referral', 'owner_name', 'mobile'];
	public $timestamps = false;
}