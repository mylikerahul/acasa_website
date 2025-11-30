<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Agent extends Model{
    protected $table = 'agents';
    protected $fillable = ['cuid','name','nationality','orn','brn','mobile','designation','languages','aos','company','email', 'status'];	
	
    public function scopeSearchByKeyword($query, $keyword){
			 
        if($keyword!=''){
            $query->where(function ($query) use ($keyword) {
            $query->orWhere("name", 'like', '%' .$keyword. '%')
                  ->orWhere("brn", 'like', '%' .$keyword. '%')                      
                  ->orWhere("aos", 'like', '%' .$keyword. '%')                      
                  ->orWhere("email", 'like', '%' .$keyword. '%')                      
                  ->orWhere("mobile", 'like', '%' .$keyword. '%')                      
                  ->orWhere("orn", 'like', '%' .$keyword. '%') ;
            });
        }
    return $query;
}	
}