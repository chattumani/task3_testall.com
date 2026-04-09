@extends('layouts.app')
@section('title', __('contact.title'))

@section('content')
<section id="contact-us" class="py-5" style="background-color: #E4F3F7;">
  <div class="container">
    <div class="row align-items-center">

      <!-- Left Section -->
      <div class="col-md-6 mb-4 mb-md-0">
        <h2 class="fw-bold mb-4">{{ __('contact.title') }}</h2>
        <p>{{ __('contact.description') }}</p>
      </div>

      <!-- Right Section -->
      <div class="col-lg-5">
        <div class="signup-card p-4">
          <h3 class="signup-title mb-4">{!! __('contact.form_title') !!}</h3>

          @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif

          <form action="{{ route('subscribe') }}" method="POST" id="heroSignupForm">
            @csrf
            <div class="mb-3">
              <label class="form-label small text-light">{{ __('contact.first_name') }}</label>
              <input type="text" name="first_name" class="form-control" placeholder="{{ __('contact.first_name') }}" required>
            </div>

            <div class="mb-3">
              <label class="form-label small text-light">{{ __('contact.last_name') }}</label>
              <input type="text" name="last_name" class="form-control" placeholder="{{ __('contact.last_name') }}">
            </div>

            <div class="mb-3">
              <label class="form-label small text-light">{{ __('contact.email') }}</label>
              <input type="email" name="email" class="form-control" placeholder="{{ __('contact.email') }}" required>
            </div>

            <div class="mb-3">
              <label class="form-label small text-light">{{ __('contact.phone') }}</label>
              <div class="intl-container">
                <input type="tel" id="phone" name="phone" class="form-control intl-input" placeholder="81234 56789" required>
              </div>
            </div>

            <div class="d-grid mt-3">
              <button class="btn btn-primary btn-lg">{{ __('contact.submit') }}</button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>
@endsection
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
  const input = document.querySelector("#phone");
  const iti = window.intlTelInput(input, {
    initialCountry: "auto",
    geoIpLookup: function (callback) {
      fetch("https://ipapi.co/json")
        .then(res => res.json())
        .then(data => callback(data.country_code))
        .catch(() => callback("in")); // Fallback to India
    },
    preferredCountries: ["in", "us", "ae", "sa"],
    separateDialCode: true, 
    nationalMode: false,
    formatOnDisplay: true,
    utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.13/build/js/utils.js" // ✅ Correct & working URL
  });

  const form = document.getElementById("heroSignupForm");
  form.addEventListener("submit", function () {
    input.value = iti.getNumber(); 
  });
});
</script>
@endpush

