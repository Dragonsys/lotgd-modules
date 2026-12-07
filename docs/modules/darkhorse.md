# Dark Horse Tavern

`modules/darkhorse.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
Core forest/travel special: a hidden tavern in the mist with a bartender who sells information on other players, a commentary area, and an old man who hosts gambling mini-games supplied by other modules. Mounts can be flagged to know the way, giving their riders a permanent forest link.

## What it does
- **Finding it:** appears as a random forest or travel event. Riders of a mount with the `findtavern` mount pref get event chance 0 instead, and get a permanent "Take <mount> to <tavern name>" nav under "Other" in the forest.
- **Entrance:** enter the tavern or leave.
- **Main room:** talk to the old man, talk to the bartender, examine the tables (commentary section `darkhorse`, hidden if another module blocks it via `blockcommentarea`), or exit.
- **Bartender:**
  - "Learn about colors": explains colour codes and has a practice box that shows your text raw and rendered.
  - "Learn about my enemies": search players by name (fuzzy letter match, max 100 shown, ordered by level). Picking one costs 100 gold and shows their name, race, level, max HP, gold on hand, weapon, armor, attack, defense, and whether they are uglier or prettier than you (charm comparison). With less than 100 gold you get a joke answer.
- **Old man:** fires the `darkhorsegame` hook so game modules (e.g. `game_dice`, `game_fivesix`, `game_stones`) can add game navs. If any were added he offers to play.
- New-day checks run at the entrance, main room and old man screens.

## Settings
| Setting | Description | Default |
|---|---|---|
| tavernname | Name of the tavern | Dark Horse Tavern |

## Player preferences
None.

**prefs-mounts:**
| Preference | Description | Default |
|---|---|---|
| findtavern | Can this mount find the tavern | No |

## Hooks
- `forest` (event hook) — random forest event, chance 100 unless the mount can find the tavern.
- `travel` (event hook) — same, while travelling between villages.
- `forest` — adds the direct tavern nav for riders of a tavern-finding mount.
- `mountfeatures` — lists "Darkhorse" as a mount feature.
- `moderate` — adds the `darkhorse` commentary section to the moderation list.
- Raises custom hook `darkhorsegame` (arg `return`: the link back) and calls `blockcommentarea` and `adjuststats`.

## Database & files
- No tables. On install, migrates an old `mounts.tavern` column into the `findtavern` mount pref and drops the column.

## Notes
- Security: the enemy search puts the POSTed name directly into a `LIKE '...'` query without escaping (SQL injection from player input). The `who` value in `WHERE login='$who'` is also unescaped, but it only comes from offered links built from real logins.
- `darkhorse_checkday()` and `darkhorse_run()` set `$session['user']['specialinc']` without declaring `global $session`, so those assignments do nothing.
- The enemy lookup shows the target's current gold on hand.
