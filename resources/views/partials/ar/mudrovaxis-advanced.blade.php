<section id="mudrovaxis-advanced" class="py-5 theme-section">
  <div class="container">
    <div class="row g-5 align-items-center">
      
      <!-- Text Left -->
      <div class="col-lg-6 mudrovaxis-left">

  <!-- Badge -->
  <span class="section-badge">
    {{ config('app.brand_name') }} AI
  </span>

  <!-- Heading -->
  <h2 class="section-title">
    {!! __('comprehend.heading', ['brand' => config('app.brand_name')]) !!}
  </h2>

  <!-- Intro -->
  <div class="section-text">
    <p>{!! __('comprehend.para1', ['brand' => config('app.brand_name')]) !!}</p>
    <p>{!! __('comprehend.para2', ['brand' => config('app.brand_name')]) !!}</p>
  </div>

  <!-- Process Steps -->
  <div class="process-steps">

    <div class="process-step">
      <span class="step-no">01</span>
      <i class="bi bi-database"></i>
      <h6>{{ __('analysis.data_heading') }}</h6>
      <p>{{ __('analysis.data_text') }}</p>
    </div>

    <div class="process-step">
      <span class="step-no">02</span>
      <i class="bi bi-bar-chart-line"></i>
      <h6>{{ __('analysis.market_heading') }}</h6>
      <p>{{ __('analysis.market_text') }}</p>
    </div>

    <div class="process-step">
      <span class="step-no">03</span>
      <i class="bi bi-lightbulb"></i>
      <h6>{{ __('strategy.strategy_heading') }}</h6>
      {!! __('strategy.strategy_text', ['brand' => config('app.brand_name')]) !!}
    </div>

    <div class="process-step">
      <span class="step-no">04</span>
      <i class="bi bi-lightning-charge"></i>
      <h6>{{ __('strategy.execution_heading') }}</h6>
      <p>{{ __('strategy.execution_text') }}</p>
    </div>

  </div>
</div>


      <!-- Image Right -->
      <div class="col-lg-6">
        <div class="  rounded">
          <img src="{{ asset('images/mudra_rightar.jpg') }}" 
               alt="{{ config('app.brand_name') }} Trading Platform"
               class="mudrovaxis-img img-fluid">
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>