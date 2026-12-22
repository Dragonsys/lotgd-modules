# The Ice Castle

`classic-lotgd/icecastle.php` · **Category:** Village · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None (optionally uses `stafflist` and `marquee` for flavour text)

## Summary
A winter attraction (shown as "The Ice Palace") in a village: the player wanders through coloured ice rooms and gets a random small reward or scare. A scare ends visits for the day.

## Resurrection compatibility
**Not planned for conversion.** The Ice Palace is a winter attraction, and I decided not to offer holiday or seasonal modules on Resurrection Enhanced.

## What it does
"The Ice Castle" appears in the tavern section of the village nav in the configured village. The player picks a route through coloured rooms (Blue, Yellow→Amber/Violet, Green, Red, etc.); every route ends in the same random outcome, rolled 1–10:
- 1 (10%): +1 gem.
- 2–3 (20%): +100 gold.
- 4 (10%): find a staff member (random `stafflist` staff, or the barkeep/MightyE) in a silly costume (from `marquee` suits, or "snowman"); HP ×1.05.
- 5 (10%): mints; +1 charm.
- 6 (10%): chased by a "dancing queen"; −1 charm. Scare.
- 7 (10%): staff member jumps out; HP ×0.9 (min 1). Scare.
- 8 (10%): candy cane; +1 forest fight (+2 for players with 5 or fewer DKs).
- 9 (10%): slip fleeing a polar bear; −1 forest fight (if any), HP ×0.7 (min 1). Scare.
- 10 (10%): icy hand; HP ×0.9 (min 1). Scare.

After a scare (outcomes 6, 7, 9, 10) the castle can't be entered again until the next new day. Good outcomes don't block re-entry.

## Settings
| Setting | Description | Default |
|---|---|---|
| icecastleloc | Where the castle appears | main village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| scaretoday | Has the user been scared already today | No |

## Hooks
- `newday` — resets `scaretoday`.
- `changesetting` — follows a village rename.
- `village` — adds the nav in the configured village.

## Database & files
None. Reads `module_userprefs` for `stafflist` ranks.

## Notes
- Visits are unlimited until a scare (40% per visit), so in normal play gold, gems and forest fights can be collected repeatedly in one day.
- Hardening: the room ops never look at `scaretoday`; the Enter link is simply hidden after a scare.
- Charm can go negative (outcome 6 has no floor).
