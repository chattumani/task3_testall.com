
<noscript>
    <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MR97R3QV" height="0" width="0"
        style="display:none;visibility:hidden"></iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->
<header class="header">
    <div class="container" style="max-width: 1400px;">
        <div class="row header-row align-items-center justify-content-between">
            <div class="col-7 col-md-3">
                <a href="{{route('home',$country)}}" class="logo">
                    {{ $website_title }}
                </a>
            </div>
            <div class="col-12 col-md-6 order-3 order-md-2 d-flex justify-content-end">
                <ul class="header-menu">
                    <li><a href="{{route('about',$country)}}">{{aiTrans('Σχετικα Με Την Πλατφορμα')}}</a></li>
                    <li><a href="{{route('contact',$country)}}">{{aiTrans('Σελιδα Επικοινωνιας')}}</a></li>
                    {{-- <li><a href="login.php">Σύνδεση</a></li> --}}
                </ul>
            </div>
            <div class="col-5 col-md-2 order-2 order-md-3 d-flex justify-content-end">
                <div class="language" style="margin-left: 15px">
                    <span><img width="21" height="21" src="{{asset('frontend/assets/el/dist')}}/images/icons/gr.png" alt=""> GR <i
                            class="iti__arrow"></i></span>

                    
                    <ul class="language-list">

                        <li><a href="{{ route('home', 'ar') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/ar.png" alt=""
                                    width="20" height="20">{{ aiTrans('AR') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'cs') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/cs.svg"
                                    alt="">{{ aiTrans('CS') }}</a>
                        </li>

                        <li><a href="{{ route('home', 'da') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/da.svg"
                                    alt="">{{ aiTrans('DA') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'de') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/de.svg"
                                    alt="">{{ aiTrans('DE') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'es') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/es.svg"
                                    alt="">{{ aiTrans('ES') }}</a>
                        </li>
                        <li><a href="{{ route('home') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/en.svg"
                                    alt="">{{ aiTrans('EN') }}</a>
                        </li>

                        <li><a href="{{ route('home', 'fi') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/fi.svg"
                                    alt="">{{ aiTrans('FI') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'fr') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/fr.svg"
                                    alt="">{{ aiTrans('FR') }}</a>
                        </li>

                        <li><a href="{{ route('home', 'hr') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/hr.png" alt=""
                                    width="20" height="20">{{ aiTrans('HR') }}</a>
                        </li>

                        <li><a href="{{ route('home', 'hu') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/hu.svg"
                                    alt="">{{ aiTrans('HU') }}</a>
                        </li>

                        <li><a href="{{ route('home', 'id') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/th.svg"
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
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/it.svg"
                                    alt="">{{ aiTrans('IT') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'ja') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/jp.png" alt=""
                                    width="20" height="20">{{ aiTrans('JP') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'ko') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/ko.png" alt=""
                                    width="20" height="20">{{ aiTrans('KO') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'nl') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/nl.svg"
                                    alt="">{{ aiTrans('NL') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'no') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/no.svg"
                                    alt="">{{ aiTrans('NO') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'fil') }}">
                                <div class="flag-icon flag-icon-ph"></div>
                                {{ aiTrans('PH') }}
                            </a>
                        </li>
                        <li><a href="{{ route('home', 'pl') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/pl.svg"
                                    alt="">{{ aiTrans('PL') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'pt') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/pt.svg"
                                    alt="">{{ aiTrans('PT') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'ro') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/ro.svg"
                                    alt="">{{ aiTrans('RO') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'ru') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/ru.svg"
                                    alt="">{{ aiTrans('RU') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'sk') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/sk.svg"
                                    alt="">{{ aiTrans('SK') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'sv') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/sv.svg"
                                    alt="">{{ aiTrans('SV') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'tr') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/tr.svg"
                                    alt="">{{ aiTrans('TR') }}</a>
                        </li>
                        <li><a href="{{ route('home', 'zh') }}"><img
                                    src="{{ asset('frontend/assets/el/dist') }}/images/icons/zh-TW.png" alt=""
                                    width="20" height="20">{{ aiTrans('ZH') }}</a></li>

                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>