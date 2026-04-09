@extends('layouts.header_component.app')
@section('content')
<section class="py-6 mt-5 bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-white">
          <h1 class="fw-bold text-center text-primary mb-4">
            <u>{{ __('terms.title') }}</u>
          </h1>

          <div class="text-secondary fs-6 lh-lg">

            <h5 class="fw-semibold mt-4">{{ __('terms.intro_heading') }}</h5>
            <p><strong>1.1.</strong> {{ __('terms.intro_p1', ['website' => config('app.website_title')]) }}</p>
            <p>{{ __('terms.intro_contact') }} <a href="#" class="text-decoration-underline"></a>.</p>
            <p><strong>1.2.</strong> {{ __('terms.intro_p2', ['website' => config('app.website_title')]) }}</p>
            <p><strong>1.3.</strong> {{ __('terms.intro_p3', ['website' => config('app.website_title')]) }}</p>
            <p>{{ __('terms.intro_privacy') }}</p>

            <h5 class="fw-semibold mt-4">{{ __('terms.offers_heading') }}</h5>
            <p><strong>2.1.</strong> {{ __('terms.offers_p1', ['website' => config('app.website_title')]) }}</p>
            <p><strong>2.2.</strong> {{ __('terms.offers_p2') }}</p>

            <h5 class="fw-semibold mt-4">{{ __('terms.requirements_heading') }}</h5>
            <ul class="list-unstyled ps-3">
              <li>• {{ __('terms.req_18') }}</li>
              <li>• {{ __('terms.req_legal') }}</li>
              <li>• {{ __('terms.req_jurisdiction') }}</li>
            </ul>

            <h5 class="fw-semibold mt-4">{{ __('terms.geo_heading') }}</h5>
            <p>{{ __('terms.geo_p1') }}</p>

            <h5 class="fw-semibold mt-4">{{ __('terms.restrict_heading') }}</h5>
            <p>{{ __('terms.restrict_p1') }}</p>

            <h5 class="fw-semibold mt-4">{{ __('terms.ownership_heading') }}</h5>
            <p>{{ __('terms.ownership_p1', ['website' => config('app.website_title')]) }}</p>

            <h5 class="fw-semibold mt-4">{{ __('terms.liability_heading') }}</h5>
            <p>{{ __('terms.liability_p1', ['website' => config('app.website_title')]) }}</p>

            <h5 class="fw-semibold mt-4">{{ __('terms.thirdparty_heading') }}</h5>
            <p>{{ __('terms.thirdparty_p1', ['website' => config('app.website_title')]) }}</p>

            <h5 class="fw-semibold mt-4">{{ __('terms.links_heading') }}</h5>
            <p>{{ __('terms.links_p1', ['website' => config('app.website_title')]) }}</p>

            <h5 class="fw-semibold mt-4">{{ __('terms.general_heading') }}</h5>
            <ul class="ps-3">
              <li><strong>10.1.</strong> {{ __('terms.general_1') }}</li>
              <li><strong>10.2.</strong> {{ __('terms.general_2') }}</li>
              <li><strong>10.3.</strong> {{ __('terms.general_3') }}</li>
              <li><strong>10.4.</strong> {{ __('terms.general_4') }}</li>
              <li><strong>10.5.</strong> {{ __('terms.general_5') }}</li>
              <li><strong>10.6.</strong> {{ __('terms.general_6') }}</li>
              <li><strong>10.7.</strong> {{ __('terms.general_7', ['website' => config('app.website_title')]) }}</li>
              <li><strong>10.8.</strong> {{ __('terms.general_8') }}</li>
              <li><strong>10.9.</strong> {{ __('terms.general_9') }}</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
