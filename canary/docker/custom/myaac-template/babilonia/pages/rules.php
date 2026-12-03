<?php
/**
 * BabiloniaOT — Regras do Servidor (página do template "babilonia").
 * Rota: index.php/rules
 * Texto original, cobrindo os tópicos padrão de servidores de Tibia/OT.
 */

defined('MYAAC') or die('Direct access not allowed!');

$title = 'Regras do Servidor';

$rules = [
    [
        'titulo' => '1. Nomes de personagem',
        'itens' => [
            'É proibido usar nomes ofensivos, obscenos, racistas ou que incitem ódio.',
            'É proibido usar nomes que imitem membros da equipe (GM, CM, God, Admin, Tutor) ou que sugiram cargo oficial.',
            'É proibido usar nomes de figuras reais, marcas ou propaganda.',
            'Nomes inadequados podem ser alterados ou o personagem removido sem aviso prévio.',
        ],
    ],
    [
        'titulo' => '2. Conduta e comunicação',
        'itens' => [
            'É proibido ofender, assediar, ameaçar ou discriminar outros jogadores ou a equipe.',
            'É proibido spam, flood e divulgação de outros servidores nos canais do jogo.',
            'É proibido divulgar conteúdo ilegal, links maliciosos ou material impróprio.',
            'Respeite as decisões da equipe. Dúvidas e denúncias devem ser feitas pelos canais oficiais.',
        ],
    ],
    [
        'titulo' => '3. Cheating e automação (regra principal)',
        'itens' => [
            'É proibido usar bot, macro, cavebot, auto-attack, auto-heal ou qualquer automação não oficial.',
            'É proibido usar programas de terceiros que interajam com o cliente ou dêem vantagem injusta.',
            'Só é permitido o que o cliente oficial do BabiloniaOT oferece nativamente.',
            'A punição por uso de bot/cheat pode ser desde banimento até a exclusão do personagem/conta.',
        ],
    ],
    [
        'titulo' => '4. Abuso de bugs',
        'itens' => [
            'É proibido explorar bugs ou falhas para obter itens, experiência ou qualquer vantagem.',
            'Encontrou um bug? Reporte imediatamente à equipe pelos canais oficiais.',
            'Aproveitar-se de um bug conhecido é considerado infração grave.',
        ],
    ],
    [
        'titulo' => '5. Negociação e economia',
        'itens' => [
            'É proibido vender ou trocar personagens, itens ou coins por dinheiro real fora dos canais oficiais do servidor.',
            'É proibido aplicar golpes (scam) em negociações entre jogadores.',
            'Babilonia Coins só devem ser adquiridos pelos meios oficiais do BabiloniaOT.',
        ],
    ],
    [
        'titulo' => '6. Segurança da conta',
        'itens' => [
            'A equipe NUNCA pede sua senha. Jamais compartilhe sua senha com ninguém.',
            'Você é responsável por tudo que acontece na sua conta. Proteja seu acesso.',
            'Perda de itens por compartilhamento de conta ou descuido não é restituída.',
        ],
    ],
    [
        'titulo' => '7. Punições',
        'itens' => [
            'As punições variam conforme a gravidade: advertência, banimento temporário, banimento permanente ou exclusão.',
            'A equipe pode aplicar punições a seu critério, inclusive em situações não listadas aqui, para manter o jogo justo.',
            'As decisões da equipe são finais.',
        ],
    ],
];
?>
<style>
.rules-wrap{max-width:760px;margin:0 auto;}
.rules-intro{color:#3a2c12;margin:0 0 16px;}
.rule-block{background:linear-gradient(#f6ead0,#ead6ac);border:1px solid #9c7b3a;border-radius:8px;
  padding:14px 16px;margin:0 0 12px;color:#3a2c12;}
.rule-block h3{margin:0 0 8px;color:#7a5a1a;font-size:16px;border-bottom:1px solid #c9ac6e;padding-bottom:6px;}
.rule-block ul{margin:0;padding-left:18px;}
.rule-block li{margin:4px 0;line-height:1.4;}
.rules-foot{font-size:12px;color:#6a5633;margin-top:14px;text-align:center;}
</style>
<div class="maac-content rules-wrap">
  <div class="CaptionContainer"><div class="Text">Regras do BabiloniaOT</div></div>
  <div class="TableContent" style="padding:16px;">
    <p class="rules-intro">Para que todos tenham uma experiência justa e divertida, todo jogador do
      BabiloniaOT concorda em seguir as regras abaixo. Não conhecer as regras não isenta de punição.</p>

    <?php foreach ($rules as $r): ?>
      <div class="rule-block">
        <h3><?php echo htmlspecialchars($r['titulo']); ?></h3>
        <ul>
          <?php foreach ($r['itens'] as $i): ?>
            <li><?php echo htmlspecialchars($i); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>

    <p class="rules-foot">Ao jogar no BabiloniaOT, você declara ter lido e aceito estas regras.
      A equipe pode atualizá-las a qualquer momento.</p>
  </div>
</div>
