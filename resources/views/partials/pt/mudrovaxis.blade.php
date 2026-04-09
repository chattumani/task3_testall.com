<section id="mudrovaxis" class="mudrovaxis-pt">
  <div class="container">
    <div class="row g-5 align-items-center mudrovaxis-card">

      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mockpt.png') }}" 
             class="mudrovaxis-img img-fluid" 
             alt="{{ config('app.brand_name') }} Trading">
      </div>

      <!-- Text Right -->
      <div class="col-md-6 text-content">
        <h3 class="section-title">
          {!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="section-text">
          {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
        </p>
        <p class="section-text">
          {!! __('mudrovaxis.intro2') !!}
        </p>

        <h5 class="section-subtitle">
          {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <ul class="feature-list">
          <li><i class="bi bi-shield-check"></i> {{ __('mudrovaxis.attr1') }}</li>
          <li><i class="bi bi-ui-checks-grid"></i> {{ __('mudrovaxis.attr2') }}</li>
          <li><i class="bi bi-headset"></i> {{ __('mudrovaxis.attr3') }}</li>
        </ul>
      </div>

    </div>
  </div>
</section>
<hr/>