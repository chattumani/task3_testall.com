<section id="mudrovaxis-registration" class="py-5 theme-sectioncs">
  <div class="container">

    <!-- SECTION HEADING -->
    <div class="text-center mb-5">
      <h2 class="fw-bold display-6 text-white">
        {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
      </h2>
    </div>

    <!-- REGISTRATION FLOW CARD -->
    <div class="registration-wrapper">

      <div class="row g-4">

        <!-- STEP 1 -->
        <div class="col-lg-3 col-md-6">
          <div class="reg-step-card">
            <div class="step-icon">
              <i class="bi bi-person-plus"></i>
            </div>
            <h5>{{ __('registration.step1_title') }}</h5>
            <p>{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
          </div>
        </div>

        <!-- STEP 2 -->
        <div class="col-lg-3 col-md-6">
          <div class="reg-step-card">
            <div class="step-icon">
              <i class="bi bi-envelope-check"></i>
            </div>
            <h5>{{ __('registration.step2_title') }}</h5>
            <p>{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
          </div>
        </div>

        <!-- STEP 3 -->
        <div class="col-lg-3 col-md-6">
          <div class="reg-step-card">
            <div class="step-icon">
              <i class="bi bi-wallet2"></i>
            </div>
            <h5>{{ __('registration.step3_title') }}</h5>
            <p>{{ __('registration.step3_text') }}</p>
          </div>
        </div>

        <!-- STEP 4 -->
        <div class="col-lg-3 col-md-6">
          <div class="reg-step-card">
            <div class="step-icon">
              <i class="bi bi-graph-up-arrow"></i>
            </div>
            <h5>{{ __('registration.step4_title') }}</h5>
            <p>{{ __('registration.step4_text') }}</p>
          </div>
        </div>

      </div>

    </div>

  </div>
</section>
<hr/>



<section id="mudrovaxis_app" class="py-5 theme-sectioncs">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- LEFT CONTENT CARD -->
      <div class="col-lg-6">
        <div class="app-content-card">

          <h3 class="fw-bold mb-4 theme-heading">
            {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
          </h3>

          <p class="app-text">
            {{ __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) }}
          </p>

          <div class="mt-4">
            <a href="#register" class="btn btn-primary btn-lg app-btn">
              {{ __('mudrovaxis_app.button') }}
            </a>
          </div>

        </div>
      </div>

      <!-- RIGHT IMAGE -->
      <div class="col-lg-6 text-center">
        <div class="app-image-wrapper">
          <img src="{{ asset('images/bitcoincs.png') }}"
               class="img-fluid rounded-4 shadow-lg"
               alt="Mudrovaxis Trading App">
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>
<section id="mudrovaxis-benefits" class="py-5 theme-sectioncs">
  <div class="container">

    <!-- SECTION HEADING -->
    <div class="text-center mb-5">
      <h2 class="fw-bold display-6 text-white">
        {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
      </h2>
    </div>

    <!-- BENEFITS WRAPPER -->
    <div class="benefits-wrapper">

      <div class="row g-4">

        <!-- Card 1 -->
        <div class="col-md-4">
          <div class="benefit-card-new">
            <div class="benefit-icon-new">
              <i class="bi bi-hand-thumbs-up"></i>
            </div>
            <h5>{{ __('benefits.benefit1_title') }}</h5>
            <p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="col-md-4">
          <div class="benefit-card-new">
            <div class="benefit-icon-new">
              <i class="bi bi-coin"></i>
            </div>
            <h5>{{ __('benefits.benefit2_title') }}</h5>
            <p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-4">
          <div class="benefit-card-new">
            <div class="benefit-icon-new">
              <i class="bi bi-cpu"></i>
            </div>
            <h5>{{ __('benefits.benefit3_title') }}</h5>
            <p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
          </div>
        </div>

        <!-- Card 4 -->
        <div class="col-md-4">
          <div class="benefit-card-new">
            <div class="benefit-icon-new">
              <i class="bi bi-bar-chart-line"></i>
            </div>
            <h5>{{ __('security.benefit1_title') }}</h5>
            <p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
          </div>
        </div>

        <!-- Card 5 -->
        <div class="col-md-4">
          <div class="benefit-card-new">
            <div class="benefit-icon-new">
              <i class="bi bi-shield-check"></i>
            </div>
            <h5>{{ __('security.benefit2_title') }}</h5>
            <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
          </div>
        </div>

        <!-- Card 6 -->
        <div class="col-md-4">
          <div class="benefit-card-new">
            <div class="benefit-icon-new">
              <i class="bi bi-exclamation-triangle"></i>
            </div>
            <h5>{{ __('security.benefit3_title') }}</h5>
            <p>{!! __('security.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

<hr/>
<section id="mudrovaxis-legitimacy" class="py-5 theme-sectioncs">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- LEFT IMAGE -->
      <div class="col-lg-6 text-center">
        <div class="legitimacy-image-wrapper">
          <img src="{{ asset('images/mudrovaxis-legitcs.png') }}"
               class="mudrovaxis-img img-fluid"
               alt="{{ config('app.brand_name') }} Legitimacy">
        </div>
      </div>

      <!-- RIGHT CONTENT CARD -->
      <div class="col-lg-6">
        <div class="legitimacy-content-card">

          <h3 class="fw-bold mb-3">
            {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
          </h3>

          <p class="content-text">
            {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
          </p>

          <p class="content-text">
            {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
          </p>

          <h5 class="mudrovaxis-subtitle mt-4">
            {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
          </h5>

          <!-- TRUST POINTS -->
          <div class="trust-list mt-3">
            <div class="trust-item">
              <span class="trust-icon"><i class="bi bi-check-lg"></i></span>
              {{ __('legitimacy.factor1') }}
            </div>
            <div class="trust-item">
              <span class="trust-icon"><i class="bi bi-check-lg"></i></span>
              {{ __('legitimacy.factor2') }}
            </div>
            <div class="trust-item">
              <span class="trust-icon"><i class="bi bi-check-lg"></i></span>
              {{ __('legitimacy.factor3') }}
            </div>
            <div class="trust-item">
              <span class="trust-icon"><i class="bi bi-check-lg"></i></span>
              {{ __('legitimacy.factor4') }}
            </div>
          </div>

          <!-- CTA -->
          <div class="mt-4">
            <a href="#register" class="btn btn-primary btn-lg legitimacy-btn">
              {{ __('legitimacy.cta') }}
            </a>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>
