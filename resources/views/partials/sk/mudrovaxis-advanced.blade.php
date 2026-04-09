<section  class="madvaced-sk">
  <div class="container">
    <div class="row g-5 align-items-center">
      
      <!-- Text Left -->
      <div class="col-lg-6">

        <h2 >
          {!! __('comprehend.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p >
          {!! __('comprehend.para1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p >
          {!! __('comprehend.para2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <!-- Features Grid -->
        <div class="row mt-4 g-3">
          
          <!-- Data Collection -->
        <div class="col-sm-6">
  <div class="analysis-card">
    <div class="d-flex align-items-start">
      
      <!-- ICON -->
      <div class="analysis-icon me-3">
        <i class="bi bi-database"></i>
      </div>

      <!-- CONTENT -->
      <div>
        <h6 class="fw-bold mb-2 analysis-title">
          {{ __('analysis.data_heading') }}
        </h6>
        <p class="analysis-text small mb-0">
          {{ __('analysis.data_text') }}
        </p>
      </div>

    </div>
  </div>
</div>


          <!-- Market Analysis -->
          <div class="col-sm-6">
            <div class="analysis-card">
              <div class="d-flex align-items-start">
                <div class=" analysis-icon me-3">
                  <i class="bi bi-bar-chart-line fs-5"></i>
                </div>
                <div>
                  <h6 class="fw-bold mb-2 analysis-title">{{ __('analysis.market_heading') }}</h6>
                  <p class="analysis-text small mb-0">{{ __('analysis.market_text') }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Strategy Planning -->
          <div class="col-sm-6">
            <div class="analysis-card">
              <div class="d-flex align-items-start">
                <div class=" me-3 analysis-icon">
                  <i class="bi bi-lightbulb fs-5"></i>
                </div>
                <div>
                  <h6 class="fw-bold mb-2 analysis-title">{{ __('strategy.strategy_heading') }}</h6>
                  <p class="analysis-text small mb-0">{{ __('strategy.strategy_text', ['brand' => config('app.brand_name')]) }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Trades Execution -->
          <div class="col-sm-6">
            <div class="analysis-card">
              <div class="d-flex align-items-start">
                <div class=" me-3 analysis-icon">
                  <i class="bi bi-lightning-charge fs-5"></i>
                </div>
                <div>
                  <h6 class="fw-bold mb-2 analysis-title">{{ __('strategy.execution_heading') }}</h6>
                  <p class="analysis-text small mb-0">{{ __('strategy.execution_text') }}</p>
                </div>
              </div>
            </div>
          </div>

        </div><!-- End row -->
      </div>

      <!-- Image Right -->
      <div class="col-lg-6">
        <div class="ratio ratio-16x9 shadow-lg rounded overflow-hidden image-hover">
          <img src="{{ asset('images/mudra_rightsk.jpg') }}" 
               alt="{{ config('app.brand_name') }} Trading Platform"
               class="w-100 h-100 object-fit-cover">
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>