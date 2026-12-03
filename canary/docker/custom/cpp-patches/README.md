# BabiloniaOT — Patches C++ dos perks VIP (aplicar ao compilar o Canary)

Estes são os únicos perks VIP que **exigem compilar o servidor** (editar `src/` + build).
Todos usam o mesmo "portão" VIP do Canary: **`player->isPremium()`** (true = conta Premium/VIP).

> O build atual (`docker/custom/Dockerfile`) é **overlay** sobre a imagem pronta do Canary e
> NÃO compila. Para aplicar estes patches é preciso trocar o build para **compilar o código-fonte**
> (`canary/` com CMake + vcpkg). Enquanto isso não acontecer, estes 4 perks ficam inativos; os
> demais perks VIP já funcionam (Lua/nativo).

## Status dos perks que dependiam de C++
| Perk | Situação |
|------|----------|
| Prioridade de login na fila | ✅ **Já é nativo** (Premium entra na `priorityWaitList`). Nada a fazer. |
| Exercise +10% velocidade | ✅ Resolvido em **Lua** (`overrides/exercise_training_weapons.lua`). Não precisa C++. |
| +3% de crítico | 📦 Patch 01 |
| +10% exp de proficiência de arma | 📦 Patch 02 |
| Imbuement não consumido em PZ | 📦 Patch 03 |
| Wheel −30% cooldown (Gift of Life) | 📦 Patch 04 |
| Wheel −30% cooldown (Avatar) | ⚠️ Ver nota no fim (spell Lua com cooldown fixo → precisa C++ no path de cooldown). |

---

## Patch 01 — +3% de chance de crítico (VIP)
Arquivo: `src/creatures/combat/combat.cpp` (função que calcula crítico do player).
Depois das duas linhas que calculam `baseChance`/`baseBonus`:
```cpp
		uint16_t baseChance = player->getSkillLevel(SKILL_CRITICAL_HIT_CHANCE) + player->getBaseCritical().chance * 10000;
		int32_t baseBonus = player->getSkillLevel(SKILL_CRITICAL_HIT_DAMAGE) + player->getBaseCritical().damage * 10000;
```
ADICIONAR logo abaixo:
```cpp
		// BabiloniaOT VIP: +3% de chance de crítico para contas Premium (escala 10000 = 100%)
		if (player->isPremium()) {
			baseChance += 300;
		}
```
(A chance é rolada mais abaixo com `uniform_random(1, 10000) <= baseChance`, então 300 = +3%.)

---

## Patch 02 — +10% exp de proficiência de arma (VIP)
Arquivo: `src/creatures/players/components/weapon_proficiency.cpp`, função `WeaponProficiency::addExperience`.
Trocar:
```cpp
	experience = scaleWeaponProficiencyExperienceGain(experience);
	if (experience == 0) {
		return;
	}
```
por:
```cpp
	experience = scaleWeaponProficiencyExperienceGain(experience);
	// BabiloniaOT VIP: +10% de experiência de proficiência de arma para contas Premium
	if (m_player.isPremium()) {
		experience += experience / 10;
	}
	if (experience == 0) {
		return;
	}
```
(`m_player` é o `Player &` do componente — já disponível na classe.)

---

## Patch 03 — Imbuement não consome em zona de proteção (VIP)
Arquivo: `src/creatures/players/imbuements/imbuements.cpp`, função `ImbuementDecay::canDecayImbuement`.
Logo depois da linha que define `isInProtectionZone`:
```cpp
	const auto &playerTile = player->getTile();
	const bool isInProtectionZone = playerTile && playerTile->hasFlag(TILESTATE_PROTECTIONZONE);
```
ADICIONAR:
```cpp
	// BabiloniaOT VIP: contas Premium não consomem imbuement em zona de proteção
	if (isInProtectionZone && player->isPremium()) {
		return false;
	}
```
(`player` já é obtido no início da função via `item->getHoldingPlayer()`.)

---

## Patch 04 — Wheel: −30% no cooldown do Gift of Life (VIP)
Arquivo: `src/creatures/players/components/wheel/player_wheel.cpp`, função `getGiftOfLifeTotalCooldown`.
Trocar a função inteira por:
```cpp
uint32_t PlayerWheel::getGiftOfLifeTotalCooldown() const {
	uint32_t cooldown = 0;
	if (getStage(WheelStage_t::GIFT_OF_LIFE) == 1) {
		cooldown = 1 * 60 * 60 * 30;
	} else if (getStage(WheelStage_t::GIFT_OF_LIFE) == 2) {
		cooldown = 1 * 60 * 60 * 20;
	} else if (getStage(WheelStage_t::GIFT_OF_LIFE) == 3) {
		cooldown = 1 * 60 * 60 * 10;
	}
	// BabiloniaOT VIP: -30% no cooldown do Gift of Life para contas Premium
	if (cooldown > 0 && m_player.isPremium()) {
		cooldown = static_cast<uint32_t>(cooldown * 0.70);
	}
	return cooldown;
}
```

---

## Nota — Wheel −30% no Avatar
Os Avatares (`data/scripts/spells/support/avatar_of_*.lua`) são spells Lua, mas o cooldown é fixo
no registro (`spell:cooldown(2 * 60 * 60 * 1000)`), aplicado pelo C++ **depois** do `onCastSpell`.
Como o valor é por-spell (não por-player), reduzir 30% só para VIP precisa ser feito no C++, no ponto
onde o cooldown de spell é aplicado após o cast (procurar o uso de `CONDITION_SPELLCOOLDOWN` / a
aplicação de `spell->getCooldown()` no cast), reduzindo para `* 0.70` quando `player->isPremium()`.
Alternativa aceitável a curto prazo: entregar o −30% só no Gift of Life (Patch 04) e deixar o Avatar
no cooldown padrão, já que o Gift of Life é o benefício contínuo mais relevante.

---

## Como compilar depois (resumo)
1. Trocar o `Dockerfile` (ou criar um `Dockerfile.compile`) para buildar de `canary/` com CMake+vcpkg
   em vez de herdar `ghcr.io/opentibiabr/canary:latest`.
2. Aplicar os patches 01–04 em `src/`.
3. `docker compose build server` (primeira vez é demorado: vcpkg baixa/compila dependências).
4. `docker compose up -d server`.
