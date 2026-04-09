<section id="mudrovaxis" class="theme-ph mudrovaxis-ph">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- IMAGE -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mockfil.png') }}" 
             class="mudrovaxis-ph-img img-fluid" 
             alt="{{ config('app.brand_name') }} Trading">
      </div>

      <!-- CONTENT -->
      <div class="col-md-6 mudrovaxis-ph-content">

        <h2 class="mudrovaxis-ph-title">
          {!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="mudrovaxis-ph-text">
          {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
        </p>
        <p class="mudrovaxis-ph-text">
          {!! __('mudrovaxis.intro2') !!}
        </p>

        <h5 class="mudrovaxis-ph-subtitle">
          {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <!-- POINTS -->
        <div class="mudrovaxis-ph-points">

          <div class="mudrovaxis-ph-point">
            <i class="bi bi-check-lg"></i>
            <span>{{ __('mudrovaxis.attr1') }}</span>
          </div>

          <div class="mudrovaxis-ph-point">
            <i class="bi bi-check-lg"></i>
            <span>{{ __('mudrovaxis.attr2') }}</span>
          </div>

          <div class="mudrovaxis-ph-point">
            <i class="bi bi-check-lg"></i>
            <span>{{ __('mudrovaxis.attr3') }}</span>
          </div>

        </div>

      </div>
    </div>
  </div>
</section>

<hr/>
