@extends('layouts.app')

@push('meta')
    <title>{{ "Ontdek Onze Internetpagina | $website_title" }}</title>
    <meta name="description" content="{{ "Haal het beste uit uw cryptobeleggingsvaardigheden met $website_title. Ervaar onze toonaangevende tools en ondersteuning voor uw handel." }}" />
    
@endpush
@section('content')

<section class="bnr-bg">
    <div class="uk-container uk-text-center">
        <h1 class="about-header white">{{aiTrans('Over')}} {{$website_title}}</h1>
    </div>
    <div class="gb-shape gb-shape-1"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 211.2" preserveAspectRatio="none">
            <path d="M600 188.4C321.1 188.4 84.3 109.5 0 0v211.2h1200V0c-84.3 109.5-321.1 188.4-600 188.4z"></path>
        </svg></div>
</section>

<section class="uk-section">
    <div class="uk-container">
        <div uk-grid>

            <div class="uk-width-expand@s">
                <h2>
                    {{ aiTrans(
                        'De visie van [website_title]',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </h2>
                <p>
                    {{ aiTrans(
                        'In de dynamische wereld van beleggingen is de weg naar inzicht en succes vaak complex en vol uitdagingen. [website_title] is ontstaan als antwoord op dit uitdagende landschap, met name gericht op de moeilijkheden waarmee beleggers te maken hebben.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
                <p>
                    {{ aiTrans(
                        'Deze uitdagingen omvatten het navigeren door ingewikkelde onderwijsbronnen, het vermijden van dure beleggingsfouten en het vermijden van oplichting en fraude. De lancering van [website_title] markeert een cruciale verschuiving naar een meer toegankelijke en transparante wereld van beleggingseducatie.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
                <p>
                    {{ aiTrans(
                        'Aan de basis van [website_title] staan mensen met een passie voor investeren en een ervaren team van ontwikkelaars. Hun gezamenlijke expertise op het gebied van financiën en technologie vormt de basis van de missie van [website_title]. Deze missie is duidelijk en diepgaand: het creëren van een omgeving waarin gratis, toegankelijke beleggingseducatie niet alleen een verheven doel is, maar een dagelijkse realiteit voor gebruikers over de hele wereld.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
            </div>

            <div class="uk-width-1-3@s order-1">
                <img class="br20" src="{{ asset('frontend/assets/nl/dist') }}/images/broker-3.png" alt="">
            </div>

        </div>
    </div>
</section>


<section class="uk-section">
    <div class="uk-container">
        <div uk-grid>

        <div class="uk-width-1-3@s order-1">
                <img class="br20" src="{{ asset('frontend/assets/nl/dist') }}/images/broker-2.png" alt="">
            </div>


            <div class="uk-width-expand@s">
                <h3 class="uk-h2 uk-text-bold">
                    {{ aiTrans(
                        'Navigeren door [website_title]',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </h3>
                <p>
                    {{ aiTrans(
                        'Met zijn gebruiksvriendelijke interface is [website_title] een baken in de beleggingswereld dat zowel beginners als doorgewinterde beleggers aanspreekt. Het platform pakt de kritieke problemen in de investeringssector uitgebreid aan. Van het demystificeren van complexe investeringsconcepten tot het aanbieden van strategieën om potentiële zwendel te identificeren en te vermijden, [website_title] is toegewijd aan het versterken van haar gebruikers.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>

                <h3 class="uk-h2 uk-text-bold">
                    {{ aiTrans(
                        'De weg vooruit met [website_title]',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </h3>
                <p>
                    {{ aiTrans(
                        'Elk aspect van de [website_title] toont de toewijding en expertise van ons team. Het is een website die niet alleen bedoeld is voor hulpmiddelen, maar een zorgvuldig ontworpen reis door investeringen. Deze site is ontworpen om ervoor te zorgen dat elke bezoeker, hoe ervaren hij of zij ook is, alle informatie hier kan openen, begrijpen en gebruiken.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
                <p>
                    
                    {{ aiTrans(
                        'Wanneer mensen naar [website_title] surfen, gaan ze niet gewoon naar een gewone website, maar beginnen ze hun reis naar het maken van verstandige investeringen.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
            </div>

        </div>
    </div>
</section>
@endsection
