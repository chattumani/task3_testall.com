    <header>
        <!-- Main Navbar -->
        <nav class="uk-container uk-navbar">
            <div class="uk-navbar-left">
                <ul class="uk-navbar-nav">
                    <li class="uk-active">
                        <a href="{{route('home',$country)}}" class="logo">{{ $website_title }}</a>
                    </li>
                </ul>
            </div>

            <div class="uk-navbar-right uk-hidden@s">
                <div class="uk-inline">
                    <button class="mob-button" uk-navbar-toggle-icon type="button"></button>
                    <div class="uk-width-large" uk-dropdown="mode: click">
                        <ul class="mob-menu">
                            <li><a href="{{ route('contact', $country) }}">{{aiTrans('Kapcsolat')}}</a></li>
                        </ul>
                        <ul class="mob-menu">
                            <li><a href="{{ route('contact', $country) }}">{{aiTrans('Rólunk')}}</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="uk-navbar-right uk-visible@s">
                <ul class="uk-navbar-nav header-nav uk-light">
                    <li><a class="uk-text-large current-menu" href="{{ route('contact', $country) }}">{{aiTrans('Kapcsolat')}}</a></li>
                    <li><a class="uk-text-large current-menu" href="{{ route('about', $country) }}">{{aiTrans('Rólunk')}}</a></li>
                </ul>
            </div>

        </nav>
    </header>

    <div id="content" class="site-main">

        <div id="primary" class="content-area">

            <main id="main" role="main">
