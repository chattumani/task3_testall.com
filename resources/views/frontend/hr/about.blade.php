@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title | Saznajte više o našoj stranici" }}</title>
    <meta name="description" content="{{ "Ostvarite svoje trgovačke ciljeve u kriptovalutama s $website_title . Nudimo vam alate i podršku za uspjeh." }}" />
@endpush
@section('content')
<div class="banner uk-text-center">
    <h1>
        {{ aiTrans(
            'Oko [website_title]',
            $locale,
            ['website_title' => $website_title],
        ) }}
        </h1>
</div>

<section class="section2 section-dark2">
    <div class="uk-container">
        <div class="uk-grid-small" uk-grid>
            <div class="uk-width-expand@s">
                <div class="uk-padding-small">
                    <h2>
                        {{ aiTrans(
                            'Upoznajte genije iza sebe [website_title]',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </h2>
                    <p>
                        {{ aiTrans(
                            '[website_title] je jedinstvena web stranica koja sjaji među mnogim online platformama i počast je predanosti i viziji svojih kreatora. Nastala je jer je grupa ljudi dijelila zajedničku težnju: poboljšati svoje razumijevanje ulaganja. Susreli su se s određenim izazovima, poput složene terminologije i ograničenih resursa za učenje. Međutim, ubrzo su shvatili da nisu sami u suočavanju s tim preprekama. Mnogi drugi koji su dijelili njegov interes za ulaganje nosili su se sa sličnim problemima. Prepreke s kojima su se susretali uključivale su složen jezik, skupe tečajeve i nedostatak korisnih materijala, što je sve ometalo njihov napredak u učenju.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans(
                            'Prepoznajući ovu zajedničku borbu, tvorci [website_title] Okupili su se s jasnom misijom na umu: učiniti znanje o ulaganju lako dostupnim svima. Sklopili su partnerstva s akreditiranim obrazovnim institucijama kako bi osigurali isporuku visokokvalitetnog sadržaja koji je dostupan svima. Njegov glavni cilj bio je pojednostaviti jezik koji se koristi, smanjiti financijski teret i pojednostaviti proces učenja za sve koji žele ući u svijet ulaganja.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>

            </div>
            <div class="uk-width-1-2@s">
                <img src="{{ asset('frontend/assets/hr/dist') }}/images/confident-handsome-hispanic-financial-broker-showing-fist-computer-screen-while-trading-from-home-1-1536x1025.jpg" alt="">
            </div>
        </div>

    </div>
</section>
@endsection
