@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Sivuston Tietosuojakäytäntö sivumme" }}</title>
    <meta name="description" content="{{ "$website_title Tietosuojauskäytäntömme: Kuinka suojaamme tiedot ja annamme avoimuuden henkilötietojesi osalta." }}" />
@endpush
@section('content')
    <!-- Hero -->
    <section class="uk-section uk-section-large hero-section bnr-section">
        <div class="uk-container">
            <h1>{{ aiTrans('Tietosuojakäytäntö') }}</h1>
        </div>
        <div class="gb-shape gb-shape-1"><svg class="shape shape-bottom" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 1200 350" preserveAspectRatio="none">
                <path d="M1200 336.7V350H0V0s22.4 276.4 1200 336.7z"></path>
            </svg></div>
    </section>

    <section class="uk-section">
        <div class="uk-container">


            <p><mark>{{ aiTrans('Viimeksi päivitetty: Kesäkuu 10, 2024') }}</mark></p>
            <p>{{ aiTrans('Tässä tietosuojakäytännössä kuvataan palvelua käyttäessäsi tietojesi keräämistä, käyttöä ja luovuttamista
                            koskevat käytäntömme ja menettelytapamme sekä kerrotaan sinulle yksityisyydensuojaa koskevista oikeuksistasi
                            ja siitä, miten laki suojaa sinua.') }}
            </p>

            <p>{{ aiTrans('Käytämme henkilötietojasi palvelun tarjoamiseen ja parantamiseen. Käyttämällä palvelua hyväksyt tietojen
                            keräämisen ja käytön tämän tietosuojakäytännön mukaisesti.') }}
            </p>
            <h2 class="wp-block-heading">{{ aiTrans('Tulkinta ja määritelmät') }}</h2>
            <h3 class="wp-block-heading">{{ aiTrans('Tulkinta') }}</h3>
            <p>{{ aiTrans('Sanoilla, joiden alkukirjain on kirjoitettu isolla alkukirjaimella, on seuraavin edellytyksin määritelty
                            merkitys. Seuraavilla määritelmillä on sama merkitys riippumatta siitä, esiintyvätkö ne yksikössä vai
                            monikossa.') }}
            </p>
            <h3 class="wp-block-heading">{{ aiTrans('Määritelmät') }}</h3>
            <p>{{ aiTrans('Tässä tietosuojakäytännössä tarkoitetaan:') }}</p>
            <ul>
                <li><strong>{{ aiTrans('Tilillä') }}</strong>
                    {{ aiTrans('tarkoitetaan yksilöllistä tiliä, joka on luotu Sinulle Palvelumme tai sen osien
                                        käyttämiseksi.') }}
                </li>

                <li><strong>{{ aiTrans('Sidosyksiköllä') }}</strong>
                    {{ aiTrans('tarkoitetaan yhteisöä, jolla on määräysvalta, joka on osapuolen
                                        määräysvallassa tai joka on sen kanssa yhteisessä määräysvallassa, kun ”määräysvallalla” tarkoitetaan
                                        vähintään 50 prosentin omistusosuutta osakkeista, osuuksista tai muista arvopapereista, jotka
                                        oikeuttavat äänestämään hallituksen jäsenten valinnassa tai muussa johtavassa asemassa.') }}
                </li>

                <li><strong>{{ aiTrans('Yritys') }}</strong>
                    {{ aiTrans('(tässä sopimuksessa viitataan joko ”Yritys”, ”Me”, ”Me” tai ”Meidän”) tarkoittaa') }}
                    {{ $website_title }}.</li>



                <li><strong>{{ aiTrans('Evästeet') }}</strong>
                    {{ aiTrans('ovat pieniä tiedostoja, jotka verkkosivusto sijoittaa tietokoneellesi,
                                        mobiililaitteeseesi tai muuhun laitteeseesi ja jotka sisältävät muun muassa tietoja selaushistoriastasi
                                        kyseisellä verkkosivustolla.') }}
                </li>



                <li><strong>{{ aiTrans('Maa') }}</strong> {{ aiTrans('viittaa: Cross Street') }}</li>



                <li><strong>{{ aiTrans('Laitteella') }}</strong>{{ aiTrans(' tarkoitetaan mitä tahansa laitetta, jolla voi käyttää palvelua, kuten
                                    tietokonetta, matkapuhelinta tai digitaalista tablettia.') }}
                </li>



                <li><strong>{{ aiTrans('Henkilötiedot') }}</strong>
                    {{ aiTrans('ovat kaikkia tietoja, jotka liittyvät tunnistettuun tai tunnistettavissa
                                        olevaan henkilöön.') }}
                </li>



                <li><strong>{{ aiTrans('Palvelu') }}</strong> {{ aiTrans('tarkoittaa verkkosivustoa.') }}</li>



                <li><strong>{{ aiTrans('Palveluntarjoajalla') }}</strong>
                    {{ aiTrans('tarkoitetaan luonnollista henkilöä tai oikeushenkilöä, joka
                                        käsittelee tietoja yhtiön puolesta. Se viittaa kolmansiin osapuoliin, jotka Yhtiö on palkannut
                                        helpottamaan Palvelun käyttöä, tarjoamaan Palvelua Yhtiön puolesta, suorittamaan Palveluun liittyviä
                                        palveluja tai auttamaan Yhtiötä Palvelun käytön analysoinnissa.') }}
                </li>

                <li><strong>{{ aiTrans('Käyttötiedoilla') }}</strong>
                    {{ aiTrans('tarkoitetaan automaattisesti kerättyjä tietoja, jotka syntyvät joko
                                        Palvelun käytöstä tai itse Palvelun infrastruktuurista (esimerkiksi sivuvierailun kesto).') }}
                </li>

                <li><strong>{{ aiTrans('Verkkosivusto') }}</strong>
                    {{ aiTrans('viittaa osoitteeseen [website_title], johon pääsee osoitteesta', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                    <a href="{{ route('home', $country) }}">{{ $website_title }}</a>.
                </li>

                <li><strong>{{ aiTrans('Sinä') }}</strong>
                    {{ aiTrans('tarkoitat palvelua käyttävää tai käyttävää henkilöä tai yritystä tai muuta
                                        oikeushenkilöä, jonka puolesta kyseinen henkilö käyttää tai käyttää palvelua, soveltuvin osin.') }}
                </li>
            </ul>



            <h2 class="wp-block-heading">{{ aiTrans('Henkilötietojesi kerääminen ja käyttö') }}</h2>



            <h3 class="wp-block-heading">{{ aiTrans('Kerätyt tietotyypit') }}</h3>



            <h4 class="wp-block-heading">{{ aiTrans('Henkilötiedot') }}</h4>



            <p>{{ aiTrans('Kun käytät Palveluamme, saatamme pyytää sinua antamaan meille tiettyjä henkilökohtaisesti tunnistettavia
                            tietoja, joita voidaan käyttää yhteydenottoon tai tunnistamiseen. Henkilökohtaisesti tunnistettavia tietoja
                            voivat olla muun muassa:') }}
            </p>



            <ul>
                <li>{{ aiTrans('Sähköpostiosoite') }}</li>



                <li>{{ aiTrans('Etu- ja sukunimi') }}</li>



                <li>{{ aiTrans('Puhelinnumero') }}</li>



                <li>{{ aiTrans('Käyttötiedot') }}</li>
            </ul>



            <h4 class="wp-block-heading">{{ aiTrans('Käyttötiedot') }}</h4>



            <p>{{ aiTrans('Käyttötietoja kerätään automaattisesti Palvelun käytön yhteydessä.') }}</p>



            <p>{{ aiTrans('Käyttötiedot voivat sisältää tietoja, kuten laitteesi Internet-protokollaosoite (esim. IP-osoite), selaimen
                            tyyppi, selainversio, palvelumme sivut, joilla vierailet, vierailusi kellonaika ja päivämäärä, kyseisillä
                            sivuilla vietetty aika, yksilölliset laitetunnisteet ja muut diagnostiset tiedot.') }}
            </p>



            <p>{{ aiTrans('Kun käytät Palvelua mobiililaitteella tai mobiililaitteen kautta, saatamme kerätä tiettyjä tietoja
                            automaattisesti, mukaan lukien muun muassa käyttämäsi mobiililaitteen tyyppi, mobiililaitteesi yksilöllinen
                            tunniste, mobiililaitteesi IP-osoite, mobiililaitteesi käyttöjärjestelmä, käyttämäsi mobiililaitteen
                            Internet-selaimen tyyppi, yksilölliset laitetunnisteet ja muut diagnostiset tiedot.') }}
            </p>



            <p>{{ aiTrans('Saatamme myös kerätä tietoja, jotka selaimesi lähettää, kun vierailet palvelussamme tai kun käytät palvelua
                            mobiililaitteella tai mobiililaitteen kautta.') }}
            </p>



            <h4 class="wp-block-heading">{{ aiTrans('Seurantateknologiat ja evästeet') }}</h4>



            <p>{{ aiTrans('Käytämme evästeitä ja vastaavia seurantatekniikoita palvelumme toiminnan seuraamiseen ja tiettyjen tietojen
                            tallentamiseen. Seurantateknologioita ovat majakat, tunnisteet ja skriptit, joita käytetään tietojen
                            keräämiseen ja seuraamiseen sekä Palvelumme parantamiseen ja analysointiin. Käyttämiämme tekniikoita voivat
                            olla:') }}
            </p>



            <ul>
                <li><strong>{{ aiTrans('Evästeet tai selaimen evästeet.') }}</strong>
                    {{ aiTrans('Eväste on pieni tiedosto, joka sijoitetaan
                                        laitteeseesi. Voit määrätä selaimesi kieltäytymään kaikista evästeistä tai ilmoittamaan, kun eväste
                                        lähetetään. Jos et kuitenkaan hyväksy evästeitä, et ehkä pysty käyttämään joitakin palvelumme osia.
                                        Ellet ole säätänyt selaimesi asetuksia siten, että se ei hyväksy evästeitä, palvelumme voi käyttää
                                        evästeitä.') }}
                </li>



                <li><strong>{{ aiTrans('Verkkomajakat.') }}</strong>
                    {{ aiTrans('Tietyt palvelumme osiot ja sähköpostiviestimme voivat sisältää pieniä
                                        sähköisiä tiedostoja, niin sanottuja verkkomajakoita (joita kutsutaan myös nimellä clear gif, pixel tag
                                        ja single-pixel gif), joiden avulla Yhtiö voi esimerkiksi laskea kyseisillä sivuilla vierailleet tai
                                        sähköpostiviestin avanneet käyttäjät ja käyttää muita asiaan liittyviä verkkosivuston tilastoja
                                        (esimerkiksi tietyn osion suosion kirjaaminen ja järjestelmän ja palvelimen eheyden tarkistaminen).') }}
                </li>
            </ul>



            <p>{{ aiTrans('Evästeet voivat olla ”pysyviä” tai ”istunto”-evästeitä. Pysyvät evästeet pysyvät tietokoneellasi tai
                            mobiililaitteellasi, kun poistut verkosta, kun taas istuntoevästeet poistetaan heti, kun suljet
                            verkkoselaimesi.') }}
            </p>



            <p>{{ aiTrans('Käytämme sekä istuntoevästejä että pysyviä evästeitä alla mainittuihin tarkoituksiin:') }}</p>



            <ul>
                <li><strong>{{ aiTrans('Välttämättömät / välttämättömät evästeetTyyppi') }}</strong>{{ aiTrans(': Hallinnoija: Tärkeitä evästeitä Tyyppi:
                                    IstuntoevästeetHallinnoija: Tarkoitus: Nämä evästeet ovat välttämättömiä, jotta voit tarjota sinulle
                                    verkkosivuston kautta saatavilla olevia palveluja ja jotta voit käyttää joitakin sen ominaisuuksia. Ne
                                    auttavat todentamaan käyttäjät ja estämään käyttäjätilien vilpillistä käyttöä. Ilman näitä evästeitä
                                    pyytämiäsi palveluita ei voida tarjota, ja käytämme näitä evästeitä vain voidaksemme tarjota sinulle
                                    näitä palveluita.') }}
                </li>



                <li><strong>{{ aiTrans('Evästekäytäntö / -ilmoitus Evästeiden hyväksyminen CookiesType') }}</strong>{{ aiTrans(': Hallinnoija: Tarkoitus:
                                    Nämä evästeet tunnistavat, ovatko käyttäjät hyväksyneet evästeiden käytön verkkosivustolla.') }}
                </li>



                <li><strong>{{ aiTrans('Toiminnallisuus CookiesType') }}</strong>{{ aiTrans(': Hallinnoija: Tekijä: TekijäTyyppi: Pysyvät evästeet
                                    Tarkoitus: Näiden evästeiden avulla voimme muistaa tekemäsi valinnat, kun käytät verkkosivustoa, kuten
                                    kirjautumistietosi tai kieliasetuksesi. Näiden evästeiden tarkoituksena on tarjota sinulle
                                    henkilökohtaisempi käyttökokemus ja välttää se, että sinun tarvitsee syöttää asetuksesi uudelleen joka
                                    kerta, kun käytät verkkosivustoa.') }}
                </li>
            </ul>



            <p>{{ aiTrans('Lisätietoja käyttämistämme evästeistä ja evästeitä koskevista valinnoistasi saat evästekäytännöstämme tai
                            tietosuojakäytäntömme Evästeet-osiosta.') }}
            </p>



            <h3 class="wp-block-heading">{{ aiTrans('Henkilötietojesi käyttö') }}</h3>



            <p>{{ aiTrans('Yhtiö voi käyttää henkilötietoja seuraaviin tarkoituksiin:') }}</p>



            <ul>
                <li><strong>{{ aiTrans('Palvelumme tarjoaminen ja ylläpitäminen') }}</strong>{{ aiTrans(', mukaan lukien palvelumme käytön seuranta.') }}
                </li>



                <li><strong>{{ aiTrans('Tilisi hallinnoimiseksi:') }}</strong>
                    {{ aiTrans('hallinnoidaksesi rekisteröitymistäsi Palvelun käyttäjäksi.
                                        Antamasi henkilötiedot voivat antaa sinulle pääsyn Palvelun eri toimintoihin, jotka ovat käytettävissäsi
                                        rekisteröityneenä käyttäjänä.') }}
                </li>



                <li><strong>{{ aiTrans('Sopimuksen täyttämiseksi:') }}</strong>
                    {{ aiTrans('ostamiasi tuotteita, tuotteita tai palveluita koskevan
                                        ostosopimuksen tai muun kanssamme Palvelun kautta tehdyn sopimuksen laatiminen, noudattaminen ja
                                        toteuttaminen.') }}
                </li>



                <li><strong>{{ aiTrans('Ottaa yhteyttä sinuun:') }}</strong>
                    {{ aiTrans('ottaa sinuun yhteyttä sähköpostitse, puhelimitse,
                                        tekstiviestillä tai muilla vastaavilla sähköisen viestinnän muodoilla, kuten mobiilisovelluksen
                                        push-ilmoituksilla, jotka koskevat toiminnallisuuksiin, tuotteisiin tai sopimuksen kohteena oleviin
                                        palveluihin liittyviä päivityksiä tai informatiivista viestintää, mukaan lukien tietoturvapäivitykset,
                                        kun se on tarpeen tai kohtuullista niiden toteuttamiseksi.') }}
                </li>



                <li><strong>{{ aiTrans('Tarjotaksemme sinulle') }}</strong>
                    {{ aiTrans('uutisia, erikoistarjouksia ja yleistä tietoa muista
                                        tarjoamistamme tavaroista, palveluista ja tapahtumista, jotka ovat samankaltaisia kuin ne, jotka olet jo
                                        ostanut tai joista olet kysynyt, ellet ole päättänyt olla vastaanottamatta tällaisia tietoja.') }}
                </li>



                <li><strong>{{ aiTrans('Pyyntöjesi hallinnoimiseksi:') }}</strong>
                    {{ aiTrans('Pyyntöjesi käsittelemiseksi ja hallinnoimiseksi.') }}</li>



                <li><strong>{{ aiTrans('Yrityssiirtoja varten:') }}</strong>
                    {{ aiTrans('Saatamme käyttää tietojasi arvioidaksemme tai toteuttaaksemme
                                        fuusion, luovutuksen, uudelleenjärjestelyn, uudelleenorganisoinnin, purkamisen tai muun omaisuutemme tai
                                        koko omaisuutemme myynnin tai siirron joko jatkuvana toimintana tai osana konkurssia, selvitystilaa tai
                                        vastaavaa menettelyä, jossa siirrettävien omaisuuserien joukossa on meidän hallussamme olevia Palvelun
                                        käyttäjiä koskevia henkilötietoja.') }}
                </li>



                <li><strong>{{ aiTrans('Muihin tarkoituksiin') }}</strong>{{ aiTrans(': Käytämme tietojasi muihin tarkoituksiin, kuten tietojen
                                    analysointiin, käyttötrendien tunnistamiseen, myynninedistämiskampanjoiden tehokkuuden määrittämiseen
                                    sekä palvelumme, tuotteidemme, palveluidemme, markkinointimme ja käyttökokemuksesi arviointiin ja
                                    parantamiseen.') }}
                </li>
            </ul>



            <p>{{ aiTrans('Voimme jakaa henkilötietojasi seuraavissa tilanteissa:') }}</p>



            <ul>
                <li><strong>{{ aiTrans('Palveluntarjoajien kanssa:') }}</strong>
                    {{ aiTrans('Palveluntarjoajat: Saatamme jakaa henkilökohtaisia tietojasi
                                        palveluntarjoajien kanssa, jotta voimme seurata ja analysoida palvelumme käyttöä ja ottaa sinuun
                                        yhteyttä.') }}
                </li>



                <li><strong>{{ aiTrans('Yrityssiirtoja varten:') }}</strong>
                    {{ aiTrans('Voimme jakaa tai siirtää henkilötietojasi fuusion, yhtiön
                                        omaisuuden myynnin, rahoituksen tai koko liiketoimintamme tai sen osan ostamisen yhteydessä tai sitä
                                        koskevien neuvottelujen aikana toiselle yritykselle.') }}
                </li>



                <li><strong>{{ aiTrans('Kumppaneiden kanssa:') }}</strong>
                    {{ aiTrans('Tällöin edellytämme, että nämä tytäryhtiöt noudattavat tätä
                                        tietosuojakäytäntöä. Sidosyrityksiin kuuluvat emoyhtiömme ja muut tytäryhtiöt, yhteisyrityskumppanit tai
                                        muut yritykset, jotka ovat määräysvallassamme tai jotka ovat yhteisen määräysvallan alla kanssamme.') }}
                </li>



                <li><strong>{{ aiTrans('Liikekumppaneiden kanssa:') }}</strong>
                    {{ aiTrans('Saatamme jakaa tietojasi liikekumppaneidemme kanssa
                                        tarjotaksemme sinulle tiettyjä tuotteita, palveluita tai kampanjoita.') }}
                </li>



                <li><strong>{{ aiTrans('Muiden käyttäjien kanssa:') }}</strong>
                    {{ aiTrans('Kun jaat henkilökohtaisia tietoja tai olet muulla tavoin
                                        vuorovaikutuksessa julkisilla alueilla muiden käyttäjien kanssa, kaikki käyttäjät voivat nähdä nämä
                                        tiedot ja niitä voidaan levittää julkisesti ulkopuolelle.') }}
                </li>



                <li><strong>{{ aiTrans('Sinun suostumuksellasi') }}</strong>:
                    {{ aiTrans('Suostumuksellasi voimme luovuttaa henkilötietojasi mihin
                                        tahansa muuhun tarkoitukseen.') }}
                </li>
            </ul>



            <h3 class="wp-block-heading">{{ aiTrans('Henkilötietojesi säilyttäminen') }}</h3>



            <p>{{ aiTrans('Yhtiö säilyttää henkilötietojasi vain niin kauan kuin se on tarpeen tässä tietosuojakäytännössä esitettyjä
                            tarkoituksia varten. Säilytämme ja käytämme henkilötietojasi siinä määrin kuin on tarpeen lakisääteisten
                            velvoitteidemme noudattamiseksi (esimerkiksi jos meidän on säilytettävä tietojasi sovellettavien lakien
                            noudattamiseksi), riitojen ratkaisemiseksi ja oikeudellisten sopimustemme ja käytäntöjemme
                            täytäntöönpanemiseksi.') }}
            </p>



            <p>{{ aiTrans('Yhtiö säilyttää käyttötietoja myös sisäisiä analyysitarkoituksia varten. Käyttötietoja säilytetään yleensä
                            lyhyemmän ajan, paitsi silloin, kun näitä tietoja käytetään palvelumme turvallisuuden vahvistamiseen tai
                            toiminnallisuuden parantamiseen tai kun olemme lain mukaan velvollisia säilyttämään näitä tietoja pidempään.') }}
            </p>



            <h3 class="wp-block-heading">{{ aiTrans('Henkilötietojesi siirto') }}</h3>



            <p>{{ aiTrans('Tietojasi, mukaan lukien henkilötietoja, käsitellään yhtiön toimistoissa ja muissa paikoissa, joissa
                            käsittelyyn osallistuvat osapuolet sijaitsevat. Se tarkoittaa, että nämä tiedot saatetaan siirtää ja
                            säilyttää tietokoneissa, jotka sijaitsevat osavaltiosi, maakuntasi, maasi tai muun valtion lainkäyttöalueen
                            ulkopuolella, jossa tietosuojalainsäädäntö saattaa poiketa sinun lainkäyttöalueesi lainsäädännöstä.') }}
            </p>



            <p>{{ aiTrans('Suostumuksesi tähän tietosuojakäytäntöön, jota seuraa kyseisten tietojen toimittaminen, merkitsee
                            suostumustasi kyseiseen siirtoon.') }}
            </p>



            <p>{{ aiTrans('Yritys toteuttaa kaikki kohtuudella tarvittavat toimenpiteet varmistaakseen, että tietojasi käsitellään
                            turvallisesti ja tämän tietosuojakäytännön mukaisesti, eikä henkilötietojasi siirretä organisaatioon tai
                            maahan, ellei käytössä ole riittäviä valvontatoimia, mukaan lukien tietojesi ja muiden henkilötietojen
                            turvallisuus.') }}
            </p>



            <h3 class="wp-block-heading">{{ aiTrans('Poista henkilötietosi') }}</h3>



            <p>{{ aiTrans('Sinulla on oikeus poistaa sinusta keräämämme henkilötiedot tai pyytää meitä avustamaan sinua niiden
                            poistamisessa.') }}
            </p>



            <p>{{ aiTrans('Palvelumme saattaa antaa sinulle mahdollisuuden poistaa tiettyjä sinua koskevia tietoja palvelusta.') }}
            </p>



            <p>{{ aiTrans('Voit päivittää, muuttaa tai poistaa tietojasi milloin tahansa kirjautumalla tilillesi, jos sinulla on
                            sellainen, ja menemällä tiliasetukset-osioon, jossa voit hallita henkilökohtaisia tietojasi. Voit myös ottaa
                            meihin yhteyttä pyytääksesi pääsyä meille antamiisi henkilötietoihin, oikaistaksesi tai poistaaksesi ne.') }}
            </p>



            <p>{{ aiTrans('Huomaa kuitenkin, että meidän on ehkä säilytettävä tietyt tiedot, jos meillä on lakisääteinen velvollisuus
                            tai laillinen peruste tehdä niin.') }}
            </p>



            <h3 class="wp-block-heading">{{ aiTrans('Henkilötietojesi luovuttaminen') }}</h3>



            <h4 class="wp-block-heading">{{ aiTrans('Liiketoiminta') }}</h4>



            <p>{{ aiTrans('Jos Yhtiö on mukana sulautumisessa, yrityskaupassa tai omaisuuden myynnissä, henkilötietosi voidaan siirtää.
                            Ilmoitamme asiasta ennen kuin henkilötietojasi siirretään ja niihin aletaan soveltaa erilaista
                            tietosuojakäytäntöä.') }}
            </p>



            <h4 class="wp-block-heading">{{ aiTrans('Lainvalvonta') }}</h4>



            <p>{{ aiTrans('Tietyissä olosuhteissa Yhtiö voi joutua luovuttamaan henkilötietojasi, jos laki tai viranomaisten (esim.
                            tuomioistuimen tai valtion viraston) pätevät pyynnöt sitä edellyttävät.') }}
            </p>



            <h4 class="wp-block-heading">{{ aiTrans('Muut oikeudelliset vaatimukset') }}</h4>



            <p>{{ aiTrans('Yhtiö voi luovuttaa henkilötietojasi, jos se on hyvässä uskossa sitä mieltä, että tällainen toiminta on
                            tarpeen, jotta:') }}
            </p>



            <ul>
                <li>{{ aiTrans('Oikeudellisen velvoitteen noudattaminen') }}</li>



                <li>{{ aiTrans('Suojella ja puolustaa yhtiön oikeuksia tai omaisuutta.') }}</li>



                <li>{{ aiTrans('estää tai tutkia mahdollisia väärinkäytöksiä Palveluun liittyen.') }}</li>



                <li>{{ aiTrans('Palvelun käyttäjien tai yleisön henkilökohtaisen turvallisuuden suojeleminen.') }}</li>



                <li>{{ aiTrans('Suojautua oikeudelliselta vastuulta') }}</li>
            </ul>



            <h3 class="wp-block-heading">{{ aiTrans('Henkilötietojesi turvallisuus') }}</h3>



            <p>{{ aiTrans('Henkilökohtaisten tietojesi turvallisuus on meille tärkeää, mutta muista, että mikään internetin välityksellä
                            tapahtuva siirtomenetelmä tai sähköinen tallennusmenetelmä ei ole 100-prosenttisen turvallinen. Vaikka
                            pyrimme käyttämään kaupallisesti hyväksyttäviä keinoja henkilötietojesi suojaamiseksi, emme voi taata niiden
                            ehdotonta turvallisuutta.') }}
            </p>



            <h2 class="wp-block-heading">{{ aiTrans('Lasten yksityisyys') }}</h2>



            <p>{{ aiTrans('Palvelumme ei ole tarkoitettu alle 13-vuotiaille. Emme tietoisesti kerää henkilökohtaisesti tunnistettavia
                            tietoja alle 13-vuotiailta. Jos olet vanhempi tai huoltaja ja tiedät, että lapsesi on antanut meille
                            henkilötietoja, ota meihin yhteyttä. Jos saamme tietää, että olemme keränneet henkilötietoja alle
                            13-vuotiailta ilman vanhempien suostumusta, ryhdymme toimiin poistaaksemme kyseiset tiedot palvelimiltamme.') }}
            </p>



            <p>{{ aiTrans('Jos joudumme käyttämään suostumusta tietojesi käsittelyn oikeusperusteena ja maasi edellyttää vanhemman
                            suostumusta, saatamme vaatia vanhemman suostumuksen ennen kuin keräämme ja käytämme kyseisiä tietoja.') }}
            </p>



            <h2 class="wp-block-heading">{{ aiTrans('Linkit muille verkkosivustoille') }}</h2>



            <p>{{ aiTrans('Palvelumme voi sisältää linkkejä muille verkkosivustoille, joita me emme ylläpidä. Jos napsautat kolmannen
                            osapuolen linkkiä, sinut ohjataan kyseisen kolmannen osapuolen sivustolle. Suosittelemme, että tutustut
                            jokaisen vierailemasi sivuston tietosuojakäytäntöön.') }}
            </p>



            <p>{{ aiTrans('Emme voi valvoa emmekä ota vastuuta kolmansien osapuolten sivustojen tai palveluiden sisällöstä,
                            tietosuojakäytännöistä tai käytännöistä.') }}
            </p>



            <h2 class="wp-block-heading">{{ aiTrans('Muutokset tähän tietosuojakäytäntöön') }}</h2>



            <p>{{ aiTrans('Saatamme päivittää tietosuojakäytäntöämme aika ajoin. Ilmoitamme sinulle kaikista muutoksista julkaisemalla
                            uuden tietosuojakäytännön tällä sivulla.') }}
            </p>



            <p>{{ aiTrans('Ilmoitamme siitä sinulle sähköpostitse ja/tai näkyvästi palvelussamme ennen muutoksen voimaantuloa ja
                            päivitämme tämän tietosuojakäytännön yläosassa olevan ”Viimeksi päivitetty”-päivämäärän.') }}
            </p>



            <p>{{ aiTrans('Sinua kehotetaan tarkistamaan tämä tietosuojakäytäntö säännöllisesti mahdollisten muutosten varalta. Tähän
                            tietosuojakäytäntöön tehdyt muutokset tulevat voimaan, kun ne julkaistaan tällä sivulla.') }}
            </p>



            <h2 class="wp-block-heading">{{ aiTrans('Ota yhteyttä') }}</h2>



            <p>{{ aiTrans('Jos sinulla on kysyttävää tästä tietosuojakäytännöstä, voit ottaa meihin yhteyttä:') }}</p>





        </div>
    </section>
@endsection
