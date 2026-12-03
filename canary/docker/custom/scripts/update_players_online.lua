-- BabiloniaOT — atualiza a tabela players_online a cada 15s e grava o recorde de online.
-- O Canary nativo só atualiza players_online a cada 10min (UPDATE_PLAYERS_ONLINE_DB),
-- o que deixava o "Online" do site e o status dos personagens defasados.
-- Também mantém `babilonia_record` com o pico de players online + quando aconteceu.

db.query([[CREATE TABLE IF NOT EXISTS `babilonia_record` (
  `id` TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  `players` INT NOT NULL DEFAULT 0,
  `record_at` DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;]])

local updateOnline = GlobalEvent("BabiloniaUpdatePlayersOnline")

function updateOnline.onThink(interval)
	db.query("DELETE FROM `players_online`;")

	local players = Game.getPlayers()
	local count = #players

	if count > 0 then
		local parts = {}
		for _, player in pairs(players) do
			parts[#parts + 1] = "(" .. player:getGuid() .. ")"
		end
		db.query("INSERT IGNORE INTO `players_online` (`player_id`) VALUES " .. table.concat(parts, ",") .. ";")
	end

	-- Recorde: se o online atual superar o guardado, atualiza com a data/hora de agora.
	local rec = 0
	local rid = db.storeQuery("SELECT `players` FROM `babilonia_record` WHERE `id` = 1 LIMIT 1;")
	if rid ~= false then
		rec = result.getNumber(rid, "players")
		result.free(rid)
	end
	if count > rec then
		db.query("REPLACE INTO `babilonia_record` (`id`, `players`, `record_at`) VALUES (1, " .. count .. ", NOW());")
	end

	return true
end

updateOnline:interval(15000) -- 15 segundos
updateOnline:register()
print(">> [BabiloniaOT] players_online + recorde (15s) carregado.")
