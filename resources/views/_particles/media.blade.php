<style>
.media .modal-dialog {width: 98%;height: 88%;padding: 0;margin: 30px 20px auto;}
.media .modal-content {height: 100%;border-radius: 0;}
.media .modal-footer {padding: 10px 15px;text-align: right;border-top: 1px solid #e5e5e5;position: fixed;width: 100%;}
.media_img{min-width: 125px;min-height: 125px;float: left;max-height: 125px;max-width: 125px;margin: 4px;padding: 0;border-radius: 0;}
.color_black{color: #00000087 !important;background: no-repeat !important;border: 1px solid #ccc !important;}
.media_item{cursor: pointer;position: relative;float: inherit;}
.media_item:hover .img-thumbnail{border:2px solid #337ab7;}
.selected img{border:2px solid #337ab7;}
.media_action{position: absolute;display: block;right: 8px;top: 4px;}
.red{color:red;}
.green{color:green;}
</style>
<div class="media">
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h4 class="modal-title text-left" id="myModalLabel">Upload Images</h4>
      </div>
      <div class="modal-body" style=";height: 450px;">
          <div class="col-sm-9" style="padding:0;height: 420px;overflow:auto;" id="media_data">
            @foreach(\App\Models\Media::where('status',1)->orderBy('id', 'DESC')->get() as $item)
                <a data-d="{{ $item->id }}" data-module_id="{{ Crypt::encryptString($item->module_id) }}" data-module_type="{{$item->module_type}}" data-id="{{ Crypt::encryptString($item->id) }}" data-title="{{(!empty($item->title))? $item->title : ''}}" data-sub_title="{{(!empty($item->sub_title))? $item->sub_title : ''}}" data-description="{{(!empty($item->description))? $item->description : ''}}" data-path="{{(!empty($item->path))? url('/').'/public/upload/media/'.$item->path : ''}}" class="media_item">
                      <img src="{{ url('/')}}/public/upload/media/{{$item->path}}" class="img-thumbnail media_img" />
                      
                </a>
            @endforeach
          </div>
          <div class="col-sm-3" style="height: 420px;color: #333;overflow: auto;">
              <div id="err"></div>
              <div class="form-group">
                        <div class="media">
                            <div class="media-body media-middle">
                                <input type="file" name="media_image[]" id="imgInp" class="filestyle" multiple>
                                <br />
                                <img class="img-responsive" id="blah" src="{{ url('/')}}/public/upload/no-image.png" alt="your image" />
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <a class="media_delete pull-right" id="media_item_delete" href="javascript:void(0)" style="display:none;"><span style="color:red; font-size:12px;"><i class="fa fa-trash" aria-hidden="true"></i>
 Delete</span></a>
                </div>
                <div class="field-row"> 
					    <div class="field-row">
    					  <input type="text" class="color_black" placeholder="Title" name="title" id="media_title" value="" /> 
    				   </div>
				</div>
				<div class="field-row"> 
					    <div class="field-row">
    					  <input type="text" class="color_black" placeholder="Sub Title" name="sub_title" id="media_sub_title" value="" /> 
    				   </div>
				</div>
				<div class="field-row"> 
					    <div class="field-row">
    					  <textarea class="color_black" placeholder="Description" name="description" id="media_description"></textarea> 
    				   </div>
				</div>
				<button type="submit" id="save_media_image" class="btn btn-primary btn-blue pull-right">Save Image</button>
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" id="set_media_image" style="display:none" class="btn btn-primary btn-blue">Set Image</button>
      </div>
    </div>
  </div>
</div>
</div>