<section id="mudrovaxis" class="mudrovaxis-section py-5 mt-5 mudrovaxis-da">
  <div class="container">
    <div class="row g-4 align-items-center">
      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mockda.png') }}" 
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

        <div class="mudrovaxis-attributes">
          <div class="mudrovaxis-item">
            <span class="icon-circle"><i class="bi bi-check-lg"></i></span>
            {{ __('mudrovaxis.attr1') }}
          </div>
          <div class="mudrovaxis-item">
            <span class="icon-circle"><i class="bi bi-check-lg"></i></span>
            {{ __('mudrovaxis.attr2') }}
          </div>
          <div class="mudrovaxis-item">
            <span class="icon-circle"><i class="bi bi-check-lg"></i></span>
            {{ __('mudrovaxis.attr3') }}
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<hr/>