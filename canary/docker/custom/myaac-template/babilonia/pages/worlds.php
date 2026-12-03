<?php
/** BabiloniaOT — Visão Geral dos Mundos. Rota: index.php/worlds */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Mundos';

global $db;

// Online atual (lido da tabela players_online, mantida pelo globalevent de 15s).
$onlineNow = 0;
try { $onlineNow = (int)$db->query('SELECT COUNT(*) FROM `players_online`')->fetchColumn(); } catch (\Throwable $e) {}

// Recorde geral (pico de players online + quando aconteceu).
$recordPlayers = $onlineNow; $recordAt = null;
try {
    $db->query("CREATE TABLE IF NOT EXISTS `babilonia_record` (`id` TINYINT UNSIGNED NOT NULL PRIMARY KEY, `players` INT NOT NULL DEFAULT 0, `record_at` DATETIME NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    $r = $db->query('SELECT `players`, `record_at` FROM `babilonia_record` WHERE `id` = 1 LIMIT 1;')->fetch();
    if ($r) { $recordPlayers = (int)$r['players']; $recordAt = $r['record_at']; }
} catch (\Throwable $e) {}

// Formata a data do recorde em PT (ex.: 8 de fev. de 2026, 17:50).
function babilonia_fmt_record($dt) {
    if (empty($dt) || $dt === '0000-00-00 00:00:00') return null;
    $ts = strtotime($dt);
    if ($ts === false) return null;
    $meses = [1=>'jan.',2=>'fev.',3=>'mar.',4=>'abr.',5=>'mai.',6=>'jun.',7=>'jul.',8=>'ago.',9=>'set.',10=>'out.',11=>'nov.',12=>'dez.'];
    return (int)date('j',$ts).' de '.$meses[(int)date('n',$ts)].' de '.date('Y',$ts).', '.date('H:i',$ts);
}
$recordWhen = babilonia_fmt_record($recordAt);

// Mundos (base). Babilonia = servidor real; "Em Teste" = reservado p/ testserver.
$worlds = [
    ['name'=>'Babilonia', 'online'=>$onlineNow, 'up'=>true,  'pvp'=>'Retro PvP',   'transfer'=>'aberta'],
    ['name'=>'Em Teste',  'online'=>0,          'up'=>false, 'pvp'=>'—',           'transfer'=>'fechada'],
];
?>
<style>
.wo-wrap{max-width:900px;margin:0 auto}
.wo-rec{background:#efe0bd;border:1px solid #c9ac6e;border-top:0;padding:13px 16px;color:#4a3a1c;font-size:14px}
.wo-rec b{color:#7a5a1a}
.wo-t{width:100%;border-collapse:collapse;background:#f3ead2;border:1px solid #c9ac6e;border-top:0}
.wo-t th{background:#dcc191;color:#5a3f12;text-align:left;font-weight:700;text-transform:uppercase;font-size:12px;letter-spacing:.3px;padding:11px 14px;border-bottom:1px solid #c9ac6e}
.wo-t th.c,.wo-t td.c{text-align:center}
.wo-t th.r,.wo-t td.r{text-align:right}
.wo-t td{padding:10px 14px;border-top:1px solid #e6d7af;color:#3a2c12;font-size:13.5px;vertical-align:middle}
.wo-t tr:nth-child(even) td{background:#efe4c6}
.wo-name{color:#2c6aa0;font-weight:700;text-decoration:none}
.wo-name:hover{text-decoration:underline}
.wo-online{display:inline-flex;align-items:center;gap:6px;font-weight:700;color:#3a2c12}
.wo-online svg{width:14px;height:14px;color:#7a5a2a}
.wo-dot{display:inline-block;width:12px;height:12px;border-radius:50%}
.wo-dot.up{background:#38a24a;box-shadow:0 0 0 2px rgba(56,162,74,.25)}
.wo-dot.down{background:#b9a06a}
.wo-pvp{display:inline-flex;align-items:center;gap:7px;color:#5a3f12}
.wo-pvp svg{width:15px;height:15px;color:#9a3b2e}
.wo-tr{font-weight:600}
.wo-tr.open{color:#2c6aa0}
.wo-tr.closed{color:#9a3b2e;display:inline-flex;align-items:center;gap:5px}
.wo-tr.closed svg{width:12px;height:12px}
</style>
<div class="maac-content wo-wrap">
  <div class="CaptionContainer"><div class="Text">&#127758; Visão Geral dos Mundos</div></div>
  <div class="wo-rec">
    <b>Recorde Geral:</b> <b><?php echo number_format($recordPlayers,0,',','.'); ?></b> jogadores
    <?php if ($recordWhen): ?>(<?php echo htmlspecialchars($recordWhen); ?>)<?php else: ?><span style="color:#8a6f3f">(aguardando o primeiro pico de players)</span><?php endif; ?>
  </div>
  <table class="wo-t">
    <tr>
      <th>Mundo</th>
      <th class="c">Online</th>
      <th class="c">Tipo</th>
      <th>Tipo de PvP</th>
      <th class="r">Transferência</th>
    </tr>
    <?php foreach ($worlds as $w): ?>
    <tr>
      <td><a class="wo-name" href="<?php echo function_exists('getLink') ? getLink('online') : '#'; ?>"><?php echo htmlspecialchars($w['name']); ?> &rsaquo;</a></td>
      <td class="c"><span class="wo-online"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 11a3 3 0 0 0 0-6"/></svg><?php echo number_format((int)$w['online'],0,',','.'); ?></span></td>
      <td class="c"><span class="wo-dot <?php echo $w['up']?'up':'down'; ?>" title="<?php echo $w['up']?'Online':'Offline'; ?>"></span></td>
      <td>
        <?php if ($w['pvp']==='Retro PvP'): ?>
          <span class="wo-pvp"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 3l7 7-4 1-1 4-7-7M3 21l6-6M5 13l6 6"/></svg>Retro PvP</span>
        <?php elseif ($w['pvp']==='—'): ?>
          <span style="color:#8a6f3f">—</span>
        <?php else: ?>
          <span class="wo-pvp"><?php echo htmlspecialchars($w['pvp']); ?></span>
        <?php endif; ?>
      </td>
      <td class="r">
        <?php if ($w['transfer']==='aberta'): ?>
          <span class="wo-tr open">aberta</span>
        <?php else: ?>
          <span class="wo-tr closed"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="11" width="14" height="9" rx="1.5"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>fechada</span>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</div>
