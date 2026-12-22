# Das Stadttor (The City Gate)

`classic-lotgd/stadttor.php` · **Category:** Stadttor · **Version:** 1.7 · **Author:** Apollon und BansheeElhayn
**Requires:** cities (core)
**Source:** stadttor-pack.zip from dragonprime-reborn.ca

## Summary
A German module that puts a guarded city gate and city wall between the village and the outside world (forest, travel). Players with a bounty on their head risk being caught, wounded, killed, jailed or forced to fight the gate commander. It also adds a "fields" camp with its own chat. All text is in German.

## Resurrection compatibility
**Not planned for conversion.** All of its text is German, and I am leaving the whole city gate pack in the archive.

## What it does
- **Arriving in a city** (all cities if `alle` is on, otherwise only `ort`): the first village view after coming from elsewhere shows an "outside the gate" page instead of the village, with most village navs blocked and two choices: **Das Stadttor** (gate) or **Die Stadtmauer** (wall). Once inside, the village nav gets gate/wall links, and the forest, PvP, travel (`cities`/`worldmapen`) and logout links are removed from the village.
- **Forest / travel / world map:** the "back to village" links are replaced by gate and wall links.
- **The gate:** if the player's open bounties (from the core `bounty` table) total no more than `kopfgeld`, they pass freely. Above that, a random roll (1–22, or 1–24 with `jail` active):
  - 14 in 22: slip through unnoticed.
  - 4 in 22: grabbed but escape, losing 10% HP; news.
  - 2 in 22: shot dead by troll archers – gold lost, +15 favor, bounties marked claimed; news.
  - 2 in 22: cornered by the gate commander – fight.
  - With `jail`: 2 in 24 arrested by the sheriff and jailed (bounties cleared).
- **The commander fight:** HP = level x random(`minleben`..`maxleben`) + DKs x10 (if `dk` on); attack/defence = player's + `abonus`/`dbonus`.
  - Win: experience x1.1 (10% of total), news, then continue.
  - Lose: death, all gold lost, experience x0.9, bounties marked claimed; news.
- **The wall:** a secret door to sneak in or out. With a bounty above `kopfgeld`: 18 in 20 pass, 1 in 20 wounded (-10% HP), 1 in 20 killed (as above); with `jail`, 1 in 21 arrested. With `navmauer` on, the player stops inside the wall where other modules can add content (`mauer_beschreibung`, `mauer_nav` hooks).
- **Die Felder (fields camp):** a commentary area ("Felder") outside the gate with links to PvP, the forest, and "logout at camp".
- **Character stats:** shows the player's total open bounty ("Kopfgeld") if `anzeige` is on.

## Settings
| Setting | Description | Default |
|---|---|---|
| ort | Where should the city gate appear | village name setting |
| alle | Make the gate available for ALL cities (overrides `ort`) | 1 |
| navmauer | Allow navigation inside the city wall (lets add-on modules hook in) | 1 |
| minleben | Commander minimum HP per player level | 10 |
| maxleben | Commander maximum HP per player level | 15 |
| dk | Commander gets stronger with each of the player's DKs | 1 |
| abonus | Commander attack bonus over the player's attack (1–10) | 2 |
| dbonus | Commander defence bonus over the player's defence (1–10) | 2 |
| kopfgeld | Bounty total above which the guards take interest | 100 |
| anzeige | Show the player's bounty in the stats | 1 |

## Player preferences
Declared under the misspelled key `"pref"` (so not shown in the editor): `woher` (where the player came from, default "Neuinstallation"). An undeclared pref `vonmodul` is also used.

## Hooks
- `village` – gate page on arrival; gate/wall navs and nav blocking inside.
- `changesetting` – keeps `ort` in sync when the capital is renamed.
- `forest`, `travel`, `worldnav`, `potion` – replace village links with gate/wall links.
- `charstats` – bounty display.
- Provides hooks: `stadttor`, `stadttor_beschreibung`, `mauer_beschreibung`, `mauer_nav`.

## Database & files
- Reads and updates the core `bounty` table (sets `status=1` when the guards collect). Writes jail prefs (`injail`, `wantedlevel`, `village`) when the `jail` module is active.
- Helper files used: `modules/stadttor/stadttor_main.php` (gate), `schleichen.php` (sneak in), `schleichen1.php` (sneak out).
- Other files in `modules/stadttor/` (`arena.php`, `galgen.php`, `henker_main.php`, `kopfgeld.php`, `rechja.php`, `rechnein.php`) belong to other modules of the same pack and are not loaded by this module.

## Notes
- **Stat inflation bug:** the commander is built with `$session['user']['attack'] += abonus` and `defense += dbonus`, which permanently raises the player's own attack and defence by 2 each time the fight starts.
- Beating the commander gives 10% of the player's total experience, which is very large for high-level players.
- The death outcomes write `experience*0.97` without assigning it, so no experience is actually lost there.
- `require_once("common.php")` inside `run`, and `page_header`/`page_footer` inside the `village` hook, are unusual; the village hook ends the page itself on arrival.
- Removes logout and PvP from inside the village; logout is only via the fields camp, which may confuse players.
- Uses `$row[amount]` (bare constant as array key), which is a fatal error on PHP 8.
