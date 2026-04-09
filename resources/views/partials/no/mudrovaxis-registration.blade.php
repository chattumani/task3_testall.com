<section class="py-5 registration-no hero-no">
  <div class="container">

    <h2 class="registration-no-heading">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- Step 1 -->
      <div class="col-md-3 col-sm-6">
        <div class="registration-no-card">
          <div class="registration-no-icon">
            <i class="bi bi-person-plus"></i>
          </div>
          <h5>{{ __('registration.step1_title') }}</h5>
          <p>{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-3 col-sm-6">
        <div class="registration-no-card">
          <div class="registration-no-icon">
            <i class="bi bi-envelope-check"></i>
          </div>
          <h5>{{ __('registration.step2_title') }}</h5>
          <p>{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-3 col-sm-6">
        <div class="registration-no-card">
          <div class="registration-no-icon">
            <i class="bi bi-cash-stack"></i>
          </div>
          <h5>{{ __('registration.step3_title') }}</h5>
          <p>{{ __('registration.step3_text') }}</p>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-3 col-sm-6">
        <div class="registration-no-card">
          <div class="registration-no-icon">
            <i class="bi bi-graph-up-arrow"></i>
          </div>
          <h5>{{ __('registration.step4_title') }}</h5>
          <p>{{ __('registration.step4_text') }}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr class="hr-norway">



<section  class="hero-no py-5 ">
  <div class="container text-center">
    <div class="row g-5 align-items-center">
      <div class="col-md-6 text-md-start text-center mudrovaxis-app-no">

  <h3 class="mudrovaxis-app-no-heading">
    {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
  </h3>

  <p class="mudrovaxis-app-no-text">
    {!! __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) !!}
  </p>

</div>

      <div class="col-md-6 text-center">
        <div class="mudrovaxis-img-wrapper mb-4">
          <img src="{{ asset('images/bitcoinno.png') }}" 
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
<hr class="hr-norway">


<section id="benefitno" class="py-5 benefits-no hero-no">
  <div class="container">

    <h2 class="benefits-no-heading">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- Benefit 1 -->
      <div class="col-md-4">
        <div class="benefits-no-card">
          <div class="benefits-no-icon">
            <i class="bi bi-hand-thumbs-up"></i>
          </div>
          <h5>{{ __('benefits.benefit1_title') }}</h5>
          <p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Benefit 2 -->
      <div class="col-md-4">
        <div class="benefits-no-card">
          <div class="benefits-no-icon">
            <i class="bi bi-coin"></i>
          </div>
          <h5>{{ __('benefits.benefit2_title') }}</h5>
          <p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Benefit 3 -->
      <div class="col-md-4">
        <div class="benefits-no-card">
          <div class="benefits-no-icon">
            <i class="bi bi-cpu"></i>
          </div>
          <h5>{{ __('benefits.benefit3_title') }}</h5>
          <p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Security 1 -->
      <div class="col-md-4">
        <div class="benefits-no-card">
          <div class="benefits-no-icon">
            <i class="bi bi-bar-chart-line"></i>
          </div>
          <h5>{{ __('security.benefit1_title') }}</h5>
          <p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Security 2 -->
      <div class="col-md-4">
        <div class="benefits-no-card">
          <div class="benefits-no-icon">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>{{ __('security.benefit2_title') }}</h5>
          <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Security 3 -->
      <div class="col-md-4">
        <div class="benefits-no-card">
          <div class="benefits-no-icon">
            <i class="bi bi-exclamation-triangle"></i>
          </div>
          <h5>{{ __('security.benefit3_title') }}</h5>
          <p>{!! __('security.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr class="hr-norway">
<section id="mudrovaxis-legitimacy" class="hero-no">
  <div class="container">
    <div class="row g-4 align-items-center">
      
      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/mudrovaxis-legitno.png') }}" 
             class="mudrovaxis-img img-fluid shadow-lg rounded-4" 
             alt="{{ config('app.brand_name') }} Legitimacy">
      </div>

      <!-- Text Right -->
   <div class="col-md-6 legitimacy-no">

  <h3 class="legitimacy-no-heading">
    {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
  </h3>

  <p class="legitimacy-no-text">
    {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
  </p>

  <p class="legitimacy-no-text">
    {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
  </p>

  <h5 class="legitimacy-no-subheading">
    {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
  </h5>

  <div class="legitimacy-no-list">
    <div class="legitimacy-no-item">
      <i class="bi bi-shield-check"></i>
      {{ __('legitimacy.factor1') }}
    </div>

    <div class="legitimacy-no-item">
      <i class="bi bi-lock-fill"></i>
      {{ __('legitimacy.factor2') }}
    </div>

    <div class="legitimacy-no-item">
      <i class="bi bi-patch-check"></i>
      {{ __('legitimacy.factor3') }}
    </div>

    <div class="legitimacy-no-item">
      <i class="bi bi-eye"></i>
      {{ __('legitimacy.factor4') }}
    </div>
  </div>

  <!-- CTA -->
  <div class="mt-4">
    <a href="#register" class="btn legitimacy-no-btn">
      {{ __('legitimacy.cta') }}
    </a>
  </div>

</div>


    </div>
  </div>
</section>
