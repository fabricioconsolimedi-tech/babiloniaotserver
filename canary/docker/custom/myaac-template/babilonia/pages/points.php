<?php
/**
 * BabiloniaOT — Webshop (estilo Rubinot "Selecionar Produto").
 * Rota: index.php/points
 * Abas: Babilonia Coins (credita accounts.coins) e Tempo VIP (soma premdays).
 * MODO TESTE: ao Continuar com um item + termos, aplica na hora (sem pagamento real).
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Loja';

$coinPackages = [
    ['coins'=>100,  'price'=>'R$ 10,00'],
    ['coins'=>300,  'price'=>'R$ 30,00'],
    ['coins'=>500,  'price'=>'R$ 50,00'],
    ['coins'=>1000, 'price'=>'R$ 100,00'],
    ['coins'=>3200, 'price'=>'R$ 300,00'],
    ['coins'=>5400, 'price'=>'R$ 500,00'],
    ['coins'=>10900,'price'=>'R$ 1000,00'],
    ['coins'=>27500,'price'=>'R$ 2500,00'],
];
$vipPackages = [
    ['days'=>30,  'price'=>'R$ 36,00',  'loyalty'=>1,  'save'=>'',               'badge'=>'',                      'tier'=>1],
    ['days'=>90,  'price'=>'R$ 102,00', 'loyalty'=>3,  'save'=>'Economize 5%',   'badge'=>'Mais Popular',          'tier'=>2],
    ['days'=>180, 'price'=>'R$ 194,00', 'loyalty'=>6,  'save'=>'Economize 10%',  'badge'=>'',                      'tier'=>3],
    ['days'=>360, 'price'=>'R$ 367,00', 'loyalty'=>12, 'save'=>'Economize 15%',  'badge'=>'Melhor Custo-Benefício','tier'=>4],
];
$validCoins = array_map(fn($p)=>(int)$p['coins'], $coinPackages);
$validDays  = array_map(fn($p)=>(int)$p['days'],  $vipPackages);

$bcHero = <<<'BCHERO'
  <style>
  .bc-hero{position:relative;overflow:hidden;border-radius:11px;border:1px solid #9c7b3a;margin:0 0 14px;min-height:174px;display:flex;align-items:center;background:linear-gradient(115deg,#160f04 0%,#271b08 46%,#3a2a0d 100%);box-shadow:0 3px 10px rgba(0,0,0,.3)}
  .bc-hero::before{content:'';position:absolute;inset:0;background:radial-gradient(circle at 74% 52%, rgba(255,206,104,.38), transparent 58%)}
  .bc-hero::after{content:'';position:absolute;inset:0;box-shadow:inset 0 0 60px rgba(0,0,0,.45);pointer-events:none}
  .bc-hero-text{position:relative;z-index:2;padding:22px 26px;max-width:56%}
  .bc-hero-kicker{display:inline-block;color:#ffe9a8;font-family:'Cinzel',Georgia,serif;font-size:10.5px;letter-spacing:.16em;text-transform:uppercase;background:rgba(0,0,0,.32);border:1px solid rgba(255,210,110,.45);padding:4px 11px;border-radius:20px}
  .bc-hero-title{font-family:'Cinzel',Georgia,serif;font-size:33px;font-weight:900;margin:11px 0 6px;color:#ffe9a8;text-shadow:0 2px 0 #5e3406,0 0 20px rgba(255,200,90,.55);line-height:1}
  .bc-hero-sub{color:#ecdcb4;font-size:13px;line-height:1.5;margin:0;max-width:330px}
  .bc-hero-art{position:absolute;right:0;top:0;bottom:0;width:370px;z-index:1;pointer-events:none}
  .bc-hero-art svg{height:100%;width:100%}
  @media(max-width:640px){.bc-hero-text{max-width:100%}.bc-hero-art{opacity:.3}}
  .bc-rays{transform-box:fill-box;transform-origin:center;animation:bcRot 26s linear infinite}
  @keyframes bcRot{to{transform:rotate(360deg)}}
  .bc-glowpulse{animation:bcPulse 3.6s ease-in-out infinite}
  @keyframes bcPulse{0%,100%{opacity:.5}50%{opacity:.92}}
  .bc-spark{transform-box:fill-box;transform-origin:center;animation:bcTw 2.4s ease-in-out infinite}
  .bc-spark.s2{animation-delay:.9s}.bc-spark.s3{animation-delay:1.6s}.bc-spark.s4{animation-delay:.45s}
  @keyframes bcTw{0%,100%{opacity:.2;transform:scale(.6)}50%{opacity:1;transform:scale(1.12)}}
  </style>
  <div class="bc-hero">
    <div class="bc-hero-text">
      <span class="bc-hero-kicker">&#9876; Exclusivo BabiloniaOT</span>
      <div class="bc-hero-title">Itens Lend&aacute;rios</div>
      <p class="bc-hero-sub">Fortale&ccedil;a seus personagens com <b>Babilonia Coins</b> e conquiste o poder que s&oacute; os her&oacute;is lend&aacute;rios alcan&ccedil;am.</p>
    </div>
    <div class="bc-hero-art">
      <svg viewBox="0 0 370 200" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <defs>
          <linearGradient id="hGold" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff0b6"/><stop offset=".5" stop-color="#ecc352"/><stop offset="1" stop-color="#9c6a16"/></linearGradient>
          <linearGradient id="hBlade" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#6fcff5"/><stop offset=".5" stop-color="#ffffff"/><stop offset="1" stop-color="#6fcff5"/></linearGradient>
          <radialGradient id="hGlow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffe9a8" stop-opacity=".9"/><stop offset="1" stop-color="#ffe9a8" stop-opacity="0"/></radialGradient>
          <radialGradient id="gBlue" cx=".35" cy=".3" r=".85"><stop offset="0" stop-color="#cfeeff"/><stop offset="1" stop-color="#2a6fb0"/></radialGradient>
          <radialGradient id="gRed" cx=".35" cy=".3" r=".85"><stop offset="0" stop-color="#ffcccc"/><stop offset="1" stop-color="#b02a3a"/></radialGradient>
          <radialGradient id="gGreen" cx=".35" cy=".3" r=".85"><stop offset="0" stop-color="#ccffd4"/><stop offset="1" stop-color="#2f8a46"/></radialGradient>
          <radialGradient id="gPurple" cx=".35" cy=".3" r=".85"><stop offset="0" stop-color="#e8ccff"/><stop offset="1" stop-color="#7a3cb0"/></radialGradient>
        </defs>
        <ellipse class="bc-glowpulse" cx="195" cy="100" rx="125" ry="98" fill="url(#hGlow)"/>
        <g class="bc-rays" opacity=".4" fill="url(#hGold)">
          <path d="M195,100 L191,6 L199,6 Z"/>
          <path d="M195,100 L191,6 L199,6 Z" transform="rotate(45 195 100)"/>
          <path d="M195,100 L191,6 L199,6 Z" transform="rotate(90 195 100)"/>
          <path d="M195,100 L191,6 L199,6 Z" transform="rotate(135 195 100)"/>
          <path d="M195,100 L191,6 L199,6 Z" transform="rotate(180 195 100)"/>
          <path d="M195,100 L191,6 L199,6 Z" transform="rotate(225 195 100)"/>
          <path d="M195,100 L191,6 L199,6 Z" transform="rotate(270 195 100)"/>
          <path d="M195,100 L191,6 L199,6 Z" transform="rotate(315 195 100)"/>
        </g>
        <!-- pilha de ouro na base -->
        <g>
          <ellipse cx="195" cy="188" rx="58" ry="12" fill="#5a3f12" opacity=".5"/>
          <ellipse cx="172" cy="182" rx="20" ry="7" fill="url(#hGold)" stroke="#8a611d"/>
          <ellipse cx="216" cy="183" rx="22" ry="7.5" fill="url(#hGold)" stroke="#8a611d"/>
          <ellipse cx="193" cy="178" rx="24" ry="8" fill="url(#hGold)" stroke="#8a611d"/>
          <ellipse cx="193" cy="176" rx="18" ry="4" fill="#fff6cf" opacity=".5"/>
        </g>
        <!-- espada lendária -->
        <g>
          <path d="M195,22 L202,56 L200,150 L190,150 L188,56 Z" fill="#cdebff" opacity=".35"/>
          <path d="M195,26 L200,56 L198,148 L192,148 L190,56 Z" fill="url(#hBlade)" stroke="#9fd8f2" stroke-width="1"/>
          <line x1="195" y1="30" x2="195" y2="146" stroke="#ffffff" stroke-width="1.1" opacity=".85"/>
          <path d="M160,150 Q153,147 151,154 L156,163 L234,163 L239,154 Q237,147 230,150 Z" fill="url(#hGold)" stroke="#8a611d" stroke-width="1.2"/>
          <path d="M195,150 L201,157 L195,164 L189,157 Z" fill="url(#gRed)" stroke="#fff" stroke-opacity=".6"/>
          <rect x="190" y="163" width="10" height="20" rx="2.5" fill="#5a3a18"/>
          <path d="M190,167 L200,171 M190,173 L200,177" stroke="#caa23f" stroke-width="1.4"/>
          <circle cx="195" cy="187" r="8" fill="url(#hGold)" stroke="#8a611d" stroke-width="1"/>
          <circle cx="195" cy="187" r="3.2" fill="url(#gBlue)"/>
        </g>
        <!-- coroa flutuante -->
        <g transform="translate(96,34)">
          <path d="M4,34 L0,10 L15,23 L27,4 L39,23 L54,10 L50,34 Z" fill="url(#hGold)" stroke="#8a611d" stroke-width="1.2"/>
          <rect x="4" y="34" width="46" height="9" rx="2" fill="url(#hGold)" stroke="#8a611d" stroke-width="1.2"/>
          <circle cx="0" cy="10" r="3" fill="#fff0b6"/><circle cx="27" cy="4" r="3.4" fill="#e04a6b" stroke="#fff" stroke-opacity=".5"/><circle cx="54" cy="10" r="3" fill="#fff0b6"/>
          <circle cx="16" cy="39" r="2.4" fill="#4aa3e0"/><circle cx="38" cy="39" r="2.4" fill="#4ae08a"/>
        </g>
        <!-- gemas -->
        <g transform="translate(306,80)"><path d="M0,-11 L8,0 L0,11 L-8,0 Z" fill="url(#gBlue)" stroke="#fff" stroke-opacity=".5"/><path d="M-8,0 L8,0 M0,-11 L0,11" stroke="#fff" stroke-opacity=".3" stroke-width=".6"/></g>
        <g transform="translate(70,132)"><path d="M0,-9 L7,0 L0,9 L-7,0 Z" fill="url(#gGreen)" stroke="#fff" stroke-opacity=".4"/></g>
        <g transform="translate(320,142)"><path d="M0,-8 L6,0 L0,8 L-6,0 Z" fill="url(#gPurple)" stroke="#fff" stroke-opacity=".4"/></g>
        <g transform="translate(150,66)"><path d="M0,-7 L5,0 L0,7 L-5,0 Z" fill="url(#gRed)" stroke="#fff" stroke-opacity=".4"/></g>
        <!-- faíscas -->
        <g transform="translate(262,44)"><g class="bc-spark"><path d="M0,-11 L2.6,-2.6 L11,0 L2.6,2.6 L0,11 L-2.6,2.6 L-11,0 L-2.6,-2.6 Z" fill="#ffffff"/></g></g>
        <g transform="translate(338,104)"><g class="bc-spark s2"><path d="M0,-8 L2,-2 L8,0 L2,2 L0,8 L-2,2 L-8,0 L-2,-2 Z" fill="#ffe9a8"/></g></g>
        <g transform="translate(120,46)"><g class="bc-spark s3"><path d="M0,-7 L1.7,-1.7 L7,0 L1.7,1.7 L0,7 L-1.7,1.7 L-7,0 L-1.7,-1.7 Z" fill="#ffffff"/></g></g>
        <g transform="translate(92,100)"><g class="bc-spark s4"><path d="M0,-6 L1.5,-1.5 L6,0 L1.5,1.5 L0,6 L-1.5,1.5 L-6,0 L-1.5,-1.5 Z" fill="#ffe9a8"/></g></g>
      </svg>
    </div>
  </div>
BCHERO;

if (!$logged || !$account_logged || !$account_logged->isLoaded()) {
    echo '<div class="maac-content bc-shop">' . $bcHero
       . '<div class="CaptionContainer"><div class="Text">🛒 Loja</div></div>'
       . '<div style="background:linear-gradient(#f6ead0,#ead6ac);border:1px solid #9c7b3a;border-top:0;border-radius:0 0 9px 9px;padding:26px;text-align:center;color:#4a3a1c;font-size:14px">Fa&ccedil;a login para comprar seus <b>Babilonia Coins</b> e <b>Tempo VIP</b>.<br><br>'
       . '<a class="btn blue" href="'.BASE_URL.'index.php/account/manage">Entrar</a> &nbsp; '
       . '<a class="btn tan" href="'.BASE_URL.'index.php/criar-conta">Criar Conta</a></div></div>';
    return;
}
$accountId = (int)$account_logged->getId();

function babilonia_credit_coins($db, int $accountId, int $amount, string $detail): bool {
    if ($amount <= 0) return false;
    $db->query('UPDATE `accounts` SET `coins` = `coins` + '.$amount.' WHERE `id` = '.$accountId.';');
    try { $db->insert('coins_transactions', ['account_id'=>$accountId,'type'=>1,'coin_type'=>1,'amount'=>$amount,'description'=>$detail]); } catch (\Throwable $e) {}
    return true;
}

$success=''; $err=''; $openTab='coins';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrfProtect();
    $accept=isset($_POST['accept_terms']);
    if (isset($_POST['coins'])) {
        $amount=(int)$_POST['coins'];
        if(!in_array($amount,$validCoins,true)){ $err='Selecione um pacote válido.'; }
        elseif(!$accept){ $err='Você precisa aceitar o Contrato de Serviço e a Política de Privacidade.'; }
        elseif(babilonia_credit_coins($db,$accountId,$amount,'Compra de Babilonia Coins pelo site (modo teste)')){
            $success=$amount.' Babilonia Coins creditados na sua conta!';
        } else { $err='Não foi possível creditar.'; }
    } elseif (isset($_POST['days'])) {
        $openTab='vip';
        $days=(int)$_POST['days'];
        if(!in_array($days,$validDays,true)){ $err='Selecione um pacote de VIP válido.'; }
        elseif(!$accept){ $err='Você precisa aceitar os termos.'; }
        else {
            // No Canary, o premium e controlado pelo `lastday` (timestamp de quando o premium ACABA),
            // nao por `premdays`. Para dar N dias: lastday = max(lastday_atual, agora) + N*86400.
            // (se ja for premium, estende; senao, comeca de agora.) premdays e so exibicao.
            $now = time();
            $db->query('UPDATE `accounts` SET `lastday` = GREATEST(COALESCE(`lastday`,0), '.$now.') + '.($days * 86400).', `premdays_purchased` = `premdays_purchased` + '.$days.' WHERE `id` = '.$accountId.';');
            $db->query('UPDATE `accounts` SET `premdays` = GREATEST(0, FLOOR((`lastday` - '.$now.') / 86400)) WHERE `id` = '.$accountId.';');
            // Lealdade: 1 ponto por mês de VIP (30 dias). Credita na compra (modo teste).
            $loy = intdiv($days, 30);
            if ($loy > 0) {
                try {
                    $db->query("CREATE TABLE IF NOT EXISTS `babilonia_loyalty` (`account_id` INT UNSIGNED NOT NULL PRIMARY KEY, `points` INT NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
                    $db->query('INSERT INTO `babilonia_loyalty` (`account_id`,`points`) VALUES ('.$accountId.','.$loy.') ON DUPLICATE KEY UPDATE `points` = `points` + '.$loy.';');
                } catch (\Throwable $e) {}
            }
            $success=$days.' dias de Tempo VIP (Premium) adicionados'.($loy>0?' (+'.$loy.' ponto(s) de lealdade)':'').' à sua conta!';
        }
    }
}
$row=$db->query('SELECT `coins` FROM `accounts` WHERE `id`='.$accountId.' LIMIT 1;')->fetch();
$balance=(int)($row['coins']??0);

function crownArt($tier){
    $band = $tier >= 3 ? 'url(#crownRed)' : 'url(#crownGold)';
    $gems = ''; $top = '';
    if ($tier >= 2) $gems .= '<circle cx="26" cy="34" r="2.7" fill="#4aa3e0"/><circle cx="44" cy="30" r="2.7" fill="#e04a6b"/><circle cx="62" cy="34" r="2.7" fill="#4ae08a"/>';
    if ($tier >= 3) $gems .= '<circle cx="30" cy="52" r="2.5" fill="#ffe9a8"/><circle cx="44" cy="52" r="2.5" fill="#ffe9a8"/><circle cx="58" cy="52" r="2.5" fill="#ffe9a8"/>';
    if ($tier >= 4) $top  = '<rect x="42.5" y="4" width="3" height="8" fill="#ffe9a8"/><rect x="40" y="6" width="8" height="3" fill="#ffe9a8"/><circle cx="44" cy="14" r="3" fill="#e04a6b" stroke="#fff" stroke-width="1"/>';
    return '<svg viewBox="0 0 88 64" width="80" height="58" aria-hidden="true">'
      .$top
      .'<path d="M12 46 L9 22 L27 35 L34 18 L44 30 L54 18 L61 35 L79 22 L76 46 Z" fill="url(#crownGold)" stroke="#8a611d" stroke-width="1.5"/>'
      .'<circle cx="9" cy="22" r="3.2" fill="#fff0b6"/><circle cx="34" cy="18" r="3.2" fill="#fff0b6"/><circle cx="54" cy="18" r="3.2" fill="#fff0b6"/><circle cx="79" cy="22" r="3.2" fill="#fff0b6"/>'
      .'<rect x="12" y="46" width="64" height="11" rx="2.5" fill="'.$band.'" stroke="#8a611d" stroke-width="1.5"/>'
      .'<path d="M12 46 L76 46" stroke="#fff6cf" stroke-width="1" opacity=".5"/>'
      .$gems.$top.'</svg>';
}
?>
<svg width="0" height="0" style="position:absolute"><defs>
  <linearGradient id="bcGold" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff0b6"/><stop offset=".45" stop-color="#ecc352"/><stop offset="1" stop-color="#ad7b21"/></linearGradient>
  <radialGradient id="bcEmb" cx=".35" cy=".28" r=".85"><stop offset="0" stop-color="#9a6ee2"/><stop offset="1" stop-color="#432a82"/></radialGradient>
  <linearGradient id="crownGold" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffe9a8"/><stop offset=".5" stop-color="#e7b84e"/><stop offset="1" stop-color="#b8862c"/></linearGradient>
  <linearGradient id="crownRed" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#c84a5e"/><stop offset="1" stop-color="#8f2338"/></linearGradient>
</defs></svg>
<style>
.bc-shop{max-width:880px;margin:0 auto}
.bc-shop-bal{text-align:right;color:#5a4420;margin:0 0 8px;font-size:13px}
.bc-shop-bal b{color:#7a5a1a;font-size:16px}
.bc-shop-body{background:linear-gradient(#f6ead0,#ead6ac);border:1px solid #9c7b3a;border-top:0;border-radius:0 0 9px 9px;padding:18px}
.bc-tabs{display:flex;gap:22px;border-bottom:1px solid #c9ac6e;margin:0 0 6px;padding:0 2px}
.bc-tabs a{padding:7px 2px;color:#2c6aa0;font-weight:bold;border-bottom:3px solid #3d6fa6;display:flex;align-items:center;gap:6px;font-size:14px}
.bc-subtabs{display:flex;gap:30px;margin:12px 0 0;padding:0 2px;border-bottom:2px solid #c9ac6e}
.bc-subtabs a{padding:8px 2px;color:#8a6f3f;font-weight:700;cursor:pointer;border-bottom:4px solid transparent;display:flex;align-items:center;gap:8px;
  font-size:20px;font-family:'Cinzel',Georgia,serif;letter-spacing:.02em;margin-bottom:-2px}
.bc-subtabs a svg{width:22px;height:22px}
.bc-subtabs a.active{color:#b8923d;border-bottom-color:#caa23f}
.bc-steps{display:flex;align-items:center;justify-content:center;margin:20px 0}
.bc-steps .st{width:32px;height:32px;border-radius:50%;background:#dcc191;color:#8a6f3f;display:flex;align-items:center;justify-content:center;font-weight:bold;border:2px solid #c9ac6e}
.bc-steps .st.on{background:linear-gradient(#caa23f,#a9842c);color:#2a1f08;border-color:#806018}
.bc-steps .ln{width:70px;height:2px;background:#c9ac6e}
.bc-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin:8px 0 16px}
@media(max-width:720px){.bc-grid{grid-template-columns:repeat(2,1fr)}.bc-subtabs a{font-size:17px}}
.bc-card{position:relative;background:#efe4c6;border:2px solid #c9ac6e;border-radius:10px;padding:16px 10px;text-align:center;cursor:pointer;transition:.15s}
.bc-card:hover{border-color:#caa23f;transform:translateY(-2px)}
.bc-card.sel{border-color:#3d6fa6;box-shadow:0 0 0 2px rgba(61,111,166,.35);background:#f3ead2}
.bc-card .art{margin:0 auto 10px;display:flex;justify-content:center;align-items:flex-end;min-height:64px}
.bc-card .amt{font-weight:bold;color:#3a2c12;font-size:15px}
.bc-card .price{color:#2c6aa0;font-weight:bold;margin-top:3px}
.bc-card .loyalty{color:#1f7a3a;font-size:12px;font-weight:bold;margin-top:4px}
.bc-card .save{color:#1f7a3a;font-size:12px;font-weight:bold}
.bc-badge-top{position:absolute;top:-11px;left:50%;transform:translateX(-50%);white-space:nowrap;font-size:11px;font-weight:bold;color:#fff;padding:2px 10px;border-radius:10px}
.bc-badge-top.pop{background:#a9842c}.bc-badge-top.best{background:#1f7a3a}
.bc-note{color:#6a5633;font-size:12px;margin:4px 0 14px}
.bc-terms{background:#efe0bd;border:1px solid #c9ac6e;border-radius:8px;padding:12px 14px;color:#3a2c12;display:flex;align-items:center;gap:9px}
.bc-terms a{color:#2c6aa0;font-weight:bold}
.bc-continue{text-align:right;margin-top:14px}
.bc-continue button{background:linear-gradient(#5a92c8,#3d6fa6);border:1px solid #2c537d;color:#fff;font-weight:bold;padding:11px 24px;border-radius:7px;cursor:pointer;font-size:14px}
.bc-continue button:disabled{opacity:.5;cursor:not-allowed}
.bc-msg{padding:12px 14px;border-radius:7px;margin:0 0 14px;font-weight:bold}
.bc-msg.ok{background:#1f5c2e;color:#eafff0}.bc-msg.err{background:#5c1f1f;color:#ffeaea}
</style>
<div class="maac-content bc-shop">
  <?php echo $bcHero; ?>
  <div class="CaptionContainer"><div class="Text">🛒 Selecionar Produto</div></div>
  <div class="bc-shop-body">
    <div class="bc-shop-bal">Seu saldo: <b><?php echo number_format($balance,0,',','.');?></b> Babilonia Coins (BC)</div>

    <?php if($success): ?><div class="bc-msg ok"><?php echo htmlspecialchars($success);?></div>
    <?php elseif($err): ?><div class="bc-msg err"><?php echo htmlspecialchars($err);?></div><?php endif; ?>

    <div class="bc-tabs"><a>🛒 Compras</a></div>
    <div class="bc-subtabs">
      <a class="<?php echo $openTab==='coins'?'active':'';?>" data-tab="coins"><svg viewBox="0 0 24 24"><ellipse cx="9" cy="8" rx="6" ry="3.2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M3 8v4c0 1.8 2.7 3.2 6 3.2s6-1.4 6-3.2V8" fill="none" stroke="currentColor" stroke-width="2"/></svg>Babilonia Coins</a>
      <a class="<?php echo $openTab==='vip'?'active':'';?>" data-tab="vip"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M2 8l4.5 3.5L12 4l5.5 7.5L22 8v9H2V8zm2 11h16v2H4z"/></svg>Tempo VIP</a>
    </div>

    <div class="bc-steps"><div class="st on">1</div><div class="ln"></div><div class="st">2</div><div class="ln"></div><div class="st">3</div></div>

    <!-- COINS -->
    <div id="tab-coins" class="shopTab" style="<?php echo $openTab==='coins'?'':'display:none';?>">
      <form method="post" action="<?php echo BASE_URL;?>index.php/points" class="bc-shop-form">
        <?php echo csrf();?>
        <input type="hidden" name="coins" class="selInput" value="">
        <div class="bc-grid">
          <?php foreach($coinPackages as $p): ?>
            <div class="bc-card" data-val="<?php echo (int)$p['coins'];?>">
              <div class="art"><svg viewBox="0 0 84 66" width="80" height="62" aria-hidden="true"><ellipse cx="28" cy="57" rx="24" ry="7.5" fill="#8a611d"/><ellipse cx="28" cy="53.5" rx="24" ry="7.5" fill="url(#bcGold)"/><ellipse cx="28" cy="51.4" rx="19" ry="4" fill="#fff6cf" opacity=".55"/><ellipse cx="25" cy="47" rx="19" ry="6.2" fill="#8a611d"/><ellipse cx="25" cy="44" rx="19" ry="6.2" fill="url(#bcGold)"/><ellipse cx="25" cy="42.2" rx="15" ry="3.3" fill="#fff6cf" opacity=".55"/><ellipse cx="31" cy="39" rx="14" ry="5" fill="#8a611d"/><ellipse cx="31" cy="36.4" rx="14" ry="5" fill="url(#bcGold)"/><ellipse cx="31" cy="34.9" rx="11" ry="2.8" fill="#fff6cf" opacity=".55"/><circle cx="59" cy="24" r="18" fill="url(#bcEmb)" stroke="#dcc9f5" stroke-width="2.5"/><ellipse cx="52" cy="16" rx="8" ry="4.5" fill="#fff" opacity=".22"/><text x="59" y="33" font-family="Cinzel,Georgia,serif" font-size="23" font-weight="900" fill="#fff" text-anchor="middle">B</text><path d="M75 6 l1.7 4.6 4.6 1.7 -4.6 1.7 -1.7 4.6 -1.7 -4.6 -4.6 -1.7 4.6 -1.7z" fill="#fff" opacity=".92"/></svg></div>
              <div class="amt"><?php echo number_format($p['coins'],0,',','.');?> BC</div>
              <div class="price"><?php echo htmlspecialchars($p['price']);?></div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="bc-note">* Os preços podem variar de acordo com a taxa de câmbio atual. (Modo teste: crédito imediato, sem pagamento real.)</div>
        <div class="bc-terms"><input type="checkbox" class="termsChk" name="accept_terms" value="1" id="t1"><label for="t1">Li e concordo com o <a href="<?php echo BASE_URL;?>index.php/documentos-legais#termos" target="_blank" rel="noopener">Contrato de Serviço</a> e a <a href="<?php echo BASE_URL;?>index.php/documentos-legais#privacidade" target="_blank" rel="noopener">Política de Privacidade</a>.</label></div>
        <div class="bc-continue"><button type="submit" class="continueBtn" disabled>Continuar &rsaquo;</button></div>
      </form>
    </div>

    <!-- TEMPO VIP -->
    <div id="tab-vip" class="shopTab" style="<?php echo $openTab==='vip'?'':'display:none';?>">
      <form method="post" action="<?php echo BASE_URL;?>index.php/points" class="bc-shop-form">
        <?php echo csrf();?>
        <input type="hidden" name="days" class="selInput" value="">
        <div class="bc-grid">
          <?php foreach($vipPackages as $p): ?>
            <div class="bc-card" data-val="<?php echo (int)$p['days'];?>">
              <?php if($p['badge']==='Mais Popular'): ?><span class="bc-badge-top pop">Mais Popular</span><?php elseif($p['badge']==='Melhor Custo-Benefício'): ?><span class="bc-badge-top best">Melhor Custo-Benefício</span><?php endif; ?>
              <div class="art"><?php echo crownArt((int)$p['tier']);?></div>
              <div class="amt"><?php echo (int)$p['days'];?> dias</div>
              <div class="price"><?php echo htmlspecialchars($p['price']);?></div>
              <div class="loyalty">+<?php echo (int)$p['loyalty'];?> Pontos de Lealdade</div>
              <?php if($p['save']): ?><div class="save"><?php echo htmlspecialchars($p['save']);?></div><?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="bc-note">* Tempo VIP = Premium Account. (Modo teste: aplicado imediatamente, sem pagamento real.)</div>
        <div class="bc-terms"><input type="checkbox" class="termsChk" name="accept_terms" value="1" id="t2"><label for="t2">Li e concordo com o <a href="<?php echo BASE_URL;?>index.php/documentos-legais#termos" target="_blank" rel="noopener">Contrato de Serviço Estendido</a> e a <a href="<?php echo BASE_URL;?>index.php/documentos-legais#privacidade" target="_blank" rel="noopener">Política de Privacidade</a>.</label></div>
        <div class="bc-continue"><button type="submit" class="continueBtn" disabled>Continuar &rsaquo;</button></div>
      </form>
    </div>
  </div>
</div>
<script>
(function(){
  document.querySelectorAll('.bc-shop-form').forEach(function(form){
    var cards=form.querySelectorAll('.bc-card'), inp=form.querySelector('.selInput'),
        terms=form.querySelector('.termsChk'), btn=form.querySelector('.continueBtn');
    function refresh(){ btn.disabled=!(inp.value && terms.checked); }
    cards.forEach(function(c){ c.addEventListener('click',function(){
      cards.forEach(x=>x.classList.remove('sel')); c.classList.add('sel'); inp.value=c.getAttribute('data-val'); refresh();
    });});
    terms.addEventListener('change',refresh);
  });
  document.querySelectorAll('.bc-subtabs a').forEach(function(t){ t.addEventListener('click',function(){
    document.querySelectorAll('.bc-subtabs a').forEach(x=>x.classList.remove('active')); t.classList.add('active');
    var v=t.getAttribute('data-tab');
    document.getElementById('tab-coins').style.display = v==='coins'?'':'none';
    document.getElementById('tab-vip').style.display = v==='vip'?'':'none';
  });});
})();
</script>
