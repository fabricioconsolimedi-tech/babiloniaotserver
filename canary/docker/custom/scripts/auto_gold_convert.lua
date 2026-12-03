-- ============================================================================
-- BabiloniaOT - Auto Gold Convert (GRATIS, para TODOS os players)
-- Converte automaticamente pilhas de 100 moedas pra moeda superior:
--   100 gold coin     -> 1 platinum coin
--   100 platinum coin -> 1 crystal coin
-- Varre a mochila principal do player (recursivo), o que inclui a loot pouch.
-- Substitui os itens de loja Gold Converter / Magic Gold Converter.
-- ============================================================================

local INTERVAL = 2000            -- a cada 2s
local MAX_PER_TICK = 50          -- teto de conversoes por player por tick (seguranca)

local COINS = {
	[ITEM_GOLD_COIN] = ITEM_PLATINUM_COIN,
	[ITEM_PLATINUM_COIN] = ITEM_CRYSTAL_COIN,
}

-- Converte a PRIMEIRA pilha de exatamente 100 que achar (recursivo).
-- Retorna true se converteu (e para, pra nao mexer no container durante a iteracao).
-- A moeda nova vai sempre pro player (nunca se perde): remove 100 -> da 1 superior.
local function convertFirst(container, player)
	if not container then return false end
	for i = 0, container:getSize() - 1 do
		local item = container:getItem(i)
		if item then
			if item:isContainer() then
				if convertFirst(Container(item.uid), player) then
					return true
				end
			else
				local toId = COINS[item:getId()]
				if toId and item:getCount() == 100 then
					item:remove()
					player:addItem(toId, 1)   -- vai pra mochila/pouch (empilha com as iguais)
					return true
				end
			end
		end
	end
	return false
end

local function convertPlayer(player)
	-- guarda barata: so varre se existe pilha potencial de 100
	if player:getItemCount(ITEM_GOLD_COIN) < 100 and player:getItemCount(ITEM_PLATINUM_COIN) < 100 then
		return
	end
	local bp = player:getSlotItem(CONST_SLOT_BACKPACK)
	if not bp then return end
	local root = Container(bp.uid)
	if not root then return end
	local guard = 0
	while guard < MAX_PER_TICK and convertFirst(root, player) do
		guard = guard + 1
	end
end

local autoGoldConvert = GlobalEvent("BabiloniaAutoGoldConvert")

function autoGoldConvert.onThink(interval)
	for _, player in ipairs(Game.getPlayers()) do
		pcall(convertPlayer, player)
	end
	return true
end

autoGoldConvert:interval(INTERVAL)
autoGoldConvert:register()
