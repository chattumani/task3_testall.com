<section id="mudrovaxis" class="mudrovaxis-section mudrovaxis-ro">
  <div class="container">
    <div class="row g-4 align-items-center">

      <!-- Text -->
      <div class="col-md-6">
        <h3 class="mudrovaxis-titlero">
          {!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="mudrovaxis-textro">
          {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
        </p>
        <p class="mudrovaxis-textro">
          {!! __('mudrovaxis.intro2') !!}
        </p>

        <h5 class="mudrovaxis-subtitlero">
          {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <div class="mudrovaxis-featuresro mt-3">
          <div class="mudrovaxis-featurero">
            <i class="bi bi-check-lg"></i> {{ __('mudrovaxis.attr1') }}
          </div>
          <div class="mudrovaxis-featurero">
            <i class="bi bi-check-lg"></i> {{ __('mudrovaxis.attr2') }}
          </div>
          <div class="mudrovaxis-featurero">
            <i class="bi bi-check-lg"></i> {{ __('mudrovaxis.attr3') }}
          </div>
        </div>
      </div>

      <!-- Image -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mockro.png') }}"
             class="mudrovaxis-img img-fluid"
             alt="{{ config('app.brand_name') }} Trading">
      </div>

    </div>
  </div>
</section>
<hr/>