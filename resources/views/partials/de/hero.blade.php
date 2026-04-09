@php
  $lang = app()->getLocale();
@endphp

<section class="hero-section de-hero">

  <!-- Germany Background Image -->
  <div class="hero-bg"></div>

  <div class="container">
    <div class="row align-items-center {{ in_array($lang, ['fr', 'de']) ? 'flex-row-reverse' : '' }}">

      <!-- LEFT TEXT -->
      <div class="col-lg-7 hero-text-cs">
        <h1 class="hero-title">
          {!! __('hero.title', ['brand' => config('app.brand_name')]) !!}
        </h1>

        <p class="lead hero-sub">
          {!! __('hero.subtitle', ['brand' => config('app.brand_name')]) !!}
        </p>

        <div class="mt-4">
          <a href="#mudrovaxis" class="btn btn-outline-light btn-lg me-2">
            {{ __('hero.button') }}
          </a>
        </div>
      </div>

      <!-- RIGHT SIGNUP FORM -->
      <div class="col-lg-5">
        <div class="signup-card p-4">

          <h3 class="text-center signup-title mb-3">
            {!! __('contact.trading_title') !!}
          </h3>

          <form action="{{ route('subscribe') }}" method="POST" id="heroSignupFormDe">
            @csrf

            <div class="mb-3">
              <label class="form-label small text-light">{{ __('contact.first_name') }}</label>
              <input type="text" name="first_name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label small text-light">{{ __('contact.last_name') }}</label>
              <input type="text" name="last_name" class="form-control">
            </div>

            <div class="mb-3">
              <label class="form-label small text-light">{{ __('contact.email') }}</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label small text-light">{{ __('contact.phone') }}</label>
              <input type="tel" id="phone_de" name="phone" class="form-control" placeholder="1512 3456789" required>
            </div>

            <div class="d-grid mt-3">
              <button class="btn btn-primary btn-lg">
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

  const input = document.querySelector("#phone_de");
  if (!input || !window.intlTelInput) return;

  const iti = window.intlTelInput(input, {
    initialCountry: "auto",

    geoIpLookup: function (callback) {

      // Step 1: Get IP + country
      fetch("https://ipapi.co/json/")
        .then(res => res.json())
        .then(data => {
          console.log("Visitor IP Address:", data.ip);
          console.log("Detected Country Code (IP):", data.country_code);

          if (data && data.country_code) {
            callback(data.country_code.toLowerCase());
          } else {
            console.warn("Country not detected, fallback to DE");
            callback("de");
          }
        })
        .catch(error => {
          console.error("IP detection failed:", error);
          callback("de");
        });
    },

    preferredCountries: ["de", "at", "ch", "nl", "pl"],
    separateDialCode: true,
    nationalMode: false,
    formatOnDisplay: true,
    utilsScript:
      "https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.13/build/js/utils.js"
  });

  // Submit → full international number
  const form = document.getElementById("heroSignupFormDe");
  if (form) {
    form.addEventListener("submit", function () {
      input.value = iti.getNumber(); // +49 / +43 / +41 / +31 / +48
    });
  }

});
</script>
@endpush
