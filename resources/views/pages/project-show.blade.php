
@extends('layouts.app', ['header' => 'inner'])

@section('title', $project->title . ' | Castman Industries')
@section('page_title', 'Product Details')
@section('page_sub_title', 'Our Products')

@section('content')

@php
    $others = \App\Models\Gallery::where('status', true)
        ->where('id', '!=', $project->id)
        ->orderBy('sort_order')
        ->get();
@endphp

<!-- Project Details Start -->
<section class="project-details">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="project-details__top">
                    <div class="project-details__img">
                        <img src="{{ $project->image_url }}" alt="{{ $project->title }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="project-details__content-right">
                    <div class="project-details__details-box">
                        <div class="row">
                            <div class="col">
                                <p class="project-details__client">Date Added</p>
                                <h4 class="project-details__name">
                                    {{ $project->created_at->format('d F, Y') }}
                                </h4>
                            </div>

                            <div class="col">
                                <p class="project-details__client">Category</p>
                                <h4 class="project-details__name">
                                    {{ $project->category ?: 'Aluminium Components' }}
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="project-details__content">
            <div class="row">
                <div class="col-xl-12">
                    <div class="project-details__content-left">
                        <h3 class="mb-4 mt-5">{{ $project->title }}</h3>
                        {!! $project->content !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Project Details End -->


@if($others->count())
<!-- Related Products Section -->
<section class="project-section">
    <div class="auto-container">
        <div class="sec-title text-center light">
            <span class="sub-title">EXPLORE OUR PRODUCTS</span>
            <h2>More Aluminium Casting <br/>Products & Components</h2>
        </div>
    </div>

    <div class="outer-box">
        <div class="projects-carousel owl-carousel owl-theme default-dots">

            @foreach($others as $item)
                <!-- Project Block -->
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
                            </a>
                            <br />

                            <h4 class="title">
                                <a href="{{ route('project.show', $item->slug) }}">
                                    {{ $item->title }}
                                </a>
                            </h4>

                            <span class="cat">
                                {{ $item->category ?: 'Aluminium Components' }}
                            </span>
                        </div>

                        <div class="overlay-1"></div>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>
@endif
<!-- End Related Products Section -->

@endsection
