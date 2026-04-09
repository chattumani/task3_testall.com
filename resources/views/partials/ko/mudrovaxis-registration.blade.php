<section  class="registration-sectionko hero-ko py-5">
  <div class="container">

    <!-- Heading -->
    <h2 class="text-center registration-titleko mb-5">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- Step 1 -->
      <div class="col-md-3 col-sm-6">
        <div class="reg-step h-100 text-center">
          <div class="step-icon step-1">
            <i class="bi bi-person-plus"></i>
          </div>
          <h5 class="fw-bold mb-3">{{ __('registration.step1_title') }}</h5>
          <p class="small">
            {!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3 col-sm-6">
        <div class="reg-step h-100 text-center">
          <div class="step-icon step-2">
            <i class="bi bi-envelope-check"></i>
          </div>
          <h5 class="fw-bold mb-3">{{ __('registration.step2_title') }}</h5>
          <p class="small">
            {!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3 col-sm-6">
        <div class="reg-step h-100 text-center">
          <div class="step-icon step-3">
            <i class="bi bi-cash-stack"></i>
          </div>
          <h5 class="fw-bold mb-3">{{ __('registration.step3_title') }}</h5>
          <p class="small">
            {{ __('registration.step3_text') }}
          </p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3 col-sm-6">
        <div class="reg-step h-100 text-center">
          <div class="step-icon step-4">
            <i class="bi bi-graph-up-arrow"></i>
          </div>
          <h5 class="fw-bold mb-3">{{ __('registration.step4_title') }}</h5>
          <p class="small">
            {{ __('registration.step4_text') }}
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<hr/>


<section  class="app-insight-section hero-ko py-5">
  <div class="container">

    <div class="row g-5 align-items-center">

      <!-- LEFT: Content -->
      <div class="col-md-6 text-md-start text-center">

        <h2 class="app-title mb-4">
          {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <div class="app-divider mb-4"></div>

        <p class="app-text">
          {!! __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) !!}
        </p>

        <a href="#register" class="btn btn-primary btn-lg app-cta mt-3">
          {{ __('mudrovaxis_app.button') }}
        </a>
      </div>

      <!-- RIGHT: Visual -->
      <div class="col-md-6 text-center">
        <div class="app-image-wrapper">
          <img
            src="{{ asset('images/bitcoinko.png') }}"
            class="img-fluid"
            alt="Mudrovaxis Trading">
        </div>
      </div>

    </div>

  </div>
</section>
<hr/>

<section class="benefits-ko hero-ko py-5">
  <div class="container">

    <!-- Heading -->
    <h2 class="benefits-title text-center mb-5">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- Benefit 1 -->
      <div class="col-md-4">
        <div class="benefit-card h-100">
          <div class="benefit-icon icon-blue">
            <i class="bi bi-hand-thumbs-up"></i>
          </div>
          <h5>{{ __('benefits.benefit1_title') }}</h5>
          <p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Benefit 2 -->
      <div class="col-md-4">
        <div class="benefit-card h-100">
          <div class="benefit-icon icon-teal">
            <i class="bi bi-coin"></i>
          </div>
          <h5>{{ __('benefits.benefit2_title') }}</h5>
          <p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Benefit 3 -->
      <div class="col-md-4">
        <div class="benefit-card h-100">
          <div class="benefit-icon icon-cyan">
            <i class="bi bi-cpu"></i>
          </div>
          <h5>{{ __('benefits.benefit3_title') }}</h5>
          <p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Benefit 4 -->
      <div class="col-md-4">
        <div class="benefit-card h-100">
          <div class="benefit-icon icon-indigo">
            <i class="bi bi-bar-chart-line"></i>
          </div>
          <h5>{{ __('security.benefit1_title') }}</h5>
          <p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Benefit 5 -->
      <div class="col-md-4">
        <div class="benefit-card h-100">
          <div class="benefit-icon icon-green">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>{{ __('security.benefit2_title') }}</h5>
          <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Benefit 6 -->
      <div class="col-md-4">
        <div class="benefit-card h-100">
          <div class="benefit-icon icon-orange">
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
<section id="mudrovaxis-legitimacy" class="legitimacy-ko hero-ko py-5">
  <div class="container">

    <div class="row g-5 align-items-center">

      <!-- LEFT: Image -->
      <div class="col-md-6 text-center">
        <div class="legit-image-wrapper hover-image">
          <img
            src="{{ asset('images/mudrovaxis-legitko.png') }}"
            class="img-fluid"
            alt="{{ config('app.brand_name') }} Legitimacy">
        </div>
      </div>

      <!-- RIGHT: Content -->
      <div class="col-md-6">

        <h2 class="legit-title mb-4">
          {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="legit-text">
          {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="legit-text">
          {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <h5 class="legit-subtitle mt-4 mb-3">
          {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <!-- Checklist -->
        <ul class="legit-list">
          <li>{{ __('legitimacy.factor1') }}</li>
          <li>{{ __('legitimacy.factor2') }}</li>
          <li>{{ __('legitimacy.factor3') }}</li>
          <li>{{ __('legitimacy.factor4') }}</li>
        </ul>

        <!-- CTA -->
        <a href="#register" class="btn btn-primary btn-lg legit-cta mt-4">
          {{ __('legitimacy.cta') }}
        </a>

      </div>

    </div>
  </div>
</section>

