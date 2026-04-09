@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Ota rohkeasti yhteyttä - autamme mielellämme" }}</title>
    <meta name="description" content="{{ "$website_title sivustolla olemme valmiita auttamaan sinua kryptovaluuttakaupassasi ja vastaamaan kysymyksiisi." }}" />
@endpush

@section('content')

<!-- Hero -->
<section class="uk-section uk-section-large hero-section">
    <div class="uk-container hero-container hero-about">
        <div class="hero-inner">

            <div class="uk-flex-middle uk-grid-large" uk-grid>

                <div class="uk-width-expand@s">
                    <div class="hero-meta">
                        <h1 class="uagb-heading-text">
                            {{ aiTrans('Ota yhteyttä I[website_title] 3.4 (X7) -sovellustiimiin (& uusin sovelluksen versio I[website_title] 3.4)  ?', $locale, [
                                'website_title' => $website_title,
                            ]) }}
                            </h1>
                        <p><strong>{{aiTrans('Arvostamme vilpittömästi kyselyitäsi ja panostasi.')}}</strong></p>
                        <p class="desc">{{aiTrans('Näkemyksesi on ratkaisevan tärkeä jatkuvalle kasvulle ja sitoutumisellemme poikkeukselliseen asiakaspalveluun.')}}</p>
                    </div>
                </div>

                <div class="uk-width-auto@s order-1">
                    <div class="hero-form">
                        <h3>{{aiTrans('Ota yhteyttä & Ilmainen rekisteröinti')}}</h3>
                        @include('frontend.fi.components.form')
                    </div>
                </div>

            </div>


        </div>
    </div>
    <div class="gb-shape gb-shape-1"><svg class="shape shape-bottom" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 350" preserveAspectRatio="none">
            <path d="M1200 336.7V350H0V0s22.4 276.4 1200 336.7z"></path>
        </svg></div>
</section>

<section class="uk-section">
    <div class="uk-container">
        <div uk-grid>
            <div class="uk-width-1-2@s">
                <h2>
                    {{ aiTrans('Aloita merkityksellinen keskustelu I[website_title] 3.4in kanssa', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                    </h2>
                <p><strong>{{aiTrans('Olemme täällä kuuntelemassa ja osallistumassa')}}</strong></p>
                <p>
                    {{ aiTrans('I[website_title] 3.4 on omistautunut rakentamaan merkittäviä yhteyksiä, jotka tuottavat positiivisia tuloksia. Halusitpa sitten ymmärtää palveluitamme, tarvitset apua tai haluat jakaa ajatuksiasi, takaamme tarkkaavaisen kuuntelumme.', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                    </p>
                <p>{{aiTrans('Arvostamme näkemyksiänne ja olemme jatkuvasti valmiita osallistumaan hedelmällisiin keskusteluihin. Ota yhteyttä viipymättä, niin aloitetaan perusteellinen keskustelu.')}}</p>

                


                <p class="contact-info"><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 384 512">
                            <path fill="currentColor" d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path>
                        </svg></span><span class="gb-headline-text">WeWork 8 Cross Street: 8, Cross Street 048424</span></p>

            </div>
            <div class="uk-width-1-2@s">
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7977.609598347804!2d103.8498!3d1.291477!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31da19a1283731d5%3A0x12d0ad46eb38d154!2s109%20North%20Bridge%20Rd%2C%20Singapore%20179097!5e0!3m2!1sen!2snl!4v1727447346937!5m2!1sen!2snl" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>

@endsection
