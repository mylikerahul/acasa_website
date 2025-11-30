@extends("app")
@section('head_title', 'Search Properties | '.getcong('site_name') )
@section('head_url', Request::url())
@section("content")
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> 
<style>
.gray-btn-bg {background: #dee2e6;border-radius: 33px !important;margin-right: 10px;}
.crop{background-size: cover !important;height:240px;}
.exclusive-container {background: none !important;padding: 0;margin: 0;}
.exclusive-container a {text-transform: capitalize !important;background:#fff !important;}
.blog-border{padding:16px 26px 24px 26px;}
.blog-title1{min-height:95px;}
</style>
@include("_particles.search")        
<div class="container-xxl pl-0 pr-0 property pb-70">
	<div class="container p-0" id="search_data">
		<div class="row pt-40 mpt-43">
			<h1 class="p-0">Propeties</h1>
			<p class="p-0">Browse our selection of the best areas to live in Dubai</p>
			@if(!empty($found_propety))
				@if($found_propety == '0property')
					<p class="p-0">We didn't found Property with our search filter.
				<br />
				<b>There are following Project found below as per you your serach keyword -</b>
				</p>
				@endif	
			@endif
		</div>
		<div class="row pb-24 mpb-10" id="load_more_data">
			<?php 
			$i= 1;
			$pc = 0;
			if(!$properties->isEmpty()){
				$pc = count($properties);
				$comp_item = session_property();
			?>
			@foreach($properties as $it => $property)
				<div class="col-xl-4 col-md-4 col-xxl-4 col-sm-12 col-xs-12 pl-0 pb-36 mpr-0">
					<?php echo property_item($property); ?>
				</div>
			<?php $i++; ?>
			@endforeach
			<?php }elseif(!empty($projects)){ ?>
					@foreach($projects as $item)
						<?php echo product_item($item); ?>
					@endforeach
			<?php	
			}else{
				echo '<p class="text-center">No Record Found...</p>';
			}
			?>
		</div>
		<?php if(!$properties->isEmpty()){ ?>
		<center class="">
			<input type="hidden" id="count_property" value="0" />
			<input type="hidden" id="counter" value="0" />
			<button onclick="load_more_property()" class="btn btn-primary" id="sale_button1" style="border: 2px solid black;"><i style="display:none;float: left;line-height: 24px;margin-right: 8px;" class="fa fa-spinner fa-spin loader" style="display:none;"></i> Show More Properties</a>
		</center>
		<?php } ?>
	</div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
	function load_more_property(){
        var get_from = $('#count_property').val();
		
        var keyword = $('#key_id').val();
        var price_from = $('#key_price_from').val();
        var price_to = $('#key_price_to').val();
        var for_prop = $('#key_for_prop').val();
        var key_room = $('#key_room').val();
		
        get_from = parseInt(get_from);
        var get_to = (get_from + 12);
        var counter = $('#counter').val();
        if(counter == 0){
            $.ajax({
                type:'POST',
                url:'{{ url('/')}}/property-search',
                data:{
				   "request_from":'property_search',
                   "get_from" : get_to,
                   "keyword" : keyword,
                   "price_from" : price_from,
                   "price_to" : price_to,
                   "for_prop" : for_prop,
                   "rooms" : key_room,
                   "_token": "{!! csrf_token() !!}"
                   },
                beforeSend: function(){
                    $('#counter').val(1);
					$(".loader").css("display", "block");
                },
                success:function(res) {
					if(res == ''){
						$('#sale_button1').hide();
					}
                  $('#counter').val(0);
                  $('#load_more_data').append(res);
                  $('#count_property').val(get_to);
				  $(".loader").css("display", "none");
                },
			error: function (error) {
				$(".loader").css("display", "none");
				colsole.log(error);
			}
            });
        }
    }
 $(document).ready(function(){
     $( "#keyword" ).select2({
		placeholder: "Enter your locations",
        ajax: {
		  url:'{{ url('/')}}/getlocations',
          type: "post",
          dataType: 'json',
          delay: 250,
          data: function (params) {
            return {
               _token: "{!! csrf_token() !!}",
               search: params.term // search term
            };
          },
          processResults: function (response) {
            return {
              results: response
            };
          },
          cache: true
        }

     });
   });
	</script>
@endpush