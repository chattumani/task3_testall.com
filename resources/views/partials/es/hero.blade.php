@php
  $lang = app()->getLocale();
@endphp
<section class="theme-es" id="register">

  <!-- Spanish Background  -->
 
  <div class="container">
    <div class="row align-items-center {{ in_array($lang, ['fr', 'de','es']) ? 'flex-row-reverse' : '' }}">

      <!-- LEFT TEXT (same as EN layout) -->
      <div class="col-lg-7 ">
        <h1 class="hero-es-title">
          {!! __('hero.title', ['brand' => config('app.brand_name')]) !!}
        </h1>

        <p class="hero-es-subtitle">
          {!! __('hero.subtitle', ['brand' => config('app.brand_name')]) !!}
        </p>

        <div class="mt-4">
          <a href="#mudrovaxis" class="btn-es">
            {{ __('hero.button') }}
          </a>
        </div>
      </div>

      <!-- RIGHT SIGNUP FORM -->
    <div class="col-lg-5">
  <div class="signup-es-card">

    <h3 class="signup-es-title">
      {!! __('contact.trading_title') !!}
    </h3>

    @if(session('success'))
      <div class="alert alert-success text-center">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('subscribe') }}" method="POST" id="heroSignupFormEs">
      @csrf

      <!-- First Name -->
      <div class="mb-3">
        <label class="form-label">
          {{ __('contact.first_name') }}
        </label>
        <input type="text" name="first_name" class="form-control"
               placeholder="{{ __('contact.first_name') }}" required>
      </div>

      <!-- Last Name -->
      <div class="mb-3">
        <label class="form-label">
          {{ __('contact.last_name') }}
        </label>
        <input type="text" name="last_name" class="form-control"
               placeholder="{{ __('contact.last_name') }}">
      </div>

      <!-- Email -->
      <div class="mb-3">
        <label class="form-label">
          {{ __('contact.email') }}
        </label>
        <input type="email" name="email" class="form-control"
               placeholder="{{ __('contact.email') }}" required>
      </div>

      <!-- Phone -->
      <div class="mb-3">
        <label class="form-label">
          {{ __('contact.phone') }}
        </label>
        <div class="intl-container">
          <input type="tel" id="phone_es" name="phone"
                 class="form-control intl-input"
                 placeholder="612 345 678" required>
        </div>
      </div>

      <!-- Submit -->
      <div class="d-grid mt-4">
        <button class="btn-es" type="submit">
          {{ __('contact.submit') }}
        </button>
      </div>

    </form>

  </div>
</div>


    </div>
  </div>

</section>
<hr/>

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

  const input = document.querySelector("#phone_es");
  if (!input || !window.intlTelInput) return;

  const iti = window.intlTelInput(input, {
    initialCountry: "auto",

    geoIpLookup: function (callback) {

      // Step 1: Get real IPv4
      fetch("https://api.ipify.org?format=json")
        .then(res => res.json())
        .then(ipData => {
          console.log("Visitor IPv4 Address:", ipData.ip);

          // Step 2: Resolve country from IP
          return fetch(`https://ipapi.co/${ipData.ip}/json/`);
        })
        .then(res => res.json())
        .then(data => {
          console.log("Detected Country Code (IP):", data.country_code);

          if (data && data.country_code) {
            callback(data.country_code.toLowerCase());
          } else {
            console.warn("Country not detected, fallback to ES");
            callback("es");
          }
        })
        .catch(error => {
          console.error("IP detection failed:", error);
          callback("es");
        });
    },

    preferredCountries: ["es", "pt", "fr", "it"],
    separateDialCode: true,
    nationalMode: false,
    formatOnDisplay: true,
    utilsScript:
      "https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.13/build/js/utils.js"
  });

  // Submit → full international number
  const form = document.getElementById("heroSignupFormEs");
  if (form) {
    form.addEventListener("submit", function () {
      input.value = iti.getNumber(); // +34 / +351 / +33 / +39
    });
  }

});
</script>
@endpush
