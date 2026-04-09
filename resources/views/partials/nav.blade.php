@php $lang = app()->getLocale(); @endphp
<nav id="mainNav" class="navbar navbar-expand-lg navbar-dark bg-dark custom-nav shadow-sm sticky-top">
  <div class="container">

    @php
        $urlSegment = request()->segment(1);
        $flags = [
            'ar' => 'ar.png',
            'cs' => 'cs.svg',
            'de' => 'de.svg',
            'da' => 'da.svg',
            'en' => 'en.svg',
            'es' => 'es.svg',
            'fr' => 'fr.svg',
            'fil' =>'ph.png',
			'fi' => 'fi.svg',
            'el' => 'el.svg',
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

        $currentLang = array_key_exists($urlSegment, $flags) ? $urlSegment : 'en';
    @endphp

    <!-- Brand -->
    <a class="navbar-brand fw-bold" 
       href="{{ $currentLang === 'en' ? url('/') : url('/'.$currentLang) }}">
        <span class="brand-text">{{ config('app.brand_name') }}</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center">

        <li class="nav-item">
          <a class="nav-link custom-link" 
             href="{{ $currentLang === 'en' ? url('/') : url('/'.$currentLang) }}">
            {{ __('navbar.home') }}
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link custom-link" 
             href="{{ $currentLang === 'en' ? url('/about') : url('/'.$currentLang.'/about') }}">
            {{ __('navbar.about') }}
          </a>
		  
        </li>

        <li class="nav-item">
          <a class="nav-link custom-link" 
             href="{{ $currentLang === 'en' ? url('/contact') : url('/'.$currentLang.'/contact') }}">
            {{ __('navbar.contact') }}
          </a>
        </li>

        <!-- Language -->
        <li class="nav-item dropdown ms-3">
          <a class="nav-link dropdown-toggle lang-btn d-flex align-items-center" data-bs-toggle="dropdown">
            <img src="{{ asset('frontend/assets/fi/dist/flags/' . $flags[$currentLang]) }}" width="22" class="me-2">
            <span class="lang-text fw-semibold">{{ strtoupper($currentLang) }}</span>
          </a>

          <ul class="dropdown-menu shadow language-dropdown">
            @foreach($flags as $code => $flag)
              @if($code !== $currentLang)
                <li>
                  <a class="dropdown-item lang-switch d-flex align-items-center" data-lang="{{ $code }}">
                    <img src="{{ asset('frontend/assets/fi/dist/flags/' . $flag) }}" width="22" class="me-2">
                    {{ strtoupper($code) }}
                  </a>
                </li>
              @endif
            @endforeach
          </ul>
        </li>

      </ul>
    </div>

  </div>
</nav>
