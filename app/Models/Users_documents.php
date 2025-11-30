<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Users_documents extends Model{
    protected $table = 'users_documents';
    protected $fillable = ['user_id','project_id','doc_type','id_number','expiry_date','attachment'];	
	public $timestamps = false;
}