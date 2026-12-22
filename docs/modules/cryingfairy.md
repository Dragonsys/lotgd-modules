# Crying Fairy

`classic-lotgd/cryingfairy.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Aelia
**Requires:** lumberyard (DaveS), metalmine (DaveS), quarry (DaveS), beach (eph), raide (eph), library (Chris Vorndran), alignment, mountupgrade (expanded by Aelia)
**Source:** cryingfairy.zip from dragonprime-reborn.ca

## Summary
A long, multi-day quest for high-DK players: the fairy Lexa asks the player to gather materials for a magical machine across several other modules' locations, which turns out to be a trap. Players who research the machine turn the spell on her and get a "Wisp" mount that grows with the mountupgrade module. Needs many other modules and an SQL import.

## Resurrection compatibility
**Not planned for conversion.** It needs eight other modules that are not converted (Materials, Beach, Library and more).

## What it does
- **Start (forest event):** players with at least `mindk` dragon kills (default 25) meet Lexa at `chance`% (default 30), at most once a day. Saying yes starts the quest; saying no sets "Declined" (she can be met again). While the quest is in progress later encounters show hints; after the materials phase they just give a gem.
- **The Machine:** a "Fairy Lexa's Machine" link appears in the forest (in the `fairyloc` city if `cities` is active). There the player sees a bulletin board of materials and hands them over.
- **Materials (all must be delivered):**
  - `squares` wood (lumberyard), `blocks` stone (quarry), `metal3` mithril, `metal2` copper, `metal1` iron ore (metal mine) — taken from those modules' stored amounts through a form; 5 quest points per material completed.
  - **Anesthetic salve:** ask the healer, who wants 100% alcohol from the inn's bartender. The bartender's guess-a-number game (1–5) is rigged to fail on the first try; after that the player can retry once per day at 1 in 5.
  - **Magic jewel:** the weapon shop trades it for a weapon with attack 16 or more; the player is left with a "Stick" (attack 1, value 1).
  - **Bucket of sand:** one scoop at the beach, then four further days of sorting (one beach visit per day).
  - **Unicorn horn:** a shady stranger at Ramius's Aide sells it for `unicorn` gold (default 50,000, payable in installments), then refuses to hand it over and must be fought (level-16 enemy with twice the player's attack and defence, 1.8–2.24× max HP, plus a 20-round six-shadow buff). Win: horn, +1000 gold, experience `level×44 + DK×4`. Lose: the player dies, loses all gold and 10% experience, and can rechallenge after a new day.
- **Assembly:** `turns` forest turns (default 50) spent at the machine, at most `maxturns` (default 5) per day.
- **Research (optional but decisive):** at the library, 9 research steps of `research` turns each (default 3), one per day.
- **Placing the jewel:** without full research, the player panics and is cursed: attack and defence ×0.5 for up to 300 rounds (survives new day), and must wait `wait` new days (default 25) before trying again. With full research, the player overpowers Lexa, who becomes a Wisp; accepting replaces the current mount with mount `mountid` (default 337) and resets the player's mountupgrade progress. Declining loses the reward for good.
- Quest points (out of "150") are awarded at each step and shown on a "Lexa's Quest" ranking reachable from the Hall of Fame.
- **Install steps:** import `modules/cryingfairy/cryingfairy.sql` into the database. It inserts the Wisp and 18 fairy mounts (ids 337–358) into `mounts`, plus the `mountupgrade` evolution data (good/evil paths by alignment) into `module_objprefs`. Table names in the SQL are unprefixed. If you use different mount ids, set `mountid` accordingly.

## Settings
| Setting | Description | Default |
|---|---|---|
| fairyloc | Which forest the fairy lives in (must be a city with a forest) | villagename |
| mindk | Minimum DKs to find the fairy | 25 |
| chance | Chance to encounter the fairy in the forest (%) | 30 |
| mountid | Mount id awarded at the end | 337 |
| squares | Squares of wood needed | 20 |
| blocks | Blocks of stone needed | 20 |
| metal3 | Grams of mithril needed | 1000 |
| metal2 | Grams of copper needed | 1000 |
| metal1 | Grams of iron ore needed | 1000 |
| unicorn | Gold cost of the unicorn horn | 50000 |
| turns | Turns needed to assemble the machine | 50 |
| maxturns | Turns per day a player can spend building | 5 |
| research | Turns per research step (9 steps) | 3 |
| wait | New days to wait after being cursed | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| points | Quest points | 0 |
| encounter | Had the forest event today | 0 |
| firstvisit | Had a first visit (unused) | 0 |
| agreed | Quest stage (-1 declined … 6 finished) | 0 |
| squares, blocks, metal3, metal2, metal1 | Materials given so far | 0 |
| salve | Salve stage (0–6) | 0 |
| jewel | Jewel stage (0–2) | 0 |
| sand | Sand stage (0–10) | 0 |
| unicornpay | Gold paid towards the horn | 0 |
| unicorn | Horn stage (0–5) | 0 |
| turns | Turns spent assembling | 0 |
| turntoday | Turns spent today (declared; the code actually uses an undeclared pref `turnstoday`) | 0 |
| research | Research completed (0–9) | 0 |
| researched | Researched today | 0 |
| wait | Days waited after being cursed | 0 |

## Hooks
- `newday` – resets daily flags, advances sand and unicorn-rematch stages, counts curse wait days.
- `forest` – "Fairy Lexa's Machine" link.
- `footer-healer` – salve request link.
- `footer-inn` – "100% Alcohol" link at the bartender.
- `footer-raide` – the shady stranger at Ramius's Aide.
- `footer-weapons` – magic jewel link.
- `footer-beach` – collect sand link.
- `footer-hof` – "Lexa's Quest" ranking link.
- `library` – research link.
- Event hook `forest` – meeting Lexa (chance from `cryingfairy_chance()`).

## Database & files
- Helper folder `modules/cryingfairy/`: one file per run op (`cryingfairy_<op>.php`), `cryingfairy_runevent.php`, and `dohook/<hookname>.php`.
- `modules/cryingfairy/cryingfairy.sql` – mounts and mountupgrade data to import.
- `modules/cryingfairy/cryingfairy/` is an identical duplicate copy from the archive and is not used.
- Reads/writes other modules' prefs: `allprefs` of lumberyard, quarry and metalmine; mountupgrade prefs.

## Notes
- **SQL import bug:** the `module_objprefs` INSERT lists mount 356 twice for every setting (the second should be 357). Because `module_objprefs` has a primary key on (modulename, objtype, setting, objid), MySQL rejects the whole multi-row INSERT with a duplicate-key error, so none of the mount-upgrade data is imported unless the file is fixed first.
- Forms (turns, materials, gold) clamp negative and too-large values, so the obvious form exploits are handled; non-numeric input is not rejected but has no useful effect.
- The run page includes `cryingfairy_<op>.php` straight from the query string; this is safe only because core forced navigation blocks un-offered URLs.
- `fight.php` defeat branch logs an undefined `$exp`.
- Many "Return" links are labelled "Return to the Internet" but go to the forest.
