-- BabiloniaOT — Padroniza as contas de DEV no startup (idempotente e protegido).
--
--  CONTA GM    (id 1): login 'godfabricio' / senha 'god' / type 6 (God).
--                      -> char GOD + staff: testar MAPA, criar ITEM, teleporte, comandos GM.
--  CONTA PLAYER (id 2): login 'fabricioteste' / senha 'teste' / type 1 (normal, Free).
--                      -> como player comum: testar EXP, skills, VIP, compra de itens, loot pouch.
--
-- Mexe apenas nas contas id 1 e 2. Roda a cada start; sem efeito se ja padronizadas.
-- Tudo em pcall: se algum db.query falhar, o boot NAO trava.
local ev = GlobalEvent("BabiloniaAccountsStd")

function ev.onStartup()
  local ok, err = pcall(function()
    -- Conta GM (id 1)
    db.query("UPDATE `accounts` SET `name`='godfabricio', `email`='godfabricio', `password`=SHA1('god'), `type`=6 WHERE `id`=1")
    -- Conta de teste de player (id 2): cria se nao existir; garante credenciais/tipo normal.
    db.query("INSERT INTO `accounts` (`id`,`name`,`email`,`password`,`type`) " ..
             "VALUES (2,'fabricioteste','fabricioteste',SHA1('teste'),1) " ..
             "ON DUPLICATE KEY UPDATE `name`='fabricioteste', `email`='fabricioteste', `password`=SHA1('teste'), `type`=1")
  end)
  if ok then
    print(">> [BabiloniaOT] Contas padronizadas: GM godfabricio/god | PLAYER fabricioteste/teste")
  else
    print(">> [BabiloniaOT] AVISO: padronizacao de contas falhou: " .. tostring(err))
  end
  return true
end

ev:register()
