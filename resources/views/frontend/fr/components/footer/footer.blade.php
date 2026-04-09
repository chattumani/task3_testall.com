<footer class="footer">
    <div class="container">
        <div class="d-flex flex-column flex-md-row flex-wrap justify-content-between align-items-center">
            <a href="{{ route('home', $country) }}" class="logo">
                {{$website_title}}
            </a>
            <ul class="footer-menu">
                <li><a href="{{ route('home', $country) }}">{{aiTrans("Accueil")}}</a></li>
                <li><a href="{{ route('about', $country) }}">{{aiTrans("À Propos De La Plateforme")}}</a></li>
                <li><a href="{{ route('contact', $country) }}">{{aiTrans("Page De Contact")}}</a></li>
                {{-- <li><a href="login">Connexion</a></li> --}}
            </ul>
        </div>
   


    </div>
    <hr class="mb-0">
    <div style="background-color: #000;">
        <div class="container">
            <div class="d-flex flex-column flex-md-row flex-wrap justify-content-between align-items-center py-3">
                <div style="font-size: 15px;">{{aiTrans("Droits d'auteur © 2025 Tous droits réservés par")}} {{$website_title}}</div>
                <ul class="footer-terms-menu">
                    <li><a  href="{{ route('terms', $country) }}">{{aiTrans("Conditions d’utilisation")}}</a></li>
                    <li><a  href="{{ route('privacy', $country) }}">{{aiTrans("Confidentialité")}}</a></li>
                </ul>
            </div>
        </div>
</footer>


<div id="openModalLoading" class="modalDialog">
    <div>
        <div class="loading-spinner"></div>
    </div>
    <div class="loading-text">{{aiTrans("Nous vous mettons en relation avec le meilleur courtier pour votre région...")}}</div>
</div>
