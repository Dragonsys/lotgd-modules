# The Grinch Miniboss

`classic-lotgd/thegrinch.php` · **Category:** Holidays|Christmas · **Version:** 1.0 · **Author:** ShinobiIceSlayer, modified by Neji
**Requires:** None declared (item drops need the Shinobi Legends `inventory` module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Christmas "Winter Challenge" arena reached from the forest, with 12 difficulty tiers of level-19 boss creatures plus minions, item loot, and a per-tier hall of fame shown in the village. Built on a copy of Shinobi Legends' "Elite Forest" and needs specially prepared creatures and inventory items.

## Resurrection compatibility
**Not planned for conversion.** Naruto or Bleach content for a system that is not converted or not planned.

## What it does
- **Forest**: a "Winter Challenge" nav section with a link named after the Grinch (setting `grinch`). It is shown all the time while the module is active, so enable it only for the season.
- **Arena page**: 12 challenge links from "Tiny Challenge" (tier 0) up to "Please don't click" (tier 11), grouped as Fight / More Fights / Hardcore. Forest special events can fire here (module event type `thegrinch`, chance `specialchance`).
- **Searching** costs 1 forest turn. The fight is against a random creature of level 19 whose `creaturecategory` is `<categories>-<tier>` (e.g. `grinch-3`). If no such creature exists, a built-in "Kyuubi" (10,000 HP, or an "Empowered Kyuubi" with 20,000 HP on tier 1) is used.
- From tier 2 up, two "Kyuubi Elf" minions join the fight (400 to 4,000 HP, stronger at higher tiers); players with more than 1,500 dragon kills also get three "Backup Elf for Demigods" (8,000 HP each). Minions use the AI script `scripts/poison1_claws.php` if it exists.
- **Fight limit**: the `seen` counter goes up after every win or loss; once it is above `maxseen` (default 3) the player is turned away. Because the test is `>`, a player actually gets `maxseen + 1` fights per day. Reset on new day.
- **Victory**: normal forest victory rewards, the per-tier win counter `enemy-<tier>` goes up, and the player gets a random inventory item: class "Loot" for tiers 0–4, "Secret Scroll" for tiers 5–6, "Potion" for tiers 7–11; tiers 10 and 11 get a second item.
- **Defeat**: a death message goes to the news, but the player is left alive with 1 HP and loses no gold or experience.
- **Village**: every village page shows "Top <Grinch>-Slayers": for each of the 12 tiers the boss name, the player with the most wins, their count, and the viewer's own count.

## Settings
| Setting | Description | Default |
|---|---|---|
| specialchance | Chance for special event in the arena | 10 |
| categories | Creature category prefix (the tier number is appended as `-N`) | grinch |
| grinch | Name of the Grinch | `` `2T`@he `2G`@rinch `` |
| maxseen | How often per day (see off-by-one above) | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seen | Fights today | 0 |
| lastwon | Last fight log line (an unused SQL VALUES string) | – |
| enemy-0 … enemy-11 | Wins against each tier | 0 |

## Hooks
- `forest` (priority 0) – adds the Winter Challenge link.
- `newday` – resets `seen`.
- `village` – prints the 12-tier hall of fame.

Module hooks it calls for others: `thegrinch-desc`, `elite`, `thegrinchsearch`, `soberup`, `forestfight-start`, `thegrinchfight-start`.

## Database & files
- Reads `creatures` (needs creatures in categories `grinch-0` … `grinch-11` at level 19 – none are supplied), `module_userprefs`, `accounts`.
- Reads the `item` table and calls `add_item()` from `modules/inventory/lib/itemhandler.php` (Shinobi Legends inventory system).
- A `thegrinchlog` table is referenced only in commented-out code.

## Notes
- Depends on Shinobi Legends features: the inventory module, creature AI scripts (`creatureaiscript`, `scripts/*.php`), `restore_buff_fields`/`calculate_buff_fields`, `select_deathmessage_array`/`select_taunt_array` and extended colour codes. Check these exist in your core before enabling.
- The village hall of fame runs about 36 queries (3 per tier, including two `ORDER BY rand()` creature lookups) on every village page view.
- Tiers 3–4 were meant to drop "Advanced Equipment" but a missing `break` makes them fall through to "Loot".
- `$multi` is only ever 0 or 1, so the pack-of-monsters code (and the "thrill"/"suicide" branches using undefined `$extrabuff`) is dead.
- The file runs `require_once("common.php")` at the top, which is unusual for a module.
- The `categories` setting is pasted into SQL without escaping (admin-only input).
- The pref type `readyonly` is a typo for `readonly`, so the counters are editable in the user editor.
