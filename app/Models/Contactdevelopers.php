<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contactdevelopers extends Model
{
    protected $table = 'contact-developer';
    protected $fillable = ['developer','address','project_name','contract_signed_date','expiration_dates','status','contact_person','mobile','email'];
}
