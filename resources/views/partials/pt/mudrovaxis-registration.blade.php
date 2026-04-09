<section  class="registration-pt">
  <div class="container">

    <h2 class="text-center registration-title-pt mb-5">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <div class="col-md-3 col-sm-6">
        <div class="registration-card-pt">
          <span class="step-number-pt">01</span>
          <div class="icon-circle-pt">
            <i class="bi bi-person-plus"></i>
          </div>
          <h5>{{ __('registration.step1_title') }}</h5>
          <p>{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="registration-card-pt">
          <span class="step-number-pt">02</span>
          <div class="icon-circle-pt">
            <i class="bi bi-envelope-check"></i>
          </div>
          <h5>{{ __('registration.step2_title') }}</h5>
          <p>{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="registration-card-pt">
          <span class="step-number-pt">03</span>
          <div class="icon-circle-pt">
            <i class="bi bi-cash-stack"></i>
          </div>
          <h5>{{ __('registration.step3_title') }}</h5>
          <p>{{ __('registration.step3_text') }}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="registration-card-pt">
          <span class="step-number-pt">04</span>
          <div class="icon-circle-pt">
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



<section id="" class="mudrovaxis-app-pt">
  <div class="container">
    
    <!-- FIXED CARD -->
    <div class="mudrovaxis-app-card-pt">
      <div class="row g-5 align-items-center">

        <!-- Text -->
        <div class="col-md-6 text-md-start text-center">
          <h3 class="mudrovaxis-app-title-pt">
            {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
          </h3>

          <p class="mudrovaxis-app-text-pt">
            {!! __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) !!}
          </p>

          <a href="#register" class="btn mudrovaxis-app-btn-pt mt-3">
            {{ __('mudrovaxis_app.button') }}
          </a>
        </div>

        <!-- Image -->
        <div class="col-md-6 text-center">
          <img src="{{ asset('images/bitcoinpt.png') }}"
               class="mudrovaxis-app-img-pt img-fluid"
               alt="Mudrovaxis Trading">
        </div>

      </div>
    </div>

  </div>
</section>
<hr/>

<section  class="mudrovaxis-benefits-pt hero-pt">
  <div class="container">

    <h2 class="text-center  mb-5">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-md-4">
        <div class="benefit-card-pt">
          <div class="benefit-icon-pt">
            <i class="bi bi-hand-thumbs-up"></i>
          </div>
          <h5>{{ __('benefits.benefit1_title') }}</h5>
          <p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-4">
        <div class="benefit-card-pt">
          <div class="benefit-icon-pt">
            <i class="bi bi-coin"></i>
          </div>
          <h5>{{ __('benefits.benefit2_title') }}</h5>
          <p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-4">
        <div class="benefit-card-pt">
          <div class="benefit-icon-pt">
            <i class="bi bi-cpu"></i>
          </div>
          <h5>{{ __('benefits.benefit3_title') }}</h5>
          <p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-4">
        <div class="benefit-card-pt">
          <div class="benefit-icon-pt">
            <i class="bi bi-bar-chart-line"></i>
          </div>
          <h5>{{ __('security.benefit1_title') }}</h5>
          <p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="col-md-4">
        <div class="benefit-card-pt">
          <div class="benefit-icon-pt">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>{{ __('security.benefit2_title') }}</h5>
          <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="col-md-4">
        <div class="benefit-card-pt">
          <div class="benefit-icon-pt">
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
<section id="mudrovaxis-legitimacy" class="mudrovaxis-legitimacy-pt">
  <div class="container">

    <!-- CARD -->
    <div class="legitimacy-card-pt">
      <div class="row g-5 align-items-center">

        <!-- Image -->
        <div class="col-md-6 text-center">
          <img src="{{ asset('images/mudrovaxis-legitpt.png') }}" 
               class="legitimacy-img-pt img-fluid"
               alt="{{ config('app.brand_name') }} Legitimacy">
        </div>

        <!-- Text -->
        <div class="col-md-6">
          <h3 class="legitimacy-title-pt">
            {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
          </h3>

          <p class="legitimacy-text-pt">
            {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
          </p>

          <p class="legitimacy-text-pt">
            {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
          </p>

          <h5 class="legitimacy-subtitle-pt">
            {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
          </h5>

          <ul class="legitimacy-list-pt">
            <li><i class="bi bi-check-lg"></i> {{ __('legitimacy.factor1') }}</li>
            <li><i class="bi bi-check-lg"></i> {{ __('legitimacy.factor2') }}</li>
            <li><i class="bi bi-check-lg"></i> {{ __('legitimacy.factor3') }}</li>
            <li><i class="bi bi-check-lg"></i> {{ __('legitimacy.factor4') }}</li>
          </ul>

          <a href="#register" class="btn legitimacy-btn-pt mt-3">
            {{ __('legitimacy.cta') }}
          </a>
        </div>

      </div>
    </div>

  </div>
</section>
