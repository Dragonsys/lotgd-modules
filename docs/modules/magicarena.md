# Magical Arena

`classic-lotgd/magicarena.php` · **Category:** Village · **Version:** 1.1 · **Author:** Kalazaar
**Requires:** arena 1.4 (also uses witchgarden for ingredients and clanforge for the shop/mixing links)
**Source:** arena.zip from dragonprime-reborn.ca

## Summary
An add-on to the Arena module that adds a second, potion-based player-vs-player arena. Players mix potions from Witches Garden ingredients, level up their potion skill, trade ingredients and potions in a clan shop, and challenge online players to turn-based magic duels with a win ranking in the Hall of Fame.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- **Forest event** (chance 100, no limit): the player finds half of a potion recipe note, one of 28 fragments (two per potion). Nothing else happens.
- **Mixing** (nav "Potions" on the clan forge page, op `mixp`): with at least 5 ingredients and fewer than 20 potions in total, the player picks 5 ingredients in order from monkhood, basilisk venom, hemlock, mandrake and obsidian dragon scale. A correct sequence creates one of 14 potions (Vires, Valde Vires, Tutaminis, Navitas, Confuto Navitas, Navi, Diligo, Abominor, Fragilitas, Parum Nex, Propinquus ut Nex, Levo ut Sublimitas, Umbra, Flamma of Abyssus). A wrong sequence still uses up the chosen ingredients. Every 20 potions of a kind made raises that potion's level by 1, up to 20; potion strength scales with level.
- **Potions book** (bio page, own bio only): lists the recipes of potions the player has made or owns.
- **Shop** (nav "Potions" on the clan forge shop page):
  - Sell ingredients for `sellvalue` gold each.
  - Sell potions to the clan's shop stock for (potion level x count x `potionvalue`) / 2 gems.
  - Buy potions from the clan's stock for `potionsale` gems each.
- **Magic duels** (reached from the Arena module's "Magical Arena" section, `arena&op=magic`): register/deregister, challenge a registered, logged-in player from one level below to two levels above; the target gets a system mail and must accept within 3 minutes. Both players' max HP, attack and defense are copied into an `arena` table row and the two take turns (`magichit`), each optionally drinking a potion per turn (attack, defense, HP boosts, flying, love/hate, weakening or life-draining effects). There is no death. A player who does not act within 180 seconds loses. Wins and losses are recorded in `arenastats`.
- **Hall of Fame**: "Magical Arena" link under Warrior Rankings shows the top `list` players by magic wins.
- **Rules page** (op `rules`).

## Settings
| Setting | Description | Default |
|---|---|---|
| sellvalue | Gold paid per ingredient sold | 1000 |
| potionvalue | Gem value per potion level when selling potions | 2 |
| potionsale | Gem price to buy a potion from the shop | 125 |
| list | Number of players shown in the HoF | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showstats | Would you like to see potions? (unused) | 1 |
| tourreg | Registered for tournament? (unused) | none |
| Vires … FlammaofAbyssus | Count owned of each of the 14 potions | none |
| level1 … level14 | Skill level for each potion | none |
| made1 … made14 | Potions made towards the next level | none |
| love | Under the effect of a love potion | none |
| lastpotion | Last potion used in battle | none |

Clan preferences (`prefs-clans`): `i1`–`i5`, "how many of ingredient N for sale" – declared but not used by the code.

## Hooks
- Event hook `forest` – recipe-note fragment, chance 100.
- `clanforge-shop` – adds the "Potions" shop nav.
- `clanforge` – adds the "Potions" mixing nav.
- `bioinfo` – adds "Potions Book" on the player's own bio.
- `footer-hof` – adds the Magical Arena HoF link.

## Database & files
- Creates table `potions` (potionsid, name, amount, clanid) – the per-clan potion shop stock. Dropped on uninstall.
- Uses the Arena module's `arena` and `arenastats` tables and its prefs (`magicreg`, `mfight`, `mbattleid`, `mmin`, `mtimeout`, `mcancelled`, `mlasthit`, `mbonushit`) and setting `name2`.
- Reads/writes the `witchgarden` prefs `monkhood`, `venom`, `hemlock`, `mandrake`, `scale`.
- `run()` includes `modules/arena/magicarena.php` (about 3,500 lines), which contains all pages. `modules/arena/arena.php` belongs to the Arena module.

## Notes
- **Exploit – ingredient selling:** `ingsellfinish` takes the five POST counts as typed, never checks them against what the player owns, and pays `count x sellvalue` gold. Posting a huge number gives unlimited gold (ingredient prefs go negative); a negative number takes gold away.
- **Exploit – potion selling:** `potsellfinish` likewise trusts the POST counts, so a player can post large counts for any potion with a level above 0 and receive unlimited gems. The form field for Abominor is misnamed `por8`, so Abominor cannot be sold normally; and the first sale of a potion type inserts a shop stock of 1 regardless of the count sold.
- The win counter on the challenger's normal victory reads `$rowr['mgaicwins']` (typo), so a player's `magicwins` is reset to 1 on each such win instead of incrementing; timeout wins do increment correctly.
- Player names and stats are inserted into the `arena` table unescaped; a name containing an apostrophe breaks the challenge insert.
- `bioinfo` looks the player up with `login='$char'`; if the core passes a numeric account id in `char` the lookup fails and the Potions Book link never appears.
- The "mastered" message says level 50 but the cap is 20. The rules mention a hit point cap, but that code is commented out.
- When a wrong mix uses obsidian dragon scale, the deduction is written to module `witcharden` (typo), so the scale is not actually used up unless the count drops to 0.
- In `runevent`, `$op==httpget('op')` is a comparison, not an assignment; the note is always shown.
