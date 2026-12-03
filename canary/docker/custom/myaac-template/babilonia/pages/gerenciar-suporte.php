<?php
/** BabiloniaOT — Gestão de Suporte (STAFF). Rota: gerenciar-suporte
 *  Lista todos os tickets e denúncias; responder/fechar ticket, resolver/reabrir denúncia. */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Gestão de Suporte';
global $db;

function bc_box($t){ return '<div class="maac-content" style="max-width:720px;margin:0 auto"><div class="CaptionContainer"><div class="Text">Gestão de Suporte</div></div><div style="background:#f3ead2;border:1px solid #c9ac6e;border-top:0;padding:20px;text-align:center;color:#6a5633">'.$t.'</div></div>'; }

if (!$logged || !$account_logged || !$account_logged->isLoaded()) {
    echo bc_box('Área restrita à equipe. <a href="'.BASE_URL.'index.php/account/manage">Entrar</a>.'); return;
}
$accountId = (int)$account_logged->getId();

// Acesso: admin() do MyAAC OU conta com personagem de grupo >= 3 (staff)
$isStaff = (function_exists('admin') && admin());
if (!$isStaff) {
    try { $isStaff = ((int)$db->query('SELECT COALESCE(MAX(`group_id`),0) FROM `players` WHERE `account_id` = '.$accountId.';')->fetchColumn()) >= 3; } catch (\Throwable $e) {}
}
if (!$isStaff) { echo bc_box('Acesso restrito à equipe do BabiloniaOT.'); return; }

// Garante colunas de resposta nos tickets (MariaDB 11.4)
try {
    $db->query('ALTER TABLE `babilonia_tickets` ADD COLUMN IF NOT EXISTS `admin_reply` TEXT NULL, ADD COLUMN IF NOT EXISTS `admin_id` INT NULL, ADD COLUMN IF NOT EXISTS `replied_at` DATETIME NULL;');
} catch (\Throwable $e) {}

$msg=''; $msgType='ok';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrfProtect();
    $action = $_POST['action'] ?? '';
    if ($action==='reply_ticket') {
        $id=(int)($_POST['id']??0); $reply=trim((string)($_POST['reply']??'')); $close=isset($_POST['close']);
        $status = $close ? 'fechado' : 'respondido';
        if ($id>0 && $reply!=='') {
            $db->query('UPDATE `babilonia_tickets` SET `admin_reply`='.$db->quote($reply).', `admin_id`='.$accountId.', `replied_at`=NOW(), `status`='.$db->quote($status).' WHERE `id`='.$id.';');
            $msg='Ticket #'.$id.' '.($close?'respondido e fechado.':'respondido.');
        } else { $msg='Escreva uma resposta.'; $msgType='err'; }
    } elseif ($action==='close_ticket') {
        $id=(int)($_POST['id']??0);
        if ($id>0){ $db->query('UPDATE `babilonia_tickets` SET `status`=\'fechado\' WHERE `id`='.$id.';'); $msg='Ticket #'.$id.' fechado.'; }
    } elseif ($action==='reopen_ticket') {
        $id=(int)($_POST['id']??0);
        if ($id>0){ $db->query('UPDATE `babilonia_tickets` SET `status`=\'aberto\' WHERE `id`='.$id.';'); $msg='Ticket #'.$id.' reaberto.'; }
    } elseif ($action==='toggle_report') {
        $id=(int)($_POST['id']??0); $to=($_POST['to']??'')==='resolvido'?'resolvido':'pendente';
        if ($id>0){ $db->query('UPDATE `babilonia_reports` SET `status`='.$db->quote($to).' WHERE `id`='.$id.';'); $msg='Denúncia #'.$id.' marcada como '.$to.'.'; }
    }
}

$charName = 'SELECT `name` FROM `players` WHERE `account_id` = %d ORDER BY `id` ASC LIMIT 1';
$tickets = $db->query('SELECT * FROM `babilonia_tickets` ORDER BY (`status`=\'aberto\') DESC, `id` DESC LIMIT 200')->fetchAll();
$reports = $db->query('SELECT * FROM `babilonia_reports` ORDER BY (`status`=\'pendente\') DESC, `id` DESC LIMIT 200')->fetchAll();
function bc_charname($db,$aid){ try{ $n=$db->query('SELECT `name` FROM `players` WHERE `account_id`='.(int)$aid.' ORDER BY `id` ASC LIMIT 1;')->fetchColumn(); return $n?:('conta #'.(int)$aid); }catch(\Throwable $e){ return 'conta #'.(int)$aid; } }
$tOpen = count(array_filter($tickets, fn($t)=>$t['status']==='aberto'));
$rOpen = count(array_filter($reports, fn($r)=>$r['status']==='pendente'));
?>
<style>
.gs-wrap{max-width:980px;margin:0 auto}
.gs-tabs{display:flex;gap:26px;border-bottom:2px solid #c9ac6e;margin:0 0 4px;padding:0 2px}
.gs-tabs a{padding:9px 2px;color:#8a6f3f;font-weight:700;cursor:pointer;border-bottom:4px solid transparent;margin-bottom:-2px;font-family:'Cinzel',Georgia,serif;font-size:17px}
.gs-tabs a.active{color:#b8923d;border-bottom-color:#caa23f}
.gs-tabs .cnt{display:inline-block;min-width:18px;height:18px;line-height:18px;text-align:center;background:#b5651d;color:#fff;border-radius:9px;font-size:11px;margin-left:5px;font-family:var(--body);padding:0 5px}
.gs-body{background:linear-gradient(#f6ead0,#ead6ac);border:1px solid #9c7b3a;border-top:0;border-radius:0 0 9px 9px;padding:16px}
.gs-msg{padding:10px 14px;border-radius:7px;margin:0 0 14px;font-weight:bold}
.gs-msg.ok{background:#1f5c2e;color:#eafff0}.gs-msg.err{background:#5c1f1f;color:#ffeaea}
.gs-card{background:#f3ead2;border:1px solid #c9ac6e;border-radius:9px;margin:0 0 12px;overflow:hidden}
.gs-ch{display:flex;justify-content:space-between;align-items:center;gap:10px;background:#efe4c6;padding:10px 14px;border-bottom:1px solid #e6d7af;flex-wrap:wrap}
.gs-ch .subj{font-weight:700;color:#3a2c12}
.gs-ch .meta{color:#6a5633;font-size:12px}
.gs-badge{font-size:11px;font-weight:700;color:#fff;padding:2px 9px;border-radius:9px;text-transform:uppercase}
.gs-b-open{background:#b5651d}.gs-b-resp{background:#2c6aa0}.gs-b-closed{background:#6a5633}
.gs-b-pend{background:#b5651d}.gs-b-res{background:#1f7a3a}
.gs-msgtxt{padding:12px 14px;color:#3a2c12;font-size:13.5px;line-height:1.55;white-space:pre-wrap}
.gs-reply{padding:0 14px 14px}
.gs-reply textarea{width:100%;padding:9px 11px;border:1px solid #c9ac6e;border-radius:7px;background:#fffdf6;color:#3a2c12;box-sizing:border-box;font-family:var(--body);font-size:13px}
.gs-prev{background:#eef5ff;border-left:3px solid #2c6aa0;padding:8px 12px;margin:0 14px 12px;color:#234a74;font-size:13px;white-space:pre-wrap}
.gs-actions{display:flex;gap:8px;flex-wrap:wrap;margin-top:8px}
.gs-btn{border:0;border-radius:7px;padding:8px 16px;font-weight:bold;cursor:pointer;font-size:12.5px;color:#fff}
.gs-btn.blue{background:linear-gradient(#5a92c8,#3d6fa6)}.gs-btn.green{background:linear-gradient(#4aa05a,#2f7a42)}
.gs-btn.gray{background:linear-gradient(#9a855a,#6a5633)}
.gs-t{width:100%;border-collapse:collapse}
.gs-t th{background:#dcc191;color:#5a3f12;text-align:left;font-weight:700;text-transform:uppercase;font-size:12px;padding:10px 12px}
.gs-t td{padding:9px 12px;border-top:1px solid #e6d7af;color:#3a2c12;font-size:13.5px;vertical-align:middle}
.gs-empty{padding:22px;text-align:center;color:#8a6f3f}
</style>
<div class="maac-content gs-wrap">
  <div class="CaptionContainer"><div class="Text">&#128737; Gestão de Suporte</div></div>
  <div class="gs-body">
    <?php if($msg): ?><div class="gs-msg <?php echo $msgType;?>"><?php echo htmlspecialchars($msg);?></div><?php endif; ?>
    <div class="gs-tabs">
      <a class="active" data-tab="tickets">Tickets<?php if($tOpen):?><span class="cnt"><?php echo $tOpen;?></span><?php endif;?></a>
      <a data-tab="reports">Denúncias<?php if($rOpen):?><span class="cnt"><?php echo $rOpen;?></span><?php endif;?></a>
    </div>

    <!-- TICKETS -->
    <div id="gs-tickets" style="margin-top:14px">
      <?php if(!$tickets): ?><div class="gs-empty">Nenhum ticket.</div><?php else: foreach($tickets as $t): $st=$t['status']; ?>
      <div class="gs-card">
        <div class="gs-ch">
          <span class="subj">#<?php echo (int)$t['id'];?> · <?php echo htmlspecialchars($t['subject']);?></span>
          <span class="meta"><?php echo htmlspecialchars(bc_charname($db,$t['account_id']));?> · <?php echo htmlspecialchars($t['created']??'');?></span>
          <span class="gs-badge <?php echo $st==='aberto'?'gs-b-open':($st==='fechado'?'gs-b-closed':'gs-b-resp');?>"><?php echo htmlspecialchars($st);?></span>
        </div>
        <div class="gs-msgtxt"><?php echo htmlspecialchars($t['message']);?></div>
        <?php if(!empty($t['admin_reply'])): ?><div class="gs-prev"><b>Resposta da equipe:</b><br><?php echo htmlspecialchars($t['admin_reply']);?></div><?php endif; ?>
        <div class="gs-reply">
          <form method="post" action="<?php echo BASE_URL;?>index.php/gerenciar-suporte">
            <?php echo csrf();?>
            <input type="hidden" name="action" value="reply_ticket"><input type="hidden" name="id" value="<?php echo (int)$t['id'];?>">
            <textarea name="reply" rows="3" maxlength="2000" placeholder="Responder ao jogador..."><?php echo htmlspecialchars($t['admin_reply']??'');?></textarea>
            <div class="gs-actions">
              <button class="gs-btn blue" type="submit">Responder</button>
              <button class="gs-btn green" type="submit" name="close" value="1">Responder e fechar</button>
            </div>
          </form>
          <div class="gs-actions">
            <?php if($st!=='fechado'): ?>
            <form method="post" action="<?php echo BASE_URL;?>index.php/gerenciar-suporte"><?php echo csrf();?><input type="hidden" name="action" value="close_ticket"><input type="hidden" name="id" value="<?php echo (int)$t['id'];?>"><button class="gs-btn gray" type="submit">Fechar sem responder</button></form>
            <?php else: ?>
            <form method="post" action="<?php echo BASE_URL;?>index.php/gerenciar-suporte"><?php echo csrf();?><input type="hidden" name="action" value="reopen_ticket"><input type="hidden" name="id" value="<?php echo (int)$t['id'];?>"><button class="gs-btn gray" type="submit">Reabrir</button></form>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; endif; ?>
    </div>

    <!-- DENÚNCIAS -->
    <div id="gs-reports" style="margin-top:14px;display:none">
      <?php if(!$reports): ?><div class="gs-empty">Nenhuma denúncia.</div><?php else: ?>
      <div class="gs-card"><table class="gs-t">
        <tr><th>#</th><th>Denunciado</th><th>Motivo</th><th>Por</th><th>Data</th><th>Status</th><th></th></tr>
        <?php foreach($reports as $r): $rs=$r['status']; ?>
        <tr>
          <td><?php echo (int)$r['id'];?></td>
          <td><b><?php echo htmlspecialchars($r['reported_name']);?></b></td>
          <td><?php echo htmlspecialchars($r['reason']);?></td>
          <td><?php echo htmlspecialchars(bc_charname($db,$r['account_id']));?></td>
          <td style="white-space:nowrap"><?php echo htmlspecialchars($r['created']??'');?></td>
          <td><span class="gs-badge <?php echo $rs==='resolvido'?'gs-b-res':'gs-b-pend';?>"><?php echo htmlspecialchars($rs);?></span></td>
          <td>
            <form method="post" action="<?php echo BASE_URL;?>index.php/gerenciar-suporte"><?php echo csrf();?>
              <input type="hidden" name="action" value="toggle_report"><input type="hidden" name="id" value="<?php echo (int)$r['id'];?>">
              <input type="hidden" name="to" value="<?php echo $rs==='resolvido'?'pendente':'resolvido';?>">
              <button class="gs-btn <?php echo $rs==='resolvido'?'gray':'green';?>" type="submit"><?php echo $rs==='resolvido'?'Reabrir':'Resolver';?></button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </table></div>
      <?php endif; ?>
    </div>
  </div>
</div>
<script>
(function(){
  document.querySelectorAll('.gs-tabs a').forEach(function(t){
    t.addEventListener('click',function(){
      document.querySelectorAll('.gs-tabs a').forEach(x=>x.classList.remove('active')); t.classList.add('active');
      var v=t.getAttribute('data-tab');
      document.getElementById('gs-tickets').style.display=v==='tickets'?'':'none';
      document.getElementById('gs-reports').style.display=v==='reports'?'':'none';
    });
  });
})();
</script>
