<section class="hero-fi mudrovaxis-fi-section">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mockfi.png') }}"
             class="mudrovaxis-fi-img img-fluid"
             alt="{{ config('app.brand_name') }} Trading">
      </div>

      <!-- Text Right -->
      <div class="col-md-6">
        <div class="mudrovaxis-fi-content">

          <h2 class="mudrovaxis-fi-title">
            {!! __('mudrovaxis.heading', [
              'brand' => '<span class="brand-fi-highlight">'.config('app.brand_name').'</span>'
            ]) !!}
          </h2>

          <p class="mudrovaxis-fi-text">
            {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
          </p>

          <p class="mudrovaxis-fi-text">
            {!! __('mudrovaxis.intro2') !!}
          </p>

          <h5 class="mudrovaxis-fi-subtitle">
            {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
          </h5>

          <ul class="mudrovaxis-fi-list">
            <li>{{ __('mudrovaxis.attr1') }}</li>
            <li>{{ __('mudrovaxis.attr2') }}</li>
            <li>{{ __('mudrovaxis.attr3') }}</li>
          </ul>

        </div>
      </div>

    </div>
  </div>
</section>

<hr/>