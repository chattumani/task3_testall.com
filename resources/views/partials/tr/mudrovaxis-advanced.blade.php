<section id="mudrovaxis-advanced" class="tr-section tr-section--light">
  <div class="container">
    <div class="row g-5 align-items-center">
  <div class="col-lg-6 text-center">
        <div class="tr-adv-image-wrap">
          <img src="{{ asset('images/mudra_righttr.jpg') }}"
               alt="{{ config('app.brand_name') }} Trading Platform"
               class="tr-adv-image">
        </div>
      </div>
      <!-- TEXT -->
      <div class="col-lg-6">
        <h2 class="tr-adv-title">
          {!! __('comprehend.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="tr-adv-text">
          {!! __('comprehend.para1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="tr-adv-text">
          {!! __('comprehend.para2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <!-- FEATURES -->
        <div class="row mt-4 g-4">

          <div class="col-sm-6">
            <div class="tr-adv-card">
              <div class="tr-adv-icon">
                <i class="bi bi-database"></i>
              </div>
              <h6>{{ __('analysis.data_heading') }}</h6>
              <p>{{ __('analysis.data_text') }}</p>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="tr-adv-card">
              <div class="tr-adv-icon">
                <i class="bi bi-bar-chart-line"></i>
              </div>
              <h6>{{ __('analysis.market_heading') }}</h6>
              <p>{{ __('analysis.market_text') }}</p>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="tr-adv-card">
              <div class="tr-adv-icon">
                <i class="bi bi-lightbulb"></i>
              </div>
              <h6>{{ __('strategy.strategy_heading') }}</h6>
              <p>{{ __('strategy.strategy_text', ['brand' => config('app.brand_name')]) }}</p>
            </div>
          </div>

          <div class="col-sm-6">
            <div class="tr-adv-card">
              <div class="tr-adv-icon">
                <i class="bi bi-lightning-charge"></i>
              </div>
              <h6>{{ __('strategy.execution_heading') }}</h6>
              <p>{{ __('strategy.execution_text') }}</p>
            </div>
          </div>

        </div>
      </div>

      <!-- IMAGE -->
    

    </div>
  </div>
</section>
<hr/>