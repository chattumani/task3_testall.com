<section id="mudrovaxis-advanced" class="py-5 theme-section">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- LEFT CONTENT CARD -->
      <div class="col-lg-6">
        <div class="advanced-content-card">

          <h2 class="fw-bold mb-4 display-6 theme-heading">
            {!! __('comprehend.heading', ['brand' => config('app.brand_name')]) !!}
          </h2>

          <p class="content-text">
            {!! __('comprehend.para1', ['brand' => config('app.brand_name')]) !!}
          </p>

          <p class="content-text">
            {!! __('comprehend.para2', ['brand' => config('app.brand_name')]) !!}
          </p>

          <!-- FEATURES GRID -->
          <div class="row mt-4 g-3">

            <div class="col-sm-6">
              <div class="feature-card theme-card">
                <div class="icon-circle theme-icon">
                  <i class="bi bi-database"></i>
                </div>
                <h6>{{ __('analysis.data_heading') }}</h6>
                <p>{{ __('analysis.data_text') }}</p>
              </div>
            </div>

            <div class="col-sm-6">
              <div class="feature-card theme-card">
                <div class="icon-circle theme-icon">
                  <i class="bi bi-bar-chart-line"></i>
                </div>
                <h6>{{ __('analysis.market_heading') }}</h6>
                <p>{{ __('analysis.market_text') }}</p>
              </div>
            </div>

            <div class="col-sm-6">
              <div class="feature-card theme-card">
                <div class="icon-circle theme-icon">
                  <i class="bi bi-lightbulb"></i>
                </div>
                <h6>{{ __('strategy.strategy_heading') }}</h6>
                {!! __('strategy.strategy_text', ['brand' => config('app.brand_name')]) !!}
              </div>
            </div>

            <div class="col-sm-6">
              <div class="feature-card theme-card">
                <div class="icon-circle theme-icon">
                  <i class="bi bi-lightning-charge"></i>
                </div>
                <h6>{{ __('strategy.execution_heading') }}</h6>
                <p>{{ __('strategy.execution_text') }}</p>
              </div>
            </div>

          </div>

        </div>
      </div>

      <!-- RIGHT IMAGE -->
      <div class="col-lg-6 text-center">
        <div class="advanced-image-wrapper">
          <img src="{{ asset('images/mudra_right_cs.jpg') }}"
               alt="{{ config('app.brand_name') }} Trading Platform"
               class="mudrovaxis-img img-fluid">
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>
