<!-- Start main-content -->
<section class="page-title" style="background-image: url({{ asset('images/background/page-title.jpg') }});">
	<div class="auto-container">
		<div class="title-outer text-center">
			<h1 class="title">@yield('page_title')</h1>
			<ul class="page-breadcrumb">
				<li><a href="{{ route('home') }}">Home</a></li>
				<li>@yield('page_sub_title')</li>
			</ul> 
		</div>
	</div>
</section>
<!-- end main-content -->