@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Souhrnná informace o našem webu" }}</title>
    <meta name="description" content="{{ "Nástroje a podpora, které $website_title poskytuje pro rozvoj vašich schopností a cílů v oblasti kryptoměn." }}" />
@endpush

@section('content')
<section class="banner">
    <div class="container">
        <h1 class="banner-title display-4 fw-bold text-center mb-4">{{aiTrans('O nás')}}</h1>
        <h2 class="banner-desc display-7 text-center mb-5">
            <p><strong>
                {{ aiTrans('Jako základní pilíř v oblasti vzdělávání pohání [website_title] cestu získávání znalostí. Eliminuje samotu samostudia tím, že spojuje studenty s kádrem erudovaných mentorů. Takoví mentoři jsou zruční v demystifikaci spletitých témat, aby byly přístupné a snadno asimilovatelné pro zvídavou mysl.',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                </strong></p>
        </h2>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="display-5 fw-bold mb-4">
                    {{ aiTrans('[website_title] Tým',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                    </h2>
                <div>
                    <p>{{aiTrans('Společnost')}} <a href="{{ route('home', $country) }}" class="text-secondary">{{$website_title}}</a>, {{aiTrans('která se zrodila ze synergie vizionářů, se objevila jako maják jasnosti v často spletitém investičním vesmíru, jehož cílem je vyrovnat finanční podmínky pro všechny.')}}</p>
                    <p>{{aiTrans('Tito průkopníci, kteří pocházeli z gobelínu profesí, byli spojeni jedinečným prozřením: labyrint investiční moudrosti byl pro dychtivé mysli zastrašující. Uvědomili si tuto prázdnotu a vykročili vpřed s demokratizací investiční prozíravosti.')}}</p>
                    <p>
                        {{ aiTrans('Výsledkem byl [website_title], prostředník spojující začínající finančníky s prozíravými učenci z fiskální oblasti, zběhlými v mapování spletitých terénů financí.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans('[website_title] pohání své patrony směrem k výukovým zdrojům na míru, které zaručují individualizovanou, všeobjímající a poučnou cestu složitostí investic.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans('Ve své podstatě je [website_title] nepostradatelným nástrojem, který posiluje uživatele, aby se prozíravě pohybovali ve svých fiskálních vodách a činili rozhodnutí, která jsou informovaná a obezřetná. Bez ohledu na hloubku vaší investiční prozíravosti, ať už začátečníka nebo znalce, platforma [website_title] se stane vaší bránou k ovládnutí investiční sféry.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <picture>
                    <source srcset="{{ asset('frontend/assets/cs/dist') }}/images/412_459__459_659eb9aa2bc04_about-half-1.webp" type="image/webp">
                    <source srcset="{{ asset('frontend/assets/cs/dist') }}/images/_459_659eb9aa2bc04_about-half-1.webp" type="image/webp">
                    <img src="{{ asset('frontend/assets/cs/dist') }}/images/_459_659eb9aa2bc04_about-half-1.webp" loading="lazy" width="459" height="412" alt="">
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
                    <source srcset="{{ asset('frontend/assets/cs/dist') }}/images/234_459__459_659eb9f8a9cc8_about-half-2.webp" type="image/webp">
                    <source srcset="{{ asset('frontend/assets/cs/dist') }}/images/_459_659eb9f8a9cc8_about-half-2.webp" type="image/webp">
                    <img src="{{ asset('frontend/assets/cs/dist') }}/images/_459_659eb9f8a9cc8_about-half-2.webp" loading="lazy" width="459" height="234" alt="">
                </picture>
            </div>
            <div class="col-md-8">
                <h2 class="display-5 fw-bold mb-4">
                    {{ aiTrans('Proč byl [website_title] vytvořen?',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                    </h2>
                <div>
                    <p>{{aiTrans('Zrodil se ze základního, ale hlubokého uvědomění, že prostředí investičního vzdělávání často vrhá nováčky do matoucí bouře složité terminologie a spletitých grafů, a byl koncipován jako protijed na takový zmatek. Bylo jasné, že existuje naléhavá poptávka po majáku, který by osvětloval cestu těm, kteří se vydávají na vzdělávací cestu.')}}</p>
                    <p>
                        {{ aiTrans('S neochvějným odhodláním podporovat uživatele v raných fázích jejich finančního vzdělávání spojuje [website_title] jednotlivce s nástroji, které transformují složitá finanční témata do snadno srozumitelných znalostí . Duch [website_title] se točí kolem osvícení, ne kolem přemáhání.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans('Vize pro lépe srozumitelnou vzdělávací zkušenost byla aktualizována odhalením [website_title], promyšleně vybraného portálu, který překlenuje propast mezi horlivými studenty a dodavateli znalostí. Tato mise je poháněna kupředu, protože platforma [website_title], včetně funkcí aplikace [website_title] a kontroly [website_title], zajišťuje, že oblast investic je přístupnější pro každého. Oficiální webové stránky [website_title] jsou dnes důkazem tohoto závazku a ohlašují novou éru investiční gramotnosti, jak se posouváme vpřed do 2025 a dále.',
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
        <h1 class="banner-title display-4 fw-bold text-center mb-4">{{aiTrans('Razíme cestu k univerzálnímu učení')}}</h1>
        <div class="text-center">
            <p>{{ aiTrans('Étos [website_title] je zakotven v představě, že přístup k investičním vzdělávacím nástrojům by měl být univerzálně dosažitelný. Tento portál, který je přizpůsoben tak, aby přijal začátečníky, oslavil jazykovou rozmanitost a uspokojil ty, kteří si uvědomují náklady, slouží jako maják v expanzivním [website_title] finanční moudrosti. Účelem tohoto úsilí je kultivovat obohacené porozumění základním principům investování. V 2025 platforma [website_title], včetně aplikace [website_title], nadále dostává pochvaly, o čemž svědčí nadšená recenze [website_title] na oficiálních stránkách [website_title].',
                $locale,
                ['website_title' => $website_title],
            ) }}
                </p>
        </div>

        <div class="text-center mt-3 mt-md-4 mb-4 mb-md-0">
            <button class="show-modal btn btn-primary text-white btn-lg shadow-lg px-3 px-md-5 fs-4">{{aiTrans('Víc se uč')}}</button>
        </div>
    </div>
</section>
@endsection
