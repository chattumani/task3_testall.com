@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Officiel side med vilkår" }}</title>
    <meta name="description" content="{{ "Når du bruger $website_title tjenester, skal du nøje passe på dine rettigheder og forpligtelser. Undersøg vores vilkår og betingelser grundigt." }}" />
@endpush
@section('content')

<section class="bnr-section">
    <div class="uk-container">
        <div class="uk-text-center">
            <h1>{{aiTrans('Vilkår og betingelser')}}</h1>
        </div>
    </div>

</section>

<section class="uk-section vik">
    <div class="uk-container">

        <div class="gb-container gb-container-ba49561b">
            <p class="p-border">{{aiTrans('Disse servicevilkår beskriver reglerne og reglerne for brugen af')}} <a href="{{ route('home', $country) }}">[website_title]</a> -webstedet.</p>
            <p class="gb-headline">
                {{
                    aiTrans('[website_title] er placeret på:', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                </p>
            <p class="gb-headline p-border">Niveau 37 &amp; 40, Ocean Financial Centre, 10 Collyer Quay, Singapore 049315&nbsp;</p>
            <p>{{aiTrans('Ved at tilgå denne hjemmeside antager vi, at du accepterer disse servicevilkår fuldt ud. Fortsæt ikke med at bruge')}} <a href="{{ route('home', $country) }}">[website_title]</a> {{aiTrans('hvis du ikke accepterer alle de servicevilkår, der er angivet på denne side.')}}</p>
            <p>{{aiTrans('Følgende terminologi gælder for disse servicevilkår, erklæring om beskyttelse af personlige oplysninger og meddelelse om ansvarsfraskrivelse og enhver eller alle aftaler: “Kunde”, “du” og “din” henviser til dig, den person, der går ind på denne hjemmeside og accepterer virksomhedens servicevilkår. “Virksomheden”, “os selv”, “vi”, “vores” og “os” henviser til vores virksomhed. “Part”, “Parter” eller “Os” henviser til både Kunden og os selv, eller enten Kunden eller os selv.')}}</p>
            <p>{{aiTrans('Alle vilkår henviser til tilbud, accept og overvejelse af betaling, der er nødvendig for at gennemføre processen med vores assistance til kunden på den mest hensigtsmæssige måde, hvad enten det er ved formelle møder af en bestemt varighed eller på anden måde, med det udtrykkelige formål at opfylde kundens behov med hensyn til levering af virksomhedens angivne tjenester / produkter i overensstemmelse med og underlagt gældende lovgivning i landet. Enhver brug af ovenstående terminologi eller andre ord i ental, flertal, store bogstaver og/eller han/hun eller de betragtes som udskiftelige og derfor som henvisende til det samme.')}}</p>
            <h3 class="gb-headline">{{aiTrans('Cookies')}}</h3>
            <p>
                {{
                    aiTrans('Vi benytter os af cookies. Ved at bruge [website_title] giver du samtykke til brugen af ​​cookies i overensstemmelse med', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                 <a href="{{ route('home', $country) }}">
                {{
                    aiTrans('[website_title] privatlivspolitik', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                </a> .</p>
            <p>{{aiTrans('De fleste moderne interaktive hjemmesider bruger cookies, så vi kan hente brugeroplysninger for hvert besøg. Cookies bruges i nogle områder af vores hjemmeside for at muliggøre funktionaliteten af dette område og brugervenlighed for de mennesker, der besøger. Nogle af vores affiliate-/annonceringspartnere kan også bruge cookies.')}}</p>
            <h3 class="gb-headline">Licens</h3>
            <p>
                {{
                    aiTrans('Medmindre andet er angivet, ejer [website_title] og/eller dets licensgivere de intellektuelle ejendomsrettigheder til alt materiale på [website_title] . Alle intellektuelle ejendomsrettigheder er forbeholdt. Du kan se og/eller udskrive sider fra', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                 <a href="{{ route('home', $country) }}">[website_title]</a> {{aiTrans('til din egen personlige brug med forbehold af begrænsninger angivet i disse servicevilkår.')}}</p>
            <p>{{aiTrans('Det må du ikke:')}}</p>
            <ol class="wp-block-list">
                <li>
                    {{
                        aiTrans('Genudgiv materiale fra [website_title] .', $locale, [
                            'website_title' => $website_title,
                        ]) }}
                    </li>
                <li>
                    {{
                        aiTrans('Sælg, leje eller underlicenser materiale fra [website_title] .', $locale, [
                            'website_title' => $website_title,
                        ]) }}
                    </li>
                <li>
                    {{
                        aiTrans('Gengiv, dupliker eller kopier materiale fra [website_title] .', $locale, [
                            'website_title' => $website_title,
                        ]) }}
                    </li>
            </ol>
            <p>
                {{
                    aiTrans('Videredistribuer indhold fra [website_title] . (medmindre indhold er specifikt lavet til omfordeling).', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                </p>
            <h3 class="gb-headline">{{aiTrans('Brugerkommentarer')}}</h3>
            <ol class="wp-block-list">
                <li>{{aiTrans('Denne aftale træder i kraft på datoen herfor.')}}</li>
                <li>
                    {{
                        aiTrans('Visse dele af denne hjemmeside giver brugerne mulighed for at poste og udveksle meninger, information, materiale og data (‘Kommentarer’) i områder af hjemmesiden. [website_title] screener, redigerer, udgiver eller anmelder ikke kommentarer før deres optræden på hjemmesiden, og kommentarer afspejler ikke synspunkter eller meninger fra [website_title] , dets agenter eller tilknyttede selskaber. Kommentarer afspejler synspunktet og holdningen hos den person, der poster synspunktet eller holdningen. I det omfang det er tilladt i henhold til gældende love, er [website_title] ikke ansvarlig for kommentarerne eller for eventuelle tabsomkostninger, erstatningsansvar, skader eller udgifter forårsaget og eller lidt som følge af enhver brug af og/eller udstationering af og/eller fremkomst af Kommentarer på denne hjemmeside.', $locale, [
                            'website_title' => $website_title,
                        ]) }}
                    </li>
                <li>
                    {{
                        aiTrans('[website_title] forbeholder sig retten til at overvåge alle kommentarer og fjerne eventuelle kommentarer, som den efter eget skøn anser for at være upassende, stødende eller på anden måde i strid med disse servicevilkår.', $locale, [
                            'website_title' => $website_title,
                        ]) }}
                    </li>
                <li>{{aiTrans('Du garanterer og erklærer, at')}}:<ol class="wp-block-list">
                        <li>{{aiTrans('Du har ret til at poste kommentarerne på vores hjemmeside og har alle nødvendige licenser og tilladelser til at gøre det;')}}</li>
                        <li>{{aiTrans('Kommentarerne krænker ikke nogen intellektuel ejendomsret, herunder uden begrænsning ophavsret, patent eller varemærke, eller anden ejendomsret for nogen tredjepart;')}}</li>
                        <li>{{aiTrans('Kommentarerne indeholder ikke ærekrænkende, injurierende, stødende, uanstændigt eller på anden måde ulovligt materiale eller materiale, der er en krænkelse af privatlivets fred.')}}</li>
                        <li>{{aiTrans('Kommentarerne vil ikke blive brugt til at anmode om eller promovere forretning eller skik eller præsentere kommercielle aktiviteter eller ulovlig aktivitet.')}}</li>
                    </ol>
                </li>
                <li>
                    {{
                        aiTrans('Du giver hermed til [website_title] en ikke-eksklusiv royaltyfri licens til at bruge, reproducere, redigere og autorisere andre til at bruge, reproducere og redigere enhver af dine kommentarer i alle former, formater eller medier.', $locale, [
                            'website_title' => $website_title,
                        ]) }}
                    </li>
            </ol>
            <h3 class="gb-headline gb-headline-2fd098d1 gb-headline-text">{{aiTrans('Hyperlink til vores indhold')}}</h3>
            <ol class="wp-block-list">
                <li>{{aiTrans('Følgende organisationer kan linke til vores hjemmeside uden forudgående skriftlig godkendelse:')}}<ol class="wp-block-list">
                        <li>{{aiTrans('Offentlige myndigheder;')}}</li>
                        <li>{{aiTrans('Søgemaskiner;')}}</li>
                        <li>{{aiTrans('Nyhedsorganisationer;')}}</li>
                        <li>{{aiTrans('Distributører af onlinekataloger kan, når de opfører os i kataloget, linke til vores hjemmeside på samme måde, som de hyperlinker til andre opførte virksomheders hjemmesider; og')}}</li>
                        <li>{{aiTrans('Systemwide-akkrediterede virksomheder med undtagelse af velgørende non-profit-organisationer, velgørenhedsindkøbscentre og velgørenhedsindsamlingsgrupper, som ikke må hyperlinke til vores websted.')}}</li>
                    </ol>
                </li>
            </ol>
            <ol class="wp-block-list" start="2">
                <li>{{aiTrans('Disse organisationer kan linke til vores hjemmeside, til publikationer eller til andre webstedsoplysninger, så længe linket: (a) er ikke på nogen måde misvisende; (b) ikke fejlagtigt antyder sponsorering, støtte eller godkendelse af den linkende part og dennes produkter eller tjenester; og (c) passer ind i konteksten på den linkende parts websted.')}}</li>
                <li>{{aiTrans('Vi kan efter eget skøn overveje og godkende andre linkanmodninger fra følgende typer af organisationer:')}}<ol class="wp-block-list">
                        <li>{{aiTrans('almindeligt kendte forbruger- og/eller erhvervsinformationskilder såsom handelskamre, American Automobile Association, AARP og Consumers Union;')}}</li>
                        <li>{{aiTrans('dot com-fællesskabssider;')}}</li>
                        <li>{{aiTrans('foreninger eller andre grupper, der repræsenterer velgørenhedsorganisationer, herunder velgørenhedssider,')}}</li>
                        <li>{{aiTrans('distributører af online kataloger;')}}</li>
                        <li>{{aiTrans('internetportaler;')}}</li>
                        <li>{{aiTrans('revisions-, advokat- og konsulentfirmaer, hvis primære kunder er virksomheder; og')}}</li>
                        <li>{{aiTrans('uddannelsesinstitutioner og brancheorganisationer.')}}</li>
                    </ol>
                </li>
            </ol>
            <p>
                {{
                    aiTrans('Vi vil godkende linkanmodninger fra disse organisationer, hvis vi vurderer, at det er tilfældet: (a) linket ikke vil have en negativ indflydelse på os eller vores akkrediterede virksomheder (f.eks. må brancheforeninger eller andre organisationer, der repræsenterer mistænkelige typer af virksomheder, såsom hjemmearbejdsmuligheder, ikke have tilladelse til at linke); (b)organisationen har ikke en utilfredsstillende fortid hos os; (c) fordelen for os fra synligheden forbundet med hyperlinket opvejer fraværet af [website_title] ; og (d) hvor linket er i sammenhæng med generel ressourceinformation eller på anden måde er i overensstemmelse med redaktionelt indhold i et nyhedsbrev eller lignende produkt, der fremmer organisationens mission.', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                </p>
            <p>{{aiTrans('Disse organisationer kan linke til vores hjemmeside, til publikationer eller til andre webstedsoplysninger, så længe linket: (a) er ikke på nogen måde misvisende; (b) ikke fejlagtigt antyder sponsorering, støtte eller godkendelse af den linkende part og dennes produkter eller tjenester; og (c) passer ind i konteksten på den linkende parts websted.')}}</p>
            <p>{{aiTrans('Hvis du er blandt de organisationer, der er anført i afsnit 2 ovenfor, og er interesseret i at linke til vores hjemmeside, skal du underrette os ved at sende en e-mail til')}} <a href="mailto:info{{'@' . $website_title}}">info{{'@' . $website_title}}</a>.</p>
            <p>{{aiTrans('Angiv venligst dit navn, din organisations navn, kontaktoplysninger (f.eks. et telefonnummer og/eller en e-mailadresse) samt URL’en til din hjemmeside, en liste over eventuelle URL’er, hvorfra du har til hensigt at linke til vores hjemmeside, og en liste over den eller de URL’er på vores hjemmeside, som du gerne vil linke til. Beregn 2-3 uger for et svar.')}}</p>
            <p>{{aiTrans('Godkendte organisationer kan hyperlinke til vores hjemmeside på følgende måde:')}}</p>
            <ol class="wp-block-list">
                <li>{{aiTrans('Ved brug af vores firmanavn; eller')}}</li>
                <li>{{aiTrans('Ved brug af den ensartede ressourcelokator (webadresse), der linkes til; eller')}}</li>
                <li>{{aiTrans('Ved brug af enhver anden beskrivelse af vores websted eller materiale, der linkes til, som giver mening inden for konteksten og formatet af indholdet på den linkende parts websted.')}}</li>
            </ol>
            <p>
                {{
                    aiTrans('Ingen brug af [website_title] -logoet eller andre kunstværker vil være tilladt til link uden en varemærkelicensaftale.', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                </p>
            <h3 class="gb-headline">{{aiTrans('Iframes')}}</h3>
            <p>{{aiTrans('Uden forudgående godkendelse og udtrykkelig skriftlig tilladelse må du ikke oprette rammer omkring vores websider eller bruge andre teknikker, der på nogen måde ændrer den visuelle præsentation eller udseendet af vores websted.')}}</p>
            <h3 class="gb-headline">{{aiTrans('Ansvar for indhold')}}</h3>
            <p>{{aiTrans('Vi har intet ansvar for noget indhold, der vises på din hjemmeside. Du accepterer at skadesløsholde og forsvare os mod alle krav, der opstår som følge af eller baseret på din hjemmeside.')}}</p>
            <p>{{aiTrans('Intet link må vises på nogen side på dit websted eller i nogen sammenhæng, der indeholder indhold eller materiale, der kan fortolkes som injurierende, uanstændigt eller kriminelt, eller som krænker, på anden måde overtræder eller opfordrer til krænkelse eller anden overtrædelse af tredjeparts rettigheder.')}}</p>
            <h3 class="gb-headline">{{aiTrans('Forbehold af rettigheder')}}</h3>
            <p>{{aiTrans('Vi forbeholder os ret til når som helst og efter eget skøn at anmode om, at du fjerner alle links eller et bestemt link til vores websted. Du accepterer straks at fjerne alle links til vores hjemmeside efter en sådan anmodning. Vi forbeholder os også ret til at ændre disse servicevilkår og linkpolitikken til enhver tid.')}}</p>
            <p>{{aiTrans('Ved at fortsætte med at linke til vores websted accepterer du at være bundet af og overholde disse servicevilkår for links.')}}</p>
            <h3 class="gb-headline">{{aiTrans('Fjernelse af links fra vores hjemmeside')}}</h3>
            <p>{{aiTrans('Hvis du af en eller anden grund finder et link på vores websted eller et linkede websted anstødeligt, kan du kontakte os om dette. Vi vil overveje anmodninger om at fjerne links, men har ingen forpligtelse til at gøre det eller til at svare dig direkte.')}}</p>
            <p>{{aiTrans('Selv om vi bestræber os på at sikre, at oplysningerne på denne hjemmeside er korrekte, garanterer vi ikke, at de er fuldstændige eller nøjagtige, og vi forpligter os heller ikke til at sikre, at hjemmesiden forbliver tilgængelig, eller at materialet på hjemmesiden holdes opdateret.')}}</p>
            <h3 class="gb-headline">{{aiTrans('Ansvarsfraskrivelse')}}</h3>
            <p>{{aiTrans('I det omfang gældende lov tillader det, udelukker vi alle erklæringer, garantier og betingelser i forbindelse med vores hjemmeside og brugen af denne hjemmeside (herunder, uden begrænsning, alle garantier, der er underforstået ved lov med hensyn til tilfredsstillende kvalitet, egnethed til formål og/eller brug af rimelig omhu og dygtighed). Intet i denne ansvarsfraskrivelse vil:')}}</p>
            <ol class="wp-block-list">
                <li>{{aiTrans('begrænse eller udelukke vores eller dit ansvar for død eller personskade som følge af uagtsomhed;')}}</li>
                <li>{{aiTrans('begrænse eller udelukke vores eller dit ansvar for bedrageri eller svigagtig vildledning;')}}</li>
                <li>{{aiTrans('begrænse noget af vores eller dit ansvar på nogen måde, der ikke er tilladt i henhold til gældende lovgivning; eller')}}</li>
                <li>{{aiTrans('udelukke nogen af vores eller dine forpligtelser, som ikke kan udelukkes i henhold til gældende lov.')}}</li>
            </ol>
            <p>{{aiTrans('De begrænsninger og udelukkelser af ansvar, der er beskrevet i dette afsnit og andre steder i denne ansvarsfraskrivelse: (a) er omfattet af det foregående afsnit; og (b) regulere alle forpligtelser, der opstår i henhold til ansvarsfraskrivelsen eller i relation til emnet for denne ansvarsfraskrivelse, herunder forpligtelser, der opstår i kontrakt, i erstatning (herunder uagtsomhed) og for brud på lovbestemt pligt.')}}</p>
            <p>{{aiTrans('I det omfang hjemmesiden og oplysningerne og tjenesterne på hjemmesiden stilles gratis til rådighed, er vi ikke ansvarlige for tab eller skader af nogen art.')}}</p>
        </div>
    </div>

</section>
@endsection
