<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Contactvendors extends Model{
    protected $table = 'contact_vendor';
    protected $fillable = ['cuid','vendor','address','contract_signed_date','expiration_dates','status','contact_person','mobile','email'];
}