# Ruin World 2: Dinosaur World

`classic-lotgd/ruinworld2.php` · **Category:** Forest Specials · **Version:** 5.21 · **Author:** DaveS
**Requires:** None (optional lostruins, allprefseditor, alignment)
**Source:** ruinworld20.zip from dragonprime-reborn.ca

## Summary
A large forest special (also a Lost Ruins location) set in a land of dinosaurs: a native village market, a cave with a dinosaur and eggs that hatch into dinosaur mounts, a pterodactyl hunt, and a plain with a shaman and magic flowers. More areas unlock with dragon kills since first visit.

## What it does
- Forest event with weight `forest` (default 100), for players with `mindk` DKs (default 1), once per day. Leaving requires visiting the cave, plain and village first, or finishing an activity.
- Random encounters on any move: a tar stick torch (2 in 120) or a random dinosaur fight (1 in 120, up to `random` times, default 3).
- **Village** (gems are the currency; areas unlock by DKs since first visit): general stall (torch, 2 gems), healing stall (`healerstall`, 1 gem/day elixir: full heal, +1 permanent HP if `permhp`, HP to 1, HP to 150%, or a regen buff; refused if you attacked the shaman), food stall (`foodstall`, 1 gem/day egg: +2 or +3 turns, -1 turn, nothing, or 2 gems back), weapons stall (`weaponstall`, 3 gems once: Sabertooth Club, +1 weapon damage and attack), mystic (`mysticstall`, 1 in 3, once: level x 25 + DK x 4 experience).
- **Plain:** pick flowers (keep: attack/defense buff, damage minion, allergy debuff, -20 HP, +200 gold, or "PrettyBoy" title and +2 charm; or send one by system mail to any player). Talk to the shaman (1 turn) for hints and possibly a torch, or attack him (fight; win gives experience and alignment -3).
- **Cave:** commentary area (`lostcave`), cave paintings (images), and with a light source a fork: small gold/gem finds; the right path leads to the Mother Dinosaur. Fight it or steal an egg; a stolen or won egg can be raised and hatches into a random baby Pterodactyl, Raptor or Triceratops mount replacing the current one. The mount grows to juvenile after 25 days and adult after 50.
- **Pterodactyl hunt** (`pterodk` DKs, 3 turns, once a day): throw rocks at the nest (hits, gold, gems, torch), climb the cliff, fight the pterodactyl, and loot the nest (gold up to `pterogold`, gems up to `pterogem`, or an egg to sell or eat: +attack, +defense, +50 HP, +1 max HP if `permhppter`).
- Losing any fight kills the player with experience loss and all gold lost.
- After `dkreset` DKs (default 8) since first visit, all progress resets.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Minimum DKs to encounter | 1 |
| forest | Forest encounter chance | 100 |
| dkreset | DKs since starting to reset the module | 8 |
| usepics | Show pictures | 1 |
| random | Random dinosaur encounters allowed | 3 |
| permhp | Chance of permanent HP from the healer | 1 |
| healerstall | DKs needed for the Healer's Stall | 1 |
| weaponstall | DKs needed for the Weapon Stall | 3 |
| foodstall | DKs needed for the Food Stall | 4 |
| mysticstall | DKs needed for the Mystic Stall | 5 |
| pterodk | DKs needed to hunt the pterodactyl | 4 |
| pterogold | Max gold from the nest | 1000 |
| pterogem | Max gems from the nest | 3 |
| permhppter | Chance of permanent HP from a pterodactyl egg | 1 |
| dlhp / dlatt / dldef | Cave dinosaur HP / attack / defense multipliers | 1.2 |
| dbabyid1–3, djuvenileid1–3, dadultid1–3 | Mount ids created at install (view only) | |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Serialized progress (encounters, stalls, cave, pterodactyl, shaman, egg type and ages) | (empty) |

## Hooks
- `dragonkill`: counts DKs since first visit, resets after `dkreset`.
- `newday`: daily resets and dinosaur mount aging/growth.
- `allprefs`, `allprefnavs`: editor links.
- Event hook `forest`: `ruinworld2_chance()`.

Provides hooks `ruinworld2-continue`, `ruinworld2-hill`, `ruinworld2-plain`, `ruinworld2-cave`.

## Database & files
- Install adds nine mounts (Baby/Young/adult Pterodactyl, Raptor, Triceratops) in category "Exotic Creatures" to `mounts`; uninstall deletes them by name.
- Helpers in `modules/ruinworld2/` (install, uninstall, func, and one file per action); images in `modules/ruinworld2/ruinworld2img/`; readme `modules/ruinworld2/readme.txt` (says to uninstall versions before 5.0 first).
- Commentary section `lostcave`.

## Notes
- **PHP 7+:** the install uses `mysql_query()`, removed in PHP 7, so installing fails on modern PHP.
- **Security:** the send-flower search puts the POSTed name into a `LIKE` without escaping (SQL injection).
- Rock throwing never advances the counter (`pterothrow` always set to 1), so it can be repeated without limit.
- Selling a pterodactyl egg "for gems" adds the amount to gold instead.
- The retreat's turn changes use `turn` (typo), so they do nothing. The cave's left branch sets a stray `cavefind` pref, so its find can repeat.
- The superuser editor op has no access check of its own; it depends on the game letting players follow only the links it offered.
