<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Page_blocks extends Model{
	protected $table = 'page_blocks';
	protected $fillable = ['page_id','layout_position','title','description','imageurl','more_link','whats_app','btn_appointment','tags','blog_id','status'];
	public $timestamps = false;
}
