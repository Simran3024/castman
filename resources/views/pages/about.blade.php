
@extends('layouts.app', ['header' => 'inner'])

@section('title', 'Castman Industries | Aluminium Die Casting Manufacturer')
@section('page_title', 'About Us')
@section('page_sub_title', 'About Castman Industries')

@section('content')

<!-- About Section -->
<section class="about-section-eight style-two pt-120">
    <div class="auto-container">
        <div class="row">

            <div class="content-column col-xl-6 col-lg-7 col-md-12 col-sm-12 order-2 wow fadeInRight" data-wow-delay="600ms">
                <div class="inner-column">
                    <div class="sec-title">
                        <span class="sub-title">WHO WE ARE</span>
                        <h2>Precision Aluminium Casting Solutions Since 2009.</h2>

                        <div class="text">
                            Castman Industries is a Ludhiana-based manufacturer specializing in
                            aluminium pressure die casting, gravity die casting and aluminium
                            casting components. Since 2009, we have focused on delivering
                            quality-engineered products that meet the diverse requirements of
                            automotive, electrical and industrial applications.
                            <br><br>
                            Under the supervision of Mr. Rohit Gupta, we are committed to
                            quality, customer satisfaction, timely delivery and continuous
                            improvement in our manufacturing processes.
                        </div>
                    </div>

                    <ul class="list-style-two">
                        <li><i class="fa fa-check-circle"></i> Specialization in Aluminium Die Casting</li>
                        <li><i class="fa fa-check-circle"></i> Quality-Focused Manufacturing</li>
                        <li><i class="fa fa-check-circle"></i> Reliable Industrial Component Solutions</li>
                    </ul>

                    <div class="btn-box">
                        <div class="founder-info">
                            <div class="thumb">
                                <img src="{{ asset('images/resource/about1-thumb2.jpg') }}" alt="Castman Industries">
                            </div>
                            <h5 class="name">Rohit Gupta</h5>
                            <span class="designation">Proprietor</span>
                        </div>

                        <a href="{{ route('contact') }}" class="theme-btn btn-style-one bg-dark">
                            <span class="btn-title">CONTACT US</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Image Column -->
            <div class="image-column col-xl-6 col-lg-5 col-md-12 col-sm-12">
                <div class="inner-column wow fadeInLeft">
                    <figure class="image-1 overlay-anim wow fadeInUp">
                        <img src="{{ asset('images/resource/about3-1.jpg') }}" alt="Aluminium Die Casting Manufacturing">
                    </figure>

                    <figure class="image-2 overlay-anim wow fadeInRight">
                        <img src="{{ asset('images/resource/about3-2.jpg') }}" alt="Industrial Aluminium Casting Components">
                    </figure>

                    <div class="experience bounce-y">
                        <div class="inner">
                            <i class="icon flaticon-023-telephone-socket"></i>
                            <div class="text">
                                <strong>Since 2009</strong>
                                Manufacturing <br>Excellence
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- End About Section -->


<!-- Manufacturing Capabilities Section -->
<section class="services-section-two">
    <div class="bg bg-image" style="background-image: url({{ asset('images/background/7.jpg') }})"></div>

    <div class="auto-container">
        <div class="sec-title text-center">
            <span class="sub-title">OUR EXPERTISE</span>
            <h2 class="service-title">Our Aluminium Casting <br>Capabilities</h2>
        </div>

        <div class="services-carousel owl-carousel owl-theme default-dots">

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
                                Manufacturing aluminium components through pressure die casting
                                for various automotive, electrical and industrial applications.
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
                                Aluminium casting solutions using gravity-based mould filling
                                for industrial component manufacturing requirements.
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
                                <img src="{{ asset('images/resource/service2-3.jpg') }}" alt="Aluminium Casting Components">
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
                                Manufacturing aluminium cast components for different
                                engineering, automotive and electrical applications.
                            </div>
                        </div>

                        <a href="{{ route('service.details') }}" class="theme-btn btn-style-one dark-bg">
                            <span class="btn-title">READ MORE <i class="fa fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- End Manufacturing Capabilities Section -->


<!-- Why Choose Us -->
<div class="video-section-two">
    <div class="bg bg-image" style="background-image: url({{ asset('images/background/11.jpg') }});"></div>

    <div class="auto-container">
        <div class="row align-items-end">

            <div class="content-column col-xl-5 order-2">
                <div class="sec-title style-three">
                    <span class="sub-title">WHY CASTMAN INDUSTRIES</span>
                    <h2>Quality, Precision <br> & Reliability</h2>

                    <div class="text">
                        At Castman Industries, we believe in building lasting business
                        relationships through quality manufacturing, dependable service
                        and a customer-focused approach. Our commitment is to deliver
                        reliable aluminium casting solutions that meet customer requirements.
                    </div>
                </div>

                <ul class="list-style-four">
                    <li>Manufacturing experience since 2009.</li>
                    <li>Specialization in aluminium casting solutions.</li>
                    <li>Focus on quality and customer satisfaction.</li>
                    <li>Commitment to timely delivery.</li>
                    <li>Continuous improvement in manufacturing.</li>
                </ul>
            </div>

            <div class="image-column col-xl-7 order-xl-2">
                <div class="inner-column">

                    <figure class="image mb-0">
                        <img src="{{ asset('images/background/10.jpg') }}" alt="Castman Industries Manufacturing">
                    </figure>

                    <div class="video-box">
                        <div class="btn-box">
                            <a href="https://www.youtube.com/watch?v=Fvae8nxzVz4"
                               class="play-now lightbox-image"
                               data-fancybox="gallery"
                               data-caption="Castman Industries">
                                <i class="icon fa fa-play" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>

                    <div class="experience">
                        <div class="inner">
                            <i class="icon flaticon-023-telephone-socket"></i>
                            <h5 title="Manufacturing Focus">
                                Committed to Quality & Customer Satisfaction
                            </h5>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
<!-- End Why Choose Us -->


<!-- Product Range / Project Section -->
<section class="project-section">
    <div class="auto-container">
        <div class="sec-title text-center light">
            <span class="sub-title">OUR PRODUCT RANGE</span>
            <h2>Aluminium Components <br>For Diverse Industries</h2>
        </div>
    </div>

    <div class="outer-box">
        <div class="projects-carousel owl-carousel owl-theme default-dots">

            <!-- Product 1 -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('project.details') }}">
                                <img src="{{ asset('images/resource/project1-1.jpg') }}" alt="Aluminium Auto Parts">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br>
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Auto Parts</a>
                        </h4>
                        <span class="cat">Automotive Components</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('project.details') }}">
                                <img src="{{ asset('images/resource/project1-2.jpg') }}" alt="Aluminium Bicycle Pedals">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br>
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Bicycle & Cycle Pedals</a>
                        </h4>
                        <span class="cat">Cycle Components</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('project.details') }}">
                                <img src="{{ asset('images/resource/project1-3.jpg') }}" alt="Bimetallic HT LT Components">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br>
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Bimetallic HT/LT</a>
                        </h4>
                        <span class="cat">Electrical Components</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('project.details') }}">
                                <img src="{{ asset('images/resource/project1-4.jpg') }}" alt="Aluminium Dead End Clamp">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br>
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Dead End Clamp</a>
                        </h4>
                        <span class="cat">Electrical Components</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Product 5 -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('project.details') }}">
                                <img src="{{ asset('images/resource/project1-5.jpg') }}" alt="Aluminium Die Mould">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br>
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Die Mould</a>
                        </h4>
                        <span class="cat">Industrial Components</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Product 6 -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('project.details') }}">
                                <img src="{{ asset('images/resource/project1-1.jpg') }}" alt="Aluminium Door Closer Body">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br>
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Door Closer Body</a>
                        </h4>
                        <span class="cat">Hardware Components</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Product 7 -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('project.details') }}">
                                <img src="{{ asset('images/resource/project1-2.jpg') }}" alt="Activa Foot Rest">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br>
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Activa Foot Rest</a>
                        </h4>
                        <span class="cat">Automotive Components</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- End Product Range Section -->

@endsection
