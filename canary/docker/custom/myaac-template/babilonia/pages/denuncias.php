<?php
/**
 * BabiloniaOT — Minhas Denúncias (página do template babilonia).
 * Rota: index.php/denuncias
 * Lista as denúncias da conta logada e permite fazer uma nova. Grava em babilonia_reports.
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Minhas Denúncias';

if (!$logged || !$account_logged || !$account_logged->isLoaded()) {
    echo '<div class="maac-content"><div class="CaptionContainer"><div class="Text">Minhas Denúncias</div></div>'
       . '<div class="TableContent" style="padding:16px">Você precisa estar logado. '
       . '<a href="' . BASE_URL . 'index.php/account/manage">Entrar</a>.</div></div>';
    return;
}
$accountId = (int)$account_logged->getId();
$reasons = ['Bot/Cheat','Nome impróprio','Ofensa/Assédio','Scam','Abuso de bug','Outro'];
$msg=''; $msgType='';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfProtect();
    $name = trim((string)($_POST['reported_name'] ?? ''));
    $reason = trim((string)($_POST['reason'] ?? ''));
    $desc = trim((string)($_POST['description'] ?? ''));
    if (mb_strlen($name) < 2) { $msg='Informe o nome do personagem denunciado.'; $msgType='err'; }
    elseif (!in_array($reason, $reasons, true)) { $msg='Selecione um motivo válido.'; $msgType='err'; }
    elseif (mb_strlen($desc) < 10) { $msg='Descreva a denúncia (mín. 10 caracteres).'; $msgType='err'; }
    else {
        try {
            $db->insert('babilonia_reports', [
                'account_id'    => $accountId,
                'reported_name' => $name,
                'reason'        => $reason,
                'description'   => $desc,
                'status'        => 'pendente',
                'created'       => time(),
            ]);
            $msg='Denúncia enviada! Nossa equipe irá analisar.'; $msgType='ok';
        } catch (\Throwable $e) { $msg='Não foi possível registrar a denúncia.'; $msgType='err'; }
    }
}

$reports = $db->query('SELECT `id`,`reported_name`,`reason`,`status`,`created` FROM `babilonia_reports` WHERE `account_id` = '.$accountId.' ORDER BY `id` DESC LIMIT 50')->fetchAll();
?>
<style>
.bc-dn{max-width:820px;margin:0 auto}
.bc-dn-panel{border:1px solid #9c7b3a;border-radius:9px;overflow:hidden;margin:0 0 16px;box-shadow:0 2px 5px rgba(0,0,0,.2)}
.bc-dn-panel .h{background:linear-gradient(#5a92c8,#3d6fa6);color:#fff;font-weight:bold;text-transform:uppercase;letter-spacing:.5px;font-size:13px;padding:9px 14px;border-bottom:1px solid #2c537d}
.bc-dn-panel .body{background:linear-gradient(#f6ead0,#ead6ac);padding:16px}
.bc-dn-t{width:100%;border-collapse:collapse}
.bc-dn-t td,.bc-dn-t th{padding:8px 12px;color:#3a2c12;border-bottom:1px solid rgba(156,123,58,.22);text-align:left}
.bc-dn-t th{background:#dcc191;color:#5a3f12;font-size:12px;text-transform:uppercase}
.bc-badge{padding:2px 10px;border-radius:10px;font-size:12px;font-weight:bold;color:#fff}
.bc-b-pend{background:#caa23f;color:#2a1f08}.bc-b-res{background:#1f7a3a}
.bc-dn label{display:block;color:#5a3f12;font-weight:bold;margin:10px 0 5px}
.bc-dn input,.bc-dn textarea,.bc-dn select{width:100%;padding:10px 12px;border:1px solid #9c7b3a;border-radius:6px;background:#fffdf6;color:#3a2c12;box-sizing:border-box;font-family:inherit}
.bc-dn button{margin-top:12px;background:linear-gradient(#5a92c8,#3d6fa6);border:1px solid #2c537d;color:#fff;font-weight:bold;padding:10px 22px;border-radius:6px;cursor:pointer}
.bc-msg{padding:10px 14px;border-radius:6px;margin:0 0 14px;font-weight:bold}
.bc-msg.ok{background:#1f5c2e;color:#eafff0}.bc-msg.err{background:#5c1f1f;color:#ffeaea}
</style>
<div class="maac-content bc-dn">
  <div class="CaptionContainer"><div class="Text">Minhas Denúncias</div></div>
  <div class="bc-dn-panel" style="border-top:0;border-radius:0 0 9px 9px">
    <div class="body">
      <?php if($msg): ?><div class="bc-msg <?php echo $msgType;?>"><?php echo htmlspecialchars($msg);?></div><?php endif; ?>
      <?php if($reports): ?>
      <table class="bc-dn-t">
        <tr><th>#</th><th>Personagem</th><th>Motivo</th><th>Status</th><th>Data</th></tr>
        <?php foreach($reports as $r): ?>
          <tr>
            <td><?php echo (int)$r['id'];?></td>
            <td><?php echo htmlspecialchars($r['reported_name']);?></td>
            <td><?php echo htmlspecialchars($r['reason']);?></td>
            <td><span class="bc-badge <?php echo $r['status']==='resolvido'?'bc-b-res':'bc-b-pend';?>"><?php echo $r['status']==='resolvido'?'Resolvido':'Pendente';?></span></td>
            <td><?php echo date('d/m/Y H:i', (int)$r['created']);?></td>
          </tr>
        <?php endforeach; ?>
      </table>
      <?php else: ?>
        <p style="color:#5a4420">Você ainda não fez nenhuma denúncia.</p>
      <?php endif; ?>
    </div>
  </div>

  <div class="bc-dn-panel">
    <div class="h">Fazer Denúncia</div>
    <div class="body">
      <form method="post" action="<?php echo BASE_URL;?>index.php/denuncias">
        <?php echo csrf(); ?>
        <label>Personagem denunciado</label>
        <input type="text" name="reported_name" maxlength="60" placeholder="Nome do personagem"/>
        <label>Motivo</label>
        <select name="reason">
          <?php foreach($reasons as $r): ?><option value="<?php echo htmlspecialchars($r);?>"><?php echo htmlspecialchars($r);?></option><?php endforeach; ?>
        </select>
        <label>Descrição</label>
        <textarea name="description" rows="5" maxlength="2000" placeholder="Descreva o que aconteceu (data, local, detalhes)"></textarea>
        <button type="submit">Enviar Denúncia</button>
      </form>
    </div>
  </div>
</div>
