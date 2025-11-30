@extends("admin.admin_app")
@section("content")
<link rel="stylesheet" href="{{ URL::asset('public/admin_assets/css/new-scope.css') }}">
<div id="main">
    @if(has_permission('control_read'))
    <ul class="list list-inline quick_links">
        <li><span><em>Quick Links - </em></span></li>
        <li class="{{classActivePath('transaction')}}"><a href="{{ URL::to('admin/website') }}"><i class="fa fa-users"></i>Website Control</a></li>
        <li class="{{classActivePath('blocks')}}"><a href="{{ URL::to('admin/blocks') }}"><i class="fa fa-sliders"></i>Website Blocks</a></li>
        <li class="{{classActivePath('slider')}}"><a href="{{ URL::to('admin/slider') }}"><i class="fa fa-sliders"></i>Home Slider</a></li>
        <li class="{{classActivePath('menulist')}}"><a href="{{ URL::to('admin/menulist') }}">Menu</a></li>
    </ul>
    @endif
	<div class="page-header">
		@if(has_permission('control_create'))
		<div class="pull-right">
			<a href="{{URL::to('admin/pages/addpage')}}" class="btn btn-primary">Add Page <i class="fa fa-plus"></i></a>
		</div>
		@endif
		<h2>Pages</h2>
	</div>
	@if(Session::has('flash_message'))
				    <div class="alert alert-success">
				    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
<span aria-hidden="true">&times;</span></button>
				        {{ Session::get('flash_message') }}
				    </div>
	@endif
     
<div class="panel panel-default panel-shadow">
    <div class="panel-body">
        @if(has_permission('control_read')) 
        <table id="data-table" class="table table-striped table-hover dt-responsive" cellspacing="0" width="100%">
            <thead>
	            <tr>
	                <th>S.N.</th>
	                <th>ID</th>
	                <th>Image</th>
	                <th>Title</th>
	                <th>Page URL</th> 
	                <th class="text-center">Action</th>
	            </tr>
            </thead>

            <tbody>
            @foreach($website as $i => $pages)
         	   <tr>
         	       <td>{{$i}}</td>
         	       <td><a href="{{ url('admin/pages/addpage/'.Crypt::encryptString($pages->id)) }}">{{$pages->id}}</a></td>
            	<td> 
                	@if($pages->imageurl)
                        <img src="{{ URL::asset('public/upload/website/'.$pages->imageurl.'.jpg') }}" width="80" alt="">
    				@endif
				</td>
                <td>{{ $pages->title }}</td>
                <td>{{ $pages->slug }}</td>
                
                <td class="text-center">
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <a href="{{ url($pages->slug) }}" class="btn blue-color go_btn no_border color_while"><i class="fa fa-eye" title="View"></i></a>
                        <button type="button" onclick="change_status('<?= $pages->id ?>','0','page')" class="btn {{($pages->status == 0) ? 'color-red': 'btn-black'}} go_btn no_border color_while">CRM</button>
                        <button type="button" onclick="change_status('<?= $pages->id ?>','1','page')" class="btn {{($pages->status == 1) ? 'color-green': 'btn-black'}} go_btn no_border color_while">WEB</button>
						@if(has_permission('control_delete'))
							<a class="btn color-red go_btn no_border color_while del_confirm" href="{{ url('admin/pages/delete/'.Crypt::encryptString($pages->id)) }}"><i class="md md-delete"></i> Delete</a>
						@endif
					</div> 
                
            </td>
                
            </tr>
           @endforeach

             
            </tbody>

       
        @else
        
            <tr>
                <td align="center">
                   <em>Permission denide</em>
               </td>
            </tr>
            
       
        @endif

        <tfoot>
            <tr>
                <td colspan="3"> No. of  properties : {{$allpages}}</td>
                <td colspan="8" class="text-right">
                    @include('admin.pagination', ['paginator' => $website])
                     
                </td>
            </tr>
        </tfoot>
        </table>

       

      </div>
</div>
</div>

</div>


<script>
    //change status
    function change_status(pid, status,type){
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/changeStatus',
               data:{
                   "pid" : pid,
                   "status" : status,
                   "type"   : type,
                   "_token": "{!! csrf_token() !!}"
                   },
               beforeSend: function(){
                 //$("#loading_overlay").css("display", "block");
                },
               success:function(res) {
                  //console.log(res);
                  if(res==1){
                      //alert('Successfully Updated');
                  }else{
                      //alert('Failed !!! Please try again');
                  }
                  location.reload();
                 // $("#loading_overlay").css("display", "none");
               }
            });
    }
</script>


@endsection