@extends('layouts.app')
@push('meta')
    <title>{{ "$website_title | Acordo de Condições e Termos" }}</title>
    <meta name="description" content="{{ "Estude os termos e condições do $website_title para a utilização eficaz de nossos serviços, observando direitos e responsabilidades assegurados." }}" />
@endpush

@section('content')
<div class="terms-and-conditions wf-section">
        <div class="w-container">
            <h1>TERMOS E CONDIÇÕES</h1>
            <div>
                <style>
                    table {
                        width: 100%;
                    }
    
                    table,
                    th,
                    td {
                        border: 1px solid;
                        border-collapse: collapse;
                    }
    
                    th,
                    td {
                        padding: 10px;
                    }
    
                    table td {
                        vertical-align: top;
                    }
    
                    .nested-list {
                        counter-reset: item;
                    }
    
                    .nested-list li {
                        display: block;
                    }
    
                    .nested-list li:before {
                        content: counters(item, '.') '. ';
                        counter-increment: item;
                    }
    
                    .legal-section {
                        text-align: left;
                    }
    
                    .legal-section h3 {
                        margin-top: 30px;
                        font-size: 24px;
                    }
    
                    .legal-section h4 {
                        font-size: 18px;
                    }
                </style>
                <p>
                    {{aiTrans('Obrigado por visitar nosso')}} <a href="{{ route('home', $country) }}"> website</a> {{aiTrans('(o “Website”) onde você encontrou o link para estes Termos e Condições (o “Website”), e nossa')}} <a href="{{ route('privacy', $country) }}">{{aiTrans('Política de Privacidade')}}</a> {{aiTrans('(a "Política de Privacidade"). Este website é operado e controlado por')}} {{ $website_title }}{{aiTrans(' e quaisquer empresas controladoras, subsidiárias ou entidades relacionadas, todas referidas como')}} {{ $website_title }}. {{aiTrans('O Website é de nossa propriedade
                    (referido coletivamente como “nós”, “nosso” ou “nos”) e você pode nos contatar a qualquer momento via e-mail')}}
                    para: <span >info{{ '@'.$website_title }}</span>
                </p>
                <p>
                    {{ aiTrans('Ao acessar o Website ou utilizar nossos produtos e/ou serviços ("Serviços do Fornecedor" e coletivamente com os Serviços de Assinatura, referidos como "Serviços"), você concorda em cumprir estes Termos de Uso ("Termos") e nossa Política de Privacidade. Estes Termos incluem regras operacionais, políticas, informações e outros termos suplementares. Reservamo-nos o direito de alterar os Termos de tempos em tempos sem aviso prévio e a nosso critério. É sua responsabilidade revisar periodicamente esta página para atualizações dos Termos, que entrarão em vigor após a publicação. Seu uso contínuo do Website será considerado aceitação dos Termos.', $locale) }}
                </p>
                <p>
                    {{ aiTrans('Por favor, revise cuidadosamente os termos completos destes Termos e Condições. Se você discordar de qualquer parte deles, não está autorizado a usar os Serviços ou o Website de qualquer maneira. Reservamo-nos o direito de negar o acesso aos Serviços e/ou ao Website a nosso critério exclusivo.', $locale) }}
                </p>
                <h3>{{ aiTrans('SEM CONSULTORIA DE INVESTIMENTO', $locale) }}</h3>
                <p>
                    {{ aiTrans('A menos que expressamente declarado em contrário, este website não foi projetado com o objetivo de fornecer consultoria financeira ou de investimento pessoal. As informações fornecidas não levam em consideração seus objetivos de investimento específicos, sua situação financeira ou suas necessidades de investimento.', $locale) }}
                </p>
                <p>
                    {{ aiTrans('Você deve avaliar se as informações deste website são adequadas para seus objetivos de investimento, situação financeira e necessidades de investimento. Você deve fazer isso antes de tomar uma decisão de investimento com base nas informações fornecidas neste website. Você pode fazer essa avaliação por conta própria ou buscar a assistência profissional de um consultor financeiro independente.', $locale) }}
                </p>
                <p>
                    {{ aiTrans('A menos que expressamente declarado em contrário, as informações contidas neste website não constituem recomendação de investimento em quaisquer produtos ou serviços financeiros oferecidos por qualquer membro do grupo de empresas IG.', $locale) }}
                </p>
                <h3>{{ aiTrans('PRODUTOS E SERVIÇOS', $locale) }}</h3>
                <p>
                    {{ aiTrans('Nem todos os produtos e serviços mencionados neste website são necessariamente fornecidos por nós. A identificação ou o uso de quaisquer produtos, serviços, websites ou redes de terceiros não constitui uma recomendação desses produtos, serviços, websites ou redes. Este website pode permitir que você acesse websites e redes fornecidos por pessoas que não sejam nós através de um hiperlink ou outro link.', $locale) }}
                </p>
                <p>
                    {{ aiTrans('Não aceitamos qualquer responsabilidade ou obrigação de qualquer tipo em relação a quaisquer materiais em qualquer website ou rede que não esteja sob nosso controle direto. Você reconhece que seu acesso a esses outros websites ou redes através de tal link pode nos obrigar a fornecer certas informações sobre você ao proprietário desse website ou rede. Nada neste website pretende ser, nem deve ser entendido por você como sendo, consultoria de investimento ou financeira nossa ou por nós.', $locale) }}
                </p>
                <h3>{{ aiTrans('ESCOPO E MODIFICAÇÃO', $locale) }}</h3>
                <p>
                    {{ aiTrans('Você concorda com os termos descritos neste documento em relação ao uso do nosso Website. Estes Termos constituem o acordo integral entre você e nós, substituindo todos os acordos, representações, garantias e entendimentos anteriores relativos ao Website.', $locale) }}
                </p>
                <p>
                    {{ aiTrans('Por favor, note que estes Termos podem ser alterados periodicamente. Se modificarmos estes Termos, informaremos você sobre as opções disponíveis em virtude de tais mudanças. Além disso, publicaremos um aviso indicando a modificação. O uso contínuo do Website e/ou de nossos Serviços implica sua total concordância em cumprir os termos e condições atualizados em vigor naquele momento. É sua responsabilidade verificar regularmente esta página para atualizações e/ou alterações.', $locale) }}
                </p>
                <h3>{{ aiTrans('REQUISITOS', $locale) }}</h3>
                <p>
                    {{ aiTrans('O Website e nossos Serviços estão disponíveis exclusivamente para indivíduos elegíveis para celebrar contratos legalmente vinculativos de acordo com a legislação aplicável. Eles não são destinados ao uso por indivíduos menores de dezoito (18) anos. Se você tem menos de dezoito (18) anos, não tem permissão para usar e/ou acessar o Website e/ou os Serviços.', $locale) }}
                </p>
                <h3>{{ aiTrans('DESCRIÇÃO DOS SERVIÇOS', $locale) }}</h3>
                <p>
                    <i>{{ aiTrans('Serviços de Assinatura:', $locale) }}</i> {{ aiTrans('Ao se registrar no Website e receber aprovação nossa, você pode obter, ou tentar obter, Serviços de Assinatura por uma taxa ou sem taxa. Esses serviços fornecem conteúdo de e-mail, texto e outros materiais ("Conteúdo de Assinatura") relevantes para marketing online de nós e de parceiros terceiros ("Fornecedores Terceirizados"). Isso não é uma consultoria de investimento. Você entende e concorda que não somos responsáveis ou responsáveis pela precisão, completude ou adequação do Conteúdo de Assinatura.', $locale) }}
                </p>
                <p>
                    <i>{{ aiTrans('Serviços de Fornecedor e Terceiros:', $locale) }}</i> {{ aiTrans('Ao preencher formulários de registro, você pode obter, ou tentar obter, certos produtos e/ou serviços do Website. As descrições de produtos e/ou serviços no Website podem ser fornecidas por Fornecedores Terceirizados. Não garantimos a precisão ou completude de tais descrições. Você entende e concorda que não somos responsáveis ou responsáveis por sua incapacidade de obter produtos e/ou serviços do Website ou de seus parceiros afiliados, nem por quaisquer disputas com vendedores de produtos, distribuidores, provedores terceirizados com quem você possa interagir em relação ao website.', $locale) }}
                </p>
                <p>
                    <i>{{ aiTrans('Geral:', $locale) }}</i> {{ aiTrans('Para usar os Serviços, você deve fornecer dados de Registro de Serviço precisos, e reservamo-nos o direito de rejeitar dados incompletos, fraudulentos ou inaceitáveis. A menos que expressamente indicado de outra forma, quaisquer ofertas futuras que aprimorem os recursos do Website estarão sujeitas a estes Termos. Você concorda que não somos responsáveis por sua incapacidade de usar e/ou se qualificar para os Serviços e quaisquer modificações, suspensões ou descontinuações.', $locale) }}
                </p>
                <h3>{{ aiTrans('DIREITOS DE PROPRIEDADE', $locale) }}</h3>
                <p>
                    {{ aiTrans('O Website, o Conteúdo e os Serviços, incluindo organização, gráficos, design, compilação, software e outros assuntos, são protegidos por direitos autorais, marcas registradas e outros direitos de propriedade aplicáveis. A reprodução, redistribuição ou venda de qualquer parte do Website, Conteúdo e/ou Serviços é estritamente proibida. A recuperação de material por meios automatizados ou scraping para qualquer finalidade sem permissão por escrito é proibida. Você não adquire direitos de propriedade sobre qualquer conteúdo, documento, software, serviços ou materiais no Website. Nosso nome, logotipo, gráficos, ícones e nomes de serviços são marcas registradas. O uso não autorizado de qualquer marca registrada é estritamente proibido.', $locale) }}
                </p>
                <h3>{{ aiTrans('INFORMAÇÕES CONFIDENCIAIS', $locale) }}</h3>
                <p>
                    {{ aiTrans('Informações confidenciais referem-se a informações proprietárias identificadas como tais e excluem informações conhecidas publicamente, conhecimento pré-existente, informações desenvolvidas independentemente ou informações recebidas de terceiros sem restrições de divulgação. O dever de proteger informações confidenciais expira um (1) ano após o término.', $locale) }}
                </p>
                <h3>{{ aiTrans('PROIBIÇÃO DE HIPERLINKS PARA O WEBSITE, CO-BRANDING, "FRAMING" E/OU REFERÊNCIA AO WEBSITE', $locale) }}</h3>
                <p>
                    {{ aiTrans('Hiperlinks para o Website ou partes dele em outro website sem nossa autorização expressa são proibidos. "Framing" o Website ou referenciar o Uniform Resource Locator ("URL") sem nossa permissão por escrito é estritamente proibido. A cooperação para remover tal conteúdo ou atividade é obrigatória, e você é responsável por quaisquer danos associados.', $locale) }}
                </p>
                <h3>{{ aiTrans('EDIÇÃO, EXCLUSÃO E MODIFICAÇÃO', $locale) }}</h3>
                <p>
                    {{ aiTrans('Reservamo-nos o direito de editar e/ou excluir quaisquer documentos, informações ou conteúdos no Website sem aviso prévio.', $locale) }}
                </p>
                <h3>{{ aiTrans('ISENÇÃO DE RESPONSABILIDADE', $locale) }}</h3>
                <p>
                    {{ aiTrans('O WEBSITE, SERVIÇOS, CONTEÚDO E QUAISQUER PRODUTOS DE TERCEIROS SÃO FORNECIDOS "COMO ESTÃO" E "CONFORME DISPONÍVEL", COM TODAS AS GARANTIAS, EXPRESSAS E IMPLÍCITAS, EXCLUÍDAS NA MÁXIMA EXTENSÃO PERMITIDA PELA LEI APLICÁVEL. NÃO GARANTIMOS QUE O WEBSITE, SERVIÇOS, CONTEÚDO E/OU PRODUTOS DE TERCEIROS ATENDERÃO AOS SEUS REQUISITOS OU SERÃO ININTERRUPTOS, OPORTUNOS, SEGUROS OU LIVRES DE ERROS. VOCÊ CONCORDA QUE NÃO SOMOS RESPONSÁVEIS POR QUALQUER RECLAMAÇÃO RELACIONADA À INCAPACIDADE DE USAR O WEBSITE, SERVIÇOS, CONTEÚDO E/OU PRODUTOS DE TERCEIROS. O WEBSITE PODE CONTER BUGS, ERROS OU LIMITAÇÕES, E NÃO SOMOS RESPONSÁVEIS PELA DISPONIBILIDADE DA CONEXÃO DE INTERNET.', $locale) }}
                </p>
                <h3>{{ aiTrans('LIMITAÇÃO DE RESPONSABILIDADE', $locale) }}</h3>
                <p>
                    {{ aiTrans('NÃO SOMOS RESPONSÁVEIS POR DANOS DIRETOS, INDIRETOS, INCIDENTAIS, ESPECIAIS OU EXEMPLARES, INCLUINDO PERDA DE LUCROS, BOA VONTADE, USO, DADOS OU OUTRAS PERDAS INTANGÍVEIS. ESTA LIMITAÇÃO SE APLICA A TODAS AS CAUSAS DE AÇÃO, INCLUINDO QUEBRA DE CONTRATO, GARANTIA, NEGLIGÊNCIA, RESPONSABILIDADE OBJETIVA, DECLARAÇÕES FALSAS E QUAISQUER OUTROS DELITOS. VOCÊ NOS LIBERA E A NOSSOS FORNECEDORES TERCEIROS DE OBRIGAÇÕES, RESPONSABILIDADES E RECLAMAÇÕES ALÉM DA LIMITAÇÃO INDICADA. SE A LEI APLICÁVEL NÃO PERMITIR ESSA LIMITAÇÃO, NOSSA RESPONSABILIDADE MÁXIMA EM QUALQUER CIRCUNSTÂNCIA SERÁ DE QUINHENTOS DÓLARES ($500,00).', $locale) }}
                </p>
                <h3>{{ aiTrans('INDENIZAÇÃO', $locale) }}</h3>
                <p>
                    {{ aiTrans('Você concorda em indenizar e isentar-nos, nossos parceiros, subsidiárias, afiliadas e seus respectivos membros, diretores, funcionários, agentes e parceiros de quaisquer reclamações, despesas, danos, processos, custos, demandas e/ou julgamentos feitos por terceiros devido ou resultantes de seu uso do Website, Serviços ou Conteúdo; sua violação destes Termos; e/ou sua violação dos direitos de outro indivíduo e/ou entidade.', $locale) }}
                </p>
                <h3>{{ aiTrans('WEBSITES DE TERCEIROS', $locale) }}</h3>
                <p>
                    {{ aiTrans('O Website pode fornecer links para outros websites e/ou recursos da Internet pertencentes a Fornecedores Terceirizados. Não somos responsáveis pela disponibilidade de tais websites e/ou recursos de terceiros, nem pelos seus conteúdos, e não endossamos ou assumimos responsabilidade por seus termos, políticas de privacidade, conteúdo, publicidade, serviços, produtos ou materiais.', $locale) }}
                </p>
                <h3>{{ aiTrans('POLÍTICA DE PRIVACIDADE/INFORMAÇÕES DOS VISITANTES', $locale) }}</h3>
                <p>
                    {{ aiTrans('Seu uso do Website e todos os comentários, feedbacks, informações, dados de Registro e/ou materiais submetidos estão sujeitos à nossa Política de Privacidade. Reservamo-nos o direito de usar informações sobre seu uso do Website e informações pessoalmente identificáveis de acordo com nossa Política de Privacidade e as leis de proteção de dados aplicáveis.', $locale) }}
                </p>
                <h3>{{ aiTrans('ADVERTÊNCIA LEGAL', $locale) }}</h3>
                <p>
                    {{ aiTrans('Qualquer tentativa de danificar, destruir, adulterar, vandalizar ou interferir com a operação do Website é uma violação da lei penal e civil. Buscaremos recursos contra qualquer indivíduo ou entidade infratora na máxima extensão permitida por lei e equidade.', $locale) }}
                </p>
                <h3>{{ aiTrans('ESCOLHA DE LEI E FORO', $locale) }}</h3>
                <p>
                    {{ aiTrans('Estes Termos são regidos e interpretados de acordo com as leis do Reino Unido. As Partes tentarão negociar um acordo de boa fé para qualquer reclamação ou disputa decorrente ou relacionada a estes Termos e Condições de forma amigável. Se as Partes não chegarem a um acordo, a disputa será submetida exclusivamente a procedimentos de arbitragem confidenciais perante um único árbitro em Londres, sob as regras da ICC, cuja sentença será final e vinculante. Nenhuma parte deve apresentar uma reclamação ao tribunal local de seu domicílio ou qualquer outro foro.', $locale) }}
                </p>
                <h3>{{ aiTrans('ANEXO DE PROTEÇÃO DE DADOS', $locale) }}</h3>
                <p>
                    {{ aiTrans('Este Anexo de Proteção de Dados faz parte de nossos Termos e Condições. Os termos aqui utilizados têm significados especificados neste Anexo. Exceto conforme modificado abaixo, os Termos permanecem em pleno vigor e efeito.', $locale) }}
                </p>
                <ol class="nested-list">
                    <li>
                        <b>{{ aiTrans('Definições', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                <b>{{ aiTrans('Leis Aplicáveis:', $locale) }}</b> {{ aiTrans('Leis da UE ou do Estado Membro sobre Dados Pessoais sujeitos às Leis de Proteção de Dados da UE e outras leis aplicáveis para Dados Pessoais sujeitos a outras Leis de Proteção de Dados.', $locale) }}
                            </li>
                            <li>
                                <b>{{ aiTrans('Controlador:', $locale) }}</b> {{ aiTrans('Entidade que determina as finalidades e os meios de processamento de Dados Pessoais.', $locale) }}
                            </li>
                            <li>
                                <b>{{ aiTrans('Leis de Proteção de Dados:', $locale) }}</b> {{ aiTrans('Leis de Proteção de Dados da UE e leis de proteção de dados ou privacidade de qualquer outro país.', $locale) }}
                            </li>
                            <li>
                                <b>{{ aiTrans('Leis de Proteção de Dados da UE:', $locale) }}</b> {{ aiTrans('Diretiva 95/46/CE da UE, GDPR e leis relacionadas.', $locale) }}
                            </li>
                            <li>
                                <b>{{ aiTrans('GDPR:', $locale) }}</b> {{ aiTrans('Regulamento Geral de Proteção de Dados da UE 2016/679.', $locale) }}
                            </li>
                        </ol>
                    </li>
                    <li>
                        <b>{{ aiTrans('Coleta e Processamento de Dados Pessoais', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                {{ aiTrans('Nós concordamos em cumprir todas as Leis de Proteção de Dados aplicáveis no Processamento de Dados Pessoais.', $locale) }}
                                <ol class="nested-list">
                                    <li>
                                        {{ aiTrans('Declaramos e garantimos que temos as permissões e os consentimentos necessários dos titulares de dados para permitir legalmente a coleta, o processamento e o compartilhamento de Dados Pessoais via os Serviços de acordo com as Leis Aplicáveis.', $locale) }}
                                    </li>
                                    <li>
                                        {{ aiTrans('Manteremos um mecanismo para obter e retirar o consentimento, em conformidade com as Leis Aplicáveis, e uma política de privacidade disponível ao público.', $locale) }}
                                    </li>
                                    <li>
                                        {{ aiTrans('Reconhecemos que não fornecemos Serviços a crianças menores de dezoito (18) anos.', $locale) }}
                                    </li>
                                </ol>
                            </li>
                        </ol>
                    </li>
                    <li>
                        <b>{{ aiTrans('Segurança', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                {{ aiTrans('Implementaremos medidas técnicas e organizacionais adequadas para a segurança de dados de acordo com o Artigo 32(1) do GDPR.', $locale) }}
                            </li>
                        </ol>
                    </li>
                    <li>
                        <b>{{ aiTrans('Subprocessamento', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                {{ aiTrans('Você nos autoriza a nomear Subprocessadores e garantir que contratos escritos com Subprocessadores ofereçam o mesmo nível de proteção para os Dados Pessoais conforme descrito neste Anexo e atendam aos requisitos do GDPR.', $locale) }}
                            </li>
                        </ol>
                    </li>
                    <li>
                        <b>{{ aiTrans('Direitos dos Titulares de Dados', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                {{ aiTrans('Ajudaremos a responder a solicitações de direitos dos Titulares de Dados de acordo com as Leis de Proteção de Dados, considerando a natureza do Processamento.', $locale) }}
                            </li>
                        </ol>
                    </li>
                    <li>
                        <b>{{ aiTrans('Violação de Dados Pessoais', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                {{ aiTrans('Informaremos imediatamente os Titulares de Dados afetados ao tomar conhecimento de uma Violação de Dados Pessoais, auxiliando na investigação, mitigação e remediação.', $locale) }}
                            </li>
                        </ol>
                    </li>
                    <li>
                        <b>{{ aiTrans('Termos Gerais', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                {{ aiTrans('Disputas ou reclamações decorrentes destes Termos estão sujeitas à jurisdição aqui estipulada. Se qualquer disposição for inválida, o restante permanecerá válido.', $locale) }}
                            </li>
                        </ol>
                    </li>
                    <li>
                        <b>{{ aiTrans('Alterações', $locale) }}</b>
                        <ol class="nested-list">
                            <li>
                                {{ aiTrans('Alterações a estes Termos podem ser feitas de tempos em tempos a nosso exclusivo critério', $locale) }}
                            </li>
                        </ol>
                    </li>
                </ol>
                <p>
                    {{aiTrans('Ao concordar com estes Termos e Condições, você reconhece que leu, entendeu
                    e concorda em estar vinculado a todos os termos descritos acima. Seu uso contínuo do Website
                    e Serviços constitui aceitação destes termos. Se você tiver alguma dúvida ou preocupação,
                    entre em contato conosco pelo')}} <span >info{{ '@'.$website_title }}</span>
                </p>
                <script>
                    const emails = document.getElementsByClassName('email');
                    for (const email of emails) {
                        email.innerText = `info@${location.hostname}`;
                    }
                </script>
            </div>
        </div>
    </div>
@endsection
