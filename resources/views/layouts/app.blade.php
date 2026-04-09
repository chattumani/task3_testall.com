<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  
<title>
  @hasSection('title')
    @yield('title') | {{ __('messages.website_title') }}
  @else
    {{ __('messages.website_title') }} | {{ __('messages.site_tagline') }}
  @endif
</title>



  <link rel="icon" type="image/png" href="{{ asset('images/cropped-Mudrovaxis-logo.webp') }}">

  <!-- intl-tel-input CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.13/build/css/intlTelInput.min.css">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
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

<body class="lang-{{ $currentLang }}" data-bs-spy="scroll" data-bs-target="#mainNav" data-bs-offset="90" tabindex="0">

  {{-- Header --}}
  @include('partials.nav')

  <main class="pt-4">
    @yield('content')
  </main>

  {{-- Footer --}}
  @include('partials.footer')

  <!-- Bootstrap + Custom Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.13/build/js/intlTelInput.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.13/build/js/utils.js"></script>


@stack('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    
    
    const supportedLangs = [
        'ar','cs','de','da','en','es','fr','fil','fi','el','hr','hu','id','is',
        'it','ja','ko','nl','no','pl','pt','ro','ru','sk','sv','tr','zh'
    ];

    document.querySelectorAll('.lang-switch').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const newLang = this.dataset.lang;
            let currentPath = window.location.pathname.replace(/\/+$/, '');
            let segments = currentPath.split('/').filter(Boolean);

            console.log('🟢 Flag clicked:', newLang);
            console.log('Current path:', currentPath);
            console.log('Segments before change:', segments);

            if (segments.length > 0 && supportedLangs.includes(segments[0])) {
                segments[0] = newLang; // replace current lang
            } else {
                segments.unshift(newLang); // add new lang
            }

            const newPath = '/' + segments.join('/') + '/';
            console.log('Redirecting to:', newPath);

            window.location.href = newPath + window.location.search;
        });
    });
});
</script>
<script>
document.querySelectorAll(".lang-switch").forEach(item => {
    item.addEventListener("click", function () {
        let lang = this.getAttribute("data-lang");

        // redirect
        let baseUrl = "{{ url('/') }}";
        if (lang === "en") {
            window.location.href = baseUrl + "/";
        } else {
            window.location.href = baseUrl + "/" + lang + "/";
        }
    });
});
</script>


</body>
</html>
