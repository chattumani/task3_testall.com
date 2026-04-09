<section class="registration-fi-section">
  <div class="container">

    <h2 class="registration-fi-title text-center">
      {{ config('app.brand_name') }} <span class="registration-fi-highlight">Registration</span>
    </h2>

    <div class="row text-center g-4 mt-4">

      <div class="col-md-3">
        <div class="registration-fi-card">
          <div class="registration-fi-icon">
            <i class="bi bi-person-plus-fill"></i>
          </div>
          <h5 class="registration-fi-step-title">Sign Up</h5>
          <p class="registration-fi-text">
            You can create Mudrovaxis account in minutes.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="registration-fi-card">
          <div class="registration-fi-icon">
            <i class="bi bi-envelope-check-fill"></i>
          </div>
          <h5 class="registration-fi-step-title">Verify</h5>
          <p class="registration-fi-text">
            Affirm your registering, check your email.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="registration-fi-card">
          <div class="registration-fi-icon">
            <i class="bi bi-wallet2"></i>
          </div>
          <h5 class="registration-fi-step-title">Deposit</h5>
          <p class="registration-fi-text">
            At least $250 is needed to begin trading.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="registration-fi-card">
          <div class="registration-fi-icon">
            <i class="bi bi-graph-up-arrow"></i>
          </div>
          <h5 class="registration-fi-step-title">Start Trading</h5>
          <p class="registration-fi-text">
            Work with our brokers and start trading without fear.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>



<hr/>


<section class="py-5 app-fi-section">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Text -->
      <div class="col-md-6 text-md-start text-center">
        <h2 class="app-fi-title">
          {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="app-fi-text">
          {{ __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) }}
        </p>

        <a href="#register" class="btn app-fi-btn btn-lg mt-3">
          {{ __('mudrovaxis_app.button') }}
        </a>
      </div>

      <!-- Image -->
      <div class="col-md-6 text-center">
        <div class="app-fi-image-wrap">
          <img src="{{ asset('images/bitcoinfi.png') }}"
               class="app-fi-image img-fluid"
               alt="Mudrovaxis Trading">
        </div>
      </div>

    </div>
  </div>
</section>


<hr/>


<section class="py-5 benefits-fi-section">
  <div class="container">

    <h2 class="benefits-fi-title text-center mb-5">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <div class="col-md-4">
        <div class="benefits-fi-card">
          <div class="benefits-fi-icon">
            <i class="bi bi-hand-thumbs-up"></i>
          </div>
          <h5 class="benefits-fi-card-title">
            {{ __('benefits.benefit1_title') }}
          </h5>
          <p class="benefits-fi-text">
            {!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefits-fi-card">
          <div class="benefits-fi-icon">
            <i class="bi bi-coin"></i>
          </div>
          <h5 class="benefits-fi-card-title">
            {{ __('benefits.benefit2_title') }}
          </h5>
          <p class="benefits-fi-text">
            {!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefits-fi-card">
          <div class="benefits-fi-icon">
            <i class="bi bi-cpu"></i>
          </div>
          <h5 class="benefits-fi-card-title">
            {{ __('benefits.benefit3_title') }}
          </h5>
          <p class="benefits-fi-text">
            {!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefits-fi-card">
          <div class="benefits-fi-icon">
            <i class="bi bi-bar-chart-line"></i>
          </div>
          <h5 class="benefits-fi-card-title">
            {{ __('security.benefit1_title') }}
          </h5>
          <p class="benefits-fi-text">
            {!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefits-fi-card">
          <div class="benefits-fi-icon">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5 class="benefits-fi-card-title">
            {{ __('security.benefit2_title') }}
          </h5>
          <p class="benefits-fi-text">
            {!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="benefits-fi-card">
          <div class="benefits-fi-icon">
            <i class="bi bi-exclamation-triangle"></i>
          </div>
          <h5 class="benefits-fi-card-title">
            {{ __('security.benefit3_title') }}
          </h5>
          <p class="benefits-fi-text">
            {!! __('security.benefit3_text', ['brand' => config('app.brand_name')]) !!}
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<hr/>
<section class="legitimacy-fi-section py-5">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/mudrovaxis-legitfi.png') }}"
             class="legitimacy-fi-image img-fluid"
             alt="{{ config('app.brand_name') }} Legitimacy">
      </div>

      <!-- Text Right -->
      <div class="col-md-6">
        <h2 class="legitimacy-fi-title">
          {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="legitimacy-fi-text">
          {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="legitimacy-fi-text">
          {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <h5 class="legitimacy-fi-subtitle">
          {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <ul class="legitimacy-fi-list">
          <li>{{ __('legitimacy.factor1') }}</li>
          <li>{{ __('legitimacy.factor2') }}</li>
          <li>{{ __('legitimacy.factor3') }}</li>
          <li>{{ __('legitimacy.factor4') }}</li>
        </ul>

        <!-- Button -->
        <div class="mt-4">
          <a href="#register" class="btn legitimacy-fi-btn btn-lg">
            {{ __('legitimacy.cta') }}
          </a>
        </div>
      </div>

    </div>
  </div>
</section>
