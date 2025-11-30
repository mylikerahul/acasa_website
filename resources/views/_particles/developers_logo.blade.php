<style>
.owl-carousel .item {
    padding: 10px;
}
.dev-img {
    width: 100%;
    max-height: 100px;
    object-fit: contain;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 10px;
    background-color: #fff;
    transition: transform 0.3s ease;
}
.agent-img {
	width: 163px;
	height: 185px;
	object-fit: cover;
	border-radius: 12px;
	background-color: #fff;
	margin: 0 auto;
	display: block;
}
.dev-img:hover {
    transform: scale(1.05);
}

/* Prevent item cut-off */
.owl-carousel {
    padding: 0 0px;
    overflow: visible;
    position: relative;
}
.custom-prev:hover,
.custom-next:hover {
    transform: scale(1.0);
}
.top_arrow .custom-next, .top_arrow .custom-prev{top: 0% !important;padding: 3px !important;}
.top_arrow .custom-prev {left: -60px !important;}
.top_arrow .custom-next {right: -8px !important;}
</style>

<div class="container p-0">
    <div class="row pt-20">
        <div class="col-12 justify-content-between align-items-center">
            <p class="pf fs-48 fw-400 pb-16 c-black mb-0 pull-left">Developers</p>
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
            @foreach($developers as $developer)
                <div class="item text-center">
                    <a href="{{ url('/developers/'.$developer->seo_slug) }}" target="_blank">
                        <img src="{{ URL::asset('public/upload/developers/'.$developer->image.'.webp') }}"
                             alt="{{ $developer->name }}"
                             class="dev-img">
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script defer>
$(document).ready(function(){
    var $carousel = $('.developers-carousel');
    $carousel.owlCarousel({
        loop: true,
        margin: 25,
        nav: false,
        dots: false,
        autoplay: true,
        autoplayTimeout: 3500,
        autoplayHoverPause: true,
		stagePadding: 10,  // Add padding to both sides to avoid clipping
        responsive: {
            0: { items: 2, stagePadding: 10 },
            576: { items: 3, stagePadding: 10 },
            768: { items: 4, stagePadding: 10 },
            992: { items: 5, stagePadding: 10 },
            1200: { items: 6, stagePadding:10 }
        }
    });

    $('.custom-prev').click(function() {
        $carousel.trigger('prev.owl.carousel');
    });

    $('.custom-next').click(function() {
        $carousel.trigger('next.owl.carousel');
    });
});
</script>
@endpush
