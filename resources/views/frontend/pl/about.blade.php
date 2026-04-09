@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Co warto wiedzieć o naszej witrynie" }}</title>
    <meta name="description" content="{{ "Zorientuj się, jak $website_title poprawia Twoje inwestycyjne strategie w kryptowaluty, dostarczając zaawansowane funkcje i wsparcie" }}" />
@endpush

@section('content')

<section class="banner">
    <div class="container">
        <h1 class="banner-title display-4 fw-bold text-center mb-4">{{aiTrans('O nas')}}</h1>
        <h2 class="banner-desc display-7 text-center mb-5">
            <p><strong>
                
                {{ aiTrans(
                    'Jako filar w dziedzinie edukacji, [website_title] napędza podróż w kierunku zdobywania wiedzy. Eliminuje samotność samodzielnej nauki, łącząc uczniów z kadrą erudycyjnych mentorów. Tacy mentorzy są biegli w demistyfikowaniu zawiłych tematów, czyniąc je dostępnymi i łatwo przyswajalnymi dla ciekawskiego umysłu.',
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
                    
                    {{ aiTrans(
                        '[website_title] Zespół',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </h2>
                <div>
                    <p>{{aiTrans('Zrodzony z synergii wizjonerów,')}} <a href="{{route('home',$country)}}" class="text-secondary">{{$website_title}}</a> {{aiTrans('stał się latarnią morską w często zawiłym wszechświecie inwestycyjnym, mając na celu wyrównanie szans finansowych dla wszystkich.')}}</p>
                    <p>{{aiTrans('Tych pionierów, wywodzących się z różnych zawodów, połączyło osobliwe objawienie: labirynt mądrości inwestycyjnej był onieśmielający dla chętnych umysłów. Dostrzegając tę pustkę, posunęli się naprzód w kierunku demokratyzacji przenikliwości inwestycyjnej.')}}</p>
                    <p>
                        {{ aiTrans(
                            'W rezultacie powstał [website_title], kanał łączący początkujących finansistów z bystrymi uczonymi w dziedzinie fiskalnej, biegłymi w wytyczaniu skomplikowanych terenów finansów.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans(
                            '[website_title] popycha swoich klientów w kierunku dostosowanych do potrzeb zasobów edukacyjnych, gwarantując zindywidualizowaną, wszechstronną i pouczającą podróż przez zawiłości inwestycji.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans(
                            'W swojej istocie [website_title] jest nieodzownym instrumentem, wspierającym użytkowników w poruszaniu się po ich wodach fiskalnych z rozwagą i podejmowaniu decyzji, które są zarówno świadome, jak i ostrożne. Bez względu na głębię Twojej przenikliwości inwestycyjnej, niezależnie od tego, czy jesteś nowicjuszem, czy koneserem, platforma [website_title] stanie się Twoją bramą do opanowania sfery inwestycyjnej.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-center">
                <picture>
                    <source srcset="{{ asset('frontend/assets/pl/dist') }}/images/412_459__459_659eb9aa2bc04_about-half-1.webp" type="image/webp">
                    <source srcset="{{ asset('frontend/assets/pl/dist') }}/images/_459_659eb9aa2bc04_about-half-1.webp" type="image/webp">
                    <img src="{{ asset('frontend/assets/pl/dist') }}/images/_459_659eb9aa2bc04_about-half-1.webp" loading="lazy" width="459" height="412" alt="">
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
                    <source srcset="{{ asset('frontend/assets/pl/dist') }}/images/234_459__459_659eb9f8a9cc8_about-half-2.webp" type="image/webp">
                    <source srcset="{{ asset('frontend/assets/pl/dist') }}/images/_459_659eb9f8a9cc8_about-half-2.webp" type="image/webp">
                    <img src="{{ asset('frontend/assets/pl/dist') }}/images/_459_659eb9f8a9cc8_about-half-2.webp" loading="lazy" width="459" height="234" alt="">
                </picture>
            </div>
            <div class="col-md-8">
                <h2 class="display-5 fw-bold mb-4">
                    {{ aiTrans(
                        'Dlaczego stworzono [website_title]?',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </h2>
                <div>
                    <p>
                        {{ aiTrans(
                            'Zrodzony z fundamentalnej, ale głębokiej świadomości, że krajobraz edukacji inwestycyjnej często rzuca nowicjuszy w oszałamiającą burzę złożonej terminologii i zawiłych wykresów, [website_title] został pomyślany jako antidotum na takie zamieszanie. Było jasne, że istnieje pilne zapotrzebowanie na latarnię morską, która oświetliłaby drogę tym, którzy wyruszają w edukacyjną podróż.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans(
                            'Dzięki niezłomnemu zaangażowaniu we wspieranie użytkowników na wczesnych etapach ich edukacji finansowej, [website_title] łączy osoby z narzędziami, które przekształcają skomplikowane tematy finansowe w łatwe do zrozumienia bryłki wiedzy. Duch [website_title] obraca się wokół oświecenia, a nie przytłaczania.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans(
                            'Wizja łatwiejszego w nawigacji doświadczenia edukacyjnego została zrealizowana wraz z odsłonięciem [website_title], starannie wyselekcjonowanego portalu, który wypełnia lukę między gorliwymi studentami a dostarczycielami wiedzy. Misja ta jest napędzana, ponieważ platforma [website_title], w tym aplikacja [website_title] i funkcje recenzji [website_title], zapewnia, że sfera inwestycji jest bardziej dostępna dla wszystkich. Oficjalna strona internetowa [website_title] jest dziś świadectwem tego zaangażowania, zwiastując nową erę wiedzy inwestycyjnej w miarę jak idziemy naprzód w 2025 i dalej.',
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
        <h1 class="banner-title display-4 fw-bold text-center mb-4">{{aiTrans('Wykuwanie ścieżki do uniwersalnego uczenia się')}}</h1>
        <div class="text-center">
            <p>
                {{ aiTrans(
                    'Etos [website_title] jest zakorzeniony w przekonaniu, że dostęp do narzędzi edukacyjnych w zakresie inwestowania powinien być powszechnie osiągalny. Portal ten, dostosowany z myślą o początkujących, celebrowaniu różnorodności językowej i zaspokajaniu potrzeb osób zwracających uwagę na koszty, służy jako latarnia morska w ekspansywnej [website_title] mądrości finansowej. Celem tego przedsięwzięcia jest kultywowanie wzbogaconego zrozumienia podstawowych założeń inwestowania. W 2025 platforma [website_title], w tym aplikacja [website_title], nadal otrzymuje pochwały, o czym świadczy pochlebna recenzja [website_title] na oficjalnej stronie [website_title].',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                </p>
        </div>

        <div class="text-center mt-3 mt-md-4 mb-4 mb-md-0">
            <button class="show-modal btn btn-primary text-white btn-lg shadow-lg px-3 px-md-5 fs-4">Dowiedz się więcej</button>
        </div>
    </div>
</section>
@endsection
