<section class="registration-en registration-diagonal-en py-5 hero-en">
  <div class="container">
    <h2 class="text-center fw-bold mb-5 registration-title-en">
      {{ config('app.brand_name') }} <span>Registration</span>
    </h2>

    <div class="row text-center g-4">

      <div class="col-md-3">
        <div class="reg-step-en">
          <i class="bi bi-person-plus-fill"></i>
          <h5>Sign Up</h5>
          <p>You can create Mudrovaxis account in minutes.</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="reg-step-en">
          <i class="bi bi-envelope-check-fill"></i>
          <h5>Verify</h5>
          <p>Affirm your registering, check your email.</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="reg-step-en">
          <i class="bi bi-wallet2"></i>
          <h5>Deposit</h5>
          <p>At least $250 is needed to begin trading.</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="reg-step-en">
          <i class="bi bi-graph-up-arrow"></i>
          <h5>Start Trading</h5>
          <p>Work with our brokers and start trading without fear.</p>
        </div>
      </div>

    </div>
  </div>
</section>


<hr/>


<section class="hero-en mudrovaxis-app-en py-5">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- Text -->
      <div class="col-md-6 text-md-start text-center">
        <h2 class="mudrovaxis-app-title-en mb-4">
          {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="mudrovaxis-app-text-en">
          {{ __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) }}
        </p>

        <a href="#register" class="btn mudrovaxis-app-btn-en btn-lg mt-3">
          {{ __('mudrovaxis_app.button') }}
        </a>
      </div>

      <!-- Image -->
      <div class="col-md-6 text-center">
        <div class="mudrovaxis-img-wrapper-en">
          <img src="{{ asset('images/bitcoin.png') }}"
               class="mudrovaxis-img-en img-fluid"
               alt="Mudrovaxis Trading">
        </div>
      </div>

    </div>
  </div>
</section>

<hr/>


<section id="mudrovaxis-benefits-en" class="hero-en benefits-en py-5">
  <div class="container">

    <h2 class="text-center fw-bold mb-5 benefits-title-en">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="benefit-card-en">
          <i class="bi bi-hand-thumbs-up"></i>
          <h5>{{ __('benefits.benefit1_title') }}</h5>
          <p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="benefit-card-en">
          <i class="bi bi-coin"></i>
          <h5>{{ __('benefits.benefit2_title') }}</h5>
          <p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="benefit-card-en">
          <i class="bi bi-cpu"></i>
          <h5>{{ __('benefits.benefit3_title') }}</h5>
          <p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-4">
        <div class="benefit-card-en">
          <i class="bi bi-bar-chart-line"></i>
          <h5>{{ __('security.benefit1_title') }}</h5>
          <p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="col-md-4">
        <div class="benefit-card-en">
          <i class="bi bi-shield-check"></i>
          <h5>{{ __('security.benefit2_title') }}</h5>
          <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="col-md-4">
        <div class="benefit-card-en">
          <i class="bi bi-exclamation-triangle"></i>
          <h5>{{ __('security.benefit3_title') }}</h5>
          <p>{!! __('security.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>
<section id="mudrovaxis-legitimacy" class="hero-en ">
  <div class="container">
    <div class="row g-4 align-items-center">
      
      <!-- Image Left -->
      <div class="col-md-6 text-center">
        <img src="{{ asset('images/mudrovaxis-legit.png') }}" 
             class="mudrovaxis-img img-fluid shadow-lg rounded-4" 
             alt="{{ config('app.brand_name') }} Legitimacy">
      </div>

      <!-- Text Right -->
      <div class="col-md-6">
        <h3>{!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}</h3>
        <p>{!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}</p>
        <p>{!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}</p>

        <h5 class="mudrovaxis-subtitle">{!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}</h5>

        <div class="mudrovaxis-attributes">
          <div class="mudrovaxis-item"><i class="bi bi-check-lg theme-icon"></i> {{ __('legitimacy.factor1') }}</div>
          <div class="mudrovaxis-item"><i class="bi bi-check-lg theme-icon"></i> {{ __('legitimacy.factor2') }}</div>
          <div class="mudrovaxis-item"><i class="bi bi-check-lg theme-icon"></i> {{ __('legitimacy.factor3') }}</div>
          <div class="mudrovaxis-item"><i class="bi bi-check-lg theme-icon"></i> {{ __('legitimacy.factor4') }}</div>
        </div>

        <!-- Button -->
        <div class="mt-4">
          <a href="#register" class="btn btn-primary btn-lg" style="background: var(--themeColor); border-color: var(--themeColor);">{{ __('legitimacy.cta') }}</a>
        </div>
      </div>

    </div>
  </div>
</section>
