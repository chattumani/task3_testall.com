@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Sivu Käyttöehdoille" }}</title>
    <meta name="description" content="{{ "On elintärkeää, että tunnet $website_title sivuston käyttöehdot. Nämä ehdot ohjaavat palveluidemme turvallista ja tehokasta käyttöä, ja ne määrittävät myös oikeutesi ja vastuusi." }}" />
@endpush
@section('content')

<!-- Hero -->
<section class="uk-section uk-section-large hero-section bnr-section">
    <div class="uk-container">
        <h1>{{aiTrans('Ehdot ja edellytykset')}}</h1>
    </div>
    <div class="gb-shape gb-shape-1"><svg class="shape shape-bottom" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 350" preserveAspectRatio="none">
            <path d="M1200 336.7V350H0V0s22.4 276.4 1200 336.7z"></path>
        </svg></div>
</section>

<section class="uk-section">
    <div class="uk-container">
        <div class="gb-container gb-container-343eb5d2">

            <p><mark>{{aiTrans('Viimeksi päivitetty: Kesäkuu 10, 2024')}}</mark></p>



            <p>{{aiTrans('Lue nämä ehdot huolellisesti ennen palvelumme käyttämistä.')}}</p>



            <h2 class="wp-block-heading">{{aiTrans('Tulkinta ja määritelmät')}}</h2>



            <h3 class="wp-block-heading">{{aiTrans('Tulkinta')}}</h3>



            <p>{{aiTrans('Sanoilla, joiden alkukirjain on kirjoitettu isolla alkukirjaimella, on seuraavin edellytyksin määritelty merkitys. Seuraavilla määritelmillä on sama merkitys riippumatta siitä, esiintyvätkö ne yksikössä vai monikossa.')}}</p>



            <h3 class="wp-block-heading">{{aiTrans('Määritelmät')}}</h3>



            <p>{{aiTrans('Näissä ehdoissa tarkoitetaan:')}}</p>



            <ul>
                <li><strong>{{aiTrans('Sidosyksiköllä')}}</strong>{{aiTrans(' tarkoitetaan yhteisöä, jolla on määräysvalta, joka on osapuolen määräysvallassa tai joka on sen kanssa yhteisessä määräysvallassa, kun ”määräysvallalla” tarkoitetaan vähintään 50 prosentin omistusosuutta osakkeista, osuuksista tai muista arvopapereista, jotka oikeuttavat äänestämään hallituksen jäsenten valinnassa tai muussa johtavassa asemassa.')}}</li>



                <li><strong>{{aiTrans('Maa')}}</strong>{{aiTrans(' viittaa: Cross Street')}}</li>



                <li><strong>{{aiTrans('Yritys')}}</strong> 
                    {{ aiTrans('(tässä sopimuksessa viitataan joko ”Yritys”, ”Me”, ”Me” tai ”Meidän”) tarkoittaa [website_title].', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                    </li>



                <li><strong>{{aiTrans('Laitteella')}}</strong>{{aiTrans(' tarkoitetaan mitä tahansa laitetta, jolla voi käyttää palvelua, kuten tietokonetta, matkapuhelinta tai digitaalista tablettia.')}}</li>



                <li><strong>{{aiTrans('Palvelu')}}</strong>{{aiTrans(' tarkoittaa verkkosivustoa.')}}</li>



                <li><strong>{{aiTrans('Ehdot')}}</strong>{{aiTrans(' (myös ”Ehdot”) tarkoittavat näitä ehtoja, jotka muodostavat koko sopimuksen sinun ja Yhtiön välillä Palvelun käytöstä.')}}</li>



                <li><strong>{{aiTrans('Kolmannen osapuolen sosiaalisen median palvelu')}}</strong>{{aiTrans(' tarkoittaa kolmannen osapuolen tarjoamia palveluja tai sisältöä (mukaan lukien tiedot, informaatio, tuotteet tai palvelut), jotka voidaan näyttää, sisällyttää tai asettaa saataville palvelussa.')}}</li>



                <li><strong>{{aiTrans('Verkkosivusto')}}</strong> 
                    
                    {{ aiTrans('viittaa osoitteeseen [website_title], johon pääsee osoitteesta', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                     <a href="{{ route('home', $country) }}">{{ $website_title }}</a>.</li>



                <li><strong>{{aiTrans('Sinä')}}</strong> {{aiTrans('tarkoitat palvelua käyttävää tai käyttävää henkilöä tai yritystä tai muuta oikeushenkilöä, jonka puolesta kyseinen henkilö käyttää tai käyttää palvelua, soveltuvin osin.')}}</li>
            </ul>



            <h2 class="wp-block-heading">{{aiTrans('Kuittaus')}}</h2>



            <p>{{aiTrans('Nämä ovat tämän palvelun käyttöä koskevat ehdot ja sopimus, joka on voimassa sinun ja yhtiön välillä. Näissä käyttöehdoissa määritellään kaikkien käyttäjien oikeudet ja velvollisuudet Palvelun käytössä.')}}</p>



            <p>{{aiTrans('Palvelun käyttöoikeus ja käyttö edellyttää, että hyväksyt ja noudatat näitä käyttöehtoja. Näitä käyttöehtoja sovelletaan kaikkiin kävijöihin, käyttäjiin ja muihin henkilöihin, jotka käyttävät palvelua.')}}</p>



            <p>{{aiTrans('Käyttämällä palvelua tai käyttämällä palvelua hyväksyt, että nämä käyttöehdot sitovat sinua. Jos olet eri mieltä näiden käyttöehtojen jostakin osasta, et saa käyttää Palvelua.')}}</p>



            <p>{{aiTrans('Vakuutat olevasi yli 18-vuotias. Yhtiö ei salli alle 18-vuotiaiden käyttää Palvelua.')}}</p>



            <p>{{aiTrans('Palvelun käyttö edellyttää myös, että hyväksyt ja noudatat Yhtiön tietosuojakäytäntöä. Tietosuojakäytäntömme kuvaa käytäntöjämme ja menettelyjämme, jotka koskevat henkilötietojesi keräämistä, käyttöä ja luovuttamista, kun käytät Sovellusta tai Verkkosivustoa, ja kertoo sinulle tietosuojaoikeuksistasi ja siitä, miten laki suojaa sinua. Lue tietosuojakäytäntömme huolellisesti ennen palvelumme käyttämistä.')}}</p>



            <h2 class="wp-block-heading">{{aiTrans('Linkit muille verkkosivustoille')}}</h2>



            <p>{{aiTrans('Palvelumme voi sisältää linkkejä kolmansien osapuolten verkkosivustoille tai palveluihin, jotka eivät ole Yhtiön omistuksessa tai valvonnassa.')}}</p>



            <p>{{aiTrans('Yhtiöllä ei ole määräysvaltaa eikä se ota vastuuta kolmansien osapuolten verkkosivustojen tai palveluiden sisällöstä, tietosuojakäytännöistä tai käytännöistä. Lisäksi käyttäjä ymmärtää ja hyväksyy, että yritys ei ole vastuussa suoraan tai välillisesti mistään vahingoista tai menetyksistä, jotka aiheutuvat tai joiden väitetään aiheutuneen tai jotka liittyvät tällaisten verkkosivustojen tai palveluiden käytön tai niihin luottamisen aiheuttamiin vahinkoihin tai menetyksiin, jotka ovat saatavilla tällaisilla verkkosivustoilla tai palveluiden kautta.')}}</p>



            <p>{{aiTrans('Kehotamme sinua lukemaan kaikkien vierailemiesi kolmansien osapuolten verkkosivustojen tai palveluiden käyttöehdot ja tietosuojakäytännöt.')}}</p>



            <h2 class="wp-block-heading">{{aiTrans('Lopetus')}}</h2>



            <p>{{aiTrans('Voimme lopettaa tai keskeyttää käyttöoikeutesi välittömästi ilman ennakkoilmoitusta tai vastuuta mistä tahansa syystä, mukaan lukien rajoituksetta, jos rikot näitä käyttöehtoja.')}}</p>



            <p>{{aiTrans('Irtisanomisen jälkeen oikeutesi käyttää Palvelua lakkaa välittömästi.')}}</p>



            <h2 class="wp-block-heading">{{aiTrans('Vastuun rajoittaminen')}}</h2>



            <p>{{aiTrans('Riippumatta mistään sinulle mahdollisesti aiheutuvista vahingoista, Yhtiön ja sen toimittajien kokonaisvastuu näiden ehtojen minkä tahansa määräyksen nojalla ja sinun yksinomainen oikeussuojakeinosi kaikkien edellä mainittujen seikkojen osalta rajoittuu summaan, jonka olet tosiasiallisesti maksanut Palvelun kautta, tai 100 Yhdysvaltain dollariin, jos et ole ostanut mitään Palvelun kautta.')}}</p>



            <p>{{aiTrans('Sovellettavan lain sallimissa rajoissa Yhtiö tai sen toimittajat eivät missään tapauksessa ole vastuussa mistään erityisistä, satunnaisista, epäsuorista tai välillisistä vahingoista (mukaan lukien, mutta ei rajoittuen, vahingot, jotka aiheutuvat voiton menetyksestä, tietojen tai muiden tietojen menetyksestä, liiketoiminnan keskeytymisestä, henkilövahingoista, yksityisyyden menetyksestä, jotka johtuvat tai liittyvät millään tavalla Palvelun käyttöön tai kyvyttömyyteen käyttää Palvelua, kolmannen osapuolen ohjelmistoja ja/tai kolmannen osapuolen laitteistoja, joita käytetään Palvelun kanssa, tai jotka muuten liittyvät näihin Ehtoihin), vaikka Yhtiötä tai sen toimittajaa olisi neuvottu tällaisten vahinkojen mahdollisuudesta ja vaikka korjaustoimenpide ei täyttäisi olennaista tarkoitustaan.')}}</p>



            <p>{{aiTrans('Joissakin osavaltioissa ei sallita implisiittisten takuiden poissulkemista tai satunnaisten tai välillisten vahinkojen korvausvastuun rajoittamista, mikä tarkoittaa, että jotkin edellä mainituista rajoituksista eivät välttämättä päde. Näissä osavaltioissa kummankin osapuolen vastuu on rajoitettu lain sallimassa laajuudessa.')}}</p>



            <h2 class="wp-block-heading">{{aiTrans('”AS IS” ja ”AS AVAILABLE” Vastuuvapauslauseke')}}</h2>



            <p>{{aiTrans('Palvelu tarjotaan sinulle ”sellaisena kuin se on” ja ”sellaisena kuin se on saatavilla” ja kaikkine vikoineen ja puutteineen ilman minkäänlaista takuuta. Sovellettavan lain sallimissa rajoissa Yhtiö omasta ja tytäryhtiöidensä sekä lisenssinantajiensa ja palveluntarjoajiensa puolesta kieltäytyy nimenomaisesti kaikista Palveluun liittyvistä takuista, olivatpa ne sitten nimenomaisia, epäsuoria, lakisääteisiä tai muita, mukaan lukien kaikki implisiittiset takuut, jotka koskevat myyntikelpoisuutta, soveltuvuutta tiettyyn tarkoitukseen, omistusoikeutta ja oikeuksien loukkaamattomuutta, sekä takuut, jotka voivat johtua kaupankäynnin kulusta, suorituksen kulusta, käytännöstä tai kaupallisesta käytännöstä. Rajoittamatta edellä mainittua, Yhtiö ei anna mitään takuuta tai sitoumusta eikä esitä minkäänlaista vakuutusta siitä, että Palvelu vastaa vaatimuksiasi, saavuttaa aiotut tulokset, on yhteensopiva tai toimii muiden ohjelmistojen, sovellusten, järjestelmien tai palveluiden kanssa, toimii keskeytyksettä, täyttää suorituskyky- tai luotettavuusstandardit tai on virheetön tai että virheet tai puutteet voidaan korjata tai että ne korjataan.')}}</p>



            <p>{{aiTrans('Rajoittamatta edellä mainittua, yhtiö tai mikään yhtiön palveluntarjoaja ei anna minkäänlaista nimenomaista tai epäsuoraa vakuutusta tai takuuta: (i) Palvelun tai siihen sisältyvien tietojen, sisällön, materiaalien tai tuotteiden toiminnan tai saatavuuden osalta; (ii) että palvelu on keskeytymätön tai virheetön; (iii) Palvelun kautta tarjottujen tietojen tai sisällön tarkkuudesta, luotettavuudesta tai ajantasaisuudesta; tai (iv) että Palvelu, sen palvelimet, sisältö tai Yhtiön lähettämät tai sen puolesta lähetetyt sähköpostit eivät sisällä viruksia, skriptejä, troijalaisia, matoja, haittaohjelmia, aikapommeja tai muita haitallisia komponentteja.')}}</p>



            <p>{{aiTrans('Joillakin lainkäyttöalueilla ei sallita tietyntyyppisten takuiden poissulkemista tai kuluttajan lakisääteisten oikeuksien rajoittamista, joten jotkin tai kaikki edellä mainitut poissulkemiset ja rajoitukset eivät välttämättä koske sinua. Tällaisessa tapauksessa sovelletaan kuitenkin tässä jaksossa esitettyjä poissulkemisia ja rajoituksia siinä laajuudessa kuin se on sovellettavan lain mukaan mahdollista.')}}</p>



            <h2 class="wp-block-heading">{{aiTrans('Sovellettava laki')}}</h2>



            <p>{{aiTrans('Näihin ehtoihin ja Palvelun käyttöön sovelletaan maan lakeja, lukuun ottamatta sen lainvalintasääntöjä. Sovelluksen käyttösi voi olla myös muiden paikallisten, osavaltioiden, kansallisten tai kansainvälisten lakien alaista.')}}</p>



            <h2 class="wp-block-heading">{{aiTrans('Riitojen ratkaiseminen')}}</h2>



            <p>{{aiTrans('Jos sinulla on huolenaiheita tai riitoja Palvelusta, suostut siihen, että yrität ensin ratkaista riidan epävirallisesti ottamalla yhteyttä Yhtiöön.')}}</p>



            <h2 class="wp-block-heading">{{aiTrans('Euroopan unionin (EU) käyttäjille')}}</h2>



            <p>{{aiTrans('Jos olet Euroopan unionin kuluttaja, voit hyötyä asuinmaasi lainsäädännön pakottavista säännöksistä.')}}</p>



            <h2 class="wp-block-heading">{{aiTrans('Yhdysvallat Lainsäädännön noudattaminen')}}</h2>



            <p>{{aiTrans('Vakuutat ja takaat, että (i) et sijaitse maassa, johon Yhdysvaltojen hallitus on asettanut kauppasaarron tai jonka Yhdysvaltojen hallitus on nimennyt ”terrorismia tukevaksi” maaksi, ja (ii) Et ole missään Yhdysvaltojen hallituksen luettelossa kielletyistä tai rajoitetuista osapuolista.')}}</p>



            <h2 class="wp-block-heading">{{aiTrans('Irrotettavuus ja luopuminen')}}</h2>



            <h3 class="wp-block-heading">{{aiTrans('Irrotettavuus')}}</h3>



            <p>{{aiTrans('Jos jokin näiden ehtojen määräys katsotaan täytäntöönpanokelvottomaksi tai pätemättömäksi, kyseistä määräystä muutetaan ja tulkitaan siten, että sen tavoitteet saavutetaan mahdollisimman hyvin sovellettavan lain mukaan, ja muut määräykset pysyvät täysin voimassa.')}}</p>



            <h3 class="wp-block-heading">{{aiTrans('Luopuminen')}}</h3>



            <p>{{aiTrans('Jollei näissä ehdoissa toisin määrätä, näiden ehtojen mukaisen oikeuden käyttämättä jättäminen tai velvoitteen täyttämisen vaatimatta jättäminen ei vaikuta osapuolen mahdollisuuteen käyttää kyseistä oikeutta tai vaatia kyseisen velvoitteen täyttämistä milloin tahansa myöhemmin, eikä rikkomisesta luopuminen merkitse luopumista myöhemmästä rikkomisesta.')}}</p>



            <h2 class="wp-block-heading">{{aiTrans('Käännös Tulkkaus')}}</h2>



            <p>{{aiTrans('Nämä käyttöehdot on saatettu kääntää, jos olemme asettaneet ne saatavillesi palvelussamme. Suostut siihen, että alkuperäistä englanninkielistä tekstiä sovelletaan riitatapauksissa.')}}</p>



            <h2 class="wp-block-heading">{{aiTrans('Muutokset näihin ehtoihin ja edellytyksiin')}}</h2>



            <p>{{aiTrans('Pidätämme oikeuden oman harkintamme mukaan muuttaa tai korvata nämä ehdot milloin tahansa. Jos muutos on olennainen, pyrimme kohtuullisesti ilmoittamaan siitä vähintään 30 päivää ennen uusien ehtojen voimaantuloa. Se, mikä on olennainen muutos, määritetään oman harkintamme mukaan.')}}</p>



            <p>{{aiTrans('Jatkamalla Palvelumme käyttämistä näiden tarkistusten voimaantulon jälkeen hyväksyt, että tarkistetut ehdot sitovat sinua. Jos et hyväksy uusia ehtoja kokonaan tai osittain, lopeta verkkosivuston ja Palvelun käyttö.')}}</p>



            <h2 class="wp-block-heading">{{aiTrans('Ota yhteyttä')}}</h2>



            <p>{{aiTrans('Jos sinulla on kysyttävää näistä käyttöehdoista, voit ottaa meihin yhteyttä:')}}</p>



            <ul>
                <li>Sähköpostitse: <a href="mailto:info{{'@' . $website_title}}">info{{'@' . $website_title}}</a></li>



                <li>{{aiTrans('Käymällä tällä sivulla verkkosivustollamme:')}}<mark style="background-color:var(--global-color-11-gradient)" class="has-inline-color"> <a href="{{ route('contact', $country) }}">{{ route('contact', $country) }}</a></mark></li>
            </ul>

        </div>

    </div>
</section>
@endsection
