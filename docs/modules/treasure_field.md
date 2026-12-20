# Treasure Field

`classic-lotgd/treasure_field.php` · **Category:** Village · **Version:** 1.0 · **Author:** Kurt Mills
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A village shop where two Naruto characters (Deidara and Gari) charge gold to dig in a patch of earth, with ten random outcomes from a gem or big gold win to explosions and debuffs.

## What it does
- **Village** (only in the village set by `treasure_fieldloc`, default Iwagakure): "Treasure Field" in the market nav section.
- The player can dig `perday` times per day (default 1) for `cost` gold (default 100). Without enough gold they are chased off.
- Each dig rolls 1–10:
  - 1: +1 gem.
  - 2–3: gold equal to 5 × `cost`.
  - 4: "Clay Bomb" buff – one round of area damage (5–10 × level) in the next fight.
  - 5–6: find junk (boot, potato, rock, …) **and** also the 7 result (see Notes).
  - 7: lose 1 forest turn (if any left).
  - 8: –1 charm.
  - 9: lose a quarter of current hit points.
  - 10: "Burnt Skin" debuff – enemy attack ×1.2 for 10 rounds.
- `tries` resets on new day. If the village is renamed, the location setting follows.

## Settings
| Setting | Description | Default |
|---|---|---|
| perday | Tries at digging per day | 1 |
| cost | How much to dig (gold) | 100 |
| treasure_fieldloc | Village the treasure field is in | Iwagakure |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| tries | Times dug today | 0 |

## Hooks
- `village` – adds the nav in the configured village.
- `newday` – resets `tries`.
- `changesetting` – follows village renames.

## Database & files
None.

## Notes
- Results 5–6 are missing a `break`, so the junk find also runs the "lose a turn" text and turn loss; turn loss therefore happens 30% of the time.
- The dig step does not re-check gold or tries; it relies on the nav only being offered when allowed.
- Default location Iwagakure is a Shinobi Legends village; set it to one of your cities.
