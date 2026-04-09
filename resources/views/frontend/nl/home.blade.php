@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title ™ | Officiële website [2025]" }}</title>
    <meta name="description" content="{{ "Het $website_title platform is een uitgebreid systeem voor beleggers die zichzelf willen informeren en cryptocurrency activa en handel willen begrijpen." }}" />
    
@endpush

@section('content')

<section class="uk-section uk-section-large hero-section">
    <div class="uk-container hero-container">
        <div class="hero-inner">
            <div class="uk-flex-middle uk-grid-large" uk-grid>

                <div class="uk-width-expand@s uk-text-center uk-text-left@s">
                    <h1 class="uagb-heading-text">{{$website_title}}</h1>
                    <div class="desc">
                        <p class="change-by-command">{{ "$website_title Door vandaag crypto-investeringen te begrijpen, garanderen we succes voor morgen." }}</p>
                    </div>
                </div>

                <div class="uk-width-auto@s">
                    <div class="hero-form">
                        @include('frontend.nl.components.form')
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<section class="uk-section uk-section-large">
    <div class="uk-container">
        <div class="uw-weg">
            <h2>
                {{ aiTrans(
                    '[website_title]: Uw weg naar de wereld van beleggen.',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                </h2>
            <p>
                {{ aiTrans(
                    'Het [website_title] platform is uw gids naar de wereld van onderwijs voor het investeren in cryptocurrency activa en handel. Je kunt je inkomen verhogen en het beschikbare kapitaal winstgevend investeren met behulp van de geleverde kennis en unieke diensten. Hierdoor kun je een training kiezen van experts van verschillende bedrijven.',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                </p>
            <p>
                {{ aiTrans(
                    'Het is moeilijk en riskant om transacties en operaties op het gebied van beleggingen alleen uit te voeren. Er is altijd een kans dat je bepaalde analyses niet ziet of dat je manipulatieve voorspellingen gebruikt. Daarom biedt het [website_title] platform volledige toegang tot geverifieerde nuttige informatie. Je zult in staat zijn om de nodige kennis op te doen en de tools te gebruiken om snel en efficiënt geld te verdienen op het [website_title] platform. [website_title] is ook je kans om je eerste beleggingsportefeuille op te bouwen uit cryptocurrency en andere soorten activa. Je voorspellingen en verwachtingen zijn gebaseerd op de informatie die de gepresenteerde trainingsbedrijven verzamelen. Met enorme datasets kun je snel de juiste beslissingen nemen. Een uniek selectiesysteem zorgt ervoor dat alleen professionele bedrijven met uitgebreide ervaring in training beschikbaar zijn op het [website_title] platform.',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                </p>
            <p>
                {{ aiTrans(
                    'Het [website_title] platform is jouw sleutel tot de enorme wereld van investeringen en passief inkomen. Je kapitaal zal groeien dankzij gunstige, lucratieve aanbiedingen van de beste bedrijven. Kies nu de juiste training en begin in de wereld van verdienen, veiligheid en het verbeteren van je vaardigheden op het [website_title] platform.',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                </p>
        </div>
    </div>
</section>


<section>
    <div class="uk-container">

        <div class="uk-text-center uk-margin-medium-bottom">
            <h2>
                {{ aiTrans(
                    'Wat is [website_title]?',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                </h2>
            <p>
                {{ aiTrans(
                    'Het [website_title] platform is een uitgebreid systeem voor beleggers die zichzelf willen informeren en cryptocurrency activa en handel willen begrijpen.',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                </p>
        </div>

        <div class="uk-child-width-1-3@s uk-grid-medium uk-grid-match" uk-grid>

            <div>
                <div class="wat-box">
                    <img src="{{ asset('frontend/assets/nl/dist') }}/images/broker-icon1.svg" alt="">
                    <p>{{aiTrans('Uitbreiding van kennis. Je kunt informatie over grote gegevenssets kwalitatief analyseren en op de juiste manier met deals werken.')}}</p>
                    <p>
                        {{ aiTrans(
                            'Als je dit doet, verhoog je het succespercentage en kun je meer profiteren van elk van je activa op het [website_title] platform.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>

            <div>
                <div class="wat-box">
                    <img src="{{ asset('frontend/assets/nl/dist') }}/images/broker-icon2.svg" alt="">
                    <p>{{aiTrans('Beheer van trainingen. Werk alleen met het beste trainingsaanbod en sluit alles af wat je niet leuk vindt.')}}</p>
                    <p>
                        {{ aiTrans(
                            'Specialisten hebben alleen bewezen bedrijven verzameld die weten hoe ze moeten trainen op het [website_title] platform.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>

            <div>
                <div class="wat-box">
                    <img src="{{ asset('frontend/assets/nl/dist') }}/images/broker-icon3.svg" alt="">
                    <p>{{aiTrans('Handelsvaardigheden. De kennis die je opdoet zal je helpen je winsten te verhogen en het handelsproces te automatiseren.')}}</p>
                    <p>{{aiTrans('Je kunt onmiddellijk de voordelen in deals zien en deals die verlies zullen veroorzaken afwijzen.')}}</p>
                </div>
            </div>

        </div>

        <div class="uk-text-center uk-margin-medium-top">
            <a class="gb-button gb-button-032089f3 gb-button-text button-link" href="#">{{aiTrans('REGISTER')}}</a>
        </div>

    </div>
</section>

<section class="uk-section uk-section-large">
    <div class="uk-container">
        <div class="uk-grid-large" uk-grid>
            <div class="uk-width-expand@s">
                <h2>
                    {{ aiTrans(
                        'Wat doet [website_title]?',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </h2>
                <p>
                    {{ aiTrans(
                        'Eerst en vooral zal het [website_title] platform je helpen je risico’s te verminderen en de winstgevendheid van elke transactie te verhogen door te leren. Met moderne technologieën en geautomatiseerde bestudering van big data over projecten kun je de tijd om te beslissen verkorten en dus de best mogelijke resultaten behalen. Dankzij dit, zul je in staat zijn om real-time cryptocurrency activa en handel te leren, die de belangrijkste gebieden van inkomstengeneratie zullen worden op het [website_title] platform.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
                <p>
                    {{ aiTrans(
                        'In feite is [website_title] een gewild en uniek hulpmiddel om tutorials te vinden onder beleggers. Je zult verschillende variaties van strategieën kunnen uitproberen en met minimale inspanning de beste resultaten behalen. Iedereen kan zich zelfstandig registreren in slechts een paar minuten en aan de slag gaan met het [website_title] platform en hun investeringen. Mis de kans niet om een betrouwbare mentor in cryptomunten te vinden!',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
                <div class="uk-margin-medium-top">
                    <a class="gb-button gb-button-032089f3 gb-button-text button-link" href="#">{{aiTrans('REGISTER')}}</a>
                </div>
            </div>

            <div class="uk-width-auto@s order-1">
                <img class="br20" src="{{ asset('frontend/assets/nl/dist') }}/images/broker-1.png" alt="">
            </div>

        </div>
    </div>
</section>

<section class="uk-section">
    <div class="uk-container">
        <div class="uk-grid-large" uk-grid>

            <div class="uk-width-auto@s order-1">
                <img class="br20" src="{{ asset('frontend/assets/nl/dist') }}/images/broker-2.png" alt="">
            </div>

            <div class="uk-width-expand@s">

                <h2>
                    {{ aiTrans(
                        'Voordelen van [website_title]',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </h2>

                <ul uk-accordion="multiple: true; active: false">

                    <li>
                        <a class="uk-accordion-title" href><span>{{aiTrans('ONMIDDELLIJKE ANALYSE')}}</span><svg class="ugb-custom-icon" width="32" height="32" viewBox="0 0 17 11" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M7.74407 10.1271C8.14284 10.5876 8.85716 10.5876 9.25593 10.1271L16.1603 2.15465C16.7212 1.50701 16.2611 0.5 15.4044 0.5H1.59563C0.738882 0.5 0.27883 1.50701 0.839705 2.15465L7.74407 10.1271Z" fill="#edd2cb"></path>
                            </svg></a>
                        <div class="uk-accordion-content">
                            <p>
                                {{ aiTrans(
                                    'Het [website_title] platform werkt met een groot aantal bronnen en houdt rekening met zowel historische als actuele gegevens. Hierdoor heb je toegang tot een complete database over elk bedrijfsmiddel en kun je de juiste beslissingen nemen. Grote gegevenssets worden automatisch verwerkt, waaruit je een korte en begrijpelijke samenvatting kunt zien. Zo voorkom je fouten en kun je elke dollar op je saldo optimaal benutten. Door training kun je winstgevender werken.',
                                    $locale,
                                    ['website_title' => $website_title],
                                ) }}
                                </p>
                        </div>
                    </li>

                    <li>
                        <a class="uk-accordion-title" href><span>{{aiTrans('VOLLEDIGE VEILIGHEID')}}</span><svg class="ugb-custom-icon" width="32" height="32" viewBox="0 0 17 11" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M7.74407 10.1271C8.14284 10.5876 8.85716 10.5876 9.25593 10.1271L16.1603 2.15465C16.7212 1.50701 16.2611 0.5 15.4044 0.5H1.59563C0.738882 0.5 0.27883 1.50701 0.839705 2.15465L7.74407 10.1271Z" fill="#edd2cb"></path>
                            </svg></a>
                        <div class="uk-accordion-content">
                            <p>
                                {{ aiTrans(
                                    'Na registratie kunnen gebruikers zich concentreren op het werken met assets en zich geen zorgen maken over hun profiel of persoonlijke gegevens. Alle gegevens worden opgeslagen op beveiligde servers en worden niet doorgegeven aan derden. Dankzij dit wordt [website_title] platform vertrouwd door zowel grote als beginnende beleggers die hun inkomen willen verhogen en hun resultaten willen maximaliseren. Onze gekwalificeerde specialisten staan klaar om je te helpen met al je vragen in de technische ondersteuning op het [website_title] platform.',
                                    $locale,
                                    ['website_title' => $website_title],
                                ) }}
                                </p>
                        </div>
                    </li>

                    <li>
                        <a class="uk-accordion-title" href><span>{{aiTrans('BEHEER VAN ACTIVA IN CRYPTOCURRENCY')}}</span><svg class="ugb-custom-icon" width="32" height="32" viewBox="0 0 17 11" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M7.74407 10.1271C8.14284 10.5876 8.85716 10.5876 9.25593 10.1271L16.1603 2.15465C16.7212 1.50701 16.2611 0.5 15.4044 0.5H1.59563C0.738882 0.5 0.27883 1.50701 0.839705 2.15465L7.74407 10.1271Z" fill="#edd2cb"></path>
                            </svg></a>
                        <div class="uk-accordion-content">
                            <p>
                                {{ aiTrans(
                                    'Dankzij [website_title] kun je al je investeringen controleren en het succes van de realisatie van activa op tijd volgen. Dankzij dit hoef je niet langer veel portemonnees en accounts te hebben. Concentreer je gewoon op het leren en beheren van je activa op elk moment van de dag of nacht. Je krijgt ook toegang tot live statistieken over al je beleggingen om de groei van je beleggingsportefeuille live te zien. Dit zal je helpen om de juiste richting te begrijpen.',
                                    $locale,
                                    ['website_title' => $website_title],
                                ) }}
                                </p>
                        </div>
                    </li>

                    <li>
                        <a class="uk-accordion-title" href><span>{{aiTrans('RISICOSPREIDING IN DE HANDEL')}}</span><svg class="ugb-custom-icon" width="32" height="32" viewBox="0 0 17 11" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M7.74407 10.1271C8.14284 10.5876 8.85716 10.5876 9.25593 10.1271L16.1603 2.15465C16.7212 1.50701 16.2611 0.5 15.4044 0.5H1.59563C0.738882 0.5 0.27883 1.50701 0.839705 2.15465L7.74407 10.1271Z" fill="#edd2cb"></path>
                            </svg></a>
                        <div class="uk-accordion-content">
                            <p>
                                {{ aiTrans(
                                    'Met de juiste tools en analyses kun je risico’s beperken en je trades diversifiëren. Het is onmogelijk om dit alleen te doen. Hierdoor kun je zo min mogelijk geld verliezen en grote bedragen verdienen met succesvolle transacties. Het belangrijkste onderdeel van de functionaliteit is het in realtime bijhouden van alle wijzigingen in deals en orders. De toolkit wordt ook aangevuld met een grote database, dankzij welke je elk onderdeel effectiever kunt gebruiken en je vaardigheden kunt verbeteren op het [website_title] platform.',
                                    $locale,
                                    ['website_title' => $website_title],
                                ) }}
                                </p>
                        </div>
                    </li>

                </ul>

            </div>

        </div>
    </div>
</section>

<section class="step-top uk-section uk-section-dark">
    <div class="uk-container uk-container-small">

        <div class="uk-margin-xlarge-top uk-margin-xlarge-bottom">
            <h2 class="uk-text-center uk-margin-medium-bottom">
                {{ aiTrans(
                    'Hoe werkt [website_title]?',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                </h2>
            <p class="uk-text-center f500">
                {{ aiTrans(
                    'Je kunt snel een persoonlijke account aanmaken en aan de slag gaan met alle [website_title] platformtools. Het grote voordeel van [website_title] is de noodzaak van minimale betrokkenheid bij alle processen, zodat je alles kunt begrijpen en dan pas kunt beginnen met investeren. Volg de instructies en je krijgt je account, waarmee je je activa kunt beheren zonder beperkingen en uitzonderlijk winstgevende transacties kunt kiezen op het [website_title] platform. Hier is een beetje hulp voor iedereen die nu wil beginnen met winstgevend beleggen:',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                </p>
        </div>
    </div>
</section>

<div class="step-inner">
    <div class="uk-container uk-container-small">

        <div class="step-box">
            <div class="uk-grid-small" uk-grid>
                <div class="uk-width-1-5@s">
                    <strong class="step-label">{{aiTrans('STAP 1')}}</strong>
                </div>
                <div class="uk-width-expand@s">
                    <strong class="step-heading">{{aiTrans('Registreer')}}</strong>
                    <p>{{aiTrans('Eerst moet je het registratieformulier op de website openen en invullen. Geef uw contactgegevens, waaronder uw naam of bedrijfsnaam, telefoonnummer en e-mailadres. Je moet ook de algemene voorwaarden lezen om het werk met de service beter te begrijpen.')}}</p>
                </div>
            </div>
        </div>

        <div class="step-box uk-margin-medium-top">
            <div class="uk-grid-small" uk-grid>
                <div class="uk-width-1-5@s">
                    <strong class="step-label">{{aiTrans('STAP 2')}}</strong>
                </div>
                <div class="uk-width-expand@s">
                    <strong class="step-heading">{{aiTrans('Bevestig')}}</strong>
                    <p>
                        {{ aiTrans(
                            'Daarna kunt u via e-mail bevestigen dat u wilt beginnen met beleggen en uw account autoriseren. Ga verder om je account aan te maken en de beste beleggingstraining te vinden. Het belangrijkste om op te letten zijn de algemene voorwaarden van het [website_title] platform.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
        </div>

        <div class="step-box uk-margin-medium-top">
            <div class="uk-grid-small" uk-grid>
                <div class="uk-width-1-5@s">
                    <strong class="step-label">{{aiTrans('STAP 3')}}</strong>
                </div>
                <div class="uk-width-expand@s">
                    <strong class="step-heading">{{aiTrans('Verken')}}</strong>
                    <p>{{aiTrans('Je kunt alle beschikbare activa kopen en beheren. We raden ook aan om naar de database te gaan voor nog meer nuttige informatie. Je hebt toegang tot een sectie met de meest betrouwbare trainingsorganisaties die je gegarandeerd een positief resultaat geven.')}}
                    </p>
                </div>
            </div>
        </div>

        <div class="uk-text-center uk-margin-medium-top">
            <a class="gb-button gb-button-032089f3 gb-button-text button-link" href="#">{{aiTrans('GRATIS REGISTREREN')}}</a>
        </div>

    </div>
</div>

<section class="uk-section uk-margin-medium-top">
    <div class="uk-container">
        <div class="uk-grid-large" uk-grid>

            <div class="uk-width-expand@s">
                <h2>{{aiTrans('Waarom is leren over beleggen belangrijk?')}}</h2>
                <p>{{aiTrans('Ten eerste is kennis over winstgevend beleggen uw kans om lid te worden van een winstgevende club beleggers en uw geld te laten werken. Je kunt nuttige informatie krijgen van experts op dit gebied en deze winstgevend gebruiken om je kapitaal te verhogen. Door deze vorm van samenwerking kun je leren hoe je je vermogen kunt beheren en hoe je op een uiterst winstgevende en effectieve manier met handel kunt werken.')}}</p>
                <p>
                    {{ aiTrans(
                        'Dergelijke investeringen in cryptocurrency-activa zijn ook belangrijk vanwege de snelle groei van de hele industrie. Dankzij het [website_title] platform kun je de beste deals krijgen en ze gebruiken voor verrijking. Het systeem stelt je in staat om moderne technologie te gebruiken en te werken met unieke analytische gegevens die moeilijk op een andere manier te verkrijgen zijn. Daarom raden we je aan om je te registreren op het [website_title] platform en je activa en kennis te gebruiken om je kapitaal te verhogen. Met een paar juiste beslissingen kun je aanzienlijke vooruitgang boeken op dit gebied. Je kunt niet achterblijven wanneer iedereen vooruit gaat en begint met het bouwen van hun financieel onafhankelijke toekomst op het [website_title] platform.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
                <p>{{aiTrans('Dit is een uitstekende kans om gegarandeerde uitbetalingen te krijgen in een relatief passieve modus en een kans om je activaportefeuille succesvol te laten groeien.')}}</p>
            </div>

            <div class="uk-width-auto@s order-1">
                <img class="br20" src="{{ asset('frontend/assets/nl/dist') }}/images/broker-3.png" alt="">
            </div>

        </div>
    </div>
</section>


<section class="uk-section">
    <div class="uk-container">
        <div class="uk-child-width-1-2@s uk-grid-match uk-grid-medium" uk-grid>

            <div>
                <div class="col2-box">
                    <h2>{{aiTrans('Investeringen: Welke soorten zijn er?')}}</h2>

                    <h3>{{aiTrans('Cryptocurrencies')}}</h3>
                    <p>{{aiTrans('Elke cryptobelegger moet alle bijzonderheden van het werken met cryptocurrencies leren. Je moet begrijpen hoe slimme contracten werken en hoe gedecentraliseerde systemen en programma’s werken. Dankzij de vele aanbiedingen op de markt kun je de richting kiezen die je het meest interesseert. Dit is je kans om de werking van DeFi te begrijpen en zelfs je eerste investering in NFT te doen. Je zult begrijpen hoe cryptocurrencies groeien en waarom je het marktsentiment moet volgen.')}}
                    </p>

                    <h3>{{aiTrans('Handel')}}</h3>
                    <p>{{aiTrans('Het is een populaire beleggingsrichting omdat je zo snel leert hoe je winstgevende deals kunt sluiten. Het zelf vergaren van kennis op dit gebied zal je grote kapitaalverliezen opleveren en de noodzaak om met dubieuze instrumenten te werken. Trainingsprogramma’s helpen je om te leren hoe je activa kunt onderscheiden, hulpmiddelen voor het berekenen van de waarde kunt gebruiken en tegenpartijen kunt controleren. Dankzij dit alles kun je snel beslissingen nemen om het maximale te verdienen terwijl je de activa bezit.')}}

                    </p>

                    <h3>{{aiTrans('Diversificatie')}}</h3>
                    <p>{{aiTrans('Dit is een bijzonder belangrijke richting voor alle beleggers die hun kapitaal veilig willen stellen en de risico’s van elke transactie willen beperken. Hierdoor kun je je beleggingsportefeuille in evenwicht brengen zonder onnodige problemen. Je kunt geschikte cryptocurrency-opties kiezen voor investeringen en parallelle activa. Zo kun je zelfs in een crisis in de plus blijven staan. Sommige functies kunnen afnemen, maar andere zullen met je meegroeien.')}}
                    </p>

                </div>
            </div>

            <div>
                <div class="col2-box">
                    <h2>{{aiTrans('Beleggingsrisico’s: Zijn die er?')}}</h2>

                    <h3>{{aiTrans('Inflatie')}}</h3>
                    <p>{{aiTrans('Als je je bezittingen thuis of op de bank bewaart, zul je te maken krijgen met een geleidelijke waardevermindering van je geld. Hierdoor kun je een aanzienlijk deel van je vermogen verliezen en uiteindelijk alleen maar in waarde dalen. Daarom zijn beleggingen het belangrijkste middel om inflatie te bestrijden en winst te maken. Het belangrijkste is om transacties correct uit te voeren en elke aankoopfase van tevoren te overdenken. Met de hulp van [website_title] deskundige kennis, zul je in staat zijn om het te doen zonder onnodige problemen en je kapitaal te beschermen.',$locale,
                            ['website_title' => $website_title])}}</p>

                    <h3>{{aiTrans('Kapitaalverlies')}}</h3>
                    <p>{{aiTrans('De grootste angst van elke belegger is het kiezen van de verkeerde activa, die drastisch waarde zullen verliezen en het kapitaal na verloop van tijd zullen verminderen. Het is dit probleem dat [website_title] platform bestrijdt, dat beginnende beleggers en experts samenbrengt die klaar staan om hun kennis te delen. Dankzij de informatie die je hebt ontvangen en de analyses kun je je fondsen op de juiste manier verdelen en risico’s op tijd spreiden. Hierdoor kun je praktisch garanderen dat je eventuele verliezen beperkt en altijd aan de positieve kant uitkomt.',$locale,
                            ['website_title' => $website_title])}}</p>

                    <h3>{{aiTrans('Fraude')}}</h3>
                    <p>{{aiTrans('Het grootste probleem op de huidige markt is fraude door verschillende bedrijven en diensten. Je kunt dit overal tegenkomen, dus het is aan te raden om [website_title] te kiezen. Dit zal ervoor zorgen dat gegarandeerd betrouwbare vertegenwoordigers van de onderwijsomgeving je opleiden. Hierdoor kun je het bedrijf ook testen op integriteit en de verwachte resultaten krijgen van toekomstige transacties. Overdraagbare kennis is een uiterst waardevol bezit.',$locale,
                            ['website_title' => $website_title])}}</p>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="uk-section uk-section-large">
    <div class="uk-container">
        <div class="uk-grid-large" uk-grid>

            <div class="uk-width-auto@s order-1">
                <img class="br20" src="{{ asset('frontend/assets/nl/dist') }}/images/broker-4.png" alt="">
            </div>

            <div class="uk-width-expand@s">
                <h2>{{aiTrans('Bedrijven die je leren hoe je moet beleggen')}}</h2>
                <p>
                    {{ aiTrans(
                        'Met het [website_title] platform kunt u de risico’s voor beleggers aanzienlijk beperken en de kans op een gegarandeerd inkomen vergroten. Dit alles dankzij de verspreiding van nuttige kennis van experts, die vaak niet beschikbaar is voor beginners omdat het moeilijk is om te zoeken of omdat er geen mentor is.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
                <p>
                    {{ aiTrans(
                        'Dankzij de service kan elke beginner leren hoe hij zijn activa beheert en met cryptocurrency werkt op het [website_title] platform. Het zal je ook helpen om winstgevend te handelen om je kapitaal te verhogen. Gevestigde beleggers die naar het [website_title] platform komen, waarderen vooral deze trainingsvorm voor extra educatie. Het vermogen om te werken met analytics en verschillende tools betaalt zichzelf terug.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
            </div>

        </div>
    </div>
</section>


<section class="col3section uk-section uk-margin-medium-top">
    <div class="uk-container uk-container-small">

        <div class="uk-text-center">
            <h2>{{aiTrans('Soorten leermiddelen')}}</h2>
            <p>{{aiTrans('In de meeste gevallen hebben speciale onderwijsmiddelen hun eigen branche. Hierdoor kan elke belegger de leervoorkeur kiezen die het dichtst bij hem staat en die meer winst uit kennis oplevert.')}}</p>
        </div>

        <div class="col3inner uk-margin-medium-top">
            <div class="uk-grid-large uk-child-width-1-3@s" uk-grid>

                <div>
                    <div class="col3box">
                        <img src="{{ asset('frontend/assets/nl/dist') }}/images/broker-icon4.svg" alt="">
                        <h3>{{aiTrans('Analyse van crypto-activa')}}</h3>
                        <p>{{aiTrans('Door je te richten op het werken met cryptocurrency kun je vele malen meer verdienen in omstandigheden met verhoogde risico’s. De effectiviteit van dergelijke beleggingen hangt rechtstreeks af van je vermogen om informatie in de markt te analyseren en ermee te wer')}}ken.
                        </p>
                    </div>
                </div>

                <div>
                    <div class="col3box">
                        <img src="{{ asset('frontend/assets/nl/dist') }}/images/broker-icon5.svg" alt="">
                        <h3>{{aiTrans('Handel')}}</h3>
                        <p>{{aiTrans('Een speciale mogelijkheid om zelfstandig deel te nemen aan transacties of geautomatiseerde systemen te gebruiken. Je leert hoe je snel activa kunt verhandelen en kunt verdienen aan prijsverschillen. Dergelijke investeringen vereisen maximale concentratie en het vermogen om snel de juiste beslissingen te nemen.')}}</p>
                    </div>
                </div>

                <div>
                    <div class="col3box">
                        <img src="{{ asset('frontend/assets/nl/dist') }}/images/broker-icon6.svg" alt="">
                        <h3>{{aiTrans('Eenvoudige investeringen')}}</h3>
                        <p>{{aiTrans('De meest optimale optie stelt je in staat om de basis te leren en je passie voor een van de trends te vinden. Je kunt leren over de nieuwste trends in de beleggingswereld, hoe je met de markt kunt werken en je kennis blijven uitbreiden.')}}</p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<section class="uk-section uk-section-large">
    <div class="uk-container">
        <div class="uk-grid-large" uk-grid>

            <div class="uk-width-expand@s">
                <h2>{{aiTrans('Conclusie')}}</h2>
                <p>
                    {{ aiTrans(
                        'Het gebied van winstgevend beleggen in cryptocurrency’s verandert actief en wordt elke dag winstgevender en complexer. Daarom moet je je richten op het krijgen van de juiste opleiding en efficiënt werken met je activa. Met de kennis die je krijgt van het [website_title] platform, kun je analytische informatie gebruiken en winstgevende trades maken op alle gebieden van beleggen.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
                <p>
                    {{ aiTrans(
                        'Met [website_title] kun je zo snel mogelijk de juiste richting voor je kiezen en beginnen met je opleiding in cryptocurrency en handel. De bron zal je helpen om de afstand met experts en specialisten op het gebied van beleggen te verkleinen, wat betekent dat je je prestaties kunt verbeteren en eindelijk kunt beginnen met het verdienen van echt inkomen. Door kwalitatieve en nuttige kennis te verwerven, verzeker je jezelf van een financieel onafhankelijke toekomst en het vermogen om je leven zelfstandig te beheren!',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
            </div>

            <div class="uk-width-auto@s order-1">
                <img class="br20" src="{{ asset('frontend/assets/nl/dist') }}/images/broker-5.png" alt="">
            </div>

        </div>
    </div>
</section>

<section class="uk-section">
    <div class="uk-container">

        <h2 class="uk-text-center uk-margin-medium-bottom">{{$website_title}} FAQ</h2>

        <div uk-grid>

            <div class="uk-width-1-2@s">
                <ul uk-accordion="multiple: true; active: false">

                    <li>
                        <a class="uk-accordion-title" href><span>
                            {{ aiTrans(
                                'Wat zijn de voordelen van [website_title]?',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </span><svg class="ugb-custom-icon" width="32" height="32" viewBox="0 0 17 11" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M7.74407 10.1271C8.14284 10.5876 8.85716 10.5876 9.25593 10.1271L16.1603 2.15465C16.7212 1.50701 16.2611 0.5 15.4044 0.5H1.59563C0.738882 0.5 0.27883 1.50701 0.839705 2.15465L7.74407 10.1271Z" fill="#edd2cb"></path>
                            </svg></a>
                        <div class="uk-accordion-content">
                            <p>
                                {{ aiTrans(
                                    'Een belangrijk voordeel is dat je in contact komt met bewezen expertcursussen en gegarandeerde resultaten krijgt aan het einde van je training. Je zult toegang hebben tot alle diensten en platforms die je zullen helpen om je doel te bereiken. Onze experts controleren alle bronnen op het [website_title] platform. Dit zorgt ervoor dat je je geen zorgen hoeft te maken over je bezittingen.',
                                    $locale,
                                    ['website_title' => $website_title],
                                ) }}
                                </p>
                        </div>
                    </li>

                    <li>
                        <a class="uk-accordion-title" href><span>
                            {{ aiTrans(
                                'Hoeveel kost het tariefplan bij [website_title]?',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </span><svg class="ugb-custom-icon" width="32" height="32" viewBox="0 0 17 11" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M7.74407 10.1271C8.14284 10.5876 8.85716 10.5876 9.25593 10.1271L16.1603 2.15465C16.7212 1.50701 16.2611 0.5 15.4044 0.5H1.59563C0.738882 0.5 0.27883 1.50701 0.839705 2.15465L7.74407 10.1271Z" fill="#edd2cb"></path>
                            </svg></a>
                        <div class="uk-accordion-content">
                            <p>{{aiTrans('Officieel werkt het platform zonder betaling voor alle gebruikers die zich registreren en actief cryptocurrency-investeringen gaan bestuderen. Het gebouwde systeem is slechts een link tussen gebruikers en degenen die bereid zijn om beginners te leren hoe ze correct moeten werken met analytics en assets. Hierdoor krijg je een kwaliteitsvolle beleggingsopleiding en de nodige eerste ervaring. Uiteindelijk zal deze kennis zijn vruchten afwerpen en je in staat stellen om zelfstandig te blijven werken.')}}</p>
                        </div>
                    </li>

                    <li>
                        <a class="uk-accordion-title" href><span>Is het veilig om met U te werken?</span><svg class="ugb-custom-icon" width="32" height="32" viewBox="0 0 17 11" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M7.74407 10.1271C8.14284 10.5876 8.85716 10.5876 9.25593 10.1271L16.1603 2.15465C16.7212 1.50701 16.2611 0.5 15.4044 0.5H1.59563C0.738882 0.5 0.27883 1.50701 0.839705 2.15465L7.74407 10.1271Z" fill="#edd2cb"></path>
                            </svg></a>
                        <div class="uk-accordion-content">
                            <p>{{aiTrans('Alle bedrijven die je worden aangeboden voor training ondergaan een testproces in meerdere fasen door onze specialisten. Hierdoor kunnen we eerlijke voorwaarden garanderen in alle organisaties die momenteel in dienst zijn. Daarnaast beschermen we ook de vertrouwelijke informatie van de gebruiker.')}}</p>
                        </div>
                    </li>

                </ul>
            </div>

            <div class="uk-width-1-2@s">
                <ul uk-accordion="multiple: true; active: false">

                    <li>
                        <a class="uk-accordion-title" href><span>
                            {{ aiTrans(
                                'Wat heb ik aan het einde van mijn training met [website_title]?',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </span><svg class="ugb-custom-icon" width="32" height="32" viewBox="0 0 17 11" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M7.74407 10.1271C8.14284 10.5876 8.85716 10.5876 9.25593 10.1271L16.1603 2.15465C16.7212 1.50701 16.2611 0.5 15.4044 0.5H1.59563C0.738882 0.5 0.27883 1.50701 0.839705 2.15465L7.74407 10.1271Z" fill="#edd2cb"></path>
                            </svg></a>
                        <div class="uk-accordion-content">
                            <p>{{aiTrans('Ons platform is geen onderwijsbron, maar hier kun je het juiste leerbedrijf voor jou kiezen. Hierdoor kun je je concentreren op wat je het meest interesseert. Toekomstige handelaren krijgen nuttige informatie over het werken met snelle transacties en beleggers in cryptocurrency kunnen meer leren over vermogensbeheer. Hierdoor zal de uitkomst direct afhangen van de richting die je kiest.')}}</p>
                        </div>
                    </li>

                    <li>
                        <a class="uk-accordion-title" href><span>{{aiTrans('Waarom heb ik een investering nodig?')}}</span><svg class="ugb-custom-icon" width="32" height="32" viewBox="0 0 17 11" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M7.74407 10.1271C8.14284 10.5876 8.85716 10.5876 9.25593 10.1271L16.1603 2.15465C16.7212 1.50701 16.2611 0.5 15.4044 0.5H1.59563C0.738882 0.5 0.27883 1.50701 0.839705 2.15465L7.74407 10.1271Z" fill="#edd2cb"></path>
                            </svg></a>
                        <div class="uk-accordion-content">
                            <p>{{aiTrans('Ten eerste heb je investeringen nodig om inflatie tegen te gaan en je kapitaal op te bouwen. Dergelijke investeringen zijn een uitstekende kans om je geld te beschermen tegen waardevermindering en uiteindelijk te leven van passief inkomen. Hierdoor groeit de populariteit van cryptocurrency-beleggingen elk jaar en rechtvaardigen ze zichzelf met hoge rendementspercentages.')}}</p>
                        </div>
                    </li>

                    <li>
                        <a class="uk-accordion-title" href><span>{{aiTrans('Wat zijn de risico’s van beleggen?')}}</span><svg class="ugb-custom-icon" width="32" height="32" viewBox="0 0 17 11" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M7.74407 10.1271C8.14284 10.5876 8.85716 10.5876 9.25593 10.1271L16.1603 2.15465C16.7212 1.50701 16.2611 0.5 15.4044 0.5H1.59563C0.738882 0.5 0.27883 1.50701 0.839705 2.15465L7.74407 10.1271Z" fill="#edd2cb"></path>
                            </svg></a>
                        <div class="uk-accordion-content">
                            <p>{{aiTrans('Elke investering gaat gepaard met verschillende risico’s van de aangekochte activa of verrichte transacties. Op elk moment zal de markt reageren op economisch nieuws, volatiliteit, verschillende onderzoeken en feiten over de activa. Daarom moet je kennis opdoen op dit gebied en professioneel aan de slag gaan met cryptocurrency activa. Hierdoor kun je je risico’s beheren en inkomsten verdienen in plaats van verliezen.')}}</p>
                        </div>
                    </li>

                </ul>
            </div>

        </div>

        <div class="uk-text-center uk-margin-medium-top">
            <a class="gb-button gb-button-032089f3 gb-button-text button-link" href="#">{{aiTrans('REGISTER')}}</a>
        </div>

    </div>
</section>
@endsection
