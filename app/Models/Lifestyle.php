<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Lifestyle extends Model{
    protected $table = 'lifestyle';
    protected $fillable = ['name','developer_id','publish_date'];
    public function scopeSearchByKeyword($query, $keyword){
			 
        if($keyword!=''){
            $query->where(function ($query) use ($keyword) {
            $query->orWhere("name", 'like', '%' .$keyword. '%')
                  ->orWhere("developer_id", 'like', '%' .$keyword. '%')                      
                  ->orWhere("publish_date", 'like', '%' .$keyword. '%');
            });
        }
    return $query;
}	
}