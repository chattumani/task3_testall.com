<section id="mudrovaxis" class="hero-ko mt-5">
  <div class="container">
    <div class="row g-4 align-items-center">
      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mockko.png') }}" 
             class="mudrovaxis-img img-fluid" 
             alt="{{ config('app.brand_name') }} Trading">
      </div>

      <!-- Text Right -->
      <div class="col-md-6">
        <h3>{!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}</h3>

        <p>{!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}</p>
        <p>{!! __('mudrovaxis.intro2') !!}</p>

        <h5 class="mudrovaxis-subtitle">
          {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
        </h5>

      <div class="mudrovaxis-features">
  <div class="feature-item dot-style">
    <span class="dot-circle"></span>
    <span>{{ __('mudrovaxis.attr1') }}</span>
  </div>

  <div class="feature-item dot-style">
    <span class="dot-circle"></span>
    <span>{{ __('mudrovaxis.attr2') }}</span>
  </div>

  <div class="feature-item dot-style">
    <span class="dot-circle"></span>
    <span>{{ __('mudrovaxis.attr3') }}</span>
  </div>
</div>

      </div>
    </div>
  </div>
</section>
<hr/>