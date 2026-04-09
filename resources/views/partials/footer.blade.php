<section id="mudrovaxis-footer" class="footer-top py-5 footer-theme">
  <div class="container">
    <div class="row align-items-start">

      <!-- Logo + Text -->
      <div class="col-md-8 mb-4 mb-md-0">
        <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center text-decoration-none">
            <span class="mudrovaxis-logo footer-logo">{{ config('app.brand_name') }}</span>
        </a>
      </div>

      <!-- Quick Links -->
      <div class="col-md-4">
       <h5 class="fw-bold mb-3 text-uppercase footer-heading text-md-end">
    {{ __('footer.quick_links') }}
</h5>
        <ul class="list-unstyled footer-links text-md-end">
          <li class="mb-2">
            <a href="{{ url(app()->getLocale() . '/privacy-policy') }}" class="footer-link">
    {{ __('footer.privacy_policy') }}
</a>
          </li>
          <li>
           <a href="{{ url(app()->getLocale() . '/terms-and-conditions') }}" class="footer-link">
    {{ __('footer.terms_conditions') }}
</a>
          </li>
        </ul>
      </div>

    </div>
  </div>
</section>

<footer class="text-center py-3 footer-theme-bottom">
   {{ date('Y') }} 
</footer>
