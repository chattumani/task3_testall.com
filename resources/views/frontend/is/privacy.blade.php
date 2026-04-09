@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title | Vebsite sem skýrir persónuverndarstefnu" }}</title>
    <meta name="description" content="{{ "$website_title Appið 2024 sem gengur aðili dulritunar miða við miðlara sem treysta. Upplifðu dulritunargjaldmiðla heima, nýja háþróað verkfærin og blómlega markaðstækifæri." }}" />

@endpush
@section('content')

<section class="uk-section">
    <div class="uk-container uk-margin-xlarge-bottom">
        <div class="gb-container gb-container-21e3081f alignwide">

            <h1 class="uk-text-center">Persónuverndarstefna</h1>

            <div>
                <p>{{ aiTrans('Við (Við”, “Ok eða “Okkar) erum skuldbundin til að tryggja persónuupplýsingar þínar og friðhelgi.', $locale) }}</p>
                <p>{{ aiTrans('Þessi persónuverndarstefna hefur verið gerð til að upplýsa þig um hvernig við stjórnum, safna, geymum og notum upplýsingarnar sem þú veitir í tengslum við vefsíðuna', $locale) }} {{ $website_title }} {{ aiTrans('(“Vefsíðan”).', $locale) }}</p>
                <p>{{ aiTrans('Við munum halda okkur við eftirfarandi meginreglur:', $locale) }}</p>
                <ul class="wp-block-list">
                    <li>{{ aiTrans('Að vera gagnsæ við söfnun og meðferð persónuupplýsinga um þig:', $locale) }}</li>
                </ul>
                <p>{{ aiTrans('Það er mikilvægt fyrir okkur að þú hafir ávallt allar upplýsingar sem krafist er til að taka upplýstar ákvarðanir um meðferð persónuupplýsinga um þig þegar þú heimsækir vefsíðuna okkar eða þegar þú samþykkir að hefja viðskipti við þriðja aðila viðskiptapalla. Í þessu skyni munum við nota ýmsar tækni og aðferðir sem miða að því að veita þér viðeigandi upplýsingar um meðferð persónuupplýsinga um þig, á réttan hátt og á réttum tíma.', $locale) }}</p>
                <p>{{ aiTrans('Auk þess, ef við komumst að því að þú þarft að fá sérstakar upplýsingar, munum við veita þær á réttum tíma og stað.', $locale) }}</p>
                <p>{{ aiTrans('Við erum einnig fús til að svara öllum spurningum sem þú gætir haft og að veita þér allar skýringar sem þú þarft, í samræmi við lagalegar takmarkanir. Í þessu skyni geturðu haft samband við okkur með því að senda tölvupóst á eftirfarandi heimilisfang: info@', $locale) }} {{ $website_title }}</p>
                <ul class="wp-block-list">
                    <li>{{ aiTrans('Að vinna úr persónuupplýsingum um þig aðeins í þeim tilgangi sem útskýrt er í stefnunni:', $locale) }}</li>
                </ul>
                <p>{{ aiTrans('Tilgangar sem við gætum unnið úr persónuupplýsingum um þig fela í sér, meðal annars, að gera vefsíðuna aðgengilega fyrir þig og veita þér tengingu við þriðja aðila viðskiptapalla (þjónusturnar), að bæta notendaupplifunina á vefsíðunni, að bæta þjónusturnar (þ.m.t. vefsíðuna), að vernda réttindi og hagsmuni okkar, að framkvæma viðskipta- og stjórnsýslustarfsemi sem styður við veitingu þjónustunnar til notenda vefsíðunnar, og/eða að uppfylla lagaleg og/eða reglugerðarleg skilyrði.', $locale) }}</p>
                <p>{{ aiTrans('Auk þess munum við vinna úr persónuupplýsingum um þig til að skilja persónulegar þarfir þínar og óskir.', $locale) }}</p>
                <ul class="wp-block-list">
                    <li>{{ aiTrans('Að fjárfesta verulegum auðlindum í því að virða réttindi þín í tengslum við persónuupplýsingar um þig:', $locale) }}</li>
                </ul>
                <p>{{ aiTrans('Við leggjum verulegar auðlindir í að leyfa þér að nýta réttindi þín sem gagnaeigandi. Þess vegna geturðu haft samband við okkur hvenær sem er ef þú vilt skoða persónuupplýsingar um þig, fá okkur til að breyta þeim, eyða þeim, hætta notkun þeirra í ákveðnum tilgangi eða yfirleitt, eða flytja þær til þín eða til þriðja aðila. Við munum uppfylla óskir þínar í samræmi við lög.', $locale) }}</p>
                <ul class="wp-block-list">
                    <li>{{ aiTrans('Að tryggja persónuupplýsingar um þig:', $locale) }}</li>
                </ul>
                <p>{{ aiTrans('Þó að við getum ekki lofað algjörum verndum á persónuupplýsingum um þig, getum við lofað að við notum og munum halda áfram að nota fjölbreytt úrræði og aðferðir sem miða að því að tryggja að persónuupplýsingar um þig séu tryggðar.', $locale) }}</p>
                <p>{{ aiTrans('Heildarpersónuverndarstefna okkar', $locale) }}</p>
                <p>{{ aiTrans('1. Hvað nær þetta?', $locale) }}</p>
                <p>{{ aiTrans('Þessi stefna lýsir hvaða tegund persónuupplýsinga fyrirtækið safnar um einstaklinga og hvernig það safnar þeim, notar þær, deilir þeim með þriðjum aðilum, tryggir þær, vinnur þær o.s.frv.', $locale) }}</p>
                <p>{{ aiTrans('Í þessari stefnu vísar „persónuupplýsingar“ til hvaða upplýsinga sem tengjast greinanlegum eða greinanlegum einstaklingi. Greinanlegur einstaklingur er sá sem hægt er að greina, beint eða í samblandi við frekari upplýsingar sem við höfum eða aðgang að.', $locale) }}</p>
                <p>{{ aiTrans('Í þessari stefnu vísar „vinnsla“ persónuupplýsinga til hvaða aðgerðar eða aðgerða sem framkvæmdar eru á persónuupplýsingum, þar á meðal söfnun, skráningu, skipulagsgerð, uppbyggingu, geymslu, aðlögun eða breytingu, endurheimt, ráðfæringu, notkun, birtingu með sendingu, dreifingu eða með öðrum hætti að gera aðgengilegt, samræmingu eða samblöndun, takmörkun, eyðingu eða eyðingu persónuupplýsinga.', $locale) }}</p>
                <p>{{ aiTrans('Þjónusturnar okkar eru ætlaðar almenningi og eru ekki beint að börnum undir 18 ára aldri. Við söfnum ekki meðvitað upplýsingum frá neinum undir 18 ára aldri eða leyfum þeim aðgang að þjónustunum okkar. Ef við komumst að því að upplýsingar um barn voru safnaðar, munum við grípa til skynsamlegra aðgerða til að eyða þessum upplýsingum eins fljótt og auðið er.', $locale) }}</p>
                <p>{{ aiTrans('2. Hvenær safna við persónuupplýsingum um þig?', $locale) }}</p>
                <p>{{ aiTrans('Við safnum persónuupplýsingum um þig þegar þú notar þjónusturnar, þjónustuveiturnar og vefsíðuna. Í sumum tilfellum munt þú virkilega veita okkur persónuupplýsingar, en í öðrum tilfellum munum við safna persónuupplýsingum um þig með því að skoða og greina notkun þína á þjónustunum okkar og/eða þjónustuveitunum okkar eða fá gögnin þín frá þriðja aðila samstarfsaðila okkar.', $locale) }}</p>
                <p>{{ aiTrans('3. Engin skylda til að veita persónuupplýsingar til fyrirtækisins og afleiðingar þess', $locale) }}</p>
                <p>{{ aiTrans('Þú ert ekki skyldugur að veita okkur persónuupplýsingar um þig. Hins vegar, í sumum tilfellum, mun skortur á slíkum persónuupplýsingum koma í veg fyrir að við veitum þér þjónusturnar, mun koma í veg fyrir notkun þín á vefsíðunni og/eða mun valda truflun á þjónustunum og vefsíðunni.', $locale) }}</p>
                <p>{{ aiTrans('4. Hvaða tegundir persónuupplýsinga safnum við? Persónuupplýsingar sem við safnum við hvert skipti sem þú skoðar vefsíðuna:', $locale) }}</p>
                <p>{{ aiTrans('þessar upplýsingar fela í sér netferla, umferðarupplýsingar (þ.m.t. án takmarkana, IP-tölu, aðgangstíma, dagskrá aðgangs, vefsíður og farsíma síður sem heimsótt er, notuð tungumál, skýrslur um hugbúnaðarbrest og tegund vafrans, upplýsingar um tækið sem þú notaðir. Sum þessara upplýsinga kann að vera að ekki geti greint þig persónulega og því ekki teljast persónuupplýsingar.', $locale) }}</p>
                <p>{{ aiTrans('Persónuupplýsingar sem við fáum frá þér: allar persónuupplýsingar sem þú veitir okkur að eigin ósk þegar þú hefur samband við þriðja aðila viðskiptapalla í gegnum okkur.', $locale) }}</p>
                <p>{{ aiTrans('Persónuupplýsingar sem þú veitir sérstaklega til að senda til þriðja aðila palla í því skyni að viðskipti: þessar upplýsingar fela í sér fullt nafn þitt, símanúmer og netfang.', $locale) }}</p>
                <p>{{ aiTrans('5. Tilgangar vinnslu persónuupplýsinga og lagalegur grundvöllur þeirra', $locale) }}</p>
                <p>{{ aiTrans('Fyrirtækið vinnur persónuupplýsingar þínar í einum eða fleiri af tilgangum sem útskýrðir eru í þessum kafla og í samræmi við viðeigandi lagalegan grundvöll.', $locale) }}</p>
                <p>{{ aiTrans('Fyrirtækið mun ekki vinna persónuupplýsingar um þig nema að það sé lagalegur grundvöllur fyrir slíkri vinnslu. Lagalegir grundvöllur sem fyrirtækið getur unnið persónuupplýsingar um þig eru eftirfarandi:', $locale) }}</p>
                <ul class="wp-block-list">
                    <li>{{ aiTrans('Þú hefur veitt samþykki fyrir vinnslu persónuupplýsingar þinna í einum eða fleiri sérstökum tilgangum. Þetta á við þegar þú veitir sérstaklega upplýsingar þínar í gegnum vefsíðuna svo að við getum sent þær til þriðja aðila viðskiptapalla.', $locale) }}</li>
                    <li>{{ aiTrans('Vinnslan er nauðsynleg í þeim tilgangi að leggjast í lögmætum hagsmunum sem fyrirtækið eða þriðji aðili hefur. Til dæmis, í því skyni að bæta þjónusturnar okkar, eða vegna úrvinnslu eða varnar lögfræðilegra krafna.', $locale) }}</li>
                    <li>{{ aiTrans('Vinnslan er nauðsynleg til að uppfylla lagaskyldu sem fyrirtækið er háð.', $locale) }}</li>
                </ul>
                <p>{{ aiTrans('Ef þú vilt fá frekari upplýsingar um hvernig vinnslan er nauðsynleg í þeim tilgangi að leggjast í lögmætum hagsmunum sem fyrirtækið eða þriðji aðili hefur, geturðu haft samband við okkur með því að senda tilkynningu á netfangið hvenær sem er.', $locale) }}</p>
                <p>{{ aiTrans('Eftirfarandi listi útskýrir tilgangana sem við gætum unnið persónuupplýsingar um þig og lagalegan grundvöll fyrir slíka vinnslu:', $locale) }}</p>
                <figure class="wp-block-table">
                    <table>
                        <tbody>
                            <tr>
                                <td></td>
                                <td>{{ aiTrans('Tilgangur', $locale) }}</td>
                                <td>{{ aiTrans('Lagalegur grundvöllur', $locale) }}</td>
                            </tr>
                            <tr>
                                <td>1</td>
                                <td>{{ aiTrans('Í því skyni að senda upplýsingar þínar til þriðja aðila að beiðni þinni í því skyni að nálgast stafræna, viðskiptastig, gætum við safnað persónuupplýsingum um þig í því skyni að senda þær til þriðja aðila, ef þú biður um það sérstaklega.', $locale) }}</td>
                                <td>{{ aiTrans('Þú hefur veitt samþykki fyrir vinnslu persónuupplýsingar þinna í einum eða fleiri sérstökum tilgangum.', $locale) }}</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>{{ aiTrans('Í því skyni að svara fyrirspurnum, beiðnum og/eða kvörtunumVinnsla persónuupplýsinga um þig er nauðsynleg í því skyni að svara fyrirspurnum sem þú hefur vegna notkunar þinnar á þjónustunum.', $locale) }}</td>
                                <td>{{ aiTrans('Vinnslan er nauðsynleg vegna lögmætra hagsmuna sem fyrirtækið eða þriðji aðili hefur.', $locale) }}</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>{{ aiTrans('Í því skyni að uppfylla lagaskyldur eða dómstóla eða stjórnvaldsfyrirmæliVið vinnum persónuupplýsingar um þig í því skyni að uppfylla ýmsar lagaskyldur okkar.', $locale) }}</td>
                                <td>{{ aiTrans('Vinnslan er nauðsynleg til að uppfylla lagaskyldu sem fyrirtækið er háð.', $locale) }}</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>{{ aiTrans('Í því skyni að bæta þjónusturnar okkarVið gætum notað persónuupplýsingar um þig til að bæta þjónusturnar okkar. Slíkt vinnsla mun fela í sér, meðal annars, öll skýrslur um bilanir eða aðra bilunarskýringar sem fengnar eru í tengslum við þjónusturnar.', $locale) }}</td>
                                <td>{{ aiTrans('Vinnslan er nauðsynleg í þeim tilgangi að leggjast í lögmætum hagsmunum sem fyrirtækið eða þriðji aðili hefur.', $locale) }}</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>{{ aiTrans('Í því skyni að koma í veg fyrir svik, misnotkun þjónustanna okkar', $locale) }}</td>
                                <td>{{ aiTrans('Vinnslan er nauðsynleg í þeim tilgangi að leggjast í lögmætum hagsmunum sem fyrirtækið eða þriðji aðili hefur.', $locale) }}</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>{{ aiTrans('Í því skyni að framkvæma og viðhalda ýmsum aðgerðum sem styðja við veitingu þjónustanna okkarSlíkar aðgerðir fela í sér bakvinnslufunkera, viðskiptaþróunaraðgerðir, stefnumótandi ákvarðanatöku, eftirlitsaðferðir o.s.frv.', $locale) }}</td>
                                <td>{{ aiTrans('Vinnslan er nauðsynleg í þeim tilgangi að leggjast í lögmætum hagsmunum sem fyrirtækið eða þriðji aðili hefur.', $locale) }}</td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td>{{ aiTrans('Í því skyni að framkvæma greiningu, þar á meðal tölfræðilega greininguVið notum ýmsar greiningaraðferðir (þ.m.t. tölfræðilegar) til að taka ákvarðanir um ýmis mál.', $locale) }}</td>
                                <td>{{ aiTrans('Vinnslan er nauðsynleg í þeim tilgangi að leggjast í lögmætum hagsmunum sem fyrirtækið eða þriðji aðili hefur.', $locale) }}</td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td>{{ aiTrans('Í því skyni að vernda hagsmuni, réttindi og eignir okkar og þriðja aðila, þar á meðal að hefja, framkvæma eða verja lögfræðilegar kröfurVið gætum unnið persónuupplýsingar um þig til að vernda hagsmuni, réttindi og eignir okkar, eða þriðja aðila, samkvæmt hvaða lögum, reglum eða samningum sem er, þar á meðal skilmála okkar og stefna.', $locale) }}</td>
                                <td>{{ aiTrans('Vinnslan er nauðsynleg í þeim tilgangi að leggjast í lögmætum hagsmunum sem fyrirtækið eða þriðji aðili hefur.', $locale) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </figure>
                <p>{{ aiTrans('6. Flutningur persónuupplýsinga til þriðja aðila', $locale) }}</p>
                <p>{{ aiTrans('Fyrirtækið gæti einnig deilt persónuupplýsingum um þig með þriðju aðilum sem veita okkur þjónustu, eins og geymslu- og hýsingaraðilum, IP-töluupplýsingum, greiningu notendaupplifunar og rannsóknir, greiningar-, tæknilegar- og greiningarþjónustu.', $locale) }}</p>
                <p>{{ aiTrans('Auk þess, þú gætir sérstaklega óskað þess að við sendum ákveðnar persónuupplýsingar um þig til þriðja aðila viðskiptapalla. Í slíkum tilvikum munum við deila persónuupplýsingunum sem þú veitir okkur í þeim tilgangi, við þá þriðju aðila, og notkun þeirra á persónuupplýsingunum þínum mun vera háð eigin persónuverndarstefnu þeirra. Við gætum deilt persónuupplýsingum þínum með mörgum þriðja aðila viðskiptapalla.', $locale) }}</p>
                <p>{{ aiTrans('Fyrirtækið gæti einnig deilt persónuupplýsingum um þig með tengdum aðilum sínum og viðskiptafélögum, sem veita það úrræði sem gerir fyrirtækinu kleift að auðga og bæta þjónustustig og vörur sem það veitir notendum sínum.', $locale) }}</p>
                <p>{{ aiTrans('Fyrirtækið gæti deilt persónuupplýsingum um þig með opinberum, staðbundnum, opinberum og reglugerðarlegum yfirvöldum, auk þess ef slíkur upplýsingaskilnaður er nauðsynlegur til að vernda hagsmuni, réttindi og eignir okkar og þriðja aðila, þar á meðal að hefja, framkvæma eða verja lögfræðilegar kröfur.', $locale) }}</p>
                <p>{{ aiTrans('Auk þess gætum við veitt persónuupplýsingar um þig til hugsanlegra kaupenda eða fjárfesta í, eða lánveitenda að fyrirtækinu og/eða hvaða fyrirtæki sem er innan hóps fyrirtækja sem fyrirtækið er hluti af, eða í tengslum við hvaða svipaða viðskipti (þ.m.t. sölu eigna fyrirtækisins og/eða hvaða fyrirtæki sem er innan hóps fyrirtækja sem fyrirtækið er hluti af), og/eða í tengslum við sameiningu, endurskipulagningu, sameiningu eða gjaldþrot fyrirtækisins og/eða hvaða fyrirtæki sem er innan hóps fyrirtækja sem fyrirtækið er hluti af.', $locale) }}</p>
                <p>{{ aiTrans('7. Vafrakökur og þjónusta þriðja aðila', $locale) }}</p>
                <p>{{ aiTrans('Við gætum notað ákveðnar þjónustur þriðja aðila, svo sem greiningarfyrirtæki eða fyrirtæki sem birtir auglýsingar á vefsíðunni okkar, sem einnig gæti notað vafrakökur eða aðrar tækni, og þessar aðferðir og veitir eru háðar eigin stefnu þeirra.', $locale) }}</p>
                <p>{{ aiTrans('Vafrakaka (sem er lítið textaskjal) er sett á tækið sem þú heimsækir eða aðgengir vefsíðuna. Vafrakökurnar safna upplýsingum um þig og hegðun þína, til að bæta notendaupplifunina þína, að muna óskir þínar og stillingar, og að sérsníða og bjóða þér vörur og þjónustu sem gætu vakið áhuga þinn. Vafrakökur kunna einnig að vera notaðar til að safna tölfræði og framkvæma greiningar.', $locale) }}</p>
                <p>{{ aiTrans('Sumar vafrakökur sem við gætum notað eru aðfarakökur, sem eru niðurhaldar tímabundið á tækið þitt og vara þar til þú lokar vafranum þínum, á meðan aðrar eru varanlegar vafrakökur, sem vara á tækinu þínu eftir að þú hættir að skoða vefsíðuna og geta verið notaðar til að hjálpa vefsíðunni að muna þig sem endurkomandi heimsókn.', $locale) }}</p>
                <p>{{ aiTrans('Tegundir vafrakaka:', $locale) }}</p>
                <p>{{ aiTrans('Vafrakökurnar sem við gætum notað eru flokkaðar samkvæmt virkni þeirra, eins og hér segir:', $locale) }}</p>
                <figure class="wp-block-table">
                    <table>
                        <tbody>
                            <tr>
                                <td>{{ aiTrans('Tegund vafraköku', $locale) }}</td>
                                <td>{{ aiTrans('Tilgangur', $locale) }}</td>
                                <td>{{ aiTrans('Aukaupplýsingar', $locale) }}</td>
                            </tr>
                            <tr>
                                <td>{{ aiTrans('Nauðsynlegar vafrakökur', $locale) }}</td>
                                <td>{{ aiTrans('Þessar vafrakökur eru nauðsynlegar til að leyfa þér að vafra um vefsíðuna og nota eiginleika sem þú hefur óskað eftir. Þeir eru notaðir til að veita þér efni okkar, vörur og þjónustu sem þú hefur óskað eftir. Slíkar vafrakökur eru ómissandi til að hjálpa tækinu þínu að hlaða niður eða streymir upplýsingum svo að þú getir vafrað um vefsíðuna, notað eiginleika hennar, og snúið aftur á síður sem þú hefur heimsótt áður.', $locale) }}</td>
                                <td>{{ aiTrans('Þessar vafrakökur safna persónuupplýsingum um þig, svo sem notandanafn og síðasta innskriftardag, og greina þig sem skráð inn á vefsíðuna. Þessar vafrakökur eru eytt þegar þú lokar vafranum þínum (aðfarakökur).', $locale) }}</td>
                            </tr>
                            <tr>
                                <td>{{ aiTrans('Funkun vafrakökur', $locale) }}</td>
                                <td>{{ aiTrans('Þessar vafrakökur eru notaðar til að viðurkenna þig þegar þú snýr aftur á vefsíðuna og leyfa okkur að muna val þín og óskir.', $locale) }}</td>
                                <td>{{ aiTrans('Þessar vafrakökur lifa af lokun vafrans þíns, og vara til gildistíma þeirra.', $locale) }}</td>
                            </tr>
                            <tr>
                                <td>{{ aiTrans('Frammistöðu vafrakökur', $locale) }}</td>
                                <td>{{ aiTrans('Þessar vafrakökur eru notaðar til að veita samþætt tölfræði um frammistöðu vefsíðunnar og til að prófa og bæta slíka frammistöðu, til að veita betri notendaupplifun. Að auki leyfa þær okkur að framkvæma greiningaraðgerðir á vefsíðunni.', $locale) }}</td>
                                <td>{{ aiTrans('Þessar vafrakökur safna nafnlausu gögnum sem tengjast ekki greinanlegum eða greinanlegum einstaklingum. Þessar vafrakökur eru gildar í mismunandi tíma; sumar eru eytt þegar þú lokar vafranum, á meðan aðrar hafa ótilgreinda giltíð.', $locale) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </figure>
                <p>{{aiTrans('Blokkun og eyðing vafrakaka')}}</p>
                <p>{{aiTrans('Þú getur breytt stillingum í vafranum þínum til að blokka og eyða sumum eða öllum vafrakökunum. Vinsamlegast sjáðu hér að neðan tenglar á leiðbeiningar um hvernig á að gera þetta fyrir sumar af vinsælustu vafrunum:')}}</p>
                <ul class="wp-block-list">
                    <li>Firefox</li>
                    <li>Microsoft Edge</li>
                    <li>Google Chrome</li>
                    <li>Safari</li>
                </ul>
                <p>{{aiTrans('Vinsamlegast athugaðu þó, að ef þú gerir það, gætu sum eða öll eiginleikar vefsíðunnar ekki virkað eins og ætlað var.')}}</p>
                <p>{{aiTrans('TILKYNNING UM NETSLETTINGAR')}}</p>
                <p>{{aiTrans('Á ÞESSU TÍMABIL, ÞESSA ÞJÓNUSTU STYÐUR EKKI „EKKI-FÁR-TÁKNI“ SIG.')}}</p>
                <p>{{aiTrans('8. Geymd persónuupplýsinga um þig')}}</p>
                <p>{{aiTrans('Fyrirtækið mun geyma persónuupplýsingar um þig svo lengi sem það er nauðsynlegt til að uppfylla tilgangana við vinnslu persónuupplýsinganna eins og útskýrt er í þessari stefnu, eða í lengri tíma eins og krafist er samkvæmt löggjöf, reglugerðum, stefnum og fyrirmælum sem eiga við okkur.')}}</p>
                <p>{{aiTrans('Við munum deila upplýsingum þínum með þriðja aðila viðskiptapalla í 12 mánaða tímabili og háð samþykki okkar munum við gera það í 12 mánuði til viðbótar.')}}</p>
                <p>{{aiTrans('Til að tryggja að persónuupplýsingar um þig séu ekki geymdar lengur en nauðsynlegt er, skoðum við reglulega persónuupplýsingar sem geymdar eru hjá okkur til að athuga hvort einhverjar persónuupplýsingar geti verið eytt.')}}</p>
                <p>{{aiTrans('9. Flutningur persónuupplýsinga til þriðju ríkja eða alþjóðlegra stofnana')}}</p>
                <p>{{aiTrans('Persónuupplýsingar um þig kunna að vera fluttar til þriðja ríkis (þ.e. lögsagnarumhverfi öðru en því sem þú býrð í) eða til alþjóðlegra stofnana. Í slíkum aðstæðum mun fyrirtækið grípa til viðeigandi varúðaraðgerða til að tryggja vernd persónuupplýsinga um þig og að tryggja að réttindi gagnaeigenda séu tryggð og að effektífur lagalegur úrræði séu til staðar fyrir gagnaeigendur.')}}</p>
                <p>{{aiTrans('Ef þú ert í EES (Evrópska efnahagssvæðinu) skaltu athuga að þessar varúðaraðgerðir og vernd munu vera tiltækar ef eitthvert eftirfarandi skilyrða er uppfyllt:')}}</p>
                <ul class="wp-block-list">
                    <li>{{aiTrans('Flutningurinn er til þriðja ríkis eða alþjóðlegrar stofnunar sem framkvæmdastjórn ESB hefur ákveðið að veita fullnægjandi vernd á persónuupplýsingum sem fluttar eru til þess samkvæmt 45. gr. 3. mgr. reglugerðar (ESB) 2016/679 Evrópuþingsins og ráðsins 27. apríl 2016 (GDPR).', $locale) }}</li>
                    <li>{{aiTrans('Flutningurinn fer fram samkvæmt lagalega bindandi og framkvæmanlegum tæki milli opinberra yfirvalda eða stofnana samkvæmt 46. gr. 2. mgr. a-lið GDPR; eða', $locale) }}</li>
                    <li>{{aiTrans('Flutningurinn fer fram í samræmi við staðlaðar persónuverndarreglur sem framkvæmdastjórn ESB hefur samþykkt samkvæmt 46. gr. 2. mgr. c-lið GDPR. Þær reglur sem framkvæmdastjórn ESB hefur samþykkt má finna á https://ec.europa.eu/info/law/law-topic/data-protection/data-transfers-outside-eu/model-contracts-transfer-personal-data-third-countries_en.', $locale) }}</li>
                </ul>
                <p>{{aiTrans('Þú getur óskað eftir því að fyrirtækið veiti þér upplýsingar um varúðaraðgerðir sem notaðar eru til að vernda persónuupplýsingar um þig sem fluttar eru til þriðja ríkis eða alþjóðlegrar stofnunar, með því að senda tölvupóst á eftirfarandi heimilisfang:')}} info@ {{ $website_title }}</p>
                <p>{{aiTrans('10. Vernd persónuupplýsinga um þig')}}</p>
                <p>{{aiTrans('Við innleiðum viðeigandi tæknilegar og skipulagslegar aðgerðir til að tryggja viðeigandi öryggisstig persónuupplýsinga, miðað við áhættuna sem tengist vinnslunni, sérstaklega vegna óheppinnar eða ólögmætrar eyðingar, taps, breytinga, óleyfilegs aðgangs að persónuupplýsingum sem fluttar, geymdar eða á annan hátt unnar.')}}</p>
                <p>{{aiTrans('Við getum ekki tryggt, né teljum við, að það verði algjörlega vandalaust frammistaða í tengslum við friðhelgi persónuupplýsinga þinna, og við munum ekki bera ábyrgð á neinum óbeinum, tilfallandi, afleiðingum eða refsingarlegum skaða vegna notkunar eða birtingar persónuupplýsinga um þig, þar á meðal, en ekki takmarkað við, birtingu persónuupplýsinga vegna mistaka í flutningi, óleyfilegs aðgangs þriðja aðila eða annarra orsaka utan sanngjarnra stjórn okkar.')}}</p>
                <p>{{aiTrans('Við gætum verið að þurfa, vegna lagalegra eða annarra skuldbindinga utan stjórn okkar, að flytja persónuupplýsingar um þig til þriðja aðila, svo sem opinberra yfirvalda. Í slíkum aðstæðum höfum við takmarkað stjórn yfir þeim verndunaráætlunum sem veittar eru persónuupplýsingum um þig af þeim þriðju aðilum.')}}</p>
                <p>{{aiTrans('Allur flutningur persónuupplýsinga í gegnum internetið getur ekki verið að fullu öruggur. Því getur fyrirtækið ekki tryggt vernd persónuupplýsinga um þig þegar þær eru fluttar í gegnum internetið til okkar.')}}</p>
                <p>{{aiTrans('11. Tenglar á vefsíður þriðja aðila')}}</p>
                <p>{{aiTrans('Vefsíðan gæti veitt tengla á vefsíður og/eða forrit þriðja aðila. Fyrirtækið hefur ekki stjórn á slíkum vefsíðum og forritum, né söfnun og/eða vinnslu persónuupplýsinga um þig af slíkum vefsíðum og forritum, og við erum ekki ábyrg fyrir slíkum vefsíðum og forritum, né persónuverndar- og gögnaverndarstefnum þeirra og athöfnum. Þessi stefna á ekki við um aðgerðir sem framkvæmdar eru í gegnum slíkar vefsíður og/eða forrit.', $locale) }}</p>
                <p>{{aiTrans('Hvenær sem þú færð aðgang að vefsíðum þriðja aðila og/eða forritum, ráðleggjum við þér að skoða vandlega persónuverndarstefnu þeirra áður en þú notar slíkar vefsíður og/eða forrit og áður en þú gefur upp persónuupplýsingar um þig.', $locale) }}</p>
                <p>{{aiTrans('13. Réttindi þín í tengslum við persónuupplýsingar um þig')}}</p>
                <p>{{aiTrans('Almennt hefurðu rétt til að óska eftir því að við veitum þér staðfestingu á því hvort persónuupplýsingar um þig séu unnar hjá okkur, að biðja um að skoða slíkar upplýsingar, að leiðrétta ef við á, og að eyða persónuupplýsingum sem ekki eru lengur nauðsynlegar fyrir okkur. Þú gætir einnig takmarkað samþykki þitt fyrir ákveðinni vinnslu persónuupplýsinga þinna.', $locale) }}</p>
                <p>{{aiTrans('Ef þú ert í EES skaltu lesa þennan kafla hér að neðan:')}}</p>
                <p>{{aiTrans('Þú hefur rétt til eftirfarandi réttinda í tengslum við persónuupplýsingar um þig. Til að nýta þessi réttindi geturðu sent beiðni um að nýta réttindi þín á eftirfarandi netfang:')}}</p>
                <p>{{aiTrans('Réttur til aðgangs')}}</p>
                <p>{{aiTrans('Þú hefur rétt til að fá frá fyrirtækinu staðfestingu á því hvort persónuupplýsingar um þig séu unnar, og, ef svo er, aðgang að persónuupplýsingunum og eftirfarandi upplýsingum: (1) tilgangar vinnslunnar; (2) flokka persónuupplýsinga sem um ræðir; (3) móttakendur eða flokka móttakenda sem persónuupplýsingar hafa verið eða verða afhjúpaðar, sérstaklega móttakendur í þriðju ríkjum utan Evrópska efnahagssvæðisins (EES) eða alþjóðlegum stofnunum; (4) ef mögulegt er, áætlaðan tímabil sem persónuupplýsingar verða geymdar, eða, ef ekki er mögulegt, þau skilyrði sem notuð eru til að ákvarða það tímabil; (5) tilvist réttindanna til að óska eftir leiðréttingu eða eyðingu persónuupplýsinga eða takmörkun á vinnslu persónuupplýsinga um þig eða að mótmæla slíkri vinnslu; (6) réttur til að leggja fram kvörtun hjá eftirlitsaðila; (7) ef persónuupplýsingar eru ekki safnaðar frá þér, allar tiltækar upplýsingar um uppruna þeirra; (8) tilvist prófíla; og (9) ef persónuupplýsingar eru fluttar til þriðja ríkis utan EES eða alþjóðlegrar stofnunar, nauðsynlegar varúðaraðgerðir varðandi flutninginn.', $locale) }}</p>
                <p>{{aiTrans('Fyrirtækið mun veita afrit af persónuupplýsingunum sem unnar eru og getur krafist sanngjarnrar greiðslu fyrir allar frekari afrit sem óskað er eftir af þér. Ef þú gerir beiðnina með rafrænum hætti, og nema annað sé óskað af þér, verða upplýsingarnar veittar í algengum rafrænum sniði.', $locale) }}</p>
                <p>{{aiTrans('Réttur til að fá afrit af persónuupplýsingunum skal ekki skaða réttindi og frelsi annarra. Þess vegna, ef beiðnin skaðar réttindi og frelsi annarra, getur fyrirtækið ekki uppfyllt beiðnina þína eða gert það á takmarkaðan hátt.', $locale) }}</p>
                <p>{{aiTrans('Réttur til leiðréttingar')}}</p>
                <p>{{aiTrans('Þú hefur rétt til að fá frá fyrirtækinu leiðréttingu á ranglegum persónuupplýsingum um þig. Með hliðsjón af tilgangi vinnslunnar hefurðu rétt til að óska eftir því að ófullnægjandi persónuupplýsingar um þig séu fylltar út, þar á meðal með því að veita viðbótar yfirlýsingu.', $locale) }}</p>
                <p>{{aiTrans('Réttur til eyðingar')}}</p>
                <p>{{aiTrans('næstu skilyrði gilda: (a) persónuupplýsingar eru ekki lengur nauðsynlegar í tengslum við tilganginn sem þær voru safnaðar eða meðhöndlaðar; (b) þú afturkallar samþykki sem vinnslan er byggð á og enginn annar lagalegur grundvöllur er fyrir vinnslunni; (c) þú mótmælir á hverjum tíma, á grundvelli tengdra aðstæðna, vinnslu persónuupplýsinga um þig sem byggir á lögmætum hagsmunum sem við stöndum fyrir eða þriðji aðili, og engar yfirgripandi lögmætar ástæður eru fyrir vinnslunni; (d) þú mótmælir vinnslu persónuupplýsinga um þig í beinni markaðssetningu; (e) persónuupplýsingarnar hafa verið unnar ólöglega; eða (f) persónuupplýsingar um þig þurfa að vera eytt til að uppfylla lagaskyldu í Evrópusambandinu eða aðildarríkjum sem fyrirtækið er háð.', $locale) }}</p>
                <p>{{aiTrans('Þetta réttur er ekki viðeigandi í því skyni að vinnslan sé nauðsynleg (a) til að uppfylla lagaskyldu sem krafist er um vinnslu samkvæmt lögum Evrópusambandsins eða aðildarríkja sem fyrirtækið er háð; eða (b) til að stofna, framkvæma eða verja lögfræðilegar kröfur.', $locale) }}</p>
                <p>{{aiTrans('Réttur til takmörkunar á vinnslu')}}</p>
                <p>{{aiTrans('Þú hefur rétt til að fá frá fyrirtækinu takmörkun á vinnslu persónuupplýsinga um þig ef eitt af eftirfarandi gildir: (a) nákvæmni persónuupplýsinga er mótmælt af þér, í tíma sem gerir fyrirtækinu kleift að staðfesta nákvæmni persónuupplýsinga um þig; (b) vinnslan er ólögleg og þú andmælir eyðingu persónuupplýsinga um þig og krafist takmörkunar á notkun þeirra í staðinn; (c) fyrirtækið þarf ekki lengur persónuupplýsingar um þig í þeim tilgangi sem unnar eru, en persónuupplýsingar eru nauðsynlegar fyrir þig til að stofna, framkvæma eða verja lögfræðilegar kröfur; (d) ef vinnslan persónuupplýsinga um þig er nauðsynleg í því skyni að lögmætir hagsmunir sem fyrirtækið eða þriðji aðili hefur, nema við sönnum öfluga lögmætar ástæður fyrir vinnslunni sem víkja fyrir hagsmunum, réttindum og frelsi þínu eða til að stofna, framkvæma eða verja lögfræðilegar kröfur; eða (e) ef persónuupplýsingar um þig eru unnar í beinni markaðssetningu, þar á meðal prófíla, að því leyti sem það tengist slíkri beinni markaðssetningu.', $locale) }}</p>
                <p>{{aiTrans('Ef vinnslan persónuupplýsinga um þig hefur verið takmörkuð að beiðni þinni, skal slíkar persónuupplýsingar, að undanskildum geymslu, aðeins vera unnar með samþykki þínu eða til að stofna, framkvæma eða verja lögfræðilegar kröfur eða til að vernda réttindi annarra einstaklinga eða lagalegra aðila eða vegna mikilvægra almannahagsmuna Evrópusambandsins eða aðildarríkja.', $locale) }}</p>
                <p>{{aiTrans('Réttur til gagnaflutnings')}}</p>
                <p>{{aiTrans('Þú hefur rétt til að fá persónuupplýsingar um þig, sem þú hefur veitt fyrirtækinu, í uppbyggðu, almennt notaðu og vélarlesanlegu sniði, auk þess að eiga rétt á að senda slíkar persónuupplýsingar til annars stjórnanda, ef (a) vinnslan er byggð á samþykki þínu eða á samningi sem þú ert aðili að, og (b) vinnslan er framkvæmd með sjálfvirkum hætti.', $locale) }}</p>
                <p>{{aiTrans('Við framkvæmd rétt þíns til gagnaflutnings hefurðu rétt til að persónuupplýsingar um þig séu fluttar beint frá fyrirtækinu til annars stjórnanda, þar sem tæknilega er mögulegt. Framkvæmd rétt þíns til gagnaflutnings skaðar ekki réttindi þín og fyrirtækisins undir réttinum til eyðingar. Að auki skal réttur til gagnaflutnings ekki skaða réttindi og frelsi annarra.', $locale) }}</p>
                <p>{{aiTrans('Réttur til mótmæla')}}</p>
                <p>{{aiTrans('Þú hefur rétt til að mótmæla á hverju stigi, á grundvelli tengdra aðstæðna, vinnslu persónuupplýsinga um þig sem byggist á lögmætum hagsmunum sem fyrirtækið eða þriðji aðili hefur, þar á meðal prófíla byggða á slíkum lögmætum hagsmunum. Í slíkum tilvikum munum við ekki lengur vinna persónuupplýsingar um þig, nema við sönnum öfluga lögmætar ástæður fyrir vinnslunni sem víkja fyrir hagsmunum, réttindum og frelsi þínu eða til að stofna, framkvæma eða verja lögfræðilegar kröfur.', $locale) }}</p>
                <p>{{aiTrans('Þú hefur rétt til að mótmæla á hverju stigi vinnslu persónuupplýsinga um þig í beinni markaðssetningu, þar á meðal prófíla, að því leyti sem það tengist slíkri beinni markaðssetningu.', $locale) }}</p>
                <p>{{aiTrans('Réttur til að afturkalla samþykki')}}</p>
                <p>{{aiTrans('Þú getur afturkallað samþykki þitt veitt okkur í því skyni að vinna persónuupplýsingar um þig hvenær sem er, án þess að áhrifum á lögmætan vinnslu sem byggist á samþykki þínu áður en það er afturkallað.', $locale) }}</p>
                <p>{{aiTrans('Réttur til að leggja fram kvörtun hjá eftirlitsaðila')}}</p>
                <p>{{aiTrans('Þú hefur rétt til að leggja fram kvörtun hjá eftirlitsaðila sem stofnaður er af aðildarríki til að vernda grundvallarréttindi og frelsi einstaklinga í tengslum við vinnslu persónuupplýsinga innan Evrópusambandsins.', $locale) }}</p>
                <p>{{aiTrans('Réttindi þín í tengslum við persónuupplýsingar um þig, eins og útskýrt er í þessum kafla 13, kunna að takmarkast af lögum Evrópusambandsins eða aðildarríkja sem fyrirtækið er háð.', $locale) }}</p>
                <p>{{aiTrans('Við munum veita þér upplýsingar sem óskað er eftir samkvæmt réttindum þínum sem útskýrð er í þessum kafla 13, án óeðlilegs dráttar og í öllum tilvikum innan eins mánaðar frá móttöku beiðninnar. Þeir tímar geta verið framlengdir um tvo frekari mánuði ef þörf krefur, miðað við flækjur og fjölda beiðnanna. Við munum upplýsa þig um hverja slíka framlengingu innan eins mánaðar frá móttöku beiðninnar, ásamt ástæðunum fyrir dráttinum.', $locale) }}</p>
                <p>{{aiTrans('Upplýsingarnar sem óskað er eftir samkvæmt réttindum þínum eins og útskýrt er í þessum kafla 13 verða veittar án endurgjalds, nema annað sé tekið fram í þessum kafla 13. Þegar beiðnir eru augljóslega óraunhæfar eða of mikilvægir, sérstaklega vegna endurtekinnar eðlis, gætum við annað hvort (a) krafist sanngjarnrar greiðslu, miðað við stjórnunarkostnað við að veita upplýsingarnar eða samskipti eða framkvæmdina sem óskað er um; eða (b) neitað að fara að beiðninni.', $locale) }}</p>
                <p>{{aiTrans('Fyrirtækið getur krafist þess að þú veitir frekari upplýsingar sem nauðsynlegar eru til að staðfesta auðkenni þitt til að uppfylla beiðnina þína samkvæmt réttindum þínum eins og útskýrt er í þessum kafla 13, ef við höfum skynsamlegar efasemdir um auðkenni einstaklingsins sem gerir beiðnina.', $locale) }}</p>
                <p>{{aiTrans('12. Breytingar á þessari stefnu')}}</p>
                <p>{{aiTrans('Við gætum breytt, af og til, skilmálum þessarar stefnu. Hvenær sem við breytum þessari stefnu munum við tilkynna þér um slíkar breytingar með því að birta uppfærðu stefnuna á vefsíðunni. Að auki, þegar við gerum verulegar breytingar á þessari stefnu, munum við reyna að upplýsa þig um slíkar breytingar með samskiptaleiðum sem við teljum skynsamlega viðeigandi til að upplýsa þig um slíkar breytingar og með því að birta tilkynningu um slíkar breytingar á vefsíðunni. Nema annað sé tekið fram, verða allar breytingar virkar við birtingu uppfærðu stefnunnar á vefsíðunni okkar.', $locale) }}</p>
            </div>

        </div>
    </div>
</section>
@endsection
