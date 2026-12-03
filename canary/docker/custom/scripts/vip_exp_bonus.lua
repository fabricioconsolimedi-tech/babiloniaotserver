-- BabiloniaOT — VIP: bônus de +10% de experiência por kill.
-- Benefício de Conta VIP (Premium). Aplica sobre toda EXP ganha enquanto premium.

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

local vipExp = EventCallback("BabiloniaVipExpBonus")

function vipExp.playerOnGainExperience(player, source, exp, rawExp)
	if not exp or exp <= 0 then return exp end
	if player and player:isPlayer() and isVip(player) then
		return exp + math.floor(exp * 0.10 + 0.5)
	end
	return exp
end

vipExp:register()
print(">> [BabiloniaOT] VIP exp bonus (+10%) carregado.")
