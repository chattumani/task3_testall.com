@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Az oldalunkról szóló fontos adatok" }}</title>
    <meta name="description" content="{{ "Támogatjuk a kriptopénz-befektetőket a $website_title által. Prémium eszközökkel és szupporttal állunk rendelkezésre." }}" />
@endpush
@section('content')

<section class="banner">
    <div class="container">
        <h1 class="banner-title display-4 fw-bold text-center mb-4">{{$website_title}} {{aiTrans('A Weboldalról')}}</h1>
        <h2 class="banner-desc display-7 text-center mb-5"></h2>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="display-5 fw-bold mb-4">{{$website_title}} {{aiTrans('Csapat')}}</h2>
                <div>
                    <p>{{aiTrans('Egy elkötelezett csapat kollektív víziójából született')}} <a href="{{ route('home', $country) }}" class="text-secondary">{{$website_title}}</a>, {{aiTrans('a pénzügyi befektetések összetett világában a tisztánlátás jelzőfényeként áll.')}}</p>
                    <p>{{aiTrans('Az alapító elmék különböző szakmai diszciplínákból érkeztek, és elfogadták azt a tényt, hogy a befektetési elmélet labirintusszerű természete gyakran elrettenti a lelkes kezdőket. Úgy döntöttek, hogy egy utat hoznak létre az egyetemes befektetési műveltség felé.')}}</p>
                    <p>
                        {{ aiTrans(
                            'Összegzése céljából [website_title], ötvözi a kezdő finanszírozókat az iparági veteránok józan meglátásaival, így eligazítva őket a bonyolult pénzügyi környezetben.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans(
                            '[website_title] gondosan összeállít egy tanulási forráskönyvtárat, amely az egyénre szabja a tanulási utazást, és gazdag, informatív, átalakító élményt nyújt.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans(
                            'Lényegében a [website_title] platform a pénzügyi megerősítés mérföldköve, amely felruházza a felhasználókat azzal a bizalommal, hogy intelligens döntéseket hozzanak befektetési portfóliójuk irányításában és pénzügyi útjuk megkezdésében.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <picture>
                    <source srcset="{{asset('frontend/assets/tr/dist')}}/images/412_459__459_659fea57e03e6_about-half-1.webp" type="image/webp">
                    <source srcset="{{asset('frontend/assets/tr/dist')}}/images/_459_659fea57e03e6_about-half-1.webp" type="image/webp">
                    <img src="{{asset('frontend/assets/tr/dist')}}/images/_459_659fea57e03e6_about-half-1.webp" loading="lazy" width="459" height="412" alt="">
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
                    <source srcset="{{asset('frontend/assets/tr/dist')}}/images/234_459__459_659fea66da558_about-half-2.webp" type="image/webp">
                    <source srcset="{{asset('frontend/assets/tr/dist')}}/images/_459_659fea66da558_about-half-2.webp" type="image/webp">
                    <img src="{{asset('frontend/assets/tr/dist')}}/images/_459_659fea66da558_about-half-2.webp" loading="lazy" width="459" height="234" alt="">
                </picture>
            </div>
            <div class="col-md-8">
                <h2 class="display-5 fw-bold mb-4">
                    {{ aiTrans(
                        'Miért jött létre [website_title]?',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </h2>
                <div>
                    <p>
                        {{ aiTrans(
                            "[website_title] megalkotása egy nyilvánvaló szükségletből fakadt: a sűrű befektetési oktatás sűrűjében való eligazodás gyakran egy zavaros mocsárba sodorhatja a lelkes befektetőket, amelyet bonyolult zsargon és zavaró ábrák bombáznak. Ebből a szükségből fakadt a modern oktatási portál magja.",
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans(
                            "A kezdők felhatalmazásának küldetésével a [website_title] egyértelmű jelzőfényként áll, amely hídot kínál a bonyolult pénzügyi fogalmak titkainak világos megoldásához. Az ethosz itt az, hogy ne elárasszuk, hanem felemeljük és megvilágítsuk a tudást.",
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans(
                            "Az álom 2025-ben valósult meg, amikor [website_title] elegáns központként nyílt meg, amely a lelkes kezdőket és a tiszteletre méltó oktatási központokat köti össze. Ezzel támogatja a befektetési tudás demokratizálását, és mindenki számára elérhetővé teszi, aki keresi.",
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="banner">
    <div class="container">
        <h1 class="banner-title display-4 fw-bold text-center mb-4">{{aiTrans('Az Egyetemes Tanulás Útjának Kialakítása')}}</h1>
        <div class="text-center">
            <p>
                {{ aiTrans(
                    "[website_title] ethosza azon meggyőződésen alapul, hogy a befektetési tanulási eszközöket mindenki számára elérhetővé kell tenni. Ez a portál a kezdők felnevelésére, a sok nyelvet felölelő oktatásra és a gazdaságtudományi tudósok figyelmére lett tervezve, hogy megvilágítsa a pénzügyi oktatás bonyolult útjait. Ezt a küldetést követve a [website_title] platform célja, hogy biztosítsa a befektetés alapelveinek szilárd megértését, és megszilárdítsa helyét a 2025-es pénzügyi tanulási környezet mérföldköveként.",
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                </p>
        </div>

        </div>
    </div>
</section>
@endsection
