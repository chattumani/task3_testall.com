<section class="mudrovadvancedsv">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Text Left -->
      <div class="col-lg-6 advanced-content">

        <h2 class="advanced-title">
          {!! __('comprehend.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="advanced-text">
          {!! __('comprehend.para1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="advanced-text">
          {!! __('comprehend.para2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <!-- Features -->
        <div class="row mt-4 g-3">

          <div class="col-sm-6">
            <div class="advanced-card">
              <i class="bi bi-database"></i>
              <h6>{{ __('analysis.data_heading') }}</h6>
              <p>{{ __('analysis.data_text') }}</p>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="advanced-card">
              <i class="bi bi-bar-chart-line"></i>
              <h6>{{ __('analysis.market_heading') }}</h6>
              <p>{{ __('analysis.market_text') }}</p>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="advanced-card">
              <i class="bi bi-lightbulb"></i>
              <h6>{{ __('strategy.strategy_heading') }}</h6>
              <p>{{ __('strategy.strategy_text', ['brand' => config('app.brand_name')]) }}</p>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="advanced-card">
              <i class="bi bi-lightning-charge"></i>
              <h6>{{ __('strategy.execution_heading') }}</h6>
              <p>{{ __('strategy.execution_text') }}</p>
            </div>
          </div>

        </div>
      </div>

      <!-- Image Right -->
      <div class="col-lg-6 text-center">
        <div class="advanced-image-wrap">
          <img src="{{ asset('images/mudra_rightsv.jpg') }}"
               alt="{{ config('app.brand_name') }} Trading Platform">
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>