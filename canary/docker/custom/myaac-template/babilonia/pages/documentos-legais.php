<?php
/** BabiloniaOT — Documentos Legais (Termos de Uso + Política de Privacidade). Rota: documentos-legais */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Documentos Legais';
$hoje = date('d/m/Y');
?>
<style>
.dl2-wrap{max-width:900px;margin:0 auto}
.dl2-tabs{display:flex;gap:28px;border-bottom:2px solid #c9ac6e;margin:0 0 4px;padding:0 2px}
.dl2-tabs a{padding:9px 2px;color:#8a6f3f;font-weight:700;cursor:pointer;border-bottom:4px solid transparent;margin-bottom:-2px;font-family:'Cinzel',Georgia,serif;font-size:18px;letter-spacing:.02em}
.dl2-tabs a.active{color:#b8923d;border-bottom-color:#caa23f}
.dl2-body{background:linear-gradient(#f6ead0,#ead6ac);border:1px solid #9c7b3a;border-top:0;border-radius:0 0 9px 9px;padding:20px}
.dl2-upd{color:#6a5633;font-size:12px;font-style:italic;margin:0 0 14px}
.dl2-sec h3{color:#2c6aa0;font-family:'Cinzel',Georgia,serif;font-size:16px;margin:18px 0 6px;border-bottom:1px solid #c9ac6e;padding-bottom:4px}
.dl2-sec h3:first-child{margin-top:0}
.dl2-sec p{color:#3a2c12;font-size:13.5px;line-height:1.6;margin:0 0 9px}
.dl2-sec ul{margin:0 0 9px;padding-left:20px}
.dl2-sec li{color:#3a2c12;font-size:13.5px;line-height:1.55;margin:4px 0}
.dl2-sec b{color:#5a3f12}
</style>
<div class="maac-content dl2-wrap">
  <div class="CaptionContainer"><div class="Text">&#128220; Documentos Legais</div></div>
  <div class="dl2-body">
    <div class="dl2-tabs">
      <a class="active" data-tab="termos">Termos de Uso</a>
      <a data-tab="privacidade">Política de Privacidade</a>
    </div>
    <p class="dl2-upd">Última atualização: <?php echo $hoje; ?></p>

    <!-- TERMOS -->
    <div id="doc-termos" class="dl2-sec">
      <h3>1. Aceitação dos Termos</h3>
      <p>Ao criar uma conta ou jogar no <b>BabiloniaOT</b>, você declara que leu, entendeu e concorda com estes Termos de Uso. Se você não concordar, não utilize o serviço. Caso seja menor de 18 anos, você só pode usar o serviço com o consentimento e a supervisão dos seus responsáveis legais.</p>

      <h3>2. Natureza do Serviço</h3>
      <p>O BabiloniaOT é um servidor de jogo <b>gratuito e não oficial</b>, mantido por fãs, sem qualquer vínculo com a CipSoft GmbH ou com o jogo Tibia. É um projeto de entretenimento, oferecido no estado em que se encontra, podendo passar por manutenções, reinícios, ajustes de balanceamento ou interrupções a qualquer momento.</p>

      <h3>3. Conta do Jogador</h3>
      <ul>
        <li>Você é o único responsável por manter a confidencialidade da sua senha e por toda atividade realizada na sua conta.</li>
        <li>Os dados informados no cadastro devem ser verdadeiros. Contas com dados falsos podem ser suspensas.</li>
        <li>É proibido compartilhar, vender ou transferir contas sem autorização da equipe.</li>
        <li>Notifique a equipe imediatamente em caso de acesso não autorizado à sua conta.</li>
      </ul>

      <h3>4. Conduta e Regras de Jogo</h3>
      <p>Para manter o ambiente justo e saudável, é <b>proibido</b>:</p>
      <ul>
        <li>Usar bots, scripts, cavebots, macros ou qualquer software que automatize ações no jogo.</li>
        <li>Explorar bugs ou falhas em benefício próprio em vez de reportá-los à equipe.</li>
        <li>Praticar ofensas, assédio, discurso de ódio, ameaças ou qualquer conduta abusiva contra outros jogadores ou a equipe.</li>
        <li>Tentar invadir, sobrecarregar ou comprometer a segurança dos servidores e sistemas.</li>
        <li>Realizar comércio de itens ou contas por dinheiro real fora dos canais oficiais.</li>
      </ul>
      <p>O descumprimento pode resultar em advertência, remoção de itens, banimento temporário ou permanente, a critério da equipe.</p>

      <h3>5. Itens Virtuais e Babilonia Coins</h3>
      <ul>
        <li>As <b>Babilonia Coins</b>, o <b>Tempo VIP</b> e demais itens virtuais não possuem valor monetário real e não são conversíveis em dinheiro.</li>
        <li>Toda compra de conteúdo virtual é um apoio voluntário ao projeto e, por se tratar de bem digital de entrega imediata, é <b>não reembolsável</b>, salvo quando a lei exigir.</li>
        <li>Itens e vantagens podem ser ajustados, substituídos ou descontinuados por necessidade de balanceamento do jogo.</li>
      </ul>

      <h3>6. Propriedade Intelectual</h3>
      <p>Tibia e todos os seus elementos são marcas e propriedade da CipSoft GmbH. O BabiloniaOT não reivindica propriedade sobre esses elementos. Textos, artes e sistemas próprios do BabiloniaOT pertencem aos seus autores.</p>

      <h3>7. Limitação de Responsabilidade</h3>
      <p>O serviço é fornecido "como está". A equipe não se responsabiliza por perda de progresso, itens, dados ou por indisponibilidades decorrentes de manutenção, falhas técnicas ou força maior.</p>

      <h3>8. Alterações nos Termos</h3>
      <p>Estes Termos podem ser atualizados a qualquer momento. A versão vigente é sempre a publicada nesta página, com a data de atualização indicada acima. O uso contínuo do serviço após mudanças significa a concordância com a nova versão.</p>
    </div>

    <!-- PRIVACIDADE -->
    <div id="doc-privacidade" class="dl2-sec" style="display:none">
      <h3>1. Introdução</h3>
      <p>Esta Política de Privacidade explica quais dados pessoais o <b>BabiloniaOT</b> coleta, como os utilizamos e quais são os seus direitos, em conformidade com a <b>Lei Geral de Proteção de Dados (LGPD – Lei nº 13.709/2018)</b>.</p>

      <h3>2. Dados que Coletamos</h3>
      <ul>
        <li><b>Cadastro:</b> e-mail, CPF, nome completo e data de nascimento.</li>
        <li><b>Acesso:</b> informações técnicas como endereço IP e registros de login, usados para segurança e prevenção a fraudes.</li>
        <li><b>Jogo:</b> dados de personagens, progresso e atividade dentro do servidor.</li>
      </ul>

      <h3>3. Por que Coletamos</h3>
      <ul>
        <li>Criar e gerenciar sua conta e autenticar o seu acesso.</li>
        <li>Verificar idade mínima (18 anos) e a consistência dos dados de cadastro.</li>
        <li>Prevenir fraudes, abusos e múltiplas contas irregulares.</li>
        <li>Prestar suporte e responder às suas solicitações.</li>
      </ul>

      <h3>4. Como Protegemos</h3>
      <ul>
        <li>Sua <b>senha é protegida</b> e tratada de forma confidencial, nunca sendo exibida à nossa equipe nem a terceiros.</li>
        <li>O acesso aos dados é restrito à administração do servidor.</li>
        <li>O CPF é usado apenas para validação e controle de contas, não sendo exibido publicamente.</li>
      </ul>

      <h3>5. Compartilhamento</h3>
      <p>Não vendemos nem alugamos seus dados pessoais. O compartilhamento só ocorre quando exigido por lei ou por ordem de autoridade competente.</p>

      <h3>6. Seus Direitos (LGPD)</h3>
      <p>Você pode, a qualquer momento, solicitar: confirmação da existência de tratamento dos seus dados, acesso, correção, anonimização ou exclusão dos dados, e revogação do consentimento. Para exercer esses direitos, entre em contato pelos canais oficiais de suporte.</p>

      <h3>7. Retenção e Exclusão</h3>
      <p>Mantemos seus dados enquanto sua conta estiver ativa ou pelo tempo necessário para cumprir obrigações legais. Mediante solicitação de exclusão, removemos os dados pessoais que não precisemos reter por lei.</p>

      <h3>8. Menores de Idade</h3>
      <p>O serviço é destinado a maiores de 18 anos. Não coletamos intencionalmente dados de menores; caso identifiquemos, a conta e os dados associados serão removidos.</p>

      <h3>9. Contato</h3>
      <p>Dúvidas sobre esta Política ou sobre seus dados podem ser enviadas pelos canais oficiais de suporte do BabiloniaOT.</p>
    </div>
  </div>
</div>
<script>
(function(){
  function openTab(v){
    document.querySelectorAll('.dl2-tabs a').forEach(function(x){ x.classList.toggle('active', x.getAttribute('data-tab')===v); });
    document.getElementById('doc-termos').style.display = v==='termos'?'':'none';
    document.getElementById('doc-privacidade').style.display = v==='privacidade'?'':'none';
  }
  document.querySelectorAll('.dl2-tabs a').forEach(function(t){
    t.addEventListener('click',function(){
      var v=t.getAttribute('data-tab');
      openTab(v);
      if(history.replaceState) history.replaceState(null,'','#'+v);
    });
  });
  var h=(location.hash||'').replace('#','').toLowerCase();
  if(h==='privacidade'||h==='termos') openTab(h);
})();
</script>
