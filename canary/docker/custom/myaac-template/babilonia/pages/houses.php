<?php
/** BabiloniaOT — Casas com filtros reais (query direta no banco). Rota: index.php/houses
 *  Substitui a pagina nativa do MyAAC (que nao tratava "Todas"/status corretamente).
 *  Quando um player compra uma casa (owner>0) ou uma guilda ocupa (guildid>0),
 *  ela sai de "Livre" e passa a "Alugada" automaticamente.
 */
defined('MYAAC') or die('Direct access not allowed!');
global $db;

$towns = config('towns');
if (!is_array($towns)) $towns = [];
function bab_h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$viewName = isset($_REQUEST['name']) ? trim((string)$_REQUEST['name']) : '';
?>
<style>
.ho-wrap{max-width:960px;margin:0 auto}
.ho-count{color:#5a4420;font-size:13px;background:#efe0bd;border:1px solid #c9ac6e;border-top:0;padding:9px 14px}
.ho-t{width:100%;border-collapse:collapse;background:#f3ead2;border:1px solid #c9ac6e;border-top:0}
.ho-t th{background:#dcc191;color:#5a3f12;text-align:left;font-weight:700;text-transform:uppercase;font-size:12px;letter-spacing:.3px;padding:11px 14px;border-bottom:1px solid #c9ac6e}
.ho-t th.r,.ho-t td.r{text-align:right}
.ho-t td{padding:9px 14px;border-top:1px solid #e6d7af;color:#3a2c12;font-size:13.5px;vertical-align:middle}
.ho-t tr:nth-child(even) td{background:#efe4c6}
.ho-name{color:#3a2c12;font-weight:700}
.ho-status a{color:#2c6aa0;font-weight:700;text-decoration:none}
.ho-status a:hover{text-decoration:underline}
.ho-view{display:inline-block;background:linear-gradient(#5a92c8,#3d6fa6);border:1px solid #2c537d;color:#fff !important;font-weight:bold;padding:6px 14px;border-radius:6px;text-decoration:none;font-size:12px}
.ho-view:hover{filter:brightness(1.08)}
.ho-pag{display:flex;gap:12px;justify-content:center;align-items:center;background:#f3ead2;border:1px solid #c9ac6e;border-top:0;padding:12px;font-size:13px}
.ho-pag a{color:#2c6aa0;font-weight:700;text-decoration:none}
.ho-pag a:hover{text-decoration:underline}
.ho-pag-info{color:#6a5633}
.ho-search{background:linear-gradient(#f6ead0,#ead6ac);border:1px solid #9c7b3a;border-top:0;border-radius:0;padding:16px;margin:0}
.ho-wrap > *:last-child{border-radius:0 0 9px 9px}
.ho-row{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;align-items:end}
@media(max-width:720px){.ho-row{grid-template-columns:1fr 1fr}}
.ho-f label{display:block;color:#5a3f12;font-weight:700;font-size:12px;text-transform:uppercase;letter-spacing:.04em;margin:0 0 5px}
.ho-f select{width:100%;padding:9px 10px;border:1px solid #c9ac6e;border-radius:7px;background:#f3ebd6;color:#3a2c12;font-family:var(--body);font-size:13px}
.ho-sub{margin-top:14px;text-align:right}
.ho-sub button{background:linear-gradient(#5a92c8,#3d6fa6);border:1px solid #2c537d;color:#fff;font-weight:bold;padding:10px 22px;border-radius:7px;cursor:pointer;font-family:var(--body)}
.ho-empty{background:#f3ead2;border:1px solid #c9ac6e;border-top:0;padding:22px;text-align:center;color:#8a6f3f}
.hv-wrap{max-width:820px;margin:0 auto}
.hv-body{background:linear-gradient(#f6ead0,#ead6ac);border:1px solid #9c7b3a;border-top:0;border-radius:0 0 9px 9px;padding:18px}
.hv-row{display:flex;gap:10px;padding:8px 0;border-bottom:1px solid #e6d7af;font-size:14px}
.hv-row:last-child{border-bottom:0}
.hv-row .k{color:#5a3f12;font-weight:700;min-width:110px}
.hv-row .v{color:#3a2c12}
.hv-status{display:inline-block;padding:3px 12px;border-radius:9px;font-weight:700;font-size:12px;color:#fff}
.hv-status.rented{background:#9a3b2e}.hv-status.free{background:#1f7a3a}
.hv-beds{color:#6a5633;font-size:12.5px;margin-top:10px;font-style:italic}
.hv-owner a{color:#2c6aa0;font-weight:700;text-decoration:none}.hv-owner a:hover{text-decoration:underline}
.hv-err{background:#5c1f1f;color:#ffeaea;padding:12px 14px;border-radius:7px}
.hv-back{display:inline-block;margin-top:14px;color:#2c6aa0;font-weight:600}
</style>
<?php
if ($viewName !== '') {
    $title = 'Casa';
    $row = $db->query('SELECT * FROM houses WHERE name = '.$db->quote($viewName).' LIMIT 1')->fetch();
    echo '<div class="maac-content hv-wrap">';
    if (!$row) {
        echo '<div class="CaptionContainer"><div class="Text">&#127968; Casa</div></div>';
        echo '<div class="hv-body"><div class="hv-err">Casa n&atilde;o encontrada.</div></div>';
    } else {
        $hn = bab_h($row['name']);
        echo '<div class="CaptionContainer"><div class="Text">&#127968; '.$hn.'</div></div>';
        echo '<div class="hv-body">';
        echo '<div class="hv-row"><span class="k">Nome</span><span class="v"><b>'.$hn.'</b></span></div>';
        echo '<div class="hv-row"><span class="k">Cidade</span><span class="v">'.bab_h($towns[(int)$row['town_id']] ?? ('Cidade '.(int)$row['town_id'])).'</span></div>';
        echo '<div class="hv-row"><span class="k">Tamanho</span><span class="v">'.(int)$row['size'].' sqm</span></div>';
        echo '<div class="hv-row"><span class="k">Aluguel</span><span class="v">'.number_format((int)$row['rent'],0,'','.').' gold <span style="color:#6a5633">(semanal)</span></span></div>';
        echo '<div class="hv-row"><span class="k">Status</span><span class="v hv-owner">';
        if ((int)$row['owner'] > 0) {
            $ow = $db->query('SELECT name FROM players WHERE id = '.(int)$row['owner'].' LIMIT 1')->fetch();
            $owner = $ow ? $ow['name'] : ('#'.(int)$row['owner']);
            echo '<span class="hv-status rented">Alugada</span> &middot; por <a href="'.getLink('characters').'/'.urlencode($owner).'">'.bab_h($owner).'</a>';
        } elseif ((int)$row['guildid'] > 0) {
            $g = $db->query('SELECT name FROM guilds WHERE id = '.(int)$row['guildid'].' LIMIT 1')->fetch();
            echo '<span class="hv-status rented">Guildhall</span> &middot; da guilda <b>'.bab_h($g ? $g['name'] : ('#'.(int)$row['guildid'])).'</b>';
        } else {
            echo '<span class="hv-status free">Dispon&iacute;vel</span> &middot; ningu&eacute;m comprou ainda';
        }
        echo '</span></div>';
        if ((int)$row['beds'] > 0) echo '<div class="hv-beds">Esta casa comporta at&eacute; '.(int)$row['beds'].' cama(s).</div>';
        echo '<a class="hv-back" href="'.getLink('houses').'">&lsaquo; Voltar para a lista de casas</a>';
        echo '</div>';
    }
    echo '</div>';
    return;
}

// ===== LISTA =====
$title = 'Casas';
$townId = (isset($_REQUEST['town']) && $_REQUEST['town'] !== '') ? (int)$_REQUEST['town'] : 0;
$state  = isset($_REQUEST['state']) ? (string)$_REQUEST['state'] : '';
$order  = isset($_REQUEST['order']) ? (string)$_REQUEST['order'] : '';
$type   = isset($_REQUEST['type'])  ? (string)$_REQUEST['type']  : '';
if (!in_array($state, ['','free','rented'], true)) $state = '';
if (!in_array($order, ['','size','rent'], true)) $order = '';
if (!in_array($type, ['','houses','guildhalls'], true)) $type = '';

$where = [];
if ($townId > 0) $where[] = 'h.town_id = '.$townId;
if ($state === 'free')   $where[] = '(h.owner = 0 OR h.owner IS NULL) AND (h.guildid = 0 OR h.guildid IS NULL)';
if ($state === 'rented') $where[] = '(h.owner > 0 OR h.guildid > 0)';
if ($type === 'houses')     $where[] = '(h.guildid = 0 OR h.guildid IS NULL)';
if ($type === 'guildhalls') $where[] = 'h.guildid > 0';
$wsql = $where ? ('WHERE '.implode(' AND ', $where)) : '';

$ob = 'h.name ASC';
if ($order === 'size') $ob = 'h.size DESC, h.name ASC';
elseif ($order === 'rent') $ob = 'h.rent DESC, h.name ASC';

$perPage = 80;
$page = (isset($_REQUEST['page']) && (int)$_REQUEST['page'] > 0) ? (int)$_REQUEST['page'] : 1;
$total = (int)$db->query('SELECT COUNT(*) FROM houses h '.$wsql)->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
if ($page > $pages) $page = $pages;
$offset = ($page - 1) * $perPage;

$rows = $db->query('SELECT h.id,h.name,h.size,h.rent,h.town_id,h.owner,h.guildid, p.name AS owner_name FROM houses h LEFT JOIN players p ON p.id = h.owner '.$wsql.' ORDER BY '.$ob.' LIMIT '.$perPage.' OFFSET '.$offset)->fetchAll();

$townName = $townId > 0 ? ($towns[$townId] ?? '') : '';
$sel = function($c){ return $c ? ' selected' : ''; };

echo '<div class="maac-content ho-wrap">';
echo '<div class="CaptionContainer"><div class="Text">&#127968; Casas</div></div>';
echo '<form action="'.getLink('houses').'" method="get" class="ho-search"><div class="ho-row">';
echo '<div class="ho-f"><label>Cidade</label><select name="town"><option value="">Todas</option>';
foreach ($towns as $id => $nm) { if ((int)$id > 0 && $nm !== '') echo '<option value="'.(int)$id.'"'.$sel($townId === (int)$id).'>'.bab_h($nm).'</option>'; }
echo '</select></div>';
echo '<div class="ho-f"><label>Status</label><select name="state"><option value=""'.$sel($state==='').'>Todos</option><option value="free"'.$sel($state==='free').'>Livres</option><option value="rented"'.$sel($state==='rented').'>Alugadas</option></select></div>';
echo '<div class="ho-f"><label>Ordenar</label><select name="order"><option value=""'.$sel($order==='').'>Por nome</option><option value="size"'.$sel($order==='size').'>Por tamanho</option><option value="rent"'.$sel($order==='rent').'>Por aluguel</option></select></div>';
echo '<div class="ho-f"><label>Tipo</label><select name="type"><option value=""'.$sel($type==='').'>Todos</option><option value="houses"'.$sel($type==='houses').'>Casas e flats</option><option value="guildhalls"'.$sel($type==='guildhalls').'>Guildhalls</option></select></div>';
echo '</div><div class="ho-sub"><button type="submit">Buscar</button></div></form>';
echo '<div class="ho-count">'.$total.' casa(s) encontrada(s)'.($townName ? ' em <b>'.bab_h($townName).'</b>' : '').'.</div>';

if ($rows) {
    echo '<table class="ho-t"><tr><th>Nome</th><th class="r" style="width:90px">Tamanho</th><th class="r" style="width:130px">Aluguel</th><th>Status</th><th class="r" style="width:70px"></th></tr>';
    foreach ($rows as $h) {
        $owner = (int)$h['owner']; $gid = (int)$h['guildid'];
        if ($owner > 0) {
            $onm = $h['owner_name'] ?: ('#'.$owner);
            $status = 'Alugada por <a href="'.getLink('characters').'/'.urlencode($onm).'">'.bab_h($onm).'</a>';
        } elseif ($gid > 0) {
            $status = '<span style="color:#9a3b2e;font-weight:700">Guildhall (ocupada)</span>';
        } else {
            $status = '<span style="color:#1f7a3a;font-weight:700">Livre</span>';
        }
        echo '<tr>';
        echo '<td class="ho-name">'.bab_h($h['name']).'</td>';
        echo '<td class="r">'.(int)$h['size'].' sqm</td>';
        echo '<td class="r">'.number_format((int)$h['rent'],0,'','.').' gold</td>';
        echo '<td class="ho-status">'.$status.'</td>';
        echo '<td class="r"><a class="ho-view" href="'.getLink('houses').'?name='.urlencode($h['name']).'">Ver</a></td>';
        echo '</tr>';
    }
    echo '</table>';
    if ($pages > 1) {
        $qs = function($p) use ($townId,$state,$order,$type){ $a=[]; if($townId)$a[]='town='.$townId; if($state)$a[]='state='.$state; if($order)$a[]='order='.$order; if($type)$a[]='type='.$type; $a[]='page='.$p; return '?'.implode('&',$a); };
        echo '<div class="ho-pag">';
        if ($page > 1) echo '<a href="'.getLink('houses').$qs($page-1).'">&lsaquo; Anterior</a>';
        echo '<span class="ho-pag-info">P&aacute;gina '.$page.' de '.$pages.'</span>';
        if ($page < $pages) echo '<a href="'.getLink('houses').$qs($page+1).'">Pr&oacute;xima &rsaquo;</a>';
        echo '</div>';
    }
} else {
    echo '<div class="ho-empty">Nenhuma casa encontrada com os crit&eacute;rios selecionados.</div>';
}
echo '</div>';
