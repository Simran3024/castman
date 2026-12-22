
<!-- Product Range / Project Section -->
<section class="project-section">
    <div class="auto-container">
        <div class="sec-title text-center light">
            <span class="sub-title">OUR PRODUCT RANGE</span>
            <h2>Precision Aluminium Components <br/>For Diverse Industries</h2>
        </div>
    </div>

    <div class="outer-box">
        <div class="projects-carousel owl-carousel owl-theme default-dots">

@if($dbProjects->count())
@foreach($dbProjects as $item)
            <!-- Product Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('project.show', $item->slug) }}">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.show', $item->slug) }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br />
                        <h4 class="title">
                            <a href="{{ route('project.show', $item->slug) }}">{{ $item->title }}</a>
                        </h4>
                        <span class="cat">{{ $item->category }}</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>
@endforeach
@else

            <!-- Product 1 -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('project.details') }}">
                                <img src="{{ asset('images/resource/project1-1.jpg') }}" alt="Activa Foot Rest">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br />
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Activa Foot Rest</a>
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
                                <img src="{{ asset('images/resource/project1-2.jpg') }}" alt="Aluminium Auto Parts">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br />
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Auto Parts</a>
                        </h4>
                        <span class="cat">Automotive Components</span>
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
                                <img src="{{ asset('images/resource/project1-3.jpg') }}" alt="Bicycle Pedal">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br />
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Bicycle Pedal</a>
                        </h4>
                        <span class="cat">Aluminium Components</span>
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
                                <img src="{{ asset('images/resource/project1-4.jpg') }}" alt="Bimetallic HT LT Components">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br />
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Bimetallic HT/LT</a>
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
                                <img src="{{ asset('images/resource/project1-5.jpg') }}" alt="Cycle Pedal">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br />
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Cycle Pedal</a>
                        </h4>
                        <span class="cat">Aluminium Components</span>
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
                                <img src="{{ asset('images/resource/project1-1.jpg') }}" alt="Aluminium Dead End Clamp">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br />
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Dead End Clamp</a>
                        </h4>
                        <span class="cat">Electrical Components</span>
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
                                <img src="{{ asset('images/resource/project1-2.jpg') }}" alt="Aluminium Die Mould">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br />
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Die Mould</a>
                        </h4>
                        <span class="cat">Industrial Components</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Product 8 -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('project.details') }}">
                                <img src="{{ asset('images/resource/project1-3.jpg') }}" alt="Door Closer Body">
                            </a>
                        </figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more">
                            <i class="fa far fa-arrow-up"></i>
                        </a><br />
                        <h4 class="title">
                            <a href="{{ route('project.details') }}">Door Closer Body</a>
                        </h4>
                        <span class="cat">Hardware Components</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

@endif
        </div>
    </div>
</section>
<!-- End Product Range Section -->
