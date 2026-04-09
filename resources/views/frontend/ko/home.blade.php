@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title ™ | 공식 사이트 2025" }}</title>
    <meta name="description" content="{{ "투자의 세계에 대해 궁금하신가요? $website_title 공식 홈페이지에서 AI와 함께 투자 깨달음을 향한 여정을 시작해 보세요. 쉽고 효과적인 길을 발견할 수 있습니다." }}" />
@endpush
@section('content')
<section class="main bg-x">
    <div class="container text-center mb-md-5" style="max-width: 1350px;">
        <h1 class="main-header">{{$website_title}} </h1>
        <h2 class="main-subheader">
            <p>
                
                <span class="change-by-command">{{ "성공적 암호화폐 투자의 가능성을 $website_title 와 함께 찾아보세요. 상세한 교육 자료와 전문적인 도구로 투자 성공을 위한 첫걸음을 내딛어 보세요" }}</span>
            </p>
        </h2>
    </div>
    <div class="container" style="max-width: 1350px;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="main-image">
                    <picture>
                        <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/554_831__831_661fa9272d88a_bitcoin-2947949_1280.webp"
                            type="image/webp">
                        <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/_831_661fa9272d88a_bitcoin-2947949_1280.jpg" type="image/jpeg">
                        <img src="{{ asset('frontend/assets/ko/dist') }}/images/_831_661fa9272d88a_bitcoin-2947949_1280.jpg" class="w-100 shadow-lg"
                            loading="eager" width="831" height="554" alt="">
                    </picture>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="main-form" id="req-form-section">
                    @include('frontend.ko.components.form')
                </div>
            </div>
        </div>
    </div>
</section>

<section class="half-1">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="title">
                    {{ aiTrans(
                        '[website_title] 은(는) 무엇입니까?',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </h2>
                <div>
                    <p><strong>
                        {{ aiTrans(
                            '[website_title] 은 열성적인 학습자와 투자 교육을 전문으로 하는 존경받는 회사 사이의 격차를 해소하기 위해 만들어진 단순함의
                            등대입니다. 첫 번째 자전거 타기를 통해 당신을 지탱하는 꾸준한 손처럼, [website_title] 은 재정적 통찰력으로 가는 길에서 당신의 변함없는 동반자입니다.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </strong></p>
                    <p>
                        {{ aiTrans(
                            '우리의 약속은 귀하를 최고의 기관과 연결하여 투자 지혜를 얻기 위해 디지털 늪을 샅샅이 뒤지는 번거로움을 없애는 데 있습니다. 초보자와 노련한 금융가 모두를 위한
                            지식의 보고인 [website_title] 는 경제 계몽의 대의를 옹호하고 재정 원정을 떠날 때 확신을 심어줍니다. 투자 교육 제공 업체의 통로 역할에서 우리는
                            금융 통찰력을 민주화하는 데 앞장서고 있으며, 귀하가 보다 기민한 경제적 선택을 할 수 있도록 지원합니다.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans(
                            '투자의 복잡성을 파악하는 것은 단순한 자산의 축적과 그 평가에 대한 기대를 초월합니다. 여기에는 가장 최신의 통찰력으로 조각된 전략적 결정이 포함됩니다. 여기서
                            [website_title]  은 구도자들이 원하는 지혜를 향해 나아가는 데 없어서는 안될 나침반으로 등장합니다.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans(
                            '지금 등록하고 재정 능력의 정점을 향한 혁신적인 오디세이를 시작하십시오. [website_title] : 열정과 기교의 합류로, 업계의 정점에서 지혜를 흡수할 수
                            있도록 안내합니다.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
            <div class="col-md-4">
                <picture>
                    <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/307_480__480_6606ee370dc10_half-1.webp" type="image/webp">
                    <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/_480_6606ee370dc10_half-1.webp" type="image/webp">
                    <img src="{{ asset('frontend/assets/ko/dist') }}/images/_480_6606ee370dc10_half-1.webp" loading="lazy" width="480" height="307"
                        alt="">
                </picture>
            </div>
        </div>
    </div>
</section>

<section class="half-2">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <picture>
                    <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/270_458__459_6606ee3c6be39_half-2.webp" type="image/webp">
                    <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/_459_6606ee3c6be39_half-2.webp" type="image/webp">
                    <img src="{{ asset('frontend/assets/ko/dist') }}/images/_459_6606ee3c6be39_half-2.webp" loading="lazy" width="458" height="270"
                        alt="">
                </picture>
            </div>
            <div class="col-md-8">
                <h2 class="title">
                    {{ aiTrans(
                        '[website_title] 을(를) 사용하여 투자의 비밀을 풀어보세요',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </h2>
                <p><strong>
                    {{ aiTrans(
                        '금융 영역의 항해사인 [website_title] 을(를) 통해 현명한 투자의 신비를 발견하세요. 당사의 플랫폼은 귀하를 최고의 투자 학습 기관과 손쉽게
                        연결하여 끝없는 온라인 검색의 힘든 여정을 덜어줍니다.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </strong></p>
                <div class="text-center text-md-left mt-3 mt-md-5">
                    <a href="#req-form-section" class="main-form-btn main-form-btn--green">무료로 가입하기</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="padding-60 bg-gray">
    <div class="container text-center">
        <h2 class="title">{{aiTrans('투자의 지혜 탐구')}}</h2>
    </div>
    <div class="container" style="max-width: 1280px;">
        <div class="py-4 text-center mb-4">
            <picture>
                <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/258_1250__1250_6606ee4da0e76_img-1.webp" type="image/webp">
                <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/_1250_6606ee4da0e76_img-1.png" type="image/png">
                <img src="{{ asset('frontend/assets/ko/dist') }}/images/_1250_6606ee4da0e76_img-1.png" loading="lazy" width="1250" height="258"
                    alt="">
            </picture>
        </div>
        <div class="text-center mb-4">
            <h3>
                {{ aiTrans(
                    '당신의 가이드는 [website_title] 에서 기다리고 있습니다',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                </h3>
            <p>
                {{ aiTrans(
                    '투자 영역을 파고드는 것은 종종 위험으로 알려진 끈질긴 적이 만연한 미지의 영역을 탐색하는 것과 비슷해 보일 수 있습니다. 금융 환경에서 위험의 망령을 완전히 없앨 수는 없지만
                    [website_title] 는 야심 찬 투자자와 존경받는 금융 교육 기관을 연결하는 확고한 통로입니다. 우리가 비추는 길을 발견하기 위해 계속 탐색하십시오.',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                </p>
        </div>
        <div class="row align-items-normal">
            <div class="col-md-6">
                <div class="count-item">
                    <h2 class="count-item-title count-item-title--check">
                        {{ aiTrans(
                            '왜 [website_title] 인가?',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </h2>
                    <div class="count-item-content">
                        <h3>
                            {{ aiTrans(
                                '[website_title]  참여의 이점',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </h3>
                        <ul>
                            <li>
                                {{ aiTrans(
                                    '가입은 [website_title]  의 산들 바람이며, 귀하의 세부 정보를 정확하게 입력하는 것 이상을 요구하지 않습니다.',
                                    $locale,
                                    ['website_title' => $website_title],
                                ) }}
                                </li>
                            <li>
                                {{ aiTrans(
                                    '[website_title] 을(를) 통해 최고의 투자 학습 기관과 원활하게 연결되어 풍부한 통찰력을 제공하는 동시에 양질의 교육 리소스를 찾는
                                    힘든 시간을 절약할 수 있습니다.',
                                    $locale,
                                    ['website_title' => $website_title],
                                ) }}
                                </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="count-item">
                    <h2 class="count-item-title count-item-title--check">
                        {{ aiTrans(
                            '[website_title] 의 일원이 되다',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </h2>
                    <div class="count-item-content">
                        <h3>{{aiTrans('자격 기준')}}</h3>
                        <p>
                            {{ aiTrans(
                                '탄탄한 투자 통찰력의 부족에서 잉태된 [website_title] 는 금융 계몽의 등대로 떠올랐습니다. 이 여정을 시작하려면 끊임없이 변화하는 금융 환경을
                                탐색하려는 열망 외에는 아무것도 필요하지 않습니다. 우리는 연령, 인종 또는 투자 통찰력에 관계없이 모든 사람에게 확장되는 영토에 합류하도록 공개적으로
                                초대합니다.',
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

<section class="bg-image-1 padding-60 bg-x">
    <div class="container">
        <h2 class="title white text-center mb-md-5">{{aiTrans('3단계만 거치면 여행을 시작할 수 있습니다!')}}</h2>
        <div class="row align-items-normal">
            <div class="col-md-4">
                <div class="step-item">
                    <h3 class="step-title"><span>Step 1:</span> {{aiTrans('등록 절차')}}</h3>
                    <p>
                        {{ aiTrans(
                            '이 여정을 시작하는 데는 최소한의 노력이 필요합니다. 지정된 필드에 이름, 성, 전자 메일 및 전화 연락처를 입력하기만 하면 [website_title]  팀이
                            나머지를 처리합니다.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-item">
                    <h3 class="step-title"><span>Step 2:</span> {{aiTrans('연결')}}</h3>
                    <p>
                        {{ aiTrans(
                            '중개 단계에서 [website_title]  은(는) 투자 지도의 기량으로 유명한 저명한 아카데미와 짝을 이룹니다. 페어링 메커니즘의 보정은 정교하며, 등록 초기에
                            부여한 뚜렷한 선호를 반영합니다.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-item">
                    <h3 class="step-title"><span>Step 3:</span> {{aiTrans('전문가와 교류')}}</h3>
                    <p>
                        {{ aiTrans(
                            '정확한 세부 정보로 등록을 완료하면 [website_title] 의 투자 교육 기관에서 정중한 홍보를 기대하여 귀하를 안내하십시오. 이 초기 대화는 당신의 열망을
                            매핑하고, 2025에 대한 [website_title] 의 자원의 전략적 할당을 보장하는 것을 목표로 하며, 동시에 당신이 가질 수 있는 모든 질문에
                            답할 수 있는 기회를 제공합니다.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
        </div>
        <div class="text-center mt-3 mt-md-5">
            <a href="#req-form-section" class="main-form-btn">{{aiTrans('무료로 등록하기')}}</a>
        </div>
    </div>
</section>

<section class="half-3">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="title">{{aiTrans('투자 기초 이해하기')}}</h2>
                <p><strong>
                    {{ aiTrans(
                        '투자의 핵심 개념을 마스터하는 것은 기본 사항과 재정 역학에 미치는 영향부터 시작하여 경제적 지식을 얻는 데 가장 중요합니다. 투자의 영역은 복잡해 보일 수
                        있지만 이러한 기초적인 원칙을 이해하는 것이 중요합니다. [website_title] 에서 우리는 귀하와 존경받는 시설 사이의 격차를 해소하여 투자 영역에서
                        귀하의 숙련도를 향상시킬 것을 약속합니다.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </strong></p>
            </div>
            <div class="col-md-4">
                <picture>
                    <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/252_460__460_6606ee7ab0c00_half-3.webp" type="image/webp">
                    <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/_460_6606ee7ab0c00_half-3.webp" type="image/webp">
                    <img src="{{ asset('frontend/assets/ko/dist') }}/images/_460_6606ee7ab0c00_half-3.webp" loading="lazy" width="460" height="252"
                        alt="">
                </picture>
            </div>
        </div>
    </div>
</section>

<section class="padding-60 pt-2">
    <div class="container">
        <div class="text-center mb-4 mb-md-5">
            <h2 class="title">{{aiTrans('투자교육의 의의')}}</h2>
            <p><strong>{{aiTrans('투자의 복잡성을 파악하는 것은 많은 이점으로 가득 찬 모든 사람에게 필수적인 재능입니다. 투자 교육을 통해 얻은 지식은 사람들이 금전적 덫에서 벗어나 기민하게 경제
                    환경을 탐색할 수 있도록 합니다.')}}</strong></p>
        </div>
        <div class="row mb-4 mb-md-5  align-items-normal">
            <div class="col-md-6">
                <div class="item-box">
                    <div class="item-box-icon">
                        <picture>
                            <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/101_101__101_6606f0776f3a1_icon-1.webp" type="image/webp">
                            <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/_101_6606f0776f3a1_icon-1.png" type="image/png">
                            <img src="{{ asset('frontend/assets/ko/dist') }}/images/_101_6606f0776f3a1_icon-1.png" loading="lazy" width="101"
                                height="101" alt="">
                        </picture>
                    </div>
                    <h3 class="item-box-title">{{aiTrans('아는 것이 힘이다')}}</h3>
                    <p>{{aiTrans('참으로, 지식에는 가공할 만한 힘이 따른다. 투자의 뉘앙스를 깨달으면 불확실성으로 인한 그림자가 드러나고 명확성이 부여되어 정보에 입각한 결정을 내릴 수 있습니다.')}}
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="item-box">
                    <div class="item-box-icon">
                        <picture>
                            <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/101_101__101_6606f07e3f698_icon-2.webp" type="image/webp">
                            <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/_101_6606f07e3f698_icon-2.png" type="image/png">
                            <img src="{{ asset('frontend/assets/ko/dist') }}/images/_101_6606f07e3f698_icon-2.png" loading="lazy" width="101"
                                height="101" alt="">
                        </picture>
                    </div>
                    <h3 class="item-box-title">{{aiTrans('리스크 관리')}}</h3>
                    <p>
                        {{ aiTrans(
                            '투자에 대한 지식을 습득하면 위험을 능숙하게 탐색할 수 있는 능력을 갖추게 됩니다. 이러한 통찰력은 금융 벤처를 강화하는 데 매우 중요하며, 시장의 밀물과 썰물 속에서
                            명확하게 결정을 내릴 수 있도록 합니다. 투자 교육을 통해 [website_title]  플랫폼에서 2025의 진화하는 경제 지형에도 불구하고 공정성의
                            입장을 유지합니다.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
        </div>
        <div class="text-center">
            <h3 class="sub-title">{{aiTrans('자신감 향상')}}</h3>
            <p>
                {{ aiTrans(
                    '투자 교육을 탐구함으로써 금융 계약과 관련된 불안을 완화하고 상세한 통찰력과 평가 도구로 무장할 수 있습니다. 시장 역학과 전술적 접근 방식에 대한 숙달은 투자자에게 자신감을
                    심어주어 격동의 경제적 파도를 평온하게 헤쳐나갈 수 있도록 합니다. 이러한 불굴의 의지는 그들의 재정적 항해 전반에 걸쳐 확고한 정서적 핵심을 위한 길을 열어주며, 이는
                    [website_title]  풍경 내에서 2025의 [website_title] 의 지속적인 품질에 대한 증거입니다.',
                    $locale,
                    ['website_title' => $website_title],
                ) }}
                </p>
            <div class="text-center mt-3 mt-md-4">
                <a href="#req-form-section" class="main-form-btn">{{aiTrans('무료로 등록하기')}}</a>
            </div>
        </div>
    </div>
</section>

<section class="bg-gray">
    <section class="half-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <picture>
                        <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/295_460__460_6606f0a5d6207_half-4.webp" type="image/webp">
                        <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/_460_6606f0a5d6207_half-4.webp" type="image/webp">
                        <img src="{{ asset('frontend/assets/ko/dist') }}/images/_460_6606f0a5d6207_half-4.webp" loading="lazy" width="460"
                            height="295" alt="">
                    </picture>
                </div>
                <div class="col-md-8">
                    <h2 class="title">{{aiTrans('투자 교육 회사')}}</h2>
                    <p><strong>{{aiTrans('투자 원칙의 후견에 전념하는 회사는 엘리트 훈련장과 유사하게 기능하여 고객에게 필수적인 재정적 통찰력을 심어줍니다. 이 교육 기관은 투자의 미로 영역을
                            신비화하는 현명한 교사를 자랑합니다. 사이클링 기술을 마스터하는 것이 처음에는 만만치 않은 것처럼 보일 수 있는 것처럼, 이 숙련된 강사는 학습 곡선을
                            매끄럽게 만들어 복잡한 재정적 원칙을 쉽게 설명합니다.')}}</strong></p>
                    <p>
                        {{ aiTrans(
                            '이러한 시설은 자산 배분의 기술에 대한 이해를 심화시키고자 하는 사람들에게 등대입니다. 비판적인 전술과 통찰력을 전파함으로써 이러한 학문적 안식처는 개인이 경제적 바다
                            풍경의 복잡한 굴곡을 능숙하게 횡단할 수 있도록 준비시켜 주며, 단순한 금전적 증가를 추구하는 것보다 지적 풍요로움을 중시합니다.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                    <p>
                        {{ aiTrans(
                            '재정적 통찰력을 높이고자 하는 사람들에게 [website_title] 은 이 퀘스트의 전형적인 포털입니다. 우리는 2025 및 그 이후의 신중한 재정 관리에
                            필수적인 기민한 투자 방법론의 개요를 육성하기 위해 고안된 교육 모듈 및 도구의 철저한 스펙트럼을 제공하는 존경받는 기관과의 격차를 해소합니다.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </p>
                </div>
            </div>
        </div>
    </section>
</section>

<section class="bg-image-2 padding-60 bg-x">
    <div class="container text-center mb-4 mb-md-5" style="max-width: 1330px;">
        <h2 class="title white">{{aiTrans('투자 교육의 진화 : 변경 된 것이 있습니까?')}}</h2>
        <p><strong>
            {{ aiTrans(
                '2025의 전개를 통해 투자 지혜를 전파하는 풍경은 심오한 변화를 겪었습니다. 이 [website_title] 의 진화를 탐구하고 면밀히 조사하는 동안 우리와
                함께 탐험을 계속하십시오.',
                $locale,
                ['website_title' => $website_title],
            ) }}
            </strong></p>
    </div>
    <div class="container" style="max-width: 1250px;">
        <div class="row align-items-normal">
            <div class="col-md-6">
                <div class="info-item">
                    <input type="checkbox">
                    <h3 class="info-item-title info-item-title--check">{{aiTrans('사용 가능한 주제')}}</h3>
                    <div class="info-item-content">
                        <p>{{aiTrans('채권과 주식과 같은 전통적인 자산이 마음대로 사용할 수 있는 유일한 금융 상품이었던 시대는 지났습니다.')}}</p>
                    </div>
                </div>
                <div class="info-item">
                    <input type="checkbox">
                    <h3 class="info-item-title info-item-title--check">{{aiTrans('맞춤형 교육')}}</h3>
                    <div class="info-item-content">
                        <p>{{ aiTrans(
                            '지나간 시대에는 금전적 벤처의 학생들이 학자들이 지시하거나 고서의 잎사귀 안에 자리 잡은 엄격한 교육 계획서에 묶여 있었습니다. 그러나 [website_title]  이 예고하듯이 2025은 맞춤형 교육 궤적의 출현을 보았습니다.',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                            </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-item">
                    <input type="checkbox">
                    <h3 class="info-item-title info-item-title--check">{{aiTrans('강의실 vs 온라인 교육')}}</h3>
                    <div class="info-item-content">
                        <p>
                            {{ aiTrans(
                                '교실이나 학술 건물의 경계가 학습의 유일한 안식처였던 시대는 지났습니다. 현대 시대에 투자 지식의 확산은 물리적 장벽을 초월하여 웹 사이트, 애플리케이션 및
                                수많은 플랫폼의 디지털 광맥을 통해 흐릅니다. 이것이 [website_title]  이 제공하는 편리함입니다. 우리 사이트에서는 물리적 재배치의 번거로운
                                필요성이 쓸모없게 됩니다. 언제 어디서나 장소에 구애받지 않고 쉽게 교육 여정을 시작할 준비를 하십시오.',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </p>
                    </div>
                </div>
                <div class="info-item">
                    <input type="checkbox">
                    <h3 class="info-item-title info-item-title--check">{{aiTrans('사용 가능한 정보')}}</h3>
                    <div class="info-item-content">
                        <p>
                            {{ aiTrans(
                                '도서관과 도서관에 쌓여 있는 교과서가 지식의 유일한 원천이었던 시대는 지났습니다. 2025에서 [website_title] 의 디지털 확장은 수많은 대화형
                                모듈, 분주한 포럼 및 활발한 토론을 제공하여 참여와 커뮤니티 지혜를 바탕으로 학습이 번창하는 환경을 조성합니다.',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-3 mt-md-4">
            <a href="#req-form-section" class="main-form-btn">{{aiTrans('등록하기')}}</a>
        </div>
    </div>
</section>

<section class="half-5">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="title">{{aiTrans('투자 교육은 얼마나 걸립니까?')}}</h2>
                <p><strong>{{aiTrans('투자 지혜에 대한 탐구는 끝이 없으며 숙련도에 이르는 길이 얼마나 오래 뻗어 있는지 궁금할 수 있습니다. 사실, 금융 전문 지식의 추구에는 끝이 없습니다. 학습
                        과정을 시작한 지 한 달이 되었든 10년이 되었든 시간의 한계를 넘어섰습니다.')}}</strong></p>
                <p>{{aiTrans('초보자와 노련한 금융가 모두에게 교육 오디세이는 결코 멈추지 않습니다. 금융 영역은 시장 역학이 변화하고, 투자 도구가 변화하고, 경제 지형이 변화하면서 끊임없이
                    유동적입니다.')}}</p>
                <p>
                    {{ aiTrans(
                        '[website_title] 는 개인과 최고의 투자 교육 기관 간의 격차를 해소하는 연결고리 역할을 합니다. 우리 플랫폼은 금융 학습의 끝없는 곡선을 인식합니다. 풍부한
                        자원, 심오한 통찰력 및 끊임없이 변화하는 금융 세계의 열쇠를 제공하는 시설과의 연결을 촉진함으로써 우리는 깨달음의 포털 역할을 합니다.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                    </p>
                <p>{{aiTrans('지식이 가장 중요한 시대에 투자 교육에 대한 헌신은 끊임없는 노력으로 새로운 장애물과 전망과 함께 진화하고 있습니다. 바로 이러한 적응력으로 인해 금융가들은 금융 세계의
                    격동의 바다를 헤쳐 나갈 수 있는 항로를 계획할 수 있습니다.')}}</p>
            </div>
            <div class="col-md-4">
                <picture>
                    <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/300_460__460_6606f0cfe3311_half-5.webp" type="image/webp">
                    <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/_460_6606f0cfe3311_half-5.webp" type="image/webp">
                    <img src="{{ asset('frontend/assets/ko/dist') }}/images/_460_6606f0cfe3311_half-5.webp" loading="lazy" width="460" height="300"
                        alt="">
                </picture>
            </div>
        </div>
    </div>
</section>

<section class="half-6">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <picture>
                    <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/331_460__460_6606f0d477279_half-6.webp" type="image/webp">
                    <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/_460_6606f0d477279_half-6.webp" type="image/webp">
                    <img src="{{ asset('frontend/assets/ko/dist') }}/images/_460_6606f0d477279_half-6.webp" loading="lazy" width="460" height="331"
                        alt="">
                </picture>
            </div>
            <div class="col-md-8">
                <h2 class="title">{{aiTrans('투자 정책은 교육과 연결되어 있는가?')}}</h2>
                <p><b>{{aiTrans('무수히 많은 법령, 칙령 및 지침이 권위 있는 기관이나 주권 행정부에 의해 꼼꼼하게 짜여진 투자 정책의 복잡한 태피스트리를 구성합니다. 이 칙령은 공평하고 투명하며
                        꼼꼼하게 조직된 화폐 생태계의 기반입니다. 투자 후견과 이러한 조례 사이의 연관성은 자원 가용성, 진실성 및 교육적 효율성의 풍경을 조각하기 때문에
                        심오합니다.')}}</b></p>
                <p>{{aiTrans('투자 교육학의 근간을 이루는 투자자 방어의 보루는 아무리 강조해도 지나치지 않습니다. 금융 벤처의 불안정한 성격을 밝히고, 금융 컨설턴트에게 고객 복지를 우선시하도록
                    의무화하고, 순수하고 시간을 엄수하는 데이터를 배포하는 것과 같은 명령은 초보자와 금융가 모두의 복지를 보존하는 관리 조치와 유사합니다. 금융 지식의 관리자에게는 이러한
                    원칙을 준수하는 것이 가장 중요합니다. 신뢰할 수 있고 공평한 통찰력의 보급을 보장하여 교육 오디세이에서 신뢰와 확신의 기반을 구축합니다.')}}</p>
                <p>{{aiTrans('더욱이, 입법 제정에 의해 자주 촉발되는 금융 학식에 대한 이니셔티브는 신중한 투자를 위한 지식과 손재주를 개인에게 부여하는 데 전념하고 있습니다. 이러한 노력은 재정 개념과
                    메커니즘에 대한 집단적 이해를 넓혀 투자 교육의 영향력을 강화합니다. 탄탄한 설계의 정책은 학문적 커리큘럼 내에서 금융 계몽의 통합을 규정하거나 공동체 계획을 강화함으로써
                    다양한 사회 계층에 걸쳐 투자 지혜를 민주화할 수 있습니다.')}}</p>
                <p>{{aiTrans('조세 및 규제 체계는 투자 교육 영역에 상당한 영향력을 행사합니다. 학술 지출에 대한 공제나 투자 관련 지출에 대한 수당과 같은 재정적 유혹은 대중이 교육 자료를 탐색하고
                    전문가의 조언을 구하도록 자극할 수 있습니다. 반대로, 뮤추얼 펀드 및 상장지수펀드(ETF)를 포함한 금융 상품에 대한 입법 감독은 투자 교육 프로그램의 강의 계획서와
                    강조점을 형성할 수 있습니다.')}}</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-image-3 padding-60 bg-x">
    <div class="container text-center">
        <h2 class="title white">
            {{ aiTrans(
                '[website_title] 의 제휴 : 교육자 회사',
                $locale,
                ['website_title' => $website_title],
            ) }}
            </h2>
        <p><b>
            {{ aiTrans(
                '[website_title] 에서 엘리트 투자자 교육 협력자들과 강력한 시너지 효과를 창출하는 것은 재정 계몽에 대한 우리의 약속의 기둥입니다. 이러한 법인에 대한 우리의 심사는
                엄격하며, 탁월함만을 제공하겠다는 우리의 엄숙한 약속을 반영합니다. 우리는 그들의 통찰력, 역사적 성과, 그리고 귀하와 같은 개인에게 귀하의 고유한 요구와 열망을 충족시키기 위해
                맞춤화된 최고의 투자 지식을 갖추기 위한 그들의 열정을 면밀히 조사합니다. 이는 포괄적인 평가를 통해 달성됩니다. 이러한 제휴는 2025 및
                [website_title]  이후의 재정적 여정을 탐색하기 위한 최고의 자원과 조언으로 귀하를 무장시키려는 우리의 헌신에 대한 증거입니다.',
                $locale,
                ['website_title' => $website_title],
            ) }}
            </b></p>
    </div>
</section>

<section class="padding-60">
    <div class="container">
        <h2 class="title text-center mb-md-5">{{aiTrans('정보에 입각하지 않은 투자와 관련된 위험')}}</h2>
        <div class="row count-item-row align-items-normal">
            <div class="col-md-6">
                <div class="count-item">
                    <h3 class="count-item-title">{{aiTrans('감정적 의사 결정')}}</h3>
                    <div class="count-item-content">
                        <p>
                            {{ aiTrans(
                                '경험이 부족한 투자자들은 금융 벤처를 운영할 때 두려움과 탐욕의 흔들림에 자주 굴복합니다. 이러한 본능적인 반응에 굴복하는 것은 재정 쇠퇴 또는 일시적인 유행의
                                추구 속에서 투자 중단을 촉발하는 것과 같은 성급한 책략을 촉발할 수 있으며, 이는 [website_title]  내에서 2025의
                                [website_title] 에 대한 차선의 재정 성과 재정적 차질로 절정에 달할 수 있습니다.',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="count-item">
                    <h3 class="count-item-title">{{aiTrans('사기에 대한 취약성')}}</h3>
                    <div class="count-item-content">
                        <p>
                            {{ aiTrans(
                                '적절한 교육을 받지 못한 초심자들은 기만적인 음모와 재정적 사기에 취약한데, 이는 그들이 선의의 전망과 거짓 함정을 구별하는 데 능숙하지 못한 결과입니다. 이
                                불안정한 부족은 금전적 불행을 촉발할 수 있으며, 이는 [website_title]  풍경 내에서 2025의 [website_title] 에
                                대한 심각한 우려의 문제입니다.',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="count-item">
                    <h3 class="count-item-title">{{aiTrans('전략의 부족')}}</h3>
                    <div class="count-item-content">
                        <p>
                            {{ aiTrans(
                                '투자 분야의 초보자는 종종 구체적인 접근 방식이 없다는 것을 알게 되며, 이는 재정 목표를 애매하게 만들고 광활한 투자 기회의 바다에서 표류하게 할 수 있는
                                곤경입니다.',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="count-item">
                    <h3 class="count-item-title">{{aiTrans('더 높은 손실 위험')}}</h3>
                    <div class="count-item-content">
                        <p>{{aiTrans('초보 트레이더는 종종 무분별한 재정적 선택의 희생양이 되어 금전적 차질의 위험을 증폭시킵니다. 전문성의 결핍은 차선의 자산 선택과 불충분한 위험 완화 전략으로
                            이어질 수 있으며, 시장의 변덕과 재정적 실망에 대한 민감성을 높일 수 있습니다.')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="count-item">
                    <h3 class="count-item-title">{{aiTrans('OverTrading')}}</h3>
                    <div class="count-item-content">
                        <p>
                            
                            {{aiTrans('투자 전략에 대한 지식이 부족하면 일반적으로 overTrading 발생합니다. 이 현상은 초보자가 전술적 접근 방식 없이 열광적으로 구매 및 판매하는 것이
                            특징입니다. 그러한 경솔한 행동은 더 많은 비용을 발생시킬 뿐만 아니라 수익을 감소시키고 심각한 재정적 어려움의 가능성을 증폭시킵니다. 이와는 대조적으로,
                            투자에 대한 탄탄한 교육 기반은 이러한 성급한 경향을 완화하여 잘 고려되고 정보에 입각한 결정을 내릴 수 있는 길을 열어줍니다.')}}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="count-item">
                    <h3 class="count-item-title">{{aiTrans('놓친 기회')}}</h3>
                    <div class="count-item-content">
                        <p>{{aiTrans('적절한 이해 없이 투자의 세계로 뛰어드는 것은 간과된 행운으로 절정에 달할 수 있습니다. 시장의 초보자는 수익성 있는 전망을 우회하여 잠재력에 미치지 못하는
                            수익으로 절정에 달하여 이익을 얻을 수 있는 황금 같은 기회를 낭비할 수 있습니다.')}}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="half-7 bg-gray">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="title">{{aiTrans('요약하자면')}}</h2>
                <p><strong>{{$website_title}} </strong>{{aiTrans(' 투자 지식의 영역으로 가는 포털 역할을 하여 재정에 정통할 수 있는 명확한 경로를 제시합니다. 우리의
                    플랫폼은 열성적인 학생들과 존경받는 투자 지혜 제공자를 연결하는 중요한 연결 고리를 형성하여 최고 수준의 교육 경험을 보장합니다.')}}</p>
                <p>{{aiTrans('쉽고 명확하게 설계된 인터페이스를 통해 저희 사이트는 출발점에 관계없이 투자 교육에 쉽게 진출할 수 있도록 합니다. 유서 깊은 기관과 제휴를 맺고 맞춤형 교육 경험을
                    제공함으로써 금융 학습의 심오한 여정을 시작할 수 있는 도구를 제공합니다. 투자 교육은 끊임없이 변화하는 금융 환경과 규범에 의해 형성되는 역동적인 끊임없는 노력으로
                    인식되고 있습니다.')}}</p>
                <p>{{aiTrans('정보에 입각한 재정적 결정의 세계로 들어가십시오')}}. <strong>{{$website_title}} </strong>, {{aiTrans('투자 지혜의 촉진자를 소개하여 계몽의 길을 열어 재정적
                    통찰력을 높이고 교육 항해를 강화합니다.')}}</p>
            </div>
            <div class="col-md-4">
                <picture>
                    <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/330_460__460_6606f0ecb4787_half-7.webp" type="image/webp">
                    <source srcset="{{ asset('frontend/assets/ko/dist') }}/images/_460_6606f0ecb4787_half-7.webp" type="image/webp">
                    <img src="{{ asset('frontend/assets/ko/dist') }}/images/_460_6606f0ecb4787_half-7.webp" loading="lazy" width="460" height="330"
                        alt="">
                </picture>
            </div>
        </div>
    </div>
</section>

<section class="padding-60">
    <div class="container text-center mb-md-5">
        <h2 class="title text-center">{{aiTrans('자주 묻는 질문(FAQ)')}}</h2>
    </div>
    <div class="container">
        <div class="row  align-items-normal">
            <div class="col-md-6">
                <div class="faq-item">
                    <input type="checkbox">
                    <h2 class="faq-item-title">{{aiTrans('등록에 수수료가 부과되나요?')}}</h2>
                    <div class="faq-item-content">
                        <p>
                            {{ aiTrans(
                                '무료로 [website_title] 은 [website_title]  내에서 2025 동안 투자 교육에 대한 지식에 굶주린 사람들과 존경받는
                                투자 교육 기업 사이의 격차를 해소합니다.',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="faq-item">
                    <input type="checkbox">
                    <h2 class="faq-item-title">
                        {{ aiTrans(
                            '[website_title] 에게 훈련을 받습니까?',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </h2>
                    <div class="faq-item-content">
                        <p>
                            {{ aiTrans(
                                '[website_title] 는 개인에게 투자 전략을 지시하는 데 직접 관여하지 않습니다.',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="faq-item">
                    <input type="checkbox">
                    <h2 class="faq-item-title">
                        
                        {{ aiTrans(
                            '[website_title]  은(는) 투자 경험이 있는 사람만 이용할 수 있나요?',
                            $locale,
                            ['website_title' => $website_title],
                        ) }}
                        </h2>
                    <div class="faq-item-content">
                        <p>
                            {{ aiTrans(
                                '실제로 포털은 초보자, 노련한 전문가 및 그 사이의 모든 호기심 많은 영혼을 환영합니다. [website_title]  은
                                [website_title] 에 대한 2025 현재 투자에 대한 전문 지식에 관계없이 모든 사용자의 다양한 요구 사항을 충족합니다.',
                                $locale,
                                ['website_title' => $website_title],
                            ) }}
                            </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-3 mt-md-4">
            <a href="#req-form-section" class="main-form-btn">{{aiTrans('무료로 등록하기')}}</a>
        </div>
    </div>
</section>

<style>
    @media (min-width:1024px) {
        .highlight-bg {
            background-image: url({{ asset('frontend/assets/ko/dist') }}/images/668_1920__1920_6606f0feb8451_highlight-bg.webp);
        }
    }

    @media (max-width:1023px) {
        .highlight-bg {
            background-image: url({{ asset('frontend/assets/ko/dist') }}/images/174_500__500__1920_6606f0feb8451_highlight-bg.webp);
        }
    }
</style>

<section class="padding-60 highlight-bg">
    <div class="container">
        <h2 class=" text-center title">
            {{ aiTrans(
                '[website_title]  하이라이트',
                $locale,
                ['website_title' => $website_title],
            ) }}
            </h2>
        <figure class="table">
            <table>
                <tbody>
                    <tr>
                        <td>{{aiTrans('🤖 등록 비용')}}</td>
                        <td>{{aiTrans('무료')}}</td>
                    </tr>
                    <tr>
                        <td>{{aiTrans('💰 금융 요금')}}</td>
                        <td>{{aiTrans('추가 요금 없음')}}</td>
                    </tr>
                    <tr>
                        <td>{{aiTrans('📋 등록')}}</td>
                        <td>{{aiTrans('빠르고 간단한 프로세스')}}</td>
                    </tr>
                    <tr>
                        <td>{{aiTrans('📊 교육 기회')}}</td>
                        <td>{{aiTrans('암호화, 뮤추얼 펀드, 외환, 주식')}}</td>
                    </tr>
                    <tr>
                        <td>{{aiTrans('🌎 지원되는 국가')}}</td>
                        <td>{{aiTrans('미국을 제외한 전 세계에서 사용 가능')}}</td>
                    </tr>
                </tbody>
            </table>
        </figure>
    </div>
</section>
@endsection
