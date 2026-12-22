<!-- Contact Section -->
<section class="contact-section-seven pb-0">
    <div class="contact6"></div>
    <div class="auto-container">
        <div class="row align-items-center">

            <!-- Image Column -->
            <div class="image-column col-lg-6 col-md-12">
                <div class="inner-column">
                    <figure class="image"><img src="{{ asset('images/resource/contact7.jpg') }}" alt=""></figure>
                    <div class="experience">
                        <div class="inner">
                            <i class="icon flaticon-032-glove"></i>
                            <div class="text">Your Innovation, Our Precision <br/>Precision Electronics  for You</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Column -->
            <div class="form-column col-lg-6 col-md-12 col-sm-12">
                <div class="inner-column">
                    <!-- Contact Form -->
                    <div class="contact-form-seven wow fadeInLeft">
                        <div class="sec-title light">
                            <span class="sub-title">CONTACT US</span>
                            <h2>Contact Us Let’s Talk Your Any Query.</h2>
                        </div>

                        <!--Contact Form-->
                        <form id="contact_form" name="contact_form" class="" action="{{ route('contact.send') }}" method="post">
@csrf
                            <div class="row">
                                <div class="col-sm-6 form-group">
                                    <div class="">
                                        <input name="form_name" class="form-control required" type="text" placeholder="Full Name*">
                                    </div>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <div class="">
                                        <input name="form_email" class="form-control required email" type="email" placeholder="Email">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6 form-group">
                                    <div class="">
                                        <input name="form_company" class="form-control required" type="text" placeholder="Company">
                                    </div>
                                </div>
                                <div class="col-sm-6 form-group">
                                    <div class="">
                                        <input name="form_address" class="form-control" type="text" placeholder="Address">
                                    </div>
                                </div>
                            </div>
                            <div class=" form-group">
                                <textarea name="form_message" class="form-control required" rows="7" placeholder="Message"></textarea>
                            </div>
                            <div class="">
                                <input name="form_botcheck" class="form-control" type="hidden" value="" />
                                <button type="submit" class="theme-btn btn-style-one bg-light w-100" data-loading-text="Please wait..."><span class="btn-title">SUBMIT REQUEST</span></button>
                            </div>
                        </form>
                    </div>
                    <!--End Contact Form -->

                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Contact Info Section -->