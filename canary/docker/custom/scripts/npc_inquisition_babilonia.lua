-- BabiloniaOT — NPC "Inquisition" (bless centralizada).
-- VIP (Premium): Full Bless GRATIS. Free: compra todas as bencaos por gold (preco do inquisition).
-- Ideia de design: posicionar LONGE das hunts, pra criar o risco de voltar sem bless
-- (dropar backpack + set ao morrer). Posicione o spawn no mapa (RME) com o nome "Inquisition".
--
-- Para TROCAR o nome do NPC: altere internalNpcName abaixo e use o mesmo nome no spawn do RME.

local internalNpcName = "Inquisition"
local npcType = Game.createNpcType(internalNpcName)
local npcConfig = {}

npcConfig.name = internalNpcName
npcConfig.description = internalNpcName
npcConfig.health = 100
npcConfig.maxHealth = 100
npcConfig.walkInterval = 0
npcConfig.walkRadius = 0

npcConfig.outfit = {
	lookType = 133, -- outfit tipo clerigo/inquisidor (ajustavel)
	lookHead = 0,
	lookBody = 76,
	lookLegs = 76,
	lookFeet = 114,
	lookAddons = 0,
}

npcConfig.flags = { floorchange = false }
npcConfig.speechBubble = SPEECHBUBBLE_QUEST

local keywordHandler = KeywordHandler:new()
local npcHandler = NpcHandler:new(keywordHandler)

npcType.onThink = function(npc, interval) npcHandler:onThink(npc, interval) end
npcType.onAppear = function(npc, creature) npcHandler:onAppear(npc, creature) end
npcType.onDisappear = function(npc, creature) npcHandler:onDisappear(npc, creature) end
npcType.onMove = function(npc, creature, fromPosition, toPosition) npcHandler:onMove(npc, creature, fromPosition, toPosition) end
npcType.onSay = function(npc, creature, type, message) npcHandler:onSay(npc, creature, type, message) end
npcType.onCloseChannel = function(npc, creature) npcHandler:onCloseChannel(npc, creature) end

local BLESS_IDS = { 1, 2, 3, 4, 5, 6, 7, 8 }

local function isVip(player)
	local ok, res = pcall(function() return player:isPremium() end)
	if ok and res ~= nil then return res end
	local ok2, days = pcall(function() return player:getPremiumDays() end)
	if ok2 and days then return days > 0 end
	return false
end

local function grantAllFree(player)
	local added = 0
	for _, b in ipairs(BLESS_IDS) do
		local okC, count = pcall(function() return player:getBlessingCount(b) end)
		if okC and (count or 0) <= 0 then
			if pcall(function() player:addBlessing(b, 1) end) then added = added + 1 end
		end
	end
	return added
end

local function creatureSayCallback(npc, creature, type, message)
	local player = Player(creature)
	if not player then return false end
	local playerId = player:getId()
	if not npcHandler:checkInteraction(npc, creature) then return false end

	if MsgContains(message, "bless") or MsgContains(message, "benca") or MsgContains(message, "benç") or MsgContains(message, "bencao") then
		if isVip(player) then
			local added = grantAllFree(player)
			if added > 0 then
				npcHandler:say("Que os deuses te protejam! Concedi todas as bencaos a voce, gratuitamente, por ser um membro VIP.", npc, creature)
				player:getPosition():sendMagicEffect(CONST_ME_HOLYAREA)
			else
				npcHandler:say("Voce ja esta com todas as bencaos ativas, viajante.", npc, creature)
			end
			npcHandler:setTopic(playerId, 0)
		else
			local missing, price = Blessings.getInquisitionPrice(player)
			if (missing or 0) == 0 then
				npcHandler:say("Voce ja esta abencoado. Va com fe.", npc, creature)
				npcHandler:setTopic(playerId, 0)
			else
				npcHandler:say("Posso conceder todas as bencaos a voce por " .. price .. " gold. Deseja receber? Diga {sim} ou {nao}.", npc, creature)
				npcHandler:setTopic(playerId, 1)
			end
		end
	elseif MsgContains(message, "sim") or MsgContains(message, "yes") then
		if npcHandler:getTopic(playerId) == 1 then
			local missing, price = Blessings.getInquisitionPrice(player)
			if (missing or 0) == 0 then
				npcHandler:say("Voce ja esta abencoado.", npc, creature)
			elseif player:removeMoneyBank(price) then
				player:addMissingBless(false)
				player:getPosition():sendMagicEffect(CONST_ME_HOLYAREA)
				npcHandler:say("Voce foi abencoado por todos os deuses, " .. player:getName() .. "!", npc, creature)
			else
				npcHandler:say("Volte quando tiver gold suficiente (no banco ou na mochila).", npc, creature)
			end
			npcHandler:setTopic(playerId, 0)
		end
	elseif MsgContains(message, "nao") or MsgContains(message, "não") or MsgContains(message, "no") then
		if npcHandler:getTopic(playerId) > 0 then
			npcHandler:say("Como quiser. Mas cuidado ao vagar sem protecao...", npc, creature)
			npcHandler:setTopic(playerId, 0)
		end
	end
	return true
end

keywordHandler:addKeyword({ "job" }, StdModule.say, { npcHandler = npcHandler, text = "Eu guardo as bencaos da Babilonia. Peca por {bless} e eu te protejo." })
keywordHandler:addKeyword({ "name" }, StdModule.say, { npcHandler = npcHandler, text = "Sou o guardiao da Inquisicao." })
keywordHandler:addKeyword({ "vip" }, StdModule.say, { npcHandler = npcHandler, text = "Membros VIP recebem todas as bencaos de mim, gratuitamente." })

npcHandler:setMessage(MESSAGE_GREET, "Bem-vindo, |PLAYERNAME|. Diga {bless} para receber as bencaos.")
npcHandler:setMessage(MESSAGE_FAREWELL, "Que os deuses te acompanhem, |PLAYERNAME|.")
npcHandler:setMessage(MESSAGE_WALKAWAY, "Va com fe.")

npcHandler:setCallback(CALLBACK_MESSAGE_DEFAULT, creatureSayCallback)
npcHandler:addModule(FocusModule:new(), npcConfig.name, true, true, true)

npcType:register(npcConfig)
print(">> [BabiloniaOT] NPC Inquisition (bless VIP gratis / Free paga) carregado.")
