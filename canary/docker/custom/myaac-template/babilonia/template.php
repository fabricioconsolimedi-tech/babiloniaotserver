<?php defined('MYAAC') or die('Direct access not allowed!'); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<?php echo template_place_holder('head_start'); ?>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="icon" type="image/svg+xml" href="<?php echo $template_path; ?>/images/favicon-b.svg?v=1" />
	<link rel="stylesheet" href="<?php echo $template_path; ?>/style.css?v=<?php echo @filemtime(__DIR__.'/style.css'); ?>" type="text/css" />
	<script type="text/javascript" src="tools/basic.js"></script>
	<script type="text/javascript"><?php require 'javascript.php'; ?></script>
	<?php echo template_place_holder('head_end'); ?>
</head>
<body>
<?php echo template_place_holder('body_start'); ?>
<?php
$menus = get_template_menus();
global $db, $logged, $account_logged;
try { $onlineCount = (int)$db->query('SELECT COUNT(*) FROM `players_online`')->fetchColumn(); }
catch (\Throwable $e) { $onlineCount = (isset($status['online']) && $status['online']) ? (int)$status['players'] : 0; }
$babiloniaIsStaff = false;
if (!empty($logged) && isset($account_logged) && $account_logged && $account_logged->isLoaded()) {
    if (function_exists('admin') && admin()) { $babiloniaIsStaff = true; }
    else { try { $babiloniaIsStaff = ((int)$db->query('SELECT COALESCE(MAX(`group_id`),0) FROM `players` WHERE `account_id` = '.(int)$account_logged->getId().';')->fetchColumn()) >= 3; } catch (\Throwable $e) {} }
}
?>
<?php $i18n = [
  'Here you can get detailed information about a certain player on BabiloniaOT.' => '',
  'Latest News' => 'Últimas Notícias', 'News Archive' => 'Arquivo de Notícias', 'Changelog' => 'Mudanças',
  'Account Management' => 'Gerenciamento de Conta', 'My Account' => 'Minha Conta',
  'Register Account' => 'Registrar Conta', 'Create Account' => 'Criar Conta', 'Create Character' => 'Criar Personagem',
  'Delete Character' => 'Deletar Personagem', 'Change Info' => 'Alterar Informações',
  'Change Information' => 'Alterar Informações', 'Change Password' => 'Alterar Senha', 'Change Email' => 'Alterar E-mail',
  'Change E-mail' => 'Alterar E-mail', 'Logout' => 'Sair', 'Lost Account?' => 'Conta Perdida?',
  'General Information' => 'Informações Gerais', 'Characters' => 'Personagens', 'Character' => 'Personagem',
  'Who is Online?' => 'Quem está Online?', 'Who Is Online?' => 'Quem está Online?', 'Highscores' => 'Rankings',
  'Last Kills' => 'Últimas Mortes', 'Houses' => 'Casas', 'Guilds' => 'Guildas', 'Guild' => 'Guilda',
  'New guild. Leader must edit this text :)' => 'Guilda nova. O líder deve editar este texto :)',
  'Canary Docker Quickstart' => 'Bem-vindo ao BabiloniaOT!',
  'Your local Canary server is ready to use.' => 'O servidor está no ar! Crie sua conta, baixe o cliente e comece sua jornada — sofrendo desde o level 1.',
  'MyAAC installed. (:' => 'Site instalado e configurado. (:',
  'The Leader' => 'Líder', 'Vice-Leader' => 'Vice-Líder', 'Vice Leader' => 'Vice-Líder',
  'Leader' => 'Líder', 'Member' => 'Membro', 'Members' => 'Membros',
  'Support in game' => 'Equipe', 'Support In Game' => 'Equipe',
  'Lost Account' => 'Conta Perdida',
  'Account maker is not configured to send e-mails, you can\'t use Lost Account Interface. Contact with admin to get help.' => 'O envio de e-mails não está configurado, então a recuperação automática está indisponível no momento. Entre em contato com a equipe para obter ajuda.',
  'Bans list' => 'Banimentos', 'Ban List' => 'Banimentos', 'Bans' => 'Banimentos', 'Team' => 'Equipe', 'Monsters' => 'Monstros', 'Spells' => 'Magias',
  'Server Info' => 'Info do Servidor', 'Commands' => 'Comandos', 'Server Rules' => 'Regras do Servidor',
  'Rules' => 'Regras', 'Downloads' => 'Download', 'Download' => 'Download', 'Gallery' => 'Galeria',
  'Buy Points' => 'Comprar Coins', 'Shop Offer' => 'Loja', 'Shop History' => 'Histórico da Loja',
  'Forum' => 'Fórum', 'FAQ' => 'Perguntas Frequentes',
  'Account Name' => 'Nome da Conta', 'Account Status' => 'Status da Conta', 'Email Address' => 'Endereço de E-mail',
  'E-mail Address' => 'Endereço de E-mail', 'Last Login' => 'Último Login', 'Created' => 'Criado em',
  'Free Account' => 'Conta Grátis', 'Premium Account' => 'Conta Premium', 'Registered' => 'Registrado',
  'Name' => 'Nome', 'Level' => 'Nível', 'Vocation' => 'Vocação', 'World' => 'Mundo', 'Points' => 'Pontos',
  'Experience' => 'Experiência', 'Status' => 'Status', 'Rank' => 'Posição', 'Online' => 'Online', 'Offline' => 'Offline',
  'Password' => 'Senha', 'Email' => 'E-mail', 'Submit' => 'Enviar', 'Save' => 'Salvar', 'Search' => 'Buscar',
  'Back' => 'Voltar', 'Yes' => 'Sim', 'No' => 'Não', 'Edit' => 'Editar', 'Delete' => 'Deletar', 'Hide' => 'Ocultar',
  'Show' => 'Mostrar', 'Comment on this news' => 'Comentar esta notícia',
  'Server Online' => 'Servidor Online', 'Server Offline' => 'Servidor Offline',
  'Players Online' => 'Jogadores Online', 'Welcome' => 'Bem-vindo',
  'You don\'t have Premium Account' => 'Você não tem Conta Premium',
  'Your account page' => 'Sua página de conta',
  'Public Information' => 'Informações Públicas', 'Real name' => 'Nome Real', 'Location' => 'Localização',
  'Account Logs' => 'Registros da Conta', 'Account Information' => 'Informações da Conta',
  'Welcome to your account page' => 'Bem-vindo à sua página de conta',
  'You can register your account for increased protection. Click on' => 'Você pode registrar sua conta para mais proteção. Clique em',
  'and get your free recovery key today!' => 'e receba sua chave de recuperação grátis hoje!',
  'Please logout before attempting to create a new account.' => 'Saia da sua conta antes de criar uma nova conta.',
  'Create a new account' => 'Criar uma nova conta', 'Login' => 'Entrar',
  'player online' => 'jogador online', 'players online' => 'jogadores online',
  'No characters' => 'Nenhum personagem', 'Guild' => 'Guilda', 'Town' => 'Cidade', 'Sex' => 'Sexo',
  'Last seen' => 'Visto por último', 'Comment' => 'Comentário',
  'Recovery Key' => 'Chave de Recuperação', 'Confirm Password' => 'Confirmar Senha', 'Repeat Password' => 'Repetir Senha',
  // Formularios de conta (rotulos)
  'Current Password' => 'Senha Atual', 'New Password' => 'Nova Senha', 'New Password Again' => 'Repita a Nova Senha',
  'Change Email Address' => 'Alterar Endereço de E-mail', 'New Email Address' => 'Novo Endereço de E-mail',
  'Change Public Information' => 'Alterar Informações Públicas', 'Country' => 'País',
  'Character Name' => 'Nome do Personagem', 'Generate recovery key' => 'Gerar Chave de Recuperação',
  // Formularios de conta (textos de ajuda)
  'Please enter your current password and a new password. For your security, please enter the new password twice.' => 'Informe sua senha atual e uma nova senha. Por segurança, digite a nova senha duas vezes.',
  'Please enter your password and the new email address. Make sure that you enter a valid email address which you have access to.' => 'Informe sua senha e o novo e-mail. Use um e-mail válido ao qual você tenha acesso.',
  'For security reasons, the actual change will be finalised after a waiting period of 2 days.' => 'Por segurança, a alteração só será concluída após um período de espera de 2 dias.',
  'Here you can tell other players about yourself. This information will be displayed alongside the data of your characters. If you do not want to fill in a certain field, just leave it blank.' => 'Aqui você pode contar sobre você para outros jogadores. Estas informações aparecem junto aos dados dos seus personagens. Se não quiser preencher algum campo, deixe em branco.',
  'To delete a character enter the name of the character and your password.' => 'Para deletar um personagem, informe o nome do personagem e sua senha.',
  'To generate recovery key for your account please enter your password.' => 'Para gerar a chave de recuperação da sua conta, informe sua senha.',
  // Pagina do personagem
  'Magic Level' => 'Nível de Magia', 'Achievement Points' => 'Pontos de Conquista',
  'Loyalty Title' => 'Título de Lealdade', 'Residence' => 'Residência', 'House' => 'Casa',
  'Guild Membership' => 'Guilda', 'Married to' => 'Casado(a) com', 'Former Names' => 'Nomes Anteriores',
  'Last Login' => 'Último Login', 'Account Status' => 'Status da Conta',
  // Telas de confirmacao (alterar e-mail / chave de recuperacao)
  'New Email Address Requested' => 'Alteração de E-mail Solicitada',
  'You have requested to change your email address to' => 'Você solicitou alterar seu e-mail para',
  'The actual change will take place after' => 'A alteração só será efetivada após',
  'during which you can cancel the request at any time.' => 'período no qual você poderá cancelar a solicitação a qualquer momento.',
  'Account Registered' => 'Conta Registrada', 'Important' => 'Importante',
  'Thank you for registering your account! You can now recover your account if you have lost access to the assigned email address by using the following' => 'Obrigado por registrar sua conta! Agora você pode recuperá-la caso perca o acesso ao e-mail cadastrado, usando a chave abaixo',
  'Write down this recovery key carefully.' => 'Anote esta chave de recuperação com cuidado.',
  'Store it at a safe place!' => 'Guarde-a em um local seguro!',
  // Tela de sucesso ao criar personagem
  'Character Created' => 'Personagem Criado', 'The character' => 'O personagem', 'has been created' => 'foi criado',
  'Please select the outfit when you log in for the first time' => 'Escolha o visual do seu personagem ao entrar no jogo pela primeira vez',
  'See you on BabiloniaOT' => 'Nos vemos no BabiloniaOT',
  // Criacao de guilda (mensagem nativa)
  'Created guild' => 'Guilda Criada', 'Congratulations' => 'Parabéns',
  'You have created guild' => 'Você criou a guilda',
  'is leader of this guild. Now you can invite players, change picture, description and motd of guild. Press submit to open guild manager.' => 'é o líder desta guilda. Agora você pode convidar jogadores e alterar a imagem, a descrição e o MOTD. Clique em Enviar para abrir o gerenciador da guilda.',
  // Gerenciador de guilda (nativo)
  'Welcome to guild manager' => 'Bem-vindo ao gerenciador da guilda',
  'Here you can change names of ranks, delete and add ranks, pass leadership to other guild member and delete guild.' => 'Aqui você pode alterar nomes de cargos, adicionar e excluir cargos, passar a liderança para outro membro e deletar a guilda.',
  'Option' => 'Opção', 'Description' => 'Descrição',
  'Pass Leadership' => 'Passar Liderança', 'Delete Guild' => 'Deletar Guilda',
  'Change Description' => 'Alterar Descrição', 'Change MOTD' => 'Alterar MOTD', 'Change guild logo' => 'Alterar Logo da Guilda',
  'Pass leadership of guild to other guild member.' => 'Passa a liderança da guilda para outro membro.',
  'Delete guild, kick all members.' => 'Deleta a guilda e remove todos os membros.',
  'Change description of guild.' => 'Altera a descrição da guilda.',
  'Change MOTD of guild.' => 'Altera o MOTD (mensagem do dia) da guilda.',
  'Upload new guild logo.' => 'Envia um novo logo para a guilda.',
  'Add new rank' => 'Adicionar novo cargo', 'New rank name' => 'Nome do novo cargo',
  'Change rank names and levels' => 'Alterar nomes e níveis dos cargos',
  'ID/Delete Rank' => 'ID/Excluir', 'Level of RANK in guild' => 'Nível do CARGO na guilda',
  'Leader (3)' => 'Líder (3)', 'Vice (2)' => 'Vice (2)', 'Member (1)' => 'Membro (1)',
  'Add' => 'Adicionar', 'Save All' => 'Salvar Tudo', 'Ranks info' => 'Informações dos cargos',
  'Rank Deleted' => 'Cargo Excluído',
  'has been deleted. Players with this rank has now other rank.' => 'foi excluído. Os jogadores com esse cargo agora têm outro cargo.',
  'Rank Added' => 'Cargo Adicionado', 'has been added to guild.' => 'foi adicionado à guilda.',
  'Guild ranks has been updated.' => 'Os cargos da guilda foram atualizados.',
  'Invite/Cancel Invitation/Kick Player from guild' => 'Convidar / Cancelar convite / Expulsar jogador da guilda',
  'Change ranks of all players in guild' => 'Alterar o cargo de todos os jogadores da guilda',
  'Delete guild or pass leadership to other guild member' => 'Deletar a guilda ou passar a liderança para outro membro',
  'Change names, levels (leader, vice, member), add and delete ranks' => 'Alterar nomes, níveis (líder, vice, membro), adicionar e excluir cargos',
  'Change MOTD, logo and description of guild' => 'Alterar MOTD, logo e descrição da guilda',
  'Be a member of guild' => 'Ser membro da guilda',
  'You are not logged. You can\'t manage guild.' => 'Você não está logado. Faça login para gerenciar a guilda.',
  // Tela de logout
  'Logout Successful' => 'Logout realizado com sucesso',
  'You have logged out of your account. In order to view your account you need to log in again.' => 'Você saiu da sua conta. Para acessar sua conta novamente, faça login.',
  'You have logged out of your  account. In order to view your account you need to' => 'Você saiu da sua conta. Para acessar sua conta novamente, faça',
  'You have logged out of your account. In order to view your account you need to' => 'Você saiu da sua conta. Para acessar sua conta novamente, faça',
  'log in' => 'login', 'again' => 'novamente',
]; ?>


<!-- ICONES ORIGINAIS -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
  <symbol id="f-br" viewBox="0 0 24 16"><rect width="24" height="16" fill="#009b3a"/><path d="M12 2 22 8 12 14 2 8z" fill="#fedf00"/><circle cx="12" cy="8" r="3.3" fill="#002776"/></symbol>
  <symbol id="f-us" viewBox="0 0 24 16"><rect width="24" height="16" fill="#fff"/><g fill="#b22234"><rect width="24" height="2.28"/><rect y="4.57" width="24" height="2.28"/><rect y="9.14" width="24" height="2.28"/><rect y="13.7" width="24" height="2.3"/></g><rect width="10.5" height="8.85" fill="#3c3b6e"/></symbol>
  <symbol id="f-es" viewBox="0 0 24 16"><rect width="24" height="16" fill="#aa151b"/><rect y="4" width="24" height="8" fill="#f1bf00"/></symbol>
  <symbol id="i-crest" viewBox="0 0 64 64"><path d="M32 3 59 13v21c0 15-11 24-27 27C16 58 5 49 5 34V13z" fill="#efe0bd" stroke="currentColor" stroke-width="2.5"/><path d="M22 25h20v4l-4 3 4 3v4H22v-4l4-3-4-3z" fill="currentColor"/><path d="M32 14l3 6 6 .6-4.5 4 1.4 6.4L32 34l-5.9 3 1.4-6.4-4.5-4 6-.6z" fill="#8a6a2e"/></symbol>
  <symbol id="i-sword" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M50 10 30 30l-4 4 4 4 4-4L54 14z" fill="currentColor" stroke="none"/><path d="M30 34 14 50"/><path d="M18 46l-6 6 4 4 6-6" fill="currentColor" stroke="none"/><path d="M24 44l-4 4"/></symbol>
  <symbol id="i-shield" viewBox="0 0 64 64"><path d="M32 6 54 13v16c0 15-10 23-22 29C20 52 10 44 10 29V13z" fill="none" stroke="currentColor" stroke-width="3"/><path d="M32 14v34M18 22h28" stroke="currentColor" stroke-width="3" fill="none"/></symbol>
  <symbol id="i-potion" viewBox="0 0 64 64" stroke="currentColor" stroke-width="3" fill="none"><path d="M27 8h10v10l9 20a10 10 0 0 1-9 14H27a10 10 0 0 1-9-14l9-20z"/><path d="M20 36h24"/></symbol>
  <symbol id="i-scroll" viewBox="0 0 64 64" stroke="currentColor" stroke-width="3" fill="none"><rect x="16" y="12" width="32" height="40" rx="3"/><path d="M12 16a4 4 0 0 1 8 0v32M52 48a4 4 0 0 1-8 0V16"/><path d="M24 24h16M24 32h16M24 40h10"/></symbol>
  <symbol id="i-coin" viewBox="0 0 64 64"><circle cx="32" cy="32" r="22" fill="none" stroke="currentColor" stroke-width="3"/><circle cx="32" cy="32" r="15" fill="none" stroke="#8a6a2e" stroke-width="2"/><path d="M27 24h8a5 5 0 0 1 0 10h-8m0-10v16" stroke="currentColor" stroke-width="3" fill="none"/></symbol>
  <symbol id="i-dragon" viewBox="0 0 64 64" fill="currentColor"><path d="M8 40c6-2 10-8 10-8s-4 1-7-1c5-1 9-6 9-6-2 0-5-1-5-1 7-2 12-9 12-9l3 6 10-4-3 7 10 1-7 5 6 6-9-1 2 9-7-6-5 8-3-9-9 4z"/></symbol>
  <symbol id="i-skull" viewBox="0 0 64 64" stroke="currentColor" stroke-width="3" fill="none"><path d="M16 30a16 16 0 0 1 32 0v8l-4 4v6H24v-6l-4-4z"/><circle cx="25" cy="30" r="4" fill="currentColor"/><circle cx="39" cy="30" r="4" fill="currentColor"/><path d="M30 44v4M34 44v4"/></symbol>
  <symbol id="i-castle" viewBox="0 0 64 64" stroke="currentColor" stroke-width="3" fill="none"><path d="M12 54V26l5-4 5 4V18h4v6l6-5 6 5v-6h4v8l5-4 5 4v28z"/><rect x="28" y="40" width="8" height="14" fill="currentColor"/></symbol>
  <symbol id="i-helm" viewBox="0 0 64 64" stroke="currentColor" stroke-width="3" fill="none"><path d="M16 28a16 16 0 0 1 32 0v16a6 6 0 0 1-6 6H22a6 6 0 0 1-6-6z"/><path d="M16 34h32M30 34v16M34 34v16"/></symbol>
  <symbol id="i-gem" viewBox="0 0 64 64" stroke="currentColor" stroke-width="2.5" fill="none"><path d="M20 14h24l10 14-22 24L10 28z"/><path d="M10 28h44M24 14l8 38M40 14l-8 38"/></symbol>
  <symbol id="i-down" viewBox="0 0 64 64" stroke="currentColor" stroke-width="3" fill="none"><path d="M32 12v28M20 30l12 12 12-12"/><path d="M14 50h36"/></symbol>
  <symbol id="i-discord" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4.4A17 17 0 0 0 15.8 3l-.3.5a14 14 0 0 1 3.7 1.3 13 13 0 0 0-11.3 0A14 14 0 0 1 11.6 3.5L11.2 3A17 17 0 0 0 7 4.4C3.9 9 3 13.6 3.4 18a17 17 0 0 0 5.2 2.6l.6-1a11 11 0 0 1-1.8-.9l.4-.3a12 12 0 0 0 10.4 0l.4.3a11 11 0 0 1-1.8.9l.6 1A17 17 0 0 0 23 18c.5-5.2-.9-9.7-3-13.6zM9.5 15.3c-1 0-1.9-1-1.9-2.1 0-1.2.8-2.1 1.9-2.1s1.9 1 1.9 2.1-.9 2.1-1.9 2.1zm5 0c-1 0-1.9-1-1.9-2.1 0-1.2.9-2.1 1.9-2.1s1.9 1 1.9 2.1-.9 2.1-1.9 2.1z"/></symbol>
</defs></svg>

<div id="bgart"></div>

<!-- BANNER -->
<div class="banner-top"></div>

<!-- BARRA DE ACESSO RAPIDO -->
<div class="quickbar"><div class="qin">
  <a href="#"><svg class="qi"><use href="#i-discord"/></svg>Discord</a>
  <a href="<?php echo getLink('download'); ?>"><svg class="qi"><use href="#i-down"/></svg>Download</a>
  <span class="qsep"></span>
  <a class="qonline" href="<?php echo getLink('worlds'); ?>"><svg class="qi"><use href="#i-helm"/></svg><b><?php echo $onlineCount; ?></b> Online</a>
  <span class="qsep"></span>
  <span class="qflags"><svg viewBox="0 0 24 16"><use href="#f-br"/></svg></span>
</div></div>

<!-- CORPO -->
<div class="page">
  <!-- MENU LATERAL -->
  <aside class="side">
    <div class="box">
      <div class="bhead blue2">Entrar</div>
      <div class="bbody">
        <?php global $logged, $account_logged; if ($logged && $account_logged && $account_logged->isLoaded()): ?>
          <div class="bc-logged">Logado como <b><?php echo htmlspecialchars($account_logged->getEMail()); ?></b></div>
          <a class="btn blue dlbtn" href="<?php echo getLink('account/manage'); ?>">Minha Conta</a>
          <a class="btn red dlbtn" href="<?php echo getLink('account/logout'); ?>" style="margin-top:8px">Sair</a>
        <?php else: ?>
          <a class="btn blue dlbtn" href="<?php echo getLink('account/manage'); ?>">Entrar</a>
          <a class="btn blue dlbtn" href="<?php echo getLink('criar-conta'); ?>" style="margin-top:8px">Criar Conta</a>
        <?php endif; ?>
      </div>
    </div>
    <a class="btn green dlbtn" href="<?php echo getLink('download'); ?>" style="padding:12px"><svg style="width:16px;height:16px" aria-hidden="true"><use href="#i-down"/></svg>Download</a>
    <?php foreach($config['menu_categories'] as $cid => $cat):
        if (($cid != MENU_CATEGORY_SHOP || ($config['gifts_system'] ?? true)) && !empty($config['menus'][$cid])): ?>
    <nav class="menugroup">
      <div class="ghead blue" data-toggle><?php echo $cat['name']; ?><span class="chev">&#9662;</span></div>
      <div class="items">
        <?php foreach($config['menus'][$cid] as $label => $route): ?>
        <a class="mi" href="<?php echo getLink($route); ?>"><span class="islot sm"><svg><use href="#i-scroll"/></svg></span><?php echo $label; ?></a>
        <?php endforeach; ?>
      </div>
    </nav>
    <?php endif; endforeach; ?>
    <nav class="menugroup">
      <div class="ghead blue" data-toggle>Custom<span class="chev">&#9662;</span></div>
      <div class="items">
        <a class="mi disabled" href="#" onclick="return false;"><span class="islot sm"><svg><use href="#i-scroll"/></svg></span>Tarefas Vinculadas<span class="unavail">Indispon&iacute;vel</span></a>
        <a class="mi disabled" href="#" onclick="return false;"><span class="islot sm"><svg><use href="#i-castle"/></svg></span>Castelo<span class="unavail">Indispon&iacute;vel</span></a>
      </div>
    </nav>
    <nav class="menugroup">
      <div class="ghead blue" data-toggle>Suporte<span class="chev">&#9662;</span></div>
      <div class="items">
        <a class="mi" href="<?php echo getLink('team'); ?>"><span class="islot sm"><svg><use href="#i-helm"/></svg></span>Equipe</a>
        <a class="mi" href="<?php echo getLink('faq'); ?>"><span class="islot sm"><svg><use href="#i-scroll"/></svg></span>Perguntas Frequentes</a>
        <a class="mi" href="<?php echo getLink('regras'); ?>"><span class="islot sm"><svg><use href="#i-scroll"/></svg></span>Regras</a>
        <?php if (!empty($babiloniaIsStaff)): ?><a class="mi" href="<?php echo getLink('gerenciar-suporte'); ?>" style="background:linear-gradient(180deg,#e7d8b0,#d8c187)"><span class="islot sm"><svg><use href="#i-helm"/></svg></span>Gest&atilde;o de Suporte</a><?php endif; ?>
      </div>
    </nav>
    <nav class="menugroup">
      <div class="ghead blue" data-toggle>Bazar de Chars<span class="chev">&#9662;</span></div>
      <div class="items">
        <a class="mi disabled" href="#" onclick="return false;"><span class="islot sm"><svg><use href="#i-coin"/></svg></span>Leil&otilde;es Atuais<span class="unavail">Indispon&iacute;vel</span></a>
        <a class="mi disabled" href="#" onclick="return false;"><span class="islot sm"><svg><use href="#i-scroll"/></svg></span>Hist&oacute;rico de Leil&otilde;es<span class="unavail">Indispon&iacute;vel</span></a>
      </div>
    </nav>
  </aside>

  <!-- CONTEUDO REAL DO MYAAC -->
  <main class="main">
    <div class="sectitle"><svg><use href="#i-scroll"/></svg><h2><?php $__ht = array_map(function($p) use ($i18n){ $p=trim($p); return $i18n[$p] ?? $p; }, explode(' - ', (string)$title)); echo implode(' - ', $__ht); ?></h2></div>
    <div class="maac-content">
      <?php echo tickers() . template_place_holder('center_top') . $content; ?>
    </div>
  </main>

  <!-- COLUNA DIREITA -->
  <aside class="side right">
    <div class="box">
      <div class="bhead blue2">&#10022; WEBSHOP &#10022;</div>
      <div class="bbody" style="text-align:center">
        <div class="ws-art"><svg viewBox="0 0 230 126" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <defs>
            <linearGradient id="wGold" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#fff0b6"/><stop offset=".45" stop-color="#ecc352"/><stop offset="1" stop-color="#9c6a16"/></linearGradient>
            <linearGradient id="wWood" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#6a4423"/><stop offset="1" stop-color="#36200d"/></linearGradient>
            <linearGradient id="wWoodLid" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#7c5631"/><stop offset="1" stop-color="#452a14"/></linearGradient>
            <radialGradient id="wEmb" cx=".35" cy=".28" r=".85"><stop offset="0" stop-color="#9a6ee2"/><stop offset="1" stop-color="#432a82"/></radialGradient>
            <radialGradient id="wGlow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffd98a" stop-opacity=".9"/><stop offset="1" stop-color="#ffd98a" stop-opacity="0"/></radialGradient>
            <radialGradient id="wInner" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#fff6cf"/><stop offset="1" stop-color="#eec24a" stop-opacity="0"/></radialGradient>
            <radialGradient id="wgB" cx=".35" cy=".3" r=".85"><stop offset="0" stop-color="#cfeeff"/><stop offset="1" stop-color="#2a6fb0"/></radialGradient>
            <radialGradient id="wgR" cx=".35" cy=".3" r=".85"><stop offset="0" stop-color="#ffcccc"/><stop offset="1" stop-color="#b02a3a"/></radialGradient>
            <radialGradient id="wgG" cx=".35" cy=".3" r=".85"><stop offset="0" stop-color="#ccffd4"/><stop offset="1" stop-color="#2f8a46"/></radialGradient>
            <radialGradient id="wgP" cx=".35" cy=".3" r=".85"><stop offset="0" stop-color="#e8ccff"/><stop offset="1" stop-color="#7a3cb0"/></radialGradient>
          </defs>
          <ellipse class="ws-glow" cx="115" cy="58" rx="112" ry="60" fill="url(#wGlow)"/>
          <g class="ws-rays" opacity=".3" fill="url(#wGold)">
            <path d="M115,58 L111,-2 L119,-2 Z"/>
            <path d="M115,58 L111,-2 L119,-2 Z" transform="rotate(45 115 58)"/>
            <path d="M115,58 L111,-2 L119,-2 Z" transform="rotate(90 115 58)"/>
            <path d="M115,58 L111,-2 L119,-2 Z" transform="rotate(135 115 58)"/>
            <path d="M115,58 L111,-2 L119,-2 Z" transform="rotate(180 115 58)"/>
            <path d="M115,58 L111,-2 L119,-2 Z" transform="rotate(225 115 58)"/>
            <path d="M115,58 L111,-2 L119,-2 Z" transform="rotate(270 115 58)"/>
            <path d="M115,58 L111,-2 L119,-2 Z" transform="rotate(315 115 58)"/>
          </g>
          <!-- baú -->
          <path d="M66,72 L71,46 Q115,35 159,46 L164,72 Z" fill="url(#wWoodLid)" stroke="#3a2410" stroke-width="1.4"/>
          <path d="M71,46 Q115,35 159,46" fill="none" stroke="url(#wGold)" stroke-width="3" stroke-linecap="round"/>
          <ellipse cx="115" cy="73" rx="47" ry="11" fill="url(#wInner)" opacity=".95"/>
          <rect x="62" y="75" width="106" height="37" rx="5" fill="url(#wWood)" stroke="#3a2410" stroke-width="1.4"/>
          <rect x="62" y="75" width="106" height="7" rx="3" fill="url(#wGold)" stroke="#8a611d"/>
          <rect x="62" y="75" width="9" height="37" rx="2" fill="url(#wGold)" stroke="#8a611d"/>
          <rect x="159" y="75" width="9" height="37" rx="2" fill="url(#wGold)" stroke="#8a611d"/>
          <rect x="108" y="89" width="14" height="15" rx="2" fill="url(#wGold)" stroke="#8a611d"/>
          <circle cx="115" cy="97" r="2.2" fill="#5a3f12"/>
          <!-- ouro transbordando -->
          <ellipse cx="94" cy="71" rx="15" ry="5" fill="url(#wGold)" stroke="#8a611d"/>
          <ellipse cx="130" cy="70" rx="15" ry="5" fill="url(#wGold)" stroke="#8a611d"/>
          <ellipse cx="112" cy="67" rx="19" ry="5.5" fill="url(#wGold)" stroke="#8a611d"/>
          <ellipse cx="112" cy="65" rx="12" ry="2.5" fill="#fff6cf" opacity=".5"/>
          <ellipse cx="73" cy="95" rx="7" ry="7" fill="url(#wGold)" stroke="#8a611d"/>
          <ellipse cx="158" cy="101" rx="7" ry="7" fill="url(#wGold)" stroke="#8a611d"/>
          <!-- moedas voando -->
          <ellipse cx="40" cy="50" rx="8" ry="8" fill="url(#wGold)" stroke="#8a611d" transform="rotate(-20 40 50)"/>
          <ellipse cx="196" cy="44" rx="7.5" ry="7.5" fill="url(#wGold)" stroke="#8a611d" transform="rotate(18 196 44)"/>
          <ellipse cx="30" cy="92" rx="6" ry="6" fill="url(#wGold)" stroke="#8a611d" transform="rotate(12 30 92)"/>
          <ellipse cx="205" cy="92" rx="6" ry="6" fill="url(#wGold)" stroke="#8a611d" transform="rotate(-14 205 92)"/>
          <!-- gemas -->
          <g transform="translate(90,62)"><path d="M0,-8 L6,0 L0,8 L-6,0 Z" fill="url(#wgB)" stroke="#fff" stroke-opacity=".5"/></g>
          <g transform="translate(140,60)"><path d="M0,-7 L5,0 L0,7 L-5,0 Z" fill="url(#wgG)" stroke="#fff" stroke-opacity=".5"/></g>
          <g transform="translate(72,78)"><path d="M0,-6 L4,0 L0,6 L-4,0 Z" fill="url(#wgP)" stroke="#fff" stroke-opacity=".5"/></g>
          <g transform="translate(156,80)"><path d="M0,-6 L4,0 L0,6 L-4,0 Z" fill="url(#wgR)" stroke="#fff" stroke-opacity=".5"/></g>
          <!-- moeda B em destaque -->
          <g transform="translate(115,49)">
            <circle r="24" fill="url(#wEmb)" stroke="#ffe9a8" stroke-width="3.5"/>
            <ellipse cx="-8" cy="-10" rx="9" ry="5.5" fill="#fff" opacity=".22"/>
            <text y="10" font-family="Cinzel,Georgia,serif" font-size="27" font-weight="900" fill="#fff" text-anchor="middle">B</text>
          </g>
          <!-- faíscas -->
          <g transform="translate(150,28)"><g class="ws-spark"><path d="M0,-9 L2.2,-2.2 L9,0 L2.2,2.2 L0,9 L-2.2,2.2 L-9,0 L-2.2,-2.2 Z" fill="#fff"/></g></g>
          <g transform="translate(72,34)"><g class="ws-spark s2"><path d="M0,-7 L1.7,-1.7 L7,0 L1.7,1.7 L0,7 L-1.7,1.7 L-7,0 L-1.7,-1.7 Z" fill="#ffe9a8"/></g></g>
          <g transform="translate(188,70)"><g class="ws-spark s3"><path d="M0,-6 L1.5,-1.5 L6,0 L1.5,1.5 L0,6 L-1.5,1.5 L-6,0 L-1.5,-1.5 Z" fill="#fff"/></g></g>
        </svg></div>
        <div class="exc">Conteúdo Exclusivo</div>
        <a class="btn orange dlbtn" href="<?php echo getLink('points'); ?>">Obter Babilonia Coins</a>
      </div>
    </div>
    <div class="box">
      <div class="bhead blue2">Boosted</div>
      <div class="bbody">
        <?php
          $bstBoss = "—"; $bstCreature = "—";
          $bstBossImg = ""; $bstCreatureImg = "";
          $outfitBase = function_exists('setting') ? (string)setting('core.outfit_images_url') : '';
          if ($outfitBase === '') $outfitBase = 'https://outfit-images.ots.me/latest/outfit.php';
          $bstOutfitUrl = function($row) use ($outfitBase) {
            $lt = (int)($row['looktype'] ?? 0);
            if ($lt <= 0) return '';
            $u = $outfitBase . '?id=' . $lt;
            if (!empty($row['lookaddons'])) $u .= '&addons=' . (int)$row['lookaddons'];
            $u .= '&head=' . (int)($row['lookhead'] ?? 0) . '&body=' . (int)($row['lookbody'] ?? 0) . '&legs=' . (int)($row['looklegs'] ?? 0) . '&feet=' . (int)($row['lookfeet'] ?? 0);
            if (!empty($row['lookmount'])) $u .= '&mount=' . (int)$row['lookmount'];
            return $u;
          };
          try {
            global $db;
            $r = $db->query('SELECT * FROM `boosted_boss` LIMIT 1')->fetch();
            if ($r) { $n = trim((string)($r['boostname'] ?? ($r['name'] ?? ''))); if ($n !== '' && strtolower($n) !== 'default') $bstBoss = $n; $bstBossImg = $bstOutfitUrl($r); }
            $r = $db->query('SELECT * FROM `boosted_creature` LIMIT 1')->fetch();
            if ($r) { $n = trim((string)($r['boostname'] ?? ($r['name'] ?? ''))); if ($n !== '' && strtolower($n) !== 'default') $bstCreature = $n; $bstCreatureImg = $bstOutfitUrl($r); }
          } catch (\Throwable $e) {}
        ?>
        <div class="boosted">
          <div class="bst">
            <span class="bmon"><?php if ($bstBossImg): ?><img src="<?php echo htmlspecialchars($bstBossImg); ?>" alt="<?php echo htmlspecialchars($bstBoss); ?>" loading="lazy" onerror="this.remove();var s=this.parentNode.querySelector('svg');if(s)s.style.display='';"><svg style="display:none"><use href="#i-skull"/></svg><?php else: ?><svg><use href="#i-skull"/></svg><?php endif; ?></span>
            <b>BOSS DO DIA</b><span class="bname"><?php echo htmlspecialchars($bstBoss); ?></span>
          </div>
          <div class="bst">
            <span class="bmon bmon-cre"><?php if ($bstCreatureImg): ?><img src="<?php echo htmlspecialchars($bstCreatureImg); ?>" alt="<?php echo htmlspecialchars($bstCreature); ?>" loading="lazy" onerror="this.remove();var s=this.parentNode.querySelector('svg');if(s)s.style.display='';"><svg style="display:none"><use href="#i-dragon"/></svg><?php else: ?><svg><use href="#i-dragon"/></svg><?php endif; ?></span>
            <b>CRIATURA DO DIA</b><span class="bname"><?php echo htmlspecialchars($bstCreature); ?></span>
          </div>
        </div>
      </div>
    </div>
    <div class="box">
      <div class="bhead blue2">Discord</div>
      <div class="bbody" style="text-align:center">
        <span class="islot lg" style="margin:0 auto 10px"><svg style="color:#5865F2"><use href="#i-discord"/></svg></span>
        <p style="color:#5a4526;margin-bottom:12px">Entra na nossa comunidade!</p>
        <a class="btn blue dlbtn" href="#">Entrar no Discord</a>
      </div>
    </div>
    <div class="box">
      <div class="bhead blue2">Wiki</div>
      <div class="bbody" style="text-align:center">
        <span class="islot lg" style="margin:0 auto 10px"><svg><use href="#i-scroll"/></svg></span>
        <p style="color:#5a4526;margin-bottom:12px">Guias, monstros, quests e todo o conhecimento do BabiloniaOT.</p>
        <a class="btn tan dlbtn" href="<?php echo getLink('ots-info'); ?>">Explorar</a>
      </div>
    </div>
  </aside>
</div>

<footer><div class="in">
  <div class="leg">&copy; <?php echo date('Y'); ?> BabiloniaOT</div>
</div></footer>

<script>
  document.querySelectorAll('[data-toggle]').forEach(function(h){h.addEventListener('click',function(){h.closest('.menugroup').classList.toggle('collapsed');});});
</script>
<script>
(function(){
  var dict = <?php echo json_encode($i18n, JSON_UNESCAPED_UNICODE); ?>;
  var lower={}; for(var k in dict){ lower[k.toLowerCase()]=dict[k]; }
  var phraseKeys = Object.keys(dict).filter(function(k){return k.indexOf(' ')>=0;}).sort(function(a,b){return b.length-a.length;});
  function trWord(x){ var m=x.match(/^([\s\S]*?)([\s:.,!?]*)$/); var core=m[1], tail=m[2]||''; var v=lower[core.toLowerCase()]; return (v!==undefined)? v+tail : null; }
  var w=document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null);
  var nodes=[], n; while(n=w.nextNode()) nodes.push(n);
  nodes.forEach(function(node){
    var pn=node.parentNode?node.parentNode.nodeName:''; if(pn==='SCRIPT'||pn==='STYLE') return;
    var t=node.nodeValue, tr=t.trim(); if(!tr) return;
    var one=trWord(tr); if(one!==null){ node.nodeValue=t.replace(tr,one); return; }
    var changed=false;
    phraseKeys.forEach(function(k){ if(t.indexOf(k)>=0){ t=t.split(k).join(dict[k]); changed=true; }});
    if(changed) node.nodeValue=t;
  });
  document.querySelectorAll('input[type=submit],input[type=button],button').forEach(function(b){ var v=(b.value||b.textContent||'').trim(); var o=trWord(v); if(o!==null){ if(b.value) b.value=o; else b.textContent=o; } });
  document.querySelectorAll('[placeholder]').forEach(function(e){ var o=trWord((e.getAttribute('placeholder')||'').trim()); if(o!==null) e.setAttribute('placeholder',o); });
  // Traduz o titulo da aba ("<Pagina> - BabiloniaOT")
  (function(){ var parts=document.title.split(' - '); if(parts.length>=2){ var ch=false; for(var i=0;i<parts.length-1;i++){ var o=trWord(parts[i].trim()); if(o!==null){ parts[i]=o; ch=true; } } if(ch) document.title=parts.join(' - '); } })();
})();
</script>
<script>
(function(){
  document.querySelectorAll('small').forEach(function(el){
    if(/Highscores are updated/i.test(el.textContent)){
      var rk=document.querySelector('.rk-wrap');
      if(rk && !rk.querySelector('.rk-note')){
        var n=document.createElement('div');
        n.className='rk-note';
        n.style.cssText='color:#6a5633;font-size:12px;margin:0 0 10px;font-style:italic';
        n.textContent='* O ranking \u00e9 atualizado a cada 15 minutos.';
        rk.insertBefore(n, rk.firstChild);
      }
      el.remove();
    }
  });
  // Traduz os termos fixos das "Últimas Mortes" (string vem do core em inglês).
  document.querySelectorAll('.lk-info, .bc-deaths .desc').forEach(function(cell){
    var h = cell.innerHTML;
    h = h.replace(/(killed|slain|crushed|eliminated|annihilated|died) at level/gi, 'morreu no level');
    h = h.replace(/ summoned by /gi, ' invocado por ');
    h = h.replace(/ by an? /gi, ' por um ');
    h = h.replace(/ by /gi, ' por ');
    h = h.replace(/ and por /gi, ' e por ');
    h = h.replace(/(no level )(\d+)/gi, '$1<strong>$2</strong>');
    cell.innerHTML = h;
  });
  // Informacoes da Conta: Titulo de Lealdade REAL (babilonia_loyalty). Atualiza a linha existente.
  (function(){
    function da(t){ return (t||'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase(); }
    var vcell=null;
    var ks=document.querySelectorAll('.bc-table td.k');
    for(var i=0;i<ks.length;i++){
      if(da(ks[i].textContent).indexOf('titulo de lealdade')>=0){ var tr=ks[i].parentNode; vcell=tr.querySelector('.v'); break; }
    }
    if(!vcell) return;
    var vh=document.querySelector('.bc-info .bc-table .v b');
    var name=vh?(vh.textContent||'').trim():'';
    if(!name) return;
    try{
      fetch('<?php echo getLink('loyalty-info'); ?>?char='+encodeURIComponent(name),{credentials:'same-origin'})
        .then(function(r){ return r.json(); })
        .then(function(d){ if(d&&d.title){ vcell.textContent=d.title; } })
        .catch(function(){});
    }catch(e){}
  })();
  // Listas de personagens: bolinha de status (verde=online/vendo, cinza=offline)
  (function(){
    var viewed='';
    var vh=document.querySelector('.bc-info .bc-table .v b');
    if(vh) viewed=(vh.textContent||'').trim().toLowerCase();
    var lists=document.querySelectorAll('.bc-chars, .bc-acc-chars2');
    for(var l=0;l<lists.length;l++){
      var rows=lists[l].querySelectorAll('tr');
      for(var r=0;r<rows.length;r++){
        if(rows[r].classList.contains('hd')||rows[r].querySelector('.hd')) continue;
        var cell=rows[r].querySelector('td'); if(!cell) continue;
        if(cell.querySelector('.bc-dot')) continue;
        var link=cell.querySelector('.bc-charlink,.charlink'); if(!link) continue;
        var nm=(link.textContent||'').trim().toLowerCase();
        var st=rows[r].querySelector('td:last-child');
        var online=st&&/online/i.test(st.textContent||'')&&!/offline/i.test(st.textContent||'');
        var dot=document.createElement('span');
        dot.className='bc-dot '+((online||(viewed&&nm===viewed))?'on':'off');
        cell.insertBefore(dot, cell.firstChild);
      }
    }
  })();
  // Ultimas Mortes: formata a hora no estilo Rubinot ("26 Nov 2026, 13:02:31").
  (function(){
    var meses=['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
    document.querySelectorAll('.lk-time').forEach(function(c){
      var m=(c.textContent||'').match(/^(\d{2})\/(\d{2})\/(\d{4}),?\s*(.+)$/);
      if(m){ var mo=parseInt(m[2],10); if(meses[mo-1]) c.textContent=m[1]+' '+meses[mo-1]+' '+m[3]+', '+m[4]; }
    });
  })();
  // Traduz "Never" (Banimentos -> coluna Expira).
  document.querySelectorAll('.ba-exp').forEach(function(cell){
    cell.innerHTML = cell.innerHTML.replace(/\bNever\b/g, 'Permanente');
  });
  // Traduz status das Casas (string vem do core em inglês).
  document.querySelectorAll('.ho-status').forEach(function(cell){
    var h = cell.innerHTML;
    h = h.replace(/rented by/gi, 'Alugada por');
    h = h.replace(/auctioned to/gi, 'Leiloada para');
    h = h.replace(/\bFree\b/g, 'Livre');
    h = h.replace(/is being auctioned/gi, 'está em leilão');
    cell.innerHTML = h;
  });
  // Banimentos vazios: o core imprime em inglês antes do template.
  document.querySelectorAll('body *').forEach(function(el){
    if(el.children.length===0 && /^\s*There are no banishments yet\.?\s*$/i.test(el.textContent||'')){
      el.textContent='Nenhum banimento registrado.';
    }
  });
  // Equipe: rótulos de grupo em PT (nomes técnicos vêm do groups.xml).
  var teamMap={'god':'Administração','gamemaster':'Gamemasters','community manager':'Community Managers','senior tutor':'Senior Tutors','tutor':'Tutors','player':'Jogadores'};
  document.querySelectorAll('.tm-count .l, .tm-ghead .gn').forEach(function(el){
    var k=el.textContent.trim().toLowerCase().replace(/^a\s+/,'');
    if(teamMap[k]) el.textContent=teamMap[k];
  });
  // Server Info: Black Skull nao vem de contador de kills no Canary — corrige o texto.
  document.querySelectorAll('.bc-si-t.grid4 tr').forEach(function(tr){
    var tds=tr.querySelectorAll('td');
    if(tds.length>=4 && /^\s*Black Skull\s*$/i.test(tds[0].textContent||'')){
      var table=tr.closest('table');
      if(table && table.parentNode && !table.parentNode.querySelector('.bc-bs-note')){
        var note=document.createElement('div');
        note.className='bc-si-note bc-bs-note'; note.style.marginTop='12px';
        note.innerHTML='O <b>Black Skull</b> n\u00e3o depende de um n\u00famero de kills: ele \u00e9 obtido ao cometer uma <b>morte injustificada enquanto voc\u00ea j\u00e1 est\u00e1 com Red Skull</b>. Nesse caso o Red Skull passa a Black Skull (dura\u00e7\u00e3o de <b>14 dias</b>).';
        table.parentNode.insertBefore(note, table.nextSibling);
      }
      tr.remove();
    }
  });
  // Casas: dica quando a busca vem vazia (nem toda cidade tem casas).
  document.querySelectorAll('.ho-empty').forEach(function(el){
    if(!el.querySelector('.ho-hint')){
      var h=document.createElement('div');
      h.className='ho-hint';
      h.style.cssText='margin-top:10px;font-size:12.5px;color:#8a6f3f;line-height:1.5';
      h.innerHTML='Dica: nem toda cidade possui casas. Cidades com casas: <b>Thais, Edron, Ankrahmun, Carlin, Darashia, Liberty Bay, Venore, Svargrond, Kazordoon, Port Hope, Ab&#39;Dendriel, Yalahar</b>. Selecione uma delas e clique em <b>Buscar</b>.';
      el.appendChild(h);
    }
  });
  // Traduz erros comuns (caixa de erro vem do core em ingles).
  document.querySelectorAll('.bc-errbox-list li').forEach(function(li){
    var h=li.innerHTML;
    h=h.replace(/On your account all characters are in guilds, have too low level to create new guild or you don'? have a premium account\.?/i,'Nenhum personagem da sua conta pode fundar uma guilda: todos já estão em guildas, ou não têm nível suficiente, ou você não tem conta Premium.');
    h=h.replace(/On your account all characters are in guilds, have too low level to create new guild\.?/i,'Nenhum personagem da sua conta pode fundar uma guilda: todos já estão em guildas ou não têm nível suficiente.');
    h=h.replace(/You are not logged in\. You can'?t create guild\.?/i,'Você não está logado. Faça login para fundar uma guilda.');
    h=h.replace(/is on FREE account\. To create guild you need PREMIUM account\.?/i,'está em conta FREE. Para fundar uma guilda você precisa de conta PREMIUM.');
    h=h.replace(/has too low level\. To create guild you need character with level/i,'tem nível muito baixo. Para fundar uma guilda é preciso um personagem com nível');
    h=h.replace(/already exist\. Select other name\.?/i,'já existe. Escolha outro nome.');
    h=h.replace(/doesn'?t exist\.?/i,'não existe.');
    h=h.replace(/Invalid character name format\.?/i,'Formato de nome de personagem inválido.');
    h=h.replace(/isn'?t on your account or is already in guild\.?/i,'não está na sua conta ou já está em uma guilda.');
    h=h.replace(/has been deleted\.?/i,'foi deletado.');
    li.innerHTML=h;
  });
  // Olhinho: botao de mostrar/ocultar senha em TODOS os campos de senha do site.
  document.querySelectorAll('input[type=password]').forEach(function(inp){
    if(inp.getAttribute('data-eye')) return; inp.setAttribute('data-eye','1');
    var wrap=document.createElement('span'); wrap.className='pw-eye-wrap';
    inp.parentNode.insertBefore(wrap,inp); wrap.appendChild(inp);
    var b=document.createElement('button'); b.type='button'; b.className='pw-eye';
    b.setAttribute('aria-label','Mostrar ou ocultar senha'); b.title='Mostrar / ocultar senha';
    b.innerHTML='<svg class="eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>'+
      '<svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18"/><path d="M10.6 5.1A10.9 10.9 0 0 1 12 5c7 0 11 7 11 7a18.4 18.4 0 0 1-3.2 3.9M6.1 6.2A18.3 18.3 0 0 0 1 12s4 7 11 7a10.9 10.9 0 0 0 3.9-.7"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>';
    wrap.appendChild(b);
    b.addEventListener('click',function(){ var show=inp.type==='password'; inp.type=show?'text':'password'; b.classList.toggle('on',show); try{inp.focus();}catch(e){} });
  });
  // Criar Personagem: sexo fica em ingles (Male/Female), igual ao Rubinot. O twig cacheado
  // escreve Masculino/Feminino, entao corrigimos aqui.
  document.querySelectorAll('label[for^="sex"]').forEach(function(l){
    var t=(l.textContent||'').trim();
    if(/^masculino$/i.test(t)) l.textContent='Male';
    else if(/^feminino$/i.test(t)) l.textContent='Female';
  });
  // Criar Personagem: traduz a mensagem de verificacao do nome (injetada via AJAX apos a traducao inicial).
  (function(){
    var errBox=document.querySelector('#character_error');
    if(!errBox) return;
    var nameMap=[
      ['Good. Your name will be:','\u00d3timo! Seu nome ser\u00e1:'],
      ['Note: You are logged in as admin, so you can create almost any name without rules.','Nota: voc\u00ea est\u00e1 logado como admin, ent\u00e3o pode criar quase qualquer nome sem restri\u00e7\u00f5es.'],
      ['Character with this name already exist.','J\u00e1 existe um personagem com esse nome.'],
      ['Character with this name already exists.','J\u00e1 existe um personagem com esse nome.'],
      ['Please enter new character name.','Digite o nome do novo personagem.'],
      ['This name contains invalid letters. Please use only A-Z, a-z and space!','Esse nome cont\u00e9m letras inv\u00e1lidas. Use apenas A-Z, a-z e espa\u00e7o!'],
      ['Your name contains blocked words.','Seu nome cont\u00e9m palavras proibidas.'],
      ['The first letter of a name has to be a capital letter.','A primeira letra do nome precisa ser mai\u00fascula.'],
      ['Invalid character name format. Use only A-Z, a-z and no double spaces.','Formato de nome inv\u00e1lido. Use apenas A-Z, a-z e sem espa\u00e7os duplos.'],
      ['Character name is too short. Min. length','O nome \u00e9 muito curto. M\u00ednimo de'],
      ['Character name is too long. Max. length','O nome \u00e9 muito longo. M\u00e1ximo de'],
      [' characters.',' caracteres.']
    ];
    function trErr(){ var h=errBox.innerHTML; var ch=false; nameMap.forEach(function(p){ if(h.indexOf(p[0])>=0){ h=h.split(p[0]).join(p[1]); ch=true; } }); if(ch) errBox.innerHTML=h; }
    new MutationObserver(trErr).observe(errBox,{childList:true,subtree:true,characterData:true});
    trErr();
  })();
  // Gerenciador de guilda nativo: adiciona classe pra tematizar (CSS .bc-gmgr).
  (function(){
    var mc=document.querySelector('.maac-content');
    if(!mc) return;
    if(/[?&]action=manager/.test(location.href) || /guild manager/i.test(mc.innerText)){
      var m=location.href.match(/[?&]guild=([^&]+)/);
      if(m){ location.replace('<?php echo getLink("gerenciar-guilda"); ?>?guild='+m[1]); return; }
    }
    if(/add_rank|save_ranks/.test(mc.innerHTML)){ mc.classList.add('bc-gmgr'); }
  })();
  // Guilda: aponta "Gerenciar Guilda" para o gerenciador custom (estilo Rubinot).
  (function(){
    var base='<?php echo getLink("gerenciar-guilda"); ?>';
    document.querySelectorAll('a.gv-manage').forEach(function(a){
      var h=a.getAttribute('href')||''; var m=h.match(/[?&]guild=([^&]+)/);
      if(m){ a.setAttribute('href', base+'?guild='+m[1]); }
    });
  })();
  // Notícias da home: transforma o layout nativo (.NewsHeadline + tabela) em cards tematizados.
  (function(){
    var host=document.querySelector('.maac-content');
    if(!host) return;
    var heads=[].slice.call(host.querySelectorAll('.NewsHeadline'));
    heads.forEach(function(h){
      var icon=h.querySelector('.NewsHeadlineIcon');
      var date=((h.querySelector('.NewsHeadlineDate')||{}).textContent||'').replace(/\s*-\s*$/,'').trim();
      var title=((h.querySelector('.NewsHeadlineText')||{}).textContent||'').trim();
      var body=h.nextElementSibling;
      var bodyHtml='', commentHtml='';
      if(body && body.tagName==='TABLE'){
        var a=body.querySelector('a');
        if(a){ a.innerHTML='&raquo; Comentar esta not\u00edcia'; commentHtml=a.outerHTML; }
        var td=body.querySelector('td');
        if(td){
          var tmp=td.cloneNode(true);
          var da=tmp.querySelector('a[href*="forum/thread"]'); if(da){ var dw=da.closest('div'); (dw||da).remove(); }
          bodyHtml=tmp.innerHTML;
        }
      }
      var card=document.createElement('div');
      card.className='bc-news';
      card.innerHTML='<div class="bc-news-head">'+(icon?'<img class="bc-news-ic" src="'+icon.src+'" alt="">':'')+
        '<div class="bc-news-htxt"><div class="bc-news-title">'+title+'</div>'+(date?'<div class="bc-news-meta">'+date+'</div>':'')+'</div></div>'+
        '<div class="bc-news-body">'+bodyHtml+(commentHtml?'<div class="bc-news-comment">'+commentHtml+'</div>':'')+'</div>';
      h.parentNode.insertBefore(card,h);
      if(body && body.tagName==='TABLE') body.remove();
      h.remove();
    });
  })();
  // Rankings: traduz nomes de skill no filtro CATEGORIA (apenas <option>)
  (function(){
    var map={'Shielding':'Escudo','Distance':'Distância','Club':'Clava','Sword':'Espada','Axe':'Machado','Fist':'Punho','Fishing':'Fishing'};
    map['Fishing']='Pesca';
    var ops=document.querySelectorAll('select option');
    for(var i=0;i<ops.length;i++){ var t=(ops[i].textContent||'').trim(); if(map[t]) ops[i].textContent=map[t]; }
  })();
  // Remover painel "Registros da Conta" (nao e necessario)
  (function(){
    var panels=document.querySelectorAll('.bc-acc-panel');
    for(var i=0;i<panels.length;i++){
      var h=panels[i].querySelector('.h');
      if(h && /registros da conta/i.test(h.textContent||'')){ panels[i].remove(); }
    }
  })();
  // Gerenciar Conta: aponta o botao antigo (account/change-info) para a nova pagina /gerenciar-conta
  (function(){
    var dest='<?php echo getLink('gerenciar-conta'); ?>';
    // reescreve links para change-info
    var as=document.querySelectorAll('a[href*="change-info"]');
    for(var i=0;i<as.length;i++){ as[i].setAttribute('href', dest); }
    // se caiu na pagina nativa de change-info (tem o form info_rlname) e nao e a nova, redireciona
    if(location.href.indexOf('gerenciar-conta')<0 && document.querySelector('form [name="info_rlname"], [name="info_rlname"]') && !document.querySelector('.gca')){
      location.replace(dest);
    }
  })();
})();
</script>
<?php echo template_place_holder('body_end'); ?>
</body>
</html>
