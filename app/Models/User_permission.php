<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User_permission extends Model
{
    protected $table = 'user_permission';
    protected $fillable = ['user_type','property_create','property_update','property_read','property_delete','project_create','project_update','project_read','project_delete', 'enquiry_create', 'enquiry_update', 'enquiry_read', 'enquiry_delete', 'activity_create', 'activity_update', 'activity_read', 'activity_delete', 'transaction_create', 'transaction_update', 'transaction_read', 'transaction_delete', 'content_create', 'content_update', 'content_read', 'content_delete', 'reporting_create', 'reporting_update', 'reporting_read', 'reporting_delete', 'hr_create', 'hr_update', 'hr_read', 'hr_delete', 'location_create', 'location_update', 'location_read','location_delete', 'user_create', 'user_update', 'user_read', 'user_delete', 'testimonial_create', 'testimonial_update', 'testimonial_read', 'testimonial_delete', 'control_create', 'control_update', 'control_read', 'control_delete'];

}