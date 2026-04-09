@php
  $lang = app()->getLocale();   
@endphp

<section id="mudrovaxis" class="theme-fr mudrovaxis-fr">
  <div class="container">
    <div class="row g-4 align-items-center {{ $lang == 'fr' ? 'flex-row-reverse' : '' }}">

      <!-- Image -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mockfr.png') }}" 
             class="mudrovaxis-img-fr img-fluid" 
             alt="{{ config('app.brand_name') }} Trading">
      </div>

      <!-- Content -->
      <div class="col-md-6 mudrovaxis-content-fr">
        <h3 class="mudrovaxis-title-fr">
          {!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="mudrovaxis-text-fr">
          {!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}
        </p>
        <p class="mudrovaxis-text-fr">
          {!! __('mudrovaxis.intro2') !!}
        </p>

        <h5 class="mudrovaxis-subtitle-fr">
          {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <div class="mudrovaxis-points-fr">
          <div class="mudrovaxis-point-item-fr">
            <i class="bi bi-check-lg"></i> {{ __('mudrovaxis.attr1') }}
          </div>
          <div class="mudrovaxis-point-item-fr">
            <i class="bi bi-check-lg"></i> {{ __('mudrovaxis.attr2') }}
          </div>
          <div class="mudrovaxis-point-item-fr">
            <i class="bi bi-check-lg"></i> {{ __('mudrovaxis.attr3') }}
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>