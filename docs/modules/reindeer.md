# Lost Reindeer

`classic-lotgd/reindeer.php` · **Category:** Village · **Version:** 1.0 · **Author:** Kalazaar
**Requires:** None
**Source:** reindeer.zip from dragonprime-reborn.ca

## Summary
A Christmas scavenger hunt: Santa in the village asks the player to find his nine reindeer, which turn up one per day at fixed places around the game. Each find pays gold, and finding them all pays a bonus.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- A **Santa** link is added to every village. The first visit starts the quest (`number` = 1). Later visits show how many reindeer have been found.
- The reindeer must be found in a fixed order, at most one per game day (`seen` blocks further finds until the next new day). Each find gives `gold` gold (default 50) and a news line:
  1. Dasher – the Gardens page.
  2. Dancer – viewing the bio of the player whose account id is set in `who` (default 1).
  3. Prancer – the dragon kill text page.
  4. Vixen – the armor shop.
  5. Comet – the healer's potion page (`potion` hook).
  6. Cupid – the Hall of Fame.
  7. Donner – the Hunter's Lodge.
  8. Blitzen – the Preferences page.
  9. Rudolph – a forest special event (weight 50) that only fires once the other eight are found and the player has not found one today.
- Returning to Santa after Rudolph pays the `finish` bonus (default 100 gold) once and adds a news line.

## Settings
| Setting | Description | Default |
|---|---|---|
| gold | Gold per reindeer | 50 |
| finish | Gold bonus for finding all | 100 |
| who | Account id whose bio page hides Dancer | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| number | Quest stage (0 not started, 1–9 reindeer found so far +1, 10 all found, 11 bonus paid) | (empty) |
| seen | Found a reindeer today | 0 |

## Hooks
- `footer-gardens`, `biostat`, `dragonkilltext`, `footer-armor`, `potion`, `footer-hof`, `lodge`, `footer-prefs`: the eight reindeer finds.
- `village`: Santa link.
- `newday`: clears `seen`.
- Event hook `forest`: Rudolph (chance 50 only at stage 9 and not seen today).

## Database & files
No tables. Reads `accounts` in the `biostat` hook to turn the bio's `char` value into an account id.

## Notes
- The `biostat` lookup matches `char` against `login`; if your bio links use account ids, Dancer can never be found. The value is put into SQL unescaped (forced navigation limits what can be sent).
- On a bio of a player who finished the hunt, the "has found all Santa's Reindeer" line shows the viewer's name rather than the viewed player's.
- The Rudolph event does not set `seen`, so Rudolph can be found the same day as Blitzen.
- The Santa link has no seasonal switch; deactivate the module outside the holidays.
