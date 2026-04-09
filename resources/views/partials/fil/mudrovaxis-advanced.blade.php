<section class="theme-ph comprehend-ph">
  <div class="container">
    <div class="row g-5 align-items-center">
      
      <!-- CONTENT -->
      <div class="col-lg-6 comprehend-ph-content">

        <h2 class="comprehend-ph-title">
          {!! __('comprehend.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="comprehend-ph-text">
          {!! __('comprehend.para1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="comprehend-ph-text">
          {!! __('comprehend.para2') !!}
        </p>

        <!-- FEATURES GRID -->
        <div class="row mt-4 g-4">

          <div class="col-sm-6">
            <div class="comprehend-ph-card">
              <div class="comprehend-ph-icon">
                <i class="bi bi-database"></i>
              </div>
              <div>
                <h6 class="comprehend-ph-card-title">
                  {{ __('analysis.data_heading') }}
                </h6>
                <p class="comprehend-ph-card-text">
                  {{ __('analysis.data_text') }}
                </p>
              </div>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="comprehend-ph-card">
              <div class="comprehend-ph-icon">
                <i class="bi bi-bar-chart-line"></i>
              </div>
              <div>
                <h6 class="comprehend-ph-card-title">
                  {{ __('analysis.market_heading') }}
                </h6>
                <p class="comprehend-ph-card-text">
                  {{ __('analysis.market_text') }}
                </p>
              </div>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="comprehend-ph-card">
              <div class="comprehend-ph-icon">
                <i class="bi bi-lightbulb"></i>
              </div>
              <div>
                <h6 class="comprehend-ph-card-title">
                  {{ __('strategy.strategy_heading') }}
                </h6>
                <p class="comprehend-ph-card-text">
                  {{ __('strategy.strategy_text') }}
                </p>
              </div>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="comprehend-ph-card">
              <div class="comprehend-ph-icon">
                <i class="bi bi-lightning-charge"></i>
              </div>
              <div>
                <h6 class="comprehend-ph-card-title">
                  {{ __('strategy.execution_heading') }}
                </h6>
                <p class="comprehend-ph-card-text">
                  {{ __('strategy.execution_text') }}
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- IMAGE -->
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images/mudra_rightfil.jpg') }}"
             alt="{{ config('app.brand_name') }} Trading Platform"
             class="comprehend-ph-img img-fluid">
      </div>

    </div>
  </div>
</section>

<hr/>
