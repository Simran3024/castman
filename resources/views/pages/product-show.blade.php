@extends('layouts.app', ['header' => 'inner'])
@section('title', $product->title . ' | Shop')
@section('page_title', 'Product Deatils')
@section('page_sub_title', 'Shop')
@section('content')
@php
	$imgs = collect([$product->image_url])->merge($product->images->map(fn ($i) => $i->image_url))->filter()->values();
	$related = \App\Models\Product::with('category')->where('status', true)->where('id', '!=', $product->id)->orderBy('sort_order')->take(4)->get();
@endphp
<!--Product Details Start-->
<section class="product-details">
		<div class="container pb-70">
			<div class="row">
				<div class="col-lg-6 col-xl-6">
					<div class="bxslider">
@foreach($imgs as $img)
						<div class="slider-content">
							<figure class="image-box"><a href="{{ $img }}" class="lightbox-image" data-fancybox="gallery"><img src="{{ $img }}" alt="{{ $product->title }}"></a></figure>
							<div class="slider-pager">
								<ul class="thumb-box">
@foreach($imgs as $k => $thumb)
									<li> <a class="{{ $k === 0 ? 'active' : '' }}" data-slide-index="{{ $k }}" href="#">
										<figure><img src="{{ $thumb }}" alt=""></figure>
										</a> </li>
@endforeach
								</ul>
							</div>
						</div>
@endforeach
					</div>
				</div>
				<div class="col-lg-6 col-xl-6 product-info">
					<div class="product-details__top">
						<h3 class="product-details__title">{{ $product->title }} <span>{{ $product->price }}</span> </h3>
					</div>
					<div class="product-details__reveiw">
						<i class="fa fa-star"></i>
						<i class="fa fa-star"></i>
						<i class="fa fa-star"></i>
						<i class="fa fa-star"></i>
						<i class="fa fa-star"></i>
						
					</div>
					<div class="product-details__content">
						<p class="product-details__content-text1">{{ $product->short_description }}</p>
						<p class="product-details__content-text2"><strong>REF.</strong> PRD-{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }} <br>
							Available in store</p>
					</div>

					<div class="product-details__quantity">
						<h3 class="product-details__quantity-title">Choose quantity</h3>
						<div class="quantity-box">
							<button type="button" class="sub text-white"><i class="fa fa-minus"></i></button>
							<input type="number" id="1" value="1" />
							<button type="button" class="add text-white"><i class="fa fa-plus"></i></button>
						</div>
					</div>


					<div class="product-details__buttons">
						<div class="product-details__buttons-1">
							<a href="{{ route('cart') }}" class="theme-btn btn-style-two"><span class="btn-title">Add to Cart</span></a>
						</div>
						<div class="product-details__buttons-2">
							<a href="{{ route('product.show', $product->slug) }}" class="theme-btn btn-style-two"><span class="btn-title">Add to Wishlist</span></a>
						</div>
					</div>
					<div class="product-details__social">
						<div class="title mt-10">
							<h3>Share with friends</h3>
						</div>
            <ul class="social-icon-one product-share">
              <li><a href="#"><i class="fab fa-twitter"></i></a></li>
              <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
              <li><a href="#"><i class="fab fa-pinterest"></i></a></li>
              <li><a href="#"><i class="fab fa-instagram"></i></a></li>
            </ul>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!--Product Details End-->

	<!--Product Description Start-->
	<section class="product-description">
		<div class="container pt-0 pb-90">
			<div class="product-discription">
				<div class="tabs-box">
					<div class="tab-btn-box text-center">
						<ul class="tab-btns tab-buttons clearfix">
							<li class="tab-btn active-btn" data-tab="#tab-1">Description</li>
						</ul>
					</div>
					<div class="tabs-content">
						<div class="tab active-tab" id="tab-1">
							<div class="text">
								<h3 class="product-description__title">Description</h3>
								{!! $product->content !!}
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!--Product Description End-->

	@if($related->count())
<section class="related-product">
		<div class="container pt-0 pb-90">
			<h3>Related Products</h3>
			<div class="row clearfix">
				<div class="col">
					<!--MixitUp Galery-->
					<div class="mixitup-gallery">
						<div class="filter-list row">
@foreach($related as $item)
							<!--Product Block-->
							<div class="product-block all mix {{ $item->category->slug ?? '' }} col-lg-3 col-md-6 col-sm-12">
								<div class="inner-box">
									<div class="image"><a href="{{ route('product.show', $item->slug) }}"><img src="{{ $item->image_url }}" alt=""></a></div>
									<div class="content">
										<h4><a href="{{ route('product.show', $item->slug) }}">{{ $item->title }}</a></h4>
										<span class="price">{{ $item->price }}</span>
										<span class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></span>
									</div>
									<div class="icon-box">
										<a href="{{ route('product.show', $item->slug) }}" class="ui-btn like-btn"><i class="fa fa-heart"></i></a>
										<a href="{{ route('cart') }}" class="ui-btn add-to-cart"><i class="fa fa-shopping-cart"></i></a>
									</div>
								</div>
							</div>
@endforeach
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
@endif
@endsection
