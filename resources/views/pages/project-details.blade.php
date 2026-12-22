
@extends('layouts.app', ['header' => 'inner'])

@section('title', 'Castman Industries | Product Details')
@section('page_title', 'Product Details')
@section('page_sub_title', 'Our Products')

@section('content')

<!-- Project Details Start -->
<section class="project-details">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="project-details__top">
                    <div class="project-details__img">
                        <img src="{{ asset('images/resource/project-details.jpg') }}" alt="Aluminium Die Casting Components">
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="project-details__content-right">
                    <div class="project-details__details-box">
                        <div class="row">
                            <div class="col">
                                <p class="project-details__client">Established</p>
                                <h4 class="project-details__name">Since 2009</h4>
                            </div>
                            <div class="col">
                                <p class="project-details__client">Specialization</p>
                                <h4 class="project-details__name">Aluminium Die Casting</h4>
                            </div>
                            <div class="col">
                                <p class="project-details__client">Industry</p>
                                <h4 class="project-details__name">Automotive & Industrial</h4>
                            </div>
                            <div class="col">
                                <p class="project-details__client">Location</p>
                                <h4 class="project-details__name">Ludhiana, Punjab</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="project-details__content">
            <div class="row">
                <div class="col-xl-12">
                    <div class="project-details__content-left">

                        <h3 class="mb-4 mt-5">Aluminium Casting & Industrial Components</h3>

                        <p>
                            Castman Industries is a Ludhiana-based manufacturer specializing in
                            aluminium pressure die casting, gravity die casting and aluminium
                            casting components. Since 2009, we have been serving the requirements
                            of automotive, electrical and industrial applications.
                        </p>

                        <p class="mb-5">
                            Our product range includes automotive parts, bicycle and cycle pedals,
                            bimetallic HT/LT components, dead end clamps, die moulds, door closer
                            bodies and other aluminium components. We focus on quality, customer
                            satisfaction and timely delivery while continuously working to improve
                            our products and processes.
                        </p>

                        <ul class="list-style-two mb-0">
                            <li><i class="fa fa-check-circle"></i> Aluminium Pressure Die Casting</li>
                            <li><i class="fa fa-check-circle"></i> Aluminium Gravity Die Casting</li>
                            <li><i class="fa fa-check-circle"></i> Components for Automotive Applications</li>
                            <li><i class="fa fa-check-circle"></i> Electrical and Industrial Components</li>
                        </ul>

                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="project-details__pagination-box">
                    <ul class="project-details__pagination list-unstyled clearfix">
                        <li class="next">
                            <div class="icon">
                                <a href="{{ route('project.details') }}" aria-label="Previous">
                                    <i class="lnr lnr-icon-arrow-left"></i>
                                </a>
                            </div>
                            <div class="content">Previous</div>
                        </li>

                        <li class="count"><a href="#"></a></li>
                        <li class="count"><a href="#"></a></li>
                        <li class="count"><a href="#"></a></li>
                        <li class="count"><a href="#"></a></li>

                        <li class="previous">
                            <div class="content">Next</div>
                            <div class="icon">
                                <a href="{{ route('project.details') }}" aria-label="Next">
                                    <i class="lnr lnr-icon-arrow-right"></i>
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Project Details End -->


<!-- Related Products Section -->
<section class="project-section">
    <div class="auto-container">
        <div class="sec-title text-center light">
            <span class="sub-title">OUR PRODUCT RANGE</span>
            <h2>Precision Aluminium Components <br/>For Diverse Industries</h2>
        </div>
    </div>

    <div class="outer-box">
        <div class="projects-carousel owl-carousel owl-theme default-dots">

            @php
                $products = [
                    ['title' => 'Activa Foot Rest', 'category' => 'Automotive Components', 'image' => 'project1-1.jpg'],
                    ['title' => 'Auto Parts', 'category' => 'Automotive Components', 'image' => 'project1-2.jpg'],
                    ['title' => 'Bicycle Pedal', 'category' => 'Aluminium Components', 'image' => 'project1-3.jpg'],
                    ['title' => 'Bimetallic HT/LT', 'category' => 'Electrical Components', 'image' => 'project1-4.jpg'],
                    ['title' => 'Cycle Pedal', 'category' => 'Aluminium Components', 'image' => 'project1-5.jpg'],
                    ['title' => 'Dead End Clamp', 'category' => 'Electrical Components', 'image' => 'project1-3.jpg'],
                    ['title' => 'Die Mould', 'category' => 'Industrial Components', 'image' => 'project1-1.jpg'],
                    ['title' => 'Door Closer Body', 'category' => 'Hardware Components', 'image' => 'project1-2.jpg'],
                ];
            @endphp

            @foreach($products as $item)
                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image">
                                <a href="{{ route('project.details') }}">
                                    <img src="{{ asset('images/resource/' . $item['image']) }}" alt="{{ $item['title'] }}">
                                </a>
                            </figure>
                        </div>

                        <div class="content-box">
                            <a href="{{ route('project.details') }}" class="theme-btn read-more">
                                <i class="fa far fa-arrow-up"></i>
                            </a>
                            <br />

                            <h4 class="title">
                                <a href="{{ route('project.details') }}">{{ $item['title'] }}</a>
                            </h4>

                            <span class="cat">{{ $item['category'] }}</span>
                        </div>

                        <div class="overlay-1"></div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>
<!-- End Related Products Section -->

@endsection
