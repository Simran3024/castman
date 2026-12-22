<!-- Project Section -->
<section class="project-section two">
    <div class="auto-container">
        <div class="sec-title text-center">
            <span class="sub-title">OUR PORTFOLIO</span>
            <h2>We delivered results for <br />industry leaders</h2>
        </div>
    </div>
    <div class="outer-box">
        <div class="projects-carousel owl-carousel owl-theme default-dots">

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
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-1.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-2.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Power Install</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-3.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">General Electrician</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-4.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-5.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Power Install</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-1.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-2.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Power Install</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-3.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">General Electrician</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-4.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-5.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Power Install</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-1.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-2.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Power Install</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-3.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">General Electrician</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-4.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-5.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Power Install</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-1.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-2.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Power Install</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-3.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">General Electrician</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-4.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Wiring Solutions</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>

            <!-- Project Block -->
            <div class="project-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image"><a href="{{ route('project.details') }}"><img src="{{ asset('images/resource/project2-5.jpg') }}" alt="Image"></a></figure>
                    </div>
                    <div class="content-box">
                        <a href="{{ route('project.details') }}" class="theme-btn read-more"><i class="fa far fa-arrow-up"></i></a><br />
                        <h4 class="title"><a href="{{ route('project.details') }}">Power Install</a></h4>
                        <span class="cat">Electrical Company</span>
                    </div>
                    <div class="overlay-1"></div>
                </div>
            </div>
@endif
        </div>
    </div>
</section>
<!-- End Project Section -->