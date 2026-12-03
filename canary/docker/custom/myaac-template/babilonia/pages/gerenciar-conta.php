<?php
/** BabiloniaOT — Gerenciar Conta (painel estilo Rubinot). Rota: /gerenciar-conta
 *  Dados reais onde existem; recursos ainda não implementados ficam marcados "Em breve".
 */
defined('MYAAC') or die('Direct access not allowed!');
global $db, $account_logged, $logged, $config;

function gca_h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

if (empty($logged) || !isset($account_logged) || !$account_logged || !$account_logged->isLoaded()) {
    echo '<div class="maac-content" style="max-width:860px;margin:0 auto"><div class="CaptionContainer"><div class="Text">Gerenciar Conta</div></div><div style="background:#f6ead0;border:1px solid #9c7b3a;border-top:0;border-radius:0 0 9px 9px;padding:22px;color:#5c1f1f">Você precisa estar logado. <a href="'.getLink('account/manage').'">Fazer login</a>.</div></div>';
    return;
}
$accountId = (int)$account_logged->getId();

// CSRF por sessão
if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }
if (empty($_SESSION['gca_csrf'])) { $_SESSION['gca_csrf'] = bin2hex(random_bytes(16)); }
$CSRF = $_SESSION['gca_csrf'];

$selfUrl = getLink('gerenciar-conta');
$flash = '';

// ---- Salvar Informações Pessoais (form próprio) ----
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['gca_action']) && $_POST['gca_action']==='save_info') {
    if (!isset($_POST['gca_csrf']) || !hash_equals($CSRF, (string)$_POST['gca_csrf'])) {
        $flash = '<div class="gca-flash err">Sessão expirada, tente novamente.</div>';
    } else {
        $rl = isset($_POST['info_rlname']) ? substr(trim((string)$_POST['info_rlname']),0,50) : '';
        $lo = isset($_POST['info_location']) ? substr(trim((string)$_POST['info_location']),0,50) : '';
        $co = isset($_POST['info_country']) ? substr(preg_replace('/[^a-z]/','', strtolower((string)$_POST['info_country'])),0,2) : '';
        try {
            $db->query('UPDATE accounts SET rlname='.$db->quote($rl).', location='.$db->quote($lo).' WHERE id='.$accountId);
        } catch (\Throwable $e) {}
        if ($co!=='') { try { $db->query('UPDATE accounts SET country='.$db->quote($co).' WHERE id='.$accountId); } catch (\Throwable $e) {} }
        $flash = '<div class="gca-flash ok">Informações pessoais atualizadas!</div>';
    }
}

// ---- Dados da conta ----
$acc = $db->query('SELECT name,email,coins,creation FROM accounts WHERE id='.$accountId.' LIMIT 1')->fetch();
$accName  = $acc['name'] ?? $account_logged->getName();
$accEmail = $acc['email'] ?? '';
$accCoins = (int)($acc['coins'] ?? 0);
$accCreated = (int)($acc['creation'] ?? 0);

// VIP (lastday é a fonte de verdade no Canary)
$now = time();
$row = $db->query('SELECT lastday FROM accounts WHERE id='.$accountId.' LIMIT 1')->fetch();
$lastday = (int)($row['lastday'] ?? 0);
$vipDays = $lastday > $now ? (int)floor(($lastday-$now)/86400) : 0;

// Lealdade
$loy = 0;
try { $r = $db->query('SELECT points FROM babilonia_loyalty WHERE account_id='.$accountId.' LIMIT 1')->fetch(); if ($r) $loy = (int)$r['points']; } catch (\Throwable $e) {}

// Info pública atual
$rlname=''; $location=''; $country='br';
try { $r = $db->query('SELECT rlname,location,country FROM accounts WHERE id='.$accountId.' LIMIT 1')->fetch();
      if ($r){ $rlname=(string)($r['rlname']??''); $location=(string)($r['location']??''); $country=(string)($r['country']??'') ?: 'br'; } } catch (\Throwable $e) {}

// Punições
$punis = [];
try { foreach ($db->query('SELECT reason,banned_at,expires_at FROM account_bans WHERE account_id='.$accountId) as $b) { $punis[] = $b; } } catch (\Throwable $e) {}
try { foreach ($db->query('SELECT reason,banned_at,expires_at FROM account_ban_history WHERE account_id='.$accountId.' ORDER BY banned_at DESC LIMIT 20') as $b) { $punis[] = $b; } } catch (\Throwable $e) {}

// Histórico da loja (coins_transactions)
$store = [];
try { foreach ($db->query('SELECT amount,description,timestamp FROM coins_transactions WHERE account_id='.$accountId.' ORDER BY id DESC LIMIT 15') as $t) { $store[] = $t; } } catch (\Throwable $e) {}

// Países
$countries = isset($config['countries']) && is_array($config['countries']) ? $config['countries'] : ['br'=>'Brazil','pt'=>'Portugal','us'=>'United States'];

$meses = [1=>'jan',2=>'fev',3=>'mar',4=>'abr',5=>'mai',6=>'jun',7=>'jul',8=>'ago',9=>'set',10=>'out',11=>'nov',12=>'dez'];
function gca_date($ts){ global $meses; if(!$ts) return '—'; $d=(int)$ts; return date('j',$d).' de '.$meses[(int)date('n',$d)].'. de '.date('Y, H:i:s',$d); }
?>
<div class="gca">

  <!-- ===== INFORMAÇÕES GERAIS ===== -->
  <div class="gca-panel">
    <div class="gca-head">&#128100; Informações Gerais</div>
    <div class="gca-body">
      <?php echo $flash; ?>
      <a class="gca-btn blue gca-back" href="<?php echo getLink('account/manage'); ?>">&larr; Voltar para Conta</a>
      <table class="gca-tbl">
        <tr><td class="k">&#9993; Endereço de E-mail</td><td class="v"><?php echo gca_h($accEmail); ?> <a class="gca-ic" href="<?php echo getLink('account/change-email'); ?>" title="Alterar e-mail">&#9998;</a></td></tr>
        <tr><td class="k">&#128197; Criado</td><td class="v"><?php echo gca_date($accCreated); ?></td></tr>
        <tr><td class="k">&#11088; Status da Conta</td><td class="v"><?php if($vipDays>0){ echo '<span class="gca-vip">Conta VIP</span> <span class="gca-sub">(Dias de VIP: '.$vipDays.' dias)</span>'; } else { echo '<span class="gca-free">Conta Grátis</span> <span class="gca-sub">(sem VIP ativo)</span>'; } ?></td></tr>
        <tr><td class="k">&#129689; Babilonia Coins</td><td class="v"><b><?php echo number_format($accCoins,0,',','.'); ?></b> Babilonia Coins</td></tr>
        <tr><td class="k">&#11088; Pontos de Lealdade</td><td class="v"><span class="gca-loy"><?php echo $loy; ?></span></td></tr>
      </table>

      <div class="gca-sec">
        <div class="gca-sec-h">&#128737; Segurança</div>
        <div class="gca-row">
          <a class="gca-btn gold" href="<?php echo getLink('account/change-password'); ?>">&#128273; Alterar Senha</a>
          <a class="gca-btn gold" href="<?php echo getLink('account/change-email'); ?>">&#9993; Alterar E-mail</a>
          <span class="gca-btn gold is-soon">&#9203; Sessões Ativas <i>em breve</i></span>
          <span class="gca-btn gold is-soon">&#128279; Contas Conectadas <i>em breve</i></span>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== 2FA ===== -->
  <div class="gca-panel">
    <div class="gca-head">&#128274; Autenticação de Dois Fatores</div>
    <div class="gca-body">
      <div class="gca-2fa">
        <div class="gca-2fa-ic soon">&#9679;</div>
        <div><div class="gca-2fa-t">Autenticação de Dois Fatores</div>
        <div class="gca-2fa-d">Recurso em preparação. Em breve você poderá proteger sua conta com 2FA por e-mail ou aplicativo autenticador.</div></div>
        <span class="gca-badge soon">Em breve</span>
      </div>
    </div>
  </div>

  <!-- ===== INFORMAÇÕES PESSOAIS (recolhível) ===== -->
  <div class="gca-panel gca-collapse" id="gcaPessoais">
    <div class="gca-head gca-toggle" role="button" tabindex="0">&#127968; Informações Pessoais <span class="gca-chev">&#9662;</span></div>
    <div class="gca-body gca-foldbody">
      <p class="gca-note">Aqui você pode contar sobre você para outros jogadores. Estas informações aparecem junto aos dados dos seus personagens. Deixe em branco se não quiser preencher.</p>
      <form method="post" action="<?php echo $selfUrl; ?>">
        <input type="hidden" name="gca_action" value="save_info"/>
        <input type="hidden" name="gca_csrf" value="<?php echo gca_h($CSRF); ?>"/>
        <table class="gca-form">
          <tr><td class="fk">Nome Real</td><td><input type="text" name="info_rlname" maxlength="50" value="<?php echo gca_h($rlname); ?>" placeholder="Seu nome (opcional)"/></td></tr>
          <tr><td class="fk">Localização</td><td><input type="text" name="info_location" maxlength="50" value="<?php echo gca_h($location); ?>" placeholder="Sua cidade/estado (opcional)"/></td></tr>
          <tr><td class="fk">País</td><td><select name="info_country">
            <?php foreach ($countries as $code=>$name){ echo '<option value="'.gca_h($code).'"'.($code===$country?' selected':'').'>'.gca_h($name).'</option>'; } ?>
          </select></td></tr>
        </table>
        <div class="gca-row"><button type="submit" class="gca-btn blue">Salvar Informações</button></div>
      </form>
    </div>
  </div>

  <!-- ===== PRODUTOS DISPONÍVEIS ===== -->
  <div class="gca-panel">
    <div class="gca-head">&#128230; Produtos Disponíveis</div>
    <div class="gca-body">
      <div class="gca-prod"><div><div class="gca-prod-t">&#128260; Minhas Assinaturas</div><div class="gca-prod-d">Veja o status do seu VIP e compre mais tempo.</div></div><a class="gca-btn blue" href="<?php echo getLink('vip-loyalty'); ?>">Gerenciar</a></div>
      <div class="gca-prod"><div><div class="gca-prod-t">&#128273; Chave de Recuperação</div><div class="gca-prod-d">Gere uma Recovery Key para proteger sua conta.</div></div><a class="gca-btn blue" href="<?php echo getLink('account/manage'); ?>">Gerar Recovery Key</a></div>
      <div class="gca-prod"><div><div class="gca-prod-t">&#127873; Usar Game Code</div><div class="gca-prod-d">Resgate um código por dias de VIP ou Babilonia Coins.</div></div><span class="gca-btn blue is-soon">Resgatar Código <i>em breve</i></span></div>
    </div>
  </div>

  <!-- ===== HISTÓRICO ===== -->
  <div class="gca-panel">
    <div class="gca-head">&#128338; Histórico</div>
    <div class="gca-body">
      <div class="gca-prod"><div><div class="gca-prod-t">&#128179; Histórico de Pagamentos</div><div class="gca-prod-d">Seus pagamentos aparecerão aqui quando o gateway estiver ativo.</div></div><span class="gca-btn blue is-soon">Ver Histórico <i>em breve</i></span></div>
      <div class="gca-prod gca-prod-col">
        <div class="gca-prod-t">&#128722; Histórico da Loja</div>
        <?php if ($store){ ?>
          <table class="gca-tbl gca-hist">
            <tr class="hd"><td>Data</td><td>Descrição</td><td>Qtd.</td></tr>
            <?php foreach ($store as $t){ $ts=strtotime((string)$t['timestamp']); echo '<tr><td>'.($ts?date('d/m/Y H:i',$ts):gca_h($t['timestamp'])).'</td><td>'.gca_h($t['description']).'</td><td>'.(int)$t['amount'].'</td></tr>'; } ?>
          </table>
        <?php } else { ?>
          <div class="gca-empty">Nenhuma compra registrada ainda.</div>
        <?php } ?>
      </div>
    </div>
  </div>

  <!-- ===== HISTÓRICO DE PUNIÇÕES ===== -->
  <div class="gca-panel">
    <div class="gca-head">&#128683; Histórico de Punições</div>
    <div class="gca-body">
      <?php if ($punis){ ?>
        <table class="gca-tbl gca-hist">
          <tr class="hd"><td>Motivo</td><td>Aplicada em</td><td>Expira</td></tr>
          <?php foreach ($punis as $b){ $ba=(int)$b['banned_at']; $ex=(int)$b['expires_at'];
            echo '<tr><td>'.gca_h($b['reason']).'</td><td>'.($ba?date('d/m/Y H:i',$ba):'—').'</td><td>'.($ex<=0?'Permanente':date('d/m/Y H:i',$ex)).'</td></tr>'; } ?>
        </table>
      <?php } else { ?>
        <div class="gca-clean"><span class="gca-check">&#10004;</span> Sua conta não possui punições registradas.</div>
      <?php } ?>
    </div>
  </div>

  <!-- ===== EXCLUSÃO DE CONTA ===== -->
  <div class="gca-panel">
    <div class="gca-head">&#128465; Exclusão de Conta</div>
    <div class="gca-body">
      <div class="gca-prod"><div><div class="gca-prod-t gca-danger-t">&#9888; Excluir Conta</div><div class="gca-prod-d">Exclua permanentemente sua conta e todos os dados associados. Esta ação é irreversível.</div></div><a class="gca-btn danger" href="<?php echo getLink('tickets'); ?>">Solicitar Exclusão</a></div>
    </div>
  </div>

</div>

<style>
.gca{max-width:900px;margin:0 auto}
.gca-panel{border:1px solid #9c7b3a;border-radius:9px;overflow:hidden;margin:0 0 16px;box-shadow:0 2px 6px rgba(0,0,0,.22)}
.gca-head{background:linear-gradient(#5a92c8,#3d6fa6);color:#fff;font-family:var(--display);font-weight:700;text-transform:uppercase;letter-spacing:.06em;font-size:14px;padding:10px 15px;border-bottom:2px solid #2c537d;text-shadow:0 1px 2px #0a1a30;display:flex;align-items:center;gap:8px}
.gca-body{background:linear-gradient(#f6ead0,#ead6ac);padding:16px 18px}
.gca-flash{border-radius:7px;padding:9px 12px;margin:0 0 12px;font-size:13.5px;font-weight:600}
.gca-flash.ok{background:#dff3e2;border:1px solid #67a978;color:#1f7a3a}
.gca-flash.err{background:#f6e0da;border:1px solid #c58a7c;color:#9c3b2e}
.gca-back{margin:0 0 14px}
.gca-tbl{width:100%;border-collapse:collapse}
.gca-tbl td{padding:9px 6px;border-bottom:1px solid rgba(156,123,58,.28);color:#3a2c12;font-size:13.5px;vertical-align:middle}
.gca-tbl tr:last-child td{border-bottom:none}
.gca-tbl td.k{width:38%;color:#5a3f12;font-weight:600}
.gca-vip{color:#1f7a3a;font-weight:700}
.gca-free{color:#9c3b2e;font-weight:700}
.gca-sub{color:#8a6f3f;font-size:12px}
.gca-loy{color:#b8860b;font-weight:700}
.gca-ic{color:#3d6fa6;text-decoration:none;margin-left:6px}
.gca-sec{margin-top:16px;border-top:1px dashed #c3a568;padding-top:14px}
.gca-sec-h{color:#5a3f12;font-weight:700;font-size:13px;text-transform:uppercase;letter-spacing:.04em;margin:0 0 10px;display:flex;align-items:center;gap:7px}
.gca-row{display:flex;flex-wrap:wrap;gap:9px;margin-top:4px}
.gca-btn{display:inline-flex;align-items:center;gap:6px;border:0;border-radius:7px;padding:10px 18px;font-weight:700;font-size:13px;cursor:pointer;text-decoration:none;font-family:var(--display);text-transform:uppercase;letter-spacing:.04em;color:#fff;text-shadow:0 1px 1px rgba(10,26,48,.35)}
.gca-btn.blue{background:linear-gradient(#5a92c8,#3d6fa6);border:1px solid #2c537d}
.gca-btn.gold{background:linear-gradient(#5a92c8,#3d6fa6);border:1px solid #2c537d}
.gca-btn.danger{background:linear-gradient(#b5563f,#8f3c2c);border:1px solid #6e2c1f}
.gca-btn:hover{filter:brightness(1.08)}
.gca-btn.is-soon{opacity:.72;cursor:default;filter:grayscale(.15)}
.gca-btn.is-soon i{font-style:normal;font-size:10px;background:rgba(255,255,255,.22);padding:1px 6px;border-radius:9px;margin-left:2px;text-transform:none;letter-spacing:0}
.gca-2fa{display:flex;align-items:center;gap:14px;background:#efe4c6;border:1px solid #d6c08c;border-radius:8px;padding:13px 15px}
.gca-2fa-ic{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:20px;flex:0 0 auto;background:#d9c7a1;color:#8a6f3f}
.gca-2fa-t{font-weight:700;color:#3a2c12}
.gca-2fa-d{color:#6a5633;font-size:12.5px}
.gca-badge{margin-left:auto;font-size:11px;font-weight:700;padding:3px 10px;border-radius:10px;text-transform:uppercase;letter-spacing:.04em;flex:0 0 auto}
.gca-badge.soon{background:linear-gradient(#a3936a,#6a5633);color:#fff}
.gca-note{color:#5a4420;font-size:13px;margin:0 0 12px;line-height:1.5}
.gca-form{width:100%;border-collapse:collapse;margin:0 0 12px}
.gca-form td{padding:7px 6px;vertical-align:middle}
.gca-form td.fk{width:34%;color:#5a3f12;font-weight:700;font-size:13px}
.gca-form input[type=text],.gca-form select{width:100%;max-width:340px;padding:9px 11px;border:1px solid #c9ac6e;border-radius:7px;background:#fbf6e9;color:#3a2c12;font-family:var(--body);font-size:14px;box-sizing:border-box}
.gca-prod{display:flex;align-items:center;gap:14px;background:#efe4c6;border:1px solid #d6c08c;border-radius:8px;padding:12px 15px;margin:0 0 10px}
.gca-prod:last-child{margin-bottom:0}
.gca-prod>div:first-child{flex:1;min-width:0}
.gca-prod .gca-btn{flex:0 0 auto;margin-left:auto}
.gca-prod-col{display:block}
.gca-prod-t{font-weight:700;color:#3a2c12;font-size:13.5px}
.gca-prod-d{color:#6a5633;font-size:12.5px;margin-top:2px}
.gca-danger-t{color:#9c3b2e}
.gca-hist{margin-top:10px;background:#f3ead2;border:1px solid #c9ac6e;border-radius:8px;overflow:hidden}
.gca-hist td{padding:8px 12px;font-size:13px}
.gca-hist tr.hd td{background:#dcc191;color:#5a3f12;font-weight:700;text-transform:uppercase;font-size:11.5px;letter-spacing:.3px}
.gca-empty{color:#6a5633;font-size:13px;padding:8px 2px}
.gca-clean{display:flex;align-items:center;gap:10px;color:#1f7a3a;font-weight:600;font-size:14px;justify-content:center;padding:14px}
.gca-check{width:26px;height:26px;border-radius:50%;border:2px solid #2e9e6a;display:inline-flex;align-items:center;justify-content:center;color:#2e9e6a;font-size:14px}
.gca-chev{margin-left:auto;transition:transform .2s;font-size:15px}
.gca-toggle{cursor:pointer;user-select:none}
.gca-collapse.is-closed .gca-foldbody{display:none}
.gca-collapse.is-closed .gca-chev{transform:rotate(-90deg)}
</style>
<script>
(function(){
  var p=document.getElementById('gcaPessoais'); if(!p) return;
  p.classList.add('is-closed');
  var t=p.querySelector('.gca-toggle');
  if(t) t.addEventListener('click',function(){ p.classList.toggle('is-closed'); });
})();
</script>
