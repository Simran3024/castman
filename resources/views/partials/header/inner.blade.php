<!-- Main Header-->
<header class="main-header header-style-six style-two">
    <!-- Header Top -->
    <div class="header-top">
      <div class="inner-container">
        <div class="top-left">
          <ul class="social-icon-one light">
            <li><a href="#"><span class="fab fa-facebook-f"></span></a></li>
            <li><a href="#"><span class="fab fa-instagram"></span></a></li>
            <li><a href="#"><span class="fab fa-twitter"></span></a></li>
            <li><a href="#"><span class="fab fa-linkedin-in"></span></a></li>
          </ul>
        </div>
        <div class="top-center"> 
          <!-- Info List -->
          <ul class="list-style-one light">
            <li><i class="far fa-envelope"></i> <a href="mailto:needhelp@company.com">needhelp@company.com</a></li>
            <li><i class="far fa-map-marker"></i> 88 Broklyn Golden Street. New York</li>
          </ul>
        </div>
        <div class="top-right"> 
          <!-- Info List -->
          <ul class="list-style-one style-two light">
            <li><a href="#">Help</a></li>
            <li><a href="#">Support</a></li>
            <li><a href="#">Contact</a></li>
          </ul>
        </div>
      </div>
    </div>
    <!-- Header Top -->
        
    <div class="header-lower">
      <!-- Main box -->
      <div class="main-box">
        <div class="logo-box">
          <div class="logo">
            <a href="{{ route('home') }}" title=""><img src="{{ asset('images/logoo.png') }}" alt="" title=""></a>
          </div>
        </div>

        <div class="outer-box2">

	        <!--Nav Box-->
	        <div class="nav-outer">
	          <nav class="nav main-menu">
              @include('partials.header.menu')
	          </nav>
	        </div>
	        <!-- Main Menu End-->

	        <!-- Outer Box -->
	        <div class="outer-box">

	          <!-- Header Cart -->
	          <button class="ui-btn ui-btn search-btn">
	            <span class="icon lnr lnr-icon-search"></span>
	          </button>

	          <!-- Header Search -->
	          <button class="ui-btn ui-btn cart-btn">
	            <i class="icon lnr lnr-icon-cart"></i>
	            <span class="count">2</span>
	          </button>

	          <span class="divider"></span>

	          <!-- Info Btn -->
	          <a href="tel:11(0000)1111" class="info-btn-two style-two">
	            <i class="icon fa fa-phone"></i>
	            <small>Call Anytime</small>
	            <strong>11 ( 0000 ) 1111</strong>
	          </a>

	          <!-- Btn Box -->
	          <div class="btn-box style-two">
	            <a href="{{ route('contact') }}" class="theme-btn btn-style-one hvr-light bg-orange"><span class="btn-title">BOOKING NOW</span></a>
	          </div>
	              
	          <!-- Mobile Nav toggler -->
	          <div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
	        </div>
        </div>
      </div>
    </div>

    <!-- Mobile Menu  -->
	    <div class="mobile-menu">
	      <div class="menu-backdrop"></div>
	  
	      <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
	      <nav class="menu-box">
	        <div class="upper-box">
	          <div class="nav-logo"><a href="{{ route('home') }}"><img src="{{ asset('images/logoo.png') }}" alt="" title=""></a></div>
	          <div class="close-btn"><i class="icon fa fa-times"></i></div>
	        </div>
	  
	        <ul class="navigation clearfix">
	          <!--Keep This Empty / Menu will come through Javascript-->
	        </ul>
	        <ul class="contact-list-one">
	          <li>
	            <i class="icon lnr-icon-phone-handset"></i>
	            <span class="title">Call Now</span>
	            <div class="text"><a href="tel:+92880098670">+92 (8800) - 98670</a></div>
	          </li>
	          <li>
	            <i class="icon lnr-icon-envelope1"></i>
	            <span class="title">Send Email</span>
	            <div class="text"><a href="mailto:help@company.com">help@company.com</a></div>
	          </li>
	          <li>
	            <i class="icon lnr-icon-map-marker"></i>
	            <span class="title">Address</span>
	            <div class="text">66 Broklyant, New York India 3269</div>
	          </li>
	        </ul>
	  
	        <ul class="social-links">
	          <li><a href="#"><i class="fab fa-twitter"></i></a></li>
	          <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
	          <li><a href="#"><i class="fab fa-pinterest"></i></a></li>
	          <li><a href="#"><i class="fab fa-instagram"></i></a></li>
	        </ul>
	      </nav>
	    </div><!-- End Mobile Menu -->

    <!-- Header Search -->
    <div class="search-popup">
      <span class="search-back-drop"></span>
      <button class="close-search"><span class="fa fa-times"></span></button>
    
      <div class="search-inner">
        <form method="get" action="{{ route('home') }}">
          <div class="form-group">
            <input type="search" name="search-field" value="" placeholder="Search..." required="">
            <button type="submit"><i class="fa fa-search"></i></button>
          </div>
        </form>
      </div>
    </div>
    <!-- End Header Search -->

    <!-- Sticky Header  -->
    <div class="sticky-header">
      <div class="auto-container">
        <div class="inner-container">
          <!--Logo-->
          <div class="logo">
          <a href="{{ route('home') }}" title=""><img src="{{ asset('images/logoo.png') }}" alt="" title=""></a>
          </div>
      
          <!--Right Col-->
          <div class="nav-outer">
            <!-- Main Menu -->
            <nav class="main-menu">
              <div class="navbar-collapse show collapse clearfix">
                <ul class="navigation clearfix">
                  <!--Keep This Empty / Menu will come through Javascript-->
                </ul>
              </div>
            </nav><!-- Main Menu End-->

            <!--Mobile Navigation Toggler-->
            <div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
          </div>
        </div>
      </div>
    </div><!-- End Sticky Menu -->
  </header>