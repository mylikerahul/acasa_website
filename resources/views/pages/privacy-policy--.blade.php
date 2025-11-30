@extends("app")
@section('head_title', 'Privacy policy' )
@section('head_url', Request::url())
@section('canonical_url', config('app.url').'privacy-policy')
@section("content")
<style>
    .wrapper_about{
        margin-top:80px;
    }
</style>
<div class="wrapper_about">

<section class="container ">
  <h2>Privacy Policy</h2>
  <h1 class="sub-heading">Our privacy policy</h1>
</section>



</div>
@endsection
