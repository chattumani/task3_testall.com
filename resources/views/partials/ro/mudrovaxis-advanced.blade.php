<section  class="mudrovaxis-section mudrovaxis-ro">
  <div class="container">
    <div class="row g-5 align-items-center">
      
      <!-- Text Left -->
     <div class="col-lg-6 mudro-text-wrap">

  <h2 class="mudro-title">
    {!! __('comprehend.heading', ['brand' => config('app.brand_name')]) !!}
  </h2>

  <p class="mudro-para">
    {!! __('comprehend.para1', ['brand' => config('app.brand_name')]) !!}
  </p>

  <p class="mudro-para">
    {!! __('comprehend.para2', ['brand' => config('app.brand_name')]) !!}
  </p>

  <!-- Features Grid -->
  <div class="row mt-4 g-3 mudro-features">

    <div class="col-sm-6">
      <div class="mudro-feature-item">
        <i class="bi bi-database"></i>
        <div>
          <h6>{{ __('analysis.data_heading') }}</h6>
          <p>{{ __('analysis.data_text') }}</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6">
      <div class="mudro-feature-item">
        <i class="bi bi-bar-chart-line"></i>
        <div>
          <h6>{{ __('analysis.market_heading') }}</h6>
          <p>{{ __('analysis.market_text') }}</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6">
      <div class="mudro-feature-item">
        <i class="bi bi-lightbulb"></i>
        <div>
          <h6>{{ __('strategy.strategy_heading') }}</h6>
          <p>{{ __('strategy.strategy_text', ['brand' => config('app.brand_name')]) }}</p>
        </div>
      </div>
    </div>

    <div class="col-sm-6">
      <div class="mudro-feature-item">
        <i class="bi bi-lightning-charge"></i>
        <div>
          <h6>{{ __('strategy.execution_heading') }}</h6>
          <p>{{ __('strategy.execution_text') }}</p>
        </div>
      </div>
    </div>

  </div>
</div>


      <!-- Image Right -->
      <div class="col-lg-6">
        <div class="advanced-img img-fluid">
          <img src="{{ asset('images/mudra_rightro.jpg') }}" 
               alt="{{ config('app.brand_name') }} Trading Platform"
               class="w-100 h-100 object-fit-cover">
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>