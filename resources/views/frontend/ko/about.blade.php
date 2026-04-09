@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title   살펴보기: 우리 사이트의 모든 것" }}</title>
    <meta name="description" content="{{ "당신의 암호화폐 거래 목표 달성을 위해 고급 도구와 광범위한 지원 체계는 $website_title 에서 이용해 보세요." }}" />
@endpush
@section('content')

<section class="about-bg bg-x">
    <div class="container text-center" style="max-width: 1120px;">
        <h1 class="about-header white">
            {{ aiTrans(
                '약 [website_title] ',
                $locale,
                ['website_title' => $website_title],
            ) }}
            </h1>
    </div>
</section>

<section class="about-half-1">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="title">
                    {{ aiTrans(
                        '[website_title]  설립자',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </h2>
                <p><strong>
                    {{ aiTrans(
                        '[website_title] 의 시작은 풍부한 투자 지혜를 전파하는 데 열심인 금융 애호가들의 집단적 열정에서 비롯되었습니다. 재정 능력에 대한 열렬한 추구와 수준 높은 투자 통찰력의 가용성 사이에 놓인 틈을 식별한 그들은 통로를 구축하기 위해 노력했습니다.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </strong></p>
                <p>
                    {{ aiTrans(
                        '[website_title] 는 일반적으로 프리미엄 투자 지침을 확보하는 것과 관련된 번거로운 시련을 근절합니다. 사용자를 금융 영역의 엘리트 교육 기관과 원활하게 연결함으로써 여정이 간소화되고 빠르며 최고 수준의 정보 확실성으로 가득 차 있습니다.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
            </div>
            <div class="col-md-4">
                <picture>
                    <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/276_438__459_660709061ed72_about-half-1.webp" type="image/webp">
                    <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/_459_660709061ed72_about-half-1.webp" type="image/webp">
                    <img src="{{ asset('frontend/assets/ko/dist') }}/images/_459_660709061ed72_about-half-1.webp" loading="eager" width="438" height="276" alt="">
                </picture>
            </div>
        </div>
    </div>
</section>


<section class="padding-60 pt-2">
    <div class="container" style="max-width: 1300px;">
        <div class="row align-items-normal">
            <div class="col-md-6">
                <div class="count-item">
                    <h3 class="count-item-title count-item-title--check count-item-title--gray">의 사명</h3>
                    <div class="count-item-content">
                        <p>
                            {{ aiTrans(
                                '[website_title] 의 본질은 투자 지식 영역의 격차를 해소하는 확고한 목표에 의해 뒷받침됩니다. 우리의 플랫폼은 무수히 많은 각계각층의 사람들의 경로를 최고의 금융 교육 기관의 신성한 홀과 병합하는 중추적인 통로 역할을 합니다.',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </p>
                        <p>
                            {{ aiTrans(
                                '이 통합을 통해 [website_title] 은 사용자가 2025의 복잡한 금융 환경을 탐색할 수 있도록 하여 자신감 있고 정보에 입각한 투자 선택을 위한 통찰력을 갖추고 있습니다.',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="count-item">
                    <h3 class="count-item-title count-item-title--check count-item-title--gray">교육: 투자 이해의 길</h3>
                    <div class="count-item-content">
                        <p>
                            {{ aiTrans(
                                '끊임없이 진화하는 투자의 여정에 착수하는 것은 엄청난 노력처럼 보일 수 있지만, 그 복잡성을 이해하는 비결은 학습에 뿌리를 두고 있습니다. 이것이 [website_title] 의 핵심입니다. 투자 지형이 제시하는 잠재적 위험과 보상을 파악하는 것이 중요합니다.',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </p>
                        <p>
                            {{ aiTrans(
                                '통로 역할을 하는 [website_title] 은(는) 열성적인 학습자를 평판이 좋은 투자 지혜의 원천과 원활하게 연결합니다. 이 중추적인 연결은 사람들에게 재정 위기를 헤쳐 나가는 데 필요한 통찰력과 확신으로 무장하여 투자 영역으로 나아갈 수 있는 힘을 부여합니다.',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </p>
                        <p>
                            {{ aiTrans(
                                '[website_title]  덕분에, 재정 현명함으로 가는 길은 명확해졌고, 개인이 2025 및 그 이후, [website_title]  내에서 현명한 경제적 선택을 실행할 수 있는 길을 열었습니다.',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="main bg-x">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="main-form">
                    <div class="home-form">
                        @include('frontend.ko.components.form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
