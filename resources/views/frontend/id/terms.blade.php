@extends('layouts.app')
@section('title', $website_title .' | Syarat dan Ketentuan')

@push('meta')
    <title>{{ "$website_title | Kebijakan dan Syarat Penggunaan" }}</title>
    <meta name="description" content="{{ "Memahami Hak dan Kewajiban Anda pada $website_title serta Cara Aman Menggunakan Layanan" }}" />
@endpush
@section('content')
    <section class="terms-and-conditions wf-section">
        <div class="container w-container">
            <h1 class="terms-and-conditions-title">SYARAT &amp; KETENTUAN</h1>
            <div class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('home', $country) }}">{{ $website_title }}</a></li>
                    <li>Syarat dan ketentuan</li>
                </ol>
            </div>
            <div class="terms-and-conditions-text">

                <p>
                    {{ aiTrans('Terima kasih telah mengunjungi', $locale) }} <a
                        href="{{ route('home', $country) }}">{{ aiTrans('website', $locale) }}</a>
                    {{ aiTrans('(the “Website”) di mana Anda menemukan tautan ke Syarat dan Ketentuan ini (the “Website ”), dan ke', $locale) }}
                    <a href="{{ route('privacy', $country) }}">{{ aiTrans('Kebijakan Privasi', $locale) }}</a>
                    {{ aiTrans('(the "Kebijakan Privasi"). Website ini dioperasikan dan dikendalikan oleh', $locale) }}
                    {{ $website_title }}
                    {{ aiTrans('dan semua perusahaan induk, anak perusahaan atau entitas terkait, yang semuanya disebut sebagai', $locale) }}
                    {{ $website_title }}.
                    {{ aiTrans('Website adalah properti kami (secara kolektif disebut "kami", "milik kami" atau "kita") dan Anda dapat menghubungi kami kapan saja melalui email di:', $locale) }}
                    <span>info{{ '@' . $website_title }}</span>
                </p>
                <p>
                    {{ aiTrans('Dengan mengakses Website atau memanfaatkan produk dan/atau layanan kami ("Layanan Vendor" dan secara kolektif dengan Layanan Langganan, disebut sebagai "Layanan"), Anda setuju untuk mematuhi Syarat Penggunaan ini ("Syarat") dan Kebijakan Privasi kami. Syarat ini mencakup aturan operasional, kebijakan, informasi, dan syarat tambahan lainnya. Kami berhak untuk mengubah Syarat dari waktu ke waktu tanpa pemberitahuan sebelumnya dan atas kebijaksanaan kami. Adalah tanggung jawab Anda untuk secara berkala meninjau halaman ini untuk pembaruan Syarat, yang akan mulai berlaku setelah diposting. Penggunaan Anda yang terus berlanjut atas Website akan dianggap sebagai penerimaan Syarat.', $locale) }}
                </p>
                <p>
                    {{ aiTrans('Harap tinjau dengan cermat syarat lengkap dari Syarat & Ketentuan ini. Jika Anda tidak setuju dengan bagian manapun darinya, Anda tidak diizinkan untuk menggunakan Layanan atau Website dengan cara apapun. Kami berhak untuk menolak akses ke Layanan dan/atau Website atas kebijaksanaan kami sendiri.', $locale) }}
                </p>
                <h3>{{ aiTrans('TIDAK ADA NASIHAT INVESTASI', $locale) }}</h3>
                <p>
                    {{ aiTrans('Kecuali dinyatakan lain secara tegas, website ini tidak dirancang untuk tujuan memberikan nasihat keuangan atau investasi pribadi. Informasi yang diberikan tidak mempertimbangkan tujuan investasi khusus Anda, situasi keuangan atau kebutuhan investasi.', $locale) }}
                </p>
                <p>
                    {{ aiTrans('Anda harus menilai apakah informasi di website ini sesuai dengan tujuan investasi khusus Anda, situasi keuangan dan kebutuhan investasi. Anda harus melakukan ini sebelum membuat keputusan investasi berdasarkan informasi yang diberikan di atau sehubungan dengan website ini. Anda dapat melakukan penilaian ini sendiri atau mencari bantuan profesional dari penasihat keuangan independen.', $locale) }}
                </p>
                <p>
                    {{ aiTrans('Kecuali dinyatakan lain secara tegas, informasi di website ini bukan merupakan rekomendasi untuk berinvestasi dalam produk atau layanan keuangan yang ditawarkan oleh anggota grup perusahaan IG manapun.', $locale) }}
                </p>
                <h3>{{ aiTrans('PRODUK DAN LAYANAN', $locale) }}</h3>
                <p>
                    {{ aiTrans('Tidak semua produk dan layanan yang disebutkan di website ini disediakan oleh kami. Identifikasi atau penggunaan produk, layanan, website atau jaringan pihak ketiga tidak merupakan dukungan terhadap produk, layanan, atau website atau jaringan tersebut. Website ini mungkin memungkinkan Anda untuk mengakses website dan jaringan yang disediakan oleh orang lain selain kami melalui tautan hypertext atau tautan lainnya.', $locale) }}
                </p>
                <p>
                    {{ aiTrans('Kami tidak menerima tanggung jawab atau kewajiban dalam bentuk apapun sehubungan dengan materi di website atau jaringan manapun yang tidak berada di bawah kendali langsung kami. Anda mengakui bahwa akses Anda ke website atau jaringan lain tersebut melalui tautan seperti itu mungkin memerlukan kami untuk memberikan informasi tertentu tentang Anda kepada pemilik website atau jaringan tersebut. Tidak ada yang ada di website ini dimaksudkan untuk atau harus dipahami oleh Anda sebagai nasihat investasi atau keuangan dari kami.', $locale) }}
                </p>
                <h3>{{ aiTrans('LINGKUP DAN MODIFIKASI', $locale) }}</h3>
                <p>
                    {{ aiTrans('Anda setuju dengan syarat yang diuraikan di sini terkait penggunaan Anda atas Website kami. Syarat ini merupakan keseluruhan perjanjian antara Anda dan kami, menggantikan semua perjanjian, pernyataan, jaminan, dan pemahaman sebelumnya mengenai Website.', $locale) }}
                </p>
                <p>
                    {{ aiTrans('Harap dicatat bahwa Syarat ini dapat berubah secara berkala. Jika kami memodifikasi Syarat ini, kami akan memberi tahu Anda tentang pilihan yang Anda miliki akibat perubahan tersebut. Selain itu, kami akan memposting pemberitahuan yang menunjukkan modifikasi tersebut. Penggunaan Anda yang terus berlanjut atas Website dan/atau Layanan kami menyiratkan persetujuan penuh Anda untuk mematuhi syarat dan ketentuan yang diperbarui yang berlaku pada saat itu. Adalah tanggung jawab Anda untuk memeriksa halaman ini secara teratur untuk pembaruan dan/atau perubahan.', $locale) }}
                </p>
                <h3>{{ aiTrans('PERSYARATAN', $locale) }}</h3>
                <p>
                    {{ aiTrans('Website dan Layanan kami hanya tersedia untuk individu yang memenuhi syarat untuk memasuki kontrak yang mengikat secara hukum berdasarkan hukum yang berlaku. Mereka tidak dimaksudkan untuk digunakan oleh individu di bawah usia delapan belas (18) tahun. Jika Anda di bawah usia delapan belas (18) tahun, Anda tidak memiliki izin untuk menggunakan dan/atau mengakses Website dan/atau Layanan.', $locale) }}
                </p>
                <h3>{{ aiTrans('DESKRIPSI LAYANAN', $locale) }}</h3>
                <p>
                    <i>{{ aiTrans('Layanan Langganan:', $locale) }}</i>
                    {{ aiTrans('Setelah mendaftar di Website dan menerima persetujuan dari kami, Anda dapat memperoleh, atau mencoba memperoleh, Layanan Langganan dengan biaya atau tanpa biaya. Layanan ini menyediakan konten email, teks, dan materi lainnya ("Konten Langganan") yang relevan untuk pemasaran online dari kami dan mitra pihak ketiga ("Penyedia Pihak Ketiga"). Ini bukan nasihat investasi. Anda memahami dan setuju bahwa kami tidak bertanggung jawab atau berkewajiban atas akurasi, kelengkapan, atau kesesuaian Konten Langganan.', $locale) }}
                </p>
                <p>
                    <i>{{ aiTrans('Layanan Vendor dan Pihak Ketiga:', $locale) }}</i>
                    {{ aiTrans('Dengan mengisi formulir pendaftaran, Anda dapat memperoleh, atau mencoba memperoleh, produk dan/atau layanan tertentu dari Website. Deskripsi produk dan/atau layanan di Website mungkin disediakan oleh Penyedia Pihak Ketiga. Kami tidak menjamin akurasi atau kelengkapan deskripsi tersebut. Anda memahami dan setuju bahwa kami tidak bertanggung jawab atau berkewajiban atas ketidakmampuan Anda untuk memperoleh produk dan/atau layanan dari Website atau mitra afiliasi kami serta sengketa apapun dengan penjual produk, distributor, penyedia pihak ketiga yang mungkin Anda ajak kerja sama sehubungan dengan website.', $locale) }}
                </p>
                <p>
                    <i>{{ aiTrans('Umum:', $locale) }}</i>
                    {{ aiTrans('Untuk menggunakan Layanan, Anda harus memberikan Data Pendaftaran Layanan yang akurat, dan kami berhak untuk menolak data yang tidak lengkap, curang, atau tidak dapat diterima. Kecuali dinyatakan lain secara tegas, tawaran masa depan yang meningkatkan fitur Website akan tunduk pada Syarat ini. Anda setuju bahwa kami tidak bertanggung jawab atas ketidakmampuan Anda untuk menggunakan dan/atau memenuhi syarat untuk Layanan dan setiap modifikasi, penangguhan, atau penghentian.', $locale) }}
                </p>
                <h3>{{ aiTrans('HAK KEKAYAAN INTELEKTUAL', $locale) }}</h3>
                <p>
                    {{ aiTrans('Website, Konten, dan Layanan, termasuk organisasi, grafik, desain, kompilasi, perangkat lunak, dan hal-hal lainnya, dilindungi di bawah hak cipta, merek dagang, dan hak milik lainnya yang berlaku. Menggandakan, mendistribusikan, atau menjual bagian manapun dari Website, Konten, dan/atau Layanan adalah dilarang keras. Pengambilan materi dengan cara otomatis atau pengambilan untuk tujuan apapun tanpa izin tertulis adalah dilarang. Anda tidak memperoleh hak kepemilikan atas konten, dokumen, perangkat lunak, layanan, atau materi di Website. Nama kami, logo, grafik, ikon, dan nama layanan adalah merek dagang. Penggunaan tidak sah dari merek dagang apapun adalah dilarang keras.', $locale) }}
                </p>
                <h3>{{ aiTrans('INFORMASI RAHASIA', $locale) }}</h3>
                <p>
                    {{ aiTrans('Informasi rahasia merujuk pada informasi milik yang diidentifikasi sebagai demikian dan tidak termasuk informasi yang diketahui publik, pengetahuan yang sudah ada sebelumnya, informasi yang dikembangkan secara independen, atau informasi yang diterima dari pihak ketiga tanpa pembatasan pada pengungkapan. Kewajiban untuk melindungi informasi rahasia berakhir satu (1) tahun setelah pemutusan.', $locale) }}
                </p>
                <h3>{{ aiTrans('TAUTAN KE WEBSITE, CO-BRANDING, "FRAMING," DAN/ATAU MEREFERENSIKAN WEBSITE DILARANG', $locale) }}
                </h3>
                <p>
                    {{ aiTrans('Tautan Website atau bagiannya ke website lain tanpa otorisasi tegas kami adalah dilarang. "Framing" Website atau mereferensikan Uniform Resource Locator ("URL") tanpa izin tertulis kami adalah dilarang keras. Kerja sama untuk menghapus konten atau aktivitas tersebut diperlukan, dan Anda bertanggung jawab atas kerusakan yang terkait.', $locale) }}
                </p>
                <h3>{{ aiTrans('PENYUNTIKAN, PENGHAPUSAN, DAN MODIFIKASI', $locale) }}</h3>
                <p>
                    {{ aiTrans('Kami berhak untuk menyunting dan/atau menghapus dokumen, informasi, atau konten apapun di Website tanpa pemberitahuan sebelumnya.', $locale) }}
                </p>
                <h3>{{ aiTrans('PERNYATAAN TANGGUNG JAWAB', $locale) }}</h3>
                <p>
                    {{ aiTrans('WEBSITE, LAYANAN, KONTEN, DAN PRODUK PIHAK KETIGA DITAWARKAN "SEBAGAIMANA ADANYA" DAN "SEBAGAIMANA TERSEDIA", DENGAN SEMUA JAMINAN, TERSURAT DAN TERSIRAT, DITOLAK SEPAENUHNYA SEBAGAI DIIZINKAN OLEH HUKUM YANG BERLAKU. KAMI TIDAK MEMBERIKAN JAMINAN BAHAWA WEBSITE, LAYANAN, KONTEN, DAN/ATAU PRODUK PIHAK KETIGA AKAN MEMENUHI KEBUTUHAN ANDA ATAU TIDAK AKAN TERHENTI, TEPAT WAKTU, AMAN, ATAU TANPA KESALAHAN. ANDA SETUJU BAHWA KAMI TIDAK BERTANGGUNG JAWAB ATAS KLAIM APA PUN SEHUBUNGAN DENGAN KETIDAKMAMPUAN UNTUK MENGGUNAKAN WEBSITE, LAYANAN, KONTEN, DAN/ATAU PRODUK PIHAK KETIGA. WEBSITE MUNGKIN MENGANDUNG KESALAHAN, KESALAHAN, ATAU BATASAN, DAN KAMI TIDAK BERTANGGUNG JAWAB ATAS KETERSEDIAAN KONEKSI INTERNET.', $locale) }}
                </p>
                <h3>{{ aiTrans('BATASAN TANGGUNG JAWAB', $locale) }}</h3>
                <p>
                    {{ aiTrans('KAMI TIDAK BERTANGGUNG JAWAB ATAS KERUSAKAN LANGSUNG, TIDAK LANGSUNG, INSIDENTAL, KHUSUS, ATAU EXEMPLER, TERMASUK KEHILANGAN LABA, NILAI BAIK, PENGGUNAAN, DATA, ATAU KERUGIAN INTANGIBEL LAINNYA. BATASAN INI BERLAKU UNTUK SEMUA PENYEBAB TINDAKAN, TERMASUK PELANGGARAN KONTRAK, JAMINAN, KELALAIAN, TANGGUNG JAWAB KETAT, PENYALAHGUNAAN, DAN SEGALA TORT LAINNYA. ANDA MEMBEBASKAN KAMI DAN PENYEDIA PIHAK KETIGA KAMI DARI KEWAJIBAN, TANGGUNG JAWAB, DAN KLAIM YANG MELEBIHI BATASAN YANG DICANTUMKAN. JIKA HUKUM YANG BERLAKU TIDAK MEMPERBOLEHKAN BATASAN INI, TANGGUNG JAWAB MAKSIMAL KAMI DIBAWAH KEADAAN APAPUN ADALAH LIMA RATUS DOLAR ($500,00).', $locale) }}
                </p>
                <h3>{{ aiTrans('GANTI RUGI', $locale) }}</h3>
                <p>
                    {{ aiTrans('Anda setuju untuk mengganti rugi dan membebaskan kami, mitra, anak perusahaan, afiliasi, dan anggota, pejabat, direktur, karyawan, agen, dan mitra mereka yang masing-masing dari klaim, biaya, kerusakan, tuntutan, biaya, permintaan, dan/atau putusan yang diajukan oleh pihak ketiga karena atau timbul dari penggunaan Anda atas Website, Layanan, atau Konten; pelanggaran Anda terhadap Syarat ini; dan/atau pelanggaran Anda terhadap hak individu dan/atau entitas lain.', $locale) }}
                </p>
                <h3>{{ aiTrans('WEBSITE PIHAK KETIGA', $locale) }}</h3>
                <p>
                    {{ aiTrans('Website mungkin memberikan tautan ke website dan/atau sumber daya Internet lain yang dimiliki oleh Penyedia Pihak Ketiga. Kami tidak bertanggung jawab atas ketersediaan website dan/atau sumber daya pihak ketiga tersebut, maupun isinya, dan kami tidak mendukung atau mengambil tanggung jawab atas syarat, kebijakan privasi, konten, iklan, layanan, produk, atau materi mereka.', $locale) }}
                </p>
                <h3>{{ aiTrans('KEBIJAKAN PRIVASI/INFORMASI PENGUNJUNG', $locale) }}</h3>
                <p>
                    {{ aiTrans('Penggunaan Anda atas Website dan semua komentar, umpan balik, informasi, Data Pendaftaran, dan/atau materi yang diajukan tunduk pada Kebijakan Privasi kami. Kami berhak untuk menggunakan informasi mengenai penggunaan Website Anda dan informasi yang dapat diidentifikasi secara pribadi sesuai dengan Kebijakan Privasi kami dan hukum perlindungan data yang berlaku.', $locale) }}
                </p>
                <h3>{{ aiTrans('PERINGATAN HUKUM', $locale) }}</h3>
                <p>
                    {{ aiTrans('Setiap upaya untuk merusak, menghancurkan, merusak, mengotori, atau mengganggu operasi Website adalah pelanggaran hukum pidana dan perdata. Kami akan mengejar upaya hukum terhadap individu atau entitas yang melanggar sejauh yang diizinkan oleh hukum dan ekuitas.', $locale) }}
                </p>
                <h3>{{ aiTrans('PILIHAN HUKUM DAN TEMPAT', $locale) }}</h3>
                <p>
                    {{ aiTrans('Syarat ini diatur oleh dan ditafsirkan sesuai dengan hukum Inggris. Para Pihak akan berusaha untuk menegosiasikan penyelesaian dengan itikad baik untuk setiap klaim atau sengketa yang timbul dari atau terkait dengan Syarat & Ketentuan ini secara damai. Jika Para Pihak gagal menyepakati syarat, sengketa akan diajukan secara eksklusif untuk proses arbitrase yang bersifat rahasia di hadapan seorang arbiter tunggal di London berdasarkan aturan ICC, yang keputusannya bersifat final dan mengikat. Tidak ada pihak yang boleh mengajukan klaim ke pengadilan lokal tempat tinggalnya atau forum lainnya.', $locale) }}
                </p>
                <h3>{{ aiTrans('ADDENDUM PERLINDUNGAN DATA', $locale) }}</h3>
                <p>
                    {{ aiTrans('Addendum Perlindungan Data ini merupakan bagian dari Syarat dan Ketentuan kami. Istilah yang digunakan di sini memiliki arti yang ditentukan dalam Addendum ini. Kecuali diubah di bawah ini, Syarat tetap berlaku sepenuhnya.', $locale) }}
                </p>
                <ol class="nested-list">
                    <li>
                        <b>{{ aiTrans('Definisi', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                <b>{{ aiTrans('Hukum yang Berlaku:', $locale) }}</b>
                                {{ aiTrans('Hukum UE atau Negara Anggota mengenai Data Pribadi yang tunduk pada Hukum Perlindungan Data UE dan hukum lain yang berlaku untuk Data Pribadi yang tunduk pada Hukum Perlindungan Data lainnya.', $locale) }}
                            </li>
                            <li>
                                <b>{{ aiTrans('Pengendali:', $locale) }}</b>
                                {{ aiTrans('Entitas yang menentukan tujuan dan cara pemrosesan Data Pribadi.', $locale) }}
                            </li>
                            <li>
                                <b>{{ aiTrans('Hukum Perlindungan Data:', $locale) }}</b>
                                {{ aiTrans('Hukum Perlindungan Data UE dan hukum perlindungan atau privasi data dari negara lain manapun.', $locale) }}
                            </li>
                            <li>
                                <b>{{ aiTrans('Hukum Perlindungan Data UE:', $locale) }}</b>
                                {{ aiTrans('Arahan UE 95/46/EC, GDPR, dan hukum terkait.', $locale) }}
                            </li>
                            <li>
                                <b>{{ aiTrans('GDPR:', $locale) }}</b>
                                {{ aiTrans('Peraturan Perlindungan Data Umum UE 2016/679.', $locale) }}
                            </li>
                        </ol>
                    </li>
                    <li>
                        <b>{{ aiTrans('Pengumpulan dan Pemrosesan Data Pribadi', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                {{ aiTrans('Kami setuju untuk mematuhi semua Hukum Perlindungan Data yang berlaku dalam Pemrosesan Data Pribadi.', $locale) }}
                                <ol class="nested-list">
                                    <li>
                                        {{ aiTrans('Kami menyatakan dan menjamin bahwa kami memiliki izin dan persetujuan yang diperlukan dari subjek data untuk secara sah memungkinkan pengumpulan, pemrosesan, dan berbagi Data Pribadi melalui Layanan sesuai dengan Hukum yang Berlaku.', $locale) }}
                                    </li>
                                    <li>
                                        {{ aiTrans('Kami akan memelihara mekanisme untuk mendapatkan dan menarik kembali persetujuan, sesuai dengan Hukum yang Berlaku, dan kebijakan privasi yang tersedia untuk umum.', $locale) }}
                                    </li>
                                    <li>
                                        {{ aiTrans('Kami mengakui tidak menyediakan Layanan kepada anak di bawah usia delapan belas (18).', $locale) }}
                                    </li>
                                </ol>
                            </li>
                        </ol>
                    </li>
                    <li>
                        <b>{{ aiTrans('Keamanan', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                {{ aiTrans('Kami akan menerapkan langkah-langkah teknis dan organisasi yang sesuai untuk keamanan data sesuai dengan Pasal 32(1) GDPR.', $locale) }}
                            </li>
                        </ol>
                    </li>
                    <li>
                        <b>{{ aiTrans('Subpemrosesan', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                {{ aiTrans('Anda memberi kami wewenang untuk menunjuk Subpemroses dan memastikan kontrak tertulis dengan Subpemroses menawarkan tingkat perlindungan yang sama untuk Data Pribadi seperti yang diuraikan dalam Addendum ini dan memenuhi persyaratan GDPR.', $locale) }}
                            </li>
                        </ol>
                    </li>
                    <li>
                        <b>{{ aiTrans('Hak Subjek Data', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                {{ aiTrans('Kami akan membantu dalam menanggapi permintaan hak Subjek Data di bawah Hukum Perlindungan Data, mempertimbangkan sifat Pemrosesan.', $locale) }}
                            </li>
                        </ol>
                    </li>
                    <li>
                        <b>{{ aiTrans('Pelanggaran Data Pribadi', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                {{ aiTrans('Kami akan segera memberitahukan Subjek Data yang terkena dampak setelah kami mengetahui adanya Pelanggaran Data Pribadi, membantu dalam penyelidikan, mitigasi, dan remediasi.', $locale) }}
                            </li>
                        </ol>
                    </li>
                    <li>
                        <b>{{ aiTrans('Syarat Umum', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                {{ aiTrans('Sengketa atau klaim yang timbul di bawah Syarat ini tunduk pada yurisdiksi yang ditentukan di sini. Jika ada ketentuan yang tidak berlaku, sisa ketentuan akan tetap berlaku.', $locale) }}
                            </li>
                        </ol>
                    </li>
                    <li>
                        <b>{{ aiTrans('Amandemen', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                {{ aiTrans('Amandemen terhadap Syarat ini dapat dilakukan dari waktu ke waktu atas kebijaksanaan kami sendiri', $locale) }}
                            </li>
                        </ol>
                    </li>
                </ol>
                <p>
                    {{ aiTrans('Dengan menyetujui Syarat dan Ketentuan ini, Anda mengakui bahwa Anda telah membaca, memahami, dan setuju untuk terikat oleh semua syarat yang diuraikan di atas. Penggunaan Anda yang terus berlanjut atas Website dan Layanan merupakan penerimaan terhadap syarat ini. Jika Anda memiliki pertanyaan atau kekhawatiran, harap hubungi kami di', $locale) }}
                    <span>info{{ '@' . $website_title }}</span>
                </p>
                <script>
                    const emails = document.getElementsByClassName('email');
                    for (const email of emails) {
                        email.innerText = `info@${location.hostname}`;
                    }
                </script>
            </div>
        </div>
    </section>
@endsection
