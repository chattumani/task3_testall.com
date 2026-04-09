@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title $website_name ：了解我們的核心價值觀" }}</title>
    <meta name="description" content="{{ "$website_title : 站在行业前沿，全面了解我们的使命。我们提供全套的数字货币投资工具和支持，以协助您在交易市场中取得大胜并驰骋。" }}" />
@endpush
@section('content')

<section class="banner">
    <div class="container">
        <h1 class="banner-title display-4 fw-bold text-center mb-4">關於 {{$website_title}} </h1>
        <h2 class="banner-desc display-7 text-center mb-5"></h2>
        <h2>{{aiTrans('打造您獨特的交易藍圖')}}</h2>
        <p>{{aiTrans('踏上精通財務的旅程')}} <strong>{{$website_title}}</strong>.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="display-5 fw-bold mb-4">{{$website_title}} 團隊</h2>
                <div>
                    <p>在 <a href="{{route('home',$country)}}" class="text-secondary">{{$website_title}}</a>，{{aiTrans("我們致力於拓寬普惠金融的視野，這一點堅定不移。我們熱切支持這樣一個原則，即創造財富的工具不僅應該讓富裕和經驗豐富的投資者觸手可及，而且應該讓每個有志於增加資本的人都能觸手可及。")}}</p>
                    <p>{{aiTrans("唉，流行的金融框架往往會剝奪普通參與者的權利。穿越傳統金融工具迷宮的旅程通常需要許多人不具備的深度知識。此外，踏入利潤豐厚的投資領域通常需要巨額的初始支出，這對許多人來說是一個遙不可及的夢想。")}}</p>
                    <p>{{aiTrans("在數位貨幣領域，基本信念是營造一個公平盛行的金融環境。儘管如此，古老的加密貨幣投資方法仍然設法將普通人邊緣化。使用這些傳統途徑深入研究數位貨幣市場不僅是一件複雜的事情，而且還存在風險。")}}</p>
                    <p>{{aiTrans("此外，許多交易者認為通過既定路線利用加密市場的動蕩浪潮的行為是一項繁重的工作。這種利用市場波動的努力涉及專業經紀人，並且通常圍繞差價合約 （CFD） 等複雜工具的交換展開。")}}</p>
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-center">

                <picture>
                    <source srcset="{{asset('frontend/assets/zh/dist')}}/images/412_459__459_65e737bb03f05_about-half-1.webp" type="image/webp">
                    <source srcset="{{asset('frontend/assets/zh/dist')}}/images/_459_65e737bb03f05_about-half-1.webp" type="image/webp">
                    <img src="{{asset('frontend/assets/zh/dist')}}/images/_459_65e737bb03f05_about-half-1.webp" loading="lazy" width="459" height="412" alt="">
                </picture>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row flex-md-row flex-column-reverse ">
            <div class="col-md-4 d-flex align-items-center">
                <picture>
                    <source srcset="{{asset('frontend/assets/zh/dist')}}/images/234_459__459_65e737dd92d14_about-half-2.webp" type="image/webp">
                    <source srcset="{{asset('frontend/assets/zh/dist')}}/images/_459_65e737dd92d14_about-half-2.webp" type="image/webp">
                    <img src="{{asset('frontend/assets/zh/dist')}}/images/_459_65e737dd92d14_about-half-2.webp" loading="lazy" width="459" height="234" alt="">
                </picture>
            </div>
            <div class="col-md-8">
                <h2 class="display-5 fw-bold mb-4">{{aiTrans("我們如何實現普惠金融")}}</h2>
                <div>
                    <p>{{$website_title}} {{aiTrans("簡化了加密貨幣交易的複雜舞蹈，使投資者能夠毫不費力地投入並利用機會。[website_title] 平台擁有一套先進的工具，旨在提高您在市場上的分析敏銳度。",$locale,['website_title' => $website_title])}}</p>
                    <p>{{aiTrans("利用我們全面的服務來制定可靠的策略，掌握複雜的市場波動浪潮，並通過精明的再投資策略增加您的持股。無數交易者將他們在數位貨幣領域的成功歸功於我們資源提供的強大功能。",$locale,['website_title' => $website_title])}}</p>
                    <p>{{aiTrans("隨著")}} {{$website_title}} {{aiTrans("平台的不斷發展，我們堅定不移地致力於進步，整合最先進的技術，以確保您進入加密市場不僅富有成效，而且極具吸引力。")}}</p>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="banner">
    <div class="container">
        <h1 class="banner-title display-4 fw-bold text-center mb-4">為普及學習開闢道路</h1>
        <div class="text-center">
            <p>{{$website_title}} 的核心理念源於一個信念，即所有人都應該獲得財政啟蒙的瑰寶。該中心專為迎合初學者而設計，提供多種語言版本，併為經濟敏銳的人量身定製，揭示了錯綜複雜的投資敏銳度。其目的是：為渴望知識的民眾解開財政參與的複雜原則。隨著日曆在 2025 展開其頁面，{{$website_title}} 生態系統正在不斷蛻變，{{$website_title}} 應用程式放大了互動體驗，而 {{$website_title}} 評論片段提供了值得信賴的視角。</p>
        </div>

        <div class="text-center mt-3 mt-md-4 mb-4 mb-md-0">
            <button class="show-modal btn btn-primary text-white btn-lg shadow-lg px-3 px-md-5 fs-4">瞭解更多資訊</button>
        </div>

    </div>
</section>
@endsection
