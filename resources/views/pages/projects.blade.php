@extends('layouts.app', ['header' => 'inner'])
@section('title', 'Electrica - Electrician & Electronics | Projects')
@section('page_title', 'Projects')
@section('page_sub_title', 'Projects')
@section('content')
<!-- Project Section -->
<section class="project-section pb-90">
	<div class="large-container">
		<!-- Prject Carousel -->
		<div class="row wow fadeInUp">
@if($dbProjects->count())
@foreach($dbProjects as $item)
			<div class="col-xl-3 col-sm-6 mb-30">
				<!-- Project Block -->
				<div class="project-block">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="{{ route('project.show', $item->slug) }}"><img src="{{ $item->image_url }}" alt="Image"></a></figure>
						</div>
						<div class="content-box">
							<a href="{{ route('project.show', $item->slug) }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
							<h4 class="title"><a href="{{ route('project.show', $item->slug) }}">{{ $item->title }}</a></h4>
							<span class="cat">{{ $item->category }}</span>
						</div>
						<div class="overlay-1"></div>
					</div>
				</div>
			</div>
@endforeach
@else
			<div class="col-xl-3 col-sm-6 mb-30">
				<!-- Project Block -->
				<div class="project-block">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project1-1.jpg') }}" alt="Image"></a></figure>
						</div>
						<div class="content-box">
							<a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
							<h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
							<span class="cat">Electrical Company</span>
						</div>
						<div class="overlay-1"></div>
					</div>
				</div>
			</div>
			<div class="col-xl-3 col-sm-6 mb-30">
				<!-- Project Block -->
				<div class="project-block">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project1-2.jpg') }}" alt="Image"></a></figure>
						</div>
						<div class="content-box">
							<a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
							<h4 class="title"><a href="{{ route('project.details') }}">Power Install</a></h4>
							<span class="cat">Electrical Company</span>
						</div>
						<div class="overlay-1"></div>
					</div>
				</div>
			</div>
			<div class="col-xl-3 col-sm-6 mb-30">
				<!-- Project Block -->
				<div class="project-block">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project1-3.jpg') }}" alt="Image"></a></figure>
						</div>
						<div class="content-box">
							<a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
							<h4 class="title"><a href="{{ route('project.details') }}">Circuit Repair</a></h4>
							<span class="cat">Electrical Company</span>
						</div>
						<div class="overlay-1"></div>
					</div>
				</div>
			</div>
			<div class="col-xl-3 col-sm-6 mb-30">
				<!-- Project Block -->
				<div class="project-block">
					<div class="inner-box">
						<div class="image-box">
							<figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project1-4.jpg') }}" alt="Image"></a></figure>
						</div>
						<div class="content-box">
							<a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
							<h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
							<span class="cat">Electrical Company</span>
						</div>
						<div class="overlay-1"></div>
					</div>
				</div>
			</div>
@endif
		</div>
	</div>
</section>
<!--End Project Section -->
@endsection
