</main>
</div>
</div>

<div class="site-footer">
    <div class="uk-container">

        <div uk-jaid>
            <div class="uk-width-expand@s">
                <div><a href="{{ route('home', $country) }}" class="logo">{{ $website_title }}</a></div>
            </div>
            <div class="uk-width-auto@s">
                <ul class="footer-nav">
                    <li class="nav_link"><a href="{{ route('about', $country) }}">{{ aiTrans('私達について') }}</a></li>
                    {{-- <li class="nav_link"><a href="login.php">アクセソ</a></li> --}}
                    <li class="nav_link"><a href="{{ route('contact', $country) }}">{{ aiTrans('お問合せ') }}</a></li>
                </ul>
            </div>
        </div>


    </div>

    <div class="footer-bottom uk-container uk-text-center uk-text-left@s">

        <div class="uk-jaid-small" uk-jaid>
            <div class="uk-width-expand@s">
                <div class="">{{ aiTrans('著作権 © 2025 無断複写・転載を禁じます') }} {{ $website_title }}</div>
            </div>
            <div class="uk-width-auto@s order-1">

                <ul class="footer-nav">
                    <li class="nav_link"><a href="{{ route('terms', $country) }}">{{ aiTrans('利用規約') }}</a></li>
                    <li class="nav_link"><a href="{{ route('privacy', $country) }}">{{ aiTrans('個人情報保護方針') }}</a></li>
                </ul>
            </div>

        </div>
    </div>
</div>

<a id="ast-scroll-top" href="#body" uk-scroll class="ast-scroll-top-icon ast-scroll-to-top-right"
    style="display: block;">
    <span class="ast-icon icon-arrow"><svg class="ast-arrow-svg" xmlns="http://www.w3.org/2000/svg"
            xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px" width="26px" height="16.043px"
            viewBox="57 35.171 26 16.043" enable-backjaound="new 57 35.171 26 16.043" xml:space="preserve">
            <path d="M57.5,38.193l12.5,12.5l12.5-12.5l-2.5-2.5l-10,10l-10-10L57.5,38.193z"></path>
        </svg></span> <span class="screen-reader-text">上へスクロール</span>
</a>


<section dir="ltr" class="language-switcher">
  <div class="language-switcher__selected">
      @if ($locale)

          <a href="{{ route('home', 'it') }}">
              <img src="{{ asset('frontend/assets/ja/dist') }}/flags/ja.png" alt="Flag" width="24"
              height="24" />
              Japanese
          </a>
      @else
          <a href="{{ route('home') }}">
              <img src="{{ asset('frontend/assets/ja/dist/flags/en.png') }}" alt="Flag" width="24"
                  height="24" />
              English
          </a>
      @endif
  </div>


  <div class="language-switcher__list">
      <a href="{{ route('home', 'ar') }}">
          <img src="{{ asset('frontend/assets/ja/dist/flags/' . $locale . '.png') }}" alt="Flag"
              width="24" height="24" />
          Arabic
      </a>
      <a href="{{ route('home', 'zh') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/zh-TW.png" alt="Flag" width="24"
              height="24" />
          Chinese
      </a>
      <a href="{{ route('home', 'hr') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/hr.png" alt="Flag" width="24"
              height="24" />
          Croatian
      </a>
      <a href="{{ route('home', 'cs') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/cs.png" alt="Flag" width="24"
              height="24" />
          Czech
      </a>
      <a href="{{ route('home', 'da') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/da.png" alt="Flag" width="24"
              height="24" />
          Danish
      </a>
      <a href="{{ route('home', 'de') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/de.png" alt="Flag" width="24"
              height="24" />
          Deutsch
      </a>
      <a href="{{ route('home', 'nl') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/nl.png" alt="Flag" width="24"
              height="24" />
          Dutch
      </a>
      <a href="{{ route('home') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/en.png" alt="Flag" width="24"
              height="24" />
          English
      </a>
      {{-- <a href="{{ route('home', 'et') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/et.png" alt="Flag" width="24"
              height="24" />
          Estonian
      </a> --}}
      <a href="{{ route('home', 'fil') }}">
          <div class="flag-icon flag-icon-ph"></div>
          Filipino
      </a>
      <a href="{{ route('home', 'fi') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/fi.png" alt="Flag" width="24"
              height="24" />
          Finish
      </a>
      <a href="{{ route('home', 'fr') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/fr.png" alt="Flag" width="24"
              height="24" />
          French
      </a>
      <a href="{{ route('home', 'el') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/el.png" alt="Flag" width="24"
              height="24" />
          Greek
      </a>
      <a href="{{ route('home', 'hu') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/hu.png" alt="Flag" width="24"
              height="24" />
          Hungarian
      </a>
      <a href="{{ route('home', 'it') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/it.png" alt="Flag" width="24"
              height="24" />
          Italian
      </a>
      <a href="{{ route('home', 'id') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/vi.png" alt="Flag" width="24"
              height="24" />
          Indonesian
      </a>
      <a href="{{ route('home', 'is') }}">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="12" fill="none"
              viewBox="0 0 36 24">
              <g>
                  <path fill="#0052B4" d="M36 0H0v23.996h36V0Z"></path>
                  <path fill="#F0F0F0"
                      d="M36 14.802H14.217v9.194H8.609v-9.194H0V9.194h8.609V0H14.217v9.194H36V14.802Z">
                  </path>
                  <path fill="#FF4B55" d="M36 10.498v3H12.913v10.498h-3V13.498H0v-3h9.913V0h3v10.498H36Z"></path>
              </g>
              <defs>
                  <clipPath id="a">
                      <path fill="#fff" d="M0 0h36v23.996H0z"></path>
                  </clipPath>
              </defs>
          </svg>
          Íslenska
      </a>

      <a href="{{ route('home', 'ko') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/ko.png" alt="Flag" width="24"
              height="24" />
          Korean
      </a>
      {{-- <a href="{{ route('home', 'lt') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/lt.png" alt="Flag" width="24"
              height="24" />
          Lithuanian
      </a> --}}
      {{-- <a href="{{ route('home', 'ms') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/ms.png" alt="Flag" width="24"
              height="24" />
          Malay
      </a> --}}
      <a href="{{ route('home', 'no') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/no.png" alt="Flag" width="24"
              height="24" />
          Norwegian
      </a>
      <a href="{{ route('home', 'pl') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/pl.png" alt="Flag" width="24"
              height="24" />
          Polish
      </a>
      <a href="{{ route('home', 'pt') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/pt.png" alt="Flag" width="24"
              height="24" />
          Portuguese
      </a>
      <a href="{{ route('home', 'ru') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/ru.png" alt="Flag" width="24"
              height="24" />
          Russian
      </a>
      {{-- <a href="{{ route('home', 'sr') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/sr.png" alt="Flag" width="24"
              height="24" />
          Serbian
      </a> --}}
      <a href="{{ route('home', 'sk') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/sk.png" alt="Flag" width="24"
              height="24" />
          Slovak
      </a>
      <a href="{{ route('home', 'sl') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/sl.png" alt="Flag" width="24"
              height="24" />
          Slovenian
      </a>
      <a href="{{ route('home', 'es') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/es.png" alt="Flag" width="24"
              height="24" />
          Spanish
      </a>
      <a href="{{ route('home', 'sv') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/sv.png" alt="Flag" width="24"
              height="24" />
          Swedish
      </a>
      {{-- <a href="{{ route('home', 'th') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/th.png" alt="Flag" width="24"
              height="24" />
          Thai
      </a> --}}
      <a href="{{ route('home', 'tr') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/tr.png" alt="Flag" width="24"
              height="24" />
          Turkish
      </a>
      {{-- <a href="{{ route('home', 'uk') }}">
          <img src="{{ asset('frontend/assets/ja/dist') }}/flags/uk.png" alt="Flag" width="24"
              height="24" />
          Ukrainian
      </a> --}}

  </div>
</section>
{{-- <section dir="ltr" class="language-switcher">
    <div class="language-switcher__selected">
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/ja.png" alt="Flag" width="24"
                height="24" />
            Japanese
        </a>
    </div>
    <div class="language-switcher__list">
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/ar.png" alt="Flag" width="24"
                height="24" />
            Arabic
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/zh-TW.png" alt="Flag" width="24"
                height="24" />
            Chinese
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/hr.png" alt="Flag" width="24"
                height="24" />
            Croatian
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/cs.png" alt="Flag" width="24"
                height="24" />
            Czech
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/da.png" alt="Flag" width="24"
                height="24" />
            Danish
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/de.png" alt="Flag" width="24"
                height="24" />
            Deutsch
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/nl.png" alt="Flag" width="24"
                height="24" />
            Dutch
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/en.png" alt="Flag" width="24"
                height="24" />
            English
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/et.png" alt="Flag" width="24"
                height="24" />
            Estonian
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/fi.png" alt="Flag" width="24"
                height="24" />
            Finish
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/fr.png" alt="Flag" width="24"
                height="24" />
            French
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/el.png" alt="Flag" width="24"
                height="24" />
            jaeek
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/hu.png" alt="Flag" width="24"
                height="24" />
            Hungarian
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/it.png" alt="Flag" width="24"
                height="24" />
            Italian
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/ja.png" alt="Flag" width="24"
                height="24" />
            Japanese
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/ko.png" alt="Flag" width="24"
                height="24" />
            Korean
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/lt.png" alt="Flag" width="24"
                height="24" />
            Lithuanian
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/ms.png" alt="Flag" width="24"
                height="24" />
            Malay
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/no.png" alt="Flag" width="24"
                height="24" />
            Norwegian
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/pt.png" alt="Flag" width="24"
                height="24" />
            Portuguese
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/ru.png" alt="Flag" width="24"
                height="24" />
            Russian
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/sr.png" alt="Flag" width="24"
                height="24" />
            Serbian
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/sk.png" alt="Flag" width="24"
                height="24" />
            Slovak
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/sl.png" alt="Flag" width="24"
                height="24" />
            Slovenian
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/es.png" alt="Flag" width="24"
                height="24" />
            Spanish
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/sv.png" alt="Flag" width="24"
                height="24" />
            Swedish
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/th.png" alt="Flag" width="24"
                height="24" />
            Thai
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/tr.png" alt="Flag" width="24"
                height="24" />
            Turkish
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/uk.png" alt="Flag" width="24"
                height="24" />
            Ukrainian
        </a>
        <a href="#">
            <img src="{{ asset('frontend/assets/ja/dist') }}/flags/vi.png" alt="Flag" width="24"
                height="24" />
            Vietnamese
        </a>
    </div>
</section> --}}
<script>
    const switcher = document.querySelector('.language-switcher');
    const switcherButton = document.querySelector('.language-switcher__selected a');

    switcherButton.addEventListener('click', (e) => {
        e.preventDefault();
        if (switcher.classList.contains('language-switcher__active')) {
            switcher.classList.remove("language-switcher__active")
        } else {
            switcher.classList.add("language-switcher__active")
        }
    });
</script>

</body>

<script src="{{ asset('frontend/assets/ja/dist') }}/js/uikit.min.js"></script>
<script src="{{ asset('frontend/assets/ja/dist') }}/js/jquery-3.1.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
<script>
    const input = document.querySelector("#phone");
    window.intlTelInput(input, {
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
    });
</script>
<script src="{{ asset('frontend/assets/ja/dist') }}/js/init.js"></script>
