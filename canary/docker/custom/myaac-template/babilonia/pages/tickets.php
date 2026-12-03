<?php
/**
 * BabiloniaOT — Suporte / Tickets (página do template babilonia).
 * Rota: index.php/tickets
 * Lista os tickets da conta logada e permite abrir um novo. Grava em babilonia_tickets.
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Suporte';

if (!$logged || !$account_logged || !$account_logged->isLoaded()) {
    echo '<div class="maac-content"><div class="CaptionContainer"><div class="Text">Suporte</div></div>'
       . '<div class="TableContent" style="padding:16px">Você precisa estar logado. '
       . '<a href="' . BASE_URL . 'index.php/account/manage">Entrar</a>.</div></div>';
    return;
}
$accountId = (int)$account_logged->getId();
$msg=''; $msgType='';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfProtect();
    $subject = trim((string)($_POST['subject'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));
    if (mb_strlen($subject) < 4) { $msg='Informe um assunto (mín. 4 caracteres).'; $msgType='err'; }
    elseif (mb_strlen($message) < 10) { $msg='Descreva seu problema (mín. 10 caracteres).'; $msgType='err'; }
    else {
        try {
            $db->insert('babilonia_tickets', [
                'account_id' => $accountId,
                'subject'    => $subject,
                'message'    => $message,
                'status'     => 'aberto',
                'created'    => time(),
            ]);
            $msg='Ticket aberto com sucesso! Nossa equipe irá responder em breve.'; $msgType='ok';
        } catch (\Throwable $e) { $msg='Não foi possível abrir o ticket.'; $msgType='err'; }
    }
}

$tickets = $db->query('SELECT `id`,`subject`,`status`,`created` FROM `babilonia_tickets` WHERE `account_id` = '.$accountId.' ORDER BY `id` DESC LIMIT 50')->fetchAll();
$badge = ['aberto'=>'bc-b-open','respondido'=>'bc-b-rep','fechado'=>'bc-b-closed'];
$badgeLabel = ['aberto'=>'Aberto','respondido'=>'Respondido','fechado'=>'Fechado'];
?>
<style>
.bc-sp{max-width:820px;margin:0 auto}
.bc-sp-panel{border:1px solid #9c7b3a;border-radius:9px;overflow:hidden;margin:0 0 16px;box-shadow:0 2px 5px rgba(0,0,0,.2)}
.bc-sp-panel .h{background:linear-gradient(#5a92c8,#3d6fa6);color:#fff;font-weight:bold;text-transform:uppercase;letter-spacing:.5px;font-size:13px;padding:9px 14px;border-bottom:1px solid #2c537d}
.bc-sp-panel .body{background:linear-gradient(#f6ead0,#ead6ac);padding:16px}
.bc-sp-t{width:100%;border-collapse:collapse}
.bc-sp-t td,.bc-sp-t th{padding:8px 12px;color:#3a2c12;border-bottom:1px solid rgba(156,123,58,.22);text-align:left}
.bc-sp-t th{background:#dcc191;color:#5a3f12;font-size:12px;text-transform:uppercase}
.bc-badge{padding:2px 10px;border-radius:10px;font-size:12px;font-weight:bold;color:#fff}
.bc-b-open{background:#3d6fa6}.bc-b-rep{background:#caa23f;color:#2a1f08}.bc-b-closed{background:#8f3c2c}
.bc-sp label{display:block;color:#5a3f12;font-weight:bold;margin:10px 0 5px}
.bc-sp input,.bc-sp textarea{width:100%;padding:10px 12px;border:1px solid #9c7b3a;border-radius:6px;background:#fffdf6;color:#3a2c12;box-sizing:border-box;font-family:inherit}
.bc-sp button{margin-top:12px;background:linear-gradient(#5a9a3a,#3c6624);border:1px solid #76b84e;color:#fff;font-weight:bold;padding:10px 22px;border-radius:6px;cursor:pointer}
.bc-msg{padding:10px 14px;border-radius:6px;margin:0 0 14px;font-weight:bold}
.bc-msg.ok{background:#1f5c2e;color:#eafff0}.bc-msg.err{background:#5c1f1f;color:#ffeaea}
</style>
<div class="maac-content bc-sp">
  <div class="CaptionContainer"><div class="Text">Suporte — Meus Tickets</div></div>
  <div class="bc-sp-panel" style="border-top:0;border-radius:0 0 9px 9px">
    <div class="body">
      <?php if($msg): ?><div class="bc-msg <?php echo $msgType;?>"><?php echo htmlspecialchars($msg);?></div><?php endif; ?>

      <?php if($tickets): ?>
      <table class="bc-sp-t">
        <tr><th>#</th><th>Assunto</th><th>Status</th><th>Data</th></tr>
        <?php foreach($tickets as $t): ?>
          <tr>
            <td><?php echo (int)$t['id'];?></td>
            <td><?php echo htmlspecialchars($t['subject']);?></td>
            <td><span class="bc-badge <?php echo $badge[$t['status']]??'bc-b-open';?>"><?php echo $badgeLabel[$t['status']]??$t['status'];?></span></td>
            <td><?php echo date('d/m/Y H:i', (int)$t['created']);?></td>
          </tr>
        <?php endforeach; ?>
      </table>
      <?php else: ?>
        <p style="color:#5a4420">Você ainda não abriu nenhum ticket.</p>
      <?php endif; ?>
    </div>
  </div>

  <div class="bc-sp-panel">
    <div class="h">Abrir Novo Ticket</div>
    <div class="body">
      <form method="post" action="<?php echo BASE_URL;?>index.php/tickets">
        <?php echo csrf(); ?>
        <label>Assunto</label>
        <input type="text" name="subject" maxlength="120" placeholder="Resumo do seu problema"/>
        <label>Descrição</label>
        <textarea name="message" rows="5" maxlength="2000" placeholder="Descreva com detalhes o que aconteceu"></textarea>
        <button type="submit">Abrir Ticket</button>
      </form>
    </div>
  </div>
</div>
