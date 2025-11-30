<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Applyedjobs extends Model{
    protected $table = 'applyed_jobs';
    protected $fillable = ['first_name','last_name','email','phone','message','resume', 'current_last_employer','current_job_title'
	,'employment_status','term','status', 'apply_date', 'update_date'];
	public $timestamps = false;}