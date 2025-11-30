<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Tour extends Model{
    protected $table = 'tour';
    protected $fillable = ['id','project_name','refrence','location','property_id','agent_id','first_name','last_name','email','phone','contact_type','time','create_date','status'];
    public $timestamps = false;
}