<?php
/** BabiloniaOT — endpoint JSON de lealdade real. Rota: /loyalty-info?char=NOME
 *  Retorna {points, title} do sistema babilonia_loyalty (pontos por mes de VIP).
 */
defined('MYAAC') or die('Direct access not allowed!');
global $db;

while (ob_get_level() > 0) { @ob_end_clean(); }
header('Content-Type: application/json; charset=utf-8');

$char = isset($_GET['char']) ? trim((string)$_GET['char']) : '';
$out = ['points' => 0, 'title' => 'Scout of Babilonia'];

if ($char !== '') {
    try {
        $r = $db->query('SELECT account_id FROM players WHERE name = '.$db->quote($char).' LIMIT 1')->fetch();
        if ($r) {
            $aid = (int)$r['account_id'];
            $pts = 0;
            try {
                $lr = $db->query('SELECT points FROM babilonia_loyalty WHERE account_id = '.$aid.' LIMIT 1')->fetch();
                if ($lr) { $pts = (int)$lr['points']; }
            } catch (\Throwable $e) {}
            $out['points'] = $pts;
            $tiers = [[70,'Enlightened'],[56,'Savant'],[42,'Sage'],[30,'Guardian'],[21,'Keeper'],[15,'Warrior'],[9,'Squire'],[6,'Warden'],[3,'Steward'],[1,'Sentinel'],[0,'Scout']];
            foreach ($tiers as $t) { if ($pts >= $t[0]) { $out['title'] = $t[1].' of Babilonia'; break; } }
        }
    } catch (\Throwable $e) {}
}

echo json_encode($out);
exit;
