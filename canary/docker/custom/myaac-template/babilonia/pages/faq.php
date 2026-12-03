<?php
/**
 * BabiloniaOT — FAQ (página do template "babilonia").
 * Rota: index.php/faq  (sobrescreve o FAQ nativo do MyAAC)
 * Perguntas e respostas em PT, estilo acordeão (clique para abrir).
 * Para adicionar/editar: basta mexer no array $faq abaixo.
 */

defined('MYAAC') or die('Direct access not allowed!');

$title = 'Perguntas Frequentes';

$faq = [
    [
        'grupo' => 'Primeiros passos',
        'itens' => [
            ['Como eu crio uma conta?',
             'Vá em <strong>Conta &rarr; Criar Conta</strong>, preencha os dados e confirme. '
           . 'Depois é só entrar no cliente do BabiloniaOT com seu login e senha.'],
            ['Como baixo o jogo e entro?',
             'Acesse <strong>Conta &rarr; Download</strong>, baixe o cliente oficial do BabiloniaOT, '
           . 'extraia, abra o cliente e faça login com sua conta. Depois escolha ou crie seu personagem.'],
            ['O cliente não conecta, o que faço?',
             'Confirme que está usando o cliente oficial do BabiloniaOT e que seu login e senha estão corretos. '
           . 'Se o problema continuar, procure a equipe pelos canais oficiais.'],
        ],
    ],
    [
        'grupo' => 'Babilonia Coins e Loja',
        'itens' => [
            ['O que são Babilonia Coins?',
             'É a moeda do servidor, usada para comprar itens e vantagens na loja do jogo. '
           . 'Os coins ficam na sua conta e podem ser usados por qualquer personagem dela.'],
            ['Como consigo Babilonia Coins?',
             'Em <strong>Loja &rarr; Comprar Babilonia Coins</strong>, escolha um pacote. '
           . 'O crédito cai na sua conta na hora e já aparece na loja dentro do jogo.'],
            ['Comprei coins e não apareceram no jogo. E agora?',
             'Abra ou atualize a loja dentro do jogo — o saldo é lido na hora. '
           . 'Funciona com seu personagem online ou offline. Se mesmo assim não aparecer, fale com a equipe.'],
            ['Onde uso os coins?',
             'Na loja dentro do jogo (ícone da loja no cliente). Lá você gasta seus Babilonia Coins '
           . 'nos itens e pacotes disponíveis.'],
        ],
    ],
    [
        'grupo' => 'Jogabilidade',
        'itens' => [
            ['Quais são as rates do servidor?',
             'O BabiloniaOT usa rates por estágio (stages): a experiência é mais alta nos níveis iniciais '
           . 'e vai reduzindo conforme você evolui. Veja os detalhes em <strong>Biblioteca &rarr; Exp Stages</strong>.'],
            ['Posso usar bot, macro ou cheat?',
             'Não. É terminantemente proibido qualquer automação ou programa de terceiros. '
           . 'A punição vai de banimento até a exclusão da conta. Veja as <strong>Regras</strong>.'],
            ['Como funciona o premium?',
             'O premium libera vantagens e áreas exclusivas. Você pode adquiri-lo na loja do jogo usando Babilonia Coins.'],
        ],
    ],
    [
        'grupo' => 'Conta e segurança',
        'itens' => [
            ['Esqueci minha senha, como recupero?',
             'Use <strong>Conta &rarr; Conta Perdida?</strong> e siga as instruções para recuperar o acesso.'],
            ['A equipe pode pedir minha senha?',
             'Nunca. A equipe <strong>jamais</strong> pede sua senha. Se alguém pedir, é golpe — não compartilhe.'],
            ['Como reporto um bug ou um jogador?',
             'Reporte pelos canais oficiais do servidor. Aproveitar-se de bugs é infração grave; '
           . 'reportar ajuda a manter o jogo justo para todos.'],
        ],
    ],
];
?>
<style>
.faq-wrap{max-width:760px;margin:0 auto;}
.faq-intro{color:#3a2c12;margin:0 0 16px;}
.faq-group{margin:0 0 18px;}
.faq-group > h3{margin:0 0 8px;color:#7a5a1a;font-size:16px;
  border-bottom:2px solid #c9ac6e;padding-bottom:6px;}
.faq-item{background:linear-gradient(#f6ead0,#ead6ac);border:1px solid #9c7b3a;border-radius:7px;
  margin:0 0 8px;overflow:hidden;}
.faq-item summary{cursor:pointer;padding:10px 14px;font-weight:bold;color:#5a3f12;list-style:none;
  display:flex;align-items:center;gap:8px;}
.faq-item summary::-webkit-details-marker{display:none;}
.faq-item summary:before{content:'+';color:#a9842c;font-size:18px;font-weight:bold;width:14px;}
.faq-item[open] summary:before{content:'\2013';}
.faq-item summary:hover{background:rgba(201,172,110,.25);}
.faq-answer{padding:0 14px 12px 36px;color:#3a2c12;line-height:1.5;}
</style>
<div class="maac-content faq-wrap">
  <div class="CaptionContainer"><div class="Text">Perguntas Frequentes</div></div>
  <div class="TableContent" style="padding:16px;">
    <p class="faq-intro">Tire aqui as dúvidas mais comuns sobre o BabiloniaOT. Clique em uma pergunta para ver a resposta.</p>

    <?php foreach ($faq as $g): ?>
      <div class="faq-group">
        <h3><?php echo htmlspecialchars($g['grupo']); ?></h3>
        <?php foreach ($g['itens'] as $qa): ?>
          <details class="faq-item">
            <summary><?php echo htmlspecialchars($qa[0]); ?></summary>
            <div class="faq-answer"><?php echo $qa[1]; ?></div>
          </details>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>

  </div>
</div>
