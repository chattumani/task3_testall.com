@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title | 常に進化する私達について" }}</title>
    <meta name="description" content="{{ "$website_title の究極の解説：進化するツールと専門家のアドバイスにより、暗号通貨の投資テクニックを向上させます。" }}" />
@endpush
@section('content')
<div class="banner uk-text-center">
    <h1>上の {{ $website_title }}</h1>
</div>

<section class="section2">
    <div class="uk-container">
        <div class="uk-grid-large" uk-grid>
            <div class="uk-width-expand@s">
                <div class="uk-padding-small">
                    <h2>{{aiTrans("チームの目標")}} {{ $website_title }}</h2>
                    <p>
                        {{ aiTrans(
                            'プラットフォーム チームは、暗号通貨エコシステムに対するユーザーの理解を向上させ、情報に基づいた意思決定ができ​​るようにすることに専念しています。 で [website_title] 、私たちの最優先事項は、革新的な技術ソリューションを通じて顧客の懸念や課題に対処し、暗号通貨の利点をより簡単に活用できるようにすることです。',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>

            </div>
            <div class="uk-width-1-3@s">
                <img src="{{ asset('frontend/assets/ja/dist') }}/images/scam-img.webp" alt="">
            </div>
        </div>

    </div>
</section>


<section class="section3">
    <div class="uk-container">
        <div class="uk-grid-small" uk-grid>

            <div class="uk-width-1-3@s">
                <img src="{{ asset('frontend/assets/ja/dist') }}/images/steps-img-1184x1536.webp" alt="">
            </div>

            <div class="uk-width-expand@s">
                <div class="uk-padding-small">
                    <h2 class="f60">{{aiTrans("ユーザーの満足を最優先することが最も重要です")}}</h2>
                    <p>
                        {{ aiTrans(
                            'プラットフォーム チームは、暗号通貨エコシステムに対するユーザーの理解を向上させ、情報に基づいた意思決定ができ​​るようにすることに専念しています。 で [website_title] 、私たちの最優先事項は、革新的な技術ソリューションを通じて顧客の懸念や課題に対処し、暗号通貨の利点をより簡単に活用できるようにすることです。',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section2 uk-text-center">
    <div class="uk-container">
        <h2 class="f25">
            
            {{aiTrans('私たちの取引プラットフォームの主な目標は、暗号通貨ポートフォリオの管理を容易にすることです。 デジタル資産の管理と追跡という複雑なタスクを簡素化します。')}}
            <br>
            <br>

            {{ aiTrans(
                '[website_title] は、暗号通貨の世界をより深く理解するのに役立つ、信頼性が高く使いやすいプラットフォームを提供します。',
                $locale,
                ['website_title' => $website_title],
            ) }}
            
        </h2>
        <a class="c-button" href="{{ route('home', $country) }}">
            <span class="button-icon">
                <svg aria-hidden="true" class="e-font-icon-svg e-fas-arrow-right" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                    <path d="M190.5 66.9l22.2-22.2c9.4-9.4 24.6-9.4 33.9 0L441 239c9.4 9.4 9.4 24.6 0 33.9L246.6 467.3c-9.4 9.4-24.6 9.4-33.9 0l-22.2-22.2c-9.5-9.5-9.3-25 .4-34.3L311.4 296H24c-13.3 0-24-10.7-24-24v-32c0-13.3 10.7-24 24-24h287.4L190.9 101.2c-9.8-9.3-10-24.8-.4-34.3z"></path>
                </svg> </span>
            <span class="button-text">{{aiTrans("詳細")}}</span>
        </a>
    </div>
</section>
@endsection
