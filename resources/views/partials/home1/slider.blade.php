<!-- Banner Section -->
<section class="banner-section">
	<div class="banner-carousel owl-carousel owl-theme">
@if($dbBanners->count())
@foreach($dbBanners as $item)
		<!-- Slide Item -->
		<div class="slide-item">
			<div class="bg-image" style="background-image: url({{ $item->image_url }});"></div>
			<div class="auto-container">
				<div class="content-box">
					<span class="sub-title animate-1">{{ $item->subtitle }}</span>
					<h1 class="title animate-2">{!! nl2br(e($item->title)) !!}</h1>
					<h2 class="title-stroke animate-3">{{ $item->watermark }}</h2>
					<div class="btn-box animate-3">
						<a href="{{ $item->button_link ?: route('contact') }}" class="theme-btn btn-style-one bg-light"><span class="btn-title">{{ $item->button_text ?: 'CONTACT US NOW' }}</span></a>
					</div>
				</div>
			</div>
		</div>
@endforeach
@else
		
<!-- Slide Item 1 -->
<div class="slide-item">
    <div class="bg-image" style="background-image: url({{ asset('images/main-slider/8.png') }});"></div>
    <div class="auto-container">
        <div class="content-box">
            <span class="sub-title animate-1">PRECISION ALUMINIUM CASTING</span>
            <h1 class="title animate-2">Excellence in <br />Aluminium Die Casting.</h1>
            <h2 class="title-stroke animate-3">CASTING</h2>
            <div class="btn-box animate-3">
                <a href="{{ route('contact') }}" class="theme-btn btn-style-one bg-light">
                    <span class="btn-title">GET IN TOUCH</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Slide Item 2 -->
<div class="slide-item">
    <div class="bg-image" style="background-image: url({{ asset('images/main-slider/9.png') }});"></div>
    <div class="auto-container">
        <div class="content-box">
            <span class="sub-title animate-1">QUALITY • PRECISION • RELIABILITY</span>
            <h1 class="title animate-2">Engineered for <br />Performance & Durability.</h1>
            <h2 class="title-stroke animate-3">QUALITY</h2>
            <div class="btn-box animate-3">
                <a href="{{ route('services') }}" class="theme-btn btn-style-one bg-light">
                    <span class="btn-title">EXPLORE OUR PRODUCTS</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Slide Item 3 -->
<div class="slide-item">
    <div class="bg-image" style="background-image: url({{ asset('images/main-slider/10.png') }});"></div>
    <div class="auto-container">
        <div class="content-box">
            <span class="sub-title animate-1">YOUR TRUSTED MANUFACTURING PARTNER</span>
            <h1 class="title animate-2">Delivering Reliable <br />Industrial Components.</h1>
            <h2 class="title-stroke animate-3">INDUSTRY</h2>
            <div class="btn-box animate-3">
                <a href="{{ route('contact') }}" class="theme-btn btn-style-one bg-light">
                    <span class="btn-title">REQUEST AN ENQUIRY</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endif
	</div>
</section>
<!--END Banner Section -->