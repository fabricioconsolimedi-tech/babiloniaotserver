<?php
/** BabiloniaOT — Gerenciador de Guilda estilo Rubinot (abas). Rota: index.php/gerenciar-guilda?guild=NOME
 *  Acesso: apenas o LÍDER da guilda (dono, rank nível 3).
 */
defined('MYAAC') or die('Direct access not allowed!');
global $db, $account_logged, $logged;

function gm_h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function gm_redirect($url){ header('Location: '.$url); exit; }

if (empty($logged) || !isset($account_logged) || !$account_logged || !$account_logged->isLoaded()) {
    $title='Gerenciar Guilda'; echo '<div class="maac-content" style="max-width:720px;margin:0 auto"><div class="CaptionContainer"><div class="Text">&#128737; Gerenciar Guilda</div></div><div style="background:#f6ead0;border:1px solid #9c7b3a;border-top:0;border-radius:0 0 9px 9px;padding:22px;color:#5c1f1f">Você precisa estar logado para gerenciar uma guilda. <a href="'.getLink('account/manage').'">Fazer login</a>.</div></div>'; return;
}
$accountId = (int)$account_logged->getId();

// Guild por nome
$gname = isset($_REQUEST['guild']) ? trim((string)$_REQUEST['guild']) : '';
$guild = $gname!=='' ? $db->query('SELECT * FROM guilds WHERE name = '.$db->quote($gname).' LIMIT 1')->fetch() : false;
if (!$guild) { $title='Gerenciar Guilda'; echo '<div class="maac-content" style="max-width:720px;margin:0 auto"><div class="CaptionContainer"><div class="Text">&#128737; Gerenciar Guilda</div></div><div style="background:#f6ead0;border:1px solid #9c7b3a;border-top:0;border-radius:0 0 9px 9px;padding:22px;color:#5c1f1f">Guilda não encontrada.</div></div>'; return; }
$gid = (int)$guild['id'];

// Chars da conta
$myPlayers = [];
foreach ($db->query('SELECT id,name FROM players WHERE account_id = '.$accountId) as $p) { $myPlayers[(int)$p['id']] = $p['name']; }
$myIds = array_keys($myPlayers);

// É líder? (dono da guild, ou membro da conta com rank nível 3)
$isLeader = in_array((int)$guild['ownerid'], $myIds, true);
if (!$isLeader && $myIds) {
    $r = $db->query('SELECT COUNT(*) c FROM guild_membership gm JOIN guild_ranks gr ON gr.id=gm.rank_id WHERE gm.guild_id='.$gid.' AND gr.level>=3 AND gm.player_id IN ('.implode(',',array_map('intval',$myIds)).')')->fetch();
    $isLeader = ($r && (int)$r['c']>0);
}
if (!$isLeader) { $title='Gerenciar Guilda'; echo '<div class="maac-content" style="max-width:720px;margin:0 auto"><div class="CaptionContainer"><div class="Text">&#128737; Gerenciar Guilda</div></div><div style="background:#f6ead0;border:1px solid #9c7b3a;border-top:0;border-radius:0 0 9px 9px;padding:22px;color:#5c1f1f">Apenas o <b>líder</b> pode gerenciar esta guilda.</div></div>'; return; }

$selfBase = getLink('gerenciar-guilda').'?guild='.urlencode($guild['name']);

// CSRF simples por sessão
if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }
if (empty($_SESSION['gm_csrf'])) { $_SESSION['gm_csrf'] = bin2hex(random_bytes(16)); }
$CSRF = $_SESSION['gm_csrf'];

// ---------- AÇÕES (POST) ----------
$ok=''; $err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (($_POST['csrf'] ?? '') !== $CSRF) { $err='Sessão expirada, tente de novo.'; }
    else {
        $act = $_POST['act'] ?? '';
        $tab = $_POST['tab'] ?? 'membros';
        try {
            // ranks da guild (cache)
            $ranks=[]; foreach($db->query('SELECT id,name,level FROM guild_ranks WHERE guild_id='.$gid) as $r){ $ranks[(int)$r['id']]=$r; }
            $leaderRankId=0; $memberRankId=0; $viceRankId=0;
            foreach($ranks as $r){ if((int)$r['level']>=3 && !$leaderRankId)$leaderRankId=(int)$r['id']; if((int)$r['level']==1 && !$memberRankId)$memberRankId=(int)$r['id']; if((int)$r['level']==2 && !$viceRankId)$viceRankId=(int)$r['id']; }
            if(!$memberRankId){ foreach($ranks as $r){ if((int)$r['level']<3){$memberRankId=(int)$r['id'];break;} } }

            if ($act==='set_rank') {
                $pid=(int)$_POST['player_id']; $rid=(int)$_POST['rank_id'];
                if (isset($ranks[$rid]) && $pid!==(int)$guild['ownerid']) {
                    $db->query('UPDATE guild_membership SET rank_id='.$rid.' WHERE guild_id='.$gid.' AND player_id='.$pid);
                    $ok='Cargo do membro atualizado.';
                } else { $err='Não é possível alterar esse membro.'; }
            }
            elseif ($act==='kick') {
                $pid=(int)$_POST['player_id'];
                if ($pid!==(int)$guild['ownerid']) { $db->query('DELETE FROM guild_membership WHERE guild_id='.$gid.' AND player_id='.$pid); $ok='Membro removido da guilda.'; }
                else { $err='O líder não pode ser removido. Passe a liderança antes.'; }
            }
            elseif ($act==='invite') {
                $pname=trim((string)($_POST['player_name']??''));
                $pl=$pname!==''?$db->query('SELECT id FROM players WHERE name='.$db->quote($pname).' LIMIT 1')->fetch():false;
                if(!$pl){ $err='Personagem não encontrado.'; }
                else {
                    $pid=(int)$pl['id'];
                    $inGuild=$db->query('SELECT COUNT(*) c FROM guild_membership WHERE player_id='.$pid)->fetch();
                    $already=$db->query('SELECT COUNT(*) c FROM guild_invites WHERE player_id='.$pid.' AND guild_id='.$gid)->fetch();
                    if((int)$inGuild['c']>0){ $err='Esse personagem já está em uma guilda.'; }
                    elseif((int)$already['c']>0){ $err='Esse personagem já foi convidado.'; }
                    else { $db->query('INSERT INTO guild_invites (player_id,guild_id,date) VALUES ('.$pid.','.$gid.',UNIX_TIMESTAMP())'); $ok='Convite enviado para '.gm_h($pname).'.'; }
                    $tab='convidar';
                }
            }
            elseif ($act==='cancel_invite') {
                $pid=(int)$_POST['player_id']; $db->query('DELETE FROM guild_invites WHERE guild_id='.$gid.' AND player_id='.$pid); $ok='Convite cancelado.'; $tab='convidar';
            }
            elseif ($act==='add_rank') {
                $rn=trim((string)($_POST['rank_name']??'')); $lv=(int)($_POST['rank_level']??1);
                if($rn==='' ){ $err='Informe o nome do cargo.'; } elseif(!in_array($lv,[1,2,3],true)){ $err='Nível inválido.'; }
                else { $db->query('INSERT INTO guild_ranks (guild_id,name,level) VALUES ('.$gid.','.$db->quote($rn).','.$lv.')'); $ok='Cargo "'.gm_h($rn).'" criado.'; }
                $tab='cargos';
            }
            elseif ($act==='rename_rank') {
                $rid=(int)$_POST['rank_id']; $rn=trim((string)($_POST['rank_name']??''));
                if(isset($ranks[$rid]) && $rn!==''){ $db->query('UPDATE guild_ranks SET name='.$db->quote($rn).' WHERE id='.$rid.' AND guild_id='.$gid); $ok='Cargo renomeado.'; }
                $tab='cargos';
            }
            elseif ($act==='delete_rank') {
                $rid=(int)$_POST['rank_id'];
                if(isset($ranks[$rid])){
                    if((int)$ranks[$rid]['level']>=3){ $err='Não dá pra excluir o cargo de líder.'; }
                    elseif(count($ranks)<=1){ $err='A guilda precisa ter pelo menos um cargo.'; }
                    else {
                        $fallback=$memberRankId && $memberRankId!=$rid ? $memberRankId : 0;
                        if(!$fallback){ foreach($ranks as $rr){ if((int)$rr['id']!=$rid){ $fallback=(int)$rr['id']; break; } } }
                        $db->query('UPDATE guild_membership SET rank_id='.$fallback.' WHERE guild_id='.$gid.' AND rank_id='.$rid);
                        $db->query('DELETE FROM guild_ranks WHERE id='.$rid.' AND guild_id='.$gid);
                        $ok='Cargo excluído. Membros movidos para outro cargo.';
                    }
                }
                $tab='cargos';
            }
            elseif ($act==='set_desc') {
                $d=substr(trim((string)($_POST['description']??'')),0,5000);
                $db->query('UPDATE guilds SET description='.$db->quote($d).' WHERE id='.$gid); $ok='Descrição atualizada.'; $tab='config';
            }
            elseif ($act==='set_motd') {
                $m=substr(trim((string)($_POST['motd']??'')),0,255);
                $db->query('UPDATE guilds SET motd='.$db->quote($m).' WHERE id='.$gid); $ok='MOTD atualizado.'; $tab='config';
            }
            elseif ($act==='pass_leadership') {
                $pid=(int)$_POST['player_id'];
                $isMember=$db->query('SELECT COUNT(*) c FROM guild_membership WHERE guild_id='.$gid.' AND player_id='.$pid)->fetch();
                if($pid===(int)$guild['ownerid']){ $err='Esse já é o líder.'; }
                elseif(!$isMember || (int)$isMember['c']===0){ $err='O novo líder precisa ser membro da guilda.'; }
                elseif(!$leaderRankId){ $err='A guilda não tem cargo de líder.'; }
                else {
                    $old=(int)$guild['ownerid'];
                    $db->query('UPDATE guilds SET ownerid='.$pid.' WHERE id='.$gid);
                    $db->query('UPDATE guild_membership SET rank_id='.$leaderRankId.' WHERE guild_id='.$gid.' AND player_id='.$pid);
                    $demote=$viceRankId?:$memberRankId; if($demote) $db->query('UPDATE guild_membership SET rank_id='.$demote.' WHERE guild_id='.$gid.' AND player_id='.$old);
                    $ok='Liderança passada com sucesso.';
                    gm_redirect(getLink('guilds').'/'.urlencode($guild['name']));
                }
                $tab='config';
            }
            elseif ($act==='delete_guild') {
                if (trim((string)($_POST['confirm']??''))!==$guild['name']) { $err='Digite o nome exato da guilda para confirmar a exclusão.'; $tab='config'; }
                else {
                    $db->query('DELETE FROM guild_invites WHERE guild_id='.$gid);
                    $db->query('DELETE FROM guild_membership WHERE guild_id='.$gid);
                    $db->query('DELETE FROM guild_ranks WHERE guild_id='.$gid);
                    $db->query('DELETE FROM guilds WHERE id='.$gid);
                    gm_redirect(getLink('guilds'));
                }
            }
        } catch (\Throwable $e) { $err='Erro ao processar: '.$e->getMessage(); }
        if ($err==='') { gm_redirect($selfBase.'&tab='.$tab.'&ok='.urlencode($ok)); }
    }
}
if (isset($_GET['ok']) && $_GET['ok']!=='') $ok=$_GET['ok'];
$activeTab = $_GET['tab'] ?? 'membros';

// ---------- DADOS P/ RENDER ----------
$vocNames = config('vocations'); if(!is_array($vocNames)) $vocNames=[];
$ranks=[]; foreach($db->query('SELECT id,name,level FROM guild_ranks WHERE guild_id='.$gid.' ORDER BY level DESC, id') as $r){ $ranks[(int)$r['id']]=$r; }
$members=$db->query('SELECT gm.player_id, gm.rank_id, gm.nick, p.name, p.level, p.vocation FROM guild_membership gm JOIN players p ON p.id=gm.player_id LEFT JOIN guild_ranks gr ON gr.id=gm.rank_id WHERE gm.guild_id='.$gid.' ORDER BY gr.level DESC, p.name ASC')->fetchAll();
$onlineIds=[]; foreach($db->query('SELECT player_id FROM players_online') as $o){ $onlineIds[(int)$o['player_id']]=true; }
$invites=$db->query('SELECT gi.player_id, p.name, gi.date FROM guild_invites gi JOIN players p ON p.id=gi.player_id WHERE gi.guild_id='.$gid.' ORDER BY gi.date DESC')->fetchAll();
$t = fn($tab)=>$activeTab===$tab?' active':'';
?>
<style>
.gm-wrap{max-width:900px;margin:0 auto}
.gm-top{background:linear-gradient(#f6ead0,#ead6ac);border:1px solid #9c7b3a;border-top:0;padding:16px;display:flex;align-items:center;gap:14px;flex-wrap:wrap}
.gm-logo{width:60px;height:60px;border-radius:9px;border:1px solid #c9ac6e;background:#efe4c6;object-fit:contain}
.gm-tt{flex:1;min-width:200px}
.gm-tt h2{font-family:'Cinzel',Georgia,serif;color:#7a5a1a;margin:0;font-size:22px}
.gm-tt .sub{color:#5a4420;font-size:13px;margin-top:2px}
.gm-badge{background:#2c6aa0;color:#fff;font-weight:700;font-size:12px;padding:6px 12px;border-radius:7px}
.gm-tabs{display:flex;gap:4px;background:#dcc191;border:1px solid #c9ac6e;border-top:0;padding:8px 8px 0;flex-wrap:wrap}
.gm-tab{background:transparent;border:1px solid transparent;border-bottom:0;color:#5a3f12;font-weight:700;font-size:13px;padding:10px 18px;border-radius:8px 8px 0 0;cursor:pointer;text-decoration:none;display:inline-flex;gap:7px;align-items:center}
.gm-tab.active{background:#f3ead2;border-color:#c9ac6e;color:#234a74}
.gm-panel{background:#f3ead2;border:1px solid #c9ac6e;border-top:0;border-radius:0 0 9px 9px;padding:18px}
.gm-sec{margin:0 0 18px}
.gm-sec h3{font-family:'Cinzel',Georgia,serif;color:#5a3f12;font-size:16px;margin:0 0 10px;border-bottom:1px solid #d9c38f;padding-bottom:6px}
.gm-t{width:100%;border-collapse:collapse;background:#fbf6e9;border:1px solid #c9ac6e;border-radius:8px;overflow:hidden}
.gm-t th{background:#dcc191;color:#5a3f12;text-align:left;font-weight:700;text-transform:uppercase;font-size:11.5px;letter-spacing:.3px;padding:9px 12px}
.gm-t td{padding:8px 12px;border-top:1px solid #e6d7af;color:#3a2c12;font-size:13px;vertical-align:middle}
.gm-t tr:nth-child(even) td{background:#efe4c6}
.gm-t a{color:#2c6aa0;font-weight:700;text-decoration:none}
.gm-on{color:#1f7a3a;font-weight:700}.gm-off{color:#9a3b2e;font-weight:700}
.gm-crown{color:#caa23f}
.gm-inp,.gm-sel,.gm-area{padding:8px 11px;border:1px solid #c9ac6e;border-radius:6px;background:#fbf6e9;color:#3a2c12;font-family:var(--body);font-size:13.5px}
.gm-area{width:100%;min-height:80px;resize:vertical}
.gm-btn{background:linear-gradient(#5a92c8,#3d6fa6);border:1px solid #2c537d;color:#fff;font-weight:bold;padding:9px 18px;border-radius:7px;cursor:pointer;font-family:var(--body);font-size:13px}
.gm-btn.sm{padding:5px 11px;font-size:12px}
.gm-btn.danger{background:linear-gradient(#c0564a,#9a3b2e);border-color:#7a2b22}
.gm-btn.ghost{background:linear-gradient(#e7c472,#b58a3a);border-color:#8a661f;color:#4a3410}
.gm-row{display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;margin-bottom:10px}
.gm-row label{display:block;color:#5a3f12;font-weight:700;font-size:12px;margin-bottom:4px}
.gm-msg{padding:11px 14px;border-radius:7px;margin:0 0 14px;font-size:13.5px}
.gm-ok{background:#1f5c2f;color:#eaffea}.gm-er{background:#5c1f1f;color:#ffeaea}
.gm-note{color:#8a6f3f;font-size:12px;margin-top:4px}
.gm-danger-box{border:1px solid #c0564a;background:#faeceb;border-radius:8px;padding:14px;margin-top:10px}
</style>
<div class="maac-content gm-wrap">
  <div class="CaptionContainer"><div class="Text">&#9881; Gerenciar <?php echo gm_h($guild['name']); ?></div></div>
  <div class="gm-top">
    <img class="gm-logo" src="<?php echo constant('GUILD_IMAGES_DIR').gm_h($guild['logo_name']?:'default.gif'); ?>" alt="" onerror="this.style.visibility='hidden'">
    <div class="gm-tt"><h2><?php echo gm_h($guild['name']); ?></h2><div class="sub"><?php echo count($members); ?> membro(s) &middot; <?php echo count($ranks); ?> cargo(s)</div></div>
    <span class="gm-badge">Você: Líder</span>
  </div>

  <div class="gm-tabs">
    <a class="gm-tab<?php echo $t('membros'); ?>" href="<?php echo $selfBase; ?>&tab=membros">&#128101; Membros</a>
    <a class="gm-tab<?php echo $t('convidar'); ?>" href="<?php echo $selfBase; ?>&tab=convidar">&#10133; Convidar</a>
    <a class="gm-tab<?php echo $t('cargos'); ?>" href="<?php echo $selfBase; ?>&tab=cargos">&#128081; Cargos</a>
    <a class="gm-tab<?php echo $t('config'); ?>" href="<?php echo $selfBase; ?>&tab=config">&#9881; Configurações</a>
  </div>

  <div class="gm-panel">
    <?php if($ok): ?><div class="gm-msg gm-ok"><?php echo gm_h($ok); ?></div><?php endif; ?>
    <?php if($err): ?><div class="gm-msg gm-er"><?php echo gm_h($err); ?></div><?php endif; ?>

    <?php if($activeTab==='membros'): ?>
      <div class="gm-sec"><h3>Membros da guilda (<?php echo count($members); ?>)</h3>
        <table class="gm-t">
          <tr><th>Personagem</th><th style="width:170px">Cargo</th><th style="width:60px">Nível</th><th style="width:150px">Vocação</th><th style="width:80px">Status</th><th style="width:120px">Ações</th></tr>
          <?php foreach($members as $m): $pid=(int)$m['player_id']; $isOwner=$pid===(int)$guild['ownerid']; $on=isset($onlineIds[$pid]); ?>
          <tr>
            <td><a href="<?php echo getLink('characters').'/'.urlencode($m['name']); ?>"><?php echo gm_h($m['name']); ?></a> <?php if($isOwner) echo '<span class="gm-crown" title="Líder">&#128081;</span>'; ?></td>
            <td>
              <?php if($isOwner): ?><b>Líder</b><?php else: ?>
              <form method="post" action="<?php echo $selfBase; ?>" style="margin:0;display:flex;gap:6px">
                <input type="hidden" name="csrf" value="<?php echo $CSRF; ?>"><input type="hidden" name="act" value="set_rank"><input type="hidden" name="tab" value="membros"><input type="hidden" name="player_id" value="<?php echo $pid; ?>">
                <select class="gm-sel" name="rank_id" onchange="this.form.submit()">
                  <?php foreach($ranks as $r): if((int)$r['level']>=3) continue; ?><option value="<?php echo (int)$r['id']; ?>"<?php echo (int)$m['rank_id']===(int)$r['id']?' selected':''; ?>><?php echo gm_h($r['name']); ?></option><?php endforeach; ?>
                </select>
              </form>
              <?php endif; ?>
            </td>
            <td><?php echo (int)$m['level']; ?></td>
            <td><?php echo gm_h($vocNames[(int)$m['vocation']]??'—'); ?></td>
            <td class="<?php echo $on?'gm-on':'gm-off'; ?>"><?php echo $on?'Online':'Offline'; ?></td>
            <td>
              <?php if(!$isOwner): ?>
              <form method="post" action="<?php echo $selfBase; ?>" style="margin:0" onsubmit="return confirm('Remover <?php echo gm_h(addslashes($m['name'])); ?> da guilda?')">
                <input type="hidden" name="csrf" value="<?php echo $CSRF; ?>"><input type="hidden" name="act" value="kick"><input type="hidden" name="tab" value="membros"><input type="hidden" name="player_id" value="<?php echo $pid; ?>">
                <button class="gm-btn danger sm" type="submit">Remover</button>
              </form>
              <?php else: ?><span class="gm-note">—</span><?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>

    <?php elseif($activeTab==='convidar'): ?>
      <div class="gm-sec"><h3>Convidar personagem</h3>
        <form method="post" action="<?php echo $selfBase; ?>" class="gm-row">
          <input type="hidden" name="csrf" value="<?php echo $CSRF; ?>"><input type="hidden" name="act" value="invite"><input type="hidden" name="tab" value="convidar">
          <div><label>Nome do personagem</label><input class="gm-inp" type="text" name="player_name" placeholder="Nome exato do char" style="width:260px"></div>
          <button class="gm-btn" type="submit">Enviar convite</button>
        </form>
        <p class="gm-note">O personagem precisa existir, não estar em outra guilda e aceitar o convite no jogo/site.</p>
      </div>
      <div class="gm-sec"><h3>Convites pendentes (<?php echo count($invites); ?>)</h3>
        <?php if($invites): ?>
        <table class="gm-t"><tr><th>Personagem</th><th style="width:160px">Enviado em</th><th style="width:120px">Ações</th></tr>
          <?php foreach($invites as $iv): ?>
          <tr><td><?php echo gm_h($iv['name']); ?></td><td><?php echo $iv['date']?date('d/m/Y H:i',(int)$iv['date']):'—'; ?></td>
            <td><form method="post" action="<?php echo $selfBase; ?>" style="margin:0"><input type="hidden" name="csrf" value="<?php echo $CSRF; ?>"><input type="hidden" name="act" value="cancel_invite"><input type="hidden" name="player_id" value="<?php echo (int)$iv['player_id']; ?>"><button class="gm-btn ghost sm" type="submit">Cancelar</button></form></td></tr>
          <?php endforeach; ?>
        </table>
        <?php else: ?><p class="gm-note">Nenhum convite pendente.</p><?php endif; ?>
      </div>

    <?php elseif($activeTab==='cargos'): ?>
      <div class="gm-sec"><h3>Adicionar cargo</h3>
        <form method="post" action="<?php echo $selfBase; ?>" class="gm-row">
          <input type="hidden" name="csrf" value="<?php echo $CSRF; ?>"><input type="hidden" name="act" value="add_rank"><input type="hidden" name="tab" value="cargos">
          <div><label>Nome do cargo</label><input class="gm-inp" type="text" name="rank_name" placeholder="Ex.: Recruta" style="width:200px"></div>
          <div><label>Nível</label><select class="gm-sel" name="rank_level"><option value="1">Membro (1)</option><option value="2">Vice (2)</option><option value="3">Líder (3)</option></select></div>
          <button class="gm-btn" type="submit">Adicionar</button>
        </form>
      </div>
      <div class="gm-sec"><h3>Cargos da guilda</h3>
        <table class="gm-t"><tr><th>Nome</th><th style="width:120px">Nível</th><th style="width:220px">Ações</th></tr>
          <?php foreach($ranks as $r): $lvtxt=['1'=>'Membro','2'=>'Vice','3'=>'Líder'][(string)$r['level']]??$r['level']; ?>
          <tr>
            <td><form method="post" action="<?php echo $selfBase; ?>" style="margin:0;display:flex;gap:6px"><input type="hidden" name="csrf" value="<?php echo $CSRF; ?>"><input type="hidden" name="act" value="rename_rank"><input type="hidden" name="tab" value="cargos"><input type="hidden" name="rank_id" value="<?php echo (int)$r['id']; ?>"><input class="gm-inp" type="text" name="rank_name" value="<?php echo gm_h($r['name']); ?>" style="width:180px"><button class="gm-btn sm" type="submit">Salvar</button></form></td>
            <td><b><?php echo gm_h($lvtxt); ?> (<?php echo (int)$r['level']; ?>)</b></td>
            <td><?php if((int)$r['level']<3 && count($ranks)>1): ?>
              <form method="post" action="<?php echo $selfBase; ?>" style="margin:0" onsubmit="return confirm('Excluir o cargo <?php echo gm_h(addslashes($r['name'])); ?>? Os membros irão para outro cargo.')"><input type="hidden" name="csrf" value="<?php echo $CSRF; ?>"><input type="hidden" name="act" value="delete_rank"><input type="hidden" name="tab" value="cargos"><input type="hidden" name="rank_id" value="<?php echo (int)$r['id']; ?>"><button class="gm-btn danger sm" type="submit">Excluir</button></form>
            <?php else: ?><span class="gm-note">cargo de líder</span><?php endif; ?></td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>

    <?php else: ?>
      <div class="gm-sec"><h3>Descrição</h3>
        <form method="post" action="<?php echo $selfBase; ?>">
          <input type="hidden" name="csrf" value="<?php echo $CSRF; ?>"><input type="hidden" name="act" value="set_desc"><input type="hidden" name="tab" value="config">
          <textarea class="gm-area" name="description" maxlength="5000"><?php echo gm_h($guild['description']); ?></textarea>
          <div style="margin-top:8px"><button class="gm-btn" type="submit">Salvar descrição</button></div>
        </form>
      </div>
      <div class="gm-sec"><h3>MOTD (mensagem do dia)</h3>
        <form method="post" action="<?php echo $selfBase; ?>" class="gm-row">
          <input type="hidden" name="csrf" value="<?php echo $CSRF; ?>"><input type="hidden" name="act" value="set_motd"><input type="hidden" name="tab" value="config">
          <div style="flex:1"><input class="gm-inp" type="text" name="motd" maxlength="255" value="<?php echo gm_h($guild['motd']); ?>" style="width:100%"></div>
          <button class="gm-btn" type="submit">Salvar MOTD</button>
        </form>
      </div>
      <div class="gm-sec"><h3>Logo da guilda</h3>
        <p class="gm-note">Upload de logo personalizado estará disponível em breve. (Hoje usa o logo padrão.)</p>
      </div>
      <div class="gm-sec"><h3>Passar liderança</h3>
        <form method="post" action="<?php echo $selfBase; ?>" class="gm-row" onsubmit="return confirm('Passar a liderança? Você deixará de ser o líder.')">
          <input type="hidden" name="csrf" value="<?php echo $CSRF; ?>"><input type="hidden" name="act" value="pass_leadership"><input type="hidden" name="tab" value="config">
          <div><label>Novo líder</label><select class="gm-sel" name="player_id" style="min-width:220px">
            <?php foreach($members as $m): if((int)$m['player_id']===(int)$guild['ownerid']) continue; ?><option value="<?php echo (int)$m['player_id']; ?>"><?php echo gm_h($m['name']); ?></option><?php endforeach; ?>
          </select></div>
          <button class="gm-btn ghost" type="submit">Passar liderança</button>
        </form>
      </div>
      <div class="gm-sec"><h3 style="color:#9a3b2e">Zona de perigo</h3>
        <div class="gm-danger-box">
          <b>Deletar a guilda</b> — remove a guilda, todos os cargos e membros. <b>Não tem volta.</b>
          <form method="post" action="<?php echo $selfBase; ?>" class="gm-row" style="margin-top:10px" onsubmit="return confirm('Deletar a guilda DEFINITIVAMENTE?')">
            <input type="hidden" name="csrf" value="<?php echo $CSRF; ?>"><input type="hidden" name="act" value="delete_guild"><input type="hidden" name="tab" value="config">
            <div><label>Digite o nome da guilda para confirmar</label><input class="gm-inp" type="text" name="confirm" placeholder="<?php echo gm_h($guild['name']); ?>" style="width:220px"></div>
            <button class="gm-btn danger" type="submit">Deletar guilda</button>
          </form>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <div style="margin-top:12px"><a href="<?php echo getLink('guilds').'/'.urlencode($guild['name']); ?>" style="color:#2c6aa0;font-weight:600">&lsaquo; Voltar para a guilda</a></div>
</div>
