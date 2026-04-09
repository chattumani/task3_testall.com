<header>
    <!-- Main Navbar -->
    <nav class="uk-container uk-navbar">
        <div class="uk-navbar-left">
            <ul class="uk-navbar-nav">
                <li class="uk-active">
                    <a href="{{ route('home', $country) }}" class="logo">{{ $website_title }}</a>
                </li>
            </ul>
        </div>
        <div class="uk-navbar-center uk-visible@s">
            <ul class="uk-navbar-nav header-nav uk-light">
                <li><a class="uk-text-large current-menu" href="{{ route('about', $country) }}">{{aiTrans("私達について")}}</a></li>
                {{-- <li><a class="uk-text-large" href="login.php">アクセソ</a></li> --}}
                <li><a class="uk-text-large" href="{{ route('contact', $country) }}">{{aiTrans("お問合せ")}}</a></li>
            </ul>



        </div>

        <div class="uk-navbar-right uk-hidden@s">
            <div class="uk-inline">
                <button class="mob-button" uk-navbar-toggle-icon type="button"></button>
                <div class="uk-width-large" uk-dropdown="mode: click">
                    <ul class="mob-menu">
                        <li><a href="{{ route('about', $country) }}">{{aiTrans("私達について")}}</a></li>
                        {{-- <li><a href="login.php">アクセソ</a></li> --}}
                        <li><a href="{{ route('contact', $country) }}">{{aiTrans("お問合せ")}}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
</header>

<div id="content" class="site-main">

    <div id="primary" class="content-area">

        <main id="main" role="main">