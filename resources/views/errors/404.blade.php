@extends("app")
@section('head_title', 'Page not found! | '.getcong('site_name') )
@section('head_url', Request::url())
@section("content")
<style>
p{font-style: normal;color: #666666;margin-bottom:24px;
font-weight: 400;
font-size: 20px;
line-height: 30px;}
</style>
<!--Breadcrumb Section-->
<div class="pt-70 pb-70 container mp-0 404">
    <div class="row">
        <div class="col-12 col-sm-6 col-md-6 col-xl-6 col-xxl-6">
            <div class="fs-16 text-orange" style="font-style: normal;font-weight: 600;line-height: 24px;margin-bottom:12px;">404 error</div>
            <h1 style="font-style: normal;letter-spacing: -0.02em;color: #161616;margin-bottom:12px;font-weight: 600;font-size: 60px;line-height: 72px;">Page Not Found</h1>
            <p style="margin-bottom:48px;">Sorry, the page you are looking for doesn't exist.</p>
            <div class="mp-0">
        	    <div class="btn-group btn-group-m mw-full">
        	        <a class="btn bg-black mw-full" href="{{url('/')}}" >Take Me Home</a>
        	        <a class="btn blank-btn ml-15 mml-0 mw-full mmt-15" onclick="window.history.go(-1); return false;"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 8H1M1 8L8 15M1 8L8 1" stroke="#161616" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg> Go back</a>
                </div>
                <div class="pt-36 text-left">
                    <a class="link fs-16" href="{{url('/properties-for-sale-in-dubai')}}"><strong>Buy <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M1.16699 6.99935H12.8337M12.8337 6.99935L7.00033 1.16602M12.8337 6.99935L7.00033 12.8327" stroke="#161616" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</strong></a>
                    <p class="fs-16">Browse our selection of the best areas to live in Dubai</p>
                    <a class="link fs-16" href="{{url('/sell-your-property-in-dubai')}}"><strong>Sell <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M1.16699 6.99935H12.8337M12.8337 6.99935L7.00033 1.16602M12.8337 6.99935L7.00033 12.8327" stroke="#161616" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</strong></a>
                    <p class="fs-16">Ready to sell Properties with us?</p>
                    <a class="link fs-16" href="{{url('/new-projects-in-dubai')}}"><strong>Porjects <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M1.16699 6.99935H12.8337M12.8337 6.99935L7.00033 1.16602M12.8337 6.99935L7.00033 12.8327" stroke="#161616" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</strong></a>
                    <p class="fs-16">Discover the best projects in the area you live and work in Dubai.</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-md-6 col-xl-6 col-xxl-6 m-hide">
            <div class="pt-70">
            <img src="{{ URL::asset('public/upload/404.png') }}" />
            </div>
        </div>
    </div>
</div>
@endsection
