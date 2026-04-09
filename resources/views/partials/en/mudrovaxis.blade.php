<section id="mudrovaxis" class="mudrovaxis-en hero-en">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mock.png') }}"
             class="mudrovaxis-img-en img-fluid shadow-lg"
             alt="{{ config('app.brand_name') }} Trading">
      </div>

      <!-- Text Right -->
      <div class="col-md-6">
        <div class="mudrovaxis-card-en">
          <h3 class="mb-3 mudrovaxis-title-en">
            {!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}
          </h3>

          <p class="mudrovaxis-text-en">
            {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
          </p>
          <p class="mudrovaxis-text-en">
            {!! __('mudrovaxis.intro2') !!}
          </p>

          <h5 class="mudrovaxis-subtitle-en mt-4">
            {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
          </h5>

          <ul class="mudrovaxis-list-en mt-3">
            <li><i class="bi bi-check-circle-fill"></i> {{ __('mudrovaxis.attr1') }}</li>
            <li><i class="bi bi-check-circle-fill"></i> {{ __('mudrovaxis.attr2') }}</li>
            <li><i class="bi bi-check-circle-fill"></i> {{ __('mudrovaxis.attr3') }}</li>
          </ul>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>