@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Înțelege mai bine site-ul nostru" }}</title>
    <meta name="description" content="{{ "Îmbunătățiți metodele de tranzacționare cripto cu ajutorul $website_title. Valorificați  instrumentele noastre performante și sprijinul incansabil." }}" />
@endpush
@section('content')
    <section class="banner">
        <div class="container">
            <h1 class="banner-title display-4 fw-bold text-center mb-4">
                {{ aiTrans('Despre [website_title] site-ul oficial', $locale, ['website_title' => $website_title]) }}</h1>
            <h2 class="banner-desc display-7 text-center mb-5"></h2>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <h2 class="display-5 fw-bold mb-4">Echipa {{ $website_title }}</h2>
                    <div>
                        <p>{{ aiTrans('De peste un deceniu,', $locale) }} <strong><a href="{{ route('home', $country) }}"
                                    class="text-secondary">{{ $website_title }}</a></strong>{{ aiTrans(' a fost un pilon central în relația dintre instrumentele avansate de tranzacționare a criptomonedelor, inițiind epopeea noastră încă de la câteva înregistrări de la începutul primei oferte virtuale.', $locale) }}
                        </p>
                        <p>{{ aiTrans('Când', $locale) }}
                            <strong>{{ $website_title }}</strong>{{ aiTrans(' și-a dezvăluit platforma virtuală, valoarea unei singure BTC era de doar o jumătate de dolar. În tandem cu creșterea masivă a criptomonedelor, am fost martorii exploziei BTC, depășind pragul de 50.000 de dolari. Ne aflăm în mijlocul unei ere de schimbări fără precedent în domeniul monedelor digitale.', $locale) }}
                        </p>
                        <p>{{ aiTrans('De-a lungul acestor transformări', $locale) }}
                            <strong>2025</strong>{{ aiTrans(', zeci de mii de entuziaști ai criptomonedelor au profitat de fluxul crescător al piețelor cripto prin arsenalul de instrumente oferite de', $locale) }}<strong>{{$website_title}}</strong>{{ aiTrans('. Am consolidat expertiza noastră în organizarea resurselor de investiții cripto, fiind întotdeauna în prim-planul industriei.', $locale) }}
                        </p>
                        <p>{{ aiTrans('În era actuală, alianța noastră include numeroase entități proeminente specializate în analiza tranzacțiilor și conținut financiar educativ. Dorința noastră de a crea noi colaborări este neclintită, totul pentru a ne asigura că oferim clienților noștri instrumente și perspective comerciale de neegalat.', $locale) }}
                        </p>
                        <p>{{ aiTrans('De fapt, oferim gratuit o abundență de instrumente analitice, care, de obicei, sunt disponibile doar la costuri suplimentare prin intermediul altor părți. Acest angajament demonstrează efortul nostru de a democratiza tranzacționarea criptomonedelor pe', $locale) }}
                            <strong>{{ $website_title }}</strong>
                            {{ aiTrans(' platforma noastră.', $locale) }}
                        </p>
                    </div>
                </div>

                <div class="col-md-4 d-flex align-items-center">
                    <picture>
                        <source
                            srcset="{{ asset('frontend/assets/ar/dist') }}/images/412_459__459_65e7187750cfd_about-half-1.webp"
                            type="image/webp">
                        <source srcset="{{ asset('frontend/assets/ar/dist') }}/images/_459_65e7187750cfd_about-half-1.webp"
                            type="image/webp">
                        <img src="{{ asset('frontend/assets/ar/dist') }}/images/_459_65e7187750cfd_about-half-1.webp"
                            loading="lazy" width="459" height="412" alt="">
                    </picture>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row flex-md-row flex-column-reverse ">
                <div class="col-md-4 d-flex align-items-center">
                    <picture>
                        <source
                            srcset="{{ asset('frontend/assets/ar/dist') }}/images/234_459__459_65e719140ec21_about-half-2.webp"
                            type="image/webp">
                        <source srcset="{{ asset('frontend/assets/ar/dist') }}/images/_459_65e719140ec21_about-half-2.webp"
                            type="image/webp">
                        <img src="{{ asset('frontend/assets/ar/dist') }}/images/_459_65e719140ec21_about-half-2.webp"
                            loading="lazy" width="459" height="234" alt="">
                    </picture>
                </div>
                <div class="col-md-8">
                    <h2 class="display-5 fw-bold mb-4">{{ aiTrans('Cine suntem noi', $locale) }}</h2>
                    <div>
                        <p>
                            {{ aiTrans('Fondată în inima vibrantă a Londrei, Regatul Unit, instituția noastră a devenit un far global pentru instrumentele de tranzacționare și educația financiară. [website_title] s-a remarcat pentru prima dată ca lider în Uniunea Europeană. Pentru a ne extinde orizonturile, am primit o diversitate de comercianți dincolo de granițele noastre inițiale începând cu 2025.', $locale, ['website_title' => $website_title]) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="banner">
        <div class="container">
            <h1 class="banner-title display-4 fw-bold text-center mb-4">
                {{ aiTrans('Modelarea căii pentru învățarea universală', $locale) }}</h1>
            <div class="text-center">
                <p>
                    {{ aiTrans(
                        '[website_title] reprezintă credința că instrumentele educaționale pentru investiții trebuie să fie accesibile tuturor. Cu o orientare către începători, disponibil în mai multe limbi și la prețuri accesibile, platforma [website_title] iluminează acest vast peisaj al înțelepciunii investiționale. Misiunea este clară: îmbogățirea cunoștințelor utilizatorilor despre principiile de investiție pe site-ul oficial [website_title]. Pe măsură ce anul 2025 progresează, aplicația [website_title] a fost premiată, consolidându-și recenzia [website_title] ca un partener de încredere în călătoria de învățare financiară.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                </p>
            </div>

            <div class="text-center mt-3 mt-md-4 mb-4 mb-md-0">
                
            </div>
        </div>
    </section>
@endsection
