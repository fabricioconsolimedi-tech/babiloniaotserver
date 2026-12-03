-- BabiloniaOT — VIP: familiares causam +30% de dano com as magias deles.
-- Benefício de Conta VIP (Premium). Hook onDrainHealth: quando o atacante é um
-- familiar cujo dono é VIP, aumenta o dano causado em 30%.

local BONUS = 0.30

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

local function isFamiliarOfVip(attacker)
	if not attacker or not attacker:isMonster() then return false end
	local master = attacker:getMaster()
	if not master or not master:isPlayer() then return false end
	if not isVip(master) then return false end
	local mon = attacker:getMonster()
	if not mon then return false end
	local mt = mon:getType()
	if not mt then return false end
	local ok, fam = pcall(function() return mt:familiar() end)
	return ok and fam == true
end

local cb = EventCallback("BabiloniaVipFamiliarDamage")

function cb.creatureOnDrainHealth(creature, attacker, primaryType, primaryDamage, secondaryType, secondaryDamage, primaryColor, secondaryColor)
	if isFamiliarOfVip(attacker) then
		if primaryDamage and primaryDamage < 0 then
			primaryDamage = math.floor(primaryDamage * (1 + BONUS))
		end
		if secondaryDamage and secondaryDamage < 0 then
			secondaryDamage = math.floor(secondaryDamage * (1 + BONUS))
		end
	end
	return primaryType, primaryDamage, secondaryType, secondaryDamage, primaryColor, secondaryColor
end

cb:register()
print(">> [BabiloniaOT] VIP familiar damage (+30%) carregado.")
