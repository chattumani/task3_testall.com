<section id="mudrovaxis-advanced" class="theme-el comprehend-el">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- IMAGE -->
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images/mudra_rightel.jpg') }}" 
             alt="{{ config('app.brand_name') }} Trading Platform"
             class="comprehend-el-img img-fluid">
      </div>

      <!-- CONTENT -->
      <div class="col-lg-6 comprehend-el-content">

        <h2 class="comprehend-el-title">
          {!! __('comprehend.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="comprehend-el-text">
          {!! __('comprehend.para1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="comprehend-el-text">
          {!! __('comprehend.para2') !!}
        </p>

        <!-- FEATURES -->
        <div class="row mt-4 g-4">

          <div class="col-sm-6">
            <div class="comprehend-el-card">
              <div class="comprehend-el-icon">
                <i class="bi bi-database"></i>
              </div>
              <div>
                <h6 class="comprehend-el-card-title">
                  {{ __('analysis.data_heading') }}
                </h6>
                <p class="comprehend-el-card-text">
                  {{ __('analysis.data_text') }}
                </p>
              </div>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="comprehend-el-card">
              <div class="comprehend-el-icon">
                <i class="bi bi-bar-chart-line"></i>
              </div>
              <div>
                <h6 class="comprehend-el-card-title">
                  {{ __('analysis.market_heading') }}
                </h6>
                <p class="comprehend-el-card-text">
                  {{ __('analysis.market_text') }}
                </p>
              </div>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="comprehend-el-card">
              <div class="comprehend-el-icon">
                <i class="bi bi-lightbulb"></i>
              </div>
              <div>
                <h6 class="comprehend-el-card-title">
                  {{ __('strategy.strategy_heading') }}
                </h6>
                <p class="comprehend-el-card-text">
                  {{ __('strategy.strategy_text', ['brand' => config('app.brand_name')]) }}
                </p>
              </div>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="comprehend-el-card">
              <div class="comprehend-el-icon">
                <i class="bi bi-lightning-charge"></i>
              </div>
              <div>
                <h6 class="comprehend-el-card-title">
                  {{ __('strategy.execution_heading') }}
                </h6>
                <p class="comprehend-el-card-text">
                  {{ __('strategy.execution_text') }}
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<hr/>
