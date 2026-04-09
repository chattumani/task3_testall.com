@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title | Politiky zabezpečenia osobných údajov" }}</title>
    <meta name="description" content="{{ "Podrobný pohľad na to, ako $website_title chráni vaše osobné informácie. Dozviete sa o našich politikách a opatreniach na zvýšenie bezpečnosti vašich údajov." }}" />
@endpush
@section('content')
<div class="container page-inner pt-5">
    <h1>{{ aiTrans('Zásady ochrany osobných údajov') }}</h1>
    <main>
        <p><span class="b">{{ aiTrans('Poskytovateľ') }}</span> {{ aiTrans('("my", "my", alebo "naše") prevádzkuje') }}
            <span class="u">{{$website_title}}</span>
            {{ aiTrans('webovú stránku (ďalej len “Služba”).') }}</p>
        <p>{{ aiTrans('Táto stránka vás informuje o našich zásadách týkajúcich sa zhromažďovania, používania a zverejňovania osobných údajov pri používaní našej Služby a o voľbách, ktoré máte v súvislosti s týmito údajmi.') }}
        </p>
        <p>{{ aiTrans('Táto stránka vás informuje o našich zásadách týkajúcich sa zhromažďovania, používania a zverejňovania osobných údajov pri používaní našej Služby a o voľbách, ktoré máte v súvislosti s týmito údajmi.') }}
        </p>
        <p>{{ aiTrans('My,') }} <a href="{{ route('home', $country) }}"> {{ $website_title }}</a>,
            {{ aiTrans('používame vaše údaje na poskytovanie a zlepšovanie Služby. Používaním Služby súhlasíte so zhromažďovaním a používaním informácií v súlade s touto politikou. Pokiaľ nie je inak definované v tejto Zásade ochrany osobných údajov, pojmy použité v tejto Zásade ochrany osobných údajov majú rovnaké významy ako v našich Podmienkach a dohodách, dostupných z') }}
            <span class="u">{{$website_title}}</span></p>
        <div id="toc_container" class="no_bullets">
            <ul class="toc_list">
                <ul>
                    <li>
                        <ul>
                            <li><a href="#Definície"><span class="toc_number toc_depth_3">0.0.1</span>
                                    {{ aiTrans('Definície') }}</a>
                                <ul>
                                    <li><a href="#Služba"><span class="toc_number toc_depth_4">0.0.1.1</span>
                                            {{ aiTrans('Služba') }}</a></li>
                                </ul>
                            </li>
                            <li><a href="#Osobné_údaje"><span class="toc_number toc_depth_3">0.0.2</span>
                                    {{ aiTrans('Osobné údaje') }}</a></li>
                            <li><a href="#Údaje_o_používaní"><span class="toc_number toc_depth_3">0.0.3</span>
                                    {{ aiTrans('Údaje o používaní') }}</a></li>
                            <li><a href="#Cookies"><span class="toc_number toc_depth_3">0.0.4</span>
                                    {{ aiTrans('Cookies') }}</a></li>
                            <li><a href="#Správca_údajov"><span class="toc_number toc_depth_3">0.0.5</span>
                                    {{ aiTrans('Správca údajov') }}</a></li>
                            <li><a href="#Spracovatelia_údajov_alebo_poskytovatelia_služieb"><span
                                        class="toc_number toc_depth_3">0.0.6</span>
                                    {{ aiTrans('Spracovatelia údajov (alebo poskytovatelia služieb)') }}</a></li>
                            <li><a href="#Subjekt_údajov_alebo_používateľ"><span class="toc_number toc_depth_3">0.0.7</span>
                                    {{ aiTrans('Subjekt údajov (alebo používateľ)') }}</a></li>
                        </ul>
                    </li>
                </ul>
                <li><a href="#Zhromažďovanie_a_používanie_údajov"><span class="toc_number toc_depth_1">1</span>
                        {{ aiTrans('Zhromažďovanie a používanie údajov') }}</a>
                    <ul>
                        <li>
                            <ul>
                                <li><a href="#Typy_zbieraných_údajov"><span class="toc_number toc_depth_3">1.0.1</span>
                                        {{ aiTrans('Typy zbieraných údajov') }}</a></li>
                                <li><a href="#Osobné_údaje-2"><span class="toc_number toc_depth_3">1.0.2</span>
                                        {{ aiTrans('Osobné údaje') }}</a></li>
                                <li><a href="#Údaje_o_používaní-2"><span class="toc_number toc_depth_3">1.0.3</span>
                                        {{ aiTrans('Údaje o používaní') }}</a></li>
                                <li><a href="#Súbory_cookie_údajov"><span class="toc_number toc_depth_3">1.0.4</span>
                                        {{ aiTrans('Súbory cookie údajov') }}</a></li>
                                <li><a href="#Používanie_údajov"><span class="toc_number toc_depth_3">1.0.5</span>
                                        {{ aiTrans('Používanie údajov') }}</a></li>
                                <li><a
                                        href="#Právny_základ_na_spracovanie_osobných_údajov_pod_general_data_protection_regulation_gdpr"><span
                                            class="toc_number toc_depth_3">1.0.6</span>
                                        {{ aiTrans('Právny základ na spracovanie osobných údajov pod Všeobecným nariadením o ochrane údajov (GDPR)') }}</a>
                                </li>
                                <li><a href="#Zachovávanie_údajov"><span class="toc_number toc_depth_3">1.0.7</span>
                                        {{ aiTrans('Zachovávanie údajov') }}</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li><a href="#Prenos_údajov"><span class="toc_number toc_depth_1">2</span>
                        {{ aiTrans('Prenos údajov') }}</a>
                    <ul>
                        <li>
                            <ul>
                                <li><a href="#Zverejnenie_údajov"><span class="toc_number toc_depth_3">2.0.1</span>
                                        {{ aiTrans('Zverejnenie údajov') }}
                                        <ul>
                                            <li><a href="#Obchodná_transakcia"><span
                                                        class="toc_number toc_depth_4">2.0.1.1</span>
                                                    {{ aiTrans('Obchodná transakcia') }}</a></li>
                                        </ul>
                                </li>
                                <li><a href="#Právne_podmienky"><span class="toc_number toc_depth_3">2.0.2</span>
                                        {{ aiTrans('Právne podmienky') }}</a></li>
                                <li><a href="#Bezpečnosť_údajov"><span class="toc_number toc_depth_3">2.0.3</span>
                                        {{ aiTrans('Bezpečnosť údajov') }}</a></li>
                                <li><a
                                        href="#Vaše_práva_na_ochranu_údajov_pod_general_data_protection_regulation_gdpr"><span
                                            class="toc_number toc_depth_3">2.0.4</span>
                                        {{ aiTrans('Vaše práva na ochranu údajov pod Všeobecným nariadením o ochrane údajov (GDPR)') }}</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li><a href="#Poskytovatelia_služieb"><span class="toc_number toc_depth_1">3</span>
                        {{ aiTrans('Poskytovatelia služieb') }}</a>
                    <ul>
                        <li>
                            <ul>
                                <li><a href="#Analytika"><span class="toc_number toc_depth_3">3.0.1</span>
                                        {{ aiTrans('Analytika') }}</a></li>
                                <li><a href="#Reklama"><span class="toc_number toc_depth_3">3.0.2</span>
                                        {{ aiTrans('Reklama') }}</a></li>
                                <li><a href="#Behavioral_Remarketing"><span class="toc_number toc_depth_3">3.0.3</span>
                                        {{ aiTrans('Behavioral Remarketing') }}</a></li>
                                <li><a href="#Odkazy_na_iné_stránky"><span class="toc_number toc_depth_3">3.0.4</span>
                                        {{ aiTrans('Odkazy na iné stránky') }}</a></li>
                                <li><a href="#Ochrana_detí"><span class="toc_number toc_depth_3">3.0.5</span>
                                        {{ aiTrans('Ochrana detí') }}</a></li>
                                <li><a href="#Zmeny_v_týchto_zásadách_o_ochrane_osobných_údajov"><span
                                            class="toc_number toc_depth_3">3.0.6</span>
                                        {{ aiTrans('Zmeny v týchto zásadách o ochrane osobných údajov') }}</a></li>
                                <li><a href="#Kontaktujte_nás"><span class="toc_number toc_depth_3">3.0.7</span>
                                        {{ aiTrans('Kontaktujte nás') }}</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
        <h4><span id="Definície">{{ aiTrans('Definície') }}</span></h4>
        <h5><span id="Služba">{{ aiTrans('Služba') }}</span></h5>
        <p>{{ aiTrans('Služba je') }} <span class="u">{{$website_title}}</span>
            {{ aiTrans('webová stránka prevádzkovaná') }} <span class="b">{{ aiTrans('Poskytovateľ') }}</span></p>
        <h4><span id="Osobné_údaje">{{ aiTrans('Osobné údaje') }}</span></h4>
        <p>{{ aiTrans('Osobné údaje znamenajú údaje o žijúcej osobe, ktorú je možné identifikovať z týchto údajov (alebo z týchto a ďalších informácií buď v našom vlastníctve alebo pravdepodobne prichádzajúcich do nášho vlastníctva).') }}
        </p>
        <h4><span id="Údaje_o_používaní">{{ aiTrans('Údaje o používaní') }}</span></h4>
        <p>{{ aiTrans('Údaje o používaní sú údaje zhromaždené automaticky, buď generované používaním Služby alebo z infraštruktúry Služby samotnej (napríklad, trvanie návštevy stránky).') }}
        </p>
        <h4><span id="Cookies">{{ aiTrans('Cookies') }}</span></h4>
        <p>{{ aiTrans('Cookies sú malé kúsky údajov uložené na vašom zariadení (počítači alebo mobilnom zariadení).') }}</p>
        <h4><span id="Správca_údajov">{{ aiTrans('Správca údajov') }}</span></h4>
        <p>{{ aiTrans('Správca údajov znamená fyzickú alebo právnickú osobu, ktorá (buď samostatne, alebo spoločne s inými osobami) určuje účely, na ktoré a spôsob, akým sa akékoľvek osobné informácie spracúvajú, alebo sa majú spracúvať. Pre účely tejto Zásady ochrany osobných údajov sme správcom vašich osobných údajov.') }}
        </p>
        <h4><span
                id="Spracovatelia_údajov_alebo_poskytovatelia_služieb">{{ aiTrans('Spracovatelia údajov (alebo poskytovatelia služieb)') }}</span>
        </h4>
        <p>{{ aiTrans('Spracovateľ údajov (alebo poskytovateľ služieb) znamená akúkoľvek fyzickú alebo právnickú osobu, ktorá spracováva údaje v mene správcu údajov. Môžeme využívať služby rôznych poskytovateľov služieb na efektívnejšie spracovanie vašich údajov.') }}
        </p>
        <h4><span id="Subjekt_údajov_alebo_používateľ">{{ aiTrans('Subjekt údajov (alebo používateľ)') }}</span></h4>
        <p>{{ aiTrans('Subjekt údajov je akákoľvek žijúca osoba, ktorá používa našu Službu a je predmetom osobných údajov.') }}
        </p>
        <h2><span id="Zhromažďovanie_a_používanie_údajov">{{ aiTrans('Zhromažďovanie a používanie údajov') }}</span></h2>
        <p>{{ aiTrans('Zhromažďujeme niekoľko rôznych typov informácií na rôzne účely, aby sme vám mohli poskytovať a zlepšovať našu Službu.') }}
        </p>
        <h4><span id="Typy_zbieraných_údajov">{{ aiTrans('Typy zbieraných údajov') }}</span></h4>
        <h4><span id="Osobné_údaje-2">{{ aiTrans('Osobné údaje') }}</span></h4>
        <p>{{ aiTrans('Pri používaní našej Služby môžeme požiadať, aby ste nám poskytli určité osobne identifikovateľné informácie, ktoré môžu byť použité na kontaktovanie alebo identifikovanie vás (“Osobné údaje”). Osobne identifikovateľné informácie môžu zahŕňať, ale nie sú obmedzené na:') }}
        </p>
        <ul>
            <li>{{ aiTrans('Emailová adresa') }}</li>
            <li>{{ aiTrans('Meno a priezvisko') }}</li>
            <li>{{ aiTrans('Telefónne číslo') }}</li>
            <li>{{ aiTrans('Adresa, štát, provincia, PSČ, mesto') }}</li>
            <li>{{ aiTrans('Cookies a údaje o používaní') }}</li>
        </ul>
        <p>{{ aiTrans('Môžeme použiť vaše osobné údaje na kontaktovanie vás s newslettermi, marketingovými alebo propagačnými materiálmi a inými informáciami, ktoré by vás mohli zaujímať. Môžete sa odhlásiť z prijímania akýchkoľvek alebo všetkých týchto komunikácií od nás sledovaním odkazu na odhlásenie alebo pokynov uvedených v akomkoľvek e-maile, ktorý posielame, alebo kontaktovaním nás.') }}
        </p>
        <h4><span id="Údaje_o_používaní-2">{{ aiTrans('Údaje o používaní') }}</span></h4>
        <p>{{ aiTrans('Môžeme tiež zhromažďovať informácie o tom, ako sa Služba pristupuje a používa (“Údaje o používaní”). Tieto Údaje o používaní môžu zahŕňať informácie, ako je Internetový protokol (IP) adresa vášho počítača, typ prehliadača, verzia prehliadača, stránky našej Služby, ktoré navštívite, čas a dátum vašej návštevy, čas strávený na týchto stránkach, jedinečné identifikátory zariadení a ďalšie diagnostické údaje.') }}
        </p>
        <h4><span id="Súbory_cookie_údajov">{{ aiTrans('Súbory cookie údajov') }}</span></h4>
        <p>{{ aiTrans('Používame cookies a podobné sledovacie technológie na sledovanie aktivity na našej Službe a uchovávanie určitých informácií.') }}
        </p>
        <p>{{ aiTrans('Cookies sú súbory s malým množstvom údajov, ktoré môžu obsahovať anonymný jedinečný identifikátor. Cookies sú odosielané do vašej prehliadača z webovej stránky a uložené na vašom zariadení. Sledovacie technológie zahŕňajú aj svetlá, značky a skripty na zhromažďovanie a sledovanie informácií a na zlepšenie a analýzu našej Služby.') }}
        </p>
        <p>{{ aiTrans('Môžete inštruovať svoju prehliadač, aby odmietol všetky cookies alebo na to, aby indikoval, keď sa cookie odosiela. Avšak, ak neprijmete cookies, nemusíte byť schopní používať niektoré časti našej Služby.') }}
        </p>
        <p>{{ aiTrans('Príklady cookies, ktoré používame:') }}</p>
        <ul>
            <li><strong>{{ aiTrans('Cookies relácie.') }}</strong>
                {{ aiTrans('Používame cookies relácie na prevádzkovanie našej Služby.') }}</li>
            <li><strong>{{ aiTrans('Preferenčné cookies.') }}</strong>
                {{ aiTrans('Používame preferenčné cookies na zapamätanie si vašich preferencií a rôznych nastavení.') }}</li>
            <li><strong>{{ aiTrans('Bezpečnostné cookies.') }}</strong>
                {{ aiTrans('Používame bezpečnostné cookies na bezpečnostné účely.') }}</li>
            <li><strong>{{ aiTrans('Reklamné cookies.') }}</strong>
                {{ aiTrans('Reklamné cookies sú používané na zobrazovanie reklám, ktoré môžu byť relevantné pre vás a vaše záujmy.') }}
            </li>
        </ul>
        <h4><span id="Používanie_údajov">{{ aiTrans('Používanie údajov') }}</span></h4>
        <p><span class="b">{{ aiTrans('Poskytovateľ') }}</span>
            {{ aiTrans('používa zhromaždené údaje na rôzne účely:') }}</p>
        <ul>
            <li>{{ aiTrans('Na poskytovanie a udržanie našej Služby') }}</li>
            <li>{{ aiTrans('Na upozornenie vás na zmeny našej Služby') }}</li>
            <li>{{ aiTrans('Aby sme vám umožnili zúčastniť sa interaktívnych funkcií našej Služby, keď sa rozhodnete tak urobiť') }}
            </li>
            <li>{{ aiTrans('Na poskytovanie zákazníckej podpory') }}</li>
            <li>{{ aiTrans('Na zhromažďovanie analýz alebo cenných informácií, aby sme mohli zlepšiť našu Službu') }}</li>
            <li>{{ aiTrans('Na monitorovanie používania našej Služby') }}</li>
            <li>{{ aiTrans('Na detekciu, prevenciu a riešenie technických problémov') }}</li>
            <li>{{ aiTrans('Na poskytovanie noviniek, špeciálnych ponúk a všeobecných informácií o iných tovaroch, službách a udalostiach, ktoré ponúkame, ktoré sú podobné tým, ktoré ste už zakúpili alebo sa o ne informovali, pokiaľ ste sa nerozhodli tieto informácie nedostávať') }}
            </li>
        </ul>
        <h4><span
                id="Právny_základ_na_spracovanie_osobných_údajov_pod_general_data_protection_regulation_gdpr">{{ aiTrans('Právny základ na spracovanie osobných údajov pod Všeobecným nariadením o ochrane údajov (GDPR)') }}</span>
        </h4>
        <p>{{ aiTrans('Ak ste z Európskeho hospodárskeho priestoru (EHP),') }} <span
                class="b">{{ aiTrans('Poskytovateľ') }}</span>
            {{ aiTrans('právny základ na zhromažďovanie a používanie osobných informácií popísaných v tejto Zásade ochrany osobných údajov závisí od osobných údajov, ktoré zhromažďujeme a od konkrétneho kontextu, v ktorom ich zhromažďujeme.') }}
        </p>
        <p><span class="b">{{ aiTrans('Poskytovateľ') }}</span>
            {{ aiTrans('môže spracovať vaše osobné údaje, pretože:') }}</p>
        <ul>
            <li>{{ aiTrans('Musíme splniť zmluvu s vami') }}</li>
            <li>{{ aiTrans('Dali ste nám povolenie tak urobiť') }}</li>
            <li>{{ aiTrans('Spracovanie je v našich oprávnených záujmoch a nie je prekročené vašimi právami') }}
            </li>
            <li>{{ aiTrans('Aby sme dodržali zákon') }}</li>
        </ul>
        <h4><span id="Zachovávanie_údajov">{{ aiTrans('Zachovávanie údajov') }}</span></h4>
        <p><span class="b">{{ aiTrans('Poskytovateľ') }}</span>
            {{ aiTrans('bude uchovávať vaše osobné údaje len po dobu, ktorá je potrebná na účely uvedené v tejto Zásade ochrany osobných údajov. Vaše osobné údaje budeme uchovávať a používať do takej miery, do akej je potrebné dodržať naše právne povinnosti (napríklad, ak sme povinní uchovávať vaše údaje na dodržiavanie platných zákonov), riešiť spory a vynucovať naše právne dohody a politiky.') }}
        </p>
        <p><span class="b">{{ aiTrans('Poskytovateľ') }}</span>
            {{ aiTrans('bude tiež uchovávať údaje o používaní na interné analýzy. Údaje o používaní sú zvyčajne uchovávané na kratšiu dobu, pokiaľ nie sú tieto údaje použité na posilnenie bezpečnosti alebo zlepšenie funkčnosti našej Služby, alebo sme právne povinní uchovávať tieto údaje dlhšie časové obdobia.') }}
        </p>
        <h2><span id="Prenos_údajov">{{ aiTrans('Prenos údajov') }}</span></h2>
        <p>{{ aiTrans('Vaše informácie, vrátane osobných údajov, môžu byť prenesené na - a udržiavané na - počítačoch nachádzajúcich sa mimo vášho štátu, provincie, krajiny alebo inej vládnej jurisdikcie, kde sa právne predpisy o ochrane údajov môžu líšiť od tých vo vašej jurisdikcii.') }}
        </p>
        <p>{{ aiTrans('Ak sa nachádzate mimo Bulharska a rozhodnete sa nám poskytnúť informácie, berte na vedomie, že prenášame údaje, vrátane osobných údajov, do Bulharska a spracovávame ich tam.') }}
        </p>
        <p>{{ aiTrans('Váš súhlas s touto Zásadou ochrany osobných údajov následovaný vaším predložením takýchto informácií predstavuje váš súhlas s týmto prenosom.') }}
        </p>
        <p><span class="b">{{ aiTrans('Poskytovateľ') }}</span>
            {{ aiTrans('prijme všetky kroky, ktoré sú rozumne potrebné na zabezpečenie toho, aby sa vaše údaje spracúvali bezpečne a v súlade s touto Zásadou ochrany osobných údajov a k žiadnemu prenosu vašich osobných údajov nedôjde do organizácie alebo krajiny, pokiaľ nie sú na mieste adekvátne kontroly vrátane zabezpečenia vašich údajov a iných osobných informácií.') }}
        </p>
        <h4><span id="Zverejnenie_údajov">{{ aiTrans('Zverejnenie údajov') }}</span></h4>
        <h5><span id="Obchodná_transakcia">{{ aiTrans('Obchodná transakcia') }}</span></h5>
        <p>{{ aiTrans('Ak') }} <span class="b">{{ aiTrans('Poskytovateľ') }}</span>
            {{ aiTrans('je zapojený do fúzie, akvizície alebo predaja aktív, vaše osobné údaje môžu byť prenesené. Poskytneme vám oznámenie predtým, než budú vaše osobné údaje prenesené a podliehať inej Zásade ochrany osobných údajov.') }}
        </p>
        <h4><span id="Právne_podmienky">{{ aiTrans('Právne podmienky') }}</span></h4>
        <p><span class="b">{{ aiTrans('Poskytovateľ') }}</span>
            {{ aiTrans('môže zverejniť vaše osobné údaje v dobrej viere s presvedčením, že takýto krok je nevyhnutný na:') }}
        </p>
        <ul>
            <li>{{ aiTrans('Na dodržiavanie právnej povinnosti') }}</li>
            <li>{{ aiTrans('Na ochranu a obranu práv alebo majetku') }} <span
                    class="b">{{ aiTrans('Poskytovateľ') }}</span></li>
            <li>{{ aiTrans('Na prevenciu alebo vyšetrenie možného nesprávneho konania v súvislosti so Službou') }}</li>
            <li>{{ aiTrans('Na ochranu osobnej bezpečnosti používateľov Služby alebo verejnosti') }}</li>
            <li>{{ aiTrans('Na ochranu pred právnymi povinnosťami') }}</li>
        </ul>
        <h4><span id="Bezpečnosť_údajov">{{ aiTrans('Bezpečnosť údajov') }}</span></h4>
        <p>{{ aiTrans('Bezpečnosť vašich údajov je pre nás dôležitá, ale pamätajte, že žiadna metóda prenosu cez Internet alebo metóda elektronického ukladania nie je 100% zabezpečená. Hoci sa snažíme používať komerčne akceptovateľné prostriedky na ochranu vašich osobných údajov, nemôžeme zaručiť ich absolútnu bezpečnosť.') }}
        </p>
        <h4><span
                id="Vaše_práva_na_ochranu_údajov_pod_general_data_protection_regulation_gdpr">{{ aiTrans('Vaše práva na ochranu údajov pod Všeobecným nariadením o ochrane údajov (GDPR)') }}</span>
        </h4>
        <p>{{ aiTrans('Ak ste obyvateľom Európskeho hospodárskeho priestoru (EHP), máte určité práva na ochranu údajov.') }}
            <span class="b">{{ aiTrans('Poskytovateľ') }}</span>
            {{ aiTrans('má v úmysle prijať rozumné kroky, aby vám umožnil opraviť, zmeniť, odstrániť alebo obmedziť používanie vašich osobných údajov.') }}
        </p>
        <p>{{ aiTrans('Ak si prajete byť informovaní o tom, aké osobné údaje máme o vás a ak si prajete, aby boli odstránené z našich systémov, prosím kontaktujte nás.') }}
        </p>
        <p>{{ aiTrans('V určitých okolnostiach máte nasledujúce práva na ochranu údajov:') }}</p>
        <p><strong>{{ aiTrans('Právo na prístup, aktualizáciu alebo vymazanie informácií, ktoré máme o vás.') }}</strong>
            {{ aiTrans('Kedykoľvek je to možné, môžete priamo v sekcii nastavení svojho účtu prístupovať, aktualizovať alebo požiadať o vymazanie svojich osobných údajov. Ak nie ste schopní vykonať tieto akcie sami, kontaktujte nás, aby sme vám pomohli.') }}<br>
            <strong>{{ aiTrans('Právo na opravu.') }}</strong>
            {{ aiTrans('Máte právo mať svoje informácie opravené, ak sú tieto informácie nepresné alebo neúplné.') }}<br>
            <strong>{{ aiTrans('Právo na námietku.') }}</strong>
            {{ aiTrans('Máte právo namietať voči nášmu spracovaniu vašich osobných údajov.') }}<br>
            <strong>{{ aiTrans('Právo na obmedzenie.') }}</strong>
            {{ aiTrans('Máte právo požadovať, aby sme obmedzili spracovanie vašich osobných informácií.') }}<br>
            <strong>{{ aiTrans('Právo na prenosnosť údajov.') }}</strong>
            {{ aiTrans('Máte právo, aby vám bola poskytnutá kópia informácií, ktoré máme o vás v štruktúrovanom, strojovo čitateľnom a bežne používanom formáte.') }}<br>
            <strong>{{ aiTrans('Právo na odvolanie súhlasu.') }}</strong>
            {{ aiTrans('Máte tiež právo odvolať svoj súhlas kedykoľvek, keď') }} <span
                class="b">{{ aiTrans('Poskytovateľ') }}</span>
            {{ aiTrans('sa spoliehal na váš súhlas na spracovanie vašich osobných informácií.') }}</p>
        <p>{{ aiTrans('Upozorňujeme, že môžeme požiadať o overenie vašej identity pred odpovedaním na takéto žiadosti.') }}
        </p>
        <p>{{ aiTrans('Máte právo sťažovať sa na Úrad na ochranu údajov ohľadom nášho zhromažďovania a používania vašich osobných údajov. Pre viac informácií prosím kontaktujte svoj miestny úrad na ochranu údajov v EHP.') }}
        </p>
        <h2><span id="Poskytovatelia_služieb">{{ aiTrans('Poskytovatelia služieb') }}</span></h2>
        <p>{{ aiTrans('Môžeme zamestnávať tretie strany a jednotlivcov na uľahčenie našej Služby (“Poskytovatelia služieb”), na poskytovanie Služby v našom mene, na vykonávanie službami súvisiacich služieb alebo na pomoc pri analýze, ako sa naša Služba používa.') }}
        </p>
        <p>{{ aiTrans('Títo tretí poskytovatelia majú prístup k vašim osobným údajom len na vykonávanie týchto úloh v našom mene a sú povinní ich nezverejniť ani nepoužívať na iné účely.') }}
        </p>
        <h4><span id="Analytika">{{ aiTrans('Analytika') }}</span></h4>
        <p>{{ aiTrans('Môžeme použiť poskytovateľov služieb tretích strán na sledovanie a analýzu používania našej Služby.') }}
        </p>
        <p><strong>{{ aiTrans('Google Analytics') }}</strong><br>
            {{ aiTrans('Google Analytics je služba webovej analytiky ponúkaná spoločnosťou Google, ktorá sleduje a hlási návštevnosť webových stránok. Google používa zhromaždené údaje na sledovanie a monitorovanie používania našej Služby. Tieto údaje sú zdieľané s inými službami Google. Google môže použiť zhromaždené údaje na kontextualizáciu a personalizáciu reklám vo vlastnej reklamnej sieti. Môžete sa odhlásiť z toho, aby ste mali svoju aktivitu na Službe k dispozícii spoločnosti Google Analytics, nainštalovaním doplnku prehliadača na odhlásenie Google Analytics. Doplnok zabraňuje skriptu Google Analytics (ga.js, analytics.js a dc.js) zdieľať informácie so spoločnosťou Google Analytics o návštevnosti. Pre viac informácií o praktikách ochrany súkromia spoločnosti Google navštívte webovú stránku podmienok ochrany súkromia Google:') }}
            <a href="{{ route('home', $country) }}" target="_blank"
                rel="noopener">{{ aiTrans('http://www.google.com/intl/en/policies/privacy/') }}</a></p>
        <h4><span id="Reklama">{{ aiTrans('Reklama') }}</span></h4>
        <p>{{ aiTrans('Môžeme použiť poskytovateľov služieb tretích strán na zobrazovanie reklám, aby sme vám pomohli podporiť a udržiavať našu Službu.') }}
        </p>
        <p><strong>{{ aiTrans('Súbor cookie Google AdSense DoubleClick') }}</strong><br>
            {{ aiTrans('Google, ako tretí poskytovateľ, používa cookies na zobrazovanie reklám na našej Službe. Použitie súboru cookie DoubleClick spoločnosťou Google umožňuje jej a jej partnerom zobrazovať reklamy našim používateľom na základe ich návštevy našej Služby alebo iných webových stránok na Internete. Môžete sa odhlásiť z používania súboru cookie DoubleClick pre reklamu založenú na záujmoch návštevou webovej stránky nastavení reklamy Google:') }}
            <a href="{{ route('home', $country) }}" target="_blank"
                rel="noopener">http://www.google.com/ads/preferences</a></p>
        <h4><span id="Behavioral_Remarketing">{{ aiTrans('Behavioral Remarketing') }}</span></h4>
        <p><span class="b">{{ aiTrans('Poskytovateľ') }}</span>
            {{ aiTrans('používa remarketingové služby na inzerovanie na webových stránkach tretích strán po tom, ako ste navštívili našu Službu. My a naši dodávatelia tretích strán používame cookies na informovanie, optimalizáciu a poskytovanie reklám na základe vašich predchádzajúcich návštev našej Služby.') }}
        </p>
        <p><strong>{{ aiTrans('Google AdWords') }}</strong><br>
            {{ aiTrans('Služba remarketingu Google AdWords je poskytovaná spoločnosťou Google Inc. Môžete sa odhlásiť z Google Analytics pre reklamu Display a prispôsobiť reklamy Google Display Network navštívením stránky nastavení reklamy Google:') }}
            <a href="http://www.google.com/settings/ads" target="_blank"
                rel="noopener">{{ aiTrans('http://www.google.com/settings/ads') }}</a>
            {{ aiTrans('Google tiež odporúča nainštalovať doplnok prehliadača na odhlásenie Google Analytics –') }} <a
                href="https://tools.google.com/dlpage/gaoptout" target="_blank"
                rel="noopener">https://tools.google.com/dlpage/gaoptout</a> –
            {{ aiTrans('pre váš webový prehliadač. Doplnok prehliadača na odhlásenie Google Analytics poskytuje návštevníkom schopnosť zabrániť zhromažďovaniu a používaniu svojich údajov spoločnosťou Google Analytics. Pre viac informácií o praktikách ochrany súkromia spoločnosti Google navštívte webovú stránku podmienok ochrany súkromia Google:') }}
            <a href="https://www.google.com/intl/en/policies/privacy/" target="_blank"
                rel="noopener">http://www.google.com/intl/en/policies/privacy</a></p>
        <p><strong>{{ aiTrans('Facebook') }}</strong><br>
            {{ aiTrans('Služba remarketingu Facebook je poskytovaná spoločnosťou Facebook Inc. Môžete sa dozvedieť viac o reklame založenej na záujmoch od Facebooku navštívením tejto stránky:') }}
            <a href="{{ route('home', $country) }}" target="_blank"
                rel="noopener">{{ route('home', $country) }}</a>
            {{ aiTrans('Aby ste sa odhlásili z reklám založených na záujmoch Facebooku, postupujte podľa týchto pokynov od Facebooku:') }} <a
                href="{{ route('home', $country) }}" target="_blank"
                rel="noopener">{{ aiTrans('https://www.facebook.com/help/568137493302217') }}</a>
            {{ aiTrans('Facebook dodržiava Samoregulované zásady pre online behaviorálnu reklamu, ktoré stanovila Digitálna reklamná aliancia. Môžete sa tiež odhlásiť z Facebooku a ďalších zapojených spoločností prostredníctvom Digitálnej reklamnej aliancie v USA') }}
            ,
            {{ aiTrans('Digitálnej reklamnej aliancie Kanady v Kanade') }} 
            {{ aiTrans('alebo Európskej interaktívnej digitálnej reklamnej aliancie v Európe') }} ,
            {{ aiTrans('alebo sa odhlásiť pomocou nastavení mobilného zariadenia. Pre viac informácií o praktikách ochrany súkromia Facebooku navštívte pravidlá o ochrane údajov Facebooku:') }}
            </p>
        <h4><span id="Odkazy_na_iné_stránky">{{ aiTrans('Odkazy na iné stránky') }}</span></h4>
        <p>{{ aiTrans('Naša Služba môže obsahovať odkazy na iné stránky, ktoré nie sú prevádzkované nami. Ak kliknete na odkaz tretej strany, budete presmerovaní na stránku tejto tretej strany. Dôrazne odporúčame, aby ste si prečítali Zásady ochrany osobných údajov každého webu, ktorý navštívite.') }}
        </p>
        <p>{{ aiTrans('Nemáme žiadnu kontrolu nad obsahom, politikou ochrany osobných údajov ani praktikami akýchkoľvek stránok alebo služieb tretích strán.') }}
        </p>
        <h4><span id="Ochrana_detí">{{ aiTrans('Ochrana detí') }}</span></h4>
        <p>{{ aiTrans('Naša Služba sa nezameriava na nikoho mladšieho ako 18 rokov (“Deti”).') }}</p>
        <p>{{ aiTrans('Vedome nezbierame osobne identifikovateľné informácie od nikoho mladšieho ako 18 rokov. Ak ste rodič alebo opatrovník a ste si vedomí toho, že vaše deti nám poskytli osobné údaje, kontaktujte nás prosím. Ak sa dozvieme, že sme zhromaždili osobné údaje od detí bez overenia rodičovského súhlasu, podnikneme kroky na odstránenie týchto informácií z našich serverov.') }}
        </p>
        <h4><span id="Zmeny_v_týchto_zásadách_o_ochrane_osobných_údajov">{{ aiTrans('Zmeny v týchto zásadách o ochrane osobných údajov') }}</span></h4>
        <p>{{ aiTrans('Môžeme čas od času aktualizovať naše Zásady ochrany osobných údajov. O akýchkoľvek zmenách vás budeme informovať zverejnením nových Zásad ochrany osobných údajov na tejto stránke.') }}
        </p>
        <p>{{ aiTrans('O všetkých zmenách vás budeme informovať prostredníctvom e-mailu a/alebo význačného oznámenia v našej Službe predtým, ako sa zmena stane účinnou, a aktualizujeme “dátum účinnosti” na vrchu tejto Zásady ochrany osobných údajov.') }}
        </p>
        <p>{{ aiTrans('Odporúčame, aby ste pravidelne kontrolovali túto Zásadu ochrany osobných údajov na prípadné zmeny. Zmeny v tejto Zásade ochrany osobných údajov nadobúdajú účinnosť, keď sú zverejnené na tejto stránke.') }}
        </p>
        <h4><span id="Kontaktujte_nás">{{ aiTrans('Kontaktujte nás') }}</span></h4>
        <p>{{ aiTrans('Ak máte akékoľvek otázky týkajúce sa tejto Zásady ochrany osobných údajov, kontaktujte nás prosím e-mailom.') }}</p>
    </main>
</div>
@endsection
