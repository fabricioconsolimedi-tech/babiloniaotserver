# Imagem nossa, herdando o Canary oficial.
# Aplica apenas as nossas customizacoes por cima (sem recompilar C++).
ARG CANARY_BASE=ghcr.io/opentibiabr/canary:latest
FROM ${CANARY_BASE}
# Nossa configuracao (rates, branding) substitui a padrao
COPY config.lua /canary/config.lua
# Nossos scripts Lua custom entram no datapack (revscriptsys carrega sozinho)
COPY scripts/ /canary/data-otservbr-global/scripts/custom/
# Rates por stage do BabiloniaOT
COPY stages.lua /canary/data/stages.lua
# Fix loja: ofertas sem coinType definido devem usar Coin (normal), nao Transferable.
# Assim o jogador paga com os coins normais (coluna `coins`, que o site credita)
# e o OTClient conta o saldo certo (o cliente so soma transferiveis em ofertas Transferable).
RUN sed -i 's/offer.coinType = GameStore.CoinType.Transferable/offer.coinType = GameStore.CoinType.Coin/' /canary/data/libs/gamestore/store.lua
# Regeneração por vocação (igual ao site: Knight 20/5, Pala 10/10, Sorc/Druid 5/20, Monk 8/10)
COPY vocations.xml /canary/data/XML/vocations.xml
# Bonus de party por diversidade de vocacoes (igual ao site: +20/35/70/100%)
COPY events/party.lua /canary/data/events/scripts/party.lua
# !bless VIP-only: substitui o talkaction nativo (que cobrava gold de qualquer player,
# via Blessings.BuyAllBlesses) pela nossa versao gratis so para contas VIP (Premium).
COPY overrides/bless.lua /canary/data/scripts/talkactions/player/bless.lua
# Exercise VIP: contas Premium treinam 10% mais rápido (override do action nativo)
COPY overrides/exercise_training_weapons.lua /canary/data/scripts/actions/items/exercise_training_weapons.lua
# Remove os conversores de moeda da loja (Gold Converter 23722 + Magic Gold Converter 28525).
# A conversao de 100 gold->platinum->crystal agora e automatica e gratis p/ todos (script custom auto_gold_convert.lua).
COPY overrides/extras_usefull_things.lua /canary/data/modules/scripts/gamestore/catalog/extras_usefull_things.lua
