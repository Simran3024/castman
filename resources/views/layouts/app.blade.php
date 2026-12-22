<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<title>@yield('title', 'Electrica - Electrician & Electronics')</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- Stylesheets -->
<link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
<link href="{{ asset('css/app.bundle.css') }}" rel="stylesheet">
<link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">
<link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/x-icon">

<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<!--[if lt IE 9]><script src="{{ asset('js/html5shiv.js') }}"></script><![endif]-->
<!--[if lt IE 9]><script src="{{ asset('js/respond.js') }}"></script><![endif]-->
@stack('styles')
</head>

<body>
<div class="page-wrapper">
@include('partials.preloader')

@if(($header ?? 'inner'))
@include('partials.header.' . ($header ?? 'inner'))
@endif

@hasSection('page_title')
@include('partials.page-title')
@endif

@yield('content')

@if(($footer ?? true))
@include('partials.footer')
@endif
</div><!-- End Page Wrapper -->

<!-- Scroll To Top -->
<div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-up"></span></div>

@include('partials.scripts')
@stack('scripts')
</body>
</html>
