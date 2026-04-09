
@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title | About Us" }}</title>
    <meta name="description" content="{{ "Use $website_title to develop your cryptocurrency strategies – We offer excellent tools and professional support." }}" />
        <meta name="robots" content="noindex, nofollow">

@endpush
@section('content')





    <!-- Hero -->
    <section class="uk-section uk-section-large hero-section">
        <div class="uk-container hero-container">
            <div class="hero-inner hero-about">

                <div class="uk-flex-middle" uk-grid>

                    <div class="uk-width-expand@s">
                        <div class="hero-meta">
                            <h1>{{ aiTrans('Learn more about [website_title] and the latest [website_title] version.', $locale, ['website_title' => $website_title]) }}
                            </h1>
                            <p class="desc">
                                {{ aiTrans('Step into a dynamic hub where traders of all levels thrive. We prioritize providing essential knowledge, innovative strategies, and a supportive community for every participant.') }}
                            </p>
                            <p class="desc">
                                {{ aiTrans('Step into a dynamic hub where traders of all levels thrive. We prioritize providing essential knowledge, innovative strategies, and a supportive community for every participant.') }}
                            </p>
                        </div>
                    </div>

                    <div class="uk-width-auto@s order-1">
                        <div class="hero-form">
                            <h3>{{ aiTrans('Explore the Platform – Free Registration') }}</h3>
                            @include('frontend.en.components.form')
                        </div>
                    </div>

                </div>

            </div>
        </div>
        <div class="gb-shape gb-shape-1"><svg class="shape shape-bottom" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 1200 350" preserveAspectRatio="none">
                <path d="M1200 336.7V350H0V0s22.4 276.4 1200 336.7z"></path>
            </svg></div>
    </section>

    <section class="uk-section">

        <div class="gb-shape gb-shape-1"><svg class="shape shape-top shape80 shapew" xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 1200 211.2" preserveAspectRatio="none">
                <path d="M600 188.4C321.1 188.4 84.3 109.5 0 0v211.2h1200V0c-84.3 109.5-321.1 188.4-600 188.4z"></path>
            </svg></div>

        <div class="uk-container">

            <div class="uk-text-center">
                <h2>Enhance Your Trading Experience</h2>
                <p>Our dynamic community offers exclusive opportunities to engage with experienced traders and key industry figures. They eagerly share in-depth knowledge and expertise honed over years of navigating the complexities of financial markets.</p>
            </div>

            <div class="garbox-2 uk-child-width-1-1 uk-child-width-1-2@s uk-child-width-1-4@m uk-text-center uk-margin-medium-top uk-grid-large"
                uk-grid>

                <div>
                    <div class="gar-box gar-active">
                        <h3>Expertise at Your Service</h3>
                        <p>Enjoy instant access to skilled traders and industry professionals.</p>
                    </div>
                </div>

                <div>
                    <div class="gar-box">
                        <h3>A Favorable Atmosphere for Triumph</h3>
                        <p>Designed to enhance traders' success.</p>
                        <br>
                    </div>
                </div>

                <div>
                    <div class="gar-box">
                        <h3>Abundant Resources</h3>
                        <p>A selection of educational materials and tools.</p>
                        <br>
                    </div>
                </div>

                <div>
                    <div class="gar-box">
                        <h3>Support Network</h3>
                        <p>A community fostering collaboration and growth.</p>
                        <br>
                        <br>
                        <br>
                    </div>
                </div>

            </div>

            <div class="uk-text-center uk-margin-medium-top">
                <p>Our core approach is to provide a comprehensive support framework. We go beyond mere insights and strategies, offering a tailored collection of resources that cater to traders of all levels. Our services range from extensive educational content databases focusing on various trading tactics to cutting-edge analytical tools.</p>
                <a class="cu-button" href="{{ route('home', ) }}"><strong>Dive In</strong></a>
            </div>

        </div>
    </section>
    <div class="uk-container">

        <div class="uk-text-center">
            <h2>{{ aiTrans('Enhance Your Trading Experience') }}</h2>
            <p>{{ aiTrans('Our dynamic community offers unique opportunities to engage with experienced traders and key industry figures. They eagerly share in-depth knowledge and expertise honed over years of navigating the complexities of financial markets.') }}
            </p>
        </div>

        <div class="garbox-2 uk-child-width-1-1 uk-child-width-1-2@s uk-child-width-1-4@m uk-text-center uk-margin-medium-top uk-grid-large"
            uk-grid>

            <div>
                <div class="gar-box gar-active">
                    <h3>{{ aiTrans('Expertise at Your Service') }}</h3>
                    <p>{{ aiTrans('Gain instant access to knowledgeable traders and industry professionals.') }}</p>
                </div>
            </div>

            <div>
                <div class="gar-box">
                    <h3>{{ aiTrans('A Favorable Atmosphere for Triumph') }}</h3>
                    <p>{{ aiTrans('Designed to enhance traders’ success.') }}</p>
                    <br>
                </div>
            </div>

            <div>
                <div class="gar-box">
                    <h3>{{ aiTrans('Abundant Resources') }}</h3>
                    <p>{{ aiTrans('A selection of educational materials and tools.') }}</p>
                    <br>
                </div>
            </div>

            <div>
                <div class="gar-box">
                    <h3>{{ aiTrans('Support Network') }}</h3>
                    <p>{{ aiTrans('A community fostering collaboration and growth.') }}</p>
                    <br>
                    <br>
                    <br>
                </div>
            </div>

        </div>

        <div class="uk-text-center uk-margin-medium-top">
            <p>{{ aiTrans('Our core approach is to provide a comprehensive support framework. We go beyond mere insights and strategies, offering a tailored collection of resources that cater to traders of all levels. Our services range from extensive educational content databases focusing on various trading tactics to cutting-edge analytical tools.') }}
            </p>
            <a class="cu-button" href="{{ route('home', ) }}"><strong>{{ aiTrans('Dive In') }}</strong></a>
        </div>

    </div>


    <section class="uk-section sec6 sec6-e">
        <div class="uk-container">

            <div class="uk-text-center uk-margin-medium-bottom">
                <h2 class="uk-text-white">
                    {{ aiTrans('Why Choose [website_title]?', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                    </h2>
                <p>{{ aiTrans('Participating in our trading network offers numerous opportunities. You will gain valuable insights, diverse perspectives, and an encouraging environment focused on fostering your growth. Engage with experienced traders, expand your understanding, and enhance your trading experience with us.') }}</p>
                <a class="cu-button" href="{{ route('home', ) }}"><strong>Join the Ride!</strong></a>
            </div>

        </div>
    </section>

    <section class="uk-section sec99">
        <div class="uk-container">

            <div class="uk-text-center uk-margin-medium-bottom">
                <h2>
                    {{ aiTrans('[website_title] Unlocks Endless Investment Opportunities: A Wide Range of Assets to Consider', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                </h2>
                <p class="gfa">{{ aiTrans('Dive into a vast and dynamic trading universe at') }} <a
                        href="{{ route('home',) }}">{{ $website_title }}</a>

                        {{ aiTrans(', where a diverse range of assets awaits your engagement. Our platform is tailored to cater to all types of investors, from those who prefer traditional investments like stocks and commodities to those eager to explore the latest financial innovations such as cryptocurrencies and CFDs. Whether your goals are wealth creation, portfolio expansion, or executing sophisticated trading strategies, [website_title] equips you with the necessary tools and resources to achieve your investment objectives. With state-of-the-art trading algorithms, real-time data analysis, and a robust support structure, we ensure you have everything needed to thrive in the ever-evolving trading landscape. Join us at [website_title] and unlock your full trading potential today.', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                </p>
                <p>
                    {{ aiTrans('[website_title] is proud to offer a seamless and intuitive trading experience for both beginners and seasoned traders. Our commitment to trading success is reflected in our continuous support and comprehensive educational materials, designed to enhance your trading skills and confidence.', $locale, [
                        'website_title' => $website_title,
                    ]) }}
                </p>
            </div>

            <div class="garbox-2 garbox-3 uk-child-width-1-1 uk-child-width-1-2@s
uk-text-center uk-margin-medium-top uk-grid-large"
                uk-grid>

                <div>
                    <div class="gar-box">
                        <h3><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img"
                                    height="1em" width="1em" viewBox="0 0 448 512">
                                    <path fill="currentColor"
                                        d="M400 480H48c-26.51 0-48-21.49-48-48V80c0-26.51 21.49-48 48-48h352c26.51 0 48 21.49 48 48v352c0 26.51-21.49 48-48 48zm-204.686-98.059l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.248-16.379-6.249-22.628 0L184 302.745l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.25 16.379 6.25 22.628.001z">
                                    </path>
                                </svg></span>{{ aiTrans('Stocks') }}</h3>
                        <p>{{ aiTrans('Enhance your portfolio by investing in shares of top-tier companies like Apple and Amazon. Owning stocks means owning a stake in these thriving businesses, potentially leading to wealth accumulation as they grow and generate profits.') }}</p>
                    </div>
                </div>

                <div>
                    <div class="gar-box">
                        <h3><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img"
                                    height="1em" width="1em" viewBox="0 0 448 512">
                                    <path fill="currentColor"
                                        d="M400 480H48c-26.51 0-48-21.49-48-48V80c0-26.51 21.49-48 48-48h352c26.51 0 48-21.49 48 48v352c0 26.51-21.49 48-48 48zm-204.686-98.059l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.248-16.379-6.249-22.628 0L184 302.745l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.25 16.379 6.25 22.628.001z">
                                    </path>
                                </svg></span>{{ aiTrans('ETFs') }}</h3>
                        <p>{{ aiTrans('Exchange-traded funds (ETFs) function like stocks but hold multiple assets to diversify a portfolio. Trade 500 Intal provides access to a wide range of global ETFs, including European, Asian, and US-based funds.') }}</p>
                    </div>
                </div>

                <div>
                    <div class="gar-box">
                        <h3><span class="gb-icon"><svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true" role="img"
                                    height="1em" width="1em" viewBox="0 0 448 512">
                                    <path fill="currentColor"
                                        d="M400 480H48c-26.51 0-48-21.49-48-48V80c0-26.51 21.49-48 48-48h352c26.51 0 48-21.49 48 48v352c0 26.51-21.49 48-48 48zm-204.686-98.059l184-184c6.248-6.248 6.248-16.379 0-22.627l-22.627-22.627c-6.248-6.248-16.379-6.249-22.628 0L184 302.745l-70.059-70.059c-6.248-6.248-16.379-6.248-22.628 0l-22.627 22.627c-6.248 6.248-6.248 16.379 0 22.627l104 104c6.249 6.25 16.379 6.25 22.628.001z">
                                    </path>
                                </svg></span>{{ aiTrans('Futures') }}</h3>
                        <p>{{ aiTrans('Futures trading allows investors to predict future asset prices. This sophisticated option can strengthen complex investment strategies.') }}</p>
                    </div>
                </div>

            </div>

            <div class="uk-text-center uk-margin-medium-top">
                <p>
                    {{ aiTrans('Our trading platform offers a comprehensive and intuitive experience across multiple asset classes. Its user-focused design, powerful tools, and diverse range of assets make it effortless to build and manage a portfolio that aligns with your investment goals. Explore different asset classes and start maximizing your trading potential today.') }}
                </p>
            </div>

        </div>




    </section>
@endsection
