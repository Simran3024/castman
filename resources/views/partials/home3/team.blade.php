
<!-- Team Section -->
<section class="team-section">
    <div class="bg bg-image" style="background-image: url({{ asset('images/background/25.jpg') }});"></div>

    <div class="auto-container">
        <div class="sec-title text-center">
            <span class="sub-title">OUR LEADERSHIP</span>
            <h2>Experienced Leadership <br /> & Manufacturing Excellence</h2>
        </div>

        <div class="team-carousel owl-carousel owl-theme">

            <!-- Team Block 1 -->
            <div class="team-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('team.details') }}">
                                <img src="{{ asset('images/resource/team1-1.jpg') }}" alt="Mr. Rohit Gupta - Proprietor, Castman Industries">
                            </a>
                        </figure>

                        <div class="info-box">
                            <h4 class="name">
                                <a href="{{ route('team.details') }}">Mr. Rohit Gupta</a>
                            </h4>
                            <span class="designation">Proprietor</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Block 2 -->
            <div class="team-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('team.details') }}">
                                <img src="{{ asset('images/resource/team1-2.jpg') }}" alt="Aluminium Casting Expertise">
                            </a>
                        </figure>
                    </div>

                    <div class="info-box">
                        <h4 class="name">
                            <a href="{{ route('team.details') }}">Casting Expertise</a>
                        </h4>
                        <span class="designation">Aluminium Die Casting</span>
                    </div>
                </div>
            </div>

            <!-- Team Block 3 -->
            <div class="team-block">
                <div class="inner-box">
                    <div class="image-box">
                        <figure class="image">
                            <a href="{{ route('team.details') }}">
                                <img src="{{ asset('images/resource/team1-3.jpg') }}" alt="Quality Focus at Castman Industries">
                            </a>
                        </figure>
                    </div>

                    <div class="info-box">
                        <h4 class="name">
                            <a href="{{ route('team.details') }}">Quality Commitment</a>
                        </h4>
                        <span class="designation">Quality & Customer Satisfaction</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- End Team Section -->
