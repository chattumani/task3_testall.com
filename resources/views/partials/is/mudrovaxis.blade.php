<section id="mudrovaxis" class="mudrovaxis-is py-5">
  <div class="container">
    <div class="row g-4 align-items-center">
      <!-- Image Left -->
      <div class="col-md-6">
        <h3>{!! __('mudrovaxis.heading', ['brand' => config('app.brand_name')]) !!}</h3>

        <p>{!! __('mudrovaxis.intro1', ['brand' => config('app.brand_name')]) !!}</p>
        <p>{!! __('mudrovaxis.intro2') !!}</p>

        <h5 class="mudrovais">
          {!! __('mudrovaxis.subtitle', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <div id="mudrovaxis-attributes">
          <div class="mudrovaxisitem">
            <span class="iconcircle"><i class="bi bi-check-lg"></i></span>
            {{ __('mudrovaxis.attr1') }}
          </div>
          <div class="mudrovaxisitem">
            <span class="iconcircle"><i class="bi bi-check-lg"></i></span>
            {{ __('mudrovaxis.attr2') }}
          </div>
          <div class="mudrovaxisitem">
            <span class="iconcircle"><i class="bi bi-check-lg"></i></span>
            {{ __('mudrovaxis.attr3') }}
          </div>
        </div>
      </div>
	   <!-- Text Right -->
	   <div class="col-md-6 text-center">
        <img src="{{ asset('images/dashboard-mockis.png') }}" 
             class="mudrovaxis-img img-fluid" 
             alt="{{ config('app.brand_name') }} Trading">
      </div>
    </div>
  </div>
</section>
<hr/>