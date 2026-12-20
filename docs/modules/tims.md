# Tim Hortons

`classic-lotgd/tims.php` · **Category:** Village · **Version:** 2.0 · **Author:** Bradinn
**Requires:** None
**Source:** NB-Core/modules, _old_dragonprime_snapshot (tims.zip)

## Summary
A village coffee-and-doughnut shop (after the Canadian chain) that sells forest turns and hit points for level-scaled gold, plus a "Roll up the Rim" chance at a combat buff after coffee. Rewards are hard-coded and generous, and the code has several bugs (free coffee, a dead menu item, a PHP 8 crash).

## Resurrection compatibility
**Not planned for conversion.** An older version of `coffeeshop`, the fixed copy of this shop with a choice of shop name.

## What it does
- **Village**: "Tim Hortons" under the market nav, in every village, or only in `timsloc` when `hook` is on.
- Entering is allowed while the player's purchases today are below `allow` (default 2); otherwise "we have completely run out of Coffee and Doughnuts today". "Browse Tim Hortons Menu" shows the menu. Prices are per player level (L):

| Item | Cost | Effect |
|---|---|---|
| Extra Large Double Double | 5 × L | +3 turns (cost is never actually charged, see Notes) |
| Black / triple sugar | 10 × L | +5 turns, current HP × 1.15 |
| Ice Cap | 20 × L | +7 turns (text says five), current HP × 2.15 |
| Non dairy, Non Fat Latte | 5 × L | nothing but a mocking message |
| 1/2 Doz. Doughnuts | 5 × L | broken: does nothing (see Notes) |
| 1 Dozen Doughnuts | 10 × L | +5 turns, current HP × 1.15 |
| Family pack of Timbits | 20 × L | +5 turns, current HP × 2.15 |

- Each purchase counts toward the daily limit. HP multiplication is not capped at max HP.
- After any coffee a "Roll up the rim" link appears: 60% (roll 5–10 of 10) wins buff "Tim Hortons coffee" for 20 rounds, attack × 0.8, defense × 1.6.
- **New day**: resets the purchase counter (with a "caffeine leaves your body" message if the player bought anything).
- The readme warns that costs and rewards are hard-coded for one server and must be edited in the code (cost variables near the top of `tims_run`).

## Settings
| Setting | Description | Default |
|---|---|---|
| allow | Amount of visits to Tims allowed per day | 2 |
| timsloc | Where does Tim Hortons appear | game's village name |
| hook | Hook to a single city? (no = all cities) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| times | Coffees/doughnuts bought today | 0 |
| rollup | roll up the rim to win (unused) | 0 |

## Hooks
- `village`: shop link.
- `changesetting`: follows a rename of the village set in `timsloc`.
- `newday`: resets `times`.

## Database & files
No tables. `modules/tims/readme.txt` (install notes and balance warning).

## Notes
- Typo `$dbldblcost` vs `$dbldblcst`: the "not enough gold" check compares against an undefined (0) value so it never triggers, and the Double Double is free.
- None of the items checks that the player can afford it; buying anything costlier than the player's gold drives gold negative.
- The half-dozen nav uses `op=hafdoz` but the handler checks `haldoz`, so that choice shows an empty page with no navigation links, leaving the player stuck.
- The losing branch of Roll up the Rim tests `rollup<5` (missing `$`): an undefined constant, which is a fatal Error on PHP 8, so 40% of rim rolls crash there.
- Rim roll can be done once per coffee only because the link appears once; the buff text says "empowers you" but attack is reduced.
- Duplicate nav hotkeys (C, S, L) in the menu.
