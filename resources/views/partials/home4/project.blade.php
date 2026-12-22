<!-- Project Section Three-->
<section class="project-section-three">
    <div class="bg bg-image" style="background-image:url({{ asset('images/background/29.jpg') }});"></div>
    <div class="auto-container">
        <div class="sec-title light">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="sub-title">OUR BENIFITIES</span>
                    <h2>Recently Completed <br />Projects</h2>
                </div>
                <div class="col-lg-5">
                    <div class="text">Lorem ipsum dolor sit amet consectetur adipiscing elit velit convallis enim vestibulum sagittis sapien ac inceptos eget sociosqu volutpat integer sem curae nisl magnis montes eros et parturient.</div>
                </div>
            </div>
        </div>

        <div class="carousel-outer">
            <!-- Prject Carousel -->
            <div class="projects-carousel-six owl-carousel owl-theme default-dots">

@if($dbProjects->count())
@foreach($dbProjects as $item)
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
@endforeach
@else
                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project4-1.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
                        <span class="cat">Electrica Company</span>
                    </div>
                    <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project4-2.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
                        <span class="cat">Electrica Company</span>
                    </div>
                    <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project4-3.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
                        <span class="cat">Electrica Company</span>
                    </div>
                    <div class="overlay-1"></div>
                    </div>
                </div>

                <!-- Project Block -->
                <div class="project-block">
                    <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project4-4.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
                        <span class="cat">Electrica Company</span>
                    </div>
                    <div class="overlay-1"></div>
                    </div>
                </div>
@endif
            </div>
        </div>
    </div>
</section>
<!--End Project Section Three-->