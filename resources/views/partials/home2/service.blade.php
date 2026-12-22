
<!-- Services Section -->
<section class="services-section-two">
    <div class="bg bg-image" style="background-image: url({{ asset('images/background/7.jpg') }})"></div>

    <div class="auto-container">
        <div class="sec-title text-center">
            <span class="sub-title">WHAT WE DO</span>
            <h2 class="service-title">Aluminium Casting & <br />Manufacturing Solutions</h2>
        </div>

        <div class="services-carousel owl-carousel owl-theme default-dots">

@if($dbServices->count())
@foreach($dbServices->take(7) as $item)
            <!-- Service Block -->
            <div class="service-block-two">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('service.show', $item->slug) }}">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}">
                            </a>
                        </figure>
                    </div>

                    <div class="content-box">
                        <div class="inner">
                            <i class="icon {{ $item->icon ?: 'flaticon-049-wiring' }}"></i>
                            <h4 class="title">
                                <a href="{{ route('service.show', $item->slug) }}">{{ $item->title }}</a>
                            </h4>
                            <div class="text">{{ $item->short_description }}</div>
                        </div>

                        <a href="{{ route('service.show', $item->slug) }}" class="theme-btn btn-style-one dark-bg">
                            <span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
@endforeach

@else

            <!-- Service 1 -->
            <div class="service-block-two">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('service.details') }}">
                                <img src="{{ asset('images/resource/service2-1.jpg') }}" alt="Aluminium Pressure Die Casting">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <div class="inner">
                            <i class="icon flaticon-049-wiring"></i>
                            <h4 class="title">
                                <a href="{{ route('service.details') }}">Pressure Die Casting</a>
                            </h4>
                            <div class="text">
                                Aluminium pressure die casting solutions for manufacturing components used in automotive, electrical and industrial applications.
                            </div>
                        </div>
                        <a href="{{ route('service.details') }}" class="theme-btn btn-style-one dark-bg">
                            <span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="service-block-two">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('service.details') }}">
                                <img src="{{ asset('images/resource/service2-2.jpg') }}" alt="Aluminium Gravity Die Casting">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <div class="inner">
                            <i class="icon flaticon-024-socket"></i>
                            <h4 class="title">
                                <a href="{{ route('service.details') }}">Gravity Die Casting</a>
                            </h4>
                            <div class="text">
                                Aluminium gravity die casting for components designed to meet varied industrial and manufacturing requirements.
                            </div>
                        </div>
                        <a href="{{ route('service.details') }}" class="theme-btn btn-style-one dark-bg">
                            <span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="service-block-two">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('service.details') }}">
                                <img src="{{ asset('images/resource/service2-3.jpg') }}" alt="Automotive Aluminium Components">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <div class="inner">
                            <i class="icon flaticon-001-light-bulb"></i>
                            <h4 class="title">
                                <a href="{{ route('service.details') }}">Automotive Components</a>
                            </h4>
                            <div class="text">
                                Aluminium components for automotive applications, including auto parts and two-wheeler components.
                            </div>
                        </div>
                        <a href="{{ route('service.details') }}" class="theme-btn btn-style-one dark-bg">
                            <span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="service-block-two">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('service.details') }}">
                                <img src="{{ asset('images/resource/service2-1.jpg') }}" alt="Electrical Components">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <div class="inner">
                            <i class="icon flaticon-049-wiring"></i>
                            <h4 class="title">
                                <a href="{{ route('service.details') }}">Electrical Components</a>
                            </h4>
                            <div class="text">
                                Aluminium components for electrical applications, including bimetallic HT/LT products and dead end clamps.
                            </div>
                        </div>
                        <a href="{{ route('service.details') }}" class="theme-btn btn-style-one dark-bg">
                            <span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Service 5 -->
            <div class="service-block-two">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('service.details') }}">
                                <img src="{{ asset('images/resource/service2-2.jpg') }}" alt="Industrial Aluminium Components">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <div class="inner">
                            <i class="icon flaticon-024-socket"></i>
                            <h4 class="title">
                                <a href="{{ route('service.details') }}">Industrial Components</a>
                            </h4>
                            <div class="text">
                                Aluminium casting components for diverse industrial requirements, with a focus on quality and reliability.
                            </div>
                        </div>
                        <a href="{{ route('service.details') }}" class="theme-btn btn-style-one dark-bg">
                            <span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Service 6 -->
            <div class="service-block-two">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('service.details') }}">
                                <img src="{{ asset('images/resource/service2-3.jpg') }}" alt="Aluminium Casting Products">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <div class="inner">
                            <i class="icon flaticon-001-light-bulb"></i>
                            <h4 class="title">
                                <a href="{{ route('service.details') }}">Aluminium Casting</a>
                            </h4>
                            <div class="text">
                                Aluminium casting solutions for a range of applications, supported by experience in the casting industry since 2009.
                            </div>
                        </div>
                        <a href="{{ route('service.details') }}" class="theme-btn btn-style-one dark-bg">
                            <span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Service 7 -->
            <div class="service-block-two">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('service.details') }}">
                                <img src="{{ asset('images/resource/service2-1.jpg') }}" alt="Die Mould Components">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <div class="inner">
                            <i class="icon flaticon-049-wiring"></i>
                            <h4 class="title">
                                <a href="{{ route('service.details') }}">Die Moulds</a>
                            </h4>
                            <div class="text">
                                Die mould products included in our range of industrial and aluminium casting-related components.
                            </div>
                        </div>
                        <a href="{{ route('service.details') }}" class="theme-btn btn-style-one dark-bg">
                            <span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>

@endif

        </div>
    </div>
</section>
<!-- End Services Section -->
