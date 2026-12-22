@extends('layouts.app', ['header' => 'inner'])
@section('title', $post->title . ' | Blog')
@section('page_title', 'News Details')
@section('page_sub_title', 'News')
@section('content')
<!--Blog Details Start-->
<section class="blog-details">
	<div class="container">
		<div class="row">
			<div class="col-xl-8 col-lg-7">
				<div class="blog-details__left">
					<div class="blog-details__img">
						<img src="{{ $post->image_url }}" alt="">
						<div class="blog-details__date">
							<span class="day">{{ ($post->published_at ?? $post->created_at)->format('d') }}</span>
							<span class="month">{{ ($post->published_at ?? $post->created_at)->format('M') }}</span>
						</div>
					</div>
					<div class="blog-details__content">
						<ul class="list-unstyled blog-details__meta">
							<li><a href="{{ route('news.details') }}"><i class="fas fa-user-circle"></i> {{ $post->author }}</a> </li>
													</ul>
						<h3 class="blog-details__title">{{ $post->title }}</h3>
						<div class="blog-details__text-2">{!! $post->content !!}</div>
					</div>
					<div class="blog-details__bottom">
						<p class="blog-details__tags"> <span>Tags</span> @if($post->category)<a href="{{ route('news') }}">{{ $post->category }}</a>@endif </p>
						<div class="blog-details__social-list"> <a href="{{ route('news.details') }}"><i class="fab fa-twitter"></i></a> <a href="{{ route('news.details') }}"><i class="fab fa-facebook"></i></a> <a href="{{ route('news.details') }}"><i class="fab fa-pinterest-p"></i></a> <a href="{{ route('news.details') }}"><i class="fab fa-instagram"></i></a> </div>
					</div>
					<div class="nav-links">
						@if($prev)<div class="prev"><a href="{{ route('news.show', $prev->slug) }}" rel="prev">{{ $prev->title }}</a></div>@endif
						@if($next)<div class="next"><a href="{{ route('news.show', $next->slug) }}" rel="next">{{ $next->title }}</a></div>@endif
					</div>
					<div class="comment-one">
						<div class="comment-form">
							<h3 class="comment-form__title">Leave a Comment</h3>
							<form id="contact_form" name="contact_form" class="" action="{{ route('contact.send') }}" method="post">
@csrf
								<div class="row">
									<div class="col-sm-6">
										<div class="mb-3">
											<input name="form_name" class="form-control" type="text" placeholder="Enter Name">
										</div>
									</div>
									<div class="col-sm-6">
										<div class="mb-3">
											<input name="form_email" class="form-control required email" type="email" placeholder="Enter Email">
										</div>
									</div>
								</div>
								<div class="mb-3">
									<textarea name="form_message" class="form-control required" rows="5" placeholder="Enter Message"></textarea>
								</div>
								<div class="mb-3">
									<input name="form_botcheck" class="form-control" type="hidden" value="" />
									<button type="submit" class="theme-btn btn-style-two" data-loading-text="Please wait..."><span class="btn-title">Submit Comment</span></button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
			<div class="col-xl-4 col-lg-5">
				<div class="sidebar">
					<div class="sidebar__single sidebar__search">
						<form action="#" class="sidebar__search-form">
							<input type="search" placeholder="Search here">
							<button type="submit"><i class="lnr-icon-search"></i></button>
						</form>
					</div>
					<div class="sidebar__single sidebar__post">
						<h3 class="sidebar__title">Latest Posts</h3>
						<ul class="sidebar__post-list list-unstyled">
@foreach(\\App\\Models\\Blog::where('status', true)->orderByDesc('id')->take(3)->get() as $lp)
\t\t\t\t\t\t\t<li>
\t\t\t\t\t\t\t\t<div class="sidebar__post-image"> <img src="{{ $lp->image_url }}" alt=""> </div>
\t\t\t\t\t\t\t\t<div class="sidebar__post-content">
\t\t\t\t\t\t\t\t\t<h3> <span class="sidebar__post-content-meta"><i class="fas fa-user-circle"></i>{{ $lp->author }}</span> <a href="{{ route('news.show', $lp->slug) }}">{{ $lp->title }}</a> </h3>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</li>
@endforeach
\t\t\t\t\t\t</ul>
					</div>
					<div class="sidebar__single sidebar__category">
						<h3 class="sidebar__title">Categories</h3>
						<ul class="sidebar__category-list list-unstyled">
@foreach(\\App\\Models\\Blog::where('status', true)->whereNotNull('category')->distinct()->pluck('category') as $cat)
\t\t\t\t\t\t\t<li class="{{ $cat === $post->category ? 'active' : '' }}"><a href="{{ route('news') }}">{{ $cat }}<span class="icon-right-arrow"></span></a> </li>
@endforeach
\t\t\t\t\t\t</ul>
					</div>
					<div class="sidebar__single sidebar__tags">
						<h3 class="sidebar__title">Tags</h3>
						<div class="sidebar__tags-list"> <a href="#">Consulting</a> <a href="#">Agency</a> <a href="#">Business</a> <a href="#">Digital</a> <a href="#">Experience</a> <a href="#">Technology</a> </div>
					</div>
					<div class="sidebar__single sidebar__comments">
						<h3 class="sidebar__title">Recent Comments</h3>
						<ul class="sidebar__comments-list list-unstyled">
							<li>
								<div class="sidebar__comments-icon"> <i class="fas fa-comments"></i> </div>
								<div class="sidebar__comments-text-box">
									<p>A wordpress commenter on <br/> launch new mobile app</p>
								</div>
							</li>
							<li>
								<div class="sidebar__comments-icon"> <i class="fas fa-comments"></i> </div>
								<div class="sidebar__comments-text-box">
									<p> <span>John Doe</span> on template:</p>
									<h5>comments</h5>
								</div>
							</li>
							<li>
								<div class="sidebar__comments-icon"> <i class="fas fa-comments"></i> </div>
								<div class="sidebar__comments-text-box">
									<p>A wordpress commenter on <br/> launch new mobile app</p>
								</div>
							</li>
							<li>
								<div class="sidebar__comments-icon"> <i class="fas fa-comments"></i> </div>
								<div class="sidebar__comments-text-box">
									<p> <span>John Doe</span> on template:</p>
									<h5>comments</h5>
								</div>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!--Blog Details End-->
@endsection
