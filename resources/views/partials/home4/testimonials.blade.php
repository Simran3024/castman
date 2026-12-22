<!-- Testimonial Section -->
<section class="testimonial-section-two style-four">
    <div class="auto-container">
        <div class="sec-title text-center light">
            <span class="sub-title">TESTIMONIALS</span>
            <h2>What Our Client <br />Say about us</h2>
        </div>
        <div class="carousel-outer">
            <div class="testimonial-carousel-three owl-carousel owl-theme default-dots">
                
@if($dbTestimonials->count())
@foreach($dbTestimonials as $item)
            <!-- Testimonial Block -->
            <div class="testimonial-block-two">
                <div class="inner-box">
                <div class="image-box">
                    @if($item->image_url)<figure class="thumb"><img src="{{ $item->image_url }}" alt="Image"></figure>@endif
                </div>
                <div class="content-box">
                    <h4 class="reason">Great Service</h4>
                    <div class="rating">@for($i = 0; $i < $item->rating; $i++)<i class="fa fa-star"></i>@endfor</div>
                    <div class="text">{{ $item->message }}</div>
                    <h6 class="name">{{ $item->name }}</h6>
                    <span class="designation">{{ $item->designation }}</span>
                </div>
                </div>
            </div>
@endforeach
@else
            <!-- Testimonial Block -->
            <div class="testimonial-block-two">
                <div class="inner-box">
                <div class="image-box">
                    <figure class="thumb"><img src="{{ asset('images/resource/testi2-1.jpg') }}" alt="Image"></figure>
                </div>
                <div class="content-box">
                    <h4 class="reason">Great Service</h4>
                    <div class="rating"> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> </div>
                    <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                    <h6 class="name">Mark Wooden</h6>
                    <span class="designation">Admin</span>
                </div>
                </div>
            </div>
                
            <!-- Testimonial Block -->
            <div class="testimonial-block-two">
                <div class="inner-box">
                <div class="image-box">
                    <figure class="thumb"><img src="{{ asset('images/resource/testi2-2.jpg') }}" alt="Image"></figure>
                </div>
                <div class="content-box">
                    <h4 class="reason">Great Service</h4>
                    <div class="rating"> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> </div>
                    <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                    <h6 class="name">Mark Wooden</h6>
                    <span class="designation">Admin</span>
                </div>
                </div>
            </div>
                
            <!-- Testimonial Block -->
            <div class="testimonial-block-two">
                <div class="inner-box">
                <div class="image-box">
                    <figure class="thumb"><img src="{{ asset('images/resource/testi2-1.jpg') }}" alt="Image"></figure>
                </div>
                <div class="content-box">
                    <h4 class="reason">Great Service</h4>
                    <div class="rating"> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> </div>
                    <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                    <h6 class="name">Mark Wooden</h6>
                    <span class="designation">Admin</span>
                </div>
                </div>
            </div>
                
            <!-- Testimonial Block -->
            <div class="testimonial-block-two">
                <div class="inner-box">
                <div class="image-box">
                    <figure class="thumb"><img src="{{ asset('images/resource/testi2-2.jpg') }}" alt="Image"></figure>
                </div>
                <div class="content-box">
                    <h4 class="reason">Great Service</h4>
                    <div class="rating"> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> </div>
                    <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                    <h6 class="name">Mark Wooden</h6>
                    <span class="designation">Admin</span>
                </div>
                </div>
            </div>
                
            <!-- Testimonial Block -->
            <div class="testimonial-block-two">
                <div class="inner-box">
                <div class="image-box">
                    <figure class="thumb"><img src="{{ asset('images/resource/testi2-1.jpg') }}" alt="Image"></figure>
                </div>
                <div class="content-box">
                    <h4 class="reason">Great Service</h4>
                    <div class="rating"> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> </div>
                    <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                    <h6 class="name">Mark Wooden</h6>
                    <span class="designation">Admin</span>
                </div>
                </div>
            </div>
                
            <!-- Testimonial Block -->
            <div class="testimonial-block-two">
                <div class="inner-box">
                <div class="image-box">
                    <figure class="thumb"><img src="{{ asset('images/resource/testi2-2.jpg') }}" alt="Image"></figure>
                </div>
                <div class="content-box">
                    <h4 class="reason">Great Service</h4>
                    <div class="rating"> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> </div>
                    <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                    <h6 class="name">Mark Wooden</h6>
                    <span class="designation">Admin</span>
                </div>
                </div>
            </div>
                
            <!-- Testimonial Block -->
            <div class="testimonial-block-two">
                <div class="inner-box">
                <div class="image-box">
                    <figure class="thumb"><img src="{{ asset('images/resource/testi2-1.jpg') }}" alt="Image"></figure>
                </div>
                <div class="content-box">
                    <h4 class="reason">Great Service</h4>
                    <div class="rating"> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> </div>
                    <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                    <h6 class="name">Mark Wooden</h6>
                    <span class="designation">Admin</span>
                </div>
                </div>
            </div>
                
            <!-- Testimonial Block -->
            <div class="testimonial-block-two">
                <div class="inner-box">
                <div class="image-box">
                    <figure class="thumb"><img src="{{ asset('images/resource/testi2-2.jpg') }}" alt="Image"></figure>
                </div>
                <div class="content-box">
                    <h4 class="reason">Great Service</h4>
                    <div class="rating"> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i class="fa fa-star"></i> </div>
                    <div class="text">Build and implement innovative, profitable and sustainable products and services that help</div>
                    <h6 class="name">Mark Wooden</h6>
                    <span class="designation">Admin</span>
                </div>
                </div>
            </div>
@endif
            </div>
        </div>
    </div>
</section>
<!-- End Testimonial Section -->