@extends('layouts.app', ['header' => 'inner'])
@section('title', 'Electrica - Electrician & Electronics | Services')
@section('page_title', 'Services')
@section('page_sub_title', 'Services')
@section('content')
<!-- Services Section Two -->
<section class="services-section-home2 pb-70 pt-120">
	<div class="auto-container">
	<div class="row">
@if($dbServices->count())
@foreach($dbServices as $item)
			<div class="col-lg-4 col-md-6">
				<div class="service-block-two">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="{{ route('service.show', $item->slug) }}"><img src="{{ $item->image_url }}" alt="Image"></a></figure>
						</div>
						<div class="content-box">
							<div class="inner"> <i class="icon {{ $item->icon ?: 'flaticon-049-wiring' }}"></i>
								<h4 class="title"><a href="{{ route('service.show', $item->slug) }}">{{ $item->title }}</a></h4>
								<div class="text">{{ $item->short_description }}</div>
							</div>
							<a href="{{ route('service.show', $item->slug) }}" class="theme-btn btn-style-one dark-bg"><span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
						</div>
					</div>
				</div>
	</div>
@endforeach
@else
			<div class="col-lg-4 col-md-6">
				<div class="service-block-two">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="{{ route('service.details') }}"><img src="{{ asset('images/resource/service2-1.jpg') }}" alt="Image"></a></figure>
						</div>
						<div class="content-box">
							<div class="inner"> <i class="icon flaticon-049-wiring"></i>
								<h4 class="title"><a href="{{ route('service.details') }}">Wiring Solutions</a></h4>
								<div class="text">Safe, efficient wiring installation and repair for residential and commercial properties.</div>
							</div>
							<a href="{{ route('service.details') }}" class="theme-btn btn-style-one dark-bg"><span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
						</div>
					</div>
				</div>
	</div>
			<div class="col-lg-4 col-md-6">
				<div class="service-block-two">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="{{ route('service.details') }}"><img src="{{ asset('images/resource/service2-2.jpg') }}" alt="Image"></a></figure>
						</div>
						<div class="content-box">
							<div class="inner"> <i class="icon flaticon-024-socket"></i>
								<h4 class="title"><a href="{{ route('service.details') }}">Air Conditioning</a></h4>
								<div class="text">Inspections and upgrades to protect from electrical hazards and ensure compliance.</div>
							</div>
							<a href="{{ route('service.details') }}" class="theme-btn btn-style-one dark-bg"><span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
						</div>
					</div>
				</div>
	</div>
			<div class="col-lg-4 col-md-6">
				<div class="service-block-two">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="{{ route('service.details') }}"><img src="{{ asset('images/resource/service2-3.jpg') }}" alt="Image"></a></figure>
						</div>
						<div class="content-box">
							<div class="inner"> <i class="icon flaticon-001-light-bulb"></i>
								<h4 class="title"><a href="{{ route('service.details') }}">Indoor Lighting</a></h4>
								<div class="text">Install surge protectors to safeguard appliances and electronics from power surges.</div>
							</div>
							<a href="{{ route('service.details') }}" class="theme-btn btn-style-one dark-bg"><span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
						</div>
					</div>
				</div>
	</div>
			<div class="col-lg-4 col-md-6">
				<div class="service-block-two">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="{{ route('service.details') }}"><img src="{{ asset('images/resource/service2-2.jpg') }}" alt="Image"></a></figure>
						</div>
						<div class="content-box">
							<div class="inner"> <i class="icon flaticon-024-socket"></i>
								<h4 class="title"><a href="{{ route('service.details') }}">Air Conditioning</a></h4>
								<div class="text">Modernize electrical panels to handle increased power demands and improve reliability.</div>
							</div>
							<a href="{{ route('service.details') }}" class="theme-btn btn-style-one dark-bg"><span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
						</div>
					</div>
				</div>
	</div>
			<div class="col-lg-4 col-md-6">
				<div class="service-block-two">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="{{ route('service.details') }}"><img src="{{ asset('images/resource/service2-3.jpg') }}" alt="Image"></a></figure>
						</div>
						<div class="content-box">
							<div class="inner"> <i class="icon flaticon-001-light-bulb"></i>
								<h4 class="title"><a href="{{ route('service.details') }}">Indoor Lighting</a></h4>
								<div class="text">Comprehensive solutions for flickering lights and new fixture installations.</div>
							</div>
							<a href="{{ route('service.details') }}" class="theme-btn btn-style-one dark-bg"><span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
						</div>
					</div>
				</div>
	</div>
			<div class="col-lg-4 col-md-6">
				<div class="service-block-two">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="{{ route('service.details') }}"><img src="{{ asset('images/resource/service2-1.jpg') }}" alt="Image"></a></figure>
						</div>
						<div class="content-box">
							<div class="inner"> <i class="icon flaticon-049-wiring"></i>
								<h4 class="title"><a href="{{ route('service.details') }}">House Maintenance</a></h4>
								<div class="text">Professional installation and maintenance of backup generators for uninterrupted power.</div>
							</div>
							<a href="{{ route('service.details') }}" class="theme-btn btn-style-one dark-bg"><span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span></a>
						</div>
					</div>
				</div>
	</div>
@endif
	</div>
	</div>
</section>
<!--End Services Section -->
@endsection
