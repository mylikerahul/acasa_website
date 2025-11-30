@extends("app")

@section('head_title', 'Change Password | '.getcong('site_name') )
@section('head_url', Request::url())

@section("content")
<div class="bg-white w-100">
    <div class="container pl-0 pr-0">
        <div class="row">
            @include("_particles.sidebar_user")
    <div class="col-lg-9 col-md-9 min_form pt-36 pt-70 pb-70 pr-0">
        @if(count($errors) > 0)
            <div class="alert alert-danger">
				<ul class="m-0">
					@foreach ($errors->all() as $error)
						<li style="list-style:none;">{{ $error }}</li>
					@endforeach
				</ul>
			</div>
        @endif
        @if(Session::has('flash_message'))
            <div class="alert alert-success">{{ Session::get('flash_message') }}</div>
        @endif
    <div class="form_min change_password">
      {!! Form::open(array('url' => 'update_password','class'=>'','name'=>'pass_form','id'=>'pass_form','role'=>'form')) !!}
        <div class="row"> 
        <h2 class="text-left pb-36">Change Password</h2>
          <div class="col-lg-8">
            <div class="form-block">
              <label>New Password</label>
              <input class="border" type="password" name="password" required>
            </div>
            <div class="form-block">
              <label>Confirm New Password</label>
              <input class="border" type="password" name="password_confirmation" required>
            </div>
            <div class="pull-right fs-14">
                <button type="submit" class="btn bg-black txt-white button-icon fs-18" style="color: #fff;margin-right: 8px;"><i class="fa fa-check"></i>&nbsp;Save Changes</button>
            </div>
          </div>
        </div><!-- end row -->
      {!! Form::close() !!}
      
    </div>
    
    </div><!-- end col -->
  </div>
  </div>
  
  </div>
    <!-- end:content -->
 
@endsection
