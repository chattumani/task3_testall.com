<header class="header">
    <div class="container">
        <div class="row header-row align-items-center justify-content-between">
            <div class="col-7 col-md-3">
                <div class="header-logo">
                    <a href="{{ route('home', $country) }}" class="logo">{{ $website_title }}</a>
                </div>
            </div>
            <div class="col-5 col-md-9 order-3 order-md-2 d-flex align-items-center justify-content-end">
                <ul class="header-menu">
                    <li>
                        <a href="{{ route('about', $country) }}" class="header-bar-text">{{ aiTrans('Om') }}</a>
                    </li>
                    <li>
                        <a href="{{ route('contact', $country) }}" class="header-bar-text">{{ aiTrans('Kontakt') }}</a>
                    </li>
                    {{-- <li>
                        <a href="login.php" class="header-bar-text">Logga in</a>
                    </li> --}}
                </ul>
                <div class="language" style="margin-left: 15px">
                    <span><img loading="lazy" width="21" height="21"
                            src="{{ asset('frontend/assets/sv/dist') }}/flags/sv.webp" alt="EN Flagg"> SV <i
                            class="iti__arrow"></i></span>

                    <ul class="language-list">

                        <li><a href="{{ route('home', 'ar') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/ar.png" alt=""
                                    width="20" height="20">{{ aiTrans('AR') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'cs') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/cs.svg"
                                    alt="">{{ aiTrans('CS') }}</a>
                        </li>

                        <li><a href="{{ route('home', 'da') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/da.png"
                                    alt="">{{ aiTrans('DA') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'de') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/de.svg"
                                    alt="">{{ aiTrans('DE') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'es') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/es.png"
                                    alt="">{{ aiTrans('ES') }}</a>
                        </li>
                        <li><a href="{{ route('home') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/en.svg"
                                    alt="">{{ aiTrans('EN') }}</a>
                        </li>

                        <li><a href="{{ route('home', 'fi') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/fi.png"
                                    alt="">{{ aiTrans('FI') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'fr') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/fr.png"
                                    alt="">{{ aiTrans('FR') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'el') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/gr.png" alt=""
                                    width="20" height="20">{{ aiTrans('EL') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'hr') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/hr.png" alt=""
                                    width="20" height="20">{{ aiTrans('HR') }}</a>
                        </li>

                        <li><a href="{{ route('home', 'hu') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/hu.png"
                                    alt="">{{ aiTrans('HU') }}</a>
                        </li>

                        <li><a href="{{ route('home', 'id') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/th.svg"
                                    alt="">{{ aiTrans('ID') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'is') }}"><svg xmlns="http://www.w3.org/2000/svg" width="18"
                                    height="12" fill="none" viewBox="0 0 36 24">
                                    <g>
                                        <path fill="#0052B4" d="M36 0H0v23.996h36V0Z"></path>
                                        <path fill="#F0F0F0"
                                            d="M36 14.802H14.217v9.194H8.609v-9.194H0V9.194h8.609V0H14.217v9.194H36V14.802Z">
                                        </path>
                                        <path fill="#FF4B55"
                                            d="M36 10.498v3H12.913v10.498h-3V13.498H0v-3h9.913V0h3v10.498H36Z"></path>
                                    </g>
                                    <defs>
                                        <clipPath id="a">
                                            <path fill="#fff" d="M0 0h36v23.996H0z"></path>
                                        </clipPath>
                                    </defs>
                                </svg>{{ aiTrans('IS') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'it') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/it.png"
                                    alt="">{{ aiTrans('IT') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'ja') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/ja.png" alt=""
                                    width="20" height="20">{{ aiTrans('JP') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'ko') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/ko.png" alt=""
                                    width="20" height="20">{{ aiTrans('KO') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'nl') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/nl.svg"
                                    alt="">{{ aiTrans('NL') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'no') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/no.svg"
                                    alt="">{{ aiTrans('NO') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'fil') }}">
                                <div class="flag-icon flag-icon-ph"></div>
                                {{ aiTrans('PH') }}
                            </a>
                        </li>
                        <li><a href="{{ route('home', 'pl') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/pl.png"
                                    alt="">{{ aiTrans('PL') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'pt') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/pt.png"
                                    alt="">{{ aiTrans('PT') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'ro') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/ro.svg"
                                    alt="">{{ aiTrans('RO') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'ru') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/ru.png"
                                    alt="">{{ aiTrans('RU') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'sk') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/sk.svg"
                                    alt="">{{ aiTrans('SK') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'sv') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/sv.svg"
                                    alt="">{{ aiTrans('SV') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'tr') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/tr.png"
                                    alt="">{{ aiTrans('TR') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'zh') }}"><img
                                    src="{{ asset('frontend/assets/sv/dist') }}/flags/zh-TW.png" alt=""
                                    width="20" height="20">{{ aiTrans('ZH') }}</a></li>

                    </ul>
                    {{-- <ul class="language-list">
                        <li>
                            <a href="/">
                                <img loading="lazy" width="21" height="21" src="{{ asset('frontend/assets/sv/dist') }}/flags/en.webp" alt="BR-flagga"> EN
                            </a>
                        </li>
                        <li>
                            <a href="/br/">
                                <img loading="lazy" width="21" height="21" src="{{ asset('frontend/assets/sv/dist') }}/flags/br.webp" alt="CS flagga"> BR
                            </a>
                        </li>
                        <li>
                            <a href="/cs/">
                                <img loading="lazy" width="21" height="21" src="{{ asset('frontend/assets/sv/dist') }}/flags/cs.webp" alt="DA Flagg"> CS
                            </a>
                        </li>
                        <li>
                            <a href="/da/">
                                <img loading="lazy" width="21" height="21" src="{{ asset('frontend/assets/sv/dist') }}/flags/da.webp" alt="DE-flaggan"> DA
                            </a>
                        </li>
                        <li>
                            <a href="/de/">
                                <img loading="lazy" width="21" height="21" src="{{ asset('frontend/assets/sv/dist') }}/flags/de.webp" alt="ES Flagga"> DE
                            </a>
                        </li>
                        <li>
                            <a href="/es/">
                                <img loading="lazy" width="21" height="21" src="{{ asset('frontend/assets/sv/dist') }}/flags/es.webp" alt="FR Flagga"> ES
                            </a>
                        </li>
                        <li>
                            <a href="/fr/">
                                <img loading="lazy" width="21" height="21" src="{{ asset('frontend/assets/sv/dist') }}/flags/fr.webp" alt="HU Flag"> FR
                            </a>
                        </li>
                        <li>
                            <a href="/hu/">
                                <img loading="lazy" width="21" height="21" src="{{ asset('frontend/assets/sv/dist') }}/flags/hu.webp" alt="IT Flagga"> HU
                            </a>
                        </li>
                        <li>
                            <a href="/it/">
                                <img loading="lazy" width="21" height="21" src="{{ asset('frontend/assets/sv/dist') }}/flags/it.webp" alt="JA-flagga"> IT
                            </a>
                        </li>
                        <li>
                            <a href="/ja/">
                                <img loading="lazy" width="21" height="21" src="{{ asset('frontend/assets/sv/dist') }}/flags/ja.webp" alt="NL Flag"> JA
                            </a>
                        </li>
                        <li>
                            <a href="/nl/">
                                <img loading="lazy" width="21" height="21" src="{{ asset('frontend/assets/sv/dist') }}/flags/nl.webp" alt="NO Flagg"> NL
                            </a>
                        </li>
                        <li>
                            <a href="/no/">
                                <img loading="lazy" width="21" height="21" src="{{ asset('frontend/assets/sv/dist') }}/flags/no.webp" alt="PL Flag"> NO
                            </a>
                        </li>
                        <li>
                            <a href="/pl/">
                                <img loading="lazy" width="21" height="21" src="{{ asset('frontend/assets/sv/dist') }}/flags/pl.webp" alt="SV Flag"> PL
                            </a>
                        </li>
                    </ul> --}}
                </div>
                <div class="header-hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </div>
</header>
