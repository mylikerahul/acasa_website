<?php



namespace App\Models;



use Illuminate\Database\Eloquent\Model;



class PropertiesInternational extends Model

{

    protected $table = 'properties_international';



    //protected $fillable = ['user_id','property_name','property_type','property_purpose','sale_price','rent_price','address','map_latitude','map_longitude','bathrooms','bedrooms','area','description','featured_image'];
    protected $fillable = ['user_id','developer_id','featured_property','property_name','property_slug','property_purpose','property_type','description','bathrooms','bedrooms','commercial_amenities','private_amenities','pets_allowed','pool','area','aminities','video_link','view','available_from','available_to','featured_image','floor_plan','status'];

 

	public function scopeSearchByKeyword($query, $keyword,$purpose,$type, $added_by)

    { 

			 

            if($keyword!='' and $purpose!='' and $type!='' and $added_by!='')

            {

                $query->where(function ($query) use ($keyword,$purpose,$type,$added_by) {

                $query->where("status", "1")

                    ->where("property_purpose", "$purpose")

                    ->where("property_type", "$type")
                    ->where("user_id", "$added_by")

                    ->orWhere("address", 'like', '%' .$keyword. '%')

                    ->orWhere("property_name", 'like', '%' .$keyword. '%');                      

                });

            }

            elseif ($purpose!='' and $type!='' and $added_by!='') 

            {

                        $query->where(function ($query) use ($keyword,$purpose,$type,$added_by) {

                        $query->where("status", "1")

                            ->where("property_purpose", "$purpose")

                            ->where("property_type", "$type")                      
                            ->where("user_id", "$added_by");                      

                        });

            }

            elseif ($purpose!='' and $added_by !='') 

            {

                        $query->where(function ($query) use ($keyword,$purpose,$type,$added_by) {

                        $query->where("status", "1")->where("property_purpose", "$purpose");                      
                        $query->where("status", "1")->where("user_id", "$added_by");                      

                        });

            }

            elseif ($type!='' and $added_by!='') 

            {

                        $query->where(function ($query) use ($keyword,$purpose,$type,$added_by) {

                        $query->where("status", "1")->where("property_type", "$type");                      
                        $query->where("status", "1")->where("user_id", "$added_by");                      

                        });

            }
            elseif($added_by!='')
            {
                $query->where(function ($query) use ($keyword,$purpose,$type,$added_by) {

                        $query->where("status", "1")->where("user_id", "$added_by");                      

                        });
            }

            else

            {

                $query->where(function ($query) use ($keyword,$purpose,$type) {

                $query->where("status", "1")

                    ->where("address", 'like', '%' .$keyword. '%')

                    ->orWhere("property_name", 'like', '%' .$keyword. '%');                      

                });

            }

 

        return $query;

    }		 

    

}

