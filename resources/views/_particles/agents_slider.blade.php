
<div class="container p-0">
    <div class="row pt-20">
        <div class="col-12 justify-content-between align-items-center">
            <p class="pf fs-48 fw-400 pb-16 c-black mb-0 pull-left">Off Plan Consultants</p>
            <div class="pull-right top_arrow relative">
                <!-- Left Arrow -->
                <button type="button" class="carousel-control-prev custom-prev border-0 bg-transparent p-1">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 18L9 12L15 6" stroke="#141414" stroke-width="1.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
                <!-- Right Arrow -->
                <button type="button" class="carousel-control-next custom-next border-0 bg-transparent p-1">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 18L15 12L9 6" stroke="#141414" stroke-width="1.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div class="position-relative mt-4">
        <div class="owl-carousel developers-carousel">
            @foreach($users as $agent)
                <div class="item text-center">
					<a href="{{ url('/user/'.$agent->email) }}" class="link d-block text-decoration-none">
						<img class="agent-img"
							 src="{{ $agent->image_icon ? URL::asset('public/upload/members/'.$agent->image_icon.'-b.jpg') : URL::asset('public/site_assets/img/agent_default.webp') }}"
							 alt="{{ $agent->full_name }}" />
						<div class="pt-3 text-left">
							<h6 class="fs-14 text-dark">{{ $agent->full_name }}</h6>
							<p class="fs-14">{{ $agent->salutation }}</p>
						</div>
					</a>
				</div>
            @endforeach
        </div>
    </div>
</div>
