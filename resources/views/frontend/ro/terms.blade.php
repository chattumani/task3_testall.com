@extends('layouts.app')

@push('meta')
    <title>{{ "$website_title | Regulamentele de utilizare" }}</title>
    <meta name="description" content="{{ "Accesați $website_title în siguranță. Citiți termenii de utilizare pentru a înțelege drepturile și îndatoririle dumneavoastră." }}" />
@endpush
@section('content')
    <section class="section2 sec3">
        <div class="uk-container">

            <div class="uk-text-center uk-margin-large-top uk-margin-large-bottom">
                <h1 class="f70">Términos de uso</h1>
            </div>
            <div>
                <p class="p1">1. {{aiTrans('General')}}</p>
                <p class="p2">1.1. {{aiTrans('Bine ați venit la')}} {{ $website_title }} („Site-ul”).</p>
                <p class="gt-block p3"><span
                        class="s1">{{ aiTrans('E-mailul nostru', $locale) }}&nbsp;</span>info{{ '@' . $website_title }}
                </p>
                <p class="p2">
                    {{ aiTrans('1.2. Site-ul web include informații despre platformele terților („Platformele terților”) pentru tranzacționare („Serviciile”).', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('1.3. Acești termeni de utilizare („Termenii”) guvernează utilizarea de către dvs. („Dvs.”, „Dvs.” sau „Utilizatorul”) a site-ului web sau a Serviciilor. Ar trebui să citiți cu atenție acești Termeni în întregime înainte de a utiliza Serviciile. Vă rugăm să rețineți că acești Termeni constituie un acord obligatoriu din punct de vedere juridic între dvs. și operatorul site-ului web și, dacă nu sunteți de acord cu vreo prevedere a acestor Termeni, trebuie să încetați imediat utilizarea site-ului web. Prin utilizarea site-ului, sunteți de acord cu Termenii, astfel cum sunt modificați din când în când.', $locale) }}
                </p>
                <p class="gt-block p2">
                    {{ aiTrans('Acești Termeni încorporează Politica noastră de confidențialitate și, acceptând acești Termeni, confirmați că acceptați și sunteți de acord cu politica noastră de confidențialitate (puteți consulta Politica noastră de confidențialitate făcând clic aici', $locale) }}<a
                        href="https://immediate-growth.org/privacy-policy/"><span class="s2">&nbsp;</span></a>).</p>
                <p class="p1">{{ aiTrans('2. Eligibilitate', $locale) }}</p>
                <p class="p2">
                    {{ aiTrans('2.1. Aveți dreptul să utilizați site-ul numai dacă respectați toate următoarele:', $locale) }}
                </p>
                <p class="p2">{{ aiTrans('2.1.1. Ai cel puțin 18 ani;', $locale) }}</p>
                <p class="p2">
                    {{ aiTrans('2.1.2. Aveți dreptul, autoritatea și capacitatea de a intra în acești Termeni și de a respecta toți termenii și condițiile acestor Termeni;', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('2.1.3. Nu vă este interzis să utilizați site-ul web și/sau serviciile în conformitate cu legile țării în care locuiți sau vă aflați în timp ce utilizați site-ul web.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('2.2. Nu oferim nicio declarație sau garanție, expresă sau implicită, cu privire la legalitatea site-ului și/sau a serviciilor și/sau a utilizării site-ului și/sau a serviciilor de către nicio persoană și nu vom fi răspunzători pentru orice utilizare ilegală a site-ului web. și/sau Serviciile de către Utilizator.', $locale) }}
                </p>
                <p class="p1">{{ aiTrans('3. Teritorii restricționate', $locale) }}</p>
                <p class="p2">
                    {{ aiTrans('3.1. Fără a aduce atingere generalității celor de mai sus, putem, la discreția noastră exclusivă, să restricționăm disponibilitatea site-ului web și/sau a serviciilor (sau a oricărei părți a acestora) la: (i) oricărui utilizator din orice teritoriu („teritoriile restricționate” ) și (ii) care credem în mod rezonabil că vă pot expune la riscuri legale, de reglementare, reputaționale sau economice.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('3.2. Putem impune cerințe sau condiții suplimentare înainte de a accepta Utilizatori care locuiesc în sau din anumite țări, la discreția noastră. În plus, se recunoaște că, dacă orice Utilizator călătorește în Teritoriile restricționate, site-ul web și/sau Serviciile pot fi indisponibile și/sau blocate acolo.', $locale) }}
                </p>
                <p class="p1">{{ aiTrans('4. Activități interzise', $locale) }}</p>
                <p class="p2">
                    {{ aiTrans('4.1. Sunteți de acord să utilizați site-ul și serviciile cu respect și sunteți de acord să nu:', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('4.1.1. Link la site-ul web și/sau utilizați site-ul web pentru a încărca, descărca, distribui, publica sau transmite (a) informații sau alte materiale într-un mod care încalcă orice drept, inclusiv drepturile de proprietate intelectuală, protecția drepturilor de confidențialitate sau orice alt . bun; (b) informații sau alte materiale a căror publicare sau utilizare este interzisă deoarece constituie o amenințare, vătămare, insultă, calomnie, defăimare, rasism sau conținut inadecvat; (c) informații sau alte materiale care includ un virus sau alt software care poate deteriora sistemele noastre informatice sau ale unor terți sau într-o manieră care poate restricționa sau împiedica pe alții să folosească site-ul web; (d) informații sau alte materiale care încalcă orice lege; sau (e) informații sau alte materiale care includ publicitate de orice fel fără permisiunea noastră prealabilă în scris;', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('4.1.2. Eliminați sau modificați orice atribuții, notificări legale sau alte denumiri de proprietate sau etichete de pe site;', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('4.1.3. Utilizați Serviciile utilizând orice altă interfață decât site-ul web;', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('4.1.4. interferează cu utilizarea de către alți utilizatori a site-ului web și/sau a serviciilor;', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('4.1.5. Utilizați roboți sau alte metode automate pentru a accesa sau utiliza site-ul și/sau Serviciile;', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('4.1.6. Încărcați sau transmiteți (sau încercați să încărcați sau să transmiteți), fără permisiunea noastră expresă, orice material care acționează ca un mecanism pasiv sau activ de colectare sau transmitere a informațiilor, inclusiv, fără limitare, bug-uri web, cookie-uri sau alte dispozitive spyware similare;', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('4.1.7. Angajați-vă în „încadrare”, „oglindire” sau simulare în alt mod a aspectului sau funcției Serviciilor;', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('4.1.8. Încălcarea oricărei legi sau reglementări aplicabile, încurajarea sau promovarea oricărei activități ilegale, inclusiv, dar fără a se limita la, încălcarea drepturilor de autor, încălcarea mărcilor comerciale, defăimarea, invazia vieții private, furtul de identitate, piratarea, spargerea sau distribuirea de software contrafăcut;', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('4.1.9. Efectuați modificări și/sau interferați în orice fel cu codul sursă al site-ului web și încărcați orice software și/sau aplicație care poate deteriora sau provoca prejudicii site-ului sau oricărei alte părți terțe;', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('4.1.10. Dezasamblați, decompilați sau efectuați ingineria inversă a oricărui software sau altă tehnologie inclusă în Site sau utilizată pentru furnizarea Serviciilor.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('4.2. Recunoașteți că, fără a aduce atingere oricăror alte drepturi pe care le putem avea, în cazul în care suntem îngrijorați că utilizarea de către dvs. a site-ului web nu este conformă cu prevederile acestor Termeni sau cu orice lege aplicabilă, putem urmări utilizarea de către dvs. a site-ului web sau Servicii. Vă împiedică să accesați site-ul web, să vă transferați modelele de comportament pe site către terți și orice altă acțiune pe care o considerăm adecvată pentru a vă proteja proprietatea și/sau drepturile și/sau drepturile terților.', $locale) }}
                </p>
                <p class="p4">{{ aiTrans('5. Drepturi de proprietate intelectuală', $locale) }}</p>
                <p class="p2">
                    {{ aiTrans('5.1. Site-ul web și conținutul său, inclusiv materiale video, text, fotografii, logo-uri, desene, muzică, sunet, figuri, mărci comerciale și orice alt conținut încorporat în site-ul web sunt protejate de drepturile noastre de proprietate intelectuală sau ale unor terți.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('5.2. În ceea ce privește Noi și Utilizator, ne păstrăm toate drepturile, titlurile și interesul asupra și asupra Site-ului și Serviciilor. Utilizarea Site-ului și/sau Serviciilor nu conferă Utilizatorului niciunul dintre drepturile de proprietate intelectuală încorporate în Site-ul și/sau Serviciile, altele decât dreptul de a utiliza Site-ul și/sau Serviciile în conformitate cu termenii. din acești Termeni.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('5.3. Utilizatorul poate utiliza Site-ul și/sau Serviciile numai pentru uz personal și necomercial.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('5.4. Nu trebuie și nici nu permiteți nici unei alte părți să modifice, să decompileze, să dezasamblați, să facă inginerie inversă, să copieze, să transfere, să creeze lucrări derivate din, să închirieze, să sublicențeze, să distribuie, să încadreze, să reproducă, să republice, să extragă, să descarce, să afișeze, să transmită. , publică, închiriază sau vinde sub orice formă sau prin orice mijloc, în întregime sau parțial, utilizarea în orice alt scop decât utilizarea site-ului web sau a serviciilor în conformitate cu Termenii sau exploatarea oricărui conținut al site-ului web fără consimțământul explicit. , autorizatie prealabila scrisa.', $locale) }}
                </p>
                <p class="p4">{{ aiTrans('6. Limitarea răspunderii', $locale) }}</p>
                <p class="p2">
                    {{ aiTrans('6.1. Utilizarea de către dvs. a site-ului web și/sau a serviciilor va fi pe riscul dvs. exclusiv. În măsura maximă permisă de lege, declinăm toate garanțiile, exprese sau implicite, în legătură cu site-ul web și serviciile și utilizarea acestora de către dvs., inclusiv garanțiile implicite de vandabilitate, titlu, potrivire pentru un anumit scop sau neîncălcare, utilitate, autoritate , acuratețea, completitudinea și actualitatea. În consecință, Serviciile, inclusiv tot conținutul și funcționalitățile disponibile pe, accesate prin sau livrate de pe site, sunt furnizate „ca atare”, „așa cum sunt disponibile” și „cu toate defectele”.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('6.2. Fără a aduce atingere generalității celor de mai sus, nu ne asumăm nicio responsabilitate pentru (a) erori, greșeli sau inexactități ale oricărui conținut inclus pe site; (b) orice întrerupere sau încetare a transmiterii către sau dinspre Website sau prin Servicii; (c) orice erori, viruși, cai troieni sau altele asemenea care pot fi transmise către sau prin intermediul site-ului sau serviciilor de către orice terță parte.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('6.3. Sunteți de acord să ne faceți inofensivi pentru orice pierdere cauzată, direct sau indirect, dvs. și/sau oricărei alte terțe părți, în ceea ce privește site-ul web și/sau serviciile, și veți fi singurul responsabil pentru oricare dintre deciziile dvs. luate pe baza conținutul site-ului web și/sau al serviciilor.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('6.4. În niciun caz nu vom fi răspunzători față de dvs. sau față de orice terță parte pentru orice daune speciale, directe, indirecte, incidentale, speciale, punitive sau consecutive de orice fel, inclusiv pierderea de profituri sau de date rezultate din utilizarea de către dvs. a site-ului web și/sau a Servicii sau alte materiale de pe, accesate prin sau descărcate de pe site sau ca parte a Serviciilor, indiferent dacă se bazează pe garanție, contract, delict sau orice altă teorie juridică și dacă am fost sau nu informați cu privire la posibilitatea acestor daune și în cazurile în care autoritatea judiciară ne consideră responsabili, răspunderea dumneavoastră nu va depăși 100 USD. Limitarea de răspundere de mai sus se va aplica în măsura maximă permisă de lege în jurisdicția aplicabilă.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('6.5. Nu suntem responsabili pentru problemele sau disfuncționalitățile tehnice ale liniilor telefonice sau de rețea, sistemelor online informatice, serverelor sau furnizorilor, hardware-ului, software-ului, defecțiunilor cauzate de probleme tehnice sau congestionării traficului pe Internet (sau inaccesibilității internetului) sau incompatibilității între Site-ul sau Serviciile și browserul dvs. și/sau alte echipamente. Fără a aduce atingere generalității celor de mai sus, nu ne asumăm nicio responsabilitate sau risc pentru utilizarea de către dvs. a Internetului.', $locale) }}
                </p>
                <p class="p4">{{ aiTrans('7. Conținut sau servicii ale terților', $locale) }}</p>
                <p class="p2">
                    {{ aiTrans('7.1. În timpul utilizării Serviciilor, puteți vizualiza conținut sau servicii furnizate de terți, inclusiv reclame și recenzii pe platformele terților.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('7.2. Nu controlăm, susținem sau adoptăm astfel de conținut sau servicii și este posibil să nu fie întotdeauna exacte sau actuale.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('7.3. În consecință, vă recomandăm să verificați în mod independent toate informațiile înainte de a vă baza pe acestea, iar orice decizie sau acțiune luată pe baza acestor informații sunt responsabilitatea dumneavoastră exclusivă.', $locale) }}
                </p>
                <p class="p4">{{ aiTrans('8. Link-uri', $locale) }}</p>
                <p class="p2">
                    {{ aiTrans('8.1. Site-ul web poate conține link-uri, conținut, reclame, promoții, logo-uri și alte materiale către alte site-uri web sau software care sunt controlate sau oferite de terți („Linkurile”). Vă sfătuim să vă asigurați că înțelegeți riscurile implicate de utilizarea unor astfel de site-uri web, software sau materiale înainte de a prelua, utiliza, vă bazați pe sau cumpărați ceva prin, sau vă bazați pe astfel de site-uri web sau software. Asemenea link-uri sunt furnizate numai pentru comoditatea dumneavoastră și sunteți de acord că în niciun caz nu ne veți face răspunzători pentru orice pierdere sau daune cauzate de utilizarea sau încrederea în orice conținut, bunuri sau servicii disponibile pe alte site-uri web sau software.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('8.2. Includerea Link-urilor pe site nu constituie o aprobare, autorizare, sponsorizare, afiliere sau orice altă legătură între Noi și aceste site-uri web, software sau operatorii acestora.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('8.3. Nu am examinat niciuna sau toate aceste link-uri și nu suntem responsabili pentru conținutul site-urilor web sau software-ului la care se face referire în acestea. Vă avertizăm să vă asigurați că înțelegeți riscurile implicate de utilizarea unor astfel de site-uri web sau software înainte de a prelua, utiliza, vă bazați sau cumpărați orice prin aceste site-uri web sau software. În nicio circumstanță nu ne veți face răspunzători pentru orice pierdere sau daune cauzate de utilizarea sau încrederea în orice conținut, bunuri sau servicii disponibile pe alte site-uri web.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('8.4. Este responsabilitatea dumneavoastră să revizuiți termenii și politicile unui astfel de site web terță parte și vă recomandăm insistent să le examinați cu atenție înainte de a interacționa cu astfel de terți.', $locale) }}
                </p>
                <p class="p4">{{ aiTrans('9. Diverse', $locale) }}</p>
                <p class="p2">
                    {{ aiTrans('9.1. Putem, la discreția noastră, să modificăm, să modificăm sau să întrerupem din când în când oricare dintre Servicii și/sau să introducem noi Servicii. Nu vom fi răspunzători pentru nicio pierdere suferită de dvs. ca urmare a unor astfel de modificări și nu veți avea nicio pretenție împotriva noastră în acest sens.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('9.2. Putem modifica acești Termeni din când în când. Când vom face acest lucru, vă vom anunța prin publicarea celei mai recente versiuni și a datei revizuite în partea de sus a acestei pagini și orice modificări vor intra în vigoare imediat după o astfel de postare. Continuând să utilizați site-ul după intrarea în vigoare a modificărilor, se va considera că ați acceptat Termenii revizuiți.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('9.3. Utilizatorul este de acord că transmiterea de informații către sau de pe site nu creează nicio relație care se abate de la cele specificate în acești Termeni.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('9.4. Acești Termeni și Politica de confidențialitate, astfel cum au fost modificate din când în când, constituie singurele acorduri valabile între Noi și Utilizator și nicio declarație, promisiune, consimțământ sau angajament, fie scris sau oral, nu este inclusă în Termenii de confidențialitate. Politica va fi obligatorie pentru părți.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('9.5. Nicio eșec sau întârziere din partea noastră în exercitarea oricărui drept, putere sau remediu în temeiul prezentului nu va funcționa ca o renunțare la acesta și nici exercitarea unică sau parțială a unui astfel de drept, putere sau remediu nu va împiedica exercitarea ulterioară a acestuia sau exercitarea oricărui alt drept, putere sau resursă.', $locale) }}
                </p>
                <p class="p2">
                    {{ aiTrans('9.6. Dacă vreo prevedere a acestor Termeni este considerată de către o instanță cu jurisdicție competentă ca fiind inaplicabilă în conformitate cu legea aplicabilă, atunci o astfel de prevedere va fi separată de acești Termeni, iar restul acestor Termeni va fi interpretat ca și cum o astfel de prevedere ar fi astfel desprinsă și aplicabilă. în conformitate cu termenii acestuia; cu condiția, totuși, ca, în acest caz, acești Termeni să fie interpretați pentru a da efect, în cea mai mare măsură consecventă și permisă de legea aplicabilă.', $locale) }}
                </p>
            </div>

        </div>
    </section>
@endsection
