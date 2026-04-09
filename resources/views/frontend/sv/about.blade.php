@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title $website_name | Kom och lär känna oss" }}</title>
    <meta name="description" content="{{ "Dyk in i fördelarna med $website_title för förbättring av kryptovalutainvesteringstaktiker. Njut av $website_name's omfattande stöd och toppmoderna verktyg." }}" />
@endpush
@section('content')
<section class="about-bg">
    <div class="container text-center">
        <h1 class="about-header white">
            
            {{ aiTrans(
                'OM [website_title]',
                $locale,
                ['website_title' => $website_title],
            ) }}</h1>
    </div>
</section>

<section class="padding-60 padding-60--margin">
    <div class="container">
        <div class="row">
            <div class="col-md-9">
                <h2 class="title">
                    {{ aiTrans(
                        '[website_title]: En väg till investeringsutbildning',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    <br></h2>
                <p class="text">
                    {{ aiTrans(
                        'Investeringar och finansiering kan vara överväldigande att komma igång med själv. Man tror att endast de med hög utbildning kan förstå ekonomi och investeringar. Det är dock osant i någon mening. [website_title] är ett första steg mot att få tillgång till kunskap om investeringar. För att lära sig om ekonomi måste man få lämplig information om branschen, och [website_title] är här för att hjälpa till.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    <br></p>
            </div>
        </div>
    </div>
    <div class="half-right"><img src="{{ asset('frontend/assets/sv/dist') }}/images/about-half-1.webp" alt="Sphere" class="guide-img" width="520" height="227"></div>
</section>

<section class="padding-60 padding-60--margin">
    <div class="container">
        <div class="row">
            <div class="col-md-9 offset-md-3">
                <h2 class="title">
                    {{ aiTrans(
                        '[website_title] och finansiell kunskap',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    <br></h2>
                <p class="text">
                    {{ aiTrans(
                        'Hjärnorna bakom [website_title] är övertygade om att alla borde ha tillgång till investeringsutbildning. Målet med webbplatsen är att göra enkel tillgång till investeringsutbildning.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    <br></p>
            </div>
        </div>
    </div>
    <div class="half-left"><img src="{{ asset('frontend/assets/sv/dist') }}/images/about-half-2.webp" alt="Sphere" class="guide-img" width="486" height="248"></div>
</section>


<section class="padding-60 padding-60--margin">
    <div class="container">
        <div class="row">
            <div class="col-md-9">
                <h2 class="title">
                    {{ aiTrans(
                        'Att känna till [website_title] och dess funktioner',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    <br></h2>
                <p class="text">
                    {{ aiTrans(
                        '[website_title] fungerar som en bro som förbinder nyfikna människor med utbildningsföretag. Webbplatsen är gratis och lätt att använda. Vi gör det bekvämt att få tillgång till företag som undervisar om investeringar.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    <br></p>
                <h3 class="small-title mt-4">
                    {{ aiTrans(
                        '[website_title]: Allt för en effektfull förändring',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    <br></h3>
                <p class="text">
                    
                    {{ aiTrans(
                        'Vi på [website_title] brinner för att göra investeringsutbildning tillgänglig för alla. Att förstå hur ekonomi fungerar kan påverka ens liv positivt. Det kan leda till karriärmöjligheter eller informera företagsskapande. Det är därför vi har åtagit oss att koppla människor till lämpliga investeringsutbildningsföretag.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    <br></p>
            </div>
        </div>
    </div>
    <div class="half-right"><img src="{{ asset('frontend/assets/sv/dist') }}/images/about-half-3.webp" alt="Sphere" class="guide-img" width="515" height="326"></div>
</section>

<section class="padding-60 padding-60--margin">
    <div class="container">
        <div class="row">
            <div class="col-md-9 offset-md-3">
                <h2 class="title">
                    
                    {{ aiTrans(
                        '[website_title]: Bakom Gardinerna',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    <br></h2>
                <p class="text">
                    {{ aiTrans(
                        'Det finns risker med att investera. Ännu mer erfarna investerare måste förstå finansmarknadernas instabila värld. Oavsett ens kompetensnivå är utbildning fortfarande avgörande för att fatta välinformerade beslut.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    <br></p>
                <p class="text">
                    
                    {{ aiTrans(
                        '[website_title] försöker koppla intresserade personer till finansutbildningsföretag. Grundarna gick samman med ett gemensamt mål. Webbplatsen erbjuder en lösning för människor som vill fördjupa sin förståelse för investeringar och finansvärlden.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    <br></p>
                <div class="text-center text-md-start mt-2 mt-md-4"><a href="{{route('home',$country)}}" class="btn btn-link">REGISTRERA dig gratis &gt;&gt;<br></a></div>
            </div>
        </div>
    </div>
    <div class="half-left"><img src="{{ asset('frontend/assets/sv/dist') }}/images/about-half-4.webp" alt="Sphere" class="guide-img" width="500" height="372"></div>
</section>
@endsection
