<?php
/** BabiloniaOT — VIP & Loyalty (informativo). Rota: vip-loyalty */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'VIP & Loyalty';

$vipPerks = [
  ['Cooldown da Wheel',        'Reduz em 30% o cooldown da passiva Gift of Life e da magia Avatar.'],
  ['Imbuement Protegido',      'Imbuements não são consumidos enquanto você está em zona de proteção (inclui o gasto por capacidade).'],
  ['Otimização de Familiar',   'Os familiares causam 30% a mais de dano com as magias deles.'],
  ['Bônus de EXP',             'Cada monstro derrotado concede +10% de experiência.'],
  ['Crítico Adicional',        'Todos os personagens da conta ganham +3% de chance de acerto crítico.'],
  ['Velocidade de Exercise',   'As exercise weapons treinam 10% mais rápido.'],
  ['Full Bless',               'Ao comprar bless com o NPC Inquisition, o personagem recebe as 7 bênçãos de uma vez.'],
  ['Regeneração de Vida',      'Regeneração adicional de 10 de vida a cada 3 segundos.'],
  ['Regeneração de Mana',      'Regeneração adicional de 20 de mana a cada 3 segundos.'],
  ['Prioridade de Login',      'Caso haja fila no servidor, sua conta entra com prioridade na posição da fila.'],
  ['Ausência de Casa',         'Jogadores VIP podem ficar até 10 dias offline sem perder a casa (contra 7 dias normais).'],
  ['Bônus de Proficiência',    'Recebe +10% de experiência na proficiência das armas.'],
];

$loyaltyTitles = [
  ['Scout of Babilonia',       0,  '0'],
  ['Sentinel of Babilonia',    1,  '+1'],
  ['Steward of Babilonia',     3,  '+2'],
  ['Warden of Babilonia',      6,  '+3'],
  ['Squire of Babilonia',      9,  '+4'],
  ['Warrior of Babilonia',     15, '+5'],
  ['Keeper of Babilonia',      21, '+6'],
  ['Guardian of Babilonia',    30, '+7'],
  ['Sage of Babilonia',        42, '+8'],
  ['Savant of Babilonia',      56, '+9'],
  ['Enlightened of Babilonia', 70, '+10'],
];

$loyaltyVoc = [
  ['Knights',   'machado, espada, clava e escudo'],
  ['Paladins',  'distância e escudo'],
  ['Druids',    'Nível de Magia'],
  ['Sorcerers', 'Nível de Magia'],
  ['Monks',     'Nível de Magia e punho'],
];

// Lealdade atual da conta logada (se houver)
$myPoints = null; $myTitle = ''; $myBonus = 0;
if (!empty($logged) && isset($account_logged) && $account_logged && $account_logged->isLoaded()) {
    try {
        global $db;
        $db->query("CREATE TABLE IF NOT EXISTS `babilonia_loyalty` (`account_id` INT UNSIGNED NOT NULL PRIMARY KEY, `points` INT NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
        $r = $db->query('SELECT `points` FROM `babilonia_loyalty` WHERE `account_id` = '.(int)$account_logged->getId().' LIMIT 1;')->fetch();
        $myPoints = (int)($r['points'] ?? 0);
        foreach ($loyaltyTitles as $t) { if ($myPoints >= (int)$t[1]) { $myTitle = $t[0]; $myBonus = $t[2]; } }
    } catch (\Throwable $e) { $myPoints = null; }
}
?>
<style>
.vl-wrap{max-width:880px;margin:0 auto}
.vl-t{width:100%;border-collapse:collapse;margin:0;background:#f3ead2;border:1px solid #c9ac6e;border-top:0}
.vl-t th{background:#dcc191;color:#5a3f12;text-align:left;font-weight:700;text-transform:uppercase;font-size:12px;letter-spacing:.3px;padding:10px 14px;border-bottom:1px solid #c9ac6e}
.vl-t td{padding:9px 14px;border-top:1px solid #e6d7af;color:#3a2c12;font-size:13.5px;vertical-align:top}
.vl-t td.k{font-weight:700;color:#5a3f12;width:30%;white-space:nowrap}
.vl-t td.c{text-align:center;font-weight:700}
.vl-t tr:nth-child(even) td{background:#efe4c6}
.vl-sub{margin:26px 0 0}
.vl-notes{background:#f3ead2;border:1px solid #c9ac6e;border-top:0;padding:14px 16px 14px 34px;margin:0}
.vl-notes li{color:#3a2c12;font-size:13.5px;margin:4px 0}
.vl-notes li em{color:#7a5a1a;font-style:italic}
.vl-mounts{background:#efe4c6;border:1px solid #c9ac6e;border-top:0;padding:18px;text-align:center;color:#6a5633}
.vl-mounts .mtitle{color:#5a3f12;font-weight:700;margin-bottom:10px}
.vl-foot{background:#efe0bd;border:1px solid #c9ac6e;border-radius:0 0 8px 8px;padding:13px 16px;color:#4a3a1c;font-size:13px;line-height:1.55}
.vl-foot b{color:#7a5a1a}
.vl-cta{margin:18px 0 6px;text-align:center}
.vl-cap .Text{display:flex;align-items:center;gap:8px}
.vl-status{display:flex;gap:16px;align-items:center;flex-wrap:wrap;background:linear-gradient(#f3ead2,#ead6ac);border:1px solid #c9ac6e;border-top:0;padding:12px 16px;color:#4a3a1c}
.vl-status .vl-pts{font-size:14px}.vl-status .vl-pts b{color:#7a5a1a;font-size:17px}
.vl-status .vl-title{font-family:var(--display);font-weight:700;color:#2c6aa0;font-size:15px}
.vl-status .vl-bonus{margin-left:auto;font-size:13px}.vl-status .vl-bonus b{color:#1f7a3a;font-size:16px}
</style>
<div class="maac-content vl-wrap">

  <div class="CaptionContainer vl-cap"><div class="Text">&#9819; Benefícios da Conta VIP</div></div>
  <table class="vl-t">
    <tr><th>Benefício</th><th>Descrição</th></tr>
    <?php foreach($vipPerks as $p): ?>
    <tr><td class="k"><?php echo htmlspecialchars($p[0]); ?></td><td><?php echo htmlspecialchars($p[1]); ?></td></tr>
    <?php endforeach; ?>
  </table>
  <div class="vl-mounts">
    <div class="mtitle">Montarias disponíveis para VIP</div>
    <div>As montarias exclusivas para contas VIP serão definidas pela equipe e exibidas aqui.</div>
  </div>

  <div class="CaptionContainer vl-cap" style="margin-top:28px"><div class="Text">&#9733; Informações de Lealdade</div></div>
  <?php if ($myPoints !== null): ?>
  <div class="vl-status">
    <span class="vl-pts"><b><?php echo (int)$myPoints; ?></b> ponto(s)</span>
    <span class="vl-title"><?php echo htmlspecialchars($myTitle); ?></span>
    <span class="vl-bonus">Bônus de skill atual: <b><?php echo htmlspecialchars($myBonus); ?></b></span>
  </div>
  <?php endif; ?>
  <ul class="vl-notes">
    <li>Este bônus é vinculado à sua <em>conta</em> &mdash; portanto é <b>intransferível</b>.</li>
    <li>A cada pacote <b>VIP mensal</b> comprado na loja, sua conta recebe <b>1 ponto de lealdade</b>.</li>
    <li><b>Todos</b> os personagens da conta recebem o bônus de skill correspondente ao título.</li>
    <li>Para conferir seu nível de lealdade, basta olhar o <em>server log</em> ao acessar qualquer personagem no jogo.</li>
  </ul>

  <table class="vl-t" style="margin-top:14px">
    <tr><th>Nome do Título</th><th style="text-align:center">Pontos Necessários</th><th style="text-align:center">Bônus de Skill</th></tr>
    <?php foreach($loyaltyTitles as $t): ?>
    <tr><td class="k" style="width:50%"><?php echo htmlspecialchars($t[0]); ?></td><td class="c"><?php echo (int)$t[1]; ?></td><td class="c"><?php echo htmlspecialchars($t[2]); ?></td></tr>
    <?php endforeach; ?>
  </table>

  <table class="vl-t" style="margin-top:18px">
    <tr><th>Vocação</th><th>Skills Afetadas</th></tr>
    <?php foreach($loyaltyVoc as $v): ?>
    <tr><td class="k"><?php echo htmlspecialchars($v[0]); ?></td><td><?php echo htmlspecialchars($v[1]); ?></td></tr>
    <?php endforeach; ?>
  </table>

  <div class="vl-foot">
    O ponto pela compra do <b>VIP de 30 dias</b> é creditado automaticamente na conta logo após a compra, sem precisar esperar os dias passarem. Além disso, há um bônus de skill <b>fixo e progressivo de até +10</b>, permanente para a conta. Como muitos jogadores investem bastante tempo treinando skills, o custo é <b>progressivo</b> de propósito &mdash; para que o bônus não seja trivial de obter.
  </div>

  <div class="vl-cta">
    <a class="btn orange" href="<?php echo function_exists('getLink') ? getLink('points') : 'index.php/points'; ?>" style="padding:11px 26px">Comprar VIP na Loja &rsaquo;</a>
  </div>

</div>
