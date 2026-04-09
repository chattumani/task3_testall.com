<section  class="py-5 hero-no">
  <div class="container">
    <div class="row g-5 align-items-center">
      
      <!-- Text Left -->
     <div class="col-lg-6 comprehend-no">

  <h2 class="comprehend-no-heading">
    {!! __('comprehend.heading', ['brand' => config('app.brand_name')]) !!}
  </h2>

  <p class="comprehend-no-text">
    {!! __('comprehend.para1', ['brand' => config('app.brand_name')]) !!}
  </p>

  <p class="comprehend-no-text">
    {!! __('comprehend.para2', ['brand' => config('app.brand_name')]) !!}
  </p>

  <!-- Features Grid -->
  <div class="row mt-4 g-4">

    <!-- Data Collection -->
    <div class="col-sm-6">
      <div class="comprehend-no-card">
        <div class="comprehend-no-icon">
          <i class="bi bi-database"></i>
        </div>
        <h6>{{ __('analysis.data_heading') }}</h6>
        <p>{{ __('analysis.data_text') }}</p>
      </div>
    </div>

    <!-- Market Analysis -->
    <div class="col-sm-6">
      <div class="comprehend-no-card">
        <div class="comprehend-no-icon">
          <i class="bi bi-bar-chart-line"></i>
        </div>
        <h6>{{ __('analysis.market_heading') }}</h6>
        <p>{{ __('analysis.market_text') }}</p>
      </div>
    </div>

    <!-- Strategy Planning -->
    <div class="col-sm-6">
      <div class="comprehend-no-card">
        <div class="comprehend-no-icon">
          <i class="bi bi-lightbulb"></i>
        </div>
        <h6>{{ __('strategy.strategy_heading') }}</h6>
        <p>{{ __('strategy.strategy_text') }}</p>
      </div>
    </div>

    <!-- Trades Execution -->
    <div class="col-sm-6">
      <div class="comprehend-no-card">
        <div class="comprehend-no-icon">
          <i class="bi bi-lightning-charge"></i>
        </div>
        <h6>{{ __('strategy.execution_heading') }}</h6>
        <p>{{ __('strategy.execution_text') }}</p>
      </div>
    </div>

  </div>
</div>


      <!-- Image Right -->
      <div class="col-lg-6">
        <div class="ratio ratio-16x9 shadow-lg rounded overflow-hidden image-hover">
          <img src="{{ asset('images/mudra_rightno.jpg') }}" 
               alt="{{ config('app.brand_name') }} Trading Platform"
               class="w-100 h-100 object-fit-cover">
        </div>
      </div>

    </div>
  </div>
</section>
<hr class="hr-norway">