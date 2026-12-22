<!-- Testimonial Section -->
<section class="testimonial-section">
    <div class="bg bg-image" style="background-image: url({{ asset('images/background/5.jpg') }})"></div>
    <div class="testimonial-overlay">
        <div class="shape-5 bounce-y"></div>
        <div class="auto-container">
            <div class="sec-title text-center">
                <span class="sub-title">OUR TESTIMONIALS</span>
                <h2>Professional,Reliable<br/> & Cost Effective</h2>
            </div>
            <div class="carousel-outer">
                <div class="testimonial-carousel owl-carousel owl-theme default-dots">

@if($dbTestimonials->count())
@foreach($dbTestimonials as $item)
                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            @if($item->image_url)<figure class="thumb"><img src="{{ $item->image_url }}" alt="Image"></figure>@endif
                            <h5 class="reason">{{ $item->reason }}</h5>
                            <div class="rating">@for($i = 0; $i < $item->rating; $i++)<i class="fa fa-star"></i>@endfor</div>
                            <div class="text">{{ $item->message }}</div>
                            <div class="info-box">
                                <h6 class="name">{{ $item->name }}</h6>
                                <span class="designation">{{ $item->designation }}</span>
                            </div>
                            <div class="icon-quote-2"></div>
                        </div>
                    </div>
@endforeach
@else
                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            <figure class="thumb"><img src="{{ asset('images/resource/testi1-1.jpg') }}" alt="Image"></figure>
                            <h5 class="reason">Great Service</h5>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                            <div class="info-box">
                                <h6 class="name">Mark Wooden</h6>
                                <span class="designation">Admin</span>
                            </div>
                            <div class="icon-quote-2"></div>
                        </div>
                    </div>

                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            <figure class="thumb"><img src="{{ asset('images/resource/testi1-2.jpg') }}" alt="Image"></figure>
                            <h5 class="reason">Great Service</h5>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                            <div class="info-box">
                                <h6 class="name">Dolis Uperesy</h6>
                                <span class="designation">CEO, Electrica</span>
                            </div>
                            <div class="icon-quote-2"></div>
                        </div>
                    </div>

                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            <figure class="thumb"><img src="{{ asset('images/resource/testi1-3.jpg') }}" alt="Image"></figure>
                            <h5 class="reason">Great Service</h5>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                            <div class="info-box">
                                <h6 class="name">Ronal Bryan</h6>
                                <span class="designation">CEO, Electrica</span>
                            </div>
                            <div class="icon-quote-2"></div>
                        </div>
                    </div>

                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            <figure class="thumb"><img src="{{ asset('images/resource/testi1-1.jpg') }}" alt="Image"></figure>
                            <h5 class="reason">Great Service</h5>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                            <div class="info-box">
                                <h6 class="name">Mark Wooden</h6>
                                <span class="designation">Admin</span>
                            </div>
                            <div class="icon-quote-2"></div>
                        </div>
                    </div>

                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            <figure class="thumb"><img src="{{ asset('images/resource/testi1-2.jpg') }}" alt="Image"></figure>
                            <h5 class="reason">Great Service</h5>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                            <div class="info-box">
                                <h6 class="name">Dolis Uperesy</h6>
                                <span class="designation">CEO, Electrica</span>
                            </div>
                            <div class="icon-quote-2"></div>
                        </div>
                    </div>

                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            <figure class="thumb"><img src="{{ asset('images/resource/testi1-3.jpg') }}" alt="Image"></figure>
                            <h5 class="reason">Great Service</h5>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                            <div class="info-box">
                                <h6 class="name">Ronal Bryan</h6>
                                <span class="designation">CEO, Electrica</span>
                            </div>
                            <div class="icon-quote-2"></div>
                        </div>
                    </div>

                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            <figure class="thumb"><img src="{{ asset('images/resource/testi1-1.jpg') }}" alt="Image"></figure>
                            <h5 class="reason">Great Service</h5>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                            <div class="info-box">
                                <h6 class="name">Mark Wooden</h6>
                                <span class="designation">Admin</span>
                            </div>
                            <div class="icon-quote-2"></div>
                        </div>
                    </div>

                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            <figure class="thumb"><img src="{{ asset('images/resource/testi1-2.jpg') }}" alt="Image"></figure>
                            <h5 class="reason">Great Service</h5>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                            <div class="info-box">
                                <h6 class="name">Dolis Uperesy</h6>
                                <span class="designation">CEO, Electrica</span>
                            </div>
                            <div class="icon-quote-2"></div>
                        </div>
                    </div>

                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            <figure class="thumb"><img src="{{ asset('images/resource/testi1-3.jpg') }}" alt="Image"></figure>
                            <h5 class="reason">Great Service</h5>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                            <div class="info-box">
                                <h6 class="name">Ronal Bryan</h6>
                                <span class="designation">CEO, Electrica</span>
                            </div>
                            <div class="icon-quote-2"></div>
                        </div>
                    </div>

                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            <figure class="thumb"><img src="{{ asset('images/resource/testi1-1.jpg') }}" alt="Image"></figure>
                            <h5 class="reason">Great Service</h5>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                            <div class="info-box">
                                <h6 class="name">Mark Wooden</h6>
                                <span class="designation">Admin</span>
                            </div>
                            <div class="icon-quote-2"></div>
                        </div>
                    </div>

                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            <figure class="thumb"><img src="{{ asset('images/resource/testi1-2.jpg') }}" alt="Image"></figure>
                            <h5 class="reason">Great Service</h5>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                            <div class="info-box">
                                <h6 class="name">Dolis Uperesy</h6>
                                <span class="designation">CEO, Electrica</span>
                            </div>
                            <div class="icon-quote-2"></div>
                        </div>
                    </div>

                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">
                            <figure class="thumb"><img src="{{ asset('images/resource/testi1-3.jpg') }}" alt="Image"></figure>
                            <h5 class="reason">Great Service</h5>
                            <div class="rating">
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                            <div class="info-box">
                                <h6 class="name">Ronal Bryan</h6>
                                <span class="designation">CEO, Electrica</span>
                            </div>
                            <div class="icon-quote-2"></div>
                        </div>
                    </div>
@endif
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Testimonial Section -->