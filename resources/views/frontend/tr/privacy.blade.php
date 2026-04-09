@extends('layouts.app')

@push('meta')
    <title>{{ "Gizlilik Politikamız | $website_title $website_name" }}</title>
    <meta name="description" content="{{ "$website_title web sitesinin gizlilik güvencesini basitte anlayın. Gizlilik politikamıza göz atın." }}" />
@endpush
@section('content')


<div class="container page-inner pt-5">
    <h1>{{ aiTrans('Gizlilik Politikası') }}</h1>
    <main>
        <p><span class="b">{{ aiTrans('Sağlayıcı') }}</span> {{ aiTrans('("biz", "bizim" veya "bizim") işletmektedir') }}
            <span class="u">{{$website_title}}</span>
            {{ aiTrans('web sitesi (bu “Hizmet”).') }}</p>
        <p>{{ aiTrans('Bu sayfa, Hizmetimizi kullandığınızda kişisel verilerin toplanması, kullanılması ve ifşa edilmesiyle ilgili politikalarımızı ve bu verilerle ilgili sahip olduğunuz seçenekleri size bildirmektedir.') }}
        </p>
        <p>{{ aiTrans('Bu sayfa, Hizmetimizi kullandığınızda kişisel verilerin toplanması, kullanılması ve ifşa edilmesiyle ilgili politikalarımızı ve bu verilerle ilgili sahip olduğunuz seçenekleri size bildirmektedir.') }}
        </p>
        <p>{{ aiTrans('Biz,') }} <a href="{{ route('home', $country) }}"> {{ $website_title }}</a>,
            {{ aiTrans('verilerinizi Hizmeti sağlamak ve geliştirmek için kullanıyoruz. Hizmeti kullanarak, bu politikaya uygun olarak bilgilerin toplanmasına ve kullanılmasına rıza gösterirsiniz. Bu Gizlilik Politikasında aksi belirtilmediği sürece, bu Gizlilik Politikasında kullanılan terimler,') }}
            <span class="u">{{$website_title}}</span></p>
        <div id="toc_container" class="no_bullets">
            <ul class="toc_list">
                <ul>
                    <li>
                        <ul>
                            <li><a href="#Tanımlar"><span class="toc_number toc_depth_3">0.0.1</span>
                                    {{ aiTrans('Tanımlar') }}</a>
                                <ul>
                                    <li><a href="#Hizmet"><span class="toc_number toc_depth_4">0.0.1.1</span>
                                            {{ aiTrans('Hizmet') }}</a></li>
                                </ul>
                            </li>
                            <li><a href="#Kişisel_Veriler"><span class="toc_number toc_depth_3">0.0.2</span>
                                    {{ aiTrans('Kişisel Veriler') }}</a></li>
                            <li><a href="#Kullanım_Verileri"><span class="toc_number toc_depth_3">0.0.3</span>
                                    {{ aiTrans('Kullanım Verileri') }}</a></li>
                            <li><a href="#Çerezler"><span class="toc_number toc_depth_3">0.0.4</span>
                                    {{ aiTrans('Çerezler') }}</a></li>
                            <li><a href="#Veri_Yönetici"><span class="toc_number toc_depth_3">0.0.5</span>
                                    {{ aiTrans('Veri Yöneticisi') }}</a></li>
                            <li><a href="#Veri_İşleyiciler_veya_Hizmet_Sağlayıcıları"><span
                                        class="toc_number toc_depth_3">0.0.6</span>
                                    {{ aiTrans('Veri İşleyiciler (veya Hizmet Sağlayıcıları)') }}</a></li>
                            <li><a href="#Veri_Sahibi_veya_Kullanıcı"><span class="toc_number toc_depth_3">0.0.7</span>
                                    {{ aiTrans('Veri Sahibi (veya Kullanıcı)') }}</a></li>
                        </ul>
                    </li>
                </ul>
                <li><a href="#Bilgi_Toplama_Ve_Kullanım"><span class="toc_number toc_depth_1">1</span>
                        {{ aiTrans('Bilgi Toplama ve Kullanım') }}</a>
                    <ul>
                        <li>
                            <ul>
                                <li><a href="#Toplanan_Verilerin_Tipleri"><span class="toc_number toc_depth_3">1.0.1</span>
                                        {{ aiTrans('Toplanan Verilerin Türleri') }}</a></li>
                                <li><a href="#Kişisel_Veriler-2"><span class="toc_number toc_depth_3">1.0.2</span>
                                        {{ aiTrans('Kişisel Veriler') }}</a></li>
                                <li><a href="#Kullanım_Verileri-2"><span class="toc_number toc_depth_3">1.0.3</span>
                                        {{ aiTrans('Kullanım Verileri') }}</a></li>
                                <li><a href="#İzleme_Çerezleri_Verileri"><span class="toc_number toc_depth_3">1.0.4</span>
                                        {{ aiTrans('İzleme Çerezleri Verileri') }}</a></li>
                                <li><a href="#Veri_Kullanımı"><span class="toc_number toc_depth_3">1.0.5</span>
                                        {{ aiTrans('Veri Kullanımı') }}</a></li>
                                <li><a
                                        href="#Genel_Veriler_Koruma_Yönetmeliği_GDPR_Kapsamında_Kişisel_Verilerin_Işlenmesi_İçin_Hukuki_Gerekçe"><span
                                            class="toc_number toc_depth_3">1.0.6</span>
                                        {{ aiTrans('Genel Veri Koruma Yönetmeliği (GDPR) Kapsamında Kişisel Verilerin İşlenmesi İçin Hukuki Gerekçe') }}</a>
                                </li>
                                <li><a href="#Veri_Saklama"><span class="toc_number toc_depth_3">1.0.7</span>
                                        {{ aiTrans('Veri Saklama') }}</a></li>
                            </ul>
                        </li>
                    </ul>





                </li>
                <li><a href="#Verilerin_Transferi"><span class="toc_number toc_depth_1">2</span>
                        {{ aiTrans('Verilerin Transferi') }}</a>
                    <ul>
                        <li>
                            <ul>
                                <li><a href="#Verilerin_İfşası"><span class="toc_number toc_depth_3">2.0.1</span>
                                        {{ aiTrans('Verilerin İfşası') }}
                                        <ul>
                                            <li><a href="#Ticari_İşlem"><span
                                                        class="toc_number toc_depth_4">2.0.1.1</span>
                                                    {{ aiTrans('Ticari İşlem') }}</a></li>
                                        </ul>
                                </li>
                                <li><a href="#Hukuki_Gereklilikler"><span class="toc_number toc_depth_3">2.0.2</span>
                                        {{ aiTrans('Hukuki Gereklilikler') }}</a></li>
                                <li><a href="#Verilerin_Güvenliği"><span class="toc_number toc_depth_3">2.0.3</span>
                                        {{ aiTrans('Verilerin Güvenliği') }}</a></li>
                                <li><a
                                        href="#Genel_Veriler_Koruma_Yönetmeliği_GDPR_Kapsamında_Verilerin_Koruma_Haklarınız"><span
                                            class="toc_number toc_depth_3">2.0.4</span>
                                        {{ aiTrans('Genel Veri Koruma Yönetmeliği (GDPR) Kapsamında Veri Koruma Haklarınız') }}</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li><a href="#Hizmet_Sağlayıcıları"><span class="toc_number toc_depth_1">3</span>
                        {{ aiTrans('Hizmet Sağlayıcıları') }}</a>
                    <ul>
                        <li>
                            <ul>
                                <li><a href="#Analiz"><span class="toc_number toc_depth_3">3.0.1</span>
                                        {{ aiTrans('Analiz') }}</a></li>
                                <li><a href="#Reklam"><span class="toc_number toc_depth_3">3.0.2</span>
                                        {{ aiTrans('Reklam') }}</a></li>
                                <li><a href="#Davranışsal_Yeniden_Pazarlama"><span class="toc_number toc_depth_3">3.0.3</span>
                                        {{ aiTrans('Davranışsal Yeniden Pazarlama') }}</a></li>
                               
                                
                                
                                
                            </ul>
                        </li>
                    </ul>
                </li>
            </ul>


        </div>
        <h4><span id="Tanımlar">{{ aiTrans('Tanımlar') }}</span></h4>
        <h5><span id="Hizmet">{{ aiTrans('Hizmet') }}</span></h5>
        <p>{{ aiTrans('Hizmet,') }} <span class="u">{{$website_title}}</span>
            {{ aiTrans('tarafından işletilen') }} <span class="b">{{ aiTrans('Sağlayıcı') }}</span></p>
        <h4><span id="Kişisel_Veriler">{{ aiTrans('Kişisel Veriler') }}</span></h4>
        <p>{{ aiTrans('Kişisel Veriler, bu verilere (veya bu verilere ve diğer bilgilere) dayanarak tanımlanabilen bir canlı birey hakkında olan verileri ifade eder.') }}
        </p>
        <h4><span id="Kullanım_Verileri">{{ aiTrans('Kullanım Verileri') }}</span></h4>
        <p>{{ aiTrans('Kullanım Verileri, Hizmetin kullanımıyla ya da Hizmetin altyapısından otomatik olarak toplanan verileri ifade eder (örneğin, bir sayfa ziyaretinin süresi).') }}
        </p>
        <h4><span id="Çerezler">{{ aiTrans('Çerezler') }}</span></h4>
        <p>{{ aiTrans('Çerezler, cihazınızda (bilgisayar veya mobil cihaz) saklanan küçük veri parçalarıdır.') }}</p>
        <h4><span id="Veri_Yönetici">{{ aiTrans('Veri Yöneticisi') }}</span></h4>
        <p>{{ aiTrans('Veri Yöneticisi, kişisel bilgilerin hangi amaçlarla ve nasıl işleneceğini belirleyen gerçek veya tüzel kişidir. Bu Gizlilik Politikasının amacı doğrultusunda, biz Kişisel Verilerinizin Veri Yöneticisiyiz.') }}
        </p>
        <h4><span
                id="Veri_İşleyiciler_veya_Hizmet_Sağlayıcıları">{{ aiTrans('Veri İşleyiciler (veya Hizmet Sağlayıcıları)') }}</span>
        </h4>
        <p>{{ aiTrans('Veri İşleyici (veya Hizmet Sağlayıcı), verileri Veri Yöneticisi adına işleyen gerçek veya tüzel kişidir. Verilerinizi daha etkili bir şekilde işlemek için çeşitli Hizmet Sağlayıcıların hizmetlerinden faydalanabiliriz.') }}
        </p>
        <h4><span id="Veri_Sahibi_veya_Kullanıcı">{{ aiTrans('Veri Sahibi (veya Kullanıcı)') }}</span></h4>
        <p>{{ aiTrans('Veri Sahibi, Hizmetimizi kullanan ve Kişisel Verilerin konusu olan herhangi bir canlı bireydir.') }}
        </p>
        <h2><span id="Bilgi_Toplama_Ve_Kullanım">{{ aiTrans('Bilgi Toplama ve Kullanım') }}</span></h2>
        <p>{{ aiTrans('Çeşitli amaçlar için birçok farklı türde bilgi topluyoruz, böylece Hizmetimizi size sunabilir ve geliştirebiliriz.') }}
        </p>
        <h4><span id="Toplanan_Verilerin_Tipleri">{{ aiTrans('Toplanan Verilerin Türleri') }}</span></h4>
        <h4><span id="Kişisel_Veriler-2">{{ aiTrans('Kişisel Veriler') }}</span></h4>



        <p>{{ aiTrans('Hizmetimizi kullanırken, sizden sizinle iletişim kurmak veya tanımlamak için kullanılabilecek belirli kişisel tanımlanabilir bilgileri sağlamanızı isteyebiliriz (“Kişisel Veriler”). Kişisel tanımlanabilir bilgiler, ancak bunlarla sınırlı olmamak üzere şunları içerebilir:') }}
        </p>
        <ul>
            <li>{{ aiTrans('E-posta adresi') }}</li>
            <li>{{ aiTrans('Ad ve soyad') }}</li>
            <li>{{ aiTrans('Telefon numarası') }}</li>
            <li>{{ aiTrans('Adres, Eyalet, İl, Posta kodu, Şehir') }}</li>
            <li>{{ aiTrans('Çerezler ve Kullanım Verileri') }}</li>
        </ul>
        <p>{{ aiTrans('Kişisel Verilerinizi, size haber bültenleri, pazarlama veya tanıtım materyalleri ve ilginizi çekebilecek diğer bilgilerle iletişim kurmak için kullanabiliriz. Bu iletişimlerden herhangi birini veya tamamını almak istemiyorsanız, lütfen gönderdiğimiz e-postadaki iptal bağlantısını veya talimatlarını izleyin veya bizimle iletişime geçin.') }}
        </p>
        <h4><span id="Kullanım_Verileri-2">{{ aiTrans('Kullanım Verileri') }}</span></h4>
        <p>{{ aiTrans('Hizmetin nasıl erişildiği ve kullanıldığına dair bilgiler de toplayabiliriz (“Kullanım Verileri”). Bu Kullanım Verileri, bilgisayarınızın Internet Protokol adresi (örneğin, IP adresi), tarayıcı türü, tarayıcı sürümü, ziyaret ettiğiniz Hizmet sayfaları, ziyaret tarih ve saati, bu sayfalarda geçirdiğiniz süre, benzersiz cihaz tanımlayıcıları ve diğer tanılama verileri gibi bilgileri içerebilir.') }}
        </p>
        <h4><span id="İzleme_Çerezleri_Verileri">{{ aiTrans('İzleme Çerezleri Verileri') }}</span></h4>


        <p>{{ aiTrans('Çerezler ve benzeri izleme teknolojilerini, Hizmetimizdeki etkinliği izlemek ve belirli bilgileri tutmak için kullanıyoruz.') }}
        </p>
        <p>{{ aiTrans('Çerezler, anonim bir benzersiz tanımlayıcı içerebilecek küçük veri dosyalarıdır. Çerezler, bir web sitesinden tarayıcınıza gönderilir ve cihazınızda saklanır. Ayrıca, bilgileri toplamak ve izlemek, Hizmetimizi geliştirmek ve analiz etmek için kullanılan izleme teknolojileri arasında işaretçiler, etiketler ve betikler bulunmaktadır.') }}
        </p>
        <p>{{ aiTrans('Tarayıcınıza tüm çerezleri reddetmesini veya bir çerezin gönderildiğinde belirtilmesini talimat verebilirsiniz. Ancak çerezleri kabul etmezseniz, Hizmetimizin bazı bölümlerini kullanamayabilirsiniz.') }}
        </p>
        <p>{{ aiTrans('Kullandığımız Çerez Örnekleri:') }}</p>
        <ul>
            <li><strong>{{ aiTrans('Oturum Çerezleri.') }}</strong>
                {{ aiTrans('Hizmetimizi işletmek için Oturum Çerezlerini kullanıyoruz.') }}</li>
            <li><strong>{{ aiTrans('Tercih Çerezleri.') }}</strong>
                {{ aiTrans('Tercihlerinizi ve çeşitli ayarları hatırlamak için Tercih Çerezlerini kullanıyoruz.') }}</li>
            <li><strong>{{ aiTrans('Güvenlik Çerezleri.') }}</strong>
                {{ aiTrans('Güvenlik amaçları için Güvenlik Çerezlerini kullanıyoruz.') }}</li>
            <li><strong>{{ aiTrans('Reklam Çerezleri.') }}</strong>
                {{ aiTrans('Reklam Çerezleri, ilginize ve ilgi alanlarınıza uygun reklamlar sunmak için kullanılır.') }}
            </li>
        </ul>
        <h4><span id="Veri_Kullanımı">{{ aiTrans('Veri Kullanımı') }}</span></h4>
        <p><span class="b">{{ aiTrans('Sağlayıcı') }}</span>
            {{ aiTrans('toplanan verileri çeşitli amaçlar için kullanır:') }}</p>
        <ul>
            <li>{{ aiTrans('Hizmetimizi sağlamak ve sürdürmek') }}</li>
            <li>{{ aiTrans('Hizmetimizdeki değişiklikler hakkında sizi bilgilendirmek') }}</li>
            <li>{{ aiTrans('Hizmetimizin etkileşimli özelliklerine katılmanıza izin vermek') }}
            </li>
            <li>{{ aiTrans('Müşteri desteği sağlamak') }}</li>
            <li>{{ aiTrans('Hizmetimizi geliştirebilmek için analiz veya değerli bilgiler toplamak') }}</li>
            <li>{{ aiTrans('Hizmetimizin kullanımını izlemek') }}</li>
            <li>{{ aiTrans('Teknik sorunları tespit etmek, önlemek ve çözmek') }}</li>
            <li>{{ aiTrans('Daha önce satın aldığınız veya bilgi talep ettiğiniz diğer mal, hizmet ve etkinlikler hakkında size haber, özel teklifler ve genel bilgiler sunmak') }}
            </li>
        </ul>
        <h4><span
                id="Genel_Veriler_Koruma_Yönetmeliği_GDPR_Kapsamında_Kişisel_Verilerin_Işlenmesi_İçin_Hukuki_Gerekçe">{{ aiTrans('Genel Veri Koruma Yönetmeliği (GDPR) Kapsamında Kişisel Verilerin İşlenmesi İçin Hukuki Gerekçe') }}</span>
        </h4>


        <p>{{ aiTrans('Eğer Avrupa Ekonomik Alanı (EEA) içindeyseniz,') }} <span
                class="b">{{ aiTrans('Sağlayıcı') }}</span>
            {{ aiTrans('bu Gizlilik Politikasında tanımlanan kişisel bilgileri toplamanın ve kullanmanın hukuki gerekçesi, topladığımız Kişisel Verilere ve bunları topladığımız belirli bağlama bağlıdır.') }}
        </p>
        <p><span class="b">{{ aiTrans('Sağlayıcı') }}</span>
            {{ aiTrans('Kişisel Verilerinizi şu nedenlerle işleyebilir:') }}</p>
        <ul>
            <li>{{ aiTrans('Sizinle bir sözleşme imzalamamız gerekiyor') }}</li>
            <li>{{ aiTrans('Bunu yapmamız için bize izin verdiniz') }}</li>
            <li>{{ aiTrans('İşleme, meşru menfaatlerimize uygundur ve sizin haklarınız tarafından geçersiz kılınmaz') }}
            </li>
            <li>{{ aiTrans('Yasaya uymak') }}</li>
        </ul>
        <h4><span id="Veri_Saklama">{{ aiTrans('Veri Saklama') }}</span></h4>
        <p><span class="b">{{ aiTrans('Sağlayıcı') }}</span>
            {{ aiTrans('Kişisel Verilerinizi yalnızca bu Gizlilik Politikasında belirlenen amaçlar için gerekli olduğu sürece saklayacaktır. Yasal yükümlülüklerimizi (örneğin, yürürlükteki yasalara uymak için verilerinizi saklamamız gerekiyorsa) yerine getirmek, ihtilafları çözmek ve hukuki sözleşmelerimizi ve politikalarımızı uygulamak için Kişisel Verilerinizi saklayacağız.') }}
        </p>
        <p><span class="b">{{ aiTrans('Sağlayıcı') }}</span>
            {{ aiTrans('Ayrıca Kullanım Verilerini içsel analiz amaçları için de saklayacaktır. Kullanım Verileri genellikle daha kısa bir süre boyunca saklanır, bu veriler güvenliği artırmak veya Hizmetimizin işlevselliğini geliştirmek için kullanılıyorsa ya da bu verileri daha uzun süre saklamamız gerekiyorsa.') }}
        </p>
        <h2><span id="Verilerin_Transferi">{{ aiTrans('Verilerin Transferi') }}</span></h2>
        <p>{{ aiTrans('Bilgileriniz, Kişisel Veriler de dahil olmak üzere, bulunduğunuz eyalet, il, ülke veya diğer hükümet yargı alanlarının dışında bulunan bilgisayarlara aktarılabilir ve orada saklanabilir; veri koruma yasaları, sizin yargı alanınızdakilerden farklı olabilir.') }}
        </p>
        <p>{{ aiTrans('Bulgaristan dışında bulunuyorsanız ve bize bilgi vermeyi seçerseniz, lütfen bu verilerin, Kişisel Veriler dahil, Bulgaristan’a aktarılacağını ve orada işleneceğini unutmayın.') }}
        </p>
        <p>{{ aiTrans('Bu Gizlilik Politikasına onay vermeniz, bu tür bilgileri gönderdiğinizde bu transferi kabul ettiğiniz anlamına gelir.') }}
        </p>
        <p><span class="b">{{ aiTrans('Sağlayıcı') }}</span>
            {{ aiTrans('verilerinizin güvenli bir şekilde işlenmesini sağlamak ve bu Gizlilik Politikasına uygun olmasını sağlamak için gerekli tüm makul adımları atacaktır ve kişisel verilerinizi bir kuruluş veya bir ülkeye aktarmayacaktır; bu, verilerinizi ve diğer kişisel bilgilerinizi güvence altına alan yeterli kontroller sağlanmadıkça mümkün olmayacaktır.') }}
        </p>
        <h4><span id="Verilerin_İfşası">{{ aiTrans('Verilerin İfşası') }}</span></h4>
        <h5><span id="Ticari_İşlem">{{ aiTrans('Ticari İşlem') }}</span></h5>
        <p>{{ aiTrans('Eğer') }} <span class="b">{{ aiTrans('Sağlayıcı') }}</span>
            {{ aiTrans('bir birleşme, satın alma veya varlık satışı ile ilgiliyse, Kişisel Verileriniz aktarılabilir. Kişisel Verilerinizin aktarıldığı ve farklı bir Gizlilik Politikasına tabi olduğu konusunda bildirim sağlayacağız.') }}
        </p>
        <h4><span id="Hukuki_Gereklilikler">{{ aiTrans('Hukuki Gereklilikler') }}</span></h4>



        <p><span class="b">{{ aiTrans('Sağlayıcı') }}</span>
            {{ aiTrans('Kişisel Verilerinizi aşağıdaki gerekçelerle ifşa edebilir:') }}
        </p>
        <ul>
            <li>{{ aiTrans('Hukuki bir yükümlülüğe uymak') }}</li>
            <li>{{ aiTrans('Sağlayıcının haklarını veya mülkünü korumak ve savunmak') }} <span
                    class="b">{{ aiTrans('Sağlayıcı') }}</span></li>
            <li>{{ aiTrans('Hizmet ile ilgili olası yanlışlıkları önlemek veya araştırmak') }}</li>
            <li>{{ aiTrans('Hizmetin kullanıcılarının veya kamuoyunun kişisel güvenliğini korumak') }}</li>
            <li>{{ aiTrans('Hukuki sorumluluğa karşı koruma') }}</li>
        </ul>
        <h4><span id="Verilerin_Güvenliği">{{ aiTrans('Verilerin Güvenliği') }}</span></h4>
        <p>{{ aiTrans('Verilerinizin güvenliği bizim için önemlidir, ancak internet üzerinden iletim yöntemi veya elektronik depolama yöntemi %100 güvenli değildir. Kişisel Verilerinizi korumak için ticari olarak kabul edilebilir yöntemler kullanmaya çalışsak da, mutlak güvenliğini garanti edemeyiz.') }}
        </p>
        <h4><span
                id="Genel_Veriler_Koruma_Yönetmeliği_GDPR_Kapsamında_Verilerin_Koruma_Haklarınız">{{ aiTrans('Genel Veri Koruma Yönetmeliği (GDPR) Kapsamında Veri Koruma Haklarınız') }}</span>
        </h4>
        <p>{{ aiTrans('Eğer Avrupa Ekonomik Alanı (EEA) sakiniyseniz, belirli veri koruma haklarına sahipsiniz.') }}
            <span class="b">{{ aiTrans('Sağlayıcı') }}</span>
            {{ aiTrans('Kişisel Verilerinizi düzeltmenizi, değiştirmenizi, silmenizi veya kullanımını kısıtlamanızı sağlamak için makul adımlar atmayı amaçlamaktadır.') }}
        </p>
        <p>{{ aiTrans('Hakkınızda hangi Kişisel Verileri tuttuğumuzu öğrenmek ve bunların sistemlerimizden kaldırılmasını istiyorsanız, lütfen bizimle iletişime geçin.') }}
        </p>
        <p>{{ aiTrans('Belirli koşullarda, aşağıdaki veri koruma haklarına sahipsiniz:') }}</p>
        <p><strong>{{ aiTrans('Bizdeki bilgilerinize erişim, güncelleme veya silme hakkı.') }}</strong>
            {{ aiTrans('Mümkün olduğunda, Kişisel Verilerinizi doğrudan hesap ayarları bölümünüzden erişebilir, güncelleyebilir veya silme talebinde bulunabilirsiniz. Bu eylemleri kendiniz gerçekleştiremiyorsanız, lütfen bizimle iletişime geçin.') }}<br>
            <strong>{{ aiTrans('Düzeltme hakkı.') }}</strong>
            {{ aiTrans('Bilgilerinizin yanlış veya eksik olması durumunda, bu bilgilerin düzeltilmesini talep etme hakkına sahipsiniz.') }}<br>
            <strong>{{ aiTrans('İtiraz hakkı.') }}</strong>
            {{ aiTrans('Kişisel Verilerinizi işlememize itiraz etme hakkına sahipsiniz.') }}<br>
            <strong>{{ aiTrans('Kısıtlama hakkı.') }}</strong>
            {{ aiTrans('Kişisel bilgilerinizin işlenmesini kısıtlamamızı talep etme hakkına sahipsiniz.') }}<br>
            <strong>{{ aiTrans('Veri taşınabilirliği hakkı.') }}</strong>
            {{ aiTrans('Sizdeki bilgilerin kopyasının yapılandırılmış, makine tarafından okunabilir ve yaygın olarak kullanılan bir formatta sağlanması hakkına sahipsiniz.') }}<br>
            <strong>{{ aiTrans('Onayı geri çekme hakkı.') }}</strong>
            {{ aiTrans('Ayrıca,') }} <span class="b">{{ aiTrans('Sağlayıcı') }}</span>
            {{ aiTrans('kişisel bilgilerinizin işlenmesi için rıza gösterdiğiniz durumlarda, bu rızanızı istediğiniz zaman geri çekme hakkına sahipsiniz.') }}</p>
        <p>{{ aiTrans('Lütfen bu taleplere yanıt vermeden önce kimliğinizi doğrulamanızı isteyebileceğimizi unutmayın.') }}
        </p>
        <p>{{ aiTrans('Kişisel Verilerinizi toplama ve kullanma konusunda bir Veri Koruma Otoritesine şikayette bulunma hakkına sahipsiniz. Daha fazla bilgi için, lütfen Avrupa Ekonomik Alanındaki yerel veri koruma otoritenizle iletişime geçin.') }}
        </p>
        <h2><span id="Hizmet_Sağlayıcıları">{{ aiTrans('Hizmet Sağlayıcıları') }}</span></h2>




        <p>{{ aiTrans('Hizmetimizi kolaylaştırmak için üçüncü taraf şirketleri ve bireyleri işe alabiliriz (“Hizmet Sağlayıcıları”), Hizmeti adımıza sağlamak, Hizmet ile ilgili hizmetler gerçekleştirmek veya Hizmetimizin nasıl kullanıldığına dair analizlerimize yardımcı olmak için.') }}
</p>
<p>{{ aiTrans('Bu üçüncü tarafların Kişisel Verilerinize yalnızca bu görevleri yerine getirmek için erişimi vardır ve başka bir amaç için ifşa etmemek veya kullanmamaya zorunludurlar.') }}
</p>
<h4><span id="Analiz">{{ aiTrans('Analiz') }}</span></h4>
<p>{{ aiTrans('Hizmetimizin kullanımını izlemek ve analiz etmek için üçüncü taraf Hizmet Sağlayıcıları kullanabiliriz.') }}
</p>



<p><strong>{{ aiTrans('Google Analytics') }}</strong><br>
    {{ aiTrans('Google Analytics, web sitesi trafiğini takip eden ve raporlayan bir web analitik hizmetidir. Google, toplanan verileri Hizmetimizin kullanımını takip etmek ve izlemek için kullanır. Bu veri diğer Google hizmetleriyle paylaşılmaktadır. Google, toplanan verileri kendi reklam ağındaki reklamları bağlamlaştırmak ve kişiselleştirmek için kullanabilir. Hizmet üzerindeki etkinliğinizi Google Analyticse sunmaktan vazgeçmek için Google Analytics opt-out tarayıcı eklentisini yükleyebilirsiniz. Bu eklenti, Google Analytics JavaScript (ga.js, analytics.js ve dc.js) ile Google Analyticse ziyaret etkinliği hakkında bilgi paylaşımını engeller. Googleın gizlilik uygulamaları hakkında daha fazla bilgi için lütfen Google Gizlilik Şartları web sayfasını ziyaret edin:') }}
    <a href="{{ route('home', $country) }}" target="_blank"
        rel="noopener">{{ aiTrans('http://www.google.com/intl/en/policies/privacy/') }}</a></p>
<h4><span id="Reklam">{{ aiTrans('Reklam') }}</span></h4>
<p>{{ aiTrans('Hizmetimizi desteklemek ve sürdürmek için size reklam göstermek için üçüncü taraf Hizmet Sağlayıcıları kullanabiliriz.') }}
</p>
<p><strong>{{ aiTrans('Google AdSense DoubleClick Çerezi') }}</strong><br>
    {{ aiTrans('Google, üçüncü taraf bir satıcı olarak, Hizmetimizde reklam sunmak için çerezler kullanmaktadır. Google’ın DoubleClick çerezini kullanması, kendisinin ve ortaklarının, kullanıcılarımıza, Hizmetimizi veya diğer web sitelerini ziyaret etmesine dayalı olarak reklam sunmasına olanak tanır. İlgi alanına dayalı reklamlardan vazgeçmek için Google Reklam Ayarları web sayfasını ziyaret edebilirsiniz:') }}
    <a href="{{ route('home', $country) }}" target="_blank"
        rel="noopener">http://www.google.com/ads/preferences</a></p>
<h4><span id="Davranışsal_Yeniden_Pazarlama">{{ aiTrans('Davranışsal Yeniden Pazarlama') }}</span></h4>




<p><span class="b">{{ aiTrans('Sağlayıcı') }}</span>
    {{ aiTrans('yeniden pazarlama hizmetlerini kullanarak, Hizmetimizi ziyaret ettikten sonra üçüncü taraf web sitelerinde size reklam yapmaktadır. Biz ve üçüncü taraf satıcılarımız, Hizmetimize olan önceki ziyaretlerinize dayalı olarak reklamları bilgilendirmek, optimize etmek ve sunmak için çerezler kullanıyoruz.') }}
</p>


        
        <p><strong>{{ aiTrans('Google AdWords') }}</strong><br>
Tjänsten för remarketing via Google AdWords tillhandahålls av Google Inc. Du kan avstå från Google Analytics för visningsannonsering och anpassa annonserna på Google Display Network genom att besöka sidan för Google Ads-inställningar: http://www.google.com/settings/ads. Google rekommenderar också att du installerar Google Analytics Opt-out-tillägget för din webbläsare – https://tools.google.com/dlpage/gaoptout. Google Analytics Opt-out-tillägget ger besökare möjlighet att förhindra att deras data samlas in och används av Google Analytics. För mer information om Googles sekretesspraxis, vänligen besök Googles sekretessvillkor på webbsidan: http://www.google.com/intl/en/policies/privacy.                
                
                
                
       <p><strong>{{ aiTrans('Facebook') }}</strong><br>
    {{ aiTrans('Facebook återmarknadsföringstjänst tillhandahålls av Facebook Inc. Du kan lära dig mer om intressebaserad annonsering från Facebook genom att besöka denna sida:') }}
    
    {{ aiTrans('För att avstå från Facebooks intressebaserade annonser, följ dessa instruktioner från Facebook:') }} https://www.facebook.com/help/568137493302217
    {{ aiTrans('Facebook följer de självreglerande principerna för online beteendeannonsering som fastställts av Digital Advertising Alliance. Du kan också avstå från Facebook och andra deltagande företag genom Digital Advertising Alliance i USA') }}
    ,
    {{ aiTrans('Digital Advertising Alliance of Canada i Kanada') }} 
    {{ aiTrans('eller European Interactive Digital Advertising Alliance i Europa') }} ,
    {{ aiTrans('eller avstå med hjälp av inställningarna på din mobila enhet. För mer information om Facebooks sekretesspraxis, vänligen besök Facebooks dataskyddspolicy:') }}
    </p>
<h4><span id="Links_To_Other_Sites">{{ aiTrans('Länkar till andra webbplatser') }}</span></h4>
<p>{{ aiTrans('Vår tjänst kan innehålla länkar till andra webbplatser som inte drivs av oss. Om du klickar på en länk från en tredje part kommer du att dirigeras till den tredje partens webbplats. Vi rekommenderar starkt att du granskar sekretesspolicyn för varje webbplats du besöker.') }}
</p>
<p>{{ aiTrans('Vi har ingen kontroll över och tar inget ansvar för innehållet, sekretesspolicyn eller praxis för några tredje parts webbplatser eller tjänster.') }}
</p>
<h4><span id="Children8217s_Privacy">{{ aiTrans('Barns sekretess') }}</span></h4>
<p>{{ aiTrans('Vår tjänst riktar sig inte till någon under 18 år (“Barn”).') }}</p>
<p>{{ aiTrans('Vi samlar inte medvetet in personlig identifierbar information från någon under 18 år. Om du är en förälder eller vårdnadshavare och är medveten om att dina barn har gett oss personlig data, vänligen kontakta oss. Om vi blir medvetna om att vi har samlat in personlig data från barn utan verifiering av föräldrasamtycke, vidtar vi åtgärder för att ta bort den informationen från våra servrar.') }}
</p>
<h4><span id="Changes_To_This_Privacy_Policy">{{ aiTrans('Ändringar i denna sekretesspolicy') }}</span></h4>
<p>{{ aiTrans('Vi kan uppdatera vår sekretesspolicy från tid till annan. Vi kommer att meddela dig om eventuella ändringar genom att publicera den nya sekretesspolicyn på denna sida.') }}
</p>
<p>{{ aiTrans('Vi kommer att informera dig via e-post och/eller en framträdande avisering på vår tjänst, innan ändringen träder i kraft och uppdatera “giltighetsdatumet” högst upp i denna sekretesspolicy.') }}
</p>
<p>{{ aiTrans('Det rekommenderas att du regelbundet granskar denna sekretesspolicy för eventuella ändringar. Ändringar av denna sekretesspolicy träder i kraft när de publiceras på denna sida.') }}
</p>
<h4><span id="Contact_Us">{{ aiTrans('Kontakta oss') }}</span></h4>
<p>{{ aiTrans('Om du har några frågor om denna sekretesspolicy, vänligen kontakta oss via e-post.') }}</p>

    </main>
</div>
@endsection
