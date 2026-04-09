<section id="mudrovaxis-registration" class="theme-fr mudrovaxis-registration-fr">
  <div class="container">

    <!-- Heading -->
    <h2 class="mudrovaxis-reg-title-fr text-center mb-5">
      {!! __('registration.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <!-- Steps Grid -->
    <div class="row g-4">

      <!-- Step 1 -->
      <div class="col-md-6">
        <div class="mudrovaxis-reg-card-fr">
          <div class="mudrovaxis-reg-icon-fr">
            <i class="bi bi-card-checklist"></i>
          </div>
          <div>
            <h4 class="mudrovaxis-reg-step-title-fr">
              {{ __('registration.step1_title') }}
            </h4>
            <p class="mudrovaxis-reg-text-fr">
              {!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}
            </p>
          </div>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-6">
        <div class="mudrovaxis-reg-card-fr">
          <div class="mudrovaxis-reg-icon-fr">
            <i class="bi bi-person-lines-fill"></i>
          </div>
          <div>
            <h4 class="mudrovaxis-reg-step-title-fr">
              {{ __('registration.step2_title') }}
            </h4>
            <p class="mudrovaxis-reg-text-fr">
              {!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}
            </p>
          </div>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-6">
        <div class="mudrovaxis-reg-card-fr">
          <div class="mudrovaxis-reg-icon-fr">
            <i class="bi bi-phone-vibrate"></i>
          </div>
          <div>
            <h4 class="mudrovaxis-reg-step-title-fr">
              {{ __('registration.step3_title') }}
            </h4>
            <p class="mudrovaxis-reg-text-fr">
              {{ __('registration.step3_text') }}
            </p>
          </div>
        </div>
      </div>

      <!-- Step 4 -->
      <div class="col-md-6">
        <div class="mudrovaxis-reg-card-fr">
          <div class="mudrovaxis-reg-icon-fr">
            <i class="bi bi-check2-circle"></i>
          </div>
          <div>
            <h4 class="mudrovaxis-reg-step-title-fr">
              {{ __('registration.step4_title') }}
            </h4>
            <p class="mudrovaxis-reg-text-fr">
              {{ __('registration.step4_text') }}
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<hr/>



<section class="theme-fr mudrovaxis-app-fr">
  <div class="container">

    <div class="row g-5 align-items-center">

      <!-- IMAGE LEFT -->
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images/bitcoinfr.png') }}" 
             class="mudrovaxis-app-img-fr img-fluid"
             alt="Mudrovaxis Trading">
      </div>

      <!-- CONTENT RIGHT -->
      <div class="col-lg-6 mudrovaxis-app-content-fr">
        
        <h2 class="mudrovaxis-app-title-fr">
          {!! __('mudrovaxis_app.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="mudrovaxis-app-text-fr">
          {{ __('mudrovaxis_app.text', ['brand' => config('app.brand_name')]) }}
        </p>

        <!-- Feature Points -->
      

        <!-- BUTTON -->
        <a href="#register" class="hero-btn-fr">
          {{ __('mudrovaxis_app.button') }}
        </a>

      </div>
    </div>

  </div>
</section>
<hr/>




<section class="theme-fr mudrovaxis-benefits-fr">
  <div class="container">

    <!-- SECTION HEADING -->
    <h2 class="mudrovaxis-benefits-title-fr text-center mb-5">
      {!! __('benefits.heading', ['brand' => config('app.brand_name')]) !!}
    </h2>

    <!-- BENEFITS GRID -->
    <div class="row g-4">

      @php
        $benefits = [
          ['icon' => 'bi-hand-thumbs-up',       'title' => 'benefits.benefit1_title', 'text' => 'benefits.benefit1_text'],
          ['icon' => 'bi-coin',                 'title' => 'benefits.benefit2_title', 'text' => 'benefits.benefit2_text'],
          ['icon' => 'bi-cpu',                  'title' => 'benefits.benefit3_title', 'text' => 'benefits.benefit3_text'],
          ['icon' => 'bi-bar-chart-line',       'title' => 'security.benefit1_title', 'text' => 'security.benefit1_text'],
          ['icon' => 'bi-shield-check',         'title' => 'security.benefit2_title', 'text' => 'security.benefit2_text'],
          ['icon' => 'bi-exclamation-triangle', 'title' => 'security.benefit3_title', 'text' => 'security.benefit3_text'],
        ];
      @endphp

      @foreach($benefits as $b)
      <div class="col-md-4">
        <div class="mudrovaxis-benefit-card-fr">

          <!-- ICON -->
          <div class="mudrovaxis-benefit-icon-fr">
            <i class="bi {{ $b['icon'] }}"></i>
          </div>

          <!-- TITLE -->
          <h4 class="mudrovaxis-benefit-title-fr">
            {{ __($b['title']) }}
          </h4>

          <!-- TEXT -->
          <p class="mudrovaxis-benefit-text-fr">
            {!! __($b['text'], ['brand' => config('app.brand_name')]) !!}
          </p>

        </div>
      </div>
      @endforeach

    </div>
  </div>
</section>


<!-- BENEFIT CARD HOVER EFFECT -->



<section id="mudrovaxis-legitimacy" class="theme-fr mudrovaxis-legitimacy-fr">
  <div class="container">

    <div class="row g-5 align-items-center">

      <!-- IMAGE BLOCK -->
      <div class="col-lg-6 text-center">
        <img src="{{ asset('images/mudrovaxis-legitfr.png') }}"
             class="mudrovaxis-legit-img-fr img-fluid"
             alt="{{ config('app.brand_name') }} Legitimacy">
      </div>

      <!-- CONTENT BLOCK -->
      <div class="col-lg-6 mudrovaxis-legit-content-fr">

        <h2 class="mudrovaxis-legit-title-fr">
          {!! __('legitimacy.heading', ['brand' => config('app.brand_name')]) !!}
        </h2>

        <p class="mudrovaxis-legit-text-fr">
          {!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}
        </p>

        <p class="mudrovaxis-legit-text-fr">
          {!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}
        </p>

        <h4 class="mudrovaxis-legit-subtitle-fr">
          {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
        </h4>

        <!-- TRUST POINTS -->
        <div class="row g-3 mt-3">

          <div class="col-md-6">
            <div class="mudrovaxis-legit-point-fr">
              <i class="bi bi-shield-check"></i>
              <span>{{ __('legitimacy.factor1') }}</span>
            </div>
          </div>

          <div class="col-md-6">
            <div class="mudrovaxis-legit-point-fr">
              <i class="bi bi-lock-fill"></i>
              <span>{{ __('legitimacy.factor2') }}</span>
            </div>
          </div>

          <div class="col-md-6">
            <div class="mudrovaxis-legit-point-fr">
              <i class="bi bi-bar-chart-line"></i>
              <span>{{ __('legitimacy.factor3') }}</span>
            </div>
          </div>

          <div class="col-md-6">
            <div class="mudrovaxis-legit-point-fr">
              <i class="bi bi-award"></i>
              <span>{{ __('legitimacy.factor4') }}</span>
            </div>
          </div>

        </div>

        <!-- CTA -->
        <a href="#register" class="hero-btn-fr mt-4 d-inline-block">
          {{ __('legitimacy.cta') }}
        </a>

      </div>
    </div>
  </div>
</section>


