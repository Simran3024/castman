<!-- News Section -->
<section class="news-section-two">
    <div class="auto-container">
        <div class="row">
            <div class="title-column col-xl-4 col-lg-4 col-md-12">
                <div class="inner-column">
                    <div class="sec-title">
                        <span class="sub-title">OUR BLOG</span>
                        <h2>Check Latest <br />Blog Post from <br />Blog List</h2>
                        <div class="text">With over four decades of experience providing solutions to large-scale enterprises throughout the globe, we offer end-to-end.</div>
                    </div>
                </div>
            </div>

            <div class="carousel-column col-xl-8 col-lg-8 col-md-12">
                <div class="carousel-outer">
                    <div class="news-carousel owl-carousel owl-theme default-dots">
                        
@if($dbBlogs->count())
@foreach($dbBlogs->take(12) as $item)
                        <!-- News Block -->
                        <div class="news-block wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="{{ route('news.show', $item->slug) }}"><img src="{{ $item->image_url }}" alt=""></a></figure>
                                    <span class="date"><b>{{ ($item->published_at ?? $item->created_at)->format('d') }}</b> {{ strtoupper(($item->published_at ?? $item->created_at)->format('M')) }}</span>
                                </div>
                                <div class="content-box">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user"></i> By {{ $item->author }}</li>
                                        <li><i class="fa fa-tag"></i> {{ $item->category ?: 'general' }}</li>
                                    </ul>
                                    <h4 class="title"><a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a></h4>
                                </div>
                                <div class="bottom-box">
                                    <a href="{{ route('news.show', $item->slug) }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
                                    <div class="comments"><i class="fa fa-comments"></i> (00)</div>
                                </div>
                            </div>
                        </div>
@endforeach
@else
                        <!-- News Block -->
                        <div class="news-block wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-1.jpg') }}" alt=""></a></figure>
                                    <span class="date"><b>12</b> OCT</span>
                                </div>
                                <div class="content-box">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user"></i> By admin</li>
                                        <li><i class="fa fa-tag"></i> electrical</li>
                                    </ul>
                                    <h4 class="title"><a href="{{ route('news.details') }}">Smart Home Wiring A Guide for Modern Electricians</a></h4>
                                </div>
                                <div class="bottom-box">
                                    <a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
                                    <div class="comments"><i class="fa fa-comments"></i> (05)</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- News Block -->
                        <div class="news-block wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-2.jpg') }}" alt=""></a></figure>
                                    <span class="date"><b>12</b> OCT</span>
                                </div>
                                <div class="content-box">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user"></i> By admin</li>
                                        <li><i class="fa fa-tag"></i> electrical</li>
                                    </ul>
                                    <h4 class="title"><a href="{{ route('news.details') }}">Emergency Electrical Repairs What You Need to Do</a></h4>
                                </div>
                                <div class="bottom-box">
                                    <a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
                                    <div class="comments"><i class="fa fa-comments"></i> (05)</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- News Block -->
                        <div class="news-block wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-3.jpg') }}" alt=""></a></figure>
                                    <span class="date"><b>12</b> OCT</span>
                                </div>
                                <div class="content-box">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user"></i> By admin</li>
                                        <li><i class="fa fa-tag"></i> electrical</li>
                                    </ul>
                                    <h4 class="title"><a href="{{ route('news.details') }}">Powering Up: Innovations in Electrical Technology</a></h4>
                                </div>
                                <div class="bottom-box">
                                    <a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
                                    <div class="comments"><i class="fa fa-comments"></i> (05)</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- News Block -->
                        <div class="news-block wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-1.jpg') }}" alt=""></a></figure>
                                    <span class="date"><b>12</b> OCT</span>
                                </div>
                                <div class="content-box">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user"></i> By admin</li>
                                        <li><i class="fa fa-tag"></i> electrical</li>
                                    </ul>
                                    <h4 class="title"><a href="{{ route('news.details') }}">Smart Home Wiring A Guide for Modern Electricians</a></h4>
                                </div>
                                <div class="bottom-box">
                                    <a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
                                    <div class="comments"><i class="fa fa-comments"></i> (05)</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- News Block -->
                        <div class="news-block wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-2.jpg') }}" alt=""></a></figure>
                                    <span class="date"><b>12</b> OCT</span>
                                </div>
                                <div class="content-box">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user"></i> By admin</li>
                                        <li><i class="fa fa-tag"></i> electrical</li>
                                    </ul>
                                    <h4 class="title"><a href="{{ route('news.details') }}">Emergency Electrical Repairs What You Need to Do</a></h4>
                                </div>
                                <div class="bottom-box">
                                    <a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
                                    <div class="comments"><i class="fa fa-comments"></i> (05)</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- News Block -->
                        <div class="news-block wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-3.jpg') }}" alt=""></a></figure>
                                    <span class="date"><b>12</b> OCT</span>
                                </div>
                                <div class="content-box">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user"></i> By admin</li>
                                        <li><i class="fa fa-tag"></i> electrical</li>
                                    </ul>
                                    <h4 class="title"><a href="{{ route('news.details') }}">Powering Up: Innovations in Electrical Technology</a></h4>
                                </div>
                                <div class="bottom-box">
                                    <a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
                                    <div class="comments"><i class="fa fa-comments"></i> (05)</div>
                                </div>
                            </div>
                        </div>

                        <!-- News Block -->
                        <div class="news-block wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-1.jpg') }}" alt=""></a></figure>
                                    <span class="date"><b>12</b> OCT</span>
                                </div>
                                <div class="content-box">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user"></i> By admin</li>
                                        <li><i class="fa fa-tag"></i> electrical</li>
                                    </ul>
                                    <h4 class="title"><a href="{{ route('news.details') }}">Smart Home Wiring A Guide for Modern Electricians</a></h4>
                                </div>
                                <div class="bottom-box">
                                    <a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
                                    <div class="comments"><i class="fa fa-comments"></i> (05)</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- News Block -->
                        <div class="news-block wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-2.jpg') }}" alt=""></a></figure>
                                    <span class="date"><b>12</b> OCT</span>
                                </div>
                                <div class="content-box">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user"></i> By admin</li>
                                        <li><i class="fa fa-tag"></i> electrical</li>
                                    </ul>
                                    <h4 class="title"><a href="{{ route('news.details') }}">Emergency Electrical Repairs What You Need to Do</a></h4>
                                </div>
                                <div class="bottom-box">
                                    <a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
                                    <div class="comments"><i class="fa fa-comments"></i> (05)</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- News Block -->
                        <div class="news-block wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-3.jpg') }}" alt=""></a></figure>
                                    <span class="date"><b>12</b> OCT</span>
                                </div>
                                <div class="content-box">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user"></i> By admin</li>
                                        <li><i class="fa fa-tag"></i> electrical</li>
                                    </ul>
                                    <h4 class="title"><a href="{{ route('news.details') }}">Powering Up: Innovations in Electrical Technology</a></h4>
                                </div>
                                <div class="bottom-box">
                                    <a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
                                    <div class="comments"><i class="fa fa-comments"></i> (05)</div>
                                </div>
                            </div>
                        </div>
                        <!-- News Block -->
                        <div class="news-block wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-1.jpg') }}" alt=""></a></figure>
                                    <span class="date"><b>12</b> OCT</span>
                                </div>
                                <div class="content-box">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user"></i> By admin</li>
                                        <li><i class="fa fa-tag"></i> electrical</li>
                                    </ul>
                                    <h4 class="title"><a href="{{ route('news.details') }}">Smart Home Wiring A Guide for Modern Electricians</a></h4>
                                </div>
                                <div class="bottom-box">
                                    <a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
                                    <div class="comments"><i class="fa fa-comments"></i> (05)</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- News Block -->
                        <div class="news-block wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-2.jpg') }}" alt=""></a></figure>
                                    <span class="date"><b>12</b> OCT</span>
                                </div>
                                <div class="content-box">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user"></i> By admin</li>
                                        <li><i class="fa fa-tag"></i> electrical</li>
                                    </ul>
                                    <h4 class="title"><a href="{{ route('news.details') }}">Emergency Electrical Repairs What You Need to Do</a></h4>
                                </div>
                                <div class="bottom-box">
                                    <a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
                                    <div class="comments"><i class="fa fa-comments"></i> (05)</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- News Block -->
                        <div class="news-block wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="{{ route('news.details') }}"><img src="{{ asset('images/resource/news-3.jpg') }}" alt=""></a></figure>
                                    <span class="date"><b>12</b> OCT</span>
                                </div>
                                <div class="content-box">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user"></i> By admin</li>
                                        <li><i class="fa fa-tag"></i> electrical</li>
                                    </ul>
                                    <h4 class="title"><a href="{{ route('news.details') }}">Powering Up: Innovations in Electrical Technology</a></h4>
                                </div>
                                <div class="bottom-box">
                                    <a href="{{ route('news.details') }}" class="read-more">READ MORE <i class="fa fa-long-arrow-alt-right"></i></a>
                                    <div class="comments"><i class="fa fa-comments"></i> (05)</div>
                                </div>
                            </div>
                        </div>
@endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End News Section -->