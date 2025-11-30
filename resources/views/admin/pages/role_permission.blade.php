@extends("admin.admin_app")
@section("content")
<style>
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 18px;
}

.switch input { 
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
height: 10px;
width: 10px;
left: 10px;
bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color:#18191A;
}

input:focus + .slider {
  box-shadow: 0 0 1px #18191A;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
}
.seprator{height: 13px;padding: 8px 3px;display: inline-grid;}
</style>
<div id="main">
	<div class="page-header">
		<h2> User Permission</h2>
	</div>
	@if (count($errors) > 0)
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
	@if(Session::has('flash_message'))
        <div class="alert alert-success">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span></button>{{ Session::get('flash_message') }}
        </div>
	@endif
    <div role="tabpanel">
    <!-- Tab panes -->
    <div class="tab-content tab-content-default">
    <table class="table table-bordered">
        <thead>
      <tr>
        <th class="text-center">Module</th>
        <th class="text-center">Admin <br />Create | Update | Delete | View </th>
        <th class="text-center">Admin + SEO <br />Create | Update | Delete | View </th>
        <th class="text-center">Agent <br />Create | Update | Delete | View </th>
        <th class="text-center">Developer <br />Create | Update | Delete | View </th>
      </tr>
    </thead>
        <tbody>
        <?php
        $modules = array(
            'property'=>'properties', 'project'=>'projects', 'enquiry'=>'enquiries',
            'activity'=>'activities','transaction'=>'transactions','content'=>'contents',
            'reporting'=>'reporting', 'hr'=>'hr','location'=>'location', 'user'=>'users',
            'testimonial'=>'testimonials', 'control'=>'control');
        foreach($modules as $k =>$v){
         ?>
         <tr>
            <td class="wc text-center">{{$v}}</td>
            <td class="text-center">
                <?php 
                $a_c = get_rule_status('admin_user', $k.'_create');
                $a_u = get_rule_status('admin_user', $k.'_update');
                $a_d = get_rule_status('admin_user', $k.'_delete');
                $a_r = get_rule_status('admin_user', $k.'_read');
                ?>
            <label class="switch">
              <input type="checkbox" name="admin_{{$k}}_create" onchange="update_rule_col('admin_user', '{{$k}}_create', {{$a_c}});" value="{{$a_c}}" @if($a_c == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label><span class="seprator"></span> 
            <label class="switch">
              <input type="checkbox" name="admin_{{$k}}_update" onchange="update_rule_col('admin_user', '{{$k}}_update', {{$a_u}});" value="{{$a_u}}" @if($a_u == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label><span class="seprator"></span> 
            <label class="switch">
              <input type="checkbox" name="admin_{{$k}}_delete" onchange="update_rule_col('admin_user', '{{$k}}_delete', {{$a_d}});" value="{{$a_d}}" @if($a_d == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label><span class="seprator"></span> 
            <label class="switch">
              <input type="checkbox" name="admin_{{$k}}_read" onchange="update_rule_col('admin_user', '{{$k}}_read', {{$a_r}});" value="{{$a_r}}" @if($a_r == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label>
        </td>
            <?php 
                $s_c = get_rule_status('admin_seo', $k.'_create');
                $s_u = get_rule_status('admin_seo', $k.'_update');
                $s_d = get_rule_status('admin_seo', $k.'_delete');
                $s_r = get_rule_status('admin_seo', $k.'_read');
            ?>
            <td class="text-center">
            <label class="switch">
              <input type="checkbox" name="seo_{{$k}}_create" onchange="update_rule_col('admin_seo', '{{$k}}_create', {{$a_c}});" value="{{$s_c}}" @if($s_c == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label><span class="seprator"></span> 
            <label class="switch">
              <input type="checkbox" name="seo_{{$k}}_update" onchange="update_rule_col('admin_seo', '{{$k}}_update', {{$a_u}});" value="{{$s_u}}" @if($s_u == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label><span class="seprator"></span> 
            <label class="switch">
              <input type="checkbox" name="seo_{{$k}}_delete" onchange="update_rule_col('admin_seo', '{{$k}}_delete', {{$a_d}});" value="{{$s_d}}" @if($s_d == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label><span class="seprator"></span> 
            <label class="switch">
              <input type="checkbox" name="seo_{{$k}}_read" onchange="update_rule_col('admin_seo', '{{$k}}_read', {{$a_r}});" value="{{$s_r}}" @if($s_r == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label>
        </td>
            <td class="text-center">
            <?php 
                $ag_c = get_rule_status('agents', $k.'_create');
                $ag_u = get_rule_status('agents', $k.'_update');
                $ag_d = get_rule_status('agents', $k.'_delete');
                $ag_r = get_rule_status('agents', $k.'_read');
            ?>
            <label class="switch">
              <input type="checkbox" name="agent_{{$k}}_create" onchange="update_rule_col('agents', '{{$k}}_create', {{$a_c}});" value="{{$ag_c}}" @if($ag_c == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label><span class="seprator"></span> 
            <label class="switch">
              <input type="checkbox" name="age t_{{$k}}_update" onchange="update_rule_col('agents', '{{$k}}_update', {{$a_u}});" value="{{$ag_u}}" @if($ag_u == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label><span class="seprator"></span> 
            <label class="switch">
              <input type="checkbox" name="agent_{{$k}}_delete" onchange="update_rule_col('agents', '{{$k}}_delete', {{$a_d}});" value="{{$ag_d}}" @if($ag_d == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label><span class="seprator"></span> 
            <label class="switch">
              <input type="checkbox" name="agent_{{$k}}_read" onchange="update_rule_col('agents', '{{$k}}_read', {{$a_r}});" value="{{$ag_r}}" @if($ag_r == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label>
        </td>
            <td class="text-center">
            <?php 
                $d_c = get_rule_status('developer', $k.'_create');
                $d_u = get_rule_status('developer', $k.'_update');
                $d_d = get_rule_status('developer', $k.'_delete');
                $d_r = get_rule_status('developer', $k.'_read');
            ?>
            <label class="switch">
              <input type="checkbox" name="developer_{{$k}}_create" onchange="update_rule_col('developer', '{{$k}}_create', {{$a_c}});" value="{{$d_c}}" @if($d_c == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label><span class="seprator"></span> 
            <label class="switch">
              <input type="checkbox" name="developer_{{$k}}_update" onchange="update_rule_col('developer', '{{$k}}_update', {{$a_u}});" value="{{$d_u}}" @if($d_u == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label><span class="seprator"></span> 
            <label class="switch">
              <input type="checkbox" name="developer_{{$k}}_delete" onchange="update_rule_col('developer', '{{$k}}_delete', {{$a_d}});" value="{{$d_d}}" @if($d_d == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label><span class="seprator"></span> 
            <label class="switch">
              <input type="checkbox" name="developer_{{$k}}_read" onchange="update_rule_col('developer', '{{$k}}_read', {{$a_r}});" value="{{$d_r}}" @if($d_r == 1) {{'checked'}} @endif />
              <span class="slider round"></span>
            </label>
        </td>
        </tr>
         <?php
        }
        ?>
      
    </tbody>
    </table>

    </div>
    </div>
</div>
<script>
    function update_rule_col(type, col, val){
        $.ajax({
               type:'POST',
               url:'{{ url('/')}}/admin/role_permission',
               data:{
                   "type" : type,
                   "col" : col,
                   "val" : val,
                   "_token": "{!! csrf_token() !!}"
                   },
               success:function(res) {
                  //alert(res);
               }
            });
    }
</script>
@endsection