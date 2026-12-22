# Test Your Strength

`classic-lotgd/strengthtest.php` · **Category:** Amusement Park · **Version:** 1.13 · **Author:** Kalazaar, tweaks by DaveS
**Requires:** amusementpark, parkprizes (Amusement Park Package by Kalazaar)
**Source:** amusementpark0.zip from dragonprime-reborn.ca

## Summary
A strongman booth on the Amusement Park's first street where players pay gold to swing a hammer for prizes, plus a small random park event.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this Amusement Park strength booth.

## What it does
- Booth nav (name from `name`) on the amusement park's street 1. Each try costs `gold` (1000); up to `maxvisit` (3) tries a day.
- Outcome (1 in 10 each unless noted): lose `charm`; lose `hp` x current hitpoints; **win** `goldwin` gold and `gems` gems (+ news); drop the hammer, nothing (5 in 10); gain `charm`; win a prize voucher (parkprizes).
- Trying again after reaching the limit: the owner knocks you out, turns drop to 1 and a news line is posted (no gold taken).
- Random park event (chance 100, once a day): if the player has no park ticket, shows the ticket booth; otherwise 50% find a prize voucher, 50% lose a voucher (or, with none, lose `hp` x current hitpoints).

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the stall | Test Your Strength |
| owner | Who runs the booth | STANG |
| gold | Cost in gold | 1000 |
| hp | Hitpoint multiplier lost/gained (0.02–0.48) | .14 |
| charm | Charm gained/lost | 2 |
| gems | Gems gained/lost | 2 |
| goldwin | Gold gained/lost | 4000 |
| maxvisit | Maximum tries per day | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| visit | Visits to the booth today | 0 |
| rand | Has player encountered the random event today? | 0 |

## Hooks
- `amusementpark-street1` – booth nav.
- `newday` – resets prefs, re-enables the event hook.
- Event hook `amusementpark` – chance 100.

## Database & files
None. Uses prefs of `parkprizes` (`voucher`, `entered`) and settings of `amusementpark`.

## Notes
- The win text promises 3 turns, but `$session['user']['turns']+3;` is a no-op; no turns are given.
- The voucher win adds a "Go to Prize Stall Now" nav to `runmodulephp?module=parkprizes` (missing dot), a broken link.
- After a player gets the random event, the module calls `module_addeventhook("amusementpark","return 0;")`, which disables the event for **all** players until someone who had it gets a new day.
- The ticket text uses an undefined `$owner`, so the owner's name is blank there.
