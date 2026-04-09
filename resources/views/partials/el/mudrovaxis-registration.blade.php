<section class="theme-el registration-el">
  <div class="container">

    <!-- SECTION HEADING -->
    <h2 class="registration-el-title text-center mb-5">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <!-- STEPS GRID -->
    <div class="row g-4">

      <!-- STEP 1 -->
      <div class="col-md-3 col-sm-6">
        <div class="registration-el-card" data-step="1">
          <div class="registration-el-icon">
            <i class="bi bi-card-text"></i>
          </div>
          <h5 class="registration-el-step-title">
            {{ __('registration.step1_title') }}
          </h5>
          <p class="registration-el-text">
            {!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <!-- STEP 2 -->
      <div class="col-md-3 col-sm-6">
        <div class="registration-el-card" data-step="2">
          <div class="registration-el-icon">
            <i class="bi bi-person-lines-fill"></i>
          </div>
          <h5 class="registration-el-step-title">
            {{ __('registration.step2_title') }}
          </h5>
          <p class="registration-el-text">
            {!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <!-- STEP 3 -->
      <div class="col-md-3 col-sm-6">
        <div class="registration-el-card" data-step="3">
          <div class="registration-el-icon">
            <i class="bi bi-phone-vibrate"></i>
          </div>
          <h5 class="registration-el-step-title">
            {{ __('registration.step3_title') }}
          </h5>
          <p class="registration-el-text">
            {{ __('registration.step3_text') }}
          </p>
        </div>
      </div>

      <!-- STEP 4 -->
      <div class="col-md-3 col-sm-6">
        <div class="registration-el-card" data-step="4">
          <div class="registration-el-icon">
            <i class="bi bi-check-circle"></i>
          </div>
          <h5 class="registration-el-step-title">
            {{ __('registration.step4_title') }}
          </h5>
          <p class="registration-el-text">
            {{ __('registration.step4_text') }}
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<hr/>


<section  class="theme-el">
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
          <img src="{{ asset('images/bitcoinel.png') }}" 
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


<section  class="theme-el benefits-el">
  <div class="container">

    <!-- SECTION TITLE -->
    <h2 class="benefits-el-title text-center mb-5">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- BENEFIT 1 -->
      <div class="col-md-4">
        <div class="benefits-el-card">
          <div class="benefits-el-icon">
            <i class="bi bi-hand-thumbs-up"></i>
          </div>
          <h5 class="benefits-el-card-title">
            {{ __('benefits.benefit1_title') }}
          </h5>
          <p class="benefits-el-card-text">
            {!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <!-- BENEFIT 2 -->
      <div class="col-md-4">
        <div class="benefits-el-card">
          <div class="benefits-el-icon">
            <i class="bi bi-coin"></i>
          </div>
          <h5 class="benefits-el-card-title">
            {{ __('benefits.benefit2_title') }}
          </h5>
          <p class="benefits-el-card-text">
            {!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <!-- BENEFIT 3 -->
      <div class="col-md-4">
        <div class="benefits-el-card">
          <div class="benefits-el-icon">
            <i class="bi bi-cpu"></i>
          </div>
          <h5 class="benefits-el-card-title">
            {{ __('benefits.benefit3_title') }}
          </h5>
          <p class="benefits-el-card-text">
            {!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <!-- SECURITY 1 -->
      <div class="col-md-4">
        <div class="benefits-el-card">
          <div class="benefits-el-icon">
            <i class="bi bi-bar-chart-line"></i>
          </div>
          <h5 class="benefits-el-card-title">
            {{ __('security.benefit1_title') }}
          </h5>
          <p class="benefits-el-card-text">
            {!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <!-- SECURITY 2 -->
      <div class="col-md-4">
        <div class="benefits-el-card">
          <div class="benefits-el-icon">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5 class="benefits-el-card-title">
            {{ __('security.benefit2_title') }}
          </h5>
          <p class="benefits-el-card-text">
            {!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <!-- SECURITY 3 -->
      <div class="col-md-4">
        <div class="benefits-el-card">
          <div class="benefits-el-icon">
            <i class="bi bi-exclamation-triangle"></i>
          </div>
          <h5 class="benefits-el-card-title">
            {{ __('security.benefit3_title') }}
          </h5>
          <p class="benefits-el-card-text">
            {!! __('security.benefit3_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<hr/>
<section id="mudrovaxis-legitimacy" class="theme-el legitimacy-el">
  <div class="container">

    <div class="row g-5 align-items-center">

      <!-- IMAGE -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/mudrovaxis-legitel.png') }}" 
             class="legitimacy-el-img img-fluid"
             alt="{{ config('app.brand_name') }} Legitimacy">
      </div>

      <!-- CONTENT -->
      <div class="col-md-6 legitimacy-el-content">

        <h2 class="legitimacy-el-title">
          {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="legitimacy-el-text">
          {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="legitimacy-el-text">
          {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <h5 class="legitimacy-el-subtitle">
          {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <!-- TRUST POINTS -->
        <div class="legitimacy-el-points">

          <div class="legitimacy-el-point">
            <i class="bi bi-shield-check"></i>
            <span>{{ __('legitimacy.factor1') }}</span>
          </div>

          <div class="legitimacy-el-point">
            <i class="bi bi-lock-fill"></i>
            <span>{{ __('legitimacy.factor2') }}</span>
          </div>

          <div class="legitimacy-el-point">
            <i class="bi bi-bar-chart-line"></i>
            <span>{{ __('legitimacy.factor3') }}</span>
          </div>

          <div class="legitimacy-el-point">
            <i class="bi bi-award"></i>
            <span>{{ __('legitimacy.factor4') }}</span>
          </div>

        </div>

        <!-- CTA -->
        <a href="#register" class="hero-btn-el mt-4 d-inline-block">
          {{ __('legitimacy.cta') }}
        </a>

      </div>

    </div>
  </div>
</section>
