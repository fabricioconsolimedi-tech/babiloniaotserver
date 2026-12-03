<?php
/** BabiloniaOT — Jogadores Online (estilo Rubinot). Rota: index.php/online
 *  Substitui a pagina nativa "Who is Online?" (que vinha em ingles e com Status errado).
 *  Le players_online + players (dados reais), com ordenacao.
 */
defined('MYAAC') or die('Direct access not allowed!');
global $db;

$vocNames = config('vocations');
if (!is_array($vocNames)) $vocNames = [];
function on_h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Online agora
$online = (int)$db->query('SELECT COUNT(*) FROM players_online')->fetchColumn();
$title = 'Jogadores Online';

// Recorde (babilonia_record)
$recordPlayers = $online; $recordAt = null;
try {
    $r = $db->query('SELECT players, record_at FROM babilonia_record WHERE id = 1 LIMIT 1')->fetch();
    if ($r) { $recordPlayers = (int)$r['players']; $recordAt = $r['record_at']; }
} catch (\Throwable $e) {}

// Ordenacao
$order = $_GET['order'] ?? 'level';
$dir   = (strtolower($_GET['dir'] ?? 'desc') === 'asc') ? 'ASC' : 'DESC';
$orderMap = ['name'=>'p.name', 'level'=>'p.level', 'vocation'=>'p.vocation'];
$ob = $orderMap[$order] ?? 'p.level';
$ob2 = ($order === 'name') ? '' : ', p.name ASC';

$rows = $db->query(
    'SELECT p.name, p.level, p.vocation, p.looktype, p.lookhead, p.lookbody, p.looklegs, p.lookfeet, p.lookaddons '
    .'FROM players_online po JOIN players p ON p.id = po.player_id '
    .'ORDER BY '.$ob.' '.$dir.$ob2
)->fetchAll();

$outfitBase = function_exists('setting') ? (string)setting('core.outfit_images_url') : '';
if ($outfitBase === '') $outfitBase = 'https://outfit-images.ots.me/latest/outfit.php';

// helpers de link de ordenacao (alterna dir na coluna ativa)
function on_sortlink($col, $label, $curOrder, $curDir) {
    $base = function_exists('getLink') ? getLink('online') : '?';
    $nextDir = ($curOrder === $col && strtoupper($curDir) === 'DESC') ? 'asc' : 'desc';
    $arrow = '';
    if ($curOrder === $col) $arrow = (strtoupper($curDir)==='DESC') ? ' &#9662;' : ' &#9652;';
    return '<a class="on-sort" href="'.$base.'?order='.$col.'&dir='.$nextDir.'">'.$label.$arrow.'</a>';
}
?>
<style>
.on-wrap{max-width:900px;margin:0 auto}
.on-cap .Text{display:flex;align-items:center;gap:8px}
.on-bar{display:flex;flex-wrap:wrap;gap:16px;align-items:center;background:#efe0bd;border:1px solid #c9ac6e;border-top:0;padding:11px 16px;color:#5a4420;font-size:13px}
.on-bar b{color:#7a5a1a}
.on-stat{display:inline-flex;align-items:center;gap:6px}
.on-dot{width:10px;height:10px;border-radius:50%;background:#38a24a;box-shadow:0 0 0 2px rgba(56,162,74,.25)}
.on-legend{display:flex;gap:18px;justify-content:center;flex-wrap:wrap;background:#f3ead2;border:1px solid #c9ac6e;border-top:0;padding:9px 14px;color:#6a5633;font-size:12px}
.on-legend span{display:inline-flex;align-items:center;gap:5px}
.on-legend svg{width:14px;height:16px}
.on-t{width:100%;border-collapse:collapse;background:#f3ead2;border:1px solid #c9ac6e;border-top:0}
.on-t th{background:#dcc191;color:#5a3f12;text-align:left;font-weight:700;text-transform:uppercase;font-size:12px;letter-spacing:.3px;padding:10px 14px;border-bottom:1px solid #c9ac6e}
.on-t th.c,.on-t td.c{text-align:center}
.on-t th.r,.on-t td.r{text-align:right}
.on-t td{padding:7px 14px;border-top:1px solid #e6d7af;color:#3a2c12;font-size:13.5px;vertical-align:middle}
.on-t tr:nth-child(even) td{background:#efe4c6}
.on-sort{color:#5a3f12;text-decoration:none}
.on-sort:hover{text-decoration:underline}
.on-outfit{width:40px;height:40px;display:flex;align-items:center;justify-content:center}
.on-outfit img{max-width:40px;max-height:40px;image-rendering:pixelated}
.on-name{color:#2c6aa0;font-weight:700;text-decoration:none}
.on-name:hover{text-decoration:underline}
.on-empty{background:#f3ead2;border:1px solid #c9ac6e;border-top:0;padding:26px;text-align:center;color:#8a6f3f}
.on-search{background:linear-gradient(#f6ead0,#ead6ac);border:1px solid #9c7b3a;border-top:0;border-radius:0 0 9px 9px;padding:14px;margin-top:0;display:flex;gap:10px}
.on-search input{flex:1;padding:9px 12px;border:1px solid #c9ac6e;border-radius:7px;background:#f3ebd6;color:#3a2c12;font-family:var(--body);font-size:14px}
.on-search button{background:linear-gradient(#5a92c8,#3d6fa6);border:1px solid #2c537d;color:#fff;font-weight:bold;padding:9px 20px;border-radius:7px;cursor:pointer;font-family:var(--body)}
</style>
<div class="maac-content on-wrap">
  <div class="CaptionContainer on-cap"><div class="Text">&#128101; Jogadores Online (<?php echo $online; ?>)</div></div>

  <div class="on-bar">
    <span class="on-stat"><span class="on-dot"></span> <b>Servidor Online</b></span>
    <span>&bull; <b><?php echo $online; ?></b> jogador<?php echo $online===1?'':'es'; ?> online</span>
    <span>&bull; Recorde: <b><?php echo $recordPlayers; ?></b><?php
        if ($recordAt && $recordAt !== '0000-00-00 00:00:00') { $ts=strtotime($recordAt); if($ts) echo ' <span style="color:#8a6f3f">('.date('d/m/Y',$ts).')</span>'; }
    ?></span>
    <span>&bull; PvP: <b>Retro PvP</b></span>
  </div>

  <div class="on-legend">
    <span><svg viewBox="0 0 24 28" fill="#3d6fa6"><path d="M12 1 2 6v8c0 6 4 10 10 12 6-2 10-6 10-12V6z"/></svg> 1 a 6 Frags</span>
    <span><svg viewBox="0 0 24 28" fill="#b02a3a"><path d="M12 1 2 6v8c0 6 4 10 10 12 6-2 10-6 10-12V6z"/></svg> 6+ Frags ou Red Skull</span>
    <span><svg viewBox="0 0 24 28" fill="#2a2a2a"><path d="M12 1 2 6v8c0 6 4 10 10 12 6-2 10-6 10-12V6z"/></svg> 10+ Frags ou Black Skull</span>
  </div>

  <?php if ($rows): ?>
  <table class="on-t">
    <tr>
      <th class="c" style="width:36px">#</th>
      <th class="c" style="width:56px">Outfit</th>
      <th><?php echo on_sortlink('name','Nome',$order,$dir); ?></th>
      <th class="r" style="width:90px"><?php echo on_sortlink('level','Nível',$order,$dir); ?></th>
      <th style="width:200px"><?php echo on_sortlink('vocation','Vocação',$order,$dir); ?></th>
    </tr>
    <?php $i=0; foreach ($rows as $p): $i++;
      $img = $outfitBase.'?id='.(int)$p['looktype'].'&addons='.(int)$p['lookaddons'].'&head='.(int)$p['lookhead'].'&body='.(int)$p['lookbody'].'&legs='.(int)$p['looklegs'].'&feet='.(int)$p['lookfeet'];
      $voc = $vocNames[(int)$p['vocation']] ?? '—';
    ?>
    <tr>
      <td class="c" style="color:#8a6f3f"><?php echo $i; ?></td>
      <td class="c"><div class="on-outfit"><img src="<?php echo on_h($img); ?>" alt="" loading="lazy" onerror="this.style.display='none'"></div></td>
      <td><a class="on-name" href="<?php echo (function_exists('getLink')?getLink('characters'):'').'/'.urlencode($p['name']); ?>"><?php echo on_h($p['name']); ?></a></td>
      <td class="r"><?php echo (int)$p['level']; ?></td>
      <td><?php echo on_h($voc); ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <?php else: ?>
  <div class="on-empty">Nenhum jogador online no momento. Seja o primeiro! 🗡️</div>
  <?php endif; ?>

  <form class="on-search" method="get" action="<?php echo function_exists('getLink')?getLink('characters'):'#'; ?>">
    <input type="text" name="name" placeholder="Buscar personagem pelo nome...">
    <button type="submit">Buscar</button>
  </form>
</div>
