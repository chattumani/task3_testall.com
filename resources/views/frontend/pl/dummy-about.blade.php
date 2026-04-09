@extends('layouts.header_component.app')
@section('content')
<section class="py-7 " style="background: linear-gradient(90deg, #f26522, #f28e22); min-height: 300px;">
  <div class="container d-flex flex-column justify-content-center align-items-center text-center text-white" style="min-height: 300px;">
    <h1 class="fw-bold display-4 mb-3">{{ __('about.title', ['title' => config('app.website_title')]) }}</h1>
    <p class="lead mb-0">{{ __('about.subtitle') }}</p>
  </div>
</section>

<section class="py-3 bg-light border-top border-bottom">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        @php $currentLocale = request()->route('country') ?? 'en'; @endphp
        <li class="breadcrumb-item">
          <a href="{{ '/' . $currentLocale . '/' }}" 
             class="text-decoration-none text-muted fw-semibold">
             {{ __('about.breadcrumb_home') }}
          </a>
        </li>
        <li class="breadcrumb-item active fw-bold" aria-current="page">
          {{ __('about.breadcrumb_about') }}
        </li>
      </ol>
    </nav>
  </div>
</section>

<section class="py-6 mt-5 bg-white">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <h2 class="fw-bold mb-4 text-dark lh-base display-5 text-center">
          {{ __('about.what_title', ['title' => config('app.website_title')]) }}
        </h2>

        <p class="fs-5 text-muted mb-4">{{ __('about.what_p1') }}</p>
        <p class="fs-5 text-muted mb-4">{{ __('about.what_p2') }}</p>
        <p class="fs-5 text-muted mb-4">{{ __('about.what_p3', ['title' => config('app.website_title')]) }}</p>
        <p class="fs-5 text-muted mb-4">{{ __('about.what_p4') }}</p>

        <div class="text-center mt-5">
          <a href="{{ '/' . $currentLocale . '/' }}" 
             class="btn btn-lg px-5 py-3 rounded-pill text-white shadow" 
             style="background-color: #f26522;">
            {{ __('about.cta_start') }}
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-6 mt-5 bg-white">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <h2 class="fw-bold mb-4 text-dark lh-base display-5 text-center">
          {{ __('about.team_title', ['title' => config('app.website_title')]) }}
        </h2>

        <p class="fs-5 text-muted mb-4">{{ __('about.team_p1', ['title' => config('app.website_title')]) }}</p>
        <p class="fs-5 text-muted mb-4">{{ __('about.team_p2', ['title' => config('app.website_title')]) }}</p>
        <p class="fs-5 text-muted mb-4">{{ __('about.team_p3') }}</p>
        
        <div class="text-center mt-5">
          <a href="{{ '/' . $currentLocale . '/' }}"  
             class="btn btn-lg px-5 py-3 rounded-pill text-white shadow" 
             style="background-color: #f26522;">
            {{ __('about.cta_join') }}
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
