# Mystie's Sweet Shoppe

`classic-lotgd/sweets.php` · **Category:** Village · **Version:** 1.42 · **Author:** Chris Vorndran
**Requires:** None
**Source:** sweets.zip from dragonprime-reborn.ca

## Summary
A village sweet shop where players buy random sweets for a random boon, chat in a back room, and prank other players with chocolate (cosmetic dumping or "Choco-Guns" that cost the victim a turn).

## What it does
- "Mystie's Sweets Shop" in the market section of the village set in `sweetloc`, for players with at least `mindk` dragon kills.
- **Sample Mystie's Wares** (up to `times` per day, `menu_cost` gold each). Random boon (1–15):
  - 1–5: gold, 1000 / 500 / 333 / 250 / 200;
  - 6–10: lose 18–30 hitpoints (not below 1);
  - 11–13: +1 to 3 forest fights;
  - 14–15: 1 or 2 gems.
- **Talk Amongst Others**: commentary section `sweettalk` (listed in the moderation page as "Sweets Shop").
- Prank, depending on `dump`:
  - **Dump Chocolate** (dump = 0): pick an online player; next time they see the village they get a "Special Event" message saying who dumped chocolate on them. No game effect.
  - **Choco-Guns** (dump = 1): search for an offline player by name and pay `gun_cost` gold. The victim gets a system mail, and on their next new day loses 1 turn and gets a 15-round "Chocolate Sluggishness" buff (attack x0.9).

## Settings
| Setting | Description | Default |
|---|---|---|
| times | Samples per day | 3 |
| menu_cost | Cost of a sample in gold | 100 |
| dump | Method: 0 Chocolate Dumping, 1 Choco-Guns | 0 |
| maxdump | Times chocolate can be dumped | 10 |
| gun_cost | Cost to fire the Choco-Guns | 500 |
| mindk | Minimum DKs before the shop appears | 0 |
| sweetloc | Where Mystie appears | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stuff | Serialized state: samples used, gun use, dumps, covered, pending event message (view only) | |

## Hooks
- `village` – shop nav; shows a pending chocolate-dump message.
- `newday` – resets daily counters; applies the Choco-Gun penalty.
- `changesetting` – follows a village rename.
- `moderate` – adds the `sweettalk` section to moderation.

## Database & files
No tables. Commentary section `sweettalk` (deleted on uninstall). Helpers: `modules/sweets/sweets_run.php` (pages), `modules/sweets/sweets_lib.php` (boon table).

## Notes
- **SQL injection:** the Choco-Gun search puts the POST field `name` unescaped into a `LIKE` query.
- Choco-Gun daily limit checks a separate pref `gun_use` that is never set (the flag is saved inside `stuff`), so the gun can be fired any number of times per day.
- The dump counter is never incremented, so `maxdump` is not enforced. Dumping reads a non-existent pref `internal` and then overwrites the victim's whole `stuff` array, clearing their daily counters and any pending Choco-Gun penalty.
- The `displaynews` setting used for dump news does not exist, so no news is posted.
- Samples are profitable on average: the expected gold from the boon (about 152) is above the default 100 gold cost, before counting turns and gems.
