@extends('layouts.app', ['header' => 'inner'])
@section('title', 'Electrica - Electrician & Electronics | News Grid')
@section('page_title', 'News Grid')
@section('page_sub_title', 'News')
@section('content')
<!-- News Section -->
<section class="news-section">
	<div class="auto-container">
		<div class="row">
@if($dbBlogs->count())
@foreach($dbBlogs as $item)
			<!-- News Block -->
			<div class="news-block col-lg-4 col-sm-6 wow fadeInUp">
				<div class="inner-box">
					<div class="image-box">
						<figure class="image"><a href="{{ route('news.show', $item->slug) }}"><img src="{{ $item->image_url }}" alt=""></a></figure>
						<span class="date"><b>{{ ($item->published_at ?? $item->created_at)->format('d') }}</b> {{ strtoupper(($item->published_at ?? $item->created_at)->format('M')) }}</span>
					</div>
					<div class="content-box">
						<ul class="post-info">
							<li><i class="fa fa-user"></i> By {{ $item->author }}</li>
							<li><i class="fa fa-tag"></i> {{ $item->category ?: 'general' }}</li>
						</ul>
						<h4 class="title"><a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a></h4>
					</div>
					<div class="bottom-box">
						<a href="{{ route('news.show', $item->slug) }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
						<div class="comments"><i class="fa fa-comments"></i> (00)</div>
					</div>
				</div>
			</div>
@endforeach
@else
			<!-- News Block -->
			<div class="news-block col-lg-4 col-sm-6 wow fadeInUp">
				<div class="inner-box">
					<div class="image-box">
						<figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-1.jpg') }}" alt=""></a></figure>
						<span class="date"><b>12</b> OCT</span>
					</div>
					<div class="content-box">
						<ul class="post-info">
							<li><i class="fa fa-user"></i> By admin</li>
							<li><i class="fa fa-tag"></i> electrical</li>
						</ul>
						<h4 class="title"><a href="{{ route('news.details') }}">Smart Home Wiring A Guide for Modern Electricians</a></h4>
					</div>
					<div class="bottom-box">
						<a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
						<div class="comments"><i class="fa fa-comments"></i> (05)</div>
					</div>
				</div>
			</div>
			<!-- News Block -->
			<div class="news-block col-lg-4 col-sm-6 wow fadeInUp">
				<div class="inner-box">
					<div class="image-box">
						<figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-2.jpg') }}" alt=""></a></figure>
						<span class="date"><b>12</b> OCT</span>
					</div>
					<div class="content-box">
						<ul class="post-info">
							<li><i class="fa fa-user"></i> By admin</li>
							<li><i class="fa fa-tag"></i> electrical</li>
						</ul>
						<h4 class="title"><a href="{{ route('news.details') }}">Emergency Electrical Repairs What You Need to Do</a></h4>
					</div>
					<div class="bottom-box">
						<a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
						<div class="comments"><i class="fa fa-comments"></i> (05)</div>
					</div>
				</div>
			</div>
			<!-- News Block -->
			<div class="news-block col-lg-4 col-sm-6 wow fadeInUp">
				<div class="inner-box">
					<div class="image-box">
						<figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-3.jpg') }}" alt=""></a></figure>
						<span class="date"><b>12</b> OCT</span>
					</div>
					<div class="content-box">
						<ul class="post-info">
							<li><i class="fa fa-user"></i> By admin</li>
							<li><i class="fa fa-tag"></i> electrical</li>
						</ul>
						<h4 class="title"><a href="{{ route('news.details') }}">Powering Up: Innovations in Electrical Technology</a></h4>
					</div>
					<div class="bottom-box">
						<a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
						<div class="comments"><i class="fa fa-comments"></i> (05)</div>
					</div>
				</div>
			</div>
			<!-- News Block -->
			<div class="news-block col-lg-4 col-sm-6 wow fadeInUp">
				<div class="inner-box">
					<div class="image-box">
						<figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-2.jpg') }}" alt=""></a></figure>
						<span class="date"><b>12</b> OCT</span>
					</div>
					<div class="content-box">
						<ul class="post-info">
							<li><i class="fa fa-user"></i> By admin</li>
							<li><i class="fa fa-tag"></i> electrical</li>
						</ul>
						<h4 class="title"><a href="{{ route('news.details') }}">Emergency Electrical Repairs What You Need to Do</a></h4>
					</div>
					<div class="bottom-box">
						<a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
						<div class="comments"><i class="fa fa-comments"></i> (05)</div>
					</div>
				</div>
			</div>
			<!-- News Block -->
			<div class="news-block col-lg-4 col-sm-6 wow fadeInUp">
				<div class="inner-box">
					<div class="image-box">
						<figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-3.jpg') }}" alt=""></a></figure>
						<span class="date"><b>12</b> OCT</span>
					</div>
					<div class="content-box">
						<ul class="post-info">
							<li><i class="fa fa-user"></i> By admin</li>
							<li><i class="fa fa-tag"></i> electrical</li>
						</ul>
						<h4 class="title"><a href="{{ route('news.details') }}">Powering Up: Innovations in Electrical Technology</a></h4>
					</div>
					<div class="bottom-box">
						<a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
						<div class="comments"><i class="fa fa-comments"></i> (05)</div>
					</div>
				</div>
			</div>
			<!-- News Block -->
			<div class="news-block col-lg-4 col-sm-6 wow fadeInUp">
				<div class="inner-box">
					<div class="image-box">
						<figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-1.jpg') }}" alt=""></a></figure>
						<span class="date"><b>12</b> OCT</span>
					</div>
					<div class="content-box">
						<ul class="post-info">
							<li><i class="fa fa-user"></i> By admin</li>
							<li><i class="fa fa-tag"></i> electrical</li>
						</ul>
						<h4 class="title"><a href="{{ route('news.details') }}">Smart Home Wiring A Guide for Modern Electricians</a></h4>
					</div>
					<div class="bottom-box">
						<a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
						<div class="comments"><i class="fa fa-comments"></i> (05)</div>
					</div>
				</div>
			</div>
@endif
		</div>
	</div>
</section>
<!--End News Section -->
@endsection
