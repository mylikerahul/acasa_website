@extends("app")
@section('head_title', (!empty($page->seo_title))? $page->seo_title : ''.' | '.getcong('site_name') )
@section('head_url', Request::url())
@section('description', $page->seo_description.''.getcong('site_description') )
@section('keywords', $page->seo_keywork.''.getcong('seo_keyword') )
@section('canonical_url', config('app.url').''.$page->slug)
@section("content")
<style>
.bg-dark-blue {background: #161616 !important;}
.bg-dark-blue h2, .bg-dark-blue h1, .bg-dark-blue strong, .bg-dark-blue b{color:#fff;}
.pt-8 {padding-top: 7.5rem !important;}
section{padding-top: 5rem;padding-bottom: 2rem;}
.text-center {text-align: center !important;}
.mx-auto {margin-right: auto !important;margin-left: auto !important;}
.text-light {font-style: normal;font-weight: 400;font-size: 16px;line-height: 24px;color: #CACACA !important;}
.heading {font-style: normal;font-weight: 600;font-size: 46px;line-height: 58px;letter-spacing: -0.03em;color: #101828;}
.mb-24 {margin-bottom: 24px;}
.pfs-20 {font-size: 20px;line-height: 30px;margin-bottom: 20px;}
.text-start{text-align: left !important;}
.mx-auto {margin-right: auto !important;margin-left: auto !important;}
p, ol li {font-style: normal;font-weight: 400;font-size: 18px;line-height: 28px;letter-spacing: -0.01em;color: #667085;margin-bottom: 16px;}
.item-h {font-style: normal;font-weight: 600;font-size: 36px;line-height: 46px;letter-spacing: -0.03em;color: #101828;text-align:left;}
strong, b {margin: 16px 0px;display: block;font-weight: 500;font-style: normal;font-size: 28px;line-height: 36px;letter-spacing: -0.03em;color: #101828;}
.bg-gray {background: #fff;}
p, b, h1, h2, strong, text-light, ul, ul li, ul li a{font-family:inter !important;}
.sitemap_page .border-bottom-gray{padding:42px 32px 36px;border-bottom: 1px solid #CACACA;}
.sitemap_page .border-bottom-gray:last-child{border-bottom:0px solid #CACACA;}
.sitemap_page ul li, .sitemap_page ul li a{list-style:none;font-style: normal;font-weight: 400;font-size: 16px;line-height: 24px;color: #161616;}
.sitemap_page h2{font-style: normal;font-weight: 600;font-size: 24px;line-height: 34px;letter-spacing: -0.02em;color: #161616;}
.sitemap_page ul li a:hover{text-decoration:underline}
</style>
@if(!empty($page->descriptions))
<section class="pt-8 block-container bg-dark-blue mpl-16 mpr-16">
        <div class="container p-0">
			<div class="row">
				<div class="col-12 col-md-12 col-lg-8 col-xxl-8 text-center mx-auto">
				<?php 
					$contain = html_entity_decode($page->descriptions);
					echo str_replace('\"','"', $contain);
				?>
				</div>
			</div>
		</div>
</section>
@endif
@if(!empty($page->descriptions_other))
	
<section class="pt-3 contact bg-gray mpl-16 mpr-16 mpt-64">
<?php if($page->slug !='sitemap'){ ?>
	<div class="container p-0">
		<div class="row">
			<div class="col-12 col-md-12 col-lg-8 text-start mx-auto mpb-40">
<?php } ?>
			<?php 
				$contain1 = html_entity_decode($page->descriptions_other);
				echo str_replace('\"','"', $contain1);
			?>
<?php if($page->slug !='sitemap'){ ?>
			</div>
		</div>
	</div>
<?php } ?>
</section>
@endif
@endsection