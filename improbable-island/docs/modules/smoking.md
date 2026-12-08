# Smoking

`improbable-island/modules/smoking.php` · **Category:** General · **Version:** 2008-06-24 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets players "have a smoke" from the jungle (forest) or outpost (village), spending one gem (cigarettes on Improbable Island) for a temporary combat buff, at the cost of building an addiction that brings withdrawal penalties. It uses only stock functions and would run on a stock server.

## What it does
- Adds **Have a Smoke** to the forest and village navs.
- Smoking costs 1 gem. It adds 4 to `addiction`, resets `coldturkey` to 0 and gives the buff "Nicotine Buzz" (attack and defence x1.2) for `100 - addiction` rounds, or 10 rounds once addiction is over 90. With no gems the player is told they have no cigarettes.
- Each forest or village page view counts down `betweensmokes`. When addiction is above 18 and the counter goes below 0, the player gets "Nicotine Withdrawal" (attack and defence multiplied by `(100 - addiction)/100`) for `addiction` rounds, and the counter resets to `250 - addiction`. No withdrawal is applied while a smoking buff is active.
- New day: addiction drops by the number of days without smoking (`coldturkey`), and `coldturkey` goes up by 1. If addiction is still above 18, withdrawal is applied for `addiction x 2` rounds.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| addiction | How addicted the player is | 0 |
| coldturkey | Days the player has gone without smoking | 0 |
| betweensmokes | Page views left until the cravings return | 0 |

## Hooks
- `newday` – reduces addiction, applies withdrawal if still addicted.
- `forest` – adds the smoke nav, counts down to cravings.
- `village` – same as forest.

## Database & files
None.

## Notes
- At exactly 90 addiction neither buff branch matches (`< 90` and `> 90`), so smoking gives no buff.
- Addiction can go negative on a new day because the reduction is not floored.
- When the player has no gems, `betweensmokes` is saved as an undefined value (0).
- `smoking_run()` returns an undefined `$args`.
