@extends('layouts.app')
@section('title', 'About Us')

@section('content')

<!-- About Intro -->
<section id="about-us" class="py-5" style="background-color: #E4F3F7;">
  <div class="container">
    <div class="about-box text-center mx-auto p-5">
      <h2 class="fw-bold mb-4 display-5">
        {!! __('about.title') !!}
      </h2>

      <p class="lead mx-auto" style="max-width: 800px;">
        {!! __('about.description', ['brand' => config('app.brand_name')]) !!}
      </p>
    </div>
  </div>
</section>




<!-- Vision & Mission -->
<section class="py-5">
  <div class="container">
    <div class="row g-4">

      <!-- Vision Statement -->
      <div class="col-md-6">
        <div class="card vision-card h-100 text-center p-5">
          <div class="ico-circle mb-3">
            <i class="bi bi-eye fs-1 text-primary"></i>
          </div>
          <h4 class="fw-bold mb-3">
            {{ __('about.vision_title') }}
          </h4>
          <p>
            {!! __('about.vision_description', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <!-- Mission Statement -->
      <div class="col-md-6">
        <div class="card mission-card h-100 text-center p-5">
          <div class="ico-circle mb-3">
            <i class="bi bi-flag fs-1 text-success"></i>
          </div>
          <h4 class="fw-bold mb-3">
            {{ __('about.mission_title') }}
          </h4>
          <p>
            {!! __('about.mission_description', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

    </div>
  </div>
</section>


@endsection
