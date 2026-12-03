-- BabiloniaOT — Sistema de Lealdade: aplica o bônus de skill por título ao logar.
-- Pontos são creditados pela loja (1 por mês de VIP). O bônus é por vocação,
-- fixo/progressivo até +10, aplicado como condição permanente (dura a sessão).

local SUBID = 8211

-- Garante a tabela (a loja também cria; aqui é redundância segura para a leitura).
db.query([[CREATE TABLE IF NOT EXISTS `babilonia_loyalty` (
  `account_id` INT UNSIGNED NOT NULL PRIMARY KEY,
  `points` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;]])

-- pontos necessários -> bônus de skill
local TIERS = {
	{0,0},{1,1},{3,2},{6,3},{9,4},{15,5},{21,6},{30,7},{42,8},{56,9},{70,10}
}

local function bonusForPoints(p)
	local b = 0
	for _, t in ipairs(TIERS) do
		if p >= t[1] then b = t[2] else break end
	end
	return b
end

-- Mapeia a vocação (inclui promovidas) para a base: 1 Sorc, 2 Druid, 3 Pala, 4 Knight, 9 Monk.
local function baseVocation(player)
	local voc = player:getVocation()
	if not voc then return 0 end
	local id = voc:getId()
	if id >= 5 and id <= 8 then
		id = id - 4          -- Master/Elder/Royal/Elite -> Sorc/Druid/Pala/Knight
	elseif id == 10 then
		id = 9               -- Exalted Monk -> Monk
	end
	return id
end

-- Quais parâmetros de skill recebem o bônus, por base de vocação.
local function skillParams(base)
	if base == 4 then
		return { CONDITION_PARAM_SKILL_AXE, CONDITION_PARAM_SKILL_SWORD, CONDITION_PARAM_SKILL_CLUB, CONDITION_PARAM_SKILL_SHIELD }
	elseif base == 3 then
		return { CONDITION_PARAM_SKILL_DISTANCE, CONDITION_PARAM_SKILL_SHIELD }
	elseif base == 1 or base == 2 then
		return { CONDITION_PARAM_STAT_MAGICPOINTS }
	elseif base == 9 then
		return { CONDITION_PARAM_STAT_MAGICPOINTS, CONDITION_PARAM_SKILL_FIST }
	end
	return {}
end

local function loyaltyPoints(accountId)
	local points = 0
	local rid = db.storeQuery("SELECT `points` FROM `babilonia_loyalty` WHERE `account_id` = " .. accountId .. " LIMIT 1;")
	if rid ~= false then
		points = result.getNumber(rid, "points")
		result.free(rid)
	end
	return points
end

local loyaltyLogin = CreatureEvent("BabiloniaLoyaltyLogin")

function loyaltyLogin.onLogin(player)
	local ok, err = pcall(function()
		local points = loyaltyPoints(player:getAccountId())
		local bonus = bonusForPoints(points)
		-- limpa bônus anterior (evita acumular em relogin)
		player:removeCondition(CONDITION_ATTRIBUTES, CONDITIONID_DEFAULT, SUBID)
		if bonus <= 0 then return end
		local params = skillParams(baseVocation(player))
		if #params == 0 then return end
		local cond = Condition(CONDITION_ATTRIBUTES)
		cond:setParameter(CONDITION_PARAM_TICKS, -1)      -- permanente (dura a sessão)
		cond:setParameter(CONDITION_PARAM_SUBID, SUBID)
		cond:setParameter(CONDITION_PARAM_BUFF_SPELL, false)
		for _, p in ipairs(params) do
			cond:setParameter(p, bonus)
		end
		player:addCondition(cond)
	end)
	if not ok then
		print(">> [BabiloniaOT] Lealdade onLogin erro: " .. tostring(err))
	end
	return true
end

loyaltyLogin:register()
print(">> [BabiloniaOT] Lealdade (bônus de skill por título) carregado.")
