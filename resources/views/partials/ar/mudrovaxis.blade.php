<section id="mudrovaxis" class="mudrovaxis-section py-5 mt-5">
  <div class="container">
    <div class="row g-4 align-items-center">
      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mockar.png') }}" 
             class="mudrovaxis-img img-fluid" 
             alt="{{ config('app.brand_name') }} Trading">
      </div>

      <!-- Text Right -->
    <div class="col-md-6 mudrovaxis-content">

  <span class="mudrovaxis-badge">
    {{ config('app.brand_name') }}
  </span>

  <h3 class="mudrovaxis-title">
    {!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}
  </h3>

  <p class="mudrovaxis-text">
    {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
  </p>

  <p class="mudrovaxis-text">
    {!! __('mudrovaxis.intro2') !!}
  </p>

  <h5 class="mudrovaxis-subtitle">
    {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
  </h5>

  <ul class="mudrovaxis-features">
    <li>
      <i class="bi bi-check-circle-fill"></i>
      {{ __('mudrovaxis.attr1') }}
    </li>
    <li>
      <i class="bi bi-check-circle-fill"></i>
      {{ __('mudrovaxis.attr2') }}
    </li>
    <li>
      <i class="bi bi-check-circle-fill"></i>
      {{ __('mudrovaxis.attr3') }}
    </li>
  </ul>

</div>

    </div>
  </div>
</section>
<hr/>