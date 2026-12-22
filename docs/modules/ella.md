# Ella's Dance Studio

`classic-lotgd/ella.php` · **Category:** Village · **Version:** 1.01 · **Author:** Shannon Brown
**Requires:** None

## Summary
A village shop where players trade forest turns and permanent max hit points for charm by taking dance lessons, with a cooldown of several days between lessons.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving the dance studio out of the conversion.

## What it does
- **Where:** "Ella's Dance Studio" in the market nav of the village set by `ellaloc` (follows renames of the capital).
- **Lesson:** costs `turncost` turns and `hitpointcost` max HP, gives `charmgain` charm. Max HP never drops below level x 10.
- **Requirements:** the cooldown must be over, the player's max HP (with temporary stat buffs removed) must be at least the base (10 x level + 5 per DK HP point) plus `hitpointcost`, and the player needs at least `turncost` turns for the lesson nav to show.
- **Cooldown:** after a lesson the player must wait `danceday` new days before the next one.

## Settings
| Setting | Description | Default |
|---|---|---|
| danceday | How often can the player dance? (1 = daily, 2 = every second day; 1-10) | 3 |
| ellaloc | Where does Ella appear | capital village name |
| turncost | How many turns does training take? (1-7) | 3 |
| hitpointcost | How many max hitpoints does training take? (1-7) | 3 |
| charmgain | How much charm do you get for training? (1-10) | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| candance | Can the player dance today? | 1 |
| dayswait | Days the player must wait till next lesson | 0 |

## Hooks
- `newday` — counts down `dayswait` and re-enables dancing at 0.
- `village` — adds the studio nav.
- `changesetting` — moves the studio when the capital is renamed.

## Database & files
None.

## Notes
- The max HP loss is permanent (until the next DK recalculation), so admins should be aware this is a real trade-off.
- Uses `each()` on dragon points (removed in PHP 8).
