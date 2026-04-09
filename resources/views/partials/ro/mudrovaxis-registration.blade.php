<section class="mudrovaxis-section mudrovaxis-ro">
  <div class="container">

    <h2 class="mudro-register-title text-center fw-bold mb-5 display-6">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- Step 1 -->
      <div class="col-md-3 col-sm-6">
        <div class="mudro-step-card">
          <div class="mudro-step-icon">
            <i class="bi bi-person-plus"></i>
          </div>
          <h5>{{ __('registration.step1_title') }}</h5>
          <p>{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3 col-sm-6">
        <div class="mudro-step-card">
          <div class="mudro-step-icon">
            <i class="bi bi-envelope-check"></i>
          </div>
          <h5>{{ __('registration.step2_title') }}</h5>
          <p>{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3 col-sm-6">
        <div class="mudro-step-card">
          <div class="mudro-step-icon">
            <i class="bi bi-currency-dollar"></i>
          </div>
          <h5>{{ __('registration.step3_title') }}</h5>
          <p>{{ __('registration.step3_text') }}</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3 col-sm-6">
        <div class="mudro-step-card">
          <div class="mudro-step-icon">
            <i class="bi bi-graph-up-arrow"></i>
          </div>
          <h5>{{ __('registration.step4_title') }}</h5>
          <p>{{ __('registration.step4_text') }}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>

<section class="mudrovaxis-section mudrovaxis-ro mudrovaxis-app">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Text -->
      <div class="col-md-6 mudrovaxis-app-text">
        <h3 class="mudrovaxis-app-title">
          {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="mudrovaxis-app-para">
           {!! __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) !!}
        </p>
      </div>

      <!-- Image -->
      <div class="col-md-6 text-center">
        <div class="mudrovaxis-img-wrapper">
          <img src="{{ asset('images/bitcoinro.png') }}"
               class="mudrovaxis-img img-fluid"
               alt="Mudrovaxis Trading">
        </div>
      </div>

    </div>

    <div class="mt-5 text-center">
      <a href="#register" class="btn mudrovaxis-app-btnro btn-lg">
        {{ __('mudrovaxis_app.button') }}
      </a>
    </div>
  </div>
</section>

<hr/>


<section class="mudrovaxis-section mudrovaxis-ro mudro-benefits">
  <div class="container">

    <h2 class="mudro-benefits-title text-center fw-bold mb-5">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- Card -->
      <div class="col-md-4">
        <div class="mudro-benefit-card">
          <div class="mudro-benefit-icon icon-blue">
            <i class="bi bi-hand-thumbs-up"></i>
          </div>
          <h5>{{ __('benefits.benefit1_title') }}</h5>
          <p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="mudro-benefit-card">
          <div class="mudro-benefit-icon icon-yellow">
            <i class="bi bi-coin"></i>
          </div>
          <h5>{{ __('benefits.benefit2_title') }}</h5>
          <p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="mudro-benefit-card">
          <div class="mudro-benefit-icon icon-red">
            <i class="bi bi-cpu"></i>
          </div>
          <h5>{{ __('benefits.benefit3_title') }}</h5>
          <p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="mudro-benefit-card">
          <div class="mudro-benefit-icon icon-blue">
            <i class="bi bi-bar-chart-line"></i>
          </div>
          <h5>{{ __('security.benefit1_title') }}</h5>
          <p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="mudro-benefit-card">
          <div class="mudro-benefit-icon icon-yellow">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>{{ __('security.benefit2_title') }}</h5>
          <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="mudro-benefit-card">
          <div class="mudro-benefit-icon icon-red">
            <i class="bi bi-exclamation-triangle"></i>
          </div>
          <h5>{{ __('security.benefit3_title') }}</h5>
          <p>{!! __('security.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

    </div>
  </div>
</section>

<section id="mudrovaxis-legitimacy" class="mudrovaxis-section py-5 mt-5 theme-section">
  <div class="container">
    <div class="row g-4 align-items-center">
      
      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/mudrovaxis-legitro.png') }}" 
             class="legitimacy-img-pt img-fluid" 
             alt="{{ config('app.brand_name') }} Legitimacy">
      </div>

      <!-- Text Right -->
      <div class="col-md-6">
        <h3>{!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}</h3>
        <p>{!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}</p>
        <p>{!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}</p>

        <h5 class="mudrovaxis-subtitle">{!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}</h5>

     <div class="mudro-legitimacy-list">

  <div class="mudro-legitimacy-item">
    <span class="mudro-legitimacy-icon">
      <i class="bi bi-check-lg"></i>
    </span>
    {{ __('legitimacy.factor1') }}
  </div>

  <div class="mudro-legitimacy-item">
    <span class="mudro-legitimacy-icon">
      <i class="bi bi-check-lg"></i>
    </span>
    {{ __('legitimacy.factor2') }}
  </div>

  <div class="mudro-legitimacy-item">
    <span class="mudro-legitimacy-icon">
      <i class="bi bi-check-lg"></i>
    </span>
    {{ __('legitimacy.factor3') }}
  </div>

  <div class="mudro-legitimacy-item">
    <span class="mudro-legitimacy-icon">
      <i class="bi bi-check-lg"></i>
    </span>
    {{ __('legitimacy.factor4') }}
  </div>

</div>

<!-- Button -->
<div class="mt-4">
  <a href="#register" class="btn mudro-legitimacy-btn btn-lg">
    {{ __('legitimacy.cta') }}
  </a>
</div>

      </div>

    </div>
  </div>
</section>
