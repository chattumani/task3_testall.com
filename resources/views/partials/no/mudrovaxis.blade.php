<section class="hero-no py-5">
  <div class="container">
    <div class="row g-4 align-items-center">
      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mockno.png') }}" 
             class="mudrovaxis-img img-fluid" 
             alt="{{ config('app.brand_name') }} Trading">
      </div>

      <!-- Text Right -->
     <div class="col-md-6 mudrovaxis-no-content">

  <h3 class="mudrovaxis-no-heading">
    {!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}
  </h3>

  <p class="mudrovaxis-no-text">
    {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
  </p>

  <p class="mudrovaxis-no-text">
    {!! __('mudrovaxis.intro2') !!}
  </p>

  <h5 class="mudrovaxis-no-subtitle">
    {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
  </h5>

  <div class="mudrovaxis-no-features">
    <div class="mudrovaxis-no-item">
      <i class="bi bi-shield-check"></i>
      {{ __('mudrovaxis.attr1') }}
    </div>

    <div class="mudrovaxis-no-item">
      <i class="bi bi-ui-checks-grid"></i>
      {{ __('mudrovaxis.attr2') }}
    </div>

    <div class="mudrovaxis-no-item">
      <i class="bi bi-headset"></i>
      {{ __('mudrovaxis.attr3') }}
    </div>
  </div>

</div>

    </div>
  </div>
</section>
<hr class="hr-norway">