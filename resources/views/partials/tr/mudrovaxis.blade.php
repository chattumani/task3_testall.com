<section id="mudrovaxis" class="tr-section">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Text -->
      <div class="col-md-6 text-white">
        <h3 class="tr-section-title">
          {!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="tr-section-text">
          {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
        </p>
        <p class="tr-section-text">
          {!! __('mudrovaxis.intro2') !!}
        </p>

        <h5 class="tr-section-subtitle">
          {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <div class="tr-feature-list">
          <div class="tr-feature-item">
            <span class="tr-feature-icon"><i class="bi bi-check-lg"></i></span>
            {{ __('mudrovaxis.attr1') }}
          </div>
          <div class="tr-feature-item">
            <span class="tr-feature-icon"><i class="bi bi-check-lg"></i></span>
            {{ __('mudrovaxis.attr2') }}
          </div>
          <div class="tr-feature-item">
            <span class="tr-feature-icon"><i class="bi bi-check-lg"></i></span>
            {{ __('mudrovaxis.attr3') }}
          </div>
        </div>
      </div>

      <!-- Image -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mocktr.png') }}"
             class="tr-mudrovaxis-img img-fluid"
             alt="{{ config('app.brand_name') }} Trading">
      </div>

    </div>
  </div>
</section>
<hr/>