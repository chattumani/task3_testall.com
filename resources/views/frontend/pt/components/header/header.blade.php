<header class="header wf-section">
    <div class="countdown-section">
        <div class="container w-container">
            <div class="text-center">
                <strong>{{aiTrans('Aviso')}}:</strong> {{aiTrans('Devido à demanda de mídia extremamente alta, fecharemos as inscrições a partir de')}} <strong class="today-date">DD/MM/AAAA</strong> - {{aiTrans('DEPRESSA')}} <span class="countdown">mm:ss</span>
            </div>
        </div>
    </div>
    <div class="container w-container">
        <div class="header-menu">
            <a href="{{route('home',$country)}}" class="logo header-logo w-inline-block">
                {{ $website_title }}
            </a>
            <div class="navigation-wrapper">
                <div data-animation="default" data-collapse="medium" data-duration="300" data-easing="ease" data-easing2="ease" role="banner" class="header-navigation w-nav">
                    <div class="header-navigation-container w-container">
                        <nav role="navigation" class="header-navigation-box w-nav-menu">
                            <a href="{{route('about',$country)}}" class="header-menu-item w-nav-link">{{aiTrans('SOBRE NÓS')}}</a>
                            <a href="{{route('contact',$country)}}" class="header-menu-item w-nav-link">{{aiTrans('CONTATE-NOS')}}</a>

                            <a href="{{route('home',$country)}}" class="header-menu-item get-started">{{aiTrans('iniciar')}}</a>
                        </nav>
                        <div class="menu-button w-nav-button">
                            <div class="icon w-icon-nav-menu"></div>
                        </div>
                    </div>
                </div>
                <div id="languageSelect">
                    <div class="languageSelect-container">
                        <div class="languageSelect-toggle">
                            <div class="flag-icon flag-icon-pt"></div>
                            <div class="lang">PT</div>
                            <div class="arrow"></div>
                        </div>

                        <nav class="languageSelect-list">

                            <div class="languageSelect-list-item">
                                <a data-lang="en" href="{{ route('home') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-gb">
                                    </div>
                                    <div>English</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="de" href="{{ route('home', 'de') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-de">
                                    </div>
                                    <div>German</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="es" href="{{ route('home', 'es') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-es">
                                    </div>
                                    <div>Spanish</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="it" href="{{ route('home', 'it') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-it">
                                    </div>
                                    <div>Italian</div>
                                </a>
                            </div>
                            <div class="languageSelect-list-item">
                                <a data-lang="it" href="{{ route('home', 'is') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-is">
                                    </div>
                                    <div>Íslenska</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="se" href="{{ route('home', 'sv') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-se">
                                    </div>
                                    <div>Swedish</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="tr" href="{{ route('home', 'tr') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-tr">
                                    </div>
                                    <div>Turkish</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="nl" href="{{ route('home', 'nl') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-nl">
                                    </div>
                                    <div>Dutch</div>
                                </a>
                            </div>

                            {{-- <div class="languageSelect-list-item">
                                <a data-lang="pt" href="{{ route('home', 'pt') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-pt">
                                    </div>
                                    <div>Portuguese</div>
                                </a>
                            </div> --}}

                            <div class="languageSelect-list-item">
                                <a data-lang="pl" href="{{ route('home', 'pl') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-pl">
                                    </div>
                                    <div>Polish</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="no" href="{{ route('home', 'no') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-no">
                                    </div>
                                    <div>Norwegian</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="dk" href="{{ route('home', 'da') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-dk">
                                    </div>
                                    <div>Danish</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="fi" href="{{ route('home', 'fi') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-fi">
                                    </div>
                                    <div>Finnish</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="ru" href="{{ route('home', 'ru') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-ru">
                                    </div>
                                    <div>Russian</div>
                                </a>
                            </div>

                            {{-- <div class="languageSelect-list-item">
                                <a data-lang="th" href="{{ route('home', 'th') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-th">
                                    </div>
                                    <div>Thai</div>
                                </a>
                            </div> --}}

                            <div class="languageSelect-list-item">
                                <a data-lang="fil" href="{{ route('home', 'fil') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-ph">
                                    </div>
                                    <div>Filipino</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="ar" href="{{ route('home', 'ar') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-sa">
                                    </div>
                                    <div>Arabic</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="cn" href="{{ route('home', 'zh') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-cn">
                                    </div>
                                    <div>Chinese</div>
                                </a>
                            </div>

                            {{-- <div class="languageSelect-list-item">
                                <a data-lang="in" href="{{ route('home', 'in') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-in">
                                    </div>
                                    <div>Indian</div>
                                </a>
                            </div> --}}

                            <div class="languageSelect-list-item">
                                <a data-lang="kr" href="{{ route('home', 'ko') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-kr">
                                    </div>
                                    <div>Korean</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="sk" href="{{ route('home', 'sk') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-sk">
                                    </div>
                                    <div>Slovak</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="cs" href="{{ route('home', 'cs') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-cz">
                                    </div>
                                    <div>Czech</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="ro" href="{{ route('home', 'ro') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-ro">
                                    </div>
                                    <div>Romanian</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="hu" href="{{ route('home', 'hu') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-hu">
                                    </div>
                                    <div>Hungarian</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="hr" href="{{ route('home', 'hr') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-hr">
                                    </div>
                                    <div>Croatian</div>
                                </a>
                            </div>

                            {{-- <div class="languageSelect-list-item">
                                <a data-lang="bg" href="{{ route('home', 'bg') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-bg">
                                    </div>
                                    <div>Bulgarian</div>
                                </a>
                            </div> --}}

                            {{-- <div class="languageSelect-list-item">
                                <a data-lang="id" href="{{ route('home', 'id') }}"
                                    class="languageSelect-list-item-link selectedLanguage">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-id">
                                    </div>
                                    <div>Indonesian</div>
                                </a>
                            </div> --}}

                            <div class="languageSelect-list-item">
                                <a data-lang="el" href="{{ route('home', 'el') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-gr">
                                    </div>
                                    <div>Greek</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="fr" href="{{ route('home', 'fr') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-fr">
                                    </div>
                                    <div>French</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="jp" href="{{ route('home', 'jp') }}" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-jp">
                                    </div>
                                    <div>Japanese</div>
                                </a>
                            </div>

                        </nav>
                        {{-- <nav class="languageSelect-list">

                            <div class="languageSelect-list-item">
                                <a data-lang="en" href="/" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-gb"></div>
                                    <div>English</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="de" href="/de" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-de"></div>
                                    <div>German</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="es" href="/es" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-es"></div>
                                    <div>Spanish</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="it" href="/it" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-it"></div>
                                    <div>Italian</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="se" href="/se" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-se"></div>
                                    <div>Swedish</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="tr" href="/tr" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-tr"></div>
                                    <div>Turkish</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="nl" href="/nl" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-nl"></div>
                                    <div>Dutch</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="pt" href="/pt" class="languageSelect-list-item-link selectedLanguage">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-pt"></div>
                                    <div>Portuguese</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="pl" href="/pl" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-pl"></div>
                                    <div>Polish</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="no" href="/no" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-no"></div>
                                    <div>Norwegian</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="dk" href="/dk" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-dk"></div>
                                    <div>Danish</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="fi" href="/fi" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-fi"></div>
                                    <div>Finnish</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="ru" href="/ru" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-ru"></div>
                                    <div>Russian</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="th" href="/th" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-th"></div>
                                    <div>Thai</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="ph" href="/ph" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-ph"></div>
                                    <div>Filipino</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="ar" href="/ar" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-sa"></div>
                                    <div>Arabic</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="cn" href="/cn" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-cn"></div>
                                    <div>Chinese</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="in" href="/in" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-in"></div>
                                    <div>Indian</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="kr" href="/kr" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-kr"></div>
                                    <div>Korean</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="sk" href="/sk" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-sk"></div>
                                    <div>Slovak</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="cs" href="/cs" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-cz"></div>
                                    <div>Czech</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="ro" href="/ro" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-ro"></div>
                                    <div>Romanian</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="hu" href="/hu" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-hu"></div>
                                    <div>Hungarian</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="hr" href="/hr" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-hr"></div>
                                    <div>Croatian</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="bg" href="/bg" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-bg"></div>
                                    <div>Bulgarian</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="id" href="/id" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-id"></div>
                                    <div>Indonesian</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="gr" href="/gr" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-gr"></div>
                                    <div>Greek</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="fr" href="/fr" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-fr"></div>
                                    <div>French</div>
                                </a>
                            </div>

                            <div class="languageSelect-list-item">
                                <a data-lang="jp" href="/jp" class="languageSelect-list-item-link ">
                                    <div class="languageSelect-list-item-link-flag flag-icon flag-icon-jp"></div>
                                    <div>Japanese</div>
                                </a>
                            </div>

                        </nav> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
