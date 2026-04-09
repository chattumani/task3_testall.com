<section class="theme-ph registration-ph">
  <div class="container">

    <!-- SECTION HEADING -->
    <h2 class="registration-ph-title text-center">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <!-- STEPS GRID -->
    <div class="row g-4 mt-5">

      <!-- STEP 1 -->
      <div class="col-md-3 col-sm-6">
        <div class="registration-ph-card" data-step="1">
          <div class="registration-ph-icon">
            <i class="bi bi-card-text"></i>
          </div>
          <h5 class="registration-ph-step-title">
            {{ __('registration.step1_title') }}
          </h5>
          <p class="registration-ph-text">
            {!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <!-- STEP 2 -->
      <div class="col-md-3 col-sm-6">
        <div class="registration-ph-card" data-step="2">
          <div class="registration-ph-icon">
            <i class="bi bi-person-lines-fill"></i>
          </div>
          <h5 class="registration-ph-step-title">
            {{ __('registration.step2_title') }}
          </h5>
          <p class="registration-ph-text">
            {!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <!-- STEP 3 -->
      <div class="col-md-3 col-sm-6">
        <div class="registration-ph-card" data-step="3">
          <div class="registration-ph-icon">
            <i class="bi bi-phone-vibrate"></i>
          </div>
          <h5 class="registration-ph-step-title">
            {{ __('registration.step3_title') }}
          </h5>
          <p class="registration-ph-text">
            {{ __('registration.step3_text') }}
          </p>
        </div>
      </div>

      <!-- STEP 4 -->
      <div class="col-md-3 col-sm-6">
        <div class="registration-ph-card" data-step="4">
          <div class="registration-ph-icon">
            <i class="bi bi-check-circle"></i>
          </div>
          <h5 class="registration-ph-step-title">
            {{ __('registration.step4_title') }}
          </h5>
          <p class="registration-ph-text">
            {{ __('registration.step4_text') }}
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<hr/>


<section  class="theme-ph">
  <div class="container text-center">
    <div class="row g-5 align-items-center">
      <div class="col-md-6 text-md-start text-center">
         <h3 class="mudrovaxis-title mb-4 theme-heading">
          {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
        </h3>
        <p id="mudrovaxis-app-fil">{{ __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) }}</p>
      </div>

      <div class="col-md-6 text-center">
        <div class="mudrovaxis-img-wrapper mb-4">
          <img src="{{ asset('images/bitcoin_fil.png') }}" 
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

<section class="theme-ph benefits-ph">
  <div class="container">

    <!-- SECTION HEADING -->
    <h2 class="benefits-ph-title text-center">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <!-- BENEFITS GRID -->
    <div class="row g-4 mt-5">

      @php
        $benefits = [
          ['icon' => 'bi-hand-thumbs-up', 'title' => 'benefits.benefit1_title', 'text' => 'benefits.benefit1_text'],
          ['icon' => 'bi-coin', 'title' => 'benefits.benefit2_title', 'text' => 'benefits.benefit2_text'],
          ['icon' => 'bi-cpu', 'title' => 'benefits.benefit3_title', 'text' => 'benefits.benefit3_text'],
          ['icon' => 'bi-bar-chart-line', 'title' => 'security.benefit1_title', 'text' => 'security.benefit1_text'],
          ['icon' => 'bi-shield-check', 'title' => 'security.benefit2_title', 'text' => 'security.benefit2_text'],
          ['icon' => 'bi-exclamation-triangle', 'title' => 'security.benefit3_title', 'text' => 'security.benefit3_text'],
        ];
      @endphp

      @foreach($benefits as $b)
      <div class="col-md-4">
        <div class="benefits-ph-card">

          <!-- ICON -->
          <div class="benefits-ph-icon">
            <i class="bi {{ $b['icon'] }}"></i>
          </div>

          <!-- TITLE -->
          <h5 class="benefits-ph-card-title">
            {{ __($b['title']) }}
          </h5>

          <!-- TEXT -->
          <p class="benefits-ph-card-text">
            {!! __($b['text'], ['brand' => config('app.brand_name')]) !!}
          </p>

        </div>
      </div>
      @endforeach

    </div>
  </div>
</section>

<hr/>
<section id="mudrovaxis-legitimacy" class="theme-ph legitimacy-ph">
  <div class="container">

    <div class="row g-5 align-items-center">

      <!-- IMAGE -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/mudrovaxis-legitfil.png') }}" 
             class="legitimacy-ph-img img-fluid"
             alt="{{ config('app.brand_name') }} Legitimacy">
      </div>

      <!-- CONTENT -->
      <div class="col-md-6 legitimacy-ph-content">

        <h2 class="legitimacy-ph-title">
          {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="legitimacy-ph-text">
          {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="legitimacy-ph-text">
          {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <h5 class="legitimacy-ph-subtitle">
          {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <!-- TRUST POINTS -->
        <div class="legitimacy-ph-points">

          <div class="legitimacy-ph-point">
            <i class="bi bi-shield-check"></i>
            <span>{{ __('legitimacy.factor1') }}</span>
          </div>

          <div class="legitimacy-ph-point">
            <i class="bi bi-lock-fill"></i>
            <span>{{ __('legitimacy.factor2') }}</span>
          </div>

          <div class="legitimacy-ph-point">
            <i class="bi bi-bar-chart-line"></i>
            <span>{{ __('legitimacy.factor3') }}</span>
          </div>

          <div class="legitimacy-ph-point">
            <i class="bi bi-award"></i>
            <span>{{ __('legitimacy.factor4') }}</span>
          </div>

        </div>

        <!-- CTA -->
        <a href="#register" class="hero-btn-ph mt-4 d-inline-block">
          {{ __('legitimacy.cta') }}
        </a>

      </div>

    </div>
  </div>
</section>
