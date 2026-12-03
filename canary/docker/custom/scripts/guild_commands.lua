-- BabiloniaOT — Comandos de guilda (igual ao site)
-- !b <mensagem>  -> mensagem vermelha para todos os membros da guilda online
-- !outfit        -> muda o outfit de todos os membros da guilda online (cooldown 5 min)
-- Obs.: !target (moldura amarela só para a guilda) depende de suporte no cliente (OTClient) e fica pendente.

local STORAGE_OUTFIT_CD = 85210
local OUTFIT_COOLDOWN = 5 * 60 -- segundos

-- !b <mensagem>
local guildBroadcast = TalkAction("!b")
function guildBroadcast.onSay(player, words, param)
	local guild = player:getGuild()
	if not guild then
		player:sendCancelMessage("Você precisa estar em uma guilda para usar este comando.")
		return false
	end
	if param == "" then
		player:sendCancelMessage("Use: !b <mensagem>")
		return false
	end

	local text = "[" .. guild:getName() .. "] " .. player:getName() .. ": " .. param
	for _, member in ipairs(guild:getMembersOnline()) do
		member:sendTextMessage(MESSAGE_GAME_HIGHLIGHT, text)
	end
	return false
end
guildBroadcast:separator(" ")
guildBroadcast:groupType("normal")
guildBroadcast:register()

-- !outfit
local guildOutfit = TalkAction("!outfit")
function guildOutfit.onSay(player, words, param)
	local guild = player:getGuild()
	if not guild then
		player:sendCancelMessage("Você precisa estar em uma guilda para usar este comando.")
		return false
	end

	local now = os.time()
	local last = player:getStorageValue(STORAGE_OUTFIT_CD)
	if last ~= -1 and (now - last) < OUTFIT_COOLDOWN then
		player:sendCancelMessage("Aguarde " .. (OUTFIT_COOLDOWN - (now - last)) .. "s para usar !outfit novamente.")
		return false
	end

	local outfit = player:getOutfit()
	local count = 0
	for _, member in ipairs(guild:getMembersOnline()) do
		member:setOutfit(outfit)
		count = count + 1
	end

	player:setStorageValue(STORAGE_OUTFIT_CD, now)
	player:sendTextMessage(MESSAGE_GAME_HIGHLIGHT, "Outfit aplicado a " .. count .. " membro(s) da guilda online.")
	return false
end
guildOutfit:groupType("normal")
guildOutfit:register()
