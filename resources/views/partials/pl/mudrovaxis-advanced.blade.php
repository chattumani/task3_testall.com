<section id="mudrovaxis-advanced" class="mudrovaxis-pl">
  <div class="container">
    <div class="row g-5 align-items-center">
        <div class="col-lg-6">
        <div class="ratio ratio-16x9 shadow-lg rounded overflow-hidden image-hover">
          <img src="{{ asset('images/mudra_rightpl.jpg') }}" 
               alt="{{ config('app.brand_name') }} Trading Platform"
               class="w-100 h-100 object-fit-cover">
        </div>
      </div>
      <!-- Text Left -->
      <div class="col-lg-6">

        <h2 class="fw-bold mb-4 display-6 theme-heading">
          {!! __('comprehend.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="lead text-muted">
          {!! __('comprehend.para1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="lead text-muted">
          {!! __('comprehend.para2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <!-- Features Grid -->
        <div class="row mt-4 g-3">
          
          <!-- Data Collection -->
          <div class="col-sm-6">
            <div class="feature-card h-100 p-3 shadow-sm rounded-3 theme-card">
              <div class="d-flex align-items-start">
                <div class="icon-circle me-3 theme-icon">
                  <i class="bi bi-database fs-5"></i>
                </div>
                <div>
                  <h6 class="fw-bold mb-2">{{ __('analysis.data_heading') }}</h6>
                  <p class="text-muted small mb-0">{{ __('analysis.data_text') }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Market Analysis -->
          <div class="col-sm-6">
            <div class="feature-card h-100 p-3 shadow-sm rounded-3 theme-card">
              <div class="d-flex align-items-start">
                <div class="icon-circle me-3 theme-icon">
                  <i class="bi bi-bar-chart-line fs-5"></i>
                </div>
                <div>
                  <h6 class="fw-bold mb-2">{{ __('analysis.market_heading') }}</h6>
                  <p class="text-muted small mb-0">{{ __('analysis.market_text') }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Strategy Planning -->
          <div class="col-sm-6">
            <div class="feature-card h-100 p-3 shadow-sm rounded-3 theme-card">
              <div class="d-flex align-items-start">
                <div class="icon-circle me-3 theme-icon">
                  <i class="bi bi-lightbulb fs-5"></i>
                </div>
                <div>
                  <h6 class="fw-bold mb-2">{{ __('strategy.strategy_heading') }}</h6>
                  <p class="text-muted small mb-0">{{ __('strategy.strategy_text', ['brand' => config('app.brand_name')]) }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Trades Execution -->
          <div class="col-sm-6">
            <div class="feature-card h-100 p-3 shadow-sm rounded-3 theme-card">
              <div class="d-flex align-items-start">
                <div class="icon-circle me-3 theme-icon">
                  <i class="bi bi-lightning-charge fs-5"></i>
                </div>
                <div>
                  <h6 class="fw-bold mb-2">{{ __('strategy.execution_heading') }}</h6>
                  <p class="text-muted small mb-0">{{ __('strategy.execution_text') }}</p>
                </div>
              </div>
            </div>
          </div>

        </div><!-- End row -->
      </div>

      <!-- Image Right -->
    

    </div>
  </div>
</section>
<hr/>