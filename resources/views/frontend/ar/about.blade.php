@extends('layouts.app')
@push('meta')
    <title>{{ "$website_name - $website_title: المعلومات التي نود مشاركتها" }}</title>
    <meta name="description" content="{{ "شاهد كيف يمكن لـ $website_title مساعدتك في تحسين مهارات تداول العملات الرقمية به أدواته المتقدمة والدعم الشامل لأهدافك الاستثمارية" }}" />
@endpush

@section('content')
    <section class="banner">
        <div class="container">
            <h1 class="banner-title display-4 fw-bold text-center mb-4">
                {{ aiTrans('حول [website_title] الموقع الإلكتروني', $locale, ['website_title' => $website_title]) }}</h1>
            <h2 class="banner-desc display-7 text-center mb-5"></h2>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <h2 class="display-5 fw-bold mb-4">{{ $website_title }} فريق</h2>
                    <div>

                        <p class="changed-by-command">{{ aiTrans('لأكثر من عقد من الزمان ،', $locale) }} <strong><a href="{{ route('home', $country) }}"
                                    class="text-secondary">{{ $website_title }}</a></strong>{{ aiTrans(' كان المحور الأساسي في العلاقة بين أدوات تداول العملات المشفرة المتطورة ، حيث بدأنا ملحمتنا بعد بضع سجلات فقط من بداية المناقصة الافتراضية الافتتاحية.', $locale) }}
                        </p>
                        <p>{{ aiTrans('متى', $locale) }}
                            <strong>{{ $website_title }}</strong>{{ aiTrans(' كشفت عن نسيجها الافتراضي ، وحملت BTC واحدة تقييما غريبا أقل من نصف دولار أمريكي. بالتنسيق مع الصعود الهائل للعملات المشفرة ، شهدنا على الطفرة الهائلة ل BTC ، متجاوزة العلامة المائية البالغة 50000 دولار. نحن نقف وسط حقبة من الاضطرابات غير المسبوقة في مجال العملة الرقمية.', $locale) }}
                        </p>
                        <p>{{ aiTrans('خلال هذه التحولات', $locale) }}
                            <strong>2025</strong>{{ aiTrans('لسنوات ، قام عدد كبير من عشاق التشفير ، الذين يبلغ عددهم عشرات الآلاف ، بتسخير المد المزدهر لأسواق العملات المشفرة عبر ترسانة الأدوات التي تقدمها ', $locale) }}<strong>{{$website_title}}</strong>{{ aiTrans('. لقد وضعنا علمنا المسبق في تنظيم موارد الاستثمار المشفرة الرائدة بشكل دائم في طليعة القطاع.', $locale) }}
                        </p>
                        <p>{{ aiTrans('في الحقبة الحالية ، يضم تحالفنا عددا كبيرا من الكيانات البارزة المتخصصة في تحليل التداول والمحتوى المالي التعليمي. إن الحماس الذي نسعى به إلى التعاون الجديد لا يتزعزع ، كل ذلك لضمان تزويد عملائنا بأجهزة ورؤى تجارية لا مثيل لها.', $locale) }}
                        </p>
                        <p>{{ aiTrans('في الواقع ، يتم تقديم وفرة من الأدوات التحليلية ، التي غالبا ما يتم الاحتفاظ بها وراء علاوة من قبل أطراف خارجية ، مجانا على', $locale) }}
                            <strong>{{ $website_title }}</strong>
                            {{ aiTrans(' منصة ، شهادة على التزامنا بإضفاء الطابع الديمقراطي على تداول العملات المشفرة.', $locale) }}
                        </p>
                    </div>
                </div>

                <div class="col-md-4 d-flex align-items-center">
                    <picture>
                        <source
                            srcset="{{ asset('frontend/assets/ar/dist') }}/images/412_459__459_65e7187750cfd_about-half-1.webp"
                            type="image/webp">
                        <source srcset="{{ asset('frontend/assets/ar/dist') }}/images/_459_65e7187750cfd_about-half-1.webp"
                            type="image/webp">
                        <img src="{{ asset('frontend/assets/ar/dist') }}/images/_459_65e7187750cfd_about-half-1.webp"
                            loading="lazy" width="459" height="412" alt="">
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
                        <source
                            srcset="{{ asset('frontend/assets/ar/dist') }}/images/234_459__459_65e719140ec21_about-half-2.webp"
                            type="image/webp">
                        <source srcset="{{ asset('frontend/assets/ar/dist') }}/images/_459_65e719140ec21_about-half-2.webp"
                            type="image/webp">
                        <img src="{{ asset('frontend/assets/ar/dist') }}/images/_459_65e719140ec21_about-half-2.webp"
                            loading="lazy" width="459" height="234" alt="">
                    </picture>
                </div>
                <div class="col-md-8">
                    <h2 class="display-5 fw-bold mb-4">{{ aiTrans('من نحن', $locale) }}</h2>
                    <div>
                        <p>
                            {{ aiTrans('نشأت مؤسستنا في قلب لندن الصاخب بالمملكة المتحدة ، وقد نمت لتصبح منارة عالمية لأدوات التداول والتنوير. _[website_title] برزت لأول مرة كرائدة في مجال الاتحاد الأوروبي. لتوسيع آفاقنا ، رحبنا بمجموعة متنوعة من المتداولين من خارج حدودنا الأولية منذ 2025.', $locale, ['website_title' => $website_title]) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="banner">
        <div class="container">
            <h1 class="banner-title display-4 fw-bold text-center mb-4">
                {{ aiTrans('صياغة الطريق للتعلم الشامل', $locale) }}</h1>
            <div class="text-center">
                <p>
                    {{ aiTrans(
                        '_[website_title] يقف كشهادة على الاعتقاد بأن أدوات الاستثمار في التعليم يجب أن تكون في متناول الجميع. مع
                        التركيز على المبتدئين ، ومجموعة متنوعة من اللغات ، والقدرة على تحمل التكاليف ، تضيء منصة [website_title]
                        هذه المشهد الواسع لحكمة الاستثمار. المهمة واضحة: إثراء فهم المستخدمين لمبادئ الاستثمار على الموقع الرسمي
                        [website_title]. مع تقدم 2025 ، حصل تطبيق [website_title] على جوائز ، مما زاد من التحقق من صحة مراجعة
                        [website_title] كرفيق جدير بالثقة في رحلة التعلم المالي.',
                        $locale,
                        ['website_title' => $website_title],
                    ) }}
                </p>
            </div>

            <div class="text-center mt-3 mt-md-4 mb-4 mb-md-0">
                <button class="show-modal btn btn-primary text-white btn-lg shadow-lg px-3 px-md-5 fs-4">
                    {{ aiTrans('التعرف على المزيد', $locale) }}
                </button>
            </div>
        </div>
    </section>
@endsection
