@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title / Termini Legalmente Vincolanti" }}</title>
    <meta name="description" content="{{ "Consulta le regole per l'utilizzo di $website_title: queste policy spiegano i tuoi diritti e doveri per un uso responsabile." }}" />
@endpush

@section('content')
    <div class="container page-inner pt-5">
        <h1>Condizioni d'uso</h1>
        <main>
            <p><span
                    style="font-weight: 400;">{{ aiTrans('Il Fornitore (la “Società“, “noi“, “nostro” o “ci”) fornisce tramite il proprio software e sito web designato (il “Sito“) determinati servizi di marketing, pubblicità, promozione e servizi correlati (il “Servizio“; gli utenti del Servizio saranno denominati “Utenti“, “tu“ o “tuo“). Questi Termini di Utilizzo (i “Termini“) disciplinano l\'accesso e l\'utilizzo del Sito e dei Servizi da parte degli Utenti. Gli Utenti devono accettare questi Termini prima di utilizzare il Sito.', $locale) }}</span>
            </p>

            <p>
                
                <span
                    style="font-weight: 400;">{{ aiTrans('Ti preghiamo di leggere attentamente questi Termini. Questi Termini disciplinano il tuo accesso e utilizzo del Sito e dei Servizi. Accedendo, registrandoti per utilizzare, scaricando, condividendo o utilizzando in altro modo il Sito o utilizzando qualsiasi script software fornito da noi per rendere il Sito disponibile o utilizzabile, esprimi il tuo consenso sia a questi Termini che alla nostra Politica sulla Privacy, che possono essere modificati o cambiati di volta in volta a nostra esclusiva discrezione. Il tuo uso continuato del Sito sarà considerato come accettazione di tali termini modificati o aggiornati.', $locale) }}</span>

                    
                    <span
                    style="font-weight: 400;">{{ aiTrans('Se non accetti nessuno di questi Termini, ti preghiamo di non fare clic su “ACCETTA” e di non utilizzare il Sito.', $locale) }}</span>

                    
                    
            </p>
            <p><strong>{{ aiTrans('Sito web', $locale) }}</strong> {{ aiTrans('si riferisce a', $locale) }} {{ $website_title }},
                {{ aiTrans('accessibile da', $locale) }} <a href="{{ route('home', $country) }}">{{ $website_title }}</a></p>

            <div id="toc_container" class="no_bullets">
                <ul class="toc_list">
                    <ul>
                        <li><a href="#1_Use_of_Website_and_Services"><span class="toc_number toc_depth_2">0.1</span>
                                {{ aiTrans('1. Uso del Sito e dei Servizi', $locale) }}</a></li>
                    </ul>
                    <li><a href="#2_Restrictions"><span class="toc_number toc_depth_1">1</span>
                            {{ aiTrans('2. Restrizioni', $locale) }}</a></li>
                    <li><a href="#3_Promotional_Materials_and_Newsletters"><span class="toc_number toc_depth_1">2</span>
                            {{ aiTrans('3. Materiali Promozionali e Newsletter', $locale) }}</a></li>
                    <li><a href="#4_Intellectual_Property"><span class="toc_number toc_depth_1">3</span>
                            {{ aiTrans('4. Proprietà Intellettuale', $locale) }}</a></li>
                    <li><a href="#5_Privacy"><span class="toc_number toc_depth_1">4</span>
                            {{ aiTrans('5. Privacy', $locale) }}</a></li>
                    <li><a href="#6_Links"><span class="toc_number toc_depth_1">5</span>
                            {{ aiTrans('6. Link', $locale) }}</a></li>
                    <li><a href="#7_Prohibited_Uses"><span class="toc_number toc_depth_1">6</span>
                            {{ aiTrans('7. Utilizzi vietati', $locale) }}</a></li>
                    <li><a href="#8_Support"><span class="toc_number toc_depth_1">7</span>
                            {{ aiTrans('8. Supporto', $locale) }}</a></li>
                    <li><a href="#9_Disclaimers"><span class="toc_number toc_depth_1">8</span>
                            {{ aiTrans('9. Esclusioni di responsabilità', $locale) }}</a></li>
                    <li><a href="#10_Limitation_of_Liability"><span class="toc_number toc_depth_1">9</span>
                            {{ aiTrans('10. Limitazione di responsabilità', $locale) }}</a></li>
                    <li><a href="#11_Indemnification"><span class="toc_number toc_depth_1">10</span>
                            {{ aiTrans('11. Indennizzo', $locale) }}</a></li>
                    <li><a href="#12_Miscellaneous"><span class="toc_number toc_depth_1">11</span>
                            {{ aiTrans('12. Varie', $locale) }}</a></li>
                </ul>
            </div>
            
            
            <h5><span id="1_Use_of_Website_and_Services"><b>{{ aiTrans('1. Uso del Sito e dei Servizi') }}</b></span></h5>
            
            <p><span
                    style="font-weight: 400;">{{ aiTrans('Fatti salvi i termini e le condizioni stabiliti nel presente documento, puoi accedere e utilizzare il Sito per scopi di utilizzo dei Servizi su base non esclusiva. Riconosci che la Società può, a sua esclusiva discrezione e in qualsiasi momento, modificare, aggiornare o altrimenti cambiare il Sito o i Servizi, incluso l\'interrompere la fornitura di qualsiasi parte o dell\'intero Sito e/o Servizi o modificare o eliminare qualsiasi contenuto disponibile tramite il Sito o i Servizi, senza preavviso.') }}</span>
            </p>

            
            <p><span
                    style="font-weight: 400;">{{ aiTrans('L\'uso del Sito e dei Servizi è nullo dove vietato. Utilizzando il Sito e i Servizi, dichiari e garantisci che: (a) qualsiasi informazione che invii (se applicabile) è veritiera e accurata; (b) manterrai l\'accuratezza di tali informazioni; (c) hai almeno l\'età legale nel tuo paese; e (d) il tuo utilizzo del Sito o dei Servizi non viola né promuove la violazione di alcuna legge o regolamento applicabile o di qualsiasi obbligo legale o contrattuale che potresti avere nei confronti di un terzo e hai e rispetterai sempre tutte le leggi, le norme e i regolamenti applicabili in relazione all\'uso dei Servizi e del Sito, qualsiasi servizio organizzato tramite i Servizi e il Sito, inclusi, senza limitazioni, i servizi collegati in qualsiasi modo ai Prodotti o ai Terzi, come definiti nel presente documento.') }}</span>
            </p>

            
            <p><span
                    style="font-weight: 400;">{{ aiTrans('Le sottosezioni (a)-(d) saranno denominate, congiuntamente, come', $locale) }}</span><b>{{ aiTrans('“Dichiarazioni e Garanzie degli Utenti“', $locale) }}</b><span
                    style="font-weight: 400;">.</span></p>

                    
                    
            <p><span
                    style="font-weight: 400;">{{ aiTrans('Utilizzando i Servizi o il Sito, comprendi e accetti che la Società può, a sua esclusiva discrezione, ma non è tenuta a, verificare che qualsiasi o tutte le dichiarazioni e garanzie degli Utenti siano rispettate da qualsiasi Utente e accetti ulteriormente che la Società non è responsabile per garantire che le dichiarazioni e garanzie degli Utenti siano rispettate o per qualsiasi inadempienza nella sospensione, cessazione o prevenzione dell\'uso dei Servizi o del Sito da parte di Utenti che non soddisfano le dichiarazioni e garanzie degli Utenti. Comprendi che sei l\'unico responsabile per effettuare le tue valutazioni, decisioni e valutazioni su se e come impegnarti con eventuali Terzi o interagire in altro modo con eventuali Terzi. Se diventi a conoscenza di qualsiasi violazione delle dichiarazioni e garanzie degli Utenti, sei incoraggiato a segnalarlo alla Società.') }}</span>
            </p>

            
            
            <p><span
                    style="font-weight: 400;">{{ aiTrans('La Società si riserva il diritto di non fornirti alcun Servizio con o senza preavviso a sua esclusiva discrezione, sia che venga a conoscenza di qualsiasi violazione degli Impegni e delle Garanzie degli Utenti (sia tramite segnalazioni fornite da altri Utenti o con qualsiasi altro mezzo) da parte tua o di qualsiasi altro Utente, sia per qualsiasi altro motivo. Senza pregiudicare quanto sopra, la Società rinuncia espressamente, e tu rilasci espressamente la Società da, qualsiasi e tutta la responsabilità per qualsiasi controversia, rivendicazione, causa, infortunio, perdita, danno e/o responsabilità derivanti da e/o in qualsiasi modo correlati a: (i) qualsiasi imprecisione, intempestività o incompletezza delle dichiarazioni di un Utente o di un Terzo; e (ii) dichiarazioni errate e/o rappresentazioni false fatte, sia in relazione a o da parte di qualsiasi Terzo o altri Utenti, Prodotti o altro. Utilizzando il Sito e i Servizi, comprendi e accetti che i Servizi offrono semplicemente una piattaforma designata ad assistere gli Utenti a raggiungere, acquistare e/o utilizzare vari prodotti e servizi forniti da venditori terzi e/o fornitori di servizi, attraverso le pubblicità o le promozioni gestite da noi (rispettivamente, i “Prodotti” e i “Terzi”, rispettivamente.)') }}</span>
            </p>

            
            
            <p><span
                    style="font-weight: 400;">{{ aiTrans('Comprendi e accetti che la Società: (a) non impiega, raccomanda o approva alcun Terzo o Prodotto, come pertinente, o alcuna parte correlata di essi, e non ha alcun controllo sugli atti o sulle omissioni di alcun Terzo, sulla loro attività, sui loro prodotti o servizi; (b) non fa dichiarazioni o garanzie sui Terzi e sui Prodotti, inclusa la loro qualità, prezzi, compatibilità, disponibilità o qualsiasi altra caratteristica, o sulle tue interazioni o transazioni con alcun Terzo; (c) non fa dichiarazioni o garanzie sui diritti di proprietà o su altri diritti o caratteristiche o aspetti normativi relativi ai Prodotti, inclusa qualsiasi autorizzazione, permesso o licenza necessaria per il caricamento, la condivisione o altrimenti rendere disponibili, e per l uso, la vendita e l acquisto di tali Prodotti; e (d) non è responsabile per le prestazioni o il comportamento di alcun Utente o di altri terzi in qualsiasi modo utilizzando o avendo utilizzato i Servizi e/o sul Sito o al di fuori di esso. La Società non è obbligata a filtrare o altrimenti verificare qualsiasi informazione riguardante Terzi e/o Utenti, i Prodotti o qualsiasi altra caratteristica relativa al Sito o ai Servizi e pertanto, dovresti esercitare cautela ed effettuare le tue valutazioni e controlli prima di interagire con chiunque tramite i Servizi o il Sito o di interagire in altro modo con chiunque.') }}</span>
            </p>

            
            
            <p><span
                    style="font-weight: 400;">{{ aiTrans('La Società rinuncia espressamente, e tu rilasci espressamente la Società da, qualsiasi e tutta la responsabilità per qualsiasi controversia, rivendicazione, causa, infortunio, perdita, danno e/o responsabilità derivanti da e/o in qualsiasi modo correlati ai Terzi, Prodotti, Servizi e al Sito o alle tue interazioni o transazioni con qualsiasi Terzo, inclusi, a titolo esemplificativo, qualsiasi atto e/o omissione di Terzi in qualsiasi modo utilizzando o collegato ai Servizi o al Sito in qualsiasi modo. Utilizzando i Servizi o il Sito, riconosci di essere l unico responsabile di tale utilizzo e delle connessioni, interazioni, acquisti o qualsiasi altra azione che compi e che tutto l uso dei Servizi o del Sito è a tuo esclusivo rischio. Per evitare qualsiasi dubbio, la Società non sta vendendo, licenziando o altrimenti rendendo disponibili a te alcun Prodotto o servizio (diverso dai Servizi) e non avrà alcuna responsabilità per alcun Prodotto o servizio acquistato da te da qualsiasi Terzo, inclusi, senza limitazioni, rispetto a qualsiasi supporto e manutenzione, inadempienze, errori, guasti, danni o costi di qualsiasi tipo.') }}</span>
            </p>

            
            
            <h4><span id="2_Restrictions"><span
                        style="font-weight: 400;">{{ aiTrans('2. Restrizioni', $locale) }}</span></span></h4>
                        
                        
            <p><span
                    style="font-weight: 400;">{{ aiTrans('Senza pregiudicare le disposizioni della Sezione 1, non devi, né consentire a terzi di: (a) reverse engineerare o tentare di trovare il codice sorgente del Sito o dei Servizi; (b) utilizzare il Sito o i Servizi in violazione di qualsiasi legge o regolamento applicabile, incluso, ma non limitato a, pubblicare, condividere o trasferire in altro modo materiale illegale o offensivo; (c) copiare, modificare o creare opere derivate del Sito, dei Servizi o del contenuto di qualsiasi Sito o Servizio; (d) tentare di disabilitare o eludere qualsiasi meccanismo di sicurezza o di controllo degli accessi del Sito o dei Servizi; (e) progettare o assistere nella progettazione di cheat, exploit, software di automazione, bot, hack, modalità o qualsiasi altro software di terzi non autorizzato per modificare o interferire con il Sito o i Servizi; (f) utilizzare il Sito o i Servizi o interagire con altri Utenti per qualsiasi scopo che violi qualsiasi legge o regolamento applicabile; (g) tentare di ottenere accesso non autorizzato al Sito o ai Servizi, ad altri Account Utente, come definito di seguito, o ad altri dispositivi, sistemi informatici, sistemi telefonici o reti connesse al Sito o ai Servizi; e (h) raccogliere o in altro modo raccogliere informazioni sugli Utenti senza il loro consenso.') }}</span>
            </p>

            
            
            <p><span
                    style="font-weight: 400;">{{ aiTrans('Se pubblichi, condividi o trasferisci in altro modo tramite il Sito e/o utilizzando i Servizi qualsiasi contenuto, dichiari e garantisci che tale contenuto fornisce un quadro accurato e completo di qualsiasi prodotto o servizio ivi descritto, è conforme a questi Termini e non: (a) viola i diritti di proprietà intellettuale, morali o di pubblicità di terzi; (b) contiene contenuti diffamatori, calunniosi, osceni, sessualmente suggestivi o altrimenti offensivi (inclusi materiali che promuovono o glorificano l odio, la violenza o la bigotteria); (c) contiene worm, virus o altro software dannoso; (d) viola qualsiasi legge o regolamento applicabile, comprese le leggi o i regolamenti riguardanti la pubblicità o il marketing; e (e) compie qualsiasi azione che imponga un carico irragionevole o sproporzionatamente grande sulla nostra infrastruttura.') }}</span>
            </p>

            <p><span
                    style="font-weight: 400;">{{ aiTrans('Pubblicando, caricando, pubblicando, condividendo o trasferendo in altro modo qualsiasi contenuto utilizzando il Sito o i Servizi, concedi irrevocabilmente alla Società e a qualsiasi delle sue affiliate e/o licenziatarie una licenza mondiale, non esclusiva, perpetua e senza royalty per pubblicare, condividere, visualizzare e trasferire in altro modo tale contenuto in qualsiasi forma ragionevole secondo la sola discrezione della Società. La Società si riserva il diritto di rimuovere, sospendere l\'accesso a o cancellare permanentemente qualsiasi contenuto in base alla propria esclusiva discrezione senza preavviso, inclusi, a titolo esemplificativo, contenuti che violano le garanzie sopra indicate o gli interessi commerciali della Società, e non avrai alcun diritto o rivendicazione in merito a tali decisioni e azioni.') }}</span>
            </p>

            
            
            <p><span
                    style="font-weight: 400;">{{ aiTrans('La Società non è, e non sarà, responsabile per alcun contenuto fornito, pubblicato, caricato, condiviso o reso disponibile in altro modo dagli Utenti, né per i prodotti o i servizi correlati a tale contenuto fornito, pubblicato, caricato, condiviso o reso disponibile in altro modo dagli Utenti. Ogni Utente che utilizza il Sito o i Servizi dichiara di assumere la piena responsabilità in merito, e la Società non avrà alcuna responsabilità riguardo a quanto sopra.') }}</span>
            </p>

            
            
            <h4><span id="3_Promotional_Materials_and_Newsletters"><span
                        style="font-weight: 400;">{{ aiTrans('3. Materiali Promozionali e Newsletter', $locale) }}</span></span>
            </h4>
            
            <p><span
                    style="font-weight: 400;">{{ aiTrans('In aggiunta alle disposizioni della Sezione 3 sopra, l\'Utente fornisce il proprio consenso esplicito alla Società per fornire all\'Utente materiali promozionali e newsletter (i “Materiali Promozionali e Newsletter”) con qualsiasi mezzo disponibile, inclusi email, messaggi di testo e SMS, fax, posta, servizi di chiamata automatica o qualsiasi altro mezzo, tutto a discrezione esclusiva della Società come stabilito di volta in volta, e per ricevere tali Materiali Promozionali e Newsletter.') }}</span>
            </p>

            
            
            <p><span
                    style="font-weight: 400;">{{ aiTrans('L\'Utente riconosce inoltre che i Materiali Promozionali e le Newsletter possono includere pubblicità di terzi, e acconsente espressamente alla ricezione di tali pubblicità come parte dei Materiali Promozionali e delle Newsletter. L\'Utente può contattare la Società in qualsiasi momento inviando una richiesta via email per notificare alla Società il suo rifiuto di ricevere ulteriormente i Materiali Promozionali e le Newsletter.') }}</span>
            </p>

            
            
            <h4><span id="4_Intellectual_Property"><span
                        style="font-weight: 400;">{{ aiTrans('4. Proprietà Intellettuale', $locale) }}</span></span></h4>
                        
                        
            <p><span
                    style="font-weight: 400;">{{ aiTrans('La Società è proprietaria di tutti i diritti, titoli e interessi a livello mondiale in: (a) il Sito e i Servizi, miglioramenti, derivati, correzioni di bug o miglioramenti del Sito e dei Servizi; e (b) nomi commerciali, marchi e loghi della Società, e rimarranno sempre esclusivamente con la Società. Tutti i riferimenti in questi Termini o in qualsiasi altra comunicazione alla vendita, rivendita o acquisto di quanto sopra significheranno solo il diritto di utilizzare il Sito e i Servizi ai sensi di questi Termini. Gli Utenti si assumono la piena responsabilità per qualsiasi e tutto il contenuto, comprese eventuali diritti di proprietà intellettuale, forniti, condivisi o resi disponibili in altro modo dagli Utenti che utilizzano il Sito e/o i Servizi, e la Società non fa alcuna dichiarazione riguardo a tale contenuto. La Società non sarà responsabile per perdite o danni derivanti da tale contenuto, e gli Utenti accettano di indennizzare e tenere indenne la Società per eventuali danni o perdite derivanti da quanto sopra.') }}</span>
            </p>

            
            
            
            <h4><span id="5_Privacy"><span style="font-weight: 400;">{{ aiTrans('5. Privacy', $locale) }}</span></span>
            </h4>
            
            
            <p><span style="font-weight: 400;">{{ aiTrans('Ti impegni a non salvare, raccogliere o mantenere in altro modo in tuo possesso e utilizzare qualsiasi contenuto fornito dai Servizi e dal Sito senza il previo consenso scritto della Società. Riconosci inoltre che la Società si riserva il diritto, a propria esclusiva discrezione, di salvare, raccogliere o mantenere in altro modo in proprio possesso e utilizzare qualsiasi contenuto e informazioni pubbliche, comprese le informazioni che potrebbero identificarti personalmente o qualsiasi altro Utente o Terzo o descrivere i tuoi interessi personali. La Società si riserva il diritto di effettuare qualsiasi uso consentito ai sensi di qualsiasi legge applicabile di tali contenuti e informazioni pubbliche come indicato nella Politica sulla Privacy della Società. Senza pregiudicare le disposizioni della Sezione 1 sopra, la Società non esamina, testa, conferma, approva o verifica in altro modo tali contenuti o informazioni pubbliche. Ogni Utente che pubblica, carica, condivide o rende disponibile tali contenuti o informazioni pubbliche sarà l unico responsabile per i contenuti o le informazioni pubbliche, comprese tutte le informazioni di terzi e i consensi richiesti. La Società non sarà responsabile per alcuna perdita o danno derivante dalla non conformità a quanto sopra, e accetti di indennizzare e tenere indenne la Società per eventuali danni o perdite derivanti da quanto sopra. NONOSTANTE QUANTO SOPRA, COMPRENDI E RICONOSCI CHE LA SOCIETÀ NON È UN SERVIZIO DI ARCHIVIAZIONE DEI CONTENUTI. LA SOCIETÀ NON AVRA  NESSUNA RESPONSABILITÀ PER QUALSIASI CONTENUTO PERDUTO O CANCELLATO O INFORMAZIONE PUBBLICA. DOVRESTI ESSERE CONSAPEVOLE CHE QUALSIASI Contenuto PUBBLICATO, CARICATO, CONDIVISO O RESO ALTRI DISPONIBILE POTREBBE ESSERE LETTO, RACCOLTO E UTILIZZATO DA ALTRI UTENTI E POTREBBE ESSERE UTILIZZATO PER INVIARE CONTENUTI NON RICHIESTI.') }}</span></p>

                    
                    
            <h4><span id="6_Links"><span style="font-weight: 400;">{{ aiTrans('6. Link') }}</span></span></h4>
            
            
            <p><span style="font-weight: 400;">{{ aiTrans('Il Sito o i Servizi possono contenere link o altri contenuti relativi a siti web, inserzionisti, editori o Prodotti offerti da terzi. La Società non ha alcun controllo e non fa alcuna dichiarazione in merito a quanto sopra o a qualsiasi informazione fornita o trasmessa tramite gli stessi, o altrimenti fornita da tali terzi. COMPRENDI E ACCETTI CHE L\'UTILIZZO DI TALE LINK O ALTRO CONTENUTO È A TUO RISCHIO, CHE TALE LINK O ALTRO CONTENUTO SONO REGOLATI DAI TERMINI DI UTILIZZO E DALLA POLITICA SULLA PRIVACY DI TALI TERZI, E CHE LA SOCIETÀ NON È RESPONSABILE PER LE PRATICHE SULLA PRIVACY O LE PRATICHE COMMERCIALI O ALTRE POLITICHE DI TALI TERZI. DOVRESTI RIVEDERE ATTENTAMENTE I TERMINI E LE POLITICHE APPLICABILI CHE SI APPLICANO A QUALSIASI TERZO. LA SOCIETÀ NON È RESPONSABILE O LIABILE IN ALCUN MODO PER TALE TERZO, O PER QUALSIASI PERDITA O DANNI DI QUALSIASI TIPO SUBITI A SEGUITO DI CIÒ, E LA SOCIETÀ DICHIARA ESPRESSAMENTE, E TU LIBERI ESPRESSAMENTE LA SOCIETÀ DA, QUALSIASI E TUTTA LA RESPONSABILITÀ IN QUALSIASI MODO PER QUALSIASI CONTROVERSIA, RIVENDICAZIONE, AZIONE LEGALE, INGIURIA, PERDITA, DANNO E/O DANNI, DERIVANTI E/O IN QUALSIASI MODO RELATIVI A TALE TERZO, INCLUSO, A TITOLO ESEMPLIFICATIVO, RELATIVO A DISPONIBILITÀ, TERMINI DI UTILIZZO, PRIVACY, INFORMAZIONI, CONTENUTI, MATERIALI, PUBBLICITÀ, COSTI, PRODOTTI E/O SERVIZI.') }}</span></p>

                    
                    
            <h4><span id="7_Prohibited_Uses"><span
                        style="font-weight: 400;">{{ aiTrans('7. Utilizzi vietati') }}</span></span></h4>
                        
                        
            <p><span style="font-weight: 400;">{{ aiTrans('Il Sito e i Servizi non possono essere utilizzati in connessione con alcun impegno commerciale (salvo quanto diversamente autorizzato dalla Società nel connettere gli Utenti a Terzi) senza il consenso scritto esplicito della Società. Il Sito e i Servizi non possono essere utilizzati da alcuna persona o organizzazione per reclutare per un altro sito web, sollecitare, pubblicizzare o contattare in qualsiasi forma gli Utenti per impiego, contratti o qualsiasi altro scopo per un\'attività non affiliata alla Società senza il permesso scritto esplicito della Società. Accetti di non utilizzare i Servizi e il Sito al fine di contattare, pubblicizzare, sollecitare o vendere a qualsiasi altro Utente senza il loro consenso esplicito, salvo diversamente autorizzato da questi Termini.') }}</span></p>

                    
                    
            <h4><span id="8_Support"><span style="font-weight: 400;">{{ aiTrans('8. Supporto') }}</span></span></h4>
            
            
            <p><span style="font-weight: 400;">{{ aiTrans('Gli utenti possono contattare la Società per ricevere supporto per il Sito e i Servizi inviando ') }}un'email</span></p>

                    
                    
            <h4><span id="9_Disclaimers"><span style="font-weight: 400;">{{ aiTrans('9. Esclusioni di responsabilità') }}</span></span></h4>
            
            
            <p><span style="font-weight: 400;">{{ aiTrans('La Società compie sforzi ragionevoli per garantire che la sua tecnologia mantenga il Sito e i Servizi sicuri e protetti. Tuttavia, nessuna tecnologia è 100% sicura. Pertanto, mentre ci sforziamo di utilizzare mezzi commercialmente accettabili per proteggere le tue informazioni personali, non possiamo garantire la loro assoluta sicurezza. Salvo quanto espressamente indicato nel presente documento, l\ utilizzo del Sito e dei Servizi è a tua esclusiva discrezione e rischio. Il Sito e i Servizi sono forniti su base "COSÌ COME SONO" e "COME DISPONIBILI" senza garanzie di alcun tipo. La Società dichiara espressamente di rinunciare a tutte le garanzie implicite o statutarie di qualsiasi tipo relative al Sito e ai Servizi, comprese, senza limitazione, le garanzie di titolo, commerciabilità, idoneità per un particolare scopo, non violazione di diritti di proprietà, corso di trattativa o corso di prestazione. La Società non fornisce alcun consiglio riguardo al rischio o all idoneità di qualsiasi scambio, transazione o impegno. La Società non si assume alcuna responsabilità per qualsiasi transazione o impegno effettuato da te e riconosci che sei l unico responsabile per la valutazione delle tue transazioni e degli impegni. Non dovrai ritenere la Società, i suoi funzionari, dipendenti o affiliati responsabili per le scelte di transazione o impegno fatte da te. Nessun consiglio o informazione, sia orale che scritta, ottenuti da te dalla Società o dai suoi funzionari, dipendenti o affiliati, creerà alcuna garanzia non espressamente dichiarata in questi Termini. Se scegli di fare affidamento su tali informazioni, lo fai esclusivamente a tuo rischio. Alcuni stati o giurisdizioni non consentono l esclusione di determinate garanzie. Di conseguenza, alcune delle esclusioni sopra potrebbero non applicarsi a te.') }}</span></p>

                    
                    
                    
            <h4><span id="10_Limitation_of_Liability"><span
                        style="font-weight: 400;">{{ aiTrans('10. Limitazione di responsabilità') }}</span></span></h4>
                        
                        
            <p><span style="font-weight: 400;">{{ aiTrans('La Società non garantisce il valore, la qualità, la compatibilità o qualsiasi altra caratteristica dei Terzi, Prodotti o di qualsiasi altra informazione fornita, consumata o altrimenti resa disponibile (di seguito in questa Sezione: le "Caratteristiche"). Qualsiasi Caratteristica è sotto la responsabilità esclusiva del Terzo applicabile o dell\'Utente che la utilizza, a seconda dei casi, o che utilizza i Servizi o il Sito. La Società non si impegna a monitorare tale conformità e può agire dove venga rilevata una non conformità, come deciso a sua esclusiva discrezione, come descritto in questi Termini. Comprendi e accetti che potresti essere esposto a contenuti o altre informazioni che sono inaccurate, discutibili, inappropriate per i bambini o altrimenti non adatte a te.') }}</span></p>

                    
                    
            <p><span style="font-weight: 400;">{{ aiTrans('La Società non è responsabile per eventuali problemi o malfunzionamenti tecnici di qualsiasi rete telefonica o linee, sistemi informatici online, server o fornitori, attrezzature informatiche, software, mancata ricezione di email a causa di problemi tecnici o congestione del traffico su Internet o su qualsiasi Sito o Servizio o combinazione degli stessi, inclusi eventuali infortuni o danni agli Utenti o a computer, telefoni cellulari o altri dispositivi di qualsiasi persona collegati o derivanti dalla partecipazione o dal download di materiali in relazione al Sito o ai Servizi. In nessun caso la Società sarà responsabile per il comportamento di terzi, inclusi gli Utenti, sia online che offline, e gli operatori di siti esterni.') }}</span></p>

                    
                    
            <p><span
                    style="font-weight: 400;">{{ aiTrans('In nessun caso la Società o uno qualsiasi dei suoi funzionari, direttori, dipendenti o agenti sarà responsabile nei tuoi confronti per danni indiretti, incidentali, speciali, punitivi o consequenziali, derivanti da o in connessione con l\'utilizzo del Sito o dei Servizi, sia che i danni siano prevedibili o meno e sia che la Società sia stata avvisata della possibilità di tali danni. La suddetta limitazione di responsabilità si applicherà nella massima misura consentita dalla legge nella giurisdizione applicabile.') }}</span>
            </p>

            
            
            <h4><span id="11_Indemnification"><span
                        style="font-weight: 400;">{{ aiTrans('11. Indennizzo') }}</span></span></h4>
            <p><span style="font-weight: 400;">{{ aiTrans('Difenderai, indennizzerai e terrà la Società indenne da qualsiasi causa, procedimento, affermazione, danno, costo, responsabilità o spesa (inclusi i costi legali e le spese ragionevoli degli avvocati) che la Società possa subire o sostenere in connessione con qualsiasi richiesta, domanda, azione o altro procedimento di terzi derivante da o relativo a qualsiasi violazione di questi Termini da parte tua o a qualsiasi utilizzo da parte tua del Sito o dei Servizi non conforme alla legge applicabile.') }}</span></p>

                    
                    
            <h4><span id="12_Miscellaneous"><span
                        style="font-weight: 400;">{{ aiTrans('12. Varie') }}</span></span></h4>
                        
                        
            <p><span style="font-weight: 400;">{{ aiTrans('Questi Termini saranno regolati dalle leggi dell’Inghilterra, escludendo le sue norme di scelta della legge, e senza considerare la Convenzione delle Nazioni Unite sui Contratti di Vendita Internazionale di Merci. Il tuo comportamento può essere soggetto anche ad altre leggi locali, statali e nazionali. Qualsiasi controversia derivante da questi Termini o relativa al Sito o al Servizio sarà definitivamente risolta dai tribunali competenti dell’Inghilterra. Non puoi avanzare alcuna rivendicazione di azione di classe contro la Società e, utilizzando il Sito o i Servizi, accetti di rinunciare ai tuoi diritti di avanzare tali rivendicazioni di azione di classe.') }}</span></p>

                    
            <p><span style="font-weight: 400;">{{ aiTrans('Qualsiasi causa di azione contro la Società deve essere intentata entro un (1) anno dalla data in cui è sorta tale causa di azione. Nel caso in cui qualsiasi disposizione di questi Termini sia ritenuta inapplicabile, tale disposizione sarà sostituita da una disposizione applicabile che raggiunge più da vicino l’effetto della disposizione originale, e i restanti termini di questi Termini rimarranno in vigore e piena validità. Nulla in questi Termini crea alcuna agenzia, occupazione, joint venture o relazione di partnership tra te e la Società o ti consente di agire per conto della Società. Salvo quanto espressamente indicato in questi Termini, questi Termini costituiscono l intero accordo tra la Società e te riguardante l oggetto qui trattato.') }}</span></p>

                    
            <p><span style="font-weight: 400;">{{ aiTrans('Qualsiasi avviso che potremmo essere tenuti a fornirti, sia ai sensi di legge che secondo questi Termini, può essere fornito dalla Società a qualsiasi informazione di contatto che hai fornito nelle informazioni del tuo Account o altro, direttamente o indirettamente, anche tramite email. Accetti espressamente di ricevere tali comunicazioni e avvisi in tal modo.') }}</span></p>

                    
                    
<p><span
                    style="font-weight: 400;">{{ aiTrans('Non puoi cedere alcun diritto ai sensi di questo documento senza il nostro preventivo consenso scritto. Nulla di quanto contenuto in questi Termini deve essere interpretato come una limitazione delle azioni o dei rimedi disponibili per la Società in relazione a qualsiasi attività o condotta vietata. La non applicazione di qualsiasi termine di questi Termini non costituisce consenso o rinuncia, e la Società si riserva il diritto di far rispettare tale termine a sua esclusiva discrezione. Nessuna rinuncia a qualsiasi violazione o inadempimento ai sensi di questo documento sarà considerata come una rinuncia a qualsiasi violazione o inadempimento precedente o successivo.') }}</span>
            </p>

            
            
            <p> </p>
        </main>
    </div>
@endsection
