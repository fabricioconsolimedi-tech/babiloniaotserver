-- BabiloniaOT — Loot Pouch: durabilidade atrelada ao VIP.
-- Liga/desliga o auto-loot nativo (KV features/autoloot = 2/0) conforme a regra:
--   Free: usa por 15 dias (a partir de quando fica Free COM a pouch).
--   VIP:  usa enquanto VIP + 15 dias apos o VIP acabar.
--   Expirou (Free > 15 dias): desliga o auto-loot. Reativar o VIP -> volta a funcionar.
-- Obs: o player tem a gold pouch (23721) e a atribui no Manage Loot Containers
--      (config manual, padrao Tibia). Este script so cuida da durabilidade/auto-loot.
local ITEM_GOLD_POUCH = 23721
local GRACE_DAYS = 15
local S_EXPIRY = 85011  -- storage: unixtime do fim da durabilidade ; -1 = VIP cobre / nao iniciado

local function setAutoloot(player, on)
  pcall(function() player:kv():scoped("features"):set("autoloot", on and 2 or 0) end)
end

-- atualiza o estado do loot pouch. notify=true envia mensagens (so no login/compra).
local function updatePouch(player, notify)
  if not player then return end
  if player:getItemCount(ITEM_GOLD_POUCH) == 0 then
    setAutoloot(player, false)  -- sem pouch, sem auto-loot
    return
  end
  if player:isPremium() then
    if player:getStorageValue(S_EXPIRY) ~= -1 then
      player:setStorageValue(S_EXPIRY, -1)  -- VIP cobre; reseta a graca
    end
    setAutoloot(player, true)
    return
  end
  -- Free
  local exp = player:getStorageValue(S_EXPIRY)
  if exp == -1 then
    exp = os.time() + GRACE_DAYS * 86400
    player:setStorageValue(S_EXPIRY, exp)
    if notify then
      player:sendTextMessage(MESSAGE_EVENT_ADVANCE,
        "Sua Loot Pouch vai funcionar por " .. GRACE_DAYS .. " dias (sem VIP). Ative o VIP para mante-la sempre ligada.")
    end
  end
  if os.time() <= exp then
    setAutoloot(player, true)
  else
    setAutoloot(player, false)
    if notify then
      player:sendTextMessage(MESSAGE_EVENT_ADVANCE,
        "Sua Loot Pouch EXPIROU (sem VIP ha mais de " .. GRACE_DAYS .. " dias). Ative o VIP para usa-la de novo.")
    end
  end
end

-- Global exposto pra loja chamar na entrega da compra (setar durabilidade na hora).
function BabiloniaLootPouchSetup(player)
  updatePouch(player, true)
end

-- Login: aplica a durabilidade na hora
local login = CreatureEvent("BabiloniaLootPouchLogin")
function login.onLogin(player)
  updatePouch(player, true)
  return true
end
login:register()

-- Think periodico: desliga o auto-loot ao expirar mesmo com o player online
local think = GlobalEvent("BabiloniaLootPouchThink")
function think.onThink(interval)
  for _, player in ipairs(Game.getPlayers()) do
    updatePouch(player, false)
  end
  return true
end
think:interval(300000)  -- 5 minutos
think:register()

print(">> [BabiloniaOT] Loot Pouch (durabilidade VIP) carregado.")
