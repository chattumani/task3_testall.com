<header class="header">
    <div class="container" style="max-width: 1400px;">
        <div class="row header-row align-items-center justify-content-between">
            <div class="col-7 col-md-3">
                <a href="{{ route('home', $country) }}" class="logo" dir="ltr">
                    {{ $website_title }}
                </a>
            </div>
            <div class="col-12 col-md-6 order-3 order-md-2 d-flex justify-content-end">
                <ul class="header-menu">
                    <li>
                        <a href="{{ route('about', $country) }}">
                            {{ aiTrans('약') }} {{ $website_title }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact', $country) }}">
                            {{ aiTrans('연락처 페이지') }}
                        </a>
                    </li>
                    {{-- <li>
                        <a href="login.php">
                            로그인
                        </a>
                    </li> --}}
                </ul>
            </div>
            <div class="col-5 col-md-2 order-2 order-md-3 d-flex justify-content-end">
                <div class="language" style="margin-left: 15px">
                    <span>
                        <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/ko.png" alt="Flag"
                            width="21" height="21" />
                        KO
                        <i class="iti__arrow"></i>
                    </span>
                    <ul class="language-list">
                        <li>
                            <a href="{{ route('home', 'ar') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/ar.png" alt="Flag"
                                    width="21" height="21" />
                                AR
                            </a>
                        </li>
                        {{-- <li>
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/bg.png" alt="Flag" width="21" height="21" />
                                BG
                            </a>
                        </li> --}}
                        <li>
                            <a href="{{ route('home', 'cs') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/cs.png" alt="Flag"
                                    width="21" height="21" />
                                CS
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'da') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/da.png" alt="Flag"
                                    width="21" height="21" />
                                DA
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'de') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/de.png" alt="Flag"
                                    width="21" height="21" />
                                DE
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/en.png" alt="Flag"
                                    width="21" height="21" />
                                EN
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'es') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/es.png" alt="Flag"
                                    width="21" height="21" />
                                ES
                            </a>
                        </li>
                        {{-- <li>
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/et.png" alt="Flag" width="21" height="21" />
                                ET
                            </a>
                        </li> --}}
                        <li>
                            <a href="{{ route('home', 'fi') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/fi.png" alt="Flag"
                                    width="21" height="21" />
                                FI
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'fr') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/fr.png" alt="Flag"
                                    width="21" height="21" />
                                FR
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'hr') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/hr.png" alt="Flag"
                                    width="21" height="21" />
                                HR
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'hu') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/hu.png" alt="Flag"
                                    width="21" height="21" />
                                HU
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'id') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/vi.png" alt="Flag"
                                    width="21" height="21" />
                                ID
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'is') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="12" fill="none"
                                    viewBox="0 0 36 24">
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
                                </svg>
                                IS
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'it') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/it.png" alt="Flag"
                                    width="21" height="21" />
                                IT
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'ja') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/ja.png" alt="Flag"
                                    width="21" height="21" />
                                JA
                            </a>
                        </li>
                        {{-- <li>
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/lt.png" alt="Flag" width="21" height="21" />
                                LT
                            </a>
                        </li> --}}
                        {{-- <li>
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/ms.png" alt="Flag" width="21" height="21" />
                                MS
                            </a>
                        </li> --}}
                        <li>
                            <a href="{{ route('home', 'nl') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/nl.png" alt="Flag"
                                    width="21" height="21" />
                                NL
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'no') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/no.png" alt="Flag"
                                    width="21" height="21" />
                                NO
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('home', 'pt') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/pt.png" alt="Flag"
                                    width="21" height="21" />
                                PT
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'fil') }}">
                                <div class="flag-icon flag-icon-ph"></div>
                                PH
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'ro') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/ro.png" alt="Flag"
                                    width="21" height="21" />
                                RO
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'ru') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/ru.png" alt="Flag"
                                    width="21" height="21" />
                                RU
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'sk') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/sk.png" alt="Flag"
                                    width="21" height="21" />
                                SK
                            </a>
                        </li>
                        {{-- <li>
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/sl.png" alt="Flag" width="21" height="21" />
                                SL
                            </a>
                        </li> --}}
                        {{-- <li>
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/sr.png" alt="Flag" width="21" height="21" />
                                SR
                            </a>
                        </li> --}}
                        <li>
                            <a href="{{ route('home', 'sv') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/sv.png" alt="Flag"
                                    width="21" height="21" />
                                SV
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home', 'tr') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/tr.png" alt="Flag"
                                    width="21" height="21" />
                                TR
                            </a>
                        </li>
                        {{-- <li>
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/th.png" alt="Flag" width="21" height="21" />
                                TH
                            </a>
                        </li> --}}
                        <li>
                            <a href="{{ route('home', 'zh') }}">
                                <img src="{{ asset('frontend/assets/ko/dist') }}/images/flags/zh-TW.png"
                                    alt="Flag" width="21" height="21" />
                                ZH
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>
