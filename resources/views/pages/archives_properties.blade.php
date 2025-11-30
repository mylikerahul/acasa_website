@extends("app")
@section('head_title', 'Archive Properties | '.getcong('site_name') )
@section('head_url', Request::url())
<?php 
$slug = str_replace(config('app.url'),"",collect(request()->segments())->last()); 
$canon = $slug;
?>
@section('canonical_url', config('app.url').''.$canon)
@section("content")
<style>.gray-btn-bg {background: #dee2e6;border-radius: 33px !important;margin-right: 10px;}</style>
@include("_particles.search")
<div id="loading_overlay" style="background-color: rgba(255, 255, 255, 0.75); position: fixed; left: 0px; top: 0px; right: 0px; bottom: 0px; margin: 0px; padding: 0px; z-index: 15000; display: none;">
    <img id="loading_icon" src="{{ URL::asset('public/site_assets/img/ajax-loader.gif')  }}" alt="Loading..." style="z-index: 15000; margin: 0 0 0 -50px; padding: 0; position: fixed; top: 200px; left: 50%;">
</div>
 <div class="container-xxl pl-0 pr-0 property">
	<div class="container p-0 m-w-100" id="search_data">
		<div class="row mpb-20 pt-40 mpt-43">
			<h1 class="p-0">Archive Properties</h1>
		</div>
		<div class="row pb-24 mpl-0 mpr-0 mpb-10" id="load_more_data">
			<?php 
				$i = 1;
				$pc = 0;
				if (!$properties->isEmpty()) {
					$pc = count($properties);
					$comp_item = session_property();
				?>
				@foreach($properties as $it => $property)
					@php
						$position = ($i - 1) % 3;
						if ($position === 0) {
							$pclass = 'pl-0 pr-12 m-pl-0 m-pr-0';
						} elseif ($position === 1) {
							$pclass = 'pl-12 pr-12 m-pl-0 m-pr-0';
						} else {
							$pclass = 'pl-12 pr-0 m-pl-0 m-pr-0';
						}
					@endphp
					<div class="col-xl-4 col-md-4 col-xxl-4 col-sm-12 col-xs-12 pb-36 mpr-0 m-pl-0 mpl-0 {{ $pclass }}">
						<?php echo property_item($property); ?>	
					</div>
					<?php $i++; ?>
				@endforeach
			<?php 
				} else {
					echo '<p class="text-center">No Record Found...</p>';
				} 
			?>
		</div>
		<!--<center class="">
			<input type="hidden" id="count_property" value="0" />
			<input type="hidden" id="counter" value="0" />
			<button onclick="load_more_property()" class="btn btn-primary" id="sale_button1" style="width:250px; border: 2px solid black;">Show More Properties</a>
		</center> -->
		<!-- begin:pagination -->
            @include('_particles.pagination', ['paginator' => $properties])             
		<!-- end:pagination -->
		<div class="section6-0">
			<div class="container-xxl pl-0 pr-0">
			<div class="row">
				<div class="col-sm-5 col-xs-12 p-0 m-0">
					<img src="{{url('/public/assets/Rectangle.png')}}" class="card-img-top rad-0" alt="...">
				</div>
				<div class="col-sm-7 col-xs-12 advice_p">
					<h3 style="font-size:40px;">Want advice from experts?</h3>
					<p>Operating from Dubai, one of the world’s most dynamic cities for real estate, we have the expertise and contacts to source those properties.</p>
					<a href="{{url('/contact-us')}}" class="btn btn-outline rad-0" style="background-color:#000; border: 2px solid #000;">Talk to expert</a>
				</div>
			</div>
			</div>
		</div>
	</div>
</div>
@endsection
@push('scripts')
<?php /*
<script>
    function load_more_blogs(fc){
        var get_from = $('#count_blogs').val();
        if(get_from == ''){get_from = fc;}
        var get_to = (parseInt(get_from) + 3);
        $.ajax({
            type:'POST',
            url:'{{ url('/')}}/load_more_blogs',
            data:{
               "get_from" : get_from,
               "_token": "{!! csrf_token() !!}"
               },
            beforeSend: function(){
                $("#loading_overlay").css("display", "block");
            },
            success:function(res) {
              $('#load_more_blogs').append(res);
              //alert(get_to);
              $('#count_blogs').val(get_to);
              $("#loading_overlay").css("display", "none");
            }
        });
    }  
	
    function load_more_property(){
        var get_from = $('#count_property').val();
        get_from = parseInt(get_from);
        var get_to = (get_from + 12);
        var counter = $('#counter').val();
        if(counter == 0){
            $.ajax({
                type:'POST',
                url:'{{ url('/')}}/load_more_property',
                data:{
                   "get_from" : get_to,
                   "filter" : '<?php echo (!empty($filter))? json_encode($filter) : ''; ?>',
                    "filter_like" : '<?php echo (!empty($filter_like))? json_encode($filter_like) : ''; ?>',
                    "join_filter" : '<?php echo (!empty($join_filter))? json_encode($join_filter) : ''; ?>',
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                    $('#counter').val(1);
                    $("#loading_overlay").css("display", "block");
                },
                success:function(res) {
                    $('#counter').val(0);
                  $('#load_more_data').append(res);
                  $('#count_property').val(get_to);
                  $("#loading_overlay").css("display", "none");
                }
            });
        }
    }

</script>
	*/ ?>
@endpush


