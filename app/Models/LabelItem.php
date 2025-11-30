<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabelItem extends Model
{
    protected $table = 'tbl_labels_item';

    protected $fillable = ['label_id','title', 'type','label_id','status'];

 
	
	 public $timestamps = false;
    
}
