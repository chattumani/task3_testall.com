<footer class="footer text-white bg-dark">
    <div class="container">
        <nav class="header d-flex flex-wrap justify-content-between align-items-center flex-column flex-md-row py-4">
            <a href="{{ route('home', $country) }}"
                class="logo d-flex align-items-center text-dark text-decoration-none mb-4 mb-md-0" dir="ltr">
                {{ $website_title }}
            </a>

            <ul class="nav nav-pills d-flex align-items-center">
                <li class="nav-item">
                    <a href="{{ route('about', $country) }}" class="nav-link fs-6 text-white">
                        {{ aiTrans('關於我們') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('contact', $country) }}" class="nav-link fs-6 text-white">
                        {{ aiTrans('聯繫') }}
                    </a>
                </li>
                {{-- <li class="nav-item">
                    <a href="login.php" class="nav-link fs-6 text-white">
                        登錄
                    </a>
                </li> --}}
            </ul>
        </nav>
        <hr class="m-0" />

        <hr class="m-0" />
        <nav
            class="header d-flex align-items-center justify-content-between align-items-center flex-column flex-md-row py-4">
            <span class="mb-4 mb-md-0">{{ aiTrans('版權所有 © 2025 版權所有') }} {{ $website_title }}</span>


            <ul class="nav nav-pills d-flex align-items-center">
                <li class="nav-item">
                    <a href="{{ route('terms', $country) }}" class="nav-link fs-6 text-white">{{ aiTrans('使用條款') }}</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('privacy', $country) }}"
                        class="nav-link fs-6 text-white">{{ aiTrans('隱私策略') }}</a>
                </li>
            </ul>
        </nav>
    </div>
</footer>


<section dir="ltr" class="language-switcher">
    <div class="language-switcher__selected">
        @if ($locale)
            <a href="{{ route('home', 'zh') }}">
                <img src="{{ asset('frontend/assets/zh/dist') }}/flags/zh-TW.png" alt="Flag" width="24"
                    height="24" />
                Chinese
            </a>
        @else
            <a href="{{ route('home') }}">
                <img src="{{ asset('frontend/assets/zh/dist/flags/en.png') }}" alt="Flag" width="24"
                    height="24" />
                English
            </a>
        @endif
    </div>
    <div class="language-switcher__list">
        <a href="{{ route('home', 'ar') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/ar.png" alt="Flag" width="24"
                height="24" />
            Arabic
        </a>
        {{-- <a href="{{ route('home', 'zh') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/zh-TW.png" alt="Flag" width="24"
                height="24" />
            Chinese
        </a> --}}
        <a href="{{ route('home', 'hr') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/hr.png" alt="Flag" width="24"
                height="24" />
            Croatian
        </a>
        <a href="{{ route('home', 'cs') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/cs.png" alt="Flag" width="24"
                height="24" />
            Czech
        </a>
        <a href="{{ route('home', 'da') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/da.png" alt="Flag" width="24"
                height="24" />
            Danish
        </a>
        <a href="{{ route('home', 'de') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/de.png" alt="Flag" width="24"
                height="24" />
            Deutsch
        </a>
        <a href="{{ route('home', 'nl') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/nl.png" alt="Flag" width="24"
                height="24" />
            Dutch
        </a>
        <a href="{{ route('home') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/en.png" alt="Flag" width="24"
                height="24" />
            English
        </a>
        {{-- <a href="{{ route('home', 'et') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/et.png" alt="Flag" width="24"
                height="24" />
            Estonian
        </a> --}}
        <a href="{{ route('home', 'fil') }}">
            <div class="flag-icon flag-icon-ph"></div>
            Filipino
        </a>
        <a href="{{ route('home', 'fi') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/fi.png" alt="Flag" width="24"
                height="24" />
            Finish
        </a>
        <a href="{{ route('home', 'fr') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/fr.png" alt="Flag" width="24"
                height="24" />
            French
        </a>
        <a href="{{ route('home', 'el') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/el.png" alt="Flag" width="24"
                height="24" />
            Greek
        </a>
        <a href="{{ route('home', 'hu') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/hu.png" alt="Flag" width="24"
                height="24" />
            Hungarian
        </a>
        <a href="{{ route('home', 'it') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/it.png" alt="Flag" width="24"
                height="24" />
            Italian
        </a>
        <a href="{{ route('home', 'id') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/vi.png" alt="Flag" width="24"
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
        <a href="{{ route('home', 'ja') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/ja.png" alt="Flag" width="24"
                height="24" />
            Japanese
        </a>
        <a href="{{ route('home', 'ko') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/ko.png" alt="Flag" width="24"
                height="24" />
            Korean
        </a>
        {{-- <a href="{{ route('home', 'lt') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/lt.png" alt="Flag" width="24"
                height="24" />
            Lithuanian
        </a> --}}
        {{-- <a href="{{ route('home', 'ms') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/ms.png" alt="Flag" width="24"
                height="24" />
            Malay
        </a> --}}
        <a href="{{ route('home', 'no') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/no.png" alt="Flag" width="24"
                height="24" />
            Norwegian
        </a>
        <a href="{{ route('home', 'pl') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/pl.png" alt="Flag" width="24"
                height="24" />
            Polish
        </a>
        <a href="{{ route('home', 'pt') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/pt.png" alt="Flag" width="24"
                height="24" />
            Portuguese
        </a>
        <a href="{{ route('home', 'ro') }}">
            <img src="{{ asset('frontend/assets/ro/dist') }}/flags/ro.svg" alt="Flag" width="24"
                height="24" />
            Romanian
        </a>
        <a href="{{ route('home', 'ru') }}">
            <img src="{{ asset('frontend/assets/zh/dist/flags/ru.png') }}" alt="Flag" width="24"
                height="24" />
            Russian
        </a>
        {{-- <a href="{{ route('home', 'sr') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/sr.png" alt="Flag" width="24"
                height="24" />
            Serbian
        </a> --}}
        <a href="{{ route('home', 'sk') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/sk.png" alt="Flag" width="24"
                height="24" />
            Slovak
        </a>
        {{-- <a href="{{ route('home', 'sl') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/sl.png" alt="Flag" width="24"
                height="24" />
            Slovenian
        </a> --}}
        <a href="{{ route('home', 'es') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/es.png" alt="Flag" width="24"
                height="24" />
            Spanish
        </a>
        <a href="{{ route('home', 'sv') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/sv.png" alt="Flag" width="24"
                height="24" />
            Swedish
        </a>
        {{-- <a href="{{ route('home', 'th') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/th.png" alt="Flag" width="24"
                height="24" />
            Thai
        </a> --}}
        <a href="{{ route('home', 'tr') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/tr.png" alt="Flag" width="24"
                height="24" />
            Turkish
        </a>
        {{-- <a href="{{ route('home', 'uk') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/uk.png" alt="Flag" width="24"
                height="24" />
            Ukrainian
        </a> --}}

    </div>
</section>
{{-- <section dir="ltr" class="language-switcher">
    <div class="language-switcher__selected">
        @if ($locale)
            <a href="{{ route('set.language', 'zh') }}">
                <img src="{{ asset('frontend/assets/zh/dist') }}/flags/zh-TW.png" alt="Flag" width="24" height="24" />
                Chinese
            </a>
        @else
            <a href="{{ route('set.language', 'en') }}">
                <img src="{{ asset('frontend/assets/zh/dist/flags/en.png') }}" alt="Flag" width="24"
                    height="24" />
                English
            </a>
        @endif
    </div>
    <div class="language-switcher__list">
        <a href="{{ route('set.language', 'zh-TW') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/zh-TW.png" alt="Flag" width="24"
                height="24" />
            Chinese
        </a>
        <a href="{{ route('set.language', 'hr') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/hr.png" alt="Flag" width="24"
                height="24" />
            Croatian
        </a>
        <a href="{{ route('set.language', 'cs') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/cs.png" alt="Flag" width="24"
                height="24" />
            Czech
        </a>
        <a href="{{ route('set.language', 'da') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/da.png" alt="Flag" width="24"
                height="24" />
            Danish
        </a>
        <a href="{{ route('set.language', 'de') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/de.png" alt="Flag" width="24"
                height="24" />
            Deutsch
        </a>
        <a href="{{ route('set.language', 'nl') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/nl.png" alt="Flag" width="24"
                height="24" />
            Dutch
        </a>
        <a href="{{ route('set.language', 'en') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/en.png" alt="Flag" width="24"
                height="24" />
            English
        </a>
        <a href="{{ route('set.language', 'et') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/et.png" alt="Flag" width="24"
                height="24" />
            Estonian
        </a>
        <a href="{{ route('set.language', 'fi') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/fi.png" alt="Flag" width="24"
                height="24" />
            Finish
        </a>
        <a href="{{ route('set.language', 'fr') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/fr.png" alt="Flag" width="24"
                height="24" />
            French
        </a>
        <a href="{{ route('set.language', 'el') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/el.png" alt="Flag" width="24"
                height="24" />
            Greek
        </a>
        <a href="{{ route('set.language', 'hu') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/hu.png" alt="Flag" width="24"
                height="24" />
            Hungarian
        </a>
        <a href="{{ route('set.language', 'it') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/it.png" alt="Flag" width="24"
                height="24" />
            Italian
        </a>
        <a href="{{ route('set.language', 'ja') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/ja.png" alt="Flag" width="24"
                height="24" />
            Japanese
        </a>
        <a href="{{ route('set.language', 'ko') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/ko.png" alt="Flag" width="24"
                height="24" />
            Korean
        </a>
        <a href="{{ route('set.language', 'lt') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/lt.png" alt="Flag" width="24"
                height="24" />
            Lithuanian
        </a>
        <a href="{{ route('set.language', 'ms') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/ms.png" alt="Flag" width="24"
                height="24" />
            Malay
        </a>
        <a href="{{ route('set.language', 'no') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/no.png" alt="Flag" width="24"
                height="24" />
            Norwegian
        </a>
        <a href="{{ route('set.language', 'pl') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/pl.png" alt="Flag" width="24"
                height="24" />
            Polish
        </a>
        <a href="{{ route('set.language', 'pt') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/pt.png" alt="Flag" width="24"
                height="24" />
            Portuguese
        </a>
        <a href="{{ route('set.language', 'ru') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/ru.png" alt="Flag" width="24"
                height="24" />
            Russian
        </a>
        <a href="{{ route('set.language', 'sr') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/sr.png" alt="Flag" width="24"
                height="24" />
            Serbian
        </a>
        <a href="{{ route('set.language', 'sk') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/sk.png" alt="Flag" width="24"
                height="24" />
            Slovak
        </a>
        <a href="{{ route('set.language', 'sl') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/sl.png" alt="Flag" width="24"
                height="24" />
            Slovenian
        </a>
        <a href="{{ route('set.language', 'es') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/es.png" alt="Flag" width="24"
                height="24" />
            Spanish
        </a>
        <a href="{{ route('set.language', 'sv') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/sv.png" alt="Flag" width="24"
                height="24" />
            Swedish
        </a>
        <a href="{{ route('set.language', 'th') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/th.png" alt="Flag" width="24"
                height="24" />
            Thai
        </a>
        <a href="{{ route('set.language', 'tr') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/tr.png" alt="Flag" width="24"
                height="24" />
            Turkish
        </a>
        <a href="{{ route('set.language', 'uk') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/uk.png" alt="Flag" width="24"
                height="24" />
            Ukrainian
        </a>
        <a href="{{ route('set.language', 'vi') }}">
            <img src="{{ asset('frontend/assets/zh/dist') }}/flags/vi.png" alt="Flag" width="24"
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
<div dir="ltr" class="modal">
    <div class="modal__content __form">
        @include('frontend.zh.components.form')
    </div>
</div>
<script>
    const modal = document.querySelector(".modal")
    const btn = document.querySelectorAll(".show-modal")

    btn.forEach(elem => {
        elem.onclick = (event) => {
            event.preventDefault();
            modal.style.display = "block"
        }
    })
    window.onclick = function(event) {
        if (event.target === modal) {
            modal.style.display = "none"
        }
    }
    document.onkeydown = function(evt) {
        if (evt.key === "Escape" || evt.key === "Esc") {
            modal.style.display = "none"
        }
    };
</script>


<script src="{{ asset('frontend/assets/zh/dist') }}/js/script1.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
<script>
    const input = document.querySelector("#phone");
    window.intlTelInput(input, {
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
    });
</script>
