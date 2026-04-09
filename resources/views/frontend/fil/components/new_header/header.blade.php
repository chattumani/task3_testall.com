<header class="custom-header py-3 border-bottom">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        
        <!-- Logo & Brand -->
        @php
            $currentLocale = request()->route('country') ?? session('locale', 'en');
        @endphp

        <!-- Logo link -->
        <a href="{{ 
        $currentLocale === 'en' 
            ? rtrim(route('home', ['country' => 'en']), '/') . '/' 
            : rtrim(url('/' . $currentLocale), '/') . '/' 
    }}" 
   class="d-flex align-items-center text-decoration-none">
   <span class="brand-name fs-4 fw-bold mb-0 text-dark">
    {!! config('app.website_title') !!}
</span>

</a>


        <!-- Navigation -->
        <nav class="d-none d-md-block ms-auto">
            <ul class="nav gap-3 custom-nav">
                @php
                    $isPrivacy = request()->routeIs('dummy.privacy');
                    $currentLocale = request()->route('country') ?? session('locale', 'en');
                @endphp

                @if($currentLocale === 'en')
                    {{-- English navigation with translations --}}
                    <li>
                        <a href="{{ url('/' . $currentLocale . '/') }}" class="nav-link">
                            {{ __('navbar.home') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ 
                            $isPrivacy
                                ? 'javascript:void(0)' 
                                : ($currentLocale === 'en' 
                                    ? rtrim(route('about.en'), '/') . '/'  
                                    : rtrim(route('about', ['country' => $currentLocale]), '/') . '/'
                                  )
                        }}" 
                           class="nav-link {{ $isPrivacy ? 'disabled' : '' }}">
                            {{ __('navbar.about') }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ 
                            $isPrivacy
                                ? 'javascript:void(0)' 
                                : ($currentLocale === 'en' 
                                    ? rtrim(route('contact.en'), '/') . '/'  
                                    : rtrim(route('contact', ['country' => $currentLocale]), '/') . '/'
                                  )
                        }}" 
                           class="nav-link {{ $isPrivacy ? 'disabled' : '' }}">
                            {{ __('navbar.contact') }}
                        </a>
                    </li>
                @else
                    {{-- Other languages - simple static navigation --}}
                    <li><a href="/{{ $currentLocale }}/" class="nav-link">Home</a></li>
                    <li><a href="/{{ $currentLocale }}/about/" class="nav-link">About</a></li>
                    <li><a href="/{{ $currentLocale }}/contact/" class="nav-link">Contact</a></li>
                @endif
            </ul>
        </nav>

        <!-- Language Selector -->
        @php
            $flags = [
                'ar' => 'ar.png',
                'cs' => 'cs.svg',
                'de' => 'de.svg',
                'da' => 'da.svg',
                'en' => 'en.svg',
                'es' => 'es.svg',
                'fr' => 'fr.svg',
                'gr' => 'gr.png',
                'hr' => 'hr.png',
                'hu' => 'hu.svg',
                'id' => 'th.svg',
                'is' => 'is.png',
                'it' => 'it.svg',
                'ja' => 'jp.png',
                'ko' => 'ko.png',
                'nl' => 'nl.svg',
                'no' => 'no.svg',
                'pl' => 'pl.svg',
                'pt' => 'pt.svg',
                'ro' => 'ro.svg',
                'ru' => 'ru.svg',
                'sk' => 'sk.svg',
                'sv' => 'sv.svg',
                'tr' => 'tr.svg',
                'zh' => 'zh-TW.png',
            ];

            $urlSegment = request()->segment(1);
            $currentLang = array_key_exists($urlSegment, $flags) ? $urlSegment : 'en';
        @endphp

        <div class="dropdown">
            <button class="btn btn-sm btn-outline-dark dropdown-toggle d-flex align-items-center" type="button" id="langDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ asset('frontend/assets/fi/dist/flags/' . ($flags[$currentLang] ?? 'en.png')) }}" alt="{{ strtoupper($currentLang) }}" width="20" class="me-1">
                {{ strtoupper($currentLang) }}
            </button>

            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="langDropdown">
                @foreach($flags as $code => $flag)
                    @if($code !== $currentLang)
                        <li>
                            <a class="dropdown-item d-flex align-items-center lang-switch" href="#" data-lang="{{ $code }}">
                                <img src="{{ asset('frontend/assets/fi/dist/flags/' . $flag) }}" width="20" class="me-2">
                                {{ strtoupper($code) }}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>

    </div>
</header>
