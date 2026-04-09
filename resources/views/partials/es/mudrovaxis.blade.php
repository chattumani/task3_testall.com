<section id="mudrovaxis" class="theme-es">
  <div class="container">
    <div class="row g-4 align-items-center">
      <!-- Image Left -->
      <div class="col-md-6 mudro-es-img-wrap">
        <img src="{{ asset('images/dashboard-mockes.png') }}" 
             class="mudro-es-img " 
             alt="{{ config('app.brand_name') }} Trading">
      </div>

      <!-- Text Right -->
   <div class="col-md-6 mudro-es-content">

  <h3>
    {!! __('mudrovaxis.heading', [
      'brand' => '<span>' . config('app.brand_name') . '</span>'
    ]) !!}
  </h3>

  <p>
    {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
  </p>

  <p>
    {!! __('mudrovaxis.intro2') !!}
  </p>

  <h5 class="mudro-es-subtitle">
    {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
  </h5>

  <div class="mudro-es-features">
    <div class="mudro-es-feature">
      <span class="mudro-es-icon">
        <i class="bi bi-check-lg"></i>
      </span>
      {{ __('mudrovaxis.attr1') }}
    </div>

    <div class="mudro-es-feature">
      <span class="mudro-es-icon">
        <i class="bi bi-check-lg"></i>
      </span>
      {{ __('mudrovaxis.attr2') }}
    </div>

    <div class="mudro-es-feature">
      <span class="mudro-es-icon">
        <i class="bi bi-check-lg"></i>
      </span>
      {{ __('mudrovaxis.attr3') }}
    </div>
  </div>

</div>

    </div>
  </div>
</section>
<hr/>
