# Global Hitpoint Limits

`classic-lotgd/globalhp.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None (uses `cedrikspotions` settings for the refund calculation)

## Summary
Controls whether extra max hitpoints survive a dragon kill, and gives megausers a one-shot tool to reset everyone's max HP with a gem refund. The reset tool is destructive.

## Resurrection compatibility
**Not planned for conversion.** The game already decides which hit points survive a dragon kill, and `starting_hp` does nearly the same job, so the two would only overlap. I removed the converted copy.

## What it does
- On DK hitpoint recalculation (runs at priority 100, after other modules), either drops all extra HP (`carrydk` off) or drops only HP not accounted for by other modules (`othercarry` off).
- Megausers get "Reset Hitpoints" under Mechanics in the grotto.
  - **Reset** (preview): lists every account whose max HP is not level×10 and how many gems they would be refunded. Refund = (max HP − level×10 − 5 per DK HP point) × potion cost ÷ `vitalgain` from `cedrikspotions` (cost is the average of min/max random cost if random pricing is on, else `maxcost`, default 2).
  - **Continue** (confirm): for those accounts sets max HP and HP to level×10, adds the refund gems, and subtracts attack/defense gained from DK points. Then deletes all `extrahps` prefs (any module), all `tynan` module prefs, and for **all** accounts clears `dragonpoints` and resets `lasthit` so everyone gets a new day and must re-spend DK points.

## Settings
| Setting | Description | Default |
|---|---|---|
| carrydk | Do any max HP gained carry across DKs? (overrides the next one) | Yes |
| othercarry | Do unaccounted-for max HP gained carry across DKs? | Yes |

## Player preferences
None.

## Hooks
- `hprecalc` (priority 100) — trims extra HP carried over a DK per settings.
- `superuser` — adds the Reset Hitpoints link for megausers.

## Database & files
No tables. The reset writes directly to `accounts` and deletes from `module_userprefs`.

## Notes
- Uses `each()`, which was removed in PHP 8; the reset tool will fatal on PHP 8+.
- If `cedrikspotions` is not installed, `vitalgain` is 0 and the refund calculation divides by zero.
- The confirm step has no CSRF protection and no second check beyond the link; it is irreversible.
- Empty `globalhp_runevent()` is dead code.
