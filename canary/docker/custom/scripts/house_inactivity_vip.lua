-- BabiloniaOT — Casa: inatividade 7 dias (Free) vs 10 dias (VIP).
-- O config.lua tem houseLoseAfterInactivity = 10, então o C++ despeja TODO mundo em 10 dias.
-- Este globalevent despeja antes as casas de contas FREE inativas por mais de 7 dias.
-- Inatividade = maior lastlogin entre os personagens da conta dona (conta, não só o char).

local FREE_DAYS = 7

local ev = GlobalEvent("BabiloniaHouseFreeInactivity")

function ev.onThink(interval)
	local now = os.time()
	local limit = FREE_DAYS * 86400
	local houses = Game.getHouses()
	if not houses then return true end

	for _, house in pairs(houses) do
		local ownerGuid = house:getOwnerGuid()
		if ownerGuid and ownerGuid > 0 then
			local q = db.storeQuery(
				"SELECT a.lastday AS lastday, " ..
				"(SELECT MAX(p2.lastlogin) FROM players p2 WHERE p2.account_id = p.account_id) AS ll " ..
				"FROM players p JOIN accounts a ON a.id = p.account_id " ..
				"WHERE p.id = " .. ownerGuid .. " LIMIT 1;")
			if q ~= false then
				local lastday = result.getNumber(q, "lastday")
				local ll = result.getNumber(q, "ll")
				result.free(q)
				local isVip = lastday and lastday > now
				if (not isVip) and ll and ll > 0 and (now - ll) > limit then
					house:setHouseOwner(0)
					print(">> [BabiloniaOT] Casa '" .. house:getName() .. "' despejada (conta Free inativa > " .. FREE_DAYS .. " dias).")
				end
			end
		end
	end
	return true
end

ev:interval(6 * 60 * 60 * 1000) -- a cada 6 horas
ev:register()
print(">> [BabiloniaOT] Casa: despejo Free >7 dias (VIP 10 via config) carregado.")
