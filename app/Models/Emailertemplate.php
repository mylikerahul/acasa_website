<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emailertemplate extends Model
{
    protected $table = 'Emailertemplate';

    protected $fillable = ['property_id','type','emailer_payment_plan','emailer_desc','emailer_amenities'];
}
	
	
