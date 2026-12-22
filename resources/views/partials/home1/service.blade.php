
<!-- Services Section -->
<section class="services-section">
    <div class="icon-plane-2 bounce-y"></div>

    <div class="auto-container">
        <div class="sec-title text-center">
            <span class="sub-title">WHAT WE DO</span>
            <h2>Specialized Aluminium Casting <br/> & Manufacturing Solutions</h2>
        </div>

        <div class="row">

@if($dbServices->count())
@foreach($dbServices->take(3) as $item)

            <!-- Service Block -->
            <div class="service-block col-lg-4 col-md-6">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('service.show', $item->slug) }}">
                                <img class="w-100" src="{{ $item->image_url }}" alt="{{ $item->title }}">
                            </a>
                        </figure>

                        <a href="{{ route('service.show', $item->slug) }}" class="theme-btn read-more">
                            READ MORE <i class="fa fa-arrow-up"></i>
                        </a>
                    </div>

                    <div class="content-box">
                        <div class="info-box">
                            <i class="icon {{ $item->icon ?: 'flaticon-049-wiring' }}"></i>
                            <h4 class="title">
                                <a href="{{ route('service.show', $item->slug) }}">{{ $item->title }}</a>
                            </h4>
                        </div>

                        <div class="inner">
                            <div class="text">{{ $item->short_description }}</div>
                        </div>
                    </div>
                </div>
            </div>

@endforeach
@else

            <!-- Service 1 -->
            <div class="service-block col-lg-4 col-md-6">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('service.details') }}">
                                <img class="w-100" src="{{ asset('images/resource/service1-1.jpg') }}" alt="Aluminium Pressure Die Casting">
                            </a>
                        </figure>

                        <a href="{{ route('service.details') }}" class="theme-btn read-more">
                            READ MORE <i class="fa fa-arrow-up"></i>
                        </a>
                    </div>

                    <div class="content-box">
                        <div class="info-box">
                            <i class="icon flaticon-028-pcb-board"></i>
                            <h4 class="title">
                                <a href="{{ route('service.details') }}">Pressure Die <br/>Casting</a>
                            </h4>
                        </div>

                        <div class="inner">
                            <div class="text">
                                Aluminium pressure die casting solutions for automotive, electrical and industrial applications.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="service-block col-lg-4 col-md-6">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('service.details') }}">
                                <img class="w-100" src="{{ asset('images/resource/service1-2.jpg') }}" alt="Aluminium Gravity Die Casting">
                            </a>
                        </figure>

                        <a href="{{ route('service.details') }}" class="theme-btn read-more">
                            READ MORE <i class="fa fa-arrow-up"></i>
                        </a>
                    </div>

                    <div class="content-box">
                        <div class="info-box">
                            <i class="icon flaticon-029-electric-meter"></i>
                            <h4 class="title">
                                <a href="{{ route('service.details') }}">Gravity Die <br/>Casting</a>
                            </h4>
                        </div>

                        <div class="inner">
                            <div class="text">
                                Aluminium gravity die casting for components serving diverse industrial and manufacturing requirements.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="service-block col-lg-4 col-md-6">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('service.details') }}">
                                <img class="w-100" src="{{ asset('images/resource/service1-3.jpg') }}" alt="Aluminium Industrial Components">
                            </a>
                        </figure>

                        <a href="{{ route('service.details') }}" class="theme-btn read-more">
                            READ MORE <i class="fa fa-arrow-up"></i>
                        </a>
                    </div>

                    <div class="content-box">
                        <div class="info-box">
                            <i class="icon flaticon-050-protect"></i>
                            <h4 class="title">
                                <a href="{{ route('service.details') }}">Industrial <br/>Components</a>
                            </h4>
                        </div>

                        <div class="inner">
                            <div class="text">
                                Aluminium components for automotive, electrical and industrial applications, with a focus on quality and reliability.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

@endif

        </div>
    </div>
</section>
<!-- End Services Section -->
