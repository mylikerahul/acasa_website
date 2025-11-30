<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Models\Webcontrol;
use App\Models\City;
use App\Models\Media;
use App\Models\Community;
use App\Models\SubCommunity;
use App\Models\Properties;
use App\Models\Projects;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Crypt; 

class MediaController extends Controller{
	public function index(){
		//echo "hello";
		//return view('pages.property_by_city'); 
	}
	public function update_media(Request $request){
	    $res = array();
	    $data =  \Input::except(array('_token'));
	    $inputs = $request->all();
	    
	    $m_ids = array();
	    if(!empty($inputs['media_ids'])){
	    foreach($inputs['media_ids'] as $media_id){
	        $m_ids[] = Crypt::decryptString($media_id);
	    }
	    $mid = implode(",",$m_ids);
        if($inputs['module_type'] == 'project'){
            $prop = Projects::findOrFail(Crypt::decryptString($inputs['product_id']));
        }else{
            $prop = Properties::findOrFail(Crypt::decryptString($inputs['product_id']));    
        }
	    
	    if($inputs['data_for'] == 'property_floor_plan'){
	        $prop->floor_media_ids = $mid;
	    }else if($inputs['data_for'] == 'property_gallery'){
	        $prop->gallery_media_ids = $mid;
	    }
	    
        if($prop->save()){
            $res['status'] = 1;
	        $res['msg'] = 'Updated Successfully.';
        }else{
            $res['status'] = 0;
	        $res['msg'] = 'Something went wrong.';
        }
	    }else{
	        $res['status'] = 0;
	        $res['msg'] = 'Something went wrong.';
	    }
        echo json_encode($res);
	}
	public function update_floor_plan(Request $request){
	    $res = array();
	    $data =  \Input::except(array('_token'));
	    $inputs = $request->all();
	    
	    $m_ids = array();
	    if(!empty($inputs['media_ids'])){
	    foreach($inputs['media_ids'] as $media_id){
	        $m_ids[] = Crypt::decryptString($media_id);
	    }
	    $mid = implode(",",$m_ids);
        if($inputs['module_type'] == 'floor_plan'){
            if(!empty($inputs['product_type'])){
                if($inputs['product_type'] == 'project'){
                    $prop = Projects::findOrFail(Crypt::decryptString($inputs['product_id'])); 
                }
                if($inputs['product_type'] == 'property'){
                    $prop = Properties::findOrFail(Crypt::decryptString($inputs['product_id'])); 
                }
            }
        }else{
            $prop = Properties::findOrFail(Crypt::decryptString($inputs['product_id']));    
        }
	    
	    if($inputs['data_for'] == 'property_floor_plan'){
	        if(!empty($mid)){
	        $prop->floor_media_ids = $mid;
	        }
	    }else if($inputs['data_for'] == 'property_gallery'){
	        if(!empty($mid)){
	        $prop->gallery_media_ids = $mid;
	        }
	    }
	    
        if($prop->save()){
            $res['status'] = 1;
	        $res['msg'] = 'Updated Successfully.';
        }else{
            $res['status'] = 0;
	        $res['msg'] = 'Something went wrong.';
        }
	    }else{
	        $res['status'] = 0;
	        $res['msg'] = 'Something went wrong.';
	    }
        echo json_encode($res);
	}
	public function upload_media(Request $request){
	    $res = array();
	    $html = '';
	    $data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		if(!empty($inputs['data_id'])){           
            $media = Media::findOrFail(Crypt::decryptString($inputs['data_id']));
            $media_image = $media->path;
        }else{
            $media = new Media;
            $media_image = $request->file('media_image');
        }
        
		if(!empty($media_image)){
            if(!empty($request->file('media_image'))){
                ini_set('memory_limit', '-1');
                $tmpFilePath = public_path().'/upload/media/';
                
                if(file_exists(public_path() .'/upload/media/'.$media->path)){
                    \File::delete(public_path() .'/upload/media/'.$media->path);
                }
                
                $files = $request->file('media_image');
                if(!empty($files)){
                    $all_data= array();
                    foreach($files as $file){
                        $hardPath =  str_slug($inputs['project_name_for_media']).'-'.rand(0,99);
                        $img = Image::make($file);
                        $img->fit(820, 455)->save($tmpFilePath.$hardPath.'.webp');
                        array_push($all_data, array(
                        'path' => $hardPath.'.webp',
                        'module_id' => Crypt::decryptString($inputs['module_id']),
            		    'module_type' => (!empty($inputs['module_type']))? $inputs['module_type'] : '',
            		    'title' => (!empty($inputs['title']))? $inputs['title'] : '',
            		    'sub_title' => (!empty($inputs['sub_title']))? $inputs['sub_title'] : '',
            		    'description' => (!empty($inputs['description']))? $inputs['description'] : ''));
                    }
                    $media->insert($all_data);
                //die();
                }else{
                    $hardPath =  str_slug($inputs['project_name_for_media']).'-'.rand(0,99);
                    $img = Image::make($media_image);
                    $img->fit(1170, 650)->save($tmpFilePath.$hardPath.'.webp');
                    $media->path = $hardPath.'.webp';
                    
                    $media->module_id = Crypt::decryptString($inputs['module_id']);
        		    $media->module_type = (!empty($inputs['module_type']))? $inputs['module_type'] : '';
        		    $media->title = (!empty($inputs['title']))? $inputs['title'] : '';
        		    $media->sub_title = (!empty($inputs['sub_title']))? $inputs['sub_title'] : '';
        		    $media->description = (!empty($inputs['description']))? $inputs['description'] : '';
        		    $media->save();
                }
		    
	            $res['status'] = 1;
	            $res['msg'] = 'Saved Successfully.';
	            foreach(Media::where(['status'=>1, 'module_type'=>$inputs['module_type'], 'module_id'=>Crypt::decryptString($inputs['module_id'])])->where('module_type', '!=' , 'floor_plan')->orderBy('id', 'DESC')->get() as $item){
	                $i_title = (!empty($item->title))? $item->title : '';
	                $i_stitle = (!empty($item->sub_title))? $item->sub_title : '';
	                $i_desc =(!empty($item->description))? $item->description : '';
	                $i_path = (!empty($item->path))? url('/').'/public/upload/media/'.$item->path : '';
	                $html .= '<a data-d="'. $item->id .'" data-module_id="'. Crypt::encryptString($item->module_id) .'" data-module_type="'. $item->module_type .'" data-id="'. Crypt::encryptString($item->id) .'" data-title="'. $i_title .'" data-sub_title="'. $i_stitle .'" data-description="'. $i_desc .'" data-path="'. $i_path .'" class="media_item"><img src="'. $i_path .'" class="img-thumbnail media_img" /></a>';
	            }
	            $res['updated_media'] = $html;
		    }else{
		    
		        $res['status'] = 0;
	            $res['msg'] = 'please choose file.';
	            $res['updated_media'] = $html;
		    }
		}else{
		    $res['status'] = 0;
	        $res['msg'] = 'please choose file.';
	        $res['updated_media'] = $html;
		}
		
		echo json_encode($res);
	}
	public function upload_floor_plan(Request $request){
	    $res = array();
	    $html = '';
	    $data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		if(!empty($inputs['data_id'])){    
            $media = Media::findOrFail(Crypt::decryptString($inputs['data_id']));
            $media_image = $media->path;
        }else{
            $media = new Media;
            $media_image = $request->file('media_image');
        }
		if(!empty($media_image)){
            if(!empty($request->file('media_image'))){
                ini_set('memory_limit', '-1');
                $tmpFilePath = public_path().'/upload/media/';
                if(file_exists($tmpFilePath.'/'.$media->path)){
                    \File::delete($tmpFilePath.'/'.$media->path);
                }
                $files = $request->file('media_image');
                if(!empty($files)){
                    $all_data= array();
                    foreach($files as $file){
                        $hardPath =  str_slug($inputs['title']).'-'.rand(0,99);
                        $img = Image::make($file);
                        $img->fit(820, 455)->save($tmpFilePath.$hardPath.'.webp');
                        array_push($all_data, array(
                        'path' => $hardPath.'.webp',
                        'module_id' => Crypt::decryptString($inputs['module_id']),
            		    'module_type' => 'floor_plan',
            		    'title' => (!empty($inputs['title']))? $inputs['title'] : '',
            		    'sub_title' => (!empty($inputs['sub_title']))? $inputs['sub_title'] : '',
            		    'description' => (!empty($inputs['description']))? $inputs['description'] : ''));
                    }
                    $media->insert($all_data);
                }else{
                    $hardPath =  str_slug($inputs['title']).'_'.$inputs['module_id'].'-'.rand(0,99);
                    $img = Image::make($media_image);
                    $img->fit(1170, 650)->save($tmpFilePath.$hardPath.'.webp');
                    $media->path = $hardPath.'.webp';
                    
                    $media->module_id = Crypt::decryptString($inputs['module_id']);
        		    $media->module_type = 'floor_plan';
        		    $media->title = (!empty($inputs['title']))? $inputs['title'] : '';
        		    $media->sub_title = (!empty($inputs['sub_title']))? $inputs['sub_title'] : '';
        		    $media->description = (!empty($inputs['description']))? $inputs['description'] : '';
        		    $media->save();
                }
		    
				$res['status'] = 1;
				$res['msg'] = 'Saved Successfully.';
				foreach(Media::where(['status'=>1, 'module_id'=>Crypt::decryptString($inputs['module_id']), 'module_type' => 'floor_plan'])->orderBy('id', 'DESC')->get() as $item){
					$i_title = (!empty($item->title))? $item->title : '';
					$i_stitle = (!empty($item->sub_title))? $item->sub_title : '';
					$i_desc =(!empty($item->description))? $item->description : '';
					$i_path = (!empty($item->path))? url('/').'/public/upload/media/'.$item->path : '';
					$html .= '<a data-d="'. $item->id .'" data-module_id="'. Crypt::encryptString($item->module_id) .'" data-module_type="'. $item->module_type .'" data-id="'. Crypt::encryptString($item->id) .'" data-title="'. $i_title .'" data-sub_title="'. $i_stitle .'" data-description="'. $i_desc .'" data-path="'. $i_path .'" class="floor_item"><img src="'. $i_path .'" class="img-thumbnail media_img" /></a>';
				}
				$res['updated_media'] = $html;
			}else{
				$res['status'] = 0;
				$res['msg'] = 'please choose file.';
				$res['updated_media'] = $html;
			}
		}else{
		    $res['status'] = 0;
	        $res['msg'] = 'please choose file.';
	        $res['updated_media'] = $html;
		}
		
		echo json_encode($res);
	}
	public function delete_media(Request $request){
	    $res = array();
	    $html = '';
	    $data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		if(!empty($inputs['data_id'])){
		    $decrypted_id = Crypt::decryptString($inputs['data_id']);
            $media = Media::findOrFail($decrypted_id);
            $media_image = $media->path;
        }
        if(file_exists(public_path() .'/upload/media/'.$media->path)){
            \File::delete(public_path() .'/upload/media/'.$media->path);
        }
        if($media->delete()){
            $res['status'] = 1;
            $res['msg'] = 'Deleted Successfully.';
            foreach(Media::where(['status'=>1, 'module_type'=>$inputs['module_type'], 'module_id'=>Crypt::decryptString($inputs['module_id'])])->where('module_type', '!=' , 'floor_plan')->orderBy('id', 'DESC')->get() as $item){
                $i_title = (!empty($item->title))? $item->title : '';
                $i_stitle = (!empty($item->sub_title))? $item->sub_title : '';
                $i_desc =(!empty($item->description))? $item->description : '';
                $i_path = (!empty($item->path))? url('/').'/public/upload/media/'.$item->path : '';
                $html .= '<a data-d="'. $item->id .'" data-module_id="'. Crypt::encryptString($item->module_id) .'" data-module_type="'. $item->module_type .'" data-id="'. Crypt::encryptString($item->id) .'" data-title="'. $i_title .'" data-sub_title="'. $i_stitle .'" data-description="'. $i_desc .'" data-path="'. $i_path .'" class="media_item"><img src="'. $i_path .'" class="img-thumbnail media_img" /></a>';
            }
            $res['updated_media'] = $html;
        }else{
            $res['status'] = 0;
            $res['msg'] = 'Something went wrong.';
            $res['updated_media'] = $html;
        }
		
		echo json_encode($res);
	}
	public function delete_floor_plan(Request $request){
	    $res = array();
	    $html = '';
	    $data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		if(!empty($inputs['data_id'])){
		    $decrypted_id = Crypt::decryptString($inputs['data_id']);
            $media = Media::findOrFail($decrypted_id);
            $media_image = $media->path;
        }
        if(file_exists(public_path() .'/upload/media/'.$media->path)){
            \File::delete(public_path() .'/upload/media/'.$media->path);
        }
        if($media->delete()){
            $res['status'] = 1;
            $res['msg'] = 'Deleted Successfully.';
            foreach(Media::where(['status'=>1, 'module_id'=>Crypt::decryptString($inputs['module_id']), 'module_type'=>'floor_plan'])->orderBy('id', 'DESC')->get() as $item){
                $i_title = (!empty($item->title))? $item->title : '';
                $i_stitle = (!empty($item->sub_title))? $item->sub_title : '';
                $i_desc =(!empty($item->description))? $item->description : '';
                $i_path = (!empty($item->path))? url('/').'/public/upload/media/'.$item->path : '';
                $html .= '<a data-d="'. $item->id .'" data-module_id="'. Crypt::encryptString($item->module_id) .'" data-module_type="'. $item->module_type .'" data-id="'. Crypt::encryptString($item->id) .'" data-title="'. $i_title .'" data-sub_title="'. $i_stitle .'" data-description="'. $i_desc .'" data-path="'. $i_path .'" class="floor_item"><img src="'. $i_path .'" class="img-thumbnail media_img" /></a>';
            }
            $res['updated_media'] = $html;
        }else{
            $res['status'] = 0;
            $res['msg'] = 'Something went wrong.';
            $res['updated_media'] = $html;
        }
		
		echo json_encode($res);
	}
	public function delete_media_item(Request $request){
	    $res = array();
	    $html = '';
	    $data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		
		if(!empty($inputs['pid'])){
            $media = Media::findOrFail($inputs['pid']);
            $media_image = $media->path;
        }
        if(file_exists(public_path() .'/upload/media/'.$media->path)){
            \File::delete(public_path() .'/upload/media/'.$media->path);
        }
        if($media->delete()){
            $res['item_status'] = 1;
            $res['msg'] = 'Deleted Successfully.';
        }else{
            $res['item_status'] = 0;
            $res['msg'] = 'Something went wrong.';
        }
		echo json_encode($res);
	}
	public function featured_media_item(Request $request){
	    $data =  \Input::except(array('_token')) ;
	    $inputs = $request->all();
		$ptype = (!empty($inputs['ptype'] =='project'))? 'project' : 'property';
		if(!empty($inputs['mid'])){
            Media::where(['module_id'=> $inputs['mid'], 'module_type'=> $ptype])->update(['featured'=>NULL]);
        }
        if(!empty($inputs['pid'])){
            Media::where(['id'=> $inputs['pid'], 'module_type'=> $ptype])->update(['featured'=>1]);
        }
        echo 1;
	}
	public function media_reorder(Request $request){
	    $data =  \Input::except(array('_token'));
	    $inputs = $request->all();
	    if(!empty($inputs['ids'])){
	        $i = 1;
    	    foreach($inputs['ids'] as $id){
    	        $media = Media::findOrFail($id);
    	        $media->media_order = $i;
    	        $media->save();
    	        $i++;
    	    }
	    }
	}
}