# Walka z Bossem (Boss Fight)

`classic-lotgd/boss.php` · **Category:** Ciuf · **Version:** 0.1.0 · **Author:** Ciuf
**Requires:** None declared (uses the `rep` module's settings and prefs, and a `bosses` table it does not create)
**Source:** lotgd-archivist/smok (modules)

## Summary
An unfinished Polish replacement for the dragon kill: at level 15 the player must first find a "pokeball" (crystal) in a forest fight, then fight a boss in a specific city; winning counts as a dragon kill and resets the character. Text is Polish with many `[FIXME]` placeholders, and it depends on a database table and city names from the original "smok" server.

## Resurrection compatibility
**Not planned for conversion.** An unfinished Polish module.

## What it does
- **Finding the pokeball:** after any won battle, a player of level 15+ without the pokeball, standing in the right city, has `pokeball_chance`% (default 5) to find it. If `pokeball_walker` is on, the pokeball is global: the city is in the `pokeball_location` setting, and after someone finds it, it moves to a random city from a hard-coded list (Dendralium, Deus Nocturnem, Glorfindal, Glukmoore, Kumrum, Nautileum, Qexelcrag, Romar) and a news line is posted. Otherwise it is found in the boss's city.
- **Boss nav:** in the forest of the player's `bosslocation` city, a level 15+ player who has not seen the dragon today and has the pokeball gets "Walcz z bossem!" (Fight the boss).
- **Entering:** shows the boss intro text and offers fight or flee. Fleeing sends the player to the village and marks the dragon as seen for today.
- **Boss strength:** level 18, base attack 45, defence 25, 300 HP, plus extra points derived from the player's attack/defence dragon points and max HP (like the core dragon), then everything multiplied by `dragonkills × boss_multiplier` (×1 at 0 DKs).
- **Victory:** dragon kills +1, then a reset like `dragon.php`: buffs stripped, most account fields reset to their database defaults (a long preserve list keeps name, gold, gems, attack, defence, HP, equipment, DKs and more), title cleared, attack/defence re-added from dragon points, +5 charm, +1 gem for a flawless win. Fires `dragonkilltext` and `dragonkill`, grants reputation (`rep_for_boss_kill` from the `rep` module × DKs), clears the pokeball and loads the next boss from the `bosses` table.
- **Defeat:** news message and a link to the Shades.
- **Character stats:** a "Boss info" block with boss name, location and crystal count; while `dev` is on (default) it also shows the pokeball location and experience needed.

## Settings
| Setting | Description | Default |
|---|---|---|
| dev | Developer version (shows debug stats to players) | Yes |
| pokeball_chance | Chance of finding the pokeball (%) | 5 |
| pokeball_walker | Is the pokeball global and in a random city? | Yes |
| pokeball_location | Current city of the global pokeball | Nautileum |
| forest_multiplier | Forest creature multiplier | 2.0 |
| boss_multiplier | Boss attack/defence/HP multiplier per DK | 2.0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bosscurr | Id of the boss the player will fight | -1 |
| bossname | Boss name | Nocny Pomiot (coloured) |
| bossweapon | Boss weapon | Senne Koszmary (coloured) |
| bossdesc_before | Text before the fight | long Polish description |
| bossdesc_after | Text after winning | long Polish description |
| bosslocation | City where the boss appears | Deus Nocturnem |
| has_the_pokeball | Player has found the pokeball | No |

## Hooks
- `forest`: "Fight the boss" nav when the conditions are met.
- `charstats`: boss info block.
- `battle-victory`: pokeball find roll.
- Event hook `forest` with chance `return 0;`: never triggers (its `runevent` would redirect to the boss).

## Database & files
- Reads table `bosses` (columns bossid, bossname, bossweapon, bossdesc_before, bossdesc_after, bosslocation); the module does not create it and no SQL is included.
- Calls `addnews`, `debuglog`, `createstring`, and the `rep` module's `rep` pref / `rep_for_boss_kill` setting.

## Notes
- `forest_multiplier` is never used. `$dev` in the run function is never set, so the DEV navs there never appear.
- The core green dragon is not blocked, so both paths to a dragon kill remain.
- `while (list() = each())` is used three times; `each()` was removed in PHP 8. The module also does `require_once("common.php")` at file level.
- Pref defaults contain Polish text in a broken legacy encoding.
- The victory flow relies on nav flow (forced navigation); `flawless` comes from the link the fight page created.
