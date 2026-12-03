<?php
/**
 * BabiloniaOT — Downloads (página do template "babilonia").
 * Rota: index.php/downloads
 * Ajuste os links de download quando o instalador do cliente estiver hospedado.
 */

defined('MYAAC') or die('Direct access not allowed!');

$title = 'Downloads';

// Quando hospedar o cliente, troque estes links.
$downloadWindows = '#'; // ex.: https://seudominio.com/downloads/BabiloniaOT-Setup.exe
$downloadFull    = '#'; // ex.: link do cliente completo (.zip)
$clientVersion   = '15.25';
?>
<style>
.dl-wrap{max-width:760px;margin:0 auto;}
.dl-hero{background:linear-gradient(#f3e4c0,#e7d3a6);border:1px solid #9c7b3a;border-radius:8px;
  padding:18px;margin:0 0 16px;text-align:center;color:#3a2c12;}
.dl-hero h3{margin:0 0 6px;color:#3d6fa6;font-size:20px;}
.dl-btn{display:inline-block;background:linear-gradient(#caa23f,#a9842c);border:1px solid #806018;
  color:#2a1f08;font-weight:bold;padding:12px 22px;border-radius:6px;text-decoration:none;margin:8px 6px 0;}
.dl-btn:hover{filter:brightness(1.08);}
.dl-btn.secondary{background:linear-gradient(#e7d3a6,#d8bf86);}
.dl-sec{background:linear-gradient(#f6ead0,#ead6ac);border:1px solid #9c7b3a;border-radius:8px;
  padding:14px 16px;margin:0 0 12px;color:#3a2c12;}
.dl-sec h4{margin:0 0 8px;color:#3d6fa6;font-size:15px;border-bottom:1px solid #c9ac6e;padding-bottom:6px;}
.dl-sec ul{margin:0;padding-left:18px;} .dl-sec li{margin:4px 0;line-height:1.4;}
.dl-note{font-size:12px;color:#6a5633;margin-top:6px;}
code{background:#e7d3a6;padding:1px 6px;border-radius:4px;color:#5a3f12;}
</style>
<div class="maac-content dl-wrap">
  <div class="CaptionContainer"><div class="Text">Baixar e Jogar</div></div>
  <div class="TableContent" style="padding:16px;">

    <div class="dl-hero">
      <h3>Cliente do BabiloniaOT</h3>
      <div>Versão <?php echo htmlspecialchars($clientVersion); ?></div>
      <a class="dl-btn" href="<?php echo htmlspecialchars($downloadWindows); ?>">Baixar para Windows</a>
      <a class="dl-btn secondary" href="<?php echo htmlspecialchars($downloadFull); ?>">Cliente completo (.zip)</a>
      <div class="dl-note">Os links serão ativados quando o instalador estiver hospedado.</div>
    </div>

    <div class="dl-sec">
      <h4>Como começar</h4>
      <ul>
        <li>Crie sua conta em <strong>Conta &rarr; Criar Conta</strong>.</li>
        <li>Baixe e extraia o cliente do BabiloniaOT.</li>
        <li>Abra o cliente, entre com sua conta e escolha seu personagem.</li>
        <li>Pegue seus Babilonia Coins em <strong>Loja &rarr; Comprar Babilonia Coins</strong>.</li>
      </ul>
    </div>

    <div class="dl-sec">
      <h4>Requisitos</h4>
      <ul>
        <li>Windows 7 ou superior (64 bits).</li>
        <li>Placa de vídeo com suporte a OpenGL.</li>
        <li>Conexão estável com a internet.</li>
      </ul>
    </div>

    <div class="dl-sec">
      <h4>Problemas para conectar?</h4>
      <ul>
        <li>Verifique se está usando o cliente oficial do BabiloniaOT (versão <?php echo htmlspecialchars($clientVersion); ?>).</li>
        <li>Confira seu login e senha em <strong>Conta &rarr; Minha Conta</strong>.</li>
        <li>Se o problema continuar, procure a equipe pelos canais oficiais.</li>
      </ul>
    </div>

  </div>
</div>
