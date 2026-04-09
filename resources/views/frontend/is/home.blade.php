@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title : Opinbert dulritunarviðskiptaforrit 2025" }}</title>
    <meta name="description" content="{{ "Uppgötvaðu $website_title opinbera appið 2025 sem tengir dulmálsmiðlara við áreiðanlega miðlara. Kafaðu inn í heim dulritunargjaldmiðlaviðskipta." }}" />
@endpush
@section('content')

<section class="uk-section uk-section-large hero-section">
    <div class="uk-container">

        <div class="uk-grid-large" uk-grid>

            <div class="uk-width-expand@s uk-text-center uk-text-left@s">
                <h1 class="uagb-heading-text">{{ $website_title }} {{aiTrans('opinber app vefsíða [2025]')}}</h1>
            </div>

            <div class="uk-width-auto@s">
                <div class="hero-form">
                    <h3>{{ aiTrans(
                        'Vertu með í [website_title] ókeypis',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                        </h3>
                    @include('frontend.is.components.form')
                </div>
            </div>

        </div>

    </div>
</section>

<section class="uk-section uk-section-dark">
    <div class="uk-container">
        <p>
            <strong class="">{{ "Viðvörun" }}</strong> : 
            <span class="change-by-command">{{ "$website_title Viðskiptavettvangur er ætlaður að styðja kaupmenn á fjármálamörkuðum en øll fjármálaviðskipti eru meðfædd hætta. Við leitumst við að útbúa upplýsingar og þjónustu sem eru gagnlegar, en það er mikilvægt að átta sig á að viðskipti gætu haft fjárhaglegt afleiðingar og útkoman er óákveðin. Upplýsingar á vettvangi okkar eru ætlaðar að upplýsa, ekki að ráðleggja um fjárfestingar. Við hvetjum notendur til að gera sína eigin rannsóknir áður en þeir gera viðskiptaákvarðanir." }}</span>
        </p>

        <p>
            
            {{ aiTrans(
                '[website_title] býður ekki upp á persónulega fjármálaráðgjöf og er ekki fjármálaráðgjafi. Notendur ættu að axla
                fulla ábyrgð á viðskiptaákvörðunum sínum og vera meðvitaðir um staðbundnar fjármálareglur. Þó að við tengjum
                kaupmenn við miðlara, vinsamlegast vertu meðvituð um svæðisbundnar takmarkanir og tryggðu að farið sé að
                staðbundnum lögum. Pallurinn okkar rukkar ekki notendur; við gætum fengið bætur frá miðlari samstarfsaðila
                fyrir árangursríkar tilvísanir.',
                $locale,
                ['website_title' => $website_title],
            ) }}
            </p>
        <p>{{aiTrans('Þó að meginmarkmið okkar sé að tengja kaupmenn við virta miðlara, eru ákveðnar svæðisbundnar takmarkanir til
            staðar. Til dæmis kynnum við ekki þjónustu okkar eða tökum við viðskiptavinum frá Bretlandi vegna banns
            Fjármálaeftirlitsins á CFD-viðskiptum með cryptocurrency, samkvæmt PS 20/10 reglugerðum.')}}</p>
    </div>
</section>

<section class="uk-section uk-section-muted">
    <div class="uk-container">
        <div uk-grid>

            <div class="uk-width-1-2@s">
                <h2 class="td">
                    {{ aiTrans(
                        'Af hverju að versla með [website_title] App ?',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </h2>
                <p><strong>{{ $website_title }}</strong> 
                    {{ aiTrans(
                        'er kjörinn áfangastaður til að finna áreiðanlega miðlara. Verndaðu þig fyrir sviksamlegri starfsemi með því að velja fyrirtæki með sannað afrekaskrá, háþróaðan viðskiptahugbúnað og ofgnótt af áhrifaríkum tækjum sem geta aukið viðskiptaafköst þín. [website_title] hentar vel fyrir bæði byrjendur og vana kaupmenn.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
                <p>
                    
                    {{aiTrans('Dulritunargjaldeyrismarkaðurinn státar sem stendur af hástöfum á bilinu 900 milljarðar dollara til 1 trilljón dollara, sem gefur til kynna stöðugleikatímabil dulritunarmyntanna. En hversu lengi mun þetta endast? Hvað ef þú missir af þessu tækifæri til að taka þátt á meðan aðgangshindranir eru tiltölulega lágar?')}}</p>
                <p>
                    
                    {{aiTrans('Við urðum öll vitni að atburðum ársins 2021, þegar dulritunarmarkaðurinn jókst og náði markaðsvirði upp á 2,9 billjónir Bandaríkjadala, og Bitcoin einn var í viðskiptum yfir $67K.')}}</p>
                <p>
                    {{ aiTrans(
                        'Sérfræðingar sjá fyrir sér aðra svipaða uppsveiflu á sjóndeildarhringnum. Með [website_title] geturðu verið vel undirbúinn. Að þessu sinni gæti komið að þér að hagnast á gríðarlegum möguleikum dulritunargjaldmiðla!',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
                <a class="cu-button show-modal" href="#">{{aiTrans('LESTU MEIRA UM OKKUR')}}</a>
            </div>
            <div class="uk-width-1-2@s">
                <img src="{{ asset('frontend/assets/is/dist') }}/images/Bit-Evex-why-trade-with-us-min.jpeg" alt="">
            </div>
            <div>
                <div>
</section>

<section class="uk-section uk-section-dark f17">
    <div class="uk-container">
        <h2 class="tg">{{ aiTrans('Hvernig virkar', $locale) }} {{ $website_title }} ?</h2>
        <p>{{ $website_title }} {{ aiTrans('appið virkar á frekar einfaldan hátt. Við skráningu þína mun', $locale) }} {{ $website_title }} {{ aiTrans('samstundis para þig við einn af samstarfsaðilum okkar.', $locale) }}</p>
        <p>{{ aiTrans('Þó að', $locale) }} {{ $website_title }} {{ aiTrans('bjóði ekki upp á sinn eigin sérstaka viðskiptavettvang, höfum við stofnað til samstarfs við ýmsa virta alþjóðlega miðlara. Við byrjum viðskiptaupplifun þína með því að tengja þig við einn af óvenjulegum miðlarum okkar. Þessi tenging veitir þér fullan aðgang að viðskiptakerfum þeirra, sem gerir þér kleift að hefja Bitcoin viðskiptaferð þína með sjálfstrausti.', $locale) }}</p>
    </div>
</section>


<section class="uk-section uk-section-muted">
    <div class="uk-container">

        <div class="uk-text-center">
            <h2 class="td">{{ aiTrans('Hvernig á að hefja viðskipti með', $locale) }} {{ $website_title }}</h2>
            <p>{{ aiTrans('Taktu fyrsta skrefið með', $locale) }} {{ $website_title }}! {{ aiTrans('Núverandi augnablik býður upp á frábært tækifæri til að kafa inn á dulritunarmarkaðinn. Bregðast hratt við áður en verðmæti Bitcoin hækkar enn og aftur! Kveiktu á viðskiptaferð þinni með því að finna virtan miðlara í gegnum', $locale) }} {{ $website_title }} {{ aiTrans('pallinn, sem er ókeypis. Þú getur náð þessu öllu í aðeins þremur einföldum skrefum:', $locale) }}</p>
        </div>

        <div class="uk-child-width-1-3@s uk-margin-medium-top" uk-grid>
            <div>
                <div class="icon-clean">
                    <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512" width="1em" height="1em" aria-hidden="true">
                            <path d="M248 8C111 8 0 119 0 256s111 248 248 248 248-111 248-248S385 8 248 8zm0 96c48.6 0 88 39.4 88 88s-39.4 88-88 88-88-39.4-88-88 39.4-88 88-88zm0 344c-58.7 0-111.3-26.6-146.5-68.2 18.8-35.4 55.6-59.8 98.5-59.8 2.4 0 4.8.4 7.1 1.1 13 4.2 26.6 6.9 40.9 6.9 14.3 0 28-2.7 40.9-6.9 2.3-.7 4.7-1.1 7.1-1.1 42.9 0 79.7 24.4 98.5 59.8C359.3 421.4 306.7 448 248 448z" fill="currentColor"></path>
                        </svg>
                    </span>
                    <h3>{{ aiTrans('Skráðu þig fyrir', $locale) }} {{ $website_title }}</h3>
<p>{{ aiTrans('Opnaðu alla möguleika dulritunargjaldmiðilsmarkaðarins með því að skrá þig hjá', $locale) }} {{ $website_title }}. {{ aiTrans('Skráningarferlið er hratt, einfalt og síðast en ekki síst – kostnaðarlaust! Upphaflega skaltu slá inn upplýsingarnar þínar á meðfylgjandi eyðublaði. Í kjölfarið mun', $locale) }} {{ $website_title }} {{ aiTrans('reikniritið samræma þig við hentugasta miðlarann ​​á þínu svæði, sem mun síðan staðfesta reikninginn þinn.', $locale) }}</p>
                </div>
            </div>

            <div>
                <div class="icon-clean">
                    <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="1em" height="1em" aria-hidden="true">
                            <path d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm144 276c0 6.6-5.4 12-12 12h-92v92c0 6.6-5.4 12-12 12h-56c-6.6 0-12-5.4-12-12v-92h-92c-6.6 0-12-5.4-12-12v-56c0-6.6 5.4-12 12-12h92v-92c0-6.6 5.4-12 12-12h56c6.6 0 12 5.4 12 12v92h92c6.6 0 12 5.4 12 12v56z" fill="currentColor"></path>
                        </svg></span>
                        <h3>{{ aiTrans('Bættu fé inn á', $locale) }} {{ $website_title }} {{ aiTrans('reikninginn þinn', $locale) }}</h3>
                        <p>{{ aiTrans('Til að leggja inn pantanir þarf að fjármagna viðskiptareikninginn þinn. Sem betur fer bjóða miðlarar okkar upp á ýmsar greiðslumáta, sem gerir þér kleift að velja hentugustu leiðina til að leggja inn fé! Auk þess halda þeir tiltölulega lágum aðgangskröfum og þurfa aðeins lágmarksinnborgun upp á $250. Við skorum á þig að finna betri samning!', $locale) }}</p>
                </div>
            </div>

            <div>
                <div class="icon-clean">
                    <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="1em" height="1em" aria-hidden="true">
                            <path d="M173.898 439.404l-166.4-166.4c-9.997-9.997-9.997-26.206 0-36.204l36.203-36.204c9.997-9.998 26.207-9.998 36.204 0L192 312.69 432.095 72.596c9.997-9.997 26.207-9.997 36.204 0l36.203 36.204c9.997 9.997 9.997 26.206 0 36.204l-294.4 294.401c-9.998 9.997-26.207 9.997-36.204-.001z" fill="currentColor"></path>
                        </svg></span>
                        <h3>{{ aiTrans('Byrjaðu viðskipti með', $locale) }} {{ $website_title }}!</h3>
                        <p>{{ aiTrans('Það er allt sem þarf! Þú ert búinn að byrja að eiga viðskipti með Bitcoin ásamt öðrum dulritunargjaldmiðlum. Af hverju ekki að kanna gjaldeyrispör eða kafa í kaup og sölu hlutabréfa? Viðskiptavettvangur miðlarans er búinn til að takast á við þetta allt. Heimurinn er svo sannarlega ostran þín!', $locale) }}</p>
                </div>
            </div>
        </div>

        <div class="uk-text-center uk-margin-medium-top">
            <p>{{ aiTrans('Safnaðu og taktu út viðskiptatekjur þínar með því að nota fjölmargar greiðsluaðferðir sem', $locale) }} {{ $website_title }} {{ aiTrans('tengdir miðlarar auðvelda. Það fer eftir miðlara, þú getur notað bankareikninginn þinn, kredit- eða debetkort eða fjölda annarra greiðslukerfa þriðja aðila.', $locale) }}</p>
        </div>

    </div>
</section>

<section class="uk-section uk-section-bg td">
    <div class="uk-container uk-text-center">
        <h2 class="td">{{ aiTrans('SKRÁÐU ÖRYGGI Í', $locale) }} {{ $website_title }}</h2>
        <p>{{ aiTrans('Sérstakur þjónustudeild miðlara okkar mun vera til staðar allan sólarhringinn til að svara öllum fyrirspurnum sem þú gætir haft. Þar að auki fá', $locale) }} {{ $website_title }} {{ aiTrans('viðskiptavinir einnig ókeypis persónulegan reikningsstjóra til að aðstoða þá í upphafi.', $locale) }}</p>
        <div class="uk-margin-small-top">
            <a class="cu-button show-modal" href="#">{{ aiTrans('SKRÁÐIÐ ÖRYGGI', $locale) }}</a>
        </div>
    </div>
</section>


<section class="uk-section uk-section-dark">
    <div class="uk-container">
        <h2 class="tg uk-text-center">{{ $website_title }} {{aiTrans('Helstu eiginleikar')}}</h2>

        <div class="uk-child-width-1-2@s uk-child-width-1-4@m uk-grid-divider" uk-grid>
            <div>
                <div class="box-border">
                    <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="1em" height="1em" aria-hidden="true">
                            <path d="M400 32H48C21.49 32 0 53.49 0 80v352c0 26.51 21.49 48 48 48h352c26.51 0 48-21.49 48-48V80c0-26.51-21.49-48-48-48zm0 400H48V80h352v352zm-35.864-241.724L191.547 361.48c-4.705 4.667-12.303 4.637-16.97-.068l-90.781-91.516c-4.667-4.705-4.637-12.303.069-16.971l22.719-22.536c4.705-4.667 12.303-4.637 16.97.069l59.792 60.277 141.352-140.216c4.705-4.667 12.303-4.637 16.97.068l22.536 22.718c4.667 4.706 4.637 12.304-.068 16.971z" fill="currentColor"></path>
                        </svg></span>
                    <h3>{{aiTrans('Fljótleg og einföld skráning')}}</h3>
                    <p>
                        {{ aiTrans(
                            'Það tekur aðeins nokkrar sekúndur að búa til [website_title] reikning! Við höfum gert ráðstafanir til að tryggja að [website_title] sé ekki bara hraðvirkt heldur líka algjörlega ókeypis. Innan nokkurra augnablika vísar vettvangurinn okkar þér á skilvirkan hátt til virtans miðlara, sem tryggir að þú getir hafið viðskiptaferð þína án tafar og án fjárhagslegrar skuldbindingar af þinni hálfu.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
            <div>
                <div class="box-border">
                    <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="1em" height="1em" aria-hidden="true">
                            <path d="M400 32H48C21.49 32 0 53.49 0 80v352c0 26.51 21.49 48 48 48h352c26.51 0 48-21.49 48-48V80c0-26.51-21.49-48-48-48zm0 400H48V80h352v352zm-35.864-241.724L191.547 361.48c-4.705 4.667-12.303 4.637-16.97-.068l-90.781-91.516c-4.667-4.705-4.637-12.303.069-16.971l22.719-22.536c4.705-4.667 12.303-4.637 16.97.069l59.792 60.277 141.352-140.216c4.705-4.667 12.303-4.637 16.97.068l22.536 22.718c4.667 4.706 4.637 12.304-.068 16.971z" fill="currentColor"></path>
                        </svg></span>
                    <h3>{{aiTrans('Löggiltir miðlarar')}}</h3>
                    <p>
                        {{ aiTrans(
                            'Sérhver miðlari tengdur [website_title] er einstaklega áreiðanlegur og setur öryggi í forgang. Þeir fylgja nákvæmlega iðnaðarstöðlum og reglugerðum til að veita fjármálaþjónustu innan viðkomandi svæðis.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
            <div>
                <div class="box-border">
                    <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="1em" height="1em" aria-hidden="true">
                            <path d="M400 32H48C21.49 32 0 53.49 0 80v352c0 26.51 21.49 48 48 48h352c26.51 0 48-21.49 48-48V80c0-26.51-21.49-48-48-48zm0 400H48V80h352v352zm-35.864-241.724L191.547 361.48c-4.705 4.667-12.303 4.637-16.97-.068l-90.781-91.516c-4.667-4.705-4.637-12.303.069-16.971l22.719-22.536c4.705-4.667 12.303-4.637 16.97.069l59.792 60.277 141.352-140.216c4.705-4.667 12.303-4.637 16.97.068l22.536 22.718c4.667 4.706 4.637 12.304-.068 16.971z" fill="currentColor"></path>
                        </svg></span>
                    <h3>{{aiTrans('Superior viðskiptahugbúnaður')}}</h3>
                    <p>
                        {{ aiTrans(
                            'Þökk sé [website_title] samstarfsaðilum færðu aðgang að nokkrum af vinsælustu viðskiptakerfum um allan heim. Frá MetaTrader 4 og 5 til miðlarasértækra valkosta, viðskiptahugbúnaður samstarfsaðila okkar er í raun í fyrsta flokki.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
            <div>
                <div class="box-border">
                    <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="1em" height="1em" aria-hidden="true">
                            <path d="M400 32H48C21.49 32 0 53.49 0 80v352c0 26.51 21.49 48 48 48h352c26.51 0 48-21.49 48-48V80c0-26.51-21.49-48-48-48zm0 400H48V80h352v352zm-35.864-241.724L191.547 361.48c-4.705 4.667-12.303 4.637-16.97-.068l-90.781-91.516c-4.667-4.705-4.637-12.303.069-16.971l22.719-22.536c4.705-4.667 12.303-4.637 16.97.069l59.792 60.277 141.352-140.216c4.705-4.667 12.303-4.637 16.97.068l22.536 22.718c4.667 4.706 4.637 12.304-.068 16.971z" fill="currentColor"></path>
                        </svg></span>
                    <h3>{{aiTrans('Fjölbreytt fjárfestingasafn')}}</h3>
                    <p>
                        {{ aiTrans(
                            'Þó að [website_title] geti sannarlega boðið kaupmönnum mögulega ábatasöm tækifæri, hvers vegna að takmarka þig? Miðlarar okkar gera þér kleift að eiga viðskipti með næstum hvaða cryptocurrency sem er til. Auk þess, með því að eiga viðskipti með aðrar eignir eins og hlutabréf, framtíð, gjaldeyri og margt fleira, geturðu varið fjárfestingar þínar og lágmarkað áhættu.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="uk-section uk-section-muted">
    <div class="uk-container">
        <h2 class="td">{{ $website_title }} {{ aiTrans('forrit', $locale) }}</h2>
        <p>{{ $website_title }} {{ aiTrans('er háþróaður viðskiptahugbúnaður og forrit sem gerir þér kleift að eiga viðskipti með dulritunargjaldmiðla óaðfinnanlega, hvort sem þú ert heima eða á ferðinni. Með bæði sjálfvirkum og handvirkum viðskiptaham hefur þú sveigjanleika til að velja það sem hentar þínum viðskiptastíl.', $locale) }}</p>
        <p>{{ aiTrans('Sjálfvirki viðskiptahamurinn, þekktur sem „viðskiptavélmenni“, starfar óþreytandi á', $locale) }} {{ $website_title }} {{ aiTrans('appinu og framkvæmir viðskipti allan sólarhringinn. Það nýtir viðskiptavísamerki og fer eftir fyrirfram ákveðnum reglum til að opna og loka cryptocurrency-viðskiptum.', $locale) }}</p>
        <p>{{ aiTrans('Vertu viss um, öryggi og öryggi', $locale) }} {{ $website_title }} {{ aiTrans('App okkar er í fyrirrúmi. Við setjum friðhelgi virðra meðlima okkar í forgang og tryggjum vernd á öllum stigum viðskiptaferðar þinnar.', $locale) }}</p>
        <div class="uk-margin-small-top">
            <a class="cu-button show-modal" href="#">{{ aiTrans('LESTU MEIRA UM OKKUR', $locale) }}</a>
        </div>
    </div>
</section>

<section class="uk-section uk-section-dark f17">
    <div class="uk-container">
        <div class="uk-grid-large" uk-grid>
            <div class="uk-width-1-2@s">
                <div>
                    <img src="{{ asset('frontend/assets/is/dist') }}/images/Bit-Evex-for-novice-traders-min-scaled-e1694508482946.jpeg" alt="">
                </div>
            </div>
            <div class="uk-width-1-2@s">
                <h2 class="tg">{{ $website_title }} {{ aiTrans('sniðin fyrir nýliðakaupmenn', $locale) }}</h2>
                <p>{{ $website_title }} {{ aiTrans('er notendavænt forrit sem skapar hið fullkomna samræmi milli auðveldrar notkunar og háþróaðrar viðskiptagetu, sem uppfyllir kröfur bæði byrjenda og vana kaupmenn. Þar sem markaðurinn fyrir dulritunargjaldmiðla öðlast alþjóðlega viðurkenningu og viðurkenningu eftir áratug af viðskiptum, tælir hann fjárfesta úr öllum áttum.', $locale) }} {{ $website_title }} {{ aiTrans('samfélagið nær yfir fjölbreyttan hóp fjárfesta, allt frá reyndum kaupmönnum til nýliða sem hafa nýlega hafið dulritunarviðskiptaferð sína.', $locale) }}</p>
                <div class="uk-margin-small-top">
                    <a class="cu-button show-modal" href="#">{{ aiTrans('BYRJA VIÐSKIPTI Í DAG', $locale) }}</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="uk-section">
    <div class="uk-container">
        <h2 class="td uk-text-center uk-margin-medium-bottom">{{ aiTrans('Algengar spurningar', $locale) }}</h2>
        <ul uk-accordion="active: false;">
            <li>
                <a class="uk-accordion-title" href>{{ aiTrans('Hvað er', $locale) }} {{ $website_title }} {{ aiTrans('nákvæmlega?', $locale) }}</a>
                <div class="uk-accordion-content">
                    <p>{{ $website_title }} {{ aiTrans('er nýstárlegur hugbúnaður fyrir viðskipti með cryptocurrency sem er knúinn áfram af háþróaðri Ai tækni. Það nýtir söguleg og rauntíma markaðsgögn og notar háþróuð stærðfræðileg reiknirit til að bera kennsl á ábatasöm markaðstækifæri. Með því að greina þessi gögn myndar', $locale) }} {{ $website_title }} {{ aiTrans('viðskiptamerki sem þjóna sem verðmætar viðvaranir fyrir bestu viðskiptamöguleika, með því að fylgja fyrirfram skilgreindum breytum. Með fjölhæfri virkni sinni býður', $locale) }} {{ $website_title }} {{ aiTrans('bæði upp á fullkomlega sjálfvirkan hátt, fjarlægir tilfinningalega viðskiptaþætti og treystir eingöngu á stærðfræðilega reiknirit til að stinga upp á ákjósanlegum viðskiptamöguleikum, sem og handvirka stillingu fyrir praktískari nálgun.', $locale) }}</p>
                    <p>{{ $website_title }} {{ aiTrans('er með notendavænt viðmót og kemur til móts við þarfir bæði nýliða og reyndra kaupmanna. Það starfar allan sólarhringinn, og þjónar sem áreiðanlegur félagi þinn við að sigla um hið kraftmikla svið dulritunargjaldmiðilsviðskipta.', $locale) }}</p>
                </div>
            </li>
            <li>
                <a class="uk-accordion-title" href>{{ aiTrans('Af hverju ætti ég að nota', $locale) }} {{ $website_title }}?</a>
                <div class="uk-accordion-content">
                    <p>{{ $website_title }} {{ aiTrans('býður upp á óaðfinnanlegan vettvang fyrir viðskipti með Bitcoin og dulritunargjaldmiðla, sem býður upp á margvíslega kosti og kosti. Það er ekki aðeins ókeypis, heldur einnig notendavænt, veitingar fyrir kaupmenn á öllum færnistigum. Með nýjustu tækni sinni, skilar hugbúnaðurinn sjálfvirkum viðskiptaviðvörunum sem fengnar eru úr rauntíma markaðsgreiningu, sem í raun útrýma tilfinningalegum hlutdrægni. Að auki veitir handvirki hátturinn kaupmönnum sveigjanleika í ákvarðanatöku.', $locale) }}</p>
                    <p>{{ aiTrans('Til að auka viðskiptaupplifunina enn frekar er', $locale) }} {{ $website_title }} {{ aiTrans('stutt af teymi faglegra miðlara og alhliða verkfæra, sem tryggir hámarksstuðning fyrir kaupmenn. Innlán og hagnað er hægt að afturkalla áreynslulaust og hagræða öllu ferlinu. Það er mikilvægt að hafa í huga að viðskipti fela í sér innbyggða áhættu og ávöxtun er ekki tryggð.', $locale) }}</p>
                </div>
            </li>
            <li>
                <a class="uk-accordion-title" href>{{ aiTrans('Hvað er verðið á', $locale) }} {{ $website_title }}?</a>
                <div class="uk-accordion-content">
                    <p>{{ $website_title }} {{ aiTrans('kemur með verðmiðanum 0. Vettvangurinn okkar starfar á skráningargjaldslausu líkani, sem gerir notendum kleift að nýta alla viðskiptaeiginleika og hugbúnaðarvirkni án nokkurra gjalda. Vertu viss um að það er enginn falinn kostnaður eða aukagjöld. Við búum til tekjur okkar með samstarfi við miðlara með lausafjárveitum og viðskiptavaka, sem auðvelda framkvæmd viðskipta þinna.', $locale) }}</p>
                </div>
            </li>
            <li>
                <a class="uk-accordion-title" href>{{ aiTrans('Hvernig er verið að staðfesta reikninginn minn?', $locale) }}</a>
                <div class="uk-accordion-content">
                    <p>{{ aiTrans('Að skrá sig og gerast meðlimur í', $locale) }} {{ $website_title }} {{ aiTrans(', þar á meðal endurbætt 2.0 útgáfu þess, er vandræðalaust ferli. Til að skrá þig skaltu einfaldlega fylla út einfalda skráningareyðublaðið með því að gefa upp nauðsynlegar upplýsingar eins og fornafn þitt, eftirnafn, netfang og gilt símanúmer. Það er mikilvægt að tryggja nákvæmni upplýsinganna sem veittar eru til að flýta fyrir sannprófunarferlinu sem teymi okkar framkvæmir. Þessi sannprófun gerir okkur kleift að tengja þig óaðfinnanlega við einn af traustum viðskiptavakaveitendum okkar, sem ber ábyrgð á að framkvæma viðskipti þín.', $locale) }}</p>
                    <p>{{ aiTrans('Þegar reikningurinn þinn hefur verið skráður, munum við tafarlaust deila reikningsupplýsingum þínum með viðskiptavökum tilnefnds lausafjárveitu til að staðfesta þær. Til að hefja viðskipti þarf lágmarksinnborgun upp á €250 hjá miðlara viðskiptavaka. Vertu viss um, þessi innborgun þjónar sem fyrsta skrefið þitt í átt að því að kanna spennandi heim dulritunargjaldmiðilsviðskipta með', $locale) }} {{ $website_title }}.</p>
                </div>
            </li>
            <li>
                <a class="uk-accordion-title" href>{{ aiTrans('Hversu mikinn tíma þarf ég að leggja í þetta?', $locale) }}</a>
                <div class="uk-accordion-content">
                    <p>{{ aiTrans('Samkvæmt söfnuðum gögnum okkar, tileinka', $locale) }} {{ $website_title }} {{ aiTrans('meðlimir venjulega um 30 mínútur á dag til hugbúnaðarins okkar. Háþróaður vettvangur okkar sér um alla gagnaöflun og greiningu fyrir þína hönd, sem dregur verulega úr tíma og fyrirhöfn sem þarf frá enda þínum. Með því að nýta sjálfvirka kerfið okkar geturðu fínstillt viðskiptaupplifun þína á meðan þú lágmarkar þann tíma sem þarf á hverjum degi.', $locale) }}</p>
                </div>
            </li>
        </ul>
    </div>
</section>

<section class="uk-section uk-section-dark f17">
    <div class="uk-container">
        <h2 class="tg">{{ aiTrans('Lokaorð', $locale) }}</h2>
        <p>{{ $website_title }} {{ aiTrans('stendur sem traustur og virtur hugbúnaðarvettvangur dulritunargjaldmiðla, þekktur fyrir einstakt notendaorð. Reglulega finna einstaklingar með takmarkaða eða enga fyrri reynslu af viðskiptum með dulritunargjaldmiðla gríðarlegt gildi í appþjónustunni okkar. Til að tryggja skilvirk viðskipti með allar útgáfur okkar, þar á meðal nýjunga', $locale) }} {{ $website_title }} {{ aiTrans(', er nauðsynlegt að kynna þér rétta notkun á víðtæku úrvali eiginleika okkar. Farðu á vefsíðu okkar til að fá aðgang að miklum verðmætum upplýsingum og vertu viss um að skoða yfirgripsmikla algengar spurningar okkar til að finna skjót svör við fyrirspurnum þínum. Þó að viðskipti með', $locale) }} {{ $website_title }} {{ aiTrans('og ýmis önnur dulmálsmynt feli í sér ákveðna áhættu, með réttri framkvæmd er hægt að draga úr þessari áhættu á áhrifaríkan hátt.', $locale) }}</p>
    </div>
</section>

<section class="uk-section f17">
    <div class="uk-container">
        <h2 class="td">{{ $website_title }} {{ aiTrans('hápunktur', $locale) }}</h2>
        <figure class="wp-block-table">
            <table>
                <tbody>
                    <tr>
                        <td>🤖 {{ aiTrans('Viðskiptavettvangur', $locale) }}</td>
                        <td>Crypto</td>
                    </tr>
                    <tr>
                        <td>💰 {{ aiTrans('Kostnaður á palli', $locale) }}</td>
                        <td>{{ aiTrans('Enginn kostnaður', $locale) }}</td>
                    </tr>
                    <tr>
                        <td>💰 {{ aiTrans('Úttektargjald', $locale) }}</td>
                        <td>{{ aiTrans('Ókeypis', $locale) }}</td>
                    </tr>
                    <tr>
                        <td>📊 {{ aiTrans('Gerð palls', $locale) }}</td>
                        <td>{{ aiTrans('Vefbundinn, sérkenndur vettvangur, Android frá Google og iOS frá Apple', $locale) }}</td>
                    </tr>
                    <tr>
                        <td>💳 {{ aiTrans('Innborgunarvalkostur', $locale) }}</td>
                        <td>PayPal, Skrill, Neteller, UnionPay, Webmoney, Yandex, Visa, Mastercard, AMEX, Diners Club</td>
                    </tr>
                    <tr>
                        <td>🌎 {{ aiTrans('Lönd', $locale) }}</td>
                        <td>{{ aiTrans('Allir – Nema Bandaríkin', $locale) }}</td>
                    </tr>
                </tbody>
            </table>
        </figure>

        <div class="uk-margin-large-top uk-flex-bottom" uk-grid>
            <div class="uk-width-expand@s">
                <h2 class="td">{{ $website_title }} {{ aiTrans('Yfirlit', $locale) }}</h2>
                <p>{{ $website_title }}</p>
                <p>{{ aiTrans('Í ört vaxandi heimi dulritunargjaldmiðlaviðskipta koma pallar eins og', $locale) }} {{ $website_title }} {{ aiTrans('fram sem mikilvægir tengiliðir milli kaupmanna og miðlara. Eins og með hvaða vettvang sem er, getur skilningur á styrkleikum hans og hugsanlegum umbótum veitt mögulegum notendum skýrleika. Hér að neðan höfum við safnað saman mismunandi kostum og takmörkunum', $locale) }} {{ $website_title }} {{ aiTrans(', sem tryggir að þú hafir alhliða yfirsýn áður en þú leggur af stað í viðskiptaferðina þína.', $locale) }}</p>
            </div>
            <div class="uk-width-auto@s">
                <img src="{{ asset('frontend/assets/is/dist') }}/images/Bit-Evex-360-Social-Share-Image-300x158.jpg" alt="">
            </div>
        </div>

        <p>
            <strong>{{ aiTrans('Verð:', $locale) }} </strong>
            250
        </p>

        <p>
            <strong>{{ aiTrans('Verð Gjaldmiðill:', $locale) }} </strong>
            USD
        </p>

        <p>
            <strong>{{ aiTrans('Stýrikerfi:', $locale) }} </strong>
            Windows 11, Windows 10, Windows 7, Windows 8, OSX, macOS, iOS, Android 7.1.2, Android 8.1, Android 9.0, Android 10.0, Android 11.0, Android 12.0, Android 13.0
        </p>

        <p>
            <strong>{{ aiTrans('Umsóknarflokkur:', $locale) }} </strong>
            FinanceApplication
        </p>

        <div class="rank-math-total-wrapper">
            <strong>{{ aiTrans('Einkunn ritstjóra', $locale) }}</strong><br>
            <span class="rank-math-total">4.96</span>
            <div class="rank-math-review-star">
                <div class="rank-math-review-result-wrapper">
                    <img src="{{ asset('frontend/assets/is/dist') }}/images/stars.jpg" alt="">
                </div>
            </div>
        </div>

        <div class="rank-math-review-notes rank-math-review-pros uk-margin-medium-top">
            <h4>{{ aiTrans('Kostir', $locale) }}</h4>
            <ul>
                <li>{{ aiTrans('Bridges the Gap:', $locale) }} {{ $website_title }} {{ aiTrans('tengir dulritunarkaupmenn við virta miðlara, sem veitir aðgang að fjölmörgum fjármálagerningum.', $locale) }}</li>
                <li>{{ aiTrans('Kostnaðarlaus þjónusta:', $locale) }} {{ aiTrans('Vettvangurinn rukkar ekki notendur, heldur fær bætur frá miðlarum samstarfsaðila fyrir árangursríkar tilvísanir.', $locale) }}</li>
                <li>{{ aiTrans('Öryggi gegn svikum:', $locale) }} {{ $website_title }} {{ aiTrans('forgangsraðar því að tengja kaupmenn við áreiðanlega miðlara með sannaða afrekaskrá og verja þá fyrir hugsanlegri sviksamlegri starfsemi.', $locale) }}</li>
                <li>{{ aiTrans('Eftirlitsskyldir miðlarar:', $locale) }} {{ aiTrans('Allir tengdir miðlarar fylgja stöðlum iðnaðarins og hafa eftirlit með því að veita fjármálaþjónustu á sínum tilteknu svæðum.', $locale) }}</li>
                <li>{{ aiTrans('Háþróaður viðskiptahugbúnaður:', $locale) }} {{ aiTrans('Með samstarfi fá notendur aðgang að þekktum viðskiptakerfum eins og MetaTrader 4 og 5.', $locale) }}</li>
                <li>{{ aiTrans('Fjölbreytt viðskiptatækifæri:', $locale) }} {{ aiTrans('Fyrir utan dulritunargjaldmiðil hafa kaupmenn tækifæri til að eiga viðskipti með hlutabréf, framtíð, gjaldeyri og aðrar eignir.', $locale) }}</li>
                <li>{{ aiTrans('Einföld skráning:', $locale) }} {{ aiTrans('Skráningarferlið er hratt, notendavænt og kostnaðarlaust.', $locale) }}</li>
                <li>{{ aiTrans('Persónulegur stuðningur:', $locale) }} {{ aiTrans('Viðskiptavinir fá ókeypis persónulegan reikningsstjóra í upphafi og það er hollur 24/7 þjónustuver.', $locale) }}</li>
            </ul>
        </div>

        <div class="rank-math-review-notes rank-math-review-cons">
            <h4>{{ aiTrans('Gallar', $locale) }}</h4>
            <ul>
                <li>{{ aiTrans('Ekki miðlari:', $locale) }} {{ $website_title }} {{ aiTrans('er eingöngu markaðstól sem tengir kaupmenn við þjónustu þriðja aðila, án þess að bjóða sjálft viðskiptahugbúnað.', $locale) }}</li>
                <li>{{ aiTrans('Svæðistakmarkanir:', $locale) }} {{ aiTrans('Þjónusta er ekki í boði á ákveðnum svæðum, eins og í Bretlandi.', $locale) }}</li>
                <li>{{ aiTrans('Ósjálfstæði þriðja aðila:', $locale) }} {{ aiTrans('Gæði viðskiptaupplifunarinnar eru háð miðlaranum sem eru í samstarfi, ekki beint á', $locale) }} {{ $website_title }}.</li>
                <li>{{ aiTrans('Hugsanleg áhætta:', $locale) }} {{ aiTrans('Eins og á við um alla viðskiptavettvang, þá er áhætta fyrir fjármagni og niðurstöður geta verið óvissar.', $locale) }}</li>
                <li>{{ aiTrans('Upphafleg innborgun:', $locale) }} {{ aiTrans('Þó að vettvangurinn sjálfur sé ókeypis, þarf að hefja viðskipti að lágmarki $250 innborgun í gegnum tengda miðlara.', $locale) }}</li>
            </ul>
        </div>
    </div>
</section>
@endsection
