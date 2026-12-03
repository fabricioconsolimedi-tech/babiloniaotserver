# BabiloniaOT

Servidor de Tibia (estilo **RETRO-PVP**) baseado em **OpenTibiaBR**, em português.
Cópia visual/funcional inspirada no RTC, **sem** usar arquivos proprietários de terceiros.

## Stack
- **Servidor:** Canary (OpenTibiaBR) — protocolo **15.25 / client 1525**, datapack `data-otservbr-global`.
- **Cliente:** OTClient Redemption (Mehah).
- **Site/AAC:** MyAAC.
- **Orquestração:** Docker Compose.

## Estrutura do repositório
```
canary/        -> servidor (engine + datapack + docker). Nossas customizações em canary/docker/custom/
otclient/      -> cliente (binários NÃO versionados; ver abaixo)
site-backup/   -> backup do site
```
Nossas mudanças custom (não-upstream) vivem em:
- `canary/docker/custom/scripts/` — scripts Lua (VIP, lealdade, loot pouch, auto gold convert, etc.)
- `canary/docker/custom/overrides/` — overrides do datapack base (bless, loja, vocations, etc.)
- `canary/docker/custom/config.lua` — config do servidor (rates, branding)
- `canary/data-otservbr-global/world/custom/otservbr-custom.otbm` — mapa custom (editável no RME)

## Pré-requisitos
- Docker Desktop (Windows/Linux/Mac)
- Git (+ Git LFS **não** é necessário — veja nota do mapa)

## Como rodar (dev)
```bash
cd canary/docker
cp .env.example .env     # preencha as senhas no .env
docker compose up -d --build
```
- Site: http://localhost:8080
- Servidor: portas 7171/7172

### Mapa principal
O `otservbr.otbm` (~177 MB) **não** está no git. Opções:
- deixar o servidor baixar no 1º boot (`CANARY_MAP_URL`), ou
- copiar manualmente pra `canary/data-otservbr-global/world/otservbr.otbm`.
O **mapa custom** (`world/custom/otservbr-custom.otbm`) **está** versionado.

### Cliente
Os binários do client (`.exe`, `.dll`, `.pdb`, `otclient/bin/`) **não** vão pro git (grandes / passam de 100 MB).
Pegue o client compilado por um download/zip compartilhado pelo dono. Os **assets** (`otclient/data/things/1525`)
são necessários pro editor de mapa — ver o guia do editor.

## Contas de desenvolvimento (TROCAR antes de produção)
- **GM:** `godfabricio` / `god` (char `GOD`, group 6)
- **Player teste:** `fabricioteste` / `teste`

## Segurança
- Senhas reais ficam no `canary/docker/.env` (ignorado pelo git). Use `.env.example` como base.
- **Antes de ir pra produção:** trocar TODAS as senhas (DB, admin do site, contas de dev) e zerar a base.

## Documentação
- Guia do editor de mapa: `ONBOARDING-EDITOR-DE-MAPA.md`
- Repositórios upstream da stack: ver doc `repositorios-github` do projeto.

## Rebuild vs Restart (resumo)
- Scripts Lua custom (bind-mount) → `docker compose restart server`
- Config / overrides / Dockerfile → `docker compose up -d --build server`
- Site (MyAAC, bind-mount) → aplica ao vivo
