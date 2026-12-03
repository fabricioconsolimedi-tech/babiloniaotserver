<?php
/**
 * BabiloniaOT — Baixar Cliente. Rota: index.php/download
 * Troque os links ($dlWindows / $tsWindows) quando os instaladores estiverem hospedados.
 */
defined('MYAAC') or die('Direct access not allowed!');
$title = 'Baixar Cliente';

// Quando hospedar os instaladores, troque "#" pela URL real.
$dlWindows = '#';   // ex.: https://seudominio.com/dl/BabiloniaOT-Setup.exe
$tsWindows = '';    // vazio = Testserver indisponível; coloque a URL quando houver um ativo.
?>
<style>
.dl-wrap{max-width:880px;margin:0 auto}
.dl-cap .Text{display:flex;align-items:center;gap:8px}
.dl-body{background:linear-gradient(#f6ead0,#ead6ac);border:1px solid #9c7b3a;border-top:0;border-radius:0 0 9px 9px;padding:18px}
.dl-intro{color:#4a3a1c;margin:0 0 16px;font-size:14px}
.dl-os{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
@media(max-width:720px){.dl-os{grid-template-columns:1fr}}
.dl-card{background:#efe4c6;border:1px solid #c9ac6e;border-radius:10px;padding:18px 14px;text-align:center}
.dl-card .ic{width:54px;height:54px;margin:0 auto 10px;display:flex;align-items:center;justify-content:center;color:#5a3f12}
.dl-card .ic svg{width:46px;height:46px}
.dl-card .os{font-family:var(--display);font-weight:700;color:#3a2c12;font-size:18px}
.dl-card .sub{color:#6a5633;font-size:12px;margin:3px 0 12px}
.dl-dlbtn{display:block;background:linear-gradient(#5a92c8,#3d6fa6);border:1px solid #2c537d;color:#fff !important;font-weight:bold;padding:10px 0;border-radius:7px;text-decoration:none}
.dl-dlbtn .dlico{color:#fff !important}
.dl-dlbtn:hover{filter:brightness(1.07)}
.dl-dlbtn .dlico{font-size:13px;margin-right:2px}
.dl-dlbtn.off{background:linear-gradient(#ded0ad,#cdbb8f);border-color:#b7a06b;color:#7a6a46;cursor:not-allowed;pointer-events:none}
.dl-sec{margin-top:22px}
.dl-two{display:grid;grid-template-columns:1fr 1fr;gap:0;background:#f3ead2;border:1px solid #c9ac6e;border-top:0}
@media(max-width:640px){.dl-two{grid-template-columns:1fr}}
.dl-col{padding:14px 16px}
.dl-col+.dl-col{border-left:1px solid #e3d3ab}
.dl-col h4{margin:0 0 10px;color:#3d6fa6;font-family:var(--display);font-size:14px;text-transform:uppercase;letter-spacing:.04em}
.dl-col .row{display:flex;gap:8px;margin:6px 0;font-size:13px;color:#3a2c12}
.dl-col .row b{color:#5a3f12;min-width:104px;display:inline-block}
.dl-feat{display:grid;grid-template-columns:1fr 1fr;gap:6px 22px;background:#f3ead2;border:1px solid #c9ac6e;border-top:0;padding:14px 16px}
@media(max-width:640px){.dl-feat{grid-template-columns:1fr}}
.dl-feat .f{display:flex;align-items:center;gap:9px;color:#3a2c12;font-size:13.5px}
.dl-feat .f::before{content:'';width:8px;height:8px;border-radius:50%;background:#1f7a3a;flex:0 0 auto}
.dl-ts{display:grid;grid-template-columns:230px 1fr;gap:16px;align-items:center;background:#f3ead2;border:1px solid #c9ac6e;border-top:0;padding:16px}
@media(max-width:640px){.dl-ts{grid-template-columns:1fr}}
.dl-ts .warn{color:#4a3a1c;font-size:13px;line-height:1.5}
.dl-ts .warn .alert{display:block;margin-top:8px;color:#b5651d;font-weight:600}
</style>
<div class="maac-content dl-wrap">

  <!-- BAIXAR CLIENTE -->
  <div class="CaptionContainer dl-cap"><div class="Text">&#11015; Baixar Cliente</div></div>
  <div class="dl-body">
    <p class="dl-intro">Baixe o cliente do <b>BabiloniaOT</b> para começar a jogar. Escolha seu sistema operacional abaixo.</p>
    <div class="dl-os">
      <div class="dl-card">
        <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="13" rx="1.5"/><path d="M8 20h8M12 17v3"/></svg></div>
        <div class="os">Windows</div><div class="sub">Windows 10/11 64-bit</div>
        <a class="dl-dlbtn" href="<?php echo htmlspecialchars($dlWindows ?: '#'); ?>"><span class="dlico">&#11015;</span> Baixar</a>
      </div>
      <div class="dl-card">
        <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="12" rx="1.5"/><path d="M2 20h20"/></svg></div>
        <div class="os">macOS</div><div class="sub">Em breve</div>
        <a class="dl-dlbtn off" href="#">Não Disponível</a>
      </div>
      <div class="dl-card">
        <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="1.5"/><path d="M6 9l3 3-3 3M12 15h5"/></svg></div>
        <div class="os">Linux</div><div class="sub">Em breve</div>
        <a class="dl-dlbtn off" href="#">Não Disponível</a>
      </div>
    </div>
  </div>

  <!-- REQUISITOS -->
  <div class="dl-sec">
    <div class="CaptionContainer dl-cap"><div class="Text">&#128737; Requisitos do Sistema</div></div>
    <div class="dl-two">
      <div class="dl-col">
        <h4>Mínimo</h4>
        <div class="row"><b>Sistema</b> Windows 10 64-bit</div>
        <div class="row"><b>CPU</b> Intel Core i3 ou equivalente</div>
        <div class="row"><b>RAM</b> 4 GB</div>
        <div class="row"><b>GPU</b> Compatível com DirectX 11</div>
        <div class="row"><b>Armazenamento</b> 2 GB disponíveis</div>
        <div class="row"><b>Rede</b> Conexão banda larga</div>
      </div>
      <div class="dl-col">
        <h4>Recomendado</h4>
        <div class="row"><b>Sistema</b> Windows 11 64-bit</div>
        <div class="row"><b>CPU</b> Intel Core i5 ou melhor</div>
        <div class="row"><b>RAM</b> 8 GB</div>
        <div class="row"><b>GPU</b> NVIDIA GTX 1050 ou melhor</div>
        <div class="row"><b>Armazenamento</b> SSD com 4 GB</div>
        <div class="row"><b>Rede</b> Conexão banda larga estável</div>
      </div>
    </div>
  </div>

  <!-- RECURSOS DO CLIENTE -->
  <div class="dl-sec">
    <div class="CaptionContainer dl-cap"><div class="Text">&#9889; Recursos do Cliente</div></div>
    <div class="dl-feat">
      <div class="f">Gráficos anti-serrilhados</div>
      <div class="f">Temas de UI personalizados</div>
      <div class="f">Minimapa integrado</div>
      <div class="f">Sistema de barra de ações</div>
      <div class="f">Auto-loot</div>
      <div class="f">Rastreador de quests</div>
      <div class="f">Navegador de mercado in-game</div>
      <div class="f">Captura de tela</div>
    </div>
  </div>

  <!-- LAUNCHER DO TESTSERVER -->
  <div class="dl-sec">
    <div class="CaptionContainer dl-cap"><div class="Text">&#129514; Launcher do Testserver</div></div>
    <div class="dl-ts">
      <div class="dl-card" style="margin:0">
        <div class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="13" rx="1.5"/><path d="M8 20h8M12 17v3"/></svg></div>
        <div class="os">Windows</div><div class="sub">Windows 10/11 64-bit</div>
        <a class="dl-dlbtn<?php echo $tsWindows===''?' off':''; ?>" href="<?php echo htmlspecialchars($tsWindows ?: '#'); ?>"><?php echo $tsWindows===''?'Não Disponível':'Baixar'; ?></a>
      </div>
      <div class="warn">
        Launcher separado, usado <b>apenas</b> para entrar no servidor de testes enquanto houver um ativo.
        <span class="alert">&#9888; Este NÃO é o cliente normal do jogo. Só baixe e use quando um servidor de testes for anunciado &mdash; caso contrário, use o cliente acima.</span>
      </div>
    </div>
  </div>

</div>
