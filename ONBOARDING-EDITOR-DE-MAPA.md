# BabiloniaOT — Guia do Editor de Mapa

Bem-vindo! Este guia tem **tudo** que você precisa pra editar/criar o mapa do BabiloniaOT
e devolver o resultado sem quebrar nada. Leia inteiro antes de começar — a parte de
**setup do editor** tem alguns truques que economizam horas.

> **Stack:** servidor **Canary** (OpenTibiaBR), protocolo **15.25 / client 1525**.
> O editor de mapa oficial é o **Remere's Map Editor (RME)**, versão compatível com Canary.

---

## ⚠️ Regra de ouro (leia primeiro)

1. **Você edita APENAS o mapa custom:** `otservbr-custom.otbm`.
   **NUNCA** o mapa principal (`otservbr.otbm`, ~177 MB). Todo conteúdo novo (NPCs, castelo,
   áreas, casas, spawns) entra no **custom** — é o caminho seguro, não arrisca o mapa oficial.
2. **Backup antes de editar.** Sempre faça uma cópia do `.otbm` antes de salvar por cima.
3. **Versão dos assets TEM que bater (1525).** Se você abrir o RME com assets de outra versão,
   os IDs de item divergem e o mapa aparece "quebrado". Use os assets **1525** do cliente BabiloniaOT
   (instruções abaixo). Isso é a causa nº1 de retrabalho — não pule.

---

## 1. O que instalar

| Item | Onde pegar |
|---|---|
| **RME (Canary)** — `canary-map-editor-v4.0-windows.zip` | Releases de `github.com/opentibiabr/remeres-map-editor` → extrair em `C:\RME\` |
| **Assets 1525** (catalog + appearances + sprites) | Vêm na pasta do cliente BabiloniaOT: `otclient\data\things\1525\` (do repo do projeto ou do cliente que o dono te passar) |
| **O repositório do projeto** | Link do GitHub privado que o dono vai te dar |

Máquina: 16 GB de RAM roda tranquilo pra editar o **mapa custom** (é leve, ~1–2 MB).
Carregar o mapa principal inteiro é que pede mais RAM — mas você **não** vai mexer nele.

---

## 2. Setup do RME (receita que FUNCIONA — siga à risca)

O RME procura os assets em `<Client directory>\assets\` e exige, nessa pasta,
`catalog-content.json` **e** `package.json`. O caminho do "Client directory" costuma travar no padrão
`...\otclient\data\things\1525`. A receita que resolveu:

**2.1 — Criar um _junction_ do Windows** (no PowerShell, ajuste o caminho pra onde está seu projeto):
```powershell
New-Item -ItemType Junction `
  -Path "C:\TrackBrasil\Otserver(teste)\otclient\data\things\1525\assets" `
  -Target "C:\TrackBrasil\Otserver(teste)\otclient\data\things\1525"
```
> Tem que ser **junction do Windows**. Atalho comum (symlink do Linux/rede) **não** funciona aqui.

**2.2 — Criar o arquivo** `...\otclient\data\things\1525\package.json` com:
```json
{ "version": "15.25.000000", "creation_time": 1732000000, "files": [] }
```
(O RME só usa a `version`; o resto dos assets ele lê do `catalog-content.json`.)

**2.3 — No RME: Preferences → Directories:**
- **Client directory:** `...\otclient\data\things\1525`
- **Monsters Lua:** `...\canary\data-otservbr-global\monster`
- **NPCs Lua:** `...\canary\data-otservbr-global\npc`

**2.4 — Abrir o mapa custom:** File → Open →
`...\canary\data-otservbr-global\world\custom\otservbr-custom.otbm`
No aviso de formato OTBM (mapa salvo com RME 3.8.0), clique **Sim**.

Se tudo estiver certo, o mapa abre com os sprites corretos (itens, chão, paredes com a cara do jogo).
Se aparecer item inválido / sprite errado → quase sempre é **versão de assets errada** (volte ao passo 2).

---

## 3. O que você edita (visual) vs o que o dev entrega (arquivos)

**Você (no RME, visual):**
- Desenhar áreas: cidades, hunts, cavernas, ilhas, templos, PZ, escadas, teleports.
- **Posicionar** o tile/spawn de NPCs e estruturas (ex.: o NPC Inquisition, o Castelo).
- Colocar **casas** (desenhar os tiles da casa).
- Marcar **áreas de spawn** de monstros.

**O dev (arquivos não-visuais, já entregues ou sob demanda):**
- Definição de NPC (`.xml` + diálogo em Lua), entradas de casa (`*-house.xml`),
  entradas de spawn (`*-monster.xml` / `*-npc.xml`), e a lógica Lua de eventos (ex.: Castelo).

**Fluxo típico:** o dev te passa o pacote (NPC/monstro/casa/evento) → você abre o **mapa custom**,
posiciona no lugar combinado e salva → o dono sobe no servidor e testa.

### Primeiros alvos (combinar com o dono)
1. **NPC Inquisition (bless)** — posicionar o spawn do NPC de nome **`Inquisition`** num templo.
   (O script já existe; se o RME não listar o nome na paleta de NPC, avise o dev.)
2. **Castelo / evento de defesa** — desenhar a estrutura/arena no mapa custom.
3. **Área de start / Dawnport** — reforço de dificuldade inicial, se pedido.

---

## 4. Como me devolver o mapa (SEM retrabalho e sem quebrar nada)

O que muda quando você edita é **1 arquivo**: `otservbr-custom.otbm` (pequeno, ~1–2 MB).
Às vezes também um XML de conteúdo em `world/` (casa/spawn), quando combinado.

**Forma recomendada — pelo GitHub (versionado, com histórico, reversível):**
1. Faça `git pull` antes de começar (pega a versão mais nova).
2. Edite no RME e salve.
3. `git add` do `otservbr-custom.otbm` (e de qualquer XML alterado) → `git commit` → `git push`
   (ou abra um **Pull Request** pro dono revisar).
4. **Escreva no commit o que mudou e ONDE** (ex.: "NPC Inquisition no templo de Thais — x:1000 y:1000 z:7").
   Isso é o que evita retrabalho: o dono sabe exatamente o que testar.

> O mapa custom é pequeno, então vai pro Git normalmente (não precisa de Git LFS — o LFS é só pro
> mapa principal de 177 MB, que você não toca).

**Alternativa simples (sem Git):** zipar o `otservbr-custom.otbm` (+ XML alterado) e mandar pro dono
por Drive/Discord, dizendo **o que mudou e onde**.

---

## 5. Como o dono traz o mapa e testa (sem quebrar)

> Esta seção é pro **dono** (fluxo de importar e validar). Setup ideal uma vez só.

**Setup único (recomendado) — bind-mount do mapa custom** pra atualizar com restart (sem rebuild).
No `canary/docker/docker-compose.override.yml`, no serviço `server`, adicionar em `volumes:`:
```yaml
      - '../data-otservbr-global/world/custom/otservbr-custom.otbm:/canary/data-otservbr-global/world/custom/otservbr-custom.otbm'
```
Com isso, trocar o mapa custom = **`docker compose restart server`** (não precisa `--build`).

**Importar e testar:**
1. **Backup:** copie o `otservbr-custom.otbm` atual antes de substituir.
2. `git pull` (ou solte o arquivo novo em `...\world\custom\`).
3. `docker compose restart server` (ou `up -d --build server` se o bind-mount ainda não estiver configurado).
4. **Olhe o log** do server por erro de carga de mapa:
   `docker compose logs server --tail 50` — procure "map" / "invalid" / "error".
5. Logue com o GM **`godfabricio`** (senha `god`), vá até a área editada e confira:
   NPC/estrutura aparece, anda normal, sem "item inválido".
6. Se algo quebrou → **restaure o backup** do passo 1 e peça ajuste ao editor (com print + localização).

---

## 6. Cuidados finais (checklist)
- [ ] Editou **só** o `otservbr-custom.otbm` (nunca o mapa principal).
- [ ] **Backup** feito antes de salvar.
- [ ] Assets **1525** (versão batendo com o servidor).
- [ ] Commit/mensagem diz **o que mudou e as coordenadas** (x, y, z).
- [ ] Nada de arquivo proprietário de outro servidor. Referência visual é permitida; **copiar arquivo, não.**

Dúvida em qualquer passo do setup do RME, chama o dev — a receita do passo 2 foi suada e está testada.
