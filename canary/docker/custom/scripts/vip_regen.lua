-- BabiloniaOT — VIP: regeneração adicional (+10 de vida e +20 de mana a cada 3s).
-- Benefício de Conta VIP (Premium). Soma por cima da regen normal, sem ultrapassar o máximo.

local HP_BONUS = 10
local MP_BONUS = 20

local function isVip(player)
	if not player then return false end
	if player.isPremium then
		local ok, res = pcall(function() return player:isPremium() end)
		if ok and res ~= nil then return res end
	end
	if player.getPremiumDays then
		local ok, days = pcall(function() return player:getPremiumDays() end)
		if ok and days then return days > 0 end
	end
	return false
end

local vipRegen = GlobalEvent("BabiloniaVipRegen")

function vipRegen.onThink(interval)
	for _, player in pairs(Game.getPlayers()) do
		if isVip(player) then
			if player:getHealth() < player:getMaxHealth() then
				player:addHealth(HP_BONUS)
			end
			if player:getMana() < player:getMaxMana() then
				player:addMana(MP_BONUS)
			end
		end
	end
	return true
end

vipRegen:interval(3000) -- a cada 3 segundos
vipRegen:register()
print(">> [BabiloniaOT] VIP regen (+10 HP / +20 MP a cada 3s) carregado.")
