<ul class="navigation">
    <li class="current dropdown">
        <a href="{{ route('home') }}">Home</a>
        <!-- <ul>
            <li><a href="{{ route('home') }}">Home page 01</a></li>
            <li><a href="{{ route('home.2') }}">Home page 02</a></li>
            <li><a href="{{ route('home.3') }}">Home page 03</a></li>
            <li><a href="{{ route('home.4') }}">Home page 04</a></li>
            <li><a href="{{ route('home.5') }}">Home page 05</a></li>
        </ul> -->
    </li>
      <li><a href="{{ route('about') }}">About</a></li>
            <li><a href="{{ route('shop') }}">Products</a></li>

    <!-- <li class="dropdown">
        <a href="#">Pages</a>
        <ul>
          
            <li class="dropdown">
                <a href="#">Team</a>
                <ul>
                    <li><a href="{{ route('team') }}">Team List</a></li>
                    <li><a href="{{ route('team.details') }}">Team Details</a></li>
                </ul>
            </li> -->
            <!-- <li class="dropdown"><a href="{{ route('shop') }}">Shop</a>
                <ul>
                
                <li><a href="{{ route('shop.sidebar') }}">Products with Sidebar</a></li>
                <li><a href="{{ route('shop.product') }}">Product Details</a></li>
                <li><a href="{{ route('cart') }}">Cart</a></li>
                <li><a href="{{ route('checkout') }}">Checkout</a></li>
                </ul>
            </li>
            <li><a href="{{ route('testimonials') }}">Testimonial</a></li>
            <li><a href="{{ route('pricing') }}">Pricing</a></li>
            <li><a href="{{ route('faq') }}">FAQ</a></li>
            <li><a href="{{ route('error.404') }}">Page 404</a></li> -->
        <!-- </ul>
    </li> -->
    <li class="dropdown">
        <a href="#">Services</a>
        <ul>
            <li><a href="{{ route('services') }}">Services</a></li>
            <li><a href="{{ route('service.details') }}">Services Details</a></li>
        </ul>
    </li>
    <!-- <li class="dropdown">
        <a href="#">Projects</a>
        <ul>
            <li><a href="{{ route('projects') }}">Projects List</a></li>
            <li><a href="{{ route('project.details') }}">Project Details</a></li>
        </ul>
    </li> -->
    <li class="dropdown">
        <a href="{{ route('news') }}">Blog</a>
      
    </li>
    <li><a href="{{ route('contact') }}">Contact</a></li>
</ul>
