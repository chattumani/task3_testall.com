<section class="theme-es comp-es">

  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- TEXT LEFT -->
      <div class="col-lg-6">

        <h2 class="comp-es-title">
          {!! __('comprehend.heading', [
            'brand' => '<span>' . config('app.brand_name') . '</span>'
          ]) !!}
        </h2>

        <p>
          {!! __('comprehend.para1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p>
          {!! __('comprehend.para2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <!-- FEATURES -->
        <div class="row mt-4 g-3">

          <div class="col-sm-6">
            <div class="comp-es-feature">
              <div class="comp-es-feature-inner">
                <div class="comp-es-icon">
                  <i class="bi bi-database"></i>
                </div>
                <div>
                  <h6>{{ __('analysis.data_heading') }}</h6>
                  <p>{{ __('analysis.data_text') }}</p>
                </div>
              </div>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="comp-es-feature">
              <div class="comp-es-feature-inner">
                <div class="comp-es-icon">
                  <i class="bi bi-bar-chart-line"></i>
                </div>
                <div>
                  <h6>{{ __('analysis.market_heading') }}</h6>
                  <p>{{ __('analysis.market_text') }}</p>
                </div>
              </div>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="comp-es-feature">
              <div class="comp-es-feature-inner">
                <div class="comp-es-icon">
                  <i class="bi bi-lightbulb"></i>
                </div>
                <div>
                  <h6>{{ __('strategy.strategy_heading') }}</h6>
                  <p>{{ __('strategy.strategy_text') }}</p>
                </div>
              </div>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="comp-es-feature">
              <div class="comp-es-feature-inner">
                <div class="comp-es-icon">
                  <i class="bi bi-lightning-charge"></i>
                </div>
                <div>
                  <h6>{{ __('strategy.execution_heading') }}</h6>
                  <p>{{ __('strategy.execution_text') }}</p>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- IMAGE RIGHT -->
      <div class="col-lg-6">
        <div class="mudro-es-img-wrap">
          <img src="{{ asset('images/mudra_rightes.jpg') }}"
               alt="{{ config('app.brand_name') }} Trading Platform"
               class="mudro-es-img">
        </div>
      </div>

    </div>
  </div>
</section>

<hr/>
