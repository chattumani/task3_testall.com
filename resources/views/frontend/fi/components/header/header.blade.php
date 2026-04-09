<div id="content" class="site-main">

    <div id="primary" class="content-area">

        <main id="main" role="main">


            <header>
                <!-- Main Navbar -->
                <nav class="uk-container uk-navbar">
                    <div class="uk-navbar-left">
                        <ul class="uk-navbar-nav">
                            <li class="uk-active">
                                <a class="logo" href="{{ route('home', $country) }}">{{ $website_title }}</a>
                            </li>
                        </ul>
                    </div>
                    <div class="uk-navbar-right uk-visible@s">
                        <ul class="uk-navbar-nav uk-visible@s uk-light">
                            <li><a class="uk-text-large current-menu"
                                    href="{{ route('home', $country) }}">{{ aiTrans('Etusivu') }}</a>
                            </li>
                            <li><a class="uk-text-large"
                                    href="{{ route('about', $country) }}">{{ aiTrans('Tietoa meistä') }}</a>
                            </li>
                            {{-- <li><a class="uk-text-large" href="kirjaudu-sisaan.php">Kirjaudu sisään</a></li> --}}
                            <li><a class="uk-text-large"
                                    href="{{ route('contact', $country) }}">{{ aiTrans('Ota yhteyttä') }}</a>
                            </li>
                        </ul>

                        <div class="uk-inline">
                            <button class="lang-btn" type="button"><img
                                    src="{{ asset('frontend/assets/fi/dist') }}/flags/fi.svg" alt="">Suomi<svg
                                    class="ast-arrow-svg" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px" y="0px"
                                    width="26px" height="16.043px" viewBox="57 35.171 26 16.043"
                                    enable-background="new 57 35.171 26 16.043" xml:space="preserve">
                                    <path d="M57.5,38.193l12.5,12.5l12.5-12.5l-2.5-2.5l-10,10l-10-10L57.5,38.193z">
                                    </path>
                                </svg></button>
                            <div class="lang-menu" uk-dropdown="pos: bottom-right; mode: click">
                                <ul>

                                    <li><a href="{{ route('home', 'ar') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/ar.png"
                                                alt="" width="20" height="20">{{ aiTrans('AR') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'cs') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/cs.svg"
                                                alt="">{{ aiTrans('CS') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'de') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/de.svg"
                                                alt="">{{ aiTrans('DE') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'da') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/da.svg"
                                                alt="">{{ aiTrans('DA') }}</a>
                                    </li>
                                    <li><a href="{{ route('home') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/en.svg"
                                                alt="">{{ aiTrans('EN') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'es') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/es.svg"
                                                alt="">{{ aiTrans('ES') }}</a>
                                    </li>

                                    <li><a href="{{ route('home', 'fr') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/fr.svg"
                                                alt="">{{ aiTrans('FR') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'gr') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/gr.png"
                                                alt="" width="20" height="20">{{ aiTrans('GR') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'hr') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/hr.png"
                                                alt="" width="20" height="20">{{ aiTrans('HR') }}</a>
                                    </li>

                                    <li><a href="{{ route('home', 'hu') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/hu.svg"
                                                alt="">{{ aiTrans('HU') }}</a>
                                    </li>

                                    <li><a href="{{ route('home', 'id') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/th.svg"
                                                alt="">{{ aiTrans('ID') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'is') }}"><svg xmlns="http://www.w3.org/2000/svg"
                                                width="18" height="12" fill="none" viewBox="0 0 36 24">
                                                <g>
                                                    <path fill="#0052B4" d="M36 0H0v23.996h36V0Z"></path>
                                                    <path fill="#F0F0F0"
                                                        d="M36 14.802H14.217v9.194H8.609v-9.194H0V9.194h8.609V0H14.217v9.194H36V14.802Z">
                                                    </path>
                                                    <path fill="#FF4B55"
                                                        d="M36 10.498v3H12.913v10.498h-3V13.498H0v-3h9.913V0h3v10.498H36Z">
                                                    </path>
                                                </g>
                                                <defs>
                                                    <clipPath id="a">
                                                        <path fill="#fff" d="M0 0h36v23.996H0z"></path>
                                                    </clipPath>
                                                </defs>
                                            </svg>{{ aiTrans('IS') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'it') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/it.svg"
                                                alt="">{{ aiTrans('IT') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'ja') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/jp.png"
                                                alt="" width="20" height="20">{{ aiTrans('JP') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'ko') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/ko.png"
                                                alt="" width="20" height="20">{{ aiTrans('KO') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'nl') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/nl.svg"
                                                alt="">{{ aiTrans('NL') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'no') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/no.svg"
                                                alt="">{{ aiTrans('NO') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'fil') }}">
                                            <div class="flag-icon flag-icon-ph"></div>
                                            {{ aiTrans('PH') }}
                                        </a>
                                    </li>
                                    <li><a href="{{ route('home', 'pl') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/pl.svg"
                                                alt="">{{ aiTrans('PL') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'pt') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/pt.svg"
                                                alt="">{{ aiTrans('PT') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'ro') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/ro.svg"
                                                alt="">{{ aiTrans('RO') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'ru') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/ru.svg"
                                                alt="">{{ aiTrans('RU') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'sk') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/sk.svg"
                                                alt="">{{ aiTrans('SK') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'sv') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/sv.svg"
                                                alt="">{{ aiTrans('SV') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'tr') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/tr.svg"
                                                alt="">{{ aiTrans('TR') }}</a>
                                    </li>
                                    <li><a href="{{ route('home', 'zh') }}"><img
                                                src="{{ asset('frontend/assets/fi/dist') }}/flags/zh-TW.png"
                                                alt="" width="20" height="20">{{ aiTrans('ZH') }}</a>
                                    </li>

                                </ul>
                            </div>
                        </div>

                    </div>

                    <div class="uk-navbar-right uk-hidden@s">
                        <div class="uk-inline">
                            <button class="mob-button" uk-navbar-toggle-icon type="button"></button>
                            <div class="uk-width-large" uk-dropdown="mode: click">
                                <ul class="mob-menu">
                                    <li><a href="{{ route('home', $country) }}">{{ aiTrans('Etusivu') }}</a></li>
                                    <li><a href="{{ route('contact', $country) }}">{{ aiTrans('Tietoa meistä') }}</a>
                                    </li>
                                    {{-- <li><a href="kirjaudu-sisaan.php">Kirjaudu sisään</a></li> --}}
                                    <li><a href="{{ route('about', $country) }}">{{ aiTrans('Ota yhteyttä') }}</a>
                                    </li>
                                    <li class="lang-mob">
                                        <button class="lang-btn" type="button"><img src="dist/flags/fi.svg"
                                                alt="">Suomi<svg class="ast-arrow-svg"
                                                xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" x="0px"
                                                y="0px" width="26px" height="16.043px"
                                                viewBox="57 35.171 26 16.043"
                                                enable-background="new 57 35.171 26 16.043" xml:space="preserve">
                                                <path
                                                    d="M57.5,38.193l12.5,12.5l12.5-12.5l-2.5-2.5l-10,10l-10-10L57.5,38.193z">
                                                </path>
                                            </svg></button>
                                        <div class="lang-menu" uk-dropdown="pos: bottom-right; mode: click">
                                            <ul>

                                                <li><a href="{{ route('home', 'ar') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/ar.png"
                                                            alt="" width="20" height="20">{{ aiTrans('AR') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'cs') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/cs.svg"
                                                            alt="">{{ aiTrans('CS') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'de') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/de.svg"
                                                            alt="">{{ aiTrans('DE') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'da') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/da.svg"
                                                            alt="">{{ aiTrans('DA') }}</a>
                                                </li>
                                                <li><a href="{{ route('home') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/en.svg"
                                                            alt="">{{ aiTrans('EN') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'es') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/es.svg"
                                                            alt="">{{ aiTrans('ES') }}</a>
                                                </li>
            
                                                <li><a href="{{ route('home', 'fr') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/fr.svg"
                                                            alt="">{{ aiTrans('FR') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'el') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/gr.png"
                                                            alt="" width="20" height="20">{{ aiTrans('GR') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'hr') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/hr.png"
                                                            alt="" width="20" height="20">{{ aiTrans('HR') }}</a>
                                                </li>
            
                                                <li><a href="{{ route('home', 'hu') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/hu.svg"
                                                            alt="">{{ aiTrans('HU') }}</a>
                                                </li>
            
                                                <li><a href="{{ route('home', 'id') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/th.svg"
                                                            alt="">{{ aiTrans('ID') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'is') }}"><svg xmlns="http://www.w3.org/2000/svg"
                                                            width="18" height="12" fill="none" viewBox="0 0 36 24">
                                                            <g>
                                                                <path fill="#0052B4" d="M36 0H0v23.996h36V0Z"></path>
                                                                <path fill="#F0F0F0"
                                                                    d="M36 14.802H14.217v9.194H8.609v-9.194H0V9.194h8.609V0H14.217v9.194H36V14.802Z">
                                                                </path>
                                                                <path fill="#FF4B55"
                                                                    d="M36 10.498v3H12.913v10.498h-3V13.498H0v-3h9.913V0h3v10.498H36Z">
                                                                </path>
                                                            </g>
                                                            <defs>
                                                                <clipPath id="a">
                                                                    <path fill="#fff" d="M0 0h36v23.996H0z"></path>
                                                                </clipPath>
                                                            </defs>
                                                        </svg>{{ aiTrans('IS') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'it') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/it.svg"
                                                            alt="">{{ aiTrans('IT') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'ja') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/jp.png"
                                                            alt="" width="20" height="20">{{ aiTrans('JP') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'ko') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/ko.png"
                                                            alt="" width="20" height="20">{{ aiTrans('KO') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'nl') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/nl.svg"
                                                            alt="">{{ aiTrans('NL') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'no') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/no.svg"
                                                            alt="">{{ aiTrans('NO') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'ph') }}">
                                                        <div class="flag-icon flag-icon-ph"></div>
                                                        {{ aiTrans('PH') }}
                                                    </a>
                                                </li>
                                                <li><a href="{{ route('home', 'pl') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/pl.svg"
                                                            alt="">{{ aiTrans('PL') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'pt') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/pt.svg"
                                                            alt="">{{ aiTrans('PT') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'ro') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/ro.svg"
                                                            alt="">{{ aiTrans('RO') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'ru') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/ru.svg"
                                                            alt="">{{ aiTrans('RU') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'sk') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/sk.svg"
                                                            alt="">{{ aiTrans('SK') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'sv') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/sv.svg"
                                                            alt="">{{ aiTrans('SV') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'tr') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/tr.svg"
                                                            alt="">{{ aiTrans('TR') }}</a>
                                                </li>
                                                <li><a href="{{ route('home', 'zh') }}"><img
                                                            src="{{ asset('frontend/assets/fi/dist') }}/flags/zh-TW.png"
                                                            alt="" width="20" height="20">{{ aiTrans('ZH') }}</a>
                                                </li>
            
                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </nav>


            </header>

            <div id="content" class="site-main">

                <div id="primary" class="content-area">

                    <main id="main" role="main">
