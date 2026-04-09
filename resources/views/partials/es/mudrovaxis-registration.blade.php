<section class="theme-es reg-es">

  <div class="container">

    <h2 class="reg-es-title">
      {!! __('registration.heading', [
        'brand' => '<span>' . config('app.brand_name') . '</span>'
      ]) !!}
    </h2>

    <div class="row g-4">

      <div class="col-md-3 col-sm-6">
        <div class="reg-es-card">
          <div class="reg-es-icon">
            <i class="bi bi-card-text"></i>
          </div>

          <h5>{{ __('registration.step1_title') }}</h5>
          <p>{!! __('registration.step1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="reg-es-card">
          <div class="reg-es-icon">
            <i class="bi bi-person-lines-fill"></i>
          </div>

          <h5>{{ __('registration.step2_title') }}</h5>
          <p>{!! __('registration.step2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="reg-es-card">
          <div class="reg-es-icon">
            <i class="bi bi-phone-vibrate"></i>
          </div>

          <h5>{{ __('registration.step3_title') }}</h5>
          <p>{{ __('registration.step3_text') }}</p>
        </div>
      </div>

      <div class="col-md-3 col-sm-6">
        <div class="reg-es-card">
          <div class="reg-es-icon">
            <i class="bi bi-check-circle"></i>
          </div>

          <h5>{{ __('registration.step4_title') }}</h5>
          <p>{{ __('registration.step4_text') }}</p>
        </div>
      </div>

    </div>
  </div>
</section>

<hr/>


<section class="theme-es app-es">
  <div class="container">
    <div class="row g-5 align-items-center">

      <!-- TEXT -->
      <div class="col-md-6 text-md-start text-center">
        <h3 class="app-es-title">
          {!! __('mudrovaxis_app.heading', [
            'brand' => '<span>' . config('app.brand_name') . '</span>'
          ]) !!}
        </h3>

        <p class="app-es-text">
          {{ __('mudrovaxis_app.text') }}
        </p>
      </div>

      <!-- IMAGE -->
      <div class="col-md-6 text-center">
        <div class="app-es-img-wrap">
          <img src="{{ asset('images/bitcoines.png') }}"
               class="app-es-img"
               alt="Mudrovaxis Trading">
        </div>
      </div>

    </div>

    <!-- CTA -->
    <div class="text-center">
      <a href="#register" class="btn-es-cta">
        {{ __('mudrovaxis_app.button') }}
      </a>
    </div>
  </div>
</section>

<hr/>


<section class="theme-es benefit-es">
  <div class="container">

    <h2 class="benefit-es-title">
      {!! __('benefits.heading', [
        'brand' => '<span>' . config('app.brand_name') . '</span>'
      ]) !!}
    </h2>

    <div class="row g-4">

      <!-- Benefit 1 -->
      <div class="col-md-4">
        <div class="benefit-es-card">
          <div class="benefit-es-icon">
            <i class="bi bi-hand-thumbs-up"></i>
          </div>
          <h5>{{ __('benefits.benefit1_title') }}</h5>
          <p>{!! __('benefits.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Benefit 2 -->
      <div class="col-md-4">
        <div class="benefit-es-card">
          <div class="benefit-es-icon">
            <i class="bi bi-coin"></i>
          </div>
          <h5>{{ __('benefits.benefit2_title') }}</h5>
          <p>{!! __('benefits.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Benefit 3 -->
      <div class="col-md-4">
        <div class="benefit-es-card">
          <div class="benefit-es-icon">
            <i class="bi bi-cpu"></i>
          </div>
          <h5>{{ __('benefits.benefit3_title') }}</h5>
          <p>{!! __('benefits.benefit3_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Security 1 -->
      <div class="col-md-4">
        <div class="benefit-es-card">
          <div class="benefit-es-icon">
            <i class="bi bi-bar-chart-line"></i>
          </div>
          <h5>{{ __('security.benefit1_title') }}</h5>
          <p>{!! __('security.benefit1_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Security 2 -->
      <div class="col-md-4">
        <div class="benefit-es-card">
          <div class="benefit-es-icon">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>{{ __('security.benefit2_title') }}</h5>
          <p>{!! __('security.benefit2_text', ['brand' => config('app.brand_name')]) !!}</p>
        </div>
      </div>

      <!-- Security 3 -->
      <div class="col-md-4">
        <div class="benefit-es-card">
          <div class="benefit-es-icon">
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

<section class="theme-es legit-es">
  <div class="container">
    <div class="row g-4 align-items-center">

      <!-- IMAGE LEFT -->
      <div class="col-md-6 app-es-img-wrap">
        <img src="{{ asset('images/mudrovaxis-legites.png') }}"
             class="app-es-img"
             alt="{{ config('app.brand_name') }} Legitimacy">
      </div>

      <!-- TEXT RIGHT -->
      <div class="col-md-6 legit-es">

        <h3 class="legit-es-title">
          {!! __('legitimacy.heading', [
            'brand' => '<span>' . config('app.brand_name') . '</span>'
          ]) !!}
        </h3>

        <p>{!! __('legitimacy.paragraph1', ['brand' => config('app.brand_name')]) !!}</p>
        <p>{!! __('legitimacy.paragraph2', ['brand' => config('app.brand_name')]) !!}</p>

        <h5 class="legit-es-subtitle">
          {!! __('legitimacy.subheading', ['brand' => config('app.brand_name')]) !!}
        </h5>

        <div class="legit-es-list">
          <div class="legit-es-item">
            <span class="legit-es-icon"><i class="bi bi-check-lg"></i></span>
            {{ __('legitimacy.factor1') }}
          </div>
          <div class="legit-es-item">
            <span class="legit-es-icon"><i class="bi bi-check-lg"></i></span>
            {{ __('legitimacy.factor2') }}
          </div>
          <div class="legit-es-item">
            <span class="legit-es-icon"><i class="bi bi-check-lg"></i></span>
            {{ __('legitimacy.factor3') }}
          </div>
          <div class="legit-es-item">
            <span class="legit-es-icon"><i class="bi bi-check-lg"></i></span>
            {{ __('legitimacy.factor4') }}
          </div>
        </div>

        <!-- CTA -->
        <div class="mt-4">
          <a href="#register" class="btn-es-legit">
            {{ __('legitimacy.cta') }}
          </a>
        </div>

      </div>
    </div>
  </div>
</section>
