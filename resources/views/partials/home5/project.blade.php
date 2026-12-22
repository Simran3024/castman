<!-- Project Section -->
<section class="project-section-five">
    <div class="bg bg-image" style="background-image:url({{ asset('images/background/33.jpg') }});"></div>
    <div class="auto-container">
        <div class="sec-title text-center">
            <span class="sub-title">OUR SERVICES</span>
            <h2>We Delivered  Best <br />Results Services</h2>
        </div>

        <div class="carousel-outer">
            <!-- Prject Carousel -->
            <div class="projects-carousel-five owl-carousel owl-theme">
@if($dbProjects->count())
@foreach($dbProjects as $item)
                <!-- Project Block -->
                <div class="project-block-five">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="{{ $item->image_url }}" class="lightbox-image"><img src="{{ asset('images/resource/project5-1.jpg') }}" alt=""></a></figure>
                            <a href="{{ route('project.show', $item->slug) }}" class="icon"><i class="fa fa-long-arrow-alt-right"></i></a>
                        </div>
                        <div class="content-box">
                            <span class="cat">{{ $item->category }}</span>
                            <h4 class="title"><a href="{{ route('project.show', $item->slug) }}">{{ $item->title }}</a></h4>
                        </div>
                    </div>
                </div>
@endforeach
@else
                <!-- Project Block -->
                <div class="project-block-five">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="{{ asset('images/resource/project5-1.jpg') }}" class="lightbox-image"><img src="{{ asset('images/resource/project5-1.jpg') }}" alt=""></a></figure>
                            <a href="{{ route('project.details') }}" class="icon"><i class="fa fa-long-arrow-alt-right"></i></a>
                        </div>
                        <div class="content-box">
                            <span class="cat">Maintenance</span>
                            <h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
                        </div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block-five">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="{{ asset('images/resource/project5-2.jpg') }}" class="lightbox-image"><img src="{{ asset('images/resource/project5-2.jpg') }}" alt=""></a></figure>
                            <a href="{{ route('project.details') }}" class="icon"><i class="fa fa-long-arrow-alt-right"></i></a>
                        </div>
                        <div class="content-box">
                            <span class="cat">Maintenance</span>
                            <h4 class="title"><a href="{{ route('project.details') }}">Home Remodel</a></h4>
                        </div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block-five">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="{{ asset('images/resource/project5-5.jpg') }}" class="lightbox-image"><img src="{{ asset('images/resource/project5-3.jpg') }}" alt=""></a></figure>
                            <a href="{{ route('project.details') }}" class="icon"><i class="fa fa-long-arrow-alt-right"></i></a>
                        </div>
                        <div class="content-box">
                            <span class="cat">Maintenance</span>
                            <h4 class="title"><a href="{{ route('project.details') }}">Kitchen Remodel</a></h4>
                        </div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block-five">
                    <div class="inner-box">
                        <div class="image-box">
                            <figure class="image"><a href="{{ asset('images/resource/project5-4.jpg') }}" class="lightbox-image"><img src="{{ asset('images/resource/project5-4.jpg') }}" alt=""></a></figure>
                            <a href="{{ route('project.details') }}" class="icon"><i class="fa fa-long-arrow-alt-right"></i></a>
                        </div>
                        <div class="content-box">
                            <span class="cat">Maintenance</span>
                            <h4 class="title"><a href="{{ route('project.details') }}">Office Building</a></h4>
                        </div>
                    </div>
                </div>
@endif
            </div>
        </div>
        <div class="expert-info-box">
            <div class="image-box">
                <figure class="image"><img src="{{ asset('images/resource/expert1.jpg') }}" alt="Image"></figure>
                <i class="icon flaticon-037-capacitor"></i>
            </div>
            <div class="content-box">
                <h4 class="expert-title">Simplify your Electrician</h4>
                <div class="expert-text">A leader in electronics solutions since 2024</div>
            </div>
        </div>
    </div>
</section>
<!--End Project Section -->