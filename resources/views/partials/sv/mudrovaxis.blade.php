<section id="mudrovaxis" class="mudrovsection-sv">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Text -->
      <div class="col-md-6 mudrov-content-sv">
        <h3 class="mudrov-title">
          {!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="mudrov-text">
          {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
        </p>
        <p class="mudrov-text">
          {!! __('mudrovaxis.intro2') !!}
        </p>

        <h5 class="mudrov-subtitle">
          {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <div class="mudrov-features">
          <div class="mudrov-feature">
            <i class="bi bi-check-lg"></i>
            {{ __('mudrovaxis.attr1') }}
          </div>
          <div class="mudrov-feature">
            <i class="bi bi-check-lg"></i>
            {{ __('mudrovaxis.attr2') }}
          </div>
          <div class="mudrov-feature">
            <i class="bi bi-check-lg"></i>
            {{ __('mudrovaxis.attr3') }}
          </div>
        </div>
      </div>

      <!-- Image -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mocksv.png') }}" 
             class="mudrovaxis-img img-fluid"
             alt="{{ config('app.brand_name') }} Trading">
      </div>

    </div>
  </div>
</section>
<hr/>