<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Contact_documents extends Model{
    protected $table = 'contact_documents';
    protected $fillable = ['contact_id','project_id','doc_type','id_number','expiry_date','attachment'];	
	public $timestamps = false;
}