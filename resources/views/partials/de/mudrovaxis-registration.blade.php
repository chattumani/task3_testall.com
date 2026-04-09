<section id="mudrovaxis-registration" class="py-5 theme-section registration-de">
  <div class="container">

    <h2 class="text-center fw-bold mb-5 display-6 registration-heading">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4 justify-content-center">

      <!-- STEP 1 -->
      <div class="col-lg-3 col-md-6">
        <div class="reg-card-de">
          <span class="step-badge">01</span>
          <div class="icon-wrapper">
            <i class="bi bi-person-check fs-2"></i>
          </div>
          <h5>{{ __('registration.step1_title') }}</h5>
          <p>{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- STEP 2 -->
      <div class="col-lg-3 col-md-6">
        <div class="reg-card-de">
          <span class="step-badge">02</span>
          <div class="icon-wrapper">
            <i class="bi bi-envelope-check fs-2"></i>
          </div>
          <h5>{{ __('registration.step2_title') }}</h5>
          <p>{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- STEP 3 -->
      <div class="col-lg-3 col-md-6">
        <div class="reg-card-de">
          <span class="step-badge">03</span>
          <div class="icon-wrapper">
            <i class="bi bi-cash-stack fs-2"></i>
          </div>
          <h5>{{ __('registration.step3_title') }}</h5>
          <p>{{ __('registration.step3_text') }}</p>
        </div>
      </div>

      <!-- STEP 4 -->
      <div class="col-lg-3 col-md-6">
        <div class="reg-card-de">
          <span class="step-badge">04</span>
          <div class="icon-wrapper">
            <i class="bi bi-graph-up-arrow fs-2"></i>
          </div>
          <h5>{{ __('registration.step4_title') }}</h5>
          <p>{{ __('registration.step4_text') }}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>



<section class="mudrovaxis-app py-5 theme-section">
  <div class="container text-center">
    <div class="row g-5 align-items-center">
      <div class="col-md-6 text-md-start text-center">
         <h3 class="mudrovaxis-title mb-4 theme-heading">
          {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>
        <p class="mudrovaxis-text">{{ __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) }}</p>
      </div>

      <div class="col-md-6 text-center">
        <div class="mudrovaxis-img-wrapper mb-4">
          <img src="{{ asset('images/bitcoinde_new.png') }}" 
               class="mudrovaxis-img img-fluid shadow-lg rounded-4" 
               alt="Mudrovaxis Trading">
        </div>
      </div>
    </div>

    <div class="mt-4">
      <a href="#register" class="btn btn-primary btn-lg" style="background: var(--themeColor); border-color: var(--themeColor);">{{ __('mudrovaxis_app.button') }}</a>
    </div>
  </div>
</section>

<hr/>

<section  class="py-5 mudrovaxis-benefits-de">
  <div class="container">

    <h2 class="text-center fw-bold mb-5 benefits-heading">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <!-- PRIMARY BENEFITS -->
    <div class="row g-4 mb-4">

      <div class="col-lg-4">
        <div class="benefit-card-de highlight">
          <div class="benefit-icon-de">
            <i class="bi bi-hand-thumbs-up"></i>
          </div>
          <h5>{{ __('benefits.benefit1_title') }}</h5>
          <p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="benefit-card-de">
          <div class="benefit-icon-de">
            <i class="bi bi-coin"></i>
          </div>
          <h5>{{ __('benefits.benefit2_title') }}</h5>
          <p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="benefit-card-de">
          <div class="benefit-icon-de">
            <i class="bi bi-cpu"></i>
          </div>
          <h5>{{ __('benefits.benefit3_title') }}</h5>
          <p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

    </div>

    <!-- SECURITY & RISK BENEFITS -->
    <div class="row g-4">

      <div class="col-lg-4">
        <div class="benefit-card-de secondary">
          <div class="benefit-icon-de">
            <i class="bi bi-bar-chart-line"></i>
          </div>
          <h5>{{ __('security.benefit1_title') }}</h5>
          <p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="benefit-card-de secondary">
          <div class="benefit-icon-de">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>{{ __('security.benefit2_title') }}</h5>
          <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="benefit-card-de secondary">
          <div class="benefit-icon-de">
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
<section id="mudrovaxis-legitimacy" class="py-5 mudrovaxis-legitimacy-de">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- CONTENT / TRUST CARD -->
      <div class="col-lg-6 order-lg-2">
        <div class="legitimacy-card">

          <h3 class="legitimacy-title">
            {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
          </h3>

          <p class="legitimacy-text">
            {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
          </p>

          <p class="legitimacy-text">
            {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
          </p>

          <h5 class="legitimacy-subtitle">
            {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
          </h5>

          <ul class="legitimacy-list">
            <li>{{ __('legitimacy.factor1') }}</li>
            <li>{{ __('legitimacy.factor2') }}</li>
            <li>{{ __('legitimacy.factor3') }}</li>
            <li>{{ __('legitimacy.factor4') }}</li>
          </ul>

          <a href="#register" class="btn legitimacy-cta">
            {{ __('legitimacy.cta') }}
          </a>

        </div>
      </div>

      <!-- IMAGE / PROOF -->
      <div class="col-lg-6 order-lg-1 text-center">
        <div class="">
          <img src="{{ asset('images/mudrovaxis-legitde.png') }}"
               alt="{{ config('app.brand_name') }} Security"
               class="mudrovaxis-img img-fluid shadow-lg rounded-4">
        </div>
      </div>

    </div>
  </div>
</section>
