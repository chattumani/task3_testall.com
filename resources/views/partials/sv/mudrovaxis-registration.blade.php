<section class="sv-registration ">
  <div class="container">

    <h2 class="sv-registration-title text-center">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4 sv-registration-steps">

      <div class="col-md-3 col-sm-6">
        <div class="sv-registration-card">
          <div class="sv-step-circle">01</div>
          <i class="bi bi-person-plus sv-registration-icon"></i>
          <h5>{{ __('registration.step1_title') }}</h5>
          <p>{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="sv-registration-card">
          <div class="sv-step-circle">02</div>
          <i class="bi bi-envelope-check sv-registration-icon"></i>
          <h5>{{ __('registration.step2_title') }}</h5>
          <p>{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="sv-registration-card">
          <div class="sv-step-circle">03</div>
          <i class="bi bi-wallet2 sv-registration-icon"></i>
          <h5>{{ __('registration.step3_title') }}</h5>
          <p>{{ __('registration.step3_text') }}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="sv-registration-card">
          <div class="sv-step-circle">04</div>
          <i class="bi bi-graph-up-arrow sv-registration-icon"></i>
          <h5>{{ __('registration.step4_title') }}</h5>
          <p>{{ __('registration.step4_text') }}</p>
        </div>
      </div>

    </div>
  </div>
</section>

<hr/>



<section class="sv-app">
  <div class="container text-center">

    <div class="row g-5 align-items-center">

      <!-- Text -->
      <div class="col-md-6 text-md-start text-center sv-app-content">
        <h3 class="sv-app-title">
          {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>
        <p class="sv-app-text">
         {!! __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) !!}
        </p>
      </div>

      <!-- Image -->
      <div class="col-md-6 text-center">
        <div class="sv-app-image-wrap">
          <img src="{{ asset('images/bitcoinsv.png') }}"
               class="sv-app-image img-fluid"
               alt="Mudrovaxis Trading">
        </div>
      </div>

    </div>

    <!-- CTA -->
    <div class="sv-app-cta">
      <a href="#register" class="sv-app-btn">
        {{ __('mudrovaxis_app.button') }}
      </a>
    </div>

  </div>
</section>
<hr/>


<section class="sv-benefits">
  <div class="container">

    <h2 class="sv-benefits-title text-center">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- Benefit 1 -->
      <div class="col-md-4">
        <div class="sv-benefit-card">
          <div class="sv-benefit-icon">
            <i class="bi bi-hand-thumbs-up"></i>
          </div>
          <h5>{{ __('benefits.benefit1_title') }}</h5>
          <p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Benefit 2 -->
      <div class="col-md-4">
        <div class="sv-benefit-card">
          <div class="sv-benefit-icon">
            <i class="bi bi-coin"></i>
          </div>
          <h5>{{ __('benefits.benefit2_title') }}</h5>
          <p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Benefit 3 -->
      <div class="col-md-4">
        <div class="sv-benefit-card">
          <div class="sv-benefit-icon">
            <i class="bi bi-cpu"></i>
          </div>
          <h5>{{ __('benefits.benefit3_title') }}</h5>
          <p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Benefit 4 -->
      <div class="col-md-4">
        <div class="sv-benefit-card">
          <div class="sv-benefit-icon">
            <i class="bi bi-bar-chart-line"></i>
          </div>
          <h5>{{ __('security.benefit1_title') }}</h5>
          <p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Benefit 5 -->
      <div class="col-md-4">
        <div class="sv-benefit-card">
          <div class="sv-benefit-icon">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>{{ __('security.benefit2_title') }}</h5>
          <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Benefit 6 -->
      <div class="col-md-4">
        <div class="sv-benefit-card">
          <div class="sv-benefit-icon">
            <i class="bi bi-exclamation-triangle"></i>
          </div>
          <h5>{{ __('security.benefit3_title') }}</h5>
          <p>{!! __('security.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>
<section class="sv-legitimacy">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Image -->
      <div class="col-md-6 text-center">
        <div class="sv-legitimacy-image-wrap">
          <img src="{{ asset('images/mudrovaxis-legitsv.png') }}"
               class="sv-legitimacy-image img-fluid"
               alt="{{ config('app.brand_name') }} Legitimacy">
        </div>
      </div>

      <!-- Content -->
      <div class="col-md-6 sv-legitimacy-content">

        <h3 class="sv-legitimacy-title">
          {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>

        <p class="sv-legitimacy-text">
          {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="sv-legitimacy-text">
          {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <h5 class="sv-legitimacy-subtitle">
          {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <!-- Checklist -->
        <div class="sv-legitimacy-list">
          <div class="sv-legitimacy-item">
            <i class="bi bi-check-lg"></i>
            {{ __('legitimacy.factor1') }}
          </div>
          <div class="sv-legitimacy-item">
            <i class="bi bi-check-lg"></i>
            {{ __('legitimacy.factor2') }}
          </div>
          <div class="sv-legitimacy-item">
            <i class="bi bi-check-lg"></i>
            {{ __('legitimacy.factor3') }}
          </div>
          <div class="sv-legitimacy-item">
            <i class="bi bi-check-lg"></i>
            {{ __('legitimacy.factor4') }}
          </div>
        </div>

        <!-- CTA -->
        <div class="sv-legitimacy-cta">
          <a href="#register" class="sv-legitimacy-btn">
            {{ __('legitimacy.cta') }}
          </a>
        </div>

      </div>
    </div>
  </div>
</section>

