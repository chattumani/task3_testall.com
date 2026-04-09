@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Omfattende oplysninger om vores mission" }}</title>
    <meta name="description" content="{{ "Opnå større succes i din kryptohandel nu med vores omfattende ressource på $website_title ." }}" />
@endpush
@section('content')
    <section class="bnr-section">
        <div class="uk-container">
            <div class="uk-text-center">
                <h1>
                    {{ aiTrans('[website_title] & [website_title] – Om os', $locale, ['website_title' => $website_title]) }}
                </h1>
            </div>
        </div>

    </section>

    <section class="uk-section">
        <div class="uk-container">

            <div class="uk-grid-large uk-flex-middle" uk-grid>

                <div class="uk-width-1-2@s order-1">
                    <img src="{{ asset('frontend/assets/da/dist') }}/images/500tradeintal.com-–-Who-We-Are-8-scaled-e1686665894800.jpeg"
                        alt="">
                </div>

                <div class="uk-width-1-2@s uk-first-column">
                    <h2 class="heading-br gre">
                        {{ aiTrans('[website_title] – Hvem er vi', $locale, ['website_title' => $website_title]) }}
                    </h2>
                    <p>
                        {{ aiTrans('Find ud af alt om [website_title] , hvem vi er, og hvorfor vi gør, som vi gør!', $locale, [
                            'website_title' => $website_title,
                        ]) }}
                    </p>
                    <p>{{ aiTrans('Vi er et multinationalt team af specialister i finansiel markedsføring, handelsfolk og forskere med mange års enestående erfaring i vores brancher. Vi har kombineret vores enorme rigdom af viden og ekspertise for at give dig en nemmere og mere sikker måde at handle på. I partnerskab med topmæglerfirmaer over hele kloden, som vi har undersøgt grundigt på dine vegne, vil vi matche dig med den bedste mægler til dine handelsbehov. Det gør vi gennem vores ekstraordinære teknologi, som bruger en kombination af kunstig intelligens (AI) og indviklede algoritmer til at afdække de rigtige partnere til din rejse. Det er lige meget, hvor du befinder dig i verden, vores kraftfulde AI arbejder superhurtigt for virkelig præcise resultater.') }}
                    </p>
                    <p>{{ aiTrans('Der er også mere.') }}</p>
                </div>

            </div>

        </div>
    </section>

    <section class="uk-section uk-section-muted">
        <div class="uk-container georgia">
            <p>
                {{ aiTrans(
                    'Vores mål er at give dig handel, du kan stole på, lige ved hånden. Mens al handel indebærer risiko, gennemsøger vores algoritmer og kunstig intelligens konstant markedet for at finde lukrative handelsmuligheder. Du kan enten vælge den automatiserede mulighed, som handler på dine vegne, den manuelle mulighed, hvor du forbliver fuldstændig i kontrol over dine handler – eller hybridversionen, en blanding af de to. Det er genialt, og [website_title] har allerede hjulpet handlende på alle niveauer med at tjene usædvanlige mængder penge!',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
            </p>
            <h3 class="gre">{{ aiTrans('Engang en start-up, nu et globalt brand!') }}</h3>
            <p>
                {{ aiTrans(
                    'Som alle andre virksomheder startede vi i det små. Vi var en ambitiøs start-up med store drømme om at forstyrre handelsmarkedet. Med investorer i ryggen er vi virkelig vokset, og vi er klar til at vokse endnu større. Vi ønsker, at du skal være en del af [website_title] og nyde alle fordelene ved at handle med ethvert aktiv lige fra din håndflade. Få mere at vide om vores værdier nedenfor.',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
            </p>
        </div>
    </section>

    <section class="uk-section">
        <div class="uk-container">

            <div class="uk-text-center uk-margin-medium-bottom">
                <h2 class="heading-bt">
                    {{ aiTrans('Vores værdier') }}
                </h2>
                <p>
                    {{ aiTrans(
                        'Tror du, [website_title] er et fupnummer? Tænk igen! Vi efterlever et sæt stærke værdier og høje standarder. Vi sætter altid vores kunder først. Sikkerhed og tryghed er en af ​​vores topprioriteter, og vi ønsker, at du får den bedst mulige handelsrejse, så alle vores mæglerpartnere bliver nøje undersøgt, før de slutter sig til os. Der er også mere:',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                </p>
            </div>

            <div uk-grid>
                <div class="uk-width-2-5@s">
                    <div class="uk-text-center" style="width: 280px;">
                        <img class="mauto"
                            src="{{ asset('frontend/assets/da/dist') }}/images/values-or-value-system-25173842.webp"
                            alt="">
                    </div>
                </div>
                <div class="uk-width-1-2@s">

                    <ul class="check-u2l">
                        <li>
                            <div class="ico-bx uk-margin-small-right">
                                <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
                                        role="img" height="1em" width="1em" viewBox="0 0 512 512">
                                        <path fill="currentColor"
                                            d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm144 276c0 6.6-5.4 12-12 12h-92v92c0 6.6-5.4 12-12 12h-56c-6.6 0-12-5.4-12-12v-92h-92c-6.6 0-12-5.4-12-12v-56c0-6.6 5.4-12 12-12h92v-92c0-6.6 5.4-12 12-12h56c6.6 0 12 5.4 12 12v92h92c6.6 0 12 5.4 12 12v56z">
                                        </path>
                                    </svg></span>
                            </div>
                            <div>
                                <strong>{{ aiTrans('Vi er gennemsigtige') }}</strong>
                                {{ aiTrans('. Vi gemmer os ikke væk, det du ser er hvad du får (uden skjulte gebyrer, faktisk uden gebyrer overhovedet for nu!).') }}
                            </div>
                        </li>

                        <li>
                            <div class="ico-bx uk-margin-small-right">
                                <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
                                        role="img" height="1em" width="1em" viewBox="0 0 512 512">
                                        <path fill="currentColor"
                                            d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm144 276c0 6.6-5.4 12-12 12h-92v92c0 6.6-5.4 12-12 12h-56c-6.6 0-12-5.4-12-12v-92h-92c-6.6 0-12-5.4-12-12v-56c0-6.6 5.4-12 12-12h92v-92c0-6.6 5.4-12 12-12h56c6.6 0 12 5.4 12 12v92h92c6.6 0 12 5.4 12 12v56z">
                                        </path>
                                    </svg></span>
                            </div>
                            <div>
                                <strong>{{ aiTrans('Vi tror på vækst .') }}</strong>
                                {{ aiTrans('Vi vil vokse sig større og større, forbedre verden af ​​generelle aktiver og Digital Assets’ handel – og tage dig med på vores rejse til succes.') }}
                            </div>
                        </li>

                        <li>
                            <div class="ico-bx uk-margin-small-right">
                                <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
                                        role="img" height="1em" width="1em" viewBox="0 0 512 512">
                                        <path fill="currentColor"
                                            d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm144 276c0 6.6-5.4 12-12 12h-92v92c0 6.6-5.4 12-12 12h-56c-6.6 0-12-5.4-12-12v-92h-92c-6.6 0-12-5.4-12-12v-56c0-6.6 5.4-12 12-12h92v-92c0-6.6 5.4-12 12-12h56c6.6 0 12 5.4 12 12v92h92c6.6 0 12 5.4 12 12v56z">
                                        </path>
                                    </svg></span>
                            </div>
                            <div>
                                <strong>{{ aiTrans('Vi er troværdige.') }}</strong>
                                {{ aiTrans('[website_title] er en fidus ikke! Du kan stole på os. Dine personlige oplysninger holdes fortrolige og deles aldrig med andre, medmindre du også udtrykkeligt tillader os. Selvfølgelig er vores velrenommerede mæglere tredjeparter, så vi beder alle vores brugere om at udføre deres egen due diligence og tjekke deres partner ud, før de begynder at handle på deres platforme.') }}
                            </div>
                        </li>

                        <li>
                            <div class="ico-bx uk-margin-small-right">
                                <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
                                        role="img" height="1em" width="1em" viewBox="0 0 512 512">
                                        <path fill="currentColor"
                                            d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm144 276c0 6.6-5.4 12-12 12h-92v92c0 6.6-5.4 12-12 12h-56c-6.6 0-12-5.4-12-12v-92h-92c-6.6 0-12-5.4-12-12v-56c0-6.6 5.4-12 12-12h92v-92c0-6.6 5.4-12 12-12h56c6.6 0 12 5.4 12 12v92h92c6.6 0 12 5.4 12 12v56z">
                                        </path>
                                    </svg></span>
                            </div>
                            <div>
                                <strong>{{ aiTrans('Vi er støttende .') }}</strong>
                                {{ aiTrans('Vi er ikke en navnløs, ansigtsløs hjemmeside eller app. [website_title] officielle hjemmeside og app (Android og iOS) giver kundesupport, når du har brug for os. For handelsforespørgsler foreslår vi, at du kontakter din mæglerpartners supportteam, men for alt andet – [website_title] er der for dig.') }}
                            </div>
                        </li>

                        <li>
                            <div class="ico-bx uk-margin-small-right">
                                <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
                                        role="img" height="1em" width="1em" viewBox="0 0 512 512">
                                        <path fill="currentColor"
                                            d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm144 276c0 6.6-5.4 12-12 12h-92v92c0 6.6-5.4 12-12 12h-56c-6.6 0-12-5.4-12-12v-92h-92c-6.6 0-12-5.4-12-12v-56c0-6.6 5.4-12 12-12h92v-92c0-6.6 5.4-12 12-12h56c6.6 0 12 5.4 12 12v92h92c6.6 0 12 5.4 12 12v56z">
                                        </path>
                                    </svg></span>
                            </div>
                            <div>
                                <strong>{{ aiTrans('Vi er kreative .') }}</strong>
                                {{ aiTrans('Vi bestræber os på at bringe dig den nyeste, bedste teknologi og finansielle oplysninger, så du kan nyde en jævn, problemfri handelsrejse med os. Så vi opdaterer konstant vores teknologi og vores ressourcer, så kreativt som muligt. Vi vil være de bedste, der findes – vores team sidder aldrig stille.') }}
                            </div>
                        </li>

                        <li>
                            <div class="ico-bx uk-margin-small-right">
                                <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
                                        role="img" height="1em" width="1em" viewBox="0 0 512 512">
                                        <path fill="currentColor"
                                            d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm144 276c0 6.6-5.4 12-12 12h-92v92c0 6.6-5.4 12-12 12h-56c-6.6 0-12-5.4-12-12v-92h-92c-6.6 0-12-5.4-12-12v-56c0-6.6 5.4-12 12-12h92v-92c0-6.6 5.4-12 12-12h56c6.6 0 12 5.4 12 12v92h92c6.6 0 12 5.4 12 12v56z">
                                        </path>
                                    </svg></span>
                            </div>
                            <div>
                                <strong>{{ aiTrans('Vi forsker .') }}</strong>
                                {{ aiTrans('I forlængelse af ovenstående punkt. Vi udfører altid grundig forskning i vores konkurrenter, potentielle mæglerpartnere, teknologi og selvfølgelig de finansielle markeder. Det gør vi, så du også holder dig informeret – og så du får en oplevelse i topkvalitet med [website_title] .') }}
                            </div>
                        </li>

                        <li>
                            <div class="ico-bx uk-margin-small-right">
                                <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
                                        role="img" height="1em" width="1em" viewBox="0 0 512 512">
                                        <path fill="currentColor"
                                            d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm144 276c0 6.6-5.4 12-12 12h-92v92c0 6.6-5.4 12-12 12h-56c-6.6 0-12-5.4-12-12v-92h-92c-6.6 0-12-5.4-12-12v-56c0-6.6 5.4-12 12-12h92v-92c0-6.6 5.4-12 12-12h56c6.6 0 12 5.4 12 12v92h92c6.6 0 12 5.4 12 12v56z">
                                        </path>
                                    </svg></span>
                            </div>
                            <div>
                                <strong>{{ aiTrans('Vi tror på teamwork .') }}</strong>
                                {{ aiTrans('Vi har et dygtigt team af mennesker, og vi samarbejder for at sikre, at vores brugeres oplevelse altid er positiv.') }}
                            </div>
                        </li>

                    </ul>


                </div>
            </div>

            <div class="uk-text-center uk-margin-medium-top">
                <a class="cu-button" href="{{ route('home', $country) }}"><strong>
                        {{ aiTrans('Tilmeld dig her for din GRATIS [website_title] konto', $locale, [
                            'website_title' => $website_title,
                        ]) }}
                    </strong></a>
            </div>

    </section>

    <section class="uk-section uk-section-muted">
        <div class="uk-container">

            <h2 class="heading-br gre">{{ aiTrans('Sikkerhed og sikkerhed er vores topprioriteter') }}</h2>
            <p>
                {{ aiTrans(
                    'Alt ovenstående giver dig det ultimative inden for handel med digitale aktiver og andre aktiver – vi ved, at vi står med hoved og skuldre over enhver anden tilgængelig hjemmeside eller app. Slut dig til os og oplev forskellen [website_title] .',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
            </p>
            <a class="cu-button uk-margin-small-top"
                href="{{ route('home', $country) }}"><strong>{{ aiTrans('Klik her for at tilmelde dig') }}</strong></a>

        </div>
    </section>


    <section class="uk-section">
        <div class="uk-container">
            <div class="uk-flex-bottom uk-grid-match" uk-grid>

                <div class="uk-width-1-2@s">
                    <div class="sec-bg">
                        <img src="{{ asset('frontend/assets/da/dist') }}/images/sec-bg.jpeg" alt="">
                        <div class="sec-bg-box">
                            <p><strong>{{ aiTrans('Åbning af markederne for krypto, digitale aktiver og andre aktiver for alle') }}</strong>
                            </p>
                            <p>{{ aiTrans('Traditionelt har handel på de finansielle markeder været forbeholdt dem, der er in-the-know, for dem med bankkonti, i visse regioner og i en streng aldersgruppe. Det har vi ændret ved hjælp af teknologi.') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="uk-width-1-2@s">
                    <h2 class="heading-br gre">
                        {{ aiTrans('Mere om, hvad [website_title] gør', $locale, ['website_title' => $website_title]) }}
                    </h2>
                    <p>{{ aitrans('Et af de vigtigste aspekter af det, vi gør, er at gennemgå alle de finansielle markeder, og vi gør dette hver eneste handelsdag. Mens vi gør det, afdækker vi top handelspartnere og premium finansielle tjenester for at hjælpe dig med at få succes med handel med kryptovaluta og andre aktiver. Selvfølgelig er der altid risiko forbundet med enhver handel, så vi råder dig til at udføre din egen due diligence, men vi sigter mod at minimere denne risiko ved at give dig banebrydende teknologi.') }}
                    </p>
                    <p>
                        {{ aiTrans(
                            'Denne teknologi bruger exceptionelle algoritmer og kunstig intelligens til at spotte frugtbare handelsmuligheder ved konstant at scanne markederne og se på historiske mønstre såvel som aktuelle globale begivenheder. Når en mulighed opstår, advarer [website_title] dig – hvis du bruger vores manuelle værktøj, kan du vælge at handle eller ej. Vores automatiserede værktøj vil gøre det hele på dine vegne, mens vores hybridværktøj er en kombination af begge. Alt dette i din hule hånd!',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                    </p>
                    <p>{{ aiTrans('Før du begynder at handle, samarbejder vi dig med en betroet mæglerpartner fra din region, så du kan bruge deres platform. Mens vi kontrollerer alle vores mæglerselskaber, da de er tredjeparter, beder vi dig læse deres vilkår og betingelser og privatlivspolitikker samt udføre din egen due diligence.') }}
                    </p>
                    <p>{{ aiTrans('Se os som din finansielle marketingpartner – men der er også så meget mere til os, som du vil opdage!') }}
                    </p>
                </div>

            </div>
        </div>
    </section>


    <section class="uk-section uk-section-muted">
        <div class="uk-container">
            <div class="uk-flex-middle uk-grid-match" uk-grid>

                <div class="uk-width-1-2@s">
                    <img src="{{ asset('frontend/assets/da/dist') }}/images/Gemini-Want_To_Be_a_Crypto_Trader__Bring_Your_Appetite_for_Risk.webp"
                        alt="">
                </div>

                <div class="uk-width-1-2@s">
                    <h2 class="heading-br gre">{{ aiTrans('Kryptohandel for alle!') }}</h2>
                    <p>{{ aiTrans('I løbet af det seneste årti er kryptohandel især eksploderet, og det, der er så vidunderligt ved det, er, at det er åbent for alle. Du behøver ikke en bankkonto, du behøver ikke et kreditkort, du behøver ikke bekymre dig om grænseoverskridende betalinger, fordi Crypto er for alle, uanset uddannelse, baggrund, alder, køn eller placering. Det har gjort alle lige i handelsverdenen. Du kan også handle med andre aktiver ved at bruge vores service.') }}
                    </p>
                    <p>
                        {{ aiTrans(
                            'Men vi ved også, at mange mennesker ikke forstår, hvordan man handler. Det er her, [website_title] kommer til sin ret, fordi den partner dig med den rigtige mæglerpartner, og den anvender AI med algoritmer til at hjælpe dig med at finde lukrative handelsmuligheder. Dermed ikke sagt, at [website_title] kun er for begyndere. Det er for ALLE TRADER, novice, intermediate eller avancerede.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                    </p>
                    <p>{{ aiTrans('Sammen hjælper vi dig med at nå din økonomiske frihed.') }}</p>
                    <p>{{ aiTrans('Aktiver din handelskonto – så vælger du, hvilket aktiv du vil handle.') }}</p>
                    <div class="uk-margin-medium-top">
                        <a class="cu-button"
                            href="{{ route('home', $country) }}"><strong>{{ aiTrans('Tilmeld dig her') }}</strong></a>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
