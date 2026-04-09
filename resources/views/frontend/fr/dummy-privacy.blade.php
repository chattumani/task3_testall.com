@extends('layouts.header_component.app')
@section('content')

<section class="py-7 " style="background: linear-gradient(90deg, #f26522, #f28e22); min-height: 300px;">
  <div class="container d-flex flex-column justify-content-center align-items-center text-center text-white" style="min-height: 300px;">
    <h1 class="fw-bold display-4 mb-3">{{ __('privacy.title') }}</h1>
    <p class="lead mb-0">{{ __('privacy.subtitle') }}</p>
  </div>
</section>

<!-- Stylish Breadcrumb Section -->
<section class="py-3 bg-light border-top border-bottom">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
	   @php $currentLocale = request()->route('country') ?? 'en'; @endphp
        <li class="breadcrumb-item">
          <a href="{{ '/' . $currentLocale . '/' }}" 
             class="text-decoration-none text-muted fw-semibold">
             {{ __('privacy.breadcrumb_home') }}
          </a>
        </li>
       
        <li class="breadcrumb-item active fw-bold" aria-current="page">{{ __('privacy.breadcrumb_privacy') }}</li>
      </ol>
    </nav>
  </div>
</section>

<section class="py-6 bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">

        <div class="text-center mb-5">
          <h2 class="fw-bold text-dark display-5 lh-base animate__animated animate__fadeInDown">
            {{ __('privacy.heading_trading_journey', ['app' => config('app.website_title')]) }}
          </h2>
        </div>

        <div class="text-center mb-5">
          <img src="{{ asset('frontend/assets/fi/dist/images/article1.png') }}" 
               alt="{{ config('app.website_title') }} Trading" 
               class="img-fluid rounded-4 shadow-lg"
               style="max-width: 100%; height: auto;">
        </div>

        <div class="bg-white p-4 rounded-4 shadow-sm mb-4">
          <p class="fs-5 text-muted">{{ __('privacy.para_intro_1') }}</p>
          <p class="fs-5 text-muted">{{ __('privacy.para_intro_2', ['app' => config('app.website_title')]) }}</p>
        </div>

        <div class="bg-white p-4 rounded-4 shadow-sm mb-4">
          <h4 class="fw-bold text-dark mb-3">{{ __('privacy.explore_title', ['app' => config('app.website_title')]) }}</h4>
          <p class="fs-5 text-muted">{{ __('privacy.para_explore', ['app' => config('app.website_title')]) }}</p>
        </div>

        <div class="bg-white p-4 rounded-4 shadow-sm mb-4">
          <h4 class="fw-bold text-dark mb-3">{{ __('privacy.premier_platform_title', ['app' => config('app.website_title')]) }}</h4>
          <p class="fs-5 text-muted">{{ __('privacy.para_premier_1', ['app' => config('app.website_title')]) }}</p>
          <p class="fs-5 text-muted">{{ __('privacy.para_premier_2', ['app' => config('app.website_title')]) }}</p>
        </div>

        <div class="bg-white p-4 rounded-4 shadow-sm mb-4">
          <h3 class="fw-bold text-dark mb-3">{{ __('privacy.advantages_title', ['app' => config('app.website_title')]) }}</h3>
          <ul class="fs-5 text-muted mb-0 ps-3">
            <li>{{ __('privacy.advantage_1') }}</li>
            <li>{{ __('privacy.advantage_2') }}</li>
            <li>{{ __('privacy.advantage_3') }}</li>
            <li>{{ __('privacy.advantage_4') }}</li>
            <li>{{ __('privacy.advantage_5') }}</li>
            <li>{{ __('privacy.advantage_6') }}</li>
            <li>{{ __('privacy.advantage_7') }}</li>
            <li>{{ __('privacy.advantage_8') }}</li>
          </ul>
        </div>

        <div class="bg-white p-4 rounded-4 shadow-sm mb-4">
          <h3 class="fw-bold text-dark mb-3">{{ __('privacy.vision_title', ['app' => config('app.website_title')]) }}</h3>
          <p class="fs-5 text-muted">{{ __('privacy.para_vision', ['app' => config('app.website_title')]) }}</p>
        </div>

        <div class="bg-white p-4 rounded-4 shadow-sm mb-4">
          <h3 class="fw-bold text-dark mb-3">{{ __('privacy.enhance_portfolio_title', ['app' => config('app.website_title')]) }}</h3>
          <p class="fs-5 text-muted">{{ __('privacy.para_enhance_1', ['app' => config('app.website_title')]) }}</p>
          <p class="fs-5 text-muted mb-0">{{ __('privacy.para_enhance_2', ['app' => config('app.website_title')]) }}</p>
        </div>

      </div>
    </div>
  </div>
</section>

@endsection
