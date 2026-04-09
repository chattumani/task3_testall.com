@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title | Notkunarskilmálar síðunnar stefna" }}</title>
    <meta name="description" content="{{ "$website_title - Skoðaðu notkunarskilmálana til að skilja skilmála og skilyrði betur. Allar upplifanir þínar eru gagnsæar og öruggar hjá okkur." }}" />
@endpush
@section('content')
    <section class="bnr-section">
        <div class="uk-container">
            <div class="uk-text-center">
                <h1>Skilmálar</h1>
            </div>
        </div>
    </section>

    <section class="uk-section vc-page">
        <div class="uk-container">

            <div>
                <p>{{ aiTrans('Síðast uppfært:', $locale) }} 12. {{ aiTrans('september', $locale) }} 2023</p>

                <p>{{ aiTrans('Vinsamlegast lestu þessa skilmála og skilyrði vandlega áður en þú notar þjónustu okkar.', $locale) }}
                </p>

                <h2 class="gb-headline gb-headline-9278717c gb-headline-text">
                    <strong>{{ aiTrans('Túlkun og skilgreiningar', $locale) }}</strong></h2>

                <p><strong>{{ aiTrans('Túlkun', $locale) }}</strong></p>

                <p>{{ aiTrans('Orðin sem upphafsstafurinn er hástafur í hafa merkingu skilgreind við eftirfarandi skilyrði. Eftirfarandi skilgreiningar skulu hafa sömu merkingu hvort sem þær eru í eintölu eða fleirtölu.', $locale) }}
                </p>

                <p><strong>{{ aiTrans('Skilgreiningar', $locale) }}</strong></p>

                <p>{{ aiTrans('Að því er varðar þessa skilmála:', $locale) }}</p>

                <p>{{ aiTrans('Samstarfsaðili þýðir aðili sem stjórnar, er undir stjórn eða er undir sameiginlegri stjórn með aðila, þar sem „stjórn“ merkir eignarhald á 50% eða meira af hlutabréfum, hlutafjárhlutum eða öðrum verðbréfum sem hafa rétt til að kjósa til stjórnarkjörs eða annað stjórnvald.', $locale) }}
                </p>

                <p>{{ aiTrans('Reikningur þýðir einstakur reikningur sem búinn er til fyrir þig til að fá aðgang að þjónustu okkar eða hluta af þjónustu okkar.', $locale) }}
                </p>

                <p>{{ aiTrans('Land vísar til Singapúr', $locale) }}</p>

                <p>{{ aiTrans('Fyrirtæki (vísað til sem annað hvort „Fyrirtækið“, „Við“, „Við“ eða „okkar“ í þessum samningi) vísar til', $locale) }}
                    {{ $website_title }} Ltd.</p>

                <p>{{ aiTrans('Tæki merkir hvaða tæki sem hefur aðgang að þjónustunni eins og tölvu, farsíma eða stafræna spjaldtölvu.', $locale) }}
                </p>

                <p>{{ aiTrans('Þjónusta vísar til vefsíðunnar.', $locale) }}</p>

                <p>{{ aiTrans('Skilmálar og skilmálar (einnig nefndir „skilmálar“) merkja þessa skilmála sem mynda allan samninginn milli þín og fyrirtækisins um notkun á þjónustunni.', $locale) }}
                </p>

                <p>{{ aiTrans('Samfélagsmiðlaþjónusta þriðju aðila þýðir hvers kyns þjónusta eða efni (þar á meðal gögn, upplýsingar, vörur eða þjónusta) sem þriðji aðili veitir sem þjónustan kann að birta, fylgja með eða gera aðgengileg.', $locale) }}
                </p>

                <p>{{ aiTrans('Vefsíðan vísar til', $locale) }} {{ $website_title }},
                    {{ aiTrans('aðgengilegt frá', $locale) }} <a href="{{ route('home', $country) }}" data-type="page"
                        data-id="3554">{{ aiTrans('þessu netfangi', $locale) }}</a>.</p>

                <p>{{ aiTrans('Þú átt við einstaklinginn sem hefur aðgang að eða notar þjónustuna, eða fyrirtækið eða annan lögaðila fyrir hönd sem slíkur einstaklingur hefur aðgang að eða notar þjónustuna, eftir því sem við á.', $locale) }}
                </p>

                <h2 class="gb-headline gb-headline-a8e59a7c gb-headline-text">
                    <strong>{{ aiTrans('Viðurkenning', $locale) }}</strong></h2>

                <p>{{ aiTrans('Þetta eru skilmálar og skilyrði sem gilda um notkun þessarar þjónustu og samningurinn sem gildir á milli þín og fyrirtækisins. Þessir skilmálar setja fram réttindi og skyldur allra notenda varðandi notkun þjónustunnar.', $locale) }}
                </p>

                <p>{{ aiTrans('Aðgangur þinn að og notkun á þjónustunni er háð því að þú samþykkir og uppfyllir þessa skilmála og skilyrði. Þessir skilmálar eiga við um alla gesti, notendur og aðra sem fá aðgang að eða nota þjónustuna.', $locale) }}
                </p>

                <p>{{ aiTrans('Með því að fá aðgang að eða nota þjónustuna samþykkir þú að vera bundinn af þessum skilmálum og skilyrðum. Ef þú ert ósammála einhverjum hluta þessara skilmála og skilyrða geturðu ekki fengið aðgang að þjónustunni.', $locale) }}
                </p>

                <p>{{ aiTrans('Þú táknar að þú sért eldri en 18 ára. Fyrirtækið leyfir ekki þeim sem eru yngri en 18 ára að nota þjónustuna.', $locale) }}
                </p>


                <p>{{ aiTrans('Aðgangur þinn að og notkun á þjónustunni er einnig háð því að þú samþykkir og fylgi persónuverndarstefnu fyrirtækisins. Persónuverndarstefna okkar lýsir stefnu okkar og verklagsreglum um söfnun, notkun og birtingu persónuupplýsinga þinna þegar þú notar forritið eða vefsíðuna og segir þér frá persónuverndarrétti þínum og hvernig lögin vernda þig. Vinsamlegast lestu persónuverndarstefnu okkar vandlega áður en þú notar þjónustu okkar.', $locale) }}
                </p>

                <h2 class="gb-headline gb-headline-b9933f92 gb-headline-text">
                    <strong>{{ aiTrans('Notendareikningar', $locale) }}</strong></h2>

                <p>{{ aiTrans('Þegar þú stofnar reikning hjá okkur, verður þú að veita okkur upplýsingar sem eru nákvæmar, fullkomnar og gildar á hverjum tíma. Sé það ekki gert telst það brot á skilmálum, sem getur leitt til tafarlausrar lokunar reiknings þíns á þjónustu okkar.', $locale) }}
                </p>

                <p>{{ aiTrans('Þú berð ábyrgð á að vernda lykilorðið sem þú notar til að fá aðgang að þjónustunni og fyrir hvers kyns athafnir eða aðgerðir undir lykilorðinu þínu, hvort sem lykilorðið þitt er hjá þjónustu okkar eða samfélagsmiðlaþjónustu þriðja aðila.', $locale) }}
                </p>

                <p>{{ aiTrans('Þú samþykkir að birta ekki lykilorð þitt til þriðja aðila. Þú verður að láta okkur vita þegar í stað þegar þú verður vör við hvers kyns öryggisbrot eða óleyfilega notkun á reikningnum þínum.', $locale) }}
                </p>

                <p>{{ aiTrans('Þú mátt ekki nota sem notandanafn nafn annars einstaklings eða aðila eða sem er ekki löglega tiltækt til notkunar, nafn eða vörumerki sem er háð neinum réttindum annarrar aðila eða aðila annarra en þín án viðeigandi heimildar, eða nafn sem er annars móðgandi, dónalegur eða ruddalegur.', $locale) }}
                </p>

                <h2 class="gb-headline gb-headline-30dc5235 gb-headline-text">
                    <strong>{{ aiTrans('Hugverkaréttur', $locale) }}</strong></h2>

                <p>{{ aiTrans('Þjónustan og upprunalega innihald hennar (að undanskildum efni sem þú eða aðrir notendur veita), eiginleikar og virkni eru og verða einkaeign fyrirtækisins og leyfisveitenda þess.', $locale) }}
                </p>

                <p>{{ aiTrans('Þjónustan er vernduð af höfundarrétti, vörumerkjum og öðrum lögum bæði lands og erlendra landa.', $locale) }}
                </p>

                <p>{{ aiTrans('Vörumerki okkar og vörumerki má ekki nota í tengslum við neina vöru eða þjónustu án skriflegs samþykkis fyrirtækisins.', $locale) }}
                </p>

                <h2 class="gb-headline gb-headline-40e2f142 gb-headline-text">
                    <strong>{{ aiTrans('Tenglar á aðrar vefsíður', $locale) }}</strong></h2>

                <p>{{ aiTrans('Þjónustan okkar gæti innihaldið tengla á vefsíður eða þjónustu þriðja aðila sem eru ekki í eigu eða undir stjórn fyrirtækisins.', $locale) }}
                </p>

                <p>{{ aiTrans('Fyrirtækið hefur enga stjórn á og tekur enga ábyrgð á innihaldi, persónuverndarstefnu eða starfsháttum vefsíðna eða þjónustu þriðja aðila. Þú viðurkennir ennfremur og samþykkir að fyrirtækið beri ekki ábyrgð eða ábyrgt, beint eða óbeint, fyrir tjóni eða tjóni af völdum eða meint vera af völdum eða í tengslum við notkun eða treysta á slíkt efni, vöru eða þjónustu sem er aðgengileg á eða í gegnum slíkar vefsíður eða þjónustur.', $locale) }}
                </p>

                <p>{{ aiTrans('Við ráðleggjum þér eindregið að lesa skilmála og skilyrði og persónuverndarstefnu allra vefsíðna eða þjónustu þriðja aðila sem þú heimsækir.', $locale) }}
                </p>

                <h2 class="gb-headline gb-headline-81a14a2b gb-headline-text">
                    <strong>{{ aiTrans('Uppsögn', $locale) }}</strong></h2>

                <p>{{ aiTrans('Við kunnum að loka eða loka reikningnum þínum strax, án fyrirvara eða ábyrgðar, af hvaða ástæðu sem er, þar með talið án takmarkana ef þú brýtur þessa skilmála og skilyrði.', $locale) }}
                </p>

                <p>{{ aiTrans('Við uppsögn hættir réttur þinn til að nota þjónustuna þegar í stað. Ef þú vilt loka reikningnum þínum geturðu einfaldlega hætt að nota þjónustuna.', $locale) }}
                </p>

                <h2 class="gb-headline gb-headline-faa58666 gb-headline-text">
                    <strong>{{ aiTrans('Takmörkun ábyrgðar', $locale) }}</strong></h2>

                <p>{{ aiTrans('Þrátt fyrir tjón sem þú gætir orðið fyrir, skal öll ábyrgð fyrirtækisins og birgja þess samkvæmt hvaða ákvæðum sem er í þessum skilmálum og einkaréttarúrræði þitt fyrir allt ofangreint takmarkast við þá upphæð sem þú raunverulega greiðir í gegnum þjónustuna eða 100 USD ef þú hefur ekki keypt neitt í gegnum þjónustuna.', $locale) }}
                </p>

                <p>{{ aiTrans('Að því marki sem gildandi lög leyfa, skal fyrirtækið eða birgjar þess í engu tilviki bera ábyrgð á neinu sérstöku, tilfallandi, óbeinu eða afleiddu tjóni (þar á meðal, en ekki takmarkað við, skaðabætur vegna taps á hagnaði, taps á gögnum eða aðrar upplýsingar, vegna truflana í rekstri, vegna líkamstjóns, missi á friðhelgi einkalífs sem stafar af eða á einhvern hátt sem tengist notkun eða vanhæfni til að nota þjónustuna, hugbúnað frá þriðja aðila og/eða vélbúnaði þriðja aðila sem er notaður með þjónustunni, eða að öðru leyti í tengslum við ákvæði þessara skilmála), jafnvel þó að fyrirtækinu eða einhverjum birgi hafi verið tilkynnt um möguleikann á slíku tjóni og jafnvel þótt úrræðið standi ekki í megintilgangi.', $locale) }}
                </p>

                <p>{{ aiTrans('Sum ríki leyfa ekki útilokun á óbeinum ábyrgðum eða takmörkun á ábyrgð vegna tilfallandi eða afleiddra tjóns, sem þýðir að sumar af ofangreindum takmörkunum eiga ekki við. Í þessum ríkjum verður ábyrgð hvers aðila takmörkuð að því marki sem lög leyfa.', $locale) }}
                </p>

                <h2 class="gb-headline gb-headline-e1bcabde gb-headline-text">
                    <strong>{{ aiTrans('Fyrirvari „Eins og er“ og „Eins og hún er fáanleg“', $locale) }}</strong></h2>

                <p>{{ aiTrans('Þjónustan er veitt þér „Eins og hún er“ og „Eins og hún er fáanleg“ og með öllum göllum og göllum án ábyrgðar af nokkru tagi. Að því marki sem leyfilegt er samkvæmt gildandi lögum, hafnar fyrirtækið, fyrir eigin hönd og fyrir hönd hlutdeildarfélaga sinna og leyfisveitenda þeirra og þjónustuveitenda, beinlínis allar ábyrgðir, hvort sem það er beinlínis, óbein, lögbundin eða á annan hátt, með tilliti til Þjónusta, þar á meðal allar óbeina ábyrgðir á söluhæfni, hæfni í ákveðnum tilgangi, titil og brotaleysi og ábyrgðir sem kunna að koma til vegna viðskipta, frammistöðu, notkunar eða viðskiptavenju. Án takmarkana við framangreint veitir fyrirtækið enga ábyrgð eða skuldbindingu og gefur enga yfirlýsingu af neinu tagi um að þjónustan uppfylli kröfur þínar, nái tilætluðum árangri, sé samhæfð eða virki með öðrum hugbúnaði, forritum, kerfum eða þjónustu, starfi. án truflana, uppfylla hvers kyns frammistöðu- eða áreiðanleikastaðla eða vera villulaus eða að allar villur eða gallar geti eða verði leiðréttar.',$locale) }}
                </p>

                <p>{{ aiTrans('Án þess að takmarka framangreint, gefur hvorki fyrirtækið né neinn af veitendum félagsins fram neina yfirlýsingu eða ábyrgð af neinu tagi, beint eða óbeint: (i) að því er varðar rekstur eða aðgengi þjónustunnar, eða upplýsingarnar, innihaldið og efnin eða vörurnar sem fylgja henni; (ii) að þjónustan verði án truflana eða villulaus; (iii) varðandi nákvæmni, áreiðanleika eða gjaldmiðil hvers kyns upplýsinga eða efnis sem veitt er í gegnum þjónustuna; eða (iv) að þjónustan, netþjónar hennar, innihald eða tölvupóstur sem sendur er frá eða fyrir hönd fyrirtækisins séu laus við vírusa, forskriftir, trójuhesta, orma, spilliforrit, tímasprengjur eða aðra skaðlega hluti.', $locale) }}
                </p>

                <p>{{ aiTrans('Sum lögsagnarumdæmi leyfa ekki útilokun á ákveðnum tegundum ábyrgða eða takmarkanir á viðeigandi lögbundnum réttindum neytenda, þannig að sumar eða allar ofangreindar útilokanir og takmarkanir eiga ekki við um þig. En í slíku tilviki skal beita útilokunum og takmörkunum sem settar eru fram í þessum hluta að því marki sem hægt er að framfylgja samkvæmt gildandi lögum.', $locale) }}
                </p>

                <h2 class="gb-headline gb-headline-d5b80c2a gb-headline-text">
                    <strong>{{ aiTrans('Gildandi lög', $locale) }}</strong></h2>

                <p>{{ aiTrans('Lög landsins, að undanskildum lagaskilmálum þess, skulu gilda um þessa skilmála og notkun þína á þjónustunni. Notkun þín á forritinu gæti einnig verið háð öðrum staðbundnum, ríkjum, landslögum eða alþjóðalögum.', $locale) }}
                </p>

                <p><strong>{{ aiTrans('Úrlausn ágreiningsmála', $locale) }}</strong></p>

                <p>{{ aiTrans('Ef þú hefur einhverjar áhyggjur eða deilur um þjónustuna samþykkir þú að reyna fyrst að leysa deiluna óformlega með því að hafa samband við fyrirtækið.', $locale) }}
                </p>

                <p><strong>{{ aiTrans('Fyrir notendur Evrópusambandsins (ESB).', $locale) }}</strong></p>

                <p>{{ aiTrans('Ef þú ert neytandi í Evrópusambandinu muntu njóta góðs af öllum lögboðnum ákvæðum laga þess lands sem þú ert búsettur í.', $locale) }}
                </p>

                <h2 class="gb-headline gb-headline-2157cd04 gb-headline-text">
                    <strong>{{ aiTrans('Bandarísk lögfylgni', $locale) }}</strong></h2>

                <p>{{ aiTrans('Þú táknar og ábyrgist það (i) Þú ert ekki staðsettur í landi sem er háð viðskiptabanni Bandaríkjanna, eða sem hefur verið tilnefnt af bandarískum stjórnvöldum sem „hryðjuverkastyðjandi“ land, og (ii) Þú ert ekki skráður á neinum lista Bandaríkjastjórnar yfir bannaða eða takmarkaða aðila.', $locale) }}
                </p>

                <p><strong>{{ aiTrans('Aðskilnaður og afsal', $locale) }}</strong></p>

                <p><strong>{{ aiTrans('Aðskiljanleiki', $locale) }}</strong></p>

                <p>{{ aiTrans('Ef eitthvert ákvæði þessara skilmála er talið óframkvæmanlegt eða ógilt, verður slíku ákvæði breytt og túlkað til að ná markmiðum slíks ákvæðis að sem mestu leyti sem unnt er samkvæmt gildandi lögum og eftirstandandi ákvæði munu halda áfram í fullu gildi og gildi.', $locale) }}
                </p>

                <p><strong>{{ aiTrans('Afsal', $locale) }}</strong></p>



                <p>{{ aiTrans('Að undanskildum því sem kveðið er á um hér, mun það að misnota rétt eða krefjast efndir skyldu samkvæmt þessum skilmálum ekki hafa áhrif á getu aðila til að nýta slíkan rétt eða krefjast þess hvenær sem er eftir það, né skal afsal á broti teljast afsal á hvers kyns síðari brot.', $locale) }}
                </p>

                <p><strong>{{ aiTrans('Þýðing Túlkun', $locale) }}</strong></p>

                <p>{{ aiTrans('Þessir skilmálar og skilyrði kunna að hafa verið þýddir ef við höfum gert þá aðgengilega þér á þjónustu okkar. Þú samþykkir að upprunalegi enski textinn gildir þegar um ágreining er að ræða.', $locale) }}
                </p>

                <h2 class="gb-headline gb-headline-4f64b811 gb-headline-text">
                    <strong>{{ aiTrans('Breytingar á þessum skilmálum og skilyrðum', $locale) }}</strong></h2>

                <p>{{ aiTrans('Við áskiljum okkur rétt, að eigin vild, til að breyta eða skipta út þessum skilmálum hvenær sem er. Ef endurskoðun er efnisleg munum við gera eðlilegar tilraunir til að veita að minnsta kosti 30 daga fyrirvara áður en nýir skilmálar taka gildi. Hvað telst efnisleg breyting verður ákvörðuð að eigin ákvörðun okkar.', $locale) }}
                </p>

                <p>{{ aiTrans('Með því að halda áfram að fá aðgang að eða nota þjónustu okkar eftir að þessar endurskoðanir taka gildi, samþykkir þú að vera bundinn af endurskoðuðum skilmálum. Ef þú samþykkir ekki nýju skilmálana, í heild eða að hluta, vinsamlegast hættu að nota vefsíðuna og þjónustuna.', $locale) }}
                </p>

                <h2 class="gb-headline gb-headline-d806d8bf gb-headline-text">
                    <strong>{{ aiTrans('Hafðu samband við okkur', $locale) }}</strong></h2>

                <p>{{ aiTrans('Ef þú hefur einhverjar spurningar um þessa skilmála og skilyrði geturðu haft samband við okkur:', $locale) }}
                </p>



                <p>Með tölvupósti: <a href="mailto:info{{ '@' . $website_title }}">info{{ '@' . $website_title }}</a></p>



                <p>Með því að fara á <a href="{{ route('home', $country) }}" data-type="link"
                        data-id="{{ $website_title }}.com">Hafðu samband</a> síðuna á vefsíðu okkar.</p>

            </div>

        </div>
    </section>
@endsection
