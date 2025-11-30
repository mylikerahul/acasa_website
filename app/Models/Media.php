<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Media extends Model{
    protected $table = 'media';
    protected $fillable = ['module_id','module_type','path','title', 'sub_title', 'description', 'status'];
	public $timestamps = false;
}
