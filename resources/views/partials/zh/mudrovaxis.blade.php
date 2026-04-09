<section id="mudrovaxis" class="theme-zh mudrovaxis-zh">
  <div class="container position-relative">
    <div class="row g-5 align-items-center">

      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mockzh.png') }}" 
             class="mudrovaxis-img-zh img-fluid"
             alt="{{ config('app.brand_name') }} Trading">
      </div>

      <!-- Text Right -->
      <div class="col-md-6">
        <h3 class="mudrovaxis-title-zh">
          {!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="mudrovaxis-text-zh">
          {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="mudrovaxis-text-zh opacity-90">
          {!! __('mudrovaxis.intro2') !!}
        </p>

        <h5 class="mudrovaxis-subtitle-zh">
          {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <div class="mudrovaxis-list-zh">
          <div class="mudrovaxis-item-zh">
            <i class="bi bi-check-circle-fill"></i>
            {{ __('mudrovaxis.attr1') }}
          </div>
          <div class="mudrovaxis-item-zh">
            <i class="bi bi-check-circle-fill"></i>
            {{ __('mudrovaxis.attr2') }}
          </div>
          <div class="mudrovaxis-item-zh">
            <i class="bi bi-check-circle-fill"></i>
            {{ __('mudrovaxis.attr3') }}
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>