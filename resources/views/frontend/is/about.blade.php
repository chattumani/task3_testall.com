@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title | Þekktu heimasíðu okkar betur" }}</title>
    <meta name="description" content="{{ "$website_title Þú getur styrkt þekkingu þína í dulritunargjaldmiðlaviðskiptum með okkar fræðslu og verkfærum." }}" />
@endpush
@section('content')

<section class="bnr-section">
    <div class="uk-container">
        <div class="uk-text-center">
            <h1>Um {{ $website_title }}</h1>
        </div>
    </div>
</section>

<section class="uk-section uk-section-muted">
    <div class="uk-container">

        <div uk-grid>
            <div class="uk-width-1-3@s">
                <h2 class="tg heading-br">{{aiTrans('Hvað er')}} {{ $website_title }} ?</h2>
            </div>
            <div class="uk-width-expand@s">
                <p>
                    
                    {{ aiTrans(
                        'Með því að gerast metinn meðlimur [website_title] samfélagsins opnarðu óviðjafnanlegan aðgang að leiðandi hugbúnaði fyrir viðskipti með dulritunargjaldmiðla. Fegurð vettvangsins okkar liggur í getu hans til að koma til móts við einstaklinga sem hafa enga fyrri reynslu eða færni í viðskiptum.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
                <p>{{aiTrans('Faðmaðu fjöldann allan af kostum sem pallurinn okkar býður upp á. Hugbúnaðurinn okkar sér um gagnasöfnun, framkvæmir ítarlega greiningu, tekur skynsamlegar og óhlutdrægar ákvarðanir og framkvæmir óþreytandi viðskipti fyrir þína hönd og starfar nánast samfellt allan daginn.')}}</p>
                <p>
                    {{ aiTrans(
                        '[website_title] er meira en bara sjálfvirkur viðskiptahugbúnaður; það er alhliða viðskiptasamfélag á netinu. Sem meðlimur geturðu notið ávinningsins af óaðfinnanlegum, sjálfvirkum og arðbærum viðskiptum með dulritunargjaldmiðil frá þægindum heima hjá þér.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
                <p>
                    {{ aiTrans(
                        '[website_title] sem einkennist af óvenjulegum hraða sínum, hefur getu til að greina markaðsþróun hratt og framkvæma sjálfvirkar viðskiptaaðgerðir og fara fram úr mörgum öðrum viðskiptahugbúnaði um ótrúlega 0,01 sekúndu. Vertu á undan kúrfunni og hámarkaðu viðskiptamöguleika þína með nýjustu vettvangi okkar.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
                <a class="cu-button cu-button-2 uk-text-center uk-text-left@s uk-margin-small-top" href="{{ route('home', $country) }}"><span class="uk-margin-small-right">FÁÐU AÐGANG AÐ {{ $website_title }} NÚNA</span><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 256 512">
                            <path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path>
                        </svg></span></a>
            </div>
        </div>
    </div>

</section>

<div class="gb-container-flex">
    <div class="gc-col gc-bg"></div>
    <div class="gc-col order-1">
        <h3 class=""><strong>
            {{ aiTrans(
                'Ávinningurinn af [website_title] hugbúnaði',
                $locale,
                ['website_title' => $website_title],
            ) }}
            </strong></h3>
        <p>
            {{ aiTrans(
                'Einn af áberandi eiginleikum [website_title] er óvenjulegur hæfileiki þess til að safna stöðugt og greina markaðsgögn í rauntíma á skilvirkan hátt. Með því að nýta þessi gögn framkvæmir hugbúnaðurinn okkar viðskiptapantanir hratt fyrir þig og fer yfir hraða hvers annars hugbúnaðar eða kaupmanns. En hraði er bara byrjunin – [website_title] gengur lengra með því að framkvæma viðskipti byggð á tölfræðilegri greiningu, rökréttri röksemdafærslu og stærðfræðilegum reikniritum, algjörlega laus við mannlegar tilfinningar og gildrur tilfinningaviðskipta.',
                $locale,
                ['website_title' => $website_title],
            ) }}
            </p>
        <p>
            {{ aiTrans(
                '[website_title] býður upp á ómetanlega eiginleika baksviðs, sem gerir þér kleift að prófa stillingar þínar út frá fyrri markaðsaðstæðum. Þetta öfluga tól tryggir að stillingarval þitt sé fínstillt fyrir hámarks arðsemi. Reglur þínar og óskir eru varðveittar og þeim er fylgt nákvæmlega, á meðan háþróaður hugbúnaðurinn okkar sér um allar þungar lyftingar.',
                $locale,
                ['website_title' => $website_title],
            ) }}
            </p>
        <p>
            {{ aiTrans(
                'Með [website_title] hefurðu sveigjanleika til að velja á milli sjálfvirkra og handvirkra viðskiptavalkosta, sem gerir þér kleift að ákvarða þátttöku þína í raunverulegum viðskiptum út frá kunnáttustigi þínu, tiltækum tíma eða persónulegum áhuga. Ennfremur geturðu stjórnað mörgum reikningum, sem veitir þér frelsi til að prófa, breyta og bera saman aðferðir. Fleiri viðskiptamöguleikar þýða fleiri tækifæri til hagnaðar með [website_title] . Stækkaðu sjóndeildarhringinn og opnaðu alla möguleika viðskiptaviðleitni þinna.',
                $locale,
                ['website_title' => $website_title],
            ) }}
            </p>
    </div>
</div>


<section class="uk-section">
    <div class="uk-container">
        <div class="uk-text-center">
            <a class="cu-button cu-button-2 uk-text-center uk-text-left@s uk-margin-small-top" href="{{route('home',$country)}}"><span class="uk-margin-small-right">PRÓFBIT {{ $website_title }}</span><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 256 512">
                        <path fill="currentColor" d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path>
                    </svg></span></a>
        </div>

        <div class="uk-child-width-1-3@s uk-grid-match uk-margin-large-top" uk-grid>

            <div>
                <div class="box-ico">
                    <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" height="15" width="15" fill="none" viewBox="0 0 15 15">
                            <path fill="currentColor" d="M4 1.5V4H1.5A1.5 1.5 0 000 5.5v8A1.5 1.5 0 001.5 15h8a1.5 1.5 0 001.5-1.5V11h2.5A1.5 1.5 0 0015 9.5v-8A1.5 1.5 0 0013.5 0h-8A1.5 1.5 0 004 1.5zM5.5 1a.5.5 0 00-.5.5V4h4.5A1.5 1.5 0 0111 5.5V10h2.5a.5.5 0 00.5-.5v-8a.5.5 0 00-.5-.5h-8zm0 10A1.5 1.5 0 014 9.5V5H1.5a.5.5 0 00-.5.5v8a.5.5 0 00.5.5h8a.5.5 0 00.5-.5V11H5.5z" clip-rule="evenodd" fill-rule="evenodd"></path>
                        </svg></span>
                    <h3>{{aiTrans('Hugbúnaðarlausnin')}}</h3>
                    <p>
                        {{ aiTrans(
                            '[website_title]  pallurinn hefur verið vandlega hannaður til að uppfylla tilgang sinn að vera ómetanlegt, notendavænt tæki fyrir kaupmenn á öllum stigum sérfræðiþekkingar. Það gerir einstaklingum kleift að eiga áreynslulaust og áhrifaríkt viðskipti með Bitcoin og aðra dulritunargjaldmiðla með mestu þægindum.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans(
                            'Með [website_title]  geturðu verið hluti af aðgerðinni án þess að þurfa að fjárfesta verulegan tíma og fyrirhöfn í að rannsaka viðskipti með dulritunargjaldmiðla eða greina markaðsupplýsingar og þróun. Þeir dagar eru liðnir af því erfiða verkefni að læra að eiga viðskipti og sigla um margbreytileika hugsanlegra arðbærra viðskipta. [website_title]  veitir lausnina sem gerir þér kleift að hefja viðskipti án fyrri þekkingar eða reynslu, sem krefst lágmarks tíma og fyrirhafnar af þinni hálfu.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        
                        {{ aiTrans(
                            'Með því að virkja kraft [website_title]  geturðu kafað inn í heim dulritunargjaldmiðlaviðskipta með sjálfstrausti og auðveldum hætti. Pallurinn okkar er hannaður til að einfalda viðskiptaferlið, sem gerir þér kleift að einbeita þér að því að taka upplýstar ákvarðanir og hámarka viðskiptamöguleika þína. Upplifðu hið óaðfinnanlega og notendavæna eðli [website_title]  og farðu í viðskiptaferðina þína með óviðjafnanlegum auðveldum og skilvirkni.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>

            <div>
                <div class="box-ico">
                    <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" height="15" width="15" fill="none" viewBox="0 0 15 15">
                            <path fill="currentColor" d="M4 4V1.5A1.5 1.5 0 015.5 0h8A1.5 1.5 0 0115 1.5v8a1.5 1.5 0 01-1.5 1.5H11v2.5A1.5 1.5 0 019.5 15h-8A1.5 1.5 0 010 13.5v-8A1.5 1.5 0 011.5 4H4zm6 1v5H5V5h5z" clip-rule="evenodd" fill-rule="evenodd"></path>
                        </svg></span>
                    <h3>
                        {{ aiTrans(
                            '[website_title] Trader Review',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </h3>
                    <p>
                        {{ aiTrans(
                            '[website_title] hugbúnaður, áreiðanlegt viðskiptatæki, býður upp á bæði handvirka og fullkomlega sjálfvirka valkosti, sem tryggir nákvæma framkvæmd cryptocurrency-viðskipta fyrir þína hönd. Ólíkt öðrum Bitcoin gjaldeyrisviðskiptahugbúnaði, starfar [website_title] á háþróuðum reikniritum sem greina nákvæmlega markaðsgögn, sem leiðir til ótrúlegrar nákvæmni upp á 99,4%. Það sem aðgreinir [website_title] er óviðjafnanlegur hraðakostur hans upp á 0,01 sekúndu, sem gerir það að kjörnum vali fyrir kaupmenn.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans(
                            '[website_title] sem er viðurkennt af virtu bandarísku viðskiptasamtökunum, hefur tryggt sér efsta sætið í viðskiptahugbúnaðarflokknum, sem styrkir orðspor sitt enn frekar. Að auki útilokar vefbundið eðli þess þörfina fyrir niðurhal, og fær samþykki frá virtum vírusvarnarfyrirtækjum fyrir öruggri starfsemi þess. Faðmaðu háþróaða tækni [website_title] og upplifðu óviðjafnanlega nákvæmni og áreiðanleika sem það hefur í för með sér fyrir viðskipti þín með dulritunargjaldmiðla.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>

            <div>
                <div class="box-ico">
                    <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" height="15" width="15" fill="none" viewBox="0 0 15 15">
                            <path fill="currentColor" d="M4 4H1.5A1.5 1.5 0 000 5.5v8A1.5 1.5 0 001.5 15h8a1.5 1.5 0 001.5-1.5V11h2.5A1.5 1.5 0 0015 9.5v-8A1.5 1.5 0 0013.5 0h-8A1.5 1.5 0 004 1.5V4zm1-2.5a.5.5 0 01.5-.5h8a.5.5 0 01.5.5v8a.5.5 0 01-.5.5h-8a.5.5 0 01-.5-.5v-8z" clip-rule="evenodd" fill-rule="evenodd"></path>
                        </svg></span>
                    <h3>{{aiTrans('Dragons Den')}}</h3>
                    <p>
                        
                        {{ aiTrans(
                            '[website_title] hugbúnaðurinn er algjörlega ótengdur hinu alræmda Dragons Den Scam. Dragons Den starfar sem svikul beita-og-skipta kerfi, ranglega birta sig sem nýstárlegan gangsetningarhugbúnað til að tæla grunlausa notendur til að fjárfesta í svindli. Það er mikilvægt að viðurkenna að Dragons Den var aldrei með ekta [website_title] hugbúnaðinn í sjónvarpsþættinum sínum, né heldur þátturinn eða leikarar hans aðhyllast það.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        
                        {{ aiTrans(
                            'Það er óheppilegt að Dragons Den hagnýtti sér orðspor hins ósvikna hugbúnaðar og fræga fólksins sem tengist sýningunni til að blekkja einstaklinga og svindla á harðöfluðu fé þeirra. Vinsamlegast hafðu í huga að [website_title] hugbúnaður hefur engin tengsl við sviksamlega starfsemi Dragons Den. Við vörum þig eindregið við að taka þátt í auglýsingum eða útgáfum sem setja fram staðlausar fullyrðingar varðandi hugbúnaðinn okkar. Öryggi þitt og fjárhagsleg velferð eru okkur afar mikilvæg.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="uk-section uk-text-center uk-section-dark">
    <div class="uk-container">
        <h2 class="tg">{{aiTrans('Kafaðu inn í svið tækifæra með sjálfstrausti með því að skrá þig á öruggan hátt')}} <br>{{ $website_title }} .</h2>
        <a class="cu-button uk-text-center uk-text-left@s uk-margin-small-top" href="{{route('home',$country)}}">{{aiTrans('SKRÁÐIÐ ÖRYGGI')}}</a>
    </div>

</section>
@endsection
