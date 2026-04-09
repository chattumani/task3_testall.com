@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title - Website Gebruik en Beleid Pagina" }}</title>
    <meta name="description" content="{{ "$website_title Bekijk onze gebruiksovereenkomst: Uitleg over uw rechten, verantwoordelijkheden en veilig gebruik van onze diensten." }}" />
    
@endpush
@section('content')
    <section class="uk-section">
        <div class="uk-container uk-margin-xlarge-bottom">
            <div class="gb-container gb-container-21e3081f alignwide">

                <h1 class="uk-text-center">{{ aiTrans('Gebruiksvoorwaarden') }}</h1>

                <div>
                    <h2 class="wp-block-heading" id="h-1-general">1. {{ aiTrans('Algemeen') }}</h2>
                    <p>1.1. {{ aiTrans('Welkom bij') }} {{ $website_title }} (de “Website”).</p>
                    <p>{{ aiTrans('Onze mail') }} info@ {{ $website_title }}</p>
                    <p>{{ aiTrans('1.2. De Website bevat informatie over platforms van derden (de “Derden Platforms”) voor handel (de “Diensten”).', $locale) }}
                    </p>
                    <p>{{ aiTrans('1.3. Deze gebruiksvoorwaarden (de “Voorwaarden”) regelen uw (“U”, “Uw” of “Gebruiker”) gebruik van de Website of de Diensten. U dient deze Voorwaarden zorgvuldig in hun geheel te lezen voordat U gebruik maakt van de Diensten. Houd er rekening mee dat deze Voorwaarden een juridisch bindende overeenkomst vormen tussen U en de exploitant van de Website, en dat als U het niet eens bent met enige bepaling van deze Voorwaarden, U onmiddellijk moet stoppen met het gebruik van de Website. Door de Website te gebruiken, gaat U akkoord met de Voorwaarden, zoals van tijd tot tijd gewijzigd.', $locale) }}
                    </p>
                    <p>{{ aiTrans('Deze Voorwaarden omvatten ons Privacybeleid en door akkoord te gaan met deze Voorwaarden bevestigt U dat U ook ons privacybeleid accepteert en ermee instemt (U kunt ons Privacybeleid bekijken door hier te klikken).', $locale) }}
                    </p>
                    <h2 class="wp-block-heading" id="h-2-eligibility">{{ aiTrans('2. Geschiktheid', $locale) }}</h2>
                    <p>{{ aiTrans('2.1. U heeft alleen recht om de Website te gebruiken als U voldoet aan al het volgende:', $locale) }}
                    </p>
                    <p>{{ aiTrans('2.1.1. U bent minimaal 18 jaar oud;', $locale) }}</p>
                    <p>{{ aiTrans('2.1.2. U heeft het recht, de bevoegdheid en de capaciteit om deze Voorwaarden aan te gaan en zich aan alle voorwaarden van deze Voorwaarden te houden;', $locale) }}
                    </p>
                    <p>{{ aiTrans('2.1.3. U bent niet verboden om de Website en/of de Diensten te gebruiken op grond van de wetten van het land waar U woont of zich bevindt tijdens het gebruik van de Website.', $locale) }}
                    </p>
                    <p>{{ aiTrans('2.2. We doen geen verklaringen of garanties, expliciet of impliciet, met betrekking tot de legaliteit van de Website en/of de Diensten en/of het gebruik van de Website en/of de Diensten door enige persoon, en zijn niet verantwoordelijk voor enig illegaal gebruik van de Website en/of de Diensten door de Gebruiker.', $locale) }}
                    </p>
                    <h2 class="wp-block-heading" id="h-3-restricted-territories">
                        {{ aiTrans('3. Beperkte gebieden', $locale) }}</h2>
                    <p>{{ aiTrans('3.1. Zonder afbreuk te doen aan de algemene strekking van het voorgaande, kunnen wij, naar ons eigen goeddunken, de beschikbaarheid van de Website en/of Diensten (of enig deel daarvan) beperken tot: (i) enige Gebruikers in enige gebieden (de “Beperkte Gebieden”), en (ii) die wij redelijkerwijs geloven dat het blootstelt aan juridische, regelgevende, reputatie of economische risico’s.', $locale) }}
                    </p>
                    <p>{{ aiTrans('3.2. We kunnen aanvullende vereisten of voorwaarden opleggen voordat we Gebruikers die in specifieke landen wonen of daarvandaan komen, naar eigen goeddunken accepteren. Bovendien erkent men dat als enige Gebruikers naar de Beperkte Gebieden reizen, de Website en/of Diensten mogelijk niet beschikbaar zijn en/of daar geblokkeerd zijn.', $locale) }}
                    </p>
                    <h2 class="wp-block-heading" id="h-4-prohibited-activities">
                        {{ aiTrans('4. Verboden activiteiten', $locale) }}</h2>
                    <p>{{ aiTrans('4.1. U verbindt zich ertoe de Website en de Diensten op een respectvolle manier te gebruiken, en U verbindt zich ertoe niet:', $locale) }}
                    </p>
                    <p>{{ aiTrans('4.1.1. Koppelen aan de Website en/of de Website gebruiken met het doel om (a) informatie of ander materiaal te uploaden, downloaden, verspreiden, publiceren of verzenden op een manier die enige rechten schendt, inclusief intellectuele eigendomsrechten, bescherming van privacyrechten of enig ander recht; (b) informatie of ander materiaal dat verboden is voor publicatie of gebruik omdat het een bedreiging, schade, belediging, laster, smaad, racisme of ongepaste inhoud vormt; (c) informatie of ander materiaal dat een virus of andere software bevat die onze computersystemen of die van derden kan beschadigen of op een manier die anderen kan beperken of verhinderen om de Website te gebruiken; (d) informatie of ander materiaal dat enige wet overtreedt; of (e) informatie of ander materiaal dat een advertentie van welke aard dan ook bevat zonder onze voorafgaande schriftelijke toestemming;', $locale) }}
                    </p>
                    <p>{{ aiTrans('4.1.2. Verwijderen of wijzigen van enige toeschrijvingen, wettelijke kennisgevingen of andere eigendomsbenamingen of labels op de Website;', $locale) }}
                    </p>
                    <p>{{ aiTrans('4.1.3. De Diensten gebruiken met een andere interface dan de Website;', $locale) }}</p>
                    <p>{{ aiTrans('4.1.4. Interfereren met het gebruik van de Website en/of de Diensten door andere Gebruikers;', $locale) }}
                    </p>
                    <p>{{ aiTrans('4.1.5. Bots of andere geautomatiseerde methoden gebruiken om toegang te krijgen tot of de Website en/of de Diensten te gebruiken;', $locale) }}
                    </p>
                    <p>{{ aiTrans('4.1.6. Uploaden of verzenden (of proberen te uploaden of verzenden), zonder onze uitdrukkelijke toestemming, enig materiaal dat fungeert als een passieve of actieve informatieverzameling of transmissiemechanisme, inclusief, maar niet beperkt tot, web bugs, cookies of andere soortgelijke spyware-apparaten;', $locale) }}
                    </p>
                    <p>{{ aiTrans('4.1.7. Betrokken zijn bij “framing,” “mirroring,” of anderszins de verschijning of functie van de Diensten simuleren;', $locale) }}
                    </p>
                    <p>{{ aiTrans('4.1.8. Enige toepasselijke wetten of regelgeving schenden, aanmoedigen of bevorderen van enige illegale activiteit, waaronder, maar niet beperkt tot, schending van auteursrechten, merkrechten, laster, inbreuk op de privacy, identiteitsdiefstal, hacken, kraken of verspreiding van vervalste software;', $locale) }}
                    </p>
                    <p>{{ aiTrans('4.1.9. Wijzigingen aanbrengen en/of op enige wijze interfereren in de broncode van de Website en enige software en/of toepassing uploaden die de Website of een andere derde partij kan schaden of schade kan toebrengen;', $locale) }}
                    </p>
                    <p>{{ aiTrans('4.1.10. Het ontleden, decompileren of anderszins reverse-engineeren van enige software of andere technologie die in de Website is opgenomen of gebruikt wordt om de Diensten te verlenen.', $locale) }}
                    </p>
                    <p>{{ aiTrans('4.2. U erkent dat, zonder afbreuk te doen aan enig ander recht dat wij kunnen hebben, indien wij ons zorgen maken dat Uw gebruik van de Website niet voldoet aan de bepalingen van deze Voorwaarden of enige toepasselijke wet, wij Uw gebruik van de Website of de Diensten kunnen volgen, U kunnen verhinderen de Website te gebruiken, Uw gedragingen op de Website aan derden kunnen overdragen, en alle andere acties kunnen ondernemen die wij passend achten om onze eigendommen en/of rechten en/of rechten van derden te beschermen.', $locale) }}
                    </p>
                    <h3 class="wp-block-heading" id="h-5-intellectual-property-rights">
                        {{ aiTrans('5. Intellectuele eigendomsrechten', $locale) }}</h3>
                    <p>{{ aiTrans('5.1. De Website en haar inhoud, inclusief videomateriaal, tekst, foto’s, logo’s, ontwerpen, muziek, geluid, figuren, handelsmerken en andere inhoud die in de Website is vervat, zijn beschermd door onze of de intellectuele eigendomsrechten van derden.', $locale) }}
                    </p>
                    <p>{{ aiTrans('5.2. Tussen ons en de Gebruiker behouden wij alle rechten, titels en belangen in en op de Website en de Diensten. Het gebruik van de Website en/of de Diensten verleent de Gebruiker geen van de intellectuele eigendomsrechten die in de Website en/of de Diensten zijn vervat, behalve het recht om de Website en/of de Diensten te gebruiken in overeenstemming met de bepalingen van deze Voorwaarden.', $locale) }}
                    </p>
                    <p>{{ aiTrans('5.3. De Gebruiker mag de Website en/of de Diensten alleen voor persoonlijke en niet-commerciële doeleinden gebruiken.', $locale) }}
                    </p>
                    <p>{{ aiTrans('5.4. U mag niet, noch mag U enige andere partij toestaan om te modificeren, decompileren, ontleden, reverse-engineeren, kopiëren, overdragen, afgeleide werken te creëren, huren, onderlicentiëren, distribueren, reproduceren, opnieuw publiceren, scrapen, downloaden, tonen, verzenden, posten, leasen of verkopen in enige vorm of op enige wijze, geheel of gedeeltelijk, gebruiken voor enig doel anders dan het gebruik van de Website of de Diensten overeenkomstig de Voorwaarden of anderszins enige inhoud van de Website exploiteren zonder onze expliciete, voorafgaande schriftelijke toestemming.', $locale) }}
                    </p>
                    <h3 class="wp-block-heading" id="h-6-limitation-of-liability">
                        {{ aiTrans('6. Beperking van aansprakelijkheid', $locale) }}</h3>
                    <p>{{ aiTrans('6.1. Uw gebruik van de Website en/of de Diensten is geheel voor Uw eigen risico. Voor zover toegestaan door de wet, wijzen wij alle garanties, expliciet of impliciet, af in verband met de Website en de Diensten en Uw gebruik daarvan, inclusief impliciete garanties van verhandelbaarheid, titel, geschiktheid voor een bepaald doel of non-inbreuk, nuttigheid, autoriteit, nauwkeurigheid, volledigheid en tijdigheid. Dienovereenkomstig worden de Diensten, inclusief alle inhoud en functies die beschikbaar zijn op of toegankelijk zijn via of verzonden worden vanaf de Website, geleverd op een “as is,” “as available,” en “met alle gebreken” basis.', $locale) }}
                    </p>
                    <p>{{ aiTrans('6.2. Zonder afbreuk te doen aan de algemene strekking van het voorgaande, aanvaarden wij geen aansprakelijkheid of verantwoordelijkheid voor enige (a) fouten, vergissingen of onnauwkeurigheden van enige inhoud die in de Website is opgenomen; (b) enige onderbreking of stopzetting van de transmissie naar of van de Website of via de Diensten; (c) enige bugs, virussen, Trojaanse paarden, of dergelijken die aan of via de Website of de Diensten door een derde partij kunnen worden verzonden.', $locale) }}
                    </p>
                    <p>{{ aiTrans('6.3. U stemt ermee in ons schadeloos te stellen voor eventuele verliezen die direct of indirect aan U en/of aan enige andere derde partij zijn veroorzaakt, met betrekking tot de Website en/of de Diensten en U bent uitsluitend verantwoordelijk voor al Uw beslissingen die zijn genomen op basis van de inhoud van de Website en/of de Diensten.', $locale) }}
                    </p>
                    <p>{{ aiTrans('6.4. In geen geval zijn wij aansprakelijk jegens U of enige derde partij voor enige speciale, directe, indirecte, incidentele, speciale, punitieve of gevolgschade, inclusief enige gederfde winst of verloren gegevens die voortvloeien uit Uw gebruik van de Website en/of de Diensten of andere materialen op, toegankelijk via of gedownload van de Website of als onderdeel van de Diensten, ongeacht of dit gebaseerd is op garantie, contract, onrechtmatige daad of enige andere juridische theorie, en of wij zijn geïnformeerd over de mogelijkheid van deze schade en in gevallen waar de rechterlijke autoriteit ons aansprakelijk stelt, is onze aansprakelijkheid beperkt tot 100 USD. De bovenstaande beperking van aansprakelijkheid is van toepassing voor zover toegestaan door de wet in de toepasselijke jurisdictie.', $locale) }}
                    </p>
                    <p>{{ aiTrans('6.5. Wij zijn niet verantwoordelijk voor enige problemen of technische storing van enige telefoon- of netwerklijnen, computer online systemen, servers of providers, hardware, software, falen door technische problemen of verkeersdrukte op internet (of ontoegankelijkheid van internet) of incompatibiliteit tussen de Website of de Diensten en Uw browser en/of andere apparatuur. Zonder afbreuk te doen aan de algemene strekking van het bovenstaande, aanvaarden wij geen verantwoordelijkheid of risico voor Uw gebruik van internet.', $locale) }}
                    </p>
                    <h3 class="wp-block-heading" id="h-7-third-party-services-or-content">
                        {{ aiTrans('7. Diensten of inhoud van derden', $locale) }}</h3>
                    <p>{{ aiTrans('7.1. Tijdens het gebruik van de Diensten kunt U inhoud of diensten bekijken die door derden worden aangeboden, inclusief advertenties en beoordelingen met betrekking tot de Derden Platforms.', $locale) }}
                    </p>
                    <p>{{ aiTrans('7.2. Wij controleren, goedkeuren of adopteren dergelijke inhoud of diensten niet, en het kan niet altijd nauwkeurig of actueel zijn.', $locale) }}
                    </p>
                    <p>{{ aiTrans('7.3. Dienovereenkomstig raden wij U aan alle informatie onafhankelijk te verifiëren voordat U erop vertrouwt, en alle beslissingen of acties die op basis van dergelijke informatie worden genomen zijn Uw eigen verantwoordelijkheid.', $locale) }}
                    </p>
                    <h3 class="wp-block-heading" id="h-8-links">{{ aiTrans('8. Links', $locale) }}</h3>
                    <p>{{ aiTrans('8.1. De Website kan links, inhoud, advertenties, promoties, logo’s en andere materialen van andere websites of software bevatten die worden gecontroleerd of aangeboden door derden (de “Links”). We waarschuwen U ervoor dat U de risico’s begrijpt die verbonden zijn aan het gebruik van dergelijke websites, software of materialen voordat U iets ophaalt, gebruikt, erop vertrouwt of koopt via deze websites of software, of op basis van dergelijke materialen. Dergelijke Links worden uitsluitend voor Uw gemak verstrekt, en U stemt ermee in dat U ons onder geen enkele omstandigheid aansprakelijk zult stellen voor enig verlies of schade veroorzaakt door het gebruik van of vertrouwen op enige inhoud, goederen of diensten die beschikbaar zijn op andere websites of software.', $locale) }}
                    </p>
                    <p>{{ aiTrans('8.2. De opname van Links in de Website is geen goedkeuring, autorisatie, sponsoring, affiliatie of enige andere verbinding tussen ons en deze websites, software of hun exploitanten.', $locale) }}
                    </p>
                    <p>{{ aiTrans('8.3. Wij hebben geen enkele of al deze Links beoordeeld en zijn niet verantwoordelijk voor enige inhoud van de websites of software waarnaar deze verwijzen. We waarschuwen U ervoor dat U de risico’s begrijpt die verbonden zijn aan het gebruik van dergelijke websites of software voordat U iets ophaalt, gebruikt, erop vertrouwt of koopt via deze websites of software. U zult ons onder geen enkele omstandigheid aansprakelijk stellen voor enig verlies of schade veroorzaakt door het gebruik van of vertrouwen op enige inhoud, goederen of diensten die beschikbaar zijn op andere websites.', $locale) }}
                    </p>
                    <p>{{ aiTrans('8.4. Het is Uw verantwoordelijkheid om de voorwaarden en het beleid van dergelijke websites van derden te bekijken, en we raden ten zeerste aan dat U deze zorgvuldig bekijkt voordat U met dergelijke derden in zee gaat.', $locale) }}
                    </p>
                    <h3 class="wp-block-heading" id="h-9-miscellaneous">{{ aiTrans('9. Diversen', $locale) }}</h3>
                    <p>{{ aiTrans('9.1. Wij kunnen, naar ons eigen goeddunken, af en toe een of meer van de Diensten wijzigen, aanpassen of beëindigen, of nieuwe Diensten introduceren. Wij zijn niet aansprakelijk voor enig verlies dat U lijdt als gevolg van dergelijke wijzigingen en U heeft geen vorderingen tegen ons in dit verband.', $locale) }}
                    </p>
                    <p>{{ aiTrans('9.2. Wij kunnen deze Voorwaarden van tijd tot tijd wijzigen. Wanneer we dat doen, geven we U kennis door de meest actuele versie te publiceren en de datum bovenaan deze pagina te herzien en alle wijzigingen zijn onmiddellijk van kracht na deze publicatie. Door de Website te blijven gebruiken nadat wijzigingen van kracht worden, wordt U geacht in te stemmen met de herziene Voorwaarden.', $locale) }}
                    </p>
                    <p>{{ aiTrans('9.3. De Gebruiker stemt ermee in dat de verzending van informatie naar of van de Website geen relatie creëert die afwijkt van die welke in deze Voorwaarden zijn gespecificeerd.', $locale) }}
                    </p>
                    <p>{{ aiTrans('9.4. Deze Voorwaarden en het Privacybeleid, zoals van tijd tot tijd gewijzigd, vormen de enige geldige overeenkomsten tussen ons en de Gebruiker, en geen verklaring, belofte, toestemming of verbintenis, schriftelijk of mondeling, die niet in de Voorwaarden van het Privacybeleid is opgenomen, is bindend voor de partijen.', $locale) }}
                    </p>
                    <p>{{ aiTrans('9.5. Geen enkele nalatigheid of vertraging aan onze kant bij het uitoefenen van enig recht, macht of rechtsmiddel zal worden opgevat als een afstand daarvan, noch zal enige enkele of gedeeltelijke uitoefening van enig recht, macht of rechtsmiddel het voorkomen van enige andere of verdere uitoefening daarvan of de uitoefening van enig ander recht, macht of rechtsmiddel uitsluiten.', $locale) }}
                    </p>
                    <p>{{ aiTrans('9.6. Als enige bepaling van deze Voorwaarden door een rechtbank van competente jurisdictie als niet-afdwingbaar wordt gehouden onder toepasselijke wetgeving, dan zal een dergelijke bepaling worden uitgesloten uit deze Voorwaarden en zal de rest van deze Voorwaarden worden geïnterpreteerd alsof een dergelijke bepaling was uitgesloten en zal afdwingbaar zijn in overeenstemming met zijn voorwaarden; mits echter in dat geval deze Voorwaarden zo zullen worden geïnterpreteerd dat de betekenis en bedoeling van de uitgesloten bepaling, zoals bepaald door die rechtbank van competente jurisdictie, zoveel mogelijk effect krijgen, in overeenstemming met en toegestaan door de toepasselijke wetgeving.', $locale) }}
                    </p>
                    <p>{{ aiTrans('9.7. Wij kunnen al onze rechten en verplichtingen uit hoofde van deze overeenkomst overdragen of toewijzen aan een derde partij; zonder afbreuk te doen aan het bovenstaande, kunnen de Website en/of een van de Diensten worden beheerd door derde partijen. U mag op geen enkele wijze enige van Uw rechten of verplichtingen onder deze Voorwaarden overdragen, toewijzen of verpanden.', $locale) }}
                    </p>
                    <div class="wp-block-stackable-spacer stk-block-spacer stk--no-padding stk-block stk-hvtx0m3"
                        data-block-id="hvtx0m3">

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
