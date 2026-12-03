-- BabiloniaOT — !bless DESATIVADO (bless agora e 100% pelo NPC "Inquisition").
-- Substitui o talkaction nativo (que dava/cobrava bless via comando) por um redirect.
-- Design hardcore: a unica forma de receber bencaos e indo ate o NPC Inquisition,
-- criando o risco de viajar sem bless (dropar backpack + set ao morrer).

local bless = TalkAction("!bless")

function bless.onSay(player, words, param)
	player:sendTextMessage(MESSAGE_EVENT_ADVANCE,
		"As bencaos so podem ser obtidas com o NPC Inquisition. VIP recebe gratis; Free compra com gold.")
	return true
end

bless:groupType("normal")
bless:register()
print(">> [BabiloniaOT] !bless desativado (redireciona pro NPC Inquisition).")
