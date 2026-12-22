@extends('layouts.app', ['header' => 'inner'])
@section('title', 'Electrica - Electrician & Electronics | Shop Product Page')
@section('page_title', 'Shop')
@section('page_sub_title', 'Products')
@section('content')
<!-- Featured Products -->
<section class="featured-products">
	<div class="auto-container">

		<!--MixitUp Galery-->
		<div class="mixitup-gallery">
			<!--Filter-->
			<div class="filters clearfix">
				<ul class="filter-tabs filter-btns clearfix">
					<li class="active filter" data-role="button" data-filter="all">All</li>
@if($dbProducts->count())
@foreach($dbCategories as $cat)
					<li class="filter" data-role="button" data-filter=".{{ $cat->slug }}">{{ $cat->name }}</li>
@endforeach
@else
					<li class="filter" data-role="button" data-filter=".dairy">Cyber</li>
					<li class="filter" data-role="button" data-filter=".pantry">Digital</li>
					<li class="filter" data-role="button" data-filter=".meat">Software</li>
					<li class="filter" data-role="button" data-filter=".fruit">Technology</li>
					<li class="filter" data-role="button" data-filter=".vagetables">Development</li>
@endif
				</ul>
			</div>

			<div class="filter-list row">
@if($dbProducts->count())
@foreach($dbProducts as $item)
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
@else
				<!--Product Block-->
				<div class="product-block all mix pantry fruit col-lg-3 col-md-6 col-sm-12">
					<div class="inner-box">
						<div class="image"><a href="{{ route('shop.product') }}"><img src="{{ asset('images/resource/products/1.jpg') }}" alt=""></a></div>
						<div class="content">
							<h4><a href="{{ route('shop.product') }}">Show Piece</a></h4>
							<span class="price">$32.00</span>
							<span class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></span>
						</div>
						<div class="icon-box">
							<a href="{{ route('shop.product') }}" class="ui-btn like-btn"><i class="fa fa-heart"></i></a>
							<a href="{{ route('cart') }}" class="ui-btn add-to-cart"><i class="fa fa-shopping-cart"></i></a>
						</div>
					</div>
				</div>

				<!--Product Block-->
				<div class="product-block all mix dairy meat fruit col-lg-3 col-md-6 col-sm-12">
					<div class="inner-box">
						<div class="image"><a href="{{ route('shop.product') }}"><img src="{{ asset('images/resource/products/2.jpg') }}" alt=""></a></div>
						<div class="content">
							<h4><a href="{{ route('shop.product') }}">Leather Belt</a></h4>
							<span class="price">$52.00</span>
							<span class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></span>
						</div>
						<div class="icon-box">
							<a href="{{ route('shop.product') }}" class="ui-btn like-btn"><i class="fa fa-heart"></i></a>
							<a href="{{ route('cart') }}" class="ui-btn add-to-cart"><i class="fa fa-shopping-cart"></i></a>
						</div>
					</div>
				</div>

				<!--Product Block-->
				<div class="product-block all mix pantry fruit vagetables col-lg-3 col-md-6 col-sm-12">
					<div class="inner-box">
						<div class="image"><a href="{{ route('shop.product') }}"><img src="{{ asset('images/resource/products/3.jpg') }}" alt=""></a></div>
						<div class="content">
							<h4><a href="{{ route('shop.product') }}">Sunglasses</a></h4>
							<span class="price">$42.00</span>
							<span class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></span>
						</div>
						<div class="icon-box">
							<a href="{{ route('shop.product') }}" class="ui-btn like-btn"><i class="fa fa-heart"></i></a>
							<a href="{{ route('cart') }}" class="ui-btn add-to-cart"><i class="fa fa-shopping-cart"></i></a>
						</div>
					</div>
				</div>

				<!--Product Block-->
				<div class="product-block all mix dairy meat vagetables col-lg-3 col-md-6 col-sm-12">
					<div class="inner-box">
						<div class="image"><a href="{{ route('shop.product') }}"><img src="{{ asset('images/resource/products/4.jpg') }}" alt=""></a></div>
						<div class="content">
							<h4><a href="{{ route('shop.product') }}">Backpack</a></h4>
							<span class="price">$22.00</span>
							<span class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></span>
						</div>
						<div class="icon-box">
							<a href="{{ route('shop.product') }}" class="ui-btn like-btn"><i class="fa fa-heart"></i></a>
							<a href="{{ route('cart') }}" class="ui-btn add-to-cart"><i class="fa fa-shopping-cart"></i></a>
						</div>
					</div>
				</div>

				<!--Product Block-->
				<div class="product-block all mix pantry meat fruit col-lg-3 col-md-6 col-sm-12">
					<div class="inner-box">
						<div class="image"><a href="{{ route('shop.product') }}"><img src="{{ asset('images/resource/products/5.jpg') }}" alt=""></a></div>
						<div class="content">
							<h4><a href="{{ route('shop.product') }}">Hand Watch</a></h4>
							<span class="price">$34.00</span>
							<span class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></span>
						</div>
						<div class="icon-box">
							<a href="{{ route('shop.product') }}" class="ui-btn like-btn"><i class="fa fa-heart"></i></a>
							<a href="{{ route('cart') }}" class="ui-btn add-to-cart"><i class="fa fa-shopping-cart"></i></a>
						</div>
					</div>
				</div>

				<!--Product Block-->
				<div class="product-block all mix dairy pantry col-lg-3 col-md-6 col-sm-12">
					<div class="inner-box">
						<div class="image"><a href="{{ route('shop.product') }}"><img src="{{ asset('images/resource/products/6.jpg') }}" alt=""></a></div>
						<div class="content">
							<h4><a href="{{ route('shop.product') }}">Party Bag</a></h4>
							<span class="price">$25.00</span>
							<span class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></span>
						</div>
						<div class="icon-box">
							<a href="{{ route('shop.product') }}" class="ui-btn like-btn"><i class="fa fa-heart"></i></a>
							<a href="{{ route('cart') }}" class="ui-btn add-to-cart"><i class="fa fa-shopping-cart"></i></a>
						</div>
					</div>
				</div>

				<!--Product Block-->
				<div class="product-block all mix fruit vagetables col-lg-3 col-md-6 col-sm-12">
					<div class="inner-box">
						<div class="image"><a href="{{ route('shop.product') }}"><img src="{{ asset('images/resource/products/7.jpg') }}" alt=""></a></div>
						<div class="content">
							<h4><a href="{{ route('shop.product') }}">Coffee Mug</a></h4>
							<span class="price">$20.00</span>
							<span class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></span>
						</div>
						<div class="icon-box">
							<a href="{{ route('shop.product') }}" class="ui-btn like-btn"><i class="fa fa-heart"></i></a>
							<a href="{{ route('cart') }}" class="ui-btn add-to-cart"><i class="fa fa-shopping-cart"></i></a>
						</div>
					</div>
				</div>

				<!--Product Block-->
				<div class="product-block all mix dairy pantry meat vagetables col-lg-3 col-md-6 col-sm-12">
					<div class="inner-box">
						<div class="image"><a href="{{ route('shop.product') }}"><img src="{{ asset('images/resource/products/8.png') }}" alt=""></a></div>
						<div class="content">
							<h4><a href="{{ route('shop.product') }}">Smart Watch</a></h4>
							<span class="price">$40.00</span>
							<span class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></span>
						</div>
						<div class="icon-box">
							<a href="{{ route('shop.product') }}" class="ui-btn like-btn"><i class="fa fa-heart"></i></a>
							<a href="{{ route('cart') }}" class="ui-btn add-to-cart"><i class="fa fa-shopping-cart"></i></a>
						</div>
					</div>
				</div>
@endif
			</div>
		</div>
	</div>
</section>
<!-- End Featured Products -->
@endsection
