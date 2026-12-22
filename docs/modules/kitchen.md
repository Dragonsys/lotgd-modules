# Kitchen of DOOM

`classic-lotgd/kitchen.php` · **Category:** Village · **Version:** 1.42 · **Author:** Shannon Brown
**Requires:** None (optionally interacts with `matthias` and the Petra tattoo module via the feather pref)

## Summary
"Saucy's Kitchen", a once-a-day village eatery with mystery meals that give random small bonuses (turns, charm, HP, a gem) or penalties. Paying a "tip" improves the odds.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
"Saucy's Kitchen" appears in the market section of the configured village. Up to `eatsallowed` meals per day (default 1). Prices scale with level:
- Chef's Special: 20 × level gold (roll d15); with tip: +`tippercent`% (20%) (roll d20).
- Light Snack: 10 × level gold (roll d12); with tip (roll d18).

**Chef's Special outcomes:**
- 1–2: Brain Stew; find a gem.
- 3–4: MightyEscargot; −1 forest fight.
- 5–6: Spaghetti; HP ×1.15, −1 charm.
- 7–8: Kendaerian Oysters; +1 charm.
- 9: Salmonella Surprise; HP halved (min 1).
- 10 or 17: Kangaroo Casserole; +5 forest fights and sober up (`soberup`, 0.5).
- anything else: meat pie; +1 forest fight.

**Light Snack outcomes:**
- 1–2: Pavlova; −1 forest fight.
- 3–5: Lamingtons; HP ×1.15, −1 charm.
- 6–8: Booger Berries; +1 charm.
- 9: Prune Pudding; HP halved (min 1).
- 10 or 17: Crow Cake; +5 forest fights, sober up, and the first time, Lauri's feather (`feather` pref, +1 `matthias` astuteness).
- anything else: Vegemite Toast; +1 forest fight.

The tipped options use a bigger die, so more rolls land in the "+1 turn" range (and 17 becomes reachable). Meal count resets at new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| eatsallowed | Times players are allowed to eat per day | 1 |
| tippercent | Percent to tip Saucy | 20 |
| kitchenloc | Where the kitchen appears | main village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| eatentoday | Times eaten today | 0 |
| feather | Does the player have a feather | No |

## Hooks
- `changesetting` — follows a village rename.
- `village` — kitchen link.
- `newday` — resets `eatentoday`.
- Calls `modulehook("soberup")`.

## Database & files
None.

## Notes
- The file begins with a space before `<?php`, which emits a stray space whenever the module is loaded and can cause "headers already sent" warnings.
- HP bonuses can push HP above max.
- With the untipped Chef's Special (d15), 17 is unreachable, so the +5 turns outcome is only 1 in 15.
