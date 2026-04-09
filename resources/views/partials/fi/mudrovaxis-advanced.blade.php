<section class="py-5 mudrovaxis-fi-section comprehend-fi-section">
  <div class="container">
    <div class="row g-5 align-items-center">
      
      <!-- Text Left -->
      <div class="col-lg-6">

        <h2 class="comprehend-fi-title">
          {!! __('comprehend.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="comprehend-fi-text">
          {!! __('comprehend.para1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="comprehend-fi-text">
          {!! __('comprehend.para2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <!-- Features Grid -->
        <div class="row mt-4 g-4">

          <!-- Feature Card -->
          <div class="col-sm-6">
            <div class="feature-fi-card">
              <div class="feature-fi-icon">
                <i class="bi bi-database"></i>
              </div>
              <h6 class="feature-fi-title">{{ __('analysis.data_heading') }}</h6>
              <p class="feature-fi-text">{{ __('analysis.data_text') }}</p>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="feature-fi-card">
              <div class="feature-fi-icon">
                <i class="bi bi-bar-chart-line"></i>
              </div>
              <h6 class="feature-fi-title">{{ __('analysis.market_heading') }}</h6>
              <p class="feature-fi-text">{{ __('analysis.market_text') }}</p>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="feature-fi-card">
              <div class="feature-fi-icon">
                <i class="bi bi-lightbulb"></i>
              </div>
              <h6 class="feature-fi-title">{{ __('strategy.strategy_heading') }}</h6>
              <p class="feature-fi-text">
                {!! __('strategy.strategy_text', ['brand' => config('app.brand_name')]) !!}
              </p>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="feature-fi-card">
              <div class="feature-fi-icon">
                <i class="bi bi-lightning-charge"></i>
              </div>
              <h6 class="feature-fi-title">{{ __('strategy.execution_heading') }}</h6>
              <p class="feature-fi-text">{{ __('strategy.execution_text') }}</p>
            </div>
          </div>

        </div>
      </div>

      <!-- Image Right -->
      <div class="col-lg-6">
        <div class="ratio ratio-16x9 comprehend-fi-image">
          <img src="{{ asset('images/mudra_rightfi.jpg') }}"
               alt="{{ config('app.brand_name') }} Trading Platform"
               class="w-100 h-100 object-fit-cover">
        </div>
      </div>

    </div>
  </div>
</section>

<hr/>