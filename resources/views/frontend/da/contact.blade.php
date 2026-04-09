@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Forbind hurtigt med os" }}</title>
    <meta name="description" content="{{ "Oplever du udfordringer med handel i kryptovaluta? Vores erfarne besætning på  $website_title  står altid klar til at stille op. Tøv ikke med at komme i kontakt med os!" }}" />
@endpush

@section('content')

<section class="bnr-section">
    <div class="uk-container">
        <div class="uk-text-center">
            <h1>
                {{ aiTrans('Kontakt os – [website_title]', $locale, [
                            'website_title' => $website_title,
                        ]) }}
                </h1>
        </div>
    </div>

</section>

<section class="uk-section">
    <div class="uk-container">

        <div uk-grid>

            <div class="uk-width-1-2@s">
                <h2 class="heading-br gre">{{aiTrans('Ønsker du at komme i kontakt med')}} <a href="{{ route('home', $country) }}" data-type="page" data-id="3554">{{ $website_title }}</a> {{aiTrans('? Her er alt, hvad du skal gøre for at kontakte os.')}}</h2>
                <p><strong>{{aiTrans('Du kan bruge vores kontaktformular eller sende os en e-mail!')}}</strong></p>
                <p>{{aiTrans('Vidste du, at du nemt kan komme i kontakt med vores team ved at skrive til os? Vi sætter en ære i vores dedikerede, venlige og hjælpsomme kundeservice, som er tilgængelig 24/7, 365 dage om året for at yde support til vores værdsatte brugere.')}}</p>
                <p>{{aiTrans('Det er vigtigt at bemærke, at vores kundesupportteam er specialiseret i at håndtere teknisk support og generelle forespørgsler.')}}</p>
                <p>{{aiTrans('For at strømline processen tilbyder vi en praktisk Kontakt os-formular, der giver dig mulighed for hurtigt at kontakte en af ​​vores dedikerede kundesupportrepræsentanter.')}}</p>
            </div>

            <div class="uk-width-1-2@s">
                <div class="contact-form">
                    <form action="" class="login-from uk-grid-small" uk-grid id="opt-form" method="post" name="optInForm">

                        <div class="uk-width-1-1@s">
                            <label for="form-fornavn">Fornavn</label>
                            <input class="uk-input" placeholder="Fornavn" data-input="fornavn" id="form-fornavn" name="fornavn"
                                type="text">
                        </div>

                        <div class="uk-width-1-1@s">
                            <label for="form-efternavn">Efternavn</label>
                            <input class="uk-input" placeholder="Efternavn" data-input="efternavn" id="form-efternavn" name="efternavn"
                                type="text">
                        </div>

                        <div class="uk-width-1-1@s">
                            <label for="form-email">E-mail</label>
                            <input class="uk-input" placeholder="E-mail" data-input="email" id="form-email" name="email"
                                type="email">
                        </div>

                        <div class="uk-width-1-1@s">
                            <label for="form-phone">phone</label>
                            <input  class="uk-input phonejs" placeholder="100 123 4567" data-input="phone" id="form-phone" name="phone"
                                type="text">
                        </div>

                        <div class="uk-width-1-1@s">
                            <label for="form-besked">Besked</label>
                            <textarea class="uk-textarea" rows="5" placeholder="Besked" name="besked"
                                type="textarea"></textarea>
                        </div>


                        <div class="uk-width-1-1@s">
                            <button class="from-submit" data-button="submit" id="optInForm-btn">
                                Send besked </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

</section>


<section class="uk-section uk-section-muted">
    <div class="uk-container">
        <div class="uk-grid-large uk-child-width-1-3@s" uk-grid>
            <div>
                <div>
                    <img src="{{ asset('frontend/assets/da/dist') }}/images/contact-03.png" alt="">
                </div>
            </div>
            <div>
                <div>
                    <h3 class="heading-br uk-text-bold gre">{{aiTrans ('For alle handelsforespørgsler')}}</h3>
                    <p>{{aiTrans('Hvis du har en specifik handelsforespørgsel, bedes du kontakte din partnermægler. Hvis du ikke har en kontoopsætning hos en betroet mæglerpartner, så lad os det vide, og vi vil gøre vores bedste for at hjælpe. Hvis du ikke kan få support fra din handelspartner, så lad os det vide, og vi vil gøre vores bedste for at hjælpe dig med dit problem.')}}</p>
                </div>
            </div>
            <div>
                <div>
                    <h3 class="heading-br uk-text-bold gre">{{aiTrans('Kundesupporttider')}}</h3>
                    <p>
                        {{
                        aiTrans('Vores kundesupport er tilgængelig hele dagen, hver dag. I det sjældne tilfælde, hvor du ikke kan få adgang til [website_title] , kan du være sikker på, at et af vores kundeserviceteam vil svare på din forespørgsel så hurtigt som muligt.', $locale, [
                            'website_title' => $website_title,
                        ]) }}
                        </p>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="uk-section">
    <div class="uk-container">
        <div class="uk-flex-middle uk-grid-large uk-child-width-1-2@s" uk-grid>
            <div>
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7977.635964196952!2d103.851879!3d1.2830500000000002!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31da190ebfae9eaf%3A0xbbf6d74ccd54d482!2sThe%20Executive%20Centre%20-%20Ocean%20Financial%20Centre!5e0!3m2!1sru!2sua!4v1727282213106!5m2!1sru!2sua" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <div>
                <div class="contact-info uk-text-center">
                    <div class="uk-margin-medium-bottom">
                        <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 512 512">
                                <path fill="currentColor" d="M464 64H48C21.49 64 0 85.49 0 112v288c0 26.51 21.49 48 48 48h416c26.51 0 48-21.49 48-48V112c0-26.51-21.49-48-48-48zm0 48v40.805c-22.422 18.259-58.168 46.651-134.587 106.49-16.841 13.247-50.201 45.072-73.413 44.701-23.208.375-56.579-31.459-73.413-44.701C106.18 199.465 70.425 171.067 48 152.805V112h416zM48 400V214.398c22.914 18.251 55.409 43.862 104.938 82.646 21.857 17.205 60.134 55.186 103.062 54.955 42.717.231 80.509-37.199 103.053-54.947 49.528-38.783 82.032-64.401 104.947-82.653V400H48z"></path>
                            </svg></span>
                        <p>info{{'@'. $website_title }}</p>
                    </div>
                    <div>
                        <span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img" height="1em" width="1em" viewBox="0 0 384 512">
                                <path fill="currentColor" d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path>
                            </svg></span>
                        <p>Niveau 37&amp;40, Ocean Financial Centre, <br>10 Collyer Quay, Singapore 049315</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
