</main>
</div>
</div>

<div class="site-footer">
  <div class="uk-container">

    <div class="footer-top">
      <ul class="footer-nav">
        <li><a href="{{ route('home', $country) }}">{{aiTrans('Heim')}}</a></li>
        <li><a href="{{ route('about', $country) }}">{{aiTrans('Um okkur')}}</a></li>
        {{-- <li><a href="skra-inn.php">Skrá inn</a></li> --}}
        <li><a href="{{ route('contact', $country) }}">{{aiTrans('Hafðu samband við okkur')}}</a></li>
        <li><a href="{{ route('terms', $country) }}">{{aiTrans('SKILMÁLAR')}}</a></li>
        <li><a href="{{ route('privacy', $country) }}">{{aiTrans('FRIÐHELGISSTEFNA')}}</a></li>
      </ul>
    </div>



  </div>

  <div class="footer-bottom uk-text-center uk-text-left@s copyright">
    <div class="uk-container">

      <div class="uk-grid-small uk-flex-middle" uk-grid>

        <div class="uk-width-1-3@s">
          <div>WeWork 60 Anson Road: 60 Anson Road, #17-01/02 Mapletree Anson, Singapore 079914</div>
        </div>

        <div class="uk-width-expand@s"></div>
        {{-- <div class="uk-width-auto@s order-1">
          <a href="mailto:info{{'@'. $website_title }}.com">info{{'@'. $website_title }}.com</a>
        </div> --}}

      </div>

    </div>
  </div>
  <div dir="ltr" class="modal">
    <div class="modal__content __form">
        <div class="hero-form">
          <h3>
            {{ aiTrans(
              'Vertu með í [website_title] ókeypis',
              $locale,
              ['website_title' => $website_title],
          ) }}
            </h3>
            @include('frontend.is.components.form')
        </div>
    </div>
  </div>
  <div class="footer-last uk-text-center">
    <div class="uk-container">
      © 2025 {{ $website_title }}
    </div>
  </div>
</div>

</body>
<script src="{{ asset('frontend/assets/is/dist') }}/js/uikit.min.js"></script>
<script src="{{ asset('frontend/assets/is/dist') }}/js/jquery-3.1.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
<script>
  const input = document.querySelector("#phone");
  window.intlTelInput(input, {
    utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
  });
</script>
<script src="{{ asset('frontend/assets/is/dist') }}/js/init.js"></script>

</html>